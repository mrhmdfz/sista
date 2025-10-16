<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Users_model extends CI_Model
{
    private $your_table = 'tbl_users';
    private $your_table_id = 'id_user';

    public function __construct()
    {
        parent::__construct();
    }

    public function getAll()
    {
        return $this->db->get($this->your_table)->result_array();
    }

    public function insert($data)
    {
        $this->db->insert($this->your_table, $data);
    }

    public function update($data, $id)
    {
        $this->db->update($this->your_table, $data, [$this->your_table_id => $id]);
    }

    public function delete($id)
    {
        $this->db->delete($this->your_table, [$this->your_table_id => $id]);
    }

    public function getById($id)
    {
        return $this->db->get_where($this->your_table, [$this->your_table_id => $id])->row_array();
    }

    public function check_username_exists($username)
    {
        $query = $this->db->get_where($this->your_table, ['username' => $username]);
        return $query->num_rows() > 0;
    }

    public function getPhotoByDosenId($id_dosen)
    {
        $this->db->select('u.photo');
        $this->db->from('tbl_users u');
        $this->db->join('tbl_dosen d', 'd.id_user = u.id_user');
        $this->db->where('d.id_dosen', $id_dosen);
        $row = $this->db->get()->row_array();
        return $row ? $row['photo'] : null;
    }
    
}