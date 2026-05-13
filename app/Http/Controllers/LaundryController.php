<?php

namespace App\Http\Controllers;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransaksiExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class LaundryController extends Controller {
    
    /**
     * Daftar layanan lengkap (hardcode, tidak pakai database)
     */
    private function getLayananList()
    {
        return [
            ['nama' => 'Cuci Kering (Reguler)', 'harga' => 5000, 'satuan' => 'Kg', 'estimasi_hari' => 2],
            ['nama' => 'Cuci Setrika (Reguler)', 'harga' => 7000, 'satuan' => 'Kg', 'estimasi_hari' => 2],
            ['nama' => 'Express (1 Hari)', 'harga' => 10000, 'satuan' => 'Kg', 'estimasi_hari' => 1],
            ['nama' => 'Kilat (6 Jam)', 'harga' => 15000, 'satuan' => 'Kg', 'estimasi_hari' => 1],
            ['nama' => 'Setrika Saja', 'harga' => 4000, 'satuan' => 'Kg', 'estimasi_hari' => 1],
            ['nama' => 'Bedcover / Selimut', 'harga' => 20000, 'satuan' => 'Pcs', 'estimasi_hari' => 3],
            ['nama' => 'Sepatu / Tas', 'harga' => 30000, 'satuan' => 'Pasang', 'estimasi_hari' => 2],
        ];
    }

    /**
     * Ambil harga berdasarkan nama layanan
     */
    private function getHargaByLayanan($namaLayanan)
    {
        foreach ($this->getLayananList() as $layanan) {
            if ($layanan['nama'] === $namaLayanan) {
                return $layanan['harga'];
            }
        }
        return 7000; // default harga
    }

    // DASHBOARD UTAMA
    public function index() {
        $jumlahTransaksi = Transaksi::whereDate('created_at', today())->count();
        $prosesCuci = Transaksi::where('status', 'Proses')->count();
        $transaksi = Transaksi::with('user')->latest()->get();
        $layanans = $this->getLayananList();
        
        return view('laundry.index', compact('jumlahTransaksi', 'prosesCuci', 'transaksi', 'layanans'));
    }

    public function ownerDashboard() {
        $totalPelanggan = Transaksi::distinct('nama_pelanggan')->count();
        $totalTransaksi = Transaksi::count();
        $totalPendapatan = Transaksi::where('pembayaran', 'Lunas')->sum('total_harga');
        
        $transaksiTerbaru = Transaksi::with('user')->latest()->take(5)->get();

        $grafik = [];
        Carbon::setLocale('id');
        
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = now()->subDays($i)->format('Y-m-d');
            $namaHari = now()->subDays($i)->translatedFormat('l'); 
            
            $totalHarian = Transaksi::whereDate('created_at', $tanggal)
                            ->where('pembayaran', 'Lunas')
                            ->sum('total_harga');

            $grafik['label'][] = $namaHari;
            $grafik['data'][] = $totalHarian;
        }

