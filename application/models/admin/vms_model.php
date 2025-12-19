<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Vms_model extends Sql_model
{
    protected $_token ;
    function __construct()
    {
        parent::__construct();
        ini_set('max_execution_time', 120000);
        //$this->doAuthentication();
        
    }
    /******************************.................VMS Functions.............................***********************/
    /*
     * Add new inspector in VMS
     * **/
    
    function addNewInspector($data)
    {
        $returnData = array();
        $jobData = $this->get_table_colums("jobs", "*", " WHERE id= ".$data['job_id']."", true);
        $hosData = $this->get_table_colums("inspection_hos", "*", " WHERE id= ".$data['hos_id']."", true);
        
        
        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
           <soapenv:Header/>
           <soapenv:Body>
              <vms:RequestXml>
                 <!--Optional:-->
                 <vms:oInputXml>
                    <InsertInspectorDetails APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'" >
                      <Inspectors>
                        <Inspector>
                          <EmployeeID>'.$data['employee_id'].'</EmployeeID>
                          <HOSID>'.$hosData['hos_id'].'</HOSID>
                          <InspectorName>'.htmlspecialchars($data['first_name']).'</InspectorName>
                          <Job>'.$jobData['jobTitle'].'</Job>
                          <Department>التفتيش و التصاريح السياحية</Department>
                        </Inspector>
                      </Inspectors>
                    </InsertInspectorDetails>
                </vms:oInputXml>
              </vms:RequestXml>
           </soapenv:Body>
        </soapenv:Envelope>';
        
        
        $response = $this->sendVMSRequest($request, "inspector");
        if ($response && isset($response['Success']) && $response['Success'] == 1) {
            $returnData['response'] =  "success";
            $returnData['InspectorDetailsID'] = (string)$response->DataListRoot->Inspectors->Inspector->InspectorDetailsID;
            $returnData['HosId'] = (string)$response->DataListRoot->Inspectors->Inspector->HosId;
            $returnData['EmployeeID'] = (string)$response->DataListRoot->Inspectors->Inspector->EmployeeID;
        }
        else if(isset($response->ErrorListRoot->Error->Number) && isset($response->ErrorListRoot->Error->Description)){
            $returnData['response'] =  "error";
            $returnData['error_no'] = (string)$response->ErrorListRoot->Error->Number;
            $returnData['description'] = "VMS: ".(string)$response->ErrorListRoot->Error->Description;
        }else{
            $returnData['response'] =  "error";
            $returnData['error_no'] = 503;
            $returnData['description'] = "Inspection tried to send request but there is no response/error from vms";
        }
        
        return $returnData;
        
    }
    
    /*
     * Update inpector info in VMS
     * **/
    function updateInspector($data)
    {
        $returnData = array();
        $jobData = $this->get_table_colums("jobs", "*", " WHERE id= ".$data['job_id']."", true);
        $hosData = $this->get_table_colums("inspection_hos", "*", " WHERE id= ".$data['hos_id']."", true);
        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
           <soapenv:Header/>
           <soapenv:Body>
              <vms:RequestXml>
                 <!--Optional:-->
                 <vms:oInputXml>
                    <UpdateInspectorDetails  APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'" >
                      <Inspectors>
                        <Inspector>
                          <InspectorDetailID>'.$data['detail_id'].'</InspectorDetailID>
                          <EmployeeID>'.$data['employee_id'].'</EmployeeID>
                          <HOSID>'.$hosData['hos_id'].'</HOSID>
                          <InspectorName>'.htmlspecialchars($data['first_name']).'</InspectorName>
                          <Job>'.htmlspecialchars($jobData['jobTitle']).'</Job>
                          <Department>التفتيش و التصاريح السياحية</Department>
                        </Inspector>
                      </Inspectors>
                    </UpdateInspectorDetails>
                </vms:oInputXml>
              </vms:RequestXml>
           </soapenv:Body>
        </soapenv:Envelope>';
        
        $response = $this->sendVMSRequest($request, "inspector");
        if ($response && isset($response['Success']) && $response['Success'] == 1) {
            $returnData['response'] =  "success";
            $returnData['InspectorDetailsID'] = (string)$response->DataListRoot->Inspectors->Inspector->InspectorDetailsID;
            $returnData['HosId'] = (string)$response->DataListRoot->Inspectors->Inspector->HosId;
            $returnData['EmployeeID'] = (string)$response->DataListRoot->Inspectors->Inspector->EmployeeID;
        }
        else if(isset($response->ErrorListRoot->Error->Number)){
            $returnData['response'] =  "error";
            $returnData['error_no'] =  (string)$response->ErrorListRoot->Error->Number;
            $returnData['description'] = "VMS: ".(string)$response->ErrorListRoot->Error->Description;
        }else{
            $returnData['response'] =  "error";
            $returnData['error_no'] =  503;
            $returnData['description'] = "Inspection tried to send request but there is no response/error from vms";
        }
        
        return $returnData;
        
    }
    
    
    /*
     * Insert new inspection result in VMS
     * **/
    
    function InsertInspectionDetails($data)
    {
        
        $violationCode = '';
        $returnData = array();
        
        if(is_array($data["vioaltionData"]) && count($data["vioaltionData"])>0)
        {
            foreach($data["vioaltionData"] as $violation)
            {
                
                if(isset($violation["td_amount"]) && $violation["td_amount"]!="" && $violation["td_amount"] > 0 ) {
                    $violationCode .= '<Violation>
                      <ViolationID>' . $violation["violation_id"] . '</ViolationID>
                      <OffenceCode>' . $violation["violation_code"] . '</OffenceCode>
                      <TransactionTotalAmount>' . $violation["td_amount"] . '</TransactionTotalAmount>
                    </Violation>';
                }else{
                    $violationCode .= '<Violation>
                      <ViolationID>' . $violation["violation_id"] . '</ViolationID>
                      <OffenceCode>' . $violation["violation_code"] . '</OffenceCode>
                    </Violation>';
                }
                /*$violationCode.='<Violation>
                 <ViolationID>'.$violation["violation_id"].'</ViolationID>
                 <OffenceCode>'.$violation["violation_code"].'</OffenceCode>
                 </Violation>';*/
            }
            $licenseNumber = (isset($data["LicenseNumber"]) && $data["LicenseNumber"]!= "" && $data["Establishment_type"]!= "Unlicensed" &&  $data["Establishment_type"]!= "free_zone")?$data["LicenseNumber"]:"";
            $alternativeNumber = (isset($data["alternativeNumber"]) && $data["alternativeNumber"]!= "" )?$data["alternativeNumber"]:"";
            
            
            $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
           <soapenv:Header/>
           <soapenv:Body>
              <vms:RequestXml>
                 <!--Optional:-->
                 <vms:oInputXml>
                   <InsertInspectionDetails APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'">
                      <LicenseNumber>'.$licenseNumber.'</LicenseNumber>
                      <InspectionRefNumber>'.$data["InspectionRefNumber"].'</InspectionRefNumber>
                      <NonLicRefNumber>'.$alternativeNumber.'</NonLicRefNumber>
                      <EmployeeID>'.$data["EmployeeID"].'</EmployeeID>
                      <InspectionTypeID>'.$data["InspectionTypeID"].'</InspectionTypeID>
                      <InspectorName>'.htmlspecialchars($data["InspectorName"]).'</InspectorName>
                      <EstablishmentName>'.htmlspecialchars($data["EstablishmentName"]).'</EstablishmentName>
                      <EstablishmentName_Arb>'.htmlspecialchars($data["EstablishmentName_Arb"]).'</EstablishmentName_Arb>
                      <ActivityCode>'.htmlspecialchars($data["ActivityCode"]).'</ActivityCode>
                      <Activity>'.htmlspecialchars($data["Activity"]).'</Activity>
                      <Activity_Arb>'.htmlspecialchars($data["Activity_Arb"]).'</Activity_Arb>
                      <InspectionDate>'.$data["InspectionDate"].'</InspectionDate>
                      <ViolationCategoryID/>
                      <ViolationCategoryName/>
                      <ViolationCategoryName_Arb/>
                      <FollowupDate/>
                      <Comment>'.htmlspecialchars($data["Comment"]).'</Comment>
                      <Violations>'.$violationCode.'</Violations>
                </InsertInspectionDetails>
                </vms:oInputXml>
              </vms:RequestXml>
           </soapenv:Body>
        </soapenv:Envelope>';
            
            
            $response = $this->sendVMSRequest($request, "ins");
            
            if ($response && isset($response['Success']) && $response['Success'] == 1) {
                $returnData['response'] =  "success";
                if(isset($response->DataListRoot->Inspections->Inspection->AlternativeNumber)){
                    $returnData['AlternativeNumber'] = (string)$response->DataListRoot->Inspections->Inspection->AlternativeNumber;
                }else  if(isset($response->DataListRoot->Inspections->Inspection->LicenseNumber)){
                    $returnData['LicenseNumber'] = (string)$response->DataListRoot->Inspections->Inspection->LicenseNumber;
                }
                    $returnData['inspectionRefNumber'] = (string)$response->DataListRoot->Inspections->Inspection->inspectionRefNumber;
                    $returnData['EstablishmentViolationId'] = (string)$response->DataListRoot->Inspections->Inspection->EstablishmentViolationId;
                    
                    $returnData['TotalAmount'] = (string)$response->DataListRoot->Inspections->Inspection->TotalAmount;
                    $returnData['Violations'] = (array)$response->DataListRoot->Inspections->Inspection->Violations;   
            }
            else if(isset($response->ErrorListRoot->Error->Number)){
                $returnData['response'] =  "error";
                $returnData['error_no'] = (string)$response->ErrorListRoot->Error->Number;
                $returnData['description'] = "VMS: ".(string)$response->ErrorListRoot->Error->Description;
            }
            else{
                $returnData['response'] =  "error";
                $returnData['error_no'] = 503;
                $returnData['description'] = "Inspection tried to send request but there is no response/error from vms";
            }
            
            
            
            
        }
        else
        {
            $returnData["response"] = "error";
            $returnData["error_no"] = "404";
            $returnData["description"] = "Violation is mandatory";
        }
        
        return $returnData;
        
    }
    
    
    /*
     * Get Establishment violation History
     * **/
    function GetInspectionDetails($LicenseOrNonLicenseNumber, $InspectionRefNumber="", $EstablishmentViolationID="" )
    {
        $returnData = array();
        
        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
           <soapenv:Header/>
           <soapenv:Body>
              <vms:RequestXml>
                 <!--Optional:-->
                 <vms:oInputXml>
                   <GetInspectionDetails APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'"  LicenseOrNonLicenseNumber="'.$LicenseOrNonLicenseNumber.'" InspectionRefNumber="'.$InspectionRefNumber.'" EstablishmentViolationID="'.$EstablishmentViolationID.'"/>
                </vms:oInputXml>
              </vms:RequestXml>
           </soapenv:Body>
        </soapenv:Envelope>';
        
        
        
        $vms_response = $this->sendVMSRequest($request);
        
        if ($vms_response && isset($vms_response['Success']) && $vms_response['Success'] == 1) {
            
            $inspectionData = array();
            foreach($vms_response->DataListRoot->Inspections->Inspection as $inspection)
            {
                //echo $hos->HOSID." ".$hos->EmployeeId." ".$hos->HOSFullName."<br/>";
                $fieldArray = array("InspectionRefNumber"=> (string)$inspection->InspectionRefNumber, "ViolationPayStatusName"=> (string)$inspection->ViolationPayStatusName, "ViolationPayStatusName"=> (string)$inspection->ViolationPayStatusName,
                    "InspectorName"=> (string)$inspection->InspectorName, "InspectionDate"=> (string)$inspection->InspectionDate , "Amount"=> (string)$inspection->Amount, "ViolationId"=> (string)$inspection->ViolationId,
                    "OffenceCode"=> (string)$inspection->OffenceCode, "OffenceCodeDescription"=> (string)$inspection->OffenceCodeDescription, "OffenceCodeDescription_Arb"=> (string)$inspection->OffenceCodeDescription_Arb );
                
                $inspectionData[] = $fieldArray;
            }
            
            $returnData["response"] =  "success";
            $returnData["data"] = $inspectionData;
            
            
        }
        else if(isset($vms_response->ErrorListRoot->Error->Number)){
            $returnData['response'] =  "error";
            $returnData['error_no'] = (string)$vms_response->ErrorListRoot->Error->Number;
            $returnData['description'] = "VMS: ".(string)$vms_response->ErrorListRoot->Error->Description;
        }
        else{
            $returnData['response'] =  "error";
            $returnData['error_no'] = 503;
            $returnData['description'] = "Inspection tried to send request but there is no response/error from vms";
        }
        
        return $returnData;
        
        
    }
    
    /*
     * UploadDocument on VMS
     * **/
    
    function testUpload()
    {
        $path = base_url()."uploads/1459754319_173548050.jpeg";
        $base64 = base64_encode(file_get_contents($path));
        
        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
                       <soapenv:Header/>
                       <soapenv:Body>
                           <vms:UploadDocument>
                                <vms:docbinaryarray>'.$base64.'</vms:docbinaryarray>
                                  <vms:documentName>'.htmlspecialchars("1459754319_173548050.jpeg").'</vms:documentName>
                                  <vms:establishmentViolationID>28810</vms:establishmentViolationID>
                                  <vms:inspectionRefNumber>292</vms:inspectionRefNumber>
                                  <vms:voilationID>180</vms:voilationID>
                                  <vms:comment></vms:comment>
                                  <vms:applicationUserName>'.VMS_USERNAME.'</vms:applicationUserName>
                            </vms:UploadDocument>
                        </soapenv:Body>
                    </soapenv:Envelope>';
        
        
        
        $response = $this->sendVMSRequestForUploadDocument($request);
        
    }
    
    function UploadDocument($data)
    {
        
        
        if(isset($data["EstablishmentViolationId"]) && isset($data["referenceID"]))
        {
            $EstablishmentViolationId =  $data["EstablishmentViolationId"];
            $referenceID =  $data["referenceID"];
            unset($data["EstablishmentViolationId"]);
            unset($data["referenceID"]);
            
            //check if violations present
            if(count($data)>0)
            {
                foreach($data as $violation)
                {
                    if(isset($violation["media"]) && is_array($violation["media"])>0)
                    {
                        foreach($violation["media"]  as $media)
                        {
                            // $media_path  = $this->get_table_colums("tourism_media", "media_path", " WHERE id = ".$mediaID."" , true);
                            if(isset($media["media_path"]) && $media["media_path"]!="")
                            {
                                $path = base_url()."uploads/".$media["media_path"]."";
                                $arrContextOptions=array(
                                    "ssl"=>array(
                                        "verify_peer"=>false,
                                        "verify_peer_name"=>false,
                                    ),
                                );
                                
                                //$base64 = base64_encode(file_get_contents($path, false, stream_context_create($arrContextOptions)));
                                
                                $curl = curl_init();
                                curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                                curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                                curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                                curl_setopt($curl, CURLOPT_URL, $path);
                                $base64 =  base64_encode($result = curl_exec($curl)) ;
                                curl_close($curl);
                                
                                $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
                               <soapenv:Header/>
                               <soapenv:Body>
                                   <vms:UploadDocument>
                                        <vms:docbinaryarray>'.$base64.'</vms:docbinaryarray>
                                          <vms:documentName>'.htmlspecialchars($media["media_path"]).'</vms:documentName>
                                          <vms:establishmentViolationID>'.$EstablishmentViolationId.'</vms:establishmentViolationID>
                                          <vms:inspectionRefNumber>'.$referenceID.'</vms:inspectionRefNumber>
                                          <vms:voilationID>'.$violation["violation_id"].'</vms:voilationID>
                                          <vms:comment></vms:comment>
                                          <vms:applicationUserName>'.VMS_USERNAME.'</vms:applicationUserName>
                                    </vms:UploadDocument>
                                </soapenv:Body>
                            </soapenv:Envelope>';
                                
                                
                                //$field = array("media_log"=> " violationID:".$violation["violation_id"]);
                                //$cond = array("violation_id"=>$violation["violation_id"], "task_id"=>$referenceID);
                                //print_r($cond);
                                //print_r($field);
                                $response = $this->sendVMSRequestForUploadDocument($request);
                                
                                
                                
                                
                                
                                if(isset($response["Success"]) && $response["Success"]==1)
                                {
                                    $mediaLog = array("media_log"=>"success");
                                }
                                else
                                {
                                    $mediaLog = array("media_log"=>"error");
                                }
                                $this->updateRecord("violation_history", $mediaLog, array("violation_id"=>$violation["id"], "task_id"=>$referenceID));
                                
                                
                                //
                                
                            }
                            
                        }
                    }
                }
                
            }
        }
        else
            return false;
            
            
            
    }
    
    
    function UploadDocumentRec($data)
    {
        
        if(isset($data["EstablishmentViolationId"]) && isset($data["referenceID"]))
        {
            
            
            $EstablishmentViolationId =  $data["EstablishmentViolationId"];
            $referenceID =  $data["referenceID"];
            unset($data["EstablishmentViolationId"]);
            unset($data["referenceID"]);
            $violation =  array_pop($data);
            
            foreach($violation["media"]  as $key => $media)
            {
                // $media_path  = $this->get_table_colums("tourism_media", "media_path", " WHERE id = ".$mediaID."" , true);
                if(isset($media["media_path"]) && $media["media_path"]!="")
                {
                    
                    
                    $path = base_url()."uploads/".$media["media_path"]."";
                    
                    $arrContextOptions=array(
                        "ssl"=>array(
                            "verify_peer"=>false,
                            "verify_peer_name"=>false,
                        ),
                    );
                    
                    //$base64 = base64_encode(file_get_contents($path, false, stream_context_create($arrContextOptions)));
                    
                    $curl = curl_init();
                    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
                    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($curl, CURLOPT_URL, $path);
                    $base64 =  base64_encode($result = curl_exec($curl)) ;
                    curl_close($curl);
                    
                    $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
                               <soapenv:Header/>
                               <soapenv:Body>
                                   <vms:UploadDocument>
                                        <vms:docbinaryarray>'.$base64.'</vms:docbinaryarray>
                                          <vms:documentName>'.htmlspecialchars($media["media_path"]).'</vms:documentName>
                                          <vms:establishmentViolationID>'.$EstablishmentViolationId.'</vms:establishmentViolationID>
                                          <vms:inspectionRefNumber>'.$referenceID.'</vms:inspectionRefNumber>
                                          <vms:voilationID>'.$violation["violation_id"].'</vms:voilationID>
                                          <vms:comment></vms:comment>
                                          <vms:applicationUserName>'.VMS_USERNAME.'</vms:applicationUserName>
                                          <vms:applicationPassword>'.VMS_PASSWORD.'</vms:applicationPassword>
                                    </vms:UploadDocument>
                                </soapenv:Body>
                            </soapenv:Envelope>';
                    
                    
                    //$field = array("media_log"=> " violationID:".$violation["violation_id"]);
                    //$cond = array("violation_id"=>$violation["violation_id"], "task_id"=>$referenceID);
                    //print_r($cond);
                    //print_r($field);
                    $response = $this->sendVMSRequestForUploadDocument($request);
                    
                    
                    
                    
                    if($response)
                    {
                        
                        /*if(isset($response["Success"]) && $response["Success"]==1)
                         {
                         $mediaLog = array("media_log"=>"success");
                         }
                         else
                         {
                         $mediaLog = array("media_log"=>"error");
                         }*/
                        // $this->updateRecord("violation_history", $mediaLog, array("violation_id"=>$violation["id"], "task_id"=>$referenceID));
                        
                        
                        
                        
                        
                    }
                    
                    
                    
                    
                    //
                    
                }
                
            }
            
            if(count($data)>0)
            {
                
                $data["EstablishmentViolationId"] = $EstablishmentViolationId;
                $data["referenceID"] =  $referenceID;
                $this->UploadDocumentRec($data);
            }
            
            
        }
        else
            return false;
            
            
            
    }
    /*
     * Dump Service
     * **/
    
    function  dumpHOS($hosID='')
    {
        $returnResult  = false;
        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
   <soapenv:Header/>
   <soapenv:Body>
      <vms:RequestXml>
         <!--Optional:-->
         <vms:oInputXml>
         <GetHOSList APIVersion="1" ApplicationUserName="' . VMS_USERNAME . '" HOSID=""/>
</vms:oInputXml>
      </vms:RequestXml>
   </soapenv:Body>
</soapenv:Envelope>';
        $data = $this->sendVMSRequest($request);
        
        
        if ($data && isset($data['Success']) && $data['Success'] == 1) {
            
            foreach($data->DataListRoot->HOSList->HOS as $hos)
            {
                //echo $hos->HOSID." ".$hos->EmployeeId." ".$hos->HOSFullName."<br/>";
                $fieldArray = array("hos_id"=> (string)$hos->HOSID, "full_name"=> (string)$hos->HOSFullName, "email"=> (string)$hos->EmailAddress, "employeeId"=> (string)$hos->EmployeeId,
                    "mobile_no"=> (string)$hos->MobileNumber, "office_no"=> (string)$hos->OfficeNumber);
                
                $hosData = $this->get_table_colums('inspection_hos', 'id', ' WHERE hos_id=' . $hos->HOSID . '', true);
                if (is_array($hosData) && count($hosData) > 0) {
                    $this->updateRecord('inspection_hos', $fieldArray, array('id'=>$hosData['id']));
                } else {
                    $this->insertRecord('inspection_hos', $fieldArray);
                }
                
            }
            
            $returnResult = true;
        }
        
        return $returnResult;
    }
    
    /*
     * Dump Violations Date
     * ***/
    function  dumpVioltations()
    {
        $returnResult  = false;
        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
   <soapenv:Header/>
   <soapenv:Body>
      <vms:RequestXml>
         <!--Optional:-->
         <vms:oInputXml>
           <GetViolationMasterCodeList APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'" ViolationId=""/>
         </vms:oInputXml>
      </vms:RequestXml>
   </soapenv:Body>
</soapenv:Envelope>';
        $data = $this->sendVMSRequest($request);
        
        
        if ($data && isset($data['Success']) && $data['Success'] == 1) {
            
            foreach($data->DataListRoot->ViolationMasterCodes->ViolationMasterCode as $violation)
            {
                //echo $hos->HOSID." ".$hos->EmployeeId." ".$hos->HOSFullName."<br/>";
                $fieldArray = array("violation_name"=> (string)$violation->ViolationName, "violation_name_arabic"=> (string)$violation->ViolationName_Arb, "violation_code"=> (string)$violation->OffenceCode, "violation_id"=> (string)$violation->ViolationId);
                
                
                $vioData = $this->get_table_colums('violations', 'id', ' WHERE violation_code=' . (string)$violation->OffenceCode . '', true);
                if (is_array($vioData) && count($vioData) > 0) {
                    $this->updateRecord('violations', $fieldArray, array('id'=>$vioData['id']));
                } else {
                    $this->insertRecord('violations', $fieldArray);
                }
                
            }
            
            $returnResult = true;
        }
        
        return $returnResult;
    }
    
    
    /*
     * Insert Update Establishments By timestamp
     * ***/
    
    
    function insertUpdateEstablishments($createdDate)
    {
        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
           <soapenv:Header/>
           <soapenv:Body>
            
              <vms:RequestXml>
                 <!--Optional:-->
                 <vms:oInputXml>
                  <GetUpdatedLicenseDetails APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'" CreatedDate="'.$createdDate.'"/>
                 </vms:oInputXml>
              </vms:RequestXml>
           </soapenv:Body>
        </soapenv:Envelope>';
        
        
        $data = $this->sendVMSRequest($request, "establishment");
        
        
        
        
        $insertedRecords = 0;
        $updatedRecords = 0;
        
        
        
        
        if ($data && isset($data['Success']) && $data['Success'] == 1) {
            
            foreach($data->DataListRoot->Licenses->License as $establishment)
            {
                
                $establishmentID="";
                if((string)$establishment->LicenseNumber!="" && is_numeric((string)$establishment->LicenseNumber))
                {
                    $activityCode = (string)$establishment->EstablishmentActivityCode;
                    $activityCodeData = array();
                    if($activityCode!="" && is_numeric($activityCode)){
                        $activityCodeData = $this->get_table_colums('activity_codes', 'id', " WHERE activity_code=".$activityCode."", true);
                        
                    }
                    
                    
                    
                    
                    $latitude = 0;
                    $longitude = 0 ;
                    $est_name = (string)$establishment->EstablishmentName;
                    $est_name_arabic = (string)$establishment->EstablishmentName_Arb;
                    
                    
                    //$establishmentID= $companyData["id"];
                    $EstablishmentGradingName = (string)$establishment->EstablishmentGradingName;
                    $EstablishmentGradingName_Arb = (string)$establishment->EstablishmentGradingName_Arb;
                    
                    
                    
                    if(strlen($est_name)>250)
                    {
                        $exploded_name = explode("::",  preg_replace("/\r\n|\r|\n/",'::',$est_name));
                        
                        if(isset($exploded_name[0]))
                        {
                            $est_name = $exploded_name[0];
                        }
                    }
                    
                    if(strlen($est_name_arabic)>250)
                    {
                        $exploded_name_arabic = explode("::",  preg_replace("/\r\n|\r|\n/",'::',$est_name_arabic));
                        
                        if(isset($exploded_name_arabic[0]))
                        {
                            $est_name_arabic = $exploded_name_arabic[0];
                        }
                    }
                    
                    
                    
                    $fieldArray = array('company_name' => $est_name, 'company_name_arabic' =>$est_name_arabic, 'license_info' => (string)$establishment->LicenseNumber, 'license_issue_date' => date("Y-m-d", strtotime((string)$establishment->LicenseIssueDate)), 'license_expire_date'=> date("Y-m-d", strtotime((string)$establishment->LicenseExpiryDate)),'address'=>(string)$establishment->Address,
                        'landline'=>(string)$establishment->LandLine, 'phone_no'=>(string)$establishment->PhoneNo, 'email_address'=>(string)$establishment->EmailAddress,
                        'category_name'=>(string)$establishment->EstablishmentCategory, 'category_name_arb'=>(string)$establishment->EstablishmentCategory_Arb, 'created_date'=>date("Y-m-d H:i:s", strtotime((string)$establishment->CreatedDate)));
                    
                    
                    $res[] = $fieldArray ;
                    if((string)$establishment->Latitude != "" && is_numeric((string)$establishment->Latitude) && strpos((string)$establishment->Latitude, ".") && strpos((string)$establishment->Latitude, ".") ==2)
                    {
                        
                        $latitude =  floatval((string)$establishment->Latitude)?(string)$establishment->Latitude:0;
                    }
                    
                    if((string)$establishment->Longitude != "" && is_numeric((string)$establishment->Longitude) && strpos((string)$establishment->Longitude, ".") && strpos((string)$establishment->Longitude, ".") ==2)
                    {
                        $longitude =  floatval((string)$establishment->Longitude)?(string)$establishment->Longitude:0;
                    }
                    
                    
                    
                    
                    
                    $companyData = $this->get_table_colums("companies", "id, latitude , longitude", " WHERE license_info = '".(string)$establishment->LicenseNumber."'", true);
                    
                    if(isset($companyData["id"]) &&  is_array($companyData) && count($companyData)>0 && isset($companyData["id"]) && $companyData["id"]!="")
                    {
                        if($companyData["latitude"] < 1 && $companyData["longitude"]  < 1)
                        {
                            $fieldArray["latitude"] = $latitude;
                            $fieldArray["longitude"] = $longitude;
                        }
                        
                        $this->updateRecord('companies', $fieldArray, array("id"=>$companyData["id"]));
                        $establishmentID= $companyData["id"];
                        
                        $insert_activity_flag =  true;
                        
                        if(isset($activityCodeData["id"]) && $activityCodeData["id"]!="")
                        {
                            $activityData = $this->sql_model->get_table_colums("company_activity_code", "id", " WHERE 	company_id = ".$companyData["id"]." AND activity_id = ".$activityCodeData["id"]."", true);
                            if(is_array($activityData) && count($activityData)>0)
                            {
                                $insert_activity_flag = false;
                            }
                            
                            if($insert_activity_flag){
                                $this->sql_model->insertRecord("company_activity_code", array("company_id"=>$companyData["id"], "activity_id"=>$activityCodeData["id"]));
                                
                            }
                            
                            
                            
                        }
                        
                        $updatedRecords++;
                    }
                    else
                    {
                        $fieldArray["latitude"] = $latitude;
                        $fieldArray["longitude"] = $longitude;
                        $companyID  =  $this->insertRecord('companies', $fieldArray);
                        
                        $establishmentID=$companyID;
                        if(isset($activityCodeData["id"])) {
                            $this->sql_model->insertRecord("company_activity_code", array("company_id" => $companyID, "activity_id" => $activityCodeData["id"]));
                        }
                        $insertedRecords++;
                    }
                    
                    
                    if(isset($EstablishmentGradingName) && $EstablishmentGradingName!="" && isset($EstablishmentGradingName_Arb) && $EstablishmentGradingName_Arb!="" && isset($establishmentID) && $establishmentID!="" && is_numeric($establishmentID))
                    {
                        $grading = $this->get_table_colums("hotel_classifications", "id", " WHERE classification = '".$EstablishmentGradingName."' AND establishmentID=".$establishmentID."", true);
                        
                        if(!isset($grading["id"]))
                        {
                            $this->insertRecord("hotel_classifications", array("establishmentID"=>$establishmentID, "classification"=>$EstablishmentGradingName));
                            $insertedRecords++;
                        }
                    }
                    
                    
                    
                    
                }
                
            }
            
            
            
            echo "updated: ".$updatedRecords."<br> Inserted: ".$insertedRecords;
            
            $this->updateRecord("hotel_classifications", array("classification"=>"2 Star"), array("classification"=>"2 Stars"));
            $this->updateRecord("hotel_classifications", array("classification"=>"3 Star"), array("classification"=>"3 Stars"));
            $this->updateRecord("hotel_classifications", array("classification"=>"4 Star"), array("classification"=>"4 Stars"));
            $this->updateRecord("hotel_classifications", array("classification"=>"5 Star"), array("classification"=>"5 Stars"));
            
            
        }
        else{
            echo "no record found";
        }
        
        
        $this->insertRecord("vms_logs", array("type"=>"establishment",  "recordInserted"=>$insertedRecords, "recordUpdated"=>$updatedRecords, "lastCreatedDateTime"=>date("Y-m-d h:i:s", time())));
        
        
    }
    
    function getCompaniesInAC($activityCode)
    {
        $companies = array();
        $this->db->select("company_id");
        $this->db->where("activity_id", $activityCode);
        $data =  $this->db->get("company_activity_code")->result_array();
        if(is_array($data) && count($data) > 0)
        {
            foreach ($data as $value)
            {
                $companies[$value["company_id"]] = $value["company_id"];
            }
            
        }
        
        return $companies;
    }
    function getEstablishmentsFromVMSByAC($activityCode)
    {
        
        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
           <soapenv:Header/>
           <soapenv:Body>
            
              <vms:RequestXml>
                 <!--Optional:-->
                 <vms:oInputXml>
                    <GetUpdatedLicenseDetailsBasedOnActivityCodeList APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'"  ActivityCode="'.$activityCode.'"/>
                  </vms:oInputXml>
              </vms:RequestXml>
           </soapenv:Body>
        </soapenv:Envelope>';
        
        
        $data = $this->sendVMSRequest($request);
        
        $insertedRecords = 0;
        $updatedRecords = 0;
        
        $presentCompanies = array();
        $activityCodeData = array();
        $activityCodeData = $this->get_table_colums('activity_codes', 'id', " WHERE activity_code=".$activityCode."", true);
        
        $presentCompanies = $this->getCompaniesInAC($activityCodeData["id"]);
        
        
        if ($data && isset($data['Success']) && $data['Success'] == 1) {
            
            foreach($data->DataListRoot->Licenses->License as $establishment)
            {
                
                /* $phoneno = (string)$establishment->PhoneNo;
                 $landline = (string)$establishment->LandLine;
                 $EmailAddress = (string)$establishment->EmailAddress;
                 
                 if($phoneno!="")
                 {
                 $phoneno =  str_replace(" ", "", $phoneno);
                 $phoneno =  str_replace("+", "", $phoneno);
                 $phoneno =  str_replace("-", "", $phoneno);
                 }
                 
                 if($landline!="")
                 {
                 $landline =  str_replace(" ", "", $landline);
                 $landline =  str_replace("+", "", $landline);
                 $landline =  str_replace("-", "", $landline);
                 }
                 
                 if ($EmailAddress!="" &&  !filter_var($EmailAddress, FILTER_VALIDATE_EMAIL)) {
                 echo (string)$establishment->LicenseNumber;
                 echo "<br>";
                 }
                 
                 if( $phoneno!="" && !is_numeric($phoneno))
                 {
                 echo (string)$establishment->LicenseNumber;
                 echo "<br>";
                 }
                 
                 if($landline!="" &&  !is_numeric($landline))
                 {
                 echo (string)$establishment->LicenseNumber;
                 echo "<br>";
                 }*/
                if((string)$establishment->LicenseNumber!="" && is_numeric((string)$establishment->LicenseNumber))
                {
                    
                    $companyID = "";
                    $latitude = 0;
                    $longitude = 0 ;
                    $est_name = (string)$establishment->EstablishmentName;
                    $est_name_arabic = (string)$establishment->EstablishmentName_Arb;
                    
                    if(strlen($est_name)>250)
                    {
                        $exploded_name = explode("::",  preg_replace("/\r\n|\r|\n/",'::',$est_name));
                        
                        if(isset($exploded_name[0]))
                        {
                            $est_name = $exploded_name[0];
                        }
                    }
                    
                    if(strlen($est_name_arabic)>250)
                    {
                        $exploded_name_arabic = explode("::",  preg_replace("/\r\n|\r|\n/",'::',$est_name_arabic));
                        
                        if(isset($exploded_name_arabic[0]))
                        {
                            $est_name_arabic = $exploded_name_arabic[0];
                        }
                    }
                    
                    
                    
                    $fieldArray = array('company_name' => $est_name, 'company_name_arabic' =>$est_name_arabic, 'license_info' => (string)$establishment->LicenseNumber, 'license_issue_date' => date("Y-m-d", strtotime((string)$establishment->LicenseIssueDate)), 'license_expire_date'=> date("Y-m-d", strtotime((string)$establishment->LicenseExpiryDate)),'address'=>(string)$establishment->Address,
                        'landline'=>(string)$establishment->LandLine, 'phone_no'=>(string)$establishment->PhoneNo, 'email_address'=>(string)$establishment->EmailAddress,
                        'category_name'=>(string)$establishment->EstablishmentCategory, 'category_name_arb'=>(string)$establishment->EstablishmentCategory_Arb, 'created_date'=>date("Y-m-d H:i:s", strtotime((string)$establishment->CreatedDate)));
                    
                    
                    if((string)$establishment->Latitude != "" && is_numeric((string)$establishment->Latitude) && strpos((string)$establishment->Latitude, ".") && strpos((string)$establishment->Latitude, ".") ==2)
                    {
                        
                        $latitude =  floatval((string)$establishment->Latitude)?(string)$establishment->Latitude:0;
                    }
                    
                    if((string)$establishment->Longitude != "" && is_numeric((string)$establishment->Longitude) && strpos((string)$establishment->Longitude, ".") && strpos((string)$establishment->Longitude, ".") ==2)
                    {
                        $longitude =  floatval((string)$establishment->Longitude)?(string)$establishment->Longitude:0;
                    }
                    
                    
                    
                    
                    
                    $companyData = $this->get_table_colums("companies", "id, latitude , longitude", " WHERE license_info = '".(string)$establishment->LicenseNumber."'", true);
                    
                    if(is_array($companyData) && count($companyData)>0 && isset($companyData["id"]) && $companyData["id"]!="")
                    {
                        if($companyData["latitude"] < 1 && $companyData["longitude"]  < 1)
                        {
                            $fieldArray["latitude"] = $latitude;
                            $fieldArray["longitude"] = $longitude;
                        }
                        
                        $this->updateRecord('companies', $fieldArray, array("id"=>$companyData["id"]));
                        
                        $insert_activity_flag =  true;
                        
                        if(isset($activityCodeData["id"]) && $activityCodeData["id"]!="")
                        {
                            $activityData = $this->sql_model->get_table_colums("company_activity_code", "id", " WHERE 	company_id = ".$companyData["id"]." AND activity_id = ".$activityCodeData["id"]."", true);
                            if(is_array($activityData) && count($activityData)>0)
                            {
                                $insert_activity_flag = false;
                            }
                            
                            if($insert_activity_flag){
                                $this->sql_model->insertRecord("company_activity_code", array("company_id"=>$companyData["id"], "activity_id"=>$activityCodeData["id"]));
                                
                            }
                            
                            
                            
                        }
                        $companyID =  $companyData["id"];
                        $updatedRecords++;
                    }
                    else
                    {
                        $fieldArray["latitude"] = $latitude;
                        $fieldArray["longitude"] = $longitude;
                        $companyID  =  $this->insertRecord('companies', $fieldArray);
                        
                        if(isset($activityCodeData["id"])) {
                            $this->sql_model->insertRecord("company_activity_code", array("company_id" => $companyID, "activity_id" => $activityCodeData["id"]));
                        }
                        $insertedRecords++;
                    }
                    
                    if(isset($presentCompanies[$companyID]))
                    {
                        unset($presentCompanies[$companyID]);
                    }
                    
                    
                    //$this->insertRecord("temp_lic", array("license_no"=>(string)$establishment->LicenseNumber));
                    
                }
                
            }
            
            
            
            
            echo "updated: ".$updatedRecords."<br> Inserted: ".$insertedRecords;
            
            
            
        }
        else{
            echo "no record found";
        }
        
        if(is_array($presentCompanies) && count($presentCompanies) >0)
        {
            foreach ($presentCompanies as $value)
            {
                $this->deleteRecord("company_activity_code", array("company_id"=>$value, "activity_id"=>$activityCodeData["id"]));
            }
        }
        $this->insertRecord("vms_logs", array("type"=>"inspections",  "recordInserted"=>$insertedRecords, "recordUpdated"=>$updatedRecords, "lastCreatedDateTime"=>date("Y-m-d h:i:s", time())));
        
        
        
    }
    
    function getEstablishmentsClassificationFromVMSByAC($activityCode)
    {
        
        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
           <soapenv:Header/>
           <soapenv:Body>
            
              <vms:RequestXml>
                 <!--Optional:-->
                 <vms:oInputXml>
                    <GetUpdatedLicenseDetailsBasedOnActivityCodeList APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'"  ActivityCode="'.$activityCode.'"/>
                  </vms:oInputXml>
              </vms:RequestXml>
           </soapenv:Body>
        </soapenv:Envelope>';
        
        
        $data = $this->sendVMSRequest($request);
        
        
        
        
        $insertedRecords = 0;
        $updatedRecords = 0;
        
        
        if ($data && isset($data['Success']) && $data['Success'] == 1) {
            
            foreach($data->DataListRoot->Licenses->License as $establishment)
            {
                $companyData = $this->get_table_colums("companies", "id", " WHERE license_info = '".(string)$establishment->LicenseNumber."'", true);
                
                $establishmentID = "";
                if(isset($companyData["id"]) && $companyData["id"]!="")
                {
                    $establishmentID= $companyData["id"];
                    $EstablishmentGradingName = (string)$establishment->EstablishmentGradingName;
                    $EstablishmentGradingName_Arb = (string)$establishment->EstablishmentGradingName_Arb;
                    
                    if(isset($EstablishmentGradingName) && $EstablishmentGradingName!="" && isset($EstablishmentGradingName_Arb) && $EstablishmentGradingName_Arb!="")
                    {
                        $grading = $this->get_table_colums("hotel_classifications", "id", " WHERE classification like '%".$EstablishmentGradingName."%' AND establishmentID=".$establishmentID."", true);
                        
                        if(!isset($grading["id"]))
                        {
                            $this->insertRecord("hotel_classifications", array("establishmentID"=>$establishmentID, "classification"=>$EstablishmentGradingName));
                            $insertedRecords++;
                        }
                    }
                }
            }
            
            
            
            
            echo "updated: ".$updatedRecords."<br> Inserted: ".$insertedRecords;
            
            
            $this->updateRecord("hotel_classifications", array("classification"=>"2 Star"), array("classification"=>"2 Stars"));
            $this->updateRecord("hotel_classifications", array("classification"=>"3 Star"), array("classification"=>"3 Stars"));
            $this->updateRecord("hotel_classifications", array("classification"=>"4 Star"), array("classification"=>"4 Stars"));
            $this->updateRecord("hotel_classifications", array("classification"=>"5 Star"), array("classification"=>"5 Stars"));
            
        }
        else{
            echo "no record found";
        }
        
        
        
    }
    /*
     * Send request to VMS
     * **/
    private function sendVMSRequest($request_parameters, $type = "")
    {
        
        $exception  = "";
        $token =  $this->doAuthentication();
        
        $responseObj = false;
        
        
        if($token!=""){
            $header = array(
                "Content-type: text/xml;charset=UTF-8",
                /*"Accept: text/xml",*/
                "Cache-Control: no-cache",
                "Pragma: no-cache",
                "SOAPAction: ".VMS_ACTION_URL."",
                "Content-length: ".strlen($request_parameters),
                "Token: ".$token
            );
            
            
            $soap_do = curl_init();
            $options = array(
                CURLOPT_RETURNTRANSFER => true,
                //CURLOPT_HEADER         => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
                
                CURLOPT_USERAGENT      => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
                //CURLOPT_VERBOSE        => true,
                CURLOPT_URL            => VMS_LOCATION_URL ,
                CURLOPT_DNS_USE_GLOBAL_CACHE    => false ,
                CURLOPT_DNS_CACHE_TIMEOUT    => 2 ,
                
                CURLOPT_POSTFIELDS => $request_parameters ,
                CURLOPT_HTTPHEADER => $header
                
            );
            
            curl_setopt_array($soap_do , $options);
            $response = curl_exec($soap_do);
            
            
            curl_close($soap_do);
            
            
            if($type!="" )
            {
                
                $file_name = $type."_".time()."_".rand(1000, 9999999999).".txt";
                $file = fopen(FILE_SERVER_PATH.$file_name,"w");
                fwrite($file,"Request==============");
                fwrite($file,$request_parameters);
                fwrite($file,"Response==============");
                fwrite($file,$response);
                fclose($file);
                
                
                $this->insertRecord("push_ins_to_vms_log", array("request"=>$request_parameters, "response"=>$response , "type"=>$type), true);
                
                
            }
            
            if($response &&  strpos($response,"<s:Envelope") &&  strrpos($response,"</s:Envelope>"))
            {
                $start=strpos($response,"<s:Envelope");
                $end=strrpos($response,"</s:Envelope>");
                
                $response_string=substr($response,$start,$end-$start+13);
                
                $soap = simplexml_load_string($response_string);
                if(isset($soap->children('s', true)->Body->children()->RequestXmlResponse->RequestXmlResult->Response))
                {
                    
                    $responseObj = $soap->children('s', true)->Body->children()->RequestXmlResponse->RequestXmlResult->Response;
                }
                
                
                
                
            }
            
            
            
        }
        
        return $responseObj;
        
    }
    
    
    
    /*
     * Send request to VMS
     * **/
    private function sendVMSRequestForUploadDocument($request_parameters)
    {
        
        
        
        
        $responseObj =  false;
        $token =   $this->doAuthentication();
        
        
        
        if($token != "") {
            $header = array(
                "Content-type: text/xml;charset=UTF-8",
                /*"Accept: text/xml",*/
                "Cache-Control: no-cache",
                "Pragma: no-cache",
                "SOAPAction: " . VMS_ACTION_URL_UPLOAD . "",
                "Content-length: " . strlen($request_parameters),
                "Token: " . $token
            );
            
            
            
            //$this->insertRecord("vms_service_log", array("request"=>json_encode($header)));
            
            
            $soap_do = curl_init();
            $options = array(
                CURLOPT_RETURNTRANSFER => true,
                //CURLOPT_HEADER         => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
                
                CURLOPT_USERAGENT => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
                //CURLOPT_VERBOSE        => true,
                CURLOPT_URL => VMS_LOCATION_URL_UPLOAD,
                
                CURLOPT_POSTFIELDS => $request_parameters,
                CURLOPT_HTTPHEADER => $header,
            );
            
            curl_setopt_array($soap_do, $options);
            $response = curl_exec($soap_do);
            
            
            curl_close($soap_do);
            
            
            
            if ($response && strpos($response, "<s:Envelope") && strrpos($response, "</s:Envelope>")) {
                $start = strpos($response, "<s:Envelope");
                $end = strrpos($response, "</s:Envelope>");
                $response_string = substr($response, $start, $end - $start + 13);
                
                $soap = simplexml_load_string($response_string);
                if ($soap && $soap->children('s', true)->Body->children()->UploadDocumentResponse->UploadDocumentResult->Response) {
                    $responseObj = $soap->children('s', true)->Body->children()->UploadDocumentResponse->UploadDocumentResult->Response;
                }
                
            }
            
        }
        
        
        return $responseObj;
        
    }
    
    private function doAuthentication()
    {
        $token = "";
        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
               <soapenv:Header/>
               <soapenv:Body>
                  <vms:Authenticate>
                     <!--Optional:-->
                     <vms:creds>
                        <!--Optional:-->
                        <vms:ApplicationUserName>'.VMS_USERNAME.'</vms:ApplicationUserName>
                        <!--Optional:-->
                        <vms:ApplicationPassword>'.VMS_PASSWORD.'</vms:ApplicationPassword>
                     </vms:creds>
                  </vms:Authenticate>
               </soapenv:Body>
            </soapenv:Envelope>';
        
        
        
        $header = array(
            "Content-type: text/xml;charset=UTF-8",
            /*"Accept: text/xml",*/
            "Cache-Control: no-cache",
            "Pragma: no-cache",
            "SOAPAction: " . VMS_ACTION_URL_AUTH . "",
            "Content-length: " . strlen($request)
            
        );
        
        $soap_do = curl_init();
        $options = array(
            CURLOPT_RETURNTRANSFER => true,
            //CURLOPT_HEADER         => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            
            CURLOPT_USERAGENT => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
            //CURLOPT_VERBOSE        => true,
            CURLOPT_URL => VMS_LOCATION_URL,
            
            CURLOPT_POSTFIELDS => $request,
            CURLOPT_HTTPHEADER => $header,
        );
        
        curl_setopt_array($soap_do, $options);
        $response = curl_exec($soap_do);
        
        curl_close($soap_do);
        
        
        if($response &&  strpos($response,"<s:Envelope") &&  strrpos($response,"</s:Envelope>"))
        {
            $start=strpos($response,"<s:Envelope");
            $end=strrpos($response,"</s:Envelope>");
            $response_string=substr($response,$start,$end-$start+13);
            $soap = simplexml_load_string($response_string);
            
            if(isset($soap->children('s', true)->Body->children()->AuthenticateResponse->AuthenticateResult))
            {
                $token  =  (string)$soap->children('s', true)->Body->children()->AuthenticateResponse->AuthenticateResult;
            }
            
            
        }
        
        return $token;
        
        
    }
    
    
    /*
     * Update establishment details in VMS
     * */
    
    
    function InsertUpdateEstablishmentDetails($data)
    {
        
        $activityList = '';
        $returnData = array();
        
        
        $alternativeNumber =  (isset($data["alternativeNumber"]) && $data["alternativeNumber"]!= "")?$data["alternativeNumber"]:"";
        $license_info =  (isset($data["license_info"]) && trim($data["license_info"])!= "")?$data["license_info"]:"";
        
        
        if(isset($data["activity_list"]) && is_array($data["activity_list"]) && count($data["activity_list"]) >0)
        {
            
            foreach($data["activity_list"] as $ac)
            {
                
                $activityList .= '<Activity>
                      <ActivityCode>' . $ac["activity_code"] . '</ActivityCode>
                      <Activity>' . $ac["activity_name"] . '</Activity>
                      <Activity_Arb>' . $ac["activity_name_arabic"] . '</Activity_Arb>
                    </Activity>';
            }
        }
        
        
        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
           <soapenv:Header/>
           <soapenv:Body>
              <vms:RequestXml>
                 <!--Optional:-->
                 <vms:oInputXml>
                    <UpdateEstablishmentDetails APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'" >
                      <LicenseNumber>'.$license_info.'</LicenseNumber>
                       <NonLicRefNumber>'.$alternativeNumber.'</NonLicRefNumber>
                       <EstablishmentName>'.htmlspecialchars(trim($data["company_name"])).'</EstablishmentName>
                       <EstablishmentName_Arb>'.htmlspecialchars(trim($data["company_name_arabic"])).'</EstablishmentName_Arb>
                       <Activities>'.$activityList.'</Activities>
                       <Address>'.htmlspecialchars(trim($data["address"])).'</Address>
                       <Phone>'.htmlspecialchars($data["phone_no"]).'</Phone>
                       <Email>'.htmlspecialchars($data["email_address"]).'</Email>
                       <Latitude>'.$data["latitude"].'</Latitude>
                       <Longitude>'.$data["longitude"].'</Longitude>
                    </UpdateEstablishmentDetails>
                </vms:oInputXml>
              </vms:RequestXml>
           </soapenv:Body>
        </soapenv:Envelope>';
        
        
        
        $response = $this->sendVMSRequest($request, "establishment_update");
        
        
        if ($response && isset($response['Success']) && $response['Success'] == 1) {
            $returnData['response'] =  "success";
            if(isset($response->DataListRoot->NonLicRefNumber)){
                $returnData['AlternativeNumber'] = (string)$response->DataListRoot->NonLicRefNumber;
            }
            
            
        }
        else if(isset($response->ErrorListRoot->Error->Number)){
            $returnData['response'] =  "error";
            $returnData['error_no'] = (string)$response->ErrorListRoot->Error->Number;
            $returnData['description'] = "VMS: ".(string)$response->ErrorListRoot->Error->Description;
        }
        else{
            $returnData['response'] =  "error";
            $returnData['error_no'] = 503;
            $returnData['description'] = "Inspection tried to send request but there is no response/error from vms";
        }
        
        
        
        return $returnData;
        
    }
    
    
    
}