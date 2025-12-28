<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Booking::select('customer_name','customer_email','customer_phone', DB::raw('COUNT(*) as bookings_count'), DB::raw('MAX(created_at) as last_booking'))
            ->groupBy('customer_name','customer_email','customer_phone')
            ->orderByDesc('last_booking')
            ->paginate(15);
        return view('client.index', compact('clients'));
    }
}