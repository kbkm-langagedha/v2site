@extends('frontend.layouts.app')

@section('title', $location->nama_lokasi . ' - Peta Budaya Desa Langagedha')
@section('description', 'Informasi lengkap tentang ' . $location->nama_lokasi . ' di Desa Langagedha. ' . ($location->deskripsi ? Str::limit($location->deskripsi, 150) : 'Lokasi budaya dan bersejarah di Nusa Tenggara Timur.'))

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
          crossorigin=""/>
    <style>
        #detail-map {
            height: 400px;
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .location-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .info-card {
            background: #fff;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .location-type-badge {
            font-size: 14px;
            padding: 8px 15px;
            border-radius: 25px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .related-item {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            height: 100%;
        }

        .related-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            color: inherit;
            text-decoration: none;
        }

        .related-image {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .coordinate-display {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            font-family: 'Courier New', monospace;
            border-left: 4px solid #F2E3BB;
        }

        /* Fix button anomalies */
        .btn:focus,
        .btn:active,
        .btn.active {
            box-shadow: none !important;
            outline: none !important;
        }

        .btn {
            border: none;
            outline: none;
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        /* Prevent ripple effects */
        .ripple-wave,
        .ripple-wave.active {
            display: none !important;
            opacity: 0 !important;
        }

        * {
            -webkit-tap-highlight-color: transparent;
        }

        .action-buttons .btn {
            margin: 8px;
            border-radius: 25px;
            padding: 12px 24px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .copy-btn {
            background: #F2E3BB;
            color: #2D2D2D;
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 12px;
            transition: all 0.2s ease;
        }

        .copy-btn:hover {
            background: #e6d4a1;
            color: #2D2D2D;
        }

        @media (max-width: 768px) {
            .location-image {
                height: 250px;
            }
            
            #detail-map {
                height: 300px;
            }
            
            .info-card {
                padding: 1.5rem;
            }

            .action-buttons .btn {
                margin: 4px;
                padding: 10px 20px;
                font-size: 14px;
            }
        }
    </style>
@endpush

@section('content')
    <!-- Header Section -->
    <section id="subheader" class="relative jarallax text-light">
        <img src="{{ $location->foto ? Storage::url($location->foto) : asset('assets/images/background/bg9.JPG') }}" class="jarallax-img" alt="{{ $location->nama_lokasi }}">
        <div class="container relative z-index-1000">
            <div class="row">
                <div class="col-lg-8">
                    <ul class="crumb">
                        <li><a href="{{ route('welcome') }}">Home</a></li>
                        <li><a href="{{ route('peta2d.index') }}">Peta Budaya 2D</a></li>
                        <li class="active">{{ $location->nama_lokasi }}</li>
                    </ul>
                    <h1 class="text-uppercase" style="color: #F2E3BB;">{{ $location->nama_lokasi }}</h1>
                    <p class="col-lg-10 lead">{{ $location->alamat ?: 'Desa Langagedha, Kecamatan Bajawa, Kabupaten Ngada, NTT' }}</p>
                </div>
            </div>
        </div>
        <img src="{{ asset('assets/images/logo-wm.webp') }}" class="abs end-0 bottom-0 z-2 w-20" alt="">
        <div class="de-gradient-edge-top dark"></div>
        <div class="de-overlay"></div>
    </section>

    <!-- Detail Content -->
    <section>
        <div class="container">
            <div class="row g-4">
                <!-- Main Content -->
                <div class="col-lg-8">
                    <!-- Location Image -->
                    @if($location->foto)
                        <div class="wow fadeInUp mb-4">
                            <img src="{{ Storage::url($location->foto) }}" alt="{{ $location->nama_lokasi }}" class="location-image">
                        </div>
                    @endif

                    <!-- Location Information -->
                    <div class="info-card wow fadeInUp" data-wow-delay=".2s">
                        <div class="location-type-badge" style="background: {{ $markerColors[$location->jenis_lokasi] ?? '#9932CC' }}; color: white;">
                            <i class="{{ $locationIcons[$location->jenis_lokasi] ?? 'fa fa-map-marker' }} me-2"></i>
                            {{ $locationLabels[$location->jenis_lokasi] ?? $location->jenis_lokasi }}
                        </div>

                        <h2 class="mb-3">{{ $location->nama_lokasi }}</h2>
                        
                        @if($location->deskripsi)
                            <p class="mb-4">{{ $location->deskripsi }}</p>
                        @else
                            <p class="mb-4 text-muted">Informasi detail tentang lokasi ini sedang dalam proses pembaruan. Lokasi ini merupakan bagian penting dari warisan budaya Desa Langagedha yang perlu dilestarikan.</p>
                        @endif

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <h6><i class="fa fa-map-marker me-2 id-color-2"></i>Alamat</h6>
                                <p class="text-muted">{{ $location->alamat ?: 'Desa Langagedha, Kecamatan Bajawa, Kabupaten Ngada, NTT' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6><i class="fa fa-tag me-2 id-color-2"></i>Jenis Lokasi</h6>
                                <p class="text-muted">{{ $locationLabels[$location->jenis_lokasi] ?? $location->jenis_lokasi }}</p>
                            </div>
                        </div>

                        <div class="coordinate-display">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="mb-1"><i class="fa fa-crosshairs me-2 id-color-2"></i>Koordinat</h6>
                                    <span>{{ $location->latitude }}, {{ $location->longitude }}</span>
                                </div>
                                <button type="button" class="copy-btn" onclick="copyCoordinates()">
                                    <i class="fa fa-copy me-1"></i>Salin
                                </button>
                            </div>
                        </div>

                        <div class="action-buttons text-center mt-4">
                            <a href="https://www.google.com/maps?q={{ $location->latitude }},{{ $location->longitude }}" 
                               target="_blank" class="btn btn-primary">
                                <i class="fa fa-external-link me-1"></i>Google Maps
                            </a>
                            <button type="button" class="btn btn-outline-secondary" onclick="getDirections()">
                                <i class="fa fa-route me-1"></i>Petunjuk Arah
                            </button>
                            <button type="button" class="btn btn-outline-info" onclick="shareLocation()">
                                <i class="fa fa-share me-1"></i>Bagikan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Location Map -->
                    <div class="info-card wow fadeInUp" data-wow-delay=".4s">
                        <h5 class="mb-3">
                            <i class="fa fa-map me-2 id-color-2"></i>Lokasi di Peta
                        </h5>
                        <div id="detail-map"></div>
                        <div class="text-center mt-3">
                            <small class="text-muted">Drag untuk menjelajahi • Scroll untuk zoom</small>
                        </div>
                    </div>

                    <!-- Back Button -->
                    <div class="text-center wow fadeInUp" data-wow-delay=".6s">
                        <button type="button" class="btn btn-outline-primary" onclick="goBackToMap()">
                            <i class="fa fa-arrow-left me-1"></i>Kembali ke Peta
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Locations -->
    @if($relatedLocations->count() > 0)
        <section class="bg-light">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <div class="subtitle wow fadeInUp">Lokasi Serupa</div>
                        <h2 class="text-uppercase wow fadeInUp" data-wow-delay=".2s">{{ $locationLabels[$location->jenis_lokasi] ?? $location->jenis_lokasi }} <span class="id-color-2">Lainnya</span></h2>
                        <p class="wow fadeInUp" data-wow-delay=".4s">Jelajahi lokasi lain dengan jenis yang sama di Desa Langagedha</p>
                    </div>
                </div>

                <div class="row g-4">
                    @foreach($relatedLocations as $index => $related)
                        <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="{{ ($index + 1) * 0.2 }}s">
                            <a href="{{ route('peta2d.show', $related->id) }}" class="related-item d-block">
                                @if($related->foto)
                                    <img src="{{ Storage::url($related->foto) }}" alt="{{ $related->nama_lokasi }}" class="related-image">
                                @else
                                    <div class="related-image d-flex align-items-center justify-content-center bg-light">
                                        <i class="{{ $locationIcons[$related->jenis_lokasi] ?? 'fa fa-map-marker' }} fa-2x text-muted"></i>
                                    </div>
                                @endif
                                
                                <h6 class="mb-2">{{ $related->nama_lokasi }}</h6>
                                <small class="text-muted">{{ $related->alamat ?: 'Desa Langagedha' }}</small>
                                
                                <div class="mt-2">
                                    <span class="badge badge-sm" style="background: {{ $markerColors[$related->jenis_lokasi] ?? '#9932CC' }}; color: white;">
                                        {{ $locationLabels[$related->jenis_lokasi] ?? $related->jenis_lokasi }}
                                    </span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
            crossorigin=""></script>
    
    <script>
        let detailMap;
        const markerColor = '{{ $markerColors[$location->jenis_lokasi] ?? "#9932CC" }}';
        const locationIcon = '{{ $locationIcons[$location->jenis_lokasi] ?? "fa fa-map-marker" }}';
        
        // Inisialisasi peta detail
        function initDetailMap() {
            const lat = {{ $location->latitude }};
            const lng = {{ $location->longitude }};
            
            detailMap = L.map('detail-map').setView([lat, lng], 16);
            
            // Satellite layer
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                attribution: '© Esri, Maxar, Earthstar Geographics'
            }).addTo(detailMap);
            
            // Custom marker dengan animasi
            const markerIcon = L.divIcon({
                html: `
                    <div style="
                        background: ${markerColor}; 
                        border-radius: 50%; 
                        width: 40px; 
                        height: 40px; 
                        display: flex; 
                        align-items: center; 
                        justify-content: center; 
                        border: 3px solid #fff; 
                        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
                        animation: pulse 2s infinite;
                    ">
                        <i class="${locationIcon}" style="color: #fff; font-size: 16px;"></i>
                    </div>
                    <style>
                        @keyframes pulse {
                            0% { box-shadow: 0 0 0 0 ${markerColor}66; }
                            70% { box-shadow: 0 0 0 10px ${markerColor}00; }
                            100% { box-shadow: 0 0 0 0 ${markerColor}00; }
                        }
                    </style>
                `,
                iconSize: [40, 40],
                iconAnchor: [20, 20],
                className: 'custom-location-marker'
            });
            
            L.marker([lat, lng], { icon: markerIcon }).addTo(detailMap);
        }

        // Copy koordinat
        function copyCoordinates() {
            const coordinates = '{{ $location->latitude }}, {{ $location->longitude }}';
            
            if (navigator.clipboard) {
                navigator.clipboard.writeText(coordinates).then(function() {
                    showNotification('Koordinat berhasil disalin!', 'success');
                }).catch(function() {
                    fallbackCopy(coordinates);
                });
            } else {
                fallbackCopy(coordinates);
            }
        }

        // Fallback copy method
        function fallbackCopy(text) {
            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'fixed';
            textArea.style.left = '-999999px';
            textArea.style.top = '-999999px';
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            
            try {
                document.execCommand('copy');
                showNotification('Koordinat berhasil disalin!', 'success');
            } catch (err) {
                showNotification('Gagal menyalin koordinat', 'error');
            }
            
            document.body.removeChild(textArea);
        }

        // Dapatkan arah
        function getDirections() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const userLat = position.coords.latitude;
                        const userLng = position.coords.longitude;
                        const destLat = {{ $location->latitude }};
                        const destLng = {{ $location->longitude }};
                        
                        const url = `https://www.google.com/maps/dir/${userLat},${userLng}/${destLat},${destLng}`;
                        window.open(url, '_blank');
                    },
                    function() {
                        // Fallback jika geolocation gagal
                        const url = `https://www.google.com/maps/dir//${{{ $location->latitude }}},{{ $location->longitude }}`;
                        window.open(url, '_blank');
                    }
                );
            } else {
                const url = `https://www.google.com/maps/dir//${{{ $location->latitude }}},{{ $location->longitude }}`;
                window.open(url, '_blank');
            }
        }

        // Bagikan lokasi
        function shareLocation() {
            const shareData = {
                title: '{{ $location->nama_lokasi }}',
                text: 'Lihat lokasi {{ $locationLabels[$location->jenis_lokasi] ?? $location->jenis_lokasi }} ini di Desa Langagedha',
                url: window.location.href
            };
            
            if (navigator.share) {
                navigator.share(shareData).catch(err => {
                    console.log('Error sharing:', err);
                    fallbackShare();
                });
            } else {
                fallbackShare();
            }
        }

        // Fallback share method
        function fallbackShare() {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(window.location.href).then(function() {
                    showNotification('Link berhasil disalin ke clipboard!', 'success');
                });
            } else {
                showNotification('Fitur berbagi tidak didukung browser', 'info');
            }
        }

        // Show notification
        function showNotification(message, type = 'info') {
            // Remove existing notifications
            const existingNotifications = document.querySelectorAll('.custom-notification');
            existingNotifications.forEach(notif => notif.remove());
            
            const notification = document.createElement('div');
            notification.className = `custom-notification alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} position-fixed`;
            notification.style.cssText = `
                top: 20px; 
                right: 20px; 
                z-index: 9999; 
                min-width: 300px;
                max-width: 400px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                border-radius: 8px;
                animation: slideIn 0.3s ease;
            `;
            
            const iconMap = {
                success: 'fa-check-circle',
                error: 'fa-exclamation-circle',
                info: 'fa-info-circle'
            };
            
            notification.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="fa ${iconMap[type] || iconMap.info} me-2"></i>
                    <span>${message}</span>
                    <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
                </div>
                <style>
                    @keyframes slideIn {
                        from { transform: translateX(100%); opacity: 0; }
                        to { transform: translateX(0); opacity: 1; }
                    }
                </style>
            `;
            
            document.body.appendChild(notification);
            
            // Auto remove after 4 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.style.animation = 'slideIn 0.3s ease reverse';
                    setTimeout(() => notification.remove(), 300);
                }
            }, 4000);
        }

        // Go back to map function
        function goBackToMap() {
            // Force navigation using window.location
            window.location.href = "{{ route('peta2d.index') }}";
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            initDetailMap();
            
            // Prevent button anomalies
            document.addEventListener('click', function(e) {
                // Remove ripple waves
                setTimeout(() => {
                    const ripples = document.querySelectorAll('.ripple-wave');
                    ripples.forEach(ripple => ripple.remove());
                }, 100);
            });
        });
    </script>
@endpush

@php
    // Helper variables
    $markerColors = [
        'rumah_adat' => '#8B4513',
        'tempat_ibadah' => '#FFD700',
        'museum' => '#4169E1',
        'situs_budaya' => '#DC143C',
        'megalit' => '#696969',
        'tempat_upacara' => '#FF6347',
        'area_publik' => '#32CD32',
        'lainnya' => '#9932CC'
    ];

    $locationIcons = [
        'rumah_adat' => 'fa fa-home',
        'tempat_ibadah' => 'fa fa-star',
        'museum' => 'fa fa-university',
        'situs_budaya' => 'fa fa-landmark',
        'megalit' => 'fa fa-monument',
        'tempat_upacara' => 'fa fa-flag',
        'area_publik' => 'fa fa-map-marker',
        'lainnya' => 'fa fa-map-pin'
    ];

    $locationLabels = [
        'rumah_adat' => 'Rumah Adat',
        'tempat_ibadah' => 'Tempat Ibadah',
        'museum' => 'Museum',
        'situs_budaya' => 'Situs Budaya',
        'megalit' => 'Megalit',
        'tempat_upacara' => 'Tempat Upacara',
        'area_publik' => 'Area Publik',
        'lainnya' => 'Lainnya'
    ];
@endphp