<?php

class User extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all()
    {
        return $this->db->get('users')->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('users', array('id' => $id))->row();
    }

    public function get_by_email($email)
    {
        return $this->db->get_where('users', array('email' => $email))->row();
    }

    public function create($data)
    {
        return $this->db->insert('users', $data);
    }

    public function update($id, $data)
    {
        return $this->db->update('users', $data, array('id' => $id));
    }

    public function delete($id)
    {
        return $this->db->delete('users', array('id' => $id));
    }
}