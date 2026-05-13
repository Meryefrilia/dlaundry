<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk D'Laundry - {{ $transaksi->nama_pelanggan }}</title>
    <style>
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            background-color: #f0f4f8;
            margin: 0; padding: 20px;
            display: flex; justify-content: center;
        }

        .struk-card {
            width: 450px;
            background: #fff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .header {
            background-color: #007bff;
            color: white;
            padding: 25px 15px;
            text-align: center;
        }

        .header h1 { margin: 0; font-size: 26px; font-weight: 800; letter-spacing: 2px; }
        .header p { margin: 5px 0 0; font-size: 12px; line-height: 1.4; opacity: 0.9; }

        .content { padding: 25px; }

        .meta-info {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .pelanggan-info {
            font-size: 16px;
            margin-bottom: 5px;
        }

        /* Styling baru untuk Tanggal Masuk & Selesai */
        .dates-info {
            font-size: 13px;
            color: #444;
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .divider {
            border-top: 1px dashed #bbb;
            margin: 15px 0;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 5px;
        }

        .service-name {
            font-weight: 700;
            font-size: 16px;
            color: #111;
        }

        .price-value {
            font-weight: 700;
            font-size: 16px;
            color: #111;
        }

        .service-detail {
            font-size: 12px;
            color: #666;
            display: block;
            margin-top: 2px;
        }

        .label-blue {
            font-size: 11px;
            text-transform: uppercase;
            color: #007bff;
            font-weight: 800;
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .total-box {
            background-color: #007bff;
            color: white;
            padding: 15px 20px;
            border-radius: 6px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0 10px 0;
        }

        .total-label { font-size: 18px; font-weight: 800; }
        .total-amount { font-size: 22px; font-weight: 800; }

        .footer-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-top: 15px;
        }

        .status-badge {
            border: 2px solid #333;
            padding: 3px 12px;
            font-weight: 800;
            font-size: 12px;
        }

        .sk-section {
            margin-top: 25px;
            font-size: 11px;
            color: #555;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 6px;
            line-height: 1.5;
            border: 1px solid #eee;
        }

        .sk-title { font-weight: 800; margin-bottom: 5px; display: block; color: #333; }

        @media print {
            body { background: none; padding: 0; }
            .struk-card { box-shadow: none; border: none; width: 100%; }
            .header, .total-box { background-color: #007bff !important; -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="struk-card">
        <div class="header">
            <h1>D'LAUNDRY</h1>
            <p>
                Jl. Jaksa Agung R. Soeprapto<br>
                (Simpang Pasar Padang Selasa) Bukit Besar<br>
                Kota Palembang | HP: 0853-8472-3300
            </p>
        </div>

        <div class="content">
            <div class="meta-info">
                <span>Waktu Cetak: {{ date('d/m/Y H:i') }}</span>
                <span style="color: #007bff;">#TRX-{{ $transaksi->id }}</span>
            </div>
            
            <div class="pelanggan-info">
                Pelanggan: <strong>{{ $transaksi->nama_pelanggan }}</strong>
            </div>

            <div class="dates-info">
    Tgl. Masuk: {{ $transaksi->tgl_masuk ? \Carbon\Carbon::parse($transaksi->tgl_masuk)->format('d/m/Y') : $transaksi->created_at->format('d/m/Y') }}<br>
    Tgl. Selesai: <strong>{{ $transaksi->tgl_selesai ? \Carbon\Carbon::parse($transaksi->tgl_selesai)->format('d/m/Y') : '-' }}</strong>
</div>

            <div class="divider"></div>

            <div class="label-blue">
                <span>LAYANAN</span>
                <span>HARGA</span>
            </div>

            <div class="item-row">
                <span class="service-name">{{ $transaksi->jenis_layanan }}</span>
                <span class="price-value">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
            </div>
            <span class="service-detail">
                {{ $transaksi->berat }} Kg x Rp {{ number_format($transaksi->total_harga / $transaksi->berat, 0, ',', '.') }}
            </span>

            <div class="divider" style="margin-top: 20px;"></div>

            <div class="total-box">
                <span class="total-label">TOTAL</span>
                <span class="total-amount">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
            </div>

            <div class="footer-info">
                <span>Kasir: <strong>{{ $transaksi->user->name ?? auth()->user()->name }}</strong></span>
                <span class="status-badge">
                    {{ $transaksi->pembayaran == 'Lunas' ? 'LUNAS' : 'BELUM BAYAR' }}
                </span>
            </div>

            <div class="sk-section">
                <span class="sk-title">SYARAT & KETENTUAN:</span>
                1. Pengambilan barang harus disertai nota asli.<br>
                2. Barang yang tidak diambil dalam 1 bulan, resiko kehilangan bukan tanggung jawab kami.<br>
                3. Kami tidak bertanggung jawab atas luntur/kerusakan karena sifat kain.<br>
                4. Komplain hanya dilayani dalam 1x24 jam setelah barang diambil.
            </div>
            
            <p style="text-align: center; font-size: 11px; color: #888; margin-top: 25px;">-- Terima Kasih Telah Mencuci di D'Laundry --</p>
        </div>
    </div>

</body>
</html>