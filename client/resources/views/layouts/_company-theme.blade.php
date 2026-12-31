@if(is_string($themeColor) && preg_match('/^#[0-9a-fA-F]{6}$/D', $themeColor))
    @php
        $rgb = array_map('hexdec', str_split(substr($themeColor, 1), 2));
        [$red, $green, $blue] = array_map(function ($channel) {
            $channel /= 255;

            return $channel <= 0.04045 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4;
        }, $rgb);
        $luminance = 0.2126 * $red + 0.7152 * $green + 0.0722 * $blue;
        $buttonText = $luminance > 0.179 ? '#0f172a' : '#fff';
    @endphp
    <style>
        :root, body[data-bs-theme] {
            --tblr-primary: {{ $themeColor }};
            --tblr-primary-rgb: {{ implode(', ', $rgb) }};
            --crm-button-text: {{ $buttonText }};
            --tblr-link-color: var(--link);
            --tblr-link-hover-color: var(--link-hover);
        }
        body[data-bs-theme="dark"] {
            --tblr-link-color: var(--link);
            --tblr-link-hover-color: var(--link-hover);
            @if($luminance < 0.25)
                --tblr-primary: var(--button-bg);
                --tblr-primary-rgb: var(--button-rgb);
                --crm-button-text: var(--button-text);
            @endif
        }
    </style>
@endif
