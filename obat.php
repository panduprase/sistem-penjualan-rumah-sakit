<?php
require __DIR__ . '/includes/init.php';
crud([
    'table' => 'obat', 'title' => 'Data Obat',
    'fields' => [
        'kode' => ['label' => 'Kode', 'required' => true],
        'nama' => ['label' => 'Nama Obat', 'required' => true],
        'satuan' => ['label' => 'Satuan', 'required' => true],
        'harga' => ['label' => 'Harga Jual (Rp)', 'type' => 'number', 'required' => true, 'min' => 0, 'fmt' => 'rupiah'],
        'stok' => ['label' => 'Stok', 'type' => 'number', 'required' => true, 'min' => 0],
    ],
    'search' => ['kode', 'nama'], 'order' => 'nama ASC',
]);
