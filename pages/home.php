<?php
// Zuvio Global School - Homepage Template (Phase 5 Master Redesign)
require_once dirname(__FILE__) . '/../includes/db.php';
require_once dirname(__FILE__) . '/../includes/helper.php';

safe_session_start();

$form_status = 'idle';
$error_message = '';

// Handle Hero Side Enquiry Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_enquiry'])) {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        $form_status = 'error';
        $error_message = 'Security validation failed. Please refresh and try again.';
    } else {
        $parent_name = trim($_POST['parent_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $country = trim($_POST['country'] ?? 'India');
        $country_code = trim($_POST['country_code'] ?? '+91');
        $grade = trim($_POST['grade'] ?? '');
        $captcha_input = strtoupper(trim($_POST['captcha_input'] ?? ''));
        $captcha_expected = strtoupper(trim($_POST['captcha_expected'] ?? ''));
        
        if (empty($parent_name) || empty($phone) || empty($grade)) {
            $form_status = 'error';
            $error_message = 'Full Name, Mobile Number, and Class are required.';
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $form_status = 'error';
            $error_message = 'Please enter a valid email address.';
        } elseif (!empty($captcha_expected) && $captcha_input !== $captcha_expected) {
            $form_status = 'error';
            $error_message = 'Incorrect captcha code. Please try again.';
        } else {
            $formatted_phone = $country_code . ' ' . $phone;
            $notes_message = 'Country: ' . $country . ' | Submitted via Homepage Talk to an Admission Counselor form';

            // Extract sanitized marketing attribution
            $attr = extract_marketing_attribution_from_request();

            // Server-side duplicate debounce check (15 seconds)
            if (check_duplicate_enquiry_submission($email, $formatted_phone, 'Homepage Form', 15)) {
                $form_status = 'success';
            } else {
                $saved = false;
                if ($db) {
                    try {
                        $stmt = $db->prepare("
                            INSERT INTO `enquiries` (
                                `parent_name`, `student_name`, `grade`, `phone`, `email`, `message`, `source`, `status_id`,
                                `marketing_source`, `utm_source`, `utm_medium`, `utm_campaign`, `utm_content`, `utm_term`,
                                `gclid`, `fbclid`, `landing_page`, `referrer`, `first_touch`, `last_touch`
                            )
                            VALUES (?, ?, ?, ?, ?, ?, 'Homepage Form', 1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                        ");
                        $stmt->execute([
                            $parent_name,
                            $parent_name . ' (Student)',
                            $grade,
                            $formatted_phone,
                            $email,
                            $notes_message,
                            $attr['marketing_source'],
                            $attr['utm_source'],
                            $attr['utm_medium'],
                            $attr['utm_campaign'],
                            $attr['utm_content'],
                            $attr['utm_term'],
                            $attr['gclid'],
                            $attr['fbclid'],
                            $attr['landing_page'],
                            $attr['referrer'],
                            $attr['first_touch'],
                            $attr['last_touch']
                        ]);
                        $saved = true;
                        record_enquiry_submission($email, $formatted_phone, 'Homepage Form');
                    } catch (Exception $e) {
                        // Dual-schema compatibility: if unmigrated database schema, fallback to legacy schema
                        if (strpos($e->getMessage(), 'Unknown column') !== false || strpos($e->getMessage(), 'has no column named') !== false) {
                            try {
                                $stmt = $db->prepare("
                                    INSERT INTO `enquiries` (`parent_name`, `student_name`, `grade`, `phone`, `email`, `message`, `source`, `status_id`)
                                    VALUES (?, ?, ?, ?, ?, ?, 'Homepage Form', 1)
                                ");
                                $stmt->execute([
                                    $parent_name,
                                    $parent_name . ' (Student)',
                                    $grade,
                                    $formatted_phone,
                                    $email,
                                    $notes_message
                                ]);
                                $saved = true;
                                record_enquiry_submission($email, $formatted_phone, 'Homepage Form');
                            } catch (Exception $fallback_e) {
                                error_log("[Homepage Legacy Fallback Error] " . $fallback_e->getMessage());
                                $saved = false;
                            }
                        } else {
                            error_log("[Homepage Enquiry Error] " . $e->getMessage());
                            $saved = false;
                        }
                    }
                }

                if ($saved) {
                    $form_status = 'success';
                } else {
                    $form_status = 'error';
                    $error_message = 'Unable to submit your enquiry at this time. Please try again later or contact us directly.';
                }
            }
        }
    }
}

// 1. Fetch Hero Slides
$slides = [];
if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM `hero_slides` WHERE `is_active` = 1 ORDER BY `sort_order` ASC");
        $slides = $stmt->fetchAll();
    } catch (Exception $e) {}
}

if (empty($slides)) {
    $slides = [
        [
            'title' => 'A Future-Ready Online School',
            'subtitle' => 'ZUVIO GLOBAL SCHOOL',
            'description' => 'Academic excellence meets personalised online learning. We bring together CBSE alignment, Oxford thematic learning, and AI fluency for grades K to 12.',
            'primary_cta_text' => 'Enrol Now',
            'primary_cta_url' => '/admissions#enrol',
            'secondary_cta_text' => 'Download Brochure',
            'secondary_cta_url' => '/assets/content/Zuvio_Beyond_Activity_Brochure_Revised_Grades_12 copy.pdf',
            'image' => '/assets/images/homepage_hero_1.jpg',
            'video' => '/assets/images/01_Collaborative_Project_Learning.mp4',
            'media_type' => 'video'
        ],
        [
            'title' => 'Personalised Learning Paths',
            'subtitle' => 'ZUVIO GLOBAL SCHOOL',
            'description' => 'Every child learns differently. Our small-group live classrooms adapt to your child’s pace, strengths, and unique potential.',
            'primary_cta_text' => 'Our Curriculum',
            'primary_cta_url' => '/curriculum',
            'secondary_cta_text' => 'Take a Demo',
            'secondary_cta_url' => 'javascript:openCallbackModal()',
            'image' => '/assets/images/Hero image 2.png',
            'video' => '/assets/images/02_Online_Robotics_Learning.mp4',
            'media_type' => 'video'
        ],
        [
            'title' => 'Interactive STEM & Digital Learning',
            'subtitle' => 'ZUVIO GLOBAL SCHOOL',
            'description' => 'Interactive simulations, coding, AI awareness, and hands-on projects integrated into daily schooling.',
            'primary_cta_text' => 'Explore Academics',
            'primary_cta_url' => '/academics',
            'secondary_cta_text' => 'Enrol Now',
            'secondary_cta_url' => '/admissions#enrol',
            'image' => '/assets/images/Students learning in classroom.png',
            'video' => '/assets/images/03_Science_Experiment_Learning.mp4',
            'media_type' => 'video'
        ]
    ];
}

// Master Homepage CMS Store & Data Loader
$home_cms = get_json_setting('cms_homepage', []);

$sec_hero_form = $home_cms['hero_form'] ?? [
    'is_active' => 1,
    'badge' => 'Admissions 2026–27',
    'title' => 'Talk to an Admission Counselor',
    'subtitle' => 'Get immediate guidance on curriculum, timings, and personalized learning pathways.',
    'btn_text' => 'Request Academic Roadmap',
    'whatsapp_number' => '917827262956',
    'consent_note' => 'By submitting this form, you authorize Zuvio Global School to contact you via Email, SMS, Call & WhatsApp.'
];

$sec_about = $home_cms['about_zuvio'] ?? [
    'is_active' => 1,
    'badge' => 'Who Are We & Why Zuvio',
    'title' => 'About Zuvio',
    'lead_text' => 'Zuvio Global School is an online school built on one belief: education should adapt to the child, not the child to the system.',
    'body_text' => 'We bring together a structured, curriculum-aligned programme, caring teachers and thoughtful technology to create a flexible, personalised learning experience your child can access from anywhere. Different ways of learning. One community. Equal opportunities.',
    'highlight_text' => "That's what learning beyond boundaries means.",
    'cta_text' => 'Read Our Story →',
    'cta_url' => '/about',
    'image' => '/assets/images/Teacher interacting with students.webp',
    'image_title' => 'Learning Beyond Boundaries',
    'image_subtitle' => 'Personalised, 100% Live Online Schooling • Kindergarten to Grade 12'
];

$sec_choose = $home_cms['who_should_choose'] ?? [
    'is_active' => 1,
    'badge' => 'Tailored for Modern Learners',
    'title' => 'Who Should Choose Zuvio',
    'subtitle' => 'Zuvio is for families who want learning to fit their life — not their life to revolve around a timetable.',
    'cards' => [
        ['title' => 'Globally Mobile Families', 'desc' => 'Globally mobile families who move between cities or countries and want learning continuity without disruptions.'],
        ['title' => 'Homeschooling & Alternative Learners', 'desc' => 'Homeschooling & alternative-learning families who want structure with freedom and teacher guidance.'],
        ['title' => 'Young Athletes, Artists & Performers', 'desc' => 'Young athletes, artists & performers balancing demanding training and rehearsal schedules.'],
        ['title' => 'Children Who Thrive Online', 'desc' => 'Children who thrive online and learn best in a digital environment with modern interactive tools.'],
        ['title' => 'Personalised Approach Seekers', 'desc' => 'Learners who need a more personalised approach, pace or attention to reach their full potential.'],
        ['title' => 'Alternative Schooling Environment', 'desc' => "Children who need a different schooling environment when traditional school isn't the right fit."]
    ],
    'footer_note' => 'If you believe education should adapt to the child, Zuvio may be the right choice.',
    'cta_text' => 'Check Age & Grade Eligibility →',
    'cta_url' => '/admissions#eligibility'
];

$sec_curriculum = $home_cms['curriculum_pathways'] ?? [];

// Fallback Learning Journey Cards (Section 4 - 6 Stages)
$learning_journey_cards = (!empty($sec_curriculum['stages']) && is_array($sec_curriculum['stages']) && count($sec_curriculum['stages']) >= 6) ? $sec_curriculum['stages'] : [
    [
        'badge' => 'K–KG',
        'badge_text' => 'K–KG',
        'title' => 'Early Years · K–KG',
        'subtitle' => 'Explore • Play • Discover',
        'keywords' => 'Explore • Play • Discover',
        'tagline' => 'Explore • Play • Discover',
        'content' => "Learning through stories, play, music and hands-on activities\n• Early literacy, phonics and numeracy\n• Communication, creativity and social-emotional growth",
        'bullets' => "Learning through stories, play, music and hands-on activities\n• Early literacy, phonics and numeracy\n• Communication, creativity and social-emotional growth",
        'outcome' => 'Confidence, curiosity and strong foundations'
    ],
    [
        'badge' => 'Grades 1–2',
        'badge_text' => 'Grades 1–2',
        'title' => 'Foundation Stage · Grades 1–2',
        'subtitle' => 'Build • Question • Create',
        'keywords' => 'Build • Question • Create',
        'tagline' => 'Build • Question • Create',
        'content' => "Strengthening reading, writing and maths\n• Connecting classroom concepts to everyday life\n• Art, life skills and digital literacy",
        'bullets' => "Strengthening reading, writing and maths\n• Connecting classroom concepts to everyday life\n• Art, life skills and digital literacy",
        'outcome' => 'Numeracy, communication and independent thinking'
    ],
    [
        'badge' => 'Grades 3–5',
        'badge_text' => 'Grades 3–5',
        'title' => 'Preparatory Stage · Grades 3–5',
        'subtitle' => 'Understand • Apply • Collaborate',
        'keywords' => 'Understand • Apply • Collaborate',
        'tagline' => 'Understand • Apply • Collaborate',
        'content' => "Interdisciplinary, application-led learning\n• Science, coding and computational thinking\n• Communication, financial awareness and creativity",
        'bullets' => "Interdisciplinary, application-led learning\n• Science, coding and computational thinking\n• Communication, financial awareness and creativity",
        'outcome' => 'Conceptual understanding, research and digital fluency'
    ],
    [
        'badge' => 'Grades 6–8',
        'badge_text' => 'Grades 6–8',
        'title' => 'Middle School · Grades 6–8',
        'subtitle' => 'Think • Apply • Innovate',
        'keywords' => 'Think • Apply • Innovate',
        'tagline' => 'Think • Apply • Innovate',
        'content' => "Deeper analysis, research and discussion\n• Coding & AI awareness, entrepreneurship, design thinking\n• Leadership, global citizenship and career exploration",
        'bullets' => "Deeper analysis, research and discussion\n• Coding & AI awareness, entrepreneurship, design thinking\n• Leadership, global citizenship and career exploration",
        'outcome' => 'Critical thinking, independence and real-world readiness'
    ],
    [
        'badge' => 'Grades 9–10',
        'badge_text' => 'GRADES 9–10',
        'title' => 'Secondary Stage · Grades 9–10',
        'subtitle' => 'Analyse • Apply • Prepare',
        'keywords' => 'Analyse • Apply • Prepare',
        'tagline' => 'Analyse • Apply • Prepare',
        'description' => 'Build deeper subject understanding and a strong foundation for senior secondary learning.',
        'content' => "Build deeper subject understanding and a strong foundation for senior secondary learning.\n• Concept clarity, analytical thinking and practical application\n• Guided revision, structured practice and assessment readiness\n• Independent study habits, problem-solving and career exploration",
        'bullets' => "Build deeper subject understanding and a strong foundation for senior secondary learning.\n• Concept clarity, analytical thinking and practical application\n• Guided revision, structured practice and assessment readiness\n• Independent study habits, problem-solving and career exploration",
        'outcome' => 'Confident learners prepared for academic progression and board-level study.'
    ],
    [
        'badge' => 'Grades 11–12',
        'badge_text' => 'GRADES 11–12',
        'title' => 'Senior Secondary · Grades 11–12',
        'subtitle' => 'Specialise • Aspire • Achieve',
        'keywords' => 'Specialise • Aspire • Achieve',
        'tagline' => 'Specialise • Aspire • Achieve',
        'description' => 'Deepen subject knowledge and prepare for the transition from school to higher education.',
        'content' => "Deepen subject knowledge and prepare for the transition from school to higher education.\n• Subject-focused learning, research and critical thinking\n• Academic writing, practical application and examination readiness\n• Informed study choices, self-directed learning and career awareness",
        'bullets' => "Deepen subject knowledge and prepare for the transition from school to higher education.\n• Subject-focused learning, research and critical thinking\n• Academic writing, practical application and examination readiness\n• Informed study choices, self-directed learning and career awareness",
        'outcome' => 'Independent learners ready to pursue higher education and future ambitions.'
    ]
];

$sec_curriculum = array_merge([
    'is_active' => 1,
    'badge' => 'Curriculum Pathways',
    'title' => 'A Future-Ready Learning Journey — Kindergarten to Grade 12',
    'subtitle' => 'Mapped to CBSE, NEP 2020 and NCF — strong academic foundations blended with creativity, communication, digital fluency and real-world learning.',
    'stages' => $learning_journey_cards,
    'footer_tagline' => 'Strong Foundations. Future Skills. Learning Without Boundaries.',
    'cta_text' => 'Explore the Full Curriculum →',
    'cta_url' => '/curriculum'
], $sec_curriculum);
$sec_curriculum['stages'] = $learning_journey_cards;

// Fallback Learning Framework Items (Section 5)
$framework_items = [
    ['badge' => 'Step 01', 'badge_text' => 'Step 01', 'title' => 'Know', 'subtitle' => 'Foundation', 'content' => 'Build the foundation of essential concepts and ideas', 'desc' => 'Build the foundation of essential concepts and ideas'],
    ['badge' => 'Step 02', 'badge_text' => 'Step 02', 'title' => 'Think', 'subtitle' => 'Analysis & Reason', 'content' => 'Question, analyse, reason and solve', 'desc' => 'Question, analyse, reason and solve'],
    ['badge' => 'Step 03', 'badge_text' => 'Step 03', 'title' => 'Create', 'subtitle' => 'Design & Innovation', 'content' => 'Imagine, experiment, design and innovate', 'desc' => 'Imagine, experiment, design and innovate'],
    ['badge' => 'Step 04', 'badge_text' => 'Step 04', 'title' => 'Connect', 'subtitle' => 'Collaboration', 'content' => 'Communicate, collaborate and understand other perspectives', 'desc' => 'Communicate, collaborate and understand other perspectives'],
    ['badge' => 'Step 05', 'badge_text' => 'Step 05', 'title' => 'Apply', 'subtitle' => 'Real-World Doing', 'content' => 'Use knowledge confidently in projects and real life', 'desc' => 'Use knowledge confidently in projects and real life']
];

$sec_framework = $home_cms['learning_framework'] ?? [
    'is_active' => 1,
    'badge' => 'Core Methodology',
    'title' => 'The Zuvio Learning Framework',
    'subtitle' => 'From Knowing to Doing',
    'steps' => $framework_items,
    'ribbon_text' => 'Knowledge → Understanding → Application → Innovation'
];

// Fallback Beyond Textbook Cards (Section 6)
$beyond_textbook_items = [
    ['title' => 'Projects & Experiments', 'subtitle' => 'Hands-On Discovery', 'content' => 'learning by doing, testing and discovering', 'desc' => 'learning by doing, testing and discovering'],
    ['title' => 'Technology & Digital Learning', 'subtitle' => 'Future-Ready', 'content' => 'used creatively and responsibly', 'desc' => 'used creatively and responsibly'],
    ['title' => 'Communication & Collaboration', 'subtitle' => 'Global Teamwork', 'content' => 'presentations, teamwork, global interaction', 'desc' => 'presentations, teamwork, global interaction'],
    ['title' => 'Life Skills', 'subtitle' => 'Real-World Readiness', 'content' => 'decision-making, independence and financial awareness', 'desc' => 'decision-making, independence and financial awareness'],
    ['title' => 'Creativity & Innovation', 'subtitle' => 'Art & Coding', 'content' => 'art, coding and design thinking', 'desc' => 'art, coding and design thinking'],
    ['title' => 'Global Exposure', 'subtitle' => 'Beyond Boundaries', 'content' => 'cultures and ideas beyond boundaries', 'desc' => 'cultures and ideas beyond boundaries']
];

$sec_beyond = $home_cms['beyond_textbook'] ?? [
    'is_active' => 1,
    'badge' => 'Real-World Classrooms',
    'title' => 'Learning Beyond the Textbook',
    'subtitle' => 'Because the world is the real classroom.',
    'items' => $beyond_textbook_items
];

$sec_diff = $home_cms['why_different'] ?? [
    'is_active' => 1,
    'badge' => 'The Zuvio Edge',
    'title' => 'What Makes Zuvio Different',
    'pillars' => [
        ['title' => 'Assessment for Growth', 'desc' => 'We measure progress and skills, not just marks — providing regular, meaningful qualitative insights and developmental analytics for parents.'],
        ['title' => 'Personalised Learning', 'desc' => 'Live teacher guidance, adaptive digital tools and targeted academic support that continuously adapt to each child’s pace and individual learning needs.'],
        ['title' => 'Zuvio Beyond', 'desc' => 'Rich co-curricular clubs, AI/coding modules, sports association, enrichment electives, and extra academic support matched to your child’s passions.']
    ],
    'graduate_badge' => 'Graduate Profile',
    'graduate_title' => 'The Zuvio Graduate — by the end of Grade 12',
    'graduate_pills' => 'Academically Strong, Curious, Confident & Articulate, Creative, Digitally Fluent, Collaborative, Independent, Globally Aware, Future-Ready',
    'graduate_quote' => 'Not just ready for the next grade — ready to learn, adapt and grow in a changing world.'
];

// Fallback Inclusivity Statements (Section 8)
$inclusivity_items = [
    ['title' => 'Inclusive by Design', 'content' => 'Learning built around how your child learns — not the other way round.', 'desc' => 'Learning built around how your child learns — not the other way round.'],
    ['title' => 'Learn From Anywhere', 'content' => 'A complete school experience that moves with your family, across cities or countries.', 'desc' => 'A complete school experience that moves with your family, across cities or countries.'],
    ['title' => 'Personalised Attention', 'content' => 'Teacher-led, small-group classes where every child is known, seen and supported.', 'desc' => 'Teacher-led, small-group classes where every child is known, seen and supported.'],
    ['title' => 'Flexible Pacing', 'content' => 'Space to move ahead, slow down or revisit — without the pressure to keep up.', 'desc' => 'Space to move ahead, slow down or revisit — without the pressure to keep up.'],
    ['title' => 'Beyond Academics', 'content' => 'Confidence, communication, creativity and life skills — not just examination marks.', 'desc' => 'Confidence, communication, creativity and life skills — not just examination marks.'],
    ['title' => 'Special Educator Support', 'content' => 'A qualified Special Educator and personalised plans for diverse learning needs.', 'desc' => 'A qualified Special Educator and personalised plans for diverse learning needs.']
];

$sec_inc = $home_cms['inclusivity'] ?? [
    'is_active' => 1,
    'badge' => 'Equal Opportunities For Every Child',
    'title' => 'Inclusivity & Beyond',
    'subtitle' => 'Every Child. Every Mind. Every Possibility.',
    'items' => $inclusivity_items,
    'cocurricular_title' => 'Zuvio Beyond Co-Curricular Programmes',
    'cocurricular_subtitle' => 'Empowering skills in tech, innovation, logic, performing arts, and financial literacy.',
    'cocurricular_cta' => 'View All Beyond Programmes →',
    'cocurricular_url' => '/beyond'
];

$sec_stats = $home_cms['statistics'] ?? [
    'is_active' => 1,
    'stats' => [
        ['val' => 'KG to 12th', 'label' => 'Grade Spectrum'],
        ['val' => '15:1', 'label' => 'Max Cohort Ratio'],
        ['val' => '100%', 'label' => 'Live Online Schooling'],
        ['val' => 'CBSE', 'label' => '& NEP 2020 Aligned'],
        ['val' => '6', 'label' => 'Beyond Textbook Domains']
    ]
];

$sec_acc = $home_cms['accreditations_preview'] ?? [
    'is_active' => 1,
    'badge' => 'Global Quality Partnerships',
    'title' => 'Affiliations & Accreditations',
    'subtitle' => 'Recognised and benchmarked globally for quality assurance and sports excellence.'
];

$sec_test = $home_cms['testimonials_preview'] ?? [
    'is_active' => 1,
    'badge' => 'Parent Perspectives',
    'title' => 'Parent Testimonials & Reviews',
    'subtitle' => 'Hear directly from families flourishing in our online learning community.'
];

$sec_news = $home_cms['news_blogs_preview'] ?? [
    'is_active' => 1,
    'badge' => 'Stay Informed',
    'title' => 'News, Updates & Recognition'
];

$sec_feat = $home_cms['featured_in'] ?? [
    'is_active' => 1,
    'badge' => 'Media Recognition',
    'title' => 'Featured In',
    'subtitle' => 'Zuvio Global School highlighted in leading educational publications for pioneering future-skills homeschooling.',
    'publications' => 'Education World, EdTech Review, The Hindu Education, Brainfeed Magazine, Indian Express, Hindustan Times'
];

$sec_founder = $home_cms['founder_message'] ?? [
    'is_active' => 1,
    'portrait' => '/assets/images/Profile_Images/Pragya_Professional_Profile.webp',
    'author_name' => 'Founder',
    'author_title' => 'Zuvio Global School',
    'badge' => "Founder's Message",
    'heading' => 'Learning Without Boundaries. Growing With Purpose.',
    'salutation' => 'Dear Parents, Students and Members of the Zuvio Community,',
    'p1' => 'Education today must prepare children not only for examinations, but for a world that is constantly evolving.',
    'p2' => 'At Zuvio Global School, we believe that meaningful learning is not defined by the walls of a classroom. It is defined by curiosity, connection, opportunity and the confidence to explore beyond what is already known.',
    'p3' => 'Our vision is to create a 100% online, future-ready learning environment where every child has the opportunity to learn beyond geographical boundaries while receiving the guidance, structure and personal attention needed to thrive.',
    'p4' => 'Our aspiration is simple yet powerful: to nurture confident learners, independent thinkers, compassionate individuals and responsible global citizens who are prepared not just for the next grade, but for the world ahead.',
    'cta_text' => 'Read Full Message →',
    'cta_url' => '/founder-message'
];

$sec_faq = $home_cms['faq_preview'] ?? [
    'is_active' => 1,
    'badge' => 'Got Questions?',
    'title' => 'Parent FAQ — Online Schooling',
    'subtitle' => 'A quick guide for parents to understand Zuvio’s online schooling model, curriculum, assessments, communication and student support.'
];

$sec_cta = $home_cms['final_cta'] ?? [
    'is_active' => 1,
    'badge' => 'Start Your Journey',
    'title' => 'Ready to Experience Zuvio?',
    'subtitle' => 'Connect with our academic team today to discuss an age-appropriate learning timeline and personalized curriculum roadmap for your child.',
    'primary_btn_text' => 'Begin Your Journey',
    'primary_btn_url' => '/admissions#enrol',
    'secondary_btn_text' => 'Book a Free Demo',
    'secondary_btn_action' => 'javascript:openCallbackModal()'
];

// 4. Fetch Accreditations (Section 15)
$accreditations = [];
if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM `accreditations` WHERE `is_active` = 1 ORDER BY `sort_order` ASC");
        $accreditations = $stmt->fetchAll();
    } catch (Exception $e) {}
}
if (empty($accreditations)) {
    $accreditations = [
        [
            'name' => 'ISSO — International Schools Sports Organisation',
            'subtitle' => 'Building Champions Beyond the Classroom',
            'description' => 'Through its association with ISSO, Zuvio aims to provide learners access to a structured school-sports ecosystem that promotes competition, teamwork, discipline, resilience and sporting excellence. ISSO connects international-curriculum schools and student-athletes through organised multi-sport opportunities and competitive pathways.',
            'logo' => '/assets/images/isso-logo.png',
            'certificate_url' => 'https://www.issosports.org/'
        ],
        [
            'name' => 'IAO — International Accreditation Organization',
            'subtitle' => 'Committed to Global Quality Standards',
            'description' => 'Zuvio’s association with IAO reflects our focus on quality, continuous improvement and internationally benchmarked educational practices. IAO provides quality-assurance and accreditation services to educational institutions, including online and distance-learning providers.',
            'logo' => '/assets/images/iao-logo.png',
            'certificate_url' => 'https://www.iao.org/India-Delhi/Zuvio-Global-School'
        ],
        [
            'name' => 'Oxford Quality',
            'subtitle' => 'Powered by the Excellence of Oxford University Press',
            'description' => 'As part of the Oxford Quality community, Zuvio strengthens learning through high-quality educational resources, teacher professional development and globally connected learning opportunities. Oxford Quality is an Oxford University Press programme designed to support institutions committed to continuously developing their teaching, learning methods and resources.',
            'logo' => '/assets/images/oxford-logo.png',
            'certificate_url' => 'https://india.oup.com/'
        ]
    ];
}

