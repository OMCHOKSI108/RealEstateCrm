<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $documentName ?? __('Document') }}</title>
    @include('documents._partials.print.style')
</head>
<body>
    {{-- Screen-only toolbar --}}
    <div class="print-controls">
        <span class="doc-title">{{ $documentName ?? __('Document') }}</span>
        <div>
            <button class="btn btn-secondary" onclick="window.close()">{{ __('Close') }}</button>
            <button class="btn btn-primary" onclick="window.print()">{{ __('Print / Save PDF') }}</button>
        </div>
    </div>

    <div class="document-container">
        <div class="document-content">
            {!! $content !!}
        </div>
    </div>

    <script>
        // Auto-trigger print dialog after a brief delay for rendering
        window.addEventListener('load', function() {
            setTimeout(function() {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>
