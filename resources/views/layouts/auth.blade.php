<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', __('Account')) - Product Manager</title>
    @include('partials.favicon')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap&family=Noto+Sans+Devanagari:wght@400;500;600;700" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', 'Noto Sans Devanagari', sans-serif;
            min-height: 100vh;
            background:
                linear-gradient(135deg, rgba(79,70,229,.75), rgba(139,92,246,.65)),
                url("{{ asset('images/auth-bg.jpg') }}") center / cover no-repeat fixed;
        }
        .auth-wrap {
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            padding: 1.5rem;
        }
        .auth-card {
            width: 100%; max-width: 460px;
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(10px);
            border: 0; border-radius: 1.25rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
        }
        .brand-icon {
            width: 60px; height: 60px; border-radius: 1rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff; font-size: 1.8rem;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .form-control { border-radius: .6rem; padding: .7rem .9rem; }
        .input-group .form-control { border-radius: .6rem 0 0 .6rem; }
        .input-group .btn { border-radius: 0 .6rem .6rem 0; }
        .input-group-text { border-radius: .6rem 0 0 .6rem; background: #f3f4f6; }
        .form-control:focus { border-color: #8b5cf6; box-shadow: 0 0 0 .2rem rgba(139,92,246,.15); }
        .btn-primary {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: 0; border-radius: .6rem; padding: .7rem;
        }
        .btn-primary:hover { opacity: .92; }
        a { color: #6366f1; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="position-absolute top-0 end-0 p-3">`
    <div class="btn-group btn-group-sm">
        <a href="{{ route('lang.switch', 'en') }}" class="btn btn-light {{ app()->getLocale() === 'en' ? 'active' : '' }}">English</a>
        <a href="{{ route('lang.switch', 'hi') }}" class="btn btn-light {{ app()->getLocale() === 'hi' ? 'active' : '' }}">हिन्दी</a>
    </div>
</div>
<div class="auth-wrap">
    <div class="card auth-card">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="brand-icon mb-3"><i class="bi bi-box-seam"></i></span>
                <h3 class="fw-bold mb-1">@yield('heading')</h3>
                <p class="text-muted mb-0">@yield('subheading')</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success border-0 py-2">
                    <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                </div>
            @endif
            @if (request('inactive'))
                <div class="alert alert-warning border-0 py-2">
                    <i class="bi bi-clock-history me-1"></i>{{ __('You were logged out due to inactivity.') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script>
    // Show / hide password
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.querySelector(btn.dataset.target);
            const icon = btn.querySelector('i');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });
</script>
@include('partials.network-status')
</body>
</html>