<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi & Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
    }
    .container {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      padding: 40px;
      margin-top: 50px;
      margin-bottom: 50px;
    }
    .card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .card-header {
      border-radius: 10px 10px 0 0 !important;
      font-weight: bold;
    }
    .form-control {
      border-radius: 8px;
    }
    .btn {
      border-radius: 8px;
      font-weight: bold;
    }
    h3 {
      color: #333;
      font-weight: bold;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<div class="container py-5">
  <h1 class="text-center mb-5"><i class="bi bi-person-circle"></i> Sistem Profil Mahasiswa</h1>

  <div class="row">
    <!-- REGISTRASI -->
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-header bg-primary text-white">Registrasi</div>
        <div class="card-body">
          <form action="proses.php" method="POST">
            <input type="hidden" name="aksi" value="regis">

            <div class="mb-3">
              <label for="nim" class="form-label"><i class="bi bi-card-text"></i> NIM</label>
              <input class="form-control" id="nim" name="nim" placeholder="Masukkan NIM" required>
            </div>
            <div class="mb-3">
              <label for="nama" class="form-label"><i class="bi bi-person"></i> Nama</label>
              <input class="form-control" id="nama" name="nama" placeholder="Masukkan Nama" required>
            </div>
            <div class="mb-3">
              <label for="no_hp" class="form-label"><i class="bi bi-phone"></i> No HP</label>
              <input class="form-control" id="no_hp" name="no_hp" placeholder="Masukkan No HP" required>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label"><i class="bi bi-envelope"></i> Email</label>
              <input class="form-control" id="email" name="email" type="email" placeholder="Masukkan Email" required>
            </div>
            <div class="mb-3">
              <label for="sandi" class="form-label"><i class="bi bi-lock"></i> Password</label>
              <input class="form-control" id="sandi" name="sandi" type="password" placeholder="Masukkan Password" required>
            </div>
            <div class="mb-3">
              <label for="tgl_lahir" class="form-label"><i class="bi bi-calendar"></i> Tanggal Lahir</label>
              <input class="form-control" id="tgl_lahir" name="tgl_lahir" type="date" required>
            </div>
            <div class="mb-3">
              <label for="alamat" class="form-label"><i class="bi bi-house"></i> Alamat</label>
              <textarea class="form-control" id="alamat" name="alamat" placeholder="Masukkan Alamat"></textarea>
            </div>
            <div class="mb-4">
              <label for="prodi" class="form-label"><i class="bi bi-mortarboard"></i> Program Studi</label>
              <input class="form-control" id="prodi" name="prodi" placeholder="Masukkan Program Studi" required>
            </div>

            <button class="btn btn-primary w-100"><i class="bi bi-person-plus"></i> Daftar</button>
          </form>
        </div>
      </div>
    </div>

    <!-- LOGIN -->
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-header bg-success text-white">Login</div>
        <div class="card-body">
          <form action="proses.php" method="POST">
            <input type="hidden" name="aksi" value="login">

            <div class="mb-3">
              <label for="login_nim" class="form-label"><i class="bi bi-card-text"></i> NIM</label>
              <input class="form-control" id="login_nim" name="nim" placeholder="Masukkan NIM" required>
            </div>
            <div class="mb-3">
              <label for="login_sandi" class="form-label"><i class="bi bi-lock"></i> Password</label>
              <input class="form-control" id="login_sandi" name="sandi" type="password" placeholder="Masukkan Password" required>
            </div>

            <button class="btn btn-success w-100"><i class="bi bi-box-arrow-in-right"></i> Login</button>
          </form>
        </div>
      </div>
    </div>

  </div>
</div>

</body>
</html>
