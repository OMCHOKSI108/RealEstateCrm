<script>
document.addEventListener('DOMContentLoaded', function() {
    var csrf = document.querySelector('meta[name="csrf-token"]').content;

    // AI Risk Assessment
    var buyerRiskBtn = document.getElementById('btn-buyer-risk-ai');
    if (buyerRiskBtn) {
        var buyerRiskModalEl = document.getElementById('buyer-risk-ai-modal');
        var buyerRiskModal = new bootstrap.Modal(buyerRiskModalEl);
        var lastBuyerRiskText = '';

        buyerRiskModalEl.addEventListener('hide.bs.modal', function() {
            if (buyerRiskModalEl.contains(document.activeElement)) {
                document.activeElement.blur();
            }
        });

        buyerRiskBtn.addEventListener('click', function() {
            document.getElementById('buyer-risk-ai-loading').style.display = 'block';
            document.getElementById('buyer-risk-ai-result').style.display = 'none';
            document.getElementById('buyer-risk-ai-error').style.display = 'none';
            document.getElementById('buyer-risk-ai-copy-btn').style.display = 'none';
            document.getElementById('buyer-risk-ai-save-btn').style.display = 'none';
            lastBuyerRiskText = '';
            buyerRiskModal.show();

            fetch('{{ url("/ai/buyer-risk") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ buyer_id: {{ $buyer->id }} })
            }).then(function(r) { return r.json(); }).then(function(res) {
                if (res.error) {
                    document.getElementById('buyer-risk-ai-loading').style.display = 'none';
                    document.getElementById('buyer-risk-ai-error').style.display = 'block';
                    document.getElementById('buyer-risk-ai-error').textContent = res.error;
                    return;
                }
                lastBuyerRiskText = res.assessment || '';
                document.getElementById('buyer-risk-ai-loading').style.display = 'none';
                document.getElementById('buyer-risk-ai-result').style.display = 'block';
                document.getElementById('buyer-risk-ai-text').innerHTML = window.renderAiMarkdown(lastBuyerRiskText);
                document.getElementById('buyer-risk-ai-copy-btn').style.display = 'inline-block';
                document.getElementById('buyer-risk-ai-save-btn').style.display = 'inline-block';
            }).catch(function() {
                document.getElementById('buyer-risk-ai-loading').style.display = 'none';
                document.getElementById('buyer-risk-ai-error').style.display = 'block';
                document.getElementById('buyer-risk-ai-error').textContent = '{{ __("Request failed. Please try again.") }}';
            });
        });

        document.getElementById('buyer-risk-ai-copy-btn').addEventListener('click', function() {
            navigator.clipboard.writeText(lastBuyerRiskText).then(function() {
                var btn = document.getElementById('buyer-risk-ai-copy-btn');
                var orig = btn.textContent;
                btn.textContent = '{{ __("Copied!") }}';
                setTimeout(function() { btn.textContent = orig; }, 2000);
            });
        });

        document.getElementById('buyer-risk-ai-save-btn').addEventListener('click', function() {
            var btn = this;
            btn.disabled = true;
            btn.textContent = '{{ __("Saving...") }}';
            fetch('{{ url("/ai/apply-buyer-notes") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ buyer_id: {{ $buyer->id }}, notes: lastBuyerRiskText })
            }).then(function(r) { return r.json(); }).then(function(res) {
                if (res.success) {
                    btn.textContent = '{{ __("Saved!") }}';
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
    }

    // Recalculate Score
    var recalcBtn = document.getElementById('btn-recalculate-score');
    if (recalcBtn) {
        var recalcOrigLabel = recalcBtn.innerHTML;
        recalcBtn.addEventListener('click', function() {
            var oldScore = parseInt(document.getElementById('score-display').textContent) || 0;
            recalcBtn.disabled = true;
            recalcBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> {{ __("Recalculating...") }}';
            fetch('{{ url("/buyers/" . $buyer->id . "/recalculate-score") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: '{}'
            }).then(function(r) {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            }).then(function(res) {
                if (res.success) {
                    var newScore = res.buyer_score;
                    if (newScore === oldScore) {
                        recalcBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg> {{ __("Score is up to date") }}';
                        recalcBtn.classList.remove('btn-outline-primary');
                        recalcBtn.classList.add('btn-outline-success');
                        setTimeout(function() {
                            recalcBtn.innerHTML = recalcOrigLabel;
                            recalcBtn.classList.remove('btn-outline-success');
                            recalcBtn.classList.add('btn-outline-primary');
                            recalcBtn.disabled = false;
                        }, 2500);
                    } else {
                        recalcBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg> {{ __("Updated!") }} ' + oldScore + ' → ' + newScore;
                        recalcBtn.classList.remove('btn-outline-primary');
                        recalcBtn.classList.add('btn-outline-success');
                        setTimeout(function() { location.reload(); }, 1500);
                    }
                } else {
                    recalcBtn.innerHTML = '{{ __("Failed — try again") }}';
                    recalcBtn.classList.remove('btn-outline-primary');
                    recalcBtn.classList.add('btn-outline-danger');
                    setTimeout(function() {
                        recalcBtn.innerHTML = recalcOrigLabel;
                        recalcBtn.classList.remove('btn-outline-danger');
                        recalcBtn.classList.add('btn-outline-primary');
                        recalcBtn.disabled = false;
                    }, 2500);
                }
            }).catch(function(err) {
                console.error('Recalculate error:', err);
                recalcBtn.innerHTML = '{{ __("Failed — try again") }}';
                recalcBtn.classList.remove('btn-outline-primary');
                recalcBtn.classList.add('btn-outline-danger');
                setTimeout(function() {
                    recalcBtn.innerHTML = recalcOrigLabel;
                    recalcBtn.classList.remove('btn-outline-danger');
                    recalcBtn.classList.add('btn-outline-primary');
                    recalcBtn.disabled = false;
                }, 2500);
            });
        });
    }
});
</script>