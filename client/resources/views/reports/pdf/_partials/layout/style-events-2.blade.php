            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            color: #0054a6;
            margin-right: 12px;
            flex-shrink: 0;
        }

        .header-left {
            display: flex;
            align-items: flex-start;
        }

        /* ── Section ────────────────────────────────────── */
        .report-section {
            margin-bottom: 28px;
        }

        .report-section h2 {
            font-size: 15px;
            font-weight: 700;
            color: #0054a6;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 6px;
            margin-bottom: 12px;
        }

        /* ── Tables ─────────────────────────────────────── */
        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .report-table thead th {
            background: #f1f5f9;
            color: #475569;
            font-weight: 600;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 8px 12px;
            text-align: left;
            border-bottom: 2px solid #e2e8f0;
        }

        .report-table thead th.text-right,
        .report-table tbody td.text-right {
            text-align: right;
        }

        .report-table thead th.text-center,
        .report-table tbody td.text-center {
            text-align: center;
        }

        .report-table tbody td {
            padding: 8px 12px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .report-table tbody tr:nth-child(even) {
            background: #fafbfc;
        }

        .report-table tbody tr:last-child td {
            border-bottom: none;
        }

        .report-table tfoot td {
            padding: 10px 12px;
            font-weight: 700;
            border-top: 2px solid #e2e8f0;
            background: #f8fafc;
        }

        /* ── Summary cards ──────────────────────────────── */
        .summary-cards {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .summary-card {
            flex: 1;
            min-width: 140px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 14px 16px;
            text-align: center;
        }

        .summary-card .card-value {
            font-size: 24px;
            font-weight: 700;
            color: #0054a6;
            line-height: 1.2;
        }

        .summary-card .card-label {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 4px;
        }

        /* ── Rank badge ─────────────────────────────────── */
