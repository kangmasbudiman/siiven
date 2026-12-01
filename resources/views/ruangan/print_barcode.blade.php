@extends('_layouts.dashboard')
@section('title', 'Print Barcode Ruangan')

@section('nav')
    <div class="col-sm-8">
        <div class="page-header float-right">
            <div class="page-title">
                <ol class="breadcrumb text-right">
                    <li><a href="{{ route('home') }}">Dashboard</a></li>
                    <li><a href="{{ route('ruangan.index') }}">Ruangan</a></li>
                    <li class="active">Print Barcode</li>
                </ol>
            </div>
        </div>
    </div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fa fa-qrcode mr-2"></i>Label Barcode Ruangan</h4>
            <button type="button" class="btn btn-light btn-sm" onclick="window.print()">
                <i class="fa fa-print mr-1"></i>Print
            </button>
        </div>
        <div class="card-body text-center">
            <div class="d-inline-block border p-4 bg-white" id="label-area" style="max-width:360px;">
                <div class="text-center mb-2">
                    <img src="{{ asset('logo.png') }}" alt="Logo RS" style="height:56px; width:auto; margin-bottom:4px;">
                    <div><strong>{{ strtoupper(site('nama_toko')) }}</strong></div>
                    <div class="small text-muted">Inventaris Ruangan</div>
                </div>

                @php
                    $appUrl = config('app.url', '');
                    $isLocal = empty($appUrl) || stripos($appUrl, 'localhost') !== false || strpos($appUrl, '127.0.0.1') !== false;
                    $base = $isLocal ? request()->getSchemeAndHttpHost() : rtrim($appUrl, '/');
                    $urlPublik = $base . '/public/ruangan/scan?code=' . urlencode($ruangan->kode_ruangan);
                    $qr = DNS2D::getBarcodePNG($urlPublik, 'QRCODE', 6, 6);
                @endphp

                <div class="qr-frame-single mb-3">
                    <img src="data:image/png;base64,{{ $qr }}" style="width:180px; height:180px;" alt="QR Ruangan">
                    <div class="mt-1"><i class="fa fa-list mr-1"></i><strong>SCAN INVENTARIS</strong></div>
                    <div class="small text-muted">Scan untuk lihat daftar inventaris ruangan</div>
                </div>

                <div class="mt-2">
                    <div class="small text-muted">Kode Ruangan</div>
                    <strong style="font-size:15px;">{{ $ruangan->kode_ruangan }}</strong>
                </div>

                <hr class="my-2">

                <div class="text-left small">
                    <div><strong>{{ $ruangan->nama_ruangan }}</strong></div>
                    <div>Gedung: {{ $ruangan->gedung ?? '-' }} / Lantai: {{ $ruangan->lantai ?? '-' }}</div>
                    <div>Jenis: {{ $ruangan->jenis_ruangan ?? '-' }}</div>
                    <div>Penanggung Jawab: {{ $ruangan->penanggung_jawab ?? '-' }}</div>
                </div>
            </div>

            <hr class="my-4">

            <div class="alert alert-info text-left no-print">
                <strong><i class="fa fa-info-circle mr-1"></i>Petunjuk:</strong>
                <ol class="mb-0 mt-1">
                    <li>Cetak label ini dan tempel di pintu/area ruangan.</li>
                    <li>Scan QR dengan HP untuk melihat daftar inventaris ruangan ini.</li>
                    <li>Set "Margins: None" dan "Scale: 100%" saat print.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<style>
    .qr-frame-single {
        border: 2px solid #333;
        border-radius: 12px;
        padding: 14px 12px 10px;
        background: #fff;
        display: inline-block;
    }
    @@media print {
        body * { visibility: hidden; }
        #label-area, #label-area * { visibility: visible; }
        #label-area { position: absolute; top: 0; left: 0; width: 100%; border: none !important; padding: 8mm !important; }
        .card-header, .btn, .alert, .no-print { display: none !important; }
        .qr-frame-single {
            border: 1.5px solid #000 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>
@endsection
