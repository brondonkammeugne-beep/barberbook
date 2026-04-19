<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use App\Notifications\AppointmentStatusUpdated;
use App\Notifications\NewAppointmentNotification;
use App\Notifications\AdminNewAppointmentNotification;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;

class AppointmentController extends Controller
{
    // Afficher le formulaire de réservation
    public function create(Request $request)
    {
        $services = Service::all();
        $coiffeurs = \App\Models\Coiffeur::all();
        $selectedService = null;

        if ($request->has('service')) {
            $selectedService = Service::find($request->service);
        }

        return view('appointments.create', compact('services', 'coiffeurs', 'selectedService'));
    }

    // Enregistrer le rendez-vous
    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'coiffeur_id' => 'required|exists:coiffeurs,id',
            'appointment_time' => 'required|date|after:now',
            'comment' => 'nullable|string|max:500',
        ]);

        $requestedTime = Carbon::parse($request->appointment_time);
        
        // Vérification : Est-ce que le créneau est déjà pris pour CE coiffeur ?
        $isBooked = Appointment::where('coiffeur_id', $request->coiffeur_id)
            ->where('appointment_time', $requestedTime)
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($isBooked) {
            return back()->withErrors(['appointment_time' => 'Ce créneau est déjà réservé par un autre client.'])
                         ->withInput();
        }

        $appointment = Appointment::create([
            'user_id' => auth()->id(),
            'service_id' => $request->service_id,
            'coiffeur_id' => $request->coiffeur_id,
            'appointment_time' => $requestedTime,
            'comment' => $request->comment,
            'status' => 'pending',
        ]);

        // [Notification] Au client (votre demande est enregistrée)
        auth()->user()->notify(new NewAppointmentNotification($appointment));

        // [Notification] Aux Admins (nouvelle demande entrante)
        $admins = User::where('is_admin', true)->get();
        Notification::send($admins, new AdminNewAppointmentNotification($appointment));

        return redirect()->route('dashboard')
            ->with('success', 'Votre demande de rendez-vous a été transmise avec succès.');
    }

    // Obtenir les créneaux disponibles
    public function getAvailableSlots(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'coiffeur_id' => 'required|exists:coiffeurs,id',
            'service_id' => 'required|exists:services,id',
        ]);

        $date = Carbon::parse($request->date);
        $service = Service::find($request->service_id);
        $duration = $service->duration_minutes;

        // Horaires d'ouverture : 09:00 à 18:00
        $startTime = $date->copy()->setTime(9, 0);
        $endTime = $date->copy()->setTime(18, 0);

        // Rendez-vous existants de CE coiffeur pour CELLE date
        $existingAppointments = Appointment::with('service')
            ->where('coiffeur_id', $request->coiffeur_id)
            ->whereDate('appointment_time', $date->format('Y-m-d'))
            ->whereIn('status', ['pending', 'confirmed'])
            ->get();

        $availableSlots = [];
        $currentTime = clone $startTime;

        // Si la date est aujourd'hui, exclure les créneaux déjà passés (+ 30 mins)
        $now = Carbon::now();
        if ($date->isToday()) {
            if ($currentTime < $now->copy()->addMinutes(30)) {
                // On avance au prochain intervalle de 30 mins
                $minutes = $now->minute;
                $add = 30 - ($minutes % 30);
                $currentTime = $now->copy()->addMinutes($add)->second(0);
                if ($currentTime < $startTime) {
                    $currentTime = clone $startTime;
                }
            }
        } elseif ($date->isPast() && !$date->isToday()) {
            return response()->json([]); // Pas de créneaux pour les jours passés
        }

        while ($currentTime->copy()->addMinutes($duration) <= $endTime) {
            $slotStart = clone $currentTime;
            $slotEnd = $slotStart->copy()->addMinutes($duration);

            $isAvailable = true;

            foreach ($existingAppointments as $appointment) {
                $appStart = Carbon::parse($appointment->appointment_time);
                $appDuration = $appointment->service->duration_minutes ?? 30; // Sécurité
                $appEnd = $appStart->copy()->addMinutes($appDuration);

                // Vérifier s'il y a chevauchement
                if ($slotStart < $appEnd && $slotEnd > $appStart) {
                    $isAvailable = false;
                    break;
                }
            }

            if ($isAvailable) {
                $availableSlots[] = [
                    'time' => $slotStart->format('H:i'),
                    'full_time' => $slotStart->format('Y-m-d H:i:s'),
                ];
            }

            // Incrémentation basique : on scanne toutes les 30 minutes
            $currentTime->addMinutes(30);
        }

        return response()->json($availableSlots);
    }

    // Liste des rendez-vous (Client ou Admin)
    public function index()
    {
        $appointments = auth()->user()->is_admin 
            ? Appointment::with(['user', 'service', 'coiffeur'])->latest()->get() 
            : Appointment::where('user_id', auth()->id())->with(['service', 'coiffeur'])->latest()->get();

        return view('appointments.index', compact('appointments'));
    }

    // Supprimer un rendez-vous (client annule le sien)
    public function destroy(Appointment $appointment)
    {
        // Sécurité : seul le propriétaire peut annuler
        if ($appointment->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        $appointment->update(['status' => 'cancelled']);

        // [Notification] Informer l'autre partie
        if (auth()->user()->is_admin) {
            // Si admin annule -> informer le client
            $appointment->user->notify(new AppointmentStatusUpdated($appointment));
        } else {
            // Si client annule -> informer l'admin
            $admins = User::where('is_admin', true)->get();
            Notification::send($admins, new AppointmentStatusUpdated($appointment));
        }

        return redirect()->route('dashboard')
            ->with('success', 'Votre rendez-vous a été annulé.');
    }

    // Changer le statut d'un rendez-vous (Admin)
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $appointment->update(['status' => $request->status]);

        // [Notification] Informer le client du nouveau statut
        $appointment->user->notify(new AppointmentStatusUpdated($appointment));

        // Si requête AJAX, répondre en JSON
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $appointment->status]);
        }

        return back()->with('success', 'Statut mis à jour avec succès.');
    }

    // Récupérer les événements pour FullCalendar (Admin)
    public function getCalendarEvents()
    {
        $appointments = Appointment::with(['user', 'service', 'coiffeur'])
            ->whereIn('status', ['pending', 'confirmed', 'completed'])
            ->get();

        $events = $appointments->map(function ($appointment) {
            $statusColors = [
                'pending'   => ['bg' => '#D4AF37', 'text' => '#000000'],
                'confirmed' => ['bg' => '#10B981', 'text' => '#ffffff'],
                'completed' => ['bg' => '#6366F1', 'text' => '#ffffff'],
                'cancelled' => ['bg' => '#EF4444', 'text' => '#ffffff'],
            ];

            $colors = $statusColors[$appointment->status] ?? ['bg' => '#6B7280', 'text' => '#ffffff'];
            $duration = $appointment->service->duration_minutes ?? 30;
            $endTime = Carbon::parse($appointment->appointment_time)->addMinutes($duration);

            return [
                'id'              => $appointment->id,
                'title'           => ($appointment->user->name ?? 'Client') . ' — ' . ($appointment->service->name ?? 'Service'),
                'start'           => $appointment->appointment_time->toIso8601String(),
                'end'             => $endTime->toIso8601String(),
                'backgroundColor' => $colors['bg'],
                'textColor'       => $colors['text'],
                'borderColor'     => $colors['bg'],
                'extendedProps'   => [
                    'client'    => $appointment->user->name ?? '—',
                    'service'   => $appointment->service->name ?? '—',
                    'coiffeur'  => $appointment->coiffeur->name ?? 'Non assigné',
                    'status'    => $appointment->status,
                    'price'     => $appointment->service->price ?? 0,
                    'duration'  => $duration,
                    'comment'   => $appointment->comment ?? '',
                ],
            ];
        });

        return response()->json($events);
    }
}