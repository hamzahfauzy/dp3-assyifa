<?php

use Core\Database;

$db = new Database;
$task = $db->single('tasks', [
    'id' => $_POST['task_id']
]);
$db->update('tasks', [
    'status' => 'SELESAI',
], [
    'id' => $_POST['task_id']
]);

$db->insert('task_logs', [
    'task_id' => $task->id,
    'description' => 'Status Instruksi kerja diubah dari '.$task->status.' menjadi SELESAI oleh '.auth()->name.' pada '.date('j F Y, H:i')
]);

header('location: '.routeTo('assessment/tasks/detail',['id' => $task->id]));