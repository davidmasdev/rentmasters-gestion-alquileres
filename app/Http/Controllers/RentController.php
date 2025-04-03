<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rent extends Model
{
    use HasFactory;

    protected $table = 'alquileres';
    
    protected $fillable = [
        'fechaEntrada',
        'fechaSalida',
        'numDias',
        'numPersonas',
        'precioTotal',
        'status',
        'usuario_id',
        'propiedad_id',
    ];

    protected $dates = ['fechaEntrada', 'fechaSalida'];

    /**
     * Relación con Usuario
     */
    public function usuario()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con Propiedad
     */
    public function propiedad()
    {
        return $this->belongsTo(Property::class);
    }
}
