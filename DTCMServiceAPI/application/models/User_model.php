<?php
class User_model extends Sql_model
{
	function __construct()
	{
		parent::__construct();
	}	
	
	
	/******************************.................General Functions.............................***********************/
	
	//...............................check user is present b id and email
	function checkIsUserPresent($column , $value)
	{
		$sql = "SELECT id FROM users WHERE $column = '".$value."'";
		$result = $this->runQuery($sql, true);
		if(is_array($result) && count($result)>0)
		{
			return $result['id'];
		}
		else
		return false;
	}
	
	//...............................check user account status
	function checkAccountStatus($userId)
	{
		$sql = "SELECT user_id FROM users WHERE user_id = $userId AND user_status = 'ACTIVE'";
		return  $this->runQuery($sql, true);
		
	}
	//...............................get colums
	function getColumnValue($table, $column, $subq)
	{
	 	$sql = "select ".$column." from ".$table.$subq;
		return $this->runQuery($sql, true);
	}
	
	
	
	//...............................get user data by id
	function getUserDetailById($userId)
	{
		 $sql = "SELECT 
			  *
			FROM
			  users u 
			WHERE u.id = ".$userId."";
  		return  $this->runQuery($sql, true);			
	}
	
	//...............................login user
	function loginUser($username, $user_password)
	{

		  $sql = "SELECT u.uuid as id, u.email, u.username, u.role , u.display_name FROM users u WHERE u.username = '".$username."' AND u.password = md5('".$user_password."')";
		 return $this->runQuery($sql, true);
	}

    function loginInspector($username, $password)
    {
        $result = array();
        $this->db->select("id , uuid , first_name , last_name , contact_no, contact_no, role_id , username , status,  inactive_sdate, inactive_edate , inactive_note, is_active");
        $this->db->from('inspectors');
        $this->db->where( array("username" => $username, "password"=>md5($password)));
        $data =  $this->db->get()->row_array();
        if(is_array($data) && count($data)>0)
        {
            $result =  $this->getInspectordetailById($data["id"]);
            $result["assigned_categories"] = $this->getInspectorAssignedCategories($data["id"]);
            $result["checklist_configuration"] = $this->getConfigurationSetting();
            $result["task_radius"] = $this->getTaskRadius();

        }

        return $result;
    }


    function getInspectordetailById($id)
    {

        $result = array();
         $sql = "SELECT
            i.id,
            i.uuid ,
            i.address,
            i.contact_no,
            i.email,
            i.status,
            i.first_name AS 'full_name',
            i.username,
            i.latitude,
            i.longitude,
            ins_hos.full_name AS 'hos_name',
            ins_hos.mobile_no AS 'hos_contact_no',
            ins_hos.email AS 'hos_email',
            j.jobTitle as 'job',
             i.employee_id,
             i.inactive_sdate,
             i.inactive_edate,
             i.inactive_note,
             i.active_lang,
             i.is_active,
            STUFF((SELECT ',' + (g.group_name)
				FROM groups g , assigned_group ag
				WHERE  g.id =  ag.group_id and ag.inspector_id = 24
				FOR XML PATH('')),1,1,'') AS 'shift'
            FROM
            inspectors i

            LEFT JOIN inspection_hos ins_hos ON ins_hos.id = i.hos_id
            LEFT JOIN jobs j on j.id = i.job_id


            WHERE i.id=".$id."";

        $result =  $this->runQuery($sql, true);
        $result["assigned_categories"] = $this->getInspectorAssignedCategories($id);
        $result["checklist_configuration"] = $this->getConfigurationSetting();
        $result["is_pool"] = $this->checkIfPoolExists();
        $result["task_radius"] = $this->getTaskRadius();
        return $result;
    }


    function checkIfPoolExists()
    {
        $pool_count = 0;
        $sql = "SELECT count(id)  as 'pool_count' FROM pool_settings";
        $data = $this->runQuery($sql, true);

        if(isset($data["pool_count"]) && $data["pool_count"] > 0){
            $pool_count =  $data["pool_count"];
        }

        return $pool_count;
    }
    function getInspectorAssignedCategories($inspectorID){
        /*$sql = "SELECT GROUP_CONCAT(iac.categoryID) as 'assigned_categories' FROM inspector_assigned_categories iac WHERE iac.inspectorID = ".$inspectorID."";*/
        $sql     = "select 
            STUFF((SELECT ',' + (convert(varchar,iac.categoryID))
            FROM  inspector_assigned_categories  iac
            WHERE  iac.inspectorID =  ".$inspectorID."
            FOR XML PATH('')),1,1,'') AS 'assigned_categories'";

        $data =  $this->runQuery($sql, true);

        return $data["assigned_categories"];
    }

