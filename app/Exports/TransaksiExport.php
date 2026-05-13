<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Contracts\View\View;
use App\Models\Transaksi;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class TransaksiExport implements FromView, WithEvents
{
    protected $tgl_awal;
    protected $tgl_akhir;

    public function __construct($tgl_awal = null, $tgl_akhir = null)
    {
        $this->tgl_awal = $tgl_awal;
        $this->tgl_akhir = $tgl_akhir;
    }

    public function view(): View
    {
        $query = Transaksi::with('user')->where('pembayaran', 'Lunas');
        
        if ($this->tgl_awal && $this->tgl_akhir) {
            $query->whereBetween('tgl_masuk', [$this->tgl_awal, $this->tgl_akhir]);
        }

        $transaksi = $query->latest()->get();
        
        return view('laundry.cetak', [
            'transaksi' => $transaksi,
            'is_excel' => true
        ]);
    }
public function registerEvents(): array
{
    return [
        AfterSheet::class => function(AfterSheet $event) {
            $sheet = $event->sheet->getDelegate();
            $highestRow = $sheet->getHighestRow();
            
            // 1. TETAP KUNCI SHEET
            $sheet->getProtection()->setPassword('dlaundry2026');
            $sheet->getProtection()->setSheet(true);

            // 2. TENGAHKAN JUDUL & ALAMAT (Baris 1-3)
            $sheet->mergeCells('A1:I1');
            $sheet->mergeCells('A2:I2');
            $sheet->mergeCells('A3:I3');
            $sheet->getStyle('A1:I3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

            // 3. SET LEBAR KOLOM OTOMATIS
            foreach(range('A','I') as $column) {
                $sheet->getColumnDimension($column)->setAutoSize(true);
            }

            // 4. STYLING TABEL: HILANGKAN BOLD PADA GARIS ATAS HEADER
            // Kita set semua border (termasuk baris 4) menjadi tipis (BORDER_THIN)
            $sheet->getStyle('A4:I' . $highestRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN, // Pakai garis tipis saja
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ]);

            // Set Tulisan Header (Baris 4) Tetap Bold Teksnya, Tapi Garisnya Tipis
            $sheet->getStyle('A4:I4')->getFont()->setBold(true);
            $sheet->getStyle('A4:I4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // 5. TOTAL PENDAPATAN (Baris Terakhir) - Rata Kanan Mepet Nominal
            $sheet->mergeCells('A' . $highestRow . ':F' . $highestRow);
            $sheet->getStyle('A' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('A' . $highestRow . ':I' . $highestRow)->getFont()->setBold(true);
        },
    ];
}
}