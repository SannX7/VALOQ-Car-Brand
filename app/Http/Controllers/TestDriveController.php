<?php

namespace App\Http\Controllers;

use App\Models\TestDriveBooking;
use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TestDriveController extends Controller
{
    public const TIMES = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00'];

    private function selection(): array
    {
        $saved = session('config', []);
        $car = Catalog::car($saved['model'] ?? 'apex') ?? Catalog::car('apex');
        $color = Catalog::colors()[$saved['color'] ?? 'red'] ?? Catalog::colors()['red'];
        $engine = Catalog::engines()[$saved['engine'] ?? 'v8'] ?? Catalog::engines()['v8'];

        return ['car' => $car, 'color' => $color, 'engine' => $engine];
    }

    public function create(Request $request)
    {
        $cfg = $this->selection();

        // ?model=slug dari halaman detail mobil
        if ($request->filled('model') && ($c = Catalog::car($request->query('model')))) {
            $cfg['car'] = $c;
        }

        return view('pages.test-drive', $cfg + ['times' => self::TIMES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'regex:/^\+?[0-9\s\-]{8,16}$/'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', Rule::in(self::TIMES)],
            'model' => ['required', Rule::in(Catalog::cars()->pluck('slug')->all())],
        ], [
            'full_name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'That email address does not look valid.',
            'phone.required' => 'Please enter your phone number.',
            'phone.regex' => 'Use digits only, 8–16 characters (e.g. 81234567890).',
            'preferred_date.required' => 'Please select a preferred date.',
            'preferred_date.after_or_equal' => 'Preferred date cannot be in the past.',
            'preferred_time.required' => 'Please select a preferred time.',
        ]);

        $phone = trim($data['phone']);
        if (! str_starts_with($phone, '+')) {
            $phone = '+62 '.ltrim($phone, '0');
        }

        $cfg = session('config', []);
        $booking = TestDriveBooking::create([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'phone' => $phone,
            'preferred_date' => $data['preferred_date'],
            'preferred_time' => $data['preferred_time'],
            'model' => $data['model'],
            'config_color' => $cfg['color'] ?? null,
            'config_engine' => $cfg['engine'] ?? null,
        ]);

        session(['last_booking' => $booking->id]);

        return redirect()->route('test-drive.success', $booking);
    }

    public function success(TestDriveBooking $booking)
    {
        abort_unless(session('last_booking') === $booking->id, 404);

        return view('pages.test-drive-success', [
            'booking' => $booking,
            'car' => Catalog::car($booking->model),
        ]);
    }
}
