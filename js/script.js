jQuery(document).ready(function ($) {


    $('.select2').select2({
        width: '100%',
        minimumResultsForSearch: Infinity
    });

    $('.select2-multiple').select2({
        width: '100%',
        tags: false
    });
    if ($(".range_area").length) {

        $(".range_area").each(function () {
            let $parent = $(this);

            $parent.find(".range_steps span").removeClass("active");
            $parent.find(".range_steps span[data-value='1']").addClass("active");

            // Default = no fill
            $parent.find(".range_fill").css("width", "0%");

            $parent.find("input[type='hidden']").val(1);
        });

    }
    $(document).on("click", ".range_steps span", function () {

        let $this = $(this);
        let value = $this.data("value");
        let $parent = $this.closest(".range_area");

        // Active state
        $parent.find("span").removeClass("active");
        $this.addClass("active");

        let $fill = $parent.find(".range_fill");

        // 🎯 Logic
        if (value === 1) {
            // No fill
            $fill.css("width", "0%");
        }
        else if (value === 5) {
            // Full fill
            $fill.css("width", "100%");
        }
        else {
            let percent = (value - 1) * 25;
            $fill.css("width", percent + "%");
        }

        // Hidden input
        $parent.find("input[type='hidden']").val(value);

    });

    $('[data-bs-toggle="tooltip"]').tooltip();

    // MATCH HEIGHT FOR STEPS
    function allMatchHeightElements() {
        console.log("Applying matchHeight...");
        $('.form-label').matchHeight({});
    }

    $(window).on('load resize', function () {
        allMatchHeightElements();
    });
    $('#startAssessment').on('click', function () {
        setTimeout(function () {
            allMatchHeightElements();
        }, 500);
    });

    

        // let gaugeChartSmall = Highcharts.chart('gaugeChartSmall', {
        //     chart: { type: 'gauge', height: '50%' },
        //     title: null,
        //     pane: {
        //         startAngle: -90,
        //         endAngle: 90,
        //         center: ['50%', '105%'],
        //         size: '162%'
        //     },
        //     yAxis: {
        //         min: 0,
        //         max: 100,
        //         tickPosition: 'inside',
        //         tickLength: 10,
        //         labels: { distance: 15 },
        //         plotBands: [
        //             { from: 0, to: 40, color: '#ef476f', thickness: 20 },
        //             { from: 40, to: 60, color: '#facc15', thickness: 20 },
        //             { from: 60, to: 100, color: '#22c55e', thickness: 20 }
        //         ]
        //     },
        //     series: [{
        //         data: [74],
        //         dataLabels: {
        //             format: '<div style="text-align:center"><span style="font-size:22px">{y}%</span></div>'
        //         },
        //         dial: {
        //             radius: '80%',
        //             backgroundColor: '#444',
        //             baseWidth: 8
        //         },
        //         pivot: { radius: 5 }
        //     }]
        // });
        // let spiderChart = Highcharts.chart('spiderChart', {

        //     chart: {
        //         polar: true,
        //         type: 'area',
        //         backgroundColor: '#ffffff',
        //         height: '60%'
        //     },

        //     title: {
        //         text: null,
        //         style: {
        //             color: '#000000'
        //         }
        //     },

        //     exporting: {
        //         enabled: false
        //     },

        //     credits: {
        //         enabled: false
        //     },

        //     legend: {
        //         enabled: false
        //     },

        //     pane: {
        //         size: '80%'
        //     },

        //     xAxis: {
        //         categories: [
        //             'Leadership Experience',
        //             'Governance Experience',
        //             'Network & Reputation',
        //             'Industry Expertise',
        //             'Financial Literacy',
        //             'Strategic Expertise'
        //         ],
        //         tickmarkPlacement: 'on',
        //         lineWidth: 0,
        //         labels: {
        //             style: {
        //                 color: '#000000' // X-axis labels
        //             }
        //         }
        //     },

        //     yAxis: {
        //         gridLineInterpolation: 'polygon',
        //         lineWidth: 0,
        //         min: 0,
        //         tickInterval: 20,
        //         labels: {
        //             style: {
        //                 color: '#000000' // Y-axis labels
        //             }
        //         }
        //     },

        //     tooltip: {
        //         enabled: false
        //     },

        //     plotOptions: {
        //         series: {
        //             pointPlacement: 'on',
        //             marker: {
        //                 enabled: false
        //             }
        //         },
        //         area: {
        //             fillOpacity: 0.5
        //         }
        //     },

        //     series: [{
        //         data: [40, 80, 60, 50, 90, 20],
        //         color: '#22c55e'
        //     }],
        //     responsive: {
        //         rules: [{
        //             condition: {
        //                 maxWidth: 575
        //             },
        //             chartOptions: {
        //                 chart: {
        //                     height: '80%'
        //                 }
        //             }
        //         }]
        //     }

        // });
    

});