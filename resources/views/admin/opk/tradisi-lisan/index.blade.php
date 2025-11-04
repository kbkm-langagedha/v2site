@extends('admin.layout.master')

@section('content')
    <div class="row">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="fw-bold">Tradisi Lisan</h4>
            @can('create admin/opk/tradisi-lisan')
                <a href="{{ route('opk.tradisi-lisan.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Tradisi Lisan
                </a>
            @endcan
        </div>

        <div class="table-responsive mt-4">
            <table class="table table-bordered dataTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Author</th>
                        <th>Status</th>
                        <th>View</th>
                        <th>Tanggal Publish</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>

    @push('js')
        <script>
            $(function() {
                var table = $('.dataTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('opk.tradisi-lisan.index') }}",
                    columns: [
                        {
                            data: 'id',
                            name: 'id',
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },
                        {
                            data: 'judul',
                            name: 'judul'
                        },
                        {
                            data: 'author',
                            name: 'author'
                        },
                        {
                            data: 'status',
                            name: 'status',
                            render: function(data) {
                                return `<span class="badge ${data === 'Aktif' ? 'bg-success' : 'bg-warning'}">${data}</span>`;
                            }
                        },
                        {
                            data: 'view_count',
                            name: 'view_count'
                        },
                        {
                            data: 'published_at',
                            name: 'published_at'
                        },
                        {
                            data: 'created_at',
                            name: 'created_at'
                        },
                        {
                            data: 'id',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row) {
                                console.log('ID:', data);
                                let actions = '<div class="d-flex gap-1">';
                                
                                let showBaseUrl = "{{ url('admin/opk/tradisi-lisan') }}/";
                                let showUrl = showBaseUrl + data;
                                console.log('Show URL:', showUrl);
                                actions += `
                                    <a href="${showUrl}" class="btn btn-info btn-sm me-1" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>`;
                                
                                @can('update admin/opk/tradisi-lisan')
                                let editBaseUrl = "{{ url('admin/opk/tradisi-lisan') }}/";
                                let editUrl = editBaseUrl + data + '/edit';
                                console.log('Edit URL:', editUrl);
                                actions += `
                                    <a href="${editUrl}" class="btn btn-warning btn-sm me-1" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>`;
                                @endcan

                                @can('delete admin/opk/tradisi-lisan')
                                let destroyBaseUrl = "{{ url('admin/opk/tradisi-lisan') }}/";
                                let destroyUrl = destroyBaseUrl + data;
                                console.log('Destroy URL:', destroyUrl);
                                actions += `
                                    <form action="${destroyUrl}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus tradisi lisan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>`;
                                @endcan
                                
                                actions += '</div>';
                                return actions;
                            }
                        }
                    ]
                });
            });
        </script>
    @endpush
@endsection