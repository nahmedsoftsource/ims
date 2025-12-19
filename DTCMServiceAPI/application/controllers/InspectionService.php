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
class InspectionService extends REST_Controller {


    protected  $_data = array();

    function __construct()
    {
        // Construct the parent class
        parent::__construct("rest", "vms");

        $this->load->model("Sql_model");
        $this->load->model("Vms_model");
        $this->load->model("Vms_api_model");

        // Configure limits on our controller methods
        // Ensure you have created the 'limits' table and enabled 'limits' within application/config/rest.php
        $this->methods['RequestForViolationMoreInfo_post']['limit'] = 10000; // 100000 requests per hour per user/key
        $this->methods['PushInspectionUpdates_post']['limit'] = 10000; // 100000 requests per hour per user/key

    }

    public function RequestForViolationMoreInfo_post()
    {
        if($this->post('InspectionRefNumber', true) && $this->post('ViolationID', true) && $this->post('EstablishmentViolationID', true) && $this->post('Notes', true))
        {
            $InspectionRefNumber = $this->post('InspectionRefNumber');
            $EstablishmentViolationID = $this->post('EstablishmentViolationID');
            $ViolationId = $this->post('ViolationID');
            $Notes = $this->post('Notes');


            if (trim($InspectionRefNumber) != "" || trim($ViolationId) != "") {
                $taskData = $this->Vms_api_model->getTaskDetailsByReferenceNo($InspectionRefNumber,$EstablishmentViolationID );
                if(is_array($taskData) && count($taskData)>0)
                {
                    $fieldArray = array("task_id" => $InspectionRefNumber, "violation_id" => $ViolationId, "notes" => $Notes);
                    $refID = $this->Sql_model->insertRecord("violation_more_info", $fieldArray);
                    if ($refID) {
                        $this->set_response([
                            'Status' => 1,
                            'ReferenceID'=>$refID,
                            'Description' => "Request sent successfully",
                            'Description_Arb' => "إرسال الطلب بنجاح"

                        ], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code
                    } else {
                        $this->set_response([
                            'Status' => 0,
                            'Description' => "Something wrong, we are working on it",
                            'Description_Arb' => "شيئا خاطئا ، ونحن نعمل على ذلك"

                        ], REST_Controller::HTTP_NOT_FOUND); // NOT_FOUND (404) being the HTTP response code
                    }


                }
                else
                {
                    $this->set_response([
                        'Status' => 0,
                        'Description' => "Invalid InspectionRefNumber  or EstablishmentViolationID",
                        'Description_Arb' => "غير صالح InspectionRefNumber أو EstablishmentViolationID"

                    ], REST_Controller::HTTP_BAD_REQUEST); // NOT_FOUND (404) being the HTTP response code
                }
                //$this->response(array("msg"=>"request sent successfully"), REST_Controller::HTTP_OK);
            } else {
                $this->set_response([
                    'Status' => 0,
                    'Description' => "All parameters are mandatory",
                    'Description_Arb' => "جميع المعلمات إلزامية"

                ], REST_Controller::HTTP_BAD_REQUEST); // NOT_FOUND (404) being the HTTP response code
            }

        }
        else
        {
            $this->set_response([
                'Status' => 0,
                'Description' => "All parameters are mandatory",
                'Description_Arb' => "جميع المعلمات إلزامية"

            ], REST_Controller::HTTP_BAD_REQUEST); // NOT_FOUND (404) being the HTTP response code
        }



    }

    function PushInspectionUpdates_post()
    {
        $error_code =  0;

         $postdata = stripslashes(file_get_contents("php://input")) ;
       $this->Sql_model->insertRecord("vms_service_log", array("request"=>$postdata));

        $data =  json_decode($postdata , true);
		


        if(isset($data['Inspections']) && count($data['Inspections'])>0)
        {
            $Inspections = $data['Inspections'];
            $inspectionDetails = array();
            $inspectionStatus = "";
            $appealStatus = "";

            if(is_array($Inspections) && count($Inspections)>0)
            {
                $updatedViolations = "";
                foreach($Inspections as $Inspection)
                {
                     if(isset($Inspection["EstablishmentViolationId"]) && $Inspection["EstablishmentViolationId"]!="" &&  isset($Inspection["InspectionRefNumber"]) && $Inspection["InspectionRefNumber"]!="")
                    {


                        $taskID = $Inspection["InspectionRefNumber"];

                        $taskData = array();
                        $taskData = $this->Sql_model->get_table_colums("tasks", "company_id ", " WHERE id = ".$taskID."", true);
                        $InsData = $this->Sql_model->get_table_colums("task_inspectors", "inspectorID ", " WHERE taskID = ".$taskID."", true);


					
                        if(is_array($taskData) && count($taskData)>0)
                        {

                            $inspectionDetails["InspectionRefNumber"] = $taskID;
                            $inspectionDetails["EstablishmentViolationId"] = $Inspection["EstablishmentViolationId"];
                            $inspectionDetails["InspectionStatusID"] = $Inspection["InspectionStatusID"];
                            $inspectionDetails["InspectionStatusName"] = $Inspection["InspectionStatusName"];

                               $inspectionStatus =  strtolower($Inspection["InspectionStatusName"]);
                               $appealStatus = strtolower($Inspection["AppealStatusName"]);

                            $taskUpdatedFields = array("inspectionStatusID"=>$Inspection["InspectionStatusID"],
                                "inspectionStatusName"=>$Inspection["InspectionStatusName"],"inspectionStatusName_Arb"=>$Inspection["InspectionStatusName_Arb"]);

                                $this->Sql_model->updateRecord("tasks", $taskUpdatedFields, array("id"=>$taskID));


								$remarks = "";
								$remarks_arb = "";
								
								if(isset($Inspection["Remarks"]) && $Inspection["Remarks"]!=""){
									$remarks = $Inspection["Remarks"];
								}else if(isset($Inspection["remarks"]) && $Inspection["remarks"]!=""){
									$remarks = $Inspection["remarks"];
								}
								
								if(isset($Inspection["Remarks_Arb"]) && $Inspection["Remarks_Arb"]!=""){
									$remarks_arb = $Inspection["Remarks_Arb"];
								}else if(isset($Inspection["remarks_Arb"]) && $Inspection["remarks_Arb"]!=""){
									$remarks_arb = $Inspection["remarks_Arb"];
								}
								
								
                            $fieldArray = array("violationPayStatusId"=>$Inspection["ViolationPayStatusId"], "violationPayStatusName"=>$Inspection["ViolationPayStatusName"],
                                "violationPayStatusName_Arb"=>$Inspection["ViolationPayStatusName_Arb"],
                                "remarks"=>$remarks, "remarks_Arb"=>$remarks_arb, "appealStatusID"=>$Inspection["AppealStatusID"],
                                "appealStatusName"=>$Inspection["AppealStatusName"], "appealStatusName_Arb"=>$Inspection["AppealStatusName_Arb"],
                                "inspectionStatusID"=>$Inspection["InspectionStatusID"], "inspectionStatusName"=>$Inspection["InspectionStatusName"], "inspectionStatusName_Arb"=>$Inspection["InspectionStatusName_Arb"]
                            );
							
							
                           if(isset($Inspection["ViolationId"]) && $Inspection["ViolationId"]!="" && $Inspection["ViolationId"] >0)
                           {


                               $violationID = $Inspection["ViolationId"];
                               $originalViolationID = $violationID;



                               $violationRecord = $this->Sql_model->get_table_colums("violations", "id", " WHERE violation_id = ".$violationID."", true);


                               if(is_array($violationRecord) &&  count($violationRecord)>0 && isset($violationRecord["id"]))
                               {


                                   $updatedViolations.=($updatedViolations!="")?",".$violationRecord["id"]:$violationRecord["id"];

                                   $violationID =  $violationRecord["id"];
                                   $violationData = $this->Sql_model->get_table_colums("violation_history", "id", " WHERE violation_id = ".$violationRecord["id"]." AND task_id = ".$taskID."", true);


                                   if(is_array($violationData) && count($violationData)>0)
                                   {
                                       $this->Sql_model->updateRecord("violation_history", $fieldArray, array("id"=>$violationData["id"]));
                                   }
                                   else
                                   {

                                       $questionData = $this->Vms_api_model->getQuestionDataOnVioltion($violationID);


                                       if(is_array($questionData) && count($questionData)>0)
                                       {
                                           $resultArray =array("task_id"=>$taskID,  "question_id"=>$questionData["id"],
                                               "extra_option_id"=>$questionData["questionExtraOption"], "violation_code"=>$questionData["violation_id"]);

                                           if(isset($InsData["inspectorID"])  && $InsData["inspectorID"]!=""){
                                               $resultArray["inspector_id"]   = $InsData["inspectorID"];
                                           }

                                           $resultID = $this->Sql_model->insertRecord("results", $resultArray);

                                           if($resultID)
                                           {


                                               $fieldArray["inspector_id"] =  $InsData["inspectorID"];
                                               $fieldArray["task_id"] =  $taskID;
                                               $fieldArray["company_id"] =  $taskData["company_id"];
                                               $fieldArray["violation_id"] =  $violationID;
                                               $fieldArray["result_id"] =  $resultID;
                                               $fieldArray["question_id"] =  $questionData["id"];

                                               $this->Sql_model->insertRecord("violation_history", $fieldArray);
                                           }
                                           else
                                           {
                                               $error_code =  1;
                                               $msg = "Invalid Request";
                                               $msg_arb = "طلب غير صالح";
                                           }
                                       }
                                       else
                                       {
                                           $error_code =  3;

                                           $msg =  $originalViolationID." ViolationID not found";
                                           $msg_arb = "لم يتم العثور في سجل المرجعية";
                                       }
                                   }

                               }
                               else
                               {
                                   $error_code =  3;

                                   $msg =  $originalViolationID." ViolationID not found";
                                   $msg_arb = "لم يتم العثور في سجل المرجعية";
                               }


                           }else if(isset($Inspection["EstablishmentViolationId"] ) &&  $Inspection["EstablishmentViolationId"] > 0){

								$violationHistory = $this->Sql_model->get_table_colums("violation_history", "id", " WHERE task_id = ".$taskID."");
                              
							
							  if(is_array($violationHistory) && count($violationHistory) >0){
                                   foreach ($violationHistory as $vioValue){
									
                                       $this->Sql_model->updateRecord("violation_history", $fieldArray, array("id"=>$vioValue["id"]));
                                   }
                               }else{
                                   $error_code =  6;
                                   $msg =  "No violation found";
                                   $msg_arb = "لم يتم العثور على انتهاك";
                               }


                            }else{
                               $error_code =  5;
                                $msg =  "ViolationID is required";
                               $msg_arb = "مطلوب ViolationID";
                           }




                        }else{

                            $error_code = 4;
                            $msg = $taskID." InspectionRefNumber is invalid";
                            $msg_arb = $taskID." InspectionRefNumber غير صالح";
                         }
                     }
                    else
                    {

                       $error_code = 2;
                        $msg = "InspectionRefNumber or ViolationId is missing";
                        $msg_arb = "InspectionRefNumber أو ViolationId مفقود";

                    }
                }



               if($updatedViolations!="")
               {

                   $delatedViolations = $this->Sql_model->get_table_colums("violation_history", "id, result_id , violation_id", " WHERE task_id = ".$taskID." and violation_id not in(".$updatedViolations.")");


                   if(is_array($delatedViolations) && count($delatedViolations) >0)
                   {
                      foreach ($delatedViolations as $deletedID){

                          if($appealStatus == "appealed" && $inspectionStatus =="approved"){

                              $this->Sql_model->updateRecord("violation_history", array("is_canceled"=>1), array("id"=>$deletedID["id"]));
                          }else{

                              $this->Sql_model->deleteRecord("violation_history", array("id"=>$deletedID["id"]));
                              $this->Sql_model->deleteRecord("results", array("id"=>$deletedID["result_id"]));
                          }

                      }
                   }
               }


                if(isset($inspectionDetails["InspectionRefNumber"]) && $inspectionDetails["InspectionRefNumber"]!="" && ($inspectionDetails["InspectionStatusID"] ==3 || $inspectionDetails["InspectionStatusID"] ==4))
                {
                    $taskData = $this->Sql_model->get_table_colums("tasks", "company_id, completed_date ", " WHERE id = ".$inspectionDetails["InspectionRefNumber"]."", true);
                    $this->_data["InspectionRefNumber"] = $inspectionDetails["InspectionRefNumber"];
                    $this->_data["company_data"] =  $this->Sql_model->get_table_colums("companies", "company_name, company_name_arabic, license_info, contact_provider_name, email_address , pro_email", " WHERE id = ".$taskData["company_id"]."", true);


                    $this->load->library('email');
                    $subject = "إلغاء مخالفة";
                   if($inspectionDetails["InspectionStatusID"]==3 || $inspectionDetails["InspectionStatusID"]==4){

                       $this->_data["taskData"] =  $taskData;
                       $message =$this->load->view('reject_ins_template',$this->_data,TRUE);
					   
					   
						

                       $email = ($this->_data["company_data"]["pro_email"]!="")?$this->_data["company_data"]["pro_email"]:$this->_data["company_data"]["email_address"];
					   
					   
                       if($email!="")
                       {
						    file_put_contents(FILE_SERVER_PATH . $email."_".time() . ".html", $message);
							
                           $result = $this->email
                               ->from('no-reply@dubaitourism.ae')
                               ->to($email)
                               ->subject($subject)
                               ->message($message)
                               ->send();
                       }


                   }
                }

            }
            else
            {
                $error_code =  1;
                $msg = "Invalid Request";
                $msg_arb = "طلب غير صالح";
            }
        }
        else
        {
            $error_code =  1;
            $msg = "Invalid Request";
            $msg_arb = "طلب غير صالح";
        }

        if($error_code ==0)
        {
            $this->set_response([
                'Status' => 1,
                'Description' => "Inspection record updated successfully",
                'Description_Arb' => "سجل المهمة بنجاح تحديث"

            ], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code*/
        }
        else
        {
            $this->set_response([
            'Status' => 0,
            'ErrorCode' => '000'.$error_code,
            'Description' => $msg,
            'Description_Arb' => $msg_arb

        ], REST_Controller::HTTP_BAD_REQUEST); // NOT_FOUND (404) being the HTTP response code*/

        }
    }

    function UploadUpdateVioationDocument_post()
    {
        $this->load->library("functions");
        $error_code = 0;

        $postdata = stripslashes(trim(file_get_contents("php://input") ));

        $this->Sql_model->insertRecord("vms_service_log", array("request"=>$postdata));
        $data =  json_decode($postdata , true);


         if(isset($data["DocumentName"]) && isset($data["DocumentURL"]) && isset($data["InspectionRefNumber"]) && isset($data["ViolationId"]))
        {
                if($data["EstablishmentViolationId"] == "" || $data["DocumentURL"] == ""  || $data["ViolationId"] =="")
                {
                    $error_code =  2;
                    $msg = "DocumentURL, InspectionRefNumber and VoilationID are mandatory";
                    $msg_arb = "DocumentURL, InspectionRefNumber and VoilationId are mandatory";
                }
                else
                {
                    $this->functions->save_pics($data["DocumentURL"]);
                    $taskID = $data["InspectionRefNumber"];
                    $violationID = $data["ViolationId"];
                    $taskData = $this->Sql_model->get_table_colums("tasks", "company_id,inspector_id ", " WHERE id = ".$taskID."", true);

                    if(is_array($taskData) && count($taskData)>0)
                    {
                        $violationRecord = $this->Sql_model->get_table_colums("violations", "id", " WHERE violation_id = ".$violationID."", true);

                        if(is_array($violationRecord) && count($violationRecord)>0)
                        {
                            $resultRecord  = $this->Sql_model->get_table_colums("violation_history", "id, result_id", " WHERE violation_id = ".$violationRecord["id"]." AND task_id = ".$taskID."", true);


                            if(isset($resultRecord["result_id"]) && $resultRecord["result_id"]!="")
                            {

                                $file_extension = strtolower(pathinfo($data["DocumentURL"], PATHINFO_EXTENSION));
                                $type = "";
                                if($file_extension =="jpeg" || $file_extension =="jpg" || $file_extension=="png" || $file_extension =="gif"){
                                     $type ="image";
                                }else if($file_extension =="txt"){
                                    $type ="notes";
                                }else if($file_extension=="m4a" || $file_extension =="mp3"){
                                    $type = "audio";
                                }

                                if($type!=""){

                                     $uploadedFile  = $this->functions->save_pics($data["DocumentURL"], $file_extension);

                                    $uploadFileID = $this->Sql_model->insertRecord("tourism_media", array("media_path"=>$uploadedFile, "media_type"=>$type));
                                    $uploadedmedia = $this->Vms_api_model->getViolationMedia($resultRecord["result_id"], $type);

                                    if(is_array($uploadedmedia) && count($uploadedmedia) >0)
                                    {
                                        foreach ($uploadedmedia as $umedia){
                                            $this->Sql_model->deleteRecord("user_uploaded_media", array("id"=>$umedia["id"]));
                                        }
                                    }

                                    $this->Sql_model->insertRecord("user_uploaded_media", array("media_id"=>$uploadFileID, "result_id"=>$resultRecord["result_id"]));

                                    if($type == "notes"){
                                        $myfile = fopen(FILE_SERVER_PATH.$uploadedFile, "r");
                                           if($myfile){
                                               $notes = fread($myfile,filesize(FILE_SERVER_PATH.$uploadedFile));
                                               $this->Sql_model->updaterecord("results", array("notes"=>$notes), array("id"=>$resultRecord["result_id"]));
                                               fclose($myfile);
                                           }
                                       }





                                }else{
                                    $error_code = 6;
                                    $msg = "Invalid file extension";
                                    $msg_arb = $taskID."ملحق الملف غير صالح";
                                }

                            }else{
                                $error_code = 5;
                                $msg = $taskID."No ViolationID found";
                                $msg_arb = $taskID." ViolationID غير صالح";
                            }
                        }
                        else
                        {
                            $error_code = 5;
                            $msg = $taskID."No ViolationID found";
                            $msg_arb = $taskID." ViolationID غير صالح";
                        }
                    }
                    else
                    {
                        $error_code = 4;
                        $msg = $taskID." InspectionRefNumber is invalid";
                        $msg_arb = $taskID." InspectionRefNumber غير صالح";
                    }


                }
        }
        else
        {
            $error_code =  1;
            $msg = "Invalid Request";
            $msg_arb = "طلب غير صالح";
        }

        if($error_code ==0)
        {
            $this->set_response([
                'Status' => 1,
                'Description' => "Violation media updated successfully",
                'Description_Arb' => "تجديد وسائل الاعلام انتهاك بنجاح"

            ], REST_Controller::HTTP_OK); // NOT_FOUND (404) being the HTTP response code*/
        }
        else
        {
            $this->set_response([
                'Status' => 0,
                'ErrorCode' => '000'.$error_code,
                'Description' => $msg,
                'Description_Arb' => $msg_arb

            ], REST_Controller::HTTP_BAD_REQUEST); // NOT_FOUND (404) being the HTTP response code*/

        }

    }


}
