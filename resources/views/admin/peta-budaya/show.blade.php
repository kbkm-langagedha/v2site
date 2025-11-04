@extends('admin.layout.master')

@push('css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
          crossorigin=""/>
    <style>
        #map {
            height: 400px;
            width: 100%;
            border-radius: 8px;
        }
        .detail-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .info-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        .status-badge {
            font-size: 0.875rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="fw-bold">{{ $title }}</h4>
                <div>
                    @can('update peta-budaya')
                        <a href="{{ route('peta-budaya.edit', $petaBudaya) }}" class="btn btn-warning btn-sm me-2">
                            <i class="ti-pencil"></i>
                            Edit
                        </a>
                    @endcan
                    <a href="{{ route('peta-budaya.index') }}" class="btn btn-secondary btn-sm">
                        <i class="ti-arrow-left"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Informasi Detail -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h3 class="mb-2">{{ $petaBudaya->nama_lokasi }}</h3>
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge bg-primary me-2">
                                    <i class="{{ $petaBudaya->jenis_lokasi_icon }} me-1"></i>
                                    {{ $petaBudaya->jenis_lokasi_label }}
                                </span>
                                <span class="status-badge {{ $petaBudaya->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $petaBudaya->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    @if($petaBudaya->foto)
                        <div class="mb-4">
                            <img src="{{ Storage::url($petaBudaya->foto) }}" 
                                 alt="{{ $petaBudaya->nama_lokasi }}" 
                                 class="detail-image">
                        </div>
                    @endif

                    <div class="info-card">
                        <h5 class="mb-3">
                            <i class="ti-info-alt me-2"></i>Informasi Detail
                        </h5>
                        
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <strong>Nama Lokasi:</strong>
                            </div>
                            <div class="col-md-9">
                                {{ $petaBudaya->nama_lokasi }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <strong>Jenis Lokasi:</strong>
                            </div>
                            <div class="col-md-9">
                                <i class="{{ $petaBudaya->jenis_lokasi_icon }} me-1"></i>
                                {{ $petaBudaya->jenis_lokasi_label }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <strong>Koordinat:</strong>
                            </div>
                            <div class="col-md-9">
                                <code>{{ $petaBudaya->latitude }}, {{ $petaBudaya->longitude }}</code>
                                <button type="button" class="btn btn-sm btn-outline-primary ms-2" onclick="copyCoordinates()">
                                    <i class="ti-files"></i> Copy
                                </button>
                            </div>
                        </div>

                        @if($petaBudaya->alamat)
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <strong>Alamat:</strong>
                                </div>
                                <div class="col-md-9">
                                    {{ $petaBudaya->alamat }}
                                </div>
                            </div>
                        @endif

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <strong>Status:</strong>
                            </div>
                            <div class="col-md-9">
                                <span class="badge {{ $petaBudaya->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $petaBudaya->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                </span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-3">
                                <strong>Dibuat:</strong>
                            </div>
                            <div class="col-md-9">
                                {{ $petaBudaya->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <strong>Terakhir Update:</strong>
                            </div>
                            <div class="col-md-9">
                                {{ $petaBudaya->updated_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </div>

                    @if($petaBudaya->deskripsi)
                        <div class="info-card">
                            <h5 class="mb-3">
                                <i class="ti-align-left me-2"></i>Deskripsi
                            </h5>
                            <p class="mb-0">{{ $petaBudaya->deskripsi }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Peta -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="ti-map me-2"></i>Lokasi di Peta
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div id="map"></div>
                </div>
                <div class="card-footer">
                    <div class="d-grid gap-2">
                        <a href="https://www.google.com/maps?q={{ $petaBudaya->latitude }},{{ $petaBudaya->longitude }}" 
                           target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="ti-external-link me-1"></i>
                            Buka di Google Maps
                        </a>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="getDirections()">
                            <i class="ti-direction me-1"></i>
                            Dapatkan Arah
                        </button>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="ti-settings me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @can('update peta-budaya')
                            <a href="{{ route('peta-budaya.edit', $petaBudaya) }}" class="btn btn-warning btn-sm">
                                <i class="ti-pencil me-1"></i>
                                Edit Data
                            </a>
                        @endcan
                        
                        @can('delete peta-budaya')
                            <button type="button" class="btn btn-danger btn-sm" onclick="deleteLocation()">
                                <i class="ti-trash me-1"></i>
                                Hapus Data
                            </button>
                        @endcan
                        
                        <button type="button" class="btn btn-info btn-sm" onclick="shareLocation()">
                            <i class="ti-share me-1"></i>
                            Bagikan Lokasi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
            crossorigin=""></script>
    
    <script>
        let map, marker;
        
        // Initialize map
        function initMap() {
            const lat = {{ $petaBudaya->latitude }};
            const lng = {{ $petaBudaya->longitude }};
            
            map = L.map('map').setView([lat, lng], 16);
            
            // Add tile layer
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
            
            // Custom icon based on location type
            const iconClass = '{{ $petaBudaya->jenis_lokasi_icon }}';
            const iconHtml = `<i class="${iconClass}" style="color: #fff; font-size: 16px;"></i>`;
            
            const customIcon = L.divIcon({
                html: `<div style="background: #007bff; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 2px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.3);">${iconHtml}</div>`,
                iconSize: [30, 30],
                iconAnchor: [15, 15],
                className: 'custom-marker'
            });
            
            // Add marker
            marker = L.marker([lat, lng], { icon: customIcon }).addTo(map);
            
            // Add popup
            marker.bindPopup(`
                <div style="text-align: center; min-width: 200px;">
                    <h6 class="mb-2">{{ $petaBudaya->nama_lokasi }}</h6>
                    <span class="badge bg-primary mb-2">{{ $petaBudaya->jenis_lokasi_label }}</span><br>
                    <small class="text-muted">{{ $petaBudaya->latitude }}, {{ $petaBudaya->longitude }}</small>
                </div>
            `).openPopup();
        }
        
        // Copy coordinates to clipboard
        function copyCoordinates() {
            const coordinates = '{{ $petaBudaya->latitude }}, {{ $petaBudaya->longitude }}';
            navigator.clipboard.writeText(coordinates).then(function() {
                showToast('success', 'Koordinat berhasil disalin!');
            }).catch(function() {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = coordinates;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                showToast('success', 'Koordinat berhasil disalin!');
            });
        }
        
        // Get directions
        function getDirections() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;
                    const destLat = {{ $petaBudaya->latitude }};
                    const destLng = {{ $petaBudaya->longitude }};
                    
                    const url = `https://www.google.com/maps/dir/${userLat},${userLng}/${destLat},${destLng}`;
                    window.open(url, '_blank');
                }, function() {
                    // If geolocation fails, just open destination
                    const url = `https://www.google.com/maps/dir//${{{ $petaBudaya->latitude }}},{{ $petaBudaya->longitude }}`;
                    window.open(url, '_blank');
                });
            } else {
                const url = `https://www.google.com/maps/dir//${{{ $petaBudaya->latitude }}},{{ $petaBudaya->longitude }}`;
                window.open(url, '_blank');
            }
        }
        
        // Share location
        function shareLocation() {
            const shareData = {
                title: '{{ $petaBudaya->nama_lokasi }}',
                text: 'Lihat lokasi {{ $petaBudaya->jenis_lokasi_label }} ini di peta',
                url: window.location.href
            };
            
            if (navigator.share) {
                navigator.share(shareData);
            } else {
                // Fallback: copy URL to clipboard
                navigator.clipboard.writeText(window.location.href).then(function() {
                    showToast('success', 'Link berhasil disalin ke clipboard!');
                });
            }
        }
        
        // Delete location
        function deleteLocation() {
            Swal.fire({
                title: 'Apakah anda yakin?',
                text: "Data yang di hapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('peta-budaya.destroy', $petaBudaya) }}",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            _method: 'DELETE'
                        },
                        success: function(response) {
                            if (response.success) {
                                showToast('success', response.message);
                                setTimeout(() => {
                                    window.location.href = "{{ route('peta-budaya.index') }}";
                                }, 1500);
                            } else {
                                showToast('error', response.message);
                            }
                        },
                        error: function(response) {
                            const errorMessage = response.responseJSON?.message || 'Terjadi kesalahan';
                            showToast('error', errorMessage);
                        }
                    });
                }
            });
        }
        
        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initMap();
        });
    </script>
@endpush