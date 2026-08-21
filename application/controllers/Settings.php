<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role(array('Admin IT'));
        $this->load->model('Setting_model');
    }

    public function index() {
        $data['page_title'] = 'System Settings';
        $data['active_menu'] = 'settings';
        $data['settings'] = $this->Setting_model->get_all();
        $this->render_page('master/settings', $data);
    }

    public function update() {
        $settings_data = $this->input->post('settings');
        if (is_array($settings_data)) {
            foreach ($settings_data as $key => $val) {
                $this->Setting_model->save_key($key, $val);
            }
        }
        log_activity('UPDATE_SETTINGS', 'Settings', 'Updated system preferences');
        set_swal_alert('success', 'Settings Saved', 'System configurations have been updated.');
        redirect('settings');
    }
}
