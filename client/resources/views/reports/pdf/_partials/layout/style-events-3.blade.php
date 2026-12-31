        .rank-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            font-size: 11px;
            font-weight: 700;
            color: #fff;
        }

        .rank-1 { background: #f59e0b; }
        .rank-2 { background: #94a3b8; }
        .rank-3 { background: #b45309; }
        .rank-default { background: #cbd5e1; color: #475569; }

        /* ── Footer ─────────────────────────────────────── */
        .report-footer {
            margin-top: 32px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #94a3b8;
        }

        /* ── Print styles ───────────────────────────────── */
        @media print {
            body {
                background: #fff;
                padding: 0;
                font-size: 11px;
            }

            .print-toolbar {
                display: none !important;
            }

            .print-wrapper {
                max-width: none;
                padding: 0;
            }

            .report-page {
                border: none;
                border-radius: 0;
                padding: 0;
                box-shadow: none;
            }

            .summary-card .card-value {
                font-size: 20px;
            }

            .report-table {
                font-size: 11px;
            }

            .report-table thead th {
                background: #f1f5f9 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .report-table tbody tr:nth-child(even) {
                background: #fafbfc !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .summary-card {
                background: #f8fafc !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .rank-badge {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .report-footer {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                padding: 8px 0;
            }

            @page {
                size: A4;
                margin: 15mm 12mm;
            }
        }
    