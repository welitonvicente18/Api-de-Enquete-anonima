<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Poll extends Model
{
    use SoftDeletes;

    protected $table = 'poll';

    protected $fillable = [
        'title',
        'description',
        'date_start',
        'date_end',
        'status'
    ];

    protected $cast = [
        'date_start' => 'datetime',
        'date_end' => 'datetime'
    ];
}