    function getInspectorTaskLists($parameters = array())
    {
        $result = array();
        $areaQuery = "";
        $areaCondition = "";
        $areaColums = "";
        $zoneCondition="";
        $zoneQ="";
        $zoneColumn="";
        $conditionQuery = "  order by t.due_date, t.priority  desc ";
        $dateCondition = " AND   convert(datetime, convert(varchar(10), t.start_date_time, 102))   <=   convert(datetime, convert(varchar(10), '".date('Y-m-d', time())."', 102))  ";


        if(isset($parameters["from_date"]) && $parameters["from_date"]!="" && isset($parameters["to_date"]) && $parameters["to_date"]!="")
        {
            $dateCondition = " AND  convert(datetime, convert(varchar(10), t.due_date, 102))    >=  convert(datetime, convert(varchar(10), '".$parameters["from_date"]."' , 102))  AND   convert(datetime, convert(varchar(10), t.due_date, 102))   <=   convert(datetime, convert(varchar(10), '".$parameters["to_date"]."' , 102)) ";
        }

        if(isset($parameters["order_by"]) && $parameters["order_by"]!="")
        {
            if($parameters["order_by"]=="name" && (isset($parameters["order_lang"]) && $parameters["order_lang"]=="eng")){
                $conditionQuery = " order by  c.company_name  asc ";
            }
            else if($parameters["order_by"]=="name" && (isset($parameters["order_lang"]) && $parameters["order_lang"]=="arabic")){
                $conditionQuery = " order by  c.company_name_arabic  asc ";
            }
            else if($parameters["order_by"]=="date" ){
                $conditionQuery = " order by t.due_date desc ";
            }
        }

        if(isset($parameters["area_id"]) && $parameters["area_id"]!="")
        {

            if($parameters["area_id"] >0)
            {
                $areaCondition = "   AND ats.areaID =  ".$parameters["area_id"]."";
               /* $areaQuery = " left  join area_tasks ats on ats.taskID = t.id
                left  join areas a on a.id= ats.areaID";
                $areaColums= " , c.area_id,  a.area_name, a.area_name_arabic";*/

            }else{
                $areaCondition = " AND ats.id is null";
               // $areaQuery = " left join area_tasks ats on ats.taskID = t.id ";
            }
        }

        if(isset($parameters["assigned_zone_id"]) && $parameters["assigned_zone_id"]!=""){

            $zoneQ = "  inner join zone_tasks zt on zt.taskID = t.id 
                      inner join zone_assignment za on za.id = zt.zoneID
                      inner join zones z on z.id = za.zone_id ";

            $zoneCondition= " AND za.id = ".$parameters["assigned_zone_id"]." ";
            $zoneColumn=" , z.id as 'zone_id', z.zone_status 'parent_zone_status',  za.id as 'zone_assignment_id', z.zone_name, z.zone_name_arabic ";
        }
        else if(isset($parameters["zone_id"]) && $parameters["zone_id"]!=""){

            $zoneQ = "  inner join zone_tasks zt on zt.taskID = t.id 
                      inner join zone_assignment za on za.id = zt.zoneID
                      inner join zones z on z.id = za.zone_id ";

            $zoneCondition= " AND z.id = ".$parameters["zone_id"]." ";
            $zoneColumn=" , z.id as 'zone_id', z.zone_status 'parent_zone_status',  za.id as 'zone_assignment_id', z.zone_name, z.zone_name_arabic ";
        }


        /*   $sql = "SELECT
    DISTINCT(t.id) AS 'task_id',
    ql.list_title,
    ql.id AS 'list_id',
    ct.id as 'category_id',
    t.task_name,
    t.task_notes,
    DATE_FORMAT(t.due_date,
    '%b %d %Y %h:%i %p') AS 'due_date',
    DATE_FORMAT(
      t.start_date_time,
      '%b %d %Y %h:%i %p'
    ) AS 'start_date_time',
    t.priority,
    t.company_id,
    t.task_status,
    t.points_for_company,
    t.points_for_inspector,
    t.inspector_earned_points,
    t.company_earned_points,
    t.created_by,
    it.ins_type_name,
    it.ins_type_name_arb,
    t.inspection_type,
    t.waiting_for_audit,
    t.parent_task_id,
    t.is_pool_task,
    t.is_subvenue_task,
    t.incidentID,
    t.permit_ID,
    t.externalNotes,
    inc.notes AS 'incident_notes',
    inc.comments AS 'incident_comments',
    inc.urgency

  FROM
    tasks t
  LEFT JOIN
    questionnaire_list ql ON ql.id = t.list_id
  LEFT JOIN
      company_types ct on ct.id =  ql.category_id
  LEFT JOIN
    companies c ON c.id = t.company_id
  LEFT JOIN
    task_inspectors ti ON ti.taskID = t.id
  LEFT JOIN
    inspectors i ON i.id = ti.inspectorID
  LEFT JOIN
    inspection_types it ON it.id = t.inspection_type_id
  LEFT JOIN incidents inc ON inc.id  = t.incidentID
  WHERE
    (
      t.task_status != 'completed' AND t.task_status != 'waiting_for_approval' AND t.task_status != 'unfinished'
    ) AND  (i.id = ".$inspector_id."  AND t.id not in (select taskID from inspection_notes where taskID = t.id AND  inspectorID = ".$inspector_id.")) AND  DATE(t.start_date_time) <=  '".date('Y-m-d', time())."' order by t.due_date, t.priority  desc";
*/

                 $sql = "SELECT
              DISTINCT(t.id) AS 'task_id',
              ql.list_title,
              ql.id AS 'list_id',
              ct.id as 'category_id',
              t.task_name,
              t.task_notes,
                
              CONVERT(VARCHAR(19),t.due_date) as 'due_date',
			  CONVERT(VARCHAR(19),t.start_date_time) as 'start_date_time',
			   t.due_date,
              t.priority,
              t.company_id,
              t.task_status,
              t.points_for_company,
              t.points_for_inspector,
              t.inspector_earned_points,
              t.company_earned_points,
              t.created_by,
              it.ins_type_name,
              it.ins_type_name_arb,
              t.inspection_type_id,
              t.inspection_type,
              t.waiting_for_audit,
              t.parent_task_id,
              t.is_pool_task,
              t.is_subvenue_task,
              t.incidentID,
              t.permit_ID,
              t.externalNotes,
               t.is_dnrd_task,
               t.complaintId,
               t.questions_mandatory,
               t.record_id,
               t.record_type,
                t.hh_is_reviewed,
               t.subvenu_verification_id,
               t.additional_notes,
              inc.notes AS 'incident_notes',
             inc.comments AS 'incident_comments',
              inc.urgency ,
              c.company_name,
			  c.company_name_arabic,
			   ats.areaID as 'area_id',
           
			   a.area_name, a.area_name_arabic ".$zoneColumn."

            FROM
              tasks t
             
             left  join area_tasks ats on ats.taskID = t.id  
              left  join areas a on a.id= ats.areaID
            
                
            LEFT JOIN
              questionnaire_list ql ON ql.id = t.list_id
            LEFT JOIN 
                company_types ct on ct.id =  ql.category_id
            LEFT JOIN
              companies c ON c.id = t.company_id
            LEFT JOIN
              task_inspectors ti ON ti.taskID = t.id
            LEFT JOIN
              inspectors i ON i.id = ti.inspectorID
            LEFT JOIN
              inspection_types it ON it.id = t.inspection_type_id
            LEFT JOIN incidents inc ON inc.id  = t.incidentID ".$areaQuery.$zoneQ."
            WHERE
              (
                t.task_status != 'completed' AND t.task_status != 'waiting_for_approval' AND t.task_status != 'unfinished'
              ) AND  (i.id = ".$parameters["inspectorID"]."  AND t.id not in (select taskID from inspection_notes where taskID = t.id AND  inspectorID = ".$parameters["inspectorID"]." AND inspection_notes.taskID not in 
( select id from tasks where hh_is_reviewed = 'YES'  AND task_status in ('waiting_for_audit', 'on_way', 'started', 'notstarted') ) )) ".$areaCondition." ".$zoneCondition." ".$dateCondition." ".$conditionQuery."";


              
         $data  = $this->runQuery($sql);


        if(is_array($data) && count($data)>0)
        {
            foreach($data as $task)
            {

                $inspectorData = $this->getTaskInspectorDetails($task["task_id"]);

                $individualData = array();

                if($task["company_id"]=="" || $task["company_id"]==null )
                {
                    $fdtQuery = " select fd.id,fd.fullName, fd.fullName_Arabic, fd.drivingLicenseNo,
                              fd.emiratesID, fd.passportNumber, fd.tourismCode,fd.countryCode ,  fd.email, fd.contactNumber
                              from freelance_driver_tasks fdt 
                              left join freelance_drivers fd on fd.id =  fdt.driverID
                              where fdt.taskID =  ".$task["task_id"]." ";

                    $individualData =   $this->runQuery($fdtQuery, true);

                }

                $task["individual"] =$individualData;

                //$task["individual"] = $individualData;
                //array("ownerID"=>$ownerID, "inspectors"=>$inspectors);
                if(isset($inspectorData["ownerID"]) && isset($inspectorData["inspectors"]))
                {
                    $task["taskOwnerID"]= $inspectorData["ownerID"];
                    $task["taskInspectorIDs"]= $inspectorData["inspectors"];
                }

                if($task["inspection_type_id"]==2 && $task["inspection_type"]=="co-inspection"){
                    $is_submitted= $this->checkIfFirstInsSubmitTask($task["task_id"]);

                    if(is_array($is_submitted) && isset($is_submitted["ownerID"]) && $is_submitted["ownerID"]!=$parameters["inspectorID"]){
                        $task["is_submitted"]= $is_submitted["is_submitted"];
                    }
                }

                if(isset($task['is_subvenue_task']) && $task['is_subvenue_task']!="" && $task['is_subvenue_task']==1)
                {
                    $task['subVenueName'] = $this->getTaskSubvVenueName($task["task_id"]);
                }


                if(isset($task['incidentID']) && $task['incidentID']!="")
                {
                    $task['incident_media'] = $this->getIncidentMediaByID($task["incidentID"]);
                }

                 if(isset($task['permit_ID']) && $task['permit_ID']!="")
                {
                    $task['permit_details'] = $this->get_table_colums("e_permits", "*", " WHERE id = ".$task['permit_ID']."", true);
                }

                if(isset($task['company_id']) && $task['company_id']!="")
                {
                    $task['company'] = $this->get_company_information($task['company_id']);
                }


                if(isset($task['subvenu_verification_id']) && $task['subvenu_verification_id']!="" && $task['subvenu_verification_id'] > 0)
                {
                    $task["list_id"] = 0;
                    $task["list_title"] = "Subvenue Verification";
                    $task['subVenueVerification'] = $this->getSubVenueVerificationDetails($task['subvenu_verification_id']);
                    
                    if(strtolower($task["hh_is_reviewed"]) == "yes")
                    {
                        $task['subVenueVerificationResult'] = $this->getSubVenueVerificationResult($task["task_id"]);
                        
                        //$task['subVenueVerificationTaskResult'] = $this->getSubvenueTaskData($task['task_id']);
                    }
                }

                //"hh_is_reviewed"=>"YES"
               
                if(isset($task['record_id']) && $task['record_id']!="" && $task['record_id'] > 0 && ($task["list_id"] == "" || $task["list_id"] == 0))
                {
                    if(isset($task['record_type']) &&  $task['record_type'] == "classification_unit")
                    {
                        $task["list_id"] = 0;
                        $task["list_title"] = "Unit Classification";
                    }else {
                        $task["list_id"] = 0;
                        $task["list_title"] = "Operator Registration";
                    }
                    
                }
                
                if(isset($task['record_id']) && $task['record_id']!="" && $task['record_id'] > 0 )
                {
                    if(isset($task['record_type']) &&  $task['record_type'] == "classification_unit")
                    {
                        if(strtolower($task["hh_is_reviewed"]) == "yes")
                        {
                            $task["classification_unit_result"] = $this->getHhClassificationResult($task["record_id"], $task['record_type']);
                        }
                    }
                    else 
                    {
                        if(strtolower($task["hh_is_reviewed"]) == "yes")
                        {
                            $task["operator_registration_result"] = $this->getHhOperatorResult($task["record_id"], $task['record_type']);
                            
                        }
                    }
                }
                
                
                
                
                $task_status = $task['task_status'] ;
                if($task_status=='notstarted'){
                    $status = "Not Started";
                }
                else if($task_status=='completed'){
                    $status = "Completed";
                }
                else if($task_status =="reschedule")
                {
                    $status = "Rescheduled";
                }
                else{
                    $status = $task_status;
                }
                $task['task_status'] = $status;


                //hh classification units data
                $hhUnitData = array();

                    if(isset($task["record_id"]) && $task["record_id"]!= "" && isset($task["record_type"]) && $task["record_type"]!= "")
                    {

                            if($task["record_type"] == "classification_unit")
                            {
                                $hhUnitDataQuery = "select id,  record, request_datetime, [status] from hh_classification where Id = ".$task["record_id"]."";
                                $hhUnitData   =  $this->runQuery($hhUnitDataQuery, true);

                                if(isset($hhUnitData["id"]) &&  $hhUnitData["id"]!= "")
                                {
                                    $hhUnitData["unit"] =  $this->getHHClassificationUnitAndOperator($hhUnitData["id"], "Unit");
                                    $hhUnitData["operator"] =  $this->getHHClassificationUnitAndOperator($hhUnitData["id"], "Operator");
                                }
                            }else{

                                $hhUnitDataQuery = "select * from hh_operator_registration  where Id = ".$task["record_id"]."";
                                $hhUnitData =  $this->runQuery($hhUnitDataQuery, true);
                                if(isset($hhUnitData["id"]) &&  $hhUnitData["id"]!= "")
                                {
                                    $hhUnitData["fields"] =  $this->getOperatorRegistrationFields($hhUnitData["id"]);
                                    $hhUnitData["contacts"] =  $this->getOperatorRegistrationContacts($hhUnitData["id"]);
                                }

                            }
                    }
                $task["hh_unit_operator"] =  $hhUnitData;


                $result[] =  $task;
            }
        }

        //zone task - ims-249

       // $result["zone_assignment"]= $this->getInspectorZoneAssignment($parameters["inspectorID"]);

        return $result;
    }

    function getHhClassificationResult($record_id , $record_type)
    {
        $sql = "select id, record , request_datetime, [status], inspector_status, inspector_note from hh_classification where  id = ".$record_id."";
        
        $data = $this->runQuery($sql, true);
        
        if(isset($data["id"]) && $data["id"] > 0)
        {
            $mediaQuery = "select
            tm.id, tm.media_path
            from [hh_operator_media] hh_m , tourism_media tm
            where hh_m.media_id  =  tm.id
            and hh_m.is_deleted =  0
			and hh_m.record_id =  ".$record_id." and hh_m.record_type =  '".$record_type."'";
            $data["media"] =  $this->runQuery($mediaQuery);
            
            
            if(isset($data["media"][0]["media_path"] ) && $data["media"][0]["media_path"]!= "")
            {
                $data["media_path"] = $data["media"][0]["media_path"];
                $data["media_id"] = $data["media"][0]["id"];
            }
            
            
        }
        return $data;
    }
    
    
    function getHhOperatorResult($record_id , $record_type)
    {
        $sql = "select id, record , request_datetime, [status], inspector_status, inspector_note from hh_operator_registration  where  id = ".$record_id."";
        
        $data = $this->runQuery($sql, true);
        
        if(isset($data["id"]) && $data["id"] > 0)
        {
            $mediaQuery = "select
            tm.id, tm.media_path
            from [hh_operator_media] hh_m , tourism_media tm
            where hh_m.media_id  =  tm.id
             and hh_m.is_deleted =  0
			and hh_m.record_id =  ".$record_id." and hh_m.record_type =  '".$record_type."'";
            $data["media"] =  $this->runQuery($mediaQuery);
            
            if(isset($data["media"][0]["media_path"] ) && $data["media"][0]["media_path"]!= "")
            {
                $data["media_path"] = $data["media"][0]["media_path"];
                $data["media_id"] = $data["media"][0]["id"];
            }
            
            
        }
        return $data;
    }
    



    function getIncidentMediaByID($id)
    {
        $sql = "SELECT
            tm.id, tm.media_path, tm.media_type
            FROM incident_media im, tourism_media tm
            WHERE tm.id = im.mediaID
            AND im.incidentID =  ".$id."";

        return $this->runQuery($sql);
    }

