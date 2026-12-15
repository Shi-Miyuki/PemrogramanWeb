<?php
include_once("koneksi.php");
include_once("helpers.php");

mulai_session();

if (!empty($_SESSION['level'])) {
    header("Location: " . halaman_dashboard_by_level($_SESSION['level']));
    exit;
}

$pesan = $_GET['pesan'] ?? '';
$daftar_pesan = [
    'gagal'         => ['danger', 'Username atau password salah!'],
    'belum_login'   => ['warning', 'Silakan login terlebih dahulu untuk mengakses halaman.'],
    'akses_ditolak' => ['danger', 'Anda tidak memiliki hak akses ke halaman tersebut.'],
    'logout'        => ['success', 'Anda telah berhasil logout.'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Multi User | PPDB SMK Coding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="kotak-login">
            <h4 class="tulisan-login">PPDB SMK Coding</h4>
            <p class="text-center text-muted small mb-4">Silakan login sesuai akun Anda</p>

            <?php if (isset($daftar_pesan[$pesan])) : ?>
                <div class="alert alert-<?php echo $daftar_pesan[$pesan][0]; ?> py-2 small" role="alert">
                    <?php echo $daftar_pesan[$pesan][1]; ?>
                </div>
            <?php endif; ?>

            <form action="cek_login.php" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold">LOGIN</button>
            </form>

            <hr class="my-4">

            <div class="small text-muted">
                <div class="fw-semibold mb-1">Akun Demo:</div>
                <div>Admin: <code>admin</code> / <code>admin123</code></div>
                <div>Pegawai: <code>pegawai</code> / <code>pegawai123</code></div>
                <div>Pengurus: <code>pengurus</code> / <code>pengurus123</code></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
