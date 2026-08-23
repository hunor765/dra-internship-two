<?php
/**
 * A single Workshop Log entry. No dataLayer events.
 */
require_once __DIR__ . '/includes/functions.php';

$slug = isset($_GET['slug']) ? (string) $_GET['slug'] : '';
$post = $BLOG_POSTS[$slug] ?? null;

if (!$post) {
    header('Location: /blog.php');
    exit;
}

$PAGE_TITLE = $post['title'];
require __DIR__ . '/includes/header.php';

$others = array_values(array_filter($BLOG_POSTS, fn($p) => $p['slug'] !== $post['slug']));
$others = array_slice($others, 0, 2);
?>

<nav class="trail">
  <a href="/index.php">Home</a> /
  <a href="/blog.php">Workshop Log</a> /
  <?= htmlspecialchars($post['category']) ?>
</nav>

<article class="read">
  <p class="read__cat"><?= htmlspecialchars($post['category']) ?></p>
  <h1><?= htmlspecialchars($post['title']) ?></h1>
  <p class="read__lede"><?= htmlspecialchars($post['excerpt']) ?></p>

  <div class="read__meta">
    <span><?= htmlspecialchars($post['author']) ?></span>
    <span>·</span>
    <span><?= htmlspecialchars($post['date']) ?></span>
    <span>·</span>
    <span><?= (int) $post['read_time'] ?> min read</span>
  </div>

  <div class="read__body">
    <?php foreach ($post['body'] as $block): ?>
      <?php if ($block['type'] === 'h2'): ?>
        <h2><?= htmlspecialchars($block['text']) ?></h2>
      <?php elseif ($block['type'] === 'quote'): ?>
        <blockquote><?= htmlspecialchars($block['text']) ?></blockquote>
      <?php else: ?>
        <p><?= htmlspecialchars($block['text']) ?></p>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</article>

<?php if ($others): ?>
<section style="margin-top:60px;">
  <div class="bar"><h2>More from the log</h2></div>
  <div class="logs">
    <?php foreach ($others as $o): ?>
      <article class="log">
        <div class="log__top">
          <span class="log__cat"><?= htmlspecialchars($o['category']) ?></span>
          <span class="log__icon"><?= $o['icon'] ?></span>
        </div>
        <h3><a href="/blog-post.php?slug=<?= urlencode($o['slug']) ?>"><?= htmlspecialchars($o['title']) ?></a></h3>
        <p><?= htmlspecialchars($o['excerpt']) ?></p>
        <p class="log__meta"><?= htmlspecialchars($o['author']) ?> · <?= htmlspecialchars($o['date']) ?></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
