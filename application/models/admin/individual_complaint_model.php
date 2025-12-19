<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class individual_complaint_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }

    function getIndividualComplaintDetailsById($id)
    {
        
        $result = array();
       
        $sql = "select distinct icompt.* , c.company_name, c.company_name_arabic, c.license_info,
            fd.fullName,  fd.fullName_Arabic, fd.contactNumber,
            ct.name [complaintTypeName], ct.name_arabic [complaintTypeName_Arabic], ccr.reason,
             COALESCE(
            CASE WHEN (icompt.created_by='bsadmin' OR icompt.created_by='cst') THEN (select top 1 admin.admin_name  from  admin where admin.admin_id= icompt.creator_id ) ELSE NULL END,
            CASE WHEN icompt.created_by='hos' THEN (select top 1 inspection_hos.full_name  from  inspection_hos where inspection_hos.id= icompt.creator_id ) ELSE NULL END
            ) 'creater',
            cs.sectionName,
            hos.full_name 'hosName', t.id as 'taskId', t.completed_date,
            ( select top 1 open_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id order by complaint_sla.id asc  ) as 'startDatetime',
			( select top 1 complaint_sla.close_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id order by complaint_sla.id desc  ) as 'closeDatetime'
            
            
            from [individual_complaints] icompt
            left join companies c on c.id = icompt.company_id
            left join [freelance_drivers] fd on fd.id =  icompt.individual_id
            left join complaint_types ct on ct.id =  icompt.complaintTypeId
            left join complaint_sections cs on icompt.departmentId  = cs.id
            left join inspection_hos hos on  icompt.hos_id =  hos.id
            left join tasks t on icompt.id =  t.complaintId
            left join [complaint_closer_reason] ccr on ccr.id =  t.complaint_note_id
            WHERE icompt.id = ".$id."";
        
        
        $result =   $this->runQuery($sql, true);
        
        $startHours = date("Y-m-d H:i:s", time());
        $endHours = date("Y-m-d H:i:s", time());
        
        if(isset($result["startDatetime"]) && $result["startDatetime"]!= "")
        {
            $startHours = date("Y-m-d H:i:s", strtotime($result["startDatetime"]));
        }
        
        if(isset($result["closeDatetime"]) && $result["closeDatetime"]!= "")
        {
            $endHours = date("Y-m-d H:i:s", strtotime($result["closeDatetime"]));
        }
        
        $result["sla_total_time"] =  $this->get_working_hours_for_sla($startHours, $endHours, $result["status"] ) ;
        
        
       return $result;
        
        
    }
    
    
    
    function getIndividualComplaintRequest($parameters = array())
    {
       
        $result = array();
        $limitq="";
        $subq="";

        if (isset($parameters["limit"]) && isset($parameters["start"])){
            $limitq = " offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";

        }


        if(isset($parameters["from_date"]) && $parameters["from_date"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), icompt.createdOn, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102))":"   convert(datetime, convert(varchar(10), icompt.createdOn, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102))";
        }

        if(isset($parameters["to_date"]) && $parameters["to_date"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), icompt.createdOn, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))":"   convert(datetime, convert(varchar(10), icompt.createdOn, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))";
        }

        if(isset($parameters["status"]) && $parameters["status"]!="")
        {
             $subq.= ($subq!="")?" AND icompt.status = '".$parameters["status"]."'":"  icompt.status = '".$parameters["status"]."'";

        }else {
            $subq.= ($subq!="")?" AND icompt.status != 'Closed'":"  icompt.status != 'Closed'";
        }

        if(isset($parameters["no_draft"]) && $parameters["no_draft"]!="")
        {
            $subq.= ($subq!="")?" AND icompt.status != '".$parameters["no_draft"]."'":"  icompt.status != '".$parameters["no_draft"]."'";
        }

        if(isset($parameters["UserId"]) && $parameters["UserId"]!="")
        {
            $subq.= ($subq!="")?" AND icompt.creator_id = ".$parameters["UserId"]." ":"  icompt.creator_id = ".$parameters["UserId"]." ";
        }


        if(isset($parameters["typeId"]) && $parameters["typeId"]!="" && is_numeric($parameters["typeId"]))
        {
            $subq.= ($subq!="")?" AND icompt.complaintTypeId = ".$parameters["typeId"]."":"  icompt.complaintTypeId = ".$parameters["typeId"]."";
        }

        if(isset($parameters["company_id"]) && $parameters["company_id"]!="" && is_numeric($parameters["company_id"]))
        {
            $subq.= ($subq!="")?" AND icompt.company_id = ".$parameters["company_id"]."":"  icompt.company_id = ".$parameters["company_id"]."";
        }

        if(isset($parameters["individual_id"]) && $parameters["individual_id"]!="" && is_numeric($parameters["individual_id"]))
        {
            $subq.= ($subq!="")?" AND icompt.individual_id = ".$parameters["individual_id"]."":"  icompt.individual_id = ".$parameters["individual_id"]."";
        }

        if(isset($parameters["unit_type"]) && $parameters["unit_type"]!="" )
        {
            $subq.= ($subq!="")?" AND icompt.referenceType = '".$parameters["unit_type"]."'":"  icompt.referenceType = '".$parameters["unit_type"]."'";
        }

        if(isset($parameters["ticketId"]) && $parameters["ticketId"]!="" )
        {
            $subq.= ($subq!="")?" AND icompt.ticketId = '".$parameters["ticketId"]."'":"  icompt.ticketId = '".$parameters["ticketId"]."'";
        }

        if(isset($parameters["hosId"]) && $parameters["hosId"]!="")
        {
            $subq.= ($subq!="")?" AND icompt.hos_id = ".$parameters["hosId"]." ":"  icompt.hos_id = ".$parameters["hosId"]." ";
        }
        if(isset($parameters["departmentId"]) && $parameters["departmentId"]!="")
        {
            $subq.= ($subq!="")?" AND icompt.departmentId = ".$parameters["departmentId"]." ":"  icompt.departmentId = ".$parameters["departmentId"]." ";
        }

        if(isset($parameters["complaintId"]) && $parameters["complaintId"]!="" )
        {
            $subq.= ($subq!="")?" AND icompt.id = ".$parameters["complaintId"]."":"  icompt.id = ".$parameters["complaintId"]."";
        }
        

        if($subq!="")
        {
            $subq= " WHERE ".$subq."";
        }


                 $sql = "select distinct icompt.* , c.company_name, c.company_name_arabic, c.license_info,
            fd.fullName,  fd.fullName_Arabic, fd.contactNumber, 
            ct.name [complaintTypeName], ct.name_arabic [complaintTypeName_Arabic], ccr.reason, 
             COALESCE(
            CASE WHEN (icompt.created_by='bsadmin' OR icompt.created_by='cst') THEN (select top 1 admin.admin_name  from  admin where admin.admin_id= icompt.creator_id ) ELSE NULL END,
            CASE WHEN icompt.created_by='hos' THEN (select top 1 inspection_hos.full_name  from  inspection_hos where inspection_hos.id= icompt.creator_id ) ELSE NULL END
            ) 'creater',
            cs.sectionName,
            hos.full_name 'hosName', t.id as 'taskId', t.completed_date,
            ( select top 1 open_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id order by complaint_sla.id asc  ) as 'startDatetime',
			( select top 1 complaint_sla.close_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id order by complaint_sla.id desc  ) as 'closeDatetime'
            
                        
            from [individual_complaints] icompt
            left join companies c on c.id = icompt.company_id
            left join [freelance_drivers] fd on fd.id =  icompt.individual_id
            left join complaint_types ct on ct.id =  icompt.complaintTypeId  
            left join complaint_sections cs on icompt.departmentId  = cs.id  
            left join inspection_hos hos on  icompt.hos_id =  hos.id
            left join tasks t on icompt.id =  t.complaintId 
            left join [complaint_closer_reason] ccr on ccr.id =  t.complaint_note_id    
            ".$subq." order by icompt.id desc".$limitq."";
             
            

        $data =   $this->runQuery($sql);

        if(isset($data) && is_array($data) && count($data) > 0)
        {
            foreach($data as $value)
            {
                $startHours = date("Y-m-d H:i:s", time());
                $endHours = date("Y-m-d H:i:s", time());
                
                if(isset($value["startDatetime"]) && $value["startDatetime"]!= "")
                {
                    $startHours = date("Y-m-d H:i:s", strtotime($value["startDatetime"]));
                }
                
                if(isset($value["closeDatetime"]) && $value["closeDatetime"]!= "")
                {
                    $endHours = date("Y-m-d H:i:s", strtotime($value["closeDatetime"]));
                }
                
               
                
                $value["sla_total_time"] =  $this->get_working_hours_for_sla($startHours, $endHours, $value["status"] ) ;
                
              
                $result[] =  $value;
            }
        }
        
        return $result;
    }
    

    function get_working_hours_for_sla($ini_str,$end_str, $status)
    {
       
        $returnSla =   "0 hour(s), 0 minute(s) and 0 second(s).";
        $slaSetting = array();
        if(trim($status)== "Assigned to HOS")
        {
            $status =  "Pending for HOS";
        }
        
        if($status!= "" && $status!= "Closed")
        {
            $slaSetting = $this->sql_model->get_table_colums("sla_settings",  " * ", " WHERE sla_status  = '".trim($status)."'", true );
        }else {
            $slaSetting = $this->sql_model->get_table_colums("sla_settings",  " top 1 * ", " order by id asc ", true );
        }
       
        
        $startTime = "08:00:00";
        $endTime = "17:00:00";
        
        $stime = 8;
        $etime = 17;
        $stimeMinutes = 0;
        $etimeMinutes = 0;
        
        if(isset($slaSetting["id"]) && $slaSetting["id"]!= "" && $slaSetting["id"] > 0)
        {
            $startTime = $slaSetting["start_time"];
            $endTime = $slaSetting["end_time"];
            
            $stimeData = explode(":",  $slaSetting["start_time"]);
            $etimeData = explode(":",  $slaSetting["end_time"]);
            
            if(isset($stimeData[0]) && $stimeData[0]!= "" &&  isset($stimeData[1]) && $stimeData[1]!= "")
            {
                $stime = $stimeData[0];
                $stimeMinutes = $stimeData[1];
            }
            if(isset($etimeData[0]) && $etimeData[0]!= ""  && isset($etimeData[0]) && $etimeData[0]!= "")
            {
                $etime = $etimeData[0];
                $etimeMinutes = $etimeData[1];
            }
        }
        //config
        $ini_time = [$stime,$stimeMinutes]; //hr, min
        $end_time = [$etime,$etimeMinutes]; //hr, min
        
        $sDate = date("Y-m-d", strtotime($ini_str));
        $startData = $sDate." ".$startTime;
        $startData1 = date("Y-m-d H:i:s", strtotime($startData));
        $startData2 = date("Y-m-d H:i:s", strtotime($sDate." ".$endTime));
        
        $sDate = date("Y-m-d", strtotime($end_str));
        $endData = $sDate." ".$startTime;
        $endData1 = date("Y-m-d H:i:s", strtotime($endData));
        $endData2 = date("Y-m-d H:i:s", strtotime($sDate." ".$endTime));
        
        
        /*     $endDate = date("Y-m-d", strtotime($end_str));
         $endDate = $endDate." 17:00:00";
         $endDate = date("Y-m-d H:i:s", strtotime($endDate));*/
        
        
        
        /*     $endDate = date("Y-m-d", strtotime($end_str));
         $endDate = $endDate." 17:00:00";
         $endDate = date("Y-m-d H:i:s", strtotime($endDate));*/
        
        
        if(strtotime($ini_str) <  strtotime($startData1))
        {
            $ini_str = $startData1;
        }else if(strtotime($ini_str) > strtotime($startData2) )
        {
            $ini_str = $startData2;//date("Y-m-d H:i:s", strtotime($sDate.'+8 hours'));
        }
        
        if(strtotime($end_str) <  strtotime($endData1))
        {
            $end_str = $endData1;
        }else if(strtotime($end_str) > strtotime($endData2) )
        {
            $end_str = $endData2;//date("Y-m-d H:i:s", strtotime($sDate.'+8 hours'));
        }
        
        
        
        
        //date objects
        $ini = date_create($ini_str);
        
        
        
        $ini_wk = date_time_set(date_create($ini_str),$ini_time[0],$ini_time[1]);
        
        $end = date_create($end_str);
        
        $end_wk = date_time_set(date_create($end_str),$end_time[0],$end_time[1]);
        
        
        
        //days
        $workdays_arr = $this->get_all_workdays_for_sla($ini,$end);
        
        
        $workdays_count = count($workdays_arr);
        
        $workday_seconds = (($end_time[0] * 60 + $end_time[1]) - ($ini_time[0] * 60 + $ini_time[1])) * 60;
        
        
        //get time difference
        $ini_seconds = 0;
        $end_seconds = 0;
        
        if(in_array($ini->format('Y-m-d'),$workdays_arr)) {
            $ini_seconds = $ini->format('U') - $ini_wk->format('U');
            
        }
        
        if(in_array($end->format('Y-m-d'),$workdays_arr)){
            $end_seconds = $end_wk->format('U') - $end->format('U');
            
        }
        
        
        
        $seconds_dif = $ini_seconds > 0 ? $ini_seconds : 0;
        
        
        if($end_seconds > 0) {
            $seconds_dif += $end_seconds;
        }
        //final calculations
        $working_seconds = ($workdays_count * $workday_seconds) - $seconds_dif;
        
        if($working_seconds > 0)
        {
           
            $returnSla = $this->convert_time_for_sla(($working_seconds));
           
            
            
        }
        //  $ini_str.' - '.$end_str.'; Working Hours:'.($working_seconds / 3600).b();
        return $returnSla; //return hrs
        
    }
    
    function convert_time_for_sla($time)
    {
        
       /*  $num = $time;
        $hours = ($num / 60);
        $rhours = floor($hours);
        
        $minutes = ($hours - $rhours) * 60;
        $rminutes = round($minutes);
        return  $rhours ." hour(s) and " . $rminutes . " minute(s)."; */
        
        $hours = floor($time / 3600); // Extract hours
        $minutes = floor(($time % 3600) / 60); // Extract remaining minutes
        $seconds = $time % 60; // Extract remaining seconds
        
        return "{$hours} hour(s), {$minutes} minute(s), and {$seconds} second(s).";
        
    }
    
    function get_all_workdays_for_sla($ini,$end)
    {
        //config
        $skipdays = [6,0]; //saturday:6; sunday:0
        //$skipdays = []; //saturday:6; sunday:0
        $skipdates = []; //eg: ['2016-10-10'];
        //vars
        $current = clone $ini;
        $current_disp = $current->format('Y-m-d');
        $end_disp = $end->format('Y-m-d');
        $days_arr = [];
        //days range
        while($current_disp <= $end_disp){
            if(!in_array($current->format('w'),$skipdays) && !in_array($current_disp,$skipdates)){
                $days_arr[] = $current_disp;
            }
            $current->add(new DateInterval('P1D')); //adds one day
            $current_disp = $current->format('Y-m-d');
        }
        return $days_arr;
    }
    
    
    
    
    function getIndividualComplaintRequestForExport($parameters = array())
    {
       

        $limitq="";
        $subq="";

        if (isset($parameters["limit"]) && isset($parameters["start"])){
            $limitq = " offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";

        }


        if(isset($parameters["from_date"]) && $parameters["from_date"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), icompt.createdOn, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102))":"   convert(datetime, convert(varchar(10), icompt.createdOn, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102))";
        }

        if(isset($parameters["to_date"]) && $parameters["to_date"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), icompt.createdOn, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))":"   convert(datetime, convert(varchar(10), icompt.createdOn, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))";
        }

        if(isset($parameters["status"]) && $parameters["status"]!="")
        {
             $subq.= ($subq!="")?" AND icompt.status = '".$parameters["status"]."'":"  icompt.status = '".$parameters["status"]."'";

        }else {
            $subq.= ($subq!="")?" AND icompt.status != 'Closed'":"  icompt.status != 'Closed'";
        }

        if(isset($parameters["no_draft"]) && $parameters["no_draft"]!="")
        {
            $subq.= ($subq!="")?" AND icompt.status != '".$parameters["no_draft"]."'":"  icompt.status != '".$parameters["no_draft"]."'";
        }

        if(isset($parameters["UserId"]) && $parameters["UserId"]!="")
        {
            $subq.= ($subq!="")?" AND icompt.creator_id = ".$parameters["UserId"]." ":"  icompt.creator_id = ".$parameters["UserId"]." ";
        }


        if(isset($parameters["typeId"]) && $parameters["typeId"]!="" && is_numeric($parameters["typeId"]))
        {
            $subq.= ($subq!="")?" AND icompt.complaintTypeId = ".$parameters["typeId"]."":"  icompt.complaintTypeId = ".$parameters["typeId"]."";
        }

        if(isset($parameters["company_id"]) && $parameters["company_id"]!="" && is_numeric($parameters["company_id"]))
        {
            $subq.= ($subq!="")?" AND icompt.company_id = ".$parameters["company_id"]."":"  icompt.company_id = ".$parameters["company_id"]."";
        }

        if(isset($parameters["individual_id"]) && $parameters["individual_id"]!="" && is_numeric($parameters["individual_id"]))
        {
            $subq.= ($subq!="")?" AND icompt.individual_id = ".$parameters["individual_id"]."":"  icompt.individual_id = ".$parameters["individual_id"]."";
        }

        if(isset($parameters["unit_type"]) && $parameters["unit_type"]!="" )
        {
            $subq.= ($subq!="")?" AND icompt.referenceType = '".$parameters["unit_type"]."'":"  icompt.referenceType = '".$parameters["unit_type"]."'";
        }

        if(isset($parameters["ticketId"]) && $parameters["ticketId"]!="" )
        {
            $subq.= ($subq!="")?" AND icompt.ticketId = '".$parameters["ticketId"]."'":"  icompt.ticketId = '".$parameters["ticketId"]."'";
        }

        if(isset($parameters["hosId"]) && $parameters["hosId"]!="")
        {
            $subq.= ($subq!="")?" AND icompt.hos_id = ".$parameters["hosId"]." ":"  icompt.hos_id = ".$parameters["hosId"]." ";
        }
        if(isset($parameters["departmentId"]) && $parameters["departmentId"]!="")
        {
            $subq.= ($subq!="")?" AND icompt.departmentId = ".$parameters["departmentId"]." ":"  icompt.departmentId = ".$parameters["departmentId"]." ";
        }

        if(isset($parameters["complaintId"]) && $parameters["complaintId"]!="" )
        {
            $subq.= ($subq!="")?" AND icompt.id = ".$parameters["complaintId"]."":"  icompt.id = ".$parameters["complaintId"]."";
        }
        

        if($subq!="")
        {
            $subq= " WHERE ".$subq."";
        }


               $sql = "select distinct icompt.* , c.company_name, c.company_name_arabic, c.license_info,
