<?php
class Dta_model extends Sql_model
{
	function __construct()
	{
		parent::__construct();
	}
	
	
	function getGuestRequestByPermit($PermitNumber)
	{
	    
	    $result = array();
	    $error = "";
	     $bearerToken = $this->getDTAAuthenticationToken();
	    
		
	    if($bearerToken!="")
	    {
	        $url = DTA_API_BASE_URL.'Guest/GuestRequestByPermit';
	        
	        // Parameters
	        $params = array(
	            'ClientUID' => DTA_CLIENT_ID,
	            'CorrelationUID' => DTA_CLIENT_ID,
	            'PermitNumber' => $PermitNumber
	        );
	        
	        // Build query string
	        $queryString = http_build_query($params);
	        
	        // Append query string to URL
	         $url .= '?' . $queryString;
	       
	        
	        // Initialize curl
	        $curl = curl_init();
	        
	        // Set curl options
	        curl_setopt_array($curl, array(
	            CURLOPT_URL => $url,
	            CURLOPT_RETURNTRANSFER => true,
	            CURLOPT_ENCODING => '',
	            CURLOPT_MAXREDIRS => 10,
	            CURLOPT_SSL_VERIFYHOST => false,
	            CURLOPT_SSL_VERIFYPEER => false,
	            CURLOPT_TIMEOUT => 0,
	            CURLOPT_FOLLOWLOCATION => true,
	            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	            CURLOPT_CUSTOMREQUEST => 'GET',
	            CURLOPT_HTTPHEADER => array(
	                'Authorization: Bearer ' . $bearerToken
	            ),
	        ));
	        
	        // Execute curl request
	         $response = curl_exec($curl);
	      

		   if (curl_errno($curl)) {
	            $error =  'Error: ' . curl_error($curl);
	        }
	        
	        // Close curl
	        curl_close($curl);
	        
	        // Output response
	        $responseArray = json_decode($response, true);
	        
	        if(isset($responseArray["guests"]) && is_array($responseArray["guests"]) && count($responseArray["guests"]) > 0)
	        {
	            $result = $responseArray["guests"];
	        }
	    }
	    
	
	    return $result;
	}
	
	
	function searchHolidayHomeUnitPermits($parameters)
	{
	   
	    $result = array();
	    $error = "";
	    $bearerToken = $this->getDTAAuthenticationToken();
	    
	    
	    if($bearerToken!="")
	    {
	        $url = DTA_API_BASE_URL.'/Unit/SearchPermit';
	        
	        // Parameters
	        $params = array(
	            'ClientUID' => DTA_CLIENT_ID,
	            'MessageUID' => "",
	            'CorrelationUID' => DTA_CLIENT_ID,
	            'Timestamp' => date("c"),
	            'LicNumber' =>$parameters["licNumber"],
	            'CompanyName' => $parameters["CompanyName"],
	            'PermitId' => $parameters["PermitId"],
	            'IssueDate' => $parameters["Issuedate"],
	            'ExpiryDate' => $parameters["Expirydate"],
	            'PermitType' => $parameters["PermitType"],
	            'IncludeExpired' =>($parameters["IncludeExpired"]== 'Yes')? true: false,
	            
	        );
	        
	        
	        // Headers
	        $headers = [
	            "Content-Type: application/json",
	            "client_id: your_client_id",
	            "client_secret: your_client_secret",
	            "Authorization: Bearer ".$bearerToken
	        ];
	        
	        // Initialize cURL
	        $ch = curl_init($url);
	        
	        // Configure cURL options
	        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	        curl_setopt($ch, CURLOPT_ENCODING, '');
	        curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
	        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
	        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	        curl_setopt($ch, CURLOPT_TIMEOUT, 0);
	        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
	        curl_setopt($ch, CURLOPT_POST, true);
	        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
	        
	        // Execute cURL request
	         $response = curl_exec($ch);
	       
	       if (curl_errno($ch)) {
	            $error =  'Error: ' . curl_error($ch);
	        }
	        
	        curl_close($ch);
	        
	        // Output response
	        $responseArray = json_decode($response, true);
	        
	        
	        
	        if(isset($responseArray["permitInfos"]) && is_array($responseArray["permitInfos"]) && count($responseArray["permitInfos"]) > 0)
	        {
	            $permitList  = $responseArray["permitInfos"];
	            if(is_array($permitList) && count($permitList) > 0)
	            {
	                foreach ($permitList as $permit)
	                {
	                    
	                    $LatLong = $permit["xyCoordinates"];
	                    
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
	                    
	                    $tempArray = array("BusinessLicense"=>$permit["businessLicense"] ,
	                        "BusinessName"=>$permit["businessName"],
	                        "PermitCategory"=>$permit["permitCategory"],
	                        "PermitNumber"=>$permit["permitNumber"],
	                        "ReportID"=>"" ,
	                        "StartDate"=>date("Y-m-d", strtotime($permit["startDate"])),
	                        "EndDate"=>date("Y-m-d", strtotime($permit["endDate"])),
	                        "SubVenue"=>"",
	                        "Latitude"=>$latitude,
	                        "Longitude"=>$longitude,
	                        "Classification"=>$permit["classification"],
	                        "UnitType"=>$permit["unitType"]
	                        
	                    );
	                    $result[]=  $tempArray;
	                    
	                }
	            }
	        }
	        
	        
	       
	        
	      
	    }
	    
	    
	    return $result;
	}
	
	
	
