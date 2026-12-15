<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require __DIR__ . '/includes/sections.php';

$pageTitle = 'Request Implants & Surgical Goods';
$inquiryStatus = $_GET['inquiry'] ?? '';
require __DIR__ . '/includes/header.php';
?>
<div class="sp-page">
  <div class="sp-inner sp-innerForm">
    <div class="sp-header sp-headerTight">
      <span class="sp-eyebrow">PRODUCT &amp; IMPLANT INQUIRY</span>
      <h1 class="sp-title sp-titleSmall">Request Implants &amp; <span class="sp-accent">Surgical Goods</span></h1>
      <p class="sp-lede sp-ledeSmall">MediOrtho Link Bangalore &bull; Certified by Govt. of India (ISO 13485:2012 &amp; MSME). Partnering with orthopedic surgeons, hospitals, and academicians across India.</p>
    </div>

    <div class="sp-card">
      <form class="ap-form" method="post" action="<?= e(u('/api/inquiries')) ?>" data-inquiry-form
            data-text-idle="SUBMIT REQUEST TO MEDI ORTHO LINK" data-text-submitting="SUBMITTING…">
        <input type="hidden" name="source" value="appointment">
        <input type="hidden" name="redirect" value="/appointment">
        <input type="text" name="website" tabindex="-1" autocomplete="off" class="x-hp" aria-hidden="true">
        <div>
          <label for="category" class="sp-formLabel">Select Product / Service Category</label>
          <select id="category" name="category" required class="sp-formControl">
            <option value="">Choose Category</option>
            <?= inquiry_category_options(['Orthopaedic Joint & Trauma Implants', 'Surgical Goods & Instruments', 'Manufacturer Distribution Partnership', 'Surgeon Clinical Collaboration']) ?>
          </select>
        </div>
        <div>
          <label for="practice" class="sp-formLabel">Your Name / Healthcare Practice</label>
          <input id="practice" name="name" type="text" placeholder="Dr. / Hospital Name" required maxlength="256" class="sp-formControl">
        </div>
        <div>
          <label for="phone" class="sp-formLabel">Phone Number</label>
          <input id="phone" name="phone" type="tel" placeholder="+91..." required maxlength="64" class="sp-formControl">
        </div>
        <div>
          <label for="city" class="sp-formLabel">City / Location</label>
          <input id="city" name="city" type="text" placeholder="e.g. Bangalore, Hyderabad, Chennai..." required maxlength="256" class="sp-formControl">
        </div>
        <div class="ap-actions">
          <button type="submit" class="sh-primaryButton ap-submit">
            <span class="sh-primaryButtonText" data-submit-label>SUBMIT REQUEST TO MEDI ORTHO LINK</span>
            <span class="sh-primaryButtonBg"></span>
          </button>
          <p class="sp-formNote" data-status="submitted"<?= $inquiryStatus === 'ok' ? '' : ' hidden' ?>>Request received &mdash; our Bangalore team will contact you shortly.</p>
          <p class="sp-formNote" data-status="error"<?= $inquiryStatus === 'error' ? '' : ' hidden' ?>>Something went wrong &mdash; please try again.</p>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
