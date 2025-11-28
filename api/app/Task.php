<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['name', 'description', 'status', 'due_date', 'assignee'];

    public function workflow()
    {
        return $this->belongsTo(Workflow::class);
    }

    public function steps()
    {
        return $this->hasMany(Step::class);
    }
}
