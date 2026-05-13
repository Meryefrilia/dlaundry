@extends('layouts.app')

@section('content')
<div class="card shadow-sm border-0 p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="text-primary fw-bold">Data Transaksi Laundry</h3>
    </div>

    <div class="table-responsive">
       <table class="table table-bordered align-middle">
            <thead class="table-primary text-center">
                <tr class="text-center">
                    <th width="50">No</th>
                    <th>Kode</th>
                    <th>Nama Pelanggan</th>
                    <th>Jenis Layanan</th>
                    <th>Berat (kg)</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th>Waktu Input</th> {{-- Kolom Baru --}}
                    <th>Kasir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi as $no => $t)
                <tr class="text-center">
                    <td>{{ $no + 1 }}</td>
                    <td><span class="badge bg-secondary">TRX-{{ $t->id }}</span></td>
                    <td class="text-start fw-bold text-capitalize">{{ $t->nama_pelanggan }}</td>
                    <td>{{ $t->jenis_layanan }}</td>
                    <td>{{ $t->berat }} kg</td>
                    <td class="text-primary fw-bold">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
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
                    {{-- ISI KOLOM WAKTU INPUT --}}
                    <td>
                        @php
                            \Carbon\Carbon::setLocale('id');
                        @endphp
                        <div class="d-flex flex-column align-items-center">
                            <span class="fw-bold text-dark" style="font-size: 0.85rem;">
                                {{ \Carbon\Carbon::parse($t->created_at)->translatedFormat('l, d/m/Y') }}
                            </span>
                            <small class="text-muted" style="font-size: 0.75rem;">
                                Pukul {{ \Carbon\Carbon::parse($t->created_at)->format('H:i') }} WIB
                            </small>
                        </div>
                    </td>
                    <td class="text-secondary">
                        <i class="fas fa-user-circle me-1"></i> {{ $t->user->name ?? 'Sistem' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Tambahan Note agar persis desain laporan --}}
<div class="mt-3 d-flex justify-content-end">
    <div class="p-2 border border-secondary-subtle" style="width: 320px; border-radius: 10px; background-color: #fcfcfc;">
        <small class="fw-bold text-primary">Note:</small><br>
        <small class="text-muted italic">Kolom "Waktu Input" mencatat Hari, Tanggal, dan Jam saat transaksi disimpan ke sistem.</small>
    </div>
</div>
@endsection