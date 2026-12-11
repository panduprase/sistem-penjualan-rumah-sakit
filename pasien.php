<?php
require __DIR__ . '/includes/init.php';
crud([
    'table' => 'pasien', 'title' => 'Data Pasien',
    'fields' => [
        'no_rm' => ['label' => 'No. Rekam Medis', 'required' => true],
        'nama' => ['label' => 'Nama Pasien', 'required' => true],
        'jk' => ['label' => 'Jenis Kelamin', 'type' => 'select', 'required' => true, 'options' => ['L' => 'Laki-laki', 'P' => 'Perempuan']],
        'tgl_lahir' => ['label' => 'Tanggal Lahir', 'type' => 'date'],
        'telepon' => ['label' => 'Telepon'],
        'alamat' => ['label' => 'Alamat', 'type' => 'textarea'],
    ],
    'list' => ['no_rm', 'nama', 'jk', 'tgl_lahir', 'telepon'], 'search' => ['no_rm', 'nama', 'telepon'], 'order' => 'nama ASC',
]);
