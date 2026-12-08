<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
$db = new PDO('mysql:host=localhost;dbname=pengaduan_sekolah;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$_SESSION['token'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
    exit('Sesi formulir tidak valid. Muat ulang halaman.');
}
function q($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES); }
function token() { return '<input type="hidden" name="token" value="'.$_SESSION['token'].'">'; }
function go($url) { header("Location: $url"); exit; }
function wajib($role) {
    // role dibaca ulang dari database agar perubahan akun langsung berlaku
    $u = q('SELECT id,nama,role FROM users WHERE id=?', [$_SESSION['uid'] ?? 0])->fetch();
    if (!$u) go('index.php');
    if ($u['role'] !== $role) { http_response_code(403); exit('Akses ditolak. <a href="index.php">Kembali</a>'); }
    return $u;
}
function atas($judul, $u = null) {
    echo '<!doctype html><html lang="id"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>'.e($judul).'</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet"><link href="style.css" rel="stylesheet">
<body><nav class="navbar navbar-dark "><div class="container"><span class="navbar-brand">Pengaduan Layanan Sekolah</span>';
    if ($u) echo '<span class="text-white">'.e($u['nama']).' ('.e($u['role']).') <a class="btn btn-sm btn-light ms-2" href="logout.php">Keluar</a></span>';
    echo '</div></nav>';
    if ($u && $u['role'] === 'admin') {
        echo '<div class="container menu">';
        foreach (['admin'=>'Dashboard','data'=>'Data pengaduan','kategori'=>'Kategori','laporan'=>'Laporan','akun'=>'Akun'] as $f=>$t)
            echo '<a class="btn btn-sm '.(basename($_SERVER['PHP_SELF']) === "$f.php" ? 'btn-primary' : 'btn-light').'" href="'.$f.'.php">'.$t.'</a> ';
        echo '</div>';
    }
    echo '<main class="container py-4"><h1 class="h3">'.e($judul).'</h1>';
}
function ringkasan($rows) {
    $n = array_count_values(array_column($rows, 'status'));
    echo '<div class="ringkas">';
    foreach (['Baru','Diproses','Selesai'] as $st) echo '<div class="'.$st.'">'.$st.'<b>'.($n[$st] ?? 0).'</b></div>';
    echo '</div>';
}
function badge($s) { return '<span class="status '.e($s).'">'.e($s).'</span>'; }
function ambil($dari = '', $sampai = '', $status = '') {
    return q("SELECT c.*,k.nama_kategori,p.nama FROM complaints c JOIN categories k ON k.id=c.category_id JOIN users p ON p.id=c.user_id
      WHERE (?='' OR DATE(c.tanggal)>=?) AND (?='' OR DATE(c.tanggal)<=?) AND (?='' OR c.status=?) ORDER BY c.id DESC",
      [$dari,$dari,$sampai,$sampai,$status,$status])->fetchAll();
}
function tabel($rows) {
    echo '<div class="table-responsive"><table class="table"><tr><th>Nomor</th><th>Tanggal</th><th>Pelapor</th><th>Kategori</th><th>Pengaduan</th><th>Status</th></tr>';
    foreach ($rows as $r) echo '<tr><td>'.e($r['nomor_pengaduan']).'</td><td>'.e($r['tanggal']).'</td><td>'.e($r['nama']).'</td><td>'.e($r['nama_kategori']).'</td><td><b>'.e($r['judul']).'</b><br>'.nl2br(e($r['isi'])).'</td><td>'.badge($r['status']).'</td></tr>';
    if (!$rows) echo '<tr><td colspan="6">Belum ada pengaduan.</td></tr>';
    echo '</table></div>';
}