// 5. Fetch Parent Testimonials (Section 16)
$testimonials = [];
if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM `testimonials` WHERE `is_active` = 1 ORDER BY `sort_order` ASC");
        $testimonials = $stmt->fetchAll();
    } catch (Exception $e) {}
}
if (empty($testimonials)) {
    $testimonials = [
        [
            'parent_name' => 'Priya & Rajesh Sharma',
            'child_info' => 'Parents of Aarav (Grade 4)',
            'review_text' => 'Transitioning to Zuvio Global School was the best decision for our son. The live teachers are incredibly engaging, and the Oxford theme-based curriculum connects concepts in a way that actually makes sense to him. He loves waking up for his classes!',
            'rating' => 5
        ],
        [
            'parent_name' => 'Dr. Anandita Sen',
            'child_info' => 'Mother of Rhea (Grade 7)',
            'review_text' => 'As a family that frequently relocates between cities, Zuvio gave us uninterrupted, high-quality schooling. The coding, AI integration, and project-based approach ensure she stays far ahead of traditional schooling standards.',
            'rating' => 5
        ],
        [
            'parent_name' => 'Kavita & Vikram Mehta',
            'child_info' => 'Parents of Kabir (Kindergarten)',
            'review_text' => 'The Early Years programme is simply fantastic. The teachers use stories, music, and interactive activities that keep our 5-year-old engaged without excessive screen fatigue. Highly recommended for alternative learning!',
            'rating' => 5
        ]
    ];
}

