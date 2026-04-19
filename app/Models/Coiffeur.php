<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coiffeur extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'name',
        'specialty',
        'photo_url',
        'is_active'
    ];

    /**
     * Un coiffeur possède plusieurs rendez-vous.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Un coiffeur reçoit plusieurs avis.
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Scope pour ne récupérer que les coiffeurs actifs.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}