    function getInspectorTaskById($task_id)
    {
        $data = array();
            $sql = "SELECT
              t.id AS 'task_id',
              ql.list_title,
              ql.id AS 'list_id',
              t.task_name,
              t.task_notes,
              CONVERT(VARCHAR(19),t.due_date) as 'due_date',
              CONVERT(VARCHAR(19),t.start_date_time) as 'start_date_time',
              t.priority,
              t.company_id,
              t.task_status,
              t.points_for_company,
              t.points_for_inspector,
              t.inspector_earned_points,
              t.company_earned_points,
              t.created_by,
              it.ins_type_name,
              it.ins_type_name_arb,
              t.inspection_type,
              t.waiting_for_audit,
              t.parent_task_id
            FROM
              tasks t
            LEFT JOIN
              questionnaire_list ql ON ql.id = t.list_id
            LEFT JOIN
              companies c ON c.id = t.company_id
            LEFT JOIN
              task_inspectors ti ON ti.taskID = t.id
            LEFT JOIN
              inspectors i ON i.id = ti.inspectorID
            LEFT JOIN
              inspection_types it ON it.id = t.inspection_type_id
              WHERE t.id = ".$task_id."
              ";

        $data = $this->runQuery($sql, true);
        if (is_array($data) && count($data) > 0) {
            if (isset($data['company_id']) && $data['company_id'] != "") {
                $data['company'] = $this->get_company_information($data['company_id']);
            }


        }


        return $data;
    }

    /*
     * updated on 2016-09-05
     * add company categories
     * **/
   /* function get_company_information($id)
    {
        $result = array();
        $sql = "SELECT
            c.*, STUFF((SELECT ',' + (ct.type_name)
            FROM  company_types ct,   category_activity_code mcac , activity_codes ac ,								
            company_activity_code cac
            WHERE ct.id =  mcac.category_id and ac.id =  mcac.activity_id  and cac.activity_id = ac.id and cac.company_id =  ".$id."
            FOR XML PATH('')),1,1,'') AS 'type_name',
            
            STUFF((SELECT ',' + (convert(varchar, ac.id))
            FROM activity_codes ac , company_activity_code cac 
            WHERE  ac.id = cac.activity_id  and cac.company_id =   ".$id."
            FOR XML PATH('')),1,1,'') AS 'activity_id',
            
            
            STUFF((SELECT ',' + (CONCAT(ac.activity_name,' (', ac.activity_code, ')'))
            FROM activity_codes ac , company_activity_code cac 
            WHERE  ac.id = cac.activity_id  and cac.company_id = ".$id."
            FOR XML PATH('')),1,1,'') AS 'activity_code'
            FROM companies c
            where c.id  = ".$id."";
        $result = $this->runQuery($sql, true);
        if(is_array($result) && count($result)>0)
        {

            //substr($result['activity_id'], 0 , -1)

            if($result['activity_id']!="" ){
                $result['categories'] = $this->getCompanyCategoriesByActivityCode($result['activity_id']);
            }
            $classification =     $this->get_table_colums("hotel_classifications", "classification", " WHERE establishmentID = ".$id."", true);
            $result["classification"] = "";
            if(is_array($classification) && count($classification) > 0)
            {
                $result["classification"] =  $classification["classification"];
            }
            $result["permits"] =  $this->get_table_colums("e_permits", "*", " WHERE establishmentID = ".$id."");
            $result["makani"] =  $this->get_table_colums("makani", "*", " WHERE companyID = ".$id."");

        }

        return $result;
    }*/

    function get_company_information($id)
    {
        $result = array();


         $sql = "SELECT
            c.*, STUFF((SELECT ',' + (ct.type_name)
            FROM  company_types ct,   category_activity_code mcac , activity_codes ac ,								
            company_activity_code cac
            WHERE ct.id =  mcac.category_id and ac.id =  mcac.activity_id  and cac.activity_id = ac.id and cac.company_id =  ".$id."
            FOR XML PATH('')),1,1,'') AS 'type_name',
                        
            STUFF((SELECT ',' + (convert(varchar, ac.id))
            FROM activity_codes ac , company_activity_code cac 
            WHERE  ac.id = cac.activity_id  and cac.company_id =  ".$id."
            FOR XML PATH('')),1,1,'') AS 'activity_id',
                        
                        
            STUFF((SELECT ',' + (CONCAT(ac.activity_name,' (', ac.activity_code, ')'))
            FROM activity_codes ac , company_activity_code cac 
            WHERE  ac.id = cac.activity_id  and cac.company_id = ".$id."
            FOR XML PATH('')),1,1,'') AS 'activity_code',

            (select '[' + STUFF((
                    select 
                        ',{\"classification\":' + cast(classification as nvarchar(max))
                         +'}'
            
                    from hotel_classifications
                    where establishmentID = ".$id."
                    for xml path(''), type
                ).value('.', 'nvarchar(max)'), 1, 1, '') + ']' ) as 'classification',

                (
                          
                          select '[' + STUFF((
                    select 
                        ',{\"id\":' + cast(id as nvarchar(max))
                        + ',\"permitID\":\"' + cast(permitID as nvarchar(max))  + '\"'
                        + ',\"reportID\":' + cast(reportID as nvarchar(max))
                        + ',\"permit_type\":\"' +  cast(permit_type as nvarchar(max))  + '\"'
                        + ',\"permit_url\":\"' +  cast(permit_url as nvarchar(max))  + '\"'
                        + ',\"issue_date\":\"' + cast(issue_date as nvarchar(max))  + '\"'
                        + ',\"expire_date\":\"' + cast(expire_date as nvarchar(max))  + '\"'
                        + ',\"subVenue\":\"' + cast(subVenue as nvarchar(max))  + '\"'
                        + ',\"latitude\":\"' + cast(latitude as nvarchar(max))  + '\"'
                        + ',\"longitude\":\"' + cast(longitude as nvarchar(max))  + '\"'
                        + ',\"entry_datetime\":\"' + cast(entry_datetime as nvarchar(max))  + '\"'
                        +'}'
            
                    from e_permits where e_permits.establishmentID =  ".$id."
                    for xml path(''), type
                ).value('.', 'nvarchar(max)'), 1, 1, '') + ']'
            ) as 'permits',
            ( select '[' + STUFF((
                    select 
                        ',{\"id\":' + cast(id as nvarchar(max))
                        + ',\"makani_no\":\"' + cast(makani_no as nvarchar(max))  + '\"'
                        + ',\"companyID\":' + cast(companyID as nvarchar(max))
                    
                        +'}'
            
                    from makani where makani.companyID = ".$id." order by makani.entry_datetime desc 
                    for xml path(''), type
                ).value('.', 'nvarchar(max)'), 1, 1, '') + ']') as 'makani' 
            
            FROM companies c
            where c.id =".$id."";


        $result = $this->runQuery($sql, true);
        if(is_array($result) && count($result)>0)
        {

            //substr($result['activity_id'], 0 , -1)

            if($result['activity_id']!="" ){
                $result['categories'] = $this->getCompanyCategoriesByActivityCode($result['activity_id']);
            }

            if($result["makani"]!=""){
                $result["makani"] = json_decode($result["makani"], true);
            }else{
                $result["makani"]= array();
            }
            if($result["classification"]!=""){
                $result["classification"] = json_decode($result["classification"], true);
            }else{
                $result["classification"]= "";
            }
            if($result["permits"]!=""){
                $result["permits"] = json_decode($result["permits"], true);
            }else{
                $result["permits"]= array();
            }

        }

        return $result;
    }



    function getInspectorCompletedTaskListDetails($inspector_id, $start_date="", $end_date="")
    {
        $result = array();
        $dateq = "";
        $typeQ = " AND (t.task_status = 'completed' OR t.task_status = 'unfinished')";
        if($start_date!="" && $end_date!="")
        {
            $dateq = " AND  ( convert(datetime, convert(varchar(10), t.due_date, 102))   >=   convert(datetime, convert(varchar(10), '".$start_date."', 102))   and  convert(datetime, convert(varchar(10), t.due_date, 102))   <=  convert(datetime, convert(varchar(10), '".$end_date."', 102))  ) ";
        }

           $sql = "SELECT
                t.id,
                t.company_id,
                t.task_name,
                t.task_notes,
                t.task_status,
                CONVERT(VARCHAR(19),t.due_date) as 'due_date'
                
            FROM
                tasks t,
                task_inspectors ti
            where
                ti.taskID = t.id  ".$typeQ." AND  ti.inspectorID = ".$inspector_id."  ".$dateq." ";

       return $this->runQuery($sql);


    }

    function getInspectorMarkedViolations($id)
    {
        $sql = "SELECT

        v.violation_name, v.violation_code, v.first_amount, v.second_amount, v.third_amount
        FROM results r
        LEFT JOIN violations v ON v.id =  r.violation_code

        WHERE r.task_id =  10
        AND r.violation_code!=''";
        return $this->runQuery($sql);
    }

    function getInspectorAllTasksReport($parameters = array())
    {
        $limit = "";
        $zoneQ="";
        $areaQ = "";
        $areaCondition = "";
        $zoneCondition="";
        $zoneColumn="";
        $typeQ = "  (t.task_status = 'completed' OR t.task_status = 'unfinished' OR t.id IN (SELECT taskID FROM inspection_notes WHERE  inspection_notes.taskID = t.id AND inspection_notes.inspectorID= ".$parameters["inspector_id"]." AND t.inspection_type = 'co-inspection' AND t.task_status = 'notstarted')) ";
        if(isset($parameters["type"]) && $parameters["type"]=="completed" ){
            $typeQ = "  (t.task_status = 'completed') ";
        }

        if(isset($parameters["type"]) && $parameters["type"]=="closed" ){
            $typeQ = "  (t.task_status = 'unfinished') ";
        }

        if(isset($parameters["start"]) && isset($parameters["limit"]))
        {
            $limit =  " offset ".$parameters["start"]." rows fetch next  ".$parameters["limit"]." rows only";
        }

        if(isset($parameters["area_id"]) && $parameters["area_id"]!="")
        {
      if($parameters["area_id"] >0)
            {
                $areaCondition = "   AND ats.areaID =  ".$parameters["area_id"]."";
                /* $areaQuery = " left  join area_tasks ats on ats.taskID = t.id
                 left  join areas a on a.id= ats.areaID";
                 $areaColums= " , c.area_id,  a.area_name, a.area_name_arabic";*/

            }else{
                 $areaCondition = " AND ats.id is null";

                // $areaQuery = " left join area_tasks ats on ats.taskID = t.id ";
            }
        }

        if(isset($parameters["assigned_zone_id"]) && $parameters["assigned_zone_id"]!=""){

            $zoneQ = "  inner join zone_tasks zt on zt.taskID = t.id 
                      inner join zone_assignment za on za.id = zt.zoneID
                      inner join zones z on z.id = za.zone_id ";

            $zoneCondition= " AND za.id = ".$parameters["assigned_zone_id"]." ";
            $zoneColumn=" , z.id as 'zone_id', za.id as 'zone_assignment_id', z.zone_name, z.zone_name_arabic ";
        }
        else if(isset($parameters["zone_id"]) && $parameters["zone_id"]!=""){

            $zoneQ = "  inner join zone_tasks zt on zt.taskID = t.id 
                      inner join zone_assignment za on za.id = zt.zoneID
                      inner join zones z on z.id = za.zone_id ";

            $zoneCondition= " AND z.id = ".$parameters["zone_id"]." ";
            $zoneColumn=" , z.id as 'zone_id', za.id as 'zone_assignment_id', z.zone_name, z.zone_name_arabic ";
        }


        /*   if(isset($parameters["area_id"]) && $parameters["area_id"]!=""){
               $areaQ = " AND a.id = ".$parameters["area_id"]."";
           }*/
        $result = array();
           $sql = "SELECT
                 DISTINCT(t.id),
                 t.task_status,
                 t.inspection_type,
                 ti.inspectorID as 'inspector_id',
                 t.company_id,
                 t.list_id,
                 t.task_name,
                 t.task_notes,
                 t.created_by,
                 t.priority,
                 t.completed_date,
                 t.unfinished_note,
                 t.unfinished_reason,
                 t.is_subvenue_task,
                 t.subvenu_verification_id,
                 t.record_id,
                 t.record_type,
                 t.externalNotes,
                 c.company_name,
                 c.company_name_arabic,
                 t.task_status,
                 t.permit_ID,
                 t.started_time as 'visited_date',
                 t.complaintId,
                 ql.list_title,
                 ats.areaID as 'area_id',
			     a.area_name, a.area_name_arabic,
                 (select count(violation_history.id) from violation_history where violation_history.task_id = t.id ) as 'violation_count',
                  CONVERT(VARCHAR(19),t.due_date) as 'due_date' ".$zoneColumn."
                 FROM
                 tasks t
                
                 LEFT join  companies c on c.id = t.company_id
                 left  join area_tasks ats on ats.taskID = t.id  
                 left  join areas a on a.id= ats.areaID
                 left  join questionnaire_list ql on ql.id = t.list_id
                 left join task_inspectors ti on ti.taskID = t.id ".$zoneQ."
                 where
                  ".$typeQ.$areaCondition.$zoneCondition."
                  AND ti.inspectorID  = ".$parameters["inspector_id"]."
                   ".$areaQ." AND ( convert(datetime, convert(varchar(10), t.completed_date, 102))  >=  convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102)) 
                     AND  convert(datetime, convert(varchar(10), t.completed_date, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) )
                  ORDER BY t.started_time DESC ".$limit."";




