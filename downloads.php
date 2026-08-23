<?php
/**
 * Manuals, specs and service documents.
 *
 * No dataLayer events — GA4 defines file_download as an enhanced-measurement
 * event, but this store's tracking spec is GA4 ecommerce plus login / logout /
 * sign_up, so downloads stay untracked.
 */
require_once __DIR__ . '/includes/functions.php';
$PAGE_TITLE = 'Manuals & specs';

$siteDocs    = site_documents();
$productDocs = [];
foreach ($DOCUMENTS as $doc) {
    if ($doc['product'] === null) { continue; }
    $p = get_product($doc['product']);
    if ($p) { $productDocs[] = ['doc' => $doc, 'product' => $p]; }
}

require __DIR__ . '/includes/header.php';
?>

<nav class="trail"><a href="/index.php">Home</a> / Manuals</nav>

<div class="bar">
  <h1>Manuals &amp; specs</h1>
  <span class="bar__note"><?= count($DOCUMENTS) ?> documents · PDF</span>
</div>
<p class="muted" style="max-width:62ch;margin-bottom:30px;">
  Geometry charts, torque values, sizing and the team pack. Every file is a PDF
  generated on request — nothing binary lives in this repo.
</p>

<?php if ($siteDocs): ?>
<section>
  <div class="bar" style="border-top-width:1px;"><h2 style="font-size:1.1rem;">General</h2></div>
  <?= render_document_links($siteDocs) ?>
</section>
<?php endif; ?>

<?php if ($productDocs): ?>
<section style="margin-top:44px;">
  <div class="bar" style="border-top-width:1px;"><h2 style="font-size:1.1rem;">Product documents</h2></div>
  <?php foreach ($productDocs as $entry): ?>
    <div class="doc-set">
      <h3 class="doc-set__title">
        <a href="/product.php?id=<?= urlencode($entry['product']['id']) ?>">
          <?= htmlspecialchars($entry['product']['name']) ?>
        </a>
        <span class="muted"><?= htmlspecialchars($entry['product']['id']) ?></span>
      </h3>
      <?= render_document_links([$entry['doc']]) ?>
    </div>
  <?php endforeach; ?>
</section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
