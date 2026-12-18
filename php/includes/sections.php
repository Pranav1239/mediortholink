<?php
declare(strict_types=1);

/** Sections shared between pages. */

function section_eyebrow(string $text, string $prefix = 'pg'): void
{
    echo '<div class="pg-aboutFlex">' . pill($text) . '</div>';
}

function section_core_values(): void
{
    $coreValues = [
        ['1. Compliance', 'Every implant and instrument we distribute is handled under our ISO 9001:2015 certified quality system.', '/images/698c8ac434c62ed3717bf9f5_Frame_1.webp', 'Compliance'],
        ['2. Quality Assurance', 'Stringent quality norms and thorough checks ensure every product meets global surgical standards.', '/images/698c8cddef506d391c6c44f8_Frame_2.webp', 'Quality Assurance'],
        ['3. Commitment', 'We are committed to collaboration and innovation, partnering closely with surgeons and hospitals.', '/images/698c8d2eb5cb37dc80f8d041_Frame_3.webp', 'Commitment'],
    ]; ?>
  <section class="sh-section">
    <div class="sh-container">
      <div class="pg-whyWrapper">
        <div class="pg-whyTop">
          <div class="pg-whyFlex">
            <?php section_eyebrow('Our Core Values'); ?>
            <h2 class="pg-whyTitle">Built on 3 Principles</h2>
          </div>
          <p class="pg-whyDesp">Compliance, quality assurance, and commitment guide everything we do at MediOrtho Link.</p>
        </div>
        <div class="pg-whyCards">
          <?php foreach ($coreValues as [$title, $desc, $icon, $alt]): ?>
            <div>
              <div class="pg-whyCard">
                <img src="<?= e(u($icon)) ?>" width="240" height="240" loading="lazy" alt="<?= e($alt) ?>" class="pg-whyIcon">
                <div class="pg-careFlex">
                  <h3 class="pg-careText"><?= e($title) ?></h3>
                  <p class="pg-careDesp"><?= e($desc) ?></p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
<?php }

function section_excellence(string $image): void
{ ?>
  <section class="pg-aboutDesignSection">
    <div class="sh-container">
      <div class="pg-aboutDesignWrapper">
        <div class="pg-aboutDesignHeader">
          <div class="pg-aboutDesignHeaderLeft">
            <p class="pg-aboutDesignSubtag">Govt. Certified ISO &amp; MSME</p>
            <h2 class="pg-aboutDesignTitle">MediOrtho Link provides global quality implants for surgical excellence.</h2>
          </div>
          <div class="pg-aboutDesignMetrics">
            <div class="pg-metricItem"><span class="pg-metricNumber">15+ Yrs</span><span class="pg-metricLabel">Industry Experience</span></div>
            <div class="pg-metricItem"><span class="pg-metricNumber">2013</span><span class="pg-metricLabel">Founded in Bangalore</span></div>
            <div class="pg-metricItem"><span class="pg-metricNumber">100%</span><span class="pg-metricLabel">ISO &amp; MSME Certified</span></div>
          </div>
        </div>
        <div class="pg-aboutDesignBody">
          <div class="pg-aboutDesignImageCard">
            <img src="<?= e(u($image)) ?>" width="1200" height="1400" loading="lazy" alt="MediOrtho Link Infrastructure &amp; Implants" class="pg-aboutDesignMainImage">
          </div>
          <div class="pg-aboutDesignCardsGrid">
            <div class="pg-aboutDesignCardRow">
              <div class="pg-aboutDesignCard pg-aboutDesignCardBlue">
                <h3 class="pg-aboutDesignCardTitle">ISO 9001:2015 &amp; MSME Certified</h3>
                <p class="pg-aboutDesignCardDesc">Certified by the Government of India with ISO 9001:2015 and MSME registration, ensuring maximum surgical precision and international safety standards.</p>
              </div>
              <div class="pg-aboutDesignCard pg-aboutDesignCardGray">
                <h3 class="pg-aboutDesignCardTitle">Yeshwanthpur, Bangalore Hub</h3>
                <p class="pg-aboutDesignCardDesc">Operating from our facility in Yeshwanthpur, Bangalore, equipped for warehousing and rapid order fulfillment.</p>
              </div>
            </div>
            <div class="pg-aboutDesignCard pg-aboutDesignCardGray pg-aboutDesignCardFull">
              <h3 class="pg-aboutDesignCardTitle">Pan-India &amp; Subcontinent Supply</h3>
              <p class="pg-aboutDesignCardDesc">Over a decade of trusted distribution of orthopaedic joint replacements, trauma plates, and specialized surgical instruments to leading healthcare providers.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php }

