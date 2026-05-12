<?php

// ==============================
// DB CONNECTION
// ==============================
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("127.0.0.1", "graylinexindia-pb", "jQfA1p4vKXTMyOJA1dBg", "graylinexindia-pb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function safeStr($value, $default = '') {
    return isset($value) && $value !== '' ? trim($value) : $default;
}

function safeInt($value, $default = 0) {
    return isset($value) && $value !== '' ? (int)$value : $default;
}

function naturalList(array $items, string $fallback = ''): string {
    $items = array_filter($items);
    if (empty($items)) return $fallback;
    $items = array_values($items);
    if (count($items) === 1) return $items[0];
    $last = array_pop($items);
    return implode(", ", $items) . ", and " . $last;
}

// ==============================
// BASIC INFO
// ==============================
$name        = safeStr($_POST['first_name'] ?? '') . ' ' . safeStr($_POST['last_name'] ?? '');
$email       = '';
$company     = safeStr($_POST['company'] ?? '');
$designation = safeStr($_POST['designation'] ?? '');
$linkedin    = safeStr($_POST['linkedin'] ?? '');
$university  = safeStr($_POST['university'] ?? '');

$experience  = safeInt($_POST['experience'] ?? 0);
$role        = safeStr($_POST['role'] ?? '');
$industry    = safeStr($_POST['industry_profile'] ?? '');
$teams       = safeInt($_POST['teams'] ?? 0);
$budget      = safeInt($_POST['budget'] ?? 0);

// ==============================
// MULTI SELECT (JSON)
// ==============================
$functional      = json_encode($_POST['functional'] ?? []);
$certifications  = json_encode($_POST['certifications'] ?? []);
$geo             = json_encode($_POST['geo'] ?? []);
$languages       = json_encode($_POST['languages'] ?? []);
$committees      = json_encode($_POST['committees'] ?? []);
$strengths_input = json_encode($_POST['strengths'] ?? []);
$strategic_input = json_encode($_POST['strategic'] ?? []);

// ==============================
// NEW FIELDS
// ==============================
$degree_map = [
    'phd'       => 'PhD / JD / MD',
    'masters'   => 'MBA / Masters',
    'bachelors' => 'Bachelors',
];
$degree         = $degree_map[$_POST['degree'] ?? ''] ?? '';
$ma             = safeStr($_POST['ma'] ?? '');
$board_interest = json_encode($_POST['board_interest'] ?? []);
$motivation     = safeStr($_POST['motivation'] ?? '');

// ==============================
// GOVERNANCE
// ==============================
$board_exp_raw = safeInt($_POST['board_exp'] ?? 0);

if ($board_exp_raw == 0)       $board_exp = "None";
elseif ($board_exp_raw == 10)  $board_exp = "Advisory";
elseif ($board_exp_raw == 20)  $board_exp = "Private";
elseif ($board_exp_raw == 30)  $board_exp = "Public";
else                           $board_exp = "None";

$board_served = safeInt($_POST['board_served'] ?? 0);
$board_years  = safeInt($_POST['board_years'] ?? 0);
$training     = safeInt($_POST['training'] ?? 0);
$risk_exp     = safeInt($_POST['risk_exp'] ?? 0);

// ==============================
// SLIDERS
// ==============================
$financial_slider = safeInt($_POST['financial'] ?? 1, 1);
$network_slider   = safeInt($_POST['network'] ?? 1, 1);
$industry_slider  = safeInt($_POST['industry'] ?? 1, 1);
$strategy_slider  = safeInt($_POST['strategy'] ?? 1, 1);

$mentoring     = safeInt($_POST['mentoring'] ?? 0);
$international = safeInt($_POST['international'] ?? 0);
$time          = safeInt($_POST['time'] ?? 0);
$recognition   = safeInt($_POST['recognition'] ?? 0);

// ==============================
// SPIDER + FINAL SCORE
// ==============================
$spider = json_decode($_POST['spider_data'] ?? '[]', true);

$leadership      = $spider[0] ?? 0;
$governance      = $spider[1] ?? 0;
$network         = $spider[2] ?? 0;
$industry_score  = $spider[3] ?? 0;
$financial_score = $spider[4] ?? 0;
$strategy_score  = $spider[5] ?? 0;

$final_score = $_POST['final_score'] ?? 0;

// ==============================
// SUPPORTING VARIABLES
// ==============================
$exp = (int)$experience;

$nameParts = explode(' ', trim($name));
$lastName  = count($nameParts) > 1 ? end($nameParts) : $name;

