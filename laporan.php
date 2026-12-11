<?php
require __DIR__ . '/includes/init.php';
$dari = $_GET['dari'] ?? date('Y-m-01');
$sampai = $_GET['sampai'] ?? date('Y-m-d');
$data = rows("SELECT p.no_nota, p.tanggal, p.total, p.metode, ps.nama pasien FROM penjualan p JOIN pasien ps ON ps.id=p.pasien_id WHERE DATE(p.tanggal) BETWEEN ? AND ? ORDER BY p.tanggal", [$dari, $sampai]);
$jenis = rows("SELECT i.jenis, COUNT(*) baris, SUM(i.qty) qty, SUM(i.subtotal) total FROM penjualan_item i JOIN penjualan p ON p.id=i.penjualan_id WHERE DATE(p.tanggal) BETWEEN ? AND ? GROUP BY i.jenis", [$dari, $sampai]);
$sum = 0;
foreach ($data as $r) { $sum += $r['total']; }
page_header('Laporan Penjualan');
?>
<div class="toolbar"><form method="get">Dari <input class="in" type="date" name="dari" value="<?= e($dari) ?>"> sampai <input class="in" type="date" name="sampai" value="<?= e($sampai) ?>"><button class="btn">Tampilkan</button></form><button class="btn ghost" onclick="window.print()">Cetak</button></div>
<div class="stats"><?php stat_box('Jumlah transaksi', count($data)); stat_box('Total pendapatan', rupiah($sum));
foreach ($jenis as $j) { stat_box('Pendapatan ' . $j['jenis'], rupiah($j['total'])); } ?></div>
<div class="tblwrap"><table class="tbl"><thead><tr><th>No. Nota</th><th>Tanggal</th><th>Pasien</th><th>Metode</th><th class="r">Total</th></tr></thead><tbody>
<?php foreach ($data as $r): ?><tr><td><?= e($r['no_nota']) ?></td><td><?= e(date('d/m/Y H:i', strtotime($r['tanggal']))) ?></td><td><?= e($r['pasien']) ?></td><td><?= e($r['metode']) ?></td><td class="r"><?= rupiah($r['total']) ?></td></tr><?php endforeach; ?>
<?php if (!$data): ?><tr><td colspan="5">Tidak ada transaksi pada periode ini.</td></tr><?php endif; ?>
</tbody><tfoot><tr><td colspan="4" class="r">Total</td><td class="r"><?= rupiah($sum) ?></td></tr></tfoot></table></div>
<?php page_footer();
