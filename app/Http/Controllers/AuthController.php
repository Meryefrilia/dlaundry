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

class LaundryController extends Controller {
    
    // DASHBOARD UTAMA
    public function index() {
        $jumlahTransaksi = Transaksi::whereDate('created_at', today())->count();
        $prosesCuci = Transaksi::where('status', 'Proses')->count();
        $transaksi = Transaksi::latest()->get();
        return view('laundry.index', compact('jumlahTransaksi', 'prosesCuci', 'transaksi'));
    }

    // FUNGSI REGISTER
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

        if (Auth::check()) {
            return redirect()->route('laundry.index')->with('success', 'User berhasil didaftarkan!');
        }

        return redirect()->route('login')->with('success', 'Registrasi Berhasil! Silakan login.');
    }

    // FUNGSI LOGIN
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Redirect sesuai role
            if (auth()->user()->role == 'owner') {
                return redirect()->route('laundry.laporan');
            }
            return redirect()->route('laundry.index');
        }

        // Return error agar muncul di alert login
        return back()->withErrors(['email' => 'Email atau Password kamu salah!'])->withInput();
    }

    // FUNGSI LOGOUT
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // FUNGSI LOGIN DENGAN CATATAN LAST LOGIN
    public function store(Request $request) {
        // 1. Validasi input email dan password
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Cek apakah email dan password benar
        if (Auth::attempt($credentials)) {
            // Jika benar, buat session baru
            $request->session()->regenerate();

            // --- INI KODE YANG KAMU BUTUHKAN ---
            // Mencatat waktu sekarang ke kolom last_login_at milik user yang login
            auth()->user()->update([
                'last_login_at' => now()
            ]);
            // ----------------------------------

            // Lempar ke halaman dashboard
            return redirect()->intended('/dashboard');
        }

        // 3. Jika salah, balikkan ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }
    
    // --- FITUR LAUNDRY (TETAP SAMA) ---
    public function store(Request $request) {
        $request->validate(['nama_pelanggan' => 'required', 'jenis_layanan' => 'required', 'berat' => 'required|numeric']);
        $harga = ($request->jenis_layanan == 'Cuci Kering') ? 5000 : 7000;
        Transaksi::create([
            'nama_pelanggan' => $request->nama_pelanggan,
            'jenis_layanan'  => $request->jenis_layanan,
            'berat'          => $request->berat,
            'total_harga'    => $harga * $request->berat,
            'status'         => 'Proses'
        ]);
        return redirect()->route('laundry.index')->with('success', 'Transaksi disimpan!');
    }

    public function pegawai() {
        $users = User::where('role', 'pegawai')->get();
        return view('laundry.pegawai', compact('users'));
    }

    public function exportExcel() { return Excel::download(new TransaksiExport, 'Laporan_Laundry.xlsx'); }

    public function cetak() {
        $transaksi = Transaksi::all();
        $pdf = Pdf::loadView('laundry.cetak', compact('transaksi'));
        return $pdf->download('Laporan_Laundry.pdf');
    }

    public function updateStatus($id) {
        Transaksi::findOrFail($id)->update(['status' => 'Selesai']);
        return back()->with('success', 'Status diperbarui!');
    }

    public function hapus($id) {
        Transaksi::findOrFail($id)->delete();
        return back()->with('success', 'Data dihapus!');
    }

    public function laporan() { return view('laundry.laporan', ['transaksi' => Transaksi::all()]); }
    public function statusCucian() { return view('laundry.status', ['transaksi' => Transaksi::all()]); }
}