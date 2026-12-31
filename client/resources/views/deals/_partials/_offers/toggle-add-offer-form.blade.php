<script>
(function() {
    var csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    var headers = { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' };

    // Toggle add offer form
    var toggleBtn = document.getElementById('offers-toggle-form-btn');
    var formWrapper = document.getElementById('offers-form-wrapper');
    var cancelBtn = document.getElementById('offers-cancel-form-btn');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            formWrapper.style.display = formWrapper.style.display === 'none' ? 'block' : 'none';
        });
    }
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            formWrapper.style.display = 'none';
        });
    }

    // Accept / Reject buttons
    document.querySelectorAll('.offer-action-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var offerId = this.getAttribute('data-offer-id');
            var action = this.getAttribute('data-action');
            var actionBtn = this;
            actionBtn.disabled = true;

            fetch('{{ url("/offers") }}/' + offerId, {
                method: 'PATCH',
                headers: headers,
                body: JSON.stringify({ status: action })
            }).then(function(r) { return r.json(); }).then(function(data) {
                if (data.success) location.reload();
                else { actionBtn.disabled = false; }
            }).catch(function() { actionBtn.disabled = false; });
        });
    });

    // Counter toggle
    document.querySelectorAll('.offer-counter-toggle').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var offerId = this.getAttribute('data-offer-id');
            var counterEl = document.getElementById('offer-counter-' + offerId);
            counterEl.classList.toggle('d-none');
            counterEl.classList.toggle('d-flex');
        });
    });

    // Counter submit
    document.querySelectorAll('.offer-counter-submit').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var offerId = this.getAttribute('data-offer-id');
            var priceInput = document.querySelector('.offer-counter-price[data-offer-id="' + offerId + '"]');
            var counterPrice = priceInput.value;
            if (!counterPrice || parseFloat(counterPrice) <= 0) return;

            btn.disabled = true;
            fetch('{{ url("/offers") }}/' + offerId, {
                method: 'PATCH',
                headers: headers,
                body: JSON.stringify({ status: 'countered', counter_price: counterPrice })
            }).then(function(r) { return r.json(); }).then(function(data) {
                if (data.success) location.reload();
                else { btn.disabled = false; }
            }).catch(function() { btn.disabled = false; });
        });
    });

    // Delete offer
    document.querySelectorAll('.offer-delete-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            if (!confirm('{{ __('Delete this offer?') }}')) return;
            var offerId = this.getAttribute('data-offer-id');
            fetch('{{ url("/offers") }}/' + offerId, {
                method: 'DELETE',
                headers: headers
            }).then(function(r) { return r.json(); }).then(function(data) {
                if (data.success) location.reload();
            });
        });
    });
})();
</script>