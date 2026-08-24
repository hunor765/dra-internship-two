<?php
/**
 * Shared page header. Every page includes this, so the GTM snippet and the
 * dataLayer bootstrap live in exactly one place.
 *
 * Pages may set $PAGE_TITLE and $PAGE_DATALAYER (an array of dataLayer events
 * to push on load — view_item_list, view_item, view_promotion,
 * view_search_results) before including this file.
 *
 * ---------------------------------------------------------------------------
 * TRACKING SPEC FOR THIS STORE
 *
 * This is a traditional multi-page site: every navigation is a real browser
 * load, so the GA4 configuration tag emits page_view by itself. Nothing here
 * pushes page_view manually.
 *
 * The ONLY events this site puts on the dataLayer are:
 *
 *   Ecommerce      view_item_list, select_item, view_item, add_to_cart,
 *                  remove_from_cart, view_cart, begin_checkout,
 *                  add_shipping_info, add_payment_info, purchase, refund,
 *                  add_to_wishlist, view_promotion, select_promotion
 *   Site search    view_search_results
 *   Account        login, logout, sign_up
 *
 * There are no bespoke events. Newsletter signups, the club/team lead form,
 * the contact form, article reads, workshop pages and PDF downloads are all
 * real features of the site and all deliberately untracked.
 * ---------------------------------------------------------------------------
 */

require_once __DIR__ . '/functions.php';

$PAGE_TITLE     = $PAGE_TITLE     ?? 'Switchback Supply';
$PAGE_DATALAYER = $PAGE_DATALAYER ?? [];

// GTM container for the Switchback Supply training store.
$GTM_ID = 'GTM-5GH7K454';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($PAGE_TITLE) ?> — Switchback Supply</title>
<meta name="description" content="<?= htmlspecialchars($STORE['tagline']) ?>">

<!-- ============================================================
     dataLayer bootstrap — MUST come before the GTM snippet.
     ============================================================ -->
<script>
  window.dataLayer = window.dataLayer || [];
  window.GTM_CONTAINER_ID = '<?= $GTM_ID ?>';

  /* Page-load ecommerce events are queued here rather than pushed directly,
     and flushed by main.js once the GTM container has finished loading, so
     no ecommerce event goes out before GTM can receive it. */
  window.SW_PENDING_EVENTS = window.SW_PENDING_EVENTS || [];

  /* ------------------------------------------------------------------
     Page-ready hook.

     Inline page scripts (cart, checkout, account, wishlist, thank-you) run
     while the body is still parsing — which is BEFORE assets/js/main.js
     loads at the end of the document. They therefore cannot touch window.SW
     or window.SW_USER at parse time. They register through this instead, and
     the callback runs on DOMContentLoaded, by which point both exist.
     ------------------------------------------------------------------ */
  window.SW_READY = function (fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn);
    } else {
      fn();
    }
  };

  /* Consent Mode v2 defaults, set BEFORE gtm.js so the container starts
     denied. assets/js/consent.js flips them with a standard
     gtag('consent','update') call — a consent COMMAND, not a named event,
     so it adds nothing to this site's event set. */
  function gtag(){ dataLayer.push(arguments); }
  window.gtag = gtag;
  gtag('consent', 'default', {
    ad_storage:             'denied',
    ad_user_data:           'denied',
    ad_personalization:     'denied',
    analytics_storage:      'denied',
    functionality_storage:  'denied',
    personalization_storage:'denied',
    security_storage:       'granted',
    wait_for_update:        500
  });
</script>

<!-- ============================================================
     user_data — published as a plain global BEFORE the container.

     GTM reads it with a "JavaScript Variable" (Global Variable Name
     SW_USER_DATA.email, .user_id, .phone_number, …). Because it is a global
     rather than a dataLayer message it already resolves at Consent
     Initialization, which a push cannot do — GTM runs its whole bootstrap
     before replaying queued messages.

     There is deliberately NO user_data EVENT. The same object rides along as
     a parameter on login / logout / sign_up instead.
     ============================================================ -->
