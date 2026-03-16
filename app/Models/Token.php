<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Token extends Model
{
    protected $table = 'token';

    protected $fillable = [
        'token',
        'poll_id',
        'participant_id',
        'was_used',
        'date',
    ];
}
