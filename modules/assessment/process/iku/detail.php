<?php

use Core\Database;
use Core\Page;

$db = new Database();
$user_id = $_GET['user_id'];
$db->query = "SELECT * FROM users WHERE id = $user_id";
$user = $db->exec('single');
$records = [
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember',
];

Page::setTitle("Indikator Kinerja Utama");
Page::setModuleName("Asesmen");
Page::setBreadcrumbs([
    [
        'url' => routeTo('/'),
        'title' => __('crud.label.home')
    ],
    [
        'title' => 'Kinerja'
    ],
    [
        'title' => 'Indikator Kinerja Utama'
    ]
]);

return view('assessment/views/iku/detail', [
    'records' => $records,
    'user' => $user
]);