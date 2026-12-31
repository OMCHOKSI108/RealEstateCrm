
const headers = { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content };
const baseUrl = '{{ route('dashboard.data') }}';

function loadWidget(widget, el, renderFn) {
    if (!el) return;
    el.innerHTML = '<p class="text-secondary text-center py-3">{{ __('Loading...') }}</p>';
    fetch(baseUrl + '?widget=' + widget, { headers })
        .then(r => r.json())
        .then(data => renderFn(data, el))
        .catch(() => { el.innerHTML = '<div class="text-center text-danger py-4">{{ __('Failed to load.') }}</div>'; });
}

// Resolve the shared CSS palette; synchronize appearance when the theme changes.
const dashboardCharts = [];
const chartToken = name => getComputedStyle(document.body).getPropertyValue(name).trim();
const chartMotion = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const sourcePalette = () => Array.from({ length: 8 }, (_, i) => chartToken('--chart-' + (i + 1)));
function mountDashboardChart(el, options) {
    const chart = new ApexCharts(el, options);
    dashboardCharts.push({ chart, type: options.chart.type });
    chart.render();
}
new MutationObserver(() => {
    dashboardCharts.forEach(({ chart, type }) => {
        const color = chartToken('--muted-readable');
        const options = {
            colors: type === 'bar' ? [chartToken('--chart-leads'), chartToken('--chart-closed')] : sourcePalette(),
            grid: { borderColor: chartToken('--chart-grid') },
            legend: { labels: { colors: color } },
        };
        if (type === 'bar') {
            options.xaxis = { labels: { style: { colors: color } } };
            options.yaxis = { labels: { style: { colors: color } } };
        } else {
            options.stroke = { colors: [chartToken('--card')] };
            options.plotOptions = { pie: { donut: { labels: { value: { color: chartToken('--text') }, total: { color } } } } };
        }
        chart.updateOptions(options, false, false);
    });
}).observe(document.body, { attributes: true, attributeFilter: ['data-bs-theme'] });

// Monthly chart
loadWidget('monthly', document.getElementById('chart-monthly'), function(data, el) {
    el.innerHTML = '';
    mountDashboardChart(el, {
        chart: {
            type: 'bar',
            height: 260,
            fontFamily: 'inherit',
            toolbar: { show: false },
            animations: { enabled: chartMotion, easing: 'easeout', speed: 250 },
        },
        series: [
            { name: '{{ __('New Leads') }}', data: data.leadsPerMonth },
            { name: '{{ __('Closed') }} {{ $modeTerms['deal_label'] ?? __('Deals') }}s', data: data.dealsPerMonth },
        ],
        colors: [chartToken('--chart-leads'), chartToken('--chart-closed')],
        plotOptions: {
            bar: { columnWidth: '35%', borderRadius: 8, borderRadiusApplication: 'end' }
        },
        xaxis: {
            categories: data.months,
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: { style: { colors: chartToken('--muted-readable'), fontSize: '12px' } }
        },
        yaxis: {
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: { style: { colors: chartToken('--muted-readable'), fontSize: '12px' } }
        },
        grid: {
            strokeDashArray: 4,
            borderColor: chartToken('--chart-grid'),
            padding: { top: -10, right: 0, bottom: -10, left: 0 }
        },
        legend: {
            position: 'top',
            horizontalAlign: 'right',
            fontSize: '12px',
            labels: { colors: chartToken('--muted-readable') },
            markers: { width: 6, height: 6, radius: 6 },
        },
        fill: { opacity: 1 },
        dataLabels: { enabled: false },
        tooltip: {
            theme: 'light',
            y: { formatter: val => val }
        },
    });
});

// Lead sources donut
loadWidget('sources', document.getElementById('chart-sources'), function(data, el) {
    el.innerHTML = '';
    const sourceLabels = data.leadSources.map(s => s.lead_source.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()));
    const sourceData = data.leadSources.map(s => s.count);

    mountDashboardChart(el, {
        chart: {
            type: 'donut',
            height: 260,
            fontFamily: 'inherit',
            animations: { enabled: chartMotion, easing: 'easeout', speed: 250 },
        },
        series: sourceData,
        labels: sourceLabels,
        colors: sourcePalette(),
        legend: {
            position: 'bottom',
            fontSize: '12px',
            labels: { colors: chartToken('--muted-readable') },
            markers: { width: 6, height: 6, radius: 6 },
        },