$industryText    = !empty($industry)    ? $industry    : "the industry";
$companyText     = !empty($company)     ? $company     : "their organization";
$designationText = !empty($designation) ? $designation : "senior leadership roles";

$geoArr  = json_decode($geo, true) ?? [];
$geoText = !empty($geoArr) ? naturalList($geoArr) : "key markets";

if      (!$teams)       $teamDesc = "cross-functional teams";
elseif  ($teams <= 50)  $teamDesc = "teams of up to $teams professionals";
elseif  ($teams <= 200) $teamDesc = "teams of $teams or more";
else                    $teamDesc = "large global organizations";

// ==============================
// TOP STRENGTHS
// ==============================
$dimensions = [
    "Leadership" => $leadership,
    "Governance" => $governance,
    "Network"    => $network,
    "Industry"   => $industry_score,
    "Financial"  => $financial_score,
    "Strategy"   => $strategy_score
];

arsort($dimensions);
$top3 = array_slice(array_keys($dimensions), 0, 3);

$map = [
    "Leadership" => "Executive leadership",
    "Financial"  => "Financial oversight",
    "Strategy"   => "Corporate strategy",
    "Industry"   => "Industry expertise",
    "Governance" => "Governance oversight",
    "Network"    => "Board-level network"
];
$top_strengths      = array_map(fn($d) => $map[$d], $top3);
$top_strengths_json = json_encode($top_strengths);

$strength_map = [
    "Leadership" => "executive leadership and organizational growth",
    "Financial"  => "financial oversight and capital strategy",
    "Strategy"   => "corporate strategy and transformation",
    "Industry"   => "deep industry expertise",
    "Governance" => "governance and board oversight",
    "Network"    => "strong board-level relationships"
];
$top_strengths_phrases = array_map(fn($d) => $strength_map[$d] ?? $d, $top3);
$strengthText = naturalList($top_strengths_phrases, "leadership and strategic thinking");

// ==============================
// EXPERTISE MAPPING
// ==============================
$expertise_map = [
    "Finance"            => "financial strategy",
    "Strategy"           => "corporate strategy",
    "Marketing"          => "marketing leadership",
    "Operations"         => "operational excellence",
    "Technology"         => "technology leadership",
    "Risk Management"    => "risk management",
    "Transformation"     => "business transformation",
    "Global Expansion"   => "global expansion",
    "Digital Innovation" => "digital innovation",
    "HR"                 => "human capital strategy",
    "Legal"              => "legal and compliance",
    "Sales"              => "sales and revenue growth",
];

$functionalArr   = json_decode($functional, true) ?? [];
$mappedExpertise = array_map(fn($e) => $expertise_map[$e] ?? strtolower($e), $functionalArr);
$expertiseText   = naturalList($mappedExpertise, "multiple business areas");

// ==============================
// GOVERNANCE PHRASE
// ==============================
switch ($board_exp) {
    case "Advisory": $governance_phrase = "advisory board experience";     break;
    case "Private":  $governance_phrase = "private company board service"; break;
    case "Public":   $governance_phrase = "public company board service";  break;
    default:         $governance_phrase = "developing governance exposure"; break;
}

$committeesArr = json_decode($committees, true) ?? [];
if (!empty($committeesArr)) {
    $governance_phrase .= " with committee oversight responsibilities";
}

$governance_summary = $governance_phrase;

// ==============================
// STRENGTH TEMPLATES — FIXED
// ==============================
$strength_templates = [
    "Leadership" => [
        "Strong executive leadership experience in complex organizations.",
        "Proven leadership guiding large teams and strategic initiatives.",
        "Extensive experience managing organizations through growth and transformation.",
        "Demonstrated ability to lead cross-functional leadership teams.",
        "Senior leadership experience operating at board and executive levels."
    ],
    "Strategy" => [
        "Significant corporate strategy and long-term planning expertise.",
        "Strong track record shaping enterprise strategy and organizational direction.",
        "Deep experience evaluating strategic opportunities and market positioning.",
        "Expertise guiding organizations through strategic transformation.",
        "Strong strategic oversight capabilities supporting executive leadership teams."
    ],
    "Financial" => [
        "Deep financial oversight and capital allocation expertise.",
        "Strong financial governance experience including budgeting and performance monitoring.",
        "Expertise interpreting financial performance and risk indicators.",
        "Significant experience managing complex financial operations.",
        "Strong background in financial planning, audit oversight, and capital strategy."
    ],
    "Governance" => [
        "Experience serving on advisory or corporate boards.",
        "Familiarity with board governance frameworks and fiduciary responsibilities.",
        "Governance experience supporting executive oversight and accountability.",
        "Experience contributing to board-level decision making.",
        "Exposure to governance practices across corporate or nonprofit organizations."
    ],
    // ✅ FIXED - Network now has correct network phrases
    "Network" => [
        "Strong board-level network and professional relationships.",
        "Well-connected within governance and director communities.",
        "Extensive relationships with board search firms and governance leaders.",
        "Strong presence within executive and board-level professional networks.",
        "Active engagement across industry forums and director organizations."
    ],
    "Industry" => [
        "Deep industry expertise within the $industryText sector.",
        "Strong domain knowledge and competitive landscape insight.",
        "Significant operational understanding of the $industryText market.",
        "Experience navigating complex industry environments.",
        "Strong sector-specific leadership and strategic insight."
    ]
];

