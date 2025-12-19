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

class Ind_complaint extends CI_Controller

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
        $this->listing();
    }

    function listing($id="")
    {

        $parameters = array();
        $this->_data['isHOS'] = "NO";
        if( $this->_admin_profile['admin_profile']["role"]=="hos")
        {
            $parameters["hosId"]=  $this->_admin_profile['admin_profile']["id"];
            $this->_data['isHOS']  = "YES";
        }
        
       
        

        if($id!="" && is_numeric($id) && $id > 0)
        {
            $parameters["complaintId"] =  $id;
            $this->_data["complaintId"] = $id;
            
        }
      
         $total_records = $this->individual_complaint_model->getIndividualComplaintRequestCount($parameters);

        $config = array();
        $config["base_url"] = base_url() . "admin/ind_complaint/complaintListingAjax";
        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        $page = 0;//($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;
        $parameters["limit"] = $config["per_page"];
        $parameters["start"] = $page;

        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;


        $this->_data['data'] = $this->individual_complaint_model->getIndividualComplaintRequest($parameters);
      
        
        
        $this->_data["complaint_types"] = $this->sql_model->get_table_colums('complaint_types');
        $this->_data["admin_profile"]=  $this->_admin_profile;
        $this->_data['hos_data'] = $this->sql_model->get_table_colums('inspection_hos', ' distinct id, full_name', " ORDER BY full_name ASC");
        $this->_data['complaint_sections'] = $this->sql_model->get_table_colums('complaint_sections', 'id, sectionName', " ORDER BY sectionName ASC");
       
        
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/ind_complaint/individual_complaint', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function complaintListingAjax()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $config = array();
            $config["base_url"] = base_url() . "admin/ind_complaint/complaintListingAjax";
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

            $this->load->view('admin/ind_complaint/ajax_individual_complaints', $this->_data);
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

                
                $status = "";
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
                
                $fieldArray = array("referenceType"=>$unit_type,"ticketId"=> $ticketId,  "complaintTypeId"=>$typeId, "creator_id"=>$this->_admin_profile["admin_id"],"note"=>$notes,
                    "priority"=>$priority, "createdOn"=>date("Y-m-d H:i", time()), "created_by"=>$createdBy,
                    "hos_id"=>$hos_id, "departmentId"=>$sectionId);
                if($unit_type == "Individual")
                {
                    $fieldArray["individual_id"] = $companyID;
                }else{
                    $fieldArray["company_id"] = $companyID;
                }

                
                

                if($option == "save_as_draft")
                {
                    $fieldArray["status"] = "Draft";
                    $status = "Draft";
                }else{
                    $fieldArray["status"] = "Assigned to HOS";
                    $status = "Assigned to HOS";
                }

               
                
                if (isset($_FILES['attachment']['name']) && $_FILES['attachment']['name'] != "" && $_FILES['attachment']["size"] > 0) {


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
                        
                        $slaLastData = $this->sql_model->get_table_colums('complaint_sla', " top 1  id ", " WHERE complaintId = ".$complaintId."  order by id desc", true);
                        
                        if(isset($slaLastData["id"]) && $slaLastData["id"]!= "" && $slaLastData["id"] > 0)
                        {
                            $this->sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('id' =>$slaLastData["id"] ));
                        }
                       
                        $this->sql_model->insertRecord("complaint_sla", array("complaintId"=>$complaintId, "status"=>$status, "open_datetime"=>date("Y-m-d H:i:s", time())));
                        
                        // create pool task.
                        
                        $complaintPoolTaskTimeData  = $this->sql_model->get_table_colums('general_setting', "*", " WHERE setting_key =  'external_pool'", true);
                        $poolData   = $this->sql_model->get_table_colums('pool_settings', "id", " WHERE pool_type =  'external_pool'", true);
                        $poolId = (isset($poolData["id"]) && $poolData["id"]!= "" && $poolData["id"] > 0)?$poolData["id"]:0;
                        
                        $taskDueDateTime = (isset($complaintPoolTaskTimeData["setting_value"]) && $complaintPoolTaskTimeData["setting_value"]!= "")?"+".$complaintPoolTaskTimeData["setting_value"]." hours":"+3 hours";
                        $new_timestamp = strtotime($taskDueDateTime, time());
                        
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
                        
                        $due_date_time =   date('Y-m-d H:i', $new_timestamp); 
                        $poolArray = array( 'list_id'=>9,
                            'priority'=>$complaintPriority,
                            'inspection_type_id'=>1,
                            'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                            "inspection_type"=>"single-task", "group_id"=>$this->_group_id,"complaintId"=>$complaintId  );
                        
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
                        $hosData   = $this->sql_model->get_table_colums('inspection_hos', '  id, full_name, email ', " where id = ".$hos_id."", true);
                        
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
                    redirect("/admin/ind_complaint/add_new_complaint");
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
        $this->load->view('admin/ind_complaint/add_new_complaint', $this->_data);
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

                $unit_type = (isset($_POST["unit_type"]) )?customSanitize($this->input->post("unit_type", true)):"";
                $priority = (isset($_POST["priority"]) )?customSanitize($this->input->post("priority", true)):"";
                $notes = (isset($_POST["notes"]) && $_POST["notes"]!="")?customSanitize($this->input->post("notes", true)):"";
                $ticketId = (isset($_POST["ticketId"]) && $_POST["ticketId"]!="")?customSanitize($this->input->post("ticketId", true)):"";

                $hos_id = (isset($_POST["hos_id"]) && $_POST["hos_id"]!="")?customSanitize($this->input->post("hos_id", true)):"";
                $sectionId = (isset($_POST["departmentId"]) && $_POST["departmentId"]!="")?customSanitize($this->input->post("departmentId", true)):"";


                $option = (isset($_POST["option"]))?$this->input->post("option", true):"";

                $fieldArray = array("referenceType"=>$unit_type, "ticketId"=>$ticketId,  "complaintTypeId"=>$typeId, "creator_id"=>$this->_admin_profile["admin_id"],"note"=>$notes,
                    "priority"=>$priority, "createdOn"=>date("Y-m-d H:i", time()), "created_by"=>"cst", "hos_id"=>$hos_id, "departmentId"=>$sectionId );
                if($unit_type == "Individual")
                {
                    $fieldArray["individual_id"] = $companyID;
                }else{
                    $fieldArray["company_id"] = $companyID;
                }

                $fieldArray["status"] = "Assigned to HOS";
                $status = "Assigned to HOS";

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
                    $this->_data['msg'] =  lang("success_msg");
                    $this->_data['response'] = "success";

                    if( $fieldArray["status"] = "Assigned to HOS")
                    {

                        $slaLastData = $this->sql_model->get_table_colums('complaint_sla', " top 1  id ", " WHERE complaintId = ".$id."  order by Id desc", true);
                        
                        if(isset($slaLastData["id"]) && $slaLastData["id"]!= "" && $slaLastData["id"] > 0)
                        {
                            $this->sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('id' =>$slaLastData["id"] ));
                        }
                        
                        $this->sql_model->insertRecord("complaint_sla", array("complaintId"=>$id, "status"=>$fieldArray["status"], "open_datetime"=>date("Y-m-d H:i:s", time())));
                        
                        
                        /* $isSlaPresent = $this->sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId  = ".$id." AND status ='".$fieldArray["status"]."'", true);

                        if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                        {
                            $this->sql_model->updateRecord('complaint_sla', array("complaintId"=>$id, "status"=> $fieldArray["status"], "open_datetime"=>date("Y-m-d H:i:s", time())), array("id"=>$isSlaPresent["id"]));

                        }else{
                            $this->sql_model->insertRecord("complaint_sla", array("complaintId"=>$id, "status"=> $fieldArray["status"], "open_datetime"=>date("Y-m-d H:i:s", time())));

                        } */
                        
                        // create pool task.
                        
                        $complaintPoolTaskTimeData  = $this->sql_model->get_table_colums('general_setting', "*", " WHERE setting_key =  'external_pool'", true);
                        $poolData   = $this->sql_model->get_table_colums('pool_settings', "id", " WHERE pool_type =  'external_pool'", true);
                        $poolId = (isset($poolData["id"]) && $poolData["id"]!= "" && $poolData["id"] > 0)?$poolData["id"]:0;
                        
                        $taskDueDateTime = (isset($complaintPoolTaskTimeData["setting_value"]) && $complaintPoolTaskTimeData["setting_value"]!= "")?$complaintPoolTaskTimeData["setting_value"]:"+3 hours";
                        $new_timestamp = strtotime($taskDueDateTime, time());
                        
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
                        
                        $due_date_time =   date('Y-m-d H:i', $new_timestamp);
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
                            $taskID = $this->sql_model->updateRecord('tasks', $poolArray, array("id"=>$complaintTaskData["id"] ));
                        }else {
                            $taskID = $this->sql_model->insertRecord('tasks', $poolArray);
                        }
                       
                        if($taskID > 0 && $unit_type == "Individual")
                        {
                            $this->sql_model->insertRecord("freelance_driver_tasks", array("taskID"=>$taskID, "driverID"=>$companyID));
                        }
                        
                        // create pool task end 
                        

                    }

                    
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
            $latitude = (isset($_POST["latitude"]) && $_POST["latitude"]!="") ? customSanitize(trim($this->input->post('latitude', true))):0;
            $longitude = (isset($_POST["longitude"]) && $_POST["longitude"]!="") ? customSanitize(trim($this->input->post('longitude', true))):0;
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

            if($ind_name!="" && $ind_name_arb!="" && $ind_contact!="")
            {
                $fieldArray = array("emiratesID"=> $ind_emirates_id, "passportNumber"=>$ind_pass_no, "drivingLicenseNo"=>$ind_license_no,
                    "fullName"=>$ind_name, "fullName_Arabic"=>$ind_name_arb,
                    "tourismCode"=>$ind_tcode, "email"=>$ind_email, "contactNumber"=>$ind_contact , "registerDateTime"=>date("Y-m-d H:i", time()));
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
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]) && $_POST["id"] > 0)?$this->input->post('id'):"";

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


    function assignInspector($id= 0, $referenceNo = 0)
    {
       
        if($_SERVER["REQUEST_METHOD"]=="POST")
        {

          
            $id = (isset($_POST["complaintId"]) && is_numeric($_POST["complaintId"]))?$this->input->post("complaintId", true):"";
           
            
           
            if($id!="" &&  isset($_POST["complaintId"]) && $_POST["complaintId"]!=""
                && isset($_POST["entityId"]) && $_POST["entityId"]!="" 
                &&  isset($_POST["category_id"]) && is_numeric($_POST["category_id"]) 
                && isset($_POST["start_date_time"]) && $_POST["start_date_time"]!= ""
                && isset($_POST["due_date"]) && $_POST["due_date"]!= ""
                )
            {


                
                $questionListData['id']= 9;
                $inspectionType = "single-task";
                $InspectorsIDs = array();


                $inspector_id = (isset($_POST["inspector_id"]) && is_numeric($_POST["inspector_id"]))?$this->input->post("inspector_id", true):"";
                $category_id = (isset($_POST["category_id"]) && is_numeric($_POST["category_id"]))?$this->input->post("category_id", true):"";
                $inspection_type_id = (isset($_POST["inspection_type_id"]) && is_numeric($_POST["inspection_type_id"]))?$this->input->post("inspection_type_id", true):"";
                $priority = (isset($_POST["priority"]) && is_numeric($_POST["priority"]))?$this->input->post("priority", true):"";
                $complaintId = (isset($_POST["complaintId"]) && is_numeric($_POST["complaintId"]))?$this->input->post("complaintId", true):"";
                $entityId = (isset($_POST["entityId"]) && is_numeric($_POST["entityId"]))?$this->input->post("entityId", true):"";
                $entityType = (isset($_POST["entityType"]) && $_POST["entityType"]!="")?customSanitize($this->input->post("entityType", true)):"";
                $coinspector = (isset($_POST["coinspector"]) && $_POST["coinspector"]!="")?$this->input->post("coinspector", true):"";
                $start_date_time = (isset($_POST["start_date_time"]) && $_POST["start_date_time"]!="")?$this->input->post("start_date_time", true):"";
                $due_date = (isset($_POST["due_date"]) && $_POST["due_date"]!="")?$this->input->post("due_date", true):"";
                $task_notes = (isset($_POST["task_notes"]) && $_POST["task_notes"]!="")?$this->input->post("task_notes", true):"";
                $taskId = (isset($_POST["taskId"]) && $_POST["taskId"]!="" && is_numeric($_POST["taskId"]))?$this->input->post("taskId", true):"";

                $start_time = explode(" ",$start_date_time );
                $due_time = explode(" ",$due_date );

                $questionListData = $this->sql_model->get_table_colums('questionnaire_list', 'id', ' WHERE category_id='.$category_id.'', true);


                $start_date_time  = $start_time[0]." ".date("H:i", strtotime( $start_time[1].":00 ".$start_time[2]));
                $due_date_time  = $due_time[0]." ".date("H:i", strtotime( $due_time[1].":00 ".$due_time[2]));

                if(isset($_POST["coinspector"]) && $_POST["coinspector"]!="")
                {
                    $inspectionType = "co-inspection";
                    $InspectorsIDs =  explode(",",$_POST["coinspector"]);
                }
                if($inspector_id!= "" && is_numeric($inspector_id) && $inspector_id > 0)
                {
                    $InspectorsIDs[] =  $inspector_id;
                }
                

                $fieldArray = array();


                $fieldArray = array( 'list_id'=>$questionListData['id'],
                    'task_notes'=>$task_notes, 'priority'=>$priority,
                    'inspection_type_id'=>$inspection_type_id,
                    'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                    "inspection_type"=>$inspectionType, "group_id"=>$this->_group_id,"complaintId"=>$complaintId  );

              
                if($entityType!="Individual")
                {
                    $fieldArray["company_id"] = $entityId;
                }

               

                $complaintTaskData    = $this->sql_model->get_table_colums('tasks', "id", " WHERE complaintId = ".$complaintId." ", true);
               
                
             
                $taskID = 0;
                if(isset($complaintTaskData["id"]) && $complaintTaskData["id"]!= "" && $complaintTaskData["id"] > 0)
                {
                    $taskID =  $complaintTaskData["id"];
                     $this->sql_model->updateRecord('tasks', $fieldArray, array("id"=>$complaintTaskData["id"] ));
                }else {
                    $taskID = $this->sql_model->insertRecord('tasks', $fieldArray);
                }
                
              
                if(isset($taskID) && $taskID!=""  && is_numeric($taskID) && $taskID > 0)
                {


                    
                    
                    $complaint_not_msg = "";
                    $complaint_not_arb = "";

                    $complaintData = $this->individual_complaint_model->getComplaintDetailsById($complaintId);

                   
                    if(isset($complaintData) && isset($complaintData["id"]) && $complaintData["id"]!="")
                    {
                        if($complaintData["referenceType"] != "Individual")
                        {
                            $complaint_not_msg = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Assigned Inspector";
                            $complaint_not_arb = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Assigned Inspector";
                        }else{
                            $complaint_not_msg = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Assigned Inspector";
                            $complaint_not_arb = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Assigned Inspector";
                        }

                         $this->sql_model->insertRecord('complaint_notifications', array('message' =>$complaint_not_msg, "message_arb"=> $complaint_not_arb, "complaintId"=>$complaintId, "is_read"=>0));

                    }

                    $isHOSSlaPresent = $this->sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Assigned to HOS' AND close_datetime IS NULL ", true);
                    
                  
                    if(isset($isHOSSlaPresent["id"]) && $isHOSSlaPresent["id"]!= "" && $inspector_id!= "")
                    {
                        $this->sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('status' => "Assigned to HOS", "complaintId"=>$complaintId));
                      
                    }
                    
                    if($inspector_id!= "" && is_numeric($inspector_id) && $inspector_id > 0)
                    {
                        $isSlaPresent = $this->sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Inspector Assigned'", true);
                        if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                        {
                            $this->sql_model->updateRecord('complaint_sla', array('status' => 'Inspector Assigned', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ), array("id"=>$isSlaPresent["id"]));
                            
                        }else{
                            $this->sql_model->insertRecord('complaint_sla', array('status' => 'Inspector Assigned', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                            
                        }
                    }
                    else{
                       
                        
                        $isInspectorSlaPresent = $this->sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Inspector Assigned'  AND close_datetime IS NULL", true);
                        
                       
                        if(isset($isInspectorSlaPresent["id"]) && $isInspectorSlaPresent["id"]!=""  && $isInspectorSlaPresent["id"] > 0)
                        {
                            $this->sql_model->updateRecord('complaint_sla', array( 'close_datetime'=>date("Y-m-d H:i:s", time())), array("id"=>$isInspectorSlaPresent["id"]));
                            $this->sql_model->insertRecord('complaint_sla', array('status' => 'Assigned to HOS', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                        }
                    }
                    
                    if($inspector_id!= "" && is_numeric($inspector_id) && $inspector_id > 0)
                    {
                        $this->sql_model->updateRecord('individual_complaints', array('status' => 'Inspector Assigned', 'referenceTaskId'=>$taskID), array('id' => $complaintId));
                    }else{
                        $this->sql_model->updateRecord('individual_complaints', array('status' => 'Assigned to HOS', 'referenceTaskId'=>$taskID), array('id' => $complaintId));
                    }
                   

                    if($entityType=="Individual"){
                        
                        $isIndTaskPresent = $this->sql_model->get_table_colums('freelance_driver_tasks', "id", " WHERE taskID = ".$taskID." AND driverID =".$entityId."", true);
                        
                       
                        if(!isset($isIndTaskPresent["id"]))
                        {
                            $this->sql_model->insertRecord("freelance_driver_tasks", array("taskID"=>$taskID, "driverID"=>$entityId));
                        }
                        
                    }
                    

                  
                    if(is_array($InspectorsIDs) && count($InspectorsIDs) > 0)
                    {
                        $this->sql_model->deleteRecord("task_inspectors", array("taskID"=>$taskID));
                        
                        $selectedInspectors = array_unique($InspectorsIDs);
                        foreach($selectedInspectors as $InspectorID)
                        {
                            $this->sql_model->insertRecord("task_inspectors", array("taskID"=>$taskID, "inspectorID"=>$InspectorID));
                            if($entityType!="Individual")
                            {
                                //send notifications
                                $insData = $this->sql_model->get_table_colums("inspectors", "first_name, device_token, active_lang", " WHERE id = ".$InspectorID."", true);
                                
                                if(is_array($insData) && $insData["device_token"]!="")
                                {
                                    $companyData = $this->sql_model->get_table_colums("companies", "company_name, company_name_arabic", " WHERE id = ".$entityId."", true);
                                    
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
                            
                            
                            
                        }
                    }else{
                       
                        $this->sql_model->deleteRecord("task_inspectors", array("taskID"=>$taskID));
                    }
                    

                    $this->_data['msg'] =  lang("assinged_ins_done");
                    $this->_data['response'] = "success";

                    //get company details



                    $this->session->set_flashdata("success",  $this->_data['msg']);
                    redirect("/admin/ind_complaint/assignInspector/".$id."/".$referenceNo);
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
            if($this->_data["complaint"]["referenceType"] == "Individual")
            {
                $this->_data["entity"] = $this->sql_model->get_table_colums('freelance_drivers', " id, fullName [txt] , fullName_Arabic [txt_arb]", " WHERE id = ".$this->_data["complaint"]["individual_id"]."" , true);
            }else{
                $this->_data["entity"] = $this->sql_model->get_table_colums('companies', "  id, company_name [txt], company_name_arabic [txt_arb]  ", " WHERE id = ".$this->_data["complaint"]["company_id"]."" , true);

                $this->_data['establishment'] =   $this->sql_model->get_table_colums('companies', " id, company_name, company_name_arabic, license_info ", " WHERE id = ".$this->_data["complaint"]["company_id"]."", true);


            }
            
            if($referenceNo!= "" &&  is_numeric($referenceNo) && $referenceNo > 0)
            {
                $this->_data['task_data']  =  $this->sql_model->get_table_colums('tasks', "*", " WHERE id = ".$referenceNo."", true);;
                $this->_data['task_inspector']  =  $this->sql_model->get_table_colums('task_inspectors', "*", " WHERE taskID = ".$referenceNo."", true);
               /*  echo "<pre>";
                print_r( $this->_data['task_data']);
                print_r( $this->_data['task_data']);
                die; */
            }

            $this->lang->load('task');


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



            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/ind_complaint/assing_inspector', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else{
            die("Your are not allowed, please contact IT department");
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



    function  complaint_type()
    {
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] =  $this->sql_model->get_table_colums('complaint_types');


        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/ind_complaint/complaint_type', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function add_complaint_type()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $name = (isset($_POST["name"]) && $_POST["name"]!="")?customSanitize(trim($this->input->post("name", true))):"";
            $name_arb = (isset($_POST["name_arb"]) && $_POST["name_arb"]!="")?customSanitize(trim($this->input->post("name_arb", true))):"";


            if($name!="" && $name_arb!="")
            {
                if($this->sql_model->insertRecord("complaint_types", array("name"=>$name, "name_arabic"=>$name_arb)))
                {
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("add_complaint_success_msg"));
                    redirect("/admin/ind_complaint/add_complaint_type/");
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
        $this->load->view('admin/ind_complaint/add_complaint_type', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function edit_complaint($ID = "")
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $ID = (isset($_POST["ID"]) && is_numeric($_POST["ID"]))?$this->input->post("ID"):"";
            $name = (isset($_POST["name"]) && $_POST["name"]!="")?customSanitize(trim($this->input->post("name", true))):"";
            $name_arb = (isset($_POST["name_arb"]) && $_POST["name_arb"]!="")?customSanitize(trim($this->input->post("name_arb", true))):"";

            if($ID!="" && $name!="" && $name_arb!="")
            {
               // $department_name = (isset($_POST["department_name"]))?$this->input->post("department_name", true):"";
               // $department_name_arabic = isset($_POST["department_name_arabic"])?$this->input->post("department_name_arabic", true):"";
                if($this->sql_model->updateRecord("complaint_types", array("name"=>$name, "name_arabic"=>$name_arb), array("id"=>$ID)) )
                {
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("update_complaint_success_msg"));
                    redirect("/admin/ind_complaint/edit_complaint/".$ID);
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
            $this->_data['data'] =  $this->sql_model->get_table_colums("complaint_types", "*", " WHERE id = ".$ID."", true);

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/ind_complaint/edit_complaint_type', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }else{
            $this->load->view('admin/404', $this->_data);
        }

    }


    function  section()
    {
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] =  $this->sql_model->get_table_colums('complaint_sections');


        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/ind_complaint/section_list', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function add_section()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $name = (isset($_POST["name"]) && $_POST["name"]!="")?customSanitize(trim($this->input->post("name", true))):"";
            $name_arb = (isset($_POST["name_arb"]) && $_POST["name_arb"]!="")?customSanitize(trim($this->input->post("name_arb", true))):"";


            if($name!="" && $name_arb!="")
            {
                if($this->sql_model->insertRecord("complaint_sections", array("sectionName"=>$name, "sectionName_arb"=>$name_arb)))
                {
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("add_section_success_msg"));
                    redirect("/admin/ind_complaint/add_section/");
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
        $this->load->view('admin/ind_complaint/add_section', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function edit_section($ID = "")
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $ID = (isset($_POST["ID"]) && is_numeric($_POST["ID"]))?$this->input->post("ID"):"";
            $name = (isset($_POST["name"]) && $_POST["name"]!="")?customSanitize(trim($this->input->post("name", true))):"";
            $name_arb = (isset($_POST["name_arb"]) && $_POST["name_arb"]!="")?customSanitize(trim($this->input->post("name_arb", true))):"";

            if($ID!="" && $name!="" && $name_arb!="")
            {
                // $department_name = (isset($_POST["department_name"]))?$this->input->post("department_name", true):"";
                // $department_name_arabic = isset($_POST["department_name_arabic"])?$this->input->post("department_name_arabic", true):"";
                if($this->sql_model->updateRecord("complaint_sections", array("sectionName"=>$name, "sectionName_arb"=>$name_arb), array("id"=>$ID)) )
                {
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("update_section_success_msg"));
                    redirect("/admin/ind_complaint/edit_section/".$ID);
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
            $this->_data['data'] =  $this->sql_model->get_table_colums("complaint_sections", " id , sectionName as 'name' , sectionName_arb as 'name_arabic' ", " WHERE id = ".$ID."", true);

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/ind_complaint/edit_section', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }else{
            $this->load->view('admin/404', $this->_data);
        }

    }


    function  sla_setting()
    {
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] =  $this->sql_model->get_table_colums('sla_settings');


        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/ind_complaint/sla_setting_view', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function edit_sla_setting($Id = "")
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $Id = (isset($_POST["Id"]) && is_numeric($_POST["Id"]))?$this->input->post("Id"):"";
            $sla_time = (isset($_POST["sla_time"]) && $_POST["sla_time"]!="")?customSanitize(trim($this->input->post("sla_time", true))):"";
            $days_off = (isset($_POST["days_off"]) && $_POST["days_off"]!="")?customSanitize(trim($this->input->post("days_off", true))):"";
            $start_time = (isset($_POST["start_time"]) && $_POST["start_time"]!="")?customSanitize(trim($this->input->post("start_time", true))):"";
            $end_time = (isset($_POST["end_time"]) && $_POST["end_time"]!="")?customSanitize(trim($this->input->post("end_time", true))):"";

            if($Id!="" && $sla_time!="" && $start_time!="" && $end_time!="")
            {
                // $department_name = (isset($_POST["department_name"]))?$this->input->post("department_name", true):"";
                // $department_name_arabic = isset($_POST["department_name_arabic"])?$this->input->post("department_name_arabic", true):"";
                if($this->sql_model->updateRecord("sla_settings", array("sla_time"=>$sla_time, "days_off"=>$days_off, "start_time"=>$start_time, "end_time"=>$end_time), array("id"=>$Id)) )
                {
                    $this->_data['response'] = "success";
                    $this->session->set_flashdata("success", lang("sla_update_success"));
                    redirect("/admin/ind_complaint/edit_sla_setting/".$Id);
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

        if($Id!="" && is_numeric($Id))
        {
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data['data'] =  $this->sql_model->get_table_colums("sla_settings", "*", " WHERE id = ".$Id."", true);


            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/ind_complaint/edit_sla_setting', $this->_data);
            $this->load->view('admin/footer', $this->_data);
        }else{
            $this->load->view('admin/404', $this->_data);
        }

    }




    function closeIndividualComplaint()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric( $_POST["id"]))?customSanitize(trim($this->input->post("id", true))):0;
            if($id > 0)
            {
                if($this->sql_model->updateRecord("individual_complaints", array("status"=>"Closed"), array("id"=>$id)))
                {
                    
                    $slaLastData = $this->sql_model->get_table_colums('complaint_sla', " top 1  id ", " WHERE complaintId = ".$id."  order by id desc", true);
                    
                    if(isset($slaLastData["id"]) && $slaLastData["id"]!= "" && $slaLastData["id"] > 0)
                    {
                        $this->sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('id' =>$slaLastData["id"] ));
                    }
                    
                    
                    $complaint_not_msg = "";
                    $complaint_not_arb = "";

                    $complaintData = $this->individual_complaint_model->getComplaintDetailsById($id);
                    if(isset($complaintData) && isset($complaintData["id"]) && $complaintData["id"]!="")
                    {
                        if($complaintData["referenceType"] != "Individual")
                        {
                            $complaint_not_msg = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Closed";
                            $complaint_not_arb = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Closed";
                        }else{
                            $complaint_not_msg = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Closed";
                            $complaint_not_arb = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Closed";
                        }

                        $this->sql_model->insertRecord('complaint_notifications', array('message' =>$complaint_not_msg, "message_arb"=> $complaint_not_arb, "complaintId"=>$id, "is_read"=>0));

                    }


                    $this->_data['response'] = "success";

                }else{
                    $this->_data["response"]= "error";
                }

                //added_success_msg
            }else{
                $this->_data["data"]= $_POST;
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }

    function inspection_details($id =0)
    {
        if($id!="" && is_numeric($id) && $id > 0)
        {
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $this->_data["data"] =  $this->admin_model->getComplaintTaskByComplaintId($id);


            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/ind_complaint/inspection_details', $this->_data);
            $this->load->view('admin/footer', $this->_data);


        }else{
            die("Access denied");

        }
    }


    function work_hours_diff($date1,$date2) {


        if ($date1>$date2) { $tmp=$date1; $date1=$date2; $date2=$tmp; unset($tmp); $sign=-1; } else $sign = 1;
        if ($date1==$date2) return 0;

        $days = 0;
        $working_days = array(1,2,3,4,5); // Monday-->Friday
        $working_hours = array(8, 17); // from 8:00(am) to 17:00
        $current_date = $date1;
        $beg_h = floor($working_hours[0]); $beg_m = ($working_hours[0]*60)%60;
        $end_h = floor($working_hours[1]); $end_m = ($working_hours[1]*60)%60;



        // setup the very next first working timestamp

        if (!in_array(date('w',$current_date) , $working_days)) {
            // the current day is not a working day

            // the current timestamp is set at the begining of the working day
            $current_date = mktime( $beg_h, $beg_m, 0, date('n',$current_date), date('j',$current_date), date('Y',$current_date) );
            // search for the next working day
            while ( !in_array(date('w',$current_date) , $working_days) ) {
                $current_date += 24*3600; // next day
            }
        } else {
            // check if the current timestamp is inside working hours

            $date0 = mktime( $beg_h, $beg_m, 0, date('n',$current_date), date('j',$current_date), date('Y',$current_date) );
            // it's before working hours, let's update it
            if ($current_date<$date0) $current_date = $date0;

            $date3 = mktime( $end_h, $end_m, 59, date('n',$current_date), date('j',$current_date), date('Y',$current_date) );
            if ($date3<$current_date) {
                // outch ! it's after working hours, let's find the next working day
                $current_date += 24*3600; // the day after
                // and set timestamp as the begining of the working day
                $current_date = mktime( $beg_h, $beg_m, 0, date('n',$current_date), date('j',$current_date), date('Y',$current_date) );
                while ( !in_array(date('w',$current_date) , $working_days) ) {
                    $current_date += 24*3600; // next day
                }
            }
        }

        // so, $current_date is now the first working timestamp available...

        // calculate the number of seconds from current timestamp to the end of the working day
        $date0 = mktime( $end_h, $end_m, 59, date('n',$current_date), date('j',$current_date), date('Y',$current_date) );
        $seconds = $date0-$current_date+1;

      //  printf("\nFrom %s To %s : %d hours\n",date('d/m/y H:i',$date1),date('d/m/y H:i',$date0),$seconds/3600);

        // calculate the number of days from the current day to the end day

        $date3 = mktime( $beg_h, $beg_m, 0, date('n',$date2), date('j',$date2), date('Y',$date2) );
        while ( $current_date < $date3 ) {
            $current_date += 24*3600; // next day
            if (in_array(date('w',$current_date) , $working_days) ) $days++; // it's a working day
        }
        if ($days>0) $days--; //because we've allready count the first day (in $seconds)

       // printf("\nFrom %s To %s : %d working days\n",date('d/m/y H:i',$date1),date('d/m/y H:i',$date3),$days);

        // check if end's timestamp is inside working hours
        $date0 = mktime( $beg_h, 0, 0, date('n',$date2), date('j',$date2), date('Y',$date2) );
        if ($date2<$date0) {
            // it's before, so nothing more !
        } else {
            // is it after ?
            $date3 = mktime( $end_h, $end_m, 59, date('n',$date2), date('j',$date2), date('Y',$date2) );
            if ($date2>$date3) $date2=$date3;
            // calculate the number of seconds from current timestamp to the final timestamp
            $tmp = $date2-$date0+1;
            $seconds += $tmp;
            //printf("\nFrom %s To %s : %d hours\n",date('d/m/y H:i',$date2),date('d/m/y H:i',$date3),$tmp/3600);
        }

        // calculate the working days in seconds

        $seconds += 3600*($working_hours[1]-$working_hours[0])*$days;

      //  printf("\nFrom %s To %s : %d hours\n",date('d/m/y H:i',$date1),date('d/m/y H:i',$date2),$seconds/3600);

        return $sign * $seconds/3600; // to get hours
    }

    function get_working_hours($ini_str,$end_str, $status = ""){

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


    function test( ) {
      //  date_default_timezone_set("Asia/Dubai");
      echo   $this->get_working_hours('2022-10-14 12:00:00', date("Y-m-d H:i:s"));
        /* date_default_timezone_set("Asia/Dubai");
         $dt2 = strtotime("2022-10-17 12:00:00");
          $dt1 =time();//strtotime() ;

         $hours =  $this->work_hours_diff($dt1 , $dt2 );
         echo $hours;*/
    }


    function getSlaDetails()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $startTime  =  date("Y-m-d H:i:s", time());
            $endTime  =  date("Y-m-d H:i:s", time());
            
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"])) ? $_POST["id"]:"";

            $data= $this->sql_model->get_table_colums("complaint_sla",  " * ", " where complaintId = ".$id." order by id asc");
            $complaintStatusData = $this->sql_model->get_table_colums("individual_complaints",  " [status] ", " where id = ".$id." order by id asc", true);
            
           
            $startDateTimeData = $this->sql_model->get_table_colums("complaint_sla",  " top 1 * ", " where complaintId = ".$id." order by id asc", true);
            $closeDateTimeData = $this->sql_model->get_table_colums("complaint_sla",  "  top 1 * ", " where complaintId = ".$id." order by id desc", true);

           
            if(isset($startDateTimeData["open_datetime"]) && $startDateTimeData["open_datetime"]!= "")
            {
                $startTime = date("Y-m-d H:i:s",strtotime($startDateTimeData["open_datetime"]));
            }

            if(isset($closeDateTimeData["close_datetime"]) && $closeDateTimeData["close_datetime"]!= "")
            {
                $endTime = date("Y-m-d H:i:s",strtotime($closeDateTimeData["close_datetime"]));
            }
            
           
            
            $result = array();
            $totalSLATime = 0;
            if(is_array($data) && count($data)>0)
            {
                foreach($data as $value){

                    $slaSetting = $this->sql_model->get_table_colums("sla_settings",  " * ", " WHERE sla_status  = '".$value["status"]."'", true );


                    if(isset($value["open_datetime"]) && $value["open_datetime"]!="" && isset($value["close_datetime"]) && $value["close_datetime"]!="")
                    {
                        
                        $value["sla_total_time"] =  $this->individual_complaint_model->get_working_hours_for_sla(date("Y-m-d H:i:s",strtotime($value["open_datetime"])), date("Y-m-d H:i:s", strtotime($value["close_datetime"])), $value["status"] ) ;
                        $hours  =  round($this->get_working_hours( date("Y-m-d H:i:s", strtotime($value["open_datetime"])) , date("Y-m-d H:i:s", strtotime($value["close_datetime"])), $value["status"]),2) ;
                        $value["hours"] =  ($hours > 0)? $hours:0;
                    }
                    else if(isset($value["open_datetime"]) && $value["open_datetime"]!="")
                    {
                       
                        $hours =  round($this->get_working_hours(date("Y-m-d H:i:s",strtotime($value["open_datetime"])), date("Y-m-d H:i:s", time()), $value["status"] ), 2) ;
                        $value["sla_total_time"] =  $this->individual_complaint_model->get_working_hours_for_sla(date("Y-m-d H:i:s",strtotime($value["open_datetime"])), date("Y-m-d H:i:s", time()), $value["status"] ) ;
                       
                        $value["hours"] =  ($hours > 0)? $hours:0;
                    }

                    $totalSLATime+=$hours;



                    if(isset($slaSetting["id"]) && $slaSetting["id"]!="")
                    {
                        $value["sla_time"] = $slaSetting["sla_time"];
                    }else{
                        $value["sla_time"] = "8";
                    }
                    $result[] = $value;
                }
                $totalSlA =    $totalSLATime;//round($this->get_working_hours($startTime, $endTime, 2)) ;
                $status = lang("total_sla_time");  
                $totalTime  =  $this->individual_complaint_model->get_working_hours_for_sla($startTime, $endTime, "" ) ;
                $result[] = array("sla_time"=>"", "hours"=>$totalSlA, "status"=>$status , "sla_total_time"=>$totalTime);
                
                $this->_data["response"] = "success";
                $this->_data["data"] =  $result;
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

    //
    function getComplaintComments()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"])) ? $_POST["id"]:"";

            $data= $this->individual_complaint_model->getComplaintComments($id);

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

    function addComplaintComments()
    {
        $this->_data['response'] = "error";
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"])) ? $_POST["id"]:"";
            $comments = (isset($_POST["comments"]) && $_POST["comments"]!="") ? $_POST["comments"]:"";

            if($id!="" && $comments!="")
            {

                $fieldArray = array("complaintId"=>$id, "comment"=>$comments, "comment_by"=>$this->_admin_profile['admin_profile']["role"], "referenceId"=>$this->_admin_profile["admin_id"]);
                $commentId = $this->sql_model->insertRecord("complaint_comments", $fieldArray);
                if($commentId > 0)
                {
                    $data= $this->individual_complaint_model->getComplaintComments($id);
                    if(is_array($data) && count($data)>0)
                    {
                        $this->_data["response"] = "success";
                        $this->_data["data"] =  $data;
                    }
                }else{
                    $this->_data['msg'] = lang("label_mandatory_field");
                }
            }else{
                $this->_data['msg'] = lang("general_error_msg");
            }


            $this->output($this->_data);

        }else{
            echo "Access denied";

        }

    }

    function updateComplaintHOS()
    {
        $this->_data['response'] = "error";
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"])) ? $_POST["id"]:"";
            $hosId = (isset($_POST["hosId"]) && $_POST["hosId"]!="" &&  is_numeric($_POST["id"])) ? $_POST["hosId"]:"";

            if($id!="" && $hosId!="")
            {
                $updateFlag =  $this->sql_model->updateRecord('individual_complaints',array("hos_id"=>$hosId), array("id"=>$id));


                if($updateFlag)
                {
                    $this->_data["response"] = "success";
                }else{
                    $this->_data['msg'] = lang("label_mandatory_field");
                }
            }else{
                $this->_data['msg'] = lang("general_error_msg");
            }


            $this->output($this->_data);

        }else{
            echo "Access denied";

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
    
    function getComplaintDetailsById() {
        
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post('id'):"";
            
            if($id!="")
            {
                $this->_data["data"] = $this->individual_complaint_model->getIndividualComplaintDetailsById($id);
                $this->load->view('admin/ind_complaint/individual_complaint_details', $this->_data);
                
               
            }else{
                $this->load->view('admin/404', $this->_data);
            }
        }else{
            echo "Access denied";
        }
        
    }



    // ##################################Ouput#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

