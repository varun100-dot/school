<?php
// Zuvio Global School — Standalone GCC Online School Landing Page (/gcc-online-school/)
require_once dirname(__FILE__) . '/../includes/db.php';
require_once dirname(__FILE__) . '/../includes/helper.php';

safe_session_start();

$csrf_token = generate_csrf_token();
$phone_display = get_setting('phone', '7827262956');
$whatsapp_num = get_setting('whatsapp', '7827262956');
$email_display = get_setting('general_email', 'info@zuvioglobalschool.com');

$grade_options = [
    'Nursery', 'LKG', 'UKG',
    'Grade 1', 'Grade 2', 'Grade 3', 'Grade 4', 'Grade 5',
    'Grade 6', 'Grade 7', 'Grade 8', 'Grade 9', 'Grade 10',
    'Grade 11', 'Grade 12'
];

$gcc_countries = [
    'UAE',
    'Saudi Arabia',
    'Qatar',
    'Kuwait',
    'Oman',
    'Bahrain',
    'Other'
];

$country_codes = [
    '+971' => '+971 UAE',
    '+966' => '+966 KSA',
    '+974' => '+974 QAT',
    '+965' => '+965 KWT',
    '+968' => '+968 OMN',
    '+973' => '+973 BHR',
    '+91'  => '+91 IND',
    '+44'  => '+44 UK',
    '+1'   => '+1 US'
];

$seo_title = "GCC Online School for Indian Families | Zuvio Global School";
$meta_desc = "An inclusive, flexible 100% online CBSE-mapped Indian school (NEP 2020 & NCF) for Indian families in UAE, Saudi Arabia, Qatar, Kuwait, Oman & Bahrain. Book a FREE Demo Class.";
$canonical_url = "https://zuvioglobalschool.com/gcc-online-school/";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo h($seo_title); ?></title>
  <meta name="description" content="<?php echo h($meta_desc); ?>">
  <link rel="canonical" href="<?php echo h($canonical_url); ?>">
  <meta property="og:title" content="<?php echo h($seo_title); ?>">
  <meta property="og:description" content="<?php echo h($meta_desc); ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?php echo h($canonical_url); ?>">
  <meta property="og:image" content="https://zuvioglobalschool.com/assets/images/gcc-landing/gcc-inclusive-learning.webp">
  <meta name="robots" content="index, follow">

  <link rel="icon" type="image/png" href="/assets/images/logo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/gcc-landing.css?v=<?php echo filemtime(dirname(__FILE__) . '/../css/gcc-landing.css'); ?>">

  <?php include dirname(__FILE__) . '/../includes/gtm-head.php'; ?>
  <?php include dirname(__FILE__) . '/../includes/meta-pixel-head.php'; ?>
