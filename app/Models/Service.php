<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    // Ajout de 'image' pour permettre l'enregistrement en masse
    protected $fillable = [
        'name', 
        'description', 
        'price', 
        'duration_minutes', 
        'image'
    ];

    /**
     * Un service peut avoir plusieurs rendez-vous.
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}