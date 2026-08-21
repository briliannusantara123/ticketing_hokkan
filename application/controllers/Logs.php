<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Logs extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role(array('Admin IT'));
        $this->load->model('Log_model');
        $this->load->model('User_model');
    }

    public function index() {
        $data['page_title'] = 'Audit Trail & Activity Logs';
        $data['active_menu'] = 'logs';

        $filters = array(
            'user_id' => $this->input->get('user_id', TRUE),
            'module' => $this->input->get('module', TRUE),
            'start_date' => $this->input->get('start_date', TRUE),
            'end_date' => $this->input->get('end_date', TRUE)
        );

        $data['logs'] = $this->Log_model->get_filtered($filters);
        $data['users'] = $this->User_model->get_all();
        $data['filters'] = $filters;

        $this->render_page('master/logs', $data);
    }
}
