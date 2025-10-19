<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function processPayment(Request $request)
    {
        $validated = $request->validate([
            'receipt_number' => 'required|exists:appointments,receipt_number',
            'payment_method' => 'required|in:cash,mpesa',
            'amount_paid' => 'required|numeric',
            'employee_id' => 'required|exists:employees,id'
        ]);
    
        $appointment = Appointment::where('receipt_number', $validated['receipt_number'])->first();
    
        if ($validated['payment_method'] === 'mpesa') {
            // Initiate M-Pesa payment
            return $this->processMpesaPayment($appointment, $validated);
        }
    
        // Process cash payment
        $payment = Payment::create([
            'appointment_id' => $appointment->id,
            'amount' => $validated['amount_paid'],
            'payment_method' => 'cash',
            'status' => 'completed',
            'employee_id' => $validated['employee_id']
        ]);
    
        // Complete appointment and deduct products
        if ($appointment->status === 'pending') {
            $appointmentController = new AppointmentController();
            $appointmentController->completeAppointment($appointment);
        } else {
            $appointment->update(['status' => 'completed']);
        }
        
        $this->sendThankYouSMS($appointment->client->phone, $appointment);
    
        return redirect()->back()->with('success', 'Payment processed successfully!');
    }

    private function processMpesaPayment($appointment, $data)
    {
        // Integrate with M-Pesa API
        // This is a simplified version - you'll need to implement actual M-Pesa integration
        
        $payment = Payment::create([
            'appointment_id' => $appointment->id,
            'amount' => $data['amount_paid'],
            'payment_method' => 'mpesa',
            'status' => 'pending',
            'employee_id' => $data['employee_id']
        ]);

        // Simulate M-Pesa payment processing
        // In reality, you'd use the Safaricom M-Pesa API
        
        return redirect()->back()->with('info', 'M-Pesa prompt sent to client. Waiting for payment confirmation.');
    }

    private function sendThankYouSMS($phone, $appointment)
    {
        $message = "Thank you for your payment!\n";
        $message .= "We appreciate your business.\n";
        $message .= "Please share your experience: " . route('feedback.create', $appointment->id);
        
        // Implement SMS sending
    }

    public function showProcess()
    {
        $employees = \App\Models\Employee::where('is_active', true)->get();
        return view('payments.process', compact('employees'));
    }
}