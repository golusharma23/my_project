<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Students Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --auth-primary: #2563eb;
            --auth-primary-hover: #1d4ed8;
            --auth-border: #cbd5e1;
            --auth-text: #0f172a;
            --auth-muted: #64748b;
        }

        body {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--auth-text);
        }

        .auth-card {
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 16px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
        }

        .auth-brand-badge {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background-color: rgba(37, 99, 235, 0.1);
            color: var(--auth-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .form-control {
            padding: 0.68rem 0.9rem;
            border-radius: 10px;
            border-color: var(--auth-border);
            font-size: 0.9375rem;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
            border-color: var(--auth-primary);
        }

        .input-group .form-control {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .password-toggle-btn {
            border-color: var(--auth-border);
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
            padding: 0 0.85rem;
            color: var(--auth-muted);
        }

        .password-toggle-btn:hover,
        .password-toggle-btn:focus {
            color: var(--auth-text);
            background-color: #f8fafc;
            border-color: var(--auth-border);
            box-shadow: none;
        }

        .btn-primary {
            padding: 0.72rem;
            border-radius: 10px;
            font-weight: 600;
            background-color: var(--auth-primary);
            border-color: var(--auth-primary);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--auth-primary-hover);
            border-color: var(--auth-primary-hover);
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
                <div class="card auth-card bg-white p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="auth-brand-badge mb-3">
                            <i class="bi bi-shield-lock fs-4"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Welcome Back</h4>
                        <p class="text-muted small mb-0">Sign in to access your account</p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger py-2 small" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('login.submit') }}" method="POST" onsubmit="handleLoginSubmit(this)">
                        @csrf
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label fw-medium small">Email Address</label>
                            <input type="email"
                                   id="loginEmail"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="name@example.com"
                                   required
                                   autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="loginPassword" class="form-label fw-medium small">Password</label>
                            <div class="input-group">
                                <input type="password"
                                       id="loginPassword"
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Enter your password"
                                       required>
                                <button class="btn btn-outline-secondary password-toggle-btn"
                                        type="button"
                                        aria-label="Toggle password visibility"
                                        onclick="togglePassword('loginPassword', 'loginEyeIcon')">
                                    <i class="bi bi-eye" id="loginEyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted" for="rememberMe">
                                    Remember me
                                </label>
                            </div>
                            <a href="{{ route('password.forgot') }}" class="small text-primary fw-medium text-decoration-none">
                                Forgot Password?
                            </a>
                        </div>

                        <button type="submit" id="loginSubmitBtn" class="btn btn-primary w-100 mb-3">
                            Login
                        </button>

                        <p class="text-center small text-muted mb-0">
                            Don't have an account?
                            <a href="{{ route('signup') }}" class="text-primary fw-semibold text-decoration-none">Sign Up</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }

        function handleLoginSubmit(form) {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerText = 'Logging in...';
            }
        }
    </script>
</body>
</html>