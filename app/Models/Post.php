<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
        protected $fillable = [
        'title',
        'slug',
        'featured_image',
        'video',
        'content',
        'status',
        'meta_title',
        'meta_description'
    ];

    public function images()
    {
        return $this->hasMany(PostImage::class);
    }
}
