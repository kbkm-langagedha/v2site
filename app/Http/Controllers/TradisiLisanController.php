<?php

namespace App\Http\Controllers;

use App\Models\TradisiLisan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class TradisiLisanController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Tradisi Lisan';

        if ($request->ajax()) {
            $tradisiLisan = TradisiLisan::with('creator')
                ->select(['id', 'judul', 'is_active', 'published_at', 'view_count', 'created_by', 'created_at']);

            return datatables()->of($tradisiLisan)
                ->addColumn('author', function ($item) {
                    return $item->creator ? $item->creator->name : 'Unknown';
                })
                ->addColumn('status', function ($item) {
                    return $item->is_active ? 'Aktif' : 'Draft';
                })
                ->addColumn('action', function ($item) {
                    $actions = '<div class="btn-group" role="group">';
                    $actions .= '<a href="' . route('opk.tradisi-lisan.show', $item->id) . '" class="btn btn-sm btn-info">Detail</a>';
                    $actions .= '<a href="' . route('opk.tradisi-lisan.edit', $item->id) . '" class="btn btn-sm btn-warning">Edit</a>';
                    $actions .= '<form action="' . route('opk.tradisi-lisan.destroy', $item->id) . '" method="POST" style="display:inline;" onsubmit="return confirm(\'Yakin ingin menghapus?\')">';
                    $actions .= csrf_field();
                    $actions .= method_field('DELETE');
                    $actions .= '<button type="submit" class="btn btn-sm btn-danger">Hapus</button>';
                    $actions .= '</form>';
                    $actions .= '</div>';
                    return $actions;
                })
                ->editColumn('published_at', function ($item) {
                    return $item->published_at ? $item->published_at->format('d/m/Y H:i') : '-';
                })
                ->editColumn('created_at', function ($item) {
                    return $item->created_at->format('d/m/Y H:i');
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.opk.tradisi-lisan.index', compact('title'));
    }

    public function create()
    {
        $title = 'Tambah Tradisi Lisan';
        return view('admin.opk.tradisi-lisan.create', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan' => 'nullable|string',
            'konten' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'meta_keywords' => 'nullable|string',
            'is_active' => 'boolean',
            'published_at' => 'nullable|date'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->judul);
        $data['created_by'] = Auth::id();
        $data['view_count'] = 0;

        // Handle meta keywords
        if ($request->filled('meta_keywords')) {
            $keywords = array_map('trim', explode(',', $request->meta_keywords));
            $keywords = array_filter($keywords); // Remove empty values
            $data['meta_keywords'] = json_encode($keywords);
        }

        // Handle image upload
        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('tradisi-lisan-images', 'public');
        }

        // Set is_active default
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        TradisiLisan::create($data);

        return redirect()->route('opk.tradisi-lisan.index')
            ->with('success', 'Tradisi Lisan berhasil ditambahkan');
    }

    public function show($id)
    {
        $tradisiLisan = TradisiLisan::with('creator')->findOrFail($id);
        $title = 'Detail Tradisi Lisan';

        return view('admin.opk.tradisi-lisan.show', compact('tradisiLisan', 'title'));
    }

    public function edit($id)
    {
        $tradisiLisan = TradisiLisan::findOrFail($id);
        $title = 'Edit Tradisi Lisan';

        // If meta_keywords is JSON, convert it to a comma-separated string for display
        if ($tradisiLisan->meta_keywords && is_string($tradisiLisan->meta_keywords)) {
            $decodedKeywords = json_decode($tradisiLisan->meta_keywords, true);
            if (is_array($decodedKeywords)) {
                $tradisiLisan->meta_keywords = implode(', ', $decodedKeywords);
            }
        }

        return view('admin.opk.tradisi-lisan.edit', compact('tradisiLisan', 'title'));
    }

    public function update(Request $request, $id)
    {
        $tradisiLisan = TradisiLisan::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan' => 'nullable|string',
            'konten' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'meta_keywords' => 'nullable|string',
            'is_active' => 'boolean',
            'published_at' => 'nullable|date'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->judul);
        $data['updated_by'] = Auth::id();

        // Handle meta keywords
        if ($request->filled('meta_keywords')) {
            $keywords = array_map('trim', explode(',', $request->meta_keywords));
            $keywords = array_filter($keywords); // Remove empty values
            $data['meta_keywords'] = json_encode($keywords);
        } else {
            $data['meta_keywords'] = null;
        }

        // Handle image upload
        if ($request->hasFile('gambar')) {
            // Delete old image
            if ($tradisiLisan->gambar) {
                Storage::disk('public')->delete($tradisiLisan->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('tradisi-lisan-images', 'public');
        }

        // Set is_active
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $tradisiLisan->update($data);

        return redirect()->route('opk.tradisi-lisan.index')
            ->with('success', 'Tradisi Lisan berhasil diupdate');
    }

    public function destroy($id)
    {
        $tradisiLisan = TradisiLisan::findOrFail($id);

        // Delete image if exists
        if ($tradisiLisan->gambar) {
            Storage::disk('public')->delete($tradisiLisan->gambar);
        }

        $tradisiLisan->delete();

        return redirect()->route('opk.tradisi-lisan.index')
            ->with('success', 'Tradisi Lisan berhasil dihapus');
    }
}
