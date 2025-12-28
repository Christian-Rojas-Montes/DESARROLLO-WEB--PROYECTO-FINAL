<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Resource;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function reservations(Request $request)
    {
        $start = $request->input('start', Carbon::now()->startOfMonth()->toDateString());
        $end = $request->input('end', Carbon::now()->endOfMonth()->toDateString());
        $items = Booking::whereBetween('start_at', [$start, $end])->with('resource')->orderBy('start_at')->get();
        if ($request->boolean('pdf')) {
            $pdf = Pdf::loadView('reports.reservations_pdf', compact('items','start','end'));
            return $pdf->download('reservas.pdf');
        }
        return view('reports.reservations', compact('items','start','end'));
    }

    public function incomes(Request $request)
    {
        $rows = Payment::where('status','paid')
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as mes, SUM(amount) as total')
            ->groupBy('mes')->orderBy('mes')->get();
        if ($request->boolean('pdf')) {
            $pdf = Pdf::loadView('reports.incomes_pdf', compact('rows'));
            return $pdf->download('ingresos.pdf');
        }
        return view('reports.incomes', compact('rows'));
    }

    public function popularFields(Request $request)
    {
        $rows = Resource::where('type','field')
            ->selectRaw('resources.id, resources.name, (
                select count(*) from bookings b where b.resource_id = resources.id
            ) as reservas')
            ->orderByDesc('reservas')->limit(10)->get();
        if ($request->boolean('pdf')) {
            $pdf = Pdf::loadView('reports.popular_pdf', compact('rows'));
            return $pdf->download('canchas_populares.pdf');
        }
        return view('reports.popular', compact('rows'));
    }
}