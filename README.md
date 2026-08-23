# Switchback Supply — Cycling & trail gear

A fictional cycling and trail gear outfitter based in Amsterdam, with workshops in Utrecht and Ghent. Bikes, wheels, apparel, luggage and tools.

**This is a training environment.** Nothing is for sale, there is no backend and
no database, and no data leaves your browser. It exists so you can practise
Google Analytics 4 and Google Tag Manager against a realistic shop.

| | |
|---|---|
| **GTM container** | `GTM-5GH7K454` |
| **Currency** | EUR (€) |
| **Collections** | Bikes & Frames · Wheels & Drivetrain · Apparel · Packs & Luggage · Tools & Spares |
| **Architecture** | Traditional multi-page. Every navigation is a real browser load. |

---

## Running it locally

```bash
php -S localhost:8002 app.php
```

Then open <http://localhost:8002>.

`app.php` is a front controller. Vercel's Hobby plan caps a deployment at 12
serverless functions, so `vercel.json` builds that one file and rewrites every
request to it. URLs do not change — `/product.php?id=…` is still
`/product.php?id=…` — and the page files are perfectly readable on their own.

---

## THE TRACKING SPECIFICATION

This is the measurement plan this site is built to. **Your job is to audit the
implementation against it.**

### Events this site fires

**GA4 ecommerce — all fourteen**

| Event | Fires when |
|-------|-----------|
| `view_item_list` | Any product grid loads — home, collection, search results, saved items, recently viewed, and the Kit builder results |
| `select_item` | A product card is clicked |
| `view_item` | A product detail page loads |
| `add_to_cart` | Add to cart, moving a saved item across, or increasing a quantity |
| `remove_from_cart` | Removing a line, or decreasing a quantity |
| `view_cart` | The cart page loads with at least one line in it |
| `begin_checkout` | The checkout button on the cart |
| `add_shipping_info` | The delivery step is submitted |
| `add_payment_info` | The payment step is submitted |
| `purchase` | The confirmation page, **once per `transaction_id`** |
| `refund` | The refund button on the account page |
| `add_to_wishlist` | Saving an item |
| `view_promotion` | A promotional creative renders on the homepage |
| `select_promotion` | That creative is clicked |

**Site search — one**

| Event | Parameters |
|-------|-----------|
| `view_search_results` | `search_term`, `results_count`, plus the matched products as a standard ecommerce item list. Fires on a zero-result search too. |

**Account — three**

| Event | Parameters |
|-------|-----------|
| `login` | `method`, `user_id`, `user_data` |
| `logout` | `method`, `user_id`, `user_data` |
| `sign_up` | `method`, `user_id`, `user_data` |

### Events this site does NOT fire

**Eighteen events, and nothing else.** In particular there is deliberately no
`page_view` push, no `generate_lead`, no `file_download`, no
`newsletter_signup`, no `form_start` / `form_error`, no article or store or
download events, and no `user_data` event.

### Features that are deliberately untracked

All of these work properly and push **nothing**. That is the specification, not
an oversight:

- **Clubs, teams & trade accounts** — `/teams.php`
- The newsletter signup in the footer
- The contact form
- The blog — reading an article, clicking through to one, scroll depth
- Store / gallery pages — directions and phone links
- PDF downloads
- The Kit builder questionnaire itself. Only its **results** fire, as a
  `view_item_list`.
- Applying a promo code — the code travels through the funnel as the GA4
  `coupon` parameter instead of firing an event of its own

### Four things worth understanding before you start

**1. `page_view` comes from the GA4 configuration tag.**
This is a multi-page site. Every link is a real page load, so `gtm.js` runs
again on every screen and the config tag emits `page_view` by itself. Nothing
in this codebase pushes one manually, and nothing should.

**2. `user_data` is a global variable, not a dataLayer event.**
`includes/header.php` publishes `window.SW_USER_DATA` synchronously,
*before* the GTM container tag:

