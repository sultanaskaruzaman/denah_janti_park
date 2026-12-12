<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PathEdge extends Model
{
    protected $fillable = [
        'from_node_id',
        'to_node_id',
        'is_bidirectional',
    ];

    protected function casts(): array
    {
        return [
            'is_bidirectional' => 'boolean',
        ];
    }

    public function fromNode(): BelongsTo
    {
        return $this->belongsTo(PathNode::class, 'from_node_id');
    }

    public function toNode(): BelongsTo
    {
        return $this->belongsTo(PathNode::class, 'to_node_id');
    }
}
