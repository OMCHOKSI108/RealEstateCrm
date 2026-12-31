<script>
document.getElementById('marketing-kit-btn')?.addEventListener('click', function() {
    var modal = new bootstrap.Modal(document.getElementById('marketing-kit-modal'));
    modal.show();
    document.getElementById('marketing-kit-loading').style.display = 'block';
    document.getElementById('marketing-kit-content').style.display = 'none';
    document.getElementById('marketing-kit-footer').style.display = 'none';
    document.getElementById('marketing-kit-error').style.display = 'none';

    fetch('{{ url("/ai/marketing-kit") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' },
        body: JSON.stringify({ deal_id: {{ $deal->id }} })
    }).then(function(r) { return r.json(); }).then(function(res) {
        document.getElementById('marketing-kit-loading').style.display = 'none';
        if (res.error) {
            document.getElementById('marketing-kit-error').textContent = res.error;
            document.getElementById('marketing-kit-error').style.display = 'block';
        } else {
            ['property_description', 'social_caption', 'flyer_copy', 'open_house_blurb', 'email_blast'].forEach(function(key) {
                document.getElementById('mk-' + key).textContent = res[key] || '';
            });
            document.getElementById('marketing-kit-content').style.display = 'block';
            document.getElementById('marketing-kit-footer').style.display = '';
        }
    }).catch(function() {
        document.getElementById('marketing-kit-loading').style.display = 'none';
        document.getElementById('marketing-kit-error').textContent = '{{ __("Request failed.") }}';
        document.getElementById('marketing-kit-error').style.display = 'block';
    });
});

document.querySelectorAll('.copy-section-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var text = document.getElementById('mk-' + this.dataset.section).textContent;
        navigator.clipboard.writeText(text);
    });
});
document.getElementById('mk-copy-all')?.addEventListener('click', function() {
    var text = '';
    ['property_description', 'social_caption', 'flyer_copy', 'open_house_blurb', 'email_blast'].forEach(function(key) {
        text += key.replace(/_/g, ' ').replace(/\b\w/g, function(l) { return l.toUpperCase(); }) + ':\n' + document.getElementById('mk-' + key).textContent + '\n\n';
    });
    navigator.clipboard.writeText(text);
});
document.getElementById('mk-export-text')?.addEventListener('click', function() {
    var text = '';
    ['property_description', 'social_caption', 'flyer_copy', 'open_house_blurb', 'email_blast'].forEach(function(key) {
        text += key.replace(/_/g, ' ').replace(/\b\w/g, function(l) { return l.toUpperCase(); }) + ':\n' + document.getElementById('mk-' + key).textContent + '\n\n';
    });
    var blob = new Blob([text], { type: 'text/plain' });
    var a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'marketing-kit.txt';
    a.click();
});
</script>