<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D'Laundry | Solusi Cuci Cerdas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        /* HEADER / HERO SECTION (Nuansa Biru Putih) */
        .hero {
            background: linear-gradient(135deg, #00adef 0%, #007bb5 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            color: white;
        }

        .btn-kuning {
            background-color: #ffc107;
            color: #333;
            font-weight: bold;
            border-radius: 30px;
            padding: 12px 35px;
            border: none;
            transition: 0.3s;
        }

        .btn-kuning:hover {
            background-color: #e0a800;
            transform: scale(1.05);
        }

        /* SECTION UNTUK SCROLL */
        .fitur-section { padding: 80px 0; background-color: #ffffff; }
        .card-fitur {
            border: none;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            border-radius: 15px;
            transition: 0.3s;
        }
        .card-fitur:hover { transform: translateY(-10px); }
        
        footer { background: #333; color: white; padding: 30px 0; }
    </style>
</head>
<body>

    <header class="hero">
        <div class="container text-center">
            <i class="fas fa-shopping-basket fa-5x mb-4"></i>
            <h1 class="display-3 fw-bold">D'Laundry</h1>
            <p class="lead fs-3 mb-4">"Solusi Cuci Cerdas, Pakaian Berkualitas"</p>
            
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('login') }}" class="btn btn-kuning btn-lg shadow">Masuk ke Sistem</a>
                
                <a href="#fitur" class="btn btn-outline-light btn-lg rounded-pill px-4">Lihat Layanan</a>
            </div>
        </div>
    </header>

    <section id="fitur" class="fitur-section">
        <div class="container text-center">
            <h2 class="fw-bold mb-5" style="color: #007bb5;">Kenapa Pilih D'Laundry?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card card-fitur p-4">
                        <i class="fas fa-tshirt fa-3x mb-3" style="color: #00adef;"></i>
                        <h4>Kelola Transaksi</h4>
                        <p class="text-muted">Proses cepat dan pencatatan otomatis setiap pesanan masuk.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-fitur p-4">
                        <i class="fas fa-users fa-3x mb-3" style="color: #00adef;"></i>
                        <h4>Data Pelanggan</h4>
                        <p class="text-muted">Simpan data pelanggan setia untuk promo-promo menarik.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-fitur p-4">
                        <i class="fas fa-chart-pie fa-3x mb-3" style="color: #00adef;"></i>
                        <h4>Laporan Real-time</h4>
                        <p class="text-muted">Pantau omzet harian langsung dari dashboard owner.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center">
        <p class="mb-1">© 2026 <b>D'Laundry</b> - Semua Hak Dilindungi</p>
        <small>Dikembangkan dengan ❤️ di Universitas Sriwijaya</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>