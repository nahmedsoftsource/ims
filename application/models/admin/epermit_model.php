<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Epermit_model extends Sql_model
{

    protected  $_token = "";
    function __construct()
    {
        parent::__construct();

    }

    function getFilteredEpermits($parameters = array()){
        $sql = "SELECT  id , permitID , permit_type, establishmentID FROM e_permits WHERE establishmentID IN(".$parameters["establishmentIDs"].")";
        return $this->runQuery($sql);
    }

    function deleteLicenseUnUsedPermits($establishmentID)
    {
        $sql = "select
        STUFF((SELECT ',' + (CONVERT(varchar(10), ep.id))
        FROM  e_permits  ep
        left join tasks t on t.permit_ID =  ep.id where  t.permit_ID is null 
        and       ep.establishmentID = ".$establishmentID."
        FOR XML PATH('')),1,1,'') AS 'permitID'";


        $data = $this->runQuery($sql, true);
        if(isset($data["permitID"]) && $data["permitID"]!="")
        {
            $deleteQuery = "delete from e_permits where id in (".$data["permitID"].")";
            $this->db->query($deleteQuery);
        }


    }

    function getSingleRecord($table, $columns, $condition)
    {
        $this->db->select($columns);
        $this->db->where($condition);
        return $this->db->get($table)->row_array();

    }
    function searchEpermits($parameters = array())
    {
        $responseData = array();

         $token = $this->doEpermitAuthentication();
		
		if(!$token)
			return false;
		
		
           $request = '<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope" xmlns:ins="http://InspectionWebservices/">
           <soap:Header/>
           <soap:Body>
              <ins:GetPermitSearchResult>
                 <ins:licNumber>'.$parameters["licNumber"].'</ins:licNumber>
                 <ins:CompanyName>'.$parameters["CompanyName"].'</ins:CompanyName>
                 <ins:PermitId>'.$parameters["PermitId"].'</ins:PermitId>
                 <ins:Issuedate>'.$parameters["Issuedate"].'</ins:Issuedate>
                 <ins:Expirydate>'.$parameters["Expirydate"].'</ins:Expirydate>
                 <ins:PermitType>'.$parameters["PermitType"].'</ins:PermitType>
                 <ins:IncludeExpired>'.$parameters["IncludeExpired"].'</ins:IncludeExpired>
                 <ins:SubVenue></ins:SubVenue>
                 <ins:token>'.$token.'</ins:token>
              </ins:GetPermitSearchResult>
           </soap:Body>
        </soap:Envelope>';
		

        $data = $this->getFilteredEpermitsFromAccella($request);

		if(isset($data->PermitInfo->Error))
        {
            return $responseData;
        }else{

            if($data && isset($data->PermitInfo))
            {
                foreach ($data->PermitInfo as $value)
                {
                    $LatLong = $this->security->xss_clean((string)$value->XYCoordinates);

                    $latitude = "";
                    $longitude = "";

                    if ($LatLong != "")
                    {
                        $LatLong =  explode(",", $LatLong);
                        if(isset($LatLong[0]) && isset($LatLong[1]))
                        {
                            $latitude =  trim($LatLong[1]);
                            $longitude =  trim($LatLong[0]);
                        }
                    }

                    $tempArray = array("BusinessLicense"=>$this->security->xss_clean((string)$value->BusinessLicense) ,
                        "ReportID"=>$this->security->xss_clean((string)$value->ReportID) ,
                        "BusinessName"=>$this->security->xss_clean((string)$value->BusinessName),
                        "PermitCategory"=>$this->security->xss_clean((string)$value->PermitCategory),
                        "PermitNumber"=>$this->security->xss_clean((string)$value->PermitNumber),
                        "StartDate"=>(string)$value->StartDate, "EndDate"=>(string)$value->EndDate,
                        "SubVenue"=>$this->security->xss_clean((string)$value->SubVenue),
                        "Latitude"=>$latitude, "Longitude"=>$longitude ,
                        "Classification"=>$this->security->xss_clean((string)$value->Classification),
                        "UnitType"=>$this->security->xss_clean((string)$value->UnitType));
                    $tempArray["UniqueID"] = $tempArray["PermitNumber"].strtotime($tempArray["StartDate"]);

                    $responseData[]=  $tempArray;
                }
            }

            return $responseData;
        }


    }


    function searchEpermitsBypermitNo($parameters = array())
    {
        $responseData = array();

        $token = $this->doEpermitAuthentication();
		
		if(!$token)
			return false;
		
		
         $request = '<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope" xmlns:ins="http://InspectionWebservices/">
           <soap:Header/>
           <soap:Body>
              <ins:GetPermitSearchResult>
                 <ins:licNumber></ins:licNumber>
                 <ins:CompanyName></ins:CompanyName>
                 <ins:PermitId>'.$parameters["PermitId"].'</ins:PermitId>
                 <ins:Issuedate></ins:Issuedate>
                 <ins:Expirydate></ins:Expirydate>
                 <ins:PermitType></ins:PermitType>
                 <ins:IncludeExpired>'.$parameters["IncludeExpired"].'</ins:IncludeExpired>
                 <ins:SubVenue></ins:SubVenue>
                  <ins:token>'.$token.'</ins:token>
              </ins:GetPermitSearchResult>
           </soap:Body>
        </soap:Envelope>';
		


        $data = $this->getFilteredEpermitsFromAccella($request);

        if(isset($data->PermitInfo->Error))
        {
            return $responseData;
        }else{

            if($data && isset($data->PermitInfo))
            {
                $counter = 0;
                foreach ($data->PermitInfo as $value)
                {
                    $LatLong = (string)$value->XYCoordinates;

                    $latitude = "";
                    $longitude = "";

                    if ($LatLong != "")
                    {
                        $LatLong =  explode(",", $LatLong);
                        if(isset($LatLong[0]) && isset($LatLong[1]))
                        {
                            $latitude =  trim($LatLong[1]);
                            $longitude =  trim($LatLong[0]);
                        }
                    }

                    $tempArray = array("BusinessLicense"=>$this->security->xss_clean((string)$value->BusinessLicense) ,"ReportID"=>$this->security->xss_clean((string)$value->ReportID) , "BusinessName"=>$this->security->xss_clean((string)$value->BusinessName), "PermitCategory"=>$this->security->xss_clean((string)$value->PermitCategory),
                        "PermitNumber"=>$this->security->xss_clean((string)$value->PermitNumber),  "StartDate"=>(string)$value->StartDate, "EndDate"=>(string)$value->EndDate, "SubVenue"=>$this->security->xss_clean((string)$value->SubVenue), "Latitude"=>$latitude, "Longitude"=>$longitude, "Classification"=>$this->security->xss_clean((string)$value->Classification), "UnitType"=>$this->security->xss_clean((string)$value->UnitType));
                    $responseData[]=  $tempArray;

                    $counter++;

                    if($counter >= 10)
                    {
                        break;
                    }
                }
            }

            return $responseData;
        }


    }

    function getPermitDetailByID($parameters)
    {
        $responseData = array();
        $token = $this->doEpermitAuthentication();
		
		if(!$token)
			return false;
		
		

            $request = '<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope" xmlns:ins="http://InspectionWebservices/">
           <soap:Header/>
           <soap:Body>
              <ins:GetPermitSearchResult>
                 <ins:licNumber></ins:licNumber>
                 <ins:CompanyName></ins:CompanyName>
                 <ins:PermitId>'.$parameters["PermitId"].'</ins:PermitId>
                 <ins:Issuedate></ins:Issuedate>
                 <ins:Expirydate></ins:Expirydate>
                 <ins:PermitType></ins:PermitType>
                 <ins:IncludeExpired>'.$parameters["IncludeExpired"].'</ins:IncludeExpired>
                 <ins:SubVenue></ins:SubVenue>
                  <ins:token>'.$token.'</ins:token>
              </ins:GetPermitSearchResult>
           </soap:Body>
        </soap:Envelope>';


        $data = $this->getFilteredEpermitsFromAccella($request);



        if(isset($data->PermitInfo->BusinessLicense) && $data->PermitInfo->BusinessLicense!="") {
            $latitude = "";
            $longitude = "";
            $LatLong = (string)$data->PermitInfo->XYCoordinates;

            if ($LatLong != "")
            {
                $LatLong =  explode(",", $LatLong);
                if(isset($LatLong[0]) && isset($LatLong[1]))
                {
                    $latitude =  trim($LatLong[1]);
                    $longitude =  trim($LatLong[0]);
                }
            }

            $responseData["BusinessName"] =  $this->security->xss_clean((string)$data->PermitInfo->BusinessName);
            $responseData["BusinessLicense"] =  $this->security->xss_clean((string)$data->PermitInfo->BusinessLicense);
            $responseData["PermitNumber"] =  $this->security->xss_clean((string)$data->PermitInfo->PermitNumber);
            $responseData["PermitCategory"] =  $this->security->xss_clean((string)$data->PermitInfo->PermitCategory);
            $responseData["StartDate"] =  $this->security->xss_clean((string)$data->PermitInfo->StartDate);
            $responseData["EndDate"] =  (string)$data->PermitInfo->EndDate;
            $responseData["ReportID"] =  $this->security->xss_clean((string)$data->PermitInfo->ReportID);
            $responseData["SubVenue"] =  $this->security->xss_clean((string)$data->PermitInfo->SubVenue);
            $responseData["Classification"] =  $this->security->xss_clean((string)$data->PermitInfo->Classification);

            $responseData["Latitude"] =  $latitude;
            $responseData["Longitude"] =  $longitude;

            if(isset($parameters["permitPDF"]) && $parameters["permitPDF"]==1)
            {

                if(file_exists(FILE_SERVER_PATH.$responseData["PermitNumber"].".pdf") && filesize(FILE_SERVER_PATH.$responseData["PermitNumber"].".pdf") > 0)
                {

                    $responseData["permit_url"]  = $responseData["PermitNumber"].".pdf";
                }
                else
                {
                    $downloadEpermitPDFResponse = $this->downloadEpermitPDF(array("permitID"=>$responseData["PermitNumber"], "reportID"=>$responseData["ReportID"],  "token"=>$token));
                    if( isset($downloadEpermitPDFResponse["status"]) && $downloadEpermitPDFResponse["status"] == "success")
                    {
                        $responseData["permit_url"]  = $downloadEpermitPDFResponse["file_path"] ;
                    }
                }


            }
        }

        return $responseData;

    }


    function getPermitsForLicenseEstablishments($parameters= array(), $fresh_Call = true)
    {

        if($fresh_Call)
        {
            $originalList = $parameters["Licenses"];
            $token =  $this->doEpermitAuthentication();
        }
        else
        {
            $originalList = $parameters["orignalList"];
            $token = $parameters["token"];
        }


		if(!$token)
			return false;
		
        $LicenseList = $parameters["Licenses"];


        if(isset($LicenseList["licenseNo"]) && isset($LicenseList["companyID"])){
            $singleLicense = $LicenseList;
            $LicenseList = array();
        }else{
            $singleLicense = array_pop($LicenseList);
        }


        if(!isset($singleLicense["subVenue"])){
            $this->deleteLicenseUnUsedPermits($singleLicense["companyID"]);
        }


        /* $parameters["Issuedate"] = "01/01/2014";
         $parameters["Expirydate"] = "01/01/2017";*/

        $subVenue = "";

        if(isset($singleLicense["subVenue"]) && $singleLicense["subVenue"]!="")
        {
            $subVenue  = $singleLicense["subVenue"];
        }


          $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ins="http://InspectionWebservices/">
               <soapenv:Header/>
               <soapenv:Body>
                  <ins:GetPermitSearchResult>
                     <!--Optional:-->
                     <ins:licNumber>'.$singleLicense["licenseNo"].'</ins:licNumber>
                     <!--Optional:-->
                     <ins:CompanyName></ins:CompanyName>
                     <!--Optional:-->
                     <ins:PermitId></ins:PermitId>
                     <!--Optional:-->
                     <ins:Issuedate>'.$parameters["Issuedate"].'</ins:Issuedate>
                     <!--Optional:-->
                     <ins:Expirydate>'.$parameters["Expirydate"].'</ins:Expirydate>
                     <!--Optional:-->
                     <ins:PermitType>'.$parameters["PermitType"].'</ins:PermitType>
                     <!--Optional:-->
                     <ins:IncludeExpired>'.$parameters["IncludeExpired"].'</ins:IncludeExpired>
                     <!--Optional:-->
                      <ins:SubVenue>'.$subVenue.'</ins:SubVenue>
                      <!--Optional:-->
                     <ins:token>'.$token.'</ins:token>
                  </ins:GetPermitSearchResult>
               </soapenv:Body>
            </soapenv:Envelope>';


        $data = $this->getFilteredEpermitsFromAccella($request);
        if(isset($data->PermitInfo->Error))
        {
            $this->getPermitsForLicenseEstablishments(array("PermitType"=>$parameters["PermitType"], "IncludeExpired"=>$parameters["IncludeExpired"], "Licenses"=>$parameters["Licenses"], "Issuedate"=>$parameters["Issuedate"], "Expirydate"=>$parameters["Expirydate"] , "orignalList"=>$originalList));

        }
        else  if($data && isset($data->PermitInfo))
        {
            $responseData = array();
            foreach ($data->PermitInfo as $value)
            {
                $responseData[] = array("PermitCategory"=>(string)$value->PermitCategory,
                    "PermitNumber"=>(string)$value->PermitNumber,  "StartDate"=>(string)$value->StartDate, "EndDate"=>(string)$value->EndDate, "ReportID"=>(string)$value->ReportID, "SubVenue"=>(string)$value->SubVenue, "XYCoordinates"=>(string)$value->XYCoordinates);

            }

            if(is_array($responseData) && count($responseData) > 0)
            {

                foreach ($responseData as $permit)
                {
                    $StartDate = date("Y-m-d", strtotime($permit["StartDate"])); //explode("/", $permit["StartDate"]);
                    $EndDate= date("Y-m-d", strtotime($permit["EndDate"])) ;//explode("/", $permit["EndDate"]);
                    $updateFields = array("permitID"=>$permit["PermitNumber"],  "reportID"=>$permit["ReportID"], "permit_type"=>$permit["PermitCategory"], "issue_date"=>$StartDate , "expire_date"=>$EndDate , "subVenue"=>$permit["SubVenue"], "establishmentID"=>$singleLicense["companyID"]);
                    $LatLong = $permit["XYCoordinates"];

                    if ($LatLong != "")
                    {
                        $LatLong =  explode(",", $LatLong);
                        if(isset($LatLong[0]) && isset($LatLong[1]))
                        {
                            $updateFields["latitude"] = $LatLong[1];
                            $updateFields["longitude"] = $LatLong[0];
                        }

                    }

                    $permitDetails = $this->get_table_colums("e_permits", "id" , " WHERE permitID = '".$permit["PermitNumber"]."' AND establishmentID=".$singleLicense["companyID"]."", true);


                    if(isset($permitDetails) && isset($permitDetails["id"]) && $permitDetails["id"]!="")
                    {
                        $this->updateRecord("e_permits", $updateFields, array("id"=>$permitDetails["id"]));
                    }else
                    {
                        echo  $this->insertRecord("e_permits", $updateFields);

                    }
                }

            }

        }



        if(is_array($LicenseList) && count($LicenseList) >0)
        {
            $this->getPermitsForLicenseEstablishments(array("PermitType"=>$parameters["PermitType"], "IncludeExpired"=>$parameters["IncludeExpired"], "Licenses"=>$LicenseList, "Issuedate"=>$parameters["Issuedate"], "Expirydate"=>$parameters["Expirydate"] , "orignalList"=>$originalList, "token"=>$token), false);
        }else
        {
           // $this->downloadPermitPDFForLicenseEst($originalList, $token);

        }

    }

     function downloadPermitPDFForLicenseEst($licenseList, $token)
     {
        $companyIDs = "";
        if(is_array($licenseList) && count($licenseList) >0)
        {
            if(isset($licenseList["licenseNo"]) && isset($licenseList["companyID"])){
                $companyIDs = $licenseList["companyID"].",";
            }else{
                foreach ($licenseList as $singleLicense)
                {
                    $companyIDs.=$singleLicense["companyID"].",";
                }
            }



            if($companyIDs!="")
            {
                $companyIDs = substr($companyIDs , 0 ,-1);

                $sql = "select 
                            ep.id , ep.establishmentID , ep.permitID , ep.reportID , ep.permit_url , c.license_info 
                            from e_permits ep , companies c 
                            where c.id = ep.establishmentID
                            and c.id in (".$companyIDs.")";

                $data = $this->runQuery($sql);

                if(is_array($data) &&  count($data) > 0)
                {
                    $this->downloadPdfPerpermitID($data, $token);
                }

            }
        }

    }

    function  downloadPdfPerpermitID($data, $token)
    {
        $singlePermit = array_pop($data);

        if(!file_exists(FILE_SERVER_PATH.$singlePermit["permitID"].".pdf"))
        {
            $downloadEpermitPDFResponse = $this->downloadEpermitPDF(array("permitID"=>$singlePermit["permitID"], "reportID"=>$singlePermit["reportID"],  "token"=>$token));
            if( isset($downloadEpermitPDFResponse["status"]) && $downloadEpermitPDFResponse["status"] == "success")
            {
                $this->updateRecord("e_permits", array("permit_url"=>$downloadEpermitPDFResponse["file_path"]), array("id"=>$singlePermit["id"]));
                //$downloadEpermitPDFResponse["file_path"] ;
            }
        }


        if(is_array($data) && count($data) >0)
        {
            $this->downloadPdfPerpermitID($data, $token);
        }


    }


    /*
     * 2017-02-12
     * Safari permits
     * */

    private function resDateFormat($date){
        $date = str_replace('/', '-', $date);
        return date('Y-m-d', strtotime($date));
    }

    function  getSafariPermitsFromEPermit($date = '01/01/2016')
    {
        $returnResult  = true;
        $token = $this->doEpermitAuthentication(); //need token for authentication
          $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ins="http://InspectionWebservices/">
                   <soapenv:Header/>
                   <soapenv:Body>
                      <ins:GetSafariPermits>
                         <ins:token>'.$token.'</ins:token>
                         <ins:Expirydate>'.$date.'</ins:Expirydate>
                      </ins:GetSafariPermits>
                   </soapenv:Body>
                </soapenv:Envelope>';




        $data = $this->sendPermitRequest($request);


        if ($data && $data->SafariPermitInfo) {
            // here can be change as per array format
            foreach($data->SafariPermitInfo as $key=>$permit)
            {

                $permitNumber = $this->security->xss_clean(trim((string)$permit->PermitNumber));
                $startDate = $this->resDateFormat((string)$permit->StartDate);
                $permitArray = array(
                    "BusinessLicense"=>$this->security->xss_clean((string)$permit->BusinessLicense),
                    "OrganizerName"=>$this->security->xss_clean((string)$permit->OrganizerName),
                    "ExpiryDate"=>$this->resDateFormat((string)$permit->ExpiryDate),
                    "PermitNumber"=>$permitNumber,
                    "StartDate"=>$startDate,
                    "EndDate"=>$this->resDateFormat((string)$permit->EndDate),
                    "CoordinatorName"=>$this->security->xss_clean((string)$permit->CoordinatorName),
                    "ContactNumber"=>$this->security->xss_clean((string)$permit->ContactNumber),
                    "AppComment"=>(string)$permit->AppComment,
                    "IssuedDate"=>$this->resDateFormat((string)$permit->IssuedDate),
                    "Error"=>$this->security->xss_clean((string)$permit->Error),
                    "Location"=>$this->security->xss_clean((string)$permit->Location),
                );


                $permitData = $this->get_table_colums("permits_info", "id", " WHERE PermitNumber= '".$this->security->xss_clean((string)$permit->PermitNumber)."' AND PermitType = 'safari'", true);

                if (is_array($permitData) && count($permitData) > 0) {
                    $permitArray['Status'] = '1';
                    $permitId = $permitData['id'];
                    $this->updateRecord('permits_info', $permitArray, array('id'=>$permitId));
                } else {
                    $permitId = $this->insertRecord("permits_info", $permitArray);
                }


               // $driversInfoList    = (array)$permit->DriverInfoList;
                $drivers            = (isset($permit->DriverInfoList->DriverInfo))?$permit->DriverInfoList->DriverInfo:array();
                $this->saveDriversInfo($permitId,$drivers);
                //$vehicleInfoList    = (array)$permit->VehicleInfoList;
                $vehicles           = (isset($permit->VehicleInfoList->VehicleInfo))?$permit->VehicleInfoList->VehicleInfo:array();
                $this->saveVehiclesInfo($permitId,$vehicles,$startDate);
            }

            $returnResult = true;
        }

        return $returnResult;
    }

    function  getCampsPermitsFromEPermit($date = '01/01/2016')
    {
        $returnResult  = false;
        $token = $this->doEpermitAuthentication(); //need token for authentication

        if($token!="")
        {
            $request = '<soap:Envelope xmlns:soap="http://www.w3.org/2003/05/soap-envelope" xmlns:ins="http://InspectionWebservices/">
               <soap:Header/>
               <soap:Body>
                  <ins:GetCampPermits>
                     <!--Optional:-->
                     <ins:token>'.$token.'</ins:token>
                     <!--Optional:-->
                     <ins:Expirydate>'.$date.'</ins:Expirydate>
                  </ins:GetCampPermits>
               </soap:Body>
            </soap:Envelope>';



            $data = $this->sendCampPermitRequest($request);

            if ($data && isset($data->CampPermitInfo)) {
                // here can be change as per array format
                foreach($data->CampPermitInfo as $key=>$permit)
                {

                    $permitNumber = $this->security->xss_clean(trim((string)$permit->PermitNumber));
                    $startDate = $this->resDateFormat((string)$permit->StartDate);
                    $permitArray = array(
                        "BusinessLicense"=>$this->security->xss_clean((string)$permit->BusinessLicense),
                        "OrganizerName"=>$this->security->xss_clean((string)$permit->OrganizerName),
                        "ExpiryDate"=>$this->resDateFormat((string)$permit->ExpiryDate),
                        "PermitNumber"=>$permitNumber,
                        "StartDate"=>$startDate,
                        "EndDate"=>$this->resDateFormat((string)$permit->EndDate),
                        "AppComment"=>$this->security->xss_clean((string)$permit->AppComment),
                        "IssuedDate"=>$this->resDateFormat((string)$permit->IssuedDate),
                        "CampArea"=>$this->security->xss_clean((string)$permit->CampArea),
                        "Location"=>$this->security->xss_clean((string)$permit->Location),
                        "PermitType"=>"camps"

                    );


                    $permitData = $this->get_table_colums('permits_info', 'id', " WHERE PermitNumber='" . $this->security->xss_clean((string)$permit->PermitNumber) . "' AND PermitType = 'camps'", true);
                    if (is_array($permitData) && count($permitData) > 0) {
                        $permitArray['Status'] = '1';
                        $permitId = $permitData['id'];
                        $this->updateRecord('permits_info', $permitArray, array('id'=>$permitId));
                    } else {
                        $permitId = $this->insertRecord('permits_info', $permitArray);
                    }


                    // $driversInfoList    = (array)$permit->DriverInfoList;
                    $drivers            = (isset($permit->DriverInfoList->DriverInfo))?$permit->DriverInfoList->DriverInfo:array();
                    $this->saveDriversInfo($permitId,$drivers);
                    //$vehicleInfoList    = (array)$permit->VehicleInfoList;
                    $vehicles           = (isset($permit->VehicleInfoList->VehicleInfo))?$permit->VehicleInfoList->VehicleInfo:array();
                    $this->saveVehiclesInfo($permitId,$vehicles,$startDate);
                }

                $returnResult = true;
            }
        }


        return $returnResult;
    }


    function saveDriversInfo($permitId,$drivers){

        foreach($drivers as $key=>$driver){
            $driverArray = array(
                "Driver"=>$this->security->xss_clean((string)$driver->Driver),
                "Nationality"=>$this->security->xss_clean((string)$driver->Nationality),
                "DrLicNo"=>$this->security->xss_clean((string)$driver->DrLicNo),
                "DrLicIssue"=>$this->resDateFormat((string)$driver->DrLicIssue),
                "DrLicExpiry"=>$this->resDateFormat((string)$driver->DrLicExpiry),
                "DrComment"=>$this->security->xss_clean((string)$driver->DrComment),
                "IsFirstAid"=>$this->security->xss_clean((string)$driver->IsFirstAid),
                "PermitId"=>$permitId
            );


            $driverData = $this->get_table_colums("permit_driver_info", "id",  "WHERE DrLicNo= ".$this->db->escape($this->security->xss_clean((string)$driver->DrLicNo))." AND  permitId =".$permitId."" , true);



            if (is_array($driverData) && count($driverData) > 0) {
                $driverArray['Status'] = '1';
                $this->updateRecord('permit_driver_info', $driverArray, array('id'=>$driverData['id']));
            } else {
                $this->insertRecord('permit_driver_info', $driverArray);
            }
        }
        return true;
    }

    function saveVehiclesInfo($permitId,$vehicles,$startDate){
        foreach($vehicles as $key=>$vehicle){
            $vehicleArray = array(
                "TradeMarkname"=> $this->security->xss_clean((string)$vehicle->TradeMarkname),
                "OwnerName"=> $this->security->xss_clean((string)$vehicle->OwnerName),
                "PlateNo"=> $this->security->xss_clean((string)$vehicle->PlateNo),
                "LicIssue"=> $startDate,
                "LicExpiry"=>$this->resDateFormat((string)$vehicle->LicExpiry),
                "VehComment"=> $this->security->xss_clean((string)$vehicle->VehComment),
                "ModelYear"=>$this->security->xss_clean((string)$vehicle->ModelYear),
                "PlaceofIssue"=> $this->security->xss_clean((string)$vehicle->PlaceofIssue),
                "VehicleType"=> $this->security->xss_clean((string)$vehicle->VehicleType),
                "PermitExpiry"=>$this->resDateFormat((string)$vehicle->PermitExpiry),
                "PermitId"=>$permitId
            );

            $vehicleData = $this->get_table_colums("permit_vehicle_info", "id", " WHERE PlateNo=N" . $this->db->escape($this->security->xss_clean((string)$vehicle->PlateNo)) . " AND permitId = ".$permitId ."", true);

            if (is_array($vehicleData) && count($vehicleData) > 0) {
                $vehicleArray['Status'] = '1';
                $this->updateRecord('permit_vehicle_info', $vehicleArray, array('id'=>$vehicleData['id']));
            } else {
                $this->insertRecord('permit_vehicle_info', $vehicleArray);
            }




        }
        return true;
    }

    function sendPermitRequest($request_parameters){


        $responseObj =  false;

        $header = array(
            "Content-type: text/xml; charset=utf-8",
            /*"Accept: text/xml",*/
            "Cache-Control: no-cache",
            "Pragma: no-cache",
            "SOAPAction: " . EPERMIT_SAFARI_ACTION_URL . "",
            "Content-length: " . strlen($request_parameters)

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
            CURLOPT_URL => EPERMIT_LOCATION_URL,

            CURLOPT_POSTFIELDS => $request_parameters,
            CURLOPT_HTTPHEADER => $header,
        );

        curl_setopt_array($soap_do, $options);
         $response = curl_exec($soap_do);
        curl_close($soap_do);



        if ($response && strpos($response, "<soap:Envelope") && strrpos($response, "</soap:Envelope>")) {

            $start = strpos($response, "<soap:Envelope");
            $end = strrpos($response, "</soap:Envelope>");
            $response_string = substr($response, $start, $end - $start + 16);
            $soap = simplexml_load_string($response_string);


            if($soap->children('soap', true)->Body->children()->GetSafariPermitsResponse->GetSafariPermitsResult) {
                $responseObj = $soap->children('soap', true)->Body->children()->GetSafariPermitsResponse->GetSafariPermitsResult;
            }
        }
        return $responseObj;
    }

    function sendCampPermitRequest($request_parameters){


        $responseObj =  false;
        $header = array(
            "Content-type: text/xml; charset=utf-8",
            /*"Accept: text/xml",*/
            "Cache-Control: no-cache",
            "Pragma: no-cache",
            "SOAPAction: " . EPERMIT_CAMPS_ACTION_URL . "",
            "Content-length: " . strlen($request_parameters)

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
            CURLOPT_URL => EPERMIT_LOCATION_URL,

            CURLOPT_POSTFIELDS => $request_parameters,
            CURLOPT_HTTPHEADER => $header,
        );

        curl_setopt_array($soap_do, $options);
          $response = curl_exec($soap_do);
        curl_close($soap_do);




        if ($response && strpos($response, "<soap:Envelope") && strrpos($response, "</soap:Envelope>")) {

            $start = strpos($response, "<soap:Envelope");
            $end = strrpos($response, "</soap:Envelope>");

            $response_string = substr($response, $start, $end - $start + 16);

            $soap = simplexml_load_string($response_string);


            if($soap->children('soap', true)->Body->children()->GetCampPermitsResponse->GetCampPermitsResult) {
                $responseObj = $soap->children('soap', true)->Body->children()->GetCampPermitsResponse->GetCampPermitsResult;
            }


        }
        return $responseObj;
    }

    /*................End of Safari Permits............*/

    public function downloadEpermitPDF($parameters)
    {
        $returnResult  = array();
        if(!isset($parameters["token"]) OR (isset($parameters["token"]) && $parameters["token"]==""))
        {
            $parameters["token"] =  $this->doEpermitAuthentication();
        }
         $filePath = DOWNLOAD_PDF_URL."?permitId=".urlencode($parameters["permitID"])."&token=".$parameters["token"]."&reportid=".$parameters["reportID"]."";



        $headers = array(
            'Content-type:application/pdf'
        );

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $filePath);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_0);
        curl_setopt($ch, CURLOPT_HEADER,0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $body = '{}';

        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($ch, CURLOPT_POSTFIELDS,$body);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $requestInfo = curl_getinfo($ch);
        curl_close($ch);

        if($requestInfo["size_download"] < 500 && strpos($response, "status")!== false && strpos($response, "message")!==false)
        {
            $errorResponse = json_decode($response, true);
            if(isset($errorResponse["status"]) && $errorResponse["status"] ==500)
            {
                $returnResult["status"] = "error";
            }
        }
        else
        {
            if( file_put_contents(FILE_SERVER_PATH.$parameters["permitID"].".pdf", $response))
            {
                $returnResult["status"] = "success";
                $returnResult["file_path"] =  $parameters["permitID"].".pdf";
            }
        }
        return $returnResult;
    }


    public function getHotelClassification()
    {
        $token = $this->doEpermitAuthentication();
        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ins="http://InspectionWebservices/">
           <soapenv:Header/>
           <soapenv:Body>
              <GetHotelClassification xmlns="http://InspectionWebservices/">
              <token>'.$token.'</token>
            </GetHotelClassification>
           </soapenv:Body>
        </soapenv:Envelope>';

        $data = $this->getHotelClassificationFromAccella($request);
        $added = 0;
        $updated = 0;

        if($data && isset($data->HotelClassification))
        {
            foreach ($data->HotelClassification as $value)
            {
                $BusinessLicense = (string)$value->BusinessLicense;
                $Classification = (string)$value->Classification;

                $companyData = $this->getSingleRecord("companies", "id", array("license_info"=>$BusinessLicense));
                if(is_array($companyData) && count($companyData) > 0)
                {
                    $filedArray = array("establishmentID"=>$companyData["id"], "classification"=>$Classification);
                    $classificationData = $this->getSingleRecord("hotel_classifications", "id", array("establishmentID"=>$companyData["id"]));
                    if(is_array($classificationData) && count($classificationData) >0)
                    {
                        $this->updateRecord("hotel_classifications", $filedArray, array("id"=>$classificationData["id"]));
                        $updated++;
                    }else{
                        $this->insertRecord("hotel_classifications", $filedArray);
                        $added++;
                    }

                }
            }

        }

        echo $added." records added<br>";
        echo $updated." records updated";

    }

    function getPermitToken()
    {
        return $this->doEpermitAuthentication();
    }
    private function getHotelClassificationFromAccella($request_parameters)
    {

        $responseObj =  false;

        $header = array(
            "Content-type: text/xml; charset=utf-8",
            /*"Accept: text/xml",*/
            "Cache-Control: no-cache",
            "Pragma: no-cache",
            "SOAPAction: " . CLASSIFICATION_ACTION_URL . "",
            "Content-length: " . strlen($request_parameters)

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
            CURLOPT_URL => EPERMIT_LOCATION_URL,

            CURLOPT_POSTFIELDS => $request_parameters,
            CURLOPT_HTTPHEADER => $header,
        );

        curl_setopt_array($soap_do, $options);
        $response = curl_exec($soap_do);
        curl_close($soap_do);



        if ($response && strpos($response, "<soap:Envelope") && strrpos($response, "</soap:Envelope>")) {
            $start = strpos($response, "<soap:Envelope");
            $end = strrpos($response, "</soap:Envelope>");
            $response_string = substr($response, $start, $end - $start + 16);
            $soap = simplexml_load_string($response_string);


            if($soap->children('soap', true)->Body->children()->GetHotelClassificationResponse->GetHotelClassificationResult) {
                $responseObj = $soap->children('soap', true)->Body->children()->GetHotelClassificationResponse->GetHotelClassificationResult;
            }

        }
        return $responseObj;



    }
    private  function getFilteredEpermitsFromAccella($request_parameters)
    {
		
	    $responseObj =  false;

         $header = array(
            "Content-type: text/xml; charset=utf-8",
            /*"Accept: text/xml",*/
            "Cache-Control: no-cache",
            "Pragma: no-cache",
            "SOAPAction: " . EPERMIT_ACTION_URL . "",
            "Content-length: " . strlen($request_parameters)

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
            CURLOPT_URL => EPERMIT_LOCATION_URL,

            CURLOPT_POSTFIELDS => $request_parameters,
            CURLOPT_HTTPHEADER => $header,
        );

        curl_setopt_array($soap_do, $options);
         $response = curl_exec($soap_do);
        curl_close($soap_do);

		
        if ($response && strpos($response, "<soap:Envelope") && strrpos($response, "</soap:Envelope>")) {
            $start = strpos($response, "<soap:Envelope");
            $end = strrpos($response, "</soap:Envelope>");
            $response_string = substr($response, $start, $end - $start + 16);
            $soap = simplexml_load_string($response_string);
            if($soap->children('soap', true)->Body->children()->GetPermitSearchResultResponse->GetPermitSearchResultResult) {
                $responseObj = $soap->children('soap', true)->Body->children()->GetPermitSearchResultResponse->GetPermitSearchResultResult;
            }

        }
        return $responseObj;

    }

    private function doEpermitAuthentication()
    {


        if(!defined('EPERMIT_AGENT') && !defined('EPERMIT_USERNAME') && !defined('EPERMIT_PASSWORD'))
        {
            $epermit_credentials = $this->get_table_colums("epermit_credential", "*", "", true);


            define('EPERMIT_AGENT', $this->decrypt($epermit_credentials["epermit_agent"]));
            define('EPERMIT_USERNAME', $this->decrypt($epermit_credentials["username"]));
            define('EPERMIT_PASSWORD', $this->decrypt($epermit_credentials["epermit_pass"]));

        /*
			define('EPERMIT_AGENT', "DTCM");
            define('EPERMIT_USERNAME', "IMS_USER");
            define('EPERMIT_PASSWORD', "123456");
            */
        }

	

        $token = "";
          $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ins="http://InspectionWebservices/">
               <soapenv:Header/>
               <soapenv:Body>
                  <ins:AuthenticateUser>
                     <ins:agency>'.EPERMIT_AGENT.'</ins:agency>
                     <ins:username>'.EPERMIT_USERNAME.'</ins:username>
                     <ins:password>'.EPERMIT_PASSWORD.'</ins:password>
                  </ins:AuthenticateUser>
               </soapenv:Body>
            </soapenv:Envelope>';



        $header = array(
            "Content-type: text/xml; charset=utf-8",
            /*"Accept: text/xml",*/
            "Cache-Control: no-cache",
            "Pragma: no-cache",
            "SOAPAction: " . EPERMIT_AUT_ACTION_URL . "",
            "Content-length: " . strlen($request)

        );

        $soap_do = curl_init();
        $options = array(
            CURLOPT_RETURNTRANSFER => true,
            //CURLOPT_HEADER         => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
			CURLOPT_CONNECTTIMEOUT =>10,

            CURLOPT_USERAGENT => 'Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)',
            //CURLOPT_VERBOSE        => true,
            CURLOPT_URL => EPERMIT_LOCATION_URL,

            CURLOPT_POSTFIELDS => $request,
            CURLOPT_HTTPHEADER => $header,
        );

        curl_setopt_array($soap_do, $options);
         $response = curl_exec($soap_do);
        curl_close($soap_do);



        if($response &&  strpos($response,"<soap:Envelope") &&  strrpos($response,"</soap:Envelope>"))
        {
            $start=strpos($response,"<soap:Envelope");
            $end=strrpos($response,"</soap:Envelope>");
            $response_string=substr($response,$start,$end-$start+16);


            $soap = simplexml_load_string($response_string);


            if(isset($soap->children('soap', true)->Body->children()->AuthenticateUserResponse->AuthenticateUserResult))
            {
                $result  =  $soap->children('soap', true)->Body->children()->AuthenticateUserResponse->AuthenticateUserResult;

                if((string)$result->Code ==0)
                {
                     $token = (string)$result->Result;
                }

            }


        }
		
		
		

        return $token;


    }


    function decrypt($passwordText)
    {
        return trim(mcrypt_decrypt(MCRYPT_RIJNDAEL_256, SALT, base64_decode($passwordText), MCRYPT_MODE_ECB, mcrypt_create_iv(mcrypt_get_iv_size(MCRYPT_RIJNDAEL_256, MCRYPT_MODE_ECB), MCRYPT_RAND)));
    }



    /**....Timeshare CR Module ........**/


    function searchTimeshareUnitPermits($parameters = array())
    {
        $responseData = array();

        $token = $this->doEpermitAuthentication();

        if(!$token)
            return false;


        $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ins="http://InspectionWebservices/">
   <soapenv:Header/>
   <soapenv:Body>
      <ins:GetTSInspectionUnitSearchResult>
         <ins:LicenseNumber>'.$parameters["licNumber"].'</ins:LicenseNumber>
         <ins:EstablishmentName>'.$parameters["CompanyName"].'</ins:EstablishmentName>
         <ins:UnitId>'.$parameters["PermitId"].'</ins:UnitId>
         <ins:token>'.$token.'</ins:token>
      </ins:GetTSInspectionUnitSearchResult>
   </soapenv:Body>
</soapenv:Envelope>';



        $data = $this->getFilteredTimesharePermits($request);

        if(isset($data->TSInspectionUnitInfo->Error))
        {
            return $responseData;
        }else{

            if($data && isset($data->TSInspectionUnitInfo))
            {
                foreach ($data->TSInspectionUnitInfo as $value)
                {
                    $tempArray = array("LicenseNumber"=>$this->security->xss_clean((string)$value->LicenseNumber) ,
                        "EstablishmentName"=>$this->security->xss_clean((string)$value->EstablishmentName) ,
                        "UnitId"=>$this->security->xss_clean((string)$value->UnitId),
                        "ContactPerson"=>$this->security->xss_clean((string)$value->ContactPerson),
                        "ContactEmail"=>$this->security->xss_clean((string)$value->ContactEmail),
                        "UnitLicenseNumber"=>(string)$value->UnitLicenseNumber,
                        "UnitType"=>(string)$value->UnitType,
                        "PropertyManagementPeriodInWeeks"=>$this->security->xss_clean((string)$value->PropertyManagementPeriodInWeeks),
                         "TitleDeedNumber"=>$this->security->xss_clean((string)$value->TitleDeedNumber),
                        "TitleDeedYear"=>$this->security->xss_clean((string)$value->TitleDeedYear),
                        "DewaAccountNumber"=>$this->security->xss_clean((string)$value->DewaAccountNumber),
                        "AreaName"=>$this->security->xss_clean((string)$value->AreaName),
                        "BuildingName"=>$this->security->xss_clean((string)$value->BuildingName),
                        "UniqueCode"=>$this->security->xss_clean((string)$value->UniqueCode),
                        "StreetName"=>$this->security->xss_clean((string)$value->StreetName),
                        "StreetNumber"=>$this->security->xss_clean((string)$value->StreetNumber),
                        "UnitNumber"=>$this->security->xss_clean((string)$value->UnitNumber),
                        "RentalIssueDate"=>$this->security->xss_clean((string)$value->RentalIssueDate),
                        "RentalExpiryDate"=>$this->security->xss_clean((string)$value->RentalExpiryDate),
                        "Floor"=>$this->security->xss_clean((string)$value->Floor),
                        "MakaniNumber"=>$this->security->xss_clean((string)$value->MakaniNumber),
                        "XCoordinate"=>$this->security->xss_clean((string)$value->XCoordinate),
                        "YCoordinate"=>$this->security->xss_clean((string)$value->YCoordinate),
                        "UnitOwnerName"=>$this->security->xss_clean((string)$value->UnitOwnerName),
                        "BuildingOwnerDeveloper"=>$this->security->xss_clean((string)$value->BuildingOwnerDeveloper),
                        "OwnerPhoneNumber"=>$this->security->xss_clean((string)$value->OwnerPhoneNumber),
                        "DesiredClassification"=>$this->security->xss_clean((string)$value->DesiredClassification),
                        "LandUsageType"=>$this->security->xss_clean((string)$value->LandUsageType),
                        "PlotNumber"=>$this->security->xss_clean((string)$value->PlotNumber),
                        "OwnershipType"=>$this->security->xss_clean((string)$value->OwnershipType),
                        "HotelOperatorName"=>$this->security->xss_clean((string)$value->HotelOperatorName),
                        "Inspected"=>$this->security->xss_clean((string)$value->Inspected),
                        "RenewalFeesPreviousYears"=>$this->security->xss_clean((string)$value->RenewalFeesPreviousYears),
                        "HasPreviousTimeShareContract"=>$this->security->xss_clean((string)$value->HasPreviousTimeShareContract),
                        "BusinessLicense"=>$this->security->xss_clean((string)$value->LicenseNumber) ,
                        "BusinessName"=>$this->security->xss_clean((string)$value->EstablishmentName) ,
                        "PermitNumber"=>$this->security->xss_clean((string)$value->UnitId),
                        "StartDate"=>"",
                        "SubVenue"=>"",
                        "Latitude"=>$this->security->xss_clean((string)$value->XCoordinate),
                        "Longitude"=>$this->security->xss_clean((string)$value->XCoordinate),
                        "Classification"=>(string)$value->UnitType,
                        "PermitCategory"=>"Timeshare",
                        "ReportID"=>(string)$value->ReportID,
                        "UniqueID"=>$this->security->xss_clean((string)$value->UnitId).(time()+ rand(1,1000))
                    );


                    $responseData[]=  $tempArray;
                }
            }

            return $responseData;
        }


    }


    private  function getFilteredTimesharePermits($request_parameters)
    {

        $responseObj =  false;

        $header = array(
            "Content-type: text/xml; charset=utf-8",
            /*"Accept: text/xml",*/
            "Cache-Control: no-cache",
            "Pragma: no-cache",
            "SOAPAction: " . TIMESHARE_ACTION_URL . "",
            "Content-length: " . strlen($request_parameters)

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
            CURLOPT_URL => EPERMIT_LOCATION_URL,

            CURLOPT_POSTFIELDS => $request_parameters,
            CURLOPT_HTTPHEADER => $header,
        );

        curl_setopt_array($soap_do, $options);
        $response = curl_exec($soap_do);
        curl_close($soap_do);

        if ($response && strpos($response, "<soap:Envelope") && strrpos($response, "</soap:Envelope>")) {
            $start = strpos($response, "<soap:Envelope");
            $end = strrpos($response, "</soap:Envelope>");
            $response_string = substr($response, $start, $end - $start + 16);
            $soap = simplexml_load_string($response_string);
            if($soap->children('soap', true)->Body->children()->GetTSInspectionUnitSearchResultResponse->GetTSInspectionUnitSearchResultResult) {
                $responseObj = $soap->children('soap', true)->Body->children()->GetTSInspectionUnitSearchResultResponse->GetTSInspectionUnitSearchResultResult;
            }

        }
        return $responseObj;

    }

    
    function UpdateHHClassificationUnit($parameters= array())
    {
        $result = array("code"=>"error", "message"=> "Something went wrong! try again");
        
        $status= $parameters ["status"];
        $inspectorName = $parameters["inspectorName"];
        $inspectorComments = $parameters["note"];
        $altID =  $parameters["altID"];
        $taskID =  $parameters["taskID"];
        $id = $parameters["id"];
        $inspectionDateTime = $parameters["inspectionDateTime"];
        
        $token = $this->doEpermitAuthentication();
        
        if($token!= false && $token!= "")
        {
            $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ins="http://InspectionWebservices/">
               <soapenv:Header/>
               <soapenv:Body>
                  <ins:ChangeUnit>
                     <ins:altID>'.$altID.'</ins:altID>
                     <ins:token>'.$token.'</ins:token>
                     <ins:status>'.$status.'</ins:status>
                     <ins:inspectorName>'.$inspectorName.'</ins:inspectorName>
                     <ins:InspectionDateTime>'.$inspectionDateTime.'</ins:InspectionDateTime>
                     <ins:Comments>'.$this->sanitizeString($inspectorComments).'</ins:Comments>
                  </ins:ChangeUnit>
               </soapenv:Body>
            </soapenv:Envelope>';
           
            $responseObj = $this->sendPermitRequestForUpdateClassificationUnit($request, $taskID);
            
            if(isset($responseObj))
            {
                $code = (string)$responseObj->Code;
                $message = (string)$responseObj->Message;
                
                $this->updateRecord("hh_classification", array("code"=>$code,  "message"=>$message), array("id"=>$id));
                $result["code"] = $code;
                $result["message"] =  $message;
            }
        }
        
        return  $result;
    }
    
    function sendPermitRequestForUpdateClassificationUnit($request_parameters, $taskID)
    {
        
        //  $requestResponse = $request_parameters;
        $responseObj =  false;
        
        $header = array(
            "Content-type: text/xml; charset=utf-8",
            /*"Accept: text/xml",*/
            "Cache-Control: no-cache",
            "Pragma: no-cache",
            "SOAPAction: http://InspectionWebservices/ChangeUnit" ,
            "Content-length: " . strlen($request_parameters)
            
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
            CURLOPT_URL => EPERMIT_LOCATION_URL,
            
            CURLOPT_POSTFIELDS => $request_parameters,
            CURLOPT_HTTPHEADER => $header,
        );
        
        curl_setopt_array($soap_do, $options);
        $response = curl_exec($soap_do);
        curl_close($soap_do);
        
        
        $requestResponse =  "Request : ".$request_parameters." Response : ". $response;
        
        
        
        $file_name = time()."_".$taskID."_unitClassification.txt";
        $file = fopen(FILE_SERVER_PATH . $file_name, "w");
        fwrite($file, $requestResponse);
        fclose($file);
        
        //$this->insertRecord("push_ins_to_vms_log", array("request"=>$request_parameters, "response"=>$response, "type"=>"timeshare"));
        
        
        if ($response && strpos($response, "<soap:Envelope") && strrpos($response, "</soap:Envelope>")) {
            
            $start = strpos($response, "<soap:Envelope");
            $end = strrpos($response, "</soap:Envelope>");
            $response_string = substr($response, $start, $end - $start + 16);
            $soap = simplexml_load_string($response_string);
            
            if($soap->children('soap', true)->Body->children()->ChangeUnitResponse->ChangeUnitResult) {
                $responseObj = $soap->children('soap', true)->Body->children()->ChangeUnitResponse->ChangeUnitResult;
            }
            
            
        }
        return $responseObj;
    }
    
    
    function HHChangeOperatorReg($parameters= array())
    {
        
        $result = array("code"=>"error", "message"=> "Something went wrong! try again");
        
        $status= $parameters ["status"];
        $inspectorName = trim($parameters["inspectorName"]);
        $inspectorComments = trim($parameters["note"]);
        
        $altID =  $parameters["altID"];
        $taskID =  $parameters["taskID"];
        $id = $parameters["id"];
        $inspectionDateTime =  $parameters["inspectionDateTime"];
        
        $token = $this->doEpermitAuthentication();
        
        if($token!= false && $token!= "")
        {
            
            $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ins="http://InspectionWebservices/">
               <soapenv:Header/>
               <soapenv:Body>
                  <ins:ChangeOperatorReg>
                     <ins:altID>'.$altID.'</ins:altID>
                     <ins:token>'.$token.'</ins:token>
                     <ins:status>'.$status.'</ins:status>
                     <ins:inspectorName>'.$inspectorName.'</ins:inspectorName>
                     <ins:InspectionDateTime>'.$inspectionDateTime.'</ins:InspectionDateTime>
                     <ins:Comments>'.$this->sanitizeString($inspectorComments).'</ins:Comments>
                         
                  </ins:ChangeOperatorReg>
               </soapenv:Body>
            </soapenv:Envelope>';
            
            $responseObj = $this->sendPermitRequestForChangeOperatorRegistration($request, $taskID);
            
            
            if(isset($responseObj->Code))
            {
                
                $code = (string)$responseObj->Code;
                $message = (string)$responseObj->Message;
                
                $result["code"] =$code;
                $result["message"] =  $message;
                
                $this->updateRecord("hh_operator_registration", array("code"=>$code,  "message"=>$message), array("id"=>$id));
                
            }
            else
            {
                
                $result["code"] ="401";
                $result["message"] =  "No response from Hh E-permit";
                
                $this->updateRecord("hh_operator_registration", array("code"=>"401",  "message"=> "No response from Hh E-permit"), array("id"=>$id));
            }
        }
        else
        {
            $result["code"] = "403";
            $result["message"] =  "Authentication Failed";
            $this->updateRecord("hh_operator_registration", array("code"=>"False",  "message"=>"Authentication Failed"), array("id"=>$id));
        }
        return  $result;
    }
    
    
    
    
    function sendPermitRequestForChangeOperatorRegistration($request_parameters, $taskID){
        
        // $requestResponse = $request_parameters;
        $responseObj =  false;
        
        $header = array(
            "Content-type: text/xml; charset=utf-8",
            /*"Accept: text/xml",*/
            "Cache-Control: no-cache",
            "Pragma: no-cache",
            "SOAPAction: http://InspectionWebservices/ChangeOperatorReg" ,
            "Content-length: " . strlen($request_parameters)
            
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
            CURLOPT_URL => EPERMIT_LOCATION_URL,
            
            CURLOPT_POSTFIELDS => $request_parameters,
            CURLOPT_HTTPHEADER => $header,
        );
        
        curl_setopt_array($soap_do, $options);
        $response = curl_exec($soap_do);
        curl_close($soap_do);
        
        
        $requestResponse =  "Request : ".$request_parameters." Response : ". $response;
        
        
        
        $file_name = time()."_".$taskID."_operatorRegistration.txt";
        $file = fopen(FILE_SERVER_PATH . $file_name, "w");
        fwrite($file, $requestResponse);
        fclose($file);
        
        //$this->insertRecord("push_ins_to_vms_log", array("request"=>$request_parameters, "response"=>$response, "type"=>"timeshare"));
        
        
        if ($response && strpos($response, "<soap:Envelope") && strrpos($response, "</soap:Envelope>")) {
            
            $start = strpos($response, "<soap:Envelope");
            $end = strrpos($response, "</soap:Envelope>");
            $response_string = substr($response, $start, $end - $start + 16);
            $soap = simplexml_load_string($response_string);
            
            if($soap->children('soap', true)->Body->children()->ChangeOperatorRegResponse->ChangeOperatorRegResult) {
                $responseObj = $soap->children('soap', true)->Body->children()->ChangeOperatorRegResponse->ChangeOperatorRegResult;
            }
            
            
        }
        return $responseObj;
    }
    
    
    
    
    function updateSubvenueVerification($requestId)
    {
        $newCode  =  "";
        $newMessage  = "";
        $amendCode = "";
        $amendMessage = "";
        $flag = false;
        
        $result = array("code"=>false, "message"=>"There is something wrong! please try again.");
        
        /*   $subVenueQuery = " select svt.* ,svl.subvenueId , svl.hos_note as 'hos_note', svl.request_type, svl.is_posted
         from subvenue_verification_task svt , subvenue_list svl , subvenues_ins_requests svr
         where svt.subvenue_id =  svl.id
         and svl.subvenueRequestId =  svr.id
         and svr.id =  ".$requestId." AND svl.is_posted = 'no'  order by svl.subvenueId asc"; */
        
        
        $subVenueQuery = "SELECT svt.*,
       svl.subvenueId,
       svl.hos_note AS 'hos_note',
       svl.request_type,
	   svl.inspectionStatus [subVenueStatus],
       svl.is_posted
            FROM subvenue_verification_task svt
            JOIN (
                SELECT subvenue_id, MAX(submit_time) AS latest_submit_time
                FROM subvenue_verification_task
                GROUP BY subvenue_id
            ) AS latest ON svt.subvenue_id = latest.subvenue_id
                        AND svt.submit_time = latest.latest_submit_time
            JOIN subvenue_list svl ON svt.subvenue_id = svl.id
            JOIN subvenues_ins_requests svr ON svl.subvenueRequestId = svr.id
            WHERE svr.id = ".$requestId."
              AND svl.is_posted = 'no'
			 AND svl.inspectionStatus in ('Not Compliant', 'Compliant')
            ORDER BY svl.subvenueId ASC";
        
        
        $subvenueTaskData     =  $this->runQuery( $subVenueQuery);
        
        if(isset($subvenueTaskData) && is_array($subvenueTaskData) && count($subvenueTaskData) > 0)
        {
            
            
            
            $venueData =    $this->get_table_colums("subvenues_ins_requests", "id, venueLicenseNumber , amendmentRecordId" , " WHERE id = ".$requestId."", true);
            $token =  $this->doEpermitAuthentication();
            
            
            if($token!= false && $token!= "" && isset($venueData["id"]) && $venueData["id"]!= "")
            {
                $VenueLicenseNumber = $venueData["venueLicenseNumber"];
                
                $subvenueContentNew = '';
                $subvenueContentAmend = '';
                foreach ($subvenueTaskData as $value)
                {
                    
                    
                    $inspectorName = "";
                    $taskIns  =  $this->get_table_colums("task_inspectors", " top 1 taskID, inspectorID " , " WHERE taskID = ".$value["task_id"]."", true);
                    if(isset($taskIns["inspectorID"]) && $taskIns["inspectorID"]!= "")
                    {
                        $inspectorData  =  $this->get_table_colums("inspectors", "id, first_name" , " WHERE id = ".$taskIns["inspectorID"]."", true);
                        
                        if(isset($inspectorData["first_name"]) && $inspectorData["first_name"]!= "")
                        {
                            $inspectorName = $inspectorData["first_name"];
                        }
                    }
                    
                    $taskData   =  $this->get_table_colums("tasks", " id, completed_date " , " WHERE id = ".$value["task_id"]."", true);
                    
                    $inspectionDateTime = "";
                    if(isset($taskData["completed_date"]) && $taskData["completed_date"]!= "")
                    {
                        $inspectionDateTime =  date('H:i:s d/m/Y', strtotime($taskData["completed_date"]));
                    }
                    
                    
                    
                    $note = $value["note"];//($value["hos_note"]!= "")? $value["hos_note"]: $value["note"];
                    $status =  $value["status"];//($value["hos_status"]!= "")? $value["hos_status"]: $value["status"];
                    
                    if($value["request_type"] =="new")
                    {
                        $subvenueContentNew.=' <ins:Subvenue>
                                            <ins:SubvenueId>'.$value["subvenueId"].'</ins:SubvenueId>
                                            <ins:SubvenueStatus>'.$status.'</ins:SubvenueStatus>
                                            <ins:SubvenueComment>'.$this->sanitizeString($note).'</ins:SubvenueComment>
                                            <ins:InspectorName>'.$inspectorName.'</ins:InspectorName>
                                            <ins:InspectionDateTime>'.$inspectionDateTime.'</ins:InspectionDateTime>
                                        </ins:Subvenue>';
                        
                    }else{
                        
                        $subvenueContentAmend.=' <ins:Subvenue>
                                            <ins:SubvenueId>'.$value["subvenueId"].'</ins:SubvenueId>
                                            <ins:SubvenueStatus>'.$status.'</ins:SubvenueStatus>
                                            <ins:SubvenueComment>'.$this->sanitizeString($note).'</ins:SubvenueComment>
                                            <ins:InspectorName>'.$inspectorName.'</ins:InspectorName>
                                            <ins:InspectionDateTime>'.$inspectionDateTime.'</ins:InspectionDateTime>
                                        </ins:Subvenue>';
                    }
                    
                }
                
                
                
                if($subvenueContentNew!="")
                {
                    
                    
                    
                    $request = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ins="http://InspectionWebservices/">
                        <soapenv:Header/>
                        <soapenv:Body>
                            <ins:UpdateSubvenuesInspection>
                                <ins:subvenuesInspectionRequest>
                                    <ins:Token>'.$token.'</ins:Token>
                                    <ins:VenueLicenseNumber>'.$VenueLicenseNumber.'</ins:VenueLicenseNumber>
                                    <ins:SubvenueList>'.$subvenueContentNew.'</ins:SubvenueList>
                                </ins:subvenuesInspectionRequest>
                            </ins:UpdateSubvenuesInspection>
                        </soapenv:Body>
                    </soapenv:Envelope>';
                    
                    
                    $responseObj = $this->sendSubvenueVerificationUpdateRequest($request, $requestId, "new", $VenueLicenseNumber);
                    if(isset($responseObj))
                    {
                        $newCode =  (string)$responseObj->success;
                        $newMessage = (string)$responseObj->error;
                        
                        if($newCode=="true")
                        {
                            $this->updateRecord("subvenue_list", array("is_posted"=>"yes"), array("subvenueRequestId"=>$requestId, "request_type"=>"new"));
                        }
                        
                        
                        
                        // $this->updateRecord("subvenues_ins_requests", array("eprmit_status"=>$code,  "epermit_error"=>$message), array("id"=>$requestId));
                    }
                    
                }
                
                if($subvenueContentAmend!= "" && isset($venueData["amendmentRecordId"]) && $venueData["amendmentRecordId"]!= "" )
                {
                    $amendmentRecordId = $venueData["amendmentRecordId"];
                    
                    $amendRequest = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/" xmlns:ins="http://InspectionWebservices/">
                        <soapenv:Header/>
                        <soapenv:Body>
                            <ins:UpdateSubvenuesInspection>
                                <ins:subvenuesInspectionRequest>
                                    <ins:Token>'.$token.'</ins:Token>
                                    <ins:VenueLicenseNumber>'.$amendmentRecordId.'</ins:VenueLicenseNumber>
                                    <ins:SubvenueList>'.$subvenueContentAmend.'</ins:SubvenueList>
                                </ins:subvenuesInspectionRequest>
                            </ins:UpdateSubvenuesInspection>
                        </soapenv:Body>
                    </soapenv:Envelope>';
                    
                    $responseObj = $this->sendSubvenueVerificationUpdateRequest($amendRequest, $requestId, "amend", $VenueLicenseNumber);
                    
                    if(isset($responseObj))
                    {
                        $amendCode =  (string)$responseObj->success;
                        $amendMessage = (string)$responseObj->error;
                        
                        if($amendCode=="true")
                        {
                            $this->updateRecord("subvenue_list", array("is_posted"=>"yes"), array("subvenueRequestId"=>$requestId, "request_type"=>"amend"));
                        }
                        
                        // $this->updateRecord("subvenues_ins_requests", array("eprmit_status"=>$code,  "epermit_error"=>$message), array("id"=>$requestId));
                    }
                    
                    
                }
                
                if($newCode!= "" && $newCode== "true")
                {
                    $flag = true;
                }else if($newCode!= "" && $newCode== "false")
                {
                    $flag = false;
                }
                
                if($amendCode!= "" && $amendCode== "true")
                {
                    $flag = true;
                }else if($amendCode!= "" && $amendCode== "false"){
                    $flag = false;
                }
                
                
                
                if($flag == true)
                {
                    $result["code"]  =  "true";
                    $result["message"]  =  "Subvenue details posted succssfully";
                    $this->updateRecord("subvenues_ins_requests", array("eprmit_status"=>"true",  "epermit_error"=>"Subvenue details posted succssfully"), array("id"=>$requestId));
                    
                }else {
                    
                    if($newCode== "false")
                    {
                        $result["code"]  =  $newCode;
                        $result["message"]  = $newMessage;
                    }
                    else {
                        $result["code"]  =  $amendCode;
                        $result["message"]  = $amendMessage;
                    }
                    
                    $this->updateRecord("subvenues_ins_requests", array("eprmit_status"=>$result["code"],  "epermit_error"=> $result["message"]), array("id"=>$requestId));
                    
                    
                    
                }
                
            }
            else 
            {
                
                $result["code"]  =  "false";
                $result["message"]  = "Authentication failed";
                
                $this->updateRecord("subvenues_ins_requests", array("eprmit_status"=>"false",  "epermit_error"=>"Authentication failed"), array("id"=>$requestId));
                
            }
            
        }
        
        return $result;
        
    }
    
    
    function sendSubvenueVerificationUpdateRequest($request_parameters, $requestId, $ype, $VenueLicenseNumber){
        
        // $requestResponse = $request_parameters;
        $responseObj =  false;
        
        $header = array(
            "Content-type: text/xml; charset=utf-8",
            /*"Accept: text/xml",*/
            "Cache-Control: no-cache",
            "Pragma: no-cache",
            "SOAPAction: http://InspectionWebservices/UpdateSubvenuesInspection" ,
            "Content-length: " . strlen($request_parameters)
            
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
            CURLOPT_URL => EPERMIT_LOCATION_URL,
            
            CURLOPT_POSTFIELDS => $request_parameters,
            CURLOPT_HTTPHEADER => $header,
        );
        
        curl_setopt_array($soap_do, $options);
        $response = curl_exec($soap_do);
        curl_close($soap_do);
        
        
        $requestResponse =  "Request : ".$request_parameters." Response : ". $response;
        
        
        
        $file_name = $VenueLicenseNumber."_".time()."_".$ype."_".$requestId."_subvenueVerification.txt";
        $file = fopen(FILE_SERVER_PATH . $file_name, "w");
        fwrite($file, $requestResponse);
        fclose($file);
        
        //$this->insertRecord("push_ins_to_vms_log", array("request"=>$request_parameters, "response"=>$response, "type"=>"subvenueVerification"));
        
        
        if ($response && strpos($response, "<soap:Envelope") && strrpos($response, "</soap:Envelope>")) {
            
            $start = strpos($response, "<soap:Envelope");
            $end = strrpos($response, "</soap:Envelope>");
            $response_string = substr($response, $start, $end - $start + 16);
            $soap = simplexml_load_string($response_string);
            
            if($soap->children('soap', true)->Body->children()->UpdateSubvenuesInspectionResponse->UpdateSubvenuesInspectionResult) {
                $responseObj = $soap->children('soap', true)->Body->children()->UpdateSubvenuesInspectionResponse->UpdateSubvenuesInspectionResult;
            }
            
            
        }
        return $responseObj;
    }
    
    
    function sanitizeString($input) {
        // Remove \r\n only from the beginning and end of the string
        $input = preg_replace("/^\r\n|\r\n$/", "", $input);
        
        // Optionally trim extra spaces or newlines
        // $sanitized = trim(htmlspecialchars($input));
        // $sanitized = htmlentities(trim($input), ENT_QUOTES, 'UTF-8');
        $sanitized = trim($input);
        
        $sanitizedAltra  = str_replace(['\\', '/'], '', $sanitized);
        
        return $sanitizedAltra;
    }
    
    
    
    
    
    
    


}
?>