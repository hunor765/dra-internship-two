<?php
/**
 * Saved items, rendered client-side from localStorage.
 *
 * dataLayer: view_item_list on load (list "wishlist"), add_to_cart when moved
 * across, select_item on a click through.
 *
 * GA4 defines add_to_wishlist but nothing for removing, so the remove button
 * updates storage silently.
 */
require_once __DIR__ . '/includes/functions.php';
$PAGE_TITLE = 'Saved';
require __DIR__ . '/includes/header.php';
?>

<nav class="trail"><a href="/index.php">Home</a> / Saved</nav>
<div class="bar"><h1>Saved kit</h1></div>

<div id="wishlist-root"></div>

<script>
(function () {
  var root = document.getElementById('wishlist-root');

  function money(n) { return SW.money(n); }

  function render() {
    var wl = SW.getWishlist();
    root.innerHTML = '';

    if (!wl.length) {
      root.innerHTML =
        '<div class="blank"><p>Nothing saved yet.</p>' +
        '<a class="btn btn--ghost" href="/index.php">Find something</a></div>';
      return;
    }

    var rack = document.createElement('div');
    rack.className = 'rack rack--4';

    wl.forEach(function (item, i) {
      var url  = '/product.php?id=' + encodeURIComponent(item.item_id);
      var data = JSON.stringify(Object.assign({}, item, {
        index: i + 1, item_list_id: 'wishlist', item_list_name: 'Wishlist'
      })).replace(/"/g, '&quot;');

      var tile = document.createElement('article');
      tile.className = 'tile';
      tile.innerHTML =
        '<a class="tile__media" href="' + url + '" data-select-item data-item="' + data + '">' +
          '<div class="plate plate--sm" style="--plate-key:#C8FF3D;">' +
            '<span class="plate__grid"></span><span class="plate__icon">⛰</span>' +
            '<span class="plate__sku">' + item.item_id + '</span>' +
          '</div></a>' +
        '<div class="tile__body">' +
          '<div class="tile__tags"><span class="chip chip--dept">' + (item.item_category || '') + '</span></div>' +
          '<h3 class="tile__name"><a href="' + url + '" data-select-item data-item="' + data + '">' +
            item.item_name + '</a></h3>' +
          (item.item_variant ? '<p class="tile__brand">' + item.item_variant + '</p>' : '') +
          '<div class="tile__foot"><span class="price">' + money(item.price) + '</span></div>' +
        '</div>' +
        '<div class="tile__actions">' +
          '<button class="btn btn--key btn--sm" data-move="' + i + '">Add to cart</button>' +
          '<button class="save is-on" data-drop="' + i + '" aria-label="Remove">✕</button>' +
        '</div>';
      rack.appendChild(tile);
    });

    root.appendChild(rack);

    root.querySelectorAll('[data-move]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var item = SW.getWishlist()[+btn.getAttribute('data-move')];
        if (!item) { return; }
        SW.addToCart(Object.assign({}, item));   // fires add_to_cart
        btn.textContent = 'Added';
        setTimeout(function () { btn.textContent = 'Add to cart'; }, 1200);
      });
    });

    root.querySelectorAll('[data-drop]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var item = SW.getWishlist()[+btn.getAttribute('data-drop')];
        if (item) { SW.removeFromWishlist(item); }   // storage only, no event
        render();
      });
    });

    SW.bindCards(root);
  }

  SW.ready(function () {
    render();

    var wl = SW.getWishlist();
    if (wl.length) {
      SW.pushEcommerce('view_item_list', {
        item_list_id:   'wishlist',
        item_list_name: 'Wishlist',
        items: wl.map(function (it, i) {
          return Object.assign({}, it, {
            index: i + 1, item_list_id: 'wishlist', item_list_name: 'Wishlist'
          });
        })
      });
    }
  });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