        return view('laundry.dasbordowner', compact(
            'totalPelanggan', 'totalTransaksi', 'totalPendapatan', 'transaksiTerbaru', 'grafik'
        ));
    }

    public function pegawaiDashboard() {
        $totalPelanggan = Transaksi::distinct('nama_pelanggan')->count();
        $totalTransaksi = Transaksi::count();
        $totalPendapatan = Transaksi::where('pembayaran', 'Lunas')->sum('total_harga');
        $transaksiTerbaru = Transaksi::with('user')->latest()->take(5)->get();

        return view('laundry.dasbordpegawai', compact('totalPelanggan', 'totalTransaksi', 'totalPendapatan', 'transaksiTerbaru'));
    }

    public function bayar($id) {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update(['pembayaran' => 'Lunas']);
        return back()->with('success', 'Pembayaran atas nama ' . $transaksi->nama_pelanggan . ' Berhasil Dilunasi!');
    }

    public function store(Request $request) {
        $request->validate([
            'nama_pelanggan' => 'required', 
            'jenis_layanan' => 'required', 
            'berat' => 'required|numeric|min:1',
            'tgl_selesai' => 'required|date',
        ]);

        $harga = $this->getHargaByLayanan($request->jenis_layanan);
        
        Transaksi::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'tgl_masuk'      => now(),
            'tgl_selesai'    => $request->tgl_selesai,
            'jenis_layanan'  => $request->jenis_layanan,
            'berat'          => $request->berat,
            'total_harga'    => $harga * $request->berat,
            'status'         => 'Proses',
            'pembayaran'     => 'Belum Lunas', 
            'user_id'        => auth()->id()    
        ]);

        return redirect()->route('laundry.index')->with('success', 'Transaksi berhasil disimpan!');
    }

    // METHOD UPDATE DATA (EDIT)
    public function updateData(Request $request, $id) {
        $request->validate([
            'nama_pelanggan' => 'required',
            'jenis_layanan' => 'required',
            'berat' => 'required|numeric|min:1',
            'tgl_selesai' => 'required|date',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        
        // Hitung ulang harga jika ada perubahan layanan/berat
        $hargaLayanan = $this->getHargaByLayanan($request->jenis_layanan);
        $totalHarga = $hargaLayanan * $request->berat;

        $transaksi->update([
            'nama_pelanggan' => $request->nama_pelanggan,
            'jenis_layanan'  => $request->jenis_layanan,
            'berat'          => $request->berat,
            'tgl_selesai'    => $request->tgl_selesai,
            'total_harga'    => $totalHarga,
        ]);

        return back()->with('success', 'Data transaksi ' . $transaksi->nama_pelanggan . ' berhasil diperbarui!');
    }

    public function struk($id) {
        $transaksi = Transaksi::with('user')->findOrFail($id);
        return view('laundry.struk', compact('transaksi'));
    }

    public function laporan(Request $request) { 
        $query = Transaksi::with('user')->where('pembayaran', 'Lunas');

        if ($request->tgl_awal && $request->tgl_akhir) {
            $query->whereBetween('tgl_masuk', [$request->tgl_awal, $request->tgl_akhir]);
        }

        $transaksi = $query->latest()->get(); 
        return view('laundry.laporan', compact('transaksi')); 
    }

    public function exportExcel(Request $request) 
    { 
        try {
            return Excel::download(
                new TransaksiExport($request->tgl_awal, $request->tgl_akhir), 
                'Laporan_Laundry_' . date('Y-m-d') . '.xlsx'
            );
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal export Excel: ' . $e->getMessage());
        }
    }

    public function cetak(Request $request) {
        $query = Transaksi::with('user')->where('pembayaran', 'Lunas');

        if ($request->tgl_awal && $request->tgl_akhir) {
            $query->whereBetween('tgl_masuk', [$request->tgl_awal, $request->tgl_akhir]);
        }

        $transaksi = $query->latest()->get();
        $pdf = Pdf::loadView('laundry.cetak', compact('transaksi'));
        return $pdf->download('Laporan_Laundry.pdf');
    }

    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:owner,pegawai'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi Berhasil! Silahkan login.');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            auth()->user()->update([
                'last_login_at' => now()
            ]);

            return auth()->user()->role == 'owner' 
                ? redirect()->route('owner.dashboard') 
                : redirect()->route('laundry.index');
        }

        return back()->with('loginError', 'Email atau Password salah!')->withInput();
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function pegawai() {
        $users = User::where('role', 'pegawai')->get();
        return view('laundry.pegawai', compact('users'));
    }

    public function updateStatus($id) {
        Transaksi::findOrFail($id)->update(['status' => 'Selesai']);
        return back()->with('success', 'Status diperbarui!');
    }

    public function hapus($id) {
        Transaksi::findOrFail($id)->delete();
        return back()->with('success', 'Data dihapus!');
    }
 
    public function statusCucian() { 
        $transaksi = Transaksi::with('user')->latest()->get(); 
        return view('laundry.transaksi', compact('transaksi')); 
    }
  
}