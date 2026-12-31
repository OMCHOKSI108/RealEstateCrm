<script>
// Dashboard widget toggle — DB is sole source of truth
(function() {
    // Apply DB-driven widget visibility (server-rendered checked state is source of truth)
    document.querySelectorAll('[data-widget]').forEach(function(checkbox) {
        var section = document.querySelector('[data-widget-section="' + checkbox.dataset.widget + '"]');
        if (section && !checkbox.checked) {
            section.style.display = 'none';
        }

        checkbox.addEventListener('change', function() {
            var section = document.querySelector('[data-widget-section="' + this.dataset.widget + '"]');
            if (section) {
                section.style.display = this.checked ? '' : 'none';
            }
            // Persist to DB
            var activeWidgets = [];
            document.querySelectorAll('[data-widget]').forEach(function(w) {
                if (w.checked) activeWidgets.push(w.dataset.widget.replace(/-/g, '_'));
            });
            fetch('{{ url("/dashboard/widgets") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({ widgets: activeWidgets })
            });
        });
    });
})();
</script>