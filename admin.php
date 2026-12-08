<?php
require 'config.php';
$u = wajib('admin');
$rows = ambil();
$total = count($rows);
$status = array_merge(['Baru'=>0,'Diproses'=>0,'Selesai'=>0], array_count_values(array_column($rows, 'status')));
$kat = array_count_values(array_column($rows, 'nama_kategori')); arsort($kat);
$bulan = [];
foreach (array_reverse($rows) as $r) { $b = substr($r['tanggal'], 0, 7); $bulan[$b] = ($bulan[$b] ?? 0) + 1; }
atas('Dashboard Admin', $u); ringkasan($rows);
?>
<div class="card mb-4">
  <h2 class="h5">Analisis data</h2>
  <?php if ($total): ?>
  <ul class="mb-0">
    <li>Total pengaduan: <b><?= $total ?></b></li>
    <li>Tingkat penyelesaian: <b><?= round($status['Selesai'] / $total * 100) ?>%</b></li>
    <li>Belum selesai: <b><?= $total - $status['Selesai'] ?></b> pengaduan</li>
    <li>Kategori terbanyak: <b><?= e(implode(', ', array_keys($kat, max($kat)))) ?></b> (<?= max($kat) ?> pengaduan)</li>
  </ul>
  <?php else: ?><p class="mb-0">Belum ada pengaduan untuk dianalisis.</p><?php endif ?>
</div>
<div class="row g-4">
  <div class="col-md-5"><div class="card"><h2 class="h6">Status</h2><canvas id="s"></canvas></div></div>
  <div class="col-md-7"><div class="card mb-4"><h2 class="h6">Per kategori</h2><canvas id="k"></canvas></div>
  <div class="card"><h2 class="h6">Per bulan</h2><canvas id="b"></canvas></div></div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
function grafik(id, type, data, warna) {
  new Chart(document.getElementById(id), { type,
    data: { labels: Object.keys(data), datasets: [{ label: 'Jumlah', data: Object.values(data), backgroundColor: warna, borderColor: '#127c71' }] },
    options: type === 'doughnut' ? {} : { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } });
}
grafik('s', 'doughnut', <?= json_encode($status) ?>, ['#f2b630','#2f6fd6','#25955a']);
grafik('k', 'bar', <?= json_encode((object)$kat, JSON_HEX_TAG) ?>, '#127c71');
grafik('b', 'line', <?= json_encode((object)$bulan) ?>, '#127c71');
</script>
