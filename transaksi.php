<?php
require __DIR__ . '/includes/init.php';
$pasien = rows("SELECT id, no_rm, nama FROM pasien ORDER BY nama");
$dokter = rows("SELECT id, nama, spesialis FROM dokter ORDER BY nama");
$layanan = rows("SELECT id, kode, nama, tarif AS harga FROM layanan ORDER BY nama");
$obat = rows("SELECT id, kode, nama, harga, stok FROM obat WHERE stok>0 ORDER BY nama");
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = (int)post('pasien_id');
    $did = (int)post('dokter_id');
    $metode = post('metode', 'Tunai');
    $bayar = (float)post('bayar');
    $jenis = $_POST['jenis'] ?? [];
    $iid = $_POST['item_id'] ?? [];
    $qty = $_POST['qty'] ?? [];
    if (!val("SELECT id FROM pasien WHERE id=?", [$pid])) { $err[] = 'Pilih pasien terlebih dahulu.'; }
    if ($did && !val("SELECT id FROM dokter WHERE id=?", [$did])) { $err[] = 'Dokter tidak valid.'; }
    if (!in_array($metode, ['Tunai', 'Transfer', 'BPJS/Asuransi'], true)) { $err[] = 'Metode pembayaran tidak valid.'; }
    $items = [];
    $need = [];
    foreach ($jenis as $i => $j) {
        $id = (int)($iid[$i] ?? 0);
        $n = (int)($qty[$i] ?? 0);
        if ($n < 1 || !$id) { continue; }
        $r = null;
        if ($j === 'layanan') {
            $r = row("SELECT id, nama, tarif AS harga FROM layanan WHERE id=?", [$id]);
        } elseif ($j === 'obat') {
            $r = row("SELECT id, nama, harga FROM obat WHERE id=?", [$id]);
            if ($r) { $need[$id] = ($need[$id] ?? 0) + $n; }
        }
        if ($r) { $items[] = ['jenis' => $j, 'id' => $id, 'nama' => $r['nama'], 'harga' => (float)$r['harga'], 'qty' => $n]; }
    }
    if (!$items) { $err[] = 'Tambahkan minimal satu layanan atau obat.'; }
    $total = 0;
    foreach ($items as $it) { $total += $it['harga'] * $it['qty']; }
    if (!$err && $bayar < $total) { $err[] = 'Jumlah bayar kurang dari total tagihan.'; }
    if (!$err) {
        try {
            $pdo->beginTransaction();
            foreach ($need as $oid => $n) {
                $s = val("SELECT stok FROM obat WHERE id=? FOR UPDATE", [$oid]);
                if ($s === null || (int)$s < $n) { throw new RuntimeException('Stok obat tidak mencukupi untuk salah satu item.'); }
            }
            $no = next_no('RS', 'penjualan', 'no_nota');
            q("INSERT INTO penjualan (no_nota, tanggal, pasien_id, dokter_id, total, bayar, kembali, metode, user_id) VALUES (?,NOW(),?,?,?,?,?,?,?)",
              [$no, $pid, $did ? $did : null, $total, $bayar, $bayar - $total, $metode, $_SESSION['user']['id']]);
            $nid = (int)$pdo->lastInsertId();
            foreach ($items as $it) {
                q("INSERT INTO penjualan_item (penjualan_id, jenis, item_id, nama, harga, qty, subtotal) VALUES (?,?,?,?,?,?,?)",
                  [$nid, $it['jenis'], $it['id'], $it['nama'], $it['harga'], $it['qty'], $it['harga'] * $it['qty']]);
            }
            foreach ($need as $oid => $n) { q("UPDATE obat SET stok=stok-? WHERE id=?", [$n, $oid]); }
            $pdo->commit();
            flash('Transaksi ' . $no . ' berhasil disimpan.');
            redirect('nota.php?id=' . $nid);
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            $err[] = ($ex instanceof RuntimeException) ? $ex->getMessage() : 'Transaksi gagal disimpan.';
        }
    }
}
page_header('Transaksi Penjualan');
if ($err) { echo '<div class="alert err">' . implode('<br>', array_map('e', $err)) . '</div>'; }
?>
<form method="post" class="card form"><?= csrf_field() ?>
  <div class="grid2">
    <div><label>Pasien *</label><select name="pasien_id" required><option value="">- pilih pasien -</option>
      <?php foreach ($pasien as $p): ?><option value="<?= (int)$p['id'] ?>"><?= e($p['no_rm'] . ' - ' . $p['nama']) ?></option><?php endforeach; ?></select></div>
    <div><label>Dokter</label><select name="dokter_id"><option value="">- tanpa dokter -</option>
      <?php foreach ($dokter as $d): ?><option value="<?= (int)$d['id'] ?>"><?= e($d['nama'] . ' (' . $d['spesialis'] . ')') ?></option><?php endforeach; ?></select></div>
    <div><label>Metode Bayar</label><select name="metode"><option>Tunai</option><option>Transfer</option><option>BPJS/Asuransi</option></select></div>
  </div>
  <h3>Rincian</h3>
  <div class="tblwrap"><table class="tbl" id="tb"><thead><tr><th>Jenis</th><th>Item</th><th class="r">Harga</th><th>Qty</th><th class="r">Subtotal</th><th></th></tr></thead><tbody></tbody></table></div>
  <div class="actions"><button type="button" class="btn ghost" onclick="addRow('layanan')">+ Layanan</button><button type="button" class="btn ghost" onclick="addRow('obat')">+ Obat</button></div>
  <div class="sum">
    <div>Total<b id="tot">Rp 0</b></div>
    <div>Bayar<input class="in mono" type="number" min="0" step="any" name="bayar" id="bayar" oninput="calc()" required style="width:170px;text-align:right"></div>
    <div>Kembali<b id="kem">Rp 0</b></div>
  </div>
  <div class="actions"><button class="btn">Simpan &amp; Cetak Nota</button></div>
