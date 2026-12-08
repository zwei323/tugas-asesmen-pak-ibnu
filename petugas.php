<?php
require 'config.php';
$u = wajib('petugas');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (in_array($_POST['status'], ['Baru','Diproses','Selesai'], true))
        q('UPDATE complaints SET status=? WHERE id=?', [$_POST['status'], $_POST['id']]);
    go('petugas.php');
}
$rows = q('SELECT c.*,k.nama_kategori,p.nama FROM complaints c JOIN categories k ON k.id=c.category_id JOIN users p ON p.id=c.user_id ORDER BY c.id DESC')->fetchAll();
atas('Dashboard Petugas', $u); ringkasan($rows);
?>
<div class="table-responsive"><table class="table">
<tr><th>Nomor</th><th>Pelapor</th><th>Kategori</th><th>Pengaduan</th><th>Status</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['nomor_pengaduan']) ?><br><small><?= e($r['tanggal']) ?></small></td><td><?= e($r['nama']) ?></td><td><?= e($r['nama_kategori']) ?></td>
<td><b><?= e($r['judul']) ?></b><br><?= nl2br(e($r['isi'])) ?></td>
<td><?= badge($r['status']) ?><form method="post" class="mt-2"><?= token() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
<select class="form-select mb-1" name="status"><?php foreach (['Baru','Diproses','Selesai'] as $s): ?><option <?= $s === $r['status'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select>
<button class="btn btn-sm btn-primary">Simpan status</button></form></td></tr>
<?php endforeach ?>
</table></div>
