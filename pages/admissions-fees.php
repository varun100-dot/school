<?php
// Zuvio Global School - Dedicated Fee Structure Page
require_once dirname(__FILE__) . '/../includes/db.php';
require_once dirname(__FILE__) . '/../includes/helper.php';

safe_session_start();

// CMS synchronization
$db_adm = get_json_setting('cms_admissions', []);
if (!isset($_SESSION['mock_admissions_cms']) || !empty($db_adm)) {
    $_SESSION['mock_admissions_cms'] = !empty($db_adm) ? $db_adm : [];
}
$adm_cms = &$_SESSION['mock_admissions_cms'];

// School-supplied approved fee structure (Website content.docx, page 5 — SEO-035 & SEO-036)
// Annual Total = Registration (₹500) + Admission (₹2,500) + 4 × Quarterly Tuition
$approved_school_tiers = [
    ['grade' => 'Pre Primary',  'reg_fee' => '500', 'adm_fee' => '2,500', 'tuition_q' => '18,000', 'total_annual' => '75,000'],
    ['grade' => 'Kindergarten', 'reg_fee' => '500', 'adm_fee' => '2,500', 'tuition_q' => '18,000', 'total_annual' => '75,000'],
    ['grade' => 'Grade 1–2',    'reg_fee' => '500', 'adm_fee' => '2,500', 'tuition_q' => '21,600', 'total_annual' => '89,400'],
    ['grade' => 'Grade 3–5',    'reg_fee' => '500', 'adm_fee' => '2,500', 'tuition_q' => '23,700', 'total_annual' => '97,800'],
    ['grade' => 'Grade 6–8',    'reg_fee' => '500', 'adm_fee' => '2,500', 'tuition_q' => '27,600', 'total_annual' => '1,13,400'],
    ['grade' => 'Grade 9–10',   'reg_fee' => '500', 'adm_fee' => '2,500', 'tuition_q' => '28,650', 'total_annual' => '1,17,600'],
    ['grade' => 'Grade 11–12',  'reg_fee' => '500', 'adm_fee' => '2,500', 'tuition_q' => '30,600', 'total_annual' => '1,25,400']
];

$fees_data = [
    'title' => $adm_cms['fees']['title'] ?? 'Fee Structure 2026–2027',
    'subtitle' => $adm_cms['fees']['subtitle'] ?? 'Transparent, predictable tuition without hidden infrastructural overheads or unexpected surcharges.',
    'tiers' => $approved_school_tiers,
    'payment_notes' => 'Fees to be paid on a quarterly basis between 1st to 10th of the first month of each quarter. 1st Quarter: April – June | 2nd Quarter: July – September | 3rd Quarter: October – December | 4th Quarter: January – March.',
    'complimentary_note' => 'BOOKS / ERP / LMS / AI CAREER COUNSELLOR / AI TUTOR — COMPLIMENTARY | High-quality advanced LMS access and ERP support included in the annual fees.',
    'pdf_url' => $adm_cms['fees']['pdf_url'] ?? '/assets/docs/Zuvio_Academic_Calendar_2026_27.pdf'
];

$page_slug = 'admissions-fees';
$seo = [
    'seo_title' => 'Online School Fee Structure 2026–27 (INR) | Zuvio School',
    'meta_description' => 'Check Zuvio Global School\'s 2026–27 quarterly & annual tuition fees from Pre-Primary to Grade 12. Includes Oxford books, live LMS, ERP & zero hidden fees.',
    'canonical_url' => BASE_URL . '/admissions/fees',
    'og_title' => 'Online School Fee Structure 2026–27 (INR) | Zuvio School',
    'og_description' => 'Check Zuvio Global School\'s 2026–27 quarterly & annual tuition fees from Pre-Primary to Grade 12. Includes Oxford books, live LMS, ERP & zero hidden fees.',
    'og_image' => '/assets/images/about_us_hero.jpg',
    'index_status' => 'index, follow'
];

include_once dirname(__FILE__) . '/../includes/header.php';

render_breadcrumbs([
    ['label' => 'Home', 'url' => '/'],
    ['label' => 'Admissions', 'url' => '/admissions'],
    ['label' => 'Fees']
]);
?>

