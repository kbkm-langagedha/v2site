@extends('admin.layout.master')

@push('css')
    <link rel="stylesheet" href="{{ asset('vendor/chart.js/Chart.min.css') }}">
    <style>
        .stats-card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .stats-card:hover {
            transform: translateY(-5px);
        }
        .activity-item {
            border-left: 3px solid #e9ecef;
            padding-left: 1rem;
            margin-bottom: 1rem;
        }
        .activity-item.success { border-left-color: #28a745; }
        .activity-item.info { border-left-color: #17a2b8; }
        .activity-item.warning { border-left-color: #ffc107; }
        .activity-item.danger { border-left-color: #dc3545; }
        .activity-item.primary { border-left-color: #007bff; }
        .activity-item.secondary { border-left-color: #6c757d; }
        
        .welcome-card {
            background: linear-gradient(135deg, #007bff 0%, #6090de 100%);
            color: white;
            border: none;
        }

        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .table-modul-populer {
            font-size: 0.9rem;
        }
        .table-modul-populer th,
        .table-modul-populer td {
            vertical-align: middle;
        }
        .table-modul-populer .title-column {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
@endpush

@section('content')
    <div class="content-wrapper">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card welcome-card">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h3 class="mb-2">Selamat Datang, {{ Auth::user()->name }}!</h3>
                                <p class="mb-0 opacity-75">Dashboard Budaya Langagedha - Kelola konten dan data budaya dengan mudah</p>
                            </div>
                            <div class="col-md-4 text-end">
                                <div class="d-flex justify-content-end">
                                    <div class="text-center me-3">
                                        <div class="h4 mb-0">{{ date('d') }}</div>
                                        <small>{{ date('M Y') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2">Total Artikel</h6>
                                <h3 class="mb-0">{{ $stats['total_artikel'] }}</h3>
                                <small class="text-success">{{ $stats['artikel_aktif'] }} Aktif</small>
                            </div>
                            <div class="align-self-center">
                                <i class="ti-file text-primary" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2">Kalender Ritual</h6>
                                <h3 class="mb-0">{{ $stats['total_ritual'] }}</h3>
                                <small class="text-success">{{ $stats['ritual_aktif'] }} Aktif</small>
                            </div>
                            <div class="align-self-center">
                                <i class="ti-calendar text-info" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2">Modul Pembelajaran</h6>
                                <h3 class="mb-0">{{ $stats['total_modul'] }}</h3>
                                <small class="text-success">{{ $stats['modul_aktif'] }} Aktif</small>
                            </div>
                            <div class="align-self-center">
                                <i class="ti-book text-warning" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-muted mb-2">Pesan Kontak</h6>
                                <h3 class="mb-0">{{ $stats['total_kontak'] }}</h3>
                                <small class="text-danger">{{ $stats['kontak_belum_dibaca'] }} Belum dibaca</small>
                            </div>
                            <div class="align-self-center">
                                <i class="ti-email text-danger" style="font-size: 2rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row mb-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Artikel per Bulan (6 Bulan Terakhir)</h5>
                    </div>
                    <div class="card-body">
                        <div style="position: relative; height: 300px;">
                            <canvas id="artikelChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Status Modul</h5>
                    </div>
                    <div class="card-body">
                        <div style="position: relative; height: 300px;">
                            <canvas id="modulChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activities and Popular Modules -->
        <div class="row mb-4">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Aktivitas Terbaru</h5>
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        @if($activityLogs && count($activityLogs) > 0)
                            @foreach($activityLogs as $activity)
                                <div class="activity-item {{ $activity['color'] }}">
                                    <div class="d-flex">
                                        <div class="me-3">
                                            <i class="{{ $activity['icon'] }} text-{{ $activity['color'] }}"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-1">
                                                <strong>{{ $activity['user'] }}</strong> 
                                                <br><span class="text-muted">{{ $activity['action'] }}</span>
                                            </p>
                                            <small class="text-muted">{{ $activity['time'] }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted text-center">Belum ada aktivitas terbaru</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Modul Populer</h5>
                        <a href="{{ route('modul-pembelajaran.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-modul-populer mb-0">
                                <thead>
                                    <tr>
                                        <th class="title-column">Judul</th>
                                        <th>Dilihat</th>
                                        <th>Tgl Publikasi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($modulPopuler && $modulPopuler->count() > 0)
                                        @foreach($modulPopuler as $modul)
                                            <tr>
                                                <td class="title-column">{{ Str::limit($modul->title, 30) }}</td>
                                                <td>{{ $modul->view }}</td>
                                                <td>{{ $modul->formatted_published_at ?? 'N/A' }}</td>
                                                <td>
                                                    <a href="{{ route('modul-pembelajaran.show', $modul->id) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="ti-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="4" class="text-muted text-center">Tidak ada modul populer saat ini</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Contacts -->
        @if($kontakTerbaru && $kontakTerbaru->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Pesan Kontak Terbaru (Belum Dibaca)</h5>
                        <a href="{{ route('data-contact.index') }}" class="btn btn-sm btn-outline-danger">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Pesan</th>
                                        <th>Waktu</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kontakTerbaru as $kontak)
                                        <tr>
                                            <td>{{ $kontak->name }}</td>
                                            <td>{{ $kontak->email }}</td>
                                            <td>{{ Str::limit($kontak->message, 50) }}</td>
                                            <td>{{ $kontak->created_at->diffForHumans() }}</td>
                                            <td>
                                                <a href="{{ route('data-contact.index') }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="ti-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
@endsection

@push('js')
    <script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>
    <script>
        // Chart untuk Artikel per Bulan
        const artikelCtx = document.getElementById('artikelChart').getContext('2d');
        new Chart(artikelCtx, {
            type: 'line',
            data: {
                labels: @json($artikelChart['labels']),
                datasets: [{
                    label: 'Artikel',
                    data: @json($artikelChart['data']),
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.1,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        // Chart untuk Status Modul
        const modulCtx = document.getElementById('modulChart').getContext('2d');
        new Chart(modulCtx, {
            type: 'doughnut',
            data: {
                labels: @json($modulChart['labels']),
                datasets: [{
                    data: @json($modulChart['data']),
                    backgroundColor: @json($modulChart['colors']),
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
    </script>
@endpush
