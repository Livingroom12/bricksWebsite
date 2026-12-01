<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') - Shree Brick Works</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@700;800&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
<link href="{{ asset('css/brick.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark panel-nav">
  <div class="container">
    <span class="navbar-brand brand">Shree <span>Brick</span> Works</span>
    <div class="d-flex align-items-center gap-3 text-white">
      @if(auth()->user()->role === 'admin')
        <a class="text-reset text-decoration-none" href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a class="text-reset text-decoration-none" href="{{ route('admin.drivers') }}">Drivers</a>
      @endif
      <span class="small opacity-75">{{ auth()->user()->name }}</span>
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Logout</button></form>
    </div>
  </div>
</nav>
<main class="container py-4">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @yield('content')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
