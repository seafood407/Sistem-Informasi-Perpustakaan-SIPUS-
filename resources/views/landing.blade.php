<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIPUS - Landing Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      scroll-behavior: smooth;
    }
    section {
      padding: 100px 0;
    }
    #hero {
      height: 100vh;
      background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
                  url("{{asset('adminlte/dist/img/perpus.jpg')}}") center/cover no-repeat;
      color: white;
      text-align: center;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#hero">SIPUS</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">

          <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#scan">Scan QR</a></li>

          @guest
            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
          @endguest

          @auth
            <li class="nav-item">
              <span class="nav-link text-info">Halo, {{ Auth::user()->name }} 👋</span>
            </li>
            <li class="nav-item">
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link nav-link text-danger" style="text-decoration:none;">Logout</button>
              </form>
            </li>
          @endauth

        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section id="hero">
    <div class="container">
      <h1 class="display-4 fw-bold">Sistem Informasi Perpustakaan</h1>
      <p class="lead">Solusi digital untuk pengelolaan buku, anggota, dan peminjaman.</p>
      <a href="#scan" class="btn btn-primary btn-lg mt-3">Scan QR Code</a>
    </div>
  </section>

  <!-- Scan QR -->
  <section id="scan">
    <div class="container text-center">
      <h2>Scan QR Anggota</h2>
      <p>Gunakan kamera untuk scan QR anggota perpustakaan</p>
        <button id="startScan" class="btn btn-primary mb-3">Mulai Scan QR</button>
        <div id="reader" style="width:300px; margin:20px auto; display:none;"></div>
        <p id="result" class="mt-3 text-success fw-bold"></p>

    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3">
    &copy; {{ date('Y') }} SIPUS. All rights reserved.
  </footer>

  <!-- Script -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/html5-qrcode/html5-qrcode.min.js"></script>
  <script>
document.getElementById("startScan").addEventListener("click", function() {
    let reader = document.getElementById("reader");
    reader.style.display = "block"; // tampilkan scanner

    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { fps: 10, qrbox: { width: 250, height: 250 } }
    );

    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    this.style.display = "none"; // sembunyikan tombol setelah diklik

    });
    </script>
  <script>
    function onScanSuccess(decodedText, decodedResult) {
        // tampilkan hasil scan
        document.getElementById("result").innerText = `QR Detected: ${decodedText}`;

        // redirect otomatis ke halaman info anggota
        window.location.href = "/anggota/" + decodedText + "/info";
    }

    function onScanFailure(error) {
        // console.log(`Scan error: ${error}`);
    }
</script>

</body>
</html>
