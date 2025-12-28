<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Booking;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/calendar/events', function(Request $request){
    $start = $request->query('start');
    $end = $request->query('end');
    $q = Booking::with('resource');
    if($start && $end){
        $q->whereBetween('start_at', [$start, $end])
          ->orWhereBetween('end_at', [$start, $end]);
    }
    return $q->get()->map(function($b){
        return [
            'id' => $b->id,
            'title' => ($b->resource?->name ?? 'Recurso').' - '.$b->customer_name,
            'start' => $b->start_at->toIso8601String(),
            'end' => $b->end_at->toIso8601String(),
        ];
    });
});
