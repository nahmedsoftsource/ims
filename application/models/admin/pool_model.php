<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Pool_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }

    ///inspector reports

    function getPoolSetting($id="")
    {
        $data = array();

        if($id!=""){
            $sql = "SELECT ps.* FROM pool_settings ps  WHERE id = ".$id."";
            $data =  $this->runQuery($sql, true);
            if(is_array($data) && count($data)>0)
            {
                $data["activity_codes"] =  $this->getPoolActivityCodes($id);

            }
        }else{

            $sql = "SELECT ps.* FROM pool_settings ps where ps.pool_type !=  'external_pool'";
            $poolData  =  $this->runQuery($sql);
            if(is_array($poolData) && count($poolData)>0)
            {
                foreach ($poolData as $value){
                    $value["activity_codes"] =  $this->getPoolActivityCodes($value["id"]);
                    $data[] = $value;
                }
            }

        }

        return $data;
    }


    function getPoolListing($parameter = array())
    {
        $subq = (isset($parameter["group_id"]) && $parameter["group_id"]!="") ? " WHERE ps.group_id = ".$parameter["group_id"]."":"";
        $sql = "SELECT ps.*  , (select COUNT(id) from pool_activity_codes pac where pac.pool_id = ps.id) as 'ac_count' FROM pool_settings ps ".$subq."";
        return  $this->runQuery($sql);
    }

    function getPoolActivityCodes($id)
    {
        $sql = "SELECT 
                ac.*
                FROM pool_activity_codes pac 
                left join activity_codes ac on ac.id =  pac.activity_id  WHERE pac.pool_state != 3 and pac.pool_id=".$id."";

        return $this->runQuery($sql);
    }


    function getUnUsedActivityCodesInPool($activity_codes, $poolID)
    {
        $sql = "SELECT * FROM pool_activity_codes WHERE activity_id NOT IN(".$activity_codes.") AND pool_id = ".$poolID."";
        return $this->runQuery($sql);
    }

    function getLatestActivityCodes($poolID)
    {
        $sql = "SELECT id, activity_id FROM  pool_activity_codes WHERE pool_state = 0 and 	pool_id = ".$poolID."";
        return $this->runQuery($sql);
    }


    function deleteUnUsedPoolTasks($poolID, $activity_Code, $start_date, $due_date)
    {
        $sql = "DELETE FROM tasks  WHERE   task_status = 'notstarted'  AND is_pool_task = 1  AND poolID = ".$poolID." AND  tasks.id NOT IN (SELECT taskID FROM   task_inspectors WHERE task_inspectors.taskID = tasks.id AND tasks.is_pool_task = 1 )
        AND tasks.company_id IN (SELECT companies.id FROM companies , company_activity_code WHERE  companies.id = company_activity_code.company_id AND company_activity_code.activity_id = ".$activity_Code." )";

        $this->db->query($sql);
    }

    function getActivityCodesWithTaskCounter()
    {
        $sql = "select activity_id , count(id) as 'task_count' from company_activity_code group by company_activity_code.activity_id";

        return $this->runQuery($sql);
    }


    function getPoolReleasedTasks()
    {
        $today_date = date("Y-m-d", time());
           $sql = "SELECT
                t.id AS 'task_id', ti.id AS 'assigned_task', ti.inspectorID, ti.release_date, t.subvenu_verification_id, t.record_id , t.complaintId
                FROM tasks t , task_inspectors ti, pool_settings ps 
                WHERE t.id = ti.taskID
                and ps.id= t.poolID
                and ps.pool_type !=  'external_pool'
                AND t.is_pool_task = 1 AND t.task_status = 'notstarted' AND convert(datetime, convert(varchar(10), ti.release_date, 102))  < '".$today_date."'";

        return $this->runQuery($sql);
    }

    function updatePoolTasksStartEndDate($poolID, $old_start_date, $old_end_date, $new_start_date, $new_due_date)
    {

        $sql = "update tasks set start_date_time = '".$new_start_date."' , due_date = '".$new_due_date."' where is_pool_task = 1 and task_status = 'notstarted' and poolID=".$poolID."";
        $this->db->query($sql);
    }


    function getActivityCompanies($activity_ID, $group_id="")
    {
        $conditionQuery = ($group_id!="")? " AND group_id = ".$group_id."":"";
          $sql = "SELECT company_id FROM company_activity_code WHERE activity_id = ".$activity_ID." and company_id not in (select company_id  from tasks where is_pool_task = 1 and task_status = 'notstarted' and incidentID is null ".$conditionQuery.")";
        return $this->runQuery($sql);
    }

    function searchCompanyForPool($query)
    {
          $sql = "select 
            c.id , c.company_name ,  c.company_name_arabic , (select tasks.id from tasks where c.id =  tasks.company_id  and tasks.is_pool_task=1 offset  0 rows fetch next  1 rows only) as 'task_id'
            from companies c
            where (c.company_name like '%".@$query."%' OR c.company_name_arabic like '%".$query."%') offset  0 rows fetch next  100 rows only";

        return $this->runQuery($sql);


    }

    /*
     * get activity codes which are not assigned to pool
     * 2016-09-06
     * **/
    function getFreeActivityCodesForPool($parameters = array())
    {
        $subQuery = (isset($parameters["group_id"]) && $parameters["group_id"]!="") ? " AND  ps.group_id = ".$parameters["group_id"]."":"";
        $sql = "select * from activity_codes where id not in (SELECT 
                    pac.activity_id
                    FROM pool_activity_codes pac  , pool_settings ps 
                    WHERE 
                    ps.id = pac.pool_id ".$subQuery." )";
        return $this->runQuery($sql);
    }

    function getRandomListID($groupID){
        $sql = "SELECT top 1 id  FROM company_types  
            WHERE group_id = ".$groupID."
            ORDER BY RAND()";

        return $this->runQuery($sql, true);
    }

    function getAllNotStartedTasksRecord($poolID)
    {
        $notStartedTasks = 0;
        $sql = "select count(id) as 'record' from tasks where is_pool_task = 1 and poolID = ".$poolID."
        and (task_status = 'notstarted' or  tasks.task_status='started')";
        $data = $this->runQuery($sql, true);

        if(isset($data["record"]) && $data["record"] > 0 ){
            $notStartedTasks = $data["record"];
        }
        return $notStartedTasks;
    }
    
    
    function getPoolTasksGeneralReport($parameters = array())
    {
       
        
        
        $result = array();
        
        $limitq="";
        $subq="";
        
        if (isset($parameters["limit"]) && isset($parameters["start"])){
            $limitq = " offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";
            
        }
        
        if(isset($parameters["from_date"]) && $parameters["from_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102))";
            
        }

        if(isset($parameters["to_date"]) && $parameters["to_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))";
            
        }
        
        if(isset($parameters["type"]) && $parameters["type"]=="complaint_pool")
        {
            $subq.= " AND t.complaintId > 0 ";
        }
        
        if(isset($parameters["type"]) && $parameters["type"]=="subvenue_pool")
        {
            $subq.= " AND t.subvenu_verification_id > 0 ";
        }
        
        if(isset($parameters["type"]) && $parameters["type"]=="classification_pool")
        {
            $subq.= " AND t.record_id > 0 AND  t.record_type = 'classification_unit'";
        }

        if(isset($parameters["type"]) && $parameters["type"]=="operator_registration")
        {
            $subq.= " AND t.record_id > 0 AND  t.record_type = 'operator_registration'";
        }
        
        if(isset($parameters["group_id"]) && $parameters["group_id"]!="" )
        {
            $subq.= " AND t.group_id = ".$parameters["group_id"]."";
        }

        if(isset($parameters["task_status"]) && $parameters["task_status"]!="" )
        {
            $subq.= " AND t.task_status = '".$parameters["task_status"]."'";
        }

        if(isset($parameters["status"]) && $parameters["status"]!="" )
        {
          if($parameters["status"] ==  "notgrabbed")
          {
              
              $subq.= " and ti.book_datetime IS  NULL ";
          } 
          else if($parameters["status"] ==  "grabbed")
          {
              $subq.= " and ti.book_datetime IS NOT NULL AND t.task_status !=  'completed'";
          }
          else if($parameters["status"] ==  "completed")
          {
              $subq.= " AND t.task_status =  'completed'";
          }
        }
        
        
         $sql = "select 
            t.id, t.task_status , t.company_id, t.complaintId ,   t.subvenu_verification_id , t.record_id, t.record_type, 
            t.created_datetime, t.start_date_time, t.completed_date, ti.book_datetime, ti.grab_time,  t.due_date,  c.company_name, c.license_info,
            ( select STUFF((SELECT  ',' + (concat( convert(varchar, inspectors.id), ':',inspectors.first_name, ':',convert(varchar, inspectors.employee_id) ))
            FROM  task_inspectors , inspectors 
            WHERE task_inspectors.inspectorID= inspectors.id and task_inspectors.taskID= t.id
            FOR XML PATH('')),1,1,'') ) AS 'inspectors'
            from tasks  t
            left join companies c on c.id= t.company_id
            left join task_inspectors ti on ti.taskID =  t.id
            left join pool_settings ps on ps.id =  t.poolID
            where t.is_pool_task =  1  and ps.pool_type = 'external_pool' ".$subq." order by t.created_datetime desc  ".$limitq;
      
        
       $result =  $this->runQuery($sql);
       
       return $result;
    }
    
    function getPoolTasksGeneralReportCount($parameters = array())
    {
        
        $result = array();
        $records  =  0;   
     
        $subq="";
        
      
        
        if(isset($parameters["from_date"]) && $parameters["from_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102))";
            
        }
        
        if(isset($parameters["to_date"]) && $parameters["to_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))";
            
        }
        
        if(isset($parameters["type"]) && $parameters["type"]=="complaint_pool")
        {
            $subq.= " AND t.complaintId > 0 ";
        }
        
        if(isset($parameters["type"]) && $parameters["type"]=="subvenue_pool")
        {
            $subq.= " AND t.subvenu_verification_id > 0 ";
        }
        
        if(isset($parameters["type"]) && $parameters["type"]=="classification_pool")
        {
            $subq.= " AND t.record_id > 0 AND  t.record_type = 'classification_unit'";
        }
        
        if(isset($parameters["type"]) && $parameters["type"]=="operator_registration")
        {
            $subq.= " AND t.record_id > 0 AND  t.record_type = 'operator_registration'";
        }
        
        
        if(isset($parameters["group_id"]) && $parameters["group_id"]!="" )
        {
            $subq.= " AND t.group_id = ".$parameters["group_id"]."";
        }
        
        if(isset($parameters["task_status"]) && $parameters["task_status"]!="" )
        {
            $subq.= " AND t.task_status = '".$parameters["task_status"]."'";
        }
        
        if(isset($parameters["status"]) && $parameters["status"]!="" )
        {
            if($parameters["status"] ==  "notgrabbed")
            {
                
                $subq.= " and ti.book_datetime IS  NULL ";
            }
            else if($parameters["status"] ==  "grabbed")
            {
                $subq.= " and ti.book_datetime IS NOT NULL AND t.task_status !=  'completed'";
            }
            else if($parameters["status"] ==  "completed")
            {
                $subq.= " AND t.task_status =  'completed'";
            }
        }
        
        
         $sql = "select
             count(t.id) as 'record'
            from tasks  t
            left join companies c on c.id= t.company_id
            left join task_inspectors ti on ti.taskID =  t.id
            left join pool_settings ps on ps.id =  t.poolID
            where t.is_pool_task =  1  and ps.pool_type = 'external_pool' ".$subq;
      
      
        
        
        $result =  $this->runQuery($sql, true);
        
        if(isset($result["record"]) && $result["record"]!= "")
        {
            $records = $result["record"];
        }
        
        return $records;
    }
    
    function getPoolSumaryReport($parameters)
    {  
        $subq="";
        
        if(isset($parameters["start_date"]) && $parameters["start_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))";
            
        }
        
        if(isset($parameters["end_date"]) && $parameters["end_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102))";
            
        }

        if(isset($parameters["inspector_id"]) && $parameters["inspector_id"]!="" && $parameters["inspector_id"] > 0)
        {
            $subq.= " and ti.inspectorID = ".$parameters["inspector_id"]."";
            
        }
        
        if(isset($parameters["group_id"]) && $parameters["group_id"]!="" )
        {
            $subq.= " AND t.group_id = ".$parameters["group_id"]."";
        }
        

        
        
         $sql = "SELECT 
            	CASE 
            	WHEN t.subvenu_verification_id > 0 THEN 'Subvenue Verification'
            	WHEN t.complaintId > 0 THEN 'Complaint'
            	WHEN t.record_id > 0 AND t.record_type = 'operator_registration' THEN 'Operator registration'
            	END AS [label],
            	COUNT(*) AS [value]
            	FROM 
            	[tasks] t
            	JOIN 
            	pool_settings ps ON ps.id = t.poolID
            
            	left join task_inspectors ti on ti.taskID  = t.id
            	WHERE 
            	ps.pool_type = 'external_pool' ".$subq."
            	AND (
            	t.subvenu_verification_id > 0 OR 
            	t.complaintId > 0 OR 
            	(t.record_id > 0 AND t.record_type = 'operator_registration')
            	)
            	GROUP BY 
            	CASE 
            	WHEN t.subvenu_verification_id > 0 THEN 'Subvenue Verification'
            	WHEN t.complaintId > 0 THEN 'Complaint'
            	WHEN t.record_id > 0 AND t.record_type = 'operator_registration' THEN 'Operator registration'
            	END;";
     
        /*
        $sql = "SELECT 
                CASE 
                    WHEN t.subvenu_verification_id > 0 THEN 'Subvenue Verification'
                    WHEN t.complaintId > 0 THEN 'Complaint'
                    WHEN t.record_id > 0 AND t.record_type = 'operator_registration' THEN 'Operator registration'
                    WHEN t.record_id > 0 AND t.record_type = 'classification_unit' THEN 'Unit Classification'
                    ELSE 'Other'
                END AS [label],
                COUNT(*) AS [value]
            FROM 
                [tasks] t
            JOIN 
                pool_settings ps ON ps.id = t.poolID
            WHERE 
                ps.pool_type = 'external_pool'  ".$subq."
            GROUP BY 
                CASE 
                    WHEN t.subvenu_verification_id > 0 THEN 'Subvenue Verification'
                    WHEN t.complaintId > 0 THEN 'Complaint'
                    WHEN t.record_id > 0 AND t.record_type = 'operator_registration' THEN 'Operator registration'
                    WHEN t.record_id > 0 AND t.record_type = 'classification_unit' THEN 'Unit Classification'
                    ELSE 'Other'
                END;";
        */
        return $this->runQuery($sql);
        
        
        
    }
    
    function getPoolDailySumaryReport($parameters)
    {
       
        $subq="";
        
        if(isset($parameters["start_date"]) && $parameters["start_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))";
            
        }
        
        if(isset($parameters["end_date"]) && $parameters["end_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102))";
            
        }
        if(isset($parameters["group_id"]) && $parameters["group_id"]!="" )
        {
            $subq.= " AND t.group_id = ".$parameters["group_id"]."";
        }
        
        
        
        if(isset($parameters["inspector_id"]) && $parameters["inspector_id"]!="" && $parameters["inspector_id"] > 0)
        {
            $subq.= " and ti.inspectorID = ".$parameters["inspector_id"]."";
            
        }
        
        
        
         $sql = "	SELECT 
                CONVERT(DATE, t.created_datetime) AS Date,
                SUM(CASE WHEN t.subvenu_verification_id > 0 THEN 1 ELSE 0 END) AS Sub_Venu,
                SUM(CASE WHEN t.complaintId > 0 THEN 1 ELSE 0 END) AS Complaint,
                SUM(CASE WHEN t.record_id > 0 AND t.record_type = 'operator_registration' THEN 1 ELSE 0 END) AS Operator,
              
                COUNT(*) AS Total_Count
            FROM 
                [tasks] t
            JOIN 
                pool_settings ps ON ps.id = t.poolID
            left join task_inspectors ti on ti.taskID =  t.id 
            WHERE 
                ps.pool_type = 'external_pool'  ".$subq."
            
            GROUP BY 
                CONVERT(DATE, t.created_datetime)
            ORDER BY 
                Date;";
     
        
        return $this->runQuery($sql);
        
        
        
    }
    
    function getTotalSubVenuePoolTasksSummary($parameters)
    {
        $subq="";
        
        if(isset($parameters["start_date"]) && $parameters["start_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))";
            
        }
        
        if(isset($parameters["end_date"]) && $parameters["end_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102))";
            
        }
        
        if(isset($parameters["inspector_id"]) && $parameters["inspector_id"]!="" && $parameters["inspector_id"] > 0)
        {
            $subq.= " and ti.inspectorID = ".$parameters["inspector_id"]."";
            
        }
        
        if(isset($parameters["group_id"]) && $parameters["group_id"]!="" )
        {
            $subq.= " AND t.group_id = ".$parameters["group_id"]."";
        }
        
        
        $sql = "	SELECT 
               COUNT(t.id) AS Total_Tasks,
        	isnull ( SUM(CASE WHEN ti.taskID IS NULL THEN 1 ELSE 0 END) ,0)AS Total_Ungrabbed,
        	isnull ( SUM(CASE WHEN ti.taskID IS NOT NULL THEN 1 ELSE 0 END), 0) AS Total_Grabbed,
        	isnull(SUM(CASE WHEN t.task_status = 'completed' THEN 1 ELSE 0 END), 0) AS Total_Completed,
        	isnull( AVG(CASE 
        		WHEN ti.taskID IS NOT NULL THEN DATEDIFF(MINUTE, t.created_datetime, ti.book_datetime) 
        		ELSE 0 
        		END) , 0)AS Average_Grabbed_Time,
        	isnull(AVG(CASE 
        		WHEN t.task_status = 'completed' AND ti.book_datetime IS NOT NULL THEN DATEDIFF(MINUTE, ti.book_datetime, t.completed_date)
        		ELSE 0 
        		END), 0) AS Average_Completed_Time
            
            FROM 
                [tasks] t
            LEFT JOIN 
                pool_settings ps ON ps.id = t.poolID
            LEFT JOIN 
                task_inspectors ti ON ti.taskID = t.id
            WHERE 
                ps.pool_type = 'external_pool'
                AND t.subvenu_verification_id > 0 ".$subq."";
        
        return $this->runQuery($sql, true);
        
        
        
    }
    
    function getTotalComplaintPoolTasksSummary($parameters)
    {
        $subq="";
        
        if(isset($parameters["start_date"]) && $parameters["start_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))";
            
        }
        
        if(isset($parameters["end_date"]) && $parameters["end_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102))";
            
        }
        
        if(isset($parameters["inspector_id"]) && $parameters["inspector_id"]!="" && $parameters["inspector_id"] > 0)
        {
            $subq.= " and ti.inspectorID = ".$parameters["inspector_id"]."";
            
        }
        
        if(isset($parameters["group_id"]) && $parameters["group_id"]!="" )
        {
            $subq.= " AND t.group_id = ".$parameters["group_id"]."";
        }
        
        
        $sql = "	SELECT
              COUNT(t.id) AS Total_Tasks,
	isnull ( SUM(CASE WHEN ti.taskID IS NULL THEN 1 ELSE 0 END) ,0)AS Total_Ungrabbed,
	isnull ( SUM(CASE WHEN ti.taskID IS NOT NULL THEN 1 ELSE 0 END), 0) AS Total_Grabbed,
	isnull(SUM(CASE WHEN t.task_status = 'completed' THEN 1 ELSE 0 END), 0) AS Total_Completed,
	isnull( AVG(CASE 
		WHEN ti.taskID IS NOT NULL THEN DATEDIFF(MINUTE, t.created_datetime, ti.book_datetime) 
		ELSE 0 
		END) , 0)AS Average_Grabbed_Time,
	isnull(AVG(CASE 
		WHEN t.task_status = 'completed' AND ti.book_datetime IS NOT NULL THEN DATEDIFF(MINUTE, ti.book_datetime, t.completed_date)
		ELSE 0 
		END), 0) AS Average_Completed_Time
            
            FROM
                [tasks] t
            LEFT JOIN
                pool_settings ps ON ps.id = t.poolID
            LEFT JOIN
                task_inspectors ti ON ti.taskID = t.id
            WHERE
                ps.pool_type = 'external_pool'
                AND t.complaintId > 0 ".$subq."";
        
        return $this->runQuery($sql, true);
        
        
        
    }
    
    function getTotalUnitClassificationPoolTasksSummary($parameters)
    {
        $subq="";
        
        if(isset($parameters["start_date"]) && $parameters["start_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))";
            
        }
        
        if(isset($parameters["end_date"]) && $parameters["end_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102))";
            
        }
        
        if(isset($parameters["inspector_id"]) && $parameters["inspector_id"]!="" && $parameters["inspector_id"] > 0)
        {
            $subq.= " and ti.inspectorID = ".$parameters["inspector_id"]."";
            
        }
        
        if(isset($parameters["group_id"]) && $parameters["group_id"]!="" )
        {
            $subq.= " AND t.group_id = ".$parameters["group_id"]."";
        }
        
        $sql = "	SELECT
                COUNT(t.id) AS Total_Tasks,
	isnull ( SUM(CASE WHEN ti.taskID IS NULL THEN 1 ELSE 0 END) ,0)AS Total_Ungrabbed,
	isnull ( SUM(CASE WHEN ti.taskID IS NOT NULL THEN 1 ELSE 0 END), 0) AS Total_Grabbed,
	isnull(SUM(CASE WHEN t.task_status = 'completed' THEN 1 ELSE 0 END), 0) AS Total_Completed,
	isnull( AVG(CASE 
		WHEN ti.taskID IS NOT NULL THEN DATEDIFF(MINUTE, t.created_datetime, ti.book_datetime) 
		ELSE 0 
		END) , 0)AS Average_Grabbed_Time,
	isnull(AVG(CASE 
		WHEN t.task_status = 'completed' AND ti.book_datetime IS NOT NULL THEN DATEDIFF(MINUTE, ti.book_datetime, t.completed_date)
		ELSE 0 
		END), 0) AS Average_Completed_Time
            
            FROM
                [tasks] t
            LEFT JOIN
                pool_settings ps ON ps.id = t.poolID
            LEFT JOIN
                task_inspectors ti ON ti.taskID = t.id
            WHERE
                ps.pool_type = 'external_pool'
                 AND t.record_id  > 0 and t.record_type = 'classification_unit'  ".$subq."";
        
        return $this->runQuery($sql, true);
        
        
        
    }
    
    function getTotalOperatorRegistrationPoolTasksSummary($parameters)
    {
        $subq="";
        
        if(isset($parameters["start_date"]) && $parameters["start_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))";
            
        }
        
        if(isset($parameters["end_date"]) && $parameters["end_date"]!="")
        {
            $subq.= " AND  convert(datetime, convert(varchar(10), t.created_datetime, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102))";
            
        }
        
        if(isset($parameters["inspector_id"]) && $parameters["inspector_id"]!="" && $parameters["inspector_id"] > 0)
        {
            $subq.= " and ti.inspectorID = ".$parameters["inspector_id"]."";
            
        }
        
        if(isset($parameters["group_id"]) && $parameters["group_id"]!="" )
        {
            $subq.= " AND t.group_id = ".$parameters["group_id"]."";
        }
        
        
        $sql = "	SELECT
               COUNT(t.id) AS Total_Tasks,
	isnull ( SUM(CASE WHEN ti.taskID IS NULL THEN 1 ELSE 0 END) ,0)AS Total_Ungrabbed,
	isnull ( SUM(CASE WHEN ti.taskID IS NOT NULL THEN 1 ELSE 0 END), 0) AS Total_Grabbed,
	isnull(SUM(CASE WHEN t.task_status = 'completed' THEN 1 ELSE 0 END), 0) AS Total_Completed,
	isnull( AVG(CASE 
		WHEN ti.taskID IS NOT NULL THEN DATEDIFF(MINUTE, t.created_datetime, ti.book_datetime) 
		ELSE 0 
		END) , 0)AS Average_Grabbed_Time,
	isnull(AVG(CASE 
		WHEN t.task_status = 'completed' AND ti.book_datetime IS NOT NULL THEN DATEDIFF(MINUTE, ti.book_datetime, t.completed_date)
		ELSE 0 
		END), 0) AS Average_Completed_Time
            
            FROM
                [tasks] t
            LEFT JOIN
                pool_settings ps ON ps.id = t.poolID
            LEFT JOIN
                task_inspectors ti ON ti.taskID = t.id
            WHERE
                ps.pool_type = 'external_pool'
                 AND t.record_id  > 0 and t.record_type = 'operator_registration'  ".$subq."";
        
        return $this->runQuery($sql, true);
        
        
        
    }
    
    
    function getListofunFinishedPoolTasks($parameters = array())
    {
        $subq = "";
        if(isset($parameters["group_id"]) && $parameters["group_id"]!="" )
        {
            $subq.= " AND t.group_id = ".$parameters["group_id"]."";
        }
        
        
        $sql = "SELECT
                ti.id,  
                t.start_date_time, 
                t.due_date, 
                ti.book_datetime,
            	t.complaintId,
            	t.subvenu_verification_id,
            	t.record_id,
            	t.record_type,
            	ti.inspectorID,
            	i.first_name [inspector_name],  
            	i.hos_id,
            	c.company_name ,
            	c.license_info,
            	 hos.full_name [hos_name],
            	 hos.email [hos_email],
            	DATEDIFF(HOUR, ti.book_datetime, GETDATE() ) AS time_difference,
            	DATEDIFF(MINUTE, ti.book_datetime, GETDATE()) AS time_difference_minutes
            FROM 
                tasks t
                inner   JOIN task_inspectors ti ON t.id = ti.taskID
            	inner  join inspectors i on i.id =  ti.inspectorID
            	inner join companies c on c.id =  t.company_id
            	inner join inspection_hos hos on hos.id =  i.hos_id
            WHERE 
                t.is_pool_task = 1  ".$subq."
                AND t.task_status = 'notstarted'
            	AND DATEDIFF(HOUR, ti.book_datetime, GETDATE() ) >= (select general_setting.setting_value from general_setting where general_setting.setting_key =  'external_pool_notification')";
                    
        
        return $this->runQuery($sql);
    }
     
}
?>