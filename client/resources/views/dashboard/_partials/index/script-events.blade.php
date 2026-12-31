
@if(auth()->user()->isAdmin())
loadWidget('lead_source_roi', document.getElementById('lead-source-roi-container'), function(data, el) {
    if (data.leadSourceROI && data.leadSourceROI.length) {
        let html = '<div class="table-responsive"><table class="table table-vcenter card-table table-sm">';
        html += '<thead><tr><th>{{ __('Source') }}</th><th>{{ __('Leads') }}</th><th>{{ __('Closed') }}</th><th>{{ __('Budget') }}</th><th>{{ __('$/Lead') }}</th><th>{{ __('$/Deal') }}</th></tr></thead><tbody>';
        data.leadSourceROI.forEach(row => {
            const sourceName = row.source.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
            html += '<tr>' +
                '<td>' + sourceName + '</td>' +
                '<td>' + row.leads + '</td>' +
                '<td>' + row.closed + '</td>' +
                '<td>$' + Number(row.budget).toLocaleString('{{ Fmt::jsLocale() }}') + '</td>' +
                '<td>' + (row.cost_per_lead > 0 ? '{{ Fmt::currencySymbol() }}' + row.cost_per_lead.toFixed(2) : '-') + '</td>' +
                '<td>' + (row.cost_per_deal > 0 ? '{{ Fmt::currencySymbol() }}' + row.cost_per_deal.toFixed(2) : '-') + '</td>' +
                '</tr>';
        });
        html += '</tbody></table></div>';
        el.innerHTML = html;
    } else {
        el.innerHTML = '<div class="card-body text-center text-secondary py-4">{{ __('No lead source data. Configure costs in Settings.') }}</div>';
    }
});
@endif
