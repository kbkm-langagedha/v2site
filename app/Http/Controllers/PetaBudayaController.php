<?php

namespace App\Http\Controllers;

use App\Models\PetaBudaya;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class PetaBudayaController extends Controller
{

    public function index(Request $request)
    {
        $title = 'Peta Budaya';

        if ($request->ajax()) {
            // Jika request AJAX untuk DataTables
            if ($request->has('draw')) {
                $data = PetaBudaya::select('*');

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('jenis_lokasi', function ($row) {
                        return '<span class="badge bg-primary"><i class="' . $row->jenis_lokasi_icon . ' me-1"></i>' . $row->jenis_lokasi_label . '</span>';
                    })
                    ->addColumn('koordinat', function ($row) {
                        return $row->latitude . ', ' . $row->longitude;
                    })
                    ->addColumn('status', function ($row) {
                        return $row->is_active
                            ? '<span class="badge bg-success">Aktif</span>'
                            : '<span class="badge bg-danger">Tidak Aktif</span>';
                    })
                    ->addColumn('foto', function ($row) {
                        if ($row->foto) {
                            return '<img src="' . Storage::url($row->foto) . '" alt="' . $row->nama_lokasi . '" style="width: 50px; height: 50px; object-fit: cover;" class="rounded">';
                        }
                        return '<span class="text-muted">Tidak ada foto</span>';
                    })
                    ->addColumn('action', function ($row) {
                        $actionBtn = '';

                        if (auth()->user()->can('view peta-budaya')) {
                            $actionBtn .= '<a href="' . route('peta-budaya.show', $row->id) . '" class="btn btn-info btn-sm me-1" title="Lihat Detail">
                                <i class="ti-eye"></i>
                            </a>';
                        }

                        if (auth()->user()->can('update peta-budaya')) {
                            $actionBtn .= '<a href="' . route('peta-budaya.edit', $row->id) . '" class="btn btn-warning btn-sm me-1" title="Edit">
                                <i class="ti-pencil"></i>
                            </a>';
                        }

                        if (auth()->user()->can('delete peta-budaya')) {
                            $actionBtn .= '<button type="button" class="btn btn-danger btn-sm deletePetaBudaya" data-id="' . $row->id . '" title="Hapus">
                                <i class="ti-trash"></i>
                            </button>';
                        }

                        return $actionBtn;
                    })
                    ->rawColumns(['jenis_lokasi', 'status', 'foto', 'action'])
                    ->make(true);
            } else {
                // Jika request AJAX untuk data peta
                $locations = PetaBudaya::all();
                return response()->json([
                    'success' => true,
                    'data' => $locations
                ]);
            }
        }

        return view('admin.peta-budaya.index', compact('title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Peta Budaya';
        $jenisLokasi = [
            'rumah_adat' => 'Rumah Adat',
            'tempat_ibadah' => 'Tempat Ibadah',
            'museum' => 'Museum',
            'situs_budaya' => 'Situs Budaya',
            'megalit' => 'Megalit',
            'tempat_upacara' => 'Tempat Upacara',
            'area_publik' => 'Area Publik',
            'lainnya' => 'Lainnya'
        ];

        return view('admin.peta-budaya.create', compact('title', 'jenisLokasi'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'jenis_lokasi' => 'required|in:rumah_adat,tempat_ibadah,museum,situs_budaya,megalit,tempat_upacara,area_publik,lainnya',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'deskripsi' => 'nullable|string',
            'alamat' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('peta-budaya', 'public');
        }

        $data['is_active'] = $request->has('is_active') ? true : false;

        PetaBudaya::create($data);

        return redirect()->route('peta-budaya.index')
            ->with('success', 'Data peta budaya berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PetaBudaya $petaBudaya)
    {
        $title = 'Detail Peta Budaya';
        return view('admin.peta-budaya.show', compact('title', 'petaBudaya'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PetaBudaya $petaBudaya)
    {
        $title = 'Edit Peta Budaya';
        $jenisLokasi = [
            'rumah_adat' => 'Rumah Adat',
            'tempat_ibadah' => 'Tempat Ibadah',
            'museum' => 'Museum',
            'situs_budaya' => 'Situs Budaya',
            'megalit' => 'Megalit',
            'tempat_upacara' => 'Tempat Upacara',
            'area_publik' => 'Area Publik',
            'lainnya' => 'Lainnya'
        ];

        return view('admin.peta-budaya.edit', compact('title', 'petaBudaya', 'jenisLokasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PetaBudaya $petaBudaya)
    {
        $request->validate([
            'nama_lokasi' => 'required|string|max:255',
            'jenis_lokasi' => 'required|in:rumah_adat,tempat_ibadah,museum,situs_budaya,megalit,tempat_upacara,area_publik,lainnya',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'deskripsi' => 'nullable|string',
            'alamat' => 'nullable|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($petaBudaya->foto) {
                Storage::disk('public')->delete($petaBudaya->foto);
            }
            $data['foto'] = $request->file('foto')->store('peta-budaya', 'public');
        }

        $data['is_active'] = $request->has('is_active') ? true : false;

        $petaBudaya->update($data);

        return redirect()->route('peta-budaya.index')
            ->with('success', 'Data peta budaya berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PetaBudaya $petaBudaya)
    {
        try {
            // Hapus foto jika ada
            if ($petaBudaya->foto) {
                Storage::disk('public')->delete($petaBudaya->foto);
            }

            $petaBudaya->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data peta budaya berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus data.'
            ], 500);
        }
    }

    /**
     * Get all active locations for map display
     */
    public function getMapData()
    {
        $locations = PetaBudaya::active()->get();

        return response()->json([
            'success' => true,
            'data' => $locations
        ]);
    }
}
