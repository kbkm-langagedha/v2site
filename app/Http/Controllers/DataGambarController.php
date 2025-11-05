<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DataGambar;
use App\Models\MasterImages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DataGambarController extends Controller
{
    public function index(Request $request)
    {
        $masterImages = MasterImages::all();
        $id_master = $request->get('id_master');

        $images = DataGambar::with('masterImages')
            ->when($id_master, function ($query, $id_master) {
                return $query->where('id_master', $id_master);
            })
            ->get();
        return view('admin.data-gambar.index', compact('images', 'masterImages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240',
            'id_master' => 'required|exists:master_images,id',
        ]);

        // Upload file
        $path = $request->file('image')->store('images', 'public');

        // Create data gambar dulu, baru log
        $dataGambar = DataGambar::create([
            'title' => $request->title,
            'image' => $path,
            'id_master' => $request->id_master,
        ]);

        // Load relasi untuk mendapatkan nama kategori
        $dataGambar->load('masterImages');

        // Log aktivitas setelah gambar berhasil dibuat
        ActivityLog::logActivity(
            'create',
            'Menambahkan gambar baru: ' . $dataGambar->title,
            $dataGambar,
            [
                'title' => $dataGambar->title,
                'kategori' => $dataGambar->masterImages->name ?? 'Tidak ada kategori',
                'image_path' => $dataGambar->image,
                'file_size' => $request->file('image')->getSize(),
                'mime_type' => $request->file('image')->getMimeType()
            ]
        );

        return redirect()->route('data-gambar.index')->with('success', 'Image berhasil ditambahkan.');
    }

    public function edit(DataGambar $image)
    {
        return response()->json($image);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'id_master' => 'required|exists:master_images,id',
        ]);

        $image = DataGambar::findOrFail($id);

        // Load relasi untuk data lama
        $image->load('masterImages');

        // Simpan data sebelum update untuk log
        $oldData = [
            'title' => $image->title,
            'kategori' => $image->masterImages->name ?? 'Tidak ada kategori',
            'image_path' => $image->image
        ];

        $imageChanged = false;
        $newImageInfo = null;

        // Upload gambar baru jika ada
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($image->image && Storage::disk('public')->exists($image->image)) {
                Storage::disk('public')->delete($image->image);
            }
            $path = $request->file('image')->store('images', 'public');
            $image->image = $path;
            $imageChanged = true;

            $newImageInfo = [
                'file_size' => $request->file('image')->getSize(),
                'mime_type' => $request->file('image')->getMimeType()
            ];
        }

        $image->title = $request->title;
        $image->id_master = $request->id_master;
        $image->save();

        // Refresh model untuk mendapatkan relasi terbaru
        $image->refresh();
        $image->load('masterImages');

        // Prepare log data
        $logData = [
            'title_lama' => $oldData['title'],
            'title_baru' => $image->title,
            'kategori_lama' => $oldData['kategori'],
            'kategori_baru' => $image->masterImages->name ?? 'Tidak ada kategori',
            'image_changed' => $imageChanged
        ];

        // Add new image info if changed
        if ($imageChanged && $newImageInfo) {
            $logData = array_merge($logData, [
                'image_path_lama' => $oldData['image_path'],
                'image_path_baru' => $image->image,
                'file_size_baru' => $newImageInfo['file_size'],
                'mime_type_baru' => $newImageInfo['mime_type']
            ]);
        }

        // Log aktivitas setelah gambar berhasil diupdate
        ActivityLog::logActivity(
            'update',
            'Mengupdate gambar: ' . $image->title,
            $image,
            $logData
        );

        return redirect()
            ->route('data-gambar.index')
            ->with('success', 'Image berhasil diperbarui.');
    }

    public function destroy(DataGambar $image)
    {
        try {
            // Load relasi untuk data log
            $image->load('masterImages');

            // Simpan data untuk log sebelum dihapus
            $logData = [
                'title' => $image->title,
                'kategori' => $image->masterImages->name ?? 'Tidak ada kategori',
                'image_path' => $image->image,
                'created_at' => $image->created_at->format('Y-m-d H:i:s')
            ];

            // Log aktivitas sebelum gambar dihapus
            ActivityLog::logActivity(
                'delete',
                'Menghapus gambar: ' . $image->title,
                $image,
                $logData
            );

            // 1. Simpan path gambar dulu
            $imagePath = $image->image;

            // 2. Hapus record dari database dulu
            $image->delete();

            // 3. Hapus file fisiknya jika ada
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            return redirect()
                ->route('data-gambar.index')
                ->with('success', 'Image berhasil dihapus.');
        } catch (\Exception $e) {
            // Tampilkan error untuk debugging
            return redirect()
                ->route('data-gambar.index')
                ->with('error', 'Gagal menghapus image: ' . $e->getMessage());
        }
    }
}
