{{-- Visual produk animasi. Param: $product, $hex (warna), $class. Foto di public/images/products/{slug}.jpg dipakai jika ada. --}}
@php
    $hex = $hex ?? '#111111';
    $logo = in_array(strtolower($hex), ['#007bff'], true) ? '#ffffff' : '#007bff';
    $photo = null;
    foreach (['jpg', 'jpeg', 'webp', 'png'] as $ext) {
        if (file_exists(public_path("images/products/{$product['slug']}.$ext"))) {
            $photo = asset("images/products/{$product['slug']}.$ext");
            break;
        }
    }
@endphp
<div class="prod-stage {{ $class ?? '' }}" data-tilt style="--p: {{ $hex }}; --logo: {{ $logo }}">
    <div class="prod-float">
    @if($photo)
        <img class="prod-photo" src="{{ $photo }}" alt="{{ $product['name'] }}" loading="lazy">
    @else
        @switch($product['type'])
            @case('tshirt')
                <svg viewBox="0 0 300 260" role="img" aria-label="{{ $product['name'] }}">
                    <path class="prod-fill" d="M95 20 L50 40 L10 90 L50 115 L70 95 L70 240 L230 240 L230 95 L250 115 L290 90 L250 40 L205 20 C195 42 105 42 95 20 Z"/>
                    <path d="M95 20 C105 42 195 42 205 20" fill="none" stroke="#000" stroke-opacity=".35" stroke-width="5"/>
                    <text class="prod-logo" x="170" y="112" font-family="Orbitron, sans-serif" font-weight="800" font-size="20" text-anchor="middle">VALOQ</text>
                    <text class="prod-logo" x="170" y="126" font-family="Questrial, sans-serif" font-size="6.5" text-anchor="middle" letter-spacing="1">Precision in Motion</text>
                </svg>
            @break
            @case('hoodie')
                <svg viewBox="0 0 300 280" role="img" aria-label="{{ $product['name'] }}">
                    <path class="prod-fill" d="M100 40 C120 72 180 72 200 40 L255 62 L295 190 L258 205 L240 150 L240 264 L60 264 L60 150 L42 205 L5 190 L45 62 Z"/>
                    <path d="M100 40 C112 4 188 4 200 40 C186 64 114 64 100 40 Z" fill="#000" fill-opacity=".28"/>
                    <path d="M130 62 L126 112 M170 62 L174 112" stroke="#000" stroke-opacity=".5" stroke-width="3" stroke-linecap="round"/>
                    <path d="M88 206 L212 206 L226 252 L74 252 Z" fill="none" stroke="#000" stroke-opacity=".35" stroke-width="3"/>
                    <text class="prod-logo" x="196" y="138" font-family="Orbitron, sans-serif" font-weight="800" font-size="13" text-anchor="middle">VALOQ</text>
                </svg>
            @break
            @case('cap')
                <svg viewBox="0 0 340 210" role="img" aria-label="{{ $product['name'] }}">
                    <path class="prod-fill" d="M40 132 C40 52 108 20 160 22 C216 24 262 62 262 132 Z"/>
                    <path d="M150 24 C120 60 112 100 116 132 M190 26 C206 62 212 100 208 132" fill="none" stroke="#000" stroke-opacity=".28" stroke-width="3"/>
                    <path d="M250 128 C306 126 338 150 296 170 C252 184 200 164 190 132 Z" fill="#000" fill-opacity=".45"/>
                    <circle cx="160" cy="22" r="8" fill="#000" fill-opacity=".5"/>
                    <circle cx="150" cy="86" r="26" fill="none" stroke="var(--logo)" stroke-width="3"/>
                    <text class="prod-logo" x="150" y="96" font-family="Orbitron, sans-serif" font-weight="800" font-size="26" text-anchor="middle">V</text>
                </svg>
            @break
            @default
                <svg viewBox="0 0 320 250" role="img" aria-label="{{ $product['name'] }}">
                    <g class="steam" fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="5" stroke-linecap="round">
                        <path d="M110 40 C98 28 122 18 110 4"/>
                        <path d="M140 40 C128 28 152 18 140 4"/>
                        <path d="M170 40 C158 28 182 18 170 4"/>
                    </g>
                    <path d="M214 84 C282 84 282 176 214 176" fill="none" stroke="var(--p)" stroke-width="20" stroke-linecap="round"/>
                    <path class="prod-fill" d="M60 56 H222 V196 C222 218 206 232 184 232 H98 C76 232 60 218 60 196 Z"/>
                    <ellipse cx="141" cy="56" rx="81" ry="12" fill="#000" fill-opacity=".45"/>
                    <circle cx="141" cy="140" r="30" fill="none" stroke="var(--logo)" stroke-width="3"/>
                    <text class="prod-logo" x="141" y="151" font-family="Orbitron, sans-serif" font-weight="800" font-size="30" text-anchor="middle">V</text>
                </svg>
        @endswitch
    @endif
    </div>
    <div class="prod-shadow" aria-hidden="true"></div>
</div>
