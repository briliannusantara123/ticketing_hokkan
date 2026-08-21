<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    protected $user_id;
    protected $username;
    protected $role_id;
    protected $role_name;
    protected $department_id;
    protected $user_data;

    public function __construct() {
        parent::__construct();
        
        // Load default models & libraries
        $this->load->library('session');
        $this->load->database();
        $this->load->helper('url');
        $this->load->helper('app_helper');
        
        // Enforce login check (except on public controllers like Auth)
        $this->check_auth();
    }

    protected function check_auth() {
        // Controllers that bypass auth check
        $public_controllers = array('auth');
        $current_controller = strtolower($this->router->fetch_class());

        if (!in_array($current_controller, $public_controllers)) {
            if (!$this->session->userdata('logged_in')) {
                set_swal_alert('warning', 'Session Expired', 'Please login to access the application.');
                redirect('auth');
            }

            $this->user_data = $this->session->userdata('user');
            $this->user_id = $this->user_data['id'];
            $this->username = $this->user_data['username'];
            $this->role_id = $this->user_data['role_id'];
            $this->role_name = $this->user_data['role_name'];
            $this->department_id = isset($this->user_data['department_id']) ? $this->user_data['department_id'] : NULL;
        }
    }

    protected function check_role($allowed_roles = array()) {
        if (empty($allowed_roles)) return TRUE;
        
        if (!in_array($this->role_name, $allowed_roles)) {
            log_activity('UNAUTHORIZED_ACCESS', $this->router->fetch_class(), 'Access denied to ' . current_url());
            set_swal_alert('error', 'Access Denied', 'You do not have permission to access this module.');
            redirect('dashboard');
        }
    }

    protected function render_page($view, $data = array(), $return = FALSE) {
        // Shared template variables
        $data['current_user'] = $this->user_data;
        $data['app_name'] = $this->get_setting('app_name', 'IT Request Management System');
        $data['company_name'] = $this->get_setting('company_name', 'TicketHokkan');
        $data['active_menu'] = isset($data['active_menu']) ? $data['active_menu'] : $this->router->fetch_class();
        $data['page_title'] = isset($data['page_title']) ? $data['page_title'] : 'Dashboard';

        $data['header'] = $this->load->view('layouts/header', $data, TRUE);
        $data['sidebar'] = $this->load->view('layouts/sidebar', $data, TRUE);
        $data['footer'] = $this->load->view('layouts/footer', $data, TRUE);
        $data['content'] = $this->load->view($view, $data, TRUE);

        return $this->load->view('layouts/main', $data, $return);
    }

    protected function get_setting($key, $default = '') {
        $row = $this->db->get_where('settings', array('setting_key' => $key))->row();
        return $row ? $row->setting_value : $default;
    }

    protected function json_output($status, $message, $data = array()) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'status' => $status,
                'message' => $message,
                'data' => $data
            )));
    }
}
