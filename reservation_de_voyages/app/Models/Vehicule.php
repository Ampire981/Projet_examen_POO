<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicule extends Model
{
    use HasFactory;

    protected $fillable = ['marque', 'modele', 'capacite', 'disponibilite'];

    public function chauffeur()
    {
        return $this->hasOne(Chauffeur::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
