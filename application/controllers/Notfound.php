<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notfound extends CI_Controller {

	public function index()
	{
		$data = Config('Halaman tidak tersedia');
		$this->load->view('notfound', $data);
	}
}