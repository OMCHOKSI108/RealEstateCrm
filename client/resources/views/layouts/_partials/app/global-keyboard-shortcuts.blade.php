<script>
    // Global keyboard shortcuts
    (function() {
        var activeRow = -1;

        document.addEventListener('keydown', function(e) {
            var tag = e.target.tagName;
            var isInput = (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || e.target.isContentEditable);

            // ? for help (needs Shift)
            if (e.key === '?' && !isInput) {
                e.preventDefault();
                var modal = document.getElementById('keyboard-shortcuts-modal');
                if (modal) new bootstrap.Modal(modal).show();
                return;
            }

            // Skip if in input or modifier held
            if (isInput || e.ctrlKey || e.altKey || e.metaKey) return;

            if (e.key === '/') {
                e.preventDefault();
                var searchInput = document.getElementById('global-search-input');
                if (searchInput) searchInput.focus();
            } else if (e.key === 'c') {
                window.location.href = '{{ route("leads.create") }}';
            } else if (e.key === 'j' || e.key === 'k') {
                var rows = document.querySelectorAll('.table.card-table tbody tr');
                if (!rows.length) return;
                e.preventDefault();
                if (activeRow >= 0 && activeRow < rows.length) rows[activeRow].classList.remove('table-active');
                if (e.key === 'j') activeRow = Math.min(activeRow + 1, rows.length - 1);
                else activeRow = Math.max(activeRow - 1, 0);
                rows[activeRow].classList.add('table-active');
                rows[activeRow].scrollIntoView({ block: 'nearest' });
            } else if ((e.key === 'Enter' || e.key === 'o') && activeRow >= 0) {
                var rows = document.querySelectorAll('.table.card-table tbody tr');
                if (rows[activeRow]) {
                    var link = rows[activeRow].querySelector('a[href]');
                    if (link) window.location.href = link.href;
                }
            }
        });
    })();
    </script>