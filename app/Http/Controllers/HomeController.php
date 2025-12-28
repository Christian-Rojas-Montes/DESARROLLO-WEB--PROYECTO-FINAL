<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\Payment;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');
        $q = $request->query('q');
        $resources = Resource::when($type, fn($q2) => $q2->where('type', $type))
            ->when($q, fn($q2) => $q2->where(function($w) use ($q){
                $w->where('name','like',"%$q%")
                  ->orWhere('description','like',"%$q%");
            }))
            ->orderBy('name')
            ->paginate(12);
        $incomes = Payment::where('status','paid')
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as mes, SUM(amount) as total')
            ->groupBy('mes')->orderBy('mes')->get();
        $labels = $incomes->pluck('mes')->toArray();
        $data = $incomes->pluck('total')->toArray();
        return view('home', [
            'resources' => $resources,
            'type' => $type,
            'incomesLabels' => $labels,
            'incomesData' => $data,
        ]);
    }
}