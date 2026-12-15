<?php
include("config.php");

if (!isset($_GET['id'])) {
    header("Location: list-siswa.php");
    exit;
}

$id = (int)$_GET['id'];
$stmt = mysqli_prepare($db, "SELECT * FROM calon_siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$siswa = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$siswa) {
    die("Data tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Edit Siswa | SMK Coding</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        .box { border: 1px solid #333; padding: 20px 24px; width: 420px; }
        h3 { margin-top: 0; }
        table td { padding: 6px 8px 6px 0; vertical-align: top; }
        input[type="text"], textarea, select { width: 240px; padding: 4px; box-sizing: border-box; }
        textarea { height: 70px; }
        input[type="submit"] { padding: 6px 20px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="box">
        <h3>Formulir Edit Siswa</h3>

        <form action="proses-edit.php" method="POST">
            <input type="hidden" name="id" value="<?php echo (int)$siswa['id']; ?>">

            <table>
                <tr>
                    <td><label for="nama">Nama</label></td>
                    <td><input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($siswa['nama']); ?>" required></td>
                </tr>
                <tr>
                    <td><label for="alamat">Alamat</label></td>
                    <td><textarea id="alamat" name="alamat" required><?php echo htmlspecialchars($siswa['alamat']); ?></textarea></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>
                        <?php $jk = $siswa['jenis_kelamin']; ?>
                        <label><input type="radio" name="jenis_kelamin" value="Laki-laki" <?php echo ($jk === 'Laki-laki') ? 'checked' : ''; ?> required> Laki-laki</label>
                        <label><input type="radio" name="jenis_kelamin" value="Perempuan" <?php echo ($jk === 'Perempuan') ? 'checked' : ''; ?> required> perempuan</label>
                    </td>
                </tr>
                <tr>
                    <td><label for="agama">Agama</label></td>
                    <td>
                        <?php
                        $agama = $siswa['agama'];
                        $daftar_agama = ["Islam", "Kristen", "Katolik", "Hindu", "Buddha", "Konghucu"];
                        ?>
                        <select id="agama" name="agama" required>
                            <?php foreach ($daftar_agama as $opsi) : ?>
                                <option value="<?php echo $opsi; ?>" <?php echo ($agama === $opsi) ? 'selected' : ''; ?>>
                                    <?php echo $opsi; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 12px;">
                        <input type="submit" value="Simpan" name="simpan">
                        <a href="list-siswa.php" style="margin-left: 10px;">Batal</a>
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
