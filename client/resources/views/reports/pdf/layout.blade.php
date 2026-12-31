<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - {{ $tenant->name }}</title>
    @include('reports.pdf._partials.layout.style')
</head>
<body>
    <div class="print-wrapper">
        {{-- Toolbar --}}
        <div class="print-toolbar">
            <button class="btn" onclick="window.print()">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                Print / Save as PDF
            </button>
            <a href="{{ route('reports.index') }}" class="btn btn-outline">Back to Reports</a>
            <span class="spacer"></span>
            <span style="color:#64748b; font-size:12px;">Use "Save as PDF" in the print dialog to export.</span>
        </div>

        {{-- Report content --}}
        <div class="report-page">
            {{-- Header --}}
            <div class="report-header">
                <div class="header-left">
                    <div class="company-logo">
                        {{ strtoupper(substr($tenant->name, 0, 1)) }}
                    </div>
                    <div class="company-info">
                        <h1>{{ $tenant->name }}</h1>
                        <div class="report-type">@yield('report-title')</div>
                    </div>
                </div>
                <div class="report-meta">
                    <div class="date-range">{{ \Carbon\Carbon::parse($from)->format('M d, Y') }} &mdash; {{ \Carbon\Carbon::parse($to)->format('M d, Y') }}</div>
                    <div>Generated on {{ now()->format('M d, Y \a\t g:i A') }}</div>
                </div>
            </div>

            {{-- Body --}}
            @yield('content')

            {{-- Footer --}}
            <div class="report-footer">
                <span>{{ $tenant->name }} &mdash; @yield('report-title')</span>
                <span>Generated on {{ now()->format('M d, Y \a\t g:i A') }}</span>
            </div>
        </div>
    </div>
</body>
</html>
