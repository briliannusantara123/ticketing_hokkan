<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_header_line_model extends CI_Model {
    protected $table = 'request_header_lines';

    public function get_by_header_id($header_id) {
        $this->db->select('request_header_lines.*, request_types.name as request_type_name, priorities.name as priority_name');
        $this->db->from($this->table);
        $this->db->join('request_types', 'request_types.id = request_header_lines.request_type_id', 'left');
        $this->db->join('priorities', 'priorities.id = request_header_lines.priority_id', 'left');
        $this->db->where('request_header_lines.request_header_id', $header_id);
        $this->db->order_by('request_header_lines.id', 'DESC');
        return $this->db->get()->result();
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    public function delete_by_header_id($header_id) {
        return $this->db->delete($this->table, array('request_header_id' => $header_id));
    }
}
