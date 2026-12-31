
    /* ── Filters ──────────────────────────────────────── */
    .pipeline-filters {
        display: flex;
        gap: 12px;
        margin-bottom: 16px;
        flex-wrap: wrap;
        align-items: center;
    }
    .pipeline-filters .form-control,
    .pipeline-filters .form-select {
        max-width: 220px;
    }

    /* ── Stage rows (accordion) ───────────────────────── */
    .stage-row {
        border: 1px solid var(--border-subtle, #e6e7e9);
        border-radius: 1rem;
        margin-bottom: 10px;
        background: var(--bg-card, #fff);
        transition: background var(--crm-transition, 0.15s), border-color var(--crm-transition, 0.15s), box-shadow 0.15s;
    }
    .stage-row.drag-over {
        background: var(--bg-elevated, #e8f0fe);
        box-shadow: inset 0 0 0 2px var(--tblr-primary, #206bc4);
    }
    .stage-header {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        cursor: pointer;
        user-select: none;
        gap: 12px;
    }
    .stage-header:hover {
        background: var(--bg-elevated, #f8f9fa);
        border-radius: 1rem;
    }
    .stage-chevron {
        transition: transform 0.2s;
        color: var(--tblr-secondary-color, #adb5bd);
        flex-shrink: 0;
    }
    .stage-row.expanded .stage-chevron {
        transform: rotate(90deg);
    }
    .stage-name {
        font-weight: 600;
        font-size: 0.925rem;
        color: var(--tblr-heading-color);
        flex-shrink: 0;
    }
    .stage-stats {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-left: auto;
        font-size: 0.8rem;
        color: var(--tblr-secondary-color, #667085);
        flex-shrink: 0;
    }
    .stage-stats .badge {
        font-size: 0.75rem;
    }

    /* ── Expanded card grid ────────────────────────────── */
    .stage-cards {
        display: none;
        padding: 4px 16px 16px;
    }
    .stage-row.expanded .stage-cards {
        display: block;
    }
    .stage-cards-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 10px;
    }
    .stage-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 20px;
        color: var(--tblr-secondary-color, #adb5bd);
        font-size: 0.85rem;
    }

    /* ── Deal cards ────────────────────────────────────── */
    .deal-card {
        background: var(--bg-elevated, #f8f9fa);
        border: 1px solid var(--border-subtle, #e6e7e9);
        border-radius: 0.75rem;
        padding: 12px;
        position: relative;
        transition: box-shadow 0.2s, border-color var(--crm-transition, 0.15s), background var(--crm-transition, 0.15s), opacity 0.2s;
    }
    .deal-card:hover {
        box-shadow: var(--crm-shadow-capsule, 0 2px 8px rgba(0,0,0,0.08));
        border-color: var(--border-hover, #c9cbbf);
        background: var(--bg-card, #fff);
    }
    .deal-card.dragging {
        opacity: 0.4;
        transform: rotate(1deg);
    }
    .deal-card-drag {
        cursor: grab;
        color: var(--tblr-secondary-color, #adb5bd);
        position: absolute;
        top: 10px;
        right: 8px;
        padding: 2px;
        line-height: 1;
    }
    .deal-card-drag:hover { color: var(--tblr-heading-color, #667085); }
    .deal-card-drag:active { cursor: grabbing; }
