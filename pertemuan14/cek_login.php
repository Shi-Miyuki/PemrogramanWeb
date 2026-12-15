<?php
include_once("koneksi.php");
include_once("helpers.php");

mulai_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header("Location: index.php?pesan=gagal");
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT id, nama, username, password, level FROM user WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($data && password_verify($password, $data['password'])) {
    session_regenerate_id(true);
    $_SESSION['user_id']  = (int)$data['id'];
    $_SESSION['nama']     = $data['nama'];
    $_SESSION['username'] = $data['username'];
    $_SESSION['level']    = $data['level'];

    $tujuan = halaman_dashboard_by_level($data['level']);
    header("Location: " . $tujuan);
    exit;
}

header("Location: index.php?pesan=gagal");
exit;
