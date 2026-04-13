<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rental Kamera & Camping</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f5f7fa;">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">Rental Kamera & Camping</a>

    <div>
      <a class="nav-link d-inline mx-2" href="/home">Home</a>
      <a class="nav-link d-inline mx-2" href="/product">Product</a>
      <a class="nav-link d-inline mx-2" href="/about">About</a>
      <a class="nav-link d-inline mx-2" href="/login">Login</a>
    </div>
  </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">
    @yield('content')
</div>

<!-- FOOTER -->
<footer class="text-center mt-5 p-3 bg-white shadow-sm">
    <p>© 2026 Rental Kamera & Camping</p>
</footer>

</body>
</html>