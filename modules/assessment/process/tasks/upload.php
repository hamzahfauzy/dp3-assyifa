<?php

use Core\Database;
use Core\Page;
use Core\Request;
use Modules\Default\Libraries\Sdk\Media;

if(Request::isMethod('POST'))
{
    $uploadedFile = $_FILES['files'];
    $files = Media::multipleUpload($uploadedFile);
    
    $db = new Database;
    $filename = [];
    foreach($files as $file)
    {
        $filename[] = $file->name;
        $db->insert('task_files', [
            'file_name' => $file->original_name,
            'file_url'  => $file->name,
            'task_id' => $_POST['task_id']
        ]);
    }

    $db->insert('task_logs',[
        'task_id' => $_POST['task_id'],
        'description' => auth()->name . ' telah mengunggah berkas '.implode(', ',$filename).' pada '.date('j F Y, H:i')
    ]);

    header('location: '.routeTo('assessment/tasks/detail',['id' => $_POST['task_id']]));
    die();
}