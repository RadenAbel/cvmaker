<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CvEducation extends Model
{
    use HasFactory;

    protected $table = 'cv_educations';

    protected $fillable = [
        'cv_id', 'institution', 'degree', 'field_of_study',
        'location', 'start_date', 'end_date', 'is_current',
        'gpa', 'description', 'order',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_current' => 'boolean',
        'gpa'        => 'decimal:2',
    ];

    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }

    public function getPeriodAttribute()
    {
        $start = $this->start_date->format('Y');
        $end   = $this->is_current ? 'Sekarang' : ($this->end_date ? $this->end_date->format('Y') : '-');
        return $start . ' - ' . $end;
    }

    public function getDegreeFullAttribute()
    {
        return collect([$this->degree, $this->field_of_study])->filter()->implode(', ');
    }
}