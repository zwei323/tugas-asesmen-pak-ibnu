<?php
require 'config.php';
$u = wajib('admin');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id']; $nama = trim($_POST['nama']); $user = trim($_POST['username']);
    $pass = $_POST['password']; $role = $id === (int)$u['id'] ? 'admin' : $_POST['role'];
    if ($nama === '' || $user === '' || (!$id && $pass === '') || !in_array($role, ['pelapor','petugas','admin'], true)) {
        $error = 'Lengkapi data. Password wajib untuk akun baru.';
    } else try {
        if ($id) {
            q('UPDATE users SET nama=?,username=?,role=? WHERE id=?', [$nama, $user, $role, $id]);
            if ($pass !== '') q('UPDATE users SET password=? WHERE id=?', [password_hash($pass, PASSWORD_DEFAULT), $id]);
        } else {
            q('INSERT INTO users (nama,username,password,role) VALUES (?,?,?,?)', [$nama, $user, password_hash($pass, PASSWORD_DEFAULT), $role]);
        }
        go('akun.php');
    } catch (PDOException $x) { $error = 'Gagal menyimpan. Username mungkin sudah dipakai.'; }
}
$edit = q('SELECT * FROM users WHERE id=?', [$_GET['edit'] ?? 0])->fetch() ?: ['id'=>0,'nama'=>'','username'=>'','role'=>'pelapor'];
atas('Kelola Akun', $u);
if ($error) echo '<div class="alert alert-danger">'.$error.'</div>';
?>
<form method="post" action="akun.php" class="card card-body mb-4"><?= token() ?>
  <h2 class="h5"><?= $edit['id'] ? 'Ubah akun' : 'Tambah akun' ?></h2>
  <input type="hidden" name="id" value="<?= $edit['id'] ?>">
  <input class="form-control mb-2" name="nama" placeholder="Nama" value="<?= e($edit['nama']) ?>" required>
  <input class="form-control mb-2" name="username" placeholder="Username" value="<?= e($edit['username']) ?>" required>
  <input class="form-control mb-2" type="password" name="password" placeholder="Password (kosongkan jika tidak diubah)">
  <select class="form-select mb-2" name="role"><?php foreach (['pelapor','petugas','admin'] as $r): ?><option <?= $r === $edit['role'] ? 'selected' : '' ?>><?= $r ?></option><?php endforeach ?></select>
  <button class="btn btn-primary">Simpan akun</button>
</form>
<div class="table-responsive"><table class="table"><tr><th>Nama</th><th>Username</th><th>Role</th><th>Aksi</th></tr>
<?php foreach (q('SELECT * FROM users') as $r): ?>
<tr><td><?= e($r['nama']) ?></td><td><?= e($r['username']) ?></td><td><?= e($r['role']) ?></td><td><a href="?edit=<?= $r['id'] ?>">Ubah</a></td></tr>
<?php endforeach ?>
</table></div>
