<?php

/**
 * @property CI_Migration $migration
 */
class Migrate extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('migration');
    }

    public function index()
    {
        if ($this->migration->current() === FALSE)
        {
            show_error($this->migration->error_string());
        }
        else
        {
            echo "Migrations completed successfully!";
        }
    }

    public function latest()
    {
        if ($this->migration->latest() === FALSE)
        {
            show_error($this->migration->error_string());
        }
        else
        {
            echo "Latest migrations completed successfully!\n";
        }
    }

    public function version($target_version = 0)
    {
        if ($this->migration->version($target_version) === FALSE)
        {
            show_error($this->migration->error_string());
        }
        else
        {
            echo "Migration to version {$target_version} completed!\n";
        }
    }
}