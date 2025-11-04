@extends('admin.layout.master')

@push('css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" 
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" 
          crossorigin=""/>
    <style>
        #map {
            height: 450px;
            width: 100%;
            border-radius: 8px;
        }
        
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
        }
        
        .location-item {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .location-item:hover {
            background-color: #f8f9fa;
        }
        
        .location-item:last-child {
            border-bottom: none;
        }
        
        .location-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .legend-item {
            display: inline-block;
            padding: 5px 10px;
            margin: 2px;
            border-radius: 15px;
            font-size: 12px;
            color: white;
            cursor: pointer;
        }
        
        .legend-item.active {
            box-shadow: 0 0 0 2px #fff, 0 0 0 4px #007bff;
        }
        
        /* Custom scrollbar */
        #location-list::-webkit-scrollbar {
            width: 6px;
        }
        
        #location-list::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        #location-list::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        #location-list::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            #map {
                height: 350px;
            }
            
            #location-list {
                max-height: 250px !important;
            }
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold">{{ $title }}</h4>
                    <p class="text-muted mb-0">Kelola lokasi budaya di peta interaktif</p>
                </div>
                    <a href="{{ route('peta-budaya.create') }}" class="btn btn-primary">
                        <i class="ti-plus"></i> Tambah Lokasi
                    </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stats-card text-white">
                <div class="card-body text-center">
                    <h3 id="total-locations">0</h3>
                    <p class="mb-0">Total Lokasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card text-white">
                <div class="card-body text-center">
                    <h3 id="active-locations">0</h3>
                    <p class="mb-0">Lokasi Aktif</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card text-white">
                <div class="card-body text-center">
                    <h3 id="location-types">0</h3>
                    <p class="mb-0">Jenis Lokasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stats-card text-white">
                <div class="card-body text-center">
                    <h3 id="with-photos">0</h3>
                    <p class="mb-0">Dengan Foto</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Peta -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="ti-map me-2"></i>Peta Lokasi Budaya
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div id="map"></div>
                </div>
                <div class="card-footer">
                    <small class="text-muted">Filter berdasarkan jenis:</small>
                    <div id="legend-container" class="mt-2">
                        <!-- Legend akan dibuat oleh JavaScript -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="card col-lg-4">
            <!-- Filter -->
            <div class="mb-3">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Filter Jenis</label>
                        <select class="form-select" id="filter-type">
                            <option value="">Semua Jenis</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Status</label>
                        <select class="form-select" id="filter-status">
                            <option value="">Semua Status</option>
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Cari dan Daftar Lokasi -->
            <div class="">
                <div class="card-header">
                    <h6 class="mb-0">
                        <i class="ti-search me-2"></i>Cari & Daftar Lokasi (<span id="location-count">0</span>)
                    </h6>
                </div>
                <div class="card-body">
                    <input type="text" class="form-control mb-3" id="search-input" placeholder="Cari nama lokasi atau alamat...">
                    <div id="location-list" style="max-height: 300px; overflow-y: auto;">
                        <div class="text-center p-4">
                            <i class="ti-map-alt fa-2x text-muted mb-2"></i>
                            <p class="text-muted">Memuat data lokasi...</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center bg-light">
                    <small class="text-muted">Klik item untuk fokus di peta</small>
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
        let map, markers = [], allLocations = [], filteredLocations = [];
        
        // Konfigurasi warna untuk setiap jenis lokasi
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
            map = L.map('map').setView([-8.7832, 120.9419], 13);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
            
            loadLocations();
        }

        // Muat semua lokasi
        function loadLocations() {
            $.ajax({
                url: "{{ route('peta-budaya.index') }}",
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.data) {
                        allLocations = response.data;
                        filteredLocations = allLocations;
                        displayAll();
                    }
                },
                error: function(xhr) {
                    console.error('Error loading locations:', xhr);
                    showToast('error', 'Gagal memuat data lokasi');
                }
            });
        }

        // Tampilkan semua data
        function displayAll() {
            displayMarkers();
            displayLocationList();
            updateStats();
            createLegend();
            populateFilters();
        }

        // Tampilkan marker di peta
        function displayMarkers() {
            // Hapus marker lama
            markers.forEach(marker => map.removeLayer(marker));
            markers = [];

            // Tambah marker baru
            filteredLocations.forEach(location => {
                if (location.latitude && location.longitude) {
                    const marker = createMarker(location);
                    markers.push(marker);
                    marker.addTo(map);
                }
            });

            // Sesuaikan view peta
            if (markers.length > 0) {
                const group = new L.featureGroup(markers);
                map.fitBounds(group.getBounds().pad(0.1));
            }
        }

        // Buat marker untuk lokasi
        function createMarker(location) {
            const color = markerColors[location.jenis_lokasi] || '#9932CC';
            const icon = getLocationIcon(location.jenis_lokasi);
            
            const markerIcon = L.divIcon({
                html: `<div style="background: ${color}; border-radius: 50%; width: 25px; height: 25px; display: flex; align-items: center; justify-content: center; border: 2px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                    <i class="${icon}" style="color: #fff; font-size: 12px;"></i>
                </div>`,
                iconSize: [25, 25],
                iconAnchor: [12, 12],
                className: 'custom-marker'
            });
            
            const marker = L.marker([location.latitude, location.longitude], { icon: markerIcon });
            
            // Popup content
            const photoHtml = location.foto ? 
                `<img src="/storage/${location.foto}" style="width: 100%; max-width: 200px; height: 100px; object-fit: cover; border-radius: 4px; margin-bottom: 8px;">` : '';
            
            const popupContent = `
                <div style="text-align: center; min-width: 180px;">
                    ${photoHtml}
                    <h6 class="mb-2">${location.nama_lokasi}</h6>
                    <span class="badge" style="background: ${color}; color: white;">
                        ${getLocationLabel(location.jenis_lokasi)}
                    </span><br>
                    <small class="text-muted d-block my-2">${location.alamat || 'Alamat tidak tersedia'}</small>
                    <div class="btn-group btn-group-sm mt-2">
                        <a href="/admin/peta-budaya/${location.id}" class="btn btn-info btn-sm">
                            <i class="ti-eye"></i> Detail
                        </a>
                        <a href="/admin/peta-budaya/${location.id}/edit" class="btn btn-warning btn-sm">
                            <i class="ti-pencil"></i> Edit
                        </a>
                    </div>
                </div>
            `;
            
            marker.bindPopup(popupContent);
            return marker;
        }

        // Tampilkan daftar lokasi di sidebar
        function displayLocationList() {
            const container = document.getElementById('location-list');
            
            if (filteredLocations.length === 0) {
                container.innerHTML = `
                    <div class="text-center p-4">
                        <i class="ti-info-alt fa-2x text-muted mb-2"></i>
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
                    <div class="location-item" onclick="focusLocation(${location.id})">
                        <div class="d-flex align-items-center">
                            ${photoHtml}
                            <div class="flex-grow-1">
                                <h6 class="mb-1">${location.nama_lokasi}</h6>
                                <small class="text-muted">${getLocationLabel(location.jenis_lokasi)}</small>
                                <div class="mt-1">
                                    <span class="badge ${location.is_active == 1 ? 'bg-success' : 'bg-danger'} badge-sm">
                                        ${location.is_active == 1 ? 'Aktif' : 'Tidak Aktif'}
                                    </span>
                                </div>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <a href="/admin/peta-budaya/${location.id}" class="btn btn-outline-info btn-sm" onclick="event.stopPropagation()">
                                    <i class="ti-eye"></i>
                                </a>
                                <a href="/admin/peta-budaya/${location.id}/edit" class="btn btn-outline-warning btn-sm" onclick="event.stopPropagation()">
                                    <i class="ti-pencil"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            container.innerHTML = listHtml;
            document.getElementById('location-count').textContent = filteredLocations.length;
        }

        // Update statistik
        function updateStats() {
            const total = allLocations.length;
            const active = allLocations.filter(loc => loc.is_active == 1).length;
            const types = [...new Set(allLocations.map(loc => loc.jenis_lokasi))].length;
            const withPhotos = allLocations.filter(loc => loc.foto).length;

            document.getElementById('total-locations').textContent = total;
            document.getElementById('active-locations').textContent = active;
            document.getElementById('location-types').textContent = types;
            document.getElementById('with-photos').textContent = withPhotos;
        }

        // Buat legend
        function createLegend() {
            const container = document.getElementById('legend-container');
            const types = [...new Set(allLocations.map(loc => loc.jenis_lokasi))];
            
            let legendHtml = `<span class="legend-item active" style="background: #6c757d;" onclick="filterByType('')">Semua</span>`;
            
            types.forEach(type => {
                const color = markerColors[type];
                legendHtml += `
                    <span class="legend-item" style="background: ${color};" onclick="filterByType('${type}')">
                        ${getLocationLabel(type)}
                    </span>
                `;
            });

            container.innerHTML = legendHtml;
        }

        // Isi option filter
        function populateFilters() {
            const typeSelect = document.getElementById('filter-type');
            const types = [...new Set(allLocations.map(loc => loc.jenis_lokasi))];
            
            // Clear existing options except the first one
            typeSelect.innerHTML = '<option value="">Semua Jenis</option>';
            
            types.forEach(type => {
                const option = document.createElement('option');
                option.value = type;
                option.textContent = getLocationLabel(type);
                typeSelect.appendChild(option);
            });
        }

        // Filter berdasarkan jenis
        function filterByType(type) {
            filteredLocations = type ? allLocations.filter(loc => loc.jenis_lokasi === type) : allLocations;
            displayMarkers();
            displayLocationList();
            
            // Update legend active state
            document.querySelectorAll('.legend-item').forEach(item => item.classList.remove('active'));
            event.target.classList.add('active');
        }

        // Focus ke lokasi tertentu
        function focusLocation(locationId) {
            const location = allLocations.find(loc => loc.id == locationId);
            if (location) {
                map.setView([location.latitude, location.longitude], 16);
                // Buka popup marker
                markers.forEach(marker => {
                    if (marker.getLatLng().lat == location.latitude && marker.getLatLng().lng == location.longitude) {
                        marker.openPopup();
                    }
                });
            }
        }

        // Apply semua filter
        function applyFilters() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const typeFilter = document.getElementById('filter-type').value;
            const statusFilter = document.getElementById('filter-status').value;

            filteredLocations = allLocations.filter(location => {
                const matchesSearch = location.nama_lokasi.toLowerCase().includes(searchTerm) ||
                                    (location.alamat && location.alamat.toLowerCase().includes(searchTerm));
                const matchesType = !typeFilter || location.jenis_lokasi === typeFilter;
                const matchesStatus = statusFilter === '' || location.is_active == statusFilter;

                return matchesSearch && matchesType && matchesStatus;
            });

            displayMarkers();
            displayLocationList();
        }

        // Helper functions
        function getLocationIcon(type) {
            const icons = {
                'rumah_adat': 'ti-home',
                'tempat_ibadah': 'ti-star',
                'museum': 'ti-archive',
                'situs_budaya': 'ti-crown',
                'megalit': 'ti-layout-column3',
                'tempat_upacara': 'ti-flag',
                'area_publik': 'ti-location-pin',
                'lainnya': 'ti-map-alt'
            };
            return icons[type] || 'ti-location-pin';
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
        $(document).ready(function() {
            initMap();

            // Filter events
            $('#search-input').on('input', applyFilters);
            $('#filter-type').on('change', applyFilters);
            $('#filter-status').on('change', applyFilters);
        });
    </script>
@endpush