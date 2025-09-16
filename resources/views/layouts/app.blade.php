<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pharm WMS</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  <style>
    body{font-family: system-ui, -apple-system, Segoe UI, Roboto, 'Noto Kufi Arabic', Arial, sans-serif;}
    .container{max-width:1200px;margin:0 auto;padding:1rem;}
    .grid{display:grid;grid-template-columns:240px 1fr;gap:1rem;}
    .card{border:1px solid #e5e7eb;border-radius:12px;padding:1rem;margin-bottom:1rem;background:#fff;}
    .muted{color:#6b7280;font-size:.9rem}
    .btn{display:inline-block;padding:.5rem 1rem;border-radius:.5rem;border:1px solid #e5e7eb;background:#111827;color:#fff;text-decoration:none}
    .btn-light{background:#f3f4f6;color:#111827}
    .table{width:100%;border-collapse:collapse}
    .table th,.table td{border-bottom:1px solid #eee;padding:.5rem;text-align:right}
    .ok{background:#ecfdf5;color:#065f46;padding:.5rem;border-radius:.5rem;margin-bottom:1rem}
  </style>
</head>
<body class="bg-gray-50">
  <div class="container">
    <div class="grid">
      @include('partials.sidebar')
      <main>
        @if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
        @yield('content')
      </main>
    </div>
  </div>
</body>
</html>
