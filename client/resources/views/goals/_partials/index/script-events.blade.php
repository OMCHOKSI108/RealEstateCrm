                var cardsEl = document.getElementById('goals-ai-cards');

                if (goalsAiData.length > 0) {
                    var html = '<h4 class="mb-2">{{ __("Recommended Goals") }}</h4>';
                    goalsAiData.forEach(function(goal, i) {
                        var label = metricLabels[goal.metric] || goal.metric;
                        var period = periodLabels[goal.period] || goal.period;
                        var targetDisplay = goal.metric === 'revenue_earned'
                            ? '$' + parseFloat(goal.target_value).toLocaleString()
                            : parseFloat(goal.target_value).toLocaleString();
                        html += '<label class="d-flex align-items-start gap-2 p-2 border rounded mb-2" style="cursor: pointer;">';
                        html += '<input type="checkbox" class="form-check-input mt-1 ai-goal-check" data-index="' + i + '" checked>';
                        html += '<div class="flex-fill">';
                        html += '<div class="fw-bold">' + label + ' <span class="badge bg-purple-lt">' + period + '</span></div>';
                        html += '<div class="fs-3 text-primary">' + targetDisplay + '</div>';
                        if (goal.reason) {
                            html += '<div class="text-secondary small">' + goal.reason + '</div>';
                        }
                        html += '</div></label>';
                    });
                    cardsEl.innerHTML = html;
                    document.getElementById('goals-ai-accept-btn').style.display = 'inline-block';
                } else {
                    cardsEl.innerHTML = '<div class="text-secondary text-center py-2">{{ __("No structured goals could be generated. Try again.") }}</div>';
                }

                document.getElementById('goals-ai-result').style.display = 'block';
            }).catch(function() {
                document.getElementById('goals-ai-loading').style.display = 'none';
                document.getElementById('goals-ai-error').style.display = 'block';
                document.getElementById('goals-ai-error').textContent = '{{ __("Request failed. Please try again.") }}';
            });
        });

        document.getElementById('goals-ai-accept-btn').addEventListener('click', function() {
            var btn = this;
            var selected = [];
            document.querySelectorAll('.ai-goal-check:checked').forEach(function(cb) {
                var idx = parseInt(cb.dataset.index);
                if (goalsAiData[idx]) {
                    selected.push({
                        metric: goalsAiData[idx].metric,
                        target_value: goalsAiData[idx].target_value,
                        period: goalsAiData[idx].period
                    });
                }
            });

            if (selected.length === 0) {
                alert('{{ __("Please select at least one goal.") }}');
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> {{ __("Creating...") }}';

            fetch('{{ url("/goals/store-from-ai") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ goals: selected })
            }).then(function(r) { return r.json(); }).then(function(res) {
                if (res.success) {
                    window.location.reload();
                } else {
                    btn.disabled = false;
                    btn.innerHTML = '{{ __("Add Selected Goals") }}';
                    alert(res.error || '{{ __("Failed to create goals.") }}');
                }
            }).catch(function() {
                btn.disabled = false;
                btn.innerHTML = '{{ __("Add Selected Goals") }}';
                alert('{{ __("Request failed. Please try again.") }}');
            });
        });
    }
});
