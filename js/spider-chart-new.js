

(function () {

    // =========================
    // CHART INIT
    // =========================
    let spiderChartOnForm = Highcharts.chart('spiderChartOnForm', {

        chart: {
            polar: true,
            type: 'area',
            backgroundColor: '#ffffff',
            height: '50%'
        },

        title: { text: null },

        exporting: { enabled: false },
        credits: { enabled: false },
        legend: { enabled: false },

        pane: { size: '75%' },

        xAxis: {
            categories: [
                'Leadership Experience',
                'Governance Experience',
                'Network & Reputation',
                'Industry Expertise',
                'Financial Literacy',
                'Strategic Expertise'
            ],
            tickmarkPlacement: 'on',
            lineWidth: 0,
            labels: { style: { color: '#000000' } }
        },

        yAxis: {
            gridLineInterpolation: 'polygon',
            lineWidth: 0,
            min: 0,
            max: 100,
            tickInterval: 20,
            labels: { style: { color: '#000000' } }
        },

        tooltip: { enabled: false },

        plotOptions: {
            series: {
                pointPlacement: 'on',
                marker: { enabled: false }
            },
            area: {
                fillOpacity: 0.5
            }
        },

        series: [{
            data: [0, 0, 0, 0, 0, 0],
            color: '#22c55e'
        }],

        responsive: {
            rules: [{
                condition: { maxWidth: 575 },
                chartOptions: { chart: { height: '80%' } }
            }]
        }

    });


    // =========================
    // HELPERS
    // =========================
    function normalize(val, max = 100) {
        if (isNaN(val)) return 0;
        return Math.max(0, Math.min(val, max));
    }

    function sliderToScore(val) {
        return (parseFloat(val || 0) / 5) * 100;
    }

    function countToScore(count, maxCount = 5) {
        return Math.min((count / maxCount) * 100, 100);
    }


    // =========================
    // ROLE SCORE
    // =========================
    const ROLE_SCORE = {
        director: 20,
        vp: 40,
        svp: 60,
        c_suite: 80,
        ceo: 100
    };


    // =========================
    // CALCULATION
    // =========================
    function calculateSpiderData() {

        const form = document.getElementById("multiStepForm");
        if (!form) return [0, 0, 0, 0, 0, 0];

        const data = new FormData(form);

        // -------- LEADERSHIP --------
        const role = ROLE_SCORE[data.get("role")] || 0;
        const teams = parseInt(data.get("teams")) || 0;
        const teamScore = normalize((teams / 500) * 100);
        const strategy = sliderToScore(data.get("strategy"));

        const leadership =
            (role * 0.5) +
            (teamScore * 0.3) +
            (strategy * 0.2);

        // -------- GOVERNANCE --------
        const boardExpRaw = parseInt(data.get("board_exp")) || 0;
        const boardExp = normalize((boardExpRaw / 30) * 100);

        const boardsServed = parseInt(data.get("board_served")) || 0;
        const boardsScore = normalize((boardsServed / 10) * 100);

        const committees = form.querySelectorAll('[name="committees[]"] option:checked').length;
        const committeesScore = countToScore(committees, 6);

        const trainingRaw = parseInt(data.get("training")) || 0;
        const trainingScore = normalize((trainingRaw / 10) * 100);

        const governance =
            (boardExp * 0.4) +
            (boardsScore * 0.2) +
            (committeesScore * 0.2) +
            (trainingScore * 0.2);

        // -------- STRATEGIC --------
        const strategyExp = sliderToScore(data.get("strategy"));
        const strategicCount = form.querySelectorAll('[name="strategic[]"] option:checked').length;
        const strategicScore = countToScore(strategicCount, 5);

        const strategic =
            (strategyExp * 0.6) +
            (strategicScore * 0.4);

        // -------- FINANCIAL --------
        const financialSlider = sliderToScore(data.get("financial"));
        const functional = data.getAll("functional[]");
        const financeBonus = functional.includes("Finance") ? 20 : 0;

        const financial =
            (financialSlider * 0.8) +
            financeBonus;

        // -------- INDUSTRY --------
        const industrySlider = sliderToScore(data.get("industry"));
        const experience = parseInt(data.get("experience")) || 0;
        const expScore = normalize((experience / 30) * 100);

        const industry =
            (industrySlider * 0.7) +
            (expScore * 0.3);

        // -------- NETWORK --------
        const networkSlider = sliderToScore(data.get("network"));
        const mentoring = parseInt(data.get("mentoring")) || 0;
        const mentoringScore = normalize((mentoring / 10) * 100);

        const geoCount = form.querySelectorAll('[name="geo[]"] option:checked').length;
        const geoScore = countToScore(geoCount, 3);

        const network =
            (networkSlider * 0.6) +
            (mentoringScore * 0.2) +
            (geoScore * 0.2);

        // -------- FINAL --------
        return [
            normalize(leadership),
            normalize(governance),
            normalize(network),
            normalize(industry),
            normalize(financial),
            normalize(strategic)
        ];
    }


    // =========================
    // UPDATE FUNCTION
    // =========================
    function updateSpiderChart() {
        if (!spiderChartOnForm) return;
        const values = calculateSpiderData();
        spiderChartOnForm.series[0].setData(values, true);
    }


    // =========================
    // EVENTS
    // =========================
    document.addEventListener("DOMContentLoaded", function () {

        const form = document.getElementById("multiStepForm");
        if (!form) return;

        form.addEventListener("change", updateSpiderChart);

        if (typeof $ !== "undefined") {
            $('#multiStepForm').on('change', updateSpiderChart);
        }

        updateSpiderChart();

        document.querySelectorAll('.range_area').forEach(range => {

            const steps = range.querySelectorAll('.range_steps span');
            const input = range.querySelector('input[type="hidden"]');

            steps.forEach(step => {
                step.addEventListener('click', function () {

                    const value = this.getAttribute('data-value');

                    input.value = value;

                    steps.forEach(s => s.classList.remove('active'));
                    this.classList.add('active');

                    updateSpiderChart();
                });
            });

        });

    });

})();