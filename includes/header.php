<?php
// Zuvio Global School - Main Header Template (Phase 5 Redesign)
require_once dirname(__FILE__) . '/db.php';
require_once dirname(__FILE__) . '/helper.php';

safe_session_start();

// 0. Maintenance Mode Check
$is_maintenance_mode = ((string)get_setting('maintenance_mode', '0') === '1');
if ($is_maintenance_mode) {
    require_once dirname(__FILE__) . '/auth.php';
    if (!is_logged_in()) {
        include_once dirname(__FILE__) . '/maintenance_page.php';
        exit;
    }
}

// Resolve SEO variables
$current_slug = isset($page_slug) ? $page_slug : 'home';
if (!isset($seo)) {
    $seo = get_page_seo($current_slug);
}

// Fetch Active Announcement if available
$top_announcement = 'Admissions Open 2026–2027';
$announcement_btn_text = 'Enrol Now';
$announcement_btn_url = '/admissions/enrol-now';

if ($db) {
    try {
        $a_stmt = $db->query("SELECT * FROM `announcements` WHERE `is_active` = 1 ORDER BY `sort_order` ASC LIMIT 1");
        $ann_row = $a_stmt->fetch();
        if ($ann_row && !empty($ann_row['text'])) {
            $top_announcement = $ann_row['text'];
            if (!empty($ann_row['button_text'])) $announcement_btn_text = $ann_row['button_text'];
            if (!empty($ann_row['button_url'])) $announcement_btn_url = $ann_row['button_url'];
        }
    } catch (Exception $e) {
        // Fallback
    }
}

// Resolve Hierarchical Navigation Items
$raw_menu = [];
if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM `navigation_items` WHERE `is_active` = 1 ORDER BY `sort_order` ASC");
        $raw_menu = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("[Header Nav Error] " . $e->getMessage());
    }
}

$nav_tree = [];
if (!empty($raw_menu)) {
    $by_id = [];
    foreach ($raw_menu as $item) {
        $item['children'] = [];
        $by_id[$item['id']] = $item;
    }
    foreach ($by_id as $id => &$item) {
        if (!empty($item['parent_id']) && isset($by_id[$item['parent_id']])) {
            $by_id[$item['parent_id']]['children'][] = &$item;
        } elseif (empty($item['parent_id'])) {
            $nav_tree[] = &$item;
        }
    }
}

// Fallback hierarchical menu if DB table is empty or missing sub-items
if (empty($nav_tree) || count($nav_tree) < 5 || empty($nav_tree[1]['children'])) {
    $nav_tree = [
        ['label' => 'Home', 'url' => '/', 'children' => []],
        [
            'label' => 'About Us', 'url' => '/about',
            'children' => [
                ['label' => 'About Zuvio', 'url' => '/about-zuvio'],
                ['label' => 'Our Team', 'url' => '/our-team'],
                ['label' => 'Founder’s Message', 'url' => '/founders-message'],
                ['label' => 'Affiliations & Accreditations', 'url' => '/affiliations-accreditations']
            ]
        ],
        [
            'label' => 'Academics', 'url' => '/academics',
            'children' => [
                ['label' => 'Technology', 'url' => '/technology'],
                ['label' => 'Curriculum', 'url' => '/curriculum'],
                ['label' => 'Special Education', 'url' => '/special-education'],
                ['label' => 'Electives', 'url' => '/electives'],
                ['label' => 'NEP 2020', 'url' => '/nep-2020'],
                ['label' => 'Resources', 'url' => '/resources']
            ]
        ],
        [
            'label' => 'Admissions', 'url' => '/admissions',
            'children' => [
                ['label' => 'Enrol Now', 'url' => '/admissions/enrol-now'],
                ['label' => 'Eligibility', 'url' => '/admissions/eligibility'],
                ['label' => 'Calendar', 'url' => '/admissions/calendar'],
                ['label' => 'Fees', 'url' => '/admissions/fees'],
                ['label' => 'FAQ', 'url' => '/faq']
            ]
        ],
        [
            'label' => 'Beyond', 'url' => '/beyond',
            'children' => [
                ['label' => 'Overview & Programmes', 'url' => '/beyond'],
                ['label' => 'Co-curricular / Clubs', 'url' => '/beyond/co-curricular'],
                ['label' => 'Student Achievers', 'url' => '/beyond/student-achievers'],
                ['label' => 'Gallery', 'url' => '/beyond/gallery'],
                ['label' => 'Inside the Virtual Classroom', 'url' => '/beyond/virtual-classroom']
            ]
        ],
        ['label' => 'Contact Us', 'url' => '/contact', 'children' => []]
    ];
}

