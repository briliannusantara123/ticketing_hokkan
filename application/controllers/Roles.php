<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Roles extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role(array('Admin IT'));
        $this->load->model('Role_model');
    }

    public function index() {
        $data['page_title'] = 'Role Management';
        $data['active_menu'] = 'roles';
        $data['roles'] = $this->Role_model->get_all();
        $this->render_page('master/roles', $data);
    }

    public function store() {
        $data = array(
            'name' => $this->input->post('name', TRUE),
            'description' => $this->input->post('description', TRUE)
        );
        $this->Role_model->insert($data);
        log_activity('CREATE_ROLE', 'Roles', 'Created role: ' . $data['name']);
        set_swal_alert('success', 'Created', 'Role added successfully.');
        redirect('roles');
    }

    public function update($id) {
        $data = array(
            'name' => $this->input->post('name', TRUE),
            'description' => $this->input->post('description', TRUE)
        );
        $this->Role_model->update($id, $data);
        log_activity('UPDATE_ROLE', 'Roles', 'Updated role #' . $id);
        set_swal_alert('success', 'Updated', 'Role updated successfully.');
        redirect('roles');
    }

    public function delete($id) {
        $this->Role_model->delete($id);
        log_activity('DELETE_ROLE', 'Roles', 'Deleted role #' . $id);
        set_swal_alert('success', 'Deleted', 'Role removed.');
        redirect('roles');
    }
}