// ==============================
// IMPROVEMENT TEMPLATES — FIXED
// ==============================
$improvement_templates = [
    "Governance" => [
        "Expand formal governance experience through advisory or nonprofit boards.",
        "Gain additional exposure to board governance practices.",
        "Develop deeper familiarity with fiduciary responsibilities of directors.",
        "Increase involvement in governance committees.",
        "Pursue opportunities to participate in board governance programs."
    ],
    "Financial" => [
        "Develop deeper audit committee experience.",
        "Expand experience interpreting financial reporting and disclosures.",
        "Gain exposure to board-level financial oversight responsibilities.",
        "Strengthen expertise in audit and financial governance frameworks.",
        "Participate in financial governance or audit committee training."
    ],
    "Strategy" => [
        "Increase involvement in enterprise-level strategy discussions.",
        "Develop deeper experience shaping long-term corporate strategy.",
        "Expand strategic oversight experience at board or advisory level.",
        "Seek opportunities to guide strategic initiatives across organizations.",
        "Gain broader exposure to enterprise strategy development."
    ],
    // ✅ FIXED - Network now has correct network improvement phrases
    "Network" => [
        "Increase visibility within board-level professional networks.",
        "Build relationships with board search firms and governance leaders.",
        "Expand presence within governance and director communities.",
        "Participate in director networking organizations.",
        "Engage in board-level industry forums and events."
    ],
    "Leadership" => [
        "Develop stronger executive presence for board-level engagement.",
        "Seek opportunities to lead larger and more complex organizations.",
        "Expand cross-functional leadership experience.",
        "Build experience managing organizations through transformation.",
        "Pursue senior leadership roles with broader organizational scope."
    ],
    "Industry" => [
        "Deepen sector-specific knowledge within the $industryText industry.",
        "Expand operational experience across the $industryText market.",
        "Build stronger domain expertise through industry associations.",
        "Increase engagement with industry thought leadership.",
        "Pursue advisory roles within the $industryText sector."
    ]
];

// ==============================
// NARRATIVE SUMMARY TEMPLATES
// ==============================
$narrative_templates = [
    "public_ready" => [
        "Your profile reflects extensive leadership, governance experience, and strategic expertise. These capabilities closely align with those expected of public company directors.",
        "Your leadership experience and governance exposure position you strongly for corporate board roles, including public company boards.",
        "Your experience demonstrates strong alignment with the capabilities expected of experienced board directors."
    ],
    "advanced" => [
        "Your profile demonstrates strong executive leadership experience and strategic expertise. You are well positioned for private company boards and growth-stage organizations.",
        "Your leadership background and industry expertise position you well for advisory and private company board roles.",
        "Your experience reflects strong readiness for board service with opportunities to expand governance exposure."
    ],
    "emerging" => [
        "Your professional experience provides a strong foundation for board service.",
        "With additional governance exposure and board networking, your profile will become increasingly competitive for board roles.",
        "Developing further board governance experience will strengthen your readiness for director positions."
    ],
    "early" => [
        "Your professional background demonstrates strong leadership potential for future board service.",
        "With expanded governance exposure and board-level engagement, your readiness for board roles will continue to grow.",
        "Your experience provides a strong leadership foundation to build toward future board opportunities."
    ]
];

$final = (int)$final_score;
if ($final >= 85)      $narrative_key = "public_ready";
elseif ($final >= 70)  $narrative_key = "advanced";
elseif ($final >= 55)  $narrative_key = "emerging";
else                   $narrative_key = "early";

$narrative_pool    = $narrative_templates[$narrative_key];
$narrative_summary = $narrative_pool[array_rand($narrative_pool)];

