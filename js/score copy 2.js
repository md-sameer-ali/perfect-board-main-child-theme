jQuery(document).ready(function ($) {

    /* =========================================================
       STEP CONTROL
    ========================================================= */

    let currentStep = 0;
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
    }

    /* =========================================================
       VALIDATION (STEP 1)
    ========================================================= */

    function validateStep(stepIndex) {

        let isValid = true;
        let $currentStep = $steps.eq(stepIndex);

        $currentStep.find(".error-msg").remove();
        $currentStep.find(".form-control").removeClass("is-invalid");

        if (stepIndex === 0) {

            const required = ["first_name", "last_name", "email", "phone"];

            required.forEach(name => {
                let $input = $(`[name="${name}"]`);

                if (!$input.val()?.trim()) {
                    showError($input, "This field is required");
                    isValid = false;
                }
            });

            let email = $('[name="email"]').val();
            if (email && !/^\S+@\S+\.\S+$/.test(email)) {
                showError($('[name="email"]'), "Invalid email");
                isValid = false;
            }

            let phone = $('[name="phone"]').val();
            if (phone && !/^[0-9]{10}$/.test(phone)) {
                showError($('[name="phone"]'), "Invalid phone");
                isValid = false;
            }
        }

        return isValid;
    }

    function showError($input, msg) {
        $input.addClass("is-invalid");
        $input.after(`<small class="text-danger error-msg">${msg}</small>`);
    }

    /* =========================================================
       NEXT / PREV
    ========================================================= */

    $nextBtn.on("click", function (e) {
        e.preventDefault();

        if (!validateStep(currentStep)) return;

        if (currentStep < $steps.length - 1) {
            currentStep++;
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
        chart: { type: 'gauge', height: '80%' },
        title: null,
        pane: {
            startAngle: -90,
            endAngle: 90,
            center: ['50%', '99%'],
            size: '110%'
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

    /* =========================================================
       SCORE CALCULATION
    ========================================================= */

    function calculateFinalScore() {

        let profile = calculateProfile();
        let leadership = calculateLeadership();
        let governance = calculateGovernance();
        let competency = calculateCompetency();
        let value = calculateValue();

        let finalScore =
            (profile * 0.15) +
            (leadership * 0.20) +
            (governance * 0.25) +
            (competency * 0.25) +
            (value * 0.15);

        finalScore = Math.round(finalScore);

        updateGauge(finalScore);
        updateProgressBar(finalScore);
    }

    /* ================= PROFILE ================= */

    function calculateProfile() {
        let score = 0;

        let exp = $('[name="experience"]').val();
        if (exp?.includes("18")) score += 25;
        else if (exp?.includes("10")) score += 18;

        let degree = $('[name="degree"]').val();
        if (degree === "MBA") score += 15;

        let func = $('[name="functional[]"]').val() || [];
        score += Math.min(func.length * 5, 15);

        let cert = $('[name="certifications[]"]').val() || [];
        score += Math.min(cert.length * 5, 15);

        return Math.min(score, 100);
    }

    /* ================= LEADERSHIP ================= */

    function calculateLeadership() {
        let score = 0;

        let role = $('[name="role"]').val()?.toLowerCase() || "";
        if (role.includes("ceo")) score += 25;
        else if (role.includes("director")) score += 15;

        let teams = $('[name="teams"]').val();
        if (teams === "100+") score += 25;

        return Math.min(score, 100);
    }

    /* ================= GOVERNANCE ================= */

    function calculateGovernance() {
        let score = 0;

        let boards = parseInt($('[name="board_served"]').val()) || 0;
        score += boards * 5;

        let committees = $('[name="committees[]"]').val() || [];
        score += committees.length * 5;

        return Math.min(score, 100);
    }

    /* ================= COMPETENCY (SLIDERS) ================= */

    function calculateCompetency() {

        let getVal = (name) => parseInt($(`[name="${name}"]`).val()) || 1;

        let score = 0;

        score += getVal("financial") * 6;
        score += getVal("industry") * 5;
        score += getVal("network") * 5;
        score += getVal("unique") * 2;

        return Math.min(score, 100);
    }

    /* ================= VALUE ================= */

    function calculateValue() {

        let score = 0;

        let exp = $('[name="expertise[]"]').val() || [];
        score += exp.length * 5;

        let str = $('[name="strengths[]"]').val() || [];
        score += str.length * 5;

        return Math.min(score, 100);
    }

    /* =========================================================
       PROGRESS BAR
    ========================================================= */

    function updateProgressBar(score) {

        let color = "#ef476f";

        if (score > 40 && score <= 60) {
            color = "#facc15";
        } else if (score > 60) {
            color = "#22c55e";
        }

        $("#progressBar").css({
            width: score + "%",
            backgroundColor: color
        });

        $("#progressText").text(score + "% Completed");
    }

    /* =========================================================
       RANGE SLIDER CLICK
    ========================================================= */

    $(document).on("click", ".range_steps span", function () {

        let $this = $(this);
        let value = $this.data("value");
        let $parent = $this.closest(".range_area");

        $parent.find("span").removeClass("active");
        $this.addClass("active");

        let percent = (value - 1) * 25;

        if (value === 1) percent = 0;
        if (value === 5) percent = 100;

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

    $("#multiStepForm").on("submit", function (e) {
        e.preventDefault();
        alert("Form submitted with score!");
    });

});