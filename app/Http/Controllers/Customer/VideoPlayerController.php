<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\VideoAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoPlayerController extends Controller
{
    // Menampilkan halaman video player
    public function show(Video $video)
    {
        // Pastikan video aktif
        if (!$video->is_active) {
            abort(404, 'Video tidak tersedia.');
        }

        // Cari akses aktif milik customer untuk video ini
        $access = VideoAccess::where('user_id', auth()->id())
            ->where('video_id', $video->id)
            ->whereNull('revoked_at')
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        // Jika tidak memiliki akses aktif
        if (!$access) {
            return redirect()
                ->route('customer.requests.index')
                ->with(
                    'error',
                    'Anda tidak memiliki izin aktif untuk menonton video ini.'
                );
        }

        // Pastikan file video tersedia
        if (!Storage::disk('local')->exists($video->file_path)) {
            abort(404, 'File video tidak ditemukan.');
        }

        return view('customer.videos.watch', compact('video', 'access'));
    }

    // Mengirim file video ke browser secara aman
    public function stream(Video $video)
    {
        if (!$video->is_active) {
            abort(404, 'Video tidak tersedia.');
        }

        $access = VideoAccess::where('user_id', auth()->id())
            ->where('video_id', $video->id)
            ->whereNull('revoked_at')
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$access) {
            abort(403, 'Anda tidak memiliki izin untuk menonton video ini.');
        }

        if (!Storage::disk('local')->exists($video->file_path)) {
            abort(404, 'File video tidak ditemukan.');
        }

        return response()->file(
            storage_path('app/' . $video->file_path),
            [
                'Content-Type' => $video->mime_type ?? 'video/mp4',
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }
}
