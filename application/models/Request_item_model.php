<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_item_model extends CI_Model {
    protected $table = 'request_items';

    public function get_all() {
        $this->db->select('request_items.*, request_types.name as request_type_name');
        $this->db->from($this->table);
        $this->db->join('request_types', 'request_types.id = request_items.request_type_id', 'left');
        $this->db->order_by('request_items.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        $this->db->select('request_items.*, request_types.name as request_type_name');
        $this->db->from($this->table);
        $this->db->join('request_types', 'request_types.id = request_items.request_type_id', 'left');
        $this->db->where('request_items.id', $id);
        return $this->db->get()->row();
    }

    public function get_by_type_id($type_id) {
        $this->db->order_by('id', 'DESC');
        return $this->db->get_where($this->table, array('request_type_id' => $type_id))->result();
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
}
