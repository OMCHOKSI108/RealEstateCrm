<script>
(function() {
    let dragLeadId = null;
    let dragSourceCol = null;

    document.querySelectorAll('.kanban-card').forEach(function(card) {
        card.addEventListener('dragstart', function(e) {
            dragLeadId = this.dataset.leadId;
            dragSourceCol = this.closest('.kanban-column');
            this.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
        });
        card.addEventListener('dragend', function() {
            this.classList.remove('dragging');
            document.querySelectorAll('.kanban-column').forEach(c => c.classList.remove('drag-over'));
        });
    });

    document.querySelectorAll('.kanban-column').forEach(function(col) {
        col.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('drag-over');
        });
        col.addEventListener('dragleave', function(e) {
            if (!this.contains(e.relatedTarget)) this.classList.remove('drag-over');
        });
        col.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('drag-over');
            if (!dragLeadId) return;

            const newStatus = this.dataset.status;
            const card = document.querySelector('.kanban-card[data-lead-id="' + dragLeadId + '"]');
            const body = this.querySelector('.kanban-column-body');
            const empty = body.querySelector('.empty-msg');
            if (empty) empty.remove();

            body.appendChild(card);

            // Update counts
            updateCounts();

            // Check if source column now empty
            const srcBody = dragSourceCol.querySelector('.kanban-column-body');
            if (!srcBody.querySelector('.kanban-card')) {
                srcBody.innerHTML = '<div class="text-center text-muted small py-3 empty-msg">{{ __("No leads") }}</div>';
            }

            // AJAX update
            fetch('{{ url("/leads") }}/' + dragLeadId + '/status', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ status: newStatus })
            }).then(r => {
                if (!r.ok) {
                    // Rollback
                    dragSourceCol.querySelector('.kanban-column-body').appendChild(card);
                    const em = body.querySelector('.empty-msg');
                    if (!body.querySelector('.kanban-card') && !em) {
                        body.innerHTML = '<div class="text-center text-muted small py-3 empty-msg">{{ __("No leads") }}</div>';
                    }
                    updateCounts();
                    showToast('{{ __("Failed to update lead status") }}', 'danger');
                }
            });

            dragLeadId = null;
            dragSourceCol = null;
        });
    });

    function updateCounts() {
        document.querySelectorAll('.kanban-column').forEach(function(col) {
            const count = col.querySelectorAll('.kanban-card').length;
            col.querySelector('.kanban-count').textContent = count;
        });
    }

    function showToast(msg, type) {
        const toast = document.createElement('div');
        toast.className = 'alert alert-' + (type || 'info') + ' position-fixed bottom-0 end-0 m-3';
        toast.style.zIndex = 9999;
        toast.textContent = msg;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    // Move-to dropdown buttons
    document.querySelectorAll('.move-lead-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var leadId = this.dataset.leadId;
            var status = this.dataset.status;
            fetch('{{ url("/leads") }}/' + leadId + '/status', {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ status: status })
            }).then(function(r) {
                if (r.ok) location.reload();
                else showToast('{{ __("Failed to update lead status") }}', 'danger');
            });
        });
    });

    // Agent filter
    const agentFilter = document.getElementById('agent-filter');
    if (agentFilter) {
        agentFilter.addEventListener('change', function() {
            const url = new URL(window.location);
            if (this.value) url.searchParams.set('agent_id', this.value);
            else url.searchParams.delete('agent_id');
            window.location = url;
        });
    }
})();
</script>