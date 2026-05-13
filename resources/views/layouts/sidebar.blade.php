<div class="sidebar d-flex flex-column p-3 shadow-sm" style="width: 260px; min-height: 100vh; background: #ffffff; border-right: 1px solid #e3e6f0;">
    <div class="text-center mb-4">
        <h4 class="text-primary fw-bold" style="letter-spacing: 1px;">D'Laundry</h4>
        <p class="small text-muted border-bottom pb-2">Manajemen Modern</p>
    </div>

    <ul class="nav nav-pills flex-column mb-auto">
        {{-- MENU KHUSUS PEGAWAI --}}
        @if(auth()->user()->role == 'pegawai')
            <li class="nav-item mb-2">
                <a href="{{ route('pegawai.dashboard') }}" class="nav-link {{ request()->is('pegawai/dashboard') ? 'active' : 'text-dark' }} d-flex align-items-center">
                    <span class="me-2">📊</span> Dashboard
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('laundry.index') }}" class="nav-link {{ request()->is('laundry') ? 'active' : 'text-dark' }} d-flex align-items-center">
                    <span class="me-2">📄</span> Transaksi
                </a>
            </li>
        @endif

        {{-- MENU KHUSUS OWNER --}}
        @if(auth()->user()->role == 'owner')
            <li class="nav-item mb-2">
                <a href="{{ route('owner.dashboard') }}" class="nav-link {{ request()->is('owner/dashboard') ? 'active' : 'text-dark' }} d-flex align-items-center">
                    <span class="me-2">📊</span> Dashboard
                </a>
            </li>
            {{--  <li class="nav-item mb-2">
                <a href="{{ route('layanan.index') }}" class="nav-link {{ request()->is('layanan*') ? 'active' : 'text-dark' }} d-flex align-items-center">
                    <span class="me-2">🏷️</span> Jenis Layanan
                </a>
            </li>  --}}
            <li class="nav-item mb-2">
                <a href="{{ route('laundry.pegawai') }}" class="nav-link {{ request()->is('laundry/pegawai') ? 'active' : 'text-dark' }} d-flex align-items-center">
                    <span class="me-2">👥</span> Data Pegawai
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('laundry.status') }}" class="nav-link {{ request()->is('laundry/status') ? 'active' : 'text-dark' }} d-flex align-items-center">
                    <span class="me-2">📝</span> Data Transaksi
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('laundry.laporan') }}" class="nav-link {{ request()->is('laundry/laporan') ? 'active' : 'text-dark' }} d-flex align-items-center">
                    <span class="me-2">📋</span> Laporan Penjualan
                </a>
            </li>
        @endif
    </ul>

    <hr>

<div class="dropdown mt-2">
    <div class="d-flex align-items-center mb-3 px-2">
        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px; font-size: 14px; font-weight: bold;">
            {{ substr(auth()->user()->name, 0, 1) }}
        </div>
        <div class="overflow-hidden">
            <p class="mb-0 fw-bold small text-truncate text-dark">{{ auth()->user()->name }}</p>
            <small class="text-muted" style="font-size: 10px;">{{ ucfirst(auth()->user()->role) }}</small>
        </div>
    </div>

    <button type="button" onclick="konfirmasiLogout()" class="btn btn-danger w-100 fw-bold shadow-sm py-2">
        🚪 Logout
    </button>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>
</div>