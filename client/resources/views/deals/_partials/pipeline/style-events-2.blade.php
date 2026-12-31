    .deal-card .move-dropdown { position: absolute; bottom: 4px; right: 4px; }
    .deal-card .move-dropdown .btn { padding: 2px 4px; line-height: 1; }
    .deal-card-body {
        cursor: pointer;
    }
    .deal-card-title {
        font-weight: 600;
        font-size: 0.875rem;
        color: var(--tblr-heading-color);
        margin-bottom: 4px;
        padding-right: 20px;
    }
    .deal-card-meta {
        font-size: 0.75rem;
        color: var(--tblr-secondary-color, #667085);
        line-height: 1.5;
    }

    /* ── Slide-over ────────────────────────────────────── */
    .slide-over {
        position: fixed;
        top: 0;
        right: -450px;
        width: 450px;
        height: 100%;
        background: var(--bg-card, #fff);
        color: var(--tblr-body-color);
        border-left: 1px solid var(--border-subtle);
        box-shadow: var(--crm-shadow-dropdown, -4px 0 20px rgba(0,0,0,0.15));
        z-index: 1050;
        transition: right 0.3s;
        overflow-y: auto;
        padding: 24px;
    }
    .slide-over.open { right: 0; }
    .slide-over-backdrop {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.3);
        z-index: 1040;
        display: none;
    }
    .slide-over-backdrop.open { display: block; }
    .slide-over .badge { color: #fff; }

    /* ── Toast ─────────────────────────────────────────── */
    .toast-container {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1060;
    }
    .pipeline-toast {
        padding: 12px 20px;
        border-radius: 6px;
        color: #fff;
        font-size: 0.875rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        opacity: 0;
        transition: opacity 0.3s;
        margin-top: 8px;
    }
    .pipeline-toast.show { opacity: 1; }
    .pipeline-toast.success { background: #2fb344; }
    .pipeline-toast.error { background: #d63939; }

    /* ── Quick Edit ────────────────────────────────────── */
    .deal-card .quick-edit-btn {
        position: absolute;
        top: 4px;
        right: 28px;
        opacity: 0;
        transition: opacity 0.15s;
        z-index: 2;
    }
    .deal-card:hover .quick-edit-btn {
        opacity: 1;
    }
    .quick-edit-form .form-control-sm {
        font-size: 0.8rem;
        padding: 0.2rem 0.4rem;
    }
    .quick-edit-form .form-label-sm {
        font-size: 0.75rem;
        color: #667085;
    }

    /* ── Stage SLA warnings ──────────────────────────── */
    .deal-card.deal-age-warning {
        border-left: 4px solid #f59f00;
        background: #fffdf5;
    }
    .deal-card.deal-age-critical {
        border-left: 4px solid #d63939;
        background: #fff0f0;
    }
    [data-bs-theme="dark"] .deal-card.deal-age-warning {
        background: #2a2410;
    }
    [data-bs-theme="dark"] .deal-card.deal-age-critical {
        background: #2c1a1a;
    }
    .deal-age-badge {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        font-size: 0.7rem;
        font-weight: 600;
        padding: 2px 7px;
        border-radius: 4px;
    }
    .deal-age-badge.warning {
        background: #fff3cd;
        color: #856404;
