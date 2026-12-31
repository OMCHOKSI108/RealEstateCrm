            }).then(function(r) {
                if (!r.ok) throw new Error('Failed');
                return r.json();
            }).then(function(data) {
                if (data.success || data.deal) {
                    // Restore original HTML first
                    cardBody.innerHTML = originalHtml;
                    btn.style.display = '';

                    // Update contract price display
                    var newPriceEl = card.querySelector('[data-field="contract_price"]');
                    if (newPriceEl && contractPrice) {
                        newPriceEl.dataset.rawValue = contractPrice;
                        newPriceEl.textContent = '$' + Number(contractPrice).toLocaleString(undefined, {minimumFractionDigits: 0, maximumFractionDigits: 0});
                    }

                    // Update fee display (assignment_fee or total_commission based on mode)
                    var newFeeEl = card.querySelector('[data-field="' + feeName + '"]');
                    if (newFeeEl && feeValue) {
                        newFeeEl.dataset.rawValue = feeValue;
                        newFeeEl.textContent = '$' + Number(feeValue).toLocaleString(undefined, {minimumFractionDigits: 0, maximumFractionDigits: 0});
                    }

                    showToast('{{ __("Deal updated successfully") }}', 'success');
                } else {
                    throw new Error('Failed');
                }
            }).catch(function() {
                cardBody.innerHTML = originalHtml;
                btn.style.display = '';
                showToast('{{ __("Failed to save changes") }}', 'error');
            });
        });

        // Allow Enter key to save and Escape to cancel
        cardBody.addEventListener('keydown', function(ev) {
            if (ev.key === 'Enter') {
                ev.preventDefault();
                ev.stopPropagation();
                var saveBtn = cardBody.querySelector('.quick-edit-save');
                if (saveBtn && !saveBtn.disabled) saveBtn.click();
            } else if (ev.key === 'Escape') {
                ev.stopPropagation();
                var cancelBtn = cardBody.querySelector('.quick-edit-cancel');
                if (cancelBtn) cancelBtn.click();
            }
        });
    });

    // ── Keyboard ─────────────────────────────────────────
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            closeDealPanel();
            var aiM = document.getElementById('pipeline-ai-modal');
            if (aiM) bootstrap.Modal.getInstance(aiM)?.hide();
        }
    });
})();

@if(auth()->user()->tenant->ai_enabled)
@include('deals._partials.pipeline.aianalyzedeal-2')@include('deals._partials.pipeline.applypipelineaction')@endif
