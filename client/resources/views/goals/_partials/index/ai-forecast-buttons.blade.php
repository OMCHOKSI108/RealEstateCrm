
document.addEventListener('DOMContentLoaded', function() {
    var csrf = document.querySelector('meta[name="csrf-token"]').content;

    // AI Forecast buttons
    document.querySelectorAll('.btn-forecast').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var goalId = this.dataset.goalId;
            var modalEl = document.getElementById('forecast-modal');
            var modal = new bootstrap.Modal(modalEl);

            document.getElementById('forecast-loading').style.display = 'block';
            document.getElementById('forecast-result').style.display = 'none';
            document.getElementById('forecast-error').style.display = 'none';
            document.getElementById('forecast-ai-insight').style.display = 'none';

            modal.show();

            fetch('{{ url("/goals/forecast") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ goal_id: goalId })
            }).then(function(r) { return r.json(); }).then(function(res) {
                document.getElementById('forecast-loading').style.display = 'none';

                if (res.error) {
                    document.getElementById('forecast-error').style.display = 'block';
                    document.getElementById('forecast-error').textContent = res.error;
                    return;
                }

                document.getElementById('forecast-projected').textContent = parseFloat(res.projected_value).toLocaleString('{{ Fmt::jsLocale() }}', {maximumFractionDigits: 0});
                document.getElementById('forecast-completion').textContent = res.projected_completion_date || '{{ __("N/A") }}';
                document.getElementById('forecast-daily-rate').textContent = parseFloat(res.daily_rate).toLocaleString('{{ Fmt::jsLocale() }}', {maximumFractionDigits: 2}) + ' {{ __("per day") }}';
                document.getElementById('forecast-result').style.display = 'block';

                if (res.ai_insight) {
                    document.getElementById('forecast-ai-text').innerHTML = typeof window.renderAiMarkdown === 'function' ? window.renderAiMarkdown(res.ai_insight) : res.ai_insight.replace(/\n/g, '<br>');
                    document.getElementById('forecast-ai-insight').style.display = 'block';
                }
            }).catch(function() {
                document.getElementById('forecast-loading').style.display = 'none';
                document.getElementById('forecast-error').style.display = 'block';
                document.getElementById('forecast-error').textContent = '{{ __("Request failed. Please try again.") }}';
            });
        });
    });

    // Delete goal confirm
    document.querySelectorAll('.btn-delete-goal').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            if (!confirm('{{ __("Are you sure you want to delete this goal?") }}')) {
                e.preventDefault();
            }
        });
    });

    // AI Recommend Goals
    var goalsAiBtn = document.getElementById('btn-ai-recommend-goals');
    if (goalsAiBtn) {
        var goalsAiModalEl = document.getElementById('goals-ai-modal');
        var goalsAiModal = new bootstrap.Modal(goalsAiModalEl);
        var goalsAiData = [];

        @php
            $metricLabelsJson = json_encode(\App\Models\Goal::metricLabels());
        @endphp
        var metricLabels = @json(\App\Models\Goal::metricLabels());
        var periodLabels = { weekly: '{{ __("Weekly") }}', monthly: '{{ __("Monthly") }}', quarterly: '{{ __("Quarterly") }}' };

        goalsAiModalEl.addEventListener('hide.bs.modal', function() {
            if (goalsAiModalEl.contains(document.activeElement)) {
                document.activeElement.blur();
            }
        });

        goalsAiBtn.addEventListener('click', function() {
            goalsAiData = [];
            document.getElementById('goals-ai-loading').style.display = 'block';
            document.getElementById('goals-ai-result').style.display = 'none';
            document.getElementById('goals-ai-error').style.display = 'none';
            document.getElementById('goals-ai-accept-btn').style.display = 'none';

            goalsAiModal.show();

            fetch('{{ url("/ai/goal-recommendations") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            }).then(function(r) { return r.json(); }).then(function(res) {
                document.getElementById('goals-ai-loading').style.display = 'none';

                if (res.error) {
                    document.getElementById('goals-ai-error').style.display = 'block';
                    document.getElementById('goals-ai-error').textContent = res.error;
                    return;
                }

                // Show analysis text
                var analysisEl = document.getElementById('goals-ai-analysis');
                if (res.analysis) {
                    analysisEl.innerHTML = typeof window.renderAiMarkdown === 'function'
                        ? window.renderAiMarkdown(res.analysis)
                        : res.analysis.replace(/\n/g, '<br>');
                    analysisEl.style.display = 'block';
                } else {
                    analysisEl.style.display = 'none';
                }

                // Render goal cards with checkboxes
                goalsAiData = res.goals || [];
