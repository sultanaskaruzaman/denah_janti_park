<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Spot extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'type',
        'category',
        'pos_x',
        'pos_y',
        'polygon_points',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'pos_x' => 'integer',
            'pos_y' => 'integer',
        ];
    }

    public function photos(): HasMany
    {
        return $this->hasMany(SpotPhoto::class)->orderBy('sort_order');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }
}
