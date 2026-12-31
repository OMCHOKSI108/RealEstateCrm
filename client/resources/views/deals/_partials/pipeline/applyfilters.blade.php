    const searchInput = document.getElementById('pipeline-search');
    const agentFilter = document.getElementById('pipeline-agent-filter');

    function applyFilters() {
        const params = new URLSearchParams();
        const search = searchInput ? searchInput.value.trim() : '';
        const agent = agentFilter ? agentFilter.value : '';
        if (search) params.set('search', search);
        if (agent) params.set('agent', agent);
        const qs = params.toString();
        window.location.href = '{{ url("/pipeline") }}' + (qs ? '?' + qs : '');
    }

    if (searchInput) {
        searchInput.addEventListener('keydown', e => {
            if (e.key === 'Enter') { e.preventDefault(); applyFilters(); }
        });
    }
    if (agentFilter) {
        agentFilter.addEventListener('change', applyFilters);
    }

    // ── Move-to dropdown buttons ────────────────────────
    document.querySelectorAll('.move-deal-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var dealId = this.dataset.dealId;
            var stage = this.dataset.stage;
            fetch(baseUrl + '/' + dealId + '/stage', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ stage: stage })
            }).then(function(r) {
                if (r.ok) location.reload();
                else showToast('{{ __("Failed to move deal. Please try again.") }}', 'error');
            });
        });
    });

    // ── Quick Edit on deal cards ─────────────────────────
    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.quick-edit-btn');
        if (!btn) return;
        e.stopPropagation();
        e.preventDefault();

        var card = btn.closest('.deal-card');
        var dealId = btn.dataset.dealId;

        // Get current values from card content
        var priceEl = card.querySelector('[data-field="contract_price"]');
        var feeField = '{{ $businessMode === "realestate" ? "total_commission" : "assignment_fee" }}';
        var feeEl = card.querySelector('[data-field="' + feeField + '"]');
        var currentPrice = priceEl ? priceEl.dataset.rawValue || '' : '';
        var currentFee = feeEl ? feeEl.dataset.rawValue || '' : '';

        // Store original content
        var cardBody = card.querySelector('.deal-card-body');
        if (!cardBody) return;
        var originalHtml = cardBody.innerHTML;

        // Hide the quick-edit button while editing
        btn.style.display = 'none';

        var feeLabel = '{{ $businessMode === "realestate" ? __("Total Commission") : __("Assignment Fee") }}';
        var feeName = feeField;

        cardBody.innerHTML =
            '<div class="quick-edit-form" onclick="event.stopPropagation()">' +
            '<div class="mb-2"><label class="form-label form-label-sm mb-0">{{ __("Contract Price") }}</label>' +
            '<input type="number" class="form-control form-control-sm" name="contract_price" value="' + currentPrice + '" step="0.01"></div>' +
            '<div class="mb-2"><label class="form-label form-label-sm mb-0">' + feeLabel + '</label>' +
            '<input type="number" class="form-control form-control-sm" name="' + feeName + '" value="' + currentFee + '" step="0.01"></div>' +
            '<div class="d-flex gap-1">' +
            '<button type="button" class="btn btn-sm btn-primary quick-edit-save">{{ __("Save") }}</button>' +
            '<button type="button" class="btn btn-sm btn-ghost-secondary quick-edit-cancel">{{ __("Cancel") }}</button>' +
            '</div></div>';

        // Focus first input
        var firstInput = cardBody.querySelector('input[name="contract_price"]');
        if (firstInput) firstInput.focus();

        // Cancel - restore original
        cardBody.querySelector('.quick-edit-cancel').addEventListener('click', function(ev) {
            ev.stopPropagation();
            cardBody.innerHTML = originalHtml;
            btn.style.display = '';
        });

        // Save
        cardBody.querySelector('.quick-edit-save').addEventListener('click', function(ev) {
            ev.stopPropagation();
            var form = cardBody.querySelector('.quick-edit-form');
            var contractPrice = form.querySelector('[name="contract_price"]').value;
            var feeInput = form.querySelector('[name="' + feeName + '"]');
            var feeValue = feeInput ? feeInput.value : '';
            var saveBtn = form.querySelector('.quick-edit-save');
            saveBtn.disabled = true;
            saveBtn.textContent = '{{ __("Saving...") }}';

            var payload = { contract_price: contractPrice || null };
            payload[feeName] = feeValue || null;

            fetch(baseUrl + '/' + dealId, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload)
