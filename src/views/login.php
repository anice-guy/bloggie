<?php
$title = "login";
require __DIR__ . "/../../src/partials/header.php";
?>

<main>
    <form class="stacked-form" method="post" action="/auth/login">
        <h2>welcome back</h2>
        <?= csrf_field(); ?>
        <label for="username">username</label>
        <input type="text" name="username" id="username" autocomplete="username" minlength="3" maxlength="20" spellcheck="false" placeholder="Username" required>
        <label for="password">password</label>
        <input type="password" name="password" id="password" autocomplete="current-password" minlength="8" maxlength="72" spellcheck="false" placeholder="Password" required>
        <button>login</button>
    </form>
</main>

<?php require __DIR__ . "/../../src/partials/footer.php"; ?>
