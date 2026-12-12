<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'pickup_start' => 'datetime',
            'pickup_end' => 'datetime',
        ];
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function photoUrl()
    {
        if (! $this->photo) {
            return null;
        }

        if (str_starts_with($this->photo, 'seed/')) {
            return asset('images/'.$this->photo);
        }

        return asset('uploads/menu/'.$this->photo);
    }

    public function isAvailable()
    {
        return $this->stock > 0 && $this->pickup_end->isFuture();
    }

    public function discountPercent()
    {
        if ($this->normal_price == 0) {
            return 0;
        }

        return round((1 - $this->price / $this->normal_price) * 100);
    }

    // contoh: "20:00–21:00"
    public function pickupWindow()
    {
        return $this->pickup_start->format('H:i').'–'.$this->pickup_end->format('H:i');
    }
}
