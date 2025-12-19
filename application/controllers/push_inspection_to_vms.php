<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Push_inspection_to_vms extends CI_Controller {
    protected $_data 	= array();
    
    public function __construct()
    {
        parent::__construct();
        
        $this->load->model('admin/sql_model');
        $this->load->model('admin/vms_inspection_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/reminder_model');
        $this->load->library('email');
        
        
    }
    
    public function index()
    {
        echo "Access Denied";
    }
    
    function pushInspectionUpdatesToVMS()
    {
        
        $data =  $this->vms_inspection_model->getTaskListWithErrorCode();
        
        
        
        if(is_array($data) && count($data) >0){
            $this->pushViolationsToVMS($data);
        }
        
        $coInspectionData  =  $this->vms_inspection_model->getCoInspectionTaskListWithErrorCode();
        if(is_array($coInspectionData) && count($coInspectionData) >0){
            $this->pushViolationsToVMS($coInspectionData);
        }
        
        $this->sendFollowUpNotificationToHOS();
        $this->sendLicenseExpiryReminderToEstablishment();
        
    }
    
    function pushViolationsToVMS($data)
    {
        $task =  array_pop($data);
        $task_id =$task["id"];
        $taskData = $this->vms_inspection_model->getTaskDetailByID($task_id);
        
        
        if(is_array($taskData) &&  isset($taskData["inspector"]["inspectorID"]) && $taskData["inspector"]["inspectorID"]!=""){
            $syncVMSFlag = true;
            
            $checklistConfiguration =$this->sql_model->get_table_colums('checklist_configurations', '*', ' WHERE checklist_id=' . $taskData["list_id"] . '', true);
            
            if(isset($checklistConfiguration["push_violation"]) && $checklistConfiguration["push_violation"] == 0)
            {
                $syncVMSFlag = false;
            }
            
            
            $expectedViolations = $this->vms_inspection_model->getTaskViolationHistory($task_id);
            $inspectorData = $this->sql_model->get_table_colums("inspectors", " employee_id , first_name", " WHERE id = ".$taskData["inspector"]["inspectorID"]."", true);
            
            
            if($taskData["company_id"]!="")
            {
                
                if(is_array($expectedViolations) && count($expectedViolations)>0)
                {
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
                        "Activity_Arb"=>$activityNameArb, "InspectionDate"=>date("Y-m-d H:i:s", time()), "vioaltionData"=>$expectedViolations, "alternativeNumber"=>"",
                        "Comment"=>$taskData["externalNotes"], "establishment_type" => $taskData["establishment_type"]);
                    
                    
                    
                    /*
                     * 2017-12-19
                     * Change to send multiple inspection to vms for co-inspection
                     * */
                    
                    $vmsResponse = array();
                    if($syncVMSFlag ==  true)
                    {
                        
                        if($taskData["inspection_type"] == "co-inspection") {
                            $vmsResponse = $this->vms_inspection_model->InsertCoInspectionDetails($vmsFields) ;
                        }else{
                            $vmsResponse = $this->vms_inspection_model->InsertInspectionDetails($vmsFields) ;
                        }
                    }
                    
                    
                    
                    if(isset($vmsResponse["response"]) &&  $vmsResponse["response"] == "success")
                    {
                        $expectedViolations["EstablishmentViolationId"] = $vmsResponse["EstablishmentViolationId"];
                        $expectedViolations["referenceID"] = $task_id;
                        $expectedViolations["InspectionType"] = $taskData["inspection_type"];
                        
                        if($taskData["inspection_type"] != "co-inspection")
                        {
                            $this->sql_model->updateRecord("tasks", array("establishment_violation_id"=>$vmsResponse["EstablishmentViolationId"], "error_description"=>"", "error_code"=>""), array("id"=>$task_id));
                        }else{
                            $this->sql_model->updateRecord("tasks", array( "error_description"=>"", "error_code"=>""), array("id"=>$task_id));
                            
                        }
                        $this->vms_inspection_model->UploadDocumentRec($expectedViolations);
                    }
                    else if(isset($vmsResponse["error_no"]) && $vmsResponse["error_no"]!="")
                    {
                        if($taskData["inspection_type"] != "co-inspection")
                        {
                            $this->sql_model->updateRecord('tasks',array("error_code"=>$vmsResponse["error_no"], "error_description"=>$vmsResponse["description"]), array('id'=>$task_id));
                            
                        }
                    }
                    
                }
                
            }else{
                
                
                
                $TourismCode = "";
                $freelanceDriverDetails = $this->vms_inspection_model->getFreelanceDriverDetailsByTaskID($task_id);
                $vmsFields = array("InspectionRefNumber"=>$task_id,    "EmployeeID"=>$inspectorData["employee_id"], "InspectionTypeID"=>$taskData["ins_type_id"], "InspectorName"=>$inspectorData["first_name"],
                    "InspectionDate"=>date("Y-m-d H:i:s", time()), "alternativeNumber"=>"", "vioaltionData"=>$expectedViolations , 'EmiratesID'=>$freelanceDriverDetails["emiratesID"], 'PassportNumber'=>$freelanceDriverDetails["passportNumber"], 'DrivingLicense'=>$freelanceDriverDetails["drivingLicenseNo"], 'CountryCode'=>$freelanceDriverDetails["countryCode"], "PersonName"=>$freelanceDriverDetails["fullName"], "PersonName_Arb"=>$freelanceDriverDetails["fullName_Arabic"], "Comment"=>$taskData["externalNotes"]);
                $vmsResponse = array();
                
                if($taskData["inspection_type"] == "co-inspection")
                {
                    $vmsResponse = $this->vms_inspection_model->InsertFreelanceDriverCoInspection($vmsFields) ;
                }else{
                    $vmsResponse = $this->vms_inspection_model->InsertFreelanceDriverInspectionDetails($vmsFields) ;
                }
                
                
                
                
                if($vmsResponse["response"] == "success")
                {
                    $expectedViolations["EstablishmentViolationId"] = $vmsResponse["EstablishmentViolationId"];
                    $expectedViolations["referenceID"] = $task_id;
                    $expectedViolations["InspectionType"] = $taskData["inspection_type"];
                    $TourismCode =  $vmsResponse["TourismCode"];
                    
                    if($TourismCode!=""){
                        $this->sql_model->updateRecord("freelance_drivers", array("tourismCode"=>$TourismCode), array("id"=>$freelanceDriverDetails["id"]));
                    }
                    
                    if($taskData["inspection_type"] != "co-inspection")
                    {
                        $this->sql_model->updateRecord("tasks", array("establishment_violation_id"=>$vmsResponse["EstablishmentViolationId"], "error_description"=>"", "error_code"=>""), array("id"=>$task_id));
                    }else{
                        $this->sql_model->updateRecord("tasks", array( "error_description"=>"", "error_code"=>""), array("id"=>$task_id));
                        
                    }
                    $this->vms_inspection_model->UploadDocumentRec($expectedViolations);
                }
                else
                {
                    if($taskData["inspection_type"] != "co-inspection")
                    {
                        $this->sql_model->updateRecord('tasks',array("error_code"=>$vmsResponse["error_no"], "error_description"=>$vmsResponse["description"]), array('id'=>$task_id));
                    }
                }
                
            }
            
            
            
        }
        
        if(count($data) > 0)
        {
            $this->pushViolationsToVMS($data);
        }
        
    }
    
    function sendFollowUpNotificationToHOS($date="")
    {
        $this->load->library('email');
        $subject = "DST follow up tasks notification";
        
        
        $dstCheckList = $this->admin_model->getDSTChecklist();
        
        if(isset($dstCheckList["id"]) && $dstCheckList["id"]!="" && is_numeric($dstCheckList["id"]))
        {
            $parameters = array("ListID"=>$dstCheckList["id"]);
            if(isset($date) && $date!="")
            {
                $parameters["StartDate"]= $date;
                $parameters["EndDate"]= $date;
            }else
            {
                $parameters["StartDate"]= date("Y-m-d", time());
                $parameters["EndDate"]= date("Y-m-d", time());
            }
            
            $followupTasksForDST = $this->vms_inspection_model->getListOfNotCompletedFollowUpTasks($parameters);
            
            if(isset($followupTasksForDST) && is_array($followupTasksForDST) && count($followupTasksForDST) >0)
            {
                foreach ($followupTasksForDST as $dstTasks)
                {
                    
                    
                    $name = (isset($dstTasks["name"]) && $dstTasks["name"]!="")?$dstTasks["name"]:"";
                    $email = (isset($dstTasks["email"]) && $dstTasks["email"]!="")?$dstTasks["email"]:"";
                    $tasks = (isset($dstTasks["tasks"]) && is_array($dstTasks["tasks"]) && count($dstTasks["tasks"]) > 0)?$dstTasks["tasks"]:"";
                    
                    
                    
                    if(isset($name) && $name!="" && isset($email) && $email!="" && isset($tasks) && is_array($tasks) && count($tasks) > 0)
                    {
                        $this->_data["name"]=$name;
                        $this->_data["email"]=$email;
                        $this->_data["tasks"]=$tasks;
                        $message =$this->load->view("admin/email/hos_followup_email_template",$this->_data,TRUE);
                        
                        $fileTitle = str_replace(" ", "_", $name)."_".date("y-m-d", time());
                        
                        file_put_contents(FILE_SERVER_PATH.$fileTitle.".html", $message);
                        
                        $result = $this->email
                        ->from(FROM_EMAIL)
                        ->to($email)
                        ->subject($subject)
                        ->message($message)
                        ->send();
                        
                        
                    }
                    
                }
            }
        }
    }
    
    
    function sendLicenseExpiryReminderToEstablishment()
    {
        $today =  date("Y-m-d", time());
        $noOfDays = 30;
        $daysSetting =  $this->sql_model->get_table_colums("general_setting", "id, setting_key, setting_value", " WHERE setting_key = 'license_expiry_alert'", true  );
        
        if(isset($daysSetting["id"]) && $daysSetting["id"] > 0 &&  isset($daysSetting["setting_value"]) && $daysSetting["setting_value"] > 0)
        {
            $noOfDays = $daysSetting["setting_value"];
        }
        
        //  $nextDate =  date('Y-m-d', strtotime("+".$noOfDays." days"));
        
        // get licenses which are going to expire today
        $parameters = array("start_date"=>$today, "end_date"=>$today,"openStatus"=>0, "pagination"=>"no", "include_ac"=>"yes");
        
        $data = $this->reminder_model->getExpiredLicensesEstablishmentsListing($parameters);
        
        if(isset($data) && is_array($data) && count($data) > 0)
        {
            foreach ($data as $establishment)
            {
                //expiry reminder email
                $establishmentId = $establishment["id"];
                
                
                $emailReminderData =  $this->sql_model->get_table_colums("expiry_email_log", "id", " WHERE receivedId =".$establishmentId." AND type='reminder' AND convert(datetime, convert(varchar(10), sending_datetime, 102)) <= convert(datetime, convert(varchar(10), '".$today."', 102))", true  );
                if(!isset($emailReminderData["id"]))
                {
                    $this->_data["establishment"] = $establishment;
                    
                    $message =$this->load->view("admin/email/license_expiry_template",$this->_data,TRUE);
                    /* if(isset($company_data["extra_email"]) && $company_data["extra_email"]!=""){
                     $email.= ",".$company_data["extra_email"];
                     }*/
                    
                    $email =  "";
                    if(isset($establishment["email_address"]) && $establishment["email_address"]!="")
                    {
                        $email = $establishment["email_address"];
                    }
                    
                    if(isset($establishment["pro_email"]) && $establishment["pro_email"]!="")
                    {
                        $email =($email!="")?", ".$establishment["pro_email"]:$establishment["pro_email"];
                    }
                    $fileName = $establishment["license_info"]."_".date("Y-m-d", time()).".html";
                    
                    file_put_contents(FILE_SERVER_PATH.$fileName, $message);
                    
                    $subject = "License Expiry Reminder  تذكير بإنتهاء صلاحية الرخصة";
                    
                    
                    
                    //no-reply@dubaitourism.ae
                    $result = $this->email
                    ->from(FROM_EMAIL)
                    ->to($email)
                    ->subject($subject)
                    ->message($message)
                    ->send();
                    
                    $expiryFieldData = array("receivedId"=>$establishmentId, "email"=>$email, "type"=>"reminder");
                    
                    $this->sql_model->insertRecord("expiry_email_log", $expiryFieldData);
                }
                
                
                
            }
        }
        
        
        //get license  which are going to expire in coming  selected days
        
        $nextDate =  date('Y-m-d', strtotime("+".$noOfDays." days"));
        
        // get licenses which are going to expire today
        $parameters2 = array("start_date"=>$nextDate, "end_date"=>$nextDate,"openStatus"=>0, "pagination"=>"no", "include_ac"=>"yes");
        
        $data2 = $this->reminder_model->getExpiredLicensesEstablishmentsListing($parameters2);
        
        
        if(isset($data2) && is_array($data2) && count($data2) > 0)
        {
            foreach ($data2 as $establishment2)
            {
                $establishmentId = $establishment2["id"];
                
                $this->_data["establishment"] = $establishment2;
                
                $emailAlertData =  $this->sql_model->get_table_colums("expiry_email_log", "id", " WHERE receivedId =".$establishmentId." AND type='alert' AND convert(datetime, convert(varchar(10), sending_datetime, 102)) <= convert(datetime, convert(varchar(10), '".$today."', 102))", true  );
                
                if(!isset($emailAlertData["id"]))
                {
                    $message =$this->load->view("admin/email/license_expiry_template",$this->_data,TRUE);
                    /* if(isset($company_data["extra_email"]) && $company_data["extra_email"]!=""){
                     $email.= ",".$company_data["extra_email"];
                     }*/
                    
                    $email =  "";
                    if(isset($establishment2["email_address"]) && $establishment2["email_address"]!="")
                    {
                        $email = $establishment2["email_address"];
                    }
                    
                    if(isset($establishment2["pro_email"]) && $establishment2["pro_email"]!="")
                    {
                        $email =($email!="")?", ".$establishment2["pro_email"]:$establishment2["pro_email"];
                    }
                    $fileName = $establishment2["license_info"]."_".date("Y-m-d", time()).".html";
                    
                    file_put_contents(FILE_SERVER_PATH.$fileName, $message);
                    
                    $subject = "License Expiry Reminder  تذكير بإنتهاء صلاحية الرخصة";
                    
                    //expiry alert email
                    //no-reply@dubaitourism.ae
                    $result = $this->email
                    ->from(FROM_EMAIL)
                    ->to($email)
                    ->subject($subject)
                    ->message($message)
                    ->send();
                    
                    
                    $expiryAlertFieldData = array("receivedId"=>$establishmentId, "email"=>$email, "type"=>"alert");
                    
                    $this->sql_model->insertRecord("expiry_email_log", $expiryAlertFieldData);
                    
                }
            }
        }
        
    }
    
    ##########################################Login Admin############################################
    
    function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}
/* End of file login.php */
/* Location: ./application/controllers/admin/Login.php */