// 6. Fetch Parent FAQs (Section 20 - All 18 Questions from PDF)
$faqs = [];
if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM `faqs` WHERE `is_active` = 1 ORDER BY `sort_order` ASC");
        $faqs = $stmt->fetchAll();
    } catch (Exception $e) {}
}
if (empty($faqs)) {
    $faqs = [
        ['id' => 1, 'question' => 'What are the timings of online classes?', 'answer' => "Zuvio follows age-appropriate class durations. Classes are scheduled within the 9:00 AM-1:00 PM window, depending on the grade.\n\nPre-Primary: approximately 2 hours\nPrimary: approximately 2.5 hours\nMiddle School: approximately 3 hours\n\nThe timetable includes suitable breaks, interactive activities and a balanced mix of teacher-led and student-led learning."],
        ['id' => 2, 'question' => 'How does online schooling work at Zuvio?', 'answer' => "Zuvio Global School is a 100% online school where students attend structured live classes with teachers from home. Students follow a planned timetable and academic calendar and receive learning resources, assignments, projects, assessments and teacher support through the school's digital learning ecosystem."],
        ['id' => 3, 'question' => 'Is the Zuvio curriculum CBSE-mapped?', 'answer' => "Yes. Zuvio's academic curriculum is mapped to CBSE learning outcomes and designed with reference to NEP 2020 and NCF guidelines. This supports grade-appropriate concepts, competencies and structured academic progression."],
        ['id' => 4, 'question' => 'What is the Oxford theme-based curriculum approach?', 'answer' => "Zuvio incorporates an Oxford-based thematic learning approach, where concepts are connected through meaningful themes instead of always being taught as isolated topics. A theme can bring together language, environmental studies, creativity, research, communication and real-world applications, helping children understand connections across subjects."],
        ['id' => 5, 'question' => 'What is Project-Based Learning?', 'answer' => "Project-Based Learning allows students to learn by doing. Students explore a question, challenge or real-life topic and create a project, presentation, model, report or solution. This helps develop critical thinking, creativity, communication, research, collaboration and problem-solving skills."],
        ['id' => 6, 'question' => 'How is Artificial Intelligence integrated into the curriculum?', 'answer' => "AI learning is introduced in an age-appropriate manner as part of Zuvio's future-ready learning approach. Students gradually learn AI concepts, responsible use of technology, problem-solving and practical applications. Zuvio's AI learning approach uses IBM-supported/certified learning resources and frameworks, subject to the applicable programme and certification requirements."],
        ['id' => 7, 'question' => 'How are examinations and assessments conducted?', 'answer' => "Assessment includes formative assessments, projects, assignments, class participation, portfolios and summative assessments. Formal assessments are conducted online according to school examination guidelines. For Nursery-UKG, assessment is primarily activity- and observation-based rather than dependent on formal written examinations. Parents receive regular feedback and progress reports."],
        ['id' => 8, 'question' => 'Can parents speak directly with teachers?', 'answer' => "Yes. Parents can communicate with teachers and the academic team through WhatsApp groups, email, scheduled virtual meetings and Parent-Teacher Meetings (PTMs), depending on the requirement."],
        ['id' => 9, 'question' => 'What is NIOS, and how does it relate to online schooling?', 'answer' => "The National Institute of Open Schooling (NIOS) provides recognised open-schooling pathways in India. Where applicable, families seeking a formal open-schooling certification pathway can explore NIOS according to its prevailing eligibility, registration and examination requirements.\n\nImportant: NIOS and a CBSE-mapped curriculum are not the same. Curriculum mapping describes what and how a student learns, while NIOS is an examination/certification pathway."],
        ['id' => 10, 'question' => 'Can my child move back to an offline school later?', 'answer' => "Yes, students can transition from online learning to an offline school. Admission is governed by the receiving school's admission policy, documentation, grade-level requirements and applicable board/regulatory rules. Zuvio can support parents with relevant academic records and progress documentation."],
        ['id' => 11, 'question' => 'Are co-curricular activities included in online schooling?', 'answer' => "Yes. Co-curricular learning is planned in sync with the academic curriculum. Activities may include art, communication, storytelling, STEM, innovation, digital skills, presentations, competitions, projects and other age-appropriate enrichment experiences. The aim is to support academic, creative, social and emotional development."],
        ['id' => 12, 'question' => 'Will children get enough interaction in an online school?', 'answer' => "Yes. Live classes can include discussions, quizzes, presentations, show-and-tell, collaborative activities, projects, peer interaction and teacher questioning. Students are encouraged to actively participate rather than simply watch a screen."],
        ['id' => 13, 'question' => 'How is student progress monitored?', 'answer' => "Teachers monitor progress through classroom participation, assignments, projects, quizzes, assessments and portfolios. Regular reviews help identify learning gaps and determine where additional academic support may be required."],
        ['id' => 14, 'question' => 'What happens if my child is struggling with a concept?', 'answer' => "Teachers can identify learning gaps through continuous assessment and classroom interaction. Students may receive additional clarification, practice material and academic support according to their learning needs."],
        ['id' => 15, 'question' => 'How much screen time will my child have?', 'answer' => "Zuvio follows grade-appropriate live-class durations. Online lessons are complemented by offline activities such as reading, writing, worksheets, projects, art, research, experiments and hands-on learning. The objective is not to keep children continuously in front of a screen."],
        ['id' => 16, 'question' => 'Is online schooling suitable for children living outside India?', 'answer' => "Online schooling can be particularly useful for NRI and internationally mobile families seeking continuity in learning while living abroad or moving between countries. Families should separately check compulsory-schooling and recognition requirements applicable in their country of residence."],
        ['id' => 17, 'question' => 'What support is provided to students joining in Term 2?', 'answer' => "Students joining mid-session can undergo a baseline/diagnostic assessment to understand their current learning level. Teachers can then identify gaps and provide a bridge learning plan to support a smooth transition into the ongoing curriculum."],
        ['id' => 18, 'question' => 'What makes Zuvio\'s online learning approach different?', 'answer' => "Zuvio combines structured academics, CBSE-mapped learning, thematic learning, project-based education, AI and digital skills, experiential learning, co-curricular activities and regular parent-teacher interaction in a flexible online environment. The focus is on developing confident, independent and future-ready learners.\n\nNote: Programme, curriculum, certification, examination and progression details are subject to applicable school policies and external provider/regulatory requirements. Partnership and certification references should be read according to the specific programme applicable to the learner."]
    ];
}

