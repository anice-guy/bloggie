<!DOCTYPE html>
<html lang="en">
    <head>
    	<meta charset="UTF-8">
    	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    	<link rel="stylesheet" href="/app.css">
    	<title><?= htmlspecialchars($title) ?> - bloggie</title>
    </head>

    <body>
        <nav>
            <a href="/home"><h1>bloggie</h1></a>
            <?php if (!empty($user)): ?>
                <div class="nav-end">
                    <a class="button" href="/profile/<?= rawurlencode($user['username']) ?>">@<?= htmlspecialchars($user['username']) ?></a>
                    <form method="post" action="/auth/logout">
                        <?= csrf_field(); ?>
                        <button class="button">logout</button>
                    </form>
                </div>
            <?php endif ?>
        </nav>
