<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input $input
 * @property CI_Session $session
 * @property User $User
 * @property CI_DB_query_builder $db
 * @property CI_Upload $upload
 */
class UserController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
    }

    public function profile()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        $user_id = $this->session->userdata('user_id');
        $user    = $this->User->get_by_id($user_id);

        $data = [
            'title' => 'User Profile',
            'user'  => $user
        ];

        $this->load->view('pages/profile', $data);
    }

    public function profile_update()
    {
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }

        $user_id = $this->session->userdata('user_id');
        $user    = $this->User->get_by_id($user_id);

        $data = [
            'name'  => $this->input->post('name', TRUE),
            'email' => $this->input->post('email', TRUE),
        ];

        $old_password = $this->input->post('old_password');
        $password     = $this->input->post('password');
        $confirm      = $this->input->post('password_confirmation');

        // Jika user ingin ganti password
        if ($old_password || $password || $confirm) {

            if (!$old_password) {
                $this->session->set_flashdata('error', 'Old password wajib diisi');
                redirect('profile');
            }

            if (!password_verify($old_password, $user->password)) {
                $this->session->set_flashdata('error', 'Old password salah');
                redirect('profile');
            }

            if ($password !== $confirm) {
                $this->session->set_flashdata('error', 'Password tidak sama');
                redirect('profile');
            }

            if (strlen($password) < 6) {
                $this->session->set_flashdata('error', 'Password minimal 6 karakter');
                redirect('profile');
            }

            $data['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        if (!empty($_FILES['profile_image']['name'])) {
            
            $upload_path = FCPATH . 'assets/images/profiles/';
            
            // Pastikan direktori ada
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }
            
            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048;
            $config['file_name']     = 'profile_' . $user_id . '_' . time();

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('profile_image')) {
                $this->session->set_flashdata('error', $this->upload->display_errors() . $upload_path);
                redirect('profile');
            }

            $uploadData = $this->upload->data();

            // SIMPAN PATH RELATIF KE DATABASE
            $data['image_path'] = 'assets/images/profiles/' . $uploadData['file_name'];
        }

        $this->User->update($user_id, $data);

        $this->session->set_flashdata('success', 'Profile berhasil diperbarui');
        redirect('profile');
    }
}
