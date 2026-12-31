    // ── AI ARV Analysis ──
    @if(auth()->user()->tenant->ai_enabled)
    (function() {
        var arvAiModalEl = document.getElementById('arv-ai-modal');
        var arvAiModal = new bootstrap.Modal(arvAiModalEl);
        var lastArvAiText = '';

        arvAiModalEl.addEventListener('hide.bs.modal', function() {
            if (arvAiModalEl.contains(document.activeElement)) document.activeElement.blur();
        });

        document.getElementById('arv-ai-btn').addEventListener('click', function() {
            document.getElementById('arv-ai-loading').style.display = 'block';
            document.getElementById('arv-ai-result').style.display = 'none';
            document.getElementById('arv-ai-error').style.display = 'none';
            document.getElementById('arv-ai-copy-btn').style.display = 'none';
            arvAiModal.show();

            fetch('{{ url("/ai/arv-analysis") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ property_id: propertyId })
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                if (res.error) {
                    document.getElementById('arv-ai-loading').style.display = 'none';
                    document.getElementById('arv-ai-error').style.display = 'block';
                    document.getElementById('arv-ai-error').textContent = res.error;
                    return;
                }
                lastArvAiText = res.analysis || '';
                document.getElementById('arv-ai-loading').style.display = 'none';
                document.getElementById('arv-ai-result').style.display = 'block';
                document.getElementById('arv-ai-text').innerHTML = window.renderAiMarkdown(res.analysis);
                document.getElementById('arv-ai-copy-btn').style.display = 'inline-block';
                document.getElementById('arv-ai-apply-section').style.display = 'flex';
                document.getElementById('arv-ai-apply-value').value = {{ $avgAdjusted > 0 ? round($avgAdjusted) : 0 }};
            })
            .catch(function() {
                document.getElementById('arv-ai-loading').style.display = 'none';
                document.getElementById('arv-ai-error').style.display = 'block';
                document.getElementById('arv-ai-error').textContent = '{{ __("Request failed. Please try again.") }}';
            });
        });

        document.getElementById('arv-ai-copy-btn').addEventListener('click', function() {
            var btn = this;
            navigator.clipboard.writeText(lastArvAiText).then(function() {
                btn.textContent = '{{ __("Copied!") }}';
                setTimeout(function() { btn.textContent = '{{ __("Copy to Clipboard") }}'; }, 2000);
            });
        });

        document.getElementById('arv-ai-apply-btn').addEventListener('click', function() {
            var btn = this;
            var arvValue = document.getElementById('arv-ai-apply-value').value;
            if (!arvValue || parseFloat(arvValue) <= 0) { alert('{{ __("Enter a valid list price.") }}'); return; }
            btn.disabled = true;
            btn.textContent = '{{ __("Applying...") }}';
            fetch('{{ url("/ai/apply-property-field") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ property_id: propertyId, field: 'list_price', value: arvValue })
            }).then(function(r) { return r.json(); }).then(function(res) {
                if (res.success) {
                    btn.textContent = '{{ __("Applied!") }}';
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-outline-success');
                    setTimeout(function() { location.reload(); }, 800);
                } else {
                    btn.textContent = '{{ __("Failed") }}';
                    btn.disabled = false;
                }
            }).catch(function() {
                btn.textContent = '{{ __("Failed") }}';
                btn.disabled = false;
            });
        });
    })();
    @endif

    // ── CMA Bar Chart ──
    @if($compCount > 0)
    var compData = @json($comps->map(fn($c) => ['address' => \Illuminate\Support\Str::limit($c->address, 20), 'adjusted_price' => (float) $c->adjusted_price])->values());
    var suggestedLow = {{ $suggestedLow }};
    var suggestedHigh = {{ $suggestedHigh }};

    if (compData.length > 0) {
        new ApexCharts(document.getElementById('arv-chart'), {
            chart: {
                type: 'bar',
                height: 250,
                fontFamily: 'inherit',
                toolbar: { show: false },
                animations: { enabled: true, easing: 'easeinout', speed: 600 },
            },
            series: [{
                name: '{{ __("Adjusted Price") }}',
                data: compData.map(function(c) { return c.adjusted_price; })
            }],
            colors: ['#206bc4'],
            plotOptions: {
                bar: { borderRadius: 4, columnWidth: '60%' }
            },
            xaxis: {
                categories: compData.map(function(c) { return c.address; }),
                labels: { style: { colors: '#667382', fontSize: '11px' }, rotate: -30 }
            },
            yaxis: {
                labels: {
                    style: { colors: '#667382', fontSize: '12px' },
                    formatter: function(val) { return currencySymbol + val.toLocaleString(jsLocale, { maximumFractionDigits: 0 }); }
                }
            },
            grid: { strokeDashArray: 4, borderColor: '#e6e8eb' },
            dataLabels: { enabled: false },
            annotations: {
                yaxis: [
                    {
                        y: suggestedLow,
                        y2: suggestedHigh,
                        borderColor: 'transparent',
                        fillColor: '#2fb344',
                        opacity: 0.15,
                        label: {
                            borderColor: '#2fb344',
                            style: { color: '#fff', background: '#2fb344', fontSize: '11px' },
                            text: '{{ __("Suggested Range") }}: ' + currencySymbol + suggestedLow.toLocaleString(jsLocale, { maximumFractionDigits: 0 }) + ' - ' + currencySymbol + suggestedHigh.toLocaleString(jsLocale, { maximumFractionDigits: 0 }),
                            position: 'front'
                        }
                    }
                ]
            },
            tooltip: {
                y: { formatter: function(val) { return currencySymbol + val.toLocaleString(jsLocale); } }
            }
        }).render();
    }
    @endif
