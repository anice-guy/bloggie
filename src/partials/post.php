<article class="post">
    <header class="post-meta">
        <h2 class="post-author"><a href="/profile/<?=rawurlencode($post["author"])?>"><?= htmlspecialchars($post["display_name"]); ?></a></h2>
        <small class="post-author-tiny">@<?= htmlspecialchars($post["author"]) ?></small>
        <time datetime="<?= $post["created_at"] ?>"><?= $post["created_at"] ?></time>
    </header>
    <p class="post-content"><?= htmlspecialchars($post["content"]); ?></p>
</article>
