<?php
$title = "@" . $profile['username'];
require __DIR__ . "/../../src/partials/header.php";
?>

<main class="feed">
    <div class="profile">
        <?php if ($profile['nickname']): ?>
            <h1 class="profile-nick"><?= htmlspecialchars($profile['nickname'])?></h1>
            <p class="profile-user profile-user-tiny">@<?= htmlspecialchars($profile['username'])?></p>
        <?php else: ?>
            <h1 class="profile-nick">@<?= htmlspecialchars($profile['username'])?></h1>
        <?php endif ?>

        <?php if (($profile['about'] ?? '') !== ''): ?>
            <p class="profile-about"><?= htmlspecialchars($profile['about'])?></p>
        <?php else: ?>
            <p class="profile-about-missing">this user doesnt have a bio yet...</p>
        <?php endif ?>

        <?php if ($user && $user["id"] === $profile["id"]): ?>
            <a href="/settings/profile" class="button">edit profile</a>
        <?php endif ?>
    </div>

    <h2>Posts</h2>
    <?php
        if (empty($posts)) {
            echo "<p>this user doesnt have any posts yet..</p>";
        } else {
            foreach ($posts as $post) {
                require __DIR__ . "/../../src/partials/post.php";
            }
        }
    ?>
</main>

<?php require __DIR__ . "/../../src/partials/footer.php"; ?>
