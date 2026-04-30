<?php
/* Template Name: Result Page */

get_header();
$directory = get_stylesheet_directory_uri();
$conn = new mysqli(
    "127.0.0.1",   // Host
    "graylinexindia-pb",    // Username
    "jQfA1p4vKXTMyOJA1dBg",   // Password
    "graylinexindia-pb" // Database (IMPORTANT: no typo)
);

if ($conn->connect_error) {
    echo "DB Error: " . $conn->connect_error;
    exit;
}

// ================= GET ID =================
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$id) {
    echo "Invalid ID";
    exit;
}

// ================= QUERY =================
$query = "SELECT * FROM board_profiles WHERE id = $id";
$result = $conn->query($query);

if (!$result) {
    echo "SQL Error: " . $conn->error;
    exit;
}

$data = $result->fetch_object();

if (!$data) {
    echo "<h3>No data found</h3>";
    exit;
}

// ================= BASIC DATA =================
$name        = $data->name        ?? '';
$designation = $data->designation ?? '';
$experience  = isset($data->experience)   ? (int)$data->experience   : 0;
$industry    = $data->industry    ?? '';
$score       = isset($data->final_score)  ? (int)$data->final_score  : 0;
$summary     = $data->summary     ?? '';
$linkedin    = $data->linkedin    ?? '';
$degree      = $data->degree      ?? '';
$university  = $data->university  ?? '';

// ================= JSON FIELDS =================
$geo            = !empty($data->geo)            ? json_decode($data->geo,            true) : [];
$functional     = !empty($data->functional)     ? json_decode($data->functional,     true) : [];
$certifications = !empty($data->certifications) ? json_decode($data->certifications, true) : [];
$top_strengths  = !empty($data->top_strengths)  ? json_decode($data->top_strengths,  true) : [];

// ================= NEW JSON FIELDS =================
$strength_statements    = !empty($data->strength_statements)    ? json_decode($data->strength_statements,    true) : [];
$improvement_statements = !empty($data->improvement_statements) ? json_decode($data->improvement_statements, true) : [];
$benchmark_statements   = !empty($data->benchmark_statements)   ? json_decode($data->benchmark_statements,   true) : [];

// Ensure arrays
$geo                    = is_array($geo)                    ? $geo                    : [];
$functional             = is_array($functional)             ? $functional             : [];
$certifications         = is_array($certifications)         ? $certifications         : [];
$top_strengths          = is_array($top_strengths)          ? $top_strengths          : [];
$strength_statements    = is_array($strength_statements)    ? $strength_statements    : [];
$improvement_statements = is_array($improvement_statements) ? $improvement_statements : [];
$benchmark_statements   = is_array($benchmark_statements)   ? $benchmark_statements   : [];

// ================= NARRATIVE =================
$narrative_summary = $data->narrative_summary ?? '';

// ================= BOARD FIT =================
$board_fit = !empty($data->board_fit) ? json_decode($data->board_fit, true) : [];
$board_fit = is_array($board_fit) ? $board_fit : [];

// ================= FORMATTED TEXT =================
$geoText        = !empty($geo)            ? implode(", ", $geo)            : "";
$functionalText = !empty($functional)     ? implode(", ", $functional)     : "";
$certText       = !empty($certifications) ? implode(", ", $certifications) : "";

// ================= BOARD LEVEL LABEL =================
if ($score >= 85)      $level = "Public Company Ready";
elseif ($score >= 70)  $level = "Advanced Board Candidate";
elseif ($score >= 55)  $level = "Emerging Board Candidate";
else                   $level = "Early Board Candidate";


