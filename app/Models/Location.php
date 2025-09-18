<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    /**
     * Ganti 'latitude' dan 'longitude' dengan 'coordinates'
     */
    protected $fillable = [
        'name',
        'address',
        'coordinates', // <-- UBAH DI SINI
        'radius',
        'is_active',
    ];

    /**
     * Atribut tambahan agar lebih mudah diakses di tempat lain.
     * Anda tetap bisa memanggil $location->latitude atau $location->longitude
     */

    /**
     * Accessor untuk mendapatkan Latitude dari kolom 'coordinates'
     *
     * @return float|null
     */
    public function getLatitudeAttribute(): ?float
    {
        if ($this->coordinates) {
            // Memecah string "lat,lng" berdasarkan koma
            list($lat, $lng) = explode(',', $this->coordinates);
            return (float) $lat;
        }
        return null;
    }

    /**
     * Accessor untuk mendapatkan Longitude dari kolom 'coordinates'
     *
     * @return float|null
     */
    public function getLongitudeAttribute(): ?float
    {
        if ($this->coordinates) {
            // Memecah string "lat,lng" berdasarkan koma
            list($lat, $lng) = explode(',', $this->coordinates);
            return (float) $lng;
        }
        return null;
    }


    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }
}