// ==============================
// BENCHMARK TEMPLATES
// ==============================
// ==============================
// BENCHMARK DATASET
// ==============================
$benchmark_dataset = [
    "Micro Cap"  => ["Leadership" => 60, "Governance" => 40, "Financial" => 50, "Strategy" => 60, "Industry" => 65, "Network" => 40],
    "Small Cap"  => ["Leadership" => 65, "Governance" => 50, "Financial" => 60, "Strategy" => 65, "Industry" => 70, "Network" => 50],
    "Mid Cap"    => ["Leadership" => 70, "Governance" => 60, "Financial" => 65, "Strategy" => 70, "Industry" => 75, "Network" => 60],
    "Large Cap"  => ["Leadership" => 80, "Governance" => 70, "Financial" => 70, "Strategy" => 80, "Industry" => 80, "Network" => 70],
    "S&P 1500"   => ["Leadership" => 80, "Governance" => 75, "Financial" => 75, "Strategy" => 80, "Industry" => 80, "Network" => 75],
    "S&P 500"    => ["Leadership" => 85, "Governance" => 80, "Financial" => 80, "Strategy" => 85, "Industry" => 85, "Network" => 80],
];

// Candidate scores for benchmark comparison
$candidate_benchmark_scores = [
    "Leadership" => (float)$leadership,
    "Governance" => (float)$governance,
    "Financial"  => (float)$financial_score,
    "Strategy"   => (float)$strategy_score,
    "Industry"   => (float)$industry_score,
    "Network"    => (float)$network,
];

// Strength and gap label mapping
$strength_label_map = [
    "Leadership" => "executive leadership",
    "Governance" => "governance experience",
    "Financial"  => "financial oversight",
    "Strategy"   => "corporate strategy",
    "Industry"   => "industry expertise",
    "Network"    => "board-level network"
];

// Gap classification
// FIXED - matches docx spec
function classifyGap(float $gap): string {
    if ($gap >= 0)   return "comparable";
    if ($gap >= -10) return "slight_gap";
    if ($gap >= -25) return "developing";
    return "significant_gap";
}

// Calculate benchmark comparison for each level
$benchmark_comparisons = [];

foreach ($benchmark_dataset as $benchmark_name => $benchmark_scores) {

    $gaps           = [];
    $strength_areas = [];
    $gap_areas      = [];
    $abs_gaps       = [];

    foreach ($benchmark_scores as $dimension => $benchmark_score) {
        $candidate_score = $candidate_benchmark_scores[$dimension] ?? 0;
        $gap             = $candidate_score - $benchmark_score;
        $gaps[$dimension]    = $gap;
        $abs_gaps[]          = abs($gap);
        $classification      = classifyGap($gap);

        // ✅ ONLY strong = strength
        if ($classification === "comparable") {
            $strength_areas[] = $strength_label_map[$dimension];
        } else {
            $gap_areas[] = $strength_label_map[$dimension];
        }
    }

    $gap_count = count($gap_areas);
    $total_dimensions = count($benchmark_scores);

    // Readiness score for this benchmark
    $avg_gap         = array_sum($abs_gaps) / count($abs_gaps);
    $readiness_score = max(0, round(100 - $avg_gap));

    // Overall fit level for this benchmark
    $significant_gap_count = 0;

    foreach ($gaps as $g) {
        if ($g < -25) $significant_gap_count++;
    }

    // ✅ Base on readiness (PRIMARY)
    if      ($readiness_score >= 85) $fit_level = "strong";
    elseif  ($readiness_score >= 70) $fit_level = "moderate";
    elseif  ($readiness_score >= 55) $fit_level = "developing";
    else                             $fit_level = "not_ready";

    // ✅ Soft adjustment ONLY (no hard override)
    if ($fit_level === "moderate" && $significant_gap_count >= 2) {
        $fit_level = "developing";
    }

    // Hard downgrade: only if very high gaps OR severe gaps
    // Step-down logic (DOCX aligned)
    if ($gap_count >= 5 || $significant_gap_count >= 3) {

        if ($fit_level === "strong") {
            $fit_level = "moderate";
        } elseif ($fit_level === "moderate") {
            $fit_level = "developing";
        } elseif ($fit_level === "developing") {
            $fit_level = "not_ready";
        }

    }

    if (!empty($gap_areas) && $fit_level === "strong") {
        $fit_level = "moderate";
    }
   
    // Build natural language lists
    $strength_text = naturalList($strength_areas, "leadership experience");
    $gap_text = naturalList($gap_areas, "key areas");

    $strength_text = str_replace(", and", " and", $strength_text);
    $gap_text = str_replace(", and", " and", $gap_text);


    // Generate narrative based on fit level
    switch ($fit_level) {
        case "strong":
            $narrative = "You are well aligned with $benchmark_name boards, supported by your strengths in $strength_text.";
            break;
        case "moderate":
            if (!empty($gap_areas)) {
                $narrative = "Your experience aligns with many expectations for $benchmark_name boards, particularly in $strength_text, though $gap_text are still developing.";
            } else {
                $narrative = "Your experience aligns well with $benchmark_name board expectations, supported by your strengths in $strength_text.";
            }
            break;
        case "developing":
            if (!empty($gap_areas)) {
                $narrative = "You are progressing toward $benchmark_name board readiness, with strengths in $strength_text, while $gap_text remain below typical expectations.";
            } else {
                $narrative = "You are progressing toward $benchmark_name board readiness, with strengths in $strength_text.";
            }
            break;
        default:
            $narrative = "Additional experience in $gap_text would be required to align with $benchmark_name board expectations.";
            break;
    }

    $benchmark_comparisons[] = [
        "benchmark"       => $benchmark_name,
        "readiness_score" => $readiness_score,
        "fit_level"       => $fit_level,
        "strength_areas"  => $strength_areas,
        "gap_areas"       => $gap_areas,
        "narrative"       => $narrative
    ];
}

