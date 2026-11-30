<?php
// Zuvio Global School - Dedicated Affiliations & Accreditations Page
require_once dirname(__FILE__) . '/../includes/db.php';
require_once dirname(__FILE__) . '/../includes/helper.php';

safe_session_start();

$page_slug = 'affiliations-accreditations';
$seo = [
    'seo_title' => 'Accreditations & Affiliations (IAO, ISSO) | Zuvio School',
    'meta_description' => 'Verify Zuvio Global School\'s IAO Accreditation (IA 4883), ISSO Sports Membership, Oxford Quality partnership, and CBSE-mapped / NIOS recognition pathways.',
    'canonical_url' => BASE_URL . '/affiliations-accreditations',
    'og_title' => 'Accreditations & Affiliations (IAO, ISSO) | Zuvio School',
    'og_description' => 'Verify Zuvio Global School\'s IAO Accreditation (IA 4883), ISSO Sports Membership, Oxford Quality partnership, and CBSE-mapped / NIOS recognition pathways.',
    'og_image' => '/assets/images/iao-logo.png',
    'index_status' => 'index, follow'
];

include_once dirname(__FILE__) . '/../includes/header.php';

render_breadcrumbs([
    ['label' => 'Home', 'url' => '/'],
    ['label' => 'About Us', 'url' => '/about'],
    ['label' => 'Affiliations & Accreditations']
]);
?>

<main class="affiliations-accreditations-page">
  <!-- Hero Section -->
  <section class="section-hero" style="background-color: var(--pastel-blue); padding: 4.5rem 0; text-align: center; border-bottom: 1px solid var(--color-border);">
    <div class="container" style="max-width: 850px;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 0.75rem;">
        Global Trust &amp; Standards
      </span>
      <h1 style="font-size: clamp(1.85rem, 5vw + 0.5rem, 2.85rem); font-family: var(--font-primary); margin-bottom: 1rem; color: var(--color-navy-dark); font-weight: 700; line-height: 1.2; word-break: break-word;">
        Affiliations, Accreditations &amp; Academic Recognition
      </h1>
      <p style="font-size: 1.15rem; font-weight: 500; line-height: 1.6; color: var(--color-text); margin: 0 auto; max-width: 720px;">
        Affiliation No: IA 4883 &bull; IAO Accredited &bull; ISSO Member &bull; Oxford Quality Curriculum
      </p>
    </div>
  </section>

  <!-- Core Accreditations Showcase -->
  <section class="section" style="background-color: #FFFFFF; padding: 5.5rem 0; border-bottom: 1px solid var(--color-border);">
    <div class="container">
      <div class="text-center" style="max-width: 750px; margin: 0 auto 4rem auto;">
        <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;">
          Certified Excellence
        </span>
        <h2 style="font-size: 2.35rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);">
          Our International Partners &amp; Affiliations
        </h2>
        <p style="color: var(--color-muted); font-size: 1rem; margin-top: 0.5rem;">
          Every partnership is chosen to guarantee educational rigor, global sports integration, and recognized credentials.
        </p>
      </div>

