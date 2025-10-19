<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function create($appointmentId)
    {
        $appointment = Appointment::findOrFail($appointmentId);
        return view('feedback.create', compact('appointment'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'rating' => 'required|integer|min:1|max:5',
            'comments' => 'required|string',
            'service_experience' => 'required|string'
        ]);

        Feedback::create($validated);

        return redirect()->back()->with('success', 'Thank you for your feedback!');
    }
}