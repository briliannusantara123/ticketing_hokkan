<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_items extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role(array('Admin IT'));
        $this->load->model('Request_item_model');
        $this->load->model('Request_type_model');
    }

    public function index() {
        $data['page_title'] = 'Request Items Management';
        $data['active_menu'] = 'request_items';
        $data['items'] = $this->Request_item_model->get_all();
        $data['types'] = $this->Request_type_model->get_all();
        $this->render_page('master/request_items', $data);
    }

    public function store() {
        $data = array(
            'request_type_id' => $this->input->post('request_type_id'),
            'item_code' => strtoupper($this->input->post('item_code', TRUE)),
            'item_name' => $this->input->post('item_name', TRUE),
            'description' => $this->input->post('description', TRUE)
        );
        $this->Request_item_model->insert($data);
        log_activity('CREATE_ITEM', 'Request Items', 'Created request item: ' . $data['item_name']);
        set_swal_alert('success', 'Created', 'Request item added.');
        redirect('request_items');
    }

    public function update($id) {
        $data = array(
            'request_type_id' => $this->input->post('request_type_id'),
            'item_code' => strtoupper($this->input->post('item_code', TRUE)),
            'item_name' => $this->input->post('item_name', TRUE),
            'description' => $this->input->post('description', TRUE)
        );
        $this->Request_item_model->update($id, $data);
        log_activity('UPDATE_ITEM', 'Request Items', 'Updated request item #' . $id);
        set_swal_alert('success', 'Updated', 'Request item updated.');
        redirect('request_items');
    }

    public function delete($id) {
        $this->Request_item_model->delete($id);
        log_activity('DELETE_ITEM', 'Request Items', 'Deleted item #' . $id);
        set_swal_alert('success', 'Deleted', 'Request item removed.');
        redirect('request_items');
    }

    public function get_by_type_json($type_id) {
        $items = $this->Request_item_model->get_by_type_id($type_id);
        $this->json_output(TRUE, 'Items retrieved', $items);
    }
}
