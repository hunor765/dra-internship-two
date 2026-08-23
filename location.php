<?php
/**
 * A single store / workshop. No dataLayer events — directions and phone are
 * plain links.
 */
require_once __DIR__ . '/includes/functions.php';

$sid = isset($_GET['id']) ? (string) $_GET['id'] : '';
$loc = $LOCATIONS[$sid] ?? null;

if (!$loc) {
    header('Location: /locations.php');
    exit;
}

$PAGE_TITLE = $loc['name'];
require __DIR__ . '/includes/header.php';

$mapsUrl = 'https://www.google.com/maps/search/?api=1&query='
         . urlencode($loc['address'] . ', ' . $loc['city'] . ', ' . $loc['country']);
$telUrl  = 'tel:' . preg_replace('/\s+/', '', $loc['phone']);
?>

<nav class="trail">
  <a href="/index.php">Home</a> /
  <a href="/locations.php">Stores</a> /
  <?= htmlspecialchars($loc['city']) ?>
</nav>

<div class="split">
  <div>
    <div class="plate plate--lg" style="--plate-key:<?= $loc['color'] ?>;aspect-ratio:16/6;">
      <span class="plate__grid"></span>
      <span class="plate__code"><?= htmlspecialchars(strtoupper(substr($loc['city'], 0, 3))) ?></span>
      <span class="plate__icon"><?= $loc['icon'] ?></span>
      <span class="plate__sku"><?= htmlspecialchars($loc['address']) ?></span>
    </div>

    <div class="bar" style="margin-top:30px;"><h1><?= htmlspecialchars($loc['name']) ?></h1></div>
    <p style="max-width:58ch;"><?= htmlspecialchars($loc['blurb']) ?></p>

    <div class="bar" style="margin-top:30px;"><h2>Services here</h2></div>
    <ul class="checks">
      <?php foreach ($loc['services'] as $svc): ?>
        <li><?= htmlspecialchars($svc) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>

  <aside class="box">
    <p class="box__head">Visit</p>
    <div class="box__body">
      <p class="site__addr" style="margin-bottom:2px;"><?= htmlspecialchars($loc['address']) ?></p>
      <p class="site__addr" style="margin-bottom:14px;">
        <?= htmlspecialchars($loc['city']) ?>, <?= htmlspecialchars($loc['region']) ?>, <?= htmlspecialchars($loc['country']) ?>
      </p>

      <div class="line">
        <span>Phone</span>
        <span><a href="<?= htmlspecialchars($telUrl) ?>"><?= htmlspecialchars($loc['phone']) ?></a></span>
      </div>

      <p class="box__head" style="background:transparent;color:var(--steel);padding:14px 0 4px;font-size:.72rem;">Opening hours</p>
      <?php foreach ($loc['hours'] as $day => $time): ?>
        <div class="line">
          <span><?= htmlspecialchars($day) ?></span>
          <span<?= $time === 'Closed' ? ' class="muted"' : '' ?>><?= htmlspecialchars($time) ?></span>
        </div>
      <?php endforeach; ?>

      <a class="btn btn--key btn--block" style="margin-top:18px;"
         href="<?= htmlspecialchars($mapsUrl) ?>" target="_blank" rel="noopener">Get directions</a>
      <a class="btn btn--ghost btn--block" style="margin-top:8px;" href="/contact.php">Book the workshop</a>
    </div>
  </aside>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
