<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\VideoRequest;
use App\Models\VideoAccess;
use Illuminate\Http\Request;

class VideoRequestController extends Controller
{
    // Menampilkan daftar video yang tersedia
    public function index()
    {
        $videos = Video::where('is_active', true)
            ->latest()
            ->paginate(10);

        $userId = auth()->id();

        // Akses aktif milik customer, dengan video_id sebagai kunci
        $activeAccesses = VideoAccess::where('user_id', $userId)
            ->whereNull('revoked_at')
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>', now())
            ->get()
            ->keyBy('video_id');

        // ID video yang permintaannya masih menunggu persetujuan
        $pendingVideoIds = VideoRequest::where('user_id', $userId)
            ->where('status', 'pending')
            ->pluck('video_id')
            ->all();

        return view('customer.videos.index', compact(
            'videos',
            'activeAccesses',
            'pendingVideoIds'
        ));
    }

    // Mengajukan permintaan akses video
    public function store(Request $request, Video $video)
    {
        // Pastikan video masih aktif
        if (!$video->is_active) {
            abort(404, 'Video tidak tersedia.');
        }

        $user = auth()->user();

        // Cek apakah customer masih memiliki akses aktif
        $activeAccess = VideoAccess::where('user_id', $user->id)
            ->where('video_id', $video->id)
            ->whereNull('revoked_at')
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>', now())
            ->exists();

        if ($activeAccess) {
            return back()->with(
                'error',
                'Anda masih memiliki izin aktif untuk video ini.'
            );
        }

        // Cek apakah masih ada permintaan yang menunggu
        $pendingRequest = VideoRequest::where('user_id', $user->id)
            ->where('video_id', $video->id)
            ->where('status', 'pending')
            ->exists();

        if ($pendingRequest) {
            return back()->with(
                'error',
                'Anda sudah mengajukan permintaan. Silakan menunggu persetujuan Admin.'
            );
        }

        // Buat permintaan baru
        VideoRequest::create([
            'user_id' => $user->id,
            'video_id' => $video->id,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        return back()->with(
            'success',
            'Permintaan izin video berhasil diajukan.'
        );
    }

    // Menampilkan riwayat permintaan izin customer
    public function myRequests()
    {
        $requests = VideoRequest::with(['video', 'access'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('customer.requests.index', compact('requests'));
    }
}
