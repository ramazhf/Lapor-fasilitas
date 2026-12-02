<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LaporFasilitas')</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 960px; margin: 24px auto; padding: 0 16px; line-height: 1.5; }
        nav { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #ddd; }
        nav a { text-decoration: none; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; vertical-align: top; }
        th { background: #f4f4f4; }
        .alert-success { background: #e6f4ea; border: 1px solid #34a853; padding: 10px 12px; margin-bottom: 14px; }
        .field { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input[type="text"], select, textarea { width: 100%; max-width: 480px; padding: 8px; box-sizing: border-box; }
        button { padding: 6px 12px; cursor: pointer; }
        .actions { display: flex; gap: 8px; align-items: center; }
        .error { color: #b00020; font-size: 0.9em; margin-top: 4px; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ url('/') }}">Beranda</a>
        <a href="{{ route('categories.index') }}">Kategori</a>
        <a href="{{ route('locations.index') }}">Lokasi</a>
        @if (Route::has('reports.index'))
            <a href="{{ route('reports.index') }}">Laporan</a>
        @endif
    </nav>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</body>
</html>