fd.fullName,  fd.fullName_Arabic, fd.contactNumber, ct.name [complaintTypeName], 
ct.name_arabic [complaintTypeName_Arabic], completed_date, 
    COALESCE(
CASE WHEN (icompt.created_by='bsadmin' OR icompt.created_by='cst') THEN (select top 1 admin.admin_name  from  admin where admin.admin_id= icompt.creator_id ) ELSE NULL END,
CASE WHEN icompt.created_by='hos' THEN (select top 1 inspection_hos.full_name  from  inspection_hos where inspection_hos.id= icompt.creator_id ) ELSE NULL END
) 'creater',
cs.sectionName,
hos.full_name 'hosName', t.id as 'taskId',

( select top 1 open_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id order by complaint_sla.id asc  ) as 'startDatetime',
( select top 1 complaint_sla.close_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id order by complaint_sla.id desc  ) as 'closeDatetime',
( select top 1 complaint_sla.open_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id and complaint_sla.[status] = 'Assigned to HOS' order by complaint_sla.id desc  ) as 'start_hossla',
( select top 1 complaint_sla.close_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id and complaint_sla.[status] = 'Assigned to HOS' order by complaint_sla.id desc  ) as 'end_hossla',
( select top 1 complaint_sla.open_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id and complaint_sla.[status] = 'Inspector Assigned' order by complaint_sla.id desc  ) as 'start_inssla',
( select top 1 complaint_sla.close_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id and complaint_sla.[status] = 'Inspector Assigned' order by complaint_sla.id desc  ) as 'end_inssla',
( select top 1 complaint_sla.open_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id and complaint_sla.[status] = 'Under Inspection' order by complaint_sla.id desc  ) as 'start_undsla',
( select top 1 complaint_sla.close_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id and complaint_sla.[status] = 'Under Inspection' order by complaint_sla.id desc  ) as 'end_undsla',
( select top 1 complaint_sla.open_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id and complaint_sla.[status] = 'Inspection Completed' order by complaint_sla.id desc  ) as 'start_comsla',
( select top 1 complaint_sla.close_datetime from  complaint_sla where complaint_sla.complaintId =icompt.id and complaint_sla.[status] = 'Inspection Completed' order by complaint_sla.id desc  ) as 'end_comsla',
 CASE  WHEN  t.task_status='completed' THEN 
 (CASE WHEN
(
SELECT Count(vh.id) 
		FROM   violation_history vh
        WHERE 	vh.task_id= t.id) >0 THEN 'Violation' ELSE 'Pass' END) 
	  END as 'TaskResult',
	 
	  (select replace(replace( STUFF((SELECT ',' + inspectors.first_name 
 FROM task_inspectors , inspectors WHERE task_inspectors.inspectorID= inspectors.id and 
 task_inspectors.taskID= t.id FOR XML PATH('')),1,1,'') , char(10), ''), char(13), '')) AS [Inspectors] 


               