// Load Header & Sliding Strip CMS Configurations
$cms_header_cfg = get_json_setting('cms_header_settings', []);
$cms_strip_cfg = get_json_setting('cms_sliding_strip', []);

$logo_path = !empty($cms_header_cfg['logo_url']) ? $cms_header_cfg['logo_url'] : get_setting('logo_url', '/assets/images/logo.png');
$is_header_visible = !isset($cms_header_cfg['is_header_visible']) || !empty($cms_header_cfg['is_header_visible']);
$is_topbar_visible = !isset($cms_header_cfg['is_topbar_visible']) || !empty($cms_header_cfg['is_topbar_visible']);

$phone_number = !empty($cms_header_cfg['phone_number']) ? $cms_header_cfg['phone_number'] : get_setting('phone', '7827262956');
$phone_tel = '+91' . preg_replace('/[^0-9]/', '', $phone_number);
$email_address = !empty($cms_header_cfg['email_address']) ? $cms_header_cfg['email_address'] : get_setting('general_email', 'info@zuvioglobalschool.com');
$affiliation_info = !empty($cms_header_cfg['affiliation_text']) ? $cms_header_cfg['affiliation_text'] : 'Affiliation No: IA 4883 • IAO Accredited • ISSO Member';

$primary_cta_text = !empty($cms_header_cfg['primary_cta_text']) ? $cms_header_cfg['primary_cta_text'] : 'Enquire Now';
$primary_cta_url = !empty($cms_header_cfg['primary_cta_url']) ? $cms_header_cfg['primary_cta_url'] : '/contact';
$secondary_cta_text = !empty($cms_header_cfg['secondary_cta_text']) ? $cms_header_cfg['secondary_cta_text'] : 'Book a Demo';
$secondary_cta_action = !empty($cms_header_cfg['secondary_cta_action']) ? $cms_header_cfg['secondary_cta_action'] : 'javascript:openCallbackModal()';

$social_fb = !empty($cms_header_cfg['social_facebook']) ? $cms_header_cfg['social_facebook'] : get_setting('social_facebook', 'https://www.facebook.com/share/1XsYWDm3rt/');
$social_insta = !empty($cms_header_cfg['social_instagram']) ? $cms_header_cfg['social_instagram'] : get_setting('social_instagram', 'https://www.instagram.com/thezuvio/');
$social_linkedin = !empty($cms_header_cfg['social_linkedin']) ? $cms_header_cfg['social_linkedin'] : get_setting('social_linkedin', 'https://www.linkedin.com/company/zuvio-global-school/');
if (empty($social_linkedin) || strpos($social_linkedin, 'admin/dashboard') !== false || strpos($social_linkedin, '142914253') !== false) {
    $social_linkedin = 'https://www.linkedin.com/company/zuvio-global-school/';
}
$social_youtube = !empty($cms_header_cfg['social_youtube']) ? $cms_header_cfg['social_youtube'] : get_setting('social_youtube', 'https://www.youtube.com/@zuvioglobalschool');

