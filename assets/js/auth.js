/* ==========================================================================
 * Switchback Supply — client-side accounts and the user_data object.
 *
 * There is NO backend. One profile lives in localStorage; a session flag
 * marks whether that profile is currently signed in.
 *
 * ---------------------------------------------------------------------------
 * user_data
 *
 * There is deliberately NO `user_data` dataLayer event on this site. The
 * payload reaches GTM two ways instead:
 *
 *   1. window.SW_USER_DATA — a plain global, published synchronously by the
 *      <head> snippet in includes/header.php BEFORE gtm.js loads. GTM reads
 *      it with a "JavaScript Variable" (Global Variable Name
 *      SW_USER_DATA.email, .user_id, .phone_number, …). Because it is a
 *      global rather than a dataLayer message, it already resolves at
 *      Consent Initialization — a push cannot get there, since GTM runs its
 *      whole bootstrap sequence before replaying queued messages.
 *
 *   2. As a `user_data` PARAMETER on the three account events below.
 *
 * The fields are: user_id, email, phone_number, days_since_registration,
 * last_category_ordered, last_category_wishlisted, total_revenue,
 * last_purchase_date.
 *
 * The only events this file pushes are login, logout and sign_up.
 * ========================================================================== */

(function () {
  'use strict';

  var USER_KEY    = 'sw_user';
  var SESSION_KEY = 'sw_session';

  function round2(n) { return Math.round((+n || 0) * 100) / 100; }

  function readUser() {
    try { return JSON.parse(localStorage.getItem(USER_KEY)) || null; }
    catch (e) { return null; }
  }
  function writeUser(u) {
    try { localStorage.setItem(USER_KEY, JSON.stringify(u)); } catch (e) {}
  }

  function isLoggedIn() {
    var u = readUser();
    return !!(u && localStorage.getItem(SESSION_KEY) === u.user_id);
  }
  function currentUser() { return isLoggedIn() ? readUser() : null; }

  function daysSince(ms) {
    if (!ms) { return 0; }
    return Math.max(0, Math.floor((Date.now() - ms) / 86400000));
  }
  function todayISO() { return new Date().toISOString().slice(0, 10); }

  function newUserId() {
    return 'SW-' + Date.now().toString(36) + '-' + Math.floor(Math.random() * 1e6).toString(36);
  }

  function isEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); }

  /* ----------------------------------------------------------------------
   * The user_data payload.
   *
   * Built by the <head> snippet (SW_USER_EARLY) so there is exactly one
   * definition of the shape. This falls back to a local copy only if that
   * snippet somehow did not run.
   * -------------------------------------------------------------------- */
  function buildPayload(u) {
    if (window.SW_USER_EARLY && typeof window.SW_USER_EARLY.payload === 'function') {
      return window.SW_USER_EARLY.payload(u);
    }
    if (!u) { return null; }
    return {
      user_id:                  u.user_id,
      email:                    u.email,
      phone_number:             u.phone,
      days_since_registration:  daysSince(u.registered_at),
      last_category_ordered:    u.last_category_ordered || null,
      last_category_wishlisted: u.last_category_wishlisted || null,
      total_revenue:            round2(u.total_revenue),
      last_purchase_date:       u.last_purchase_date || null
    };
  }

  /* Re-publish the global after anything that changes the profile. */
  function republish() {
    if (window.SW_USER_EARLY && typeof window.SW_USER_EARLY.publish === 'function') {
      return window.SW_USER_EARLY.publish();
    }
    window.SW_USER_DATA = buildPayload(currentUser());
    return window.SW_USER_DATA;
  }

  /* Account events go through main.js so they sit behind the same GTM
   * readiness gate as everything else. */
  function pushAccountEvent(name, params) {
    if (window.SW && typeof window.SW.pushAccountEvent === 'function') {
      window.SW.pushAccountEvent(name, params);
    } else {
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push(Object.assign({ event: name }, params || {}));
    }
  }

  /* ----------------------------------------------------------------------
   * Account lifecycle
   * -------------------------------------------------------------------- */
  function register(data) {
    var u = {
      user_id:                  newUserId(),
      first_name:               (data.first_name || '').trim(),
      last_name:                (data.last_name || '').trim(),
      email:                    (data.email || '').trim(),
      phone:                    (data.phone || '').trim(),
      registered_at:            Date.now(),
      total_revenue:            0,
      last_purchase_date:       null,
      last_category_ordered:    null,
      last_category_wishlisted: null,
      orders:                   0
    };
    writeUser(u);
    try { localStorage.setItem(SESSION_KEY, u.user_id); } catch (e) {}

    // Publish the global BEFORE the event, so a tag reading SW_USER_DATA at
    // sign_up time sees the new profile rather than null.
    var payload = republish();

    pushAccountEvent('sign_up', {
      method:    'email',
      user_id:   u.user_id,
      user_data: payload
    });

    updateHeader();
    return u;
  }

  function login(email) {
    var u = readUser();
    if (!u || u.email.toLowerCase() !== (email || '').trim().toLowerCase()) { return false; }
    try { localStorage.setItem(SESSION_KEY, u.user_id); } catch (e) {}

    var payload = republish();

    pushAccountEvent('login', {
      method:    'email',
      user_id:   u.user_id,
      user_data: payload
    });

    updateHeader();
    return true;
  }

  function logout() {
    // Capture the identity before the session is torn down — the event should
    // still say who signed out.
    var payload = buildPayload(currentUser());
    var uid     = payload ? payload.user_id : null;

    try { localStorage.removeItem(SESSION_KEY); } catch (e) {}
    republish();     // now null

    pushAccountEvent('logout', {
      method:    'email',
      user_id:   uid,
      user_data: payload
    });

    updateHeader();
  }

  /* ----------------------------------------------------------------------
   * Stat updates that feed user_data
   * -------------------------------------------------------------------- */
  function recordPurchase(order) {
    var u = readUser();
    if (!u) { return; }
    u.total_revenue      = round2((u.total_revenue || 0) + (+order.value || 0));
    u.last_purchase_date = todayISO();
    u.orders             = (u.orders || 0) + 1;

    var items = order.items || [];
    if (items.length) {
      u.last_category_ordered = items[items.length - 1].item_category || u.last_category_ordered;
    }
    writeUser(u);
    republish();
  }

  function recordWishlist(item) {
    var u = readUser();
    if (!u || !item) { return; }
    u.last_category_wishlisted = item.item_category || u.last_category_wishlisted;
    writeUser(u);
    republish();
  }

  /* A refund against a stored order (GA4 ecommerce event). Reverses the
   * order's revenue from the lifetime total. */
  function refund(order) {
    if (!order) { return; }
    if (window.SW && typeof window.SW.pushEcommerce === 'function') {
      window.SW.pushEcommerce('refund', {
        transaction_id: order.transaction_id,
        currency:       order.currency,
        value:          order.value,
        items:          order.items
      });
    }
    var u = readUser();
    if (u) {
      u.total_revenue = round2(Math.max(0, (u.total_revenue || 0) - (+order.value || 0)));
      writeUser(u);
      republish();
    }
  }

  /* ----------------------------------------------------------------------
   * Header chrome
   * -------------------------------------------------------------------- */
  function updateHeader() {
    var label = document.querySelector('[data-account-label]');
    if (!label) { return; }
    var u = currentUser();
    label.textContent = u ? (u.first_name || 'Account') : 'Sign in';
  }

  /* Runs on every page load, from main.js initPage().
   *
   * Deliberately does NOT push anything. Identity reaches GTM through the
   * SW_USER_DATA global, which the <head> snippet already published before
   * the container loaded. */
  function onPage() {
    updateHeader();
  }

  window.SW_USER = {
    get: currentUser,
    isLoggedIn: isLoggedIn,
    register: register,
    login: login,
    logout: logout,
    recordPurchase: recordPurchase,
    recordWishlist: recordWishlist,
    refund: refund,
    userData: function () { return buildPayload(currentUser()); },
    republish: republish,
    updateHeader: updateHeader,
    onPage: onPage,
    isEmail: isEmail,
    daysSince: daysSince
  };
})();
