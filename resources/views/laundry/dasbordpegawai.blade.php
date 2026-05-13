@extends('layouts.app')

@section('header_title')
    <div class="d-flex justify-content-between align-items-center w-100">
        <h4 class="fw-bold m-0" style="color: #0d47a1; letter-spacing: 1px;">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard Kasir
        </h4>
    </div>
@endsection

@section('content')
<div class="container-fluid p-0">
    
    {{-- Row Kartu Statistik dengan Efek Melayang --}}
    <div class="row g-3 mb-4">
        {{-- Total Pelanggan --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted fw-bold d-block mb-1">TOTAL PELANGGAN</small>
                            <h2 class="fw-bold mb-0" style="color: #0d47a1;">{{ $totalPelanggan }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle shadow-sm">
                            <i class="bi bi-people-fill text-primary fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Transaksi --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted fw-bold d-block mb-1">TOTAL TRANSAKSI</small>
                            <h2 class="fw-bold mb-0" style="color: #0d47a1;">{{ $totalTransaksi }}</h2>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle shadow-sm">
                            <i class="bi bi-receipt-cutoff text-info fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pendapatan Lunas --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted fw-bold d-block mb-1 text-success">PENDAPATAN LUNAS</small>
                            <h3 class="fw-bold mb-0 text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle shadow-sm">
                            <i class="bi bi-wallet2 text-success fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Riwayat Aktivitas --}}
    <div class="card border-0 shadow-sm p-4 rounded-4" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center">
                <div class="bg-primary rounded-3 p-2 me-3 shadow-sm">
                    <i class="bi bi-clock-history text-white"></i>
                </div>
                <h5 class="fw-bold text-secondary m-0">Aktivitas Transaksi Terakhir</h5>
            </div>
            <a href="{{ route('laundry.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-4 fw-bold">
                Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        
 <div class="table-responsive">
    <table class="table table-bordered align-middle">
        {{-- Menghapus class border-0 pada th agar garis vertikal muncul sejajar --}}
        <thead class="table-primary text-center">
            <tr>
                <th class="text-muted small fw-bold ps-3">PELANGGAN</th>
                <th class="text-muted small fw-bold">LAYANAN</th>
                <th class="text-muted small fw-bold">BERAT</th>
                <th class="text-muted small fw-bold">TOTAL</th>
                <th class="text-muted small fw-bold pe-3">PEMBAYARAN</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksiTerbaru as $t)
            <tr style="transition: 0.3s;">
                <td class="ps-3 py-3">
                    <div class="fw-bold text-dark text-capitalize">{{ $t->nama_pelanggan }}</div>
                    <small class="text-muted px-2 py-0 bg-light rounded" style="font-size: 0.7rem; border: 1px solid #eee;">
                        ID: TRX-{{ $t->id }}
                    </small>
                </td>
                <td class="text-center"> {{-- Menambah text-center agar badge layanan di tengah --}}
                    <span class="badge bg-white text-dark border fw-normal shadow-sm px-3 py-2 rounded-pill">
                        <i class="bi bi-tag-fill text-primary me-1"></i> {{ $t->jenis_layanan }}
                    </span>
                </td>
                <td class="text-center text-secondary fw-medium">{{ $t->berat }} Kg</td>
                <td class="text-center fw-bold text-primary">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                <td class="text-center pe-3">
                    <span class="badge rounded-pill shadow-sm {{ $t->pembayaran == 'Lunas' ? 'bg-success' : 'bg-danger' }}" 
                          style="font-size: 0.75rem; padding: 8px 15px;">
                        {{ $t->pembayaran }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-5">
                    <div class="opacity-50">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        Belum ada transaksi hari ini.
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<style>
    /* Mengatur agar garis table-primary tidak terlalu kontras */
    .table-primary th {
        border-color: #dee2e6 !important;
    }
    
    /* Hover effect yang lebih halus tanpa merusak layout */
    .table tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.02) !important;
    }
</style>
@endsection