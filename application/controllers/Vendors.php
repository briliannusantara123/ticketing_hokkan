<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendors extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role(array('Admin IT'));
        $this->load->model('Vendor_model');
    }

    public function index() {
        $data['page_title'] = 'Vendor Management';
        $data['active_menu'] = 'vendors';
        $data['vendors'] = $this->Vendor_model->get_all();
        $this->render_page('master/vendors', $data);
    }

    public function store() {
        $data = array(
            'company_name' => $this->input->post('company_name', TRUE),
            'contact_person' => $this->input->post('contact_person', TRUE),
            'phone' => $this->input->post('phone', TRUE),
            'email' => $this->input->post('email', TRUE),
            'address' => $this->input->post('address', TRUE),
            'status' => $this->input->post('status') ? $this->input->post('status') : 'active'
        );
        $this->Vendor_model->insert($data);
        log_activity('CREATE_VENDOR', 'Vendors', 'Created vendor: ' . $data['company_name']);
        set_swal_alert('success', 'Created', 'Vendor added successfully.');
        redirect('vendors');
    }

    public function update($id) {
        $data = array(
            'company_name' => $this->input->post('company_name', TRUE),
            'contact_person' => $this->input->post('contact_person', TRUE),
            'phone' => $this->input->post('phone', TRUE),
            'email' => $this->input->post('email', TRUE),
            'address' => $this->input->post('address', TRUE),
            'status' => $this->input->post('status')
        );
        $this->Vendor_model->update($id, $data);
        log_activity('UPDATE_VENDOR', 'Vendors', 'Updated vendor #' . $id);
        set_swal_alert('success', 'Updated', 'Vendor details updated.');
        redirect('vendors');
    }

    public function delete($id) {
        $this->Vendor_model->delete($id);
        log_activity('DELETE_VENDOR', 'Vendors', 'Deleted vendor #' . $id);
        set_swal_alert('success', 'Deleted', 'Vendor removed.');
        redirect('vendors');
    }
}
