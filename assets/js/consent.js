/* ==========================================================================
 * Consent — Switchback Supply (corner panel variant).
 *
 * Choices are applied with the standard Google Consent Mode v2 API:
 *
 *   gtag('consent', 'update', { analytics_storage: 'granted', … })
 *
 * That is a `consent` COMMAND on the dataLayer, not a named event, so it does
 * not add anything to this site's event set. The defaults ('denied') are set
 * in includes/header.php before gtm.js loads.
 * ========================================================================== */

(function () {
  'use strict';

  var STORE_KEY = 'sw_consent';

  var CATEGORIES = [
    { id: 'analytics',  label: 'Analytics',   desc: 'Which products people compare, and where the checkout loses them.' },
    { id: 'marketing',  label: 'Marketing',   desc: 'Measuring campaigns and retargeting kit you looked at.' },
    { id: 'functional', label: 'Preferences', desc: 'Your size, your store, and the units you prefer.' }
  ];

  function readStored() {
    try { return JSON.parse(localStorage.getItem(STORE_KEY)); }
    catch (e) { return null; }
  }
  function store(state) {
    try { localStorage.setItem(STORE_KEY, JSON.stringify(state)); } catch (e) {}
  }

  function apply(state) {
    var g = function (on) { return on ? 'granted' : 'denied'; };
    if (typeof window.gtag !== 'function') { return; }
    window.gtag('consent', 'update', {
      analytics_storage:       g(state.analytics),
      ad_storage:              g(state.marketing),
      ad_user_data:            g(state.marketing),
      ad_personalization:      g(state.marketing),
      functionality_storage:   g(state.functional),
      personalization_storage: g(state.functional)
    });
  }

  function close() {
    var el = document.getElementById('consent-panel');
    if (el) { el.remove(); }
  }

  function commit(state) {
    store(state);
    apply(state);
    close();
  }

  function render() {
    var panel = document.createElement('aside');
    panel.id = 'consent-panel';
    panel.className = 'consent-panel';
    panel.setAttribute('role', 'dialog');
    panel.setAttribute('aria-label', 'Cookie settings');

    panel.innerHTML =
      '<div class="consent-panel__head">' +
        '<span class="consent-panel__tag">Cookies</span>' +
        '<button type="button" class="consent-panel__x" data-consent-reject aria-label="Reject non-essential">✕</button>' +
      '</div>' +
      '<p class="consent-panel__text">' +
        'We use cookies to keep your cart, see which kit people actually compare, ' +
        'and measure our ads. Essential cookies are always on.' +
      '</p>' +
      '<ul class="consent-list">' +
        CATEGORIES.map(function (c) {
          return '<li class="consent-row">' +
            '<label class="consent-row__label">' +
              '<input type="checkbox" data-consent="' + c.id + '">' +
              '<span class="consent-row__name">' + c.label + '</span>' +
            '</label>' +
            '<span class="consent-row__desc">' + c.desc + '</span>' +
          '</li>';
        }).join('') +
      '</ul>' +
      '<div class="consent-panel__actions">' +
        '<button type="button" class="btn btn--ghost btn--sm" data-consent-reject>Essential only</button>' +
        '<button type="button" class="btn btn--sm" data-consent-save>Save</button>' +
        '<button type="button" class="btn btn--key btn--sm" data-consent-all>Accept all</button>' +
      '</div>';

    document.body.appendChild(panel);

    function collect() {
      var state = {};
      CATEGORIES.forEach(function (c) {
        var box = panel.querySelector('[data-consent="' + c.id + '"]');
        state[c.id] = !!(box && box.checked);
      });
      return state;
    }

    panel.querySelectorAll('[data-consent-reject]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        commit({ analytics: false, marketing: false, functional: false });
      });
    });
    panel.querySelector('[data-consent-save]').addEventListener('click', function () {
      commit(collect());
    });
    panel.querySelector('[data-consent-all]').addEventListener('click', function () {
      commit({ analytics: true, marketing: true, functional: true });
    });
  }

  function init() {
    var saved = readStored();
    if (saved) { apply(saved); } else { render(); }

    document.querySelectorAll('[data-consent-reopen]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (!document.getElementById('consent-panel')) { render(); }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
