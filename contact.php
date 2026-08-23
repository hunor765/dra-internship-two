<?php
/**
 * Contact.
 *
 * A working form with client-side validation and an inline success state.
 * It pushes NOTHING to the dataLayer — this site tracks GA4 ecommerce plus
 * login / logout / sign_up and nothing else.
 */
require_once __DIR__ . '/includes/functions.php';
$PAGE_TITLE = 'Contact';
require __DIR__ . '/includes/header.php';
?>

<nav class="trail"><a href="/index.php">Home</a> / Contact</nav>

<div class="bar"><h1>Contact the workshop</h1><span class="bar__note"><?= htmlspecialchars($CONTACT['hours']) ?></span></div>
<p class="muted" style="max-width:58ch;margin-bottom:30px;">
  Sizing, a warranty claim, or a noise you cannot place. A mechanic reads these
  and replies within a working day.
</p>

<div class="cols">
  <div>
    <form class="form-panel" data-contact-form novalidate>
      <div class="pair">
        <div class="field"><label for="c-name">Your name</label>
          <input id="c-name" name="name" placeholder="Sanne de Vries"></div>
        <div class="field"><label for="c-email">Email</label>
          <input id="c-email" name="email" type="email" placeholder="you@example.com"></div>

        <div class="field field--wide">
          <label for="c-subject">Subject</label>
          <select id="c-subject" name="subject">
            <?php foreach ($CONTACT['subjects'] as $s): ?>
              <option value="<?= htmlspecialchars($s) ?>"><?= htmlspecialchars($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field field--wide">
          <label for="c-order">Order reference <span class="muted">(optional)</span></label>
          <input id="c-order" name="order" placeholder="SW-12345678-123">
        </div>

        <div class="field field--wide">
          <label for="c-message">Message</label>
          <textarea id="c-message" name="message" rows="6"
                    placeholder="Bike, part, symptom, and when it started…"></textarea>
        </div>
      </div>

      <button type="submit" class="btn btn--key btn--block" style="margin-top:18px;">Send message</button>
      <p class="muted" style="margin-top:10px;font-family:var(--mono);font-size:.72rem;">
        Nothing leaves your browser — this is a training site.
      </p>
    </form>

    <div class="done" data-contact-success style="display:none;">
      <div class="done__mark">✉</div>
      <h2>Message sent</h2>
      <p>A mechanic will come back to you within a working day.</p>
      <a class="btn btn--ghost" href="/index.php">Back to the shop</a>
    </div>
  </div>

  <aside>
    <div class="aside-block">
      <h3>Direct</h3>
      <p><a href="mailto:<?= htmlspecialchars($CONTACT['email']) ?>"><?= htmlspecialchars($CONTACT['email']) ?></a></p>
      <p><a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $CONTACT['phone'])) ?>"><?= htmlspecialchars($CONTACT['phone']) ?></a></p>
      <p class="muted" style="font-family:var(--mono);font-size:.76rem;"><?= htmlspecialchars($CONTACT['hours']) ?></p>
    </div>

    <div class="aside-block">
      <h3>Head office</h3>
      <p class="muted" style="font-family:var(--mono);font-size:.76rem;line-height:1.7;"><?= nl2br(htmlspecialchars($CONTACT['address'])) ?></p>
    </div>

    <div class="aside-block">
      <h3>Clubs &amp; teams</h3>
      <p class="muted" style="font-size:.86rem;">Group pricing and custom kit have their own form.</p>
      <a class="btn btn--ghost btn--block btn--sm" href="/teams.php">Team enquiries</a>
    </div>

    <div class="aside-block">
      <h3>Walk in</h3>
      <p class="muted" style="font-size:.86rem;"><?= count($LOCATIONS) ?> workshops across NL and BE.</p>
      <a class="btn btn--ghost btn--block btn--sm" href="/locations.php">Find a workshop</a>
    </div>
  </aside>
</div>

<script>
(function () {
  var form    = document.querySelector('[data-contact-form]');
  var success = document.querySelector('[data-contact-success]');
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

    var name    = form.querySelector('[name="name"]');
    var email   = form.querySelector('[name="email"]');
    var subject = form.querySelector('[name="subject"]');
    var message = form.querySelector('[name="message"]');
    var bad     = false;

    [name, email, message].forEach(function (f) { setError(f, ''); });

    if (!name.value.trim()) { setError(name, 'Please give us a name.'); bad = true; }
    if (!isEmail(email.value.trim())) { setError(email, 'That email does not look right.'); bad = true; }
    if (message.value.trim().length < 10) { setError(message, 'A bit more detail, please.'); bad = true; }
    if (bad) { return; }

    try {
      var sent = JSON.parse(localStorage.getItem('sw_messages') || '[]');
      sent.push({ subject: subject ? subject.value : 'general', at: Date.now() });
      localStorage.setItem('sw_messages', JSON.stringify(sent));
    } catch (err) {}

    form.style.display    = 'none';
    success.style.display = 'block';
  });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
