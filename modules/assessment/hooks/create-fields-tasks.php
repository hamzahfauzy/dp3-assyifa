<?php

$options = ['Semua' => 'ALL'];
$db = new \Core\Database;
$users = $db->all('users');
foreach($users as $user)
{
    $options[$user->name] = $user->id;
}

$fields['users'] = [
    'label' => 'Pelaksana',
    'type' => 'options:'.json_encode($options),
    'attr' => [
        'multiple' => true
    ]
];

return $fields;