from [individual_complaints] icompt
left join companies c on c.id = icompt.company_id
left join [freelance_drivers] fd on fd.id =  icompt.individual_id
left join complaint_types ct on ct.id =  icompt.complaintTypeId  
left join complaint_sections cs on icompt.departmentId  = cs.id  
left join inspection_hos hos on  icompt.hos_id =  hos.id
left join tasks t on icompt.id =  t.complaintId ".$subq." order by icompt.id desc";
            

        return $this->runQuery($sql);

    }
    

    function getIndividualComplaintRequestCount($parameters = array())
    {

        $subq= "";
        $records = 0;

        if(isset($parameters["from_date"]) && $parameters["from_date"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), icompt.createdOn, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102))":"   convert(datetime, convert(varchar(10), icompt.createdOn, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102))";
        }
        
        if(isset($parameters["to_date"]) && $parameters["to_date"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), icompt.createdOn, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))":"   convert(datetime, convert(varchar(10), icompt.createdOn, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))";
        }
        
        if(isset($parameters["status"]) && $parameters["status"]!="")
        {
            $subq.= ($subq!="")?" AND icompt.status = '".$parameters["status"]."'":"  icompt.status = '".$parameters["status"]."'";
            
        }else {
            $subq.= ($subq!="")?" AND icompt.status != 'Closed'":"  icompt.status != 'Closed'";
        }
        
        if(isset($parameters["no_draft"]) && $parameters["no_draft"]!="")
        {
            $subq.= ($subq!="")?" AND icompt.status != '".$parameters["no_draft"]."'":"  icompt.status != '".$parameters["no_draft"]."'";
        }
        
        if(isset($parameters["UserId"]) && $parameters["UserId"]!="")
        {
            $subq.= ($subq!="")?" AND icompt.creator_id = ".$parameters["UserId"]." ":"  icompt.creator_id = ".$parameters["UserId"]." ";
        }
        
        
        if(isset($parameters["typeId"]) && $parameters["typeId"]!="" && is_numeric($parameters["typeId"]))
        {
            $subq.= ($subq!="")?" AND icompt.complaintTypeId = ".$parameters["typeId"]."":"  icompt.complaintTypeId = ".$parameters["typeId"]."";
        }
        
        if(isset($parameters["company_id"]) && $parameters["company_id"]!="" && is_numeric($parameters["company_id"]))
        {
            $subq.= ($subq!="")?" AND icompt.company_id = ".$parameters["company_id"]."":"  icompt.company_id = ".$parameters["company_id"]."";
        }
        
        if(isset($parameters["individual_id"]) && $parameters["individual_id"]!="" && is_numeric($parameters["individual_id"]))
        {
            $subq.= ($subq!="")?" AND icompt.individual_id = ".$parameters["individual_id"]."":"  icompt.individual_id = ".$parameters["individual_id"]."";
        }
        
        if(isset($parameters["unit_type"]) && $parameters["unit_type"]!="" )
        {
            $subq.= ($subq!="")?" AND icompt.referenceType = '".$parameters["unit_type"]."'":"  icompt.referenceType = '".$parameters["unit_type"]."'";
        }
        
        if(isset($parameters["ticketId"]) && $parameters["ticketId"]!="" )
        {
            $subq.= ($subq!="")?" AND icompt.ticketId = '".$parameters["ticketId"]."'":"  icompt.ticketId = '".$parameters["ticketId"]."'";
        }
        
        if(isset($parameters["hosId"]) && $parameters["hosId"]!="")
        {
            $subq.= ($subq!="")?" AND icompt.hos_id = ".$parameters["hosId"]." ":"  icompt.hos_id = ".$parameters["hosId"]." ";
        }
        if(isset($parameters["departmentId"]) && $parameters["departmentId"]!="")
        {
            $subq.= ($subq!="")?" AND icompt.departmentId = ".$parameters["departmentId"]." ":"  icompt.departmentId = ".$parameters["departmentId"]." ";
        }
        
        if(isset($parameters["complaintId"]) && $parameters["complaintId"]!="" )
        {
            $subq.= ($subq!="")?" AND icompt.id = ".$parameters["complaintId"]."":"  icompt.id = ".$parameters["complaintId"]."";
        }
        


        if($subq!="")
        {
            $subq= " WHERE ".$subq."";
        }


           $sql = "select   count( distinct(icompt.id)) 'record'  
            from [individual_complaints] icompt
            left join companies c on c.id = icompt.company_id
            left join [freelance_drivers] fd on fd.id =  icompt.individual_id 
            left join complaint_types ct on ct.id =  icompt.complaintTypeId".$subq."";


     

        $data =  $this->runQuery($sql, true);
        if(isset($data["record"]) && $data["record"] >0)
        {
            $records= $data["record"];
        }
        return $records;
    }

    function getRequestToAttendDetails($id)
    {
         $sql = "  select 
          erta.id, erta.date_to_attend, erta.notes, erta.additional_emails, erta.created_by, erta.escalated, erta.actioned, CONVERT(varchar, erta.entry_datetime, 100) 'entry_datetime',
          ct.department_name , ct.department_name_arabic, c.company_name , c.company_name_arabic,
           COALESCE(
          CASE WHEN (erta.created_by='bsadmin' OR erta.created_by='cst') THEN (select top 1 admin.admin_name  from  admin where admin.admin_id= erta.creater_id ) ELSE NULL END,
           CASE WHEN erta.created_by='hos' THEN (select top 1 inspection_hos.full_name  from  inspection_hos where inspection_hos.id= erta.creater_id ) ELSE NULL END
           ) 'Creater'
          from establishments_request_to_atten erta
          left join contact_departments ct on ct.id = erta.dept_id
          left join companies c on c.id = erta.CompanyID
          where erta.id = ".$id."";


        return $this->runQuery($sql, true);
    }

    function getEscalateRequestToAttendNotes($id)
    {
        $sql = "select 
            eq.id , eq.admin_type, eq.notes,CONVERT(varchar, eq.entry_datetime, 100) 'entry_datetime'  ,
            COALESCE(
                CASE WHEN (eq.admin_type='bsadmin' OR eq.admin_type='Customer Service Team') THEN (select top 1 admin.admin_name  from  admin where admin.admin_id= eq.admin_id ) ELSE NULL END,
                CASE WHEN eq.admin_type='hos' THEN (select top 1 inspection_hos.full_name  from  inspection_hos where inspection_hos.id= eq.admin_id) ELSE NULL END
            ) 'creater'
            from escalate_requests eq 
            where eq.request_id =".$id."";
        return $this->runQuery($sql);
    }

    function getIndividualByName($parameters)
    {
        $nameColm = (isset($parameters["site_lang"]) && $parameters["site_lang"] =="english")?" fullName ":" fullName_Arabic ";

        $sql = "select  id , ".$nameColm."  as 'text'
               from freelance_drivers where  ( fullName like '%".$parameters["query"]."%'  OR fullName_Arabic like '%".$parameters["query"]."%'  OR  emiratesID like    '%".$parameters["query"]."%' ) order by id  offset 0  rows fetch next 30 rows only";
       return $this->runQuery($sql);
    }

    function get_unlicensed_companies($parameters)
    {
        $result  = array();

        $nameColm = (isset($parameters["site_lang"]) && $parameters["site_lang"] =="english")?" company_name ":" company_name_arabic ";

        if($parameters["query"]!=""){

            /*  $sql = "select  id , ".$nameColm."  as 'text'
               from companies where  license_info like '%".$parameters["query"]."%'  OR  contains  (company_name , '\"*".trim($parameters["query"])."*\"') or contains  (company_name_arabic , '\"*".trim($parameters["query"])."*\"') order by id  offset 0  rows fetch next 30 rows only";
           */

            $sql = "select id , ".$nameColm."  as 'text'
               from companies where  ( license_info IS NULL OR license_info ='') AND ( company_name like N'".$parameters["query"]."%' or company_name_arabic like N'".$parameters["query"]."%' ) order by id  offset 0  rows fetch next 30 rows only";

            $result =  $this->runQuery($sql);


        }else{
            $sql = "select id , ".$nameColm."  as 'text'  from companies  where  ( license_info IS NULL OR license_info ='' ) order by id  offset 0  rows fetch next 30 rows only";
            $result =  $this->runQuery($sql);
        }


        return $result;
    }

    function getComplaintComments($id)
    {
        $sql = "select cc.*,  FORMAT ( cc.entry_datetime, 'yyyy-MM-dd h:m tt ') [commentDate]   , 
            COALESCE(
            CASE WHEN (cc.comment_by='bsadmin' OR cc.comment_by='cst') THEN (select top 1 admin.admin_name  from  admin where admin.admin_id= cc.referenceId ) ELSE NULL END,
            CASE WHEN cc.comment_by='hos' THEN (select top 1 inspection_hos.full_name  from  inspection_hos where inspection_hos.id= cc.referenceId ) ELSE NULL END
            ) 'creater'
            from [complaint_comments] cc
            where complaintId = ".$id."";

       return   $this->runQuery($sql);

    }

    function getComplaintDetailsById($complaintId="")
    {
        if(isset($complaintId) && $complaintId!="" && is_numeric($complaintId))
        {
            $sql = "select icompt.* , c.company_name, c.company_name_arabic, c.license_info,
            fd.fullName [indName],  fd.fullName_Arabic [indName_Arb], 
			fd.contactNumber [indContact_Number], fd.emiratesID [indEmirateId],
			fd.passportNumber [indPassportNo], fd.drivingLicenseNo [indDrivingLicense],
			fd.tourismCode [indTcode],
            fd.countryCode,
			ct.name [complaintTypeName], ct.name_arabic [complaintTypeName_Arabic], 
             COALESCE(
            CASE WHEN (icompt.created_by='bsadmin' OR icompt.created_by='cst') THEN (select top 1 admin.admin_name  from  admin where admin.admin_id= icompt.creator_id ) ELSE NULL END,
            CASE WHEN icompt.created_by='hos' THEN (select top 1 inspection_hos.full_name  from  inspection_hos where inspection_hos.id= icompt.creator_id ) ELSE NULL END
            ) 'creater'
            
            from [individual_complaints] icompt
            left join companies c on c.id = icompt.company_id
            left join [freelance_drivers] fd on fd.id =  icompt.individual_id
            left join complaint_types ct on ct.id =  icompt.complaintTypeId  
			where icompt.id =".$complaintId." ";
            return $this->runQuery($sql, true);

        }else
        {
            return false;
        }

    }

    
    function getComplaintHOS()
    {
        $sql = "select 
            ins_hos.id, ins_hos.full_name, ins_hos.email
            from hos_permissions hos_per , menu_permissions menu_p , inspection_hos ins_hos
            where hos_per.permission_id =  menu_p.id
            and hos_per.hos_id = ins_hos.id
            and menu_p.permission_key = 'complaint'";
        
        return   $this->runQuery($sql);
        
    }
    


}
?>