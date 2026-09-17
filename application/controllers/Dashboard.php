<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->library('upload');
        $this->load->model('Home_model');
        $this->load->model('About_model');

        if (!$this->session->userdata('user_id')) {
            redirect(site_url('login'));
        }
    }

    public function index()
    {
        $data = array(
            'title' => 'Dashboard',
            'page_css' => array('assets/css/dashboard.css'),
            'user_name' => $this->session->userdata('user_name'),
            'user_email' => $this->session->userdata('user_email')
        );

        $this->load->view('dashboard/index', $data);
    }

    public function home()
    {
        $data = array(
            'title' => 'Home Content',
            'page_css' => array('assets/css/dashboard.css', 'assets/css/dashboard_home.css'),
            'user_name' => $this->session->userdata('user_name'),
            'user_email' => $this->session->userdata('user_email'),
            'counts' => $this->Home_model->get_counts(),
            'saved' => FALSE
        );

        if ($this->input->method() === 'post') {
            $counts = array(
                'students' => max(0, (int) $this->input->post('students')),
                'teachers' => max(0, (int) $this->input->post('teacher_count')),
                'grades' => max(0, (int) $this->input->post('grades'))
            );
            $this->Home_model->update_counts((int) $data['counts']->id, $counts);

            $data['counts'] = $this->Home_model->get_counts();
            $data['saved'] = TRUE;
        }

        $this->load->view('dashboard/home', $data);
    }

    public function about_us()
    {
        $about = $this->About_model->get_page_data()['about'];
        $active_tab = ($this->input->get('tab') === 'principal' || $this->input->post('tab') === 'principal') ? 'principal' : 'details';
        $principal_edit_id = (int) ($this->input->get('edit_principal_id') ?: $this->input->post('edit_principal_id'));
        $principal = $principal_edit_id > 0 ? $this->About_model->get_principal($principal_edit_id) : null;

        $data = array(
            'title' => 'About Us Content',
            'page_css' => array('assets/css/dashboard.css', 'assets/css/dashboard_home.css'),
            'user_name' => $this->session->userdata('user_name'),
            'user_email' => $this->session->userdata('user_email'),
            'about' => $about,
            'principals' => $this->About_model->get_all_principals(),
            'principal' => $principal,
            'active_tab' => $active_tab,
            'saved' => FALSE,
            'principal_saved' => FALSE
        );

        if ($this->input->method() === 'post') {
            if ($this->input->post('delete_principal_id') !== null) {
                $this->About_model->delete_principal((int) $this->input->post('delete_principal_id'));
                $data['principals'] = $this->About_model->get_all_principals();
                $data['active_tab'] = 'principal';
                $data['principal_saved'] = TRUE;
                $this->load->view('dashboard/about_us', $data);
                return;
            }

            if ($this->input->post('principal_full_name') !== null || $this->input->post('principal_id') !== null) {
                $principal_id = (int) $this->input->post('principal_id');
                $existing_principal = $principal_id > 0 ? $this->About_model->get_principal($principal_id) : null;
                $principal_image_path = $existing_principal['image_path'] ?? '';

                if (!empty($_FILES['principal_image']['name'])) {
                    $upload_path = FCPATH . 'assets/img/principals';
                    if (!is_dir($upload_path)) {
                        mkdir($upload_path, 0777, true);
                    }

                    $config = array(
                        'upload_path' => $upload_path,
                        'allowed_types' => 'gif|jpg|jpeg|png|webp',
                        'encrypt_name' => TRUE,
                        'max_size' => 2048,
                        'remove_spaces' => TRUE
                    );

                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('principal_image')) {
                        $upload_data = $this->upload->data();
                        $principal_image_path = 'assets/img/principals/' . $upload_data['file_name'];
                    }
                }

                $principal_data = array(
                    'full_name' => trim($this->input->post('principal_full_name')),
                    'service_period' => trim($this->input->post('principal_service_period')),
                    'image_path' => $principal_image_path,
                    'display_order' => max(0, (int) $this->input->post('principal_display_order')),
                    'is_active' => 1
                );

                if ($principal_id > 0) {
                    $this->About_model->update_principal($principal_id, $principal_data);
                } else {
                    $this->About_model->add_principal($principal_data);
                }

                $data['principals'] = $this->About_model->get_all_principals();
                $data['principal'] = null;
                $data['active_tab'] = 'principal';
                $data['principal_saved'] = TRUE;
                $this->load->view('dashboard/about_us', $data);
                return;
            }

            $about_data = array(
                'school_name' => trim($this->input->post('school_name')),
                'tagline_first' => trim($this->input->post('tagline_first')),
                'tagline_second' => trim($this->input->post('tagline_second')),
                'logo_image' => trim($this->input->post('logo_image')),
                'intro_paragraph_1' => trim($this->input->post('intro_paragraph_1')),
                'intro_paragraph_2' => trim($this->input->post('intro_paragraph_2')),
                'intro_paragraph_3' => trim($this->input->post('intro_paragraph_3')),
                'intro_paragraph_4' => trim($this->input->post('intro_paragraph_4')),
                'vision' => trim($this->input->post('vision')),
                'mission' => trim($this->input->post('mission')),
                'history_paragraph_1' => trim($this->input->post('history_paragraph_1')),
                'history_paragraph_2' => trim($this->input->post('history_paragraph_2'))
            );

            $this->About_model->update_about_us((int) $about['id'], $about_data);
            $data['about'] = $this->About_model->get_page_data()['about'];
            $data['saved'] = TRUE;
        }

        $this->load->view('dashboard/about_us', $data);
    }
}
