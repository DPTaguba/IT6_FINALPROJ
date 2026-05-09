<?php

namespace App\Http\Controllers;

use App\Models\JobOrder;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('jobOrder.customer', 'jobOrder.vehicle')
            ->latest('payment_date')
            ->paginate(10);

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $jobOrders = JobOrder::with(['customer', 'vehicle', 'payment'])
            ->whereDoesntHave('payment')
            ->orderByDesc(JobOrder::dateColumn())
            ->get();

        return view('payments.create', compact('jobOrders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'job_order_id' => 'required|exists:job_orders,id|unique:payments,job_order_id',
            'payment_date' => 'required|date',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:30',
            'notes' => 'nullable|string',
        ]);

        Payment::create($validated);

        return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }

    public function show(Payment $payment)
    {
        $payment->load('jobOrder.customer', 'jobOrder.vehicle', 'jobOrder.services');

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $jobOrders = JobOrder::with(['customer', 'vehicle'])
            ->orderByDesc(JobOrder::dateColumn())
            ->get();

        return view('payments.edit', compact('payment', 'jobOrders'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'job_order_id' => 'required|exists:job_orders,id|unique:payments,job_order_id,' . $payment->id,
            'payment_date' => 'required|date',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:30',
            'notes' => 'nullable|string',
        ]);

        $payment->update($validated);

        return redirect()->route('payments.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Payment removed successfully.');
    }
}
