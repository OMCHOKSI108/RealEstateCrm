
        /* ── Reset & base ───────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            font-size: 13px;
            line-height: 1.5;
            color: #1e293b;
            background: #f8fafc;
            padding: 0;
        }

        /* ── Screen wrapper ─────────────────────────────── */
        .print-wrapper {
            max-width: 900px;
            margin: 0 auto;
            padding: 24px;
        }

        /* ── Toolbar (hidden on print) ──────────────────── */
        .print-toolbar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            padding: 12px 16px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        .print-toolbar .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 20px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            background: #0054a6;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .print-toolbar .btn:hover {
            background: #003d7a;
        }

        .print-toolbar .btn-outline {
            color: #475569;
            background: transparent;
            border: 1px solid #cbd5e1;
        }

        .print-toolbar .btn-outline:hover {
            background: #f1f5f9;
        }

        .print-toolbar .spacer {
            flex: 1;
        }

        /* ── Report page ────────────────────────────────── */
        .report-page {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 40px;
        }

        /* ── Header ─────────────────────────────────────── */
        .report-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            border-bottom: 2px solid #0054a6;
            padding-bottom: 16px;
            margin-bottom: 28px;
        }

        .report-header .company-info h1 {
            font-size: 22px;
            font-weight: 700;
            color: #0054a6;
            margin-bottom: 2px;
        }

        .report-header .company-info .report-type {
            font-size: 16px;
            font-weight: 500;
            color: #475569;
        }

        .report-header .report-meta {
            text-align: right;
            font-size: 12px;
            color: #64748b;
        }

        .report-header .report-meta .date-range {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
        }

        /* ── Logo placeholder ───────────────────────────── */
        .company-logo {
            width: 48px;
            height: 48px;
            background: #e2e8f0;
            border-radius: 8px;
            display: flex;
