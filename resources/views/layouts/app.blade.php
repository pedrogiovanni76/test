<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', config('app.name'))</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
  @includeWhen(session('status'), 'partials.flash') {{-- opcional --}}

  <main class="py-4">
    @yield('content')
  </main>

  @stack('scripts') {{-- para @push('scripts') nas views --}}
</body>
</html>