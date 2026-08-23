<?php
/**
 * Shared helper functions for Switchback Supply.
 */

require_once __DIR__ . '/data.php';

/** Fetch a product by SKU, or null. */
function get_product(string $id): ?array
{
    global $PRODUCTS;
    return $PRODUCTS[$id] ?? null;
}

/** Fetch a category by slug, or null. */
function get_category(string $id): ?array
{
    global $CATEGORIES;
    return $CATEGORIES[$id] ?? null;
}

/** All products belonging to a category slug. */
function products_in_category(string $categoryId): array
{
    global $PRODUCTS;
    return array_values(array_filter(
        $PRODUCTS,
        fn($p) => $p['category'] === $categoryId
    ));
}

/** Human readable category name from slug. */
function category_name(string $id): string
{
    $c = get_category($id);
    return $c ? $c['name'] : $id;
}

/** Human readable terrain label from key. */
function terrain_name(string $key): string
{
    global $TERRAIN;
    return $TERRAIN[$key] ?? ucfirst($key);
}

/** Format a price with the store currency symbol. */
function money(float $amount): string
{
    global $STORE;
    return $STORE['symbol'] . number_format($amount, 2);
}

/**
 * Build the canonical GA4 "item" object for a product.
 *
 * This is the exact shape pushed to the dataLayer, so the PHP side and the
 * JS side always agree. $index is the position within a list (1-based).
 *
 * item_category is the department; item_category2 carries the terrain, which
 * gives GA4 a second dimension to segment on without a bespoke parameter.
 */
function ga_item(array $product, int $index = 0, ?string $listId = null, ?string $listName = null): array
{
    $item = [
        'item_id'       => $product['id'],
        'item_name'     => $product['name'],
        'item_brand'    => $product['brand'],
        'item_category' => category_name($product['category']),
        'price'         => round((float) $product['price'], 2),
        'quantity'      => 1,
    ];
    if (!empty($product['terrain'])) {
        $item['item_category2'] = terrain_name($product['terrain']);
    }
    if ($index > 0) {
        $item['index'] = $index;
    }
    if ($listId !== null) {
        $item['item_list_id'] = $listId;
    }
    if ($listName !== null) {
        $item['item_list_name'] = $listName;
    }
    return $item;
}

/** Build the GA4 promotion item for view_promotion / select_promotion. */
function ga_promotion(string $key): array
{
    global $PROMOTIONS;
    $p = $PROMOTIONS[$key] ?? reset($PROMOTIONS);
    return [
        'promotion_id'   => $p['promotion_id'],
        'promotion_name' => $p['promotion_name'],
        'creative_name'  => $p['creative_name'],
        'creative_slot'  => $p['creative_slot'],
    ];
}

/**
 * Render a generated product plate. No binary assets in this repo, so each
 * product gets a technical-looking data card in its department colour.
 */
