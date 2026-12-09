<?php

use Core\Database;

$db = new Database;
$users = $_POST['users'];

if(in_array('ALL', $users))
{
    $users = [];
    $allUsers = $db->all('users');
    foreach($allUsers as $user)
    {
        $users[] = $user->id;
    }

}

$db->delete('task_users',[
    'task_id' => $data->id
]);

foreach($users as $user){
    $db->insert('task_users', [
        'task_id' => $data->id,
        'user_id' => $user
    ]);
}

$db->insert('task_logs', [
    'task_id' => $data->id,
    'description' => 'Instruksi kerja dibuat oleh '.auth()->name.' pada '.date('j F Y, H:i')
]);