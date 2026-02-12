<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Worker extends Model
{
    protected $fillable = ['department_id', 'name', 'position', 'email'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
