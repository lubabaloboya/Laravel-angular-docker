<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Step extends Model
{
    protected $fillable = ['name', 'description', 'status', 'order'];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
