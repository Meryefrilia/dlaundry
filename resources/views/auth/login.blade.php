<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - D'Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        body, html {
            margin: 0; padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(180deg, #e0f2fe 0%, #7dd3fc 100%);
            min-height: 100vh;
        }

        /* MEMATIKAN ICON MATA BAWAAN BROWSER */
        input::-ms-reveal, input::-ms-clear { display: none; }
        
        .form-control:focus { 
            box-shadow: none !important; 
            border-color: #dee2e6 !important; 
        }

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

        .login-container {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
        }
        .card { border: none; border-radius: 15px; background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(5px); }
        .text-blue { color: #0d6efd; }
        .btn-warning-custom { background-color: #ffc107; color: #000; font-weight: bold; border: none; }
    </style>
</head>
<body>

    <div class="water-container">
        <div class="bubble"></div><div class="bubble"></div><div class="bubble"></div>
    </div>

    <div class="container login-container">
        <div class="col-md-4">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-washing-machine text-blue" style="font-size: 4rem;"></i>
                    <h2 class="fw-bold text-blue">D'Laundry</h2>
                    <p class="text-muted">Silahkan Login</p>
                </div>

                {{-- NOTIFIKASI --}}
                @if(session()->has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session()->has('loginError'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('loginError') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="owner@gmail.com" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="password" class="form-control" placeholder="******" required>
                            <span class="input-group-text" style="cursor: pointer;" onclick="togglePassword('password', 'eyeIcon')">
                                <i class="bi bi-eye-slash" id="eyeIcon"></i>
                            </span>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary py-2 fw-bold">Login</button>
                        <a href="{{ route('welcome') }}" class="btn btn-warning-custom py-2">Kembali ke Beranda</a>
                    </div>
                    <div class="text-center mt-3">
                        <small>Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold">Daftar</a></small>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            }
        }
    </script>
</body>
</html>