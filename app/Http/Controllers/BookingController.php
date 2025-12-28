<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Resource;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    public function history(Request $request)
    {
        $date = $request->query('date') ? Carbon::parse($request->query('date'))->toDateString() : null;
        $q = Booking::with('resource')->orderByDesc('created_at');
        if ($date) {
            $q->whereDate('created_at', $date);
        }
        $bookings = $q->paginate(12);
        return view('booking.history', compact('bookings', 'date'));
    }
    public function store(Request $request, Resource $resource)
    {
        $data = $request->all();
        $rules = [
            'start_at' => 'required|date|after_or_equal:now',
            'end_at' => 'required|date|after:start_at',
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email',
            'customer_phone' => 'nullable|string|max:30',
        ];
        $validator = Validator::make($data, $rules);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $start = Carbon::parse($data['start_at']);
        $end = Carbon::parse($data['end_at']);

        $overlap = Booking::where('resource_id', $resource->id)
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_at', [$start, $end])
                  ->orWhereBetween('end_at', [$start, $end])
                  ->orWhere(function ($q2) use ($start, $end) {
                      $q2->where('start_at', '<=', $start)
                         ->where('end_at', '>=', $end);
                  });
            })
            ->exists();

        if ($overlap) {
            return back()->with('error', 'El horario seleccionado no está disponible.')->withInput();
        }

        $hours = max(1, $start->floatDiffInHours($end));
        $total = $hours * $resource->price_per_hour;

        $booking = Booking::create([
            'resource_id' => $resource->id,
            'start_at' => $start,
            'end_at' => $end,
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'customer_phone' => $data['customer_phone'] ?? null,
            'status' => 'confirmed',
            'total_price' => $total,
        ]);

        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $total,
            'status' => 'pending',
            'method' => null,
        ]);

        return redirect()->route('booking.confirmation', $booking);
    }

    public function confirmation(Booking $booking)
    {
        $resource = $booking->resource;
        return view('booking.confirmation', compact('booking', 'resource'));
    }
}