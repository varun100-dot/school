<?php
// Zuvio Global School - Privacy Policy Page (Draft Pending School Legal Confirmation — SEO-004)
require_once dirname(__FILE__) . '/../includes/db.php';
require_once dirname(__FILE__) . '/../includes/helper.php';

safe_session_start();

$page_slug = 'privacy-policy';
$seo = [
    'seo_title' => 'Privacy Policy | Zuvio Global School',
    'meta_description' => 'Read the Privacy Policy of Zuvio Global School explaining how student and parent information is collected, used, stored, and protected.',
    'canonical_url' => 'https://zuvioglobalschool.com/privacy-policy',
    'og_title' => 'Privacy Policy — Zuvio Global School',
    'og_description' => 'How Zuvio Global School collects, uses, stores, and protects student and parent personal information.',
    'og_image' => '/assets/images/logo.png',
    'index_status' => 'index, follow'
];

include_once dirname(__FILE__) . '/../includes/header.php';

render_breadcrumbs([
    ['label' => 'Home', 'url' => '/'],
    ['label' => 'Privacy Policy']
]);
?>

<main id="main-content" class="legal-policy-page">
  <!-- Hero Section -->
  <section class="section-hero" style="background-color: var(--pastel-blue); padding: 4.5rem 1.5rem; text-align: center; border-bottom: 1px solid var(--color-border);">
    <div class="container" style="max-width: 860px;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 0.75rem;">
        Legal &amp; Data Protection
      </span>
      <h1 style="font-size: clamp(2rem, 4vw, 2.75rem); font-family: var(--font-primary); margin-bottom: 1rem; color: var(--color-navy-dark); font-weight: 700; line-height: 1.2;">
        Privacy Policy &ndash; Zuvio Global School
      </h1>
      <p style="font-size: 1.05rem; color: var(--color-muted); margin: 0 auto; max-width: 700px; line-height: 1.65;">
        Effective Date: <strong>30 November 2026</strong>
      </p>
    </div>
  </section>

  <!-- Policy Body -->
  <section class="section" style="background-color: #FFFFFF; padding: 4.5rem 0;">
    <div class="container" style="max-width: 900px;">

      <div style="background: #FFFFFF; border: 1.5px solid rgba(6, 43, 99, 0.14); border-radius: var(--radius-lg); padding: 2.75rem 2.5rem; box-shadow: var(--shadow-sm); color: var(--color-text); font-size: 0.98rem; line-height: 1.75;">
        <p style="margin-bottom: 1rem;">
          Welcome to Zuvio Global School. Your privacy is important to us. This Privacy Policy explains how Zuvio collects, uses, stores, and protects your personal information when you visit or use our website and online learning services.
        </p>
        <p style="margin-bottom: 2rem;">
          By using our website, you agree to the practices described in this Privacy Policy.
        </p>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">1. Information We Collect</h2>
        <p style="margin-bottom: 0.75rem;">When you use Zuvio Global School, we may collect the following information:</p>
        <ul style="padding-left: 1.35rem; margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.45rem;">
          <li><strong>Personal Information:</strong> Name, email address, phone number, age, and other details provided during registration.</li>
          <li><strong>Account Information:</strong> Username, password, and login details.</li>
          <li><strong>Educational Information:</strong> Course enrolments, learning progress, quiz results, assignments, and academic performance.</li>
          <li><strong>Technical Information:</strong> IP address, browser type, device information, and website usage data.</li>
          <li><strong>Payment Information:</strong> Billing details and transaction records if paid courses or services are offered.</li>
        </ul>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">2. How We Use Your Information</h2>
        <p style="margin-bottom: 0.75rem;">We use collected information to:</p>
        <ul style="padding-left: 1.35rem; margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.4rem;">
          <li>Create and manage student accounts.</li>
          <li>Provide online classes, courses, and educational resources.</li>
          <li>Track student progress and academic performance.</li>
          <li>Communicate important announcements and updates.</li>
          <li>Respond to questions and provide customer support.</li>
          <li>Improve website functionality and learning experiences.</li>
          <li>Maintain website security and prevent unauthorized access.</li>
          <li>Process payments for paid services, where applicable.</li>
        </ul>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">3. Protection of Student Information</h2>
        <p style="margin-bottom: 0.75rem;">At Zuvio, we take reasonable steps to protect students&rsquo; personal information from unauthorized access, misuse, alteration, or disclosure.</p>
        <p style="margin-bottom: 1.5rem;">We use appropriate security measures to safeguard information. However, no online platform can guarantee complete security.</p>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">4. Sharing of Personal Information</h2>
        <p style="margin-bottom: 0.75rem;">Zuvio does not sell or rent students&rsquo; personal information to third parties. We may share information only when necessary:</p>
        <ul style="padding-left: 1.35rem; margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.4rem;">
          <li>With trusted service providers who help us operate our website.</li>
          <li>With teachers or authorized school administrators for educational purposes.</li>
          <li>With payment providers to process transactions.</li>
          <li>When required by law or legal authorities.</li>
          <li>To protect the rights, safety, and security of our users and platform.</li>
        </ul>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">5. Cookies and Website Tracking</h2>
        <p style="margin-bottom: 0.75rem;">Our website may use cookies and similar technologies to:</p>
        <ul style="padding-left: 1.35rem; margin-bottom: 0.85rem; display: flex; flex-direction: column; gap: 0.4rem;">
          <li>Improve website performance.</li>
          <li>Remember user preferences.</li>
          <li>Understand how visitors use our website.</li>
          <li>Provide a better browsing experience.</li>
        </ul>
        <p style="margin-bottom: 1.5rem;">Users can manage or disable cookies through their browser settings. Some website features may not work properly if cookies are disabled.</p>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">6. Children&rsquo;s Privacy</h2>
        <p style="margin-bottom: 0.75rem;">Zuvio Global School is an educational platform that may be used by children and students.</p>
        <p style="margin-bottom: 0.75rem;">We take children&rsquo;s privacy seriously. Where required by applicable law, parental or guardian consent will be obtained before collecting personal information from children.</p>
        <p style="margin-bottom: 1.5rem;">Parents or guardians may contact us to review, update, or request deletion of their child&rsquo;s personal information.</p>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">7. Third-Party Links</h2>
        <p style="margin-bottom: 0.75rem;">Our website may contain links to third-party websites, educational platforms, or external services.</p>
        <p style="margin-bottom: 1.5rem;">Zuvio is not responsible for the privacy practices, content, or security of those external websites. We encourage users to read their respective privacy policies.</p>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">8. Data Retention</h2>
        <p style="margin-bottom: 0.75rem;">We retain personal information only for as long as necessary to provide our educational services, maintain student accounts, meet legal obligations, and resolve disputes.</p>
        <p style="margin-bottom: 1.5rem;">When information is no longer required, we take reasonable steps to delete or securely dispose of it.</p>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">9. Your Privacy Rights</h2>
        <p style="margin-bottom: 0.75rem;">Depending on applicable laws, users may have the right to:</p>
        <ul style="padding-left: 1.35rem; margin-bottom: 0.85rem; display: flex; flex-direction: column; gap: 0.4rem;">
          <li>Request access to their personal information.</li>
          <li>Correct inaccurate or incomplete information.</li>
          <li>Request deletion of personal information.</li>
          <li>Withdraw consent where processing is based on consent.</li>
          <li>Ask questions about how their information is being used.</li>
        </ul>
        <p style="margin-bottom: 1.5rem;">To exercise these rights, please contact the Zuvio support team.</p>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">10. Changes to This Privacy Policy</h2>
        <p style="margin-bottom: 0.75rem;">Zuvio reserves the right to update or modify this Privacy Policy whenever necessary.</p>
        <p style="margin-bottom: 1.5rem;">Any changes will be published on this page along with the updated effective date. We encourage users to review this page regularly.</p>

        <h2 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin: 2rem 0 0.75rem 0;">11. Contact Us</h2>
        <p style="margin-bottom: 0.75rem;">If you have any questions, concerns, or requests regarding this Privacy Policy, please contact us:</p>
        <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 1.15rem 1.35rem; line-height: 1.8;">
          <div><strong>Website:</strong> <a href="https://zuvioglobalschool.com/" style="color: var(--color-teal); text-decoration: underline;">https://zuvioglobalschool.com/</a></div>
          <div><strong>Email:</strong> <a href="mailto:info@zuvioglobalschool.com" style="color: var(--color-teal); text-decoration: underline;">info@zuvioglobalschool.com</a></div>
          <div><strong>Contact:</strong> <a href="tel:+917827262956" style="color: var(--color-teal); text-decoration: underline;">+91 7827262956</a></div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include_once dirname(__FILE__) . '/../includes/footer.php'; ?>
