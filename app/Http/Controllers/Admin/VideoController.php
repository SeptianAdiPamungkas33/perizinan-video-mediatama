<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    // Menampilkan daftar video
    public function index()
    {
        $videos = Video::with('uploader')
            ->latest()
            ->paginate(10);

        return view('admin.videos.index', compact('videos'));
    }

    // Menampilkan form tambah video
    public function create()
    {
        return view('admin.videos.create');
    }

    // Menyimpan video baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video' => [
                'required',
                'file',
                'mimes:mp4,mov,avi,mkv,webm',
                'max:102400',
            ],
        ]);

        $file = $request->file('video');

        // Menyimpan file ke storage/app/videos
        $path = $file->store('videos', 'local');

        Video::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'is_active' => true,
            'uploaded_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video berhasil diunggah.');
    }

    // Menampilkan form edit video
    public function edit(Video $video)
    {
        return view('admin.videos.edit', compact('video'));
    }

    // Memperbarui data video
    public function update(Request $request, Video $video)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'video' => [
                'nullable',
                'file',
                'mimes:mp4,mov,avi,mkv,webm',
                'max:102400',
            ],
        ]);

        $video->title = $request->title;
        $video->description = $request->description;
        $video->is_active = $request->is_active;

        // Menampung path video lama jika video diganti
        $oldPath = null;

        // Jika Admin mengunggah video baru
        if ($request->hasFile('video')) {
            $file = $request->file('video');

            // Upload file baru
            $newPath = $file->store('videos', 'local');

            // Catat path video lama
            $oldPath = $video->file_path;

            // Update data file
            $video->file_path = $newPath;
            $video->original_filename = $file->getClientOriginalName();
            $video->file_size = $file->getSize();
            $video->mime_type = $file->getMimeType();
        }

        // Simpan perubahan ke database
        $video->save();

        // Hapus file lama setelah database berhasil disimpan
        if ($oldPath && Storage::disk('local')->exists($oldPath)) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video berhasil diperbarui.');
    }


    // Menghapus video
    public function destroy(Video $video)
    {
        // Hapus file fisik video
        if ($video->file_path && Storage::disk('local')->exists($video->file_path)) {
            Storage::disk('local')->delete($video->file_path);
        }

        // Hapus data video dari database
        $video->delete();

        return redirect()
            ->route('admin.videos.index')
            ->with('success', 'Video berhasil dihapus.');
    }
}
