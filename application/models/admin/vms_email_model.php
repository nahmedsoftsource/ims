<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Vms_email_model extends Sql_model
{
	function __construct()
	{
		parent::__construct();
	}	
	
	
	/******************************.................General Functions.............................***********************/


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
                $sql = "SELECT   v.violation_code, v.violation_id, v.violation_name, v.violation_name_arabic, vh.result_id, i.first_name, i.employee_id, i.id as 'inspectorID'
                        FROM violation_history vh
                        LEFT JOIN violations v on v.id = vh.violation_id
                        LEFT JOIN inspectors i on i.id= vh.inspector_id
                        where vh.task_id IN (SELECT taskID FROM hh_task_packages WHERE packageID =".$hh_packageTask["packageID"].")";
                $data = $this->runQuery($sql);
            }
        }
        else
        {
            /*
             * Description : to get the td amount from result table (changed by amolakh)
             * Date : 25-01-2017
             */

            $sql = "SELECT   v.violation_code, v.violation_id ,  v.violation_name , v.violation_name_arabic ,  vh.result_id , r.td_amount  , i.first_name , i.employee_id , i.id as 'inspectorID'
        FROM violation_history vh
        LEFT JOIN violations v ON v.id = vh.violation_id
        LEFT JOIN inspectors i on i.id= vh.inspector_id
        LEFT JOIN results r ON vh.result_id = r.id where vh.task_id = ".$taskID."";

            //GROUP BY  v.violation_code ,  v.violation_id,  v.violation_name, v.violation_name_arabic, i.first_name, i.employee_id, i.id

            $data = $this->runQuery($sql);


        }



       if(is_array($data) && count($data)>0)
        {
            foreach($data as $value)
            {
                $value['media']  = array();

                if(!isset($value["td_amount"])){
                    $value["td_amount"]="";
                }

                if($value["result_id"]!=""){
                    $value['media'] =  $this->getViolationMedia($value["result_id"]);
                }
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

    function getResultIDAndAmountByViolation($violationCode, $taskID)
    {
        $sql = "select 
            r.id , r.td_amount
            from  violation_history vh , results r , violations v
            where vh.result_id =  r.id and vh.violation_id =  v.id
            and vh.task_id = ".$taskID."  and v.violation_code =  ".$violationCode."";

        return $this->runQuery($sql, true);

    }


    function getViolationMedia($resultID )
    {

        $sql = "SELECT
        tm.media_path, tm.media_type
        FROM user_uploaded_media  um
        left join tourism_media tm on tm.id = um.media_id
        where um.result_id = ".$resultID."";

        return $this->runQuery($sql);
    }

    function  getTaskDetailByID($id, $activity_flag = true)
    {
        $data = array();

        $sql = "select t.id as 'task_id', t.externalNotes, t.TotalAmount, t.completed_date,
                c.contact_provider_name, c.contact_designation, c.contact_provided_by,
                 c.pro_contact_no, c.license_info,  c.company_name, c.company_name_arabic, 
                 it.ins_type_id, c.id as 'company_id', c.alternativeNumber,ct.is_dst_category

                from tasks t
                left join companies c on c.id =  t.company_id
                left join inspection_types it on it.id = t.inspection_type_id
                left join questionnaire_list ql on ql.id= t.list_id
                left join company_types ct on ct.id= ql.category_id
               where t.id =  ".$id."";
        $data =  $this->runQuery($sql, true);

        if(is_array($data) &&  count($data)>0 && $activity_flag)
        {
            $data["activity_codes"] =  $this->getActivityCodeByCompanyID($data["company_id"]);
            $data["inspector"] = $this->get_table_colums("task_inspectors", "inspectorID", " WHERE taskID = ".$data["task_id"]."", true);

        }

        return $data;

    }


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

/*
    function  getHHViolationAndPermitsByPackageID($packageID, $task_id)
    {
        $sql = "SELECT 
              t.id AS 'taskID',
              t.completed_date,
              ep.permitID,
              
              ( select STUFF((SELECT DISTINCT ',' + (convert(varchar, v.violation_code))
                        FROM  violation_history vh, violations v  , tasks t 
                        WHERE  v.id = vh.violation_id  AND vh.task_id = t.id and vh.task_id =  ".$task_id."
                        FOR XML PATH('')),1,1,'') ) AS 'violations'
            
              
            FROM
              hh_task_packages hhp,
              tasks t,
              e_permits ep 
            WHERE hhp.taskID = t.id 
              AND t.permit_ID = ep.id 
              AND hhp.packageID = ".$packageID." ";
        return $this->runQuery($sql);


    }*/
	function  getHHViolationAndPermitsByPackageID($packageID, $task_id)
    {
        /*$taskQuery = " select taskID from hh_task_packages  where packageID = ".$packageID."";
		$taskPackage = $this->runQuery($taskQuery);
		$tasksIDs="";
		if(is_array($taskPackage) && count($taskPackage) >0){
			foreach($taskPackage as $tpkg){
				$tasksIDs.= ($tasksIDs!="")?",".$tpkg["taskID"]:$tpkg["taskID"];
			}
		}
		
		if($tasksIDs=="")
		{
			$tasksIDs=$task_id;
		}
		
		
		$sql = "SELECT 
              t.id AS 'taskID',
              t.completed_date,
              ep.permitID,
              
              ( select STUFF((SELECT DISTINCT ',' + (convert(varchar, v.violation_code))
                        FROM  violation_history vh, violations v  , tasks t 
                        WHERE  v.id = vh.violation_id  AND vh.task_id = t.id and vh.task_id in (  ".$tasksIDs.")
                        FOR XML PATH('')),1,1,'') ) AS 'violations'
            
              
            FROM
              hh_task_packages hhp,
              tasks t,
              e_permits ep 
            WHERE hhp.taskID = t.id 
              AND t.permit_ID = ep.id 
              AND hhp.packageID = ".$packageID." ";
        return $this->runQuery($sql);*/
		
		$result = array();
		$sql = "SELECT 
              t.id AS 'taskID',
              t.completed_date,
              ep.permitID
             
              
            FROM
              hh_task_packages hhp,
              tasks t,
              e_permits ep 
            WHERE hhp.taskID = t.id 
              AND t.permit_ID = ep.id 
              AND hhp.packageID = ".$packageID."";
			  
			 $data =  $this->runQuery($sql);
			 
			 if(is_array($data) && count($data)>0){
				 foreach($data as $value){
					 
					 $value["violations"] ="";
					 $permitViolation = " select STUFF((SELECT DISTINCT ',' + (convert(varchar, v.violation_code))
                        FROM  violation_history vh, violations v  , tasks t 
                        WHERE  v.id = vh.violation_id  AND vh.task_id = t.id and vh.task_id  = ".$value["taskID"]."
                        FOR XML PATH('')),1,1,'')  as 'violation'";
						$permitViolationData =  $this->runQuery($permitViolation , true);
						if(isset($permitViolationData["violation"]) && $permitViolationData["violation"]!=""){
							$value["violations"] = $permitViolationData["violation"];
						}
					 $result[] = $value;
				 }
			 }
			 
			 return $result;
			  


    }

    function getTaskMetUnmetHistory($taskID="")
    {
        if(isset($taskID) && $taskID!="" && is_numeric($taskID))
        {
            $sql = "select 
                q.question_desc, q.question_desc_en, ct.name, ct.name_arabic, qeo.value
                from results r
                left join question_extra_option qeo  on qeo.id= r.extra_option_id
                left join question_options qo on qo.id= qeo.option_id
                left join questions q on q.id= qo.question_id
                left join classification_categories ct on ct.id= q.classification_category_id
                where r.task_id= ".$taskID."";
            return $this->runQuery($sql);

        }else
        {
            return false;
        }

    }

    function getTaskUnmetHistory($taskID="")
    {
        if(isset($taskID) && $taskID!="" && is_numeric($taskID))
        {
            $sql = "SELECT 
                    vh.violationAmount, q.question_desc,q.question_desc_en,  ccl.name,ccl.name_arabic
                    FROM violation_history vh, results r, questions q , classification_categories ccl 
                    WHERE q.id= vh.question_id
                    AND vh.result_id = r.id
                    and ccl.id= q.classification_category_id
                    AND vh.task_id= ".$taskID." order by ccl.id asc ";
            return $this->runQuery($sql);

        }else
        {
            return false;
        }

    }

    function getDSTFollowUpDays()
    {
        $followupDays = 30;
        $sql = "select 
        clc.id, clc.followup_days, ql.list_title
        from checklist_configurations clc 
        left join questionnaire_list ql on ql.id= clc.checklist_id
        left join company_types ct on ct.id= ql.category_id WHERE ct.is_dst_category=1 ";

        $data= $this->runQuery($sql, true);

        if(isset($data["followup_days"]) && $data["followup_days"]!="" && is_numeric($data["followup_days"]))
        {
            $followupDays= $data["followup_days"];
        }

        return $followupDays;
    }


    function getViolationEmailConfigListing()
    {
        $sql = "SELECT 
            id,email_address,
             ( select STUFF((SELECT  ',' + (concat('(', convert(varchar, v.violation_code), ')', v.violation_name ))
                        FROM vms_email_violation_listing vevl , violations v  
                        WHERE vevl.vms_email_id= vms_e.id 
                        and v.id = vevl.violation_id
                        FOR XML PATH('')),1,1,'') ) AS 'violationListing'
            FROM vms_email_config vms_e";

        return $this->runQuery($sql);
    }

}
?>