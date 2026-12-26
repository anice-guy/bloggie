<?php
$title = "sign up";
require __DIR__ . "/../../src/partials/header.php";
?>

<main>
    <form class="stacked-form" method="post" action="/auth/signup">
        <h2>create an account</h2>
        <?= csrf_field(); ?>
        <label for="username">username</label>
        <input type="text" name="username" id="username" autocomplete="username" minlength="3" maxlength="20" spellcheck="false" placeholder="Username" required>
        <label for="password">password</label>
        <input type="password" name="password" id="password" autocomplete="new-password" minlength="8" maxlength="72" spellcheck="false" placeholder="Password" required>
        <button>sign up</button>
    </form>
</main>

<?php require __DIR__ . "/../../src/partials/footer.php"; ?>
