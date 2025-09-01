<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('cup_userid') != "" && $this->router->fetch_method() != 'logout') {
            redirect('admin/users/dashboard');
        } elseif ($this->router->fetch_method() == 'changePassword' && $this->session->userdata('cup_userid') == "") {
            redirect('home');
        }
    }
    
    public function index() {
        
    }

    public function loginCustomer() {
        if ($this->session->userdata('cup_customerid') != "") {
            redirect('customer/myTransactions');
        }

        if ($this->input->post()) {
            $_POST = $this->db->escape_str($_POST);
            if (isset($_POST['email'])) {
                $email = $_POST['email'];
            } else {
                $email = '';
            }
            if (isset($_POST['password'])) {
                $password = $_POST['password'];
            } else {
                $password = '';
            }
            if ($email != '' || $password != '') {
                $customer_obj = $this->one_table_model->get('customers', null, array('email' => $email, 'is_active' => 1));
                $data['email'] = $email ;
                if (count($customer_obj)) {
                    if ($this->encryption->decrypt($customer_obj[0]->password) == $password) {
                        $this->session->set_userdata(array('cup_customerid' => $customer_obj[0]->id, 'cup_name' => $customer_obj[0]->name));
                        redirect(base_url('customer/myTransactions'));
                    } else {
                        $data['error'] = 'Password is not correct';
                    }
                } else {
                    $data['error'] = 'Email or Password is not correct';
                }
            } else {
                $data['error'] = 'Email or Password is not found';
            }
        }

        $data['general']['page'] = "home/login_form_customer";
        $data['general']['title'] = "Login";
        $this->load->view('home/login_template', $data);
    }

    public function loginAdmin() {
        if ($this->session->userdata('cup_userid') != "") {
            redirect('admin/users/dashboard');
        }

        if ($this->input->post()) {
            $_POST = $this->db->escape_str($_POST);
            if (isset($_POST['username'])) {
                $username = $_POST['username'];
            } else {
                $username = '';
            }
            if (isset($_POST['password'])) {
                $password = $_POST['password'];
            } else {
                $password = '';
            }
            if ($username != '' || $password != '') {
                $user_obj = $this->one_table_model->get('admins', null, array('username' => $username));
                if (count($user_obj) > 0) {
                    if ($this->encryption->decrypt($user_obj[0]->password) == $password) {
                        $this->session->set_userdata(array('cup_userid' => $user_obj[0]->id, 'cup_name' => $user_obj[0]->name));
                        redirect(base_url('admin/users/dashboard'));
                    } else {
                        $data['error'] = 'Password is not correct';
                    }
                } else {
                    $data['error'] = 'Username or Password is not correct';
                }
            } else {
                $data['error'] = 'Username or Password is not found';
            }
        }

        $data['general']['page'] = "home/login_form_admin";
        $data['general']['title'] = "Login";
        $this->load->view('home/login_template', $data);
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect(base_url());
    }

}
