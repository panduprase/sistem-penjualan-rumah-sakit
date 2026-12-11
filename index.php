<?php
require __DIR__ . '/includes/init.php';
$hari = row("SELECT COUNT(*) n, COALESCE(SUM(total),0) t FROM penjualan WHERE DATE(tanggal)=CURDATE()");
$bulan = row("SELECT COALESCE(SUM(total),0) t FROM penjualan WHERE YEAR(tanggal)=YEAR(CURDATE()) AND MONTH(tanggal)=MONTH(CURDATE())");
$menipis = rows("SELECT kode, nama, stok FROM obat WHERE stok<=20 ORDER BY stok ASC LIMIT 8");
$last = rows("SELECT p.id, p.no_nota, p.tanggal, p.total, ps.nama pasien FROM penjualan p JOIN pasien ps ON ps.id=p.pasien_id ORDER BY p.id DESC LIMIT 6");
page_header('Dashboard');
echo '<div class="stats">';
stat_box('Transaksi hari ini', $hari['n']);
stat_box('Pendapatan hari ini', rupiah($hari['t']));
stat_box('Pendapatan bulan ini', rupiah($bulan['t']));
stat_box('Total pasien', val("SELECT COUNT(*) FROM pasien"));
echo '</div><div class="grid2"><div><h3>Transaksi Terakhir</h3><div class="tblwrap"><table class="tbl"><thead><tr><th>Nota</th><th>Pasien</th><th class="r">Total</th></tr></thead><tbody>';
foreach ($last as $r) { echo '<tr><td><a href="nota.php?id=' . (int)$r['id'] . '">' . e($r['no_nota']) . '</a></td><td>' . e($r['pasien']) . '</td><td class="r">' . rupiah($r['total']) . '</td></tr>'; }
if (!$last) { echo '<tr><td colspan="3">Belum ada transaksi.</td></tr>'; }
echo '</tbody></table></div></div><div><h3>Stok Obat Menipis (&le; 20)</h3><div class="tblwrap"><table class="tbl"><thead><tr><th>Kode</th><th>Obat</th><th class="r">Stok</th></tr></thead><tbody>';
foreach ($menipis as $r) { echo '<tr><td>' . e($r['kode']) . '</td><td>' . e($r['nama']) . '</td><td class="r">' . badge($r['stok'], $r['stok'] == 0 ? 'bad' : 'warn') . '</td></tr>'; }
if (!$menipis) { echo '<tr><td colspan="3">Semua stok aman.</td></tr>'; }
echo '</tbody></table></div></div></div>';
page_footer();
