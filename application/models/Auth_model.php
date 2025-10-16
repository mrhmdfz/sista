<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth_model extends CI_Model
{
    private $your_table = 'tbl_users';
    private $your_table_id = 'id_user';
    
    public function __construct()
    {
        parent::__construct();
    }

    public function getByUsername($username)
    {
        return $this->db->get_where($this->your_table, ['username' => $username]);
    }

    public function updatePassword($id_user, $newHash)
    {
        return $this->db->update($this->your_table, ['password' => $newHash], ['id_user' => $id_user]);
    }
}