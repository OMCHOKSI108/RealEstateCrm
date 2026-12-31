                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">{{ __('Contract Date') }}</label>
                            <input type="date" name="contract_date" class="form-control" value="${deal.contract_date ? deal.contract_date.split('T')[0] : ''}">
                        </div>
                        <div class="col-6">
                            <label class="form-label">{{ __('Closing Date') }}</label>
                            <input type="date" name="closing_date" class="form-control" value="${deal.closing_date ? deal.closing_date.split('T')[0] : ''}">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Inspection Period (days)') }}</label>
                        <input type="number" name="inspection_period_days" class="form-control" min="0" value="${deal.inspection_period_days || ''}">
                    </div>
                    ${deal.due_diligence_end_date ? `<div class="alert ${deal.is_due_diligence_urgent ? 'alert-danger' : 'alert-info'} mb-3"><strong>{{ __('Due Diligence:') }}</strong> {{ __('Ends') }} ${new Date(deal.due_diligence_end_date).toLocaleDateString()} (${deal.due_diligence_days_remaining ?? '?'} {{ __('days left') }})</div>` : ''}
                    <div class="mb-3">
                        <label class="form-label">{{ __('Notes') }}</label>
                        <textarea name="notes" class="form-control" rows="3">${deal.notes || ''}</textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill" id="panel-save-btn">{{ __('Save Changes') }}</button>
                        @if(auth()->user()->tenant->ai_enabled)
                        <button type="button" class="btn btn-outline-purple" onclick="aiAnalyzeDeal(${deal.id})" title="{{ __('AI Deal Analysis') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                            {{ __('AI Analyze') }}
                        </button>
                        <button type="button" class="btn btn-outline-info" onclick="aiStageAdvice(${deal.id})" title="{{ __('AI Stage Advisor') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sparkles" width="18" height="18" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>
                            {{ __('Stage Advisor') }}
                        </button>
                        @endif
                    </div>
                </form>
                <hr>
                <h4>{{ __('Documents') }}</h4>
                <form action="{{ url('/pipeline') }}/${deal.id}/documents" method="POST" enctype="multipart/form-data" class="mb-3">
                    <input type="hidden" name="_token" value="${csrfToken}">
                    <div class="input-group">
                        <input type="file" name="document" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                        <button type="submit" class="btn btn-sm btn-outline-primary">{{ __('Upload') }}</button>
                    </div>
                    <small class="text-secondary">{{ __('PDF, JPG, PNG. Max 10MB.') }}</small>
                </form>
            `;

            if (deal.documents && deal.documents.length) {
                html += '<div class="list-group list-group-flush">';
                deal.documents.forEach(doc => {
                    html += `<a href="{{ url('/pipeline/documents') }}/${doc.id}/download" class="list-group-item list-group-item-action">${doc.original_name} <small class="text-secondary">(${(doc.size / 1024).toFixed(1)} KB)</small></a>`;
                });
                html += '</div>';
            } else {
                html += '<p class="text-secondary">{{ __('No documents uploaded.') }}</p>';
            }

            if (deal.buyer_matches && deal.buyer_matches.length) {
                html += '<hr><h4>{{ __('Matched') }} {{ $modeTerms['buyer_label'] ?? __('Buyers') }}</h4><div class="list-group list-group-flush">';
                deal.buyer_matches.forEach(m => {
                    const scoreClass = m.match_score >= 70 ? 'bg-green-lt' : (m.match_score >= 40 ? 'bg-yellow-lt' : 'bg-red-lt');
                    const sparkSvg = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M16 18a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm0 -12a2 2 0 0 1 2 2a2 2 0 0 1 2 -2a2 2 0 0 1 -2 -2a2 2 0 0 1 -2 2zm-7 12a6 6 0 0 1 6 -6a6 6 0 0 1 -6 -6a6 6 0 0 1 -6 6a6 6 0 0 1 6 6z"/></svg>';
                    const aiBtn = @json(auth()->user()->tenant->ai_enabled ?? false) ? `<button class="btn btn-outline-purple btn-sm ms-1" onclick="aiDraftBuyerMsg(${deal.id}, ${m.buyer ? m.buyer.id : 0})" title="{{ __('AI Draft Message') }}">${sparkSvg}</button><button class="btn btn-outline-info btn-sm ms-1" onclick="aiExplainMatch(${deal.id}, ${m.buyer ? m.buyer.id : 0})" title="{{ __('Explain Match') }}">${sparkSvg}</button>` : '';
                    html += `<div class="list-group-item d-flex justify-content-between align-items-center">
                        <div><strong>${m.buyer ? m.buyer.company_name : '-'}</strong><br><small class="text-secondary">${m.buyer ? m.buyer.contact_name : ''}</small></div>
                        <div class="d-flex align-items-center">${aiBtn}<span class="badge ${scoreClass} ms-1">${m.match_score}%</span></div>
                    </div>`;
                });
                html += '</div>';
            }

            document.getElementById('panel-content').innerHTML = html;

            document.getElementById('deal-edit-form').addEventListener('submit', function(e) {
                e.preventDefault();
                const btn = document.getElementById('panel-save-btn');
                btn.disabled = true;
                btn.textContent = '{{ __('Saving...') }}';

                const formData = new FormData(this);
                const data = {};
                formData.forEach((val, key) => data[key] = val);

                fetch(baseUrl + '/' + this.dataset.dealId, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(data)
                }).then(r => {
                    if (!r.ok) throw new Error('Failed');
                    return r.json();
                }).then(result => {
                    if (result.success) {
                        closeDealPanel();
                        showToast('{{ ($businessMode ?? "wholesale") === "realestate" ? __("Transaction updated successfully") : __("Deal updated successfully") }}', 'success');
                        setTimeout(() => location.reload(), 500);
                    }
                }).catch(() => {
                    btn.disabled = false;
                    btn.textContent = '{{ __('Save Changes') }}';
                    showToast('{{ __('Failed to save changes') }}', 'error');
                });
            });
        }).catch(() => {
            document.getElementById('panel-content').innerHTML = '<p class="text-danger">{{ __('Failed to load deal details.') }}</p>';
        });
    }

    function closeDealPanel() {
        document.getElementById('dealBackdrop').classList.remove('open');
        document.getElementById('dealPanel').classList.remove('open');
    }

    // ── Search & filter ──────────────────────────────────