</head>
<body class="zuvio-gcc-page">
<?php include dirname(__FILE__) . '/../includes/gtm-body.php'; ?>
<?php include dirname(__FILE__) . '/../includes/meta-pixel-body.php'; ?>

  <!-- ========================================================================
       HEADER
       ======================================================================== -->
  <header class="gcc-header" id="top">
    <div class="gcc-container gcc-hero-container">
      <div class="gcc-header-inner">
        <a href="/gcc-online-school/" class="gcc-logo-link" aria-label="Zuvio Global School">
          <img src="/assets/images/logo.png" alt="Zuvio Global School — Learning Beyond Boundaries" class="gcc-header-logo" width="180" height="50">
        </a>

        <nav class="gcc-nav" aria-label="Primary Navigation">
          <a href="#why-choose-zuvio">Why Zuvio</a>
          <a href="#gcc-global-learning">Global Lifestyle</a>
          <a href="#academic-continuity">Academic Pathways</a>
          <a href="/admissions">Admissions</a>
          <a href="/faq">FAQs</a>
        </nav>

        <div class="gcc-header-actions">
          <a href="#gcc-enquiry-form" class="gcc-btn-pill gcc-btn-teal">Book a FREE Demo Class</a>
          <button type="button" class="gcc-menu-btn" id="gcc-menu-toggle" aria-label="Toggle Menu" aria-expanded="false">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
          </button>
        </div>
      </div>
    </div>

    <div class="gcc-mobile-drawer" id="gcc-mobile-drawer">
      <a href="#why-choose-zuvio">Why Zuvio</a>
      <a href="#gcc-global-learning">Global Lifestyle</a>
      <a href="#academic-continuity">Academic Pathways</a>
      <a href="/admissions">Admissions</a>
      <a href="/faq">FAQs</a>
      <a href="#gcc-enquiry-form" class="gcc-btn-pill gcc-btn-gold" style="margin-top: 6px;">Book a FREE Demo Class</a>
    </div>
  </header>

  <main>
    <!-- ======================================================================
         SECTION 1: MAIN HERO — EVERY CHILD BELONGS (EXACT REFERENCE DESIGN)
         Full-bleed AI background image + Left Text & 3 Circular Icons + Right Form + Bottom Wave Trust Bar
         ====================================================================== -->
    <section class="gcc-hero" id="hero">
      <div class="gcc-hero-bg-overlay" aria-hidden="true"></div>
      <div class="gcc-container gcc-hero-container">
        <div class="gcc-hero-grid">

          <!-- Left Zone: Exact "Every Child Belongs" Headline, Copy & 3 Circular Gold Icons -->
          <div class="gcc-hero-left">
            <h1 class="gcc-hero-belongs-h1">
              <span class="gcc-belongs-navy">Every Child Belongs at</span>
              <span class="gcc-belongs-gold-row">
                <span class="gcc-belongs-gold"> Zuvio Global School.</span>
                <svg class="gcc-belongs-heart" width="42" height="42" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                  <path d="M24 38.5C24 38.5 9 29.2 9 18.8C9 13.9 12.8 10.5 17.2 10.5C20.2 10.5 22.7 12.2 24 14.6C25.3 12.2 27.8 10.5 30.8 10.5C35.2 10.5 39 13.9 39 18.8C39 29.2 24 38.5 24 38.5Z" stroke="#C89328" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                  <line x1="37" y1="6" x2="40" y2="3" stroke="#C89328" stroke-width="2.2" stroke-linecap="round"/>
                  <line x1="42" y1="11" x2="46" y2="10" stroke="#C89328" stroke-width="2.2" stroke-linecap="round"/>
                  <line x1="30" y1="5" x2="31" y2="2" stroke="#C89328" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
              </span>
              <span class="gcc-gold-brush" aria-hidden="true"></span>
            </h1>

            <p class="gcc-hero-sub">
             Learns at their own pace and thrives through inclusive, personalised education.
            </p>

            <!-- Three Circular Gold Icon Highlights (Exact Reference Layout) -->
            <div class="gcc-hero-circles">
              <div class="gcc-hero-circle-item">
                <div class="gcc-circle-badge" aria-hidden="true">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </div>
                <h3>Inclusive<br>Education</h3>
              </div>

              <div class="gcc-hero-circle-item">
                <div class="gcc-circle-badge" aria-hidden="true">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18h6"></path><path d="M10 22h4"></path><path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14"></path><line x1="12" y1="2" x2="12" y2="3"></line><line x1="4.22" y1="4.22" x2="5" y2="5"></line><line x1="19.78" y1="4.22" x2="19" y2="5"></line></svg>
                </div>
                <h3>Personalised<br>Learning</h3>
              </div>

              <div class="gcc-hero-circle-item">
                <div class="gcc-circle-badge" aria-hidden="true">
                  <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22v-9"></path><path d="M12 13C12 8 7 5 3 5c0 4 3 8 9 8z"></path><path d="M12 13c0-5 5-8 9-8 0 4-3 8-9 8z"></path></svg>
                </div>
                <h3>Focus on<br>Strengths</h3>
              </div>
            </div>
          </div>

          <!-- Center Open Visual Window (keeps 3 kids + laptop + Dubai skyline unobstructed on desktop; shows clean image on mobile) -->
          <div class="gcc-hero-center">
            <img
              src="/assets/images/gcc-landing/gcc-inclusive-learning.webp"
              alt="Three diverse GCC children collaborating happily around a laptop in an inclusive online classroom"
              class="gcc-hero-mobile-img"
              width="1440"
              height="810"
              fetchpriority="high"
              loading="eager">
          </div>

          <!-- Right Zone: Floating White Enquire Now Form Card (Exact Reference Design) -->
          <div class="gcc-form-card" id="gcc-enquiry-form">
            <h2 class="gcc-form-title">Enquire Now</h2>
            <p class="gcc-form-subtitle">Start Your Child’s Learning Journey with Zuvio Global School</p>

            <form id="gccEnquiryForm" method="POST" action="/submit-callback.php" novalidate>
              <input type="hidden" name="csrf_token" value="<?php echo h($csrf_token); ?>">
              <input type="hidden" name="source" value="GCC Landing Page">
              <input type="hidden" name="preferred_time" value="GCC Admission Guidance">
              <input type="hidden" name="phone" id="gcc_combined_phone" value="">
              <input type="hidden" name="message" id="gcc_compiled_message" value="">

              <!-- Attribution Hidden Fields (populated & preserved by /js/attribution.js) -->
              <input type="hidden" name="marketing_source" value="">
              <input type="hidden" name="first_touch" value="">
              <input type="hidden" name="last_touch" value="">
              <input type="hidden" name="utm_source" value="">
              <input type="hidden" name="utm_medium" value="">
              <input type="hidden" name="utm_campaign" value="">
              <input type="hidden" name="utm_content" value="">
              <input type="hidden" name="utm_term" value="">
              <input type="hidden" name="gclid" value="">
              <input type="hidden" name="fbclid" value="">
              <input type="hidden" name="landing_page" value="">
              <input type="hidden" name="referrer" value="">

              <!-- 1. Parent's Name -->
              <div class="gcc-form-group">
                <label for="gcc_parent_name" class="gcc-sr-only">Parent's Name</label>
                <div class="gcc-input-wrap">
                  <span class="gcc-input-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                  </span>
                  <input type="text" id="gcc_parent_name" name="parent_name" class="gcc-input" placeholder="Parent's Name" required autocomplete="name">
                </div>
              </div>

              <!-- 2. Email Address -->
              <div class="gcc-form-group">
                <label for="gcc_email" class="gcc-sr-only">Email Address</label>
                <div class="gcc-input-wrap">
                  <span class="gcc-input-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                  </span>
                  <input type="email" id="gcc_email" name="email" class="gcc-input" placeholder="Email Address" required autocomplete="email">
                </div>
              </div>

              <!-- 3 & 4. Country Code (+971 default) + Mobile Number -->
              <div class="gcc-form-group">
                <div class="gcc-phone-row">
                  <div>
                    <label for="gcc_country_code" class="gcc-sr-only">Country Code</label>
                    <select id="gcc_country_code" name="country_code" class="gcc-select gcc-code-select" aria-label="Country Code">
                      <?php foreach ($country_codes as $code => $label): ?>
                        <option value="<?php echo h($code); ?>" <?php echo $code === '+971' ? 'selected' : ''; ?>><?php echo h($label); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div>
                    <label for="gcc_mobile" class="gcc-sr-only">Mobile Number</label>
                    <input type="tel" id="gcc_mobile" name="mobile_number" class="gcc-input gcc-phone-input" placeholder="Mobile Number" required inputmode="tel" autocomplete="tel-national">
                  </div>
                </div>
              </div>

              <!-- 5. Child's Grade -->
              <div class="gcc-form-group">
                <label for="gcc_grade" class="gcc-sr-only">Child's Grade</label>
                <div class="gcc-input-wrap">
                  <span class="gcc-input-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                  </span>
                  <select id="gcc_grade" name="grade" class="gcc-select" required>
                    <option value="">Child's Grade</option>
                    <?php foreach ($grade_options as $opt): ?>
                      <option value="<?php echo h($opt); ?>"><?php echo h($opt); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <!-- 6. Country of Residence (GCC) -->
              <div class="gcc-form-group">
                <label for="gcc_country" class="gcc-sr-only">Country of Residence (GCC)</label>
                <div class="gcc-input-wrap">
                  <span class="gcc-input-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                  </span>
                  <select id="gcc_country" name="country_of_residence" class="gcc-select" required>
                    <option value="">Country of Residence (GCC)</option>
                    <?php foreach ($gcc_countries as $c): ?>
                      <option value="<?php echo h($c); ?>"><?php echo h($c); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <button type="submit" id="gccSubmitBtn" class="gcc-btn-pill gcc-btn-gold gcc-submit-btn">
                <span id="gccSubmitText">Book a FREE Demo Class</span>
                <span aria-hidden="true">&rarr;</span>
              </button>

              <div id="gccFormStatus" class="gcc-form-status" role="status" aria-live="polite"></div>
            </form>
          </div>

        </div>
      </div>

      <!-- Bottom Curved Dark-Teal Trust Wave Bar (Exact Reference Design) -->
      <div class="gcc-hero-wave-wrap">
        <svg class="gcc-wave-svg" viewBox="0 0 1440 54" preserveAspectRatio="none" aria-hidden="true">
          <path d="M0,18 C320,-12 720,46 1120,14 C1280,2 1380,10 1440,22 L1440,54 L0,54 Z" fill="#D9A135"/>
          <path d="M0,26 C320,-4 720,52 1120,22 C1280,10 1380,18 1440,30 L1440,54 L0,54 Z" fill="#064E56"/>
        </svg>
        <div class="gcc-trust-bar">
          <div class="gcc-container gcc-hero-container">
            <div class="gcc-trust-inner">
              <div class="gcc-trust-pills">
                <div class="gcc-trust-pill">
                  <span class="gcc-trust-dot" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                  </span>
                  <span>100% Online<br>Schooling</span>
                </div>
                <div class="gcc-trust-pill">
                  <span class="gcc-trust-dot" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                  </span>
                  <span>CBSE-Mapped Curriculum<br><small>(NEP 2020 &amp; NCF)</small></span>
                </div>
                <div class="gcc-trust-pill">
                  <span class="gcc-trust-dot" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
                  </span>
                  <span>Globally Connected<br>Classrooms</span>
                </div>
                <div class="gcc-trust-pill">
                  <span class="gcc-trust-dot" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
                  </span>
                  <span>Supportive &amp; Inclusive<br>Environment</span>
                </div>
              </div>

              <div class="gcc-trust-cta-box">
                <p>Ready to Give Your Child a<br>Global Learning Advantage?</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         SECTION 2: WHY CHOOSE ZUVIO GLOBAL SCHOOL? (EXACT REFERENCE DESIGN)
         Mirrored AI background (Student Left + Dubai Skyline Right) + Centered Serif Heading + 6 Glass Cards + Flanked CTA
         ====================================================================== -->
    <section class="gcc-why-v2" id="why-choose-zuvio">
      <div class="gcc-why-v2-bg" aria-hidden="true"></div>
      <div class="gcc-why-v2-veil" aria-hidden="true"></div>

      <div class="gcc-container gcc-hero-container gcc-banner-content">
        <div class="gcc-why-v2-top">
          <h2 class="gcc-why-v2-h2">
            <span class="gcc-why-navy">Why Choose</span>
            <span class="gcc-why-teal">Zuvio Global School?</span>
          </h2>
          <span class="gcc-why-gold-brush" aria-hidden="true"></span>
          <p class="gcc-why-v2-sub">
            A trusted 100% online school that brings quality Indian education to students across the GCC, with flexibility, personal attention, and future-ready learning.
          </p>
        </div>

        <img
          src="/assets/images/gcc-landing/gcc-why-zuvio.webp"
          alt="Smiling GCC student writing notes beside a laptop overlooking the Dubai skyline"
          class="gcc-section-mobile-img"
          width="1440"
          height="810"
          loading="eager"
          decoding="async">

        <!-- Six Floating White Cards with Alternating Circular Teal & Gold Icons -->
        <div class="gcc-why-cards-6">
          <article class="gcc-why-v2-card">
            <div class="gcc-why-circle gcc-why-circle-teal" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
            </div>
            <h3>100%<br>Online School</h3>
            <p>Learn from anywhere in the GCC</p>
          </article>

          <article class="gcc-why-v2-card">
            <div class="gcc-why-circle gcc-why-circle-gold" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
            </div>
            <h3>CBSE-Mapped<br>Curriculum</h3>
            <p>Aligned with NEP 2020 &amp; NCF</p>
          </article>

          <article class="gcc-why-v2-card">
            <div class="gcc-why-circle gcc-why-circle-teal" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
            </div>
            <h3>Personalised<br>Learning</h3>
            <p>Individual attention for every child</p>
          </article>

          <article class="gcc-why-v2-card">
            <div class="gcc-why-circle gcc-why-circle-gold" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <h3>Inclusive<br>Education</h3>
            <p>Supportive learning for diverse needs</p>
          </article>

          <article class="gcc-why-v2-card">
            <div class="gcc-why-circle gcc-why-circle-teal" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>
            </div>
            <h3>Future-Ready<br>Skills</h3>
            <p>AI, Coding, Robotics &amp; more</p>
          </article>

          <article class="gcc-why-v2-card">
            <div class="gcc-why-circle gcc-why-circle-gold" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
            </div>
            <h3>Globally<br>Connected</h3>
            <p>A strong Indian foundation with a global outlook</p>
          </article>
        </div>

        <!-- Centered CTA with Flanking Gold Lines -->
        <div class="gcc-acad-cta-row" style="margin-bottom: 0;">
          <span class="gcc-cta-flank" aria-hidden="true"></span>
          <a href="/admissions" class="gcc-btn-pill gcc-btn-teal gcc-acad-cta-btn">
            <span>Explore Admissions</span>
            <span aria-hidden="true">&rarr;</span>
          </a>
          <span class="gcc-cta-flank" aria-hidden="true"></span>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         SECTION 3: A SCHOOL THAT FITS YOUR GLOBAL LIFESTYLE (EXACT REFERENCE DESIGN)
         Full-bleed AI photo (Kids Left + Clean Sky Right) + Right Headline/Gold Pill/Plane + 4 Cards + Bottom Wave
         ====================================================================== -->
    <section class="gcc-lifestyle-v2" id="gcc-global-learning">
      <div class="gcc-lifestyle-v2-bg" aria-hidden="true"></div>
      <div class="gcc-lifestyle-v2-veil" aria-hidden="true"></div>

      <div class="gcc-container gcc-hero-container gcc-banner-content">
        <div class="gcc-lifestyle-grid">
          <!-- Left spacer on desktop (keeps 2 children, lantern, laptop & Burj Khalifa unobstructed) + mobile photo -->
          <div class="gcc-lifestyle-left">
            <img
              src="/assets/images/gcc-landing/gcc-global-lifestyle.webp"
              alt="Two happy GCC students learning online together at a laptop overlooking the Dubai skyline"
              class="gcc-section-mobile-img"
              width="1440"
              height="810"
              loading="eager"
              decoding="async">
          </div>

          <!-- Right Content Zone: Exact Reference Headline, Gold Pill, Plane Trail, Copy & 4 Cards -->
          <div class="gcc-lifestyle-right">
            <h2 class="gcc-lifestyle-h2">
              <span class="gcc-lifestyle-line1">A School That Fits</span>
              <span class="gcc-lifestyle-pill-row">
                <span class="gcc-lifestyle-gold-pill">Your Global Lifestyle</span>
                <svg class="gcc-lifestyle-plane" width="110" height="58" viewBox="0 0 110 58" fill="none" aria-hidden="true">
                  <path d="M4,46 C26,46 36,24 22,22 C10,20 18,40 42,36 C60,33 74,22 86,14" stroke="#084C61" stroke-width="1.8" stroke-dasharray="4 4" stroke-linecap="round"/>
                  <path d="M104,6 L85,12 L92,16 L90,23 L96,19 L101,23 L104,6 Z" fill="#0A6C74"/>
                </svg>
              </span>
            </h2>

            <p class="gcc-lifestyle-sub">
              A flexible, high-quality Indian education for families across the GCC and around the world.
            </p>

            <!-- Four Rounded Cards (Exact Reference Icons & Copy) -->
            <div class="gcc-lifestyle-cards-4">
              <article class="gcc-life-card">
                <div class="gcc-life-icon" aria-hidden="true">
                  <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path><path d="M2 12h20"></path><circle cx="12" cy="9" r="2" fill="currentColor"></circle></svg>
                </div>
                <h3>Indian Curriculum Anywhere</h3>
              </article>

              <article class="gcc-life-card">
                <div class="gcc-life-icon" aria-hidden="true">
                  <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line><circle cx="9" cy="14" r="1" fill="currentColor"></circle><circle cx="15" cy="14" r="1" fill="currentColor"></circle><circle cx="12" cy="18" r="1" fill="currentColor"></circle></svg>
                </div>
                <h3>Flexible &amp; Family-Friendly Learning</h3>
              </article>

              <article class="gcc-life-card">
                <div class="gcc-life-icon" aria-hidden="true">
                  <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </div>
                <h3>Support for NRI &amp; Expat Families</h3>
              </article>

              <article class="gcc-life-card">
                <div class="gcc-life-icon" aria-hidden="true">
                  <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><polyline points="12 7 12 12 15.5 14"></polyline><path d="M20.5 7.5A9 9 0 0 1 21 12"></path></svg>
                </div>
                <h3>Learn from Anywhere in the GCC</h3>
              </article>
            </div>
          </div>
        </div>
      </div>

      <!-- Bottom Gold & Deep-Teal Decorative Wave -->
      <svg class="gcc-acad-wave" viewBox="0 0 1440 68" preserveAspectRatio="none" aria-hidden="true">
        <path d="M620,68 C900,56 1140,12 1440,14 L1440,68 Z" fill="#E1B24C"/>
        <path d="M680,68 C960,46 1180,26 1440,34 L1440,68 Z" fill="#065A64"/>
      </svg>
    </section>

    <!-- ======================================================================
         SECTION 4: ACADEMIC CONTINUITY (EXACT REFERENCE DESIGN)
         Full-bleed AI photo on right + Left curved ivory sweep + 4 Horizontal Icon-Left Cards + Flanking Gold Lines CTA + Bottom Wave
         ====================================================================== -->
    <section class="gcc-academic-v2" id="academic-continuity">
      <div class="gcc-academic-v2-bg" aria-hidden="true"></div>
      <div class="gcc-academic-v2-veil" aria-hidden="true"></div>

      <div class="gcc-container gcc-hero-container gcc-banner-content">
        <div class="gcc-academic-v2-top">
          <div class="gcc-academic-v2-copy">
            <span class="gcc-badge-gold">Academic Continuity</span>
            <h2 class="gcc-academic-v2-h2">
              A Strong Foundation<br>for a Global Future
            </h2>
            <span class="gcc-academic-gold-line" aria-hidden="true"></span>
            <p class="gcc-academic-v2-sub">
              Ensure your child’s learning stays on track, no matter where life takes you, with a curriculum that opens doors to higher education worldwide.
            </p>
          </div>

          <img
            src="/assets/images/gcc-landing/gcc-academic-continuity.webp"
            alt="Student studying online at a desk with laptop, notebook, and globe overlooking the Dubai skyline"
            class="gcc-section-mobile-img"
            width="1440"
            height="810"
            loading="eager"
            decoding="async">
        </div>

        <!-- Four Horizontal Icon-Left Cards (Exact Reference Card Style) -->
        <div class="gcc-academic-cards-4">
          <article class="gcc-acad-card gcc-acad-card-teal">
            <div class="gcc-acad-icon gcc-acad-icon-teal" aria-hidden="true">
              <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
            </div>
            <div class="gcc-acad-body">
              <h3>Seamless<br>Academic Progression</h3>
              <p>Continue your child’s education without gaps or disruption.</p>
            </div>
          </article>

          <article class="gcc-acad-card gcc-acad-card-gold">
            <div class="gcc-acad-icon gcc-acad-icon-gold" aria-hidden="true">
              <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path></svg>
            </div>
            <div class="gcc-acad-body">
              <h3>CBSE-Mapped<br>Curriculum</h3>
              <p>Aligned with NEP 2020 &amp; NCF for a strong academic base.</p>
            </div>
          </article>

          <article class="gcc-acad-card gcc-acad-card-teal">
            <div class="gcc-acad-icon gcc-acad-icon-teal" aria-hidden="true">
              <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
            </div>
            <div class="gcc-acad-body">
              <h3>Study-Abroad<br>Pathways</h3>
              <p>Build the skills, confidence and academic readiness for global higher education opportunities.</p>
            </div>
          </article>

          <article class="gcc-acad-card gcc-acad-card-gold">
            <div class="gcc-acad-icon gcc-acad-icon-gold" aria-hidden="true">
              <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline><line x1="4" y1="22" x2="4" y2="18"></line><line x1="10" y1="22" x2="10" y2="14"></line><line x1="16" y1="22" x2="16" y2="16"></line><line x1="22" y1="22" x2="22" y2="11"></line></svg>
            </div>
            <div class="gcc-acad-body">
              <h3>Future-Ready<br>Learning</h3>
              <p>Develop critical, digital and life skills for success in top universities worldwide.</p>
            </div>
          </article>
        </div>

        <!-- Centered CTA with Flanking Gold Lines -->
        <div class="gcc-acad-cta-row">
          <span class="gcc-cta-flank" aria-hidden="true"></span>
          <a href="/our-curriculum" class="gcc-btn-pill gcc-btn-teal gcc-acad-cta-btn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
            <span>Explore Academic Pathways</span>
            <span aria-hidden="true">&rarr;</span>
          </a>
          <span class="gcc-cta-flank" aria-hidden="true"></span>
        </div>
      </div>

      <!-- Bottom Curved Gold & Deep-Teal Wave -->
      <svg class="gcc-acad-wave" viewBox="0 0 1440 72" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0,26 C260,72 620,62 960,52 C1180,44 1330,18 1440,6 L1440,72 L0,72 Z" fill="#D5A13B"/>
        <path d="M0,44 C200,66 420,70 680,72 L0,72 Z" fill="#064E56"/>
        <path d="M980,72 C1160,52 1310,20 1440,8 L1440,72 Z" fill="#064E56"/>
      </svg>
    </section>

  </main>

  <!-- ========================================================================
       FOOTER
       ======================================================================== -->
  <footer class="gcc-footer">
    <div class="gcc-container gcc-hero-container">
      <div class="gcc-footer-top">
        <div class="gcc-footer-brand">
          <img src="/assets/images/logo.png" alt="Zuvio Global School" width="160" height="44" loading="lazy">
          <p style="margin: 0;">B-09, Lower Ground Floor, ITL Twin Tower, Netaji Subhash Place, Pitampura, Delhi - 110034</p>
        </div>
        <div class="gcc-footer-contact">
          <a href="tel:+91<?php echo h(preg_replace('/[^0-9]/', '', $phone_display)); ?>">Call: +91 <?php echo h($phone_display); ?></a>
          <a href="https://wa.me/91<?php echo h(preg_replace('/[^0-9]/', '', $whatsapp_num)); ?>" target="_blank" rel="noopener">WhatsApp Admissions</a>
          <a href="mailto:<?php echo h($email_display); ?>"><?php echo h($email_display); ?></a>
        </div>
      </div>

      <div class="gcc-footer-bottom">
        <div>&copy; <?php echo date('Y'); ?> Zuvio Learning Private Limited. All rights reserved.</div>
        <div class="gcc-footer-links">
          <a href="/">Main Website</a>
          <a href="/admissions">Admissions</a>
          <a href="/privacy-policy">Privacy Policy</a>
          <a href="/refund-policy">Refund Policy</a>
          <a href="/faq">FAQs</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Existing Marketing Attribution Engine (reused without duplication) -->
  <script src="/js/attribution.js"></script>

  <script>
    (function () {
      'use strict';

      var menuBtn = document.getElementById('gcc-menu-toggle');
      var drawer = document.getElementById('gcc-mobile-drawer');
      if (menuBtn && drawer) {
        menuBtn.addEventListener('click', function () {
          var isOpen = drawer.classList.toggle('is-open');
          menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        drawer.querySelectorAll('a').forEach(function (link) {
          link.addEventListener('click', function () {
            drawer.classList.remove('is-open');
            menuBtn.setAttribute('aria-expanded', 'false');
          });
        });
      }

      var form = document.getElementById('gccEnquiryForm');
      var submitBtn = document.getElementById('gccSubmitBtn');
      var submitText = document.getElementById('gccSubmitText');
      var statusBox = document.getElementById('gccFormStatus');
      var isSubmitting = false;

      function showStatus(type, msg) {
        statusBox.className = 'gcc-form-status ' + (type === 'success' ? 'is-success' : 'is-error');
        statusBox.textContent = msg;
      }

      if (form) {
        if (window.ZuvioAttribution && typeof window.ZuvioAttribution.attachToForm === 'function') {
          window.ZuvioAttribution.attachToForm(form);
        }

        form.addEventListener('submit', function (e) {
          e.preventDefault();
          if (isSubmitting) return;

          var parentName = (document.getElementById('gcc_parent_name').value || '').trim();
          var email = (document.getElementById('gcc_email').value || '').trim();
          var countryCode = (document.getElementById('gcc_country_code').value || '+971').trim();
          var mobileRaw = (document.getElementById('gcc_mobile').value || '').trim();
          var mobileDigits = mobileRaw.replace(/[^0-9]/g, '');
          var grade = (document.getElementById('gcc_grade').value || '').trim();
          var country = (document.getElementById('gcc_country').value || '').trim();

          if (!parentName) {
            showStatus('error', "Please enter the parent's name.");
            document.getElementById('gcc_parent_name').focus();
            return;
          }
          if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showStatus('error', 'Please enter a valid email address.');
            document.getElementById('gcc_email').focus();
            return;
          }
          if (mobileDigits.length < 7 || mobileDigits.length > 15) {
            showStatus('error', 'Please enter a valid mobile number (7 to 15 digits).');
            document.getElementById('gcc_mobile').focus();
            return;
          }
          if (!grade) {
            showStatus('error', "Please select your child's grade.");
            document.getElementById('gcc_grade').focus();
            return;
          }
          if (!country) {
            showStatus('error', 'Please select your country of residence.');
            document.getElementById('gcc_country').focus();
            return;
          }

          var combinedPhone = countryCode + ' ' + mobileRaw;
          document.getElementById('gcc_combined_phone').value = combinedPhone;
          document.getElementById('gcc_compiled_message').value =
            'Country of Residence: ' + country +
            ' | Country Code: ' + countryCode +
            ' | Grade: ' + grade +
            ' | Source: GCC Landing Page';

          if (window.ZuvioAttribution && typeof window.ZuvioAttribution.attachToForm === 'function') {
            window.ZuvioAttribution.attachToForm(form);
          }

          var formData = new FormData(form);
          formData.set('phone', combinedPhone);
          formData.set('source', 'GCC Landing Page');
          if (window.ZuvioAttribution && typeof window.ZuvioAttribution.appendFormData === 'function') {
            window.ZuvioAttribution.appendFormData(formData);
          }

          isSubmitting = true;
          submitBtn.disabled = true;
          submitText.textContent = 'Submitting...';
          statusBox.className = 'gcc-form-status';

          fetch('/submit-callback.php', {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'Accept': 'application/json'
            }
          })
            .then(function (res) {
              return res.json().then(function (data) {
                return { ok: res.ok, data: data };
              });
            })
            .then(function (result) {
              if (result.ok && result.data && result.data.status === 'success') {
                showStatus('success', result.data.message || 'Thank you! Our GCC admissions team will contact you shortly.');
                form.reset();
                document.getElementById('gcc_country_code').value = '+971';

                if (window.dataLayer && typeof window.dataLayer.push === 'function') {
                  window.dataLayer.push({
                    event: 'gcc_enquiry_submitted',
                    enquiry_source: 'GCC Landing Page',
                    country_of_residence: country,
                    grade: grade
                  });
                }
                if (typeof window.fbq === 'function') {
                  window.fbq('track', 'Lead', {
                    content_name: 'GCC Landing Page',
                    content_category: country
                  });
                }
              } else {
                showStatus('error', (result.data && result.data.message) ? result.data.message : 'Unable to submit your enquiry right now. Please try again.');
              }
            })
            .catch(function () {
              showStatus('error', 'Network error while submitting your enquiry. Please try again or contact us on WhatsApp.');
            })
            .finally(function () {
              isSubmitting = false;
              submitBtn.disabled = false;
              submitText.textContent = 'Book a FREE Demo Class';
            });
        });
      }
    })();
  </script>
</body>
</html>
