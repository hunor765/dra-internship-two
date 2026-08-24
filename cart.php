<?php
/**
 * Cart. Lives in localStorage, so lines and view_cart are client-side.
 *
 * dataLayer: view_cart (on load, only when non-empty), remove_from_cart,
 *            add_to_cart (quantity up), begin_checkout.
 *
 * A promo code is a real feature with no event of its own — the code reaches
 * GA4 as the `coupon` parameter on the funnel events instead.
 */
require_once __DIR__ . '/includes/functions.php';
$PAGE_TITLE = 'Cart';
require __DIR__ . '/includes/header.php';
?>

<nav class="trail"><a href="/index.php">Home</a> / Cart</nav>
<div class="bar"><h1>Your cart</h1></div>

<div id="cart-root"></div>

<template id="cart-tpl">
  <div class="split">
    <div class="rows" data-lines></div>

    <aside class="box">
      <p class="box__head">Order summary</p>
      <div class="box__body">
        <div class="line"><span>Subtotal</span><span data-subtotal>—</span></div>
        <div class="line line--off" data-discount-row style="display:none;">
          <span>Discount <span class="badge" data-coupon-tag></span></span><span data-discount>—</span>
        </div>
        <div class="line"><span>Shipping</span><span>Next step</span></div>
        <div class="line line--total"><span>Total</span><span data-total>—</span></div>

        <div class="code">
          <div class="code__row">
            <input type="text" data-coupon-input placeholder="PROMO CODE" aria-label="Promo code" autocomplete="off">
            <button type="button" class="btn btn--ghost btn--sm" data-coupon-apply>Apply</button>
          </div>
          <div class="code__msg" data-coupon-msg></div>
        </div>

        <a class="btn btn--key btn--block" href="/checkout-shipping.php" data-begin-checkout
           style="margin-top:18px;">Checkout</a>
        <a class="btn btn--ghost btn--block" href="/index.php" style="margin-top:8px;">Keep shopping</a>
      </div>
    </aside>
  </div>
</template>

<script>
(function () {
  var root = document.getElementById('cart-root');

  function money(n) { return SW.money(n); }

  window.renderCart = function () {
    var cart = SW.getCart();
    root.innerHTML = '';

    if (!cart.length) {
      root.innerHTML =
        '<div class="blank"><p>Your cart is empty.</p>' +
        '<a class="btn btn--ghost" href="/index.php">Start shopping</a></div>';
      return;
    }

    var tpl   = document.getElementById('cart-tpl').content.cloneNode(true);
    var lines = tpl.querySelector('[data-lines]');

    cart.forEach(function (item) {
      var key = SW.lineKey(item);
      var row = document.createElement('div');
      row.className = 'row-item';
      row.innerHTML =
        '<div class="plate plate--sm" style="--plate-key:#C8FF3D;">' +
          '<span class="plate__grid"></span><span class="plate__icon" style="font-size:1.3rem;">⛰</span></div>' +
        '<div>' +
          '<p class="row-item__name">' + item.item_name + '</p>' +
          (item.item_variant ? '<p class="row-item__meta">' + item.item_variant + '</p>' : '') +
          '<p class="row-item__meta">' + item.item_id + ' · ' + money(item.price) + ' each</p>' +
          '<div class="row-item__ctl">' +
            '<label for="q-' + encodeURIComponent(key) + '">Qty</label>' +
            '<input id="q-' + encodeURIComponent(key) + '" type="number" min="1" value="' +
              item.quantity + '" data-qty="' + encodeURIComponent(key) + '">' +
            '<button type="button" class="textbtn" data-remove="' + encodeURIComponent(key) + '">Remove</button>' +
          '</div>' +
        '</div>' +
        '<div class="row-item__sum">' + money(item.price * item.quantity) + '</div>';
      lines.appendChild(row);
    });

    root.appendChild(tpl);

    root.querySelectorAll('[data-remove]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        SW.removeFromCart(decodeURIComponent(btn.getAttribute('data-remove')));
      });
    });
    root.querySelectorAll('[data-qty]').forEach(function (input) {
      input.addEventListener('change', function () {
        SW.changeQty(decodeURIComponent(input.getAttribute('data-qty')), input.value);
      });
    });

    function updateSummary() {
      var t = SW.orderTotals(SW.getCart());
      root.querySelector('[data-subtotal]').textContent = money(t.subtotal);
      root.querySelector('[data-total]').textContent    = money(t.total);

      var dr = root.querySelector('[data-discount-row]');
      if (t.discount > 0) {
        dr.style.display = '';
        root.querySelector('[data-discount]').textContent   = '−' + money(t.discount);
        root.querySelector('[data-coupon-tag]').textContent = t.couponCode || '';
      } else {
        dr.style.display = 'none';
      }

      var msg   = root.querySelector('[data-coupon-msg]');
      var input = root.querySelector('[data-coupon-input]');
      if (t.coupon) {
        if (input) { input.value = t.couponCode; }
        msg.innerHTML = '<span class="code__ok">' + t.couponCode + ' — ' + (t.coupon.label || '') +
          '</span> <button type="button" class="textbtn" data-coupon-remove>Remove</button>';
        var rm = msg.querySelector('[data-coupon-remove]');
        if (rm) { rm.addEventListener('click', function () { SW.setCoupon(null); updateSummary(); }); }
      } else {
        msg.textContent = '';
      }
    }

    var applyBtn = root.querySelector('[data-coupon-apply]');
    if (applyBtn) {
      applyBtn.addEventListener('click', function () {
        var input = root.querySelector('[data-coupon-input]');
        var msg   = root.querySelector('[data-coupon-msg]');
        var code  = (input.value || '').trim();
        if (!code) { return; }

        var found = SW.findCoupon(code);
        if (found) { SW.setCoupon(found); updateSummary(); }
        else { msg.innerHTML = '<span class="code__err">' + code + ' is not a valid code.</span>'; }
      });
    }

    updateSummary();

    /* begin_checkout is bound here and ONLY here. */
    var checkoutBtn = root.querySelector('[data-begin-checkout]');
    if (checkoutBtn) {
      checkoutBtn.addEventListener('click', function () {
        var t = SW.orderTotals(SW.getCart());
        var payload = { currency: SW.currency, value: t.total, items: SW.getCart() };
        if (t.couponCode) { payload.coupon = t.couponCode; }
        SW.pushEcommerce('begin_checkout', payload);
      });
    }
  };

  SW_READY(function () {
    renderCart();

    var cart = SW.getCart();
    if (cart.length) {
      SW.pushEcommerce('view_cart', {
        currency: SW.currency,
        value:    SW.cartValue(cart),
        items:    cart
      });
    }
  });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
