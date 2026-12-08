<?php
require 'config.php';
$u = wajib('admin');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0); $nama = trim($_POST['nama'] ?? '');
    if (isset($_POST['hapus'])) {
        try { q('DELETE FROM categories WHERE id=?', [$id]); go('kategori.php'); }
        catch (PDOException $x) { $error = 'Kategori sudah dipakai pengaduan, tidak bisa dihapus.'; }
    } elseif ($nama !== '') {
        $id ? q('UPDATE categories SET nama_kategori=? WHERE id=?', [$nama, $id]) : q('INSERT INTO categories (nama_kategori) VALUES (?)', [$nama]);
        go('kategori.php');
    }
}
atas('Kategori Pengaduan', $u);
if ($error) echo '<div class="alert alert-danger">'.$error.'</div>';
?>
<form method="post" class="card mb-4"><?= token() ?>
  <div class="d-flex gap-2"><input class="form-control" name="nama" maxlength="100" placeholder="Nama kategori baru" required><button class="btn btn-primary">Tambah</button></div>
</form>
<?php foreach (q('SELECT * FROM categories') as $k): ?>
<form method="post" class="d-flex gap-2 mb-2"><?= token() ?><input type="hidden" name="id" value="<?= $k['id'] ?>">
  <input class="form-control" name="nama" maxlength="100" value="<?= e($k['nama_kategori']) ?>" required>
  <button class="btn btn-primary">Simpan</button>
  <button class="btn btn-outline-danger" name="hapus" value="1" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
</form>
<?php endforeach ?>
