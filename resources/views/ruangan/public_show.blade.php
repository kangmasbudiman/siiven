<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="robots" content="noindex,nofollow">
    <title>Inventaris Ruangan - {{ $ruangan->nama_ruangan }}</title>
    <link rel="stylesheet" href="{{ asset('sufee-admin/vendors/bootstrap/dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('sufee-admin/vendors/font-awesome/css/font-awesome.min.css') }}">
    <style>
        body { background: #f4f7fa; min-height: 100vh; }
        .brand-bar { background: linear-gradient(135deg,#0d47a1,#1976d2); color:#fff; padding:14px 0; }
        .brand-bar h1 { font-size:1.25rem; margin:0; font-weight:600; }
        .content-card { max-width: 1100px; margin: 30px auto; border:0; border-radius:14px; box-shadow:0 8px 24px rgba(0,0,0,.06); overflow:hidden; }
        .stat-box { background:#f8fafc; border-radius:10px; padding:16px; text-align:center; }
        .stat-box .num { font-size:1.5rem; font-weight:700; color:#0d47a1; line-height:1; }
        .stat-box .lbl { font-size:.75rem; color:#64748b; text-transform:uppercase; letter-spacing:.04em; }
        .table td, .table th { vertical-align: middle; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="brand-bar">
    <div class="container d-flex align-items-center justify-content-between">
        <h1><i class="fa fa-hospital-o mr-2"></i>{{ site('nama_toko') }}</h1>
        <span class="small opacity-75">Inventaris Ruangan</span>
    </div>
</div>

<div class="container-fluid px-3">
    <div class="card content-card">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="mb-2">
                    <h2 class="h5 mb-0 text-primary font-weight-bold">
                        <i class="fa fa-building mr-2"></i>{{ $ruangan->nama_ruangan }}
                    </h2>
                    <div class="small text-muted">{{ $ruangan->kode_ruangan }} &middot; {{ $ruangan->gedung ?? '-' }} / Lantai {{ $ruangan->lantai ?? '-' }}</div>
                </div>
                <a href="{{ route('public.ruangan.scan') }}" class="btn btn-sm btn-outline-primary">
                    <i class="fa fa-qrcode mr-1"></i>Scan Ruangan Lain
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-6 col-md-3 mb-2">
                    <div class="stat-box">
                        <div class="num">{{ $totalUnit }}</div>
                        <div class="lbl">Total Unit</div>
                    </div>
                </div>
                <div class="col-6 col-md-3 mb-2">
                    <div class="stat-box">
                        <div class="num">{{ $inventaris->total() }}</div>
                        <div class="lbl">Item Tercatat</div>
                    </div>
                </div>
                <div class="col-12 col-md-6 mb-2">
                    <div class="stat-box text-left">
                        <div class="small text-muted">Penanggung Jawab</div>
                        <div class="font-weight-bold">{{ $ruangan->penanggung_jawab ?? '-' }}</div>
                        <div class="small text-muted">{{ $ruangan->jabatan ?? '' }}</div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th style="width:50px">No</th>
                            <th>Nomor Inventaris</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Kondisi</th>
                            <th>Merk/Type</th>
                            <th style="width:70px">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventaris as $item)
                            <tr>
                                <td>{{ $inventaris->firstItem() + $loop->index }}</td>
                                <td style="word-break:break-all">{{ $item->nomorInventaris ?? '-' }}</td>
                                <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                                <td>{{ $item->barang->kategori->nama_kategori ?? '-' }}</td>
                                <td>
                                    @php $k = $item->kondisi->nama_kondisi ?? '-'; @endphp
                                    <span class="badge {{ stripos($k, 'rusak') !== false ? 'badge-danger' : 'badge-success' }}">{{ $k }}</span>
                                </td>
                                <td>{{ trim(($item->merk ?? '') . ' / ' . ($item->type ?? ''), ' / ') ?: '-' }}</td>
                                <td class="text-center">{{ $item->jumlah }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada inventaris di ruangan ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $inventaris->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>

    <p class="text-center text-muted small mb-4">
        &copy; {{ date('Y') }} {{ site('nama_toko') }} &middot; Halaman ini bersifat read-only
    </p>
</div>

</body>
</html>
