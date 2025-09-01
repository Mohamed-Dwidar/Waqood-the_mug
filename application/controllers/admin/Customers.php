<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Customers extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('cup_userid') == "" && $this->router->fetch_method() != 'notifiExpired') {
            redirect('logout');
        }
    }

    public function dashboard()
    {
        if ($this->session->userdata('cup_customerid') == '') {
            redirect('index');
        }

        $data['general']['error'] = "";
        if ($this->session->flashdata('err') != null) {
            $data['general']['error'] = $this->session->flashdata('err');
        }
        $data['general']['arr_info'] = $this->one_table_model->get_arr('customers', null, array('id' => $this->session->userdata('cup_customerid')));

        $data['general']['arr_transactions'] = $this->one_table_model->get_arr('transactions', null, array('customer_hid' => $data['general']['arr_info'][0]['hid']));
        $data['general']['page'] = "admin/customers/show_info";
        $data['general']['title'] = "Customer Information";
        $this->load->view('admin/main_template', $data);
    }

    public function index()
    {
        $data['general']['page'] = "admin/customers/list_all";
        $data['general']['title'] = "All Customers";
        $this->load->view('admin/main_template', $data);
    }

    public function membersOnly()
    {
        $data['general']['page'] = "admin/customers/members_only";
        $data['general']['title'] = "Members Only";
        $this->load->view('admin/main_template', $data);
    }

    public function haveBalance()
    {
        $data['general']['page'] = "admin/customers/have_balance";
        $data['general']['title'] = "Customers have Balance";
        $this->load->view('admin/main_template', $data);
    }

    public function zeroBalance()
    {
        $data['general']['page'] = "admin/customers/zero_balance";
        $data['general']['title'] = "Customers with 0 Balance";
        $this->load->view('admin/main_template', $data);
    }

    public function expiredCustomers()
    {
        $data['general']['page'] = "admin/customers/expired_customers";
        $data['general']['title'] = "Expired Customers";
        $this->load->view('admin/main_template', $data);
    }

    public function showinfo($id)
    {
        $data['general']['error'] = "";
        if ($this->session->flashdata('err') != null) {
            $data['general']['error'] = $this->session->flashdata('err');
        }
        $data['general']['arr_info'] = $this->one_table_model->get_arr('customers', null, array('id' => $id));
        $data['general']['arr_transactions'] = $this->one_table_model->get_arr('transactions', null, array('customer_hid' => $data['general']['arr_info'][0]['hid']));
        $data['general']['page'] = "admin/customers/show_info";
        $data['general']['title'] = "Customer Information";
        $this->load->view('admin/main_template', $data);
    }

    public function deactivate($id)
    {
        $customer = new stdClass(); // Instantiate stdClass object
        $customer->expiry_date = NULL;
        //        $customer->balance = 0;
        $customer->is_active = 0;
        $this->db->update('customers', $customer, array('id' => $id));

        ///////Send Email/////
        $customer_info = $this->db->where(array('id' => $id))->get('customers')->result();
        if ($customer_info[0]->email != '') {
            $this->load->library('Mailgun/MyMailgun');

            $from = 'The Mug <info@themug.co>';
            $to = $customer_info[0]->name . ' <' . $customer_info[0]->email . '>';
            $subject = 'Member Ship DeActivated';
            $msg_text = 'Your The Mug Membership has been deactivated.';
            $msg_html = 'Dear Member,<br/>
Your The Mug Membership has been deactivated <br/>
<br/><br/>
Wishing you all the best<br/>
The Mug family<br/>
Thank you';
            $this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
        }
        ////////////////////////
        ///
        ///
        redirect(base_url('admin/Customers/showInfo/' . $id));
    }

    public function activate($id, $member_nu, $expiry_date)
    {
        //         $this->load->library('Mailgun/MyMailgun');
        //         // printa "dcdcdcdc" ;
        //         // exit;
        //         $from = 'The Mug <info@themug.co>';
        //         $to  = 'alexpheron@gmail.com';
        //         $subject = 'Member Ship Activated';
        //         $msg_text = 'Your The Mug Membership activated until ' . date("d/m/Y", strtotime($expiry_date));
        //         $msg_html = 'Dear Member,<br/>
        // Your The Mug Membership activated until ' . date("d/m/Y", strtotime($expiry_date)) . '<br/>
        // <br/><br/>
        // Wishing you all the best<br/>
        // The Mug family<br/>
        // Thank you';

        //         print $msg_html;
        //         echo $this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
        //         print 2222;
        //         exit;
        /*
          $hid = $this->db->get_where('customers', array('id' => $id))->row()->hid;
          $old_name = $this->db->get_where('customers', array('id' => $id))->row()->name;
          $new_name = "[Act] " . $old_name;

          ////Update name in Foodex [CURL]////
          $arr_data = array('name' => $new_name);
          $ch = curl_init();
          curl_setopt($ch, CURLOPT_URL, 'https://dash.foodics.com/api/v2/customers/' . $hid);
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
          curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
          curl_setopt($ch, CURLOPT_POST, 1);
          curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($arr_data));
          $headers = Array();
          $headers[] = 'Content-type: application/json';
          $headers[] = 'Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJhcHAiLCJhcHAiOjY3LCJidXMiOm51bGwsImNvbXAiOm51bGwsInNjcnQiOiJIUDNOOFIifQ.RpbRUKdG0s-g9q7aUt8HveDo5kUW6fBrZ6k2cwd9SRw';
          $headers[] = 'X-business: 527922d7';

          curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
          $result = curl_exec($ch);

          if ($result != $hid) {
          $this->session->set_flashdata('err', "Can not active this customer");
          redirect('Customers/showInfo/' . $id);

          }
          ///////////////////////////////////////
         */
        $customer = new stdClass(); // Instantiate stdClass object
        //$customer->name = $new_name;
        $customer->member_nu = $member_nu;
        $customer->is_active = 1;
        $customer->expiry_date = $expiry_date;
        $customer->password = $this->encryption->encrypt($member_nu);

        $this->db->update('customers', $customer, array('id' => $id));

        ///////Send Email/////
        $customer_info = $this->db->where(array('id' => $id))->get('customers')->result();
        if ($customer_info[0]->email != '') {
            $this->load->library('Mailgun/MyMailgun');

            $from = 'The Mug <info@themug.co>';
            $to = $customer_info[0]->name . ' <' . $customer_info[0]->email . '>';
            // $to  = 'alexpheron@gmail.com';
            $subject = 'Member Ship Activated';
            $msg_text = 'Your The Mug Membership activated until ' . date("d/m/Y", strtotime($expiry_date));
            $msg_html = 'Dear Member,<br/>
        Your The Mug Membership activated until ' . date("d/m/Y", strtotime($expiry_date)) . '<br/>
        <br/><br/>
        Wishing you all the best<br/>
        The Mug family<br/>
        Thank you';
            $this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
        }
        ////////////////////////
        redirect(base_url('admin/Customers/showInfo/' . $id));
    }

    public function list_customers()
    {
        $sLimit = 5;
        $sStart = 0;
        $sIndexColumn = "id";

        $sTable = "customers";
        $aColumns = array('id', 'member_nu', 'hid', 'name', 'email', 'phone', 'is_active', 'expiry_date', 'balance');
        $iDisplayStart = $this->input->get_post('iDisplayStart', true);
        $iDisplayLength = $this->input->get_post('iDisplayLength', true);
        $iSortCol_0 = $this->input->get_post('iSortCol_0', true);
        $iSortingCols = $this->input->get_post('iSortingCols', true);
        $sSearch = $this->input->get_post('sSearch', true);
        $sEcho = $this->input->get_post('sEcho', true);

        if ($iDisplayLength == 0) {
            $iDisplayLength = 10;
            $iDisplayStart = 0;
        }
        // Paging
        if (isset($iDisplayStart) && $iDisplayLength != '-1') {
            $this->db->limit($this->db->escape_str($iDisplayLength), $this->db->escape_str($iDisplayStart));
        }

        // Ordering
        if (isset($iSortCol_0)) {
            for ($i = 0; $i < intval($iSortingCols); $i++) {
                $iSortCol = $this->input->get_post('iSortCol_' . $i, true);
                $bSortable = $this->input->get_post('bSortable_' . intval($iSortCol), true);
                $sSortDir = $this->input->get_post('sSortDir_' . $i, true);

                if ($bSortable == 'true') {
                    $this->db->order_by($aColumns[intval($this->db->escape_str($iSortCol))], $this->db->escape_str($sSortDir));
                }
            }
        }

        if (isset($sSearch) && !empty($sSearch)) {
            for ($i = 0; $i < count($aColumns); $i++) {
                $bSearchable = $this->input->get_post('bSearchable_' . $i, true);

                // Individual column filtering
                if (isset($bSearchable) && $bSearchable == 'true') {
                    $this->db->or_like($aColumns[$i], $this->db->escape_like_str($sSearch));
                }
            }
        }

        // Select Data
        //  $this->db->select($select)->join("customers_type", "customers_type.id = customers.customers_type_id");
        $this->db->select('SQL_CALC_FOUND_ROWS ' . str_replace(' , ', ' ', implode(', ', $aColumns)), false);

        $rResult = $this->db->get($sTable);
        //echo($this->db->last_query());
        // Data set length after filtering
        $this->db->select('FOUND_ROWS() AS found_rows');
        $iFilteredTotal = $this->db->get()->row()->found_rows;

        // Total data set length
        $iTotal = $this->db->count_all($sTable);


        // Output
        $output = array(
            'sEcho' => intval($sEcho),
            'iTotalRecords' => $iTotal,
            'iTotalDisplayRecords' => $iFilteredTotal,
            'aaData' => array()
        );


        $customers_json = array();
        $j = 0;
        foreach ($rResult->result() as $item) {
            if ($item->is_active == 1) {
                //$member_nu = $item->member_nu;
                $balance = $item->balance;
                $expiry_date = $item->expiry_date;
            } else {
                //$member_nu = '---';
                $balance = $item->balance;
                $expiry_date = '---';
            }
            $customers_json[$j] = array('<a href="' . base_url() . 'admin/Customers/showInfo/' . $item->id . '">' . $item->id . '</a>', $item->hid, '<a href="' . base_url() . 'admin/Customers/showInfo/' . $item->id . '">' . $item->name . '</a>', $item->email, $item->phone, $balance . ' SAR', $expiry_date);
            $j++;
        }
        $output['aaData'] = $customers_json;

        echo json_encode($output);
    }

    public function list_membersOnly()
    {
        $sLimit = 5;
        $sStart = 0;
        $sIndexColumn = "id";

        $sTable = "customers";
        $aColumns = array('id', 'member_nu', 'hid', 'name', 'email', 'phone', 'is_active', 'expiry_date', 'balance');
        $iDisplayStart = $this->input->get_post('iDisplayStart', true);
        $iDisplayLength = $this->input->get_post('iDisplayLength', true);
        $iSortCol_0 = $this->input->get_post('iSortCol_0', true);
        $iSortingCols = $this->input->get_post('iSortingCols', true);
        $sSearch = $this->input->get_post('sSearch', true);
        $sEcho = $this->input->get_post('sEcho', true);

        if ($iDisplayLength == 0) {
            $iDisplayLength = 10;
            $iDisplayStart = 0;
        }
        // Paging
        if (isset($iDisplayStart) && $iDisplayLength != '-1') {
            $this->db->limit($this->db->escape_str($iDisplayLength), $this->db->escape_str($iDisplayStart));
        }

        // Ordering
        if (isset($iSortCol_0)) {
            for ($i = 0; $i < intval($iSortingCols); $i++) {
                $iSortCol = $this->input->get_post('iSortCol_' . $i, true);
                $bSortable = $this->input->get_post('bSortable_' . intval($iSortCol), true);
                $sSortDir = $this->input->get_post('sSortDir_' . $i, true);

                if ($bSortable == 'true') {
                    $this->db->order_by($aColumns[intval($this->db->escape_str($iSortCol))], $this->db->escape_str($sSortDir));
                }
            }
        }

        if (isset($sSearch) && !empty($sSearch)) {
            for ($i = 0; $i < count($aColumns); $i++) {
                $bSearchable = $this->input->get_post('bSearchable_' . $i, true);

                // Individual column filtering
                if (isset($bSearchable) && $bSearchable == 'true') {
                    $this->db->or_like($aColumns[$i], $this->db->escape_like_str($sSearch));
                }
            }
        }

        // Select Data
        //  $this->db->select($select)->join("customers_type", "customers_type.id = customers.customers_type_id");
        $this->db->select('SQL_CALC_FOUND_ROWS ' . str_replace(' , ', ' ', implode(', ', $aColumns)), false);
        $this->db->where('is_active = 1');

        $rResult = $this->db->get($sTable);
        //echo($this->db->last_query());
        // Data set length after filtering
        $this->db->select('FOUND_ROWS() AS found_rows');
        $iFilteredTotal = $this->db->get()->row()->found_rows;

        // Total data set length
        $iTotal = $this->db->count_all($sTable);


        // Output
        $output = array(
            'sEcho' => intval($sEcho),
            'iTotalRecords' => $iTotal,
            'iTotalDisplayRecords' => $iFilteredTotal,
            'aaData' => array()
        );


        $customers_json = array();
        $j = 0;
        foreach ($rResult->result() as $item) {
            if ($item->is_active == 1) {
                //$member_nu = $item->member_nu;
                $balance = $item->balance;
                $expiry_date = $item->expiry_date;
            } else {
                //$member_nu = '---';
                $balance = $item->balance;
                $expiry_date = '---';
            }
            $customers_json[$j] = array('<a href="' . base_url() . 'admin/Customers/showInfo/' . $item->id . '">' . $item->id . '</a>', $item->hid, '<a href="' . base_url() . 'admin/Customers/showInfo/' . $item->id . '">' . $item->name . '</a>', $item->email, $item->phone, $balance . ' SAR', $expiry_date);
            $j++;
        }
        $output['aaData'] = $customers_json;

        echo json_encode($output);
    }

    public function list_zeroBalance()
    {
        $sLimit = 5;
        $sStart = 0;
        $sIndexColumn = "id";

        $sTable = "customers";
        $aColumns = array('id', 'member_nu', 'hid', 'name', 'email', 'phone', 'is_active', 'expiry_date', 'balance');
        $iDisplayStart = $this->input->get_post('iDisplayStart', true);
        $iDisplayLength = $this->input->get_post('iDisplayLength', true);
        $iSortCol_0 = $this->input->get_post('iSortCol_0', true);
        $iSortingCols = $this->input->get_post('iSortingCols', true);
        $sSearch = $this->input->get_post('sSearch', true);
        $sEcho = $this->input->get_post('sEcho', true);

        if ($iDisplayLength == 0) {
            $iDisplayLength = 10;
            $iDisplayStart = 0;
        }
        // Paging
        if (isset($iDisplayStart) && $iDisplayLength != '-1') {
            $this->db->limit($this->db->escape_str($iDisplayLength), $this->db->escape_str($iDisplayStart));
        }

        // Ordering
        if (isset($iSortCol_0)) {
            for ($i = 0; $i < intval($iSortingCols); $i++) {
                $iSortCol = $this->input->get_post('iSortCol_' . $i, true);
                $bSortable = $this->input->get_post('bSortable_' . intval($iSortCol), true);
                $sSortDir = $this->input->get_post('sSortDir_' . $i, true);

                if ($bSortable == 'true') {
                    $this->db->order_by($aColumns[intval($this->db->escape_str($iSortCol))], $this->db->escape_str($sSortDir));
                }
            }
        }

        if (isset($sSearch) && !empty($sSearch)) {
            for ($i = 0; $i < count($aColumns); $i++) {
                $bSearchable = $this->input->get_post('bSearchable_' . $i, true);

                // Individual column filtering
                if (isset($bSearchable) && $bSearchable == 'true') {
                    $this->db->or_like($aColumns[$i], $this->db->escape_like_str($sSearch));
                }
            }
        }

        // Select Data
        //  $this->db->select($select)->join("customers_type", "customers_type.id = customers.customers_type_id");
        $this->db->select('SQL_CALC_FOUND_ROWS ' . str_replace(' , ', ' ', implode(', ', $aColumns)), false);
        $this->db->where('balance = 0');

        $rResult = $this->db->get($sTable);
        //echo($this->db->last_query());
        // Data set length after filtering
        $this->db->select('FOUND_ROWS() AS found_rows');
        $iFilteredTotal = $this->db->get()->row()->found_rows;

        // Total data set length
        $iTotal = $this->db->count_all($sTable);


        // Output
        $output = array(
            'sEcho' => intval($sEcho),
            'iTotalRecords' => $iTotal,
            'iTotalDisplayRecords' => $iFilteredTotal,
            'aaData' => array()
        );


        $customers_json = array();
        $j = 0;
        foreach ($rResult->result() as $item) {
            if ($item->is_active == 1) {
                //$member_nu = $item->member_nu;
                $balance = $item->balance;
                $expiry_date = $item->expiry_date;
            } else {
                //$member_nu = '---';
                $balance = $item->balance;
                $expiry_date = '---';
            }
            $customers_json[$j] = array('<a href="' . base_url() . 'admin/Customers/showInfo/' . $item->id . '">' . $item->id . '</a>', $item->hid, '<a href="' . base_url() . 'admin/Customers/showInfo/' . $item->id . '">' . $item->name . '</a>', $item->email, $item->phone, $balance . ' SAR', $expiry_date);
            $j++;
        }
        $output['aaData'] = $customers_json;

        echo json_encode($output);
    }

    public function list_haveBalance()
    {
        $sLimit = 5;
        $sStart = 0;
        $sIndexColumn = "id";

        $sTable = "customers";
        $aColumns = array('id', 'member_nu', 'hid', 'name', 'email', 'phone', 'is_active', 'expiry_date', 'balance');
        $iDisplayStart = $this->input->get_post('iDisplayStart', true);
        $iDisplayLength = $this->input->get_post('iDisplayLength', true);
        $iSortCol_0 = $this->input->get_post('iSortCol_0', true);
        $iSortingCols = $this->input->get_post('iSortingCols', true);
        $sSearch = $this->input->get_post('sSearch', true);
        $sEcho = $this->input->get_post('sEcho', true);

        if ($iDisplayLength == 0) {
            $iDisplayLength = 10;
            $iDisplayStart = 0;
        }
        // Paging
        if (isset($iDisplayStart) && $iDisplayLength != '-1') {
            $this->db->limit($this->db->escape_str($iDisplayLength), $this->db->escape_str($iDisplayStart));
        }

        // Ordering
        if (isset($iSortCol_0)) {
            for ($i = 0; $i < intval($iSortingCols); $i++) {
                $iSortCol = $this->input->get_post('iSortCol_' . $i, true);
                $bSortable = $this->input->get_post('bSortable_' . intval($iSortCol), true);
                $sSortDir = $this->input->get_post('sSortDir_' . $i, true);

                if ($bSortable == 'true') {
                    $this->db->order_by($aColumns[intval($this->db->escape_str($iSortCol))], $this->db->escape_str($sSortDir));
                }
            }
        }

        if (isset($sSearch) && !empty($sSearch)) {
            for ($i = 0; $i < count($aColumns); $i++) {
                $bSearchable = $this->input->get_post('bSearchable_' . $i, true);

                // Individual column filtering
                if (isset($bSearchable) && $bSearchable == 'true') {
                    $this->db->or_like($aColumns[$i], $this->db->escape_like_str($sSearch));
                }
            }
        }

        // Select Data
        //  $this->db->select($select)->join("customers_type", "customers_type.id = customers.customers_type_id");
        $this->db->select('SQL_CALC_FOUND_ROWS ' . str_replace(' , ', ' ', implode(', ', $aColumns)), false);
        $this->db->where('balance > 0');

        $rResult = $this->db->get($sTable);
        //echo($this->db->last_query());
        // Data set length after filtering
        $this->db->select('FOUND_ROWS() AS found_rows');
        $iFilteredTotal = $this->db->get()->row()->found_rows;

        // Total data set length
        $iTotal = $this->db->count_all($sTable);


        // Output
        $output = array(
            'sEcho' => intval($sEcho),
            'iTotalRecords' => $iTotal,
            'iTotalDisplayRecords' => $iFilteredTotal,
            'aaData' => array()
        );


        $customers_json = array();
        $j = 0;
        foreach ($rResult->result() as $item) {
            if ($item->is_active == 1) {
                //$member_nu = $item->member_nu;
                $balance = $item->balance;
                $expiry_date = $item->expiry_date;
            } else {
                //$member_nu = '---';
                $balance = $item->balance;
                $expiry_date = '---';
            }
            $customers_json[$j] = array('<a href="' . base_url() . 'admin/Customers/showInfo/' . $item->id . '">' . $item->id . '</a>', $item->hid, '<a href="' . base_url() . 'admin/Customers/showInfo/' . $item->id . '">' . $item->name . '</a>', $item->email, $item->phone, $balance . ' SAR', $expiry_date);
            $j++;
        }
        $output['aaData'] = $customers_json;

        echo json_encode($output);
    }

    public function list_expiredCustomers()
    {
        $sLimit = 5;
        $sStart = 0;
        $sIndexColumn = "id";

        $sTable = "customers";
        $aColumns = array('id', 'member_nu', 'hid', 'name', 'email', 'phone', 'is_active', 'expiry_date', 'balance');
        $iDisplayStart = $this->input->get_post('iDisplayStart', true);
        $iDisplayLength = $this->input->get_post('iDisplayLength', true);
        $iSortCol_0 = $this->input->get_post('iSortCol_0', true);
        $iSortingCols = $this->input->get_post('iSortingCols', true);
        $sSearch = $this->input->get_post('sSearch', true);
        $sEcho = $this->input->get_post('sEcho', true);

        if ($iDisplayLength == 0) {
            $iDisplayLength = 10;
            $iDisplayStart = 0;
        }
        // Paging
        if (isset($iDisplayStart) && $iDisplayLength != '-1') {
            $this->db->limit($this->db->escape_str($iDisplayLength), $this->db->escape_str($iDisplayStart));
        }

        // Ordering
        if (isset($iSortCol_0)) {
            for ($i = 0; $i < intval($iSortingCols); $i++) {
                $iSortCol = $this->input->get_post('iSortCol_' . $i, true);
                $bSortable = $this->input->get_post('bSortable_' . intval($iSortCol), true);
                $sSortDir = $this->input->get_post('sSortDir_' . $i, true);

                if ($bSortable == 'true') {
                    $this->db->order_by($aColumns[intval($this->db->escape_str($iSortCol))], $this->db->escape_str($sSortDir));
                }
            }
        }

        if (isset($sSearch) && !empty($sSearch)) {
            for ($i = 0; $i < count($aColumns); $i++) {
                $bSearchable = $this->input->get_post('bSearchable_' . $i, true);

                // Individual column filtering
                if (isset($bSearchable) && $bSearchable == 'true') {
                    $this->db->or_like($aColumns[$i], $this->db->escape_like_str($sSearch));
                }
            }
        }

        // Select Data
        //  $this->db->select($select)->join("customers_type", "customers_type.id = customers.customers_type_id");
        $this->db->select('SQL_CALC_FOUND_ROWS ' . str_replace(' , ', ' ', implode(', ', $aColumns)), false);
        $this->db->where('expiry_date < CURDATE()');

        $rResult = $this->db->get($sTable);
        //echo($this->db->last_query());
        // Data set length after filtering
        $this->db->select('FOUND_ROWS() AS found_rows');
        $iFilteredTotal = $this->db->get()->row()->found_rows;

        // Total data set length
        $iTotal = $this->db->count_all($sTable);


        // Output
        $output = array(
            'sEcho' => intval($sEcho),
            'iTotalRecords' => $iTotal,
            'iTotalDisplayRecords' => $iFilteredTotal,
            'aaData' => array()
        );


        $customers_json = array();
        $j = 0;
        foreach ($rResult->result() as $item) {
            if ($item->is_active == 1) {
                //$member_nu = $item->member_nu;
                $balance = $item->balance;
                $expiry_date = $item->expiry_date;
            } else {
                //$member_nu = '---';
                $balance = $item->balance;
                $expiry_date = '---';
            }
            $customers_json[$j] = array('<a href="' . base_url() . 'admin/Customers/showInfo/' . $item->id . '">' . $item->id . '</a>', $item->hid, '<a href="' . base_url() . 'admin/Customers/showInfo/' . $item->id . '">' . $item->name . '</a>', $item->email, $item->phone, $balance . ' SAR', $expiry_date);
            $j++;
        }
        $output['aaData'] = $customers_json;

        echo json_encode($output);
    }

    //Send notification Email for expired customers
    public function notifiExpired()
    {
        $exp_customers = $this->db
            ->where("expiry_date =  (CURDATE() - INTERVAL 1 DAY)")
            ->get('customers')->result_array();

        if (count($exp_customers) > 0) {
            $this->load->library('Mailgun/MyMailgun');
            ///////Send Email for expired customers/////
            foreach ($exp_customers as $customer_info) {
                if ($customer_info[0]->email != '') {
                    $from = 'The Mug <info@themug.co>';
                    $to = $customer_info[0]->name . ' <' . $customer_info[0]->email . '>';
                    $subject = 'Expired Balance';
                    $msg_text = 'Your Balance for “Sab3 Jar” program with The Mug now expired';
                    $msg_html = 'Dear Member,<br/>
                                        Your Balance for “Sab3 Jar” program with The Mug now expired <br/>
                                        <br/><br/>
                                        Wishing you all the best<br/>
                                        The Mug family<br/>
                                        Thank you';
                    $this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
                }
            }
            ////////////////////////
        }
    }

    /*public function testSendMail() {
        $this->load->library('Mailgun/MyMailgun');

        $from = 'The Mug <info@themug.co>';
        $to = 'Mohamed Dwidar <mdwidar84@gmail.com>';
        $subject = 'Hi Again Man Test';
        $msg_text = 'New Congratulations Mohamed Dwidar, you just sent an email with Mailgun!  You are truly awesome! ';
        $msg_html = '<html><b><div style="color:#FF00FF">New HTML version of the body</div></div></b></html>';

        //$this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
    }*/
}
