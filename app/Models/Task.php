<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // Fields allowed for mass assignment
    protected $fillable = [
        'title',
        'due_date',
        'completed',
        'user_id',
    ];

    // For completed to be treated as boolean automatically
    protected $casts = [
        'completed' => 'boolean',
        'due_date' => 'datetime',
    ];
}
