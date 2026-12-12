<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrCheckpoint extends Model
{
    protected $fillable = [
        'code',
        'location_name',
        'pos_x',
        'pos_y',
    ];

    protected function casts(): array
    {
        return [
            'pos_x' => 'integer',
            'pos_y' => 'integer',
        ];
    }
}
