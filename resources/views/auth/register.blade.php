<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - D-Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        /* Background Biru Muda & Scrollable */
        body, html {
            margin: 0; padding: 0;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
            overflow-y: auto; 
            background: linear-gradient(180deg, #e0f2fe 0%, #7dd3fc 100%);
            min-height: 100vh;
        }

        /* --- PERBAIKAN: HILANGKAN ICON MATA BAWAAN BROWSER BIAR TIDAK DOBEL --- */
        input::-ms-reveal, input::-ms-clear { 
            display: none; 
        }

        /* --- ANIMASI BUBBLE AIR BERGERAK (REQ) --- */
        .water-container {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1; overflow: hidden;
        }
        .bubble {
            position: absolute; background: rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%; bottom: -100px;
            animation: floatUp 10s infinite ease-in;
        }
        @keyframes floatUp {
            0% { bottom: -100px; transform: translateX(0); opacity: 0.6; }
            50% { transform: translateX(30px); opacity: 0.8; }
            100% { bottom: 110vh; transform: translateX(-30px); opacity: 0; }
        }
        .bubble:nth-child(1) { width: 40px; height: 40px; left: 10%; animation-duration: 8s; }
        .bubble:nth-child(2) { width: 20px; height: 20px; left: 25%; animation-duration: 5s; animation-delay: 1s; }
        .bubble:nth-child(3) { width: 50px; height: 50px; left: 45%; animation-duration: 12s; animation-delay: 2s; }
        .bubble:nth-child(4) { width: 35px; height: 35px; left: 70%; animation-duration: 7s; }
        .bubble:nth-child(5) { width: 60px; height: 60px; left: 85%; animation-duration: 15s; }

        .register-container { 
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            padding: 60px 0; position: relative; z-index: 1;
        }
        .card { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(5px); }
        .text-blue { color: #0d6efd; }
        .btn-primary { background-color: #0d6efd; border: none; font-weight: bold; }
        
        /* Tombol Kuning Kembali (REQ) */
        .btn-warning-custom { background-color: #ffc107; color: #000; font-weight: bold; border: none; text-decoration: none; display: block; text-align: center; }
        .btn-warning-custom:hover { background-color: #e0a800; color: #000; }

        .input-group-text { background-color: #ffffff; border-right: none; color: #6c757d; }
        .form-control, .form-select { border-left: none; }
        .form-control:focus, .form-select:focus { box-shadow: none; border-color: #dee2e6; }
        .input-group:focus-within .input-group-text, .input-group:focus-within .form-control, .input-group:focus-within .form-select { border-color: #0d6efd; }
        .eye-toggle { cursor: pointer; border-left: none !important; border-right: 1px solid #dee2e6 !important; }
    </style>
</head>
<body>

    <div class="water-container">
        <div class="bubble"></div><div class="bubble"></div><div class="bubble"></div>
        <div class="bubble"></div><div class="bubble"></div>
    </div>

<div class="container register-container">
    <div class="row justify-content-center w-100">
        <div class="col-md-5">
            <div class="card p-4 shadow">
                <div class="text-center mb-4">
                    <div class="mb-3">
                        <i class="bi bi-washing-machine text-blue" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="fw-bold text-blue">D-Laundry</h2>
                    <p class="text-muted">Silahkan daftar untuk membuat akun pegawai atau owner baru</p>
                </div>

                <!-- NOTIFIKASI AKUN BERHASIL DIBUAT (Muncul jika ada session success) -->
                @if(session()->has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Masukkan nama" value="{{ old('name') }}" required>
                        </div>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="owner@gmail.com" value="{{ old('email') }}" required>
                        </div>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="******" required>
                                <span class="input-group-text eye-toggle" onclick="togglePassword('password', 'eyeIcon')">
                                    <i class="bi bi-eye-slash" id="eyeIcon"></i>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Konfirmasi</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-check2-circle"></i></span>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="******" required>
                                <span class="input-group-text eye-toggle" onclick="togglePassword('password_confirmation', 'eyeIconConfirm')">
                                    <i class="bi bi-eye-slash" id="eyeIconConfirm"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Role User</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                            <select name="role" class="form-select" required>
                                <option value="pegawai" {{ old('role') == 'pegawai' ? 'selected' : '' }}>Pegawai</option>
                                <option value="owner" {{ old('role') == 'owner' ? 'selected' : '' }}>Owner</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary py-2 text-uppercase">Daftarkan User</button>
                        <a href="{{ route('welcome') }}" class="btn btn-warning-custom py-2 rounded">
                            <i class="bi bi-house-door me-1"></i> Kembali ke Beranda
                        </a>
                    </div>

                    <div class="text-center mt-3">
                        <small>Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Login</a></small>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("bi-eye-slash", "bi-eye");
        } else {
            input.type = "password";
            icon.classList.replace("bi-eye", "bi-eye-slash");
        }
    }
</script>
</body>
</html>