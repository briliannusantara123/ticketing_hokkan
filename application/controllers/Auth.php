<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index() {
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['page_title'] = 'Login - IT Request System';
            $this->load->view('auth/login', $data);
        } else {
            $username = $this->input->post('username', TRUE);
            $password = $this->input->post('password');

            $user = $this->User_model->get_by_username($username);

            if ($user && $user->status === 'active') {
                if (password_verify($password, $user->password)) {
                    $session_data = array(
                        'id' => $user->id,
                        'username' => $user->username,
                        'email' => $user->email,
                        'full_name' => $user->full_name,
                        'role_id' => $user->role_id,
                        'role_name' => $user->role_name,
                        'department_id' => $user->department_id,
                        'department_name' => $user->department_name
                    );
					
                    $this->session->set_userdata('logged_in', TRUE);
                    $this->session->set_userdata('user', $session_data);

                    log_activity('LOGIN', 'Auth', 'User ' . $user->username . ' logged in successfully');
                    set_swal_alert('success', 'Welcome Back!', 'Logged in successfully as ' . $user->full_name);
                    redirect('dashboard');
                } else {
                    log_activity('LOGIN_FAILED', 'Auth', 'Invalid password attempt for username: ' . $username);
                    set_swal_alert('error', 'Login Failed', 'Incorrect password. Please try again.');
                    redirect('auth');
                }
            } else {
                log_activity('LOGIN_FAILED', 'Auth', 'Invalid user or inactive user: ' . $username);
                set_swal_alert('error', 'Login Failed', 'Username not found or account inactive.');
                redirect('auth');
            }
        }
    }

    public function logout() {
        if ($this->session->userdata('logged_in')) {
            log_activity('LOGOUT', 'Auth', 'User ' . get_session_user('username') . ' logged out');
        }
        $this->session->sess_destroy();
        redirect('auth');
    }

    public function profile() {
        $user_id = get_session_user('id');
        $user = $this->User_model->get_by_id($user_id);

        $this->form_validation->set_rules('full_name', 'Full Name', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('phone', 'Phone Number', 'trim');

        if ($this->input->post('password')) {
            $this->form_validation->set_rules('password', 'New Password', 'min_length[6]');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'matches[password]');
        }

        if ($this->form_validation->run() == FALSE) {
            $data['page_title'] = 'My Profile';
            $data['active_menu'] = 'profile';
            $data['user'] = $user;
            $this->render_page('auth/profile', $data);
        } else {
            $update_data = array(
                'full_name' => $this->input->post('full_name', TRUE),
                'email' => $this->input->post('email', TRUE),
                'phone' => $this->input->post('phone', TRUE)
            );

            if ($this->input->post('password')) {
                $update_data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
            }

            $this->User_model->update($user_id, $update_data);

            // Update session data
            $user_session = $this->session->userdata('user');
            $user_session['full_name'] = $update_data['full_name'];
            $user_session['email'] = $update_data['email'];
            $this->session->set_userdata('user', $user_session);

            log_activity('UPDATE_PROFILE', 'Auth', 'User updated profile details');
            set_swal_alert('success', 'Profile Updated', 'Your profile details have been saved.');
            redirect('auth/profile');
        }
    }
}
