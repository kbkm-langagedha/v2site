@extends('admin.layout.master')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="">
                <div class="card-header">
                    <h5 class="card-title">Edit Tradisi Lisan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('opk.tradisi-lisan.update', $tradisiLisan->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul"
                                name="judul" value="{{ old('judul', $tradisiLisan->judul) }}" required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="ringkasan" class="form-label">Ringkasan</label>
                            <textarea class="form-control @error('ringkasan') is-invalid @enderror" id="ringkasan" name="ringkasan" rows="3">{{ old('ringkasan', $tradisiLisan->ringkasan) }}</textarea>
                            @error('ringkasan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="konten" class="form-label">Konten</label>
                            <textarea class="form-control @error('konten') is-invalid @enderror" id="konten" name="konten" rows="10">{{ old('konten', $tradisiLisan->konten) }}</textarea>
                            @error('konten')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar</label>
                            @if($tradisiLisan->gambar)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $tradisiLisan->gambar) }}" alt="Current Image" 
                                         class="img-thumbnail" style="max-height: 150px;">
                                    <small class="d-block text-muted">Gambar saat ini</small>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar"
                                name="gambar">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar</small>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="meta_keywords" class="form-label">Meta Keywords</label>
                            <input type="text" class="form-control @error('meta_keywords') is-invalid @enderror"
                                id="meta_keywords" name="meta_keywords" value="{{ old('meta_keywords', $tradisiLisan->meta_keywords) }}"
                                placeholder="Contoh: tradisi lisan, cerita rakyat, dongeng">
                            <small class="text-muted">Pisahkan keyword dengan koma (,)</small>
                            @error('meta_keywords')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="published_at" class="form-label">Tanggal Publish</label>
                            <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror"
                                id="published_at" name="published_at" 
                                value="{{ old('published_at', $tradisiLisan->published_at ? $tradisiLisan->published_at->format('Y-m-d\TH:i') : '') }}">
                            @error('published_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status Tradisi Lisan</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" id="is_active_1" name="is_active"
                                    value="1" {{ old('is_active', $tradisiLisan->is_active) == '1' ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active_1">
                                    Active
                                </label>
                                <small class="d-block text-muted ms-4">
                                    Tradisi Lisan akan langsung dipublikasikan dan dapat dilihat oleh pengunjung website sesuai
                                    tanggal publish yang ditentukan.
                                </small>
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="radio" id="is_active_0" name="is_active"
                                    value="0" {{ old('is_active', $tradisiLisan->is_active) == '0' ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active_0">
                                    Draft
                                </label>
                                <small class="d-block text-muted ms-4">
                                    Tradisi Lisan disimpan sebagai draft dan tidak akan ditampilkan di website hingga status
                                    diubah menjadi Active.
                                </small>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('opk.tradisi-lisan.index') }}" class="btn btn-secondary me-2">Kembali</a>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <script>
            ClassicEditor
                .create(document.querySelector('#konten'))
                .catch(error => {
                    console.error(error);
                });
        </script>
    @endpush
@endsection