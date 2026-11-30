<?php
// Zuvio Global School - Our Curriculum Page Template (Accurate Visual adaptation of PDF)
require_once dirname(__FILE__) . '/../includes/db.php';
require_once dirname(__FILE__) . '/../includes/helper.php';

safe_session_start();

$ac_cms = get_json_setting('cms_academics', $_SESSION['mock_academics_cms'] ?? []);
$curr = $ac_cms['curriculum'] ?? [];

$page_slug = 'our-curriculum';
$seo = [
    'seo_title' => 'CBSE-Mapped Online Curriculum (KG to Grade 12) | Zuvio',
    'meta_description' => 'Explore Zuvio Global School\'s NEP 2020 & CBSE-mapped online curriculum from Kindergarten to Grade 12, featuring Oxford thematic learning, coding & AI.',
    'canonical_url' => 'https://zuvioglobalschool.com/curriculum',
    'og_title' => 'CBSE-Mapped Online Curriculum (KG to Grade 12) | Zuvio',
    'og_description' => 'Explore Zuvio Global School\'s NEP 2020 & CBSE-mapped online curriculum from Kindergarten to Grade 12, featuring Oxford thematic learning, coding & AI.',
    'og_image' => '/assets/images/curriculum_hero.webp',
    'index_status' => 'index, follow'
];
include_once dirname(__FILE__) . '/../includes/header.php';

render_breadcrumbs([
    ['label' => 'Home', 'url' => '/'],
    ['label' => 'Academics', 'url' => '/academics'],
    ['label' => 'Curriculum']
]);
?>

<div class="curriculum-page">

  <!-- PAGE 1 — HERO & THE ZUVIO LEARNING JOURNEY (White Background) -->
  <section class="curriculum-section bg-white" style="padding-top: 40px;">
    <div class="curriculum-container">
      <div class="curriculum-section-header" style="text-align: center;">
        <h1 class="curriculum-hero-title">
        CBSE-Mapped &amp; NEP 2020 Online Curriculum (Kindergarten to Grade 12)
      </h1>
        <p class="curriculum-section-subtitle"><?php echo h(!empty($curr['hero_subtitle']) ? $curr['hero_subtitle'] : 'A Future-Ready Learning Journey | Kindergarten to Grade 12'); ?></p>
      </div>

      <div class="curriculum-body">
        <?php if (!empty($curr['hero_desc'])): ?>
          <p style="margin-bottom: 16px;"><?php echo nl2br(h($curr['hero_desc'])); ?></p>
        <?php else: ?>
          <p style="margin-bottom: 16px;">
            At <strong>Zuvio Global School</strong>, learning is designed to grow with every child. From stories, sounds, numbers and discovery in the Early Years to research, innovation, technology and independent thinking in Middle School, every stage builds upon the previous one.
          </p>
          <p style="margin: 0;">
            Our curriculum is <strong>mapped to CBSE, NEP 2020 and NCF principles</strong>, combining strong academic foundations with creativity, communication, digital fluency, life skills and real-world learning.
          </p>
        <?php endif; ?>
      </div>

      <!-- THE ZUVIO LEARNING JOURNEY illustration strip (Interactive Grade Triggers for React CurriculumExplorer) -->
      <div class="curriculum-process-box">
        <div class="curriculum-process-title">THE ZUVIO LEARNING JOURNEY</div>
        <div class="curriculum-process-strip curriculum-grid-4">
          <button type="button" class="curriculum-process-block bg-green zuvio-stage-trigger" data-stage-id="early-years" aria-pressed="false" onclick="window.dispatchEvent(new CustomEvent('zuvio:select-curriculum-stage',{detail:{stageId:'early-years'}}))" style="flex-direction: column; gap: 6px; padding: 12px 10px;">
            <span style="font-size: 14px; font-weight: 700; opacity: 0.95; letter-spacing: 0.5px;">K-KG</span>
            <span style="font-size: 18px; font-weight: 800; text-transform: uppercase;">Explore</span>
          </button>
          <button type="button" class="curriculum-process-block bg-orange zuvio-stage-trigger" data-stage-id="foundation" aria-pressed="false" onclick="window.dispatchEvent(new CustomEvent('zuvio:select-curriculum-stage',{detail:{stageId:'foundation'}}))" style="flex-direction: column; gap: 6px; padding: 12px 10px;">
            <span style="font-size: 14px; font-weight: 700; opacity: 0.95; letter-spacing: 0.5px;">Grades 1-2</span>
            <span style="font-size: 18px; font-weight: 800; text-transform: uppercase;">Build</span>
          </button>
          <button type="button" class="curriculum-process-block bg-blue zuvio-stage-trigger" data-stage-id="preparatory" aria-pressed="false" onclick="window.dispatchEvent(new CustomEvent('zuvio:select-curriculum-stage',{detail:{stageId:'preparatory'}}))" style="flex-direction: column; gap: 6px; padding: 12px 10px;">
            <span style="font-size: 14px; font-weight: 700; opacity: 0.95; letter-spacing: 0.5px;">Grades 3-5</span>
            <span style="font-size: 18px; font-weight: 800; text-transform: uppercase;">Understand</span>
          </button>
          <button type="button" class="curriculum-process-block bg-purple zuvio-stage-trigger" data-stage-id="middle" aria-pressed="false" onclick="window.dispatchEvent(new CustomEvent('zuvio:select-curriculum-stage',{detail:{stageId:'middle'}}))" style="flex-direction: column; gap: 6px; padding: 12px 10px;">
            <span style="font-size: 14px; font-weight: 700; opacity: 0.95; letter-spacing: 0.5px;">Grades 6-8</span>
            <span style="font-size: 18px; font-weight: 800; text-transform: uppercase;">Innovate</span>
          </button>
        </div>
      </div>

      <div style="text-align: center; margin-top: 32px;">
        <p style="font-size: 19px; font-weight: 700; color: var(--color-navy-dark); font-family: var(--font-primary); margin: 0;">
          Strong Foundations. Future Skills. Learning Without Boundaries.
        </p>
      </div>
    </div>
  </section>

  <!-- CURRICULUM FOUNDATIONS (Indian Curriculum - CBSE Mapped & NIOS Framework) -->
  <section class="curriculum-section" style="background-color: var(--color-surface-warm); border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
    <div class="curriculum-container">
      <div class="curriculum-section-header" style="text-align: center;">
        <span style="font-size: 13px; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 8px;">Accredited Standards</span>
        <h2 class="curriculum-section-title">Curriculum Foundations</h2>
        <p class="curriculum-section-subtitle">National Curriculum Framework (NCF) &amp; CBSE Aligned Pathways</p>
      </div>

      <div style="max-width: 820px; margin: 0 auto 36px auto;">
        <div class="curriculum-grid-cell" style="background: #FFFFFF; border-top: 4px solid var(--color-teal); border-radius: var(--radius-md); padding: 28px 32px; box-shadow: var(--shadow-sm);">
          <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 12px;">
            <span style="display: inline-block; background: var(--pastel-green); color: #047857; font-weight: 700; font-size: 12px; padding: 4px 10px; border-radius: 4px; text-transform: uppercase;">Indian Curriculum</span>
            <span style="font-size: 12px; font-weight: 600; color: var(--color-navy); background: var(--pastel-blue); padding: 4px 10px; border-radius: 4px;">NEP 2020 &amp; NCF Compliance</span>
          </div>
          <h3 style="font-size: 22px; color: var(--color-navy); font-family: var(--font-primary); font-weight: 700; margin-bottom: 10px;">CBSE Mapped &amp; NIOS Framework</h3>
          <p class="curriculum-grid-desc" style="line-height: 1.7; margin-bottom: 0; font-size: 15px; color: var(--color-text);">
            In alignment with NEP 2020, Zuvio adheres to the National Curriculum Framework of India up to middle school. For senior grades, we support the recognized NIOS and CBSE streams, ensuring equivalency for premier higher education admissions.
          </p>
        </div>
      </div>

      <!-- Online Primary School Quick Facts Table -->
      <div style="background: #FFFFFF; border: 1.5px solid rgba(6, 43, 99, 0.16); border-radius: var(--radius-md); padding: 32px; box-shadow: var(--shadow-sm); margin-bottom: 32px;">
        <h3 style="font-size: 22px; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 16px;">
          Online Primary School: Quick Facts (Classes 1 to 5)
        </h3>
        <div class="spec-table-wrap" style="margin: 0;">
          <table class="spec-table">
            <tbody>
              <tr>
                <td style="width: 25%;"><strong>Target Age Group</strong></td>
                <td>Ages 6 to 11 (as of 1 April of the academic session)</td>
              </tr>
              <tr>
                <td><strong>Curriculum Framework</strong></td>
                <td>Mapped chapter-by-chapter to NCERT, NEP 2020 & NCF ready</td>
              </tr>
              <tr>
                <td><strong>Live Class Hours</strong></td>
                <td>3 to 4 engaging hours per day with short off-screen movement breaks</td>
              </tr>
              <tr>
                <td><strong>Learning Days & Batches</strong></td>
                <td>Monday to Friday. Morning, Afternoon, and Evening IST batch options</td>
              </tr>
              <tr>
                <td><strong>Class Size / Ratio</strong></td>
                <td>Strict maximum ratio of 1:20 students per qualified live subject teacher</td>
              </tr>
              <tr>
                <td><strong>Certificates & Recognition</strong></td>
                <td>Annual grade completion certificate + valid Transfer Certificate (TC)</td>
              </tr>
              <tr>
                <td><strong>Accreditations</strong></td>
                <td>IAO Accredited • ISSO Member • Oxford Quality Curriculum Partner</td>
              </tr>
              <tr>
                <td><strong>Admissions Status</strong></td>
                <td>Admissions open for 2026–27. Mid-term admissions accepted for Classes 1 to 5.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Daily Schedule Example & Screen Time -->
      <div style="background: var(--pastel-blue); border: 1.5px solid rgba(6, 43, 99, 0.16); border-radius: var(--radius-md); padding: 32px;">
        <h3 style="font-size: 22px; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 12px;">
          A Typical Day in Classes 1–5 (Morning Batch Example)
        </h3>
        <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px;">
          <div style="background: #FFFFFF; padding: 12px 16px; border-radius: 6px; border-left: 4px solid var(--color-teal); display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
            <strong>8:30 AM — Morning Assembly</strong>
            <span style="color: var(--color-text);">Live check-in, thought of the day, news-and-views moment & mindfulness</span>
          </div>
          <div style="background: #FFFFFF; padding: 12px 16px; border-radius: 6px; border-left: 4px solid var(--color-navy); display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
            <strong>8:50 AM — Mathematics</strong>
            <span style="color: var(--color-text);">Interactive concept teaching with on-screen practice and worksheet follow-up</span>
          </div>
          <div style="background: #FFFFFF; padding: 12px 16px; border-radius: 6px; border-left: 4px solid var(--color-gold); display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
            <strong>10:15 AM — Rest & Movement Break</strong>
            <span style="color: var(--color-text);">Off-screen healthy snack, physical stretch, hydration and recharge</span>
          </div>
          <div style="background: #FFFFFF; padding: 12px 16px; border-radius: 6px; border-left: 4px solid var(--color-teal); display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
            <strong>10:35 AM — EVS / Science</strong>
            <span style="color: var(--color-text);">Experiential learning, nature observations, simple STEM experiments</span>
          </div>
          <div style="background: #FFFFFF; padding: 12px 16px; border-radius: 6px; border-left: 4px solid var(--color-navy); display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
            <strong>11:20 AM — Second Language / Art & Music</strong>
            <span style="color: var(--color-text);">Hindi, regional/foreign language or rotating creative expression</span>
          </div>
          <div style="background: #FFFFFF; padding: 12px 16px; border-radius: 6px; border-left: 4px solid var(--color-teal); display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
            <strong>12:00 PM — Reading Program</strong>
            <span style="color: var(--color-text);">Guided Oxford reading, phonics, vocabulary building and creative writing</span>
          </div>
          <div style="background: #FFFFFF; padding: 12px 16px; border-radius: 6px; border-left: 4px solid var(--color-gold); display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
            <strong>12:20 PM — Homework Review & Wrap-Up</strong>
            <span style="color: var(--color-text);">Doubts cleared, assignments posted to the LMS and parent dashboard</span>
          </div>
        </div>

        <div style="border-top: 1px solid rgba(6, 43, 99, 0.15); padding-top: 16px;">
          <strong style="color: var(--color-navy); font-size: 15px;">Healthy Screen Time Guidelines:</strong>
          <p style="font-size: 13.5px; color: var(--color-text); line-height: 1.65; margin: 6px 0 0 0;">
            Screen time for online primary students is structured, not continuous. The 3–4 live hours are split into short, engaging periods with off-screen breaks in between plus movement and physical activities. Live, teacher-guided interactive learning is vastly different from passive video watching, and a large share of homework reading and project work happens completely off-screen with physical worksheets and Oxford learning kits.
          </p>
        </div>
      </div>
    </div>
  </section>


  <?php
  $curriculum_explorer_props = [
    'stages' => [
      [
        'id' => 'early-years',
        'tabLabel' => 'Early Years (K–KG)',
        'bgClass' => 'bg-soft-blue',
        'title' => 'Early Years',
        'subtitle' => 'Kindergarten | Explore • Play • Discover',
        'description' => 'The Early Years are where curiosity begins. Our curriculum creates a joyful and nurturing online learning environment where children learn through stories, conversations, movement, music, exploration and play. Children are encouraged to observe, speak, listen, question, create and participate.',
        'primaryGrid' => [
          'heading' => 'Core Learning Areas',
          'gridClass' => 'curriculum-grid-3',
          'items' => [
            ['title' => 'Early Literacy & Phonics'],
            ['title' => 'Early Numeracy'],
            ['title' => 'Environmental Awareness'],
            ['title' => 'Communication & Vocabulary'],
            ['title' => 'Creative Expression'],
            ['title' => 'Motor & Sensory Development'],
            ['title' => 'Social & Emotional Learning', 'span' => 1]
          ]
        ],
        'dualCards' => [
          'leftTitle' => 'Learning Experiences',
          'leftPills' => ['Storytelling', 'Rhymes', 'Show & Tell', 'Games', 'Hands-on Activities', 'Art & Craft', 'Music & Movement', 'Interactive Digital Activities'],
          'rightTitle' => 'Key Outcomes',
          'rightPills' => ['Confidence', 'Curiosity', 'Communication', 'Foundational Literacy', 'Foundational Numeracy', 'Creativity', 'Independent Learning Habits']
        ],
        'illustration' => [
          'title' => 'ILLUSTRATION: THE EARLY LEARNING GARDEN',
          'blocks' => [
            ['bgClass' => 'bg-green', 'label' => 'Language'],
            ['bgClass' => 'bg-orange', 'label' => 'Numeracy'],
            ['bgClass' => 'bg-blue', 'label' => 'Creativity'],
            ['bgClass' => 'bg-purple', 'label' => 'Awareness'],
            ['bgClass' => 'bg-teal', 'label' => 'Communication']
          ]
        ]
      ],
      [
        'id' => 'foundation',
        'tabLabel' => 'Foundation Stage (Grades 1–2)',
        'bgClass' => 'bg-white',
        'title' => 'Foundation Stage',
        'subtitle' => 'Grades 1-2 | Build • Question • Create',
        'description' => 'Students strengthen reading, writing and mathematical foundations while learning to ask questions, communicate ideas and connect classroom concepts with everyday experiences.',
        'primaryGrid' => [
          'heading' => 'Core Subjects',
          'gridClass' => 'curriculum-grid-3',
          'items' => [
            ['title' => 'English'],
            ['title' => 'Mathematics'],
            ['title' => 'Environmental Studies'],
            ['title' => 'Hindi / Second Language'],
            ['title' => 'Digital Literacy', 'span' => 2]
          ]
        ],
        'secondaryGrid' => [
          'heading' => 'Beyond Academics',
          'gridClass' => 'curriculum-grid-3',
          'items' => [
            ['title' => 'Art & Creativity'],
            ['title' => 'Communication'],
            ['title' => 'Life Skills'],
            ['title' => 'Physical Wellness'],
            ['title' => 'Social-Emotional Learning'],
            ['title' => 'General Awareness']
          ]
        ],
        'editorial' => [
          'heading' => 'From Concept to Experience',
          'text' => 'A learner may study plants, observe one at home, record its growth, discuss observations and create a mini project. The aim is to show that learning exists beyond the screen and textbook.'
        ],
        'keyOutcomes' => 'Reading & Writing • Numeracy • Communication • Problem-Solving • Confidence • Independent Thinking',
        'illustration' => [
          'title' => 'ILLUSTRATION: QUESTION TO DISCOVERY',
          'blocks' => [
            ['bgClass' => 'bg-green', 'label' => 'Learn'],
            ['bgClass' => 'bg-orange', 'label' => 'Observe'],
            ['bgClass' => 'bg-blue', 'label' => 'Record'],
            ['bgClass' => 'bg-purple', 'label' => 'Discuss'],
            ['bgClass' => 'bg-teal', 'label' => 'Create']
          ]
        ]
      ],
      [
        'id' => 'preparatory',
        'tabLabel' => 'Preparatory Stage (Grades 3–5)',
        'bgClass' => 'bg-warm-white',
        'title' => 'Preparatory Stage',
        'subtitle' => 'Grades 3-5 | Understand • Apply • Collaborate',
        'description' => 'Learning becomes increasingly interdisciplinary and application-oriented. Students move beyond knowing concepts to understanding why they matter, how they work and where they can be used.',
        'primaryGrid' => [
          'heading' => 'Core Subjects',
          'gridClass' => 'curriculum-grid-3',
          'items' => [
            ['title' => 'English'],
            ['title' => 'Mathematics'],
            ['title' => 'Science'],
            ['title' => 'Social Studies'],
            ['title' => 'Hindi / Second Language'],
            ['title' => 'Digital Literacy']
          ]
        ],
        'secondaryGrid' => [
          'heading' => 'Future-Ready Learning',
          'gridClass' => 'curriculum-grid-2',
          'items' => [
            ['title' => 'Coding & Computational Thinking', 'desc' => 'Logical thinking and an introduction to how technology works.'],
            ['title' => 'Communication & Public Speaking', 'desc' => 'Expressing ideas clearly and confidently.'],
            ['title' => 'Financial Awareness', 'desc' => 'Money, saving, spending and responsible choices.'],
            ['title' => 'Creative Arts', 'desc' => 'Imagination, design and self-expression.'],
            ['title' => 'Life Skills', 'desc' => 'Decision-making, responsibility and independence.'],
            ['title' => 'Health & Wellness', 'desc' => 'Healthy physical and emotional habits.'],
            ['title' => 'Environmental Awareness', 'desc' => 'Sustainability and responsibility towards the planet.', 'span' => 2]
          ]
        ],
        'keyOutcomes' => 'Conceptual Understanding • Research Skills • Collaboration • Creativity • Digital Fluency • Problem-Solving',
        'illustration' => [
          'title' => 'ILLUSTRATION: THE LEARNING LAB',
          'blocks' => [
            ['bgClass' => 'bg-green', 'label' => 'Experiment'],
            ['bgClass' => 'bg-orange', 'label' => 'Code'],
            ['bgClass' => 'bg-blue', 'label' => 'Research'],
            ['bgClass' => 'bg-purple', 'label' => 'Present'],
            ['bgClass' => 'bg-teal', 'label' => 'Collaborate']
          ]
        ]
      ],
      [
        'id' => 'middle',
        'tabLabel' => 'Middle School (Grades 6–8)',
        'bgClass' => 'bg-white',
        'title' => 'Middle School',
        'subtitle' => 'Grades 6-8 | Think • Apply • Innovate',
        'description' => 'Middle School marks the transition from guided learning towards greater academic independence and intellectual exploration. Students investigate ideas deeply, analyse information, participate in discussions, undertake research and apply knowledge to meaningful challenges.',
        'primaryGrid' => [
          'heading' => 'Core Subjects',
          'gridClass' => 'curriculum-grid-3',
          'items' => [
            ['title' => 'English'],
            ['title' => 'Mathematics'],
            ['title' => 'Science'],
            ['title' => 'Social Science'],
            ['title' => 'Hindi / Second Language'],
            ['title' => 'Digital & Technology Education']
          ]
        ],
        'secondaryGrid' => [
          'heading' => 'Future Skills',
          'gridClass' => 'curriculum-grid-3',
          'items' => [
            ['title' => 'Coding & AI Awareness'],
            ['title' => 'Entrepreneurship'],
            ['title' => 'Financial Literacy'],
            ['title' => 'Research & Critical Thinking'],
            ['title' => 'Public Speaking & Communication'],
            ['title' => 'Design Thinking'],
            ['title' => 'Leadership'],
            ['title' => 'Global Citizenship'],
            ['title' => 'Career & Interest Exploration']
          ]
        ],
        'editorial' => [
          'heading' => 'Learning Experiences',
          'text' => 'Case Studies • Research Projects • Debates • Experiments • Collaborative Assignments • Presentations • Innovation Challenges • Real-World Problem Solving'
        ],
        'keyOutcomes' => 'Critical Thinking • Academic Independence • Leadership • Digital Fluency • Communication • Innovation • Real-World Readiness',
        'illustration' => [
          'title' => 'ILLUSTRATION: FUTURE SKILLS IN ACTION',
          'blocks' => [
            ['bgClass' => 'bg-green', 'label' => 'AI & Code'],
            ['bgClass' => 'bg-orange', 'label' => 'Think'],
            ['bgClass' => 'bg-blue', 'label' => 'Lead'],
            ['bgClass' => 'bg-purple', 'label' => 'Communicate'],
            ['bgClass' => 'bg-teal', 'label' => 'Global']
          ]
        ]
      ]
    ]
  ];
  ?>
  <script type="application/json" id="zuvio-curriculum-props"><?php echo json_encode($curriculum_explorer_props, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
  <div id="react-curriculum-explorer" data-react-island="CurriculumExplorer" data-props-id="zuvio-curriculum-props">
  <!-- PAGE 2 — EARLY YEARS (Soft Blue Background) -->
  <section class="curriculum-section bg-soft-blue">
    <div class="curriculum-container">
      <div class="curriculum-section-header">
        <h2 class="curriculum-section-title">Early Years</h2>
        <p class="curriculum-section-subtitle">Kindergarten | Explore • Play • Discover</p>
      </div>

      <div class="curriculum-body">
        <p style="margin: 0;">
          The Early Years are where curiosity begins. Our curriculum creates a joyful and nurturing online learning environment where children learn through stories, conversations, movement, music, exploration and play. Children are encouraged to observe, speak, listen, question, create and participate.
        </p>
      </div>

      <!-- Core Learning Areas Grid -->
      <div style="margin-bottom: 28px;">
        <h3 class="curriculum-grid-title" style="margin-bottom: 16px; text-transform: uppercase;">Core Learning Areas</h3>
        <div class="curriculum-grid curriculum-grid-3">
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Early Literacy & Phonics</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Early Numeracy</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Environmental Awareness</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Communication & Vocabulary</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Creative Expression</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Motor & Sensory Development</span></div>
          <div class="curriculum-grid-cell" style="grid-column: span 1;"><span class="curriculum-grid-title" style="margin:0;">Social & Emotional Learning</span></div>
        </div>
      </div>

      <!-- Learning Experiences & Key Outcomes Redesigned -->
      <div class="curriculum-grid curriculum-grid-2">
        <div class="curriculum-grid-cell" style="background: var(--pastel-blue); border-color: rgba(10, 137, 152, 0.2); border-top: 4px solid var(--color-teal); border-left: none; border-right: none; border-bottom: none;">
          <h4 class="curriculum-grid-title" style="border-bottom: 1.5px solid rgba(10, 137, 152, 0.15); padding-bottom: 10px; margin-bottom: 12px; text-transform: uppercase; display: flex; align-items: center; gap: 8px;">
            <span>🌟</span> Learning Experiences
          </h4>
          <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 12px;">
            <?php foreach (explode(' • ', 'Storytelling • Rhymes • Show & Tell • Games • Hands-on Activities • Art & Craft • Music & Movement • Interactive Digital Activities') as $exp): ?>
              <span style="background: var(--color-white); color: var(--color-teal); padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: 600; border: 1px solid rgba(10, 137, 152, 0.15);"><?php echo h($exp); ?></span>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="curriculum-grid-cell" style="background: var(--pastel-yellow); border-color: rgba(217, 164, 65, 0.2); border-top: 4px solid var(--color-gold); border-left: none; border-right: none; border-bottom: none;">
          <h4 class="curriculum-grid-title" style="border-bottom: 1.5px solid rgba(217, 164, 65, 0.15); padding-bottom: 10px; margin-bottom: 12px; text-transform: uppercase; display: flex; align-items: center; gap: 8px;">
            <span>🎯</span> Key Outcomes
          </h4>
          <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 12px;">
            <?php foreach (explode(' • ', 'Confidence • Curiosity • Communication • Foundational Literacy • Foundational Numeracy • Creativity • Independent Learning Habits') as $out): ?>
              <span style="background: var(--color-white); color: #B98721; padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: 600; border: 1px solid rgba(217, 164, 65, 0.15);"><?php echo h($out); ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- ILLUSTRATION: THE EARLY LEARNING GARDEN -->
      <div class="curriculum-process-box">
        <div class="curriculum-process-title">ILLUSTRATION: THE EARLY LEARNING GARDEN</div>
        <div class="curriculum-process-strip curriculum-grid-5">
          <div class="curriculum-process-block bg-green">Language</div>
          <div class="curriculum-process-block bg-orange">Numeracy</div>
          <div class="curriculum-process-block bg-blue">Creativity</div>
          <div class="curriculum-process-block bg-purple">Awareness</div>
          <div class="curriculum-process-block bg-teal">Communication</div>
        </div>
      </div>
    </div>
  </section>

  <!-- PAGE 3 — FOUNDATION STAGE (White Background) -->
  <section class="curriculum-section bg-white">
    <div class="curriculum-container">
      <div class="curriculum-section-header">
        <h2 class="curriculum-section-title">Foundation Stage</h2>
        <p class="curriculum-section-subtitle">Grades 1-2 | Build • Question • Create</p>
      </div>

      <div class="curriculum-body">
        <p style="margin: 0;">
          Students strengthen reading, writing and mathematical foundations while learning to ask questions, communicate ideas and connect classroom concepts with everyday experiences.
        </p>
      </div>

      <!-- Core Subjects Grid -->
      <div style="margin-bottom: 28px;">
        <h3 class="curriculum-grid-title" style="margin-bottom: 16px; text-transform: uppercase;">Core Subjects</h3>
        <div class="curriculum-grid curriculum-grid-3">
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">English</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Mathematics</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Environmental Studies</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Hindi / Second Language</span></div>
          <div class="curriculum-grid-cell" style="grid-column: span 2;"><span class="curriculum-grid-title" style="margin:0;">Digital Literacy</span></div>
        </div>
      </div>

      <!-- Beyond Academics Grid -->
      <div style="margin-bottom: 28px;">
        <h3 class="curriculum-grid-title" style="margin-bottom: 16px; text-transform: uppercase;">Beyond Academics</h3>
        <div class="curriculum-grid curriculum-grid-3">
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Art & Creativity</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Communication</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Life Skills</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Physical Wellness</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Social-Emotional Learning</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">General Awareness</span></div>
        </div>
      </div>

      <!-- From Concept to Experience -->
      <div class="curriculum-editorial-block">
        <h4>From Concept to Experience</h4>
        <p>
          A learner may study plants, observe one at home, record its growth, discuss observations and create a mini project. The aim is to show that learning exists beyond the screen and textbook.
        </p>
      </div>

      <!-- Key Outcomes -->
      <div class="curriculum-body" style="margin-bottom: 0;">
        <strong style="color: var(--color-navy-dark);">Key Outcomes:</strong> Reading & Writing • Numeracy • Communication • Problem-Solving • Confidence • Independent Thinking
      </div>

      <!-- ILLUSTRATION: QUESTION TO DISCOVERY -->
      <div class="curriculum-process-box">
        <div class="curriculum-process-title">ILLUSTRATION: QUESTION TO DISCOVERY</div>
        <div class="curriculum-process-strip curriculum-grid-5">
          <div class="curriculum-process-block bg-green">Learn</div>
          <div class="curriculum-process-block bg-orange">Observe</div>
          <div class="curriculum-process-block bg-blue">Record</div>
          <div class="curriculum-process-block bg-purple">Discuss</div>
          <div class="curriculum-process-block bg-teal">Create</div>
        </div>
      </div>
    </div>
  </section>

  <!-- PAGE 4 — 3. PREPARATORY STAGE (Warm Off-White Background) -->
  <section class="curriculum-section bg-warm-white">
    <div class="curriculum-container">
      <div class="curriculum-section-header">
        <h2 class="curriculum-section-title">Preparatory Stage</h2>
        <p class="curriculum-section-subtitle">Grades 3-5 | Understand • Apply • Collaborate</p>
      </div>

      <div class="curriculum-body">
        <p style="margin: 0;">
          Learning becomes increasingly interdisciplinary and application-oriented. Students move beyond knowing concepts to understanding why they matter, how they work and where they can be used.
        </p>
      </div>

      <!-- Core Subjects Grid -->
      <div style="margin-bottom: 28px;">
        <h3 class="curriculum-grid-title" style="margin-bottom: 16px; text-transform: uppercase;">Core Subjects</h3>
        <div class="curriculum-grid curriculum-grid-3">
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">English</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Mathematics</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Science</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Social Studies</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Hindi / Second Language</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Digital Literacy</span></div>
        </div>
      </div>

      <!-- Future-Ready Learning Grid (Spec #9 - Title and Official Description) -->
      <div style="margin-bottom: 28px;">
        <h3 class="curriculum-grid-title" style="margin-bottom: 16px; text-transform: uppercase;">Future-Ready Learning</h3>
        <div class="curriculum-grid curriculum-grid-2">
          <div class="curriculum-grid-cell">
            <h4 class="curriculum-grid-title">Coding & Computational Thinking</h4>
            <p class="curriculum-grid-desc">Logical thinking and an introduction to how technology works.</p>
          </div>
          <div class="curriculum-grid-cell">
            <h4 class="curriculum-grid-title">Communication & Public Speaking</h4>
            <p class="curriculum-grid-desc">Expressing ideas clearly and confidently.</p>
          </div>
          <div class="curriculum-grid-cell">
            <h4 class="curriculum-grid-title">Financial Awareness</h4>
            <p class="curriculum-grid-desc">Money, saving, spending and responsible choices.</p>
          </div>
          <div class="curriculum-grid-cell">
            <h4 class="curriculum-grid-title">Creative Arts</h4>
            <p class="curriculum-grid-desc">Imagination, design and self-expression.</p>
          </div>
          <div class="curriculum-grid-cell">
            <h4 class="curriculum-grid-title">Life Skills</h4>
            <p class="curriculum-grid-desc">Decision-making, responsibility and independence.</p>
          </div>
          <div class="curriculum-grid-cell">
            <h4 class="curriculum-grid-title">Health & Wellness</h4>
            <p class="curriculum-grid-desc">Healthy physical and emotional habits.</p>
          </div>
          <div class="curriculum-grid-cell" style="grid-column: span 2;">
            <h4 class="curriculum-grid-title">Environmental Awareness</h4>
            <p class="curriculum-grid-desc">Sustainability and responsibility towards the planet.</p>
          </div>
        </div>
      </div>

      <!-- Key Outcomes -->
      <div class="curriculum-body" style="margin-bottom: 0;">
        <strong style="color: var(--color-navy-dark);">Key Outcomes:</strong> Conceptual Understanding • Research Skills • Collaboration • Creativity • Digital Fluency • Problem-Solving
      </div>

      <!-- ILLUSTRATION: THE LEARNING LAB -->
      <div class="curriculum-process-box">
        <div class="curriculum-process-title">ILLUSTRATION: THE LEARNING LAB</div>
        <div class="curriculum-process-strip curriculum-grid-5">
          <div class="curriculum-process-block bg-green">Experiment</div>
          <div class="curriculum-process-block bg-orange">Code</div>
          <div class="curriculum-process-block bg-blue">Research</div>
          <div class="curriculum-process-block bg-purple">Present</div>
          <div class="curriculum-process-block bg-teal">Collaborate</div>
        </div>
      </div>
    </div>
  </section>

  <!-- PAGE 5 — MIDDLE SCHOOL (White Background) -->
  <section class="curriculum-section bg-white">
    <div class="curriculum-container">
      <div class="curriculum-section-header">
        <h2 class="curriculum-section-title">Middle School</h2>
        <p class="curriculum-section-subtitle">Grades 6-8 | Think • Apply • Innovate</p>
      </div>

      <div class="curriculum-body">
        <p style="margin: 0;">
          Middle School marks the transition from guided learning towards greater academic independence and intellectual exploration. Students investigate ideas deeply, analyse information, participate in discussions, undertake research and apply knowledge to meaningful challenges.
        </p>
      </div>

      <!-- Core Subjects Grid -->
      <div style="margin-bottom: 28px;">
        <h3 class="curriculum-grid-title" style="margin-bottom: 16px; text-transform: uppercase;">Core Subjects</h3>
        <div class="curriculum-grid curriculum-grid-3">
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">English</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Mathematics</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Science</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Social Science</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Hindi / Second Language</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Digital & Technology Education</span></div>
        </div>
      </div>

      <!-- Future Skills Grid -->
      <div style="margin-bottom: 28px;">
        <h3 class="curriculum-grid-title" style="margin-bottom: 16px; text-transform: uppercase;">Future Skills</h3>
        <div class="curriculum-grid curriculum-grid-3">
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Coding & AI Awareness</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Entrepreneurship</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Financial Literacy</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Research & Critical Thinking</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Public Speaking & Communication</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Design Thinking</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Leadership</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Global Citizenship</span></div>
          <div class="curriculum-grid-cell"><span class="curriculum-grid-title" style="margin:0;">Career & Interest Exploration</span></div>
        </div>
      </div>

      <!-- Learning Experiences -->
      <div class="curriculum-editorial-block">
        <h4>Learning Experiences</h4>
        <p>
          Case Studies • Research Projects • Debates • Experiments • Collaborative Assignments • Presentations • Innovation Challenges • Real-World Problem Solving
        </p>
      </div>

      <!-- Key Outcomes -->
      <div class="curriculum-body" style="margin-bottom: 0;">
        <strong style="color: var(--color-navy-dark);">Key Outcomes:</strong> Critical Thinking • Academic Independence • Leadership • Digital Fluency • Communication • Innovation • Real-World Readiness
      </div>

      <!-- ILLUSTRATION: FUTURE SKILLS IN ACTION -->
      <div class="curriculum-process-box">
        <div class="curriculum-process-title">ILLUSTRATION: FUTURE SKILLS IN ACTION</div>
        <div class="curriculum-process-strip curriculum-grid-5">
          <div class="curriculum-process-block bg-green">AI & Code</div>
          <div class="curriculum-process-block bg-orange">Think</div>
          <div class="curriculum-process-block bg-blue">Lead</div>
          <div class="curriculum-process-block bg-purple">Communicate</div>
          <div class="curriculum-process-block bg-teal">Global</div>
        </div>
      </div>
    </div>
  </section>
  </div>
  <?php require_once dirname(__FILE__) . '/../includes/react-assets.php'; render_react_island_assets(); ?>

  <!-- Separating Visual Banner to Break Monotony -->
  <section class="curriculum-visual-banner" style="background-image: linear-gradient(rgba(235, 245, 251, 0.4), rgba(235, 245, 251, 0.45)), url('/assets/images/curriculum_hero.webp'); background-size: cover; background-position: center; height: 350px; border-top: 1.5px solid var(--color-border); border-bottom: 1.5px solid var(--color-border);">
  </section>

  <!-- PAGE 6 — THE ZUVIO LEARNING FRAMEWORK (Soft Blue Background) -->
  <section class="curriculum-section bg-soft-blue">
    <div class="curriculum-container">
      <div class="curriculum-section-header">
        <h2 class="curriculum-section-title">The Zuvio Learning Framework</h2>
        <p class="curriculum-section-subtitle">From Knowing to Doing</p>
      </div>

      <div class="curriculum-body">
        <p style="margin: 0;">
          Learning should not end when a child remembers an answer. Every Zuvio learning experience moves through five dimensions that progressively transform knowledge into confident application.
        </p>
      </div>

      <!-- 5 Framework Dimensions in a balanced 2-column grid -->
      <div class="curriculum-grid curriculum-grid-2" style="margin-bottom: 28px;">
        <div class="curriculum-grid-cell" style="background: #FFFFFF;">
          <h4 class="curriculum-grid-title" style="color: #059669; text-transform: uppercase;">KNOW - Build the Foundation</h4>
          <p class="curriculum-grid-desc">Understand essential concepts, facts and ideas.</p>
        </div>
        <div class="curriculum-grid-cell" style="background: #FFFFFF;">
          <h4 class="curriculum-grid-title" style="color: #D97706; text-transform: uppercase;">THINK - Develop Understanding</h4>
          <p class="curriculum-grid-desc">Question, analyse, compare, reason and solve.</p>
        </div>
        <div class="curriculum-grid-cell" style="background: #FFFFFF;">
          <h4 class="curriculum-grid-title" style="color: #2563EB; text-transform: uppercase;">CREATE - Turn Ideas Into Possibilities</h4>
          <p class="curriculum-grid-desc">Imagine, experiment, design and innovate.</p>
        </div>
        <div class="curriculum-grid-cell" style="background: #FFFFFF;">
          <h4 class="curriculum-grid-title" style="color: #7C3AED; text-transform: uppercase;">CONNECT - Learn With the World</h4>
          <p class="curriculum-grid-desc">Communicate, collaborate and understand different perspectives.</p>
        </div>
        <div class="curriculum-grid-cell" style="background: #FFFFFF; grid-column: span 2;">
          <h4 class="curriculum-grid-title" style="color: #0A8998; text-transform: uppercase;">APPLY - Make Learning Meaningful</h4>
          <p class="curriculum-grid-desc">Use knowledge confidently in projects, challenges and real-life situations.</p>
        </div>
      </div>

      <!-- ILLUSTRATION: KNOW -> THINK -> CREATE -> CONNECT -> APPLY -->
      <div class="curriculum-process-box" style="background: #FFFFFF;">
        <div class="curriculum-process-title">ILLUSTRATION: KNOW &rarr; THINK &rarr; CREATE &rarr; CONNECT &rarr; APPLY</div>
        <div class="curriculum-process-strip curriculum-grid-5">
          <div class="curriculum-process-block bg-green">Know</div>
          <div class="curriculum-process-block bg-orange">Think</div>
          <div class="curriculum-process-block bg-blue">Create</div>
          <div class="curriculum-process-block bg-purple">Connect</div>
          <div class="curriculum-process-block bg-teal">Apply</div>
        </div>
      </div>

      <div style="text-align: center; margin-top: 32px;">
        <h4 style="font-size: 19px; font-weight: 700; color: var(--color-navy-dark); font-family: var(--font-primary); margin: 0;">
          Knowledge &rarr; Understanding &rarr; Application &rarr; Innovation
        </h4>
      </div>
    </div>
  </section>

  <!-- PAGE 7 — LEARNING BEYOND THE TEXTBOOK & ASSESSMENT (White Background) -->
  <section class="curriculum-section bg-white">
    <div class="curriculum-container">
      
      <!-- Learning Beyond the Textbook -->
      <div class="curriculum-section-header">
        <h2 class="curriculum-section-title">Learning Beyond the Textbook</h2>
        <p class="curriculum-section-subtitle">Because the World Is the Real Classroom</p>
      </div>

      <!-- Flat 2-column x 3-row grid (Spec #12) -->
      <div class="curriculum-grid curriculum-grid-2" style="margin-bottom: 80px;">
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Projects & Experiments</h4>
          <p class="curriculum-grid-desc">Learning by doing, observing, testing and discovering.</p>
        </div>
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Technology & Digital Learning</h4>
          <p class="curriculum-grid-desc">Using technology creatively, effectively and responsibly.</p>
        </div>
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Communication & Collaboration</h4>
          <p class="curriculum-grid-desc">Presentations, discussions, teamwork and global interactions.</p>
        </div>
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Life Skills</h4>
          <p class="curriculum-grid-desc">Decision-making, independence, financial awareness and emotional intelligence.</p>
        </div>
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Creativity & Innovation</h4>
          <p class="curriculum-grid-desc">Art, coding, design thinking and problem-solving challenges.</p>
        </div>
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Global Exposure</h4>
          <p class="curriculum-grid-desc">Cultures, perspectives and ideas beyond geographical boundaries.</p>
        </div>
      </div>

      <!-- Assessment at Zuvio -->
      <div class="curriculum-section-header">
        <h2 class="curriculum-section-title">Assessment at Zuvio</h2>
        <p class="curriculum-section-subtitle">Measure Growth, Not Just Marks</p>
      </div>

      <div class="curriculum-body">
        <p style="margin: 0;">
          Assessment helps learners move forward rather than simply generating a score. It can include concept checks, quizzes, projects, assignments, presentations, portfolios, skill-based assessments and term assessments.
        </p>
      </div>

      <!-- ILLUSTRATION: ASSESSMENT FOR GROWTH -->
      <div class="curriculum-process-box" style="margin-bottom: 28px;">
        <div class="curriculum-process-title">ILLUSTRATION: ASSESSMENT FOR GROWTH</div>
        <div class="curriculum-process-strip curriculum-grid-5">
          <div class="curriculum-process-block bg-green">Learn</div>
          <div class="curriculum-process-block bg-orange">Assess</div>
          <div class="curriculum-process-block bg-blue">Understand</div>
          <div class="curriculum-process-block bg-purple">Support</div>
          <div class="curriculum-process-block bg-teal">Progress</div>
        </div>
      </div>

      <div class="curriculum-body" style="margin: 0;">
        Parents receive meaningful insights into academic progress, skills development, strengths and areas where additional support may be useful.
      </div>
    </div>
  </section>

  <!-- PAGE 8 — PERSONALISED LEARNING & ZUVIO BEYOND (Warm Off-White Background) -->
  <section class="curriculum-section bg-warm-white">
    <div class="curriculum-container">
      
      <!-- Personalised Learning -->
      <div class="curriculum-section-header">
        <h2 class="curriculum-section-title">Personalised Learning</h2>
        <p class="curriculum-section-subtitle">Every Learner Has a Different Learning Journey</p>
      </div>

      <div class="curriculum-body">
        <p style="margin: 0;">
          Children do not necessarily learn at the same speed or in exactly the same way. Zuvio brings together teacher guidance, digital learning tools, regular assessment, individual progress insights and targeted academic support to respond to each learner's progress and needs.
        </p>
      </div>

      <!-- ILLUSTRATION: PERSONALISED GROWTH -->
      <div class="curriculum-process-box" style="background: #FFFFFF; margin-bottom: 80px;">
        <div class="curriculum-process-title">ILLUSTRATION: PERSONALISED GROWTH</div>
        <div class="curriculum-process-strip curriculum-grid-5">
          <div class="curriculum-process-block bg-green">Strengths</div>
          <div class="curriculum-process-block bg-orange">Interests</div>
          <div class="curriculum-process-block bg-blue">Learning Needs</div>
          <div class="curriculum-process-block bg-purple">Progress</div>
          <div class="curriculum-process-block bg-teal">Growth</div>
        </div>
      </div>

      <!-- Zuvio Beyond -->
      <div class="curriculum-section-header">
        <h2 class="curriculum-section-title">Zuvio Beyond</h2>
        <p class="curriculum-section-subtitle">Learning That Goes Beyond Academics</p>
      </div>

      <div class="curriculum-body">
        <p style="margin: 0;">
          Through Zuvio Beyond, learners can access co-curricular activities, specialised programmes, enrichment opportunities and additional academic support according to their interests and learning needs.
        </p>
      </div>

      <!-- Category Grid -->
      <div class="curriculum-grid curriculum-grid-4">
        <div class="curriculum-grid-cell" style="background: #FFFFFF;"><span class="curriculum-grid-title" style="margin:0; text-align:center;">Creative Arts</span></div>
        <div class="curriculum-grid-cell" style="background: #FFFFFF;"><span class="curriculum-grid-title" style="margin:0; text-align:center;">Communication</span></div>
        <div class="curriculum-grid-cell" style="background: #FFFFFF;"><span class="curriculum-grid-title" style="margin:0; text-align:center;">Thinking Skills</span></div>
        <div class="curriculum-grid-cell" style="background: #FFFFFF;"><span class="curriculum-grid-title" style="margin:0; text-align:center;">Technology</span></div>
        <div class="curriculum-grid-cell" style="background: #FFFFFF;"><span class="curriculum-grid-title" style="margin:0; text-align:center;">Wellness</span></div>
        <div class="curriculum-grid-cell" style="background: #FFFFFF;"><span class="curriculum-grid-title" style="margin:0; text-align:center;">Global Experiences</span></div>
        <div class="curriculum-grid-cell" style="background: #FFFFFF;"><span class="curriculum-grid-title" style="margin:0; text-align:center;">Academic Support</span></div>
        <div class="curriculum-grid-cell" style="background: #FFFFFF;"><span class="curriculum-grid-title" style="margin:0; text-align:center;">Enrichment</span></div>
      </div>

      <!-- ILLUSTRATION: ZUVIO BEYOND -->
      <div class="curriculum-process-box" style="background: #FFFFFF;">
        <div class="curriculum-process-title">ILLUSTRATION: ZUVIO BEYOND</div>
        <div class="curriculum-process-strip curriculum-grid-6" style="gap: 15px;">
          <div class="curriculum-process-block bg-green">Create</div>
          <div class="curriculum-process-block bg-orange">Communicate</div>
          <div class="curriculum-process-block bg-blue">Think</div>
          <div class="curriculum-process-block bg-purple">Tech</div>
          <div class="curriculum-process-block bg-teal">Wellness</div>
          <div class="curriculum-process-block bg-gold">Global</div>
        </div>
      </div>
    </div>
  </section>

  <!-- PAGE 9 — THE ZUVIO GRADUATE (White Background) -->
  <section class="curriculum-section bg-white" style="border-bottom: none;">
    <div class="curriculum-container">
      <div class="curriculum-section-header">
        <h2 class="curriculum-section-title">The Zuvio Graduate</h2>
        <p class="curriculum-section-subtitle">Who Are We Preparing Our Learners to Become?</p>
      </div>

      <div class="curriculum-body">
        <p style="margin: 0;">
          By the end of Grade 12, our goal is not simply to prepare students for the next academic grade. We aim to develop capable, confident learners who can understand, communicate, create, collaborate and adapt.
        </p>
      </div>

      <!-- 9 attributes in structured grid -->
      <div class="curriculum-grid curriculum-grid-2" style="margin-bottom: 40px;">
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Academically Strong</h4>
          <p class="curriculum-grid-desc">Understands and applies core academic concepts.</p>
        </div>
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Curious</h4>
          <p class="curriculum-grid-desc">Questions, explores and seeks deeper understanding.</p>
        </div>
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Confident & Articulate</h4>
          <p class="curriculum-grid-desc">Communicates ideas clearly and effectively.</p>
        </div>
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Creative</h4>
          <p class="curriculum-grid-desc">Imagines, designs and builds new possibilities.</p>
        </div>
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Digitally Fluent</h4>
          <p class="curriculum-grid-desc">Navigates a technology-driven world responsibly.</p>
        </div>
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Collaborative</h4>
          <p class="curriculum-grid-desc">Works respectfully and productively with others.</p>
        </div>
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Independent</h4>
          <p class="curriculum-grid-desc">Takes increasing ownership of learning.</p>
        </div>
        <div class="curriculum-grid-cell">
          <h4 class="curriculum-grid-title">Globally Aware</h4>
          <p class="curriculum-grid-desc">Values cultures, perspectives and global issues.</p>
        </div>
        <div class="curriculum-grid-cell" style="grid-column: span 2;">
          <h4 class="curriculum-grid-title">Future-Ready</h4>
          <p class="curriculum-grid-desc">Prepared to learn, adapt and grow in a changing world.</p>
        </div>
      </div>

      <!-- ILLUSTRATION: THE ZUVIO GRADUATE -->
      <div class="curriculum-process-box">
        <div class="curriculum-process-title">ILLUSTRATION: THE ZUVIO GRADUATE</div>
        <div class="curriculum-process-strip curriculum-grid-6" style="gap: 15px;">
          <div class="curriculum-process-block bg-green">Academic</div>
          <div class="curriculum-process-block bg-orange">Curious</div>
          <div class="curriculum-process-block bg-blue">Confident</div>
          <div class="curriculum-process-block bg-purple">Creative</div>
          <div class="curriculum-process-block bg-teal">Digital</div>
          <div class="curriculum-process-block bg-gold">Global</div>
        </div>
      </div>

      <div style="text-align: center; margin-top: 40px;">
        <span style="font-size: 19px; font-weight: 700; color: var(--color-navy-dark); letter-spacing: 1px; display: block; margin-bottom: 24px; text-transform: uppercase;">
          CURIOUS • CONFIDENT • CREATIVE • ARTICULATE • INDEPENDENT • COLLABORATIVE • DIGITALLY FLUENT • GLOBALLY AWARE
        </span>
        <p style="font-size: 24px; font-weight: 700; color: var(--color-navy-dark); line-height: 1.4; margin: 0;">
          Strong Foundations.<br>
          Future Skills.<br>
          Learning Without Boundaries.
        </p>
      </div>
    </div>
  </section>

  <!-- CALL TO ACTION / REGISTRATION -->
  <section class="section text-center" style="background-color: var(--color-navy-dark); color: #FFFFFF; padding: 80px 20px;">
    <div class="curriculum-container" style="max-width: 800px;">
      <h2 class="curriculum-section-title" style="color: #FFFFFF; margin-bottom: 16px; text-transform: uppercase;">Map Your Child's Academic Journey</h2>
      <p style="color: #E2E8F0; margin-bottom: 32px; max-width: 600px; margin-left: auto; margin-right: auto; font-size: 18px; line-height: 1.6;">
        Get in touch with our admissions coordinators to verify grade availability and structure personalized study paths.
      </p>
      <button onclick="openCallbackModal()" class="btn btn-primary" style="padding: 1.15rem 3.5rem; font-size: 1.1rem; border-radius: 4px;">Request Callback</button>
    </div>
  </section>

</div>

<?php
include_once dirname(__FILE__) . '/../includes/footer.php';
?>
