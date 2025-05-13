<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'address',
        'price',
        'meters',
        'rooms',
        'bathrooms',
        'available',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rents()
    {
        return $this->hasMany(Rent::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function reviewCount()
    {
        return $this->reviews()->count();
    }

    public function averageRating()
    {
        return $this->reviews()->avg('rating');
    }
}
