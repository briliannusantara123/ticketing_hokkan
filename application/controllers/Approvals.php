<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Approvals extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Request_model');
        $this->load->model('Approval_model');
        $this->load->model('Status_model');
        $this->load->model('User_model');
        $this->load->model('Vendor_model');
    }

    public function index() {
        $this->check_role(array('Admin IT', 'Manager', 'Director'));

        $data['page_title'] = 'Approval Queue & Assignments';
        $data['active_menu'] = 'approvals';

        $role = $this->role_name;
        $filters = array();

        $data['pending_requests'] = $this->Request_model->get_filtered($filters);

        $this->render_page('approvals/index', $data);
    }

    public function process() {
        $this->check_role(array('Admin IT', 'Manager', 'Director'));

        $request_id = $this->input->post('request_id');
        $action = $this->input->post('action'); // approve, reject, assign
        $notes = $this->input->post('notes', TRUE);

        $request = $this->Request_model->get_by_id($request_id);
        if (!$request) {
            set_swal_alert('error', 'Not Found', 'Request not found.');
            redirect('approvals');
        }

        $threshold = floatval($this->get_setting('director_approval_cost_threshold', '5000000'));

        if ($action === 'approve') {
            if ($this->role_name === 'Manager') {
                // If total cost exceeds threshold, escalate to Director
                if ($request->total_cost > $threshold || $request->priority_level >= 4) {
                    $status_next = $this->Status_model->get_by_code('PENDING_DIR');
                    $this->Request_model->update($request_id, array('status_id' => $status_next->id));

                    // Add Director approval record
                    $director = $this->User_model->get_by_role('Director');
                    $director_id = !empty($director) ? $director[0]->id : 1;

                    $this->Approval_model->insert(array(
                        'request_id' => $request_id,
                        'approver_id' => $director_id,
                        'role_level' => 'Director',
                        'approval_status' => 'pending',
                        'created_at' => date('Y-m-d H:i:s')
                    ));
                } else {
                    $status_next = $this->Status_model->get_by_code('APPROVED');
                    $this->Request_model->update($request_id, array('status_id' => $status_next->id));
                }

                // Update current approval record
                $this->db->where('request_id', $request_id)
                    ->where('role_level', 'Manager')
                    ->update('request_approvals', array(
                        'approval_status' => 'approved',
                        'notes' => $notes,
                        'approved_at' => date('Y-m-d H:i:s')
                    ));

                log_activity('APPROVE_MANAGER', 'Approvals', 'Manager approved request #' . $request->request_no);
                set_swal_alert('success', 'Approved', 'Manager approval recorded for request #' . $request->request_no);

            } elseif ($this->role_name === 'Director') {
                $status_approved = $this->Status_model->get_by_code('APPROVED');
                $this->Request_model->update($request_id, array('status_id' => $status_approved->id));

                $this->db->where('request_id', $request_id)
                    ->where('role_level', 'Director')
                    ->update('request_approvals', array(
                        'approval_status' => 'approved',
                        'notes' => $notes,
                        'approved_at' => date('Y-m-d H:i:s')
                    ));

                log_activity('APPROVE_DIRECTOR', 'Approvals', 'Director approved request #' . $request->request_no);
                set_swal_alert('success', 'Approved', 'Director approval recorded for request #' . $request->request_no);
            }

        } elseif ($action === 'assign') {
            // Admin IT assigns ticket to IT Staff or Vendor
            $this->check_role(array('Admin IT'));
            $assigned_to = $this->input->post('assigned_to');
            $vendor_id = $this->input->post('vendor_id');

            $status_progress = $this->Status_model->get_by_code('IN_PROGRESS');

            $update_data = array(
                'status_id' => $status_progress->id,
                'assigned_to' => $assigned_to ? $assigned_to : NULL,
                'vendor_id' => $vendor_id ? $vendor_id : NULL
            );

            $this->Request_model->update($request_id, $update_data);

            log_activity('ASSIGN_REQUEST', 'Approvals', 'Admin assigned request #' . $request->request_no . ' to staff/vendor');
            set_swal_alert('success', 'Assigned', 'Request #' . $request->request_no . ' is now In Progress.');

        } elseif ($action === 'reject') {
            $status_rejected = $this->Status_model->get_by_code('REJECTED');
            $this->Request_model->update($request_id, array('status_id' => $status_rejected->id));

            $this->Approval_model->insert(array(
                'request_id' => $request_id,
                'approver_id' => $this->user_id,
                'role_level' => $this->role_name,
                'approval_status' => 'rejected',
                'notes' => $notes,
                'approved_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s')
            ));

            log_activity('REJECT_REQUEST', 'Approvals', 'Request #' . $request->request_no . ' rejected by ' . $this->role_name);
            set_swal_alert('warning', 'Rejected', 'Request #' . $request->request_no . ' has been rejected.');
        }

        redirect('requests/view/' . $request_id);
    }
}
