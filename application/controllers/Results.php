<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Results extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Request_model');
        $this->load->model('Result_model');
        $this->load->model('Status_model');
    }

    public function index() {
        $this->check_role(array('Admin IT', 'IT Staff', 'Vendor'));

        $data['page_title'] = 'Work Execution & Completion';
        $data['active_menu'] = 'results';

        $filters = array('status_code' => 'IN_PROGRESS');
        if ($this->role_name === 'IT Staff') {
            $filters['assigned_to'] = $this->user_id;
        }

        $data['requests'] = $this->Request_model->get_filtered($filters);
        $this->render_page('results/index', $data);
    }

    public function submit()
    {
        $this->check_role(array('Admin IT', 'IT Staff', 'Vendor'));

        $request_id = $this->input->post('request_id');
        $work_summary = $this->input->post('work_summary', TRUE);
        $resolution_details = $this->input->post('resolution_details', TRUE);
        $vendor_notes = $this->input->post('vendor_notes', TRUE);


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

            redirect('results');
            return;
        }


        // =====================================================
        // INSERT WORK RESULT
        // =====================================================

        $this->Result_model->insert(
            array(
                'request_id' =>
                    $request_id,

                'worker_id' =>
                    $this->user_id,

                'completion_date' =>
                    date('Y-m-d H:i:s'),

                'work_summary' =>
                    $work_summary,

                'resolution_details' =>
                    $resolution_details,

                'vendor_notes' =>
                    $vendor_notes,

                'created_at' =>
                    date('Y-m-d H:i:s')
            )
        );


        // =====================================================
        // UPDATE STATUS REQUEST
        // TESTING
        // =====================================================

        $status_testing = $this->Status_model
            ->get_by_code('TESTING');

        if (!$status_testing) {

            set_swal_alert(
                'error',
                'Status Not Found',
                'TESTING status was not found.'
            );

            redirect(
                'requests/view/' . $request_id
            );

            return;
        }


        $this->Request_model->update(
            $request_id,
            array(
                'status_id' => $status_testing->id
            )
        );


        // =====================================================
        // UPDATE STATUS REQUEST HEADER
        // status_id = 12
        // =====================================================

        if (!empty($request->id)) {

            $this->db
                ->where(
                    'id',
                    $request->id
                )
                ->update(
                    'request_header',
                    array(
                        'status_id' => 12
                    )
                );
        }


        // =====================================================
        // ACTIVITY LOG
        // =====================================================

        log_activity(
            'SUBMIT_RESULT',
            'Results',
            'Work completed for request #' .
            $request->request_no
        );


        // =====================================================
        // SUCCESS ALERT
        // =====================================================

        set_swal_alert(
            'success',
            'Work Submitted',
            'Completion details saved. Request #' .
            $request->request_no .
            ' is now in User Testing phase.'
        );


        // =====================================================
        // REDIRECT
        // =====================================================

        redirect(
            'requests/view/' . $request_id
        );
    }
}
