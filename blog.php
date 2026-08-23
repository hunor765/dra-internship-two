<?php
/**
 * Workshop Log index. No dataLayer events — article reads are untracked on
 * this site by design.
 */
require_once __DIR__ . '/includes/functions.php';
$PAGE_TITLE = 'Workshop Log';
require __DIR__ . '/includes/header.php';
?>

<nav class="trail"><a href="/index.php">Home</a> / Workshop Log</nav>

<div class="bar">
  <h1><?= htmlspecialchars($BLOG_META['title']) ?></h1>
  <span class="bar__note"><?= count($BLOG_POSTS) ?> entries</span>
</div>
<p class="muted" style="max-width:62ch;margin-bottom:32px;"><?= htmlspecialchars($BLOG_META['intro']) ?></p>

<div class="logs">
  <?php foreach ($BLOG_POSTS as $post): ?>
    <article class="log">
      <div class="log__top">
        <span class="log__cat"><?= htmlspecialchars($post['category']) ?></span>
        <span class="log__icon"><?= $post['icon'] ?></span>
      </div>
      <h3><a href="/blog-post.php?slug=<?= urlencode($post['slug']) ?>"><?= htmlspecialchars($post['title']) ?></a></h3>
      <p><?= htmlspecialchars($post['excerpt']) ?></p>
      <p class="log__meta">
        <?= htmlspecialchars($post['author']) ?> · <?= htmlspecialchars($post['date']) ?> · <?= (int) $post['read_time'] ?> min
      </p>
    </article>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
