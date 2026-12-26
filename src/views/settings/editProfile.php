<?php
$title = "edit profile";
require __DIR__ . "/../../partials/header.php";
?>

<main class="feed">
    <form class="stacked-form" method="post" action="/settings/profile">
        <h2>customize your profile</h2>
        <?= csrf_field(); ?>
        <label for="nickname">nickname</label>
        <input type="text" name="nickname" id="nickname" maxlength="30" spellcheck="false" placeholder="Nickname" value="<?php echo htmlspecialchars($user["nickname"] ?? ''); ?>">
        <label for="about-me">about me</label>
        <textarea type="text" name="about-me" id="about-me" maxlength="150" placeholder="About Me"><?php echo htmlspecialchars($user["about"] ?? ''); ?></textarea>
        <button>save</button>
    </form>
</main>

<?php require __DIR__ . "/../../partials/footer.php"; ?>
