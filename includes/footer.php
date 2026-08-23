</main>

<div class="shell">
  <?php render_newsletter('footer'); ?>
</div>

<footer class="endbar">
  <div class="shell endbar__inner">
    <div class="endbar__brand">
      <span class="logo__mark" aria-hidden="true">⛰</span>
      <p class="endbar__name">Switchback Supply</p>
      <p><?= htmlspecialchars($STORE['tagline']) ?></p>
      <p class="endbar__fine">
        A fictional outfitter built as a GA4 &amp; Google Tag Manager training environment.
        Nothing here is for sale and no data leaves your browser.
      </p>
    </div>

    <div class="endbar__cols">
      <div>
        <h4>Departments</h4>
        <?php global $CATEGORIES; foreach ($CATEGORIES as $navCat): ?>
          <a href="/category.php?id=<?= urlencode($navCat['id']) ?>"><?= htmlspecialchars($navCat['name']) ?></a>
        <?php endforeach; ?>
      </div>
      <div>
        <h4>Account</h4>
        <a href="/account.php">Sign in</a>
        <a href="/register.php">Create an account</a>
        <a href="/wishlist.php">Saved</a>
        <a href="/cart.php">Cart</a>
        <a href="/builder.php">Kit builder</a>
      </div>
      <div>
        <h4>Workshop</h4>
        <a href="/blog.php">Workshop Log</a>
        <a href="/locations.php">Stores &amp; workshops</a>
        <a href="/teams.php">Clubs &amp; teams</a>
        <a href="/downloads.php">Manuals &amp; specs</a>
        <a href="/contact.php">Contact</a>
      </div>
    </div>
  </div>

  <div class="shell endbar__legal">
    <span>© <?= date('Y') ?> <?= htmlspecialchars($STORE['legal']) ?> · Amsterdam</span>
    <button type="button" class="endbar__consent" data-consent-reopen>Cookie settings</button>
  </div>
</footer>

<script src="/assets/js/consent.js"></script>
<script src="/assets/js/main.js"></script>
<script src="/assets/js/auth.js"></script>
</body>
</html>
