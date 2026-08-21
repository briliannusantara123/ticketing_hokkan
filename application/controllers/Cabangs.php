<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cabangs extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role(array('Admin IT'));
        $this->load->model('Cabang_model');
    }

    public function index() {
        $data['page_title'] = 'Cabang Management';
        $data['active_menu'] = 'cabangs';
        $data['cabangs'] = $this->Cabang_model->get_all();
        $this->render_page('master/cabangs', $data);
    }

    public function store() {
        $data = array(
            'nama_cabang' => $this->input->post('name', TRUE),
            'alamat' => $this->input->post('address', TRUE)
        );
        $this->Cabang_model->insert($data);
        log_activity('CREATE_CABANG', 'Cabangs', 'Created cabang: ' . $data['name']);
        set_swal_alert('success', 'Created', 'Cabang added.');
        redirect('cabangs');
    }

    public function update($id) {
        $data = array(
            'nama_cabang' => $this->input->post('name', TRUE),
            'alamat' => $this->input->post('address', TRUE)
        );
        $this->Cabang_model->update($id, $data);
        log_activity('UPDATE_CABANG', 'Cabangs', 'Updated cabang #' . $id);
        set_swal_alert('success', 'Updated', 'Cabang updated.');
        redirect('cabangs');
    }

    public function delete($id) {
        $this->Cabang_model->delete($id);
        log_activity('DELETE_CABANG', 'Cabangs', 'Deleted cabang #' . $id);
        set_swal_alert('success', 'Deleted', 'Cabang removed.');
        redirect('cabangs');
    }
}