<script>
(function () {
  var USER_KEY = 'sw_user', SESSION_KEY = 'sw_session';

  function stored() {
    try { return JSON.parse(localStorage.getItem(USER_KEY)) || null; }
    catch (e) { return null; }
  }
  function current() {
    var u = stored();
    return (u && localStorage.getItem(SESSION_KEY) === u.user_id) ? u : null;
  }
  function payload(u) {
    if (!u) { return null; }
    return {
      user_id:                  u.user_id,
      email:                    u.email,
      phone_number:             u.phone,
      days_since_registration:  Math.max(0, Math.floor((Date.now() - (u.registered_at || 0)) / 86400000)),
      last_category_ordered:    u.last_category_ordered || null,
      last_category_wishlisted: u.last_category_wishlisted || null,
      total_revenue:            Math.round((u.total_revenue || 0) * 100) / 100,
      last_purchase_date:       u.last_purchase_date || null
    };
  }
  function publish() {
    window.SW_USER_DATA = payload(current());
    return window.SW_USER_DATA;
  }

  window.SW_USER_EARLY = { publish: publish, current: current, payload: payload };
  publish();
})();
</script>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','<?= $GTM_ID ?>');</script>
<!-- End Google Tag Manager -->

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap">
<link rel="stylesheet" href="/assets/css/style.css">
<link rel="stylesheet" href="/assets/css/consent.css">
<script>
  window.SW_CURRENCY = <?= json_encode($STORE['currency']) ?>;
  window.SW_SYMBOL   = <?= json_encode($STORE['symbol'], JSON_UNESCAPED_UNICODE) ?>;
  window.SW_COUPONS  = <?= json_encode($COUPONS ?? [], JSON_UNESCAPED_SLASHES) ?>;
</script>
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?= $GTM_ID ?>"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<!-- ===========================================================
     Header — one dark sticky bar. Logo left, departments in the
     middle, utilities right. A ticker strip sits above it.
     =========================================================== -->
<div class="ticker">
  <div class="shell ticker__inner">
    <span class="ticker__item">Free EU shipping over <?= money(120) ?></span>
    <span class="ticker__item">Workshop turnaround: 3 days</span>
    <span class="ticker__item">Crash replacement on every frame</span>
    <a class="ticker__link" href="/teams.php">Club &amp; team pricing →</a>
  </div>
</div>

<header class="topbar">
  <div class="shell topbar__inner">
    <a class="logo" href="/index.php">
      <span class="logo__mark" aria-hidden="true">⛰</span>
      <span class="logo__text">Switchback<span class="logo__thin">Supply</span></span>
    </a>

    <nav class="depts" aria-label="Departments">
      <?php global $CATEGORIES; foreach ($CATEGORIES as $navCat): ?>
        <a href="/category.php?id=<?= urlencode($navCat['id']) ?>"><?= htmlspecialchars($navCat['name']) ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="topbar__tools">
      <form class="seek" role="search" action="/search.php" method="get">
        <input type="search" name="q" class="seek__input"
               placeholder="Search SKU or product" aria-label="Search products" autocomplete="off"
               value="<?= htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES) ?>">
        <button type="submit" class="seek__btn" aria-label="Search">⌕</button>
      </form>

      <a class="tool" href="/account.php" data-account-link>
        <span class="tool__icon" aria-hidden="true">◉</span>
        <span class="tool__label" data-account-label>Sign in</span>
      </a>
      <a class="tool" href="/wishlist.php">
        <span class="tool__icon" aria-hidden="true">☆</span>
        <span class="pip" data-wishlist-count>0</span>
      </a>
      <a class="tool tool--cart" href="/cart.php">
        <span class="tool__icon" aria-hidden="true">▣</span>
        <span class="pip" data-cart-count>0</span>
      </a>
    </div>
  </div>
</header>

<main class="shell sheet">
<?php if (!empty($PAGE_DATALAYER)): ?>
<script>
  /* Page-load view_* events. Queued, not pushed: main.js flushes the queue
     once the GTM container is confirmed loaded. */
  window.SW_PENDING_EVENTS = window.SW_PENDING_EVENTS || [];
  <?php foreach ($PAGE_DATALAYER as $event): ?>
  window.SW_PENDING_EVENTS.push(<?= json_encode($event, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>);
  <?php endforeach; ?>
</script>
<?php endif; ?>
