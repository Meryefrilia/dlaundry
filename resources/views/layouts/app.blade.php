<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D'Laundry - Manajemen Modern</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* 1. BACKGROUND GRADASI BIRU MUDA KE PUTIH */
        body { 
            font-family: 'Inter', sans-serif; 
            /* Gradasi biru muda yang sangat lembut */
            background: linear-gradient(180deg, #e0f2fe 0%, #f8fafc 100%);
            background-attachment: fixed;
            min-height: 100vh;
            margin: 0;
        }

        /* 2. SIDEBAR STYLE */
        .sidebar { 
            background: #ffffff; 
            border-right: 1px solid rgba(13, 110, 253, 0.1); 
            min-height: 100vh; 
            box-shadow: 2px 0 10px rgba(0,0,0,0.02);
        }

        .nav-link { border-radius: 8px; margin-bottom: 5px; transition: 0.3s; font-weight: 500; color: #475569; }
        .nav-link.active { 
            background-color: #0d6efd !important; 
            color: white !important; 
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2); 
        }
        .nav-link:hover:not(.active) { background-color: #f1f5f9; color: #0d6efd; }
        
        /* 3. CARD STYLE */
        .card { 
            border-radius: 16px; 
            border: none; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.05); 
            background: #ffffff; 
        }

        /* 4. TABEL TEGAS (HEADER BIRU) */
        .table-custom {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e2e8f0 !important;
        }

        .table-custom thead th {
            background-color: #0d6efd !important; 
            color: white !important;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 15px !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            text-align: center;
        }

        .table-custom tbody td {
            border: 1px solid #e2e8f0 !important;
            padding: 12px !important;
            vertical-align: middle;
            background: #ffffff;
        }

        /* Baris Zebra */
        .table-custom tbody tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* 5. UI ELEMENTS */
        .btn-primary { border-radius: 8px; padding: 10px 20px; font-weight: 600; }
        .badge { font-weight: 600; }

        .swal2-popup { border-radius: 15px !important; }
    </style>
</head>
<body>

    <div class="d-flex">
        @include('layouts.sidebar')

        <div class="flex-grow-1 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>@yield('header_title')</div>
                
                @if(request()->is('pegawai/dashboard') || request()->is('owner/dashboard'))
                <div class="badge bg-white text-primary border px-3 py-2 rounded-pill shadow-sm">
                    <span class="text-muted fw-normal">Selamat Datang,</span> {{ auth()->user()->name }} 👋
                </div>
                @endif
            </div>

            @yield('content')
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function konfirmasiLogout(event) {
            if (event) event.preventDefault();
            Swal.fire({
                title: 'Yakin mau keluar?',
                text: "Pastikan semua data sudah tersimpan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            })
        }
    </script>
</body>
</html>