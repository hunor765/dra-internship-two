<?php
/**
 * Kit builder.
 *
 * Four questions; on submit the client shows a shortlist.
 *
 * dataLayer: view_item_list for the recommendation list, then select_item /
 * add_to_cart / add_to_wishlist from the result tiles via main.js. The quiz
 * itself is untracked — starting and completing it fire nothing.
 */
require_once __DIR__ . '/includes/functions.php';

$PAGE_TITLE = $FINDER['title'];

$catalog = [];
foreach ($PRODUCTS as $p) {
    $c = get_category($p['category']);
    $catalog[] = [
        'item'    => ga_item($p),
        'icon'    => $c['icon'] ?? '⛰',
        'color'   => $c['color'] ?? '#C8FF3D',
        'code'    => $c['code'] ?? '--',
        'brand'   => $p['brand'],
        'weight'  => $p['weight'] ?? '',
        'terrain' => terrain_name($p['terrain'] ?? ''),
    ];
}

require __DIR__ . '/includes/header.php';
?>

<nav class="trail"><a href="/index.php">Home</a> / <?= htmlspecialchars($FINDER['nav_label']) ?></nav>

<section class="build" data-builder
         data-list-id="<?= htmlspecialchars($FINDER['result_list_id']) ?>"
         data-list-name="<?= htmlspecialchars($FINDER['result_list_name']) ?>"
         data-result-count="<?= (int) $FINDER['result_count'] ?>">

  <div class="bar"><h1><?= htmlspecialchars($FINDER['title']) ?></h1><span class="bar__note">4 questions</span></div>
  <p class="muted" style="max-width:58ch;"><?= htmlspecialchars($FINDER['intro']) ?></p>

  <form data-builder-form novalidate style="margin-top:28px;">
    <?php foreach ($FINDER['questions'] as $qi => $question): ?>
      <fieldset class="build__q">
        <legend><?= str_pad((string)($qi + 1), 2, '0', STR_PAD_LEFT) ?> — <?= htmlspecialchars($question['q']) ?></legend>
        <div class="build__opts">
          <?php foreach ($question['a'] as $ai => $answer): ?>
            <label class="build__opt">
              <input type="radio" name="<?= htmlspecialchars($question['id']) ?>"
                     value="<?= htmlspecialchars($answer) ?>"<?= $ai === 0 ? ' checked' : '' ?>>
              <span><?= htmlspecialchars($answer) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </fieldset>
    <?php endforeach; ?>

    <button type="submit" class="btn btn--key" style="margin-top:8px;">Show my shortlist</button>
  </form>

  <div class="build__out" data-builder-results style="display:none;"></div>
</section>

<script type="application/json" data-builder-catalog>
  <?= json_encode($catalog, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>

<script>
(function () {
  var root = document.querySelector('[data-builder]');
  if (!root) { return; }

  var form     = root.querySelector('[data-builder-form]');
  var results  = root.querySelector('[data-builder-results]');
  var catEl    = document.querySelector('[data-builder-catalog]');
  var listId   = root.getAttribute('data-list-id');
  var listName = root.getAttribute('data-list-name');
  var count    = parseInt(root.getAttribute('data-result-count'), 10) || 4;

  var catalog = [];
  try { catalog = JSON.parse(catEl.textContent); } catch (e) { catalog = []; }

  function sample(arr, k) {
    var copy = arr.slice();
    for (var i = copy.length - 1; i > 0; i--) {
      var j = Math.floor(Math.random() * (i + 1));
      var t = copy[i]; copy[i] = copy[j]; copy[j] = t;
    }
    return copy.slice(0, Math.min(k, copy.length));
  }

  function tile(entry, item) {
    var url  = '/product.php?id=' + encodeURIComponent(item.item_id);
    var data = JSON.stringify(item).replace(/"/g, '&quot;');
    return '<article class="tile" data-product-scope>' +
      '<a class="tile__media" href="' + url + '" data-select-item data-item="' + data + '">' +
        '<div class="plate plate--sm" style="--plate-key:' + entry.color + ';">' +
          '<span class="plate__grid"></span>' +
          '<span class="plate__code">' + entry.code + '</span>' +
          '<span class="plate__icon">' + entry.icon + '</span>' +
          '<span class="plate__sku">' + item.item_id + '</span>' +
        '</div></a>' +
      '<div class="tile__body">' +
        '<div class="tile__tags">' +
          '<span class="chip chip--dept">' + (item.item_category || '') + '</span>' +
          (entry.terrain ? '<span class="chip">' + entry.terrain + '</span>' : '') +
        '</div>' +
        '<h3 class="tile__name"><a href="' + url + '" data-select-item data-item="' + data + '">' +
          item.item_name + '</a></h3>' +
        '<p class="tile__brand">' + entry.brand + (entry.weight ? ' · ' + entry.weight : '') + '</p>' +
        '<div class="tile__foot"><span class="price">' + SW.money(item.price) + '</span></div>' +
      '</div>' +
      '<div class="tile__actions">' +
        '<button class="btn btn--key btn--sm" data-add-to-cart data-item="' + data + '">Add to cart</button>' +
        '<button class="save" data-toggle-wishlist data-item="' + data + '" aria-label="Save">☆</button>' +
      '</div></article>';
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    var picks = sample(catalog, count);
    var items = picks.map(function (entry, i) {
      return Object.assign({}, entry.item, {
        index: i + 1, item_list_id: listId, item_list_name: listName
      });
    });

    if (!items.length) {
      results.innerHTML = '<div class="blank"><p>Nothing to recommend right now.</p></div>';
      results.style.display = 'block';
      return;
    }

    results.innerHTML =
      '<div class="bar"><h2>Your shortlist</h2><span class="bar__note">' + items.length + ' items</span></div>' +
      '<div class="rack rack--4">' +
        picks.map(function (entry, i) { return tile(entry, items[i]); }).join('') +
      '</div>';
    results.style.display = 'block';

    SW.pushEcommerce('view_item_list', {
      item_list_id:   listId,
      item_list_name: listName,
      items:          items
    });
    SW.bindCards(results);

    results.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
