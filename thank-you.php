<?php
/**
 * Order confirmation.
 *
 * dataLayer: purchase — fired ONCE, on load, from the stored order. The
 * transaction id is recorded after firing so a refresh cannot double-count.
 */
require_once __DIR__ . '/includes/functions.php';
$PAGE_TITLE = 'Order confirmed';
require __DIR__ . '/includes/header.php';
?>

<div id="no-order" style="display:none;">
  <div class="blank">
    <p>No recent order found.</p>
    <a class="btn btn--ghost" href="/index.php">Back to the shop</a>
  </div>
</div>

<div id="receipt" class="confirm" style="display:none;">
  <div class="confirm__flag">
    <h1>Order confirmed</h1>
    <p>Ref <span data-order-id></span></p>
  </div>

  <div class="confirm__box">
    <div class="line"><span>Payment method</span><span data-payment></span></div>
    <div class="line"><span>Delivery method</span><span data-tier></span></div>
    <hr style="border:0;border-top:1px solid var(--edge);margin:14px 0;">
    <div data-lines></div>
    <div class="line line--off" data-discount-row style="display:none;">
      <span>Discount <span class="badge" data-coupon-tag></span></span><span data-discount></span>
    </div>
    <div class="line"><span>Delivery</span><span data-shipping></span></div>
    <div class="line"><span>VAT included</span><span data-tax></span></div>
    <div class="line line--total"><span>Total paid</span><span data-total></span></div>

    <p class="muted" style="font-family:var(--mono);font-size:.74rem;margin-top:18px;">
      We will email a dispatch note when it leaves the workshop. On a shop that
      actually sold bikes, anyway.
    </p>

    <a class="btn btn--ghost btn--block" href="/index.php" style="margin-top:14px;">Keep shopping</a>
  </div>
</div>

<script>
(function () {
  function money(n) { return SW.money(n); }

  SW.ready(function () {
    var none = document.getElementById('no-order');
    var box  = document.getElementById('receipt');

    var raw;
    try { raw = localStorage.getItem('sw_last_order'); } catch (e) { raw = null; }
    if (!raw) { none.style.display = 'block'; return; }

    var order;
    try { order = JSON.parse(raw); } catch (e) { none.style.display = 'block'; return; }

    box.style.display = 'block';

    box.querySelector('[data-order-id]').textContent = order.transaction_id;
    box.querySelector('[data-payment]').textContent  = order.payment_type;
    box.querySelector('[data-tier]').textContent     = order.shipping_tier;
    box.querySelector('[data-shipping]').textContent = order.shipping ? money(order.shipping) : 'Free';
    box.querySelector('[data-tax]').textContent      = money(order.tax);
    box.querySelector('[data-total]').textContent    = money(order.value);
    box.querySelector('[data-lines]').innerHTML = order.items.map(function (i) {
      return '<div class="line"><span>' + i.item_name +
        (i.item_variant ? ' (' + i.item_variant + ')' : '') +
        ' × ' + i.quantity + '</span><span>' + money(i.price * i.quantity) + '</span></div>';
    }).join('');

    if (order.discount > 0) {
      box.querySelector('[data-discount-row]').style.display = '';
      box.querySelector('[data-discount]').textContent   = '−' + money(order.discount);
      box.querySelector('[data-coupon-tag]').textContent = order.coupon || '';
    }

    /* Fire purchase exactly once, keyed on the transaction id. */
    var fired;
    try { fired = localStorage.getItem('sw_purchase_fired'); } catch (e) { fired = null; }

    if (fired !== order.transaction_id) {
      var purchase = {
        transaction_id: order.transaction_id,
        currency:       order.currency,
        value:          order.value,
        tax:            order.tax,
        shipping:       order.shipping,
        items:          order.items
      };
      SW.pushEcommerce('purchase', purchase);

      if (window.SW_USER && typeof window.SW_USER.recordPurchase === 'function') {
        window.SW_USER.recordPurchase(order);
      }
    }
  });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
