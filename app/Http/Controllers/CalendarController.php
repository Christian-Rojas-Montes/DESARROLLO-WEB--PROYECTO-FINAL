<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class CalendarController extends Controller
{
    public function index()
    {
        return view('calendar.index');
    }
}