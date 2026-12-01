<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoAccess extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'video_id',
        'request_id',
        'granted_by',
        'starts_at',
        'expires_at',
        'revoked_at',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    // Pemilik akses
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Video yang diizinkan
    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    // Request yang menjadi dasar izin
    public function request()
    {
        return $this->belongsTo(VideoRequest::class, 'request_id');
    }

    // Admin yang memberikan izin
    public function grantor()
    {
        return $this->belongsTo(User::class, 'granted_by');
    }

    // Status akses: active, revoked, expired, atau scheduled
    public function getStatusAttribute(): string
    {
        if ($this->revoked_at !== null) {
            return 'revoked';
        }

        if ($this->expires_at <= now()) {
            return 'expired';
        }

        if ($this->starts_at > now()) {
            return 'scheduled';
        }

        return 'active';
    }

    // Cek apakah akses masih berlaku
    public function isValid()
    {
        return $this->starts_at <= now()
            && $this->expires_at > now()
            && $this->revoked_at === null;
    }
}
