@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 p-4">
    <h3 class="text-primary fw-bold mb-4">Rekap Penjualan Owner</h3>

    {{-- Filter Form --}}
   <form action="{{ route('laundry.laporan') }}" method="GET" class="row g-3 mb-4">
    <div class="col-md-3">
        <label class="form-label fw-bold small text-muted text-uppercase">Dari Tanggal</label>
        <input type="date" name="tgl_awal" class="form-control" value="{{ request('tgl_awal') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold small text-muted text-uppercase">Sampai Tanggal</label>
        <input type="date" name="tgl_akhir" class="form-control" value="{{ request('tgl_akhir') }}">
    </div>
    
    <!-- Semua tombol dikumpulkan di sini agar berdampingan -->
    <div class="col-md-6 d-flex align-items-end gap-2">
        <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-filter"></i> Filter
        </button>
        
        <a href="{{ route('laundry.laporan') }}" class="btn btn-secondary px-4">
            Reset
        </a>
        
        <!-- Tombol Cetak dipindah ke sini -->
        <a href="{{ route('laundry.cetak', request()->all()) }}" class="btn btn-dark shadow-sm px-4" target="_blank">
            <i class="fas fa-print"></i> Cetak PDF
        </a>
        <a href="{{ route('laundry.excel', request()->all()) }}" class="btn btn-success shadow-sm px-4">
        <i class="fas fa-file-excel"></i> Export Excel
    </a>
    </div>
</form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th width="50">No</th>
                    <th>Petugas Input</th> {{-- Kolom Nama & Waktu --}}
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Tgl Masuk</th>
                    <th>Tgl Selesai</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $no => $t)
                <tr class="text-center">
                    <td>{{ $no + 1 }}</td>
                    {{-- ISI KOLOM PETUGAS & WAKTU DETAIL --}}
                  <td>
    <div class="d-flex flex-column align-items-center">
        {{-- Nama Pegawai --}}
        <span class="fw-bold text-dark"><i class="fas fa-user-circle me-1"></i> {{ $t->user->name ?? 'Admin' }}</span>
        
        {{-- Waktu Input Bahasa Indonesia --}}
        <small class="text-muted" style="font-size: 0.75rem;">
            @php
                // Set bahasa ke Indonesia khusus untuk baris ini
                \Carbon\Carbon::setLocale('id');
            @endphp
            {{ \Carbon\Carbon::parse($t->created_at)->translatedFormat('l, d/m/Y H:i') }} WIB
        </small>
    </div>
</td>
                    <td><span class="badge bg-secondary">TRX-{{ $t->id }}</span></td>
                    <td class="text-start fw-bold text-capitalize">{{ $t->nama_pelanggan }}</td>
                    <td>{{ $t->tgl_masuk ? \Carbon\Carbon::parse($t->tgl_masuk)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $t->tgl_selesai ? \Carbon\Carbon::parse($t->tgl_selesai)->format('d/m/Y') : '-' }}</td>
                    <td class="text-primary fw-bold text-end">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $t->status == 'Selesai' ? 'bg-success' : 'bg-warning' }}">
                            {{ $t->status }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $t->pembayaran == 'Lunas' ? 'bg-info' : 'bg-danger' }}">
                            {{ $t->pembayaran }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted italic p-4">Tidak ada data transaksi pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>

            @if($transaksi->count() > 0)
            <tfoot class="table-light">
                <tr>
                    <td colspan="6" class="text-end fw-bold text-dark">Total Pendapatan :</td>
                    <td colspan="3" class="text-start fw-bold text-primary" style="font-size: 1.1rem;">
                        Rp {{ number_format($transaksi->sum('total_harga'), 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>

    {{-- Note Box --}}
    <div class="mt-4 d-flex justify-content-end">
        <div class="p-2 border border-primary-subtle" style="width: 320px; border-radius: 8px; background-color: #f8fbff;">
            <small class="fw-bold text-primary">Note:</small><br>
            <small class="text-muted">Kolom "Petugas Input" mencatat nama pegawai yang melayani transaksi beserta waktu (hari/jam) saat data disimpan.</small>
        </div>
    </div>
</div>
@endsection