<?php
$accreditations = [];
if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM `accreditations` WHERE `is_active` = 1 ORDER BY `sort_order` ASC");
        $accreditations = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("[Accreditations Fetch Error] " . $e->getMessage());
    }
}
if (empty($accreditations)) {
    $accreditations = [
        [
            'name' => 'IAO Accredited',
            'subtitle' => 'International Accreditation Organization',
            'badge' => 'Affiliation No: IA 4883',
            'description' => 'IAO accreditation is an internationally recognized seal of academic quality. It validates Zuvio’s robust curriculum frameworks, faculty qualifications, assessment integrity, student support systems, and organizational governance against leading global educational standards.',
            'logo' => '/assets/images/iao-logo.png',
            'certificate_url' => 'https://www.iao.org/India-Delhi/Zuvio-Global-School',
            'cta_text' => 'Verify Official IAO Certificate'
        ],
        [
            'name' => 'ISSO Member',
            'subtitle' => 'International Schools Sports Organisation',
            'badge' => 'Sports Member School',
            'description' => 'As an ISSO member school, Zuvio Global School ensures student-athletes have structured access to regional, national, and international tournaments. Our students compete alongside premier international schools, building teamwork, resilience, and sportsmanship.',
            'logo' => '/assets/images/isso-logo.png',
            'certificate_url' => 'https://www.issosports.org/',
            'cta_text' => 'Visit ISSO Sports Portal →'
        ],
        [
            'name' => 'Oxford Quality',
            'subtitle' => 'Oxford University Press',
            'badge' => 'Curriculum & Pedagogical Partner',
            'description' => 'The Oxford Quality Programme represents an agreement with Oxford University Press to use high-quality educational materials and continuous professional development for teachers. Students benefit from globally researched textbooks, graded readers, and structured phonics.',
            'logo' => '/assets/images/oxford-logo.png',
            'certificate_url' => '/curriculum',
            'cta_text' => 'Explore Oxford Curriculum →'
        ]
    ];
}
$top_border_colors = ['var(--color-gold)', 'var(--color-teal)', 'var(--color-navy)'];
?>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 2.5rem; max-width: 1140px; margin: 0 auto;">
        <?php foreach ($accreditations as $i => $acc): 
            $border_color = $top_border_colors[$i % count($top_border_colors)];
            $cert_url = $acc['certificate_url'] ?? '';
            $cta_label = !empty($acc['cta_text']) ? $acc['cta_text'] : (!empty($cert_url) && strpos($cert_url, 'http') === 0 ? 'Verify Official Certificate &rarr;' : 'Explore Curriculum &rarr;');
        ?>
        <div style="background: #FFFFFF; border-radius: var(--radius-lg); border: 1.5px solid rgba(6, 43, 99, 0.16); box-shadow: var(--shadow-sm); padding: 2.5rem; display: flex; flex-direction: column; justify-content: space-between; border-top: 4px solid <?php echo $border_color; ?>;">
          <div>
            <div style="height: 80px; display: flex; align-items: center; margin-bottom: 1.5rem;">
              <img src="<?php echo h($acc['logo'] ?? '/assets/images/iao-logo.png'); ?>" alt="<?php echo h($acc['name']); ?> Logo" style="max-height: 70px; max-width: 180px; object-fit: contain;">
            </div>

            <?php if (!empty($acc['badge'])): ?>
              <div style="display: inline-block; background: #FFF9E6; color: var(--color-navy-dark); font-weight: 700; font-size: 0.8rem; padding: 0.3rem 0.75rem; border-radius: 4px; margin-bottom: 1rem; border: 1px solid rgba(212,175,55,0.4);">
                <?php echo h($acc['badge']); ?>
              </div>
            <?php endif; ?>

            <h3 style="font-size: 1.4rem; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 0.35rem;">
              <?php echo h($acc['name']); ?>
            </h3>
            <?php if (!empty($acc['subtitle'])): ?>
              <h4 style="font-size: 0.9rem; color: var(--color-teal); font-weight: 600; margin-bottom: 1rem;">
                <?php echo h($acc['subtitle']); ?>
              </h4>
            <?php endif; ?>

            <p style="color: var(--color-text); font-size: 0.95rem; line-height: 1.7; margin-bottom: 1.5rem;">
              <?php echo nl2br(h($acc['description'])); ?>
            </p>
          </div>

          <?php if (!empty($cert_url)): ?>
            <div style="border-top: 1px solid var(--color-border); padding-top: 1.25rem;">
              <a href="<?php echo h($cert_url); ?>" <?php echo strpos($cert_url, 'http') === 0 ? 'target="_blank" rel="noopener"' : ''; ?> style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; background: var(--color-navy); color: #FFFFFF; font-weight: 600; padding: 0.75rem 1.25rem; border-radius: var(--radius-sm); text-decoration: none; width: 100%; text-align: center; transition: background 0.2s;">
                <?php echo $cta_label; ?>
              </a>
            </div>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Quality Assurance Framework Checklist -->
  <section class="section" style="background-color: var(--pastel-blue); padding: 5rem 0; border-bottom: 1px solid var(--color-border);">
    <div class="container">
      <div style="max-width: 900px; margin: 0 auto; background: #FFFFFF; border-radius: var(--radius-lg); padding: 3.5rem 3rem; border: 1.5px solid rgba(6, 43, 99, 0.16); box-shadow: var(--shadow-sm);">
        <div class="text-center" style="margin-bottom: 2.5rem;">
          <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;">
            Trust &amp; Governance
          </span>
          <h2 style="font-size: 2.2rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);">
            Our Quality Assurance Commitment
          </h2>
          <p style="color: var(--color-muted); font-size: 1rem; margin-top: 0.5rem;">
            How our accredited status translates into everyday excellence for your child.
          </p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem;">
          <div style="border-left: 3px solid var(--color-gold); padding-left: 1.25rem;">
            <h4 style="font-size: 1.1rem; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 0.35rem;">Transparent Assessments</h4>
            <p style="color: var(--color-text); font-size: 0.9rem; line-height: 1.6; margin: 0;">
              Formative and summative assessment rubrics benchmarked against CBSE, NEP 2020, and international grade requirements.
            </p>
          </div>

          <div style="border-left: 3px solid var(--color-gold); padding-left: 1.25rem;">
            <h4 style="font-size: 1.1rem; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 0.35rem;">Child Safeguarding</h4>
            <p style="color: var(--color-text); font-size: 0.9rem; line-height: 1.6; margin: 0;">
              100% moderated virtual classrooms, encrypted infrastructure, zero unmonitored links, and strict child protection policies.
            </p>
          </div>

          <div style="border-left: 3px solid var(--color-gold); padding-left: 1.25rem;">
            <h4 style="font-size: 1.1rem; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 0.35rem;">Seamless Transferability</h4>
            <p style="color: var(--color-text); font-size: 0.9rem; line-height: 1.6; margin: 0;">
              Recognized transcripts, report cards, and migration certificates facilitate smooth transition back into physical or overseas schools.
            </p>
          </div>

          <div style="border-left: 3px solid var(--color-gold); padding-left: 1.25rem;">
            <h4 style="font-size: 1.1rem; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 0.35rem;">Continuous Faculty Audits</h4>
            <p style="color: var(--color-text); font-size: 0.9rem; line-height: 1.6; margin: 0;">
              Peer observations, student feedback loops, and Oxford University Press pedagogical refresher seminars held every quarter.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Subpage Navigation & Admissions CTA -->
  <section class="section" style="background-color: #FFFFFF; padding: 4.5rem 0; border-bottom: 1px solid var(--color-border);">
    <div class="container">
      <div style="background: linear-gradient(135deg, var(--color-navy-dark) 0%, var(--color-navy) 100%); border-radius: var(--radius-lg); padding: 3.5rem 2.5rem; color: #FFFFFF; text-align: center; border: 1.5px solid rgba(212, 175, 55, 0.3); box-shadow: var(--shadow-lg);">
        <h2 style="font-size: 2.2rem; color: #FFFFFF; font-family: var(--font-primary); margin-bottom: 1rem;">
          Ready to Experience Accredited Global Schooling?
        </h2>
        <p style="max-width: 650px; margin: 0 auto 2rem auto; color: rgba(255, 255, 255, 0.9); font-size: 1.05rem; line-height: 1.7;">
          Discover how our accredited curriculum, flexible schedules, and caring educators can transform your child’s educational journey.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
          <a href="/admissions" class="btn btn-primary" style="background-color: var(--color-gold); color: var(--color-navy-dark); font-weight: 700; border: none; padding: 0.85rem 1.75rem; border-radius: var(--radius-sm); text-decoration: none;">
            Admissions Process &rarr;
          </a>
          <a href="/about-zuvio" class="btn" style="background-color: transparent; color: #FFFFFF; border: 1.5px solid #FFFFFF; font-weight: 600; padding: 0.85rem 1.75rem; border-radius: var(--radius-sm); text-decoration: none;">
            About Zuvio
          </a>
          <a href="/curriculum" class="btn" style="background-color: transparent; color: #FFFFFF; border: 1.5px solid rgba(255, 255, 255, 0.6); font-weight: 600; padding: 0.85rem 1.75rem; border-radius: var(--radius-sm); text-decoration: none;">
            Curriculum Guide
          </a>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include_once dirname(__FILE__) . '/../includes/footer.php'; ?>
