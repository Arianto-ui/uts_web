<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>UTS Pem Web</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .card-biodata { border: 0; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,.08); overflow: hidden; min-height: 686px; }
    .card-biodata .foto { width: 100%; height: 416px; object-fit: cover; object-position: top; background: #e9ecef; }
    .card-biodata .card-body { display: flex; flex-direction: column; }
    .card-biodata .deskripsi { font-size: .875rem; color: #555; }
    .card-biodata .aksi { margin-top: auto; border-top: 1px solid #dee2e6; padding-top: 1rem; }
    .card-tambah { align-items: center; justify-content: center; text-decoration: none; }
    .btn-tambah {
      width: 115px; height: 115px; border-radius: 50%; border: 0;
      background: linear-gradient(135deg, #6fbf6f 0%, #8fd08f 35%, #5fae5f 60%, #7cc47c 100%);
      color: #fff; font-size: 4rem; font-weight: 200; line-height: 1;
      display: flex; align-items: center; justify-content: center;
      box-shadow: 0 2px 6px rgba(0,0,0,.2); transition: transform .15s;
    }
    .btn-tambah:hover { transform: scale(1.06); }
    footer .nav-link { color: #555; }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg bg-body-tertiary">
    <div class="container-fluid px-3">
      <a class="navbar-brand" href="#">UTS Pem Web</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Features</a></li>
          <li class="nav-item"><a class="nav-link" href="#">(Arianto | Muhammad Riza Saputra Idris)</a></li>
          <li class="nav-item"><a class="nav-link disabled" aria-disabled="true">(24010410006 | 24010410020)</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container mt-4">

    <!-- ALERT -->
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      Biodata berhasil diperbarui.
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>

    <!-- DAFTAR BIODATA -->
    <div class="row g-3">

      <!-- Kartu tambah -->
      <div class="col-md-4">
        <div class="card card-biodata card-tambah h-100 d-flex">
          <a href="tambah.php" class="btn-tambah" title="Tambah biodata">+</a>
        </div>
      </div>

      <!-- Kartu 1 -->
      <div class="col-md-4">
        <div class="card card-biodata h-100">
          <img class="foto" alt="Foto rizki eka prasodjo" src="https://i.pinimg.com/originals/8b/5f/3b/8b5f3ba566ca9211bddeaa810ec93e65.jpg">
          <div class="card-body">
            <h5 class="card-title fw-bold mb-1">rizki eka prasodjo</h5>
            <p class="deskripsi">12.11.5866 merupakan master dari uts ini dengan tugas membuat front-end dan mengirimkannya ke grup</p>
            <div class="aksi d-flex gap-2">
              <a href="edit.php?id=1" class="btn btn-outline-primary btn-sm">Edit</a>
              <a href="hapus.php?id=1" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus biodata ini?')">Hapus</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Kartu 2 -->
      <div class="col-md-4">
        <div class="card card-biodata h-100">
          <img class="foto" alt="Foto andi agus salim" src="https://placehold.co/600x600?text=Foto+2">
          <div class="card-body">
            <h5 class="card-title fw-bold mb-1">andi agus salim</h5>
            <p class="deskripsi">dengan NIM 12.11.6018 merupakan pegawai dan mempunyai tugas mengerjakan back-end pada UTS ini</p>
            <div class="aksi d-flex gap-2">
              <a href="edit.php?id=2" class="btn btn-outline-primary btn-sm">Edit</a>
              <a href="hapus.php?id=2" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus biodata ini?')">Hapus</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </main>

  <!-- FOOTER -->
  <footer class="container mt-5 pt-4 pb-4">
    <ul class="nav justify-content-center pb-3 mb-3 border-bottom">
      <li class="nav-item"><a href="#" class="nav-link px-2">Home</a></li>
      <li class="nav-item"><a href="#" class="nav-link px-2">Features</a></li>
      <li class="nav-item"><a href="#" class="nav-link px-2">Pricing</a></li>
      <li class="nav-item"><a href="#" class="nav-link px-2">FAQs</a></li>
      <li class="nav-item"><a href="#" class="nav-link px-2">About</a></li>
    </ul>
    <p class="text-center text-body-secondary mb-0">
      © 2026 Dibuat Sejujurjurnya Oleh Team (Arianto(24010410006)) dan (Muhammad Riza Saputra Idris(24010410020)) Tanpa Mencotek dari Tim Lain
    </p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
