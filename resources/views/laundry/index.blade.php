@extends('layouts.app')

@section('content')
{{-- CSS Khusus Halaman Transaksi --}}
<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.8) !important;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3) !important;
    }

    .btn-print-custom {
        background-color: #ffc107 !important;
        border-color: #ffc107 !important;
        color: white !important;
        transition: 0.3s;
    }
    
    .btn-print-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(255, 193, 7, 0.4);
    }
</style>

{{-- Bagian Statistik Utama --}}
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card glass-card shadow-sm p-3 border-start border-primary border-4 rounded-4">
            <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Transaksi Hari Ini</small>
            <h2 class="fw-bold text-primary mb-0">{{ $jumlahTransaksi }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card glass-card shadow-sm p-3 border-start border-warning border-4 rounded-4">
            <small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Proses Cuci</small>
            <h2 class="fw-bold text-warning mb-0">{{ $prosesCuci }}</h2>
        </div>
    </div>
</div>

{{-- Alert Sukses --}}
@if(session('success'))
    <div id="success-alert" class="alert alert-success alert-dismissible fade show shadow-sm rounded-3" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Kontainer Tabel --}}
<div class="card glass-card shadow-sm p-4 border-0 rounded-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <div class="bg-primary rounded-3 p-2 me-3 shadow-sm">
                <i class="bi bi-receipt text-white"></i>
            </div>
            <h5 class="fw-bold text-secondary mb-0">Data Transaksi Terbaru</h5>
        </div>
        
        <button type="button" class="btn btn-primary rounded-circle shadow-lg d-flex align-items-center justify-content-center" 
                data-bs-toggle="modal" data-bs-target="#modalTambah" style="width: 45px; height: 45px; transition: 0.3s;">
            <i class="bi bi-plus-lg fs-4"></i>
        </button>
    </div>

    <div class="table-responsive table-custom">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama</th>
                    <th>Tgl Masuk</th>
                    <th>Tgl Selesai</th>
                    <th>Layanan</th>
                    <th>Berat</th>
                    <th>Total</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Pembayaran</th>
                    @if(auth()->user()->role == 'owner')
                        <th>Kasir</th>
                    @endif
                    <th width="15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $no => $t)
                <tr>
                    <td class="text-center">{{ $no + 1 }}</td>
                    <td class="fw-bold text-capitalize text-dark">{{ $t->nama_pelanggan }}</td>
                    <td class="text-center"><small class="text-muted">{{ $t->tgl_masuk ? date('d/m/y', strtotime($t->tgl_masuk)) : '-' }}</small></td>
                    <td class="text-center"><small class="text-muted">{{ $t->tgl_selesai ? date('d/m/y', strtotime($t->tgl_selesai)) : '-' }}</small></td>
                    <td><span class="badge bg-light text-dark border fw-normal">{{ $t->jenis_layanan }}</span></td>
                    <td class="text-center"><span class="fw-medium">{{ $t->berat }}</span> 
                        @if(str_contains($t->jenis_layanan, 'Bedcover') || str_contains($t->jenis_layanan, 'Sepatu'))
                            pcs
                        @else
                            Kg
                        @endif
                    </td>
                    <td class="fw-bold text-primary">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <span class="badge rounded-pill {{ $t->status == 'Proses' ? 'bg-warning text-dark' : 'bg-success' }} px-3 py-2">
                            {{ $t->status }}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="badge rounded-pill {{ $t->pembayaran == 'Lunas' ? 'bg-info text-white' : 'bg-danger text-white' }} px-3 py-2">
                            {{ $t->pembayaran ?? 'Belum Lunas' }}
                        </span>
                    </td>
                    @if(auth()->user()->role == 'owner')
                        <td class="text-center">
                            <small class="fw-bold text-primary">{{ $t->user->name ?? 'Pegawai' }}</small>
                        </td>
                    @endif
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('laundry.struk', $t->id) }}" target="_blank" class="btn btn-sm btn-print-custom shadow-sm" title="Cetak Struk">
                                <i class="bi bi-printer"></i>
                            </a>

                            {{-- TOMBOL EDIT --}}
                            <button type="button" class="btn btn-sm btn-info text-white shadow-sm" 
                                    onclick="editTransaksi({{ json_encode($t) }})" title="Edit Transaksi">
                                <i class="bi bi-pencil-square"></i>
                            </button>

                            @if(($t->pembayaran ?? 'Belum Lunas') == 'Belum Lunas')
                                <button type="button" class="btn btn-sm btn-primary shadow-sm" 
                                        onclick="konfirmasiBayar('{{ $t->nama_pelanggan }}', '{{ route('laundry.bayar', $t->id) }}')" title="Lunasi">
                                    <i class="bi bi-cash"></i>
                                </button>
                            @endif

                            @if($t->status == 'Proses')
                                <button type="button" class="btn btn-sm btn-success shadow-sm" 
                                        onclick="konfirmasiSelesai('{{ $t->nama_pelanggan }}', '{{ route('laundry.update', $t->id) }}')" title="Selesaikan">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            @endif

                            <form action="{{ route('laundry.hapus', $t->id) }}" method="POST" id="form-hapus-{{ $t->id }}" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger shadow-sm" onclick="konfirmasiHapus('{{ $t->id }}', '{{ $t->nama_pelanggan }}')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->role == 'owner' ? '11' : '10' }}" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                        Belum ada transaksi hari ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL TAMBAH TRANSAKSI --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="modalTambahLabel"><i class="bi bi-plus-circle me-2"></i> Input Transaksi Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('laundry.tambah') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" class="form-control bg-light border-0 py-2 shadow-sm" placeholder="Contoh: Chika" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Estimasi Selesai</label>
                            <input type="date" name="tgl_selesai" id="tgl_selesai" class="form-control bg-light border-0 py-2 shadow-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Layanan</label>
                            <select name="jenis_layanan" id="jenis_layanan" class="form-select bg-light border-0 py-2 shadow-sm" required onchange="updateEstimasi()">
                                <option value="">-- Pilih Layanan --</option>
                                @if(isset($layanans))
                                    @foreach($layanans as $layanan)
                                        <option value="{{ $layanan['nama'] }}" 
                                                data-harga="{{ $layanan['harga'] }}"
                                                data-satuan="{{ $layanan['satuan'] }}"
                                                data-hari="{{ $layanan['estimasi_hari'] }}">
                                            {{ $layanan['nama'] }} - Rp {{ number_format($layanan['harga'], 0, ',', '.') }}/{{ $layanan['satuan'] }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="Cuci Kering">Cuci Kering (Rp 5.000/kg)</option>
                                    <option value="Cuci Setrika">Cuci Setrika (Rp 7.000/kg)</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary" id="label_berat">Jumlah (Kg)</label>
                            <input type="number" name="berat" id="berat" class="form-control bg-light border-0 py-2 shadow-sm" 
                                   step="1" placeholder="0" required oninput="hitungTotal()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Total Harga</label>
                            <input type="text" id="total_harga_text" class="form-control bg-light border-0 py-2 shadow-sm" readonly style="background:#e9ecef; font-weight:bold" value="Rp 0">
                            <input type="hidden" name="total_harga" id="total_harga_hidden" value="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 rounded-bottom-4">
                    <button type="button" class="btn btn-secondary px-4 fw-bold rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm rounded-pill">
                        <i class="bi bi-save me-1"></i> Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL EDIT TRANSAKSI --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-info text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="modalEditLabel"><i class="bi bi-pencil-square me-2"></i> Edit Transaksi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit" method="POST">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" id="edit_nama" class="form-control bg-light border-0 py-2 shadow-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Estimasi Selesai</label>
                            <input type="date" name="tgl_selesai" id="edit_tgl_selesai" class="form-control bg-light border-0 py-2 shadow-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Layanan</label>
                            <select name="jenis_layanan" id="edit_jenis_layanan" class="form-select bg-light border-0 py-2 shadow-sm" required onchange="updateEstimasiEdit()">
                                <option value="">-- Pilih Layanan --</option>
                                @if(isset($layanans))
                                    @foreach($layanans as $layanan)
                                        <option value="{{ $layanan['nama'] }}" 
                                                data-harga="{{ $layanan['harga'] }}"
                                                data-satuan="{{ $layanan['satuan'] }}"
                                                data-hari="{{ $layanan['estimasi_hari'] }}">
                                            {{ $layanan['nama'] }} - Rp {{ number_format($layanan['harga'], 0, ',', '.') }}/{{ $layanan['satuan'] }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary" id="edit_label_berat">Jumlah</label>
                            <input type="number" name="berat" id="edit_berat" class="form-control bg-light border-0 py-2 shadow-sm" required oninput="hitungTotalEdit()">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary">Total Harga</label>
                            <input type="text" id="edit_total_harga_text" class="form-control bg-light border-0 py-2 shadow-sm" readonly style="background:#e9ecef; font-weight:bold">
                            <input type="hidden" name="total_harga" id="edit_total_harga_hidden">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 rounded-bottom-4">
                    <button type="button" class="btn btn-secondary px-4 fw-bold rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info text-white px-4 fw-bold shadow-sm rounded-pill">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT VALIDASI --}}