// ==============================
// SELECTION LOGIC
// ==============================
$score_map = [
    "Leadership" => $leadership,
    "Governance" => $governance,
    "Network"    => $network,
    "Industry"   => $industry_score,
    "Financial"  => $financial_score,
    "Strategy"   => $strategy_score
];

$strength_statements    = [];
$improvement_statements = [];

// Use S&P 500 as reference benchmark for gap analysis
$sp500_benchmark = $benchmark_dataset["S&P 500"];

foreach ($score_map as $dimension => $score) {

    $benchmark_score = $sp500_benchmark[$dimension] ?? 75;
    $gap             = $score - $benchmark_score;

    // Strengths — score >= 75 OR gap >= -5
    if (($score >= 75 || $gap >= -5) && isset($strength_templates[$dimension])) {
        $pool = $strength_templates[$dimension];
        $strength_statements[] = $pool[array_rand($pool)];
    }

    // Improvements — score < 65 OR gap < -15
    if (($score < 65 || $gap < -15) && isset($improvement_templates[$dimension])) {
        $pool = $improvement_templates[$dimension];
        $improvement_statements[] = $pool[array_rand($pool)];
    }
}

// Encode for DB
$strength_statements_json    = json_encode($strength_statements);
$improvement_statements_json = json_encode($improvement_statements);
$benchmark_statements_json   = json_encode($benchmark_comparisons);

// ==============================
// BOARD FIT OPPORTUNITIES
// ==============================

// Weight matrices for each board type
$board_type_weights = [
    "Public Company Board" => [
        "leadership"  => 0.35,
        "governance"  => 0.35,
        "financial"   => 0.15,
        "strategy"    => 0.10,
        "network"     => 0.05
    ],
    "Private Company Board" => [
        "leadership"  => 0.30,
        "industry"    => 0.25,
        "strategy"    => 0.20,
        "governance"  => 0.15,
        "network"     => 0.10
    ],
    "Startup / Growth Board" => [
        "strategy"    => 0.35,
        "leadership"  => 0.30,
        "industry"    => 0.20,
        "network"     => 0.10,
        "financial"   => 0.05
    ],
    "Audit Committee Role" => [
        "financial"   => 0.50,
        "governance"  => 0.25,
        "strategy"    => 0.15,
        "leadership"  => 0.10
    ],
    "Nonprofit Board" => [
        "governance"  => 0.35,
        "leadership"  => 0.30,
        "network"     => 0.20,
        "strategy"    => 0.15
    ],
    "Advisory Board" => [
        "industry"    => 0.35,
        "leadership"  => 0.30,
        "strategy"    => 0.20,
        "network"     => 0.15
    ]
];

// Candidate scores normalized
$candidate_scores = [
    "leadership"  => (float)$leadership,
    "governance"  => (float)$governance,
    "network"     => (float)$network,
    "industry"    => (float)$industry_score,
    "financial"   => (float)$financial_score,
    "strategy"    => (float)$strategy_score
];

