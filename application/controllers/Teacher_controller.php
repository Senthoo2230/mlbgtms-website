<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Teacher_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Home_model');
    }

    public function index()
    {
        $data['title'] = 'Teachers';
        $data['page_css'] = array('assets/css/teachers.css');
        $data['teachers'] = $this->Home_model->get_all_teachers();

        $this->load->view('layout/head', $data);
        $this->load->view('layout/nav');
        $this->load->view('teachers/teachers', $data);
        $this->load->view('layout/footer');
    }

    public function view($id)
    {
        $teacher = $this->Home_model->get_teacher((int) $id);

        if (!$teacher) {
            show_404();
        }

        $data['title'] = trim($teacher->title . ' ' . $teacher->firstname . ' ' . $teacher->lastname);
        $data['page_css'] = array('assets/css/teacher_single.css');
        $data['teacher'] = $teacher;

        $this->load->view('layout/head', $data);
        $this->load->view('layout/nav');
        $this->load->view('teachers/teacher_single', $data);
        $this->load->view('layout/footer');
    }
}
