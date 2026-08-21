<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Requests extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Request_model');
        $this->load->model('Request_header_model');
        $this->load->model('Request_type_model');
        $this->load->model('Request_item_model');
        $this->load->model('Priority_model');
        $this->load->model('Status_model');
        $this->load->model('Department_model');
		$this->load->model('Cabang_model');
        $this->load->model('Approval_model');
        $this->load->model('Testing_model');
        $this->load->model('Result_model');
        $this->load->model('Attachment_model');
        $this->load->model('User_model');
        $this->load->model('Vendor_model');
		$this->load->model('Employee_model');
    }

    public function index() {
        $data['page_title'] = 'IT Request Headers';
        $data['active_menu'] = 'requests';

        $filters = array(
            'search' => $this->input->get('search', TRUE),
            'start_date' => $this->input->get('start_date', TRUE),
            'end_date' => $this->input->get('end_date', TRUE)
        );

        $data['requests'] = $this->Request_header_model->get_filtered($filters);
        $data['filters'] = $filters;

        $this->render_page('requests/index', $data);
    }

    public function view_header($id)
    {
        $request = $this->Request_header_model->get_by_id($id);

        if (!$request) {
            set_swal_alert(
                'error',
                'Not Found',
                'Request header not found.'
            );

            redirect('requests');
            return;
        }
		$line_count = $this->db
			->where('request_header_id', $id)
			->count_all_results('requests');

		$data['cekline'] = $line_count;
        $data['page_title'] = 'Detail Request Header ' . $request->register_no;
        $data['active_menu'] = 'requests';
        $data['request'] = $request;
		$data['priorities'] = $this->Priority_model->get_all();
		$data['status_header'] = $this->Status_model->get_header();
		$data['status_lines'] = $this->Status_model->get_lines();
		// var_dump($this->Status_model->get_lines());exit();
        // Ambil semua request lines berdasarkan header
        $data['request_lines'] =
            $this->Request_header_model->get_lines($id);

        // Dropdown
        $data['request_types'] =
            $this->Request_type_model->get_all();

        $data['request_items'] =
            $this->Request_item_model->get_all();

        $data['priorities'] =
            $this->Priority_model->get_all();

        $this->render_page('requests/view_header', $data);
    }
	public function approval($header_id)
	{
		$header = $this->Request_header_model->get_by_id($header_id);

		if (!$header) {
			set_swal_alert(
				'error',
				'Not Found',
				'Request header not found.'
			);
			redirect('requests');
			return;
		}

		if ($this->approve_header($header_id) === FALSE) {
			set_swal_alert(
				'error',
				'Failed',
				'Failed to approve the request.'
			);
			redirect('requests/view_header/' . $header_id);
			return;
		}

		set_swal_alert(
			'success',
			'Request Approved',
			'The request has been successfully approved.'
		);

		redirect('requests/view_header/' . $header_id);
	}

	public function bulk_approval()
	{
		$ids = $this->input->get('ids', TRUE);
		$header_ids = array_filter(array_map('intval', explode(',', $ids)));

		if (empty($header_ids)) {
			set_swal_alert('warning', 'No Selection', 'Please select at least one request.');
			redirect('requests');
			return;
		}

		$approved = 0;
		foreach ($header_ids as $header_id) {
			if ($this->approve_header($header_id)) {
				$approved++;
			}
		}

		if ($approved > 0) {
			set_swal_alert('success', 'Requests Approved', $approved . ' request(s) approved successfully.');
		} else {
			set_swal_alert('error', 'Approval Failed', 'Failed to approve the selected requests.');
		}

		redirect('requests');
	}

	private function approve_header($header_id)
	{
		$user = $this->session->userdata('user');
		// =====================================================
		// VALIDASI USER
		// =====================================================

		if (empty($user) || empty($user['role_name'])) {
			return FALSE;
		}


		// =====================================================
		// MULAI TRANSACTION
		// =====================================================

		$this->db->trans_begin();


		// =====================================================
		// MANAGER
		// =====================================================

		if ($user['role_name'] === 'Manager') {

			$this->db
				->where('id', $header_id)
				->update(
					'request_header',
					array(
						'approval_manager' => $user['id']
					)
				);
		}


		// =====================================================
		// GA
		// =====================================================

		elseif ($user['role_name'] === 'GA') {

			$this->db
				->where('id', $header_id)
				->update(
					'request_header',
					array(
						'approval_ga' => $user['id']
					)
				);
		}


		// =====================================================
		// VP
		// =====================================================

		elseif ($user['role_name'] === 'VP') {

			// -------------------------------------------------
			// APPROVAL VP PADA HEADER
			// -------------------------------------------------

			$this->db
				->where('id', $header_id)
				->update(
					'request_header',
					array(
						'approval_vp' => $user['id'],
						'status_id'   => 11
					)
				);


			// -------------------------------------------------
			// UPDATE SEMUA REQUEST LINE
			// -------------------------------------------------

			$this->db
				->where('request_header_id', $header_id)
				->update(
					'requests',
					array(
						'status_id' => 17
					)
				);
		}


		// =====================================================
		// ROLE TIDAK DIIZINKAN
		// =====================================================

		else {

			$this->db->trans_rollback();

			return FALSE;
		}


		// =====================================================
		// CEK TRANSACTION
		// =====================================================

		if ($this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			return FALSE;
		}


		// =====================================================
		// COMMIT
		// =====================================================

		$this->db->trans_commit();


		// =====================================================
		// ACTIVITY LOG
		// =====================================================

		log_activity(
			'APPROVE_REQUEST',
			'Request Header',
			'Request header #' .
			$header_id .
			' and all request lines were approved.'
		);


		return TRUE;
	}

	public function decline($header_id)
	{
		$header = $this->Request_header_model->get_by_id($header_id);

		if (!$header) {
			set_swal_alert('error', 'Not Found', 'Request header not found.');
			redirect('requests');
			return;
		}

		$this->db->trans_begin();

		$this->db
			->where('id', $header_id)
			->update('request_header', array('status_id' => 8));

		$this->db
			->where('request_header_id', $header_id)
			->update('requests', array('status_id' => 8));

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			set_swal_alert('error', 'Failed', 'Failed to decline the request.');
			redirect('requests/view_header/' . $header_id);
			return;
		}

		$this->db->trans_commit();
		log_activity('DECLINE_REQUEST', 'Request Header', 'Request header #' . $header_id . ' was declined.');
		set_swal_alert('success', 'Request Declined', 'The request has been successfully declined.');
		redirect('requests/view_header/' . $header_id);
	}

	public function bulk_decline()
	{
		$ids = $this->input->get('ids', TRUE);
		$header_ids = array_filter(array_map('intval', explode(',', $ids)));

		if (empty($header_ids)) {
			set_swal_alert('warning', 'No Selection', 'Please select at least one request.');
			redirect('requests');
			return;
		}

		$declined = 0;
		foreach ($header_ids as $header_id) {
			$header = $this->Request_header_model->get_by_id($header_id);
			if (!$header) {
				continue;
			}

			$this->db->trans_begin();
			$this->db->where('id', $header_id)->update('request_header', array('status_id' => 8));
			$this->db->where('request_header_id', $header_id)->update('requests', array('status_id' => 8));

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				continue;
			}

			$this->db->trans_commit();
			log_activity('DECLINE_REQUEST', 'Request Header', 'Request header #' . $header_id . ' was declined.');
			$declined++;
		}

		if ($declined > 0) {
			set_swal_alert('success', 'Requests Declined', $declined . ' request(s) declined successfully.');
		} else {
			set_swal_alert('error', 'Decline Failed', 'Failed to decline the selected requests.');
		}

		redirect('requests');
	}
	public function testing_lines($id)
	{
		$line = $this->db
			->where('id', (int) $id)
			->get('requests')
			->row();

		if (!$line) {
			set_swal_alert('error', 'Not Found', 'Request line not found.');
			redirect('requests');
			return;
		}

		$header_id = (int) $line->request_header_id;
		$header = $this->Request_header_model->get_by_id($header_id);

		if (!$header) {
			set_swal_alert('error', 'Not Found', 'Request header not found.');
			redirect('requests');
			return;
		}

		$this->db->trans_begin();

		$this->db
			->where('id', (int) $id)
			->where('request_header_id', $header_id)
			->update('requests', array(
				'is_testing' => 1
			));

		$remaining_lines = $this->db
			->where('request_header_id', $header_id)
			->where('(is_testing IS NULL OR is_testing != 1)', NULL, FALSE)
			->count_all_results('requests');

		if ($remaining_lines === 0) {
			$this->db
				->where('id', $header_id)
				->update('request_header', array(
					'is_testing' => 1,
					'testing_date' => date('Y-m-d H:i:s')
				));
		}

		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			set_swal_alert('error', 'Failed', 'Failed to update testing status.');
			redirect('requests/view_header/' . $header_id);
			return;
		}

		$this->db->trans_commit();

		$message = $remaining_lines === 0
			? 'All request lines have been tested. The request header is now in testing.'
			: 'Request line marked as tested.';

		set_swal_alert('success', 'Test Successful', $message);
		redirect('requests/view_header/' . $header_id);
	}
	public function testing($header_id)
	{
		// =====================================================
		// CEK REQUEST HEADER
		// =====================================================

		$header = $this->Request_header_model->get_by_id($header_id);

		if (!$header) {

			set_swal_alert(
				'error',
				'Not Found',
				'Request header not found.'
			);

			redirect('requests');
			return;
		}


		// =====================================================
		// TRANSACTION
		// =====================================================

		$this->db->trans_begin();


		// =====================================================
		// UPDATE STATUS HEADER
		// =====================================================

		$this->db
			->where('id', $header_id)
			->update(
				'request_header',
				array(
					'is_testing' => 1,
					'testing_date' => date('Y-m-d H:i:s'),
				)
			);


		// =====================================================
		// COMMIT
		// =====================================================

		$this->db->trans_commit();


		// =====================================================
		// SUCCESS
		// =====================================================

		set_swal_alert(
			'success',
			'Test Successful',
			'The request approval process has been successfully tested.'
		);


		redirect(
			'requests/view/' . $header_id
		);
	}
	public function send_approval($header_id)
	{
		$working_type = $this->input->get('working_type', TRUE);

		if (!in_array($working_type, array('internal', 'vendor'), TRUE)) {
			set_swal_alert(
				'warning',
				'Working Type Required',
				'Please select a valid working type before submitting this request for approval.'
			);

			redirect('requests/view_header/' . $header_id);
			return;
		}

		// =====================================================
		// CEK REQUEST HEADER
		// =====================================================

		$header = $this->Request_header_model->get_by_id($header_id);

		if (!$header) {

			set_swal_alert(
				'error',
				'Not Found',
				'Request header not found.'
			);

			redirect('requests');
			return;
		}


		// =====================================================
		// CEK REQUEST LINES
		// =====================================================

		$line_count = $this->db
			->where('request_header_id', $header_id)
			->count_all_results('requests');


		// =====================================================
		// JIKA BELUM ADA REQUEST LINE
		// =====================================================

		if ($line_count == 0) {

			set_swal_alert(
				'warning',
				'Request Lines Required',
				'Please add at least one request line before submitting this request for approval.'
			);

			redirect(
				'requests/view_header/' . $header_id
			);

			return;
		}


		// =====================================================
		// TRANSACTION
		// =====================================================

		$this->db->trans_begin();


		// =====================================================
		// UPDATE STATUS HEADER
		// =====================================================

		$this->db
			->where('id', $header_id)
			->update(
				'request_header',
				array(
					'status_id' => 10,
					'working_type' => $working_type
				)
			);


		// =====================================================
		// CEK UPDATE
		// =====================================================

		if ($this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			set_swal_alert(
				'error',
				'Update Failed',
				'Failed to update the request header status. Please try again.'
			);

			redirect(
				'requests/view_header/' . $header_id
			);

			return;
		}


		// =====================================================
		// COMMIT
		// =====================================================

		$this->db->trans_commit();


		// =====================================================
		// ACTIVITY LOG
		// =====================================================

		log_activity(
			'SEND_APPROVAL',
			'Request Header',
			'Request header #' . $header_id .
			' was sent for Manager Approval.'
		);


		// =====================================================
		// SUCCESS
		// =====================================================

		set_swal_alert(
			'success',
			'Approval Sent',
			'The request has been successfully submitted for Manager approval.'
		);


		redirect(
			'requests/view_header/' . $header_id
		);
	}
	public function update_priority()
	{
		$request_id = $this->input->post('request_id');
		$priority_id = $this->input->post('priority_id');

		if (empty($request_id) || empty($priority_id)) {
			echo json_encode(array(
				'status' => false,
				'message' => 'Data tidak lengkap'
			));
			return;
		}

		$this->db->where('id', $request_id);
		$this->db->update('request_header', array(
			'priorities_id' => $priority_id
		));

		if ($this->db->affected_rows() >= 0) {

			echo json_encode(array(
				'status' => true,
				'message' => 'Priority berhasil diperbarui'
			));

		} else {

			echo json_encode(array(
				'status' => false,
				'message' => 'Gagal memperbarui priority'
			));
		}
	}

	public function update_status()
	{
		$request_id = $this->input->post('request_id');
		$status_id = $this->input->post('status_id');

		if (empty($request_id) || empty($status_id)) {
			echo json_encode(array(
				'status' => false,
				'message' => 'Data tidak lengkap'
			));
			return;
		}

		$this->db->where('id', $request_id);
		$this->db->update('request_header', array(
			'status_id' => $status_id
		));

		if ($this->db->affected_rows() >= 0) {

			echo json_encode(array(
				'status' => true,
				'message' => 'Status berhasil diperbarui'
			));

		} else {

			echo json_encode(array(
				'status' => false,
				'message' => 'Gagal memperbarui status'
			));
		}
	}
	
	public function save_lines($header_id)
	{
		$header = $this->Request_header_model->get_by_id($header_id);

		if (!$header) {

			set_swal_alert(
				'error',
				'Not Found',
				'Request header not found.'
			);

			redirect('requests');
			return;
		}


		// =====================================================
		// AMBIL DATA LINES
		// =====================================================

		$lines = $this->input->post('lines');

		if (empty($lines) || !is_array($lines)) {

			set_swal_alert(
				'error',
				'No Data',
				'Please add at least one request line.'
			);

			redirect('requests/view_header/' . $header_id);
			return;
		}

		// =====================================================
		// TRANSACTION
		// =====================================================

		$this->db->trans_begin();


		$created_requests = array();
		$updated_requests = array();


		// =====================================================
		// LOOP REQUEST LINES
		// =====================================================
		foreach ($lines as $line) {

			// =================================================
			// VALIDASI
			// =================================================

			if (
				empty($line['request_type_id']) ||
				empty($line['priority_id']) ||
				empty($line['title'])
			) {

				$this->db->trans_rollback();

				set_swal_alert(
					'error',
					'Validation Error',
					'Request Type, Priority and Title are required.'
				);

				redirect(
					'requests/view_header/' . $header_id
				);

				return;
			}


			// =================================================
			// CEK APAKAH DATA LAMA ATAU DATA BARU
			// =================================================

			$request_id = !empty($line['id'])
				? (int) $line['id']
				: 0;


			// =================================================
			// DATA REQUEST
			// =================================================

			$request_data = array(

				'request_type_id' =>
					(int) $line['request_type_id'],

				'request_item_id' =>
					!empty($line['request_item_id'])
						? (int) $line['request_item_id']
						: NULL,

				'priority_id' =>
					(int) $line['priority_id'],
				
				'status_id' => 9,

				'title' =>
					trim($line['title']),

				'description' =>
					!empty($line['description'])
						? trim($line['description'])
						: NULL,

				'required_date' =>
					!empty($line['required_date'])
						? $line['required_date']
						: NULL,

				'total_cost' =>
					isset($line['total_cost']) &&
					$line['total_cost'] !== ''
						? (float) $line['total_cost']
						: 0,

				'updated_at' =>
					date('Y-m-d H:i:s')

			);


			// =================================================
			// DATA LAMA -> UPDATE
			// =================================================

			if ($request_id > 0) {

				// ---------------------------------------------
				// Pastikan ID tersebut milik header ini
				// ---------------------------------------------

				$existing_request = $this->db
					->where('id', $request_id)
					->where('request_header_id', $header_id)
					->get('requests')
					->row();


				if (!$existing_request) {

					$this->db->trans_rollback();

					set_swal_alert(
						'error',
						'Invalid Request',
						'Request line does not belong to this request header.'
					);

					redirect(
						'requests/view_header/' . $header_id
					);

					return;
				}


				// ---------------------------------------------
				// UPDATE REQUEST LINE
				// ---------------------------------------------

				$this->db
					->where('id', $request_id)
					->where('request_header_id', $header_id)
					->update(
						'requests',
						$request_data
					);


				// Jika query gagal
				if ($this->db->trans_status() === FALSE) {

					$this->db->trans_rollback();

					set_swal_alert(
						'error',
						'Failed',
						'Failed to update request line.'
					);

					redirect(
						'requests/view_header/' . $header_id
					);

					return;
				}


				$updated_requests[] = $request_id;


				// ---------------------------------------------
				// TIDAK INSERT APPROVAL LAGI
				// ---------------------------------------------

				continue;
			}


			// =================================================
			// DATA BARU -> INSERT
			// =================================================

			$request_no = generate_request_no();


			$new_request_data = array_merge(

				array(

					'request_no' =>
						$request_no,

					'requestor_id' =>
						$header->requestor_id,

					'department_id' =>
						$header->department_id,

					'request_header_id' =>
						$header_id,

					'status_id' => 9,

					'assigned_to' =>
						NULL,

					'vendor_id' =>
						NULL,

					'created_at' =>
						date('Y-m-d H:i:s')

				),

				$request_data

			);


			// ---------------------------------------------
			// INSERT REQUEST
			// ---------------------------------------------

			$this->db->insert(
				'requests',
				$new_request_data
			);


			$new_request_id =
				$this->db->insert_id();


			if (!$new_request_id) {

				$this->db->trans_rollback();

				set_swal_alert(
					'error',
					'Failed',
					'Failed to save request line.'
				);

				redirect(
					'requests/view_header/' . $header_id
				);

				return;
			}


			// =================================================
			// SIMPAN REQUEST BARU
			// =================================================

			$created_requests[] = array(

				'id' =>
					$new_request_id,

				'request_no' =>
					$request_no

			);


			// =================================================
			// CARI MANAGER
			// =================================================

			$manager_user = $this->db
				->select('users.id')
				->from('users')
				->join(
					'employees',
					'employees.user_id = users.id'
				)
				->join(
					'roles',
					'roles.id = users.role_id'
				)
				->where(
					'employees.department_id',
					$header->department_id
				)
				->where(
					'roles.name',
					'Manager'
				)
				->get()
				->row();


			$approver_id = $manager_user
				? $manager_user->id
				: 1;


			// =================================================
			// INSERT APPROVAL HANYA UNTUK DATA BARU
			// =================================================

			$approval_data = array(

				'request_id' =>
					$new_request_id,

				'approver_id' =>
					$approver_id,

				'role_level' =>
					'Manager',

				'approval_status' =>
					'pending',

				'created_at' =>
					date('Y-m-d H:i:s')

			);


			$this->db->insert(
				'request_approvals',
				$approval_data
			);


			if (!$this->db->insert_id()) {

				$this->db->trans_rollback();

				set_swal_alert(
					'error',
					'Failed',
					'Failed to create approval record.'
				);

				redirect(
					'requests/view_header/' . $header_id
				);

				return;
			}


			// =================================================
			// ACTIVITY LOG
			// =================================================

			log_activity(
				'CREATE_REQUEST',
				'Requests',
				'Created request ' . $request_no
			);
		}

		$highest_priority = $this->db
			->select(
				'r.priority_id, p.name, p.level'
			)
			->from('requests r')
			->join(
				'priorities p',
				'p.id = r.priority_id',
				'left'
			)
			->where(
				'r.request_header_id',
				$header_id
			)
			->where(
				'r.priority_id IS NOT NULL',
				NULL,
				FALSE
			)
			->order_by(
				'p.level',
				'DESC'
			)
			->limit(1)
			->get()
			->row();


		// =====================================================
		// SIMPAN PRIORITY TERTINGGI KE REQUEST HEADER
		// =====================================================

		if ($highest_priority) {

			$this->db
				->where('id', $header_id)
				->update(
					'request_header',
					array(
						'priorities_id' =>
							$highest_priority->priority_id,
					)
				);

		} else {

			// ---------------------------------------------
			// Jika tidak ada priority pada seluruh line
			// ---------------------------------------------

			$this->db
				->where('id', $header_id)
				->update(
					'request_header',
					array(

						'priority_id' =>
							NULL,

						'updated_at' =>
							date('Y-m-d H:i:s')

					)
				);
		}


		// =====================================================
		// CEK TRANSACTION
		// =====================================================

		if ($this->db->trans_status() === FALSE) {

			$this->db->trans_rollback();

			set_swal_alert(
				'error',
				'Failed',
				'Failed to save request lines.'
			);

			redirect(
				'requests/view_header/' . $header_id
			);

			return;
		}


		// =====================================================
		// COMMIT
		// =====================================================

		$this->db->trans_commit();


		// =====================================================
		// SUCCESS MESSAGE
		// =====================================================

		$created_count =
			count($created_requests);

		$updated_count =
			count($updated_requests);


		$message = '';


		if ($updated_count > 0) {

			$message .=
				$updated_count .
				' existing request line(s) updated. ';
		}


		if ($created_count > 0) {

			$message .=
				$created_count .
				' new request line(s) created.';
		}


		if (
			$created_count == 0 &&
			$updated_count > 0
		) {

			$message =
				$updated_count .
				' request line(s) successfully updated.';
		}


		if (
			$created_count == 0 &&
			$updated_count == 0
		) {

			$message =
				'Request lines successfully saved.';
		}


		set_swal_alert(
			'success',
			'Success',
			$message
		);


		redirect(
			'requests/view_header/' . $header_id
		);
	}
	public function delete_line()
	{


		$id = (int) $this->input->post('id');
		$header_id = (int) $this->input->post('header_id');


		// ==========================================
		// VALIDASI
		// ==========================================

		if (!$id || !$header_id) {

			echo json_encode(array(
				'status' => false,
				'message' => 'Invalid request data.'
			));

			return;
		}


		// ==========================================
		// CEK REQUEST
		// ==========================================

		$request = $this->db
			->where('id', $id)
			->where('request_header_id', $header_id)
			->get('requests')
			->row();


		if (!$request) {

			echo json_encode(array(
				'status' => false,
				'message' => 'Request line not found.'
			));

			return;
		}


		// ==========================================
		// HAPUS APPROVAL TERLEBIH DAHULU
		// ==========================================

		$this->db
			->where('request_id', $id)
			->delete('request_approvals');


		// ==========================================
		// HAPUS REQUEST
		// ==========================================

		$this->db
			->where('id', $id)
			->where('request_header_id', $header_id)
			->delete('requests');


		// ==========================================
		// CEK HASIL
		// ==========================================

		if ($this->db->affected_rows() > 0) {

			log_activity(
				'DELETE_REQUEST',
				'Requests',
				'Deleted request ' . $request->request_no
			);


			echo json_encode(array(
				'status' => true,
				'message' => 'Request line successfully deleted.'
			));

		} else {

			echo json_encode(array(
				'status' => false,
				'message' => 'Failed to delete request line.'
			));
		}
	}
	public function createheader()
	{
		$this->check_role(array('Admin IT', 'Requestor', 'Manager'));

		$this->form_validation->set_rules(
			'register_no',
			'Register No',
			'required|trim|max_length[50]'
		);

		$this->form_validation->set_rules(
			'department_id',
			'Department',
			'required|integer'
		);

		$this->form_validation->set_rules(
			'pre_meeting',
			'Pre-Meeting Notes',
			'trim|max_length[1000]'
		);

		if ($this->form_validation->run() == FALSE) {

			$data['page_title']       = 'Create New Request';
			$data['active_menu']      = 'requests_create';

			$data['auto_register_no'] = generate_register_no();

			$data['request_types'] = $this->Request_type_model->get_all();
			$data['priorities']    = $this->Priority_model->get_all();
			$data['departments']   = $this->Department_model->get_all();

			$this->render_page('requests/create', $data);

		} else {

            $request_data = array(
                'register_no'   => $this->input->post('register_no', TRUE),
                'requestor_id'     => $this->user_id,
				'subject'        => $this->input->post('subject', TRUE),
                'request_date'  => date('Y-m-d'),
				'description'    => $this->input->post('description', TRUE),
                'department_id'    => $this->input->post('department_id', TRUE),
				'pre_meeting'   => $this->input->post('pre_meeting', TRUE),
				'assigned_id'   => $this->input->post('assign', TRUE),
				'created_at'    => date('Y-m-d H:i:s'),
				'status_id'		=> 9,
			);

			// ==========================================
			// INSERT LANGSUNG KE request_header
			// ==========================================

			$this->db->insert('request_header', $request_data);

			$request_id = $this->db->insert_id();

			// ==========================================
			// CEK INSERT
			// ==========================================

			if (!$request_id) {

				set_swal_alert(
					'error',
					'Failed!',
					'Request could not be created.'
				);

				redirect('requests/createheader');
				return;
			}

			// ==========================================
			// HANDLE FILE
			// ==========================================

			$this->handle_attachments_upload($request_id);

			// ==========================================
			// CARI MANAGER BERDASARKAN DEPARTMENT
			// ==========================================

			$manager_user = $this->db
				->select('users.id')
				->from('users')
				->join(
					'employees',
					'employees.user_id = users.id'
				)
				->join(
					'roles',
					'roles.id = users.role_id'
				)
				->where(
					'employees.department_id',
					$request_data['department_id']
				)
				->where(
					'roles.name',
					'Manager'
				)
				->get()
				->row();

			$approver_id = $manager_user
				? $manager_user->id
				: 1;


			$this->Approval_model->insert(array(
				'request_id'      => $request_id,
				'approver_id'     => $approver_id,
				'role_level'      => 'Manager',
				'approval_status' => 'pending',
				'created_at'      => date('Y-m-d H:i:s')
			));

			// ==========================================
			// LOG ACTIVITY
			// ==========================================

			log_activity(
				'CREATE_REQUEST',
				'Requests',
				'Created request register no ' .
				$request_data['register_no']
			);

			// ==========================================
			// SUCCESS
			// ==========================================

			set_swal_alert(
				'success',
				'Request Submitted!',
				'IT Request ' .
				$request_data['register_no'] .
				' has been created and sent for Manager Approval.'
			);

			redirect('requests/view_header/' . $request_id);
		}
	}
    public function create() {
		
        $this->check_role(array('Admin IT', 'Requestor', 'Manager'));
	
        $this->form_validation->set_rules('register_no', 'Register No', 'required|trim|max_length[50]');
        $this->form_validation->set_rules('department_id', 'Department', 'required|integer');
        $this->form_validation->set_rules('pre_meeting', 'Pre-Meeting Notes', 'trim|max_length[1000]');
        $this->form_validation->set_rules('title', 'Request Title', 'required|trim|max_length[200]');
        $this->form_validation->set_rules('request_type_id', 'Request Type', 'required|integer');
        $this->form_validation->set_rules('priority_id', 'Priority Level', 'required|integer');
        $this->form_validation->set_rules('description', 'Detailed Description', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['page_title'] = 'Create New Request';
            $data['active_menu'] = 'requests_create';
            $data['auto_request_no'] = generate_request_no();
            $data['auto_register_no'] = generate_register_no();
            $data['request_types'] = $this->Request_type_model->get_all();
            $data['priorities'] = $this->Priority_model->get_all();
            $data['departments'] = $this->Department_model->get_all();
			$data['cabangs'] = $this->Cabang_model->get_all();
			$data['employee'] = $this->Employee_model->get_IT();
            
            $this->render_page('requests/create', $data);
        } else {
            $status_pending = $this->Status_model->get_by_code('PENDING_MGR');

            $request_data = array(
                'request_no' => generate_request_no(),
                'register_no' => $this->input->post('register_no', TRUE),
                'requestor_id' => $this->user_id,
                'department_id' => $this->input->post('department_id'),
                'cabang_id' => $this->input->post('cabang_id'),
                'request_type_id' => $this->input->post('request_type_id'),
                'priority_id' => $this->input->post('priority_id'),
                'status_id' => $status_pending ? $status_pending->id : 2,
                'title' => $this->input->post('title', TRUE),
                'description' => $this->input->post('description'),
                'pre_meeting' => $this->input->post('pre_meeting', TRUE),
                'required_date' => $this->input->post('required_date') ? $this->input->post('required_date') : NULL,
                'total_cost' => $this->input->post('total_cost') ? $this->input->post('total_cost') : 0.00,
                'created_at' => date('Y-m-d H:i:s')
            );

            $request_id = $this->Request_model->insert($request_data);

            // Handle file attachments if uploaded
            $this->handle_attachments_upload($request_id);

            // Log initial approval record
            $manager_user = $this->db->select('users.id')
                ->from('users')
                ->join('employees', 'employees.user_id = users.id')
                ->join('roles', 'roles.id = users.role_id')
                ->where('employees.department_id', $request_data['department_id'])
                ->where('roles.name', 'Manager')
                ->get()->row();

            $approver_id = $manager_user ? $manager_user->id : 1; // Default fallback to admin if no manager found

            $this->Approval_model->insert(array(
                'request_id' => $request_id,
                'approver_id' => $approver_id,
                'role_level' => 'Manager',
                'approval_status' => 'pending',
                'created_at' => date('Y-m-d H:i:s')
            ));

            log_activity('CREATE_REQUEST', 'Requests', 'Created request ' . $request_data['request_no'] . ' - ' . $request_data['title']);
            set_swal_alert('success', 'Request Submitted!', 'IT Request ' . $request_data['request_no'] . ' has been created and sent for Manager Approval.');
            redirect('requests/view/' . $request_id);
        }
    }

    public function view($id) {
        $request = $this->Request_model->get_by_id($id);
        if (!$request) {
            set_swal_alert('error', 'Not Found', 'IT Request not found.');
            redirect('requests');
        }

        $data['page_title'] = 'Detail Request #' . $request->register_no;
        $data['active_menu'] = 'requests';
        $data['request'] = $request;
		$data['request_lines'] = $this->Request_model->get_lines($id);
        $data['approvals'] = $this->Approval_model->get_by_request_id($id);
        $data['testing_logs'] = $this->Testing_model->get_by_request_id($id);
        $data['work_result'] = $this->Result_model->get_by_request_id($id);
        $data['attachments'] = $this->Attachment_model->get_by_request_id($id);
        $data['it_staff_list'] = $this->User_model->get_by_role('IT Staff');
        $data['vendor_list'] = $this->Vendor_model->get_active();
        
        $this->render_page('requests/view', $data);
    }

    public function edit($id) {
        $request = $this->Request_model->get_by_id($id);
        if (!$request) {
            set_swal_alert('error', 'Not Found', 'IT Request not found.');
            redirect('requests');
        }

        // Permission check
        if ($this->role_name === 'Requestor' && $request->requestor_id != $this->user_id) {
            set_swal_alert('error', 'Denied', 'You can only edit your own request.');
            redirect('requests');
        }

        $this->form_validation->set_rules('title', 'Request Title', 'required|trim');
        $this->form_validation->set_rules('description', 'Description', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['page_title'] = 'Edit Request #' . $request->request_no;
            $data['active_menu'] = 'requests';
            $data['request'] = $request;
            $data['request_types'] = $this->Request_type_model->get_all();
            $data['priorities'] = $this->Priority_model->get_all();
            $data['departments'] = $this->Department_model->get_all();
            $this->render_page('requests/edit', $data);
        } else {
            $update_data = array(
                'request_type_id' => $this->input->post('request_type_id'),
                'priority_id' => $this->input->post('priority_id'),
                'title' => $this->input->post('title', TRUE),
                'description' => $this->input->post('description'),
                'required_date' => $this->input->post('required_date') ? $this->input->post('required_date') : NULL,
                'total_cost' => $this->input->post('total_cost') ? $this->input->post('total_cost') : 0.00,
            );

            $this->Request_model->update($id, $update_data);
            $this->handle_attachments_upload($id);

            log_activity('EDIT_REQUEST', 'Requests', 'Updated request #' . $request->request_no);
            set_swal_alert('success', 'Updated', 'Request #' . $request->request_no . ' has been updated.');
            redirect('requests/view/' . $id);
        }
    }

    public function delete($id) {
        $this->check_role(array('Admin IT', 'Requestor'));
        $request = $this->Request_model->get_by_id($id);
        if ($request) {
            $this->Request_model->delete($id);
            log_activity('DELETE_REQUEST', 'Requests', 'Deleted request #' . $request->request_no);
            set_swal_alert('success', 'Deleted', 'Request has been removed.');
        }
        redirect('requests');
    }

    public function export_excel() {
        $filters = array(
			'search' => $this->input->get('search', TRUE),
            'start_date' => $this->input->get('start_date', TRUE),
            'end_date' => $this->input->get('end_date', TRUE)
        );

		$requests = $this->Request_header_model->get_filtered($filters);

		$session_user = $this->session->userdata('user');
		$is_manager = !empty($session_user)
			&& isset($session_user['role_name'])
			&& $session_user['role_name'] === 'Manager';

		$filename = "IT_Request_Headers_" . date('Ymd_His') . ".xls";
		header('Content-Description: File Transfer');
		header('Content-Disposition: attachment; filename="' . $filename . '"');
		header('Content-Type: application/vnd.ms-excel; charset=UTF-8');

		$escape = function ($value) {
			return htmlspecialchars((string) ($value === NULL || $value === '' ? '-' : $value), ENT_QUOTES, 'UTF-8');
		};

		echo '<!DOCTYPE html><html><head><meta charset="UTF-8">';
		echo '<style>';
		echo 'body{font-family:Arial,sans-serif;color:#212529}.title{font-size:16pt;font-weight:bold;color:#1f4e78;margin-bottom:4px}.meta{color:#666;font-size:10pt;margin-bottom:12px}';
		echo 'table{border-collapse:collapse;width:100%;table-layout:fixed}th{background:#1f4e78;color:#fff;border:1px solid #163a5b;padding:8px;text-align:left;font-weight:bold}td{border:1px solid #b7c9d6;padding:7px;vertical-align:top;word-wrap:break-word}tr:nth-child(even) td{background:#eef4f8}.status{font-weight:bold}';
		echo '.register{width:16%}.requestor{width:17%}.nik{width:10%}.department{width:15%}.meeting{width:25%}.date{width:12%}.status{width:12%}';
		echo '</style></head><body>';
		echo '<div class="title">IT Request Tickets</div>';
		echo '<div class="meta">Exported at ' . $escape(date('d-m-Y H:i')) . '</div>';
		echo '<table><thead><tr>';
		foreach (array('Register No', 'Requestor', 'NIK', 'Department', 'Pre-Meeting', 'Request Date', 'Status') as $index => $heading) {
			$classes = array('register', 'requestor', 'nik', 'department', 'meeting', 'date', 'status');
			echo '<th class="' . $classes[$index] . '">' . $heading . '</th>';
		}
		echo '</tr></thead><tbody>';

		foreach ($requests as $r) {
			if ($is_manager && (int) $r->status_id !== 10) {
				continue;
			}

			echo '<tr>';
			echo '<td>' . $escape($r->register_no) . '</td>';
			echo '<td>' . $escape($r->requestor_name) . '</td>';
			echo '<td>' . $escape($r->nik ? $r->nik : '-') . '</td>';
			echo '<td>' . $escape($r->department_name) . '</td>';
			echo '<td>' . $escape($r->pre_meeting) . '</td>';
			echo '<td>' . $escape($r->request_date) . '</td>';
			echo '<td class="status">' . $escape($r->status ? $r->status : '-') . '</td>';
			echo '</tr>';
		}

		echo '</tbody></table></body></html>';
        exit;
    }

    public function export_pdf($id)
{
    $request = $this->Request_model->get_by_id($id);
	
    if (!$request) {
        show_404();
    }

    // Ambil semua request line berdasarkan header
    $request_lines = $this->Request_model->get_lines($id);

    $data['request'] = $request;
    $data['request_lines'] = $request_lines;

    $data['approvals'] = $this->Approval_model->get_by_request_id($id);
    $data['work_result'] = $this->Result_model->get_by_request_id($id);
    $data['testing_logs'] = $this->Testing_model->get_by_request_id($id);

    $data['company_name'] = $this->get_setting(
        'company_name',
        'PT Ticket Hokkan Enterprise'
    );

    $this->load->view('requests/pdf_export', $data);
}

    private function handle_attachments_upload($request_id) {
        if (!empty($_FILES['attachments']['name'][0])) {
            $upload_path = './uploads/attachments/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, TRUE);
            }

            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|pdf|doc|docx|xls|xlsx|zip';
            $config['max_size'] = 10240; // 10MB max
            $config['encrypt_name'] = TRUE;

            $this->load->library('upload', $config);

            $files = $_FILES['attachments'];
            $count = count($_FILES['attachments']['name']);

            for ($i = 0; $i < $count; $i++) {
                if (!empty($files['name'][$i])) {
                    $_FILES['file']['name'] = $files['name'][$i];
                    $_FILES['file']['type'] = $files['type'][$i];
                    $_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
                    $_FILES['file']['error'] = $files['error'][$i];
                    $_FILES['file']['size'] = $files['size'][$i];

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('file')) {
                        $upload_data = $this->upload->data();
                        $this->Attachment_model->insert(array(
                            'request_id' => $request_id,
                            'uploaded_by' => $this->user_id,
                            'file_name' => $files['name'][$i],
                            'file_path' => 'uploads/attachments/' . $upload_data['file_name'],
                            'file_size' => $files['size'][$i],
                            'file_type' => $upload_data['file_ext'],
                            'created_at' => date('Y-m-d H:i:s')
                        ));
                    }
                }
            }
        }
    }
}
