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
        $data['page_css'] = array('assets/css/events.css');
        $data['events'] = $this->Home_model->get_all_events();

        $this->load->view('layout/head', $data);
        $this->load->view('layout/nav');
        $this->load->view('events/events', $data);
        $this->load->view('layout/footer');
    }

    public function view($id)
    {
        $event = $this->Home_model->get_event((int) $id);

        if (!$event) {
            show_404();
        }

        $data['title'] = $event->event_title;
        $data['page_css'] = array('assets/css/events.css', 'assets/css/event_single.css');
        $data['event'] = $event;
        $data['event_images'] = $this->Home_model->get_event_images((int) $id);

        $this->load->view('layout/head', $data);
        $this->load->view('layout/nav');
        $this->load->view('events/event_single', $data);
        $this->load->view('layout/footer');
    }
}
