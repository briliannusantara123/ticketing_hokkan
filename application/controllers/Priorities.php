<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Priorities extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role(array('Admin IT'));
        $this->load->model('Priority_model');
    }

    public function index() {
        $data['page_title'] = 'Priority & SLA Management';
        $data['active_menu'] = 'priorities';
        $data['priorities'] = $this->Priority_model->get_all();
        $this->render_page('master/priorities', $data);
    }

    public function store() {
        $data = array(
            'name' => $this->input->post('name', TRUE),
            'level' => $this->input->post('level'),
            'sla_hours' => $this->input->post('sla_hours')
        );
        $this->Priority_model->insert($data);
        log_activity('CREATE_PRIORITY', 'Priorities', 'Created priority level: ' . $data['name']);
        set_swal_alert('success', 'Created', 'Priority level added.');
        redirect('priorities');
    }

    public function update($id) {
        $data = array(
            'name' => $this->input->post('name', TRUE),
            'level' => $this->input->post('level'),
            'sla_hours' => $this->input->post('sla_hours')
        );
        $this->Priority_model->update($id, $data);
        log_activity('UPDATE_PRIORITY', 'Priorities', 'Updated priority #' . $id);
        set_swal_alert('success', 'Updated', 'Priority level updated.');
        redirect('priorities');
    }

    public function delete($id) {
        $this->Priority_model->delete($id);
        log_activity('DELETE_PRIORITY', 'Priorities', 'Deleted priority #' . $id);
        set_swal_alert('success', 'Deleted', 'Priority level removed.');
        redirect('priorities');
    }
}