// Calculate fit % for each board type
$board_fit_scores = [];
foreach ($board_type_weights as $board_type => $weights) {
    $fit = 0;
    foreach ($weights as $dimension => $weight) {
        $fit += ($candidate_scores[$dimension] ?? 0) * $weight;
    }
    $board_fit_scores[$board_type] = round($fit, 1);
}

// Sort by fit score descending
arsort($board_fit_scores);

// Pick all 6 for slider
$top3_boards = array_slice($board_fit_scores, 0, 6, true);

// Fit level label
// WITH
function fitLevel(float $score): string {
    if ($score >= 80) return "Strong Fit";
    if ($score >= 70) return "Competitive";
    if ($score >= 50) return "Moderate Fit";
    return "Developing";
}

// Narratives per board type
// Narratives per board type
$board_narratives = [
 
    "Public Company Board" => $governance >= 75 ? [
        "Your governance experience and executive leadership position you strongly for public company board roles, where fiduciary responsibility and strategic oversight are paramount.",
        "Your leadership depth and governance exposure align well with the expectations of public company boards.",
        "Your executive background and strong governance experience reflect alignment with public company director profiles."
    ] : [
        "Your executive leadership experience positions you as a developing candidate for public company board roles.",
        "Building on your leadership foundation, you are progressing toward public company board readiness.",
        "Your professional background provides a strong starting point for public company board candidacy."
    ],
 
    "Private Company Board" => ($leadership >= 70 && $industry_score >= 70) ? [
        "Your leadership experience and industry expertise align well with mid-market companies seeking experienced operators on their boards.",
        "Your operational background and strategic insight position you well for private company board roles focused on growth and transformation.",
        "Your executive experience makes you a strong candidate for private company boards seeking strategic and operational guidance."
    ] : [
        "Your developing leadership and industry experience provides a foundation for private company board candidacy.",
        "Building your industry and leadership profile will strengthen your fit for private company board roles.",
        "Your professional background is progressing toward the requirements of private company board service."
    ],
 
    "Startup / Growth Board" => ($strategy_score >= 70 && $industry_score >= 70) ? [
        "Your strategic leadership experience positions you well to support companies navigating scaling and expansion challenges.",
        "Your industry expertise and strategic background align well with growth-stage companies seeking experienced board advisors.",
        "Your experience driving strategic initiatives aligns well with startup and growth-stage board roles."
    ] : [
        "Your strategic experience is developing toward the requirements of growth-stage board roles.",
        "Building deeper strategy and industry expertise will strengthen your fit for startup advisory boards.",
        "Your professional background provides a starting point for startup and growth-stage board candidacy."
    ],
 
    "Audit Committee Role" => $financial_score >= 75 ? [
        "Your financial expertise makes you a strong candidate for audit committee oversight positions.",
        "Your financial oversight experience and strategic background align well with audit committee responsibilities.",
        "Your depth in financial governance positions you strongly for audit committee roles within corporate boards."
    ] : [
        "Your financial background is developing toward audit committee requirements.",
        "Expanding your financial oversight experience will strengthen your audit committee candidacy.",
        "Building deeper financial governance expertise will position you well for audit committee roles."
    ],
 
    "Nonprofit Board" => ($governance >= 65 && $board_fit_scores["Nonprofit Board"] >= 50) ? [
        "Your governance experience positions you well for nonprofit board leadership roles.",
        "Your professional background and governance exposure align with the expectations of nonprofit board directors.",
        "Your strategic and leadership capabilities position you well as a contributor to nonprofit board governance."
    ] : [
        "Nonprofit boards offer an excellent entry point for building formal governance experience.",
        "Your professional background aligns well with nonprofit boards seeking experienced executives.",
        "Nonprofit board service would provide valuable governance exposure to strengthen your overall board profile."
    ],
 
    // FIX: narrative condition was ($governance < 50 || $exp < 15) for the *positive early-stage* framing.
    // The logic is inverted vs other board types — here low scores = advisory-first narrative.
    // Gap must match: low governance/exp = "early stage" gap; high = experienced advisory gap.
    "Advisory Board" => ($governance < 50 || $exp < 15) ? [
        "Advisory board roles offer an ideal opportunity to build governance experience while contributing your industry expertise.",
        "Your professional background makes you well suited for advisory positions where domain knowledge is valued.",
        "Starting with advisory board roles will help you build the governance credentials needed for corporate board service."
    ] : [
        "Your industry expertise and strategic experience are assets for advisory board roles where domain knowledge is highly valued.",
        "Your operational background makes you a strong candidate for advisory positions supporting executive leadership teams.",
        "Your sector knowledge and leadership experience support your candidacy for advisory board opportunities."
    ]
 
];
 
