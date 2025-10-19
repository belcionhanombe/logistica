<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>@yield('title','Logística')</title>

  {{-- Bootstrap CSS --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  {{-- Header global (menu) --}}
  @include('layouts.header')

  {{-- Conteúdo das páginas --}}
  <main class="container mt-4">
    @yield('content')
  </main>

  {{-- Bootstrap JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
