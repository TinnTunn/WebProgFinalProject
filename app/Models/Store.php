<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    // jarak lurus (km) dari titik lat/lng pengguna, rumus haversine
    public function distanceTo($lat, $lng)
    {
        $earth = 6371;
        $dLat = deg2rad($this->latitude - $lat);
        $dLng = deg2rad($this->longitude - $lng);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat)) * cos(deg2rad($this->latitude)) * sin($dLng / 2) ** 2;

        return $earth * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    public function logoUrl()
    {
        if (! $this->logo) {
            return null;
        }

        if (str_starts_with($this->logo, 'seed/')) {
            return asset('images/'.$this->logo);
        }

        return asset('uploads/store/'.$this->logo);
    }

    public function mapsUrl()
    {
        return 'https://www.google.com/maps/dir/?api=1&destination='.$this->latitude.','.$this->longitude;
    }
}
