
            updateStageStats();

            // AJAX
            fetch(baseUrl + '/' + dealId + '/stage', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ stage: stage })
            }).then(r => {
                if (!r.ok) throw new Error('Failed');
                return r.json();
            }).then(data => {
                if (data.success) {
                    showToast('{{ ($businessMode ?? "wholesale") === "realestate" ? __("Transaction moved to") : __("Deal moved to") }} ' + row.querySelector('.stage-name').textContent, 'success');
                } else {
                    throw new Error('Failed');
                }
            }).catch(() => {
                // Revert
                showToast('{{ __('Failed to move deal. Please try again.') }}', 'error');
                targetGrid.querySelector('.stage-empty')?.remove();
                sourceGrid.querySelector('.stage-empty')?.remove();
                sourceGrid.appendChild(card);
                if (!targetGrid.querySelector('.deal-card')) {
                    targetGrid.innerHTML = '<div class="stage-empty">{{ __('No deals in this stage') }}</div>';
                }
                updateStageStats();
            });
        });
    });

    // ── Update badges/stats after move ───────────────────
    function updateStageStats() {
        document.querySelectorAll('.stage-row').forEach(row => {
            const count = row.querySelectorAll('.deal-card').length;
            const badge = row.querySelector('.stage-stats .badge');
            if (badge) badge.textContent = count;
        });
        const totalCount = document.querySelectorAll('.deal-card').length;
        const totalEl = document.querySelector('.pipeline-filters .ms-auto');
        if (totalEl) totalEl.textContent = totalCount + ' ' + (totalCount !== 1 ? '{{ __('deals') }}' : '{{ __('deal') }}') + ' {{ __('in pipeline') }}';
    }

    // ── Card click → slide-over ──────────────────────────
    document.addEventListener('click', e => {
        const body = e.target.closest('.deal-card-body');
        if (body) {
            e.stopPropagation();
            openDealPanel(body.dataset.dealId);
        }
    });

    document.getElementById('dealBackdrop').addEventListener('click', closeDealPanel);
    document.getElementById('panel-close').addEventListener('click', closeDealPanel);

    function openDealPanel(dealId) {
        document.getElementById('dealBackdrop').classList.add('open');
        document.getElementById('dealPanel').classList.add('open');
        document.getElementById('panel-content').innerHTML = '<p class="text-secondary">{{ __('Loading...') }}</p>';

        fetch(baseUrl + '/' + dealId, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        }).then(r => r.json()).then(deal => {
            document.getElementById('panel-title').innerHTML = deal.title + ' <a href="{{ url("/pipeline") }}/' + deal.id + '" class="btn btn-outline-primary btn-sm ms-2" title="{{ __('View Full Deal') }}"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 6h-6a2 2 0 0 0 -2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-6"/><path d="M11 13l9 -9"/><path d="M15 4h5v5"/></svg> {{ __('Open') }}</a>';
            let html = `
                <form id="deal-edit-form" data-deal-id="${deal.id}">
                    <div class="mb-3">
                        <label class="form-label">{{ __('Stage') }}</label>
                        <div><span class="badge bg-primary">${deal.stage.replace(/_/g, ' ')}</span></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Lead') }}</label>
                        <div>${deal.lead ? deal.lead.first_name + ' ' + deal.lead.last_name : '-'}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Property') }}</label>
                        <div>${deal.lead && deal.lead.property ? deal.lead.property.address : '-'}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Agent') }}</label>
                        <div>${deal.agent ? deal.agent.name : '-'}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Contract Price ($)') }}</label>
                        <input type="number" name="contract_price" class="form-control" step="0.01" value="${deal.contract_price || ''}">
                    </div>
                    @if($businessMode === 'wholesale')
                    <div class="mb-3">
                        <label class="form-label">{{ __('Assignment Fee ($)') }}</label>
                        <input type="number" name="assignment_fee" class="form-control" step="0.01" value="${deal.assignment_fee || ''}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Earnest Money ($)') }}</label>
                        <input type="number" name="earnest_money" class="form-control" step="0.01" value="${deal.earnest_money || ''}">
                    </div>
                    @else
                    <div class="mb-3">
                        <label class="form-label">{{ __('Listing Commission (%)') }}</label>
                        <input type="number" name="listing_commission_pct" class="form-control" step="0.01" min="0" max="100" value="${deal.listing_commission_pct || ''}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Buyer Commission (%)') }}</label>
                        <input type="number" name="buyer_commission_pct" class="form-control" step="0.01" min="0" max="100" value="${deal.buyer_commission_pct || ''}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Total Commission ($)') }}</label>
                        <input type="number" name="total_commission" class="form-control" step="0.01" value="${deal.total_commission || ''}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('MLS #') }}</label>
                        <input type="text" name="mls_number" class="form-control" maxlength="30" value="${deal.mls_number || ''}">
                    </div>
                    @endif
