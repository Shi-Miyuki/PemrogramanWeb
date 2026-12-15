<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran | SMK Coding</title>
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
        <h3>Formulir Pendaftaran</h3>

        <form action="proses-pendaftaran.php" method="POST">
            <table>
                <tr>
                    <td><label for="nama">Nama</label></td>
                    <td><input type="text" id="nama" name="nama" required></td>
                </tr>
                <tr>
                    <td><label for="alamat">Alamat</label></td>
                    <td><textarea id="alamat" name="alamat" required></textarea></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin</td>
                    <td>
                        <label><input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki</label>
                        <label><input type="radio" name="jenis_kelamin" value="Perempuan" required> perempuan</label>
                    </td>
                </tr>
                <tr>
                    <td><label for="agama">Agama</label></td>
                    <td>
                        <select id="agama" name="agama" required>
                            <option value="">-- Pilih Agama --</option>
                            <option value="Islam">Islam</option>
                            <option value="Kristen">Kristen</option>
                            <option value="Katolik">Katolik</option>
                            <option value="Hindu">Hindu</option>
                            <option value="Buddha">Buddha</option>
                            <option value="Konghucu">Konghucu</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="padding-top: 12px;">
                        <input type="submit" value="Daftar" name="daftar">
                    </td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
