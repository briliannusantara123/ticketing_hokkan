<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		$this->load->view('welcome_message');
	}

	public function test_create()
	{
		// Mock session
		$this->session->set_userdata('logged_in', TRUE);
		$this->session->set_userdata('user', array(
			'id' => 3,
			'username' => 'requestor',
			'email' => 'user@tickethokkan.com',
			'full_name' => 'Andi Requestor',
			'role_id' => 3,
			'role_name' => 'Requestor',
			'department_id' => 2,
			'department_name' => 'HR'
		));
		
		// Load Requests controller
		require_once APPPATH . 'core/MY_Controller.php';
		require_once APPPATH . 'controllers/Requests.php';
		$req = new Requests();
		$req->create();
	}
}
