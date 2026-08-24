<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_header_model extends CI_Model {
    protected $table = 'request_header';

    public function get_filtered($filters = array())
{
    // =====================================================
    // GET SESSION USER
    // =====================================================

    $session_user =
        $this->session->userdata('user');


    // =====================================================
    // SELECT
    // =====================================================

    $this->db->select('
        request_header.*,
        users.full_name AS requestor_name,
        employees.nip AS nik,
        departments.name AS department_name,
        statuses.name AS status
    ');

    $this->db->from($this->table);


    // =====================================================
    // JOIN REQUESTOR
    // =====================================================

    $this->db->join(
        'users',
        'users.id = request_header.requestor_id',
        'left'
    );

    $this->db->join(
        'statuses',
        'statuses.id = request_header.status_id',
        'left'
    );

    $this->db->join(
        'employees',
        'users.id = employees.user_id',
        'left'
    );

    $this->db->join(
        'departments',
        'request_header.department_id = departments.id',
        'left'
    );


    // =====================================================
    // FILTER BERDASARKAN ROLE
    // =====================================================

    if (
        !empty($session_user) &&
        isset($session_user['role_name']) &&
        $session_user['role_name'] === 'Requestor'
    ) {
        $this->db->where(
            'request_header.requestor_id',
            $session_user['id']
        );
    }

	if( $session_user['role_name'] === 'GA' ) {
		$this->db->where('request_header.approval_manager !=', 0);
		$this->db->where('request_header.approval_ga', 0); // Assuming 2 is the ID for "PENDING APPROVAL"
	}

	if( $session_user['role_name'] === 'VP' ) {
		$this->db->where('request_header.approval_manager !=', 0);
		$this->db->where('request_header.approval_ga !=', 0);
		$this->db->where('request_header.approval_vp', 0); // Assuming 0 is the ID for "PENDING APPROVAL"
	}

    // =====================================================
    // SEARCH
    // =====================================================

    if (!empty($filters['search'])) {

        $this->db->group_start();

        $this->db->like(
            'request_header.register_no',
            $filters['search']
        );

        $this->db->or_like(
            'users.full_name',
            $filters['search']
        );

        $this->db->or_like(
            'request_header.pre_meeting',
            $filters['search']
        );

        $this->db->group_end();
    }


    // =====================================================
    // START DATE
    // =====================================================

    if (!empty($filters['start_date'])) {

        $this->db->where(
            'request_header.request_date >=',
            $filters['start_date']
        );
    }


    // =====================================================
    // END DATE
    // =====================================================

    if (!empty($filters['end_date'])) {

        $this->db->where(
            'request_header.request_date <=',
            $filters['end_date']
        );
    }


    // =====================================================
    // ORDER
    // =====================================================

    $this->db->order_by(
        'request_header.created_at',
        'DESC'
    );
    $this->db->order_by(
        'request_header.id',
        'DESC'
    );


    // =====================================================
    // RESULT
    // =====================================================

    return $this->db
        ->get()
        ->result();
}

    public function get_all() {
        return $this->get_filtered();
    }
	public function get_lines($header_id)
	{
		return $this->db
			->select('
				requests.*,
				statuses.name AS status_name,
				statuses.badge_color AS status_badge_color,
				statuses.description AS status_description
			')
			->from('requests')
			->join(
				'statuses',
				'statuses.id = requests.status_id',
				'left'
			)
			->where('requests.request_header_id', $header_id)
            ->order_by('requests.id', 'DESC')
			->get()
			->result();
	}
    public function get_by_id($id)
	{
		$this->db->select('
			request_header.*,
			users.full_name AS requestor_name,
			employees.nip AS nik,
			statuses.name AS status_name,
			statuses.badge_color AS status_badge_color,
			departments.name AS department_name
		');

		$this->db->from($this->table);

		$this->db->join(
			'users',
			'users.id = request_header.requestor_id',
			'left'
		);
		$this->db->join(
				'statuses',
				'statuses.id = request_header.status_id',
				'left'
			);
		$this->db->join(
			'employees',
			'users.id = employees.user_id',
			'left'
		);

		$this->db->join(
			'departments',
			'request_header.department_id = departments.id',
			'left'
		);

		$this->db->where('request_header.id', $id);

		return $this->db->get()->row();
	}
}
