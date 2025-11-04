<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PetaBudaya extends Model
{
    use HasFactory;

    protected $table = 'peta_budaya';

    protected $fillable = [
        'nama_lokasi',
        'jenis_lokasi',
        'deskripsi',
        'latitude',
        'longitude',
        'alamat',
        'foto',
        'is_active'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_active' => 'boolean'
    ];

    public function getJenisLokasiLabelAttribute()
    {
        $labels = [
            'rumah_adat' => 'Rumah Adat',
            'tempat_ibadah' => 'Tempat Ibadah',
            'museum' => 'Museum',
            'situs_budaya' => 'Situs Budaya',
            'megalit' => 'Megalit',
            'tempat_upacara' => 'Tempat Upacara',
            'area_publik' => 'Area Publik',
            'lainnya' => 'Lainnya'
        ];

        return $labels[$this->jenis_lokasi] ?? $this->jenis_lokasi;
    }

    public function getJenisLokasiIconAttribute()
    {
        $icons = [
            'rumah_adat' => 'ti-home',
            'tempat_ibadah' => 'ti-star',
            'museum' => 'ti-archive',
            'situs_budaya' => 'ti-crown',
            'megalit' => 'ti-layout-column3',
            'tempat_upacara' => 'ti-flag',
            'area_publik' => 'ti-location-pin',
            'lainnya' => 'ti-map-alt'
        ];

        return $icons[$this->jenis_lokasi] ?? 'ti-location-pin';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
