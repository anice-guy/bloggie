<?php
$title = "home";
require __DIR__ . "/../../src/partials/header.php";
?>

<main class="feed">
    <?php if (!empty($user)): ?>
    <form class="compose" method="post" action="/posts">
        <?= csrf_field(); ?>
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

    <h2>Feed</h2>
    <?php
    if (empty($posts)) {
        echo "<p>No one has said anything yet! Why not be the first?";
        if (empty($user)) {
            echo "<br>...but first signup, silly!";
        }
        echo "</p>";
    } else {
        foreach ($posts as $post) {
            require __DIR__ . "/../../src/partials/post.php";
        }
    }
    ?>
</main>

<?php require __DIR__ . "/../../src/partials/footer.php"; ?>
