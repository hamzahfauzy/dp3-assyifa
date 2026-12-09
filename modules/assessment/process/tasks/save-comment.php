<?php

use Core\Database;

$db = new Database;
$data = $_POST;
unset($data['_token']);
$data['user_id'] = auth()->id;
$db->insert('task_comments', $data);

header('location: '.routeTo('assessment/tasks/detail',['id' => $data['task_id']]));
die;