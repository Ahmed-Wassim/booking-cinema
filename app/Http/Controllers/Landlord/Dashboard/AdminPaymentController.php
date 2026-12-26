<?php

namespace App\Http\Controllers\Landlord\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Payment;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['payable', 'subscription.plan'])->latest()->paginate(20);

        return view('landlord.payments.index', compact('payments'));
    }

    public function show($id)
    {
        $payment = Payment::with(['payable', 'subscription.plan'])->findOrFail($id);

        return view('landlord.payments.show', compact('payment'));
    }
}
