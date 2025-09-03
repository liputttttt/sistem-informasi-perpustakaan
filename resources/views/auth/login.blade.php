<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Sistem Perpustakaan</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #6fb1fc, #4364f7);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: #fff;
            padding: 40px 30px;
            border-radius: 10px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 380px;
        }

        .login-card img {
            width: 110px;
            display: block;
            margin: 0 auto 10px;
        }

        .login-card .subtitle {
            font-size: 1.4rem;
            color: #333;
            font-weight: 600;
            margin-bottom: 25px;
            text-align: center;
        }

        .form-label {
            font-size: 0.9rem;
            color: #444;
        }

        .form-control {
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 0.9rem;
            padding: 8px 12px;
            transition: border-color 0.3s ease-in-out;
            font-weight: 400;
        }

        .form-control::placeholder {
            font-size: 0.85rem;
            font-weight: 300;
            color: #999;
        }

        .form-control:focus {
            border-color: #4364f7;
            outline: none;
            box-shadow: none;
        }

        .is-invalid {
            border-color: #dc3545;
        }

        .invalid-feedback {
            display: block;
            font-size: 0.75rem;
        }

        .btn-login {
            background-color: #4364f7;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            padding: 10px 30px;
            margin-top: 10px;
            color: white;
            transition: background-color 0.3s ease;
            width: 100%;
        }

        .btn-login:hover {
            background-color: #2e4cd3;
        }

        .input-group-text {
            background-color: #fff;
            border-left: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <img src="{{ asset('img/logosd.jpg') }}" alt="Logo SD">
        <div class="subtitle">Sistem Informasi Perpustakaan</div>

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email atau Username</label>
                <input type="text" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                    value="{{ old('email') }}" placeholder="Masukkan email atau username" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                        name="password" placeholder="Masukkan password" required>
                    <span class="input-group-text d-flex align-items-center justify-content-center"
                        onclick="togglePassword()" style="border-left: none;">
                        <i id="togglePasswordIcon" class="bi bi-eye-slash"
                            style="pointer-events: none; font-size: 1.1rem;"></i>
                    </span>
                </div>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div style="text-align: center;">
                <button type="submit" class="btn btn-login btn-sm w-auto">MASUK</button>
            </div>

        </form>
    </div>

    <!-- Script -->
    <script>
        function togglePassword() {
            const password = document.getElementById("password");
            const icon = document.getElementById("togglePasswordIcon");

            if (password.type === "password") {
                password.type = "text";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            } else {
                password.type = "password";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            }
        }
    </script>
</body>

</html>