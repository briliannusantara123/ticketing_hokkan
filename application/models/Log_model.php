<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Log_model extends CI_Model {
    protected $table = 'activity_logs';

    public function get_filtered($filters = array()) {
        $this->db->select('activity_logs.*, users.username, users.full_name');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = activity_logs.user_id', 'left');

        if (!empty($filters['user_id'])) {
            $this->db->where('activity_logs.user_id', $filters['user_id']);
        }

        if (!empty($filters['module'])) {
            $this->db->where('activity_logs.module', $filters['module']);
        }

        if (!empty($filters['start_date'])) {
            $this->db->where('DATE(activity_logs.created_at) >=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $this->db->where('DATE(activity_logs.created_at) <=', $filters['end_date']);
        }

        $this->db->order_by('activity_logs.id', 'DESC');
        $this->db->limit(500);
        return $this->db->get()->result();
    }

    public function get_recent($limit = 10) {
        $this->db->select('activity_logs.*, users.username, users.full_name');
        $this->db->from($this->table);
        $this->db->join('users', 'users.id = activity_logs.user_id', 'left');
        $this->db->order_by('activity_logs.id', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
}
