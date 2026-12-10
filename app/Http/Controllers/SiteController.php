<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Booking;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\Hall;
use App\Models\Photographer;
use App\Models\User;
use App\UserRoles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'halls' => Hall::query()->where('is_active', true)->orderBy('id')->take(3)->get(),
            'photographers' => User::query()->where('role', UserRoles::Photographer)->orderBy('id')->take(5)->get(),
            'albums' => Album::query()->take(4)->get(),
            'faqs' => Faq::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function contact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'phone' => [
                'required',
                'regex:/^\+7 \([0-9]{3}\) [0-9]{3}-[0-9]{2}-[0-9]{2}$/',
            ],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        Contact::create($validated);

        return back()->with('success', 'Ваше сообщение успешно отправлено!')->withFragment('contact');
    }


    public function album(Album $album): View
    {
        return view('pages.album', ['album' => $album->load('photographer')]);
    }

    public function booking(): View
    {
        return view('pages.booking', [
            'halls' => Hall::query()->where('is_active', true)->orderBy('id')->get(),
            'photographers' => User::query()->where('role', UserRoles::Photographer)->orderBy('id')->get(),
        ]);
    }

    public function storeBooking(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hall_id' => ['required', 'exists:halls,id'],
            'photographer_id' => ['nullable', 'exists:photographers,id'],
            'customer_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:190'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        $hall = Hall::query()->findOrFail($data['hall_id']);

        if (\Illuminate\Support\Carbon::parse($data['booking_date'])->isWeekend() && (int) $data['duration'] < 2) {
            throw ValidationException::withMessages(['duration' => 'В выходные минимальное время аренды — 2 часа.']);
        }

        $start = strtotime($data['booking_date'].' '.$data['start_time']);
        $end = $start + ((int) $data['duration'] * 3600);
        $open = strtotime($data['booking_date'].' 09:00');
        $close = strtotime($data['booking_date'].' 22:00');

        if ($start < $open || $end > $close) {
            throw ValidationException::withMessages(['start_time' => 'Бронирование доступно с 09:00 до 22:00.']);
        }

        $hasConflict = Booking::query()
            ->where('hall_id', $hall->id)
            ->whereDate('booking_date', $data['booking_date'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->get()
            ->contains(function (Booking $booking) use ($start, $end): bool {
                $bookingStart = strtotime($booking->booking_date->format('Y-m-d').' '.$booking->start_time);
                $bookingEnd = $bookingStart + ($booking->duration * 3600);

                return $start < $bookingEnd && $end > $bookingStart;
            });

        if ($hasConflict) {
            throw ValidationException::withMessages(['start_time' => 'Это время уже занято. Выберите другой интервал.']);
        }

        Booking::query()->create([
            ...$data,
            'total_price' => $hall->price_per_hour * (int) $data['duration'],
            'status' => 'pending',
        ]);

        return redirect()->route('booking')->with('booking_success', 'Заявка отправлена! Мы свяжемся с вами для подтверждения.');
    }

    public function rules(): View
    {
        return view('pages.rules');
    }
}
