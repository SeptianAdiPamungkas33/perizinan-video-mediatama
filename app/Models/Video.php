<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'file_path',
        'original_filename',
        'file_size',
        'mime_type',
        'is_active',
        'uploaded_by',
    ];

    // Video diupload oleh seorang user (admin)
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    // Video memiliki banyak permintaan izin
    public function requests()
    {
        return $this->hasMany(VideoRequest::class);
    }

    // Video dapat memiliki banyak izin akses
    public function accesses()
    {
        return $this->hasMany(VideoAccess::class);
    }
}
