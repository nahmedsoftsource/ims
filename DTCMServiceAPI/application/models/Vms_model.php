<?php
class Vms_model extends Sql_model
{
    protected  $_vms_response = array();
    protected  $_vms_freelance_response = array();
    function __construct()
    {
        parent::__construct();
      // $this->doAuthentication();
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


        $response = $this->sendVMSRequest($request);
        if ($response && isset($response['Success']) && $response['Success'] == 1) {
            $returnData['response'] =  "success";
            $returnData['InspectorDetailsID'] = (string)$response->DataListRoot->Inspectors->Inspector->InspectorDetailsID;
            $returnData['HosId'] = (string)$response->DataListRoot->Inspectors->Inspector->HosId;
            $returnData['EmployeeID'] = (string)$response->DataListRoot->Inspectors->Inspector->EmployeeID;
        }else if(isset($response->ErrorListRoot->Error->Number))
        {
            $returnData['response'] =  "error";
            $returnData['error_no'] = (string)$response->ErrorListRoot->Error->Number;
            $returnData['description'] = "VMS: ".(string)$response->ErrorListRoot->Error->Description;
        }
        else{
            $returnData['response'] =  "error";
            $returnData['error_no'] = 503;
            $returnData['description'] = "Unknown error occured: Can not submit to vms";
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
                          <Job>'.$jobData['jobTitle'].'</Job>
                          <Department>التفتيش و التصاريح السياحية</Department>
                        </Inspector>
                      </Inspectors>
                    </UpdateInspectorDetails>
                </vms:oInputXml>
              </vms:RequestXml>
           </soapenv:Body>
        </soapenv:Envelope>';

        $response = $this->sendVMSRequest($request);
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
            $returnData['description'] = "Unknown error occured: Can not submit to vms";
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

		

            $response = $this->sendVMSRequest($request, "inspection");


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



            $response = $this->sendVMSRequest($request, "inspection");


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
        else
        {
            $returnData[$inspectorID]["response"] = "error";
            $returnData[$inspectorID]["error_no"] = "404";
            $returnData[$inspectorID]["description"] = "Violation is mandatory";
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



            $response = $this->sendVMSRequest($request, "inspection");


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
        else
        {
            $returnData[$inspectorID]["response"] = "error";
            $returnData[$inspectorID]["error_no"] = "404";
            $returnData[$inspectorID]["description"] = "Violation is mandatory";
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

		


            $response = $this->sendVMSRequest($request, "inspection");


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
                $fieldArray = array("InspectionRefNumber"=> (string)$inspection->InspectionRefNumber,
                    "ViolationPayStatusId"=> (string)$inspection->ViolationPayStatusId,
                    "ViolationPayStatusName"=> (string)$inspection->ViolationPayStatusName,
                    "ViolationPayStatusName_Arb"=> (string)$inspection->ViolationPayStatusName_Arb,
                    "InspectionHOSStatusID"=> (string)$inspection->InspectionHOSStatusID,
                    "InspectionHOSStatusName"=> (string)$inspection->InspectionHOSStatusName,
                    "InspectionHOSStatusName_Arb"=> (string)$inspection->InspectionHOSStatusName_Arb,
                    "Remarks"=> (string)$inspection->Remarks,
                    "Remarks_Arb"=> (string)$inspection->Remarks_Arb,
                    "InspectorName"=> (string)$inspection->InspectorName,
                    "InspectionDate"=> (string)$inspection->InspectionDate ,
                    "Amount"=> (string)$inspection->Amount,
                    "ViolationId"=> (string)$inspection->ViolationId,
                    "OffenceCode"=> (string)$inspection->OffenceCode,
                    "OffenceCodeDescription"=> (string)$inspection->OffenceCodeDescription,
                    "OffenceCodeDescription_Arb"=> (string)$inspection->OffenceCodeDescription_Arb );

                $inspectionData[] = $fieldArray;
            }

            $returnData["response"] =  "success";
            $returnData["data"] = $inspectionData;


        }
        else if(isset($vms_response->ErrorListRoot->Error->Number)){
            $returnData['response'] =  "error";
            $returnData['error_no'] = (string)$vms_response->ErrorListRoot->Error->Number;
            $returnData['description'] = "VMS: ".(string)$vms_response->ErrorListRoot->Error->Description;
        }else{
            $returnData['response'] =  "error";
            $returnData['error_no'] = 503;
            $returnData['description'] = "Unknown error occured: Can not submit to vms";
        }

        return $returnData;


    }

    /*
     * UploadDocument on VMS
     * **/

    function uploadSingleMediaToVMS($data)
    {


        $path = base_url()."uploads/".$data["media_path"]."";

        $EstablishmentViolationId =  $data["EstablishmentViolationId"];
        $referenceID =  $data["referenceID"];
        $InspectionType =  $data["InspectionType"];

        $EstablishmentViolationIdForTask = "";

        if($InspectionType=="co-inspection")
        {
            $vms_pushed_record = $this->get_table_colums("vms_pushed_tasks", "establishmentViolationID", " WHERE inspectorID = ".$data["inspectorID"]." AND taskID = ".$referenceID."", true);

            if(isset($vms_pushed_record["establishmentViolationID"]) && $vms_pushed_record["establishmentViolationID"]!=""){
                $EstablishmentViolationIdForTask = $vms_pushed_record["establishmentViolationID"];
            }

        }else{
            $EstablishmentViolationIdForTask =  $EstablishmentViolationId;
        }

        if($EstablishmentViolationIdForTask!=""){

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
                                  <vms:documentName>'.htmlspecialchars($data["media_path"]).'</vms:documentName>
                                  <vms:establishmentViolationID>'.$EstablishmentViolationId.'</vms:establishmentViolationID>
                                  <vms:inspectionRefNumber>'.$referenceID.'</vms:inspectionRefNumber>
                                  <vms:voilationID>'.$data["violation_id"].'</vms:voilationID>
                                  <vms:comment></vms:comment>
                                  <vms:applicationUserName>'.VMS_USERNAME.'</vms:applicationUserName>
                            </vms:UploadDocument>
                        </soapenv:Body>
                    </soapenv:Envelope>';


            $response = $this->sendVMSRequestForUploadDocument($request);
        }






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
            $InspectionType =  $data["InspectionType"];

            unset($data["EstablishmentViolationId"]);
            unset($data["referenceID"]);
            unset($data["TotalAmount"]);
            unset($data["Violations"]);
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
            //$InspectionViolationID =

            if($EstablishmentViolationIdForTask!=""){
                foreach($violation["media"]  as $key => $media)
                {
                    if(isset($media["media_path"]) && $media["media_path"]!="")
                    {


                        $path = base_url()."uploads/".$media["media_path"]."";

                        $arrContextOptions=array(
                            "ssl"=>array(
                                "verify_peer"=>false,
                                "verify_peer_name"=>false,
                            ),
                        );

                        // $base64 = base64_encode(file_get_contents($path, false, stream_context_create($arrContextOptions)));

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
         <GetHOSList APIVersion="1" ApplicationUserName="' . VMS_USERNAME . '"  HOSID=""/>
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
        //  ini_set('default_socket_timeout', 1);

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


        $data = $this->sendVMSRequest($request);



        $insertedRecords = 0;
        $updatedRecords = 0;

        if ($data && isset($data['Success']) && $data['Success'] == 1) {

            foreach($data->DataListRoot->Licenses->License as $establishment)
            {



                $activityCode = (string)$establishment->EstablishmentActivityCode;

                $activityCodeData = array();
                if(trim($activityCode)!=""){
                    $activityCodeData = $this->get_table_colums('activity_codes', 'id', " WHERE activity_code=".$activityCode."", true);

                }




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



                if((string)$establishment->Latitude != "")
                {

                    $latitude =  floatval((string)$establishment->Latitude)?(string)$establishment->Latitude:0;
                }

                if((string)$establishment->Longitude != "")
                {
                    $longitude =  floatval((string)$establishment->Longitude)?(string)$establishment->Longitude:0;
                }




                $fieldArray = array('company_name' => $est_name, 'company_name_arabic' =>$est_name_arabic, 'license_info' => (string)$establishment->LicenseNumber, 'license_issue_date' => date("Y-m-d", strtotime((string)$establishment->LicenseIssueDate)), 'license_expire_date'=> date("Y-m-d", strtotime((string)$establishment->LicenseExpiryDate)),'address'=>(string)$establishment->Address,
                    'landline'=>(string)$establishment->LandLine, 'phone_no'=>(string)$establishment->PhoneNo, 'email_address'=>(string)$establishment->EmailAddress, 'latitude'=>$latitude, 'longitude'=>$longitude,
                    'category_name'=>(string)$establishment->EstablishmentCategory, 'category_name_arb'=>(string)$establishment->EstablishmentCategory_Arb, 'created_date'=>date("Y-m-d H:i:s", strtotime((string)$establishment->CreatedDate)));

                $companyData = $this->get_table_colums("companies", "id", " WHERE license_info = '".(string)$establishment->LicenseNumber."'", true);

                if(is_array($companyData) && count($companyData)>0 && isset($companyData["id"]) && $companyData["id"]!="")
                {



                    $this->updateRecord('companies', $fieldArray, array("id"=>$companyData["id"]));

                    $insert_activity_flag =  true;

                    if(isset($activityCodeData["id"]))
                    {

                        $activityData = $this->get_table_colums("company_activity_code", "id", " WHERE 	company_id = ".$companyData["id"]." AND activity_id = ".$activityCodeData["id"]."", true);
                        if(is_array($activityData) && count($activityData)>0)
                        {
                            $insert_activity_flag = false;
                        }

                        if($insert_activity_flag){
                            $this->insertRecord("company_activity_code", array("company_id"=>$companyData["id"], "activity_id"=>$activityCodeData["id"]));

                        }



                    }

                    $updatedRecords++;
                }
                else
                {

                    $companyID  =  $this->insertRecord('companies', $fieldArray);

                    if(isset($activityCodeData["id"])) {
                        $this->insertRecord("company_activity_code", array("company_id" => $companyID, "activity_id" => $activityCodeData["id"]));
                    }
                    $insertedRecords++;
                }

            }

           $res =    "updated: ".$updatedRecords."<br> Inserted: ".$insertedRecords;
        }
        else{
            $res  =  "No record found";
        }



     $this->insertRecord("vms_logs", array("type"=>"establishment",  "recordInserted"=>$insertedRecords, "recordUpdated"=>$updatedRecords, "lastCreatedDateTime"=>date("Y-m-d h:i:s", time())));

        return $res;

    }
    /*
     * Send request to VMS
     * **/
    private function sendVMSRequest($request_parameters, $type="")
    {
        $responseObj =  false;
           $token =   $this->doAuthentication();


          if($token != "")
        {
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

                CURLOPT_POSTFIELDS => $request_parameters ,
                CURLOPT_HTTPHEADER => $header ,
            );

            curl_setopt_array($soap_do , $options);
            $response = curl_exec($soap_do);
		   

		   
            if($type!="" && $type =="inspection")
            {
                $this->insertRecord("push_ins_to_vms_log", array("request"=>$request_parameters, "response"=>$response), true);
            }


		
            if($response &&  strpos($response,"<s:Envelope") &&  strrpos($response,"</s:Envelope>"))
            {
                $start=strpos($response,"<s:Envelope");
                $end=strrpos($response,"</s:Envelope>");
                $response_string=substr($response,$start,$end-$start+13);
                $soap = simplexml_load_string($response_string);
				if(isset($soap->children('s', true)->Body->children()->RequestXmlResponse->RequestXmlResult->Response)){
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
           $token  =  $this->doAuthentication();



        if($token!= "") {
            $header = array(
                "Content-type: text/xml;charset=UTF-8",
                /*"Accept: text/xml",*/
                "Cache-Control: no-cache",
                "Pragma: no-cache",
                "SOAPAction: " . VMS_ACTION_URL_UPLOAD . "",
                "Content-length: " . strlen($request_parameters),
                "Token: " . $token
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
                CURLOPT_URL => VMS_LOCATION_URL_UPLOAD,

                CURLOPT_POSTFIELDS => $request_parameters,
                CURLOPT_HTTPHEADER => $header,
            );

             curl_setopt_array($soap_do, $options);
             $response = curl_exec($soap_do);

          //  $this->insertRecord("vms_service_log", array("request"=>json_encode($response)));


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

       // $this->insertRecord("vms_service_log", array("request"=>json_encode($header)));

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
        //$this->insertRecord("vms_service_log", array("request"=>json_encode($response)));
        if($response &&  strpos($response,"<s:Envelope") &&  strrpos($response,"</s:Envelope>"))
        {
            $start=strpos($response,"<s:Envelope");
            $end=strrpos($response,"</s:Envelope>");
            $response_string=substr($response,$start,$end-$start+13);
            $soap = simplexml_load_string($response_string);

            if(isset($soap->children('s', true)->Body->children()->AuthenticateResponse->AuthenticateResult))
            {
                 $token =  (string)$soap->children('s', true)->Body->children()->AuthenticateResponse->AuthenticateResult;
            }


        }


        return $token;


    }
}