	function downloadPermitByPermitNumber($parameters)
	{
	    
	  
	    $result = array("status"=>"error");
	    $bearerToken = $this->getDTAAuthenticationToken();
	  
	    
	    if($bearerToken!="")
	    {
	        $url = DTA_API_BASE_URL.'/Unit/GetPermitReport';
	        
	        // Parameters
	        $params = array(
	            'ClientUID' => DTA_CLIENT_ID,
	            'MessageUID' => "",
	            'CorrelationUID' => DTA_CLIENT_ID,
	            'Timestamp' => date("c"),
	            'UnitNumber' => $parameters["PermitId"],
	           
	            
	        );
	        
	        
	        
	        // Headers
	        $headers = [
	            "Content-Type: application/json",
	            "client_id: your_client_id",
	            "client_secret: your_client_secret",
	            "Authorization: Bearer ".$bearerToken
	        ];
	        
	     
	        // Initialize cURL
	        $ch = curl_init($url);
	        
	        // Configure cURL options
	        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	        curl_setopt($ch, CURLOPT_ENCODING, '');
	        curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
	        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
	        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	        curl_setopt($ch, CURLOPT_TIMEOUT, 0);
	        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
	        curl_setopt($ch, CURLOPT_POST, true);
	        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
	        
	        // Execute cURL request
	         $response = curl_exec($ch);
	        
	        if (curl_errno($ch)) {
	            $result["error_description"] =  'Error: ' . curl_error($ch);
	        }
	        
	        curl_close($ch);
	        
	        // Output response
	        $responseArray = json_decode($response, true);
	        
	        
	        
	        if(isset($responseArray["pdfBase64"]) &&  $responseArray["pdfBase64"]!= "")
	        {
	            
	           $filepath =  FILE_SERVER_PATH.$parameters["PermitId"].".pdf" ;
	           $status = $this->base64ToPdf($responseArray["pdfBase64"], $filepath);
	           if($status== "success")
	           {
	               $result["file_path"] = $parameters["PermitId"].".pdf";
	               $result["status"] = "success";
	           }
	            
	        }
	    }
	    
	    
	    return $result;
	}
	
