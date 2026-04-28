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
                height: '60%'
            },
            title: { text: null },
            exporting: { enabled: false },
            credits: { enabled: false },
            legend: { enabled: false },
            pane: { size: '80%' },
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
            tooltip: {
                enabled: true,  
                formatter: function () {
                    return this.y;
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
                    chartOptions: { chart: { height: '80%' } }
                }]
            }
        });

    }
});