<main class="admissions-fees-page">
  <!-- Hero Section -->
  <section class="section-hero" style="background-color: var(--pastel-blue); padding: 5rem 1.5rem; text-align: center; border-bottom: 1px solid var(--color-border);">
    <div class="container" style="max-width: 850px;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 0.75rem;">
        Transparent Investment
      </span>
      <h1 style="font-size: 2.85rem; font-family: var(--font-primary); margin-bottom: 1rem; color: var(--color-navy-dark); font-weight: 700; line-height: 1.2;">
        Zuvio Global School Fee Structure 2026–2027 (Quarterly &amp; Annual)
      </h1>
      <p style="font-size: 1.15rem; font-weight: 500; line-height: 1.6; color: var(--color-text); margin: 0 auto; max-width: 740px;">
        <?php echo h($fees_data['subtitle']); ?>
      </p>
    </div>
  </section>

  <!-- Official Fee Structure Table -->
  <section class="section" style="background-color: #FFFFFF; padding: 5.5rem 0; border-bottom: 1px solid var(--color-border);">
    <div class="container">
      <div class="text-center" style="max-width: 750px; margin: 0 auto 3.5rem auto;">
        <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;">
          Approved Tuition Schedule
        </span>
        <h2 style="font-size: 2.35rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);">
          Pre-Primary to Grade 12 Fee Matrix
        </h2>
        <p style="color: var(--color-muted); font-size: 1rem; margin-top: 0.5rem;">
          In partnership with Oxford University Press • Learning Beyond Boundaries
        </p>
      </div>

      <?php
        $fee_explorer_props = ['tiers' => array_values($fees_data['tiers'])];
      ?>
      <script type="application/json" id="zuvio-fee-explorer-props"><?php echo json_encode($fee_explorer_props, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
      <div id="react-fee-explorer" data-react-island="FeeExplorer" data-props-id="zuvio-fee-explorer-props">
      <div style="background-color: #FFFFFF; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); overflow-x: auto; border: 1.5px solid rgba(6, 43, 99, 0.16); max-width: 1060px; margin: 0 auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.95rem; min-width: 700px;">
          <thead>
            <tr style="background-color: var(--color-navy-dark); color: #FFFFFF; font-family: var(--font-primary);">
              <th style="padding: 1.15rem 1.5rem;">Grade / Level</th>
              <th style="padding: 1.15rem 1.5rem;">Registration Fee<br><span style="font-size: 0.75rem; opacity: 0.85; font-weight: normal;">(One Time)</span></th>
              <th style="padding: 1.15rem 1.5rem;">Admission Fee<br><span style="font-size: 0.75rem; opacity: 0.85; font-weight: normal;">(One Time)</span></th>
              <th style="padding: 1.15rem 1.5rem;">Tuition Fees<br><span style="font-size: 0.75rem; opacity: 0.85; font-weight: normal;">(Per Quarter Q1–Q4)</span></th>
              <th style="padding: 1.15rem 1.5rem;">Total Fees<br><span style="font-size: 0.75rem; opacity: 0.85; font-weight: normal;">(Annual Total)</span></th>
            </tr>
          </thead>
          <tbody style="color: var(--color-text);">
            <?php foreach ($fees_data['tiers'] as $i => $row): 
              $bg = ($i % 2 === 1) ? 'background-color: var(--color-surface-warm);' : '';
            ?>
              <tr style="border-bottom: 1px solid var(--color-border); <?php echo $bg; ?>">
                <td style="padding: 1.15rem 1.5rem; font-weight: 700; color: var(--color-navy);">
                  <?php echo h($row['grade']); ?>
                </td>
                <td style="padding: 1.15rem 1.5rem; font-weight: 600;">
                  ₹<?php echo h($row['reg_fee']); ?>
                </td>
                <td style="padding: 1.15rem 1.5rem; font-weight: 600;">
                  ₹<?php echo h($row['adm_fee']); ?>
                </td>
                <td style="padding: 1.15rem 1.5rem; font-weight: 700; color: var(--color-teal);">
                  ₹<?php echo h($row['tuition_q']); ?>
                </td>
                <td style="padding: 1.15rem 1.5rem; font-weight: 800; color: var(--color-navy-dark); font-size: 1.05rem;">
                  ₹<?php echo h($row['total_annual']); ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      </div>
      <?php require_once dirname(__FILE__) . '/../includes/react-assets.php'; render_react_island_assets(); ?>

      <!-- Payment Schedule Note -->
      <div style="max-width: 1060px; margin: 2rem auto 0 auto; padding: 1.5rem 2rem; background-color: var(--color-surface-warm); border-radius: var(--radius-md); border-left: 5px solid var(--color-gold); font-size: 0.92rem; color: var(--color-navy); line-height: 1.6; border: 1.5px solid rgba(6, 43, 99, 0.16); border-left-width: 5px;">
        <strong style="color: var(--color-navy); font-size: 0.95rem;">Payment Schedule &amp; Policy:</strong>
        <p style="margin: 0.25rem 0 0.5rem 0; color: var(--color-text);">
          <?php echo h($fees_data['payment_notes']); ?>
        </p>
        <p style="margin: 0; font-size: 0.88rem; color: var(--color-muted);">
          Please review our <a href="/refund-policy" style="color: var(--color-teal); font-weight: 600; text-decoration: underline;">Refund Policy</a> before making any fee payment.
        </p>
      </div>

      <!-- Complimentary Books / ERP / LMS / AI Callout Banner -->
      <div style="max-width: 1060px; margin: 1.5rem auto 0 auto; padding: 1.5rem 2rem; background-color: #e6f9f0; border-radius: var(--radius-md); border: 1.5px solid #a7f3d0; border-left: 5px solid #059669; font-size: 0.95rem; color: #065f46; display: flex; align-items: center; gap: 1rem;">
        <span style="font-size: 1.75rem; flex-shrink: 0;">🎁</span>
        <div>
          <strong style="font-size: 1.05rem; display: block; margin-bottom: 0.2rem;">BOOKS / ERP / LMS / AI CAREER COUNSELLOR / AI TUTOR — COMPLIMENTARY</strong>
          <span style="color: #047857; font-size: 0.92rem; line-height: 1.5;">
            High-quality advanced LMS access and ERP support included in the annual fees.
          </span>
        </div>
      </div>
    </div>
  </section>

  <!-- Value & Transparency Section -->
  <section class="section" style="background-color: var(--pastel-blue); padding: 5rem 0; border-bottom: 1px solid var(--color-border);">
    <div class="container">
      <div class="text-center" style="max-width: 750px; margin: 0 auto 3.5rem auto;">
        <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;">
          What's Included
        </span>
        <h2 style="font-size: 2.35rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);">
          The Value of a Zuvio Education
        </h2>
        <p style="color: var(--color-muted); font-size: 1rem; margin-top: 0.5rem;">
          Investing in your child's global future with complete financial clarity.
        </p>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.75rem;">
        
        <div style="background: #FFFFFF; border-radius: var(--radius-md); padding: 2.25rem; border: 1.5px solid rgba(6, 43, 99, 0.16); box-shadow: var(--shadow-sm);">
          <div style="font-size: 2rem; margin-bottom: 0.75rem;">💻</div>
          <h3 style="font-size: 1.25rem; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 0.5rem;">Small Live Cohorts</h3>
          <p style="color: var(--color-text); font-size: 0.9rem; line-height: 1.6; margin: 0;">
            100% live teacher interaction in intimate 1:15–1:20 classrooms. Never pre-recorded video lectures or passive automated screens.
          </p>
        </div>

        <div style="background: #FFFFFF; border-radius: var(--radius-md); padding: 2.25rem; border: 1.5px solid rgba(6, 43, 99, 0.16); box-shadow: var(--shadow-sm);">
          <div style="font-size: 2rem; margin-bottom: 0.75rem;">📚</div>
          <h3 style="font-size: 1.25rem; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 0.5rem;">Oxford Learning Materials</h3>
          <p style="color: var(--color-text); font-size: 0.9rem; line-height: 1.6; margin: 0;">
            World-class curriculum resources, thematic workbooks, and Oxford Reading Club digital library access included at no extra cost.
          </p>
        </div>

        <div style="background: #FFFFFF; border-radius: var(--radius-md); padding: 2.25rem; border: 1.5px solid rgba(6, 43, 99, 0.16); box-shadow: var(--shadow-sm);">
          <div style="font-size: 2rem; margin-bottom: 0.75rem;">🚫</div>
          <h3 style="font-size: 1.25rem; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 0.5rem;">Zero Hidden Surcharges</h3>
          <p style="color: var(--color-text); font-size: 0.9rem; line-height: 1.6; margin: 0;">
            No campus maintenance funds, transport charges, uniform premiums, or building construction levies found in conventional brick-and-mortar schools.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- Cross Navigation Strip -->
  <section class="section" style="background-color: #FFFFFF; padding: 4.5rem 0; border-bottom: 1px solid var(--color-border);">
    <div class="container">
      <div style="background: linear-gradient(135deg, var(--color-navy-dark) 0%, var(--color-navy) 100%); border-radius: var(--radius-lg); padding: 3.5rem 2.5rem; color: #FFFFFF; text-align: center; border: 1.5px solid rgba(212, 175, 55, 0.3); box-shadow: var(--shadow-lg);">
        <h2 style="font-size: 2.2rem; color: #FFFFFF; font-family: var(--font-primary); margin-bottom: 1rem;">
          Ready to Apply for 2026–2027?
        </h2>
        <p style="max-width: 650px; margin: 0 auto 2rem auto; color: rgba(255, 255, 255, 0.9); font-size: 1.05rem; line-height: 1.7;">
          Submit your application today to lock in your child’s preferred live cohort time slot.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
          <a href="/admissions/enrol-now" class="btn btn-primary" style="background-color: var(--color-gold); color: var(--color-navy-dark); font-weight: 700; border: none; padding: 0.85rem 1.75rem; border-radius: var(--radius-sm); text-decoration: none;">
            Enrol Now &rarr;
          </a>
          <a href="/admissions/eligibility" class="btn" style="background-color: transparent; color: #FFFFFF; border: 1.5px solid #FFFFFF; font-weight: 600; padding: 0.85rem 1.75rem; border-radius: var(--radius-sm); text-decoration: none;">
            Check Eligibility
          </a>
          <a href="/faq" class="btn" style="background-color: transparent; color: #FFFFFF; border: 1.5px solid rgba(255, 255, 255, 0.6); font-weight: 600; padding: 0.85rem 1.75rem; border-radius: var(--radius-sm); text-decoration: none;">
            Parent FAQs
          </a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include_once dirname(__FILE__) . '/../includes/footer.php'; ?>
