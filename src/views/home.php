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
            <?php if (!empty($user)): ?>
                <form method="post" action="/auth/logout">
                    <button class="button">logout</button>
                </form>
            <?php endif ?>
        </nav>

        <main class="feed">
            <?php if (!empty($user)): ?>
            <form class="compose" method="post" action="/posts">
                <label for="content">new post</label>
                <textarea id="content" name="content" maxlength="280" placeholder="what's in your mind?" required></textarea>
                <button>Post</button>
            </form>
            <?php else: ?>
            <div class="guest-card">
                <h2 class="guest-card-title">wanna join the fun?</h2>
                <div class="guest-card-body">
                    <p>create an account right neow!!</p>
                    <div class="guest-card-actions">
                        <a class="button" href="/auth/login">login</a>
                        <a class="button button-inverted" href="/auth/signup">sign up</a>
                    </div>
                </div>
            </div>
            <?php endif ?>

            <?php if (empty($posts)): ?>
                <p>No one has said anything yet! Why not be the first?
                <?php if (empty($user)): ?>
                <br>...but first signup, silly!
                <?php endif ?>
                </p>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <article class="post">
                        <header class="post-meta">
                            <h2 class="post-author"><a href="/profile/<?=rawurlencode($post["author"])?>">@<?= htmlspecialchars($post["display_name"]); ?></a></h2>
                            <time datetime="<?= $post["created_at"] ?>"><?= $post["created_at"] ?></time>
                        </header>
                        <p class="post-content"><?= htmlspecialchars($post["content"]); ?></p>
                    </article>
                <?php endforeach; ?>
            <?php endif ?>
        </main>
    </body>
</html>