	private function base64ToPdf($base64String, $outputFilePath) {
	    $status = "success";
	    // Decode the Base64 string
	    $decodedData = base64_decode($base64String);
	    
	    // Check if decoding was successful
	    if ($decodedData === false) {
	        throw new Exception("Invalid Base64 string");
	    }
	    
	    // Attempt to save the decoded data to the specified file path
	    if (file_put_contents($outputFilePath, $decodedData) === false) {
	        $status =  "error";
	    }
	    
	    return $status;
	}
	
	
	function GetUnitInfoByPermitNumber($parameters)
	{
	    
	    
	    $responseData = array(); 
	    
	    $bearerToken = $this->getDTAAuthenticationToken();
	    
	    
	    if($bearerToken!="")
	    {
	        $url = DTA_API_BASE_URL.'/Unit/GetUnitInfoByPermitNumber';
	        
	        // Parameters
	        $params = array(
	            'ClientUID' => DTA_CLIENT_ID,
	            'MessageUID' => "",
	            'CorrelationUID' => DTA_CLIENT_ID,
	            'Timestamp' => date("c"),
	            'PermitNumber' => $parameters["unitNumber"],
	            
	            
	        );
	        
	        
	        
	        // Headers
	        $headers = [
	            "Content-Type: application/json",
	            "client_id: your_client_id",
	            "client_secret: your_client_secret",
	            "Authorization: Bearer ".$bearerToken
	        ];
	        
	        
	        // Initialize cURL
	        $ch = curl_init($url);
	        
	        // Configure cURL options
	        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
	        curl_setopt($ch, CURLOPT_ENCODING, '');
	        curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
	        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
	        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
	        curl_setopt($ch, CURLOPT_TIMEOUT, 0);
	        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
	        curl_setopt($ch, CURLOPT_POST, true);
	        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
	        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
	        
	        // Execute cURL request
	        $response = curl_exec($ch);
	        
	        if (curl_errno($ch)) {
	            $result["error_description"] =  'Error: ' . curl_error($ch);
	        }
	        
	        curl_close($ch);
	        
	        // Output response
	        $responseArray = json_decode($response, true);
	        
	        
	        
	        if(isset($responseArray["unitPermitNumber"]) &&  $responseArray["unitPermitNumber"]!= "" && $responseArray["unitPermitNumber"]!= null)
	        {
	            
	            
	            
	            $responseData["UnitPermitNumber"]   =   $responseArray["unitPermitNumber"];
	            $responseData["UnitUniqueCode"]   =   $responseArray["unitUniqueCode"];
	            $responseData["OperatorName"]   =   $responseArray["operatorName"];
	            $responseData["OperatorLicenseNumber"]   =  $responseArray["operatorLicenseNumber"];
	            $responseData["OperatorLicenseExpiryDate"]   =   $responseArray["operatorLicenseExpiryDate"];
	            $responseData["OperatorLocation"]   =  $responseArray["operatorLocation"];
	            $responseData["OperatorContact"]   =   $responseArray["operatorContactDetails"];
	            $responseData["UnitArea"]   =   $responseArray["unitArea"];
	            $responseData["UnitType"]   =   $responseArray["unitType"];
	            $responseData["UnitBuildingName"]   =   $responseArray["unitBuildingName"];
	            $responseData["UnitBedrooms"]   =   $responseArray["unitBedrooms"];
	            $responseData["UnitStreetName"]   =   $responseArray["unitStreetName"];
	            $responseData["UnitNumber"]   =  $responseArray["unitNumber"];
	            $responseData["UnitStreetNumber"]   =   $responseArray["unitStreetNumber"];
	            $responseData["UnitDewaNumber"]   =  $responseArray["unitDewaNumber"];
	            $responseData["UnitLongitude"]   =  $responseArray["unitLongitude"];
	            $responseData["UnitLatitude"]   =   $responseArray["unitLatitude"];
	            $responseData["UnitLeaseStartDate"]   =  $responseArray["unitLeaseStartDate"];
	            $responseData["UnitLeaseExpiryDate"]   =  $responseArray["unitLeaseExpiryDate"];
	            $responseData["UnitPlotNumber"]   =  $responseArray["unitPlotNumber"];
	            $responseData["UnitCategory"]   =  $responseArray["unitCategory"];
	            $responseData["UnitFloorNumber"]   =  $responseArray["unitFloorNumber"];
	            $responseData["PermitDate"]   =   $responseArray["permitDate"];
	            $responseData["PermitNumber"]   =   $responseArray["permitNumber"];
	            $responseData["PermitCompanyName"]   =  $responseArray["permitCompanyName"];
	            $responseData["PermitArea"]   =  $responseArray["permitArea"];
	            $responseData["PermitTradeName"]   =   $responseArray["permitTradeName"];
	            $responseData["PermitLicenseNumber"]   =   $responseArray["permitLicenseNumber"];
	            $responseData["PermitBuildingName"]   =   $responseArray["permitBuildingName"];
	            $responseData["PermitBuildingNumber"]   =  $responseArray["permitBuildingNumber"];
	            $responseData["PermitFloorNumber"]   =  $responseArray["permitFloorNumber"];
	            $responseData["PermitStreetName"]   =  $responseArray["permitStreetName"];
	            $responseData["PermitStreetNumber"]   =   $responseArray["permitStreetNumber"];
	            $responseData["UnitClassification"]   =  $responseArray["unitClassification"];
	            $responseData["PermitCategory"]   =  $responseArray["permitCategory"];
	            $responseData["PermitStartDate"]   =  $responseArray["permitStartDate"];
	            $responseData["PermitEndDate"]   =  $responseArray["permitEndDate"];
	            $responseData["PermitEndDate"]   =  $responseArray["permitEndDate"];
	            $responseData["permitXYCoordinates"]   =  $responseArray["permitXYCoordinates"];
	            $responseData["permitXYCoordinates"]   =  $responseArray["permitXYCoordinates"];
	            
	            $manager = array();
	            $guests = array();
	            
	            if(isset($responseArray["managers"]) && is_array($responseArray["managers"]) && count($responseArray["managers"]) >0)
	            {
	                
	                foreach ($responseArray["managers"] as $value)
	                {
	                    
	                    $manager[] =  array("ManagerName"=>$value["managerName"],
	                        "ManagerPassport"=>$value["managerPassport"],
	                        "ManagerPhone1"=>$value["managerPhone1"],
	                        "ManagerPhone2"=>$value["managerPhone2"],
	                        "ManagerFax"=>$value["managerFax"],
	                        "ManagerEmail"=>$value["managerEmail"]);
	                    
	                    
	                }
	                
	            }
	            
	            if(isset($responseArray["guests"]) && is_array($responseArray["guests"]) && count($responseArray["guests"]) >0)
	            {
	                
	                foreach ($responseArray["guests"] as $guest)
	                {
	                    
	                    $guests[] =  array("GuestFirstName"=>$guest["guestFirstName"],
	                        "GuestLastName"=>$guest["guestLastName"],
	                        "GuestNationality"=>$guest["guestNationality"],
	                        "GuestType"=>$guest["guestType"],
	                        "GuestFax"=>$guest["guestFax"],
	                        "GuestMobile"=>$guest["guestMobile"],
	                        "GuestEmail"=>$guest["guestEmail"]
	                    );
	                    
	                    
	                }
	                
	            }
	            
	            
	            $responseData["Managers"]   =   $manager;
	            $responseData["Guests"]   =   $guests;
	            
	            
	        }
	    }
	    
	    
	    return $responseData;
	}
	
	
	
	
	private function getDTAAuthenticationToken()
	{
	    $token = "";
	    $error = "";
	    $url = DTA_SSO_AUTHTOKEN_URL; //'https://ssoqa.dtcmdomain.com/connect/token';
	    
	    // Client credentials
	    $client_id = DTA_CLIENT_ID;
	    $client_secret = DTA_CLIENT_SECRET;
	    
	    // Request parameters
	    $params = array(
	        'client_id' => $client_id,
	        'client_secret' => $client_secret,
	        'grant_type' => 'client_credentials'
	    );
	    
	    // Initialize curl
	    $curl = curl_init();
	    
	    // Set curl options
	    curl_setopt_array($curl, array(
	        CURLOPT_URL => $url,
	        CURLOPT_RETURNTRANSFER => true,
	        CURLOPT_ENCODING => '',
	        CURLOPT_MAXREDIRS => 10,
	        CURLOPT_SSL_VERIFYHOST => false,
	        CURLOPT_SSL_VERIFYPEER => false,
	        CURLOPT_TIMEOUT => 0,
	        CURLOPT_FOLLOWLOCATION => true,
	        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	        CURLOPT_CUSTOMREQUEST => 'POST',
	        CURLOPT_POSTFIELDS => http_build_query($params),
	        CURLOPT_HTTPHEADER => array(
	            'Content-Type: application/x-www-form-urlencoded'
	        ),
	    ));
	    
	    
	    // Execute curl request
	    $response = curl_exec($curl);
	    
	    // Check for errors
	    if (curl_errno($curl)) {
	        $error =  'Error: ' . curl_error($curl);
	    }
	    
	    
	    // Close curl
	    curl_close($curl);
	    
	    // Convert JSON response to array
	    $responseArray = json_decode($response, true);
	    
	    if(isset($responseArray["access_token"]) && $responseArray["access_token"]!= "" )
	    {
	        $token = $responseArray["access_token"];
	    }
	    
	    
	    return  $token;
	    
	}
	
	

}