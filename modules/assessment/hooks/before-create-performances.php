<?php

$_POST['users'] = $data['users'];

unset($data['users']);

if(empty($data['parameter_id']))
{
    unset($data['parameter_id']);
}

if(empty($data['actual_target']))
{
    unset($data['actual_target']);
}

if(empty($data['indicator_id']) || $data['indicator_id'] == '- Pilih Parameter -')
{
    unset($data['indicator_id']);
}