<?php
require 'config.php';
$u = wajib('pelapor');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul']); $isi = trim($_POST['isi']);
    if ($judul !== '' && $isi !== '') {
        q('INSERT INTO complaints (user_id,category_id,judul,isi,tanggal) VALUES (?,?,?,?,?)',
          [$u['id'], $_POST['category_id'], $judul, $isi, date('Y-m-d H:i:s')]);
        $id = $db->lastInsertId();
        q('UPDATE complaints SET nomor_pengaduan=? WHERE id=?', ['PGD-'.date('Ymd').'-'.str_pad($id, 4, '0', STR_PAD_LEFT), $id]);
    }
    go('pelapor.php');
}
$rows = q('SELECT c.*,k.nama_kategori FROM complaints c JOIN categories k ON k.id=c.category_id WHERE c.user_id=? ORDER BY c.id DESC', [$u['id']])->fetchAll();
atas('Dashboard Pelapor', $u); ringkasan($rows);
?>
<form method="post" class="card card-body mb-4"><?= token() ?>
  <h2 class="h5">Buat pengaduan</h2>
  <select class="form-select mb-2" name="category_id" required>
    <option value="">Pilih kategori</option>
    <?php foreach (q('SELECT * FROM categories') as $k): ?><option value="<?= $k['id'] ?>"><?= e($k['nama_kategori']) ?></option><?php endforeach ?>
  </select>
  <input class="form-control mb-2" name="judul" maxlength="150" placeholder="Judul" required>
  <textarea class="form-control mb-2" name="isi" placeholder="Isi pengaduan" required></textarea>
  <button class="btn btn-primary">Kirim pengaduan</button>
</form>
<div class="table-responsive"><table class="table">
<tr><th>Nomor</th><th>Tanggal</th><th>Kategori</th><th>Pengaduan</th><th>Status</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['nomor_pengaduan']) ?></td><td><?= e($r['tanggal']) ?></td><td><?= e($r['nama_kategori']) ?></td>
<td><b><?= e($r['judul']) ?></b><br><?= nl2br(e($r['isi'])) ?></td><td><?= badge($r['status']) ?></td></tr>
<?php endforeach ?>
</table></div>
