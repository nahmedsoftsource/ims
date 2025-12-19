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
class EpermitSubVenueInspectionService extends REST_Controller {
    
    
    protected  $_data = array();
    
    function __construct()
    {
        // Construct the parent class
        parent::__construct("rest", "epermit");
        
        $this->load->model("Sql_model");
        $this->load->model("PermitSubvenue_model");
        $this->load->helper('role');
        
        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        $this->methods['SubVenueInspectionRequest_post']['limit'] = 10000; // 100000 requests per hour per user/key
        
        
    }
    function SubVenueRegistrationRequest_post()
    {
        $error_code =  0;
        $msg = "";
        $msg_arb = "";
        $referenceNumber = "";
        
        $postdata = stripslashes(file_get_contents("php://input")) ;
        $this->Sql_model->insertRecord("epermit_request_log", array("request"=>$postdata));
        
        $data =  json_decode($postdata , true);
        
        
        if(
            isset($data["venueLicenseNumber"])
            && $data["venueLicenseNumber"]!= ""
            && isset($data["venueType"])
            && $data["venueType"]!= ""
            && isset($data["tradeLicenseNumber"])
            && is_array($data["subvenueList"])
            && count($data["subvenueList"]) > 0
            
            )
        {
            
            $venueLicenseNumber = (isset($data["venueLicenseNumber"]) && $data["venueLicenseNumber"]!= "")? trim($data["venueLicenseNumber"]):"";
            $venueType = (isset($data["venueType"]) && $data["venueType"]!= "")? trim($data["venueType"]):"";
            $licenseSource = (isset($data["licenseSource"]) && $data["licenseSource"]!= "")? trim($data["licenseSource"]):"";
            $tradeLicenseNumber = (isset($data["tradeLicenseNumber"]) && $data["tradeLicenseNumber"]!= "")? trim($data["tradeLicenseNumber"]):"";
            $facilityNameAr = (isset($data["facilityNameAr"]) && $data["facilityNameAr"]!= "")? trim($data["facilityNameAr"]):"";
            $facilityNameEn = (isset($data["facilityNameEn"]) && $data["facilityNameEn"]!= "")? trim($data["facilityNameEn"]):"";
            $venueAddress = (isset($data["venueAddress"]) && $data["venueAddress"]!= "")?trim($data["venueAddress"]):"";
            $licenseValidUntil = (isset($data["licenseValidUntil"]) && $data["licenseValidUntil"]!= "")? trim($data["licenseValidUntil"]):"";
            $contact_name = (isset($data["contact_name"]) && $data["contact_name"]!= "")? trim($data["contact_name"]):"";
            $contact_mobile_no = (isset($data["contact_mobile_no"]) && $data["contact_mobile_no"]!= "")? trim($data["contact_mobile_no"]):"";
            $subvenueList = (isset($data["subvenueList"]) && is_array($data["subvenueList"]) && count($data["subvenueList"]) > 0)? $data["subvenueList"]:array();
            $companyId = 0;
            
            // get pool data 
            $PoolTaskTimeData  = $this->Sql_model->get_table_colums('general_setting', "*", " WHERE setting_key =  'external_pool'", true);
            $poolData   = $this->Sql_model->get_table_colums('pool_settings', "id", " WHERE pool_type =  'external_pool'", true);
            $poolId = (isset($poolData["id"]) && $poolData["id"]!= "" && $poolData["id"] > 0)?$poolData["id"]:0;
            $start_date_time =  date('Y-m-d H:i', time());
            
            $taskDueDateTime = (isset($PoolTaskTimeData["setting_value"]) && $PoolTaskTimeData["setting_value"]!= "")?($PoolTaskTimeData["setting_value"]*3600):10800;
            
            //$taskDueDateTime = (isset($PoolTaskTimeData["setting_value"]) && $PoolTaskTimeData["setting_value"]!= "")?"+".$PoolTaskTimeData["setting_value"]." hours":"+3 hours";
            //$new_timestamp = strtotime($taskDueDateTime, time());
            $due_date_time =   date('Y-m-d H:i', time()+$taskDueDateTime); 
            
            if($venueLicenseNumber!= "" &&  $venueType!= "" && $licenseSource!= "" && count($subvenueList) > 0)
            {
                $isCompanyPresent = false;
                $source = "";
                $companyData = array();
                $companyId = "";
                
                if($tradeLicenseNumber!= "")
                {
                    
                    if(strtolower($licenseSource) == "department of economic development"  || strtolower($licenseSource) == "department of economy and tourism"  || strtolower($licenseSource) == "department of tourism and commerce marketing" )
                    {
                        $companyData = $this->Sql_model->get_table_colums("companies", "id", " WHERE license_info = '".$tradeLicenseNumber."'", true);
                    }else{
                        $companyData = $this->PermitSubvenue_model->getSubvenueCompanyByLicenseAndSourceName($tradeLicenseNumber, $licenseSource);
                        $source = "nonded";
                    }
                    
                    if(isset($companyData["id"]) && $companyData["id"]!= "")
                    {
                        $isCompanyPresent = true;
                        $companyId =  $companyData["id"];
                        
                    }
                }
                else
                {
                    
                    
                    if(strtolower($licenseSource) == "department of economic development"  || strtolower($licenseSource) == "department of economy and tourism"  || strtolower($licenseSource) == "department of tourism and commerce marketing" )
                    {
                        $companyData = $this->Sql_model->get_table_colums("companies", "id", " WHERE company_name = '".$facilityNameEn."'", true);
                    }else{
                        $companyData = $this->PermitSubvenue_model->getSubvenueCompanyByNameAndSourceName($facilityNameEn, $licenseSource);
                        $source = "nonded";
                    }
                    
                    if(isset($companyData["id"]) && $companyData["id"]!= "")
                    {
                        $isCompanyPresent = true;
                        $companyId =  $companyData["id"];
                    }
                    
                }
                
                if($isCompanyPresent == false)
                {
                    $comanyData = array("company_name"=>$facilityNameEn, "company_name_arabic"=>$facilityNameAr , "address"=>$venueAddress, "sync_with_vms"=>1, "created_date"=> date('Y-m-d H:i',time()) );
                    
                    if($tradeLicenseNumber!= "")
                    {
                        $comanyData["license_info"] =  $tradeLicenseNumber;
                    }
                    
                    if($licenseValidUntil != "")
                    {
                        $validUnitl  = strtotime($licenseValidUntil);
                        
                        $license_expire_date = date('Y-m-d',$validUnitl);
                        $comanyData["license_expire_date"] =  $license_expire_date;
                        
                    }
                    
                    $companyId =  $this->Sql_model->insertRecord("companies", $comanyData);
                }
                else if($isCompanyPresent == true &&   $source == "nonded" &&  $companyId > 0)
                {
                    $comanyData = array("company_name"=>$facilityNameEn, "company_name_arabic"=>$facilityNameAr , "address"=>$venueAddress, "sync_with_vms"=>1, "created_date"=> date('Y-m-d H:i',time()) );
                    
                    if($tradeLicenseNumber!= "")
                    {
                        $comanyData["license_info"] =  $tradeLicenseNumber;
                    }
                    
                    if($licenseValidUntil != "")
                    {
                        $validUnitl  = strtotime($licenseValidUntil);
                        
                        $license_expire_date = date('Y-m-d',$validUnitl);
                        $comanyData["license_expire_date"] =  $license_expire_date;
                        
                    }
                    
                    $this->Sql_model->updateRecord("companies", $comanyData, array("id"=>$companyId));
                    //$this->Sql_model->insertRecord("companies", $comanyData);
                    
                    
                }
                
                if($companyId > 0)
                {
                    $companySource = $this->Sql_model->get_table_colums("subvenue_license_source", "id", " WHERE company_id =".$companyId." ", true);
                    if(isset($companySource["id"]) && $companySource["id"]!= "" && $companySource["id"] > 0)
                    {
                        $this->Sql_model->updateRecord("subvenue_license_source", array("licenseSource"=>$licenseSource), array("id"=>$companySource["id"]));
                    }else
                    {
                        $this->Sql_model->insertRecord("subvenue_license_source", array("licenseSource"=>$licenseSource, "company_id"=>$companyId ));
                    }
                }
                
                $recordData  = $this->Sql_model->get_table_colums("subvenues_ins_requests", "id", " WHERE venueLicenseNumber= '".$venueLicenseNumber."' AND tradeLicenseNumber = '".$tradeLicenseNumber."'", true);
                
                if(isset($recordData["id"]) && $recordData["id"]!= "" && $recordData["id"] > 0)
                {
                    $subvenueRequestId =  $recordData["id"];
                   /*  $error_code =  1004;
                    $msg =  "Sub Venue registration request ".$venueLicenseNumber." already exists";
                    $msg_arb = "Sub Venue registration request ".$venueLicenseNumber." already exists"; */
                    
                    
                    $requestFields = array("venueLicenseNumber"=>$venueLicenseNumber , "venueType"=>$venueType, "licenseSource"=>$licenseSource,
                        "tradeLicenseNumber"=>$tradeLicenseNumber, "facilityNameAr"=>$facilityNameAr,
                        "facilityNameEn"=>$facilityNameEn, "venueAddress"=>$venueAddress,
                        "licenseValidUntil"=>$licenseValidUntil, "contact_name"=> $contact_name, "contact_mobile_no"=>$contact_mobile_no , "requestDateTime"=>date("Y-m-d H:i:s", time())
                    );
                    if($companyId > 0)
                    {
                        $requestFields["company_id"] =  $companyId;
                    }
                    
                    $this->Sql_model->updateRecord("subvenues_ins_requests", $requestFields, array("id"=>$subvenueRequestId));
                    
                    
                    foreach ($subvenueList as $subvenueRecord)
                    {
                        
                        $subvenueListId  = 0;
                        $subvenueRecordFields = array(
                            "status"=>isset($subvenueRecord["status"])?$subvenueRecord["status"]:"",
                            "subvenueId"=>isset($subvenueRecord["subvenueId"])? $subvenueRecord["subvenueId"]:"",
                            "inspectionStatus"=>isset($subvenueRecord["inspectionStatus"])? $subvenueRecord["inspectionStatus"]:"",
                            "subvenueComment"=>isset($subvenueRecord["subvenueComment"])? $subvenueRecord["subvenueComment"]:"",
                            "subvenueNameAr"=>isset($subvenueRecord["subvenueNameAr"])?$subvenueRecord["subvenueNameAr"]:"",
                            "subvenueNameEn"=>isset($subvenueRecord["subvenueNameEn"])? $subvenueRecord["subvenueNameEn"]: "",
                            "subvenueWidth"=>isset($subvenueRecord["subvenueWidth"]) ? $subvenueRecord["subvenueWidth"]:"",
                            "subvenueLength"=>isset($subvenueRecord["subvenueLength"]) ? $subvenueRecord["subvenueLength"]:"",
                            "subvenueType"=>isset($subvenueRecord["subvenueType"])? $subvenueRecord["subvenueType"]:"",
                            "subvenueLocation"=>isset($subvenueRecord["subvenueLocation"]) ? $subvenueRecord["subvenueLocation"] :"",
                            "subvenueClubContinent"=>isset($subvenueRecord["subvenueClubContinent"]) ? $subvenueRecord["subvenueClubContinent"]:"",
                            "subvenueClubTheme"=>isset($subvenueRecord["subvenueClubTheme"]) ? $subvenueRecord["subvenueClubTheme"]:"",
                            "subvenueRequestId"=>$subvenueRequestId,
                            "assignedTaskStatus"=>"Pending",
                            "request_type"=>"new",
                            "is_posted"=>"no",
                            "capacity"=>isset($subvenueRecord["capacity"]) ? $subvenueRecord["capacity"]:"",
                            "expiryDate"=>isset($subvenueRecord["expiryDate"]) ? $subvenueRecord["expiryDate"]:"",
                            "request_datetime"=>date("Y-m-d H:i:s", time())
                            
                        );
                        
                        $subVenueListData   = $this->Sql_model->get_table_colums("subvenue_list", "id", " WHERE subvenueId = ".$subvenueRecord["subvenueId"]." AND subvenueRequestId = ".$subvenueRequestId." ", true);
                        
                        
                        if(isset($subVenueListData["id"]) && $subVenueListData["id"]!= "" && $subVenueListData["id"] > 0)
                        {
                            
                            $subvenueListId =  $subVenueListData["id"];
                            $subvenueListIdStatus =   $this->Sql_model->updateRecord("subvenue_list", $subvenueRecordFields, array("id"=>$subVenueListData["id"]));
                            
                            if($subvenueListIdStatus  == false)
                            {
                                $error_code =  1003;
                                $msg =  "General error, please try again";
                                $msg_arb = "General error, please try again";
                                break;
                            }
                            
                        }
                        else
                        {
                            
                            $subvenueListId  = $this->Sql_model->insertRecord("subvenue_list", $subvenueRecordFields);
                            
                            if($subvenueListId < 1)
                            {
                                $error_code =  1003;
                                $msg =  "General error, please try again";
                                $msg_arb = "General error, please try again";
                                break;
                            }
                        }
                        
                       
                        if($subvenueListId > 0 )
                        {
                            
                           
                            //add pool task                                
                            if(strtolower($subvenueRecord["inspectionStatus"]) ==  "pending inspection" && $poolId > 0 && $companyId > 0)
                            {
                                $subvenueTaskData    = $this->Sql_model->get_table_colums("tasks", "id", " WHERE subvenu_verification_id = ".$subvenueListId." AND is_pool_task =  1 AND  poolID = ".$poolId."  AND task_status!='completed' ", true);
                                
                                if(!isset($subvenueTaskData["id"]))
                                {
                                    $poolArray = array(
                                        'priority'=>2,
                                        'inspection_type_id'=>1,
                                        'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                                        "inspection_type"=>"single-task", "group_id"=>1 , "subvenu_verification_id"=>$subvenueListId , "company_id"=> $companyId,
                                        "is_pool_task"=>1,  "poolID"=>$poolId, "company_id"=>$companyId
                                    );
                                    
                                    $this->Sql_model->insertRecord('tasks', $poolArray);
                                    
                                }
                                
                               
                                
                            }
                            
                            $subvenueRecordFields["subvenue_list_id"] = $subvenueListId;
                            $this->Sql_model->insertRecord("subvenue_list_history", $subvenueRecordFields);
                         
                        }
                    }
                    
                    
                    //send email to HOS for subvenue registation.
                    
                    $pendingInspections = $this->PermitSubvenue_model->getSubvenuePendingInspectionById($subvenueRequestId);
                    
                    if(isset($pendingInspections) && is_array($pendingInspections) && count($pendingInspections) > 0)
                    {
                        $this->load->library('email');
                        $counter = 1;
                        foreach($pendingInspections as $inspection)
                        {
                            $this->_data["company_name"] = $inspection["facilityNameEn"];
                            $this->_data["subvenue"] = $inspection["subvenueNameEn"];
                            $this->_data["date"] = date("Y-m-d h:i A", strtotime($inspection["requestDateTime"]))  ;
                            $this->_data["subvenue_key_id"] = $inspection["id"];
                            $this->_data["admin_url"] = DOMAIN_BASE_URL;
                            
                            
                            $message = $this->load->view("subvenue_email_template", $this->_data, TRUE);
                            file_put_contents(FILE_SERVER_PATH.$counter."_new_".$subvenueRequestId."_subvenue_registration.html", $message);
                            
                            $hosList  = $this->PermitSubvenue_model->getConcernedHOSList("subvenue_verification");
                            $subject= "New Subvenue Registered";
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
                            $counter = $counter+1;
                        }
                    }
                    
                    
                    
                    
                    
                }
                else
                {
                    
                   
                    
                    $requestFields = array("venueLicenseNumber"=>$venueLicenseNumber , "venueType"=>$venueType, "licenseSource"=>$licenseSource,
                        "tradeLicenseNumber"=>$tradeLicenseNumber, "facilityNameAr"=>$facilityNameAr,
                        "facilityNameEn"=>$facilityNameEn, "venueAddress"=>$venueAddress, "licenseValidUntil"=>$licenseValidUntil, 
                        "contact_name"=>$contact_name, "contact_mobile_no"=>$contact_mobile_no, "requestDateTime"=>date("Y-m-d H:i:s", time())
                    );
                    
                    if($companyId > 0)
                    {
                        $requestFields["company_id"] =  $companyId;
                    }
                    
                    $subvenueRequestId  = $this->Sql_model->insertRecord("subvenues_ins_requests", $requestFields);
                    
                    if( $subvenueRequestId >0)
                    {
                        
                        $requestFields["request_id"] = $subvenueRequestId;
                        $this->Sql_model->insertRecord("subvenues_ins_requests_history", $requestFields);
                        
                 
                        
                        foreach ($subvenueList as $subvenueRecord)
                        {
                            
                            $subvenueRecordFields = array(
                                "status"=>isset($subvenueRecord["status"])? $subvenueRecord["status"]:"",
                                "subvenueId"=>isset($subvenueRecord["subvenueId"])?$subvenueRecord["subvenueId"]:"",
                                "inspectionStatus"=>isset($subvenueRecord["inspectionStatus"])? $subvenueRecord["inspectionStatus"]:"",
                                "subvenueComment"=>isset($subvenueRecord["subvenueComment"])? $subvenueRecord["subvenueComment"]:"",
                                "subvenueNameAr"=>isset($subvenueRecord["subvenueNameAr"])?$subvenueRecord["subvenueNameAr"]:"",
                                "subvenueNameEn"=>isset($subvenueRecord["subvenueNameEn"])?$subvenueRecord["subvenueNameEn"]:"",
                                "subvenueWidth"=>isset($subvenueRecord["subvenueWidth"])?$subvenueRecord["subvenueWidth"]:"",
                                "subvenueLength"=>isset($subvenueRecord["subvenueLength"])?$subvenueRecord["subvenueLength"]:"",
                                "subvenueType"=>isset($subvenueRecord["subvenueType"])?$subvenueRecord["subvenueType"]:"",
                                "subvenueLocation"=>isset($subvenueRecord["subvenueLocation"])?$subvenueRecord["subvenueLocation"]:"",
                                "subvenueClubContinent"=>isset($subvenueRecord["subvenueClubContinent"])?$subvenueRecord["subvenueClubContinent"]:"",
                                "subvenueClubTheme"=>isset($subvenueRecord["subvenueClubTheme"])? $subvenueRecord["subvenueClubTheme"]:"",
                                "subvenueRequestId"=>$subvenueRequestId,
                                "assignedTaskStatus"=>"Pending",
                                "request_type"=>"new",
                                "is_posted"=>"no",
                                "capacity"=>isset($subvenueRecord["capacity"]) ? $subvenueRecord["capacity"]:"",
                                "expiryDate"=>isset($subvenueRecord["expiryDate"]) ? $subvenueRecord["expiryDate"]:"",
                                "request_datetime"=>date("Y-m-d H:i:s", time())
                                
                            );
                            $subvenueListId  = $this->Sql_model->insertRecord("subvenue_list", $subvenueRecordFields);
                            
                            
                            
                            if($subvenueListId > 0)
                            {
                                //add pool task
                                if(strtolower($subvenueRecord["inspectionStatus"]) ==  "pending inspection" && $poolId > 0 && $companyId > 0)
                                {
                                    $subvenueTaskData    = $this->Sql_model->get_table_colums("tasks", "id", " WHERE subvenu_verification_id = ".$subvenueListId." AND is_pool_task =  1 AND  poolID = ".$poolId."  AND task_status!='completed'", true);
                                    
                                    if(!isset($subvenueTaskData["id"]))
                                    {
                                        $poolArray = array(
                                            'priority'=>2,
                                            'inspection_type_id'=>1,
                                            'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                                            "inspection_type"=>"single-task", "group_id"=>1 , "subvenu_verification_id"=>$subvenueListId , "company_id"=> $companyId,
                                            "is_pool_task"=>1,  "poolID"=>$poolId, "company_id"=>$companyId
                                        );
                                        
                                        $this->Sql_model->insertRecord('tasks', $poolArray);
                                        
                                    }
                                    
                                }
                                
                                $subvenueRecordFields["subvenue_list_id"] = $subvenueListId;
                                $this->Sql_model->insertRecord("subvenue_list_history", $subvenueRecordFields);
                                
                            }else {
                                $error_code =  1003;
                                $msg =  "General error, please try again";
                                $msg_arb = "General error, please try again";
                                break;
                            }
                        }
                        
                        //send email to HOS for subvenue registation.
                        
                        $pendingInspections = $this->PermitSubvenue_model->getSubvenuePendingInspectionById($subvenueRequestId);
                        
                        if(isset($pendingInspections) && is_array($pendingInspections) && count($pendingInspections) > 0)
                        {
                            $this->load->library('email');
                            $counter = 1;
                            foreach($pendingInspections as $inspection)
                            {
                                $this->_data["company_name"] = $inspection["facilityNameEn"];
                                $this->_data["subvenue"] = $inspection["subvenueNameEn"];
                                $this->_data["date"] = date("Y-m-d h:i A", strtotime($inspection["requestDateTime"]))  ;
                                $this->_data["subvenue_key_id"] = $inspection["id"];
                                $this->_data["admin_url"] = DOMAIN_BASE_URL;
                                
                                
                                $message = $this->load->view("subvenue_email_template", $this->_data, TRUE);
                                file_put_contents(FILE_SERVER_PATH.$counter."_new_".$subvenueRequestId."_subvenue_registration.html", $message);
                                
                                $hosList  = $this->PermitSubvenue_model->getConcernedHOSList("subvenue_verification");
                                $subject= "New Subvenue Registered";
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
                                $counter = $counter+1;
                            }
                        }
                        
                        
                    }
                    else
                    {
                        $error_code =  1003;
                        $msg =  "General error, please try again";
                        $msg_arb = "General error, please try again";
                    }
                    
                }
                
                
                
            }
            else
            {
                $error_code =  1002;
                $msg =  "Venue license,trade license or venue type is missing";
                $msg_arb = "Venue license,trade license or venue type is missing";
            }
            
            
        }else{
            $error_code =  1001;
            $msg =  "Mandatory parameters are missing";
            $msg_arb = "Mandatory parameters are missing";
        }
        
        
        
        if($error_code ==0)
        {
            $this->set_response([
                'Status' => 1,
                'Description' => "SubVenue registration request received successfully",
                'Description_Arb' =>"SubVenue registration request received successfully",
                "ReferenceNumber"=>$venueLicenseNumber
                
            ], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code*/
        }
        else
        {
            $this->set_response([
                'Status' => 0,
                'ErrorCode' => $error_code,
                'Description' => $msg,
                'Description_Arb' => $msg_arb
                
            ], REST_Controller::HTTP_BAD_REQUEST); // NOT_FOUND (404) being the HTTP response code*/
            
        }
    }
    
    function SubVenueRegistrationAmendmentRequest_post()
    {
        $error_code =  0;
        $msg = "";
        $msg_arb = "";
        $referenceNumber = "";
        
        $postdata = stripslashes(file_get_contents("php://input")) ;
        $this->Sql_model->insertRecord("epermit_request_log", array("request"=>$postdata));
        $data =  json_decode($postdata , true);
        
        
        
        if(
            isset($data["venueLicenseNumber"])
            && $data["venueLicenseNumber"]!= ""
            && isset($data["amendmentRecordId"])
            && $data["amendmentRecordId"]!= ""
            && isset($data["venueType"])
            && $data["venueType"]!= ""
            && isset($data["tradeLicenseNumber"])
            && is_array($data["subvenueList"])
            && count($data["subvenueList"]) > 0
            
            )
        {
            
            // get pool data 
            $complaintPoolTaskTimeData  = $this->Sql_model->get_table_colums('general_setting', "*", " WHERE setting_key =  'external_pool'", true);
            $poolData   = $this->Sql_model->get_table_colums('pool_settings', "id", " WHERE pool_type =  'external_pool'", true);
            $poolId = (isset($poolData["id"]) && $poolData["id"]!= "" && $poolData["id"] > 0)?$poolData["id"]:0;
            $start_date_time =  date('Y-m-d H:i', time());
            
            $taskDueDateTime = (isset($complaintPoolTaskTimeData["setting_value"]) && $complaintPoolTaskTimeData["setting_value"]!= "")?($complaintPoolTaskTimeData["setting_value"]*3600):10800;
            
           // $taskDueDateTime = (isset($complaintPoolTaskTimeData["setting_value"]) && $complaintPoolTaskTimeData["setting_value"]!= "")?"+".$complaintPoolTaskTimeData["setting_value"]." hours":"+3 hours";
            //$new_timestamp = strtotime($taskDueDateTime, time());
            $due_date_time =   date('Y-m-d H:i', time()+$taskDueDateTime); 
            
            
            $venueLicenseNumber = (isset($data["venueLicenseNumber"]) && $data["venueLicenseNumber"]!= "")? $data["venueLicenseNumber"]:"";
            $amendmentRecordId = (isset($data["amendmentRecordId"]) && $data["amendmentRecordId"]!= "")? $data["amendmentRecordId"]:"";
            $venueType = (isset($data["venueType"]) && $data["venueType"]!= "")? $data["venueType"]:"";
            $licenseSource = (isset($data["licenseSource"]) && $data["licenseSource"]!= "")? $data["licenseSource"]:"";
            $tradeLicenseNumber = (isset($data["tradeLicenseNumber"]) && $data["tradeLicenseNumber"]!= "")? $data["tradeLicenseNumber"]:"";
            $facilityNameAr = (isset($data["facilityNameAr"]) && $data["facilityNameAr"]!= "")? $data["facilityNameAr"]:"";
            $facilityNameEn = (isset($data["facilityNameEn"]) && $data["facilityNameEn"]!= "")? $data["facilityNameEn"]:"";
            $venueAddress = (isset($data["venueAddress"]) && $data["venueAddress"]!= "")? $data["venueAddress"]:"";
            $licenseValidUntil = (isset($data["licenseValidUntil"]) && $data["licenseValidUntil"]!= "")? $data["licenseValidUntil"]:"";
            $contact_name = (isset($data["contact_name"]) && $data["contact_name"]!= "")? trim($data["contact_name"]):"";
            $contact_mobile_no = (isset($data["contact_mobile_no"]) && $data["contact_mobile_no"]!= "")? trim($data["contact_mobile_no"]):"";
            
            $subvenueList = (isset($data["subvenueList"]) && is_array($data["subvenueList"]) && count($data["subvenueList"]) > 0)? $data["subvenueList"]:array();
            
            $subvenueRequestId = 0;
            if($venueLicenseNumber!= "" && $amendmentRecordId!= "" &&  $venueType!= "" && $licenseSource!= ""  && count($subvenueList) > 0)
            {
               
                
                // check for establishemnt
                $isCompanyPresent = false;
                $source = "";
                $companyData = array();
                $companyId = 0;
                
                if($tradeLicenseNumber!= "")
                {
                    
                    if(strtolower($licenseSource) == "department of economic development"  || strtolower($licenseSource) == "department of economy and tourism"  || strtolower($licenseSource) == "department of tourism and commerce marketing" )
                    {
                        $companyData = $this->Sql_model->get_table_colums("companies", "id", " WHERE license_info = '".$tradeLicenseNumber."'", true);
                    }else{
                        $companyData = $this->PermitSubvenue_model->getSubvenueCompanyByLicenseAndSourceName($tradeLicenseNumber, $licenseSource);
                        $source = "nonded";
                    }
                    
                    if(isset($companyData["id"]) && $companyData["id"]!= "")
                    {
                        $isCompanyPresent = true;
                        $companyId =  $companyData["id"];
                        
                    }
                }
                else
                {
                    
                    
                    if(strtolower($licenseSource) == "department of economic development"  || strtolower($licenseSource) == "department of economy and tourism"  || strtolower($licenseSource) == "department of tourism and commerce marketing" )
                    {
                        $companyData = $this->Sql_model->get_table_colums("companies", "id", " WHERE company_name = '".$facilityNameEn."'", true);
                    }else{
                        $companyData = $this->PermitSubvenue_model->getSubvenueCompanyByNameAndSourceName($facilityNameEn, $licenseSource);
                        $source = "nonded";
                    }
                    
                    if(isset($companyData["id"]) && $companyData["id"]!= "")
                    {
                        $isCompanyPresent = true;
                        $companyId =  $companyData["id"];
                    }
                    
                }
                
                if($isCompanyPresent == false)
                {
                    $comanyData = array("company_name"=>$facilityNameEn, "company_name_arabic"=>$facilityNameAr , "address"=>$venueAddress, "sync_with_vms"=>1, "created_date"=> date('Y-m-d H:i',time()) );
                    
                    if($tradeLicenseNumber!= "")
                    {
                        $comanyData["license_info"] =  $tradeLicenseNumber;
                    }
                    
                    if($licenseValidUntil != "")
                    {
                        $validUnitl  = strtotime($licenseValidUntil);
                        
                        $license_expire_date = date('Y-m-d',$validUnitl);
                        $comanyData["license_expire_date"] =  $license_expire_date;
                        
                    }
                    
                    $companyId =  $this->Sql_model->insertRecord("companies", $comanyData);
                }
                else if($isCompanyPresent == true &&   $source == "nonded" &&  $companyId > 0)
                {
                    $comanyData = array("company_name"=>$facilityNameEn, "company_name_arabic"=>$facilityNameAr , "address"=>$venueAddress, "sync_with_vms"=>1, "created_date"=> date('Y-m-d H:i',time()) );
                    
                    if($tradeLicenseNumber!= "")
                    {
                        $comanyData["license_info"] =  $tradeLicenseNumber;
                    }
                    
                    if($licenseValidUntil != "")
                    {
                        $validUnitl  = strtotime($licenseValidUntil);
                        
                        $license_expire_date = date('Y-m-d',$validUnitl);
                        $comanyData["license_expire_date"] =  $license_expire_date;
                        
                    }
                    
                    $this->Sql_model->updateRecord("companies", $comanyData, array("id"=>$companyId));
                    //$this->Sql_model->insertRecord("companies", $comanyData);
                    
                    
                }
                
                if($companyId > 0)
                {
                    $companySource = $this->Sql_model->get_table_colums("subvenue_license_source", "id", " WHERE company_id =".$companyId." ", true);
                    if(isset($companySource["id"]) && $companySource["id"]!= "" && $companySource["id"] > 0)
                    {
                        $this->Sql_model->updateRecord("subvenue_license_source", array("licenseSource"=>$licenseSource), array("id"=>$companySource["id"]));
                    }else
                    {
                        $this->Sql_model->insertRecord("subvenue_license_source", array("licenseSource"=>$licenseSource, "company_id"=>$companyId ));
                    }
                }
                
                
                // check for subvenue section 
                $RecordType = "";
                $recordData  = $this->Sql_model->get_table_colums("subvenues_ins_requests", "id , amendmentRecordId", " WHERE venueLicenseNumber= '".$venueLicenseNumber."' AND tradeLicenseNumber = '".$tradeLicenseNumber."' ", true);
                
                if(isset($recordData["id"]) && $recordData["id"]!= "" && $recordData["id"] > 0)
                {
                    
                    $recordDataCheckAmendmend  = $this->Sql_model->get_table_colums("subvenues_ins_requests", "id , amendmentRecordId", " WHERE venueLicenseNumber= '".$venueLicenseNumber."' AND tradeLicenseNumber = '".$tradeLicenseNumber."' AND amendmentRecordId = '".$amendmentRecordId."'", true);
                    
                   
                    
                    if(isset($recordDataCheckAmendmend["id"]) && $recordDataCheckAmendmend["id"]!= "" && $recordDataCheckAmendmend["id"] > 0)
                    {
                        $RecordType = "oldAmendmendRecord";
                        $subvenueRequestId = $recordDataCheckAmendmend["id"];
                    }
                    else 
                    {
                        $recordDataCheckNewAmend  = $this->Sql_model->get_table_colums("subvenues_ins_requests", "id , amendmentRecordId", " WHERE venueLicenseNumber= '".$venueLicenseNumber."' AND tradeLicenseNumber = '".$tradeLicenseNumber."'", true);
                        
                        if(isset($recordDataCheckNewAmend["id"]) && $recordDataCheckNewAmend["id"]!= "" && $recordDataCheckNewAmend["id"] > 0 && $recordDataCheckNewAmend["amendmentRecordId"]!="" )
                        {
                            $RecordType="newEmendmendRecord";
                           
                        }else
                        {
                            $RecordType= "oldAmendmendRecord";
                            $subvenueRequestId = $recordDataCheckNewAmend["id"];
                            
                        }
                    }
                    
                }else {
                    $RecordType  = "newRecord";
                }
               
                
                if($RecordType!= "newRecord")
                {
                   
                  //  $subvenueRequestId =  $recordData["id"]; 
                    $requestFields = array("venueLicenseNumber"=>$venueLicenseNumber , "venueType"=>$venueType, "licenseSource"=>$licenseSource,
                        "tradeLicenseNumber"=>$tradeLicenseNumber, "facilityNameAr"=>$facilityNameAr,
                        "facilityNameEn"=>$facilityNameEn, "venueAddress"=>$venueAddress,
                        "licenseValidUntil"=>$licenseValidUntil, "amendmentRecordId"=>$amendmentRecordId, "amendDateTime"=>date("Y-m-d H:i:s", time()) ,
                        "contact_name"=> $contact_name, "contact_mobile_no"=>$contact_mobile_no
                    );
                    
                    if($companyId > 0)
                    {
                        $requestFields["company_id"] =  $companyId;
                    }
                    
                    
                    
                    if($RecordType== "newEmendmendRecord")
                    {
                        $subvenueRequestId  = $this->Sql_model->insertRecord("subvenues_ins_requests", $requestFields);
                        
                       
                    }
                    else 
                    {
                        $this->Sql_model->updateRecord("subvenues_ins_requests", $requestFields, array("id"=>$subvenueRequestId));
                        
                    }
                    
                  
                    
                    if( $subvenueRequestId > 0)
                    {
                        
                        $requestFields["request_id"] = $subvenueRequestId;
                        $this->Sql_model->insertRecord("subvenues_ins_requests_history", $requestFields);
                        
                       
                        
                        foreach ($subvenueList as $subvenueRecord)
                        {
                            
                            $subvenueListId  = 0;
                            $subvenueRecordFields = array(
                                "status"=>isset($subvenueRecord["status"])?$subvenueRecord["status"]:"",
                                "subvenueId"=>isset($subvenueRecord["subvenueId"])? $subvenueRecord["subvenueId"]:"",
                                "inspectionStatus"=>isset($subvenueRecord["inspectionStatus"])? $subvenueRecord["inspectionStatus"]:"",
                                "subvenueComment"=>isset($subvenueRecord["subvenueComment"])? $subvenueRecord["subvenueComment"]:"",
                                "subvenueNameAr"=>isset($subvenueRecord["subvenueNameAr"])?$subvenueRecord["subvenueNameAr"]:"",
                                "subvenueNameEn"=>isset($subvenueRecord["subvenueNameEn"])? $subvenueRecord["subvenueNameEn"]: "",
                                "subvenueWidth"=>isset($subvenueRecord["subvenueWidth"]) ? $subvenueRecord["subvenueWidth"]:"",
                                "subvenueLength"=>isset($subvenueRecord["subvenueLength"]) ? $subvenueRecord["subvenueLength"]:"",
                                "subvenueType"=>isset($subvenueRecord["subvenueType"])? $subvenueRecord["subvenueType"]:"",
                                "subvenueLocation"=>isset($subvenueRecord["subvenueLocation"]) ? $subvenueRecord["subvenueLocation"] :"",
                                "subvenueClubContinent"=>isset($subvenueRecord["subvenueClubContinent"]) ? $subvenueRecord["subvenueClubContinent"]:"",
                                "subvenueClubTheme"=>isset($subvenueRecord["subvenueClubTheme"]) ? $subvenueRecord["subvenueClubTheme"]:"",
                                "subvenueRequestId"=>$subvenueRequestId,
                                "assignedTaskStatus"=>"Pending",
                                "request_type"=>"amend",
                                "is_posted"=>"no",
                                "capacity"=>isset($subvenueRecord["capacity"]) ? $subvenueRecord["capacity"]:"",
                                "expiryDate"=>isset($subvenueRecord["expiryDate"]) ? $subvenueRecord["expiryDate"]:"",
                                "request_datetime"=>date("Y-m-d H:i:s", time())
                                
                            );
                            
                            $subVenueListData   = $this->Sql_model->get_table_colums("subvenue_list", "id", " WHERE subvenueId = ".$subvenueRecord["subvenueId"]." AND subvenueRequestId = ".$subvenueRequestId." ", true);
                            
                           
                            if(isset($subVenueListData["id"]) && $subVenueListData["id"]!= "" && $subVenueListData["id"] > 0)
                            {
                               
                                $subvenueListId =  $subVenueListData["id"];
                                $subvenueListIdStatus =   $this->Sql_model->updateRecord("subvenue_list", $subvenueRecordFields, array("id"=>$subVenueListData["id"]));
                                
                                if($subvenueListIdStatus  == false)
                                {
                                    $error_code =  1003;
                                    $msg =  "General error, please try again";
                                    $msg_arb = "General error, please try again";
                                    break;
                                }
                                
                            }else
                            {
                               
                                $subvenueListId  = $this->Sql_model->insertRecord("subvenue_list", $subvenueRecordFields);
                                
                                if($subvenueListId < 1)
                                {
                                    $error_code =  1003;
                                    $msg =  "General error, please try again";
                                    $msg_arb = "General error, please try again";
                                    break;
                                }
                            }
                            
                            if($subvenueListId > 0 )
                            {
                                //add pool task
                                if(strtolower($subvenueRecord["inspectionStatus"]) ==  "pending inspection" && $poolId > 0 && $companyId > 0)
                                {
                                    $subvenueTaskData    = $this->Sql_model->get_table_colums("tasks", "id", " WHERE subvenu_verification_id = ".$subvenueListId." AND is_pool_task =  1 AND  poolID = ".$poolId."  AND task_status!= 'completed'", true);
                                    
                                    if(!isset($subvenueTaskData["id"]))
                                    {
                                        $poolArray = array(
                                            'priority'=>2,
                                            'inspection_type_id'=>1,
                                            'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                                            "inspection_type"=>"single-task", "group_id"=>1 , "subvenu_verification_id"=>$subvenueListId , "company_id"=> $companyId,
                                            "is_pool_task"=>1,  "poolID"=>$poolId, "company_id"=>$companyId
                                        );
                                        
                                        $this->Sql_model->insertRecord('tasks', $poolArray);
                                        
                                    }
                                    
                                }
                                
                                $subvenueRecordFields["subvenue_list_id"] = $subvenueListId;
                                $this->Sql_model->insertRecord("subvenue_list_history", $subvenueRecordFields);
                            }
                        }
                        
                        
                        
                        //send email to HOS for subvenue registation.
                        
                        $pendingInspections = $this->PermitSubvenue_model->getSubvenuePendingInspectionById($subvenueRequestId);
                        
                        
                        if(isset($pendingInspections) && is_array($pendingInspections) && count($pendingInspections) > 0)
                        {
                            
                            $this->load->library('email');
                            $counter = 1;
                            foreach($pendingInspections as $inspection)
                            {
                                $this->_data["company_name"] = $inspection["facilityNameEn"];
                                $this->_data["subvenue"] = $inspection["subvenueNameEn"];
                                $this->_data["date"] = date("Y-m-d h:i A", strtotime($inspection["requestDateTime"]))  ;
                                $this->_data["subvenue_key_id"] = $inspection["id"];
                                $this->_data["admin_url"] = DOMAIN_BASE_URL;
                                
                                
                                $message = $this->load->view("subvenue_email_template", $this->_data, TRUE);
                                file_put_contents(FILE_SERVER_PATH.$counter."_amend_".$subvenueRequestId."_subvenue_amendment.html", $message);
                                
                                $hosList  = $this->PermitSubvenue_model->getConcernedHOSList("subvenue_verification");
                                $subject= "New Subvenue Registered";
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
                                
                                $counter = $counter+1;
                                
                            }
                        }
                        
                        
                    }
                    else
                    {
                        $error_code =  1003;
                        $msg =  "General error, please try again";
                        $msg_arb = "General error, please try again";
                    }
                    
                    
                    
                }
                else
                {
                    
                    /*  $error_code =  1005;
                     $msg =  "No record found for Venue registration number: ".$venueLicenseNumber."";
                     $msg_arb = "No record found for Venue registration number: ".$venueLicenseNumber.""; */
                    
                    $requestFields = array("venueLicenseNumber"=>$venueLicenseNumber , "venueType"=>$venueType, "licenseSource"=>$licenseSource,
                        "tradeLicenseNumber"=>$tradeLicenseNumber, "facilityNameAr"=>$facilityNameAr,
                        "facilityNameEn"=>$facilityNameEn, "venueAddress"=>$venueAddress, "licenseValidUntil"=>$licenseValidUntil,
                        "amendmentRecordId"=>$amendmentRecordId, "amendDateTime"=>date("Y-m-d H:i:s", time()), "contact_name"=> $contact_name, "contact_mobile_no"=>$contact_mobile_no
                    );
                    
                    if($companyId > 0)
                    {
                        $requestFields["company_id"] =  $companyId;
                    }
                    
                    $subvenueRequestId  = $this->Sql_model->insertRecord("subvenues_ins_requests", $requestFields);
                    
                    
                    if( $subvenueRequestId >0)
                    {
                        foreach ($subvenueList as $subvenueRecord){
                            
                            $subvenueRecordFields = array(
                                "status"=>$subvenueRecord["status"],
                                "subvenueId"=>$subvenueRecord["subvenueId"],
                                "inspectionStatus"=>$subvenueRecord["inspectionStatus"],
                                "subvenueComment"=>$subvenueRecord["subvenueComment"],
                                "subvenueNameAr"=>$subvenueRecord["subvenueNameAr"],
                                "subvenueNameEn"=>$subvenueRecord["subvenueNameEn"],
                                "subvenueWidth"=>$subvenueRecord["subvenueWidth"],
                                "subvenueLength"=>$subvenueRecord["subvenueLength"],
                                "subvenueType"=>$subvenueRecord["subvenueType"],
                                "subvenueLocation"=>$subvenueRecord["subvenueLocation"],
                                "subvenueClubContinent"=>$subvenueRecord["subvenueClubContinent"],
                                "subvenueClubTheme"=>$subvenueRecord["subvenueClubTheme"],
                                "subvenueRequestId"=>$subvenueRequestId,
                                "assignedTaskStatus"=>"Pending",
                                "request_type"=>"amend",
                                "is_posted"=>"no",
                                "capacity"=>isset($subvenueRecord["capacity"]) ? $subvenueRecord["capacity"]:"",
                                "expiryDate"=>isset($subvenueRecord["expiryDate"]) ? $subvenueRecord["expiryDate"]:"",
                                "request_datetime"=>date("Y-m-d H:i:s", time())
                                
                            );
                            $subvenueListId  = $this->Sql_model->insertRecord("subvenue_list", $subvenueRecordFields);
                            
                            if($subvenueListId < 1)
                            {
                                $error_code =  1003;
                                $msg =  "General error, please try again";
                                $msg_arb = "General error, please try again";
                                break;
                            }
                            
                            if($subvenueListId > 0 )
                            {
                                
                                //add pool task
                                if(strtolower($subvenueRecord["inspectionStatus"]) ==  "pending inspection" && $poolId > 0 && $companyId > 0)
                                {
                                    $subvenueTaskData    = $this->Sql_model->get_table_colums("tasks", "id", " WHERE subvenu_verification_id = ".$subvenueListId." AND is_pool_task =  1 AND  poolID = ".$poolId." AND task_status!='completed' ", true);
                                    
                                    if(!isset($subvenueTaskData["id"]))
                                    {
                                        $poolArray = array(
                                            'priority'=>2,
                                            'inspection_type_id'=>1,
                                            'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                                            "inspection_type"=>"single-task", "group_id"=>1 , "subvenu_verification_id"=>$subvenueListId , "company_id"=> $companyId,
                                            "is_pool_task"=>1,  "poolID"=>$poolId, "company_id"=>$companyId
                                        );
                                        
                                        $this->Sql_model->insertRecord('tasks', $poolArray);
                                        
                                    }
                                    
                                }
                                
                                $subvenueRecordFields["subvenue_list_id"] = $subvenueListId;
                                $this->Sql_model->insertRecord("subvenue_list_history", $subvenueRecordFields);
                            }
                        }
                        
                        
                        //send email to HOS for subvenue registation.
                        
                        $pendingInspections = $this->PermitSubvenue_model->getSubvenuePendingInspectionById($subvenueRequestId);
                        
                        
                        if(isset($pendingInspections) && is_array($pendingInspections) && count($pendingInspections) > 0)
                        {
                            
                            $this->load->library('email');
                            
                            $counter = 1;
                            foreach($pendingInspections as $inspection)
                            {
                                $this->_data["company_name"] = $inspection["facilityNameEn"];
                                $this->_data["subvenue"] = $inspection["subvenueNameEn"];
                                $this->_data["date"] = date("Y-m-d h:i A", strtotime($inspection["requestDateTime"]))  ;
                                $this->_data["subvenue_key_id"] = $inspection["id"];
                                $this->_data["admin_url"] = DOMAIN_BASE_URL;
                                
                                
                                $message = $this->load->view("subvenue_email_template", $this->_data, TRUE);
                                file_put_contents(FILE_SERVER_PATH.$counter."_amend_new".$subvenueRequestId."_subvenue_amendment.html", $message);
                                
                                $hosList  = $this->PermitSubvenue_model->getConcernedHOSList("subvenue_verification");
                                $subject= "New Subvenue Registered";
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
                                 $counter = $counter+1;
                                
                            }
                        }
                        
                        
                    }
                    else
                    {
                        $error_code =  1003;
                        $msg =  "General error, please try again";
                        $msg_arb = "General error, please try again";
                    }
                }
                
                
                
            }
            else
            {
                $error_code =  1002;
                $msg =  "Venue license, trade license, amendment id  or venue type is missing";
                $msg_arb = "Venue license, trade license, amendment id  or venue type is missing";
            }
            
            
        }
        else
        {
         
            $error_code =  1001;
            $msg =  "Mandatory parameters are missing";
            $msg_arb = "Mandatory parameters are missing";
        }
        
        
        
        if($error_code ==0)
        {
            $this->set_response([
                'Status' => 1,
                'Description' => "SubVenue registration amendment request received successfully",
                'Description_Arb' =>"SubVenue registration amendment request received successfully",
                "ReferenceNumber"=>$venueLicenseNumber
                
            ], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code*/
        }
        else
        {
            $this->set_response([
                'Status' => 0,
                'ErrorCode' => $error_code,
                'Description' => $msg,
                'Description_Arb' => $msg_arb
                
            ], REST_Controller::HTTP_BAD_REQUEST); // NOT_FOUND (404) being the HTTP response code*/
            
        }
    }
    
    
    
    
    
}
