<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CvLanguage extends Model
{
    use HasFactory;

    protected $fillable = [
        'cv_id', 'name', 'proficiency', 'order',
    ];

    public function getProficiencyLabelAttribute()
    {
        return match ($this->proficiency) {
            'native'       => 'Bahasa Ibu',
            'fluent'       => 'Fasih',
            'advanced'     => 'Mahir',
            'intermediate' => 'Menengah',
            'basic'        => 'Dasar',
            default        => $this->proficiency,
        };
    }

    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }
}