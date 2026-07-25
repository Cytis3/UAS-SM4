<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - Sistem Restoran</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800,900" rel="stylesheet">

    <!-- Font Awesome & SB Admin 2 -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .login-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 2rem;
            text-align: center;
        }
        .login-header i {
            font-size: 3rem;
            color: #fff;
            margin-bottom: 0.5rem;
        }
        .login-header h4 {
            color: #fff;
            font-weight: 800;
            letter-spacing: 1px;
        }
        .login-header p {
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
            margin-bottom: 0;
        }
        .login-body {
            padding: 2.5rem;
        }
        .form-control-user {
            border-radius: 8px;
            border: 2px solid #e3e6f0;
            padding: 0.75rem 1.2rem;
            font-size: 0.95rem;
            transition: all 0.3s;
        }
        .form-control-user:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            padding: 0.75rem;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102,126,234,0.4);
        }
        .input-group-text {
            border-radius: 8px 0 0 8px;
            border: 2px solid #e3e6f0;
            border-right: none;
            background: #f8f9fc;
        }
        .input-group .form-control-user {
            border-radius: 0 8px 8px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="col-xl-5 col-lg-6 col-md-8">

                <div class="card login-card">
                    <!-- Header -->
                    <div class="login-header">
                        <i class="fas fa-utensils"></i>
                        <h4 class="mt-2">Sistem Restoran</h4>
                        <p>Masuk untuk mengelola data restoran Anda</p>
                    </div>

                    <!-- Body -->
                    <div class="login-body">
                        <!-- Error Message -->
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <strong>Login Gagal!</strong> Email atau password salah.
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Email -->
                            <div class="form-group">
                                <label class="font-weight-bold text-gray-700">
                                    <i class="fas fa-envelope mr-1 text-primary"></i> Alamat Email
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-at text-gray-400"></i></span>
                                    </div>
                                    <input type="email"
                                        class="form-control form-control-user @error('email') is-invalid @enderror"
                                        id="email"
                                        name="email"
                                        value="{{ old('email') }}"
                                        required
                                        autocomplete="email"
                                        autofocus
                                        placeholder="Masukkan email Anda...">
                                </div>
                                @error('email')
                                    <div class="text-danger small mt-1"><i class="fas fa-times-circle mr-1"></i>{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="form-group">
                                <label class="font-weight-bold text-gray-700">
                                    <i class="fas fa-lock mr-1 text-primary"></i> Password
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-key text-gray-400"></i></span>
                                    </div>
                                    <input type="password"
                                        class="form-control form-control-user @error('password') is-invalid @enderror"
                                        id="password"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="Masukkan password...">
                                </div>
                                @error('password')
                                    <div class="text-danger small mt-1"><i class="fas fa-times-circle mr-1"></i>{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Remember Me -->
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="custom-control-label text-gray-700" for="remember">Ingat Saya</label>
                                </div>
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="btn btn-login btn-primary btn-block text-white">
                                <i class="fas fa-sign-in-alt mr-2"></i> Masuk ke Sistem
                            </button>
                        </form>

                        <hr class="my-4">
                        <div class="text-center text-muted small">
                            <p class="mb-1"><strong>Akun Demo:</strong></p>
                            <p class="mb-0">Email: <code>admin@example.com</code></p>
                            <p>Password: <code>password</code></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
</body>

</html>
