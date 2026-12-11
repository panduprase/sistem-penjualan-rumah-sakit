<?php
require __DIR__ . '/includes/init.php';
crud([
    'table' => 'layanan', 'title' => 'Layanan / Tindakan',
    'fields' => [
        'kode' => ['label' => 'Kode', 'required' => true],
        'nama' => ['label' => 'Nama Layanan', 'required' => true],
        'tarif' => ['label' => 'Tarif (Rp)', 'type' => 'number', 'required' => true, 'min' => 0, 'fmt' => 'rupiah'],
    ],
    'search' => ['kode', 'nama'], 'order' => 'kode ASC',
]);