</form>
<script>
var DATA = { layanan: <?= json_encode($layanan, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT) ?>, obat: <?= json_encode($obat, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_QUOT) ?> };
function addRow(j) {
  var opts = DATA[j].map(function (x) {
    return '<option value="' + x.id + '" data-h="' + x.harga + '">' + esc(x.nama) + (j === 'obat' ? ' (stok ' + x.stok + ')' : '') + '</option>';
  }).join('');
  if (!opts) { alert('Data ' + j + ' belum tersedia.'); return; }
  var tr = document.createElement('tr');
  tr.innerHTML = '<td><input type="hidden" name="jenis[]" value="' + j + '">' + (j === 'obat' ? 'Obat' : 'Layanan') + '</td>' +
    '<td><select class="in" name="item_id[]" onchange="calc()">' + opts + '</select></td><td class="r h">-</td>' +
    '<td><input class="in" type="number" name="qty[]" value="1" min="1" style="width:80px" oninput="calc()"></td><td class="r s">-</td>' +
    '<td><button type="button" class="btn sm danger" onclick="this.closest(\'tr\').remove();calc()">&times;</button></td>';
  document.querySelector('#tb tbody').appendChild(tr);
  calc();
}
function calc() {
  var t = 0;
  document.querySelectorAll('#tb tbody tr').forEach(function (tr) {
    var sel = tr.querySelector('select');
    var h = parseFloat(sel.options[sel.selectedIndex].getAttribute('data-h')) || 0;
    var q = parseInt(tr.querySelector('input[name="qty[]"]').value, 10) || 0;
    tr.querySelector('.h').textContent = rp(h);
    tr.querySelector('.s').textContent = rp(h * q);
    t += h * q;
  });
  document.getElementById('tot').textContent = rp(t);
  var b = parseFloat(document.getElementById('bayar').value) || 0;
  document.getElementById('kem').textContent = rp(Math.max(0, b - t));
}
addRow('layanan');
</script>
<?php page_footer();
