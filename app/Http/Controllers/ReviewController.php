<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        $appointment = Appointment::findOrFail($request->appointment_id);

        // Security: Only the owner can review their own completed appointment
        if ($appointment->user_id !== Auth::id()) {
            abort(403, 'Action non autorisée.');
        }

        if ($appointment->status !== 'completed') {
            return redirect()->back()->withErrors(['review' => 'Vous ne pouvez laisser un avis que pour un soin terminé.']);
        }

        // Prevent duplicates
        if ($appointment->review()->exists()) {
            return redirect()->back()->withErrors(['review' => 'Vous avez déjà laissé un avis pour ce rendez-vous.']);
        }

        Review::create([
            'user_id' => Auth::id(),
            'appointment_id' => $appointment->id,
            'coiffeur_id' => $appointment->coiffeur_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Merci pour votre avis ! Votre retour est précieux.');
    }
}
