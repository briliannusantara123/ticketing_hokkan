<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Departments extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role(array('Admin IT'));
        $this->load->model('Department_model');
    }

    public function index() {
        $data['page_title'] = 'Department Management';
        $data['active_menu'] = 'departments';
        $data['departments'] = $this->Department_model->get_all();
        $this->render_page('master/departments', $data);
    }

    public function store() {
        $data = array(
            'code' => strtoupper($this->input->post('code', TRUE)),
            'name' => $this->input->post('name', TRUE),
            'description' => $this->input->post('description', TRUE)
        );
        $this->Department_model->insert($data);
        log_activity('CREATE_DEPARTMENT', 'Departments', 'Created department: ' . $data['name']);
        set_swal_alert('success', 'Created', 'Department added.');
        redirect('departments');
    }

    public function update($id) {
        $data = array(
            'code' => strtoupper($this->input->post('code', TRUE)),
            'name' => $this->input->post('name', TRUE),
            'description' => $this->input->post('description', TRUE)
        );
        $this->Department_model->update($id, $data);
        log_activity('UPDATE_DEPARTMENT', 'Departments', 'Updated department #' . $id);
        set_swal_alert('success', 'Updated', 'Department updated.');
        redirect('departments');
    }

    public function delete($id) {
        $this->Department_model->delete($id);
        log_activity('DELETE_DEPARTMENT', 'Departments', 'Deleted department #' . $id);
        set_swal_alert('success', 'Deleted', 'Department removed.');
        redirect('departments');
    }
}
