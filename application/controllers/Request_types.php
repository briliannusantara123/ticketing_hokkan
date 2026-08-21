<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_types extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role(array('Admin IT'));
        $this->load->model('Request_type_model');
    }

    public function index() {
        $data['page_title'] = 'Request Types Management';
        $data['active_menu'] = 'request_types';
        $data['types'] = $this->Request_type_model->get_all();
        $this->render_page('master/request_types', $data);
    }

    public function store() {
        $data = array(
            'code' => strtoupper($this->input->post('code', TRUE)),
            'name' => $this->input->post('name', TRUE),
            'description' => $this->input->post('description', TRUE)
        );
        $this->Request_type_model->insert($data);
        log_activity('CREATE_TYPE', 'Request Types', 'Created request type: ' . $data['name']);
        set_swal_alert('success', 'Created', 'Request type added.');
        redirect('request_types');
    }

    public function update($id) {
        $data = array(
            'code' => strtoupper($this->input->post('code', TRUE)),
            'name' => $this->input->post('name', TRUE),
            'description' => $this->input->post('description', TRUE)
        );
        $this->Request_type_model->update($id, $data);
        log_activity('UPDATE_TYPE', 'Request Types', 'Updated request type #' . $id);
        set_swal_alert('success', 'Updated', 'Request type updated.');
        redirect('request_types');
    }

    public function delete($id) {
        $this->Request_type_model->delete($id);
        log_activity('DELETE_TYPE', 'Request Types', 'Deleted type #' . $id);
        set_swal_alert('success', 'Deleted', 'Request type removed.');
        redirect('request_types');
    }
}
