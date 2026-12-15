<?php
$level_login = $_SESSION['level'] ?? '';
$bisa_edit   = in_array($level_login, ['admin', 'pegawai'], true);
$bisa_hapus  = ($level_login === 'admin');
$kolom_total = ($bisa_edit || $bisa_hapus) ? 9 : 8;
?>
<div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>No. Daftar</th>
                <th>Nama</th>
                <th>JK</th>
                <th>Sekolah Asal</th>
                <th>Jurusan</th>
                <th>Status</th>
                <?php if ($bisa_edit || $bisa_hapus) : ?>
                    <th>Tindakan</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($pendaftar_list)) : ?>
                <tr>
                    <td colspan="<?php echo $kolom_total; ?>" class="text-center text-muted py-4">Belum ada data pendaftar.</td>
                </tr>
            <?php else : ?>
                <?php $no = 1; ?>
                <?php foreach ($pendaftar_list as $siswa) : ?>
                    <?php
                    $jk_singkat   = ($siswa['jenis_kelamin'] === 'Laki-laki') ? 'L' : 'P';
                    $badge_status = kelas_badge_status($siswa['status_pendaftaran']);
                    $foto_path    = (!empty($siswa['foto']) && is_file(__DIR__ . '/uploads/' . $siswa['foto']))
                        ? 'uploads/' . rawurlencode($siswa['foto'])
                        : '';
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td>
                            <?php if ($foto_path !== '') : ?>
                                <a href="<?php echo $foto_path; ?>" target="_blank">
                                    <img src="<?php echo $foto_path; ?>" alt="Foto" class="foto-thumb">
                                </a>
                            <?php else : ?>
                                <span class="text-muted small">-</span>
                            <?php endif; ?>
                        </td>
                        <td><code><?php echo htmlspecialchars($siswa['no_pendaftaran']); ?></code></td>
                        <td><?php echo htmlspecialchars($siswa['nama']); ?></td>
                        <td><?php echo $jk_singkat; ?></td>
                        <td><?php echo htmlspecialchars($siswa['sekolah_asal']); ?></td>
                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($siswa['kode_jurusan']); ?></span></td>
                        <td><span class="badge <?php echo $badge_status; ?>"><?php echo htmlspecialchars($siswa['status_pendaftaran']); ?></span></td>
                        <?php if ($bisa_edit || $bisa_hapus) : ?>
                            <td>
                                <?php if ($bisa_edit) : ?>
                                    <a href="form-edit.php?id=<?php echo (int)$siswa['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <?php endif; ?>
                                <?php if ($bisa_hapus) : ?>
                                    <a href="hapus.php?id=<?php echo (int)$siswa['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
