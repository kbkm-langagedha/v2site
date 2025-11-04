<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ModulPembelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ModulPembelajaranController extends Controller
{
    public function index()
    {
        $moduls = ModulPembelajaran::latest()->get();
        return view('admin.modul-pembelajaran.index', compact('moduls'));
    }

    public function create()
    {
        return view('admin.modul-pembelajaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_path' => 'nullable|file|mimes:mp4,avi,mov|max:10240',
            'url_video' => 'nullable|url',
            'is_active' => 'required|in:aktif,tidak_aktif,draft',
            'published_at' => 'nullable|date',
            'duration' => 'nullable|string|max:50',
            'meta_keyword' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['user_create'] = Auth::id();
        $data['slug'] = Str::slug($request->title);

        // Process meta keywords into JSON
        if ($request->filled('meta_keyword')) {
            $keywords = array_map('trim', explode(',', $request->meta_keyword));
            $data['meta_keyword'] = json_encode(array_filter($keywords));
        } else {
            $data['meta_keyword'] = json_encode([]);
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        if ($request->hasFile('video_path')) {
            $data['video_path'] = $request->file('video_path')->store('videos', 'public');
        }

        // Create modul dulu, baru log
        $modul = ModulPembelajaran::create($data);

        // Log aktivitas setelah modul berhasil dibuat
        ActivityLog::logActivity(
            'create',
            'Membuat modul pembelajaran baru: ' . $modul->title,
            $modul,
            [
                'title' => $modul->title,
                'status' => $modul->is_active,
                'duration' => $modul->duration,
                'has_thumbnail' => $modul->thumbnail ? true : false,
                'has_video' => $modul->video_path ? true : false,
                'has_url_video' => $modul->url_video ? true : false,
                'published_at' => $modul->published_at
            ]
        );

        return redirect()->route('modul-pembelajaran.index')
            ->with('success', 'Modul berhasil ditambahkan.');
    }

    public function show(ModulPembelajaran $modulPembelajaran)
    {
        // Log aktivitas view modul
        ActivityLog::logActivity(
            'view',
            'Melihat detail modul pembelajaran: ' . $modulPembelajaran->title,
            $modulPembelajaran,
            [
                'title' => $modulPembelajaran->title,
                'status' => $modulPembelajaran->is_active
            ]
        );

        return view('admin.modul-pembelajaran.show', compact('modulPembelajaran'));
    }

    public function edit(ModulPembelajaran $modulPembelajaran)
    {
        return view('admin.modul-pembelajaran.edit', compact('modulPembelajaran'));
    }

    public function update(Request $request, ModulPembelajaran $modulPembelajaran)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_path' => 'nullable|file|mimes:mp4,avi,mov|max:10240',
            'url_video' => 'nullable|url',
            'is_active' => 'required|in:aktif,tidak_aktif,draft',
            'published_at' => 'nullable|date',
            'duration' => 'nullable|string|max:50',
            'meta_keyword' => 'nullable|string',
        ]);

        // Simpan data sebelum update untuk log
        $oldData = [
            'title' => $modulPembelajaran->title,
            'status' => $modulPembelajaran->is_active,
            'duration' => $modulPembelajaran->duration,
            'published_at' => $modulPembelajaran->published_at,
            'has_thumbnail' => $modulPembelajaran->thumbnail ? true : false,
            'has_video' => $modulPembelajaran->video_path ? true : false,
            'has_url_video' => $modulPembelajaran->url_video ? true : false
        ];

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        // Process meta keywords into JSON
        if ($request->filled('meta_keyword')) {
            $keywords = array_map('trim', explode(',', $request->meta_keyword));
            $data['meta_keyword'] = json_encode(array_filter($keywords));
        } else {
            $data['meta_keyword'] = json_encode([]);
        }

        if ($request->hasFile('thumbnail')) {
            if ($modulPembelajaran->thumbnail) {
                Storage::disk('public')->delete($modulPembelajaran->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        } elseif ($request->has('remove_thumbnail') && $modulPembelajaran->thumbnail) {
            Storage::disk('public')->delete($modulPembelajaran->thumbnail);
            $data['thumbnail'] = null;
        }

        if ($request->hasFile('video_path')) {
            if ($modulPembelajaran->video_path) {
                Storage::disk('public')->delete($modulPembelajaran->video_path);
            }
            $data['video_path'] = $request->file('video_path')->store('videos', 'public');
        } elseif ($request->has('remove_video') && $modulPembelajaran->video_path) {
            Storage::disk('public')->delete($modulPembelajaran->video_path);
            $data['video_path'] = null;
        }

        $modulPembelajaran->update($data);

        // Refresh model untuk mendapatkan data terbaru
        $modulPembelajaran->refresh();

        // Log aktivitas setelah modul berhasil diupdate
        ActivityLog::logActivity(
            'update',
            'Mengupdate modul pembelajaran: ' . $modulPembelajaran->title,
            $modulPembelajaran,
            [
                'title_lama' => $oldData['title'],
                'title_baru' => $modulPembelajaran->title,
                'status_lama' => $oldData['status'],
                'status_baru' => $modulPembelajaran->is_active,
                'duration_lama' => $oldData['duration'],
                'duration_baru' => $modulPembelajaran->duration,
                'published_at_lama' => $oldData['published_at'],
                'published_at_baru' => $modulPembelajaran->published_at,
                'thumbnail_changed' => $oldData['has_thumbnail'] !== ($modulPembelajaran->thumbnail ? true : false),
                'video_changed' => $oldData['has_video'] !== ($modulPembelajaran->video_path ? true : false),
                'url_video_changed' => $oldData['has_url_video'] !== ($modulPembelajaran->url_video ? true : false)
            ]
        );

        return redirect()->route('modul-pembelajaran.index')
            ->with('success', 'Modul berhasil diperbarui.');
    }

    public function destroy(ModulPembelajaran $modulPembelajaran)
    {
        // Simpan data untuk log sebelum dihapus
        $logData = [
            'title' => $modulPembelajaran->title,
            'status' => $modulPembelajaran->is_active,
            'duration' => $modulPembelajaran->duration,
            'published_at' => $modulPembelajaran->published_at ? $modulPembelajaran->published_at->format('Y-m-d H:i:s') : null,
            'has_thumbnail' => $modulPembelajaran->thumbnail ? true : false,
            'has_video' => $modulPembelajaran->video_path ? true : false,
            'has_url_video' => $modulPembelajaran->url_video ? true : false,
            'created_at' => $modulPembelajaran->created_at->format('Y-m-d H:i:s')
        ];

        // Log aktivitas sebelum modul dihapus
        ActivityLog::logActivity(
            'delete',
            'Menghapus modul pembelajaran: ' . $modulPembelajaran->title,
            $modulPembelajaran,
            $logData
        );

        if ($modulPembelajaran->thumbnail) {
            Storage::disk('public')->delete($modulPembelajaran->thumbnail);
        }
        if ($modulPembelajaran->video_path) {
            Storage::disk('public')->delete($modulPembelajaran->video_path);
        }

        $modulPembelajaran->delete();

        return redirect()->route('modul-pembelajaran.index')
            ->with('success', 'Modul berhasil dihapus.');
    }

    public function activate(ModulPembelajaran $modulPembelajaran)
    {
        // Simpan status lama untuk log
        $oldStatus = $modulPembelajaran->is_active;

        // Set the module to active status
        $modulPembelajaran->update([
            'is_active' => 'aktif',
            // If no published date is set, set it to now
            'published_at' => $modulPembelajaran->published_at ?? now()
        ]);

        // Log aktivitas aktivasi modul
        ActivityLog::logActivity(
            'activate',
            'Mengaktifkan modul pembelajaran: ' . $modulPembelajaran->title,
            $modulPembelajaran,
            [
                'title' => $modulPembelajaran->title,
                'status_lama' => $oldStatus,
                'status_baru' => 'aktif',
                'published_at' => $modulPembelajaran->published_at
            ]
        );

        return redirect()->back()->with('success', 'Modul berhasil diaktifkan.');
    }

    /**
     * Deactivate a module
     */
    public function deactivate(ModulPembelajaran $modulPembelajaran)
    {
        // Simpan status lama untuk log
        $oldStatus = $modulPembelajaran->is_active;

        // Set the module to inactive status
        $modulPembelajaran->update([
            'is_active' => 'tidak_aktif'
        ]);

        // Log aktivitas deaktivasi modul
        ActivityLog::logActivity(
            'deactivate',
            'Menonaktifkan modul pembelajaran: ' . $modulPembelajaran->title,
            $modulPembelajaran,
            [
                'title' => $modulPembelajaran->title,
                'status_lama' => $oldStatus,
                'status_baru' => 'tidak_aktif'
            ]
        );

        return redirect()->back()->with('success', 'Modul berhasil dinonaktifkan.');
    }
}
