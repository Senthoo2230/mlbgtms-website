<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Event_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Home_model');
    }

    public function index()
    {
        $data['title'] = 'Events';
        $data['events'] = $this->Home_model->get_all_events();

        $this->load->view('layout/head', $data);
        $this->load->view('layout/nav');
        $this->load->view('events/events', $data);
        $this->load->view('layout/footer');
    }
}
