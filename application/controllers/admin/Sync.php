<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Sync extends CI_Controller {

    private $branch_hid = da7gd1a7;

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('cup_userid') == "" && $this->router->fetch_method() != 'syncAll' && $this->router->fetch_method() != 'sendWeeklyEmails' && $this->router->fetch_method() != 'sendDailyEmails') {
            redirect('logout');
        }
    }

    public function index() {
        redirect('admin/sync/syncAll');
    }

    /* private function genMemberNumber()
      {
      $this->db->select_max('member_nu');
      $max_number = $this->db->get('customers')->row();
      $max = $max_number->member_nu;
      if ($max == 0) {
      return 1300;
      } else {
      return ($max_number->member_nu) + 1;
      }
      } */

    public function syncAll($syncAt = 'now') {
        echo '<br>' . date("d-m-Y h:m a") . ' => ';
        
        //Sync Customers
        $this->syncCustomers();

        //Sync Orders
        $this->syncOrders($syncAt);
    }

    public function syncCustomers() {
        //Get saved customers///
        $saved_customers_hids = $this->db->select('hid')->get('customers')->result();
        $list_customers_hids = array();
        if (count($saved_customers_hids) > 0) {
            foreach ($saved_customers_hids as $one_saved_customer) {
                $list_customers_hids[] = $one_saved_customer->hid;
            }
        }
        ///////////////////////
        //Save Customers///////
        $customers = $this->getDataCurl('customers?page=1');
        if (count($customers->customers) > 0) {
            foreach ($customers->customers as $one_customer) {
                $one_customer->country_hid = $one_customer->country->hid;
                unset($one_customer->country,$one_customer->blacklist,$one_customer->updated_at);
                
                if (in_array($one_customer->hid, $list_customers_hids)) {      //if saved before "update"
                    $this->db->update('customers', $one_customer, array('hid' => $one_customer->hid));
                } else {      //if new "add"
                    $one_customer = $this->getCustomerFullInfoFromExcel($one_customer);
                    
                    $this->db->insert('customers', $one_customer);
                }
            }
        }
        //////////////////////

        echo ' Sync Customers : Done | ';
    }

    //private $count_mem = 0;
    public function getCustomerFullInfoFromExcel($obj_customer = null) {
        //        ///excel members/////
        $str_excel_customers = '17002,Mussab Hariri,42747,544288110,Mussabhariri@gmail.com,61,Paid|17003,Faisal Sabanu,42747,0507535553,faisalsabanu@gmail.com,-992,In|17004,Abdulrahman Shalabi,42747,566682867,,-88,Paid|17005,Fahad Alakeel,42747,555592155,,354,From Nov|17006,Lujain Azzouni,42747,0565888826,lujain.azzouni@gmail.com,278,From Nov|17007,Abdulrahman Ghulman,42747,0509933963,amghulman@gmail.com,-97,From Nov|17008,Yousef Ibrahim (yousefito),42747,566558188,Yousefito@gmail.com,215,Paid|17009,Rahaf Aljahdali,42747,556668362,,-10,Paid|17010,Ahmed & Hadeel,42747,0505353511,icenine29@yahoo.com,-524,Paid|17011,Abdullah Fakih,42747,0501401101,,-247,Paid|17012,Mohammed Alsharif,42747,554356356,mohammed.t.alsharif@gmail.com,67,From Nov|17013,Hani Nour,42747,569207277,hani.nour@hotmail.com,369,From Nov|17014,Faisal Nagadi,42747,506366999,f.nagadi@hotmail.com,-187,DONE|17015,Ammar bin Siddiq,42747,0555528128,ammar@ammar.bio,-33,Paid|17016,Mohammed Nagadi ,42747,555541488, ,21,Paid|17017,Bara\'a Al Harbi,42747,0500799988,Alharbi.baraa@gmail.com,239,Paid|17018,Naif Althufairi,42747,545055738,aldaferi.naif@gmail.com,-6,Paid|17019,Omar Mutabagani,42747,0567610700,,0,Out|17020,Hani Alsufyani,42747,548411118,,-96,From Nov|17021,Mohannad Abdulhaq (Nid),42747,0500002465,,0,|17022,Maryam Tashkandi,42747,0565846900,,75,Paid|17023,Hani Nuwailati,42747,0555322313,,-395,|17024,Shaymaa Alsharif,42747,540054328,,57,From Nov|17025,Solafa Hariri,42747,553043443,,240,OUT|17026,Ahmed Zaki,42747,0553364567,,0,|17027,Bilal Sabri,42747,508053333,bilal.s.sabri@gmail.com,187,Paid |17028,Lama Hebieshi,42747,0504555702,,-98,Paid|17029,Sultan Baghdady,42747,544547773,mph.sultan@gmail.com,-69,Paid|17030,Mohammed A. Feda,42747,0504327404,,410,Paid|17031,Basem Almassry,42747,0569717016,basemmassry@hotmail.com,119,Paid|17032,Elaf Aljahdali,42747,558822471,,0,Out|17033,Nouf Dahlawi,42747,0503667031,noufatee@gmail.com,-317,Paid|17034,Joud Bakheet,42747,568638562,,0,Out|17035,Mohammad Bokhari,42747,555506331,mybokhari@gmail.com,501,Paid|17036,Reema Alsaadi,42747,0504333002,,0,|17037,Hasan Almazroui,42747,0509776679,,-259,Paid|17038,Mahmoud Ujaim,42747,0555402292,,0,|17039,Madiha Khayat,42747,562221118,madiha.khayat@gmail.com,-312,Paid|17040,Basma Muawad,42747,0567281281,,0,Out|17041,Mohammed Munshi,42747,503353339,arch_munshi@hotmail.com,431,Paid|17042,Raed Rakkah,42747,503537870,,165,Paid|17043,Raghad Hamawi,42747,540811411,goodi91@live.com,160,Paid|17044,Sami Iskandarani,42747,555691100,,227,Paid|17045,Shaker Alqurashi,42747,550019191,,-68,|17046,Sundus Nagadi,42747,553355001,,343,From Nov|17047,Walaa Jamil Sindi,42747,555585208,,-246,Paid|17048,Shroug Bana,42747,563387646,srbna@hotmail.com,-175,Paid|17049,Mohammed Darwish,42747,560560002,,242,From Nov|17050,Ahmed Alnagash,42747,05605644338,,-209,From Nov|17051,Nasser Alhablany,42747,0541406462,,0,|17052,Rashid Abaalkheil,42747,0581333735,,0,Out|17053,Ahmed Atawe,42747,0549784056,,-368,From Nov|17054,Sufana Naji,42747,0567375659,,0,Out|17055,Ibrahim Alsharif,42747,0548888787,ibrahimalsharif@cpandcouch.com,-460,|17056,Albaraa Shaikh,42747,0565666068,bara.sheikh@gmail.com,-23,Paid|17100,Naif Shawli,42747,0569348651,nshawli1982@gmail.com,-39,|17111,Hussain Gadi,42747,0597933567,,0,|17171,Mohammed Aidarous,42747,565605056,aido@aidoadvisor.com,155,Paid|17222,Mohammed Bashraheel,42747,0555621155,,167,Paid|17666,Ammar Alsurayhi,42747,540829709,ammar.alsurayhi@gmail.com,-39,Paid|17777,Hani Banjari,42747,0565010111,dj.elfuego7@gmail.com,-400,|17923,Ammar Jastaniya,42747,0500612932,aajastaniah@gmail.com,-2655,Paid|17088,Samer Enani,42747,0568880062,,0,OUT|17771,Yahya Alfelali,42747,0540895555,yahyaalfelali@gmail.com,395,Paid|17058,Noor Sairafi,42747,0500607618,,51,From Nov|17059,Shahida Sayes,42747,0549443377,shahida.alsayes@gmail.com,233,Paid|17060,Ahad Alsuwat,42747,0550802211,,-206,Paid|17061,Wajdi Kadaf,42747,566533381694,,38,From Nov|17062,Hazim Alhazmi,42747,0500222245,,-298,Paid|17063,Abdulrahman Alramis,42747,0540909002,,-137,Paid|17064,Bader Alaswad,42747,0565553521,,-184,Paid|17065,Nawal Khalofa,42747,0562712332,,575,Paid|17066,Saleh Sanosi ,42747,0558090042,,-264,Paid|17067,Abdullah Ghulman,42747,,,0,Out|17068,Ahmed Zahran,42747,0566667037,,29,Paid|17069,Huda Alfelali,42747,0555699598,,506,Paid|17070,Mohammed Mubarak,42747,0540401663,,304,Paid|17077,Yazeed Alfaleh,42747,0500101500,,287,Paid|17078,Amr Khalifah,42747,0555607397,,-294,Paid|17079,Mohamed Milyani,42747,0569022333,,184,From Nov|17700,Abdulhakeem Bagabas,42747,0564699999,,175,From Nov|17080,Salem Alamri,42747,0506051885,salemalamris17@gmail.com,221,Paid|17081,Ahmed Aljefri ,42747,0569691110,,-166,Paid|17082,Abdulrahman Alremi,42747,0544241100,ab.alremi@gmail.com,-74,Paid|17083,Sara Dawagee,42747,0541728204,sarakhd1410@gmail.com,-291,Paid|17084,Lamees Alqurashi ,42747,541744856,lamees_al.q@hotmail.com,107,Paid|17085,Mohammed Almalki ,42747,0504608118,mdfd2014@gmail.com,-247,Paid|17086,Raniah Alahmadi ,42747,0561005622,,-93,Paid|17087,Nayla Saleh,42747,0542055809,nayla-saleh@hotmail.com,316,Paid|17090,Nizar Abuzinada,42747,0500066776,abuzinada@gmail.com,-236,Paid|17091,Ehdaa Adnan,42747,0556176179,ehdaag@gmail.com,29,Paid|17092,Ahmed Bagader ,42747,505678803,ahmed@qimmam.com,-4,Paid|17093,Rayan Al-Ghalayini,42747,505654440,rayan_alg23@hotmail.com,-113,Paid|17094,Ammar Gari,42747,505693940,qari.jr@hotmail.com,-115,DONE|17095,Hattan Bukhari ,42747,563333565,hattanbukhari@gmail.com,-656,Paid|17096,Douha Attiah,42747,562225536,douha_y_attiah@yahoo.com,0,|17097,Mohammad Fatani,42747,555799506,mftani221@gmail.com,83,Paid|17098,Ghadah Mohameed ,42747,566610808,ghadamo7mad@gmail.com,1446,Paid|17099,Maha Albeladi ,42747,541773077,mahabeladix7@hotmail.com,184,Paid|17222,Hala AbuGhazalah ,42747,569898680,,220,Paid|17101,Alaa Hakeem ,42747,545679778,alaa.z.hakeem@gmail.com,263,Paid|17102,Ahmad Jaddaa,42747,566098773,ahmad.jaddaa@gmail.com,451,Paid';
        $arr_excel_customers = array();
        foreach (explode('|', $str_excel_customers) as $c => $cust) {

            $arr_cus_info = explode(',', $cust);
            $arr_excel_customers[$arr_cus_info[0]]['member_nu'] = $arr_cus_info[0];
            $arr_excel_customers[$arr_cus_info[0]]['name'] = $arr_cus_info[1];
            $arr_excel_customers[$arr_cus_info[0]]['phone'] = $arr_cus_info[3];
            $arr_excel_customers[$arr_cus_info[0]]['email'] = $arr_cus_info[4];
            $arr_excel_customers[$arr_cus_info[0]]['balance'] = $arr_cus_info[5];
//            $arr_excel_customers[$arr_cus_info[0]]['expiry_date'] = '0000-00-00';
        }
        //        //////////////////////


        $customer_name = $obj_customer->name;
        $contents = explode(' ', $customer_name);

        if (is_numeric(trim(end($contents)))) {       //if number
            if (strlen(end($contents)) == 5) {        //if length=5
                //$this->count_mem++;
                $member_num = end($contents);
                if ($arr_excel_customers[$member_num]['name'] != '') {
                    //echo $this->count_mem . '---> ' . $member_num . ' ---->' . $arr_excel_customers[$member_num]['name'] . '<br>';
                    $member_num = $member_num;
                    //                    $customer_name = $arr_excel_customers[$member_num]['name'] ;
                    $balance = $arr_excel_customers[$member_num]['balance'];
                    $email = $arr_excel_customers[$member_num]['email'];
                    $phone = $arr_excel_customers[$member_num]['phone'];
                    $expiry_date = $arr_excel_customers[$member_num]['expiry_date'];
                } else {
                    //                    $customer_name = $obj_customer->name;
                    $member_num = 0;
                    $balance = 0;
                    $email = $obj_customer->email;
                    $phone = $obj_customer->phone;
//                    $expiry_date = "0000-00-00";
                }
                //                $obj_customer->name = $customer_name;
                $obj_customer->member_nu = $member_num;
                $obj_customer->balance = $balance;
                $obj_customer->email = $email;
                $obj_customer->phone = $phone;
//                $obj_customer->expiry_date = $expiry_date;
            }
        }
        return $obj_customer;
    }

    public function syncOrders($syncAt = 'now', $customer_hid = '') {
        if ($syncAt == 'yesterday') {
            $business_date = date('Y-m-d', time() - 60 * 60 * 24);          //the day before today
        }elseif($syncAt == 'now'){
            $business_date = date('Y-m-d');          //today
        } else {
            $business_date = $syncAt;          //date
        } 
        
        $api_filters = 'filters[branch_hid]=' . $this->branch_hid;
        $api_filters .= '&filters[business_date]=' . $business_date;
        if ($customer_hid != '') {
            $api_filters .= '&filters[customer_hid]=' . $customer_hid;
        }
        
        $orders = $this->getDataCurl('orders?' . $api_filters);
        //print_r($orders);
//exit;
        //Get active customers///
        /* $active_customers = $this->db
          ->select('hid')
          ->where('is_active = 1')
          ->get('customers')->result();
          $list_active_customers_hids = array();
          if (count($active_customers) > 0) {
          foreach ($active_customers as $one_active_customer) {
          $list_active_customers_hids[] = $one_active_customer->hid;
          }
          } */
        ///////////////////////
        if (count($orders->orders) > 0) {
            $arr_customers_trans = array();     //for daily emails
            foreach ($orders->orders as $one_order) {
//               print_r($one_order->payments[0]->payment_method->hid);
//               exit;
                if (!isset($one_order->customer->hid))
                    continue;       //if customer not found
                    /* if (!in_array($one_order->customer->hid, $list_active_customers_hids))
                      continue;        //check if active
                     */
                if ($one_order->payments[0]->payment_method->hid != '_d749dg37')         //only payment method "Wallet"
                    continue;
                
                $order = new stdClass(); // Instantiate stdClass object

                $order->order_hid = $one_order->hid;
                $order->reference = $one_order->reference;
                $order->branch_hid = $one_order->branch->hid;
                if (isset($one_order->customer->hid)) {
                    $order->customer_hid = $one_order->customer->hid;
                }
                $order->sequence = $one_order->sequence;
                $order->status = $one_order->status;
                $order->type = $one_order->type;
                $order->source = $one_order->source;
                $order->persons = $one_order->persons;
                $order->notes = $one_order->notes;
                $order->price = $one_order->price;
                $order->delivery_price = $one_order->delivery_price;
                $order->discount_amount = $one_order->discount_amount;
                $order->final_price = $one_order->final_price;
                $order->opened_at = $one_order->opened_at;
                $order->closed_at = $one_order->closed_at;
                $order->address = $one_order->address;
                $order->number = $one_order->number;
                $order->tips = $one_order->tips;
                $order->service_fees = $one_order->service_fees;
                $order->total_tax = $one_order->total_tax;
                $order->business_date = $one_order->business_date;

                $saved_order = $this->db->get_where('transactions', array('order_hid' => $order->order_hid));
                $customer_info = $this->db->where(array('hid' => $order->customer_hid))->get('customers')->result();

//                        $svd = 0;
                if ($saved_order->num_rows() > 0) {                //if saved before "update"
                    /* if (isset($one_order->customer->hid)) {
                      $saved_data = $saved_order->result();
                      /////update total_balance////
                      $latest_balance = $this->db->get_where('customers', array('hid' => $order->customer_hid))->row()->balance;
                      $new_total_balance = $latest_balance + $saved_data[0]->final_price - $one_order->final_price;
                      $order->total_balance = $new_total_balance;
                      ///
                      }
                      $this->db->update('transactions', $order, array('order_hid' => $order->order_hid));
                      ///update customer balance///
                      $customer = new stdClass(); // Instantiate stdClass object
                      $customer->balance = $new_total_balance;
                      $this->db->update('customers', $customer, array('hid' => $one_order->customer->hid)); */
                    ////////////////////////
                    if (isset($one_order->customer->hid)) {
                        $new_total_balance = $customer_info[0]->balance;
                    }
                } else {               //if new "add"
                    if (isset($one_order->customer->hid)) {
                        /////update total_balance////
                        $latest_balance = $this->db->get_where('customers', array('hid' => $order->customer_hid))->row()->balance;
                        $new_total_balance = $latest_balance - $one_order->final_price;
                        $order->total_balance = $new_total_balance;
                        ///
//                        print_r($order);
                        $this->db->insert('transactions', $order);
//                        $svd++ ;
                        ///update customer balance///
                        $customer = new stdClass(); // Instantiate stdClass object
                        $customer->balance = $new_total_balance;
                        $this->db->update('customers', $customer, array('hid' => $one_order->customer->hid));
                        ////////////////////////
                    }
                }
//                echo $svd ; 

                /*
                  ///collect data for daily email///
                  //                if ($syncAt == 'yesterday') {
                  if ($customer_info[0]->email != '') {       //if found email
                  $arr_customers_trans[$customer_info[0]->id]['name'] = $customer_info[0]->name;
                  $arr_customers_trans[$customer_info[0]->id]['email'] = $customer_info[0]->email;
                  $arr_customers_trans[$customer_info[0]->id]['trans'][] = $one_order->final_price;
                  $arr_customers_trans[$customer_info[0]->id]['new_total_balance'] = $new_total_balance;
                  }
                  //                }
                  /////////////////////
                  ///////Send Email if (balance <= 0)/////
                  if ($new_total_balance <= 0) {          //if (balance <= 0)
                  if ($customer_info[0]->email != '') {
                  $this->load->library('Mailgun/MyMailgun');

                  $from = 'The Mug <info@themug.co>';
                  $to = $customer_info[0]->name . ' <' . $customer_info[0]->email . '>';
                  $subject = 'Zero Balance';
                  $msg_text = 'Your balance for with The Mug program now is Zero';
                  $msg_html = 'Dear Member,<br/>
                  Your balance for with The Mug program now is Zero <br/>
                  <br/><br/>
                  Wishing you all the best<br/>
                  The Mug family<br/>
                  Thank you';
                  //$this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
                  }
                  }
                  ////////////////////////
                 */
            }
            //send daily emails
            //$this->sendDailyBalance($arr_customers_trans);
        }
        
        echo ' Sync Orders : Done ';
    }
    
    public function syncOrdersManual($syncAt , $customer_hid = '') {
        $business_date = $syncAt;          //today
        $api_filters = 'filters[branch_hid]=' . $this->branch_hid;
        $api_filters .= '&filters[business_date]=' . $business_date;
        if ($customer_hid != '') {
            $api_filters .= '&filters[customer_hid]=' . $customer_hid;
        }
        $orders = $this->getDataCurl('orders?' . $api_filters);
        //Get active customers///
        /* $active_customers = $this->db
          ->select('hid')
          ->where('is_active = 1')
          ->get('customers')->result();
          $list_active_customers_hids = array();
          if (count($active_customers) > 0) {
          foreach ($active_customers as $one_active_customer) {
          $list_active_customers_hids[] = $one_active_customer->hid;
          }
          } */
        ///////////////////////
        if (count($orders->orders) > 0) {
            $arr_customers_trans = array();     //for daily emails
            foreach ($orders->orders as $one_order) {
//               print_r($one_order->payments[0]->payment_method->hid);
//               exit;
                if (!isset($one_order->customer->hid))
                    continue;       //if customer not found
                    /* if (!in_array($one_order->customer->hid, $list_active_customers_hids))
                      continue;        //check if active
                     */
                if ($one_order->payments[0]->payment_method->hid != '_d749dg37')         //only payment method "Wallet"
                    continue;
                
                $order = new stdClass(); // Instantiate stdClass object

                $order->order_hid = $one_order->hid;
                $order->reference = $one_order->reference;
                $order->branch_hid = $one_order->branch->hid;
                if (isset($one_order->customer->hid)) {
                    $order->customer_hid = $one_order->customer->hid;
                }
                $order->sequence = $one_order->sequence;
                $order->status = $one_order->status;
                $order->type = $one_order->type;
                $order->source = $one_order->source;
                $order->persons = $one_order->persons;
                $order->notes = $one_order->notes;
                $order->price = $one_order->price;
                $order->delivery_price = $one_order->delivery_price;
                $order->discount_amount = $one_order->discount_amount;
                $order->final_price = $one_order->final_price;
                $order->opened_at = $one_order->opened_at;
                $order->closed_at = $one_order->closed_at;
                $order->address = $one_order->address;
                $order->number = $one_order->number;
                $order->tips = $one_order->tips;
                $order->service_fees = $one_order->service_fees;
                $order->total_tax = $one_order->total_tax;
                $order->business_date = $one_order->business_date;

                $saved_order = $this->db->get_where('transactions', array('order_hid' => $order->order_hid));
                $customer_info = $this->db->where(array('hid' => $order->customer_hid))->get('customers')->result();

//                        $svd = 0;
                if ($saved_order->num_rows() > 0) {                //if saved before "update"
                    /* if (isset($one_order->customer->hid)) {
                      $saved_data = $saved_order->result();
                      /////update total_balance////
                      $latest_balance = $this->db->get_where('customers', array('hid' => $order->customer_hid))->row()->balance;
                      $new_total_balance = $latest_balance + $saved_data[0]->final_price - $one_order->final_price;
                      $order->total_balance = $new_total_balance;
                      ///
                      }
                      $this->db->update('transactions', $order, array('order_hid' => $order->order_hid));
                      ///update customer balance///
                      $customer = new stdClass(); // Instantiate stdClass object
                      $customer->balance = $new_total_balance;
                      $this->db->update('customers', $customer, array('hid' => $one_order->customer->hid)); */
                    ////////////////////////
                    if (isset($one_order->customer->hid)) {
                        $new_total_balance = $customer_info[0]->balance;
                    }
                } else {               //if new "add"
                    if (isset($one_order->customer->hid)) {
                        /////update total_balance////
                        $latest_balance = $this->db->get_where('customers', array('hid' => $order->customer_hid))->row()->balance;
                        $new_total_balance = $latest_balance - $one_order->final_price;
                        $order->total_balance = $new_total_balance;
                        ///
//                        print_r($order);
                        $this->db->insert('transactions', $order);
//                        $svd++ ;
                        ///update customer balance///
                        $customer = new stdClass(); // Instantiate stdClass object
                        $customer->balance = $new_total_balance;
                        $this->db->update('customers', $customer, array('hid' => $one_order->customer->hid));
                        ////////////////////////
                    }
                }
//                echo $svd ; 

                /*
                  ///collect data for daily email///
                  //                if ($syncAt == 'yesterday') {
                  if ($customer_info[0]->email != '') {       //if found email
                  $arr_customers_trans[$customer_info[0]->id]['name'] = $customer_info[0]->name;
                  $arr_customers_trans[$customer_info[0]->id]['email'] = $customer_info[0]->email;
                  $arr_customers_trans[$customer_info[0]->id]['trans'][] = $one_order->final_price;
                  $arr_customers_trans[$customer_info[0]->id]['new_total_balance'] = $new_total_balance;
                  }
                  //                }
                  /////////////////////
                  ///////Send Email if (balance <= 0)/////
                  if ($new_total_balance <= 0) {          //if (balance <= 0)
                  if ($customer_info[0]->email != '') {
                  $this->load->library('Mailgun/MyMailgun');

                  $from = 'The Mug <info@themug.co>';
                  $to = $customer_info[0]->name . ' <' . $customer_info[0]->email . '>';
                  $subject = 'Zero Balance';
                  $msg_text = 'Your balance for with The Mug program now is Zero';
                  $msg_html = 'Dear Member,<br/>
                  Your balance for with The Mug program now is Zero <br/>
                  <br/><br/>
                  Wishing you all the best<br/>
                  The Mug family<br/>
                  Thank you';
                  //$this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
                  }
                  }
                  ////////////////////////
                 */
            }
            //send daily emails
            //$this->sendDailyBalance($arr_customers_trans);
        }
    }

    private function sendDailyBalance($arr_customers) {
        if (count($arr_customers) > 0) {
            $this->load->library('Mailgun/MyMailgun');
            foreach ($arr_customers as $one_customer) {
                if (count($one_customer['trans']) > 0) {
                    $str_trns = '';
                    foreach ($one_customer['trans'] as $t => $trns_val) {
                        $str_trns .= '<br/><b>Order ' . ($t + 1) . '</b> : ' . $trns_val . '  SAR';
                    }
                }
                ///////Send Email with new balance/////
                $from = 'The Mug <info@themug.co>';
                $to = $one_customer['name'] . ' <' . $one_customer['email'] . '>';
                $subject = 'Daily balance for The Mug program';
                $msg_text = 'Your daily balance for The Mug program';
                $msg_html = 'Dear Member,<br/>
                                This is your daily balance for The Mug program
                                <br/><br/>
                                ' . $str_trns . '
                                <br/><br/>
                                <b>Your New Balance</b> : ' . $one_customer['new_total_balance'] . ' SAR
                                <br/><br/>
                                Wishing you all the best<br/>
                                The Mug family<br/>
                                Thank you';
                //$this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
                //////////////////////////////////////////////
            }
//            print_r($msg_html);
//            exit;
        }
    }

    public function syncCustomerOrders($customer_hid = null) {
        $this->syncOrders('now', $customer_hid);
        echo "Done";
    }

    private function getDataCurl($api_path, $request_type = 'GET', $post_json = '') {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://dash.foodics.com/api/v2/' . $api_path);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        if ($request_type == 'POST') {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($post_json));
        }
        $headers = Array();
        $headers[] = 'Content-type: application/json';
        $headers[] = 'Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJhcHAiLCJhcHAiOjIxOSwiYnVzIjpudWxsLCJjb21wIjpudWxsLCJzY3J0IjoiNDZQQ0FVIn0.0NNoXu5-UjCu0RQ8_lCT_jqFJ-5rhbJ37F7nwmptiEw';
        $headers[] = 'X-business: 6d7426d7';

        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $result = curl_exec($ch);
        return json_decode($result);
    }

    public function sendWeeklyEmails() {
        $arr_customers_hids = $this->db->select(array('customer_hid', 'business_date'))
                        ->where('business_date BETWEEN date_sub(now(),INTERVAL 1 WEEK) and now()')
                        ->group_by('customer_hid')
                        ->get('transactions')->result();

        if (count($arr_customers_hids) > 0) {
            $arr_order_types = array(1 => "Dine in", 2 => "Take Away", 3 => "Pickup", 4 => "Delivery", 5 => "Drive Thru", 6 => "Add Fund", 7 => "Subtract Fund");
//            $str_customers_hids = '';
//            print_r($arr_customers_hids);
//            exit;
            foreach ($arr_customers_hids as $c => $one_cust) {
//                if ($one_cust->customer_hid != '_7368323d')
//                    continue;
                $customer = $this->db->select(array('id', 'hid', 'name', 'email', 'balance'))
                                ->where('hid = "' . $one_cust->customer_hid . '"')
                                ->where('is_active = 1')
                                ->where('email != ""')
                                ->get('customers')->row();

                if (count($customer) > 0) {
                    $arr_transactions = $this->db->select(array('id', 'customer_hid', 'final_price', 'type', 'business_date', 'opened_at'))
                                    ->where('customer_hid = "' . $one_cust->customer_hid . '"')
                                    ->where('business_date BETWEEN date_sub(now(),INTERVAL 1 WEEK) and now()')
                                    ->get('transactions')->result_array();
                    /////Collect transactions string///
                    $str_trans = '';
                    foreach ($arr_transactions as $t => $trans_info) {
                        $t > 0 ? $str_trans .= '<br/>' : '';
                        $str_trans .= '<b>Order ' . ($t + 1) . ' : </b> (' . $trans_info['final_price'] . '  SAR)  | [' . $arr_order_types[$trans_info['type']] . '] [At : ' . date("d-m-Y h:m a", strtotime($trans_info['opened_at'])) . '] ';
                    }
                    if ($str_trans != '') {
                        ///////Send Email/////
                        $this->load->library('Mailgun/MyMailgun');
                        $from = 'The Mug <info@themug.co>';
                        $to = $customer->name . ' <' . $customer->email . '>';
                        $subject = 'weekly balance for The Mug program';
                        $msg_text = 'Your weekly balance for The Mug program';
                        $msg_html = 'Dear ' . $customer->name . ',<br/>
                                This is your weekly balance for The Mug program
                                <br/><br/>
                                ' . $str_trans . '
                                <br/><br/>
                                <b>Your Balance</b> : ' . $customer->balance . ' SAR
                                <br/><br/>
                                Wishing you all the best<br/>
                                The Mug family<br/>
                                Thank you';
                        //$this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
                        //////////////////////////////////////////////
                    }
                }
            }
        }

        echo 'Done';
    }

    public function sendDailyEmails() {
        $yesterday = date('Y-m-d', time() - 60 * 60 * 24);          //the day before today
        $arr_customers_hids = $this->db->select(array('customer_hid', 'business_date'))
                        ->where('business_date = "' . $yesterday . '"')
//                        ->where('business_date = "2018-03-02"')
                        ->group_by('customer_hid')
                        ->get('transactions')->result();
        if (count($arr_customers_hids) > 0) {
            $arr_order_types = array(1 => "Dine in", 2 => "Take Away", 3 => "Pickup", 4 => "Delivery", 5 => "Drive Thru", 6 => "Add Fund", 7 => "Subtract Fund");
//            $str_customers_hids = '';
            foreach ($arr_customers_hids as $c => $one_cust) {
//                if ($one_cust->customer_hid != '_7368323d')
//                    continue;
                $customer = $this->db->select(array('id', 'hid', 'name', 'email', 'balance'))
                                ->where('hid = "' . $one_cust->customer_hid . '"')
                                ->where('is_active = 1')
                                ->where('email != ""')
                                ->get('customers')->row();

                if (count($customer) > 0) {
                    $arr_transactions = $this->db->select(array('id', 'customer_hid', 'final_price', 'type', 'business_date', 'opened_at'))                                    
                        ->where('customer_hid = "' . $one_cust->customer_hid . '"')
                        ->where('business_date = "' . $yesterday . '"')
//                            ->where('business_date = "2018-03-02"')
                                    ->get('transactions')->result_array();

                    /////Collect transactions string///
                    $str_trans = '';
                    foreach ($arr_transactions as $t => $trans_info) {
                        $t > 0 ? $str_trans .= '<br/>' : '';
                        $str_trans .= '<b>Order ' . ($t + 1) . ' : </b> (' . $trans_info['final_price'] . '  SAR)  | [' . $arr_order_types[$trans_info['type']] . '] [At : ' . date("d-m-Y h:m a", strtotime($trans_info['opened_at'])) . '] ';
                    }
                    if ($str_trans != '') {
                        ///////Send Email/////
                        $this->load->library('Mailgun/MyMailgun');
                        $from = 'The Mug <info@themug.co>';
                        $to = $customer->name . ' <' . $customer->email . '>';
                        $subject = 'Daily balance for The Mug program';
                        $msg_text = 'Your daily balance for The Mug program';
                        $msg_html = 'Dear ' . $customer->name . ',<br/>
                              This is your daily balance for The Mug program
                              <br/><br/>
                              ' . $str_trans . '
                              <br/><br/>
                              <b>Your Balance</b> : ' . $customer->balance . ' SAR
                              <br/><br/>
                              Wishing you all the best<br/>
                              The Mug family<br/>
                              Thank you';
                        //$this->mymailgun->send_now($from, $to, $subject, $msg_text, $msg_html);
                        //////////////////////////////////////////////
                    }
                }
            }
        }

        echo 'Done';
    }

}