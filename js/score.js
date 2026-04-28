jQuery(document).ready(function ($) {

    function injectStepScores() {

        $(".form-step").each(function () {

            if ($(this).find(".step-score").length === 0) {

                $(this).find("h2").after(`
                <div class="step-score-wrapper">

                    <!-- STATIC -->
                    <div class="step-score badge bg-dark mt-2">
                        Score: 0
                    </div>

                    <!-- FLOAT (HIDDEN INIT) -->
                    <div class="step-score-float badge bg-dark mt-2 d-none">
                        Score: 0
                    </div>

                </div>
            `);

            }

        });
    }
    $(window).on("scroll", function () {

        let scrollTop = $(window).scrollTop();

        $(".form-step").each(function () {

            let $step = $(this);
            let $static = $step.find(".step-score");
            let $float = $step.find(".step-score-float");

            if (scrollTop > 400) {

                // hide static visually (keep space)
                $static.css("opacity", "0");

                // show floating
                $float.removeClass("d-none").addClass("d-block float_score");

            } else {

                $static.css("opacity", "1");

                $float.addClass("d-none").removeClass("d-block float_score");

            }

        });

    });

    /* =========================================================
       STEP CONTROL
    ========================================================= */

    let currentStep = 0;
    let maxStepReached = 0;
    const $steps = $(".form-step");

    const $nextBtn = $("#nextBtn");
    const $prevBtn = $("#prevBtn");
    const $submitBtn = $("#submitBtn");

    function showStep(index) {
        $steps.removeClass("active").hide();
        $steps.eq(index).addClass("active").show();

        $prevBtn.toggle(index !== 0);
        $nextBtn.toggle(index !== $steps.length - 1);
        $submitBtn.toggleClass("d-none", index !== $steps.length - 1);
        updateProgressBar();
    }

    /* =========================================================
       VALIDATION (STEP 1)
    ========================================================= */
    function showSelect2Error($input, message) {

        let $container = $input.next(".select2-container");

        $container.addClass("is-invalid");

        if (!$container.next(".error-msg").length) {
            $container.after(`<small class="text-danger error-msg">${message}</small>`);
        }

        // focus
        $container.find(".select2-selection").focus();
    }
    function validateStep(stepIndex) {

        let isValid = true;
        let $currentStep = $steps.eq(stepIndex);

        // Reset errors
        $currentStep.find(".error-msg").remove();
        $currentStep.find(".form-control").removeClass("is-invalid");
        $currentStep.find(".select2-container").removeClass("is-invalid");

        $currentStep.find("[required]").each(function () {

            let $input = $(this);
            let value = $input.val();

            // ✅ HANDLE SELECT2
            if ($input.hasClass("select2") || $input.hasClass("select2-multiple")) {

                if (!value || value.length === 0) {
                    showSelect2Error($input, "Please select an option");
                    isValid = false;
                }

            } else {
                // normal input
                if (!value || value.trim() === "") {
                    showError($input, "This field is required");
                    isValid = false;
                }
            }

        });

        return isValid;
    }

    function showError($input, message) {

        $input.addClass("is-invalid");

        if (!$input.next(".error-msg").length) {
            $input.after(`<small class="text-danger error-msg">${message}</small>`);
        }

        $input.focus();
    }

    /* =========================================================
       NEXT / PREV
    ========================================================= */

    $nextBtn.on("click", function (e) {
        e.preventDefault();

        if (!validateStep(currentStep)) return;

        if (currentStep < $steps.length - 1) {
            currentStep++;
            if (currentStep > maxStepReached) {
                maxStepReached = currentStep;
            }
            showStep(currentStep);
        }
    });

    $prevBtn.on("click", function (e) {
        e.preventDefault();

        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
        }
    });

    /* =========================================================
       HIGHCHART GAUGE
    ========================================================= */

    let chart = Highcharts.chart('gaugeChart', {
        chart: { type: 'gauge', height: '60%' },
        title: null,
        pane: {
            startAngle: -90,
            endAngle: 90,
            center: ['50%', '99%'],
            size: '150%'
        },
        yAxis: {
            min: 0,
            max: 100,
            tickPosition: 'inside',
            tickLength: 10,
            labels: { distance: 15 },
            plotBands: [
                { from: 0, to: 40, color: '#ef476f', thickness: 20 },
                { from: 40, to: 60, color: '#facc15', thickness: 20 },
                { from: 60, to: 100, color: '#22c55e', thickness: 20 }
            ]
        },
        series: [{
            data: [0],
            dataLabels: {
                format: '<div style="text-align:center"><span style="font-size:22px">{y}%</span></div>'
            },
            dial: {
                radius: '80%',
                backgroundColor: '#444',
                baseWidth: 8
            },
            pivot: { radius: 5 }
        }]
    });

    function updateGauge(val) {
        chart.series[0].points[0].update(val);
    }



    /* ================= PROFILE ================= */

    function calculateProfile() {

        let score = 0;

        /* ---------------- EXPERIENCE ---------------- */
        let exp = parseInt($('[name="experience"]').val()) || 0;
        score += (exp / 30) * 25; // ✅ max 25

        /* ---------------- DEGREE ---------------- */
        let degree = $('[name="degree"]').val();
        if (degree === "phd") score += 25;
        else if (degree === "masters") score += 20;
        else if (degree === "bachelors") score += 15;

        /* ---------------- FUNCTIONAL ---------------- */
        let func = $('[name="functional[]"]').val() || [];
        score += Math.min(func.length * 5, 25);

        /* ---------------- CERTIFICATIONS ---------------- */
        let cert = $('[name="certifications[]"]').val() || [];
        score += Math.min(cert.length * 5, 15);

        /* ---------------- GEOGRAPHY ---------------- */
        let geo = $('[name="geo[]"]').val() || [];
        score += Math.min(geo.length * 3, 10);

        return Math.min(score, 100);
    }

    /* ================= LEADERSHIP ================= */

    function calculateLeadership() {

        let score = 0;

        /* ---------------- ROLE (MAX 50) ---------------- */
        let role = $('[name="role"]').val();

        if (role === "ceo") score += 50;
        else if (role === "c_suite") score += 40;
        else if (role === "svp") score += 30;
        else if (role === "vp") score += 20;
        else if (role === "director") score += 10;

        /* ---------------- TEAMS (MAX 15) ---------------- */
        let teams = parseInt($('[name="teams"]').val()) || 0;
        score += (teams / 500) * 15;

        /* ---------------- BUDGET (MAX 15) ---------------- */
        let budget = parseInt($('[name="budget"]').val()) || 0;
        score += (budget / 1000000000) * 15;

        /* ---------------- STRATEGY (MAX 20) ---------------- */
        let strategy = parseInt($('[name="strategy"]').val()) || 0;
        score += strategy * 4;

        return Math.min(score, 100);
    }

    /* ================= GOVERNANCE ================= */

    function calculateGovernance() {

        let score = 0;

        /* ---------------- BOARD SERVICE (MAX 30) ---------------- */
        let boardExp = parseInt($('[name="board_exp"]').val()) || 0;
        score += boardExp;

        /* ---------------- NUMBER OF BOARDS (MAX 20) ---------------- */
        let boards = parseInt($('[name="board_served"]').val()) || 0;
        score += Math.min(boards * 5, 20);

        /* ---------------- YEARS (MAX 20) ---------------- */
        let years = parseInt($('[name="board_years"]').val()) || 0;
        score += Math.min((years / 10) * 20, 20);

        /* ---------------- COMMITTEES (MAX 15) ---------------- */
        let committees = $('[name="committees[]"]').val() || [];
        score += Math.min(committees.length * 5, 15);

        /* ---------------- TRAINING (MAX 10) ---------------- */
        let training = parseInt($('[name="training"]').val()) || 0;
        score += training;

        /* ---------------- RISK (MAX 5) ---------------- */
        let risk = parseInt($('[name="risk_exp"]').val()) || 0;
        score += risk;

        return Math.min(score, 100);
    }

    /* ================= COMPETENCY (SLIDERS) ================= */

    function calculateCompetency() {

        let getVal = (name) => parseInt($(`[name="${name}"]`).val()) || 1;

        let score = 0;

        /* ---------------- SLIDERS ---------------- */
        score += getVal("financial") * 6;   // max 30
        score += getVal("industry") * 5;    // max 25
        score += getVal("network") * 5;     // max 25
        score += getVal("unique") * 2;      // max 10

        /* ---------------- RECOGNITION ---------------- */
        let recognition = parseInt($('[name="recognition"]').val()) || 0;
        score += recognition; // max 10

        return Math.min(score, 100);
    }

    /* ================= VALUE ================= */

    function calculateValue() {

        let score = 0;

        /* ---------------- BOARD EXPERTISE (MAX 25) ---------------- */
        let expertise = $('[name="expertise[]"]').val() || [];
        score += Math.min(expertise.length * 5, 25);

        /* ---------------- GOVERNANCE STRENGTHS (MAX 25) ---------------- */
        let strengths = $('[name="strengths[]"]').val() || [];
        score += Math.min(strengths.length * 5, 25);

        /* ---------------- STRATEGIC STRENGTHS (MAX 25) ---------------- */
        let strategic = $('[name="strategic[]"]').val() || [];
        score += Math.min(strategic.length * 5, 25);

        /* ---------------- MENTORING (MAX 10) ---------------- */
        let mentoring = parseInt($('[name="mentoring"]').val()) || 0;
        score += mentoring;

        /* ---------------- INTERNATIONAL (MAX 10) ---------------- */
        let international = parseInt($('[name="international"]').val()) || 0;
        score += international;

        /* ---------------- TIME (MAX 10 INPUT, FINAL CAP BELOW) ---------------- */
        let time = parseInt($('[name="time"]').val()) || 0;
        score += time;

        return Math.min(score, 100);
    }

    /* =========================================================
       SCORE CALCULATION
    ========================================================= */

    function calculateFinalScore() {

        let profile = calculateProfile();
        let leadership = maxStepReached >= 1 ? calculateLeadership() : 0;
        let governance = maxStepReached >= 2 ? calculateGovernance() : 0;
        let competency = maxStepReached >= 3 ? calculateCompetency() : 0;
        let value = maxStepReached >= 4 ? calculateValue() : 0;

        let finalScore =
            (profile * 0.15) +
            (leadership * 0.20) +
            (governance * 0.25) +
            (competency * 0.25) +
            (value * 0.15);

        finalScore = Math.round(finalScore);

        updateGauge(finalScore);
        updateStepScores();
    }

    injectStepScores();

    // updateStepScores is called after every input change to update the individual step scores in the UI
    function updateStepScores() {

        let profile = calculateProfile();
        let leadership = calculateLeadership();
        let governance = calculateGovernance();
        let competency = calculateCompetency();
        let value = calculateValue();

        $(".form-step").eq(0).find(".step-score, .step-score-float").text("Score: " + Math.round(profile));
        $(".form-step").eq(1).find(".step-score, .step-score-float").text("Score: " + Math.round(leadership));
        $(".form-step").eq(2).find(".step-score, .step-score-float").text("Score: " + Math.round(governance));
        $(".form-step").eq(3).find(".step-score, .step-score-float").text("Score: " + Math.round(competency));
        $(".form-step").eq(4).find(".step-score, .step-score-float").text("Score: " + Math.round(value));
    }

    /* =========================================================
       PROGRESS BAR
    ========================================================= */

    function updateProgressBar() {

        let totalSteps = $(".form-step").length;
        let percent = (currentStep / totalSteps) * 100;

        let color = "#ef476f";

        if (percent === 100) {
            color = "#22c55e";
        }

        $("#progressBar").css({
            width: percent + "%",
            backgroundColor: color
        });

        // ✅ FIXED
        let displayStep = currentStep + 1;

        $("#progressText").text(
            `Step ${displayStep} of ${totalSteps} • ${Math.round(percent)}% completed`
        );
    }

    /* =========================================================
       RANGE SLIDER CLICK
    ========================================================= */

    $(document).on("click", ".range_steps span", function () {

        let $this = $(this);
        let value = parseInt($this.data("value"));
        let $parent = $this.closest(".range_area");

        // Active UI
        $parent.find("span").removeClass("active");
        $this.addClass("active");

        let percent = ((value - 1) / 4) * 100;

        // if (value === 1) percent = 2;
        // if (value === 5) percent = 100;

        $parent.find(".range_fill").css("width", percent + "%");
        $parent.find("input[type='hidden']").val(value);

        calculateFinalScore();
    });

    /* =========================================================
       DEFAULT RANGE INIT
    ========================================================= */

    if ($(".range_area").length) {
        $(".range_area").each(function () {
            let $p = $(this);
            $p.find("span[data-value='1']").addClass("active");
            $p.find(".range_fill").css("width", "0%");
            $p.find("input").val(1);
            $(this).find("input[type='hidden']").val(1);
        });
    }

    /* =========================================================
       LIVE UPDATE
    ========================================================= */

    $(document).on("change input", "input, select", function () {
        calculateFinalScore();
    });

    /* =========================================================
       INIT
    ========================================================= */

    $steps.hide().eq(0).show().addClass("active");
    showStep(currentStep);
    calculateFinalScore();

    /* =========================================================
       START SCREEN
    ========================================================= */

    $("#startAssessment").on("click", function () {
        $("#introScreen").fadeOut(300, function () {
            $("#formWrapper").removeClass("d-none").hide().fadeIn(300);
        });
    });

    /* =========================================================
       SUBMIT
    ========================================================= */


    if ($(".range_area").length) {
        $(".range_area").each(function () {
            let $p = $(this);

            $p.find("span").removeClass("active");
            $p.find("span[data-value='1']").addClass("active");

            $p.find(".range_fill").css("width", "0%");
            $p.find("input[type='hidden']").val(1);
        });

        // ✅ ADD THIS
        calculateFinalScore();
    }
    

    $("#multiStepForm").on("submit", function () {

        console.log("FORM SUBMIT START");

        try {
            let spiderData = calculateSpiderData();
            console.log("Spider Data:", spiderData);

            let finalScore = 0;

            if (typeof chart !== "undefined") {
                finalScore = chart.series[0].points[0].y;
            }

            console.log("Final Score:", finalScore);

            // remove old
            $(this).find("input[name='spider_data']").remove();
            $(this).find("input[name='final_score']").remove();

            // append new
            $("<input>", {
                type: "hidden",
                name: "spider_data",
                value: JSON.stringify(spiderData)
            }).appendTo(this);

            $("<input>", {
                type: "hidden",
                name: "final_score",
                value: finalScore
            }).appendTo(this);

        } catch (err) {
            console.error("ERROR:", err);
        }

    });

});