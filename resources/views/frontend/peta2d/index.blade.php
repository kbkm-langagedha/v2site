@extends('frontend.layouts.app')

@section('title', 'Peta Budaya 2D - Desa Langagedha')
@section('description', 'Jelajahi lokasi-lokasi budaya di Desa Langagedha melalui peta interaktif 2D yang menampilkan rumah adat, megalit, tempat ibadah, dan situs budaya lainnya.')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
          crossorigin=""/>
    <style>
        #map {
            height: 600px;
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .filter-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
        }

        .location-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid #eee;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .location-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .location-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
        }

        .legend-item {
            display: inline-flex;
            align-items: center;
            padding: 8px 15px;
            margin: 5px;
            border-radius: 25px;
            font-size: 14px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            border: none;
            outline: none;
        }

        .legend-item:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        }

        .legend-item.active {
            box-shadow: 0 0 0 3px rgba(255,255,255,0.8);
        }

        /* Fix untuk ripple wave anomaly */
        .legend-item,
        .legend-item:focus,
        .legend-item:active {
            position: relative;
            overflow: hidden;
        }

        .legend-item::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .search-container {
            position: relative;
        }

        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            max-height: 250px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
        }

        .search-item {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .search-item:hover {
            background-color: #f8f9fa;
        }

        .search-item:last-child {
            border-bottom: none;
        }

        .map-controls {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        .control-btn {
            background: rgba(255,255,255,0.9);
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 10px;
            margin: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            color: #333;
            font-size: 14px;
            outline: none;
        }

        .control-btn:hover {
            background: white;
            transform: scale(1.05);
            border-color: #F2E3BB;
        }

        .control-btn:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(242, 227, 187, 0.5);
        }

        .location-type-badge {
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 12px;
            font-weight: 500;
        }

        .layer-control {
            background: rgba(255,255,255,0.9);
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .layer-btn {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 8px 12px;
            margin: 2px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 12px;
            outline: none;
        }

        .layer-btn.active {
            background: #F2E3BB;
            border-color: #F2E3BB;
            color: #2D2D2D;
        }

        .layer-btn:hover {
            background: #f8f9fa;
        }

        @media (max-width: 768px) {
            #map {
                height: 400px;
            }
            
            .location-card {
                padding: 1rem;
            }

            .map-controls {
                top: 10px;
                right: 10px;
            }

            .control-btn {
                padding: 8px;
                margin: 2px;
            }
        }

        /* Mencegah ripple effect yang tidak diinginkan */
        * {
            -webkit-tap-highlight-color: transparent;
        }

        .btn:focus,
        .btn:active,
        .legend-item:focus,
        .legend-item:active {
            box-shadow: none !important;
            outline: none !important;
        }

        /* Override ripple wave */
        .ripple-wave,
        .ripple-wave.active {
            display: none !important;
            opacity: 0 !important;
        }
    </style>
@endpush

@section('content')
    <!-- Header Section -->
    <section id="subheader" class="relative jarallax text-light">
        <img src="{{ asset('assets/images/background/bg9.JPG') }}" class="jarallax-img" alt="">
        <div class="container relative z-index-1000">
            <div class="row">
                <div class="col-lg-8">
                    <ul class="crumb">
                        <li><a href="{{ route('welcome') }}">Home</a></li>
                        <li class="active">Peta Budaya 2D</li>
                    </ul>
                    <h1 class="text-uppercase" style="color: #F2E3BB;">Peta Budaya 2D</h1>
                    <p class="col-lg-10 lead">Jelajahi lokasi-lokasi budaya di Desa Langagedha melalui peta satelit interaktif yang menampilkan rumah adat, megalit, tempat ibadah, dan warisan budaya lainnya.</p>
                </div>
            </div>
        </div>
        <img src="{{ asset('assets/images/logo-wm.webp') }}" class="abs end-0 bottom-0 z-2 w-20" alt="">
        <div class="de-gradient-edge-top dark"></div>
        <div class="de-overlay"></div>
    </section>

    <!-- Main Map Section -->
    <section>
        <div class="container">
            <div class="row g-4 align-items-center justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="subtitle wow fadeInUp">Peta Satelit Interaktif</div>
                    <h2 class="text-uppercase wow fadeInUp" data-wow-delay=".2s">Jelajahi <span class="id-color-2">Lokasi Budaya</span></h2>
                    <p class="wow fadeInUp" data-wow-delay=".4s">Temukan dan eksplorasi berbagai lokasi bersejarah dan budaya yang tersebar di Desa Langagedha melalui peta satelit interaktif di bawah ini.</p>
                </div>
            </div>
            
            <div class="row g-4">
                <!-- Peta -->
                <div class="col-lg-8">
                    <div class="relative wow fadeInUp" data-wow-delay=".6s">
                        <div id="map"></div>
                        <div class="map-controls">
                            <div class="layer-control">
                                <div class="text-center mb-2">
                                    <small class="text-muted fw-bold">Jenis Peta</small>
                                </div>
                                <button type="button" class="layer-btn active" data-layer="satellite">Satelit</button>
                                <button type="button" class="layer-btn" data-layer="street">Jalan</button>
                                <button type="button" class="layer-btn" data-layer="terrain">Medan</button>
                            </div>
                            <button type="button" class="control-btn" onclick="resetMapView()" title="Reset View">
                                <i class="fa fa-home"></i>
                            </button>
                            <button type="button" class="control-btn" onclick="toggleFullscreen()" title="Layar Penuh">
                                <i class="fa fa-expand"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="mt-4 wow fadeInUp" data-wow-delay=".8s">
                        <h5 class="mb-3">Filter berdasarkan jenis lokasi:</h5>
                        <div id="legend-container">
                            <!-- Legend akan dibuat oleh JavaScript -->
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Search & Filter -->
                    <div class="filter-card p-4 mb-4 wow fadeInUp" data-wow-delay="1s">
                        <h5 class="mb-3">
                            <i class="fa fa-search me-2" style="color: #F2E3BB;"></i>Cari & Filter Lokasi
                        </h5>
                        
                        <div class="search-container mb-3">
                            <input type="text" class="form-control" id="search-input" 
                                   placeholder="Cari nama lokasi, alamat, atau deskripsi...">
                            <div class="search-results" id="search-results"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Filter Jenis Lokasi</label>
                            <select class="form-select" id="filter-type">
                                <option value="">Semua Jenis</option>
                                <option value="rumah_adat">Rumah Adat</option>
                                <option value="tempat_ibadah">Tempat Ibadah</option>
                                <option value="museum">Museum</option>
                                <option value="situs_budaya">Situs Budaya</option>
                                <option value="megalit">Megalit</option>
                                <option value="tempat_upacara">Tempat Upacara</option>
                                <option value="area_publik">Area Publik</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="text-center">
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="clearAllFilters()">
                                <i class="fa fa-refresh me-1"></i>Reset Filter
                            </button>
                        </div>
                    </div>

                    <!-- Location List -->
                    <div class="filter-card p-4 wow fadeInUp" data-wow-delay="1.2s">
                        <h5 class="mb-3">
                            <i class="fa fa-map-marker me-2" style="color: #F2E3BB;"></i>
                            Daftar Lokasi (<span id="location-count">{{ $locations->count() }}</span>)
                        </h5>
                        
                        <div id="location-list" style="max-height: 400px; overflow-y: auto;">
                            <div class="text-center p-4">
                                <i class="fa fa-map-alt fa-2x text-muted mb-2"></i>
                                <p class="text-muted">Memuat data lokasi...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section class="bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h3 class="wow fadeInUp">Tips Navigasi Peta</h3>
                    <p class="wow fadeInUp" data-wow-delay=".2s">Manfaatkan fitur-fitur peta untuk pengalaman eksplorasi yang optimal</p>
                    
                    <div class="row g-4 mt-4">
                        <div class="col-md-4 wow fadeInUp" data-wow-delay=".3s">
                            <div class="p-4">
                                <i class="fa fa-mouse-pointer fa-2x mb-3 id-color-2"></i>
                                <h5>Klik Marker</h5>
                                <p class="small">Klik marker di peta untuk melihat informasi detail lokasi dan foto</p>
                            </div>
                        </div>
                        
                        <div class="col-md-4 wow fadeInUp" data-wow-delay=".5s">
                            <div class="p-4">
                                <i class="fa fa-satellite fa-2x mb-3 id-color-2"></i>
                                <h5>Ganti Jenis Peta</h5>
                                <p class="small">Pilih antara tampilan satelit, jalan, atau medan untuk perspektif berbeda</p>
                            </div>
                        </div>
                        
                        <div class="col-md-4 wow fadeInUp" data-wow-delay=".7s">
                            <div class="p-4">
                                <i class="fa fa-list fa-2x mb-3 id-color-2"></i>
                                <h5>Klik Daftar</h5>
                                <p class="small">Klik item di daftar lokasi untuk langsung fokus ke lokasi tersebut di peta</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" 
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" 
            crossorigin=""></script>
    
    <script>
        let map, markers = [], allLocations = [], filteredLocations = [];
        let searchTimeout;
        let currentLayer = 'satellite';
        let layerControls = {};
        
        // Konfigurasi warna untuk marker
        const markerColors = {
            'rumah_adat': '#8B4513',
            'tempat_ibadah': '#FFD700',
            'museum': '#4169E1',
            'situs_budaya': '#DC143C',
            'megalit': '#696969',
            'tempat_upacara': '#FF6347',
            'area_publik': '#32CD32',
            'lainnya': '#9932CC'
        };

        // Inisialisasi peta
        function initMap() {
            map = L.map('map').setView([-8.7832, 120.9419], 15);
            
            // Layer definitions
            layerControls = {
                satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    attribution: '© Esri, Maxar, Earthstar Geographics'
                }),
                street: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }),
                terrain: L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenTopoMap contributors'
                })
            };
            
            // Add default satellite layer
            layerControls.satellite.addTo(map);
            
            // Setup layer control events
            setupLayerControls();
            
            loadLocations();
        }

        // Setup layer control buttons
        function setupLayerControls() {
            document.querySelectorAll('.layer-btn').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const layerType = this.dataset.layer;
                    
                    // Remove active class from all buttons
                    document.querySelectorAll('.layer-btn').forEach(b => b.classList.remove('active'));
                    
                    // Add active class to clicked button
                    this.classList.add('active');
                    
                    // Remove current layer
                    if (layerControls[currentLayer]) {
                        map.removeLayer(layerControls[currentLayer]);
                    }
                    
                    // Add new layer
                    if (layerControls[layerType]) {
                        layerControls[layerType].addTo(map);
                        currentLayer = layerType;
                    }
                });
            });
        }

        // Muat lokasi dari server
        function loadLocations() {
            fetch('/api/frontend/peta2d/locations')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        allLocations = data.data;
                        filteredLocations = allLocations;
                        displayAll();
                    }
                })
                .catch(error => {
                    console.error('Error loading locations:', error);
                });
        }

        // Tampilkan semua data
        function displayAll() {
            displayMarkers();
            displayLocationList();
            createLegend();
            updateLocationCount();
        }

        // Tampilkan marker di peta
        function displayMarkers() {
            markers.forEach(marker => map.removeLayer(marker));
            markers = [];

            filteredLocations.forEach(location => {
                if (location.latitude && location.longitude) {
                    const marker = createMarker(location);
                    markers.push(marker);
                    marker.addTo(map);
                }
            });

            if (markers.length > 0) {
                const group = new L.featureGroup(markers);
                map.fitBounds(group.getBounds().pad(0.1));
            }
        }

        // Buat marker
        function createMarker(location) {
            const color = markerColors[location.jenis_lokasi] || '#9932CC';
            const icon = getLocationIcon(location.jenis_lokasi);
            
            const markerIcon = L.divIcon({
                html: `<div style="background: ${color}; border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border: 3px solid #fff; box-shadow: 0 3px 10px rgba(0,0,0,0.3);">
                    <i class="${icon}" style="color: #fff; font-size: 14px;"></i>
                </div>`,
                iconSize: [30, 30],
                iconAnchor: [15, 15],
                className: 'custom-marker'
            });
            
            const marker = L.marker([location.latitude, location.longitude], { icon: markerIcon });
            
            const photoHtml = location.foto ? 
                `<img src="/storage/${location.foto}" style="width: 100%; max-width: 250px; height: 150px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;">` : '';
            
            const popupContent = `
                <div style="text-align: center; min-width: 250px;">
                    ${photoHtml}
                    <h5 class="mb-2">${location.nama_lokasi}</h5>
                    <span class="badge location-type-badge" style="background: ${color}; color: white;">
                        <i class="${icon} me-1"></i>${getLocationLabel(location.jenis_lokasi)}
                    </span>
                    <p class="text-muted small mt-2 mb-3">${location.alamat || 'Alamat tidak tersedia'}</p>
                    ${location.deskripsi ? `<p class="small mb-3">${location.deskripsi.substring(0, 100)}...</p>` : ''}
                    <a href="/peta-budaya/${location.id}" class="btn btn-primary btn-sm">
                        <i class="fa fa-eye me-1"></i>Lihat Detail
                    </a>
                </div>
            `;
            
            marker.bindPopup(popupContent, {
                maxWidth: 300,
                className: 'custom-popup'
            });
            
            return marker;
        }

        // Tampilkan daftar lokasi
        function displayLocationList() {
            const container = document.getElementById('location-list');
            
            if (filteredLocations.length === 0) {
                container.innerHTML = `
                    <div class="text-center p-4">
                        <i class="fa fa-map-marker fa-2x text-muted mb-2"></i>
                        <p class="text-muted">Tidak ada lokasi ditemukan</p>
                    </div>
                `;
                return;
            }

            const listHtml = filteredLocations.map(location => {
                const photoHtml = location.foto ? 
                    `<img src="/storage/${location.foto}" class="location-image me-3">` : 
                    `<div class="location-image me-3 d-flex align-items-center justify-content-center bg-light">
                        <i class="${getLocationIcon(location.jenis_lokasi)} text-muted"></i>
                    </div>`;
                
                return `
                    <div class="location-card" onclick="focusLocation(${location.id})">
                        <div class="d-flex align-items-start">
                            ${photoHtml}
                            <div class="flex-grow-1">
                                <h6 class="mb-1">${location.nama_lokasi}</h6>
                                <span class="location-type-badge" style="background: ${markerColors[location.jenis_lokasi]}; color: white;">
                                    <i class="${getLocationIcon(location.jenis_lokasi)} me-1"></i>
                                    ${getLocationLabel(location.jenis_lokasi)}
                                </span>
                                <p class="text-muted small mt-2 mb-2">${location.alamat || 'Alamat tidak tersedia'}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Klik untuk fokus di peta</small>
                                    <a href="/peta-budaya/${location.id}" class="btn btn-outline-primary btn-sm" onclick="event.stopPropagation()">
                                        <i class="fa fa-eye"></i> Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            container.innerHTML = listHtml;
        }

        // Buat legend
        function createLegend() {
            const container = document.getElementById('legend-container');
            const types = [...new Set(allLocations.map(loc => loc.jenis_lokasi))];
            
            let legendHtml = `<button type="button" class="legend-item active" style="background: #6c757d;" onclick="filterByType('')">
                <i class="fa fa-eye me-1"></i>Semua
            </button>`;
            
            types.forEach(type => {
                const color = markerColors[type];
                legendHtml += `
                    <button type="button" class="legend-item" style="background: ${color};" onclick="filterByType('${type}')">
                        <i class="${getLocationIcon(type)} me-1"></i>${getLocationLabel(type)}
                    </button>
                `;
            });

            container.innerHTML = legendHtml;
        }

        // Focus ke lokasi
        function focusLocation(locationId) {
            const location = allLocations.find(loc => loc.id == locationId);
            if (location) {
                map.setView([location.latitude, location.longitude], 17);
                markers.forEach(marker => {
                    if (marker.getLatLng().lat == location.latitude && marker.getLatLng().lng == location.longitude) {
                        marker.openPopup();
                    }
                });
            }
        }

        // Filter berdasarkan jenis
        function filterByType(type) {
            document.getElementById('filter-type').value = type;
            applyFilters();
            
            document.querySelectorAll('.legend-item').forEach(item => item.classList.remove('active'));
            event.target.classList.add('active');
        }

        // Apply semua filter
        function applyFilters() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const typeFilter = document.getElementById('filter-type').value;

            filteredLocations = allLocations.filter(location => {
                const matchesSearch = location.nama_lokasi.toLowerCase().includes(searchTerm) ||
                                    (location.alamat && location.alamat.toLowerCase().includes(searchTerm)) ||
                                    (location.deskripsi && location.deskripsi.toLowerCase().includes(searchTerm));
                const matchesType = !typeFilter || location.jenis_lokasi === typeFilter;

                return matchesSearch && matchesType;
            });

            displayMarkers();
            displayLocationList();
            updateLocationCount();
            hideSearchResults();
        }

        // Update counter
        function updateLocationCount() {
            document.getElementById('location-count').textContent = filteredLocations.length;
        }

        // Search dengan dropdown results
        function handleSearch() {
            clearTimeout(searchTimeout);
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            
            if (searchTerm.length < 2) {
                hideSearchResults();
                applyFilters();
                return;
            }

            searchTimeout = setTimeout(() => {
                const results = allLocations.filter(location =>
                    location.nama_lokasi.toLowerCase().includes(searchTerm) ||
                    (location.alamat && location.alamat.toLowerCase().includes(searchTerm)) ||
                    (location.deskripsi && location.deskripsi.toLowerCase().includes(searchTerm))
                ).slice(0, 5);

                showSearchResults(results);
            }, 300);
        }

        // Tampilkan hasil search
        function showSearchResults(results) {
            const container = document.getElementById('search-results');
            
            if (results.length === 0) {
                container.style.display = 'none';
                return;
            }

            const resultsHtml = results.map(location => `
                <div class="search-item" onclick="selectSearchResult(${location.id})">
                    <div class="d-flex align-items-center">
                        <i class="${getLocationIcon(location.jenis_lokasi)} me-2" style="color: ${markerColors[location.jenis_lokasi]};"></i>
                        <div>
                            <div class="fw-bold">${location.nama_lokasi}</div>
                            <small class="text-muted">${location.alamat || 'Alamat tidak tersedia'}</small>
                        </div>
                    </div>
                </div>
            `).join('');

            container.innerHTML = resultsHtml;
            container.style.display = 'block';
        }

        // Pilih hasil search
        function selectSearchResult(locationId) {
            const location = allLocations.find(loc => loc.id == locationId);
            if (location) {
                document.getElementById('search-input').value = location.nama_lokasi;
                hideSearchResults();
                focusLocation(locationId);
            }
        }

        // Sembunyikan hasil search
        function hideSearchResults() {
            document.getElementById('search-results').style.display = 'none';
        }

        // Reset semua filter
        function clearAllFilters() {
            document.getElementById('search-input').value = '';
            document.getElementById('filter-type').value = '';
            filteredLocations = allLocations;
            displayAll();
            
            document.querySelectorAll('.legend-item').forEach(item => item.classList.remove('active'));
            document.querySelector('.legend-item[onclick="filterByType(\'\')"]').classList.add('active');
        }

        // Reset view peta
        function resetMapView() {
            map.setView([-8.7832, 120.9419], 15);
            if (markers.length > 0) {
                const group = new L.featureGroup(markers);
                map.fitBounds(group.getBounds().pad(0.1));
            }
        }

        // Toggle fullscreen
        function toggleFullscreen() {
            const mapContainer = document.getElementById('map');
            if (!document.fullscreenElement) {
                mapContainer.requestFullscreen().then(() => {
                    setTimeout(() => map.invalidateSize(), 500);
                }).catch(err => {
                    console.log('Fullscreen not supported');
                });
            } else {
                document.exitFullscreen().then(() => {
                    setTimeout(() => map.invalidateSize(), 500);
                });
            }
        }

        // Helper functions
        function getLocationIcon(type) {
            const icons = {
                'rumah_adat': 'fa fa-home',
                'tempat_ibadah': 'fa fa-star',
                'museum': 'fa fa-university',
                'situs_budaya': 'fa fa-landmark',
                'megalit': 'fa fa-monument',
                'tempat_upacara': 'fa fa-flag',
                'area_publik': 'fa fa-map-marker',
                'lainnya': 'fa fa-map-pin'
            };
            return icons[type] || 'fa fa-map-marker';
        }

        function getLocationLabel(type) {
            const labels = {
                'rumah_adat': 'Rumah Adat',
                'tempat_ibadah': 'Tempat Ibadah',
                'museum': 'Museum',
                'situs_budaya': 'Situs Budaya',
                'megalit': 'Megalit',
                'tempat_upacara': 'Tempat Upacara',
                'area_publik': 'Area Publik',
                'lainnya': 'Lainnya'
            };
            return labels[type] || type;
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            initMap();

            // Search events
            document.getElementById('search-input').addEventListener('input', handleSearch);
            document.getElementById('filter-type').addEventListener('change', applyFilters);

            // Hide search results when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.search-container')) {
                    hideSearchResults();
                }
            });

            // Handle fullscreen change
            document.addEventListener('fullscreenchange', function() {
                setTimeout(() => map.invalidateSize(), 500);
            });

            // Prevent unwanted ripple effects
            document.addEventListener('click', function(e) {
                // Remove any ripple wave elements that might appear
                setTimeout(() => {
                    const ripples = document.querySelectorAll('.ripple-wave');
                    ripples.forEach(ripple => ripple.remove());
                }, 100);
            });
        });
    </script>
@endpush