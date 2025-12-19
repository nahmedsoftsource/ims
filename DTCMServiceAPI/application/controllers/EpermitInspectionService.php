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
class EpermitInspectionService extends REST_Controller {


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
        $this->methods['RequestForViolationMoreInfo_post']['limit'] = 10000; // 100000 requests per hour per user/key
        $this->methods['PushInspectionUpdates_post']['limit'] = 10000; // 100000 requests per hour per user/key

    }


    function ClassificationHHRequest_post()
    {
        $error_code =  0;
        $msg = "";
        $msg_arb = "";
        $referenceNumber = "";

         $postdata = stripslashes(file_get_contents("php://input")) ;
       $this->Sql_model->insertRecord("epermit_request_log", array("request"=>$postdata));

        $data =  json_decode($postdata , true);


        if(isset($data["Classification"])
            && is_array($data["Classification"])
            && isset($data["Classification"]["Record"])
            && $data["Classification"]["Record"]!= ""
            && isset($data["Classification"]["Unit"])
            && is_array($data["Classification"]["Unit"])
            && isset($data["Classification"]["Operator"])
            && is_array($data["Classification"]["Operator"])
            && isset($data["Classification"]["Type"]) && $data["Classification"]["Type"]!= ""
        )
        {
            $recordId = 0;
            $companyId = 0;
            $type = $data["Classification"]["Type"];
            $request = $data["Classification"];

            $Record = (isset($request["Record"]) && $request["Record"]!="")? trim($request["Record"]):"";

            $Unit = (isset($request["Unit"]) && is_array($request["Unit"]))? $request["Unit"]:array();
            $Operator = (isset($request["Operator"]) && is_array($request["Operator"]))? $request["Operator"]:array();

            if($Record!= "" &&  count($Unit) > 0 && count($Operator) > 0)
            {

                $referenceNumber =  $Record;
                if(strtolower($type)== "new")
                {
                    $recordId  = $this->Sql_model->insertRecord("hh_classification", array("record"=>$Record, "status"=>"Pending"));

                    if( $recordId >0)
                    {
                        // hh classification units
                        $unitRecord = (isset($Unit["Record"]) && $Unit["Record"]!= "")? trim($Unit["Record"]):"" ;
                        $unitCustomFields = (isset($Unit["customFields"]) && is_array($Unit["customFields"]) && count($Unit["customFields"]) > 0)? $Unit["customFields"]: array();

                        if($unitRecord!="" &&  count($unitCustomFields) >0)
                        {
                            $unitRecordId  = $this->Sql_model->insertRecord("hh_unit_operator", array("hh_cls_id"=>$recordId,  "record"=>$unitRecord, "name"=>"Unit"));

                            if($unitRecordId!="" && $unitRecordId >0)
                            {
                                foreach ($unitCustomFields as $unitCustomField){
                                    $unitCustomFieldId  = $this->Sql_model->insertRecord("hh_cls_customfields", array("unit_id"=>$unitRecordId,  "group_name"=>$unitCustomField["groupName"]));

                                    if($unitCustomFieldId > 0)
                                    {
                                        $fields =  (isset($unitCustomField["fields"]) && is_array($unitCustomField["fields"]) && count($unitCustomField["fields"]) > 0)? $unitCustomField["fields"]: array();

                                        if(count($fields) > 0)
                                        {
                                            foreach ($fields as $field){

                                                $customFieldValueId = $this->Sql_model->insertRecord("hh_cls_customfieldvalues", array(
                                                    "field_id"=>$unitCustomFieldId,
                                                    "fieldname"=>(isset($field["fieldName"]))?$field["fieldName"]:"",
                                                    "fieldlabel"=>(isset($field["fieldLabel"]))?$field["fieldLabel"]:"",
                                                    "fieldvalue"=>(isset($field["value"]))?$field["value"]:""
                                                ));

                                                if($customFieldValueId == false)
                                                {
                                                    $error_code =  1007;
                                                    $msg =  "There is error in inserting unit custom fields record";
                                                    $msg_arb = "There is error in inserting unit custom fields record";
                                                    break;
                                                }
                                            }

                                            if( $error_code > 0)
                                            {
                                                break;
                                            }

                                        }else{
                                            $error_code =  1005;
                                            $msg =  "Classification unit record id or custom fields are missing";
                                            $msg_arb = "Classification unit record id or custom fields are missing";
                                            break;
                                        }
                                    }
                                    else{
                                        $error_code =  1003;
                                        $msg =  "General error, please try again";
                                        $msg_arb = "General error, please try again";
                                        break;
                                    }
                                }

                            }else{
                                $error_code =  1003;
                                $msg =  "General error, please try again";
                                $msg_arb = "General error, please try again";
                            }
                        }else{
                            $error_code =  1005;
                            $msg =  "Classification unit record id or custom fields are missing";
                            $msg_arb = "Classification unit record id or custom fields are missing";
                        }



                        //operator classification units
                        // hh classification units
                        $operatorRecord = (isset($Operator["Record"]) && $Operator["Record"]!= "")? trim($Operator["Record"]):"" ;
                        $operatorCustomFields = (isset($Operator["customFields"]) && is_array($Operator["customFields"]) && count($Operator["customFields"]) > 0)? $Operator["customFields"]: array();

                        $LicenseNumber = "";
                        $CompanyName = "";
                        $ExpiryDate = "";
                        $AreaName = "";
                        $WorkPhone = "";
                        $Email = "";
                       
                        
                        if($operatorRecord!="" &&  count($operatorCustomFields) >0)
                        {
                            $operatorRecordId  = $this->Sql_model->insertRecord("hh_unit_operator", array("hh_cls_id"=>$recordId,  "record"=>$operatorRecord, "name"=>"Operator"));

                            if($operatorRecordId!="" && $operatorRecordId >0)
                            {
                                foreach ($operatorCustomFields as $operatorCustomField)
                                {
                                    $operatorCustomFieldId  = $this->Sql_model->insertRecord("hh_cls_customfields", array("unit_id"=>$operatorRecordId,  "group_name"=>$operatorCustomField["groupName"]));

                                    if($operatorCustomFieldId > 0)
                                    {
                                        $operatorFields =  (isset($operatorCustomField["fields"]) && is_array($operatorCustomField["fields"]) && count($operatorCustomField["fields"]) > 0)? $operatorCustomField["fields"]: array();

                                        if(count($operatorFields) > 0)
                                        {
                                            foreach ($operatorFields as $operatorField){

                                                $operatorCustomFieldValueId = $this->Sql_model->insertRecord("hh_cls_customfieldvalues", array(
                                                    "field_id"=>$operatorCustomFieldId,
                                                    "fieldname"=>(isset($operatorField["fieldName"]))?$operatorField["fieldName"]:"",
                                                    "fieldlabel"=>(isset($operatorField["fieldLabel"]))?$operatorField["fieldLabel"]:"",
                                                    "fieldvalue"=>(isset($operatorField["value"]))?$operatorField["value"]:""
                                                ));
                                                
                                                if(strtolower(trim($operatorField["fieldName"]))  == "initial approval number")
                                                {
                                                    $LicenseNumber = trim($operatorField["value"]);
                                                }
                                                
                                                if(strtolower(trim($operatorField["fieldName"]))   == "company name")
                                                {
                                                    $CompanyName = trim($operatorField["value"]);
                                                }
                                                if(strtolower(trim($operatorField["fieldName"]))  == "expiry date")
                                                {
                                                    $ExpiryDate = trim($operatorField["value"]);
                                                }
                                                if(strtolower(trim($operatorField["fieldName"]))  == "area name")
                                                {
                                                    $AreaName = trim($operatorField["value"]);
                                                }
                                                if(strtolower(trim($operatorField["fieldName"]))  == "work phone")
                                                {
                                                    $WorkPhone = trim($operatorField["value"]);
                                                }
                                                if(strtolower(trim($operatorField["fieldName"]))  == "email")
                                                {
                                                    $Email = trim($operatorField["value"]);
                                                }
                                               

                                                if($operatorCustomFieldValueId == false)
                                                {
                                                    $error_code =  1006;
                                                    $msg =  "There is error in inserting operator custom fields record";
                                                    $msg_arb = "There is error in inserting operator custom fields record";
                                                    break;
                                                }
                                            }

                                            if( $error_code > 0)
                                            {
                                                break;
                                            }

                                        }else{
                                            $error_code =  1005;
                                            $msg =  "Classification operator record id or custom fields are missing";
                                            $msg_arb = "Classification operator record id or custom fields are missing";
                                            break;
                                        }
                                    }
                                    else{
                                        $error_code =  1003;
                                        $msg =  "General error, please try again";
                                        $msg_arb = "General error, please try again";
                                        break;
                                    }
                                }

                            }else{
                                $error_code =  1003;
                                $msg =  "General error, please try again";
                                $msg_arb = "General error, please try again";
                            }
                        }else{
                            $error_code =  1005;
                            $msg =  "Classification operator record id or custom fields are missing";
                            $msg_arb = "Classification operator record id or custom fields are missing";
                        }

                        if($LicenseNumber!= "" && $CompanyName!= "" && $ExpiryDate!= "")
                        {
                            
                          $companyId = 0;
                            $companyData   = $this->Sql_model->get_table_colums("companies", "id", " WHERE license_info= '".$LicenseNumber."'", true);
                            if(isset($companyData["id"]) && $companyData["id"]!= "" && $companyData["id"] > 0)
                            {
                                $companyId =  $companyData["id"];
                            }
                            else 
                            {
                                $validUnitl  = strtotime($ExpiryDate);
                                
                                $license_expire_date = date('Y-m-d',$validUnitl);
                                
                                $companyField = array("company_name"=>$CompanyName , "company_name_arabic"=>$CompanyName, "license_info"=>$LicenseNumber,
                                    "license_expire_date"=>$license_expire_date, "address"=>$AreaName, "phone_no"=>$WorkPhone, "email_address"=>$Email, "sync_with_vms"=>"1");
                                
                                $companyId =   $this->Sql_model->insertRecord("companies",$companyField );
                                
                            }
                            
                           
                        }



                    }else{
                        $error_code =  1003;
                        $msg =  "General error, please try again";
                        $msg_arb = "General error, please try again";
                    }

                }
                else if (strtolower($type) == "amend")
                {
                    $recordData  = $this->Sql_model->get_table_colums("hh_classification", "id", " WHERE record= '".$Record."'", true);
                    if(isset($recordData["id"]) && $recordData["id"] > 0)
                    {

                        $recordId = $recordData["id"];
                        // hh classification units
                        $unitRecord = (isset($Unit["Record"]) && $Unit["Record"]!= "")? trim($Unit["Record"]):"" ;
                        $unitCustomFields = (isset($Unit["customFields"]) && is_array($Unit["customFields"]) && count($Unit["customFields"]) > 0)? $Unit["customFields"]: array();

                        if($unitRecord!="" &&  count($unitCustomFields) >0)
                        {
                            $unitRecordIdData  = $this->Sql_model->get_table_colums("hh_unit_operator", "id", " WHERE hh_cls_id= '".$recordId."'  AND record = '".$unitRecord."'  AND name='Unit'", true);

                            if(isset($unitRecordIdData["id"]) && $unitRecordIdData["id"] > 0)
                            {
                                $unitRecordId =  $unitRecordIdData["id"];
                            }else{
                                $unitRecordId  = $this->Sql_model->insertRecord("hh_unit_operator", array("hh_cls_id"=>$recordId,  "record"=>$unitRecord, "name"=>"Unit"));

                            }

                            if($unitRecordId!="" && $unitRecordId >0)
                            {
                                foreach ($unitCustomFields as $unitCustomField){

                                    $unitCustomFieldIdData  = $this->Sql_model->get_table_colums("hh_cls_customfields", "id", " WHERE unit_id= ".$unitRecordId."  AND group_name = '".$unitCustomField["groupName"]."'", true);

                                    if(isset($unitCustomFieldIdData["id"]) && $unitCustomFieldIdData["id"] >0 )
                                    {
                                        $unitCustomFieldId =   $unitCustomFieldIdData["id"];
                                    }else{
                                        $unitCustomFieldId  = $this->Sql_model->insertRecord("hh_cls_customfields", array("unit_id"=>$unitRecordId,  "group_name"=>$unitCustomField["groupName"]));

                                    }


                                    if($unitCustomFieldId > 0)
                                    {
                                        $fields =  (isset($unitCustomField["fields"]) && is_array($unitCustomField["fields"]) && count($unitCustomField["fields"]) > 0)? $unitCustomField["fields"]: array();

                                        if(count($fields) > 0)
                                        {
                                            foreach ($fields as $field){

                                                $customFieldValueIdData   = $this->Sql_model->get_table_colums("hh_cls_customfieldvalues", "id", " WHERE field_id= ".$unitCustomFieldId."  AND fieldname = '".$field["fieldName"]."' AND fieldlabel = '".$field["fieldLabel"]."'", true);


                                                $customFieldValueField =  array(
                                                    "field_id"=>$unitCustomFieldId,
                                                    "fieldname"=>isset($field["fieldName"])? $field["fieldName"]:"",
                                                    "fieldlabel"=>isset($field["fieldLabel"])?$field["fieldLabel"]:"",
                                                    "fieldvalue"=>isset($field["value"])?$field["value"]:""
                                                );

                                                if(isset($customFieldValueIdData["id"]) &&  $customFieldValueIdData["id"] > 0)
                                                {
                                                    $customFieldValueId = $customFieldValueIdData["id"];

                                                    $this->Sql_model->updateRecord("hh_cls_customfieldvalues", $customFieldValueField, array("id"=>$customFieldValueId));

                                                }else{
                                                    $customFieldValueId = $this->Sql_model->insertRecord("hh_cls_customfieldvalues",$customFieldValueField );
                                                }



                                                if($customFieldValueId == false)
                                                {
                                                    $error_code =  1007;
                                                    $msg =  "There is error in inserting unit custom fields record";
                                                    $msg_arb = "There is error in inserting unit custom fields record";
                                                    break;
                                                }
                                            }

                                            if( $error_code > 0)
                                            {
                                                break;
                                            }

                                        }else{
                                            $error_code =  1005;
                                            $msg =  "Classification unit record id or custom fields are missing";
                                            $msg_arb = "Classification unit record id or custom fields are missing";
                                            break;
                                        }
                                    }
                                    else{
                                        $error_code =  1003;
                                        $msg =  "General error, please try again";
                                        $msg_arb = "General error, please try again";
                                        break;
                                    }
                                }

                            }else{
                                $error_code =  1003;
                                $msg =  "General error, please try again";
                                $msg_arb = "General error, please try again";
                            }
                        }else{
                            $error_code =  1005;
                            $msg =  "Classification unit record id or custom fields are missing";
                            $msg_arb = "Classification unit record id or custom fields are missing";
                        }



                        //operator classification units
                        // hh classification units
                        $operatorRecord = (isset($Operator["Record"]) && $Operator["Record"]!= "")? trim($Operator["Record"]):"" ;
                        $operatorCustomFields = (isset($Operator["customFields"]) && is_array($Operator["customFields"]) && count($Operator["customFields"]) > 0)? $Operator["customFields"]: array();

                        if($operatorRecord!="" &&  count($operatorCustomFields) >0)
                        {
                            $operatorRecordIdData  = $this->Sql_model->get_table_colums("hh_unit_operator", "id", " WHERE hh_cls_id= ".$recordId."  AND record = '".$operatorRecord."' AND name  =  'Operator'", true);

                            if(isset($operatorRecordIdData["id"]) && $operatorRecordIdData["id"] > 0)
                            {
                                $operatorRecordId =  $operatorRecordIdData["id"];
                            }else{
                                $operatorRecordId  = $this->Sql_model->insertRecord("hh_unit_operator", array("hh_cls_id"=>$recordId,  "record"=>$operatorRecord, "name"=>"Operator"));

                            }

                            if($operatorRecordId!="" && $operatorRecordId >0)
                            {
                                foreach ($operatorCustomFields as $operatorCustomField){

                                    $operatorCustomFieldIdData   = $this->Sql_model->get_table_colums("hh_cls_customfields", "id", " WHERE unit_id= ".$operatorRecordId."  AND group_name = '".$operatorCustomField["groupName"]."'", true);

                                    if(isset($operatorCustomFieldIdData["id"]) && $operatorCustomFieldIdData["id"] > 0)
                                    {
                                        $operatorCustomFieldId = $operatorCustomFieldIdData["id"];
                                    }else{
                                        $operatorCustomFieldId  = $this->Sql_model->insertRecord("hh_cls_customfields", array("unit_id"=>$operatorRecordId,  "group_name"=>$operatorCustomField["groupName"]));

                                    }

                                    if($operatorCustomFieldId > 0)
                                    {
                                        $operatorFields =  (isset($operatorCustomField["fields"]) && is_array($operatorCustomField["fields"]) && count($operatorCustomField["fields"]) > 0)? $operatorCustomField["fields"]: array();

                                        if(count($operatorFields) > 0)
                                        {
                                            foreach ($operatorFields as $operatorField){

                                                $operatorCustomFields =  array(
                                                    "field_id"=>$operatorCustomFieldId,
                                                    "fieldname"=>isset($operatorField["fieldName"])?$operatorField["fieldName"]:"",
                                                    "fieldlabel"=>isset($operatorField["fieldLabel"])?$operatorField["fieldLabel"]:"",
                                                    "fieldvalue"=>isset($operatorField["value"])?$operatorField["value"]:""
                                                );

                                                $operatorCustomFieldValueIdData    = $this->Sql_model->get_table_colums("hh_cls_customfieldvalues", "id", " WHERE field_id= ".$operatorCustomFieldId."  AND fieldname = '".$operatorField["fieldName"]."' AND fieldlabel = '".$operatorField["fieldLabel"]."'", true);

                                                if(isset($operatorCustomFieldValueIdData["id"]) && $operatorCustomFieldValueIdData["id"] > 0)
                                                {
                                                    $operatorCustomFieldValueId = $operatorCustomFieldValueIdData["id"];
                                                    $this->Sql_model->updateRecord("hh_cls_customfieldvalues", $operatorCustomFields, array("id"=>$operatorCustomFieldValueId));
                                                }else{
                                                    $operatorCustomFieldValueId = $this->Sql_model->insertRecord("hh_cls_customfieldvalues",$operatorCustomFields );
                                                }

                                                if($operatorCustomFieldValueId == false)
                                                {
                                                    $error_code =  1006;
                                                    $msg =  "There is error in inserting operator custom fields record";
                                                    $msg_arb = "There is error in inserting operator custom fields record";
                                                    break;
                                                }
                                            }

                                            if( $error_code > 0)
                                            {
                                                break;
                                            }

                                        }else{
                                            $error_code =  1005;
                                            $msg =  "Classification operator record id or custom fields are missing";
                                            $msg_arb = "Classification operator record id or custom fields are missing";
                                            break;
                                        }
                                    }
                                    else{
                                        $error_code =  1003;
                                        $msg =  "General error, please try again";
                                        $msg_arb = "General error, please try again";
                                        break;
                                    }
                                }

                            }else{
                                $error_code =  1003;
                                $msg =  "General error, please try again";
                                $msg_arb = "General error, please try again";
                            }
                        }else{
                            $error_code =  1005;
                            $msg =  "Classification operator record id or custom fields are missing";
                            $msg_arb = "Classification operator record id or custom fields are missing";
                        }

                    }else{
                        $error_code =  1009;
                        $msg =  "No record found to amend";
                        $msg_arb = "No record found to amend";
                    }
                }else
                {
                    $error_code =  1002;
                    $msg =  "Classification Id, Unit or Operator record is missing";
                    $msg_arb = "Classification Id, Unit or Operator record is missing";
                }

            }else{
                $error_code =  1002;
                $msg =  "Classification Id, Unit or Operator record is missing";
                $msg_arb = "Classification Id, Unit or Operator record is missing";
            }

            
            if($recordId!= "" && is_numeric($recordId) && $recordId > 0)
            {
                // get pool data
                $PoolTaskTimeData  = $this->Sql_model->get_table_colums('general_setting', "*", " WHERE setting_key =  'external_pool'", true);
                $poolData   = $this->Sql_model->get_table_colums('pool_settings', "id", " WHERE pool_type =  'external_pool'", true);
                $poolId = (isset($poolData["id"]) && $poolData["id"]!= "" && $poolData["id"] > 0)?$poolData["id"]:0;
                $start_date_time =  date('Y-m-d H:i', time());
                $taskDueDateTime = (isset($PoolTaskTimeData["setting_value"]) && $PoolTaskTimeData["setting_value"]!= "")?($PoolTaskTimeData["setting_value"]*3600):10800;
                //$taskDueDateTime = (isset($PoolTaskTimeData["setting_value"]) && $PoolTaskTimeData["setting_value"]!= "")?"+".$PoolTaskTimeData["setting_value"]." hours":"+3 hours";
                //$new_timestamp = strtotime($taskDueDateTime, time());
                $due_date_time =   date('Y-m-d H:i', time()+$taskDueDateTime); 
                
                $hhclassificationTaskData    = $this->Sql_model->get_table_colums("tasks", "id", " WHERE record_id = ".$recordId." AND record_type = 'classification_unit' AND is_pool_task =  1 AND  poolID = ".$poolId." ", true);
                
                if(!isset($hhclassificationTaskData["id"]))
                {
                    $poolArray = array(
                        'priority'=>2,
                        'inspection_type_id'=>1,
                        'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                        "inspection_type"=>"single-task", "group_id"=>1 , "record_id"=>$recordId , "record_type"=>"classification_unit", 
                        "is_pool_task"=>1,  "poolID"=>$poolId, "company_id"=>$companyId
                    );
                    
                    $this->Sql_model->insertRecord('tasks', $poolArray);
                    
                }
                
                
                
                
                
                
                $this->load->library('email');
                $hhclassificationData  = $this->PermitSubvenue_model->getHHClassificationDataById($recordId);
                
                if(isset($hhclassificationData["id"]) && $hhclassificationData["id"]!= "")
                {
                    
                    $this->_data["company_name"] = $hhclassificationData["CompanyName"];
                    $this->_data["date"] = date("Y-m-d h:i A", strtotime($hhclassificationData["request_datetime"]))  ;
                    $this->_data["hh_id"] = $hhclassificationData["id"];
                    $this->_data["admin_url"] = DOMAIN_BASE_URL;
                    
                    $message = $this->load->view("hhclassification_reg_email_template", $this->_data, TRUE);
                    file_put_contents(FILE_SERVER_PATH.$recordId."_hh_classification_reg_email.html", $message);
                    
                    $hosList  = $this->PermitSubvenue_model->getConcernedHOSList("hh_classification");
                    $subject= "New Holiday Homes Classification Registration";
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
                }
                
                //hhclassification_reg_email_template.php
            }

        }
        else{
            $error_code =  1001;
            $msg =  "Mandatory parameters are missing";
            $msg_arb = "Mandatory parameters are missing";
        }



        if($error_code ==0)
        {
            $this->set_response([
                'Status' => 1,
                'Description' => "Classification request registered successfully",
                'Description_Arb' =>"Classification request registered successfully",
                "ReferenceNumber"=>$referenceNumber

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

    function HHOperatorRegistrationRequest_post()
    {
        $error_code =  0;
        $msg = "";
        $msg_arb = "";
        $referenceNumber = "";

        $postdata = stripslashes(file_get_contents("php://input")) ;
        $this->Sql_model->insertRecord("epermit_request_log", array("request"=>$postdata));

        $data =  json_decode($postdata , true);



        if(isset($data["Registration"])
            && is_array($data["Registration"])
            && isset($data["Registration"]["Record"])
            && $data["Registration"]["Record"]!= ""
            && isset($data["Registration"]["customFields"])
            && is_array($data["Registration"]["customFields"])
            && isset($data["Registration"]["Contacts"])
            && is_array($data["Registration"]["Contacts"])
            && isset($data["Registration"]["Type"])
            && $data["Registration"]["Type"]!= ""
        )
        {
            $recordId = "";
            $companyId = 0;
            $request = $data["Registration"];
            $type = strtolower($data["Registration"]["Type"]);

            $Record = (isset($request["Record"]) && $request["Record"]!="")? trim($request["Record"]):"";
            $customFields = (isset($request["customFields"]) && is_array($request["customFields"]))? $request["customFields"]:array();
            $Contacts = (isset($request["Contacts"]) && is_array($request["Contacts"]))? $request["Contacts"]:array();

            if($Record!="" && count($customFields) > 0 && count($Contacts) > 0 )
            {

                $referenceNumber =  $Record;


                if($type == "new")
                {
                    $recordId  = $this->Sql_model->insertRecord("hh_operator_registration", array("record"=>$Record, "status"=>"Pending"));

                   
                    if($recordId!= "" && $recordId > 0)
                    {
                        // operator custom fields
                        if(count($customFields) > 0 )
                        {

                            $LicenseNumber = "";
                            $CompanyName = "";
                            $ExpiryDate = "";
                            $AreaName = "";
                            $WorkPhone = "";
                            $Email = "";

                            foreach ($customFields as $customField)
                            {
                                $customFieldId  = $this->Sql_model->insertRecord("hh_operator_customfields", array("unit_id"=>$recordId, "group_name"=>$customField["groupName"]));

                               
                                if($customFieldId!="" && $customFieldId > 0)
                                {
                                    $fields =  (isset($customField["fields"]) && is_array($customField["fields"]) && count($customField["fields"]) > 0)? $customField["fields"]: array();

                                  
                                    if(count($fields) > 0)
                                    {

                                        foreach ($fields as $field)
                                        {

                                            $hh_operator_customfieldvaluesId = $this->Sql_model->insertRecord("hh_operator_customfieldvalues", array(
                                                "field_id"=>$customFieldId,
                                                "fieldname"=>isset($field["fieldName"])?$field["fieldName"]:"",
                                                "fieldlabel"=>isset($field["fieldLabel"])?$field["fieldLabel"]:"",
                                                "fieldvalue"=>isset($field["value"])?$field["value"]:""
                                            ));

                                            
                                            if(strtolower(trim($field["fieldName"]))  == "initial approval number")
                                            {
                                                $LicenseNumber = trim($field["value"]);
                                            }
                                            
                                            if(strtolower(trim($field["fieldName"]))   == "company name")
                                            {
                                                $CompanyName = trim($field["value"]);
                                            }
                                            if(strtolower(trim($field["fieldName"]))  == "expiry date")
                                            {
                                                $ExpiryDate = trim($field["value"]);
                                            }
                                            if(strtolower(trim($field["fieldName"]))  == "area name")
                                            {
                                                $AreaName = trim($field["value"]);
                                            }
                                            if(strtolower(trim($field["fieldName"]))  == "work phone")
                                            {
                                                $WorkPhone = trim($field["value"]);
                                            }
                                            if(strtolower(trim($field["fieldName"]))  == "email")
                                            {
                                                $Email = trim($field["value"]);
                                            }
                                            
                                            
                                            if($hh_operator_customfieldvaluesId == false)
                                            {
                                                $error_code =  1006;
                                                $msg =  "There is error in inserting custom fields record";
                                                $msg_arb = "There is error in inserting custom fields record";
                                                break;
                                            }

                                        }


                                    }
                                    else{
                                        $error_code =  1005;
                                        $msg =  "Operator registration custom fields are missing";
                                        $msg_arb = "Operator registration custom fields are missing";
                                        break;
                                    }
                                }
                                else{
                                    $error_code =  1003;
                                    $msg =  "General error, please try again";
                                    $msg_arb = "General error, please try again";
                                    break;
                                }

                                if($error_code > 0)
                                {
                                    break;
                                }
                            }
                            
                            if($LicenseNumber!= "" && $CompanyName!= "" && $ExpiryDate!= "")
                            {
                                
                                $companyData   = $this->Sql_model->get_table_colums("companies", "id", " WHERE license_info= '".$LicenseNumber."'", true);
                                if(isset($companyData["id"]) && $companyData["id"]!= "" && $companyData["id"] > 0)
                                {
                                    $companyId  = $companyData["id"];
                                }else {
                                    $validUnitl  = strtotime($ExpiryDate);
                                    
                                    $license_expire_date = date('Y-m-d',$validUnitl);
                                    
                                    $companyField = array("company_name"=>$CompanyName , "company_name_arabic"=>$CompanyName, "license_info"=>$LicenseNumber,
                                        "license_expire_date"=>$license_expire_date, "address"=>$AreaName, "phone_no"=>$WorkPhone, "email_address"=>$Email, "sync_with_vms"=>"1");
                                    
                                    $companyId =  $this->Sql_model->insertRecord("companies",$companyField );
                                }
                            }
                            

                        }else{
                            $error_code =  1005;
                            $msg =  "Operator registration custom fields are missing";
                            $msg_arb = "Operator registration custom fields are missing";
                        }

                        if(count($Contacts) > 0)
                        {
                           
                            foreach ($Contacts as $Contact){

                                $hh_operator_contactId = $this->Sql_model->insertRecord("hh_operator_contacts", array(
                                    "unit_id"=>$recordId,
                                    "firstName"=>isset($Contact["firstName"])?$Contact["firstName"]:"",
                                    "lastName"=>isset($Contact["lastName"])?$Contact["lastName"]:"",
                                    "emiratesId"=>isset($Contact["emiratesId"])?$Contact["emiratesId"]:"",
                                    "email"=>isset($Contact["email"])?$Contact["email"]:"",
                                    "workPhone"=>isset($Contact["workPhone"])?$Contact["workPhone"]:"",
                                    "mobilePhone"=>isset($Contact["mobilePhone"])?$Contact["mobilePhone"]:"",
                                    "fax"=>isset($Contact["fax"])?$Contact["fax"]:"",
                                ));

                                if($hh_operator_contactId == false)
                                {
                                    $error_code =  1008;
                                    $msg =  "There is error in inserting operator contact record";
                                    $msg_arb = "There is error in inserting operator contact record";
                                    break;
                                }

                            }


                        }else{
                            $error_code =  1002;
                            $msg =  "Registration Id, Custom fields or Contact record is missing";
                            $msg_arb =  "Registration Id, Custom fields or Contact record is missing";
                        }


                    }else{
                        $error_code =  1003;
                        $msg =  "General error, please try again";
                        $msg_arb =  "General error, please try again";
                    }

                }else if($type =="amend")
                {
                    $recordData  = $this->Sql_model->get_table_colums("hh_operator_registration", "id", " WHERE record= '".$Record."'", true);
                    if(isset($recordData["id"]) &&  $recordData["id"] > 0)
                    {
                        $recordId  = $recordData["id"];

                        // operator custom fields
                        if(count($customFields) > 0 )
                        {

                            foreach ($customFields as $customField){
                                $customFieldIdData  = $this->Sql_model->get_table_colums("hh_operator_customfields", "id", " WHERE unit_id= '".$recordId."' AND group_name = '".$customField["groupName"]."'", true);

                                if(isset($customFieldIdData["id"]) && $customFieldIdData["id"] > 0)
                                {
                                    $customFieldId = $customFieldIdData["id"];
                                }else{
                                    $customFieldId  = $this->Sql_model->insertRecord("hh_operator_customfields", array("unit_id"=>$recordId, "group_name"=>$customField["groupName"]));

                                }

                                if($customFieldId!="" && $customFieldId > 0)
                                {
                                    $fields =  (isset($customField["fields"]) && is_array($customField["fields"]) && count($customField["fields"]) > 0)? $customField["fields"]: array();

                                    if(count($fields) > 0)
                                    {

                                        foreach ($fields as $field){

                                            $hh_operator_customfields =  array(
                                                "field_id"=>$customFieldId,
                                                "fieldname"=>isset($field["fieldName"])?$field["fieldName"]:"",
                                                "fieldlabel"=>isset($field["fieldLabel"])?$field["fieldLabel"]:"",
                                                "fieldvalue"=>isset($field["value"])?$field["value"]:""
                                            );

                                            $hh_operator_customfieldvaluesIdData   = $this->Sql_model->get_table_colums("hh_operator_customfieldvalues", "id", " WHERE field_id= '".$customFieldId."' AND fieldname = '".$field["fieldName"]."' AND fieldlabel = '".$field["fieldLabel"]."'", true);
                                            if(isset($hh_operator_customfieldvaluesIdData["id"]) && $hh_operator_customfieldvaluesIdData["id"] > 0)
                                            {
                                                $hh_operator_customfieldvaluesId = $hh_operator_customfieldvaluesIdData["id"];

                                                $this->Sql_model->updateRecord("hh_operator_customfieldvalues", $hh_operator_customfields, array("id"=>$hh_operator_customfieldvaluesId));


                                            }else{
                                                $hh_operator_customfieldvaluesId = $this->Sql_model->insertRecord("hh_operator_customfieldvalues",$hh_operator_customfields );
                                            }



                                            if($hh_operator_customfieldvaluesId == false)
                                            {
                                                $error_code =  1006;
                                                $msg =  "There is error in inserting custom fields record";
                                                $msg_arb = "There is error in inserting custom fields record";
                                                break;
                                            }

                                        }


                                    }
                                    else{
                                        $error_code =  1005;
                                        $msg =  "Operator registration custom fields are missing";
                                        $msg_arb = "Operator registration custom fields are missing";
                                        break;
                                    }
                                }
                                else{
                                    $error_code =  1003;
                                    $msg =  "General error, please try again";
                                    $msg_arb = "General error, please try again";
                                    break;
                                }

                                if($error_code > 0)
                                {
                                    break;
                                }
                            }

                        }else{
                            $error_code =  1005;
                            $msg =  "Operator registration custom fields are missing";
                            $msg_arb = "Operator registration custom fields are missing";
                        }

                        if(count($Contacts) > 0)
                        {
                            foreach ($Contacts as $Contact){

                                $hh_operator_contactFields =  array(
                                    "unit_id"=>$recordId,
                                    "firstName"=>isset($Contact["firstName"])?$Contact["firstName"]:"",
                                    "lastName"=>isset($Contact["lastName"])?$Contact["lastName"]:"",
                                    "emiratesId"=>isset($Contact["emiratesId"])?$Contact["emiratesId"]:"",
                                    "email"=>isset($Contact["email"])?$Contact["email"]:"",
                                    "workPhone"=>isset($Contact["workPhone"])?$Contact["workPhone"]:"",
                                    "mobilePhone"=>isset($Contact["mobilePhone"])?$Contact["mobilePhone"]:"",
                                    "fax"=>isset($Contact["fax"])?$Contact["fax"]:""
                                );

                                $hh_operator_contactIdData    = $this->Sql_model->get_table_colums("hh_operator_contacts", "id", " WHERE unit_id= '".$recordId."' AND emiratesId = '".$Contact["emiratesId"]."'", true);
                                if(isset($hh_operator_contactIdData["id"]) && $hh_operator_contactIdData["id"] > 0)
                                {
                                    $hh_operator_contactId = $hh_operator_contactIdData["id"];
                                    $this->Sql_model->updateRecord("hh_operator_contacts", $hh_operator_contactFields, array("id"=>$hh_operator_contactId));

                                }else{
                                    $hh_operator_contactId = $this->Sql_model->insertRecord("hh_operator_contacts", $hh_operator_contactFields);
                                }

                                if($hh_operator_contactId == false)
                                {
                                    $error_code =  1008;
                                    $msg =  "There is error in inserting operator contact record";
                                    $msg_arb = "There is error in inserting operator contact record";
                                    break;
                                }
                            }

                        }else{
                            $error_code =  1002;
                            $msg =  "Registration Id, Custom fields or Contact record is missing";
                            $msg_arb =  "Registration Id, Custom fields or Contact record is missing";
                        }


                    }else{
                        $error_code =  1009;
                        $msg =  "No record found to amend";
                        $msg_arb =  "No record found to amend";
                    }
                }else
                {
                    $error_code =  1002;
                    $msg =  "Registration Id, Custom fields or Contact record is missing";
                    $msg_arb =  "Registration Id, Custom fields or Contact record is missing";
                }

            }else{
                $error_code =  1002;
                $msg =  "Registration Id, Custom fields or Contact record is missing";
                $msg_arb =  "Registration Id, Custom fields or Contact record is missing";
            }

            
            //operator_reg_email_template.php
            
            
            if($recordId!= "" && is_numeric($recordId) && $recordId > 0)
            {
              
                // get pool data
                $PoolTaskTimeData  = $this->Sql_model->get_table_colums('general_setting', "*", " WHERE setting_key =  'external_pool'", true);
                $poolData   = $this->Sql_model->get_table_colums('pool_settings', "id", " WHERE pool_type =  'external_pool'", true);
                $poolId = (isset($poolData["id"]) && $poolData["id"]!= "" && $poolData["id"] > 0)?$poolData["id"]:0;
                $start_date_time =  date('Y-m-d H:i', time());
                $taskDueDateTime = (isset($PoolTaskTimeData["setting_value"]) && $PoolTaskTimeData["setting_value"]!= "")?($PoolTaskTimeData["setting_value"]*3600):10800;
               
             // $new_timestamp = strtotime($taskDueDateTime, time());
               $due_date_time =   date('Y-m-d H:i', time()+$taskDueDateTime);
                $hhclassificationTaskData    = $this->Sql_model->get_table_colums("tasks", "id", " WHERE record_id = ".$recordId." AND record_type = 'operator_registration' AND is_pool_task =  1 AND  poolID = ".$poolId." ", true);
                
                if(!isset($hhclassificationTaskData["id"]))
                {
                    $poolArray = array(
                        'priority'=>2,
                        'inspection_type_id'=>1,
                        'start_date_time'=>$start_date_time, 'due_date'=>$due_date_time,
                        "inspection_type"=>"single-task", "group_id"=>1 , "record_id"=>$recordId , "record_type"=>"operator_registration",
                        "is_pool_task"=>1,  "poolID"=>$poolId, "company_id"=>$companyId
                    );
                    
                    $this->Sql_model->insertRecord('tasks', $poolArray);
                    
                }
                
                $this->load->library('email');
                $hhclassificationData  = $this->PermitSubvenue_model->getHHOperatorDataById($recordId);
                
               
                if(isset($hhclassificationData["id"]) && $hhclassificationData["id"]!= "")
                {
                    
                    $this->_data["company_name"] = $hhclassificationData["CompanyName"];
                    $this->_data["date"] = date("Y-m-d h:i A", strtotime($hhclassificationData["request_datetime"]))  ;
                    $this->_data["hh_id"] = $hhclassificationData["id"];
                    $this->_data["admin_url"] = DOMAIN_BASE_URL;
                    
                    $message = $this->load->view("operator_reg_email_template", $this->_data, TRUE);
                    file_put_contents(FILE_SERVER_PATH.$recordId."_operator_reg_email.html", $message);
                    
                    $hosList  = $this->PermitSubvenue_model->getConcernedHOSList("hh_operator");
                    $subject= "New Holiday Homes Operator Registration";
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
                }
                
               
            }
            


        }
        else{
            $error_code =  1001;
            $msg =  "Mandatory parameters are missing";
            $msg_arb = "Mandatory parameters are missing";
        }



        if($error_code ==0)
        {
            $this->set_response([
                'Status' => 1,
                'Description' => "Operator registration request registered successfully",
                'Description_Arb' =>"Operator registration request registered successfully",
                "ReferenceNumber"=>$referenceNumber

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
