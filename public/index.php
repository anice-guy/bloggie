<?php
    // hardcoded posts
    // get posts from db later
    $posts = [
        [
            "author" => "meow",
            "content" => "wowza",
            "created_at" => "2026-12-22T22:30",
        ],
        [
            "author" => "kitty.paws",
            "content" => "mreoowww",
            "created_at" => "2026-12-22T22:48",
        ],
        [
            "author" => "meow",
            "content" => "yeah?",
            "created_at" => "2026-12-22T22:50",
        ],
        [
            "author" => "guest",
            "content" => "I'm new here, say hi!",
            "created_at" => "2026-12-22T23:00",
        ],
        [
            "author" => "owner",
            "content" => "WHO IS THIS  ??",
            "created_at" => "2026-12-22T23:04",
        ]
    ];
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
            <form class="compose" method="post" action="/api/feed/compose">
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
