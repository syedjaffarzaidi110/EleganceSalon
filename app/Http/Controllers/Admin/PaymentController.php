<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Show form to record payment for an appointment.
     */
    public function create(Request $request)
    {
        $appointment_id = $request->query('appointment_id');
        $appointment = null;
        
        if ($appointment_id) {
            $appointment = Appointment::with(['client', 'service', 'staff.user'])->findOrFail($appointment_id);
        } else {
            // Optional: List pending appointments to select from if not passed
            $appointments = Appointment::where('status', 'confirmed')->orWhere('status', 'completed')->get();
            // This part can be expanded, but for now we rely on passing appointment_id
        }

        return view('admin.payments.create', compact('appointment'));
    }

    /**
     * Store the payment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,credit_card,transfer,other',
        ]);

        $payment = Payment::create([
            'appointment_id' => $validated['appointment_id'],
            'amount' => $validated['amount'],
            'method' => $validated['payment_method'] == 'credit_card' ? 'card' : $validated['payment_method'],
        ]);

        // Auto update appointment status to completed if paid?
        $appointment = Appointment::find($validated['appointment_id']);
        if ($appointment && $appointment->status != 'completed') {
            $appointment->update(['status' => 'completed']);
        }

        return redirect()->route('admin.payments.show', $payment)
            ->with('success', 'Payment recorded successfully.');
    }

    /**
     * Show the invoice.
     */
    public function show(Payment $payment)
    {
        $payment->load(['appointment.client', 'appointment.service']);
        return view('admin.payments.show', compact('payment'));
    }
}
