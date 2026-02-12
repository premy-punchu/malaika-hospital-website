<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseStudyImage extends Model
{
    protected $fillable = ['case_study_id', 'image'];

    public function caseStudy()
    {
        return $this->belongsTo(CaseStudy::class);
    }
}

