<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

class Inspector extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();

    public

    function __construct()
    {
        parent::__construct();

        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');


        $this->session->set_userdata('current_controller', 'inspector');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/vms_model');
        $this->load->library("pagination");
        $this->load->library("functions");
        $this->load->library("imagethumb");
        $this->load->library('encrypt');


        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
    }


    function index()
    {

        $this->usersRecord();
    }

    function  usersRecord()
    {

        $insCond = "";
        if($this->_admin_profile["role"] =="hos") {
            $insCond = " WHERE hos_id = " . $this->_admin_profile["admin_id"] . "";
        }
        $total_records = $this->sql_model->countRecord('inspectors', 'id' , $insCond);
        $config = array();
        $config["base_url"] = base_url() . "admin/inspector/userListingAjax";
        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;


        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $parameters = array("limit"=>$config["per_page"], "start"=>$page, "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"]);
        $this->_data['data'] = $this->admin_model->getInspector($parameters);
        $this->_data["jobs"] =  $this->sql_model->get_table_colums("jobs","*");
        $this->_data["groups"] =  $this->sql_model->get_table_colums("groups","*");


        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/inspector/inspector_listing', $this->_data);
        $this->load->view('admin/footer', $this->_data);


    }

    function  userListingAjax()
    {

        parse_str(str_replace(";", "", $_POST['formdata']), $parameters);

        //$parameters["shift_id"] =  str_replace(";", "", $parameters["shift;_id"]);

        $insCond = "";
        if($this->_admin_profile["role"] =="hos") {
            $insCond = " WHERE hos_id = " . $this->_admin_profile["admin_id"] . "";
        }
        $total_records = $this->admin_model->getFilteredInspectorCount($parameters);

        $config = array();
        $config["base_url"] = base_url() . "admin/inspector/userListingAjax";
        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;

        $parameters["role"] = $this->_admin_profile["role"];
        $parameters["admin_id"] = $this->_admin_profile["admin_id"];
        $parameters["limit"] = $config["per_page"];
        $parameters["start"] = $page;


        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;

        $this->_data['data'] = $this->admin_model->getInspector($parameters);
        $this->load->view('admin/inspector/inspector_listing_ajax_listing', $this->_data);


    }



    function filterInspectorsByStatus()
    {
        $parameters = array();

        parse_str(str_replace(";", "", $_POST['formdata']), $parameters);
        //$parameters["shift_id"] =  str_replace(";", "", $parameters["shift;_id"]);




        $parameters["role"] = $this->_admin_profile["role"];
        $parameters["admin_id"] = $this->_admin_profile["admin_id"];


        if($parameters["inactive_from"]!="" && $parameters["inactive_to"]!="" && $parameters["ins_status"] =="Inactive")
        {
            $this->_data["status"] = "Inactive";
        }

        $total_records = $this->admin_model->getFilteredInspectorCount($parameters);

        $config = array();
        $config["base_url"] = base_url() . "admin/inspector/userListingAjax";
         $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;


        $parameters["limit"] = $config["per_page"];
        $parameters["start"] = $page;

        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;

        $this->_data['data'] = $this->admin_model->getInspector($parameters);
        $this->load->view('admin/inspector/inspector_listing_ajax_listing', $this->_data);

       // $this->_data["data"] =  $this->admin_model->getInspector($parameters);
        //$this->load->view('admin/inspector/inspector_filtered_listing', $this->_data);

    }


    function listing()
    {

        $insCond = "";
        if($this->_admin_profile["role"] =="hos")
        {
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]."";
        }


        $config = array();
        $total_record = $this->sql_model->countRecord('inspectors', 'id', $insCond);
        $config["base_url"] = base_url() . "admin/inspector/listing";
        $config["total_rows"] = $total_record;
        $config["per_page"] = 20;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        //$this->_data['data'] = $this->admin_model->getInspector();
        $parameters = array("limit"=>$config["per_page"], "start"=>$page, "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"]);

        $this->_data['data'] = $this->admin_model->getInspector($parameters);
        $this->_data['groups'] = $this->sql_model->get_table_colums('groups');

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/inspector/inspector_listing_manager', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function inspector_details($id, $is_report='')
    {
        if($id!="" && is_numeric($id))
        {
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['data'] = $this->sql_model->get_table_colums('inspectors', '*', ' WHERE id='.$id.'', true);
            $this->_data['tasks'] = $this->admin_model->get_task_list(false, 'notstarted', '', " AND t.inspector_id=".$id."");
            $this->_data['companies'] = $this->sql_model->get_table_colums('companies', 'id, company_name');

            $colums = " `id`, CONCAT( `first_name`,' ', `last_name`) AS 'name',`email`,`contact_no` ";
            $this->_data['inspectors_data'] = $this->sql_model->get_table_colums('inspectors', $colums);
            $this->_data['is_report'] = $is_report;

            $parameters = array("inspector_id"=>$id,  "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"]);


            $this->_data['violations'] = $this->admin_model->getViolationHistoryListing($parameters);
            $this->_data['warnings'] = $this->admin_model->getWarnings('', '', $id);
            $this->_data['rating'] = $this->admin_model->get_inspector_rating($id);
            $activehours = $this->admin_model->get_inspector_log($id, 'active');
            $inactivehours = $this->admin_model->get_inspector_log($id, 'inactive');


            $this->_data['active_hours'] = $this->secondsToTime($activehours['active_menutes']);
            $this->_data['inactive_hours'] = $this->secondsToTime($inactivehours['active_menutes']);


            $this->_data['inspector_id'] = $id;
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/inspector/inspector_individual_manager', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else{
            $this->load->view("admin/404");
        }

    }

    function secondsToTime($diff)
    {
        return $format = sprintf('%02d:%02d', ($diff / 3600), ($diff / 60 % 60));
    }
    function get_inspector_log_by_date_range()
    {
        $inspector_id = $this->input->post('inspector_id');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');

        $activehours = $this->admin_model->get_inspector_log($inspector_id, 'active', $start_date, $end_date);
        $inactivehours = $this->admin_model->get_inspector_log($inspector_id, 'inactive', $start_date, $end_date);

        $this->_data['active_hours'] = $this->secondsToTime($activehours['active_menutes']);
        $this->_data['inactive_hours'] = $this->secondsToTime($inactivehours['active_menutes']);

        $this->load->view('admin/inspector/inspector_log_view', $this->_data);
    }

    function filter_ins_rating_by_company()
    {
        $company_id = $this->input->post('company_id');
        $inspector_id = $this->input->post('inspector_id');
        $this->_data['data'] = $this->admin_model->get_inspector_rating($inspector_id, $company_id);
        $this->load->view('admin/inspector/inspector_rating_view', $this->_data);



    }

    function getInspectorDetailById()
    {
        $this->_data['response'] = "error";
        $id = $this->input->post('id');
        $this->_data['data'] =  $this->admin_model->getInspectordetailById($id);
        if (is_array($this->_data['data']) && count($this->_data['data']) > 0) {
            if ($this->_data['data']['role_id'] == 1) {
                $this->_data['data']['role'] = lang('label_ins_role1');
            } else {
                $this->_data['data']['role'] = lang('label_ins_role2');
            }
            $this->_data['response'] = "success";
        }

        $this->output($this->_data);
     }
    function filter_inspector()
    {
        $group_id = $this->input->post('group_id');
        $parameters = array("group_id"=>$group_id, "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"]);

        $this->_data['data'] =  $this->admin_model->getInspector($parameters);
        $this->load->view('admin/inspector/inspector_listing_ajax', $this->_data);
    }

    function filter_individual_inspector()
    {
        $status = $this->input->post('status');
        $company_id = $this->input->post('company_id');
        $inspector_id = $this->input->post('inspector_id');

        $subq =  " AND t.inspector_id=".$inspector_id."";
        if($company_id!="")
            $subq.=" AND t.company_id = ".$company_id."";

        $this->_data['data'] = $this->admin_model->get_task_list(false, $status, '',$subq);
        $this->load->view('admin/inspector/inspector_filter_listing_ajax', $this->_data);
    }

    function filter_violation_warning_by_company()
    {
        $type = $this->input->post('type');
        $company_id = $this->input->post('company_id');
        $inspector_id = $this->input->post('inspector_id');

        if($type=='violation')
        {

            $parameters = array("inspector_id"=>$inspector_id, "company_id"=>$company_id, "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"]);

            $this->_data['data'] = $this->admin_model->getViolationHistoryListing($parameters);
        }
        else
        {
            $this->_data['data'] = $this->admin_model->getWarnings('', $company_id, $inspector_id);
        }
        $this->_data['type'] =  $type;

        $this->load->view('admin/inspector/inspector_filter_vio_war_listing_ajax', $this->_data);
    }

     function filter_individual_inspector_by_date_range()
    {
        $status = $this->input->post('status');
        $company_id = $this->input->post('company_id');
        $inspector_id = $this->input->post('inspector_id');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');

        $subq =  " AND t.inspector_id=".$inspector_id."";
        if($company_id!="")
            $subq.=" AND t.company_id = ".$company_id."";

        if($start_date!="" && $end_date!="")
            $subq.=" AND t.due_date>='".$start_date."'  AND t.due_date <='".$end_date."' ";

        $this->_data['data'] = $this->admin_model->get_task_list(false, $status, '',$subq);
        $this->load->view('admin/inspector/inspector_filter_listing_ajax', $this->_data);
    }

    function add_inspector()
    {


        if(is_granted())
        {

            $this->_data['msg'] = "";
            $this->_data['response'] = "";


            if($this->input->post('username', true) && $this->input->post('password', true)) {

                if ($this->input->post('username', true) == "" || $this->input->post('password', true) == "" || $this->input->post('job_id', true)=="" || $this->input->post('hos_id', true)=="") {
                    $this->_data['msg'] = lang("label_mandatory_field");
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;
                } else {

                    $picture = "";
                    if(isset($_FILES['picture']['name']) && $_FILES['picture']['name']!="")
                    {
                        $picture = $this->functions->uploadImage($_FILES['picture'], '/uploads/');
                        $this->imagethumb->image(FILE_SERVER_PATH.$picture, FILE_SERVER_PATH.'thumbnail' ,100,100);
                    }

                    $password =  md5($this->input->post('password', true)); //$this->encrypt->encode($this->input->post('password', true), encryption_private_key);

                    $fieldArray = array("first_name"=>$this->input->post('first_name', true) , "email"=>$this->input->post('email', true) , "job_id"=>$this->input->post('job_id', true) ,
                        "contact_no"=>$this->input->post('contact_no', true), "address"=>$this->input->post('address', true) , "username"=>$this->input->post('username', true) , "password"=>$password,
                        "hos_id"=>$this->input->post('hos_id', true) , "employee_id"=>$this->input->post('employee_id', true)
                    );



                    /*$fieldArray = array("first_name"=>$_POST['first_name'], "picture"=>$picture, "email"=>$_POST['email'], "job_id"=>$_POST['job_id'],
                        "contact_no"=>$_POST['contact_no'], "address"=>$_POST['address'], "username"=>$_POST['username'], "password"=>$_POST['password'],
                        "hos_id"=>$_POST['hos_id'], "employee_id"=>$_POST['employee_id']
                        );*/

                    $vms_response =  $this->vms_model->addNewInspector($fieldArray);

                    if ($vms_response && isset($vms_response['response'] ) && $vms_response['response'] == "success") {
                        $fieldArray['detail_id'] = $vms_response['InspectorDetailsID'];
                        // $fieldArray['hos_id'] = $vms_response['HosId'];
                        $fieldArray['employee_id'] = $vms_response['EmployeeID'];
                        $user_id = $this->sql_model->insertRecord('inspectors', $fieldArray);

                        if ($user_id) {

                            if($this->input->post("group_id", true) && count($this->input->post("group_id"))>0)
                            {
                                $groups =  $this->input->post('group_id', true) ; //$_POST["group_id"];
                                foreach ($groups as $group_id) {
                                    $this->sql_model->insertRecord('assigned_group', array('inspector_id' => $user_id, 'group_id' => $group_id));

                                }
                            }


                            if(isset($_POST["categories"]) && count($_POST["categories"])>0)
                            {
                                $categories = $this->input->post('categories', true) ; // $_POST["categories"];
                                foreach ($categories as $categoryID) {
                                    $this->sql_model->insertRecord('inspector_assigned_categories', array('inspectorID' => $user_id, 'categoryID' => $categoryID));

                                }
                            }





                            $this->_data['msg'] = lang("label_ins_added");
                            $this->_data['response'] = "success";

                            $this->session->set_flashdata("success", lang("label_ins_added"));
                            redirect("/admin/inspector/add_inspector");



                        } else {
                            $this->_data['msg'] = "There is something wrong, try again";
                            $this->_data['response'] = "error";
                        }
                    }
                    else if(isset($vms_response['description']))
                    {
                        $this->_data['data'] =  $_POST;
                        //  $this->_data['assigned_groups'] =  $groups;
                        $this->_data['msg'] = $vms_response['description'];
                        $this->_data['response'] = "error";
                    }else{
                        $this->_data['data'] =  $_POST;
                        //  $this->_data['assigned_groups'] =  $groups;
                        $this->_data['msg'] = "VMS is down, please try later";
                        $this->_data['response'] = "error";
                    }


                }
            }



            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $colums = " id, group_name";
            if($this->session->userdata("site_lang") == "arabic")
                $colums = " id, group_name_arabic as group_name";


            $this->_data['groups'] = $this->sql_model->get_table_colums('groups', $colums);
            $this->_data['jobs'] = $this->sql_model->get_table_colums('jobs', "*", " ORDER BY jobTitle ASC");
            $this->_data['categories'] = $this->sql_model->get_table_colums('company_types');
            $this->_data['hos_data'] = $this->sql_model->get_table_colums('inspection_hos', 'id, full_name', " ORDER BY full_name ASC");
            //$this->_data['group_id']= $group_id;
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/inspector/add_inspector', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
        else
        {
            $this->load->view("admin/404");
        }

    }

    function  edit($id='')
    {

      if(is_granted())
      {
          if($id!="" && is_numeric($id))
          {

              $this->_data['msg'] = "";
              $this->_data['response'] = "";
              $this->_data['data'] =  $this->admin_model->get_details_by_id('inspectors', $id);


              if($this->input->post('username', true) && $this->input->post('email', true)) {


                  if ($this->input->post('username', true)  == "" || $this->input->post('email', true) == ""  || $this->input->post('job_id', true) == "" || $this->input->post('email', true) =="") {
                      $this->_data['msg'] = "Mandatory fields are missing";
                      $this->_data['response'] = "error";
                      $this->_data['data'] = $_POST;
                  } else {

                      $picture = "";
                      $id = $this->input->post('id', true) ;


                      $insData = $this->sql_model->get_table_colums("inspectors", "detail_id", " WHERE id= ".$id."", true);
                      if (isset($_FILES['picture']['name']) && $_FILES['picture']['name'] != "") {
                          $picture = $this->functions->uploadImage($_FILES['picture'], '/uploads/');
                          $this->imagethumb->image(FILE_SERVER_PATH .  $picture, FILE_SERVER_PATH.'/thumbnail', 100, 100);
                      }




                      $fieldArray = array("first_name"=>$this->input->post('first_name', true) , "email"=>$this->input->post('email', true) , "job_id"=>$this->input->post('job_id', true) ,
                          "contact_no"=>$this->input->post('contact_no', true), "address"=>$this->input->post('address', true) , "username"=>$this->input->post('username', true) ,
                          "hos_id"=>$this->input->post('hos_id', true) , "employee_id"=>$this->input->post('employee_id', true), 'detail_id'=>$insData['detail_id']);
                      if($picture!="")
                          $fieldArray["picture"] = $picture;



                      $vms_response =  $this->vms_model->updateInspector($fieldArray);



                      if ( isset($vms_response['response']) && $vms_response['response'] == "success") {
                          $fieldArray['detail_id'] = $vms_response['InspectorDetailsID'];
                          //$fieldArray['hos_id'] = $vms_response['HosId'];
                          $fieldArray['employee_id'] = $vms_response['EmployeeID'];

                          if ($this->sql_model->updateRecord('inspectors', $fieldArray, array('id'=>$id))) {

                              $this->sql_model->deleteRecord('assigned_group', array('inspector_id'=>$id));
                              $this->sql_model->deleteRecord('inspector_assigned_categories', array('inspectorID'=>$id));

                              if(isset($_POST["group_id"]) && count($_POST["group_id"])>0)
                              {
                                  $groups =  $this->input->post("group_id", true);
                                  foreach ($groups as $group_id) {
                                      $this->sql_model->insertRecord('assigned_group', array('inspector_id' => $id, 'group_id' => $group_id));

                                  }
                              }


                              if(isset($_POST["categories"]) && count($_POST["categories"])>0)
                              {
                                  $categories =  $this->input->post("categories", true) ;
                                  foreach ($categories as $categoryID) {
                                      $this->sql_model->insertRecord('inspector_assigned_categories', array('inspectorID' =>$id, 'categoryID' => $categoryID));

                                  }
                              }


                              $this->_data['msg'] = lang("label_ins_updated");
                              $this->_data['response'] = "success";

                              $this->session->set_flashdata("success", "Inspector '".$this->input->post("first_name", true)."' updated successfully");
                              redirect("/admin/inspector/edit/".$id);

                          } else {
                              $this->_data['msg'] = "There is something wrong, try again";
                              $this->_data['response'] = "error";
                          }

                      }
                      else if(isset($vms_response['description']))
                      {
                          $_POST['id'] = $id;
                          $this->_data['data'] =  $_POST;
                          $this->_data['assigned_groups'] =  $this->input->post("group_id", true);
                          $this->_data['msg'] = $vms_response['description'];
                          $this->_data['response'] = "error";
                      }else{
                          $_POST['id'] = $id;
                          $this->_data['data'] =  $_POST;
                          $this->_data['assigned_groups'] =  $this->input->post("group_id", true);
                          $this->_data['msg'] = "VMS is down, please try later";
                          $this->_data['response'] = "error";
                      }
                  }
              }


              $colums = " id, group_name";
              if($this->session->userdata("site_lang") == "arabic")
                  $colums = " id, group_name_arabic as group_name";


              $this->_data['groups'] = $this->sql_model->get_table_colums('groups', $colums);

              $assigned_groups = $this->sql_model->get_table_colums('assigned_group', 'group_id', ' WHERE inspector_id=' . $id . '');
              $assigned_categories = $this->sql_model->get_table_colums('inspector_assigned_categories', 'categoryID', ' WHERE 	inspectorID	=' . $id . '');
              $agroups = array();
              $selectedCat = array();


              foreach ($assigned_groups as $group) {
                  $agroups[] = $group['group_id'];
              }

              foreach ($assigned_categories as $cat) {
                  $selectedCat[] = $cat['categoryID'];
              }

              $this->_data['assigned_groups'] = $agroups;
              $this->_data['assigned_categories'] = $selectedCat;


              $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

              $this->_data['jobs'] = $this->sql_model->get_table_colums('jobs', "*",  " ORDER BY jobTitle ASC");
              $this->_data['categories'] = $this->sql_model->get_table_colums('company_types');
              // $this->_data['departments'] = $this->sql_model->get_table_colums('departments');
              $this->_data['id'] =  $id;

              $this->_data['hos_data'] = $this->sql_model->get_table_colums('inspection_hos', 'id, full_name', " order by full_name ASC");

              $this->load->view('admin/header', $this->_data);
              $this->load->view('admin/inspector/edit_inspector', $this->_data);
              $this->load->view('admin/footer', $this->_data);

          }
          else
          {
              $this->load->view("admin/404");
          }

      }else
      {
          $this->load->view("admin/404");
      }




    }


    function details($id = '')
    {
        if($id!="" && is_numeric($id))
        {
            $this->_data['data'] =  $this->sql_model->get_table_colums('inspectors', '*', ' WHERE id = '.$id.'', true);
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/inspector/details', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }else{
            $this->load->view("admin/404");
        }


    }


     /*group  Section*/

    function group()
    {



        if(is_granted()) {

            $this->_data['data'] = $this->admin_model->get_table_colums('groups');
            if (count($this->_data['data']) > 0) {
                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/inspector/group_listing', $this->_data);
                $this->load->view('admin/footer', $this->_data);
            } else {
                $this->add_group();
            }
        }
        else{
            $this->load->view("admin/404");
        }
    }

    function  add_group()
    {
        if(is_granted()) {

            $this->_data['msg'] = "";
            $this->_data['response'] = "";


            if ($this->input->post("group_name", true) && strlen($this->input->post("group_name", true)) < 30) {


                if ($this->input->post("group_name", true) == "") {
                    $this->_data['msg'] = lang("label_ins_groupname_required");
                    $this->_data['response'] = "error";
                    $this->_data['data'] = array("group_name" => $this->input->post("group_name", true));
                } else {

                    $groupname = $this->input->post("group_name", true);
                    $group_id = $this->sql_model->insertRecord('groups', array("group_name" => $groupname));
                    if ($group_id) {

                        $this->_data['msg'] = lang("label_ins_group_added");
                        $this->_data['response'] = "success";

                        $this->session->set_flashdata("success", "Group '" . $groupname . "' added successfully");
                        $this->session->set_flashdata("group_id", $group_id);
                        redirect("/admin/inspector/add_group");
                    } else {
                        $this->_data['msg'] = "There is something wrong, try again";
                        $this->_data['response'] = "error";
                    }
                }
            }


            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/inspector/add_group', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
        else{
            $this->load->view("admin/404");
        }
    }

    function add_new_inspector_group()
    {
        if(is_granted()) {


            $group_name = $this->input->post('group_name', true);
            $group_id = $this->sql_model->insertRecord('groups', array('group_name' => $group_name));
            if ($group_id) {
                $this->_data['response'] = "success";
                $this->_data['group_id'] = $group_id;
            } else {
                $this->_data['response'] = "error";
            }
            $this->output($this->_data);
        }
        else{
            $this->load->view("admin/404");
        }
        }
    function  edit_group($id = '')
    {

        if(is_granted()) {
            if (is_numeric($id)) {
                $this->_data['msg'] = "";
                $this->_data['response'] = "";


                if ($this->input->post("group_name", true) && strlen($this->input->post("group_name", true)) < 30 && $this->input->post("id", true)) {
                    if ($this->input->post("group_name", true) == "" | $_POST['id'] == "") {
                        $this->_data['msg'] = lang("label_ins_groupname_required");
                        $this->_data['response'] = "error";
                    } else {

                        $id = $_POST['id'];
                        unset($_POST['id']);

                        if ($this->sql_model->updateRecord('groups', $_POST, array('id' => $id))) {

                            $this->_data['msg'] = "Group updated successfully";
                            $this->_data['response'] = "success";

                            $this->session->set_flashdata("success", "Group '" . $_POST['group_name'] . "' updated successfully");
                            redirect("/admin/inspector/edit_group/" . $id);
                        } else {
                            $this->_data['msg'] = "There is something wrong, try again";
                            $this->_data['response'] = "error";
                        }
                    }
                }


                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->_data['id'] = $id;
                $this->_data['data'] = $this->admin_model->get_details_by_id('groups', $id);

                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/inspector/edit_group', $this->_data);
                $this->load->view('admin/footer', $this->_data);
            } else {
                echo "access denied";
            }
        }
        else
        {
            $this->load->view("admin/404");
        }

    }

    /** Group section end*/


    /* Assigned group*/

     /*group  Section*/

    function assigned_group()
    {

        if(is_granted()) {
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['data'] = $this->admin_model->getInspectorAssignedGroups();

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/inspector/assigned_group_listing', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
        else
        {
            $this->load->view("admin/404");
        }
        }


    function  add_assigned_group()
    {

        if(is_granted()) {


            $this->_data['msg'] = "";
            $this->_data['response'] = "";


            if (isset($_POST['inspector_id']) && is_array($_POST['group_id']) && count($_POST['group_id']) > 0) {

                if ($_POST['inspector_id'] == "") {
                    $this->_data['msg'] = "Mandatory fields are missing";
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;
                } else {

                    $success_flag = false;
                    foreach ($_POST['group_id'] as $group_id) {
                        $assigned_data = $this->sql_model->get_table_colums('assigned_group', 'id', ' WHERE inspector_id=' . $_POST['inspector_id'] . ' and group_id=' . $group_id . '', true);


                        if (!isset($assigned_data['id'])) {
                            if ($this->sql_model->insertRecord('assigned_group', array('inspector_id' => $_POST['inspector_id'], 'group_id' => $group_id))) {
                                $success_flag = true;
                            }
                        }


                    }

                    if ($success_flag) {

                        $this->_data['msg'] = "Group assigned successfully";
                        $this->_data['response'] = "success";

                        $this->session->set_flashdata("success", "Group assigned successfully");
                        redirect("/admin/inspector/add_assigned_group");
                    } else {
                        $this->_data['msg'] = "These groups are already assigned";
                        $this->_data['response'] = "error";
                    }
                }
            } else if (isset($_POST['inspector_id'])) {
                $this->_data['msg'] = "Please select atleast one group!";
                $this->_data['response'] = "error";

            }


            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $this->_data['groups'] = $this->sql_model->get_table_colums('groups');
            $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name');

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/inspector/add_assign_group', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
        else
        {
            $this->load->view("admin/404");
        }
    }

    function  edit_assigned_group($id = '')
    {
        if(is_granted()) {


            if ($id != "" && is_numeric($id)) {
                $this->_data['msg'] = "";
                $this->_data['response'] = "";


                if (isset($_POST['id'])) {

                    if ($_POST['id'] == "") {
                        $this->_data['msg'] = "Mandatory fields are missing";
                        $this->_data['response'] = "error";
                    } else {

                        $id = $this->input->post("id", true);
                        $this->sql_model->deleteRecord('assigned_group', array('group_id' => $id));

                        $success_flag = true;

                        if (isset($_POST["inspector_id"])) {
                            $selectedInspectots = $this->input->post("inspector_id", true);

                            foreach ($selectedInspectots as $inspectorID) {
                                if ($this->sql_model->insertRecord('assigned_group', array('inspector_id' => $inspectorID, 'group_id' => $id))) {
                                    $success_flag = true;
                                } else {
                                    $success_flag = false;
                                }
                            }

                        }


                        if ($success_flag) {

                            $this->_data['msg'] = "Group assigned updated successfully";
                            $this->_data['response'] = "success";

                            $this->session->set_flashdata("success", "Group assigned updated successfully");
                            redirect("/admin/inspector/edit_assigned_group/" . $id);
                        } else {
                            $this->_data['msg'] = "There is something wrong!";
                            $this->_data['response'] = "error";
                        }

                    }
                }


                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->_data['id'] = $id;
                $this->_data['data'] = $this->admin_model->get_details_by_id('groups', $id);


                $assigned_groups = $this->sql_model->get_table_colums('assigned_group', "inspector_id", " WHERE group_id = " . $id . "");
                $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name');
                $agroups = array();

                if (is_array($assigned_groups) && count($assigned_groups) > 0) {
                    foreach ($assigned_groups as $group) {
                        $agroups[] = $group['inspector_id'];
                    }
                }


                $this->_data['assigned_groups'] = $agroups;
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/inspector/edit_assign_group', $this->_data);
                $this->load->view('admin/footer', $this->_data);
            } else {
                $this->load->view("admin/404");
            }
        }
        else
        {
            $this->load->view("admin/404");
        }

    }

    /*
     * Get inspector record by shift
     * **/

    function getInspectorsByShift()
    {
        if(is_granted()) {
            $this->_data['response'] = "error";

            $shift_ids = $this->input->post('shift_ids');
            $query = $this->input->post('query');
            $id = "";

            if ($this->input->post("id", true)) {
                $id = $this->input->post("id", true);
            }
            if ($shift_ids != "") {
                $data = $this->admin_model->getInspectorsByShiftId($shift_ids, $this->_admin_profile["role"], $this->_admin_profile["admin_id"], $query, $id);

                if (is_array($data) && count($data) > 0) {
                    $this->_data['data'] = $data;
                    $this->_data['response'] = "success";
                }

            }


            $this->output($this->_data);
        }
        else
        {
            $this->load->view("admin/404");
        }

    }

    function filterInspectorByShiftAndStatus()
    {
        $shift_ids = $this->input->post('shift_ids', true);
        $status = $this->input->post('status');
        $data = $this->admin_model->getInspectorsByShiftIdAndStatus($shift_ids, $status, $this->_admin_profile["role"], $this->_admin_profile["admin_id"]);

        if (is_array($data) && count($data) > 0) {
            $this->_data['data'] = $data;
            $this->_data['response'] = "success";
        } else {
            $this->_data['response'] = "error";
        }

        $this->output($this->_data);

    }

    function filterInspectorByDateRange()
    {
        $parameters = array();

        $status  = $this->input->post("status", true);
        $start_date  = $this->input->post("start_date", true);
        $end_date  = $this->input->post("end_date", true);
        $parameters = array("role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"]);

        if($status == "Active")
        {
            $parameters["status"] = $status;
        }

        if($status == "Inactive")
        {
            $parameters["start_date"] = $start_date;
            $parameters["end_date"] = $end_date;

        }

        $this->_data["data"] =  $this->admin_model->getInspector($parameters);
        $this->load->view('admin/inspector/inspector_filtered_listing', $this->_data);

    }

    function validateEmployeeID()
    {
        $isAvailable =  true;
        $employee_id = $this->input->post("employee_id", true);
        $subq = "";

        if(isset($_POST["id"]) && $_POST["id"]!=""){
            $subq =  " AND id != ".$this->input->post("id");
        }

        $data = $this->sql_model->get_table_colums("inspectors", "id", " WHERE  employee_id = '".$employee_id."' ".$subq, true);
        if(is_array($data) && count($data)>0)
        {
            $isAvailable = false;
        }

        $this->output(array(  'valid' => $isAvailable));

    }

    function validateEmail()
    {
        $isAvailable =  true;
        $email_address = $this->input->post("email", true);
        $subq = "";

        if(isset($_POST["id"]) && $_POST["id"]!=""){
            $subq =  " AND id != ".$this->input->post("id");
        }

        $data = $this->sql_model->get_table_colums("inspectors", "id", " WHERE  email = '".$email_address."' ".$subq, true);
        if(is_array($data) && count($data)>0)
        {
            $isAvailable = false;
        }

        $this->output(array(  'valid' => $isAvailable));


    }

    function validateUserName()
    {
        $isAvailable =  true;
        $email_address = $this->input->post("username", true);
        $subq = "";

        if(isset($_POST["id"]) && $_POST["id"]!=""){
            $subq =  " AND id != ".$this->input->post("id");
        }

        $data = $this->sql_model->get_table_colums("inspectors", "id", " WHERE  username = '".$email_address."' ".$subq, true);
        if(is_array($data) && count($data)>0)
        {
            $isAvailable = false;
        }

        $this->output(array(  'valid' => $isAvailable));


    }

    function getInspectorActiveInActiveDuration()
    {
        $id = $this->input->post("inspectorID", true);
        if($id!="" && is_numeric($id))
        {
            $data = $this->admin_model->getInspectorInDuration($id, date("Y-m-d", time()));

            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"]= $data;
            }else{
                $this->_data["response"] = "error";
            }

        }else{
            $this->_data["response"] = "error";
        }

        $this->output($this->_data);

    }

    function saveInactiveDuration()
    {
        $start_date = $this->input->post("start", true);
        $end_date = $this->input->post("end", true);
        $note = $this->input->post("note", true);
        $inspectorID = $this->input->post("inspectorID");

        if($inspectorID!="" && is_numeric($inspectorID))
        {
			if($start_date =="")
			{
				$start_date =  NULL;
			}
			if($end_date =="")
			{
				$end_date  =  NULL;
			}
            $filedArray = array("inactive_sdate"=>$start_date, "inactive_edate"=>$end_date, "inactive_note"=>$note);
            if($this->sql_model->updateRecord("inspectors",$filedArray , array("id"=>$inspectorID)))
            {
                $this->_data["response"] = "success";
            }else{

                $this->_data["response"] = "error";
            }

        }
        else
        {
            $this->_data["response"] = "error";
        }

        $this->output($this->_data);
    }

    function checkForInspectorAvailability()
    {
        $inspectors = array();
        $inActiveIns = array();
        $start_date = explode(" ", $this->input->post("start_date", true));
        $end_date = explode(" ", $this->input->post("end_date", true));
        $inspectorID = $this->input->post("inspectorID", true);
        $coinspectors = $this->input->post("coinspectors");
        if($inspectorID!="" && is_numeric($inspectorID))
        {

            if(is_array($coinspectors))
            {
                $inspectors = $coinspectors;
            }
            $inspectors[] = $inspectorID;

            $selectedInspectors = array_unique($inspectors);
            foreach($selectedInspectors as $ID)
            {
                $availabity = $this->admin_model->checkIfInspectorIsInactive($ID, $start_date[0], $end_date[0]);
                if(is_array($availabity) && count($availabity)>0)
                {
                    $inActiveIns[] = $availabity;
                }
            }

            if(is_array($inActiveIns) && count($inActiveIns) >0 )
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $inActiveIns;
            }else{
                $this->_data["response"] = "error";
            }

        }else{
            $this->_data["response"] = "error";
         }


            $this->output($this->_data);

    }

    function getCoInspectorsByShift()
    {
        //print_r($_POST);
    }


    /** Group section end*/


    /** Assigned group section end*/

    // ##################################Add Question#####################################################

    function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

