<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PathNode extends Model
{
    protected $fillable = [
        'code',
        'label',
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

    public function outgoingEdges(): HasMany
    {
        return $this->hasMany(PathEdge::class, 'from_node_id');
    }

    public function incomingEdges(): HasMany
    {
        return $this->hasMany(PathEdge::class, 'to_node_id');
    }
}
