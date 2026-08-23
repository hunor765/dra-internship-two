<?php
/**
 * Product detail — spec sheet left, sticky buy box right.
 *
 * dataLayer on load : view_item
 * dataLayer on click: add_to_cart, add_to_wishlist, select_item (related rack)
 */
require_once __DIR__ . '/includes/functions.php';

$pid     = isset($_GET['id']) ? (string) $_GET['id'] : '';
$product = get_product($pid);

if (!$product) {
    header('Location: /index.php');
    exit;
}

$PAGE_TITLE = $product['name'];
$cat        = get_category($product['category']);
$item       = ga_item($product);

$viewItem = $item;
if (!empty($product['variants'])) {
    $viewItem['item_variant'] = $product['variants'][0]['name'];
}

$PAGE_DATALAYER = [[
    'event'     => 'view_item',
    'ecommerce' => [
        'currency' => $STORE['currency'],
        'value'    => round((float) $product['price'], 2),
        'items'    => [$viewItem],
    ],
]];

require __DIR__ . '/includes/header.php';

$itemJson = attr_json($item);

$related = array_filter(products_in_category($product['category']), fn($p) => $p['id'] !== $product['id']);
$related = array_slice(array_values($related), 0, 3);

$docs = documents_for_product($product['id']);
?>

<nav class="trail">
  <a href="/index.php">Home</a> /
  <a href="/category.php?id=<?= urlencode($cat['id']) ?>"><?= htmlspecialchars($cat['name']) ?></a> /
  <?= htmlspecialchars($product['id']) ?>
</nav>

<div class="detail" data-product-scope data-recent-item="<?= $itemJson ?>">
  <div class="detail__main">
    <div class="detail__art">
      <?= product_image($product, 'lg') ?>
    </div>

    <div class="detail__info">
      <div class="detail__tags">
        <span class="chip chip--dept"><?= htmlspecialchars($cat['name']) ?></span>
        <?php if (!empty($product['terrain'])): ?>
          <span class="chip"><?= htmlspecialchars(terrain_name($product['terrain'])) ?></span>
        <?php endif; ?>
        <span class="chip">★ <?= number_format($product['rating'], 1) ?></span>
      </div>

      <h1><?= htmlspecialchars($product['name']) ?></h1>
      <p class="detail__brand"><?= htmlspecialchars($product['brand']) ?> · <?= htmlspecialchars($product['id']) ?></p>

      <p class="detail__desc"><?= htmlspecialchars($product['desc']) ?></p>

      <dl class="spectable">
        <?php foreach ($product['specs'] ?? [] as $k => $v): ?>
          <div class="spectable__row"><dt><?= htmlspecialchars($k) ?></dt><dd><?= htmlspecialchars($v) ?></dd></div>
        <?php endforeach; ?>
        <div class="spectable__row"><dt>Weight</dt><dd><?= htmlspecialchars($product['weight']) ?></dd></div>
        <div class="spectable__row"><dt>Material</dt><dd><?= htmlspecialchars($product['material']) ?></dd></div>
        <div class="spectable__row"><dt>Warranty</dt><dd><?= htmlspecialchars($product['warranty']) ?></dd></div>
      </dl>

      <?php if ($docs): ?>
        <div class="bar" style="margin-top:32px;"><h2 style="font-size:1.05rem;">Documents</h2></div>
        <?= render_document_links($docs) ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- Buy box ------------------------------------------------------ -->
  <aside class="buybox">
    <div class="buybox__head">
      <div class="buybox__price"><span data-live-price><?= money($product['price']) ?></span></div>
      <span class="buybox__vat">incl. VAT · free EU shipping over <?= money(120) ?></span>
    </div>

    <div class="buybox__body">
      <span class="buybox__stock">In stock — ships next working day</span>

      <?php if (!empty($product['variants'])): ?>
        <div class="field">
          <label for="variant"><?= $cat['id'] === 'apparel' || $cat['id'] === 'bikes' ? 'Size' : 'Option' ?></label>
          <select id="variant" data-variant-select>
            <?php foreach ($product['variants'] as $v): ?>
              <option value="<?= htmlspecialchars($v['id']) ?>"><?= htmlspecialchars($v['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>

      <?php foreach ($product['options'] as $group): ?>
        <div class="field">
          <label for="opt-<?= htmlspecialchars($group['id']) ?>"><?= htmlspecialchars($group['label']) ?></label>
          <select id="opt-<?= htmlspecialchars($group['id']) ?>"
                  data-config-option data-group="<?= htmlspecialchars($group['id']) ?>">
            <?php foreach ($group['choices'] as $choice): $delta = (float) ($choice['price'] ?? 0); ?>
              <option value="<?= htmlspecialchars($choice['id']) ?>"
                      data-name="<?= htmlspecialchars($choice['name'], ENT_QUOTES) ?>"
                      data-price="<?= $delta ?>">
                <?= htmlspecialchars($choice['name']) ?><?php
                  if ($delta > 0) { echo ' (+' . money($delta) . ')'; }
                  elseif ($delta < 0) { echo ' (−' . money(abs($delta)) . ')'; }
                ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endforeach; ?>

      <div class="buyrow">
        <div class="field">
          <label for="qty">Qty</label>
          <input id="qty" type="number" min="1" value="1" data-qty-input>
        </div>
        <button class="btn btn--key" data-add-to-cart data-item="<?= $itemJson ?>">Add to cart</button>
        <button class="save" data-toggle-wishlist data-item="<?= $itemJson ?>" aria-label="Save">☆</button>
      </div>

      <ul class="checks" style="margin-top:20px;">
        <li>Crash replacement on frames and carbon</li>
        <li>30-day returns, unridden</li>
        <li>Workshop support at all <?= count($LOCATIONS) ?> sites</li>
      </ul>
    </div>
  </aside>
</div>

<?php if ($related): ?>
<section style="margin-top:52px;">
  <div class="bar">
    <h2>Also in <?= htmlspecialchars($cat['name']) ?></h2>
    <a href="/category.php?id=<?= urlencode($cat['id']) ?>">View department →</a>
  </div>
  <div class="rack rack--3">
    <?php
    $idx = 1;
    foreach ($related as $p) {
        echo render_product_card($p, $idx, 'related_' . $cat['id'], 'Related: ' . $cat['name']);
        $idx++;
    }
    ?>
  </div>
</section>
<?php endif; ?>

<section class="recently-viewed" data-recently-viewed
         data-exclude="<?= htmlspecialchars($product['id']) ?>" style="margin-top:52px;"></section>

<?php require __DIR__ . '/includes/footer.php'; ?>
