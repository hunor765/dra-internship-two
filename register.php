<?php
/**
 * Create an account.
 *
 * A valid submit calls SW_USER.register(), which publishes window.SW_USER_DATA
 * and then pushes a sign_up event carrying that same object as its user_data
 * parameter. Validation failures fire nothing.
 */
require_once __DIR__ . '/includes/functions.php';
$PAGE_TITLE = 'Create an account';
require __DIR__ . '/includes/header.php';
?>

<nav class="trail"><a href="/index.php">Home</a> / Create account</nav>

<div class="slim">
  <div class="form-panel">
    <p class="kicker">Rider account</p>
    <h1 style="font-size:1.6rem;margin-bottom:10px;">Create your account</h1>
    <p class="muted" style="font-size:.88rem;">
      Track orders, book workshop slots and keep a saved list.
      Creating an account pushes a <code>sign_up</code> event.
    </p>

    <form data-register-form novalidate>
      <div class="pair">
        <div class="field"><label for="r-first">First name</label>
          <input id="r-first" name="first_name" placeholder="Sanne"></div>
        <div class="field"><label for="r-last">Last name</label>
          <input id="r-last" name="last_name" placeholder="de Vries"></div>
        <div class="field field--wide"><label for="r-email">Email</label>
          <input id="r-email" name="email" type="email" placeholder="you@example.com"></div>
        <div class="field field--wide"><label for="r-phone">Phone</label>
          <input id="r-phone" name="phone" type="tel" placeholder="+31 6 1234 5678"></div>
        <div class="field field--wide"><label for="r-pass">Password</label>
          <input id="r-pass" name="password" type="password" placeholder="••••••••"></div>
      </div>
      <button type="submit" class="btn btn--key btn--block" style="margin-top:18px;">Create account</button>
      <p class="muted" style="margin-top:14px;font-size:.86rem;">
        Already registered? <a href="/account.php">Sign in</a>.
      </p>
    </form>

    <div data-register-success style="display:none;text-align:center;">
      <div class="done__mark">⛰</div>
      <h2>Account created</h2>
      <p class="muted">A <code>sign_up</code> event just went to the dataLayer with your
        <code>user_data</code> object attached.</p>
      <a class="btn btn--key" href="/account.php">Go to your account</a>
    </div>
  </div>
</div>

<script>
(function () {
  var form    = document.querySelector('[data-register-form]');
  var success = document.querySelector('[data-register-success]');
  if (!form) { return; }

  function setError(name, msg) {
    var field = form.querySelector('[name="' + name + '"]');
    if (!field) { return; }
    var wrap = field.closest('.field');
    wrap.classList.toggle('field--error', !!msg);
    var note = wrap.querySelector('.field__error');
    if (msg && !note) {
      note = document.createElement('span');
      note.className = 'field__error';
      wrap.appendChild(note);
    }
    if (note) { note.textContent = msg || ''; }
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();

    var v = {};
    ['first_name', 'last_name', 'email', 'phone', 'password'].forEach(function (n) {
      v[n] = (form.querySelector('[name="' + n + '"]').value || '').trim();
    });

    var errors = [];
    ['first_name', 'email', 'phone'].forEach(function (n) { setError(n, ''); });

    if (!v.first_name) { setError('first_name', 'We need a first name.'); errors.push('first_name'); }
    if (!SW_USER.isEmail(v.email)) { setError('email', 'That email address does not look right.'); errors.push('email'); }
    if (v.phone.replace(/[^0-9]/g, '').length < 7) { setError('phone', 'Please enter a valid phone number.'); errors.push('phone'); }

    if (errors.length) { return; }   // inline errors only — no event

    SW_USER.register(v);             // publishes SW_USER_DATA, fires sign_up

    form.style.display    = 'none';
    success.style.display = 'block';
  });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
