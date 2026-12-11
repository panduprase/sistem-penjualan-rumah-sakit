<?php
require __DIR__ . '/includes/init.php';
$qs = trim($_GET['q'] ?? '');
$p = [];
$where = '';
if ($qs !== '') { $where = ' WHERE p.no_nota LIKE ? OR ps.nama LIKE ?'; $p = ['%' . $qs . '%', '%' . $qs . '%']; }
$data = rows("SELECT p.id, p.no_nota, p.tanggal, p.total, p.metode, ps.nama pasien, d.nama dokter FROM penjualan p JOIN pasien ps ON ps.id=p.pasien_id LEFT JOIN dokter d ON d.id=p.dokter_id$where ORDER BY p.id DESC LIMIT 300", $p);
page_header('Riwayat Penjualan');
?>
<div class="toolbar"><form method="get"><input class="in" name="q" placeholder="Cari no. nota / pasien" value="<?= e($qs) ?>" style="width:240px"><button class="btn ghost">Cari</button></form><a class="btn" href="transaksi.php">+ Transaksi Baru</a></div>
<div class="tblwrap"><table class="tbl"><thead><tr><th>No. Nota</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th><th>Metode</th><th class="r">Total</th><th></th></tr></thead><tbody>
<?php foreach ($data as $r): ?><tr><td><?= e($r['no_nota']) ?></td><td><?= e(date('d/m/Y H:i', strtotime($r['tanggal']))) ?></td><td><?= e($r['pasien']) ?></td><td><?= e($r['dokter'] ?: '-') ?></td><td><?= e($r['metode']) ?></td><td class="r"><?= rupiah($r['total']) ?></td><td class="r"><a class="btn sm ghost" href="nota.php?id=<?= (int)$r['id'] ?>">Nota</a></td></tr><?php endforeach; ?>
<?php if (!$data): ?><tr><td colspan="7">Belum ada transaksi.</td></tr><?php endif; ?>
</tbody></table></div>
<?php page_footer();
