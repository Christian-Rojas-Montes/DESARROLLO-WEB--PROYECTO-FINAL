<?php

namespace App\Http\Controllers;

use App\Models\Resource;

class AvailabilityController extends Controller
{
    public function index()
    {
        $resources = Resource::orderBy('name')->get()->map(function($r){
            $now = now();
            $busy = $r->bookings()
                ->where('start_at','<=',$now)
                ->where('end_at','>=',$now)
                ->exists();
            $r->availability = $busy ? 'Reservado' : 'Disponible';
            return $r;
        });
        return view('availability.index', compact('resources'));
    }
}