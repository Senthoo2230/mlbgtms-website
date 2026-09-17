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

    public function get_all_teachers()
    {
        return $this->db
            ->order_by('lastname', 'ASC')
            ->order_by('firstname', 'ASC')
            ->get('teachers')
            ->result();
    }

    public function get_teacher($id)
    {
        return $this->db
            ->where('id', $id)
            ->get('teachers')
            ->row();
    }

    public function get_counts()
    {
        return $this->db
            ->get('counts')
            ->row();
    }

    public function update_counts($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('counts', $data);
    }

    public function update_teacher($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('teachers', $data);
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

    public function get_event($id)
    {
        return $this->db
            ->where('id', $id)
            ->get('events')
            ->row();
    }

    public function update_event($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('events', $data);
    }

    public function get_event_images($event_id)
    {
        return $this->db
            ->where('event_id', $event_id)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('event_images')
            ->result();
    }
}
                        
/* End of file Home.php */
