<?php
require 'config.php';
$u = wajib('admin');
$dari = $_GET['dari'] ?? ''; $sampai = $_GET['sampai'] ?? '';
$rows = ambil($dari, $sampai);
atas('Laporan Pengaduan', $u);
?>
<form class="card mb-4 cetak-sembunyi"><div class="row g-2 align-items-end">
  <label class="col-md">Dari tanggal<input class="form-control" type="date" name="dari" value="<?= e($dari) ?>"></label>
  <label class="col-md">Sampai tanggal<input class="form-control" type="date" name="sampai" value="<?= e($sampai) ?>"></label>
  <div class="col-md-auto"><button class="btn btn-primary">Tampilkan</button> <button type="button" class="btn btn-light" onclick="print()">Cetak / PDF</button></div>
</div></form>
<p>Periode: <?= e($dari ?: 'awal') ?> sampai <?= e($sampai ?: 'sekarang') ?>. Total: <?= count($rows) ?> pengaduan.</p>
<?php ringkasan($rows); tabel($rows);
