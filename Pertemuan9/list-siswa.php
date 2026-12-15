<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Siswa Yang Sudah Mendaftar | SMK Coding</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        .box { border: 1px solid #333; padding: 20px 24px; width: 420px; }
        h3 { margin-top: 0; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #333; padding: 6px 8px; text-align: left; }
        thead { background-color: #cccccc; }
    </style>
</head>
<body>
    <div class="box">
        <h3>Siswa yang sudah mendaftar</h3>

        <a href="form-daftar.php">Tambah baru</a>

        <table>
            <thead>
                <tr>
                    <th>no</th>
                    <th>Nama</th>
                    <th>tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT id, nama FROM calon_siswa ORDER BY id ASC";
                $query = mysqli_query($db, $sql);
                $no = 1;

                while ($siswa = mysqli_fetch_assoc($query)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . htmlspecialchars($siswa['nama']) . "</td>";
                    echo "<td>";
                    echo "<a href='form-edit.php?id=" . (int)$siswa['id'] . "'>Edit</a> - ";
                    echo "<a href='hapus.php?id=" . (int)$siswa['id'] . "' onclick=\"return confirm('Yakin ingin menghapus data ini?')\">hapus</a>";
                    echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <p style="margin-bottom: 0;"><a href="index.php">Kembali ke Menu</a></p>
    </div>
</body>
</html>
