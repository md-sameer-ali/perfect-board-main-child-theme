<?php

// ==============================
// DB CONNECTION
// ==============================

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$conn = new mysqli(
    "127.0.0.1",   // Host
    "graylinexindia-pb",    // Username
    "jQfA1p4vKXTMyOJA1dBg",   // Password
    "graylinexindia-pb" // Database (IMPORTANT: no typo)
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// FIX 1: Use $conn->real_escape_string() for every string going into SQL
function safeStr($value, $default = '') {
    return isset($value) && $value !== '' ? trim($value) : $default;
}

// FIX 2: Check $_POST key exists before passing to safeInt
function safeInt($value, $default = 0) {
    return isset($value) && $value !== '' ? (int)$value : $default;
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
// GOVERNANCE
// ==============================
$board_exp_raw = safeInt($_POST['board_exp'] ?? 0);

if ($board_exp_raw == 0)       $board_exp = "None";
elseif ($board_exp_raw == 10)  $board_exp = "Advisory";
elseif ($board_exp_raw == 20)  $board_exp = "Private";
elseif ($board_exp_raw == 30)  $board_exp = "Public";
else                           $board_exp = "None";

// FIX 2: All $_POST accesses use ?? to avoid undefined key warnings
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
$degree_map = [
    'phd'      => 'PhD / JD / MD',
    'masters'  => 'MBA / Masters',
    'bachelors'=> 'Bachelors',
];

$degree = $degree_map[$_POST['degree'] ?? ''] ?? '';
$ma            = safeStr($_POST['ma'] ?? '');
$expertise     = json_encode($_POST['expertise'] ?? []);
$board_interest = json_encode($_POST['board_interest'] ?? []);
$motivation    = safeStr($_POST['motivation'] ?? '');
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

// ==============================
// GOVERNANCE SUMMARY
// ==============================
// ==============================
// GOVERNANCE SUMMARY
// ==============================
switch ($board_exp) {
    case "Advisory": $governance_summary = "advisory board experience"; break;
    case "Private":  $governance_summary = "private company board service"; break;
    case "Public":   $governance_summary = "public company board experience"; break;
    default:         $governance_summary = "developing governance exposure"; break;
}

if (!empty($_POST['committees'])) {
    $governance_summary .= " including committee oversight";
}

// ==============================
// SAFE VALUES FOR SUMMARY TEXT
// ==============================
$exp             = (int)$experience;
$industryText    = !empty($industry)     ? $industry     : "the industry";
$companyText     = !empty($company)      ? $company      : "their organization";
$designationText = !empty($designation)  ? $designation  : "senior leadership roles";
$teamText        = !empty($teams)        ? $teams        : "cross-functional teams";

$functionalArr  = json_decode($functional, true) ?? [];
$functionalText = !empty($functionalArr) ? implode(", ", $functionalArr) : "multiple business areas";

$geoArr  = json_decode($geo, true) ?? [];
$geoText = !empty($geoArr) ? implode(", ", $geoArr) : "key markets";

$governanceText = $governance_summary;
$strengthText   = !empty($top_strengths)      ? implode(", ", $top_strengths) : "leadership and strategic thinking";

// ==============================
// TEMPLATE LOGIC
// ==============================
if ($exp < 8) {
    $summary = "$name is an emerging leader in the $industryText sector with $exp years of professional experience.\n\nThey have developed expertise in $functionalText and have contributed to strategic initiatives within $companyText. Their experience includes collaborating with $teamText and supporting business growth initiatives.\n\n$name brings strengths in $strengthText and is building governance exposure while developing relationships within the board and executive community.";
} elseif ($exp < 18) {
    $summary = "$name is a senior executive with over $exp years of leadership experience in the $industryText sector.\n\nThey have held leadership roles including $designationText at $companyText, overseeing teams of $teamText and driving strategic initiatives across $geoText.\n\nTheir expertise includes $functionalText. $name brings strengths in $strengthText and governance exposure through $governanceText, positioning them well for board roles in $industryText.";
} else {
    $summary = "$name is a seasoned executive and board candidate with over $exp years of leadership experience in the $industryText sector.\n\nThey have held senior leadership roles including $designationText at $companyText, leading large organizations and driving strategic transformation across global markets.\n\n$name's expertise includes $functionalText. Their governance experience includes $governanceText, and they bring strengths in $strengthText, including oversight of strategy, financial performance, and organizational growth.";
}

// ==============================
// FIX 1: Escape ALL string values before inserting into SQL
// ==============================
$e = fn($v) => $conn->real_escape_string($v);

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
    degree, ma, expertise, board_interest, motivation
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
    '{$e($degree)}', '{$e($ma)}', '{$e($expertise)}', '{$e($board_interest)}', '{$e($motivation)}'
)";
// ==============================
// SEND EMAIL
// ==============================
$to      = "sameer@graylinemedia.com"; // change this
$subject = "New Board Profile Submission - $name";

$body = "
New board profile submitted:

--- BASIC INFO ---
Name:        $name
Company:     $company
Designation: $designation
LinkedIn:    $linkedin
University:  $university
Degree:      $degree
Experience:  $experience years
Role:        $role
Industry:    $industry
Team Size:   $teams
Budget:      $budget

--- BACKGROUND ---
Functional Areas:  $functionalText
Geographies:       $geoText
Languages:         " . implode(', ', json_decode($languages, true) ?? []) . "
Certifications:    " . implode(', ', json_decode($certifications, true) ?? []) . "

--- BOARD & GOVERNANCE ---
Board Experience:  $board_exp
Boards Served:     $board_served
Board Years:       $board_years
Governance Summary: $governance_summary
Committees:        " . implode(', ', json_decode($committees, true) ?? []) . "
Training:          $training
Risk Experience:   $risk_exp

--- NEW FIELDS ---
M&A Experience:    $ma
Expertise:         " . implode(', ', json_decode($expertise, true) ?? []) . "
Board Interests:   " . implode(', ', json_decode($board_interest, true) ?? []) . "
Motivation:        $motivation

--- SCORES ---
Leadership:  $leadership
Governance:  $governance
Network:     $network
Industry:    $industry_score
Financial:   $financial_score
Strategy:    $strategy_score
Final Score: $final_score

--- TOP STRENGTHS ---
" . implode(', ', $top_strengths) . "

--- SUMMARY ---
$summary
";

$headers = "From: noreply@graylinexindia.com\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

mail($to, $subject, $body, $headers);
if ($conn->query($sql)) {
    header("Location: /result/?id=" . $conn->insert_id);
    exit;
} else {
    die("SQL Error: " . $conn->error);
}

$conn->close();
?>