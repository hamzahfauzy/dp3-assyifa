<?php

use Core\Database;
use Core\Page;

$db = new Database;
$id = $_GET['id'];
$db->query = "SELECT 
                tasks.*
              FROM tasks
              WHERE tasks.id = $id";

$task = $db->exec('single');

$isPelaksana = $db->exists('task_users', [
    'user_id' => auth()->id,
    'task_id' => $id
]);

$db->query = "SELECT users.name nama_pelaksana FROM task_users LEFT JOIN users ON users.id = task_users.user_id WHERE task_id = $id";
$pelaksana = $db->exec('all');

$db->query = "SELECT task_files.*, users.name uploaded_name FROM task_files 
LEFT JOIN media ON media.name = task_files.file_url 
LEFT JOIN users ON users.id = media.created_by
WHERE task_files.task_id = $id";
$files = $db->exec('all');

$db->query = "SELECT task_comments.*, commenter.name as commenter_name FROM task_comments JOIN users commenter ON commenter.id = task_comments.user_id WHERE task_comments.task_id = $id";
$comments = $db->exec('all');

$logs = $db->all('task_logs', [
    'task_id' => $id
]);

// page section
$title = 'Detail Instruksi Kinerja';
Page::setActive("assessment.tasks");
Page::setTitle($title);
Page::setModuleName($title);
Page::setBreadcrumbs([
    [
        'url' => routeTo('/'),
        'title' => __('crud.label.home')
    ],
    [
        'url' => routeTo('crud/index', ['table' => 'tasks']),
        'title' => 'Instruksi Kinerja'
    ],
    [
        'title' => $title
    ]
]);

return view('assessment/views/tasks/detail', [
    'task' => $task,
    'comments' => $comments,
    'isPelaksana' => $isPelaksana,
    'pelaksana' => $pelaksana,
    'files' => $files,
    'logs' => $logs
]);