<?php
/**
 * Search results.
 *
 * dataLayer on load : view_search_results — carries search_term and the
 *                     matched products as a standard ecommerce item list.
 * dataLayer on click: select_item, add_to_cart, add_to_wishlist
 */
require_once __DIR__ . '/includes/functions.php';

$q = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$PAGE_TITLE = $q !== '' ? ('Search: ' . $q) : 'Search';

$listId   = 'search_results';
$listName = 'Search Results';

function product_matches(array $p, string $needle): bool
{
    if ($needle === '') {
        return false;
    }
    $hay = strtolower(implode(' ', [
        $p['id'] ?? '',
        $p['name'] ?? '',
        $p['brand'] ?? '',
        category_name($p['category'] ?? ''),
        terrain_name($p['terrain'] ?? ''),
        $p['material'] ?? '',
        implode(' ', array_keys($p['specs'] ?? [])),
        implode(' ', array_values($p['specs'] ?? [])),
        $p['desc'] ?? '',
    ]));
    foreach (array_filter(explode(' ', strtolower($needle))) as $term) {
        if (strpos($hay, $term) === false) {
            return false;
        }
    }
    return true;
}

$results = [];
if ($q !== '') {
    global $PRODUCTS;
    $results = array_values(array_filter($PRODUCTS, fn($p) => product_matches($p, $q)));
}

$viewItems = [];
$i = 1;
foreach ($results as $p) {
    $viewItems[] = ga_item($p, $i, $listId, $listName);
    $i++;
}

// A zero-result search is still a search and still fires, with results_count 0.
if ($q !== '') {
    $PAGE_DATALAYER = [[
        'event'         => 'view_search_results',
        'search_term'   => $q,
        'results_count' => count($results),
        'ecommerce'     => [
            'item_list_id'   => $listId,
            'item_list_name' => $listName,
            'items'          => $viewItems,
        ],
    ]];
}

require __DIR__ . '/includes/header.php';
?>

<nav class="trail"><a href="/index.php">Home</a> / Search</nav>

<div class="bar"><h1>Search</h1><span class="bar__note">SKU, product, spec or material</span></div>

<form class="seek" role="search" action="/search.php" method="get"
      style="max-width:520px;margin-bottom:30px;background:var(--panel);border-color:var(--edge);">
  <input type="search" name="q" class="seek__input" style="width:100%;color:var(--carbon);"
         placeholder="Try “tubeless”, “GRX”, “SW-BK” or “merino”" aria-label="Search products"
         value="<?= htmlspecialchars($q, ENT_QUOTES) ?>" autofocus>
  <button type="submit" class="seek__btn" style="color:var(--carbon);">⌕</button>
</form>

<?php if ($q === ''): ?>
  <div class="blank">
    <p>Search by product name, SKU, department, terrain or a spec value.</p>
  </div>
<?php elseif (!$results): ?>
  <div class="blank">
    <p>No results for <strong>&ldquo;<?= htmlspecialchars($q) ?>&rdquo;</strong>.</p>
    <p class="muted" style="font-family:var(--mono);font-size:.78rem;">
      A <code>view_search_results</code> event still fired, with <code>results_count: 0</code>.
    </p>
    <a class="btn btn--ghost" href="/index.php">Back to the shop</a>
  </div>
<?php else: ?>
  <div class="bar">
    <h2><?= count($results) ?> result<?= count($results) === 1 ? '' : 's' ?></h2>
    <span class="bar__note">Query: <?= htmlspecialchars($q) ?></span>
  </div>
  <div class="rack rack--4">
    <?php
    $idx = 1;
    foreach ($results as $p) {
        echo render_product_card($p, $idx, $listId, $listName);
        $idx++;
    }
    ?>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
