<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'embedding',
        'ai_summary',
    ];

    protected function casts(): array
    {
        return [
            'embedding' => 'array',
        ];
    }
}
