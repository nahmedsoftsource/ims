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

class Complaint extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();

    protected  $_group_id;

    public  function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'complaint');
        $this->_admin_profile = $this->session->userdata('admin_profile');

        $this->_data['site_lang'] = $this->session->userdata('site_lang');

        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/individual_complaint_model');
        $this->load->library("pagination");
        $this->load->library("functions");
        $this->load->helper("url");
        $this->load->library('email');
       if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_group_id =  $this->_admin_profile["group_id"];


        if( $this->_admin_profile['admin_profile']["role"]!="cst" &&
            $this->_admin_profile['admin_profile']["role"]!="hos" &&
            $this->_admin_profile['admin_profile']["role"]!="bsadmin")
        {
            die("You are not allowed, Please contact with IT department for Group");
        }



        //if(($this->_admin_profile['admin_profile']["role"]=="bsadmin" || $this->_admin_profile['admin_profile']["role"]=="itadmin")  &&  $this->_group_id =="" )die("You are not allowed, Please contact with IT department for Group");
    }


    function index()
    {
        $this->complaintListing();
    }

    function complaintListing($id="")
    {
        $parameters = array("UserId"=>$this->_admin_profile["admin_id"]);

        
        if($id!="" && is_numeric($id) && $id > 0)
        {
           
            $parameters["complaintId"] =  $id;
            $this->_data["complaintId"] = $id;
            
        }
       
        
        
        $total_records = $this->individual_complaint_model->getIndividualComplaintRequestCount($parameters);

        $config = array();
        $config["base_url"] = base_url() . "admin/complaint/complaintListingAjax";
        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        $page = 0;//($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;


        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;
        $parameters["limit"] = $config["per_page"];
        $parameters["start"] = $page;

        $this->_data['data'] = $this->individual_complaint_model->getIndividualComplaintRequest($parameters);
        
      
        $this->_data["complaint_types"] = $this->sql_model->get_table_colums('complaint_types');
        $this->_data["admin_profile"]=  $this->_admin_profile;
        $this->_data["complaint_notifications"] = $this->sql_model->get_table_colums("complaint_notifications", "*", " where is_read = 0 ");
        $this->_data['hos_data'] = $this->sql_model->get_table_colums('inspection_hos', ' distinct id, full_name', " ORDER BY full_name ASC");
        $this->_data['complaint_sections'] = $this->sql_model->get_table_colums('complaint_sections', 'id, sectionName', " ORDER BY sectionName ASC");



        $this->sql_model->updateRecord('complaint_notifications', array('is_read' => 1), array('is_read' => 0));

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/complaint/individual_complaint', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function complaintListingAjax()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $config = array();
            $config["base_url"] = base_url() . "admin/complaint/complaintListingAjax";
            $parameters = array("UserId"=>$this->_admin_profile["admin_id"]);
            $parameters["typeId"]= (isset($_POST["typeId"]) && $_POST["typeId"]!="" && is_numeric($_POST["typeId"]))?customSanitize($this->input->post("typeId", true)):"";
            $parameters["unit_type"]= (isset($_POST["unit_type"]) && $_POST["unit_type"]!="" )? customSanitize($this->input->post("unit_type", true)):"";
            $parameters["ticketId"]= (isset($_POST["ticketId"]) && $_POST["ticketId"]!="" )? customSanitize($this->input->post("ticketId", true)):"";
            $parameters["hosId"]= (isset($_POST["hosId"]) && $_POST["hosId"]!="" )? customSanitize($this->input->post("hosId", true)):"";
            $parameters["departmentId"]= (isset($_POST["departmentId"]) && $_POST["departmentId"]!="" )? customSanitize($this->input->post("departmentId", true)):"";

            $parameters["complaintId"]= (isset($_POST["complaintId"]) && $_POST["complaintId"]!="" )? customSanitize($this->input->post("complaintId", true)):"";
            

            if(isset($_POST["company"]) && $_POST["company"]!="" ){
                if(isset($_POST["unit_type"]) && $_POST["unit_type"]=="Individual")
                {
                    $parameters["individual_id"]= customSanitize($this->input->post("company", true));

                }else{
                    $parameters["company_id"]= customSanitize($this->input->post("company", true));
                }
            }

        $parameters["status"]= (isset($_POST["status"]) && $_POST["status"]!="")?customSanitize($this->input->post("status", true)):"";
        $parameters["from_date"]=(isset($_POST["from_date"]) && $_POST["from_date"]!="" && validateDate($_POST["from_date"]))? customSanitize($this->input->post("from_date", true)):"";
        $parameters["to_date"]= (isset($_POST["to_date"]) && $_POST["to_date"]!="" && validateDate($_POST["to_date"]))?customSanitize($this->input->post("to_date", true)):"";




            $total_records = $this->individual_complaint_model->getIndividualComplaintRequestCount($parameters);

            $config["total_rows"] = $total_records;
            $config["per_page"] = PER_PAGE;
            $config["uri_segment"] = 4;
            $this->pagination->initialize($config);
            $this->_data['links'] = $this->pagination->create_links();
            $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;


            $this->_data["start_no"] =  ($page+1);
            $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
            $this->_data["total_no"] =$total_records;
            $parameters["limit"] =$config["per_page"];
            $parameters["start"]=$page;

            $this->_data['data'] = $this->individual_complaint_model->getIndividualComplaintRequest($parameters);
            $this->_data["departments"] = $this->sql_model->get_table_colums('contact_departments');
            $this->_data["admin_profile"]=  $this->_admin_profile;

            $this->load->view('admin/complaint/ajax_individual_complaints', $this->_data);
        }else{
            echo "Access denied";
        }


    }

    function add_new_complaint()
    {
        if($_SERVER["REQUEST_METHOD"]=="POST")
        {
            if($this->input->post("typeId", true)!=""  && $this->input->post("unit_type", true)!="" && $this->input->post("companyID", true)!="" )
            {



                $typeId = (isset($_POST["typeId"]) && is_numeric($_POST["typeId"]))?$this->input->post("typeId", true):"";
                $companyID = (isset($_POST["companyID"]) && is_numeric($_POST["companyID"]))?$this->input->post("companyID", true):"";

                $unit_type = (isset($_POST["unit_type"]) )?$this->input->post("unit_type", true):"";
                $priority = (isset($_POST["priority"]) )?$this->input->post("priority", true):"";
                $notes = (isset($_POST["notes"]) && $_POST["notes"]!="")?customSanitize($this->input->post("notes", true)):"";
                $ticketId = (isset($_POST["ticketId"]) && $_POST["ticketId"]!="")?customSanitize($this->input->post("ticketId", true)):"";
                $hos_id = (isset($_POST["hos_id"]) && $_POST["hos_id"]!="")?customSanitize($this->input->post("hos_id", true)):"";
                $sectionId = (isset($_POST["departmentId"]) && $_POST["departmentId"]!="")?customSanitize($this->input->post("departmentId", true)):"";

                $option = (isset($_POST["option"]))?$this->input->post("option", true):"";

                $createdBy = "";
                
                if($this->_admin_profile['admin_profile']["role"] == "cst" || $this->_admin_profile['admin_profile']["role"] == "bsadmin")
                {
                    $createdBy =$this->_admin_profile['admin_profile']["admin_name"] ; 
                }else if ($this->_admin_profile['admin_profile']["role"]  == "hos")
                {
                    $createdBy =$this->_admin_profile['admin_profile']["full_name"] ; 
                }
                
                $fieldArray = array("referenceType"=>$unit_type, "ticketId"=>$ticketId, "complaintTypeId"=>$typeId, "creator_id"=>$this->_admin_profile["admin_id"],"note"=>$notes,
                    "priority"=>$priority, "createdOn"=>date("Y-m-d H:i", time()), "created_by"=>$createdBy, "hos_id"=>$hos_id, "departmentId"=>$sectionId );
                if($unit_type == "Individual")
                {
                    $fieldArray["individual_id"] = $companyID;
                }else{
                    $fieldArray["company_id"] = $companyID;
                }

                $status = "";
                if($option == "save_as_draft")
                {
                    $fieldArray["status"] = "Draft";
                    $status = "Draft";
                }else{
                    $fieldArray["status"] = "Assigned to HOS";
                    $status = "Assigned to HOS";
                }

                $attachment = "";
                $attachmentFlag = true;

                if(isset($_FILES['attachment']['name']) && $_FILES['attachment']['name'] != "" && $_FILES['attachment']["size"] > 0)
                {


                        $info = getimagesize($_FILES['attachment']['tmp_name']);
                        if(isset($info["mime"]) && (strtolower($info["mime"])=="image/jpeg"
                                || strtolower($info["mime"])=="image/jpg"
                                || strtolower($info["mime"])=="image/png"
                                || strtolower($info["mime"])=="text/plain"
                                || strtolower($info["mime"])=="application/pdf"
                                || strtolower($info["mime"])=="application/msword"
                                || strtolower($info["mime"])=="application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                || strtolower($info["mime"])=="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet")

                        )
                        {

                            $allowed =  array('png','jpg' ,'jpeg', "txt", "xlsx", "xls", "docx", "doc", "pdf");
                            $filename = $_FILES['attachment']['name'];
                            $ext = pathinfo($filename, PATHINFO_EXTENSION);
                            if(in_array($ext,$allowed) ) {
                                $fieldArray["attachment"] = $this->functions->uploadImage($_FILES['attachment']);
                            }

                        }
                    }
                    $complaintId = $this->sql_model->insertRecord("individual_complaints", $fieldArray);
                    if($complaintId!="" && is_numeric($complaintId))
                    {
                        if($status == "Assigned to HOS")
                        {
                           $isSlaPresent = $this->sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId  = ".$complaintId." AND status ='".$status."'", true);
                           if(!isset($isSlaPresent["id"]))
                           {
                               $this->sql_model->insertRecord("complaint_sla", array("complaintId"=>$complaintId, "status"=>$status, "open_datetime"=>date("Y-m-d H:i:s", time())));
                           }
                           
                           // create pool task.
                           $complaintPoolTaskTimeData  = $this->sql_model->get_table_colums('general_setting', "*", " WHERE setting_key =  'external_pool'", true);
                           $poolData   = $this->sql_model->get_table_colums('pool_settings', "id", " WHERE pool_type =  'external_pool'", true);
                           $poolId = (isset($poolData["id"]) && $poolData["id"]!= "" && $poolData["id"] > 0)?$poolData["id"]:0;
                           
                           
                           $taskDueDateTime = (isset($complaintPoolTaskTimeData["setting_value"]) && $complaintPoolTaskTimeData["setting_value"]!= "")?($complaintPoolTaskTimeData["setting_value"]*3600):10800;
                           
                           
                          // $taskDueDateTime = (isset($complaintPoolTaskTimeData["setting_value"]) && $complaintPoolTaskTimeData["setting_value"]!= "")?"+".$complaintPoolTaskTimeData["setting_value"]." hours":"+3 hours";
                           //$new_timestamp = strtotime($taskDueDateTime, time());
                           
                           $poolArray = array();
                           
                           $complaintPriority  = 1;
                           
                           if($priority == "High")
                           {
                               $complaintPriority  = 3;
                           }else   if($priority == "Medium")
                           {
                               $complaintPriority  = 2;
                           }
                           
                           $start_date_time =  date('Y-m-d H:i', time());
                           
                           $due_date_time =   date('Y-m-d H:i', time()+$taskDueDateTime);
                           $poolArray = array( 'list_id'=>9,
                               'priority'=>$complaintPriority,
                               'inspection_type_id'=>1,
                               'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                               "inspection_type"=>"single-task", "group_id"=>1,"complaintId"=>$complaintId  );
                           
                           if($unit_type!="Individual")
                           {
                               $poolArray["company_id"] = $companyID;
                           }
                           if($poolId > 0)
                           {
                               $poolArray["is_pool_task"] = 1;
                               $poolArray["poolID"] = $poolId;
                               
                           }
                           
                          
                            $taskID = $this->sql_model->insertRecord('tasks', $poolArray);
                           
                         
                           if($taskID > 0 && $unit_type == "Individual")
                           {
                               $this->sql_model->insertRecord("freelance_driver_tasks", array("taskID"=>$taskID, "driverID"=>$companyID));
                           }
                           // create pool task end 
                        }

                    $this->_data['msg'] =  ($option == "save_as_draft")? lang("success_draft_msg"):  lang("success_msg");
                    $this->_data['response'] = "success";

                    $complaintData  = $this->individual_complaint_model->getComplaintDetailsById($complaintId);
                  
                  
                    $this->_data['complaint_date'] = date("Y-m-d h:i A", time());
                    $this->_data['company_name']=  $complaintData["indName"];
                    $this->_data['created_by']=  $complaintData["created_by"];
                    $this->_data['complaintId']=  $complaintId;
                    
                    if($complaintData["referenceType"] =="Individual")
                    {
                        $this->_data['company_name']=  $complaintData["indName"];
                    }else{
                        $this->_data['company_name']=  $complaintData["company_name"];
                    }
                    
                  
                    if($hos_id!= "" && is_numeric($hos_id) && $hos_id > 0 &&    $status == "Assigned to HOS")
                    {
                        
                        $hosData   = $this->sql_model->get_table_colums('inspection_hos', '  id, full_name, email ', " where id = ".$hos_id."", true); //$this->individual_complaint_model->getComplaintHOS();
                        
                        
                        //send email to HOS
                        $this->load->library('email');
                        $message =$this->load->view("admin/email/complaint_email_template",$this->_data,TRUE);
                        file_put_contents(FILE_SERVER_PATH.$complaintId."_complaint.html", $message);
                        
                        if(isset($hosData["email"]) && $hosData["email"]!= "")
                        {
                            $subject= "New Complaint Registered";
                            $this->email
                            ->from(FROM_EMAIL)
                            ->to($hosData["email"])
                            ->subject($subject)
                            ->message($message)
                            ->send();
                        }
                        
                    }
                    
                    
                    $this->session->set_flashdata("success",  $this->_data['msg']);
                    redirect("/admin/complaint/add_new_complaint");
                }else{
                    $this->_data['msg'] = "There is something wrong, try again";
                    $this->_data['response'] = "error";
                }
            }else{
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
                $this->_data['data'] = $_POST;
            }
        }
      
        
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data["complaint_types"] = $this->sql_model->get_table_colums('complaint_types');
        $this->_data["activity_codes"] = $this->sql_model->get_table_colums('activity_codes', "*", " order by activity_name asc  ");
        $this->_data["countries"] = $this->sql_model->get_table_colums('Countries', "*", "ORDER BY Name_EN");
        $this->_data['hos_data'] = $this->sql_model->get_table_colums('inspection_hos', ' distinct id, full_name', " ORDER BY full_name ASC");
        $this->_data['complaint_sections'] = $this->sql_model->get_table_colums('complaint_sections', 'id, sectionName', " ORDER BY sectionName ASC");

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/complaint/add_new_complaint', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function editDraft($id = 0)
    {
        if($_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["typeId"]) && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
            if($id!="" &&  $this->input->post("typeId", true)!=""  && $this->input->post("unit_type", true)!="" && $this->input->post("companyID", true)!="" )
            {


                $typeId = (isset($_POST["typeId"]) && is_numeric($_POST["typeId"]))?$this->input->post("typeId", true):"";
                $companyID = (isset($_POST["companyID"]) && is_numeric($_POST["companyID"]))?$this->input->post("companyID", true):"";

                $unit_type = (isset($_POST["unit_type"]) )?$this->input->post("unit_type", true):"";
                $priority = (isset($_POST["priority"]) )?$this->input->post("priority", true):"";
                $notes = (isset($_POST["notes"]) && $_POST["notes"]!="")?customSanitize($this->input->post("notes", true)):"";
                $notes = (isset($_POST["notes"]) && $_POST["notes"]!="")?customSanitize($this->input->post("notes", true)):"";
                $ticketId = (isset($_POST["ticketId"]) && $_POST["ticketId"]!="")?customSanitize($this->input->post("ticketId", true)):"";
                 $hos_id = (isset($_POST["hos_id"]) && $_POST["hos_id"]!="")?customSanitize($this->input->post("hos_id", true)):"";
                $sectionId = (isset($_POST["departmentId"]) && $_POST["departmentId"]!="")?customSanitize($this->input->post("departmentId", true)):"";


                $option = (isset($_POST["option"]))?$this->input->post("option", true):"";

                $fieldArray = array("referenceType"=>$unit_type, "ticketId"=>$ticketId, "complaintTypeId"=>$typeId, "creator_id"=>$this->_admin_profile["admin_id"],"note"=>$notes,
                    "priority"=>$priority, "createdOn"=>date("Y-m-d H:i", time()), "created_by"=>"cst", "hos_id"=>$hos_id, "departmentId"=>$sectionId);
                if($unit_type == "Individual")
                {
                    $fieldArray["individual_id"] = $companyID;
                }else{
                    $fieldArray["company_id"] = $companyID;
                }

                $fieldArray["status"] = "Assigned to HOS";



                /*if($option == "save_as_draft")
                {
                    $fieldArray["status"] = "Draft";
                }else{
                    $fieldArray["status"] = "Assigned to HOS";
                }*/

                if(isset($_FILES['attachment']['name']) && $_FILES['attachment']['name'] != "" && $_FILES['attachment']["size"] > 0)
                {


                    $info = getimagesize($_FILES['attachment']['tmp_name']);
                    if(isset($info["mime"]) && (strtolower($info["mime"])=="image/jpeg"
                            || strtolower($info["mime"])=="image/jpg"
                            || strtolower($info["mime"])=="image/png"
                            || strtolower($info["mime"])=="text/plain"
                            || strtolower($info["mime"])=="application/pdf"
                            || strtolower($info["mime"])=="application/msword"
                            || strtolower($info["mime"])=="application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                            || strtolower($info["mime"])=="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet")

                    )
                    {

                        $allowed =  array('png','jpg' ,'jpeg', "txt", "xlsx", "xls", "docx", "doc", "pdf");
                        $filename = $_FILES['attachment']['name'];
                        $ext = pathinfo($filename, PATHINFO_EXTENSION);
                        if(in_array($ext,$allowed) ) {
                            $fieldArray["attachment"] = $this->functions->uploadImage($_FILES['attachment']);
                        }

                    }
                }


                $successflag = $this->sql_model->updateRecord("individual_complaints", $fieldArray, array("id"=>$id));

               
                if($successflag)
                {
                    if( $fieldArray["status"] == "Assigned to HOS")
                    {
                        $isSlaPresent = $this->sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId  =  ".$id." AND status ='".$fieldArray["status"]."'", true);

                        if(!isset($isSlaPresent["id"]))
                        {
                            $this->sql_model->insertRecord("complaint_sla", array("complaintId"=>$id, "status"=> $fieldArray["status"], "open_datetime"=>date("Y-m-d H:i:s", time())));
                        }

                        // create pool task.
                        
                        $complaintPoolTaskTimeData  = $this->sql_model->get_table_colums('general_setting', "*", " WHERE setting_key =  'external_pool'", true);
                        $poolData   = $this->sql_model->get_table_colums('pool_settings', "id", " WHERE pool_type =  'external_pool'", true);
                        $poolId = (isset($poolData["id"]) && $poolData["id"]!= "" && $poolData["id"] > 0)?$poolData["id"]:0;
                        
                        $taskDueDateTime = (isset($complaintPoolTaskTimeData["setting_value"]) && $complaintPoolTaskTimeData["setting_value"]!= "")?($complaintPoolTaskTimeData["setting_value"]*3600):10800;
                        
                        //$taskDueDateTime = (isset($complaintPoolTaskTimeData["setting_value"]) && $complaintPoolTaskTimeData["setting_value"]!= "")?"+".$complaintPoolTaskTimeData["setting_value"]." hours":"+3 hours";
                       // $new_timestamp = strtotime($taskDueDateTime, time());
                        
                        $poolArray = array();
                        
                        $complaintPriority  = 1;
                        
                        if($priority == "High")
                        {
                            $complaintPriority  = 3;
                        }else   if($priority == "Medium")
                        {
                            $complaintPriority  = 2;
                        }
                        
                        $start_date_time =  date('Y-m-d H:i', time());
                        
                        $due_date_time =   date('Y-m-d H:i', time()+$taskDueDateTime);
                        $poolArray = array( 'list_id'=>9,
                            'priority'=>$complaintPriority,
                            'inspection_type_id'=>1,
                            'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                            "inspection_type"=>"single-task", "group_id"=>1,"complaintId"=>$id  );
                        
                        if($unit_type!="Individual")
                        {
                            $poolArray["company_id"] = $companyID;
                        }
                        if($poolId > 0)
                        {
                            $poolArray["is_pool_task"] = 1;
                            $poolArray["poolID"] = $poolId;
                            
                        }
                        
                        $taskID = $this->sql_model->insertRecord('tasks', $poolArray);
                        if($taskID > 0 && $unit_type == "Individual")
                        {
                            $this->sql_model->insertRecord("freelance_driver_tasks", array("taskID"=>$taskID, "driverID"=>$companyID));
                        }
                        
                        // create pool task end 
                        
                        
                        
                        // create pool task.
                        
                        $complaintPoolTaskTimeData  = $this->sql_model->get_table_colums('general_setting', "*", " WHERE setting_key =  'external_pool'", true);
                        $poolData   = $this->sql_model->get_table_colums('pool_settings', "id", " WHERE pool_type =  'external_pool'", true);
                        $poolId = (isset($poolData["id"]) && $poolData["id"]!= "" && $poolData["id"] > 0)?$poolData["id"]:0;
                        
                        $taskDueDateTime = (isset($complaintPoolTaskTimeData["setting_value"]) && $complaintPoolTaskTimeData["setting_value"]!= "")?($complaintPoolTaskTimeData["setting_value"]*3600):10800;
                        
                        //$taskDueDateTime = (isset($complaintPoolTaskTimeData["setting_value"]) && $complaintPoolTaskTimeData["setting_value"]!= "")?"+".$complaintPoolTaskTimeData["setting_value"]." hours":"+3 hours";
                        //$new_timestamp = strtotime($taskDueDateTime, time());
                        
                        $poolArray = array();
                        
                        $complaintPriority  = 1;
                        
                        if($priority == "High")
                        {
                            $complaintPriority  = 3;
                        }else   if($priority == "Medium")
                        {
                            $complaintPriority  = 2;
                        }
                        
                        $start_date_time =  date('Y-m-d H:i', time());
                        
                        $due_date_time =   date('Y-m-d H:i', time()+$taskDueDateTime);
                        $poolArray = array( 'list_id'=>9,
                            'priority'=>$complaintPriority,
                            'inspection_type_id'=>1,
                            'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                            "inspection_type"=>"single-task", "group_id"=>$this->_group_id,"complaintId"=>$id  );
                        
                        if($unit_type!="Individual")
                        {
                            $poolArray["company_id"] = $companyID;
                        }
                        if($poolId > 0)
                        {
                            $poolArray["is_pool_task"] = 1;
                            $poolArray["poolID"] = $poolId;
                            
                        }
                        
                        $complaintTaskData    = $this->sql_model->get_table_colums('tasks', "id", " WHERE complaintId = ".$id." ", true);
                        
                        $taskID = 0;
                        if(isset($complaintTaskData["id"]) && $complaintTaskData["id"]!= "" && $complaintTaskData["id"] > 0)
                        {
                            $taskID =  $complaintTaskData["id"];
                            $this->sql_model->updateRecord('tasks', $poolArray, array("id"=>$complaintTaskData["id"] ));
                        }else {
                            $taskID = $this->sql_model->insertRecord('tasks', $poolArray);
                        }
                        
                        
                     
                        if($taskID > 0 && $unit_type == "Individual")
                        {
                            $this->sql_model->insertRecord("freelance_driver_tasks", array("taskID"=>$taskID, "driverID"=>$companyID));
                        }
                        
                        // create pool task end
                        
                        
                    }
                  

                    $this->_data['msg'] =  lang("success_update_msg");
                    $this->_data['response'] = "success";

                    
                    if($hos_id!= "" && is_numeric($hos_id) && $hos_id > 0 )
                    {
                        $hosData   = $this->sql_model->get_table_colums('inspection_hos', '  id, full_name, email ', " where id = ".$hos_id."", true);
                       
                        $complaintData  = $this->individual_complaint_model->getComplaintDetailsById($id);
                        
                        $this->_data['complaint_date'] = date("Y-m-d h:i A", time());
                        $this->_data['company_name']=  $complaintData["indName"];
                        $this->_data['created_by']=  $complaintData["created_by"];
                        $this->_data['complaintId']=  $id;
                        
                        if($complaintData["referenceType"] =="Individual")
                        {
                            $this->_data['company_name']=  $complaintData["indName"];
                        }else{
                            $this->_data['company_name']=  $complaintData["company_name"];
                        }
                        
                        
                        //send email to HOS
                        $this->load->library('email');
                        $message =$this->load->view("admin/email/complaint_email_template",$this->_data,TRUE);
                        file_put_contents(FILE_SERVER_PATH.$id."_complaint.html", $message);
                        
                        if(isset($hosData["email"]) && $hosData["email"]!= "")
                        {
                            $subject= "New Complaint Registered";
                            $this->email
                            ->from(FROM_EMAIL)
                            ->to($hosData["email"])
                            ->subject($subject)
                            ->message($message)
                            ->send();
                        }
                        
                    }
                    
                    //get company details



                    $this->session->set_flashdata("success",  $this->_data['msg']);
                    redirect("/admin/complaint/editDraft/".$id);
                }else{
                    $this->_data['msg'] = "There is something wrong, try again";
                    $this->_data['response'] = "error";
                }
            }else{
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
                $this->_data['data'] = $_POST;
            }
        }

        if($id > 0)
        {
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data["complaint_types"] = $this->sql_model->get_table_colums('complaint_types');
            $this->_data["complaint"] = $this->sql_model->get_table_colums('individual_complaints', "*", " WHERE id = ".$id."" , true);
            $this->_data['hos_data'] = $this->sql_model->get_table_colums('inspection_hos', ' distinct id, full_name', " ORDER BY full_name ASC");
            $this->_data['complaint_sections'] = $this->sql_model->get_table_colums('complaint_sections', 'id, sectionName', " ORDER BY sectionName ASC");
            
            if($this->_data["complaint"]["referenceType"] == "Individual")
            {
                $this->_data["entity"] = $this->sql_model->get_table_colums('freelance_drivers', " id, fullName [txt] , fullName_Arabic [txt_arb]", " WHERE id = ".$this->_data["complaint"]["individual_id"]."" , true);
            }else{
                $this->_data["entity"] = $this->sql_model->get_table_colums('companies', "  id, company_name [txt], company_name_arabic [txt_arb]  ", " WHERE id = ".$this->_data["complaint"]["company_id"]."" , true);
            }
            


            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/complaint/edit_complaint_draft', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else{
            die("Your are not allowed, please contact IT department");
        }
    }


    function searchActivityCodeByName()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $query = (isset($_POST["query"]) && $_POST["query"]!="") ? customSanitize(trim($this->input->post('query', true))):"";
            $condition = "ORDER BY activity_name asc offset 0  rows fetch next 30 rows only ";
            if($query!="")
            {
                $condition = " WHERE ((activity_name like '%".$query."%'  OR activity_name_arabic  like '%".$query."%') OR activity_code LIKE '%".$query."%') order by activity_name asc  offset 0 rows fetch next 20 rows only ";
            }
            $data= $this->sql_model->get_table_colums("activity_codes", "id , concat(activity_name, ' ', activity_code) as 'text' ", $condition);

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

        }else{
            echo "Access denied";

        }

    }

    function registerUnlicenedEst()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $activityId = (isset($_POST["activityId"]) && $_POST["activityId"]!="" && is_numeric($_POST["activityId"])) ? customSanitize(trim($this->input->post('activityId', true))):"";
            $est_name = (isset($_POST["est_name"]) && $_POST["est_name"]!="") ? customSanitize(trim($this->input->post('est_name', true))):"";
            $est_name_arb = (isset($_POST["est_name_arb"]) && $_POST["est_name_arb"]!="") ? customSanitize(trim($this->input->post('est_name_arb', true))):"";
            $latitude = (isset($_POST["latitude"]) && $_POST["latitude"]!="" && is_numeric($_POST["latitude"])) ? customSanitize(trim($this->input->post('latitude', true))):0;
            $longitude = (isset($_POST["longitude"]) && $_POST["longitude"]!="" && is_numeric( $_POST["longitude"]))  ? customSanitize(trim($this->input->post('longitude', true))):0;
            $address = (isset($_POST["address"]) && $_POST["address"]!="") ? customSanitize(trim($this->input->post('address', true))):"";
            $email = (isset($_POST["est_email"]) && $_POST["est_email"]!="") ? customSanitize(trim($this->input->post('est_email', true))):"";
            $contact_no = (isset($_POST["contact_no"]) && $_POST["contact_no"]!="") ? customSanitize(trim($this->input->post('contact_no', true))):"";

            if($activityId!="" && $est_name!="" && $est_name_arb!="")
            {
                $fieldArray = array("company_name"=> $est_name, "company_name_arabic"=>$est_name_arb, "address"=>$address, "phone_no"=>$contact_no, "email_address"=>$email,
                    "latitude"=>$latitude, "longitude"=>$longitude, "sync_with_vms"=>0 , "created_date"=>date("Y-m-d H:i", time()));
                $companyID = $this->sql_model->insertRecord('companies', $fieldArray);


                if($companyID && is_numeric($companyID) &&  $companyID > 0)
                {
                    $this->sql_model->insertRecord('company_activity_code', array("company_id"=>$companyID, "activity_id"=>$activityId));

                    $this->_data["response"] = "success";
                    $name = ($this->_data['site_lang']=="english")? $est_name: $est_name_arb;
                    $this->_data["data"] = array("companyId"=>$companyID, "name"=>$name);
                    $this->_data['msg'] = lang("est_add_success_msg");

                }
                else
                {
                    $this->_data["response"] = "error";
                    $this->_data['msg'] = lang("general_error_msg");
                }
            }else{
                $this->_data["response"] = "error";
                $this->_data['msg'] = lang("label_mandatory_field");
            }


            $this->output($this->_data);

        }else{
            echo "Access denied";

        }
    }

    function registerNewIndividual()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $ind_name = (isset($_POST["ind_name"]) && $_POST["ind_name"]!="") ? customSanitize(trim($this->input->post('ind_name', true))):"";
            $ind_name_arb = (isset($_POST["ind_name_arb"]) && $_POST["ind_name_arb"]!="") ? customSanitize(trim($this->input->post('ind_name_arb', true))):"";
            $ind_contact = (isset($_POST["ind_contact"]) && $_POST["ind_contact"]!="") ? customSanitize(trim($this->input->post('ind_contact', true))):"";
            $ind_email = (isset($_POST["ind_email"]) && $_POST["ind_email"]!="") ? customSanitize(trim($this->input->post('ind_email', true))):0;
            $ind_emirates_id = (isset($_POST["ind_emirates_id"]) && $_POST["ind_emirates_id"]!="") ? customSanitize(trim($this->input->post('ind_emirates_id', true))):"";
            $ind_pass_no = (isset($_POST["ind_pass_no"]) && $_POST["ind_pass_no"]!="") ? customSanitize(trim($this->input->post('ind_pass_no', true))):"";
            $ind_license_no = (isset($_POST["ind_license_no"]) && $_POST["ind_license_no"]!="") ? customSanitize(trim($this->input->post('ind_license_no', true))):"";
            $ind_tcode = (isset($_POST["ind_tcode"]) && $_POST["ind_tcode"]!="") ? customSanitize(trim($this->input->post('ind_tcode', true))):"";
            $countryCode = (isset($_POST["countryCode"]) && $_POST["countryCode"]!="") ? customSanitize(trim($this->input->post('countryCode', true))):"";

            if($ind_name!="" && $ind_name_arb!="" )
            {
                $fieldArray = array("emiratesID"=> $ind_emirates_id, "passportNumber"=>$ind_pass_no, "drivingLicenseNo"=>$ind_license_no,
                    "fullName"=>$ind_name, "fullName_Arabic"=>$ind_name_arb,
                     "countryCode"=>$countryCode, "email"=>$ind_email, "contactNumber"=>$ind_contact , "registerDateTime"=>date("Y-m-d H:i", time()));
                $indId = $this->sql_model->insertRecord('freelance_drivers', $fieldArray);


                if($indId && is_numeric($indId) &&  $indId > 0)
                {


                    $this->_data["response"] = "success";
                    $name = ($this->_data['site_lang']=="english")? $ind_name: $ind_name_arb;
                    $this->_data["data"] = array("companyId"=>$indId, "name"=>$name);
                    $this->_data['msg'] = lang("ind_add_success_msg");

                }
                else
                {
                    $this->_data["response"] = "error";
                    $this->_data['msg'] = lang("general_error_msg");
                }
            }else{
                $this->_data["response"] = "error";
                $this->_data['msg'] = lang("label_mandatory_field");
            }


            $this->output($this->_data);

        }else{
            echo "Access denied";

        }
    }

    function approveRequest()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post('id'):"";

            if($id!="")
            {
                $request_data = $this->sql_model->get_table_colums('request_to_attent', '*', ' where id=' . $id . '', true);
                $company_data = $this->sql_model->get_table_colums('companies', '*', ' where id=' . $request_data['company_id'] . '', true);
                if ($this->sql_model->updateRecord('request_to_attent', array('request_status' => 'approved'), array('id' => $id))) {




                    /* $subject = 'Dubai Tourism request to attend';
                     $body = 'Your request has been approved by Dubai Tourism, you are requested to be available on '.$request_data['attend_date'].'';
                     $result = $this->email
                        ->from('info@dubaitourism')
                        ->to($company_data['email_address'])
                        ->bcc('anthonyroi89@gmail.com')
                        ->subject($subject)
                        ->message($body)
                        ->send();*/
                    /*
                                $to = $company_data['email_address']
                                $subject =  'Dubai Tourism request to attend';
                                $txt ='Your request has been approved by Dubai Tourism, you are requested to be available on '.$request_data['attend_date'].'';
                                $headers = "From: info@dubaitourism.com" . "\r\n" .
                                "CC: anthonyroi89@gmail.com";

                                mail($to,$subject,$txt,$headers);*/


                    $this->_data['response'] = 'success';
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

    function changeRequestDate()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post('id'):"";
            $date  = (isset($_POST["date"]) && $_POST["date"]!="")?$this->input->post('date'):"";
            if($id!="" && $date!="")
            {
                if($this->sql_model->updateRecord('request_to_attent', array('attend_date'=>$date), array('id'=>$id)))
                {
                    $this->_data['response'] = "success";
                }
                else
                {
                    $this->_data['response'] = "error";
                }
            }else{
                $this->_data['response'] = "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";

        }

    }

    function get_company_details()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post('id'):"";
            //$id = $this->input->post('id', true);

            if($id!="" && is_numeric($id))
            {
                $designationEng = array("1"=>"Manager", "2"=>"Owner", "3"=>"PRO", "4"=>"Secretary", "5"=>"Others");
                $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");


                $data = $this->sql_model->get_table_colums("companies", "id, pro_name, pro_email, pro_contact_no, email_address, phone_no, landline, contact_designation, contact_provider_name, contact_provided_by", " WHERE id=".$id."" ,true);
                if(is_array($data) && count($data)>0)
                {
                    if($data['contact_designation']!=""){
                        $contact_designation   = ($this->_data['site_lang']=="english")?$designationEng[$data['contact_designation']]:$designationArb[$data['contact_designation']];
                    }else{
                        $contact_designation   = ($this->_data['site_lang']=="english")?$designationEng[5]:$designationArb[5];

                    }

                    $data["designation"]=$contact_designation;
                    $data["label_t_pro_name"]=$contact_designation.lang("label_t_pro_name");
                    $data["label_t_pro_email"]=$contact_designation.lang("label_t_pro_email");
                    $data["label_t_pro_contact"]=$contact_designation.lang("label_t_pro_contact");

                    $this->_data["response"]="success";
                    $this->_data["data"]= $data;
                }else{
                    $this->_data["response"]="error";
                }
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

            if(isset($_POST["query"]))
            {

                $query =  (isset($_POST["query"]) && $_POST["query"]!="")?customSanitize($this->input->post('query', true)):"";
                $unit_type =  (isset($_POST["query"]) && $_POST["unit_type"]!="")?customSanitize($this->input->post('unit_type', true)):"";

                if($unit_type =="Individual")
                {
                    $data= $this->individual_complaint_model->getIndividualByName(array("query"=>$query, "site_lang"=>$this->_data['site_lang'] ));
                    if(is_array($data) && count($data)>0)
                    {
                        $this->_data["response"] = "success";
                        $this->_data["data"] =  $data;
                    }
                    else
                    {
                        $this->_data["response"] = "error";
                    }

                }else if($unit_type =="UnLicensed")
                {
                    $data= $this->individual_complaint_model->get_unlicensed_companies(array("query"=>$query, "site_lang"=>$this->_data['site_lang'] ));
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
                else{
                    $data= $this->sql_model->get_searched_companies(array("query"=>$query, "site_lang"=>$this->_data['site_lang'] , "licenseNo"=>$query));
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
            }
        }else{
            echo "Access denied";
        }



    }

    function getRequestToAttendSummary()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
           // $id = $this->input->post("id", true);
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post('id'):"";

            if($id!="" && is_numeric($id))
            {
                $data = $this->request_to_atten_model->getRequestToAttendDetails($id);
                if(is_array($data) && count($data) >0)
                {
                    $data["entry_datetime"]= date("Y-m-d h:i A", strtotime($data["entry_datetime"]));
                    $data["date_to_attend"]= date("Y-m-d h:i A", strtotime($data["date_to_attend"]));
                    $this->_data["response"]="success";
                    $this->_data["data"]= $data;
                }else{
                    $this->_data["response"]="error";
                }
            }else{
                $this->_data["response"]="error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }

    function markRequestToAttendAsActioned()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            // $id = $this->input->post("id", true);
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post('id'):"";

            if($id!="" && is_numeric($id))
            {
                if($this->_admin_profile['admin_profile']["role"]=="bsadmin")
                {
                    $actioned_by="Admin";
                }
                else if($this->_admin_profile['admin_profile']["role"]=="hos")
                {
                    $actioned_by="HOS";
                }
                else if($this->_admin_profile['admin_profile']["role"]=="cst")
                {
                    $actioned_by="Customer Service Team";
                }

                $actioned_by_id = $this->_admin_profile['admin_profile']["admin_id"];
                if($this->sql_model->updateRecord("establishments_request_to_atten", array("actioned"=>1, "actioned_by"=>$actioned_by, "actioned_by_id"=>$actioned_by_id), array("id"=>$id)))
                {
                    $this->_data["response"]="success";
                }else{
                    $this->_data["response"]="error";
                }
            }else{
                $this->_data["response"]="error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }

    function escalateRequestToAttend()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]))?$this->input->post("id", true):"";
            $notes = (isset($_POST["notes"]))?customSanitize($this->input->post("notes", true)):"";

            if($id!="" && is_numeric($id) && $notes!="")
            {
                $fieldArray= array("request_id"=>$id, "admin_id"=>$this->_admin_profile['admin_profile']["admin_id"], "notes"=>$notes );
                if($this->_admin_profile['admin_profile']["role"]=="bsadmin")
                {
                    $fieldArray["admin_type"]="Admin";
                }
                else if($this->_admin_profile['admin_profile']["role"]=="hos")
                {
                    $fieldArray["admin_type"]="HOS";
                }
                else if($this->_admin_profile['admin_profile']["role"]=="cst")
                {
                    $fieldArray["admin_type"]="Customer Service Team";
                }

                if($this->sql_model->insertRecord("escalate_requests", $fieldArray)){
                    $escalated_by = $fieldArray["admin_type"];
                    $escalated_by_id = $this->_admin_profile['admin_profile']["admin_id"];
                    $this->sql_model->updateRecord("establishments_request_to_atten", array("escalated"=>1, "escalated_by"=>$escalated_by, "escalated_by_id"=>$escalated_by_id), array("id"=>$id));
                    $this->_data["response"]="success";
                    $this->_data["data"] = $this->request_to_atten_model->getEscalateRequestToAttendNotes($id);
                }else{
                    $this->_data["response"]="error";
                }

            }
            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }

    function getEscalateRequestToAttendNotes()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]))?$this->input->post("id", true):"";

            if($id!="" && is_numeric($id) && $id > 0)
            {
                $data = $this->request_to_atten_model->getEscalateRequestToAttendNotes($id);
                if(is_array($data) && count($data) >0)
                {
                    $this->_data["response"]="success";
                    $this->_data["data"]= $data;
                }else{
                    $this->_data["response"]="error";
                }
            }else{
                $this->_data["response"]="error";
            }
            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }

    function  departments()
    {
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] =  $this->sql_model->get_table_colums('contact_departments');

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/company/contact_departments', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function add_department()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $department_name = (isset($_POST["department_name"]) && $_POST["department_name"]!="")?customSanitize(trim($this->input->post("department_name", true))):"";
            $department_name_arabic = (isset($_POST["department_name_arabic"]) && $_POST["department_name_arabic"]!="")?customSanitize(trim($this->input->post("department_name_arabic", true))):"";


            if($department_name!="" && $department_name_arabic!="")
            {
                if($this->sql_model->insertRecord("contact_departments", array("department_name"=>$department_name, "department_name_arabic"=>$department_name_arabic)))
                {
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("added_success_msg"));
                    redirect("/admin/request_to_attend/add_department/");
                }else{
                    $this->_data["response"]= "error";
                    $this->_data["msg"]= lang("nav_general_error_msg");
                }

                //added_success_msg
            }else{
                $this->_data["data"]= $_POST;
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
            }
        }

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/company/add_contact_department', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function edit_department($ID = "")
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $ID = (isset($_POST["ID"]) && is_numeric($_POST["ID"]))?$this->input->post("ID"):"";
            $department_name = (isset($_POST["department_name"]) && $_POST["department_name"]!="")?customSanitize(trim($this->input->post("department_name", true))):"";
            $department_name_arabic = (isset($_POST["department_name_arabic"]) && $_POST["department_name_arabic"]!="")?customSanitize(trim($this->input->post("department_name_arabic", true))):"";

            if($ID!="" && $department_name!="" && $department_name_arabic!="")
            {
               // $department_name = (isset($_POST["department_name"]))?$this->input->post("department_name", true):"";
               // $department_name_arabic = isset($_POST["department_name_arabic"])?$this->input->post("department_name_arabic", true):"";
                if($this->sql_model->updateRecord("contact_departments", array("department_name"=>$department_name, "department_name_arabic"=>$department_name_arabic), array("id"=>$ID)) )
                {
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("updated_success_msg"));
                    redirect("/admin/request_to_attend/edit_department/".$ID);
                }else{
                    $this->_data["response"]= "error";
                    $this->_data["msg"]= lang("nav_general_error_msg");
                }

                //added_success_msg
            }else{
                $this->_data["data"]= $_POST;
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
            }
        }

        if($ID!="" && is_numeric($ID))
        {
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['data'] =  $this->sql_model->get_table_colums("contact_departments", "*", " WHERE id = ".$ID."", true);

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/company/edit_contact_department', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }else{
            $this->load->view('admin/404', $this->_data);
        }

    }

    public function exportComplaintReport()
    {
        
        $this->lang->load('complaint');
        
        $parameters = array();
        
        $site_lang = "english";
        
        if(isset($_POST["site_lang"])){
            $site_lang= $this->input->post("site_lang", true);
        }
        
        $parameters = array();
        $parameters["typeId"]= (isset($_POST["typeId"]) && $_POST["typeId"]!="" && is_numeric($_POST["typeId"]))?customSanitize($this->input->post("typeId", true)):"";
        $parameters["unit_type"]= (isset($_POST["unit_type"]) && $_POST["unit_type"]!="" )? customSanitize($this->input->post("unit_type", true)):"";
        $parameters["ticketId"]= (isset($_POST["ticketId"]) && $_POST["ticketId"]!="" )? customSanitize($this->input->post("ticketId", true)):"";
        $parameters["hosId"]= (isset($_POST["hosId"]) && $_POST["hosId"]!="" )? customSanitize($this->input->post("hosId", true)):"";
        $parameters["departmentId"]= (isset($_POST["departmentId"]) && $_POST["departmentId"]!="" )? customSanitize($this->input->post("departmentId", true)):"";
        $parameters["complaintId"]= (isset($_POST["complaintId"]) && $_POST["complaintId"]!="" )? customSanitize($this->input->post("complaintId", true)):"";
        
        if( $this->_admin_profile['admin_profile']["role"]=="hos")
        {
            $parameters["hosId"]=  $this->_admin_profile['admin_profile']["id"];
        }
        
        
        
        if(isset($_POST["company"]) && $_POST["company"]!="" ){
            if(isset($_POST["unit_type"]) && $_POST["unit_type"]=="Individual")
            {
                $parameters["individual_id"]= customSanitize($this->input->post("company", true));
                
            }else{
                $parameters["company_id"]= customSanitize($this->input->post("company", true));
            }
        }
        
        $parameters["status"]= (isset($_POST["status"]) && $_POST["status"]!="")?customSanitize($this->input->post("status", true)):"";
        $parameters["from_date"]=(isset($_POST["from_date"]) && $_POST["from_date"]!="" && validateDate($_POST["from_date"]))? customSanitize($this->input->post("from_date", true)):"";
        $parameters["to_date"]= (isset($_POST["to_date"]) && $_POST["to_date"]!="" && validateDate($_POST["to_date"]))?customSanitize($this->input->post("to_date", true)):"";
        
        
        
        $data = $this->individual_complaint_model->getIndividualComplaintRequestForExport($parameters);
        
        
        
        // $parameters["nopagination"] = "yes";
        
        
        
        header('Content-Type: text/html; charset=utf-8');
        
        require_once(APPPATH . 'libraries/PHPExcel.php');
        
        $heading=array(lang("reference_number"), lang("ticket_number"), lang("assignee"),  lang("est_name"),
            lang("department_name"), lang("received_date"),lang("issue"),
            lang('ins_result_received_date'),  lang('ins_result'), lang('hos_sla') , lang('hos_sla_total'),
            lang('ins_sla'), lang('ins_sla_total'), lang('under_ins_sla'),
            lang('under_ins_total') , lang('ins_comp_sla') , lang('ins_comp_total'),
            lang('total_sla_time'));
        //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');
        
        //Create a new Object
        $objPHPExcel = new PHPExcel();
        
        
        
        
        $objPHPExcel->getActiveSheet()->setTitle("Complaint Report");
        
        
        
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
        
        
        foreach($data as $value){
            
            
            
            $startTime  =  date("Y-m-d H:i:s", time());
            $endTime  =  date("Y-m-d H:i:s", time());
            $pendingHosSLA= "";
            $pendingHosTotalSLA = "";
            
            
            $InspectorAssignedSLA= "";
            $InspectorAssignedTotalSLA = "";
            
            
            $UnderInspectionSLA= "";
            $UnderInspectionTotalSLA = "";
            
            
            $completedInspectionSLA= "";
            $completedInspectionTotalSLA = "";
            
            
            
            $id = $value["id"];
            
            
            $complaint_sla_data= $this->sql_model->get_table_colums("complaint_sla",  " * ", " where complaintId = ".$id." order by id asc");
            $startDateTimeData = $this->sql_model->get_table_colums("complaint_sla",  " * ", " where complaintId = ".$id." order by id asc", true);
            $closeDateTimeData = $this->sql_model->get_table_colums("complaint_sla",  " * ", " where complaintId = ".$id." order by id desc", true);
            
            if(isset($startDateTimeData["open_datetime"]) && $startDateTimeData["open_datetime"]!= "")
            {
                $startTime = date("Y-m-d H:i:s",strtotime($startDateTimeData["open_datetime"]));
            }
            
            if(isset($closeDateTimeData["close_datetime"]) && $closeDateTimeData["close_datetime"]!= "")
            {
                $endTime = date("Y-m-d H:i:s",strtotime($closeDateTimeData["close_datetime"]));
            }
            
            $totalTime  =  $this->individual_complaint_model->get_working_hours_for_sla($startTime, $endTime, $value["status"]) ;
            
            $totalSLA = 0;// $hours =  round($this->get_working_hours($startTime, $endTime, 2)) ;
            
            if(is_array($complaint_sla_data) && count($complaint_sla_data)>0)
            {
                foreach($complaint_sla_data as $com_value)
                {
                    
                    $totalSlaTime = "";
                    $slaTime = "";
                    /*  $slaSetting = $this->sql_model->get_table_colums("sla_settings",  " * ", " WHERE sla_status  = '".$com_value["status"]."'", true );
                    
                    
                    if(isset($com_value["open_datetime"]) && $com_value["open_datetime"]!="" && isset($com_value["close_datetime"]) && $com_value["close_datetime"]!="")
                    {
                    $hours  =  round($this->get_working_hours( date("Y-m-d H:i:s", strtotime($com_value["open_datetime"])) , date("Y-m-d H:i:s", strtotime($com_value["close_datetime"])), $com_value["status"]),2) ;
                    $totalSlaTime =  ($hours > 0)? convert_sla_time($hours):"0 hour(s) and 0 minute(s).";
                    }
                    else if(isset($com_value["open_datetime"]) && $com_value["open_datetime"]!="")
                    {
                    
                    $hours =  round($this->get_working_hours(date("Y-m-d H:i:s",strtotime($com_value["open_datetime"])), date("Y-m-d H:i:s", time())), 2) ;
                    
                    $totalSlaTime =  ($hours > 0)? convert_sla_time($hours):"0 hour(s) and 0 minute(s).";
                    } */
                    
                    $slaSetting = $this->sql_model->get_table_colums("sla_settings",  " * ", " WHERE sla_status  = '".$com_value["status"]."'", true );
                    
                    
                    if(isset($com_value["open_datetime"]) && $com_value["open_datetime"]!="" && isset($com_value["close_datetime"]) && $com_value["close_datetime"]!="")
                    {
                        
                        $totalSlaTime =  $this->individual_complaint_model->get_working_hours_for_sla(date("Y-m-d H:i:s",strtotime($com_value["open_datetime"])), date("Y-m-d H:i:s", strtotime($com_value["close_datetime"])), $com_value["status"] ) ;
                        
                    }
                    else if(isset($com_value["open_datetime"]) && $com_value["open_datetime"]!="")
                    {
                        
                        $totalSlaTime =  $this->individual_complaint_model->get_working_hours_for_sla(date("Y-m-d H:i:s",strtotime($com_value["open_datetime"])), date("Y-m-d H:i:s", time()), $com_value["status"] ) ;
                        
                        
                    }
                    
                    if(isset($slaSetting["id"]) && $slaSetting["id"]!="")
                    {
                        $slaTime = $slaSetting["sla_time"];
                    }else{
                        $slaTime = "8";
                    }
                    
                    if($com_value["status"] =="Pending for HOS" || $com_value["status"] =="Assigned to HOS")
                    {
                        $pendingHosSLA= $slaTime;
                        $pendingHosTotalSLA = $totalSlaTime;
                    }else if($com_value["status"] =="Inspector Assigned" )
                    {
                        $InspectorAssignedSLA= $slaTime;
                        $InspectorAssignedTotalSLA = $totalSlaTime;
                    }
                    else if($com_value["status"] =="Under Inspection" )
                    {
                        $UnderInspectionSLA= $slaTime;
                        $UnderInspectionTotalSLA = $totalSlaTime;
                    }
                    else if($com_value["status"] =="Inspection Completed" )
                    {
                        $completedInspectionSLA= $slaTime;
                        $completedInspectionTotalSLA =$totalSlaTime;
                    }
                    
                }
            }
            
            
            $createdby = $value["created_by"];
            
            if($createdby == "bsadmin")
            {
                $createdby  = "Admin";
            }
            
            $companyName = "";
            if($value["referenceType"] =="Individual")
            {
                $companyName =  ($site_lang=="english")?$value['fullName']:$value['fullName_Arabic'];
            }else{
                $companyName =  ($site_lang=="english")?$value['company_name']:$value['company_name_arabic'];
            }
            $complaintTypeName = ($site_lang=="english")?$value['complaintTypeName']:$value['complaintTypeName_Arabic'] ;
            
            $completed_date =  (isset($value["completed_date"]) && $value["completed_date"]!= "")? date("Y-m-d h:i A", strtotime($value['completed_date'])):"";
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["id"] );
            
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["id"] );
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$value["ticketId"] );
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$value["Inspectors"] );
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$companyName );
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,(isset($value["sectionName"]))?$value["sectionName"]:"");
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,date("Y-m-d h:i A", strtotime($value['createdOn'])));
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$complaintTypeName);
            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,$value["completed_date"]);
            $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,$value["TaskResult"]);
            $objPHPExcel->getActiveSheet()->setCellValue('J'.$row, $pendingHosSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('K'.$row, $pendingHosTotalSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('L'.$row, $InspectorAssignedSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('M'.$row, $InspectorAssignedTotalSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('N'.$row, $UnderInspectionSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('O'.$row, $UnderInspectionTotalSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('P'.$row, $completedInspectionSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('Q'.$row, $completedInspectionTotalSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('R'.$row, $totalTime);
            
            
            $row++;
            $no++;
        }
        //Freeze pane
        $objPHPExcel->getActiveSheet()->freezePane('A2');
        //Cell Style
        $styleArray = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        
        
        $objPHPExcel->getActiveSheet()->getStyle('A1:R'.$maxrow)->applyFromArray($styleArray);
        
        $objPHPExcel->getActiveSheet()->getStyle('A1:R1')->getFont()->setBold(true);
        //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);
        
        
        //Save as an Excel BIFF (xls) file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="IMS-Complaint-Report-'.date("Y-m-d", time()).'.xls"');
        header('Cache-Control: max-age=0');
        
        $objWriter->save('php://output');
        exit();
    }
    
    
    public function exportComplaintReport_old()
    {

        $this->lang->load('complaint');

        $parameters = array();

        $site_lang = "english";

        if(isset($_POST["site_lang"])){
            $site_lang= $this->input->post("site_lang", true);
        }

        $parameters = array("UserId"=>$this->_admin_profile["admin_id"]);
        $parameters["typeId"]= (isset($_POST["typeId"]) && $_POST["typeId"]!="" && is_numeric($_POST["typeId"]))?customSanitize($this->input->post("typeId", true)):"";
        $parameters["unit_type"]= (isset($_POST["unit_type"]) && $_POST["unit_type"]!="" )? customSanitize($this->input->post("unit_type", true)):"";
        $parameters["ticketId"]= (isset($_POST["ticketId"]) && $_POST["ticketId"]!="" )? customSanitize($this->input->post("ticketId", true)):"";
        $parameters["hosId"]= (isset($_POST["hosId"]) && $_POST["hosId"]!="" )? customSanitize($this->input->post("hosId", true)):"";
        $parameters["departmentId"]= (isset($_POST["departmentId"]) && $_POST["departmentId"]!="" )? customSanitize($this->input->post("departmentId", true)):"";
        $parameters["complaintId"]= (isset($_POST["complaintId"]) && $_POST["complaintId"]!="" )? customSanitize($this->input->post("complaintId", true)):"";
        
        if( $this->_admin_profile['admin_profile']["role"]=="hos")
        {
            $parameters["hosId"]=  $this->_admin_profile['admin_profile']["id"];
        }
        
        
        
        if(isset($_POST["company"]) && $_POST["company"]!="" ){
            if(isset($_POST["unit_type"]) && $_POST["unit_type"]=="Individual")
            {
                $parameters["individual_id"]= customSanitize($this->input->post("company", true));
                
            }else{
                $parameters["company_id"]= customSanitize($this->input->post("company", true));
            }
        }
        $parameters["status"]= (isset($_POST["status"]) && $_POST["status"]!="")?customSanitize($this->input->post("status", true)):"";
        $parameters["from_date"]=(isset($_POST["from_date"]) && $_POST["from_date"]!="" && validateDate($_POST["from_date"]))? customSanitize($this->input->post("from_date", true)):"";
        $parameters["to_date"]= (isset($_POST["to_date"]) && $_POST["to_date"]!="" && validateDate($_POST["to_date"]))?customSanitize($this->input->post("to_date", true)):"";
        
        
        
        $data = $this->individual_complaint_model->getIndividualComplaintRequestForExport($parameters);


        // $parameters["nopagination"] = "yes";



        header('Content-Type: text/html; charset=utf-8');

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $heading=array(lang("reference_number"), lang("ticket_number"), lang("assignee"),  lang("est_name"),
            lang("department_name"), lang("received_date"),lang("issue"),
            lang('ins_result_received_date'),  lang('ins_result'), lang('hos_sla') , lang('hos_sla_total'),
            lang('ins_sla'), lang('ins_sla_total'), lang('under_ins_sla'),
            lang('under_ins_total') , lang('ins_comp_sla') , lang('ins_comp_total'),
            lang('total_sla_time'));
        
        //Create a new Object
        $objPHPExcel = new PHPExcel();




        $objPHPExcel->getActiveSheet()->setTitle("Complaint Report");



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


        foreach($data as $value){
            
            
            
            $startTime  =  date("Y-m-d H:i:s", time());
            $endTime  =  date("Y-m-d H:i:s", time());
            $pendingHosSLA= "";
            $pendingHosTotalSLA = "";
            
            
            $InspectorAssignedSLA= "";
            $InspectorAssignedTotalSLA = "";
            
            
            $UnderInspectionSLA= "";
            $UnderInspectionTotalSLA = "";
            
            
            $completedInspectionSLA= "";
            $completedInspectionTotalSLA = "";
            
            
            
            $id = $value["id"];
            
            
            $complaint_sla_data= $this->sql_model->get_table_colums("complaint_sla",  " * ", " where complaintId = ".$id." order by id asc");
            $startDateTimeData = $this->sql_model->get_table_colums("complaint_sla",  " top 1 [open_datetime]  ", " where complaintId = ".$id." order by id asc");
            $startDateTimeData = $this->sql_model->get_table_colums("complaint_sla",  "  1 close_datetime ", " where complaintId = ".$id." order by id desc");
            
            if(isset($startDateTimeData["open_datetime"]) && $startDateTimeData["open_datetime"]!= "")
            {
                $startTime = date("Y-m-d H:i:s",strtotime($value["open_datetime"]));
            }
            
            if(isset($startDateTimeData["close_datetime"]) && $startDateTimeData["close_datetime"]!= "")
            {
                $endTime = date("Y-m-d H:i:s",strtotime($value["close_datetime"]));
            }
            
            $totalSLA = 0;// $hours =  round($this->get_working_hours($startTime, $endTime, 2)) ;
            
            if(is_array($complaint_sla_data) && count($complaint_sla_data)>0)
            {
                foreach($complaint_sla_data as $com_value)
                {
                    
                    $totalSlaTime = "";
                    $slaTime = "";
                    $slaSetting = $this->sql_model->get_table_colums("sla_settings",  " * ", " WHERE sla_status  = '".$com_value["status"]."'", true );
                    
                    
                    if(isset($com_value["open_datetime"]) && $com_value["open_datetime"]!="" && isset($com_value["close_datetime"]) && $com_value["close_datetime"]!="")
                    {
                        $hours  =  round($this->get_working_hours( date("Y-m-d H:i:s", strtotime($com_value["open_datetime"])) , date("Y-m-d H:i:s", strtotime($com_value["close_datetime"]))),2) ;
                        $totalSlaTime =  ($hours > 0)? convert_sla_time($hours):"0 hour(s) and 0 minute(s).";
                    }
                    else if(isset($com_value["open_datetime"]) && $com_value["open_datetime"]!="")
                    {
                        
                        $hours =  round($this->get_working_hours(date("Y-m-d H:i:s",strtotime($com_value["open_datetime"])), date("Y-m-d H:i:s", time())), 2) ;
                        
                        $totalSlaTime =  ($hours > 0)? convert_sla_time($hours):"0 hour(s) and 0 minute(s).";
                    }
                    
                    $totalSLA+=$hours;
                    
                    
                    
                    if(isset($slaSetting["id"]) && $slaSetting["id"]!="")
                    {
                        $slaTime = $slaSetting["sla_time"];
                    }else{
                        $slaTime = "8";
                    }
                    
                    if($com_value["status"] =="Pending for HOS" || $com_value["status"] =="Assigned to HOS")
                    {
                        $pendingHosSLA= $slaTime;
                        $pendingHosTotalSLA = $totalSlaTime;
                    }else if($com_value["status"] =="Inspector Assigned" )
                    {
                        $InspectorAssignedSLA= $slaTime;
                        $InspectorAssignedTotalSLA = $totalSlaTime;
                    }
                    else if($com_value["status"] =="Under Inspection" )
                    {
                        $UnderInspectionSLA= $slaTime;
                        $UnderInspectionTotalSLA = $totalSlaTime;
                    }
                    else if($com_value["status"] =="Inspection Completed" )
                    {
                        $completedInspectionSLA= $slaTime;
                        $completedInspectionTotalSLA =$totalSlaTime;
                    }
                    
                }
            }
            
            
            $createdby = $value["created_by"];
            
            if($createdby == "bsadmin")
            {
                $createdby  = "Admin";
            }
            
            $companyName = "";
            if($value["referenceType"] =="Individual")
            {
                $companyName =  ($site_lang=="english")?$value['fullName']:$value['fullName_Arabic'];
            }else{
                $companyName =  ($site_lang=="english")?$value['company_name']:$value['company_name_arabic'];
            }
            $complaintTypeName = ($site_lang=="english")?$value['complaintTypeName']:$value['complaintTypeName_Arabic'] ;
            
            $completed_date =  (isset($value["completed_date"]) && $value["completed_date"]!= "")? date("Y-m-d h:i A", strtotime($value['completed_date'])):"";
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["id"] );
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row,$value["ticketId"] );
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$value["Inspectors"] );
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$companyName );
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,(isset($value["sectionName"]))?$value["sectionName"]:"");
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,date("Y-m-d h:i A", strtotime($value['createdOn'])));
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$complaintTypeName);
            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row,$value["completed_date"]);
            $objPHPExcel->getActiveSheet()->setCellValue('I'.$row,$value["TaskResult"]);
            $objPHPExcel->getActiveSheet()->setCellValue('J'.$row, $pendingHosSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('K'.$row, $pendingHosTotalSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('L'.$row, $InspectorAssignedSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('M'.$row, $InspectorAssignedTotalSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('N'.$row, $UnderInspectionSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('O'.$row, $UnderInspectionTotalSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('P'.$row, $completedInspectionSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('Q'.$row, $completedInspectionTotalSLA);
            $objPHPExcel->getActiveSheet()->setCellValue('R'.$row, ($totalSLA > 0)? convert_sla_time($totalSLA):"0 hour(s) and 0 minute(s)." );
            
            $row++;
            $no++;
        }
        //Freeze pane
        $objPHPExcel->getActiveSheet()->freezePane('A2');
        //Cell Style
        $styleArray = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                )
            )
        );
        
        
        $objPHPExcel->getActiveSheet()->getStyle('A1:R'.$maxrow)->applyFromArray($styleArray);
        
        $objPHPExcel->getActiveSheet()->getStyle('A1:R1')->getFont()->setBold(true);
        //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);
        
        
        //Save as an Excel BIFF (xls) file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');
        
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="IMS-Complaint-Report-'.date("Y-m-d", time()).'.xls"');
        header('Cache-Control: max-age=0');
        
        $objWriter->save('php://output');
        exit();
    }
    
    function get_working_hours($ini_str,$end_str, $status=""){
        
        $startTime = "08:00:00";
        $endTime = "17:00:00";
        $stime = 8;
        $etime = 17;
        
        if($status!= "")
        {
            
            if(trim($status)== "Assigned to HOS")
            {
                $status =  "Pending for HOS";
            }
            
            $slaSetting = $this->sql_model->get_table_colums("sla_settings",  " * ", " WHERE sla_status  = '".trim($status)."'", true );
            if(isset($slaSetting["id"]) && $slaSetting["id"]!= "" && $slaSetting["id"] > 0)
            {
                $startTime = $slaSetting["start_time"];
                $endTime = $slaSetting["end_time"];
                
                $stimeData = explode(":",  $slaSetting["start_time"]);
                $etimeData = explode(":",  $slaSetting["end_time"]);
                
                if(isset($stimeData[0]) && $stimeData[0]!= "")
                {
                    $stime = $stimeData[0];
                }
                if(isset($etimeData[0]) && $etimeData[0]!= "")
                {
                    $etime = $etimeData[0];
                }
            }
            
            
        }
        
        
        //config
        $ini_time = [$stime,0]; //hr, min
        $end_time = [$etime,0]; //hr, min
        
        $sDate = date("Y-m-d", strtotime($ini_str));
        $startData = $sDate." ".$startTime;
        $startData1 = date("Y-m-d H:i:s", strtotime($startData));
        $startData2 = date("Y-m-d H:i:s", strtotime($sDate." ".$endTime));
        
        $sDate = date("Y-m-d", strtotime($end_str));
        $endData = $sDate." ".$startTime;
        $endData1 = date("Y-m-d H:i:s", strtotime($endData));
        $endData2 = date("Y-m-d H:i:s", strtotime($sDate." ".$endTime));
        
        
        /*     $endDate = date("Y-m-d", strtotime($end_str));
         $endDate = $endDate." 17:00:00";
         $endDate = date("Y-m-d H:i:s", strtotime($endDate));*/
        
        
        if(strtotime($ini_str) <  strtotime($startData1))
        {
            $ini_str = $startData1;
        }else if(strtotime($ini_str) > strtotime($startData2) )
        {
            $ini_str = $startData2;//date("Y-m-d H:i:s", strtotime($sDate.'+8 hours'));
        }
        
        if(strtotime($end_str) <  strtotime($endData1))
        {
            $end_str = $endData1;
        }else if(strtotime($end_str) > strtotime($endData2) )
        {
            $end_str = $endData2;//date("Y-m-d H:i:s", strtotime($sDate.'+8 hours'));
        }
        
        
        
        
        //date objects
        $ini = date_create($ini_str);
        
        
        
        $ini_wk = date_time_set(date_create($ini_str),$ini_time[0],$ini_time[1]);
        
        $end = date_create($end_str);
        
        $end_wk = date_time_set(date_create($end_str),$end_time[0],$end_time[1]);
        
        
        
        //days
        $workdays_arr = $this->get_workdays($ini,$end);
        
        
        $workdays_count = count($workdays_arr);
        
        $workday_seconds = (($end_time[0] * 60 + $end_time[1]) - ($ini_time[0] * 60 + $ini_time[1])) * 60;
        
        
        //get time difference
        $ini_seconds = 0;
        $end_seconds = 0;
        
        if(in_array($ini->format('Y-m-d'),$workdays_arr)) {
            $ini_seconds = $ini->format('U') - $ini_wk->format('U');
            
        }
        
        if(in_array($end->format('Y-m-d'),$workdays_arr)){
            $end_seconds = $end_wk->format('U') - $end->format('U');
            
        }
        
        
        
        $seconds_dif = $ini_seconds > 0 ? $ini_seconds : 0;
        
        
        if($end_seconds > 0) {
            $seconds_dif += $end_seconds;
        }
        //final calculations
        $working_seconds = ($workdays_count * $workday_seconds) - $seconds_dif;
        
        
        //  $ini_str.' - '.$end_str.'; Working Hours:'.($working_seconds / 3600).b();
        return $working_seconds / 60; //return hrs
    }
    
    
    function get_working_hours_old($ini_str,$end_str){
        
        
        //config
        $ini_time = [8,0]; //hr, min
        $end_time = [17,0]; //hr, min
        
        $sDate = date("Y-m-d", strtotime($ini_str));
        $startData = $sDate." 08:00:00";
        $startData1 = date("Y-m-d H:i:s", strtotime($startData));
        $startData2 = date("Y-m-d H:i:s", strtotime($sDate." 17:00:00"));
        
        $sDate = date("Y-m-d", strtotime($end_str));
        $endData = $sDate." 08:00:00";
        $endData1 = date("Y-m-d H:i:s", strtotime($endData));
        $endData2 = date("Y-m-d H:i:s", strtotime($sDate." 17:00:00"));
        
        
        /*     $endDate = date("Y-m-d", strtotime($end_str));
         $endDate = $endDate." 17:00:00";
         $endDate = date("Y-m-d H:i:s", strtotime($endDate));*/
        
        
        if(strtotime($ini_str) <  strtotime($startData1))
        {
            $ini_str = $startData1;
        }else if(strtotime($ini_str) > strtotime($startData2) )
        {
            $ini_str = $startData2;//date("Y-m-d H:i:s", strtotime($sDate.'+8 hours'));
        }
        
        if(strtotime($end_str) <  strtotime($endData1))
        {
            $end_str = $endData1;
        }else if(strtotime($end_str) > strtotime($endData2) )
        {
            $end_str = $endData2;//date("Y-m-d H:i:s", strtotime($sDate.'+8 hours'));
        }
        
        
        
        
        //date objects
        $ini = date_create($ini_str);
        
        
        
        $ini_wk = date_time_set(date_create($ini_str),$ini_time[0],$ini_time[1]);
        
        $end = date_create($end_str);
        
        $end_wk = date_time_set(date_create($end_str),$end_time[0],$end_time[1]);
        
        
        
        //days
        $workdays_arr = $this->get_workdays($ini,$end);
        
        
        $workdays_count = count($workdays_arr);
        
        $workday_seconds = (($end_time[0] * 60 + $end_time[1]) - ($ini_time[0] * 60 + $ini_time[1])) * 60;
        
        
        //get time difference
        $ini_seconds = 0;
        $end_seconds = 0;
        
        if(in_array($ini->format('Y-m-d'),$workdays_arr)) {
            $ini_seconds = $ini->format('U') - $ini_wk->format('U');
            
        }
        
        if(in_array($end->format('Y-m-d'),$workdays_arr)){
            $end_seconds = $end_wk->format('U') - $end->format('U');
            
        }
        
        
        
        $seconds_dif = $ini_seconds > 0 ? $ini_seconds : 0;
        
        
        if($end_seconds > 0) {
            $seconds_dif += $end_seconds;
        }
        //final calculations
        $working_seconds = ($workdays_count * $workday_seconds) - $seconds_dif;
        
        
        //  $ini_str.' - '.$end_str.'; Working Hours:'.($working_seconds / 3600).b();
        return $working_seconds / 60; //return hrs
    }
    
    function get_workdays($ini,$end){
        //config
        $skipdays = [6,0]; //saturday:6; sunday:0
        $skipdates = []; //eg: ['2016-10-10'];
        //vars
        $current = clone $ini;
        $current_disp = $current->format('Y-m-d');
        $end_disp = $end->format('Y-m-d');
        $days_arr = [];
        //days range
        while($current_disp <= $end_disp){
            if(!in_array($current->format('w'),$skipdays) && !in_array($current_disp,$skipdates)){
                $days_arr[] = $current_disp;
            }
            $current->add(new DateInterval('P1D')); //adds one day
            $current_disp = $current->format('Y-m-d');
        }
        return $days_arr;
    }
    
    


    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

