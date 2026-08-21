<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->check_role(array('Admin IT'));
        $this->load->model('User_model');
        $this->load->model('Role_model');
        $this->load->model('Department_model');
        $this->load->model('Employee_model');
    }

    public function index() {
        $data['page_title'] = 'User Management';
        $data['active_menu'] = 'users';
        $data['users'] = $this->User_model->get_all();
        $data['roles'] = $this->Role_model->get_all();
        $data['departments'] = $this->Department_model->get_all();
        $this->render_page('master/users', $data);
    }

    public function store()
	{
		// =====================================================
		// VALIDATION
		// =====================================================

		$this->form_validation->set_rules(
			'username',
			'Username',
			'required|trim|is_unique[users.username]'
		);

		$this->form_validation->set_rules(
			'full_name',
			'Full Name',
			'required|trim'
		);

		$this->form_validation->set_rules(
			'email',
			'Email',
			'required|trim|valid_email|is_unique[users.email]'
		);

		$this->form_validation->set_rules(
			'password',
			'Password',
			'required|min_length[6]'
		);

		$this->form_validation->set_rules(
			'role_id',
			'Role',
			'required|integer'
		);

		$this->form_validation->set_rules(
			'nip',
			'NIP',
			'trim'
		);

		$this->form_validation->set_rules(
			'position',
			'Position',
			'trim'
		);

		// =====================================================
		// VALIDATION EMPLOYEE
		// =====================================================

		if ($this->input->post('department_id')) {

			$this->form_validation->set_rules(
				'department_id',
				'Department',
				'required|integer'
			);

			$this->form_validation->set_rules(
				'nip',
				'NIP',
				'required|trim|is_unique[employees.nip]'
			);

			$this->form_validation->set_rules(
				'position',
				'Position',
				'required|trim'
			);
		}

		// =====================================================
		// CHECK VALIDATION
		// =====================================================

		if ($this->form_validation->run() == FALSE) {

			set_swal_alert(
				'error',
				'Validation Error',
				validation_errors()
			);

			redirect('users');
			return;
		}

		// =====================================================
		// SIGNATURE
		// =====================================================

		$signature = $this->input->post('signature', FALSE);

		$signature_file = NULL;

		if (!empty($signature)) {

			// Cek format Base64 image
			if (preg_match(
				'/^data:image\/(png|jpeg|jpg);base64,/',
				$signature,
				$matches
			)) {

				// Ambil ekstensi
				$extension = strtolower($matches[1]);

				if ($extension === 'jpeg') {
					$extension = 'jpg';
				}

				// Hapus prefix Base64
				$signature = preg_replace(
					'/^data:image\/(png|jpeg|jpg);base64,/',
					'',
					$signature
				);

				// Decode Base64
				$signature_data = base64_decode(
					$signature,
					true
				);

				if ($signature_data !== false) {

					// =====================================================
					// BUAT IMAGE DARI DATA
					// =====================================================

					$image = imagecreatefromstring($signature_data);

					if ($image !== false) {

						$width  = imagesx($image);
						$height = imagesy($image);

						// =====================================================
						// CARI BATAS AREA TANDA TANGAN
						// =====================================================

						$minX = $width;
						$minY = $height;
						$maxX = 0;
						$maxY = 0;

						$found = false;

						for ($y = 0; $y < $height; $y++) {

							for ($x = 0; $x < $width; $x++) {

								$rgba = imagecolorat(
									$image,
									$x,
									$y
								);

								$alpha = ($rgba & 0x7F000000) >> 24;

								// Jika pixel tidak transparan
								if ($alpha < 127) {

									$minX = min($minX, $x);
									$minY = min($minY, $y);
									$maxX = max($maxX, $x);
									$maxY = max($maxY, $y);

									$found = true;
								}
							}
						}

						// =====================================================
						// JIKA ADA TANDA TANGAN
						// =====================================================

						if ($found) {

							// Tambahkan sedikit padding
							$padding = 10;

							$minX = max(
								0,
								$minX - $padding
							);

							$minY = max(
								0,
								$minY - $padding
							);

							$maxX = min(
								$width - 1,
								$maxX + $padding
							);

							$maxY = min(
								$height - 1,
								$maxY + $padding
							);

							// Ukuran hasil crop
							$cropWidth =
								$maxX - $minX + 1;

							$cropHeight =
								$maxY - $minY + 1;

							// =====================================================
							// BUAT CANVAS BARU
							// =====================================================

							$cropped = imagecreatetruecolor(
								$cropWidth,
								$cropHeight
							);

							// Transparan
							imagealphablending(
								$cropped,
								false
							);

							imagesavealpha(
								$cropped,
								true
							);

							$transparent = imagecolorallocatealpha(
								$cropped,
								255,
								255,
								255,
								127
							);

							imagefill(
								$cropped,
								0,
								0,
								$transparent
							);

							// =====================================================
							// CROP GAMBAR
							// =====================================================

							imagecopy(
								$cropped,
								$image,
								0,
								0,
								$minX,
								$minY,
								$cropWidth,
								$cropHeight
							);

							// =====================================================
							// FOLDER SIGNATURE
							// =====================================================

							$upload_path =
								FCPATH . 'uploads/signatures/';

							if (!is_dir($upload_path)) {

								mkdir(
									$upload_path,
									0755,
									TRUE
								);
							}

							// =====================================================
							// NAMA FILE
							// =====================================================

							$signature_file =
								'signature_' .
								date('YmdHis') .
								'_' .
								uniqid() .
								'.png';

							// =====================================================
							// SIMPAN PNG
							// =====================================================

							$saved = imagepng(
								$cropped,
								$upload_path . $signature_file
							);

							// Hapus resource
							imagedestroy($cropped);
							imagedestroy($image);

							// =====================================================
							// CEK HASIL
							// =====================================================

							if (!$saved) {

								set_swal_alert(
									'error',
									'Signature Error',
									'Signature gagal disimpan.'
								);

								redirect('users');
								return;
							}

						} else {

							// Tidak ada coretan
							imagedestroy($image);

							set_swal_alert(
								'error',
								'Signature Error',
								'Signature belum dibuat.'
							);

							redirect('users');
							return;
						}

					} else {

						set_swal_alert(
							'error',
							'Signature Error',
							'Format signature tidak valid.'
						);

						redirect('users');
						return;
					}
				}
			}
		}

		// =====================================================
		// INSERT USER
		// =====================================================

		$user_id = $this->User_model->insert(array(

			'role_id' =>
				$this->input->post('role_id'),

			'username' =>
				$this->input->post('username', TRUE),

			'password' =>
				password_hash(
					$this->input->post('password'),
					PASSWORD_BCRYPT
				),

			'email' =>
				$this->input->post('email', TRUE),

			'full_name' =>
				$this->input->post('full_name', TRUE),

			'phone' =>
				$this->input->post('phone', TRUE),

			'status' =>
				$this->input->post('status')
					? $this->input->post('status')
					: 'active',

			'created_at' =>
				date('Y-m-d H:i:s')
		));

		// =====================================================
		// INSERT EMPLOYEE
		// =====================================================

		if (
			$this->input->post('department_id') &&
			$this->input->post('nip') &&
			$this->input->post('position')
		) {

			$this->Employee_model->insert(array(

				'user_id' =>
					$user_id,

				'department_id' =>
					$this->input->post('department_id'),

				'nip' =>
					$this->input->post('nip', TRUE),

				'position' =>
					$this->input->post('position', TRUE),

				'signature' =>
					$signature_file,

				'status' =>
					'active',

				'created_at' =>
					date('Y-m-d H:i:s')
			));
		}

		// =====================================================
		// LOG ACTIVITY
		// =====================================================

		log_activity(
			'CREATE_USER',
			'Users',
			'Created new user: ' .
			$this->input->post('username')
		);

		// =====================================================
		// SUCCESS MESSAGE
		// =====================================================

		set_swal_alert(
			'success',
			'User Created',
			'New user account has been successfully registered.'
		);

		// =====================================================
		// REDIRECT
		// =====================================================

		redirect('users');
	}

    public function update($id)
{
    // =====================================================
    // GET USER
    // =====================================================

    $user = $this->User_model->get_by_id($id);

    if (!$user) {
        redirect('users');
        return;
    }


    // =====================================================
    // VALIDATION
    // =====================================================

    $this->form_validation->set_rules(
        'role_id',
        'Role',
        'required|integer'
    );

    $this->form_validation->set_rules(
        'full_name',
        'Full Name',
        'required|trim'
    );

    $this->form_validation->set_rules(
        'email',
        'Email',
        'required|trim|valid_email'
    );

    $this->form_validation->set_rules(
        'phone',
        'Phone',
        'trim'
    );


    // =====================================================
    // CHECK VALIDATION
    // =====================================================

    if ($this->form_validation->run() == FALSE) {

        set_swal_alert(
            'error',
            'Validation Error',
            validation_errors()
        );

        redirect('users');
        return;
    }


    // =====================================================
    // UPDATE USER
    // =====================================================

    $user_data = array(

        'role_id' =>
            $this->input->post('role_id'),

        'full_name' =>
            $this->input->post('full_name', TRUE),

        'email' =>
            $this->input->post('email', TRUE),

        'phone' =>
            $this->input->post('phone', TRUE),

        'status' =>
            $this->input->post('status')
    );


    // =====================================================
    // UPDATE PASSWORD
    // =====================================================

    $password = $this->input->post('password');

    if (!empty($password)) {

        $user_data['password'] =
            password_hash(
                $password,
                PASSWORD_BCRYPT
            );
    }


    $this->User_model->update(
        $id,
        $user_data
    );


    // =====================================================
    // GET EMPLOYEE
    // =====================================================

    $emp =
        $this->Employee_model
            ->get_by_user_id($id);


    // =====================================================
    // EMPLOYEE DATA
    // =====================================================

    $emp_data = array();


    // =====================================================
    // DEPARTMENT
    // =====================================================

    $department_id =
        $this->input->post('department_id');

    if (
        $department_id !== null &&
        $department_id !== ''
    ) {

        $emp_data['department_id'] =
            (int) $department_id;
    }


    // =====================================================
    // NIP
    // =====================================================

    $nip =
        trim(
            $this->input->post(
                'nip',
                TRUE
            )
        );

    /*
     * Hanya update NIP jika diisi.
     */
    if ($nip !== '') {

        $existing_nip =
            $this->Employee_model
                ->get_by_nip($nip);

        if (
            $existing_nip &&
            $existing_nip->user_id != $id
        ) {

            set_swal_alert(
                'error',
                'NIP Already Used',
                'NIP tersebut sudah digunakan oleh employee lain.'
            );

            redirect('users');
            return;
        }

        $emp_data['nip'] = $nip;
    }


    // =====================================================
    // POSITION
    // =====================================================

    $position =
        trim(
            $this->input->post(
                'position',
                TRUE
            )
        );

    if ($position !== '') {

        $emp_data['position'] =
            $position;
    }


    // =====================================================
    // SIGNATURE INPUT
    // =====================================================

    $signature =
        $this->input->post(
            'signature',
            FALSE
        );

    $remove_signature =
        $this->input->post(
            'remove_signature'
        ) == '1';


    // =====================================================
    // FOLDER SIGNATURE
    // =====================================================

    $upload_path =
        FCPATH . 'uploads/signatures/';


    if (!is_dir($upload_path)) {

        mkdir(
            $upload_path,
            0755,
            TRUE
        );
    }


    // =====================================================
    // SAVE NEW SIGNATURE
    // =====================================================

    if (
        !empty($signature) &&
        strpos(
            $signature,
            'data:image/'
        ) === 0
    ) {

        // -------------------------------------------------
        // CEK FORMAT IMAGE
        // -------------------------------------------------

        if (
            !preg_match(
                '/^data:image\/(png|jpeg|jpg);base64,/i',
                $signature,
                $matches
            )
        ) {

            set_swal_alert(
                'error',
                'Signature Error',
                'Format signature tidak valid.'
            );

            redirect('users');
            return;
        }


        // -------------------------------------------------
        // GET EXTENSION
        // -------------------------------------------------

        $extension =
            strtolower(
                $matches[1]
            );

        if ($extension === 'jpeg') {
            $extension = 'jpg';
        }


        // -------------------------------------------------
        // REMOVE BASE64 PREFIX
        // -------------------------------------------------

        $signature =
            preg_replace(
                '/^data:image\/(png|jpeg|jpg);base64,/i',
                '',
                $signature
            );


        // -------------------------------------------------
        // REMOVE WHITESPACE
        // -------------------------------------------------

        $signature =
            str_replace(
                ' ',
                '+',
                $signature
            );


        // -------------------------------------------------
        // DECODE BASE64
        // -------------------------------------------------

        $signature_data =
            base64_decode(
                $signature,
                true
            );


        if ($signature_data === false) {

            set_swal_alert(
                'error',
                'Signature Error',
                'Format signature tidak valid.'
            );

            redirect('users');
            return;
        }


        // -------------------------------------------------
        // VALIDATE IMAGE
        // -------------------------------------------------

        $image_info =
            @getimagesizefromstring(
                $signature_data
            );


        if ($image_info === false) {

            set_swal_alert(
                'error',
                'Signature Error',
                'Data signature bukan gambar yang valid.'
            );

            redirect('users');
            return;
        }


        // -------------------------------------------------
        // PASTIKAN FORMAT PNG/JPG
        // -------------------------------------------------

        $mime =
            isset($image_info['mime'])
                ? strtolower($image_info['mime'])
                : '';


        if (
            !in_array(
                $mime,
                array(
                    'image/png',
                    'image/jpeg'
                )
            )
        ) {

            set_swal_alert(
                'error',
                'Signature Error',
                'Format signature harus PNG atau JPG.'
            );

            redirect('users');
            return;
        }


        // -------------------------------------------------
        // GENERATE FILE NAME
        // -------------------------------------------------

        $signature_file =
            'signature_' .
            date('YmdHis') .
            '_' .
            uniqid() .
            '.' .
            $extension;


        // -------------------------------------------------
        // SAVE IMAGE
        // -------------------------------------------------

        $saved =
            file_put_contents(
                $upload_path .
                $signature_file,
                $signature_data
            );


        if ($saved === false) {

            set_swal_alert(
                'error',
                'Signature Error',
                'Signature gagal disimpan.'
            );

            redirect('users');
            return;
        }


        // -------------------------------------------------
        // HAPUS SIGNATURE LAMA
        // -------------------------------------------------

        if (
            $emp &&
            !empty($emp->signature)
        ) {

            $old_file =
                $upload_path .
                $emp->signature;

            if (
                file_exists($old_file)
            ) {

                unlink($old_file);
            }
        }


        // -------------------------------------------------
        // SIMPAN NAMA FILE BARU
        // -------------------------------------------------

        $emp_data['signature'] =
            $signature_file;
    }


    // =====================================================
    // REMOVE SIGNATURE LAMA
    // =====================================================

    elseif ($remove_signature) {

        if (
            $emp &&
            !empty($emp->signature)
        ) {

            $old_file =
                $upload_path .
                $emp->signature;

            if (
                file_exists($old_file)
            ) {

                unlink($old_file);
            }
        }

        $emp_data['signature'] = NULL;
    }


    // =====================================================
    // UPDATE / INSERT EMPLOYEE
    // =====================================================

    if (!empty($emp_data)) {

        if ($emp) {

            $this->Employee_model
                ->update_by_user_id(
                    $id,
                    $emp_data
                );

        } else {

            /*
             * Employee baru.
             */

            if (
                empty($emp_data['department_id']) ||
                empty($emp_data['nip']) ||
                empty($emp_data['position'])
            ) {

                set_swal_alert(
                    'error',
                    'Employee Data Incomplete',
                    'Department, NIP, dan Position wajib diisi.'
                );

                redirect('users');
                return;
            }


            $emp_data['user_id'] =
                $id;

            $emp_data['status'] =
                'active';

            $emp_data['created_at'] =
                date('Y-m-d H:i:s');


            $this->Employee_model
                ->insert(
                    $emp_data
                );
        }
    }


    // =====================================================
    // LOG ACTIVITY
    // =====================================================

    log_activity(
        'UPDATE_USER',
        'Users',
        'Updated user #' . $id
    );


    // =====================================================
    // SUCCESS
    // =====================================================

    set_swal_alert(
        'success',
        'Updated',
        'User info updated.'
    );


    redirect('users');
}

    public function delete($id) {
        $this->User_model->delete($id);
        log_activity('DELETE_USER', 'Users', 'Deleted user #' . $id);
        set_swal_alert('success', 'Deleted', 'User removed.');
        redirect('users');
    }
}
