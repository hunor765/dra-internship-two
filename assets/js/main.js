/* ==========================================================================
 * Switchback Supply — cart, wishlist and GA4 dataLayer plumbing.
 *
 * There is NO backend and NO database. Cart, wishlist and the applied coupon
 * live in localStorage so they survive the full-page navigations of this
 * (deliberately traditional, non-SPA) site.
 *
 * ---------------------------------------------------------------------------
 * EVENTS THIS FILE IS ALLOWED TO PUSH
 *
 *   view_item_list      select_item         view_item
 *   add_to_cart         remove_from_cart    view_cart
 *   begin_checkout      add_shipping_info   add_payment_info
 *   purchase            refund              add_to_wishlist
 *   view_promotion      select_promotion    view_search_results
 *
 * login / logout / sign_up live in auth.js. Nothing else is pushed anywhere
 * on this site — page_view comes from the GA4 configuration tag on each real
 * page load, and consent changes go through gtag('consent','update').
 * ========================================================================== */

(function () {
  'use strict';

  window.dataLayer = window.dataLayer || [];

  var CURRENCY = window.SW_CURRENCY || 'EUR';
  var SYMBOL   = window.SW_SYMBOL   || '\u20AC';
  var GTM_ID   = window.GTM_ID;

  var CART_KEY   = 'sw_cart';
  var WISH_KEY   = 'sw_wishlist';
  var COUPON_KEY = 'sw_coupon';
  var RECENT_KEY = 'sw_recent';

  /* ----------------------------------------------------------------------
   * GTM readiness gate
   *
   * Every event is held until the GTM container has actually loaded (i.e.
   * window.google_tag_manager[GTM_ID] exists). Interaction events fire
   * immediately once GTM is up; the page-load view_* events queued in the
   * markup are flushed the moment it becomes ready.
   *
   * A ~10s fallback releases anything still queued even if GTM never loads
   * (blocked by an extension, offline) so the site keeps working.
   * -------------------------------------------------------------------- */
  var _gtmReady   = false;
  var _readyQueue = [];

  function gtmIsLoaded() {
    return !!(window.google_tag_manager && GTM_ID && window.google_tag_manager[GTM_ID]);
  }
  function markGtmReady() {
    if (_gtmReady) { return; }
    _gtmReady = true;
    _readyQueue.splice(0).forEach(function (fn) { try { fn(); } catch (e) {} });
  }
  function runWhenGtmReady(fn) {
    if (_gtmReady) { fn(); return; }
    _readyQueue.push(fn);
  }
  (function pollGtm(attempt) {
    if (gtmIsLoaded())  { markGtmReady(); return; }
    if (attempt >= 100) { markGtmReady(); return; }   // ~10s safety fallback
    setTimeout(function () { pollGtm(attempt + 1); }, 100);
  })(0);

  /* ----------------------------------------------------------------------
   * Storage helpers
   * -------------------------------------------------------------------- */
  function read(key) {
    try { return JSON.parse(localStorage.getItem(key)) || []; }
    catch (e) { return []; }
  }
  function write(key, value) {
    try { localStorage.setItem(key, JSON.stringify(value)); } catch (e) {}
  }

  function getCart()       { return read(CART_KEY); }
  function saveCart(c)     { write(CART_KEY, c); refreshCounts(); }
  function getWishlist()   { return read(WISH_KEY); }
  function saveWishlist(w) { write(WISH_KEY, w); refreshCounts(); }

  /* A stable line key: same product + same variant collapse into one line. */
  function lineKey(item) {
    return item.item_id + '::' + (item.item_variant || '');
  }

  function round2(n) { return Math.round((+n || 0) * 100) / 100; }
  function money(n)  { return SYMBOL + round2(n).toFixed(2); }

  /* ----------------------------------------------------------------------
   * GA4 ecommerce push
   *
   * Always clears the previous ecommerce object before pushing a new one,
   * which is the documented GA4 practice — without it, parameters from the
   * last event survive into this one and GTM reads stale item data.
   * -------------------------------------------------------------------- */
  function pushEcommerce(eventName, ecommerce) {
    runWhenGtmReady(function () {
      window.dataLayer.push({ ecommerce: null });
      window.dataLayer.push({
        event: eventName,
        ecommerce: ecommerce
      });
    });
  }

  /* Account events (login / logout / sign_up) carry no ecommerce object, so
   * they get a flat push. Exposed for auth.js — nothing else may use it. */
  function pushAccountEvent(eventName, params) {
    runWhenGtmReady(function () {
      window.dataLayer.push(Object.assign({ event: eventName }, params || {}));
    });
  }

  function cartValue(cart) {
    return round2(cart.reduce(function (sum, i) {
      return sum + (i.price * i.quantity);
    }, 0));
  }

  /* ----------------------------------------------------------------------
   * Coupons
   *
   * A single applied coupon lives in localStorage. It reduces the order value
   * and rides through the funnel as the GA4 `coupon` param. The coupon table
   * is injected by the server (window.SW_COUPONS).
   * -------------------------------------------------------------------- */
  function getCoupon() {
    try { return JSON.parse(localStorage.getItem(COUPON_KEY)) || null; }
    catch (e) { return null; }
  }
  function setCoupon(c) {
    try {
      if (c) { localStorage.setItem(COUPON_KEY, JSON.stringify(c)); }
      else   { localStorage.removeItem(COUPON_KEY); }
    } catch (e) {}
  }
  function findCoupon(code) {
    var all = window.SW_COUPONS || {};
    return all[(code || '').trim().toUpperCase()] || null;
  }
  function couponDiscount(subtotal, coupon) {
    coupon = coupon || getCoupon();
    if (!coupon) { return 0; }
    var d = coupon.type === 'percent' ? subtotal * (coupon.amount / 100) : coupon.amount;
    return round2(Math.min(d, subtotal));
  }
  /* One source of truth for order money across the funnel pages. */
  function orderTotals(cart) {
    cart = cart || getCart();
    var subtotal = cartValue(cart);
    var coupon   = getCoupon();
    var discount = couponDiscount(subtotal, coupon);
    return {
      subtotal:   subtotal,
      discount:   discount,
      total:      round2(subtotal - discount),
      coupon:     coupon,
      couponCode: coupon ? coupon.code : null
    };
  }

  /* ----------------------------------------------------------------------
   * Header counts
   * -------------------------------------------------------------------- */
  function refreshCounts() {
    var cartQty = getCart().reduce(function (n, i) { return n + i.quantity; }, 0);
    var wishQty = getWishlist().length;
    document.querySelectorAll('[data-cart-count]').forEach(function (el) {
      el.textContent = cartQty;
    });
    document.querySelectorAll('[data-wishlist-count]').forEach(function (el) {
      el.textContent = wishQty;
    });
  }

  function itemFromEl(el) {
    try { return JSON.parse(el.getAttribute('data-item')); }
    catch (e) { return null; }
  }

  /* ----------------------------------------------------------------------
   * Item configurator
   *
   * A product scope ([data-product-scope]) may carry a primary variant
   * ([data-variant-select]) plus any number of configurator option groups
   * ([data-config-option]). Each <option> can declare a data-price delta.
   * Every chosen option folds into a single readable item_variant and the
   * price moves by the sum of the deltas, so the configured price + variant
   * ride through the whole funnel.
   * -------------------------------------------------------------------- */
  function applyConfiguration(item, scope) {
    if (!item || !scope || !scope.querySelector) { return item; }
    var parts = [];
    var delta = 0;

    var variantSel = scope.querySelector('[data-variant-select]');
    if (variantSel && variantSel.value) {
      parts.push(variantSel.options[variantSel.selectedIndex].text);
    }
    scope.querySelectorAll('[data-config-option]').forEach(function (sel) {
      var opt = sel.options[sel.selectedIndex];
      if (!opt) { return; }
      parts.push(opt.getAttribute('data-name') || opt.text);
      delta += parseFloat(opt.getAttribute('data-price')) || 0;
    });

    if (parts.length) { item.item_variant = parts.join(' / '); }
    if (delta)        { item.price = round2(item.price + delta); }
    return item;
  }

  /* Live-update the configured unit price shown on the product page. */
  function wireConfigurators() {
    document.querySelectorAll('[data-product-scope]').forEach(function (scope) {
      var priceEl = scope.querySelector('[data-live-price]');
      var addBtn  = scope.querySelector('[data-add-to-cart]');
      if (!priceEl || !addBtn) { return; }

      var base    = (itemFromEl(addBtn) || {}).price || 0;
      var selects = scope.querySelectorAll('[data-variant-select],[data-config-option]');

      function update() {
        var delta = 0;
        scope.querySelectorAll('[data-config-option]').forEach(function (sel) {
          var opt = sel.options[sel.selectedIndex];
          if (opt) { delta += parseFloat(opt.getAttribute('data-price')) || 0; }
        });
        priceEl.textContent = money(base + delta);
      }
      selects.forEach(function (sel) { sel.addEventListener('change', update); });
      update();
    });
  }

  /* ----------------------------------------------------------------------
   * Recently viewed
   *
   * Product pages record themselves; any [data-recently-viewed] container is
   * filled with cards and fires a view_item_list for the "Recently Viewed"
   * list. Cards reuse the standard markup so the binders below wire them.
   * -------------------------------------------------------------------- */
  function getRecent() { return read(RECENT_KEY); }
  function recordRecent(item) {
    if (!item || !item.item_id) { return; }
    var list = getRecent().filter(function (i) { return i.item_id !== item.item_id; });
    list.unshift(item);
    write(RECENT_KEY, list.slice(0, 8));
  }
  function recordCurrentProduct() {
    var scope = document.querySelector('[data-recent-item]');
    if (!scope) { return; }
    try { recordRecent(JSON.parse(scope.getAttribute('data-recent-item'))); }
    catch (e) {}
  }
  function renderRecentlyViewed() {
    var host = document.querySelector('[data-recently-viewed]');
    if (!host) { return; }
    var exclude = host.getAttribute('data-exclude') || '';
    var items   = getRecent().filter(function (i) { return i.item_id !== exclude; }).slice(0, 4);

    if (!items.length) { host.style.display = 'none'; return; }
    host.style.display = '';

    var listId = 'recently_viewed', listName = 'Recently Viewed';
    var payload = items.map(function (it, i) {
      return Object.assign({}, it, {
        index: i + 1, item_list_id: listId, item_list_name: listName
      });
    });

    host.innerHTML =
      '<div class="bar"><h2>Recently viewed</h2></div>' +
      '<div class="rack rack--4">' + payload.map(function (it) {
        var url  = '/product.php?id=' + encodeURIComponent(it.item_id);
        var data = JSON.stringify(it).replace(/"/g, '&quot;');
        return '<article class="tile" data-product-scope>' +
          '<a class="tile__media" href="' + url + '" data-select-item data-item="' + data + '">' +
            '<div class="plate plate--sm" style="--plate-key:#C8FF3D;">' +
              '<span class="plate__grid"></span>' +
              '<span class="plate__icon">\u26F0</span>' +
              '<span class="plate__sku">' + it.item_id + '</span>' +
            '</div></a>' +
          '<div class="tile__body">' +
            '<div class="tile__tags"><span class="chip chip--dept">' + (it.item_category || '') + '</span></div>' +
            '<h3 class="tile__name"><a href="' + url + '" data-select-item data-item="' + data + '">' +
              it.item_name + '</a></h3>' +
            '<div class="tile__foot"><span class="price">' + money(it.price) + '</span></div>' +
          '</div>' +
          '<div class="tile__actions">' +
            '<button class="btn btn--key btn--sm" data-add-to-cart data-item="' + data + '">Add to cart</button>' +
            '<button class="save" data-toggle-wishlist data-item="' + data + '" aria-label="Save">\u2606</button>' +
          '</div></article>';
      }).join('') + '</div>';

    pushEcommerce('view_item_list', {
      item_list_id:   listId,
      item_list_name: listName,
      items:          payload
    });

    bindProductControls(host);
  }

  /* ======================================================================
   * ADD TO CART
   * ==================================================================== */
  function addToCart(item) {
    var cart = getCart();
    var key  = lineKey(item);
    var existing = cart.find(function (i) { return lineKey(i) === key; });

    if (existing) { existing.quantity += item.quantity; }
    else          { cart.push(item); }
    saveCart(cart);

    pushEcommerce('add_to_cart', {
      currency: CURRENCY,
      value:    round2(item.price * item.quantity).toFixed(2),
      items:    [item]
    });
  }

  /* ======================================================================
   * REMOVE FROM CART
   * ==================================================================== */
  function removeFromCart(key) {
    var cart = getCart();
    var item = cart.find(function (i) { return lineKey(i) === key; });
    if (!item) { return; }

    cart = cart.filter(function (i) { return lineKey(i) !== key; });
    saveCart(cart);

    pushEcommerce('remove_from_cart', {
      currency: CURRENCY,
      value:    round2(item.price * item.quantity),
      items:    [item]
    });
    if (typeof window.renderCart === 'function') { window.renderCart(); }
  }

  /* ======================================================================
   * CHANGE QUANTITY — fires add_to_cart or remove_from_cart on the DELTA,
   * never on the new total. A 2 → 5 change is an add_to_cart of 3.
   * ==================================================================== */
  function changeQty(key, newQty) {
    var cart = getCart();
    var item = cart.find(function (i) { return lineKey(i) === key; });
    if (!item) { return; }
    newQty = Math.max(1, parseInt(newQty, 10) || 1);

    var delta = newQty - item.quantity;
    if (delta === 0) { return; }

    var deltaItem = Object.assign({}, item, { quantity: newQty });
    item.quantity = newQty;
    saveCart(cart);

    pushEcommerce(delta > 0 ? 'add_to_cart' : 'remove_from_cart', {
      currency: CURRENCY,
      value:    round2(deltaItem.price * deltaItem.quantity),
      items:    [deltaItem]
    });
    if (typeof window.renderCart === 'function') { window.renderCart(); }
  }

  /* ======================================================================
   * WISHLIST
   *
   * GA4 defines add_to_wishlist and nothing for the reverse, so removing an
   * item updates storage silently.
   * ==================================================================== */
  function toggleWishlist(item) {
    var wl  = getWishlist();
    var key = lineKey(item);
    var stored = wl.find(function (i) { return lineKey(i) === key; });

    if (stored) {
      saveWishlist(wl.filter(function (i) { return lineKey(i) !== key; }));
      return false;   // removed — no event
    }
    wl.push(item);
    saveWishlist(wl);

    pushEcommerce('add_to_wishlist', {
      currency: CURRENCY,
      value:    round2(item.price * item.quantity),
      items:    [item]
    });

    // Feeds the signed-in user's "last category wishlisted" stat.
    if (window.SW_USER && typeof window.SW_USER.recordWishlist === 'function') {
      window.SW_USER.recordWishlist(item);
    }
    return true;      // added
  }

  function removeFromWishlist(item) {
    var wl  = getWishlist();
    var key = lineKey(item);
    saveWishlist(wl.filter(function (i) { return lineKey(i) !== key; }));
  }

  /* ======================================================================
   * SELECT ITEM — a product card clicked inside a list. The list identity
   * travels on the item itself, which is what lets GA4 attribute the click
   * back to the impression.
   * ==================================================================== */
  function selectItem(item) {
    pushEcommerce('select_item', {
      item_list_id:   item.item_list_id,
      item_list_name: item.item_list_name,
      items:          [item]
    });
  }

  /* ======================================================================
   * Binders
   * ==================================================================== */
  /* Bind-once guard.
   *
   * Page scripts render their own card grids and call SW.bindCards() on them;
   * initPage() then sweeps the whole document. Without this, anything caught
   * by both passes would fire its event twice. */
  function bindOnce(el, key) {
    var flag = '__sw_' + key;
    if (el[flag]) { return false; }
    el[flag] = true;
    return true;
  }

  function bindProductControls(root) {
    root = root || document;

    /* Add to cart */
    root.querySelectorAll('[data-add-to-cart]').forEach(function (btn) {
      if (!bindOnce(btn, 'cart')) { return; }
      btn.addEventListener('click', function () {
        var item = itemFromEl(btn);
        if (!item) { return; }

        var scope    = btn.closest('[data-product-scope]') || document;
        var qtyInput = scope.querySelector('[data-qty-input]');

        applyConfiguration(item, scope);
        if (qtyInput) {
          item.quantity = Math.max(1, parseInt(qtyInput.value, 10) || 1);
        }
        addToCart(item);
        flash(btn, 'Added');
      });
    });

    /* Wishlist toggle */
    root.querySelectorAll('[data-toggle-wishlist]').forEach(function (btn) {
      var scope = btn.closest('[data-product-scope]');

      function currentItem() {
        var it = itemFromEl(btn);
        return it ? applyConfiguration(it, scope) : it;
      }
      function reflect() {
        var it = currentItem();
        var active = it && getWishlist().some(function (i) { return lineKey(i) === lineKey(it); });
        btn.classList.toggle('is-on', !!active);
        btn.textContent = active ? '\u2605' : '\u2606';
      }

      reflect();
      if (!bindOnce(btn, 'wish')) { return; }
      if (scope) {
        scope.querySelectorAll('[data-variant-select],[data-config-option]').forEach(function (sel) {
          sel.addEventListener('change', reflect);
        });
      }
      btn.addEventListener('click', function () {
        var it = currentItem();
        if (!it) { return; }
        var on = toggleWishlist(it);
        btn.classList.toggle('is-on', on);
        btn.textContent = on ? '\u2605' : '\u2606';
      });
    });

    /* Card clicks — select_item, then the navigation proceeds normally. */
    root.querySelectorAll('[data-select-item]').forEach(function (link) {
      if (!bindOnce(link, 'select')) { return; }
      link.addEventListener('click', function () {
        var item = itemFromEl(link);
        if (item) { selectItem(item); }
      });
    });

    /* Promotion clicks — select_promotion */
    root.querySelectorAll('[data-select-promotion]').forEach(function (link) {
      if (!bindOnce(link, 'promo')) { return; }
      link.addEventListener('click', function () {
        var promo;
        try { promo = JSON.parse(link.getAttribute('data-promotion')); }
        catch (e) { return; }
        pushEcommerce('select_promotion', promo);
      });
    });
  }

  /* ======================================================================
   * PAGE INIT
   * ==================================================================== */
  function initPage() {
    refreshCounts();

    /* Record the current product and paint "Recently viewed" before the
       binders run, so injected cards get wired by the same pass. */
    recordCurrentProduct();

    /* Flush the page-load view_* queue. These wait for GTM exactly like
       interaction events, and order is preserved. */
    var pending = window.SW_PENDING_EVENTS || [];
    pending.forEach(function (evt) {
      runWhenGtmReady(function () {
        window.dataLayer.push({ ecommerce: null });
        window.dataLayer.push(evt);
      });
    });
    window.SW_PENDING_EVENTS = [];

    bindProductControls(document);
    renderRecentlyViewed();
    wireConfigurators();

    if (window.SW_USER && typeof window.SW_USER.onPage === 'function') {
      window.SW_USER.onPage();
    }
  }

  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn);
    } else {
      fn();
    }
  }
  ready(initPage);

  /* Small visual confirmation on a button press. */
  function flash(btn, text) {
    var original = btn.getAttribute('data-label') || btn.textContent;
    if (!btn.getAttribute('data-label')) { btn.setAttribute('data-label', original.trim()); }
    btn.textContent = text;
    setTimeout(function () { btn.textContent = btn.getAttribute('data-label'); }, 1200);
  }

  /* ----------------------------------------------------------------------
   * Public API used by individual page scripts.
   * -------------------------------------------------------------------- */
  window.SW = {
    getCart: getCart,
    saveCart: saveCart,
    clearCart: function () { write(CART_KEY, []); refreshCounts(); },
    getWishlist: getWishlist,
    saveWishlist: saveWishlist,
    removeFromCart: removeFromCart,
    removeFromWishlist: removeFromWishlist,
    changeQty: changeQty,
    toggleWishlist: toggleWishlist,
    addToCart: addToCart,
    lineKey: lineKey,
    cartValue: cartValue,
    orderTotals: orderTotals,
    getCoupon: getCoupon,
    setCoupon: setCoupon,
    findCoupon: findCoupon,
    couponDiscount: couponDiscount,
    getRecent: getRecent,
    applyConfiguration: applyConfiguration,
    bindCards: bindProductControls,
    pushEcommerce: pushEcommerce,
    pushAccountEvent: pushAccountEvent,
    refreshCounts: refreshCounts,
    round2: round2,
    money: money,
    currency: CURRENCY,
    symbol: SYMBOL,
    ready: ready
  };
})();
