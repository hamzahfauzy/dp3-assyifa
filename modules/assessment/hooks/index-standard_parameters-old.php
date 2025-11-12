<?php

$having = "";

// $filter['record_type'] = 'IKT';

if($filter)
{
    $filter_query = [];
    foreach($filter as $f_key => $f_value)
    {
        $filter_query[] = "$f_key = '$f_value'";
    }

    $filter_query = implode(' AND ', $filter_query);

    $having = (empty($having) ? 'HAVING ' : ' AND ') . $filter_query;
}

$where = $where ." ". $having;

$this->db->query = "SELECT * FROM $this->table $where ORDER BY ".$col_order." ".$order[0]['dir'];

$total = $this->db->exec('exists');

$this->db->query .= " LIMIT $start,$length";
$data  = $this->db->exec('all');

return compact('total', 'data');