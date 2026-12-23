<!DOCTYPE html>
<html lang="en">
    <head>
    	<meta charset="UTF-8">
    	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    	<link rel="stylesheet" href="/app.css">
    	<title>home - bloggie</title>
    </head>

    <body>
        <nav>
            <a href="/home"><h1>bloggie</h1></a>
        </nav>

        <main class="feed">
            <form class="compose" method="post" action="/posts">
                <label for="content">new post</label>
                <textarea id="content" name="content" maxlength="280" placeholder="what's in your mind?" required></textarea>
                <button>Post</button>
            </form>

            <?php if (empty($posts)): ?>
                <p>No one has said anything yet! Why not be the first?</p>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <article class="post">
                        <header class="post-meta">
                            <h2 class="post-author"><a href="/profile/<?=rawurlencode($post["display_name"])?>">@<?= htmlspecialchars($post["display_name"]); ?></a></h2>
                            <time datetime="<?= $post["created_at"] ?>"><?= $post["created_at"] ?></time>
                        </header>
                        <p class="post-content"><?= htmlspecialchars($post["content"]); ?></p>
                    </article>
                <?php endforeach; ?>
            <?php endif ?>
        </main>
    </body>
</html>
