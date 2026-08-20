<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Home_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function get_teachers()
    {
        return $this->db
            ->order_by('RAND()')
            ->limit(3)
            ->get('teachers')
            ->result();
    }

    public function get_counts()
    {
        return $this->db
            ->get('counts')
            ->row();
    }
}
                        
/* End of file Home.php */
