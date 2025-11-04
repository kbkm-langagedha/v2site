<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PetaBudaya;
use Illuminate\Http\Request;

class Peta2DController extends Controller
{
    public function index()
    {
        // Get all active locations
        $locations = PetaBudaya::active()->get();

        // Get statistics
        $stats = [
            'total_locations' => $locations->count(),
            'location_types' => $locations->groupBy('jenis_lokasi')->count(),
            'with_photos' => $locations->where('foto', '!=', null)->count(),
            'recent_additions' => $locations->where('created_at', '>=', now()->subMonth())->count()
        ];

        return view('frontend.peta2d.index', compact('locations', 'stats'));
    }

    /**
     * Get locations data for AJAX request
     */
    public function getLocations(Request $request)
    {
        $query = PetaBudaya::active();

        // Filter by type if provided
        if ($request->has('type') && $request->type) {
            $query->where('jenis_lokasi', $request->type);
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lokasi', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $locations = $query->get();

        return response()->json([
            'success' => true,
            'data' => $locations,
            'count' => $locations->count()
        ]);
    }

    /**
     * Show single location detail
     */
    public function show($id)
    {
        $location = PetaBudaya::active()->findOrFail($id);

        // Get related locations (same type)
        $relatedLocations = PetaBudaya::active()
            ->where('jenis_lokasi', $location->jenis_lokasi)
            ->where('id', '!=', $location->id)
            ->limit(4)
            ->get();

        return view('frontend.peta2d.show', compact('location', 'relatedLocations'));
    }
}
