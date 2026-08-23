<?php
/**
 * Clubs, teams and trade — the lead capture page.
 *
 * A full B2B enquiry form. Leads are stored in localStorage (there is no
 * backend). It pushes NOTHING to the dataLayer: GA4 documents a generate_lead
 * event, but this store's agreed tracking spec is GA4 ecommerce plus login /
 * logout / sign_up only.
 */
require_once __DIR__ . '/includes/functions.php';
$PAGE_TITLE = 'Clubs, teams & trade';
require __DIR__ . '/includes/header.php';
?>

<nav class="trail"><a href="/index.php">Home</a> / Teams</nav>

<div class="bar"><h1><?= htmlspecialchars($TEAMS['heading']) ?></h1><span class="bar__note">From 8 riders</span></div>
<p class="muted" style="max-width:64ch;margin-bottom:32px;"><?= htmlspecialchars($TEAMS['intro']) ?></p>

<div class="cols">
  <div>
    <form class="form-panel" data-lead-form novalidate>
      <h3>Tell us about the group</h3>

      <div class="pair">
        <div class="field"><label for="t-org">Club or team name</label>
          <input id="t-org" name="org" placeholder="Amstel Wielerclub"></div>
        <div class="field"><label for="t-contact">Contact name</label>
          <input id="t-contact" name="contact" placeholder="Sanne de Vries"></div>

        <div class="field"><label for="t-email">Email</label>
          <input id="t-email" name="email" type="email" placeholder="you@club.example"></div>
        <div class="field"><label for="t-phone">Phone</label>
          <input id="t-phone" name="phone" type="tel" placeholder="+31 6 1234 5678"></div>

        <div class="field">
          <label for="t-type">Type</label>
          <select id="t-type" name="org_type">
            <?php foreach ($TEAMS['types'] as $t): ?>
              <option value="<?= htmlspecialchars($t) ?>"><?= htmlspecialchars($t) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label for="t-size">Group size</label>
          <select id="t-size" name="size">
            <?php foreach ($TEAMS['sizes'] as $s): ?>
              <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field field--wide"><label for="t-city">Based in</label>
          <input id="t-city" name="city" placeholder="Amsterdam"></div>

        <div class="field field--wide">
          <label for="t-notes">What are you after? <span class="muted">(optional)</span></label>
          <textarea id="t-notes" name="notes" rows="4"
                    placeholder="Custom kit, group pricing, race support, demo day — whatever you have in mind."></textarea>
        </div>

        <div class="field field--wide">
          <label class="pick" style="margin:0;">
            <input type="checkbox" name="custom_kit" checked>
            <span>
              <span class="pick__t">Interested in custom kit</span><br>
              <span class="pick__d">From 20 units per garment, six week lead time.</span>
            </span>
          </label>
        </div>
      </div>

      <button type="submit" class="btn btn--key btn--block" style="margin-top:18px;">Send enquiry</button>
      <p class="muted" style="margin-top:10px;font-family:var(--mono);font-size:.72rem;">
        We reply within two working days, usually with a price list attached.
      </p>
    </form>

    <div class="done" data-lead-success style="display:none;">
      <div class="done__mark">🤝</div>
      <h2>Enquiry received</h2>
      <p>Thanks — we will come back to you within two working days.</p>
      <a class="btn btn--ghost" href="/downloads.php">Read the team pack</a>
    </div>
  </div>

  <aside>
    <div class="aside-block">
      <h3>What accounts get</h3>
      <ul class="checks">
        <?php foreach ($TEAMS['points'] as $point): ?>
          <li><?= htmlspecialchars($point) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="aside-block">
      <h3>Talk to someone</h3>
      <p><a href="mailto:<?= htmlspecialchars($CONTACT['email']) ?>"><?= htmlspecialchars($CONTACT['email']) ?></a></p>
      <p><a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $CONTACT['phone'])) ?>"><?= htmlspecialchars($CONTACT['phone']) ?></a></p>
    </div>
  </aside>
</div>

<script>
(function () {
  var form    = document.querySelector('[data-lead-form]');
  var success = document.querySelector('[data-lead-success]');
  if (!form) { return; }

  function isEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); }

  function setError(field, message) {
    var wrap = field.closest('.field');
    if (!wrap) { return; }
    wrap.classList.toggle('field--error', !!message);
    var note = wrap.querySelector('.field__error');
    if (message && !note) {
      note = document.createElement('span');
      note.className = 'field__error';
      wrap.appendChild(note);
    }
    if (note) { note.textContent = message || ''; }
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    var org     = form.querySelector('[name="org"]');
    var contact = form.querySelector('[name="contact"]');
    var email   = form.querySelector('[name="email"]');
    var bad     = false;

    [org, contact, email].forEach(function (f) { setError(f, ''); });

    if (!org.value.trim())     { setError(org, 'What is the group called?'); bad = true; }
    if (!contact.value.trim()) { setError(contact, 'Who should we ask for?'); bad = true; }
    if (!isEmail(email.value.trim())) { setError(email, 'We need a working email address.'); bad = true; }
    if (bad) { return; }

    // Stored locally; no backend, and deliberately no dataLayer push.
    try {
      var leads = JSON.parse(localStorage.getItem('sw_leads') || '[]');
      leads.push({
        org:        org.value.trim(),
        org_type:   form.querySelector('[name="org_type"]').value,
        size:       form.querySelector('[name="size"]').value,
        city:       form.querySelector('[name="city"]').value.trim(),
        custom_kit: form.querySelector('[name="custom_kit"]').checked,
        at:         Date.now()
      });
      localStorage.setItem('sw_leads', JSON.stringify(leads));
    } catch (err) {}

    form.style.display    = 'none';
    success.style.display = 'block';
  });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