$board_gaps = [
 
    "Public Company Board" => [
        "gap"    => $governance >= 75
                    ? "Expand public company board service experience"
                    : "Governance experience below public board threshold",
        "action" => $governance >= 75
                    ? "Pursue formal public company board appointments"
                    : "Serve on a private or nonprofit board first to build governance credentials"
    ],
 
    // FIX: gap now uses the same condition as the narrative ($leadership >= 70 && $industry_score >= 70)
    // instead of checking $network (a completely different variable).
    "Private Company Board" => [
        "gap"    => ($leadership >= 70 && $industry_score >= 70)
                    ? "Expand board-level network to access director opportunities"
                    : "Leadership and industry profile needs further development",
        "action" => ($leadership >= 70 && $industry_score >= 70)
                    ? "Engage with board search firms and director networking organizations"
                    : "Build deeper industry expertise and seek broader leadership roles"
    ],
 
    // FIX: gap now reflects the actual narrative condition instead of a static string.
    "Startup / Growth Board" => [
        "gap"    => ($strategy_score >= 70 && $industry_score >= 70)
                    ? "Direct startup ecosystem experience could be strengthened"
                    : "Strategy and industry expertise needs further development for growth-stage boards",
        "action" => ($strategy_score >= 70 && $industry_score >= 70)
                    ? "Join a startup advisory board to build early-stage company experience"
                    : "Develop deeper strategy expertise and engage with the startup ecosystem"
    ],
 
    "Audit Committee Role" => [
        "gap"    => $financial_score >= 75
                    ? "Expand formal audit committee board service"
                    : "Formal audit committee experience is developing",
        "action" => $financial_score >= 75
                    ? "Seek formal audit committee appointments on corporate boards"
                    : "Participate in audit committee training or join a nonprofit audit committee"
    ],
 
    // AFTER
    "Nonprofit Board" => [
        "gap"    => ($governance >= 65 && $board_fit_scores["Nonprofit Board"] >= 50)
                    ? "Expand nonprofit board leadership experience"
                    : "Nonprofit governance exposure is limited",
        "action" => ($governance >= 65 && $board_fit_scores["Nonprofit Board"] >= 50)
                    ? "Pursue nonprofit board chair or committee lead roles"
                    : "Volunteer for a nonprofit board or committee to build governance experience"
    ],
 
    // FIX: gap now matches the narrative — ($governance < 50 || $exp < 15) = early stage;
    // otherwise = experienced candidate seeking advisory roles.
    "Advisory Board" => [
        "gap"    => ($governance < 50 || $exp < 15)
                    ? "Formal board experience is at an early stage"
                    : "Advisory board network could be expanded further",
        "action" => ($governance < 50 || $exp < 15)
                    ? "Start with advisory roles to build board exposure and governance knowledge"
                    : "Leverage your expertise to seek advisory appointments in your sector"
    ]
 
];

// Build final board fit array
$board_fit = [];
foreach ($top3_boards as $board_type => $fit_score) {
    $narratives = $board_narratives[$board_type];
    $board_fit[] = [
        "type"      => $board_type,
        "fit_score" => $fit_score,
        "fit_level" => fitLevel($fit_score),
        "narrative" => $narratives[array_rand($narratives)],
        "gap"       => $board_gaps[$board_type]["gap"],
        "action"    => $board_gaps[$board_type]["action"]
    ];
}

$board_fit_json = json_encode($board_fit);

// ==============================
// SUMMARY TEMPLATE
// ==============================
if ($exp < 8) {
    $summary =
        "$name is an emerging professional in the $industryText sector with $exp years of experience in $expertiseText." .
        "\n\n" .
        "In their role as $designationText at $companyText, $lastName has contributed to strategic initiatives and cross-functional projects supporting business growth and operational excellence.";

} elseif ($exp < 18) {
    $summary =
        "$name is a senior executive with more than $exp years of leadership experience in the $industryText sector." .
        "\n\n" .
        "In roles including $designationText at $companyText, $lastName has led $teamDesc and delivered strategic initiatives across $geoText.";

} else {
    $summary =
        "$name is a seasoned executive with more than $exp years of leadership experience in the $industryText sector." .
        "\n\n" .
        "In roles including $designationText at $companyText, $lastName has led large organizations and driven strategic initiatives across global markets.";
}

// ==============================
// ESCAPE FOR SQL
// ==============================
$e = fn($v) => $conn->real_escape_string($v);

