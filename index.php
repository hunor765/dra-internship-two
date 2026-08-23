<?php
/**
 * Homepage.
 *
 * dataLayer on load : view_promotion, view_item_list
 * dataLayer on click: select_promotion, select_item, add_to_cart, add_to_wishlist
 */
require_once __DIR__ . '/includes/functions.php';

$PAGE_TITLE = 'Cycling & trail gear';

// Featured = the highest rated two from each department.
$featured = [];
foreach ($CATEGORIES as $c) {
    $inCat = products_in_category($c['id']);
    usort($inCat, fn($a, $b) => $b['rating'] <=> $a['rating']);
    foreach (array_slice($inCat, 0, 2) as $p) {
        $featured[] = $p;
    }
}
$featured = array_slice($featured, 0, 8);

$listId   = 'home_featured';
$listName = 'Homepage Featured';

$viewItems = [];
$i = 1;
foreach ($featured as $p) {
    $viewItems[] = ga_item($p, $i, $listId, $listName);
    $i++;
}

$heroPromo  = ga_promotion('winter');
$stripPromo = ga_promotion('fitting');

$PAGE_DATALAYER = [
    ['event' => 'view_promotion', 'ecommerce' => ['items' => [$heroPromo]]],
    ['event' => 'view_promotion', 'ecommerce' => ['items' => [$stripPromo]]],
    [
        'event'     => 'view_item_list',
        'ecommerce' => [
            'item_list_id'   => $listId,
            'item_list_name' => $listName,
            'items'          => $viewItems,
        ],
    ],
];

require __DIR__ . '/includes/header.php';

$showcase = get_product('SW-BK-4100');
?>

<section class="hero">
  <div class="hero__copy">
    <p class="kicker">Winter clearance — up to 40% off</p>
    <h1>Gear that survives the <em>descent</em></h1>
    <p>
      Bikes, wheels and kit specced by people who ride through the winter and
      fix things themselves. Everything here has been ridden hard before we listed it.
    </p>
    <div class="hero__actions">
      <a class="btn btn--key" href="/category.php?id=bikes"
         data-select-promotion data-promotion="<?= attr_json($heroPromo) ?>">Shop the clearance</a>
      <a class="btn" href="/builder.php" style="border-color:#2A3138;background:transparent;color:#fff;">Build your kit</a>
    </div>
  </div>

  <div class="hero__art">
    <div class="hero__spec">
      <h3><?= htmlspecialchars($showcase['name']) ?></h3>
      <span class="hero__sku"><?= htmlspecialchars($showcase['id']) ?></span>
      <dl>
        <?php $n = 0; foreach ($showcase['specs'] as $k => $v): if ($n++ >= 4) break; ?>
          <div class="srow"><dt><?= htmlspecialchars($k) ?></dt><dd><?= htmlspecialchars($v) ?></dd></div>
        <?php endforeach; ?>
        <div class="srow"><dt>From</dt><dd><?= money($showcase['price']) ?></dd></div>
      </dl>
    </div>
  </div>
</section>

<section class="marks">
  <div class="mark">
    <span class="mark__n">01</span>
    <h3>Ridden before listed</h3>
    <p>Every product here has been through a season with staff before it reaches the site.</p>
  </div>
  <div class="mark">
    <span class="mark__n">02</span>
    <h3>Crash replacement</h3>
    <p>Break a frame or a carbon wheel riding it? We replace it at cost. No arguments.</p>
  </div>
  <div class="mark">
    <span class="mark__n">03</span>
    <h3>Workshop backup</h3>
    <p>Three days turnaround at any of our workshops, priority for account riders.</p>
  </div>
  <div class="mark">
    <span class="mark__n">04</span>
    <h3>Spares kept</h3>
    <p>We stock consumables for everything we sell, for at least six years after discontinuation.</p>
  </div>
</section>

<section>
  <div class="bar">
    <h2>Departments</h2>
    <span class="bar__note"><?= count($CATEGORIES) ?> departments · <?= count($PRODUCTS) ?> lines</span>
  </div>
  <div class="rack rack--5" style="grid-template-columns:repeat(<?= count($CATEGORIES) ?>,1fr);">
    <?php foreach ($CATEGORIES as $c): ?>
      <a class="tile" href="/category.php?id=<?= urlencode($c['id']) ?>" style="padding:22px 20px;gap:8px;">
        <span class="mark__n"><?= htmlspecialchars($c['code']) ?></span>
        <h3 style="font-size:1.05rem;"><?= htmlspecialchars($c['name']) ?></h3>
        <p style="font-size:.84rem;color:var(--steel);margin:0;"><?= htmlspecialchars($c['blurb']) ?></p>
        <span class="rail__n" style="margin-top:auto;padding-top:10px;"><?= count(products_in_category($c['id'])) ?> products</span>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section style="margin-top:56px;">
  <div class="bar">
    <h2>Best rated in stock</h2>
    <a href="/category.php?id=bikes">All departments →</a>
  </div>
  <div class="rack rack--4">
    <?php
    $idx = 1;
    foreach ($featured as $p) {
        echo render_product_card($p, $idx, $listId, $listName);
        $idx++;
    }
    ?>
  </div>
</section>

<section class="strip">
  <div>
    <h2>Free bike fitting with any frame</h2>
    <p>Ninety minutes in the Amsterdam fit studio, included with every frame or complete bike. Worth €140, and it will do more for you than a wheel upgrade.</p>
  </div>
  <a class="btn" href="/locations.php"
     data-select-promotion data-promotion="<?= attr_json($stripPromo) ?>">Book a fitting</a>
</section>

<!-- Filled from localStorage; fires view_item_list for "Recently Viewed". -->
<section class="recently-viewed" data-recently-viewed style="margin-top:56px;"></section>

<?php require __DIR__ . '/includes/footer.php'; ?>
