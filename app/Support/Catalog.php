<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Data statis katalog VALOQ (mobil, produk store, opsi konfigurator).
 * Sengaja tanpa database supaya mudah di-deploy; ganti ke Eloquent kalau mau dinamis.
 */
class Catalog
{
    public static function cars(): Collection
    {
        return collect([
            [
                'slug' => 'apex', 'name' => 'VALOQ Apex', 'category' => 'hypercar', 'category_label' => 'Hypercar',
                'color' => '#c1121f', 'spoiler' => true,
                'tagline' => 'Ultimate hypercar engineered for maximum speed and precision.',
                'description' => 'The flagship hypercar of the VALOQ lineup, engineered to combine breathtaking performance, cutting-edge technology, and striking design.',
                'specs' => ['top_speed' => '412 km/h', 'accel' => '2.7 S', 'hp' => '1280 hp', 'drivetrain' => 'AWD'],
            ],
            [
                'slug' => 'gt', 'name' => 'VALOQ GT', 'category' => 'grand-tourer', 'category_label' => 'Grand Tourer',
                'color' => '#6b7280', 'spoiler' => false,
                'tagline' => 'A refined grand tourer balancing comfort, luxury, and performance.',
                'description' => 'A refined grand tourer built for long distances: a calm cabin, effortless torque and a chassis that stays composed at any pace.',
                'specs' => ['top_speed' => '320 km/h', 'accel' => '3.8 S', 'hp' => '720 hp', 'drivetrain' => 'RWD'],
            ],
            [
                'slug' => 'phantom', 'name' => 'VALOQ Phantom', 'category' => 'limited-series', 'category_label' => 'Limited Series',
                'color' => '#9ca3af', 'spoiler' => true,
                'tagline' => 'Next-generation performance machine with cutting-edge aerodynamics.',
                'description' => 'A limited-series performance machine shaped by the wind tunnel. Every surface is there to manage airflow and keep the car planted.',
                'specs' => ['top_speed' => '385 km/h', 'accel' => '2.9 S', 'hp' => '1050 hp', 'drivetrain' => 'AWD'],
            ],
            [
                'slug' => 'vantage', 'name' => 'VALOQ Vantage', 'category' => 'grand-tourer', 'category_label' => 'Grand Tourer',
                'color' => '#b8bcc4', 'spoiler' => false,
                'tagline' => 'Designed for everyday driving without compromising performance.',
                'description' => 'The most usable VALOQ: sharp enough for a track day, comfortable enough for the daily commute.',
                'specs' => ['top_speed' => '290 km/h', 'accel' => '4.1 S', 'hp' => '610 hp', 'drivetrain' => 'RWD'],
            ],
        ])->map(fn ($c) => $c + [
            'features' => ['Aerodynamic Design', 'Precision Engineering', 'Driver-Focused Interior'],
        ]);
    }

    public static function car(string $slug): ?array
    {
        return static::cars()->firstWhere('slug', $slug);
    }

    public static function products(): Collection
    {
        return collect([
            ['slug' => 'signature-t-shirt', 'type' => 'tshirt', 'name' => 'VALOQ Signature T-Shirt', 'price' => 799000,
             'blurb' => 'Minimal everyday apparel inspired by VALOQ.',
             'description' => 'The VALOQ Signature T-Shirt is crafted from premium cotton for superior comfort and durability. Featuring a minimalist embroidered VALOQ logo, this piece is designed for enthusiasts who appreciate performance-driven lifestyle products.',
             'sizes' => ['S', 'M', 'L', 'XL']],
            ['slug' => 'essential-hoodie', 'type' => 'hoodie', 'name' => 'Essential Hoodie', 'price' => 1299000,
             'blurb' => 'Heavyweight fleece with a clean embroidered mark.',
             'description' => 'A heavyweight fleece hoodie with a relaxed fit, kangaroo pocket and a small embroidered VALOQ mark on the chest.',
             'sizes' => ['S', 'M', 'L', 'XL']],
            ['slug' => 'classic-cap', 'type' => 'cap', 'name' => 'Classic Cap', 'price' => 499000,
             'blurb' => 'Six-panel cap with embroidered VALOQ emblem.',
             'description' => 'A structured six-panel cap with an adjustable strap and the VALOQ emblem embroidered on the front.',
             'sizes' => ['One Size']],
            ['slug' => 'ceramic-mug', 'type' => 'mug', 'name' => 'Ceramic Mug', 'price' => 299000,
             'blurb' => 'Matte black ceramic mug, 350 ml.',
             'description' => 'A matte black ceramic mug (350 ml) with the VALOQ emblem. Dishwasher and microwave safe.',
             'sizes' => ['350 ml']],
        ]);
    }

    public static function product(string $slug): ?array
    {
        return static::products()->firstWhere('slug', $slug);
    }

    /** Warna produk: key => [label, hex] */
    public static function productColors(): array
    {
        return [
            'black' => ['Black', '#111111'],
            'silver' => ['Silver', '#dfe3ea'],
            'white' => ['White', '#ffffff'],
            'blue' => ['Tech Blue', '#007bff'],
        ];
    }

    public static function colors(): array
    {
        return [
            'red' => ['label' => 'Red', 'hex' => '#e10b17'],
            'silver' => ['label' => 'Silver', 'hex' => '#c0c0c0'],
            'black' => ['label' => 'Black', 'hex' => '#171717'],
            'blue' => ['label' => 'Tech Blue', 'hex' => '#007bff'],
        ];
    }

    public static function engines(): array
    {
        return [
            'v8' => ['label' => 'V8 Twin-Turbo', 'hp' => '980 HP', 'speed' => '365 KM/H', 'drive' => 'AWD'],
            'hybrid' => ['label' => 'Hybrid Performance', 'hp' => '1280 HP', 'speed' => '412 KM/H', 'drive' => 'AWD HYBRID'],
        ];
    }

    public static function idr(int|float $n): string
    {
        return 'Rp '.number_format($n, 0, ',', '.');
    }

    /** Hitung isi keranjang dari session */
    public static function cartLines(array $cart): array
    {
        $lines = [];
        foreach ($cart as $key => $row) {
            $p = static::product($row['slug']);
            if (! $p) {
                continue;
            }
            $lines[] = $row + [
                'key' => $key,
                'product' => $p,
                'total' => $p['price'] * $row['qty'],
            ];
        }

        return $lines;
    }
}
