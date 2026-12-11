<?php
require __DIR__ . '/includes/init.php';
crud([
    'table' => 'dokter', 'title' => 'Data Dokter',
    'fields' => ['nama' => ['label' => 'Nama Dokter', 'required' => true], 'spesialis' => ['label' => 'Spesialis']],
    'search' => ['nama', 'spesialis'], 'order' => 'nama ASC',
]);
