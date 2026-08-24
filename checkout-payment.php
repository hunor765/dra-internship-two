<?php
/**
 * Checkout stage 2 — payment.
 *
 * dataLayer: add_payment_info on "Place order". The order is then built,
 * stashed in localStorage and handed to thank-you.php, which fires purchase.
 */
require_once __DIR__ . '/includes/functions.php';
$PAGE_TITLE = 'Checkout — Payment';
require __DIR__ . '/includes/header.php';
?>

<div class="stages">
  <span class="is-past">01 — Delivery ✓</span>
  <span class="is-now">02 — Payment</span>
  <span>03 — Confirmed</span>
</div>

<div id="empty-state" style="display:none;">
  <div class="blank">
    <p>Your cart is empty.</p>
    <a class="btn btn--ghost" href="/index.php">Back to the shop</a>
  </div>
</div>

<form id="pay-form" class="split" style="display:none;">
  <div class="form-panel">
    <h3>Payment method</h3>

    <label class="pick is-on" data-pay-option>
      <input type="radio" name="payment_type" value="iDEAL" checked>
      <span>
        <span class="pick__t">iDEAL</span><br>
        <span class="pick__d">Straight from your Dutch bank account. Most popular here by a distance.</span>
      </span>
    </label>

    <label class="pick" data-pay-option>
      <input type="radio" name="payment_type" value="Credit Card">
      <span>
        <span class="pick__t">Credit or debit card</span><br>
        <span class="pick__d">Visa, Mastercard. Dummy form — type anything.</span>
      </span>
    </label>

    <label class="pick" data-pay-option>
      <input type="radio" name="payment_type" value="Bancontact">
      <span>
        <span class="pick__t">Bancontact</span><br>
        <span class="pick__d">For our Belgian customers.</span>
      </span>
    </label>

    <label class="pick" data-pay-option>
      <input type="radio" name="payment_type" value="Klarna">
      <span>
        <span class="pick__t">Klarna — pay in 3</span><br>
        <span class="pick__d">Three interest-free instalments. Available over <?= money(100) ?>.</span>
      </span>
    </label>

    <div id="card-fields" style="display:none;margin-top:8px;">
      <div class="pair">
        <div class="field field--wide"><label for="p-num">Card number</label><input id="p-num" value="4242 4242 4242 4242"></div>
        <div class="field"><label for="p-exp">Expiry</label><input id="p-exp" value="09 / 29"></div>
        <div class="field"><label for="p-cvc">CVC</label><input id="p-cvc" value="123"></div>
      </div>
    </div>
  </div>

  <aside class="box">
    <p class="box__head">Order summary</p>
    <div class="box__body">
      <div data-summary-lines></div>
      <div class="line"><span>Subtotal</span><span data-subtotal>—</span></div>
      <div class="line line--off" data-discount-row style="display:none;">
        <span>Discount <span class="badge" data-coupon-tag></span></span><span data-discount>—</span>
      </div>
      <div class="line"><span>Delivery (<span data-tier>Standard</span>)</span><span data-shipping>Free</span></div>
      <div class="line"><span>VAT (21%, incl.)</span><span data-tax>—</span></div>
      <div class="line line--total"><span>Total</span><span data-total>—</span></div>
      <button type="submit" class="btn btn--key btn--block" style="margin-top:18px;">Place order</button>
      <a class="btn btn--ghost btn--block" href="/checkout-shipping.php" style="margin-top:8px;">Back to delivery</a>
    </div>
  </aside>
</form>

<script>
(function () {
  var form  = document.getElementById('pay-form');
  var empty = document.getElementById('empty-state');
  var cardFields;

  var EXPRESS = 14.50, STANDARD = 6.95, FREE_OVER = 120;
  var VAT_RATE = 0.21;   // Dutch VAT, already included in the displayed prices.

  function money(n) { return SW.money(n); }
  function tier()   { try { return localStorage.getItem('sw_shipping_tier') || 'Standard'; } catch (e) { return 'Standard'; } }

  function shipCost(afterDiscount) {
    var t = tier();
    if (t === 'Express') { return EXPRESS; }
    if (t === 'Click and Collect') { return 0; }
    return afterDiscount >= FREE_OVER ? 0 : STANDARD;
  }
  function payType() { var s = form.querySelector('input[name="payment_type"]:checked'); return s ? s.value : 'iDEAL'; }

  /* Prices are VAT-inclusive, so the tax figure reported to GA4 is the VAT
     component already contained in the total, not an amount added on top. */
  function vatWithin(grossTotal) {
    return SW.round2(grossTotal - (grossTotal / (1 + VAT_RATE)));
  }

  function renderSummary() {
    var cart = SW.getCart();
    form.querySelector('[data-summary-lines]').innerHTML = cart.map(function (i) {
      return '<div class="line"><span>' + i.item_name +
        (i.item_variant ? ' (' + i.item_variant + ')' : '') +
        ' × ' + i.quantity + '</span><span>' + money(i.price * i.quantity) + '</span></div>';
    }).join('');

    var t     = SW.orderTotals(cart);
    var ship  = shipCost(t.total);
    var gross = SW.round2(t.total + ship);

    form.querySelector('[data-tier]').textContent     = tier();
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
    form.querySelector('[data-tax]').textContent      = money(vatWithin(gross));
    form.querySelector('[data-total]').textContent    = money(gross);
  }

  SW_READY(function () {
    var cart = SW.getCart();
    if (!cart.length) { empty.style.display = 'block'; return; }

    form.style.display = 'grid';
    cardFields = document.getElementById('card-fields');
    renderSummary();

    form.querySelectorAll('[data-pay-option]').forEach(function (opt) {
      opt.addEventListener('click', function () {
        form.querySelectorAll('[data-pay-option]').forEach(function (o) { o.classList.remove('is-on'); });
        opt.classList.add('is-on');
        cardFields.style.display = payType() === 'Credit Card' ? 'block' : 'none';
      });
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();

      var cart = SW.getCart();
      if (!cart.length) { return; }

      var method = payType();
      var t      = SW.orderTotals(cart);
      var ship   = shipCost(t.total);
      var gross  = SW.round2(t.total + ship);

      var payload = {
        currency:     SW.currency,
        value:        t.total,
        payment_type: 'iDEAL',
        items:        cart
      };
      if (t.couponCode) { payload.coupon = t.couponCode; }
      SW.pushEcommerce('add_payment_info', payload);

      /* GA4 purchase value = discounted subtotal + shipping. VAT is already
         inside that figure, and is reported separately as `tax`. */
      var order = {
        transaction_id: 'SW-' + Date.now().toString().slice(-8) + '-' + Math.floor(Math.random() * 900 + 100),
        currency:       SW.currency,
        value:          gross,
        subtotal:       t.subtotal,
        discount:       t.discount,
        coupon:         t.couponCode,
        tax:            vatWithin(gross),
        shipping:       SW.round2(ship),
        shipping_tier:  tier(),
        payment_type:   method,
        items:          cart
      };

      try { localStorage.setItem('sw_last_order', JSON.stringify(order)); } catch (err) {}

      SW.clearCart();
      SW.setCoupon(null);

      setTimeout(function () { window.location.href = '/thank-you.php'; }, 120);
    });
  });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