// Sliding Strip items resolution
$sliding_strip_enabled = !isset($cms_strip_cfg['enabled']) || !empty($cms_strip_cfg['enabled']);
$sliding_strip_items = [];
if (!empty($cms_strip_cfg['items']) && is_array($cms_strip_cfg['items'])) {
    foreach ($cms_strip_cfg['items'] as $it) {
        if (!isset($it['is_active']) || !empty($it['is_active'])) {
            $sliding_strip_items[] = $it;
        }
    }
}
if (empty($sliding_strip_items)) {
    $sliding_strip_items = [
        ['badge' => 'KG to 12th', 'title' => '100% Online Schooling', 'link' => ''],
        ['badge' => '', 'title' => 'Inclusive Learning & SEN Support', 'link' => ''],
        ['badge' => '', 'title' => 'Live Small-Group Interactive Classes', 'link' => ''],
        ['badge' => '', 'title' => 'Oxford Quality Curriculum Partner', 'link' => '']
    ];
} else {
    $sliding_strip_items = array_values(array_filter($sliding_strip_items, function ($strip_item) {
        return stripos((string)($strip_item['title'] ?? ''), 'CBSE Mapped Curriculum') === false;
    }));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php
  // SEO-001 & Phase 10: Normalize canonical URL (HTTPS non-WWW) and absolute og:image URL
  $canonical_raw = trim((string)($seo['canonical_url'] ?? ''));
  if ($canonical_raw === '') {
      $req_path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
      $canonical_raw = 'https://zuvioglobalschool.com' . ($req_path === '/' ? '/' : rtrim($req_path, '/'));
  }
  $canonical_clean = preg_replace('#^https?://(www\.)?zuvioglobalschool\.com#i', 'https://zuvioglobalschool.com', $canonical_raw);

  $og_img_raw = trim((string)($seo['og_image'] ?? '/assets/images/logo.png'));
  if ($og_img_raw === '') {
      $og_img_raw = '/assets/images/logo.png';
  }
  $og_img_abs = (stripos($og_img_raw, 'http://') === 0 || stripos($og_img_raw, 'https://') === 0)
      ? preg_replace('#^https?://(www\.)?zuvioglobalschool\.com#i', 'https://zuvioglobalschool.com', $og_img_raw)
      : 'https://zuvioglobalschool.com/' . ltrim($og_img_raw, '/');
  ?>
  <title><?php echo h($seo['seo_title']); ?></title>
  <meta name="description" content="<?php echo h($seo['meta_description']); ?>">
  <link rel="canonical" href="<?php echo h($canonical_clean); ?>">
  
  <!-- Open Graph -->
  <meta property="og:title" content="<?php echo h($seo['og_title']); ?>">
  <meta property="og:description" content="<?php echo h($seo['og_description']); ?>">
  <meta property="og:image" content="<?php echo h($og_img_abs); ?>">
  <meta property="og:url" content="<?php echo h($canonical_clean); ?>">
  <meta property="og:type" content="website">
  <meta name="robots" content="<?php echo h($seo['index_status'] ?? 'index, follow'); ?>">

  <?php if ($current_slug === 'home'): ?>
  <!-- Verified Organization & WebSite Structured Data (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": ["School", "EducationalOrganization"],
        "@id": "https://zuvioglobalschool.com/#organization",
        "name": "Zuvio Global School",
        "url": "https://zuvioglobalschool.com/",
        "logo": "https://zuvioglobalschool.com/assets/images/logo.png",
        "telephone": "+91-7827262956",
        "email": "info@zuvioglobalschool.com",
        "address": {
          "@type": "PostalAddress",
          "streetAddress": "B-09, Lower Ground Floor, ITL Twin Tower, Netaji Subhash Place, Pitampura",
          "addressLocality": "New Delhi",
          "addressRegion": "Delhi",
          "postalCode": "110034",
          "addressCountry": "IN"
        },
        "openingHoursSpecification": {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
          "opens": "10:00",
          "closes": "19:00"
        },
        "memberOf": [
          {
            "@type": "Organization",
            "name": "International Accreditation Organization (IAO)",
            "identifier": "IA 4883"
          },
          {
            "@type": "Organization",
            "name": "International Schools Sports Organisation (ISSO)"
          }
        ],
        "sameAs": [
          "https://www.facebook.com/share/1XsYWDm3rt/",
          "https://www.instagram.com/thezuvio/",
          "https://www.linkedin.com/company/zuvio-global-school/",
          "https://www.youtube.com/@zuvioglobalschool"
        ]
      },
      {
        "@type": "WebSite",
        "@id": "https://zuvioglobalschool.com/#website",
        "url": "https://zuvioglobalschool.com/",
        "name": "Zuvio Global School",
        "publisher": {
          "@id": "https://zuvioglobalschool.com/#organization"
        }
      }
    ]
  }
  </script>
  <?php endif; ?>

  <!-- Dynamic Favicon -->
  <?php $site_favicon = get_setting('favicon_url', '/assets/images/logo.png'); ?>
  <link rel="icon" type="image/png" href="<?php echo h($site_favicon); ?>">
  <link rel="apple-touch-icon" href="<?php echo h($site_favicon); ?>">

  <!-- Google Tag Manager (Central Tag Entry Point) -->
  <?php include dirname(__FILE__) . '/gtm-head.php'; ?>

  <!-- Google Analytics 4 (GA4) -->
  <?php 
  $ga_id = trim(get_setting('google_analytics_id', ''));
  $ga_enabled = ((string)get_setting('google_analytics_enabled', '0') === '1');
  if ($ga_enabled && !empty($ga_id) && strtoupper($ga_id) !== 'GTM-K9SLLCS8'): 
  ?>
  <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo h($ga_id); ?>"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    if (typeof gtag !== 'function') {
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    }
    gtag('config', '<?php echo h($ga_id); ?>');
  </script>
  <?php endif; ?>

  <!-- Meta / Facebook Pixel -->
  <?php include dirname(__FILE__) . '/meta-pixel-head.php'; ?>
  <?php
  // Optional secondary Meta Pixel from Admin Settings (skip if same as primary ID to avoid duplicate init)
  $fb_pixel_id = trim(get_setting('facebook_pixel_id', ''));
  $fb_enabled = ((string)get_setting('facebook_pixel_enabled', '0') === '1');
  if ($fb_enabled && !empty($fb_pixel_id) && $fb_pixel_id !== '1671385628104457'):
  ?>
  <script>
    if (typeof fbq === 'function') {
      fbq('init', '<?php echo h($fb_pixel_id); ?>');
      fbq('trackSingle', '<?php echo h($fb_pixel_id); ?>', 'PageView');
    }
  </script>
  <?php endif; ?>

  <!-- Font Preconnect & Non-Blocking Google Fonts (replaces CSS @import waterfall) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap">

  <?php 
  $vars_version = '';
  $vars_filepath = dirname(__FILE__) . '/../css/variables.css';
  if (file_exists($vars_filepath)) {
      $vars_version = '?v=' . substr(md5_file($vars_filepath), 0, 8);
  }
  $css_version = '';
  $css_filepath = dirname(__FILE__) . '/../css/main.css';
  if (file_exists($css_filepath)) {
      $css_version = '?v=' . substr(md5_file($css_filepath), 0, 8);
  }
  ?>
  <link rel="stylesheet" href="/css/variables.css<?php echo $vars_version; ?>">
  <link rel="stylesheet" href="/css/main.css<?php echo $css_version; ?>">
  
  <style>
    /* Header Base Layout */
    .site-header {
      position: sticky;
      top: 0;
      z-index: 1000;
      background-color: var(--color-white);
      box-shadow: var(--shadow-sm);
      border-bottom: none;
      font-family: var(--font-secondary);
      transition: box-shadow 0.25s ease;
    }
    .site-header.is-scrolled {
      box-shadow: 0 4px 16px rgba(6, 43, 99, 0.10);
    }
    .header-container {
      max-width: var(--max-width);
      margin: 0 auto;
      padding: 0.8rem 1.5rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: padding 0.25s ease;
    }
    .site-header.is-scrolled .header-container {
      padding: 0.45rem 1.5rem;
    }
    .header-logo-img {
      height: 64px;
      width: auto;
      object-fit: contain;
      display: block;
      transition: height 0.25s ease;
    }
    .site-header.is-scrolled .header-logo-img {
      height: 48px;
    }
    .desktop-nav {
      display: flex;
      align-items: center;
      gap: 1.25rem;
    }
    .nav-link-item {
      font-size: 0.95rem;
      font-weight: 600;
      color: var(--color-navy);
      padding: 0.5rem 0.85rem;
      border-radius: var(--radius-sm);
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      transition: all var(--transition-fast);
      text-decoration: none;
    }
    .nav-link-item:hover,
    .nav-item-has-dropdown:hover > .nav-link-item,
    .nav-item-has-dropdown:focus-within > .nav-link-item,
    .nav-link-item.active {
      background-color: var(--color-navy);
      color: #FFFFFF !important;
    }
    .nav-item-has-dropdown:hover .nav-dropdown-arrow,
    .nav-item-has-dropdown:focus-within .nav-dropdown-arrow,
    .nav-link-item:hover .nav-dropdown-arrow {
      border-color: #FFFFFF !important;
      transform: rotate(-135deg) translateY(-2px);
    }
    .nav-cta-outline {
      transition: all var(--transition-fast);
    }
    .nav-cta-outline:hover {
      background-color: var(--color-navy) !important;
      color: #FFFFFF !important;
      border-color: var(--color-navy) !important;
    }
    .mobile-menu-trigger {
      display: none;
      background: none;
      border: none;
      color: var(--color-navy);
      cursor: pointer;
      padding: 0.5rem;
    }

    /* Mobile Navigation Drawer */
    .mobile-nav-drawer {
      position: fixed;
      top: 0;
      right: 0;
      width: min(320px, 85vw);
      height: 100vh;
      background-color: var(--color-white);
      box-shadow: -5px 0 25px rgba(6, 43, 99, 0.15);
      z-index: 1100;
      padding: 1.75rem 1.5rem;
      display: flex;
      flex-direction: column;
      gap: 1rem;
      overflow-y: auto;
      transform: translateX(100%);
      visibility: hidden;
      pointer-events: none;
      transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.3s ease;
    }
    .mobile-nav-drawer.open {
      transform: translateX(0);
      visibility: visible;
      pointer-events: auto;
    }
    .mobile-drawer-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100vh;
      background: rgba(3, 27, 66, 0.5);
      z-index: 1050;
      display: none;
    }
    .mobile-drawer-overlay.show {
      display: block;
    }
    .mobile-close-btn {
      align-self: flex-end;
      min-width: 44px;
      min-height: 44px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: none;
      border: none;
      font-size: 2rem;
      cursor: pointer;
      color: var(--color-navy);
      line-height: 1;
      padding: 0;
      border-radius: 6px;
    }

    @media (max-width: 1024px) {
      .header-logo-img {
        height: 52px;
      }
      .site-header.is-scrolled .header-logo-img {
        height: 42px;
      }
      .desktop-nav {
        display: none;
      }
      .mobile-menu-trigger {
        display: block;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      .site-header,
      .header-container,
      .header-logo-img {
        transition: none !important;
      }
    }
  </style>
</head>
<body>
<?php include dirname(__FILE__) . '/gtm-body.php'; ?>
<?php include dirname(__FILE__) . '/meta-pixel-body.php'; ?>

  <?php if (!empty($is_maintenance_mode)): ?>
  <div style="background: #FFF7ED; border-bottom: 2px solid #D97706; color: #9A3412; padding: 0.65rem 1.5rem; text-align: center; font-size: 0.86rem; font-weight: 600; position: sticky; top: 0; z-index: 10000; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
    <span>⚠️ <strong>Maintenance Mode is Active</strong> — Public visitors see the Coming Soon page. You are viewing live as an authenticated administrator.</span>
    <a href="/admin/settings.php#sec-maintenance" style="color: #062B63; text-decoration: underline; font-weight: 700; margin-left: 0.5rem;">Manage in Settings &rarr;</a>
  </div>
  <?php endif; ?>

  <!-- 0. Top Moving Announcement Ticker Strip (Single Set, Absolute Top) -->
  <?php if ($is_topbar_visible && $sliding_strip_enabled && !empty($sliding_strip_items)): ?>
  <div class="top-ticker-strip" id="topTickerStrip" role="region" aria-label="School highlights">
    <div class="announcement-center ticker-wrap">
      <div class="ticker-track">
        <?php foreach ($sliding_strip_items as $idx => $s_item): ?>
          <div class="ticker-item">
            <?php if (!empty($s_item['link'])): ?><a href="<?php echo h($s_item['link']); ?>" style="color: inherit; text-decoration: none; display: inline-flex; align-items: center; gap: 0.6rem;"><?php endif; ?>
            <?php if (!empty($s_item['badge'])): ?>
              <span class="ticker-grade-pill"><?php echo h($s_item['badge']); ?></span>
            <?php endif; ?>
            <?php echo h($s_item['title']); ?>
            <?php if (!empty($s_item['link'])): ?></a><?php endif; ?>
          </div>
          <?php if ($idx < count($sliding_strip_items) - 1): ?>
            <span class="ticker-dot" aria-hidden="true"></span>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- 1. Unified Top Information Bar (Affiliation + Contact + Socials) -->
  <?php if ($is_topbar_visible): ?>
  <div class="top-announcement-strip">
    <div class="announcement-container unified-top-bar">
      <div class="announcement-left">
        <span class="top-bar-affiliation" title="IAO Accredited & ISSO Member">
          <?php echo h($affiliation_info); ?>
        </span>
      </div>

      <div class="announcement-right">
        <a href="tel:<?php echo h($phone_tel); ?>" class="announcement-link" title="Call Us: +91 <?php echo h($phone_number); ?>" aria-label="Call +91 <?php echo h($phone_number); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
          +91 <?php echo h($phone_number); ?>
        </a>
        <span class="announcement-divider" style="color: rgba(255,255,255,0.4); font-size: 0.8rem;">•</span>
        <a href="mailto:<?php echo h($email_address); ?>" class="announcement-link" title="Email Us: <?php echo h($email_address); ?>" aria-label="Email Us: <?php echo h($email_address); ?>">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
          <span class="hide-mobile-compact"><?php echo h($email_address); ?></span>
        </a>
        <span class="announcement-divider" style="color: rgba(255,255,255,0.4); font-size: 0.8rem;">•</span>
        <div class="announcement-socials">
          <?php if (!empty($social_fb)): ?>
          <a href="<?php echo h($social_fb); ?>" target="_blank" rel="noopener" class="announcement-social-icon" aria-label="Facebook" title="Facebook">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
          </a>
          <?php endif; ?>
          <?php if (!empty($social_insta)): ?>
          <a href="<?php echo h($social_insta); ?>" target="_blank" rel="noopener" class="announcement-social-icon" aria-label="Instagram" title="Instagram">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
          </a>
          <?php endif; ?>
          <?php if (!empty($social_linkedin)): ?>
          <a href="<?php echo h($social_linkedin); ?>" target="_blank" rel="noopener" class="announcement-social-icon" aria-label="LinkedIn" title="LinkedIn">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
          </a>
          <?php endif; ?>
          <?php if (!empty($social_youtube)): ?>
          <a href="<?php echo h($social_youtube); ?>" target="_blank" rel="noopener" class="announcement-social-icon" aria-label="YouTube" title="YouTube">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
          </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- 2. Primary Header with Multi-Level Dropdown Navigation -->
  <?php if ($is_header_visible): ?>
  <header class="site-header">
    <div class="header-container">
      <a href="/" title="Zuvio Global School Home">
        <picture>
          <source srcset="/assets/images/logo.webp" type="image/webp">
          <img src="<?php echo h($logo_path); ?>" alt="Zuvio Global School" class="header-logo-img" width="66" height="64" decoding="async">
        </picture>
      </a>
      
      <!-- Desktop Dropdown Navigation Menu -->
      <nav class="desktop-nav">
        <?php foreach ($nav_tree as $item): 
          $has_children = !empty($item['children']);
          $is_active = ($_SERVER['REQUEST_URI'] === $item['url'] || 
                       (strpos($_SERVER['REQUEST_URI'], $item['url']) === 0 && $item['url'] !== '/'));
        ?>
          <?php if ($has_children): ?>
            <div class="nav-item-has-dropdown">
              <a href="<?php echo h($item['url']); ?>" class="nav-link-item <?php echo $is_active ? 'active' : ''; ?> nav-dropdown-trigger">
                <?php echo h($item['label']); ?>
                <span class="nav-dropdown-arrow"></span>
              </a>
              <div class="nav-dropdown-menu">
                <?php foreach ($item['children'] as $child): ?>
                  <a href="<?php echo h($child['url']); ?>" class="nav-dropdown-item">
                    <?php echo h($child['label']); ?>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          <?php else: ?>
            <a href="<?php echo h($item['url']); ?>" class="nav-link-item <?php echo $is_active ? 'active' : ''; ?>">
              <?php echo h($item['label']); ?>
            </a>
          <?php endif; ?>
        <?php endforeach; ?>

        <a href="<?php echo h($primary_cta_url); ?>" class="btn btn-outline nav-cta-outline" style="padding: 0.55rem 1.25rem; font-size: 0.85rem; border-color: var(--color-navy); margin-left: 0.5rem;"><?php echo h($primary_cta_text); ?></a>
        <?php if (stripos($secondary_cta_action, 'javascript:') === 0): ?>
          <button type="button" onclick="openCallbackModal()" class="btn btn-primary btn-demo" style="padding: 0.55rem 1.25rem; font-size: 0.85rem; background-color: var(--color-teal); border-color: var(--color-teal); color: #fff;"><?php echo h($secondary_cta_text); ?></button>
        <?php else: ?>
          <a href="<?php echo h($secondary_cta_action); ?>" class="btn btn-primary btn-demo" style="padding: 0.55rem 1.25rem; font-size: 0.85rem; background-color: var(--color-teal); border-color: var(--color-teal); color: #fff;"><?php echo h($secondary_cta_text); ?></a>
        <?php endif; ?>
      </nav>
      
      <!-- Mobile hamburger trigger -->
      <button class="mobile-menu-trigger" aria-label="Toggle mobile menu" onclick="toggleMobileMenu(true)">
        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
      </button>
    </div>
  </header>
  <?php endif; ?>

  <!-- Mobile Drawer Overlay -->
  <div class="mobile-drawer-overlay" id="mobileDrawerOverlay" onclick="toggleMobileMenu(false)"></div>

  <!-- Mobile Navigation Drawer with Accordions -->
  <div class="mobile-nav-drawer" id="mobileNavDrawer">
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--color-border); padding-bottom: 1rem;">
      <img src="<?php echo h($logo_path); ?>" alt="Zuvio Global School" width="44" height="42" loading="lazy" decoding="async" style="height: 42px; width: auto;">
      <button class="mobile-close-btn" onclick="toggleMobileMenu(false)">&times;</button>
    </div>

    <div style="display: flex; flex-direction: column; gap: 0.25rem; margin-top: 0.5rem;">
      <?php foreach ($nav_tree as $idx => $item): 
        $has_children = !empty($item['children']);
      ?>
        <?php if ($has_children): ?>
          <div class="mobile-nav-group">
            <button class="mobile-nav-header" onclick="toggleMobileSubmenu(this)">
              <span><?php echo h($item['label']); ?></span>
              <span class="mobile-nav-arrow">&#9662;</span>
            </button>
            <div class="mobile-sub-menu">
              <a href="<?php echo h($item['url']); ?>" class="mobile-sub-link" style="font-weight: 700; color: var(--color-navy);">Overview &rarr;</a>
              <?php foreach ($item['children'] as $child): ?>
                <a href="<?php echo h($child['url']); ?>" class="mobile-sub-link" onclick="toggleMobileMenu(false)">
                  <?php echo h($child['label']); ?>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php else: ?>
          <div style="border-bottom: 1px solid var(--color-border); padding: 0.75rem 0;">
            <a href="<?php echo h($item['url']); ?>" style="font-size: 1.05rem; font-weight: 600; color: var(--color-navy); text-decoration: none;" onclick="toggleMobileMenu(false)">
              <?php echo h($item['label']); ?>
            </a>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <div style="margin-top: 1.5rem; display: flex; flex-direction: column; gap: 0.75rem;">
      <a href="<?php echo h($primary_cta_url); ?>" class="btn btn-outline" style="width: 100%; text-align: center; border-color: var(--color-navy); color: var(--color-navy);" onclick="toggleMobileMenu(false)"><?php echo h($primary_cta_text); ?></a>
      <?php if (stripos($secondary_cta_action, 'javascript:') === 0): ?>
        <button type="button" class="btn btn-primary" style="width: 100%; text-align: center; background-color: var(--color-teal); border-color: var(--color-teal); color: #fff;" onclick="toggleMobileMenu(false); openCallbackModal();"><?php echo h($secondary_cta_text); ?></button>
      <?php else: ?>
        <a href="<?php echo h($secondary_cta_action); ?>" class="btn btn-primary" style="width: 100%; text-align: center; background-color: var(--color-teal); border-color: var(--color-teal); color: #fff;" onclick="toggleMobileMenu(false)"><?php echo h($secondary_cta_text); ?></a>
      <?php endif; ?>
    </div>

    <div style="margin-top: auto; padding-top: 1.5rem; border-top: 1px solid var(--color-border); font-size: 0.85rem; color: var(--color-muted);">
      <p style="margin-bottom: 0.35rem;"><strong>Phone:</strong> <a href="tel:<?php echo h($phone_tel); ?>" style="color: var(--color-navy); display: inline-block; padding: 4px 0; min-height: 36px;">+91 <?php echo h($phone_number); ?></a></p>
      <p style="margin-bottom: 0.85rem;"><strong>Email:</strong> <a href="mailto:<?php echo h($email_address); ?>" style="color: var(--color-navy); display: inline-block; padding: 4px 0; min-height: 36px;"><?php echo h($email_address); ?></a></p>
      <div style="display: flex; gap: 0.85rem; align-items: center; padding-top: 0.5rem;">
        <a href="<?php echo h($social_fb); ?>" target="_blank" rel="noopener" style="color: #1877F2; display: flex; align-items: center; justify-content: center; width: 42px; height: 42px; border-radius: 50%; background: #EFF6FF;" aria-label="Facebook" title="Facebook">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
        </a>
        <a href="<?php echo h($social_insta); ?>" target="_blank" rel="noopener" style="color: #E1306C; display: flex; align-items: center; justify-content: center; width: 42px; height: 42px; border-radius: 50%; background: #FDF2F8;" aria-label="Instagram" title="Instagram">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
        </a>
        <a href="<?php echo h($social_linkedin); ?>" target="_blank" rel="noopener" style="color: #0A66C2; display: flex; align-items: center; justify-content: center; width: 42px; height: 42px; border-radius: 50%; background: #EFF6FF;" aria-label="LinkedIn" title="LinkedIn">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
        </a>
        <a href="<?php echo h($social_youtube); ?>" target="_blank" rel="noopener" style="color: #FF0000; display: flex; align-items: center; justify-content: center; width: 42px; height: 42px; border-radius: 50%; background: #FEF2F2;" aria-label="YouTube" title="YouTube">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
        </a>
      </div>
    </div>
  </div>

  <script>
    function toggleMobileMenu(open) {
      const drawer = document.getElementById('mobileNavDrawer');
      const overlay = document.getElementById('mobileDrawerOverlay');
      if (open) {
        drawer.classList.add('open');
        overlay.classList.add('show');
        document.body.classList.add('mobile-menu-open');
        document.body.style.overflow = 'hidden';
      } else {
        drawer.classList.remove('open');
        overlay.classList.remove('show');
        document.body.classList.remove('mobile-menu-open');
        document.body.style.overflow = '';
      }
    }

    function toggleMobileSubmenu(btn) {
      btn.classList.toggle('active');
      const subMenu = btn.nextElementSibling;
      if (subMenu) {
        subMenu.classList.toggle('open');
      }
    }

    // Sticky Header Shrink & Top Ticker Strip Scroll Controller (hysteresis prevents flicker)
    (function() {
      const header = document.querySelector('.site-header');
      const tickerStrip = document.getElementById('topTickerStrip');
      if (!header) return;
      let isCompact = false;
      function updateHeaderState() {
        const y = window.scrollY || window.pageYOffset || document.documentElement.scrollTop || 0;
        if (tickerStrip) {
          tickerStrip.classList.toggle('is-scrolled-hidden', y > 24);
        }
        if (!isCompact && y > 90) {
          isCompact = true;
          header.classList.add('is-scrolled');
        } else if (isCompact && y < 40) {
          isCompact = false;
          header.classList.remove('is-scrolled');
        }
      }
      window.addEventListener('scroll', updateHeaderState, { passive: true });
      updateHeaderState();
    })();
  </script>