?>

    <section class="information_about_scoring">
        <div class="container2">
            <div class="information_about_area">
                <div class="row row-gap-5">

                    <!-- ================= LEFT ================= -->
                    <div class="col-xl-3">
                        <div class="profile_information_area">

                            <div class="profile_area common_shadow_box">
                                <div class="user_profile_image">
                                    <img src="<?php echo $directory; ?>/img/profile.png">
                                </div>

                                <div class="user_profile_name">
                                    <h3><?php echo esc_html($name); ?></h3>
                                    <p class="user_designation">
                                        <?php echo esc_html($designation ?: "Executive"); ?> |
                                        <?php echo esc_html($industry); ?> | Board Candidate
                                    </p>
                                </div>
                            </div>

                            <div class="common_shadow_box score_box_info_area">
                                <h3>Director Information</h3>

                                <!-- SUMMARY -->
                                <?php if (!empty($summary)) : ?>
                                    <p><?php echo nl2br(esc_html($summary)); ?></p>
                                <?php endif; ?>

                                <div class="underline_para">
                                    <ul>

                                        <?php if (!empty($experience)) : ?>
                                            <li><strong>Executive Experience:</strong> <?php echo $experience; ?> Years</li>
                                        <?php endif; ?>

                                        <?php if (!empty($designation)) : ?>
                                            <li><strong>Highest Leadership Role:</strong> <?php echo esc_html($designation); ?></li>
                                        <?php endif; ?>

                                        <?php if (!empty($industry)) : ?>
                                            <li><strong>Primary Industry:</strong> <?php echo esc_html($industry); ?></li>
                                        <?php endif; ?>

                                        <?php if (!empty($geo)) : ?>
                                            <li><strong>Global Experience:</strong> <?php echo esc_html(implode(", ", $geo)); ?></li>
                                        <?php endif; ?>

                                    </ul>
                                </div>

                                <!-- EDUCATION -->
                                <?php if (!empty($degree) || !empty($university)) : ?>
                                    <p>
                                        <strong>Education:</strong>
                                        <?php echo esc_html($degree); ?>
                                        <?php if (!empty($university)) : ?>
                                            – <?php echo esc_html($university); ?>
                                        <?php endif; ?>
                                    </p>
                                <?php endif; ?>

                                <!-- CERTIFICATIONS -->
                                <?php if (!empty($certifications)) : ?>
                                    <p>
                                        <strong>Professional Certifications:</strong>
                                        <?php echo esc_html(implode(", ", $certifications)); ?>
                                    </p>
                                <?php endif; ?>

                                <!-- LINKEDIN -->
                                <?php if (!empty($linkedin)) : ?>
                                    <p>
                                        <strong>LinkedIn:</strong>
                                        <a href="<?php echo esc_url($linkedin); ?>" target="_blank">
                                            <?php echo esc_html($linkedin); ?>
                                        </a>
                                    </p>
                                <?php endif; ?>

                                <!-- DOWNLOAD BUTTON (always show or conditionally if needed) -->
                                <div class="download_button">
                                    <a href="#" class="common_btn common_btn_with_icon px-3 py-2">
                                        Download Board Profile
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20">
                                            <g transform="translate(-2 -2)">
                                                <path d="M21,15v4a2,2,0,0,1-2,2H5a2,2,0,0,1-2-2V15" fill="none"
                                                    stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                                <path d="M7,10l5,5,5-5" fill="none"
                                                    stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                                <line y1="12" transform="translate(12 3)"
                                                    fill="none" stroke="#fff" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2" />
                                            </g>
                                        </svg>
                                    </a>
                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- ================= RIGHT ================= -->
                    <div class="col-xl-9">
                        <div class="big_information_area">
                            <div class="row row-gap-5">
                                <div class="col-lg-6">
                                    <div class="sc_fr_column_wrapper">
                                        <div class="common_shadow_box score_box_info_area">
                                            <div class="graph_showcase_area d-flex justify-content-between align-items-center">
                                                <div class="graph_showcase_content">
                                                    <h3>Board Readiness Score</h3>
                                                    <p class="mb-0">
                                                        <strong>Board Readiness Level</strong>
                                                        <?php echo esc_html($level); ?>
                                                    </p>
                                                </div>
                                                <div id="gaugeChartSmall" class="gaugeChartSmall"></div>
                                            </div>

                                            <?php if (!empty($narrative_summary)): ?>
                                                <p><?php echo esc_html($narrative_summary); ?></p>
                                            <?php endif; ?>

                                            <?php if (!empty($benchmark_statements)): ?>
                                                <p>
                                                    <strong>Benchmark Comparison</strong><br>
                                                    <?php echo esc_html($benchmark_statements[0]); ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="common_shadow_box score_box_info_area">
                                            <h3>Score Breakdown</h3>
                                            <p>Your Board Readiness Score is calculated based on the following
                                                dimensions:
                                            </p>
                                            <div id="spiderChart" class="spiderChart"></div>
                                            <ul>
                                                <li> <strong>Governance Experience</strong> — Experience serving on
                                                    boards or
                                                    governance committees</li>
                                                <li> <strong>Leadership Experience</strong> — Executive leadership roles
                                                    and
                                                    organizational responsibility</li>
                                                <li> <strong>Strategic Expertise</strong> — Involvement in corporate
                                                    strategy and
                                                    transformation</li>
                                                <li> <strong>Financial Literacy</strong> — Oversight of financial
                                                    performance,
                                                    reporting, and risk</li>
                                                <li> <strong>Industry Expertise</strong> — Depth of domain knowledge
                                                    within a
                                                    specific industry</li>
                                                <li> <strong>Network & Reputation</strong> — Professional influence and
                                                    board-level network
                                                    strength</li>
                                            </ul>
                                            <p>Each dimension contributes to your overall readiness score.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="sc_sc_column_wrapper">

                                        <!-- STRENGTHS -->
                                        <div class="common_shadow_box score_box_info_area strengths_wrapper ci_box_content">
                                            <h3>Strengths</h3>
                                            <p>Your professional background highlights several capabilities that boards actively seek when evaluating new directors.</p>
                                            <ul>
                                                <?php foreach ($strength_statements as $s): ?>
                                                    <li><?php echo htmlspecialchars($s) ?></li>
                                                <?php endforeach; ?>
                                                <?php if (empty($strength_statements)): ?>
                                                    <li>Continue developing your leadership and governance capabilities for board roles.</li>
                                                <?php endif; ?>
                                            </ul>
                                            <p>These strengths position you well for roles involving strategy, governance oversight, and financial stewardship.</p>
                                        </div>

                                        <!-- IMPROVEMENTS -->
                                        <div class="common_shadow_box score_box_info_area improvement_wrapper ci_box_content">
                                            <h3>Areas of Improvement</h3>
                                            <p>While your executive leadership background is strong, a few areas could further strengthen your board candidacy.</p>
                                            <ul>
                                                <?php foreach ($improvement_statements as $s): ?>
                                                    <li><?php echo htmlspecialchars($s) ?></li>
                                                <?php endforeach; ?>
                                                <?php if (empty($improvement_statements)): ?>
                                                    <li>Your profile is well-rounded across key board readiness dimensions.</li>
                                                <?php endif; ?>
                                            </ul>
                                            <p>Improving these areas will strengthen your credibility for both private and public company board roles.</p>
                                        </div>

                                        <!-- BENCHMARKS -->
                                         <?php if (!empty($benchmark_statements)): ?>
                                            <div class="common_shadow_box score_box_info_area">
                                                <h3>Benchmark Comparison</h3>
                                                <?php foreach ($benchmark_statements as $s): ?>
                                                    <p><?php echo htmlspecialchars($s) ?></p>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>

                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="common_shadow_box score_box_info_area">
                                        <h3>Actionable Insights</h3>
                                        <p>PerfectBoard provides targeted recommendations to help strengthen your board
                                            candidacy.</p>
                                        <div class="scoring_points_wrapper">
                                            <div class="scoring_points_area">
                                                <div class="insight_icon">
                                                    <img src="<?php echo $directory; ?>/img/in.svg" alt="img">
                                                </div>
                                                <p><strong>Expand Board-Level Relationships</strong> <br>
                                                    Build relationships with current board members, governance
                                                    professionals, and executive search firms specializing in board
                                                    placements.</p>
                                            </div>
                                            <div class="scoring_points_area">
                                                <div class="insight_icon">
                                                    <img src="<?php echo $directory; ?>/img/in2.svg" alt="img">
                                                </div>
                                                <p><strong>Gain Governance Experience </strong> <br>
                                                    Consider serving on advisory boards, nonprofit boards, or startup boards to build governance experience.</p>
                                            </div>
                                            <div class="scoring_points_area">
                                                <div class="insight_icon">
                                                    <img src="<?php echo $directory; ?>/img/in3.svg" alt="img">
                                                </div>
                                                <p><strong>Complete Governance Certification </strong> <br>
                                                    Completing the NACD Directorship Certification program can strengthen your governance credentials.</p>
                                            </div>
                                            <div class="scoring_points_area">
                                                <div class="insight_icon">
                                                    <img src="<?php echo $directory; ?>/img/in4.svg" alt="img">
                                                </div>
                                                <p><strong>Develop Audit Committee Expertise</strong> <br>
                                                    Deepening financial oversight experience positions you well for audit committee roles.</p>
                                            </div>
                                            <div class="scoring_points_area">
                                                <div class="insight_icon">
                                                    <img src="<?php echo $directory; ?>/img/in5.svg" alt="img">
                                                </div>
                                                <p><strong>Increase Industry Visibility </strong> <br>
                                                    Speaking at industry conferences and publishing thought leadership can enhance your reputation and board visibility.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- BOARD FIT OPPORTUNITIES -->
                                    <?php if (!empty($board_fit)): ?>
                                        <div class="col-12">
                                            <div class="common_shadow_box score_box_info_area">
                                                <h3>Board Fit Opportunities</h3>
                                                <p>Based on your profile, PerfectBoard has identified the board opportunities where you are most competitive today.</p>
                                                <div class="board_fit_wrapper">
                                                    <?php foreach ($board_fit as $fit): ?>
                                                        <div class="board_fit_card">
                                                            <div class="board_fit_header">
                                                                <h4><?php echo htmlspecialchars($fit['type']) ?></h4>
                                                                <span class="fit_badge fit_badge_<?php echo strtolower(str_replace([' ', '/'], '_', $fit['fit_level'])) ?>">
                                                                    <?php echo htmlspecialchars($fit['fit_level']) ?>
                                                                </span>
                                                            </div>
                                                            <div class="fit_score_bar">
                                                                <div class="fit_score_fill" style="width: <?php echo $fit['fit_score'] ?>%"></div>
                                                            </div>
                                                            <p class="fit_score_label"><?php echo $fit['fit_score'] ?>% Fit</p>
                                                            <p class="fit_narrative"><?php echo htmlspecialchars($fit['narrative']) ?></p>
                                                            <div class="fit_gap_action">
                                                                <p><strong>Gap:</strong> <?php echo htmlspecialchars($fit['gap']) ?></p>
                                                                <p><strong>Action:</strong> <?php echo htmlspecialchars($fit['action']) ?></p>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    

<?php
get_footer(); ?>