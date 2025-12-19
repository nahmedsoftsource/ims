<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class subvenuverification_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }

    function getSubvenuVerificationRequests($parameters = array())
    {

        $result = array();
        
        $limitq="";
        $subq="";

        if (isset($parameters["limit"]) && isset($parameters["start"])){
            $limitq = " offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";

        }


        if(isset($parameters["from_date"]) && $parameters["from_date"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), svr.requestDateTime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102))":"   convert(datetime, convert(varchar(10), svr.requestDateTime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102))";
        }

        if(isset($parameters["to_date"]) && $parameters["to_date"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), svr.requestDateTime, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))":"   convert(datetime, convert(varchar(10), svr.requestDateTime, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))";
        }

        if(isset($parameters["status"]) && $parameters["status"]!="")
        {
             $subq.= ($subq!="")?" AND svl.inspectionStatus = '".$parameters["status"]."'":"  svl.inspectionStatus = '".$parameters["status"]."'";

        }

        if(isset($parameters["subvenue_id"]) && $parameters["subvenue_id"]!="")
        {
             $subq.= ($subq!="")?" AND svl.subvenueId = '".$parameters["subvenue_id"]."'":"  svl.subvenueId = '".$parameters["subvenue_id"]."'";
        }

        if(isset($parameters["subvenue_name"]) && $parameters["subvenue_name"]!="")
        {
            $subq.= ($subq!="")?" AND  (  svl.subvenueNameEn like  '%".$parameters["subvenue_name"]."%'  OR   svl.subvenueNameAr like  N'%".$parameters["subvenue_name"]."%' )" :" (  svl.subvenueNameEn like  '%".$parameters["subvenue_name"]."%'  OR   svl.subvenueNameAr like  N'%".$parameters["subvenue_name"]."%' )";
        }

        if(isset($parameters["establishment_name"]) && $parameters["establishment_name"]!="")
        {
            $subq.= ($subq!="")?" AND  (  svr.facilityNameEn like  '%".$parameters["establishment_name"]."%'  OR   svr.facilityNameAr like  N'%".$parameters["establishment_name"]."%' )" :" (  svr.facilityNameEn like  '%".$parameters["establishment_name"]."%'  OR   svr.facilityNameAr like  N'%".$parameters["establishment_name"]."%' )";
        }

        if(isset($parameters["license_no"]) && $parameters["license_no"]!="")
        {
            $subq.= ($subq!="")?" AND  svr.tradeLicenseNumber like '%".$parameters["license_no"]."%'":"   svr.tradeLicenseNumber like '%".$parameters["license_no"]."%'";
        }

        if(isset($parameters["venue_license_no"]) && $parameters["venue_license_no"]!="")
        {
            $subq.= ($subq!="")?" AND  svr.venueLicenseNumber like '%".$parameters["venue_license_no"]."%'":"   svr.venueLicenseNumber like '%".$parameters["venue_license_no"]."%'";
        }
        
        
        if(isset($parameters["id"]) && $parameters["id"]!="" && is_numeric($parameters["id"]) && $parameters["id"] > 0)
        {
            $subq.= ($subq!="")?" AND svl.id = ".$parameters["id"]."":"  svl.id = ".$parameters["id"]."";
        }
        
        
         if($subq!="")
        {
            $subq= " WHERE ".$subq."";
        }


                 $sql = "select 
              svl.*, svr.venueType, svr.venueLicenseNumber, svr.venueAddress, svr.tradeLicenseNumber,
              svr.requestDateTime, svr.licenseValidUntil, svr.licenseSource, svr.venueLicenseNumber,
              svr.licenseValidUntil,  svr.venueAddress, svr.venueType,  svr.facilityNameEn, svr.facilityNameAr,
             svr.amendmentRecordId, svr.amendDateTime,
            (select top 1 subvenue_verification_task.status from subvenue_verification_task where subvenue_verification_task.subvenue_id =  svl.id  order by task_id desc) as 'taskStatus',
            (select top 1 subvenue_verification_task.task_id from subvenue_verification_task where subvenue_verification_task.subvenue_id =  svl.id order by task_id desc ) as 'taskid',
            (select top 1 tasks.id from tasks where tasks.subvenu_verification_id =  svl.id order by tasks.id desc ) as 'subvenueTaskId',
            (select top 1 tasks.task_status from tasks where tasks.subvenu_verification_id =  svl.id order by tasks.id desc ) as 'subvenueTaskStatus'

              from [subvenue_list] svl
              left join subvenues_ins_requests svr on svr.id =  svl.subvenueRequestId
                  ".$subq." order by svr.requestDateTime desc ".$limitq."";
            
              
             
            
              

        $data =  $this->runQuery($sql);
        
        if(isset($data) && is_array($data) && count($data) > 0)
        {
            foreach($data as $k=>$value){
                
                if($value["inspectionStatus"] =="Approved" ||  $value["inspectionStatus"] =="Rejected")
                {
                    $value["result"] = $this->getSubVenueVerificationResult($value["id"]);
                }
                
                $result[] = $value;
            }
        }
        return $result;

    }

    function getSubvenuVerificationRequestsCount($parameters = array())
    {
        $subq= "";
        $records = 0;

        if(isset($parameters["from_date"]) && $parameters["from_date"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), svr.requestDateTime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102))":"   convert(datetime, convert(varchar(10), svr.requestDateTime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102))";
        }

        if(isset($parameters["to_date"]) && $parameters["to_date"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), svr.requestDateTime, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))":"   convert(datetime, convert(varchar(10), svr.requestDateTime, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))";
        }

        if(isset($parameters["status"]) && $parameters["status"]!="")
        {
            $subq.= ($subq!="")?" AND svl.inspectionStatus = '".$parameters["status"]."'":"  svl.inspectionStatus = '".$parameters["status"]."'";

        }
        
        if(isset($parameters["subvenue_id"]) && $parameters["subvenue_id"]!="")
        {
            $subq.= ($subq!="")?" AND svl.subvenueId = '".$parameters["subvenue_id"]."'":"  svl.subvenueId = '".$parameters["subvenue_id"]."'";
        }
        
        if(isset($parameters["subvenue_name"]) && $parameters["subvenue_name"]!="")
        {
            $subq.= ($subq!="")?" AND  (  svl.subvenueNameEn like  '%".$parameters["subvenue_name"]."%'  OR   svl.subvenueNameAr like  N'%".$parameters["subvenue_name"]."%' )" :" (  svl.subvenueNameEn like  '%".$parameters["subvenue_name"]."%'  OR   svl.subvenueNameAr like  N'%".$parameters["subvenue_name"]."%' )";
        }
        
        if(isset($parameters["establishment_name"]) && $parameters["establishment_name"]!="")
        {
            $subq.= ($subq!="")?" AND  (  svr.facilityNameEn like  '%".$parameters["establishment_name"]."%'  OR   svr.facilityNameAr like  N'%".$parameters["establishment_name"]."%' )" :"   (  svr.facilityNameEn like  '%".$parameters["establishment_name"]."%'  OR   svr.facilityNameAr like  N'%".$parameters["establishment_name"]."%' )";
        }
        

        if(isset($parameters["license_no"]) && $parameters["license_no"]!="")
        {
            $subq.= ($subq!="")?" AND  svr.tradeLicenseNumber like '%".$parameters["license_no"]."%'":"   svr.tradeLicenseNumber like '%".$parameters["license_no"]."%'";
        }
        
        if(isset($parameters["venue_license_no"]) && $parameters["venue_license_no"]!="")
        {
            $subq.= ($subq!="")?" AND  svr.venueLicenseNumber like '%".$parameters["venue_license_no"]."%'":"   svr.venueLicenseNumber like '%".$parameters["venue_license_no"]."%'";
        }
        
        
        if(isset($parameters["id"]) && $parameters["id"]!="" && is_numeric($parameters["id"]) && $parameters["id"] > 0)
        {
            $subq.= ($subq!="")?" AND svl.id = ".$parameters["id"]."":"  svl.id = ".$parameters["id"]."";
        }
        
        if($subq!="")
        {
            $subq= " WHERE ".$subq."";
        }

        $sql = "select  count( distinct(svl.id)) 'record'  
            from [subvenue_list] svl
              left join subvenues_ins_requests svr on svr.id =  svl.subvenueRequestId ".$subq."";

        $data =  $this->runQuery($sql, true);
        if(isset($data["record"]) && $data["record"] >0)
        {
            $records= $data["record"];
        }
        return $records;
    }
    
    function getSubvenueVerificationDetails($id)
    {
        $data = array();
        
         $sql = "select 
        svl.*, svr.venueType, svr.venueLicenseNumber, svr.venueAddress, svr.tradeLicenseNumber,
        svr.requestDateTime, svr.licenseValidUntil, svr.licenseSource,
        svr.facilityNameEn, svr.facilityNameAr, svr.amendmentRecordId, svr.amendDateTime , svr.contact_name, svr.contact_mobile_no , 
         svr.eprmit_status, svr.epermit_error 
        from [subvenue_list] svl
        left join subvenues_ins_requests svr on svr.id =  svl.subvenueRequestId
        where svl.id = ".$id."";
       
        $data =  $this->runQuery($sql, true);
        $data["result"] =  $this->getSubVenueVerificationResult($id);
        return $data;
        
    }

    
    function getSubVenueVerificationResult($id)
    {
        $taskData = array();
        
        $sql = "  select
              svt.id, svt.status, svt.inspector_id, svt.media_id, svt.note, svt.submit_time, svt.task_id, svt.hos_note , svt.hos_status, 
              tm.media_path, i.first_name as 'inspectorName'
              from [subvenue_verification_task] svt
              left join tourism_media tm on tm.id =  svt.media_id
              left join inspectors i on i.id = svt.inspector_id
              where svt.subvenue_id =  ".$id." order by svt.task_id desc ";
        $taskData =   $this->runQuery($sql, true);
        
        if(isset($taskData["id"]) && $taskData["id"]!="")
        {
            $mediaQuery = "  select
            tm.id, tm.media_path
            from [subvenue_verif_media] svm , tourism_media tm
            where svm.media_id =  tm.id
            and svm.subvenue_id   = ".$taskData["id"]."
            and svm.is_deleted =  0  ";
            $taskData["media"] =   $this->runQuery($mediaQuery);
            
        }
        
        return $taskData;
    }
    
   
}
?>