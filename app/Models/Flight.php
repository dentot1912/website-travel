<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Flight extends Model
{
    use HasFactory;

    protected $fillable = [
        'flight_number',
        'airline_id'
    ];

    public static function boot()
    {
        parent::boot();
        
        static::creating(function ($flight) {
            // Cek apakah slug sudah diisi
            if (empty($flight->slug)) {
                $slug = Str::slug($flight->flight_number . '-' . Str::random(6));

                // Cek apakah slug sudah ada di database
                while (Flight::where('slug', $slug)->exists()) {
                    $slug = Str::slug($flight->flight_number . '-' . Str::random(6));
                }

                $flight->slug = $slug;
            }
        });
    }

    public function airline(){
        return $this->belongsTo(Airline::class);
    }

    public function segments(){
        return $this->hasMany(FlightSegment::class);
    }

    public function classes(){
        return $this->hasMany(FlightClass::class);
    }

    public function seats(){
        return $this->belongsTo(FlightSeat::class);
    }

    public function transactions(){
        return $this->hasMany(Transaction::class);
    }
}
