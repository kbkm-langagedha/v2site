@extends('admin.layout.master')

@section('content')
        <div class="row">
            <div class="col-md-12">
                <div class="">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Detail Tradisi Lisan</h5>
                        <a href="{{ route('opk.tradisi-lisan.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-12">
                                @if($tradisiLisan->gambar)
                                    <img src="{{ asset('storage/' . $tradisiLisan->gambar) }}" alt="{{ $tradisiLisan->judul }}" 
                                         class="img-fluid mb-3" style="max-height: 300px; object-fit: cover;">
                                @endif
                            </div>
                        </div>

                        <table class="table">
                            <tr>
                                <th width="200px">Judul</th>
                                <td>{{ $tradisiLisan->judul }}</td>
                            </tr>
                            <tr>
                                <th>Slug</th>
                                <td>{{ $tradisiLisan->slug }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge {{ $tradisiLisan->is_active ? 'bg-success' : 'bg-danger' }}">
                                        {{ $tradisiLisan->is_active ? 'Aktif' : 'Draft' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Tanggal Publish</th>
                                <td>{{ $tradisiLisan->published_at ? $tradisiLisan->published_at->format('d/m/Y H:i') : '-' }}</td>
                            </tr>
                            <tr>
                                <th>View Count</th>
                                <td>{{ $tradisiLisan->view_count }}</td>
                            </tr>
                            <tr>
                                <th>Meta Keywords</th>
                                <td>
                                    @php
                                        $keywords = json_decode($tradisiLisan->meta_keywords ?? '[]');
                                        $keywords = is_array($keywords) ? $keywords : [];
                                    @endphp
                                    @if(count($keywords) > 0)
                                        @foreach($keywords as $keyword)
                                            <span class="badge bg-secondary me-1">{{ $keyword }}</span>
                                        @endforeach
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Dibuat Oleh</th>
                                <td>{{ $tradisiLisan->creator ? $tradisiLisan->creator->name : '-' }}</td>
                            </tr>
                            <tr>
                                <th>Diupdate Oleh</th>
                                <td>{{ $tradisiLisan->updater ? $tradisiLisan->updater->name : '-' }}</td>
                            </tr>
                            <tr>
                                <th>Dibuat Pada</th>
                                <td>{{ $tradisiLisan->created_at->format('d/m/Y H:i') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Diupdate Pada</th>
                                <td>{{ $tradisiLisan->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>

                        <div class="mt-4">
                            <h6 class="fw-bold">Ringkasan:</h6>
                            <p>{{ $tradisiLisan->ringkasan ?: '-' }}</p>
                        </div>

                        <div class="mt-4">
                            <h6 class="fw-bold">Konten:</h6>
                            <div>{!! $tradisiLisan->konten !!}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection