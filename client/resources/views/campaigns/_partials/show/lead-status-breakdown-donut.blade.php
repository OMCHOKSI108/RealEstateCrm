<script>
document.addEventListener('DOMContentLoaded', function() {
    @if(count($statusBreakdown) > 0)
    // Lead Status Breakdown Donut
    var statusData = @json($statusBreakdown);
    var statusLabels = [];
    var statusValues = [];
    for (var key in statusData) {
        statusLabels.push(key.replace(/_/g, ' ').replace(/\b\w/g, function(c) { return c.toUpperCase(); }));
        statusValues.push(statusData[key]);
    }

    var statusChart = new ApexCharts(document.querySelector('#chart-status'), {
        chart: {
            type: 'donut',
            height: 260,
            fontFamily: 'inherit',
        },
        series: statusValues,
        labels: statusLabels,
        colors: ['#206bc4', '#4299e1', '#f76707', '#f59f00', '#2fb344', '#d63939', '#ae3ec9', '#0ca678', '#667382', '#626976', '#3b5bdb', '#e8590c'],
        legend: {
            position: 'bottom',
            fontSize: '12px',
        },
        plotOptions: {
            pie: {
                donut: {
                    size: '55%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: '{{ __("Total") }}',
                            fontSize: '14px',
                        }
                    }
                }
            }
        },
        dataLabels: {
            enabled: false
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + ' {{ __("leads") }}';
                }
            }
        }
    });
    statusChart.render();
    @endif

    @if(count($temperatureBreakdown) > 0)
    // Temperature Distribution Donut
    var tempData = @json($temperatureBreakdown);
    var tempLabels = [];
    var tempValues = [];
    var tempColors = { 'hot': '#d63939', 'warm': '#f59f00', 'cold': '#4299e1' };
    var tempChartColors = [];
    for (var key in tempData) {
        tempLabels.push(key.charAt(0).toUpperCase() + key.slice(1));
        tempValues.push(tempData[key]);
        tempChartColors.push(tempColors[key] || '#667382');
    }

    var temperatureChart = new ApexCharts(document.querySelector('#chart-temperature'), {
        chart: {
            type: 'donut',
            height: 260,
            fontFamily: 'inherit',
        },
        series: tempValues,
        labels: tempLabels,
        colors: tempChartColors,
        legend: {
            position: 'bottom',
            fontSize: '12px',
        },
        plotOptions: {
            pie: {
                donut: {
                    size: '55%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: '{{ __("Total") }}',
                            fontSize: '14px',
                        }
                    }
                }
            }
        },
        dataLabels: {
            enabled: false
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + ' {{ __("leads") }}';
                }
            }
        }
    });
    temperatureChart.render();
    @endif
});
</script>