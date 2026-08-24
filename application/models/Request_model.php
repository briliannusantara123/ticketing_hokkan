<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Request_model extends CI_Model {
    protected $table = 'requests';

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

        requestor.full_name as requestor_name,
        requestor.email as requestor_email,

        departments.name as department_name,
        departments.code as department_code,

        priorities.name as priority_name,
        priorities.level as priority_level,
        priorities.sla_hours,

        statuses.name as status_name,
        statuses.code as status_code,
        statuses.badge_color,

        assigned.full_name as assigned_name
    ');


    // =====================================================
    // FROM
    // =====================================================

    $this->db->from('request_header');


    // =====================================================
    // JOIN
    // =====================================================

    $this->db->join(
        'users as requestor',
        'requestor.id = request_header.requestor_id',
        'left'
    );

    $this->db->join(
        'departments',
        'departments.id = request_header.department_id',
        'left'
    );

    $this->db->join(
        'priorities',
        'priorities.id = request_header.priorities_id',
        'left'
    );

    $this->db->join(
        'statuses',
        'statuses.id = request_header.status_id',
        'left'
    );

    $this->db->join(
        'users as assigned',
        'assigned.id = request_header.assigned_id',
        'left'
    );


    // =====================================================
    // FILTER ROLE REQUESTOR
    // =====================================================

    if (
        !empty($session_user) &&
        isset($session_user['role_name']) &&
        $session_user['role_name'] === 'Requestor' &&
        isset($session_user['id'])
    ) {

        $this->db->where(
            'request_header.requestor_id',
            $session_user['id']
        );
    }


    // =====================================================
    // FILTER REQUESTOR
    // =====================================================

    if (!empty($filters['requestor_id'])) {

        $this->db->where(
            'request_header.requestor_id',
            $filters['requestor_id']
        );
    }


    // =====================================================
    // FILTER DEPARTMENT
    // =====================================================

    if (!empty($filters['department_id'])) {

        $this->db->where(
            'request_header.department_id',
            $filters['department_id']
        );
    }


    // =====================================================
    // FILTER STATUS ID
    // =====================================================

    if (!empty($filters['status_id'])) {

        $this->db->where(
            'request_header.status_id',
            $filters['status_id']
        );
    }


    // =====================================================
    // FILTER STATUS CODE
    // =====================================================

    if (!empty($filters['status_code'])) {

        $this->db->where(
            'statuses.code',
            $filters['status_code']
        );
    }


    // =====================================================
    // FILTER PRIORITY
    // =====================================================

    if (!empty($filters['priority_id'])) {

        $this->db->where(
            'request_header.priorities_id',
            $filters['priority_id']
        );
    }


    // =====================================================
    // FILTER ASSIGNED
    // =====================================================

    if (!empty($filters['assigned_id'])) {

        $this->db->where(
            'request_header.assigned_id',
            $filters['assigned_id']
        );
    }


    // =====================================================
    // FILTER START DATE
    // =====================================================

    if (!empty($filters['start_date'])) {

        $this->db->where(
            'DATE(request_header.created_at) >=',
            $filters['start_date']
        );
    }


    // =====================================================
    // FILTER END DATE
    // =====================================================

    if (!empty($filters['end_date'])) {

        $this->db->where(
            'DATE(request_header.created_at) <=',
            $filters['end_date']
        );
    }


    // =====================================================
    // SEARCH
    // =====================================================

    if (!empty($filters['search'])) {

        $s = $filters['search'];

        $this->db->group_start();

        $this->db->like(
            'request_header.request_no',
            $s
        );

        $this->db->or_like(
            'request_header.title',
            $s
        );

        $this->db->or_like(
            'requestor.full_name',
            $s
        );

        $this->db->group_end();
    }


    // =====================================================
    // ORDER
    // =====================================================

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
    public function get_lines($header_id)
	{
		return $this->db
			->select('
				r.*,

				rt.name AS request_type_name,
				rt.code AS request_type_code,

				ri.item_name AS request_item_name,

				p.name AS priority_name,
				p.level AS priority_level,

				s.name AS status_name,
				s.code AS status_code
			')
			->from('requests r')

			->join(
				'request_header rh',
				'rh.id = r.request_header_id',
				'inner'
			)

			->join(
				'request_types rt',
				'rt.id = r.request_type_id',
				'left'
			)

			->join(
				'request_items ri',
				'ri.id = r.request_item_id',
				'left'
			)

			->join(
				'priorities p',
				'p.id = r.priority_id',
				'left'
			)

			->join(
				'statuses s',
				's.id = r.status_id',
				'left'
			)

			->where('r.request_header_id', $header_id)

            ->order_by('r.id', 'DESC')

			->get()
			->result();
	}
    public function get_by_id($id)
	{
		$this->db->select('
			request_header.*,

			requestor.full_name AS requestor_name,
			requestor.email AS requestor_email,
			e_requestor.nip AS requestor_nik,
			e_requestor.signature AS requestor_signature,

			departments.name AS department_name,
			departments.code AS department_code,

			priorities.name AS priority_name,
			priorities.level AS priority_level,
			priorities.sla_hours AS sla_hours,

			statuses.name AS status_name,
			statuses.code AS status_code,
			statuses.badge_color AS badge_color,

            COALESCE(assigned.full_name, assigned_by_employee.full_name) AS assigned_name,
            COALESCE(e_assigned.nip, e_assigned_by_id.nip) AS assigned_nik,
            COALESCE(e_assigned.signature, e_assigned_by_id.signature) AS assigned_signature,

			manager.full_name AS manager_name,
			e_manager.nip AS manager_nik,
			e_manager.signature AS manager_signature,

			ga.full_name AS ga_name,
			e_ga.nip AS ga_nik,
			e_ga.signature AS ga_signature,

			vp.full_name AS vp_name,
			e_vp.nip AS vp_nik,
			e_vp.signature AS vp_signature
		');

		$this->db->from('request_header');


		/* =============================================
		REQUESTOR
		============================================= */

		$this->db->join(
			'users AS requestor',
			'requestor.id = request_header.requestor_id',
			'LEFT'
		);

		$this->db->join(
			'employees AS e_requestor',
			'e_requestor.user_id = requestor.id',
			'LEFT'
		);


		/* =============================================
		DEPARTMENT
		============================================= */

		$this->db->join(
			'departments',
			'departments.id = request_header.department_id',
			'LEFT'
		);


		/* =============================================
		PRIORITY
		============================================= */

		$this->db->join(
			'priorities',
			'priorities.id = request_header.priorities_id',
			'LEFT'
		);


		/* =============================================
		STATUS
		============================================= */

		$this->db->join(
			'statuses',
			'statuses.id = request_header.status_id',
			'LEFT'
		);


		/* =============================================
		ASSIGNED
		============================================= */

		$this->db->join(
			'users AS assigned',
			'assigned.id = request_header.assigned_id',
			'LEFT'
		);

		$this->db->join(
			'employees AS e_assigned',
			'e_assigned.user_id = assigned.id',
			'LEFT'
		);

        $this->db->join(
            'employees AS e_assigned_by_id',
            'e_assigned_by_id.id = request_header.assigned_id',
            'LEFT'
        );

        $this->db->join(
            'users AS assigned_by_employee',
            'assigned_by_employee.id = e_assigned_by_id.user_id',
            'LEFT'
        );


		/* =============================================
		MANAGER
		============================================= */

		$this->db->join(
			'users AS manager',
			'manager.id = request_header.approval_manager',
			'LEFT'
		);

		$this->db->join(
			'employees AS e_manager',
			'e_manager.user_id = manager.id',
			'LEFT'
		);


		/* =============================================
		GA
		============================================= */

		$this->db->join(
			'users AS ga',
			'ga.id = request_header.approval_ga',
			'LEFT'
		);

		$this->db->join(
			'employees AS e_ga',
			'e_ga.user_id = ga.id',
			'LEFT'
		);


		/* =============================================
		VP
		============================================= */

		$this->db->join(
			'users AS vp',
			'vp.id = request_header.approval_vp',
			'LEFT'
		);

		$this->db->join(
			'employees AS e_vp',
			'e_vp.user_id = vp.id',
			'LEFT'
		);


		/* =============================================
		WHERE
		============================================= */

		$this->db->where('request_header.id', $id);

		return $this->db->get()->row();
	}

    public function get_lines_by_header($header_id)
	{
		return $this->db
			->select('
				r.*,

				rh.id AS header_id,
				rh.requestor_id,
				rh.department_id,
				rh.priorities_id AS header_priority_id,
				rh.status_id AS header_status_id,
				rh.testing_done,

				rt.name AS request_type_name,
				rt.code AS request_type_code,

				ri.item_name AS request_item_name
			')
			->from('requests r')

			->join(
				'request_header rh',
				'rh.id = r.request_header_id',
				'inner'
			)

			->join(
				'request_types rt',
				'rt.id = r.request_type_id',
				'left'
			)

			->join(
				'request_items ri',
				'ri.id = r.request_item_id',
				'left'
			)

			->where(
				'r.request_header_id',
				$header_id
			)

            ->order_by(
                'r.id',
                'DESC'
            )

			->get()
			->result();
	}

    public function get_by_no($request_no) {
        return $this->db->get_where($this->table, array('request_no' => $request_no))->row();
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

    // Dashboard Statistics
    public function get_dashboard_counts($user_id = NULL, $department_id = NULL, $role_name = NULL) {
        $counts = array(
            'total' => 0,
            'pending' => 0,
            'in_progress' => 0,
            'testing' => 0,
            'completed' => 0,
            'rejected' => 0
        );

        $this->db->select('statuses.code, COUNT(requests.id) as total');
        $this->db->from($this->table);
        $this->db->join('statuses', 'statuses.id = requests.status_id', 'inner');

        if ($role_name === 'Requestor') {
            $this->db->where('requests.requestor_id', $user_id);
        } elseif ($role_name === 'Manager') {
            $this->db->where('requests.department_id', $department_id);
        } elseif ($role_name === 'IT Staff') {
            $this->db->group_start();
            $this->db->where('requests.assigned_to', $user_id);
            $this->db->or_where('statuses.code', 'APPROVED');
            $this->db->group_end();
        }

        $this->db->group_by('statuses.code');
        $results = $this->db->get()->result();

        foreach ($results as $row) {
            $counts['total'] += $row->total;
            if (in_array($row->code, array('PENDING_MGR', 'PENDING_DIR'))) {
                $counts['pending'] += $row->total;
            } elseif (in_array($row->code, array('APPROVED', 'IN_PROGRESS'))) {
                $counts['in_progress'] += $row->total;
            } elseif ($row->code === 'TESTING') {
                $counts['testing'] += $row->total;
            } elseif ($row->code === 'COMPLETED') {
                $counts['completed'] += $row->total;
            } elseif ($row->code === 'REJECTED') {
                $counts['rejected'] += $row->total;
            }
        }

        return $counts;
    }

    public function get_chart_by_type() {
        $this->db->select('request_types.name as label, COUNT(requests.id) as value');
        $this->db->from($this->table);
        $this->db->join('request_types', 'request_types.id = requests.request_type_id', 'inner');
        $this->db->group_by('request_types.id');
        return $this->db->get()->result();
    }

    public function get_chart_by_status() {
        $this->db->select('statuses.name as label, statuses.badge_color, COUNT(requests.id) as value');
        $this->db->from($this->table);
        $this->db->join('statuses', 'statuses.id = requests.status_id', 'inner');
        $this->db->group_by('statuses.id');
        return $this->db->get()->result();
    }
}
