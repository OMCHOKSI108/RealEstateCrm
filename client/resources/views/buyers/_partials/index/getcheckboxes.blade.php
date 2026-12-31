<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('select-all');
    const bulkBar = document.getElementById('bulk-actions-bar');
    const bulkForm = document.getElementById('bulk-form');
    const countSpan = document.getElementById('selected-count');

    function getCheckboxes() {
        return document.querySelectorAll('.buyer-checkbox');
    }

    function updateBulkBar() {
        const checked = document.querySelectorAll('.buyer-checkbox:checked');
        countSpan.textContent = checked.length;
        bulkBar.style.display = checked.length > 0 ? '' : 'none';

        // Update hidden inputs
        bulkForm.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
        checked.forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = cb.value;
            bulkForm.appendChild(input);
        });
    }

    if (selectAll) {
        selectAll.addEventListener('change', function() {
            getCheckboxes().forEach(cb => cb.checked = this.checked);
            updateBulkBar();
        });
    }

    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('buyer-checkbox')) {
            updateBulkBar();
            if (!e.target.checked && selectAll) selectAll.checked = false;
        }
    });
});

// Table density toggle
(function() {
    var STORAGE_KEY = 'rrrgroupcrm_table_density';
    var table = document.querySelector('.table.card-table');
    if (!table) return;

    var savedDensity = localStorage.getItem(STORAGE_KEY) || 'comfortable';

    function applyDensity(density) {
        if (density === 'compact') {
            table.classList.add('table-sm');
        } else {
            table.classList.remove('table-sm');
        }
        // Update button active states
        document.querySelectorAll('.density-toggle').forEach(function(btn) {
            btn.classList.toggle('active', btn.dataset.density === density);
        });
        localStorage.setItem(STORAGE_KEY, density);
    }

    // Apply saved preference
    applyDensity(savedDensity);

    // Handle clicks
    document.querySelectorAll('.density-toggle').forEach(function(btn) {
        btn.addEventListener('click', function() {
            applyDensity(this.dataset.density);
        });
    });
})();
</script>