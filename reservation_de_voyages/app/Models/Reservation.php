<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'itineraire_id', 'vehicule_id', 'date', 'nb_places'];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function itineraire()
    {
        return $this->belongsTo(Itineraire::class);
    }

    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class);
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class);
    }
}
