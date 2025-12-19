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
        $this->load->library("functions");

        $this->load->model("Permits_info_model");

        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        // $this->methods['RequestForViolationMoreInfo_post']['limit'] = 10000; // 100000 requests per hour per user/key
        //$this->methods['PushInspectionUpdates_post']['limit'] = 10000; // 100000 requests per hour per user/key

    }



    public function index()
    {
        $this->output(array('message'=>'welcome'));
    }

    function loginInspector_get()
    {
        if ($this->input->get('username', true) && $this->input->get('password', true)) {
            $username = $this->input->get('username', true);
            $password = $this->input->get('password', true);
            $data = $this->User_model->loginInspector($username, $password);

            if (is_array($data) && count($data) > 0) {
                $this->_data['response'] = "success";
                $this->_data['data'] = $data;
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

        if ($this->input->get('inspector_id', true) && is_numeric($this->input->get('inspector_id', true)) && $this->input->get('latitude', true) && $this->input->get('longitude', true) ) {
            $inspector_id = $this->input->get('inspector_id', true);
            $latitude = $this->input->get('latitude', true);
            $longitude = $this->input->get('longitude', true);

            if ($this->Sql_model->updateRecord('inspectors', array('latitude' => $latitude, 'longitude' => $longitude, "last_location_datetime"=>date("Y-m-d H:i:s", time())), array('id' => $inspector_id))) {
                $this->_data['response'] = "success";
                // $this->_data['data'] = $this->Sql_model->get_table_colums('inspectors', '');
            } else {
                $this->_data['response'] = "error";
                $this->_data['msg'] = "Not updated";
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
        if ($this->input->get('inspector_id', true) && is_numeric($this->input->get('inspector_id', true))) {
            $inspector_id = $this->input->get('inspector_id', true);

            $this->User_model->updateTaskStartedStatus($inspector_id, "started");
            $this->Sql_model->updateRecord("inspectors", array("status"=>"Active"), array("id"=>$inspector_id, "status"=>"inspecting"));

            $from_date = (isset($_GET["from_date"]) && $_GET["from_date"]!="")? $this->input->get('from_date', true):"";
            $to_date = (isset($_GET["to_date"]) && $_GET["to_date"]!="")? $this->input->get('to_date', true):"";
            $order_by = (isset($_GET["order_by"]) && $_GET["order_by"]!="")?$this->input->get("order_by", true):"";
            $order_lang = (isset($_GET["order_lang"]) && $_GET["order_lang"]!="")?$this->input->get("order_lang", true):"eng";
            $area_id = (isset($_GET["area_id"]) && $_GET["area_id"]!="")?$this->input->get("area_id", true):"";

            $parameters = array("inspectorID"=>$inspector_id, "from_date"=>$from_date, "to_date"=>$to_date, 'order_by'=>$order_by, "order_lang"=>$order_lang, "area_id"=>$area_id);


            $data = $this->User_model->getinspectortasklists($parameters);

            $zoneStartDate = ($from_date!="")?$from_date:date("Y-m-d", time());
            $zoneAssignment = $this->User_model->getInspectorZoneAssignment(array("inspectorID"=>$inspector_id, "status"=>"notstarted", "start_date"=>$zoneStartDate, "end_date"=>$to_date));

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

            if($inspector_id!="" && !is_numeric($inspector_id))
            {
                $go_flag = false;
            }

            if($go_flag)
            {

                $companyData = $this->Sql_model->get_table_colums("tasks", "company_id, parent_task_id", " WHERE id=".$task_id."", true);
                if ($this->input->get('show_result', true) && $this->input->get('show_result', true) == 1) {
                    $get_result = "yes";
                    $data = $this->User_model->get_list_questions($list_id, $task_id);
                }
                else
                {
                    $parentID = "";

                    //$this->input->get('parent_task_id', true);

                    if($this->input->get('parent_task_id', true))
                    {
                        $parentID = $this->input->get('parent_task_id', true);
                    }

                    $data = $this->User_model->get_list_questions($list_id, $parentID);
                }

                if (is_array($data) && count($data) > 0) {
                    $this->_data['response'] = "success";
                    $this->_data['data'] = $data;

                    if(!isset($_GET["state"])){
                        $this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d H:i:s', time())), array('id' => $task_id));
                        $this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspector_id));

                    }


                    //set inpector status for inspecting task

                    $InstaskRecord = $this->Sql_model->get_table_colums("inspector_current_task", "id", " WHERE inspectorID=".$inspector_id."", true);

                    if(is_array($InstaskRecord) && count($InstaskRecord)>0)
                    {
                        $this->Sql_model->updateRecord('inspector_current_task', array("companyID"=>$companyData["company_id"]), array('id'=>$InstaskRecord["id"]));
                    }
                    else
                    {
                        $this->Sql_model->insertRecord('inspector_current_task', array("companyID"=>$companyData["company_id"], "inspectorID"=>$inspector_id));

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
    function saveSurveyTaskQuestions_post()
    {

        $expectedViolations = array();
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);

        if(isset($data['task_id'])  && is_numeric($data['task_id']) && isset($data['inspector_id'])  && is_numeric($data['inspector_id']) && isset($data['servey_questions']) && is_array($data['servey_questions']))
        {
            //violation array
            $task_id = $data['task_id'];
            $inspector_id = $data['inspector_id'];
            $servey_questions = $data['servey_questions'];
            $task_duration = $data['task_duration'];

            $pro_name = isset($data['pro_name'])?$data['pro_name']:"";
            $pro_email = isset($data['pro_email'])?$data['pro_email']:"";
            $pro_contact_no = isset($data['pro_contact_no'])?$data['pro_contact_no']:"";
            $contact_designation = isset($data['contact_designation'])?$data['contact_designation']:"";
            $contact_provider_name = isset($data['contact_provider_name'])?$data['contact_provider_name']:"";
            $contact_provided_by = isset($data['contact_provided_by'])?$data['contact_provided_by']:"";
            $makani_no = isset($data['makani_no'])?$data['makani_no']:"";
            $groupID = "";

            $subVenueID = (isset($data["subvenue_id"]) && $data["subvenue_id"]!="")?$data["subvenue_id"]:"";

             $zoneID = (isset($data["zone_id"]) && $data["zone_id"]!="")?$data["zone_id"]:"";



            $company_id  = $data['company_id'];
            $company_lat = $data['company_lat'];
            $company_long = $data['company_long'];
            $list_id = $data['list_id'];
            $offline_identifier = 0;
            $completed_datetime = time();


            $extraEmails = "";
            $externalNotes = "";

            if(isset($data["extraEmails"]) && $data["extraEmails"]!=""){
                $extraEmails = $data["extraEmails"];
            }

            if(isset($data["externalNotes"]) && $data["externalNotes"]!=""){
                $externalNotes = $data["externalNotes"];
            }

            if(isset($data['offline_identifier'])){
                $offline_identifier = ($data['offline_identifier']);
            }

            if(isset($data['completed_datetime'])){
                $completed_datetime = ($data['completed_datetime']/1000);
            }

            if($inspector_id!=""){
                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspector_id."", true);
                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                    $groupID = $inspectorGroupData["group_id"];
                }
            }


            //$start_date_time= $data['start_date_time'];


            if($task_id==0)
            {

                //$date = date('Y-m-d H:00', strtotime("+".$days." days"));
                $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);

                $taskFields = array('company_id'=>$company_id, 'list_id'=>$list_id,
                    'due_date'=>date("Y-m-d H:i", time()), 'start_date_time'=>date("Y-m-d H:i", time()), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date("Y-m-d H:i", time()), 'task_status'=>'completed',
                    "inspection_type"=>"single-task", "inspection_type_id"=>$taskType["id"]
                );

                if($groupID!=""){
                    $taskFields["group_id"] = $groupID;
                }

               /* if($inspector_id!=""){
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspector_id."", true);

                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $taskFields["group_id"] = $inspectorGroupData["group_id"];
                        $groupID = $taskFields["group_id"];
                    }
                }*/




                if( isset($subVenueID) && $subVenueID!=""){
                    $taskFields["is_subvenue_task"] =  1;
                }

                $task_id =  $this->Sql_model->insertRecord('tasks', $taskFields);
                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspector_id));


                if(isset($subVenueID) && $subVenueID!=""){
                    $this->Sql_model->insertRecord("subvenues_tasks", array("taskID"=>$task_id, "subVenueID"=>$subVenueID));
                }


            }

            if(isset($task_id) && $task_id >0 &&  isset($zoneID) && $zoneID >0){

                $zoneTasks = $this->Sql_model->get_table_colums("zone_tasks", "id", " WHERE taskID= ".$task_id." AND zoneID=".$zoneID."", true);
                if(!isset($zoneTasks["id"])){
                    $this->Sql_model->insertRecord("zone_tasks", array("taskID"=>$task_id, "zoneID"=>$zoneID));
                }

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


            $inspectionData = $this->Sql_model->get_table_colums('tasks', '*', ' WHERE id='.$task_id.'', true);
            // $inspector_earned_points = $total_points['points_for_inspector'];
            //$company_earned_points = $total_points['points_for_company'];
            $violation_flag = false;
            $auditor_id =  "";
            $is_audit = "";
            if(isset($data['audit_id']) && $data['audit_id']!="" && $data['audit_id']>0)
            {
                $auditor_id =  $data['audit_id'];
            }

            if (isset($data['is_audit']) && $data['is_audit'] == "yes") {
                //$this->Sql_model->deleteRecord('results', array('task_id'=>$task_id));
                //$this->Sql_model->deleteRecord('violation_history', array('task_id'=>$task_id));
                //$this->Sql_model->deleteRecord('warnings', array('task_id'=>$task_id));
                $is_audit = "yes";
            }


            // save Makani

            if($makani_no!="")
            {
                $makaniData  = $this->Sql_model->get_table_colums("makani", "id", " WHERE makani_no='".$makani_no."'  AND companyID=".$company_id."", true);
                if(!isset($makaniData["id"])){
                    $this->Sql_model->insertRecord("makani", array("makani_no"=>$makani_no, "companyID"=>$company_id));
                }
            }


            foreach($servey_questions as $question)
            {

                //$question['question_id']
                $questionRecord = $this->Sql_model->get_table_colums("results", "id", " WHERE question_id = ".$question["question_id"]." AND task_id = ".$task_id."", true);
                if(!isset($questionRecord['id']))
                {
                    $violation_id = 0;
                    $media = "";
                    $request_to_attend = "";
                    $request_date = "";
                    $warning = "";
                    $date_to_come= "";


                    $violation_code =  $this->Sql_model->get_table_colums('question_extra_option', 'violation_id', ' WHERE id='.$question['extra_option_id'].'', true);
                    if($violation_code['violation_id']!="" && $violation_code['violation_id']>0)
                    {
                        $company_earned_points = 0;
                        $violation_id = $violation_code['violation_id'];

                        $violation_flag =  true;
                    }
                    if(isset($question['media']) && $question['media']!="" )
                    {
                        $media = explode(',', $question['media']);
                    }

                    if(isset($question['date']) && $question['date']!="")
                    {
                        $request_to_attend =  $question['date'];
                    }

                    if($request_to_attend!="")
                    {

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

                        if($inspectionData["parent_task_id"] <=0)
                        {
                            $questionFollowUp = $this->Sql_model->get_table_colums("questions", "followup_period", " WHERE id = ".$question['question_id']." AND is_followup = 1 ", true);
                            if(is_array($questionFollowUp) && count($questionFollowUp)>0)
                            {
                                $followUp[] =  $questionFollowUp["followup_period"];
                            }

                        }

                    }

                    if ($request_date != "") {
                        $request_array = array('company_id' => $inspectionData['company_id'], 'attend_date' => $request_date, 'task_id'=>$task_id, 'list_id'=>$inspectionData['list_id'], 'inspector_id'=>$inspector_id, 'request_status'=>'approved');
                        $this->Sql_model->insertRecord('request_to_attent',$request_array);
                    }


                    if ($warning != "") {
                        $warning_array = array('company_id' => $inspectionData['company_id'], 'warning_duration' => $warning, 'task_id'=>$task_id, 'list_id'=>$inspectionData['list_id'], 'inspector_id'=>$inspector_id, 'question_id'=>$question['question_id'], 'result_id'=>$result_id);
                        $this->Sql_model->insertRecord('warnings',$warning_array);
                        $violation_flag =  true;
                    }
                    if (is_array($media) && count($media) > 0) {
                        foreach ($media as $media_id) {
                            $this->Sql_model->insertRecord('user_uploaded_media', array('media_id' => $media_id, 'result_id' => $result_id));
                        }
                    }


                }
                else
                {
                    $violation_code =  $this->Sql_model->get_table_colums('question_extra_option', 'violation_id', ' WHERE id='.$question['extra_option_id'].'', true);
                    if($violation_code['violation_id']!="" && $violation_code['violation_id']>0)
                    {
                        if($inspectionData["parent_task_id"] <=0)
                        {
                            $questionFollowUp = $this->Sql_model->get_table_colums("questions", "followup_period", " WHERE id = ".$question['question_id']." AND is_followup = 1 ", true);
                            if(is_array($questionFollowUp) && count($questionFollowUp)>0)
                            {
                                $followUp[] =  $questionFollowUp["followup_period"];
                            }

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


            $company = $this->Sql_model->get_table_colums("companies", "id, license_info , sync_with_vms, company_name, company_name_arabic", " WHERE id= ".$company_id."" , true);


            $company_fields = array('pro_name'=>$pro_name, 'pro_email'=>$pro_email, 'pro_contact_no'=>$pro_contact_no, 'contact_provider_name'=>$contact_provider_name);
            if($contact_provided_by > 0){
                $company_fields["contact_provided_by"] =  $contact_provided_by;
            }

            if(isset($extraEmails) && $extraEmails!="")
            {
                $company_fields["extra_email"] =  $extraEmails;
            }

            if($contact_designation > 0){
                $company_fields["contact_designation"] =  $contact_designation;
            }

            //'contact_provided_by'=>$contact_provided_by
            //'contact_designation'=>$contact_designation,

            if($company_lat!="" && $company_long!="" && $company_lat > 0  && $company_long > 0 ){
                $company_fields["latitude"]= $company_lat;
                $company_fields["longitude"]= $company_long;
            }

            //'completed_date'=>date('Y-m-d H:i:s', $completed_datetime),
            //only push completed date time it is first time
            $task_fields = array('task_status'=>$status, 'task_duration'=>$task_duration, "manager_signiture"=>$manager_signiture, "waiting_for_audit"=>$is_waiting_for_audit, "offline_identifier"=>$offline_identifier);

            if($inspectionData["inspection_type"] == "single-task")
            {
                $task_fields["completed_date"]=date('Y-m-d H:i:s', $completed_datetime);
            }
            else if($inspectionData["inspection_type"] == "co-inspection" && ( $inspectionData["completed_date"]=="" || $inspectionData["completed_date"]==NULL))
            {
                $task_fields["completed_date"]=date('Y-m-d H:i:s', $completed_datetime);
            }

            if(isset($externalNotes) && $externalNotes!=""){
                $task_fields["externalNotes"] = $externalNotes;
            }

            $onWayData = $this->Sql_model->get_table_colums('inspector_current_task', '*', " WHERE inspectorID = ".$inspector_id." AND taskID = ".$task_id."", true);

            $InspectionNotes = array("taskID"=>$task_id, "inspectorID"=>$inspector_id, "taskNotes"=>$inspector_comments, "taskDuration"=>$task_duration, "startDateTime"=>date("Y-m-d H:i:s", ($completed_datetime-$task_duration)), "completedDateTime"=>date("Y-m-d H:i:s", time()));
            if($inspector_signiture!="")
            {
                $InspectionNotes["inspectorSigniture"] = $inspector_signiture;
            }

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

                    /**.......*/

                    $taskData = $this->User_model->getTaskDetailByID($task_id);
                    $expectedViolations = $this->User_model->getTaskViolationHistory($task_id);
                    $inspectorData = $this->Sql_model->get_table_colums("inspectors", " employee_id , first_name", " WHERE id = ".$inspector_id."", true);

                    if(is_array($expectedViolations) && count($expectedViolations)>0)
                    {
                        //commit vms untill vms add new add inspection functionality
                        $activityCode = 551006;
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
                            "Activity_Arb"=>$activityNameArb, "InspectionDate"=>date("Y-m-d H:i:s", time()), "alternativeNumber"=>"", "vioaltionData"=>$expectedViolations,  "Comment"=>$externalNotes);

                        $vmsResponse = array();

                        if($inspectionData["inspection_type"] == "co-inspection") {
                            $vmsResponse = $this->Vms_model->InsertCoInspectionDetails($vmsFields) ;
                        }else{
                            $vmsResponse = $this->Vms_model->InsertInspectionDetails($vmsFields) ;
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



                //sub venue
                if(isset($subVenueID) && $subVenueID!=""){
                    $subVenueData = $this->Sql_model->get_table_colums("subvenues", "subVenue, establishmentID", " WHERE id = ".$subVenueID."", true);

                    $subVenueField = array("licenseNo"=>$company["license_info"], "companyID"=>$company["id"], "subVenue"=>$subVenueData["subVenue"]);
                    $request = json_encode(array("SubVenues" => $subVenueField, "Type"=>"SubVenue"));
                    $this->Sql_model->insertRecord("epermit_queue", array("request"=>$request));

                }


            }


            $task_fields["list_id"] = $list_id;
            $this->Sql_model->updateRecord('tasks',$task_fields, array('id'=>$task_id));
            $this->Sql_model->updateRecord('companies',$company_fields, array('id'=>$company_id));
            //$this->Sql_model->insertRecord('inspection_notes',$InspectionNotes);

            $inspectionNotesData = $this->Sql_model->get_table_colums("inspection_notes", "id", " WHERE taskID=".$task_id." AND inspectorID=".$inspector_id."", true);

            if(isset($inspectionNotesData["id"])  && $inspectionNotesData["id"]!=""){
                $this->Sql_model->updateRecord('inspection_notes',$InspectionNotes, array("id"=>$inspectionNotesData["id"]));
            }else{
                $this->Sql_model->insertRecord('inspection_notes',$InspectionNotes);
            }

            $this->_data["response"] = "success";
        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }

        $this->output($this->_data);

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


            if($email!="")
            {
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

                $taskEmailTime = $this->Sql_model->get_table_colums("tasks", "completed_date", " WHERE id=".$task_id."", true);
                $this->_data["emailDateTime"] = time();

                if(isset($taskEmailTime["completed_date"]) && $taskEmailTime["completed_date"]!=""){
                    $this->_data["emailDateTime"]  = $taskEmailTime["completed_date"];
                }



                $this->load->library('email');

                $this->_data["taskID"] = $task_id;
                $subject = "Violation report - Dubai Tourism -  تقرير مخالفة- دائرة السياحة والتسويق التجاري";
                $message =$this->load->view($selected_page,$this->_data,TRUE);


                file_put_contents(FILE_SERVER_PATH.$task_id.".html", $message);


                if(isset($extraEmails) && $extraEmails!=""){
                    $email.= ",".$extraEmails;
                }

                $result = $this->email
                    ->from("no-reply@dubaitourism.ae")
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


            $this->Vms_model->UploadDocumentRec($expectedViolations);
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

    function activeInactiveInspector_get()
    {
        if ($this->input->get('inspector_id', true) && is_numeric($this->input->get('inspector_id', true)) && $this->input->get('status', true)) {
            $latitude = "";
            $longitude = "";
            $comment = "";

            $inspector_id = $this->input->get('inspector_id', true);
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
    function getInspectorCompletedTasksList_get()
    {
        if ($this->input->get('inspector_id', true) && is_numeric($this->input->get('inspector_id', true))) {

            $inspector_id = $this->input->get('inspector_id', true);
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
    function saveMedia_post()
    {

        if (isset($_FILES['media'])) {
            $path_parts = pathinfo($_FILES["media"]["name"]);
            $media_type = 'audio';
            $picture = "";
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
        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }
        $this->output($this->_data, false);

       // $this->output($this->_data);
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
        if ($this->input->get('inspector_id', true) && is_numeric($this->input->get('inspector_id', true))) {

            $start_date = date('Y-m-d',strtotime("-1 days"));
            $end_date = date('Y-m-d',time());
            $type = $this->input->get('type', true);
            $inspector_id = $this->input->get('inspector_id', true);
            $area_id = (isset($_GET["area_id"]) && $_GET["area_id"]!="")?$this->input->get("area_id", true):"";
            $zone_id = (isset($_GET["zone_id"]) && $_GET["zone_id"]!="")?$this->input->get("zone_id", true):"";
             $assigned_zone_id = (isset($_GET["assigned_zone_id"]) && $_GET["assigned_zone_id"]!="")?$this->input->get("assigned_zone_id", true):"";


            if(isset($_GET['start_date']) && isset($_GET['end_date']))
            {
                $start_date = $this->input->get('start_date', true);
                $end_date   = $this->input->get('end_date', true);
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
                $zoneAssignment = $this->User_model->getInspectorZoneAssignment(array("inspectorID"=>$inspector_id, "status"=>"completed", "zone_id"=>$zone_id, "start_date"=>$start_date, "end_date"=>$end_date, "assigned_zone_id"=>$assigned_zone_id));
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
                $status = $this->input->get('status', true);

            /* if($this->input->get('unfinished_note', true))
                 $unfinished_note = $this->input->get('unfinished_note', true);*/

            $task_id = $this->input->get('task_id', true);
            if ($this->Sql_model->updateRecord('tasks', array('task_status' => $status, 'unfinished_note'=>$unfinished_note), array('id' => $task_id))) {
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
        if ($this->input->get('task_id', true) && is_numeric($this->input->get('task_id', true)) && $this->input->get('inspector_id', true) && is_numeric($this->input->get('inspector_id', true))) {

            $task_id = $this->input->get('task_id', true);
            $inspector_id = $this->input->get('inspector_id', true);
            $unfinished_note = $this->input->get('unfinished_note', true);
            $unfinished_reason = $this->input->get('unfinished_reason', true);
            //IMS-290, mark close company
            $company_id = (isset($_GET["company_id"]) && trim($_GET["company_id"])!="")?trim($this->input->get('company_id', true)):"";
            $is_closed = (isset($_GET["is_closed"]) && trim($_GET["is_closed"])!="")?trim($this->input->get('is_closed', true)):"";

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
        if ($this->input->get('task_id', true) && is_numeric($this->input->get('task_id', true)) && $this->input->get('inspector_id', true) && is_numeric($this->input->get('inspector_id', true))) {

            $status = "on_way";
            if($this->input->get('status', true))
                $status = $this->input->get('status', true);

            $task_id = $this->input->get('task_id', true);
            $inspector_id = $this->input->get('inspector_id', true);
            $latitude = $this->input->get('latitude', true);
            $longitude = $this->input->get('longitude', true);
            $timestamp = $this->input->get('timestamp', true);

            $companyData = $this->Sql_model->get_table_colums("tasks", "company_id", " WHERE id=".$task_id."", true);

            $inspector_fields = array('status'=>$status, 'latitude'=>$latitude, 'longitude'=>$longitude, 'on_way_timestamp'=>date('Y-m-d h:i:s',$timestamp));

            if ($this->Sql_model->updateRecord('inspectors', $inspector_fields, array('id'=>$inspector_id))) {


                $this->Sql_model->updateRecord('tasks', array("task_status"=>$status), array('id'=>$task_id));
                $InstaskRecord = $this->Sql_model->get_table_colums("inspector_current_task", "id", " WHERE inspectorID=".$inspector_id."", true);

                $fieldArray = array("companyID"=>$companyData["company_id"]);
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
        if ($this->input->get("inspector_id", true) && is_numeric($this->input->get("inspector_id", true)) && $this->input->get("device_token", true)) {


            $inspector_id = $this->input->get('inspector_id', true);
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
    function searchCompanies_get()
    {
        if ($this->input->get("license_no", true) && is_numeric($this->input->get("license_no", true)) || $this->input->get("company_name", true)) {

            $start_point = 0;
            $limit = 20;

            $license_no= $this->input->get("license_no", true);
            $company_name = $this->security->xss_clean($this->input->get("company_name", true));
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

    function createAdhocInspection_get()
    {
        if ($this->input->get('companyId', true)  && is_numeric($this->input->get('companyId', true) ) && $this->input->get('inspectorId', true) && is_numeric($this->input->get('inspectorId', true)) && $this->input->get('categoryId', true) && is_numeric($this->input->get('categoryId', true))) {
            $companyId = $this->input->get('companyId', true);
            $inspectorId = $this->input->get('inspectorId', true);
            $categoryId= $this->input->get('categoryId', true);
            $subVenueID = (isset($_GET["subvenue_id"]) && $_GET["subvenue_id"]!="")?$this->input->get('subvenue_id', true):"";
            $zoneID = (isset($_GET["zone_id"]) && $_GET["zone_id"]!="")?$this->input->get('zone_id', true):"";
            $subVenueArray = array();

            if($subVenueID!=""){
                $subVenueArray =  explode(",", $subVenueID);
            }

            $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryId.'', true);
            $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$companyId."", true);

            if(is_array($listData) && count($listData)>0)
            {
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

                if(is_array($taskType) && isset($taskType['id']))
                    $taskFields['inspection_type_id'] = $taskType['id'];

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
            $inspectorIds = explode(",",$this->input->get('inspectorId', true));
            $categoryId= $this->input->get('categoryId', true);
            $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryId.'', true);
            $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$companyId."", true);

            $subVenueID = (isset($_GET["subvenue_id"]) && $_GET["subvenue_id"]!="")?$this->input->get('subvenue_id', true):"";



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

                if(isset($inspectorIds[0]) && $inspectorIds[0]!=""){
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorIds[0]."", true);

                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $taskFields["group_id"] = $inspectorGroupData["group_id"];
                    }
                }


                if(  isset($subVenueID) && $subVenueID!=""){
                    $taskFields["is_subvenue_task"] =  1;
                    $taskFields["task_status"] = "notstarted";
                }


                if(is_array($taskType) && isset($taskType['id']))
                    $taskFields['inspection_type_id'] = $taskType['id'];

                if(is_array($subVenueArray) && count($subVenueArray) >0)
                {
                    $taskFlag = true;
                    foreach ($subVenueArray as $taskSubVenueID){

                        $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                        if ($task_id) {

                            if(isset($taskSubVenueID) && $taskSubVenueID!=""){
                                $this->Sql_model->insertRecord("subvenues_tasks", array("taskID"=>$task_id, "subVenueID"=>$taskSubVenueID));
                            }


                            foreach($inspectorIds as $inspectorId){
                                $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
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

                        foreach($inspectorIds as $inspectorId){
                            $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorId));
                        }
                        //$this->Sql_model->updateRecord('tasks', array('task_status' => 'started', 'started_time'=>date('Y-m-d h:i:s', time())), array('id' => $task_id));
                        //$this->Sql_model->updateRecord('inspectors', array('status' => 'inspecting'), array('id' => $inspectorId));

                        $this->_data['response'] = "success";
                        $this->_data['data'] = $this->User_model->getInspectorTaskById($task_id);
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
        if ($this->input->get('companyName', true) && $this->input->get('companyName_Arb', true) && $this->input->get('address', true) && $this->input->get('categoryID', true) && is_numeric($this->input->get('categoryID', true)) && $this->input->get('inspectorID', true) && is_numeric($this->input->get('inspectorID', true))) {
            $companyName = $this->input->get('companyName', true);
            $companyName_Arb = $this->input->get('companyName_Arb', true);
            $address = $this->input->get('address', true);
            $categoryID = $this->input->get('categoryID', true);
            $latitude = $this->input->get('latitude', true);
            $longitude = $this->input->get('longitude', true);

            $inspectorID = $this->input->get('inspectorID', true);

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
                            $this->Sql_model->insertRecord('inspector_current_task', array("companyID"=>$companyID, "inspectorID"=>$inspectorID));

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
            $companyId =$this->input->get('companyId', true);
            $licenseNo =$this->input->get('licenseNo', true);

            $this->_data  = $this->Vms_model->GetInspectionDetails($licenseNo);

        } else {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }

        $this->output($this->_data);
    }

    function getEstablishmentWarningHistory_get()
    {
        if ($this->input->get('companyId', true) && is_numeric($this->input->get('companyId', true))) {
            $companyId =$this->input->get('companyId', true);
            //$licenseNo =$this->input->get('licenseNo', true);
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
        $start =  ($this->input->get("start", true))?$this->input->get("start", true):0;
        $limit = ($this->input->get("limit", true))?$this->input->get("limit", true):1000;

        $this->_data["total_records"] =  $this->Sql_model->countRecord("companies", "id");
        $this->_data["data"] =  $this->User_model->getCompaniesByLimit($start, $limit);
        $this->output($this->_data);
    }

    function getQListDump_get()
    {
        $this->_data =  $this->User_model->getQListDump();
        $this->output($this->_data);
    }
    function testNoti_get()
    {

        $token = "15830665a46db2f70e4f7d84af756f2070bbd6eae0ca74d42cf18a4f5c2b268b";

        $res = $this->Sql_model->sendNotifications($token, "This is test notification for dtcm", 1);
        var_dump($res);
    }

    function requestToCreateNonPermitAdhocInspection_get()
    {

        if($this->input->get("company_id", true) && is_numeric($this->input->get("company_id", true)) && $this->input->get("inspector_id", true) && is_numeric($this->input->get("inspector_id")) && $this->input->get("category_id", true) && is_numeric($this->input->get("category_id")))
        {

            $company_id = $this->input->get("company_id", true) ;
            $inspector_id = $this->input->get("inspector_id", true) ;
            $category_id = $this->input->get("category_id", true) ;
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
                            ->from("no-reply@dubaitourism.ae")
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
        if($this->input->get("user_id",true) && is_numeric($this->input->get("user_id", true)))
        {
            $user_ID = $this->input->get("user_id",true);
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
        if($this->input->get("user_id", true) && is_numeric($this->input->get("user_id", true)) && $this->input->get("username", true) )
        {
            $user_ID =   $this->input->get("user_id", true);
            $username =   $this->input->get("username", true);
            $email = "";
            $EmailData = array();

            $fieldArray = array("username"=>$username);


            if($this->input->get("full_name", true)  && $this->input->get("full_name", true)!=""){
                $fieldArray["first_name"] = $this->input->get("full_name", true);
            }

            if($this->input->get("email", true)  && $this->input->get("email", true)!=""){
                $email =   $this->input->get("email", true);
                $fieldArray["email"] = $this->input->get("email", true);
                $EmailData = $this->Sql_model->get_table_colums("inspectors", "id", " WHERE  email = '".$email."'  AND id != ".$user_ID."", true);

            }

            if($this->input->get("contact_no", true)  && $this->input->get("contact_no", true)!=""){
                $fieldArray["contact_no"] = $this->input->get("contact_no", true);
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
        }
        else{
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory fields are missing";
        }

        $this->output($this->_data);
    }

    function changePassword_get()
    {
        if($this->input->get("user_id", true) && is_numeric($this->input->get("user_id", true) ) && $this->input->get("old_password", true) && $this->input->get("new_password", true))
        {
            $user_id = $this->input->get("user_id", true);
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
        if($this->input->get("user_id", true) && is_numeric($this->input->get("user_id", true)) && $this->input->get("start_date", true) && $this->input->get("end_date", true))
        {
            $inactive_note = "";
            $user_ID = $this->input->get("user_id", true);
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
        if($this->input->get("user_id", true) && is_numeric($this->input->get("user_id")))
        {
            $notification_id = "";
            $user_id = $this->input->get("user_id", true) ;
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

    function getInspectorProfile_get()
    {
        if($this->input->get("user_id", true) && is_numeric($this->input->get("user_id")))
        {
            $user_ID = $this->input->get("user_id", true);
            $data = $this->User_model->getinspectordetailbyid($user_ID);

            if(is_array($data) && count($data) > 0)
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

    function getInspectorShiftInspectors_get()
    {

        if($this->input->get("inspector_id", true) && is_numeric($this->input->get("inspector_id")))
        {
            $inspector_ID = $this->input->get("inspector_id", true) ;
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
        if($this->input->get("inspector_id", true) && is_numeric($this->input->get("inspector_id")) && $this->input->get("selected_lang", true) )
        {
            $inspector_ID = $this->input->get("inspector_id", true) ;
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


        if($data["inspector_id"] && is_numeric($data["inspector_id"]) && $data["task_id"] && is_numeric($data["task_id"]) && $data["task_notes"] )
        {
            $inspector_ID = $data["inspector_id"] ;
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
        if($this->input->get("inspector_id", true) && is_numeric($this->input->get("inspector_id"))   )
        {
            $inspectorID = $this->input->get("inspector_id", true) ;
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

    function updateIncidentReport_get()
    {
        if($this->input->get("incident_id", true) && is_numeric($this->input->get("incident_id")) && $this->input->get("inspector_id", true) && is_numeric($this->input->get("inspector_id")) && $this->input->get("company_id", true) && is_numeric($this->input->get("company_id"))  )
        {
            $incidentID = $this->input->get("incident_id", true) ;
            $inspectorID = $this->input->get("inspector_id", true) ;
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
        if($this->input->get("companyName", true) && $this->input->get("inspector_id", true) && is_numeric($this->input->get("inspector_id")) )
        {
            $inspectorID = $this->input->get("inspector_id", true) ;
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

    function getPoolTasksByActivityCode_get()
    {
        if($this->input->get("activity_id", true) && is_numeric($this->input->get("activity_id", true)))
        {

            $activity_id = $this->input->get("activity_id", true);
            $start = ($this->input->get("start", true)) ? $this->input->get("start", true):0;
            $limit = ($this->input->get("limit", true)) ? $this->input->get("limit", true):20;
            $priority = ($this->input->get("priority", true)) ? $this->input->get("priority", true):"";

            //$poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);

            $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="")?  $this->input->get("inspectorID", true):"";

            $parameters = array("activity_id"=>$activity_id, "start"=>$start, "limit"=>$limit, "priority"=>$priority);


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

        //$poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);


        $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="")?  $this->input->get("inspectorID", true):"";


        $parameters = array("start"=>$start, "limit"=>$limit);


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

    function getActivityListByCode_get()
    {
        if($this->input->get("activity_code", true))
        {
            $activity_code = $this->input->get("activity_code", true);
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
        if($this->input->get("inspector_id", true) && is_numeric($this->input->get("inspector_id", true)) && $this->input->get("task_id", true) && is_numeric($this->input->get("task_id", true)))
        {
            $inspector_id = $this->input->get("inspector_id", true);
            $task_id = $this->input->get("task_id", true);

            $taskData =  $this->Sql_model->get_table_colums("tasks", "poolID, company_id", " WHERE id = ".$task_id."", true);




            if(isset($taskData["poolID"]) && $taskData["poolID"]!=""){

                $poolData = $this->Sql_model->get_table_colums("pool_settings", "*", " WHERE id = ".$taskData["poolID"]."", true);

                $booked_task_released = $poolData["booked_task_released"];
                $releaseDate =  date("Y-m-d",  strtotime("+".$booked_task_released." day", time()));

                if($this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspector_id, "release_date"=>$releaseDate, "grab_time"=>time())))
                {
                    $this->_data["response"] = "success";
                    $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$taskData["company_id"]."", true);
                    $this->Sql_model->insertRecord("epermit_queue",  array("request"=>json_encode(array("Licenses"=>array(array("licenseNo"=>$companyData["license_info"],"companyID"=>$companyData["id"])), "Type"=>"General"))));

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
        if($this->input->get("inspector_id", true) && is_numeric($this->input->get("inspector_id", true)))
        {
            $inspector_id = $this->input->get("inspector_id", true);
            $pooltasks = $this->Pool_model->getInspectorPoolTask($inspector_id);

            if(is_array($pooltasks) && count($pooltasks)>0)
            {
                foreach($pooltasks as $task)
                {
                    $this->Sql_model->deleteRecord("task_inspectors", array("id"=>$task["id"]));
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
            $query = $this->input->get("query", true);
            $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="")?  $this->input->get("inspectorID", true):"";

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
            $query = $this->input->get("query", true);
            $type = $this->input->get("type", true);
            // $poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
            $priority = ($this->input->get("priority", true)) ? $this->input->get("priority", true):"";
            $parameters = array( "start"=>0, "limit"=>100, "priority"=>$priority);


            $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="")?  $this->input->get("inspectorID", true):"";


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
            $radius = ($this->input->get("radius", true)/1000);
            $lat = $this->input->get("lat", true);
            $lng = $this->input->get("lng", true);
            $fetch_flag = true;
        }
        $priority = ($this->input->get("priority", true)) ? $this->input->get("priority", true):"";

        $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="")?  $this->input->get("inspectorID", true):"";


        //$poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
        $parameters = array("start"=>0, "limit"=>100, "lat"=>$lat, "lng"=>$lng, "radius"=>$radius, "priority"=>$priority);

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

    function searchPoolTaskByBySquare_get()
    {
        $fetch_flag = false;
        $swLat = "";
        $swLng = "";
        $seLat = "";
        $seLng = "";

        if($this->input->get("swLat", true) && $this->input->get("seLat", true) && $this->input->get("swLng", true) && $this->input->get("seLng", true))
        {

            $swLat= $this->input->get("swLat", true);
            $swLng = $this->input->get("swLng", true);

            $seLat= $this->input->get("seLat", true);
            $seLng = $this->input->get("seLng", true);
            $fetch_flag = true;
        }

        //$poolData = $this->Sql_model->get_table_colums('pool_settings', '*', '',  true);
        $priority = ($this->input->get("priority", true)) ? $this->input->get("priority", true):"";

        $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="")?  $this->input->get("inspectorID", true):"";


        $parameters = array( "start"=>0, "limit"=>100, "swLat"=>$swLat, "swLng"=>$swLng, "seLat"=>$seLat, "seLng"=>$seLng, "priority"=>$priority);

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
            $query = $this->input->get("query", true);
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
        if($this->input->get("inspector_id", true) && is_numeric($this->input->get("inspector_id", true)))
        {
            $parameters = array();
            $inspectorId =  $this->input->get("inspector_id", true);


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

        if($this->input->get("inspector_id", true) && is_numeric($this->input->get("inspector_id", true)))
        {
            $start_date = ($this->input->get("start_date", true))?$this->input->get("start_date", true):"";
            $end_date = ($this->input->get("end_date", true))?$this->input->get("end_date", true):"";


            $inspectorId =  $this->input->get("inspector_id", true);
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


        $parameters["PermitId"] = (isset($_GET["permit_no"]) && $_GET["permit_no"]!="" )?$this->input->get("permit_no", true):"";
        $parameters["licNumber"] = (isset($_GET["license_no"]) && $_GET["license_no"]!="" )?$this->input->get("license_no", true):"";
        $parameters["PermitType"] = (isset($_GET["permit_type"]) && $_GET["permit_type"]!="" )?$this->input->get("permit_type", true):"";
        $parameters["CompanyName"] = (isset($_GET["establishment_name"]) && $_GET["establishment_name"]!="" )?$this->input->get("establishment_name", true):"";
        // $parameters["address"] = (isset($_GET["address"]) && $_GET["address"]!="" )?$_GET["address"]:"";
        //$parameters["alternative_no"] = (isset($_GET["alternative_no"]) && $_GET["alternative_no"]!="" )?$_GET["alternative_no"]:"";
        $parameters["Issuedate"] = (isset($_GET["issue_date"]) && $_GET["issue_date"]!="" )?$this->input->get("issue_date", true):"";
        $parameters["Expirydate"] = (isset($_GET["expire_date"]) && $_GET["expire_date"]!="" )?$this->input->get("expire_date", true):"";
        $parameters["SubVenue"] = (isset($_GET["SubVenue"]) && $_GET["SubVenue"]!="" )?$this->input->get("SubVenue", true):"";
        $parameters["IncludeExpired"] = (isset($_GET["IncludeExpired"]) && $_GET["IncludeExpired"]!="" )?$this->input->get("IncludeExpired", true):"Yes";
        //In search includeExpire always will be YES
        //$parameters["IncludeExpired"] = "Yes";


        if(is_array($parameters) && count($parameters)>0){

            $data = $this->Epermit_model->getePermitForEstablishments($parameters);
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

        if($this->input->get("permitNo", true)  && $this->input->get("permitNo", true)!="" && $this->input->get("ReportID", true) && $this->input->get("ReportID", true)!="" )
        {
            $permitNo = $this->input->get("permitNo", true);
            $ReportID = $this->input->get("ReportID", true);

            $permit_url = "";
            if(file_exists(FILE_SERVER_PATH.$permitNo.".pdf") && filesize(FILE_SERVER_PATH.$permitNo.".pdf") > 0)
            {
                $permit_url = $permitNo.".pdf";
            }
            else
            {
                $downloadEpermitPDFResponse = $this->Epermit_model->getPDFByPermitNo(array("permitID"=>$permitNo, "reportID"=>$ReportID));
                if( isset($downloadEpermitPDFResponse["status"]) && $downloadEpermitPDFResponse["status"] == "success")
                {
                    $permit_url  = $downloadEpermitPDFResponse["file_path"] ;
                    $this->Sql_model->updateRecord("e_permits", array("permit_url"=>$permit_url), array("permitID"=>$permitNo, "reportID"=>$ReportID));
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

        if ($this->input->get('inspectorID', true) &&  is_numeric($this->input->get('inspectorID', true)) && $this->input->get('userID', true) &&  is_numeric($this->input->get('userID', true))) {
            $inspectorID = $this->input->get('inspectorID', true);
            $userID= $this->input->get('userID', true);
            $type= $this->input->get('type', true);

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

    function sendMessageToAdmin_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);


        if(isset($data["inspectorID"]) && is_numeric($data["inspectorID"]) &&  isset($data["userID"]) && is_numeric($data["userID"]) && isset($data["message"]) && $data["message"]!="")
        {
            $inspectorData = $this->Sql_model->get_table_colums("inspectors", "first_name", " WHERE id = ".$data["inspectorID"]."", true);

            if(is_array($inspectorData) && count($inspectorData) >0)
            {
                $filedParameters = array("senderID"=>$data["inspectorID"], "message"=>$data["message"], "senderType"=>"inspector", "senderName"=>$inspectorData["first_name"], "receiverID"=>$data["userID"], "receiverType"=>$data["type"]);
                if($this->Sql_model->insertRecord("chat_room",$filedParameters)){
                    $this->_data["response"] = "success";
                }else{
                    $this->_data["response"] = "error";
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

        if ($this->input->get('inspectorID', true) &&  is_numeric($this->input->get('inspectorID', true))) {
            $inspectorID = $this->input->get('inspectorID', true);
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
            $data = $this->User_model->get_list_questions($listID, $taskID);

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


        $whiteList = array("is_selected", "valication_code");
        $this->output($this->_data, true, $whiteList);

        //$this->output($this->_data);
        //this->get_list_questions($value['list_id'], $value['id']);
    }


    private function pushUnitInspectionToVMSByCloseTask($task_id, $inspector_id)
    {

        $taskData = $this->User_model->getTaskDetailByID($task_id);
        $expectedViolations = $this->User_model->getTaskViolationHistory($task_id);
        $inspectorData = $this->Sql_model->get_table_colums("inspectors", " employee_id , first_name", " WHERE id = ".$inspector_id."", true);


        //commit vms untill vms add new add inspection functionality
        $activityCode = 551006;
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
            "Activity_Arb"=>$activityNameArb, "InspectionDate"=>date("Y-m-d H:i:s", time()), "alternativeNumber"=>"", "vioaltionData"=>$expectedViolations, "Comment"=>taskData["externalNotes"]);


        $vmsResponse = array();
        /*
       * 2017-12-19
       * Change to send multiple inspection to vms for co-inspection
       * */
        if($taskData["inspection_type"] == "co-inspection") {
            $vmsResponse = $this->Vms_model->InsertCoInspectionDetails($vmsFields) ;
        }else{
            $vmsResponse = $this->Vms_model->InsertInspectionDetails($vmsFields) ;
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

            if($email!="")
            {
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

                $result = $this->email
                    ->from("no-reply@dubaitourism.ae")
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
    }


    /*
     * 2017-03-22
     * search drivers by name
     * */

    function searchFreelanceDriverByName_get()
    {

        if ($this->input->get('driverName', true) || $this->input->get('driverNumber', true) ) {

            $driverName = $this->input->get('driverName', true);
            $driverNumber = $this->input->get('driverNumber', true);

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

    /*
    * 2017-03-22
    * get question list by listID
    * */

    function getQuestionListByListID_get()
    {

        if ($this->input->get('listID', true) &&  is_numeric($this->input->get('listID', true))) {

            $listID = $this->input->get('listID', true);

            $data = $this->User_model->get_list_questions($listID);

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

        if(isset($data['inspector_id'])  && is_numeric($data['inspector_id']) && isset($data['servey_questions']) && is_array($data['servey_questions']))
        {
            //violation array
            $task_id = "";
            $inspector_id = $data['inspector_id'];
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

            if(isset($data["extraEmails"]) && $data["extraEmails"]!=""){
                $extraEmails = $data["extraEmails"];
            }

            if(isset($data["externalNotes"]) && $data["externalNotes"]!=""){
                $externalNotes = $data["externalNotes"];
            }



            //$pro_name = isset($data['pro_name'])?$data['pro_name']:"";
            //$pro_email = isset($data['pro_email'])?$data['pro_email']:"";
            //$pro_contact_no = isset($data['pro_contact_no'])?$data['pro_contact_no']:"";
            //$contact_designation = isset($data['contact_designation'])?$data['contact_designation']:"";
            $contact_provider_name = isset($data['contact_provider_name'])?$data['contact_provider_name']:"";
            //$contact_provided_by = isset($data['contact_provided_by'])?$data['contact_provided_by']:"";
            $list_id = $data['list_id'];
            $offline_identifier = 0;
            $completed_datetime = time();

            if(isset($data['offline_identifier'])){
                $offline_identifier = ($data['offline_identifier']);
            }

            if(isset($data['completed_datetime'])){
                $completed_datetime = ($data['completed_datetime']/1000);
            }



            //$start_date_time= $data['start_date_time'];



            //$date = date('Y-m-d H:00', strtotime("+".$days." days"));
            $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);

            $taskFields = array('list_id'=>$list_id,
                'due_date'=>date("Y-m-d H:i", time()), 'start_date_time'=>date("Y-m-d H:i", time()), 'priority'=>3, 'created_by'=>'admin', 'started_time'=>date("Y-m-d H:i", time()), 'task_status'=>'completed',
                "inspection_type"=>"single-task", "inspection_type_id"=>$taskType["id"]
            );

            if($inspector_id!=""){
                $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspector_id."", true);

                if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                    $taskFields["group_id"] = $inspectorGroupData["group_id"];
                }
            }



            $task_id =  $this->Sql_model->insertRecord('tasks', $taskFields);
            $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspector_id));


            if (isset($data['inspector_comments'])) {
                $inspector_comments = $data['inspector_comments'];
            }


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

            $InspectionNotes = array("taskID"=>$task_id, "inspectorID"=>$inspector_id, "taskNotes"=>$inspector_comments, "taskDuration"=>$task_duration, "startDateTime"=>date("Y-m-d H:i:s", ($completed_datetime-$task_duration)), "completedDateTime"=>date("Y-m-d H:i:s", time()));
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

                $taskData = $this->User_model->getTaskDetailByID($task_id, false);


                $expectedViolations = $this->User_model->getTaskViolationHistory($task_id);

                $inspectorData = $this->Sql_model->get_table_colums("inspectors", " employee_id , first_name", " WHERE id = ".$inspector_id."", true);


                if(is_array($expectedViolations) && count($expectedViolations)>0)
                {
                    //commit vms untill vms add new add inspection functionality
                    $activityCode = 551006;
                    $activityName = "Guest House";
                    $activityNameArb = "نزَل";

                    /* if(isset($taskData["activity_codes"][0]["activity_code"]))
                     {
                         $activityCode = $taskData["activity_codes"][0]["activity_code"];
                         $activityName = $taskData["activity_codes"][0]["activity_name"];
                         $activityNameArb = $taskData["activity_codes"][0]["activity_name_arabic"];
                     }*/


                    $vmsFields = array("InspectionRefNumber"=>$task_id,    "EmployeeID"=>$inspectorData["employee_id"], "InspectionTypeID"=>$taskData["ins_type_id"], "InspectorName"=>$inspectorData["first_name"],
                        "ActivityCode"=>$activityCode, "Activity"=>$activityName,
                        "Activity_Arb"=>$activityNameArb, "InspectionDate"=>date("Y-m-d H:i:s", time()), "alternativeNumber"=>"", "vioaltionData"=>$expectedViolations , 'EmiratesID'=>$emiratesID, 'PassportNumber'=>$passportNumber, 'DrivingLicense'=>$drivingLicenseNo, "PersonName"=>$fullName, "PersonName_Arb"=>$fullName_Arabic, "Comment"=>$taskData["externalNotes"]);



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



        }
        else
        {
            $this->_data['response'] = "error";
            $this->_data['msg'] = "Mandatory parameters are missing";
        }

        $this->output($this->_data);

        if(is_array($expectedViolations) && count($expectedViolations)>0){

            $designationEng = array("1"=>"Manager", "2"=>"Owner", "3"=>"PRO", "4"=>"Secretary", "5"=>"Others");
            $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");



            // $company_data  = $this->Sql_model->get_table_colums("companies", " id, pro_email,email_address, company_name, company_name_arabic,	license_info,address, phone_no  ", " WHERE id = ".$company_id."", true);

            /*  if($pro_email!=""){
                  $email =$pro_email;
              }else if($company_data["email_address"]){
                  $email = $company_data["email_address"];
              }*/

            if($email!="")
            {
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

                if(isset($extraEmails) && $extraEmails!=""){
                    $email.= ",".$extraEmails;
                }
                $result = $this->email
                    ->from("no-reply@dubaitourism.ae")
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
    }

    /*
    * 2017-04-27
    * Search companies by name or license no - both are optional
    * */

    function searchCompaniesByLicenseOrName_get()
    {
        if ($this->input->get("license_no", true) && is_numeric($this->input->get("license_no", true)) || $this->input->get("company_name", true)) {

            $license_no= $this->input->get("license_no", true);
            $company_name = $this->security->xss_clean($this->input->get("company_name", true));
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

            $license_no= $this->input->get("license_no", true);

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
        if ($this->input->get("taskIDs", true) && $this->input->get("inspectorID", true) &&  is_numeric($this->input->get("inspectorID", true))) {

             $taskIDs = $this->input->get("taskIDs", true);
             $inspectorID = $this->input->get("inspectorID", true);
             $tasks = array();
             $taskIDsForStatusUpdate = $taskIDs;

            if($taskIDs!="")
            {
                $tasks = explode(",", $taskIDs);

                if(is_array($tasks) && count($tasks) > 0)
                {
                    $this->saveQuestionListForPassTasks($tasks, $inspectorID);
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

    private function saveQuestionListForPassTasks($taskIDsForStatusUpdate, $inspectorID ){
        $task_id = array_pop($taskIDsForStatusUpdate);

        if($task_id!="")
        {


            //violation array
            $task_id = $task_id;
            $inspector_id = $inspectorID;
            //$taskData =  $this->Sql_model->get_table_colums("tasks", "list_id", " WHERE id = ".$task_id."", true);

            $inspectionData = $this->Sql_model->get_table_colums('tasks', '*', ' WHERE id='.$task_id.'', true);

            $groupID = "";

            $company_id  = $inspectionData["company_id"];
            $list_id = $inspectionData['list_id'];

            $company = $this->Sql_model->get_table_colums("companies", "*", " WHERE id= ".$company_id."" , true);


            $pro_name = $company["pro_name"];
            $pro_email = $company["pro_email"];
            $pro_contact_no = $company["pro_contact_no"];
            $contact_designation = $company["contact_designation"];
            $contact_provider_name = $company["contact_provider_name"];
            $contact_provided_by = $company["contact_provided_by"];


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

            $task_fields = array('task_status'=>$status,  "waiting_for_audit"=>$is_waiting_for_audit, 'completed_date'=>date("Y-m-d H:i:s", time()), "started_time"=>date("Y-m-d H:i:s", time()));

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

                    /**.......*/

                    $taskData = $this->User_model->getTaskDetailByID($task_id);
                    $expectedViolations = $this->User_model->getTaskViolationHistory($task_id);
                    $inspectorData = $this->Sql_model->get_table_colums("inspectors", " employee_id , first_name", " WHERE id = ".$inspector_id."", true);

                    if(is_array($expectedViolations) && count($expectedViolations)>0)
                    {
                        //commit vms untill vms add new add inspection functionality
                        $activityCode = 551006;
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
                        if($inspectionData["inspection_type"] == "co-inspection") {
                            $vmsResponse = $this->Vms_model->InsertCoInspectionDetails($vmsFields) ;
                        }else{
                            $vmsResponse = $this->Vms_model->InsertInspectionDetails($vmsFields) ;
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
            $this->Sql_model->insertRecord('inspection_notes',$InspectionNotes);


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

                if($email!="")
                {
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

                    $this->_data["taskID"] = $task_id;
                    $subject = "Violation report - Dubai Tourism -  تقرير مخالفة- دائرة السياحة والتسويق التجاري";
                    $message =$this->load->view($selected_page,$this->_data,TRUE);

                    file_put_contents(FILE_SERVER_PATH.$task_id.".html", $message);


                    if(isset($extraEmails) && $extraEmails!=""){
                        $email.= ",".$extraEmails;
                    }

                    $result = $this->email
                        ->from("no-reply@dubaitourism.ae")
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


                $this->Vms_model->UploadDocumentRec($expectedViolations);
            }

        }

        if(is_array($taskIDsForStatusUpdate) && count($taskIDsForStatusUpdate) >0)
        {
            $this->saveQuestionListForPassTasks($taskIDsForStatusUpdate, $inspectorID);
        }else{
            $this->_data['response'] = "success";
        }

        $this->output($this->_data);

    }
    //DELETE IMAGE FROM MEDIA

    function deleteMediaByID_get()
    {
        if ($this->input->get('mediaID', true)) {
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

        if(isset($data['task_id'])  && is_numeric($data['task_id']) && isset($data['inspector_id'])  && is_numeric($data['inspector_id']) && isset($data['servey_questions']) && is_array($data['servey_questions']))
        {
            //violation array
            $task_id = $data['task_id'];
            $inspector_id = $data['inspector_id'];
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
        if ($this->input->get('companyID', true) && $this->input->get('makani_no', true)) {
            $companyID = $this->input->get('companyID', true);
            $makani_no = $this->input->get('makani_no', true);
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
            $makani_no = $this->input->get('makani_no', true);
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
        if ($this->input->get('companyID', true) && $this->input->get('area_id', true)) {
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

            $makani_no = $this->input->get('makani_no', true);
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
        if ( $this->input->get('zone_id', true) && is_numeric($this->input->get('zone_id', true))  && $this->input->get('inspector_id', true) && is_numeric($this->input->get('inspector_id', true)) && $this->input->get('status', true)) {

            $zone_id = $this->input->get('zone_id', true);
            $status = $this->input->get('status', true);
            $inspector_id = $this->input->get('inspector_id', true);
            $fieldArray = array();
            if($status=="on_way"){
                $fieldArray["zone_status"] = "on_way";
                $fieldArray["on_way_datetime"] = date("Y-m-d H:i:s", time());
            }else if($status=="started"){
                $fieldArray["zone_status"] = "started";
                $fieldArray["started_datetime"] = date("Y-m-d H:i:s", time());
            }else if($status=="completed"){
                $fieldArray["zone_status"] = "completed";
                $fieldArray["completed_datetime"] = date("Y-m-d H:i:s", time());
            }else if($status=="notstarted"){
                $fieldArray["zone_status"] = "notstarted";
                $this->Sql_model->updateRecord("inspectors", array("status"=>"Active"), array("id"=>$inspector_id));
            }

             if($this->Sql_model->updateRecord("zone_assignment",$fieldArray, array("id"=>$zone_id)))
             {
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



    function createExternalNotesTasks_post()
    {
        $postdata = file_get_contents("php://input");
        $data = json_decode($postdata, true);


        if(isset($data["inspectorID"]) && is_numeric($data["inspectorID"]) && isset($data["categoryID"]) && is_numeric($data["categoryID"]) &&  isset($data["companyID"]) && is_numeric($data["companyID"]) && isset($data["externalNotes"]) && is_array($data["externalNotes"]) )
        {
            $inspectorID = $data["inspectorID"];
            $companyID = $data["companyID"];
            $categoryId = $data["categoryID"];
            $externalNotes = $data["externalNotes"];

            $taskType = $this->Sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Ad hoc'", true);
            $listData = $this->Sql_model->get_table_colums('questionnaire_list', '*', ' WHERE category_id='.$categoryId.'', true);
           // $companyData  = $this->Sql_model->get_table_colums('companies', 'id, license_info', " WHERE id = ".$companyID."", true);


            foreach($externalNotes as $note)
            {
                $taskFields = array('company_id'=>$companyID, 'list_id'=>$listData['id'],
                    'due_date'=>date('Y-m-d H:i', time()), 'start_date_time'=>date('Y-m-d H:i', time()), 'priority'=>3, 'created_by'=>'admin', 'task_status'=>'notstarted', "externalNotes"=>$note
                );

                if(is_array($taskType) && isset($taskType['id']))
                    $taskFields['inspection_type_id'] = $taskType['id'];

                if($inspectorID!=""){
                    $inspectorGroupData = $this->Sql_model->get_table_colums("inspectors", "id, group_id", " WHERE id = ".$inspectorID."", true);

                    if(is_array($inspectorGroupData) && isset($inspectorGroupData["group_id"]) && $inspectorGroupData["group_id"]!=""){
                        $taskFields["group_id"] = $inspectorGroupData["group_id"];
                    }
                }
                $task_id = $this->Sql_model->insertRecord('tasks', $taskFields);
                if ($task_id) {


                    $this->Sql_model->insertRecord("task_inspectors", array("taskID"=>$task_id, "inspectorID"=>$inspectorID));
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

            $inspectorID = (isset($_GET["inspectorID"]) && $_GET["inspectorID"]!="") ?$this->input->get('inspectorID', true):"";

            $data = $this->User_model->getZoneAssignment($inspectorID);

            if(is_array($data) &&  count($data) >0){
                $this->_data["response"] = "success" ;
                $this->_data["data"] = $data;
            }else{
                $this->_data["response"] = "error" ;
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


        //$this->set_response($resultData, REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code*/

    }
}