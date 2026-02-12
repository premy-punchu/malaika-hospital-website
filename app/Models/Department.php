<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name', 'description'];

    public function workers()
    {
        return $this->hasMany(Worker::class);
    }

    public function images()
    {
        return $this->hasMany(DepartmentImage::class);
    }
}
