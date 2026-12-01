@extends('_layouts.app')

@section('title', 'Laporan Barang - Laporan Data Barang Ruangan')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fa fa-file-alt me-2"></i>
                            Laporan Stok Barang
                        </h5>

                        <div class="btn-group">
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="collapse"
                                data-bs-target="#filterLaporan">
                                <i class="fa fa-filter me-1"></i> Filter
                            </button>

                            <a href="{{ route('laporan.pdf') }}" class="btn btn-outline-danger btn-sm">
                                <i class="fa fa-file-pdf me-1"></i> PDF
                            </a>

                            <a href="{{ route('laporan.excel') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
                                class="btn btn-outline-success btn-sm">
                                <i class="fa fa-file-excel me-1"></i> Excel
                            </a>
                        </div>
                    </div>
                    <div id="filterLaporan" class="collapse mb-3">
                        <div class="card card-body">

                            <form method="GET" action="{{ route('laporan.pdf') }}">
                                <div class="row g-2">

                                    <div class="col-md-3">
                                        <select name="ruangan_id" class="form-control">
                                            <option value="">Semua Ruangan</option>
                                            @foreach ($ruangans as $ruangan)
                                                <option value="{{ $ruangan->id }}"
                                                    {{ request('ruangan_id') == $ruangan->id ? 'selected' : '' }}>
                                                    {{ $ruangan->nama_ruangan }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <select name="barang_id" class="form-control">
                                            <option value="">Semua Barang</option>
                                            @foreach ($barangs as $barang)
                                                <option value="{{ $barang->id }}"
                                                    {{ request('barang_id') == $barang->id ? 'selected' : '' }}>
                                                    {{ $barang->nama_barang }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <select name="kondisi_id" class="form-control">
                                            <option value="">Semua Kondisi</option>
                                            @foreach ($kondisis as $kondisi)
                                                <option value="{{ $kondisi->id }}"
                                                    {{ request('kondisi_id') == $kondisi->id ? 'selected' : '' }}>
                                                    {{ $kondisi->nama_kondisi }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3 text-end">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fa fa-search me-1"></i> Tampilkan
                                        </button>
                                    </div>

                                </div>
                            </form>

                        </div>
                    </div>
                    <div class="card-body">

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Tutup"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <table id="ruangan-table" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Ruangan</th>
                                    <th>Nama Barang</th>
                                    <th>Nomor Inventaris</th>
                                     <th>Tanggal Pembelian</th>
                                    <th>Tanggal Penerimaan</th>
                                   
                                    <th>Nomor Seri</th>
                                    <th>Kondisi Barang</th>
                                    <th>Kategori Barang</th>
                                    <th>Jumlah</th>
                                    <th>Harga</th>
                                    <th>Satuan</th>
                                    <th>Keterangan</th>

                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($inventaris as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->ruangan->nama_ruangan }}</td>
                                    
                                        <td>{{ $item->barang->nama_barang }}</td>
                                            <td>{{ $item->nomorInventaris }}</td>
                                        <td>{{ $item->tanggalPembelian }}</td>
                                        <td>{{ $item->tanggalPenerimaan }}</td>
                                        <td>{{ $item->nomorSeri }}</td>
                                        <td>{{ $item->kondisi->nama_kondisi }}</td>
                                        <td>{{ $item->barang->kategori->nama_kategori }}</td>
                                        <td>{{ $item->jumlah }}</td>
                                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                        <td>{{ $item->barang->satuan }}</td>
                                        <td>{{ $item->keterangan }}</td>

                                        <td class="text-center">
                                            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#editLaporanModal" data-id="{{ $item->id }}"
                                                data-nama-barang="{{ $item->barang->nama_barang }}"
                                                data-nama-ruangan="{{ $item->ruangan->nama_ruangan }}"
                                                data-nomor-inventaris="{{ $item->nomorInventaris }}"
                                                data-tanggal-pembelian="{{ $item->tanggalPembelian }}"
                                                data-tanggal-penerimaan="{{ $item->tanggalPenerimaan }}"
                                                data-nomor-seri="{{ $item->nomorSeri }}"
                                                data-kondisi-id="{{ $item->kondisi_id }}"
                                                data-jumlah="{{ $item->jumlah }}" data-harga="{{ $item->harga }}"
                                                data-keterangan="{{ $item->keterangan }}"
                                                title="Edit data inventaris"
                                                aria-label="Edit data inventaris {{ $item->barang->nama_barang }}">
                                                <i class="fas fa-edit" aria-hidden="true"></i>
                                            </button>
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

    <!-- Modal Edit Data Inventaris -->
    <div class="modal fade" id="editLaporanModal" tabindex="-1" aria-labelledby="editLaporanModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="editLaporanForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editLaporanModalLabel">Edit Data Inventaris</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted mb-3" id="editLaporanInfo"></p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="edit_nomor_inventaris" class="form-label">Nomor Inventaris</label>
                                <input type="text" class="form-control" id="edit_nomor_inventaris"
                                    name="nomorInventaris">
                            </div>
                            <div class="col-md-6">
                                <label for="edit_nomor_seri" class="form-label">Nomor Seri</label>
                                <input type="text" class="form-control" id="edit_nomor_seri" name="nomorSeri">
                            </div>
                            <div class="col-md-6">
                                <label for="edit_tanggal_pembelian" class="form-label">Tanggal Pembelian</label>
                                <input type="date" class="form-control" id="edit_tanggal_pembelian"
                                    name="tanggalPembelian">
                            </div>
                            <div class="col-md-6">
                                <label for="edit_tanggal_penerimaan" class="form-label">Tanggal Penerimaan</label>
                                <input type="date" class="form-control" id="edit_tanggal_penerimaan"
                                    name="tanggalPenerimaan">
                            </div>
                            <div class="col-md-4">
                                <label for="edit_kondisi_id" class="form-label">Kondisi Barang</label>
                                <select class="form-control" id="edit_kondisi_id" name="kondisi_id">
                                    @foreach ($kondisis as $kondisi)
                                        <option value="{{ $kondisi->id }}">{{ $kondisi->nama_kondisi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="edit_jumlah" class="form-label">Jumlah (unit)</label>
                                <input type="number" class="form-control" id="edit_jumlah" name="jumlah" min="1" max="1"
                                    required readonly>
                                <small class="text-muted">1 baris = 1 unit fisik.</small>
                            </div>
                            <div class="col-md-4">
                                <label for="edit_harga" class="form-label">Harga</label>
                                <input type="number" class="form-control" id="edit_harga" name="harga" min="0"
                                    step="1">
                            </div>
                            <div class="col-12">
                                <label for="edit_keterangan" class="form-label">Keterangan</label>
                                <textarea class="form-control" id="edit_keterangan" name="keterangan"
                                    rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            try {
                var table = $('#ruangan-table').DataTable({
                    // Fitur dasar
                    paging: true, // Pagination
                    searching: true, // Search box
                    ordering: true, // Sorting
                    info: true, // Show info
                    responsive: true, // Responsive
                    autoWidth: false, // Auto width

                    // Basic configuration
                    pageLength: 10, // Cuma 5 data per halaman untuk testing
                    lengthChange: true, // Show length change dropdown
                    lengthMenu: [5, 10, 25, 50], // Length menu options

                    // Simple language
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                        infoFiltered: "(disaring dari _MAX_ total data)",
                        paginate: {
                            first: "Pertama",
                            last: "Terakhir",
                            next: "Selanjutnya",
                            previous: "Sebelumnya"
                        }
                    },

                    // Simple DOM layout
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                        '<"row"<"col-sm-12"tr>>' +
                        '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
                });
            } catch (error) {
                console.error('Gagal inisialisasi DataTables:', error);
            }
        });

        const laporanUpdateUrl = '{{ url('/laporan') }}';

        $('#editLaporanModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const modal = $(this);

            modal.find('#editLaporanInfo').text(
                button.data('nama-ruangan') + ' / ' + button.data('nama-barang')
            );
            modal.find('#edit_nomor_inventaris').val(button.data('nomor-inventaris') || '');
            modal.find('#edit_nomor_seri').val(button.data('nomor-seri') || '');
            modal.find('#edit_tanggal_pembelian').val(button.data('tanggal-pembelian') || '');
            modal.find('#edit_tanggal_penerimaan').val(button.data('tanggal-penerimaan') || '');
            modal.find('#edit_kondisi_id').val(button.data('kondisi-id') || '');
            modal.find('#edit_jumlah').val(button.data('jumlah') ?? 0);
            modal.find('#edit_harga').val(button.data('harga') ?? 0);
            modal.find('#edit_keterangan').val(button.data('keterangan') || '');
            modal.find('#editLaporanForm').attr('action', laporanUpdateUrl + '/' + button.data('id'));
        });
    </script>
@endpush
