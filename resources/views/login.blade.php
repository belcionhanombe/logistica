{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Entrar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root{
      --bg1:#0ea5e9; --bg2:#6366f1; --glass-bg: rgba(255,255,255,.07);
      --glass-brd: rgba(255,255,255,.18); --txt:#e5e7eb;
    }
    body{
      min-height:100vh; margin:0; display:grid; place-items:center;
      background: linear-gradient(135deg, var(--bg1), var(--bg2));
      font-family: system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Liberation Sans", "DejaVu Sans", sans-serif;
      color: var(--txt);
    }
    
    .auth-wrap{
      width:min(920px, 92vw);
      display:grid; grid-template-columns: 1.05fr .95fr; gap:28px;
      align-items:stretch;
    }
    @media (max-width: 900px){
      .auth-wrap{ grid-template-columns: 1fr; gap:18px; } 
      .hero{ order:-1; }
    }
    /* Card vidro */
    .card-glass{
      background: var(--glass-bg);
      border: 1px solid var(--glass-brd);
      border-radius: 22px;
      box-shadow: 0 10px 40px rgba(0,0,0,.25);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
    }
    /* Blob decorativo */
    .blob{
      position:absolute; inset:auto auto -120px -120px;
      width:360px; height:360px; border-radius:50%;
      background: radial-gradient(closest-side, rgba(255,255,255,.25), rgba(255,255,255,0));
      filter: blur(20px); pointer-events:none;
    }
    .logo{
      display:flex; align-items:center; gap:10px; color:#fff; text-decoration:none;
      font-weight:700; letter-spacing:.2px;
    }
    .logo img{ width:42px; height:42px; object-fit:cover; border-radius:12px; }
    .headline{
      font-weight:800; line-height:1.1; color:#fff; letter-spacing:.3px;
    }
    .muted{ color:#e5e7ebcc }
    .form-label{ color:#e5e7eb; font-weight:600 }
    .form-control, .form-check-input{
      background: rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.25);
      color:#fff;
    }
    .form-control::placeholder{ color:#cbd5e166 }
    .form-control:focus{
      border-color:#ffffff90; box-shadow:0 0 0 .25rem rgba(255,255,255,.12);
      background: rgba(255,255,255,.12); color:#fff;
    }
    .btn-primary{
      background:#111827; border-color:#111827; font-weight:700;
    }
    .btn-primary:hover{ background:#0b1220; border-color:#0b1220; }
    .btn-ghost{
      color:#fff; border:1px solid rgba(255,255,255,.35); background:transparent;
    }
    .btn-ghost:hover{ background:rgba(255,255,255,.08); }
    .eyebtn{
      position:absolute; right:10px; top:50%; transform:translateY(-50%);
      background:transparent; border:none; color:#fff; opacity:.8
    }
    .status, .errors{ color:#111827; }
  </style>
</head>
<body>

  <div class="auth-wrap">
    {{-- Painel esquerdo: mensagem/branding --}}
    <div class="hero card-glass p-4 p-md-5 position-relative">
      <div class="blob"></div>

      <a href="{{ url('/') }}" class="logo mb-4">
        {{-- Troque pelo teu logo --}}
        <img src="https://dummyimage.com/120x120/ffffff/000000&text=JC" alt="Logo">
        <span>Nome da Empresa</span>
      </a>

      <h1 class="headline display-6 mb-3">Bem-vindo de volta 👋</h1>
      <p class="muted mb-4">
        Acede ao painel para gerir <strong>processos</strong>, <strong>ficheiros</strong> e <strong>pedidos de fundos</strong> com segurança e rapidez.
      </p>

      <ul class="list-unstyled small muted mb-0">
        <li>• Autenticação segura</li>
      </ul>
    </div>

    {{-- Painel direito: formulário --}}
    <div class="card-glass p-4 p-md-5">
      <h2 class="h4 mb-3 text-white">Entrar</h2>
      <p class="muted mb-4">Use as suas credenciais para continuar.</p>

      {{-- Mensagens de status (ex: password reset) --}}
      @if (session('status'))
        <div class="alert alert-success status py-2">{{ session('status') }}</div>
      @endif

      {{-- Erros de validação --}}
      @if ($errors->any())
        <div class="alert alert-warning errors">
          <ul class="mb-0">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <div class="mb-3">
          <label for="email" class="form-label">E-mail</label>
          <input id="email" type="email" name="email" class="form-control"
                 placeholder="seu@email.com"
                 value="{{ old('email') }}" required autofocus>
        </div>

        <div class="mb-2 position-relative">
          <label for="password" class="form-label">Palavra-passe</label>
          <input id="password" type="password" name="password" class="form-control"
                 placeholder="••••••••" required>
          <button type="button" class="eyebtn" aria-label="Mostrar/ocultar" id="togglePass">
            👁️
          </button>
        </div>

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div class="form-check m-0">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">Lembrar-me</label>
            </div>

            <button type="submit" class="btn btn-primary ms-auto">Entrar</button>
            </div>

      </form>

      {{-- Rodapé opcional --}}
      <p class="text-center muted mt-4 mb-0 small">
        © {{ date('Y') }} Todos os direitos reservados.
      </p>
    </div>
  </div>

  <script>
    // Toggle de password
    const toggle = document.getElementById('togglePass');
    const pass   = document.getElementById('password');
    if (toggle && pass) {
      toggle.addEventListener('click', () => {
        const isPwd = pass.getAttribute('type') === 'password';
        pass.setAttribute('type', isPwd ? 'text' : 'password');
        toggle.textContent = isPwd ? '🙈' : '👁️';
      });
    }
  </script>
</body>
</html>
