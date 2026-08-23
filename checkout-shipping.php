<?php
/**
 * Checkout stage 1 — delivery.
 *
 * dataLayer: add_shipping_info on "Continue to payment", carrying the chosen
 * tier as the GA4 shipping_tier parameter.
 */
require_once __DIR__ . '/includes/functions.php';
$PAGE_TITLE = 'Checkout — Delivery';
require __DIR__ . '/includes/header.php';
?>

<div class="stages">
  <span class="is-now">01 — Delivery</span>
  <span>02 — Payment</span>
  <span>03 — Confirmed</span>
</div>

<div id="empty-state" style="display:none;">
  <div class="blank">
    <p>Your cart is empty.</p>
    <a class="btn btn--ghost" href="/index.php">Back to the shop</a>
  </div>
</div>

<form id="ship-form" class="split" style="display:none;">
  <div class="form-panel">
    <h3>Delivery address</h3>
    <div class="pair">
      <div class="field"><label for="s-first">First name</label><input id="s-first" name="first" value="Sanne" required></div>
      <div class="field"><label for="s-last">Last name</label><input id="s-last" name="last" value="de Vries" required></div>
      <div class="field field--wide"><label for="s-email">Email</label><input id="s-email" name="email" type="email" value="sanne@example.com" required></div>
      <div class="field field--wide"><label for="s-addr">Street and number</label><input id="s-addr" name="address" value="Prinsengracht 118-B" required></div>
      <div class="field"><label for="s-city">City</label><input id="s-city" name="city" value="Amsterdam" required></div>
      <div class="field"><label for="s-zip">Postcode</label><input id="s-zip" name="zip" value="1015 EA" required></div>
      <div class="field field--wide">
        <label for="s-country">Country</label>
        <select id="s-country" name="country">
          <option>Netherlands</option>
          <option>Belgium</option>
          <option>Germany</option>
          <option>France</option>
        </select>
      </div>
    </div>

    <h3 style="margin-top:26px;">Delivery method</h3>
    <label class="pick is-on" data-ship-option>
      <input type="radio" name="shipping_tier" value="Standard" checked>
      <span>
        <span class="pick__t">Standard — free over <?= money(120) ?></span><br>
        <span class="pick__d">2–4 working days across the EU. <?= money(6.95) ?> under <?= money(120) ?>.</span>
      </span>
    </label>
    <label class="pick" data-ship-option>
      <input type="radio" name="shipping_tier" value="Express">
      <span>
        <span class="pick__t">Express — <?= money(14.50) ?></span><br>
        <span class="pick__d">Next working day to NL and BE, two days elsewhere.</span>
      </span>
    </label>
    <label class="pick" data-ship-option>
      <input type="radio" name="shipping_tier" value="Click and Collect">
      <span>
        <span class="pick__t">Collect from a workshop — free</span><br>
        <span class="pick__d">Ready from 11:00 the next working day at any of our <?= count($LOCATIONS) ?> sites.</span>
      </span>
    </label>
  </div>

  <aside class="box">
    <p class="box__head">Order summary</p>
    <div class="box__body">
      <div data-summary-lines></div>
      <div class="line"><span>Subtotal</span><span data-subtotal>—</span></div>
      <div class="line line--off" data-discount-row style="display:none;">
        <span>Discount <span class="badge" data-coupon-tag></span></span><span data-discount>—</span>
      </div>
      <div class="line"><span>Delivery</span><span data-shipping>Free</span></div>
      <div class="line line--total"><span>Total</span><span data-total>—</span></div>
      <button type="submit" class="btn btn--key btn--block" style="margin-top:18px;">Continue to payment</button>
      <a class="btn btn--ghost btn--block" href="/cart.php" style="margin-top:8px;">Back to cart</a>
    </div>
  </aside>
</form>

<script>
(function () {
  var form  = document.getElementById('ship-form');
  var empty = document.getElementById('empty-state');

  var EXPRESS = 14.50, STANDARD = 6.95, FREE_OVER = 120;

  function money(n) { return SW.money(n); }
  function tier()   { var s = form.querySelector('input[name="shipping_tier"]:checked'); return s ? s.value : 'Standard'; }

  function shipCost(subtotalAfterDiscount) {
    var t = tier();
    if (t === 'Express') { return EXPRESS; }
    if (t === 'Click and Collect') { return 0; }
    return subtotalAfterDiscount >= FREE_OVER ? 0 : STANDARD;
  }

  function renderSummary() {
    var cart = SW.getCart();
    form.querySelector('[data-summary-lines]').innerHTML = cart.map(function (i) {
      return '<div class="line"><span>' + i.item_name +
        (i.item_variant ? ' (' + i.item_variant + ')' : '') +
        ' × ' + i.quantity + '</span><span>' + money(i.price * i.quantity) + '</span></div>';
    }).join('');

    var t    = SW.orderTotals(cart);
    var ship = shipCost(t.total);

    form.querySelector('[data-subtotal]').textContent = money(t.subtotal);
    var dr = form.querySelector('[data-discount-row]');
    if (t.discount > 0) {
      dr.style.display = '';
      form.querySelector('[data-discount]').textContent   = '−' + money(t.discount);
      form.querySelector('[data-coupon-tag]').textContent = t.couponCode || '';
    } else {
      dr.style.display = 'none';
    }
    form.querySelector('[data-shipping]').textContent = ship ? money(ship) : 'Free';
    form.querySelector('[data-total]').textContent    = money(t.total + ship);
  }

  SW.ready(function () {
    var cart = SW.getCart();
    if (!cart.length) { empty.style.display = 'block'; return; }

    form.style.display = 'grid';
    renderSummary();

    form.querySelectorAll('[data-ship-option]').forEach(function (opt) {
      opt.addEventListener('click', function () {
        form.querySelectorAll('[data-ship-option]').forEach(function (o) { o.classList.remove('is-on'); });
        opt.classList.add('is-on');
        setTimeout(renderSummary, 0);
      });
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      var chosen = tier();
      try { localStorage.setItem('sw_shipping_tier', chosen); } catch (err) {}

      var t = SW.orderTotals(SW.getCart());
      var payload = {
        currency: SW.currency,
        value:    t.total,
        items:    SW.getCart()
      };
      if (t.couponCode) { payload.coupon = t.couponCode; }
      SW.pushEcommerce('add_shipping_info', payload);

      /* Let the push reach GTM before the browser unloads this document. */
      setTimeout(function () { window.location.href = '/checkout-payment.php'; }, 120);
    });
  });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
