<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CvExperience extends Model
{
    use HasFactory;

    protected $fillable = [
        'cv_id', 'company', 'position', 'location',
        'employment_type', 'start_date', 'end_date',
        'is_current', 'description', 'order',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_current' => 'boolean',
    ];

    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }

    // Helper: tampilkan periode
    public function getPeriodAttribute()
    {
        $start = $this->start_date->format('M Y');
        $end   = $this->is_current ? 'Sekarang' : ($this->end_date ? $this->end_date->format('M Y') : '-');
        return $start . ' - ' . $end;
    }

    // Helper: hitung durasi
    public function getDurationAttribute()
    {
        $end   = $this->is_current ? now() : ($this->end_date ?? now());
        $diff  = $this->start_date->diff($end);
        $years = $diff->y;
        $months = $diff->m;

        if ($years > 0 && $months > 0) return "{$years} thn {$months} bln";
        if ($years > 0) return "{$years} tahun";
        return "{$months} bulan";
    }
}