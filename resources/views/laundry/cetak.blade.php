<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan D'Laundry</title>
    <style>
        /* Pengaturan umum untuk PDF dan Excel */
        body { 
            font-family: sans-serif; 
            font-size: 11px; 
            color: #000; 
            line-height: 1.4; 
        }
        
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
            border-bottom: 2px solid #000; 
            padding-bottom: 10px; 
        }

        .header h2 { 
            margin: 0; 
            text-transform: uppercase; 
            font-size: 18px; 
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
        }

        th { 
            background-color: #f2f2f2; 
            color: #000; 
            padding: 8px; 
            border: 1px solid #000; 
            text-transform: uppercase; 
            font-weight: bold;
        }

        td { 
            padding: 8px; 
            border: 1px solid #000; 
            text-align: center; 
            color: #000;
        }

        /* Menghilangkan format warna pada nominal dan badge */
        .text-black { color: #000 !important; }
        .fw-bold { font-weight: bold; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        
        .total-section { 
            background-color: #f2f2f2; 
            font-weight: bold; 
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN TRANSAKSI D'LAUNDRY</h2>
        <p>Jl. Jaksa Agung R. Soeprapto, Bukit Besar, Palembang<br>
        Dicetak pada: {{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->translatedFormat('d/m/Y H:i') }} WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="20%">Petugas Input</th>
                <th width="10%">Kode</th>
                <th>Pelanggan</th>
                <th width="10%">Tgl Masuk</th>
                <th width="10%">Tgl Selesai</th>
                <th width="15%">Total Harga</th>
                <th width="10%">Status</th>
                <th width="10%">Bayar</th>
            </tr>
        </thead>
        <tbody>
            @php $totalPendapatan = 0; @endphp
            @foreach($transaksi as $no => $t)
            @php $totalPendapatan += $t->total_harga; @endphp
            <tr>
                <td>{{ $no + 1 }}</td>
                <td>
                    <div class="fw-bold">{{ $t->user->name ?? 'Admin' }}</div>
                    <div style="font-size: 9px;">
                        @php \Carbon\Carbon::setLocale('id'); @endphp
                        {{ \Carbon\Carbon::parse($t->created_at)->translatedFormat('l, d/m/y H:i') }}
                    </div>
                </td>
                <td>TRX-{{ $t->id }}</td>
                <td class="text-left" style="text-transform: capitalize;">{{ $t->nama_pelanggan }}</td>
                <td>{{ $t->tgl_masuk ? \Carbon\Carbon::parse($t->tgl_masuk)->format('d/m/Y') : '-' }}</td>
                <td>{{ $t->tgl_selesai ? \Carbon\Carbon::parse($t->tgl_selesai)->format('d/m/Y') : '-' }}</td>
                <td class="fw-bold text-right">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                <td>{{ $t->status }}</td>
                <td>{{ $t->pembayaran }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-section">
                <td colspan="6" class="text-right">Total Pendapatan:</td>
                <td class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