// 7. Fetch Published Blogs / News (Section 17)
$posts = [];
if ($db) {
    try {
        $stmt = $db->query("
            SELECT b.*, c.name as category_name 
            FROM `blogs` b 
            LEFT JOIN `blog_categories` c ON c.id = b.category_id 
            WHERE b.status = 'published' 
            ORDER BY b.publish_date DESC LIMIT 3
        ");
        $posts = $stmt->fetchAll();
    } catch (Exception $e) {}
}
if (empty($posts)) {
    $posts = [
        [
            'title' => 'How Oxford Thematic Learning Sparks Curiosity in Early Learners',
            'category_name' => 'Pedagogy & Curriculum',
            'excerpt' => 'Connecting math, language, and real-world science through meaningful monthly themes helps children synthesize ideas naturally.',
            'featured_image' => '/assets/images/homepage_hero_1.jpg',
            'slug' => 'oxford-thematic-learning-early-years'
        ],
        [
            'title' => 'Artificial Intelligence & Future Skills for Primary School Students',
            'category_name' => 'Technology & AI',
            'excerpt' => 'Introducing prompt engineering, algorithmic thinking, and ethical tech literacy in age-appropriate modules.',
            'featured_image' => '/assets/images/Hero image 2.png',
            'slug' => 'ai-future-skills-primary-school'
        ],
        [
            'title' => 'Zuvio Recognised for Excellence in Digital Homeschooling 2026',
            'category_name' => 'Awards & Recognition',
            'excerpt' => 'Celebrating global benchmarked standards, teacher mentorship, and our student-centric online learning model.',
            'featured_image' => '/assets/images/Students learning in classroom.png',
            'slug' => 'zuvio-recognised-excellence-digital-schooling'
        ]
    ];
}

// Header inclusion with approved SEO metadata (Devlofox audit + verified claims)
$page_slug = 'home';
$seo = array_merge(get_page_seo('home'), [
    'seo_title' => 'Zuvio Global School | Live Online CBSE-Mapped School India',
    'meta_description' => 'Live interactive K-12 online schooling mapped to CBSE & NEP 2020. IAO accredited, Oxford Quality partner, 15:1 small batches & SEN support. Book a free demo.',
    'og_title' => 'Zuvio Global School | Live Online CBSE-Mapped School India',
    'og_description' => 'Live interactive K-12 online schooling mapped to CBSE & NEP 2020. IAO accredited, Oxford Quality partner, 15:1 small batches & SEN support. Book a free demo.',
    'canonical_url' => 'https://zuvioglobalschool.com/'
]);
include_once dirname(__FILE__) . '/../includes/header.php';
?>

<!-- ========================================================================
     SECTIONS 4 & 5: HERO CAROUSEL + SIDE ENQUIRY FORM + PRIMARY CTAS
     ======================================================================== -->
<!-- ========================================================================
     SECTIONS 1: HERO CAROUSEL + SIDE ENQUIRY FORM
     ======================================================================== -->
<?php 
$show_hero_form = (!isset($sec_hero_form['is_active']) || !empty($sec_hero_form['is_active'])) && empty($sec_hero_form['is_removed']);
?>
<main id="main-content">
<section class="hero-wrapper">
  <div class="container hero-stage">
    <h1 style="font-family: var(--font-primary); font-size: clamp(1.25rem, 2.2vw, 1.75rem); color: var(--color-navy-dark); font-weight: 700; line-height: 1.25; margin: 0 0 0.85rem 0; letter-spacing: -0.01em;">
        100% Live Online School in India — Personalised Learning Beyond Boundaries
      </h1>
    <div class="hero-stage-grid" style="<?php echo !$show_hero_form ? 'grid-template-columns: 1fr;' : ''; ?>">
      
      <!-- Left Column: Full-Width Image Banner Carousel (Dynamic DB Slides + Fallback) -->
      <?php 
      $hero_banner_items = [];
      if (!empty($slides)) {
          foreach ($slides as $s) {
              $img = $s['image'] ?: '/assets/images/zuvio_hero_banner_1.png';
              $webp = preg_replace('/\.(png|jpe?g)$/i', '.webp', $img);
              $webp_exists = file_exists(dirname(__FILE__) . '/../' . ltrim($webp, '/'));
              $hero_banner_items[] = [
                  'image' => $img,
                  'webp' => $webp_exists ? $webp : $img,
                  'alt' => $s['title'] ?: 'Zuvio Global School Banner'
              ];
          }
      }
      if (empty($hero_banner_items)) {
          $hero_banner_items = [
              ['image' => '/assets/images/zuvio_hero_banner_1.png', 'webp' => '/assets/images/zuvio_hero_banner_1.webp', 'alt' => 'Zuvio Global Standard Learning Banner'],
              ['image' => '/assets/images/zuvio_hero_banner_2.png', 'webp' => '/assets/images/zuvio_hero_banner_2.webp', 'alt' => 'Zuvio Personalised Pathways Banner'],
              ['image' => '/assets/images/zuvio_hero_banner_3.png', 'webp' => '/assets/images/zuvio_hero_banner_3.webp', 'alt' => 'Zuvio Science and AI Labs Banner']
          ];
      }
      ?>
      <div class="hero-banner-image-wrapper" id="heroBannerImageCarousel" style="<?php echo !$show_hero_form ? 'width: 100%;' : ''; ?>">
        <div class="hero-banner-slides-track">
          <?php foreach ($hero_banner_items as $idx => $item): ?>
            <div class="hero-banner-image-slide <?php echo $idx === 0 ? 'active' : ''; ?>">
              <picture>
                <source srcset="<?php echo h(str_replace(' ', '%20', $item['webp'])); ?>" type="image/webp">
                <img src="<?php echo h($item['image']); ?>" alt="<?php echo h($item['alt']); ?>" class="hero-banner-img" width="1400" height="680"<?php echo $idx === 0 ? ' fetchpriority="high" decoding="async"' : ' loading="lazy" decoding="async"'; ?>>
              </picture>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Floating Carousel Navigation Controls -->
        <button type="button" class="banner-img-arrow prev" onclick="changeImageBanner(-1)" aria-label="Previous Slide">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"></path></svg>
        </button>
        <button type="button" class="banner-img-arrow next" onclick="changeImageBanner(1)" aria-label="Next Slide">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"></path></svg>
        </button>

        <!-- Dots -->
        <div class="banner-img-dots">
          <?php foreach ($hero_banner_items as $idx => $item): ?>
            <button type="button" class="banner-img-dot <?php echo $idx === 0 ? 'active' : ''; ?>" onclick="setImageBanner(<?php echo $idx; ?>)" aria-label="Slide <?php echo $idx + 1; ?>: <?php echo h($item['alt']); ?>"></button>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Right Column: Standalone "TALK TO AN ADMISSION COUNSELOR" Form -->
      <?php if ($show_hero_form): ?>
      <div class="hero-enquiry-card">
        <h3 class="counsellor-card-title"><?php echo h($sec_hero_form['title'] ?? 'TALK TO AN ADMISSION COUNSELOR'); ?></h3>
        <div class="counsellor-card-sub"><?php echo h($sec_hero_form['subtitle'] ?? 'Enquire now'); ?></div>

        <?php if ($form_status === 'success'): ?>
          <div style="background-color: #DEF7EC; border: 1px solid #31C48D; padding: 1.5rem; border-radius: 8px; text-align: center;">
            <svg style="width: 40px; height: 40px; color: #0E9F6E; margin: 0 auto 0.75rem auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <h4 style="color: #03543F; font-size: 1.15rem; margin-bottom: 0.35rem; font-weight: 700;">Enquiry Received</h4>
            <p style="color: #046C4E; font-size: 0.85rem;">Thank you. Our admission counselor will get in touch with you shortly.</p>
          </div>
        <?php else: ?>
          <form method="POST" action="" id="heroCounsellorForm">
            <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
            <input type="hidden" name="submit_enquiry" value="1">

            <?php if ($form_status === 'error'): ?>
              <div style="background-color: #FDE8E8; border: 1px solid #F98080; padding: 0.65rem; border-radius: 6px; color: #9B1C1C; font-size: 0.8rem; margin-bottom: 0.85rem;">
                <?php echo h($error_message); ?>
              </div>
            <?php endif; ?>

            <div class="counsellor-field-group">
              <label for="hero_parent_name" class="visually-hidden">Parent Full Name</label>
              <input type="text" id="hero_parent_name" name="parent_name" placeholder="Enter Full Name*" required class="counsellor-input" value="<?php echo h($_POST['parent_name'] ?? ''); ?>">
            </div>

            <div class="counsellor-phone-group">
              <div class="counsellor-phone-prefix">
                <span style="font-size: 1.1rem; line-height: 1;">🇮🇳</span>
                <span>+91</span>
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"></path></svg>
                <input type="hidden" name="country_code" value="+91">
              </div>
              <label for="hero_phone" class="visually-hidden">Mobile Number</label>
              <input type="tel" id="hero_phone" name="phone" placeholder="Enter Mobile No.*" required class="counsellor-input counsellor-phone-input" value="<?php echo h($_POST['phone'] ?? ''); ?>">
            </div>

            <div class="counsellor-field-group">
              <label for="hero_email" class="visually-hidden">Email ID (Optional)</label>
              <input type="email" id="hero_email" name="email" placeholder="Enter Email Id (Optional)" class="counsellor-input" value="<?php echo h($_POST['email'] ?? ''); ?>">
            </div>

            <div class="counsellor-field-group">
              <label for="hero_country" class="visually-hidden">Select Country</label>
              <select name="country" id="hero_country" class="counsellor-input counsellor-select">
                <option value="">Select Country</option>
                <option value="India" selected>India</option>
                <option value="United Arab Emirates">United Arab Emirates</option>
                <option value="United States">United States</option>
                <option value="United Kingdom">United Kingdom</option>
                <option value="Singapore">Singapore</option>
                <option value="Canada">Canada</option>
                <option value="Australia">Australia</option>
                <option value="Other">Other</option>
              </select>
            </div>

            <div class="counsellor-field-group">
              <label for="hero_grade" class="visually-hidden">Select Class Opting For</label>
              <select name="grade" id="hero_grade" required class="counsellor-input counsellor-select">
                <option value="">Select Class Opting For*</option>
                <option value="Early Years (K-KG)">Early Years (K–KG)</option>
                <option value="Foundation Stage (Grades 1-2)">Foundation Stage (Grades 1–2)</option>
                <option value="Preparatory Stage (Grades 3-5)">Preparatory Stage (Grades 3–5)</option>
                <option value="Middle School (Grades 6-8)">Middle School (Grades 6–8)</option>
                <option value="Secondary School (Grades 9-12)">Secondary School (Grades 9–12)</option>
              </select>
            </div>

            <div class="counsellor-captcha-group">
              <div class="counsellor-captcha-code" id="heroCaptchaCode">ZP9O</div>
              <button type="button" class="counsellor-captcha-refresh" onclick="refreshHeroCaptcha()" title="Refresh Captcha" aria-label="Refresh Captcha">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M23 4v6h-6"></path><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
              </button>
              <input type="hidden" name="captcha_expected" id="heroCaptchaExpected" value="ZP9O">
              <label for="hero_captcha" class="visually-hidden">Enter Captcha</label>
              <input type="text" id="hero_captcha" name="captcha_input" placeholder="Enter Text*" required class="counsellor-input counsellor-captcha-input">
            </div>

            <label class="counsellor-consent-label" for="hero_consent">
              <input type="checkbox" id="hero_consent" name="consent" required>
              <span><?php echo h($sec_hero_form['consent_note'] ?? 'I authorize Zuvio Global School and its representatives to contact me with updates/notifications via Email, SMS, WhatsApp and Voice Call. This consent overrides DND registration.'); ?></span>
            </label>

            <button type="submit" class="btn-counsellor-submit">
              <?php echo h($sec_hero_form['btn_text'] ?? 'SUBMIT'); ?>
            </button>
          </form>
        <?php endif; ?>
      </div>
      <?php endif; ?>

    </div>
  </div>
</section>

<!-- ========================================================================
     SECTION 2: ABOUT ZUVIO (HOMEPAGE SHORT FORM WITH SUPPORTING GRAPHIC)
     ======================================================================== -->
<?php if ((!isset($sec_about['is_active']) || !empty($sec_about['is_active'])) && empty($sec_about['is_removed'])): ?>
<section class="section" style="background-color: #FFFFFF; border-bottom: 1px solid var(--color-border);">
  <div class="container" style="max-width: 1140px;">
    <div class="text-center" style="margin-bottom: 2.5rem;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_about['badge'] ?? 'Who Are We & Why Zuvio'); ?></span>
      <h2 style="font-size: 2.5rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);"><?php echo h($sec_about['title'] ?? 'About Zuvio'); ?></h2>
      <div style="width: 60px; height: 3px; background-color: var(--color-gold); margin: 1rem auto 0 auto;"></div>
    </div>

    <div class="about-zuvio-grid" style="display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 2.5rem; align-items: center;">
      <!-- Content Box -->
      <div class="about-zuvio-card" style="background-color: var(--pastel-blue); border-radius: var(--radius-lg); padding: 2.75rem 2.25rem; border: 1.5px solid rgba(10, 137, 152, 0.2); box-shadow: var(--shadow-sm);">
        <p style="font-size: 1.22rem; font-weight: 600; color: var(--color-navy); line-height: 1.7; margin-bottom: 1.5rem; font-family: var(--font-secondary);">
          <?php echo nl2br(h($sec_about['lead_text'] ?? 'Zuvio Global School is an online school built on one belief: education should adapt to the child, not the child to the system.')); ?>
        </p>
        <p style="font-size: 1.05rem; color: var(--color-text); line-height: 1.8; margin-bottom: 1.75rem;">
          <?php echo nl2br(h($sec_about['body_text'] ?? 'We bring together a structured, curriculum-aligned programme, caring teachers and thoughtful technology to create a flexible, personalised learning experience your child can access from anywhere. Different ways of learning. One community. Equal opportunities.')); ?>
        </p>
        <p style="font-size: 1.15rem; font-weight: 700; color: var(--color-navy-dark); margin-bottom: 2rem;">
          <?php echo h($sec_about['highlight_text'] ?? "That's what learning beyond boundaries means."); ?>
        </p>
        <a href="<?php echo h($sec_about['cta_url'] ?? '/about'); ?>" class="btn btn-primary" style="background-color: var(--color-navy); border-color: var(--color-navy); color: #FFFFFF; font-weight: 600; padding: 0.75rem 2rem;">
          <?php echo h($sec_about['cta_text'] ?? 'Read Our Story →'); ?>
        </a>
      </div>

      <!-- Supporting Graphic Visual -->
      <div class="about-zuvio-visual" style="border-radius: var(--radius-lg); overflow: hidden; border: 1.5px solid rgba(6, 43, 99, 0.16); box-shadow: var(--shadow-md); position: relative;">
        <img src="<?php echo h($sec_about['image'] ?? '/assets/images/Teacher interacting with students.webp'); ?>" alt="<?php echo h($sec_about['image_title'] ?? 'Teacher interacting with students at Zuvio Global School'); ?>" width="600" height="380" loading="lazy" decoding="async" style="width: 100%; height: 380px; object-fit: cover; display: block;">
        <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(0deg, rgba(3,27,66,0.92) 0%, rgba(3,27,66,0) 100%); padding: 1.5rem 1.25rem 1rem 1.25rem; color: #FFFFFF;">
          <p style="font-weight: 700; font-size: 1rem; margin: 0; color: var(--color-gold);"><?php echo h($sec_about['image_title'] ?? 'Learning Beyond Boundaries'); ?></p>
          <p style="font-size: 0.82rem; margin: 0; color: #E2E8F0;"><?php echo h($sec_about['image_subtitle'] ?? 'Personalised, 100% Live Online Schooling • Kindergarten to Grade 12'); ?></p>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 3: WHO SHOULD CHOOSE ZUVIO
     ======================================================================== -->
<?php if ((!isset($sec_choose['is_active']) || !empty($sec_choose['is_active'])) && empty($sec_choose['is_removed'])): ?>
<section class="section" style="background-color: var(--color-surface-blue); border-bottom: 1px solid var(--color-border);">
  <div class="container">
    <div class="text-center" style="margin-bottom: 3.5rem;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_choose['badge'] ?? 'Tailored for Modern Learners'); ?></span>
      <h2 style="font-size: 2.5rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);"><?php echo h($sec_choose['title'] ?? 'Who Should Choose Zuvio'); ?></h2>
      <p style="color: var(--color-muted); font-size: 1.1rem; margin-top: 0.5rem; max-width: 650px; margin-left: auto; margin-right: auto;">
        <?php echo h($sec_choose['subtitle'] ?? 'Zuvio is for families who want learning to fit their life — not their life to revolve around a timetable.'); ?>
      </p>
    </div>

    <div class="grid-3" style="gap: 1.75rem;">
      <?php foreach (($sec_choose['cards'] ?? []) as $card): ?>
        <div class="card" style="padding: 2rem; border: 1.5px solid rgba(6, 43, 99, 0.16); background-color: #FFFFFF;">
          <h3 style="font-size: 1.2rem; color: var(--color-navy); margin-bottom: 0.75rem; font-family: var(--font-primary);"><?php echo h($card['title']); ?></h3>
          <p style="color: var(--color-text); font-size: 0.95rem; line-height: 1.65;">
            <?php echo h($card['content'] ?? ($card['desc'] ?? '')); ?>
          </p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center" style="margin-top: 3rem;">
      <p style="font-size: 1.1rem; font-weight: 600; color: var(--color-navy); margin-bottom: 1.25rem;">
        <?php echo h($sec_choose['footer_note'] ?? 'If you believe education should adapt to the child, Zuvio may be the right choice.'); ?>
      </p>
      <a href="<?php echo h($sec_choose['cta_url'] ?? '/admissions#eligibility'); ?>" class="btn btn-outline" style="border-color: var(--color-navy); color: var(--color-navy);">
        <?php echo h($sec_choose['cta_text'] ?? 'Check Age & Grade Eligibility →'); ?>
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 4: LEARNING PATH (6-STAGE LEARNING JOURNEY)
     ======================================================================== -->
<?php if ((!isset($sec_curriculum['is_active']) || !empty($sec_curriculum['is_active'])) && empty($sec_curriculum['is_removed'])): ?>
<section class="section curriculum-pathways-section" id="curriculum-pathways">
  <div class="container curriculum-pathways-container">
    <div class="text-center" style="max-width: 800px; margin: 0 auto 3rem auto;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_curriculum['badge'] ?? 'Curriculum Pathways'); ?></span>
      <h2 class="curriculum-pathways-title"><?php echo h($sec_curriculum['title'] ?? 'A Future-Ready Learning Journey — Kindergarten to Grade 12'); ?></h2>
      <p style="color: var(--color-muted); font-size: 1.05rem; line-height: 1.7; margin-top: 1rem;">
        <?php echo h($sec_curriculum['subtitle'] ?? 'Mapped to CBSE, NEP 2020 and NCF — strong academic foundations blended with creativity, communication, digital fluency and real-world learning.'); ?>
      </p>
    </div>

    <!-- 6 Stage Cards Grid (3 cols x 2 rows on desktop) -->
    <div class="stage-grid-6 stage-grid-4">
      <?php foreach ($learning_journey_cards as $card): ?>
        <div class="stage-card">
          <div class="stage-card-body">
            <span class="stage-badge-pill"><?php echo h($card['badge_text'] ?? ($card['badge'] ?? 'Stage')); ?></span>
            <?php
              $t_parts = explode(' · ', $card['title'], 2);
              if (count($t_parts) === 2):
            ?>
              <h3 class="stage-card-title"><?php echo h($t_parts[0]); ?> &middot; <span class="stage-title-grades"><?php echo h($t_parts[1]); ?></span></h3>
            <?php else: ?>
              <h3 class="stage-card-title"><?php echo h($card['title']); ?></h3>
            <?php endif; ?>
            <p class="stage-card-keywords"><?php echo h($card['subtitle'] ?? ($card['keywords'] ?? ($card['tagline'] ?? ''))); ?></p>
            <div class="stage-card-points">
              <?php echo nl2br(h($card['content'] ?? ($card['bullets'] ?? ''))); ?>
            </div>
          </div>
          <?php if (!empty($card['outcome'])): ?>
            <div class="stage-card-outcome">
              <strong>Outcome:</strong> <?php echo h(preg_replace('/^Outcome:\s*/i', '', $card['outcome'])); ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center" style="margin-top: 3.5rem;">
      <p style="font-size: 1.2rem; font-weight: 700; color: var(--color-navy-dark); font-family: var(--font-primary); margin-bottom: 1.25rem;">
        <?php echo h($sec_curriculum['footer_tagline'] ?? 'Strong Foundations. Future Skills. Learning Without Boundaries.'); ?>
      </p>
      <a href="<?php echo h($sec_curriculum['cta_url'] ?? '/curriculum'); ?>" class="btn btn-primary" style="background-color: var(--color-navy); border-color: var(--color-navy); color: #FFFFFF; font-weight: 700; padding: 0.85rem 2.5rem;">
        <?php echo h($sec_curriculum['cta_text'] ?? 'Explore the Full Curriculum →'); ?>
      </a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 5: THE ZUVIO LEARNING FRAMEWORK (FROM KNOWING TO DOING)
     ======================================================================== -->
<?php if ((!isset($sec_framework['is_active']) || !empty($sec_framework['is_active'])) && empty($sec_framework['is_removed'])): ?>
<section class="section" style="background-color: var(--color-surface-warm); border-bottom: 1px solid var(--color-border);">
  <div class="container">
    <div class="text-center" style="margin-bottom: 2rem;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_framework['badge'] ?? 'Core Methodology'); ?></span>
      <h2 style="font-size: 2.5rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);"><?php echo h($sec_framework['title'] ?? 'The Zuvio Learning Framework'); ?></h2>
      <p style="color: var(--color-muted); font-size: 1.1rem; margin-top: 0.5rem;"><?php echo h($sec_framework['subtitle'] ?? 'From Knowing to Doing'); ?></p>
    </div>

    <div class="framework-flow-container">
      <?php foreach (($sec_framework['steps'] ?? $framework_items) as $item): ?>
        <div class="framework-step-card">
          <div class="framework-step-number"><?php echo h($item['badge_text'] ?? ($item['badge'] ?? '')); ?></div>
          <h3 class="framework-step-title"><?php echo h($item['title']); ?></h3>
          <h4 style="font-size: 0.85rem; color: var(--color-teal); font-weight: 600; margin-bottom: 0.75rem;"><?php echo h($item['subtitle']); ?></h4>
          <p class="framework-step-desc"><?php echo h($item['content'] ?? ($item['desc'] ?? '')); ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="framework-banner-ribbon">
      <?php echo h($sec_framework['ribbon_text'] ?? 'Knowledge → Understanding → Application → Innovation'); ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 6: LEARNING BEYOND THE TEXTBOOK
     ======================================================================== -->
<?php if ((!isset($sec_beyond['is_active']) || !empty($sec_beyond['is_active'])) && empty($sec_beyond['is_removed'])): ?>
<section class="section" style="background-color: #FFFFFF; border-bottom: 1px solid var(--color-border);">
  <div class="container">
    <div class="text-center" style="margin-bottom: 2.5rem;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_beyond['badge'] ?? 'Real-World Classrooms'); ?></span>
      <h2 style="font-size: 2.5rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);"><?php echo h($sec_beyond['title'] ?? 'Learning Beyond the Textbook'); ?></h2>
      <p style="color: var(--color-muted); font-size: 1.1rem; margin-top: 0.5rem; font-style: italic;">
        <?php echo h($sec_beyond['subtitle'] ?? 'Because the world is the real classroom.'); ?>
      </p>
    </div>

    <div class="beyond-textbook-grid">
      <?php foreach (($sec_beyond['items'] ?? $beyond_textbook_items) as $item): ?>
        <div class="beyond-card">
          <h3><?php echo h($item['title']); ?></h3>
          <h4 style="font-size: 0.85rem; color: var(--color-teal); font-weight: 600; margin-bottom: 0.75rem;"><?php echo h($item['subtitle'] ?? ''); ?></h4>
          <p><?php echo h($item['content'] ?? ($item['desc'] ?? '')); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 7: WHAT MAKES ZUVIO DIFFERENT & THE ZUVIO GRADUATE
     ======================================================================== -->
<?php if ((!isset($sec_diff['is_active']) || !empty($sec_diff['is_active'])) && empty($sec_diff['is_removed'])): ?>
<section class="section" style="background-color: var(--color-surface-blue); border-bottom: 1px solid var(--color-border);">
  <div class="container">
    <div class="text-center" style="margin-bottom: 3.5rem;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_diff['badge'] ?? 'The Zuvio Edge'); ?></span>
      <h2 style="font-size: 2.5rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);"><?php echo h($sec_diff['title'] ?? 'What Makes Zuvio Different'); ?></h2>
    </div>

    <div class="grid-3" style="gap: 2rem;">
      <?php foreach (($sec_diff['pillars'] ?? []) as $pillar): ?>
      <div class="card" style="padding: 2.5rem; border: 1.5px solid rgba(6, 43, 99, 0.16); background-color: #FFFFFF; border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
        <h3 style="font-size: 1.35rem; color: var(--color-navy); margin-bottom: 1rem; font-family: var(--font-primary);"><?php echo h($pillar['title']); ?></h3>
        <p style="color: var(--color-text); font-size: 0.95rem; line-height: 1.7;">
          <?php echo h($pillar['desc'] ?? ($pillar['content'] ?? '')); ?>
        </p>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- The Zuvio Graduate Banner -->
    <div class="graduate-outcomes-box">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_diff['graduate_badge'] ?? 'Graduate Profile'); ?></span>
      <h3 style="font-size: 2rem; color: var(--color-navy-dark); font-family: var(--font-primary); margin: 0.5rem 0 1rem 0;"><?php echo h($sec_diff['graduate_title'] ?? 'The Zuvio Graduate — by the end of Grade 12'); ?></h3>
      <div class="graduate-outcomes-pills">
        <?php 
          $pills_raw = $sec_diff['graduate_pills'] ?? 'Academically Strong, Curious, Confident & Articulate, Creative, Digitally Fluent, Collaborative, Independent, Globally Aware, Future-Ready';
          $pills_arr = array_filter(array_map('trim', explode(',', $pills_raw)));
          foreach ($pills_arr as $pill):
        ?>
          <span class="graduate-pill"><?php echo h($pill); ?></span>
        <?php endforeach; ?>
      </div>
      <p style="font-size: 1.05rem; color: var(--color-navy); font-weight: 600; margin-top: 1rem;">
        <?php echo h($sec_diff['graduate_quote'] ?? 'Not just ready for the next grade — ready to learn, adapt and grow in a changing world.'); ?>
      </p>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 8: INCLUSIVITY & BEYOND
     ======================================================================== -->
