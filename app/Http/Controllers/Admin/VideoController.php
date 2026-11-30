
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class VideoController extends Controller
{
    /**
     * Menampilkan daftar video.
     */
    public function index()
    {
        $videos = Video::with('uploader')
            ->latest()
            ->paginate(10);

        return view('admin.videos.index', compact('videos'));
    }

    /**
     * Menampilkan form tambah video.
     */
    public function create()
    {
        return view('admin.videos.create');
    }

    /**
     * Menyimpan video baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video' => [
                'required',
                'file',
                'mimes:mp4,mov,avi,mkv,webm',
                'max:204800',
            ],
        ], [
            'title.required' => 'Judul video wajib diisi.',
            'title.max' => 'Judul video maksimal 255 karakter.',
            'video.required' => 'File video wajib diunggah.',
            'video.mimes' => 'Format video harus MP4, MOV, AVI, MKV, atau WEBM.',
            'video.max' => 'Ukuran video maksimal 200 MB.',
        ]);

        $file = $request->file('video');

        // Upload file terlebih dahulu.
        $path = $file->store('videos', 'local');

        try {
            Video::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'file_path' => $path,
                'original_filename' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'is_active' => true,
                'uploaded_by' => auth()->id(),
            ]);
        } catch (Throwable $e) {
            // Jika database gagal menyimpan,
            // hapus file yang baru saja diupload.
            Storage::disk('local')->delete($path);

            throw $e;
        }

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video berhasil diunggah.');
    }

    /**
     * Menampilkan form edit video.
     */
    public function edit(Video $video)
    {
        return view('admin.videos.edit', compact('video'));
    }

    /**
     * Memperbarui data video.
     */
    public function update(Request $request, Video $video)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'video' => [
                'nullable',
                'file',
                'mimes:mp4,mov,avi,mkv,webm',
                'max:204800',
            ],
        ], [
            'title.required' => 'Judul video wajib diisi.',
            'title.max' => 'Judul video maksimal 255 karakter.',
            'is_active.required' => 'Status video wajib dipilih.',
            'is_active.boolean' => 'Status video tidak valid.',
            'video.mimes' => 'Format video harus MP4, MOV, AVI, MKV, atau WEBM.',
            'video.max' => 'Ukuran video maksimal 200 MB.',
        ]);

        $oldPath = $video->file_path;
        $newPath = null;

        // Upload video baru jika admin memilih file.
        if ($request->hasFile('video')) {
            $newPath = $request->file('video')->store('videos', 'local');
        }

        try {
            DB::transaction(function () use ($video, $validated, $request, $newPath) {
                $video->title = $validated['title'];
                $video->description = $validated['description'] ?? null;
                $video->is_active = $validated['is_active'];

                if ($newPath) {
                    $file = $request->file('video');

                    $video->file_path = $newPath;
                    $video->original_filename = $file->getClientOriginalName();
                    $video->file_size = $file->getSize();
                    $video->mime_type = $file->getMimeType();
                }

                $video->save();
            });
        } catch (Throwable $e) {
            // Jika update database gagal,
            // file baru tidak boleh tertinggal.
            if ($newPath) {
                Storage::disk('local')->delete($newPath);
            }

            throw $e;
        }

        // Hapus video lama setelah database berhasil diperbarui.
        if ($newPath && $oldPath && $oldPath !== $newPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video berhasil diperbarui.');
    }

    /**
     * Menghapus video.
     */
    public function destroy(Video $video)
    {
        $path = $video->file_path;

        // Hapus data database terlebih dahulu.
        DB::transaction(function () use ($video) {
            $video->delete();
        });

        // Hapus file fisik setelah database berhasil dihapus.
        if ($path) {
            Storage::disk('local')->delete($path);
        }

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video berhasil dihapus.');
    }
}
