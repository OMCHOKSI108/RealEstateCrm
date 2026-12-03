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
        :root, [data-bs-theme] {
            --tblr-primary: {{ $themeColor }};
            --tblr-primary-rgb: {{ implode(', ', $rgb) }};
            --crm-button-text: {{ $buttonText }};
            --tblr-link-color: color-mix(in srgb, var(--tblr-primary) 60%, black);
            --tblr-link-hover-color: color-mix(in srgb, var(--tblr-primary) 40%, black);
        }
        body[data-bs-theme="dark"] {
            --tblr-link-color: color-mix(in srgb, var(--tblr-primary) 55%, white);
            --tblr-link-hover-color: color-mix(in srgb, var(--tblr-primary) 35%, white);
            @if($luminance < 0.25)
                --tblr-primary: #EAE7DF;
                --tblr-primary-rgb: 234, 231, 223;
                --crm-button-text: #141613;
            @endif
        }
    </style>
@endif