// ==============================
// INSERT QUERY
// ==============================
$sql = "INSERT INTO board_profiles (
    name, email, company, designation, linkedin, university,
    experience, role, industry, teams, budget,
    functional, certifications, geo, languages, committees, strengths_input, strategic_input,
    board_exp, board_served, board_years, training, risk_exp,
    financial, network, industry_slider, strategy,
    mentoring, international, time, recognition,
    leadership_score, governance_score, network_score,
    industry_score, financial_score, strategy_score,
    final_score,
    top_strengths, governance_summary, summary,
    degree, ma, expertise, board_interest, motivation,
    strength_statements, improvement_statements, benchmark_statements, narrative_summary, board_fit
) VALUES (
    '{$e($name)}', '{$e($email)}', '{$e($company)}', '{$e($designation)}', '{$e($linkedin)}', '{$e($university)}',
    '$experience', '{$e($role)}', '{$e($industry)}', '$teams', '$budget',
    '{$e($functional)}', '{$e($certifications)}', '{$e($geo)}', '{$e($languages)}', '{$e($committees)}', '{$e($strengths_input)}', '{$e($strategic_input)}',
    '{$e($board_exp)}', '$board_served', '$board_years', '$training', '$risk_exp',
    '$financial_slider', '$network_slider', '$industry_slider', '$strategy_slider',
    '$mentoring', '$international', '$time', '$recognition',
    '$leadership', '$governance', '$network',
    '$industry_score', '$financial_score', '$strategy_score',
    '$final_score',
    '{$e($top_strengths_json)}', '{$e($governance_summary)}', '{$e($summary)}',
    '{$e($degree)}', '{$e($ma)}', '[]', '{$e($board_interest)}', '{$e($motivation)}',
    '{$e($strength_statements_json)}', '{$e($improvement_statements_json)}', '{$e($benchmark_statements_json)}', '{$e($narrative_summary)}', '{$e($board_fit_json)}'
)";

// ==============================
// SEND EMAIL
// ==============================
$to      = "sameer@graylinemedia.com";
$subject = "New Board Profile Submission - $name";

$body = "
New board profile submitted:

--- BASIC INFO ---
Name:        $name
Company:     $companyText
Designation: $designationText
LinkedIn:    $linkedin
University:  $university
Degree:      $degree
Experience:  $exp years
Role:        $role
Industry:    $industryText
Team Size:   $teamDesc
Budget:      $budget

--- BACKGROUND ---
Functional Areas:  $expertiseText
Geographies:       $geoText
Languages:         " . implode(', ', json_decode($languages, true) ?? []) . "
Certifications:    " . implode(', ', json_decode($certifications, true) ?? []) . "

--- BOARD & GOVERNANCE ---
Board Experience:   $board_exp
Boards Served:      $board_served
Board Years:        $board_years
Governance Summary: $governance_summary
Committees:         " . implode(', ', $committeesArr) . "
Training:           $training
Risk Experience:    $risk_exp

--- NEW FIELDS ---
M&A Experience:  $ma
Board Interests: " . implode(', ', json_decode($board_interest, true) ?? []) . "
Motivation:      $motivation

--- SCORES ---
Leadership:  $leadership
Governance:  $governance
Network:     $network
Industry:    $industry_score
Financial:   $financial_score
Strategy:    $strategy_score
Final Score: $final_score

--- READINESS ---
Narrative: $narrative_summary

--- STRENGTHS ---
" . implode("\n", array_map(fn($s) => "• $s", $strength_statements)) . "

--- IMPROVEMENTS ---
" . implode("\n", array_map(fn($s) => "• $s", $improvement_statements)) . "

--- BENCHMARK COMPARISONS ---
" . implode("\n", array_map(fn($b) => "• {$b['benchmark']}: {$b['narrative']}", $benchmark_comparisons)) . "

--- BOARD FIT OPPORTUNITIES ---
" . implode("\n", array_map(fn($b) => "• {$b['type']} — {$b['fit_score']}% ({$b['fit_level']})\n  {$b['narrative']}\n  Gap: {$b['gap']}\n  Action: {$b['action']}", $board_fit)) . "

--- TOP STRENGTHS ---
" . implode(', ', $top_strengths) . "

--- SUMMARY ---
$summary
";

$headers  = "From: noreply@graylinexindia.com\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

mail($to, $subject, $body, $headers);

// ==============================
// SAVE & REDIRECT
// ==============================
if ($conn->query($sql)) {
    header("Location: /result/?id=" . $conn->insert_id);
    exit;
} else {
    die("SQL Error: " . $conn->error);
}

$conn->close();
?>