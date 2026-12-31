
// Send Email modal: template loading
var templateSelect = document.getElementById('email-template-select');
if (templateSelect) {
    templateSelect.addEventListener('change', function() {
        var opt = this.options[this.selectedIndex];
        if (opt.value) {
            document.getElementById('email-subject').value = opt.dataset.subject || '';
            document.getElementById('email-body').value = opt.dataset.body || '';
        }
    });
}

// Track recently viewed
if (window.trackRecentlyViewed) {
    window.trackRecentlyViewed('lead', {{ $lead->id }}, @json($lead->full_name), '{{ route("leads.show", $lead) }}');
}
