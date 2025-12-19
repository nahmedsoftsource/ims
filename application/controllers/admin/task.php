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

class Task extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;


    public function __construct()
    {

		error_reporting(E_ALL);
        parent::__construct();
        $this->session->set_userdata('current_controller', 'task');

        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');

        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/epermit_model');

        $this->load->model('admin/zone_model');

        $this->load->library("pagination");

        $this->load->helper("url");
        $this->load->library('email');

        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_group_id =  $this->_admin_profile["group_id"];


        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");

        error_reporting(0);

    }


    function index()
    {

        $this->listing();
    }

    function tasks($status='')
    {

        /* $config = array();
         $config["base_url"] = base_url() . "admin/question/assigned_list";
         $config["total_rows"] = $this->sql_model->countRecord('inspector_assigned_list', 'id');
         $config["per_page"] = 20;
         $config["uri_segment"] = 4;
         $this->pagination->initialize($config);
         $this->_data['links'] = $this->pagination->create_links();
         $page = ($this->uri->segment(4)) ? $this->uri->segment(4) : 0;*/

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data['categories'] = $this->sql_model->get_table_colums('company_types');
        // $this->_data['companies'] = $this->sql_model->get_table_colums('companies', 'id, company_name');
        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name');

        if($status=="completed")
            $status_flag = true;

        $this->_data['data'] = $this->admin_model->get_task_list($status_flag, $status);


        $this->_data['status'] = "general";
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/questions/inspector_task_list', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function listing($status='', $id='')
    {
        if($status=="")
            $status = "general";

        $type = "general";
        $parameters = array("role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "task_status"=>"", "group_id"=>$this->_group_id);
        
        if(isset($id) && $id!= "" && is_numeric($id) && $id > 0)
        {
            $parameters["reference_no"] = $id;
        }
        
        
        $config = array();
        $config["base_url"] = base_url() . "admin/task/listingAjax/";

        $whereClase =  "!";

        if($status!="general")
        {
            $whereClase =  "";
            $parameters['task_status'] = $status;
        }else{
            $status = "completed";
        }

        

        $countParameters  = array("inspector"=>"", "company"=>"", "category"=>"", "task_assignment"=>"", "task_status"=>"", "license_no"=>"","date"=>"", "sync_with_vms"=>1 , "admin_id"=> $this->_admin_profile["admin_id"], "role"=>$this->_admin_profile["role"] , "group_id"=>$this->_group_id);

        $total_records = $this->admin_model->countFilterTasks('general', $parameters);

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
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $this->_data["role"] = "hos";
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id=".$this->_group_id."";
        }else{
            $insCond = " WHERE group_id = ".$this->_group_id."";
        }


        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;



        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', "id, concat('(', employee_id, ') ', first_name) first_name, last_name", $insCond." order by first_name ASC");
        $status_flag = false;
        $this->_data["data"] =  $this->admin_model->filterTasks($type, $parameters,$page, $config["per_page"] );
        $this->_data['areas'] =  $this->admin_model->get_table_colums('areas');
        $this->_data['zones'] =  $this->admin_model->get_table_colums('zones');
        $this->_data['inspection_types'] =  $this->admin_model->get_table_colums('inspection_types');

        $this->_data['status'] = "general";
        $this->_data['active_status'] = $status;
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/questions/inspector_task_list', $this->_data);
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
                        $total_records = $this->admin_model->countFilterTasks($type, $parameters);
                    }

                    // $total_records = $this->admin_model->countFilterTasks($type, $parameters);
                    $config = array();
                    $config["base_url"] = base_url() . "admin/task/listingAjax/";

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
                        $this->_data["data"] =  $this->admin_model->filterTasks($type, $parameters,$page, $config["per_page"]);
                    }

                    // $this->_data["data"] =  $this->admin_model->filterTasks($type, $parameters,$page, $config["per_page"]);

                    if($syn_with_vms==1)
                        $this->load->view('admin/questions/inspector_task_list_ajax_listing', $this->_data);
                    else
                        $this->load->view('admin/questions/inspector_task_list_ajax_unlicensed', $this->_data);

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



                $taskTypesArray = array("license", "permit", "subvenue", "pool", "area_task", "zone_task", "individual_driver", 
                    "dnrd_task", "complaint_task", "subvenue_verification", "classification_unit", "operator_registration", 
                    "complaint_pool", "subvenue_pool", "classification_pool", "operator_pool");
                $taskStatusArray = array("started", "notstarted", "on_way", "waiting_for_audit", "asked_for_more_info");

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
                $parameters["is_actioned"]= (isset( $parameters["is_actioned"]) &&  $parameters["is_actioned"]!="" )? customSanitize($parameters["is_actioned"]):"";
                $parameters["inspection_type_id"]= (isset( $parameters["inspection_type_id"]) &&  $parameters["inspection_type_id"]!="" )? customSanitize($parameters["inspection_type_id"]):"";

                $parameters["driver_plate_number"]= (isset( $parameters["driver_plate_number"]) &&  $parameters["driver_plate_number"]!="" )? customSanitize($parameters["driver_plate_number"]):"";
                $parameters["driver_license_number"]= (isset( $parameters["driver_license_number"]) &&  $parameters["driver_license_number"]!="" )? customSanitize($parameters["driver_license_number"]):"";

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
                        $total_records = $this->admin_model->countFilterTasks($type, $parameters);
                    }



                    $config = array();
                    $config["base_url"] = base_url() . "admin/task/listingAjax/";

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
                        $this->_data["data"] =  $this->admin_model->filterTasks($type, $parameters,$page, $config["per_page"]);
                    }

                    if($syn_with_vms==1)
                        $this->load->view('admin/questions/inspector_task_list_ajax_listing', $this->_data);
                    else
                        $this->load->view('admin/questions/inspector_task_list_ajax_unlicensed', $this->_data);
                }


            }else{
                echo "Access denied!";
            }
        }else{
            echo "Access denied";
        }




    }

    function results($id="")
    {
        $config = array();
        $config["base_url"] = base_url() . "admin/task/listingAjax/";
        $this->_data["selectedInspector"] = "";
        $this->_data["selectedDate"] = "";

        // $whereClase =  " WHERE task_status = 'completed'";

        $parameters = array("task_status"=>"completed" , "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "sync_with_vms"=>1, "group_id"=>$this->_group_id);

        if(isset($id) && $id!= "" && is_numeric($id) && $id > 0)
        {
            $parameters["reference_no"] = $id;
        }
       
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


        $total_records =  $this->admin_model->countFilterTasks('completed', $parameters);
        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();

        $page = 0; //($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data["data"] =  $this->admin_model->filterTasks('completed', $parameters, $page, $config["per_page"]);



        //$this->_data['data'] =  $this->_data['data'] = $this->admin_model->get_task_list(true);


        $this->_data['status'] = "completed";

        $this->_data['categories'] = $this->sql_model->get_table_colums('company_types', "*"/*, " WHERE group_id=".$this->_group_id.""*/);
        //$this->_data['companies'] = $this->sql_model->get_table_colums('companies', 'id, company_name');

        $insCond = "";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id = ".$this->_group_id."";
        }else{
            $insCond = " WHERE group_id = ".$this->_group_id."";
        }

        $dstCategoryID = $this->getDSTCategoryID($this->_data['categories']);
        $this->_data['classifications'] =  $this->admin_model->get_table_colums('hotel_classifications', " DISTINCT  classification", " ORDER BY classification ASC");

        if(isset($dstCategoryID) && $dstCategoryID!="")
        {
            $this->_data['classification_categories'] =  $this->admin_model->get_table_colums('classification_categories', "*", " where categoryID=".$dstCategoryID."");

        }

        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors',"id, concat('(', employee_id, ') ', first_name) first_name, last_name", $insCond." order by first_name asc");
        $this->_data['drivers'] = $this->sql_model->get_table_colums('freelance_drivers', 'id, fullName');
        $this->_data['areas'] =  $this->admin_model->get_table_colums('areas');
        $this->_data['zones'] =  $this->admin_model->get_table_colums('zones');
        $this->_data['inspection_types'] =  $this->admin_model->get_table_colums('inspection_types');


        $this->_data["role"] = "admin";
        $this->_data['active_status'] = 'general';
        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;



        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/questions/inspector_task_list', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

   
    function unlicensed_results($id="")
    {
        $config = array();
        $config["base_url"] = base_url() . "admin/task/listingAjax/";
        $this->_data["selectedInspector"] = "";
        $this->_data["selectedDate"] = "";
        
        // $whereClase =  " WHERE task_status = 'completed'";
        
        $parameters = array("task_status"=>"completed" , "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "sync_with_vms"=>1, "group_id"=>$this->_group_id);
        
        if(isset($id) && $id!= "" && is_numeric($id) && $id > 0)
        {
            $parameters["company"] = $id;
        }
        
      
        
        
        $total_records =  $this->admin_model->countFilterTasks('completed', $parameters);
        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        
        $page = 0; //($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
        
        
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data["data"] =  $this->admin_model->filterTasks('completed', $parameters, $page, $config["per_page"]);
        
        
        
        //$this->_data['data'] =  $this->_data['data'] = $this->admin_model->get_task_list(true);
        
        
        $this->_data['status'] = "completed";
        
        $this->_data['categories'] = $this->sql_model->get_table_colums('company_types', "*"/*, " WHERE group_id=".$this->_group_id.""*/);
        //$this->_data['companies'] = $this->sql_model->get_table_colums('companies', 'id, company_name');
        
        $insCond = "";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id = ".$this->_group_id."";
        }else{
            $insCond = " WHERE group_id = ".$this->_group_id."";
        }
        
        $dstCategoryID = $this->getDSTCategoryID($this->_data['categories']);
        $this->_data['classifications'] =  $this->admin_model->get_table_colums('hotel_classifications', " DISTINCT  classification", " ORDER BY classification ASC");
        
        if(isset($dstCategoryID) && $dstCategoryID!="")
        {
            $this->_data['classification_categories'] =  $this->admin_model->get_table_colums('classification_categories', "*", " where categoryID=".$dstCategoryID."");
            
        }
        
        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors',"id, concat('(', employee_id, ') ', first_name) first_name, last_name", $insCond." order by first_name asc");
        $this->_data['drivers'] = $this->sql_model->get_table_colums('freelance_drivers', 'id, fullName');
        $this->_data['areas'] =  $this->admin_model->get_table_colums('areas');
        $this->_data['zones'] =  $this->admin_model->get_table_colums('zones');
        $this->_data['inspection_types'] =  $this->admin_model->get_table_colums('inspection_types');
        
        
        $this->_data["role"] = "admin";
        $this->_data['active_status'] = 'general';
        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;
        
        
        
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/questions/inspector_task_list', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }
    
    
    
    
    function ind_results($id="" )
    {
        $config = array();
        $config["base_url"] = base_url() . "admin/task/listingAjax/";
        $this->_data["selectedInspector"] = "";
        $this->_data["selectedDate"] = "";
        $type = "completed";
        // $whereClase =  " WHERE task_status = 'completed'";
        
        $parameters = array("task_status"=>"completed" , "role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "sync_with_vms"=>1, "group_id"=>$this->_group_id);
        
        if(isset($id) && $id!= "" && is_numeric($id) && $id > 0)
        {
            $parameters["driverID"] = $id;
            $parameters["freelance_driver_chk"] =  1;
            $this->_data["freelance_driver_chk"] = 1;
        }
        
       
        
        
        
        $total_records = $this->admin_model->countFilterTasksFreelanceDriver($type, $parameters);
        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        
        $page = 0; //($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;
        
        
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data["data"] =  $this->admin_model->filterTasksFreelanceDriver($type, $parameters,$page, $config["per_page"]);
        
        $this->_data["individual_driver_task"] = true;
        $this->_data["individual_driver_id"] = $id;
        
        //$this->_data['data'] =  $this->_data['data'] = $this->admin_model->get_task_list(true);
        
        
        $this->_data['status'] = "completed";
        
        $this->_data['categories'] = $this->sql_model->get_table_colums('company_types', "*"/*, " WHERE group_id=".$this->_group_id.""*/);
        //$this->_data['companies'] = $this->sql_model->get_table_colums('companies', 'id, company_name');
        
        $insCond = "";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id = ".$this->_group_id."";
        }else{
            $insCond = " WHERE group_id = ".$this->_group_id."";
        }
        
        $dstCategoryID = $this->getDSTCategoryID($this->_data['categories']);
        $this->_data['classifications'] =  $this->admin_model->get_table_colums('hotel_classifications', " DISTINCT  classification", " ORDER BY classification ASC");
        
        if(isset($dstCategoryID) && $dstCategoryID!="")
        {
            $this->_data['classification_categories'] =  $this->admin_model->get_table_colums('classification_categories', "*", " where categoryID=".$dstCategoryID."");
            
        }
        
        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors',"id, concat('(', employee_id, ') ', first_name) first_name, last_name", $insCond." order by first_name asc");
        $this->_data['drivers'] = $this->sql_model->get_table_colums('freelance_drivers', 'id, fullName');
        $this->_data['areas'] =  $this->admin_model->get_table_colums('areas');
        $this->_data['zones'] =  $this->admin_model->get_table_colums('zones');
        $this->_data['inspection_types'] =  $this->admin_model->get_table_colums('inspection_types');
        
        
        $this->_data["role"] = "admin";
        $this->_data['active_status'] = 'general';
        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;
        
        
        
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/questions/inspector_task_list', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }
    
    
    private function getDSTCategoryID($data)
    {
        $dstCategoryID = "";
        if(isset($data) && is_array($data))
        {
            foreach ($data as $value)
            {
                if($value["is_dst_category"]==1)
                {
                    $dstCategoryID= $value["id"];
                    break;
                }
            }
        }

        return $dstCategoryID;
    }

    private function validateDate($date="")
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

        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', "id, concat('(', employee_id, ') ', first_name) first_name, last_name", $insCond." order by first_name asc");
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



    function askInspectorToCancelOnWay()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $task_ID = (isset($_POST["task_ID"]) && $_POST["task_ID"]!="")?$this->input->post('task_ID'):"";
            if($task_ID!="" && is_numeric($task_ID)){

                $data = $this->admin_model->getTaskInspectorsAndToken($task_ID);

                if(is_array($data) && count($data)>0)
                {
                    foreach($data as $task)
                    {


                        $msg = 'HOS has requested you to cancel your on "my way task" for '.$task["company_name"];

                        if($task["active_lang"] == "arabic"){
                            $msg = ' لقد طلب منك رئيس القسم إلغاء الحالة “على الطريق” في مهمتك لتفتيش '.$task["company_name_arabic"];
                        }
                        $badgeNo = $this->admin_model->calculateBadgeNumber($task["inspector_id"]);
                        $this->sql_model->sendNotifications($task["device_token"], $msg, $badgeNo);



                        $noti_msg = 'HOS has requested you to cancel your on "my way task" for '.$task["company_name"];
                        $noti_msg_ar =' لقد طلب منك رئيس القسم إلغاء الحالة “على الطريق” في مهمتك لتفتيش '. $task["company_name_arabic"];
                        $this->sql_model->insertRecord("notifications", array("user_id"=>$task["inspector_id"], "task_id"=>$task["id"], "msg"=>$noti_msg, "msg_ar"=>$noti_msg_ar));

                    }
                    $this->_data["response"] = "success";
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

    function filter_tast_by_status()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $category= "";
            $status = (isset($_POST["status"]) && $_POST["status"]!="")?$this->input->post('status'):"";
            $category = (isset($_POST["category"]) && $_POST["category"]!="")?$this->input->post('category'):"";
            $type = (isset($_POST["type"]) && $_POST["type"]!="")?$this->input->post('type'):"";
            $this->_data['status'] = $type;
            $this->_data['data']= array();
            if($type=="general" && $status=="")
            {

                $this->_data['data'] = $this->admin_model->get_task_list('', '', $category);
            }
            else
            {

                $this->_data['data'] = $this->admin_model->get_task_list_by_status($type, $status, $category);
            }


            $this->load->view('admin/questions/inspector_task_list_ajax', $this->_data);
       }else{
            echo "Access denied";
        }

    }

    function filter_tast_by_company()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post('id'):"";
            $request_type = (isset($_POST["request_type"]) && $_POST["request_type"]!="")?$this->input->post('request_type'):"";
            $category= (isset($_POST["category"]) && $_POST["category"]!="")?$this->input->post('category'):"";
            $type = (isset($_POST["type"]) && $_POST["type"]!="")?$this->input->post('type'):"";
            $this->_data['status'] = $type;
            $insq = '';
            if($id!="")
            {
                $insq =   ' AND t.inspector_id='.$id.'';
            }
            if($id!="")
            {
                $comq =  ' AND t.company_id='.$id.'';
            }
            if ($type == 'general') {
                if ($request_type == "inspector")
                {
                    $this->_data['data'] = $this->admin_model->get_task_list('',$category,  '', $insq);
                }
                else
                    $this->_data['data'] = $this->admin_model->get_task_list('', '', '', $comq);
            } else {
                if ($request_type == "inspector"){
                    $this->_data['data'] = $this->admin_model->get_task_list_by_status($type, $category, '', '', '', '', $id);
                }
                else
                    $this->_data['data'] = $this->admin_model->get_task_list_by_status($type, '', '', $id);


            }
            $this->load->view('admin/questions/inspector_task_list_ajax', $this->_data);
        }else{
            echo "Access denied";
        }

    }



    function filter_tast_by_range()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $start_date = (isset($_POST["start_date"]) && $_POST["start_date"]!="")?$this->input->post('start_date'):"";
            $end_date = (isset($_POST["end_date"]) && $_POST["end_date"]!="")?$this->input->post('end_date'):"";
            $type = (isset($_POST["type"]) && $_POST["type"]!="")?$this->input->post('type'):"";
            $this->_data['status'] = $type;
            $this->_data['data'] = $this->admin_model->get_task_list_by_status($type, '', '', '',  $start_date, $end_date);
            $this->load->view('admin/questions/inspector_task_list_ajax', $this->_data);
        }else{
            echo "Access denied";
        }

    }

    function searchTaskByCompanyLicenseNo()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $this->_data['data'] = array();
            $query= $this->convert($this->input->post('query'));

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
            $task_id = (isset($_POST["task_id"]) && $_POST["task_id"]!="" && is_numeric($_POST["task_id"]))?$this->input->post('task_id'):"";
            //$list_id = $this->input->post('list_id');

            if($task_id!="")
            {
                $data = $this->admin_model->getTaskResultDetails($task_id);

               
                if(is_array($data) && count($data)>0)
                {
                    $this->_data['task'] = $data;

                    $this->_data["email_flag"] =  $this->sql_model->get_table_colums("sent_emails_record","emailStatus", " WHERE taskID=".$task_id."", true);


                    $this->load->view('admin/questions/individual_task_result', $this->_data);
                }
                else
                {
                    $this->load->view('admin/404', $this->_data);
                }
            }else{
                $this->load->view('admin/404', $this->_data);
            }
        }else{
            echo "Access denied";
        }





    }
    private function convert($string) {
        $persian = array('۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹');
        $num = range(0, 9);
        return str_replace($persian, $num, $string);
    }

	private function getChecklistId($name , $checklist)
	{
		$id = 0;
		  foreach( $checklist as $chk)
		  {
			  if($chk["list_title"] ==$name)
			  {
				  $id  =  $chk["id"];
				  
				  break;
			  }
			  
		  }
		
		return $id;
		

	}
	
    function add_task()
    {

	
        $this->_data["Permits"] = "";

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if (($this->input->post("establishment_id", true) || $this->input->post("epermit_id", true) || $this->input->post("subvenue_id", true)) && $this->input->post("inspector_id", true) && is_numeric($this->input->post("inspector_id", true)) &&  $this->input->post("inspection_type_id", true) && is_numeric($this->input->post("inspection_type_id", true))) {

                if ($this->input->post("inspector_id", true) == ""   || $this->input->post("due_date", true) == "" || $this->input->post("start_date_time", true) =="" ) {
                    $this->_data['msg'] = lang("label_mandatory_field");
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;
                } else {


				 $questionerList = $this->sql_model->get_table_colums('questionnaire_list', '*');
                       

					   
                    $permitIDs = array();
                    $licenseIdsForPermit = array();
                    $subvenuesLicense = array();
                    $insertFlag = false;
                    $inspectionType = "single-task";
                    $InspectorsIDs = array();

                    //DST checklist flag
                    $isDST_Checklist = false;

                    if($_POST["inspection_category"]=="general")
                        $companies = $this->input->post("establishment_id", true);
                    else if($_POST["inspection_category"]=="subvenue")
                        $companies = $this->input->post("subvenue_id", true);
                    else
                        $companies = $this->input->post("epermit_id", true);

                    //$companies = ($_POST["inspection_category"]=="general")?$this->input->post("establishment_id", true):$this->input->post("epermit_id", true);



                    $category_id= (isset($_POST["category_id"]) && $_POST["category_id"]!="")?$this->input->post("category_id", true):"";
                    $inspection_category = (isset($_POST["inspection_category"]) && $_POST["inspection_category"]!="")?$this->input->post("inspection_category", true):"";
                    $inspector_id= (isset($_POST["inspector_id"]) && $_POST["inspector_id"]!="" && is_numeric($_POST["inspector_id"]))?$this->input->post("inspector_id", true):"";
                    $start_date = (isset($_POST["start_date_time"]) && $_POST["start_date_time"]!="")?$this->input->post("start_date_time", true):"";
                    $due_date = (isset($_POST["due_date"]) && $_POST["due_date"]!="")?$this->input->post("due_date", true):"";
                    $task_notes = (isset($_POST['task_notes']) && $_POST['task_notes']!="")?customSanitize($this->input->post("task_notes", true)):"";
                    $priority = (isset($_POST['priority']) && $_POST['priority']!="" && is_numeric($_POST['priority']))?customSanitize($this->input->post("priority", true)):"";
                    $inspection_type_id = (isset($_POST['inspection_type_id']) && $_POST['inspection_type_id']!="" && is_numeric($_POST['inspection_type_id']))?customSanitize($this->input->post("inspection_type_id", true)):"";
                    $dnrd_task = (isset($_POST["dnrd_task"]) && $_POST["dnrd_task"]=="yes")?1:0;
                    $additional_notes = (isset($_POST['additional_notes']) && $_POST['additional_notes']!="")?customSanitize($this->input->post("additional_notes", true)):"";
                    
                    if($additional_notes!= "")
                    {
                        $additional_notes = trim(preg_replace('/\s+/', ' ', $additional_notes));
                    }
                    
                    if($task_notes!= "")
                    {
                        $task_notes = trim(preg_replace('/\s+/', ' ', $task_notes));
                    }
                    
                   
                    
                    
                    $start_time = explode(" ",$start_date );
                    $due_time = explode(" ",$due_date );
                    $questionListData['id']= 9;

                    if($category_id!="holidayhome"){
                        $CategoryData = $this->sql_model->get_table_colums('company_types', '*', ' WHERE id='.$category_id.'', true);
                        if(isset($CategoryData["is_dst_category"]) && $CategoryData["is_dst_category"]!="" && is_numeric($CategoryData["is_dst_category"]) && $CategoryData["is_dst_category"] >0)
                        {
                            $isDST_Checklist= true;
                        }

                    }


                    $permit_start_date = (isset($_POST["permit_start_date"]) && $_POST["permit_start_date"]!="")?$_POST["permit_start_date"]:"";
                    $permit_expire_date = (isset($_POST["permit_expire_date"]) && $_POST["permit_expire_date"]!="")?$_POST["permit_expire_date"]:"";

                    //$EpermitStartDates = ($_POST["inspection_category"]=="epermit")?$this->input->post("epermit_start_date", true):array();
                    //$EpermitEndDates = ($_POST["inspection_category"]=="epermit")?$this->input->post("epermit_expire_date", true):array();
                    //$EpermitTypes = ($_POST["inspection_category"]=="epermit")?$this->input->post("epermit_permit_type", true):array();
                    //$EpermitReportID = ($_POST["inspection_category"]=="epermit")?$this->input->post("epermit_permit_reportID", true):array();
                    //$subVenues = ($_POST["inspection_category"]=="epermit")?$this->input->post("epermit_permit_subVenue", true):array();

                    if(isset($_POST["coinspector"]) && $_POST["coinspector"]!="")
                    {
                        $inspectionType = "co-inspection";
                        $InspectorsIDs =  explode(",",$_POST["coinspector"]);
                    }
                    $InspectorsIDs[] =  $inspector_id;

                    $start_date_time  = $start_time[0]." ".date("H:i", strtotime( $start_time[1].":00 ".$start_time[2]));
                    $due_date_time  = $due_time[0]." ".date("H:i", strtotime( $due_time[1].":00 ".$due_time[2]));

                    if($category_id!="holidayhome"){
                        $questionListData = $this->sql_model->get_table_colums('questionnaire_list', 'id', ' WHERE category_id='.$category_id.'', true);

                    }



                    $packageID = "";
                    $packageEstablishmentID = "";

					


                    foreach($companies as $key=>$companyID)
                    {
                        $taskID= "";

                        $epermitID = "";
                        if($inspection_category == "general")
                        {
                            $licenseIdsForPermit[] = array("licenseNo"=>$key,"companyID"=>$companyID );
                            $company = $companyID;
                        }
                        else if($inspection_category == "subvenue"){
                            $subVenueDetails = explode("-", $companyID);
                            $company = $subVenueDetails[1];
                            $subVenueID = $subVenueDetails[0];
                            //$subvenuesLicenseID = $subVenueDetails[0]."-".$subVenueDetails[2];
                            $subVenueData = $this->sql_model->get_table_colums("subvenues", "subVenue, establishmentID", " WHERE id = ".$subVenueID."", true);

                            if(is_array($subVenueData) && isset($subVenueData["subVenue"]) && $subVenueData["subVenue"]!=""){
                                $subvenuesLicense[] = array("licenseNo"=>$subVenueDetails[2], "companyID"=>$subVenueData["establishmentID"], "subVenue"=>$subVenueData["subVenue"]);

                            }

                        }
                        else
                        {

                           
							
                               $permitDetails = explode("|", $companyID);

                            $license_no =(isset($permitDetails[1]))?$permitDetails[1]:"";
							if($category_id == "holidayhome")
                            {
                                if(isset($permitDetails[7]) &&  strtolower($permitDetails[7])=="standard" && isset($permitDetails[8]) &&  strtoupper($permitDetails[8])=="APARTMENT"){
                                    //getChecklistId
                                    $questionListData['id'] =  $this->getChecklistId("شقق سياحة", $questionerList);
                                    // $questionListData['id']= 25;
                                }
                                if(isset($permitDetails[7]) &&  strtolower($permitDetails[7])=="standard" && isset($permitDetails[8]) &&  strtoupper($permitDetails[8])=="STUDIO"){
                                    //getChecklistId
                                    $questionListData['id'] =  $this->getChecklistId("شقق سياحة", $questionerList);
                                    // $questionListData['id']= 25;
                                }else if(isset($permitDetails[7]) &&  strtolower($permitDetails[7])=="deluxe" && isset($permitDetails[8]) &&  strtoupper($permitDetails[8])=="APARTMENT"){
                                    //getChecklistId
                                    $questionListData['id'] =  $this->getChecklistId("شقق فخمة", $questionerList);
                                    // $questionListData['id']= 25;
                                }
                                else if(isset($permitDetails[7]) &&  strtolower($permitDetails[7])=="deluxe" && isset($permitDetails[8]) &&  strtoupper($permitDetails[8])=="STUDIO"){
                                    //getChecklistIdss
                                    $questionListData['id'] =  $this->getChecklistId("شقق فخمة", $questionerList);
                                    // $questionListData['id']= 25;
                                }else if(isset($permitDetails[7]) &&  strtolower($permitDetails[7])=="standard" && isset($permitDetails[8]) &&  strtoupper($permitDetails[8])=="VILLA"){
                                    //getChecklistId
                                    $questionListData['id'] =  $this->getChecklistId("فلل سياحة", $questionerList);
                                    // $questionListData['id']= 25;
                                }else if(isset($permitDetails[7]) &&  strtolower($permitDetails[7])=="deluxe" && isset($permitDetails[8]) &&  strtoupper($permitDetails[8])=="VILLA"){
                                    //getChecklistId
                                    $questionListData['id'] =  $this->getChecklistId("فلل فخمة", $questionerList);
                                    // $questionListData['id']= 25;
                                }else if(isset($permitDetails[7]) &&  strtolower(trim($permitDetails[7]))=="standard" && isset($permitDetails[8]) &&  strtoupper(trim($permitDetails[8]))=="FARM"){
                                    //getChecklistId
                                    $questionListData['id'] =  $this->getChecklistId("مزارع", $questionerList);
                                    // $questionListData['id']= 25;
                                }
                            }

                            if($license_no!="")
                            {
                                $companyDetails = $this->sql_model->get_table_colums("companies", "id" , " WHERE license_info = '".$license_no."'", true);
                                $company  = (isset($companyDetails["id"]) && $companyDetails["id"]!="")?$companyDetails["id"]:0;
                                $epermitID =(isset($permitDetails[0]))?$permitDetails[0]:"";

                                $permitIDs[] = array("PermitID"=>$epermitID, "licenseNo"=>$license_no, "companyID"=>$company);

                            }
                        }


                        if(isset($company) && $company!="" && is_numeric($company) && $company > 0 )
                        {

                            $fieldArray = array('company_id'=>$company, 'list_id'=>$questionListData['id'],
                                'task_notes'=>$task_notes, 'priority'=>$priority,
                                'inspection_type_id'=>$inspection_type_id,
                                'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                                "inspection_type"=>$inspectionType, "group_id"=>$this->_group_id, "is_dnrd_task"=>$dnrd_task,  "additional_notes"=>$additional_notes);

                            if($inspection_category == "subvenue" &&  isset($subVenueID) && $subVenueID!=""){
                                $fieldArray["is_subvenue_task"] =  1;
                            }

                            if($epermitID!=""){
                                $permitDataFromDB = $this->sql_model->get_table_colums("e_permits", "id" , " WHERE permitID = '".$epermitID."' AND establishmentID=".$company."", true);

                                if(isset($permitDataFromDB) && isset($permitDataFromDB["id"]) && $permitDataFromDB["id"]!="")
                                {
                                    $fieldArray["permit_ID"] =$permitDataFromDB["id"];
                                }else
                                {
                                    $permitStartDate = (isset($permitDetails[2]) && $permitDetails[2]!= "" && $permitDetails[2]!= "undefined")?  date("Y-m-d", strtotime($permitDetails[2])):"";//explode("/",$EpermitStartDates[$key] );
                                    $permitEndDate = (isset($permitDetails[3]) && $permitDetails[3]!="" && $permitDetails[3]!= "undefined")?  date("Y-m-d", strtotime($permitDetails[3])):""; //explode("/", $EpermitEndDates[$key]);
                                    $permitType = (isset($permitDetails[5]) &&  $permitDetails[5]!= "")?$permitDetails[5]:"";
                                    $permitReportID = (isset($permitDetails[4]) && $permitDetails[4]!= "")?$permitDetails[4]:"";
                                    $subVenue = (isset($permitDetails[6]) && $permitDetails[6]!= "")?$permitDetails[6]:"";

                                    if(isset($company) && $company!="" && is_numeric($company) && $company > 0)
                                    {
                                        $permitFields = array("establishmentID"=>$company, "permitID"=>$epermitID, "reportID"=>$permitReportID, "permit_type"=>$permitType, "issue_date"=>$permitStartDate, "expire_date"=>$permitEndDate, "subVenue"=>$subVenue );
                                        $permitSystemID = $this->sql_model->insertRecord("e_permits", $permitFields);
                                        $fieldArray["permit_ID"] = $permitSystemID;
                                    }

                                }

                            }

                            $taskID = $this->sql_model->insertRecord('tasks', $fieldArray);

                        }



                        if(isset($taskID) && $taskID!=""  && is_numeric($taskID) && $taskID > 0)
                        {
                            //check if checklist is DST
                            if(isset($isDST_Checklist) && $isDST_Checklist==true)
                            {
                                $dst_task_questions = array();
                                $EstablishmentClassification = "";
                                $ClassificationData = $this->sql_model->get_table_colums('hotel_classifications', '*', ' WHERE establishmentID='.$company.'');
                                $EstablishmentACList = $this->admin_model->getEstablishmentACList($company);
                                if(isset($ClassificationData[0]["classification"]) && $ClassificationData[0]["classification"]!="")
                                {
                                    if(isset($ClassificationData[0]["classification"]) && $ClassificationData[0]["classification"]!="" &&  isset($ClassificationData[1]["classification"]) && $ClassificationData[1]["classification"]!="")
                                    {

                                        $classification1 = strtolower($ClassificationData[0]["classification"]);
                                        // $classification2 = strtolower($ClassificationData[1]["classification"]);
                                        if($classification1=="1 star" || $classification1=="2 star" || $classification1=="3 star" || $classification1=="4 star" || $classification1=="5 star")
                                        {
                                            $EstablishmentClassification= $ClassificationData[0]["classification"];
                                        }else
                                        {
                                            $EstablishmentClassification= $ClassificationData[1]["classification"];
                                        }

                                    }else
                                    {
                                        $EstablishmentClassification = $ClassificationData[0]["classification"];
                                    }

                                }



                                if(isset($EstablishmentClassification) && $EstablishmentClassification!="" && isset($EstablishmentACList) && is_array($EstablishmentACList) && count($EstablishmentACList) > 0)
                                {

                                    $classificationGradeData = explode(" ", $EstablishmentClassification);
                                    $classificationGrade = (isset($classificationGradeData[0]) && $classificationGradeData[0]!="")?$classificationGradeData[0]:"";


                                    if(isset($classificationGrade) && $classificationGrade!="")
                                    {
                                        $DST_QuestionsList =  $this->admin_model->getDST_QuestionsList();





                                        if(isset($DST_QuestionsList) && is_array($DST_QuestionsList) && count($DST_QuestionsList) > 0)
                                        {

                                            foreach ($DST_QuestionsList as $dsk_question)
                                            {
                                                $dst_cat_title = (isset($dsk_question["title"]) && $dsk_question["title"]!="")?$dsk_question["title"]:"";
                                                if(isset($dst_cat_title) && $dst_cat_title!="")
                                                {

                                                    if(($this->checkIfACIsSame($EstablishmentACList, "5510001"))  && $dst_cat_title=="Hotel 5-4-3-2-1-B" && (($classificationGrade>0 && $classificationGrade <=5) || strtolower($classificationGrade)=="budget" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510006")) &&  $dst_cat_title=="Resort 5-4-3" && ($classificationGrade>2 && $classificationGrade <=5))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510001")) &&  $dst_cat_title=="Hotel 5-4" && ($classificationGrade>3 && $classificationGrade <=5))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510006")) &&  $dst_cat_title=="Resort 5-4" && ($classificationGrade>3 && $classificationGrade <=5))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510001")) && $dst_cat_title=="Hotel 3" && ($classificationGrade==3))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510006")) &&  $dst_cat_title=="Resort 3" && ($classificationGrade==3))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510001")) &&  $dst_cat_title=="Hotel 2-1-B" && ($classificationGrade==1 || $classificationGrade==2 || strtolower($classificationGrade)=="budget" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510001")) &&  $dst_cat_title=="Hotel 3-2-1-B" && ( ($classificationGrade >=1 && $classificationGrade<=3 ) || strtolower($classificationGrade)=="budget" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510003")) &&  $dst_cat_title=="Hotel Apartment D-SP-ST" && (strtolower($classificationGrade) =="deluxe" || strtolower($classificationGrade) =="standard"|| strtolower($classificationGrade) =="superior" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510003")) &&  $dst_cat_title=="Hotel Apartment Deluxe" && (strtolower($classificationGrade) =="deluxe" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510003")) &&  $dst_cat_title=="Hotel Apartment Superior" && (strtolower($classificationGrade) =="superior" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510003")) &&  $dst_cat_title=="Hotel Apartment Standard" && (strtolower($classificationGrade) =="standard" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510003")) &&  $dst_cat_title=="Hotel Apartment ST" && (strtolower($classificationGrade) =="standard" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510003")) &&  $dst_cat_title=="Hotel Apartment Superior and Standard" && (strtolower($classificationGrade) =="standard"  || strtolower($classificationGrade) =="superior"  ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510002")) &&  $dst_cat_title=="Guest House D-ST" && (strtolower($classificationGrade) =="standard" || strtolower($classificationGrade) =="deluxe"  ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510002")) &&  $dst_cat_title=="Guest House Superior and Standard" && (strtolower($classificationGrade) =="standard" || strtolower($classificationGrade) =="superior"  ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                }


                                            }

                                            if(isset($dst_task_questions) && is_array($dst_task_questions) && count($dst_task_questions) > 0)
                                            {
                                                $dst_task_question_list =  array_unique($dst_task_questions);

                                                foreach ($dst_task_question_list as $dst_question_id)
                                                {
                                                    $this->sql_model->insertRecord("dst_task_questions", array("task_id"=>$taskID, "question_id"=>$dst_question_id));
                                                }
                                            }



                                        }
                                    }

                                    $this->sql_model->updateRecord("tasks", array("selected_classification"=>$EstablishmentClassification), array("id"=>$taskID));


                                }else
                                {
                                    $dstQuestionListing = $this->sql_model->get_table_colums('questions', 'id', ' WHERE list_id='.$questionListData["id"].'');
                                    if(isset($dstQuestionListing) && is_array($dstQuestionListing) && count($dstQuestionListing) > 0)
                                    {
                                        foreach ($dstQuestionListing as $question)
                                        {
                                            $this->sql_model->insertRecord("dst_task_questions", array("task_id"=>$taskID, "question_id"=>$question["id"]));

                                        }
                                    }
                                }
                            }

                            if($inspection_category == "epermit" && ($category_id=="holidayhome"))
                            {
                                if($packageID=="" && $packageEstablishmentID=="")
                                {
                                    $packageID = $this->sql_model->insertRecord("hh_packages", array("establishmentID"=>$company));
                                    $this->sql_model->insertRecord("hh_task_packages", array("taskID"=>$taskID, "packageID"=>$packageID));
                                }
                                else if($packageEstablishmentID!=$company)
                                {
                                    $packageID = $this->sql_model->insertRecord("hh_packages", array("establishmentID"=>$company));
                                    $this->sql_model->insertRecord("hh_task_packages", array("taskID"=>$taskID, "packageID"=>$packageID));

                                }else{
                                    $this->sql_model->insertRecord("hh_task_packages", array("taskID"=>$taskID, "packageID"=>$packageID));
                                }

                                $packageEstablishmentID =  $company;
                            }

                            if($inspection_category == "subvenue" &&  isset($subVenueID) && $subVenueID!=""){
                                $this->sql_model->insertRecord("subvenues_tasks", array("taskID"=>$taskID, "subVenueID"=>$subVenueID));
                            }

                            $selectedInspectors = array_unique($InspectorsIDs);
                            foreach($selectedInspectors as $InspectorID)
                            {
                                $this->sql_model->insertRecord("task_inspectors", array("taskID"=>$taskID, "inspectorID"=>$InspectorID));
                                //send notifications
                                $insData = $this->sql_model->get_table_colums("inspectors", "first_name, device_token, active_lang", " WHERE id = ".$InspectorID."", true);

                                if(is_array($insData) && $insData["device_token"]!="")
                                {
                                    $companyData = $this->sql_model->get_table_colums("companies", "company_name, company_name_arabic", " WHERE id = ".$company."", true);

                                    $msg = $companyData["company_name"]." inspection task has been assigned to you.";
                                    if($insData["active_lang"] =="arabic")
                                    {
                                        $msg = "   تم تعيينك لمهمة تفتيش ".$companyData["company_name_arabic"];

                                    }
                                    $badgeNo = $this->admin_model->calculateBadgeNumber($InspectorID);

                                    //comment  notifications on local
                                    $this->sql_model->sendNotifications($insData["device_token"], $msg, $badgeNo);

                                    $noti_msg = $companyData["company_name"]." inspection task has been assigned to you.";
                                    $noti_msg_ar = "   تم تعيينك لمهمة تفتيش ".$companyData["company_name_arabic"];
                                    $this->sql_model->insertRecord("notifications", array("user_id"=>$InspectorID, "task_id"=>$taskID, "msg"=>$noti_msg, "msg_ar"=>$noti_msg_ar));
                                }

                            }
                            $insertFlag = true;
                        }

                    }






                    if ($insertFlag) {

                        /* if($inspection_category == "subvenue" &&  is_array($subvenuesLicense) && count($subvenuesLicense) > 0)
                         {

                             print_r($subvenuesLicense);
                             die();
                             foreach ($subvenuesLicense as $subvenue){
                                 $subvenueLicenseAndEstablishmentID = explode("-", $subvenue);
                                 if(isset($subvenueLicenseAndEstablishmentID[1]) && isset($subvenueLicenseAndEstablishmentID[0])){
                                     $licenseIdsForPermit[] = array("licenseNo"=>$subvenueLicenseAndEstablishmentID[1],"companyID"=>$subvenueLicenseAndEstablishmentID[0] );
                                 }

                             }

                          }*/


                        # create our gearman client
                        $this->_data['msg'] = lang("label_t_v6");
                        $this->_data['response'] = "success";
                        $this->session->set_flashdata("success", lang("label_t_v6"));

                        $request = "";
                        if(is_array($permitIDs) && count($permitIDs) > 0 )
                        {
                            $request = json_encode(array("Permits"=>$permitIDs, "Type"=>"Permit"));
                        }
                        else  if($inspection_category == "general"   && count($licenseIdsForPermit) > 0)
                        {
                            $request = json_encode(array("Licenses" => $licenseIdsForPermit, "Type"=>"General"));
                        }else if($inspection_category == "subvenue" && count($subvenuesLicense))
                        {
                            $request = json_encode(array("SubVenues" => $subvenuesLicense, "Type"=>"SubVenue"));
                        }

                        if($request!="")
                        {
                            $this->sql_model->insertRecord("epermit_queue", array("request"=>$request));
                        }
                        redirect("/admin/task/add_task/");

                    } else {
                        $this->_data['msg'] = "There is something wrong, try again";
                        $this->_data['response'] = "error";
                    }
                }
            }

        }

        $this->_data['establishment'] =  array();
        $insCond = "";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id=".$this->_group_id."";
        }else{
            $insCond = " WHERE group_id = ".$this->_group_id."";
        }

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data['inspectors'] =  $this->admin_model->get_table_colums('inspectors', "id, concat('(', employee_id, ')', first_name, ' ', last_name)as 'name'", $insCond." order by first_name ASC");

        $this->_data['categories'] =  $this->admin_model->get_table_colums('company_types', "*", " WHERE group_id=".$this->_group_id."");
        $this->_data['questionnaire_list'] =  $this->admin_model->get_table_colums('questionnaire_list');
        // $this->_data['companies'] = $this->sql_model->get_table_colums('companies');

        $colums = " id, group_name";
        if($this->session->userdata("site_lang") == "arabic")
            $colums = " id, group_name_arabic as group_name";

        $this->_data['groups'] = $this->sql_model->get_table_colums('groups', $colums);
        $this->_data['inspection_types'] = $this->sql_model->get_table_colums('inspection_types');
        $this->_data["admin_group_id"]= $this->_group_id;


        if(isset($_GET["id"]) && $_GET["id"]!=""  && is_numeric($_GET["id"]))
        {
            $this->_data['establishment'] =   $this->sql_model->get_table_colums('companies', " id, company_name, company_name_arabic, license_info ", " WHERE id = ".$_GET["id"]."", true);
        }



        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/questions/add_task', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    private function checkIfACIsSame($EstablishmentACList=array(), $ActivityCode="")
    {

        $returnFlag = false;

        if(is_array($EstablishmentACList) && count($EstablishmentACList) > 0 && $ActivityCode!="")
        {
            foreach ($EstablishmentACList as $ac)
            {
                if(trim($ac["activity_code"])== strtolower($ActivityCode))
                {
                    $returnFlag = true;
                    break;
                }
            }
        }

        return $returnFlag;

    }

    //add area task
    function add_area_task()
    {
        $this->_data["Permits"] = "";

        if(isset($_SERVER["REQUEST_METHOD"] ) &&  $_SERVER["REQUEST_METHOD"] == "POST"){


            if ($this->input->post("inspector_id", true) == ""   || $this->input->post("due_date", true) == "" || $this->input->post("start_date_time", true) =="" ) {
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
                $this->_data['data'] = $_POST;
            } else {
              $insertFlag = false;
                $areaMissingFlag = false;
                $inspectionType = "single-task";
                $InspectorsIDs = array();
                $category_id= $this->input->post("category_id", true);
                //$inspection_category = $this->input->post("inspection_category", true);
                $inspector_id= $this->input->post("inspector_id", true);
                $start_date = $this->input->post("start_date_time", true);
                $due_date = $this->input->post("due_date", true);
                $areas = $this->input->post("area_id", true);
                $task_notes = (isset($_POST["task_notes"]) && $_POST["task_notes"]!="")?customSanitize($this->input->post("task_notes", true)):"";
                $priority = $this->input->post("priority", true);
                $inspection_type_id = $this->input->post("inspection_type_id", true);



                $start_time = explode(" ",$start_date );
                $due_time = explode(" ",$due_date );


                if(isset($_POST["coinspector"]) && $_POST["coinspector"]!="")
                {
                    $inspectionType = "co-inspection";
                    $InspectorsIDs =  explode(",",$_POST["coinspector"]);
                }
                $InspectorsIDs[] =  $inspector_id;

                $start_date_time  = $start_time[0]." ".date("H:i", strtotime( $start_time[1].":00 ".$start_time[2]));
                $due_date_time  = $due_time[0]." ".date("H:i", strtotime( $due_time[1].":00 ".$due_time[2]));

                $questionListData = $this->sql_model->get_table_colums('questionnaire_list', 'id', ' WHERE category_id=' . $category_id . '', true);

                if(is_array($areas) && count($areas) > 0)
                {
                    foreach ($areas as $areaID)
                    {
                        $areaData  = $this->sql_model->get_table_colums("areas", "area_name", " WHERE id = ".$areaID."", true);



                        $companiesListingByArea = $this->sql_model->get_table_colums("companies", "id", "  WHERE area_id = ".$areaID." AND is_closed=0");


                        if(is_array($companiesListingByArea) && count($companiesListingByArea) >0)
                        {
                            foreach ($companiesListingByArea as $companyByArea)
                            {
                                $fieldArray =  array('company_id'=>$companyByArea["id"], 'list_id'=>$questionListData['id'],
                                    'task_notes'=>$task_notes, 'priority'=>$priority,
                                    'inspection_type_id'=>$inspection_type_id,
                                    'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                                    "inspection_type"=>$inspectionType, "group_id"=>$this->_group_id);
                                $taskID = $this->sql_model->insertRecord('tasks', $fieldArray);

                                if($taskID){

                                    $selectedInspectors = array_unique($InspectorsIDs);
                                    foreach($selectedInspectors as $InspectorID)
                                    {
                                        $this->sql_model->insertRecord("task_inspectors", array("taskID"=>$taskID, "inspectorID"=>$InspectorID));

                                    }
                                    $this->sql_model->insertRecord("area_tasks", array("taskID"=>$taskID, "areaID"=>$areaID));
                                    $insertFlag = true;
                                }

                            }


                            $areaSelectedInspectors = array_unique($InspectorsIDs);
                            foreach($areaSelectedInspectors as $InspectorID)
                            {
                                //send notifications
                                $insData = $this->sql_model->get_table_colums("inspectors", "first_name, device_token, active_lang", " WHERE id = ".$InspectorID."", true);

                                if(is_array($insData) && $insData["device_token"]!="")
                                {
                                    $msg = 'Area  "'.$areaData["area_name"].'" has been assigned to you';
                                    if($insData["active_lang"] =="arabic")
                                    {
                                        $msg = 'Area  "'.$areaData["area_name"].'" has been assigned to you';
                                    }
                                    $badgeNo = $this->admin_model->calculateBadgeNumber($InspectorID);

                                    //comment  notifications on local
                                    $this->sql_model->sendNotifications($insData["device_token"], $msg, $badgeNo);

                                    $noti_msg ='Area  "'.$areaData["area_name"].'" has been assigned to you';
                                    $noti_msg_ar ='Area  "'.$areaData["area_name"].'" has been assigned to you';
                                    $this->sql_model->insertRecord("notifications", array("user_id"=>$InspectorID,  "msg"=>$noti_msg, "msg_ar"=>$noti_msg_ar));
                                }

                            }

                        }else{
                            $areaMissingFlag= true;
                        }


                    }
                }

                if ($insertFlag) {

                    $this->_data['msg'] = lang("area_task_added_response");
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("area_task_added_response"));
                    redirect("/admin/task/add_area_task/");

                } else {
                    if($areaMissingFlag){
                        $this->_data['msg'] = "No establishment found in selected area!";
                    }else{
                        $this->_data['msg'] = "There is something wrong, try again";
                    }
                    $this->_data['response'] = "error";
                }
            }
        }


        $insCond = "";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id=".$this->_group_id."";
        }else{
            $insCond = " WHERE group_id = ".$this->_group_id."";
        }

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data['inspectors'] =  $this->admin_model->get_table_colums('inspectors', "id, concat(first_name, ' ', last_name)as 'name'", $insCond." order by first_name ASC");

        $this->_data['categories'] =  $this->admin_model->get_table_colums('company_types', "*", " WHERE group_id=".$this->_group_id."");
        $this->_data['questionnaire_list'] =  $this->admin_model->get_table_colums('questionnaire_list');
        $this->_data['areas'] =  $this->admin_model->get_table_colums('areas');
        // $this->_data['companies'] = $this->sql_model->get_table_colums('companies');

        $colums = " id, group_name";
        if($this->session->userdata("site_lang") == "arabic")
            $colums = " id, group_name_arabic as group_name";

        $this->_data['groups'] = $this->sql_model->get_table_colums('groups', $colums);
        $this->_data['inspection_types'] = $this->sql_model->get_table_colums('inspection_types');


        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/questions/add_area_task', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

     //zone assignment
    function add_zone_task()
    {
        $this->_data["Permits"] = "";

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] == "POST"){


            if (!isset($_POST["inspector_id"]) ||  $this->input->post("zone_id", true) == ""   || $this->input->post("due_date", true) == "" || $this->input->post("start_date_time", true) =="" ) {
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
                $this->_data['data'] = $_POST;
            } else {
                $insertFlag =  false;
                $zone_id = $this->input->post("zone_id", true);
                $inspectorIDs = $this->input->post("inspector_id", true);
                $start_date_time = $this->input->post("start_date_time", true);
                $due_date = $this->input->post("due_date", true);

                if($inspectorIDs!="")
                {
                    $insID = explode(",", $inspectorIDs);
                    foreach ($insID as $inspector)
                    {
                        $fieldArray = array("zone_id"=>$zone_id, "inspector_id"=>$inspector,
                            "start_date"=>$start_date_time, "due_date"=>$due_date);
                        if($this->sql_model->insertrecord("zone_assignment", $fieldArray)){
                            $insertFlag= true;
                        }
                    }
                }

                if ($insertFlag) {

                    $this->_data['msg'] = lang("zone_task_added_response");
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("zone_task_added_response"));
                    redirect("/admin/task/add_zone_task/");

                } else {
                    $this->_data['msg'] = "There is something wrong, try again";
                    $this->_data['response'] = "error";
                }


            }
        }


        $insCond = "";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id=".$this->_group_id."";
        }else{
            $insCond = " WHERE group_id = ".$this->_group_id."";
        }

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data['inspectors'] =  $this->admin_model->get_table_colums('inspectors', "id, concat(first_name, ' ', last_name)as 'name'", $insCond." order by first_name ASC");

        $this->_data['zones'] =  $this->admin_model->get_table_colums("zones", "*", " WHERE zone_status='active'");
        // $this->_data['companies'] = $this->sql_model->get_table_colums('companies');

        $this->_data['groups'] = $this->sql_model->get_table_colums('groups');

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/questions/add_zone_task', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function edit_zone_task($assignedID="")
    {


        if(isset($_SERVER["REQUEST_METHOD"]) &&  $_SERVER["REQUEST_METHOD"] == "POST"){

			
			$assignedID = $this->input->post("id", true);
			

            if (!isset($_POST["inspector_id"]) ||  $this->input->post("zone_id", true) == ""   || $this->input->post("due_date", true) == "" || $this->input->post("start_date_time", true) =="" ) {
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
                $this->_data['data'] = $_POST;
            } else {
                $insertFlag =  false;
                $zone_id = $this->input->post("zone_id", true);
                $inspectorID = $this->input->post("inspector_id", true);
                $start_date_time = $this->input->post("start_date_time", true);
                $due_date = $this->input->post("due_date", true);

				
				$fieldArray = array("zone_id"=>$zone_id, "inspector_id"=>$inspectorID,
                    "start_date"=>$start_date_time, "due_date"=>$due_date);
                       
               

                if ($this->sql_model->updateRecord("zone_assignment", $fieldArray, array("id"=>$assignedID))) {

                    $this->_data['msg'] = lang("zone_task_updated_response");
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("zone_task_updated_response"));
                    redirect("/admin/task/edit_zone_task/".$assignedID);

                } else {
                    $this->_data['msg'] = "There is something wrong, try again";
                    $this->_data['response'] = "error";
                }


            }
        }


        $insCond = "";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id=".$this->_group_id."";
        }else{
            $insCond = " WHERE group_id = ".$this->_group_id."";
        }

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['inspectors'] =  $this->admin_model->get_table_colums('inspectors', "id, concat(first_name, ' ', last_name)as 'name'", $insCond." order by first_name ASC");
        $this->_data['zones'] =  $this->admin_model->get_table_colums('zones');

        $this->_data["data"] = $this->sql_model->get_table_colums("zone_assignment", "*", " WHERE id = ".$assignedID."", true);

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/questions/edit_zone_task', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }


    function assignTaskByMap()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $establishmentIDs = array();
            $specialGroupEstablishments = array();
            $inspection_typeID = (isset($_POST['inspection_type_id']))?customSanitize($this->input->post("inspection_type_id", true)):"";
            $establishmentID = (isset($_POST['establishment_id']))?$this->input->post("establishment_id", true):"";
            $inspectorIDs = (isset($_POST['inspector_id']))?$this->input->post("inspector_id", true):"";
            $categoryID = (isset($_POST['categoryID']) && is_numeric($_POST['categoryID']))?customSanitize($this->input->post("categoryID", true)):"";
            $start_date = (isset($_POST['start_date_time']))?$this->input->post("start_date_time", true):"";
            $due_date = (isset($_POST['due_date']))?$this->input->post("due_date", true):"";
            $task_notes = (isset($_POST['task_notes']))?$this->input->post("task_notes", true):"";
            $priority = (isset($_POST['priority']))?$this->input->post("priority", true):"";

            /* $establishmentID = $_POST['establishment_id'];
             $categoryID = $_POST['categoryID'];
             $inspectorIDs = $_POST['inspector_id'];
             $start_date = $_POST['start_date_time'];
             $due_date = $_POST['due_date'];
             $task_notes = $_POST['task_notes'];
             $priority = $_POST['priority'];*/
            $inspectionType = "single-task";
            $taskType =  (isset($_POST["type"]))?$this->input->post("type", true):"";
            $specialGroupEstablishments =  (isset($_POST["specialGroupInspection"]))?json_decode($this->input->post("specialGroupInspection", true) , true):"";
            $incidentID = (isset($_POST["incidentID"]))?$_POST["incidentID"]:"";
            $licenseIdsForPermit = array();
            $inspectorCount = 0;
            $establishmentCount = 0;
            $insertFlag = false;

            if(!is_array($inspectorIDs) && $inspectorIDs!="")
            {
                $inspectorIDs = array($inspectorIDs);
            }


            if(!is_array($establishmentID) && $establishmentID!="")
            {
                $establishmentIDs = array($establishmentID);
            }else if(is_array($establishmentID))
            {
                $establishmentIDs =  $establishmentID;
            }


            if(count($establishmentIDs)==0 || count($inspectorIDs)==0 || $start_date==""  || $due_date=="")
            {
                $this->_data["response"] = "error";
                $this->_data["msg"] = lang("label_mandatory_field");
            }
            else
            {
                $inspectorCount = count($inspectorIDs);
                $establishmentCount =  count($establishmentIDs);

                $start_time = explode(" ", $start_date);
                $due_time = explode(" ", $due_date);
                $start_date_time = $start_time[0] . " " . date("H:i", strtotime($start_time[1] . ":00 " . $start_time[2]));
                $due_date_time = $due_time[0] . " " . date("H:i", strtotime($due_time[1] . ":00 " . $due_time[2]));

                $questionListData = $this->sql_model->get_table_colums('questionnaire_list', 'id', ' WHERE category_id=' . $categoryID . '', true);



                if($taskType == "group" && count($specialGroupEstablishments)>0)
                {
                    foreach($specialGroupEstablishments as $selectedEstablishments)
                    {
                        if(is_array($selectedEstablishments) && count($selectedEstablishments) >0 )
                        {
                            foreach($selectedEstablishments as $selectedEst)
                            {


                                $companyData = $this->sql_model->get_table_colums("companies", "company_name, company_name_arabic, license_info ", " WHERE id = ".$selectedEst["establishmentID"]."", true);

                                $licenseIdsForPermit[] = array("licenseNo"=>$companyData["license_info"],"companyID"=>$selectedEst["establishmentID"] );


                                $fieldArray = array( 'group_id'=>$this->_group_id, 'company_id'=>$selectedEst["establishmentID"], 'list_id'=>$questionListData['id'],  'task_notes'=>$task_notes, 'priority'=>$priority, 'inspection_type_id'=>$inspection_typeID, 'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time , "inspection_type"=>$inspectionType);
                                $taskID = $this->sql_model->insertRecord('tasks', $fieldArray);
                                if($taskID)
                                {
                                    $insData = $this->sql_model->get_table_colums("inspectors", "first_name, device_token, active_lang", " WHERE id = ".$selectedEst["inspectorID"]."", true);

                                    $this->sql_model->insertRecord("task_inspectors", array("taskID"=>$taskID, "inspectorID"=>$selectedEst["inspectorID"]));
                                    if(is_array($insData) && $insData["device_token"]!="")
                                    {

                                        $msg = $insData["first_name"].", ".$companyData["company_name"]." inspection task has been assigned to you.";
                                        if($insData["active_lang"] =="arabic")
                                        {
                                            $msg = "   تم تعيينك لمهمة تفتيش ".$companyData["company_name_arabic"];

                                        }
                                        $badgeNo = $this->admin_model->calculateBadgeNumber($selectedEst["inspectorID"]);
                                        $this->sql_model->sendNotifications($insData["device_token"], $msg, $badgeNo);
                                        $noti_msg = $companyData["company_name"]." inspection task has been assigned to you.";
                                        $noti_msg_ar = "   تم تعيينك لمهمة تفتيش ".$companyData["company_name_arabic"];
                                        $this->sql_model->insertRecord("notifications", array("user_id"=>$selectedEst["inspectorID"], "task_id"=>$taskID, "msg"=>$noti_msg, "msg_ar"=>$noti_msg_ar));
                                    }
                                    $insertFlag = true;
                                }

                            }
                        }
                    }

                }
                else
                {

                    if(($inspectorCount > 1 && $establishmentCount ==1) || $taskType == "co-inspection")
                    {
                        $inspectionType = "co-inspection";
                    }

                    foreach($establishmentIDs as $establishmentID)
                    {
                        $companyData = $this->sql_model->get_table_colums("companies", "company_name, company_name_arabic, license_info ", " WHERE id = ".$establishmentID."", true);


                        $licenseIdsForPermit[] = array("licenseNo"=>$companyData["license_info"],"companyID"=>$establishmentID );




                        $fieldArray = array( 'group_id'=>$this->_group_id, 'company_id'=>$establishmentID, 'list_id'=>$questionListData['id'],  'task_notes'=>$task_notes, 'priority'=>$priority, 'inspection_type_id'=>$inspection_typeID, 'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time , "inspection_type"=>$inspectionType);

                        if($incidentID!="")
                        {
                            $fieldArray["incidentID"] = $incidentID;
                        }

                        $taskID = $this->sql_model->insertRecord('tasks', $fieldArray);
                        if($taskID)
                        {
                            foreach($inspectorIDs as $InspectorID)
                            {
                                $this->sql_model->insertRecord("task_inspectors", array("taskID"=>$taskID, "inspectorID"=>$InspectorID));

                                $insData = $this->sql_model->get_table_colums("inspectors", "first_name, device_token, active_lang", " WHERE id = ".$InspectorID."", true);

                                if(is_array($insData) && $insData["device_token"]!="")
                                {

                                    $msg = $companyData["company_name"]." inspection task has been assigned to you.";
                                    if($insData["active_lang"] =="arabic")
                                    {
                                        $msg = "   تم تعيينك لمهمة تفتيش ".$companyData["company_name_arabic"];

                                    }

                                    $badgeNo = $this->admin_model->calculateBadgeNumber($InspectorID);
                                    $this->sql_model->sendNotifications($insData["device_token"], $msg, $badgeNo);


                                    $noti_msg = $companyData["company_name"]." inspection task has been assigned to you.";
                                    $noti_msg_ar = "   تم تعيينك لمهمة تفتيش ".$companyData["company_name_arabic"];

                                    $this->sql_model->insertRecord("notifications", array("user_id"=>$InspectorID, "task_id"=>$taskID, "msg"=>$noti_msg, "msg_ar"=>$noti_msg_ar));
                                }

                            }
                            $insertFlag = true;
                        }

                    }

                }


                if ($insertFlag) {

                    if(is_array($licenseIdsForPermit) && count($licenseIdsForPermit) >0)
                    {
                        $request = json_encode(array("Licenses" => $licenseIdsForPermit, "Type"=>"General"));
                        $this->sql_model->insertRecord("epermit_queue", array("request"=>$request));
                    }
                    $this->_data['response'] = "success";
                    $this->_data['msg'] =lang("label_d_task_added");
                } else {
                    $this->_data["response"] = "error";
                    $this->_data["msg"] = "Something is wrong!";
                }

            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }
    function edit_task($id='', $reschedule='')
    {
        if($id!="" && is_numeric($id))
        {
            if (isset($_POST['inspector_id']) && is_numeric($_POST['inspector_id']) && isset($_POST['id']) && is_numeric($_POST['id'])) {

                if ($_POST['inspector_id'] == "" ||  (!isset($_POST['establishment_id']) &&  !isset($_POST['epermit_id'])) ) {
                    $this->_data['msg'] = lang("label_mandatory_field");
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;
                } else {

                    $CategoryData =  array();
                    $questionListData = array();
                    $isDST_Checklist=false;
                    $insertFlag = false;
                    $inspectionType = "single-task";
                    $InspectorsIDs = array();
                    $companies = (isset($_POST["establishment_id"]))?$this->input->post("establishment_id", true):$this->input->post("epermit_id", true);

                    $id= (isset($_POST['id']) && $_POST['id']!="" && is_numeric($_POST['id']))?$this->input->post("id", true):"";
                    $category_id= (isset($_POST['category_id']) && $_POST['category_id']!="" && is_numeric($_POST['category_id']))?$this->input->post("category_id", true):"";
                    $inspector_id= (isset($_POST['inspector_id']) && $_POST['inspector_id']!="" && is_numeric($_POST['inspector_id']))?$this->input->post("inspector_id", true):"";
                    $start_date= (isset($_POST['start_date_time']) && $_POST['start_date_time']!="")?$this->input->post("start_date_time", true):"";
                    $due_date= (isset($_POST['due_date']) && $_POST['due_date']!="")?$this->input->post("due_date", true):"";
                    $inspection_category= (isset($_POST['inspection_category']) && $_POST['inspection_category']!="")?$this->input->post("inspection_category", true):"";

                    $task_notes = (isset($_POST['task_notes']) && $_POST['task_notes']!="")?customSanitize($this->input->post("task_notes", true)):"";
                    $priority = (isset($_POST['priority']) && $_POST['priority']!="" && is_numeric($_POST['priority']))?customSanitize($this->input->post("priority", true)):"";
                    $inspection_type_id = (isset($_POST['inspection_type_id']) && $_POST['inspection_type_id']!="" && is_numeric($_POST['inspection_type_id']))?customSanitize($this->input->post("inspection_type_id", true)):"";
                    $additional_notes = (isset($_POST['additional_notes']) && $_POST['additional_notes']!="")?customSanitize($this->input->post("additional_notes", true)):"";
                    
                    if($additional_notes!= "")
                    {
                        $additional_notes = trim(preg_replace('/\s+/', ' ', $additional_notes));
                    }
                    
                    if($task_notes!= "")
                    {
                        $task_notes = trim(preg_replace('/\s+/', ' ', $task_notes));
                    }
                    
                    

                    if($category_id != "" && $category_id > 0)
                    {
                        $CategoryData = $this->sql_model->get_table_colums('company_types', '*', ' WHERE id='.$category_id.'', true);
                        if(isset($CategoryData["is_dst_category"]) && $CategoryData["is_dst_category"]!="" && is_numeric($CategoryData["is_dst_category"]) && $CategoryData["is_dst_category"] >0)
                        {
                            $isDST_Checklist= true;
                        }
                    }
                   


                    $start_time = explode(" ",$start_date );
                    $due_time = explode(" ",$due_date );

                    if(isset($_POST["coinspector"]) && is_array($_POST["coinspector"]) && count($_POST["coinspector"])>0)
                    {
                        $inspectionType = "co-inspection";
                        $InspectorsIDs =  $_POST["coinspector"];
                    }

                    $InspectorsIDs[] =  $inspector_id;

                    $start_date_time  = $start_time[0]." ".date("H:i", strtotime( $start_time[1].":00 ".$start_time[2]));
                    $due_date_time  = $due_time[0]." ".date("H:i", strtotime( $due_time[1].":00 ".$due_time[2]));

                    if($category_id!= "" && $category_id > 0)
                    {
                        $questionListData = $this->sql_model->get_table_colums('questionnaire_list', 'id', ' WHERE category_id='.$category_id.'', true);
                    }
                   
                    $this->sql_model->deleteRecord("task_inspectors", array("taskID"=>$id));

                    foreach($companies as $key=>$companyID)
                    {
                        $company = ($inspection_category=="general")?$companyID:$key;
                        $epermitID = ($inspection_category=="epermit")?$companyID:"";

                        $fieldArray = array('company_id'=>$company, 
                            'task_notes'=>$task_notes, 'priority'=>$priority,
                            'inspection_type_id'=>$inspection_type_id, 'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time, "inspection_type"=>$inspectionType, "additional_notes"=>$additional_notes);

                        if(isset($questionListData["id"]) && $questionListData["id"]!= "" && $questionListData["id"] > 0)
                        {
                            $fieldArray["list_id"] = $questionListData['id'];
                        }
                        if($epermitID!=""){
                            $fieldArray["permit_ID"] =$epermitID;
                        }

                        if($this->sql_model->updateRecord('tasks', $fieldArray, array('id'=>$id)))
                        {

                            $this->sql_model->deleteRecord("dst_task_questions", array("task_id"=>$id));
                            //check if checklist is DST

                            //check if checklist is DST
                            if(isset($isDST_Checklist) && $isDST_Checklist==true)
                            {
                                $dst_task_questions = array();
                                $EstablishmentClassification = "";
                                $ClassificationData = $this->sql_model->get_table_colums('hotel_classifications', '*', ' WHERE establishmentID='.$company.'');
                                $EstablishmentACList = $this->admin_model->getEstablishmentACList($company);

                                if(isset($ClassificationData[0]["classification"]) && $ClassificationData[0]["classification"]!="")
                                {
                                    if(isset($ClassificationData[0]["classification"]) && $ClassificationData[0]["classification"]!="" &&  isset($ClassificationData[1]["classification"]) && $ClassificationData[1]["classification"]!="")
                                    {

                                        $classification1 = strtolower($ClassificationData[0]["classification"]);
                                        // $classification2 = strtolower($ClassificationData[1]["classification"]);
                                        if($classification1=="1 star" || $classification1=="2 star" || $classification1=="3 star" || $classification1=="4 star" || $classification1=="5 star")
                                        {
                                            $EstablishmentClassification= $ClassificationData[0]["classification"];
                                        }else
                                        {
                                            $EstablishmentClassification= $ClassificationData[1]["classification"];
                                        }

                                    }else
                                    {
                                        $EstablishmentClassification = $ClassificationData[0]["classification"];
                                    }

                                }



                                if(isset($EstablishmentClassification) && $EstablishmentClassification!="" && isset($EstablishmentACList) && is_array($EstablishmentACList) && count($EstablishmentACList) >0)
                                {
                                    $classificationGradeData = explode(" ", $EstablishmentClassification);
                                    $classificationGrade = (isset($classificationGradeData[0]) && $classificationGradeData[0]!="")?$classificationGradeData[0]:"";

                                    if(isset($classificationGrade) && $classificationGrade!="")
                                    {
                                        $DST_QuestionsList =  $this->admin_model->getDST_QuestionsList();




                                        if(isset($DST_QuestionsList) && is_array($DST_QuestionsList) && count($DST_QuestionsList) > 0)
                                        {
                                            foreach ($DST_QuestionsList as $dsk_question)
                                            {
                                                $dst_cat_title = (isset($dsk_question["title"]) && $dsk_question["title"]!="")?$dsk_question["title"]:"";
                                                if(isset($dst_cat_title) && $dst_cat_title!="")
                                                {

                                                    if(($this->checkIfACIsSame($EstablishmentACList, "5510001"))  && $dst_cat_title=="Hotel 5-4-3-2-1-B" && (($classificationGrade>0 && $classificationGrade <=5) || strtolower($classificationGrade)=="budget" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510006")) &&  $dst_cat_title=="Resort 5-4-3" && ($classificationGrade>2 && $classificationGrade <=5))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510001")) &&  $dst_cat_title=="Hotel 5-4" && ($classificationGrade>3 && $classificationGrade <=5))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510006")) &&  $dst_cat_title=="Resort 5-4" && ($classificationGrade>3 && $classificationGrade <=5))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510001")) && $dst_cat_title=="Hotel 3" && ($classificationGrade==3))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510006")) &&  $dst_cat_title=="Resort 3" && ($classificationGrade==3))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510001")) &&  $dst_cat_title=="Hotel 2-1-B" && ($classificationGrade==1 || $classificationGrade==2 || strtolower($classificationGrade)=="budget" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510001")) &&  $dst_cat_title=="Hotel 3-2-1-B" && ( ($classificationGrade >=1 && $classificationGrade<=3 ) || strtolower($classificationGrade)=="budget" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510003")) &&  $dst_cat_title=="Hotel Apartment D-SP-ST" && (strtolower($classificationGrade) =="deluxe" || strtolower($classificationGrade) =="standard"|| strtolower($classificationGrade) =="superior" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510003")) &&  $dst_cat_title=="Hotel Apartment Deluxe" && (strtolower($classificationGrade) =="deluxe" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510003")) &&  $dst_cat_title=="Hotel Apartment Superior" && (strtolower($classificationGrade) =="superior" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510003")) &&  $dst_cat_title=="Hotel Apartment Standard" && (strtolower($classificationGrade) =="standard" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510003")) &&  $dst_cat_title=="Hotel Apartment ST" && (strtolower($classificationGrade) =="standard" ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510003")) &&  $dst_cat_title=="Hotel Apartment Superior and Standard" && (strtolower($classificationGrade) =="standard"  || strtolower($classificationGrade) =="superior"  ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510002")) &&  $dst_cat_title=="Guest House D-ST" && (strtolower($classificationGrade) =="standard" || strtolower($classificationGrade) =="deluxe"  ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                    else if(($this->checkIfACIsSame($EstablishmentACList, "5510002")) &&  $dst_cat_title=="Guest House Superior and Standard" && (strtolower($classificationGrade) =="standard" || strtolower($classificationGrade) =="superior"  ))
                                                    {
                                                        $dst_task_questions[] = $dsk_question["question_id"];
                                                    }
                                                }


                                            }

                                            if(isset($dst_task_questions) && is_array($dst_task_questions) && count($dst_task_questions) > 0)
                                            {
                                                $dst_task_question_list =  array_unique($dst_task_questions);

                                                foreach ($dst_task_question_list as $dst_question_id)
                                                {
                                                    $this->sql_model->insertRecord("dst_task_questions", array("task_id"=>$id, "question_id"=>$dst_question_id));
                                                }
                                            }



                                        }
                                    }

                                    $this->sql_model->updateRecord("tasks", array("selected_classification"=>$EstablishmentClassification), array("id"=>$id));


                                }else
                                {
                                    $dstQuestionListing = $this->sql_model->get_table_colums('questions', 'id', ' WHERE list_id='.$questionListData["id"].'');
                                    if(isset($dstQuestionListing) && is_array($dstQuestionListing) && count($dstQuestionListing) > 0)
                                    {
                                        foreach ($dstQuestionListing as $question)
                                        {
                                            $this->sql_model->insertRecord("dst_task_questions", array("task_id"=>$id, "question_id"=>$question["id"]));

                                        }
                                    }
                                }
                            }


                            $selectedInspectors = array_unique($InspectorsIDs);
                            foreach($selectedInspectors as $InspectorID)
                            {
                                $this->sql_model->insertRecord("task_inspectors", array("taskID"=>$id, "inspectorID"=>$InspectorID));

                                //send notifications
                                $insData = $this->sql_model->get_table_colums("inspectors", "first_name, device_token, active_lang", " WHERE id = ".$InspectorID."", true);

                                if(is_array($insData) && $insData["device_token"]!="")
                                {
                                    $companyData = $this->sql_model->get_table_colums("companies", "company_name, company_name_arabic", " WHERE id = ".$company."", true);

                                    $msg = $companyData["company_name"]." inspection task has been assigned to you.";
                                    if($insData["active_lang"] =="arabic")
                                    {
                                        $msg = "   تم تعيينك لمهمة تفتيش ".$companyData["company_name_arabic"];

                                    }

                                    $badgeNo = $this->admin_model->calculateBadgeNumber($InspectorID);
                                    $this->sql_model->sendNotifications($insData["device_token"], $msg, $badgeNo);

                                    $noti_msg = $companyData["company_name"]." inspection task has been assigned to you.";
                                    $noti_msg_ar = "   تم تعيينك لمهمة تفتيش ".$companyData["company_name_arabic"];
                                    $this->sql_model->insertRecord("notifications", array("user_id"=>$InspectorID, "task_id"=>$id, "msg"=>$noti_msg, "msg_ar"=>$noti_msg_ar));
                                }

                            }
                            $insertFlag = true;
                        }


                    }



                    /*foreach($companies as $key=>$company)
                    {

                        $fieldArray = array('company_id'=>$company, 'list_id'=>$questionListData['id'], 'inspector_id'=>$inspector_id, 'auditor_id'=>$auditor_id, 'task_notes'=>$_POST['task_notes'], 'priority'=>$_POST['priority'], 'inspection_type_id'=>$_POST['inspection_type_id'], 'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time);
                        if($this->sql_model->updateRecord('tasks', $fieldArray, array('id'=>$id)))
                            $insertFlag = true;

                    }*/

                    if ($insertFlag) {
                        $this->_data['msg'] = lang("label_t_v7");
                        $this->_data['response'] = "success";
                        $this->session->set_flashdata("success", lang("label_t_v7"));
                        redirect("/admin/task/edit_task/".$id);

                    } else {
                        $this->_data['msg'] = "There is something wrong, try again";
                        $this->_data['response'] = "error";
                    }
                }
            }

            $task_data = $this->admin_model->get_table_colums('tasks', "id", " WHERE id = ".$id."", true);
            $this->_data["is_package_task"] = "no";

            $packageTask = $this->admin_model->get_table_colums("hh_task_packages", "id", " WHERE taskID = ".$id."", true);
             if(isset($packageTask["id"]) && $packageTask["id"]!=""){
                 $this->_data["is_package_task"] = "yes";
             }

            if(is_array($task_data) && count($task_data) >0){
                $inspectorID = "";
                $assignedInspectors = array();

                $this->_data['reschedule'] = $reschedule;
                $this->_data['id'] =  $id;
                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

                $insCond = "";
                if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
                {
                    $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id=".$this->_group_id."";
                }else{
                    $insCond = " WHERE group_id = ".$this->_group_id."";
                }

               /* $insCond = "";
                if($this->_admin_profile["role"] =="hos")
                {
                    $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]."";
                }*/

                $this->_data['inspectors'] =  $this->admin_model->get_table_colums('inspectors', "id, concat(first_name, ' ', last_name)as 'name'", $insCond." order by first_name asc");


                $this->_data['data'] =  $this->admin_model->getTaskDetailById($id);

                
               
                $task_Inspectors =  $this->admin_model->getTaskInspectors($id);
                foreach($task_Inspectors as $key=>$tIns)
                {
                    if($key==0)
                        $inspectorID  =  $tIns['id'];
                    else
                        $assignedInspectors[] =  $tIns['id'];
                }

                $this->_data["inspectorID"] = $inspectorID;
                $this->_data["assignedInspectors"] = $assignedInspectors;

                $this->_data['categories'] =  $this->admin_model->get_table_colums('company_types', "*", " WHERE group_id=".$this->_group_id."");


                //$this->_data['categories'] =  $this->admin_model->get_table_colums('company_types');
                $this->_data['questionnaire_list'] =  $this->admin_model->get_table_colums('questionnaire_list');
                // $this->_data['companies'] = $this->sql_model->get_table_colums('companies');
                $colums = " id, group_name";
                if($this->session->userdata("site_lang") == "arabic")
                    $colums = " id, group_name_arabic as group_name";
                $this->_data['groups'] = $this->sql_model->get_table_colums('groups', $colums);
                $this->_data['inspection_types'] = $this->sql_model->get_table_colums('inspection_types');


                $this->load->view('admin/header', $this->_data);
                $this->load->view('admin/questions/edit_task', $this->_data);
                $this->load->view('admin/footer', $this->_data);
            }else{
                echo "Access denied";
            }


        }
        else
        {
            echo "Access denied";
        }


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

    function approve_task($id='')
    {
        $this->load->view('admin/404');

    }

    function assign_task_to_company()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $auditor_id = "";
            $company_id = (isset($_POST["company_id"]) && $_POST["company_id"]!="" && is_numeric($_POST["company_id"]))?$this->input->post('company_id'):"";
            $inspector_id = (isset($_POST["inspector_id"]) && $_POST["inspector_id"]!="" && is_numeric($_POST["inspector_id"]))?$this->input->post('inspector_id'):"";
            $auditor_id = (isset($_POST["auditor_id"]) && $_POST["auditor_id"]!="" && is_numeric($_POST["auditor_id"]))?$this->input->post('auditor_id'):"";

            if($company_id!="" && $inspector_id!="")
            {
                $data = $this->sql_model->get_table_colums('companies', "*", " WHERE id=" . $company_id . "", true);
                $inspector_data  = $this->sql_model->get_table_colums('inspectors', "*", " WHERE id=" . $inspector_id . "", true);
                if (is_array($data) && count($data) > 0) {
                    $list_data =   $this->sql_model->get_table_colums('questionnaire_list', "*", " WHERE category_id=" . $data['type_id'] . "");

                    if (is_array($list_data) && count($list_data) > 0) {
                        foreach ($list_data as $task_list) {
                            $task_name = $task_list['list_title'];

                            $role = "admin";
                            if($this->_admin_profile['role'] =="manager")
                                $role = "manager";

                            $filed_data = array('group_id'=>$this->_group_id, 'company_id' => $company_id, 'list_id' => $task_list['id'], 'inspector_id' => $inspector_id, 'auditor_id'=>$auditor_id,  'task_name' => $task_name, 'due_date' => date('Y-m-d', time()), 'created_by'=>$role);
                            if ($this->sql_model->insertRecord('tasks', $filed_data)) {
                                $this->_data['response'] = "success";
                            } else {
                                $this->_data['response'] = 'error';
                            }
                        }
                        $push_msg = $data['company_name']." tasks has been assigned to you";

                        $total_task = $this->sql_model->countRecord('tasks', 'id', " WHERE task_status='notstarted' AND inspector_id=" . $inspector_id . "");
                        $this->_data['total_task'] = $total_task;
                        $this->sql_model->sendNotifications($inspector_data['device_token'], $push_msg, $total_task);

                    } else {
                        $this->_data['response'] = 'error';
                    }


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

    function unassign_task_to_company()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $company_id = (isset($_POST["company_id"]) && $_POST["company_id"]!="" && is_numeric($_POST["company_id"]))?$this->input->post('company_id'):"";
            $inspector_id = (isset($_POST["inspector_id"]) && $_POST["inspector_id"]!="" && is_numeric($_POST["inspector_id"]))?$this->input->post('inspector_id'):"";

            if($company_id!="" && $inspector_id!="")
            {

                if ($this->sql_model->deleteRecord('tasks', array('company_id' => $company_id, 'inspector_id' => $inspector_id, 'task_status' => 'notstarted'))) {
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
    function get_group_by_company_id()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $company_id = (isset($_POST["company_id"]) && $_POST["company_id"]!="" && is_numeric($_POST["company_id"]))?$this->input->post('company_id'):"";
            //$company_id = $this->input->post('company_id');
            if($company_id!="")
            {
                $data = $this->sql_model->get_table_colums('companies', "ig_id", " WHERE id=" . $company_id . "", true);
                if (is_array($data) && count($data) > 0) {
                    $group_data  = $this->sql_model->get_table_colums('groups', "*", " WHERE id=" . $data['ig_id'] . "", true);
                    $this->_data['data'] = $group_data;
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
    /* function getTaskByLicenseNo()
     {
         $start_date = $this->input->post('start_date');
         $end_date = $this->input->post('end_date');
         $type = $this->input->post('type');
         $this->_data['status'] = $type;
         $this->_data['data'] = $this->admin_model->get_task_list_by_status($type, '', '', '',  $start_date, $end_date);
         $this->load->view('admin/questions/inspector_task_list_ajax', $this->_data);
     }*/

    function get_list_by_category_id()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $category_id = (isset($_POST["category_id"]) && $_POST["category_id"]!="" && is_numeric($_POST["category_id"]))?$this->input->post('category_id'):"";
            //  $category_id = $this->input->post('category_id');

            if($category_id!=""){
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
        }else{
            echo "Access denied";
        }

    }

    function get_inspector_by_group_id()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $group_id = (isset($_POST["group_id"]) && $_POST["group_id"]!="" && is_numeric($_POST["group_id"]))?$this->input->post('group_id'):"";
            // $group_id = $this->input->post('group_id');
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

    /*
     * Assign Task by map
     * **/

    function assigTaskToInspectorByMap()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $insertFlag = false;
            $companies = (isset($_POST['establishment_id']) && is_array($_POST['establishment_id']))?$this->input->post("establishment_id"):"";
            $inspector_id = (isset($_POST['category_id']) && $_POST['category_id']!="" && is_numeric($_POST['category_id']))?$this->input->post("category_id"):"";
            $category_id = (isset($_POST['inspector_id']) && $_POST['inspector_id']!="" && is_numeric($_POST['inspector_id']))?$this->input->post("inspector_id"):"";
            $start_date = (isset($_POST['start_date_time']) && $_POST['start_date_time']!="" )?$this->input->post("start_date_time"):"";
            $due_date = (isset($_POST['due_date']) && $_POST['due_date']!="" )?$this->input->post("due_date"):"";
            if(is_array($companies) && count($companies) > 0 && $inspector_id!="" && $category_id!="" && $start_date!="" && $due_date!="")
            {
                $start_time = explode(" ",$start_date );
                $due_time = explode(" ",$due_date );




                $start_date_time  = $start_time[0]." ".date("H:i", strtotime( $start_time[1].":00 ".$start_time[2]));
                $due_date_time  = $due_time[0]." ".date("H:i", strtotime( $due_time[1].":00 ".$due_time[2]));


                $questionListData = $this->sql_model->get_table_colums('questionnaire_list', 'id', ' WHERE category_id='.$category_id.'', true);
                foreach($companies as $key=>$company)
                {

                    $fieldArray = array('group_id'=>$this->_group_id, 'company_id'=>$company, 'list_id'=>$questionListData['id'], 'inspector_id'=>$inspector_id, 'auditor_id'=>$inspector_id, 'task_notes'=>$_POST['task_notes'], 'priority'=>$_POST['priority'], 'inspection_type_id'=>$_POST['inspection_type_id'], 'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time);
                    if($this->sql_model->insertRecord('tasks', $fieldArray))
                        $insertFlag = true;

                }
            }

        }

    }

    /*
     * 2017-03-28
     * get driver info by ID
     * */
    function getDriverProfileByID()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";

            if($id!="" && is_numeric($id))
            {
                $driverData = $this->sql_model->get_table_colums('freelance_drivers', '*', " where id = ".$id."",  true);
                if(is_array($driverData) && count($driverData) > 0)
                {
                    if(isset($driverData["countryCode"]) && $driverData["countryCode"]!="")
                    {
                        $countryData =    $this->sql_model->get_table_colums('Countries', '*', " where Code='".$driverData["countryCode"]."'",  true);

                        if(isset($countryData["Name_AR"]) && isset($countryData["Name_EN"]))
                        {
                            $driverData["CountryName"] = $countryData["Name_EN"];
                            $driverData["CountryName_Arabic"] = $countryData["Name_AR"];
                        }
                    }

                    $this->_data["response"] = "success";
                    $this->_data["data"] =  $driverData;
                }else{
                    $this->_data["response"]= "error";
                }

            }
            else{
                $this->_data["response"] = "error";
            }
            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }


    function updateEstProDetails(){

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $fieldArray = array();
            $fieldArray["pro_name"] =  (isset($_POST["pro_name"]) && $_POST["pro_name"]!="")?$this->input->post("pro_name", true):"";
            $fieldArray["pro_email"] =  (isset($_POST["pro_email"]) && $_POST["pro_email"]!="")?$this->input->post("pro_email", true):"";
            $fieldArray["pro_contact_no"] =  (isset($_POST["pro_contact_no"]) && $_POST["pro_contact_no"]!="")?$this->input->post("pro_contact_no", true):"";
            $fieldArray["contact_designation"] =  (isset($_POST["contact_designation"]) &&  $_POST["contact_designation"]!="")?$this->input->post("contact_designation", true):NULL;
            $fieldArray["contact_provider_name"] = (isset($_POST["contact_provider_name"]) && $_POST["contact_provider_name"]!="")? $this->input->post("contact_provider_name", true):"";
            $fieldArray["contact_provided_by"] =  (isset($_POST["contact_provider_designation"]) &&  $_POST["contact_provider_designation"]!="")?$this->input->post("contact_provider_designation", true):NULL;

            $companyID = (isset($_POST["proCompanyID"]) && $_POST["proCompanyID"]!="" && is_numeric($_POST["proCompanyID"]))?$this->input->post("proCompanyID", true):"";

            if($companyID!=""){

                if($this->sql_model->updateRecord("companies", $fieldArray, array("id"=>$companyID))){

                    $designationEng = array("1"=>"Manager", "2"=>"Owner", "3"=>"PRO", "4"=>"Secretary", "5"=>"Others");
                    $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");

                    $contact_designation = "";
                    $provider_designation = "";


                    if($fieldArray["contact_designation"]!=""){
                        $contact_designation   = ($this->_data['site_lang'] == "english")?$designationEng[$fieldArray["contact_designation"]]:$designationArb[$fieldArray["contact_designation"]];
                    }

                    if( $fieldArray["contact_provided_by"]!=""){
                        $provider_designation =  ($this->_data['site_lang']=="english")?$designationEng[$fieldArray["contact_provided_by"]]:$designationArb[ $fieldArray["contact_provided_by"]];
                    }
                    $fieldArray["contact_designation"] = $contact_designation;
                    $fieldArray["contact_provided_by"] = $provider_designation;
                    $fieldArray["email_title"] = $contact_designation." ".lang('label_t_pro_email');
                    $fieldArray["contact_title"] = $contact_designation." ".lang('label_t_pro_contact');
                    $fieldArray["name_title"] = $contact_designation." ".lang('label_t_pro_name');

                    $this->_data["data"] =  $fieldArray;


                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] = "error";
                    $this->_data["msg"] = "There is something wrong, please contact IT Manager";
                }
            }else{
                $this->_data["response"] = "error";
                $this->_data["msg"] = "There is something wrong, please contact IT Manager";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";

        }

    }

    //show zone assignment listing

    private function getAssignedZoneListing($parameters= array()){


        $config = array();
        $config["base_url"] = base_url() . "admin/task/listingAjax/";

        $total_records= $this->zone_model->getAssignedZoneListingCount($parameters);

        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();

        $page = $parameters["page"];



        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;

        $this->_data["data"] =  $this->zone_model->getAssignedZoneListing($parameters, $page, $config["per_page"]);
        $this->_data["zone_status"]= $parameters["type"];
        $this->load->view('admin/questions/assigned_zone_listing', $this->_data);
    }
    // ##################################Add Question#####################################################

    function updateTaskActionedStatus()
    {
        $this->_data["response"]="error";

        $taskID = (isset($_POST["taskID"]) && $_POST["taskID"]!="" && is_numeric($_POST["taskID"]))?$this->input->post("taskID", true):"";
        $ActionedStatus = (isset($_POST["ActionedStatus"]) && $_POST["ActionedStatus"]==1)?1:0;

        if($taskID!="" )
        {
            if($this->sql_model->updateRecord("tasks", array("is_actioned"=>$ActionedStatus), array("id"=>$taskID)))
            {
                $this->_data["response"]="success";
            }
        }

        $this->output($this->_data);
    }

    function updateTaskActionedComments()
    {
        $this->_data["response"]="error";

        $taskID = (isset($_POST["taskID"]) && $_POST["taskID"]!="" && is_numeric($_POST["taskID"]))?$this->input->post("taskID", true):"";
        $actionComments = (isset($_POST["actionComments"]) && $_POST["actionComments"]!="")?$this->input->post("actionComments", true):"";

        if($taskID!="" && $actionComments!="")
        {
            if($this->sql_model->updateRecord("tasks", array("action_comments"=>$actionComments), array("id"=>$taskID)))
            {
                $this->_data["response"]="success";
            }
        }

        $this->output($this->_data);
    }

    function printTaskSummary($taskId="")
    {
        if($taskId!="")
        {
            $this->load->library('encrypt');
            $this->load->helper('string');
            ini_set('memory_limit', '256M');
            // load library
            $this->load->library('M_Pdf');
            $pdf = $this->m_pdf->load();
			
			//$pdf->showImageErrors = true;

            //$pdf->autoScriptToLang = true;
            //$pdf->autoLangToFont = true;

            $pdf->SetAutoFont(AUTOFONT_ALL);

            //$pdf->AddFont('ArialMT','','ArialRegular.php');

            /*$pdf->autoScriptToLang = true;
            $pdf->baseScript = 1;
            $pdf->autoVietnamese = true;
            $pdf->autoArabic = true;*/

            //$data=array();
            $this->_data["task"] = $this->admin_model->getTaskResultDetails($taskId);
           
           
            $html = "";
            if($this->_data['site_lang']  == "english")
            {
                $html = $this->load->view('admin/questions/task_receipt_eng', $this->_data, true);
            }else {
                $html = $this->load->view('admin/questions/task_receipt', $this->_data, true);
            }



            $pdf->WriteHTML($html);
            // write the HTML into the PDF
            $output = 'TaskReceipt' .time() . '_.pdf';
            $pdf->Output(FILE_SERVER_PATH."$output", 'F');

            redirect(base_url()."uploads/".$output);

            // render the view into HTML
            //$pdf->WriteHTML($html);
            // write the HTML into the PDF
            //$output = 'invoice' . time() . '_.pdf';
            //$pdf->Output(FILE_SERVER_PATH."$output", 'F');
        }else{
            die("Access denied");
        }

    }


    private  function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

