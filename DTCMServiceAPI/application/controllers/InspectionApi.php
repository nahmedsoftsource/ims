<?php

defined('BASEPATH') OR exit('No direct script access allowed');

// This can be removed if you use __autoload() in config.php OR use Modular Extensions
require APPPATH . '/libraries/REST_Controller.php';

/**
 * This is an example of a few basic user interaction methods you could use
 * all done with a hardcoded array
 *
 * @package         CodeIgniter
 * @subpackage      Rest Server
 * @category        Controller
 * @author          Phil Sturgeon, Chris Kacerguis
 * @license         MIT
 * @link            https://github.com/chriskacerguis/codeigniter-restserver
 */
class InspectionApi extends REST_Controller {
    
    protected  $_data = array();
    function __construct()
    {
        // Construct the parent class
        parent::__construct();
        
        $rest_methods = ['get', 'post'];
        
        // Set a generic rate limit for all methods
        foreach ($rest_methods as $method) {
            // Apply to all endpoints in this controller
            $this->methods["*_$method"]['limit'] = NUM_REQUESTS_PER_HOUR; // 1000 requests per hour for all methods
        }
        
        $this->methods['loginInspector_get']['limit'] = NUM_REQUESTS_PER_HOUR; // 1000 requests per hour per user/key
        $this->methods['loginInspector_post']['limit'] = NUM_REQUESTS_PER_HOUR; // 1000 requests per hour per user/key
        $this->methods['saveSurveyTaskQuestions_post']['limit'] = NUM_REQUESTS_PER_HOUR; // 1000 requests per hour per user/key
        
        
        $this->load->model("Sql_model");
        $this->load->model("Vms_model");
        $this->load->model("Admin_model");
        $this->load->model("User_model");
        $this->load->model("Pool_model");
        $this->load->model("Incident_model");
        $this->load->model("Report_model");
        $this->load->model("Epermit_model");
        $this->load->model("Makani_model");
        $this->load->model("ChatModel");
        $this->load->model("Freelance_driver_model");
        $this->load->model("PermitSubvenue_model");
        $this->load->model("Dta_model");
        $this->load->model("Freezone_model");
        $this->load->library("functions");
        $this->load->helper('role');
        
        $this->load->model("Permits_info_model");
    }
    
    
    
    public function index()
    {
        $this->output(array('message'=>'welcome'));
    }
    
    private function getInspectorIdByUuid($uuid)
    {
        $id = 0;
        if(is_numeric($uuid))
        {
            $id = $uuid;
        }else{
            $uuid = $this->Sql_model->get_table_colums("inspectors", "id", " WHERE uuid='".$uuid."'", true);
            if(isset($uuid["id"]) && $uuid["id"] > 0)
            {
                $id = $uuid["id"];
            }
        }
        
        return  $id;
    }
    
    
    function loginInspector_get()
    {
        if ($this->input->get('username', true) && $this->input->get('password', true)) {
            $username = (isset($_GET["username"]) && $_GET["username"]!="")?customSanitize(trim($this->input->get('username', true))):"";
            $password = (isset($_GET["password"]) && $_GET["password"]!="")?customSanitize(trim($this->input->get('password', true))):"";
            
            
            if($username!="" && $password!="")
            {
                $data = $this->User_model->loginInspector($username, $password);
                
                if (is_array($data) && count($data) > 0) {
                    $data["id"] =  $data["uuid"];
                    
                    if(isset($data["is_active"]) && $data["is_active"]==0)
                    {
                        $this->_data['response'] = "error";
                        $this->_data['data'] = "Please contact IT department for account activation.";
                    }else{
                        $this->_data['response'] = "success";
                        $this->_data['data'] = $data;
                    }
                    
                } else {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "Username or password is incorrect";
                }
            }else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Username and password are required";
            }
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Username and password are required";
        }
        $this->output($this->_data);
    }
    
    function loginInspector_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        if (isset($data["username"]) && $data["username"]!="" && isset($data["password"]) && $data["password"]!="" ) {
            $username =  decryptByPrivateKey($data["username"]);
            $password = decryptByPrivateKey($data["password"]);
            
            
            $data = $this->User_model->loginInspector($username, $password);
            
            if (is_array($data) && count($data) > 0) {
                $data["id"] =  $data["uuid"];
                if(isset($data["is_active"]) && $data["is_active"]==0)
                {
                    $this->_data['response'] = "error";
                    $this->_data['data'] = "Please contact IT department for account activation.";
                }else{
                    $this->_data['response'] = "success";
                    $this->_data['data'] = $data;
                }
                
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Username or password is incorrect";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Username and password are required";
        }
        $this->output($this->_data);
    }
    
    function updateInspectorLocation_get()
    {
        
        if ($this->input->get('inspector_id', true) && validateUuid($this->input->get('inspector_id', true)) && $this->input->get('latitude', true) && $this->input->get('longitude', true) ) {
            
            $inspector_id = (isset($_GET["inspector_id"]) && $_GET["inspector_id"]!="" && validateUuid($_GET["inspector_id"]))?$this->getInspectorIdByUuid(customSanitize(trim($this->input->get('inspector_id', true)))):"";
            $latitude = (isset($_GET["latitude"]) && $_GET["latitude"]!="")?customSanitize(trim($this->input->get('latitude', true))):"";
            $longitude = (isset($_GET["longitude"]) && $_GET["longitude"]!="")?customSanitize(trim($this->input->get('longitude', true))):"";
            
            if($inspector_id!="" && $latitude!="" && $longitude!="")
            {
                if ($this->Sql_model->updateRecord('inspectors', array('latitude' => $latitude, 'longitude' => $longitude, "last_location_datetime"=>date("Y-m-d H:i:s", time())), array('id' => $inspector_id))) {
                    $this->_data['response'] = "success";
                    // $this->_data['data'] = $this->Sql_model->get_table_colums('inspectors', '');
                } else {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "Not updated";
                }
            }else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory parameters are missing";
            }
            
            // $data = $this->User_model->loginInspector($username, $password);
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        $this->output($this->_data);
    }
    
    function updateInspectorLocation_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        
        if (isset($data["inspector_id"]) && validateUuid($data["inspector_id"]) && isset($data["latitude"]) && isset($data["longitude"]) ) {
            
            $inspector_id = (isset($data["inspector_id"]) && $data["inspector_id"]!="" && validateUuid($data["inspector_id"]))?$this->getInspectorIdByUuid(customSanitize($data["inspector_id"])):"";
            $latitude = (isset($data["latitude"]) && $data["latitude"]!="")?customSanitize(trim($data["latitude"])):"";
            $longitude = (isset($data["longitude"]) && $data["longitude"]!="")?customSanitize(trim($data["longitude"])):"";
            
            if($inspector_id!="" && $latitude!="" && $longitude!="")
            {
                if ($this->Sql_model->updateRecord('inspectors', array('latitude' => $latitude, 'longitude' => $longitude, "last_location_datetime"=>date("Y-m-d H:i:s", time())), array('id' => $inspector_id))) {
                    $this->_data['response'] = "success";
                    // $this->_data['data'] = $this->Sql_model->get_table_colums('inspectors', '');
                } else {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "Not updated";
                }
            }else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory parameters are missing";
            }
            
            // $data = $this->User_model->loginInspector($username, $password);
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        $this->output($this->_data);
    }
    
    
    
    function getInspectorTaskLists_get()
    {
        
        
        $result = array();
        if ($this->input->get('inspector_id', true) && validateUuid($this->input->get('inspector_id', true))) {
            $zoneAssignment = array();
            $inspector_id = (isset($_GET["inspector_id"]) && $_GET["inspector_id"]!="" && validateUuid($_GET["inspector_id"]))?$this->getInspectorIdByUuid(customSanitize(trim($this->input->get('inspector_id', true)))):"";
            
            if($inspector_id!="" && $inspector_id > 0)
            {
                $this->User_model->updateTaskStartedStatus($inspector_id, "started");
                $this->Sql_model->updateRecord("inspectors", array("status"=>"Active"), array("id"=>$inspector_id, "status"=>"inspecting"));
                
                $from_date = (isset($_GET["from_date"]) && $_GET["from_date"]!="" && validateDate($_GET["from_date"]))? customSanitize($this->input->get('from_date', true)):"";
                $to_date = (isset($_GET["to_date"]) && $_GET["to_date"]!="" && validateDate( $_GET["to_date"]))? customSanitize($this->input->get('to_date', true)):"";
                $order_by = (isset($_GET["order_by"]) && $_GET["order_by"]!="")?customSanitize($this->input->get("order_by", true)):"";
                $order_lang = (isset($_GET["order_lang"]) && $_GET["order_lang"]!="")?customSanitize($this->input->get("order_lang", true)):"eng";
                $area_id = (isset($_GET["area_id"]) && $_GET["area_id"]!="" && is_numeric($_GET["area_id"]))?$this->input->get("area_id", true):"";
                $zone_id = (isset($_GET["zone_id"]) && $_GET["zone_id"]!="" && is_numeric($_GET["zone_id"]))?$this->input->get("zone_id", true):"";
                
                $parameters = array("zone_id"=>$zone_id, "inspectorID"=>$inspector_id, "from_date"=>$from_date, "to_date"=>$to_date, 'order_by'=>$order_by, "order_lang"=>$order_lang, "area_id"=>$area_id);
                
                
                $data = $this->User_model->getInspectorTaskLists($parameters);
                
                
                
                
                $zoneStartDate = ($from_date!="")?$from_date:date("Y-m-d", time());
                
                if($area_id==""){
                    $zoneAssignment = $this->User_model->getInspectorZoneAssignment(array("inspectorID"=>$inspector_id, "status"=>"notstarted", "start_date"=>$zoneStartDate, "end_date"=>$to_date, "zone_id"=>$zone_id));
                    
                }
                
                $successFlag = false;
                
                if(is_array($zoneAssignment) && count($zoneAssignment) >0)
                {
                    $this->_data["zone_assignment"]= $zoneAssignment;
                    $successFlag = true;
                }
                
                if (is_array($data) && count($data) > 0) {
                    $this->_data['data'] = $data;
                    $successFlag = true;
                }
                
                
                if ($successFlag) {
                    $this->_data['response'] = "success";
                } else {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No record found";
                }
                
            }else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Inspector id is  required";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Inspector id is  required";
        }
        
        $this->output($this->_data);
    }
    
    function getInspectorTaskLists_post()
    {
        
        
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        $result = array();
        if (isset($data["inspector_id"]) && validateUuid($data["inspector_id"])) {
            $zoneAssignment = array();
            $inspector_id = (isset($data["inspector_id"]) && $data["inspector_id"]!="" &&  validateUuid($data["inspector_id"])  )?$this->getInspectorIdByUuid(customSanitize(trim($data["inspector_id"]))):"";
            
            if($inspector_id!="" && $inspector_id > 0)
            {
                $complaintTasks =  $this->User_model->getInspectorStartedComplaintTask($inspector_id);
                
                
                if(isset($complaintTasks) && is_array($complaintTasks) && count($complaintTasks) > 0)
                {
                    foreach ($complaintTasks as $complaintTask)
                    {
                        
                        
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => "Inspector Assigned"), array('id' => $complaintTask["complaintId"]));
                        
                        $slaLastData = $this->Sql_model->get_table_colums('complaint_sla', " top 1  id ", " WHERE complaintId = ".$complaintTask["complaintId"]."  and close_datetime IS NULL   order by id desc", true);
                        
                        
                        if(isset($slaLastData["id"]) && $slaLastData["id"]!= "" && $slaLastData["id"] > 0)
                        {
                            $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('id' =>$slaLastData["id"] ));
                        }
                        $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Inspector Assigned', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintTask["complaintId"] ));
                        
                        
                    }
                }
                
                $this->User_model->updateTaskStartedStatus($inspector_id, "started");
                $this->Sql_model->updateRecord("inspectors", array("status"=>"Active"), array("id"=>$inspector_id, "status"=>"inspecting"));
                
                $from_date = (isset($data["from_date"]) && $data["from_date"]!="" && validateDate($data["from_date"]))? customSanitize($data["from_date"]):"";
                $to_date = (isset($data["to_date"]) && $data["to_date"]!="" && validateDate( $data["to_date"]))? customSanitize($data["to_date"]):"";
                $order_by = (isset($data["order_by"]) && $data["order_by"]!="")?customSanitize($data["order_by"]):"";
                $order_lang = (isset($data["order_lang"]) && $data["order_lang"]!="")?customSanitize($data["order_lang"]):"eng";
                $area_id = (isset($data["area_id"]) && $data["area_id"]!="" && is_numeric($data["area_id"]))?$data["area_id"]:"";
                $zone_id = (isset($data["zone_id"]) && $data["zone_id"]!="" && is_numeric($data["zone_id"]))?$data["zone_id"]:"";
                
                $parameters = array("zone_id"=>$zone_id, "inspectorID"=>$inspector_id, "from_date"=>$from_date, "to_date"=>$to_date, 'order_by'=>$order_by, "order_lang"=>$order_lang, "area_id"=>$area_id);
                
                
                $data = $this->User_model->getInspectorTaskLists($parameters);
                
                
                
                
                $zoneStartDate = ($from_date!="")?$from_date:date("Y-m-d", time());
                
                if($area_id==""){
                    $zoneAssignment = $this->User_model->getInspectorZoneAssignment(array("inspectorID"=>$inspector_id, "status"=>"notstarted", "start_date"=>$zoneStartDate, "end_date"=>$to_date, "zone_id"=>$zone_id));
                    
                }
                
                $successFlag = false;
                
                if(is_array($zoneAssignment) && count($zoneAssignment) >0)
                {
                    $this->_data["zone_assignment"]= $zoneAssignment;
                    $successFlag = true;
                }
                
                if (is_array($data) && count($data) > 0) {
                    $this->_data['data'] = $data;
                    $successFlag = true;
                }
                
                
                if ($successFlag) {
                    $this->_data['response'] = "success";
                } else {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No record found";
                }
                
            }else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Inspector id is  required";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Inspector id is  required";
        }
        
        $this->output($this->_data);
    }
    
    function getTaskQuestionList_get()
    {
        if ($this->input->get('list_id', true) && is_numeric($this->input->get('list_id', true))) {
            $go_flag = true;
            $list_id = $this->input->get('list_id', true);
            $task_id = $this->input->get('task_id', true);
            $inspector_id = $this->input->get('user_id', true);
            $get_result = "";
            
            if($task_id!="" && !is_numeric($task_id))
            {
                $go_flag = false;
            }
            
            if($inspector_id!="" && !validateUuid($inspector_id))
            {
                $go_flag = false;
            }
            
            if($go_flag)
            {
                $inspector_id = $this->getInspectorIdByUuid($inspector_id);
                $checkListData= array();
                $CheckListID = $this->Sql_model->get_table_colums("questionnaire_list", "category_id", " WHERE id=".$list_id."", true);
                
                if(isset($CheckListID["category_id"]) &&  $CheckListID["category_id"]!="" && is_numeric($CheckListID["category_id"]))
                {
                    $checkListData = $this->Sql_model->get_table_colums("company_types", "*", " WHERE id=".$CheckListID["category_id"]."", true);
                }
                
                
                $companyData = $this->Sql_model->get_table_colums("tasks", "company_id, parent_task_id", " WHERE id=".$task_id."", true);
                if ($this->input->get('show_result', true) && $this->input->get('show_result', true) == 1) {
                    $get_result = "yes";
                    
                    if(isset($checkListData["is_dst_category"]) && $checkListData["is_dst_category"]!="" && $checkListData["is_dst_category"]==1)
                    {
                        $data = $this->User_model->get_list_questions_for_dst($list_id, $task_id, true);
                    }else
                    {
                        $data = $this->User_model->get_list_questions($list_id, $task_id);
                    }
                    
                }
                else
                {
                    $parentID = "";
                    
                    //$this->input->get('parent_task_id', true);
                    
                    if($this->input->get('parent_task_id', true))
                    {
                        $parentID = $this->input->get('parent_task_id', true);
                    }
                    
                    
                    
                    
                    if(isset($checkListData["is_dst_category"]) && $checkListData["is_dst_category"]!="" && $checkListData["is_dst_category"]==1)
                    {
                        $data = $this->User_model->get_list_questions_for_dst($list_id, $task_id);
                    }else
                    {
                        $data = $this->User_model->get_list_questions($list_id, $parentID);
                    }
                    
                }
                
                if (is_array($data) && count($data) > 0) {
                    $this->_data['response'] = "success";
                    
                    if(isset($data["is_classification_list"]) && $data["is_classification_list"]=="yes")
                    {
                        $this->_data["categories"] = $this->User_model->getClassificationCategoriesListForQuestions($list_id);
                        unset($data["is_classification_list"]);
                    }
                    $this->_data['data'] = $data;
                    
                    if(!isset($_GET["state"])){
                        $this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d H:i:s', time())), array('id' => $task_id));
                        $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspector_id));
                        
                        $InstaskRecord = $this->Sql_model->get_table_colums("inspector_current_task", "id", " WHERE inspectorID=".$inspector_id."", true);
                        
                        if(is_array($InstaskRecord) && count($InstaskRecord)>0)
                        {
                            $this->Sql_model->updateRecord('inspector_current_task', array("companyID"=>$companyData["company_id"]), array('id'=>$InstaskRecord["id"]));
                        }
                        else
                        {
                            $this->Sql_model->insertRecord('inspector_current_task', array("companyID"=>$companyData["company_id"], "inspectorID"=>$inspector_id, "type"=>"task", "taskID"=>0, "onWayTimestamp"=>0));
                            
                        }
                        
                        
                        // change sla and complaint status
                        
                        if($task_id!="" && is_numeric($task_id))
                        {
                            $taskData =  $this->Sql_model->get_table_colums("tasks", "id, complaintId, record_id, record_type", " WHERE id = ".$task_id."", true);
                            if(isset($taskData["complaintId"]) && $taskData["complaintId"] !="" && is_numeric($taskData["complaintId"]) && $taskData["complaintId"] > 0)
                            {
                                $complaintId = $taskData["complaintId"];
                                $complaint_not_msg = "";
                                $complaint_not_arb = "";
                                
                                
                                
                                $this->Sql_model->updateRecord('individual_complaints', array('status' => "Under Inspection"), array('id' => $complaintId));
                                $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('status' => "Inspector Assigned", "complaintId"=>$complaintId));
                                
                                $isSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Under Inspection'", true);
                                
                                if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                                {
                                    $this->Sql_model->updateRecord('complaint_sla', array('status' => 'Under Inspection', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ), array("id"=>$isSlaPresent["id"]));
                                    
                                }else{
                                    $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Under Inspection', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                                    
                                }
                                
                                $complaintData = $this->User_model->getComplaintDetailsById($complaintId);
                                if(isset($complaintData) && isset($complaintData["id"]) && $complaintData["id"]!="")
                                {
                                    if($complaintData["referenceType"] != "Individual")
                                    {
                                        $complaint_not_msg = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Under Inspection";
                                        $complaint_not_arb = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Under Inspection";
                                    }else{
                                        $complaint_not_msg = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Under Inspection";
                                        $complaint_not_arb = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Under Inspection";
                                    }
                                    
                                    $this->Sql_model->insertRecord('complaint_notifications', array('message' =>$complaint_not_msg, "message_arb"=> $complaint_not_arb, "complaintId"=>$complaintId, "is_read"=>0));
                                    
                                }
                                
                            }else if(isset($taskData["record_id"]) && $taskData["record_id"]!= "" && is_numeric($taskData["record_id"]) && $taskData["record_id"] > 0)
                            {
                                if($taskData["record_type"] ==  "classification_unit")
                                {
                                    $this->Sql_model->updateRecord('hh_classification', array('status' => "Under Inspection"), array('id' => $taskData["record_id"]));
                                }else{
                                    $this->Sql_model->updateRecord('hh_operator_registration', array('status' => "Under Inspection"), array('id' => $taskData["record_id"]));
                                }
                            }
                        }
                        
                        
                    }
                    
                    
                    //set inpector status for inspecting task
                    
                    
                    
                    
                    
                    
                } else {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No record found";
                }
                
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Bad request";
            }
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "List id is  required";
        }
        
        $whiteList = array("is_selected");
        $this->output($this->_data, true, $whiteList);
    }
    
    function getTaskQuestionList_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (isset($parm["list_id"]) && is_numeric($parm["list_id"]) && isset($parm["task_id"]) && is_numeric($parm["task_id"]) && isset($parm["user_id"]) && validateUuid($parm["user_id"])) {
            $go_flag = true;
            $list_id = $parm["list_id"];
            $task_id = $parm["task_id"];
            $inspector_id = $parm["user_id"];
            $get_result = "";
            
            if($task_id!="" && !is_numeric($task_id))
            {
                $go_flag = false;
            }
            
            if($inspector_id!="" && !validateUuid($inspector_id))
            {
                $go_flag = false;
            }
            
            if($go_flag)
            {
                $inspector_id = $this->getInspectorIdByUuid($inspector_id);
                $checkListData= array();
                $CheckListID = $this->Sql_model->get_table_colums("questionnaire_list", "category_id", " WHERE id=".$list_id."", true);
                
                if(isset($CheckListID["category_id"]) &&  $CheckListID["category_id"]!="" && is_numeric($CheckListID["category_id"]))
                {
                    $checkListData = $this->Sql_model->get_table_colums("company_types", "*", " WHERE id=".$CheckListID["category_id"]."", true);
                }
                
                
                $companyData = $this->Sql_model->get_table_colums("tasks", "company_id, parent_task_id", " WHERE id=".$task_id."", true);
                if (isset($parm["show_result"]) && $parm["show_result"] == 1) {
                    $get_result = "yes";
                    
                    if(isset($checkListData["is_dst_category"]) && $checkListData["is_dst_category"]!="" && $checkListData["is_dst_category"]==1)
                    {
                        $data = $this->User_model->get_list_questions_for_dst($list_id, $task_id, true);
                    }else
                    {
                        $data = $this->User_model->get_list_questions($list_id, $task_id);
                    }
                    
                }
                else
                {
                    $parentID = "";
                    
                    //$this->input->get('parent_task_id', true);
                    
                    if(isset($parm["parent_task_id"]) && $parm["parent_task_id"]!="" && is_numeric($parm["parent_task_id"]))
                    {
                        $parentID = $this->input->get('parent_task_id', true);
                    }
                    
                    
                    
                    
                    if(isset($checkListData["is_dst_category"]) && $checkListData["is_dst_category"]!="" && $checkListData["is_dst_category"]==1)
                    {
                        $data = $this->User_model->get_list_questions_for_dst($list_id, $task_id);
                    }else
                    {
                        $data = $this->User_model->get_list_questions($list_id, $parentID);
                    }
                    
                }
                
                if (is_array($data) && count($data) > 0) {
                    $this->_data['response'] = "success";
                    
                    if(isset($data["is_classification_list"]) && $data["is_classification_list"]=="yes")
                    {
                        $this->_data["categories"] = $this->User_model->getClassificationCategoriesListForQuestions($list_id);
                        unset($data["is_classification_list"]);
                    }
                    $this->_data['data'] = $data;
                    
                    if(!isset($parm["state"])){
                        $this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d H:i:s', time())), array('id' => $task_id));
                        $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspector_id));
                        
                        //set inpector status for inspecting task
                        
                        $InstaskRecord = $this->Sql_model->get_table_colums("inspector_current_task", "id", " WHERE inspectorID=".$inspector_id."", true);
                        
                        if(is_array($InstaskRecord) && count($InstaskRecord)>0)
                        {
                            $this->Sql_model->updateRecord('inspector_current_task', array("companyID"=>$companyData["company_id"]), array('id'=>$InstaskRecord["id"]));
                        }
                        else
                        {
                            $this->Sql_model->insertRecord('inspector_current_task', array("companyID"=>$companyData["company_id"], "inspectorID"=>$inspector_id, "type"=>"task", "taskID"=>0, "onWayTimestamp"=>0));
                            
                        }
                        // change individual complaint and sla status
                        
                        if($task_id!="" && is_numeric($task_id))
                        {
                            $taskData =  $this->Sql_model->get_table_colums("tasks", "id, complaintId, record_id, record_type", " WHERE id = ".$task_id."", true);
                            if(isset($taskData["complaintId"]) && $taskData["complaintId"] !="" && is_numeric($taskData["complaintId"]) && $taskData["complaintId"] > 0)
                            {
                                $complaintId = $taskData["complaintId"];
                                $complaint_not_msg = "";
                                $complaint_not_arb = "";
                                
                                
                                $this->Sql_model->updateRecord('individual_complaints', array('status' => "Under Inspection"), array('id' => $complaintId));
                                
                                $slaLastData = $this->Sql_model->get_table_colums('complaint_sla', " top 1  id ", " WHERE complaintId = ".$complaintId."  order by id desc", true);
                                
                                if(isset($slaLastData["id"]) && $slaLastData["id"]!= "" && $slaLastData["id"] > 0)
                                {
                                    $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('id' =>$slaLastData["id"] ));
                                }
                                $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Under Inspection', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                                
                                
                                /*
                                 $this->Sql_model->updateRecord('individual_complaints', array('status' => "Under Inspection"), array('id' => $complaintId));
                                 $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('status' => "Inspector Assigned", "complaintId"=>$complaintId));
                                 
                                 $isSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Under Inspection'", true);
                                 
                                 if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                                 {
                                 $this->Sql_model->updateRecord('complaint_sla', array('status' => 'Under Inspection', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ), array("id"=>$isSlaPresent["id"]));
                                 
                                 }else{
                                 $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Under Inspection', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                                 
                                 }
                                 
                                 */
                                $complaintData = $this->User_model->getComplaintDetailsById($complaintId);
                                if(isset($complaintData) && isset($complaintData["id"]) && $complaintData["id"]!="")
                                {
                                    if($complaintData["referenceType"] != "Individual")
                                    {
                                        $complaint_not_msg = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Under Inspection";
                                        $complaint_not_arb = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Under Inspection";
                                    }else{
                                        $complaint_not_msg = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Under Inspection";
                                        $complaint_not_arb = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Under Inspection";
                                    }
                                    
                                    $this->Sql_model->insertRecord('complaint_notifications', array('message' =>$complaint_not_msg, "message_arb"=> $complaint_not_arb, "complaintId"=>$complaintId, "is_read"=>0));
                                    
                                }
                                
                            }
                            else if(isset($taskData["record_id"]) && $taskData["record_id"]!= "" && is_numeric($taskData["record_id"]) && $taskData["record_id"] > 0)
                            {
                                if($taskData["record_type"] ==  "classification_unit")
                                {
                                    $this->Sql_model->updateRecord('hh_classification', array('status' => "Under Inspection"), array('id' => $taskData["record_id"]));
                                }else{
                                    $this->Sql_model->updateRecord('hh_operator_registration', array('status' => "Under Inspection"), array('id' => $taskData["record_id"]));
                                }
                            }
                        }
                        
                        
                    }
                    
                    
                    
                    
                    
                } else {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No record found";
                }
                
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Bad request";
            }
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "List id is  required";
        }
        
        $whiteList = array("is_selected");
        $this->output($this->_data, true, $whiteList);
    }
    
    function getSpecialQuestionList_get()
    {
        if ($this->input->get('list_id', true) && is_numeric($this->input->get('list_id', true))) {
            $list_id = $this->input->get('list_id', true);
            $task_id = $this->input->get('task_id', true);
            
            $data = $this->User_model->getCivilDefenseQuestionList($list_id);
            
            if (is_array($data) && count($data) > 0) {
                $this->_data['response'] = "success";
                $this->_data['data'] = $data;
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "List id is  required";
        }
        $this->output($this->_data);
    }
    
    function getSpecialQuestionList_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (
            isset($parm["list_id"]) &&
            is_numeric($parm["list_id"]) &&
            isset($parm["task_id"]) &&
            is_numeric($parm["task_id"])
            ) {
                $list_id =$parm["list_id"];
                $task_id = $parm["task_id"] ;
                
                $data = $this->User_model->getCivilDefenseQuestionList($list_id);
                
                if (is_array($data) && count($data) > 0) {
                    $this->_data['response'] = "success";
                    $this->_data['data'] = $data;
                } else {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No record found";
                }
                
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "List id is  required";
            }
            $this->output($this->_data);
    }
    
    function saveSurveyTaskQuestions_post()
    {
        
        $expectedViolations = array();
        $CategoryCheckListData = array();
        $proEmailForDST = "";
        $taskIDForDST = "";
        $companyIDForDST = "";
        $externalNotesForDST = "";
        $inspectorIdForDST = "";
        $CC_Email_Violations = array();
        $list_id= "";
        $sendEmailFlag = true;
        $status = "";
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        $offlineTaskFlag = false;
        $syncVMSFlag = true;
        $complaintTaskStartTime = date("Y-m-d h:i:s", time());
        
        $driverName = "";
        $plateNumber = "";
        
        
        //check if task already exists for offline identifiers
        
        if (isset($data['task_id']) && $data['task_id'] == 0 && isset($data['inspector_id']) && validateUuid($data['inspector_id']) && isset($data['company_id']) && is_numeric($data['company_id']) && isset($data['offline_identifier']) && $data['offline_identifier'] != "") {
            
            $InspectorID = $this->getInspectorIdByUuid($data['inspector_id']);
            
            $coInspectorIDs = (isset($data['coInspectorIDs']) && $data['coInspectorIDs'] != "") ? $data['coInspectorIDs'] : "";
            $CompanyID = $data['company_id'];
            $OfflineIdentifier = $data['offline_identifier'];
            $offlineTaskParameters = array("InspectorID" => $InspectorID, "CompanyID" => $CompanyID, "OfflineIdentifier" => $OfflineIdentifier);
            $OfflineTaskData = $this->User_model->checkIfOfflineTaskAlreadyExists($offlineTaskParameters);
            
            if (is_array($OfflineTaskData) && isset($OfflineTaskData["id"]) && $OfflineTaskData["id"] != "" && is_numeric($OfflineTaskData["id"])) {
                $offlineTaskFlag = true;
            }
        }
        
        
        if (!$offlineTaskFlag) {
            
            if (isset($data['task_id']) && is_numeric($data['task_id']) && isset($data['inspector_id']) && validateUuid($data['inspector_id']) && isset($data['servey_questions']) && is_array($data['servey_questions']))
            {
                //violation array
                $task_id = $data['task_id'];
                $inspector_id = $this->getInspectorIdByUuid($data['inspector_id']);
                $inspectorIdForDST = $inspector_id;
                $servey_questions = $data['servey_questions'];
                $task_duration = $data['task_duration'];
                
                $pro_name = isset($data['pro_name']) ? $data['pro_name'] : "";
                $pro_email = isset($data['pro_email']) ? $data['pro_email'] : "";
                $proEmailForDST = $pro_email;
                $pro_contact_no = isset($data['pro_contact_no']) ? $data['pro_contact_no'] : "";
                $contact_designation = isset($data['contact_designation']) ? $data['contact_designation'] : "";
                $contact_provider_name = isset($data['contact_provider_name']) ? $data['contact_provider_name'] : "";
                $contact_provided_by = isset($data['contact_provided_by']) ? $data['contact_provided_by'] : "";
                $makani_no = isset($data['makani_no']) ? $data['makani_no'] : "";
                $dnrd_id = isset($data['dnrd_id']) ? $data['dnrd_id'] : 0;
                $dnrd_notes = isset($data['dnrd_notes']) ? $data['dnrd_notes'] : "";
                $groupID = "";
                
                $smsContactNumber  = $pro_contact_no;
                
                
                $driverLicenseNumber = (isset($data['driver_license_number']) && $data['driver_license_number']!="") ? $data['driver_license_number'] : "";
                $plateNumber = (isset($data['plate_number']) && $data['plate_number']!="") ? $data['plate_number'] : "";
                
                
                
                $subVenueID = (isset($data["subvenue_id"]) && $data["subvenue_id"] != "") ? $data["subvenue_id"] : "";
                
                $zoneID = (isset($data["zone_id"]) && $data["zone_id"] != "") ? $data["zone_id"] : "";
                $complaint_closer_id = (isset($data["complaint_closer_id"]) && $data["complaint_closer_id"] != "" && is_numeric($data["complaint_closer_id"])) ? $data["complaint_closer_id"] : "";
                
                
                $company_id = $data['company_id'];
                $companyIDForDST = $company_id;
                $company_lat = $data['company_lat'];
                $company_long = $data['company_long'];
                $list_id = $data['list_id'];
                $offline_identifier = 0;
                $completed_datetime = time();
                $started_time = time();
                $duedatetime = time();
                $start_datetime = time();
                
                
                $extraEmails = "";
                $externalNotes = "";
                
                
                
                //category data to check if category is DST
                $CategoryCheckListData = $this->User_model->getCategoryDetailsByListID($list_id);
                
                $sendEmailForChecklistData = $this->Sql_model->get_table_colums("checklist_configurations", " id, send_email_flag ", " WHERE checklist_id = " . $list_id . "", true);
                if(isset($sendEmailForChecklistData["send_email_flag"]) && $sendEmailForChecklistData["send_email_flag"]==0)
                {
                    $sendEmailFlag= false;
                }
                
                if (isset($data["extraEmails"]) && $data["extraEmails"] != "") {
                    $extraEmails = $data["extraEmails"];
                    
                }
                
                if (isset($data["externalNotes"]) && $data["externalNotes"] != "") {
                    $externalNotes = $data["externalNotes"];
                    $externalNotes = $externalNotes;
                }
                
                if (isset($data['offline_identifier'])) {
                    $offline_identifier = ($data['offline_identifier']);
                }
                
                if (isset($data['completed_datetime']) && $data['completed_datetime'] > 0) {
                    $completed_datetime = ($data['completed_datetime'] / 1000);
                    
                    if (isset($offline_identifier) && $offline_identifier > 0) {
                        if ($task_duration > 0) {
                            $started_time = $completed_datetime - $task_duration;
                            $start_datetime = $completed_datetime - $task_duration;
                        } else {
                            $started_time = $completed_datetime;
                            $start_datetime = $completed_datetime;
                        }
                        $duedatetime = $completed_datetime;
                    }
                    
                }
                
                if ($inspector_id != "") {
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = " . $inspector_id . "", true);
                    if (is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"] != "") {
                        $groupID = $inspectorGroupData["group_id"];
                    }
                }
                
                
                //$start_date_time= $data['start_date_time'];
                
                
                if ($task_id == 0) {
                    //$date = date('Y-m-d H:00', strtotime("+".$days." days"));
                    $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                    
                    $taskFields = array('company_id' => $company_id, 'list_id' => $list_id,
                        'due_date' => date("Y-m-d H:i", $duedatetime), 'start_date_time' => date("Y-m-d H:i", $start_datetime), 'priority' => 3, 'created_by' => 'admin', 'started_time' => date("Y-m-d H:i", $started_time),
                        "inspection_type_id" => $taskType["id"]
                    );
                    
                    if($complaint_closer_id!= "" && is_numeric($complaint_closer_id) && $complaint_closer_id > 0)
                    {
                        $taskFields["complaint_note_id"] =  $complaint_closer_id;
                    }
                    
                    if($dnrd_id > 0)
                    {
                        $taskFields["is_dnrd_task"] = 1;
                        $taskFields["dnrd_id"] = $dnrd_id;
                        $taskFields["dnrd_notes"] = $dnrd_notes;
                    }
                    
                    if ($coInspectorIDs != "") {
                        $taskFields["inspection_type"] = "co-inspection";
                        $taskFields["task_status"] = "notstarted";
                    } else {
                        $taskFields["inspection_type"] = "single-task";
                        $taskFields["task_status"] = "completed";
                    }
                    
                    if ($groupID != "") {
                        $taskFields["group_id"] = $groupID;
                    }
                    
                    /* if($inspector_id!=""){
                     $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspector_id."", true);
                     
                     if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                     $taskFields["group_id"] = $inspectorGroupData["group_id"];
                     $groupID = $taskFields["group_id"];
                     }
                     }*/
                    
                    
                    if (isset($subVenueID) && $subVenueID != "") {
                        $taskFields["is_subvenue_task"] = 1;
                    }
                    
                    $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                    $this->Sql_model->insertRecord("task_inspectors", array("taskID" => $task_id, "inspectorID" => $inspector_id, "owner" => 1));
                    
                    if ($coInspectorIDs != "") {
                        $coInspectorList = explode(",", $coInspectorIDs);
                        if (is_array($coInspectorList) && count($coInspectorList) > 0) {
                            foreach ($coInspectorList as $coInspectorID) {
                                
                                $this->Sql_model->insertRecord("task_inspectors", array("taskID" => $task_id, "inspectorID" => $this->getInspectorIdByUuid($coInspectorID)));
                            }
                        }
                    }
                    
                    if (isset($subVenueID) && $subVenueID != "") {
                        $this->Sql_model->insertRecord("subvenues_tasks", array("taskID" => $task_id, "subVenueID" => $subVenueID));
                    }
                    
                    
                }
                
                if (isset($task_id) && $task_id > 0 && isset($zoneID) && $zoneID > 0) {
                    
                    $zoneTasks = $this->Sql_model->get_table_colums("zone_tasks", "id", " WHERE taskID= " . $task_id . " AND zoneID=" . $zoneID . "", true);
                    if (!isset($zoneTasks["id"])) {
                        $this->Sql_model->insertRecord("zone_tasks", array("taskID" => $task_id, "zoneID" => $zoneID));
                    }
                    
                }
                
                if (isset($task_id) && $task_id > 0 && ($driverLicenseNumber!="" || $plateNumber!="")) {
                    
                    
                    $safari_driver_field = array("task_id" => $task_id, "driver_license_number" => $driverLicenseNumber, "plate_number"=>$plateNumber);
                    
                    
                    $this->Sql_model->insertRecord("task_safari_driver", $safari_driver_field);
                    
                }
                
                
                
                $inspector_signiture = "";
                $manager_signiture = "";
                $inspector_comments = "";
                
                
                if (isset($data['inspector_signiture'])) {
                    $inspector_signiture = $data['inspector_signiture'];
                    
                }
                if (isset($data['inspector_comments'])) {
                    $inspector_comments = $data['inspector_comments'];
                }
                
                if (isset($data['manager_signiture'])) {
                    $manager_signiture = $data['manager_signiture'];
                }
                
                
                //for followup task
                
                $followUp = array();
                
                
                $inspectionData = $this->Sql_model->get_table_colums('tasks', '*', ' WHERE id=' . $task_id . '', true);
                $checklistConfiguration =$this->Sql_model->get_table_colums('checklist_configurations', '*', ' WHERE checklist_id=' . $inspectionData["list_id"] . '', true);
                
                if(isset($checklistConfiguration["push_violation"]) && $checklistConfiguration["push_violation"] == 0)
                {
                    $syncVMSFlag = false;
                }
                // $inspector_earned_points = $total_points['points_for_inspector'];
                //$company_earned_points = $total_points['points_for_company'];
                $violation_flag = false;
                $auditor_id = "";
                $is_audit = "";
                if (isset($data['audit_id']) && $data['audit_id'] != "" && $data['audit_id'] > 0) {
                    $auditor_id = $data['audit_id'];
                }
                
                if (isset($data['is_audit']) && $data['is_audit'] == "yes") {
                    //$this->Sql_model->deleteRecord('results', array('task_id'=>$task_id));
                    //$this->Sql_model->deleteRecord('violation_history', array('task_id'=>$task_id));
                    //$this->Sql_model->deleteRecord('warnings', array('task_id'=>$task_id));
                    $is_audit = "yes";
                }
                
                
                // save Makani
                
                if ($makani_no != "") {
                    $makaniData = $this->Sql_model->get_table_colums("makani", "id", " WHERE makani_no='" . $makani_no . "'  AND companyID=" . $company_id . "", true);
                    if (!isset($makaniData["id"])) {
                        $this->Sql_model->insertRecord("makani", array("makani_no" => $makani_no, "companyID" => $company_id));
                    }
                }
                
                $taskIDForDST = $task_id;
                
                
                foreach ($servey_questions as $question) {
                    
                    
                    
                    //$question['question_id']
                    $questionRecord = $this->Sql_model->get_table_colums("results", "id", " WHERE question_id = " . $question["question_id"] . " AND task_id = " . $task_id . "", true);
                    
                    if (!isset($questionRecord['id'])) {
                        $violation_id = 0;
                        $media = "";
                        $request_to_attend = "";
                        $request_date = "";
                        $warning = "";
                        $date_to_come = "";
                        
                        
                        $violation_code = $this->Sql_model->get_table_colums('question_extra_option', 'violation_id, value', ' WHERE id=' . $question['extra_option_id'] . '', true);
                        
                        
                        
                        
                        if (isset($violation_code['violation_id']) &&  $violation_code['violation_id'] != "" && $violation_code['violation_id'] > 0) {
                            $company_earned_points = 0;
                            $violation_id = $violation_code['violation_id'];
                            $CC_Email_Violations[]= $violation_id;
                            
                            $violation_flag = true;
                        }
                        if (isset($question['media']) && $question['media'] != "") {
                            $media = explode(',', $question['media']);
                        }
                        
                        if (isset($question['date']) && $question['date'] != "") {
                            $request_to_attend = $question['date'];
                        }
                        
                        if ($request_to_attend != "") {
                            
                            if (strpos(strtolower($request_to_attend), 'week') !== false || strpos(strtolower($request_to_attend), 'weeks') !== false || strpos(strtolower($request_to_attend), 'open') !== false) {
                                $warning = $request_to_attend;
                                $date_to_come = $request_to_attend;
                            } else {
                                $date = explode("-", $request_to_attend);
                                $request_date = $date[2] . '-' . $date[0] . '-' . $date[1];
                                $date_to_come = $request_to_attend;
                            }
                        }
                        // $extra_options = explode(',', $question['extra_option_id']);
                        $field_array = array('task_id' => $task_id, 'inspector_id' => $inspector_id, 'question_id' => $question['question_id'], 'extra_option_id' => $question['extra_option_id'], 'notes' => $question['notes'], 'violation_code' => $violation_id, 'request_date' => $date_to_come);
                        
                        
                        if (isset($question['td_amount'])) {
                            $field_array['td_amount'] = $question['td_amount'];
                        }
                        
                        
                        $result_id = $this->Sql_model->insertRecord('results', $field_array);
                        
                        if (isset($violation_id) && $violation_id != "" && $violation_id >0 )
                        {
                            $violation_history = array('violation_id' => $violation_id, 'inspector_id' => $inspector_id, 'company_id' => $inspectionData['company_id'], 'result_id' => $result_id, 'question_id' => $question['question_id'], 'task_id' => $task_id);
                            $this->Sql_model->insertRecord('violation_history', $violation_history);
                            $violationData = $this->Sql_model->get_table_colums('violations', 'id, violation_id, violation_code', ' WHERE id = ' . $violation_id . '', true);
                            
                            if ($question['notes'] != "") {
                                $file_name = time() . "_" . rand(1000, 9999999999) . ".txt";
                                $file = fopen(FILE_SERVER_PATH . $file_name, "w");
                                fwrite($file, $question['notes']);
                                fclose($file);
                                $file_media = $this->Sql_model->insertRecord("tourism_media", array("media_path" => $file_name, "media_type" => "notes"));
                                $media[] = $file_media;
                                
                            }
                            
                            /*if(is_array($media) && count($media)>0)
                             {
                             $violationData['media'] = $media;
                             }
                             $expectedViolations[]  =  $violationData;*/
                            //get violationId and offense code
                            
                            
                            //check if question has followup task
                            
                            if ($inspectionData["parent_task_id"] <= 0) {
                                $questionFollowUp = $this->Sql_model->get_table_colums("questions", "followup_period", " WHERE id = " . $question['question_id'] . " AND is_followup = 1 ", true);
                                if (is_array($questionFollowUp) && count($questionFollowUp) > 0) {
                                    $followUp[] = $questionFollowUp["followup_period"];
                                }
                                
                            }
                            
                        } else if (isset($CategoryCheckListData["is_dst_category"]) && $CategoryCheckListData["is_dst_category"] != "" && $CategoryCheckListData["is_dst_category"] == 1 && isset($violation_code["value"]) && $violation_code["value"] != "" && strtolower($violation_code["value"]) == "unmet") {
                            
                            $violation_history = array('inspector_id' => $inspector_id, 'company_id' => $inspectionData['company_id'], 'result_id' => $result_id, 'question_id' => $question['question_id'], 'task_id' => $task_id);
                            $this->Sql_model->insertRecord('violation_history', $violation_history);
                            
                            if ($question['notes'] != "") {
                                $file_name = time() . "_" . rand(1000, 9999999999) . ".txt";
                                $file = fopen(FILE_SERVER_PATH . $file_name, "w");
                                fwrite($file, $question['notes']);
                                fclose($file);
                                $file_media = $this->Sql_model->insertRecord("tourism_media", array("media_path" => $file_name, "media_type" => "notes"));
                                $media[] = $file_media;
                                
                            }
                            
                        }
                        
                        if ($request_date != "") {
                            $request_array = array('company_id' => $inspectionData['company_id'], 'attend_date' => $request_date, 'task_id' => $task_id, 'list_id' => $inspectionData['list_id'], 'inspector_id' => $inspector_id, 'request_status' => 'approved');
                            $this->Sql_model->insertRecord('request_to_attent', $request_array);
                        }
                        
                        
                        if ($warning != "") {
                            $warning_array = array('company_id' => $inspectionData['company_id'], 'warning_duration' => $warning, 'task_id' => $task_id, 'list_id' => $inspectionData['list_id'], 'inspector_id' => $inspector_id, 'question_id' => $question['question_id'], 'result_id' => $result_id);
                            $this->Sql_model->insertRecord('warnings', $warning_array);
                            $violation_flag = true;
                        }
                        if (is_array($media) && count($media) > 0) {
                            foreach ($media as $media_id) {
                                $this->Sql_model->insertRecord('user_uploaded_media', array('media_id' => $media_id, 'result_id' => $result_id));
                            }
                        }
                        
                        
                    } else {
                        
                        if(isset($inspectionData["hh_is_reviewed"]) && strtolower($inspectionData["hh_is_reviewed"]) == "yes")
                        {
                            $violation_id = 0;
                            $media  = "";
                            $result_id = "";
                            $questionRecordData = $this->Sql_model->get_table_colums("results", "id", " WHERE question_id = " . $question["question_id"] . " AND task_id = " . $task_id . "", true);
                            if(isset($questionRecordData["id"]) && $questionRecordData["id"] > 0)
                            {
                                
                                $result_id = $questionRecordData["id"];
                                $violation_code = $this->Sql_model->get_table_colums('question_extra_option', 'violation_id, value', ' WHERE id=' . $question['extra_option_id'] . '', true);
                                
                                if (isset($violation_code['violation_id']) &&  $violation_code['violation_id'] != "" && $violation_code['violation_id'] > 0) {
                                    $company_earned_points = 0;
                                    $violation_id = $violation_code['violation_id'];
                                    $CC_Email_Violations[]= $violation_id;
                                    
                                    $violation_flag = true;
                                }
                                
                                
                            }
                            
                            if (isset($question['media']) && $question['media'] != "") {
                                $media = explode(',', $question['media']);
                            }
                            
                            $field_array = array('task_id' => $task_id, 'inspector_id' => $inspector_id, 'question_id' => $question['question_id'], 'extra_option_id' => $question['extra_option_id'], 'notes' => $question['notes'], 'violation_code' => $violation_id);
                            
                            
                            if (isset($question['td_amount'])) {
                                $field_array['td_amount'] = $question['td_amount'];
                            }
                            
                            $this->Sql_model->updateRecord('results', $field_array, array("id"=>$result_id));
                            
                            
                            if (isset($violation_id) && $violation_id != "" && $violation_id >0 )
                            {
                                $violation_history_data =  $this->Sql_model->get_table_colums('violation_history', 'id', ' WHERE result_id = ' . $result_id . '', true);
                                $violation_history = array('violation_id' => $violation_id, 'inspector_id' => $inspector_id, 'company_id' => $inspectionData['company_id'], 'result_id' => $result_id, 'question_id' => $question['question_id'], 'task_id' => $task_id);
                                
                                if(isset($violation_history_data["id"]) && $violation_history_data["id"] > 0)
                                {
                                    $this->Sql_model->updateRecord('violation_history', $violation_history, array("id"=>$violation_history_data["id"]));
                                }else
                                {
                                    $this->Sql_model->insertRecord('violation_history', $violation_history);
                                    
                                }
                                
                                
                                
                                if ($question['notes'] != "") {
                                    $file_name = time() . "_" . rand(1000, 9999999999) . ".txt";
                                    $file = fopen(FILE_SERVER_PATH . $file_name, "w");
                                    fwrite($file, $question['notes']);
                                    fclose($file);
                                    $file_media = $this->Sql_model->insertRecord("tourism_media", array("media_path" => $file_name, "media_type" => "notes"));
                                    $media[] = $file_media;
                                    
                                }
                                
                                
                                
                                
                                //check if question has followup task
                                
                                if ($inspectionData["parent_task_id"] <= 0) {
                                    $questionFollowUp = $this->Sql_model->get_table_colums("questions", "followup_period", " WHERE id = " . $question['question_id'] . " AND is_followup = 1 ", true);
                                    if (is_array($questionFollowUp) && count($questionFollowUp) > 0) {
                                        $followUp[] = $questionFollowUp["followup_period"];
                                    }
                                    
                                }
                                
                            }else{
                                $this->Sql_model->deleteRecord('violation_history', array('result_id' => $result_id, "task_id"=>$task_id));
                                
                            }
                            
                            if (is_array($media) && count($media) > 0) {
                                foreach ($media as $media_id) {
                                    $this->Sql_model->insertRecord('user_uploaded_media', array('media_id' => $media_id, 'result_id' => $result_id));
                                }
                            }
                            
                            
                            
                        }
                        
                        $violation_code = $this->Sql_model->get_table_colums('question_extra_option', 'violation_id', ' WHERE id=' . $question['extra_option_id'] . '', true);
                        if ($violation_code['violation_id'] != "" && $violation_code['violation_id'] > 0) {
                            if ($inspectionData["parent_task_id"] <= 0) {
                                $questionFollowUp = $this->Sql_model->get_table_colums("questions", "followup_period", " WHERE id = " . $question['question_id'] . " AND is_followup = 1 ", true);
                                if (is_array($questionFollowUp) && count($questionFollowUp) > 0) {
                                    $followUp[] = $questionFollowUp["followup_period"];
                                }
                                
                            }
                            
                        }
                        
                        
                    }
                    
                    
                }
                
                
                
                $status = 'completed';
                $is_waiting_for_audit = 0;
                
                
                //check if inspection is co-inspection
                
                if ($inspectionData["inspection_type"] == "co-inspection") {
                    $totalTaskInspectors = $this->Sql_model->countRecord('task_inspectors', 'id', " WHERE taskID =" . $task_id . "");
                    $totalDoneInspectors = $this->Sql_model->countRecord('inspection_notes', 'id', " WHERE taskID =" . $task_id . "");
                    
                    if ($totalTaskInspectors > ($totalDoneInspectors + 1)) {
                        $status = "notstarted";
                        $is_waiting_for_audit = 1;
                    }
                    
                    
                }
                
                
                $company = $this->Sql_model->get_table_colums("companies", "id, license_info , sync_with_vms, company_name, company_name_arabic", " WHERE id= " . $company_id . "", true);
                
                
                $company_fields = array('pro_name' => $pro_name, 'pro_email' => $pro_email, 'pro_contact_no' => $pro_contact_no, 'contact_provider_name' => $contact_provider_name);
                if ($contact_provided_by > 0) {
                    $company_fields["contact_provided_by"] = $contact_provided_by;
                }
                
                if (isset($extraEmails) && $extraEmails != "") {
                    $company_fields["extra_email"] = $extraEmails;
                }
                
                if ($contact_designation > 0) {
                    $company_fields["contact_designation"] = $contact_designation;
                }
                
                //'contact_provided_by'=>$contact_provided_by
                //'contact_designation'=>$contact_designation,
                
                if ($company_lat != "" && $company_long != "" && $company_lat > 0 && $company_long > 0) {
                    $company_fields["latitude"] = $company_lat;
                    $company_fields["longitude"] = $company_long;
                }
                
                //'completed_date'=>date('Y-m-d H:i:s', $completed_datetime),
                //only push completed date time it is first time
                $task_fields = array('task_status' => $status, 'task_duration' => $task_duration, "manager_signiture" => $manager_signiture, "waiting_for_audit" => $is_waiting_for_audit, "offline_identifier" => $offline_identifier);
                
                if($complaint_closer_id!= "" && is_numeric($complaint_closer_id) && $complaint_closer_id > 0)
                {
                    $task_fields["complaint_note_id"] =  $complaint_closer_id;
                }
                
                if($dnrd_id > 0)
                {
                    $task_fields["dnrd_id"] = $dnrd_id;
                    $task_fields["dnrd_notes"] = $dnrd_notes;
                }
                
                if ($inspectionData["inspection_type"] == "single-task") {
                    $task_fields["completed_date"] = date('Y-m-d H:i:s', $completed_datetime);
                } else if ($inspectionData["inspection_type"] == "co-inspection" && ($inspectionData["completed_date"] == "" || $inspectionData["completed_date"] == NULL)) {
                    $task_fields["completed_date"] = date('Y-m-d H:i:s', $completed_datetime);
                }
                
                if (isset($externalNotes) && $externalNotes != "") {
                    $task_fields["externalNotes"] = $externalNotes;
                }
                
                $onWayData = $this->Sql_model->get_table_colums('inspector_current_task', '*', " WHERE inspectorID = " . $inspector_id . " AND taskID = " . $task_id . "", true);
                
                $InspectionNotes = array("taskID" => $task_id, "inspectorID" => $inspector_id, "taskNotes" => $inspector_comments, "taskDuration" => $task_duration, "startDateTime" => date("Y-m-d H:i:s", ($completed_datetime - $task_duration)), "completedDateTime" => date("Y-m-d H:i:s", $completed_datetime));
                if ($inspector_signiture != "") {
                    $InspectionNotes["inspectorSigniture"] = $inspector_signiture;
                }
                
                if (is_array($onWayData) && count($onWayData) > 0 && $onWayData["onWayTimestamp"] > 0) {
                    
                    $taskRecordForPool = $this->Sql_model->get_table_colums('tasks', 'is_pool_task', " WHERE id = " . $task_id . "", true);
                    if (isset($taskRecordForPool["is_pool_task"]) && $taskRecordForPool["is_pool_task"] == 1) {
                        
                        $grabRecord = $this->Sql_model->get_table_colums('task_inspectors', '*', " WHERE inspectorID = " . $inspector_id . " AND taskID = " . $task_id . "", true);
                        
                        if (isset($grabRecord["grab_time"]) && $grabRecord["grab_time"] > 0) {
                            if ($onWayData["onWayTimestamp"] == 0) {
                                $totalGrabTime = time() - $grabRecord["grab_time"];
                            } elsE {
                                $totalGrabTime = $onWayData["onWayTimestamp"] - $grabRecord["grab_time"];
                            }
                            
                            $this->Sql_model->updateRecord("task_inspectors", array("grab_time" => $totalGrabTime), array("id" => $grabRecord["id"]));
                        }
                        
                    }
                    
                    
                    $start_date = new DateTime(date("Y-m-d H:i:s", ($completed_datetime - $task_duration)));
                    $on_way_duration = $start_date->diff(new DateTime(date('Y-m-d H:i:s', $onWayData["onWayTimestamp"])));
                    
                    $InspectionNotes["onWayDuration"] = $on_way_duration->h . ":" . $on_way_duration->i . ":" . $on_way_duration->s;
                    $this->Sql_model->updateRecord("inspector_current_task", array("onWayTimestamp" => 0, "taskID" => 0), array("id" => $onWayData["id"]));
                }
                
                
                
                /*
                 * Add inspection record in VMS if there is violation
                 * **/
                
                
                if ($status == 'completed' && isset($CategoryCheckListData["is_dst_category"]) && $CategoryCheckListData["is_dst_category"] == 1)
                {
                    //2022-10-14 - individual complaint cr
                    //check if complaint task then send notification to complaint creator
                    
                    $taskData =  $this->Sql_model->get_table_colums("tasks", "id, complaintId , record_id, record_type", " WHERE id = ".$task_id."", true);
                    
                    if(isset($taskData["complaintId"]) && $taskData["complaintId"] !="" && is_numeric($taskData["complaintId"]) && $taskData["complaintId"] > 0)
                    {
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => "Inspection Completed"), array('id' => $taskData["complaintId"]));
                        
                        $complaintData = $this->User_model->getComplaintDetailsById($taskData["complaintId"]);
                        if(isset($complaintData) && isset($complaintData["id"]) && $complaintData["id"]!="")
                        {
                            $complaint_not_msg = "";
                            $complaint_not_arb = "";
                            if($complaintData["referenceType"] != "Individual")
                            {
                                $complaint_not_msg = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Inspection Completed";
                                $complaint_not_arb = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Inspection Completed";
                            }else{
                                $complaint_not_msg = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Inspection Completed";
                                $complaint_not_arb = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Inspection Completed";
                            }
                            
                            $this->Sql_model->insertRecord('complaint_notifications', array('message' =>$complaint_not_msg, "message_arb"=> $complaint_not_arb, "complaintId"=>$taskData["complaintId"], "is_read"=>0));
                            
                        }
                        
                        
                    }
                    
                    $dstExpectedViolations = $this->User_model->getTaskViolationHistory($task_id);
                    
                    
                    if(isset($dstExpectedViolations) && is_array($dstExpectedViolations) && count($dstExpectedViolations) > 0)
                    {
                        $DstFollowUpDays = $this->Sql_model->get_table_colums('checklist_configurations', 'id, followup_days', " WHERE checklist_id = ".$inspectionData["list_id"]."", true);
                        
                        if(isset($DstFollowUpDays["followup_days"]) && $DstFollowUpDays["followup_days"]!="" && is_numeric($DstFollowUpDays["followup_days"]) )
                        {
                            $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Follow up'", true);
                            $dst_date = date('Y-m-d H:00', strtotime("+" . $DstFollowUpDays["followup_days"] . " days"));
                            $dst_due_date = date('Y-m-d H:00', strtotime($dst_date) + 3600);
                            
                            
                            $taskFields = array('company_id' => $inspectionData["company_id"], 'list_id' => $inspectionData["list_id"],
                                'due_date' => $dst_due_date, 'start_date_time' => $dst_date, 'priority' => 3, 'created_by' => 'admin', 'started_time' => $dst_date, 'task_status' => 'notstarted',
                                "inspection_type" => "single-task", "parent_task_id" => $task_id, "inspection_type_id" => $taskType["id"], "group_id" => $groupID, "selected_classification"=>$inspectionData["selected_classification"]
                            );
                            
                            $taskInspectorsForDSt = $this->Sql_model->get_table_colums('task_inspectors', 'inspectorID', " WHERE taskID = ".$task_id."");
                            
                            
                            if(isset($taskInspectorsForDSt) && is_array($taskInspectorsForDSt) && count($taskInspectorsForDSt) > 0)
                            {
                                if(count($taskInspectorsForDSt) > 1)
                                {
                                    $taskFields["inspection_type"]= "co-inspection";
                                }
                                
                            }
                            
                            
                            $DstFollowUpTaskID = $this->Sql_model->insertRecord('tasks', $taskFields);
                            
                            
                            
                            if(isset($DstFollowUpTaskID) && $DstFollowUpTaskID!="" && is_numeric($DstFollowUpTaskID))
                            {
                                if(isset($taskInspectorsForDSt) && is_array($taskInspectorsForDSt) && count($taskInspectorsForDSt) > 0)
                                {
                                    foreach ($taskInspectorsForDSt as $dstInspector)
                                    {
                                        $this->Sql_model->insertRecord('task_inspectors',array("taskID"=>$DstFollowUpTaskID, "inspectorID"=>$dstInspector["inspectorID"]));
                                    }
                                }
                                
                                $dstQuestionListing = $this->Sql_model->get_table_colums('dst_task_questions', 'question_id', " WHERE task_id = ".$task_id."");
                                
                                if(isset($dstQuestionListing) && is_array($dstQuestionListing) && count($dstQuestionListing) > 0)
                                {
                                    foreach ($dstQuestionListing as $dstQuestion)
                                    {
                                        $this->Sql_model->insertRecord('dst_task_questions', array("task_id"=>$DstFollowUpTaskID, "question_id"=>$dstQuestion["question_id"]));
                                    }
                                }
                            }
                        }
                    }
                }
                else  if ($status == 'completed') {
                    
                    $taskData =  $this->Sql_model->get_table_colums("tasks", "id, complaintId, record_id, record_type", " WHERE id = ".$task_id."", true);
                    
                    
                    if(isset($taskData["complaintId"]) && $taskData["complaintId"] !="" && is_numeric($taskData["complaintId"]) && $taskData["complaintId"] > 0)
                    {
                        $complaintId  = $taskData["complaintId"];
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => "Inspection Completed"), array('id' => $complaintId));
                        
                        $slaLastData = $this->Sql_model->get_table_colums('complaint_sla', " top 1  id ", " WHERE complaintId = ".$complaintId."  order by id desc", true);
                        
                        if(isset($slaLastData["id"]) && $slaLastData["id"]!= "" && $slaLastData["id"] > 0)
                        {
                            $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('id' =>$slaLastData["id"] ));
                        }
                        
                        $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", time()),  "complaintId"=>$complaintId ));
                        
                        //$this->Sql_model->insertRecord('complaint_sla', array('status' => 'Under Inspection', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                        
                        
                        /*  $lastSAL = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND close_datetime IS NULL", true);
                        
                        if(isset($lastSAL["id"]) && $lastSAL["id"]!= "" && $lastSAL["id"] > 0)
                        {
                        $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('id' => $lastSAL["id"], "complaintId"=>$complaintId));
                        
                        } */
                        
                        
                        /*  $isSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Inspection Completed'", true);
                        
                        if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                        {
                        $this->Sql_model->updateRecord('complaint_sla',array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", $start_datetime),  'close_datetime' => date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ), array("id"=>$isSlaPresent["id"]));
                        
                        }else{
                        $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", $start_datetime), 'close_datetime' => date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                        
                        } */
                        
                        $complaintData = $this->User_model->getComplaintDetailsById($complaintId);
                        if(isset($complaintData) && isset($complaintData["id"]) && $complaintData["id"]!="")
                        {
                            $complaint_not_msg = "";
                            $complaint_not_arb = "";
                            if($complaintData["referenceType"] != "Individual")
                            {
                                $complaint_not_msg = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Inspection Completed";
                                $complaint_not_arb = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Inspection Completed";
                            }else{
                                $complaint_not_msg = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Inspection Completed";
                                $complaint_not_arb = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Inspection Completed";
                            }
                            
                            $this->Sql_model->insertRecord('complaint_notifications', array('message' =>$complaint_not_msg, "message_arb"=> $complaint_not_arb, "complaintId"=>$complaintId, "is_read"=>0));
                            
                        }
                        
                    }else if(isset($taskData["record_id"]) && $taskData["record_id"]!= "" && is_numeric($taskData["record_id"]) && $taskData["record_id"] > 0)
                    {
                        
                        if($taskData["record_type"] ==  "classification_unit")
                        {
                            $this->Sql_model->updateRecord('hh_classification', array('status' => "Inspection Completed"), array('id' => $taskData["record_id"]));
                        }else{
                            $this->Sql_model->updateRecord('hh_operator_registration', array('status' => "Inspection Completed"), array('id' => $taskData["record_id"]));
                        }
                        
                    }
                    
                    
                    
                    if ($company["sync_with_vms"] == 1) {
                        
                        /*
                         * 2017-02-06
                         * update HH Inspection Status in Epermit System
                         * */
                        
                        
                        $hh_packageTask = $this->Sql_model->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=" . $task_id . "", true);
                        if (is_array($hh_packageTask) && count($hh_packageTask) > 0 && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"] != "") {
                            $this->Epermit_model->UpdateHHUnitInspection($task_id);
                        }
                        
                        /*
                         * 2023-10-09
                         * update for Timeshare Task
                         * */
                        
                        $timeshareTask = $this->Admin_model->getDetailsIfTaskIsTimeshareTask($task_id);
                        
                        
                        
                        if(is_array($timeshareTask) && isset($timeshareTask["permit_ID"])
                            &&  $timeshareTask["permit_ID"]!= "" && isset($timeshareTask["list_title"])
                            && strtolower($timeshareTask["list_title"]) == "timeshare")
                        {
                            
                            $this->Epermit_model->UpdateTimeshareUnitInspection($task_id);
                            
                        }
                        
                        $hhClassificationUnit =  $this->Sql_model->get_table_colums("tasks", "id, complaintId, record_id, record_type", " WHERE id = ".$task_id."", true);
                        
                        
                        
                        if(isset($hhClassificationUnit["record_id"]) && $hhClassificationUnit["record_id"]!= "" && is_numeric($hhClassificationUnit["record_id"]) && $hhClassificationUnit["record_id"] > 0)
                        {
                            if($hhClassificationUnit["record_type"] ==  "classification_unit")
                            {
                                // $this->Epermit_model->UpdateHHClassificationUnit($task_id, $inspector_id, $inspector_comments);
                            }else{
                                // $this->Epermit_model->HHChangeOperatorReg($task_id, $inspector_id, $inspector_comments);
                            }
                        }
                        
                        /**.......*/
                        
                        $taskData = $this->User_model->getTaskDetailByID($task_id);
                        $expectedViolations = $this->User_model->getTaskViolationHistory($task_id);
                        $inspectorData = $this->Sql_model->get_table_colums("inspectors", " employee_id , first_name", " WHERE id = " . $inspector_id . "", true);
                        
                        if (is_array($expectedViolations) && count($expectedViolations) > 0) {
                            //commit vms untill vms add new add inspection functionality
                            $activityCode = 5510002;
                            $activityName = "Guest House";
                            $activityNameArb = "نزَل";
                            
                            if (isset($taskData["activity_codes"][0]["activity_code"])) {
                                $activityCode = $taskData["activity_codes"][0]["activity_code"];
                                $activityName = $taskData["activity_codes"][0]["activity_name"];
                                $activityNameArb = $taskData["activity_codes"][0]["activity_name_arabic"];
                            }
                            
                            $vmsFields = array("InspectionRefNumber" => $task_id, "LicenseNumber" => $taskData["license_info"], "EmployeeID" => $inspectorData["employee_id"], "InspectionTypeID" => $taskData["ins_type_id"], "InspectorName" => $inspectorData["first_name"], "EstablishmentName" => $taskData["company_name"],
                                "EstablishmentName_Arb" => $taskData["company_name_arabic"], "ActivityCode" => $activityCode, "Activity" => $activityName,
                                "Activity_Arb" => $activityNameArb, "InspectionDate" => date("Y-m-d H:i:s", time()), "alternativeNumber" =>$taskData["alternativeNumber"], 
                                "vioaltionData" => $expectedViolations, "Comment" => $externalNotes, "establishment_type"=>$taskData["establishment_type"]);
                            
                            
                            $vmsResponse = array();
                            
                            if($syncVMSFlag  == true)
                            {
                                if ($inspectionData["inspection_type"] == "co-inspection" ) {
                                    $vmsResponse = $this->Vms_model->InsertCoInspectionDetails($vmsFields);
                                } else {
                                    $vmsResponse = $this->Vms_model->InsertInspectionDetails($vmsFields);
                                }
                            }
                            
                            
                            if (isset($vmsResponse["response"]) && $vmsResponse["response"] == "success") {
                                if ($inspectionData["inspection_type"] != "co-inspection") {
                                    $task_fields["establishment_violation_id"] = $vmsResponse["EstablishmentViolationId"];
                                }
                                
                                $expectedViolations["EstablishmentViolationId"] = $vmsResponse["EstablishmentViolationId"];
                                $expectedViolations["TotalAmount"] = $vmsResponse["TotalAmount"];
                                $expectedViolations["Violations"] = $vmsResponse["Violations"];
                                $expectedViolations["referenceID"] = $task_id;
                                $expectedViolations["InspectionType"] = $inspectionData["inspection_type"];
                                
                                //save total amount coming from VMS
                                $task_fields["TotalAmount"] = $vmsResponse["TotalAmount"];
                                
                            } else if (isset($vmsResponse["error_no"])) {
                                if ($inspectionData["inspection_type"] != "co-inspection") {
                                    $task_fields["error_code"] = $vmsResponse["error_no"];
                                    $task_fields["error_description"] = $vmsResponse["description"];
                                }
                                
                            }
                            
                        }
                    }
                    
                    
                    //create followup tasks if task is completed and have followup options enable
                    if ($inspectionData["parent_task_id"] <= 0) {
                        
                        if (is_array($followUp) && count($followUp) > 0) {
                            $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Follow Up – Regular'", true);
                            $followupTaskCounter = array_unique($followUp, SORT_NUMERIC);
                            foreach ($followupTaskCounter as $days) {
                                
                                $date = date('Y-m-d H:00', strtotime("+" . $days . " days"));
                                $due_date = date('Y-m-d H:00', strtotime($date) + 3600);
                                
                                $taskFields = array('company_id' => $inspectionData["company_id"], 'list_id' => $inspectionData["list_id"],
                                    'due_date' => $due_date, 'start_date_time' => $date, 'priority' => 3, 'created_by' => 'admin', 'started_time' => $date, 'task_status' => 'notstarted',
                                    "inspection_type" => "single-task", "parent_task_id" => $task_id, "inspection_type_id" => $taskType["id"], "group_id" => $groupID
                                );
                                
                                /* if($inspector_id!=""){
                                 $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspector_id."", true);
                                 
                                 if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                                 $taskFields["group_id"] = $inspectorGroupData["group_id"];
                                 }
                                 }*/
                                
                                
                                $this->Sql_model->insertRecord('tasks', $taskFields);
                                
                            }
                            
                            
                        }
                    }
                    
                    
                    
                    //sub venue
                    if (isset($subVenueID) && $subVenueID != "") {
                        $subVenueData = $this->Sql_model->get_table_colums("subvenues", "subVenue, establishmentID", " WHERE id = " . $subVenueID . "", true);
                        
                        $subVenueField = array("licenseNo" => $company["license_info"], "companyID" => $company["id"], "subVenue" => $subVenueData["subVenue"]);
                        $request = json_encode(array("SubVenues" => $subVenueField, "Type" => "SubVenue"));
                        $this->Sql_model->insertRecord("epermit_queue", array("request" => $request));
                        
                    }
                    
                    
                }
                    
                    $task_fields["list_id"] = $list_id;
                    $this->Sql_model->updateRecord('tasks', $task_fields, array('id' => $task_id));
                    $this->Sql_model->updateRecord('companies', $company_fields, array('id' => $company_id));
                    //$this->Sql_model->insertRecord('inspection_notes',$InspectionNotes);
                    
                    $inspectionNotesData = $this->Sql_model->get_table_colums("inspection_notes", "id", " WHERE taskID=" . $task_id . " AND inspectorID=" . $inspector_id . "", true);
                    
                    
                    if (isset($inspectionNotesData["id"]) && $inspectionNotesData["id"] != "") {
                        $this->Sql_model->updateRecord('inspection_notes', $InspectionNotes, array("id" => $inspectionNotesData["id"]));
                    } else {
                        $this->Sql_model->insertRecord('inspection_notes', $InspectionNotes);
                    }
                    
                    $this->_data["response"] = "success";
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory parameters are missing";
            }
            
            
            $this->output($this->_data);
            
            
            
            
            if (isset($CategoryCheckListData["is_dst_category"]) && $CategoryCheckListData["is_dst_category"] == 1 && $status == "completed" && isset($taskIDForDST) && $taskIDForDST != "" && isset($companyIDForDST) && $companyIDForDST != "")
            {
                
                $designationArb = array("1" => "مدير", "2" => "مالك", "3" => "ضابط علاقات عامة", "4" => "أمين", "5" => "آخر");
                
                
                $email = "";
                $company_data = $this->Sql_model->get_table_colums("companies", " id, pro_name,pro_email , contact_designation, contact_provider_name, email_address, company_name, company_name_arabic,	license_info,address, phone_no  ", " WHERE id = " . $companyIDForDST . "", true);
                
                if (isset($proEmailForDST) && $proEmailForDST != "") {
                    $email = $proEmailForDST;
                } else if ($company_data["email_address"]) {
                    $email = $company_data["email_address"];
                }
                
                $DST_ViolationData = $this->User_model->getTaskUnmetHistory($taskIDForDST);
                
                $selected_template_for_dst_email = "dst_inspection_email_template";
                if(isset($DST_ViolationData) && is_array($DST_ViolationData) && count($DST_ViolationData) > 0)
                {
                    $selected_template_for_dst_email = "dst_unmet_inspection_email_template";
                    $this->_data["workingDays"]= $this->User_model->getDSTFollowUpDays();
                    
                    // send sms
                    
                    if($smsContactNumber!= "")
                    {
                        if(SMS_STATUS == "active")
                        {
                            $estSms  = $this->Sql_model->get_table_colums("general_setting", "setting_value", " WHERE setting_key='EST_SMS'", true);
                            $message  = (isset($estSms["setting_value"]) && $estSms["setting_value"]!="")?$estSms["setting_value"]:"";
                            if($message!= "")
                            {
                                $smsLicense = (isset($company_data["license_info"]) && $company_data["license_info"]!= "")? $company_data["license_info"]: "None";
                                $message =  str_replace("##LicenseNumber##", $smsLicense,$message );
                                $message =  str_replace("##ReferenceNumber##", $task_id,$message );
                                
                                $this->Freezone_model->sendSms($smsContactNumber, $message);
                            }
                           
                        }
                        
                    }
                    
                    
                }
                
                
                $this->_data["company_data"] = $company_data;
                $this->_data["inspector_data"] = $this->Sql_model->get_table_colums("inspectors", " id, first_name", " WHERE id = " . $inspectorIdForDST . "", true);
                $this->_data["expected_violations"] = $DST_ViolationData;
                $this->_data["site_url"] = SITE_URL;
                $this->_data["contact_provider_name"] = $company_data["pro_name"];
                $this->_data["contact_provider_designation"] = $designationArb[$company_data["contact_designation"]];
                $this->_data["contact_no"] = $company_data["contact_provider_name"];
                $this->_data["externalNotes"] = $externalNotesForDST;
                
                $additionalNotes =  $this->Sql_model->get_table_colums("tasks", "id, additional_notes ", " WHERE id = ".$taskIDForDST."", true);
                $this->_data["additional_notes"] = (isset($additionalNotes["additional_notes"]) && $additionalNotes["additional_notes"]!= "")? $additionalNotes["additional_notes"]:"";
                
                
                
                $taskEmailTime = $this->Sql_model->get_table_colums("tasks", "completed_date", " WHERE id=" . $taskIDForDST . "", true);
                $this->_data["emailDateTime"] = time();
                
                if (isset($taskEmailTime["completed_date"]) && $taskEmailTime["completed_date"] != "") {
                    $this->_data["emailDateTime"] = $taskEmailTime["completed_date"];
                }
                
                
                $this->load->library('email');
                
                $this->_data["taskID"] = $taskIDForDST;
                $subject = "Inspection Result for the DST Sustainability Requirements ".date("d/m/Y", strtotime($this->_data["emailDateTime"]) );
                $message = $this->load->view($selected_template_for_dst_email, $this->_data, TRUE);
                
                
                file_put_contents(FILE_SERVER_PATH . $taskIDForDST . ".html", $message);
                
                //check if email flag os on then send email
                if($sendEmailFlag)
                {
                    if (isset($email) && $email != "") {
                        if (isset($extraEmails) && $extraEmails != "") {
                            $email .= "," . $extraEmails;
                        }
                        $result = $this->email
                        ->from(FROM_EMAIL)
                        ->to($email)
                        ->subject($subject)
                        ->message($message)
                        ->send();
                        
                        if ($result) {
                            $this->Sql_model->insertRecord("sent_emails_record", array("taskID" => $taskIDForDST, "emailStatus" => 1));
                        } else {
                            $this->Sql_model->insertRecord("sent_emails_record", array("taskID" => $taskIDForDST, "emailStatus" => 0));
                        }
                        
                        
                    }
                }
                
            } else if (isset($expectedViolations) && is_array($expectedViolations) && count($expectedViolations) > 0 )
            {
                
                
                $designationEng = array("1" => "Manager", "2" => "Owner", "3" => "PRO", "4" => "Secretary", "5" => "Others");
                $designationArb = array("1" => "مدير", "2" => "مالك", "3" => "ضابط علاقات عامة", "4" => "أمين", "5" => "آخر");
                
                
                $email = "";
                $company_data = $this->Sql_model->get_table_colums("companies", " id, pro_email,email_address, company_name, company_name_arabic,	license_info,address, phone_no  ", " WHERE id = " . $company_id . "", true);
                
                if ($pro_email != "") {
                    $email = $pro_email;
                } else if ($company_data["email_address"]) {
                    $email = $company_data["email_address"];
                }
                
                
                $resultTDAmount = array();
                
                $ViolationOffenseCodeFromVMS = array();
                
                if (isset($expectedViolations['Violations'])) {
                    
                    if (isset($expectedViolations['Violations']['Violation']->OriginalAmount)) {
                        $OriginalAmount = floatval((string)$expectedViolations['Violations']['Violation']->OriginalAmount);
                        $resultTDAmount[(string)$expectedViolations['Violations']['Violation']->ViolationId] = ($OriginalAmount > 0) ? $OriginalAmount : 0;
                    } else {
                        
                        foreach ($expectedViolations['Violations']['Violation'] as $key => $violation) {
                            
                            $OriginalAmount = floatval((string)$violation->OriginalAmount);
                            $OffenceCode = floatval((string)$violation->OffenceCode);
                            
                            $ViolationOffenseCodeFromVMS[] = array("OffenceCode"=>(string)$violation->OffenceCode,"OriginalAmount"=>(string)$violation->OriginalAmount);
                            $resultTDAmount[(string)$violation->ViolationId] = ($OriginalAmount > 0) ? $OriginalAmount : 0;
                            $violationHistioryData = $this->User_model->getViolationHistoryIDByTaskAndVioaltionID(array("taskID" => $task_id, "OffenceCode" => $OffenceCode));
                            
                            if (is_array($violationHistioryData) && isset($violationHistioryData["id"]) && $violationHistioryData["id"] != "") {
                                $this->Sql_model->updateRecord("violation_history", array("violationAmount" => $OriginalAmount), array("id" => $violationHistioryData["id"]));
                            }
                        }
                    }
                }
                $this->_data["OriginalAmount"] = $resultTDAmount;
                $this->_data["TotalAmount"] = (isset($expectedViolations['TotalAmount'])) ? floatval($expectedViolations['TotalAmount']) : 0;
                
                
                $Violations_data = $this->User_model->getTaskViolationHistory($task_id);
                
                $this->_data["company_data"] = $company_data;
                $this->_data["inspector_data"] = $this->Sql_model->get_table_colums("inspectors", " id, first_name", " WHERE id = " . $inspector_id . "", true);
                $this->_data["expected_violations"] = $Violations_data;
                $this->_data["site_url"] = SITE_URL;
                $this->_data["contact_provider_name"] = $contact_provider_name;
                $this->_data["contact_provider_designation"] = $designationArb[$contact_provided_by];
                $this->_data["contact_no"] = $pro_contact_no;
                $this->_data["externalNotes"] = $externalNotes;
                $this->_data["hh_unit_permits"] = array();
                $selected_page = "inspection_email_template";
                
                $additionalNotes =  $this->Sql_model->get_table_colums("tasks", "id, additional_notes ", " WHERE id = ".$task_id."", true);
                $this->_data["additional_notes"] = (isset($additionalNotes["additional_notes"]) && $additionalNotes["additional_notes"]!= "")? $additionalNotes["additional_notes"]:"";
                
                
                
                $hh_packageTask = $this->Sql_model->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=" . $task_id . "", true);
                if (is_array($hh_packageTask) && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"] != "") {
                    $this->_data["hh_unit_permits"] = $this->User_model->getHHViolationAndPermitsByPackageID($hh_packageTask["packageID"], $task_id);
                    $selected_page = "hh_inspection_email_template";
                }
                
                $taskEmailTime = $this->Sql_model->get_table_colums("tasks", "completed_date", " WHERE id=" . $task_id . "", true);
                $this->_data["emailDateTime"] = time();
                
                if (isset($taskEmailTime["completed_date"]) && $taskEmailTime["completed_date"] != "") {
                    $this->_data["emailDateTime"] = $taskEmailTime["completed_date"];
                }
                
                $this->load->library('email');
                
                $this->_data["taskID"] = $task_id;
                $subject = "Violation report - Dubai Tourism -  تقرير مخالفة- دائرة السياحة والتسويق التجاري";
                $message = $this->load->view($selected_page, $this->_data, TRUE);
                
                file_put_contents(FILE_SERVER_PATH . $task_id . ".html", $message);
                
                
                if($sendEmailFlag)
                {
                    if (isset($email) && $email != "") {
                        if (isset($extraEmails) && $extraEmails != "") {
                            $email .= "," . $extraEmails;
                        }
                        $result = $this->email
                        ->from(FROM_EMAIL)
                        ->to($email)
                        ->subject($subject)
                        ->message($message)
                        ->send();
                        
                        if ($result) {
                            $this->Sql_model->insertRecord("sent_emails_record", array("taskID" => $task_id, "emailStatus" => 1));
                        } else {
                            $this->Sql_model->insertRecord("sent_emails_record", array("taskID" => $task_id, "emailStatus" => 0));
                        }
                        
                        if (isset($extraEmails) && $extraEmails != "" && isset($company["id"]) && $company["id"] != "") {
                            $this->Sql_model->updateRecord("companies", array("extra_email" => $extraEmails), array("id" => $company["id"]));
                        }
                    }
                }
                
                
                
                
                
                //check if CC there is any CC violation
                if(isset($CC_Email_Violations) && is_array($CC_Email_Violations) && count($CC_Email_Violations) > 0)
                {
                    
                    $CCViolationIDs = implode(",",$CC_Email_Violations );
                    
                    if(isset($CCViolationIDs) && $CCViolationIDs!="")
                    {
                        $CCEmailsWithViolations = $this->User_model->getCCEmailListByViolationID($CCViolationIDs);
                        
                        if(isset($CCEmailsWithViolations) && is_array($CCEmailsWithViolations) && count($CCEmailsWithViolations) > 0)
                        {
                            $this->_data["ViolationOffenseCodeFromVMS"]= $ViolationOffenseCodeFromVMS;
                            
                            
                            
                            foreach ($CCEmailsWithViolations as $CCEmailsWithViolation)
                            {
                                if(isset($CCEmailsWithViolation["Email"]) && $CCEmailsWithViolation["Email"]!="")
                                {
                                    if(isset($CCEmailsWithViolation["Violations"]) && is_array($CCEmailsWithViolation["Violations"]) && count($CCEmailsWithViolation["Violations"]) > 0)
                                    {
                                        $this->_data["ViolationListing"]= $CCEmailsWithViolation["Violations"];
                                        $violationEmailBody = $this->load->view("inspection_cc_email_template", $this->_data, TRUE);
                                        
                                        file_put_contents(FILE_SERVER_PATH . $task_id."_".trim($CCEmailsWithViolation["Email"]).".html", $violationEmailBody);
                                        
                                        $result = $this->email
                                        ->from(FROM_EMAIL)
                                        ->to($CCEmailsWithViolation["Email"])
                                        ->subject($subject)
                                        ->message($violationEmailBody)
                                        ->send();
                                        
                                    }
                                }
                                
                            }
                        }
                    }
                    
                }
                
                // send sms
                
                if($smsContactNumber!= "")
                {
                    if(SMS_STATUS == "active")
                    {
                        $estSms  = $this->Sql_model->get_table_colums("general_setting", "setting_value", " WHERE setting_key='EST_SMS'", true);
                        $message  = (isset($estSms["setting_value"]) && $estSms["setting_value"]!="")?$estSms["setting_value"]:"";
                        
                        if($message!= "")
                        {
                            $smsLicense = (isset($company_data["license_info"]) && $company_data["license_info"]!= "")? $company_data["license_info"]: "None";
                            $message =  str_replace("##LicenseNumber##", $smsLicense,$message );
                            $message =  str_replace("##ReferenceNumber##", $task_id,$message );
                            
                            $this->Freezone_model->sendSms($smsContactNumber, $message);
                        }
                       
                    }
                }
                
                
                $this->Vms_model->UploadDocumentRec($expectedViolations);
            }
            
            
        }
        else {
            $this->_data["response"] = "success";
            $this->output($this->_data);
        }
    }
    
    
    function uploadOfflineMediaToVMS_get()
    {
        if ($this->input->get('task_id', true) && is_numeric($this->input->get('task_id', true))) {
            $task_id = $this->input->get('task_id', true);
            
            $taskData = $this->Sql_model->get_table_colums("tasks", "establishment_violation_id, inspection_type", " WHERE  id =  ".$task_id." ",  true);
            if($taskData["establishment_violation_id"] !="" && $taskData["establishment_violation_id"] > 0 )
            {
                
                $expectedViolations = $this->User_model->getTaskViolationHistory($task_id);
                
                if(is_array($expectedViolations) && count($expectedViolations) > 0 )
                {
                    
                    $expectedViolations["EstablishmentViolationId"] = $taskData["establishment_violation_id"];
                    $expectedViolations["referenceID"] = $task_id;
                    $expectedViolations["InspectionType"] = $taskData["inspection_type"];
                    $this->Vms_model->UploadDocumentRec($expectedViolations);
                }
                $this->_data['response'] = "success";
                
            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No violation record found";
            }
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "TaskID is required";
        }
        $this->output($this->_data);
    }
    
    function uploadOfflineMediaToVMS_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if (isset($parm["task_id"]) && $parm["task_id"]!="" && is_numeric($parm["task_id"]) ) {
            $task_id = $parm["task_id"];
            
            $taskData = $this->Sql_model->get_table_colums("tasks", "establishment_violation_id, inspection_type", " WHERE  id =  ".$task_id." ",  true);
            if($taskData["establishment_violation_id"] !="" && $taskData["establishment_violation_id"] > 0 )
            {
                
                $expectedViolations = $this->User_model->getTaskViolationHistory($task_id);
                
                if(is_array($expectedViolations) && count($expectedViolations) > 0 )
                {
                    
                    $expectedViolations["EstablishmentViolationId"] = $taskData["establishment_violation_id"];
                    $expectedViolations["referenceID"] = $task_id;
                    $expectedViolations["InspectionType"] = $taskData["inspection_type"];
                    $this->Vms_model->UploadDocumentRec($expectedViolations);
                }
                $this->_data['response'] = "success";
                
            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No violation record found";
            }
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "TaskID is required";
        }
        $this->output($this->_data);
    }
    
    function activeInactiveInspector_get()
    {
        if ($this->input->get('inspector_id', true) && validateUuid($this->input->get('inspector_id', true)) && $this->input->get('status', true)) {
            $latitude = "";
            $longitude = "";
            $comment = "";
            
            $inspector_id = $this->getInspectorIdByUuid($this->input->get('inspector_id', true));
            $status = $this->input->get('status', true);
            $latitude  = $this->input->get('latitude', true);
            $longitude = $this->input->get('longitude', true);
            //removed by business
            //$comment = $this->input->get('comment', true);
            
            
            $ins_fields = array('status' => ucfirst($status), 'inactive_note'=>$comment, 'latitude'=>$latitude, 'longitude'=>$longitude , 'last_location_datetime'=>date('Y-m-d H:i:s', time()));
            
            
            if ($this->Sql_model->updateRecord('inspectors', $ins_fields, array('id'=>$inspector_id))) {
                $this->_data['response'] = "success";
                $inspector_status = strtolower($status);
                $search_status = 'active';
                if ($inspector_status == "active") {
                    $search_status = 'inactive';
                }else{
                    $this->User_model->updateTaskStartedStatus($inspector_id, "on_way");
                }
                
                $previous_data = $this->User_model->get_inspector_previous_status_log($inspector_id, $search_status);
                if(is_array($previous_data) && count($previous_data)>0)
                {
                    
                    $this->Sql_model->updateRecord('inspector_log', array('time_end'=>date('Y-m-d H:i:s', time())), array('id'=>$previous_data['id']));
                }
                
                $fields = array('inspector_id'=>$inspector_id, 'time_start'=>date('Y-m-d H:i:s', time()), 'type'=>$inspector_status);
                if($latitude!="" && $longitude!="")
                {
                    $fields['latitude'] = $latitude;
                    $fields['longitude'] = $longitude;
                    $fields['reason'] = $comment;
                }
                
                
                $this->Sql_model->insertRecord('inspector_log', $fields);
                
            } else {
                $this->_data['response'] = "error";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Inspector id is  required";
        }
        $this->output($this->_data);
    }
    
    function activeInactiveInspector_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (isset($parm["inspector_id"]) && validateUuid($parm["inspector_id"]) && isset($parm["status"]) && $parm["status"]!="" && isset($parm["latitude"]) && isset($parm["longitude"])) {
            $latitude = "";
            $longitude = "";
            $comment = "";
            
            $inspector_id = $this->getInspectorIdByUuid($parm["inspector_id"]);
            $status =  $parm["status"] ;
            $latitude  =  $parm["latitude"] ;
            $longitude =  $parm["longitude"] ;
            //removed by business
            //$comment = $this->input->get('comment', true);
            
            
            $ins_fields = array('status' => ucfirst($status), 'inactive_note'=>$comment, 'latitude'=>$latitude, 'longitude'=>$longitude , 'last_location_datetime'=>date('Y-m-d H:i:s', time()));
            
            
            if ($this->Sql_model->updateRecord('inspectors', $ins_fields, array('id'=>$inspector_id))) {
                $this->_data['response'] = "success";
                $inspector_status = strtolower($status);
                $search_status = 'active';
                if ($inspector_status == "active") {
                    $search_status = 'inactive';
                }else{
                    $this->User_model->updateTaskStartedStatus($inspector_id, "on_way");
                }
                
                $previous_data = $this->User_model->get_inspector_previous_status_log($inspector_id, $search_status);
                if(is_array($previous_data) && count($previous_data)>0)
                {
                    
                    $this->Sql_model->updateRecord('inspector_log', array('time_end'=>date('Y-m-d H:i:s', time())), array('id'=>$previous_data['id']));
                }
                
                $fields = array('inspector_id'=>$inspector_id, 'time_start'=>date('Y-m-d H:i:s', time()), 'type'=>$inspector_status);
                if($latitude!="" && $longitude!="")
                {
                    $fields['latitude'] = $latitude;
                    $fields['longitude'] = $longitude;
                    $fields['reason'] = $comment;
                }
                
                
                $this->Sql_model->insertRecord('inspector_log', $fields);
                
            } else {
                $this->_data['response'] = "error";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Inspector id is  required";
        }
        $this->output($this->_data);
    }
    
    function updateCompanyInfo_get()
    {
        if ($this->input->get('company_id', true)  && is_numeric($this->input->get('company_id', true) )) {
            
            $company_id = $this->input->get('company_id', true);
            
            $field_array =  array();
            
            if($this->input->get('pro_contact_no', true))
            {
                $field_array["pro_contact_no"] = $this->input->get('pro_contact_no', true);
            }
            
            if($this->input->get('pro_name', true))
            {
                $field_array["pro_name"] = $this->input->get('pro_name', true);
            }
            
            if($this->input->get('pro_email', true))
            {
                $field_array["pro_email"] = $this->input->get('pro_email', true);
            }
            
            // $contact_designation = $data['contact_designation'];
            if($this->input->get('contact_designation', true))
            {
                $field_array["contact_designation"] = $this->input->get('contact_designation', true);
            }
            
            if($this->input->get('address_note', true))
            {
                $field_array["address_note"] = $this->input->get('address_note', true);
            }
            
            if($this->input->get('company_note', true))
            {
                $field_array["company_note"] = $this->input->get('company_note', true);
            }
            
            if($this->input->get('latitude', true) && $this->input->get('longitude', true))
            {
                $field_array["latitude"] = $this->input->get('latitude', true);
                $field_array["longitude"] = $this->input->get('longitude', true);
            }
            
            
            if(is_array($field_array) && count($field_array)>0)
            {
                if ($this->Sql_model->updateRecord('companies', $field_array, array('id'=>$company_id))) {
                    $this->_data['response'] = "success";
                } else {
                    $this->_data['response'] = "error";
                }
            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    function updateCompanyInfo_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (isset($parm["company_id"])  && is_numeric($parm["company_id"])) {
            
            $company_id = $parm["company_id"];
            
            $field_array =  array();
            
            if(isset($parm["pro_contact_no"]) )
            {
                $field_array["pro_contact_no"] = $parm["pro_contact_no"];
            }
            
            if( isset($parm["pro_name"]))
            {
                $field_array["pro_name"] = $parm["pro_name"];
            }
            
            if(isset($parm["pro_email"]))
            {
                $field_array["pro_email"] = $parm["pro_email"];
            }
            
            // $contact_designation = $data['contact_designation'];
            if(isset($parm["contact_designation"]))
            {
                $field_array["contact_designation"] = $parm["contact_designation"];
            }
            
            if(isset($parm["address_note"]))
            {
                $field_array["address_note"] = $parm["address_note"];
            }
            
            if( isset($parm["company_note"]))
            {
                $field_array["company_note"] =$parm["company_note"];
            }
            
            if( isset($parm["latitude"]) && isset($parm["longitude"]))
            {
                $field_array["latitude"] = $parm["latitude"];
                $field_array["longitude"] = $parm["longitude"];
            }
            
            
            if(is_array($field_array) && count($field_array)>0)
            {
                if ($this->Sql_model->updateRecord('companies', $field_array, array('id'=>$company_id))) {
                    $this->_data['response'] = "success";
                } else {
                    $this->_data['response'] = "error";
                }
            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    function getInspectorCompletedTasksList_get()
    {
        if ($this->input->get('inspector_id', true) && validateUuid($this->input->get('inspector_id', true))) {
            
            $inspector_id = $this->getInspectorIdByUuid($this->input->get('inspector_id', true));
            $start_date = date('Y-m-d',strtotime("-1 days"));
            $end_date = date('Y-m-d',time());
            
            if(isset($_GET['start_date']) && $_GET['start_date']!="" && isset($_GET['end_date']) && $_GET['end_date']!="")
            {
                $start_date =  $_GET['start_date'];
                $end_date =  $_GET['end_date'];
            }
            $data  = $this->User_model->getInspectorCompletedTaskListDetails($inspector_id, $start_date, $end_date);
            if(is_array($data) && count($data)>0)
            {
                $this->_datap['response'] = "success";
                $this->_data['data'] =  $data;
            }
            else
            {
                $this->_data['response'] = "error";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    function getInspectorCompletedTasksList_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (isset($parm["inspector_id"]) &&  validateUuid($parm["inspector_id"])) {
            
            $inspector_id = $this->getInspectorIdByUuid($parm["inspector_id"]);
            $start_date = date('Y-m-d',strtotime("-1 days"));
            $end_date = date('Y-m-d',time());
            
            if(isset($parm['start_date']) && $parm['start_date']!="" && isset($parm['end_date']) && $parm['end_date']!="")
            {
                $start_date =  $parm['start_date'];
                $end_date =  $parm['end_date'];
            }
            $data  = $this->User_model->getInspectorCompletedTaskListDetails($inspector_id, $start_date, $end_date);
            if(is_array($data) && count($data)>0)
            {
                $this->_datap['response'] = "success";
                $this->_data['data'] =  $data;
            }
            else
            {
                $this->_data['response'] = "error";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    function saveMedia_post()
    {
        if (isset($_FILES['media'])) {
            $path_parts = pathinfo($_FILES["media"]["name"]);
            $media_type = 'audio';
            $picture = "";
            if(
                (
                    $_FILES['media']["type"] == "image/jpeg"  ||  $_FILES['media']["type"] == "image/png"  || $_FILES['media']["type"] == "audio/mp4"
                    ||  $_FILES['media']["type"] == "text/plain"  )
                && ((isset($path_parts['extension'])
                    && ($path_parts['extension'] == 'jpeg' || $path_parts['extension'] == 'png' || $path_parts['extension'] == 'jpeg'
                        || $path_parts['extension'] == 'txt' || $path_parts['extension'] == 'm4a' ) )  )
                ){
                    if (isset($path_parts['extension']) && ($path_parts['extension'] == 'jpeg' || $path_parts['extension'] == 'png' || $path_parts['extension'] == 'jpeg')) {
                        $media_type = 'image';
                    }
                    
                    $media_src = $this->functions->uploadImage($_FILES['media'], 'uploads/');
                    $media_id = $this->Sql_model->insertRecord('tourism_media', array('media_path' => $media_src, 'media_type' => $media_type));
                    if ($media_id) {
                        $this->_data['response'] = "success";
                        $this->_data['media_id'] = (int)$media_id;
                    } else {
                        $this->_data['response'] = "error";
                    }
            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Invalid file type";
            }
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        $this->output($this->_data, false);
    }
    
    function saveOfflineMedia_get()
    {
        if ($this->input->get("media_id", true) && is_numeric($this->input->get("media_id", true))     &&  $this->input->get("question_id", true) && is_numeric($this->input->get("question_id", true)) && $this->input->get("offline_identifier", true)) {
            
            $record_flag = false;
            $media_id = $this->input->get("media_id", true);
            $task_id = $this->input->get("task_id", true);
            $question_id = $this->input->get("question_id", true);
            $offline_identifier= $this->input->get("offline_identifier", true);
            
            if($task_id==0)
            {
                $tskData = $this->Sql_model->get_table_colums("tasks", "id, inspection_type", " WHERE offline_identifier = ".$offline_identifier."", true);
                
                if(is_array($tskData) && count($tskData)>0)
                {
                    $task_id =  $tskData["id"];
                    $record_flag = true;
                }
            }else{
                $record_flag = true;
            }
            
            if($record_flag)
            {
                
                $result_data = $this->Sql_model->get_table_colums('results', 'id', " WHERE question_id =" . $question_id . " AND task_id = " . $task_id . "", true);
                
                if (is_array($result_data) && count($result_data) > 0) {
                    
                    $saveMediaID  =  $this->Sql_model->insertRecord('user_uploaded_media', array('media_id' => $media_id, 'result_id' => $result_data['id']));
                    if($saveMediaID)
                    {
                        
                        $taskData = $this->Sql_model->get_table_colums("tasks", "establishment_violation_id", " WHERE  id =  ".$task_id." ",  true);
                        if($taskData["establishment_violation_id"] !="" && $taskData["establishment_violation_id"] > 0 ) {
                            
                            $expectedViolations = $this->User_model->getViolationMediaByID($saveMediaID);
                            
                            if (is_array($expectedViolations) && count($expectedViolations) > 0) {
                                
                                $expectedViolations["EstablishmentViolationId"] = $taskData["establishment_violation_id"];
                                $expectedViolations["referenceID"] = $task_id;
                                $expectedViolations["InspectionType"] = $tskData["inspection_type"];
                                $this->Vms_model->uploadSingleMediaToVMS($expectedViolations);
                            }
                            $this->_data['response'] = "success";
                            
                            
                        }
                        $this->_data['response'] = "success";
                    }else{
                        $this->_data['response'] = "error";
                    }
                    
                }
                else
                {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No record found";
                }
                
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
            
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        
        $this->output($this->_data);
    }
    
    function saveOfflineMedia_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (
            isset($parm["task_id"])  &&
            is_numeric($parm["task_id"])  &&
            isset($parm["media_id"])  &&
            is_numeric($parm["media_id"])  &&
            isset($parm["question_id"])    &&
            is_numeric($parm["question_id"]) &&
            isset($parm["offline_identifier"])
            ) {
                
                $record_flag = false;
                $media_id = $parm["media_id"];
                $task_id = $parm["task_id"];
                $question_id = $parm["question_id"];
                $offline_identifier=  $parm["offline_identifier"] ;
                
                if($task_id==0)
                {
                    $tskData = $this->Sql_model->get_table_colums("tasks", "id, inspection_type", " WHERE offline_identifier = ".$offline_identifier."", true);
                    
                    if(is_array($tskData) && count($tskData)>0)
                    {
                        $task_id =  $tskData["id"];
                        $record_flag = true;
                    }
                }else{
                    $record_flag = true;
                }
                
                if($record_flag)
                {
                    
                    $result_data = $this->Sql_model->get_table_colums('results', 'id', " WHERE question_id =" . $question_id . " AND task_id = " . $task_id . "", true);
                    
                    if (is_array($result_data) && count($result_data) > 0) {
                        
                        $saveMediaID  =  $this->Sql_model->insertRecord('user_uploaded_media', array('media_id' => $media_id, 'result_id' => $result_data['id']));
                        if($saveMediaID)
                        {
                            
                            $taskData = $this->Sql_model->get_table_colums("tasks", "establishment_violation_id", " WHERE  id =  ".$task_id." ",  true);
                            if($taskData["establishment_violation_id"] !="" && $taskData["establishment_violation_id"] > 0 ) {
                                
                                $expectedViolations = $this->User_model->getViolationMediaByID($saveMediaID);
                                
                                if (is_array($expectedViolations) && count($expectedViolations) > 0) {
                                    
                                    $expectedViolations["EstablishmentViolationId"] = $taskData["establishment_violation_id"];
                                    $expectedViolations["referenceID"] = $task_id;
                                    $expectedViolations["InspectionType"] = $tskData["inspection_type"];
                                    $this->Vms_model->uploadSingleMediaToVMS($expectedViolations);
                                }
                                $this->_data['response'] = "success";
                                
                                
                            }
                            $this->_data['response'] = "success";
                        }else{
                            $this->_data['response'] = "error";
                        }
                        
                    }
                    else
                    {
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = "No record found";
                    }
                    
                }
                else
                {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No record found";
                }
                
                
                
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory parameters are missing";
            }
            
            $this->output($this->_data);
    }
    
    function getAreaListing_get()
    {
        $data  = $this->Sql_model->get_table_colums("areas", "id, area_name, area_name_arabic");
        if(is_array($data) && count($data)>0)
        {
            $this->_data['response'] = "success";
            $this->_data['data'] =  $data;
        }
        else
        {
            $this->_data['response'] = "error";
        }
        $this->output($this->_data);
    }
    function getCompanyCategoryListing_get()
    {
        $data  =  $this->Sql_model->get_table_colums('company_types');
        if(is_array($data) && count($data)>0)
        {
            $this->_data['response'] = "success";
            $this->_data['data'] =  $data;
        }
        else
        {
            $this->_data['response'] = "error";
        }
        $this->output($this->_data);
    }
    function getCompanyGroupListing_get()
    {
        $data  =  $this->Sql_model->get_table_colums('company_groups');
        if(is_array($data) && count($data)>0)
        {
            $this->_data['response'] = "success";
            $this->_data['data'] =  $data;
        }
        else
        {
            $this->_data['response'] = "error";
        }
        $this->output($this->_data);
    }
    function getInspectionGroupListing_get()
    {
        $data  =  $this->Sql_model->get_table_colums('groups');
        if(is_array($data) && count($data)>0)
        {
            $this->_data['response'] = "success";
            $this->_data['data'] =  $data;
        }
        else
        {
            $this->_data['response'] = "error";
        }
        $this->output($this->_data);
    }
    function registerCompany_get()
    {
        if ($this->input->get("area_id" , true) && is_numeric($this->input->get("area_id" , true))   && $this->input->get("company_name", true) && $this->input->get("license_info", true) && is_numeric($this->input->get("license_info", true))) {
            
            if ($this->input->get("area_id" , true) == "" || $this->input->get("company_name", true)  == "" || $this->input->get("license_info", true) == "") {
                $this->_data['msg'] = "Mandatory fields are missing";
                $this->_data['response'] = "error";
            } else {
                
                /*$latlong = $this->Functions->getlatLong($_GET['address']);
                 if ($latlong['lat'] != "" && $latlong['long'] != "") {
                 $_POST['latitude'] = $latlong['lat'];
                 $_POST['longitude'] = $latlong['long'];
                 }*/
                $groupID = "";
                $inspector_id =  $this->input->get("inspector_id") ; //$_GET['inspector_id'];
                
                if($inspector_id!=""){
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspector_id."", true);
                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $groupID = $inspectorGroupData["group_id"];
                    }
                }
                
                $company_id = $this->Sql_model->insertRecord('companies', $_GET);
                if ($company_id) {
                    
                    $data = $this->Sql_model->get_table_colums('companies', "*", " WHERE id=" . $company_id . "", true);
                    $inspector_data = $this->Sql_model->get_table_colums('inspectors', "*", " WHERE id=" . $inspector_id . "", true);
                    if (is_array($data) && count($data) > 0) {
                        $list_data = $this->Sql_model->get_table_colums('questionnaire_list', "*", " WHERE category_id=" . $data['type_id'] . "");
                        
                        if (is_array($list_data) && count($list_data) > 0) {
                            foreach ($list_data as $task_list) {
                                $task_name = $task_list['list_title'] . "-" . $inspector_data['first_name'];
                                $filed_data = array('group_id'=>$groupID, 'company_id' => $company_id, 'list_id' => $task_list['id'], 'inspector_id' => $inspector_id, 'task_name' => $task_name, 'due_date' => date('Y-m-d', time()));
                                $this->Sql_model->insertRecord('tasks', $filed_data);
                            }
                        }
                        
                        
                    } else {
                        $this->_data['response'] = 'error';
                    }
                    
                    
                    $this->_data['response'] = "success";
                    $this->_data['company_id'] = $company_id;
                } else {
                    $this->_data['response'] = "error";
                }
            }
        } else {
            $this->_data['response'] = "Invalid parameters";
        }
        
        $this->output($this->_data);
        
    }
    
    
    function getInspectorAllInspectionsReport_get()
    {
        if ($this->input->get('inspector_id', true) && validateUuid($this->input->get('inspector_id', true))) {
            
            $zoneAssignment = array();
            
            $start_date = date('Y-m-d',strtotime("-1 days"));
            $end_date = date('Y-m-d',time());
            $type = customSanitize($this->input->get('type', true));
            $inspector_id =$this->getInspectorIdByUuid(customSanitize($this->input->get('inspector_id', true)));
            $area_id = (isset($_GET["area_id"]) && $_GET["area_id"]!="" && is_numeric($_GET["area_id"]))?$this->input->get("area_id", true):"";
            $zone_id = (isset($_GET["zone_id"]) && $_GET["zone_id"]!="" && is_numeric($_GET["zone_id"]))?$this->input->get("zone_id", true):"";
            $assigned_zone_id = (isset($_GET["assigned_zone_id"]) && $_GET["assigned_zone_id"]!="" && is_numeric($_GET["assigned_zone_id"]))?$this->input->get("assigned_zone_id", true):"";
            
            
            if(isset($_GET['start_date']) && validateDate($_GET['start_date']) && isset($_GET['end_date']) && validateDate($_GET['end_date']))
            {
                $start_date = customSanitize($this->input->get('start_date', true));
                $end_date   = customSanitize($this->input->get('end_date', true));
            }
            
            $parameters = array("inspector_id"=>$inspector_id, "start_date"=>$start_date, "end_date"=>$end_date, "type"=>$type, "area_id"=>$area_id, "zone_id"=>$zone_id, "assigned_zone_id"=>$assigned_zone_id);
            
            if(isset($_GET['start']) && isset($_GET['limit']))
            {
                $parameters["start"] = $this->input->get('start', true);
                $parameters["limit"]   = $this->input->get('limit', true);
            }
            
            $successFlag = false;
            
            $total_record = $this->User_model->getInspectorAllTasksReportCount($parameters);
            
            $data = $this->User_model->getInspectorAllTasksReport($parameters);
            
            if(trim($assigned_zone_id) ==""){
                
                if(trim($area_id)==""){
                    $zoneAssignment = $this->User_model->getInspectorZoneAssignment(array("inspectorID"=>$inspector_id, "status"=>"completed", "zone_id"=>$zone_id, "start_date"=>$start_date, "end_date"=>$end_date, "assigned_zone_id"=>$assigned_zone_id));
                }
                
                if(is_array($zoneAssignment) && count($zoneAssignment) >0)
                
                {
                    $successFlag = true;
                    $this->_data['zone_assignment'] = $zoneAssignment;
                }
            }
            if(is_array($data) && count($data) >0)
            {
                $successFlag = true;
                $this->_data["total_records"] = $total_record;
                $this->_data['data'] = $data;
            }
            
            if($successFlag)
            {
                $this->_data['response'] = "success";
            }
            else
            {
                $this->_data['response'] = "error";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        
        $whileList = array("taskType");
        
        $this->output($this->_data, true,$whileList );
    }
    
    function getInspectorAllInspectionsReport_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (
            isset($parm["inspector_id"]) &&
            validateUuid($parm["inspector_id"]) &&
            isset($parm["type"])
            
            ) {
                
                $zoneAssignment = array();
                
                $start_date = date('Y-m-d',strtotime("-1 days"));
                $end_date = date('Y-m-d',time());
                $type = customSanitize($parm["type"]);
                $inspector_id = $this->getInspectorIdByUuid(customSanitize($parm["inspector_id"]));
                
                $area_id = (isset($parm["area_id"]) && $parm["area_id"]!="" && is_numeric($parm["area_id"]))?$parm["area_id"]:"";
                $zone_id = (isset($parm["zone_id"]) && $parm["zone_id"]!="" && is_numeric($parm["zone_id"]))?$parm["zone_id"]:"";
                $assigned_zone_id = (isset($parm["assigned_zone_id"]) && $parm["assigned_zone_id"]!="" && is_numeric($parm["assigned_zone_id"]))?$parm["assigned_zone_id"]:"";
                
                
                if(isset($parm['start_date']) && validateDate($parm['start_date']) && isset($parm['end_date']) && validateDate($parm['end_date']))
                {
                    $start_date = customSanitize($parm["start_date"]);
                    $end_date   = customSanitize($parm["end_date"]);
                }
                
                $parameters = array("inspector_id"=>$inspector_id, "start_date"=>$start_date, "end_date"=>$end_date, "type"=>$type, "area_id"=>$area_id, "zone_id"=>$zone_id, "assigned_zone_id"=>$assigned_zone_id);
                
                if(isset($parm['start']) && isset($parm['limit']))
                {
                    $parameters["start"] = $parm["start"];
                    $parameters["limit"]   =$parm["limit"];
                }
                
                $successFlag = false;
                
                $total_record = $this->User_model->getInspectorAllTasksReportCount($parameters);
                
                $data = $this->User_model->getInspectorAllTasksReport($parameters);
                
                if(trim($assigned_zone_id) ==""){
                    
                    if(trim($area_id)==""){
                        $zoneAssignment = $this->User_model->getInspectorZoneAssignment(array("inspectorID"=>$inspector_id, "status"=>"completed", "zone_id"=>$zone_id, "start_date"=>$start_date, "end_date"=>$end_date, "assigned_zone_id"=>$assigned_zone_id));
                    }
                    
                    if(is_array($zoneAssignment) && count($zoneAssignment) >0)
                    
                    {
                        $successFlag = true;
                        $this->_data['zone_assignment'] = $zoneAssignment;
                    }
                }
                if(is_array($data) && count($data) >0)
                {
                    $successFlag = true;
                    $this->_data["total_records"] = $total_record;
                    $this->_data['data'] = $data;
                }
                
                if($successFlag)
                {
                    $this->_data['response'] = "success";
                }
                else
                {
                    $this->_data['response'] = "error";
                }
                
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            
            
            $whileList = array("taskType");
            
            $this->output($this->_data, true,$whileList );
    }
    
    function changeTaskStatus_get()
    {
        if ($this->input->get('task_id', true) && is_numeric($this->input->get('task_id', true))) {
            
            $status = "notstarted";
            $unfinished_note = "";
            if($this->input->get('status', true))
                $status = customSanitize($this->input->get('status', true));
                
                /* if($this->input->get('unfinished_note', true))
                 $unfinished_note = $this->input->get('unfinished_note', true);*/
                
                $task_id = $this->input->get('task_id', true);
                if ($this->Sql_model->updateRecord('tasks', array('task_status' => $status, 'unfinished_note'=>$unfinished_note), array('id' => $task_id))) {
                    
                    $taskData =  $this->Sql_model->get_table_colums("tasks", "id, complaintId, record_id, record_type", " WHERE id = ".$task_id."", true);
                    if(isset($taskData["complaintId"]) && $taskData["complaintId"] !="" && is_numeric($taskData["complaintId"]) && $taskData["complaintId"] > 0)
                    {
                        $complaintId  = $taskData["complaintId"];
                        if($status =="started")
                        {
                            $this->Sql_model->updateRecord('individual_complaints', array('status' => "Under Inspection"), array('id' => $complaintId));
                            $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('status' => "Inspector Assigned", "complaintId"=>$complaintId));
                            
                            
                            $isSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Under Inspection'", true);
                            
                            if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                            {
                                $this->Sql_model->updateRecord('complaint_sla',array('status' => 'Under Inspection', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ), array("id"=>$isSlaPresent["id"]));
                                
                            }else{
                                $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Under Inspection', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                                
                            }
                            
                            
                        }
                        else if($status =="notstarted")
                        {
                            $this->Sql_model->updateRecord('individual_complaints', array('status' => "Inspector Assigned"), array('id' => $complaintId));
                            
                            
                            $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => null), array('status' => "Inspector Assigned", "complaintId"=>$complaintId));
                            $isSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId  = ".$complaintId." AND status ='Under Inspection'", true);
                            
                            if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                            {
                                $this->Sql_model->deleteRecord("complaint_sla", array("id"=>$isSlaPresent["id"]));
                            }
                            
                            
                            // $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Under Inspection', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                            
                        }
                    }
                    else if(isset($taskData["record_id"]) && $taskData["record_id"]!= "" && is_numeric($taskData["record_id"]) && $taskData["record_id"] > 0)
                    {
                        if($taskData["record_type"] ==  "classification_unit")
                        {
                            $this->Sql_model->updateRecord('hh_classification', array('status' => "Under Inspection"), array('id' => $taskData["record_id"]));
                        }else{
                            $this->Sql_model->updateRecord('hh_operator_registration', array('status' => "Under Inspection"), array('id' => $taskData["record_id"]));
                        }
                    }
                    
                    $this->_data['response'] = "success";
                } else {
                    $this->_data['response'] = "error";
                }
                
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    function changeTaskStatus_post()
    {
        
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if ( isset($parm["task_id"]) && is_numeric($parm["task_id"]) ) {
            
            $status = "notstarted";
            $unfinished_note = "";
            
            $status =  (isset($parm["status"]))?customSanitize($parm["status"]):"notstarted";//   customSanitize($this->input->get('status', true));
            
            /* if($this->input->get('unfinished_note', true))
             $unfinished_note = $this->input->get('unfinished_note', true);*/
            
            $task_id = $parm["task_id"];
            if ($this->Sql_model->updateRecord('tasks', array('task_status' => $status, 'unfinished_note'=>$unfinished_note), array('id' => $task_id)))
            {
                
                
                $taskData =  $this->Sql_model->get_table_colums("tasks", "id, complaintId , record_id, record_type", " WHERE id = ".$task_id."", true);
                if(isset($taskData["complaintId"]) && $taskData["complaintId"] !="" && is_numeric($taskData["complaintId"]) && $taskData["complaintId"] > 0)
                {
                    $complaintId  = $taskData["complaintId"];
                    
                    
                    
                    if($status =="started")
                    {
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => "Under Inspection"), array('id' => $complaintId));
                        
                        $slaLastData = $this->Sql_model->get_table_colums('complaint_sla', " top 1  id ", " WHERE complaintId = ".$complaintId."  order by id desc", true);
                        
                        if(isset($slaLastData["id"]) && $slaLastData["id"]!= "" && $slaLastData["id"] > 0)
                        {
                            $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('id' =>$slaLastData["id"] ));
                        }
                        $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Under Inspection', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                        
                        
                        
                        
                        
                        
                        $complaintData = $this->User_model->getComplaintDetailsById($complaintId);
                        if(isset($complaintData) && isset($complaintData["id"]) && $complaintData["id"]!="")
                        {
                            $complaint_not_msg = "";
                            $complaint_not_arb = "";
                            if($complaintData["referenceType"] != "Individual")
                            {
                                $complaint_not_msg = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Under Inspection";
                                $complaint_not_arb = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Under Inspection";
                            }else{
                                $complaint_not_msg = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Under Inspection";
                                $complaint_not_arb = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Under Inspection";
                            }
                            
                            $this->Sql_model->insertRecord('complaint_notifications', array('message' =>$complaint_not_msg, "message_arb"=> $complaint_not_arb, "complaintId"=>$complaintId, "is_read"=>0));
                            
                        }
                        
                        
                        
                        // $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Under Inspection', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                        
                    }
                    else if($status =="notstarted")
                    {
                        
                        
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => "Inspector Assigned"), array('id' => $complaintId));
                        
                        $slaLastData = $this->Sql_model->get_table_colums('complaint_sla', " top 1  id ", " WHERE complaintId = ".$complaintId."  order by id desc", true);
                        
                        if(isset($slaLastData["id"]) && $slaLastData["id"]!= "" && $slaLastData["id"] > 0)
                        {
                            $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('id' =>$slaLastData["id"] ));
                        }
                        $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Inspector Assigned', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                        
                        
                        // $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => null), array('status' => "Inspector Assigned", "complaintId"=>$complaintId));
                        // $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Under Inspection', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                        
                    }
                }
                
                
                $this->_data['response'] = "success";
            } else {
                $this->_data['response'] = "error";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    function setTaskClosedNotes_get()
    {
        if ($this->input->get('task_id', true) && is_numeric($this->input->get('task_id', true)) && $this->input->get('inspector_id', true) && validateUuid($this->input->get('inspector_id', true))) {
            
            $task_id = $this->input->get('task_id', true);
            $inspector_id = $this->getInspectorIdByUuid($this->input->get('inspector_id', true));
            $unfinished_note = $this->input->get('unfinished_note', true);
            $unfinished_reason = $this->input->get('unfinished_reason', true);
            
            $zoneID = (isset($_GET["zone_id"]) && $_GET["zone_id"]!="")? $this->input->get('zone_id', true):"";
            
            //IMS-290, mark close company
            $company_id = (isset($_GET["company_id"]) && trim($_GET["company_id"])!="")?trim($this->input->get('company_id', true)):"";
            $is_closed = (isset($_GET["is_closed"]) && trim($_GET["is_closed"])!="")?trim($this->input->get('is_closed', true)):"";
            
            //check if task closed during zone task, mark it as zone task
            if(isset($task_id) && $task_id >0 &&  isset($zoneID) && $zoneID >0){
                $zoneTasks = $this->Sql_model->get_table_colums("zone_tasks", "id", " WHERE taskID= ".$task_id." AND zoneID=".$zoneID."", true);
                if(!isset($zoneTasks["id"])){
                    $this->Sql_model->insertRecord("zone_tasks", array("taskID"=>$task_id, "zoneID"=>$zoneID));
                }
            }
            
            if(isset($company_id) && $company_id!="" && isset($is_closed) && $is_closed!="" && $is_closed==1){
                $this->Sql_model->updateRecord("companies",  array("is_closed"=>1), array("id"=>$company_id));
            }
            
            if ($this->Sql_model->updateRecord('tasks', array('task_status' => 'unfinished', 'unfinished_note' => $unfinished_note, 'unfinished_reason' => $unfinished_reason, "started_time"=>date('Y-m-d H:i:s', time()), "completed_date"=>date('Y-m-d H:i:s', time())), array('id' => $task_id))) {
                $this->Sql_model->updateRecord('inspectors', array('status' => 'Active'), array('id' => $inspector_id));
                $this->_data['response'] = "success";
                
                $hh_packageTask = $this->Sql_model->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=".$task_id."", true);
                if(is_array($hh_packageTask) && count($hh_packageTask) > 0 && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"]!="")
                {
                    $this->pushUnitInspectionToVMSByCloseTask($task_id, $inspector_id);
                }
                
                $taskData =  $this->Sql_model->get_table_colums("tasks", "id, complaintId, record_id, record_type", " WHERE id = ".$task_id."", true);
                if(isset($taskData["complaintId"]) && $taskData["complaintId"] !="" && is_numeric($taskData["complaintId"]) && $taskData["complaintId"] > 0)
                {
                    $complaintId  = $taskData["complaintId"];
                    $this->Sql_model->updateRecord('individual_complaints', array('status' => "Inspection Completed"), array('id' => $complaintId));
                    
                    $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('status' => "Under Inspection", "complaintId"=>$complaintId));
                    
                    $isSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Inspection Completed'", true);
                    
                    if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                    {
                        $this->Sql_model->updateRecord('complaint_sla',array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ), array("id"=>$isSlaPresent["id"]));
                        
                    }else{
                        $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                        
                    }
                    
                    $complaintData = $this->User_model->getComplaintDetailsById($complaintId);
                    if(isset($complaintData) && isset($complaintData["id"]) && $complaintData["id"]!="")
                    {
                        $complaint_not_msg = "";
                        $complaint_not_arb = "";
                        if($complaintData["referenceType"] != "Individual")
                        {
                            $complaint_not_msg = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Inspection Completed";
                            $complaint_not_arb = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Inspection Completed";
                        }else{
                            $complaint_not_msg = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Inspection Completed";
                            $complaint_not_arb = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Inspection Completed";
                        }
                        
                        $this->Sql_model->insertRecord('complaint_notifications', array('message' =>$complaint_not_msg, "message_arb"=> $complaint_not_arb, "complaintId"=>$complaintId, "is_read"=>0));
                        
                    }
                    
                }
                else if(isset($taskData["record_id"]) && $taskData["record_id"]!= "" && is_numeric($taskData["record_id"]) && $taskData["record_id"] > 0)
                {
                    if($taskData["record_type"] ==  "classification_unit")
                    {
                        $this->Sql_model->updateRecord('hh_classification', array('status' => "Inspection Completed"), array('id' => $taskData["record_id"]));
                    }else{
                        $this->Sql_model->updateRecord('hh_operator_registration', array('status' => "Inspection Completed"), array('id' => $taskData["record_id"]));
                    }
                }
                
                
            } else {
                $this->_data['response'] = "error";
            }
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    function setTaskClosedNotes_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if (
            isset($parm["task_id"]) &&
            is_numeric($parm["task_id"]) &&
            isset($parm["inspector_id"]) &&
            validateUuid($parm["inspector_id"])
            ) {
                
                $task_id =$parm["task_id"];
                $inspector_id =$this->getInspectorIdByUuid($parm["inspector_id"]);
                $unfinished_note = (isset($parm["unfinished_note"]))? $parm["unfinished_note"]:""; //  $this->input->get('unfinished_note', true);
                $unfinished_reason = (isset($parm["unfinished_reason"]))? $parm["unfinished_reason"]:""; //$this->input->get('unfinished_reason', true);
                
                $zoneID = (isset($parm["zone_id"]) && $parm["zone_id"]!="")? $parm["zone_id"]:"";
                
                //IMS-290, mark close company
                $company_id = (isset($parm["company_id"]) && trim($parm["company_id"])!="")?trim($parm["company_id"]):"";
                $is_closed = (isset($parm["is_closed"]) && trim($parm["is_closed"])!="")?trim($parm["is_closed"]):"";
                
                //check if task closed during zone task, mark it as zone task
                if(isset($task_id) && $task_id >0 &&  isset($zoneID) && $zoneID >0){
                    $zoneTasks = $this->Sql_model->get_table_colums("zone_tasks", "id", " WHERE taskID= ".$task_id." AND zoneID=".$zoneID."", true);
                    if(!isset($zoneTasks["id"])){
                        $this->Sql_model->insertRecord("zone_tasks", array("taskID"=>$task_id, "zoneID"=>$zoneID));
                    }
                }
                
                if(isset($company_id) && $company_id!="" && isset($is_closed) && $is_closed!="" && $is_closed==1){
                    $this->Sql_model->updateRecord("companies",  array("is_closed"=>1), array("id"=>$company_id));
                }
                
                if ($this->Sql_model->updateRecord('tasks', array('task_status' => 'unfinished', 'unfinished_note' => $unfinished_note, 'unfinished_reason' => $unfinished_reason, "started_time"=>date('Y-m-d H:i:s', time()), "completed_date"=>date('Y-m-d H:i:s', time())), array('id' => $task_id))) {
                    $this->Sql_model->updateRecord('inspectors', array('status' => 'Active'), array('id' => $inspector_id));
                    $this->_data['response'] = "success";
                    
                    $hh_packageTask = $this->Sql_model->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=".$task_id."", true);
                    if(is_array($hh_packageTask) && count($hh_packageTask) > 0 && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"]!="")
                    {
                        $this->pushUnitInspectionToVMSByCloseTask($task_id, $inspector_id);
                    }
                    
                    //set complete status as completed
                    
                    $taskData =  $this->Sql_model->get_table_colums("tasks", "id, complaintId , record_id, record_type", " WHERE id = ".$task_id."", true);
                    if(isset($taskData["complaintId"]) && $taskData["complaintId"] !="" && is_numeric($taskData["complaintId"]) && $taskData["complaintId"] > 0)
                    {
                        $complaintId  = $taskData["complaintId"];
                        
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => "Inspection Completed"), array('id' => $complaintId));
                        
                        $slaLastData = $this->Sql_model->get_table_colums('complaint_sla', " top 1  id ", " WHERE complaintId = ".$complaintId."  order by id desc", true);
                        
                        if(isset($slaLastData["id"]) && $slaLastData["id"]!= "" && $slaLastData["id"] > 0)
                        {
                            $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('id' =>$slaLastData["id"] ));
                        }
                        
                        $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", time()),  "complaintId"=>$complaintId ));
                        
                        
                        /*
                         $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('status' => "Under Inspection", "complaintId"=>$complaintId));
                         
                         $isSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Inspection Completed'", true);
                         
                         if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                         {
                         $this->Sql_model->updateRecord('complaint_sla',array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ), array("id"=>$isSlaPresent["id"]));
                         
                         }else{
                         $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                         
                         }
                         */
                        
                        $complaintData = $this->User_model->getComplaintDetailsById($complaintId);
                        if(isset($complaintData) && isset($complaintData["id"]) && $complaintData["id"]!="")
                        {
                            $complaint_not_msg = "";
                            $complaint_not_arb = "";
                            if($complaintData["referenceType"] != "Individual")
                            {
                                $complaint_not_msg = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Inspection Completed";
                                $complaint_not_arb = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Inspection Completed";
                            }else{
                                $complaint_not_msg = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Inspection Completed";
                                $complaint_not_arb = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Inspection Completed";
                            }
                            
                            $this->Sql_model->insertRecord('complaint_notifications', array('message' =>$complaint_not_msg, "message_arb"=> $complaint_not_arb, "complaintId"=>$complaintId, "is_read"=>0));
                            
                        }
                        
                    }
                    
                    
                    
                } else {
                    $this->_data['response'] = "error";
                }
                
                
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            $this->output($this->_data);
    }
    
    
    function setOnWayStatus_get()
    {
        if ($this->input->get('task_id', true) && is_numeric($this->input->get('task_id', true)) && $this->input->get('inspector_id', true)  && validateUuid($this->input->get('inspector_id', true))) {
            
            $status = "on_way";
            if($this->input->get('status', true))
                $status = $this->input->get('status', true);
                
                $task_id = $this->input->get('task_id', true);
                $inspector_id = $this->getInspectorIdByUuid($this->input->get('inspector_id', true));
                $latitude = $this->input->get('latitude', true);
                $longitude = $this->input->get('longitude', true);
                $timestamp = $this->input->get('timestamp', true);
                
                $companyData = $this->Sql_model->get_table_colums("tasks", "company_id", " WHERE id=".$task_id."", true);
                
                $inspector_fields = array('status'=>$status, 'latitude'=>$latitude, 'longitude'=>$longitude, 'on_way_timestamp'=>date('Y-m-d h:i:s',$timestamp));
                
                if ($this->Sql_model->updateRecord('inspectors', $inspector_fields, array('id'=>$inspector_id))) {
                    
                    
                    $this->Sql_model->updateRecord('tasks', array("task_status"=>$status), array('id'=>$task_id));
                    $InstaskRecord = $this->Sql_model->get_table_colums("inspector_current_task", "id", " WHERE inspectorID=".$inspector_id."", true);
                    
                    $fieldArray = array("companyID"=>$companyData["company_id"], "taskID"=>0, "onWayTimestamp"=>0, "type"=>"task");
                    if($status == "on_way")
                    {
                        $fieldArray["taskID"] =  $task_id;
                        $fieldArray["onWayTimestamp"] =  time();
                    }
                    
                    if(is_array($InstaskRecord) && count($InstaskRecord)>0)
                    {
                        $this->Sql_model->updateRecord('inspector_current_task', $fieldArray, array('id'=>$InstaskRecord["id"]));
                    }
                    else
                    {
                        $fieldArray["inspectorID"] = $inspector_id;
                        $this->Sql_model->insertRecord('inspector_current_task', $fieldArray);
                        
                    }
                    $this->_data['response'] = "success";
                } else {
                    $this->_data['response'] = "error";
                }
                
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    function setOnWayStatus_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        
        if (
            isset($parm["task_id"]) &&
            is_numeric($parm["task_id"]) &&
            isset($parm["inspector_id"]) &&
            validateUuid($parm["inspector_id"])
            
            ) {
                
                $status = "on_way";
                
                $status = (isset($parm["status"]) && $parm["status"]!="")? $parm["status"]:"on_way"; // $this->input->get('status', true);
                
                
                
                $task_id = (isset($parm["task_id"]))? $parm["task_id"]:"";// $this->input->get('task_id', true);
                $inspector_id = (isset($parm["inspector_id"]))? $this->getInspectorIdByUuid($parm["inspector_id"]):""; //$this->input->get('inspector_id', true);
                $latitude = (isset($parm["latitude"]))? $parm["latitude"]:0; //$this->input->get('latitude', true);
                $longitude = (isset($parm["longitude"]))? $parm["longitude"]:0; //$this->input->get('longitude', true);
                $timestamp = (isset($parm["timestamp"]))? $parm["timestamp"]:time(); //$this->input->get('timestamp', true);
                
                $companyData = $this->Sql_model->get_table_colums("tasks", "company_id", " WHERE id=".$task_id."", true);
                
                
                $inspector_fields = array('status'=>$status, 'latitude'=>$latitude, 'longitude'=>$longitude, 'on_way_timestamp'=>date('Y-m-d h:i:s',$timestamp));
                
                if ($this->Sql_model->updateRecord('inspectors', $inspector_fields, array('id'=>$inspector_id))) {
                    
                    
                    
                    $this->Sql_model->updateRecord('tasks', array("task_status"=>$status), array('id'=>$task_id));
                    $InstaskRecord = $this->Sql_model->get_table_colums("inspector_current_task", "id", " WHERE inspectorID=".$inspector_id."", true);
                    
                    
                    
                    $fieldArray = array("companyID"=>$companyData["company_id"], "taskID"=>0, "onWayTimestamp"=>0, "type"=>"task");
                    if($status == "on_way")
                    {
                        $fieldArray["taskID"] =  $task_id;
                        $fieldArray["onWayTimestamp"] =  time();
                    }
                    
                    if(is_array($InstaskRecord) && count($InstaskRecord)>0)
                    {
                        $this->Sql_model->updateRecord('inspector_current_task', $fieldArray, array('id'=>$InstaskRecord["id"]));
                    }
                    else
                    {
                        $fieldArray["inspectorID"] = $inspector_id;
                        $this->Sql_model->insertRecord('inspector_current_task', $fieldArray);
                        
                    }
                    $this->_data['response'] = "success";
                } else {
                    $this->_data['response'] = "error";
                }
                
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            $this->output($this->_data);
    }
    
    function updateToken_get()
    {
        if ($this->input->get("inspector_id", true)  && $this->input->get("device_token", true)) {
            
            
            $inspector_id = $this->getInspectorIdByUuid($this->input->get('inspector_id', true));
            $device_token = $this->input->get('device_token', true);
            
            if($this->Sql_model->updateRecord('inspectors', array('device_token'=>$device_token), array('id'=>$inspector_id)))
            {
                $this->_data['response'] = "success";
            }
            else
            {
                $this->_data['response'] = "error";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    function updateToken_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (
            isset($parm["inspector_id"]) &&
            is_numeric($parm["inspector_id"]) &&
            isset($parm["device_token"]) &&
            $parm["device_token"]!=""
            ) {
                
                $inspector_id = $this->getInspectorIdByUuid($parm["inspector_id"]);
                $device_token = $parm["device_token"];
                
                if($this->Sql_model->updateRecord('inspectors', array('device_token'=>$device_token), array('id'=>$inspector_id)))
                {
                    $this->_data['response'] = "success";
                }
                else
                {
                    $this->_data['response'] = "error";
                }
                
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            $this->output($this->_data);
    }
    
    function searchCompanies_get()
    {
        if ($this->input->get("license_no", true) && is_numeric($this->input->get("license_no", true)) || $this->input->get("company_name", true)) {
            
            $start_point = 0;
            $limit = 20;
            
            $license_no= customSanitize($this->input->get("license_no", true));
            $company_name = customSanitize($this->security->xss_clean($this->input->get("company_name", true)));
            $type= (isset($_GET["type"]) && $_GET["type"]==1)?1:0;
            
            
            
            $data =  $this->User_model->searchCompanies($license_no, $company_name, $type);
            if(is_array($data) && count($data)>0)
            {
                $this->_data['response'] = "success";
                $this->_data['data'] = $data;
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
            
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    function searchCompanies_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if ((isset($parm["license_no"]) && is_numeric($parm["license_no"]) )||  (isset($parm["company_name"]))) {
            
            $start_point = 0;
            $limit = 20;
            
            $license_no= customSanitize($parm["license_no"]);
            $company_name = customSanitize($parm["company_name"]);
            $type= (isset($parm["type"]) && $parm["type"]==1)?1:0;
            
            
            
            $data =  $this->User_model->searchCompanies($license_no, $company_name, $type);
            if(is_array($data) && count($data)>0)
            {
                $this->_data['response'] = "success";
                $this->_data['data'] = $data;
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
            
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    
    function getCompanyDetailById_get()
    {
        if ($this->input->get('companyId', true) && is_numeric($this->input->get('companyId', true))) {
            $companyId = $this->input->get('companyId', true);
            $data = $this->User_model->get_company_information($companyId);
            if (is_array($data) && count($data) > 0) {
                $this->_data['response'] = "success";
                $this->_data['data'] = $data;
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    function getCompanyDetailById_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if (isset($parm["companyId"]) && is_numeric($parm["companyId"])) {
            
            $companyId = $parm["companyId"]; //$this->input->get('companyId', true);
            $data = $this->User_model->get_company_information($companyId);
            if (is_array($data) && count($data) > 0) {
                $this->_data['response'] = "success";
                $this->_data['data'] = $data;
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    
    function createAdhocInspection_get()
    {
        if ($this->input->get('companyId', true)  && is_numeric($this->input->get('companyId', true) )
            && $this->input->get('inspectorId', true)
            && validateUuid($this->input->get('inspectorId', true))
            && $this->input->get('categoryId', true) && is_numeric($this->input->get('categoryId', true)))
        {
            $inspectorId = $this->getInspectorIdByUuid($this->input->get('inspectorId', true));
            
            if($inspectorId > 0)
            {
                $companyId = $this->input->get('companyId', true);
                
                $categoryId= $this->input->get('categoryId', true);
                $subVenueID = (isset($_GET["subvenue_id"]) && $_GET["subvenue_id"]!="")?$this->input->get('subvenue_id', true):"";
                $zoneID = (isset($_GET["zone_id"]) && $_GET["zone_id"]!="")?$this->input->get('zone_id', true):"";
                $inspectionTypeId = (isset($_GET["inspection_type_id"]) && $_GET["inspection_type_id"]!="")?$this->input->get('inspection_type_id', true):0;
                $subVenueArray = array();
                
                if($subVenueID!=""){
                    $subVenueArray =  explode(",", $subVenueID);
                }
                
                $categoryData = $this->Sql_model->get_table_colums('company_types', '*', ' WHERE id='.$categoryId.'', true);
                
                if(isset($categoryData["id"]) && $categoryData["id"]!= "")
                {
                    $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryData["id"].'', true);
                    $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$companyId."", true);
                    
                    $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                    $taskFields = array('company_id'=>$companyId, 'list_id'=>$listData['id'],
                        'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d H:i:s', time()), 'task_status'=>'started',
                    );
                    
                    if($inspectorId!=""){
                        $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorId."", true);
                        
                        if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                            $taskFields["group_id"] = $inspectorGroupData["group_id"];
                        }
                    }
                    
                    
                    
                    
                    if( isset($subVenueID) && $subVenueID!=""){
                        $taskFields["is_subvenue_task"] =  1;
                        $taskFields["task_status"] = "notstarted";
                    }
                    
                    if($inspectionTypeId > 0 )
                    {
                        $taskFields['inspection_type_id'] = $inspectionTypeId;
                    }else if(is_array($taskType) && isset($taskType['id'])){
                        $taskFields['inspection_type_id'] = $taskType['id'];
                    }
                    
                    
                    if(is_array($subVenueArray) && count($subVenueArray) >0)
                    {
                        $taskFlag = true;
                        foreach ($subVenueArray as $taskSubVenueID){
                            
                            $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                            if ($task_id) {
                                
                                
                                if(isset($taskSubVenueID) && $taskSubVenueID!=""){
                                    $this->Sql_model->insertRecord("subvenues_tasks", array("taskID"=>$task_id, "subVenueID"=>$taskSubVenueID));
                                }
                                
                                if(isset($zoneID) && $zoneID!=""){
                                    $this->Sql_model->insertRecord("zone_tasks", array("taskID"=>$task_id, "zoneID"=>$zoneID));
                                }
                                
                                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
                                
                                //$this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d h:i:s', time())), array('id' => $task_id));
                                $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                                
                                
                                //$this->_data['response'] = "success";
                                // $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                                
                                if(isset($taskSubVenueID) && $taskSubVenueID!=""){
                                    $subVenueData = $this->Sql_model->get_table_colums("subvenues", "subVenue, establishmentID", " WHERE id = ".$taskSubVenueID."", true);
                                    
                                    $subVenueField = array("licenseNo"=>$companyData["license_info"], "companyID"=>$companyData["id"], "subVenue"=>$subVenueData["subVenue"]);
                                    $request = json_encode(array("SubVenues" => $subVenueField, "Type"=>"SubVenue"));
                                    $this->Sql_model->insertRecord("epermit_queue", array("request"=>$request));
                                    
                                }else{
                                    $this->Sql_model->insertRecord("epermit_queue",  array("request"=>json_encode(array("Licenses"=>array(array("licenseNo"=>$companyData["license_info"],"companyID"=>$companyData["id"])), "Type"=>"General"))));
                                    
                                }
                                
                            }else{
                                $taskFlag =  false;
                            }
                        }
                        
                        if($taskFlag){
                            $this->_data['response'] = "success";
                        }else{
                            $this->_data['response'] = "error";
                            $this->_data['msg'] = "Could not create task";
                        }
                        
                    }
                    else{
                        
                        $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                        if ($task_id) {
                            
                            if(isset($subVenueID) && $subVenueID!=""){
                                $this->Sql_model->insertRecord("subvenues_tasks", array("taskID"=>$task_id, "subVenueID"=>$subVenueID));
                            }
                            
                            $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
                            
                            //$this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d h:i:s', time())), array('id' => $task_id));
                            $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                            
                            
                            $this->_data['response'] = "success";
                            $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                            
                            if(isset($categoryData["is_dst_category"]) && $categoryData["is_dst_category"]!="" && $categoryData["is_dst_category"]==1){
                                $this->assignDSTQuestionsToTaskByClassification($task_id, $companyId, $listData['id']);
                            }
                            
                            
                            
                            if(isset($subVenueID) && $subVenueID!=""){
                                $subVenueData = $this->Sql_model->get_table_colums("subvenues", "subVenue, establishmentID", " WHERE id = ".$subVenueID."", true);
                                
                                $subVenueField = array("licenseNo"=>$companyData["license_info"], "companyID"=>$companyData["id"], "subVenue"=>$subVenueData["subVenue"]);
                                $request = json_encode(array("SubVenues" => $subVenueField, "Type"=>"SubVenue"));
                                $this->Sql_model->insertRecord("epermit_queue", array("request"=>$request));
                                
                            }else{
                                $this->Sql_model->insertRecord("epermit_queue",  array("request"=>json_encode(array("Licenses"=>array(array("licenseNo"=>$companyData["license_info"],"companyID"=>$companyData["id"])), "Type"=>"General"))));
                                
                            }
                            
                        } else {
                            $this->_data['response'] = "error";
                            $this->_data['msg'] = "Could not create task";
                        }
                        
                    }
                    
                }
                else
                {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No question list found";
                }
            }
            else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            
            
            
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    
    
    
    function createAdhocInspection_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (
            isset($parm["companyId"]) &&
            is_numeric($parm["companyId"]) &&
            isset($parm["inspectorId"]) &&
            validateUuid($parm["inspectorId"]) &&
            isset($parm["categoryId"]) &&
            is_numeric($parm["categoryId"])
            ) {
                $inspectorId = $this->getInspectorIdByUuid($parm["inspectorId"]);
                
                if($inspectorId > 0)
                {
                    $companyId = $parm["companyId"];
                    
                    $categoryId= $parm["categoryId"];
                    
                    $subVenueID = (isset($parm["subvenue_id"]) && $parm["subvenue_id"]!="")?$parm["subvenue_id"]:"";
                    $zoneID = (isset($parm["zone_id"]) && $parm["zone_id"]!="")?$parm["zone_id"]:"";
                    $inspectionTypeId = (isset($parm["inspection_type_id"]) && $parm["inspection_type_id"]!="")?$parm["inspection_type_id"]:0;
                    $subVenueArray = array();
                    
                    if($subVenueID!=""){
                        $subVenueArray =  explode(",", $subVenueID);
                    }
                    
                    $categoryData = $this->Sql_model->get_table_colums('company_types', '*', ' WHERE id='.$categoryId.'', true);
                    
                    if(isset($categoryData["id"]) && $categoryData["id"]!= "")
                    {
                        $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryData["id"].'', true);
                        $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$companyId."", true);
                        
                        $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                        $taskFields = array('company_id'=>$companyId, 'list_id'=>$listData['id'],
                            'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d H:i:s', time()), 'task_status'=>'started',
                        );
                        
                        if($inspectorId!=""){
                            $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorId."", true);
                            
                            if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                                $taskFields["group_id"] = $inspectorGroupData["group_id"];
                            }
                        }
                        
                        
                        
                        
                        if( isset($subVenueID) && $subVenueID!=""){
                            $taskFields["is_subvenue_task"] =  1;
                            $taskFields["task_status"] = "notstarted";
                        }
                        
                        if($inspectionTypeId > 0 )
                        {
                            $taskFields['inspection_type_id'] = $inspectionTypeId;
                        }else if(is_array($taskType) && isset($taskType['id'])){
                            $taskFields['inspection_type_id'] = $taskType['id'];
                        }
                        
                        
                        if(is_array($subVenueArray) && count($subVenueArray) >0)
                        {
                            $taskFlag = true;
                            foreach ($subVenueArray as $taskSubVenueID){
                                
                                $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                                if ($task_id) {
                                    
                                    
                                    if(isset($taskSubVenueID) && $taskSubVenueID!=""){
                                        $this->Sql_model->insertRecord("subvenues_tasks", array("taskID"=>$task_id, "subVenueID"=>$taskSubVenueID));
                                    }
                                    
                                    if(isset($zoneID) && $zoneID!=""){
                                        $this->Sql_model->insertRecord("zone_tasks", array("taskID"=>$task_id, "zoneID"=>$zoneID));
                                    }
                                    
                                    $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
                                    
                                    //$this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d h:i:s', time())), array('id' => $task_id));
                                    $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                                    
                                    
                                    //$this->_data['response'] = "success";
                                    // $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                                    
                                    if(isset($taskSubVenueID) && $taskSubVenueID!=""){
                                        $subVenueData = $this->Sql_model->get_table_colums("subvenues", "subVenue, establishmentID", " WHERE id = ".$taskSubVenueID."", true);
                                        
                                        $subVenueField = array("licenseNo"=>$companyData["license_info"], "companyID"=>$companyData["id"], "subVenue"=>$subVenueData["subVenue"]);
                                        $request = json_encode(array("SubVenues" => $subVenueField, "Type"=>"SubVenue"));
                                        $this->Sql_model->insertRecord("epermit_queue", array("request"=>$request));
                                        
                                    }else{
                                        $this->Sql_model->insertRecord("epermit_queue",  array("request"=>json_encode(array("Licenses"=>array(array("licenseNo"=>$companyData["license_info"],"companyID"=>$companyData["id"])), "Type"=>"General"))));
                                        
                                    }
                                    
                                }else{
                                    $taskFlag =  false;
                                }
                            }
                            
                            if($taskFlag){
                                $this->_data['response'] = "success";
                            }else{
                                $this->_data['response'] = "error";
                                $this->_data['msg'] = "Could not create task";
                            }
                            
                        }
                        else{
                            
                            $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                            if ($task_id) {
                                
                                if(isset($subVenueID) && $subVenueID!=""){
                                    $this->Sql_model->insertRecord("subvenues_tasks", array("taskID"=>$task_id, "subVenueID"=>$subVenueID));
                                }
                                
                                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
                                
                                //$this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d h:i:s', time())), array('id' => $task_id));
                                $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                                
                                
                                $this->_data['response'] = "success";
                                $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                                
                                if(isset($categoryData["is_dst_category"]) && $categoryData["is_dst_category"]!="" && $categoryData["is_dst_category"]==1){
                                    $this->assignDSTQuestionsToTaskByClassification($task_id, $companyId, $listData['id']);
                                }
                                
                                
                                
                                if(isset($subVenueID) && $subVenueID!=""){
                                    $subVenueData = $this->Sql_model->get_table_colums("subvenues", "subVenue, establishmentID", " WHERE id = ".$subVenueID."", true);
                                    
                                    $subVenueField = array("licenseNo"=>$companyData["license_info"], "companyID"=>$companyData["id"], "subVenue"=>$subVenueData["subVenue"]);
                                    $request = json_encode(array("SubVenues" => $subVenueField, "Type"=>"SubVenue"));
                                    $this->Sql_model->insertRecord("epermit_queue", array("request"=>$request));
                                    
                                }else{
                                    $this->Sql_model->insertRecord("epermit_queue",  array("request"=>json_encode(array("Licenses"=>array(array("licenseNo"=>$companyData["license_info"],"companyID"=>$companyData["id"])), "Type"=>"General"))));
                                    
                                }
                                
                            } else {
                                $this->_data['response'] = "error";
                                $this->_data['msg'] = "Could not create task";
                            }
                            
                        }
                        
                    }
                    else
                    {
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = "No question list found";
                    }
                }
                else
                {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No question list found";
                }
                
                
                
                
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            $this->output($this->_data);
            
    }
    
    function downloadPermitsByLicense_get()
    {
        $data =  $this->Sql_model->get_table_colums("epermit_queue", "*" , " WHERE request_status = 0");
        if(is_array($data) && count($data) >0)
        {
            $this->downloadPermitsByLicenseOrPermit($data);
        }
        $this->output(array("response"=>"success"));
    }
    
    function downloadPermitsByLicenseOrPermit($data)
    {
        $singlePermitLicense = array_pop($data);
        $request = json_decode($singlePermitLicense["request"], true);
        
        if($request["Type"] == "General")
        {
            $this->getPermitsForLicenseEst($request["Licenses"]);
            
        }else if($request["Type"] == "Permit")
        {
            $this->getPermitDetailFromEPermit($request["Permits"]);
            
        }else if($request["Type"] == "SubVenue"){
            $this->getPermitForSubVenues($request["SubVenues"]);
        }
        
        
        $this->Sql_model->deleteRecord("epermit_queue", array("id"=>$singlePermitLicense["id"]));
        
        if(is_array($data) && count($data) >0)
        {
            $this->downloadPermitsByLicenseOrPermit($data);
        }
    }
    
    function getPermitDetailFromEPermit($permits)
    {
        $singlePermit = array_pop($permits);
        $parameters = array("licNumber"=>$singlePermit["licenseNo"], "CompanyName"=>"", "PermitId"=>$singlePermit["PermitID"], "Issuedate"=>"", "Expirydate"=>"", "PermitType"=>"All", "permitPDF"=>1);
        $permitResponse = $this->Epermit_model->getPermitDetailByID($parameters);
        
        if(isset($permitResponse["BusinessLicense"]) && isset($permitResponse["PermitNumber"]) && $permitResponse["BusinessLicense"]!="" && $permitResponse["PermitNumber"]!="")
        {
            $StartDate =  date("Y-m-d", strtotime($permitResponse["StartDate"])); //explode("/", $permitResponse["StartDate"]);
            $EndDate= date("Y-m-d", strtotime($permitResponse["EndDate"]));//explode("/", $permitResponse["EndDate"]);
            
            $updateFields = array("permitID"=>$permitResponse["PermitNumber"],  "reportID"=>$permitResponse["ReportID"],  "permit_type"=>$permitResponse["PermitCategory"], "issue_date"=>$StartDate, "expire_date"=>$EndDate, "subVenue"=>$permitResponse["SubVenue"]);
            
            if(isset($permitResponse["Latitude"]) && $permitResponse["Latitude"]!="" && isset($permitResponse["Longitude"]) && $permitResponse["Longitude"]!="")
            {
                $updateFields["latitude"] = $permitResponse["Latitude"];
                $updateFields["longitude"] = $permitResponse["Longitude"];
            }
            
            if(isset($permitResponse["permit_url"]) && $permitResponse["permit_url"]!="")
            {
                $updateFields["permit_url"] = $permitResponse["permit_url"];
            }
            
            $this->Sql_model->updateRecord("e_permits", $updateFields, array("permitID"=>$singlePermit["PermitID"], "establishmentID"=>$singlePermit["companyID"]));
        }
        
        if(is_array($permits) && count($permits) >0)
        {
            $this->getPermitDetailFromEPermit($permits);
        }
        
    }
    
    
    function getPermitsForLicenseEst($licenseList)
    {
        
        if (is_array($licenseList) && count($licenseList) >0)
        {
            $start_date =  date('d/m/Y',strtotime(date("Y-m-d", time()) . " - 365 day"));
            $expiry_date =  date('d/m/Y',strtotime(date("Y-m-d", time()) . " + 365 day"));
            $parameters = array( "Issuedate"=>$start_date, "Expirydate"=>$expiry_date, "Licenses"=>$licenseList, "PermitType"=>"All", "IncludeExpired"=>"No");
            $response = $this->Epermit_model->getPermitsForLicenseEstablishments($parameters);
            
        }
        
    }
    
    function getPermitForSubVenues($subVenues)
    {
        
        if (is_array($subVenues) && count($subVenues) >0)
        {
            $start_date =  date('d/m/Y',strtotime(date("Y-m-d", time()) . " - 365 day"));
            $expiry_date =  date('d/m/Y',strtotime(date("Y-m-d", time()) . " + 365 day"));
            $parameters = array( "Issuedate"=>$start_date, "Expirydate"=>$expiry_date, "Licenses"=>$subVenues, "PermitType"=>"All", "IncludeExpired"=>"Yes");
            $response = $this->Epermit_model->getPermitsForLicenseEstablishments($parameters);
            
        }
        
    }
    
    function createAdhocCoInspection_get()
    {
        if ($this->input->get('companyId', true)  && is_numeric($this->input->get('companyId', true) ) && $this->input->get('inspectorId', true)  && $this->input->get('categoryId', true) && is_numeric($this->input->get('categoryId', true))) {
            $companyId = $this->input->get('companyId', true);
            $ownerID = (isset($_GET["ownerID"]) && $_GET["ownerID"]!="" && validateUuid($_GET["ownerID"]))? $this->getInspectorIdByUuid($this->input->get('ownerID', true)):"";
            $inspectorIds = explode(",",$this->input->get('inspectorId', true));
            $categoryId= $this->input->get('categoryId', true);
            
            $categoryData = $this->Sql_model->get_table_colums('company_types', '*', ' WHERE id='.$categoryId.'', true);
            $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryData["id"].'', true);
            $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$companyId."", true);
            $subVenueID = (isset($_GET["subvenue_id"]) && $_GET["subvenue_id"]!="")?$this->input->get('subvenue_id', true):"";
            $inspectionTypeId = (isset($_GET["inspection_type_id"]) && $_GET["inspection_type_id"]!="")?$this->input->get('inspection_type_id', true):0;
            
            
            
            
            $subVenueArray = array();
            
            if($subVenueID!=""){
                $subVenueArray =  explode(",", $subVenueID);
            }
            
            if(is_array($listData) && count($listData)>0)
            {
                
                $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                $taskFields = array('company_id'=>$companyId, 'list_id'=>$listData['id'],
                    'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d H:i:s', time()), 'task_status'=>'started', 'inspection_type'=>'co-inspection'
                );
                
                if(isset($inspectorIds[0]) && $inspectorIds[0]!="" && $this->getInspectorIdByUuid($inspectorIds[0]) > 0 ){
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$this->getInspectorIdByUuid($inspectorIds[0])."", true);
                    
                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $taskFields["group_id"] = $inspectorGroupData["group_id"];
                    }
                }
                
                
                if(  isset($subVenueID) && $subVenueID!=""){
                    $taskFields["is_subvenue_task"] =  1;
                    $taskFields["task_status"] = "notstarted";
                }
                
                
                if($inspectionTypeId > 0)
                {
                    $taskFields['inspection_type_id']= $inspectionTypeId;
                    
                }else  if(is_array($taskType) && isset($taskType['id']))
                {
                    $taskFields['inspection_type_id'] = $taskType['id'];
                }
                
                
                if(is_array($subVenueArray) && count($subVenueArray) >0)
                {
                    $taskFlag = true;
                    foreach ($subVenueArray as $taskSubVenueID){
                        
                        $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                        if ($task_id) {
                            
                            if(isset($taskSubVenueID) && $taskSubVenueID!=""){
                                $this->Sql_model->insertRecord("subvenues_tasks", array("taskID"=>$task_id, "subVenueID"=>$taskSubVenueID));
                            }
                            
                            
                            foreach($inspectorIds as $inspectorId)
                            {
                                $inspectorId =  $this->getInspectorIdByUuid($inspectorId);
                                
                                $owner=0;
                                if($ownerID==$inspectorId){
                                    $owner = 1;
                                }
                                
                                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId, "owner"=>$owner));
                            }
                            //$this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d h:i:s', time())), array('id' => $task_id));
                            //$this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                            
                            
                            
                            // $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                            if(isset($taskSubVenueID) && $taskSubVenueID!=""){
                                $subVenueData = $this->Sql_model->get_table_colums("subvenues", "subVenue, establishmentID", " WHERE id = ".$taskSubVenueID."", true);
                                
                                $subVenueField = array("licenseNo"=>$companyData["license_info"], "companyID"=>$companyData["id"], "subVenue"=>$subVenueData["subVenue"]);
                                $request = json_encode(array("SubVenues" => $subVenueField, "Type"=>"SubVenue"));
                                $this->Sql_model->insertRecord("epermit_queue", array("request"=>$request));
                                
                            }else{
                                $this->Sql_model->insertRecord("epermit_queue",  array("request"=>json_encode(array("Licenses"=>array(array("licenseNo"=>$companyData["license_info"],"companyID"=>$companyData["id"])), "Type"=>"General"))));
                                
                            }
                        }else{
                            $taskFlag = false;
                        }
                    }
                    
                    if($taskFlag){
                        $this->_data['response'] = "success";
                    }else{
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = "Could not create task";
                    }
                    
                }else{
                    
                    $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                    if ($task_id) {
                        
                        if(isset($subVenueID) && $subVenueID!=""){
                            $this->Sql_model->insertRecord("subvenues_tasks", array("taskID"=>$task_id, "subVenueID"=>$subVenueID));
                        }
                        
                        foreach($inspectorIds as $inspectorId)
                        {
                            $inspectorId = $this->getInspectorIdByUuid($inspectorId);
                            $owner=0;
                            if($ownerID==$inspectorId){
                                $owner = 1;
                            }
                            $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId, "owner"=>$owner));
                        }
                        //$this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d h:i:s', time())), array('id' => $task_id));
                        //$this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                        
                        $this->_data['response'] = "success";
                        $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                        
                        
                        if(isset($categoryData["is_dst_category"]) && $categoryData["is_dst_category"]!="" && $categoryData["is_dst_category"]==1){
                            $this->assignDSTQuestionsToTaskByClassification($task_id, $companyId, $listData['id']);
                        }
                        
                        if(isset($subVenueID) && $subVenueID!=""){
                            $subVenueData = $this->Sql_model->get_table_colums("subvenues", "subVenue, establishmentID", " WHERE id = ".$subVenueID."", true);
                            
                            $subVenueField = array("licenseNo"=>$companyData["license_info"], "companyID"=>$companyData["id"], "subVenue"=>$subVenueData["subVenue"]);
                            $request = json_encode(array("SubVenues" => $subVenueField, "Type"=>"SubVenue"));
                            $this->Sql_model->insertRecord("epermit_queue", array("request"=>$request));
                            
                        }else{
                            $this->Sql_model->insertRecord("epermit_queue",  array("request"=>json_encode(array("Licenses"=>array(array("licenseNo"=>$companyData["license_info"],"companyID"=>$companyData["id"])), "Type"=>"General"))));
                            
                        }
                        
                        
                    }
                    else {
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = "Could not create task";
                    }
                    
                }
                
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No question list found";
            }
            
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    function createAdhocCoInspection_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (
            isset($parm["companyId"])  &&
            is_numeric($parm["companyId"]) &&
            isset($parm["inspectorId"]) &&
            $parm["inspectorId"]!="" &&
            isset($parm["categoryId"]) &&
            is_numeric($parm["categoryId"])
            )
        {
            $companyId = $parm["companyId"];
            $ownerID = (isset($parm["ownerID"]) && $parm["ownerID"]!="" && validateUuid($parm["ownerID"]))?$this->getInspectorIdByUuid($parm["ownerID"]):"";
            $inspectorIds = explode(",",$parm["inspectorId"]);
            $categoryId= $parm["categoryId"];
            
            $categoryData = $this->Sql_model->get_table_colums('company_types', '*', ' WHERE id='.$categoryId.'', true);
            $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryData["id"].'', true);
            $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$companyId."", true);
            $subVenueID = (isset($parm["subvenue_id"]) && $parm["subvenue_id"]!="")?$parm["subvenue_id"]:"";
            $inspectionTypeId = (isset($parm["inspection_type_id"]) && $parm["inspection_type_id"]!="")?$parm["inspection_type_id"]:0;
            
            
            
            
            $subVenueArray = array();
            
            if($subVenueID!=""){
                $subVenueArray =  explode(",", $subVenueID);
            }
            
            if(is_array($listData) && count($listData)>0)
            {
                
                $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                $taskFields = array('company_id'=>$companyId, 'list_id'=>$listData['id'],
                    'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d H:i:s', time()), 'task_status'=>'started', 'inspection_type'=>'co-inspection'
                );
                
                if(isset($inspectorIds[0]) && $inspectorIds[0]!="" && $this->getInspectorIdByUuid($inspectorIds[0]) > 0){
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$this->getInspectorIdByUuid($inspectorIds[0])."", true);
                    
                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $taskFields["group_id"] = $inspectorGroupData["group_id"];
                    }
                }
                
                
                if(  isset($subVenueID) && $subVenueID!=""){
                    $taskFields["is_subvenue_task"] =  1;
                    $taskFields["task_status"] = "notstarted";
                }
                
                
                if($inspectionTypeId > 0)
                {
                    $taskFields['inspection_type_id']= $inspectionTypeId;
                    
                }else  if(is_array($taskType) && isset($taskType['id']))
                {
                    $taskFields['inspection_type_id'] = $taskType['id'];
                }
                
                
                if(is_array($subVenueArray) && count($subVenueArray) >0)
                {
                    $taskFlag = true;
                    foreach ($subVenueArray as $taskSubVenueID){
                        
                        $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                        if ($task_id) {
                            
                            if(isset($taskSubVenueID) && $taskSubVenueID!=""){
                                $this->Sql_model->insertRecord("subvenues_tasks", array("taskID"=>$task_id, "subVenueID"=>$taskSubVenueID));
                            }
                            
                            
                            foreach($inspectorIds as $inspectorId)
                            {
                                
                                $inspectorId = $this->getInspectorIdByUuid($inspectorId);
                                $owner=0;
                                if($ownerID==$inspectorId){
                                    $owner = 1;
                                }
                                
                                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId, "owner"=>$owner));
                            }
                            //$this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d h:i:s', time())), array('id' => $task_id));
                            //$this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                            
                            
                            
                            // $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                            if(isset($taskSubVenueID) && $taskSubVenueID!=""){
                                $subVenueData = $this->Sql_model->get_table_colums("subvenues", "subVenue, establishmentID", " WHERE id = ".$taskSubVenueID."", true);
                                
                                $subVenueField = array("licenseNo"=>$companyData["license_info"], "companyID"=>$companyData["id"], "subVenue"=>$subVenueData["subVenue"]);
                                $request = json_encode(array("SubVenues" => $subVenueField, "Type"=>"SubVenue"));
                                $this->Sql_model->insertRecord("epermit_queue", array("request"=>$request));
                                
                            }else{
                                $this->Sql_model->insertRecord("epermit_queue",  array("request"=>json_encode(array("Licenses"=>array(array("licenseNo"=>$companyData["license_info"],"companyID"=>$companyData["id"])), "Type"=>"General"))));
                                
                            }
                        }else{
                            $taskFlag = false;
                        }
                    }
                    
                    if($taskFlag){
                        $this->_data['response'] = "success";
                    }else{
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = "Could not create task";
                    }
                    
                }else{
                    
                    $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                    if ($task_id) {
                        
                        if(isset($subVenueID) && $subVenueID!=""){
                            $this->Sql_model->insertRecord("subvenues_tasks", array("taskID"=>$task_id, "subVenueID"=>$subVenueID));
                        }
                        
                        foreach($inspectorIds as $inspectorId)
                        {
                            $inspectorId = $this->getInspectorIdByUuid($inspectorId);
                            $owner=0;
                            if($ownerID==$inspectorId){
                                $owner = 1;
                            }
                            $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId, "owner"=>$owner));
                        }
                        //$this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d h:i:s', time())), array('id' => $task_id));
                        //$this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                        
                        $this->_data['response'] = "success";
                        $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                        
                        
                        if(isset($categoryData["is_dst_category"]) && $categoryData["is_dst_category"]!="" && $categoryData["is_dst_category"]==1){
                            $this->assignDSTQuestionsToTaskByClassification($task_id, $companyId, $listData['id']);
                        }
                        
                        if(isset($subVenueID) && $subVenueID!=""){
                            $subVenueData = $this->Sql_model->get_table_colums("subvenues", "subVenue, establishmentID", " WHERE id = ".$subVenueID."", true);
                            
                            $subVenueField = array("licenseNo"=>$companyData["license_info"], "companyID"=>$companyData["id"], "subVenue"=>$subVenueData["subVenue"]);
                            $request = json_encode(array("SubVenues" => $subVenueField, "Type"=>"SubVenue"));
                            $this->Sql_model->insertRecord("epermit_queue", array("request"=>$request));
                            
                        }else{
                            $this->Sql_model->insertRecord("epermit_queue",  array("request"=>json_encode(array("Licenses"=>array(array("licenseNo"=>$companyData["license_info"],"companyID"=>$companyData["id"])), "Type"=>"General"))));
                            
                        }
                        
                        
                    }
                    else {
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = "Could not create task";
                    }
                    
                }
                
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No question list found";
            }
            
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    function createUnLicensedEstablishment_get()
    {
        if ($this->input->get('companyName', true) && $this->input->get('companyName_Arb', true) && $this->input->get('address', true) && $this->input->get('categoryID', true) && is_numeric($this->input->get('categoryID', true)) && $this->input->get('inspectorID', true) && validateUuid($this->input->get('inspectorID', true))) {
            $companyName = $this->input->get('companyName', true);
            $companyName_Arb = $this->input->get('companyName_Arb', true);
            $address = $this->input->get('address', true);
            $categoryID = $this->input->get('categoryID', true);
            $latitude = $this->input->get('latitude', true);
            $longitude = $this->input->get('longitude', true);
            
            $inspectorID = $this->getInspectorIdByUuid($this->input->get('inspectorID', true));
            
            $fieldArray = array("company_name"=>$companyName, "company_name_arabic"=>$companyName_Arb, "address"=>$address, "latitude"=>$latitude, "longitude"=>$longitude, "sync_with_vms"=>0);
            $companyID = $this->Sql_model->insertRecord("companies", $fieldArray);
            if($companyID)
            {
                $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryID.'', true);
                if(is_array($listData) && count($listData)>0)
                {
                    
                    $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                    $taskFields = array('company_id'=>$companyID, 'list_id'=>$listData['id'],
                        'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d h:i:s', time()), 'task_status'=>'started',
                    );
                    
                    if($inspectorID!=""){
                        $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                        
                        if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                            $taskFields["group_id"] = $inspectorGroupData["group_id"];
                        }
                    }
                    
                    
                    
                    
                    if(is_array($taskType) && isset($taskType['id']))
                        $taskFields['inspection_type_id'] = $taskType['id'];
                        
                        $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                        if ($task_id) {
                            
                            $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorID));
                            $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorID));
                            
                            $InstaskRecord = $this->Sql_model->get_table_colums("inspector_current_task", "id", " WHERE inspectorID=".$inspectorID."", true);
                            
                            if(is_array($InstaskRecord) && count($InstaskRecord)>0)
                            {
                                $this->Sql_model->updateRecord('inspector_current_task', array("companyID"=>$companyID), array('id'=>$InstaskRecord["id"]));
                            }
                            else
                            {
                                $this->Sql_model->insertRecord('inspector_current_task', array("companyID"=>$companyID, "inspectorID"=>$inspectorID, "type"=>"task", "taskID"=>0, "onWayTimestamp"=>0));
                                
                            }
                            $this->_data['response'] = "success";
                            $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                            
                        } else {
                            $this->_data['response'] = "error";
                            $this->_data['msg'] = "Could not create task";
                        }
                }
                else
                {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No question list found";
                }
                
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "There is something wrong.";
            }
            
            
            
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    function createUnLicensedEstablishment_post()
    {
        
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        if (
            isset($data["companyName"])
            && $data["companyName"]!= ""
            && isset($data["companyName_Arb"])
            && $data["companyName_Arb"]!= ""
            && isset($data["address"])
            && $data["address"]!= ""
            && isset($data["categoryID"])
            && $data["categoryID"]!= ""
            && is_numeric($data["categoryID"])
            && isset($data["inspectorID"])
            && $data["inspectorID"]!= ""
            && validateUuid($data["inspectorID"])
            
            )
            
        {
            $activityCodeList = array();
            $company_type =  (isset($data["company_type"]) && trim($data["company_type"])!= "")?  customSanitize(trim($data["company_type"])):"";
            $company_name =  (isset($data["companyName"]) && trim($data["companyName"])!= "")?  customSanitize(trim($data["companyName"])):"";
            $company_name_arabic =  (isset($data["companyName_Arb"]) && trim($data["companyName_Arb"])!= "")?  customSanitize(trim($data["companyName_Arb"])):"";
            $phono_no =  (isset($data["phono_no"]) && trim($data["phono_no"])!= "")?  customSanitize(trim($data["phono_no"])):"";
            $email =  (isset($data["email"]) && trim($data["email"])!= "")?  customSanitize(trim($data["email"])):"";
            $activity_codes =  (isset($data["activity_codes"]) && trim($data["activity_codes"])!= "")?  customSanitize(trim($data["activity_codes"])):"";
            $address =  (isset($data["address"]) && trim($data["address"])!= "")?  customSanitize(trim($data["address"])):"";
            $latitude =  (isset($data["latitude"]) && trim($data["latitude"])!= "")?  customSanitize(trim($data["latitude"])):0;
            $longitude =  (isset($data["longitude"]) && trim($data["longitude"])!= "")? customSanitize(trim($data["longitude"])):0;
            $license_number =  (isset($data["license_number"]) && trim($data["license_number"])!= "")?  customSanitize(trim($data["license_number"])):"";
            $license_issue_date =  (isset($data["license_issue_date"]) && trim($data["license_issue_date"])!= "" && validateDate($data["license_issue_date"]))?  customSanitize(trim($data["license_issue_date"])):"";
            $license_expiry_date =  (isset($data["license_expiry_date"]) && trim($data["license_expiry_date"])!= "" && validateDate($data["license_expiry_date"]))?  customSanitize(trim($data["license_expiry_date"])):"";
            $zone_id =  (isset($data["zone_id"]) && trim($data["zone_id"])!= "" && is_numeric($data["zone_id"]))?  customSanitize(trim($data["zone_id"])):0;
            
            $parameters["company_name"] =  $company_name;
            $parameters["company_name_arabic"] =  $company_name_arabic;
            $parameters["address"] =  $address;
            $parameters["phone_no"] =  $phono_no;
            $parameters["email_address"] =  $email;
            $parameters["latitude"] =  $latitude;
            $parameters["longitude"] =  $longitude;
            $parameters["establishment_type"] = ($company_type == "free_zone")?"free_zone":"Unlicensed";
            
            
            
            $categoryID =  (isset($data["categoryID"]) && trim($data["categoryID"])!= "" && is_numeric($data["categoryID"]))?  customSanitize(trim($data["categoryID"])):"";
            $inspectorID = $this->getInspectorIdByUuid($data["inspectorID"]);
            
            
            if($zone_id!= "" && $zone_id > 0)
            {
                $parameters["zone_id"] = $zone_id;
            }
            
            
            
            if($license_number!= "")
            {
                $parameters["license_info"] =  $license_number;
            }
            
            if($license_issue_date!= "")
            {
                $parameters["license_issue_date"] =  $license_issue_date;
            }
            
            if($license_expiry_date!= "")
            {
                $parameters["license_expire_date"] =  $license_expiry_date;
            }
            
            if($activity_codes!= "")
            {
                $activityCodeList = explode(",", $activity_codes);
                
            }
            
            
            $companyDetails = array();
            $clauseQuery =  "";
            if($company_type == "free_zone")
            {
                $clauseQuery = "  where company_name = N'".$company_name."' AND  company_name_arabic = N'".$company_name_arabic."' AND  license_info = '".$license_number."'";
                $companyDetails = $this->Sql_model->get_table_colums("companies", "id",  $clauseQuery, true);
            }else {
                $clauseQuery = " where company_name = N'".$company_name."' AND  company_name_arabic = N'".$company_name_arabic."' AND  email_address = '".$email."'";
                
                $companyDetails = $this->Sql_model->get_table_colums("companies", "id",  $clauseQuery, true);
            }
            
            
            
            $companyID = 0;
            
            if(isset($companyDetails["id"]) && $companyDetails["id"]!= "" && $companyDetails["id"] > 0)
            {
                $companyID =  $companyDetails["id"];
            }
            
            if($companyID > 0)
            {
                $parameters["sync_with_vms"] = 0;
                $this->Sql_model->updateRecord('companies', $parameters, array('id' =>$companyID));
            }else
            {
                $parameters["sync_with_vms"] = 0;
                $companyID = $this->Sql_model->insertRecord('companies', $parameters);
            }
            
            
            
            
            if($companyID)
            {
                
                if(is_array($activityCodeList) && count($activityCodeList) > 0)
                {
                    foreach ( $activityCodeList as $activityId)
                    {
                        
                        $acData = $this->Sql_model->get_table_colums("company_activity_code", "id",  " WHERE company_id = ".$companyID." AND activity_id = ".$activityId."", true);
                        
                        
                        if(!isset($acData["id"]))
                        {
                            $this->Sql_model->insertRecord('company_activity_code', array("company_id"=>$companyID, "activity_id"=>$activityId));
                        }
                        
                    }
                }
                
                $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryID.'', true);
                if(is_array($listData) && count($listData)>0)
                {
                    
                    $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                    $taskFields = array('company_id'=>$companyID, 'list_id'=>$listData['id'],
                        'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d h:i:s', time()), 'task_status'=>'started',
                    );
                    
                    if($inspectorID!=""){
                        $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                        
                        if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                            $taskFields["group_id"] = $inspectorGroupData["group_id"];
                        }
                    }
                    
                    
                    
                    
                    if(is_array($taskType) && isset($taskType['id']))
                        $taskFields['inspection_type_id'] = $taskType['id'];
                        
                        $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                        if ($task_id) {
                            
                            $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorID));
                            $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorID));
                            
                            $InstaskRecord = $this->Sql_model->get_table_colums("inspector_current_task", "id", " WHERE inspectorID=".$inspectorID."", true);
                            
                            if(is_array($InstaskRecord) && count($InstaskRecord)>0)
                            {
                                $this->Sql_model->updateRecord('inspector_current_task', array("companyID"=>$companyID), array('id'=>$InstaskRecord["id"]));
                            }
                            else
                            {
                                $this->Sql_model->insertRecord('inspector_current_task', array("companyID"=>$companyID, "inspectorID"=>$inspectorID, "type"=>"task", "taskID"=>0, "onWayTimestamp"=>0));
                                
                            }
                            $this->_data['response'] = "success";
                            $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                            
                        } else {
                            $this->_data['response'] = "error";
                            $this->_data['msg'] = "Could not create task";
                        }
                }
                else
                {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No question list found";
                }
                
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "There is something wrong.";
            }
            
            
            
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    function getEstablishmentViolationHistory_get()
    {
        if ($this->input->get('companyId', true) && is_numeric($this->input->get('companyId', true)) && $this->input->get('licenseNo', true) && is_numeric($this->input->get('licenseNo', true))) {
            $licenseNo = (isset($_GET["licenseNo"]) && $_GET["licenseNo"]!="" && is_numeric($_GET["licenseNo"]))?customSanitize($this->input->get('licenseNo', true)):"";
            if($licenseNo!="")
            {
                $this->_data  = $this->Vms_model->GetInspectionDetails($licenseNo);
            }else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function getEstablishmentViolationHistory_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        if (isset($data["companyId"]) && is_numeric($data["companyId"]) && isset($data["licenseNo"]) && is_numeric($data["licenseNo"]))
        {
            $licenseNo = (isset($data["licenseNo"]) && $data["licenseNo"]!="" &&  is_numeric($data["licenseNo"]) )?$data["licenseNo"]:"";
            if($licenseNo!="")
            {
                $this->_data  = $this->Vms_model->GetInspectionDetails($licenseNo);
            }else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    
    function getEstablishmentWarningHistory_get()
    {
        if ($this->input->get('companyId', true) && is_numeric($this->input->get('companyId', true))) {
            $companyId = (isset($_GET["companyId"]) && $_GET["companyId"]!="" && is_numeric($_GET["companyId"]))?customSanitize($this->input->get('companyId', true)):"";
            //$licenseNo =$this->input->get('licenseNo', true);
            
            if($companyId!="")
            {
                $data   = $this->User_model->getEstablishmentWarningHistory($companyId);
                
                if(is_array($data) && count($data)>0)
                {
                    $this->_data['response'] = "success";
                    $this->_data['data'] = $data;
                }
                else
                {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No record found.";
                }
            }else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function getCompaniesActivityDump_get()
    {
        $this->_data =  $this->User_model->getcompaniesdump();
        $whiteList = array("is_selected");
        $this->output($this->_data, true, $whiteList);
    }
    
    function getCompaniesDump_get()
    {
        $start =  ($this->input->get("start", true))?customSanitize($this->input->get("start", true)):0;
        $limit = ($this->input->get("limit", true))?customSanitize($this->input->get("limit", true)):1000;
        
        $this->_data["total_records"] =  $this->Sql_model->countRecord("companies", "id");
        $this->_data["data"] =  $this->User_model->getCompaniesByLimit($start, $limit);
        $this->output($this->_data);
    }
    
    function getQListDump_get()
    {
        $this->_data =  $this->User_model->getQListDump();
        $this->output($this->_data);
    }
    
    
    function requestToCreateNonPermitAdhocInspection_get()
    {
        
        if($this->input->get("company_id", true) && is_numeric($this->input->get("company_id", true)) && $this->input->get("inspector_id", true) && validateUuid($this->input->get("inspector_id")) && $this->input->get("category_id", true) && is_numeric($this->input->get("category_id")))
        {
            
            $company_id = (isset($_GET["company_id"]) && $_GET["company_id"]!="" && is_numeric($_GET["company_id"]))?customSanitize($this->input->get("company_id", true)):"" ;
            $inspector_id = (isset($_GET["inspector_id"]) && $_GET["inspector_id"]!="" && validateUuid($_GET["inspector_id"]))?$this->getInspectorIdByUuid(
                customSanitize($this->input->get("inspector_id", true))):"";
                $category_id = (isset($_GET["category_id"]) && $_GET["category_id"]!="" && is_numeric($_GET["category_id"]))?customSanitize($this->input->get("category_id", true)):"" ;
                if($company_id!="" && $inspector_id!="" && $category_id!="")
                {
                    $requestToken = bin2hex(openssl_random_pseudo_bytes(32));
                    $fieldArray = array("companyID"=>$company_id, "inspectorID"=>$inspector_id, "categoryID"=>$category_id, "requestToken"=>$requestToken);
                    $requestID = $this->Sql_model->insertRecord("non_permit_requests", $fieldArray);
                    $baseurl = SITE_URL;
                    if($requestID)
                    {
                        $insHosData = $this->Sql_model->get_table_colums("inspectors", "hos_id, first_name", " WHERE id = ".$inspector_id."", true);
                        $categoryData = $this->Sql_model->get_table_colums("company_types", "*", " WHERE id = ".$category_id."", true);
                        $estData = $this->Sql_model->get_table_colums("companies", "company_name, company_name_arabic", " WHERE id = ".$company_id."", true);
                        
                        if(is_array($insHosData) && count($insHosData)>0 && $insHosData["hos_id"] > 0)
                        {
                            
                            $hosData = $this->Sql_model->get_table_colums("inspection_hos", "id, full_name, email", " WHERE id = ".$insHosData["hos_id"]."", true);
                            
                            if(is_array($hosData) && count($hosData)>0)
                            {
                                
                                $data = array("company"=>$estData, "inspector"=>$insHosData, "category"=>$categoryData , "site_url"=>$baseurl, "token"=>$requestToken );
                                
                                //$msg = 'Grant permission for non permit establishment <br> <a href="'.$baseurl.'secure_route/grant_permissions/?token='.$requestToken.'&status=approved">Accept</a> &nbsp; <a href="'.$baseurl.'secure_route/grant_permissions/?token='.$requestToken.'&status=rejected">Reject</a> ';
                                
                                
                                
                                
                                
                                //$hosData["email"]
                                $this->load->library('email');
                                $subject = "Inspection Request - طلب تفتيش";
                                $message =$this->load->view('non_permit_template',$data,TRUE);
                                
                                $result = $this->email
                                ->from(FROM_EMAIL)
                                ->to($hosData["email"])
                                ->subject($subject)
                                ->message($message)
                                ->send();
                                
                                
                                
                                if($result)
                                {
                                    $this->_data["response"] = "success";
                                }else{
                                    $this->_data["response"] = "error";
                                    $this->_data["msg"] =  "There is something wrong";
                                }
                            }else{
                                
                                $this->_data["response"] = "error";
                                $this->_data["msg"] = "No HOS found";
                            }
                            
                            
                        }
                        else
                        {
                            $this->_data["response"] = "error";
                            $this->_data["msg"] = "No HOS found";
                        }
                        
                    }
                    else
                    {
                        $this->_data["response"] = "error";
                        $this->_data["msg"] = "Bad request";
                    }
                    
                }else{
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "Mandatory fields are missing";
                }
                
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function getNotifications_get()
    {
        if($this->input->get("user_id",true) && validateUuid($this->input->get("user_id", true)))
        {
            $user_ID = $this->getInspectorIdByUuid($this->input->get("user_id",true));
            $data = $this->User_model->getusernotifications($user_ID);
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }else{
                $this->_data["response"] = "error";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function getNotifications_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if( isset($parm["user_id"]) &&
            validateUuid($parm["user_id"])
            )
        {
            $user_ID = $this->getInspectorIdByUuid($parm["user_id"]);
            $data = $this->User_model->getusernotifications($user_ID);
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }else{
                $this->_data["response"] = "error";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function updateInspectorProfile_get()
    {
        if($this->input->get("user_id", true) && validateUuid($this->input->get("user_id", true)) && $this->input->get("username", true) )
        {
            $user_ID =  $this->getInspectorIdByUuid(customSanitize($this->input->get("user_id", true)));
            
            if($user_ID > 0)
            {
                $username =   customSanitize($this->input->get("username", true));
                $email = "";
                $EmailData = array();
                
                $fieldArray = array("username"=>$username);
                
                
                if($this->input->get("full_name", true)  && $this->input->get("full_name", true)!="" && preg_match('/^[0-9a-z,]+$/i', $this->input->get("full_name", true)) ){
                    $fieldArray["first_name"] = customSanitize($this->input->get("full_name", true));
                }
                
                if($this->input->get("email", true)  && $this->input->get("email", true)!="" && filter_var($this->input->get("email", true), FILTER_VALIDATE_EMAIL)){
                    $email =   customSanitize($this->input->get("email", true));
                    $fieldArray["email"] =  $email ;
                    $EmailData = $this->Sql_model->get_table_colums("inspectors", "id", " WHERE  email = '".$email."'  AND id != ".$user_ID."", true);
                    
                }
                /*
                 if( $this->input->get("contact_no", true)!="" && is_numeric(this->input->get("contact_no", true))){
                 $fieldArray["contact_no"] = customSanitize($this->input->get("contact_no", true));
                 }
                 */
                
                $usernameData = $this->Sql_model->get_table_colums("inspectors", "id", " WHERE  username = '".$username."'  AND id != ".$user_ID."", true);
                
                if(is_array($EmailData) && count($EmailData) > 0 )
                {
                    $this->_data['response'] = "error";
                    $this->_data['error_code'] = 508;
                }else  if(is_array($usernameData) && count($usernameData) > 0 )
                {
                    $this->_data['response'] = "error";
                    $this->_data['error_code'] = 507;
                }
                else if($this->Sql_model->updateRecord("inspectors", $fieldArray, array("id"=>$user_ID)))
                {
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] = "error";
                }
            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            
        }
        else{
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function updateInspectorProfile_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        if(isset($data["user_id"]) && $data["user_id"]!="" && validateUuid($data["user_id"]) && isset($data["username"]) )
        {
            $user_ID =   $this->getInspectorIdByUuid($data["user_id"]);
            
            if($user_ID > 0 )
            {
                $username =   decryptByPrivateKey($data["username"]);
                $email = "";
                $EmailData = array();
                
                $fieldArray = array("username"=>$username);
                
                
                if(isset($data["full_name"]) && $data["full_name"]!=""){
                    $fieldArray["first_name"] = $data["full_name"];
                }
                
                if(isset($data["email"])  && $data["email"]!=""){
                    $email =   $data["email"];
                    $fieldArray["email"] = $data["email"];
                    $EmailData = $this->Sql_model->get_table_colums("inspectors", "id", " WHERE  email = '".$email."'  AND id != ".$user_ID."", true);
                    
                }
                
                if($data["contact_no"]  && $data["contact_no"]!=""){
                    $fieldArray["contact_no"] = $data["contact_no"];
                }
                
                
                $usernameData = $this->Sql_model->get_table_colums("inspectors", "id", " WHERE  username = '".$username."'  AND id != ".$user_ID."", true);
                
                if(is_array($EmailData) && count($EmailData) > 0 )
                {
                    $this->_data['response'] = "error";
                    $this->_data['error_code'] = 508;
                }else  if(is_array($usernameData) && count($usernameData) > 0 )
                {
                    $this->_data['response'] = "error";
                    $this->_data['error_code'] = 507;
                }
                else if($this->Sql_model->updateRecord("inspectors", $fieldArray, array("id"=>$user_ID)))
                {
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] = "error";
                }
            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            
        }
        else{
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function changePassword_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        if(isset($data["user_id"]) && $data["user_id"]!="" && validateUuid($data["user_id"])  && isset($data["old_password"]) && $data["old_password"]!="" && isset($data["new_password"]) && $data["new_password"]!="")
        {
            $user_id =  $this->getInspectorIdByUuid($data["user_id"]); //$this->input->get("user_id", true);
            $old_password =  decryptByPrivateKey($data["old_password"]); //$this->input->get("old_password", true);
            $new_password =   decryptByPrivateKey($data["new_password"]);//$this->input->get("new_password", true);
            $old_password =  md5($old_password);
            
            $insData = $this->Sql_model->get_table_colums("inspectors", "id", " WHERE  password ='".$old_password."'  AND id = ".$user_id."", true);
            
            if(is_array($insData) && count($insData)>0)
            {
                if($this->Sql_model->updateRecord("inspectors", array("password"=>md5($new_password)), array("id"=>$user_id))){
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["error"];
                }
            }else{
                $this->_data["response"] = "error";
                $this->_data["error_code"] =  "Incorrect password";
            }
        }
        else{
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function changePassword_get()
    {
        if($this->input->get("user_id", true) && validateUuid($this->input->get("user_id", true) ) && $this->input->get("old_password", true) && $this->input->get("new_password", true))
        {
            $user_id = $this->getInspectorIdByUuid($this->input->get("user_id", true));
            $old_password = $this->input->get("old_password", true);
            $new_password = $this->input->get("new_password", true);
            $old_password =  md5($old_password);
            
            $insData = $this->Sql_model->get_table_colums("inspectors", "id", " WHERE  password ='".$old_password."'  AND id = ".$user_id."", true);
            
            if(is_array($insData) && count($insData)>0)
            {
                if($this->Sql_model->updateRecord("inspectors", array("password"=>md5($new_password)), array("id"=>$user_id))){
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["error"];
                }
            }else{
                $this->_data["response"] = "error";
                $this->_data["error_code"] =  "Incorrect password";
            }
        }
        else{
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function setInspectorInActiveDuration_get()
    {
        if($this->input->get("user_id", true) && validateUuid($this->input->get("user_id", true)) && $this->input->get("start_date", true) && validateDate($_GET["start_date"]) && $this->input->get("end_date", true) && validateDate($_GET["end_date"]))
        {
            $inactive_note = "";
            $user_ID = $this->getInspectorIdByUuid($this->input->get("user_id", true));
            $start_date = $this->input->get("start_date", true);
            $end_date = $this->input->get("end_date", true);
            
            if($this->input->get("inactive_note", true)){
                $inactive_note = $this->input->get("inactive_note", true);
            }
            
            if($this->Sql_model->updateRecord("inspectors", array("inactive_sdate"=>$start_date, "inactive_edate"=>$end_date, "inactive_note"=>$inactive_note), array("id"=>$user_ID))){
                $this->_data["response"] = "success";
            }
            else {
                $this->_data["error"];
            }
            
        }
        else{
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
        
    }
    
    function markAsReadNotifications_get()
    {
        if($this->input->get("user_id", true) && validateUuid($this->input->get("user_id")))
        {
            $notification_id = "";
            $user_id = $this->getInspectorIdByUuid( $this->input->get("user_id", true)) ;
            $fieldArray = array("user_id"=>$user_id);
            if($this->input->get("notification_id", true) &&  is_numeric($this->input->get("notification_id", true)))
            {
                $fieldArray["id"] = $this->input->get("notification_id", true);
            }
            
            if($this->Sql_model->deleteRecord("notifications", $fieldArray))
            {
                $this->_data["response"] = "success";
            }else {
                $this->_data["error"];
            }
        }else{
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function markAsReadNotifications_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if(
            isset($parm["user_id"]) &&
            validateUuid($parm["user_id"])
            )
        {
            $notification_id = "";
            $user_id = $this->getInspectorIdByUuid($parm["user_id"]);
            $fieldArray = array("user_id"=>$user_id);
            if(
                isset($parm["notification_id"]) &&
                is_numeric($parm["notification_id"])
                )
            {
                $fieldArray["id"] = $parm["notification_id"];
            }
            
            if($this->Sql_model->deleteRecord("notifications", $fieldArray))
            {
                $this->_data["response"] = "success";
            }else {
                $this->_data["error"];
            }
        }else{
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function getInspectorProfile_get()
    {
        if($this->input->get("user_id", true) && validateUuid($this->input->get("user_id", true)))
        {
            $user_ID = $this->getInspectorIdByUuid($this->input->get("user_id", true));
            
            if($user_ID > 0)
            {
                $data = $this->User_model->getinspectordetailbyid($user_ID);
                
                if(is_array($data) && count($data) > 0)
                {
                    $data["inspector_id "] = $data["id"];
                    $data["id"] =  $data["uuid"];
                    $this->_data["response"] = "success";
                    $this->_data["data"] =  $data;
                }else{
                    $this->_data["response"] = "error";
                    $this->_data["msg"] = "No record found";
                }
            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function getInspectorProfile_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if(
            isset($parm["user_id"]) && validateUuid($parm["user_id"])
            
            )
        {
            $user_ID = $this->getInspectorIdByUuid($parm["user_id"]);
            
            if($user_ID > 0)
            {
                $data = $this->User_model->getinspectordetailbyid($user_ID);
                
                if(is_array($data) && count($data) > 0)
                {
                    $data["inspector_id "] = $data["id"];
                    $data["id"] =  $data["uuid"];
                    
                    $this->_data["response"] = "success";
                    $this->_data["data"] =  $data;
                }else{
                    $this->_data["response"] = "error";
                    $this->_data["msg"] = "No record found";
                }
            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    
    function getInspectorShiftInspectors_get()
    {
        
        if($this->input->get("inspector_id", true) && validateUuid($this->input->get("inspector_id")))
        {
            $inspector_ID = $this->getInspectorIdByUuid($this->input->get("inspector_id", true)) ;
            $groups = $this->Sql_model->get_table_colums("assigned_group", "group_id", " WHERE inspector_id = ".$inspector_ID."");
            $inspectorGroupID = "";
            
            if(is_array($groups) && count($groups) >0)
            {
                $shiftID = "";
                
                foreach($groups as $group)
                {
                    $shiftID .=$group["group_id"].",";
                }
                $group_IDs = substr($shiftID, 0, -1);
                
                if($inspector_ID!=""){
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspector_ID."", true);
                    
                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $inspectorGroupID = $inspectorGroupData["group_id"];
                    }
                }
                
                $data = $this->User_model->getShiftInspectors($group_IDs, $inspectorGroupID);
                
                if(is_array($data) && count($data)>0)
                {
                    $this->_data["response"] = "success";
                    $this->_data["data"] = $data;
                }else{
                    $this->_data["response"] = "error";
                }
                
            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function getInspectorShiftInspectors_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if(
            isset($parm["inspector_id"]) &&
            validateUuid($parm["inspector_id"])
            )
        {
            $inspector_ID = $this->getInspectorIdByUuid($parm["inspector_id"]);
            $groups = $this->Sql_model->get_table_colums("assigned_group", "group_id", " WHERE inspector_id = ".$inspector_ID."");
            $inspectorGroupID = "";
            
            if(is_array($groups) && count($groups) >0)
            {
                $shiftID = "";
                
                foreach($groups as $group)
                {
                    $shiftID .=$group["group_id"].",";
                }
                $group_IDs = substr($shiftID, 0, -1);
                
                if($inspector_ID!=""){
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspector_ID."", true);
                    
                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $inspectorGroupID = $inspectorGroupData["group_id"];
                    }
                }
                
                $data = $this->User_model->getShiftInspectors($group_IDs, $inspectorGroupID);
                
                if(is_array($data) && count($data)>0)
                {
                    $this->_data["response"] = "success";
                    $this->_data["data"] = $data;
                }else{
                    $this->_data["response"] = "error";
                }
                
            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    
    function updateLanguageSetting_get()
    {
        if($this->input->get("inspector_id", true) && validateUuid($this->input->get("inspector_id")) && $this->input->get("selected_lang", true) )
        {
            $inspector_ID = $this->getInspectorIdByUuid( $this->input->get("inspector_id", true) );
            $selected_lang= $this->input->get("selected_lang", true) ;
            
            if($this->Sql_model->updateRecord("inspectors", array("active_lang"=>$selected_lang) , array("id"=>$inspector_ID)))
            {
                $this->_data["response"] = "success";
            }else{
                $this->_data['response'] = "error";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function updateTaskNotes_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        
        if($data["inspector_id"] && validateUuid($data["inspector_id"]) && $data["task_id"] && is_numeric($data["task_id"]) && $data["task_notes"] )
        {
            $inspector_ID = $this->getInspectorIdByUuid($data["inspector_id"]) ;
            $task_ID = $data["task_id"] ;
            $task_Notes = $data["task_notes"] ;
            
            if($this->Sql_model->updateRecord("inspection_notes", array("taskNotes"=>$task_Notes), array("taskID"=>$task_ID, "inspectorID"=>$inspector_ID)))
            {
                $this->_data["response"] = "success";
            }
            else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    /*
     * need to
     * */
    function issueIncidentReport_get()
    {
        if($this->input->get("inspector_id", true) && validateUuid($this->input->get("inspector_id"))   )
        {
            $inspectorID = $this->getInspectorIdByUuid($this->input->get("inspector_id", true)) ;
            $companyID = (isset($_GET["company_id"]) && $_GET["company_id"]!="")? $this->input->get("company_id", true):"" ;
            $notes= $this->input->get("notes", true) ;
            $latitude = $this->input->get("latitude", true) ;
            $longitude = $this->input->get("longitude", true) ;
            $media = $this->input->get("media", true) ;
            $source = $this->input->get("source", true) ;
            $category = $this->input->get("category", true) ;
            $urgency = $this->input->get("urgency", true) ;
            
            $filedArray = array("inspectorID"=>$inspectorID, "establishmentID"=>$companyID, "notes"=>$notes, "source"=>$source, "category"=>$category, "urgency"=>$urgency);
            if($companyID!=""){
                $filedArray["establishmentID"] = $companyID;
            }
            
            if($latitude!="")
                $filedArray["latitude"] = $latitude ;
                
                if($longitude!="")
                    $filedArray["longitude"] = $longitude;
                    
                    $incidentID = $this->Sql_model->insertRecord("incidents", $filedArray);
                    if($incidentID)
                    {
                        
                        if($category==1){
                            
                            $poolData = array();
                            $companyActivityCodes = array();
                            if($companyID!=""){
                                $companyActivityCodes = $this->Sql_model->get_table_colums("company_activity_code", "activity_id", " WHERE company_id = ".$companyID."", true);
                            }
                            $group_id = "";
                            if($inspectorID!=""){
                                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                                
                                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                                    $group_id = $inspectorGroupData["group_id"];
                                }
                            }
                            
                            if(is_array($companyActivityCodes) && count($companyActivityCodes) >0)
                            {
                                $poolData = $this->Pool_model->getPoolSettignByAC($companyActivityCodes["activity_id"], $group_id);
                                
                            }
                            
                            
                            $due_days = 1;
                            $urgencySetting = $this->Sql_model->get_table_colums("incident_settings", "*", "", true);
                            
                            
                            if(is_array($urgencySetting) && count($urgencySetting) >0)
                            {
                                
                                if($urgency==1){
                                    $due_days = $urgencySetting["low"];
                                }else if($urgency==2){
                                    $due_days  = $urgencySetting["medium"];
                                }else{
                                    $due_days =  $urgencySetting["heigh"];
                                }
                                
                            }
                            
                            
                            
                            $start_date = date("Y-m-d", time());
                            $due_date = date("Y-m-d", strtotime('+'.$due_days.' days', time()));
                            
                            
                            if(isset($poolData["end_date"]) && $poolData["end_date"]!="")
                            {
                                if(strtotime($due_date) > strtotime($poolData["end_date"]))
                                {
                                    $due_date = $poolData["end_date"];
                                }
                            }
                            
                            if($companyID!=""){
                                $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Periodic'", true);
                                $taskFields = array('company_id'=>$companyID, 'list_id'=>9,
                                    'due_date'=>$due_date, 'start_date_time'=>$start_date, 'priority'=>$urgency,   'task_status'=>'notstarted',
                                    "inspection_type"=>"single-task", "inspection_type_id"=>$taskType["id"],  "incidentID"=>$incidentID);
                                
                                if($inspectorID!=""){
                                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                                    
                                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                                        $taskFields["group_id"] = $inspectorGroupData["group_id"];
                                    }
                                }
                                
                                if(isset($poolData["id"]) && $poolData["id"]!="")
                                {
                                    $taskFields["poolID"] = $poolData["id"];
                                    $taskFields["is_pool_task"] = 1;
                                }
                                $this->Sql_model->insertRecord('tasks', $taskFields);
                            }
                            
                            
                        }
                        
                        if($media!="")
                        {
                            $mediaIDs = explode(",", $media);
                            foreach($mediaIDs as $mediaID)
                            {
                                if($mediaID!=0)
                                {
                                    $this->Sql_model->insertRecord("incident_media", array("incidentID"=>$incidentID, "mediaID"=>$mediaID));
                                    
                                }
                            }
                        }
                        $this->_data["response"] = "success";
                    }else{
                        $this->_data["response"] = "error";
                    }
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function issueIncidentReport_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if(
            isset($parm["inspector_id"]) &&
            validateUuid($parm["inspector_id"])
            )
        {
            $inspectorID = $this->getInspectorIdByUuid($parm["inspector_id"]);
            $companyID = (isset($parm["company_id"])  && is_numeric($parm["company_id"]) )? $parm["company_id"]:"" ;
            $notes= (isset($parm["notes"]) && $parm["notes"]!="")? $parm["notes"]:"";
            $latitude = (isset($parm["latitude"]) && $parm["latitude"]!="")?$parm["latitude"]:0;
            $longitude = (isset($parm["longitude"]) && $parm["longitude"]!="")?$parm["longitude"]:0;
            $media = (isset($parm["media"]) && $parm["media"]!="")? $parm["media"]:"";
            $source = (isset($parm["source"]) && $parm["source"]!="")? $parm["source"]:"";
            $category =  (isset($parm["category"]) && $parm["category"]!="")? $parm["category"]:"";
            $urgency =  (isset($parm["urgency"]) && $parm["urgency"]!="")? $parm["urgency"]:"";
            
            $filedArray = array("inspectorID"=>$inspectorID, "establishmentID"=>$companyID, "notes"=>$notes, "source"=>$source, "category"=>$category, "urgency"=>$urgency);
            if($companyID!=""){
                $filedArray["establishmentID"] = $companyID;
            }
            
            if($latitude!="")
                $filedArray["latitude"] = $latitude ;
                
                if($longitude!="")
                    $filedArray["longitude"] = $longitude;
                    
                    $incidentID = $this->Sql_model->insertRecord("incidents", $filedArray);
                    if($incidentID)
                    {
                        
                        if($category==1){
                            
                            $poolData = array();
                            $companyActivityCodes = array();
                            if($companyID!=""){
                                $companyActivityCodes = $this->Sql_model->get_table_colums("company_activity_code", "activity_id", " WHERE company_id = ".$companyID."", true);
                            }
                            $group_id = "";
                            if($inspectorID!=""){
                                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                                
                                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                                    $group_id = $inspectorGroupData["group_id"];
                                }
                            }
                            
                            if(is_array($companyActivityCodes) && count($companyActivityCodes) >0)
                            {
                                $poolData = $this->Pool_model->getPoolSettignByAC($companyActivityCodes["activity_id"], $group_id);
                                
                            }
                            
                            
                            $due_days = 1;
                            $urgencySetting = $this->Sql_model->get_table_colums("incident_settings", "*", "", true);
                            
                            
                            if(is_array($urgencySetting) && count($urgencySetting) >0)
                            {
                                
                                if($urgency==1){
                                    $due_days = $urgencySetting["low"];
                                }else if($urgency==2){
                                    $due_days  = $urgencySetting["medium"];
                                }else{
                                    $due_days =  $urgencySetting["heigh"];
                                }
                                
                            }
                            
                            
                            
                            $start_date = date("Y-m-d", time());
                            $due_date = date("Y-m-d", strtotime('+'.$due_days.' days', time()));
                            
                            
                            if(isset($poolData["end_date"]) && $poolData["end_date"]!="")
                            {
                                if(strtotime($due_date) > strtotime($poolData["end_date"]))
                                {
                                    $due_date = $poolData["end_date"];
                                }
                            }
                            
                            if($companyID!=""){
                                $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Periodic'", true);
                                $taskFields = array('company_id'=>$companyID, 'list_id'=>9,
                                    'due_date'=>$due_date, 'start_date_time'=>$start_date, 'priority'=>$urgency,   'task_status'=>'notstarted',
                                    "inspection_type"=>"single-task", "inspection_type_id"=>$taskType["id"],  "incidentID"=>$incidentID);
                                
                                if($inspectorID!=""){
                                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                                    
                                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                                        $taskFields["group_id"] = $inspectorGroupData["group_id"];
                                    }
                                }
                                
                                if(isset($poolData["id"]) && $poolData["id"]!="")
                                {
                                    $taskFields["poolID"] = $poolData["id"];
                                    $taskFields["is_pool_task"] = 1;
                                }
                                $this->Sql_model->insertRecord('tasks', $taskFields);
                            }
                            
                            
                        }
                        
                        if($media!="")
                        {
                            $mediaIDs = explode(",", $media);
                            foreach($mediaIDs as $mediaID)
                            {
                                if($mediaID!=0)
                                {
                                    $this->Sql_model->insertRecord("incident_media", array("incidentID"=>$incidentID, "mediaID"=>$mediaID));
                                    
                                }
                            }
                        }
                        $this->_data["response"] = "success";
                    }else{
                        $this->_data["response"] = "error";
                    }
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function updateIncidentReport_get()
    {
        if($this->input->get("incident_id", true) && is_numeric($this->input->get("incident_id")) && $this->input->get("inspector_id", true) && validateUuid($this->input->get("inspector_id")) && $this->input->get("company_id", true) && is_numeric($this->input->get("company_id"))  )
        {
            $incidentID = $this->input->get("incident_id", true) ;
            $inspectorID = $this->getInspectorIdByUuid($this->input->get("inspector_id", true)) ;
            // $companyID = $this->input->get("company_id", true) ;
            $companyID = (isset($_GET["company_id"]) && $_GET["company_id"]!="")? $this->input->get("company_id", true):"" ;
            
            $notes= $this->input->get("notes", true) ;
            $latitude = $this->input->get("latitude", true) ;
            $longitude = $this->input->get("longitude", true) ;
            $media = $this->input->get("media", true) ;
            $source = $this->input->get("source", true) ;
            $category = $this->input->get("category", true) ;
            $urgency = $this->input->get("urgency", true) ;
            $filedArray = array("inspectorID"=>$inspectorID,  "notes"=>$notes, "latitude"=>$latitude, "longitude"=>$longitude, "source"=>$source, "category"=>$category, "urgency"=>$urgency, "is_edited"=>1);
            
            if($companyID!=""){
                $filedArray["establishmentID"] = $companyID;
            }
            
            $this->Sql_model->updateRecord("incidents", $filedArray, array("id"=>$incidentID));
            if($incidentID)
            {
                if($media!="")
                {
                    $this->Sql_model->deleteRecord("incident_media", array("incidentID"=>$incidentID));
                    $mediaIDs = explode(",", $media);
                    foreach($mediaIDs as $mediaID)
                    {
                        $this->Sql_model->insertRecord("incident_media", array("incidentID"=>$incidentID, "mediaID"=>$mediaID));
                    }
                }
                
                /**2016-08-17
                 *send push notification to inspector who grab incident task
                 */
                $taskData  = $this->Sql_model->get_table_colums("tasks", "id",  " WHERE  incidentID = ".$incidentID."",  true);
                
                if(isset($taskData["id"]) && $taskData["id"]!=""){
                    
                    $inspectorData =  $this->Incident_model->getInpectorDetailsWhoGrabIncidentTask($taskData["id"]);
                    
                    if(is_array($inspectorData) && count($inspectorData)>0){
                        
                        if($companyID!=""){
                            $companyData = $this->Sql_model->get_table_colums("companies", "company_name, company_name_arabic", " WHERE id = ".$companyID."", true);
                            $msg = "Task for ".$companyData["company_name"]." has been updated";
                            
                            if($inspectorData["active_lang"] =="arabic")
                            {
                                $msg = " تم تحديث مهمة".$companyData["company_name_arabic"];
                            }
                            $badgeNo = $this->Admin_model->calculateBadgeNumber($inspectorData["id"]);
                            $this->Sql_model->sendNotifications($inspectorData["device_token"], $msg, $badgeNo);
                            
                            $noti_msg = "Task for ".$companyData["company_name"]." has been updated";
                            $noti_msg_ar = "  تم تحديث مهمة ".$companyData["company_name_arabic"];
                            $this->Sql_model->insertRecord("notifications", array("user_id"=>$inspectorData["id"], "task_id"=>$taskData["id"], "msg"=>$noti_msg, "msg_ar"=>$noti_msg_ar));
                        }
                    }
                }
                
                $this->_data["response"] = "success";
            }else{
                $this->_data["response"] = "error";
            }
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function issueUnLicensedIncidentReport_get()
    {
        if($this->input->get("companyName", true) && $this->input->get("inspector_id", true) && validateUuid($this->input->get("inspector_id")) )
        {
            $inspectorID = $this->getInspectorIdByUuid($this->input->get("inspector_id", true)) ;
            $notes= $this->input->get("notes", true) ;
            $media = $this->input->get("media", true) ;
            
            
            $companyName = $this->input->get('companyName', true);
            $companyName_Arb = $this->input->get('companyName_Arb', true);
            $address = $this->input->get('address', true);
            $latitude = $this->input->get('latitude', true);
            $longitude = $this->input->get('longitude', true);
            $urgency = $this->input->get("urgency", true) ;
            $source = $this->input->get("source", true) ;
            $category = $this->input->get("category", true) ;
            
            
            
            $companyFields = array("company_name"=>$companyName, "company_name_arabic"=>$companyName_Arb, "address"=>$address, "latitude"=>$latitude, "longitude"=>$longitude, "sync_with_vms"=>0, "created_date"=>date("Y-m-d H:i:s", time()));
            $companyID = $this->Sql_model->insertRecord("companies", $companyFields);
            
            $filedArray = array("inspectorID"=>$inspectorID, "establishmentID"=>$companyID, "notes"=>$notes, "latitude"=>$latitude, "longitude"=>$longitude, "source"=>$source, "category"=>$category, "urgency"=>$urgency);
            
            $incidentID = $this->Sql_model->insertRecord("incidents", $filedArray);
            if($incidentID)
            {
                if($media!="")
                {
                    $mediaIDs = explode(",", $media);
                    foreach($mediaIDs as $mediaID)
                    {
                        $this->Sql_model->insertRecord("incident_media", array("incidentID"=>$incidentID, "mediaID"=>$mediaID));
                    }
                }
                
                
                //create pool task for incident  unlicened company **start
                //$poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
                
                $companyActivityCodes = $this->Sql_model->get_table_colums("company_activity_code", "activity_id", " WHERE company_id = ".$companyID."", true);
                
                if(is_array($companyActivityCodes) && count($companyActivityCodes) >0)
                {
                    $poolData = $this->Pool_model->getPoolSettignByAC($companyActivityCodes["activity_id"]);
                    
                }
                
                $due_days = 1;
                $urgencySetting = $this->Sql_model->get_table_colums("incident_settings", "*", "", true);
                
                if(is_array($urgencySetting) && count($urgencySetting) > 0)
                {
                    if($urgency==1){
                        $due_days = $urgencySetting["low"];
                    }else if($urgency==2){
                        $due_days  = $urgencySetting["medium"];
                    }else{
                        $due_days =  $urgencySetting["heigh"];
                    }
                }
                
                
                $start_date = date("Y-m-d", time());
                $due_date = date("Y-m-d", strtotime('+'.$due_days.' days', time()));
                
                if(isset($poolData["end_date"]) && $poolData["end_date"]!="")
                {
                    if(strtotime($due_date) > strtotime($poolData["end_date"]))
                    {
                        $due_date = $poolData["end_date"];
                    }
                }
                
                
                $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Periodic'", true);
                $taskFields = array('company_id'=>$companyID, 'list_id'=>9,
                    'due_date'=>$due_date, 'start_date_time'=>$start_date, 'priority'=>$urgency,   'task_status'=>'notstarted',
                    "inspection_type"=>"single-task", "inspection_type_id"=>$taskType["id"],  "incidentID"=>$incidentID);
                
                if($inspectorID!=""){
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                    
                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $taskFields["group_id"] = $inspectorGroupData["group_id"];
                    }
                }
                
                
                
                if(isset($poolData["id"]) && $poolData["id"]!="")
                {
                    $taskFields["poolID"] = $poolData["id"];
                    $taskFields["is_pool_task"] = 1;
                }
                
                $this->Sql_model->insertRecord('tasks', $taskFields);
                //create pool task for incident  unlicened company ** end
                
                $this->_data["response"] = "success";
            }else{
                $this->_data["response"] = "error";
            }
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function issueUnLicensedIncidentReport_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if(
            isset($parm["companyName"]) &&
            isset($parm["inspector_id"]) &&
            validateUuid($parm["inspector_id"])
            )
        {
            $inspectorID = $this->getInspectorIdByUuid($parm["companyName"]);
            $notes= $parm["inspector_id"];
            $media = (isset($parm["media"]))? $parm["media"]: "";
            
            
            $companyName = (isset($parm["companyName"]))? $parm["companyName"]: "";  //$this->input->get('companyName', true);
            $companyName_Arb = (isset($parm["companyName_Arb"]))? $parm["companyName_Arb"]: "";  // $this->input->get('companyName_Arb', true);
            $address = (isset($parm["address"]))? $parm["address"]: "";  //$this->input->get('address', true);
            $latitude = (isset($parm["latitude"]))? $parm["latitude"]: 0;  //$this->input->get('latitude', true);
            $longitude =(isset($parm["longitude"]))? $parm["longitude"]: 0;  // $this->input->get('longitude', true);
            $urgency = (isset($parm["urgency"]))? $parm["urgency"]: "";  //$this->input->get("urgency", true) ;
            $source = (isset($parm["source"]))? $parm["source"]: "";  //$this->input->get("source", true) ;
            $category = (isset($parm["category"]))? $parm["category"]: "";  // $this->input->get("category", true) ;
            
            
            
            $companyFields = array("company_name"=>$companyName, "company_name_arabic"=>$companyName_Arb, "address"=>$address, "latitude"=>$latitude, "longitude"=>$longitude, "sync_with_vms"=>0, "created_date"=>date("Y-m-d H:i:s", time()));
            $companyID = $this->Sql_model->insertRecord("companies", $companyFields);
            
            $filedArray = array("inspectorID"=>$inspectorID, "establishmentID"=>$companyID, "notes"=>$notes, "latitude"=>$latitude, "longitude"=>$longitude, "source"=>$source, "category"=>$category, "urgency"=>$urgency);
            
            $incidentID = $this->Sql_model->insertRecord("incidents", $filedArray);
            if($incidentID)
            {
                if($media!="")
                {
                    $mediaIDs = explode(",", $media);
                    foreach($mediaIDs as $mediaID)
                    {
                        $this->Sql_model->insertRecord("incident_media", array("incidentID"=>$incidentID, "mediaID"=>$mediaID));
                    }
                }
                
                
                //create pool task for incident  unlicened company **start
                //$poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
                
                $companyActivityCodes = $this->Sql_model->get_table_colums("company_activity_code", "activity_id", " WHERE company_id = ".$companyID."", true);
                
                if(is_array($companyActivityCodes) && count($companyActivityCodes) >0)
                {
                    $poolData = $this->Pool_model->getPoolSettignByAC($companyActivityCodes["activity_id"]);
                    
                }
                
                $due_days = 1;
                $urgencySetting = $this->Sql_model->get_table_colums("incident_settings", "*", "", true);
                
                if(is_array($urgencySetting) && count($urgencySetting) > 0)
                {
                    if($urgency==1){
                        $due_days = $urgencySetting["low"];
                    }else if($urgency==2){
                        $due_days  = $urgencySetting["medium"];
                    }else{
                        $due_days =  $urgencySetting["heigh"];
                    }
                }
                
                
                $start_date = date("Y-m-d", time());
                $due_date = date("Y-m-d", strtotime('+'.$due_days.' days', time()));
                
                if(isset($poolData["end_date"]) && $poolData["end_date"]!="")
                {
                    if(strtotime($due_date) > strtotime($poolData["end_date"]))
                    {
                        $due_date = $poolData["end_date"];
                    }
                }
                
                
                $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Periodic'", true);
                $taskFields = array('company_id'=>$companyID, 'list_id'=>9,
                    'due_date'=>$due_date, 'start_date_time'=>$start_date, 'priority'=>$urgency,   'task_status'=>'notstarted',
                    "inspection_type"=>"single-task", "inspection_type_id"=>$taskType["id"],  "incidentID"=>$incidentID);
                
                if($inspectorID!=""){
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                    
                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $taskFields["group_id"] = $inspectorGroupData["group_id"];
                    }
                }
                
                
                
                if(isset($poolData["id"]) && $poolData["id"]!="")
                {
                    $taskFields["poolID"] = $poolData["id"];
                    $taskFields["is_pool_task"] = 1;
                }
                
                $this->Sql_model->insertRecord('tasks', $taskFields);
                //create pool task for incident  unlicened company ** end
                
                $this->_data["response"] = "success";
            }else{
                $this->_data["response"] = "error";
            }
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    
    function getPoolTasksByActivityCode_get()
    {
        if($this->input->get("activity_id", true) && is_numeric($this->input->get("activity_id", true)))
        {
            
            $activity_id = $this->input->get("activity_id", true);
            $start = ($this->input->get("start", true)) ? $this->input->get("start", true):0;
            $limit = ($this->input->get("limit", true)) ? $this->input->get("limit", true):20;
            $priority = ($this->input->get("priority", true)) ? $this->input->get("priority", true):"";
            $show_expired_licenses = (isset($_GET["show_expired_licenses"]) && $_GET["show_expired_licenses"]=="yes") ? $this->input->get("show_expired_licenses", true):"";
            
            //$poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
            
            $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="" && validateUuid($_GET["inspectorID"]))?  $this->getInspectorIdByUuid($this->input->get("inspectorID", true)):"";
            
            $parameters = array("activity_id"=>$activity_id, "start"=>$start, "limit"=>$limit, "priority"=>$priority, "show_expired_licenses"=>$show_expired_licenses);
            
            
            if($inspectorID!=""){
                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                
                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                    $parameters["group_id"] = $inspectorGroupData["group_id"];
                }
            }
            
            
            $this->_data["total_records"] = $this->Pool_model->countSearchPoolTasks($parameters);
            $data = $this->Pool_model->searchPoolTasks($parameters);
            
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"] = "error";
                $this->_data["msg"] = "No record found";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function getPoolTasksByActivityCode_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if(isset($parm["activity_id"]))
        {
            
            $activity_id = (isset($parm["activity_id"]) && $parm["activity_id"]!="" && is_numeric($parm["activity_id"])) ? $parm["activity_id"]:0;
            $start = (isset($parm["start"]) && $parm["start"]!="") ? $parm["start"]:0;
            $limit = (isset($parm["limit"]) && $parm["limit"]!="") ? $parm["limit"]:20;
            $type = (isset($parm["type"]) && $parm["type"]!="") ? $parm["type"]:"";
            
            $priority = (isset($parm["priority"]) && $parm["priority"]!="") ? $parm["priority"]:"";
            $show_expired_licenses =   (isset($parm["show_expired_licenses"]) && $parm["show_expired_licenses"]=="yes") ? $parm["show_expired_licenses"]:"";
            
            //$poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
            
            $inspectorID = (isset($parm["inspectorID"]) && $parm["inspectorID"]!="" && validateUuid($parm["inspectorID"]))?  $this->getInspectorIdByUuid($parm["inspectorID"]):"";
            
            $parameters = array("activity_id"=>$activity_id, "start"=>$start, "limit"=>$limit,
                "priority"=>$priority, "show_expired_licenses"=>$show_expired_licenses, "type"=>$type);
            
            
            if($inspectorID!=""){
                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                
                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                    $parameters["group_id"] = $inspectorGroupData["group_id"];
                }
            }
            
            
            
            $this->_data["total_records"] = $this->Pool_model->countSearchPoolTasks($parameters);
            
            $data = $this->Pool_model->searchPoolTasks($parameters);
            
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"] = "error";
                $this->_data["msg"] = "No record found";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function getPoolTaskByLatLongBound_get()
    {
        $start = ($this->input->get("start", true)) ? $this->input->get("start", true):0;
        $limit = ($this->input->get("limit", true)) ? $this->input->get("limit", true):20;
        $type = ($this->input->get("type", true)) ? $this->input->get("type", true):"";
        
        
        
        
        //$poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
        $show_expired_licenses = (isset($_GET["show_expired_licenses"]) && $_GET["show_expired_licenses"]=="yes") ? $this->input->get("show_expired_licenses", true):"";
        
        
        
        
        $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="" && validateUuid($_GET["inspectorID"]))?  $this->getInspectorIdByUuid($this->input->get("inspectorID", true)):"";
        
        
        $parameters = array("start"=>$start, "limit"=>$limit, "show_expired_licenses"=>$show_expired_licenses, "type"=>$type);
        
        
        if($inspectorID!=""){
            $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
            
            if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                $parameters["group_id"] = $inspectorGroupData["group_id"];
            }
        }
        
        if(isset($_GET["seLat"])){
            $parameters["seLat"] = $this->input->get("seLat", true);
        }
        if(isset($_GET["swLat"])){
            $parameters["swLat"] = $this->input->get("swLat", true);
        }
        if(isset($_GET["swLong"])){
            $parameters["swLong"] = $this->input->get("swLong", true);
        }
        if(isset($_GET["seLong"])){
            $parameters["seLong"] = $this->input->get("seLong", true);
        }
        
        $this->_data["total_records"] = $this->Pool_model->countSearchPoolTasks($parameters);
        $data = $this->Pool_model->searchPoolTasks($parameters);
        
        if(is_array($data) && count($data)>0)
        {
            $this->_data["response"] = "success";
            $this->_data["data"] =  $data;
        }else{
            $this->_data["response"] = "error";
            $this->_data["msg"] = "No record found";
        }
        
        $this->output($this->_data);
    }
    
    function getPoolTaskByLatLongBound_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        $start = (isset($parm["start"]) && $parm["start"]!= "" && $parm["limit"] > 0)?$parm["start"]:0;
        $limit =(isset($parm["limit"]) && $parm["limit"]!= "" && $parm["limit"] > 0)?$parm["limit"]:20;
        $type = (isset($parm["type"]) && $parm["type"]!= "")?$parm["type"]:"";
        $show_expired_licenses = (isset($parm["show_expired_licenses"]) && $parm["show_expired_licenses"]!= "" && $parm["show_expired_licenses"] == "yes")? $parm["show_expired_licenses"]:"";
        $inspectorID = (isset($parm["inspectorID"]) && $parm["inspectorID"]!= "" && validateUuid($parm["inspectorID"]))?$this->getInspectorIdByUuid($parm["inspectorID"]):"";
        
        $parameters = array("start"=>$start, "limit"=>$limit, "show_expired_licenses"=>$show_expired_licenses, "type"=>$type);
        
        
        if($inspectorID!=""){
            $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
            
            if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                $parameters["group_id"] = $inspectorGroupData["group_id"];
            }
        }
        
        if(isset($parm["seLat"]) && $parm["seLat"]!= ""){
            $parameters["seLat"] = $parm["seLat"];
        }
        if(isset($parm["swLat"]) && $parm["swLat"]!= ""){
            $parameters["swLat"] = $parm["swLat"];
        }
        if(isset($parm["swLong"]) && $parm["swLong"]!= ""){
            $parameters["swLong"] = $parm["swLong"];
        }
        if(isset($parm["seLong"]) && $parm["seLong"]!= ""){
            $parameters["seLong"] = $parm["seLong"];
        }
        
        $this->_data["total_records"] = $this->Pool_model->countSearchPoolTasks($parameters);
        $data = $this->Pool_model->searchPoolTasks($parameters);
        
        if(is_array($data) && count($data)>0)
        {
            $this->_data["response"] = "success";
            $this->_data["data"] =  $data;
        }else{
            $this->_data["response"] = "error";
            $this->_data["msg"] = "No record found";
        }
        
        $this->output($this->_data);
    }
    
    function getActivityListByCode_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if(isset($parm["activity_code"]) && $parm["activity_code"]!= "")
        {
            $activity_code = customSanitize($parm["activity_code"]);
            $data = $this->Sql_model->get_table_colums("activity_codes", "*", " WHERE  (activity_code LIKE '%".$activity_code."%' OR  activity_name like '%".$activity_code."%' OR  activity_name_arabic like '%".$activity_code."%')");
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }
            else
            {
                $this->_data["response"] = "error";
            }
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function getActivityListByCode_get()
    {
        if($this->input->get("activity_code", true))
        {
            $activity_code = customSanitize($this->input->get("activity_code", true));
            $data = $this->Sql_model->get_table_colums("activity_codes", "*", " WHERE  (activity_code LIKE '%".$activity_code."%' OR  activity_name like '%".$activity_code."%' OR  activity_name_arabic like '%".$activity_code."%')");
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }
            else
            {
                $this->_data["response"] = "error";
            }
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    
    function  saveInspectorGrabbedTask_get()
    {
        if($this->input->get("inspector_id", true) && validateUuid($this->input->get("inspector_id", true)) && $this->input->get("task_id", true) && is_numeric($this->input->get("task_id", true)))
        {
            $inspector_id = $this->getInspectorIdByUuid($this->input->get("inspector_id", true));
            $task_id = $this->input->get("task_id", true);
            
            $taskData =  $this->Sql_model->get_table_colums("tasks", "*", " WHERE id = ".$task_id."", true);
            
            
            
            
            if(isset($taskData["poolID"]) && $taskData["poolID"]!="" &&  $taskData["poolID"] > 0)
            {
                
                $poolData = $this->Sql_model->get_table_colums("pool_settings", "*", " WHERE id = ".$taskData["poolID"]."", true);
                
                
                $gradTaskFileds = array("taskID"=>$task_id, "inspectorID"=>$inspector_id, "grab_time"=>time()) ;
                
                if($poolData["pool_type"]!= "external_pool" &&  $poolData["booked_task_released"] > 0)
                {
                    $booked_task_released = $poolData["booked_task_released"];
                    $releaseDate =  date("Y-m-d",  strtotime("+".$booked_task_released." day", time()));
                    
                    $gradTaskFileds["release_date"] =  $releaseDate;
                }
                
                
                $inspectorAssignedTaskId  = $this->Sql_model->insertRecord("task_inspectors",$gradTaskFileds);
                
                if( $inspectorAssignedTaskId > 0)
                {
                    if(isset($taskData["subvenu_verification_id"]) && $taskData["subvenu_verification_id"]!= "" && $taskData["subvenu_verification_id"] >0)
                    {
                        $this->Sql_model->updateRecord("subvenue_list", array("inspectionStatus"=>"Inspection Created"),  array("id"=>$taskData["subvenu_verification_id"]));
                    }
                    
                    
                    if(isset($taskData["complaintId"]) && $taskData["complaintId"]!= "" && $taskData["complaintId"] >0)
                    {
                        //update complaint  SLA status
                        $complaintId =  $taskData["complaintId"];
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => 'Inspector Assigned', 'referenceTaskId'=>$task_id), array('id' => $taskData["complaintId"]));
                        
                        
                        $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('status' => "Assigned to HOS", "complaintId"=>$complaintId));
                        
                        $isSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Inspector Assigned'", true);
                        if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                        {
                            $this->Sql_model->updateRecord('complaint_sla', array('status' => 'Inspector Assigned', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ), array("id"=>$isSlaPresent["id"]));
                            
                        }else{
                            $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Inspector Assigned', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                            
                        }
                        
                        
                    }
                    
                    if(isset($taskData["record_id"]) && $taskData["record_id"]!= "" && $taskData["record_id"] >0 && $taskData["record_type"]!= "")
                    {
                        
                        if($taskData["record_type"] == "classification_unit")
                        {
                            $this->Sql_model->updateRecord("hh_classification", array("status"=>"Inspector Assigned"), array("id"=>$taskData["record_id"]));
                        }else{
                            $this->Sql_model->updateRecord("hh_operator_registration", array("status"=>"Inspector Assigned"), array("id"=>$taskData["record_id"]));
                        }
                    }
                    
                    //Inspector Assigned
                    $this->_data["response"] = "success";
                    if(isset($taskData["company_id"]) && $taskData["company_id"]!= "" && $taskData["company_id"] > 0 )
                    {
                        $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$taskData["company_id"]."", true);
                        $this->Sql_model->insertRecord("epermit_queue",  array("request"=>json_encode(array("Licenses"=>array(array("licenseNo"=>$companyData["license_info"],"companyID"=>$companyData["id"])), "Type"=>"General"))));
                        
                    }
                    
                }
                else
                {
                    $this->_data["response"] = "error";
                }
                
            }
            else{
                $this->_data["response"] = "error";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function  saveInspectorGrabbedTask_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if(
            isset($parm["inspector_id"]) &&
            validateUuid($parm["inspector_id"]) &&
            isset($parm["task_id"]) &&
            is_numeric($parm["task_id"])
            )
        {
            $inspector_id = $this->getInspectorIdByUuid($parm["inspector_id"]);
            $task_id = $parm["task_id"];
            
            $taskData =  $this->Sql_model->get_table_colums("tasks", "id, poolID, company_id , complaintId, record_id, record_type , subvenu_verification_id", " WHERE id = ".$task_id."", true);
            
            
            if(isset($taskData["poolID"]) && $taskData["poolID"]!="" &&  $taskData["poolID"] > 0)
            {
                
                $poolData = $this->Sql_model->get_table_colums("pool_settings", "*", " WHERE id = ".$taskData["poolID"]."", true);
                
                
                $gradTaskFileds = array("taskID"=>$task_id, "inspectorID"=>$inspector_id, "grab_time"=>time()) ;
                
                if($poolData["pool_type"]!= "external_pool" &&  $poolData["booked_task_released"] > 0)
                {
                    $booked_task_released = $poolData["booked_task_released"];
                    $releaseDate =  date("Y-m-d",  strtotime("+".$booked_task_released." day", time()));
                    
                    $gradTaskFileds["release_date"] =  $releaseDate;
                }
                
                
                $isTaskAlreadyGrabbed =  $this->Sql_model->get_table_colums("task_inspectors", "id", " WHERE taskID = ".$task_id." AND inspectorID = ".$inspector_id."", true);
                if(isset($isTaskAlreadyGrabbed["id"]) && $isTaskAlreadyGrabbed["id"]!= "" && $isTaskAlreadyGrabbed["id"] > 0)
                {
                    $this->Sql_model->updateRecord("task_inspectors",$gradTaskFileds, array("id"=>$isTaskAlreadyGrabbed["id"]));
                    $inspectorAssignedTaskId = $isTaskAlreadyGrabbed["id"];
                }
                else{
                    
                    $inspectorAssignedTaskId  = $this->Sql_model->insertRecord("task_inspectors",$gradTaskFileds);
                }
                
                
                
                if( $inspectorAssignedTaskId > 0)
                {
                    if(isset($taskData["subvenu_verification_id"]) && $taskData["subvenu_verification_id"]!= "" && $taskData["subvenu_verification_id"] >0)
                    {
                        $this->Sql_model->updateRecord("subvenue_list", array("inspectionStatus"=>"Inspection Created"),  array("id"=>$taskData["subvenu_verification_id"]));
                    }
                    
                    
                    if(isset($taskData["complaintId"]) && $taskData["complaintId"]!= "" && $taskData["complaintId"] >0)
                    {
                        //update complaint  SLA status
                        $complaintId =  $taskData["complaintId"];
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => 'Inspector Assigned', 'referenceTaskId'=>$task_id), array('id' => $taskData["complaintId"]));
                        
                        $isHOSSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Assigned to HOS' AND close_datetime IS NULL ", true);
                        
                        if(isset($isHOSSlaPresent["id"]) && $isHOSSlaPresent["id"]!= "")
                        {
                            $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('id' => $isHOSSlaPresent["id"]));
                            
                        }
                        
                        //$this->Sql_model->insertRecord('complaint_sla', array('status' => 'Inspector Assigned', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                        
                        $isSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Inspector Assigned' and close_datetime IS NULL", true);
                        if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                        {
                            $this->Sql_model->updateRecord('complaint_sla', array('status' => 'Inspector Assigned', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ), array("id"=>$isSlaPresent["id"]));
                            
                        }else{
                            $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Inspector Assigned', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                            
                        }
                        
                        
                    }
                    
                    if(isset($taskData["record_id"]) && $taskData["record_id"]!= "" && $taskData["record_id"] >0 && $taskData["record_type"]!= "")
                    {
                        
                        if($taskData["record_type"] == "classification_unit")
                        {
                            $this->Sql_model->updateRecord("hh_classification", array("status"=>"Inspector Assigned"), array("id"=>$taskData["record_id"]));
                        }else{
                            $this->Sql_model->updateRecord("hh_operator_registration", array("status"=>"Inspector Assigned"), array("id"=>$taskData["record_id"]));
                        }
                    }
                    
                    //Inspector Assigned
                    $this->_data["response"] = "success";
                    if(isset($taskData["company_id"]) && $taskData["company_id"]!= "" && $taskData["company_id"] > 0 )
                    {
                        $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$taskData["company_id"]."", true);
                        $this->Sql_model->insertRecord("epermit_queue",  array("request"=>json_encode(array("Licenses"=>array(array("licenseNo"=>$companyData["license_info"],"companyID"=>$companyData["id"])), "Type"=>"General"))));
                        
                    }
                    
                }
                else
                {
                    $this->_data["response"] = "error";
                }
                
            }else{
                $this->_data["response"] = "error";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function releaseInspectorPoolTasks_get()
    {
        if($this->input->get("inspector_id", true) && validateUuid($this->input->get("inspector_id", true)))
        {
            $inspector_id = $this->getInspectorIdByUuid($this->input->get("inspector_id", true));
            $pooltasks = $this->Pool_model->getInspectorPoolTask($inspector_id);
            
            if(is_array($pooltasks) && count($pooltasks)>0)
            {
                foreach($pooltasks as $task)
                {
                    $this->Sql_model->deleteRecord("task_inspectors", array("id"=>$task["id"]));
                    
                    // 2024-12-05 -- update complaint status as Assigned to HOS in case inpector release al pool tasks
                    if(isset($task["complaintId"]) && $task["complaintId"]!= "" && $task["complaintId"] > 0)
                    {
                        $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Assigned to HOS', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$task["complaintId"] ));
                        
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => 'Assigned to HOS'), array('id' => $task["complaintId"]));
                        
                    }
                }
            }
            
            $this->_data["response"] = "success";
            
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function releaseInspectorPoolTasks_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if(isset($parm["inspector_id"]) && validateUuid($parm["inspector_id"]) )
        {
            $inspector_id = $this->getInspectorIdByUuid($parm["inspector_id"]);
            $pooltasks = $this->Pool_model->getInspectorPoolTask($inspector_id);
            
            if(is_array($pooltasks) && count($pooltasks)>0)
            {
                foreach($pooltasks as $task)
                {
                    $this->Sql_model->deleteRecord("task_inspectors", array("id"=>$task["id"]));
                    
                    // 2024-12-05 -- update complaint status as Assigned to HOS in case inpector release al pool tasks
                    if(isset($task["complaintId"]) && $task["complaintId"]!= "" && $task["complaintId"] > 0)
                    {
                        
                        $isHOSSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$task["complaintId"]." AND status ='Inspector Assigned' AND close_datetime IS NULL ", true);
                        
                        if(isset($isHOSSlaPresent["id"]) && $isHOSSlaPresent["id"]!= "")
                        {
                            $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('id' => $isHOSSlaPresent["id"]));
                            
                        }
                        
                        $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Assigned to HOS', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$task["complaintId"] ));
                        
                        
                        
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => 'Assigned to HOS'), array('id' => $task["complaintId"]));
                        
                    }
                }
            }
            
            $this->_data["response"] = "success";
            
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    
    function searchActivityCodeInPool_get()
    {
        if($this->input->get("query", true))
        {
            $query = customSanitize($this->input->get("query", true));
            $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="" && validateUuid($_GET["inspectorID"]))?  $this->getInspectorIdByUuid($this->input->get("inspectorID", true)):"";
            
            $parameters = array("query"=>$query);
            
            if($inspectorID!=""){
                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                
                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                    $parameters["group_id"] = $inspectorGroupData["group_id"];
                }
            }
            
            
            $data  = $this->Pool_model->getActivityCodeByNameOrACForPool($parameters);
            
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }else{
                $this->_data["response"] = "error";
                $this->_data["msg"] = "no record found";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function searchActivityCodeInPool_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if(isset($parm["query"]) && $parm["query"]!="")
        {
            $query = customSanitize($parm["query"]);
            $inspectorID = (isset($parm["inspectorID"]) && $parm["inspectorID"]!="" && validateUuid( $parm["inspectorID"]) )?  $this->getInspectorIdByUuid($parm["inspectorID"]):"";
            
            $parameters = array("query"=>$query);
            
            if($inspectorID!=""){
                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                
                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                    $parameters["group_id"] = $inspectorGroupData["group_id"];
                }
            }
            
            
            $data  = $this->Pool_model->getActivityCodeByNameOrACForPool($parameters);
            
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }else{
                $this->_data["response"] = "error";
                $this->_data["msg"] = "no record found";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    
    
    function searchPoolTaskByCompany_get()
    {
        if($this->input->get("query", true) && $this->input->get("type", true))
        {
            $query = customSanitize($this->input->get("query", true));
            $type = customSanitize($this->input->get("type", true));
            // $poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
            $priority = ($this->input->get("priority", true)) ? $this->input->get("priority", true):"";
            
            $show_expired_licenses = (isset($_GET["show_expired_licenses"]) && $_GET["show_expired_licenses"]=="yes") ? $this->input->get("show_expired_licenses", true):"";
            
            
            $parameters = array( "start"=>0, "limit"=>100, "priority"=>$priority, "show_expired_licenses"=>$show_expired_licenses);
            
            
            $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="" && validateUuid($_GET["inspectorID"]))?  $this->getInspectorIdByUuid($this->input->get("inspectorID", true)):"";
            
            
            if($inspectorID!=""){
                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                
                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                    $parameters["group_id"] = $inspectorGroupData["group_id"];
                }
            }
            
            if($type == "activity_code")
            {
                $parameters["activity_id"] = $query;
            }
            else if($type == "address")
            {
                $parameters["company_address"] = $query;
            }
            else
            {
                $parameters["query"] = $query;
            }
            
            $data = $this->Pool_model->searchPoolTasks($parameters);
            
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"] = "error";
                $this->_data["msg"] = "No record found";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function searchPoolTaskByCompany_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if(
            isset($parm["query"]) &&
            isset($parm["type"])
            )
        {
            $query = customSanitize($parm["query"]);
            $type = customSanitize($parm["type"]);
            // $poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
            $priority = (isset($parm["priority"]) && $parm["priority"]!="") ? $parm["priority"]:"";
            
            $show_expired_licenses = (isset($parm["show_expired_licenses"]) && $parm["show_expired_licenses"]=="yes") ? $parm["show_expired_licenses"]:"";
            
            
            $parameters = array( "start"=>0, "limit"=>100, "priority"=>$priority, "show_expired_licenses"=>$show_expired_licenses);
            
            
            $inspectorID = (isset($parm["inspectorID"]) && $parm["inspectorID"]!="" && validateUuid($parm["inspectorID"]))?  $this->getInspectorIdByUuid($parm["inspectorID"]):"";
            
            
            if($inspectorID!=""){
                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                
                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                    $parameters["group_id"] = $inspectorGroupData["group_id"];
                }
            }
            
            if($type == "activity_code")
            {
                $parameters["activity_id"] = $query;
            }
            else if($type == "address")
            {
                $parameters["company_address"] = $query;
            }
            else
            {
                $parameters["query"] = $query;
            }
            
            
            
            $data = $this->Pool_model->searchPoolTasks($parameters);
            
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"] = "error";
                $this->_data["msg"] = "No record found";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    
    
    function searchPoolTaskByByRadius_get()
    {
        
        $fetch_flag = false;
        $radius = "";
        $lat = "";
        $lng = "";
        
        if($this->input->get("radius", true) && $this->input->get("lat", true) && $this->input->get("lng", true))
        {
            $radius = (customSanitize($this->input->get("radius", true))/1000);
            $lat = customSanitize($this->input->get("lat", true));
            $lng = customSanitize($this->input->get("lng", true));
            
            $fetch_flag = true;
        }
        $priority = ($this->input->get("priority", true)) ? $this->input->get("priority", true):"";
        
        $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="" && validateUuid($_GET["inspectorID"]))? $this->getInspectorIdByUuid( $this->input->get("inspectorID", true)):"";
        $show_expired_licenses = (isset($_GET["show_expired_licenses"]) && $_GET["show_expired_licenses"]=="yes") ? $this->input->get("show_expired_licenses", true):"";
        
        
        
        //$poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
        $parameters = array("start"=>0, "limit"=>100, "lat"=>$lat,
            "lng"=>$lng, "radius"=>$radius, "priority"=>$priority,
            "show_expired_licenses"=>$show_expired_licenses);
        
        if($inspectorID!=""){
            $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
            
            if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                $parameters["group_id"] = $inspectorGroupData["group_id"];
            }
        }
        
        
        
        if($this->input->get("activity_code", true))
        {
            $parameters["activity_code"] = $this->input->get("activity_code", true);
            $fetch_flag = true;
        }
        
        if($this->input->get("company_address", true))
        {
            $parameters["company_address"] = $this->input->get("company_address", true);
            $fetch_flag = true;
        }
        
        
        if( $fetch_flag ){
            $data = $this->Pool_model->searchPoolTasksByRadius($parameters);
            
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"] = "error";
                $this->_data["msg"] = "No record found";
            }
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function searchPoolTaskByByRadius_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        
        $fetch_flag = false;
        $radius = "";
        $lat = "";
        $lng = "";
        
        if(
            isset($parm["radius"]) &&
            isset($parm["lat"]) &&
            isset($parm["lng"])
            
            )
        {
            $radius = (customSanitize($parm["radius"])/1000);
            $lat = customSanitize($parm["lat"]);
            $lng = customSanitize($parm["lng"]);
            
            $fetch_flag = true;
        }
        $priority = (isset($parm["priority"])) ? $parm["priority"]:"";
        
        $inspectorID = (isset($parm["inspectorID"]) && $parm["inspectorID"]!="" && validateUuid($parm["inspectorID"]))?  $this->getInspectorIdByUuid($parm["inspectorID"]):"";
        $show_expired_licenses = (isset($parm["show_expired_licenses"]) && $parm["show_expired_licenses"]=="yes") ?  $parm["show_expired_licenses"]:"";
        
        $type = (isset($parm["type"]) && $parm["type"]!="") ? $parm["type"]:"";
        
        
        
        //$poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
        $parameters = array("start"=>0, "limit"=>100, "lat"=>$lat,
            "lng"=>$lng, "radius"=>$radius, "priority"=>$priority,
            "show_expired_licenses"=>$show_expired_licenses, "type"=>$type);
        
        if($inspectorID!=""){
            $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
            
            if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                $parameters["group_id"] = $inspectorGroupData["group_id"];
            }
        }
        
        
        
        if(isset($parm["activity_code"]) && $parm["activity_code"]!="")
        {
            $parameters["activity_code"] = $parm["activity_code"];
            $fetch_flag = true;
        }
        
        if(isset($parm["company_address"]) && $parm["company_address"]!="" )
        {
            $parameters["company_address"] =$parm["company_address"];
            $fetch_flag = true;
        }
        
        
        if( $fetch_flag ){
            $data = $this->Pool_model->searchPoolTasksByRadius($parameters);
            
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"] = "error";
                $this->_data["msg"] = "No record found";
            }
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    
    function searchPoolTaskByBySquare_get()
    {
        $fetch_flag = false;
        $swLat = "";
        $swLng = "";
        $seLat = "";
        $seLng = "";
        
        if($this->input->get("swLat", true) && $this->input->get("seLat", true) && $this->input->get("swLng", true) && $this->input->get("seLng", true))
        {
            
            $swLat= customSanitize($this->input->get("swLat", true));
            $swLng = customSanitize($this->input->get("swLng", true));
            
            $seLat= customSanitize($this->input->get("seLat", true));
            $seLng = customSanitize($this->input->get("seLng", true));
            $fetch_flag = true;
        }
        
        //$poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
        $priority = ($this->input->get("priority", true)) ? $this->input->get("priority", true):"";
        
        $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="" && validateUuid($_GET["inspectorID"]))? $this->getInspectorIdByUuid($this->input->get("inspectorID", true)):"";
        
        $show_expired_licenses = (isset($_GET["show_expired_licenses"]) && $_GET["show_expired_licenses"]=="yes") ? $this->input->get("show_expired_licenses", true):"";
        
        
        $parameters = array( "start"=>0, "limit"=>100, "swLat"=>$swLat, "swLng"=>$swLng,
            "seLat"=>$seLat, "seLng"=>$seLng, "priority"=>$priority, "show_expired_licenses"=>$show_expired_licenses);
        
        if($inspectorID!=""){
            $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
            
            if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                $parameters["group_id"] = $inspectorGroupData["group_id"];
            }
        }
        
        
        if($this->input->get("activity_code", true))
        {
            $parameters["activity_code"] = customSanitize($this->input->get("activity_code", true));
            $fetch_flag = true;
        }
        
        if($this->input->get("company_address", true))
        {
            $parameters["company_address"] = $this->input->get("company_address", true);
            $fetch_flag = true;
        }
        
        if($fetch_flag){
            $data = $this->Pool_model->searchPoolTasksBySquare($parameters);
            
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"] = "error";
                $this->_data["msg"] = "No record found";
            }
        }
        
        
        
        /*else
         {
         $this->_data['response'] = "error";
         $this->_data['msg'] = "Mandatory fields are missing";
         }*/
        
        $this->output($this->_data);
    }
    
    function searchPoolTaskByBySquare_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        $fetch_flag = false;
        $swLat = "";
        $swLng = "";
        $seLat = "";
        $seLng = "";
        
        if(
            isset($parm["swLat"]) &&
            isset($parm["seLat"]) &&
            isset($parm["swLng"]) &&
            isset($parm["seLng"])
            )
        {
            
            $swLat= customSanitize($parm["swLat"]);
            $swLng = customSanitize($parm["swLng"]);
            
            $seLat= customSanitize($parm["seLat"]);
            $seLng = customSanitize($parm["seLng"]);
            $fetch_flag = true;
        }
        
        //$poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
        $priority = (isset($parm["priority"]) && $parm["priority"]!="") ? $parm["priority"]:"";
        
        $inspectorID = (isset($parm["inspectorID"]) && $parm["inspectorID"]!="" && validateUuid($parm["inspectorID"]))?  $this->getInspectorIdByUuid($parm["inspectorID"]):"";
        
        $show_expired_licenses = (isset($parm["show_expired_licenses"]) && $parm["show_expired_licenses"]=="yes") ?$parm["show_expired_licenses"]:"";
        
        $type = (isset($parm["type"]) && $parm["type"]!="") ? $parm["type"]:"";
        
        $parameters = array( "start"=>0, "limit"=>100, "swLat"=>$swLat, "swLng"=>$swLng,
            "seLat"=>$seLat, "seLng"=>$seLng, "priority"=>$priority, "show_expired_licenses"=>$show_expired_licenses, "type"=>$type);
        
        if($inspectorID!=""){
            $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
            
            if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                $parameters["group_id"] = $inspectorGroupData["group_id"];
            }
        }
        
        
        if(isset($parm["activity_code"]) && $parm["activity_code"]!="")
        {
            $parameters["activity_code"] = customSanitize($parm["activity_code"]);
            $fetch_flag = true;
        }
        
        if(isset($parm["company_address"]) && $parm["company_address"]!="")
        {
            $parameters["company_address"] = $parm["company_address"];
            $fetch_flag = true;
        }
        
        
        
        
        if($fetch_flag){
            $data = $this->Pool_model->searchPoolTasksBySquare($parameters);
            
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"] = "error";
                $this->_data["msg"] = "No record found";
            }
        }
        
        
        
        /*else
         {
         $this->_data['response'] = "error";
         $this->_data['msg'] = "Mandatory fields are missing";
         }*/
        
        $this->output($this->_data);
    }
    
    
    function searchExternalOrgByName_get()
    {
        
        
        if($this->input->get("query", true))
        {
            $query = customSanitize($this->input->get("query", true));
            $data  = $this->Incident_model->getExternalOrgByName($query);
            if(is_array($data) && count($data)>0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }else{
                $this->_data["response"] = "error";
                $this->_data["msg"] = "no record found";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    
    /**
     * 2016-08-24
     * Inspector report section
     */
    
    function getInspectorGeneralReport_get(){
        if($this->input->get("inspector_id", true) && validateUuid($this->input->get("inspector_id", true)))
        {
            $parameters = array();
            $inspectorId =  $this->getInspectorIdByUuid($this->input->get("inspector_id", true));
            
            
            $this->_data["tasks"] = $this->Report_model->getInspectorTasksCountByTaskStatus( array("id"=>$inspectorId));
            $this->_data["avg_active_duration"] =  $this->Report_model->getInspectorAvgActiveInActiveHours( array("id"=>$inspectorId, "type"=>"active"));
            $this->_data["avg_inactive_duration"] =  $this->Report_model->getInspectorAvgActiveInActiveHours( array("id"=>$inspectorId, "type"=>"inactive"));
            $this->_data["avg_on_my_way_duration"] =  $this->Report_model->getAvgTaskAndOnWayTime( array("id"=>$inspectorId, "type"=>"on_way"));
            $this->_data["avg_task_duration"] =  $this->Report_model->getAvgTaskAndOnWayTime( array("id"=>$inspectorId, "type"=>"task"));
            
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        
        $whileList = array("avg_on_my_way_duration");
        $this->output($this->_data, true, $whileList);
        
        //$this->output($this->_data);
    }
    
    function getInspectorDashboardReport_get(){
        
        if($this->input->get("inspector_id", true) && validateUuid($this->input->get("inspector_id", true)))
        {
            $start_date = ($this->input->get("start_date", true) && validateDate($_GET["start_date"]))?customSanitize($this->input->get("start_date", true)):"";
            $end_date = ($this->input->get("end_date", true) && validateDate($_GET["end_date"]))?customSanitize($this->input->get("end_date", true)):"";
            
            
            $inspectorId =  $this->getInspectorIdByUuid(customSanitize($this->input->get("inspector_id", true)));
            $parameters = array("id"=>$inspectorId, "start_date"=>$start_date, "end_date"=>$end_date);
            
            
            $this->_data["tasks"] = $this->Report_model->getInspectorTasksCountByTaskStatus( $parameters);
            
            $this->_data["categories"] = $this->Report_model->getInspectorAssignedTasksByCategory($parameters);
            $this->_data["hours"] = $this->Report_model->getInspectorActiveInActiveHours($parameters);
            $this->_data["avg_time"] = $this->Report_model->getInspectorAvgTaskAndOnWayTime($parameters);
            $this->_data["avg_active_inactive"] = $this->Report_model->getAvgInsActiveInActiveHours($parameters);
            $this->_data["avg_daily_active_inactive"] = $this->Report_model->getInspectorDailyAverageActiveInActiveTime($parameters);
            $this->_data["task_report"] = $this->Report_model->getinspectorTaskReport($parameters);
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    function getInspectorDashboardReport_post(){
        
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if(
            isset($parm["inspector_id"]) &&
            validateUuid($parm["inspector_id"])
            )
        {
            $start_date = (isset($parm["start_date"]) && validateDate($parm["start_date"]))?customSanitize($parm["start_date"]):"";
            $end_date = (isset($parm["end_date"])  && validateDate($parm["end_date"]))?customSanitize($parm["end_date"]):"";
            $inspectorId =   $this->getInspectorIdByUuid(customSanitize($parm["inspector_id"]));
            $parameters = array("id"=>$inspectorId, "start_date"=>$start_date, "end_date"=>$end_date);
            
            $this->_data["tasks"] = $this->Report_model->getInspectorTasksCountByTaskStatus( $parameters);
            
            $this->_data["categories"] = $this->Report_model->getInspectorAssignedTasksByCategory($parameters);
            $this->_data["hours"] = $this->Report_model->getInspectorActiveInActiveHours($parameters);
            $this->_data["avg_time"] = $this->Report_model->getInspectorAvgTaskAndOnWayTime($parameters);
            $this->_data["avg_active_inactive"] = $this->Report_model->getAvgInsActiveInActiveHours($parameters);
            $this->_data["avg_daily_active_inactive"] = $this->Report_model->getInspectorDailyAverageActiveInActiveTime($parameters);
            $this->_data["task_report"] = $this->Report_model->getinspectorTaskReport($parameters);
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    /*
     * 2016-09-08
     * app version and e-permit
     * **/
    function getAppVersion_get(){
        $this->output(array("version"=>"1.3"));
    }
    
    
    
    function getePermitForEstablishments_get(){
        
        $parameters = array();
        
        
        $parameters["PermitId"] = (isset($_GET["permit_no"]) && $_GET["permit_no"]!="" )?$this->input->get("permit_no", true):NULL;
        $parameters["licNumber"] = (isset($_GET["license_no"]) && $_GET["license_no"]!="" )?$this->input->get("license_no", true):NULL;
        $parameters["PermitType"] = (isset($_GET["permit_type"]) && $_GET["permit_type"]!="" )?$this->input->get("permit_type", true):NULL;
        $parameters["CompanyName"] = (isset($_GET["establishment_name"]) && $_GET["establishment_name"]!="" )?$this->input->get("establishment_name", true):NULL;
        // $parameters["address"] = (isset($_GET["address"]) && $_GET["address"]!="" )?$_GET["address"]:"";
        //$parameters["alternative_no"] = (isset($_GET["alternative_no"]) && $_GET["alternative_no"]!="" )?$_GET["alternative_no"]:"";
        $parameters["Issuedate"] = (isset($_GET["issue_date"]) && $_GET["issue_date"]!="" )?$this->input->get("issue_date", true):NULL;
        $parameters["Expirydate"] = (isset($_GET["expire_date"]) && $_GET["expire_date"]!="" )?$this->input->get("expire_date", true):NULL;
        $parameters["SubVenue"] = (isset($_GET["SubVenue"]) && $_GET["SubVenue"]!="" )?$this->input->get("SubVenue", true):NULL;
        $parameters["IncludeExpired"] = (isset($_GET["IncludeExpired"]) && $_GET["IncludeExpired"]!="" )?$this->input->get("IncludeExpired", true):"Yes";
        //In search includeExpire always will be YES
        //$parameters["IncludeExpired"] = "Yes";
        
        
        if(is_array($parameters) && count($parameters)>0){
            
            $data = array();
            if( strtolower(trim($parameters["PermitType"])) == "timeshare")
            {
                $data = $this->Epermit_model->searchTimeshareUnitPermits($parameters);
            }
            else if( strtolower(trim($parameters["PermitType"])) == "holidayhome")
            {
                $data = $this->Dta_model->searchHolidayHomeUnitPermits($parameters);
            }
            else{
                $data = $this->Epermit_model->getePermitForEstablishments($parameters);
            }
            
            
            if(is_array($data) && count($data) >0){
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }
            else{
                $this->_data["response"] = "error";
            }
            
        }else{
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
        
    }
    
    function getePermitForEstablishments_post()
    {
        
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        $parameters = array();
        
        
        $parameters["PermitId"] = (isset($parm["permit_no"]) && $parm["permit_no"]!="" )?$parm["permit_no"]:NULL;
        $parameters["licNumber"] = (isset($parm["license_no"]) && $parm["license_no"]!="" )? $parm["license_no"]:NULL;
        $parameters["PermitType"] = (isset($parm["permit_type"]) && $parm["permit_type"]!="" )?$parm["permit_type"]:NULL;
        $parameters["CompanyName"] = (isset($parm["establishment_name"]) && $parm["establishment_name"]!="" )?$parm["establishment_name"]:NULL;
        $parameters["Issuedate"] = (isset($parm["issue_date"]) && $parm["issue_date"]!="" )?$parm["issue_date"]:NULL;
        $parameters["Expirydate"] = (isset($parm["expire_date"]) && $parm["expire_date"]!="" )?$parm["expire_date"]:NULL;
        $parameters["SubVenue"] = (isset($parm["SubVenue"]) && $parm["SubVenue"]!="" )?$parm["SubVenue"]:NULL;
        $parameters["IncludeExpired"] = (isset($parm["IncludeExpired"]) && $parm["IncludeExpired"]!="" )?$parm["IncludeExpired"]:"Yes";
        //In search includeExpire always will be YES
        //$parameters["IncludeExpired"] = "Yes";
        
        
        if(is_array($parameters) && count($parameters)>0)
        {
            
            
            $data = array();
            if( strtolower(trim($parameters["PermitType"])) == "timeshare")
            {
                $data = $this->Epermit_model->searchTimeshareUnitPermits($parameters);
            }
            else if( strtolower(trim($parameters["PermitType"])) == "holidayhome")
            {
                $data = $this->Dta_model->searchHolidayHomeUnitPermits($parameters);
            }
            else{
                $data = $this->Epermit_model->getePermitForEstablishments($parameters);
            }
            
            if(is_array($data) && count($data) >0){
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }
            else{
                $this->_data["response"] = "error";
            }
            
        }else{
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
        
    }
    
    
    
    function downloadPermitByPermitNo_get()
    {
        
        
        if($this->input->get("permitNo", true)  && $this->input->get("permitNo", true)!="" )
        {
            $permitNo = $this->input->get("permitNo", true);
            $ReportID = (isset($_GET["ReportID"]) && $_GET["ReportID"]!= "")?  $this->input->get("ReportID", true):"";
            
            $permit_url = "";
            if(file_exists(FILE_SERVER_PATH.$permitNo.".pdf") && filesize(FILE_SERVER_PATH.$permitNo.".pdf") > 0)
            {
                $permit_url = $permitNo.".pdf";
            }
            else
            {
                if($ReportID!= "")
                {
                    $downloadEpermitPDFResponse = $this->Epermit_model->getPDFByPermitNo(array("permitID"=>$permitNo, "reportID"=>$ReportID));
                    if( isset($downloadEpermitPDFResponse["status"]) && $downloadEpermitPDFResponse["status"] == "success")
                    {
                        $permit_url  = $downloadEpermitPDFResponse["file_path"] ;
                        $this->Sql_model->updateRecord("e_permits", array("permit_url"=>$permit_url), array("permitID"=>$permitNo, "reportID"=>$ReportID));
                    }
                }else
                {
                    
                    $downloadEpermitPDFResponse = $this->Dta_model->downloadPermitByPermitNumber(array("PermitId"=>$permitNo));
                    if( isset($downloadEpermitPDFResponse["status"]) && $downloadEpermitPDFResponse["status"] == "success")
                    {
                        $permit_url  = $downloadEpermitPDFResponse["file_path"] ;
                        $this->Sql_model->updateRecord("e_permits", array("permit_url"=>$permit_url), array("permitID"=>$permitNo, "reportID"=>$ReportID));
                    }
                }
                
            }
            
            if($permit_url!="")
            {
                $this->_data["response"] ="success";
                $this->_data["permit_url"] = $permit_url;
            }else{
                $this->_data["response"] = "error";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
        
    }
    
    function downloadPermitByPermitNo_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if(isset($parm["permitNo"]) && $parm["permitNo"]!= "" )
        {
            $permitNo =  $parm["permitNo"];
            $ReportID =  (isset($parm["ReportID"]) && $parm["ReportID"]!= "")? $parm["ReportID"]:"";
            
            
            $permit_url = "";
            if(file_exists(FILE_SERVER_PATH.$permitNo.".pdf") && filesize(FILE_SERVER_PATH.$permitNo.".pdf") > 0)
            {
                $permit_url = $permitNo.".pdf";
            }
            else
            {
                if($ReportID!= "")
                {
                    $downloadEpermitPDFResponse = $this->Epermit_model->getPDFByPermitNo(array("permitID"=>$permitNo, "reportID"=>$ReportID));
                    if( isset($downloadEpermitPDFResponse["status"]) && $downloadEpermitPDFResponse["status"] == "success")
                    {
                        $permit_url  = $downloadEpermitPDFResponse["file_path"] ;
                        $this->Sql_model->updateRecord("e_permits", array("permit_url"=>$permit_url), array("permitID"=>$permitNo, "reportID"=>$ReportID));
                    }
                    
                }
                else {
                    
                    
                    $downloadEpermitPDFResponse = $this->Dta_model->downloadPermitByPermitNumber(array("PermitId"=>$permitNo));
                    if( isset($downloadEpermitPDFResponse["status"]) && $downloadEpermitPDFResponse["status"] == "success")
                    {
                        $permit_url  = $downloadEpermitPDFResponse["file_path"] ;
                        $this->Sql_model->updateRecord("e_permits", array("permit_url"=>$permit_url), array("permitID"=>$permitNo, "reportID"=>$ReportID));
                    }
                    
                }
                
            }
            
            if($permit_url!="")
            {
                $this->_data["response"] ="success";
                $this->_data["permit_url"] = $permit_url;
            }else{
                $this->_data["response"] = "error";
            }
            
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
        
    }
    
    
    
    
    /*
     * Chat methods
     * */
    
    
    function getChatHistory_get(){
        
        if ($this->input->get('inspectorID', true) &&  validateUuid($this->input->get('inspectorID', true)) && $this->input->get('userID', true) &&  is_numeric($this->input->get('userID', true))) {
            $inspectorID = $this->getInspectorIdByUuid($this->input->get('inspectorID', true));
            $userID= $this->input->get('userID', true);
            $type= customSanitize($this->input->get('type', true));
            
            $parameters = array("inspectorID"=>$inspectorID, "admin_id"=>$userID, "type"=>$type, "start"=>0, "limit"=>50);
            
            if(isset($_GET["start"]) && is_numeric($_GET["start"]) && isset($_GET["limit"]) && is_numeric($_GET["limit"]))
            {
                $parameters["start"] =  $this->input->get('start', true);
                $parameters["limit"] =  $this->input->get('limit', true);
            }
            
            
            $totalChatRecord  =  $this->ChatModel->countChatRecord($parameters);
            $data = $this->ChatModel->getChatHistoryByInspectorID($parameters);
            
            if(is_array($data) && count($data) >0 )
            {
                
                $this->_data["response"] = "success";
                $this->_data["total_records"] = $totalChatRecord;
                $this->_data["data"] = array_reverse($data);
            }else{
                $this->_data["response"] = "error";
            }
            
            
        }else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        
        $this->output($this->_data);
    }
    
    
    function getChatHistory_post(){
        
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (
            isset($parm["inspectorID"]) &&
            validateUuid($parm["inspectorID"]) &&
            isset($parm["userID"]) &&
            is_numeric($parm["userID"]) &&
            isset($parm["type"])
            ) {
                $inspectorID = $this->getInspectorIdByUuid($parm["inspectorID"]);
                $userID= $parm["userID"];
                $type= customSanitize($parm["type"]);
                
                $parameters = array("inspectorID"=>$inspectorID, "admin_id"=>$userID, "type"=>$type, "start"=>0, "limit"=>50);
                
                if(isset($parm["start"]) && is_numeric($parm["start"]) && isset($parm["limit"]) && is_numeric($parm["limit"]))
                {
                    $parameters["start"] =  $parm["start"];
                    $parameters["limit"] =  $parm["limit"];
                }
                
                
                $totalChatRecord  =  $this->ChatModel->countChatRecord($parameters);
                $data = $this->ChatModel->getChatHistoryByInspectorID($parameters);
                
                if(is_array($data) && count($data) >0 )
                {
                    
                    $this->_data["response"] = "success";
                    $this->_data["total_records"] = $totalChatRecord;
                    $this->_data["data"] = array_reverse($data);
                }else{
                    $this->_data["response"] = "error";
                }
                
                
            }else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory parameters are missing";
            }
            
            $this->output($this->_data);
    }
    
    function sendMessageToAdmin_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        
        if(isset($data["inspectorID"]) && validateUuid($data["inspectorID"]) &&  isset($data["userID"]) && is_numeric($data["userID"]) && isset($data["message"]) && $data["message"]!="")
        {
            $inspectorId = $this->getInspectorIdByUuid($data["inspectorID"]);
            $inspectorData = $this->Sql_model->get_table_colums("inspectors", "first_name", " WHERE id = ".$inspectorId."", true);
            
            if(is_array($inspectorData) && count($inspectorData) >0)
            {
                $isSuspendedData = $this->Sql_model->get_table_colums("suspend_account", " top 1 * ", " WHERE inspector_id = ".$inspectorId." order by entry_datetime desc ", true);
                $isLocked = false;
                
                if(isset($isSuspendedData["id"]) && ($isSuspendedData["id"]) > 0 &&  ($isSuspendedData["suspend_till"] - time()) > 0 ){ $isLocked = true;  }
                if($isLocked== true)
                {
                    $this->_data["response"] = "error";
                    $this->_data["message"] = "Chat is suspended for one minute";
                    $this->_data["code"] = "801";
                }
                else{
                    
                    $shouldSuspend = false;
                    $lastMsgData = $this->Sql_model->get_table_colums("chat_room", " top 1 id, senderID, senderType, messageDateTime ", " WHERE senderID = ".$inspectorId." AND senderType = 'inspector' order by messageDateTime  desc  ", true);
                    
                    
                    if(isset($lastMsgData["id"]) && $lastMsgData["id"] > 0 &&   (time() -  strtotime($lastMsgData["messageDateTime"]) ) < 5 )
                    {
                        $shouldSuspend = true;
                    }
                    
                    if($shouldSuspend == true)
                    {
                        $suspendParameters  = array("inspector_id"=>$inspectorId, "suspend_till"=>(time()+60), "entry_datetime"=>date("Y-m-d H:i:s", time()));
                        if($this->Sql_model->insertRecord("suspend_account",$suspendParameters)){
                            $this->_data["response"] = "error";
                            $this->_data["message"] = "user chat is suspended for one minutes";
                            $this->_data["code"] = "802";
                        }else{
                            $this->_data["response"] = "error";
                        }
                        
                    }else
                    {
                        $filedParameters = array("senderID"=>$inspectorId, "message"=>$data["message"], "senderType"=>"inspector", "senderName"=>$inspectorData["first_name"], "receiverID"=>$data["userID"], "receiverType"=>$data["type"], "messageDateTime"=>date("Y-m-d H:i:s", time()));
                        if($this->Sql_model->insertRecord("chat_room",$filedParameters)){
                            $this->_data["response"] = "success";
                        }else{
                            $this->_data["response"] = "error";
                        }
                    }
                    
                }
                
                
            }else
            {
                $this->_data["response"] = "error";
            }
            
            
            
        }else{
            $this->_data["response"] = "error";
            $this->_data["msg"] = "Mandatory parameters are missing";
        }
        
        $this->output($this->_data);
    }
    
    //get admin list for inspector chat module
    function getAdminAndHOSListForInspector_get()
    {
        
        if ($this->input->get('inspectorID', true) &&  validateUuid($this->input->get('inspectorID', true))) {
            $inspectorID = $this->getInspectorIdByUuid($this->input->get('inspectorID', true));
            $data = $this->ChatModel->getHOSAndAdminList($inspectorID);
            
            if(is_array($data) && count($data) >0 )
            {
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }else{
                $this->_data["response"] = "error";
            }
            
            
        }else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        
        $this->output($this->_data);
        
    }
    
    function getAdminAndHOSListForInspector_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (
            isset($parm["inspectorID"]) &&
            validateUuid($parm["inspectorID"])
            ) {
                $inspectorID = $this->getInspectorIdByUuid($parm["inspectorID"]);
                $data = $this->ChatModel->getHOSAndAdminList($inspectorID);
                
                if(is_array($data) && count($data) >0 )
                {
                    $this->_data["response"] = "success";
                    $this->_data["data"] = $data;
                }else{
                    $this->_data["response"] = "error";
                }
                
                
            }else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory parameters are missing";
            }
            
            $this->output($this->_data);
            
    }
    
    
    function getCompanyPermitsByID_get()
    {
        if ($this->input->get('companyID', true) &&  is_numeric($this->input->get('companyID', true))) {
            $companyID = $this->input->get('companyID', true);
            $data = $this->Epermit_model->getCompanyPermitsByID($companyID);
            
            if(is_array($data) && count($data) >0 )
            {
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }else{
                $this->_data["response"] = "error";
            }
            
            
        }else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        
        $this->output($this->_data);
        
    }
    
    // sprint 18 (date 2017-01-26)
    
    function getPermitsInfo_get()
    {
        
        //if ($this->input->get('permitId', true) &&  is_numeric($this->input->get('permitId', true))) {
        $data = $this->Permits_info_model->getPermitsInfo();
        
        if(is_array($data) && count($data) >0 )
        {
            $this->_data["response"] = "success";
            $this->_data["data"] = $data;
        }else{
            $this->_data["response"] = "error";
        }
        
        
        /*}else
         {
         $this->_data['response'] = "error";
         $this->_data['msg'] = "Mandatory parameters are missing";
         }*/
        
        $this->output($this->_data);
        
    }
    
    function insertPermits_get()
    {
        die('Access Denied');
        // $this->Permits_info_model->insertPermits();
        //exit();
    }
    
    
    function getTaskQuestionListWithResult_get()
    {
        if ($this->input->get('listID', true) &&  is_numeric($this->input->get('listID', true)) && $this->input->get('taskID', true) && is_numeric($this->input->get('taskID', true))) {
            
            $listID = $this->input->get('listID', true);
            $taskID = $this->input->get('taskID', true);
            $checkListData = $this->User_model->getCategoryDetailsByListID($listID);
            
            
            
            
            if(isset($checkListData["is_dst_category"]) && $checkListData["is_dst_category"]!="" && $checkListData["is_dst_category"]==1)
            {
                $data = $this->User_model->get_list_questions_for_dst($listID, $taskID, true);
            }else
            {
                $data = $this->User_model->get_list_questions($listID, $taskID);
            }
            
            if(is_array($data) && count($data) > 0)
            {
                if(isset($data["is_classification_list"]) && $data["is_classification_list"]=="yes")
                {
                    $this->_data["categories"] = $this->User_model->getClassificationCategoriesListForQuestions($listID);
                    unset($data["is_classification_list"]);
                }
                
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"]= "error";
            }
            
        }else{
            $this->_data["response"] = "error";
            $this->_data["msg"] = "Mandatory parameters are missing";
        }
        
        
        $whiteList = array("is_selected", "valication_code");
        $this->output($this->_data, true, $whiteList);
        
        //$this->output($this->_data);
        //this->get_list_questions($value['list_id'], $value['id']);
    }
    
    
    private function pushUnitInspectionToVMSByCloseTask($task_id, $inspector_id)
    {
        
        $taskData = $this->User_model->getTaskDetailByID($task_id);
        $expectedViolations = $this->User_model->getTaskViolationHistory($task_id);
        $syncVMSFlag = true;
        
        $inspectorData = $this->Sql_model->get_table_colums("inspectors", " employee_id , first_name", " WHERE id = ".$inspector_id."", true);
        $checklistConfiguration = $this->Sql_model->get_table_colums("checklist_configurations", " * ", " WHERE checklist_id = ". $taskData["list_id"]."", true);
        
        if(isset($checklistConfiguration["push_violation"]) && $checklistConfiguration["push_violation"] == 0)
        {
            $syncVMSFlag = false;
        }
        if(is_array($expectedViolations) && count($expectedViolations) > 0){
            
            //commit vms untill vms add new add inspection functionality
            $activityCode = 5510002;
            $activityName = "Guest House";
            $activityNameArb = "نزَل";
            
            if(isset($taskData["activity_codes"][0]["activity_code"]))
            {
                $activityCode = $taskData["activity_codes"][0]["activity_code"];
                $activityName = $taskData["activity_codes"][0]["activity_name"];
                $activityNameArb = $taskData["activity_codes"][0]["activity_name_arabic"];
            }
            
            $vmsFields = array("InspectionRefNumber"=>$task_id,  "LicenseNumber"=>$taskData["license_info"],  "EmployeeID"=>$inspectorData["employee_id"], "InspectionTypeID"=>$taskData["ins_type_id"], "InspectorName"=>$inspectorData["first_name"], "EstablishmentName"=>$taskData["company_name"],
                "EstablishmentName_Arb"=>$taskData["company_name_arabic"],"ActivityCode"=>$activityCode, "Activity"=>$activityName,
                "Activity_Arb"=>$activityNameArb, "InspectionDate"=>date("Y-m-d H:i:s", time()), "alternativeNumber"=>"", "vioaltionData"=>$expectedViolations, "Comment"=>$taskData["externalNotes"]);
            
            
            $vmsResponse = array();
            /*
             * 2017-12-19
             * Change to send multiple inspection to vms for co-inspection
             * */
            
            if($syncVMSFlag == true)
            {
                if($taskData["inspection_type"] == "co-inspection") {
                    $vmsResponse = $this->Vms_model->InsertCoInspectionDetails($vmsFields) ;
                }else{
                    $vmsResponse = $this->Vms_model->InsertInspectionDetails($vmsFields) ;
                }
            }
            
            
            
            
            
            if(isset($vmsResponse["response"]) && $vmsResponse["response"] == "success")
            {
                if($taskData["inspection_type"] != "co-inspection") {
                    $task_fields["establishment_violation_id"] = $vmsResponse["EstablishmentViolationId"];
                }
                
                $expectedViolations["EstablishmentViolationId"] = $vmsResponse["EstablishmentViolationId"];
                $expectedViolations["TotalAmount"] = $vmsResponse["TotalAmount"];
                $expectedViolations["Violations"] = $vmsResponse["Violations"];
                $expectedViolations["referenceID"] = $task_id;
                $expectedViolations["InspectionType"] = $taskData["inspection_type"];
                
            }
            else if(isset($vmsResponse["error_no"]))
            {
                if($taskData["inspection_type"] != "co-inspection") {
                    $task_fields["error_code"] = $vmsResponse["error_no"];
                    $task_fields["error_description"] = $vmsResponse["description"];
                }
                
            }
            
            $this->Sql_model->updateRecord('tasks',$task_fields, array('id'=>$task_id));
            
            if(is_array($expectedViolations) && count($expectedViolations)>0){
                
                
                
                $designationEng = array("1"=>"Manager", "2"=>"Owner", "3"=>"PRO", "4"=>"Secretary", "5"=>"Others");
                $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");
                
                
                $email = "";
                $company_data  = $this->Sql_model->get_table_colums("companies", " id, pro_email,email_address, company_name, company_name_arabic,	license_info,address, phone_no , contact_provided_by, contact_provider_name, contact_designation, contact_provided_by, pro_contact_no ", " WHERE id = ".$taskData["company_id"]."", true);
                
                if($company_data["pro_email"] && $company_data["pro_email"]!=""){
                    $email = $company_data["pro_email"];
                }
                else if($company_data["email_address"] && $company_data["email_address"]!=""){
                    $email = $company_data["email_address"];
                }
                
                
                $resultTDAmount = array();
                
                if(isset($expectedViolations['Violations'])) {
                    
                    if(isset($expectedViolations['Violations']['Violation']->OriginalAmount))
                    {
                        $OriginalAmount = floatval((string)$expectedViolations['Violations']['Violation']->OriginalAmount);
                        $resultTDAmount[(string)$expectedViolations['Violations']['Violation']->ViolationId] = ($OriginalAmount >0 )?$OriginalAmount:0;
                        
                    }else{
                        
                        foreach ($expectedViolations['Violations']['Violation'] as $key => $violation) {
                            
                            $OriginalAmount = floatval((string)$violation->OriginalAmount);
                            $resultTDAmount[(string)$violation->ViolationId] = ($OriginalAmount >0 )?$OriginalAmount:0;
                        }
                    }
                }
                
                
                
                $this->_data["OriginalAmount"] = $resultTDAmount;
                $this->_data["TotalAmount"] = (isset($expectedViolations['TotalAmount']))?floatval($expectedViolations['TotalAmount']):0;
                
                
                
                $Violations_data = $this->User_model->getTaskViolationHistory($task_id);
                
                $this->_data["company_data"] = $company_data;
                $this->_data["inspector_data"] = $this->Sql_model->get_table_colums("inspectors", " id, first_name", " WHERE id = ".$inspector_id."", true);
                $this->_data["expected_violations"] = $Violations_data;
                $this->_data["site_url"] = SITE_URL;
                $this->_data["contact_provider_name"] = $company_data["contact_provider_name"];
                $this->_data["contact_provider_designation"] = $designationArb[$company_data["contact_provided_by"]];
                $this->_data["contact_no"] = $company_data["pro_contact_no"];
                $this->_data["hh_unit_permits"] =  array();
                $selected_page = "hh_inspection_email_template";
                
                $hh_packageTask = $this->Sql_model->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=".$task_id."", true);
                if(is_array($hh_packageTask) && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"]!="")
                {
                    $this->_data["hh_unit_permits"] =  $this->User_model->getHHViolationAndPermitsByPackageID($hh_packageTask["packageID"], $task_id);
                    $selected_page = "hh_inspection_email_template";
                }
                
                $this->load->library('email');
                
                $this->_data["taskID"] = $task_id;
                $subject = "Violation report - Dubai Tourism -  تقرير مخالفة- دائرة السياحة والتسويق التجاري";
                $message =$this->load->view($selected_page,$this->_data,TRUE);
                
                //file_put_contents(time().'emailTemp.html', $message);
                file_put_contents(FILE_SERVER_PATH.$task_id.".html", $message);
                if(isset($email) &&  $email!="")
                {
                    $result = $this->email
                    ->from(FROM_EMAIL)
                    ->to($email)
                    ->subject($subject)
                    ->message($message)
                    ->send();
                    
                    if($result){
                        $this->Sql_model->insertRecord("sent_emails_record", array("taskID"=>$task_id, "emailStatus"=>1));
                    }else{
                        $this->Sql_model->insertRecord("sent_emails_record", array("taskID"=>$task_id, "emailStatus"=>0));
                    }
                    
                    
                }
                
                if(isset($taskData["pro_contact_no"]) && $taskData["pro_contact_no"]!= "")
                {
                    if(SMS_STATUS == "active")
                    {
                        
                        $estSms  = $this->Sql_model->get_table_colums("general_setting", "setting_value", " WHERE setting_key='EST_SMS'", true);
                        $message  = (isset($estSms["setting_value"]) && $estSms["setting_value"]!="")?$estSms["setting_value"]:"";
                        
                        if($message!= "")
                        {
                            $smsLicense = (isset($taskData["license_info"]) && $taskData["license_info"]!= "")? $taskData["license_info"]: "None";
                            $message =  str_replace("##LicenseNumber##", $smsLicense,$message );
                            $message =  str_replace("##ReferenceNumber##", $task_id,$message );
                            
                            $this->Freezone_model->sendSms($taskData["pro_contact_no"], $message);
                        }
                            
                       
                    }
                    
                    
                }
                
                
                
                
                
                $this->Vms_model->UploadDocumentRec($expectedViolations);
            }
            
        }
    }
    
    
    /*
     * 2017-03-22
     * search drivers by name
     * */
    
    function searchFreelanceDriverByName_get()
    {
        
        if ($this->input->get('driverName', true) || $this->input->get('driverNumber', true) ) {
            
            $driverName = customSanitize($this->input->get('driverName', true));
            $driverNumber = customSanitize($this->input->get('driverNumber', true));
            
            $parameters = array("driverName"=>$driverName, "driverNumber"=>$driverNumber);
            
            $data = $this->Freelance_driver_model->searchDriverByName($parameters);
            
            if(is_array($data) && count($data) > 0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"]= "error";
            }
            
        }else{
            $this->_data["response"] = "error";
            $this->_data["msg"] = "Mandatory parameters are missing";
        }
        
        $this->output($this->_data);
        
    }
    
    function searchFreelanceDriverByName_post()
    {
        
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        if( isset( $data["driverName"]) || isset($data["driverNumber"]))
        {
            $driverName = customSanitize($data["driverName"]);
            $driverNumber = customSanitize($data["driverNumber"]);
            
            $parameters = array("driverName"=>$driverName, "driverNumber"=>$driverNumber);
            
            $data = $this->Freelance_driver_model->searchDriverByName($parameters);
            
            if(is_array($data) && count($data) > 0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"]= "error";
            }
        }
        else{
            
            $this->_data["response"] = "error";
            $this->_data["msg"] = "Mandatory parameters are missing";
        }
        
        
        $this->output($this->_data);
        
    }
    
    
    
    /*
     * 2017-03-22
     * get question list by listID
     * */
    
    function getQuestionListByListID_get()
    {
        
        
        $listID = (isset($_GET["listID"]) && $_GET["listID"]!="")? $_GET["listID"]: "";
        
        $classification =  (isset($_GET["classification"]) && $_GET["classification"]!="")? $_GET["classification"]: "";
        $unitType  = (isset($_GET["unitType"]) && $_GET["unitType"]!="")? $_GET["unitType"]: "";
        $permitNumber  = (isset($_GET["permitNumber"]) && $_GET["permitNumber"]!="")? $_GET["permitNumber"]: "";
        
        if($classification!="" &&  $unitType!="" && $permitNumber!="")
        {
            $questionerList = $this->Sql_model->get_table_colums('questionnaire_list', '*');
            if(strtolower($classification)=="standard" && strtoupper($unitType)=="APARTMENT"){
                //getChecklistId
                $listID  =  $this->getChecklistId("شقق سياحة", $questionerList);
                // $questionListData['id']= 25;
            }else if(strtolower($classification)=="standard" && strtoupper($unitType)=="STUDIO"){
                //getChecklistId
                $listID  =  $this->getChecklistId("شقق سياحة", $questionerList);
                // $questionListData['id']= 25;
            }else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="APARTMENT"){
                //getChecklistId
                $listID  =  $this->getChecklistId("شقق فخمة", $questionerList);
                // $questionListData['id']= 25;
            }
                else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="STUDIO"){
                    //getChecklistId
                    $listID  =  $this->getChecklistId("شقق فخمة", $questionerList);
                    // $questionListData['id']= 25;
                }else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="VILLA"){
                    //getChecklistId
                    $listID  =  $this->getChecklistId("فلل سياحة", $questionerList);
                    // $questionListData['id']= 25;
                }else if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="VILLA"){
                    //getChecklistId
                    $listID  =  $this->getChecklistId("فلل فخمة", $questionerList);
                    // $questionListData['id']= 25;
                }else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="FARM"){
                    //getChecklistId
                    $listID =  $this->getChecklistId("مزارع", $questionerList);
                    // $questionListData['id']= 25;
                }
        }
        
        
        if($listID!="" && is_numeric($listID))
        {
            $data = $this->User_model->get_list_questions($listID);
            
            
            if(is_array($data) && count($data) > 0)
            {
                if(isset($data["is_classification_list"]) && $data["is_classification_list"]=="yes")
                {
                    $this->_data["categories"] = $this->User_model->getClassificationCategoriesListForQuestions($listID);
                    unset($data["is_classification_list"]);
                }
                
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"]= "error";
            }
        }
        else{
            $this->_data["response"] = "error";
            $this->_data["msg"] = "Mandatory parameters are missing";
        }
        
        
        
        
        $whiteList = array("is_selected");
        $this->output($this->_data, true, $whiteList);
    }
    
    function getQuestionListByListID_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        $listID =(isset($data["listID"]) && $data["listID"]!="")? $data["listID"]: "";
        
        $classification =  (isset($data["classification"]) && $data["classification"]!="")? $data["classification"]: "";
        $unitType  = (isset($data["unitType"]) && $data["unitType"]!="")? $data["unitType"]: "";
        $permitNumber  = (isset($data["permitNumber"]) && $data["permitNumber"]!="")? $data["permitNumber"]: "";
        
        if($classification!="" &&  $unitType!="" && $permitNumber!= "")
        {
            $questionerList = $this->Sql_model->get_table_colums('questionnaire_list', '*');
            if(strtolower($classification)=="standard" && strtoupper($unitType)=="APARTMENT"){
                //getChecklistId
                $listID  =  $this->getChecklistId("شقق سياحة", $questionerList);
                // $questionListData['id']= 25;
            }
            else if(strtolower($classification)=="standard" && strtoupper($unitType)=="STUDIO"){
                //getChecklistId
                $listID  =  $this->getChecklistId("شقق سياحة", $questionerList);
                // $questionListData['id']= 25;
            }
            else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="APARTMENT"){
                //getChecklistId
                $listID  =  $this->getChecklistId("شقق فخمة", $questionerList);
                // $questionListData['id']= 25;
            }
                else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="STUDIO"){
                    //getChecklistId
                    $listID  =  $this->getChecklistId("شقق فخمة", $questionerList);
                    // $questionListData['id']= 25;
                }else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="VILLA"){
                    //getChecklistId
                    $listID  =  $this->getChecklistId("فلل سياحة", $questionerList);
                    // $questionListData['id']= 25;
                }else if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="VILLA"){
                    //getChecklistId
                    $listID  =  $this->getChecklistId("فلل فخمة", $questionerList);
                    // $questionListData['id']= 25;
                }else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="FARM"){
                    //getChecklistId
                    $listID =  $this->getChecklistId("مزارع", $questionerList);
                    // $questionListData['id']= 25;
                }
        }
        
        
        
        if (isset( $listID  ) &&  is_numeric( $listID )) {
            
            $data = $this->User_model->get_list_questions($listID);
            
            if(is_array($data) && count($data) > 0)
            {
                if(isset($data["is_classification_list"]) && $data["is_classification_list"]=="yes")
                {
                    $this->_data["categories"] = $this->User_model->getClassificationCategoriesListForQuestions($listID);
                    unset($data["is_classification_list"]);
                }
                
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"]= "error";
            }
            
        }else{
            $this->_data["response"] = "error";
            $this->_data["msg"] = "Mandatory parameters are missing";
        }
        
        $whiteList = array("is_selected");
        $this->output($this->_data, true, $whiteList);
    }
    
    /*
     * 2017-03-22
     * Save freelance driver task and information
     * */
    
    function  saveFreelanceDriverTaskQuestions_post()
    {
        
        $expectedViolations = array();
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        
        if(isset($data['inspector_id'])  && validateUuid($data['inspector_id']) && isset($data['servey_questions']) && is_array($data['servey_questions']))
        {
            //violation array
            $task_id = "";
            $inspector_id = $this->getInspectorIdByUuid($data['inspector_id']);
            $servey_questions = $data['servey_questions'];
            $task_duration = $data['task_duration'];
            
            $emiratesID = $data['emiratesID'];
            $passportNumber = $data['passportNumber'];
            $drivingLicenseNo = $data['drivingLicenseNo'];
            $fullName = $data['fullName'];
            $fullName_Arabic= $data['fullName_Arabic'];
            $email = $data['email'];
            $contactNumber = $data['contactNumber'];
            $TourismCode = "";
            $extraEmails = "";
            $externalNotes = "";
            $countryCode  = "";
            
            if(isset($data["task_id"]) && $data["task_id"]!="" && is_numeric($data["task_id"]))
            {
                $task_id =  $data["task_id"];
            }
            
            
            
            
            $driverLicenseNumber = "";
            $plateNumber = "";
            
            if(isset($data["extraEmails"]) && $data["extraEmails"]!=""){
                $extraEmails = $data["extraEmails"];
            }
            
            if(isset($data["countryCode"]) && $data["countryCode"]!=""){
                $countryCode = $data["countryCode"];
            }
            
            
            if(isset($data["externalNotes"]) && $data["externalNotes"]!=""){
                $externalNotes = $data["externalNotes"];
            }
            
            
            $classification =  (isset($data["classification"]) && $data["classification"]!="")? $data["classification"]: "";
            $unitType  = (isset($data["unitType"]) && $data["unitType"]!="")? $data["unitType"]: "";
            $permitNumber  = (isset($data["permitNumber"]) && $data["permitNumber"]!="")? $data["permitNumber"]: "";
            
            
            
            //$pro_name = isset($data['pro_name'])?$data['pro_name']:"";
            //$pro_email = isset($data['pro_email'])?$data['pro_email']:"";
            //$pro_contact_no = isset($data['pro_contact_no'])?$data['pro_contact_no']:"";
            //$contact_designation = isset($data['contact_designation'])?$data['contact_designation']:"";
            $contact_provider_name = isset($data['contact_provider_name'])?$data['contact_provider_name']:"";
            //$contact_provided_by = isset($data['contact_provided_by'])?$data['contact_provided_by']:"";
            $list_id = (isset($data['list_id']) && is_numeric($data['list_id']))? $data['list_id']:0;
            $offline_identifier = 0;
            $completed_datetime = time();
            $started_time = time();
            $due_datetime = time();
            $start_datetime = time();
            
            if(isset($data['offline_identifier'])){
                $offline_identifier = ($data['offline_identifier']);
            }
            
            if(isset($data['completed_datetime']) && $data['completed_datetime'] >0 ){
                $completed_datetime = ($data['completed_datetime']/1000);
                
                if($task_duration > 0)
                {
                    $started_time = $completed_datetime-$task_duration;
                    $due_datetime= $completed_datetime-$task_duration;;
                }else{
                    $started_time = $completed_datetime;
                    $due_datetime= $completed_datetime;
                }
                $start_datetime=$completed_datetime;
                
            }
            
            $driverLicenseNumber = (isset($data['driver_license_number']) && $data['driver_license_number']!="") ? $data['driver_license_number'] : "";
            $plateNumber = (isset($data['plate_number']) && $data['plate_number']!="") ? $data['plate_number'] : "";
            
            
            
            
            //$start_date_time= $data['start_date_time'];
            
            
            
            //$date = date('Y-m-d H:00', strtotime("+".$days." days"));
            $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
            
            
            $taskFields = array('due_date'=>date("Y-m-d H:i", $due_datetime), 'start_date_time'=>date("Y-m-d H:i", $start_datetime), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date("Y-m-d H:i", $started_time), 'task_status'=>'completed',
                "inspection_type"=>"single-task", "inspection_type_id"=>$taskType["id"], "externalNotes"=>$externalNotes
            );
            
            if($permitNumber!="" && $classification!="" && $unitType!="")
            {
                $questionerList = $this->Sql_model->get_table_colums('questionnaire_list', '*');
                
                //$permitResponse = $this->Epermit_model->getPermitDetailByID(array("PermitId"=>$permitNumber));
                
                
                if(strtolower($classification)=="standard" && strtoupper($unitType)=="APARTMENT"){
                    //getChecklistId
                    $list_id  =  $this->getChecklistId("شقق سياحة", $questionerList);
                    // $questionListData['id']= 25;
                }
                else if(strtolower($classification)=="standard" && strtoupper($unitType)=="STUDIO"){
                    //getChecklistId
                    $list_id  =  $this->getChecklistId("شقق سياحة", $questionerList);
                    // $questionListData['id']= 25;
                }else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="APARTMENT"){
                    //getChecklistId
                    $list_id  =  $this->getChecklistId("شقق فخمة", $questionerList);
                    // $questionListData['id']= 25;
                }
                    else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="STUDIO"){
                        //getChecklistId
                        $list_id  =  $this->getChecklistId("شقق فخمة", $questionerList);
                        // $questionListData['id']= 25;
                    }else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="VILLA"){
                        //getChecklistId
                        $list_id  =  $this->getChecklistId("فلل سياحة", $questionerList);
                        // $questionListData['id']= 25;
                    }else if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="VILLA"){
                        //getChecklistId
                        $list_id  =  $this->getChecklistId("فلل فخمة", $questionerList);
                        // $questionListData['id']= 25;
                    }else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="FARM"){
                        //getChecklistId
                        $list_id =  $this->getChecklistId("مزارع", $questionerList);
                        // $questionListData['id']= 25;
                    }
                        
                        
                        if($list_id > 0)
                        {
                            $permitDataFromDB = $this->Sql_model->get_table_colums("e_permits", "id" , " WHERE permitID = '".$permitNumber."'", true);
                            
                            
                            if(isset($permitDataFromDB) && isset($permitDataFromDB["id"]) && $permitDataFromDB["id"]!="")
                            {
                                $taskFields["permit_ID"] =$permitDataFromDB["id"];
                            }else
                            {
                                $permitStartDate = isset($parm["StartDate"])? date("Y-m-d", strtotime(str_replace('/', '-', $parm["StartDate"]))): date("Y-m-d", time()); //date("Y-m-d", strtotime(str_replace('/', '-', $permitResponse["StartDate"])));
                                $permitEndDate =  (isset($parm["EndDate"]) && $parm["EndDate"]!="" )? date("Y-m-d", strtotime(str_replace('/', '-', $parm["EndDate"]))): date("Y-m-d", time()); //date("Y-m-d", strtotime(str_replace('/', '-', $permitResponse["EndDate"])));
                                $permitType = (isset($parm["PermitCategory"]) && $parm["PermitCategory"]!="") ? $parm["PermitCategory"]:"";
                                $permitReportID = (isset($parm["ReportID"]) && $parm["ReportID"]!="") ? $parm["ReportID"]:"";
                                $subVenue = (isset($parm["SubVenue"]) && $parm["SubVenue"]!="") ? $parm["SubVenue"]:"";
                                
                                $permitFields = array("establishmentID"=>0, "permitID"=>$permitNumber, "reportID"=>$permitReportID, "permit_type"=>$permitType, "issue_date"=>$permitStartDate, "expire_date"=>$permitEndDate, "subVenue"=>$subVenue );
                                $permitSystemID = $this->Sql_model->insertRecord("e_permits", $permitFields);
                                $taskFields["permit_ID"] = $permitSystemID;
                                
                                
                            }
                        }
            }
            
            if($list_id > 0)
            {
                
                
                $taskFields["list_id"] = $list_id;
                
                if($inspector_id!=""){
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspector_id."", true);
                    
                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $taskFields["group_id"] = $inspectorGroupData["group_id"];
                    }
                }
                
                
                
                if($task_id=="")
                {
                    $task_id =  $this->Sql_model->insertRecord('tasks', $taskFields);
                    $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspector_id));
                }
                
                
                
                
                if (isset($task_id) && $task_id > 0 && ($driverLicenseNumber!="" || $plateNumber!="")) {
                    
                    $this->Sql_model->insertRecord("task_safari_driver", array("task_id" => $task_id, "driver_license_number" => $driverLicenseNumber, "plate_number"=>$plateNumber));
                }
                
                
                if (isset($data['inspector_comments'])) {
                    $inspector_comments = $data['inspector_comments'];
                }
                
                $taskData = $this->User_model->getTaskDetailByID($task_id, false);
                
                //for followup task
                
                $followUp = array();
                $inspectionData = $this->Sql_model->get_table_colums('tasks', '*', ' WHERE id='.$task_id.'', true);
                
                foreach($servey_questions as $question)
                {
                    
                    $questionRecord = $this->Sql_model->get_table_colums("results", "id", " WHERE question_id = ".$question["question_id"]." AND task_id = ".$task_id."", true);
                    if(!isset($questionRecord['id']))
                    {
                        $violation_id = 0;
                        $media = "";
                        $date_to_come= "";
                        
                        
                        $violation_code =  $this->Sql_model->get_table_colums('question_extra_option', 'violation_id', ' WHERE id='.$question['extra_option_id'].'', true);
                        if($violation_code['violation_id']!="" && $violation_code['violation_id']>0)
                        {
                            $violation_id = $violation_code['violation_id'];
                            $violation_flag =  true;
                        }
                        if(isset($question['media']) && $question['media']!="" )
                        {
                            $media = explode(',', $question['media']);
                        }
                        
                        
                        // $extra_options = explode(',', $question['extra_option_id']);
                        $field_array = array('task_id' => $task_id, 'inspector_id' => $inspector_id, 'question_id' => $question['question_id'], 'extra_option_id' => $question['extra_option_id'], 'notes' => $question['notes'], 'violation_code'=>$violation_id, 'request_date'=>$date_to_come);
                        
                        
                        if(isset($question['td_amount'])){
                            $field_array['td_amount']  = $question['td_amount'];
                        }
                        
                        
                        $result_id=  $this->Sql_model->insertRecord('results', $field_array);
                        if ($violation_id != "" && $violation_id != 0) {
                            $violation_history = array('violation_id' => $violation_id, 'inspector_id' => $inspector_id, 'company_id' => $inspectionData['company_id'], 'result_id' => $result_id, 'question_id' => $question['question_id'], 'task_id' => $task_id);
                            $this->Sql_model->insertRecord('violation_history', $violation_history);
                            $violationData =  $this->Sql_model->get_table_colums('violations', 'id, violation_id, violation_code', ' WHERE id = '.$violation_id.'', true);
                            
                            if( $question['notes']!="")
                            {
                                $file_name = time()."_".rand(1000, 9999999999).".txt";
                                $file = fopen(FILE_SERVER_PATH.$file_name,"w");
                                fwrite($file,$question['notes']);
                                fclose($file);
                                $file_media = $this->Sql_model->insertRecord("tourism_media", array("media_path"=>$file_name, "media_type"=>"notes"));
                                $media[] =  $file_media;
                                
                            }
                            
                            /*if(is_array($media) && count($media)>0)
                             {
                             $violationData['media'] = $media;
                             }
                             $expectedViolations[]  =  $violationData;*/
                            //get violationId and offense code
                            
                            
                            //check if question has followup task
                            
                            /* if($inspectionData["parent_task_id"] <=0)
                             {
                             $questionFollowUp = $this->Sql_model->get_table_colums("questions", "followup_period", " WHERE id = ".$question['question_id']." AND is_followup = 1 ", true);
                             if(is_array($questionFollowUp) && count($questionFollowUp)>0)
                             {
                             $followUp[] =  $questionFollowUp["followup_period"];
                             }
                             
                             }*/
                            
                        }
                        
                        /* if ($request_date != "") {
                         $request_array = array('company_id' => $inspectionData['company_id'], 'attend_date' => $request_date, 'task_id'=>$task_id, 'list_id'=>$inspectionData['list_id'], 'inspector_id'=>$inspector_id, 'request_status'=>'approved');
                         $this->Sql_model->insertRecord('request_to_attent',$request_array);
                         }*/
                        
                        
                        /* if ($warning != "") {
                         $warning_array = array('company_id' => $inspectionData['company_id'], 'warning_duration' => $warning, 'task_id'=>$task_id, 'list_id'=>$inspectionData['list_id'], 'inspector_id'=>$inspector_id, 'question_id'=>$question['question_id'], 'result_id'=>$result_id);
                         $this->Sql_model->insertRecord('warnings',$warning_array);
                         $violation_flag =  true;
                         }*/
                        if (is_array($media) && count($media) > 0) {
                            foreach ($media as $media_id) {
                                $this->Sql_model->insertRecord('user_uploaded_media', array('media_id' => $media_id, 'result_id' => $result_id));
                            }
                        }
                        
                        
                    }
                    
                    
                    
                    
                    
                }
                
                $status = 'completed';
                $is_waiting_for_audit = 0;
                
                //check if inspection is co-inspection
                
                if($inspectionData["inspection_type"] == "co-inspection")
                {
                    $totalTaskInspectors =  $this->Sql_model->countRecord('task_inspectors', 'id', " WHERE taskID =".$task_id."");
                    $totalDoneInspectors =  $this->Sql_model->countRecord('inspection_notes', 'id', " WHERE taskID =".$task_id."");
                    
                    if($totalTaskInspectors > ($totalDoneInspectors+1))
                    {
                        $status = "notstarted";
                        $is_waiting_for_audit = 1;
                    }
                    
                    
                }
                
                
                /* $company_fields = array('pro_name'=>$pro_name, 'pro_email'=>$pro_email, 'pro_contact_no'=>$pro_contact_no, 'contact_provider_name'=>$contact_provider_name);
                 if($contact_provided_by > 0){
                 $company_fields["contact_provided_by"] =  $contact_provided_by;
                 }
                 
                 if($contact_designation > 0){
                 $company_fields["contact_designation"] =  $contact_designation;
                 }*/
                
                //'contact_provided_by'=>$contact_provided_by
                //'contact_designation'=>$contact_designation,
                
                /*  if($company_lat!="" && $company_long!="" && $company_lat > 0  && $company_long > 0 ){
                 $company_fields["latitude"]= $company_lat;
                 $company_fields["longitude"]= $company_long;
                 }*/
                $task_fields = array('task_status'=>$status, 'task_duration'=>$task_duration, 'completed_date'=>date('Y-m-d H:i', $completed_datetime),  "offline_identifier"=>$offline_identifier);
                
                
                if(isset($externalNotes) && $externalNotes!=""){
                    $task_fields["externalNotes"] = $externalNotes;
                }
                
                
                $onWayData = $this->Sql_model->get_table_colums('inspector_current_task', '*', " WHERE inspectorID = ".$inspector_id." AND taskID = ".$task_id."", true);
                
                $InspectionNotes = array("taskID"=>$task_id, "inspectorID"=>$inspector_id, "taskNotes"=>$inspector_comments, "taskDuration"=>$task_duration, "startDateTime"=>date("Y-m-d H:i:s", ($completed_datetime-$task_duration)), "completedDateTime"=>date("Y-m-d H:i:s", $completed_datetime));
                /* if($inspector_signiture!="")
                 {
                 $InspectionNotes["inspectorSigniture"] = $inspector_signiture;
                 }*/
                
                if(is_array($onWayData) && count($onWayData)> 0 && $onWayData["onWayTimestamp"] > 0)
                {
                    
                    $taskRecordForPool = $this->Sql_model->get_table_colums('tasks', 'is_pool_task', " WHERE id = ".$task_id."", true);
                    if(isset($taskRecordForPool["is_pool_task"]) && $taskRecordForPool["is_pool_task"]==1){
                        
                        $grabRecord = $this->Sql_model->get_table_colums('task_inspectors', '*', " WHERE inspectorID = ".$inspector_id." AND taskID = ".$task_id."", true);
                        
                        if(isset($grabRecord["grab_time"]) &&  $grabRecord["grab_time"] > 0)
                        {
                            if( $onWayData["onWayTimestamp"] ==0){
                                $totalGrabTime = time()  - $grabRecord["grab_time"];
                            }elsE{
                                $totalGrabTime = $onWayData["onWayTimestamp"]  - $grabRecord["grab_time"];
                            }
                            
                            $this->Sql_model->updateRecord("task_inspectors", array("grab_time"=>$totalGrabTime), array("id"=>$grabRecord["id"]));
                        }
                        
                    }
                    
                    
                    
                    $start_date = new DateTime(date("Y-m-d H:i:s", ($completed_datetime - $task_duration)));
                    $on_way_duration = $start_date->diff(new DateTime(date('Y-m-d H:i:s', $onWayData["onWayTimestamp"])));
                    
                    $InspectionNotes["onWayDuration"] =  $on_way_duration->h.":".$on_way_duration->i.":".$on_way_duration->s;
                    $this->Sql_model->updateRecord("inspector_current_task", array("onWayTimestamp"=>0, "taskID"=>0), array("id"=>$onWayData["id"]));
                }
                
                
                /*
                 * Add inspection record in VMS if there is violation
                 * **/
                
                
                if( $status == 'completed')
                {
                    
                    $taskDataComplaint =  $this->Sql_model->get_table_colums("tasks", "id, complaintId , record_id, record_type", " WHERE id = ".$task_id."", true);
                    if(isset($taskDataComplaint["complaintId"]) && $taskDataComplaint["complaintId"] !="" && is_numeric($taskDataComplaint["complaintId"]) && $taskDataComplaint["complaintId"] > 0)
                    {
                        $complaintId  = $taskDataComplaint["complaintId"];
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => "Inspection Completed"), array('id' => $complaintId));
                        $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('status' => "Under Inspection", "complaintId"=>$complaintId));
                        
                        $isSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Inspection Completed'", true);
                        
                        if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                        {
                            $this->Sql_model->updateRecord('complaint_sla',array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ), array("id"=>$isSlaPresent["id"]));
                            
                        }else{
                            $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                        }
                    }
                    
                    // $company = $this->Sql_model->get_table_colums('companies', 'sync_with_vms, company_name, company_name_arabic', ' WHERE id=' . $company_id . '', true);
                    // if($company["sync_with_vms"]==1)
                    //{
                    
                    /*
                     * 2017-02-06
                     * update HH Inspection Status in Epermit System
                     * */
                    
                    
                    /*  $hh_packageTask = $this->Sql_model->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=".$task_id."", true);
                     if(is_array($hh_packageTask) && count($hh_packageTask) > 0 && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"]!="")
                     {
                     $this->Epermit_model->UpdateHHUnitInspection($task_id);
                     }*/
                    
                    /**.......*/
                    
                    $complaintTaskData =  $this->Sql_model->get_table_colums("tasks", "id, complaintId , record_id, record_type", " WHERE id = ".$task_id."", true);
                    
                    if(isset($complaintTaskData["complaintId"]) && $complaintTaskData["complaintId"] !="" && is_numeric($complaintTaskData["complaintId"]) && $complaintTaskData["complaintId"] > 0)
                    {
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => "Inspection Completed"), array('id' => $complaintTaskData["complaintId"]));
                    }
                    
                    
                    
                    
                    $expectedViolations = $this->User_model->getTaskViolationHistory($task_id);
                    
                    $inspectorData = $this->Sql_model->get_table_colums("inspectors", " employee_id , first_name", " WHERE id = ".$inspector_id."", true);
                    
                    
                    if(is_array($expectedViolations) && count($expectedViolations)>0)
                    {
                        //commit vms untill vms add new add inspection functionality
                        $activityCode = 5510002;
                        $activityName = "Guest House";
                        $activityNameArb = "نزَل";
                        
                        /* if(isset($taskData["activity_codes"][0]["activity_code"]))
                         {
                         $activityCode = $taskData["activity_codes"][0]["activity_code"];
                         $activityName = $taskData["activity_codes"][0]["activity_name"];
                         $activityNameArb = $taskData["activity_codes"][0]["activity_name_arabic"];
                         }*/
                        
                        //$taskDataForVMS = $this->User_model->getTaskDetailByID($task_id);
                        
                        $vmsFields = array("InspectionRefNumber"=>$task_id,    "EmployeeID"=>$inspectorData["employee_id"], "InspectionTypeID"=>$taskData["ins_type_id"], "InspectorName"=>$inspectorData["first_name"],
                            "ActivityCode"=>$activityCode, "Activity"=>$activityName,
                            "Activity_Arb"=>$activityNameArb, "InspectionDate"=>date("Y-m-d H:i:s", time()), "alternativeNumber"=>"", "vioaltionData"=>$expectedViolations , 'EmiratesID'=>$emiratesID, 'PassportNumber'=>$passportNumber, 'DrivingLicense'=>$drivingLicenseNo, "PersonName"=>$fullName, "PersonName_Arb"=>$fullName_Arabic, "Comment"=>$taskData["externalNotes"],  "CountryCode"=>$countryCode);
                        
                        
                        
                        $vmsResponse = array();
                        if($inspectionData["inspection_type"] == "co-inspection")
                        {
                            $vmsResponse = $this->Vms_model->InsertFreelanceDriverCoInspection($vmsFields) ;
                        }else{
                            $vmsResponse = $this->Vms_model->InsertFreelanceDriverInspectionDetails($vmsFields) ;
                        }
                        
                        if(isset($vmsResponse["response"]) && $vmsResponse["response"] == "success")
                        {
                            if($inspectionData["inspection_type"] != "co-inspection")
                            {
                                $task_fields["establishment_violation_id"] = $vmsResponse["EstablishmentViolationId"];
                            }
                            
                            $expectedViolations["EstablishmentViolationId"] = $vmsResponse["EstablishmentViolationId"];
                            $expectedViolations["TotalAmount"] = $vmsResponse["TotalAmount"];
                            $expectedViolations["Violations"] = $vmsResponse["Violations"];
                            $expectedViolations["referenceID"] = $task_id;
                            $expectedViolations["InspectionType"] = $inspectionData["inspection_type"];
                            $TourismCode =  $vmsResponse["TourismCode"];
                            
                        }
                        else if(isset($vmsResponse["error_no"]))
                        {
                            $task_fields["error_code"] = $vmsResponse["error_no"];
                            $task_fields["error_description"] = $vmsResponse["description"];
                        }
                        
                    }
                    // }
                    
                    //create followup tasks if task is completed and have followup options enable
                    /* if($inspectionData["parent_task_id"] <=0)
                     {
                     if(is_array($followUp) && count($followUp)>0)
                     {
                     $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Follow Up – Regular'", true);
                     $followupTaskCounter = array_unique($followUp, SORT_NUMERIC);
                     foreach($followupTaskCounter as $days)
                     {
                     
                     $date = date('Y-m-d H:00', strtotime("+".$days." days"));
                     $due_date = date('Y-m-d H:00', strtotime($date)+3600);
                     
                     $taskFields = array('company_id'=>$inspectionData["company_id"], 'list_id'=>$inspectionData["list_id"],
                     'due_date'=>$due_date, 'start_date_time'=>$date, 'priority'=>3, 'created_by'=>'admin', 'started_time'=>$date, 'task_status'=>'notstarted',
                     "inspection_type"=>"single-task", "parent_task_id"=>$task_id, "inspection_type_id"=>$taskType["id"]
                     );
                     $this->Sql_model->insertRecord('tasks', $taskFields);
                     
                     }
                     
                     
                     }
                     }*/
                    
                }
                
                
                $task_fields["list_id"] = $list_id;
                $this->Sql_model->updateRecord('tasks',$task_fields, array('id'=>$task_id));
                //$this->Sql_model->updateRecord('companies',$company_fields, array('id'=>$company_id));
                
                $inspectionNotesData = $this->Sql_model->get_table_colums("inspection_notes", "id", " WHERE taskID=".$task_id." AND inspectorID=".$inspector_id."", true);
                
                if(isset($inspectionNotesData["id"])  && $inspectionNotesData["id"]!=""){
                    $this->Sql_model->updateRecord('inspection_notes',$InspectionNotes, array("id"=>$inspectionNotesData["id"]));
                }else{
                    $this->Sql_model->insertRecord('inspection_notes',$InspectionNotes);
                }
                
                //$this->Sql_model->insertRecord('inspection_notes',$InspectionNotes);
                
                $driverDetailsParameters = array("emiratesID"=>$emiratesID, "passportNumber"=>$passportNumber, "drivingLicenseNo"=>$drivingLicenseNo, "fullName"=>$fullName, "fullName_Arabic"=>$fullName_Arabic, "email"=>$email, "contactNumber"=>$contactNumber, "tourismCode"=>$TourismCode);
                
                if(isset($countryCode) && $countryCode!=""){
                    $driverDetailsParameters["countryCode"]  =$countryCode;
                }
                
                $driverData = $this->Freelance_driver_model->getDriverDetails($driverDetailsParameters);
                
                $driverID = "";
                if(is_array($driverData) && isset($driverData["id"]) && $driverData["id"]!="")
                {
                    $this->Sql_model->updateRecord("freelance_drivers", $driverDetailsParameters, array("id"=>$driverData["id"]));
                    $driverID = $driverData["id"];
                }else{
                    $driverID =  $this->Sql_model->insertRecord("freelance_drivers",$driverDetailsParameters );
                }
                
                if($driverID!="" && $task_id!="")
                {
                    $this->Sql_model->insertrecord("freelance_driver_tasks", array("driverID"=>$driverID, "taskID"=>$task_id));
                }
                $this->_data["response"] = "success";
                
            }else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Please provide checklist";
            }
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        
        $this->output($this->_data);
        
        if(is_array($expectedViolations) && count($expectedViolations)>0)
        {
            
            // Sprint 53 updates - 2025-07-23
            // send sms to customer
            
            if(SMS_STATUS ==  "active" && $contactNumber!="")
            {
                $indSms  = $this->Sql_model->get_table_colums("general_setting", "setting_value", " WHERE setting_key='IND_SMS'", true);
                $message  =  (isset($indSms["setting_value"]) && $indSms["setting_value"]!= "")? $indSms["setting_value"]:"";
                
                if( $message !="")
                {
                    $driverNumber = ($passportNumber!= "")?$passportNumber:$emiratesID;
                    $message =  str_replace("##IdNumber##", $driverNumber,$message );
                    $message =  str_replace("##ReferenceNumber##", $task_id,$message );
                    
                    $this->Freezone_model->sendSms($contactNumber, $message);
                }
                
            }
            
            
            $designationEng = array("1"=>"Manager", "2"=>"Owner", "3"=>"PRO", "4"=>"Secretary", "5"=>"Others");
            $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");
            
            
            
            // $company_data  = $this->Sql_model->get_table_colums("companies", " id, pro_email,email_address, company_name, company_name_arabic,	license_info,address, phone_no  ", " WHERE id = ".$company_id."", true);
            
            /*  if($pro_email!=""){
             $email =$pro_email;
             }else if($company_data["email_address"]){
             $email = $company_data["email_address"];
             }*/
            
            
            $resultTDAmount = array();
            
            if(isset($expectedViolations['Violations']))
            {
                
                
                
                if(isset($expectedViolations['Violations']['Violation']->OriginalAmount))
                {
                    $OriginalAmount = floatval((string)$expectedViolations['Violations']['Violation']->OriginalAmount);
                    $resultTDAmount[(string)$expectedViolations['Violations']['Violation']->ViolationId] = ($OriginalAmount >0 )?$OriginalAmount:0;
                    
                    
                }else{
                    
                    foreach ($expectedViolations['Violations']['Violation'] as $key => $violation) {
                        
                        $OriginalAmount = floatval((string)$violation->OriginalAmount);
                        $resultTDAmount[(string)$violation->ViolationId] = ($OriginalAmount >0 )?$OriginalAmount:0;
                    }
                }
                
                
            }
            
            
            
            $this->_data["OriginalAmount"] = $resultTDAmount;
            $this->_data["TotalAmount"] = (isset($expectedViolations['TotalAmount']))?floatval($expectedViolations['TotalAmount']):0;
            
            
            
            $Violations_data = $this->User_model->getTaskViolationHistory($task_id);
            
            //$this->_data["company_data"] = $company_data;
            $this->_data["inspector_data"] = $this->Sql_model->get_table_colums("inspectors", " id, first_name", " WHERE id = ".$inspector_id."", true);
            $this->_data["expected_violations"] = $Violations_data;
            $this->_data["site_url"] = SITE_URL;
            $this->_data["driverName"] = $fullName;
            $this->_data["externalNotes"] = $externalNotes;
            $this->_data["contact_provider_name"] = $contact_provider_name;
            // $this->_data["contact_provider_designation"] = $designationArb[$contact_provided_by];
            // $this->_data["contact_no"] = $pro_contact_no
            
            $taskEmailTime = $this->Sql_model->get_table_colums("tasks", "completed_date", " WHERE id=".$task_id."", true);
            $this->_data["emailDateTime"] = time();
            
            if(isset($taskEmailTime["completed_date"]) && $taskEmailTime["completed_date"]!=""){
                $this->_data["emailDateTime"]  = $taskEmailTime["completed_date"];
            }
            
            $this->load->library('email');
            
            $this->_data["taskID"] = $task_id;
            $subject = "Violation report - Dubai Tourism -  تقرير مخالفة- دائرة السياحة والتسويق التجاري";
            $message =$this->load->view("driver_email_template",$this->_data,TRUE);
            
            // file_put_contents(time().'emailTemp.html', $message);
            file_put_contents(FILE_SERVER_PATH.$task_id.".html", $message);
            
            if(isset($email) &&  $email!="")
            {
                
                if(isset($extraEmails) && $extraEmails!=""){
                    $email.= ",".$extraEmails;
                }
                $result = $this->email
                ->from(FROM_EMAIL)
                ->to($email)
                ->subject($subject)
                ->message($message)
                ->send();
                
                if($result){
                    $this->Sql_model->insertRecord("sent_emails_record", array("taskID"=>$task_id, "emailStatus"=>1));
                }else{
                    $this->Sql_model->insertRecord("sent_emails_record", array("taskID"=>$task_id, "emailStatus"=>0));
                }
                
            }
            
            $this->Vms_model->UploadDocumentRec($expectedViolations);
        }
        
        //$this->output($this->_data);
        
    }
    
    /*
     * 2017-04-27
     * Search companies by name or license no - both are optional
     * */
    
    function searchCompaniesByLicenseOrName_get()
    {
        if ($this->input->get("license_no", true) && is_numeric($this->input->get("license_no", true)) || $this->input->get("company_name", true)) {
            
            $license_no= customSanitize($this->input->get("license_no", true));
            $company_name = customSanitize($this->security->xss_clean($this->input->get("company_name", true)));
            $data =  $this->User_model->searchCompaniesByNameOrLicense(array("LicenseNumber"=>$license_no, "CompanyName"=>$company_name));
            if(is_array($data) && count($data)>0)
            {
                $this->_data['response'] = "success";
                $this->_data['data'] = $data;
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    function getSubVenueListingByLicenseNumber_get()
    {
        if ($this->input->get("license_no", true) && is_numeric($this->input->get("license_no", true))) {
            
            $license_no= customSanitize($this->input->get("license_no", true));
            
            $data =  $this->Sql_model->get_table_colums("subvenues", "id, licenseNumber , subVenue , latitude, longitude", " WHERE licenseNumber = '".$license_no."'");
            if(is_array($data) && count($data)>0)
            {
                $this->_data['response'] = "success";
                $this->_data['data'] = $data;
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    function getSubVenueListing_get()
    {
        $this->_data['response'] = "success";
        $this->_data['data'] =  $this->Sql_model->get_table_colums("subvenues", "id, licenseNumber, subVenue, latitude, longitude");
        $this->output($this->_data);
    }
    
    function savePassedInspections_get(){
        
        $taskIDsForStatusUpdate = "";
        if ($this->input->get("taskIDs", true) && $this->input->get("inspectorID", true) &&  validateUuid($this->input->get("inspectorID", true))) {
            
            
            $taskIDs = customSanitize($this->input->get("taskIDs", true));
            $zoneID = (isset($_GET["zone_id"]) && $_GET["zone_id"]!="" && is_numeric($_GET["zone_id"]))?customSanitize($this->input->get("zone_id", true)):"";
            
            $inspectorID = $this->getInspectorIdByUuid($this->input->get("inspectorID", true));
            $tasks = array();
            $taskIDsForStatusUpdate = $taskIDs;
            
            
            if($taskIDs!="" && preg_match('/^[a-zA-Z0-9,]+$/', $taskIDs) && $inspectorID > 0)
            {
                $tasks = explode(",", $taskIDs);
                $taskIfFlag = true;
                if(is_array($tasks) && count($tasks) > 0)
                {
                    $rendererTasks = $tasks;
                    foreach ($rendererTasks as $taskID)
                    {
                        if(!is_numeric($taskID) || $taskID== 0)
                        {
                            $taskIfFlag = false;
                        }
                    }
                }
                
                
                if(is_array($tasks) && count($tasks) > 0 && $taskIfFlag)
                {
                    $this->saveQuestionListForPassTasks($tasks, $inspectorID, $zoneID);
                    /*foreach ($tasks as $taskID)
                     {
                     $taskField = array("task_status"=>"completed", "completed_date"=>date("Y-m-d H:i:s", time()), "started_time"=>date("Y-m-d H:i:s", time()));
                     $this->Sql_model->updateRecord("tasks", $taskField, array("id"=>$taskID));
                     $InspectionNotes = array("taskID"=>$taskID, "inspectorID"=>$inspectorID,  "taskDuration"=>0, "startDateTime"=>date("Y-m-d H:i:s", time()), "completedDateTime"=>date("Y-m-d H:i:s", time()));
                     $this->Sql_model->insertRecord('inspection_notes',$InspectionNotes);
                     }
                     $this->_data["response"] = "success";
                     $this->saveQuestionListForPassTasks($taskIDsForStatusUpdate, $inspectorID);*/
                    
                }else{
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "Mandatory fields are missing";
                    $this->output($this->_data);
                }
                
                
            }else{
                
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
                $this->output($this->_data);
            }
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
            $this->output($this->_data);
        }
    }
    
    function savePassedInspections_post(){
        
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        $taskIDsForStatusUpdate = "";
        if (
            isset($parm["taskIDs"]) &&
            
            isset($parm["inspectorID"]) &&
            validateUuid($parm["inspectorID"])
            ) {
                
                
                $taskIDs = customSanitize($parm["taskIDs"]);
                $zoneID = (isset($parm["zone_id"]) && $parm["zone_id"]!="" && is_numeric($parm["zone_id"]))?customSanitize($parm["zone_id"]):"";
                
                $inspectorID = $this->getInspectorIdByUuid($parm["inspectorID"]);
                $tasks = array();
                $taskIDsForStatusUpdate = $taskIDs;
                
                
                if($taskIDs!="" && preg_match('/^[a-zA-Z0-9,]+$/', $taskIDs) && $inspectorID > 0)
                {
                    $tasks = explode(",", $taskIDs);
                    
                    
                    $taskIfFlag = true;
                    if(is_array($tasks) && count($tasks) > 0)
                    {
                        $rendererTasks = $tasks;
                        foreach ($rendererTasks as $taskID)
                        {
                            if(!is_numeric($taskID) ||  $taskID==0)
                            {
                                $taskIfFlag = false;
                                
                            }
                        }
                    }
                    
                    
                    if(is_array($tasks) && count($tasks) > 0 && $taskIfFlag)
                    {
                        $this->saveQuestionListForPassTasks($tasks, $inspectorID, $zoneID);
                        /*foreach ($tasks as $taskID)
                         {
                         $taskField = array("task_status"=>"completed", "completed_date"=>date("Y-m-d H:i:s", time()), "started_time"=>date("Y-m-d H:i:s", time()));
                         $this->Sql_model->updateRecord("tasks", $taskField, array("id"=>$taskID));
                         $InspectionNotes = array("taskID"=>$taskID, "inspectorID"=>$inspectorID,  "taskDuration"=>0, "startDateTime"=>date("Y-m-d H:i:s", time()), "completedDateTime"=>date("Y-m-d H:i:s", time()));
                         $this->Sql_model->insertRecord('inspection_notes',$InspectionNotes);
                         }
                         $this->_data["response"] = "success";
                         $this->saveQuestionListForPassTasks($taskIDsForStatusUpdate, $inspectorID);*/
                        
                    }else{
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = "Mandatory fields are missing";
                        $this->output($this->_data);
                    }
                    
                    
                }else{
                    
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "Mandatory fields are missing";
                    $this->output($this->_data);
                }
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
                $this->output($this->_data);
            }
    }
    
    private function saveQuestionListForPassTasks($taskIDsForStatusUpdate, $inspectorID, $zoneID="" ){
        $task_id = array_pop($taskIDsForStatusUpdate);
        
        
        
        
        
        if($task_id!="")
        {
            $syncVMSFlag = true;
            $smsContactNumber = "";
            //violation array
            $task_id = $task_id;
            $inspector_id = $inspectorID;
            //$taskData =  $this->Sql_model->get_table_colums("tasks", "list_id", " WHERE id = ".$task_id."", true);
            
            if(isset($task_id) && $task_id >0 &&  isset($zoneID) && $zoneID!="" && $zoneID >0){
                
                $zoneTasks = $this->Sql_model->get_table_colums("zone_tasks", "id", " WHERE taskID= ".$task_id." AND zoneID=".$zoneID."", true);
                if(!isset($zoneTasks["id"])){
                    $this->Sql_model->insertRecord("zone_tasks", array("taskID"=>$task_id, "zoneID"=>$zoneID));
                }
                
            }
            
            
            $inspectionData = $this->Sql_model->get_table_colums('tasks', '*', ' WHERE id='.$task_id.'', true);
            
            $checklistConfiguration =$this->Sql_model->get_table_colums('checklist_configurations', '*', ' WHERE checklist_id=' . $inspectionData["list_id"] . '', true);
            
            if(isset($checklistConfiguration["push_violation"]) && $checklistConfiguration["push_violation"] == 0)
            {
                $syncVMSFlag = false;
            }
            
            
            $groupID = "";
            
            $company_id  = $inspectionData["company_id"];
            $list_id = $inspectionData['list_id'];
            $isDSTCheckList= $this->User_model->getCategoryDetailsByListID($list_id);
            
            $company = $this->Sql_model->get_table_colums("companies", "*", " WHERE id= ".$company_id."" , true);
            
            
            $pro_name = $company["pro_name"];
            $pro_email = $company["pro_email"];
            $pro_contact_no = $company["pro_contact_no"];
            $smsContactNumber =$pro_contact_no;
            $contact_designation = $company["contact_designation"];
            $contact_provider_name = $company["contact_provider_name"];
            $contact_provided_by = $company["contact_provided_by"];
            
            $expectedViolations = array();
            $CC_Email_Violations = array();
            $ViolationOffenseCodeFromVMS = array();
            $sendEmailFlag = true;
            
            
            $extraEmails = "";
            $externalNotes = "";
            
            if(isset($company["extra_email"]) && $company["extra_email"]!=""){
                $extraEmails = $company["extra_email"];
            }
            
            if(isset($inspectionData["externalNotes"]) && $inspectionData["externalNotes"]!=""){
                $externalNotes = $inspectionData["externalNotes"];
            }
            
            
            if($inspector_id!=""){
                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspector_id."", true);
                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                    $groupID = $inspectorGroupData["group_id"];
                }
            }
            
            //$start_date_time= $data['start_date_time'];
            
            $inspector_signiture = "";
            $manager_signiture = "";
            $inspector_comments = "";
            //check if question already submitted
            $submittedArray = array();
            //for followup task
            
            $followUp = array();
            
            
            $questionListWithOptions = $this->User_model->getOnlyCorrectQuestionListByChecklistID($list_id);
            
            $questionsRecord = $this->Sql_model->get_table_colums("results", "question_id", " WHERE   task_id = ".$task_id."");
            
            
            
            if(is_array($questionsRecord) && count($questionsRecord) >0){
                
                foreach($questionsRecord as $qrecord)
                {
                    $submittedArray[] = $qrecord["question_id"];
                }
            }
            
            
            if(is_array($questionListWithOptions) && count($questionListWithOptions) > 0)
            {
                $field_array = array();
                
                foreach ($questionListWithOptions as $question){
                    
                    //$questionRecord = $this->Sql_model->get_table_colums("results", "id", " WHERE question_id = ".$question['id']." AND task_id = ".$task_id."", true);
                    if(!in_array($question['id'],$submittedArray))
                    {
                        $field_array[]=  array('task_id' => $task_id, 'inspector_id' => $inspector_id, 'question_id' => $question['id'], 'extra_option_id' => $question['extra_option_id']);
                        // $this->Sql_model->insertRecord('results', $field_array);
                        
                    }
                }
                
                
                
                if(is_array($field_array) && count($field_array) >0)
                {
                    
                    $columns = array('task_id', 'inspector_id', 'question_id', 'extra_option_id');
                    $this->Sql_model->insertBatchRecord('results', $columns,  $field_array);
                }
                
            }
            
            
            
            $status = 'completed';
            $is_waiting_for_audit = 0;
            
            
            
            
            
            //check if inspection is co-inspection
            
            if($inspectionData["inspection_type"] == "co-inspection")
            {
                $totalTaskInspectors =  $this->Sql_model->countRecord('task_inspectors', 'id', " WHERE taskID =".$task_id."");
                $totalDoneInspectors =  $this->Sql_model->countRecord('inspection_notes', 'id', " WHERE taskID =".$task_id."");
                
                if($totalTaskInspectors > ($totalDoneInspectors+1))
                {
                    $status = "notstarted";
                    $is_waiting_for_audit = 1;
                }
                
            }
            
            
            
            $company_fields = array('pro_name'=>$pro_name, 'pro_email'=>$pro_email, 'pro_contact_no'=>$pro_contact_no, 'contact_provider_name'=>$contact_provider_name);
            if($contact_provided_by > 0){
                $company_fields["contact_provided_by"] =  $contact_provided_by;
            }
            
            if($contact_designation > 0){
                $company_fields["contact_designation"] =  $contact_designation;
            }
            
            //'contact_provided_by'=>$contact_provided_by
            //'contact_designation'=>$contact_designation,
            
            
            //$taskField = array("task_status"=>"completed", "completed_date"=>date("Y-m-d H:i:s", time()), "started_time"=>date("Y-m-d H:i:s", time()));
            
            $task_fields = array('task_status'=>$status,  "waiting_for_audit"=>$is_waiting_for_audit);
            
            if($inspectionData["inspection_type"] == "single-task")
            {
                $task_fields["completed_date"]=date('Y-m-d H:i:s', time());
                $task_fields["started_time"]=date('Y-m-d H:i:s', time());
            }
            else if($inspectionData["inspection_type"] == "co-inspection" && ( $inspectionData["completed_date"]=="" || $inspectionData["completed_date"]==NULL))
            {
                $task_fields["completed_date"]=date('Y-m-d H:i:s', time());
                $task_fields["started_time"]=date('Y-m-d H:i:s', time());
            }
            
            
            
            
            /*  if(isset($externalNotes) && $externalNotes!=""){
             $task_fields["externalNotes"] = $externalNotes;
             }*/
            
            $onWayData = $this->Sql_model->get_table_colums('inspector_current_task', '*', " WHERE inspectorID = ".$inspector_id." AND taskID = ".$task_id."", true);
            
            $InspectionNotes = array("taskID"=>$task_id, "inspectorID"=>$inspector_id,  "taskDuration"=>0, "startDateTime"=>date("Y-m-d H:i:s", time()), "completedDateTime"=>date("Y-m-d H:i:s", time()));
            
            
            if($inspectionData["is_pool_task"] ==1)
            {
                
                //$taskRecordForPool = $this->Sql_model->get_table_colums('tasks', 'is_pool_task', " WHERE id = ".$task_id."", true);
                /*  if(isset($taskRecordForPool["is_pool_task"]) && $taskRecordForPool["is_pool_task"]==1){*/
                
                $grabRecord = $this->Sql_model->get_table_colums('task_inspectors', '*', " WHERE inspectorID = ".$inspector_id." AND taskID = ".$task_id."", true);
                
                if(isset($grabRecord["grab_time"]) &&  $grabRecord["grab_time"] > 0)
                {
                    $totalGrabTime = time()  - $grabRecord["grab_time"];
                    $this->Sql_model->updateRecord("task_inspectors", array("grab_time"=>$totalGrabTime), array("id"=>$grabRecord["id"]));
                }
                
                //}
                
                
                
                /* $start_date = new DateTime(date("Y-m-d H:i:s", ($completed_datetime - $task_duration)));
                 $on_way_duration = $start_date->diff(new DateTime(date('Y-m-d H:i:s', $onWayData["onWayTimestamp"])));
                 
                 $InspectionNotes["onWayDuration"] =  $on_way_duration->h.":".$on_way_duration->i.":".$on_way_duration->s;
                 $this->Sql_model->updateRecord("inspector_current_task", array("onWayTimestamp"=>0, "taskID"=>0), array("id"=>$onWayData["id"]));
                 */ }
                
                
                /*
                 * Add inspection record in VMS if there is violation
                 * **/
                
                
                if( $status == 'completed')
                {
                    
                    $taskData =  $this->Sql_model->get_table_colums("tasks", "id, complaintId, record_id, record_type", " WHERE id = ".$task_id."", true);
                    if(isset($taskData["complaintId"]) && $taskData["complaintId"] !="" && is_numeric($taskData["complaintId"]) && $taskData["complaintId"] > 0)
                    {
                        $complaintId  = $taskData["complaintId"];
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => "Inspection Completed"), array('id' => $complaintId));
                        
                        $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('status' => "Under Inspection", "complaintId"=>$complaintId));
                        
                        $isSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Inspection Completed'", true);
                        
                        if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                        {
                            $this->Sql_model->updateRecord('complaint_sla',array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ), array("id"=>$isSlaPresent["id"]));
                            
                        }else{
                            $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                            
                        }
                        
                        $complaintData = $this->User_model->getComplaintDetailsById($complaintId);
                        if(isset($complaintData) && isset($complaintData["id"]) && $complaintData["id"]!="")
                        {
                            $complaint_not_msg = "";
                            $complaint_not_arb = "";
                            if($complaintData["referenceType"] != "Individual")
                            {
                                $complaint_not_msg = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Inspection Completed";
                                $complaint_not_arb = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Inspection Completed";
                            }else{
                                $complaint_not_msg = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Inspection Completed";
                                $complaint_not_arb = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Inspection Completed";
                            }
                            
                            $this->Sql_model->insertRecord('complaint_notifications', array('message' =>$complaint_not_msg, "message_arb"=> $complaint_not_arb, "complaintId"=>$complaintId, "is_read"=>0));
                            
                        }
                        
                    }
                    else if(isset($taskData["record_id"]) && $taskData["record_id"]!= "" && is_numeric($taskData["record_id"]) && $taskData["record_id"] > 0)
                    {
                        if($taskData["record_type"] ==  "classification_unit")
                        {
                            $this->Sql_model->updateRecord('hh_classification', array('status' => "Inspection Completed"), array('id' => $taskData["record_id"]));
                        }else{
                            $this->Sql_model->updateRecord('hh_operator_registration', array('status' => "Inspection Completed"), array('id' => $taskData["record_id"]));
                        }
                    }
                    
                    
                    if($company["sync_with_vms"]==1)
                    {
                        /*
                         * 2017-02-06
                         * update HH Inspection Status in Epermit System
                         * */
                        
                        
                        $hh_packageTask = $this->Sql_model->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=".$task_id."", true);
                        if(is_array($hh_packageTask) && count($hh_packageTask) > 0 && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"]!="")
                        {
                            $this->Epermit_model->UpdateHHUnitInspection($task_id);
                        }
                        
                        /*
                         * 2023-10-09
                         * update for Timeshare Task
                         * */
                        
                        $timeshareTask = $this->Admin_model->getDetailsIfTaskIsTimeshareTask($task_id);
                        
                        if(is_array($timeshareTask) && isset($timeshareTask["permit_ID"])
                            &&  $timeshareTask["permit_ID"]!= "" && isset($timeshareTask["list_title"])
                            && strtolower($timeshareTask["list_title"]) == "timeshare")
                        {
                            $this->Epermit_model->UpdateTimeshareUnitInspection($task_id);
                        }
                        
                        
                        $hhClassificationUnit =  $this->Sql_model->get_table_colums("tasks", "id, complaintId, record_id, record_type", " WHERE id = ".$task_id."", true);
                        if(isset($hhClassificationUnit["record_id"]) && $hhClassificationUnit["record_id"]!= "" && is_numeric($hhClassificationUnit["record_id"]) && $hhClassificationUnit["record_id"] > 0)
                        {
                            if($hhClassificationUnit["record_type"] ==  "classification_unit")
                            {
                                // $this->Epermit_model->UpdateHHClassificationUnit($task_id, $inspector_id, $inspector_comments);
                            }else{
                                // $this->Epermit_model->HHChangeOperatorReg($task_id, $inspector_id, $inspector_comments);
                            }
                        }
                        
                        /**.......*/
                        
                        $taskData = $this->User_model->getTaskDetailByID($task_id);
                        $expectedViolations = $this->User_model->getTaskViolationHistory($task_id);
                        $inspectorData = $this->Sql_model->get_table_colums("inspectors", " employee_id , first_name", " WHERE id = ".$inspector_id."", true);
                        
                        
                        if(is_array($expectedViolations) && count($expectedViolations)>0 )
                        {
                            
                            $expectedViolationsForCC = $expectedViolations;
                            //render violation id from CC email
                            
                            if(isset($expectedViolationsForCC) && is_array($expectedViolationsForCC) && count($expectedViolationsForCC) > 0)
                            {
                                foreach ($expectedViolationsForCC as $violationForCC)
                                {
                                    if(isset($violationForCC["ViolationPrimaryID"]) && $violationForCC["ViolationPrimaryID"]!="" && is_numeric($violationForCC["ViolationPrimaryID"]))
                                    {
                                        $CC_Email_Violations[]= $violationForCC["ViolationPrimaryID"];
                                    }
                                }
                            }
                            
                            
                            //commit vms until vms add new add inspection functionality
                            $activityCode = 5510002;
                            $activityName = "Guest House";
                            $activityNameArb = "نزَل";
                            
                            if(isset($taskData["activity_codes"][0]["activity_code"]))
                            {
                                $activityCode = $taskData["activity_codes"][0]["activity_code"];
                                $activityName = $taskData["activity_codes"][0]["activity_name"];
                                $activityNameArb = $taskData["activity_codes"][0]["activity_name_arabic"];
                            }
                            
                            $vmsFields = array("InspectionRefNumber"=>$task_id,  "LicenseNumber"=>$taskData["license_info"],  "EmployeeID"=>$inspectorData["employee_id"], "InspectionTypeID"=>$taskData["ins_type_id"], "InspectorName"=>$inspectorData["first_name"], "EstablishmentName"=>$taskData["company_name"],
                                "EstablishmentName_Arb"=>$taskData["company_name_arabic"],"ActivityCode"=>$activityCode, "Activity"=>$activityName,
                                "Activity_Arb"=>$activityNameArb, "InspectionDate"=>date("Y-m-d H:i:s", time()), "alternativeNumber"=>"", "vioaltionData"=>$expectedViolations, "Comment"=>$externalNotes);
                            
                            /*
                             * 2017-12-19
                             * Change to send multiple inspection to vms for co-inspection
                             * */
                            $vmsResponse = array();
                            
                            if($syncVMSFlag == true)
                            {
                                
                                if($inspectionData["inspection_type"] == "co-inspection") {
                                    $vmsResponse = $this->Vms_model->InsertCoInspectionDetails($vmsFields) ;
                                }else{
                                    $vmsResponse = $this->Vms_model->InsertInspectionDetails($vmsFields) ;
                                }
                                
                            }
                            
                            
                            if(isset($vmsResponse["response"]) && $vmsResponse["response"] == "success")
                            {
                                if($inspectionData["inspection_type"] != "co-inspection") {
                                    $task_fields["establishment_violation_id"] = $vmsResponse["EstablishmentViolationId"];
                                }
                                
                                $expectedViolations["EstablishmentViolationId"] = $vmsResponse["EstablishmentViolationId"];
                                $expectedViolations["TotalAmount"] = $vmsResponse["TotalAmount"];
                                $expectedViolations["Violations"] = $vmsResponse["Violations"];
                                $expectedViolations["referenceID"] = $task_id;
                                $expectedViolations["InspectionType"] = $inspectionData["inspection_type"] ;
                                
                                //save total amount coming from VMS
                                $task_fields["TotalAmount"] = $vmsResponse["TotalAmount"];
                                
                            }
                            else if(isset($vmsResponse["error_no"]))
                            {
                                if($inspectionData["inspection_type"] != "co-inspection") {
                                    $task_fields["error_code"] = $vmsResponse["error_no"];
                                    $task_fields["error_description"] = $vmsResponse["description"];
                                }
                                
                            }
                            
                            
                        }
                        
                    }
                    
                    //create followup tasks if task is completed and have followup options enable
                    if($inspectionData["parent_task_id"] <=0)
                    {
                        if(is_array($followUp) && count($followUp)>0)
                        {
                            $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Follow Up – Regular'", true);
                            $followupTaskCounter = array_unique($followUp, SORT_NUMERIC);
                            foreach($followupTaskCounter as $days)
                            {
                                
                                $date = date('Y-m-d H:00', strtotime("+".$days." days"));
                                $due_date = date('Y-m-d H:00', strtotime($date)+3600);
                                
                                $taskFields = array('company_id'=>$inspectionData["company_id"], 'list_id'=>$inspectionData["list_id"],
                                    'due_date'=>$due_date, 'start_date_time'=>$date, 'priority'=>3, 'created_by'=>'admin', 'started_time'=>$date, 'task_status'=>'notstarted',
                                    "inspection_type"=>"single-task", "parent_task_id"=>$task_id, "inspection_type_id"=>$taskType["id"], "group_id"=>$groupID
                                );
                                
                                /* if($inspector_id!=""){
                                 $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspector_id."", true);
                                 
                                 if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                                 $taskFields["group_id"] = $inspectorGroupData["group_id"];
                                 }
                                 }*/
                                
                                
                                
                                $this->Sql_model->insertRecord('tasks', $taskFields);
                                
                            }
                            
                            
                        }
                    }
                    
                    
                }
                
                
                
                $task_fields["list_id"] = $list_id;
                $this->Sql_model->updateRecord('tasks',$task_fields, array('id'=>$task_id));
                $this->Sql_model->updateRecord('companies',$company_fields, array('id'=>$company_id));
                
                
                
                $inspectionNotesDataForInspector = $this->Sql_model->get_table_colums("inspection_notes", "id", " WHERE taskID=".$task_id." AND inspectorID=".$inspector_id."", true);
                
                if(isset($inspectionNotesDataForInspector["id"])  && $inspectionNotesDataForInspector["id"]!=""){
                    $this->Sql_model->updateRecord('inspection_notes',$InspectionNotes, array("id"=>$inspectionNotesDataForInspector["id"]));
                }else{
                    $this->Sql_model->insertRecord('inspection_notes',$InspectionNotes);
                }
                
                //$this->Sql_model->insertRecord('inspection_notes',$InspectionNotes);
                
                
                if(is_array($expectedViolations) && count($expectedViolations)>0){
                    
                    
                    
                    $designationEng = array("1"=>"Manager", "2"=>"Owner", "3"=>"PRO", "4"=>"Secretary", "5"=>"Others");
                    $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");
                    
                    
                    $email = "";
                    $company_data  = $this->Sql_model->get_table_colums("companies", " id, pro_email,email_address, company_name, company_name_arabic,	license_info,address, phone_no  ", " WHERE id = ".$company_id."", true);
                    
                    if($pro_email!=""){
                        $email =$pro_email;
                    }else if($company_data["email_address"]){
                        $email = $company_data["email_address"];
                    }
                    
                    
                    
                    $resultTDAmount = array();
                    
                    if(isset($expectedViolations['Violations'])) {
                        
                        if(isset($expectedViolations['Violations']['Violation']->OriginalAmount))
                        {
                            $OriginalAmount = floatval((string)$expectedViolations['Violations']['Violation']->OriginalAmount);
                            $resultTDAmount[(string)$expectedViolations['Violations']['Violation']->ViolationId] = ($OriginalAmount >0 )?$OriginalAmount:0;
                        }else{
                            
                            foreach ($expectedViolations['Violations']['Violation'] as $key => $violation) {
                                
                                $OriginalAmount = floatval((string)$violation->OriginalAmount);
                                $OffenceCode = floatval((string)$violation->OffenceCode);
                                
                                $ViolationOffenseCodeFromVMS[] = array("OffenceCode"=>(string)$violation->OffenceCode,"OriginalAmount"=>(string)$violation->OriginalAmount);
                                
                                $resultTDAmount[(string)$violation->ViolationId] = ($OriginalAmount >0 )?$OriginalAmount:0;
                                $violationHistioryData = $this->User_model->getViolationHistoryIDByTaskAndVioaltionID(array("taskID"=>$task_id, "OffenceCode"=>$OffenceCode));
                                
                                if(is_array($violationHistioryData) && isset($violationHistioryData["id"]) && $violationHistioryData["id"]!="")
                                {
                                    $this->Sql_model->updateRecord("violation_history", array("violationAmount"=>$OriginalAmount), array("id"=>$violationHistioryData["id"]));
                                }
                            }
                        }
                    }
                    $this->_data["OriginalAmount"] = $resultTDAmount;
                    $this->_data["TotalAmount"] = (isset($expectedViolations['TotalAmount']))?floatval($expectedViolations['TotalAmount']):0;
                    
                    $additionalNotes =  $this->Sql_model->get_table_colums("tasks", "id, additional_notes ", " WHERE id = ".$task_id."", true);
                    $this->_data["additional_notes"] = (isset($additionalNotes["additional_notes"]) && $additionalNotes["additional_notes"]!= "")? $additionalNotes["additional_notes"]:"";
                    
                    
                    $Violations_data = $this->User_model->getTaskViolationHistory($task_id);
                    
                    $this->_data["company_data"] = $company_data;
                    $this->_data["inspector_data"] = $this->Sql_model->get_table_colums("inspectors", " id, first_name", " WHERE id = ".$inspector_id."", true);
                    $this->_data["expected_violations"] = $Violations_data;
                    $this->_data["site_url"] = SITE_URL;
                    $this->_data["contact_provider_name"] = $contact_provider_name;
                    $this->_data["contact_provider_designation"] = $designationArb[$contact_provided_by];
                    $this->_data["contact_no"] = $pro_contact_no;
                    $this->_data["externalNotes"] = $externalNotes;
                    $this->_data["hh_unit_permits"] =  array();
                    $selected_page = "inspection_email_template";
                    
                    $hh_packageTask = $this->Sql_model->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=".$task_id."", true);
                    if(is_array($hh_packageTask) && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"]!="")
                    {
                        $this->_data["hh_unit_permits"] =  $this->User_model->getHHViolationAndPermitsByPackageID($hh_packageTask["packageID"], $task_id);
                        $selected_page = "hh_inspection_email_template";
                    }
                    
                    $this->load->library('email');
                    
                    $taskEmailTime = $this->Sql_model->get_table_colums("tasks", "completed_date", " WHERE id=".$task_id."", true);
                    $this->_data["emailDateTime"] = time();
                    
                    if(isset($taskEmailTime["completed_date"]) && $taskEmailTime["completed_date"]!=""){
                        $this->_data["emailDateTime"]  = $taskEmailTime["completed_date"];
                    }
                    
                    
                    $this->_data["taskID"] = $task_id;
                    $subject = "Violation report - Dubai Tourism -  تقرير مخالفة- دائرة السياحة والتسويق التجاري";
                    $message =$this->load->view($selected_page,$this->_data,TRUE);
                    
                    
                    file_put_contents(FILE_SERVER_PATH.$task_id.".html", $message);
                    
                    $sendEmailForChecklistData = $this->Sql_model->get_table_colums("checklist_configurations", " id, send_email_flag ", " WHERE checklist_id = " . $list_id . "", true);
                    if(isset($sendEmailForChecklistData["send_email_flag"]) && $sendEmailForChecklistData["send_email_flag"]==0)
                    {
                        $sendEmailFlag= false;
                    }
                    
                    if($sendEmailFlag)
                    {
                        if(isset($email) && $email!="")
                        {
                            if(isset($extraEmails) && $extraEmails!=""){
                                $email.= ",".$extraEmails;
                            }
                            
                            $result = $this->email
                            ->from(FROM_EMAIL)
                            ->to($email)
                            ->subject($subject)
                            ->message($message)
                            ->send();
                            
                            if($result){
                                $this->Sql_model->insertRecord("sent_emails_record", array("taskID"=>$task_id, "emailStatus"=>1));
                            }else{
                                $this->Sql_model->insertRecord("sent_emails_record", array("taskID"=>$task_id, "emailStatus"=>0));
                            }
                            
                            
                            if(isset($extraEmails) && $extraEmails!="" && isset($company["id"]) && $company["id"]!=""){
                                $this->Sql_model->updateRecord("companies", array("extra_email"=>$extraEmails), array("id"=>$company["id"]));
                            }
                            
                        }
                    }
                    
                    if( $smsContactNumber != "")
                    {
                        if(SMS_STATUS == "active")
                        {
                            $estSms  = $this->Sql_model->get_table_colums("general_setting", "setting_value", " WHERE setting_key='EST_SMS'", true);
                            $message  = (isset($estSms["setting_value"]) && $estSms["setting_value"]!="")?$estSms["setting_value"]:"";
                            
                            if($message!= "")
                            {
                                $smsLicense = (isset($company["license_info"]) && $company["license_info"]!= "")? $company["license_info"]: "None";
                                $message =  str_replace("##LicenseNumber##", $smsLicense,$message );
                                $message =  str_replace("##ReferenceNumber##", $task_id,$message );
                                $this->Freezone_model->sendSms($smsContactNumber, $message);
                            }
                        }
                    }
                    
                    
                    
                    //check if CC there is any CC violation
                    if(isset($CC_Email_Violations) && is_array($CC_Email_Violations) && count($CC_Email_Violations) > 0)
                    {
                        $CCViolationIDs = implode(",",$CC_Email_Violations );
                        
                        if(isset($CCViolationIDs) && $CCViolationIDs!="")
                        {
                            $CCEmailsWithViolations = $this->User_model->getCCEmailListByViolationID($CCViolationIDs);
                            
                            if(isset($CCEmailsWithViolations) && is_array($CCEmailsWithViolations) && count($CCEmailsWithViolations) > 0)
                            {
                                $this->_data["ViolationOffenseCodeFromVMS"]= $ViolationOffenseCodeFromVMS;
                                
                                
                                
                                foreach ($CCEmailsWithViolations as $CCEmailsWithViolation)
                                {
                                    if(isset($CCEmailsWithViolation["Email"]) && $CCEmailsWithViolation["Email"]!="")
                                    {
                                        if(isset($CCEmailsWithViolation["Violations"]) && is_array($CCEmailsWithViolation["Violations"]) && count($CCEmailsWithViolation["Violations"]) > 0)
                                        {
                                            $this->_data["ViolationListing"]= $CCEmailsWithViolation["Violations"];
                                            $violationEmailBody = $this->load->view("inspection_cc_email_template", $this->_data, TRUE);
                                            
                                            file_put_contents(FILE_SERVER_PATH . $task_id."_".trim($CCEmailsWithViolation["Email"]).".html", $violationEmailBody);
                                            
                                            $result = $this->email
                                            ->from(FROM_EMAIL)
                                            ->to($CCEmailsWithViolation["Email"])
                                            ->subject($subject)
                                            ->message($violationEmailBody)
                                            ->send();
                                            
                                        }
                                    }
                                    
                                }
                            }
                        }
                        
                    }
                    
                    
                    
                    $this->Vms_model->UploadDocumentRec($expectedViolations);
                }
                
                
        }
        
        
        
        if(is_array($taskIDsForStatusUpdate) && count($taskIDsForStatusUpdate) >0)
        {
            $this->saveQuestionListForPassTasks($taskIDsForStatusUpdate, $inspectorID, $zoneID);
        }else{
            $this->_data['response'] = "success";
        }
        
        $this->output($this->_data);
        
    }
    //DELETE IMAGE FROM MEDIA
    
    function deleteMediaByID_get()
    {
        if ($this->input->get('mediaID', true) && is_numeric($_GET["mediaID"])) {
            $mediaID = $this->input->get('mediaID', true);
            
            if ($this->Sql_model->deleteRecord("tourism_media", array("id"=>$mediaID))) {
                $this->_data['response'] = "success";
            } else {
                $this->_data['response'] = "error";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        $this->output($this->_data);
    }
    
    function updateInspectionQuestions_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        if(isset($data['task_id'])  && is_numeric($data['task_id']) && isset($data['inspector_id'])  && validateUuid($data['inspector_id']) && isset($data['servey_questions']) && is_array($data['servey_questions']))
        {
            //violation array
            $task_id = $data['task_id'];
            $inspector_id = $this->getInspectorIdByUuid($data['inspector_id']);
            $servey_questions = $data['servey_questions'];
            $inspectionData = $this->Sql_model->get_table_colums('tasks', '*', ' WHERE id='.$task_id.'', true);
            
            foreach($servey_questions as $question)
            {
                
                //$question['question_id']
                $questionRecord = $this->Sql_model->get_table_colums("results", "*", " WHERE question_id = ".$question["question_id"]." AND task_id = ".$task_id."", true);
                if(!isset($questionRecord['id']))
                {
                    $violation_id = 0;
                    // $media = "";
                    $violation_code =  $this->Sql_model->get_table_colums('question_extra_option', 'violation_id', ' WHERE id='.$question['extra_option_id'].'', true);
                    if($violation_code['violation_id']!="" && $violation_code['violation_id']>0)
                    {
                        $violation_id = $violation_code['violation_id'];
                    }
                    /*if(isset($question['media']) && $question['media']!="" )
                     {
                     $media = explode(',', $question['media']);
                     }*/
                    
                    
                    
                    // $extra_options = explode(',', $question['extra_option_id']);
                    $field_array = array('task_id' => $task_id, 'inspector_id' => $inspector_id, 'question_id' => $question['question_id'], 'extra_option_id' => $question['extra_option_id'], 'violation_code'=>$violation_id);
                    
                    if(isset($question['td_amount'])){
                        $field_array['td_amount']  = $question['td_amount'];
                    }else{
                        if($violation_id==0){
                            $field_array['td_amount']  =  NULL;
                        }
                    }
                    
                    $result_id=  $this->Sql_model->insertRecord('results', $field_array);
                    
                    if ($violation_id != "" && $violation_id > 0) {
                        $violation_history = array('violation_id' => $violation_id, 'inspector_id' => $inspector_id, 'company_id' => $inspectionData['company_id'], 'result_id' => $result_id, 'question_id' => $question['question_id'], 'task_id' => $task_id);
                        $this->Sql_model->insertRecord('violation_history', $violation_history);
                        
                        $violationData =  $this->Sql_model->get_table_colums('violations', 'id, violation_id, violation_code', ' WHERE id = '.$violation_id.'', true);
                        
                        /*  if( $question['notes']!="")
                         {
                         $file_name = time()."_".rand(1000, 9999999999).".txt";
                         $file = fopen(FILE_SERVER_PATH.$file_name,"w");
                         fwrite($file,$question['notes']);
                         fclose($file);
                         $file_media = $this->Sql_model->insertRecord("tourism_media", array("media_path"=>$file_name, "media_type"=>"notes"));
                         $media[] =  $file_media;
                         
                         }*/
                    }
                    /*
                     if (is_array($media) && count($media) > 0) {
                     foreach ($media as $media_id) {
                     $this->Sql_model->insertRecord('user_uploaded_media', array('media_id' => $media_id, 'result_id' => $result_id));
                     }
                     }*/
                    
                    
                }
                else
                {
                    $violation_id = 0;
                    
                    $violation_code =  $this->Sql_model->get_table_colums('question_extra_option', 'violation_id', ' WHERE id='.$question['extra_option_id'].'', true);
                    if($violation_code['violation_id']!="" && $violation_code['violation_id']>0)
                    {
                        $violation_id = $violation_code['violation_id'];
                    }
                    
                    $field_array = array('task_id' => $task_id, 'inspector_id' => $inspector_id, 'question_id' => $question['question_id'], 'extra_option_id' => $question['extra_option_id'], 'violation_code'=>$violation_id);
                    if(isset($question['td_amount'])){
                        $field_array['td_amount']  = $question['td_amount'];
                    }else{
                        if($violation_id==0){
                            $field_array['td_amount']  =  NULL;
                        }
                    }
                    
                    $this->Sql_model->updateRecord('results', $field_array, array("id"=>$questionRecord["id"]));
                    $this->Sql_model->deleteRecord("violation_history", array("result_id"=>$questionRecord["id"]));
                    
                    if ($violation_id != "" && $violation_id > 0) {
                        $violation_history = array('violation_id' => $violation_id, 'inspector_id' => $inspector_id, 'company_id' => $inspectionData['company_id'], 'result_id' => $questionRecord["id"], 'question_id' => $question['question_id'], 'task_id' => $task_id);
                        $this->Sql_model->insertRecord('violation_history', $violation_history);
                    }
                    
                    
                }
                
            }
            
            $this->_data["response"] = "success";
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        $this->output($this->_data);
        
        
    }
    
    
    function saveMakani_get()
    {
        if ($this->input->get('companyID', true) && $this->input->get('makani_no', true) && is_numeric($_GET["companyID"])) {
            $companyID = $this->input->get('companyID', true);
            $makani_no = customSanitize($this->input->get('makani_no', true));
            if($companyID!=""){
                $companies = explode(",", $companyID);
                
                if(is_array($companies) && count($companies) >0)
                {
                    foreach ($companies as $company)
                    {
                        $makaniData  = $this->Sql_model->get_table_colums("makani", "id", " WHERE makani_no='".$makani_no."'  AND companyID=".$company."", true);
                        if(!isset($makaniData["id"])){
                            $this->Sql_model->insertRecord("makani", array("makani_no"=>$makani_no, "companyID"=>$company));
                        }
                    }
                }
            }
            
            $this->_data["response"] = "success";
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        $this->output($this->_data);
    }
    
    function deleteMakani_get()
    {
        if ($this->input->get('companyID', true) && is_numeric($this->input->get('companyID', true)) && $this->input->get('makani_no', true) && is_numeric($this->input->get('makani_no', true))) {
            $companyID = $this->input->get('companyID', true);
            $makani_no = customSanitize($this->input->get('makani_no', true));
            if($this->Sql_model->deleteRecord("makani", array("makani_no"=>$makani_no, "companyID"=>$companyID))){
                $this->_data["response"] = "success";
            }else{
                $this->_data["response"] = "error";
            }
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        $this->output($this->_data);
    }
    
    function updateCompanyArea_get()
    {
        if ($this->input->get('companyID', true) && is_numeric($_GET["companyID"])  && $this->input->get('area_id', true) && is_numeric($_GET["area_id"])) {
            $companyID = $this->input->get('companyID', true);
            $area_id = $this->input->get('area_id', true);
            
            if($this->Sql_model->updateRecord("companies", array("area_id"=>$area_id), array("id"=>$companyID))){
                $this->_data["response"] = "success";
            }else {
                $this->_data["response"] = "error";
            }
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        $this->output($this->_data);
    }
    
    function getMakaniDetailByNumber_get()
    {
        if ( $this->input->get('makani_no', true)) {
            
            $makani_no = customSanitize($this->input->get('makani_no', true));
            $data = $this->Makani_model->getmakaniDetailsMakaniNumber($makani_no);
            
            if(is_array($data) && count($data) >0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }else{
                $this->_data['response'] = "error";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        
        $this->output($this->_data);
    }
    
    function updateZoneAssignmentStatus_get()
    {
        if ( $this->input->get('zone_id', true) && is_numeric($this->input->get('zone_id', true))  && $this->input->get('inspector_id', true) && validateUuid($this->input->get('inspector_id', true)) && $this->input->get('status', true)) {
            
            $zone_id = $this->input->get('zone_id', true);
            $status = $this->input->get('status', true);
            $inspector_id = $this->getInspectorIdByUuid($this->input->get('inspector_id', true));
            $inspectorStatus = "Active";
            $fieldArray = array();
            if($status=="on_way"){
                $fieldArray["zone_status"] = "on_way";
                $fieldArray["on_way_datetime"] = date("Y-m-d H:i:s", time());
                $inspectorStatus = "on_way";
                
            }else if($status=="started"){
                $fieldArray["zone_status"] = "started";
                $fieldArray["started_datetime"] = date("Y-m-d H:i:s", time());
                $inspectorStatus = "inspecting";
            }else if($status=="completed"){
                $fieldArray["zone_status"] = "completed";
                $fieldArray["completed_datetime"] = date("Y-m-d H:i:s", time());
            }else if($status=="notstarted"){
                $fieldArray["zone_status"] = "notstarted";
                $inspectorStatus = "Active";
            }
            
            if($this->Sql_model->updateRecord("zone_assignment",$fieldArray, array("id"=>$zone_id)))
            {
                $this->Sql_model->updateRecord("inspectors", array("status"=>$inspectorStatus), array("id"=>$inspector_id));
                
                $InstaskRecord = $this->Sql_model->get_table_colums("inspector_current_task", "id", " WHERE inspectorID=".$inspector_id."", true);
                
                if(is_array($InstaskRecord) && count($InstaskRecord)>0)
                {
                    $this->Sql_model->updateRecord('inspector_current_task', array("companyID"=>$zone_id, "type"=>"zone", "taskID"=>0, "onWayTimestamp"=>0, "inspectorID"=>$inspector_id), array('id'=>$InstaskRecord["id"]));
                }
                else
                {
                    $this->Sql_model->insertRecord('inspector_current_task', array("companyID"=>$zone_id, "type"=>"zone", "taskID"=>0, "onWayTimestamp"=>0,   "inspectorID"=>$inspector_id));
                    
                }
                
                
                $this->_data["response"] = "success";
            }else{
                $this->_data['response'] = "error";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        
        $this->output($this->_data);
    }
    
    function updateZoneAssignmentStatus_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (
            isset($parm["zone_id"]) &&
            is_numeric($parm["zone_id"]) &&
            isset($parm["inspector_id"]) &&
            validateUuid($parm["inspector_id"]) &&
            isset($parm["status"])
            
            ) {
                
                $zone_id =$parm["zone_id"];
                
                $status = $parm["status"];
                $inspector_id = $this->getInspectorIdByUuid($parm["inspector_id"]);
                $inspectorStatus = "Active";
                $fieldArray = array();
                if($status=="on_way"){
                    $fieldArray["zone_status"] = "on_way";
                    $fieldArray["on_way_datetime"] = date("Y-m-d H:i:s", time());
                    $inspectorStatus = "on_way";
                    
                }else if($status=="started"){
                    $fieldArray["zone_status"] = "started";
                    $fieldArray["started_datetime"] = date("Y-m-d H:i:s", time());
                    $inspectorStatus = "inspecting";
                }else if($status=="completed"){
                    $fieldArray["zone_status"] = "completed";
                    $fieldArray["completed_datetime"] = date("Y-m-d H:i:s", time());
                }else if($status=="notstarted"){
                    $fieldArray["zone_status"] = "notstarted";
                    $inspectorStatus = "Active";
                }
                
                if($this->Sql_model->updateRecord("zone_assignment",$fieldArray, array("id"=>$zone_id)))
                {
                    $this->Sql_model->updateRecord("inspectors", array("status"=>$inspectorStatus), array("id"=>$inspector_id));
                    
                    $InstaskRecord = $this->Sql_model->get_table_colums("inspector_current_task", "id", " WHERE inspectorID=".$inspector_id."", true);
                    
                    if(is_array($InstaskRecord) && count($InstaskRecord)>0)
                    {
                        $this->Sql_model->updateRecord('inspector_current_task', array("companyID"=>$zone_id, "type"=>"zone", "taskID"=>0, "onWayTimestamp"=>0, "inspectorID"=>$inspector_id), array('id'=>$InstaskRecord["id"]));
                    }
                    else
                    {
                        $this->Sql_model->insertRecord('inspector_current_task', array("companyID"=>$zone_id, "type"=>"zone", "taskID"=>0, "onWayTimestamp"=>0,   "inspectorID"=>$inspector_id));
                        
                    }
                    
                    
                    $this->_data["response"] = "success";
                }else{
                    $this->_data['response'] = "error";
                }
                
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory parameters are missing";
            }
            
            $this->output($this->_data);
    }
    
    
    /*
     * updated on 2018-10-29 to add co-inspectors
     * */
    function createExternalNotesTasks_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        
        
        if(isset($data["inspectorID"]) && validateUuid($data["inspectorID"]) && isset($data["categoryID"]) && is_numeric($data["categoryID"]) &&  isset($data["companyID"]) && is_numeric($data["companyID"]) && isset($data["externalNotes"]) && is_array($data["externalNotes"]) )
        {
            $inspectorID = $this->getInspectorIdByUuid($data["inspectorID"]);
            $companyID = $data["companyID"];
            $categoryId = $data["categoryID"];
            $externalNotes = $data["externalNotes"];
            $coInspectorIDs = (isset($data["coInspectorIDs"]) && $data["coInspectorIDs"]!="")?$data["coInspectorIDs"]:"";
            
            $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
            $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryId.'', true);
            // $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$companyID."", true);
            
            
            foreach($externalNotes as $note)
            {
                $taskFields = array('company_id'=>$companyID, 'list_id'=>$listData['id'],
                    'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()), 'priority'=>3, 'created_by'=>'admin', 'task_status'=>'notstarted', "externalNotes"=>$note
                );
                
                if(is_array($taskType) && isset($taskType['id'])){
                    $taskFields['inspection_type_id'] = $taskType['id'];
                }
                
                if(isset($coInspectorIDs) && $coInspectorIDs!="")
                {
                    $taskFields["inspection_type"]="co-inspection";
                }else{
                    $taskFields["inspection_type"]="single-task";
                }
                
                if($inspectorID!=""){
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                    
                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $taskFields["group_id"] = $inspectorGroupData["group_id"];
                    }
                }
                
                $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                if ($task_id) {
                    
                    
                    $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorID, "owner"=>1));
                    if($coInspectorIDs!="")
                    {
                        $coInspectorList = explode(",",$coInspectorIDs );
                        if(is_array($coInspectorList) && count($coInspectorList) > 0)
                        {
                            foreach ($coInspectorList as $coInspectorID)
                            {
                                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$this->getInspectorIdByUuid($coInspectorID)));
                            }
                        }
                    }
                    
                    $this->_data['response'] = "success";
                    // $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                    
                } else {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "Could not create task";
                }
            }
            
            
        }else{
            $this->_data["response"] = "error";
            $this->_data["msg"] = "Mandatory parameters are missing";
        }
        
        $this->output($this->_data);
    }
    
    
    function getInspectorAssignedZones_get()
    {
        
        $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="" && validateUuid($_GET["inspectorID"]))  ? $this->getInspectorIdByUuid($this->input->get('inspectorID', true)):"";
        
        $data = $this->User_model->getZoneAssignment($inspectorID);
        
        if(is_array($data) &&  count($data) >0){
            $this->_data["response"] = "success" ;
            $this->_data["data"] = $data;
        }else{
            $this->_data["response"] = "error" ;
        }
        
        
        $this->output($this->_data);
    }
    
    function getInspectorAssignedZones_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        $inspectorID = (isset($parm["inspectorID"]) && $parm["inspectorID"]!="" && validateUuid($parm["inspectorID"])) ?$this->getInspectorIdByUuid($parm["inspectorID"]):"";
        
        $data = $this->User_model->getZoneAssignment($inspectorID);
        
        if(is_array($data) &&  count($data) >0){
            $this->_data["response"] = "success" ;
            $this->_data["data"] = $data;
        }else{
            $this->_data["response"] = "error" ;
        }
        
        
        $this->output($this->_data);
    }
    
    
    function getCountriesListing_get()
    {
        $data = $this->Sql_model->get_table_colums("Countries", "*", " ORDER BY Name_EN");
        if(is_array($data) &&  count($data) >0){
            $this->_data["response"] = "success" ;
            $this->_data["data"] = $data;
        }else{
            $this->_data["response"] = "error" ;
        }
        
        
        $this->output($this->_data);
    }
    
    
    /*
     * sprint 32
     *
     * Tasks without violations for safari
     * Submit tasks without going through the checklist
     * */
    
    function saveOfflinePassedInspections_post(){
        
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        $taskIDsForStatusUpdate = "";
        if (isset($data["companyID"]) && isset($data["listID"]) && isset($data["inspectorID"]) &&  validateUuid($data["inspectorID"])  &&  is_numeric($data["companyID"]) &&  is_numeric($data["listID"])) {
            
            $inspectorID = (isset($data["inspectorID"]) && $data["inspectorID"]!="" && validateUuid($data["inspectorID"]))?$this->getInspectorIdByUuid(customSanitize($data["inspectorID"])):"";
            $companyID = (isset($data["companyID"]) && $data["companyID"]!="" && is_numeric($data["companyID"]))?customSanitize($data["companyID"]):"";
            $categoryID = (isset($data["listID"]) && $data["listID"]!="" && is_numeric($data["listID"]))?customSanitize($data["listID"]):"";
            $offlineIdentifier = (isset($data["offlineIdentifier"]) && $data["offlineIdentifier"]!="")?customSanitize($data["offlineIdentifier"]):"";
            $coInspectorsIDs = (isset($data["coInspectorsIDs"]) && $data["coInspectorsIDs"]!="" )?customSanitize($data["coInspectorsIDs"]):"";
            $taskDuration = (isset($data["taskDuration"]) && $data["taskDuration"]!="" )?customSanitize($data["taskDuration"]):"";
            $completedDate = (isset($data["completedDate"]) && $data["completedDate"]!="" )?customSanitize($data["completedDate"]):"";
            $zoneID = (isset($data["zone_id"]) && $data["zone_id"]!="" )?customSanitize($data["zone_id"]):"";
            $externalNotes = (isset($data["externalNotes"]) && $data["externalNotes"]!="" )?customSanitize($data["externalNotes"]):"";
            $offlineTaskFlag = false;
            $groupID="";
            
            
            $completed_datetime = time();
            $started_time = time();
            $duedatetime = time();
            $start_datetime = time();
            
            
            
            if($inspectorID!="" && $companyID!="" && $categoryID!="" )
            {
                
                $offlineTaskParameters = array("InspectorID"=>$inspectorID, "CompanyID"=>$companyID , "OfflineIdentifier"=>$offlineIdentifier);
                $OfflineTaskData = $this->User_model->checkIfOfflineTaskAlreadyExists($offlineTaskParameters);
                
                if(is_array($OfflineTaskData) && isset($OfflineTaskData["id"]) && $OfflineTaskData["id"]!="" && is_numeric($OfflineTaskData["id"]))
                {
                    $offlineTaskFlag= true;
                }
                
                
                if(!$offlineTaskFlag)
                {
                    
                    if(isset($completedDate) && $completedDate > 0){
                        $completed_datetime = ($completedDate/1000);
                        
                        if(isset($offlineIdentifier) && $offlineIdentifier >0)
                        {
                            if($taskDuration>0)
                            {
                                $started_time= $completed_datetime-$taskDuration;
                                $start_datetime= $completed_datetime-$taskDuration;
                            }else{
                                $started_time= $completed_datetime;
                                $start_datetime= $completed_datetime;
                            }
                            $duedatetime= $completed_datetime;
                        }
                        
                    }
                    
                    if($inspectorID!=""){
                        $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                        if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                            $groupID = $inspectorGroupData["group_id"];
                        }
                    }
                    
                    
                    //$start_date_time= $data['start_date_time'];
                    
                    
                    //$date = date('Y-m-d H:00', strtotime("+".$days." days"));
                    $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                    
                    $taskFields = array('company_id'=>$companyID, 'list_id'=>$categoryID,
                        'due_date'=>date("Y-m-d H:i", $duedatetime), 'start_date_time'=>date("Y-m-d H:i", $start_datetime), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date("Y-m-d H:i", $started_time),'completed_date'=>date("Y-m-d H:i", $completed_datetime),
                        "inspection_type_id"=>$taskType["id"]
                    );
                    
                    if(isset($coInspectorsIDs) && $coInspectorsIDs!="")
                    {
                        $taskFields["inspection_type"]="co-inspection";
                        $taskFields["task_status"]="notstarted";
                        $taskFields["waiting_for_audit"]=1;
                    }else{
                        $taskFields["inspection_type"]="single-task";
                        $taskFields["task_status"]="completed";
                    }
                    
                    if($groupID!=""){
                        $taskFields["group_id"] = $groupID;
                    }
                    
                    if(isset($externalNotes) && $externalNotes!=""){
                        $taskFields["externalNotes"] = $externalNotes;
                    }
                    
                    if(isset($offlineIdentifier) && $offlineIdentifier!=""){
                        $taskFields["offline_identifier"] = $offlineIdentifier;
                    }
                    
                    if(isset($taskDuration) && $taskDuration!=""){
                        $taskFields["task_duration"] = $taskDuration;
                    }
                    
                    
                    $task_id =  $this->Sql_model->insertRecord('tasks', $taskFields);
                    
                    
                    
                    
                    if(isset($task_id) && $task_id!="")
                    {
                        
                        
                        if(isset($zoneID) && $zoneID!="" && $zoneID >0){
                            
                            $zoneTasks = $this->Sql_model->get_table_colums("zone_tasks", "id", " WHERE taskID= ".$task_id." AND zoneID=".$zoneID."", true);
                            if(!isset($zoneTasks["id"])){
                                $this->Sql_model->insertRecord("zone_tasks", array("taskID"=>$task_id, "zoneID"=>$zoneID));
                            }
                            
                        }
                        
                        $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorID, "owner"=>1));
                        if( isset($coInspectorsIDs) && $coInspectorsIDs!="")
                        {
                            $coInspectorList = explode(",", $coInspectorsIDs);
                            if(is_array($coInspectorList) && count($coInspectorList) >0)
                            {
                                foreach ($coInspectorList as $coinspectorID)
                                {
                                    $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$this->getInspectorIdByUuid($coinspectorID)));
                                    
                                }
                            }
                            
                        }
                        
                        $submittedArray = array();
                        $questionListWithOptions = $this->User_model->getOnlyCorrectQuestionListByChecklistID($categoryID);
                        
                        
                        $questionsRecord = $this->Sql_model->get_table_colums("results", "question_id", " WHERE   task_id = ".$task_id."");
                        
                        
                        if(is_array($questionsRecord) && count($questionsRecord) >0){
                            
                            foreach($questionsRecord as $qrecord)
                            {
                                $submittedArray[] = $qrecord["question_id"];
                            }
                        }
                        
                        
                        if(is_array($questionListWithOptions) && count($questionListWithOptions) > 0)
                        {
                            $field_array = array();
                            
                            foreach ($questionListWithOptions as $question){
                                
                                //$questionRecord = $this->Sql_model->get_table_colums("results", "id", " WHERE question_id = ".$question['id']." AND task_id = ".$task_id."", true);
                                if(!in_array($question['id'],$submittedArray))
                                {
                                    $field_array[]=  array('task_id' => $task_id, 'inspector_id' => $inspectorID, 'question_id' => $question['id'], 'extra_option_id' => $question['extra_option_id']);
                                    // $this->Sql_model->insertRecord('results', $field_array);
                                    
                                }
                            }
                            
                            
                            if(is_array($field_array) && count($field_array) >0)
                            {
                                
                                $columns = array('task_id', 'inspector_id', 'question_id', 'extra_option_id');
                                $this->Sql_model->insertBatchRecord('results', $columns,  $field_array);
                            }
                            
                        }
                        
                        $InspectionNotes = array("taskID"=>$task_id, "inspectorID"=>$inspectorID,  "taskDuration"=>$taskDuration, "startDateTime"=>date("Y-m-d H:i:s", $started_time), "completedDateTime"=>date("Y-m-d H:i:s", $completed_datetime));
                        $inspectionNotesDataForInspector = $this->Sql_model->get_table_colums("inspection_notes", "id", " WHERE taskID=".$task_id." AND inspectorID=".$inspectorID."", true);
                        if(isset($inspectionNotesDataForInspector["id"])  && $inspectionNotesDataForInspector["id"]!=""){
                            $this->Sql_model->updateRecord('inspection_notes',$InspectionNotes, array("id"=>$inspectionNotesDataForInspector["id"]));
                        }else{
                            $this->Sql_model->insertRecord('inspection_notes',$InspectionNotes);
                        }
                        
                        $this->_data["response"] = "success";
                        
                        
                    }else{
                        $this->_data['response'] = "error";
                    }
                    
                }else{
                    $this->_data["response"] = "success";
                }
                
                
            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
                $this->output($this->_data);
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
            $this->output($this->_data);
        }
        
        $this->output($this->_data);
        
    }
    
    /*
     * sprint 32
     *
     * Set task close notes fro offline
     * Submit tasks without going through the checklist
     * */
    
    function setTaskClosedNotesForOffline_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        
        if (isset($data["inspectorID"]) && validateUuid($data["inspectorID"]) && isset($data["companyID"]) && is_numeric($data["companyID"]) && isset($data["listID"]) && is_numeric($data["listID"]) ) {
            
            
            $inspectorID = (isset($data["inspectorID"]) && $data["inspectorID"]!="" && validateUuid($data["inspectorID"]))?$this->getInspectorIdByUuid(customSanitize($data["inspectorID"])):"";
            $companyID = (isset($data["companyID"]) && $data["companyID"]!="" && is_numeric($data["companyID"]))?customSanitize($data["companyID"]):"";
            $listID = (isset($data["listID"]) && $data["listID"]!="" && is_numeric($data["listID"]))?customSanitize($data["listID"]):"";
            $offlineIdentifier = (isset($data["offlineIdentifier"]) && $data["offlineIdentifier"]!="")?customSanitize($data["offlineIdentifier"]):"";
            $coInspectorsIDs = (isset($data["coInspectorsIDs"]) && $data["coInspectorsIDs"]!="" )?customSanitize($data["coInspectorsIDs"]):"";
            $zoneID = (isset($data["zone_id"]) && $data["zone_id"]!="" )?customSanitize($data["zone_id"]):"";
            $unfinishedNotes = (isset($data["unfinishedNotes"]) && $data["unfinishedNotes"]!="" )?customSanitize($data["unfinishedNotes"]):"";
            $unfinishedReason = (isset($data["unfinishedReason"]) && $data["unfinishedReason"]!="" )?customSanitize($data["unfinishedReason"]):"";
            $is_closed = (isset($data["is_closed"]) && $data["is_closed"]!="" )?customSanitize($data["is_closed"]):"";
            $completedDate = (isset($data["completedDate"]) && $data["completedDate"]!="" )?customSanitize($data["completedDate"]):"";
            $offlineTaskFlag= false;
            $groupID="";
            
            $completed_datetime = time();
            $started_time = time();
            $duedatetime = time();
            $start_datetime = time();
            
            $offlineTaskParameters = array("InspectorID"=>$inspectorID, "CompanyID"=>$companyID , "OfflineIdentifier"=>$offlineIdentifier);
            $OfflineTaskData = $this->User_model->checkIfOfflineTaskAlreadyExists($offlineTaskParameters);
            
            if(is_array($OfflineTaskData) && isset($OfflineTaskData["id"]) && $OfflineTaskData["id"]!="" && is_numeric($OfflineTaskData["id"]))
            {
                $offlineTaskFlag= true;
            }
            
            if(!$offlineTaskFlag){
                
                
                if(isset($completedDate) && $completedDate > 0){
                    $completed_datetime = ($completedDate/1000);
                    $started_time= $completed_datetime;
                    $start_datetime= $completed_datetime;
                    $duedatetime= $completed_datetime;
                }
                
                if($inspectorID!=""){
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);
                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $groupID = $inspectorGroupData["group_id"];
                    }
                }
                
                
                //$start_date_time= $data['start_date_time'];
                
                
                //$date = date('Y-m-d H:00', strtotime("+".$days." days"));
                $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                
                $taskFields = array('company_id'=>$companyID, 'list_id'=>$listID,
                    'due_date'=>date("Y-m-d H:i", $duedatetime), 'start_date_time'=>date("Y-m-d H:i", $start_datetime), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date("Y-m-d H:i", $started_time),'completed_date'=>date("Y-m-d H:i", $completed_datetime),
                    "inspection_type_id"=>$taskType["id"]
                );
                
                if(isset($coInspectorsIDs) && $coInspectorsIDs!="")
                {
                    $taskFields["inspection_type"]="co-inspection";
                    $taskFields["task_status"]="unfinished";
                    // $taskFields["waiting_for_audit"]=1;
                }else{
                    $taskFields["inspection_type"]="single-task";
                    $taskFields["task_status"]="unfinished";
                }
                
                if($groupID!=""){
                    $taskFields["group_id"] = $groupID;
                }
                
                if(isset($unfinishedNotes) && $unfinishedNotes!=""){
                    $taskFields["unfinished_note"] = $unfinishedNotes;
                }
                
                if(isset($unfinishedReason) && $unfinishedReason!=""){
                    $taskFields["unfinished_reason"] = $unfinishedReason;
                }
                
                if(isset($offlineIdentifier) && $offlineIdentifier!=""){
                    $taskFields["offline_identifier"] = $offlineIdentifier;
                }
                
                if(isset($taskDuration) && $taskDuration!=""){
                    $taskFields["task_duration"] =0;
                }
                
                
                $task_id =  $this->Sql_model->insertRecord('tasks', $taskFields);
                
                if(isset($task_id) && $task_id!="" && is_numeric($task_id))
                {
                    //check if task is complaint task
                    
                    $taskData =  $this->Sql_model->get_table_colums("tasks", "id, complaintId , record_id, record_type", " WHERE id = ".$task_id."", true);
                    if(isset($taskData["complaintId"]) && $taskData["complaintId"] !="" && is_numeric($taskData["complaintId"]) && $taskData["complaintId"] > 0)
                    {
                        $complaintId  = $taskData["complaintId"];
                        $this->Sql_model->updateRecord('individual_complaints', array('status' => "Inspection Completed"), array('id' => $complaintId));
                        
                        $this->Sql_model->updateRecord('complaint_sla', array('close_datetime' => date("Y-m-d H:i:s", time())), array('status' => "Under Inspection", "complaintId"=>$complaintId));
                        
                        $isSlaPresent = $this->Sql_model->get_table_colums('complaint_sla', "*", " WHERE complaintId = ".$complaintId." AND status ='Inspection Completed'", true);
                        
                        if(isset($isSlaPresent["id"]) && $isSlaPresent["id"]!=""  && $isSlaPresent["id"] > 0)
                        {
                            $this->Sql_model->updateRecord('complaint_sla',array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ), array("id"=>$isSlaPresent["id"]));
                            
                        }else{
                            $this->Sql_model->insertRecord('complaint_sla', array('status' => 'Inspection Completed', 'open_datetime'=>date("Y-m-d H:i:s", time()), "complaintId"=>$complaintId ));
                            
                        }
                        
                        $complaintData = $this->User_model->getComplaintDetailsById($complaintId);
                        if(isset($complaintData) && isset($complaintData["id"]) && $complaintData["id"]!="")
                        {
                            $complaint_not_msg = "";
                            $complaint_not_arb = "";
                            if($complaintData["referenceType"] != "Individual")
                            {
                                $complaint_not_msg = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Inspection Completed";
                                $complaint_not_arb = "Your complaint on hotel ".$complaintData["company_name"]." status has been changed to Inspection Completed";
                            }else{
                                $complaint_not_msg = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Inspection Completed";
                                $complaint_not_arb = "Your complaint on individual ".$complaintData["indName"]." status has been changed to Inspection Completed";
                            }
                            
                            $this->Sql_model->insertRecord('complaint_notifications', array('message' =>$complaint_not_msg, "message_arb"=> $complaint_not_arb, "complaintId"=>$complaintId, "is_read"=>0));
                            
                        }
                        
                    }
                    
                    
                    
                    $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorID, "owner"=>1));
                    if( isset($coInspectorsIDs) && $coInspectorsIDs!="")
                    {
                        $coInspectorList = explode(",", $coInspectorsIDs);
                        if(is_array($coInspectorList) && count($coInspectorList) >0)
                        {
                            foreach ($coInspectorList as $coinspectorID)
                            {
                                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$this->getInspectorIdByUuid($coinspectorID)));
                                
                            }
                        }
                        
                    }
                    
                    if(isset($companyID) && $companyID!="" && isset($is_closed) && $is_closed!="" && $is_closed==1){
                        $this->Sql_model->updateRecord("companies",  array("is_closed"=>1), array("id"=>$companyID));
                    }
                    
                    if(isset($task_id) && $task_id >0 &&  isset($zoneID) && $zoneID >0){
                        $zoneTasks = $this->Sql_model->get_table_colums("zone_tasks", "id", " WHERE taskID= ".$task_id." AND zoneID=".$zoneID."", true);
                        if(!isset($zoneTasks["id"])){
                            $this->Sql_model->insertRecord("zone_tasks", array("taskID"=>$task_id, "zoneID"=>$zoneID));
                        }
                    }
                    
                    //$this->Sql_model->updateRecord('inspectors', array('status' => 'Active'), array('id' => $inspectorID));
                    $this->_data['response'] = "success";
                    
                }else{
                    $this->_data['response'] = "error";
                }
                
                
            }else
            {
                $this->_data['response'] = "success";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
    }
    
    function addRemoveTaskCoInspectors_get()
    {
        if(isset($_GET["inspectorID"]) && validateUuid($_GET["inspectorID"]) && isset($_GET["taskID"]) && is_numeric($_GET["taskID"]) && (isset($_GET["inspectorsList"])))
        {
            $syncVMSFlag = true;
            $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="" && validateUuid($_GET["inspectorID"]))?$this->getInspectorIdByUuid(trim($this->input->get("inspectorID", true))):"";
            $taskID = (isset($_GET["taskID"]) && $_GET["taskID"]!="")?trim($this->input->get("taskID", true)):"";
            $inspectorsListData = (isset($_GET["inspectorsList"]) && $_GET["inspectorsList"]!="")?trim($this->input->get("inspectorsList", true)):"";
            $inspectorsList = "";
            if($inspectorsListData!="")
            {
                $inspectors = explode(",", $inspectorsListData);
                if(is_array($inspectors) && count($inspectors) > 0)
                {
                    foreach ($inspectors as $inspector)
                    {
                        $inspectorNewId = $this->getInspectorIdByUuid($inspector);
                        $inspectorsList.= ($inspectorsList!="")? ",".$inspectorNewId: $inspectorNewId;
                    }
                }
            }
            //$removeInspectorIDs = (isset($_GET["removeInspectorIDs"]) && $_GET["removeInspectorIDs"]!="")?trim($this->input->get("removeInspectorIDs", true)):"";
            $alreadySubmittedTaskFlag= false;
            
            $alreadySubmittedTasksInspectorIDs = array();
            $alreadyAddedInspectorIDs = array();
            
            $taskData = $this->Sql_model->get_table_colums("tasks", "id,task_status, list_id", " WHERE id=".$taskID."", true);
            
            $checklistConfiguration =$this->Sql_model->get_table_colums('checklist_configurations', '*', ' WHERE checklist_id=' . $taskData["list_id"] . '', true);
            
            if(isset($checklistConfiguration["push_violation"]) && $checklistConfiguration["push_violation"] == 0)
            {
                $syncVMSFlag = false;
            }
            
            
            
            if(is_array($taskData) && count($taskData) >0 && isset($taskData["task_status"]))
            {
                if(strtolower($taskData["task_status"])=="completed")
                {
                    $this->_data['response'] = "error";
                    $this->_data['error_code'] = "1002";
                    $this->_data['msg'] = "Task already completed";
                    
                }else if(strtolower($taskData["task_status"])=="unfinished")
                {
                    $this->_data['response'] = "error";
                    $this->_data['error_code'] = "1006";
                    $this->_data['msg'] = "Task already closed";
                }else{
                    
                    $taskPrimaryInspectorData  = $this->Sql_model->get_table_colums("task_inspectors", "id", " WHERE taskID=".$taskID." AND inspectorID=".$inspectorID." AND owner=1", true);
                    
                    if(isset($taskPrimaryInspectorData) && is_array($taskPrimaryInspectorData) &&  isset($taskPrimaryInspectorData["id"]) && $taskPrimaryInspectorData["id"]!="")
                    {
                        $taskAlreadyAssignedInspectors= $this->User_model->getTaskAlreadyAssignedInspectors($taskID, $inspectorsList);
                        $inspectorsToRemove = array();
                        if(is_array($taskAlreadyAssignedInspectors) &&  count($taskAlreadyAssignedInspectors) >0)
                        {
                            foreach ($taskAlreadyAssignedInspectors as $removedInspector)
                            {
                                $inspectorNotesData = $this->Sql_model->get_table_colums("inspection_notes", "id", " WHERE taskID=".$taskID." AND inspectorID=".$removedInspector["inspectorID"]."", true);
                                if(isset($inspectorNotesData) && is_array($inspectorNotesData) && count($inspectorNotesData) >0 && isset($inspectorNotesData["id"]) && $inspectorNotesData["id"]!="")
                                {
                                    $alreadySubmittedTasksInspectorIDs[]=$removedInspector["inspectorID"];
                                    $alreadySubmittedTaskFlag= true;
                                }else{
                                    $inspectorsToRemove[] = $removedInspector["inspectorID"];
                                }
                            }
                            
                            
                        }
                        
                        if(!$alreadySubmittedTaskFlag)
                        {
                            
                            if(isset($inspectorsToRemove) && is_array($inspectorsToRemove)  && count($inspectorsToRemove) >0)
                            {
                                foreach ($inspectorsToRemove as $removeInspectorID)
                                {
                                    $this->Sql_model->deleteRecord("task_inspectors", array("taskID"=>$taskID, "inspectorID"=>$removeInspectorID));
                                }
                            }
                            
                            if(isset($inspectorsList) && $inspectorsList!="")
                            {
                                $addRemoveInspectorsList = explode(",", $inspectorsList);
                                if(is_array($addRemoveInspectorsList) && count($addRemoveInspectorsList) >0)
                                {
                                    foreach ($addRemoveInspectorsList as $addRemoveInspectorID)
                                    {
                                        if($addRemoveInspectorID!=$inspectorID)
                                        {
                                            
                                            $taskInspectorData = $this->Sql_model->get_table_colums("task_inspectors", "id", " WHERE taskID=".$taskID." AND inspectorID=".$addRemoveInspectorID."", true);
                                            
                                            if(!is_array($taskInspectorData) && !isset($taskInspectorData["id"]))
                                            {
                                                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$taskID, "inspectorID"=>$addRemoveInspectorID));
                                                
                                            }
                                        }
                                        
                                    }
                                }
                                
                            }
                            
                            
                            
                            $taskInspectorCount = $this->Sql_model->countRecord("task_inspectors", "id", " WHERE taskID=".$taskID." AND inspectorID!=".$inspectorID."");
                            if($taskInspectorCount==0)
                            {
                                $this->Sql_model->updateRecord("tasks", array("inspection_type"=>"single-task", "waiting_for_audit"=>0), array("id"=>$taskID));
                            }
                            
                            //$primaryInspectorNotes = $this->Sql_model->get_table_colums("inspection_notes", "id", " WHERE taskID=".$taskID." AND inspectorID=".$inspectorID."", true);
                            
                            $totalTaskInspectors =  $this->Sql_model->countRecord('task_inspectors', 'id', " WHERE taskID =".$taskID."");
                            $totalDoneInspectors =  $this->Sql_model->countRecord('inspection_notes', 'id', " WHERE taskID =".$taskID."");
                            
                            if($totalTaskInspectors ==$totalDoneInspectors)
                            {
                                $task_fields =  array("task_status"=>"completed");
                                /*
                                 * check if task have violations then submit to VMS
                                 * */
                                
                                $taskCompanyData =$this->User_model->getCompanyDataByTaskID($taskID);
                                if(is_array($taskCompanyData) && count($taskCompanyData) >0)
                                {
                                    
                                    if($taskCompanyData["sync_with_vms"]==1)
                                    {
                                        
                                        /*
                                         * 2017-02-06
                                         * update HH Inspection Status in Epermit System
                                         * */
                                        
                                        
                                        $hh_packageTask = $this->Sql_model->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=".$taskID."", true);
                                        if(is_array($hh_packageTask) && count($hh_packageTask) > 0 && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"]!="")
                                        {
                                            $this->Epermit_model->UpdateHHUnitInspection($taskID);
                                        }
                                        
                                        /*
                                         * 2023-10-09
                                         * update for Timeshare Task
                                         * */
                                        
                                        $timeshareTask = $this->Admin_model->getDetailsIfTaskIsTimeshareTask($taskID);
                                        
                                        if(is_array($timeshareTask) && isset($timeshareTask["permit_ID"])
                                            &&  $timeshareTask["permit_ID"]!= "" && isset($timeshareTask["list_title"])
                                            && strtolower($timeshareTask["list_title"]) == "timeshare")
                                        {
                                            $this->Epermit_model->UpdateTimeshareUnitInspection($taskID);
                                        }
                                        
                                        $hhClassificationUnit =  $this->Sql_model->get_table_colums("tasks", "id, complaintId, record_id, record_type", " WHERE id = ".$taskID."", true);
                                        if(isset($hhClassificationUnit["record_id"]) && $hhClassificationUnit["record_id"]!= "" && is_numeric($hhClassificationUnit["record_id"]) && $hhClassificationUnit["record_id"] > 0)
                                        {
                                            $inspector_comments = "";
                                            if($hhClassificationUnit["record_type"] ==  "classification_unit")
                                            {
                                                //$this->Epermit_model->UpdateHHClassificationUnit($taskID, $inspectorID, $inspector_comments);
                                            }else{
                                                // $this->Epermit_model->HHChangeOperatorReg($taskID, $inspectorID, $inspector_comments);
                                            }
                                        }
                                        
                                        
                                        
                                        /**.......*/
                                        
                                        $expectedViolations = $this->User_model->getTaskViolationHistory($taskID);
                                        
                                        if(is_array($expectedViolations) && count($expectedViolations)>0)
                                        {
                                            $taskData = $this->User_model->getTaskDetailByID($taskID);
                                            $inspectorData = $this->Sql_model->get_table_colums("inspectors", " employee_id , first_name", " WHERE id = ".$inspectorID."", true);
                                            
                                            
                                            //commit vms untill vms add new add inspection functionality
                                            $activityCode = 5510002;
                                            $activityName = "Guest House";
                                            $activityNameArb = "نزَل";
                                            
                                            if(isset($taskData["activity_codes"][0]["activity_code"]))
                                            {
                                                $activityCode = $taskData["activity_codes"][0]["activity_code"];
                                                $activityName = $taskData["activity_codes"][0]["activity_name"];
                                                $activityNameArb = $taskData["activity_codes"][0]["activity_name_arabic"];
                                            }
                                            
                                            $vmsFields = array("InspectionRefNumber"=>$taskID,  "LicenseNumber"=>$taskData["license_info"],  "EmployeeID"=>$inspectorData["employee_id"], "InspectionTypeID"=>$taskData["ins_type_id"], "InspectorName"=>$inspectorData["first_name"], "EstablishmentName"=>$taskData["company_name"],
                                                "EstablishmentName_Arb"=>$taskData["company_name_arabic"],"ActivityCode"=>$activityCode, "Activity"=>$activityName,
                                                "Activity_Arb"=>$activityNameArb, "InspectionDate"=>date("Y-m-d H:i:s", time()), "alternativeNumber"=>"", "vioaltionData"=>$expectedViolations, "Comment"=>$taskData["externalNotes"]);
                                            
                                            /*
                                             * 2017-12-19
                                             * Change to send multiple inspection to vms for co-inspection
                                             * */
                                            $vmsResponse = array();
                                            $inspectionData = $this->Sql_model->get_table_colums('tasks', '*', ' WHERE id='.$taskID.'', true);
                                            
                                            
                                            // $vmsResponse = $this->Vms_model->InsertInspectionDetails($vmsFields) ;
                                            
                                            
                                            $vmsResponse = array();
                                            
                                            if($syncVMSFlag == true)
                                            {
                                                if($inspectionData["inspection_type"] == "co-inspection") {
                                                    $vmsResponse = $this->Vms_model->InsertCoInspectionDetails($vmsFields) ;
                                                }else{
                                                    $vmsResponse = $this->Vms_model->InsertInspectionDetails($vmsFields) ;
                                                }
                                            }
                                            
                                            
                                            if(isset($vmsResponse["response"]) && $vmsResponse["response"] == "success")
                                            {
                                                if($inspectionData["inspection_type"] != "co-inspection") {
                                                    $task_fields["establishment_violation_id"] = $vmsResponse["EstablishmentViolationId"];
                                                }
                                                
                                                $expectedViolations["EstablishmentViolationId"] = $vmsResponse["EstablishmentViolationId"];
                                                $expectedViolations["TotalAmount"] = $vmsResponse["TotalAmount"];
                                                $expectedViolations["Violations"] = $vmsResponse["Violations"];
                                                $expectedViolations["referenceID"] = $taskID;
                                                $expectedViolations["InspectionType"] = $inspectionData["inspection_type"];
                                                
                                                //save total amount coming from VMS
                                                $task_fields["TotalAmount"] = $vmsResponse["TotalAmount"];
                                                
                                            }
                                            else if(isset($vmsResponse["error_no"]))
                                            {
                                                if($inspectionData["inspection_type"] != "co-inspection") {
                                                    $task_fields["error_code"] = $vmsResponse["error_no"];
                                                    $task_fields["error_description"] = $vmsResponse["description"];
                                                }
                                                
                                            }
                                            /*
                                             * send email to establishment and upload files if any to VMS
                                             * */
                                            
                                            $designationEng = array("1"=>"Manager", "2"=>"Owner", "3"=>"PRO", "4"=>"Secretary", "5"=>"Others");
                                            $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");
                                            
                                            
                                            $email = "";
                                            // $company_data  = $this->Sql_model->get_table_colums("companies", " id, pro_email,email_address, company_name, company_name_arabic,	license_info,address, phone_no  ", " WHERE id = ".$company_id."", true);
                                            
                                            if($taskCompanyData["pro_email"]!=""){
                                                $email = $taskCompanyData["pro_email"];
                                            }
                                            else if($taskCompanyData["email_address"]!=""){
                                                $email = $taskCompanyData["email_address"];
                                            }
                                            
                                            
                                            
                                            $resultTDAmount = array();
                                            
                                            if(isset($expectedViolations['Violations'])) {
                                                
                                                if(isset($expectedViolations['Violations']['Violation']->OriginalAmount))
                                                {
                                                    $OriginalAmount = floatval((string)$expectedViolations['Violations']['Violation']->OriginalAmount);
                                                    $resultTDAmount[(string)$expectedViolations['Violations']['Violation']->ViolationId] = ($OriginalAmount >0 )?$OriginalAmount:0;
                                                }else{
                                                    
                                                    foreach ($expectedViolations['Violations']['Violation'] as $key => $violation) {
                                                        
                                                        $OriginalAmount = floatval((string)$violation->OriginalAmount);
                                                        $OffenceCode = floatval((string)$violation->OffenceCode);
                                                        $resultTDAmount[(string)$violation->ViolationId] = ($OriginalAmount >0 )?$OriginalAmount:0;
                                                        $violationHistioryData = $this->User_model->getViolationHistoryIDByTaskAndVioaltionID(array("taskID"=>$taskID, "OffenceCode"=>$OffenceCode));
                                                        
                                                        if(is_array($violationHistioryData) && isset($violationHistioryData["id"]) && $violationHistioryData["id"]!="")
                                                        {
                                                            $this->Sql_model->updateRecord("violation_history", array("violationAmount"=>$OriginalAmount), array("id"=>$violationHistioryData["id"]));
                                                        }
                                                    }
                                                }
                                            }
                                            $this->_data["OriginalAmount"] = $resultTDAmount;
                                            $this->_data["TotalAmount"] = (isset($expectedViolations['TotalAmount']))?floatval($expectedViolations['TotalAmount']):0;
                                            
                                            
                                            
                                            $Violations_data = $this->User_model->getTaskViolationHistory($taskID);
                                            
                                            $this->_data["company_data"] = $taskCompanyData;
                                            $this->_data["inspector_data"] = $this->Sql_model->get_table_colums("inspectors", " id, first_name", " WHERE id = ".$inspectorID."", true);
                                            $this->_data["expected_violations"] = $Violations_data;
                                            $this->_data["site_url"] = SITE_URL;
                                            $this->_data["contact_provider_name"] = $taskCompanyData["contact_provider_name"];
                                            $this->_data["contact_provider_designation"] = $designationArb[$taskCompanyData["contact_provided_by"]];
                                            $this->_data["contact_no"] = $taskCompanyData["pro_contact_no"];
                                            $this->_data["externalNotes"] = $taskData["externalNotes"];
                                            $this->_data["hh_unit_permits"] =  array();
                                            $selected_page = "inspection_email_template";
                                            
                                            $hh_packageTask = $this->Sql_model->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=".$taskID."", true);
                                            if(is_array($hh_packageTask) && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"]!="")
                                            {
                                                $this->_data["hh_unit_permits"] =  $this->User_model->getHHViolationAndPermitsByPackageID($hh_packageTask["packageID"], $taskID);
                                                $selected_page = "hh_inspection_email_template";
                                            }
                                            
                                            $this->load->library('email');
                                            
                                            $taskEmailTime = $this->Sql_model->get_table_colums("tasks", "completed_date", " WHERE id=".$taskID."", true);
                                            $this->_data["emailDateTime"] = time();
                                            
                                            if(isset($taskEmailTime["completed_date"]) && $taskEmailTime["completed_date"]!=""){
                                                $this->_data["emailDateTime"]  = $taskEmailTime["completed_date"];
                                            }
                                            
                                            
                                            $this->_data["taskID"] = $taskID;
                                            $subject = "Violation report - Dubai Tourism -  تقرير مخالفة- دائرة السياحة والتسويق التجاري";
                                            $message =$this->load->view($selected_page,$this->_data,TRUE);
                                            
                                            
                                            file_put_contents(FILE_SERVER_PATH.$taskID.".html", $message);
                                            if(isset($email) && $email!="")
                                            {
                                                
                                                /* if(isset($extraEmails) && $extraEmails!=""){
                                                 $email.= ",".$extraEmails;
                                                 }*/
                                                
                                                $result = $this->email
                                                ->from(FROM_EMAIL)
                                                ->to($email)
                                                ->subject($subject)
                                                ->message($message)
                                                ->send();
                                                
                                                if($result){
                                                    $this->Sql_model->insertRecord("sent_emails_record", array("taskID"=>$taskID, "emailStatus"=>1));
                                                }else{
                                                    $this->Sql_model->insertRecord("sent_emails_record", array("taskID"=>$taskID, "emailStatus"=>0));
                                                }
                                                
                                                
                                                /*   if(isset($extraEmails) && $extraEmails!="" && isset($company["id"]) && $company["id"]!=""){
                                                 $this->Sql_model->updateRecord("companies", array("extra_email"=>$extraEmails), array("id"=>$company["id"]));
                                                 }*/
                                                
                                                
                                            }
                                            
                                            
                                            $this->Vms_model->UploadDocumentRec($expectedViolations);
                                            
                                            /*
                                             * file section end
                                             * */
                                            
                                            
                                        }
                                    }
                                    
                                }
                                
                                $this->Sql_model->updateRecord("tasks", $task_fields, array("id"=>$taskID));
                                
                            }
                            
                            
                            $this->_data['response'] = "success";
                            //$this->_data['alreadyAddedInspectorIDs'] = (isset($alreadyAddedInspectorIDs) && is_array($alreadyAddedInspectorIDs) && count($alreadyAddedInspectorIDs) >0 )?implode(",", $alreadyAddedInspectorIDs):"";
                            
                            
                            
                        }else
                        {
                            $this->_data['response'] = "error";
                            $this->_data['error_code'] = "1005";
                            $this->_data['msg'] = "Already task submitted";
                            $this->_data['alreadySubmittedTasksInspectorIDs'] = (isset($alreadySubmittedTasksInspectorIDs) && is_array($alreadySubmittedTasksInspectorIDs) && count($alreadySubmittedTasksInspectorIDs) >0 )?implode(",", $alreadySubmittedTasksInspectorIDs):"";
                            
                        }
                        
                    }else
                    {
                        $this->_data['response'] = "error";
                        $this->_data['error_code'] = "1003";
                        $this->_data['msg'] = "This inspector is not task owner";
                    }
                    
                }
            }else
            {
                $this->_data['response'] = "error";
                $this->_data['error_code'] = "1001";
                $this->_data['msg'] = "No task found";
            }
            
        }else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        $this->output($this->_data);
    }
    
    function addRemoveTaskCoInspectors_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        $smsContactNumber =  "";
        
        if(isset($parm["inspectorID"]) && validateUuid($parm["inspectorID"]) && isset($parm["taskID"]) && is_numeric($parm["taskID"]) && (isset($parm["inspectorsList"])))
        {
            $syncVMSFlag = true;
            $inspectorID = (isset($parm["inspectorID"]) && $parm["inspectorID"]!="" && validateUuid($parm["inspectorID"]))?$this->getInspectorIdByUuid(trim($parm["inspectorID"])):"";
            $taskID = (isset($parm["taskID"]) && $parm["taskID"]!="")?trim($parm["taskID"]):"";
            $inspectorsListData = (isset($parm["inspectorsList"]) && $parm["inspectorsList"]!="")?trim($parm["inspectorsList"]):"";
            
            $inspectorsList = "";
            if($inspectorsListData!="")
            {
                $inspectors = explode(",", $inspectorsListData);
                if(is_array($inspectors) && count($inspectors) > 0)
                {
                    foreach ($inspectors as $inspector)
                    {
                        $inspectorNewId = $this->getInspectorIdByUuid($inspector);
                        $inspectorsList.= ($inspectorsList!="")? ",".$inspectorNewId: $inspectorNewId;
                    }
                }
            }
            
            //$removeInspectorIDs = (isset($_GET["removeInspectorIDs"]) && $_GET["removeInspectorIDs"]!="")?trim($this->input->get("removeInspectorIDs", true)):"";
            $alreadySubmittedTaskFlag= false;
            
            $alreadySubmittedTasksInspectorIDs = array();
            $alreadyAddedInspectorIDs = array();
            
            $taskData = $this->Sql_model->get_table_colums("tasks", "id,task_status, list_id", " WHERE id=".$taskID."", true);
            
            $checklistConfiguration =$this->Sql_model->get_table_colums('checklist_configurations', '*', ' WHERE checklist_id=' . $taskData["list_id"] . '', true);
            
            if(isset($checklistConfiguration["push_violation"]) && $checklistConfiguration["push_violation"] == 0)
            {
                $syncVMSFlag = false;
            }
            
            
            if(is_array($taskData) && count($taskData) >0 && isset($taskData["task_status"]))
            {
                if(strtolower($taskData["task_status"])=="completed")
                {
                    $this->_data['response'] = "error";
                    $this->_data['error_code'] = "1002";
                    $this->_data['msg'] = "Task already completed";
                    
                }else if(strtolower($taskData["task_status"])=="unfinished")
                {
                    $this->_data['response'] = "error";
                    $this->_data['error_code'] = "1006";
                    $this->_data['msg'] = "Task already closed";
                }else{
                    
                    $taskPrimaryInspectorData  = $this->Sql_model->get_table_colums("task_inspectors", "id", " WHERE taskID=".$taskID." AND inspectorID=".$inspectorID." AND owner=1", true);
                    
                    if(isset($taskPrimaryInspectorData) && is_array($taskPrimaryInspectorData) &&  isset($taskPrimaryInspectorData["id"]) && $taskPrimaryInspectorData["id"]!="")
                    {
                        $taskAlreadyAssignedInspectors= $this->User_model->getTaskAlreadyAssignedInspectors($taskID, $inspectorsList);
                        $inspectorsToRemove = array();
                        if(is_array($taskAlreadyAssignedInspectors) &&  count($taskAlreadyAssignedInspectors) >0)
                        {
                            foreach ($taskAlreadyAssignedInspectors as $removedInspector)
                            {
                                $inspectorNotesData = $this->Sql_model->get_table_colums("inspection_notes", "id", " WHERE taskID=".$taskID." AND inspectorID=".$removedInspector["inspectorID"]."", true);
                                if(isset($inspectorNotesData) && is_array($inspectorNotesData) && count($inspectorNotesData) >0 && isset($inspectorNotesData["id"]) && $inspectorNotesData["id"]!="")
                                {
                                    $alreadySubmittedTasksInspectorIDs[]=$removedInspector["inspectorID"];
                                    $alreadySubmittedTaskFlag= true;
                                }else{
                                    $inspectorsToRemove[] = $removedInspector["inspectorID"];
                                }
                            }
                            
                            
                        }
                        
                        if(!$alreadySubmittedTaskFlag)
                        {
                            
                            if(isset($inspectorsToRemove) && is_array($inspectorsToRemove)  && count($inspectorsToRemove) >0)
                            {
                                foreach ($inspectorsToRemove as $removeInspectorID)
                                {
                                    $this->Sql_model->deleteRecord("task_inspectors", array("taskID"=>$taskID, "inspectorID"=>$removeInspectorID));
                                }
                            }
                            
                            if(isset($inspectorsList) && $inspectorsList!="")
                            {
                                $addRemoveInspectorsList = explode(",", $inspectorsList);
                                if(is_array($addRemoveInspectorsList) && count($addRemoveInspectorsList) >0)
                                {
                                    foreach ($addRemoveInspectorsList as $addRemoveInspectorID)
                                    {
                                        if($addRemoveInspectorID!=$inspectorID)
                                        {
                                            
                                            $taskInspectorData = $this->Sql_model->get_table_colums("task_inspectors", "id", " WHERE taskID=".$taskID." AND inspectorID=".$addRemoveInspectorID."", true);
                                            
                                            if(!is_array($taskInspectorData) && !isset($taskInspectorData["id"]))
                                            {
                                                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$taskID, "inspectorID"=>$addRemoveInspectorID));
                                                
                                            }
                                        }
                                        
                                    }
                                }
                                
                            }
                            
                            $taskInspectorCount = $this->Sql_model->countRecord("task_inspectors", "id", " WHERE taskID=".$taskID." AND inspectorID!=".$inspectorID."");
                            if($taskInspectorCount==0)
                            {
                                $this->Sql_model->updateRecord("tasks", array("inspection_type"=>"single-task", "waiting_for_audit"=>0), array("id"=>$taskID));
                            }
                            
                            //$primaryInspectorNotes = $this->Sql_model->get_table_colums("inspection_notes", "id", " WHERE taskID=".$taskID." AND inspectorID=".$inspectorID."", true);
                            
                            $totalTaskInspectors =  $this->Sql_model->countRecord('task_inspectors', 'id', " WHERE taskID =".$taskID."");
                            $totalDoneInspectors =  $this->Sql_model->countRecord('inspection_notes', 'id', " WHERE taskID =".$taskID."");
                            
                            if($totalTaskInspectors ==$totalDoneInspectors)
                            {
                                $task_fields =  array("task_status"=>"completed");
                                /*
                                 * check if task have violations then submit to VMS
                                 * */
                                
                                $taskCompanyData =$this->User_model->getCompanyDataByTaskID($taskID);
                                if(is_array($taskCompanyData) && count($taskCompanyData) >0)
                                {
                                    
                                    if($taskCompanyData["sync_with_vms"]==1)
                                    {
                                        
                                        /*
                                         * 2017-02-06
                                         * update HH Inspection Status in Epermit System
                                         * */
                                        
                                        
                                        $hh_packageTask = $this->Sql_model->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=".$taskID."", true);
                                        if(is_array($hh_packageTask) && count($hh_packageTask) > 0 && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"]!="")
                                        {
                                            $this->Epermit_model->UpdateHHUnitInspection($taskID);
                                        }
                                        
                                        /*
                                         * 2023-10-09
                                         * update for Timeshare Task
                                         * */
                                        
                                        $timeshareTask = $this->Admin_model->getDetailsIfTaskIsTimeshareTask($taskID);
                                        
                                        if(is_array($timeshareTask) && isset($timeshareTask["permit_ID"])
                                            &&  $timeshareTask["permit_ID"]!= "" && isset($timeshareTask["list_title"])
                                            && strtolower($timeshareTask["list_title"]) == "timeshare")
                                        {
                                            $this->Epermit_model->UpdateTimeshareUnitInspection($taskID);
                                        }
                                        
                                        $hhClassificationUnit =  $this->Sql_model->get_table_colums("tasks", "id, complaintId, record_id, record_type", " WHERE id = ".$taskID."", true);
                                        if(isset($hhClassificationUnit["record_id"]) && $hhClassificationUnit["record_id"]!= "" && is_numeric($hhClassificationUnit["record_id"]) && $hhClassificationUnit["record_id"] > 0)
                                        {
                                            $inspector_comments = "";
                                            
                                            if($hhClassificationUnit["record_type"] ==  "classification_unit")
                                            {
                                                // $this->Epermit_model->UpdateHHClassificationUnit($taskID, $inspectorID, $inspector_comments);
                                            }else{
                                                //  $this->Epermit_model->HHChangeOperatorReg($taskID, $inspectorID, $inspector_comments);
                                            }
                                        }
                                        
                                        /**.......*/
                                        
                                        $expectedViolations = $this->User_model->getTaskViolationHistory($taskID);
                                        
                                        if(is_array($expectedViolations) && count($expectedViolations)>0)
                                        {
                                            $taskData = $this->User_model->getTaskDetailByID($taskID);
                                            
                                            //$smsContactNumber
                                            if (isset($taskData["pro_contact_no"]) && $taskData["pro_contact_no"]!= "")
                                            {
                                                $smsContactNumber = $taskData["pro_contact_no"];
                                            }
                                            
                                            $inspectorData = $this->Sql_model->get_table_colums("inspectors", " employee_id , first_name", " WHERE id = ".$inspectorID."", true);
                                            
                                            
                                            //commit vms untill vms add new add inspection functionality
                                            $activityCode = 5510002;
                                            $activityName = "Guest House";
                                            $activityNameArb = "نزَل";
                                            
                                            if(isset($taskData["activity_codes"][0]["activity_code"]))
                                            {
                                                $activityCode = $taskData["activity_codes"][0]["activity_code"];
                                                $activityName = $taskData["activity_codes"][0]["activity_name"];
                                                $activityNameArb = $taskData["activity_codes"][0]["activity_name_arabic"];
                                            }
                                            
                                            $vmsFields = array("InspectionRefNumber"=>$taskID,  "LicenseNumber"=>$taskData["license_info"],  "EmployeeID"=>$inspectorData["employee_id"], "InspectionTypeID"=>$taskData["ins_type_id"], "InspectorName"=>$inspectorData["first_name"], "EstablishmentName"=>$taskData["company_name"],
                                                "EstablishmentName_Arb"=>$taskData["company_name_arabic"],"ActivityCode"=>$activityCode, "Activity"=>$activityName,
                                                "Activity_Arb"=>$activityNameArb, "InspectionDate"=>date("Y-m-d H:i:s", time()), "alternativeNumber"=>"", "vioaltionData"=>$expectedViolations, "Comment"=>$taskData["externalNotes"]);
                                            
                                            /*
                                             * 2017-12-19
                                             * Change to send multiple inspection to vms for co-inspection
                                             * */
                                            $vmsResponse = array();
                                            $inspectionData = $this->Sql_model->get_table_colums('tasks', '*', ' WHERE id='.$taskID.'', true);
                                            
                                            
                                            // $vmsResponse = $this->Vms_model->InsertInspectionDetails($vmsFields) ;
                                            
                                            
                                            
                                            if($syncVMSFlag == true)
                                            {
                                                if($inspectionData["inspection_type"] == "co-inspection") {
                                                    $vmsResponse = $this->Vms_model->InsertCoInspectionDetails($vmsFields) ;
                                                }else{
                                                    $vmsResponse = $this->Vms_model->InsertInspectionDetails($vmsFields) ;
                                                }
                                                
                                            }
                                            
                                            if(isset($vmsResponse["response"]) && $vmsResponse["response"] == "success")
                                            {
                                                if($inspectionData["inspection_type"] != "co-inspection") {
                                                    $task_fields["establishment_violation_id"] = $vmsResponse["EstablishmentViolationId"];
                                                }
                                                
                                                $expectedViolations["EstablishmentViolationId"] = $vmsResponse["EstablishmentViolationId"];
                                                $expectedViolations["TotalAmount"] = $vmsResponse["TotalAmount"];
                                                $expectedViolations["Violations"] = $vmsResponse["Violations"];
                                                $expectedViolations["referenceID"] = $taskID;
                                                $expectedViolations["InspectionType"] = $inspectionData["inspection_type"];
                                                
                                                //save total amount coming from VMS
                                                $task_fields["TotalAmount"] = $vmsResponse["TotalAmount"];
                                                
                                            }
                                            else if(isset($vmsResponse["error_no"]))
                                            {
                                                if($inspectionData["inspection_type"] != "co-inspection") {
                                                    $task_fields["error_code"] = $vmsResponse["error_no"];
                                                    $task_fields["error_description"] = $vmsResponse["description"];
                                                }
                                                
                                            }
                                            /*
                                             * send email to establishment and upload files if any to VMS
                                             * */
                                            
                                            $designationEng = array("1"=>"Manager", "2"=>"Owner", "3"=>"PRO", "4"=>"Secretary", "5"=>"Others");
                                            $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");
                                            
                                            
                                            $email = "";
                                            // $company_data  = $this->Sql_model->get_table_colums("companies", " id, pro_email,email_address, company_name, company_name_arabic,	license_info,address, phone_no  ", " WHERE id = ".$company_id."", true);
                                            
                                            if($taskCompanyData["pro_email"]!=""){
                                                $email = $taskCompanyData["pro_email"];
                                            }
                                            else if($taskCompanyData["email_address"]!=""){
                                                $email = $taskCompanyData["email_address"];
                                            }
                                            
                                            
                                            
                                            $resultTDAmount = array();
                                            
                                            if(isset($expectedViolations['Violations'])) {
                                                
                                                if(isset($expectedViolations['Violations']['Violation']->OriginalAmount))
                                                {
                                                    $OriginalAmount = floatval((string)$expectedViolations['Violations']['Violation']->OriginalAmount);
                                                    $resultTDAmount[(string)$expectedViolations['Violations']['Violation']->ViolationId] = ($OriginalAmount >0 )?$OriginalAmount:0;
                                                }else{
                                                    
                                                    foreach ($expectedViolations['Violations']['Violation'] as $key => $violation) {
                                                        
                                                        $OriginalAmount = floatval((string)$violation->OriginalAmount);
                                                        $OffenceCode = floatval((string)$violation->OffenceCode);
                                                        $resultTDAmount[(string)$violation->ViolationId] = ($OriginalAmount >0 )?$OriginalAmount:0;
                                                        $violationHistioryData = $this->User_model->getViolationHistoryIDByTaskAndVioaltionID(array("taskID"=>$taskID, "OffenceCode"=>$OffenceCode));
                                                        
                                                        if(is_array($violationHistioryData) && isset($violationHistioryData["id"]) && $violationHistioryData["id"]!="")
                                                        {
                                                            $this->Sql_model->updateRecord("violation_history", array("violationAmount"=>$OriginalAmount), array("id"=>$violationHistioryData["id"]));
                                                        }
                                                    }
                                                }
                                            }
                                            $this->_data["OriginalAmount"] = $resultTDAmount;
                                            $this->_data["TotalAmount"] = (isset($expectedViolations['TotalAmount']))?floatval($expectedViolations['TotalAmount']):0;
                                            
                                            
                                            
                                            $Violations_data = $this->User_model->getTaskViolationHistory($taskID);
                                            
                                            $this->_data["company_data"] = $taskCompanyData;
                                            $this->_data["inspector_data"] = $this->Sql_model->get_table_colums("inspectors", " id, first_name", " WHERE id = ".$inspectorID."", true);
                                            $this->_data["expected_violations"] = $Violations_data;
                                            $this->_data["site_url"] = SITE_URL;
                                            $this->_data["contact_provider_name"] = $taskCompanyData["contact_provider_name"];
                                            $this->_data["contact_provider_designation"] = $designationArb[$taskCompanyData["contact_provided_by"]];
                                            $this->_data["contact_no"] = $taskCompanyData["pro_contact_no"];
                                            $this->_data["externalNotes"] = $taskData["externalNotes"];
                                            $this->_data["hh_unit_permits"] =  array();
                                            $selected_page = "inspection_email_template";
                                            
                                            $hh_packageTask = $this->Sql_model->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=".$taskID."", true);
                                            if(is_array($hh_packageTask) && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"]!="")
                                            {
                                                $this->_data["hh_unit_permits"] =  $this->User_model->getHHViolationAndPermitsByPackageID($hh_packageTask["packageID"], $taskID);
                                                $selected_page = "hh_inspection_email_template";
                                            }
                                            
                                            $this->load->library('email');
                                            
                                            $taskEmailTime = $this->Sql_model->get_table_colums("tasks", "completed_date", " WHERE id=".$taskID."", true);
                                            $this->_data["emailDateTime"] = time();
                                            
                                            if(isset($taskEmailTime["completed_date"]) && $taskEmailTime["completed_date"]!=""){
                                                $this->_data["emailDateTime"]  = $taskEmailTime["completed_date"];
                                            }
                                            
                                            
                                            $this->_data["taskID"] = $taskID;
                                            $subject = "Violation report - Dubai Tourism -  تقرير مخالفة- دائرة السياحة والتسويق التجاري";
                                            $message =$this->load->view($selected_page,$this->_data,TRUE);
                                            
                                            
                                            file_put_contents(FILE_SERVER_PATH.$taskID.".html", $message);
                                            if(isset($email) && $email!="")
                                            {
                                                
                                                /* if(isset($extraEmails) && $extraEmails!=""){
                                                 $email.= ",".$extraEmails;
                                                 }*/
                                                
                                                $result = $this->email
                                                ->from(FROM_EMAIL)
                                                ->to($email)
                                                ->subject($subject)
                                                ->message($message)
                                                ->send();
                                                
                                                if($result){
                                                    $this->Sql_model->insertRecord("sent_emails_record", array("taskID"=>$taskID, "emailStatus"=>1));
                                                }else{
                                                    $this->Sql_model->insertRecord("sent_emails_record", array("taskID"=>$taskID, "emailStatus"=>0));
                                                }
                                                
                                                
                                                /*   if(isset($extraEmails) && $extraEmails!="" && isset($company["id"]) && $company["id"]!=""){
                                                 $this->Sql_model->updateRecord("companies", array("extra_email"=>$extraEmails), array("id"=>$company["id"]));
                                                 }*/
                                                
                                                
                                            }
                                            
                                            if( $smsContactNumber!= "" )
                                            {
                                                if(SMS_STATUS == "active")
                                                {
                                                    $estSms  = $this->Sql_model->get_table_colums("general_setting", "setting_value", " WHERE setting_key='EST_SMS'", true);
                                                    $message  = (isset($estSms["setting_value"]) && $estSms["setting_value"]!="")?$estSms["setting_value"]:"";
                                                    
                                                    if($message!="")
                                                    {
                                                        $smsLicense = (isset($taskCompanyData["license_info"]) && $taskCompanyData["license_info"]!= "")? $taskCompanyData["license_info"]: "None";
                                                        $message =  str_replace("##LicenseNumber##", $smsLicense,$message );
                                                        $message =  str_replace("##ReferenceNumber##", $taskID,$message );
                                                        
                                                        $this->Freezone_model->sendSms($smsContactNumber, $message);
                                                    }
                                                }
                                            }
                                            
                                            
                                            
                                            
                                            $this->Vms_model->UploadDocumentRec($expectedViolations);
                                            
                                            /*
                                             * file section end
                                             * */
                                            
                                            
                                        }
                                    }
                                    
                                }
                                
                                $this->Sql_model->updateRecord("tasks", $task_fields, array("id"=>$taskID));
                                
                            }
                            
                            
                            $this->_data['response'] = "success";
                            //$this->_data['alreadyAddedInspectorIDs'] = (isset($alreadyAddedInspectorIDs) && is_array($alreadyAddedInspectorIDs) && count($alreadyAddedInspectorIDs) >0 )?implode(",", $alreadyAddedInspectorIDs):"";
                            
                            
                            
                        }else
                        {
                            $this->_data['response'] = "error";
                            $this->_data['error_code'] = "1005";
                            $this->_data['msg'] = "Already task submitted";
                            $this->_data['alreadySubmittedTasksInspectorIDs'] = (isset($alreadySubmittedTasksInspectorIDs) && is_array($alreadySubmittedTasksInspectorIDs) && count($alreadySubmittedTasksInspectorIDs) >0 )?implode(",", $alreadySubmittedTasksInspectorIDs):"";
                            
                        }
                        
                    }else
                    {
                        $this->_data['response'] = "error";
                        $this->_data['error_code'] = "1003";
                        $this->_data['msg'] = "This inspector is not task owner";
                    }
                    
                }
            }else
            {
                $this->_data['response'] = "error";
                $this->_data['error_code'] = "1001";
                $this->_data['msg'] = "No task found";
            }
            
        }else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        $this->output($this->_data);
    }
    
    
    /*
     * DST methods
     * */
    
    private  function assignDSTQuestionsToTaskByClassification($TaskID, $EstablishmentID, $listID="")
    {
        
        $dst_task_questions = array();
        // $ClassificationData = $this->Sql_model->get_table_colums('hotel_classifications', '*', ' WHERE establishmentID='.$EstablishmentID.'', true);
        
        $EstablishmentClassification = "";
        $ClassificationData = $this->Sql_model->get_table_colums('hotel_classifications', '*', ' WHERE establishmentID='.$EstablishmentID.'');
        $EstablishmentACList = $this->User_model->getEstablishmentACList($EstablishmentID);
        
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
                $DST_QuestionsList =  $this->User_model->getDST_QuestionsList();
                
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
                            $this->Sql_model->insertRecord("dst_task_questions", array("task_id"=>$TaskID, "question_id"=>$dst_question_id));
                        }
                    }
                    
                    
                    
                }
            }
            
            $this->Sql_model->updateRecord("tasks", array("selected_classification"=>$EstablishmentClassification), array("id"=>$TaskID));
            
            
        }
        else
        {
            if(isset($listID) && $listID!="")
            {
                $dstQuestionListing = $this->Sql_model->get_table_colums('questions', 'id', ' WHERE list_id='.$listID.'');
                if(isset($dstQuestionListing) && is_array($dstQuestionListing) && count($dstQuestionListing) > 0)
                {
                    foreach ($dstQuestionListing as $question)
                    {
                        $this->Sql_model->insertRecord("dst_task_questions", array("task_id"=>$TaskID, "question_id"=>$question["id"]));
                        
                    }
                }
            }
            
        }
        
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
    
    function getInspectionTypeList_get()
    {
        $data  = $this->Sql_model->get_table_colums("inspection_types", "id, ins_type_name, ins_type_name_arb");
        if(is_array($data) && count($data)>0)
        {
            $this->_data['response'] = "success";
            $this->_data['data'] =  $data;
        }
        else
        {
            $this->_data['response'] = "error";
        }
        $this->output($this->_data);
    }
    
    
    /*
     * sprint 37 - CR for adding HH inspection on app side
     *
     * 21-June-2022
     * */
    
    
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
    
    
    function createHHAdhocInspection_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if (
            isset($parm["companyId"]) &&
            is_numeric($parm["companyId"]) &&
            isset($parm["inspectorId"]) &&
            validateUuid($parm["inspectorId"]) &&
            isset($parm["permitNumber"])
            && $parm["permitNumber"]!="" &&
            isset($parm["classification"]) &&
            $parm["classification"]!="" &&
            isset($parm["unitType"]) &&
            $parm["unitType"]!=""
            
            
            ) {
                $companyId = $parm["companyId"];
                $inspectorId = $this->getInspectorIdByUuid($parm["inspectorId"]);
                $permitNumber =  $parm["permitNumber"];
                $classification =  $parm["classification"];
                $unitType =  $parm["unitType"];
                
                
                if($inspectorId > 0)
                {
                    
                    $categoryId = 0;
                    
                    //$permitData = $this->Epermit_model->getPermitDetailByID(array("PermitId"=> $permitNumber, ""));
                    
                    // $permitResponse = $this->Epermit_model->getPermitDetailByID(array("PermitId"=>$permitNumber));
                    
                    $inspectionTypeId = (isset($parm["inspection_type_id"]) && $parm["inspection_type_id"]!="")?$parm["inspection_type_id"]:2;
                    $subVenueArray = array();
                    
                    
                    $questionerList = $this->Sql_model->get_table_colums('questionnaire_list', '*');
                    
                    $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$companyId."", true);
                    
                    if(strtolower($classification)=="standard" && strtoupper($unitType)=="APARTMENT"){
                        //getChecklistId
                        $categoryId  =  $this->getChecklistId("شقق سياحة", $questionerList);
                        // $questionListData['id']= 25;
                    }else if(strtolower($classification)=="standard" && strtoupper($unitType)=="STUDIO"){
                        //getChecklistId
                        $categoryId  =  $this->getChecklistId("شقق سياحة", $questionerList);
                        // $questionListData['id']= 25;
                    }else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="APARTMENT"){
                        //getChecklistId
                        $categoryId  =  $this->getChecklistId("شقق فخمة", $questionerList);
                        // $questionListData['id']= 25;
                    } else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="STUDIO"){
                        //getChecklistId
                        $categoryId  =  $this->getChecklistId("شقق فخمة", $questionerList);
                        // $questionListData['id']= 25;
                    }else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="VILLA"){
                        //getChecklistId
                        $categoryId  =  $this->getChecklistId("فلل سياحة", $questionerList);
                        // $questionListData['id']= 25;
                    }else if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="VILLA"){
                        //getChecklistId
                        $categoryId  =  $this->getChecklistId("فلل فخمة", $questionerList);
                        // $questionListData['id']= 25;
                    }else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="FARM"){
                        //getChecklistId
                        $categoryId =  $this->getChecklistId("مزارع", $questionerList);
                        // $questionListData['id']= 25;
                    }
                        
                        
                        if(isset($companyData["id"]) && $companyData["id"]> 0 && $categoryId > 0)
                        {
                            $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                            
                            $taskFields = array('company_id'=>$companyId, 'list_id'=>$categoryId,
                                'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d H:i:s', time()), 'task_status'=>'started',
                            );
                            
                            if($inspectionTypeId > 0 )
                            {
                                $taskFields['inspection_type_id'] = $inspectionTypeId;
                            }else if(is_array($taskType) && isset($taskType['id'])){
                                $taskFields['inspection_type_id'] = $taskType['id'];
                            }
                            
                            if($inspectorId!=""){
                                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorId."", true);
                                
                                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                                    $taskFields["group_id"] = $inspectorGroupData["group_id"];
                                }
                            }
                            
                            $permitDataFromDB = $this->Sql_model->get_table_colums("e_permits", "id" , " WHERE permitID = '".$permitNumber."' AND establishmentID=".$companyId."", true);
                            
                            if(isset($permitDataFromDB) && isset($permitDataFromDB["id"]) && $permitDataFromDB["id"]!="")
                            {
                                $taskFields["permit_ID"] =$permitDataFromDB["id"];
                            }else
                            {
                                $permitStartDate = isset($parm["StartDate"])? date("Y-m-d", strtotime(str_replace('/', '-', $parm["StartDate"]))): date("Y-m-d", time()); //date("Y-m-d", strtotime(str_replace('/', '-', $permitResponse["StartDate"])));
                                $permitEndDate =  (isset($parm["EndDate"]) && $parm["EndDate"]!="" )? date("Y-m-d", strtotime(str_replace('/', '-', $parm["EndDate"]))): date("Y-m-d", time()); //date("Y-m-d", strtotime(str_replace('/', '-', $permitResponse["EndDate"])));
                                $permitType = (isset($parm["PermitCategory"]) && $parm["PermitCategory"]!="") ? $parm["PermitCategory"]:"";
                                $permitReportID = (isset($parm["ReportID"]) && $parm["ReportID"]!="") ? $parm["ReportID"]:"";
                                $subVenue = (isset($parm["SubVenue"]) && $parm["SubVenue"]!="") ? $parm["SubVenue"]:"";
                                
                                if(isset($companyId) && $companyId!="" && is_numeric($companyId) && $companyId > 0)
                                {
                                    $permitFields = array("establishmentID"=>$companyId, "permitID"=>$permitNumber, "reportID"=>$permitReportID, "permit_type"=>$permitType, "issue_date"=>$permitStartDate, "expire_date"=>$permitEndDate, "subVenue"=>$subVenue );
                                    $permitSystemID = $this->Sql_model->insertRecord("e_permits", $permitFields);
                                    $taskFields["permit_ID"] = $permitSystemID;
                                }
                                
                            }
                            
                            
                            $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                            if ($task_id) {
                                
                                
                                
                                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
                                
                                //$this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d h:i:s', time())), array('id' => $task_id));
                                $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                                
                                
                                $this->_data['response'] = "success";
                                $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                                
                                
                                
                                
                            } else {
                                $this->_data['response'] = "error";
                                $this->_data['msg'] = "Could not create task";
                            }
                            
                            
                            
                        }
                        else
                        {
                            $this->_data['response'] = "error";
                            $this->_data['msg'] = "No question list found";
                        }
                        
                        
                }else
                {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "Mandatory fields are missing";
                }
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            $this->output($this->_data);
            
    }
    
    function createHHAdhocCoInspection_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if (
            isset($parm["companyId"]) &&
            is_numeric($parm["companyId"]) &&
            isset($parm["inspectorId"]) &&
            isset($parm["permitNumber"])
            && $parm["permitNumber"]!="" &&
            isset($parm["classification"]) &&
            $parm["classification"]!="" &&
            isset($parm["unitType"]) &&
            $parm["unitType"]!=""
            
            
            ) {
                $companyId = $parm["companyId"];
                $inspectorIds = explode(",",$parm["inspectorId"]);
                $permitNumber =  $parm["permitNumber"];
                $classification =  $parm["classification"];
                $unitType =  $parm["unitType"];
                $ownerID = (isset($parm["ownerID"]) && $parm["ownerID"]!="")?$this->getInspectorIdByUuid($parm["ownerID"]):"";
                
                
                
                $categoryId = 0;
                
                //$permitData = $this->Epermit_model->getPermitDetailByID(array("PermitId"=> $permitNumber, ""));
                
                //  $permitResponse = $this->Epermit_model->getPermitDetailByID(array("PermitId"=>$permitNumber));
                
                
                
                
                
                $inspectionTypeId = (isset($parm["inspection_type_id"]) && $parm["inspection_type_id"]!="")?$parm["inspection_type_id"]:2;
                $subVenueArray = array();
                
                
                $questionerList = $this->Sql_model->get_table_colums('questionnaire_list', '*');
                
                $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$companyId."", true);
                
                
                if(strtolower($classification)=="standard" && strtoupper($unitType)=="APARTMENT"){
                    //getChecklistId
                    $categoryId  =  $this->getChecklistId("شقق سياحة", $questionerList);
                    // $questionListData['id']= 25;
                }
                else if(strtolower($classification)=="standard" && strtoupper($unitType)=="STUDIO"){
                    //getChecklistId
                    $categoryId  =  $this->getChecklistId("شقق سياحة", $questionerList);
                    // $questionListData['id']= 25;
                }else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="APARTMENT"){
                    //getChecklistId
                    $categoryId  =  $this->getChecklistId("شقق فخمة", $questionerList);
                    // $questionListData['id']= 25;
                }else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="STUDIO"){
                    //getChecklistId
                    $categoryId  =  $this->getChecklistId("شقق فخمة", $questionerList);
                    // $questionListData['id']= 25;
                }
                    else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="VILLA"){
                        //getChecklistId
                        $categoryId  =  $this->getChecklistId("فلل سياحة", $questionerList);
                        // $questionListData['id']= 25;
                    }else if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="VILLA"){
                        //getChecklistId
                        $categoryId  =  $this->getChecklistId("فلل فخمة", $questionerList);
                        // $questionListData['id']= 25;
                    }else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="FARM"){
                        //getChecklistId
                        $categoryId =  $this->getChecklistId("مزارع", $questionerList);
                        // $questionListData['id']= 25;
                    }
                        
                        if(isset($companyData["id"]) && $companyData["id"]> 0 && $categoryId > 0 )
                        {
                            $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                            
                            
                            $taskFields = array('company_id'=>$companyId, 'list_id'=>$categoryId,
                                'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d H:i:s', time()), 'task_status'=>'started', 'inspection_type'=>'co-inspection'
                            );
                            
                            
                            if($inspectionTypeId > 0 )
                            {
                                $taskFields['inspection_type_id'] = $inspectionTypeId;
                            }else if(is_array($taskType) && isset($taskType['id'])){
                                $taskFields['inspection_type_id'] = $taskType['id'];
                            }
                            
                            
                            if(isset($inspectorIds[0]) && $inspectorIds[0]!=""){
                                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$this->getInspectorIdByUuid($inspectorIds[0])."", true);
                                
                                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                                    $taskFields["group_id"] = $inspectorGroupData["group_id"];
                                }
                            }
                            
                            
                            $permitDataFromDB = $this->Sql_model->get_table_colums("e_permits", "id" , " WHERE permitID = '".$permitNumber."' AND establishmentID=".$companyId."", true);
                            
                            if(isset($permitDataFromDB) && isset($permitDataFromDB["id"]) && $permitDataFromDB["id"]!="")
                            {
                                $taskFields["permit_ID"] =$permitDataFromDB["id"];
                            }else
                            {
                                $permitStartDate = isset($parm["StartDate"])? date("Y-m-d", strtotime(str_replace('/', '-', $parm["StartDate"]))): date("Y-m-d", time()); //date("Y-m-d", strtotime(str_replace('/', '-', $permitResponse["StartDate"])));
                                $permitEndDate =  (isset($parm["EndDate"]) && $parm["EndDate"]!="" )? date("Y-m-d", strtotime(str_replace('/', '-', $parm["EndDate"]))): date("Y-m-d", time()); //date("Y-m-d", strtotime(str_replace('/', '-', $permitResponse["EndDate"])));
                                $permitType = (isset($parm["PermitCategory"]) && $parm["PermitCategory"]!="") ? $parm["PermitCategory"]:"";
                                $permitReportID = (isset($parm["ReportID"]) && $parm["ReportID"]!="") ? $parm["ReportID"]:"";
                                $subVenue = (isset($parm["SubVenue"]) && $parm["SubVenue"]!="") ? $parm["SubVenue"]:"";
                                
                                if(isset($companyId) && $companyId!="" && is_numeric($companyId) && $companyId > 0)
                                {
                                    $permitFields = array("establishmentID"=>$companyId, "permitID"=>$permitNumber, "reportID"=>$permitReportID, "permit_type"=>$permitType, "issue_date"=>$permitStartDate, "expire_date"=>$permitEndDate, "subVenue"=>$subVenue );
                                    $permitSystemID = $this->Sql_model->insertRecord("e_permits", $permitFields);
                                    $taskFields["permit_ID"] = $permitSystemID;
                                }
                                
                            }
                            
                            
                            $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                            if ($task_id) {
                                
                                
                                
                                // $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
                                
                                //$this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d h:i:s', time())), array('id' => $task_id));
                                
                                foreach($inspectorIds as $inspectorId){
                                    
                                    $insId =  $this->getInspectorIdByUuid($inspectorId);
                                    
                                    if($insId > 0)
                                    {
                                        $owner=0;
                                        if($ownerID==$insId){
                                            $owner = 1;
                                        }
                                        
                                        $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$insId, "owner"=>$owner));
                                    }
                                    
                                }
                                
                                if($ownerID > 0)
                                {
                                    $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $ownerID));
                                }
                                
                                
                                
                                $this->_data['response'] = "success";
                                $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                                
                                
                                
                                
                            } else {
                                $this->_data['response'] = "error";
                                $this->_data['msg'] = "Could not create task";
                            }
                            
                            
                            
                        }
                        else
                        {
                            $this->_data['response'] = "error";
                            $this->_data['msg'] = "No question list found";
                        }
                        
                        
                        
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            $this->output($this->_data);
            
    }
    
    function createUnLicensedEstablishmentHHTaskOld_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if (
            isset($parm["companyName"])
            &&  isset($parm["companyName_Arb"])
            && isset($parm["address"])
            && isset($parm["inspectorID"])
            && isset($parm["latitude"])
            && isset($parm["longitude"])
            && $parm["permitNumber"]!=""
            && isset($parm["classification"])
            && $parm["classification"]!=""
            && isset($parm["unitType"])
            && $parm["unitType"]!=""
            
            )
        {
            $companyName =$parm["companyName"];
            $companyName_Arb = $parm["companyName_Arb"];
            $address = $parm["address"];
            $inspectorId =  $this->getInspectorIdByUuid($parm["inspectorID"]); //explode(",",$parm["inspectorID"]);
            $classification =  $parm["classification"];
            $unitType =  $parm["unitType"] ;
            $permitNumber  =  $parm["permitNumber"];
            $categoryID =  0; //$this->input->get('categoryID', true);
            $latitude =$parm["latitude"];
            $longitude = $parm["longitude"];
            $ownerID = (isset($parm["ownerID"]) && $parm["ownerID"]!="" && validateUuid($parm["ownerID"]))? $this->getInspectorIdByUuid($parm["ownerID"]):"";
            
            // $inspectorID = $parm["inspectorID"];
            
            $fieldArray = array("company_name"=>$companyName, "company_name_arabic"=>$companyName_Arb, "address"=>$address, "latitude"=>$latitude, "longitude"=>$longitude, "sync_with_vms"=>0);
            $companyID = $this->Sql_model->insertRecord("companies", $fieldArray);
            if($companyID)
            {
                $questionerList = $this->Sql_model->get_table_colums('questionnaire_list', '*');
                
                if(strtolower($classification)=="standard" && strtoupper($unitType)=="APARTMENT"){
                    //getChecklistId
                    $categoryID  =  $this->getChecklistId("شقق سياحة", $questionerList);
                    // $questionListData['id']= 25;
                }
                else if(strtolower($classification)=="standard" && strtoupper($unitType)=="STUDIO"){
                    //getChecklistId
                    $categoryID  =  $this->getChecklistId("شقق سياحة", $questionerList);
                    // $questionListData['id']= 25;
                }else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="APARTMENT"){
                    //getChecklistId
                    $categoryID  =  $this->getChecklistId("شقق فخمة", $questionerList);
                    // $questionListData['id']= 25;
                }
                    else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="STUDIO"){
                        //getChecklistId
                        $categoryID  =  $this->getChecklistId("شقق فخمة", $questionerList);
                        // $questionListData['id']= 25;
                    }else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="VILLA"){
                        //getChecklistId
                        $categoryID  =  $this->getChecklistId("فلل سياحة", $questionerList);
                        // $questionListData['id']= 25;
                    }else if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="VILLA"){
                        //getChecklistId
                        $categoryID  =  $this->getChecklistId("فلل فخمة", $questionerList);
                        // $questionListData['id']= 25;
                    }else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="FARM"){
                        //getChecklistId
                        $categoryID =  $this->getChecklistId("مزارع", $questionerList);
                        // $questionListData['id']= 25;
                    }
                        
                        //$listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryID.'', true);
                        if($categoryID > 0)
                        {
                            
                            $inspection_type =  "single-task";
                            
                            
                            
                            $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                            $taskFields = array('company_id'=>$companyID, 'list_id'=>$categoryID,
                                'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()),
                                'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d h:i:s', time()), 'task_status'=>'started', 'inspection_type'=>$inspection_type );
                            
                            
                            if($inspectorId > 0){
                                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorId."", true);
                                
                                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                                    $taskFields["group_id"] = $inspectorGroupData["group_id"];
                                }
                            }
                            
                            if(is_array($taskType) && isset($taskType['id'])){
                                $taskFields['inspection_type_id'] = $taskType['id'];
                            }
                            
                            $permitDataFromDB = $this->Sql_model->get_table_colums("e_permits", "id" , " WHERE permitID = '".$permitNumber."' AND establishmentID=".$companyID."", true);
                            
                            if(isset($permitDataFromDB) && isset($permitDataFromDB["id"]) && $permitDataFromDB["id"]!="")
                            {
                                $taskFields["permit_ID"] =$permitDataFromDB["id"];
                            }else
                            {
                                $permitStartDate = isset($parm["StartDate"])? date("Y-m-d", strtotime(str_replace('/', '-', $parm["StartDate"]))): date("Y-m-d", time()); //date("Y-m-d", strtotime(str_replace('/', '-', $permitResponse["StartDate"])));
                                $permitEndDate =  (isset($parm["EndDate"]) && $parm["EndDate"]!="" )? date("Y-m-d", strtotime(str_replace('/', '-', $parm["EndDate"]))): date("Y-m-d", time()); //date("Y-m-d", strtotime(str_replace('/', '-', $permitResponse["EndDate"])));
                                $permitType = (isset($parm["PermitCategory"]) && $parm["PermitCategory"]!="") ? $parm["PermitCategory"]:"";
                                $permitReportID = (isset($parm["ReportID"]) && $parm["ReportID"]!="") ? $parm["ReportID"]:"";
                                $subVenue = (isset($parm["SubVenue"]) && $parm["SubVenue"]!="") ? $parm["SubVenue"]:"";
                                
                                if(isset($companyID) && $companyID!="" && is_numeric($companyID) && $companyID > 0)
                                {
                                    $permitFields = array("establishmentID"=>$companyID, "permitID"=>$permitNumber, "reportID"=>$permitReportID, "permit_type"=>$permitType, "issue_date"=>$permitStartDate, "expire_date"=>$permitEndDate, "subVenue"=>$subVenue );
                                    $permitSystemID = $this->Sql_model->insertRecord("e_permits", $permitFields);
                                    $taskFields["permit_ID"] = $permitSystemID;
                                }
                                
                            }
                            
                            
                            
                            $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                            
                            if ($task_id) {
                                
                                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
                                $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                                
                                $this->_data['response'] = "success";
                                $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                                
                            } else {
                                $this->_data['response'] = "error";
                                $this->_data['msg'] = "Could not create task";
                            }
                        }
                        else
                        {
                            $this->_data['response'] = "error";
                            $this->_data['msg'] = "No question list found";
                        }
                        
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "There is something wrong.";
            }
            
            
            
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    function createUnLicensedEstablishmentHHTask_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if (
            isset($parm["companyName"])
            &&  isset($parm["companyName_Arb"])
            && isset($parm["address"])
            && isset($parm["inspectorID"])
            && isset($parm["latitude"])
            && isset($parm["longitude"])
            && $parm["permitNumber"]!=""
            && isset($parm["classification"])
            && $parm["classification"]!=""
            && isset($parm["unitType"])
            && $parm["unitType"]!=""
            
            )
        {
            $company_type =  (isset($parm["company_type"]) && trim($parm["company_type"])!= "")?  customSanitize(trim($parm["company_type"])):"";
            
            $phono_no =  (isset($parm["phono_no"]) && trim($parm["phono_no"])!= "")?  customSanitize(trim($parm["phono_no"])):"";
            $email =  (isset($parm["email"]) && trim($parm["email"])!= "")?  customSanitize(trim($parm["email"])):"";
            $activity_codes =  (isset($parm["activity_codes"]) && trim($parm["activity_codes"])!= "")?  customSanitize(trim($parm["activity_codes"])):"";
            $license_number =  (isset($parm["license_number"]) && trim($parm["license_number"])!= "")?  customSanitize(trim($parm["license_number"])):"";
            $license_issue_date =  (isset($parm["license_issue_date"]) && trim($parm["license_issue_date"])!= "" && validateDate($parm["license_issue_date"]))?  customSanitize(trim($parm["license_issue_date"])):"";
            $license_expiry_date =  (isset($parm["license_expiry_date"]) && trim($parm["license_expiry_date"])!= "" && validateDate($parm["license_expiry_date"]))?  customSanitize(trim($parm["license_expiry_date"])):"";
            $zone_id =  (isset($parm["zone_id"]) && trim($parm["zone_id"])!= "" && is_numeric($parm["zone_id"]))?  customSanitize(trim($parm["zone_id"])):0;
            
            
            
            $companyName =$parm["companyName"];
            $companyName_Arb = $parm["companyName_Arb"];
            $address = $parm["address"];
            $inspectorId =  $this->getInspectorIdByUuid($parm["inspectorID"]); //explode(",",$parm["inspectorID"]);
            $classification =  $parm["classification"];
            $unitType =  $parm["unitType"] ;
            $permitNumber  =  $parm["permitNumber"];
            $categoryID =  0; //$this->input->get('categoryID', true);
            $latitude =$parm["latitude"];
            $longitude = $parm["longitude"];
            $ownerID = (isset($parm["ownerID"]) && $parm["ownerID"]!="" && validateUuid($parm["ownerID"]))? $this->getInspectorIdByUuid($parm["ownerID"]):"";
            
            $parameters = array();
            
            $parameters["company_name"] =  $companyName;
            $parameters["company_name_arabic"] =  $companyName_Arb;
            $parameters["address"] =  $address;
            $parameters["phone_no"] =  $phono_no;
            $parameters["email_address"] =  $email;
            $parameters["latitude"] =  $latitude;
            $parameters["longitude"] =  $longitude;
            $parameters["establishment_type"] = ($company_type == "free_zone")?"free_zone":"Unlicensed";
            
            if($zone_id!= "" && $zone_id > 0)
            {
                $parameters["zone_id"] = $zone_id;
            }
            if($license_number!= "")
            {
                $parameters["license_info"] =  $license_number;
            }
            
            if($license_issue_date!= "")
            {
                $parameters["license_issue_date"] =  $license_issue_date;
            }
            
            if($license_expiry_date!= "")
            {
                $parameters["license_expire_date"] =  $license_expiry_date;
            }
            
            if($activity_codes!= "")
            {
                $activityCodeList = explode(",", $activity_codes);
                
            }
            
            
            $companyDetails = array();
            $clauseQuery =  "";
            if($company_type == "free_zone")
            {
                $clauseQuery = "  where company_name = N'".$companyName."' AND  company_name_arabic = N'".$companyName_Arb."' AND  license_info = '".$license_number."'";
                $companyDetails = $this->Sql_model->get_table_colums("companies", "id",  $clauseQuery, true);
            }else {
                $clauseQuery = " where company_name = N'".$companyName."' AND  company_name_arabic = N'".$companyName_Arb."' AND  email_address = '".$email."'";
                
                $companyDetails = $this->Sql_model->get_table_colums("companies", "id",  $clauseQuery, true);
            }
            
            
            
            $companyID = 0;
            
            if(isset($companyDetails["id"]) && $companyDetails["id"]!= "" && $companyDetails["id"] > 0)
            {
                $companyID =  $companyDetails["id"];
            }
            
            if($companyID > 0)
            {
                $parameters["sync_with_vms"] = 0;
                $this->Sql_model->updateRecord('companies', $parameters, array('id' =>$companyID));
            }else
            {
                $parameters["sync_with_vms"] = 0;
                $companyID = $this->Sql_model->insertRecord('companies', $parameters);
            }
            
            
            
            
            // $inspectorID = $parm["inspectorID"];
            
            // $fieldArray = array("company_name"=>$companyName, "company_name_arabic"=>$companyName_Arb, "address"=>$address, "latitude"=>$latitude, "longitude"=>$longitude, "sync_with_vms"=>0);
            //  $companyID = $this->Sql_model->insertRecord("companies", $fieldArray);
            if($companyID)
            {
                
                if(is_array($activityCodeList) && count($activityCodeList) > 0)
                {
                    foreach ( $activityCodeList as $activityId)
                    {
                        
                        $acData = $this->Sql_model->get_table_colums("company_activity_code", "id",  " WHERE company_id = ".$companyID." AND activity_id = ".$activityId."", true);
                        if(!isset($acData["id"]))
                        {
                            $this->Sql_model->insertRecord('company_activity_code', array("company_id"=>$companyID, "activity_id"=>$activityId));
                        }
                        
                    }
                }
                
                
                $questionerList = $this->Sql_model->get_table_colums('questionnaire_list', '*');
                
                if(strtolower($classification)=="standard" && strtoupper($unitType)=="APARTMENT"){
                    //getChecklistId
                    $categoryID  =  $this->getChecklistId("شقق سياحة", $questionerList);
                    // $questionListData['id']= 25;
                }
                else if(strtolower($classification)=="standard" && strtoupper($unitType)=="STUDIO"){
                    //getChecklistId
                    $categoryID  =  $this->getChecklistId("شقق سياحة", $questionerList);
                    // $questionListData['id']= 25;
                }else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="APARTMENT"){
                    //getChecklistId
                    $categoryID  =  $this->getChecklistId("شقق فخمة", $questionerList);
                    // $questionListData['id']= 25;
                }
                    else  if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="STUDIO"){
                        //getChecklistId
                        $categoryID  =  $this->getChecklistId("شقق فخمة", $questionerList);
                        // $questionListData['id']= 25;
                    }else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="VILLA"){
                        //getChecklistId
                        $categoryID  =  $this->getChecklistId("فلل سياحة", $questionerList);
                        // $questionListData['id']= 25;
                    }else if(strtolower($classification)=="deluxe" && strtoupper($unitType)=="VILLA"){
                        //getChecklistId
                        $categoryID  =  $this->getChecklistId("فلل فخمة", $questionerList);
                        // $questionListData['id']= 25;
                    }else  if(strtolower($classification)=="standard" && strtoupper($unitType)=="FARM"){
                        //getChecklistId
                        $categoryID =  $this->getChecklistId("مزارع", $questionerList);
                        // $questionListData['id']= 25;
                    }
                        
                        //$listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryID.'', true);
                        if($categoryID > 0)
                        {
                            
                            $inspection_type =  "single-task";
                            
                            
                            
                            $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                            $taskFields = array('company_id'=>$companyID, 'list_id'=>$categoryID,
                                'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()),
                                'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d h:i:s', time()), 'task_status'=>'started', 'inspection_type'=>$inspection_type );
                            
                            
                            if($inspectorId > 0){
                                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorId."", true);
                                
                                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                                    $taskFields["group_id"] = $inspectorGroupData["group_id"];
                                }
                            }
                            
                            if(is_array($taskType) && isset($taskType['id'])){
                                $taskFields['inspection_type_id'] = $taskType['id'];
                            }
                            
                            $permitDataFromDB = $this->Sql_model->get_table_colums("e_permits", "id" , " WHERE permitID = '".$permitNumber."' AND establishmentID=".$companyID."", true);
                            
                            if(isset($permitDataFromDB) && isset($permitDataFromDB["id"]) && $permitDataFromDB["id"]!="")
                            {
                                $taskFields["permit_ID"] =$permitDataFromDB["id"];
                            }else
                            {
                                $permitStartDate = isset($parm["StartDate"])? date("Y-m-d", strtotime(str_replace('/', '-', $parm["StartDate"]))): date("Y-m-d", time()); //date("Y-m-d", strtotime(str_replace('/', '-', $permitResponse["StartDate"])));
                                $permitEndDate =  (isset($parm["EndDate"]) && $parm["EndDate"]!="" )? date("Y-m-d", strtotime(str_replace('/', '-', $parm["EndDate"]))): date("Y-m-d", time()); //date("Y-m-d", strtotime(str_replace('/', '-', $permitResponse["EndDate"])));
                                $permitType = (isset($parm["PermitCategory"]) && $parm["PermitCategory"]!="") ? $parm["PermitCategory"]:"";
                                $permitReportID = (isset($parm["ReportID"]) && $parm["ReportID"]!="") ? $parm["ReportID"]:"";
                                $subVenue = (isset($parm["SubVenue"]) && $parm["SubVenue"]!="") ? $parm["SubVenue"]:"";
                                
                                if(isset($companyID) && $companyID!="" && is_numeric($companyID) && $companyID > 0)
                                {
                                    $permitFields = array("establishmentID"=>$companyID, "permitID"=>$permitNumber, "reportID"=>$permitReportID, "permit_type"=>$permitType, "issue_date"=>$permitStartDate, "expire_date"=>$permitEndDate, "subVenue"=>$subVenue );
                                    $permitSystemID = $this->Sql_model->insertRecord("e_permits", $permitFields);
                                    $taskFields["permit_ID"] = $permitSystemID;
                                }
                                
                            }
                            
                            
                            
                            $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                            
                            if ($task_id) {
                                
                                $owner = ($inspectorId == $ownerID)?1:0;
                                
                                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId, "owner"=>$owner));
                                $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                                
                                $this->_data['response'] = "success";
                                $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                                
                            } else {
                                $this->_data['response'] = "error";
                                $this->_data['msg'] = "Could not create task";
                            }
                        }
                        else
                        {
                            $this->_data['response'] = "error";
                            $this->_data['msg'] = "No question list found";
                        }
                        
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "There is something wrong.";
            }
            
            
            
            
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    function getDNRDListing_get()
    {
        $data = $this->Sql_model->get_table_colums("dnrd_list", "*", " ORDER BY Id");
        if(is_array($data) &&  count($data) >0){
            $this->_data["response"] = "success" ;
            $this->_data["data"] = $data;
        }else{
            $this->_data["response"] = "error" ;
        }
        
        
        $this->output($this->_data);
    }
    
    //QR code CR - 2022-07-25
    function getUnitDetailsByUnitNumber_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if ( isset($parm["unitNumber"]) && $parm["unitNumber"]!=""){
            $unitNumber = $parm["unitNumber"];
            $unitType = (isset($parm["unitType"]) && $parm["unitType"]!= "")?$parm["unitType"]:"";
            $data = array();
            if(strtolower($unitType) == "holidayhome")
            {
                $data = $this->Dta_model->GetUnitInfoByPermitNumber(array("unitNumber"=>$unitNumber));
                
                
            }else{
                
                $data = $this->Epermit_model->getQrCodeByUnitNumber(array("unitNumber"=>$unitNumber));
                
            }
            
            if(isset($data) && count($data) > 0)
            {
                $this->_data['response'] = "success";
                $this->_data['data'] =$data;
            }else{
                $this->_data['response'] = "error";
                $this->_data['msg'] ="No record found";
            }
            
        }else{
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
        
        
    }
    // individual complaint - 2022-10-12
    
    function getComplaintDetailById_post()
    {
        
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if (isset($parm["complaintId"]) && $parm["complaintId"]!="" && is_numeric($parm["complaintId"]) ) {
            
            $complaintId = $parm["complaintId"];
            $data = $this->User_model->getComplaintDetailsById($complaintId);
            
            if(isset($data) &&  is_array($data) && count($data) > 0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"]= "error";
            }
            
        }else{
            $this->_data["response"] = "error";
            $this->_data["msg"] = "Mandatory parameters are missing";
        }
        
        $this->output($this->_data);
        
    }
    
    function testfuc_get()
    {
        
        $string = "";
        for($a= 0; $a <= 4000000; $a++)
        {
            $string.= $a."<br>";
        }
        
        file_put_contents(FILE_SERVER_PATH.time().".txt", $string);
        /*
         $filename = 'article2.txt';
         $data = 'onlinetechtutorials.com';
         $this->post_async(base_url().'AsynService/post_async',array('filename'=>$filename,'data'=>$data));
         */
        $this->output(array("response"=>"success"));
        
    }
    
    private function post_async($url, $params) {
        foreach ($params as $key => &$val) {
            if (is_array($val)) $val = implode(',', $val);
            $post_params[] = $key.'='.urlencode($val);
        }
        $post_string = implode('&', $post_params);
        $parts=parse_url($url);
        
        $fp = fsockopen($parts['host'],
            isset($parts['port'])?$parts['port']:80,
            $errno, $errstr, 30);
        
        
        $out = "POST ".$parts['path']." HTTP/1.1\r\n";
        $out.= "Host: ".$parts['host']."\r\n";
        $out.= "Content-Type: application/x-www-form-urlencoded\r\n";
        $out.= "Content-Length: ".strlen($post_string)."\r\n";
        $out.= "Connection: Close\r\n\r\n";
        if (isset($post_string)) $out.= $post_string;
        fwrite($fp, $out);
        fclose($fp);
    }
    
    private function strArrFunc($inp, $whiteList = array()){
        $res=array();
        foreach($inp as $k=>$v){
            if(is_array($v)) $res[$k]= $this->strArrFunc($v, $whiteList);
            else {
                if(is_integer($v) && (!in_array($k, $whiteList))){
                    $res[$k]=strval($v);
                }
                else
                    $res[$k]=$v;
            }
        }
        return $res;
    }
    
    private function output($data, $stringFlag= true, $whiteList  = array())
    {
        
        if($stringFlag){
            $resultData =      $this->strArrFunc($data, $whiteList);
        }else{
            $resultData =  $data ;
        }
        
        // Create a json encoded string
        $json = json_encode($resultData);
        // Get the uncompressed size.
        $size = strlen($json);
        // Gzip the string.
        $compressed = gzencode($json);
        // Tell the app that the response is gzipped
        header('Content-Encoding: gzip');
        // Send the uncompressed content length (we'll get to this in a moment)
        header('X-Uncompressed-Content-Length: ' . $size);
        // Send the compressed content length
        header('Content-Length: ' . strlen($compressed));
        // Output the gzipped data.
        echo $compressed;
        
        
        //  $this->set_response($data, REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code*/
        
    }
    
    
    
    /*
     * Timeshare CR - 2023-09-26
     * */
    
    
    function createTimeshareAdhocInspection_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (
            isset($parm["companyId"]) &&
            is_numeric($parm["companyId"]) &&
            isset($parm["inspectorId"]) &&
            validateUuid($parm["inspectorId"]) &&
            isset($parm["permitNumber"])
            && $parm["permitNumber"]!=""
            && isset($parm["categoryId"])
            && $parm["categoryId"]!=""
            && is_numeric($parm["categoryId"])
            
            
            ) {
                $companyId = $parm["companyId"];
                $inspectorId = $this->getInspectorIdByUuid($parm["inspectorId"]);
                $permitNumber =  $parm["permitNumber"];
                $categoryId =  $parm["categoryId"];
                
                if($inspectorId > 0 )
                {
                    $inspectionTypeId = (isset($parm["inspection_type_id"]) && $parm["inspection_type_id"]!="")?$parm["inspection_type_id"]:2;
                    $subVenueArray = array();
                    
                    $categoryData = $this->Sql_model->get_table_colums('company_types', '*', ' WHERE id='.$categoryId.'', true);
                    
                    $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryData["id"].'', true);
                    
                    $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$companyId."", true);
                    
                    if(isset($companyData["id"]) && $companyData["id"]> 0 && $categoryId > 0 && isset($listData["id"]) && $listData["id"]!= "")
                    {
                        $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                        
                        
                        $taskFields = array('company_id'=>$companyId, 'list_id'=>$listData["id"],
                            'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d H:i:s', time()), 'task_status'=>'started',
                        );
                        
                        
                        if($inspectionTypeId > 0 )
                        {
                            $taskFields['inspection_type_id'] = $inspectionTypeId;
                        }else if(is_array($taskType) && isset($taskType['id'])){
                            $taskFields['inspection_type_id'] = $taskType['id'];
                        }
                        
                        if($inspectorId!=""){
                            $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorId."", true);
                            
                            if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                                $taskFields["group_id"] = $inspectorGroupData["group_id"];
                            }
                        }
                        
                        $permitDataFromDB = $this->Sql_model->get_table_colums("e_permits", "id" , " WHERE permitID = '".$permitNumber."' AND establishmentID=".$companyId."", true);
                        
                        
                        if(isset($permitDataFromDB) && isset($permitDataFromDB["id"]) && $permitDataFromDB["id"]!="")
                        {
                            $taskFields["permit_ID"] =$permitDataFromDB["id"];
                        }else
                        {
                            
                            if(isset($companyId) && $companyId!="" && is_numeric($companyId) && $companyId > 0)
                            {
                                $permitFields = array("establishmentID"=>$companyId, "permitID"=>$permitNumber,  "permit_type"=>"Timeshare" , "reportID"=>"0",  "subVenue"=>"" , "entry_datetime"=>date("Y-m-d H:i:s", time()));
                                $permitSystemID = $this->Sql_model->insertRecord("e_permits", $permitFields);
                                $taskFields["permit_ID"] = $permitSystemID;
                            }
                            
                        }
                        
                        
                        $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                        if ($task_id) {
                            
                            $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
                            
                            //$this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d h:i:s', time())), array('id' => $task_id));
                            $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                            
                            
                            $this->_data['response'] = "success";
                            $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                        } else {
                            $this->_data['response'] = "error";
                            $this->_data['msg'] = "Could not create task";
                        }
                    }
                    else
                    {
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = "No question list found";
                    }
                    
                }else
                {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "Mandatory fields are missing";
                }
                
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            $this->output($this->_data);
            
    }
    
    function createTimeshareAdhocCoInspection_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (
            isset($parm["companyId"]) &&
            is_numeric($parm["companyId"]) &&
            isset($parm["inspectorId"]) &&
            isset($parm["permitNumber"])
            && $parm["permitNumber"]!=""
            && isset($parm["categoryId"])
            && $parm["categoryId"]!=""
            && is_numeric($parm["categoryId"])
            
            ) {
                $companyId = $parm["companyId"];
                $inspectorIds = explode(",",$parm["inspectorId"]);
                
                $permitNumber =  $parm["permitNumber"];
                $categoryId =  $parm["categoryId"];
                $ownerID = (isset($parm["ownerID"]) && $parm["ownerID"]!="" && validateUuid($parm["ownerID"]))? $this->getInspectorIdByUuid($parm["ownerID"]):"";
                
                //$ownerID = (isset($parm["ownerID"]) && $parm["ownerID"]!="")?$parm["ownerID"]:"";
                
                $inspectionTypeId = (isset($parm["inspection_type_id"]) && $parm["inspection_type_id"]!="")?$parm["inspection_type_id"]:2;
                $subVenueArray = array();
                
                
                //$questionerList = $this->Sql_model->get_table_colums('questionnaire_list', '*');
                $categoryData = $this->Sql_model->get_table_colums('company_types', '*', ' WHERE id='.$categoryId.'', true);
                
                $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryData["id"].'', true);
                
                $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$companyId."", true);
                
                
                
                if(isset($companyData["id"]) && $companyData["id"]> 0 && $categoryId > 0  && isset($listData["id"]) && $listData["id"]!= "")
                {
                    $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                    
                    
                    $taskFields = array('company_id'=>$companyId, 'list_id'=>$listData["id"],
                        'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d H:i:s', time()), 'task_status'=>'started', 'inspection_type'=>'co-inspection'
                    );
                    
                    if($inspectionTypeId > 0 )
                    {
                        $taskFields['inspection_type_id'] = $inspectionTypeId;
                    }else if(is_array($taskType) && isset($taskType['id'])){
                        $taskFields['inspection_type_id'] = $taskType['id'];
                    }
                    
                    
                    if(isset($inspectorIds[0]) && $inspectorIds[0]!="" && $this->getInspectorIdByUuid($inspectorIds[0]) > 0 ){
                        $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$this->getInspectorIdByUuid($inspectorIds[0])."", true);
                        
                        if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                            $taskFields["group_id"] = $inspectorGroupData["group_id"];
                        }
                    }
                    
                    
                    /*   if(isset($inspectorIds[0]) && $inspectorIds[0]!=""){
                     $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorIds[0]."", true);
                     
                     if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                     $taskFields["group_id"] = $inspectorGroupData["group_id"];
                     }
                     }*/
                    
                    
                    $permitDataFromDB = $this->Sql_model->get_table_colums("e_permits", "id" , " WHERE permitID = '".$permitNumber."' AND establishmentID=".$companyId."", true);
                    
                    if(isset($permitDataFromDB) && isset($permitDataFromDB["id"]) && $permitDataFromDB["id"]!="")
                    {
                        $taskFields["permit_ID"] =$permitDataFromDB["id"];
                    }else
                    {
                        
                        if(isset($companyId) && $companyId!="" && is_numeric($companyId) && $companyId > 0)
                        {
                            $permitFields = array("establishmentID"=>$companyId, "permitID"=>$permitNumber,  "permit_type"=>"Timeshare" , "reportID"=>"0",  "subVenue"=>"" , "entry_datetime"=>date("Y-m-d H:i:s", time()));
                            $permitSystemID = $this->Sql_model->insertRecord("e_permits", $permitFields);
                            $taskFields["permit_ID"] = $permitSystemID;
                        }
                        
                    }
                    
                    
                    $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                    if ($task_id) {
                        
                        
                        
                        // $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
                        
                        //$this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d h:i:s', time())), array('id' => $task_id));
                        
                        foreach($inspectorIds as $inspectorId){
                            
                            $insId =  $this->getInspectorIdByUuid($inspectorId);
                            
                            if($insId > 0)
                            {
                                $owner=0;
                                if($ownerID==$insId){
                                    $owner = 1;
                                }
                                
                                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$insId, "owner"=>$owner));
                            }
                            
                        }
                        
                        if($ownerID > 0)
                        {
                            $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $ownerID));
                        }
                        
                        
                        
                        $this->_data['response'] = "success";
                        $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                        
                        
                        
                        
                    } else {
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = "Could not create task";
                    }
                    
                    
                    
                }
                else
                {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No question list found";
                }
                
                
                
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Mandatory fields are missing";
            }
            $this->output($this->_data);
            
    }
    
    
    function createUnLicensedEstablishmentTimeshareTaskOld_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if (
            isset($parm["companyName"])
            &&  isset($parm["companyName_Arb"])
            && isset($parm["address"])
            && isset($parm["inspectorId"])
            && isset($parm["latitude"])
            && isset($parm["longitude"])
            && isset($parm["categoryId"])
            && is_numeric($parm["categoryId"])
            && $parm["permitNumber"]!=""
            )
        {
            $companyName =$parm["companyName"];
            $companyName_Arb = $parm["companyName_Arb"];
            $address = $parm["address"];
            $inspectorId =  $this->getInspectorIdByUuid($parm["inspectorId"]);
            $permitNumber  =  $parm["permitNumber"];
            $latitude =$parm["latitude"];
            $longitude = $parm["longitude"];
            $categoryID = $parm["categoryId"];
            
            $fieldArray = array("company_name"=>$companyName, "company_name_arabic"=>$companyName_Arb, "address"=>$address, "latitude"=>$latitude, "longitude"=>$longitude, "sync_with_vms"=>0);
            
            
            $companyID = $this->Sql_model->insertRecord("companies", $fieldArray);
            if($companyID)
            {
                $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryID.'', true);
                
                if($categoryID > 0 && isset($listData["id"]) && $listData["id"]!= "")
                {
                    $inspection_type =  "single-task";
                    $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                    $taskFields = array('company_id'=>$companyID, 'list_id'=>$listData["id"],
                        'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()),
                        'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d h:i:s', time()), 'task_status'=>'started', 'inspection_type'=>$inspection_type );
                    
                    
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorId."", true);
                    
                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $taskFields["group_id"] = $inspectorGroupData["group_id"];
                    }
                    
                    
                    if(is_array($taskType) && isset($taskType['id'])){
                        $taskFields['inspection_type_id'] = $taskType['id'];
                    }
                    
                    $permitDataFromDB = $this->Sql_model->get_table_colums("e_permits", "id" , " WHERE permitID = '".$permitNumber."' AND establishmentID=".$companyID."", true);
                    
                    if(isset($permitDataFromDB) && isset($permitDataFromDB["id"]) && $permitDataFromDB["id"]!="")
                    {
                        $taskFields["permit_ID"] =$permitDataFromDB["id"];
                    }else
                    {
                        
                        if(isset($companyID) && $companyID!="" && is_numeric($companyID) && $companyID > 0)
                        {
                            $permitFields = array("establishmentID"=>$companyID, "permitID"=>$permitNumber,  "permit_type"=>"Timeshare" , "reportID"=>"0",  "subVenue"=>"" , "entry_datetime"=>date("Y-m-d H:i:s", time()));
                            $permitSystemID = $this->Sql_model->insertRecord("e_permits", $permitFields);
                            $taskFields["permit_ID"] = $permitSystemID;
                        }
                        
                    }
                    
                    $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                    
                    if ($task_id) {
                        
                        
                        $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
                        
                        $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                        
                        
                        $this->_data['response'] = "success";
                        $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                        
                    } else {
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = "Could not create task";
                    }
                }
                else
                {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No question list found";
                }
                
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "There is something wrong.";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    
    function createUnLicensedEstablishmentTimeshareTask_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        
        if (
            isset($data["companyName"])
            &&  isset($data["companyName_Arb"])
            && isset($data["address"])
            && isset($data["inspectorId"])
            && isset($data["latitude"])
            && isset($data["longitude"])
            && isset($data["categoryId"])
            && is_numeric($data["categoryId"])
            && $data["permitNumber"]!=""
            )
        {
            $parameters = array();
            
            $activityCodeList = array();
            $company_type =  (isset($data["company_type"]) && trim($data["company_type"])!= "")?  customSanitize(trim($data["company_type"])):"";
            $company_name =  (isset($data["companyName"]) && trim($data["companyName"])!= "")?  customSanitize(trim($data["companyName"])):"";
            $company_name_arabic =  (isset($data["companyName_Arb"]) && trim($data["companyName_Arb"])!= "")?  customSanitize(trim($data["companyName_Arb"])):"";
            $phono_no =  (isset($data["phono_no"]) && trim($data["phono_no"])!= "")?  customSanitize(trim($data["phono_no"])):"";
            $email =  (isset($data["email"]) && trim($data["email"])!= "")?  customSanitize(trim($data["email"])):"";
            $activity_codes =  (isset($data["activity_codes"]) && trim($data["activity_codes"])!= "")?  customSanitize(trim($data["activity_codes"])):"";
            $address =  (isset($data["address"]) && trim($data["address"])!= "")?  customSanitize(trim($data["address"])):"";
            $latitude =  (isset($data["latitude"]) && trim($data["latitude"])!= "")?  customSanitize(trim($data["latitude"])):0;
            $longitude =  (isset($data["longitude"]) && trim($data["longitude"])!= "")? customSanitize(trim($data["longitude"])):0;
            $license_number =  (isset($data["license_number"]) && trim($data["license_number"])!= "")?  customSanitize(trim($data["license_number"])):"";
            $license_issue_date =  (isset($data["license_issue_date"]) && trim($data["license_issue_date"])!= "" && validateDate($data["license_issue_date"]))?  customSanitize(trim($data["license_issue_date"])):"";
            $license_expiry_date =  (isset($data["license_expiry_date"]) && trim($data["license_expiry_date"])!= "" && validateDate($data["license_expiry_date"]))?  customSanitize(trim($data["license_expiry_date"])):"";
            $zone_id =  (isset($data["zone_id"]) && trim($data["zone_id"])!= "" && is_numeric($data["zone_id"]))?  customSanitize(trim($data["zone_id"])):0;
            
            $categoryID = $data["categoryId"];
            $inspectorId =  $this->getInspectorIdByUuid($data["inspectorId"]);
            $permitNumber  =  $data["permitNumber"];
            
            $parameters["company_name"] =  $company_name;
            $parameters["company_name_arabic"] =  $company_name_arabic;
            $parameters["address"] =  $address;
            $parameters["phone_no"] =  $phono_no;
            $parameters["email_address"] =  $email;
            $parameters["latitude"] =  $latitude;
            $parameters["longitude"] =  $longitude;
            $parameters["establishment_type"] = ($company_type == "free_zone")?"free_zone":"Unlicensed";
            
            if($zone_id!= "" && $zone_id > 0)
            {
                $parameters["zone_id"] = $zone_id;
            }
            
            
            if($license_number!= "")
            {
                $parameters["license_info"] =  $license_number;
            }
            
            if($license_issue_date!= "")
            {
                $parameters["license_issue_date"] =  $license_issue_date;
            }
            
            if($license_expiry_date!= "")
            {
                $parameters["license_expire_date"] =  $license_expiry_date;
            }
            
            if($activity_codes!= "")
            {
                $activityCodeList = explode(",", $activity_codes);
                
            }
            
            
            $companyDetails = array();
            $clauseQuery =  "";
            if($company_type == "free_zone")
            {
                $clauseQuery = "  where company_name = N'".$company_name."' AND  company_name_arabic = N'".$company_name_arabic."' AND  license_info = '".$license_number."'";
                $companyDetails = $this->Sql_model->get_table_colums("companies", "id",  $clauseQuery, true);
            }else {
                $clauseQuery = " where company_name = N'".$company_name."' AND  company_name_arabic = N'".$company_name_arabic."' AND  email_address = '".$email."'";
                
                $companyDetails = $this->Sql_model->get_table_colums("companies", "id",  $clauseQuery, true);
            }
            
            
            
            $companyID = 0;
            
            if(isset($companyDetails["id"]) && $companyDetails["id"]!= "" && $companyDetails["id"] > 0)
            {
                $companyID =  $companyDetails["id"];
            }
            
            if($companyID > 0)
            {
                $parameters["sync_with_vms"] = 0;
                $this->Sql_model->updateRecord('companies', $parameters, array('id' =>$companyID));
            }else
            {
                $parameters["sync_with_vms"] = 0;
                $companyID = $this->Sql_model->insertRecord('companies', $parameters);
            }
            
            
            
            
            if($companyID)
            {
                
                if(is_array($activityCodeList) && count($activityCodeList) > 0)
                {
                    foreach ( $activityCodeList as $activityId)
                    {
                        
                        $acData = $this->Sql_model->get_table_colums("company_activity_code", "id",  " WHERE company_id = ".$companyID." AND activity_id = ".$activityId."", true);
                        if(!isset($acData["id"]))
                        {
                            $this->Sql_model->insertRecord('company_activity_code', array("company_id"=>$companyID, "activity_id"=>$activityId));
                        }
                        
                    }
                }
                
                $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryID.'', true);
                
                if($categoryID > 0 && isset($listData["id"]) && $listData["id"]!= "")
                {
                    $inspection_type =  "single-task";
                    $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                    $taskFields = array('company_id'=>$companyID, 'list_id'=>$listData["id"],
                        'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()),
                        'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d h:i:s', time()), 'task_status'=>'started', 'inspection_type'=>$inspection_type );
                    
                    
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorId."", true);
                    
                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $taskFields["group_id"] = $inspectorGroupData["group_id"];
                    }
                    
                    
                    if(is_array($taskType) && isset($taskType['id'])){
                        $taskFields['inspection_type_id'] = $taskType['id'];
                    }
                    
                    $permitDataFromDB = $this->Sql_model->get_table_colums("e_permits", "id" , " WHERE permitID = '".$permitNumber."' AND establishmentID=".$companyID."", true);
                    
                    if(isset($permitDataFromDB) && isset($permitDataFromDB["id"]) && $permitDataFromDB["id"]!="")
                    {
                        $taskFields["permit_ID"] =$permitDataFromDB["id"];
                    }else
                    {
                        
                        if(isset($companyID) && $companyID!="" && is_numeric($companyID) && $companyID > 0)
                        {
                            $permitFields = array("establishmentID"=>$companyID, "permitID"=>$permitNumber,  "permit_type"=>"Timeshare" , "reportID"=>"0",  "subVenue"=>"" , "entry_datetime"=>date("Y-m-d H:i:s", time()));
                            $permitSystemID = $this->Sql_model->insertRecord("e_permits", $permitFields);
                            $taskFields["permit_ID"] = $permitSystemID;
                        }
                        
                    }
                    
                    $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                    
                    if ($task_id && $task_id > 0) {
                        
                        
                        $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
                        
                        $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                        
                        
                        $this->_data['response'] = "success";
                        $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                        
                    } else {
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = "Could not create task";
                    }
                }
                else
                {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "No question list found";
                }
                
            }
            else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "There is something wrong.";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    
    
    function submitSubVenueVerificationTask_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if (
            isset($parm["task_id"])
            && $parm["task_id"]!= ""
            && is_numeric($parm["task_id"])
            &&  isset($parm["subvenu_verification_id"])
            && $parm["subvenu_verification_id"]!= ""
            && is_numeric($parm["subvenu_verification_id"])
            && isset($parm["note"])
            && isset($parm["inspector_id"])
            && $parm["inspector_id"] != ""
            && isset($parm["status"])
            && $parm["status"]!= ""
            
            )
        {
            $task_id =$parm["task_id"];
            // $subvenu_verification_id = $parm["subvenu_verification_id"];
            $note = $parm["note"];
            $inspectorId =  $this->getInspectorIdByUuid($parm["inspector_id"]);
            //$media_id  =  $parm["media_id"];
            $status =$parm["status"];
            
            
            $taskData  = $this->Sql_model->get_table_colums("tasks", "id, subvenu_verification_id" , " WHERE id = ".$task_id."", true);
            if(isset($taskData["subvenu_verification_id"]) && $taskData["subvenu_verification_id"]!="" )
            {
                $verificationId    = "";
                
                // $subvenueData   = $this->Sql_model->get_table_colums("subvenue_list", "id, subvenueRequestId" , " WHERE id = ".$taskData["subvenu_verification_id"]."", true);
                
                //22024-11-29--- Add HOS notes and Status for removing HOS approval from backend as per new CR.
                
                $fieldArray = array("task_id"=>$task_id, "note"=>$note,  "status"=>$status, "subvenue_id"=>$taskData["subvenu_verification_id"], "inspector_id"=>$inspectorId , "hos_status"=>$status);
                
                
                
                $subvenueInspectionData  = $this->Sql_model->get_table_colums("subvenue_verification_task", "id" , " WHERE task_id = ".$task_id." AND subvenue_id = ".$taskData["subvenu_verification_id"]."", true);
                
                if(isset($subvenueInspectionData["id"]) && $subvenueInspectionData["id"]!= "")
                {
                    $verificationId =  $subvenueInspectionData["id"];
                    
                    $this->Sql_model->updateRecord('subvenue_verification_task', $fieldArray, array('id' => $verificationId));
                    $this->Sql_model->updateRecord('subvenue_verif_media', array("is_deleted"=>1), array('subvenue_id' => $verificationId));
                    
                    
                }else {
                    $verificationId   = $this->Sql_model->insertRecord('subvenue_verification_task', $fieldArray);
                    
                }
                if($verificationId > 0)
                {
                    
                    if (isset($parm['media_id']) && $parm['media_id'] != "") {
                        $media = explode(',', $parm['media_id']);
                        if(is_array($media) && count($media) > 0)
                        {
                            foreach ($media as $mediaId) {
                                
                                $this->Sql_model->insertRecord("subvenue_verif_media", array("subvenue_id" => $verificationId, "media_id" => $mediaId, "entry_datetime"=>date("Y-m-d H:i:s", time()), "is_deleted"=>0));
                            }
                        }
                    }
                    
                    //2024-11-29  -  comment $inspectionStatus varaibale as removing HOS approval from backend.
                    // $inspectionStatus = 'Inspection Completed';
                    
                    $this->Sql_model->updateRecord('tasks', array('task_status' => 'completed', "completed_date"=>date("Y-m-d H:i:s", time()) ), array('id' => $task_id));
                    $this->Sql_model->updateRecord('subvenue_list', array('inspectionStatus' => $status ), array('id' => $taskData["subvenu_verification_id"]));
                    $this->Sql_model->updateRecord('inspectors', array('status' => "Active"), array('id' => $inspectorId));
                    
                    
                    $this->load->library('email');
                    
                    $inspectorData   = $this->Sql_model->get_table_colums("inspectors", "id, first_name" , " WHERE id = ".$inspectorId."", true);
                    
                    $this->_data["inspector_name"] = $inspectorData["first_name"];
                    
                    $this->_data["date"] = date("Y-m-d h:i A", time())  ;
                    $this->_data["subvenue_key_id"] = $taskData["subvenu_verification_id"];
                    $this->_data["admin_url"] = DOMAIN_BASE_URL;
                    
                    
                    $message = $this->load->view("subvenue_submitted_email_template", $this->_data, TRUE);
                    file_put_contents(FILE_SERVER_PATH.$taskData["subvenu_verification_id"]."_subvenue_registration_task_submitted.html", $message);
                    
                    $hosList  = $this->PermitSubvenue_model->getConcernedHOSList("subvenue_verification");
                    $subject= "Subvenue registration task submitted";
                    if(isset($hosList) && is_array($hosList) && count($hosList) > 0)
                    {
                        
                        foreach($hosList as $hos){
                            //$email.= ($email!="")? ",".$hos["email"]:$hos["email"];
                            if($hos["email"]!= "")
                            {
                                $this->email
                                ->from(FROM_EMAIL)
                                ->to($hos["email"])
                                ->subject($subject)
                                ->message($message)
                                ->send();
                            }
                        }
                    }
                    
                    //2024-11-29 -- Send subvenue details to
                    
                    $subvenueData   = $this->Sql_model->get_table_colums("subvenue_list", "id, subvenueRequestId" , " WHERE id = ".$taskData["subvenu_verification_id"]."", true);
                    
                    
                    $pendingInspectionCount  = $this->Sql_model->countRecord('subvenue_list', 'id', " WHERE subvenueRequestId =" . $subvenueData["subvenueRequestId"] . " AND inspectionStatus   IN ('Pending Inspection', 'Inspection Created', 'Inspection Completed', 'Asked for more information' ) AND id!= ".$taskData["subvenu_verification_id"]."");
                    
                    if($pendingInspectionCount  < 1)
                    {
                        $this->Epermit_model->updateSubvenueVerification($subvenueData["subvenueRequestId"]);
                    }
                    
                    
                    /*
                     $pendingInspectionCount  = $this->Sql_model->countRecord('subvenue_list', 'id', " WHERE subvenueRequestId =" . $subvenueData["subvenueRequestId"] . " AND inspectionStatus   IN ('Pending Inspection', 'Inspection Created')");
                     
                     if($pendingInspectionCount  < 1)
                     {
                     
                     $this->Epermit_model->updateSubvenueVerification($subvenueData["subvenueRequestId"]);
                     }*/
                    
                    $this->_data['response'] = "success";
                }else
                {
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = "There is something wrong, please try again.";
                }
                
                
            }else{
                
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    
    function submitHHClassificationAndOperatorTask_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if (
            isset($parm["task_id"])
            && $parm["task_id"]!= ""
            && is_numeric($parm["task_id"])
            &&  isset($parm["record_id"])
            && $parm["record_id"]!= ""
            && is_numeric($parm["record_id"])
            && isset($parm["note"])
            && isset($parm["inspector_id"])
            && $parm["inspector_id"] != ""
            && isset($parm["status"])
            && $parm["status"]!= ""
            
            )
        {
            $task_id =$parm["task_id"];
            $record_id = $parm["record_id"];
            $note = $parm["note"];
            $inspectorId =  $this->getInspectorIdByUuid($parm["inspector_id"]);
            //$media_id  =  $parm["media_id"];
            $status =$parm["status"];
            
            
            $taskData  = $this->Sql_model->get_table_colums("tasks", "id, record_id, record_type" , " WHERE id = ".$task_id."", true);
            if(isset($taskData["record_id"]) && $taskData["record_id"]!="" && isset($taskData["record_type"]) && $taskData["record_type"]!= "" )
            {
                
                $tableName = "hh_operator_registration";
                if($taskData["record_type"] ==  "classification_unit")
                {
                    $tableName = "hh_classification";
                }
                
                $subvenueInspectionData  = $this->Sql_model->get_table_colums($tableName, "id" , " WHERE id = ".$record_id."", true);
                
                if(isset($subvenueInspectionData["id"]) && $subvenueInspectionData["id"]!= "")
                {
                    $this->Sql_model->updateRecord('hh_operator_media', array("is_deleted"=>1), array('record_id' => $taskData["record_id"], "record_type"=> $taskData["record_type"]));
                    
                }
                
                if (isset($parm['media_id']) && $parm['media_id'] != "") {
                    $media = explode(',', $parm['media_id']);
                    if(is_array($media) && count($media) > 0)
                    {
                        foreach ($media as $mediaId) {
                            
                            $this->Sql_model->insertRecord("hh_operator_media", array("record_id" => $record_id, "media_id" => $mediaId, "record_type"=> $taskData["record_type"], "entry_datetime"=>date("Y-m-d H:i:s", time()), "is_deleted"=>0));
                        }
                    }
                }
                
                $emailTemplate = "hhclassification_submit_email_template";
                $subject= "Holiday homes registration task submitted";
                $permissionType = "hh_classification";
                if($taskData["record_type"] ==  "classification_unit")
                {
                    $this->Sql_model->updateRecord('hh_classification', array('status' => $status, "inspector_status"=>$status, "inspector_note"=>$note), array('id' => $taskData["record_id"]));
                }else{
                    $emailTemplate = "operator_submitted_email_template";
                    $subject= "Holiday homes operator registration task submitted";
                    $permissionType = "hh_operator";
                    $this->Sql_model->updateRecord('hh_operator_registration', array('status' => $status,  "inspector_status"=>$status, "inspector_note"=>$note), array('id' => $taskData["record_id"]));
                }
                
                $this->Sql_model->updateRecord('tasks', array('task_status' => 'completed', "completed_date"=>date("Y-m-d H:i:s", time()) ), array('id' => $task_id));
                $this->Sql_model->updateRecord('inspectors', array('status' => "Active"), array('id' => $inspectorId));
                
                
                $InspectionNotes = array("taskID" => $task_id, "inspectorID" => $inspectorId, "taskNotes" => $note,  "startDateTime" => date("Y-m-d H:i:s", time()), "completedDateTime" => date("Y-m-d H:i:s", time()));
                
                
                $inspectionNotesData = $this->Sql_model->get_table_colums("inspection_notes", "id", " WHERE taskID=" . $task_id . " AND inspectorID=" . $inspectorId . "", true);
                
                
                if (isset($inspectionNotesData["id"]) && $inspectionNotesData["id"] != "") {
                    $this->Sql_model->updateRecord('inspection_notes', $InspectionNotes, array("id" => $inspectionNotesData["id"]));
                } else {
                    $this->Sql_model->insertRecord('inspection_notes', $InspectionNotes);
                }
                
                
                
                $this->_data['response'] = "success";
                //2024-12-03 --- submit inspection as per new requirement
                
                if((strtolower($status) =="approved" || strtolower($status)=="rejected" ) && $taskData["record_type"] ==  "classification_unit")
                {
                    
                    $inspectorName = "";
                    $altID = "";
                    
                    $hhRecord   =  $this->Sql_model->get_table_colums("hh_classification", " record " , " WHERE id = ".$taskData["record_id"]."", true);
                    
                    if(isset($hhRecord["record"]) && $hhRecord["record"]!= "")
                    {
                        $altID =  $hhRecord["record"];
                    }
                    
                    $taskIns  =  $this->Sql_model->get_table_colums("task_inspectors", " top 1 taskID, inspectorID " , " WHERE taskID = ".$task_id."", true);
                    if(isset($taskIns["inspectorID"]) && $taskIns["inspectorID"]!= "")
                    {
                        $inspectorData  =  $this->Sql_model->get_table_colums("inspectors", "id, first_name" , " WHERE id = ".$taskIns["inspectorID"]."", true);
                        
                        if(isset($inspectorData["first_name"]) && $inspectorData["first_name"]!= "")
                        {
                            $inspectorName = $inspectorData["first_name"];
                        }
                    }
                    
                    $taskData   =  $this->Sql_model->get_table_colums("tasks", " id, completed_date, record_id " , " WHERE id = ".$task_id."", true);
                    
                    $inspectionDateTime = "";
                    if(isset($taskData["completed_date"]) && $taskData["completed_date"]!= "")
                    {
                        $inspectionDateTime =  date('H:i:s d/m/Y', strtotime($taskData["completed_date"]));
                    }
                    
                    $parameters = array("status"=>$status, "inspectorName"=>$inspectorName, "note"=>$note,
                        "taskID"=>$task_id, "id"=>$taskData["record_id"], "altID"=>$altID , "inspectionDateTime"=> $inspectionDateTime
                    );
                    
                    $result = $this->Epermit_model->UpdateHHClassificationUnit($parameters);
                    
                    
                    if(isset($result["code"]) &&  ($result["code"] == "0" || $result["code"] == "true" ) )
                    {
                        //  $this->_data['response'] = "success";
                        // $this->Sql_model->updateRecord("hh_classification", array("status"=>$inspectionStatus, "hos_note"=>$note), array("id"=>$id));
                        
                    }
                    
                    
                }else if(strtolower($status) =="approved" || strtolower($status)=="rejected" )
                {
                    
                    $inspectorName = "";
                    $altID = "";
                    
                    $hhRecord   =  $this->Sql_model->get_table_colums("hh_operator_registration", " record " , " WHERE id = ".$taskData["record_id"]."", true);
                    
                    if(isset($hhRecord["record"]) && $hhRecord["record"]!= "")
                    {
                        $altID =  $hhRecord["record"];
                    }
                    
                    $taskIns  =  $this->Sql_model->get_table_colums("task_inspectors", " top 1 taskID, inspectorID " , " WHERE taskID = ".$task_id."", true);
                    if(isset($taskIns["inspectorID"]) && $taskIns["inspectorID"]!= "")
                    {
                        $inspectorData  =  $this->Sql_model->get_table_colums("inspectors", "id, first_name" , " WHERE id = ".$taskIns["inspectorID"]."", true);
                        
                        if(isset($inspectorData["first_name"]) && $inspectorData["first_name"]!= "")
                        {
                            $inspectorName = $inspectorData["first_name"];
                        }
                    }
                    
                    $taskData   =  $this->Sql_model->get_table_colums("tasks", " id, completed_date , completed_date, record_id" , " WHERE id = ".$task_id."", true);
                    
                    $inspectionDateTime = "";
                    if(isset($taskData["completed_date"]) && $taskData["completed_date"]!= "")
                    {
                        $inspectionDateTime =  date('H:i:s d/m/Y', strtotime($taskData["completed_date"]));
                    }
                    
                    $parameters = array("status"=>$status, "inspectorName"=>$inspectorName, "note"=>$note,
                        "taskID"=>$task_id, "id"=>$taskData["record_id"], "altID"=>$altID, "inspectionDateTime"=>$inspectionDateTime
                    );
                    
                    
                    $result = $this->Epermit_model->HHChangeOperatorReg($parameters);
                    
                    
                    if(isset($result["code"]) &&  ($result["code"] == "0" || $result["code"] == "true" ) )
                    {
                        //$this->_data['response'] = "success";
                        //$this->Sql_model->updateRecord("hh_operator_registration", array("status"=>$inspectionStatus, "hos_note"=>$note), array("id"=>$id));
                        
                    }/* else if(isset($result["message"]))
                    {
                    
                    $this->_data['response'] = "error";
                    $this->_data['msg'] = $result["message"];
                    } */
                    
                    
                }
                
                // send email to HOS
                
                
                /*
                 $this->load->library('email');
                 
                 $inspectorData   = $this->Sql_model->get_table_colums("inspectors", "id, first_name" , " WHERE id = ".$inspectorId."", true);
                 
                 $this->_data["inspector_name"] = $inspectorData["first_name"];
                 $this->_data["date"] = date("Y-m-d h:i A", time())  ;
                 $this->_data["hh_id"] = $record_id;
                 $this->_data["admin_url"] = DOMAIN_BASE_URL;
                 
                 
                 $message = $this->load->view($emailTemplate, $this->_data, TRUE);
                 file_put_contents(FILE_SERVER_PATH.$record_id."_".$emailTemplate.".html", $message);
                 
                 $hosList  = $this->PermitSubvenue_model->getConcernedHOSList($permissionType);
                 
                 if(isset($hosList) && is_array($hosList) && count($hosList) > 0)
                 {
                 
                 foreach($hosList as $hos){
                 if($hos["email"]!= "")
                 {
                 $this->email
                 ->from(FROM_EMAIL)
                 ->to($hos["email"])
                 ->subject($subject)
                 ->message($message)
                 ->send();
                 }
                 }
                 }
                 */
                
                
                
                
                
                
                
            }
            else{
                
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
            
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    
    
    function getSubvenueHistory_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        if(isset($parm["id"]) && $parm["id"]!= "" && is_numeric($parm["id"]))
        {
            $id = $parm["id"];
            $data = $this->Sql_model->get_table_colums("subvenue_list_history", "*",  " where subvenue_list_id = ".$id." order by entry_datetime desc ");
            if(is_array($data) &&  count($data) >0){
                $this->_data["response"] = "success" ;
                $this->_data["data"] = $data;
            }else{
                $this->_data["response"] = "error" ;
            }
        }else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
    }
    
    
    function getGuestRequestByPermit_post()
    {
        $postdata = file_get_contents("php://input");
        $parm = json_decode($postdata, true);
        
        
        if (isset($parm["permitNumber"])  && $parm["permitNumber"]!= "")
        {
            $PermitNumber =$parm["permitNumber"];
            
            $data    = $this->Dta_model->getGuestRequestByPermit($PermitNumber);
            if(is_array($data) && count($data) > 0)
            {
                $this->_data['response'] = "success";
                $this->_data['data'] = $data;
            }else
            {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "No record found";
            }
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        $this->output($this->_data);
        
    }
    
    
    /***  Complaint New Updates 2024-12-25***/
    
    
    
    function getComplaintCloserReason_get()
    {
        $data  = $this->Sql_model->get_table_colums("complaint_closer_reason", "*");
        if(is_array($data) && count($data)>0)
        {
            $this->_data['response'] = "success";
            $this->_data['data'] =  $data;
        }
        else
        {
            $this->_data['response'] = "error";
        }
        $this->output($this->_data);
    }
    
    
    /*
     * Sprint 53
     * 2025-06-20
     * unlicensed, Freezone and Freelancer inspection update
     * */
    function getUnlicensedOrfreezoneestablishments_post()
    {
        
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        $parameters = array();
        
        
        if(isset($data["company_name"]) && trim($data["company_name"])!= "")
        {
            $parameters["company_name"] = customSanitize(trim($data["company_name"]));
        }
        
        if(isset($data["license_no"]) && trim($data["license_no"])!= "")
        {
            $parameters["license_no"] = customSanitize(trim($data["license_no"]));
        }
        
        if(isset($data["alternative_number"]) && trim($data["alternative_number"])!= "")
        {
            $parameters["alternative_number"] = customSanitize(trim($data["alternative_number"]));
        }
        
        if(isset($data["type"]) && trim($data["type"])!= "")
        {
            $parameters["type"] = customSanitize(trim($data["type"]));
        }
        
        
        
        $data = $this->Freezone_model->searchEstablishment($parameters);
        
        if(is_array($data) && count($data) > 0)
        {
            $this->_data["response"] = "success";
            $this->_data["data"] =  $data;
        }else{
            $this->_data["response"]= "error";
        }
        
        
        $this->output($this->_data);
        
    }
    
    
    function getUnlicenseorFreezoneEstablishmentViolationHistory_post()
    {
        
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        $parameters = array();
        
        
        if(isset($data["company_name"]) && trim($data["company_name"])!= "")
        {
            $parameters["company_name"] = customSanitize(trim($data["company_name"]));
        }
        
        if(isset($data["license_no"]) && trim($data["license_no"])!= "")
        {
            $parameters["license_no"] = customSanitize(trim($data["license_no"]));
        }
        
        if(isset($data["alternative_number"]) && trim($data["alternative_number"])!= "")
        {
            $parameters["alternative_number"] = customSanitize(trim($data["alternative_number"]));
        }
        
        
        
        
        $data = $this->Freezone_model->getViolationForEstablishments($parameters);
        
        if(is_array($data) && count($data) > 0)
        {
            $this->_data["response"] = "success";
            $this->_data["data"] =  $data;
        }else{
            $this->_data["response"]= "error";
        }
        
        
        $this->output($this->_data);
        
    }
    
    function registerFzOrUlestablishment_post()
    {
        
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        $parameters = array();
        
        
        
        if(isset($data["company_name"]) && trim($data["company_name"])!= ""
            && isset($data["company_name_arabic"]) && trim($data["company_name_arabic"])!= ""
            && isset($data["company_type"]) && trim($data["company_type"])!= "")
        {
            
            $activityCodeList = array();
            $company_type =  (isset($data["company_type"]) && trim($data["company_type"])!= "")?  customSanitize(trim($data["company_type"])):"";
            $company_name =  (isset($data["company_name"]) && trim($data["company_name"])!= "")?  customSanitize(trim($data["company_name"])):"";
            $company_name_arabic =  (isset($data["company_name_arabic"]) && trim($data["company_name_arabic"])!= "")?  customSanitize(trim($data["company_name_arabic"])):"";
            $phono_no =  (isset($data["phono_no"]) && trim($data["phono_no"])!= "")?  customSanitize(trim($data["phono_no"])):"";
            $email =  (isset($data["email"]) && trim($data["email"])!= "")?  customSanitize(trim($data["email"])):"";
            $activity_codes =  (isset($data["activity_codes"]) && trim($data["activity_codes"])!= "")?  customSanitize(trim($data["activity_codes"])):"";
            $address =  (isset($data["address"]) && trim($data["address"])!= "")?  customSanitize(trim($data["address"])):"";
            $latitude =  (isset($data["latitude"]) && trim($data["latitude"])!= "")?  customSanitize(trim($data["latitude"])):0;
            $longitude =  (isset($data["longitude"]) && trim($data["longitude"])!= "")? customSanitize(trim($data["longitude"])):0;
            $license_number =  (isset($data["license_number"]) && trim($data["license_number"])!= "")?  customSanitize(trim($data["license_number"])):"";
            $license_issue_date =  (isset($data["license_issue_date"]) && trim($data["license_issue_date"])!= "" && validateDate($data["license_issue_date"]))?  customSanitize(trim($data["license_issue_date"])):"";
            $license_expiry_date =  (isset($data["license_expiry_date"]) && trim($data["license_expiry_date"])!= "" && validateDate($data["license_expiry_date"]))?  customSanitize(trim($data["license_expiry_date"])):"";
            $zone_id =  (isset($data["zone_id"]) && trim($data["zone_id"])!= "" && is_numeric($data["zone_id"]))?  customSanitize(trim($data["zone_id"])):0;
            $inspId =  (isset($data["inspectorID"]) && trim($data["inspectorID"])!= "" && validateUuid($data["inspectorID"]))? $data["inspectorID"] :"";
            $categoryID =  (isset($data["categoryId"]) && trim($data["categoryId"])!= "" && is_numeric($data["categoryId"]))?  customSanitize(trim($data["categoryId"])):0;
            $inspectorId = 0;
            
            if($inspId != "" )
            {
                $inspectorId =  $this->getInspectorIdByUuid($inspId);
            }
            
            
            
            $parameters["company_name"] =  $company_name;
            $parameters["company_name_arabic"] =  $company_name_arabic;
            $parameters["address"] =  $address;
            $parameters["phone_no"] =  $phono_no;
            $parameters["email_address"] =  $email;
            $parameters["latitude"] =  $latitude;
            $parameters["longitude"] =  $longitude;
            $parameters["establishment_type"] = ($company_type == "free_zone")?"free_zone":"Unlicensed";
            
            if($zone_id!= "" && $zone_id > 0)
            {
                $parameters["zone_id"] = $zone_id;
            }
            
            
            
            if($license_number!= "")
            {
                $parameters["license_info"] =  $license_number;
            }
            
            if($license_issue_date!= "")
            {
                $parameters["license_issue_date"] =  $license_issue_date;
            }
            
            if($license_expiry_date!= "")
            {
                $parameters["license_expire_date"] =  $license_expiry_date;
            }
            
            if($activity_codes!= "")
            {
                $activityCodeList = explode(",", $activity_codes);
                
            }
            
            
            $companyDetails = array();
            $clauseQuery =  "";
            if($company_type == "free_zone")
            {
                $clauseQuery = "  where company_name = N'".$company_name."' AND  company_name_arabic = N'".$company_name_arabic."' AND  license_info = '".$license_number."'";
                $companyDetails = $this->Sql_model->get_table_colums("companies", "id",  $clauseQuery, true);
            }else {
                $clauseQuery = " where company_name = N'".$company_name."' AND  company_name_arabic = N'".$company_name_arabic."'";
                
                $companyDetails = $this->Sql_model->get_table_colums("companies", "id",  $clauseQuery, true);
            }
            
            
            
            $company_id = 0;
            
            if(isset($companyDetails["id"]) && $companyDetails["id"]!= "" && $companyDetails["id"] > 0)
            {
                $company_id =  $companyDetails["id"];
            }
            
            if($company_id > 0)
            {
                $this->Sql_model->updateRecord('companies', $parameters, array('id' =>$company_id));
            }else
            {
                $parameters["sync_with_vms"] = 0;
                $company_id = $this->Sql_model->insertRecord('companies', $parameters);
            }
            
            
            if($company_id!= "" && is_numeric($company_id) && $company_id > 0)
            {
                
                if(is_array($activityCodeList) && count($activityCodeList) > 0)
                {
                    foreach ( $activityCodeList as $activityId)
                    {
                        
                        $acData = $this->Sql_model->get_table_colums("company_activity_code", "id",  " WHERE company_id = ".$company_id." AND activity_id = ".$activityId."", true);
                        if(!isset($acData["id"]))
                        {
                            $this->Sql_model->insertRecord('company_activity_code', array("company_id"=>$company_id, "activity_id"=>$activityId));
                        }
                        
                    }
                    
                }
                
                
                if($inspectorId > 0 && $categoryID > 0)
                {
                    
                    $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryID.'', true);
                    
                    if($categoryID > 0 && isset($listData["id"]) && $listData["id"]!= "")
                    {
                        $inspection_type =  "single-task";
                        $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
                        $taskFields = array('company_id'=>$company_id, 'list_id'=>$listData["id"],
                            'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()),
                            'priority'=>3, 'created_by'=>'admin', 'started_time'=>date('Y-m-d h:i:s', time()), 'task_status'=>'started', 'inspection_type'=>$inspection_type );
                        
                        
                        $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorId."", true);
                        
                        if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                            $taskFields["group_id"] = $inspectorGroupData["group_id"];
                        }
                        
                        
                        if(is_array($taskType) && isset($taskType['id'])){
                            $taskFields['inspection_type_id'] = $taskType['id'];
                        }
                        
                        
                        
                        $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                        
                        if ($task_id && $task_id > 0) {
                            
                            
                            $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
                            
                            $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));
                            
                            
                            $this->_data['response'] = "success";
                            $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
                            
                        } else {
                            $this->_data['response'] = "error";
                            $this->_data['msg'] = "Could not create task";
                        }
                        
                        
                    }
                    else
                    {
                        $this->_data['response'] = "error";
                        $this->_data['msg'] = "No question list found";
                    }
                    
                    // $this->_data["response"] = "success";
                    //$this->_data["data"] =  $data;
                }else
                {
                    $this->_data["response"]= "error";
                    $this->_data['msg'] = "Inspetcor Id or category id is missing";
                }
                
                //  $data  = $this->Sql_model->get_table_colums("companies", "id , company_name, company_name_arabic,license_info , license_issue_date, license_expire_date, [address],   phone_no, email_address , latitude, longitude", " WHERE id = ".$company_id."", true);
                
                // $acList  = $this->Freezone_model->getCompanyAcById($company_id);
                //$data["activityCodeList"] = $acList;
                
                
                // $this->_data["response"]= "error";
            }
        }else
        {
            $this->_data["response"]= "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }
        
        $this->output($this->_data);
        
    }
    
    function getActivityList_post()
    {
        $data = $this->Freezone_model->getDETActivityCodeList();
        
        if(is_array($data) && count($data)>0)
        {
            $this->_data["response"] = "success";
            $this->_data["data"] = $data;
        }
        else
        {
            $this->_data["response"] = "error";
        }
        $this->output($this->_data);
    }
    
    
    
    function getFreezoneZones_post()
    {
        $data  = $this->Sql_model->get_table_colums("freezone_zones", "*");
        
        
        if(is_array($data) && count($data)>0)
        {
            $this->_data["response"] = "success";
            $this->_data["data"] = $data;
        }
        else
        {
            $this->_data["response"] = "error";
        }
        $this->output($this->_data);
    }
    
    
    function getIndividualsListing_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        
        $parameters = array();
        
        $parameters["driverNumber"] =  (isset( $data["driverNumber"] ) && $data["driverNumber"] != "")?customSanitize( $data["driverNumber"]):"";
        $parameters["driverName"] =  (isset( $data["driverName"] ) && $data["driverName"] != "")?customSanitize( $data["driverName"]):"";
        
        
        $data  = $this->Freelance_driver_model->searchIndividuals($parameters);
        
        
        if(is_array($data) && count($data)>0)
        {
            $this->_data["response"] = "success";
            $this->_data["data"] = $data;
        }
        else
        {
            $this->_data["response"] = "error";
        }
        $this->output($this->_data);
    }
    
    
    function getIndividualViolationHistory_post()
    {
        
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);
        $parameters = array();
        
        
        if(isset($data["driverId"]) && trim($data["driverId"])!= "" && is_numeric($data["driverId"]) && $data["driverId"] > 0)
        {
            $parameters["driverId"] = customSanitize(trim($data["driverId"]));
        }
        
        
        $data = $this->Freezone_model->getViolationForIndividuals($parameters);
        
        if(is_array($data) && count($data) > 0)
        {
            $this->_data["response"] = "success";
            $this->_data["data"] =  $data;
        }else{
            $this->_data["response"]= "error";
        }
        
        
        $this->output($this->_data);
        
    }
    
    
    
    
}