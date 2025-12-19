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

class Hhclassification extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;


    public function __construct()
    {


		error_reporting(1);
        parent::__construct();
        $this->session->set_userdata('current_controller', 'hhclassification');

        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');

        $this->load->model('admin/sql_model');
        $this->load->model('admin/hhome_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/epermit_model');
        $this->load->library("pagination");
        $this->load->helper("url");
        $this->load->library('email');

        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_group_id =  $this->_admin_profile["group_id"];


        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");



    }


    function index()
    {

      
        $this->listing();
    }


    function listing($id="")
    {


        $parameters = array();
        
        if ($id!= "" && is_numeric($id) && $id > 0 ) {
            $parameters["id"] = $id;
        }
        $config = array();
        $config["base_url"] = base_url() . "admin/Hhclassification/listingAjax/";
        $total_records = $this->hhome_model->getClassificationAndUnitRequestsCount( $parameters);

        //$this->admin_model->countTaskRecord($status,  $this->_admin_profile["role"], $this->_admin_profile["admin_id"], $whereClase);

        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();

        $page = 0;//($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;


        $parameters["start"] = $page;
        $parameters["limit"] =  $config["per_page"];

        $this->_data["data"] =  $this->hhome_model->getClassificationAndUnitRequests($parameters);

        if ($id!= "" && is_numeric($id) && $id > 0 && isset($this->_data["data"][0]["record"] ) && $this->_data["data"][0]["record"]!= "") 
        {
            $this->_data["recordId"] = $this->_data["data"][0]["record"];
        } 
        
       
       
       
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/hhclassificationunit/hhclassification_unit', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function listingAjax()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $type = $this->input->post("type");
            $syn_with_vms = $this->input->post("syn_with_vms");

            if(isset($_POST['formdata']))
            {
                parse_str(str_replace(";", "", $_POST['formdata']), $parameters);

                $config = array();
                $config["base_url"] = base_url() . "admin/Hhclassification/listingAjax/";
                $total_records = $this->hhome_model->getClassificationAndUnitRequestsCount( $parameters);

                //$this->admin_model->countTaskRecord($status,  $this->_admin_profile["role"], $this->_admin_profile["admin_id"], $whereClase);

                $config["total_rows"] = $total_records;
                $config["per_page"] = PER_PAGE;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();

                $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;


                $parameters["start"] = $page;
                $parameters["limit"] =  $config["per_page"];

                $this->_data["data"] =  $this->hhome_model->getClassificationAndUnitRequests($parameters);
                $this->load->view('admin/hhclassificationunit/hhclassification_unit_ajax', $this->_data);




            }else{
                echo "Access denied";
            }
        }else{
            echo "Access denied";
        }

    }

    function details($id)
    {

        if($id!= "" && is_numeric($id) && $id > 0)
        {
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data["data"]= $this->hhome_model->getHHClassificationAndUnitDetails($id);

           
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/hhclassificationunit/hhclassification_unit_details', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else{
            echo "Access denied";
            die;
        }
    }

    function operator_registration($id="")
    {
        $parameters = array();
        
        if($id!="" && is_numeric($id) && $id > 0)
        {
            $parameters["id"] = $id;
        }
        
        $config = array();
        $config["base_url"] = base_url() . "admin/Hhclassification/operator_registration_ajax/";
        $total_records = $this->hhome_model->getHhOperatorRegistrationCount( $parameters);

        //$this->admin_model->countTaskRecord($status,  $this->_admin_profile["role"], $this->_admin_profile["admin_id"], $whereClase);

        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();

        $page = 0 ; //($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;


        $parameters["start"] = $page;
        $parameters["limit"] =  $config["per_page"];

        $this->_data["data"] =  $this->hhome_model->getHhOperatorRegistration($parameters);

      
      
      
        if ($id!= "" && is_numeric($id) && $id > 0 && isset($this->_data["data"][0]["record"] ) && $this->_data["data"][0]["record"]!= "")
        {
            $this->_data["recordId"] = $this->_data["data"][0]["record"];
        } 
        
     
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/hhclassificationunit/hh_operator_registration', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function operator_registration_ajax()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $type = $this->input->post("type");
            $syn_with_vms = $this->input->post("syn_with_vms");

            if(isset($_POST['formdata']))
            {
                parse_str(str_replace(";", "", $_POST['formdata']), $parameters);

                $config = array();
                $config["base_url"] = base_url() . "admin/Hhclassification/operator_registration_ajax/";
                $total_records = $this->hhome_model->getHhOperatorRegistrationCount( $parameters);

                //$this->admin_model->countTaskRecord($status,  $this->_admin_profile["role"], $this->_admin_profile["admin_id"], $whereClase);

                $config["total_rows"] = $total_records;
                $config["per_page"] = PER_PAGE;
                $config["uri_segment"] = 4;
                $this->pagination->initialize($config);
                $this->_data['links'] = $this->pagination->create_links();

                $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4))) ? $this->uri->segment(4) : 0;

                $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

                $this->_data["start_no"] =  ($page+1);
                $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                $this->_data["total_no"] =$total_records;


                $parameters["start"] = $page;
                $parameters["limit"] =  $config["per_page"];

                $this->_data["data"] =  $this->hhome_model->getHhOperatorRegistration($parameters);
                
               
                $this->load->view('admin/hhclassificationunit/hh_operator_registration_ajax', $this->_data);
            }else{
                echo "Access denied";
            }
        }else{
            echo "Access denied";
        }

    }


    function operator_details($id)
    {

        if($id!= "" && is_numeric($id) && $id > 0)
        {
            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->_data["data"]= $this->hhome_model->getOperatorRegistrationDetails($id);

            
           $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/hhclassificationunit/operator_registration_details', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else{
            echo "Access denied";
            die;
        }
    }


    function assignInspector($id= 0, $t="u", $refNo=0)
    {

        if($_SERVER["REQUEST_METHOD"]=="POST")
        {



            $id = (isset($_POST["record_id"]) && is_numeric($_POST["record_id"]))?$this->input->post("record_id", true):"";
            //$tTemp = (isset($_POST["unit_ins_type"]) && is_numeric($_POST["unit_ins_type"]))?$this->input->post("unit_ins_type", true):"";

            if($id!="" &&  isset($_POST["company_id"]) && is_numeric($_POST["company_id"]) )
            {

               

                $questionListData['id']= 32;
                $inspectionType = "single-task";
                $InspectorsIDs = array();


                $inspector_id = (isset($_POST["inspector_id"]) && is_numeric($_POST["inspector_id"]))?$this->input->post("inspector_id", true):"";
              //  $list_id = (isset($_POST["list_id"]) && is_numeric($_POST["list_id"]))?$this->input->post("list_id", true):"";
                $inspection_type_id = (isset($_POST["inspection_type_id"]) && is_numeric($_POST["inspection_type_id"]))?$this->input->post("inspection_type_id", true):"";
                $priority = (isset($_POST["priority"]) && is_numeric($_POST["priority"]))?$this->input->post("priority", true):"";
                $company_id = (isset($_POST["company_id"]) && is_numeric($_POST["company_id"]))?$this->input->post("company_id", true):"";
                $coinspector = (isset($_POST["coinspector"]) && $_POST["coinspector"]!="")?$this->input->post("coinspector", true):"";
                $start_date_time = (isset($_POST["start_date_time"]) && $_POST["start_date_time"]!="")?$this->input->post("start_date_time", true):"";
                $due_date = (isset($_POST["due_date"]) && $_POST["due_date"]!="")?$this->input->post("due_date", true):"";
                $task_notes = (isset($_POST["task_notes"]) && $_POST["task_notes"]!="")?$this->input->post("task_notes", true):"";
                $entityType = (isset($_POST["entityType"]) && $_POST["entityType"]!="")?$this->input->post("entityType", true):"";
                $unit_ins_type = (isset($_POST["unit_ins_type"]) && $_POST["unit_ins_type"]!="")?$this->input->post("unit_ins_type", true):"";
                $taskID = (isset($_POST["taskId"]) && $_POST["taskId"]!="" && is_numeric($_POST["taskId"]))?$this->input->post("taskId", true):0;

                $start_time = explode(" ",$start_date_time );
                $due_time = explode(" ",$due_date );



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


                $fieldArray = array( 
                    'task_notes'=>$task_notes, 'priority'=>$priority,
                    'inspection_type_id'=>$inspection_type_id,
                    'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                    "inspection_type"=>$inspectionType, "group_id"=>$this->_group_id, "record_id"=>$id,
                    "record_type"=>$unit_ins_type, "company_id"=>$company_id , "questions_mandatory"=>1 );

                

                if($taskID> 0 )
                {
                     $this->sql_model->updateRecord('tasks', $fieldArray, array("id"=>$taskID));
                }else
                {
                    $taskID = $this->sql_model->insertRecord('tasks', $fieldArray);
                }
               
               
                
                
                if(isset($taskID) && $taskID!=""  && is_numeric($taskID) && $taskID > 0)
                {


                    if($inspector_id!= "" && is_numeric($inspector_id) && $inspector_id > 0)
                    {
                        if($unit_ins_type== "classification_unit")
                        {
                            $this->sql_model->updateRecord("hh_classification", array("status"=>"Inspector Assigned"), array("id"=>$id));
                        }else{
                            $this->sql_model->updateRecord("hh_operator_registration", array("status"=>"Inspector Assigned"), array("id"=>$id));
                        }
                    }else {
                        if($unit_ins_type== "classification_unit")
                        {
                            $this->sql_model->updateRecord("hh_classification", array("status"=>"Pending"), array("id"=>$id));
                        }else{
                            $this->sql_model->updateRecord("hh_operator_registration", array("status"=>"Pending"), array("id"=>$id));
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
                                    $companyData = $this->sql_model->get_table_colums("companies", "company_name, company_name_arabic", " WHERE id = ".$company_id."", true);
                                    
                                    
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
                        
                    }else {
                        
                        $this->sql_model->deleteRecord("task_inspectors", array("taskID"=>$taskID));
                    }

                  


                   


                    $this->_data['msg'] =  lang("label_d_task_added");
                    $this->_data['response'] = "success";

                    //get company details



                    $this->session->set_flashdata("success",  $this->_data['msg']);


                    redirect("/admin/hhclassification/assignedSuccess/");
                }else{
                    $this->_data['msg'] = "There is something wrong, try again";
                    $this->_data['response'] = "error";
                }

            }
            else{
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
                $this->_data['data'] = $_POST;
            }
        }

        if($id > 0)
        {


            $this->_data["id"]= $id;
            $this->_data["type_opt"]= $t;


            $questionerList = $this->sql_model->get_table_colums('questionnaire_list', '*');
            $checklistData = array();

            if($t== "o")
            {
                $this->_data["unit_ins_type"] = "operator_registration";
                $this->_data['establishment'] =   $this->hhome_model->getEstablishmentDetailsByOperatorRegistrationNUmber($id);

                $classificationUnitDetails= $this->hhome_model->getOperatorRegistrationDetails($id);

                $this->_data["record_id"] =  $classificationUnitDetails["record"];
               
                $this->_data["unitType"]=  "";
                $this->_data["classification"]= "";
                $checklistData=  $this->getChecklistId("بيوت العطلات - قائمة تفتيش", $questionerList);
                
               $taskData =  $this->sql_model->get_table_colums('tasks', "*", " where  record_id =  ".$classificationUnitDetails["id"]." AND record_type = 'operator_registration'", true);
               
             
               if(isset($taskData["id"]) && $taskData["id"]!= "" )
               {
                   $this->_data['task_data']   = $taskData;
                   $this->_data['task_inspector']  =  $this->sql_model->get_table_colums('task_inspectors', "*", " WHERE taskID = ".$taskData["id"]."", true);
               }
              //  $this->_data["list_id"] =  $checklistData["id"];
              //  $this->_data["list_name"] = $checklistData["list_title"];



            }else{
                $this->_data["unit_ins_type"] = "classification_unit";
                $this->_data['establishment'] =   $this->hhome_model->getEstablishmentDetailsByClassificationInspection($id);

                $classificationUnitDetails = $this->hhome_model->getHHClassificationAndUnitDetails($id);
                
                $taskData =  $this->sql_model->get_table_colums('tasks', "*", " where  record_id =  ".$classificationUnitDetails["id"]." AND record_type = 'classification_unit'", true);
                
                
                if(isset($taskData["id"]) && $taskData["id"]!= "" )
                {
                    $this->_data['task_data']   = $taskData;
                    $this->_data['task_inspector']  =  $this->sql_model->get_table_colums('task_inspectors', "*", " WHERE taskID = ".$taskData["id"]."", true);
                }
                
                $classificationUnit =   $this->getClassificationUnit($classificationUnitDetails);

                if(isset($classificationUnit["classification"])  && $classificationUnit["classification"]!= "" && isset($classificationUnit["unitType"])  && $classificationUnit["unitType"]!= "" && isset($this->_data['establishment']["id"]) && $this->_data['establishment']["id"]!= "")
                {
                    $this->_data["details"] =  $classificationUnitDetails;
/*

                    if(strtolower($classificationUnit["classification"]) == "standard"
                        &&  ( strtolower($classificationUnit["unitType"]) ==  "1-apartment"  || strtolower($classificationUnit["unitType"]) ==  "2-apartment"
                            || strtolower($classificationUnit["unitType"]) ==  "3-apartment" || strtolower($classificationUnit["unitType"]) ==  "4-apartment"
                            || strtolower($classificationUnit["unitType"]) ==  "5-apartment" || strtolower($classificationUnit["unitType"]) ==  "6-apartment")
                    ){
                     
                        $checklistData=  $this->getChecklistId("شقق سياحة - قائمة تفتيش", $questionerList);

                    }else if( strtolower($classificationUnit["classification"])=="standard"  &&  strtolower($classificationUnit["unitType"]) ==  "studio"){
                       
                        $checklistData=  $this->getChecklistId("شقق سياحة - قائمة تفتيش", $questionerList);

                    }else if(strtolower($classificationUnit["classification"])=="deluxe" &&
                        ( strtolower($classificationUnit["unitType"]) ==  "1-apartment"  || strtolower($classificationUnit["unitType"]) ==  "2-apartment"
                            || strtolower($classificationUnit["unitType"]) ==  "3-apartment" || strtolower($classificationUnit["unitType"]) ==  "4-apartment"
                            || strtolower($classificationUnit["unitType"]) ==  "5-apartment" || strtolower($classificationUnit["unitType"]) ==  "6-apartment"
                        )){
                      
                        $checklistData=  $this->getChecklistId("شقق فخمة - قائمة تفتيش", $questionerList);

                    }
                    else if(strtolower($classificationUnit["classification"])=="deluxe" &&  strtolower($classificationUnit["unitType"]) == "studio"){
                       
                        $checklistData =  $this->getChecklistId("شقق فخمة - قائمة تفتيش", $questionerList);

                    }else if(  strtolower($classificationUnit["classification"])=="standard"  &&  strtolower($classificationUnit["unitType"])  == "villa" ){
                       
                        $checklistData =  $this->getChecklistId("فلل سياحة - قائمة تفتيش", $questionerList);

                    }else if(  strtolower($classificationUnit["classification"])=="deluxe" && strtolower($classificationUnit["unitType"]) == "villa"){
                       
                        $checklistData =  $this->getChecklistId("فلل فخمة - قائمة تفتيش", $questionerList);
                       
                    }else if( strtolower($classificationUnit["classification"])=="standard" && strtolower( $classificationUnit["unitType"]) ==  "farm"){
                       
                        $checklistData =  $this->getChecklistId("مزارع - قائمة تفتيش", $questionerList);
                        
                    }*/

                    $this->_data["record_id"] =  $classificationUnitDetails["record"];
                    $this->_data["unitType"]=  $classificationUnit["unitType"];
                    $this->_data["classification"]=  $classificationUnit["classification"];
                   // $this->_data["list_id"] =  $checklistData["id"];
                  //  $this->_data["list_name"] = $checklistData["list_title"];
                }else{
                    die("No classification unit found or establishment found,please check with IT");
                }

            }








            if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
            {
                $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]." AND group_id=".$this->_group_id."";
            }else{
                $insCond = " WHERE group_id = ".$this->_group_id."";
            }


            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $this->_data['inspectors'] =  $this->sql_model->get_table_colums('inspectors', "id, concat('(', employee_id, ')', first_name, ' ', last_name)as 'name'", $insCond." order by first_name ASC");
            $colums = " id, group_name";
            if($this->session->userdata("site_lang") == "arabic")
                $colums = " id, group_name_arabic as group_name";

            $this->_data['groups'] = $this->sql_model->get_table_colums('groups', $colums);
            $this->_data['inspection_types'] = $this->sql_model->get_table_colums('inspection_types');
            $this->_data["admin_group_id"]= $this->_group_id;

            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/hhclassificationunit/assing_inspector', $this->_data);
            $this->load->view('admin/footer', $this->_data);




        }else{
            die("Your are not allowed, please contact IT department");
        }
    }

    
    public function assignedSuccess()
    {
        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/hhclassificationunit/assing_inspector_success', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }
    
    private function getClassificationUnit($classificationUnitDetails)
    {
        $unitData = array();
        $classification = "";
        $unitType = "";

        if(isset($classificationUnitDetails["unit"]["fields"]) && is_array($classificationUnitDetails["unit"]["fields"]) && count($classificationUnitDetails["unit"]["fields"]) > 0)
        {
            foreach ($classificationUnitDetails["unit"]["fields"] as $field)
            {
                if(isset($field["field_values"]) && is_array($field["field_values"]) && count($field["field_values"]) > 0)
                {
                    foreach ($field["field_values"] as $fieldValue)
                    {
                        if(isset($fieldValue["fieldlabel"]) && isset($fieldValue["fieldvalue"]) &&  strtolower($fieldValue["fieldlabel"]) == "desired classification" && $fieldValue["fieldvalue"]!= "")
                        {
                            $classification =$fieldValue["fieldvalue"];
                        }

                        if(isset($fieldValue["fieldlabel"]) && isset($fieldValue["fieldvalue"]) &&  strtolower($fieldValue["fieldlabel"]) == "unit type" && $fieldValue["fieldvalue"]!= "")
                        {
                            $unitType =$fieldValue["fieldvalue"];
                        }

                    }
                }
            }
        }

        $unitData["classification"] =$classification;
        $unitData["unitType"] =  $unitType;

        return $unitData;


    }
    private function getChecklistId($name , $checklist)
    {
        $checklistData = array();
        foreach( $checklist as $chk)
        {
            if(trim($chk["list_title"]) ==trim($name))
            {
                $checklistData  = $chk;

                break;
            }

        }

        return $checklistData;
    }



    public function exportClassificationReport(){

        //$this->lang->load('complaint');

        $parameters = array();

        $site_lang = "english";

        if(isset($_POST["site_lang"])){
            $site_lang= $this->input->post("site_lang", true);
        }

        $parameters = array();
        $parameters["record"]= (isset($_POST["record"]) && $_POST["record"]!="")?customSanitize($this->input->post("record", true)):"";
        $parameters["status"]= (isset($_POST["status"]) && $_POST["to_date"]!="" )? customSanitize($this->input->post("status", true)):"";
        $parameters["from_date"]=(isset($_POST["from_date"]) && $_POST["from_date"]!="" && validateDate($_POST["from_date"]))? customSanitize($this->input->post("from_date", true)):"";
        $parameters["to_date"]= (isset($_POST["to_date"]) && $_POST["to_date"]!="" && validateDate($_POST["to_date"]))?customSanitize($this->input->post("to_date", true)):"";

        $data = $this->hhome_model->getClassificationAndUnitRequests($parameters);
        // $parameters["nopagination"] = "yes";
        header('Content-Type: text/html; charset=utf-8');

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $heading=array(lang("hh_record_id"), lang("hh_request_datetime"),  lang("hh_unit_id"), lang("hh_operator_id"), lang("license_number"),lang("est_name"), lang('hh_status') );
        //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');

        //Create a new Object
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->getActiveSheet()->setTitle("Classification & Unit Report");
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
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["record"] );
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row, date('Y-m-d h:i a', strtotime($value['request_datetime'])) );
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$value["unit"] );
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$value["operator"]  );
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$value["LicenseNumber"]);
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row,$value["CompanyName"]);
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row,$value["status"]);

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

        $objPHPExcel->getActiveSheet()->getStyle('A1:G'.$maxrow)->applyFromArray($styleArray);
        $objPHPExcel->getActiveSheet()->getStyle('A1:G1')->getFont()->setBold(true);
        //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);
        //Save as an Excel BIFF (xls) file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Classification-Unit.xls"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');
        exit();
    }


    public function exportOperatorReport(){

        //$this->lang->load('complaint');

        $parameters = array();

        $site_lang = "english";

        if(isset($_POST["site_lang"])){
            $site_lang= $this->input->post("site_lang", true);
        }

        $parameters = array();
        $parameters["record"]= (isset($_POST["record"]) && $_POST["record"]!="")?customSanitize($this->input->post("record", true)):"";
        $parameters["status"]= (isset($_POST["status"]) && $_POST["status"]!="" )? customSanitize($this->input->post("status", true)):"";
        $parameters["from_date"]=(isset($_POST["from_date"]) && $_POST["from_date"]!="" && validateDate($_POST["from_date"]))? customSanitize($this->input->post("from_date", true)):"";
        $parameters["to_date"]= (isset($_POST["to_date"]) && $_POST["to_date"]!="" && validateDate($_POST["to_date"]))?customSanitize($this->input->post("to_date", true)):"";

        $data = $this->hhome_model->getHhOperatorRegistration($parameters);
        // $parameters["nopagination"] = "yes";
        header('Content-Type: text/html; charset=utf-8');

        require_once(APPPATH . 'libraries/PHPExcel.php');

        $heading=array(lang("hh_record_id"), lang("hh_request_datetime"),  lang("license_number"), lang("est_name"), lang("hh_status") );
        //$heading=array('Name','Date','Check-in', 'Checkout', 'First Task', 'Last Completed Task', 'Active Time', 'Break Time', 'No. of Tasks');

        //Create a new Object
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->getActiveSheet()->setTitle("Operator Registration Report");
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
            $objPHPExcel->getActiveSheet()->setCellValue('A'.$row,$value["record"] );
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row, date('Y-m-d h:i a', strtotime($value['request_datetime'])) );
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row,$value["LicenseNumber"] );
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row,$value["CompanyName"]  );
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row,$value["status"]);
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

        $objPHPExcel->getActiveSheet()->getStyle('A1:E'.$maxrow)->applyFromArray($styleArray);
        $objPHPExcel->getActiveSheet()->getStyle('A1:E1')->getFont()->setBold(true);
        //$objPHPExcel->getActiveSheet()->getStyle('A1:I1')->getFont()->setSize(14);
        //Save as an Excel BIFF (xls) file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel,'Excel5');

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Operator-Registration.xls"');
        header('Cache-Control: max-age=0');

        $objWriter->save('php://output');
        exit();
    }



    function updateHHInspectionStatus()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?customSanitize($this->input->post("id", true)):"";
            $taskid = (isset($_POST["taskid"]) && $_POST["taskid"]!="" && is_numeric($_POST["taskid"]))?customSanitize($this->input->post("taskid", true)):"";
            $status = (isset($_POST["status"]) && $_POST["status"]!="")?customSanitize($this->input->post("status", true)):"";
            $note = (isset($_POST["note"]) && $_POST["note"]!="")?customSanitize($this->input->post("note", true)):"";
           
            
            if($id!= "" && $taskid!= "" && $status!= "" && $note!= "")
            {
                $inspectionStatus = "Approved";
                
                if($status == "reject")
                {
                    $inspectionStatus = "Rejected";
                }else if($status == "moreinfo")
                {
                    $inspectionStatus = "Asked for more information";
                    $this->sql_model->updateRecord("hh_classification", array("status"=>$inspectionStatus, "hos_note"=>$note, "hos_updatedatetime"=> date("Y-m-d H:i:s", time())), array("id"=>$id));
                }
                
              
                
                
                if($status=="approve" || $status=="reject")
                {
                    
                    $inspectorName = "";
                    $altID = "";
                    
                    $hhRecord   =  $this->sql_model->get_table_colums("hh_classification", " record " , " WHERE id = ".$id."", true);
                    
                    if(isset($hhRecord["record"]) && $hhRecord["record"]!= "")
                    {
                        $altID =  $hhRecord["record"];
                    }
                    
                    $taskIns  =  $this->sql_model->get_table_colums("task_inspectors", " top 1 taskID, inspectorID " , " WHERE taskID = ".$taskid."", true);
                    if(isset($taskIns["inspectorID"]) && $taskIns["inspectorID"]!= "")
                    {
                        $inspectorData  =  $this->sql_model->get_table_colums("inspectors", "id, first_name" , " WHERE id = ".$taskIns["inspectorID"]."", true);
                        
                        if(isset($inspectorData["first_name"]) && $inspectorData["first_name"]!= "")
                        {
                            $inspectorName = $inspectorData["first_name"];
                        }
                    }
                    
                    $taskData   =  $this->sql_model->get_table_colums("tasks", " id, completed_date " , " WHERE id = ".$taskid."", true);
                    
                    $inspectionDateTime = "";
                    if(isset($taskData["completed_date"]) && $taskData["completed_date"]!= "")
                    {
                        $inspectionDateTime =  date('H:i:s d/m/Y', strtotime($taskData["completed_date"]));
                    }
                    
                    $parameters = array("status"=>$inspectionStatus, "inspectorName"=>$inspectorName, "note"=>$note,
                        "taskID"=>$taskid, "id"=>$id, "altID"=>$altID , "inspectionDateTime"=> $inspectionDateTime
                    );
                    
                    $result = $this->epermit_model->UpdateHHClassificationUnit($parameters);
                    
                  
                    if(isset($result["code"]) &&  ($result["code"] == "0" || $result["code"] == "true" ) )
                    {
                        $this->_data['response'] = "success";
                        $this->sql_model->updateRecord("hh_classification", array("status"=>$inspectionStatus, "hos_note"=>$note), array("id"=>$id));
                        
                    }else if(isset($result["message"]))
                    {
                       
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = $result["message"];
                    }
                    
                    
                }else if($status == "moreinfo")
                {
                   
                   
                    $this->sql_model->updateRecord("tasks", array("hh_is_reviewed"=>"YES", "task_status"=>"waiting_for_audit",  "task_notes"=>$note), array("id"=>$taskid));
                    $this->_data['response'] = "success";
                }
                
                
                
            }else {
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
            }
            
        }else
        {
            die("Access denied");
            
        }
        $this->output($this->_data);
        
        
    }
    
    
    function updateHHOperatorInspectionStatus()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?customSanitize($this->input->post("id", true)):"";
            $taskid = (isset($_POST["taskid"]) && $_POST["taskid"]!="" && is_numeric($_POST["taskid"]))?customSanitize($this->input->post("taskid", true)):"";
            $status = (isset($_POST["status"]) && $_POST["status"]!="")?customSanitize($this->input->post("status", true)):"";
            $note = (isset($_POST["note"]) && $_POST["note"]!="")?customSanitize($this->input->post("note", true)):"";
            
            
            if($id!= "" && $taskid!= "" && $status!= "" && $note!= "")
            {
                $inspectionStatus = "Approved";
                
                if($status == "reject")
                {
                    $inspectionStatus = "Rejected";
                }else if($status == "moreinfo")
                {
                    $inspectionStatus = "Asked for more information";
                    $this->sql_model->updateRecord("hh_operator_registration", array("status"=>$inspectionStatus, "hos_note"=>$note, "hos_updatedatetime"=>date("Y-m-d H:i:s", time())), array("id"=>$id));
                }
                
                
               
                if($status=="approve" || $status=="reject")
                {
                    
                    $inspectorName = "";
                    $altID = "";
                    
                    $hhRecord   =  $this->sql_model->get_table_colums("hh_operator_registration", " record " , " WHERE id = ".$id."", true);
                    
                    if(isset($hhRecord["record"]) && $hhRecord["record"]!= "")
                    {
                        $altID =  $hhRecord["record"];
                    }
                    
                    $taskIns  =  $this->sql_model->get_table_colums("task_inspectors", " top 1 taskID, inspectorID " , " WHERE taskID = ".$taskid."", true);
                    if(isset($taskIns["inspectorID"]) && $taskIns["inspectorID"]!= "")
                    {
                        $inspectorData  =  $this->sql_model->get_table_colums("inspectors", "id, first_name" , " WHERE id = ".$taskIns["inspectorID"]."", true);
                        
                        if(isset($inspectorData["first_name"]) && $inspectorData["first_name"]!= "")
                        {
                            $inspectorName = $inspectorData["first_name"];
                        }
                    }
                    
                    $taskData   =  $this->sql_model->get_table_colums("tasks", " id, completed_date " , " WHERE id = ".$taskid."", true);
                    
                    $inspectionDateTime = "";
                    if(isset($taskData["completed_date"]) && $taskData["completed_date"]!= "")
                    {
                        $inspectionDateTime =  date('H:i:s d/m/Y', strtotime($taskData["completed_date"]));
                    }
                        
                    $parameters = array("status"=>$inspectionStatus, "inspectorName"=>$inspectorName, "note"=>$note,
                        "taskID"=>$taskid, "id"=>$id, "altID"=>$altID, "inspectionDateTime"=>$inspectionDateTime
                    );
                    
                    $result = $this->epermit_model->HHChangeOperatorReg($parameters);
                    
                    
                    if(isset($result["code"]) &&  ($result["code"] == "0" || $result["code"] == "true" ) )
                    {
                        $this->_data['response'] = "success";
                        $this->sql_model->updateRecord("hh_operator_registration", array("status"=>$inspectionStatus, "hos_note"=>$note), array("id"=>$id));
                        
                    }else if(isset($result["message"]))
                    {
                        
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = $result["message"];
                    }
                    
                    
                }else if($status == "moreinfo")
                {
                    
                    $this->sql_model->updateRecord("tasks", array("hh_is_reviewed"=>"YES", "task_status"=>"waiting_for_audit", "task_notes"=>$note), array("id"=>$taskid));
                    $this->_data['response'] = "success";
                }
                
                
                
            }else {
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
            }
            
        }else
        {
            die("Access denied");
            
        }
        $this->output($this->_data);
        
        
    }
    
    
    function resubmitHHOperatorInspection()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?customSanitize($this->input->post("id", true)):"";
           
            
            if($id!= "")
            {
               
               
                    
                    $inspectorName = "";
                    $altID = "";
                    
                    $hhRecord   =  $this->sql_model->get_table_colums("hh_operator_registration", " id, record, [status], inspector_note " , " WHERE id = ".$id."", true);
                    $taskData   =  $this->sql_model->get_table_colums("tasks", " id, completed_date" , " where record_id = ".$id."  and record_type ='operator_registration'", true);
                    
                   
                    if(isset($hhRecord["record"]) && $hhRecord["record"]!= "")
                    {
                        $altID =  $hhRecord["record"];
                    }
                    
                    $taskIns  =  $this->sql_model->get_table_colums("task_inspectors", " top 1 taskID, inspectorID " , " WHERE taskID = ".$taskData["id"]."", true);
                    if(isset($taskIns["inspectorID"]) && $taskIns["inspectorID"]!= "")
                    {
                        $inspectorData  =  $this->sql_model->get_table_colums("inspectors", "id, first_name" , " WHERE id = ".$taskIns["inspectorID"]."", true);
                        
                        if(isset($inspectorData["first_name"]) && $inspectorData["first_name"]!= "")
                        {
                            $inspectorName = $inspectorData["first_name"];
                        }
                    }
                    
                    //$taskData   =  $this->sql_model->get_table_colums("tasks", " id, completed_date " , " WHERE id = ".$taskid."", true);
                    
                    $inspectionDateTime = "";
                    if(isset($taskData["completed_date"]) && $taskData["completed_date"]!= "")
                    {
                        $inspectionDateTime =  date('H:i:s d/m/Y', strtotime($taskData["completed_date"]));
                    }
                    
                    $parameters = array("status"=>$hhRecord["status"], "inspectorName"=>$inspectorName, "note"=>$hhRecord["inspector_note"],
                        "taskID"=>$taskData["id"], "id"=>$id, "altID"=>$altID, "inspectionDateTime"=>$inspectionDateTime
                    );
                    
                    
                    $result = $this->epermit_model->HHChangeOperatorReg($parameters);
                    
                    
                    
                    if(isset($result["code"]) &&  ($result["code"] == "0" || $result["code"] == "true" ) )
                    {
                        $this->_data['response'] = "success";
                        //$this->sql_model->updateRecord("hh_operator_registration", array("status"=>$inspectionStatus, "hos_note"=>$note), array("id"=>$id));
                        
                    }else if(isset($result["message"]))
                    {
                        
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = $result["message"];
                    }
                    
            }
            else {
                $this->_data['msg'] = lang("label_mandatory_field");
                $this->_data['response'] = "error";
            }
            
        }else
        {
            die("Access denied");
            
        }
        $this->output($this->_data);
        
        
    }
    
    
    function getHHClassficationDetails()
    {
        
        $id = (isset($_POST["id"]) && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
        
        
        if($id!= "" && is_numeric($id) && $id > 0)
        {
           // $this->_data["data"]= $this->subvenuverification_model->getSubvenueVerificationDetails($id);
            //$this->load->view('admin/subvenuverification/subvenue_verification_details', $this->_data);
            
            
        }else{
            echo "Access denied";
            die;
        }
    }
    
    
    
    

    private  function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

