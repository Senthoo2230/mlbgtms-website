<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Academic_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Academic_model');
    }

    public function index()
    {
        $data['title'] = 'Academics';
        $data['page_css'] = array('assets/css/academics.css');
        $term_exam_data = $this->Academic_model->get_term_exam_data();
        $data['term_exam_years'] = $term_exam_data['years'];
        $data['term_exam_terms'] = $term_exam_data['terms'];
        $data['term_exam_results'] = $term_exam_data['results'];
        $data['grades'] = $this->Academic_model->get_grades();
        $data['academic_statistics'] = $this->Academic_model->get_statistics();
        $data['primary_grade_counts'] = $this->Academic_model->get_student_grade_counts('primary');
        $data['secondary_grade_counts'] = $this->Academic_model->get_student_grade_counts('secondary');
        $data['ol_achievement_results'] = $this->Academic_model->get_ol_achievement_results();
        $data['ol_achievement_years'] = $this->Academic_model->get_ol_achievement_years();
        $data['best_performers'] = $this->Academic_model->get_best_performers();
        $data['scholarship_achievements'] = $this->Academic_model->get_scholarship_achievements();
        $data['scholarship_achievement_years'] = $this->Academic_model->get_scholarship_achievement_years();
        $data['scholarship_best_performers'] = $this->Academic_model->get_scholarship_best_performers();
        $data['scholarship_best_performer_years'] = $this->Academic_model->get_scholarship_best_performer_years();

        $this->load->view('layout/head', $data);
        $this->load->view('layout/nav');
        $this->load->view('academics/academics', $data);
        $this->load->view('layout/footer');
    }
}