<script>
    // --- FUNGSI UNTUK MODAL TAMBAH ---
    function hitungTotal() {
        let select = document.getElementById('jenis_layanan');
        let option = select.options[select.selectedIndex];
        let harga = parseFloat(option.getAttribute('data-harga')) || 0;
        let satuan = option.getAttribute('data-satuan') || 'kg';
        let berat = parseInt(document.getElementById('berat').value) || 0;
        document.getElementById('label_berat').innerHTML = `Jumlah (${satuan})`;
        let total = harga * berat;
        document.getElementById('total_harga_text').value = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('total_harga_hidden').value = total;
    }

    function updateEstimasi() {
        let select = document.getElementById('jenis_layanan');
        let option = select.options[select.selectedIndex];
        let estimasiHari = parseInt(option.getAttribute('data-hari')) || 2;
        let satuan = option.getAttribute('data-satuan') || 'kg';
        let beratInput = document.getElementById('berat');
        beratInput.value = '';
        document.getElementById('label_berat').innerHTML = `Jumlah (${satuan})`;
        if (select.value && estimasiHari > 0) {
            let tgl = new Date();
            tgl.setDate(tgl.getDate() + estimasiHari);
            let yyyy = tgl.getFullYear();
            let mm = String(tgl.getMonth() + 1).padStart(2, '0');
            let dd = String(tgl.getDate()).padStart(2, '0');
            document.getElementById('tgl_selesai').value = `${yyyy}-${mm}-${dd}`;
        }
        document.getElementById('total_harga_text').value = 'Rp 0';
        document.getElementById('total_harga_hidden').value = 0;
    }

    // --- FUNGSI UNTUK MODAL EDIT ---
    window.editTransaksi = function(data) {
        // Set URL Form Update (Asumsi route: laundry.edit_proses)
        document.getElementById('formEdit').action = "/laundry/update-data/" + data.id; 
        
        // Isi field input
        document.getElementById('edit_nama').value = data.nama_pelanggan;
        document.getElementById('edit_tgl_selesai').value = data.tgl_selesai;
        document.getElementById('edit_jenis_layanan').value = data.jenis_layanan;
        document.getElementById('edit_berat').value = data.berat;
        
        // Trigger hitung ulang untuk label dan total
        hitungTotalEdit();
        
        // Tampilkan Modal
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    }

    function hitungTotalEdit() {
        let select = document.getElementById('edit_jenis_layanan');
        let option = select.options[select.selectedIndex];
        let harga = parseFloat(option.getAttribute('data-harga')) || 0;
        let satuan = option.getAttribute('data-satuan') || 'kg';
        let berat = parseInt(document.getElementById('edit_berat').value) || 0;
        document.getElementById('edit_label_berat').innerHTML = `Jumlah (${satuan})`;
        let total = harga * berat;
        document.getElementById('edit_total_harga_text').value = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('edit_total_harga_hidden').value = total;
    }

    function updateEstimasiEdit() {
        let select = document.getElementById('edit_jenis_layanan');
        let option = select.options[select.selectedIndex];
        let estimasiHari = parseInt(option.getAttribute('data-hari')) || 0;
        if (estimasiHari > 0) {
            let tgl = new Date();
            tgl.setDate(tgl.getDate() + estimasiHari);
            document.getElementById('edit_tgl_selesai').value = tgl.toISOString().split('T')[0];
        }
        hitungTotalEdit();
    }

    // --- FUNGSI KONFIRMASI (SWEETALERT) ---
    window.konfirmasiSelesai = function(nama, url) {
        Swal.fire({
            title: 'Selesaikan Transaksi?',
            text: "Konfirmasi bahwa laundry untuk pelanggan " + nama + " telah selesai.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            confirmButtonText: 'Ya, Selesai!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            borderRadius: '20px'
        }).then((result) => { if (result.isConfirmed) window.location.href = url; })
    }

    window.konfirmasiBayar = function(nama, url) {
        Swal.fire({
            title: 'Lunasi Pembayaran?',
            text: "Konfirmasi pelunasan untuk pelanggan " + nama,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            confirmButtonText: 'Ya, Lunas!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            borderRadius: '20px'
        }).then((result) => { if (result.isConfirmed) window.location.href = url; })
    }

    window.konfirmasiHapus = function(id, nama) {
        Swal.fire({
            title: 'Hapus Data Transaksi?',
            text: "Data transaksi " + nama + " akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            borderRadius: '20px'
        }).then((result) => { if (result.isConfirmed) document.getElementById('form-hapus-' + id).submit(); })
    }

    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.getElementById('success-alert');
        if (alert) {
            setTimeout(function() {
                alert.style.transition = "opacity 0.8s ease";
                alert.style.opacity = "0";
                setTimeout(function() { alert.remove(); }, 800);
            }, 3000);
        }
    });
</script>
@endsection