        $data = $this->runQuery($sql);

        if (is_array($data) && count($data) > 0) {
            foreach ($data as $value) {

                $inspectorData = $this->getTaskInspectorDetails($value["id"]);

                //array("ownerID"=>$ownerID, "inspectors"=>$inspectors);
                if(isset($inspectorData["ownerID"]) && isset($inspectorData["inspectors"]))
                {
                    $value["taskOwnerID"]= $inspectorData["ownerID"];
                    $value["taskInspectorIDs"]= $inspectorData["inspectors"];
                }

                if(isset($value["completed_date"]) && $value["completed_date"]!=""){
                    $value["completed_date"] = date("Y-m-d H:i:s", strtotime($value["completed_date"]));
                }
                if(isset($value["visited_date"]) && $value["visited_date"]!=""){
                    $value["visited_date"] = date("Y-m-d H:i:s", strtotime($value["visited_date"]));
                }

                if(isset($value['is_subvenue_task']) && $value['is_subvenue_task']!="" && $value['is_subvenue_task']==1)
                {
                    $value['subVenueName'] = $this->getTaskSubvVenueName($value["id"]);
                }

                if(isset($value['permit_ID']) && $value['permit_ID']!="")
                {
                    $value['permit_details'] = $this->get_table_colums("e_permits", "*", " WHERE id = ".$value['permit_ID']."", true);
                }

                if($value['company_name']==""  )
                {
                    $driverData = $this->getDriverNameByTaskID($value["id"]);
                    if(is_array($driverData) && isset($driverData["fullName"]))
                    {
                        $value["driverID"] =  $driverData["id"];
                        $value["driverName"] =  $driverData["fullName"];
                        $value["driverName_Arabic"] =  $driverData["fullName_Arabic"];
                        $value["passportNumber"] =  $driverData["passportNumber"];
                        $value["drivingLicenseNo"] =  $driverData["drivingLicenseNo"];
                        $value["emiratesID"] =  $driverData["emiratesID"];

                    }
                    $value["taskType"] = 2;
                    //$value['permit_details'] = $this->get_table_colums("e_permits", " permitID, reportID , subVenue", " WHERE id = ".$value['permit_ID']."", true);
                }else{
                    $value["taskType"] = 1;
                }



                $task_notes = $this->get_table_colums("inspection_notes", "taskNotes", " WHERE inspectorID= ".$parameters["inspector_id"]." AND taskID = ".$value["id"]."", true);
                $value['inspector_task_notes'] = isset($task_notes["taskNotes"])?$task_notes["taskNotes"]:"";

                if(isset($value['subvenu_verification_id']) && $value['subvenu_verification_id']!="" && $value['subvenu_verification_id'] > 0)
                {
                    $value["list_id"] = 0;
                    $value["list_title"] = "Subvenue Verification";
                    $value['subVenueVerification'] = $this->getSubVenueVerificationDetails($value['subvenu_verification_id']);
                    $value['subVenueVerificationResult'] = $this->getSubVenueVerificationResult($value["id"]);
                }
                
                if(isset($value['record_id']) && $value['record_id']!="" && $value['record_id'] > 0  && ($value["list_id"] == "" || $value["list_id"] == 0))
                {
                  
                  
                    if(isset($value['record_type']) &&  $value['record_type'] == "classification_unit")
                    {
                        $value["list_id"] = 0;
                        $value["list_title"] = "Unit Classification";
                        
                    }else {
                        $value["list_id"] = 0;
                        $value["list_title"] = "Operator Registration";
                    }
                    
                }
                
                if(isset($value['record_id']) && $value['record_id']!="" && $value['record_id'] > 0 )
                {
                    if(isset($value['record_type']) &&  $value['record_type'] == "classification_unit")
                    {
                        $value["classification_unit_result"] = $this->getHhClassificationResult($value["record_id"], $value['record_type']);
                    }
                    else
                    {
                        $value["operator_registration_result"] = $this->getHhOperatorResult($value["record_id"], $value['record_type']);
                    }
                }
                
                

                //$value['questions'] = $this->get_list_questions($value['list_id'], $value['id']);
                $result[] = $value;
            }
        }
          return $result;
    }



    function getInspectorAllTasksReportCount($parameters = array()){

        $areaQ = "";
        $zoneQ = "";
        $areaCondition = "";
        $zoneCondition = "";
        //$typeQ = "  (t.task_status = 'completed' OR t.task_status = 'unfinished') ";
        $typeQ = "  (t.task_status = 'completed' OR t.task_status = 'unfinished' OR t.id IN (SELECT taskID FROM inspection_notes WHERE  inspection_notes.taskID = t.id AND inspection_notes.inspectorID= ".$parameters["inspector_id"]." AND t.inspection_type = 'co-inspection' AND t.task_status = 'notstarted')) ";

        if(isset($parameters["type"]) && $parameters["type"]=="completed" ){
            $typeQ = "  (t.task_status = 'completed') ";
        }

        if(isset($parameters["type"]) && $parameters["type"]=="closed" ){
            $typeQ = "  (t.task_status = 'unfinished') ";
        }

      /*  if(isset($parameters["area_id"]) && $parameters["area_id"]!="" && $parameters["area_id"] >0 ){
            $areaQ = " AND a.id = ".$parameters["area_id"]."";
        }*/

        if(isset($parameters["area_id"]) && $parameters["area_id"]!="")
        {

            if($parameters["area_id"] >0)
            {
                $areaCondition = "   AND ats.areaID =  ".$parameters["area_id"]."";
            }else{
                $areaCondition = " AND ats.id is null";
            }
        }

        if(isset($parameters["assigned_zone_id"]) && $parameters["assigned_zone_id"]!=""){

                $zoneQ = "  inner join zone_tasks zt on zt.taskID = t.id 
                      inner join zone_assignment za on za.id = zt.zoneID
                      inner join zones z on z.id = za.zone_id ";

            $zoneCondition= " AND za.id = ".$parameters["assigned_zone_id"]." ";
        }
        else if(isset($parameters["zone_id"]) && $parameters["zone_id"]!=""){

                $zoneQ = "  inner join zone_tasks zt on zt.taskID = t.id 
                      inner join zone_assignment za on za.id = zt.zoneID
                      inner join zones z on z.id = za.zone_id ";

            $zoneCondition= " AND z.id = ".$parameters["zone_id"]." ";
        }

       $total_record = 0;
         $sql = "SELECT
             COUNT(DISTINCT(t.id)) AS 'total_record'
             FROM
             tasks t
             LEFT join  companies c on c.id = t.company_id
             left  join area_tasks ats on ats.taskID = t.id  
             left  join areas a on a.id= ats.areaID
             left  join questionnaire_list ql on ql.id = t.list_id
             left join task_inspectors ti on ti.taskID = t.id ".$zoneQ."
             where
             ".$typeQ.$zoneCondition."
             AND ti.inspectorID  = ".$parameters["inspector_id"]."
              ".$areaCondition." AND ( convert(datetime, convert(varchar(10), t.completed_date, 102))  >=  convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102)) 
             AND  convert(datetime, convert(varchar(10), t.completed_date, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) )";

        $data = $this->runQuery($sql, true);

        if(isset($data["total_record"]) && $data["total_record"] > 0){
            $total_record =$data["total_record"];
        }

        return $total_record;
    }

    function getTaskHistory($id)
    {
        $result = array();

        $sql = "SELECT t.id, t.inspector_id, t.company_id, t.list_id, t.task_name, t.task_notes, t.created_by, c.company_name, ql.list_title, DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date'
                         FROM tasks t
                         LEFT JOIN companies c ON c.id = t.company_id
                         LEFT JOIN questionnaire_list ql ON ql.id = t.list_id
                         WHERE t.id =" . $id . "
                         AND t.task_status =  'completed'";
        $data = $this->runQuery($sql);

        if (is_array($data) && count($data) > 0) {
            foreach ($data as $value) {
                $value['questions'] = $this->get_list_questions($value['list_id'], $value['id']);
                $result[] = $value;
            }
        }

        return $result;
    }
    function get_all_violotions($inspector_id)
    {
        $sql = "select
        violations.id, violations.violation_code, violations.first_amount
        from results , violations
        where results.violation_code= violations.id
        and results.inspector_id =  ".$inspector_id."";

       return  $this->runQuery($sql);
    }
    function get_list_questions($id, $is_result_flag = '', $showClassificationFlag = true)
    {
        $result = array();
        $extra_q = "";
        $taskq = "";


        $questionerData = $this->runQuery("select category_id from questionnaire_list  where id = ".$id."", true);


        if($showClassificationFlag){

            if(isset($questionerData["category_id"]) && $questionerData["category_id"] >0)
            {
                $listData = $this->runQuery("select * from company_types  where id = ".$questionerData["category_id"]."", true);
                if(isset($listData["id"]) && isset($listData["classification_flag"]) && $listData["classification_flag"]==1)
                {
                    $result["is_classification_list"]= "yes";
                }
            }

        }

          /*  $sql = "SELECT q.*, (select count(id) from violation_history where question_id= q.id ) as 'violation_count',
        (select  count(id) from warnings where question_id = q.id ) as 'warning_count' FROM questions q  WHERE q.list_id   = ".$id.$extra_q;*/

            $sql = "SELECT q.id , q.list_id , q.question_desc , q.question_desc_en,  q.is_followup , q.followup_period, q.classification_category_id 'category_id'  FROM questions q  WHERE q.list_id   = ".$id.$extra_q;

        $data = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $question)
            {
                if ($is_result_flag!="") {
                    $question_notes = $this->get_table_colums('results', 'id, notes', ' WHERE question_id=' . $question['id'] . ' AND task_id=' . $is_result_flag . '', true);

                    if(isset($question_notes['id']))
                    {
                        $question['media'] = $this->getResultMedia($question_notes['id']);
                    }

                    if (isset($question_notes['notes'])) {
                        $question['notes'] = $question_notes['notes'];
                    }

                }
                $question["violation_code"] =  $this->getQuestionViolation($question['id']);
                $question['options'] = $this->get_question_options($question['id'], $is_result_flag);
                $result[] = $question;
            }

        }
        return $result;
    }

    //get question list for dst
    function get_list_questions_for_dst($listID="", $taskID="", $show_result=false)
    {
        $result = array();

        $result["is_classification_list"]= "yes";

             $sql = "SELECT 
                q.id , q.list_id , q.question_desc ,q.question_desc_en ,
                q.is_followup , q.followup_period, 
                q.classification_category_id 'category_id'  
                FROM questions q  WHERE q.list_id = ".$listID."
                and q.id in (select question_id from dst_task_questions where task_id =".$taskID.") ";


        $data = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $question)
            {

                if ($show_result) {
                    $question_notes = $this->get_table_colums('results', 'id, notes', ' WHERE question_id=' . $question['id'] . ' AND task_id=' . $taskID . '', true);

                    if(isset($question_notes['id']))
                    {
                        $question['media'] = $this->getResultMedia($question_notes['id']);
                    }

                    if (isset($question_notes['notes'])) {
                        $question['notes'] = $question_notes['notes'];
                    }

                }

                $question["violation_code"] =  $this->getQuestionViolation($question['id']);
            if($show_result)
            {
                $question['options'] = $this->get_question_options($question['id'], $taskID);
            }else
            {
                $question['options'] = $this->get_question_options($question['id']);
            }


                $result[] = $question;
            }

        }
        return $result;
    }

    function getResultMedia($id)
    {
        $sql = "SELECT
        m.id, m.media_path, m.media_type, r.notes
        FROM user_uploaded_media um, tourism_media m, results r
        WHERE m.id = um.media_id
        AND r.id = um.result_id
        AND um.result_id =  ".$id."";
        return $this->runQuery($sql);
    }

    function get_question_options($question_id, $is_result_flag = false)
    {
        $result = array();

       /* $sp = "GetQuestionOptions ? "; //No exec or call needed
        $params = array( 'QuestionID' => $question_id );
        $data = $this->db->query($sp,$params)->result_array();*/

       $data =  $this->runQuery("SELECT * FROM question_options WHERE question_id = ".$question_id."");
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $option)
            {
                if($option['option_type']=="radio" ||$option['option_type']=="checkbox" ||$option['option_type']=="drop_down")
                {
                    $option['extra_options'] = $this->get_extra_options($option['id'], $is_result_flag);
                } else {
                    if($is_result_flag){
                        $isSelectedOption = $this->check_is_option_is_selected($option['id'], $is_result_flag);
                        if(isset($isSelectedOption["id"]) && isset($isSelectedOption["inspector_id"]) && $isSelectedOption["id"]!="" && $isSelectedOption["inspector_id"]!=""){
                            $option['is_selected'] = 1;
                            $option['inspector_id'] = $isSelectedOption["inspector_id"];
                        }else{
                            $option['is_selected'] = 0;
                        }
                    }


                }
                /*if ($is_result_flag) {
                    if ($option['option_type'] == "request_to_attend") {
                        $option['date'] = $this->get_option_date($option['id'], $is_result_flag);
                    } else if ($option['option_type'] == "warning") {

                        $option['warning_duration'] = $this->get_option_date($option['id'], $is_result_flag);
                    }
                }*/


                $result[] = $option;
            }
        }
        return $result;

    }

    function get_option_date($id, $task_id)
    {
        $date = "";
        $data=  $this->runQuery("SELECT request_date from results where task_id = ".$task_id." AND extra_option_id=".$id."", true);
        if(isset($data['request_date']))
        {
            $date = $data['request_date'];
        }

        return $date;
    }
    function get_extra_options($id, $task_id = false)
    {
        $result = array();


       $sql = "SELECT
            eo.*,  v.violation_name,  v.violation_code, 
            (CASE WHEN ((violation_code is not null )) THEN (CONCAT(v.violation_code, ' ', v.violation_name)) END) AS 'valication_code'
            FROM question_extra_option eo
            LEFT JOIN violations v ON v.id = eo.violation_id WHERE option_id =".$id."";


        $data =   $this->runQuery($sql);

    /*    $sp = "GetQuestionExtraOptions ? "; //No exec or call needed
        $params = array( 'OptionID' => $id );
        $data = $this->db->query($sp,$params)->result_array();*/

        if ($task_id) {
            if (is_array($data) && count($data) > 0) {
                foreach ($data as $value) {
                    $isSelectedOption=  $this->check_is_option_is_selected($value['id'], $task_id);
                    if(isset($isSelectedOption["id"]) && isset($isSelectedOption["inspector_id"]) && $isSelectedOption["id"]!="" && $isSelectedOption["inspector_id"]!=""){
                        $value['is_selected']= 1;
                        $value['inspector_id'] = $isSelectedOption["inspector_id"];
                    }else{
                        $value['is_selected']= 0;
                    }


                    $result[] = $value;
                }
            }
            else
            {
                $result =  $data;
            }
        } else {
            $result = $data;
        }
        return $result;
    }

    private  function getQuestionViolation($question_ID)
    {
        $violationCode = 0 ;
        $sql = "SELECT
            v.violation_code
        FROM
            questions q,
            question_options qo,
            question_extra_option qeo,
            violations v
        where
            q.id = qo.question_id
            and qo.id = qeo.option_id
            and v.id = qeo.violation_id
            and q.id = ".$question_ID."";

        $data = $this->runQuery($sql, true);

        if(is_array($data) && count($data)>0)
        {
            $violationCode =  $data["violation_code"];
        }

        return $violationCode;
    }

    function check_is_option_is_selected($id, $task_id)
    {
         $sql = "SELECT id, inspector_id FROM results WHERE extra_option_id = ".$id." AND task_id = ".$task_id."";
        return $this->runQuery($sql, true);
    }

    function get_inspector_previous_status_log($inspector_id, $search_status)
    {
         $sql = "SELECT id FROM inspector_log WHERE inspector_id = ".$inspector_id."     ORDER BY id DESC offset 0  rows fetch next 1 rows only ";
        return $this->runQuery($sql, true);
    }

    function getCivilDefenseQuestionList($list_id)
    {
        $sql = "SELECT * FROM civildefense_questions WHERE list_id = " . $list_id . "";
        return $this->runQuery($sql);
    }

    /*
     * Sprint 2
     * **/

    function getTotalCompanies($query, $type)
    {
        if ($type == "name") {
            $where = " where (company_name like N'%" . $query . "%' or company_name_arabic like N'%" . $query . "%')";
        } else {
            $where = " where license_info like '" . $query . "%'";
        }

        $sql = "select count(id) as 'record' from companies ".$where."";
        $data = $this->runQuery($sql, true);
        return $data['record'];
    }


    function searchCompanies($license_no = "", $company_name = "", $type=0)
    {
        $result = array();
        $subq = "";
        $typeQuery = "";

        if ($license_no != "") {

            $subq .=  " AND license_info like N'%" . $license_no . "%'" ;

        }

        if ($company_name != "") {

            $subq .= " AND contains  (company_name , '\"*".$company_name."*\"') or contains  (company_name_arabic , '\"*".$company_name."*\"')";
        }

        if($type==1){
            $typeQuery =  " AND (id in(select company_id from company_activity_code where   (activity_id = 1 or activity_id = 2 or  activity_id = 3 or  activity_id = 4 or  activity_id = 5 or  activity_id = 6 or  activity_id = 7 or activity_id = 8 or  activity_id = 9 or  activity_id = 10 or  activity_id = 11 or  activity_id = 12 or  activity_id = 13 or  activity_id = 14 or  activity_id = 15 or  activity_id = 16 or activity_id = 17 )) )";
        }


                $sql = "SELECT    id , company_name , company_name_arabic   , license_info
			FROM companies
			WHERE sync_with_vms = 1 ".$typeQuery.$subq."  ORDER BY company_name DESC  offset 0  rows fetch next 50 rows only ";



        $data =  $this->runQuery($sql);

        if(is_array($data) && count($data) >0){
            $result= $data;
        }else if($company_name!=""){

             $subq = " AND company_name like N'".trim($company_name)."%' or company_name_arabic like N'".trim($company_name)."%'";
             $sql = "SELECT    id , company_name , company_name_arabic   , license_info
			FROM companies
			WHERE sync_with_vms = 1 ".$typeQuery.$subq."  ORDER BY company_name DESC  offset 0  rows fetch next 50 rows only ";

            $result =  $this->runQuery($sql);
        }

        return $result;
    }


    function searchCompaniesOld($license_no = "", $company_name = "")
    {
        $flag = false;
        $subq = "";

        if ($license_no != "") {
            $subq .= ($flag) ? " AND c.license_info like '%" . $license_no . "%'" : "  c.license_info like '%" . $license_no . "%'";
            $flag = true;
        }

        if ($company_name != "") {
            $subq .= ($flag) ? " AND (c.company_name like N'%" . $company_name . "%' OR  c.company_name_arabic like N'%" . $company_name . "%')" : "  (c.company_name like N'%" . $company_name . "%' OR  c.company_name_arabic like N'%" . $company_name . "%')";
            $flag = true;
        }
       /* if ($company_name != "") {
            $subq .= ($flag) ? " AND (REPLACE( REPLACE( REPLACE( LTRIM(RTRIM(c.company_name)),'  ',' |'), '| ',''),'|','')  like '%" . $company_name . "%' OR  REPLACE( REPLACE( REPLACE( LTRIM(RTRIM(c.company_name_arabic )),'  ',' |'), '| ',''),'|','')  like '%" . $company_name . "%')" : "  (REPLACE( REPLACE( REPLACE( LTRIM(RTRIM(c.company_name)),'  ',' |'), '| ',''),'|','')  like '%" . $company_name . "%' OR  REPLACE( REPLACE( REPLACE( LTRIM(RTRIM(c.company_name_arabic)),'  ',' |'), '| ',''),'|','')  like '%" . $company_name . "%')";
            $flag = true;
        }*/


        if ($subq != "") {
            $subq = " AND " . $subq;
        }

              $sql = "select  id, company_name, company_name_arabic, license_info
        from companies c WHERE c.sync_with_vms = 1 " . $subq . "
         ORDER BY company_name DESC offset 0  rows fetch next 20 rows only ";

        return $this->runQuery($sql);
    }
    /*
     * 2017-04-27
     * Sprint 20
     * */

    function searchCompaniesByNameOrLicense($parameters = array())
    {
        $result = array();
        $subq = "";

        if (isset($parameters["LicenseNumber"]) && $parameters["LicenseNumber"]!="") {
            $subq .= " AND c.license_info = '".$parameters["LicenseNumber"]."'";
        }

        if (isset($parameters["CompanyName"]) && $parameters["CompanyName"]!="") {
            //$subq .= " AND ( c.company_name = '".$parameters["CompanyName"]."'  OR c.company_name_arabic = '".$parameters["CompanyName"]."')";
            $subq .=   " AND contains  (company_name , '\"*".$parameters["CompanyName"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["CompanyName"]."*\"')";
        }

        if($subq!="")
        {
            $sql = "select id, company_name, company_name_arabic, license_info
             from companies c WHERE c.sync_with_vms = 1 " . $subq . "";

            $result =  $this->runQuery($sql);
        }

        return $result;
    }



    function getCompanyDetailById($companyId)
    {
        $result = array();
        $sql = "SELECT
              c.*,
                STUFF((SELECT ',' + (convert(varchar, ac.id))
            FROM activity_codes ac , company_activity_code cac 
            WHERE  ac.id = cac.activity_id  and cac.company_id =   ".$companyId."
            FOR XML PATH('')),1,1,'') AS 'activity_id',
            
            
            STUFF((SELECT ',' + (CONCAT(ac.activity_name,' (', ac.activity_code, ')'))
            FROM activity_codes ac , company_activity_code cac 
            WHERE  ac.id = cac.activity_id  and cac.company_id = ".$companyId."
            FOR XML PATH('')),1,1,'') AS 'activity_code'
            
            
            FROM
              companies c
            WHERE c.id = ".$companyId."";
        $result = $this->runQuery($sql, true);
        if(is_array($result) && count($result)>0)
        {
            if($result['activity_id']!="" )
                $result['categories'] = $this->getCompanyCategoriesByActivityCode($result['activity_id']);
        }

        return $result;
    }



    /*
     * updated on 2016-09-05
     * add list id in category listing
     * **/
    private function getCompanyCategoriesByActivityCode($activityCode)
    {
        $result = array();
        $sql = "SELECT
             DISTINCT (ct.id),
              ct.type_name AS 'category_name'
            FROM
              company_types ct,
              category_activity_code cac
            WHERE
              cac.category_id = ct.id AND cac.activity_id  in(".$activityCode.")";
        $data  =  $this->runQuery($sql);

        if(is_array($data) && count($data)>0){
            foreach ($data as $value){
                $questionList = $this->get_table_colums("questionnaire_list", "id", " WHERE category_id=".$value["id"]."", true);
                $value["list_id"]   = $questionList["id"];

                $result[] = $value;
            }
        }

        return $result;
    }


    /*
     * Get task detail for VMS
     * **/

    function  getTaskDetailByID($id, $activity_flag = true)
    {
        $data = array();

         $sql = "select
                 t.list_id, t.additional_notes, t.inspection_type,t.externalNotes, c.contact_provider_name, 
                c.contact_designation, c.contact_provided_by, c.pro_contact_no, c.license_info,  c.company_name, c.establishment_type, 
                c.company_name_arabic, it.ins_type_id, c.id as 'company_id', c.alternativeNumber

                from tasks t
                left join companies c on c.id =  t.company_id
                left join inspection_types it on it.id = t.inspection_type_id
               where t.id =  ".$id."";
        $data =  $this->runQuery($sql, true);

        if(is_array($data) &&  count($data)>0 && $activity_flag)
        {
            $data["activity_codes"] =  $this->getActivityCodeByCompanyID($data["company_id"]);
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
     *
     * Sprint 2 end
     * **/


    /*
     * Sprint 3
     * **/

    function getEstablishmentWarningHistory($companyId)
    {
        $sql = "select
        q.question_desc , q.question_desc_en , w.warning_duration, w.entry_datetime
        from warnings w
        left join questions q on q.id =  w.question_id
        where w.company_id =  " . $companyId . "";

        return $this->runQuery($sql);

    }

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
                $sql = "SELECT   v.id 'ViolationPrimaryID', v.violation_code, v.violation_id, v.violation_name, v.violation_name_arabic, vh.result_id, i.first_name, i.employee_id, i.id as 'inspectorID'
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

            $sql = "SELECT  v.id 'ViolationPrimaryID',  v.violation_code, v.violation_id ,  v.violation_name , v.violation_name_arabic ,  vh.result_id , r.td_amount  , i.first_name , i.employee_id , i.id as 'inspectorID'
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

    function getResultIDAndAmountByViolation($violationCode, $taskID)
    {
         $sql = "select 
            r.id , r.td_amount
            from  violation_history vh , results r , violations v
            where vh.result_id =  r.id and vh.violation_id =  v.id
            and vh.task_id = ".$taskID."  and v.violation_code =  ".$violationCode."";

        return $this->runQuery($sql, true);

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

    function getViolationMedia($resultID )
    {

        $sql = "SELECT
        tm.media_path, tm.media_type
        FROM user_uploaded_media  um
        left join tourism_media tm on tm.id = um.media_id
        where um.result_id = ".$resultID."";

        return $this->runQuery($sql);
    }

    function getViolationMediaByID($mediaID )
    {

        $sql = "SELECT
            v.violation_id,
            v.violation_code,
            vh.result_id,
            tm.media_type,
            tm.media_path,
            i.first_name,
            i.id as 'inspectorID',
            i.employee_id
                      
        FROM
            violation_history vh,
            violations v,
            results r,
            tourism_media tm,
            user_uploaded_media uum,
            inspectors i 
        WHERE
            v.id = vh.violation_id
            AND r.id = uum.result_id 
            AND tm.id = uum.media_id 
            AND  r.id =  vh.result_id  
            AND vh.inspector_id =  i.id
            AND   uum.id = ".$mediaID."";

        return $this->runQuery($sql, true);
    }

    function updateTaskStartedStatus($inspectorID, $status)
    {
        $sql = "UPDATE tasks set task_status = 'notstarted'
              where tasks.task_status = '".$status."' and tasks.id in (select taskID from task_inspectors WHERE inspectorID = ".$inspectorID.")";
        $this->db->query($sql);
    }
    
    function getInspectorStartedComplaintTask($inspectorID)
    {
         $sql = "select complaintId from tasks where task_status =  'started' and complaintId > 0   and id in (
            select taskID from  task_inspectors where inspectorID = ".$inspectorID." ) ";
      
         return $this->runQuery($sql);
    }
    

    function  getCompaniesByLimit($start=0, $limit = 1000)
    {
        $companySql = "SELECT DISTINCT
                (c.id),
                c.company_name,
                c.company_name_arabic,
                c.license_info,
                c.license_issue_date,
                c.license_expire_date,
                c.landline,
                c.phone_no,
                c.email_address,
                c.pro_name,
                c.pro_email,
                c.pro_contact_no,
                c.latitude,
                c.longitude,
                c.category_name,
                c.category_name_arb,
                c.alternativeNumber,
                c.activityType,
                c.activityType_Arb,
                c.created_date,
                c.address_note,
                c.area_id,
                c.address,
                c.company_note,
                c.pro_name,
                c.pro_email,
                c.pro_contact_no,
                STUFF (
            (SELECT 
                ',' + (
                CONCAT(
                    ac.activity_name,
                    ' (',
                    ac.activity_code,
                    ')'
                )
                ) 
            FROM
                activity_codes ac,
                company_activity_code cac 
            WHERE ac.id = cac.activity_id 
                AND cac.company_id = c.id FOR XML PATH ('')),
            1,
            1,
            ''
            ) AS 'activity_code' 
            FROM
                companies c
            order by c.id
                offset ".$start."  rows fetch next ".$limit." rows only";

        return  $this->runQuery($companySql );

    }
    function getCompaniesDump()
    {
        $result = array();
        $companySql = "SELECT DISTINCT 
              (c.id),
              c.company_name,
              c.company_name_arabic,
              c.license_info,
              c.license_issue_date,
              c.license_expire_date,
              c.landline,
              c.phone_no,
              c.email_address,
              c.pro_name,
              c.pro_email,
              c.pro_contact_no,
              c.latitude,
              c.longitude,
              c.category_name,
              c.category_name_arb,
              c.alternativeNumber,
              c.activityType,
              c.activityType_Arb,
              c.created_date,
              c.address_note,
              c.company_note,
              c.pro_name,
              c.pro_email,
              c.pro_contact_no,
              c.area_id,
              c.address,
              STUFF (
                (SELECT 
                  ',' + (
                    CONCAT(
                      ac.activity_name,
                      ' (',
                      ac.activity_code,
                      ')'
                    )
                  ) 
                FROM
                  activity_codes ac,
                  company_activity_code cac 
                WHERE ac.id = cac.activity_id 
                  AND cac.company_id = c.id FOR XML PATH ('')),
                1,
                1,
                ''
              ) AS 'activity_code' 
            FROM
              companies c,
              company_activity_code cac,
              activity_codes ac,
              category_activity_code mcac,
              company_types ct 
            WHERE cac.company_id = c.id 
              AND ac.id = cac.activity_id 
              AND ac.id = mcac.activity_id 
              AND ct.id = mcac.category_id 
            ORDER BY c.id  ";


        $classificationQuery = "select * from classification_categories where id in (
select  classification_category_id from questions 
group by classification_category_id)";


        $result["companies"] = $this->runQuery($companySql );
        $result["activityCodes"] = $this->runQuery("SELECT * FROM activity_codes WHERE id in (SELECT activity_id from category_activity_code)");
        $result["categories"] = $this->runQuery("select * from company_types");
        $result["questions_categories"] = $this->runQuery($classificationQuery);
        $result["catActCodes"] = $this->runQuery("select * from category_activity_code");
        $result["companyActCodes"]  = $this->runQuery("SELECT * FROM company_activity_code WHERE activity_id in (SELECT activity_id from category_activity_code)");
        $qlist  = $this->runQuery("select * from questionnaire_list" );
        $result["questionList"]  =  $qlist;
        foreach($qlist as $list)
        {
            $questionCheckList[] = $this->get_list_questions($list["id"], '', false);
        }
        $result["questionCheckList"] =  $questionCheckList;




        return $result;
    }

    function getQListDump()
    {
        $result = array();
        $questionCheckList = array();

        $qlist  = $this->runQuery("select * from questionnaire_list" );
        foreach($qlist as $list)
        {
            $questionCheckList[] = $this->get_list_questions($list["id"]);
        }
        $result["questionCheckList"] =  $questionCheckList;


        return $result;
    }

    function getUserNotifications($user_ID)
    {
        $result = array();
        $sql = "SELECT
            n.*, t.list_id
            FROM notifications  n
            left join tasks t on t.id  = n.task_id
            WHERE n.user_id = ".$user_ID."
            ORDER BY  n.id DESC offset 0  rows fetch next 30 rows only ";

        $data = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $value){
                if($value["type"] =="task" && $value["task_id"]!="" &&  $value["task_id"] > 0 && $value["list_id"]!="")
                {
                    $value["task"] = $this->getInspectorTaskById($value["task_id"]);
                }else if($value["type"]=="incident")
                {
                    $value["incident"] = $this->getIncidentData($value["task_id"]);
                }

                $result[] =  $value;
            }
        }

        return $result;
    }

    function getShiftInspectors($group_IDs, $inspectorGroupID="")
    {
        $conditionQuery = ($inspectorGroupID!="") ? "  AND i.group_id = ".$inspectorGroupID."":"";
           $sql = "select
               DISTINCT (i.id) as 'inspector_id',
              i.uuid as 'id',                 
              i.first_name AS 'name',
              i.status,
              i.latitude,
              i.longitude,
              i.inactive_note
              from inspectors i
              left join assigned_group ag on ag.inspector_id =  i.id
              left join groups g on g.id =  ag.group_id
             where g.id in (".$group_IDs.") ".$conditionQuery."  order by i.id ,  i.first_name";
        ;
       return  $this->runQuery($sql);
    }

    function getIncidentData($id)
    {
        $data = array();
         $sql = "SELECT
                ir.*,  (CASE WHEN ((ir.category = 1) ) THEN (select companies.company_name from companies where companies.id = ir.establishmentID) END) AS 'establishmentName', (CASE WHEN ((ir.category = 1) ) THEN (select companies.company_name_arabic from companies where companies.id = ir.establishmentID) END) AS 'establishmentNameArb', 
                (CASE WHEN ((ir.category = 2) ) THEN (select external_org.org_name from external_org where external_org.id = ir.establishmentID) END) AS 'extEstablishmentName', (CASE WHEN ((ir.category = 2) ) THEN (select external_org.org_name_arabic from external_org where external_org.id = ir.establishmentID) END) AS 'extEstablishmentNameArb', 
                i.first_name
                FROM  incidents ir
                LEFT JOIN inspectors i ON i.id = ir.inspectorID
                where ir.id = ".$id."";

        $data = $this->runQuery($sql, true);
        $data["incident_media"] =  $this->getIncidentMediaByID($id);

        return $data;
    }


    /*
     * checklist configuratiion
     * 2016-08-31
     * **/

    function getConfigurationSetting(){

        $sql = "SELECT ql.id, ql.category_id ,  clc.id as 'config_id', clc.automatic_location_flag, clc.contact_detail_flag, clc.task_starting_loc_flag, clc.contact_edit_flag
        from questionnaire_list ql 
        left outer join  checklist_configurations clc on clc.checklist_id = ql.id";

        return $this->runQuery($sql);

    }

    /*
     * IMS- 89
     * */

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
						$permitViolationData =  $this->runQuery($permitViolation, true);
						if(isset($permitViolationData["violation"]) && $permitViolationData["violation"]!=""){
							$value["violations"] = $permitViolationData["violation"];
						}
					 $result[] = $value;
				 }
			 }
			 
			 return $result;
			  


    }

    /*
     * IMS- 124
     * */

    function getDriverNameByTaskID($taskID)
    {

        $sql = "SELECT
            fd.id, fd.fullName,  fd.fullName_Arabic, fd.passportNumber, fd.drivingLicenseNo, fd.emiratesID
            FROM freelance_drivers fd, freelance_driver_tasks fdt
            WHERE fd.id =  fdt.driverID
            AND fdt.taskID = ".$taskID."";

        return $this->runQuery($sql, true);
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




    function getTaskSubvVenueName($taskID)
    {
        $subVenue  = "";
        $sql = "select 
            sb.subVenue
            from subvenues_tasks sbt , tasks t  , subvenues sb
            where t.id =  sbt.taskID
            and sb.id =  sbt.subVenueID
            and sbt.taskID =  ".$taskID."";

        $data = $this->runQuery($sql, true);

        if(isset($data["subVenue"]) && $data["subVenue"]!=""){
            $subVenue =    $data["subVenue"];
        }

        return $subVenue;
    }

    function getSubvenueTaskData($taskId) 
    {
        $sql = "select 
            svvt.id, svvt.task_id, svvt.note, svvt.subvenue_id, svvt.inspector_id, svvt.submit_time, tm.media_path 
            from subvenue_verification_task svvt
            left join tourism_media tm on tm.id =  svvt.media_id
            where svvt.task_id =  ".$taskId."";
        
        return  $this->runQuery($sql, true);
    }
    
    function getSubVenueVerificationDetails($id)
    {
      //  $sql = "select * from subvenue_list where id = ".$id."";
      $sql = "select subl.* , subr.facilityNameAr, subr.facilityNameEn, subr.tradeLicenseNumber, subr.amendmentRecordId, subr.venueLicenseNumber,
        subr.contact_name, subr.contact_mobile_no
        from subvenue_list subl 
        left join subvenues_ins_requests subr on subr.id =  subl.subvenueRequestId
        where  
        subl.id = ".$id."";
        return  $this->runQuery($sql, true);
    }

    function getSubVenueVerificationResult($id)
    {
        $taskData = array();
        
        $sql = "  select 
              svt.id, svt.status, svt.inspector_id, svt.media_id, svt.note, svt.submit_time, svt.task_id,
              tm.media_path, tm.id as 'media_id',  i.first_name as 'inspectorName'
              from [subvenue_verification_task] svt
              left join tourism_media tm on tm.id =  svt.media_id
              left join inspectors i on i.id = svt.inspector_id
              where svt.task_id =  ".$id."";
        
        $taskData =  $this->runQuery($sql, true);
        
        if(isset($taskData["id"]) && $taskData["id"]!="")
        {
            $mediaQuery = "  select
            tm.id, tm.media_path
            from [subvenue_verif_media] svm , tourism_media tm
            where svm.media_id =  tm.id
            and svm.subvenue_id   = ".$taskData["id"]."
            and svm.is_deleted =  0  ";
            $taskData["media"] =   $this->runQuery($mediaQuery);
            
            if(isset($taskData["media"][0]["media_path"] ) && $taskData["media"][0]["media_path"]!= "")
            {
                $taskData["media_path"] = $taskData["media"][0]["media_path"];
                $taskData["media_id"] = $taskData["media"][0]["id"];
            }
            
        }
        
        return  $taskData;
    }



    function getOnlyCorrectQuestionListByChecklistID($listID){

        $sql = "SELECT 
        q.id ,  qeo.id AS 'extra_option_id'
        FROM questions q  , question_options qo ,  question_extra_option qeo
        WHERE q.id =  qo.question_id AND qo.id =  qeo.option_id
        AND  q.list_id =  ".$listID." AND qeo.value = N'مستوفي'";

        return $this->runQuery($sql);
    }

    function getTaskRadius()
    {
        $sql   = "select * from general_setting where setting_key = 'task_radius'";
        $data = $this->runQuery($sql, true);
        return (isset($data["setting_value"]) && $data["setting_value"]!="")?$data["setting_value"]:0;
    }

    function getInspectorZoneAssignment($parameters = array()){

        $subQuery = "";

        if(isset($parameters["status"]) && $parameters["status"]=="completed" ){
            $subQuery.=" and za.zone_status = 'completed' ";
        }else if(isset($parameters["status"]) && $parameters["status"]=="notstarted" ) {
            $subQuery.=" and za.zone_status != 'completed' ";
        }


        if(isset($parameters["zone_id"]) && $parameters["zone_id"]!="" ){
            $subQuery.=" and z.id = ".$parameters["zone_id"]."";
        }

        if(isset($parameters["assigned_zone_id"]) && $parameters["assigned_zone_id"]!="" ){
            $subQuery.=" and za.id = ".$parameters["assigned_zone_id"]."";
        }

        if(isset($parameters["start_date"]) && $parameters["start_date"]!="" && isset($parameters["end_date"]) && $parameters["end_date"]!=""  && isset($parameters["status"]) && $parameters["status"]=="completed" ){
            $subQuery.=" AND  (convert(datetime, convert(varchar(10), za.completed_datetime, 102))  >=  convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and 
				convert(datetime, convert(varchar(10), za.completed_datetime, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) )";
        }

        if(isset($parameters["start_date"]) && $parameters["start_date"]!="" && isset($parameters["end_date"]) && $parameters["end_date"]!=""  && isset($parameters["status"]) && $parameters["status"]=="notstarted" ){
            $subQuery.=" AND  (convert(datetime, convert(varchar(10), za.start_date, 102))  >=  convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and 
				convert(datetime, convert(varchar(10), za.start_date, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) )";
        }

        if(isset($parameters["start_date"]) && $parameters["start_date"]!=""  && isset($parameters["end_date"]) && $parameters["end_date"]==""   && isset($parameters["status"]) && $parameters["status"]=="notstarted" ){
            $subQuery.=" AND  ( convert(datetime, convert(varchar(10), za.start_date, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102)) )";
        }


           $sql = " SELECT za.id, za.inspector_id, za.zone_id, za.zone_status,
            CONVERT(VARCHAR, za.completed_datetime, 20)  completed_datetime ,
            CONVERT(VARCHAR, za.on_way_datetime, 20)  on_way_datetime ,
            CONVERT(VARCHAR, za.start_date, 20)  start_date ,
            CONVERT(VARCHAR, za.started_datetime, 20)  started_datetime ,
            CONVERT(VARCHAR, za.due_date, 20)  due_date ,
            z.zone_name, z.zone_name_arabic , z.zone_status 'parent_zone_status'
            from zone_assignment za , zones z
                where z.id = za.zone_id 
                and za.inspector_id = ".$parameters["inspectorID"]."
                ".$subQuery."
                order by za.id desc  ";

         return $this->runQuery($sql);
    }

    function getZoneAssignment($inspectorID="")
    {
        $subQuery = "";
        if($inspectorID!=""){
            $subQuery= " where id in (select zone_id from zone_assignment where zone_assignment.inspector_id = ".$inspectorID.")";
        }
        $sql = "select id , zone_name , zone_status, zone_name_arabic from zones ".$subQuery."";
        return $this->runQuery($sql);
    }

    function checkIfFirstInsSubmitTask($task_id)
    {
        $isSubmitted = array("is_submitted"=>0 );

        $inspectorID = "";
        $taskInspector = $this->runQuery("  select ti.id, ti.inspectorID , ti.owner  from task_inspectors ti where taskID = ".$task_id."");

        if(is_array($taskInspector) && count($taskInspector) >0)
        {
            foreach ($taskInspector as $value)
            {
                if($value["owner"]==1){
                    $inspectorID= $value["inspectorID"];
                    break;
                }
            }

            if($inspectorID!="" && $inspectorID>0)
            {
                $isSubmitted["ownerID"] =  $inspectorID;

                $resultCount = $this->runQuery("select count(id) as 'resultCount'  from results where results.inspector_id = ".$inspectorID." and  results.task_id= ".$task_id."", true);

                if(isset($resultCount["resultCount"]) && $resultCount["resultCount"] > 0)
                {
                    $isSubmitted["is_submitted"] =1;
                }
            }
        }

        return $isSubmitted;

    }
	
	//check if offline task already exits

    function checkIfOfflineTaskAlreadyExists($parameters = array()){
        $sql = "select 
            t.id 
            from tasks t , task_inspectors ti 
            where t.id = ti.taskID and t.company_id= ".$parameters["CompanyID"]." and ti.inspectorID= ".$parameters["InspectorID"]." and t.offline_identifier='".$parameters["OfflineIdentifier"]."'";
        return $this->runQuery($sql, true);
    }

    function getClassificationCategoriesListForQuestions($ListID)
    {
         $sql = "select * from classification_categories where id in (
        select  classification_category_id from questions where list_id = ".$ListID."
        group by classification_category_id)";

        return $this->runQuery($sql);
    }

    /*
     * sprint 32
     * */

    function getTaskInspectorDetails($taskID)
    {
        $ownerID = "";
        $inspectors = "";

        $sql = "select
                ti.id, ti.inspectorID, ti.owner, i.uuid
                from task_inspectors ti
                inner join [inspectors] i on ti.inspectorID =  i.id 
                where ti.taskID=".$taskID."";

        $data = $this->runQuery($sql);

        if(is_array($data) && count($data) >0)
        {
            foreach ($data as $value)
            {
               if(isset($value["inspectorID"]) && $value["inspectorID"]!="")
               {
                   $inspectors.= ($inspectors!="")?",".$value["uuid"]:$value["uuid"];

                   if($value["owner"]==1)
                   {
                       $ownerID= $value["uuid"];
                   }
               }
            }
        }

      return  array("ownerID"=>$ownerID, "inspectors"=>$inspectors);
    }

    function getCompanyDataByTaskID($taskID)
    {
        $sql="select 
         c.id, c.sync_with_vms,  c.pro_email,c.email_address, c.company_name, c.company_name_arabic,	c.pro_contact_no,
         c.license_info,c.address, c.phone_no, c.contact_provider_name, c.contact_provided_by, c.contact_designation
        from tasks t , companies c 
        where t.company_id= c.id
        and t.id= ".$taskID."";

        return $this->runQuery($sql, true);
    }

    function getTaskAlreadyAssignedInspectors($taskID, $inspectorList="")
    {
        $subq= "";
        if(trim($inspectorList)!="")
        {
            $subq = " AND inspectorID not in (".$inspectorList.")";
        }

        $sql ="select *
        from task_inspectors where taskID=".$taskID."
        and owner = 0 ".$subq."";

        return $this->runQuery($sql);
    }

    /* .......end sprint 32*/
    /* .......start sprint 33*/
    function getEstablishmentACList($companyID="")
    {
        if($companyID!="")
        {
            $sql = "select 
                ac.id, ac.activity_code, ac.activity_name
                from company_activity_code cac 
                left join activity_codes ac on ac.id= cac.activity_id
                where cac.company_id= ".$companyID."";
            return $this->runQuery($sql);
        }else{
            return false;
        }

    }

    function getDST_QuestionsList()
    {
        $sql = "select
              dst_qc.* , dst_cat.title
              from dst_questions_category dst_qc, 
              dst_category_list dst_cat
              where dst_qc.dst_category_id=dst_cat.id ";

        return $this->runQuery($sql);
    }

    function getCategoryDetailsByListID($listID="")
    {
        if($listID!="")
        {
            $sql = "select
            ct.*
            from questionnaire_list ql
            left join company_types ct  on ct.id= ql.category_id
            where ql.id= ".$listID."";

            return $this->runQuery($sql, true);
        }else
        {
            return false;
        }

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

    function getCCEmailListByViolationID($violationIds="")
    {
        $result = array();
        if(isset($violationIds) && $violationIds!="")
        {
            $tempData = array();
             $sql = "select 
            vms_ec.id,  vms_ec.email_address, vms_el.violation_id, v.violation_code, v.violation_name_arabic as 'violation_name'
            from vms_email_config vms_ec,vms_email_violation_listing vms_el, violations v
            where vms_ec.id = vms_el.vms_email_id
            and v.id = vms_el.violation_id
            and vms_el.violation_id in (".$violationIds.")";


            $data = $this->runQuery($sql);
            $tempData=$data;
            $tempEmail = array();

            if(isset($data) && is_array($data) && count($data) > 0)
            {
                foreach ($data as $value)
                {
                    $emails = (isset($value["email_address"]) && $value["email_address"]!="")?explode(", ",$value["email_address"]):"";
                    if(isset($emails) && is_array($emails) && count($emails) > 0)
                    {
                        foreach ( $emails as $email)
                        {
                            $tempEmail[] = $email;
                        }
                    }

                }

                if(isset($tempEmail) && is_array($tempEmail) && count($tempEmail) > 0)
                {
                    $sortedEmails = array_unique($tempEmail);

                    if(isset($sortedEmails) && is_array($sortedEmails) && count($sortedEmails) > 0)
                    {
                        foreach ($sortedEmails as $sortedEmail)
                        {
                            $tempArray = array("Email"=>$sortedEmail);
                            $tempArray["Violations"]=$this->getViolationsByEmail($sortedEmail,$tempData );

                            $result[]= $tempArray;
                        }
                    }


                }
            }
        }


        return $result;

    }

    function getViolationsByEmail($sortedEmail,$tempData )
    {
        $violations = array();
        if(isset($tempData) && is_array($tempData) && count($tempData) > 0)
        {
            foreach ($tempData as $value)
            {
                $emails = (isset($value["email_address"]) && $value["email_address"]!="")?explode(", ",$value["email_address"]):"";
                if(isset($emails) && is_array($emails) && count($emails) > 0)
                {
                    foreach ( $emails as $email)
                    {
                        if(isset($email) && $email!="" && $email==$sortedEmail)
                        {
                            $violations[] = array("ViolationCode"=>$value["violation_code"], "ViolationName"=>$value["violation_name"]);
                        }
                    }
                }
            }
        }
        return $violations;
    }


    function getComplaintDetailsById($complaintId="")
    {
        if(isset($complaintId) && $complaintId!="" && is_numeric($complaintId))
        {
            $sql = "select icompt.id, icompt.company_id, icompt.referenceType,
                icompt.complaintTypeId, icompt.creator_id, icompt.note,
                icompt.[priority], icompt.[status], icompt.hosNote, icompt.[result], 
                icompt.referenceTaskId, icompt.modifiedOn,
                icompt.created_by, FORMAT (icompt.createdOn, 'yyyy-MM-dd hh:mm:ss tt') as  [createdOn]  ,
                c.company_name, c.company_name_arabic, c.license_info,
                fd.fullName [indName],  fd.fullName_Arabic [indName_Arb], 
                fd.contactNumber [indContact_Number], fd.emiratesID [indEmirateId],
                fd.passportNumber [indPassportNo], fd.drivingLicenseNo [indDrivingLicense],
                fd.tourismCode [indTcode],
                fd.countryCode,
                ct.name [complaintTypeName], ct.name_arabic [complaintTypeName_Arabic], 
                 COALESCE(
                CASE WHEN (icompt.created_by='bsadmin' OR icompt.created_by='cst') THEN (select top 1 admin.admin_name  from  admin where admin.admin_id= icompt.creator_id ) ELSE NULL END,
                CASE WHEN icompt.created_by='hos' THEN (select top 1 inspection_hos.full_name  from  inspection_hos where inspection_hos.id= icompt.creator_id ) ELSE NULL END
                ) 'creater',
                cs.sectionName,
				hos.full_name 'hosName',
				icompt.hos_id,
				icompt.departmentId,
				icompt.attachment

                from [individual_complaints] icompt
                left join companies c on c.id = icompt.company_id
                left join [freelance_drivers] fd on fd.id =  icompt.individual_id
                left join complaint_types ct on ct.id =  icompt.complaintTypeId  
                left join inspection_hos hos on hos.id = icompt.hos_id
				left join complaint_sections cs on cs.id =  icompt.departmentId
                where icompt.id =".$complaintId." ";
                return $this->runQuery($sql, true);

        }else
        {
            return false;
        }

    }

    // hh classification  units  details

    function getHHClassificationUnitAndOperator($id, $type)
    {
        $data = array();
        $sql = "select * from hh_unit_operator where [hh_cls_id] =  ".$id." AND [name]= '".$type."'";
        $data =  $this->runQuery($sql, true);
        if(isset($data["id"]) &&  $data["id"]!= "")
        {
            $data["fields"] =  $this->getHHClassificationUnitAndOperatorFields($data["id"]);
        }
        return $data;
    }
    function getHHClassificationUnitAndOperatorFields($id)
    {
        $result  = array();
        $sql = "select * from hh_cls_customfields where unit_id = ".$id."";
        $data =  $this->runQuery($sql);
        if(isset($data) &&  is_array($data) && count($data) > 0)
        {
            foreach($data as $k=>$value){
                $value["field_values"]= $this->getHHClassificationUnitAndOperatorFieldsValues($value["id"]);
                $result[] =  $value;
            }
        }

        return $result;
    }

    function getHHClassificationUnitAndOperatorFieldsValues($id)
    {
        $sql = "select * from hh_cls_customfieldvalues  where  field_id = ".$id."";
        return   $this->runQuery($sql);
    }

    function getOperatorRegistrationFields($id)
    {
        $result  = array();
        $sql = "select * from hh_operator_customfields where unit_id =  ".$id."";
        $data =  $this->runQuery($sql);
        if(isset($data) &&  is_array($data) && count($data) > 0)
        {
            foreach($data as $k=>$value){
                $value["field_values"]= $this->getOperatorRegistrationFieldsValues($value["id"]);
                $result[] =  $value;
            }
        }

        return $result;
    }

    function getOperatorRegistrationFieldsValues($id)
    {
        $sql = "select * from hh_operator_customfieldvalues where field_id = ".$id."";
        return   $this->runQuery($sql);
    }



    function getOperatorRegistrationContacts($id)
    {
        $sql = "select * from  hh_operator_contacts where unit_id= ".$id."";
        return   $this->runQuery($sql);
    }








}
?>