<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Request_model');
        $this->load->model('Log_model');
    }

    public function index() {
        $user_id = $this->user_id;
        $dept_id = $this->department_id;
        $role = $this->role_name;

        $data['page_title'] = 'Dashboard Overview';
        $data['active_menu'] = 'dashboard';
        
        // Counter Statistics
        $data['counts'] = $this->Request_model->get_dashboard_counts($user_id, $dept_id, $role);
        
        // Recent Requests
        $filters = array();
        if ($role === 'Requestor') {
            $filters['requestor_id'] = $user_id;
        } elseif ($role === 'Manager') {
            $filters['department_id'] = $dept_id;
        }
        $data['recent_requests'] = array_slice($this->Request_model->get_filtered($filters), 0, 5);

        // Chart Data
        $data['chart_type'] = $this->Request_model->get_chart_by_type();
        $data['chart_status'] = $this->Request_model->get_chart_by_status();

        // Recent Audit Activity Logs
        $data['recent_activities'] = $this->Log_model->get_recent(8);

        $this->render_page('dashboard/index', $data);
    }
}
