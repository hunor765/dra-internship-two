<?php
/**
 * Department listing, with a persistent left filter rail.
 *
 * Filters (terrain, price band) are applied server-side from the query string.
 * Each distinct result set is its own list impression, so changing a filter
 * loads a new page and fires a fresh view_item_list — which is exactly what
 * you want, since the items and their positions have changed.
 *
 * dataLayer on load : view_item_list
 * dataLayer on click: select_item, add_to_cart, add_to_wishlist
 */
require_once __DIR__ . '/includes/functions.php';

$catId = isset($_GET['id']) ? (string) $_GET['id'] : '';
$cat   = get_category($catId);

if (!$cat) {
    header('Location: /index.php');
    exit;
}

$terrainFilter = isset($_GET['terrain']) ? (string) $_GET['terrain'] : '';
$bandFilter    = isset($_GET['band'])    ? (string) $_GET['band']    : '';

$BANDS = [
    'under100' => ['label' => 'Under €100',      'min' => 0,    'max' => 100],
    '100-500'  => ['label' => '€100 – €500',     'min' => 100,  'max' => 500],
    '500-1500' => ['label' => '€500 – €1,500',   'min' => 500,  'max' => 1500],
    'over1500' => ['label' => 'Over €1,500',     'min' => 1500, 'max' => 999999],
];

$all = products_in_category($catId);

$products = array_values(array_filter($all, function ($p) use ($terrainFilter, $bandFilter, $BANDS) {
    if ($terrainFilter !== '' && ($p['terrain'] ?? '') !== $terrainFilter) {
        return false;
    }
    if ($bandFilter !== '' && isset($BANDS[$bandFilter])) {
        $b = $BANDS[$bandFilter];
        if ($p['price'] < $b['min'] || $p['price'] >= $b['max']) {
            return false;
        }
    }
    return true;
}));

$PAGE_TITLE = $cat['name'];

/* The list identity records which filter produced it, so GA4 can tell an
   unfiltered department impression from a filtered one. */
$listId   = $cat['id'] . ($terrainFilter !== '' ? '_' . $terrainFilter : '') . ($bandFilter !== '' ? '_' . $bandFilter : '');
$listName = $cat['name']
          . ($terrainFilter !== '' ? ' · ' . terrain_name($terrainFilter) : '')
          . ($bandFilter !== '' && isset($BANDS[$bandFilter]) ? ' · ' . $BANDS[$bandFilter]['label'] : '');

$viewItems = [];
$i = 1;
foreach ($all as $p) {
    $viewItems[] = ga_item($p, $i, $listName, $listId);
    $i++;
}

$PAGE_DATALAYER = [[
    'event'     => 'view_item_list',
    'ecommerce' => [
        'item_list_id'   => $listId,
        'item_list_name' => $listName,
        'items'          => $viewItems,
    ],
]];

require __DIR__ . '/includes/header.php';

/** Build a filter URL preserving the other active facets. */
function facet_url(string $catId, ?string $terrain, ?string $band): string
{
    $q = ['id' => $catId];
    if ($terrain !== null && $terrain !== '') { $q['terrain'] = $terrain; }
    if ($band !== null && $band !== '')       { $q['band'] = $band; }
    return '/category.php?' . http_build_query($q);
}

// Counts for the terrain facet, within this department.
$terrainCounts = [];
foreach ($all as $p) {
    $t = $p['terrain'] ?? '';
    if ($t !== '') { $terrainCounts[$t] = ($terrainCounts[$t] ?? 0) + 1; }
}
?>

<nav class="trail"><a href="/index.php">Home</a> / <?= htmlspecialchars($cat['name']) ?></nav>

<div class="browse">
  <!-- Filter rail ------------------------------------------------- -->
  <aside class="rail">
    <div class="rail__block">
      <p class="rail__head">Departments</p>
      <ul class="rail__list">
        <?php foreach ($CATEGORIES as $c): ?>
          <li>
            <a href="/category.php?id=<?= urlencode($c['id']) ?>"
               class="<?= $c['id'] === $catId ? 'is-current' : '' ?>">
              <span><?= htmlspecialchars($c['name']) ?></span>
              <span class="rail__n"><?= count(products_in_category($c['id'])) ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <?php if ($terrainCounts): ?>
    <div class="rail__block">
      <p class="rail__head">Terrain</p>
      <ul class="rail__list">
        <li>
          <a href="<?= htmlspecialchars(facet_url($catId, '', $bandFilter)) ?>"
             class="<?= $terrainFilter === '' ? 'is-current' : '' ?>">
            <span>All terrain</span><span class="rail__n"><?= count($all) ?></span>
          </a>
        </li>
        <?php foreach ($terrainCounts as $key => $n): ?>
          <li>
            <a href="<?= htmlspecialchars(facet_url($catId, $key, $bandFilter)) ?>"
               class="<?= $terrainFilter === $key ? 'is-current' : '' ?>">
              <span><?= htmlspecialchars(terrain_name($key)) ?></span><span class="rail__n"><?= $n ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <div class="rail__block">
      <p class="rail__head">Price</p>
      <ul class="rail__list">
        <li>
          <a href="<?= htmlspecialchars(facet_url($catId, $terrainFilter, '')) ?>"
             class="<?= $bandFilter === '' ? 'is-current' : '' ?>"><span>Any price</span></a>
        </li>
        <?php foreach ($BANDS as $key => $b): ?>
          <li>
            <a href="<?= htmlspecialchars(facet_url($catId, $terrainFilter, $key)) ?>"
               class="<?= $bandFilter === $key ? 'is-current' : '' ?>"><span><?= htmlspecialchars($b['label']) ?></span></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="rail__block">
      <p class="rail__head">Note</p>
      <p class="rail__note">
        Every filter change is a full page load, so each result set fires its own
        <code>view_item_list</code> with a distinct <code>item_list_id</code>.
      </p>
    </div>
  </aside>

  <!-- Results ----------------------------------------------------- -->
  <div>
    <header class="dept-head">
      <div>
        <p class="kicker"><?= htmlspecialchars($cat['code']) ?> — Department</p>
        <h1><?= htmlspecialchars($cat['name']) ?></h1>
        <p><?= htmlspecialchars($cat['blurb']) ?></p>
      </div>
      <p class="dept-head__n"><?= count($products) ?> / <?= count($all) ?> shown</p>
    </header>

    <?php if (!$products): ?>
      <div class="blank">
        <p>Nothing in this department matches those filters.</p>
        <a class="btn btn--ghost" href="/category.php?id=<?= urlencode($catId) ?>">Clear filters</a>
      </div>
    <?php else: ?>
      <div class="rack rack--3">
        <?php
        $idx = 1;
        foreach ($products as $p) {
            echo render_product_card($p, $idx, $listId, $listName);
            $idx++;
        }
        ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<section class="recently-viewed" data-recently-viewed style="margin-top:56px;"></section>

<?php require __DIR__ . '/includes/footer.php'; ?>
