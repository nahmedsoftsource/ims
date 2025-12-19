<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');
if (defined('DOMAIN_BASE_URL'))
{
    if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST" && isset($_SERVER["HTTP_ORIGIN"]) && $_SERVER["HTTP_ORIGIN"]!="" && $_SERVER["HTTP_ORIGIN"]!="")
    {
        $url = parse_url($_SERVER["HTTP_ORIGIN"]);
        if(isset($url["host"])  && $url["host"]!=DOMAIN_BASE_URL)
        {
            exit('Access denied');
        }
    }
}

class Inspector extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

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
        $this->load->library('encrypt');
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_group_id =  $this->_admin_profile["group_id"];

        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");


    }


    function index()
    {
        $this->usersRecord();
    }

    function  usersRecord()
    {
        $insCond = "";
        $this->_data["login_type"] = "admin";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="") {
            $insCond = " WHERE hos_id = " . $this->_admin_profile["admin_id"] . " AND group_id = ".$this->_group_id."";
            $this->_data["login_type"] = "hos";
        }else{
            $insCond = " WHERE group_id = ".$this->_group_id."";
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
        $parameters = array("limit"=>$config["per_page"], "start"=>$page, "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "admin_group_id"=>$this->_group_id);
        $this->_data['data'] = $this->admin_model->getInspector($parameters);
        $this->_data["jobs"] =  $this->sql_model->get_table_colums("jobs","*");
        $this->_data["groups"] =  $this->sql_model->get_table_colums("groups","*");
        $this->_data["hosList"] =  $this->sql_model->get_table_colums("inspection_hos","id, full_name", " WHERE  group_id=".$this->_group_id."");


        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/inspector/inspector_listing', $this->_data);
        $this->load->view('admin/footer', $this->_data);


    }

    function  userListingAjax()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            if(isset($_POST['formdata']))
            {
                parse_str(str_replace(";", "", $_POST['formdata']), $parameters);

                //$parameters["shift_id"] =  str_replace(";", "", $parameters["shift;_id"]);


                $parameters["role"] = $this->_admin_profile["role"];
                $parameters["admin_id"] = $this->_admin_profile["admin_id"];
                $parameters["admin_group_id"] = $this->_group_id;

                $parameters["isn_name"]= (isset($parameters["isn_name"]) && $parameters["isn_name"]!="")?customSanitize($parameters["isn_name"]):"";
                $parameters["hos_id"]= (isset($parameters["hos_id"]) && $parameters["hos_id"]!="" && is_numeric($parameters["hos_id"]))?customSanitize($parameters["hos_id"]):"";
                $parameters["job_id"]= (isset($parameters["job_id"]) && $parameters["job_id"]!="" && is_numeric($parameters["job_id"]))?customSanitize($parameters["job_id"]):"";
                $parameters["ins_status"]= (isset($parameters["ins_status"]) && $parameters["ins_status"]!="")?customSanitize($parameters["ins_status"]):"";
                $parameters["inactive_from"]= (isset($parameters["inactive_from"]) && $parameters["inactive_from"]!="")?customSanitize($parameters["inactive_from"]):"";
                $parameters["inactive_to"]= (isset($parameters["inactive_to"]) && $parameters["inactive_to"]!="")?customSanitize($parameters["inactive_to"]):"";



                $insCond = "";
                if($this->_admin_profile["role"] =="hos" && $this->_group_id!="") {
                    $insCond = " WHERE hos_id = " . $this->_admin_profile["admin_id"] . " AND group_id = ".$this->_group_id."";
                }else{
                    $insCond = " WHERE group_id = ".$this->_group_id."";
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

            }else{
                echo "Access denied";
            }

        }else{
            echo "Access denied";
        }




    }



    function filterInspectorsByStatus()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $parameters = array();

            parse_str(str_replace(";", "", $_POST['formdata']), $parameters);
            //$parameters["shift_id"] =  str_replace(";", "", $parameters["shift;_id"]);

            $parameters["role"] = $this->_admin_profile["role"];
            $parameters["admin_id"] = $this->_admin_profile["admin_id"];
            $parameters["admin_group_id"] = $this->_group_id;

            $parameters["isn_name"]= (isset($parameters["isn_name"]) && $parameters["isn_name"]!="")?customSanitize($parameters["isn_name"]):"";
            $parameters["hos_id"]= (isset($parameters["hos_id"]) && $parameters["hos_id"]!="" && is_numeric($parameters["hos_id"]))?customSanitize($parameters["hos_id"]):"";
            $parameters["job_id"]= (isset($parameters["job_id"]) && $parameters["job_id"]!="" && is_numeric($parameters["job_id"]))?customSanitize($parameters["job_id"]):"";
            $parameters["ins_status"]= (isset($parameters["ins_status"]) && $parameters["ins_status"]!="")?customSanitize($parameters["ins_status"]):"";
            $parameters["inactive_from"]= (isset($parameters["inactive_from"]) && $parameters["inactive_from"]!="")?customSanitize($parameters["inactive_from"]):"";
            $parameters["inactive_to"]= (isset($parameters["inactive_to"]) && $parameters["inactive_to"]!="")?customSanitize($parameters["inactive_to"]):"";
            $parameters["shift_id"]= (isset($parameters["shift_id"]) && is_array($parameters["shift_id"]))?customSanitize($parameters["shift_id"]):"";


            /* if($parameters["inactive_from"]!="" && $parameters["inactive_to"]!="" && $parameters["ins_status"] =="Inactive")
             {
                 $this->_data["status"] = "Inactive";
             }*/

            if(isset( $parameters["ins_status"]) && $parameters["ins_status"]!="")
            {
                $this->_data["status"] = $parameters["ins_status"];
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

            /* if(isset($parameters["ins_status"]) && $parameters["ins_status"]!="" && ($parameters["ins_status"]=="Inactive" || $parameters["ins_status"]=="inactive_to") )
             {
                 $parameters["ins_status"]= htmlentities($parameters["ins_status"], true);
             }else{
                 $parameters["ins_status"]="";
             }*/

            $parameters["limit"] = $config["per_page"];
            $parameters["start"] = $page;

            $this->_data["start_no"] =  ($page+1);
            $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
            $this->_data["total_no"] =$total_records;

            $this->_data['data'] = $this->admin_model->getInspector($parameters);
            $this->load->view('admin/inspector/inspector_listing_ajax_listing', $this->_data);

            // $this->_data["data"] =  $this->admin_model->getInspector($parameters);
            //$this->load->view('admin/inspector/inspector_filtered_listing', $this->_data);
        }else{
            echo "Access denied";
        }


    }


    function listing()
    {

        /*$insCond = "";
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
        $this->load->view('admin/footer', $this->_data);*/
        $this->load->view("admin/404");
    }

    function inspector_details($id='', $is_report='')
    {
       /* if($id!="" && is_numeric($id))
        {
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['data'] = $this->sql_model->get_table_colums('inspectors', '*', ' WHERE id='.$id.'', true);
           // $this->_data['tasks'] = $this->admin_model->get_task_list(false, 'notstarted', '', " AND t.inspector_id=".$id."");
            //$this->_data['companies'] = $this->sql_model->get_table_colums('companies', 'id, company_name');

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
        }*/
        $this->load->view("admin/404");

    }

    private function secondsToTime($diff)
    {
        return $format = sprintf('%02d:%02d', ($diff / 3600), ($diff / 60 % 60));
    }
    function get_inspector_log_by_date_range()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $inspector_id = (isset($_POST["inspector_id"]) && $_POST["inspector_id"]!="" && is_numeric($_POST["inspector_id"]))?$this->input->post('inspector_id'):"";
            $start_date = (isset($_POST["start_date"]) && $_POST["start_date"]!="")?$this->input->post('start_date'):"";
            $end_date = (isset($_POST["end_date"]) && $_POST["end_date"]!="")?$this->input->post('end_date'):"";

            if($inspector_id!="" && $start_date!="" && $end_date!="")
            {
                $activehours = $this->admin_model->get_inspector_log($inspector_id, 'active', $start_date, $end_date);
                $inactivehours = $this->admin_model->get_inspector_log($inspector_id, 'inactive', $start_date, $end_date);

                $this->_data['active_hours'] = $this->secondsToTime($activehours['active_menutes']);
                $this->_data['inactive_hours'] = $this->secondsToTime($inactivehours['active_menutes']);

                $this->load->view('admin/inspector/inspector_log_view', $this->_data);
            }else{
                echo "Access denied";
            }



        }else{
            echo "Access denied";
        }

    }

    function filter_ins_rating_by_company()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $company_id = (isset($_POST["company_id"]) && $_POST["company_id"]!="" && is_numeric($_POST["company_id"])) ?$this->security->xss_clean($this->input->post('company_id', true)):"";
            $inspector_id = (isset($_POST["inspector_id"]) && $_POST["inspector_id"]!="" && is_numeric($_POST["inspector_id"]))?$this->security->xss_clean($this->input->post('inspector_id', true)):"";

            if($company_id!="" && $inspector_id!="")
            {
                $this->_data['data'] = $this->admin_model->get_inspector_rating($inspector_id, $company_id);
                $this->load->view('admin/inspector/inspector_rating_view', $this->_data);
            }
            else{
                echo "Access denied";
            }

        }else{
            echo "Access denied";
        }




    }

    function getInspectorDetailById()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $this->_data['response'] = "error";
            $id = (isset($_POST["id"]) && $_POST["id"]!="")?$this->input->post('id', true):"";
            if($id!="" && is_numeric($id))
            {
                $this->_data['data'] =  $this->admin_model->getInspectordetailById($id);
                if (is_array($this->_data['data']) && count($this->_data['data']) > 0) {
                    if ($this->_data['data']['role_id'] == 1) {
                        $this->_data['data']['role'] = lang('label_ins_role1');
                    } else {
                        $this->_data['data']['role'] = lang('label_ins_role2');
                    }
                    $this->_data['response'] = "success";
                }
            }
            else
            {
                $this->_data["response"] = "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

     }
    function filter_inspector()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $group_id = (isset($_POST["group_id"]) && $_POST["group_id"]!="" && is_numeric($_POST["group_id"]))?$this->security->xss_clean($this->input->post('group_id', true)):"";
            $parameters = array("group_id"=>$group_id, "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"]);

            $this->_data['data'] =  $this->admin_model->getInspector($parameters);
            $this->load->view('admin/inspector/inspector_listing_ajax', $this->_data);
        }else{
            echo "Access denied";
        }

    }

    function filter_individual_inspector()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $status = (isset($_POST["status"]) && $_POST["status"]!="")?$this->security->xss_clean($this->input->post('status', true)):"";
            $company_id = (isset($_POST["company_id"]) && $_POST["company_id"]!="" )?$this->security->xss_clean($this->input->post('company_id', true)):"";
            $inspector_id = (isset($_POST["inspector_id"]) && $_POST["inspector_id"]!="")?$this->security->xss_clean($this->input->post('inspector_id', true)):"";

            if($company_id!="" &&  is_numeric($company_id) && $inspector_id!="" && is_numeric($inspector_id))
            {
                $subq =  " AND t.inspector_id=".$inspector_id."";
                if($company_id!="")
                    $subq.=" AND t.company_id = ".$company_id."";

                $this->_data['data'] = $this->admin_model->get_task_list(false, $status, '',$subq);
                $this->load->view('admin/inspector/inspector_filter_listing_ajax', $this->_data);
            }
        }else{
            echo "Access denied";
        }


    }

    function filter_violation_warning_by_company()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST"){
            $type = (isset($_POST["type"]) && $_POST["type"]!="")?$this->security->xss_clean($this->input->post('type', true)):"";
            $company_id = (isset($_POST["company_id"]) && $_POST["company_id"]!="" )?$this->security->xss_clean($this->input->post('company_id', true)):"";
            $inspector_id = (isset($_POST["inspector_id"]) && $_POST["inspector_id"]!="")?$this->security->xss_clean($this->input->post('inspector_id', true)):"";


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

        }else{
            echo "Access denied";
        }

    }

     function filter_individual_inspector_by_date_range()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $status = (isset($_POST["status"]) && $_POST["status"]!="")?$this->security->xss_clean($this->input->post('status', true)):"";
            $company_id = (isset($_POST["company_id"]) && $_POST["company_id"]!="" )?$this->security->xss_clean($this->input->post('company_id', true)):"";
            $inspector_id = (isset($_POST["inspector_id"]) && $_POST["inspector_id"]!="" && is_numeric($_POST["inspector_id"]))?$this->input->post('inspector_id'):"";
            $start_date = (isset($_POST["start_date"]) && $_POST["start_date"]!="")?$this->input->post('start_date'):"";
            $end_date = (isset($_POST["end_date"]) && $_POST["end_date"]!="")?$this->input->post('end_date'):"";


            /*$status = $this->input->post('status', true);
            $company_id = $this->input->post('company_id', true);
            $inspector_id = $this->input->post('inspector_id', true);
            $start_date = $this->input->post('start_date', true);
            $end_date = $this->input->post('end_date', true);*/

            if($company_id!="" &&  is_numeric($company_id) &&  $inspector_id!="" && is_numeric($inspector_id))
            {
                $subq =  " AND t.inspector_id=".$inspector_id."";
                if($company_id!="")
                    $subq.=" AND t.company_id = ".$company_id."";

                if($start_date!="" && $end_date!="")
                    $subq.=" AND t.due_date>='".$start_date."'  AND t.due_date <='".$end_date."' ";

                $this->_data['data'] = $this->admin_model->get_task_list(false, $status, '',$subq);
                $this->load->view('admin/inspector/inspector_filter_listing_ajax', $this->_data);
            }else{
                echo "Access denied";
            }
        }else{
            echo "Access denied";
        }


    }


    function generateUUID() {
        if (function_exists('com_create_guid')) {
            return trim(com_create_guid(), '{}');
        } else {
            // Fallback to an alternative method
            return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                mt_rand(0, 0xffff),
                mt_rand(0, 0x0fff) | 0x4000,
                mt_rand(0, 0x3fff) | 0x8000,
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
            );
        }
    }

    function add_inspector()
    {



        if(is_granted()) {
            $this->_data['msg'] = "";
            $this->_data['response'] = "";

			if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {

		    
                    $first_name = (isset($_POST["first_name"]) && $_POST["first_name"]!="")?customSanitize(trim($this->input->post('first_name', true) ), true):"";
                    $email = (isset($_POST["email"]) && $_POST["email"]!="")?customSanitize(trim($this->input->post('email', true) )):"";
                    $employee_id = (isset($_POST["employee_id"]) && $_POST["employee_id"]!="" && is_numeric($_POST["employee_id"]))?customSanitize(trim($this->input->post('employee_id', true) )):"";
                    $contact_no = (isset($_POST["contact_no"]) && $_POST["contact_no"]!="" )?customSanitize(trim($this->input->post('contact_no', true) ), true):"";
                    $address = (isset($_POST["address"]) && $_POST["address"]!="" )?customSanitize(trim($this->input->post('address', true) ), true):"";
                    $username = (isset($_POST["username"]) && $_POST["username"]!="")?customSanitize(trim($this->input->post('username', true) ), true):"";
                    $password = (isset($_POST["password"]) && $_POST["password"]!="")?customSanitize(trim($this->input->post('password', true) )):"";
                    $job_id = (isset($_POST["job_id"]) && $_POST["job_id"]!="" && is_numeric($_POST["job_id"]))?customSanitize(trim($this->input->post('job_id', true) )):"";
                    $hos_id = (isset($_POST["hos_id"]) && $_POST["hos_id"]!="" && is_numeric($_POST["hos_id"]))?customSanitize(trim($this->input->post('hos_id', true) )):"";

					
                    if($first_name!="" && $username!="" && $password!="" && $job_id!="" && $email!="" && $employee_id!="" && $contact_no!="" &&  $hos_id!="")
                    {

                        if (strlen($password) < 12) {
                            $this->_data["response"] = "error";
                            $this->_data["msg"] = "The password must be 12 characters long.";
                            $this->_data['data'] = $_POST;
                        } else if (strtolower($password) == $password) {
                            $this->_data["response"] = "error";
                            $this->_data["msg"] = "The password must contain at least one upper case character";
                            $this->_data['data'] = $_POST;
                        } else if (strtoupper($password) == $password) {
                            $this->_data["response"] = "error";
                            $this->_data["msg"] = "The password must contain at least one lower case character";
                            $this->_data['data'] = $_POST;
                        }
                        else{

                            $picture = "";
                            $pictureFlag = true;
							/*
                            if (isset($_FILES['picture']['name']) && $_FILES['picture']['name'] != "" && $_FILES['picture']["size"] > 0) {

                                if($_FILES['picture']["size"]>0)
                                {
                                    $info = getimagesize($_FILES['picture']['tmp_name']);
                                    if(isset($info["mime"]) && (strtolower($info["mime"])=="image/jpeg" || strtolower($info["mime"])=="image/jpg" || strtolower($info["mime"])=="image/png"))
                                    {
                                        $allowed =  array('png','jpg' ,'jpeg');
                                        $filename = $_FILES['picture']['name'];
                                        $ext = pathinfo($filename, PATHINFO_EXTENSION);
                                        if(!in_array($ext,$allowed) ) {
                                            $pictureFlag = false;
                                        }
                                        else{
                                            $picture = $this->functions->uploadImage($_FILES['picture']);

                                        }
                                    }else{
                                        $pictureFlag = false;
                                    }
                                }else{
                                    $pictureFlag = false;
                                }

                            }
*/


                            if($pictureFlag){

                                $fieldArray = array("first_name" => $first_name ,
                                    "email" => $email, "job_id" => $job_id,
                                    "contact_no" => $contact_no, "address" => $address,
                                    "username" => $username, "password" => md5($password),
                                    "hos_id" => $hos_id, "employee_id" => $employee_id, "group_id"=>$this->_group_id
                                );

                                /*if($picture!="")
                                    $fieldArray["picture"]=$picture;*/

								$vms_response = $this->vms_model->addNewInspector($fieldArray);

                                if ($vms_response && isset($vms_response['response']) && $vms_response['response'] == "success") {
                                    $fieldArray['detail_id'] = $vms_response['InspectorDetailsID'];
                                    // $fieldArray['hos_id'] = $vms_response['HosId'];
                                    $fieldArray['employee_id'] = $vms_response['EmployeeID'];
                                    $fieldArray['uuid'] = $this->generateUUID();

                                    $user_id = $this->sql_model->insertRecord('inspectors', $fieldArray);

                                    if ($user_id) {

                                        if ($this->input->post("group_id", true) && count($this->input->post("group_id")) > 0) {
                                            if(isset($_POST["group_id"]) && is_array($_POST["group_id"]) && count($_POST["group_id"]) > 0)
                                            {
                                                $groups = $this->input->post('group_id', true); //$_POST["group_id"];
                                                foreach ($groups as $group_id) {
                                                    $this->sql_model->insertRecord('assigned_group', array('inspector_id' => $user_id, 'group_id' => $group_id));
                                                }
                                            }

                                        }


                                        if (isset($_POST["categories"]) && is_array($_POST["categories"]) && count($_POST["categories"]) > 0) {
                                            $categories = $this->input->post('categories', true); // $_POST["categories"];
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
                                } else if (isset($vms_response['description'])) {
                                    $this->_data['data'] = $_POST;
                                    //  $this->_data['assigned_groups'] =  $groups;
                                    $this->_data['msg'] = $vms_response['description'];
                                    $this->_data['response'] = "error";
                                } else {
                                    $this->_data['data'] = $_POST;
                                    //  $this->_data['assigned_groups'] =  $groups;
                                    $this->_data['msg'] = "VMS is down, please try later";
                                    $this->_data['response'] = "error";
                                }

                            }else{
                                $this->_data['msg'] = "The selected file is not valid, only jpg and png files are allowed.";
                                $this->_data['response'] = "error";
                                $this->_data['data'] = $_POST;
                            }

                        }
                    }else
                    {
                        $this->_data['msg'] = lang("label_mandatory_field");
                        $this->_data['response'] = "error";
                        $this->_data['data'] = $_POST;
                    }


            }




            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $colums = " id, group_name";
            if ($this->session->userdata("site_lang") == "arabic")
                $colums = " id, group_name_arabic as group_name";


            $this->_data['groups'] = $this->sql_model->get_table_colums('groups', $colums);
            $this->_data['jobs'] = $this->sql_model->get_table_colums('jobs', "*", " ORDER BY jobTitle ASC");
            $this->_data['categories'] = $this->sql_model->get_table_colums('company_types', "*", " WHERE group_id=".$this->_group_id."");
            $this->_data['hos_data'] = $this->sql_model->get_table_colums('inspection_hos', 'id, full_name', " WHERE group_id= ".$this->_group_id." ORDER BY full_name ASC");
            //$this->_data['group_id']= $group_id;
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/inspector/add_inspector', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
        else
        {
            $this->load->view('admin/404');
        }
    }

    function  edit($id='')
	{
        $this->_data['msg'] = "";
        $this->_data['response'] = "";

      if(is_granted()) {


              if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
              {
                  $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?customSanitize(trim($this->input->post('id', true) )):"";
                   $first_name = (isset($_POST["first_name"]) && $_POST["first_name"]!="")?customSanitize(trim($this->input->post('first_name', true) ), true):"";
                 $email = (isset($_POST["email"]) && $_POST["email"]!="")?customSanitize(trim($this->input->post('email', true) ), true):"";
                  $employee_id = (isset($_POST["employee_id"]) && $_POST["employee_id"]!="" && is_numeric($_POST["employee_id"]))?customSanitize(trim($this->input->post('employee_id', true) )):"";
                  $contact_no = (isset($_POST["contact_no"]) && $_POST["contact_no"]!="" )?customSanitize(trim($this->input->post('contact_no', true) ), true):"";
                  $address = (isset($_POST["address"]) && $_POST["address"]!="" )?customSanitize(trim($this->input->post('address', true) ), true):"";
                  $username = (isset($_POST["username"]) && $_POST["username"]!="")?customSanitize(trim($this->input->post('username', true) ), true):"";
                  $job_id = (isset($_POST["job_id"]) && $_POST["job_id"]!="" && is_numeric($_POST["job_id"]))?customSanitize(trim($this->input->post('job_id', true) )):"";
                  $hos_id = (isset($_POST["hos_id"]) && $_POST["hos_id"]!="" && is_numeric($_POST["hos_id"]))?customSanitize(trim($this->input->post('hos_id', true) )):"";

                  if($id!="" && $first_name!="" && $username!=""  && $job_id!="" && $email!="" && $employee_id!="" && $contact_no!=""  && $hos_id!="")
                  {
                      $pictureFlag= true;
                      $picture = "";
                      $id = $this->input->post('id', true);

                      $insData = $this->sql_model->get_table_colums("inspectors", "detail_id", " WHERE id= " . $id . "", true);
					  /*
                      if (isset($_FILES['picture']['name']) && $_FILES['picture']['name'] != "" && $_FILES['picture']["size"] > 0) {

                          if($_FILES['picture']["size"]>0)
                          {

                              $info = getimagesize($_FILES['picture']['tmp_name']);


                              if(isset($info["mime"]) && (strtolower($info["mime"])=="image/jpeg" || strtolower($info["mime"])=="image/jpg" || strtolower($info["mime"])=="image/png"))
                              {
                                  $allowed =  array('png','jpg' ,'jpeg');
                                  $filename = $_FILES['picture']['name'];
                                  $ext = pathinfo($filename, PATHINFO_EXTENSION);
                                  if(!in_array($ext,$allowed) ) {
                                      $pictureFlag = false;
                                  }
                                  else{
                                      $picture = $this->functions->uploadImage($_FILES['picture'], '/uploads/');
                                      //$this->imagethumb->image(FILE_SERVER_PATH . $picture, FILE_SERVER_PATH . '/thumbnail', 100, 100);
                                  }
                              }else{
                                  $pictureFlag = false;
                              }
                          }else{
                              $pictureFlag = false;
                          }

                      }
*/
                  if($pictureFlag){

                      $fieldArray = array("first_name" => $first_name ,
                          "email" => $email, "job_id" => $job_id,
                          "contact_no" => $contact_no, "address" => $address,
                          "username" => $username,
                          "hos_id" => $hos_id, "employee_id" => $employee_id, "group_id"=>$this->_group_id
                      );

                      if(isset($insData["detail_id"]) && $insData["detail_id"]!="" && is_numeric($insData["detail_id"]))
                      {
                          $fieldArray["detail_id"]=$insData["detail_id"];
                      }

                      /*if ($picture != ""){
                          $fieldArray["picture"] = $picture;
                      }*/


                      $vms_response = $this->vms_model->updateInspector($fieldArray);


                      if (isset($vms_response['response']) && $vms_response['response'] == "success") {
                          $fieldArray['detail_id'] = $vms_response['InspectorDetailsID'];
                          //$fieldArray['hos_id'] = $vms_response['HosId'];
                          $fieldArray['employee_id'] = $vms_response['EmployeeID'];

                          if ($this->sql_model->updateRecord('inspectors', $fieldArray, array('id' => $id))) {

                              $this->sql_model->deleteRecord('assigned_group', array('inspector_id' => $id));
                              $this->sql_model->deleteRecord('inspector_assigned_categories', array('inspectorID' => $id));

                              if (isset($_POST["group_id"]) && is_array($_POST["group_id"]) && count($_POST["group_id"]) > 0) {
                                  $groups = $this->input->post("group_id", true);
                                  foreach ($groups as $group_id) {
                                      $this->sql_model->insertRecord('assigned_group', array('inspector_id' => $id, 'group_id' => $group_id));

                                  }
                              }


                              if (isset($_POST["categories"]) && is_array($_POST["categories"]) &&  count($_POST["categories"]) > 0) {
                                  $categories = $this->input->post("categories", true);
                                  foreach ($categories as $categoryID) {
                                      $this->sql_model->insertRecord('inspector_assigned_categories', array('inspectorID' => $id, 'categoryID' => $categoryID));

                                  }
                              }


                              $this->_data['msg'] = lang("label_ins_updated");
                              $this->_data['response'] = "success";

                              $this->session->set_flashdata("success", "Inspector '" . $first_name . "' updated successfully");
                              redirect("/admin/inspector/edit/" . $id);

                          } else {
                              $this->_data['msg'] = "There is something wrong, try again";
                              $this->_data['response'] = "error";
                          }

                      } else if (isset($vms_response['description'])) {
                          $_POST['id'] = $id;
                          $this->_data['data'] = $_POST;
                          $this->_data['assigned_groups'] = $this->input->post("group_id", true);
                          $this->_data['msg'] = $vms_response['description'];
                          $this->_data['response'] = "error";
                      } else {
                          $_POST['id'] = $id;
                          $this->_data['data'] = $_POST;
                          $this->_data['assigned_groups'] = $this->input->post("group_id", true);
                          $this->_data['msg'] = "VMS is down, please try later";
                          $this->_data['response'] = "error";
                      }

                  }else{
                      $this->_data['msg'] = "The selected file is not valid, only jpg and png files are allowed.";
                      $this->_data['response'] = "error";
                      $this->_data['data'] = $_POST;
                  }

              }
            else
            {
              $this->_data['msg'] = "Mandatory fields are missing";
              $this->_data['response'] = "error";
              $this->_data['data'] = $_POST;
            }

              }

          if ($id != "" && is_numeric($id)) {
              $this->_data['data'] = $this->admin_model->get_details_by_id('inspectors', $id);

              $colums = " id, group_name";
              if ($this->session->userdata("site_lang") == "arabic")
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

              $this->_data['jobs'] = $this->sql_model->get_table_colums('jobs', "*", " ORDER BY jobTitle ASC");
              $this->_data['categories'] = $this->sql_model->get_table_colums('company_types', "*", " WHERE group_id=".$this->_group_id."");
              // $this->_data['departments'] = $this->sql_model->get_table_colums('departments');
              $this->_data['id'] = $id;

              $this->_data['hos_data'] = $this->sql_model->get_table_colums('inspection_hos', 'id, full_name', "  WHERE group_id= ".$this->_group_id." order by full_name ASC");

              $this->load->view('admin/header', $this->_data);
              $this->load->view('admin/inspector/edit_inspector', $this->_data);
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


    function details($id = '')
    {
        if($id!="" && is_numeric($id))
        {

            $insCond = "";
            if($this->_admin_profile["role"] =="hos")
            {
                $insCond = " AND  hos_id = ".$this->_admin_profile["admin_id"]."";
            }

            $data =  $this->sql_model->get_table_colums('inspectors', '*', " WHERE  id = ".$id." ".$insCond."", true);
            if(is_array($data) && count($data) > 0)
            {
                $this->_data['data'] = $data;
                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/inspector/details', $this->_data);
                $this->load->view('admin/footer', $this->_data);
            }else{
                $this->load->view("admin/404");
            }

        }else{
            $this->load->view("admin/404");
        }


    }


     /*group  Section*/

    function group()
    {


        if(is_granted())
        {
            $this->_data['data'] = $this->admin_model->get_table_colums('groups');
            if (count($this->_data['data']) > 0) {
                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/inspector/group_listing', $this->_data);
                $this->load->view('admin/footer', $this->_data);
            }
            else
            {
                $this->add_group();
            }
        }
        else
        {
            $this->load->view("admin/404");

        }
    }

    function  add_group()
    {
        if(is_granted()) {

            $this->_data['msg'] = "";
            $this->_data['response'] = "";

            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if ($this->input->post("group_name", true)) {
                    if ($this->input->post("group_name", true) == "") {
                        $this->_data['msg'] = lang("label_ins_groupname_required");
                        $this->_data['response'] = "error";
                        $this->_data['data'] = array("group_name"=>$this->input->post("group_name", true));
                    } else {

                        $group_name= (isset($_POST["group_name"]) && $_POST["group_name"]!="")?customSanitize($this->input->post("group_name", true)):"";
                       if($group_name!="")
                       {
                           $group_id = $this->sql_model->insertRecord('groups', array("group_name"=>$group_name));
                           if ($group_id) {

                               $this->_data['msg'] = lang("label_ins_group_added");
                               $this->_data['response'] = "success";

                               $this->session->set_flashdata("success", "Group '" . $this->input->post("group_name", true) . "' added successfully");
                               $this->session->set_flashdata("group_id", $group_id);
                               redirect("/admin/inspector/add_group");
                           } else {
                               $this->_data['msg'] = "There is something wrong, try again";
                               $this->_data['response'] = "error";
                           }

                       }else{
                           $this->_data['msg'] = lang("label_ins_groupname_required");
                           $this->_data['response'] = "error";
                           $this->_data['data'] = array("group_name"=>$this->input->post("group_name", true));

                       }

                    }
                }
            }



            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/inspector/add_group', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
        else
        {
            $this->load->view("admin/404");
        }
    }

    function add_new_inspector_group()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted()) {

                $group_name = (isset($_POST["group_name"]) && $_POST["group_name"]!="")?$this->input->post('group_name', true):"";
                if($group_name!="")
                {
                    $group_id = $this->sql_model->insertRecord('groups', array('group_name' => $group_name));
                    if ($group_id) {
                        if (is_granted()) {
                        } else {
                            return;
                        }

                        $this->_data['response'] = "success";
                        $this->_data['group_id'] = $group_id;
                    } else {
                        $this->_data['response'] = "error";
                    }
                }else{
                    $this->_data['response'] = "error";
                }

                $this->output($this->_data);
            }
            else
            {
                $this->load->view("admin/404");
            }
        }else{
            echo "Access denied";
        }

    }
    function  edit_group($id = '')
    {

        if(is_granted())
        {
            $this->_data['msg'] = "";
            $this->_data['response'] = "";


            if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
            {
                if ($this->input->post("group_name", true) && $this->input->post("id", true) && is_numeric($this->input->post("id", true))) {
                    if ($this->input->post("group_name", true) == "" || $this->input->post("id", true)  == "") {
                        $this->_data['msg'] = lang("label_ins_groupname_required");
                        $this->_data['response'] = "error";
                    } else {

                        $id = $this->input->post("id", true);

                        $group_name= (isset($_POST["group_name"]) && $_POST["group_name"]!="")?customSanitize($this->input->post("group_name", true)):"";


                        if ($this->sql_model->updateRecord('groups', array("group_name"=>$group_name), array('id' => $id))) {

                            $this->_data['msg'] = "Group updated successfully";
                            $this->_data['response'] = "success";

                            $this->session->set_flashdata("success", "Group '".$_POST['group_name']."' updated successfully");
                            redirect("/admin/inspector/edit_group/" . $id);
                        } else {
                            $this->_data['msg'] = "There is something wrong, try again";
                            $this->_data['response'] = "error";
                        }
                    }
                }

            }


            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['id'] = $id;
            $this->_data['data'] = $this->admin_model->get_details_by_id('groups', $id);

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/inspector/edit_group', $this->_data);
            $this->load->view('admin/footer', $this->_data);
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

       if(is_granted())
       {
           $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
           $this->_data['data'] = $this->admin_model->getInspectorAssignedGroups(array("group_id"=>$this->_group_id));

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


            if ($this->input->post("inspector_id", true) && is_array($_POST['group_id']) && count($_POST['group_id']) > 0) {

                if ($this->input->post("inspector_id", true) == "") {
                    $this->_data['msg'] = "Mandatory fields are missing";
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;
                } else {
                    $groups = $this->input->post("group_id", true) ;
                    $inspector_id = $this->input->post("inspector_id", true) ;

                    $success_flag = false;
                    foreach ($groups as $group_id) {
                        $assigned_data = $this->sql_model->get_table_colums('assigned_group', 'id', ' WHERE inspector_id=' . $inspector_id . ' and group_id=' . $group_id . '', true);


                        if (!isset($assigned_data['id'])) {
                            if ($this->sql_model->insertRecord('assigned_group', array('inspector_id' => $inspector_id, 'group_id' => $group_id))) {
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


                if (isset($_POST['id']) && is_numeric($_POST['id'])) {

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

                                if($inspectorID!="" && is_numeric($inspectorID))
                                {
                                    if ($this->sql_model->insertRecord('assigned_group', array('inspector_id' => $inspectorID, 'group_id' => $id))) {
                                        $success_flag = true;
                                    } else {
                                        $success_flag = false;
                                    }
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
                $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name', " WHERE group_id=".$this->_group_id."");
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
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $this->_data['response'] = "error";

            $shift_ids = customSanitize($this->input->post('shift_ids', true));
            $query = customSanitize($this->input->post('query', true));
            $id = "";

            if($this->input->post("id", true))
            {
                $id =  $this->input->post("id", true);
            }
            if($shift_ids!="")
            {
                $data = $this->admin_model->getInspectorsByShiftId($shift_ids, $this->_admin_profile["role"], $this->_admin_profile["admin_id"], $query, $id, $this->_group_id);

                if (is_array($data) && count($data) > 0) {
                    $this->_data['data'] = $data;
                    $this->_data['response'] = "success";
                }

            }


            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }

    function filterInspectorByShiftAndStatus()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $shift_ids = (isset($_POST["shift_ids"]))?customSanitize($this->input->post('shift_ids', true)):"";
            $status = (isset($_POST["status"]))?customSanitize($this->input->post('status', true)):"";
            $data = $this->admin_model->getInspectorsByShiftIdAndStatus($shift_ids, $status, $this->_admin_profile["role"], $this->_admin_profile["admin_id"]);

            if (is_array($data) && count($data) > 0) {
                $this->_data['data'] = $data;
                $this->_data['response'] = "success";
            } else {
                $this->_data['response'] = "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }

    function filterInspectorByDateRange()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $parameters = array();
            /*$status  = $this->input->post("status", true);
            $start_date  = $this->input->post("start_date", true);
            $end_date  = $this->input->post("end_date", true);*/

            $status = (isset($_POST["status"]) && $_POST["status"]!="")?$this->security->xss_clean($this->input->post('status', true)):"";
            $start_date = (isset($_POST["start_date"]) && $_POST["start_date"]!="")?$this->input->post('start_date'):"";
            $end_date = (isset($_POST["end_date"]) && $_POST["end_date"]!="")?$this->input->post('end_date'):"";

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

        }else{
            echo "Access denied";
        }


    }

    function validateEmployeeID()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $isAvailable =  true;
            $employee_id = (isset($_POST["employee_id"]) && $_POST["employee_id"]!="" && is_numeric($_POST["employee_id"]))?$this->input->post("employee_id", true):"";
            $subq = "";

            if($this->input->post("id", true) && $this->input->post("id", true)!="" && is_numeric($this->input->post("id", true))){
                $subq =  " AND id != ".$this->input->post("id", true);
            }

            if($employee_id!="")
            {
                $data = $this->sql_model->get_table_colums("inspectors", "id", " WHERE  employee_id = '".$employee_id."' ".$subq, true);
                if(is_array($data) && count($data)>0)
                {
                    $isAvailable = false;
                }
            }


            $this->output(array(  'valid' => $isAvailable));
        }else{
            echo "Access denied";
        }


    }

    function validateEmail()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $isAvailable =  true;
            $email_address = (isset($_POST["email"]) && $_POST["email"]!="")?customSanitize($this->input->post("email", true)):"";
            $subq = "";

            if(isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"])){
                $subq =  " AND id != ".$this->input->post("id");
            }

            if($email_address!="")
            {
                $data = $this->sql_model->get_table_colums("inspectors", "id", " WHERE  email = '".htmlentities($email_address, ENT_QUOTES)."' ".$subq, true);
                if(is_array($data) && count($data)>0)
                {
                    $isAvailable = false;
                }
            }


            $this->output(array(  'valid' => $isAvailable));
        }else{
            echo "Access denied";
        }



    }

    function validateUserName()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $isAvailable =  true;
            $username = (isset($_POST["username"]) && $_POST["username"]!="")?customSanitize($this->input->post("username", true)):"";
            $subq = "";

            if(isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"])){
                $subq =  " AND id != ".$this->input->post("id");
            }

            if($username!="")
            {
                $data = $this->sql_model->get_table_colums("inspectors", "id", " WHERE  username = '".htmlentities($username, ENT_QUOTES)."' ".$subq, true);
                if(is_array($data) && count($data)>0)
                {
                    $isAvailable = false;
                }
            }

            $this->output(array(  'valid' => $isAvailable));
        }else{
            echo "Access denied";
        }



    }

    function getInspectorActiveInActiveDuration()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["inspectorID"]) && $_POST["inspectorID"]!="")?$this->input->post("inspectorID", true):"";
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
        }else{
            echo "Access denied";
        }


    }

    function saveInactiveDuration()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $start_date = (isset($_POST["start"]) && $_POST["start"]!="" && validateDate($_POST["start"]))?$this->input->post("start", true):"";
            $end_date = (isset($_POST["end"]) && $_POST["end"]!="" && validateDate($_POST["end"]))?$this->input->post("end", true):"";
            $note = (isset($_POST["note"]) && $_POST["note"]!="")?customSanitize($this->input->post("note", true)):"";
           $inspectorID = (isset($_POST["inspectorID"]) && $_POST["inspectorID"]!="" && is_numeric($_POST["inspectorID"]))?$this->input->post("inspectorID"):"";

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
        }else{
            echo "Access denied";
        }

    }

    function checkForInspectorAvailability()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $inspectors = array();
            $inActiveIns = array();
            $start_date =  (isset($_POST["start_date"]) && $_POST["start_date"]!="" && validateDateTime($_POST["start_date"]))?explode(" ", $this->input->post("start_date", true)):"";
            $end_date = (isset($_POST["end_date"]) && $_POST["end_date"]!="" && validateDateTime($_POST["end_date"]))?explode(" ", $this->input->post("end_date", true)):"";
            $inspectorID = (isset($_POST["inspectorID"]) && $_POST["inspectorID"]!="" && is_numeric($_POST["inspectorID"]))?$this->input->post("inspectorID", true):"";
            $coinspectors = (isset($_POST["coinspectors"]) && $_POST["coinspectors"]!= "")?$this->input->post("coinspectors"):"";
            $areaID = "";
            $areaMsg = "";

            if(isset($_POST["areaID"]) && is_array($_POST["areaID"]) )
            {
                $areaID = implode(",", $this->input->post("areaID"));
            }



            if($inspectorID!="" && is_numeric($inspectorID) &&  isset($start_date[0]) && validateDate($start_date[0]) && isset($end_date[0]) && validateDate($end_date[0]))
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

                    if($areaID!=""){

                        $areaArray = array("areaID"=>$areaID, "inspectorID"=>$ID, "start_date"=>$start_date[0], "end_date"=> $end_date[0]);
                        $assignedAreaTask = $this->admin_model->checkIfAreaIsAssignedToInspector($areaArray);


                        if(is_array($assignedAreaTask) && $assignedAreaTask["count"] >0)
                        {
                            $inspectorData =  $this->sql_model->get_table_colums("inspectors","first_name", " WHERE id = ".$ID."", true);
                            $areaMsg.= ($areaMsg!="") ?"<br> Area is already assigned to ".$inspectorData["first_name"]." from ".$start_date[0]." to ".$end_date[0]:" Area is already assigned to ".$inspectorData["first_name"]." from ".$start_date[0]." to ".$end_date[0];
                        }



                    }

                }

                if($areaMsg!="")
                {
                    $this->_data["area_response"] =  "success";
                    $this->_data["area_msg"] = $areaMsg;
                }else{
                    $this->_data["area_response"] =  "error";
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
        }else{
            echo "Access denied";
        }


    }

    function getCoInspectorsByShift()
    {
        //print_r($_POST);
    }


    /** Group section end*/


    /** Assigned group section end*/

    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

