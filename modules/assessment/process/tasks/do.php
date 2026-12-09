<?php

use Core\Database;

$db = new Database;
$task = $db->single('tasks', [
    'id' => $_GET['id']
]);
$db->update('tasks', [
    'status' => $_GET['status'],
], [
    'id' => $_GET['id']
]);

$db->insert('task_logs', [
    'task_id' => $task->id,
    'description' => 'Status Instruksi kerja diubah dari '.$task->status.' menjadi '.$_GET['status'].' oleh '.auth()->name.' pada '.date('j F Y, H:i')
]);

header('location: '.routeTo('assessment/tasks/detail',['id' => $_GET['id']]));