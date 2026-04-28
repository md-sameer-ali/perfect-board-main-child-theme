jQuery(document).ready(function ($) {

    let currentStep = 0;
    const $steps = $(".form-step");

    const $nextBtn = $("#nextBtn");
    const $prevBtn = $("#prevBtn");
    const $submitBtn = $("#submitBtn");

    /* ---------------- STEP CONTROL ---------------- */

    function showStep(index) {
        $steps.removeClass("active").hide();
        $steps.eq(index).addClass("active").show();

        $prevBtn.css("display", index === 0 ? "none" : "block");
        $nextBtn.css("display", index === $steps.length - 1 ? "none" : "block");
        $submitBtn.toggleClass("d-none", index !== $steps.length - 1);

        updateProgress();
    }

    /* NEXT */
    $nextBtn.on("click", function (e) {
        e.preventDefault();

        // 🔥 Validate before moving
        if (!validateStep(currentStep)) {
            return;
        }

        if (currentStep < $steps.length - 1) {
            currentStep++;
            showStep(currentStep);
        }
    });

    /* PREV */
    $prevBtn.on("click", function (e) {
        e.preventDefault();

        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
        }
    });

    /* ---------------- PROGRESS ---------------- */

    function updateProgress() {
        let percent = ((currentStep + 1) / $steps.length) * 100;

        $("#progressBar").css("width", percent + "%");
        $("#progressText").text(Math.round(percent) + "% Completed");

        // 🎯 COLOR CHANGE LOGIC
        let color = "#ef476f"; // default red

        if (percent > 40 && percent <= 60) {
            color = "#facc15"; // yellow
        } else if (percent > 60) {
            color = "#22c55e"; // green
        }

        $("#progressBar").css("background-color", color);

        updateGauge(percent);
    }

    /* ---------------- HIGHCHART SPEEDOMETER ---------------- */

    let chart = Highcharts.chart('gaugeChart', {
        chart: {
            type: 'gauge',
            height: '80%'
        },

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
            tickWidth: 2,

            labels: {
                distance: 20
            },

            plotBands: [
                { from: 0, to: 40, color: '#ef476f', thickness: 20 },
                { from: 40, to: 70, color: '#facc15', thickness: 20 },
                { from: 70, to: 100, color: '#22c55e', thickness: 20 }
            ]
        },

        series: [{
            name: 'Score',
            data: [20],

            dataLabels: {
                format: '<div style="text-align:center"><span style="font-size:20px">{y}%</span></div>'
            },

            dial: {
                radius: '80%',
                backgroundColor: '#444',
                baseWidth: 8,
                baseLength: '0%',
                rearLength: '0%'
            },

            pivot: {
                backgroundColor: '#444',
                radius: 5
            }
        }],

        plotOptions: {
            series: {
                animation: {
                    duration: 500
                }
            }
        }
    });

    function updateGauge(val) {
        if (chart && chart.series[0]) {
            chart.series[0].points[0].update(val);
        }
    }

    /* ---------------- INIT ---------------- */

    $steps.hide().eq(0).show().addClass("active");
    showStep(currentStep);

    /* ---------------- FORM SUBMIT ---------------- */

    $("#multiStepForm").on("submit", function (e) {
        e.preventDefault();
        alert("Form submitted!");
    });
    $("#startAssessment").on("click", function () {
        $("#introScreen").fadeOut(300, function () {
            $("#formWrapper").removeClass("d-none").hide().fadeIn(300);
        });
    });


});