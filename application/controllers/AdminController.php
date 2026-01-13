<?php 
class AdminController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load any required models, libraries, etc.
    }

    public function index() {
        // Load the admin dashboard view
        $data['content_view'] = 'pages/admin/dashboard/index';
        $data['current_page'] = 'dashboard';
        $this->load->view('layout/admin/main', $data);
    }

    public function users() {
        $data['users'] = $this->db->get('users')->result();

        $data['content_view'] = 'pages/admin/users/index';
        $data['current_page'] = 'users';
        $this->load->view('layout/admin/main', $data);
    }
}