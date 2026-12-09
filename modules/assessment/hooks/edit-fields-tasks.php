<?php

$id = $_GET['id'];
$options = ['Semua' => 'ALL'];
$db = new \Core\Database;
$users = $db->all('users');
foreach($users as $user)
{
    $options[$user->name] = $user->id;
}

$db->query = "SELECT users.id, users.name nama_pelaksana FROM task_users LEFT JOIN users ON users.id = task_users.user_id WHERE task_id = $id";
$pelaksana = $db->exec('all');

$fields['users'] = [
    'label' => 'Pelaksana',
    'type' => 'options:'.json_encode($options),
    'value' => array_map(function($p){
        return $p->id;
    }, $pelaksana),
    'attr' => [
        'multiple' => true
    ]
];

return $fields;