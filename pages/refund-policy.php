<?php
// Zuvio Global School - Refund Policy Page (Draft Pending School Legal Confirmation — SEO-006)
require_once dirname(__FILE__) . '/../includes/db.php';
require_once dirname(__FILE__) . '/../includes/helper.php';

safe_session_start();

$page_slug = 'refund-policy';
$seo = [
    'seo_title' => 'Refund Policy | Zuvio Global School',
    'meta_description' => 'Read the Refund Policy of Zuvio Global School regarding course payments, payment errors, and course or service changes.',
    'canonical_url' => 'https://zuvioglobalschool.com/refund-policy',
    'og_title' => 'Refund Policy — Zuvio Global School',
    'og_description' => 'Official fee and payment refund terms for Zuvio Global School.',
    'og_image' => '/assets/images/logo.png',
    'index_status' => 'index, follow'
];

include_once dirname(__FILE__) . '/../includes/header.php';

render_breadcrumbs([
    ['label' => 'Home', 'url' => '/'],
    ['label' => 'Admissions', 'url' => '/admissions'],
    ['label' => 'Refund Policy']
]);
?>

<main id="main-content" class="legal-policy-page">
  <!-- Hero Section -->
  <section class="section-hero" style="background-color: var(--pastel-blue); padding: 4.5rem 1.5rem; text-align: center; border-bottom: 1px solid var(--color-border);">
    <div class="container" style="max-width: 860px;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 0.75rem;">
        Admissions &amp; Fee Policy
      </span>
      <h1 style="font-size: clamp(2rem, 4vw, 2.75rem); font-family: var(--font-primary); margin-bottom: 1rem; color: var(--color-navy-dark); font-weight: 700; line-height: 1.2;">
        Refund Policy &ndash; Zuvio Global School
      </h1>
      <p style="font-size: 1.05rem; color: var(--color-muted); margin: 0 auto; max-width: 700px; line-height: 1.65;">
        Please read our Refund Policy carefully before making any payment.
      </p>
    </div>
  </section>

  <!-- Policy Body -->
  <section class="section" style="background-color: #FFFFFF; padding: 4.5rem 0;">
    <div class="container" style="max-width: 900px;">

      <div style="background: #FFFFFF; border: 1.5px solid rgba(6, 43, 99, 0.14); border-radius: var(--radius-lg); padding: 2.75rem 2.5rem; box-shadow: var(--shadow-sm); color: var(--color-text); font-size: 0.98rem; line-height: 1.75;">
        <p style="margin-bottom: 1rem;">
          At Zuvio Global School, we aim to provide quality online education and learning services to all our students.
        </p>
        <p style="margin-bottom: 2rem;">
          Please read our Refund Policy carefully before making any payment.
        </p>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">1. No Refund Policy</h2>
        <p style="margin-bottom: 0.75rem;">
          <strong>All payments made to Zuvio Global School are FINAL AND NON-REFUNDABLE.</strong>
        </p>
        <p style="margin-bottom: 0.75rem;">
          Once a student has completed a payment for any course, subscription, class, or educational service, the amount paid will not be refunded under any circumstances, including:
        </p>
        <ul style="padding-left: 1.35rem; margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.4rem;">
          <li>Change of mind after payment.</li>
          <li>Cancellation of course enrollment by the student.</li>
          <li>Failure to attend online classes.</li>
          <li>Personal reasons or scheduling conflicts.</li>
          <li>Discontinuation of a course by the student.</li>
          <li>Partial use or non-use of purchased services.</li>
        </ul>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">2. Before Making a Payment</h2>
        <p style="margin-bottom: 0.75rem;">Students and parents are advised to carefully review all course details, fees, features, and terms before completing a payment.</p>
        <p style="margin-bottom: 1.5rem;">By making a payment, you acknowledge that you have read, understood, and agreed to this Refund Policy.</p>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">3. Payment Errors</h2>
        <p style="margin-bottom: 0.75rem;">If a payment is accidentally deducted multiple times or an amount is debited without a successful transaction, please contact our support team with the relevant transaction details.</p>
        <p style="margin-bottom: 1.5rem;">Verified duplicate or failed transactions will be handled in accordance with applicable payment and legal requirements.</p>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">4. Course and Service Changes</h2>
        <p style="margin-bottom: 0.75rem;">Zuvio Global School reserves the right to make reasonable changes to course schedules, learning materials, or instructors when necessary.</p>
        <p style="margin-bottom: 1.5rem;">If Zuvio cancels a paid course or is unable to provide the purchased service, appropriate remedies will be provided in accordance with applicable law.</p>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">5. Contact Us</h2>
        <p style="margin-bottom: 0.75rem;">For payment-related questions or assistance, please contact us:</p>
        <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 1.15rem 1.35rem; line-height: 1.8;">
          <div><strong>Website:</strong> <a href="https://zuvioglobalschool.com/" style="color: var(--color-teal); text-decoration: underline;">https://zuvioglobalschool.com/</a></div>
          <div><strong>Email:</strong> <a href="mailto:info@zuvioglobalschool.com" style="color: var(--color-teal); text-decoration: underline;">info@zuvioglobalschool.com</a></div>
          <div><strong>Phone:</strong> <a href="tel:+917827262956" style="color: var(--color-teal); text-decoration: underline;">+91 7827262956</a></div>
        </div>
      </div>

      <div style="margin-top: 2rem; text-align: center;">
        <a href="/admissions/fees" class="btn btn-outline" style="border-color: var(--color-navy); color: var(--color-navy);">
          &larr; Back to Fee Structure
        </a>
      </div>
    </div>
  </section>
</main>

<?php include_once dirname(__FILE__) . '/../includes/footer.php'; ?>
