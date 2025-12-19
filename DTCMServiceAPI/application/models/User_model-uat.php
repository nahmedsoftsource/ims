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
		$sql = "SELECT user_id FROM users WHERE user_id = $userId AND `user_status` = 'ACTIVE'";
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
			WHERE u.`id` = ".$userId."";
  		return  $this->runQuery($sql, true);			
	}
	
	//...............................login user
	function loginUser($username, $user_password)
	{

		  $sql = "SELECT u.`id`, u.`email`, u.`username`, u.`role` , u.`display_name` FROM users u WHERE u.`username` = '".$username."' AND u.`password` = md5('".$user_password."')";
		 return $this->runQuery($sql, true);
	}

    function loginInspector($username, $password)
    {
        $result = array();
        $this->db->select("id , first_name , last_name , contact_no, contact_no, role_id , username , status,  inactive_sdate, inactive_edate , inactive_note");
        $this->db->from('inspectors');
        $this->db->where( array("username" => $username, "password"=>md5($password)));
        $data =  $this->db->get()->row_array();
        if(is_array($data) && count($data)>0)
        {
            $result =  $this->getInspectordetailById($data["id"]);
            $result["assigned_categories"] = $this->getInspectorAssignedCategories($data["id"]);

        }

        return $result;
    }

    function getInspectordetailById($id)
    {
        $result = array();
        $sql = "SELECT
            i.`id`,
            i.`address`,
            i.`contact_no`,
            i.`email`,
            i.status,
            i.`first_name` AS 'full_name',
            i.`username`,
            i.latitude,
            i.longitude,
            ins_hos.`full_name` AS 'hos_name',
            ins_hos.`mobile_no` AS 'hos_contact_no',
            ins_hos.`email` AS 'hos_email',
            j.jobTitle as 'job',
             i.`employee_id`,
             i.inactive_sdate,
             i.inactive_edate,
             i.inactive_note,
             i.active_lang,
            GROUP_CONCAT(DISTINCT(g.`group_name`)) AS 'shift'
            FROM
            `inspectors` i

            LEFT JOIN `inspection_hos` ins_hos ON ins_hos.`id` = i.`hos_id`
            LEFT JOIN `assigned_group` ag ON  ag.`inspector_id` = i.`id`
            LEFT JOIN `groups` g ON g.`id` =  ag.`group_id`
            LEFT JOIN jobs j on j.id = i.job_id


            WHERE i.id=".$id."";
        $result =  $this->runQuery($sql, true);
        $result["assigned_categories"] = $this->getInspectorAssignedCategories($id);
        return $result;
    }


    function getInspectorAssignedCategories($inspectorID){
        $sql = "SELECT GROUP_CONCAT(iac.categoryID) as 'assigned_categories' FROM `inspector_assigned_categories` iac WHERE iac.inspectorID = ".$inspectorID."";
        $data =  $this->runQuery($sql, true);

        return $data["assigned_categories"];
    }
    function getInspectorTaskLists($inspector_id)
    {
        $result = array();
                   $sql = "SELECT
              DISTINCT(t.id) AS 'task_id',
              ql.`list_title`,
              ql.`id` AS 'list_id',
              ct.id as 'category_id',
              t.`task_name`,
              t.`task_notes`,
              DATE_FORMAT(t.`due_date`,
              '%b %d %Y %h:%i %p') AS 'due_date',
              DATE_FORMAT(
                t.`start_date_time`,
                '%b %d %Y %h:%i %p'
              ) AS 'start_date_time',
              t.priority,
              t.company_id,
              t.`task_status`,
              t.`points_for_company`,
              t.`points_for_inspector`,
              t.`inspector_earned_points`,
              t.`company_earned_points`,
              t.created_by,
              it.ins_type_name,
              it.ins_type_name_arb,
              t.inspection_type,
              t.waiting_for_audit,
              t.parent_task_id
             

            FROM
              `tasks` t
            LEFT JOIN
              `questionnaire_list` ql ON ql.`id` = t.`list_id`
            LEFT JOIN 
                company_types ct on ct.id =  ql.category_id
            LEFT JOIN
              `companies` c ON c.`id` = t.`company_id`
            LEFT JOIN
              `task_inspectors` ti ON ti.taskID = t.id
            LEFT JOIN
              `inspectors` i ON i.`id` = ti.inspectorID
            LEFT JOIN
              inspection_types it ON it.id = t.inspection_type_id
           
            WHERE
              (
                t.task_status != 'completed' AND t.task_status != 'waiting_for_approval' AND t.task_status != 'unfinished'
              ) AND  (i.`id` = ".$inspector_id."  AND t.id not in (select taskID from inspection_notes where taskID = t.id AND  inspectorID = ".$inspector_id.")) AND  DATE(t.start_date_time) <=  '".date('Y-m-d', time())."' order by t.due_date, t.priority  desc";
        $data  = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $task)
            {

                if(isset($task['incidentID']) && $task['incidentID']!="")
                {
                    $task['incident_media'] = $this->getIncidentMediaByID($task["incidentID"]);
                }

                if(isset($task['company_id']) && $task['company_id']!="")
                {
                    $task['company'] = $this->get_company_information($task['company_id']);
                }

                $task_status = $task['task_status'] ;
                if($task_status=='notstarted')
                    $status = "Not Started";
                else if($task_status=='completed')
                    $status = "Completed";
                else if($task_status =="reschedule")
                    $status = "Rescheduled";
                else
                    $status = $task_status;


                $task['task_status'] = $status;


                $result[] =  $task;
            }
        }

        return $result;
    }

    function getIncidentMediaByID($id)
    {
        $sql = "SELECT
            tm.media_path, tm.media_type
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
              ql.`list_title`,
              ql.`id` AS 'list_id',
              t.`task_name`,
              t.`task_notes`,
              DATE_FORMAT(t.`due_date`,
              '%b %d %Y %h:%i %p') AS 'due_date',
              DATE_FORMAT(
                t.`start_date_time`,
                '%b %d %Y %h:%i %p'
              ) AS 'start_date_time',
              t.priority,
              t.company_id,
              t.`task_status`,
              t.`points_for_company`,
              t.`points_for_inspector`,
              t.`inspector_earned_points`,
              t.`company_earned_points`,
              t.created_by,
              it.ins_type_name,
              it.ins_type_name_arb,
              t.inspection_type,
              t.waiting_for_audit,
              t.parent_task_id
            FROM
              `tasks` t
            LEFT JOIN
              `questionnaire_list` ql ON ql.`id` = t.`list_id`
            LEFT JOIN
              `companies` c ON c.`id` = t.`company_id`
            LEFT JOIN
              `task_inspectors` ti ON ti.taskID = t.id
            LEFT JOIN
              `inspectors` i ON i.`id` = ti.inspectorID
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

    function get_company_information($id)
    {
       /* $sql = "SELECT
                c.*, a.`area_name`, ct.`type_name`, cg.`group_name`
                FROM `companies` c
                LEFT JOIN `areas` a ON a.`id`  = c.`area_id`
                LEFT JOIN `company_types` ct ON ct.`id` = c.`type_id`
                LEFT JOIN `company_groups` cg ON cg.`id` = c.`cg_id`
                WHERE c.`id` =  ".$id."";*/
        $sql = "SELECT
             c.*, a.`area_name`,  cg.`group_name`, GROUP_CONCAT(DISTINCT(ct.`type_name`)) as 'type_name', GROUP_CONCAT(DISTINCT(CONCAT(ac.activity_name,' (',ac.activity_code,')'))) AS 'activity_code'
             FROM `companies` c
             LEFT JOIN `areas` a ON a.`id`  = c.`area_id`
             LEFT JOIN `company_groups` cg ON cg.`id` = c.`cg_id`
               LEFT JOIN	 company_activity_code cac on cac.company_id =  c.id
              left  join activity_codes  ac on ac.id =  cac.activity_id
              left join category_activity_code mcac  on ac.id =  mcac.activity_id
              left JOIN company_types ct on ct.id =  mcac.category_id
            where c.id  = ".$id."";

        return $this->runQuery($sql, true);
    }


    function getInspectorCompletedTaskListDetails($inspector_id, $start_date="", $end_date="")
    {
        $result = array();
        $dateq = "";
        if($start_date!="" && $end_date!="")
        {
            $dateq = " AND  (t.`due_date` >= '".$start_date."' and t.`due_date` <= '".$end_date."') ";
        }

          $sql = "SELECT
                t.`id`,
                t.`company_id`,
                t.`task_name`,
                t.`task_notes`,
                t.`task_status`,
                DATE_FORMAT(
                    t.`due_date`, '%b %d %Y %h:%i %p'
                ) as 'due_date'
            FROM
                `tasks` t,
                task_inspectors ti
            where
                ti.taskID = t.id
                AND t.`task_status` = 'completed' AND  ti.inspectorID = ".$inspector_id."  ".$dateq." ";

       return $this->runQuery($sql);


    }

    function getInspectorMarkedViolations($id)
    {
        $sql = "SELECT

        v.`violation_name`, v.`violation_code`, v.`first_amount`, v.`second_amount`, v.`third_amount`
        FROM `results` r
        LEFT JOIN `violations` v ON v.`id` =  r.`violation_code`

        WHERE r.`task_id` =  10
        AND r.`violation_code`!=''";
        return $this->runQuery($sql);
    }

    function getInspectorAllTasksReport($inspector_id, $start_date='', $end_date='', $violation_flag = "report")
    {

        $result = array();

        $dateq = "";
        $violationQ = "";
        if($violation_flag =="violations"){
            $violationQ = " AND vh.task_id is not null";
        }

        if($start_date!="" && $end_date!="")
        {
            $dateq = " AND t.due_date  >= '".$start_date."' AND t.due_date  <= '".$end_date."' ";
        }



         $sql = "SELECT
                DISTINCT(t.id),
                ti.inspectorID as 'inspector_id',
                t.company_id,
                t.list_id,
                t.task_name,
                t.`task_notes`,
                t.created_by,
                t.priority,
                t.completed_date,
                c.company_name,
                c.company_name_arabic,
                ql.list_title,
                DATE_FORMAT(
                    t.`due_date`, '%b %d %Y %h:%i %p'
                ) as 'due_date'
            FROM
                tasks t

                LEFT OUTER JOIN violation_history    vh on t.id = vh.task_id
                left join companies c on c.id  = t.company_id
                left join questionnaire_list ql on ql.id = t.list_id
                left join task_inspectors ti on ti.taskID = t.id

                left join inspectors i on i.id =  ti.inspectorID
            where

                 t.task_status = 'completed'
                AND i.id = ".$inspector_id."
                AND date(t.completed_date) >= '".$start_date."'
                AND date(t.completed_date) <= '".$end_date."'
                ".$violationQ;

        $data = $this->runQuery($sql);

        if (is_array($data) && count($data) > 0) {
            foreach ($data as $value) {
                $task_notes = $this->get_table_colums("inspection_notes", "taskNotes", " WHERE inspectorID= ".$inspector_id." AND taskID = ".$value["id"]."", true);
                $value['inspector_task_notes'] = isset($task_notes["taskNotes"])?$task_notes["taskNotes"]:"";
                $value['questions'] = $this->get_list_questions($value['list_id'], $value['id']);
                $result[] = $value;
            }
        }
          return $result;
    }


    function getTaskHistory($id)
    {
        $result = array();

        $sql = "SELECT t.id, t.inspector_id, t.company_id, t.list_id, t.task_name, t.`task_notes`, t.created_by, c.company_name, ql.list_title, DATE_FORMAT( t.`due_date`, '%b %d %Y %h:%i %p') as 'due_date'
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
    function get_list_questions($id, $is_result_flag = '')
    {
        $result = array();
        $extra_q = "";
        $taskq = "";



            $sql = "SELECT q.*, (select count(id) from violation_history where question_id= q.id ) as 'violation_count',
        (select  count(id) from warnings where question_id = q.id ) as 'warning_count' FROM `questions` q  WHERE q.`list_id`   = ".$id.$extra_q;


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

    function getResultMedia($id)
    {
        $sql = "SELECT
        m.`id`, m.`media_path`, m.`media_type`, r.notes
        FROM `user_uploaded_media` um, `tourism_media` m, results r
        WHERE m.`id` = um.`media_id`
        AND r.id = um.result_id
        AND um.`result_id` =  ".$id."";
        return $this->runQuery($sql);
    }

    function get_question_options($question_id, $is_result_flag = false)
    {
        $result = array();
        $data =  $this->runQuery("SELECT * FROM `question_options` WHERE `question_id` = ".$question_id."");
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $option)
            {
                if($option['option_type']=="radio" ||$option['option_type']=="checkbox" ||$option['option_type']=="drop_down")
                {
                    $option['extra_options'] = $this->get_extra_options($option['id'], $is_result_flag);
                } else {
                    if($is_result_flag)
                        $option['is_selected'] = $this->check_is_option_is_selected($option['id'], $is_result_flag);
                }
                if ($is_result_flag) {
                    if ($option['option_type'] == "request_to_attend") {
                        $option['date'] = $this->get_option_date($option['id'], $is_result_flag);
                    } else if ($option['option_type'] == "warning") {

                        $option['warning_duration'] = $this->get_option_date($option['id'], $is_result_flag);
                    }
                }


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
               eo.*,  v.violation_name,  v.violation_code, CONCAT(v.`violation_code`, ' ', v.`violation_name`) AS 'valication_code'
               FROM `question_extra_option` eo
               LEFT JOIN `violations` v ON v.`id` = eo.`violation_id` WHERE `option_id` = ".$id."";

        $data =   $this->runQuery($sql);
        if ($task_id) {
            if (is_array($data) && count($data) > 0) {
                foreach ($data as $value) {
                    $value['is_selected'] =  $this->check_is_option_is_selected($value['id'], $task_id);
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
            `questions` q,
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
        $result = 0;
        $sql = "SELECT `id` FROM `results` WHERE `extra_option_id` = ".$id." AND task_id = ".$task_id."";
        $data = $this->runQuery($sql, true);
        if(is_array($data) && count($data)>0)
        {
            $result = 1;
        }
        return $result;

    }

    function get_inspector_previous_status_log($inspector_id, $search_status)
    {
         $sql = "SELECT id FROM `inspector_log` WHERE `inspector_id` = ".$inspector_id."  AND inspector_log.`type` = '".$search_status."'  ORDER BY id DESC LIMIT 0, 1 ";
        return $this->runQuery($sql, true);
    }

    function getCivilDefenseQuestionList($list_id)
    {
        $sql = "SELECT * FROM `civildefense_questions` WHERE list_id = " . $list_id . "";
        return $this->runQuery($sql);
    }

    /*
     * Sprint 2
     * **/

    function getTotalCompanies($query, $type)
    {
        if ($type == "name") {
            $where = " where (company_name like '" . $query . "%' or company_name_arabic like '" . $query . "%')";
        } else {
            $where = " where license_info like '" . $query . "%'";
        }

        $sql = "select count(id) as 'record' from companies ".$where."";
        $data = $this->runQuery($sql, true);
        return $data['record'];
    }

    function searchCompanies($license_no = "", $company_name = "")
    {
        $flag = false;
        $subq = "";

        if ($license_no != "") {
            $subq .= ($flag) ? " AND c.license_info like '%" . $license_no . "%'" : "  c.license_info like '%" . $license_no . "%'";
            $flag = true;
        }

        if ($company_name != "") {
            $subq .= ($flag) ? " AND (c.company_name like '%" . $this->db->escape($company_name) . "%' OR  c.company_name_arabic like '%" . $this->db->escape($company_name) . "%')" : "  (c.company_name like '%" . $company_name . "%' OR  c.company_name_arabic like '%" . $company_name . "%')";
            $flag = true;
        }


        if ($subq != "") {
            $subq = " AND " . $subq;
        }

        $sql = "select id, company_name, company_name_arabic, license_info
        from companies c WHERE c.sync_with_vms = 1 " . $subq . "
        LIMIT 0, 20";

        return $this->runQuery($sql);
    }

    function getCompanyDetailById($companyId)
    {
        $result = array();
        $sql = "SELECT
              c.*,
              GROUP_CONCAT(ac.id) AS 'activity_id',
              GROUP_CONCAT(CONCAT(
                        ac.activity_name,
                        ' (',
                        ac.activity_code,
                        ')'
                      )) AS 'activity_code'
            FROM
              companies c
            LEFT JOIN company_activity_code cac ON cac.company_id = c.id
            LEFT JOIN activity_codes ac ON ac.id = cac.activity_id
            WHERE c.id = ".$companyId."";
        $result = $this->runQuery($sql, true);
        if(is_array($result) && count($result)>0)
        {
            if($result['activity_id']!="" )
                $result['categories'] = $this->getCompanyCategoriesByActivityCode($result['activity_id']);
        }

        return $result;
    }

    private function getCompanyCategoriesByActivityCode($activityCode)
    {
        $sql = "SELECT
              ct.id,
              ct.type_name AS 'category_name'
            FROM
              company_types ct,
              category_activity_code cac
            WHERE
              cac.category_id = ct.id AND cac.activity_id  in(".$activityCode.") group by ct.id";
        return $this->runQuery($sql);
    }


    /*
     * Get task detail for VMS
     * **/

    function  getTaskDetailByID($id)
    {
        $data = array();

        $sql = "select
                c.license_info,  c.company_name, c.company_name_arabic, it.ins_type_id, c.id as 'company_id', c.alternativeNumber

                from tasks t
                left join companies c on c.id =  t.company_id
                left join inspection_types it on it.id = t.inspection_type_id
               where t.id =  ".$id."";
        $data =  $this->runQuery($sql, true);

        if(is_array($data) &&  count($data)>0)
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
              `company_activity_code` cac
            LEFT JOIN
              companies c ON c.id = cac.`company_id`
            LEFT JOIN
              activity_codes ac ON ac.id = cac.`activity_id`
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
        q.question_desc , w.warning_duration, w.entry_datetime
        from warnings w
        left join questions q on q.id =  w.question_id
        where w.company_id =  " . $companyId . "";

        return $this->runQuery($sql);

    }

    function getTaskViolationHistory($taskID)
    {
        $result = array();
        $sql = "SELECT   v.`violation_id`, v.violation_code, v.violation_name, v.violation_name_arabic, vh.result_id
            FROM `violation_history` vh
            LEFT JOIN violations v on v.id = vh.`violation_id`
        where vh.task_id = ".$taskID."";

        $data = $this->runQuery($sql);

        if(is_array($data) && count($data)>0)
        {
            foreach($data as $value)
            {
                $value['media'] =  $this->getViolationMedia($value["result_id"]);
                $result[] = $value;
            }
        }

        return $result;
    }

    function getViolationMedia($resultID )
    {

        $sql = "SELECT
        tm.media_path, tm.media_type
        FROM `user_uploaded_media`  um
        left join tourism_media tm on tm.id = um.`media_id`
        where um.result_id = ".$resultID."";

        return $this->runQuery($sql);
    }

    function getViolationMediaByID($mediaID )
    {

        $sql = "SELECT
              v.`violation_id`,
              v.violation_code,
              vh.result_id,
              tm.media_type,
              tm.media_path
            FROM
              `violation_history` vh,
              violations v,
              results r,
              tourism_media tm,
              user_uploaded_media uum
            WHERE
              v.id = vh.`violation_id` AND r.id = uum.result_id AND tm.id = uum.media_id AND  r.id =  vh.result_id  and   uum.id = ".$mediaID."";

        return $this->runQuery($sql, true);
    }

    function updateTaskStartedStatus($inspectorID, $status)
    {
        $sql = "UPDATE tasks set task_status = 'notstarted'
              where tasks.task_status = '".$status."' and tasks.id in (select taskID from task_inspectors WHERE inspectorID = ".$inspectorID.")";
        $this->db->query($sql);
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
                  c.company_note,
                  c.pro_name,
                  c.pro_email,
                  c.pro_contact_no,
                  GROUP_CONCAT(
                    DISTINCT(
                      CONCAT(
                        ac.activity_name,
                        ' (',
                        ac.activity_code,
                        ')'
                      )
                    )
                  ) AS 'activity_code'
                FROM
                  companies c,
                  company_activity_code cac,
                  activity_codes ac


                WHERE
                  cac.company_id = c.id AND ac.id = cac.activity_id
                GROUP BY
                  c.id LIMIT ".$start.", ".$limit."";

        return  $this->runQuery($companySql );

    }
    function getCompaniesDump()
    {
        $result = array();
        /*$companySql = "select DISTINCT(c.id), c.company_name, c.company_name_arabic, c.license_info, c.license_issue_date,
          c.license_expire_date, c.landline, c.phone_no, c.email_address, c.pro_name, c.pro_email, c.pro_contact_no, c.latitude,
           c.longitude, c.category_name, c.category_name_arb, c.alternativeNumber, c.activityType, c.activityType_Arb, c.created_date,
           c.address_note,c.company_note, c.pro_name, c.pro_email, c.pro_contact_no, GROUP_CONCAT(DISTINCT(CONCAT(ac.activity_name,' (',ac.activity_code,')'))) AS 'activity_code'
           from companies c , company_activity_code cac, activity_codes ac, category_activity_code mcac, company_types ct
           WHERE cac.company_id = c.id AND ac.id = cac.activity_id AND ac.id = mcac.activity_id AND ct.id = mcac.category_id
          group by c.id ";

        $result["companies"] = $this->runQuery($companySql );
        $result["activityCodes"] = $this->runQuery("select * from activity_codes");
        $result["categories"] = $this->runQuery("select * from company_types");
        $result["catActCodes"] = $this->runQuery("select * from category_activity_code");
        $result["companyActCodes"]  = $this->runQuery("select * from company_activity_code");*/

        //$result["questionList"]   = $this->runQuery("select * from questionnaire_list" );

        $qlist  = $this->runQuery("select * from questionnaire_list" );
        $result["questionList"]  =  $qlist;
        foreach($qlist as $list)
        {
            $questionCheckList[] = $this->get_list_questions($list["id"]);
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
            FROM `notifications`  n
            left join tasks t on t.id  = n.task_id
            WHERE n.user_id = ".$user_ID."

            order by n.id desc limit 0, 30";

        $data = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $value){
                if($value["task_id"]!="" &&  $value["task_id"] > 0 && $value["list_id"]!="")
                {
                    $value["task"] = $this->getInspectorTaskById($value["task_id"]);
                }

                $result[] =  $value;
            }
        }

        return $result;
    }

    function getShiftInspectors($group_IDs)
    {
          $sql = "select
              i.id,
              i.first_name AS 'name',
              i.status,
              i.latitude,
              i.longitude,
              i.inactive_note
              from inspectors i
              left join assigned_group ag on ag.inspector_id =  i.id
              left join groups g on g.id =  ag.group_id
             where g.id in (".$group_IDs.")  group by i.id order by i.first_name";
       return  $this->runQuery($sql);
    }



}
?>