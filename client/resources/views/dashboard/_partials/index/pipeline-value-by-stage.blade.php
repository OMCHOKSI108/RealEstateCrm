        plotOptions: {
            pie: {
                donut: {
                    size: '72%',
                    labels: {
                        show: true,
                        value: {
                            color: chartToken('--text'),
                            fontFamily: chartToken('--crm-font-serif'),
                            fontSize: '32px',
                            fontWeight: 400,
                        },
                        total: {
                            show: true,
                            label: '{{ __('Total') }}',
                            fontSize: '12px',
                            color: chartToken('--muted-readable'),
                        }
                    }
                }
            }
        },
        fill: { opacity: 1 },
        dataLabels: { enabled: false },
        stroke: { width: 2, colors: [chartToken('--card')] },
        tooltip: {
            theme: 'light',
            fillSeriesColor: false,
        },
    });
});

// Pipeline value by stage
loadWidget('pipeline', document.getElementById('pipeline-value'), function(data, el) {
    @php
        $stageColors = ['crm-stage-1','crm-stage-2','crm-stage-3','crm-stage-4','crm-stage-5','crm-stage-6','crm-stage-7','crm-stage-8'];
    @endphp
    const stages = {
        @foreach(\App\Models\Deal::stageLabels() as $key => $label)
        '{{ $key }}': { label: '{{ $label }}', color: '{{ $stageColors[$loop->index % count($stageColors)] }}' },
        @endforeach
    };

    if (data.pipelineValue && data.pipelineValue.length) {
        let totalPipeline = data.pipelineValue.reduce((sum, pv) => sum + Number(pv.total), 0);
        let pvHtml = '';
        data.pipelineValue.forEach(pv => {
            const info = stages[pv.stage] || { label: pv.stage.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase()), color: 'bg-secondary' };
            const val = Number(pv.total);
            const pct = totalPipeline > 0 ? Math.round((val / totalPipeline) * 100) : 0;
            pvHtml += `
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="d-flex align-items-center">
                            <span class="legend-dot ${info.color} me-2"></span>
                            <span>${info.label}</span>
                        </span>
                        <span class="fw-bold">{{ Fmt::currencySymbol() }}${val.toLocaleString('{{ Fmt::jsLocale() }}')}</span>
                    </div>
                    <div class="progress progress-sm">
                        <div class="progress-bar ${info.color}" style="width: ${pct}%" role="progressbar" aria-valuenow="${pct}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            `;
        });
        el.innerHTML = pvHtml;
    } else {
        el.innerHTML = '<div class="text-center text-secondary py-4">{{ __('No active') }} {{ strtolower($modeTerms['pipeline_label'] ?? __('deals')) }}.</div>';
    }
});

// Lead Source ROI (admin only)
// AI Weekly Digest
@if(auth()->user()->isAdmin() && auth()->user()->tenant->ai_enabled)
(function() {
    var digestBtn = document.getElementById('ai-digest-btn');
    if (!digestBtn) return;
    digestBtn.addEventListener('click', function() {
        var loading = document.getElementById('ai-digest-loading');
        var result = document.getElementById('ai-digest-result');
        var placeholder = document.getElementById('ai-digest-placeholder');
        var errorEl = document.getElementById('ai-digest-error');

        digestBtn.disabled = true;
        loading.style.display = 'block';
        result.style.display = 'none';
        placeholder.style.display = 'none';
        errorEl.style.display = 'none';

        fetch('{{ route('ai.weeklyDigest') }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
            body: '{}'
        }).then(function(r) { return r.json(); }).then(function(res) {
            loading.style.display = 'none';
            if (res.error) {
                errorEl.style.display = 'block';
                errorEl.textContent = res.error;
            } else {
                document.getElementById('ai-digest-text').innerHTML = window.renderAiMarkdown(res.digest || '');
                result.style.display = 'block';
            }
        }).catch(function() {
            loading.style.display = 'none';
            errorEl.style.display = 'block';
            errorEl.textContent = '{{ __('Request failed. Please try again.') }}';
        }).finally(function() {
            digestBtn.disabled = false;
        });
    });
})();
@endif

// AI Pipeline Health
@if(auth()->user()->tenant->ai_enabled && !auth()->user()->isFieldScout())
(function() {
    var healthBtn = document.getElementById('ai-pipeline-health-btn');
    if (!healthBtn) return;
    healthBtn.addEventListener('click', function() {
        var loading = document.getElementById('ai-pipeline-health-loading');
        var result = document.getElementById('ai-pipeline-health-result');
        var placeholder = document.getElementById('ai-pipeline-health-placeholder');
        var errorEl = document.getElementById('ai-pipeline-health-error');

        healthBtn.disabled = true;
        loading.style.display = 'block';
        result.style.display = 'none';
        placeholder.style.display = 'none';
        errorEl.style.display = 'none';

        fetch('{{ url("/ai/pipeline-health") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
            body: '{}'
        }).then(function(r) { return r.json(); }).then(function(res) {
            loading.style.display = 'none';
            if (res.error) {
                errorEl.style.display = 'block';
                errorEl.textContent = res.error;
            } else {
                document.getElementById('ai-pipeline-health-text').innerHTML = window.renderAiMarkdown(res.analysis || '');
                result.style.display = 'block';
            }
        }).catch(function() {
            loading.style.display = 'none';
            errorEl.style.display = 'block';
            errorEl.textContent = '{{ __("Request failed. Please try again.") }}';
        }).finally(function() {
            healthBtn.disabled = false;
        });
    });
})();
@endif
