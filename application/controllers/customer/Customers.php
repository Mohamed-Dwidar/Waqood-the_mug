<?php

defined('BASEPATH') OR exit('No direct script access allowed');

//require dirname(__FILE__) . '/../third_party/mailgun/vendor/autoload.php';
//
//use Mailgun\Mailgun;

class Customers extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('cup_customerid') == "" && $this->router->fetch_method() != 'forgotPassword') {
            redirect('logout');
        }
    }
    
    public function showinfo() {
        $data['general']['error'] = "";
        if ($this->session->flashdata('err') != null) {
            $data['general']['error'] = $this->session->flashdata('err');
        }
        $data['general']['arr_info'] = $this->one_table_model->get_arr('customers', null, array('id' => $this->session->userdata('cup_customerid')));
        $data['general']['arr_transactions'] = $this->one_table_model->get_arr('transactions', null, array('customer_hid' => $data['general']['arr_info'][0]['hid']));
        $data['general']['page'] = "customer/customers/show_info";
        $data['general']['title'] = "My Transactions";
        $this->load->view('customer/main_template', $data);
    }
    
    public function changePassword() {
        if ($this->input->method() == 'post') {
            if (isset($_POST['old_password']) && isset($_POST['new_password'])) {
                $customer_obj = $this->one_table_model->get('customers', null, array('id' => $this->session->userdata('cup_customerid')));
                if ($this->encryption->decrypt($customer_obj[0]->password) == $_POST['old_password']) {
                    $newpass = $this->encryption->encrypt($_POST['new_password']);
                    $this->db->where('id', $this->session->userdata('cup_customerid'));
                    $this->db->update('customers', array('password' => $newpass));

                    $data['general']['pass_changed'] = 1;
                } else {
                    $data['general']['error'] = 'Old password not true';
                }
            } else {
                $data['general']['error'] = 'You must type the old password and the new password';
            }
        }
        $data['general']['page'] = "customer/customers/change_password";
        $data['general']['title'] = "Change Password";
        $this->load->view('customer/main_template', $data);
    }

    public function forgotPassword() {
        if (isset($_POST['email'])) {
            if ($_POST['email'] != '') {
                $email = $this->input->post('email');
                //                $selc_exist = array();
                $selc_exist = $this->one_table_model->get_arr('customers', array('id', 'email', 'name'), array('email' => $email));
                if (count($selc_exist) > 0) {
                    if (!$this->sendUpdatePassword($selc_exist[0])) {
                        $data['general']['error'] = 1;
                    } else {
                        $data['general']['pass_sent'] = 1;
                    }
                } else {      //if email not found
                    $data['general']['error'] = 1;
                }
            } else {
                $data['general']['error'] = 1;
            }
        }

        $data['general']['page'] = "customer/customers/forgot_password";
        $data['general']['title'] = "Forgot Password";
        $this->load->view('home/login_template', $data);
    }

    function sendUpdatePassword($arr_data) {
        $passwordplain = rand(999999999, 9999999999);
//        $passwordplain = 'waqood123';
        $newpass = $this->encryption->encrypt($passwordplain);

        $this->db->where('email', $arr_data['email']);
        $this->db->update('customers', array('password' => $newpass));

        ///////Send Email/////
        $customer_info = $this->db->where(array('email' => $arr_data['email']))->get('customers')->result();
        if ($customer_info[0]->email != '') {
            $this->load->library('Mailgun/MyMailgun');

            $from = 'The Mug <info@themug.co>';
            $to = $customer_info[0]->name . ' <' . $customer_info[0]->email . '>';
            $subject = 'The Mug Reset Password';
            $msg_text = 'Thanks for contacting regarding to forgot password, Your Password is :' . $passwordplain;
            $msg_html = 'Dear ' . $arr_data['name'] . ',' . "\r\n";
            $msg_html .= 'Thanks for contacting regarding to forgot password,<br> Your <b>Password</b> is <b>' . $passwordplain . '</b>' . "\r\n";
            $msg_html .= '<br>Please Update your password.';
            $msg_html .= '<br>Thanks & Regards';

            $this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
        }
        ////////////////////////
    }

}
