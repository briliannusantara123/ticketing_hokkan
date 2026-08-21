<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Statuses extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role(array('Admin IT'));
        $this->load->model('Status_model');
    }

    public function index() {
        $data['page_title'] = 'Status Workflow Management';
        $data['active_menu'] = 'statuses';
        $data['statuses'] = $this->Status_model->get_all();
        $this->render_page('master/statuses', $data);
    }

    public function store() {
        $data = array(
            'code' => strtoupper($this->input->post('code', TRUE)),
            'name' => $this->input->post('name', TRUE),
            'badge_color' => $this->input->post('badge_color', TRUE),
            'description' => $this->input->post('description', TRUE),
			'type'	=> $this->input->post('type', TRUE)
        );
        $this->Status_model->insert($data);
        log_activity('CREATE_STATUS', 'Statuses', 'Created status: ' . $data['name']);
        set_swal_alert('success', 'Created', 'Status added.');
        redirect('statuses');
    }

    public function update($id) {
        $data = array(
            'code' => strtoupper($this->input->post('code', TRUE)),
            'name' => $this->input->post('name', TRUE),
            'badge_color' => $this->input->post('badge_color', TRUE),
            'description' => $this->input->post('description', TRUE),
			'type'	=> $this->input->post('type', TRUE)
        );
        $this->Status_model->update($id, $data);
        log_activity('UPDATE_STATUS', 'Statuses', 'Updated status #' . $id);
        set_swal_alert('success', 'Updated', 'Status updated.');
        redirect('statuses');
    }

    public function delete($id) {
        $this->Status_model->delete($id);
        log_activity('DELETE_STATUS', 'Statuses', 'Deleted status #' . $id);
        set_swal_alert('success', 'Deleted', 'Status removed.');
        redirect('statuses');
    }
}
