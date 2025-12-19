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

class Configuration extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'configuration');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/vms_email_model');
        $this->load->model('admin/configuration_model');
        $this->load->helper("url");
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_group_id =  $this->_admin_profile["group_id"];

        //if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");
    }


    function index()
    {
        if(is_granted())
        {
            $this->_data["data"] = $this->configuration_model->getConfigurationSetting(array("group_id"=>$this->_group_id));
            $this->_data["followup_data"] = $this->configuration_model->getChecklistFollowupListing(array("group_id"=>$this->_group_id));
            $this->_data["radius"] =  $this->sql_model->get_table_colums("general_setting", "id, setting_key, setting_value", " WHERE setting_key = 'task_radius'", true  );

            $this->_data["expiry_reminder_days"] =  $this->sql_model->get_table_colums("general_setting", "id, setting_key, setting_value", " WHERE setting_key = 'license_expiry_alert'", true  );
            $this->_data["license_expiry_email"] =  $this->sql_model->get_table_colums("general_setting", "id, setting_key, setting_value", " WHERE setting_key = 'license_expiry_email'", true  );
            $this->_data["external_pool"] =  $this->sql_model->get_table_colums("general_setting", "id, setting_key, setting_value", " WHERE setting_key = 'external_pool'", true  );
            $this->_data["external_pool_notification"] =  $this->sql_model->get_table_colums("general_setting", "id, setting_key, setting_value", " WHERE setting_key = 'external_pool_notification'", true  );


			

            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/configuration_view', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }
        else{
            $this->load->view("admin/404");
        }

    }

    function updateCheckListConfiguration(){

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $id = (isset($_POST["id"]) && $_POST["id"]!="")?$this->input->post("id", true):"";
                $type = (isset($_POST["type"]) && $_POST["type"]!="")?customSanitize($this->input->post("type", true)):"";
                $status = (isset($_POST["status"]) && $_POST["status"]!="")?customSanitize($this->input->post("status", true)):"";

                $column = "automatic_location_flag";
                if($type == "contact"){
                    $column = "contact_detail_flag";
                }else if($type == "task_start"){
                    $column = "task_starting_loc_flag";
                }else if($type == "edit_contact"){
                    $column = "contact_edit_flag";
                }else if($type == "edit_email"){
                    $column = "send_email_flag";
                }else if($type == "edit_push_violation"){
                    $column = "push_violation";
                }

                if($this->sql_model->updateRecord("checklist_configurations", array($column=>$status), array("id"=>$id))){
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] = "error";
                }
                $this->output($this->_data);

            }else{
                $this->load->view("admin/404");
            }
        }else{
            echo "Access denied";
        }



    }

    function epermitCredentials()
    {
        if(is_granted())
        {

            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->load->view('admin/header.php', $this->_data);
            $this->load->view('admin/epermit_configuration_view', $this->_data);
            $this->load->view('admin/footer.php', $this->_data);
        }
        else{
            $this->load->view("admin/404");
        }

    }

    function updateEpermitCredentials()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST"){
            $agent =  (isset($_POST["agent"]) && $_POST["agent"]!="")?$this->input->post("agent", true):"";
            $username =  (isset($_POST["username"]) && $_POST["username"]!="")?$this->input->post("username", true):"";
            $password =  (isset($_POST["password"]) && $_POST["password"]!="")?$this->input->post("password", true):"";


            if($agent!="" && $username!="" && $password!="")
            {
                $fieldArray = array("username"=>$this->encrypt($username), "epermit_pass"=>$this->encrypt($password), "epermit_agent"=>$this->encrypt($agent));

                $permitData = $this->sql_model->get_table_colums("epermit_credential", "*", "", true);

                if(is_array($permitData) && count($permitData) >0 && isset($permitData["id"]) && $permitData["id"] !="")
                {
                    $this->sql_model->updateRecord("epermit_credential", $fieldArray, array("id"=>$permitData["id"]));
                }else{
                    $this->sql_model->insertRecord("epermit_credential", $fieldArray);
                }

                $this->_data["response"] = "success";

            }else{
                $this->_data["response"] = "error";
            }

            $this->output($this->_data);

        }else{
            echo "Access denied";
        }


    }

    function updateTaskRadius()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id =  (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
            $radius =  (isset($_POST["radius"]) && $_POST["radius"]!="")?$this->input->post("radius", true):"";
            if($id!="" && is_numeric($id) && $radius!="" && is_numeric($radius))
            {
                if($this->sql_model->updateRecord("general_setting", array("setting_value"=>$radius), array("id"=>$id))){
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] = "error";
                }
            }
            else{
                $this->_data["response"] =  "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }

    function updateExpiryReminderDays()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id =  (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
            $days =  (isset($_POST["days"]) && $_POST["days"]!="")?$this->input->post("days", true):"";

            if($id!="" && is_numeric($id) && $days!="" && is_numeric($days))
            {
                if($this->sql_model->updateRecord("general_setting", array("setting_value"=>$days), array("id"=>$id))){
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] = "error";
                }
            }
            else{
                $this->_data["response"] =  "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }

    function updateExpiryReceiverEmail()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id =  (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
            $email =  (isset($_POST["email"]) && $_POST["email"]!="")?$this->input->post("email", true):"";

            if($id!="" && is_numeric($id) && $email!="" )
            {
                if($this->sql_model->updateRecord("general_setting", array("setting_value"=>$email), array("id"=>$id))){
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] = "error";
                }
            }
            else{
                $this->_data["response"] =  "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }
    
    
    function updateExternalPoolTime()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id =  (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
            $time =  (isset($_POST["time"]) && $_POST["time"]!="")?$this->input->post("time", true):"";
            
            if($id!="" && is_numeric($id) && $time!="" )
            {
                if($this->sql_model->updateRecord("general_setting", array("setting_value"=>$time), array("id"=>$id))){
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] = "error";
                }
            }
            else{
                $this->_data["response"] =  "error";
            }
            
            $this->output($this->_data);
        }else{
            echo "Access denied";
        }
        
        
    }
    

    function updateExternalNotificationPoolTime()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id =  (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
            $time =  (isset($_POST["time"]) && $_POST["time"]!="")?$this->input->post("time", true):"";
            
            if($id!="" && is_numeric($id) && $time!="" )
            {
                if($this->sql_model->updateRecord("general_setting", array("setting_value"=>$time), array("id"=>$id))){
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] = "error";
                }
            }
            else{
                $this->_data["response"] =  "error";
            }
            
            $this->output($this->_data);
        }else{
            echo "Access denied";
        }
        
        
    }
    

    function updateCheckListFollowupDays()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id =  (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric( $_POST["id"]))?$this->input->post("id", true):"";
            $selectedValue =  (isset($_POST["selectedValue"]) && $_POST["selectedValue"]!="" && is_numeric($_POST["selectedValue"]))?$this->input->post("selectedValue", true):"";


            if($id!="" && $selectedValue!="")
            {
                if($this->sql_model->updateRecord("checklist_configurations", array("followup_days"=>$selectedValue), array("id"=>$id))){
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] = "error";
                }
            }
            else{
                $this->_data["response"] =  "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }

    function encrypt($text="")
    {
        if($text!="")
        {
            return trim(base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, SALT, $text, MCRYPT_MODE_ECB, mcrypt_create_iv(mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB), MCRYPT_RAND))));

        }else{
            return false;
        }
    }

	function encryptCredentials($text="")
    {
		
        if($text!="")
        {
            echo  trim(base64_encode(mcrypt_encrypt(MCRYPT_RIJNDAEL_256, SALT, $text, MCRYPT_MODE_ECB, mcrypt_create_iv(mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB), MCRYPT_RAND))));

        }else{
            echo  "error";
        }
    }

	

    function  email_configuration()
    {

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data["data"] = $this->vms_email_model->getViolationEmailConfigListing();

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/violation/violation_email_config_listing', $this->_data);
        $this->load->view('admin/footer', $this->_data);


    }
  
   

    function add_vio_email_config()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $emails = (isset($_POST["email"]) && $_POST["email"]!="")?customSanitize($this->input->post("email", true)):"";
            $violationIds = (isset($_POST["violationIds"]) && is_array($_POST["violationIds"]))?$this->input->post("violationIds", true):"";

            if(isset($emails) && $emails!="" && isset($violationIds) && is_array($violationIds) && count($violationIds) > 0)
            {

                $EmailID = $this->sql_model->insertRecord("vms_email_config", array("email_address"=>$emails));

                if(isset($EmailID) && $EmailID!="" && is_numeric($EmailID))
                {
                    foreach ($violationIds as $violationId)
                    {
                        $this->sql_model->insertRecord("vms_email_violation_listing", array("vms_email_id"=>$EmailID, "violation_id"=>$violationId));
                    }

                    $this->_data['response'] = "success";

                    $this->session->set_flashdata("success",lang("cc_email_added"));
                    redirect("/admin/configuration/add_vio_email_config/");

                }
                else
                {
                    $this->_data['msg'] = lang("nav_general_error_msg");
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;

                }
            }else
            {
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
                $this->_data['data'] = $_POST;
            }
        }

        $whereClause = " WHERE id not in (SELECT  violation_id FROM vms_email_violation_listing)";
        $column= ($this->_data['site_lang']=="english")?"id, concat ('(', violation_code, ') ',violation_name ) as 'violation'":"top 30 id, concat ('(', violation_code, ') ',violation_name_arabic ) as 'violation'";
        $this->_data["violations"] = $this->sql_model->get_table_colums("violations", $column, $whereClause);


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/violation/add_violation_email_config', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }
    function edit_email_config($id="")
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="")?customSanitize($this->input->post("id", true)):"";
            $emails = (isset($_POST["email"]) && $_POST["email"]!="")?customSanitize($this->input->post("email", true)):"";
            $violationIds = (isset($_POST["violationIds"]) && is_array($_POST["violationIds"]))?$this->input->post("violationIds", true):"";

            if(isset($id) && $id!="" && isset($emails) && $emails!="" && isset($violationIds) && is_array($violationIds) && count($violationIds) > 0)
            {

                $this->sql_model->updateRecord("vms_email_config", array("email_address"=>$emails), array("id"=>$id));

                if(isset($id) && $id!="" && is_numeric($id))
                {
                    $this->sql_model->deleteRecord("vms_email_violation_listing", array("vms_email_id"=>$id));
                    foreach ($violationIds as $violationId)
                    {
                        $this->sql_model->insertRecord("vms_email_violation_listing", array("vms_email_id"=>$id, "violation_id"=>$violationId));
                    }

                    $this->_data['response'] = "success";

                    $this->session->set_flashdata("success",lang("cc_email_updated"));
                    redirect("/admin/configuration/edit_email_config/".$id);

                }
                else
                {
                    $this->_data['msg'] = lang("nav_general_error_msg");
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;

                }
            }else
            {
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
                $this->_data['data'] = $_POST;
            }
        }

        if(isset($id) && $id!="" && is_numeric($id))
        {
            $whereClause = " WHERE id not in (SELECT  violation_id FROM vms_email_violation_listing where vms_email_id!= ".$id.")";
            $column= ($this->_data['site_lang']=="english")?"id, concat ('(', violation_code, ') ',violation_name ) as 'violation'":"top 30 id, concat ('(', violation_code, ') ',violation_name_arabic ) as 'violation'";
            $this->_data["violations"] = $this->sql_model->get_table_colums("violations", $column, $whereClause);

            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $this->_data["violationList"]= array();
            $ccViolationList= array();
            $this->_data["data"] = $this->sql_model->get_table_colums("vms_email_config", "*", " WHERE id=".$id."", true);

            $violationListing = $this->sql_model->get_table_colums("vms_email_violation_listing", "*", " WHERE vms_email_id=".$id."");

            if(isset($violationListing) && is_array($violationListing) && count($violationListing) > 0)
            {
                foreach ($violationListing as $violation)
                {
                    $ccViolationList[] = $violation["violation_id"];
                }

                $this->_data["violationList"]= $ccViolationList;
            }
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/violation/edit_violation_email_config', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }else
        {
            echo "Access denied";
        }

    }

    
    function searchViolationByNameOrCode()
    {

        $query =  (isset($_POST["query"]) && $_POST["query"]!="" )?customSanitize($this->input->post('query', true)):"";
        $whereClause = (isset($query) && $query!="")?" where (violation_name like '%".$query."%' OR violation_code like '%".$query."%' ) order by id desc":" order by id desc ";

        $column= ($this->_data['site_lang']=="english")?"top 30 id, concat ('(', violation_code, ') ',violation_name ) as 'text'":"top 30 id, concat ('(', violation_code, ') ',violation_name_arabic ) as 'text'";



        $data = $this->sql_model->get_table_colums("violations", $column, $whereClause);

        if(is_array($data) && count($data)>0)
        {
            $this->_data["response"] = "success";
            $this->_data["data"] =  $data;
        }
        else
        {
            $this->_data["response"] = "error";
        }

        $this->output($this->_data);

    }



    function  permission_configuration()
    {
        
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        
        $this->_data["data"] = $this->configuration_model->getHOSPermissions();
        
       
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/subvenuverification/permission_config_listing', $this->_data);
        $this->load->view('admin/footer', $this->_data);
        
        
    }
    
    function edit_hos_permissions($id="")
    {
        
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
           
            $id = (isset($_POST["id"]) && $_POST["id"]!="")?customSanitize($this->input->post("id", true)):"";
           
            $permissions = (isset($_POST["permissions"]) && is_array($_POST["permissions"]))?$this->input->post("permissions", true):"";
            
            if(isset($id) && $id!="" )
            {
                
               
                
                if(isset($id) && $id!="" && is_numeric($id))
                {
                    $this->sql_model->deleteRecord("hos_permissions", array("hos_id"=>$id));
                    foreach ($permissions as $permissionId)
                    {
                        $this->sql_model->insertRecord("hos_permissions", array("hos_id"=>$id, "permission_id"=>$permissionId));
                    }
                    
                    $this->_data['response'] = "success";
                    
                    $this->session->set_flashdata("success",lang("label_hos_success"));
                    redirect("/admin/configuration/edit_hos_permissions/".$id);
                    
                }
                else
                {
                    $this->_data['msg'] = lang("nav_general_error_msg");
                    $this->_data['response'] = "error";
                    $this->_data['data'] = $_POST;
                    
                }
            }else
            {
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
                $this->_data['data'] = $_POST;
            }
        }
        
        if(isset($id) && $id!="" && is_numeric($id))
        {
          
            $permissionList =  array();
           $this->_data["hos"] = $this->sql_model->get_table_colums("inspection_hos", "id, full_name", " where group_id = 1");
           $this->_data["permissions"] = $this->sql_model->get_table_colums("menu_permissions", "*");
           
           $permissionListing   = $this->configuration_model->getHOSPermissionsById($id);
          
           if(isset($permissionListing) && is_array($permissionListing) && count($permissionListing) > 0)
           {
               foreach ($permissionListing as $permissionKey)
               {
                   $permissionList[] =  $permissionKey["permission_key"];
               }
           }
          
           $this->_data["permissionList"] = $permissionList;
           $this->_data["hos_id"] = $id;
            
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
           
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/subvenuverification/edit_hos_permisison_config', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }else
        {
            echo "Access denied";
        }
        
    }
    
    
    




    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

