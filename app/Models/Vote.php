<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $table = 'vote';
    protected $fillable = ['poll_id', 'option_id'];

     public function option()
    {
        return $this->belongsTo(Option::class, 'option_id');
    }
}