<?php if ((!isset($sec_inc['is_active']) || !empty($sec_inc['is_active'])) && empty($sec_inc['is_removed'])): ?>
<section class="section" style="background-color: #FFFFFF; border-bottom: 1px solid var(--color-border);">
  <div class="container">
    <div class="text-center" style="margin-bottom: 3.5rem;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_inc['badge'] ?? 'Equal Opportunities For Every Child'); ?></span>
      <h2 style="font-size: 2.5rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);"><?php echo h($sec_inc['title'] ?? 'Inclusivity & Beyond'); ?></h2>
      <p style="color: var(--color-muted); font-size: 1.1rem; margin-top: 0.5rem;">
        <?php echo h($sec_inc['subtitle'] ?? 'Every Child. Every Mind. Every Possibility.'); ?>
      </p>
    </div>

    <!-- Inclusivity Statements Grid -->
    <div class="grid-3" style="gap: 1.75rem;">
      <?php foreach (($sec_inc['items'] ?? $inclusivity_items) as $item): ?>
        <div class="card" style="padding: 2rem; border: 1.5px solid rgba(6, 43, 99, 0.16); background-color: var(--color-surface); border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
          <h3 style="font-size: 1.2rem; color: var(--color-navy); margin-bottom: 0.5rem; font-family: var(--font-primary);"><?php echo h($item['title']); ?></h3>
          <p style="color: var(--color-text); font-size: 0.9rem; line-height: 1.6;"><?php echo h($item['content'] ?? ($item['desc'] ?? '')); ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Co-Curricular Beyond Preview -->
    <div style="margin-top: 4rem; padding: 2.5rem; background-color: var(--pastel-blue); border-radius: var(--radius-lg); border: 1.5px solid rgba(10, 137, 152, 0.25);">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.75rem; flex-wrap: wrap; gap: 1rem;">
        <div>
          <h3 style="font-size: 1.6rem; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 0.25rem;"><?php echo h($sec_inc['cocurricular_title'] ?? 'Zuvio Beyond Co-Curricular Programmes'); ?></h3>
          <p style="color: var(--color-muted); font-size: 0.92rem;"><?php echo h($sec_inc['cocurricular_subtitle'] ?? 'Empowering skills in tech, innovation, logic, performing arts, and financial literacy.'); ?></p>
        </div>
        <a href="<?php echo h($sec_inc['cocurricular_url'] ?? '/beyond'); ?>" class="btn btn-outline" style="border-color: var(--color-navy); color: var(--color-navy); font-weight: 600;"><?php echo h($sec_inc['cocurricular_cta'] ?? 'View All Beyond Programmes →'); ?></a>
      </div>

      <div class="grid-4" style="gap: 1.25rem;">
        <div style="background: #FFFFFF; padding: 1.25rem; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); border: 1.5px solid rgba(6, 43, 99, 0.16);">
          <strong style="color: var(--color-navy); font-size: 1.05rem;">AI Explorers</strong>
          <p style="font-size: 0.82rem; color: var(--color-muted); margin-top: 0.25rem;">Patterns, prompts, and responsible digital intelligence.</p>
        </div>
        <div style="background: #FFFFFF; padding: 1.25rem; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); border: 1.5px solid rgba(6, 43, 99, 0.16);">
          <strong style="color: var(--color-navy); font-size: 1.05rem;">Coding</strong>
          <p style="font-size: 0.82rem; color: var(--color-muted); margin-top: 0.25rem;">Block-based to text coding: games, logic, and apps.</p>
        </div>
        <div style="background: #FFFFFF; padding: 1.25rem; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); border: 1.5px solid rgba(6, 43, 99, 0.16);">
          <strong style="color: var(--color-navy); font-size: 1.05rem;">Robotics</strong>
          <p style="font-size: 0.82rem; color: var(--color-muted); margin-top: 0.25rem;">Hands-on engineering, sensor mechanics, and design.</p>
        </div>
        <div style="background: #FFFFFF; padding: 1.25rem; border-radius: var(--radius-md); box-shadow: var(--shadow-sm); border: 1.5px solid rgba(6, 43, 99, 0.16);">
          <strong style="color: var(--color-navy); font-size: 1.05rem;">Financial Literacy</strong>
          <p style="font-size: 0.82rem; color: var(--color-muted); margin-top: 0.25rem;">Money habits, budgeting, and practical entrepreneurship.</p>
        </div>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 9: STATISTICS / BENCHMARKS
     ======================================================================== -->
