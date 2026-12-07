<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CvCertificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'cv_id', 'name', 'issuer', 'issue_date',
        'expiry_date', 'no_expiry', 'credential_id',
        'credential_url', 'order',
    ];

    protected $casts = [
        'issue_date'  => 'date',
        'expiry_date' => 'date',
        'no_expiry'   => 'boolean',
    ];

    public function cv()
    {
        return $this->belongsTo(Cv::class);
    }

    public function getIsExpiredAttribute()
    {
        if ($this->no_expiry || !$this->expiry_date) return false;
        return $this->expiry_date->isPast();
    }
}