```js
window.SW_USER_DATA = {
  user_id, email, phone_number,
  days_since_registration,
  last_category_ordered, last_category_wishlisted,
  total_revenue, last_purchase_date
};
```

Read it in GTM with a **JavaScript Variable**, Global Variable Name
`SW_USER_DATA.email` (or `.user_id`, `.phone_number`, …). It is `null`
when nobody is signed in.

It is a global rather than a push for a specific reason: GTM runs its whole
bootstrap sequence — Consent Initialization, Consent Default, Initialization,
Consent Update — *before* it replays messages queued ahead of `gtm.js`. A push
cannot be read at Consent Initialization. A global can.

The same object also rides along as the `user_data` **parameter** on `login`,
`logout` and `sign_up`.

**3. Consent uses Consent Mode v2.**
Defaults are set to `denied` in the `<head>` before `gtm.js` loads.
`assets/js/consent.js` presents a corner panel and applies the visitor's choice with
a standard `gtag('consent', 'update', …)` call. That is a `consent` *command*,
not a named event, so it adds nothing to the event list above.

**4. Everything waits for the container.**
`assets/js/main.js` polls for `window.google_tag_manager['GTM-5GH7K454']` and holds
every push until the container is confirmed loaded, with a ~10 second fallback
so the site still works if GTM is blocked. Page-load `view_*` events are queued
in the markup as `window.SW_PENDING_EVENTS` and flushed by `initPage()`.

---

## How it is put together

```
app.php              front controller (Vercel function limit)
vercel.json          build + rewrite config
includes/
  data.php           the whole catalogue, editorial, locations, documents
  functions.php      helpers, ga_item(), the card renderer
  header.php         dataLayer bootstrap, consent defaults, user_data, GTM
  footer.php         newsletter, footer, script tags
  pdf.php            dependency-free PDF writer for /download.php
assets/
  css/style.css      the whole design system
  css/consent.css    consent banner
  js/main.js         cart, wishlist, coupons, and every ecommerce push
  js/auth.js         accounts, user_data, login / logout / sign_up
  js/consent.js      Consent Mode v2 banner
```

Pages: `index` `category` `product` `search` `cart` `checkout-shipping` `checkout-payment` `thank-you` `account` `register` `wishlist` `blog` `blog-post` `contact` `teams` `locations` `location` `builder` `downloads` `download`

- `/downloads.php` — geometry charts, torque values, sizing guides (generated PDFs)
- **Category pages run a persistent left filter rail** (department, terrain, price band). Every filter change is a full page load, so each result set is its own impression with its own `item_list_id`.

### Where state lives

Everything is `localStorage`, prefixed `sw_`:

| Key | Holds |
|-----|-------|
| `sw_cart` | Cart lines |
| `sw_wishlist` | Saved items |
| `sw_coupon` | The applied promo code |
| `sw_recent` | Recently viewed |
| `sw_user` / `sw_session` | The account profile and whether it is signed in |
| `sw_last_order` | The order the confirmation page reports |
| `sw_purchase_fired` | Guards `purchase` against firing twice |
| `sw_consent` | The consent choice |
| `sw_leads` / `sw_messages` | Lead and contact submissions |

To reset the site completely, clear site data in DevTools, or:

```js
Object.keys(localStorage).filter(k => k.startsWith('sw_')).forEach(k => localStorage.removeItem(k));
```

---

## Working on the tracking

Open DevTools and watch the dataLayer as you click around:

```js
window.dataLayer                    // everything so far
window.SW_USER_DATA                 // the user_data global (null when signed out)
dataLayer.filter(m => m.event)      // just the named events
```

GTM Preview mode is the better tool once you are wiring tags — it shows you the
data model as each message lands, which is where parameter problems become
obvious.

A full pass through the funnel: add something to the cart, apply a promo code,
check out through both steps, and land on the confirmation page. Then create an
account, sign out, sign back in, and request a refund from the account page.
That exercises every one of the eighteen events.
