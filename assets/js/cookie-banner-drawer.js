class CookieBannerDrawer {
  constructor() {
    this.cookies = {
      essential: true,
      analytics: false,
      marketing: false,
      performance: false
    };
    this.drawerOpen = false;
    this.init();
  }

  init() {
    this.loadConsent();
    if (!this.hasConsent()) {
      this.showBanner();
    }
  }

  loadConsent() {
    const stored = sessionStorage.getItem('cookie_drawer_consent');
    if (stored) {
      this.cookies = JSON.parse(stored);
    }
  }

  hasConsent() {
    return sessionStorage.getItem('cookie_drawer_consent') !== null;
  }

  showBanner() {
    const banner = document.createElement('div');
    banner.id = 'cookie-drawer-banner';
    banner.innerHTML = `
      <div class="cookie-drawer-footer">
        <div class="cookie-drawer-content">
          <div class="cookie-drawer-text">
            <h3>Cookie Settings</h3>
            <p>We use cookies to provide the best experience. Manage your preferences or accept defaults.</p>
          </div>
          <div class="cookie-drawer-buttons">
            <button class="btn-drawer-preferences" id="cookie-drawer-prefs">Preferences</button>
            <button class="btn-drawer-accept" id="cookie-drawer-accept">Accept All</button>
          </div>
        </div>
      </div>

      <div class="cookie-drawer-panel">
        <div class="cookie-drawer-panel-header">
          <h2>Manage Preferences</h2>
          <button class="btn-close-drawer" id="cookie-drawer-close">✕</button>
        </div>

        <div class="cookie-drawer-panel-body">
          <div class="cookie-drawer-category">
            <div class="category-header">
              <h4>Essential</h4>
              <span class="category-badge">Always On</span>
            </div>
            <p>Core functionality and security</p>
          </div>

          <div class="cookie-drawer-category">
            <div class="category-header">
              <h4>Analytics</h4>
              <label class="radio-group">
                <input type="radio" name="analytics" value="true" class="cookie-radio" data-type="analytics">
                <span class="radio-label">Yes</span>
              </label>
              <label class="radio-group">
                <input type="radio" name="analytics" value="false" class="cookie-radio" data-type="analytics" checked>
                <span class="radio-label">No</span>
              </label>
            </div>
            <p>Usage patterns and improvements</p>
          </div>

          <div class="cookie-drawer-category">
            <div class="category-header">
              <h4>Marketing</h4>
              <label class="radio-group">
                <input type="radio" name="marketing" value="true" class="cookie-radio" data-type="marketing">
                <span class="radio-label">Yes</span>
              </label>
              <label class="radio-group">
                <input type="radio" name="marketing" value="false" class="cookie-radio" data-type="marketing" checked>
                <span class="radio-label">No</span>
              </label>
            </div>
            <p>Personalized advertisements</p>
          </div>

          <div class="cookie-drawer-category">
            <div class="category-header">
              <h4>Performance</h4>
              <label class="radio-group">
                <input type="radio" name="performance" value="true" class="cookie-radio" data-type="performance">
                <span class="radio-label">Yes</span>
              </label>
              <label class="radio-group">
                <input type="radio" name="performance" value="false" class="cookie-radio" data-type="performance" checked>
                <span class="radio-label">No</span>
              </label>
            </div>
            <p>Load time and performance tracking</p>
          </div>
        </div>

        <div class="cookie-drawer-panel-footer">
          <button class="btn-drawer-save" id="cookie-drawer-save">Save Preferences</button>
        </div>
      </div>
    `;

    document.body.appendChild(banner);
    this.attachEventListeners();
  }

  attachEventListeners() {
    document.getElementById('cookie-drawer-prefs').addEventListener('click', () => this.openDrawer());
    document.getElementById('cookie-drawer-close').addEventListener('click', () => this.closeDrawer());
    document.getElementById('cookie-drawer-accept').addEventListener('click', () => this.acceptAll());
    document.getElementById('cookie-drawer-save').addEventListener('click', () => this.savePreferences());

    document.querySelectorAll('.cookie-radio').forEach(radio => {
      radio.addEventListener('change', (e) => {
        this.cookies[e.target.dataset.type] = e.target.value === 'true';
      });
    });
  }

  openDrawer() {
    document.getElementById('cookie-drawer-banner').classList.add('drawer-open');
    this.drawerOpen = true;
  }

  closeDrawer() {
    document.getElementById('cookie-drawer-banner').classList.remove('drawer-open');
    this.drawerOpen = false;
  }

  acceptAll() {
    this.cookies = {
      essential: true,
      analytics: true,
      marketing: true,
      performance: true
    };
    this.saveAndClose();
  }

  savePreferences() {
    this.saveAndClose();
  }

  saveAndClose() {
    sessionStorage.setItem('cookie_drawer_consent', JSON.stringify(this.cookies));
    this.setServerCookies();
    this.pushConsentEvent();
    this.closeDrawer();
    setTimeout(() => {
      document.getElementById('cookie-drawer-banner').remove();
    }, 300);
  }

  pushConsentEvent() {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
      event: 'cookie_consent_update',
      cookie_consent: {
        essential: this.cookies.essential,
        analytics: this.cookies.analytics,
        marketing: this.cookies.marketing,
        performance: this.cookies.performance
      },
      consent_timestamp: new Date().toISOString(),
      consent_method: 'drawer_preferences'
    });
  }

  setServerCookies() {
    Object.entries(this.cookies).forEach(([key, value]) => {
      document.cookie = `consent_${key}=${value}; path=/; max-age=${30 * 24 * 60 * 60}`;
    });
  }

  getConsent(type) {
    return this.cookies[type] || false;
  }

  readCookies() {
    return this.cookies;
  }
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => {
    window.cookieBanner = new CookieBannerDrawer();
  });
} else {
  window.cookieBanner = new CookieBannerDrawer();
}
