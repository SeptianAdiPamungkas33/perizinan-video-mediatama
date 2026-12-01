<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoRequest;
use App\Models\VideoAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VideoRequestController extends Controller
{
    // Menampilkan seluruh permintaan customer
    public function index()
    {
        $requests = VideoRequest::with(['user', 'video'])
            ->latest()
            ->paginate(10);

        return view('admin.requests.index', compact('requests'));
    }

    // Menampilkan detail permintaan
    public function show(VideoRequest $videoRequest)
    {
        $videoRequest->load(['user', 'video', 'reviewer', 'access']);

        return view('admin.requests.show', compact('videoRequest'));
    }

    // Menyetujui permintaan
    public function approve(Request $request, VideoRequest $videoRequest)
    {
        $validated = $request->validate([
            'duration_hours' => [
                'required',
                'integer',
                'min:1',
                'max:720',
            ],
            'admin_note' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        // Pastikan request masih pending
        if ($videoRequest->status !== 'pending') {
            return back()->with(
                'error',
                'Permintaan ini sudah diproses sebelumnya.'
            );
        }

        DB::transaction(function () use ($videoRequest, $validated) {

            $startTime = now();

            $expireTime = $startTime->copy()
                ->addHours((int) $validated['duration_hours']);

            // Update status permintaan
            $videoRequest->update([
                'status' => 'approved',
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'admin_note' => $validated['admin_note'] ?? null,
            ]);

            // Membuat data akses video
            VideoAccess::create([
                'user_id' => $videoRequest->user_id,
                'video_id' => $videoRequest->video_id,
                'request_id' => $videoRequest->id,
                'granted_by' => auth()->id(),
                'starts_at' => $startTime,
                'expires_at' => $expireTime,
                'revoked_at' => null,
            ]);
        });

        return redirect()
            ->route('admin.requests.show', $videoRequest->id)
            ->with('success', 'Permintaan berhasil disetujui.');
    }

    // Mencabut akses video yang masih berlaku
    public function revoke(VideoAccess $access)
    {
        // Hanya akses yang masih aktif yang bisa dicabut
        if ($access->status !== 'active') {
            return back()->with(
                'error',
                'Akses ini sudah tidak aktif sehingga tidak bisa dicabut.'
            );
        }

        $access->update([
            'revoked_at' => now(),
        ]);

        return back()->with(
            'success',
            'Akses customer berhasil dicabut.'
        );
    }

    // Menolak permintaan
    public function reject(Request $request, VideoRequest $videoRequest)
    {
        $validated = $request->validate([
            'admin_note' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        // Pastikan request masih pending
        if ($videoRequest->status !== 'pending') {
            return back()->with(
                'error',
                'Permintaan ini sudah diproses sebelumnya.'
            );
        }

        $videoRequest->update([
            'status' => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'admin_note' => $validated['admin_note'],
        ]);

        return redirect()
            ->route('admin.requests.show', $videoRequest->id)
            ->with('success', 'Permintaan berhasil ditolak.');
    }
}
