<?php
require 'config.php';
$u = wajib('admin');
$st = $_GET['status'] ?? '';
atas('Data Pengaduan', $u);
echo '<p>';
foreach ([''=>'Semua','Baru'=>'Baru','Diproses'=>'Diproses','Selesai'=>'Selesai'] as $v=>$t)
    echo '<a class="btn btn-sm '.($v === $st ? 'btn-primary' : 'btn-light').'" href="?status='.$v.'">'.$t.'</a> ';
echo '</p>';
tabel(ambil('', '', $st));
