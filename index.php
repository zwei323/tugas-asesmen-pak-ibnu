<?php
require 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = q('SELECT * FROM users WHERE username=?', [$_POST['username'] ?? ''])->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id'];
        go($u['role'].'.php');
    }
    $error = 'Username atau password salah.';
}
atas('Selamat datang');
?>
<div class="masuk">
  <section class="sambut">
    <h2>Sampaikan keluhanmu, pantau sampai selesai</h2>
    <ol><li>Kirim pengaduan</li><li>Petugas memprosesnya</li><li>Lihat statusnya hingga selesai</li></ol>
  </section>
  <form method="post"><?= token() ?>
    <h2 class="h4 fw-bold mb-3">Masuk ke akunmu</h2>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif ?>
    <label class="form-label" for="u">Username</label>
    <input class="form-control mb-3" id="u" name="username" required>
    <label class="form-label" for="p">Password</label>
    <input class="form-control mb-4" id="p" type="password" name="password" required>
    <button class="btn btn-primary w-100">Masuk</button>
  </form>
</div>
