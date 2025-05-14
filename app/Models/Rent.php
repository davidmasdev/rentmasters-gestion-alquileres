<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rent extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'entryDate',
        'exitDate',
        'days',
        'guests',
        'total_price',
        'status',
        'user_id',
        'property_id',
    ];

    protected $date = ['entryDate', 'exitDate'];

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
