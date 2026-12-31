<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('select-all');
    const bulkBar = document.getElementById('bulk-actions-bar');
    const bulkForm = document.getElementById('bulk-form');
    const countSpan = document.getElementById('selected-count');

    function getCheckboxes() {
        return document.querySelectorAll('.lead-checkbox');
    }

    function updateBulkBar() {
        const checked = document.querySelectorAll('.lead-checkbox:checked');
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
        if (e.target.classList.contains('lead-checkbox')) {
            updateBulkBar();
            if (!e.target.checked && selectAll) selectAll.checked = false;
        }
    });
});

function showToast(message, type) {
    var container = document.getElementById('toast-container');
    var id = 'toast-' + Date.now();
    var bgClass = type === 'success' ? 'bg-success' : 'bg-danger';
    container.insertAdjacentHTML('beforeend',
        '<div id="' + id + '" class="toast align-items-center text-white ' + bgClass + ' border-0" role="alert">' +
        '<div class="d-flex"><div class="toast-body">' + message + '</div>' +
        '<button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>' +
        '</div></div>'
    );
    var el = document.getElementById(id);
    var toast = new bootstrap.Toast(el, { delay: 3000 });
    toast.show();
    el.addEventListener('hidden.bs.toast', function() { el.remove(); });
}

document.querySelectorAll('.status-select').forEach(function(select) {
    select.addEventListener('change', function() {
        var leadId = this.dataset.leadId;
        var status = this.value;
        var selectEl = this;
        fetch('{{ url("/leads") }}/' + leadId + '/status', {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
            body: JSON.stringify({ status: status })
        }).then(function(r) {
            if (r.ok) {
                selectEl.dataset.pipelineStatus = status;
                showToast('{{ __("Status updated successfully.") }}', 'success');
            } else {
                showToast('{{ __("Failed to update status.") }}', 'error');
            }
        }).catch(function() {
            showToast('{{ __("Network error. Please try again.") }}', 'error');
        });
    });
});

// Saved views (localStorage)
(function() {
    var STORAGE_KEY = 'rrrgroupcrm_saved_views_leads';
    var list = document.getElementById('saved-views-list');
    var saveBtn = document.getElementById('save-view-btn');
    var bar = document.getElementById('saved-views-bar');

    function getViews() {
        try { return JSON.parse(localStorage.getItem(STORAGE_KEY)) || []; } catch(e) { return []; }
    }

    function saveViews(views) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(views));
    }

    function renderViews() {
        var views = getViews();
        if (!views.length && !saveBtn) {
            bar.style.display = 'none';
            return;
        }
        bar.style.display = '';
        list.innerHTML = '';
        views.forEach(function(view, i) {
            var pill = document.createElement('a');
            pill.href = view.url;
            pill.className = 'btn btn-sm btn-pill btn-outline-secondary';
            pill.innerHTML = view.name + ' <span class="ms-1 btn-close-icon" data-view-index="' + i + '" style="cursor:pointer;opacity:0.5;font-size:10px;">&times;</span>';
            pill.querySelector('.btn-close-icon').addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var views = getViews();
                views.splice(i, 1);
                saveViews(views);
                renderViews();
            });
            list.appendChild(pill);
        });
    }

    if (saveBtn) {
        saveBtn.addEventListener('click', function() {
            var name = prompt('{{ __("Name this view:") }}');
            if (!name || !name.trim()) return;
            var views = getViews();
            views.push({ name: name.trim(), url: window.location.href });
            saveViews(views);
            renderViews();
        });
    }

    renderViews();
})();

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