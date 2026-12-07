<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CvSkill extends Model
{
    use HasFactory;

    protected $fillable = [
        'cv_id', 'name', 'category',
        'level', 'level_percentage', 'order',
    ];

    // Label level dalam bahasa Indonesia
    public function getLevelLabelAttribute()
    {
        return match ($this->level) {
            'beginner'     => 'Pemula',
            'elementary'   => 'Dasar',
            'intermediate' => 'Menengah',
            'advanced'     => 'Mahir',
            'expert'       => 'Ahli',
            default        => $this->level,
        };
    }

    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }
}