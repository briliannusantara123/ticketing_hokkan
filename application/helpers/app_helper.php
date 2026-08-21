<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('get_ci')) {
    function get_ci() {
        return get_instance();
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in() {
        $ci = get_ci();
        return $ci->session->userdata('logged_in') === TRUE;
    }
}

if (!function_exists('get_session_user')) {
    function get_session_user($key = NULL) {
        $ci = get_ci();
        $user = $ci->session->userdata('user');
        if ($key && is_array($user)) {
            return isset($user[$key]) ? $user[$key] : NULL;
        }
        return $user;
    }
}

if (!function_exists('generate_request_no')) {
    function generate_request_no() {
        $ci = get_ci();
        $count = (int) $ci->db->count_all('requests');
        $next_number = $count + 1;
        $roman_months = array(
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        );
        $month = date('n');
        $year = date('Y');
        $roman = isset($roman_months[$month]) ? $roman_months[$month] : '';

        return sprintf('%03d/REQ-IT/HDI/%s/%s', $next_number, $roman, $year);
    }
}

if (!function_exists('generate_register_no')) {

    function generate_register_no()
    {
        $ci = get_ci();

        // =====================================================
        // AMBIL TAHUN DARI SETTINGS
        // =====================================================

        $setting = $ci->db
            ->where('setting_key', 'register_no')
            ->get('settings')
            ->row();

        if (!$setting) {
            // Jika setting belum ada
            $year = date('Y');
        } else {

            // Contoh:
            // /REQ-IT/HDI/2026

            $setting_value = trim($setting->setting_value);

            // Ambil 4 digit tahun terakhir
            if (preg_match('/(\d{4})$/', $setting_value, $matches)) {
                $year = $matches[1];
            } else {
                $year = date('Y');
            }
        }


        // =====================================================
        // AMBIL REGISTER TERAKHIR
        // =====================================================

        $last_register = $ci->db
            ->select('register_no')
            ->from('request_header')
            ->where('register_no IS NOT NULL', NULL, FALSE)
            ->where('register_no !=', '')
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get()
            ->row();


        $next_number = 1;


        // =====================================================
        // CEK REGISTER TERAKHIR
        // =====================================================

        if ($last_register && !empty($last_register->register_no)) {

            // Contoh:
            // 004/REQ-IT/HDI/VIII/2026

            $last_register_no = $last_register->register_no;


            // -------------------------------------------------
            // AMBIL TAHUN DARI REGISTER TERAKHIR
            // -------------------------------------------------

            if (
                preg_match(
                    '/(\d{4})$/',
                    $last_register_no,
                    $year_matches
                )
            ) {

                $last_year = $year_matches[1];


                // -------------------------------------------------
                // JIKA TAHUN SAMA
                // -------------------------------------------------

                if ($last_year == $year) {

                    // Ambil nomor di bagian paling depan
                    // 004/REQ-IT/HDI/VIII/2026
                    // ^^^
                    
                    if (
                        preg_match(
                            '/^(\d+)\//',
                            $last_register_no,
                            $number_matches
                        )
                    ) {

                        $last_number =
                            (int) $number_matches[1];

                        $next_number =
                            $last_number + 1;
                    }

                }

                // -------------------------------------------------
                // JIKA TAHUN BERBEDA
                // -------------------------------------------------
                // Tetap 1
            }
        }


        // =====================================================
        // FORMAT REGISTER NUMBER
        // =====================================================

        return sprintf(
            '%03d/REQ-IT/HDI/%s',
            $next_number,
            $year
        );
    }
}

if (!function_exists('log_activity')) {
    function log_activity($action, $module, $description) {
        $ci = get_ci();
        $user_id = get_session_user('id');
        $data = array(
            'user_id' => $user_id ? $user_id : NULL,
            'action' => strtoupper($action),
            'module' => ucfirst($module),
            'description' => $description,
            'ip_address' => $ci->input->ip_address(),
            'created_at' => date('Y-m-d H:i:s')
        );
        $ci->db->insert('activity_logs', $data);
    }
}

if (!function_exists('set_swal_alert')) {
    function set_swal_alert($type, $title, $message) {
        $ci = get_ci();
        $ci->session->set_flashdata('swal_alert', array(
            'type' => $type, // success, error, warning, info
            'title' => $title,
            'message' => $message
        ));
    }
}

if (!function_exists('render_status_badge')) {
    function render_status_badge($status_name, $badge_color = 'secondary') {
        $color = $badge_color ? $badge_color : 'secondary';
        return '<span class="badge badge-' . html_escape($color) . ' p-2"><i class="fas fa-tag mr-1"></i>' . html_escape($status_name) . '</span>';
    }
}

if (!function_exists('render_priority_badge')) {
    function render_priority_badge($priority_name, $level = 1) {
        $color = 'secondary';
        if ($level == 4) $color = 'danger';
        elseif ($level == 3) $color = 'warning';
        elseif ($level == 2) $color = 'info';
        elseif ($level == 1) $color = 'secondary';
        
        return '<span class="badge badge-' . $color . ' p-1"><i class="fas fa-exclamation-circle mr-1"></i>' . html_escape($priority_name) . '</span>';
    }
}

if (!function_exists('format_rupiah')) {
    function format_rupiah($amount) {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('format_datetime')) {
    function format_datetime($datetime) {
        if (!$datetime || $datetime == '0000-00-00 00:00:00') return '-';
        return date('d M Y H:i', strtotime($datetime));
    }
}

if (!function_exists('format_date')) {
    function format_date($date) {
        if (!$date || $date == '0000-00-00') return '-';
        return date('d M Y', strtotime($date));
    }
}
