<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employees extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role(array('Admin IT'));
        $this->load->model('Employee_model');
        $this->load->model('Department_model');
        $this->load->model('User_model');
    }

    public function index() {
        $data['page_title'] = 'Employee Management';
        $data['active_menu'] = 'employees';
        $data['employees'] = $this->Employee_model->get_all();
        $data['departments'] = $this->Department_model->get_all();
        $data['users'] = $this->User_model->get_all();
        $this->render_page('master/employees', $data);
    }

    public function store() {
        $this->form_validation->set_rules('user_id', 'User', 'required|integer|is_unique[employees.user_id]');
        $this->form_validation->set_rules('department_id', 'Department', 'required|integer');
        $this->form_validation->set_rules('nip', 'NIP', 'required|trim|is_unique[employees.nip]');
        $this->form_validation->set_rules('position', 'Position', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[active,inactive]');

        if ($this->form_validation->run() == FALSE) {
            set_swal_alert('error', 'Validation Error', validation_errors());
            redirect('employees');
        } else {
            $insert_data = array(
                'user_id' => $this->input->post('user_id'),
                'department_id' => $this->input->post('department_id'),
                'nip' => $this->input->post('nip', TRUE),
                'position' => $this->input->post('position', TRUE),
                'status' => $this->input->post('status'),
                'created_at' => date('Y-m-d H:i:s')
            );
            $this->Employee_model->insert($insert_data);
            log_activity('CREATE_EMPLOYEE', 'Employees', 'Created employee for user #' . $insert_data['user_id']);
            set_swal_alert('success', 'Employee Added', 'New employee has been added successfully.');
            redirect('employees');
        }
    }

    public function update($id) {
        $data = array(
            'department_id' => $this->input->post('department_id'),
            'nip' => $this->input->post('nip', TRUE),
            'position' => $this->input->post('position', TRUE),
            'status' => $this->input->post('status')
        );
        $this->Employee_model->update($id, $data);
        log_activity('UPDATE_EMPLOYEE', 'Employees', 'Updated employee #' . $id);
        set_swal_alert('success', 'Updated', 'Employee details saved.');
        redirect('employees');
    }
}
