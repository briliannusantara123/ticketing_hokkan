<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Attachment_model extends CI_Model {
    protected $table = 'attachments';

    public function get_by_request_id($request_id) {
        $this->db->select('attachments.*, users.full_name as uploader_name');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = attachments.uploaded_by', 'left');
        $this->db->where('request_id', $request_id);
        return $this->db->get()->result();
    }

    public function insert($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
}
