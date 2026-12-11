<?php
require __DIR__ . '/includes/init.php';
$id = (int)($_GET['id'] ?? 0);
$p = row("SELECT p.*, ps.nama pasien, ps.no_rm, d.nama dokter FROM penjualan p JOIN pasien ps ON ps.id=p.pasien_id LEFT JOIN dokter d ON d.id=p.dokter_id WHERE p.id=?", [$id]);
if (!$p) { http_response_code(404); die('Nota tidak ditemukan.'); }
$it = rows("SELECT * FROM penjualan_item WHERE penjualan_id=? ORDER BY id", [$id]);
page_header('Nota ' . $p['no_nota']);
?>
<div class="nota">
  <div class="head"><h2>RUMAH SAKIT</h2><div class="muted">Nota Penjualan Layanan &amp; Obat</div></div>
  <div class="meta">
    <div>No. Nota: <b><?= e($p['no_nota']) ?></b></div><div>Tanggal: <?= e(date('d/m/Y H:i', strtotime($p['tanggal']))) ?></div>
    <div>Pasien: <?= e($p['pasien']) ?> (<?= e($p['no_rm']) ?>)</div><div>Dokter: <?= e($p['dokter'] ?: '-') ?></div>
  </div>
  <table class="tbl"><thead><tr><th>Item</th><th class="r">Harga</th><th class="r">Qty</th><th class="r">Subtotal</th></tr></thead><tbody>
  <?php foreach ($it as $r): ?><tr><td><?= e($r['nama']) ?> <span class="muted">(<?= e($r['jenis']) ?>)</span></td><td class="r"><?= rupiah($r['harga']) ?></td><td class="r"><?= (int)$r['qty'] ?></td><td class="r"><?= rupiah($r['subtotal']) ?></td></tr><?php endforeach; ?>
  </tbody><tfoot>
    <tr><td colspan="3" class="r">Total</td><td class="r"><?= rupiah($p['total']) ?></td></tr>
    <tr><td colspan="3" class="r">Bayar (<?= e($p['metode']) ?>)</td><td class="r"><?= rupiah($p['bayar']) ?></td></tr>
    <tr><td colspan="3" class="r">Kembali</td><td class="r"><?= rupiah($p['kembali']) ?></td></tr>
  </tfoot></table>
  <p class="muted" style="text-align:center;margin-bottom:0">Semoga lekas sembuh. Terima kasih.</p>
</div>
<div class="actions noprint" style="justify-content:center"><button class="btn" onclick="window.print()">Cetak</button><a class="btn ghost" href="transaksi.php">Transaksi Baru</a><a class="btn ghost" href="riwayat.php">Riwayat</a></div>
<?php page_footer();
