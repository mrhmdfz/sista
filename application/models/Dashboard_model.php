<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function totalRow($table)
    {
        return $this->db->count_all($table);
    }
    
    public function countFiltered($table, $where)
    {
        return $this->db->where($where)->from($table)->count_all_results();
    }

}