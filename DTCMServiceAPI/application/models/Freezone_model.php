<?php
class Freezone_model extends Sql_model
{
	function __construct()
	{
		parent::__construct();
	}	
	
	
    function searchEstablishment($parameters = array())
    {
        $subq = "";
        $default = " where ( establishment_type = 'Unlicensed' or  establishment_type = 'free_zone' OR  license_info IS NULL) ";
        if(isset($parameters["company_name"]) && $parameters["company_name"]!="")
        {
            $subq.= "  AND (company_name like N'%".$parameters["company_name"]."%' OR company_name_arabic  like N'%".$parameters["company_name"]."%')";
        }

        if(isset($parameters["license_no"]) && $parameters["license_no"]!="")
        {
            $subq.= "  AND license_info like '%".$parameters["license_no"]."%'";
        }
        
        if(isset($parameters["alternative_number"]) && $parameters["alternative_number"]!="")
        {
            $subq.= "  AND alternativeNumber like '%".$parameters["alternative_number"]."%'";
        }
        
        if(isset($parameters["type"]) && $parameters["type"]!="")
        {
            $default = "  WHERE establishment_type  = '". $parameters["type"]."' ";
        }
        
        
         $sql = "select id, company_name, company_name_arabic, license_info,  license_issue_date, license_expire_date, [address],
                landline, phone_no, email_address, latitude, longitude, alternativeNumber, establishment_type
                from [companies]  ".$default.$subq.""; 

        return $this->runQuery($sql);
    }
    
    function getViolationForEstablishments($parameters = array())
    {
        $subq = "";
        if(isset($parameters["company_name"]) && $parameters["company_name"]!="")
        {
            $subq.= "  AND ( c.company_name like N'%".$parameters["company_name"]."%' OR c.company_name_arabic  like N'%".$parameters["company_name"]."%')";
        }
        
        if(isset($parameters["license_no"]) && $parameters["license_no"]!="")
        {
            $subq.= "  AND c.license_info like N'%".$parameters["license_no"]."%'";
        }
        
        if(isset($parameters["alternative_number"]) && $parameters["alternative_number"]!="")
        {
            $subq.= "  AND c.alternativeNumber like N'%".$parameters["alternative_number"]."%'";
        }
        
        $sql = "select 
                vh.id,
                vh.task_id,
                c.company_name,
                c.company_name_arabic,
                c.license_info,
                c.alternativeNumber,
                t.completed_date as 'datetime',
                v.violation_code ,
                v.violation_id,
                v.violation_name,
                v.violation_name_arabic
                
                from [violation_history] vh
                left join tasks t on t.id =  vh.task_id
                left join companies c on c.id =  vh.company_id
                left join violations v on v.id =  vh.violation_id
                where 
                t.task_status =  'completed'".$subq."";
        
        return $this->runQuery($sql);
    }
    
    
    function getCompanyAcById($companyId)
    {
        
        $sql = "select  company_id, activity_id, ac.activity_code, ac.activity_name, ac.activity_name_arabic from [company_activity_code] cac
                  left join activity_codes ac on ac.id =  cac.activity_id
                  where company_id =  ".$companyId."";
        
        return $this->runQuery($sql);
    }
    
    
   
    
   
    function getDETActivityCodeList()
    {
        
        $sql = "select *
            from activity_codes  
            where ( id in (select category_activity_code.activity_id  from category_activity_code) or   activity_code = '552001' )";
        
        return $this->runQuery($sql);
    }
    
    
    function getViolationForIndividuals($parameters = array())
    {
        $subq = "";
        
        
        if(isset($parameters["driverId"]) && $parameters["driverId"]!="")
        {
            $subq.= "  AND   fd.id =  ".$parameters["driverId"]."";
        }
        
        $sql = "select 
            vh.id,
            vh.task_id,
            fd.fullName,
            fd.fullName_Arabic,
            fd.emiratesID,
            fd.id  'freelanceDriverId',
            fd.drivingLicenseNo,
            fd.passportNumber,
            fd.tourismCode,
            t.completed_date as 'datetime',
            v.violation_code ,
            v.violation_id,
            v.violation_name,
            v.violation_name_arabic                
            from [violation_history] vh
            	inner join violations v on v.id =  vh.violation_id
            inner join tasks t on t.id =  vh.task_id
            inner join freelance_driver_tasks fdt on fdt.taskID  =  t.id
            inner join freelance_drivers fd on fd.id =  fdt.driverID
            where 
            t.task_status =  'completed'
             ".$subq."";   
      
        return $this->runQuery($sql);
    }
    
    
    //send message 
    
    function sendSms($to, $message)
    {
        $result = false;
        $url = SMS_URL;
        
        // Payload array (PHP 5.6 style)
        $payload = array(
            "userId" => SMS_USERNAME,
            "password" => SMS_PASSWORD,
            "channelId" => "",
            "senderId" => "DET",
            "messageId" => $this->generateGUID(),
            "priority" => "1",
            "recipients" => array($to),
            "templateId" => "",
            "templateVariables" => [],
            "statusCallbackURL" => "",
            "confirmDelivery" => false,
            "validityPeriod" => "7200",
            "body" => $message,
            "languageId" => "EN"
        );
        
        
        
        $ch = curl_init();
        
        curl_setopt_array($ch, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json"
            ),
            // Disable SSL verification
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false
        ));
        
        $response = curl_exec($ch);
        
        if (curl_errno($ch)) {
            $result = false;
        } else {
            $result = true;
        }
        
        curl_close($ch);
        
        return $result;
    }
    
    
    
    function generateGUID()
    {
        // Generate a GUID (works in PHP 5.6)
        if (function_exists('com_create_guid')) {
            return trim(com_create_guid(), '{}');
        } else {
            return sprintf(
                '%04X%04X-%04X-%04X-%04X-%04X%04X%04X',
                mt_rand(0, 0xFFFF),
                mt_rand(0, 0xFFFF),
                mt_rand(0, 0xFFFF),
                mt_rand(0, 0x0FFF) | 0x4000, // version 4
                mt_rand(0, 0x3FFF) | 0x8000, // variant
                mt_rand(0, 0xFFFF),
                mt_rand(0, 0xFFFF),
                mt_rand(0, 0xFFFF)
                );
        }
    }
    
    
    
}
    
 
?>