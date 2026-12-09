<?php

use Core\Database;
use Core\Page;

$db = new Database();

$for_user = "";

$user_id = auth()->id;

if(!in_array(get_role(auth()->id)->role_id, [1,4]))
{
    $for_user = " AND id = $user_id";
}


$db->query = "SELECT * FROM users WHERE id > 2 $for_user";
$records = $db->exec('all');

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

return view('assessment/views/iku/index', [
    'records' => $records
]);