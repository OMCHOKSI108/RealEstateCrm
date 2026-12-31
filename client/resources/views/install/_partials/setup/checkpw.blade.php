<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password confirmation validation
    var pw = document.getElementById('admin_password');
    var confirm = document.getElementById('admin_password_confirmation');
    function checkPw() {
        if (confirm.value && pw.value !== confirm.value) {
            confirm.classList.add('is-invalid');
        } else {
            confirm.classList.remove('is-invalid');
        }
    }
    pw?.addEventListener('input', checkPw);
    confirm?.addEventListener('input', checkPw);

    // Business mode card selection
    var modeCards = document.querySelectorAll('.mode-card');
    var companyInput = document.getElementById('company_name');

    modeCards.forEach(function(card) {
        card.addEventListener('click', function() {
            modeCards.forEach(function(c) { c.classList.remove('active'); });
            card.classList.add('active');
            var radio = card.querySelector('.mode-radio');
            radio.checked = true;
            // Update company placeholder
            if (!companyInput) return;
            companyInput.placeholder = radio.value === 'realestate'
                ? '{{ __("e.g. Apex Realty Group") }}'
                : '{{ __("e.g. Apex Wholesale Properties") }}';
        });
    });

    // Loading overlay on form submit
    var overlay = document.getElementById('install-action-overlay');
    var overlayMessage = document.getElementById('install-action-overlay-message');
    var busy = false;

    document.querySelectorAll('form[data-busy-submit]').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            if (pw && confirm && pw.value !== confirm.value) {
                e.preventDefault();
                confirm.classList.add('is-invalid');
                confirm.focus();
                return false;
            }
            if (busy) return false;
            busy = true;
            form.querySelectorAll('button, input[type="submit"]').forEach(function(btn) {
                btn.disabled = true;
            });
            overlayMessage.textContent = form.getAttribute('data-busy-message') || overlayMessage.textContent;
            overlay.classList.remove('d-none');
            document.body.classList.add('overflow-hidden');
        });
    });

});
</script>