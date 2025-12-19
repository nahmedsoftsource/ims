<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Freezone_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }
    
    
    function getUnlicensedCompanies($parameters= array(), $limit=PER_PAGE, $start=0)
    {
        $limitq = "";
        $activityCodeQ = "";
        if(!isset($parameters["pagination"]))
        {
            $limitq = " order by c.id offset ".$start." rows fetch next ".$limit ." rows only";
        }
        
        $activityJoin = "";
        $subq = "";
        
        if (isset($parameters["license_no"])  && $parameters["license_no"]!= "") {
            $subq .= "  AND ( c.license_info like '%" . $parameters["license_no"] . "%' )";
        }
        if (isset($parameters["name"]) && $parameters["name"]!= "") {
            
            //$subq .=  " AND  ( contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"'))";
            $subq.= "  AND ( c.company_name like '%" . $parameters["name"] . "%'  OR c.company_name_arabic like '%".$parameters["name"]."%') " ;
        }
        
        if (isset($parameters["address"]) && $parameters["address"] != "") {
            $subq.= " AND c.address like N'%" . $parameters["address"] . "%'";
        }
        
        if (isset($parameters["alternativeNumber"]) && $parameters["alternativeNumber"] != "") {
            $subq.= " AND c.alternativeNumber like N'%" . $parameters["alternativeNumber"] . "%'";
        }
        
        if (isset($parameters["activity_code"]) && $parameters["activity_code"] != "") {
            $activityJoin = " left join company_activity_code cac on cac.company_id =  c.id ";
            
            $subq.= " AND cac.activity_id = ".$parameters["activity_code"]."";
        }
        
        if (isset($parameters["is_closed"])  && $parameters["is_closed"]==0) {
            $subq .= " AND c.is_closed = 0 ";
        }
        
        if(isset($parameters["includeAC"]))
        {
            $activityCodeQ = ", (select STUFF (
            (SELECT
              ',' + (
                CONCAT(
                  ac.activity_name,
                  '-',
                  ac.activity_code
                )
              )
            FROM
              activity_codes ac,
              company_activity_code cac
            WHERE ac.id = cac.activity_id and cac.company_id= c.id FOR XML PATH ('')),
            1,
            1,
            ''
          ) ) as 'activity_codes'";
        }
       
         $sql = "select
              DISTINCT c.id, c.company_name, c.company_name_arabic, c.license_info, c.address, license_issue_date, license_expire_date , c.alternativeNumber, c.email_address ".$activityCodeQ."
              from companies c  ".$activityJoin." WHERE  ( establishment_type= 'Unlicensed'  OR  license_info = '' OR license_info IS NULL ) ".$subq.$limitq;
        
        
        return $this->runQuery($sql);
    }
    
    
    function getUnlicensedCompaniesCount($parameters = array())
    {
      
        
        $activityJoin = "";
        $subq = "";
        
        if (isset($parameters["license_no"])  && $parameters["license_no"]!= "") {
            $subq .= "  AND ( c.license_info like '%" . $parameters["license_no"] . "%' )";
        }
        if (isset($parameters["name"]) && $parameters["name"]!= "") {
            
           // $subq .=  " AND  ( contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"'))";
            $subq.= "  AND ( c.company_name like '%" . $parameters["name"] . "%'  OR c.company_name_arabic like '%".$parameters["name"]."%') " ;
        }
        
        if (isset($parameters["address"]) && $parameters["address"] != "") {
            $subq.= " AND c.address like N'%" . $parameters["address"] . "%'";
        }

        if (isset($parameters["alternativeNumber"]) && $parameters["alternativeNumber"] != "") {
            $subq.= " AND c.alternativeNumber like N'%" . $parameters["alternativeNumber"] . "%'";
        }
        
        if (isset($parameters["activity_code"]) && $parameters["activity_code"] != "") {
            $activityJoin = " left join company_activity_code cac on cac.company_id =  c.id ";
            
            $subq.= " AND cac.activity_id = ".$parameters["activity_code"]."";
        }
        
        if (isset($parameters["is_closed"])  && $parameters["is_closed"]==0) {
            $subq .= " AND c.is_closed = 0 ";
        }
        
        
         $sql = "select count(DISTINCT c.id )  as 'record'  from companies c ".$activityJoin."  WHERE  ( establishment_type= 'Unlicensed' OR   license_info = '' OR license_info IS NULL )".$subq;
        
    
        $data = $this->runQuery($sql, true);
       
        return $data["record"];
        
    }
    
    
    function getFreezoneEstablishments($parameters= array(), $limit=PER_PAGE, $start=0)
    {
        $limitq = "";
        $activityCodeQ = "";
        if(!isset($parameters["pagination"]))
        {
            $limitq = " order by c.id offset ".$start." rows fetch next ".$limit ." rows only";
        }
        
        $activityJoin = "";
        $subq = "";
        
        if (isset($parameters["license_no"])  && $parameters["license_no"]!= "") {
            $subq .= "  AND ( c.license_info like '%" . $parameters["license_no"] . "%' )";
        }
        if (isset($parameters["name"]) && $parameters["name"]!= "") {
            
            //$subq .=  " AND  ( contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"'))";
            $subq.= "  AND ( c.company_name like '%" . $parameters["name"] . "%'  OR c.company_name_arabic like '%".$parameters["name"]."%') " ;
        }
        
        if (isset($parameters["address"]) && $parameters["address"] != "") {
            $subq.= " AND c.address like N'%" . $parameters["address"] . "%'";
        }

        if (isset($parameters["alternativeNumber"]) && $parameters["alternativeNumber"] != "") {
            $subq.= " AND c.alternativeNumber like N'%" . $parameters["alternativeNumber"] . "%'";
        }
        
        /*
        if (isset($parameters["license_type"]) && $parameters["license_type"] != "") {
            
            if($parameters["license_type"] == "licensed"){
                $subq.= " AND c.license_info != ''";
            }else if($parameters["license_type"] == "unlicensed"){
                $subq.= " AND c.license_info = ''";
            }
            
        }*/
        
        if (isset($parameters["activity_code"]) && $parameters["activity_code"] != "") {
            $activityJoin = " left join company_activity_code cac on cac.company_id =  c.id ";
            
            $subq.= " AND cac.activity_id = ".$parameters["activity_code"]."";
        }
        
        if (isset($parameters["is_closed"])  && $parameters["is_closed"]==0) {
            $subq .= " AND c.is_closed = 0 ";
        }
        
        if(isset($parameters["includeAC"]))
        {
            $activityCodeQ = ", (select STUFF (
            (SELECT
              ',' + (
                CONCAT(
                  ac.activity_name,
                  '-',
                  ac.activity_code
                )
              )
            FROM
              activity_codes ac,
              company_activity_code cac
            WHERE ac.id = cac.activity_id and cac.company_id= c.id FOR XML PATH ('')),
            1,
            1,
            ''
          ) ) as 'activity_codes'";
        }
        
         $sql = "select
              DISTINCT c.id, c.company_name, c.company_name_arabic, c.license_info, c.address, license_issue_date, license_expire_date , 
            c.alternativeNumber, c.email_address, fz.name as 'zone_name' ".$activityCodeQ."
              from companies c  left join freezone_zones fz on fz.id = c.zone_id  ".$activityJoin." WHERE  establishment_type= 'free_zone' ".$subq.$limitq;
        
        
        return $this->runQuery($sql);
    }
    
    function getFreezoneEstablishmentCount($parameters = array())
    {
        
        
        $activityJoin = "";
        $subq = "";
        
        if (isset($parameters["license_no"])  && $parameters["license_no"]!= "") {
            $subq .= "  AND ( c.license_info like '%" . $parameters["license_no"] . "%' )";
        }
        if (isset($parameters["name"]) && $parameters["name"]!= "") {
            
            // $subq .=  " AND  ( contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"'))";
            $subq.= "  AND ( c.company_name like '%" . $parameters["name"] . "%'  OR c.company_name_arabic like '%".$parameters["name"]."%') " ;
        }
        
        if (isset($parameters["address"]) && $parameters["address"] != "") {
            $subq.= " AND c.address like N'%" . $parameters["address"] . "%'";
        }
        
        if (isset($parameters["activity_code"]) && $parameters["activity_code"] != "") {
            $activityJoin = " left join company_activity_code cac on cac.company_id =  c.id ";
            
            $subq.= " AND cac.activity_id = ".$parameters["activity_code"]."";
        }
        
        if (isset($parameters["is_closed"])  && $parameters["is_closed"]==0) {
            $subq .= " AND c.is_closed = 0 ";
        }
        
        if (isset($parameters["alternativeNumber"]) && $parameters["alternativeNumber"] != "") {
            $subq.= " AND c.alternativeNumber like N'%" . $parameters["alternativeNumber"] . "%'";
        }
        
        /*
        if (isset($parameters["license_type"]) && $parameters["license_type"] != "") {
            
            if($parameters["license_type"] == "licensed"){
                $subq.= " AND c.license_info != ''";
            }else if($parameters["license_type"] == "unlicensed"){
                $subq.= " AND c.license_info = ''";
            }
            
        }*/
        
        
         $sql = "select count(DISTINCT c.id )  as 'record'  from companies c  ".$activityJoin." WHERE  establishment_type= 'free_zone' ".$subq;
      
        $data = $this->runQuery($sql, true);
        return $data["record"];
        
    }
    
    
    function getFreelanceDriversListing($parameters= array(), $limit=PER_PAGE, $start=0)
    {
        $limitq = "";
       
        if(isset($parameters["pagination"]) && $parameters["pagination"]== "yes")
        {
            $limitq = " order by fd.id offset ".$start." rows fetch next ".$limit ." rows only";
        }
        
      
        $subq = "";
        
        if (isset($parameters["emiratesID"])  && $parameters["emiratesID"]!= "") {
            $subq .= ($subq!= "")? " AND fd.emiratesID like '%".$parameters["emiratesID"]."%'":"  fd.emiratesID like '%".$parameters["emiratesID"]."%'";
        }
        
        if (isset($parameters["passportNumber"])  && $parameters["passportNumber"]!= "") {
            $subq .= ($subq!= "")? " AND fd.passportNumber like '%".$parameters["passportNumber"]."%'":"  fd.passportNumber like '%".$parameters["passportNumber"]."%'";
        }
        
        if (isset($parameters["drivingLicenseNo"])  && $parameters["drivingLicenseNo"]!= "") {
            $subq .= ($subq!= "")? " AND fd.drivingLicenseNo like '%".$parameters["drivingLicenseNo"]."%'":"  fd.drivingLicenseNo like '%".$parameters["drivingLicenseNo"]."%'";
        }
        if (isset($parameters["fullName"])  && $parameters["fullName"]!= "") {
            $subq .= ($subq!= "")? " AND ( fd.fullName like N'%".$parameters["fullName"]."%'  OR fd.fullName_Arabic like N'%".$parameters["fullName"]."%')":"  ( fd.fullName like N'%".$parameters["fullName"]."%'  OR fd.fullName_Arabic like N'%".$parameters["fullName"]."%')";
        }

        if (isset($parameters["tourismCode"])  && $parameters["tourismCode"]!= "") {
            $subq .= ($subq!= "")? " AND fd.tourismCode like '%".$parameters["tourismCode"]."%'":"  fd.tourismCode like '%".$parameters["tourismCode"]."%'";
        }
        
        if (isset($parameters["contactNumber"])  && $parameters["contactNumber"]!= "") {
            $subq .= ($subq!= "")? " AND fd.contactNumber like '%".$parameters["contactNumber"]."%'":"  fd.contactNumber like '%".$parameters["contactNumber"]."%'";
        }
        
        
        
        if($subq!= "")
        {
            $subq =  " WHERE ".$subq;
        }
        
       
        
          $sql = "select * from freelance_drivers fd".$subq.$limitq;
        
      
        return $this->runQuery($sql);
    }
    
    function getFreelanceDriversListingCount($parameters = array())
    {
      
       $subq = "";
        
        if (isset($parameters["emiratesID"])  && $parameters["emiratesID"]!= "") {
            $subq .= ($subq!= "")? " AND fd.emiratesID like '%".$parameters["emiratesID"]."%'":"  fd.emiratesID like '%".$parameters["emiratesID"]."%'";
        }
        
        if (isset($parameters["passportNumber"])  && $parameters["passportNumber"]!= "") {
            $subq .= ($subq!= "")? " AND fd.passportNumber like '%".$parameters["passportNumber"]."%'":"  fd.passportNumber like '%".$parameters["passportNumber"]."%'";
        }
        
        if (isset($parameters["drivingLicenseNo"])  && $parameters["drivingLicenseNo"]!= "") {
            $subq .= ($subq!= "")? " AND fd.drivingLicenseNo like '%".$parameters["drivingLicenseNo"]."%'":"  fd.drivingLicenseNo like '%".$parameters["drivingLicenseNo"]."%'";
        }
        if (isset($parameters["fullName"])  && $parameters["fullName"]!= "") {
            $subq .= ($subq!= "")? " AND ( fd.fullName like N'%".$parameters["fullName"]."%'  OR fd.fullName_Arabic like N'%".$parameters["fullName"]."%')":"  ( fd.fullName like N'%".$parameters["fullName"]."%'  OR fd.fullName_Arabic like N'%".$parameters["fullName"]."%')";
        }
        
        if (isset($parameters["tourismCode"])  && $parameters["tourismCode"]!= "") {
            $subq .= ($subq!= "")? " AND fd.tourismCode like '%".$parameters["tourismCode"]."%'":"  fd.tourismCode like '%".$parameters["tourismCode"]."%'";
        }
        
        if (isset($parameters["contactNumber"])  && $parameters["contactNumber"]!= "") {
            $subq .= ($subq!= "")? " AND fd.contactNumber like '%".$parameters["contactNumber"]."%'":"  fd.contactNumber like '%".$parameters["contactNumber"]."%'";
        }
        
        
        
        if($subq!= "")
        {
            $subq =  " WHERE ".$subq;
        }
        
        
        $sql = "select count(fd.id) as 'record' from freelance_drivers fd ".$subq;
        
        $data = $this->runQuery($sql, true);
        return $data["record"];
        
    }
    
    
    function getFreelanceDriverTaskDetails($parameters= array(), $limit=PER_PAGE, $start=0)
    {
        $queryParm = "";
        $limitq = "";
        
        if(isset($parameters["pagination"]) && $parameters["pagination"]== "yes")
        {
            $limitq = "  order by t.completed_date desc offset ".$start." rows fetch next ".$limit ." rows only";
        }
        
        
      
        
        if(isset($parameters["driverID"]) && $parameters["driverID"]!= "")
        {
            $queryParm .= " AND fd.id = ".$parameters["driverID"]."";
        }

        if(isset($parameters["group_id"]) && $parameters["group_id"]!= "")
        {
            $queryParm .= " AND t.group_id= ".$parameters["group_id"]."";
        }
        
       
        
        if(isset($parameters["driver_plate_number"]) && $parameters["driver_plate_number"]!= "")
        {
            $queryParm .=  " AND tsd.plate_number like '%".$parameters["driver_plate_number"]."%'" ;
        }
        
        if(isset($parameters["driver_license_number"]) && $parameters["driver_license_number"]!= "")
        {
            $queryParm .=  " AND fd.drivingLicenseNo like '%".$parameters["driver_license_number"]."%'" ;
        }
        
        
        if (isset($parameters["start_date"]) && $parameters["start_date"]!= "" && isset($parameters["end_date"]) && $parameters["end_date"]!= "") 
        {
            $queryParm .= " AND ( ( convert(datetime, convert(varchar(10), t.completed_date, 102)) >=  convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and  convert(datetime, convert(varchar(10), t.completed_date, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) ))" ;
        }
        
        
        
        
         $sql = "SELECT DISTINCT(t.id), t.list_id, t.task_status, t.start_date_time, t.due_date, t.started_time, t.priority,
        t.waiting_for_audit, t.inspection_type, t.company_id, t.completed_date, t.permit_ID, t.additional_notes,
        ql.list_title, fd.fullName AS 'driverName', fd.id AS 'driverID', ct.type_name, ct.id AS 'category_id',
        tsd.plate_number AS 'safari_driver_plate_number', 
        tsd.driver_license_number AS 'safari_driver_license_number' ,

        (CASE WHEN (t.task_status='completed' )
        THEN (select count(results.id)
        from results , question_extra_option
        where results.task_id= t.id and results.extra_option_id = question_extra_option.id and question_extra_option.value= N'تحذير' ) END) AS 'warnings',
            
        CASE
        		WHEN ct.is_dst_category = 1
        			THEN (
        					CASE
        						WHEN (
        								SELECT Count(vh.id)
        								FROM violation_history vh
        								WHERE vh.task_id = t.id
        								) > 0
        							THEN 'Unmet'
        						ELSE 'Met'
        						END
        					)
        		WHEN t.subvenu_verification_id > 0 THEN (
        		  select subvenue_verification_task.status from subvenue_verification_task where  subvenue_verification_task.task_id =  t.id
        		)
            
        		WHEN t.list_id IS NULL AND  t.record_id >  0 and t.record_type = 'classification_unit'  THEN (
        		  select hh_classification.inspector_status from hh_classification where  hh_classification.id =  t.record_id and t.record_type =   'classification_unit'
        		)
        		WHEN t.list_id IS NULL AND  t.record_id >  0 and t.record_type = 'hh_operator_registration'  THEN (
        		  select hh_operator_registration.inspector_status from hh_operator_registration where  hh_operator_registration.id =  t.record_id and t.record_type =   'hh_operator_registration'
        		)
            
            
        		ELSE (
        				CASE
        					WHEN (
        							SELECT Count(vh.id)
        							FROM violation_history vh
        							WHERE vh.task_id = t.id
        							) > 0
        						THEN 'Violated'
        					ELSE 'Pass'
        					END
        				)
        		END AS 'Result',
 ( select STUFF((SELECT  ',' + (concat( convert(varchar, inspectors.id), ':',inspectors.first_name, ':',convert(varchar, inspectors.employee_id) ))
                        FROM  task_inspectors , inspectors 
                        WHERE task_inspectors.inspectorID= inspectors.id and task_inspectors.taskID= t.id
                        FOR XML PATH('')),1,1,'') ) AS 'inspectors'
            
        FROM tasks t
        INNER JOIN freelance_driver_tasks fdt ON fdt.taskID = t.id
        INNER JOIN freelance_drivers fd ON fd.id = fdt.driverID
        inner JOIN questionnaire_list ql ON ql.id = t.list_id
        inner JOIN company_types ct ON ct.id = ql.category_id
        left join task_safari_driver tsd on tsd.task_id = t.id
        WHERE ( t.task_status = 'completed' OR t.task_status = 'unfinished')
        ".$queryParm.$limitq;
       
        return $this->runQuery($sql);
    }
    
    
    function getFreelanceDriverTaskDetailsCount($parameters = array())
    {
        $queryParm = "";
        $limitq = "";
        if(isset($parameters["pagination"]) && $parameters["pagination"] =="yes" &&  isset($parameters["limit"]) &&  $parameters["limit"]!="" && isset($parameters["start_point"]))
        {
            // $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
            $limitq = " offset ".$parameters["start_point"]." rows fetch next ".$parameters["limit"] ." rows only";
        }
        
        if(isset($parameters["driverID"]) && $parameters["driverID"]!= "")
        {
            $queryParm .= " AND fd.id = ".$parameters["driverID"]."";
        }
        
        
        
        if(isset($parameters["driver_plate_number"]) && $parameters["driver_plate_number"]!= "")
        {
            $queryParm .=  " AND tsd.plate_number like '%".$parameters["driver_plate_number"]."%'" ;
        }
        
        if(isset($parameters["driver_license_number"]) && $parameters["driver_license_number"]!= "")
        {
            $queryParm .=  " AND fd.drivingLicenseNo like '%".$parameters["driver_license_number"]."%'" ;
        }
        
        
        if (isset($parameters["start_date"]) && $parameters["start_date"]!= "" && isset($parameters["end_date"]) && $parameters["end_date"]!= "")
        {
            $queryParm .= " AND ( ( convert(datetime, convert(varchar(10), t.completed_date, 102)) >=  convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and  convert(datetime, convert(varchar(10), t.completed_date, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) ))" ;
        }
        
        if (isset($parameters["group_id"]) && $parameters["group_id"]!="") {
            $queryParm .= " AND  t.group_id = " . $parameters["group_id"] . "";
        }
        
        
        
        
         $sql = "SELECT  count(DISTINCT(t.id)) as 'record'
        FROM tasks t
        INNER JOIN freelance_driver_tasks fdt ON fdt.taskID = t.id
        INNER JOIN freelance_drivers fd ON fd.id = fdt.driverID
        inner JOIN questionnaire_list ql ON ql.id = t.list_id
        inner JOIN company_types ct ON ct.id = ql.category_id
        left join task_safari_driver tsd on tsd.task_id = t.id
        WHERE ( t.task_status = 'completed' OR t.task_status = 'unfinished')
        ".$queryParm;
      
        $data = $this->runQuery($sql, true);
        return $data["record"];
        
    }
    
    
    function getViolationHistoryIDByTaskAndVioaltionID($parameters = array())
    {
        $sql = "SELECT
        vh.id
        FROM violation_history vh , violations v
        WHERE v.id =  vh.violation_id
        AND vh.task_id =  ".$parameters["taskID"]." AND v.violation_code =  '".$parameters["OffenceCode"]."'";
        
        return $this->runQuery($sql, true);
    }
    
    
 }


