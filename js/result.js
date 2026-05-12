jQuery(document).ready(function ($) {
    // Gauge Chart — only runs on result page
    if (typeof boardData !== 'undefined' && document.getElementById('gaugeChartSmall')) {
        let finalScore = parseFloat(boardData.finalScore);
        console.log('finalScore (parsed):', finalScore);
        let gaugeChartSmall = Highcharts.chart('gaugeChartSmall', {
            chart: { type: 'gauge', height: '50%' },
            title: null,
            pane: {
                startAngle: -90,
                endAngle: 90,
                center: ['50%', '105%'],
                size: '152%',
            },
            yAxis: {
                min: 0,
                max: 100,
                tickPosition: 'inside',
                tickLength: 10,
                minorTickInterval: null,
                labels: {
                    distance: 10
                },
                plotBands: [
                    { from: 0, to: 40, color: '#ef476f', thickness: 20 },
                    { from: 40, to: 60, color: '#facc15', thickness: 20 },
                    { from: 60, to: 100, color: '#22c55e', thickness: 20 }
                ]
            },
            series: [{
                data: [finalScore],
                dataLabels: {
                    format: '<div style="text-align:center"><span style="font-size:22px;color:#333">{y}%</span></div>'
                },
                dial: {
                    radius: '80%',
                    backgroundColor: '#444',
                    baseWidth: 8
                },
                pivot: {
                    radius: 5
                }
            }]
        });
    }

    // Spider Chart — only runs on result page
    if (typeof boardData !== 'undefined' && document.getElementById('spiderChart')) {

        let spiderChart = Highcharts.chart('spiderChart', {
            chart: {
                polar: true,
                type: 'area',
                backgroundColor: '#ffffff',
                height: '70%'
            },
            title: { text: null },
            exporting: { enabled: false },
            credits: { enabled: false },
            legend: { enabled: false },
            pane: { size: '70%' },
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
                max: 101,
                endOnTick: false,  // ✅ prevents Highcharts from extending beyond max
                maxPadding: 0.05,     // ✅ no padding after max value
                tickInterval: 20,
                labels: { style: { color: '#000000' } }
            },
            tooltip: {
                enabled: true,
                formatter: function () {

                    const descriptions = {
                        'Leadership Experience':  'Executive leadership roles and organizational responsibility',
                        'Governance Experience':  'Experience serving on boards or governance committees',
                        'Network & Reputation':   'Professional influence and board-level network strength',
                        'Industry Expertise':     'Depth of domain knowledge within a specific industry',
                        'Financial Literacy':     'Oversight of financial performance, reporting, and risk',
                        'Strategic Expertise':    'Involvement in corporate strategy and transformation'
                    };

                    let label = this.point.category;
                    let desc  = descriptions[label] || '';
                    let score = Math.round(this.y);

                    return '<div style="text-align:center">' +
                        '<b>' + label + '</b>: ' + score +
                        '<br>' +
                        '<span style="color:#6b7280;font-size:11px">' + desc + '</span>' +
                    '</div>';
                }
            },
            plotOptions: {
                series: {
                    pointPlacement: 'on'
                },
                area: { fillOpacity: 0.5 }
            },
            series: [{
                data: boardData.spiderData, // ✅ dynamic
                color: '#22c55e'
            }],
            responsive: {
                rules: [{
                    condition: { maxWidth: 575 },
                    chartOptions: {
                        chart: { height: '100%' }, // ✅ more height on mobile
                        yAxis: {
                            max: 101,
                            endOnTick: false,
                            maxPadding: 0.05,
                            tickInterval: 20,
                            labels: {
                                formatter: function() {
                                    return this.value <= 100 ? this.value : '';
                                }
                            }
                        },
                        xAxis: {
                            labels: {
                                style: { fontSize: '11px' } // ✅ smaller font on mobile
                            }
                        }
                    }
                }]
            }
        });

    }
});

// Board Fit Swiper
if (document.querySelector('.boardFitSwiper')) {
    new Swiper('.boardFitSwiper', {
        slidesPerView: 1,
        spaceBetween: 30,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
            },
            1551: {
                slidesPerView: 3,
            }
        }
    });
}