<?php if ((!isset($sec_stats['is_active']) || !empty($sec_stats['is_active'])) && empty($sec_stats['is_removed'])): ?>
<section class="section text-center" style="background: linear-gradient(135deg, var(--color-navy-dark) 0%, var(--color-navy) 100%); color: #FFFFFF; padding: 5rem 0;">
  <div class="container">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem;">
      <?php foreach (($sec_stats['stats'] ?? []) as $st): ?>
      <div class="stat-box" style="padding: 1.75rem 1rem; background: rgba(255,255,255,0.04); border-radius: var(--radius-md); border: 1px solid rgba(255,255,255,0.08);">
        <p style="font-size: 2.25rem; font-weight: 700; color: var(--color-gold); margin: 0; font-family: var(--font-primary); line-height: 1.1;"><?php echo h($st['val']); ?></p>
        <p style="color: #E2E8F0; font-size: 0.82rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1.5px; margin-top: 0.5rem;"><?php echo h($st['label']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 10: AFFILIATIONS & ACCREDITATIONS (WITH CERTIFICATE ACTION)
     ======================================================================== -->
<?php if ((!isset($sec_acc['is_active']) || !empty($sec_acc['is_active'])) && empty($sec_acc['is_removed'])): ?>
<section id="accreditations" class="section" style="background-color: var(--pastel-blue); border-bottom: 1px solid var(--color-border); padding: 5.5rem 0;">
  <div class="container">
    <div class="text-center" style="margin-bottom: 3.5rem;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_acc['badge'] ?? 'Global Quality Partnerships'); ?></span>
      <h2 style="font-size: 2.5rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);"><?php echo h($sec_acc['title'] ?? 'Affiliations & Accreditations'); ?></h2>
      <p style="color: var(--color-muted); font-size: 1.05rem; margin-top: 0.5rem;"><?php echo h($sec_acc['subtitle'] ?? 'Recognised and benchmarked globally for quality assurance and sports excellence.'); ?></p>
    </div>

    <div class="accreditation-card-grid">
      <?php foreach ($accreditations as $acc): 
        $is_iao = (strpos($acc['name'], 'IAO') !== false);
      ?>
        <div class="accreditation-feature-card">
          <div>
            <div class="accreditation-logo-wrapper">
              <img src="<?php echo h($acc['logo']); ?>" alt="<?php echo h($acc['name']); ?> Logo" width="120" height="60" loading="lazy" decoding="async">
            </div>
            <h3 style="font-size: 1.25rem; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 0.35rem;"><?php echo h($acc['name']); ?></h3>
            <h4 style="font-size: 0.88rem; color: var(--color-teal); font-weight: 600; margin-bottom: 1rem;"><?php echo h($acc['subtitle']); ?></h4>
            <p style="color: var(--color-muted); font-size: 0.9rem; line-height: 1.65;"><?php echo h($acc['description']); ?></p>
          </div>
          
          <?php if ($is_iao || !empty($acc['certificate_url'])): ?>
            <?php 
              $btn_label = $is_iao ? 'View Certificate' : 'Learn More &rarr;';
              $cert_link = $acc['certificate_url'] ?: 'https://www.iao.org/India-Delhi/Zuvio-Global-School';
            ?>
            <a href="<?php echo h($cert_link); ?>" target="_blank" rel="noopener noreferrer" class="certificate-verify-btn" title="View Official Certificate">
              <?php echo $btn_label; ?>
              <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
            </a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 11: PARENT TESTIMONIALS / REVIEWS
     ======================================================================== -->
<?php if ((!isset($sec_test['is_active']) || !empty($sec_test['is_active'])) && empty($sec_test['is_removed'])): ?>
<section class="section" style="background-color: #FFFFFF; border-bottom: 1px solid var(--color-border);">
  <div class="container">
    <div class="text-center" style="margin-bottom: 3.5rem;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_test['badge'] ?? 'Parent Perspectives'); ?></span>
      <h2 style="font-size: 2.5rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);"><?php echo h($sec_test['title'] ?? 'Parent Testimonials & Reviews'); ?></h2>
      <p style="color: var(--color-muted); font-size: 1.05rem; margin-top: 0.5rem;"><?php echo h($sec_test['subtitle'] ?? 'Hear directly from families flourishing in our online learning community.'); ?></p>
    </div>

    <div class="testimonials-grid">
      <?php foreach ($testimonials as $test): ?>
        <div class="testimonial-card">
          <div class="testimonial-stars">
            <?php for ($i = 0; $i < ($test['rating'] ?? 5); $i++): ?>★<?php endfor; ?>
          </div>
          <p class="testimonial-quote">"<?php echo h($test['review_text']); ?>"</p>
          <div class="testimonial-author-row">
            <div>
              <div class="testimonial-author-name"><?php echo h($test['parent_name']); ?></div>
              <div class="testimonial-author-meta"><?php echo h($test['child_info'] ?? ($test['student_name'] ?? '')); ?></div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 12: NEWS / UPDATES / BLOGS / AWARDS & RECOGNITION
     ======================================================================== -->
<?php if ((!isset($sec_news['is_active']) || !empty($sec_news['is_active'])) && empty($sec_news['is_removed'])): ?>
<section class="section" style="background-color: var(--color-surface-blue); border-bottom: 1px solid var(--color-border);">
  <div class="container">
    <div class="text-center" style="margin-bottom: 3.5rem;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_news['badge'] ?? 'Stay Informed'); ?></span>
      <h2 style="font-size: 2.5rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);"><?php echo h($sec_news['title'] ?? 'News, Updates & Recognition'); ?></h2>
    </div>

    <div class="grid-3" style="gap: 2rem;">
      <?php foreach ($posts as $post): ?>
        <div class="card" style="padding: 0; overflow: hidden; border: 1.5px solid rgba(6, 43, 99, 0.16); background-color: #FFFFFF; border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
          <div style="height: 190px; background-image: url('<?php echo h($post['featured_image']); ?>'); background-size: cover; background-position: center;"></div>
          <div style="padding: 1.75rem; display: flex; flex-direction: column; flex-grow: 1;">
            <span style="font-size: 0.75rem; color: var(--color-gold); font-weight: 700; text-transform: uppercase; margin-bottom: 0.5rem;">
              <?php echo h($post['category_name'] ?: 'School News'); ?>
            </span>
            <h3 style="font-size: 1.2rem; color: var(--color-navy); margin-bottom: 0.75rem; line-height: 1.4;"><?php echo h($post['title']); ?></h3>
            <p style="color: var(--color-muted); font-size: 0.88rem; line-height: 1.6; margin-bottom: 1.5rem;"><?php echo h($post['excerpt']); ?></p>
            <a href="/blogs/<?php echo h($post['slug']); ?>" class="btn btn-outline" style="margin-top: auto; padding: 0.5rem 1.25rem; font-size: 0.82rem; align-self: flex-start;">
              Learn More &rarr;
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 13: FEATURED IN (RESPONSIVE SLIDER / CAROUSEL)
     ======================================================================== -->
<?php if ((!isset($sec_feat['is_active']) || !empty($sec_feat['is_active'])) && empty($sec_feat['is_removed'])): ?>
<section class="section text-center" style="background-color: #FFFFFF; border-bottom: 1px solid var(--color-border); padding: 4.5rem 0;">
  <div class="container">
    <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_feat['badge'] ?? 'Media Recognition'); ?></span>
    <h2 style="font-size: 2.25rem; color: var(--color-navy); margin: 0.5rem 0 1rem 0; font-family: var(--font-primary);"><?php echo h($sec_feat['title'] ?? 'Featured In'); ?></h2>
    <p style="color: var(--color-muted); font-size: 0.95rem; max-width: 600px; margin: 0 auto 2.5rem auto;">
      <?php echo h($sec_feat['subtitle'] ?? 'Zuvio Global School highlighted in leading educational publications for pioneering future-skills homeschooling.'); ?>
    </p>

    <!-- Responsive Logo Carousel -->
    <div class="featured-in-slider-container" id="featuredSliderContainer">
      <div class="featured-in-slider-track" id="featuredSliderTrack">
        <?php 
          $pubs_raw = $sec_feat['publications'] ?? 'Education World, EdTech Review, The Hindu Education, Brainfeed Magazine, Indian Express, Hindustan Times';
          $pubs_arr = array_filter(array_map('trim', explode(',', $pubs_raw)));
          foreach ($pubs_arr as $pub):
        ?>
          <div class="featured-in-slide-item">
            <div class="featured-in-card"><?php echo h($pub); ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="featured-in-controls">
        <button class="featured-in-nav-btn" onclick="prevFeaturedSlide()" aria-label="Previous publication">&larr;</button>
        <div class="featured-in-dots" id="featuredSliderDots"></div>
        <button class="featured-in-nav-btn" onclick="nextFeaturedSlide()" aria-label="Next publication">&rarr;</button>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 14: FOUNDER'S MESSAGE (VERBATIM FROM REFERENCE DOCX)
     ======================================================================== -->
