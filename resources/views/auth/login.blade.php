<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Iniciar Sesión — Maquinaria Industrial</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/font/bootstrap-icons.min.css') }}" rel="stylesheet">

  <style>
    :root {
      --im-dark: #1f2937;
      --im-darker: #161d28;
      --im-yellow: #ffc107;
      --im-steel: #6b7685;
      --im-light: #f4f5f7;
      --bs-font-sans-serif: "Instrument Sans", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, var(--im-darker) 0%, var(--im-dark) 100%);
      font-family: var(--bs-font-sans-serif);
      padding: 1.5rem;
    }

    .im-login-card {
      width: 100%;
      max-width: 430px;
      border: 0;
      border-top: 4px solid var(--im-yellow);
      border-radius: .65rem;
      box-shadow: 0 1rem 2.5rem rgba(0, 0, 0, .35);
      background: #fff;
      overflow: hidden;
    }

    .im-login-header {
      background: var(--im-darker);
      color: #fff;
      padding: 1.5rem;
      text-align: center;
      border-bottom: 1px solid rgba(255, 255, 255, .08);
    }

    .btn-im-primary {
      background-color: var(--im-yellow);
      border-color: var(--im-yellow);
      color: var(--im-darker);
      font-weight: 700;
    }

    .btn-im-primary:hover,
    .btn-im-primary:focus {
      background-color: #e0a800;
      border-color: #e0a800;
      color: var(--im-darker);
    }

    a:focus-visible,
    button:focus-visible,
    input:focus-visible {
      outline: 3px solid var(--im-yellow);
      outline-offset: 2px;
    }
  </style>
</head>
<body>
  <div class="card im-login-card">
    <div class="im-login-header">
      <div class="fs-2 text-warning mb-1">
        <i class="bi bi-gear-wide-connected"></i>
      </div>
      <h1 class="h4 mb-1 fw-bold">Maquinaria Industrial</h1>
      <p class="small text-white-50 mb-0">Acceso al sistema de gestión</p>
    </div>

    <div class="card-body p-4">
      @if (session('status'))
        <div class="alert alert-success small py-2" role="alert">
          {{ session('status') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger small py-2" role="alert">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label fw-semibold">Correo electrónico</label>
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus autocomplete="username" placeholder="correo@empresa.com">
          </div>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label fw-semibold">Contraseña</label>
          <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
            <input id="password" type="password" name="password" class="form-control" required autocomplete="current-password" placeholder="••••••••">
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
          <div class="form-check">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label small">Recordarme</label>
          </div>

          @if (Route::has('password.request'))
            <a class="small text-decoration-none fw-semibold text-dark" href="{{ route('password.request') }}">
              ¿Olvidaste tu contraseña?
            </a>
          @endif
        </div>

        <button type="submit" class="btn btn-im-primary w-100 py-2">
          <i class="bi bi-box-arrow-in-right me-1"></i>Iniciar sesión
        </button>
      </form>
    </div>
  </div>

  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>