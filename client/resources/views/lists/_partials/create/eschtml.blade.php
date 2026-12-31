<script>
function escHtml(str) {
    var d = document.createElement('div');
    d.appendChild(document.createTextNode(str));
    return d.innerHTML;
}

// CSV Preview
document.querySelector('input[name="file"]')?.addEventListener('change', function() {
    var file = this.files[0];
    if (!file) return;
    var reader = new FileReader();
    reader.onload = function(e) {
        var lines = e.target.result.split('\n').filter(function(l) { return l.trim(); });
        if (lines.length < 1) return;
        var headers = lines[0].split(',').map(function(h) { return h.trim().replace(/^"/, '').replace(/"$/, ''); });
        var thead = '<tr>' + headers.map(function(h) { return '<th>' + escHtml(h) + '</th>'; }).join('') + '</tr>';
        document.getElementById('preview-thead').innerHTML = thead;
        var tbody = '';
        for (var i = 1; i < Math.min(6, lines.length); i++) {
            var cols = lines[i].split(',').map(function(c) { return c.trim().replace(/^"/, '').replace(/"$/, ''); });
            tbody += '<tr>' + cols.map(function(c) { return '<td>' + escHtml(c) + '</td>'; }).join('') + '</tr>';
        }
        document.getElementById('preview-tbody').innerHTML = tbody;
        document.getElementById('csv-preview').style.display = '';
        document.getElementById('saved-mapping-controls').style.display = '';
    };
    reader.readAsText(file);
});

// Saved Mappings
function loadSavedMappings() {
    fetch('{{ url("/lists/saved-mappings") }}', { headers: { 'Accept': 'application/json' } })
    .then(function(r) { return r.json(); })
    .then(function(mappings) {
        var sel = document.getElementById('load-mapping-select');
        sel.innerHTML = '<option value="">{{ __("Load Saved Mapping...") }}</option>';
        mappings.forEach(function(m) {
            sel.innerHTML += '<option value=\'' + JSON.stringify(m.column_mapping).replace(/'/g, '&#39;') + '\'>' + escHtml(m.name) + '</option>';
        });
    });
}
loadSavedMappings();

document.getElementById('save-mapping-btn')?.addEventListener('click', function() {
    var name = prompt('{{ __("Mapping name:") }}');
    if (!name) return;
    var selects = document.querySelectorAll('select[name^="mapping"]');
    var mapping = {};
    selects.forEach(function(s) { if (s.value) mapping[s.name] = s.value; });
    fetch('{{ url("/lists/save-mapping") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
        body: JSON.stringify({ name: name, column_mapping: mapping })
    }).then(function() { loadSavedMappings(); });
});
</script>