function section_faq(): void
{
    $faqs = all_faqs(); ?>
  <div class="faq-wrapper fq" data-faq>
    <div class="faq-top fq-side">
      <?= pill('FAQ') ?>
      <h2 class="faq-title fq-title">Questions, answered.</h2>
      <p class="faq-subtitle fq-sub">Everything you need to know about MediOrtho Link, our Bangalore facility, certifications and how we work with surgeons.</p>
      <div class="fq-help">
        <strong>Still have a question?</strong>
        <p>Our team is happy to help with products, availability or documentation.</p>
        <a href="<?= e(u('/contact')) ?>" class="x-btn x-btn--dark">Contact Us <span aria-hidden="true">&rarr;</span></a>
      </div>
    </div>
    <div class="faq-list">
      <?php foreach ($faqs as $i => $item): $open = $i === 0; ?>
        <div class="faq-item<?= $open ? ' faq-itemOpen' : '' ?>">
          <button type="button" class="faq-question" aria-expanded="<?= $open ? 'true' : 'false' ?>">
            <span><?= e($item['question']) ?></span>
            <span class="faq-toggleIcon" aria-hidden="true"><?= $open ? '−' : '+' ?></span>
          </button>
          <div class="faq-answerWrap" style="max-height: <?= $open ? '400px' : '0px' ?>">
            <p class="faq-answer"><?= e($item['answer']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
<?php }

function section_process_steps(): void
{
    $steps = [
        ['01', 'Surgeon & Partner Consultation', 'Clinical Insights & Requirement Analysis',
            'We partner directly with orthopedic surgeons and healthcare professionals to translate real-world clinical requirements into precise implant specifications.',
            ['Clinical Case Consultation', 'Surgeon Collaboration', 'Custom Equipment Sourcing'],
            '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" /><path d="M14 2a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2" />'],
        ['02', 'ISO & MSME Quality Assured Selection', 'Global Quality & Certified Procurement',
            'Sourced and managed at our facility in Yeshwanthpur, Bangalore, under our ISO 9001:2015 certified quality system and Government of India MSME registration.',
            ['ISO 9001:2015 & MSME Certified', 'Yeshwanthpur, Bangalore', 'Global Implant Standards'],
            '<path d="M4.8 2.3A.3.3 0 0 0 4.5 2.6V5A4 4 0 0 0 8 9h12a2 2 0 0 0 2-2V4.5a.5.5 0 0 0-.5-.5H4.8z" /><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" /><circle cx="12" cy="14" r="3" /><path d="M12 17v4" /><path d="M8 21h8" />'],
        ['03', 'Subcontinent Network & Support', 'Swift Distribution & Technical Expertise',
            'Our dedicated sales and technical team delivers orthopaedic implants and surgical goods across the Indian subcontinent with exceptional customer service.',
            ['Indian Subcontinent Reach', 'Technical Expertise', 'Dedicated Customer Support'],
            '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" /><path d="m9 12 2 2 4-4" />'],
    ]; ?>
  <section class="pr" data-pr>
    <div class="sh-container">
      <div class="pr-head">
        <?= pill('Our Clinical Partnership Process') ?>
        <h2 class="pr-title">From Clinical Insight to <span class="pg-accent">the Operating Theatre</span></h2>
        <p class="pr-lead">We go beyond supplying products &mdash; we partner with orthopaedic surgeons, healthcare professionals and academicians across India at every step.</p>
      </div>

      <div class="pr-flow">
        <div class="pr-line" aria-hidden="true"><span class="pr-line-fill"></span></div>
        <?php foreach ($steps as $idx => [$num, $title, $subtitle, $desc, $highlights, $svg]): ?>
          <article class="pr-step" style="--n: <?= $idx ?>">
            <div class="pr-node">
              <span class="pr-icon"><svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $svg ?></svg></span>
              <span class="pr-steplabel">Step <?= e($num) ?></span>
            </div>
            <div class="pr-card">
              <span class="pr-num" aria-hidden="true"><?= e($num) ?></span>
              <span class="pr-sub"><?= e($subtitle) ?></span>
              <h3 class="pr-name"><?= e($title) ?></h3>
              <p class="pr-desc"><?= e($desc) ?></p>
              <ul class="pr-list">
                <?php foreach ($highlights as $h): ?><li><span class="pr-check" aria-hidden="true"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg></span><?= e($h) ?></li><?php endforeach; ?>
              </ul>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="pr-cta">
        <p>Need implants or a product catalogue for an upcoming case?</p>
        <a href="<?= e(u('/appointment')) ?>" class="x-btn x-btn--dark">Request Catalogue &amp; Implants <span aria-hidden="true">&rarr;</span></a>
      </div>
    </div>
  </section>
<?php }

/** Category <option>s used by every inquiry form. */
function inquiry_category_options(array $labels): string
{
    $values = ['Orthopaedic Implants', 'Surgical Goods & Instruments', 'Manufacturer Partnership', 'Surgeon / Clinical Collaboration'];
    $html = '';
    foreach ($values as $i => $v) $html .= '<option value="' . e($v) . '">' . e($labels[$i] ?? $v) . '</option>';
    return $html;
}

/** Wireframe "terrain" mesh, drawn as SVG lines (decorative). */
function mesh_svg(string $class = '', int $rows = 9, int $cols = 26): string
{
    $w = 1200; $h = 260;
    $pt = static function (int $r, int $c) use ($rows, $cols, $w, $h): array {
        $t = $r / ($rows - 1);                       // 0 = far, 1 = near
        $spread = 0.55 + 0.45 * $t;                  // perspective: far rows are narrower
        $x = $w / 2 + ($c / ($cols - 1) - 0.5) * $w * 1.25 * $spread;
        $wave = sin($c * 0.55 + $r * 0.9) * 14 + sin($c * 0.21 - $r * 0.4) * 22;
        $y = 30 + pow($t, 1.35) * ($h - 40) - $wave * (0.35 + 0.65 * $t);
        return [round($x, 1), round($y, 1)];
    };
    $paths = '';
    for ($r = 0; $r < $rows; $r++) {
        $d = '';
        for ($c = 0; $c < $cols; $c++) { [$x, $y] = $pt($r, $c); $d .= ($c ? 'L' : 'M') . $x . ' ' . $y; }
        $paths .= '<path d="' . $d . '"/>';
    }
    for ($c = 0; $c < $cols; $c++) {
        $d = '';
        for ($r = 0; $r < $rows; $r++) { [$x, $y] = $pt($r, $c); $d .= ($r ? 'L' : 'M') . $x . ' ' . $y; }
        $paths .= '<path d="' . $d . '"/>';
    }
    $id = 'mg' . substr(md5($class . $rows . $cols), 0, 6);
    return '<svg class="' . e($class) . '" viewBox="0 0 ' . $w . ' ' . $h . '" preserveAspectRatio="none" aria-hidden="true" focusable="false">'
        . '<defs><linearGradient id="' . $id . '" x1="0" y1="0" x2="1" y2="0"><stop offset="0" stop-color="#22d3ee" stop-opacity="0"/><stop offset=".3" stop-color="#38bdf8"/><stop offset=".7" stop-color="#0ea5e9"/><stop offset="1" stop-color="#22d3ee" stop-opacity="0"/></linearGradient></defs>'
        . '<g fill="none" stroke="url(#' . $id . ')" stroke-width="1">' . $paths . '</g></svg>';
}

/** Small pill label used above section headings. */
function pill(string $text, string $extra = ''): string
{
    return '<span class="x-pill ' . e($extra) . '"><span class="x-pill-dot"></span>' . e($text) . '</span>';
}

/** "Why MediOrtho Link" — tab list on the left, detail panel on the right (auto-advances). */
function section_why_tabs(): void
{
    $tabs = [
        ['shield', 'ISO 9001:2015 & MSME Certified', 'Certified by the Government of India for quality and compliance.',
            'Certified Quality, Every Shipment', 'Every implant and instrument we distribute is handled under our ISO 9001:2015 certified quality system, backed by our Government of India MSME registration.',
            '/images/own/cert-koda-membership-clean.jpg'],
        ['home', 'Yeshwanthpur Distribution Hub', 'Warehousing and rapid fulfilment from Bangalore.',
            'Stocked & Ready in Bangalore', 'Our Yeshwanthpur facility keeps a deep inventory of implants and instruments, so hospitals get what they need without long lead times.',
            '/images/own/office-map-wall-blue.jpg'],
        ['box', 'Direct-to-OT Supply', 'Implant sets delivered straight to the operating theatre.',
            'Direct-to-OT Implant Delivery', 'We deliver complete implant and instrument sets directly to operating theatres across Bangalore and Karnataka, on schedule for every case.',
            '/images/new/SURGICAL-INSTRUMENTS-Surgical-home-page-Category-600x452.jpg'],
        ['info', 'Surgeon Partnerships', 'Built with orthopaedic surgeons and academicians.',
            'Clinical Insight, Practical Solutions', 'We work alongside orthopaedic surgeons and academicians to turn clinical insight into the right product range for every procedure.',
            '/images/new/SPINE-Surgical-home-page-Category-600x452.jpg'],
        ['document', 'Complete Documentation', 'Catalogues, certificates and technical data on request.',
            'Documentation You Can Rely On', 'Product catalogues, certification documents and technical specifications are available for every product line we supply.',
            '/images/own/reception-team.jpg'],
    ]; ?>
  <section class="wt" data-tabs>
    <div class="sh-container">
      <div class="wt-head">
        <?= pill('Why MediOrtho Link') ?>
        <h2 class="wt-title">Built on Precision &amp; Trust</h2>
        <p class="wt-lead">Over a decade of supplying certified orthopaedic implants and surgical goods to hospitals and surgeons across India.</p>
      </div>
      <div class="wt-grid">
        <div class="wt-list" role="tablist">
          <?php foreach ($tabs as $i => [$ic, $title, $short]): ?>
            <button type="button" class="wt-tab<?= $i === 0 ? ' is-active' : '' ?>" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" data-tab="<?= $i ?>">
              <span class="wt-ico"><?= icon($ic, 18) ?></span>
              <span class="wt-tab-text"><strong><?= e($title) ?></strong><small><?= e($short) ?></small></span>
              <span class="wt-chev" aria-hidden="true">&rsaquo;</span>
              <span class="wt-bar" aria-hidden="true"></span>
            </button>
          <?php endforeach; ?>
        </div>
        <div class="wt-panels">
          <?php foreach ($tabs as $i => [, , , $ptitle, $pdesc, $img]): ?>
            <div class="wt-panel<?= $i === 0 ? ' is-active' : '' ?>" role="tabpanel" data-panel="<?= $i ?>"<?= $i === 0 ? '' : ' aria-hidden="true"' ?>>
              <h3 class="wt-ptitle"><?= e($ptitle) ?></h3>
              <p class="wt-pdesc"><?= e($pdesc) ?></p>
              <div class="wt-media"><img src="<?= e(u($img)) ?>" alt="" loading="lazy"></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
<?php }

/** The two-step inquiry form (category cards + details). Posts to /api/inquiries. */
function inquiry_form(string $source, string $redirect, string $inquiryStatus = ''): void
{ ?>
      <form class="iq-form" method="post" action="<?= e(u('/api/inquiries')) ?>" data-inquiry-form
            data-text-idle="Send Request" data-text-submitting="Sending…"
            data-text-submitted="Request Sent" data-text-error="Try Again">
        <input type="hidden" name="source" value="<?= e($source) ?>">
        <input type="hidden" name="redirect" value="<?= e($redirect) ?>">
        <input type="text" name="website" tabindex="-1" autocomplete="off" class="x-hp" aria-hidden="true">

        <div class="iq-step"><span>1</span>What do you need?</div>
        <div class="iq-chips" role="radiogroup" aria-label="Category">
          <?php foreach ([['Orthopaedic Implants', 'Implants', 'Joints, trauma &amp; spine'], ['Surgical Goods & Instruments', 'Surgical Goods', 'Instruments &amp; OT supplies'], ['Manufacturer Partnership', 'Partnership', 'For manufacturers'], ['Surgeon / Clinical Collaboration', 'Collaboration', 'For surgeons']] as $k => [$val, $lbl, $hint]): ?>
            <label class="iq-chip">
              <input type="radio" name="category" value="<?= e($val) ?>" required<?= $k === 0 ? ' checked' : '' ?>>
              <span class="iq-chip-box"><strong><?= e($lbl) ?></strong><small><?= $hint ?></small></span>
            </label>
          <?php endforeach; ?>
        </div>

        <div class="iq-step"><span>2</span>Your details</div>
        <div class="iq-fields">
          <label class="iq-field iq-field--wide">
            <input name="name" type="text" maxlength="256" placeholder=" " required autocomplete="organization">
            <span>Your name / hospital</span>
          </label>
          <label class="iq-field">
            <input name="phone" type="tel" maxlength="256" placeholder=" " required autocomplete="tel">
            <span>Phone number</span>
          </label>
          <label class="iq-field iq-field--date">
            <input name="preferredDate" type="date" placeholder=" ">
            <span>Preferred contact date</span>
          </label>
        </div>

        <button type="submit" class="iq-submit"><span data-submit-label><?php
          echo $inquiryStatus === 'ok' ? 'Request Sent' : ($inquiryStatus === 'error' ? 'Try Again' : 'Send Request');
        ?></span><span class="iq-submit-ico" aria-hidden="true">&rarr;</span></button>

        <p class="iq-note iq-note--ok" data-status="submitted"<?= $inquiryStatus === 'ok' ? '' : ' hidden' ?>>Thank you &mdash; we&rsquo;ve received your request and will be in touch shortly.</p>
        <p class="iq-note iq-note--err" data-status="error"<?= $inquiryStatus === 'error' ? '' : ' hidden' ?>>Something went wrong. Please try again or call us on <?= e(setting('officePhone')) ?>.</p>
        <p class="iq-fine"><?= icon('shield', 14) ?> Your details are only used to respond to this request.</p>
      </form>
<?php }

/** Hero band at the top of inner pages. $title may contain <span class="pg-accent">. */
function page_hero(string $eyebrow, string $titleHtml, string $lead, string $extra = ''): void
{ ?>
  <header class="ph">
    <div class="sh-container ph-inner">
      <?= pill($eyebrow) ?>
      <h1 class="ph-title"><?= $titleHtml ?></h1>
      <?php if ($lead !== ''): ?><p class="ph-lead"><?= e($lead) ?></p><?php endif; ?>
      <?= $extra ?>
    </div>
  </header>
<?php }

/** YouTube ID from a link or a bare ID (settings: officeVideo). */
function youtube_id(string $v): string
{
    $v = trim($v);
    if (preg_match('~^[A-Za-z0-9_-]{11}$~', $v)) return $v;
    if (preg_match('~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', $v, $m)) return $m[1];
    return '';
}

/** Click-to-play office video (YouTube loads only after the click). */
function office_video(string $class = ''): void
{
    $id = youtube_id(setting('officeVideo'));
    if ($id === '') return; ?>
  <div class="vd <?= e($class) ?>" data-video="<?= e($id) ?>">
    <button type="button" class="vd-poster" aria-label="Play the MediOrtho Link office video">
      <img src="https://i.ytimg.com/vi/<?= e($id) ?>/hqdefault.jpg" alt="MediOrtho Link office video" loading="lazy">
      <span class="vd-play"><?= icon('play', 26, '#ffffff') ?></span>
      <span class="vd-label"><strong>Inside MediOrtho Link</strong><small>Watch our office tour</small></span>
    </button>
  </div>
<?php }

/** A client logo tile; falls back to an initials badge when there is no logo. */
function client_tile(array $c): void
{
    $words = preg_split('/[\s&]+/', preg_replace('/[^A-Za-z\s&]/', '', $c['name']), -1, PREG_SPLIT_NO_EMPTY);
    $initials = '';
    foreach ($words as $w) { if (strlen($initials) < 3 && !in_array(strtolower($w), ['of', 'and', 'the', 'institute'], true)) $initials .= strtoupper($w[0]); }
    ?>
  <div class="cl-tile">
    <div class="cl-logo">
      <?php if (!empty($c['logo'])): ?>
        <img src="<?= e(u($c['logo'])) ?>" alt="<?= e($c['name']) ?> logo" loading="lazy">
      <?php else: ?>
        <span class="cl-mono" aria-hidden="true"><?= e($initials) ?></span>
      <?php endif; ?>
    </div>
    <div class="cl-name"><strong><?= e($c['name']) ?></strong><?php if (!empty($c['city'])): ?><small><?= e($c['city']) ?></small><?php endif; ?></div>
  </div>
<?php }
