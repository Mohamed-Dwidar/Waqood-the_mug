<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Transactions extends CI_Controller {

    private $branch_hid = 16714367;

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('cup_userid') == "") {
            redirect('logout');
        }
    }

    public function addFund($customer_id, $fundVal) {
        $customer_info = $this->db->where(array('id' => $customer_id))->get('customers')->result();
        if (count($customer_info) == 0) {
            $this->session->set_flashdata('err', "Can not add fund, because this customer not found");
            redirect('admin/Customers/showInfo/' . $customer_info[0]->id);
        }
        if ($customer_info[0]->is_active == 0) {      //if not active
            $this->session->set_flashdata('err', "Can not add fund, because this customer not active");
            redirect('admin/Customers/showInfo/' . $customer_info[0]->id);
        }

        $customer_current_balance = $customer_info[0]->balance;
        $customer_new_balance = $customer_current_balance + $fundVal;

        // add transaction //
        $this->insertAddSubtractFund(6, $customer_info[0]->hid, $fundVal, $fundVal, $customer_new_balance);
        /////////
        /// Update customer balance////
        $customer = new stdClass(); // Instantiate stdClass object
        $customer->balance = $customer_new_balance;
        $this->db->update('customers', $customer, array('id' => $customer_id));
        ///
        ///////Send Email/////
        if ($customer_info[0]->email != '') {
            $this->load->library('Mailgun/MyMailgun');

            $from = 'The Mug <info@themug.co>';
            $to = $customer_info[0]->name . ' <' . $customer_info[0]->email . '>';
            $subject = 'A new amount added to your Sab3 Jar';
            $msg_text = 'A new amount added to your Sab3 Jar.';
            $msg_html = 'A new amount added to your Sab3 Jar.<br/>
This is your new balance for The Mug program. <br/>
<b>' . $customer_new_balance . ' SAR</b>
<br/><br/>
Wishing you all the best<br/>
The Mug family<br/>
Thank you';
            $this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
        }
        ////////////////////////

        redirect(base_url('admin/Customers/showInfo/' . $customer_id));
    }

    public function subtractFund($customer_id, $fundVal, $reason) {
        $customer_info = $this->db->where(array('id' => $customer_id))->get('customers')->result();
        if (count($customer_info) == 0) {
            $this->session->set_flashdata('err', "Can not add fund, because this customer not found");
            redirect('admin/Customers/showInfo/' . $customer_info[0]->id);
        }
        if ($customer_info[0]->is_active == 0) {      //if not active
            $this->session->set_flashdata('err', "Can not add fund, because this customer not active");
            redirect('admin/Customers/showInfo/' . $customer_info[0]->id);
        }

        $customer_current_balance = $customer_info[0]->balance;
        $customer_new_balance = $customer_current_balance - $fundVal;

        // add transaction //
        $this->insertAddSubtractFund(7, $customer_info[0]->hid, $fundVal, $fundVal, $customer_new_balance, $reason);
        /////////
        /// Update customer balance////
        $customer = new stdClass(); // Instantiate stdClass object
        $customer->balance = $customer_new_balance;
        $this->db->update('customers', $customer, array('id' => $customer_id));
        ///
        ///////Send Email/////
        if ($customer_info[0]->email != '') {
            $this->load->library('Mailgun/MyMailgun');

            $from = 'The Mug <info@cupandcouch.com>';
            $to = $customer_info[0]->name . ' <' . $customer_info[0]->email . '>';
            $subject = $fundVal . ' SAR have been subtract from your Sab3 Jar account';
            $msg_text = $fundVal . ' SAR have been subtract from your Sab3 Jar account';
            $msg_html = 'Dear Member,<br/>
<b>' . $fundVal . ' SR</b> have been subtract from your Sab3 Jar account <br/>
This is your new balance for “Sab3 Jar” program with The Mug.<br/>
<b>' . $customer_new_balance . ' SAR</b>
<br/><br/>
Wishing you all the best<br/>
The Mug family<br/>
Thank you';
            //$this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
        }
        ////////////////////////

        redirect(base_url('admin/Customers/showInfo/' . $customer_id));
    }

    private function insertAddSubtractFund($action_type, $customer_hid, $priceVal, $finalPriceVal, $total_balance, $reason = '') {
        $order = new stdClass(); // Instantiate stdClass object

        $order->order_hid = 0;
        $order->reference = 0;
        $order->branch_hid = $this->branch_hid;
        $order->customer_hid = $customer_hid;
        $order->sequence = 0;
        $order->status = 4;
        $order->type = $action_type;        // 6:dd Fund | 7:Subtract Fund
        $order->source = 10;
        $order->persons = $this->session->userdata('cup_userid');
        $order->notes = '';
        $order->price = $priceVal;
        $order->delivery_price = 0;
        $order->discount_amount = 0;
        $order->final_price = $finalPriceVal;
        $order->total_balance = $total_balance;
        $order->subtract_reason = $reason;
        $order->opened_at = date('Y-m-d H:i:s');
        $order->closed_at = date('Y-m-d H:i:s');
        $order->address = '';
        $order->number = 0;
        $order->tips = 0;
        $order->service_fees = 0;
        $order->total_tax = 0;
        $order->business_date = date('Y-m-d');
        $order->created_by = $this->session->userdata('cup_userid');

        $this->db->insert('transactions', $order);
    }

}
