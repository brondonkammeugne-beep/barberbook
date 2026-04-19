<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'user_id', 
        'service_id', 
        'coiffeur_id',
        'appointment_time', 
        'status', 
        'comment'
    ];

    /**
     * Casts pour transformer automatiquement les dates en objets Carbon.
     */
    protected $casts = [
        'appointment_time' => 'datetime',
    ];

    // --- RELATIONS ---

    /**
     * Le client qui a pris le rendez-vous.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Le service (prestation) réservé.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Le coiffeur assigné à la prestation.
     */
    public function coiffeur(): BelongsTo
    {
        return $this->belongsTo(Coiffeur::class);
    }

    /**
     * L'avis laissé après le rendez-vous.
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    // --- SCOPES ---

    /**
     * Scope pour trouver les chevauchements de rendez-vous pour un coiffeur spécifique.
     * Logique : (DébutA < FinB) ET (FinA > DébutB)
     */
    public function scopeOverlapping($query, $coiffeurId, $startTime, $durationMinutes)
    {
        $start = Carbon::parse($startTime);
        $end = (clone $start)->addMinutes($durationMinutes);

        return $query->where('coiffeur_id', $coiffeurId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($q) use ($start, $end) {
                $q->where('appointment_time', '<', $end)
                  ->whereRaw('DATE_ADD(appointment_time, INTERVAL (SELECT duration_minutes FROM services WHERE id = appointments.service_id) MINUTE) > ?', [$start]);
            });
    }
}