<?php if ((!isset($sec_founder['is_active']) || !empty($sec_founder['is_active'])) && empty($sec_founder['is_removed'])): ?>
<section id="founder" class="founder-message-section">
  <div class="container">
    <div class="founder-editorial-card">
      
      <!-- Founder Portrait & Metadata -->
      <div class="founder-portrait-col">
        <div class="founder-portrait-frame">
          <img src="<?php echo h($sec_founder['portrait'] ?? '/assets/images/Profile_Images/Pragya_Professional_Profile.webp'); ?>" alt="<?php echo h($sec_founder['author_name'] ?? 'Founder'); ?> of Zuvio Global School" width="400" height="480" loading="lazy" decoding="async">
        </div>
        <h3 style="font-size: 1.35rem; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 0.25rem;"><?php echo h($sec_founder['author_name'] ?? 'Founder'); ?></h3>
        <p style="font-size: 0.85rem; color: var(--color-gold); font-weight: 700; text-transform: uppercase; letter-spacing: 1px;"><?php echo h($sec_founder['author_title'] ?? 'Zuvio Global School'); ?></p>
        <div style="margin-top: 1.5rem;">
          <a href="<?php echo h($sec_founder['cta_url'] ?? '/founder-message'); ?>" class="btn btn-outline" style="font-size: 0.82rem; padding: 0.5rem 1.25rem; border-color: var(--color-navy); color: var(--color-navy);"><?php echo h($sec_founder['cta_text'] ?? 'Read Full Message →'); ?></a>
        </div>
      </div>

      <!-- Founder Letter Body -->
      <div class="founder-letter-col">
        <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 0.5rem;"><?php echo h($sec_founder['badge'] ?? "Founder's Message"); ?></span>
        <h2 style="font-size: 2.25rem; color: var(--color-navy); font-family: var(--font-primary); margin-bottom: 1.5rem; line-height: 1.25;">
          <?php echo h($sec_founder['heading'] ?? 'Learning Without Boundaries. Growing With Purpose.'); ?>
        </h2>

        <p style="font-weight: 700; color: var(--color-navy); font-size: 1.05rem; margin-bottom: 1rem;">
          <?php echo h($sec_founder['salutation'] ?? 'Dear Parents, Students and Members of the Zuvio Community,'); ?>
        </p>

        <?php if (!empty($sec_founder['p1'])): ?>
          <p style="color: var(--color-text); font-size: 0.95rem; line-height: 1.8; margin-bottom: 1rem;">
            <?php echo h($sec_founder['p1']); ?>
          </p>
        <?php endif; ?>

        <?php if (!empty($sec_founder['p2'])): ?>
          <p style="color: var(--color-text); font-size: 0.95rem; line-height: 1.8; margin-bottom: 1rem;">
            <?php echo h($sec_founder['p2']); ?>
          </p>
        <?php endif; ?>

        <?php if (!empty($sec_founder['p3'])): ?>
          <p style="color: var(--color-text); font-size: 0.95rem; line-height: 1.8; margin-bottom: 1rem;">
            <?php echo h($sec_founder['p3']); ?>
          </p>
        <?php endif; ?>

        <?php if (!empty($sec_founder['p4'])): ?>
          <p style="color: var(--color-text); font-size: 0.95rem; line-height: 1.8; margin-bottom: 1.5rem;">
            <?php echo h($sec_founder['p4']); ?>
          </p>
        <?php endif; ?>

        <div class="founder-signoff-box">
          <p style="margin: 0; font-size: 0.95rem;">Warm regards,</p>
          <p style="margin: 0.25rem 0 0 0; font-weight: 700; font-size: 1.05rem; color: var(--color-navy-dark);"><?php echo h($sec_founder['author_name'] ?? 'Founder'); ?></p>
          <p style="margin: 0; font-size: 0.85rem; color: var(--color-gold); font-weight: 600;"><?php echo h($sec_founder['author_title'] ?? 'Zuvio Global School'); ?></p>
        </div>
      </div>

    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 15: FAQ PREVIEW (TWO-COLUMN ACCORDION)
     ======================================================================== -->
