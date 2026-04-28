<?php
// Template Name: Multistep Form

get_header();

$directory = get_stylesheet_directory_uri();

?>

    

    <section id="introScreen" class="first_information_wrapper text-center">
        <div class="container">
            <div class="first_information_area">
                <div class="row justify-content-center">
                    <div class="col-xl-9">
                        <div class="common_title_area mb-4 mb-md-5">
                            <h1>Board Readiness Assessment</h1>

                            <p>Understand your readiness for corporate board service and generate a professional board
                                profile.</p>
                        </div>
                    </div>
                </div>
                <div class="estimate_time_wrapper">
                    <div class="estimate_time_content">
                        <img src="<?php echo $directory; ?>/img/time-quarter-past.svg" alt="">
                        <p>ESTIMATED COMPLETION TIME: <span>8 MINUTES</span></p>
                    </div>
                </div>

                <div class="common_title_area ci_box_content ci_box_content_flex common_border_box">
                    <h3 class="custom_title_for_box">What you will receive:</h3>
                    <ul>
                        <li>Board Readiness Score</li>
                        <li>Benchmark vs S&P 500 Directors</li>
                        <li>Personalized Insights</li>
                    </ul>
                </div>

                <div>
                    <button id="startAssessment" class="common_btn">
                        START ASSESSMENT
                    </button>
                </div>
            </div>
        </div>
    </section>

    <div id="formWrapper" class="container-fluid assessment-wrapper d-none">
        <div class="row g-4 flex-wrap-reverse">

            <!-- LEFT FORM -->
            <div class="col-lg-8">
                <div class="card  form_upper_wrapper contact_form_area_main">

                    <form action="<?php echo get_stylesheet_directory_uri(); ?>/save-profile.php" method="POST" id="multiStepForm" novalidate>



                        <!-- STEP 1 -->
                        <div class="form-step active">

                            <h2 class="form_step_title">Executive Profile</h2>
                            <div class="inner_form_area">
                                <div class="row gx-xl-5 gy-3">

                                    <!-- First Name -->
                                    <div class="col-md-6">
                                        <div class="input_area">
                                            <label class="form-label">
                                                First Name
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Enter your first name"></i>
                                            </label>
                                            <input type="text" class="form-control" name="first_name" placeholder="Jane"
                                                required>
                                        </div>
                                    </div>

                                    <!-- Last Name -->
                                    <div class="col-md-6">
                                        <div class="input_area">
                                            <label class="form-label">
                                                Last Name
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Enter your last name"></i>
                                            </label>
                                            <input type="text" class="form-control" name="last_name" placeholder="Smith"
                                                required>
                                        </div>
                                    </div>

                                    <!-- Company -->
                                    <div class="col-md-6">
                                        <div class="input_area">
                                            <label class="form-label">
                                                Company Name
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Your current company"></i>
                                            </label>
                                            <input type="text" class="form-control" name="company"
                                                placeholder="Microsoft">
                                        </div>
                                    </div>

                                    <!-- Designation -->
                                    <div class="col-md-6">
                                        <div class="input_area">
                                            <label class="form-label">
                                                Designation
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Your current role"></i>
                                            </label>
                                            <input type="text" class="form-control" name="designation"
                                                placeholder="Chief Financial Officer">
                                        </div>
                                    </div>

                                    <!-- Experience -->
                                    <div class="col-md-6">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Years of Executive Experience
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select your experience level"></i>
                                            </label>
                                            <select class="form-control select2" name="experience" required>
                                                <option value="" selected disabled>Select experience</option>
                                                <option value="5">5 Years</option>
                                                <option value="10">10 Years</option>
                                                <option value="15">15 Years</option>
                                                <option value="20">20 Years</option>
                                                <option value="25">25 Years</option>
                                                <option value="30">30+ Years</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Industry -->
                                    <div class="col-md-6">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Primary Industry
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select your industry"></i>
                                            </label>
                                            <select class="form-control select2" name="industry_profile" required>
                                                <option value="" selected disabled>Select industry</option>
                                                <option>Technology</option>
                                                <option>Finance</option>
                                                <option>Healthcare</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- LinkedIn -->
                                    <div class="col-12">
                                        <div class="input_area">
                                            <label class="form-label">
                                                LinkedIn Profile
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Paste your LinkedIn URL"></i>
                                            </label>
                                            <input type="text" class="form-control" name="linkedin"
                                                placeholder="linkedin.com/jane-smith">
                                        </div>
                                    </div>

                                    <!-- Functional Expertise -->
                                    <div class="col-md-6">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Functional Expertise
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select multiple areas"></i>
                                            </label>
                                            <select class="form-control select2-multiple" name="functional[]" multiple>
                                                <option>Finance</option>
                                                <option>Strategy</option>
                                                <option>Marketing</option>
                                                <option>Operations</option>
                                                <option>Technology</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Geographic -->
                                    <div class="col-md-6">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Geographic Experience
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select regions you've worked in"></i>
                                            </label>
                                            <select class="form-control select2-multiple" name="geo[]" multiple>
                                                <option>US</option>
                                                <option>Canada</option>
                                                <option>North America</option>
                                                <option>Latin America</option>
                                                <option>South America</option>
                                                <option>Central America</option>

                                                <option>Europe</option>
                                                <option>Western Europe</option>
                                                <option>Eastern Europe</option>
                                                <option>Northern Europe</option>
                                                <option>Southern Europe</option>

                                                <option>Asia</option>
                                                <option>South Asia</option>
                                                <option>Southeast Asia</option>
                                                <option>East Asia</option>
                                                <option>Central Asia</option>
                                                <option>Middle East</option>

                                                <option>Africa</option>
                                                <option>North Africa</option>
                                                <option>Sub-Saharan Africa</option>

                                                <option>Australia</option>
                                                <option>New Zealand</option>
                                                <option>Oceania</option>

                                                <option>Global</option>
                                                <option>Remote / Distributed</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Languages -->
                                    <div class="col-md-6">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Languages Spoken
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select languages you speak"></i>
                                            </label>
                                            <select class="form-control select2-multiple" name="languages[]" multiple>
                                                <option>English</option>
                                                <option>Spanish</option>
                                                <option>Hindi</option>
                                                <option>Bengali</option>
                                                <option>Urdu</option>
                                                <option>Punjabi</option>
                                                <option>Tamil</option>
                                                <option>Telugu</option>
                                                <option>Marathi</option>
                                                <option>Gujarati</option>
                                                <option>Kannada</option>
                                                <option>Malayalam</option>

                                                <option>Mandarin Chinese</option>
                                                <option>Cantonese</option>
                                                <option>Japanese</option>
                                                <option>Korean</option>

                                                <option>French</option>
                                                <option>German</option>
                                                <option>Italian</option>
                                                <option>Portuguese</option>
                                                <option>Dutch</option>
                                                <option>Greek</option>
                                                <option>Polish</option>
                                                <option>Russian</option>
                                                <option>Ukrainian</option>
                                                <option>Turkish</option>

                                                <option>Arabic</option>
                                                <option>Persian (Farsi)</option>
                                                <option>Hebrew</option>

                                                <option>Swahili</option>
                                                <option>Zulu</option>
                                                <option>Afrikaans</option>

                                                <option>Thai</option>
                                                <option>Vietnamese</option>
                                                <option>Indonesian</option>
                                                <option>Malay</option>
                                                <option>Filipino (Tagalog)</option>

                                                <option>Norwegian</option>
                                                <option>Swedish</option>
                                                <option>Danish</option>
                                                <option>Finnish</option>
                                                <option>Icelandic</option>

                                                <option>Irish</option>
                                                <option>Welsh</option>
                                                <option>Scottish Gaelic</option>

                                                <option>Other</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Degree -->
                                    <div class="col-md-6">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Highest Degree
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select your highest qualification"></i>
                                            </label>
                                            <select class="form-control select2" name="degree">
                                                <option value="">Select degree</option>
                                                <option value="phd">PhD / JD / MD</option>
                                                <option value="masters">MBA / Masters</option>
                                                <option value="bachelors">Bachelors</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- University -->
                                    <div class="col-md-6">
                                        <div class="input_area">
                                            <label class="form-label">
                                                University
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Enter your university"></i>
                                            </label>
                                            <input type="text" class="form-control" name="university"
                                                placeholder="Northwestern Kellogg">
                                        </div>
                                    </div>

                                    <!-- Certifications -->
                                    <div class="col-md-6">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Additional Certifications
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select certifications"></i>
                                            </label>
                                            <select class="form-control select2-multiple" name="certifications[]"
                                                multiple>
                                                <option>CPA</option>
                                                <option>CFA</option>
                                                <option>NACD</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <!-- STEP 2 -->
                        <div class="form-step">

                            <h2 class="form_step_title">Leadership Experience</h2>

                            <div class="inner_form_area">
                                <div class="row gx-xl-5 gy-3">

                                    <!-- Highest Leadership Role -->
                                    <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Highest Leadership Role Held
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Enter your highest leadership position"></i>
                                            </label>
                                            <select class="form-control select2" name="role" required>
                                                <option value="" selected disabled>Select role</option>
                                                <option value="director">Director</option>
                                                <option value="vp">VP</option>
                                                <option value="svp">SVP</option>
                                                <option value="c_suite">C-Suite</option>
                                                <option value="ceo">CEO / Founder</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Teams Managed -->
                                    <div class="col-md-6">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Teams Managed at Peak
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select team size managed"></i>
                                            </label>
                                            <select class="form-control select2" name="teams">
                                                <option value="">Select team size</option>
                                                <option value="10">10</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                                <option value="200">200</option>
                                                <option value="500">500</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Budget Responsibility -->
                                    <div class="col-md-6">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Budget Responsibility
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select budget handled"></i>
                                            </label>
                                            <select class="form-control select2" name="budget">
                                                <option value="">Select budget</option>
                                                <option value="1000000">$1M</option>
                                                <option value="10000000">$10M</option>
                                                <option value="50000000">$50M</option>
                                                <option value="100000000">$100M</option>
                                                <option value="500000000">$500M</option>
                                                <option value="1000000000">$1B+</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Strategic Initiatives -->
                                    <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Have you led strategic initiatives?
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select your experience level"></i>
                                            </label>
                                            <select class="form-control select2" name="strategy">
                                                <option value="" selected>Select option</option>
                                                <option value="1">Never</option>
                                                <option value="2">Rarely</option>
                                                <option value="3">Occasionally</option>
                                                <option value="4">Often</option>
                                                <option value="5">Frequently</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- M&A Experience -->
                                    <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">
                                                M&A Experience
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select your M&A experience"></i>
                                            </label>
                                            <select class="form-control select2" name="ma">
                                                <option value="">Select experience</option>
                                                <option>None</option>
                                                <option>Some involvement</option>
                                                <option>Led transactions</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <!-- STEP 3 -->
                        <div class="form-step">

                            <h2 class="form_step_title">Governance Experience</h2>

                            <div class="inner_form_area">
                                <div class="row gx-xl-5 gy-3">

                                    <!-- Served on Board -->
                                    <div class="col-md-6">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Have you served on a board?
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select your board experience"></i>
                                            </label>
                                            <select class="form-control select2" name="board_exp" required>
                                                <option value="" selected disabled>Select option</option>
                                                <option value="0">None</option>
                                                <option value="10">Advisory</option>
                                                <option value="20">Private Board</option>
                                                <option value="30">Public Board</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Number of Boards -->
                                    <div class="col-md-6">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Number of Boards Served
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select number of boards"></i>
                                            </label>
                                            <input type="number" class="form-control" name="board_served" min="0"
                                                max="50">
                                        </div>
                                    </div>

                                    <!-- Board Types -->
                                    <!-- <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Board Types Served
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select board types"></i>
                                            </label>
                                            <select class="form-control select2" name="board_type">
                                                <option value="">Select type</option>
                                                <option>Public Company</option>
                                                <option>Private Company</option>
                                                <option>Nonprofit</option>
                                            </select>
                                        </div>
                                    </div> -->

                                    <!-- Committees -->
                                    <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Committees Served On
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select committees"></i>
                                            </label>
                                            <select class="form-control select2-multiple" name="committees[]" multiple>
                                                <option>Audit Committee</option>
                                                <option>Compensation Committee</option>
                                                <option>Governance Committee</option>
                                                <option>Risk Committee</option>
                                                <option>Technology Committee</option>
                                                <option>ESG Committee</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Years Experience -->
                                    <div class="col-md-6">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Years of Board Experience
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select years of experience"></i>
                                            </label>
                                            <input type="number" class="form-control" name="board_years" min="0"
                                                max="100">
                                        </div>
                                    </div>

                                    <!-- Governance Training -->
                                    <div class="col-md-6">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Governance Training Completed
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select training"></i>
                                            </label>
                                            <select class="form-control select2" name="training">
                                                <option value="">Select training</option>
                                                <option value="0">None</option>
                                                <option value="5">Workshop</option>
                                                <option value="10">Certification</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Risk Experience -->
                                    <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Experience Overseeing Enterprise Risk
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select experience level"></i>
                                            </label>
                                            <select class="form-control select2" name="risk_exp">
                                                <option value="">Select option</option>
                                                <option value="0">None</option>
                                                <option value="3">Limited</option>
                                                <option value="5">Direct</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <!-- STEP 4 -->
                        <div class="form-step">

                            <h2 class="form_step_title">Board Competency</h2>

                            <div class="inner_form_area">
                                <div class="row gy-4">

                                    <!-- SLIDER ITEM -->
                                    <div class="col-12">
                                        <div class="range_area" data-name="financial">
                                            <label class="form-label">
                                                Comfort Reviewing Financial Statements
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Rate your comfort level"></i>
                                            </label>

                                            <div class="range_wrapper">
                                                <div class="range_track">
                                                    <div class="range_fill"></div>
                                                </div>

                                                <div class="range_steps">
                                                    <span data-value="1" class="active">1</span>
                                                    <span data-value="2">2</span>
                                                    <span data-value="3">3</span>
                                                    <span data-value="4">4</span>
                                                    <span data-value="5">5</span>
                                                </div>
                                            </div>

                                            <input type="hidden" name="financial" value="1">
                                        </div>
                                    </div>

                                    <!-- Repeat same structure -->

                                    <div class="col-12">
                                        <div class="range_area" data-name="industry">
                                            <label class="form-label">Industry Depth</label>

                                            <div class="range_wrapper">
                                                <div class="range_track">
                                                    <div class="range_fill"></div>
                                                </div>
                                                <div class="range_steps">
                                                    <span data-value="1" class="active">1</span>
                                                    <span data-value="2">2</span>
                                                    <span data-value="3">3</span>
                                                    <span data-value="4">4</span>
                                                    <span data-value="5">5</span>
                                                </div>
                                            </div>

                                            <input type="hidden" name="industry" value="1">
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="range_area" data-name="network">
                                            <label class="form-label">Board-Level Network Strength</label>

                                            <div class="range_wrapper">
                                                <div class="range_track">
                                                    <div class="range_fill"></div>
                                                </div>
                                                <div class="range_steps">
                                                    <span data-value="1" class="active">1</span>
                                                    <span data-value="2">2</span>
                                                    <span data-value="3">3</span>
                                                    <span data-value="4">4</span>
                                                    <span data-value="5">5</span>
                                                </div>
                                            </div>

                                            <input type="hidden" name="network" value="1">
                                        </div>
                                    </div>

                                    <!-- SELECT FIELD -->
                                    <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">Public Recognition or Thought Leadership</label>
                                            <select class="form-control select2" name="recognition">
                                                <option value="">Select option</option>
                                                <option value="0">None</option>
                                                <option value="5">Moderate</option>
                                                <option value="10">Significant</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- UNIQUE -->
                                    <div class="col-12">
                                        <div class="range_area" data-name="unique">
                                            <label class="form-label">Unique Perspective Contribution</label>

                                            <div class="range_wrapper">
                                                <div class="range_track">
                                                    <div class="range_fill"></div>
                                                </div>
                                                <div class="range_steps">
                                                    <span data-value="1" class="active">1</span>
                                                    <span data-value="2">2</span>
                                                    <span data-value="3">3</span>
                                                    <span data-value="4">4</span>
                                                    <span data-value="5">5</span>
                                                </div>
                                            </div>

                                            <input type="hidden" name="unique" value="1">
                                        </div>
                                    </div>



                                </div>
                            </div>

                        </div>

                        <!-- STEP 5 -->
                        <div class="form-step">

                            <h2 class="form_step_title">Board Value Proposition</h2>

                            <div class="inner_form_area">
                                <div class="row gy-3">

                                    <!-- Expertise Tags -->
                                    <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">
                                                What Expertise Do You Bring to Boards?
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select your expertise areas"></i>
                                            </label>

                                            <select class="form-control select2-multiple" name="expertise[]" multiple>

                                                <option>Strategy</option>
                                                <option>Finance</option>
                                                <option>Technology</option>
                                                <option>Operations</option>
                                                <option>Risk Management</option>
                                                <option>Transformation</option>
                                                <option>Global Expansion</option>
                                                <option>Digital Innovation</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Board Type -->
                                    <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">
                                                What Type of Boards Interest You?
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select board preferences"></i>
                                            </label>

                                            <select class="form-control select2-multiple" name="board_interest[]"
                                                multiple>
                                                <option>Public companies</option>
                                                <option>Private companies</option>
                                                <option>Venture-backed startups</option>
                                                <option>Nonprofit boards</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Board Motivation -->
                                    <div class="col-12">
                                        <div class="input_area">
                                            <label class="form-label">
                                                Board Motivation
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Describe your motivation"></i>
                                            </label>

                                            <textarea class="form-control" name="motivation" rows="3"
                                                placeholder="Why are you interested in board roles?"></textarea>
                                        </div>
                                    </div>


                                    <!-- Governance Strengths -->
                                    <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Top Governance Strengths
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select your strengths"></i>
                                            </label>

                                            <select class="form-control select2-multiple" name="strengths[]" multiple>
                                                <option>Risk oversight</option>
                                                <option>Audit expertise</option>
                                                <option>Strategy governance</option>
                                                <option>Executive leadership oversight</option>
                                                <option>Compliance governance</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- MENTOR -->
                                    <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">Mentoring Founders or Executives</label>
                                            <select class="form-control select2" name="mentoring">
                                                <option value="0">None</option>
                                                <option value="5">Informal</option>
                                                <option value="10">Formal</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">
                                                Strategic Strengths
                                                <i class="fa-solid fa-info info_icon ms-1" data-bs-toggle="tooltip"
                                                    title="Select strategic capabilities"></i>
                                            </label>

                                            <select class="form-control select2-multiple" name="strategic[]" multiple>
                                                <option>Growth Strategy</option>
                                                <option>Digital Transformation</option>
                                                <option>M&A Strategy</option>
                                                <option>Turnaround Strategy</option>
                                                <option>Global Expansion</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- INTERNATIONAL -->
                                    <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">International Business Exposure</label>
                                            <select class="form-control select2" name="international">
                                                <option value="">Select option</option>
                                                <option value="0">None</option>
                                                <option value="5">Some</option>
                                                <option value="10">Extensive</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- TIME -->
                                    <div class="col-12">
                                        <div class="select_area">
                                            <label class="form-label">Time Available for Board Service</label>
                                            <select class="form-control select2" name="time">
                                                <option value="0">Select Options</option>
                                                <option value="2">&lt; 50 hours</option>
                                                <option value="5">50–100 hours</option>
                                                <option value="8">100–200 hours</option>
                                                <option value="10">200+ hours</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <!-- ACTIONS -->
                        <div class="d-flex justify-content-center column-gap-4 align-items-center mt-4">
                            <button type="button" id="prevBtn" class="back_arrow_btn"><i
                                    class="fa-solid fa-arrow-left"></i></button>
                            <button type="button" id="nextBtn" class="common_btn">Continue</button>
                            <button type="submit" id="submitBtn" class="common_btn d-none">Submit</button>
                        </div>

                    </form>

                </div>
            </div>

            <!-- RIGHT PANEL -->
            <div class="col-lg-4">
                <div class="score-box">
                    <div class="card card-custom p-4 mb-4">
                        <div class="common_title_area">
                            <h3>Board Readiness Score</h3>
                            <div id="gaugeChart"></div>

                            <div class="progress mt-3">
                                <div class="progress-bar" id="progressBar" style="width:20%"></div>
                            </div>

                            <div class="score-text" id="progressText">Step 2 of 5 • 40% completed</div>
                        </div>

                    </div>
                    <div class="card card-custom p-4">
                        <div class="common_title_area">
                            <h3>Radar Chart</h3>
                            <div id="spiderChartOnForm" class="spiderChartOnForm"></div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

<?php get_footer(); ?>