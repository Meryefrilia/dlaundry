@extends('layouts.app')

@section('header_title')
    <div class="d-flex justify-content-between align-items-center w-100">
        <h4 class="fw-bold m-0" style="color: #0d47a1;">Dashboard Owner</h4>
    </div>
@endsection

@section('content')
<div class="container-fluid p-0">
    
    <div class="row g-3 mb-4">
        {{-- TOTAL PELANGGAN --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted fw-bold d-block mb-1">TOTAL PELANGGAN</small>
                            <h2 class="fw-bold mb-0" style="color: #0d47a1;">{{ $totalPelanggan }}</h2>
                        </div>
                        {{-- Update: Mengubah rounded-3 menjadi rounded-circle dan menambah d-flex center --}}
                        <div class="bg-primary bg-opacity-10 d-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px;">
                            <i class="bi bi-people-fill text-primary fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL TRANSAKSI --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted fw-bold d-block mb-1">TOTAL TRANSAKSI</small>
                            <h2 class="fw-bold mb-0" style="color: #0d47a1;">{{ $totalTransaksi }}</h2>
                        </div>
                        {{-- Update: Mengubah rounded-3 menjadi rounded-circle dan menambah d-flex center --}}
                        <div class="bg-info bg-opacity-10 d-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px;">
                            <i class="bi bi-cart-check-fill text-info fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL PENDAPATAN --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted fw-bold d-block mb-1">TOTAL PENDAPATAN</small>
                            <h3 class="fw-bold mb-0 text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                        </div>
                        {{-- Update: Mengubah rounded-3 menjadi rounded-circle dan menambah d-flex center --}}
                        <div class="bg-success bg-opacity-10 d-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px;">
                            <i class="bi bi-wallet2 text-success fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Statistik Penjualan --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold text-secondary m-0">Statistik Penjualan</h5>
                    <small class="text-muted">7 Hari Terakhir</small>
                </div>
                <div style="height: 300px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Aktivitas Terakhir --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 h-100">
                <h5 class="fw-bold text-secondary mb-4">Aktivitas Terakhir</h5>
                <div class="list-group list-group-flush">
                    @foreach($transaksiTerbaru as $t)
                    <div class="list-group-item px-0 py-3 border-0 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-0 text-capitalize">{{ $t->nama_pelanggan }}</h6>
                                <small class="text-muted">{{ $t->jenis_layanan }}</small>
                            </div>
                            <div class="text-end">
                                <p class="fw-bold text-primary mb-0">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</p>
                                <span class="badge rounded-pill {{ $t->pembayaran == 'Lunas' ? 'bg-success' : 'bg-danger' }}" style="font-size: 0.7rem;">{{ $t->pembayaran }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(13, 71, 161, 0.2)');
    gradient.addColorStop(1, 'rgba(13, 71, 161, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($grafik['label']) !!},
            datasets: [{
                data: {!! json_encode($grafik['data']) !!},
                borderColor: '#0d47a1',
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                borderWidth: 3,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#0d47a1',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f5f5f5', drawBorder: false },
                    ticks: {
                        color: '#9e9e9e',
                        callback: value => 'Rp ' + value.toLocaleString()
                    }
                },
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { color: '#9e9e9e' }
                }
            }
        }
    });
</script>
@endsection