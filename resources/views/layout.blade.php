<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Penjualan Baju</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a href="{{ route('produk.index') }}" class="navbar-brand">🧥 Penjualan Baju</a>
    </div>
  </nav>
  <div class="container mt-4">
    @yield('content')
  </div>
</body>
</html>
