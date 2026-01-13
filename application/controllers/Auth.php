<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input $input
 * @property CI_Session $session
 * @property User $User
 */
class Auth extends CI_Controller {

    private $baseUrl;

    public function __construct()
    {
        parent::__construct();
        $this->baseUrl = isset($_ENV['BASE_URL']) ? $_ENV['BASE_URL'] : '';
    }

    public function login()
    {
        if ($this->session->userdata('logged_in')) {
            redirect($this->baseUrl);
        }

        $data = [
            'title' => 'User Login',
            
        ];
        $this->load->view('auth/login', $data);
    }

    public function login_action()
    {
        $this->load->model('User');
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $verifyEmail = $this->User->get_by_email($email);

        if ($verifyEmail && password_verify($password, $verifyEmail->password)) {
            $session_data = [
                'user_id' => $verifyEmail->id,
                'email' => $verifyEmail->email,
                'name' => $verifyEmail->name,
                'logged_in' => true,
                'logged_in_time' => date('Y-m-d H:i:s')
            ];
            $this->session->set_userdata($session_data);

            redirect($this->baseUrl);
        } else {
            $this->load->view('auth/login', ['error' => 'Invalid email or password.']);
        }
    }

    public function register()
    {
        if ($this->session->userdata('logged_in')) {
            redirect($this->baseUrl);
        }

        $this->load->view('auth/register');
    }

    public function register_action()
    {
        $this->load->model('User');

        $data = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'role' => 'user'
        ];

        $session_data = [
            'email' => $data['email'],
            'name' => $data['name'],
            'logged_in' => true
        ];
        $this->session->set_userdata($session_data);

        $this->User->create($data);
        redirect($this->baseUrl);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect($this->baseUrl);
    }
}