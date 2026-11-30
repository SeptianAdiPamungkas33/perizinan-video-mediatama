<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Cek apakah user adalah admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Video yang diupload user
    // Video yang diunggah pengguna
    public function uploadedVideos()
    {
        return $this->hasMany(Video::class, 'uploaded_by');
    }

    // Request yang dibuat user sebagai customer
    // Request yang dibuat pengguna
    public function videoRequests()
    {
        return $this->hasMany(VideoRequest::class);
    }

    // Request yang direview user sebagai admin
    // Request yang direview admin
    public function reviewedRequests()
    {
        return $this->hasMany(VideoRequest::class, 'reviewed_by');
    }

    // Akses video milik user
    // Akses video milik pengguna
    public function videoAccesses()
    {
        return $this->hasMany(VideoAccess::class);
    }

    // Akses video yang diberikan admin
    // Akses yang diberikan admin
    public function grantedAccesses()
    {
        return $this->hasMany(VideoAccess::class, 'granted_by');
    }
}
