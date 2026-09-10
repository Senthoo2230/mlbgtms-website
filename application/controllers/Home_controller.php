<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Home_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Home_model');
    }


    public function index()
    {
        $data['title'] = "Home";
        $data['teachers'] = $this->Home_model->get_teachers();
        $data['counts'] = $this->Home_model->get_counts();
        $data['events'] = $this->Home_model->get_events();

        $this->load->view('layout/head', $data);
        $this->load->view('layout/nav');
        $this->load->view('home/home');
        $this->load->view('layout/footer');
        $this->load->view('home/home_script');
    }
}
        
    /* End of file  home_controller.php */
