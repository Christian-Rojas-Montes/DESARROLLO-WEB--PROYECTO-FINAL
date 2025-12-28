<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ResourceController extends Controller
{
    public function show(Resource $resource)
    {
        $upcomingBookings = $resource->bookings()
            ->where('start_at', '>=', now())
            ->orderBy('start_at')
            ->limit(20)
            ->get();
        return view('resource.show', compact('resource', 'upcomingBookings'));
    }
}