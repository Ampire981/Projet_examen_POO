<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chauffeur extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'contact', 'vehicule_id'];

    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class);
    }
}
