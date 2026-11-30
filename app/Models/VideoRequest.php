<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'video_id',
        'status',
        'requested_at',
        'reviewed_by',
        'reviewed_at',
        'admin_note',
    ];

    // Request diajukan oleh customer
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Request untuk video tertentu
    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    // Request diperiksa oleh admin
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Request yang disetujui memiliki data akses
    public function access()
    {
        return $this->hasOne(VideoAccess::class, 'request_id');
    }
}
