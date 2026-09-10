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

    // Get all events
    public function get_events()
    {
        $this->db->order_by('event_date', 'DESC');
        $this->db->limit(3);

        return $this->db->get('events')->result();
    }

    public function get_all_events()
    {
        return $this->db
            ->order_by('event_date', 'DESC')
            ->get('events')
            ->result();
    }
}
                        
/* End of file Home.php */
