<?php
error_reporting(0);
ini_set('display_errors', 0);

session_start();
include __DIR__ . '/conf/conf.php';
//include __DIR__ . '/conf/conf_medical_app.php';

// Ambil data setting instansi
$q = mysqli_query($conn, "SELECT * FROM setting LIMIT 1");
$setting = mysqli_fetch_assoc($q);

$nama_instansi = $setting['nama_instansi'] ?? '';
$alamat        = $setting['alamat_instansi'] ?? '';
$kabupaten     = $setting['kabupaten'] ?? '';
$propinsi      = $setting['propinsi'] ?? '';
$kontak        = $setting['kontak'] ?? '';
$email         = $setting['email'] ?? '';
$wallpaper     = !empty($setting['wallpaper']) 
    ? 'data:image/jpeg;base64,' . base64_encode($setting['wallpaper']) 
    : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login medical_app</title>
  <!-- AdminLTE CSS -->
  <link rel="stylesheet" href="vendor/adminlte/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="vendor/adminlte/dist/css/adminlte.min.css">
</head>

<body class="hold-transition login-page" 
      style="background-image:url('vendor/adminlte/dist/img/auth-bg.png'); 
             background-size:cover; 
             background-position:center;">

<div class="login-box">
  <div class="login-logo" 
       style="font-size:1.2rem; 
              font-weight:bold; 
              color:#FFD700; 
              text-shadow:1px 1px 3px rgba(0,0,0,0.7);">
    <b><?= htmlspecialchars($nama_instansi) ?></b>
  </div>

  <div class="card" style="background:rgba(255,255,255,0.2); backdrop-filter:blur(6px);">
    <div class="card-body login-card-body" style="background:rgba(255,255,255,0.3); border-radius:8px;">
      <p class="login-box-msg"><b>Silakan login untuk masuk ke MEDICAL APP</b></p>

      <form action="cek_login.php" method="post">
        <!-- Role -->
        <div class="input-group mb-3">
          <select name="role" id="role" class="form-control" required>
            <option value="">-- Pilih Role --</option>
            <option value="admin">Administrator</option>
            <option value="user">Kasir</option>
          </select>
          <div class="input-group-append">
            <div class="input-group-text"><i class="fas fa-key"></i></div>
          </div>
        </div>

        <!-- Username -->
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" autocomplete="off" required>
          <div class="input-group-append">
            <div class="input-group-text"><i class="fas fa-user"></i></div>
          </div>
        </div>

        <!-- Password -->
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" autocomplete="off" required>
          <div class="input-group-append">
            <div class="input-group-text"><i class="fas fa-lock"></i></div>
          </div>
        </div>

        <!-- Captcha Tanggal Lahir -->
        <div class="input-group mb-3" id="captchaBox" style="display:none;">
          <input type="text" name="tgl_lahir" id="tgl_lahir" class="form-control" placeholder="Tanggal Lahir (dd-mm-yyyy)" maxlength="10">
          <div class="input-group-append">
            <div class="input-group-text"><i class="fas fa-calendar"></i></div>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Login</button>
          </div>
        </div>
      </form>

      <?php if(isset($_GET['error']) && $_GET['error']!='unauthorized'): ?>
        <div class="alert alert-danger mt-3">
          <?php if($_GET['error']==1): ?>
            ❌ Username atau password salah.
          <?php elseif($_GET['error']==2): ?>
            ❌ Verifikasi tanggal lahir tidak sesuai.
          <?php elseif($_GET['error']==3): ?>
            ❌ User tidak memiliki hak akses kasir.
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <!-- Info Instansi -->
      <div class="mt-3 text-center" style="color:red; font-weight:bold; text-shadow:1px 1px 3px rgba(0,0,0,0.7);">
        <small>
          <?= htmlspecialchars($alamat) ?> - <?= htmlspecialchars($kabupaten) ?> - <?= htmlspecialchars($propinsi) ?><br>
          <?= htmlspecialchars($kontak) ?> | <?= htmlspecialchars($email) ?>
        </small>
      </div>
    </div>
  </div>
</div>

<!-- AdminLTE JS -->
<script src="vendor/adminlte/plugins/jquery/jquery.min.js"></script>
<script src="vendor/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/adminlte/dist/js/adminlte.min.js"></script>
<script>
  const roleSelect = document.getElementById('role');
  const captchaBox = document.getElementById('captchaBox');
  const tglInput   = document.getElementById('tgl_lahir');

  roleSelect.addEventListener('change', function() {
    if (this.value === 'admin') {
      captchaBox.style.display = 'none';
      tglInput.required = false;
      tglInput.value = '';
    } else {
      captchaBox.style.display = 'flex';
      tglInput.required = true;
    }
  });

  // autoformat tanggal lahir
  tglInput.addEventListener('input', function(e) {
    let val = e.target.value.replace(/\D/g, '');
    if (val.length >= 8) {
      let dd = val.substring(0,2);
      let mm = val.substring(2,4);
      let yyyy = val.substring(4,8);
      e.target.value = dd + '-' + mm + '-' + yyyy;
    }
  });

  window.addEventListener('load', function () {
    if(roleSelect.value === 'user'){
        captchaBox.style.display = 'flex';
        tglInput.required = true;
    }
  });
</script>
</body>
</html>
