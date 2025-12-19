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

class Dst_task extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;


    public function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'task');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/dst_model');
        $this->load->model('admin/epermit_model');
        $this->load->model('admin/zone_model');
        $this->load->library("pagination");
        $this->load->helper("url");
        $this->load->library('email');

        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;


        if( $this->_admin_profile['admin_profile']["role"]!="dst")die("You are not allowed, Please contact with IT department for Group");

    }


    function index()
    {
        $this->listing();
    }


    function listing($status='')
    {
        if($status=="")
            $status = "general";

        $type = "general";
        $countParameters  = array("inspector"=>"", "company"=>"", "category"=>$this->_admin_profile["CategoryID"], "task_assignment"=>"", "task_status"=>"", "license_no"=>"","date"=>"", "sync_with_vms"=>1 , "admin_id"=> $this->_admin_profile["admin_id"], "role"=>$this->_admin_profile["role"]);

        $parameters = array("role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "task_status"=>"");
        $config = array();
        $config["base_url"] = base_url() . "admin/dst_task/listingAjax/";

        $whereClase =  "!";

        if($status!="general")
        {
            $whereClase =  "";
            $countParameters['task_status'] = $status;
        }else{
            $status = "completed";
        }






         $total_records = $this->dst_model->countFilterTasksForDST('general', $countParameters);



        //$this->admin_model->countTaskRecord($status,  $this->_admin_profile["role"], $this->_admin_profile["admin_id"], $whereClase);

        $config["total_rows"] = $total_records;
        $config["per_page"] = 20;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();

        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['categories'] = $this->sql_model->get_table_colums('company_types', "*");
        //$this->_data['companies'] = $this->sql_model->get_table_colums('companies', 'id, company_name');

        $this->_data["role"] = "admin";
        $insCond = "";



        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;



        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', "id, concat('(', employee_id, ') ', first_name) first_name, last_name", $insCond." order by first_name ASC");


        $status_flag = false;
        $this->_data["data"] =  $this->dst_model->filterTasksForDST($type, $countParameters,$page, $config["per_page"] );

        $this->_data['activity_codes'] = $this->sql_model->get_table_colums('activity_codes',"*", " WHERE ID < 18");



        $this->_data['classifications'] =  $this->admin_model->get_table_colums('hotel_classifications', " DISTINCT  classification", "order by classification asc");

        $this->_data['status'] = "general";
        $this->_data['active_status'] = $status;
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/dst/tasks/inspector_task_list', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function listingAjax()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $type = $this->input->post("type");
            $syn_with_vms = $this->input->post("syn_with_vms");

            if(isset($_POST['formdata'])){

                parse_str(str_replace(";", "", $_POST['formdata']), $parameters);
                // $parameters["task_status"] = str_replace(";", "", $parameters["task;_status"]);

                //check if zone is selected


                $parameters["category"]=$this->_admin_profile["CategoryID"];

                $parameters["company"]= (isset( $parameters["company"]) &&  $parameters["company"]!="" && is_numeric( $parameters["company"]))? $parameters["company"]:"";
                $parameters["category"]= (isset( $parameters["category"]) &&  $parameters["category"]!="" && is_numeric( $parameters["category"]))? $parameters["category"]:"";
                $parameters["reference_no"]= (isset( $parameters["reference_no"]) &&  $parameters["reference_no"]!="")? customSanitize($parameters["reference_no"]):"";
                $parameters["subvenueID"]= (isset( $parameters["subvenueID"]) &&  $parameters["subvenueID"]!="" && is_numeric( $parameters["subvenueID"]))? $parameters["subvenueID"]:"";
                $parameters["zone_id"]= (isset( $parameters["zone_id"]) &&  $parameters["zone_id"]!="" && is_numeric( $parameters["zone_id"]))? $parameters["zone_id"]:"";
                $parameters["area_id"]= (isset( $parameters["area_id"]) &&  $parameters["area_id"]!="" && is_numeric( $parameters["area_id"]))? $parameters["area_id"]:"";
                $parameters["driverID"]= (isset( $parameters["driverID"]) &&  $parameters["driverID"]!="" && is_numeric( $parameters["driverID"]))? $parameters["driverID"]:"";
                $parameters["license_no"]= (isset( $parameters["license_no"]) &&  $parameters["license_no"]!="" )? customSanitize($parameters["license_no"]):"";
                $parameters["activityCodeID"]= (isset( $parameters["activityCodeID"]) &&  $parameters["activityCodeID"]!="" )? customSanitize($parameters["activityCodeID"]):"";



                if(isset($parameters["task_type"]) && $parameters["task_type"]=="zone_task"  && !isset($parameters["zoneAssignmentID"])){

                    $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

                    $zoneFields = array("type"=>$type, "zone_id"=>$parameters["zone_id"], "page"=>$page);

                    if(isset($parameters["inspector"]) && is_array($parameters["inspector"]) && count($parameters["inspector"]) >0)
                    {
                        $zoneFields["inspectorID"] = implode(",", $parameters["inspector"]);
                    }
                    $this->getAssignedZoneListing($zoneFields);

                }else{

                    if(isset($parameters["inspector"]) && is_array($parameters["inspector"]) && count($parameters["inspector"])>0){
                        $parameters["inspector"] = implode(",", $parameters["inspector"]);
                    }

                    $this->_data['status'] = "general";
                    $parameters["date"]  = "";
                    if($parameters["start_date"]!="" && $parameters["end_date"]!="")
                    {
                        $parameters["date"] = $parameters["start_date"].",".$parameters["end_date"];
                    }
                    unset($parameters["start_date"]);
                    unset($parameters["end_date"]);

                    if ($type == "general" && $parameters['task_status'] != "") {
                        $this->_data['status'] = $parameters['task_status'];
                    } else if ($type == "completed") {
                        $parameters["task_status"] = "completed";
                        $this->_data["status"] = "completed";
                    }

                    $parameters["sync_with_vms"] =  $syn_with_vms;
                    $parameters["role"] =  $this->_admin_profile["role"];
                    $parameters["admin_id"] =  $this->_admin_profile["admin_id"];
                    $parameters["group_id"] = $this->_group_id;

                    if(isset($parameters["task_type"]) && $parameters["task_type"] == "subvenue"){
                        $parameters["is_subvenue_task"] = 1;
                    }

                    if(isset($parameters["task_type"]) && $parameters["task_type"] == "permit"){
                        $parameters["include_epermit"] = 1;
                    }

                    if(isset($parameters["task_type"]) && $parameters["task_type"] == "license"){
                        $parameters["only_license_tasks"] = 1;
                    }

                    if(isset($parameters["task_type"]) && $parameters["task_type"] == "individual_driver"){
                        $parameters["freelance_driver_chk"] = 1;
                    }

                    if(isset($parameters["freelance_driver_chk"]) && $parameters["freelance_driver_chk"]==1) {
                        $total_records = $this->admin_model->countFilterTasksFreelanceDriver($type, $parameters);
                    }
                    else{
                        $total_records = $this->dst_model->countFilterTasksForDST($type, $parameters);
                    }

                    // $total_records = $this->admin_model->countFilterTasks($type, $parameters);
                    $config = array();
                    $config["base_url"] = base_url() . "admin/dst_task/listingAjax/";

                    $config["total_rows"] = $total_records;
                    $config["per_page"] = PER_PAGE;
                    $config["uri_segment"] = 4;
                    $this->pagination->initialize($config);
                    $this->_data['links'] = $this->pagination->create_links();
                    $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
                    $this->_data["start_no"] =  ($page+1);
                    $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                    $this->_data["total_no"] =$total_records;

                    if(isset($parameters["freelance_driver_chk"]) && $parameters["freelance_driver_chk"]==1)
                    {
                        $this->_data["freelance_driver_chk"] = 1;
                        $this->_data["data"] =  $this->admin_model->filterTasksFreelanceDriver($type, $parameters,$page, $config["per_page"]);

                    }else{
                        $this->_data["data"] =  $this->dst_model->filterTasksForDST($type, $parameters,$page, $config["per_page"]);
                    }

                    // $this->_data["data"] =  $this->admin_model->filterTasks($type, $parameters,$page, $config["per_page"]);

                    $this->load->view('admin/dst/tasks/inspector_task_list_ajax_listing', $this->_data);

                }

            }else{
                echo "Access denied";
            }

        }else{
            echo "Access denied";
        }


    }


    function filterTask()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(isset($_POST['formdata'])){

                $type = $this->input->post("type");
                $syn_with_vms = (isset($_POST["syn_with_vms"]) && $_POST["syn_with_vms"]!="")?$this->input->post("syn_with_vms"):1;

                parse_str(str_replace(";", "", $_POST['formdata']), $parameters);

                $parameters["category"]=$this->_admin_profile["CategoryID"];
                $taskTypesArray = array("license", "permit", "subvenue", "pool", "area_task", "zone_task", "individual_driver");
                $taskStatusArray = array("started", "notstarted", "on_way", "waiting_for_audit");


                if(isset($parameters["task_type"] ) && $parameters["task_type"]!="" && !in_array($parameters["task_type"], $taskTypesArray))
                {
                    $parameters["task_type"] ="";
                }

                if(isset($parameters["task_status"] ) && $parameters["task_status"]!="" && !in_array($parameters["task_status"], $taskStatusArray))
                {
                    $parameters["task_status"] ="";
                }


                $parameters["company"]= (isset( $parameters["company"]) &&  $parameters["company"]!="" && is_numeric( $parameters["company"]))? $parameters["company"]:"";
                $parameters["category"]= (isset( $parameters["category"]) &&  $parameters["category"]!="" && is_numeric( $parameters["category"]))? $parameters["category"]:"";
                $parameters["reference_no"]= (isset( $parameters["reference_no"]) &&  $parameters["reference_no"]!="")? customSanitize($parameters["reference_no"]):"";
                $parameters["subvenueID"]= (isset( $parameters["subvenueID"]) &&  $parameters["subvenueID"]!="" && is_numeric( $parameters["subvenueID"]))? $parameters["subvenueID"]:"";
                $parameters["zone_id"]= (isset( $parameters["zone_id"]) &&  $parameters["zone_id"]!="" && is_numeric( $parameters["zone_id"]))? $parameters["zone_id"]:"";
                $parameters["area_id"]= (isset( $parameters["area_id"]) &&  $parameters["area_id"]!="" && is_numeric( $parameters["area_id"]))? $parameters["area_id"]:"";
                $parameters["driverID"]= (isset( $parameters["driverID"]) &&  $parameters["driverID"]!="" && is_numeric( $parameters["driverID"]))? $parameters["driverID"]:"";
                $parameters["license_no"]= (isset( $parameters["license_no"]) &&  $parameters["license_no"]!="" )? customSanitize($parameters["license_no"]):"";
                $parameters["activityCodeID"]= (isset( $parameters["activityCodeID"]) &&  $parameters["activityCodeID"]!="" )? customSanitize($parameters["activityCodeID"]):"";

                //check if zone is selected

                if(isset($parameters["task_type"]) && $parameters["task_type"]=="zone_task"  && !isset($parameters["zoneAssignmentID"])){

                    $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

                    $zoneFields = array("type"=>$type, "zone_id"=>$parameters["zone_id"], "page"=>$page);

                    if(isset($parameters["inspector"]) && is_array($parameters["inspector"]) && count($parameters["inspector"]) >0)
                    {
                        $zoneFields["inspectorID"] = implode(",", $parameters["inspector"]);
                    }
                    $this->getAssignedZoneListing($zoneFields);

                }else{

                    //$parameters["task_status"] = str_replace(";", "", $parameters["task;_status"]);
                    if(isset($parameters["inspector"]) && is_array($parameters["inspector"]) && count($parameters["inspector"])>0){
                        $parameters["inspector"] = implode(",", customSanitize($parameters["inspector"]));
                    }

                    $this->_data['status'] = "general";
                    $parameters["date"]  = "";
                    if($parameters["start_date"]!="" && $parameters["end_date"]!="" )
                    {
                        $parameters["date"] = customSanitize($parameters["start_date"]).",".customSanitize($parameters["end_date"]);
                    }
                    unset($parameters["start_date"]);
                    unset($parameters["end_date"]);

                    if ($type == "general" && $parameters['task_status'] != "") {
                        $this->_data['status'] = $parameters['task_status'];
                    } else if ($type == "completed") {
                        $parameters["task_status"] = "completed";
                        $this->_data["status"] = "completed";
                    }

                    $parameters["sync_with_vms"] =  $syn_with_vms;
                    $parameters["role"] =  $this->_admin_profile["role"];
                    $parameters["admin_id"] =  $this->_admin_profile["admin_id"];
                    $parameters["group_id"] = $this->_group_id;


                    if(isset($parameters["task_type"]) && $parameters["task_type"] == "permit"){
                        $parameters["include_epermit"] = 1;
                    }

                    if(isset($parameters["task_type"]) && $parameters["task_type"] == "subvenue"){
                        $parameters["is_subvenue_task"] = 1;
                    }

                    if(isset($parameters["task_type"]) && $parameters["task_type"] == "license"){
                        $parameters["only_license_tasks"] = 1;
                    }

                    if(isset($parameters["task_type"]) && $parameters["task_type"] == "individual_driver"){
                        $parameters["freelance_driver_chk"] = 1;
                    }

                    if(isset($parameters["license_no"]) && $parameters["license_no"]!="" && !is_numeric($parameters["license_no"]))
                    {
                        $parameters["license_no"]= "";
                    }


                    if(isset($parameters["freelance_driver_chk"]) && $parameters["freelance_driver_chk"]==1) {
                        $total_records = $this->admin_model->countFilterTasksFreelanceDriver($type, $parameters);
                    }
                    else{
                        $total_records = $this->dst_model->countFilterTasksForDST($type, $parameters);

                    }




                    $config = array();
                    $config["base_url"] = base_url() . "admin/dst_task/listingAjax/";

                    $config["total_rows"] = $total_records;
                    $config["per_page"] = PER_PAGE;
                    $config["uri_segment"] = 4;
                    $this->pagination->initialize($config);
                    $this->_data['links'] = $this->pagination->create_links();

                    $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;



                    $this->_data["start_no"] =  ($page+1);
                    $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                    $this->_data["total_no"] =$total_records;



                    if(isset($parameters["freelance_driver_chk"]) && $parameters["freelance_driver_chk"]==1)
                    {
                        $this->_data["freelance_driver_chk"] = 1;
                        $this->_data["data"] =  $this->dst_model->filterTasksFreelanceDriver($type, $parameters,$page, $config["per_page"]);


                    }else{
                        $this->_data["data"] =  $this->dst_model->filterTasksForDST($type, $parameters,$page, $config["per_page"]);

                    }


                    $this->load->view('admin/dst/tasks/inspector_task_list_ajax_listing', $this->_data);

                }


            }else{
                echo "Access denied!";
            }
        }else{
            echo "Access denied";
        }


    }

    function results($complete_result='')
    {

        $config = array();
        $config["base_url"] = base_url() . "admin/dst_task/listingAjax/";
        $this->_data["selectedInspector"] = "";
        $this->_data["selectedDate"] = "";

        // $whereClase =  " WHERE task_status = 'completed'";

        $parameters = array("task_status"=>"completed" , "category"=>$this->_admin_profile["CategoryID"],   "sync_with_vms"=>1, "complete_result"=>$complete_result);

        if(isset($_GET["date"]) && $_GET["date"]!="" &&  $this->validateDate($_GET["date"]))
        {
            $parameters["date"] = $this->input->get("date", true).",".$this->input->get("date", true);
            $this->_data["selectedDate"]  = $this->input->get("date", true);
        }

        if(isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="" && is_numeric($_GET["inspectorID"]))
        {
            $parameters["inspector"] = $this->input->get("inspectorID", true);
            $this->_data["selectedInspector"]  = $parameters["inspector"] ;
        }


        $total_records =  $this->dst_model->countFilterTasksForDST('completed', $parameters);
        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();

        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data["data"] =  $this->dst_model->filterTasksForDST('completed', $parameters, $page, $config["per_page"]);



        //$this->_data['data'] =  $this->_data['data'] = $this->admin_model->get_task_list(true);


        $this->_data['status'] = "completed";

        $this->_data['activity_codes'] = $this->sql_model->get_table_colums('activity_codes',"*", " WHERE ID < 18");



        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', "id, concat('(', employee_id, ') ', first_name) first_name, last_name"," order by first_name asc");

        $this->_data['classifications'] =  $this->admin_model->get_table_colums('hotel_classifications', " DISTINCT  classification", "order by classification asc ");
        $this->_data['classification_categories'] =  $this->admin_model->get_table_colums('classification_categories', "*", " where categoryID=".$this->_admin_profile["CategoryID"]."");



        $this->_data["role"] = "admin";
        $this->_data['active_status'] = (isset($complete_result) && $complete_result!="")?$complete_result:'general';
        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;



        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/dst/tasks/inspector_task_list', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }


    function validateDate($date="")
    {


        if (preg_match("/^[0-9]{4}-(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])$/",$date)) {
            return true;
        } else {
            return false;
        }

    }

    function unlicensed($status='')
    {

        $config = array();
        $config["base_url"] = base_url() . "admin/task/listingAjax/";


        $parameters = array("sync_with_vms"=>0, "task_status"=>"completed", "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "group_id"=>$this->_group_id);


        $total_records =  $this->admin_model->countFilterTasks('completed', $parameters);
        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();

        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['categories'] = $this->sql_model->get_table_colums('company_types');
        //$this->_data['companies'] = $this->sql_model->get_table_colums('companies', 'id, company_name', " WHERE sync_with_vms = 0");

        $insCond = "";
        if($this->_admin_profile["role"] =="hos")
        {
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]."";
        }

        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name', $insCond." order by first_name asc");
        $this->_data['activity_codes'] = $this->sql_model->get_table_colums('activity_codes');
        $status_flag = false;
        $this->_data["data"] =  $this->admin_model->filterTasks("completed", $parameters, $page, $config["per_page"] );


        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;


        $this->_data['status'] = "completed";
        $this->_data['active_status'] = $status;
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/questions/inspector_task_list_unlicensed', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }



    function searchTaskByCompanyLicenseNo()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $query= (isset($_POST["query"]) && $_POST["query"]!="")?$this->convert($this->input->post('query')):"";

            $type = $this->input->post('type');
            $this->_data['status'] = $type;
            $completed_flag =  false;
            if($type=="completed")
                $completed_flag = true;
            $this->_data['data'] = $this->admin_model->get_task_list($completed_flag, '', '' , " AND c.license_info LIKE '%".$query."%'");
            $this->load->view('admin/questions/inspector_task_list_ajax', $this->_data);
        }else{
            echo "Access denied";
        }

    }

    function getTaskResultDetails()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $this->_data["is_dst"]="yes";
            $task_id = (isset($_POST["task_id"]) && $_POST["task_id"]!="")?$this->input->post('task_id'):"";
            //$list_id = $this->input->post('list_id');

            if($task_id!="")
            {
                $data = $this->dst_model->getTaskResultDetailsForDST($task_id);
                if(is_array($data) && count($data)>0)
                {
                    $this->_data['task'] = $data;
                    $this->_data["email_flag"] =  $this->sql_model->get_table_colums("sent_emails_record","emailStatus", " WHERE taskID=".$task_id."", true);
                    $this->load->view('admin/dst/tasks/individual_task_result', $this->_data);
                }
                else
                {
                    $this->load->view('admin/404', $this->_data);
                }
            }else
            {
                $this->load->view('admin/404', $this->_data);
            }

        }else
        {
            echo "Access denied";

        }
    }
    private function convert($string) {
        $persian = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
        $num = range(0, 9);
        return str_replace($persian, $num, $string);
    }


    function result_details($list_id='', $task_id='')
    {
        if($list_id!="" && $task_id!="" && is_numeric($list_id)  && is_numeric($task_id))
        {
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $data = $this->admin_model->get_list_questions($list_id, $task_id);
            $classification_flag="";
            $selectedPage = "admin/questions/list_result_questions";
            if(isset($data["is_classification_list"]) && $data["is_classification_list"]=="yes")
            {
                $selectedPage = "admin/questions/list_classification_result_questions";
                $classification_flag=$data["is_classification_list"];
                $this->_data["is_classification_list"]="yes";
                unset($data["is_classification_list"]);

                $this->_data["classification_categories"] = $this->sql_model->get_table_colums("classification_categories");

            }
            $this->_data['data']=$data;
            $result= array();
            if($classification_flag=="yes")
            {
                foreach ($this->_data['data'] as $question)
                {
                    if(isset($question["classification_category_id"]) && is_numeric($question["classification_category_id"]) && $question["classification_category_id"] >0)
                    {
                        $result[$question["classification_category_id"]][] = $question;
                    }
                }
                $this->_data['data']= $result;
            }



            $this->_data['list_data'] = $this->admin_model->get_details_by_id('questionnaire_list', $list_id);
            $this->_data['task_info'] = $this->sql_model->get_table_colums('tasks', 'task_duration, inspection_type', ' WHERE id='.$task_id.'', true);

            //list_classification_result_questions.php

            $this->load->view('admin/header', $this->_data);
            $this->load->view($selectedPage, $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }
        else
        {
            echo "Access denied";

        }

    }


    function get_group_by_company_id()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $company_id = $this->input->post('company_id');
            $data = $this->sql_model->get_table_colums('companies', "ig_id", " WHERE id=" . $company_id . "", true);
            if (is_array($data) && count($data) > 0) {
                $group_data  = $this->sql_model->get_table_colums('groups', "*", " WHERE id=" . $data['ig_id'] . "", true);
                $this->_data['data'] = $group_data;
                $this->_data['response'] = "success";
            } else {
                $this->_data['response'] = 'error';
            }

            $this->output($this->_data);

        }else{
            echo "Access denied";
        }

    }


    function get_list_by_category_id()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $category_id = (isset($_POST["category_id"]) && $_POST["category_id"]!="" && is_numeric($_POST["category_id"]))?$this->input->post('category_id'):"";

            if($category_id!="")
            {
                $qlist = $this->sql_model->get_table_colums('questionnaire_list', "*", " WHERE category_id=" . $category_id . "");
                $companies = $this->admin_model->getCompaniesByCategory($category_id);
                if (is_array($qlist) && count($qlist) > 0) {
                    $this->_data['data'] = array('qlist'=>$qlist, 'companies'=>$companies);
                    $this->_data['response'] = "success";
                } else {
                    $this->_data['response'] = 'error';
                }
            }else{
                $this->_data['response'] = 'error';
            }


            $this->output($this->_data);

        }else
        {
            echo "Access denied";
        }

    }

    function get_inspector_by_group_id()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $group_id = (isset($_POST["group_id"]) && $_POST["group_id"]!="" &&  is_numeric($_POST["group_id"]))?$this->input->post('group_id'):"";
            if($group_id!="")
            {
                $data = $this->admin_model->get_inspectors_by_group($group_id);
                if (is_array($data) && count($data) > 0) {
                    $this->_data['data'] = $data;
                    $this->_data['response'] = "success";
                } else {
                    $this->_data['response'] = 'error';
                }
            }else{
                $this->_data['response'] = 'error';
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }


    function searchCompanyByName()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(isset($_POST["query"]) && $_POST["query"]!="")
            {
                $query =  customSanitize($this->security->xss_clean($this->input->post('query', true)));
                $data= $this->sql_model->get_searched_companies(array("query"=>$query, "site_lang"=>$this->_data['site_lang']));
                if(is_array($data) && count($data)>0)
                {
                    $this->_data["response"] = "success";
                    $this->_data["data"] =  $data;
                }
                else
                {
                    $this->_data["response"] = "error";
                }


            }else{

                $data= $this->sql_model->get_searched_companies(array("query"=>"", "site_lang"=>$this->_data['site_lang']));
                if(is_array($data) && count($data)>0)
                {
                    $this->_data["response"] = "success";
                    $this->_data["data"] =  $data;
                }
                else
                {
                    $this->_data["response"] = "error";
                }
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }



    }


    public function exportTaskResult(){

        $this->lang->load('task');
        $parameters = array();

        $type = $this->input->post("type");
        $syn_with_vms = (isset($_POST["syn_with_vms"]) && $_POST["syn_with_vms"]!="")?$this->input->post("syn_with_vms"):1;

        $parameters = $_POST;

        $parameters["category"]=$this->_admin_profile["CategoryID"];
        $taskTypesArray = array("license", "permit", "subvenue", "pool", "area_task", "zone_task", "individual_driver");
        $taskStatusArray = array("started", "notstarted", "on_way", "waiting_for_audit");


        if(isset($parameters["task_type"] ) && $parameters["task_type"]!="" && !in_array($parameters["task_type"], $taskTypesArray))
        {
            $parameters["task_type"] ="";
        }

        if(isset($parameters["task_status"] ) && $parameters["task_status"]!="" && !in_array($parameters["task_status"], $taskStatusArray))
        {
            $parameters["task_status"] ="";
        }


        $parameters["company"]= (isset( $parameters["company"]) &&  $parameters["company"]!="" && is_numeric( $parameters["company"]))? $parameters["company"]:"";
        $parameters["category"]= (isset( $parameters["category"]) &&  $parameters["category"]!="" && is_numeric( $parameters["category"]))? $parameters["category"]:"";
        $parameters["reference_no"]= (isset( $parameters["reference_no"]) &&  $parameters["reference_no"]!="")? customSanitize($parameters["reference_no"]):"";
        $parameters["subvenueID"]= (isset( $parameters["subvenueID"]) &&  $parameters["subvenueID"]!="" && is_numeric( $parameters["subvenueID"]))? $parameters["subvenueID"]:"";
        $parameters["zone_id"]= (isset( $parameters["zone_id"]) &&  $parameters["zone_id"]!="" && is_numeric( $parameters["zone_id"]))? $parameters["zone_id"]:"";
        $parameters["area_id"]= (isset( $parameters["area_id"]) &&  $parameters["area_id"]!="" && is_numeric( $parameters["area_id"]))? $parameters["area_id"]:"";
        $parameters["driverID"]= (isset( $parameters["driverID"]) &&  $parameters["driverID"]!="" && is_numeric( $parameters["driverID"]))? $parameters["driverID"]:"";
        $parameters["license_no"]= (isset( $parameters["license_no"]) &&  $parameters["license_no"]!="" )? customSanitize($parameters["license_no"]):"";
        $parameters["activityCodeID"]= (isset( $parameters["activityCodeID"]) &&  $parameters["activityCodeID"]!="" )? customSanitize($parameters["activityCodeID"]):"";
        $parameters["task_assignment"]= (isset( $parameters["task_assignment"]) &&  $parameters["task_assignment"]!="" )? customSanitize($parameters["task_assignment"]):"";
        $parameters["complete_result"]= (isset( $parameters["complete_result"]) &&  $parameters["complete_result"]!="" )? customSanitize($parameters["complete_result"]):"";
        $parameters["reference_no"]= (isset( $parameters["reference_no"]) &&  $parameters["reference_no"]!="" )? customSanitize($parameters["reference_no"]):"";
        $parameters["task_status"]= (isset( $parameters["task_status"]) &&  $parameters["task_status"]!="" )? customSanitize($parameters["task_status"]):"";

        //check if zone is selected

        if(isset($parameters["task_type"]) && $parameters["task_type"]=="zone_task"  && !isset($parameters["zoneAssignmentID"])){

            $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

            $zoneFields = array("type"=>$type, "zone_id"=>$parameters["zone_id"], "page"=>$page);

            if(isset($parameters["inspector"]) && is_array($parameters["inspector"]) && count($parameters["inspector"]) >0)
            {
                $zoneFields["inspectorID"] = implode(",", $parameters["inspector"]);
            }
            $this->getAssignedZoneListing($zoneFields);

        }else {

            //$parameters["task_status"] = str_replace(";", "", $parameters["task;_status"]);
            if (isset($parameters["inspector"]) && is_array($parameters["inspector"]) && count($parameters["inspector"]) > 0) {
                $parameters["inspector"] = implode(",", customSanitize($parameters["inspector"]));
            }

            $this->_data['status'] = "general";
            $parameters["date"] = "";
            if ($parameters["start_date"] != "" && $parameters["end_date"] != "") {
                $parameters["date"] = customSanitize($parameters["start_date"]) . "," . customSanitize($parameters["end_date"]);
            }
            unset($parameters["start_date"]);
            unset($parameters["end_date"]);

            if ($type == "general" && $parameters['task_status'] != "") {
                $this->_data['status'] = $parameters['task_status'];
            } else if ($type == "completed") {
                $parameters["task_status"] = "completed";
                $this->_data["status"] = "completed";
            }

            $parameters["sync_with_vms"] = $syn_with_vms;
            $parameters["role"] = $this->_admin_profile["role"];
            $parameters["admin_id"] = $this->_admin_profile["admin_id"];
            $parameters["group_id"] = $this->_group_id;


            if (isset($parameters["task_type"]) && $parameters["task_type"] == "permit") {
                $parameters["include_epermit"] = 1;
            }

            if (isset($parameters["task_type"]) && $parameters["task_type"] == "subvenue") {
                $parameters["is_subvenue_task"] = 1;
            }

            if (isset($parameters["task_type"]) && $parameters["task_type"] == "license") {
                $parameters["only_license_tasks"] = 1;
            }

            if (isset($parameters["task_type"]) && $parameters["task_type"] == "individual_driver") {
                $parameters["freelance_driver_chk"] = 1;
            }

            if (isset($parameters["license_no"]) && $parameters["license_no"] != "" && !is_numeric($parameters["license_no"])) {
                $parameters["license_no"] = "";
            }
            $pageNmber = 0;
            $limit  = "";

            $parameters["nopagination"]= "yes";
           $data  =  $this->dst_model->filterTasksForDST($type, $parameters,$pageNmber, $limit);


            header('Content-Type: text/html; charset=utf-8');
            require_once(APPPATH . 'libraries/PHPExcel.php');

            $heading =array(lang("label_vms_reference_no"), lang("label_t_cat"), lang("label_t_ins_name"),  lang("label_t_company"), lang("label_t_license_no"), lang("company_rating"),
                lang("label_t_priority"), lang("label_t_due_date"), lang("label_t_completed_date"),  lang("label_t_status"), lang("label_t_violation"), lang("label_t_warning")
                );
            $sheetTitle = lang("label_t_heading");


            $objPHPExcel = new PHPExcel();


            $objPHPExcel->getActiveSheet()->setTitle($sheetTitle);
            //Loop Heading
            $rowNumberH = 1;

            $colH = 'A';




            foreach($heading as $h){
                $objPHPExcel->getActiveSheet()->setCellValue($colH.$rowNumberH,$h);
                $colH++;
            }


            $maxrow= (count($data)+1);
            $row = 2;
            $no = 1;


            if(isset($data) && is_array($data)) {
                foreach ($data as $k => $value) {
                    $task_status = $value['task_status'];
                    $color_class = "";
                    if ($value['task_status'] == 'completed') {

                        if (isset($value['violations']) && is_array($value["violations"]) && count($value["violations"]) > 0) {
                            $color_class = "violation_class";
                            $task_status = lang('label_unmet');
                        } else if (isset($value['warnings']) && is_array($value['warnings']) && count($value['warnings']) > 0) {
                            $color_class = "warning_class";
                            $task_status = lang('label_t_warning');
                        } else {
                            $task_status = lang('label_met');
                        }
                    } else if ($value["waiting_for_audit"] == 1 && $value["task_status"] == "notstarted") {
                        $task_status = lang('label_t_w_audit');
                    } else if ($value['task_status'] == "on_way") {
                        $task_status = lang('label_t_on_way');
                    } else if ($value['task_status'] == "notstarted") {
                        $task_status = lang('label_t_not_started');
                    } else if ($value['task_status'] == "unfinished") {
                        $task_status = lang('label_t_incomplete');
                    }

                    $priority = "";
                    if($value['priority']==1){
                        $priority=  lang('label_t_low');
                    }else if($value['priority']==2)
                    {
                        $priority =  lang('label_t_medium');
                    }else
                    {
                        $priority =  lang('label_t_high');
                    }



                    $violations = "";
                    $warnings = "";

                   if(isset($value["violations"]) && is_array($value["violations"]) && count($value["violations"]) > 0)
                    {
                        $totalViolations =  count($value["violations"]);
                        foreach ($value["violations"] as $key=>$vio)
                        {
                            $violations.= $vio["name"]." - ".$vio["question_desc_en"]."\r\n";


                            if($totalViolations >  ($key+1))
                            {
                                $violations.=",";
                            }

                        }
                    }

                    if(isset($value["warnings"]) && is_array($value["warnings"]) && count($value["warnings"]) > 0)
                    {

                        foreach ($value["warnings"] as $key=>$warning)
                        {
                            $warnings .= ($warnings!= "")? ", ".$warning["question_desc"]:$warning["question_desc"];

                        }
                    }


                    $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["id"]);

                    $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$value["list_title"]);
                    $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$value['inspectorsList']);
                    $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$value["company_name"]);
                    $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$value["license_info"]);
                    $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$value["selected_classification"]);
                    $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$priority);
                    $objPHPExcel->getActiveSheet()->setCellValue('H'.$row, date("M d,Y h:i A", strtotime($value["due_date"])));
                    if(isset($value["completed_date"]) && $value["completed_date"]!="")
                    {
                        $objPHPExcel->getActiveSheet()->setCellValue('I'.$row, date("M d,Y h:i A", strtotime($value["completed_date"])));
                    }else{
                        $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,"");
                    }

                    $objPHPExcel->getActiveSheet()->setCellValue('J'.$row,$task_status);
                    $objPHPExcel->getActiveSheet()->setCellValue('K'.$row,$violations);
                    $objPHPExcel->getActiveSheet()->setCellValue('L'.$row,$warnings);



                    $row++;
                    $no++;



                }




            }

            $objPHPExcel->getActiveSheet()->freezePane('A2');
            //Cell Style
            $styleArray = array(
                'borders' => array(
                    'allborders' => array(
                        'style' => PHPExcel_Style_Border::BORDER_THIN
                    )
                )
            );

            $objPHPExcel->getActiveSheet()->getStyle('A1:L'.$maxrow)->applyFromArray($styleArray);
            $objPHPExcel->getActiveSheet()->getStyle('A1:L1')->getFont()->setBold(true);


            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment;filename="IMS-Task-Report-'.date("Y-m-d", time()).'.xls"');
            header('Cache-Control: max-age=0');

            $objWriter->save('php://output');
            exit();




        }


    }


    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

