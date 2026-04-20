<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public function __construct() {
		parent::__construct();
	}

	public function index() {
		$data['buku'] = $this->db->where('stok >', 0)->get('buku')->result();
		$this->load->view('welcome_message', $data);
	}
}
