
document.addEventListener('DOMContentLoaded', function() {
    var csrf = document.querySelector('meta[name="csrf-token"]').content;
    var propertyId = {{ $property->id }};
    var currencySymbol = '{{ Fmt::currencySymbol() }}';
    var jsLocale = '{{ Fmt::jsLocale() }}';

    // Initialize tooltips
    var tooltipList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipList.map(function(el) { return new bootstrap.Tooltip(el); });

    // ── Adjustments dynamic rows ──
    var adjContainer = document.getElementById('adjustments-container');
    var adjIdx = 0;

    function addAdjustmentRow(reason, amount) {
        reason = reason || '';
        amount = amount || '';
        var row = document.createElement('div');
        row.className = 'row g-2 mb-2 adjustment-row';
        row.innerHTML = '<div class="col-md-6"><input type="text" class="form-control form-control-sm adj-reason" placeholder="{{ __("Reason (e.g. Size Adjustment)") }}" value="' + reason.replace(/"/g, '&quot;') + '"></div>' +
            '<div class="col-md-4"><input type="number" class="form-control form-control-sm adj-amount" placeholder="{{ __("Amount") }}" step="0.01" value="' + amount + '"></div>' +
            '<div class="col-md-2"><button type="button" class="btn btn-ghost-danger btn-sm btn-remove-adj"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button></div>';
        adjContainer.appendChild(row);
        row.querySelector('.btn-remove-adj').addEventListener('click', function() {
            row.remove();
            recalcAdjustedPrice();
        });
        row.querySelector('.adj-amount').addEventListener('input', recalcAdjustedPrice);
        recalcAdjustedPrice();
    }

    document.getElementById('add-adjustment-btn').addEventListener('click', function() {
        addAdjustmentRow('', '');
    });

    function recalcAdjustedPrice() {
        var salePrice = parseFloat(document.getElementById('comp-sale-price').value) || 0;
        var total = 0;
        document.querySelectorAll('.adj-amount').forEach(function(input) {
            total += parseFloat(input.value) || 0;
        });
        var adjusted = salePrice + total;
        document.getElementById('calculated-adjusted-price').textContent = currencySymbol + adjusted.toLocaleString(jsLocale, { minimumFractionDigits: 0, maximumFractionDigits: 0 });
    }

    document.getElementById('comp-sale-price').addEventListener('input', recalcAdjustedPrice);

    // ── Collect adjustments into hidden fields before submit ──
    document.getElementById('comp-form').addEventListener('submit', function(e) {
        // Remove any old hidden adjustment fields
        this.querySelectorAll('input[name^="adjustments"]').forEach(function(el) { el.remove(); });

        document.querySelectorAll('.adjustment-row').forEach(function(row) {
            var reason = row.querySelector('.adj-reason').value.trim();
            var amount = row.querySelector('.adj-amount').value;
            if (reason && amount) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'adjustments[' + reason + ']';
                input.value = amount;
                e.target.appendChild(input);
            }
        });
    });

    // ── Edit Comp ──
    var originalAction = document.getElementById('comp-form').action;
    document.querySelectorAll('.btn-edit-comp').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var comp = JSON.parse(this.dataset.comp);
            var form = document.getElementById('comp-form');

            form.action = '{{ url("/comps") }}/' + comp.id;
            document.getElementById('comp-method').value = 'PUT';
            document.getElementById('comp-form-title').textContent = '{{ __("Edit Comparable Sale") }}';
            document.getElementById('comp-submit-btn').textContent = '{{ __("Update Comparable") }}';
            document.getElementById('comp-cancel-btn').style.display = 'inline-block';

            document.getElementById('comp-address').value = comp.address || '';
            document.getElementById('comp-sale-price').value = comp.sale_price || '';
            document.getElementById('comp-sale-date').value = comp.sale_date ? comp.sale_date.substring(0, 10) : '';
            document.getElementById('comp-sqft').value = comp.sqft || '';
            document.getElementById('comp-beds').value = comp.beds || '';
            document.getElementById('comp-baths').value = comp.baths || '';
            document.getElementById('comp-year-built').value = comp.year_built || '';
            document.getElementById('comp-distance').value = comp.distance_miles || '';
            document.getElementById('comp-condition').value = comp.condition || '';
            document.getElementById('comp-notes').value = comp.notes || '';

            // Clear and repopulate adjustments
            adjContainer.innerHTML = '';
            if (comp.adjustments && typeof comp.adjustments === 'object') {
                Object.keys(comp.adjustments).forEach(function(reason) {
                    addAdjustmentRow(reason, comp.adjustments[reason]);
                });
            }

            recalcAdjustedPrice();
            document.getElementById('add-comp-card').scrollIntoView({ behavior: 'smooth' });
        });
    });

    document.getElementById('comp-cancel-btn').addEventListener('click', function() {
        var form = document.getElementById('comp-form');
        form.action = originalAction;
        document.getElementById('comp-method').value = 'POST';
        document.getElementById('comp-form-title').textContent = '{{ __("Add Comparable Sale") }}';
        document.getElementById('comp-submit-btn').textContent = '{{ __("Add Comparable") }}';
        this.style.display = 'none';
        form.reset();
        adjContainer.innerHTML = '';
        recalcAdjustedPrice();
    });

