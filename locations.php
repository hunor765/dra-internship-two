<?php
/**
 * Stores & workshops index. No dataLayer events.
 */
require_once __DIR__ . '/includes/functions.php';
$PAGE_TITLE = 'Stores & workshops';
require __DIR__ . '/includes/header.php';
?>

<nav class="trail"><a href="/index.php">Home</a> / Stores</nav>

<div class="bar">
  <h1>Stores &amp; workshops</h1>
  <span class="bar__note"><?= count($LOCATIONS) ?> sites · NL &amp; BE</span>
</div>
<p class="muted" style="max-width:60ch;margin-bottom:30px;">
  Three sites, all with a workshop. Amsterdam has the fit studio, the wheel bench
  and the demo fleet; the others handle everything short of suspension internals.
</p>

<div class="sites">
  <?php foreach ($LOCATIONS as $loc): ?>
    <article class="site">
      <div class="site__top">
        <span class="site__icon"><?= $loc['icon'] ?></span>
        <?php if (!empty($loc['flagship'])): ?>
          <span class="site__flag">HQ</span>
        <?php endif; ?>
      </div>
      <h3><a href="/location.php?id=<?= urlencode($loc['id']) ?>"><?= htmlspecialchars($loc['name']) ?></a></h3>
      <p class="site__addr"><?= htmlspecialchars($loc['address']) ?></p>
      <p class="site__addr"><?= htmlspecialchars($loc['city']) ?>, <?= htmlspecialchars($loc['country']) ?></p>
      <p class="site__open"><?= htmlspecialchars($loc['hours_short']) ?></p>
      <p class="site__blurb"><?= htmlspecialchars($loc['blurb']) ?></p>
      <a class="btn btn--ghost btn--sm" href="/location.php?id=<?= urlencode($loc['id']) ?>">Details</a>
    </article>
  <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
