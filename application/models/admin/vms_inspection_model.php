<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Vms_inspection_model extends Sql_model
{
    protected $_token ;
    protected  $_vms_response = array();
    protected  $_vms_freelance_response = array();
    
    
    function __construct()
    {
        parent::__construct();
        ini_set('max_execution_time', 9000);
        
    }
    /******************************.................VMS Functions.............................***********************/
    /*
     * Add new inspector in VMS
     * **/
    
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
                
                /* $violationCode.='<Violation>
                 <ViolationID>'.$violation["violation_id"].'</ViolationID>
                 <OffenceCode>'.$violation["violation_code"].'</OffenceCode>
                 </Violation>';*/
            }
            
            $LicenseNumber = (isset($data["LicenseNumber"]) && $data["LicenseNumber"]!="" && $data["establishment_type"]!= "free_zone")? $data["LicenseNumber"]:"";
            $alternativeNumber = (isset($data["alternativeNumber"]) && $data["alternativeNumber"]!="")? $data["alternativeNumber"]:"";
            
            
            $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
           <soapenv:Header/>
           <soapenv:Body>
              <vms:RequestXml>
                 <!--Optional:-->
                 <vms:oInputXml>
                   <InsertInspectionDetails APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'">
                      <LicenseNumber>'.$LicenseNumber.'</LicenseNumber>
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
    function InsertFreelanceDriverInspectionDetails($data)
    {
        $violationCode = '';
        $returnData = array();
        
        if(is_array($data["vioaltionData"]) && count($data["vioaltionData"])>0)
        {
            
            
            foreach($data["vioaltionData"] as $violation)
            {
                
                /*
                 * Description : send td amount in the request (changed by amolakh)
                 * Date : 25-01-2017
                 */
                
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
            }
            
            
            $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
           <soapenv:Header/>
           <soapenv:Body>
              <vms:RequestXml>
                 <!--Optional:-->
                 <vms:oInputXml>
                   <InsertInspectionDetails APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'">
                          <LicenseNumber></LicenseNumber>
                          <InspectionRefNumber>'.$data["InspectionRefNumber"].'</InspectionRefNumber>
                          <NonLicRefNumber></NonLicRefNumber>
                          <Individual>
                          <TourismCode></TourismCode>
                          <EmiratesID>'.$data["EmiratesID"].'</EmiratesID>
                          <PassportNumber>'.$data["PassportNumber"].'</PassportNumber>
                          <DrivingLicense>'.$data["DrivingLicense"].'</DrivingLicense>
                           <NationalityCode>'.$data["CountryCode"].'</NationalityCode>
                          <PersonName>'.htmlspecialchars($data["PersonName"]).'</PersonName>
                          <PersonName_Arb>'.htmlspecialchars($data["PersonName_Arb"]).'</PersonName_Arb>
                          </Individual>
                          <EmployeeID>'.$data["EmployeeID"].'</EmployeeID>
                          <InspectionTypeID>'.$data["InspectionTypeID"].'</InspectionTypeID>
                          <InspectorName>'.htmlspecialchars($data["InspectorName"]).'</InspectorName>
                          <EstablishmentName></EstablishmentName>
                          <ActivityCode></ActivityCode>
                          <Activity></Activity>
                          <Activity_Arb></Activity_Arb>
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
                    $returnData['TourismCode'] = (string)$response->DataListRoot->Inspections->Inspection->TourismCode;
                    $returnData['TotalAmount'] = (string)$response->DataListRoot->Inspections->Inspection->TotalAmount;
                    $returnData['Violations'] = (array)$response->DataListRoot->Inspections->Inspection->Violations;
                    
                    
            }
            else if(isset($response->ErrorListRoot->Error->Number)){
                $returnData['response'] =  "error";
                $returnData['error_no'] = (string)$response->ErrorListRoot->Error->Number;
                $returnData['description'] = "VMS: ".(string)$response->ErrorListRoot->Error->Description;
            }else{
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
     * Co-Inspection module start
     * */
    
    
    /*
     * Recursive Insert co-inspectors multiple inspection for license tasks
     * update on 2017-12-19
     * */
    private function InsertCoInspectorInspectionDetails($data, $coInspectorViolations, $returnData= array())
    {
        $violationCode = '';
        // $returnData = array();
        
        $violationData  =  array_pop($coInspectorViolations);
        $employeeID = "";
        $inspectorName = "";
        $inspectorID = "";
        
        if(is_array($violationData) && count($violationData)>0)
        {
            foreach($violationData as $violation)
            {
                
                $inspectorName = $violation["first_name"];
                $employeeID = $violation["employee_id"];
                $inspectorID = $violation["inspectorID"];
                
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
            }
            
            $pushFlag = $this->checkIfInspectionIsAlreadyPushed($inspectorID, $data["InspectionRefNumber"]);
            
            if(!$pushFlag)
            {
                
                $inspectionDateTime = $this->get_table_colums("inspection_notes",  "completedDateTime", " WHERE  inspectorID = ".$inspectorID." AND taskID = ".$data["InspectionRefNumber"]."", true);
                if(isset($inspectionDateTime["completedDateTime"]) && $inspectionDateTime["completedDateTime"]!=""){
                    $data["InspectionDate"]= date("Y-m-d H:i:s", strtotime($inspectionDateTime["completedDateTime"]));
                }
                
                $LicenseNumber = (isset($data["LicenseNumber"]) && $data["LicenseNumber"]!="" && $data["establishment_type"]!= "free_zone")? $data["LicenseNumber"]:"";
                $alternativeNumber = (isset($data["alternativeNumber"]) && $data["alternativeNumber"]!="")? $data["alternativeNumber"]:"";
                
                
                
                $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
           <soapenv:Header/>
           <soapenv:Body>
              <vms:RequestXml>
                 <!--Optional:-->
                 <vms:oInputXml>
                   <InsertInspectionDetails APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'" >
                      <LicenseNumber>'.$LicenseNumber.'</LicenseNumber>
                      <InspectionRefNumber>'.$data["InspectionRefNumber"].'</InspectionRefNumber>
                      <NonLicRefNumber>'.$alternativeNumber.'</NonLicRefNumber>
                      <EmployeeID>'.$employeeID.'</EmployeeID>
                      <InspectionTypeID>'.$data["InspectionTypeID"].'</InspectionTypeID>
                      <InspectorName>'.htmlspecialchars($inspectorName).'</InspectorName>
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
                
                
                $vms_pushed_inspection_filed = array("inspectorID"=>$inspectorID, "taskID"=>$data["InspectionRefNumber"]);
                
                
                if ($response && isset($response['Success']) && $response['Success'] == 1) {
                    $returnData[$inspectorID]['response'] =  "success";
                    if(isset($response->DataListRoot->Inspections->Inspection->AlternativeNumber)){
                        $returnData[$inspectorID]['AlternativeNumber'] = (string)$response->DataListRoot->Inspections->Inspection->AlternativeNumber;
                    }else  if(isset($response->DataListRoot->Inspections->Inspection->LicenseNumber)){
                        $returnData[$inspectorID]['LicenseNumber'] = (string)$response->DataListRoot->Inspections->Inspection->LicenseNumber;
                    }
                        $returnData[$inspectorID]['inspectionRefNumber'] = (string)$response->DataListRoot->Inspections->Inspection->inspectionRefNumber;
                        $returnData[$inspectorID]['EstablishmentViolationId'] = (string)$response->DataListRoot->Inspections->Inspection->EstablishmentViolationId;
                        $returnData[$inspectorID]['TotalAmount'] = (string)$response->DataListRoot->Inspections->Inspection->TotalAmount;
                        $returnData[$inspectorID]['Violations'] = (array)$response->DataListRoot->Inspections->Inspection->Violations;
                        //$returnData[$inspectorID]['InspectorID'] = (array)$response->DataListRoot->Inspections->Inspection->Violations;
                        
                        $vms_pushed_inspection_filed["establishmentViolationID"] = (string)$response->DataListRoot->Inspections->Inspection->EstablishmentViolationId;
                        $vms_pushed_inspection_filed["errorCode"]=  "";
                        $vms_pushed_inspection_filed["errorDescription"]="";
                        
                }
                else if(isset($response->ErrorListRoot->Error->Number)){
                    $returnData[$inspectorID]['response'] =  "error";
                    $returnData[$inspectorID]['error_no'] = (string)$response->ErrorListRoot->Error->Number;
                    $returnData[$inspectorID]['description'] = "VMS: ".(string)$response->ErrorListRoot->Error->Description;
                    
                    $vms_pushed_inspection_filed["errorCode"]= (string)$response->ErrorListRoot->Error->Number;
                    $vms_pushed_inspection_filed["errorDescription"]= (string)$response->ErrorListRoot->Error->Description;
                    
                }else{
                    $returnData[$inspectorID]['response'] =  "error";
                    $returnData[$inspectorID]['error_no'] = 503;
                    $returnData[$inspectorID]['description'] = "Inspection tried to send request but there is no response/error from vms";
                    
                    $vms_pushed_inspection_filed["errorCode"]=  503;
                    $vms_pushed_inspection_filed["errorDescription"]= "Inspection tried to send request but there is no response/error from vms";
                    
                }
                
                $vms_pushed_record = $this->get_table_colums("vms_pushed_tasks", "id", " WHERE inspectorID = ".$inspectorID." AND taskID = ".$data["InspectionRefNumber"]."", true);
                if(isset($vms_pushed_record["id"]) && $vms_pushed_record["id"]!="")
                {
                    $this->updateRecord("vms_pushed_tasks", $vms_pushed_inspection_filed, array("id"=>$vms_pushed_record["id"]));
                }else{
                    $this->insertRecord("vms_pushed_tasks", $vms_pushed_inspection_filed);
                }
                
                
            }
            
        }
        
        
        if(is_array($coInspectorViolations) && count($coInspectorViolations) >0)
        {
            $this->InsertCoInspectorInspectionDetails($data,$coInspectorViolations, $returnData);
        }else{
            $this->_vms_response= array();
            $this->_vms_response= $returnData;
        }
        
        
    }
    
    /*
     * Insert co-inspectors multiple inspection for license tasks
     * update on 2017-12-19
     * */
    function InsertCoInspectionDetails($data)
    {
        $violationCode = '';
        $returnData = array();
        
        if(is_array($data["vioaltionData"]) && count($data["vioaltionData"])>0)
        {
            
            $coInspectorViolations = array();
            $coInspector = array();
            
            foreach($data["vioaltionData"] as $violation)
            {
                $coInspectorViolations[$violation["inspectorID"]][] = $violation;
            }
            
            if(is_array($coInspectorViolations) && count($coInspectorViolations) >0)
            {
                $this->InsertCoInspectorInspectionDetails($data, $coInspectorViolations);
                $resultData  = $this->_vms_response;
                
                if(is_array($resultData) &&  count($resultData) >0)
                {
                    $inspectionSuccessFlag = true;
                    $LicenseNumber="";
                    $inspectionRefNumber="";
                    $response= "";
                    $EstablishmentViolationId="";
                    $TotalAmount=0;
                    $Violations= array();
                    
                    foreach ($resultData as $key=>$submitResult)
                    {
                        if(isset($submitResult["response"]) && $submitResult["response"]=="success")
                        {
                            $response =$submitResult["response"];
                            $LicenseNumber =$submitResult["LicenseNumber"];
                            $inspectionRefNumber= $submitResult["inspectionRefNumber"];
                            $EstablishmentViolationId.= ($EstablishmentViolationId!="")?",".$key.":".$submitResult["EstablishmentViolationId"]:$key.":".$submitResult["EstablishmentViolationId"];
                            $TotalAmount+=$submitResult["TotalAmount"];
                            
                            if(isset($submitResult["Violations"]["Violation"]) && is_array($submitResult["Violations"]["Violation"]) &&  count($submitResult["Violations"]["Violation"]) >0)
                            {
                                foreach ($submitResult["Violations"]["Violation"] as $violation)
                                {
                                    $Violations[] = $violation;
                                }
                            }else if(isset($submitResult["Violations"]["Violation"]->OriginalAmount))
                            {
                                $Violations[] = $submitResult["Violations"]["Violation"];
                            }
                            
                        }else  if(isset($submitResult["response"]) && $submitResult["response"]=="error"){
                            $returnData["response"] = $submitResult["response"];
                            $returnData["error_no"] = $submitResult["error_no"];
                            $returnData["description"] = $submitResult["description"];
                            $inspectionSuccessFlag = false;
                        }
                            else{
                                $inspectionSuccessFlag = false;
                                $returnData["response"] = "error";
                                $returnData["error_no"] = "503";
                                $returnData["description"] = "Inspection tried to send request but there is no response/error from vms";
                                
                            }
                    }
                    
                    if($inspectionSuccessFlag){
                        $returnData["response"] =$response;
                        $returnData["LicenseNumber"] =$LicenseNumber;
                        $returnData["inspectionRefNumber"] = $inspectionRefNumber;
                        $returnData["EstablishmentViolationId"] =$EstablishmentViolationId;
                        $returnData["TotalAmount"] =$TotalAmount;
                        $returnData["Violations"]["Violation"] =$Violations;
                    }
                    
                }else{
                    
                    $returnData["response"] = "error";
                    $returnData["error_no"] = "503";
                    $returnData["description"] = "Inspection tried to send request but there is no response/error from vms";
                    
                    
                    
                }
                
            }
            else
            {
                $returnData["response"] = "error";
                $returnData["error_no"] = "404";
                $returnData["description"] = "Violation is mandatory";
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
     * Recursive Insert co-inspectors multiple inspection for freelance drivers
     * update on 2017-12-19
     * */
    
    private function InsertFreelanceCoInspectorInspectionDetails($data, $coInspectorViolations, $returnData= array())
    {
        $violationCode = '';
        // $returnData = array();
        
        $violationData  =  array_pop($coInspectorViolations);
        $employeeID = "";
        $inspectorName = "";
        $inspectorID = "";
        
        if(is_array($violationData) && count($violationData)>0)
        {
            foreach($violationData as $violation)
            {
                
                $inspectorName = $violation["first_name"];
                $employeeID = $violation["employee_id"];
                $inspectorID = $violation["inspectorID"];
                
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
            }
            $pushFlag = $this->checkIfInspectionIsAlreadyPushed($inspectorID, $data["InspectionRefNumber"]);
            
            if(!$pushFlag)
            {
                
                $inspectionDateTime = $this->get_table_colums("inspection_notes",  "completedDateTime", " WHERE  inspectorID = ".$inspectorID." AND taskID = ".$data["InspectionRefNumber"]."", true);
                if(isset($inspectionDateTime["completedDateTime"]) && $inspectionDateTime["completedDateTime"]!=""){
                    $data["InspectionDate"]= date("Y-m-d H:i:s", strtotime($inspectionDateTime["completedDateTime"]));
                }
                
                $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:vms="http://vms.dtcm.gov.ae/">
               <soapenv:Header/>
               <soapenv:Body>
                  <vms:RequestXml>
                     <!--Optional:-->
                     <vms:oInputXml>
                       <InsertInspectionDetails APIVersion="1" ApplicationUserName="'.VMS_USERNAME.'">
                              <LicenseNumber></LicenseNumber>
                              <InspectionRefNumber>'.$data["InspectionRefNumber"].'</InspectionRefNumber>
                              <NonLicRefNumber></NonLicRefNumber>
                              <Individual>
                              <TourismCode></TourismCode>
                              <EmiratesID>'.$data["EmiratesID"].'</EmiratesID>
                              <PassportNumber>'.$data["PassportNumber"].'</PassportNumber>
                              <DrivingLicense>'.$data["DrivingLicense"].'</DrivingLicense>
                              <NationalityCode>'.$data["CountryCode"].'</NationalityCode>
                              <PersonName>'.htmlspecialchars($data["PersonName"]).'</PersonName>
                              <PersonName_Arb>'.htmlspecialchars($data["PersonName_Arb"]).'</PersonName_Arb>
                              </Individual>
                              <EmployeeID>'.$employeeID.'</EmployeeID>
                              <InspectionTypeID>'.$data["InspectionTypeID"].'</InspectionTypeID>
                              <InspectorName>'.htmlspecialchars($inspectorName).'</InspectorName>
                              <EstablishmentName></EstablishmentName>
                              <ActivityCode></ActivityCode>
                              <Activity></Activity>
                              <Activity_Arb></Activity_Arb>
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
                
                
                $vms_pushed_inspection_filed = array("inspectorID"=>$inspectorID, "taskID"=>$data["InspectionRefNumber"]);
                
                if ($response && isset($response['Success']) && $response['Success'] == 1) {
                    $returnData[$inspectorID]['response'] =  "success";
                    if(isset($response->DataListRoot->Inspections->Inspection->AlternativeNumber)){
                        $returnData[$inspectorID]['AlternativeNumber'] = (string)$response->DataListRoot->Inspections->Inspection->AlternativeNumber;
                    }else  if(isset($response->DataListRoot->Inspections->Inspection->LicenseNumber)){
                        $returnData[$inspectorID]['LicenseNumber'] = (string)$response->DataListRoot->Inspections->Inspection->LicenseNumber;
                    }
                        $returnData[$inspectorID]['inspectionRefNumber'] = (string)$response->DataListRoot->Inspections->Inspection->inspectionRefNumber;
                        $returnData[$inspectorID]['EstablishmentViolationId'] = (string)$response->DataListRoot->Inspections->Inspection->EstablishmentViolationId;
                        $returnData[$inspectorID]['TourismCode'] = (string)$response->DataListRoot->Inspections->Inspection->TourismCode;
                        $returnData[$inspectorID]['TotalAmount'] = (string)$response->DataListRoot->Inspections->Inspection->TotalAmount;
                        $returnData[$inspectorID]['Violations'] = (array)$response->DataListRoot->Inspections->Inspection->Violations;
                        
                        $vms_pushed_inspection_filed["establishmentViolationID"] = (string)$response->DataListRoot->Inspections->Inspection->EstablishmentViolationId;
                        $vms_pushed_inspection_filed["errorCode"]=  "";
                        $vms_pushed_inspection_filed["errorDescription"]="";
                        
                }
                else if(isset($response->ErrorListRoot->Error->Number)){
                    $returnData[$inspectorID]['response'] =  "error";
                    $returnData[$inspectorID]['error_no'] = (string)$response->ErrorListRoot->Error->Number;
                    $returnData[$inspectorID]['description'] = "VMS: ".(string)$response->ErrorListRoot->Error->Description;
                    
                    $vms_pushed_inspection_filed["errorCode"]= (string)$response->ErrorListRoot->Error->Number;
                    $vms_pushed_inspection_filed["errorDescription"]= (string)$response->ErrorListRoot->Error->Description;
                    
                }else{
                    $returnData[$inspectorID]['response'] =  "error";
                    $returnData[$inspectorID]['error_no'] = 503;
                    $returnData[$inspectorID]['description'] = "Inspection tried to send request but there is no response/error from vms";
                    $vms_pushed_inspection_filed["errorCode"]=  503;
                    $vms_pushed_inspection_filed["errorDescription"]= "Inspection tried to send request but there is no response/error from vms";
                }
                
                $vms_pushed_record = $this->get_table_colums("vms_pushed_tasks", "id", " WHERE inspectorID = ".$inspectorID." AND taskID = ".$data["InspectionRefNumber"]."", true);
                if(isset($vms_pushed_record["id"]) && $vms_pushed_record["id"]!="")
                {
                    $this->updateRecord("vms_pushed_tasks", $vms_pushed_inspection_filed, array("id"=>$vms_pushed_record["id"]));
                }else{
                    $this->insertRecord("vms_pushed_tasks", $vms_pushed_inspection_filed);
                }
                
            }
        }
        
        
        if(is_array($coInspectorViolations) && count($coInspectorViolations) >0)
        {
            $this->InsertFreelanceCoInspectorInspectionDetails($data,$coInspectorViolations, $returnData);
        }else{
            $this->_vms_freelance_response = array();
            $this->_vms_freelance_response = $returnData;
        }
        
        
    }
    
    /*
     * Insert co-inspectors multiple inspection for freelance drivers
     * update on 2017-12-19
     * */
    function InsertFreelanceDriverCoInspection($data)
    {
        
        $violationCode = '';
        $returnData = array();
        
        if(is_array($data["vioaltionData"]) && count($data["vioaltionData"])>0)
        {
            $coInspectorViolations = array();
            $coInspector = array();
            
            foreach($data["vioaltionData"] as $violation)
            {
                $coInspectorViolations[$violation["inspectorID"]][] = $violation;
            }
            
            if(is_array($coInspectorViolations) && count($coInspectorViolations) >0)
            {
                $this->InsertFreelanceCoInspectorInspectionDetails($data, $coInspectorViolations);
                $resultData  = $this->_vms_freelance_response;
                
                if(is_array($resultData) &&  count($resultData) >0)
                {
                    $inspectionSuccessFlag = true;
                    $LicenseNumber="";
                    $inspectionRefNumber="";
                    $response= "";
                    $EstablishmentViolationId="";
                    $TotalAmount=0;
                    $Violations= array();
                    $TourismCode = "";
                    
                    foreach ($resultData as $key=>$submitResult)
                    {
                        if(isset($submitResult["response"]) && $submitResult["response"]=="success")
                        {
                            $response =$submitResult["response"];
                            $LicenseNumber =$submitResult["LicenseNumber"];
                            $inspectionRefNumber= $submitResult["inspectionRefNumber"];
                            $EstablishmentViolationId.= ($EstablishmentViolationId!="")?",".$key.":".$submitResult["EstablishmentViolationId"]:$key.":".$submitResult["EstablishmentViolationId"];
                            $TotalAmount+=$submitResult["TotalAmount"];
                            $TourismCode= $submitResult["TourismCode"];
                            
                            if(isset($submitResult["Violations"]["Violation"]) && is_array($submitResult["Violations"]["Violation"]) &&  count($submitResult["Violations"]["Violation"]) >0)
                            {
                                foreach ($submitResult["Violations"]["Violation"] as $violation)
                                {
                                    $Violations[] = $violation;
                                }
                            }else if(isset($submitResult["Violations"]["Violation"]->OriginalAmount))
                            {
                                $Violations[] = $submitResult["Violations"]["Violation"];
                            }
                            
                        }else  if(isset($submitResult["response"]) && $submitResult["response"]=="error"){
                            $returnData["response"] = $submitResult["response"];
                            $returnData["error_no"] = $submitResult["error_no"];
                            $returnData["description"] = $submitResult["description"];
                            $inspectionSuccessFlag = false;
                        }
                            else{
                                $inspectionSuccessFlag = false;
                                $returnData["response"] = "error";
                                $returnData["error_no"] = "503";
                                $returnData["description"] = "Inspection tried to send request but there is no response/error from vms";
                                
                            }
                    }
                    
                    if($inspectionSuccessFlag){
                        $returnData["response"] =$response;
                        $returnData["LicenseNumber"] =$LicenseNumber;
                        $returnData["inspectionRefNumber"] = $inspectionRefNumber;
                        $returnData["EstablishmentViolationId"] =$EstablishmentViolationId;
                        $returnData["TotalAmount"] =$TotalAmount;
                        $returnData["TourismCode"] =$TourismCode;
                        $returnData["Violations"]["Violation"] =$Violations;
                    }
                    
                }else{
                    
                    $returnData["response"] = "error";
                    $returnData["error_no"] = "503";
                    $returnData["description"] = "Inspection tried to send request but there is no response/error from vms";
                    
                    
                    
                }
                
            }
            else
            {
                $returnData["response"] = "error";
                $returnData["error_no"] = "404";
                $returnData["description"] = "Violation is mandatory";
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
     * Co-Inspection module end
     * */
    
    
    
    
    
    function UploadDocumentRec($data)
    {
        
        
        if(isset($data["EstablishmentViolationId"]) && isset($data["referenceID"]))
        {
            
            
            $EstablishmentViolationId =  $data["EstablishmentViolationId"];
            $referenceID =  $data["referenceID"];
            $InspectionType =  $data["InspectionType"];
            
            unset($data["EstablishmentViolationId"]);
            unset($data["referenceID"]);
            unset($data["InspectionType"]);
            $EstablishmentViolationIdForTask = "";
            
            $violation =  array_pop($data);
            
            if($InspectionType=="co-inspection")
            {
                $vms_pushed_record = $this->get_table_colums("vms_pushed_tasks", "establishmentViolationID", " WHERE inspectorID = ".$violation["inspectorID"]." AND taskID = ".$referenceID."", true);
                
                if(isset($vms_pushed_record["establishmentViolationID"]) && $vms_pushed_record["establishmentViolationID"]!=""){
                    $EstablishmentViolationIdForTask = $vms_pushed_record["establishmentViolationID"];
                }
                
            }else{
                $EstablishmentViolationIdForTask =  $EstablishmentViolationId;
            }
            
            if($EstablishmentViolationIdForTask!=""){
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
                                          <vms:establishmentViolationID>'.$EstablishmentViolationIdForTask.'</vms:establishmentViolationID>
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
                        
                    }
                    
                }
            }
            
            
            if(count($data)>0)
            {
                
                $data["EstablishmentViolationId"] = $EstablishmentViolationId;
                $data["referenceID"] =  $referenceID;
                $data["InspectionType"] =  $InspectionType;
                $this->UploadDocumentRec($data);
            }
            
            
        }
        else
            return false;
            
            
            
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
                CURLOPT_HTTPHEADER => $header ,
            );
            
            curl_setopt_array($soap_do , $options);
            $response = curl_exec($soap_do);
            curl_close($soap_do);
            
            
            if($type!="" && $type =="ins")
            {
                $this->insertRecord("push_ins_to_vms_log", array("request"=>json_encode($request_parameters) , "response"=>$response), true);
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
     * Task releated functions
     * */
    
    //get task details including inspector and company detail
    
    function  getTaskDetailByID($id)
    {
        $data = array();
        
        $sql = "select
                  t.list_id, t.inspection_type, t.externalNotes, t.id as 'task_id', c.license_info,
                    c.company_name, c.company_name_arabic, it.ins_type_id,
                     c.id as 'company_id', c.alternativeNumber , c.establishment_type
            
                from tasks t
                left join companies c on c.id =  t.company_id
                left join inspection_types it on it.id = t.inspection_type_id
               where t.id =  ".$id."";
        $data =  $this->runQuery($sql, true);
        
        if(is_array($data) &&  count($data)>0)
        {
            $data["activity_codes"] = array();
            if($data["company_id"]!="")
            {
                $data["activity_codes"] =  $this->getActivityCodeByCompanyID($data["company_id"]);
            }
            $data["inspector"] = $this->get_table_colums("task_inspectors", "inspectorID", " WHERE taskID = ".$data["task_id"]."", true);
            
        }
        
        return $data;
        
    }
    
    // get violations list issue by inspector
    function getTaskViolationHistory($taskID)
    {
        
        $result = array();
        $data = array();
        
        $hh_packageTask = $this->get_table_colums("hh_task_packages", "packageID", " WHERE taskID=".$taskID."", true);
        
        if(is_array($hh_packageTask) && count($hh_packageTask) > 0 && isset($hh_packageTask["packageID"]) && $hh_packageTask["packageID"]!="")
        {
            $excludeQuery = "";
            $excludeTaskIDs = $this->getPackageTasksByPackageID($hh_packageTask["packageID"],$taskID);
            $final_task_flag = true;
            if($excludeTaskIDs!="")
            {
                $completedTasksQuery = "SELECT COUNT(id) AS 'total_tasks' FROM tasks WHERE id IN (".$excludeTaskIDs.")
                                         AND task_status IN ('completed', 'unfinished') ";
                $completedTasks  = $this->runQuery($completedTasksQuery, true);
                
                $totalPackageTasksQuery = "SELECT COUNT(id) AS 'total_package_tasks' FROM hh_task_packages WHERE packageId = ".$hh_packageTask["packageID"]." AND taskID !=".$taskID."";
                
                $totalPackageTasks  = $this->runQuery($totalPackageTasksQuery, true);
                
                if(isset($completedTasks["total_tasks"]) && isset($totalPackageTasks["total_package_tasks"]) && $completedTasks["total_tasks"] == $totalPackageTasks["total_package_tasks"])
                {
                    $final_task_flag = true;
                }else{
                    $final_task_flag = false;
                }
                
            }
            
            if($final_task_flag)
            {
                /*$sql = "SELECT v.violation_code,  max(v.violation_id) violation_id, max(v.violation_name) violation_name, max(v.violation_name_arabic) violation_name_arabic, max(vh.result_id) result_id, max(i.first_name) first_name, max(i.employee_id) employee_id, max(i.id) as 'inspectorID'
                 FROM violation_history vh
                 LEFT JOIN violations v on v.id = vh.violation_id
                 LEFT JOIN inspectors i on i.id= vh.inspector_id
                 where vh.task_id IN (SELECT taskID FROM hh_task_packages WHERE packageID =".$hh_packageTask["packageID"].") GROUP BY v.violation_code";
                 */
                $sql = "SELECT  vh.id,  v.violation_code, v.violation_id, v.violation_name, v.violation_name_arabic, vh.result_id, i.first_name, i.employee_id, i.id as 'inspectorID'
                FROM violation_history vh
                LEFT JOIN violations v on v.id = vh.violation_id
                LEFT JOIN inspectors i on i.id= vh.inspector_id
                where vh.task_id IN (SELECT taskID FROM hh_task_packages WHERE packageID =".$hh_packageTask["packageID"].") ";
                $data = $this->runQuery($sql);
                
                
            }
        }
        else
        {
            
            /*
             * Description : to get the td amount from result table (changed by amolakh)
             * Date : 25-01-2017
             */
            
            $sql = "SELECT  v.violation_code, v.violation_id,  v.violation_name, v.violation_name_arabic, vh.result_id ,r.td_amount, i.first_name, i.employee_id, i.id as 'inspectorID'
        FROM violation_history vh
        LEFT JOIN violations v ON v.id = vh.violation_id
        LEFT JOIN inspectors i on i.id= vh.inspector_id
        LEFT JOIN results r ON vh.result_id = r.id where vh.task_id = ".$taskID."  ";
            
            
            $data = $this->runQuery($sql);
            
        }
        
        
        
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $value)
            {
                $value['media'] =  $this->getViolationMedia($value["result_id"]);
                $result[$value["violation_code"]] = $value;
            }
        }
        
        return $result;
    }
    
    function getPackageTasksByPackageID($packageID, $taskID)
    {
        $excludeTaskIDs = "";
        //$sql = "select  GROUP_CONCAT(taskID) as 'taskIDs' from hh_task_packages where packageID =".$packageID." and taskID !=".$taskID."";
        $sql = "select  STUFF((SELECT ',' + (convert(varchar, taskID))
                FROM hh_task_packages
                WHERE packageID =  ".$packageID."  AND taskID !=".$taskID."
                FOR XML PATH('')),1,1,'') AS 'taskIDs'";
        
        $data = $this->runQuery($sql, true);
        
        if(is_array($data) && count($data) > 0 && isset($data["taskIDs"]) && $data["taskIDs"]!="")
        {
            $excludeTaskIDs = $data["taskIDs"];
        }
        return $excludeTaskIDs;
    }
    
    
    //get task media uploaded by inspector during task
    function getViolationMedia($resultID)
    {
        $sql = "SELECT
        tm.media_path, tm.media_type
        FROM user_uploaded_media  um
        left join tourism_media tm on tm.id = um.media_id
        where um.result_id = ".$resultID."";
        
        return $this->runQuery($sql);
    }
    
    //get activity code list by company ID
    function getActivityCodeByCompanyID($companyID)
    {
        $sql = "SELECT
              ac.activity_code,
              ac.activity_name,
              ac.activity_name_arabic
            FROM
              company_activity_code cac
            LEFT JOIN
              companies c ON c.id = cac.company_id
            LEFT JOIN
              activity_codes ac ON ac.id = cac.activity_id
            WHERE
              c.id = ".$companyID."";
        
        return $this->runQuery($sql);
    }
    
    function getTaskListWithErrorCode()
    {
        $sql = "SELECT id FROM tasks WHERE (task_status = 'completed' OR task_status = 'unfinished') AND error_code in (503, 22, 24)  order by id  ";
        return  $this->runQuery($sql);
    }
    
    function getCoInspectionTaskListWithErrorCode()
    {
        $sql = "select DISTINCT  taskID as 'id' from vms_pushed_tasks where errorCode in (503, 22, 24) order by id  ";
        return  $this->runQuery($sql);
    }
    
    function getFreelanceDriverDetailsByTaskID($taskID)
    {
        $sql = "SELECT
            fd.*
            FROM freelance_drivers  fd , freelance_driver_tasks fdt
            WHERE fd.id = fdt.driverID
            AND fdt.taskID =  ".$taskID."";
        
        return $this->runQuery($sql, true);
    }
    
    function checkIfInspectionIsAlreadyPushed($inspectorID, $InspectionRefNumber){
        $pushedFlag = false;
        $sql = "select  establishmentViolationID from vms_pushed_tasks where inspectorID = ".$inspectorID." and taskID = ".$InspectionRefNumber."";
        $data = $this->runQuery($sql, true);
        
        if(isset($data["establishmentViolationID"]) && $data["establishmentViolationID"]!="" && $data["establishmentViolationID"] > 0)
        {
            $pushedFlag= true;
        }
        
        return $pushedFlag;
        
    }
    
    function getResultIDAndAmountByViolation($violationCode, $taskID)
    {
        $sql = "select
            r.id , r.td_amount
            from  violation_history vh , results r , violations v
            where vh.result_id =  r.id and vh.violation_id =  v.id
            and vh.task_id = ".$taskID."  and v.violation_code =  ".$violationCode."";
        
        return $this->runQuery($sql, true);
        
    }
    
    function getListOfNotCompletedFollowUpTasks($parameters = array())
    {
        $result = array();
        $tempResult = array();
        if(isset($parameters["ListID"]) && $parameters["ListID"]!="" && is_numeric($parameters["ListID"]) && isset($parameters["StartDate"]) && $parameters["StartDate"]!="" && isset($parameters["EndDate"]) && $parameters["EndDate"]!="")
        {
            
            $sql = "select
            t.id, t.task_status, t.due_date, t.start_date_time ,
            i.id 'InspectorID', hos.id 'hosID', hos.email, hos.full_name,
            c.license_info, c.id 'companyID', c.company_name, c.company_name_arabic,
            (SELECT
                 STUFF((SELECT ',' + (concat( i.first_name, ' ('+ convert(varchar, i.employee_id)+') ') )
                FROM  task_inspectors ti, inspectors i
                WHERE  ti.inspectorID =  i.id and ti.taskID  = t.id
                FOR XML PATH('')),1,1,'') AS 'task_inspectors') as 'inspectors'
                
            from tasks t
            inner join companies c on c.id = t.company_id
            inner join task_inspectors ti on ti.taskID= t.id
            inner join inspectors i on i.id= ti.inspectorID
            inner join inspection_hos hos on hos.id= i.hos_id
            WHERE t.task_status= 'notstarted'
            AND  parent_task_id > 0
            AND t.list_id= ".$parameters["ListID"]."
            AND
            (
                convert(datetime, convert(varchar(10), t.due_date , 102)) >= convert(datetime, convert(varchar(10), '".$parameters["StartDate"]."' , 102) )
                AND convert(datetime, convert(varchar(10), t.due_date , 102)) <= convert(datetime, convert(varchar(10), '".$parameters["EndDate"]."' , 102) )
            )";
            
            $data = $this->runQuery($sql);
            
            if(isset($data) && is_array($data) && count($data) > 0)
            {
                foreach ($data as $value)
                {
                    $result[$value["hosID"]]["name"]= $value["full_name"];
                    $result[$value["hosID"]]["email"]= $value["email"];
                    $result[$value["hosID"]]["tasks"][$value["id"]]= $value;
                }
            }
        }
        
        return $result;
        
    }
    
}