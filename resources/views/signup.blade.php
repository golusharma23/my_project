<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — Students Management</title>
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
                            <i class="bi bi-person-plus fs-4"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Create Account</h4>
                        <p class="text-muted small mb-0">Fill in your details to register</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST" onsubmit="handleSignupSubmit(this)">
                        @csrf
                        <div class="mb-3">
                            <label for="signupName" class="form-label fw-medium small">Full Name</label>
                            <input type="text"
                                   id="signupName"
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Enter your full name"
                                   required
                                   autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="signupEmail" class="form-label fw-medium small">Email Address</label>
                            <input type="email"
                                   id="signupEmail"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="name@example.com"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="signupPassword" class="form-label fw-medium small">Password</label>
                            <div class="input-group">
                                <input type="password"
                                       id="signupPassword"
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Minimum 8 characters"
                                       minlength="8"
                                       required>
                                <button class="btn btn-outline-secondary password-toggle-btn"
                                        type="button"
                                        aria-label="Toggle password visibility"
                                        onclick="togglePassword('signupPassword', 'signupEyeIcon')">
                                    <i class="bi bi-eye" id="signupEyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="small text-muted bg-light border rounded-3 px-3 py-2 mb-4">
                            <i class="bi bi-info-circle text-primary me-1"></i>
                            New accounts get <strong>Student</strong> access by default.
                        </div>

                        <button type="submit" id="signupSubmitBtn" class="btn btn-primary w-100 mb-3">
                            Sign Up
                        </button>

                        <p class="text-center small text-muted mb-0">
                            Already have an account?
                            <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Login</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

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

        function handleSignupSubmit(form) {
            const btn = form.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerText = 'Creating account...';
            }
        }
    </script>
</body>
</html>