<?php

defined('BASEPATH') or exit('No direct script access allowed');

class About_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('About_model');
    }

    public function index()
    {
        $data = $this->About_model->get_page_data();
        $data['counts'] = $this->About_model->get_counts();
        $data['title'] = 'About Us';
        $data['page_css'] = array('assets/css/about_us.css');

        $this->load->view('layout/head', $data);
        $this->load->view('layout/nav');
        $this->load->view('about_us/about_us', $data);
        $this->load->view('layout/footer');
    }
}
