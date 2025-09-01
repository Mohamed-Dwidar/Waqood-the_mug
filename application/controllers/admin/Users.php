<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('cup_userid') == "" && $this->router->fetch_method() != 'forgotPassword') {
            redirect('logout');
        }
    }

    public function dashboard() {
        $data['customers'] = $this->db
                        ->select('count(*) as customers_count', false)
                        ->select('ROUND(sum(balance), 2) as sum_balance')
                        ->select('(select count(*) from customers where balance = 0) as tot_balance_zero')
                        ->select('(select count(*) from customers where expiry_date < CURDATE()) as tot_expired')
                        ->from('customers')
                        ->get()->result_array();

//        $users = $this->one_table_model->get('users');
//        $data['general']['tot_nu_customers'] = $users;
        $data['general']['page'] = "admin/users/dashboard";
        $data['general']['title'] = "Dashboard";
        $this->load->view('admin/main_template', $data);
    }

    public function changePassword() {
        if ($this->input->method() == 'post') {
            if (isset($_POST['old_password']) && isset($_POST['new_password'])) {
                $admin_obj = $this->one_table_model->get('admins', null, array('id' => $this->session->userdata('cup_userid')));
                if ($this->encryption->decrypt($admin_obj[0]->password) == $_POST['old_password']) {
                    $newpass = $this->encryption->encrypt($_POST['new_password']);
                    $this->db->where('id', $this->session->userdata('cup_userid'));
                    $this->db->update('admins', array('password' => $newpass));

                    $data['general']['pass_changed'] = 1;
                } else {
                    $data['general']['error'] = 'Old password not true';
                }
            } else {
                $data['general']['error'] = 'You must type the old password and the new password';
            }
        }
        $data['general']['page'] = "admin/users/change_password";
        $data['general']['title'] = "Change Password";
        $this->load->view('admin/main_template', $data);
    }
    
    public function forgotPassword() {
        if (isset($_POST['email'])) {
            if ($_POST['email'] != '') {
                $email = $this->input->post('email');
                //                $selc_exist = array();
                $selc_exist = $this->one_table_model->get_arr('admins', array('id', 'email', 'username'), array('email' => $email));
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

        $data['general']['page'] = "admin/users/forgot_password";
        $data['general']['title'] = "Forgot Password";
        $this->load->view('home/login_template', $data);
    }

    function sendUpdatePassword($arr_data) {
        $passwordplain = rand(999999999, 9999999999);
//        $passwordplain = 'waqood123';
        $newpass = $this->encryption->encrypt($passwordplain);

        $this->db->where('email', $arr_data['email']);
        $this->db->update('admins', array('password' => $newpass));

        ///////Send Email/////
        $admin_info = $this->db->where(array('email' => $arr_data['email']))->get('admins')->result();
        if ($admin_info[0]->email != '') {
            $this->load->library('Mailgun/MyMailgun');

            $from = 'The Mug <info@themug.co>';
            $to = $admin_info[0]->username . ' <' . $admin_info[0]->email . '>';
            $subject = 'The Mug Reset Password';
            $msg_text = 'Thanks for contacting regarding to forgot password, Your Password is :' . $passwordplain;
            $msg_html = 'Dear ' . $arr_data['username'] . ',' . "\r\n";
            $msg_html .= 'Thanks for contacting regarding to forgot password,<br> Your <b>Password</b> is <b>' . $passwordplain . '</b>' . "\r\n";
            $msg_html .= '<br>Please Update your password.';
            $msg_html .= '<br>Thanks & Regards';

            $this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
        }
        ////////////////////////
    }

}

?>