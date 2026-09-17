<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library('session');
        $this->load->library('form_validation');
    }

    public function login()
    {
        if ($this->session->userdata('user_id')) {
            redirect(site_url('dashboard'));
        }

        $data = array(
            'title' => 'Login',
            'page_css' => array('assets/css/auth.css'),
            'error' => ''
        );

        if ($this->input->method() === 'post') {
            $email = strtolower(trim($this->input->post('email', TRUE)));
            $password = (string) $this->input->post('password');
            $user = $this->Auth_model->find_by_email($email);

            if ($user && password_verify($password, $user->password_hash)) {
                $this->session->set_userdata(array(
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_email' => $user->email
                ));
                redirect(site_url('dashboard'));
            }

            $data['error'] = 'The email or password is incorrect.';
        }

        $this->load->view('auth/login', $data);
    }

    public function register()
    {
        if ($this->session->userdata('user_id')) {
            redirect(site_url('dashboard'));
        }

        $data = array(
            'title' => 'Register',
            'page_css' => array('assets/css/auth.css'),
            'error' => ''
        );

        if ($this->input->method() === 'post') {
            $name = trim($this->input->post('name', TRUE));
            $email = strtolower(trim($this->input->post('email', TRUE)));
            $password = (string) $this->input->post('password');
            $confirm_password = (string) $this->input->post('confirm_password');

            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $data['error'] = 'Please enter a valid name and email address.';
            } elseif (strlen($password) < 8) {
                $data['error'] = 'Your password must be at least 8 characters.';
            } elseif ($password !== $confirm_password) {
                $data['error'] = 'The passwords do not match.';
            } elseif ($this->Auth_model->find_by_email($email)) {
                $data['error'] = 'An account with this email already exists.';
            } else {
                $this->Auth_model->create_user(array(
                    'name' => $name,
                    'email' => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT)
                ));

                redirect(site_url('login?registered=1'));
            }
        }

        $this->load->view('auth/register', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect(site_url('login'));
    }
}