function product_image(array $product, string $size = 'md'): string
{
    $cat   = get_category($product['category']);
    $color = $cat['color'] ?? '#C8FF3D';
    $icon  = $cat['icon'] ?? '⛰';
    $label = htmlspecialchars($product['name'], ENT_QUOTES);

    ob_start(); ?>
    <div class="plate plate--<?= htmlspecialchars($size) ?>"
         style="--plate-key:<?= htmlspecialchars($color) ?>;"
         role="img" aria-label="<?= $label ?>">
      <span class="plate__grid" aria-hidden="true"></span>
      <span class="plate__code"><?= htmlspecialchars($cat['code'] ?? '--') ?></span>
      <span class="plate__icon"><?= $icon ?></span>
      <span class="plate__sku"><?= htmlspecialchars($product['id']) ?></span>
      <?php if (!empty($product['weight'])): ?>
        <span class="plate__weight"><?= htmlspecialchars($product['weight']) ?></span>
      <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

/** JSON-encode for safe embedding inside an HTML attribute. */
function attr_json(array $data): string
{
    return htmlspecialchars(json_encode($data, JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8');
}

/** Fetch a downloadable document by id, or null. */
function get_document(string $id): ?array
{
    global $DOCUMENTS;
    return $DOCUMENTS[$id] ?? null;
}

/** Documents attached to a specific product SKU. */
function documents_for_product(string $sku): array
{
    global $DOCUMENTS;
    return array_values(array_filter($DOCUMENTS, fn($d) => ($d['product'] ?? null) === $sku));
}

/** Documents that belong to the store rather than a single product. */
function site_documents(): array
{
    global $DOCUMENTS;
    return array_values(array_filter($DOCUMENTS, fn($d) => ($d['product'] ?? null) === null));
}

/**
 * Render a list of document download links.
 *
 * Plain links to download.php with no dataLayer event attached — this store's
 * tracking spec is GA4 ecommerce plus login / logout / sign_up.
 */
function render_document_links(array $docs): string
{
    if (!$docs) {
        return '';
    }
    ob_start(); ?>
    <ul class="docs">
      <?php foreach ($docs as $doc): ?>
        <li>
          <a class="doc" href="/download.php?doc=<?= urlencode($doc['id']) ?>" download>
            <span class="doc__type"><?= htmlspecialchars(strtoupper($doc['type'])) ?></span>
            <span class="doc__body">
              <span class="doc__title"><?= htmlspecialchars($doc['label']) ?></span>
              <span class="doc__meta"><?= htmlspecialchars($doc['summary']) ?></span>
            </span>
            <span class="doc__ext">PDF</span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
    <?php
    return ob_get_clean();
}

/**
 * Newsletter signup block. A working feature with no dataLayer event.
 */
function render_newsletter(string $placement = 'footer'): void
{
    global $NEWSLETTER;
    $id = 'news-' . preg_replace('/[^a-z0-9]+/i', '-', $placement);
    ?>
    <section class="subscribe">
      <div class="subscribe__copy">
        <p class="kicker">Newsletter</p>
        <h3><?= htmlspecialchars($NEWSLETTER['heading']) ?></h3>
        <p><?= htmlspecialchars($NEWSLETTER['blurb']) ?></p>
      </div>

      <form class="subscribe__form" data-newsletter-form novalidate>
        <div class="field">
          <label class="sr-only" for="<?= $id ?>">Email address</label>
          <input id="<?= $id ?>" name="email" type="email" placeholder="you@example.com">
        </div>
        <button type="submit" class="btn btn--key">Sign up</button>
      </form>

      <div class="subscribe__done" data-newsletter-success style="display:none;">
        Done — you are on the list.
      </div>
    </section>
    <?php
}

/**
 * Render a product card for a grid.
 *
 * The card carries the GA4 item payload in a data attribute so the JS layer
 * can fire select_item, add_to_cart and add_to_wishlist without another
 * server round-trip.
 */
function render_product_card(array $product, int $index, string $listId, string $listName): string
{
    $item = ga_item($product, $index, $listId, $listName);
    $json = attr_json($item);
    $url  = '/product.php?id=' . urlencode($product['id']);
    $cat  = get_category($product['category']);

    ob_start(); ?>
    <article class="tile" data-product-scope>
      <a class="tile__media" href="<?= $url ?>" data-select-item data-item="<?= $json ?>">
        <?= product_image($product, 'sm') ?>
      </a>

      <div class="tile__body">
        <div class="tile__tags">
          <span class="chip chip--dept"><?= htmlspecialchars($cat['name']) ?></span>
          <?php if (!empty($product['terrain'])): ?>
            <span class="chip"><?= htmlspecialchars(terrain_name($product['terrain'])) ?></span>
          <?php endif; ?>
        </div>

        <h3 class="tile__name">
          <a href="<?= $url ?>" data-select-item data-item="<?= $json ?>"><?= htmlspecialchars($product['name']) ?></a>
        </h3>

        <p class="tile__brand"><?= htmlspecialchars($product['brand']) ?> · <?= htmlspecialchars($product['weight'] ?? '') ?></p>

        <div class="tile__foot">
          <span class="price"><?= money($product['price']) ?></span>
          <span class="rate">★ <?= number_format($product['rating'], 1) ?></span>
        </div>
      </div>

      <div class="tile__actions">
        <button class="btn btn--key btn--sm" data-add-to-cart data-item="<?= $json ?>">Add to cart</button>
        <button class="save" data-toggle-wishlist data-item="<?= $json ?>" aria-label="Save">☆</button>
      </div>
    </article>
    <?php
    return ob_get_clean();
}
