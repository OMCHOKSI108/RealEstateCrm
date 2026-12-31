
(function() {
    const baseUrl = '{{ url("/pipeline") }}';
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    let dragDealId = null;
    let dragSourceStage = null;
    let dragSourceRow = null;

    // ── Toast ────────────────────────────────────────────
    function showToast(message, type) {
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = 'pipeline-toast ' + type;
        toast.textContent = message;
        container.appendChild(toast);
        requestAnimationFrame(() => toast.classList.add('show'));
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    // ── Accordion toggle ─────────────────────────────────
    document.querySelectorAll('.stage-header').forEach(header => {
        header.addEventListener('click', e => {
            // Don't toggle if dropping
            if (e.target.closest('.deal-card-drag')) return;
            const row = header.closest('.stage-row');
            const wasExpanded = row.classList.contains('expanded');

            // Collapse all
            document.querySelectorAll('.stage-row.expanded').forEach(r => r.classList.remove('expanded'));

            // Toggle clicked
            if (!wasExpanded) {
                row.classList.add('expanded');
                // Scroll into view if needed
                row.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    });

    // Auto-expand first stage that has deals
    const firstWithDeals = document.querySelector('.stage-row .stage-cards-grid .deal-card');
    if (firstWithDeals) {
        firstWithDeals.closest('.stage-row').classList.add('expanded');
    }

    // ── Drag & Drop ──────────────────────────────────────
    document.querySelectorAll('.deal-card-drag').forEach(handle => {
        handle.addEventListener('dragstart', e => {
            const card = handle.closest('.deal-card');
            const grid = card.closest('.stage-cards-grid');
            dragDealId = card.dataset.dealId;
            dragSourceStage = grid.dataset.stage;
            dragSourceRow = card.closest('.stage-row');
            e.dataTransfer.setData('text/plain', dragDealId);
            e.dataTransfer.effectAllowed = 'move';
            requestAnimationFrame(() => card.classList.add('dragging'));
        });

        handle.addEventListener('dragend', () => {
            const card = handle.closest('.deal-card');
            card.classList.remove('dragging');
            document.querySelectorAll('.stage-row.drag-over').forEach(r => r.classList.remove('drag-over'));
            dragDealId = null;
            dragSourceStage = null;
            dragSourceRow = null;
        });
    });

    // Each stage row is a drop target
    document.querySelectorAll('.stage-row').forEach(row => {
        const stage = row.dataset.stage;

        row.addEventListener('dragover', e => {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            if (stage !== dragSourceStage && !row.classList.contains('drag-over')) {
                row.classList.add('drag-over');
            }
        });

        row.addEventListener('dragleave', e => {
            if (!row.contains(e.relatedTarget)) {
                row.classList.remove('drag-over');
            }
        });

        row.addEventListener('drop', e => {
            e.preventDefault();
            e.stopPropagation();
            row.classList.remove('drag-over');

            const dealId = e.dataTransfer.getData('text/plain');
            if (!dealId || stage === dragSourceStage) return;

            // Optimistic UI: move card
            const card = document.querySelector(`.deal-card[data-deal-id="${dealId}"]`);
            if (!card) return;

            const sourceGrid = document.querySelector(`.stage-cards-grid[data-stage="${dragSourceStage}"]`);
            const targetGrid = row.querySelector('.stage-cards-grid');

            // Remove empty message from target if present
            const emptyMsg = targetGrid.querySelector('.stage-empty');
            if (emptyMsg) emptyMsg.remove();

            targetGrid.appendChild(card);
            card.classList.remove('dragging');

            // Add empty message to source if now empty
            if (!sourceGrid.querySelector('.deal-card')) {
                sourceGrid.innerHTML = '<div class="stage-empty">{{ __('No deals in this stage') }}</div>';
            }
