<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB $db
 */
class Test extends CI_Controller {

    public function index()
    {
        $this->load->database();

        $query = $this->db->query("SELECT NOW() AS current_time");
        $row = $query->row();

        echo "Current Time from Database: " . $row->current_time;
    }

    public function db_test()
    {
        $this->load->database();
        if ($this->db->conn_id)
        {
            echo "Database Connected!";
        } else {
            echo "Database Connection Failed";
        }
    }
}