@extends('_layouts.dashboard')
@section('title', 'Cetak Barcode Semua Ruangan')

@section('nav')
    <div class="col-sm-8">
        <div class="page-header float-right">
            <div class="page-title">
                <ol class="breadcrumb text-right">
                    <li><a href="{{ route('home') }}">Dashboard</a></li>
                    <li><a href="{{ route('ruangan.index') }}">Ruangan</a></li>
                    <li class="active">Cetak Barcode Semua</li>
                </ol>
            </div>
        </div>
    </div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fa fa-qrcode mr-2"></i>Cetak Barcode Semua Ruangan</h4>
            <button type="button" class="btn btn-light btn-sm" onclick="window.print()">
                <i class="fa fa-print mr-1"></i>Print Semua
            </button>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('ruangan.barcode.batch') }}" class="row mb-3 align-items-end no-print">
                <div class="col-md-4 mb-2">
                    <label class="small mb-1 d-block">Filter Gedung</label>
                    <select name="gedung" class="form-control form-control-sm">
                        <option value="">-- Semua Gedung --</option>
                        @foreach($gedungs as $g)
                            <option value="{{ $g }}" {{ request('gedung') == $g ? 'selected' : '' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small mb-1 d-block">Status</label>
                    <select name="is_active" class="form-control form-control-sm">
                        <option value="">-- Semua --</option>
                        <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter mr-1"></i>Filter</button>
                    <a href="{{ route('ruangan.barcode.batch') }}" class="btn btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="alert alert-info py-2 small no-print">
                <i class="fa fa-info-circle mr-1"></i>
                Total: <strong>{{ $ruangans->count() }}</strong> ruangan. Scan QR dengan HP untuk membuka daftar inventaris ruangan.
            </div>

            <div id="batch-area">
                @if($ruangans->isEmpty())
                    <div class="text-center text-muted py-5">Tidak ada ruangan untuk filter ini.</div>
                @else
                    <div class="row">
                        @foreach($ruangans as $ruangan)
                            @php
                                $base = rtrim(request()->getSchemeAndHttpHost(), '/');
                                $urlPublik = $base . '/public/ruangan/scan?code=' . urlencode($ruangan->kode_ruangan);
                                $qr = DNS2D::getBarcodePNG($urlPublik, 'QRCODE', 5, 5);
                            @endphp
                            <div class="col-12 col-sm-6 col-md-4 mb-3">
                                <div class="border p-3 bg-white text-center label-box" style="page-break-inside: avoid;">
                                    <img src="{{ asset('logo.png') }}" alt="Logo RS" style="height:40px; width:auto; margin-bottom:4px;">
                                    <div class="small font-weight-bold text-uppercase mb-1">{{ site('nama_toko') }}</div>
                                    <div class="small text-muted mb-2">Inventaris Ruangan</div>

                                    <div class="qr-frame mb-2">
                                        <img src="data:image/png;base64,{{ $qr }}" style="width:120px; height:120px;" alt="QR Ruangan">
                                        <div style="font-size:9px;" class="text-muted mt-1 font-weight-bold"><i class="fa fa-list mr-1"></i>SCAN INVENTARIS</div>
                                    </div>

                                    <div style="font-size:12px;" class="font-weight-bold">{{ $ruangan->kode_ruangan }}</div>
                                    <div style="font-size:12px;" class="font-weight-bold">{{ \Illuminate\Support\Str::limit($ruangan->nama_ruangan, 34) }}</div>
                                    <div style="font-size:10px;" class="text-muted">{{ $ruangan->gedung ?? '-' }} / Lt. {{ $ruangan->lantai ?? '-' }}</div>
                                    <div style="font-size:10px;" class="text-muted">PJ: {{ \Illuminate\Support\Str::limit($ruangan->penanggung_jawab ?? '-', 28) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .qr-frame {
        border: 1.5px solid #333;
        border-radius: 8px;
        padding: 8px 6px 4px;
        background: #fff;
        display: inline-block;
    }
    .label-box {
        border: 2px solid #0d47a1 !important;
        border-radius: 10px;
    }
    @@media print {
        body * { visibility: hidden; }
        #batch-area, #batch-area * { visibility: visible; }
        #batch-area { position: absolute; top: 0; left: 0; width: 100%; }
        .card-header, .btn, .alert, form, .no-print { display: none !important; }
        .label-box { border: 1.5px solid #0d47a1 !important; page-break-inside: avoid; }
        .qr-frame { border: 1px solid #000 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
@endsection
