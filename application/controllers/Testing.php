<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testing extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Request_model');
        $this->load->model('Testing_model');
        $this->load->model('Status_model');
    }

    public function index() {
        $data['page_title'] = 'User Acceptance Testing (UAT)';
        $data['active_menu'] = 'testing';

        $filters = array('is_testing' => 1);
        // if ($this->role_name === 'Requestor') {
        //     $filters['requestor_id'] = $this->user_id;
        // }

        $data['requests'] = $this->Request_model->get_filtered($filters);
        $this->render_page('testing/index', $data);
    }

    public function record()
    {
        $request_id  = $this->input->post('request_id');
        $test_status = $this->input->post('test_status'); // passed or failed
        $test_notes  = $this->input->post('test_notes', TRUE);


        // =====================================================
        // CEK REQUEST
        // =====================================================

        $request = $this->Request_model->get_by_id($request_id);
        

        if (!$request) {

            set_swal_alert(
                'error',
                'Not Found',
                'Request not found.'
            );

            redirect('testing');
            return;
        }


        // =====================================================
        // INSERT TESTING LOG
        // =====================================================
        // var_dump($request_id);exit();
        $this->Testing_model->insert(
            array(
                'request_id' =>
                    $request_id,

                'tester_id' =>
                    $this->user_id,

                'test_date' =>
                    date('Y-m-d H:i:s'),

                'test_status' =>
                    $test_status,

                'test_notes' =>
                    $test_notes,

                'created_at' =>
                    date('Y-m-d H:i:s')
            )
        );


        // =====================================================
        // UAT PASSED
        // =====================================================

        if ($test_status === 'passed') {

            // -------------------------------------------------
            // UPDATE STATUS REQUEST
            // -------------------------------------------------

            $this->Request_model->update(
                $request_id,
                array(
                    'status_id' => 12
                )
            );


            // -------------------------------------------------
            // UPDATE REQUEST HEADER
            // testing_done = 1
            // -------------------------------------------------

            $this->db
                ->where(
                    'id',
                    $request->id
                )
                ->update(
                    'request_header',
                    array(
                        'testing_done' => 1,
                        'testing_done_date'   => date('Y-m-d H:i:s')
                    )
                );


            // -------------------------------------------------
            // ACTIVITY LOG
            // -------------------------------------------------

            log_activity(
                'UAT_PASSED',
                'Testing',
                'UAT Passed for request #' .
                $request->request_no
            );


            // -------------------------------------------------
            // SUCCESS ALERT
            // -------------------------------------------------

            set_swal_alert(
                'success',
                'UAT Passed!',
                'Request #' .
                $request->request_no .
                ' has passed testing and is now COMPLETED.'
            );

        }


        // =====================================================
        // UAT FAILED
        // =====================================================

        else {

            $status_progress = $this->Status_model
                ->get_by_code('IN_PROGRESS');


            $this->Request_model->update(
                $request_id,
                array(
                    'status_id' =>
                        $status_progress->id
                )
            );


            // -------------------------------------------------
            // ACTIVITY LOG
            // -------------------------------------------------

            log_activity(
                'UAT_FAILED',
                'Testing',
                'UAT Failed for request #' .
                $request->request_no .
                '. Sent back for revision.'
            );


            // -------------------------------------------------
            // WARNING ALERT
            // -------------------------------------------------

            set_swal_alert(
                'warning',
                'UAT Failed',
                'Request #' .
                $request->request_no .
                ' failed testing and has been returned to In Progress.'
            );
        }


        // =====================================================
        // REDIRECT
        // =====================================================

        redirect(
            'requests/view/' . $request_id
        );
    }

	public function record_line()
	{
		$request_id  = $this->input->post('request_id');
		$line_id     = $this->input->post('line_id');
		$test_status = $this->input->post('test_status');
		$test_notes  = $this->input->post('test_notes', TRUE);

		$now = date('Y-m-d H:i:s');


		// =====================================================
		// CEK REQUEST
		// =====================================================

		$request = $this->Request_model->get_by_id($request_id);

		if (!$request) {

			set_swal_alert(
				'error',
				'Not Found',
				'Request not found.'
			);

			redirect('testing');
			return;
		}


		// =====================================================
		// CEK REQUEST LINE
		// =====================================================

		$line = $this->db
			->where('id', $line_id)
			->where('request_header_id', $request_id)
			->get('requests')
			->row();

		if (!$line) {

			set_swal_alert(
				'error',
				'Not Found',
				'Request line not found.'
			);

			redirect('requests/view/' . $request_id);
			return;
		}


		// =====================================================
		// CEK APAKAH LINE SUDAH DITESTING
		// =====================================================

		$existing_testing = $this->db
			->where('request_header_id', $request_id)
			->where('request_id', $line_id)
			->get('request_testing')
			->row();

		if ($existing_testing) {

			set_swal_alert(
				'warning',
				'Already Tested',
				'This request line has already been tested.'
			);

			redirect('requests/view/' . $request_id);
			return;
		}


		// =====================================================
		// INSERT TESTING LOG PER LINE
		// =====================================================

		$this->Testing_model->insert(
			array(
				'request_header_id' =>
					$request_id,

				'request_id' =>
					$line_id,

				'tester_id' =>
					$this->user_id,

				'test_date' =>
					$now,

				'test_status' =>
					$test_status,

				'test_notes' =>
					$test_notes,

				'created_at' =>
					$now
			)
		);


		// =====================================================
		// JIKA PASSED
		// UPDATE TESTING STATUS LINE
		// =====================================================

		if ($test_status === 'passed') {

			$this->db
				->where('id', $line_id)
				->where('request_header_id', $request_id)
				->update(
					'requests',
					array(
						'testing_done' =>
							1,

						'testing_done_date' =>
							$now
					)
				);


			// =================================================
			// HITUNG TOTAL LINE
			// =================================================

			$total_lines = $this->db
				->where(
					'request_header_id',
					$request_id
				)
				->count_all_results('requests');


			// =================================================
			// HITUNG LINE YANG SUDAH TESTING
			// =================================================

			$total_testing_done = $this->db
				->where(
					'request_header_id',
					$request_id
				)
				->where(
					'testing_done',
					1
				)
				->count_all_results('requests');


			// =================================================
			// CEK APAKAH INI LINE TERAKHIR
			// =================================================

			if (
				$total_lines > 0 &&
				$total_lines == $total_testing_done
			) {

				// =============================================
				// SEMUA LINE SUDAH TESTING
				// UPDATE REQUEST HEADER
				// =============================================

				$this->db
					->where(
						'id',
						$request_id
					)
					->update(
						'request_header',
						array(
							'testing_done' =>
								1,

							'testing_done_date' =>
								$now
						)
					);


				// =============================================
				// UPDATE STATUS REQUEST
				// =============================================

				$this->Request_model->update(
					$request_id,
					array(
						'status_id' =>
							12
					)
				);


				// =============================================
				// ACTIVITY LOG
				// =============================================

				log_activity(
					'UAT_PASSED',
					'Testing',
					'All UAT passed for request #' .
					$request->request_no
				);


				// =============================================
				// SUCCESS ALERT
				// =============================================

				set_swal_alert(
					'success',
					'UAT Passed!',
					'All request lines for #' .
					$request->request_no .
					' have passed testing and the request is now COMPLETED.'
				);

			} else {

				// =============================================
				// BELUM SEMUA LINE SELESAI
				// =============================================

				set_swal_alert(
					'success',
					'Line Testing Passed',
					'Testing for this request line has passed. ' .
					$total_testing_done .
					' of ' .
					$total_lines .
					' lines have been tested.'
				);
			}


		} else {

			// =================================================
			// UAT FAILED
			// =================================================

			$status_progress = $this->Status_model
				->get_by_code('IN_PROGRESS');


			$this->Request_model->update(
				$request_id,
				array(
					'status_id' =>
						$status_progress->id
				)
			);


			// =================================================
			// ACTIVITY LOG
			// =================================================

			log_activity(
				'UAT_FAILED',
				'Testing',
				'UAT Failed for request #' .
				$request->request_no .
				', line #' .
				$line_id .
				'. Sent back for revision.'
			);


			// =================================================
			// WARNING ALERT
			// =================================================

			set_swal_alert(
				'warning',
				'UAT Failed',
				'This request line failed testing and has been returned to In Progress.'
			);
		}


		// =====================================================
		// REDIRECT
		// =====================================================

		redirect(
			'requests/view/' . $request_id
		);
	}
}
