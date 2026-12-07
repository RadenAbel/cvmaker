<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Cv extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'full_name', 'job_title', 'email', 'phone',
        'address', 'city', 'country', 'birth_date', 'gender',
        'website', 'linkedin', 'github', 'summary', 'photo',
        'template', 'color_accent', 'is_public', 'slug',
    ];

    protected $casts = [
        'is_public'  => 'boolean',
        'birth_date' => 'date',
    ];

    // Auto generate slug saat dibuat
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($cv) {
            if (empty($cv->slug)) {
                $cv->slug = Str::slug($cv->full_name) . '-' . Str::random(6);
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function experiences()
    {
        return $this->hasMany(CvExperience::class)->orderBy('order')->orderBy('start_date', 'desc');
    }

    public function educations()
    {
        return $this->hasMany(CvEducation::class)->orderBy('order')->orderBy('start_date', 'desc');
    }

    public function skills()
    {
        return $this->hasMany(CvSkill::class)->orderBy('order');
    }

    public function languages()
    {
        return $this->hasMany(CvLanguage::class)->orderBy('order');
    }

    public function certificates()
    {
        return $this->hasMany(CvCertificate::class)->orderBy('order');
    }

    public function portfolios()
    {
        return $this->hasMany(CvPortfolio::class)->orderBy('order');
    }

    // Helper: URL foto profil
    public function getPhotoUrlAttribute()
    {
        if ($this->photo && Storage::disk('public')->exists($this->photo)) {
            return Storage::disk('public')->url($this->photo);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->full_name) . '&background=2563EB&color=fff&size=100';
    }
}