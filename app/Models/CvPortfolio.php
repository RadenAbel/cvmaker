<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CvPortfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'cv_id', 'title', 'description', 'project_url',
        'image', 'technologies', 'project_date', 'order',
    ];

    protected $casts = [
        'project_date' => 'date',
    ];

    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    public function getTechListAttribute()
    {
        return $this->technologies
            ? explode(',', $this->technologies)
            : [];
    }
}