<?php
/**
 * Account (client-side, localStorage — no backend).
 *
 * dataLayer: login (sign-in), logout (sign out), refund (refund button).
 */
require_once __DIR__ . '/includes/functions.php';
$PAGE_TITLE = 'Account';
require __DIR__ . '/includes/header.php';
?>

<nav class="trail"><a href="/index.php">Home</a> / Account</nav>

<!-- Signed out ------------------------------------------------------- -->
<div class="slim" data-guest style="display:none;">
  <div class="form-panel">
    <p class="kicker">Rider account</p>
    <h1 style="font-size:1.5rem;margin-bottom:8px;">Sign in</h1>
    <p class="muted" style="font-size:.88rem;">
      Signing in publishes <code>SW_USER_DATA</code> and pushes a <code>login</code>
      event carrying it.
    </p>
    <form data-login-form novalidate>
      <div class="field"><label for="l-email">Email</label>
        <input id="l-email" name="email" type="email" placeholder="you@example.com"></div>
      <div class="field"><label for="l-pass">Password</label>
        <input id="l-pass" name="password" type="password" placeholder="••••••••"></div>
      <button type="submit" class="btn btn--key btn--block" style="margin-top:16px;">Sign in</button>
      <div class="field__error" data-login-error style="margin-top:12px;"></div>
      <p class="muted" style="margin-top:14px;font-size:.86rem;">
        No account? <a href="/register.php">Create one</a>.
      </p>
    </form>
  </div>
</div>

<!-- Signed in -------------------------------------------------------- -->
<div data-dash style="display:none;">
  <div class="acct-top">
    <div>
      <p class="kicker">Rider account</p>
      <h1 style="font-size:1.7rem;">Hello, <span data-name></span></h1>
    </div>
    <button class="btn btn--ghost btn--sm" data-logout>Sign out</button>
  </div>

  <div class="acct-cols">
    <div class="box">
      <p class="box__head">Profile</p>
      <div class="box__body">
        <div class="line"><span>Name</span><span data-fullname></span></div>
        <div class="line"><span>Email</span><span data-email></span></div>
        <div class="line"><span>Phone</span><span data-phone></span></div>
        <div class="line"><span>User ID</span><span data-userid></span></div>
        <div class="line"><span>Registered</span><span data-since></span></div>
      </div>
    </div>

    <div class="box">
      <p class="box__head">Activity</p>
      <div class="box__body">
        <div class="line"><span>Days registered</span><span data-days></span></div>
        <div class="line"><span>Lifetime spend</span><span data-revenue></span></div>
        <div class="line"><span>Orders</span><span data-orders></span></div>
        <div class="line"><span>Last purchase</span><span data-lastpurchase></span></div>
        <div class="line"><span>Last dept ordered</span><span data-lastordered></span></div>
        <div class="line"><span>Last dept saved</span><span data-lastwished></span></div>
      </div>
    </div>
  </div>

  <div class="box" style="margin-top:14px;">
    <p class="box__head">Last order</p>
    <div class="box__body" data-order></div>
  </div>

  <div class="box" style="margin-top:14px;">
    <p class="box__head">window.SW_USER_DATA</p>
    <div class="box__body">
      <p class="muted" style="margin-top:0;font-size:.85rem;">
        Published synchronously in the page head, before the GTM container loads, so a
        GTM <em>JavaScript Variable</em> pointed at <code>SW_USER_DATA.email</code> resolves
        even on a Consent Initialization trigger. The same object rides along as the
        <code>user_data</code> parameter on <code>login</code>, <code>logout</code> and
        <code>sign_up</code>.
      </p>
      <pre class="trace" data-userdata></pre>
    </div>
  </div>
</div>

<script>
(function () {
  var guest = document.querySelector('[data-guest]');
  var dash  = document.querySelector('[data-dash]');
  if (!guest || !dash) { return; }

  function money(n) { return SW.money(n); }
  function fmtDate(ms) { try { return new Date(ms).toLocaleDateString(); } catch (e) { return '—'; } }
  function set(sel, val) {
    var el = dash.querySelector(sel);
    if (el) { el.textContent = (val === null || val === undefined || val === '') ? '—' : val; }
  }

  function render() {
    var u = SW_USER.get();
    if (!u) {
      dash.style.display  = 'none';
      guest.style.display = 'block';
      return;
    }
    guest.style.display = 'none';
    dash.style.display  = 'block';

    set('[data-name]',         u.first_name || 'rider');
    set('[data-fullname]',     ((u.first_name || '') + ' ' + (u.last_name || '')).trim());
    set('[data-email]',        u.email);
    set('[data-phone]',        u.phone);
    set('[data-userid]',       u.user_id);
    set('[data-since]',        fmtDate(u.registered_at));
    set('[data-days]',         SW_USER.daysSince(u.registered_at));
    set('[data-revenue]',      money(u.total_revenue));
    set('[data-orders]',       u.orders || 0);
    set('[data-lastpurchase]', u.last_purchase_date);
    set('[data-lastordered]',  u.last_category_ordered);
    set('[data-lastwished]',   u.last_category_wishlisted);

    var pv = dash.querySelector('[data-userdata]');
    if (pv) { pv.textContent = JSON.stringify(window.SW_USER_DATA, null, 2); }

    renderOrder();
  }

  function renderOrder() {
    var host = dash.querySelector('[data-order]');
    var raw;
    try { raw = localStorage.getItem('sw_last_order'); } catch (e) { raw = null; }
    if (!raw) { host.innerHTML = '<p class="muted">No orders yet.</p>'; return; }

    var order;
    try { order = JSON.parse(raw); } catch (e) { host.innerHTML = '<p class="muted">No orders yet.</p>'; return; }

    var refunded;
    try { refunded = localStorage.getItem('sw_refunded') === order.transaction_id; } catch (e) { refunded = false; }

    var lines = (order.items || []).map(function (i) {
      return '<div class="line"><span>' + i.item_name +
        (i.item_variant ? ' (' + i.item_variant + ')' : '') + ' × ' + i.quantity +
        '</span><span>' + money(i.price * i.quantity) + '</span></div>';
    }).join('');

    host.innerHTML =
      '<div class="line"><span>Reference</span><span>' + order.transaction_id + '</span></div>' +
      lines +
      '<div class="line line--total"><span>Total paid</span><span>' + money(order.value) + '</span></div>' +
      (refunded
        ? '<p class="code__ok" style="margin-top:12px;font-family:var(--mono);font-size:.76rem;">Refunded — a <code>refund</code> event was pushed.</p>'
        : '<button class="btn btn--ghost btn--sm" data-refund style="margin-top:12px;">Request a refund</button>');

    var rb = host.querySelector('[data-refund]');
    if (rb) {
      rb.addEventListener('click', function () {
        SW_USER.refund(order);                                  // fires refund
        try { localStorage.setItem('sw_refunded', order.transaction_id); } catch (e) {}
        render();
      });
    }
  }

  var loginForm = document.querySelector('[data-login-form]');
  if (loginForm) {
    loginForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var email = (loginForm.querySelector('[name="email"]').value || '').trim();
      var err   = document.querySelector('[data-login-error]');
      if (SW_USER.login(email)) {          // fires login
        err.textContent = '';
        render();
      } else {
        err.textContent = 'No account here with that email. Create one instead.';
      }
    });
  }

  var out = document.querySelector('[data-logout]');
  if (out) {
    out.addEventListener('click', function () {
      SW_USER.logout();                    // fires logout
      render();
    });
  }

  SW_READY(render);
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
