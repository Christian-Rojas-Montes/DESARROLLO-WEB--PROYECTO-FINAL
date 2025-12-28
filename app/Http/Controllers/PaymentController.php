<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('booking.resource')->orderByDesc('created_at')->paginate(15);
        return view('payment.index', compact('payments'));
    }

    public function markPaid(Payment $payment)
    {
        $payment->update(['status' => 'paid']);
        return back()->with('success', 'Pago marcado como realizado');
    }
}