<?php if ((!isset($sec_faq['is_active']) || !empty($sec_faq['is_active'])) && empty($sec_faq['is_removed'])): ?>
<section id="faq" class="section" style="background-color: var(--color-surface); border-bottom: 1px solid var(--color-border); padding: 5.5rem 0;">
  <div class="container">
    <div class="text-center" style="margin-bottom: 2rem;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_faq['badge'] ?? 'Got Questions?'); ?></span>
      <h2 style="font-size: 2.5rem; color: var(--color-navy); margin-top: 0.5rem; font-family: var(--font-primary);"><?php echo h($sec_faq['title'] ?? 'Parent FAQ — Online Schooling'); ?></h2>
      <p style="color: var(--color-muted); font-size: 1.05rem; margin-top: 0.5rem; max-width: 650px; margin-left: auto; margin-right: auto;">
        <?php echo h($sec_faq['subtitle'] ?? 'A quick guide for parents to understand Zuvio’s online schooling model, curriculum, assessments, communication and student support.'); ?>
      </p>
    </div>

    <!-- FAQ Accordion UI (React Island with PHP SEO Fallback) -->
    <div class="faq-accordion-container">
      <?php
        $home_faq_props = [
          'faqs' => array_values($faqs),
          'layout' => '2col',
          'showCategories' => false,
          'initialOpenFirst' => true,
          'searchPlaceholder' => 'Type a keyword to filter questions (e.g. CBSE, timings, screen time, assessment)...'
        ];
      ?>
      <script type="application/json" id="zuvio-home-faq-props"><?php echo json_encode($home_faq_props, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
      <div id="react-faq-accordion" data-react-island="FAQAccordion" data-props-id="zuvio-home-faq-props">
      <!-- Live Search / Filter Input -->
      <input type="text" id="faqSearchInput" placeholder="Type a keyword to filter questions (e.g. CBSE, timings, screen time, assessment)..." class="faq-search-input" onkeyup="filterFaqs()">

      <?php 
        $half = ceil(count($faqs) / 2);
        $faqs_col1 = array_slice($faqs, 0, $half, true);
        $faqs_col2 = array_slice($faqs, $half, null, true);
      ?>
      <div id="faqAccordionList" class="faq-accordion-grid-2col">
        <!-- Column 1 -->
        <div class="faq-col">
          <?php foreach ($faqs_col1 as $idx => $faq): 
            $is_first = ($idx === 0);
          ?>
            <div class="faq-accordion-item <?php echo $is_first ? 'open' : ''; ?>">
              <button class="faq-accordion-btn" onclick="toggleFaq(this)">
                <span><?php echo ($idx + 1) . '. ' . h($faq['question']); ?></span>
                <span class="faq-accordion-icon">+</span>
              </button>
              <div class="faq-accordion-body" style="<?php echo $is_first ? 'max-height: 500px;' : ''; ?>">
                <div class="faq-accordion-body-inner">
                  <?php echo nl2br(h($faq['answer'])); ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Column 2 -->
        <div class="faq-col">
          <?php foreach ($faqs_col2 as $idx => $faq): ?>
            <div class="faq-accordion-item">
              <button class="faq-accordion-btn" onclick="toggleFaq(this)">
                <span><?php echo ($idx + 1) . '. ' . h($faq['question']); ?></span>
                <span class="faq-accordion-icon">+</span>
              </button>
              <div class="faq-accordion-body">
                <div class="faq-accordion-body-inner">
                  <?php echo nl2br(h($faq['answer'])); ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      </div>
      <?php require_once dirname(__FILE__) . '/../includes/react-assets.php'; render_react_island_assets(); ?>

      <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2.5rem; flex-wrap: wrap; gap: 1rem;">
        <a href="/faq" class="btn btn-outline" style="border-color: var(--color-navy); color: var(--color-navy); font-weight: 600;">
          View Complete 18-Question FAQ Page &rarr;
        </a>
        <a href="/contact" class="btn btn-primary" style="background-color: var(--color-teal); border-color: var(--color-teal); color: #FFFFFF; font-weight: 600;">
          Have a Different Question? Contact Us &rarr;
        </a>
      </div>

    </div>
  </div>
</section>
<?php endif; ?>

<!-- ========================================================================
     SECTION 16: FINAL CONVERSION CTA
     ======================================================================== -->
<?php if ((!isset($sec_cta['is_active']) || !empty($sec_cta['is_active'])) && empty($sec_cta['is_removed'])): ?>
<section class="section text-center" style="background: linear-gradient(135deg, var(--pastel-blue) 0%, var(--pastel-yellow) 100%); padding: 6.5rem 0;">
  <div class="container" style="max-width: 760px;">
    <span style="font-size: 0.85rem; font-weight: 700; color: var(--color-gold); text-transform: uppercase; letter-spacing: 2px;"><?php echo h($sec_cta['badge'] ?? 'Start Your Journey'); ?></span>
    <h2 style="font-size: 2.75rem; color: var(--color-navy-dark); margin: 0.75rem 0 1.25rem 0; font-family: var(--font-primary); font-weight: 700;"><?php echo h($sec_cta['title'] ?? 'Ready to Experience Zuvio?'); ?></h2>
    <p style="color: var(--color-text); font-size: 1.15rem; line-height: 1.8; margin-bottom: 2.5rem;">
      <?php echo h($sec_cta['subtitle'] ?? 'Connect with our academic team today to discuss an age-appropriate learning timeline and personalized curriculum roadmap for your child.'); ?>
    </p>
    <div style="display: flex; gap: 1.25rem; justify-content: center; flex-wrap: wrap;">
      <a href="<?php echo h($sec_cta['primary_btn_url'] ?? '/admissions#enrol'); ?>" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1.05rem; background-color: var(--color-navy); border-color: var(--color-navy); color: #FFFFFF; font-weight: 700;">
        <?php echo h($sec_cta['primary_btn_text'] ?? 'Begin Your Journey'); ?>
      </a>
      <?php $cta_sec_action = $sec_cta['secondary_btn_action'] ?? 'javascript:openCallbackModal()'; ?>
      <?php if (stripos($cta_sec_action, 'javascript:') === 0): ?>
        <button type="button" onclick="openCallbackModal()" class="btn btn-primary btn-demo" style="padding: 1rem 2.5rem; font-size: 1.05rem; background-color: var(--color-teal); border-color: var(--color-teal); color: #FFFFFF; font-weight: 700;">
          <?php echo h($sec_cta['secondary_btn_text'] ?? 'Book a Free Demo'); ?>
        </button>
      <?php else: ?>
        <a href="<?php echo h($cta_sec_action); ?>" class="btn btn-primary btn-demo" style="padding: 1rem 2.5rem; font-size: 1.05rem; background-color: var(--color-teal); border-color: var(--color-teal); color: #FFFFFF; font-weight: 700;">
          <?php echo h($sec_cta['secondary_btn_text'] ?? 'Book a Free Demo'); ?>
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>
</main>

<!-- Interactive Scripts: FAQ, Featured In Slider, and Stats Counter -->
<script>
  function toggleFaq(btn) {
    const item = btn.closest('.faq-accordion-item');
    if (!item) return;
    const body = item.querySelector('.faq-accordion-body');
    if (!body) return;
    const isOpen = item.classList.contains('open');

    if (isOpen) {
      item.classList.remove('open');
      body.style.maxHeight = '0px';
      setTimeout(() => {
        if (!item.classList.contains('open')) {
          body.style.removeProperty('max-height');
        }
      }, 350);
    } else {
      item.classList.add('open');
      body.style.maxHeight = body.scrollHeight + 'px';
    }
  }

  function filterFaqs() {
    const filter = document.getElementById('faqSearchInput').value.toLowerCase();
    const items = document.querySelectorAll('#faqAccordionList .faq-accordion-item');

    items.forEach(item => {
      const text = item.textContent.toLowerCase();
      if (text.includes(filter)) {
        item.style.display = '';
      } else {
        item.style.display = 'none';
      }
    });
  }

  // Image Banner Carousel Controller (Cross-Fade, No Slide Peeking)
  let imageBannerIdx = 0;
  function setImageBanner(idx) {
    const slides = document.querySelectorAll('.hero-live-slide, .hero-banner-image-slide');
    const dots = document.querySelectorAll('.banner-img-dot');
    if (!slides.length) return;
    imageBannerIdx = idx;
    slides.forEach((s, i) => {
      s.classList.toggle('active', i === idx);
    });
    dots.forEach((d, i) => {
      d.classList.toggle('active', i === idx);
    });
  }

  function changeImageBanner(delta) {
    const slides = document.querySelectorAll('.hero-live-slide, .hero-banner-image-slide');
    if (!slides.length) return;
    let nextIdx = (imageBannerIdx + delta + slides.length) % slides.length;
    setImageBanner(nextIdx);
  }

  let imageBannerTimer = setInterval(() => {
    changeImageBanner(1);
  }, 3000);

  const bannerImgWrapper = document.getElementById('heroBannerImageCarousel');
  if (bannerImgWrapper) {
    bannerImgWrapper.addEventListener('mouseenter', () => clearInterval(imageBannerTimer));
    bannerImgWrapper.addEventListener('mouseleave', () => {
      clearInterval(imageBannerTimer);
      imageBannerTimer = setInterval(() => changeImageBanner(1), 3000);
    });

    // Touch / Swipe support for mobile devices
    let touchStartX = 0;
    let touchEndX = 0;
    bannerImgWrapper.addEventListener('touchstart', (e) => {
      clearInterval(imageBannerTimer);
      touchStartX = e.changedTouches[0].screenX;
    }, {passive: true});
    bannerImgWrapper.addEventListener('touchend', (e) => {
      touchEndX = e.changedTouches[0].screenX;
      if (touchStartX - touchEndX > 50) {
        changeImageBanner(1); // Swipe left -> next
      } else if (touchEndX - touchStartX > 50) {
        changeImageBanner(-1); // Swipe right -> prev
      }
      clearInterval(imageBannerTimer);
      imageBannerTimer = setInterval(() => changeImageBanner(1), 3000);
    }, {passive: true});
  }

  // Captcha Generator for Admission Counselor Form
  function refreshHeroCaptcha() {
    const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    let code = '';
    for (let i = 0; i < 4; i++) {
      code += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    const badge = document.getElementById('heroCaptchaCode');
    const inputExpected = document.getElementById('heroCaptchaExpected');
    if (badge) badge.textContent = code;
    if (inputExpected) inputExpected.value = code;
  }
  document.addEventListener('DOMContentLoaded', refreshHeroCaptcha);

  // Optional Email Format Validation for Hero Enquiry Form
  document.addEventListener('DOMContentLoaded', () => {
    const heroForm = document.getElementById('heroCounsellorForm');
    const heroEmail = document.getElementById('hero_email');
    if (heroForm && heroEmail) {
      heroEmail.addEventListener('input', () => heroEmail.setCustomValidity(''));
      heroForm.addEventListener('submit', (e) => {
        const val = heroEmail.value.trim();
        if (val !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
          heroEmail.setCustomValidity('Please enter a valid email address.');
          heroEmail.reportValidity();
          e.preventDefault();
        } else {
          heroEmail.setCustomValidity('');
        }
      });
    }
  });

  // Featured In Responsive Slider
  let featuredIndex = 0;
  const fTrack = document.getElementById('featuredSliderTrack');
  const fItems = document.querySelectorAll('.featured-in-slide-item');
  const fDotsContainer = document.getElementById('featuredSliderDots');

  function getVisibleSlides() {
    if (window.innerWidth <= 480) return 1;
    if (window.innerWidth <= 768) return 2;
    if (window.innerWidth <= 1024) return 3;
    return 4;
  }

  function getMaxFeaturedIndex() {
    return Math.max(0, fItems.length - getVisibleSlides());
  }

  function updateFeaturedDots() {
    if (!fDotsContainer) return;
    fDotsContainer.innerHTML = '';
    const maxIdx = getMaxFeaturedIndex();
    for (let i = 0; i <= maxIdx; i++) {
      const dot = document.createElement('span');
      dot.className = 'featured-in-dot' + (i === featuredIndex ? ' active' : '');
      dot.onclick = () => goToFeaturedSlide(i);
      fDotsContainer.appendChild(dot);
    }
  }

  function updateFeaturedSlider() {
    if (!fTrack || fItems.length === 0) return;
    const maxIdx = getMaxFeaturedIndex();
    if (featuredIndex > maxIdx) featuredIndex = maxIdx;
    if (featuredIndex < 0) featuredIndex = 0;

    const itemWidth = fItems[0].getBoundingClientRect().width;
    const gap = 20; // 1.25rem gap
    const offset = featuredIndex * (itemWidth + gap);
    fTrack.style.transform = `translateX(-${offset}px)`;
    updateFeaturedDots();
  }

  function nextFeaturedSlide() {
    const maxIdx = getMaxFeaturedIndex();
    featuredIndex = (featuredIndex >= maxIdx) ? 0 : featuredIndex + 1;
    updateFeaturedSlider();
  }

  function prevFeaturedSlide() {
    const maxIdx = getMaxFeaturedIndex();
    featuredIndex = (featuredIndex <= 0) ? maxIdx : featuredIndex - 1;
    updateFeaturedSlider();
  }

  function goToFeaturedSlide(idx) {
    featuredIndex = idx;
    updateFeaturedSlider();
  }

  let featuredTimer = setInterval(nextFeaturedSlide, 3500);
  const fContainer = document.getElementById('featuredSliderContainer');
  if (fContainer) {
    fContainer.addEventListener('mouseenter', () => clearInterval(featuredTimer));
    fContainer.addEventListener('mouseleave', () => {
      clearInterval(featuredTimer);
      featuredTimer = setInterval(nextFeaturedSlide, 3500);
    });
  }
  window.addEventListener('resize', updateFeaturedSlider);
  document.addEventListener('DOMContentLoaded', () => {
    updateFeaturedDots();
    updateFeaturedSlider();
  });

  // Statistics Number Animation
  document.addEventListener('DOMContentLoaded', () => {
    const animateStat = (elem) => {
      const start = parseInt(elem.getAttribute('data-start') || '0', 10);
      const target = parseInt(elem.getAttribute('data-target') || '0', 10);
      const suffix = elem.getAttribute('data-suffix') || '';
      let current = start;
      const stepTime = Math.max(20, Math.floor(1500 / (target - start)));

      const timer = setInterval(() => {
        current += 1;
        elem.innerText = current + suffix;
        if (current >= target) {
          clearInterval(timer);
          elem.innerText = target + suffix;
        }
      }, stepTime);
    };

    const studentElem = document.getElementById('stat_students');
    const educatorElem = document.getElementById('stat_educators');
    if (studentElem) animateStat(studentElem);
    if (educatorElem) animateStat(educatorElem);
  });
</script>

<?php
include_once dirname(__FILE__) . '/../includes/footer.php';
?>
