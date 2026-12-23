<?php
require "../src/db.php";

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $path === '/posts') {
    $content = trim($_POST['content'] ?? '');

    if ($content === '' || mb_strlen($content) > 280) {
        http_response_code(422);
        exit('Posts must be 1 to 280 characters.');
    }

    $stmt = db()->prepare('INSERT INTO posts (author, content, created_at) VALUES (?, ?, ?)');
    $stmt->execute(['guest', $content, gmdate('Y-m-d\TH:i:s\Z')]);

    header('Location: /', true, 303);
    exit;
}

$posts = db()->query('SELECT * FROM posts ORDER BY id DESC');

?>

<!DOCTYPE html>
<html lang="en">
    <head>
    	<meta charset="UTF-8">
    	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    	<link rel="stylesheet" href="/app.css">
    	<title>bloggie</title>
    </head>

    <body>
        <nav>
            <h1>bloggie</h1>
        </nav>

        <main class="feed">
            <form class="compose" method="post" action="/posts">
                <label for="content">new post</label>
                <textarea id="content" name="content" maxlength="280" placeholder="what's in your mind?" required></textarea>
                <button>Post</button>
            </form>

            <?php foreach ($posts as $post): ?>
                <article class="post">
                    <header class="post-meta">
                        <h2 class="post-author"><a href="/<?= rawurlencode($post["author"]); ?>/profile">@<?= $post["author"]?></a></h2>
                        <time datetime="<?= $post["created_at"] ?>"><?= $post["created_at"] ?></time>
                    </header>
                    <p class="post-content"><?= htmlspecialchars($post["content"]); ?></p>
                </article>
            <?php endforeach; ?>
        </main>
    </body>
</html>
