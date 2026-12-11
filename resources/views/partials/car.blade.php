{{--
  Mobil animasi. Param: $car (array), $color (opsional hex), $svg (paksa SVG), $class, $eager
  Kalau ada foto di public/images/cars/{slug}.jpg|webp|png dan $svg tidak dipaksa, foto dipakai
  (tetap dianimasikan: float, tilt 3D, shine sweep, speed lines, parallax).
--}}
@php
    $uid = 'c'.substr(md5(($car['slug'] ?? 'x').microtime(true).mt_rand()), 0, 6);
    $color = $color ?? $car['color'];
    $photo = null;
    if (empty($svg)) {
        foreach (['jpg', 'jpeg', 'webp', 'png'] as $ext) {
            if (file_exists(public_path("images/cars/{$car['slug']}.$ext"))) {
                $photo = asset("images/cars/{$car['slug']}.$ext");
                break;
            }
        }
    }
    $body = 'M30 176 C30 158 44 146 72 142 L170 134 C206 106 244 86 300 82 C352 79 404 92 448 118 L548 138 C590 144 612 158 614 176 L612 194 L40 194 C32 192 30 184 30 176 Z';
@endphp
<div class="car-stage {{ $class ?? '' }}" data-tilt data-reveal style="--car: {{ $color }}">
    <div class="speed-lines" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></div>
    <div class="car-float">
        @if($photo)
            <img class="car-photo" src="{{ $photo }}" alt="{{ $car['name'] }}" @if(empty($eager)) loading="lazy" @endif>
            <span class="car-shine" aria-hidden="true"></span>
        @else
            <svg class="car-svg" viewBox="0 0 640 250" role="img" aria-label="{{ $car['name'] }}">
                <defs>
                    <linearGradient id="g{{ $uid }}" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#fff" stop-opacity=".55"/>
                        <stop offset=".45" stop-color="#fff" stop-opacity=".04"/>
                        <stop offset="1" stop-color="#000" stop-opacity=".5"/>
                    </linearGradient>
                    <linearGradient id="w{{ $uid }}" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#a9d3ff" stop-opacity=".95"/>
                        <stop offset="1" stop-color="#0a1626"/>
                    </linearGradient>
                    <linearGradient id="b{{ $uid }}" x1="0" y1="0" x2="1" y2="0">
                        <stop offset="0" stop-color="#cfe6ff" stop-opacity=".75"/>
                        <stop offset="1" stop-color="#cfe6ff" stop-opacity="0"/>
                    </linearGradient>
                    <clipPath id="p{{ $uid }}"><path d="{{ $body }}"/></clipPath>
                </defs>

                {{-- beam lampu depan --}}
                <path class="beam" d="M606 156 L780 112 L780 196 Z" fill="url(#b{{ $uid }})"/>

                @if(!empty($car['spoiler']))
                    <path d="M62 142 L58 128" stroke="#0c0e12" stroke-width="6"/>
                    <path d="M30 128 L22 108 L104 102 L110 114 L66 120 Z" fill="#0c0e12"/>
                    <path d="M22 108 L104 102" stroke="var(--car)" stroke-width="3" stroke-linecap="round"/>
                @endif

                <path class="car-body" d="{{ $body }}"/>
                <path d="{{ $body }}" fill="url(#g{{ $uid }})"/>

                {{-- kaca --}}
                <path d="M212 132 C238 108 268 96 304 95 C346 94 388 104 424 126 Z" fill="url(#w{{ $uid }})"/>
                <path d="M318 96 L324 128" stroke="#0a0c10" stroke-width="3"/>
                <path d="M232 112 C250 102 272 98 292 97" stroke="#fff" stroke-opacity=".5" stroke-width="2" fill="none" stroke-linecap="round"/>

                {{-- detail body --}}
                <path d="M338 152 C388 150 428 158 456 178" stroke="#000" stroke-opacity=".35" stroke-width="3" fill="none"/>
                <path d="M252 134 L254 182" stroke="#000" stroke-opacity=".28" stroke-width="2"/>
                <path d="M90 186 L560 186" stroke="#fff" stroke-opacity=".28" stroke-width="2"/>
                <path d="M478 128 L520 134" stroke="#000" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
                <path d="M120 144 L150 140" stroke="#000" stroke-opacity=".3" stroke-width="3" stroke-linecap="round"/>

                {{-- lampu --}}
                <path class="headlight" d="M556 142 L602 154 L596 163 L552 152 Z" fill="#eaf6ff"/>
                <rect class="taillight" x="32" y="152" width="38" height="6" rx="3" fill="#ff2a3d"/>

                {{-- kilau --}}
                <g clip-path="url(#p{{ $uid }})"><rect class="shine" x="-120" y="60" width="70" height="170" fill="#fff" opacity=".4"/></g>

                {{-- roda --}}
                @foreach([165, 480] as $cx)
                    <g transform="translate({{ $cx }} 185)">
                        <circle r="47" fill="#06080b"/>
                        <g class="wheel">
                            <circle r="38" fill="#14171c" stroke="#2b3038" stroke-width="3"/>
                            <circle r="30" fill="none" stroke="#9aa3b0" stroke-width="2.5"/>
                            @for($i = 0; $i < 5; $i++)
                                <path d="M0 0 L0 -28" stroke="#c9d1dc" stroke-width="5.5" stroke-linecap="round" transform="rotate({{ $i * 72 }})"/>
                            @endfor
                            <circle r="7.5" fill="#007bff"/>
                        </g>
                    </g>
                @endforeach
            </svg>
        @endif
    </div>
    <div class="car-shadow" aria-hidden="true"></div>
</div>
