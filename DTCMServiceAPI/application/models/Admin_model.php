<?php
class Admin_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }
    /******************************.................General Functions.............................***********************/
    function loginAdmin($admin_name, $password)
    {

        $this->db->select("*");
        $this->db->from('admin');
        $this->db->where( array("admin_name" => $admin_name, "admin_password"=>MD5($password)));
        return $this->db->get()->row_array();

        // $sql = "SELECT * FROM admin WHERE admin_name = '" . $admin_name . "' AND admin_password = MD5('" . $password . "') AND role = '".$role."'";
        //return $this->runQuery($sql, true);
    }

    function loginHOS($username, $password)
    {
        $this->db->select("*");
        $this->db->from('inspection_hos');
        $this->db->where(array("username"=>$username, "password"=>MD5($password)));
        return $this->db->get()->row_array();

        // $sql = "SELECT * FROM admin WHERE admin_name = '" . $admin_name . "' AND admin_password = MD5('" . $password . "')";
        //return $this->runQuery($sql, true);
    }

    function get_details_by_id($table, $id)
    {
        $sql = "SELECT * FROM ".$table."  WHERE id = ".$id."";
        return $this->runQuery($sql, true);
    }
    function getInspector($parameters)
    {

        $present_flag = false;
        $where = "";

        if(isset($parameters["list_id"]))
        {
            $where .= ($present_flag) ? " AND i.id NOT IN (SELECT  inspector_assigned_list.inspector_id FROM inspector_assigned_list WHERE inspector_assigned_list.list_id = ".$parameters["list_id"].")":"  i.id NOT IN (SELECT  inspector_assigned_list.inspector_id FROM inspector_assigned_list WHERE inspector_assigned_list.list_id = ".$parameters["list_id"].")";
            $present_flag =  true;
        }

        if(isset($parameters["group_id"]))
        {
            $where .= ($present_flag) ? " AND  g.id=".$parameters["group_id"]."" : "   g.id=".$parameters["group_id"]."" ;
            $present_flag =  true;
        }

        if(isset($parameters["role"]) && $parameters["role"] =="hos")
        {
            $where .= ($present_flag) ? " AND  i.hos_id=".$parameters["admin_id"]."" : "   i.hos_id=".$parameters["admin_id"]."" ;
            $present_flag =  true;
        }

        if($where!=""){
            $where = " WHERE ".$where;
        }

        $limitq = "";
        if (isset($parameters["limit"]) && isset($parameters["start"])){
            $limitq = " LIMIT " . $parameters["start"] . ", " . $parameters["limit"] . "";
        }


        $sql = "SELECT
                    i.id,
                    i.role_id,
                    i.address,
                    i.contact_no,
                    i.email,
                    i.picture,
                    i.first_name AS 'name',
                    i.username,
                    i.latitude,
                    i.longitude,
                    ins_hos.full_name AS 'hos_name',
                    ins_hos.mobile_no AS 'hos_contact_no',
                    ins_hos.email AS 'hos_email',
                    j.jobTitle as 'job',
                        d.departmentName as 'department',
                    i.employee_id,
                    GROUP_CONCAT(g.group_name) AS 'shift'
                    FROM
                    inspectors i

                    LEFT JOIN inspection_hos ins_hos ON ins_hos.id = i.hos_id
                    LEFT JOIN assigned_group ag ON  ag.inspector_id = i.id
                    LEFT JOIN groups g ON g.id =  ag.group_id
                    LEFT JOIN jobs j on j.id = i.job_id
                    LEFT JOIN departments d on d.id =  i.department_id
                     ".$where." GROUP BY i.id ".$limitq;
        return $this->runQuery($sql);
    }

    function getInspectordetailById($id)
    {
        $sql = "SELECT
            i.id,
            i.role_id,
            i.address,
            i.contact_no,
            i.email,
            i.picture,
            i.status,
            i.first_name AS 'name',
            i.username,
            i.latitude,
            i.longitude,
            ins_hos.full_name AS 'hos_name',
            ins_hos.mobile_no AS 'hos_contact_no',
            ins_hos.email AS 'hos_email',
            j.jobTitle as 'job',
                i.employee_id,
        
        STUFF((SELECT ',' + (g.group_name)
        FROM groups g , assigned_group ag
        WHERE  g.id =  ag.group_id and ag.inspector_id =  ".$id."
        FOR XML PATH('')),1,1,'') AS 'shift',
        
        STUFF((SELECT ',' + (ct.type_name)
        FROM company_types ct , inspector_assigned_categories  iac
        WHERE  ct.id =  iac.categoryID and iac.inspectorID =  ".$id."
        FOR XML PATH('')),1,1,'') AS 'categories'
                
        FROM
        inspectors i
        LEFT JOIN inspection_hos ins_hos ON ins_hos.id = i.hos_id
        LEFT JOIN jobs j on j.id = i.job_id
        WHERE i.id=".$id."";

        return $this->runQuery($sql, true);
    }

    function getViolationListing($limit='', $start='')
    {

        $limitq = "";
        if ($limit != "")
            $limitq = " LIMIT " . $start . ", " . $limit . "";

        $sql = "SELECT * FROM violations ".$limitq;
        return $this->runQuery($sql);
    }

    function getViolationHistoryListing($parameters)
    {


        $result = array();
        $typeq= "";
        $limitq = "";
        $present_flag = false;

        if (isset($parameters["start"]) && isset($parameters["limit"]))
            $limitq = " LIMIT " . $parameters["start"] . ", " . $parameters["limit"] . "";


        if (isset($parameters["category_id"])  && $parameters["category_id"] != "") {
            $typeq .= ($present_flag)?" AND c.type_id = " . $parameters["category_id"] . "":" c.type_id = " . $parameters["category_id"] . "";
            $present_flag = true;
        }

        if ( isset($parameters["company_id"]) && $parameters["company_id"] != "") {
            $typeq .=  ($present_flag)? "  AND vh.company_id = " . $parameters["company_id"] . "" :"  vh.company_id = " . $parameters["company_id"] . "" ;
            $present_flag =  true;
        }

        if ( isset($parameters["inspector_id"]) && $parameters["inspector_id"] != "") {
            $typeq .=  ($present_flag)? " AND vh.inspector_id = " . $parameters["inspector_id"] . "" :  "  vh.inspector_id = " . $parameters["inspector_id"] . "";
            $present_flag = true;
        }

        if (isset($parameters["role"]) &&   $parameters["role"] =="hos" && $parameters["admin_id"]!="") {
            $typeq .=  ($present_flag)? " AND i.hos_id = " . $parameters["admin_id"] . "" :  "  i.hos_id = " . $parameters["admin_id"] . "";
            $present_flag = true;
        }


        if (isset($parameters["inspector_id"]) && $parameters["inspector_id"] != "" &&  isset($parameters["company_id"]) && $parameters["company_id"]!="") {
            $typeq .=  ($present_flag)? "  AND vh.inspector_id = " . $parameters["inspector_id"] . " AND vh.company_id=".$parameters["company_id"]."" : "  vh.inspector_id = " . $parameters["inspector_id"] . " AND vh.company_id=".$parameters["company_id"]."";
            $present_flag = true;
        }


        if($typeq!="")
        {
            $typeq = " WHERE ".$typeq;
        }

        $sql = "SELECT
          vh.*,
          r.id AS 'result_id',
          r.task_id,
          c.company_name, c.company_name_arabic,
          CONCAT(
            i.first_name,
            ' ',
            i.last_name
          ) AS 'name',
          v.violation_code,
          v.violation_name,
          v.first_amount ,
          vh.entry_datetime,
          t.list_id,
          i.latitude,
          i.longitude,
          r.notes
        FROM
          violation_history vh
          LEFT JOIN violations v  ON v.id = vh.violation_id
          LEFT JOIN inspectors i  ON i.id = vh.inspector_id
          LEFT JOIN companies c  ON c.id = vh.company_id
          LEFT JOIN results r  ON r.id = vh.result_id
          LEFT JOIN tasks t ON t.id = r.task_id ".$typeq.$limitq;
        $data = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $value)
            {
                //$company_id = $value['company_id'];
                //$inspector_id = $value['inspector_id'];
                //$resutl_id =  ;
                //$value['company_data'] =  $this->get_table_colums('companies', '*', ' WHERE id='.$company_id.'', true);
                //$value['inspector_data'] =  $this->get_table_colums('inspectors', '*', ' WHERE id='.$inspector_id.'', true);
                $value['media'] = array();
                if(isset($value['result_id']) && $value['result_id']!="")
                {
                    $value['media'] = $this->getResultMedia($value['result_id']);
                }

                $result[] =  $value;
            }
        }

        return $result;

    }



    function get_task_list($completed_flag= '', $status='', $category_id='', $extq='', $limit='', $start='')
    {


        $result= array();
        $subq="";
        $limitq = "";


        if($limit!="")
        {
            $limitq =  " LIMIT ".$start." , ".$limit."";
        }
        if($status!="")
        {
            $subq = " WHERE t.task_status='".$status."'";
            /* if ($status == "completed") {
                 $subq = " WHERE t.task_status ='completed'";
             }*/
            if($status =="notstarted")
            {
                $subq = "WHERE (t.task_status ='notstarted' OR  t.task_status = 'on_way')";
            }
            if($category_id!="")
                $subq.=" AND ql.category_id=".$category_id."";
        }
        else
        {
            $subq = "WHERE t.task_status  !='completed'";
            if($completed_flag)
                $subq = "WHERE t.task_status  ='completed'";

            if($category_id!="")
                $subq.=" AND ql.category_id=".$category_id."";
        }



        if($extq!="")
        {
            $subq.=$extq;
        }


        $sql = "SELECT  t.*, ql.list_title, c.company_name, c.license_info, c.pro_name, c.pro_email,c.pro_contact_no,    c.company_name_arabic, i.first_name AS 'inspector_name',
          ia.first_name  AS 'auditor_name',  ct.type_name, ct.id AS 'category_id' , tm.media_path  AS 'inspector_media',
           tm2.media_path AS 'co_inspector_media', tm3.media_path AS 'manager_media'
         FROM
           tasks t
           LEFT JOIN questionnaire_list ql  ON ql.id = t.list_id
           LEFT JOIN companies c ON c.id = t.company_id
           LEFT JOIN inspectors i ON i.id = t.inspector_id
           LEFT JOIN inspectors ia  ON ia.id = t.auditor_id
           LEFT JOIN company_types ct ON ct.id = ql.category_id
           LEFT JOIN tourism_media tm ON tm.id =  t.inspector_signiture
           LEFT JOIN tourism_media tm2 ON tm2.id =  t.co_inspector_signiture
           LEFT JOIN tourism_media tm3 ON tm3.id =  t.manager_signiture ".$subq." order by t.due_date, t.priority  desc   ".$limitq;
        $data = $this->runQuery($sql);
        if ($completed_flag=="") {
            $result =  $data;
        } else {
            if(is_array($data) && count($data)>0)
            {
                foreach($data as $value)
                {
                    $value['violations'] =  $this->get_violation_on_task($value['id']);
                    $value['warnings'] =  $this->get_warnings_on_completed_tasks($value['id']);
                    $result[] = $value;
                }
            }
        }

        return $result;
    }

    function get_task_list_by_status($type, $status , $category='', $company_id='',  $start_date='', $end_date='', $inspector_id='')
    {
        $subq="";
        $inspectorq = "";


        if ($status == "warning") {
            $subq = " AND t.id IN (SELECT task_id FROM warnings)";
        } else if ($status == "violation") {
            $subq .= " AND t.id IN (SELECT task_id FROM violation_history)";
        }
        else if($status=="waiting_for_audit")
        {
            $type = "waiting_for_audit";
        }
        else if($status=="audited")
        {
            $subq .= " AND t.is_audited=1";
        }
        else if($status=="unfinished")
        {
            $type = "unfinished";
        }
        else if($status=="notstarted")
        {
            $type = "notstarted";
        }
        else if($status=="on_way")
        {
            $type = "on_way";
        }
        else if($status=="started")
        {
            $type = "started";
        }







        if ($category != "") {
            $subq .= "  AND ql.category_id=".$category."";
        }

        if ($start_date != "" && $end_date != "") {
            $subq .= " AND (t.due_date >='".$start_date."'  AND t.due_date <='".$end_date."')";
        }

        if($company_id!="")
        {
            $subq.= " AND t.company_id=".$company_id."";
        }

        if($inspector_id!="")
        {
            $inspectorq = " AND t.inspector_id=".$inspector_id."";
        }
        $sql = "SELECT  t.*, ql.list_title, c.company_name, c.license_info, c.company_name_arabic, c.pro_name, c.pro_email,c.pro_contact_no, i.first_name AS 'inspector_name',
           ia.first_name  AS 'auditor_name',  ct.type_name, ct.id AS 'category_id' , tm.media_path  AS 'inspector_media',
            tm2.media_path AS 'co_inspector_media', tm3.media_path AS 'manager_media'
          FROM
            tasks t
            LEFT JOIN questionnaire_list ql  ON ql.id = t.list_id
            LEFT JOIN companies c ON c.id = t.company_id

            LEFT JOIN inspectors i ON i.id = t.inspector_id
            LEFT JOIN inspectors ia  ON ia.id = t.auditor_id
            LEFT JOIN company_types ct ON ct.id = ql.category_id
            LEFT JOIN tourism_media tm ON tm.id =  t.inspector_signiture
            LEFT JOIN tourism_media tm2 ON tm2.id =  t.co_inspector_signiture
            LEFT JOIN tourism_media tm3 ON tm3.id =  t.manager_signiture
        WHERE t.task_status='".$type."'".$subq." ".$inspectorq." order by t.due_date, t.priority  desc ";

        $data = $this->runQuery($sql);

        if (is_array($data) && count($data) > 0) {
            foreach ($data as $value) {
                if ($status == "warning") {
                    $value['violations'] = "";
                    $value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
                } else if ($status == "violation") {
                    $value['violations'] = $this->get_violation_on_task($value['id']);
                    $value['warnings'] = "";

                } else {
                    $value['violations'] = $this->get_violation_on_task($value['id']);
                    $value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
                }

                if($status=="successfull")
                {
                    if(isset($value['violations'][0]) || isset($value['warnings'][0]))
                        continue;
                }
                $result[] = $value;
            }
        }

        return $result;
    }

    function getTaskResultDetails($task_id)
    {

        $sql = "SELECT
          t.*,
          ql.list_title,
          c.company_name,
          c.license_info,
          c.company_name_arabic,
          c.pro_name,
          c.pro_email,
          c.pro_contact_no,

          ct.type_name,
          ct.id AS 'category_id',
          tm3.media_path AS 'manager_media'
        FROM
          tasks t
        LEFT JOIN
          questionnaire_list ql ON ql.id = t.list_id
        LEFT JOIN
          companies c ON c.id = t.company_id
        LEFT JOIN
          company_types ct ON ct.id = ql.category_id
        LEFT JOIN
          tourism_media tm3 ON tm3.id = t.manager_signiture
            where t.id = ".$task_id."";

        $data = $this->runQuery($sql, true);

        if(is_array($data) && count($data)>0)
        {
            if($data["task_status"] == "completed" || $data["waiting_for_audit"] == 1)
            {
                $data['inspector_notes'] = $this->getTaskInspectorNotes($data['id']);
            }

            $data['inspectors'] = $this->getTaskInspectors($data['id']);
            $data['violations'] = $this->get_violation_on_task($data['id']);
            $data['warnings'] = $this->get_warnings_on_completed_tasks($data['id']);
            return $data;

        }
        else
        {
            return false;
        }



    }

    function getTaskInspectors($taskID)
    {
        $sql = "SELECT  i.id , i.first_name as 'name' FROM task_inspectors  ti
        left join tasks t on t.id =  ti.taskID
        left join inspectors i on i.id =  ti.inspectorID
        where ti.taskID = ".$taskID."";

        return $this->runQuery($sql);
    }

    function getTaskInspectorNotes($taskID)
    {
        $sql = "SELECT  i.id, i.first_name as 'name', ins_notes.taskNotes , ins_notes.startDateTime , ins_notes.completedDateTime, ins_notes.taskDuration, tm.media_path as 'ins_signiture' FROM inspection_notes ins_notes
              left join inspectors i on i.id = ins_notes.inspectorID left join tasks t on t.id = ins_notes.taskID
              left join tourism_media tm on tm.id = ins_notes.inspectorSigniture where t.id = ".$taskID."";

        return $this->runQuery($sql);
    }

    function get_vioaltion_warning_tasks($status='')
    {
        $subq="";
        if ($status == "warning") {
            $subq = " AND t.id IN (SELECT task_id FROM warnings)";
        } else if ($status == "violation") {
            $subq .= " AND t.id IN (SELECT task_id FROM violation_history)";
        }
        else
        {
            $subq = " AND ( t.id IN (SELECT task_id FROM warnings)  OR t.id IN (SELECT task_id FROM violation_history))";
        }


        $sql = "SELECT
          t.*, ql.list_title, c.company_name, c.company_name_arabic, CONCAT(i.first_name, ' ', i.last_name) AS 'inspector_name',ct.type_name, ct.id AS 'category_id'
        FROM tasks t

        LEFT JOIN questionnaire_list ql ON ql.id = t.list_id
        LEFT JOIN companies c ON c.id =  t.company_id
        LEFT JOIN inspectors i ON i.id = t.inspector_id
        LEFT JOIN company_types ct ON ct.id = ql.category_id
        WHERE t.task_status='completed' ".$subq;
        $data = $this->runQuery($sql);

        if (is_array($data) && count($data) > 0) {
            foreach ($data as $value) {
                $value['violations'] = $this->get_violation_on_task($value['id']);
                $value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
                $value['media'] = $this->getResultMedia($resutl_id);
                $result[] = $value;
            }
        }

        return $result;
    }

    function get_violation_on_task($task_id)
    {
        $sql = "SELECT
        v.first_amount , v.violation_code, v.violation_name
        FROM violation_history vh, results r, violations v
        WHERE vh.violation_id = v.id
        AND vh.result_id = r.id
        AND vh.task_id =  ".$task_id."";
        return $this->runQuery($sql);
    }

    function get_warnings_on_completed_tasks($task_id)
    {
        $sql = "SELECT
        w.warning_duration
        FROM warnings w
        WHERE   w.task_id  = ".$task_id."";
        return $this->runQuery($sql);
    }
    function get_assigned_list_count()
    {
        $sql = "SELECT
        count(ial.id) as 'count'
        FROM inspector_assigned_list  ial
        LEFT JOIN inspectors i ON i.id = ial.inspector_id
        LEFT JOIN questionnaire_list ql ON ql.id = ial.list_id";
        $result  = $this->runQuery($sql);
        return $result['count'];
    }

    function getQuestionsList($limit='', $start='')
    {
        $result = array();
        $limitq = "";
        if($limit!="" && $start!="")
            $limitq  = " LIMIT " . $start . ", " . $limit . "";

        $sql = "SELECT
          ql.*,
          ct.type_name,
          (SELECT
            COUNT(questions.id)
          FROM
            questions
          WHERE ql.id = questions.list_id) AS 'questions_count'
        FROM
          questionnaire_list ql

          LEFT JOIN company_types ct ON ct.id = ql.category_id ".$limitq;
        $data  = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $list)
            {
                $list['assigned_inspector'] =  $this->get_assigned_inspector($list['id']);
                $result[] =  $list;
            }
        }
        return $result;
    }


    function get_assigned_inspector($list_id)
    {
        echo  $sql = "select
	STUFF((SELECT ',' + (CONCAT(i.first_name,'-', i.last_name))
	FROM inspectors i 
	WHERE  i.id = al.inspector_id and al.list_id = ".$list_id."
	FOR XML PATH('')),1,1,'') AS 'assigned_inspector'

from inspector_assigned_list al
where al.list_id =  ".$list_id."";

        $data = $this->runQuery($sql, true);
        return $data['assigned_inspector'];
    }

    function get_list_questions($id, $is_result_flag = '', $question_id='')
    {
        $result = array();
        $extra_q = "";
        $taskq = "";



        if($question_id!="")
        {
            $extra_q = " AND q.id=".$question_id."";
        }
        if($is_result_flag!="")
        {
            $sql = "select q.*, i.id as 'inspectorID', i.first_name as 'name', r.entry_datetime as 'completed_datetime' , (select count(id) from violation_history where question_id= q.id and task_id= ".$is_result_flag.") as 'violation_count',
            (select count(id) from warnings where question_id = q.id and task_id= ".$is_result_flag.") as 'warning_count'
            from questions q, results r , inspectors i  where q.id = r.question_id and i.id = r.inspector_id  and r.task_id = ".$is_result_flag.$extra_q;
        }
        else
        {
            $sql = "SELECT q.*, (select count(id) from violation_history where question_id= q.id ) as 'violation_count',
        (select  count(id) from warnings where question_id = q.id ) as 'warning_count' FROM questions q  WHERE q.list_id   = ".$id.$extra_q;

        }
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
                $question['options'] = $this->get_question_options($question['id'], $is_result_flag);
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
        $data =  $this->runQuery("SELECT * FROM question_options WHERE question_id = ".$question_id."");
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
               eo.*,  v.violation_name,  v.violation_code, CONCAT(v.violation_code, ' ', v.violation_name) AS 'valication_code'
               FROM question_extra_option eo
               LEFT JOIN violations v ON v.id = eo.violation_id WHERE option_id = ".$id."";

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

    function check_is_option_is_selected($id, $task_id)
    {
        $result = 0;
        $sql = "SELECT id FROM results WHERE extra_option_id = ".$id." AND task_id = ".$task_id."";
        $data = $this->runQuery($sql, true);
        if(is_array($data) && count($data)>0)
        {
            $result = 1;
        }
        return $result;

    }

    function getActualQuestionsList($limit='', $start='')
    {
        $limitq = "";
        if($limit!="" && $start!="")
            $limitq  = " LIMIT " . $start . ", " . $limit . "";

        $sql = "SELECT
        q.*, ql.list_title
        FROM questions q

        LEFT JOIN questionnaire_list ql ON ql.id = q.list_id ".$limitq;
        return $this->runQuery($sql);
    }

    function get_area_record($limit='', $start='')
    {
        $limitq = "";
        if($limit!="" && $start!="")
            $limitq  = " LIMIT " . $start . ", " . $limit . "";

        $sql = "SELECT
          e.emirate_name,
          a.area_name,
          a.id,
          a.emirate_id
        FROM
          areas a
          LEFT JOIN emirates e ON e.id = a.emirate_id ".$limitq;
        return $this->runQuery($sql);
    }

    function getCompanies($limit='', $start='', $category_id = '')
    {
        $limitq = "";
        $typeq= "";
        if($limit!="")
            $limitq  = " LIMIT " . $start . ", " . $limit . "";


        if($category_id!="")
        {
            $typeq = " WHERE  ct.id = ".$category_id."";
        }

        $sql = "select

            c.*, ct.type_name
            from companies c
             LEFT JOIN	 company_activity_code cac on cac.company_id =  c.id
              left  join activity_codes  ac on ac.id =  cac.activity_id
              left join category_activity_code mcac  on ac.id =  mcac.activity_id
              left JOIN company_types ct on ct.id =  mcac.category_id ".$typeq.$limitq;
        return $this->runQuery($sql);
    }

    function geCompanyInfo($id)
    {
        $sql = "SELECT
        c.*, ct.type_name
        FROM companies c
        LEFT JOIN  company_types ct ON ct.id = c.type_id
        WHERE c.id =  ".$id."";
        return $this->runQuery($sql, true);
    }
    function getCompaniesFilter($category_id = '', $type="")
    {
        $subq = "";
        $catq = "";
        $orderBy = "";
        $extraQuery = "";
        if ($category_id != "") {
            $catq = " ct.id = " . $category_id . "";
        }

        if ($type == "rating") {
            $orderBy = " ORDER BY c.earned_rating DESC";
        }
        if ($type == "violation") {
            $subq = " c.id IN (SELECT company_id FROM violation_history)";
        } else if ($type == "warning") {
            $subq = "  c.id IN (SELECT company_id FROM warnings)";
        } else if ($type == "pending_tasks") {
            $subq = "  c.id IN (SELECT company_id FROM tasks WHERE task_status= 'notstarted')";
        }

        if ($catq != "" && $subq != "") {
            $extraQuery = " WHERE " . $subq . "  AND " . $catq;
        } else if ($catq != "" && $subq == "") {
            $extraQuery = " WHERE " . $catq;
        } else if ($catq == "" && $subq != "") {
            $extraQuery = " WHERE " . $subq;
        }



        $sql = "select

      c.*, ct.type_name
      from companies c
      LEFT JOIN	 company_activity_code cac on cac.company_id =  c.id
      left  join activity_codes  ac on ac.id =  cac.activity_id
      left join category_activity_code mcac  on ac.id =  mcac.activity_id
      left JOIN company_types ct on ct.id =  mcac.category_id ".$extraQuery.$orderBy;
        return $this->runQuery($sql);
    }

    function getInspectorAssignedGroups()
    {

        $sql = "SELECT
            g.id,
            g.group_name,
            STUFF((SELECT ',' + (CONCAT(i.id,'-', i.first_name))
            FROM inspectors i , assigned_group ag 
            WHERE  i.id = ag.inspector_id   and ag.group_id=  g.id
            FOR XML PATH('')),1,1,'') AS 'inspectors'
            FROM
            groups g";
        return $this->runQuery($sql);
    }

    function get_task_reslts()
    {
        $sql = "SELECT

        r.*, t.list_id, t.task_name,t.task_notes, i.first_name, i.last_name
        FROM results r
        LEFT JOIN tasks t ON t.id = r.task_id
        LEFT JOIN inspectors i ON i.id = r.inspector_id";
        return $this->runQuery($sql);
    }

    function get_company_ranking($category_id="")
    {
        /* $sql = "SELECT
         c.company_name, c.company_name_arabic,
         SUM(t.company_earned_points) AS 'total_earned_points'
         FROM tasks t

         LEFT JOIN companies c ON c.id = t.company_id

         WHERE t.task_status = 'completed'
         GROUP BY c.id
         ORDER BY SUM(t.company_earned_points)  DESC ";*/

        $typeq = "";
        if ($category_id != "") {
            $typeq = " WHERE type_id = " . $category_id . "";
        }

        $sql = "SELECT  id, company_name, earned_rating AS 'total_earned_points'
        FROM companies ".$typeq." ORDER BY earned_rating DESC ";
        return $this->runQuery($sql);
    }

    function get_inspector_ranking($inspector_id='', $singe_row=false)
    {
        $subq= "";

        if($inspector_id!="")
        {
            $subq = " WHERE i.id=".$inspector_id."";
        }
        /* $sql = "SELECT
         SUM(t.inspector_earned_points) AS 'total_earned_points',
         CONCAT(i.first_name, ' ', i.last_name) AS 'name'
         FROM tasks t

         LEFT JOIN inspectors i ON i.id = t.inspector_id
         LEFT JOIN groups g ON g.id = t.group_id

         WHERE t.task_status = 'completed' ".$subq."
         GROUP BY i.id
         ORDER BY SUM(t.inspector_earned_points)  DESC ";*/

        $sql = "SELECT
          i.id,
          CONCAT(
            i.first_name,
            ' ',
            i.last_name
          ) AS 'name',
          i.earned_ratings AS 'total_earned_points' ,
          (SELECT ROUND(AVG(rating),1) FROM inspector_rating WHERE inspector_rating.inspector_id = i.id) AS 'feedback'
         FROM
          inspectors i".$subq."
        ORDER BY i.earned_ratings DESC";
        return $this->runQuery($sql, $singe_row);
    }

    function get_inspectors_by_group($group_id)
    {
        $sql = "SELECT
        CONCAT(i.first_name, ' ', i.last_name) AS 'name', i.id
        FROM assigned_group ag
        LEFT JOIN inspectors i ON i.id = ag.inspector_id
        WHERE ag.group_id = ".$group_id."";

        return $this->runQuery($sql);
    }

    function get_inspector_assigned_groups($inspector_id)
    {
        $sql = "SELECT
        g.group_name
        FROM assigned_group ag
        LEFT JOIN groups g ON g.id = ag.group_id
        WHERE ag.inspector_id = ".$inspector_id."";
        return $this->runQuery($sql);
    }

    function get_ins_violations_count($id)
    {
        $sql = "SELECT
          t.task_name,
          t.task_notes,
          v.violation_code,
          v.violation_name,
          DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date',
          c.company_name, c.company_name_arabic
        FROM
          results r,
          question_extra_option eq,
          violations v,
          tasks t,
          companies c
        WHERE r.extra_option_id = eq.id
          AND eq.violation_id = v.id
          AND t.company_id = c.id
          AND r.inspector_id = ".$id." GROUP BY r.extra_option_id";
        return $this->runQuery($sql);

    }

    function get_company_violations($id)
    {
        $sql = "SELECT
         CONCAT(i.first_name, ' ', i.last_name) AS 'name', t.task_name, t.task_notes, v.violation_code, DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date'
         FROM
           results r,
           question_extra_option eq,
           violations v,
           tasks t ,
           inspectors i
         WHERE r.extra_option_id = eq.id
           AND eq.violation_id = v.id
           AND t.id = r.task_id
           AND i.id = t.inspector_id
           AND eq.violation_id > 0
           AND t.company_id =".$id."";

        return $this->runQuery($sql);

    }

    function get_inspector_assigned_companies($inspector_id)
    {
        $sql = "SELECT
          c.company_name, c.company_name_arabic, t.inspector_earned_points,DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date'
        FROM
          tasks t
          LEFT JOIN companies c
            ON c.id = t.company_id
        WHERE t.inspector_id = ".$inspector_id."
        GROUP BY c.id ";
        return $this->runQuery($sql);
    }

    function get_total_successfull_inspection($id)
    {
        $sql = "SELECT
        CONCAT(i.first_name, ' ', i.last_name) AS 'name', t.task_name,t.task_notes, DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date', t.company_earned_points, t.points_for_company

        FROM tasks t
        LEFT JOIN inspectors i ON i.id = t.inspector_id
        WHERE t.company_id = ".$id."
        AND t.points_for_company = t.company_earned_points
        AND t.task_status = 'completed'";

        return  $this->runQuery($sql);

    }

    function get_total_unsuccessfull_inspection($id)
    {
        $sql = "SELECT
                CONCAT(i.first_name, ' ', i.last_name) AS 'name', t.task_name,t.task_notes, DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date', t.company_earned_points, t.points_for_company

                FROM tasks t
                LEFT JOIN inspectors i ON i.id = t.inspector_id
                WHERE t.company_id = ".$id."
                AND t.points_for_company != t.company_earned_points
                AND t.task_status = 'completed'";

        return  $this->runQuery($sql);
    }

    function get_inspector_inspections($id)
    {
        $sql = "SELECT
        t.due_date, t.task_name,t.task_notes, c.company_name, c.company_name_arabic, t.inspector_earned_points, t.points_for_company, t.company_earned_points
        FROM tasks t
        LEFT JOIN companies c ON c.id = t.company_id
        WHERE t.inspector_id =".$id."";

        return $this->runQuery($sql);
    }

    function get_inspector_earned_points_report($id)
    {
        $sql = "SELECT
        t.task_name,t.task_notes, DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date', t.inspector_earned_points, t.points_for_inspector,  c.company_name, c.company_name_arabic
        FROM tasks t
        LEFT JOIN companies c ON c.id = t.company_id
        WHERE t.inspector_id = ".$id." AND t.task_status = 'completed'";
        return $this->runQuery($sql);
    }

    function get_total_company_inspections($id)
    {
        $sql = "SELECT
        CONCAT(i.first_name, ' ', i.last_name) AS 'name', t.task_name, t.task_notes,DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date', t.company_earned_points, t.points_for_company
        FROM tasks t
        LEFT JOIN inspectors i ON i.id = t.inspector_id
        WHERE  t.company_id =  ".$id." AND t.task_status='completed'";
        return $this->runQuery($sql);
    }

    function get_active_inspector_listing($ins_status="", $selected_shift="", $role="", $id="")
    {

        $result= array();

        if($ins_status!="" && $selected_shift!="")
        {

            $data =  $this->getInspectorsByShiftIdAndStatus($selected_shift, $ins_status, $role, $id);
            //$this->runQuery("SELECT i.first_name AS 'name', i.id , i.status, i.latitude, i.longitude, i.inactive_note FROM inspectors i WHERE   i.status != 'offline' ".$statusq);

            if(is_array($data) && count($data)>0)
            {
                foreach($data as $value)
                {
                    if($value['status'] == "on_way" || $value['status'] =="inspecting")
                    {
                        $value[$value['status']] =  $this->getOnWayOrInspectingCompany($value['id']);
                    }
                    $result[] =  $value;
                }
            }

        }

        return $result;

    }

    function getInspectorAndEstablishmentForMapByDateRange($parameters, $role="", $id="")
    {

        $inspectors =  array();
        $establishments = array();


        if($parameters["selected_shift"] !="" && $parameters["selected_status"]!="")
        {

            $Insdata =  $this->getInspectorsByShiftIdAndStatus($parameters["selected_shift"], $parameters["selected_status"], $role, $id);
            //$this->runQuery("SELECT i.first_name AS 'name', i.id , i.status, i.latitude, i.longitude, i.inactive_note FROM inspectors i WHERE   i.status != 'offline' ".$statusq);

            if(is_array($Insdata) && count($Insdata)>0)
            {
                foreach($Insdata as $value)
                {
                    $value["tasks"] =  $this->getActiveAndComplatedTasksByDateRange($value["id"],$parameters["start_date"], $parameters["end_date"] );
                    $inspectors[] =  $value;
                }
            }

        }

        if($parameters["categoryID"]!="")
        {
            $estData = $this->getCompaniesBySelectBound($parameters["categoryID"], $parameters["mapBounds"]);

            if(is_array($estData) && count($estData)>0)
            {
                foreach($estData as $estValue)
                {
                    $estValue["tasks"] =  $this->getActiveAndComplatedTasksByDateRange($estValue["id"],$parameters["start_date"], $parameters["end_date"], "establishment" );
                    $establishments[] =  $estValue;
                }
            }

        }

        $result =  array("inspectors"=>$inspectors, "establishments"=>$establishments);

        return $result;


    }

    private  function getActiveAndComplatedTasksByDateRange($ID ,$startDate = "", $endDate = "", $type="inspector")
    {

        $result = array();
        if($ID!="" && $startDate!="" && $endDate!="")
        {
            $subq = " i.id = ".$ID."";
            $notstartedq = "t.task_status = 'notstarted' or t.task_status = 'on_way' or t.task_status = 'started' or t.task_status = 'completed'";
            if($type =="establishment")
            {
                $subq = " t.company_id = ".$ID."";
                $notstartedq = "t.task_status = 'notstarted' or t.task_status = 'on_way' or t.task_status = 'started'";

            }

            $sql = "SELECT COUNT(CASE WHEN (".$notstartedq.") THEN 1 END) AS 'notstarted',
          COUNT(CASE WHEN t.task_status = 'completed' THEN 1 END) AS 'completed' FROM tasks t
            LEFT JOIN task_inspectors ti ON ti.taskID = t.id
            LEFT JOIN inspectors i ON i.id = ti.inspectorID where ".$subq." AND ( DATE(t.start_date_time) >= '" . $startDate. "' and  Date(t.due_date) <= '" .$endDate . "' )";
            $result = $this->runQuery($sql, true);
        }

        return $result;
    }
    function getOnWayOrInspectingCompany($inspector_id)
    {


        $sql = "SELECT c.latitude, c.longitude, c.company_name, c.company_name_arabic
              FROM inspector_current_task ict
              left join companies c on c.id = ict.companyID where ict.inspectorID = ".$inspector_id."";
        return $this->runQuery($sql, true);
    }
    function get_active_companies_listing($mapBounds="")
    {
        $subQ = "";
        if(is_array($mapBounds) && count($mapBounds)>0)
        {
            $subQ = " AND (c.latitude  >= ".$mapBounds['seLat']." AND c.latitude <= ".$mapBounds['swLat'].") AND (c.longitude  >= ".$mapBounds['swLong']." AND c.longitude <= ".$mapBounds['seLong'].")";
        }
        $result= array();

        $sql = "SELECT c.company_name, c.id , c.latitude, c.longitude FROM companies c WHERE c.latitude!=0 AND  c.longitude!=0 ".$subQ;
        return  $this->runQuery($sql);
        /*if(is_array($data) && count($data)>0)
        {
            foreach($data as $value)
            {
                $around_inspectors = array();
                $inspectors = $this->get_nearest_inspectors($value['latitude'], $value['longitude']);
                if(is_array($inspectors) && count($inspectors)>0)
                {
                    foreach($inspectors as $inspectors)
                    {
                        $inspectors['is_task_assigned'] =  $this->check_if_task_assigned($value['id'], $inspectors['id']);
                        $around_inspectors[] = $inspectors;
                    }
                }
                $value['inspectors'] =  $around_inspectors;
                $result[] =  $value;
            }
        }

        return $result;*/

    }

    function getCompaniesBySelectBound($category_id, $mapBounds="")
    {
        $subQ = "";
        if(is_array($mapBounds) && count($mapBounds)>0)
        {
            $subQ = " AND (c.latitude  >= ".$mapBounds['seLat']." AND c.latitude <= ".$mapBounds['swLat'].") AND (c.longitude  >= ".$mapBounds['swLong']." AND c.longitude <= ".$mapBounds['seLong'].")";
        }


        $sql = "select
             c.company_name, c.id , c.latitude, c.longitude
            from companies c

              LEFT JOIN	 company_activity_code cac on cac.company_id =  c.id
              left  join activity_codes  ac on ac.id =  cac.activity_id
              left join category_activity_code mcac  on ac.id =  mcac.activity_id
              left JOIN company_types ct on ct.id =  mcac.category_id
        where ct.id =  ".$category_id." AND c.latitude!=0 AND  c.longitude!=0 ".$subQ;

        return $this->runQuery($sql);


    }

    function check_if_task_assigned($company_id, $inspector_id)
    {
        $is_assigned = 0;
        $data = $this->runQuery("SELECT id FROM tasks WHERE company_id= ".$company_id." AND inspector_id =".$inspector_id." AND task_status != 'completed'", true);
        if(is_array($data) && count($data)>0)
        {
            $is_assigned = 1;
        }

        return $is_assigned;
    }

    function get_request_to_attend_record()
    {
        $sql = "SELECT  ra.*, c.company_name, c.company_name_arabic
        FROM request_to_attent ra
        LEFT  JOIN companies c ON c.id = ra.company_id";
        return $this->runQuery($sql);
    }

    function get_nearest_companies($latitude, $longitude, $distance=5)
    {
        $result = array();

        if($longitude!=0 && $latitude!=0)
        {
            $R = 6371; // earth's radius, km

            // convert origin of filter circle to radians
            $lat = deg2rad($latitude);
            $lon = deg2rad($longitude);
            $sql = "select id, company_name, (acos(sin($lat)*sin(radians(latitude)) + cos($lat)*cos(radians(latitude))*cos(radians(longitude)-$lon))*$R) as 'distance' from  companies where acos(sin($lat)*sin(radians(latitude)) + cos($lat)*cos(radians(latitude))*cos(radians(longitude)-$lon))*$R <=".$distance." ";
            $result =  $this->runQuery($sql);
        }

        return $result;

    }

    function get_nearest_inspectors($latitude, $longitude, $distance=5)
    {
        $R = 6371; // earth's radius, km

        // convert origin of filter circle to radians
        $lat = deg2rad($latitude);
        $lon = deg2rad($longitude);
        $sql = "select id, concat(first_name, ' ', last_name) as 'name', (acos(sin($lat)*sin(radians(latitude)) + cos($lat)*cos(radians(latitude))*cos(radians(longitude)-$lon))*$R) as 'distance' from  inspectors where status='Active'  AND acos(sin($lat)*sin(radians(latitude)) + cos($lat)*cos(radians(latitude))*cos(radians(longitude)-$lon))*$R <=".$distance." ";
        return $this->runQuery($sql);
    }

    function randerlatLong($lat, $lon, $rad)
    {
        $R = 6371; // earth's radius, km

        // first-cut bounding box (in degrees)
        $maxLat = $lat + rad2deg($rad / $R);
        $minLat = $lat - rad2deg($rad / $R);
        // compensate for degrees longitude getting smaller with increasing latitude
        $maxLon = $lon + rad2deg($rad / $R / cos(deg2rad($lat)));
        $minLon = $lon - rad2deg($rad / $R / cos(deg2rad($lat)));

        // convert origin of filter circle to radians
        $data['lat'] = deg2rad($lat);
        $data['lon'] = deg2rad($lon);
        return $data;
    }

    function getWarnings($category_id= '', $company_id='', $inspector_id='')
    {
        $result = array();
        $typeq = "";
        if ($category_id != "") {
            $typeq = " WHERE c.type_id = " . $category_id . "";
        }
        if ($company_id != "") {
            $typeq = " WHERE c.id = " . $company_id . "";
        }

        if ($inspector_id != "") {
            $typeq = " WHERE t.inspector_id = " . $inspector_id . "";
        }

        if ($inspector_id != "" && $company_id!="") {
            $typeq = " WHERE t.inspector_id = " . $inspector_id . "  AND c.id = ".$company_id."";
        }
        $sql = "SELECT
                  w.*,
                  r.id AS 'result_id',
                  r.task_id,
                  c.company_name, c.company_name_arabic,
                  CONCAT(
                    i.first_name,
                    ' ',
                    i.last_name
                  ) AS 'name',
                  t.list_id,
                  i.latitude,
                  i.longitude,
                  t.task_name,
                  t.task_notes,
                  r.notes
                FROM
                  warnings w

                  LEFT JOIN inspectors i  ON i.id = w.inspector_id
                  LEFT JOIN companies c  ON c.id = w.company_id
                  LEFT JOIN results r  ON r.id = w.result_id
                  LEFT JOIN tasks t ON t.id = r.task_id".$typeq;

        $data = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $value)
            {
                //$company_id = $value['company_id'];
                //$inspector_id = $value['inspector_id'];
                //$resutl_id = $value['result_id'] ;
                //$value['company_data'] =  $this->get_table_colums('companies', '*', ' WHERE id='.$company_id.'', true);
                //$value['inspector_data'] =  $this->get_table_colums('inspectors', '*', ' WHERE id='.$inspector_id.'', true);
                $value['media'] = array();
                if (isset($value['result_id']) && $value['result_id'] != "") {
                    $value['media'] = $this->getResultMedia($value['result_id']);
                }

                // $value['media'] = $this->getResultMedia($resutl_id);
                $result[] =  $value;
            }
        }

        return $result;

    }

    function get_inspector_rating($inspector_id, $company_id='')
    {
        $companyQ = "";

        if($company_id!="")
            $companyQ = " AND  ir.company_id=".$company_id."";
        $sql = "SELECT
            ir.*, t.task_name, t.task_notes, c.company_name
        FROM inspector_rating ir
        LEFT JOIN companies c ON c.id =  ir.company_id
        LEFT JOIN tasks t ON t.id =  ir.task_id
        WHERE ir.inspector_id =  ".$inspector_id."".$companyQ;

        return $this->runQuery($sql);
    }

    function get_inspector_log($inspector_id, $type, $start_date='', $end_date='')
    {
        $dateQ = "";
        if ($start_date != "" && $end_date != "") {
            $dateQ = "AND time_start >='" . $start_date . "' AND time_start <='" . $end_date . "'";
        }
        $sql = "SELECT  SUM(UNIX_TIMESTAMP(time_start)  -  UNIX_TIMESTAMP(time_end))  AS 'active_menutes' FROM inspector_log WHERE inspector_id =" . $inspector_id . " AND inspector_log.type = '" . $type . "' AND inspector_log.time_end>0  " . $dateQ;
        return $this->runQuery($sql, true);
    }

    function  get_violation_history($violation_id='', $start_date='', $end_date='')
    {
        $subq = "";

        if($violation_id!="")
        {
            $subq = "  WHERE vh.violation_id = ".$violation_id."";

        }

        if($violation_id!="" && $start_date!="" && $end_date!="")
        {
            $subq = "  WHERE vh.violation_id = ".$violation_id." AND vh.entry_datetime >= '".$start_date."' AND  vh.entry_datetime<='".$end_date."' ";
        }

        if($violation_id=="" && $start_date!="" && $end_date!="")
        {
            $subq = "  WHERE  vh.entry_datetime >= '".$start_date."' AND  vh.entry_datetime<='".$end_date."' ";

        }

        $sql = "SELECT
        vh.*, v.first_amount, v.violation_code, v.violation_name, c.company_name,t.task_name,t.task_notes, t.list_id

        FROM violation_history vh
        LEFT JOIN violations v ON v.id = vh.violation_id
        LEFT JOIN companies c ON c.id =  vh.company_id
         LEFT JOIN tasks t ON t.id = vh.task_id ".$subq;
        return $this->runQuery($sql);
    }

    function  getCompaniesByCategory($category_id= "")
    {
        $sql = "select
            c.id, c.company_name, c.activity_code
            from companies c
              LEFT JOIN	 company_activity_code cac on cac.company_id =  c.id
              left  join activity_codes  ac on ac.id =  cac.activity_id
              left join category_activity_code mcac  on ac.id =  mcac.activity_id
              left JOIN company_types ct on ct.id =  mcac.category_id
            where ct.id = ".$category_id."";

        return $this->runQuery($sql);
    }

    /*
     * get Inspectors by shift
     * **/

    function getInspectorsByShiftId($shift_ids, $role="", $id="")
    {
        $where = "";
        $shift = explode(",", $shift_ids);

        if (isset($shift[0]) && isset($shift[1]) && isset($shift[2])) {
            $where = " where (g.id = " . $shift[0] . " or g.id =  " . $shift[1] . " or g.id = " . $shift[2] . " )";
        } else if (isset($shift[0]) && isset($shift[1])) {
            $where = " where (g.id = " . $shift[0] . " or g.id =  " . $shift[1] . " )";
        } else  if(isset($shift[0])){
            $where = " where (g.id = " . $shift[0] . ")";
        }

        if($role!="" && $id!="" && $role=="hos")
        {
            if($where!="")
            {
                $where.= " AND i.hos_id=".$id."";
            }else{
                $where.= " WHERE i.hos_id=".$id."";
            }
        }
        $sql = "select
              i.id, i.first_name
              from inspectors i
              left join assigned_group ag on ag.inspector_id =  i.id
              left join groups g on g.id =  ag.group_id
              ".$where." group by i.id ";
        return $this->runQuery($sql);
    }

    function getInspectorsByShiftIdAndStatus($shift_ids, $status, $role="", $id="")
    {

        $hosCondition = "";


        $result = array();
        if($shift_ids!="" && $status!="")
        {
            $shifts = explode(",", $shift_ids);
            $insStatus = explode(",", $status);

            $where = "";
            $shiftq= "";
            $statusq = "";


            if(is_array($shifts) && count($shifts)>0)
            {

                foreach($shifts as $shift)
                {
                    $shiftq.= ($shiftq!="")? " OR g.id = ".$shift."": " g.id = ".$shift."";
                }

                if($shiftq!="");
                {
                    $shiftq = " ( ".$shiftq." )";
                }

            }


            if(is_array($insStatus) && count($insStatus > 0))
            {
                foreach($insStatus as $activeStatus)
                {
                    $statusq.= ($statusq!="")? " OR i.status = '".$activeStatus."'": " i.status = '".$activeStatus."'";
                }


                if($statusq!="")
                {
                    $statusq = "(".$statusq.")";
                }

            }



            if($shiftq!="")
                $where =  $shiftq;

            if($status!="" && $where!="")
            {
                $where.=" AND ".$statusq;
            }
            else if($where=="" && $statusq!="")
            {
                $where.= $statusq;
            }


            if($where!="")
            {
                $where =  " WHERE ".$where;
            }

            if($where!="" && $role =="hos")
            {
                $where = $where." AND i.hos_id=".$id."";
            }else if($role=="hos"){
                $where = " WHERE i.hos_id=".$id."";
            }

            $sql = "select
              i.id, i.first_name,
              i.first_name AS 'name',
              i.status,
              i.latitude,
              i.longitude,
              i.inactive_note
              from inspectors i
              left join assigned_group ag on ag.inspector_id =  i.id
              left join groups g on g.id =  ag.group_id
              ".$where." group by i.id order by i.first_name";
            $result =  $this->runQuery($sql);
        }
        return $result;

    }

    /*
     *
     * get companies by address and category
     * ***/

    function getCompaniesByAddress($query, $category_id)
    {
        $sql = "SELECT
              c.id,
              c.company_name,
              ct.type_name,

              ac.activity_name
            FROM
              companies c

              LEFT JOIN	 company_activity_code cac on cac.company_id =  c.id
              left  join activity_codes  ac on ac.id =  cac.activity_id
              left join category_activity_code mcac  on ac.id =  mcac.activity_id
              left JOIN company_types ct on ct.id =  mcac.category_id
      where ct.id =  ".$category_id." and c.address like '%".$query."%'    group by c.id LIMIT 0, 50";
        return $this->runQuery($sql);
    }

    /*
     *
     * get companies by address, license no and title
     * ***/

    function searchCompaniesByMultipleParameters($license_no, $title, $address)
    {
        $result = array();
        $subq = "";
        if ($license_no != "") {
            $subq .= " c.license_info like '%" . $license_no . "%'";
        }
        if ($title != "") {
            if ($subq != "") {
                $subq .= " AND c.company_name like '%" . $title . "%'";
            } else {
                $subq .= "  c.company_name like '%" . $title . "%'";
            }
        }

        if ($address != "") {
            if ($subq != "") {
                $subq .= " AND c.address like '%" . $address . "%'";
            } else {
                $subq .= "  c.address like '%" . $address . "%'";
            }
        }

        if ($subq != "") {
            $subq = " WHERE (" . $subq . ")";

            $sql = "select
            c.id, c.company_name, ct.type_name, c.license_info, C.address
            from companies c

             LEFT JOIN	 company_activity_code cac on cac.company_id =  c.id
              left  join activity_codes  ac on ac.id =  cac.activity_id
              left join category_activity_code mcac  on ac.id =  mcac.activity_id
              left JOIN company_types ct on ct.id =  mcac.category_id " . $subq." group by c.id LIMIT 0, 30";
            $result = $this->runQuery($sql);

        }
        return $result;
    }


    function getTaskDetailById($task_id)
    {
        $data = array();
        $sql = "SELECT
                  t.*,
                  ql.id AS 'list_id' ,
                  ql.category_id,
                  c.company_name,
                  c.company_name_arabic
                FROM
                  tasks t
                  LEFT JOIN questionnaire_list ql ON ql.id = t.list_id
                   LEFT JOIN companies c ON c.id = t.company_id

                WHERE t.id = " . $task_id . "";
        return $this->runQuery($sql, true);
    }


    /*
     * Filter Tasks
     * **/

    function  filterTasks($type, $parameters, $start_point='' , $limit = '')
    {

        $actualParameters = $parameters;
        $result = array();
        $queryParm = "";
        $present_flag = false;
        $limitq = "";
        $havingClause = "";
        $vh_clause = "";
        $insClause = "";
        $assignedGroupClasue = "";
        $assigned_flag = false;
        $waiting_for_coinspection_flag = false;
        $sync_with_vms =  1;
        $orderBy = " order by t.id desc ";
        if(isset($parameters["sync_with_vms"]))
            $sync_with_vms = $parameters["sync_with_vms"];

        if($limit!="")
        {
            $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
            //$limitq =  " LIMIT ".$start_point." , ".$limit."";
        }

        if(is_array($parameters) && count($parameters)>0)
        {
            foreach($parameters as $key=>$value)
            {

                if ($key == "inspector" && $value != "") {
                    $insClause = " LEFT  OUTER JOIN  task_inspectors ti ON t.id = ti.taskID
                         LEFT JOIN inspectors i ON i.id = ti.inspectorID ";
                    $queryParm .= ($present_flag) ? " AND i.id = " . $value . "" : "  i.id = " . $value . "";
                    $present_flag = true;
                } else if ($key == "company" && $value != "") {
                    $queryParm .= ($present_flag) ? " AND t.company_id = " . $value . "" : "  t.company_id = " . $value . "";
                    $present_flag = true;
                } else if ($key == "category" && $value != "") {
                    $queryParm .= ($present_flag) ? " AND ql.category_id = " . $value . "" : "  ql.category_id = " . $value . "";
                    $present_flag = true;
                } else if ($key == "task_assignment" && $value != "" && $value == "unassigned") {
                    $queryParm .= ($present_flag) ? " AND ti.taskID is null  AND t.is_pool_task=0 " : "  ti.taskID is null  AND t.is_pool_task=0 ";
                    $insClause = " LEFT  OUTER JOIN  task_inspectors ti ON t.id = ti.taskID
                         LEFT JOIN inspectors i ON i.id = ti.inspectorID ";

                    $present_flag = true;
                }else if ($key == "task_assignment" && $value != "" && $value == "assigned") {

                    if($type=="completed"){
                        $queryParm .= ($present_flag) ? " AND ti.taskID is not null  AND t.is_pool_task=0 " : "  ti.taskID is not null  AND t.is_pool_task=0  ";

                    }else{
                        $queryParm .= ($present_flag) ? " AND ti.taskID is not null  " : "  ti.taskID is not null   ";

                    }
                    $insClause = " LEFT  OUTER JOIN  task_inspectors ti ON t.id = ti.taskID
                         LEFT JOIN inspectors i ON i.id = ti.inspectorID ";
                    $assigned_flag = true;

                    $present_flag = true;
                }
                else if ($key == "task_assignment" && $value != "" && $value == "pool") {
                    if($type=="completed"){
                        $queryParm .= ($present_flag) ? " AND t.is_pool_task=1 " : "    t.is_pool_task=1";

                    }else{
                        $queryParm .= ($present_flag) ? "  AND t.is_pool_task=1 " : "    t.is_pool_task=1";

                    }
                    $present_flag = true;
                }else if ($key == "reference_no" && $value != "" ) {
                    $queryParm .= ($present_flag) ? " AND t.id  like N'%".$value."%' " :" t.id  like N'%".$value."%' " ;
                    $present_flag = true;
                } else if ($key == "task_status" && $value != "" && $value == "waiting_for_audit") {
                    $queryParm .= ($present_flag) ? " AND t.waiting_for_audit = 1 " : "  t.waiting_for_audit = 1";
                    $waiting_for_coinspection_flag = true;
                    $present_flag = true;
                } else if ($key == "task_status" && $value != "" && $value=="notstarted") {
                    $queryParm .= ($present_flag) ? " AND t.task_status = '" . $value . "' AND t.waiting_for_audit = 0" : "  t.task_status = '" . $value . "' AND t.waiting_for_audit = 0";
                    $present_flag = true;
                }else if ($key == "task_status" && $value != "") {



                    if($value=="completed" && isset($actualParameters["complete_result"]) && $actualParameters["complete_result"]=="unfinished")
                    {
                        $queryParm .= ($present_flag) ? " AND t.task_status = 'unfinished'" : "  t.task_status = 'unfinished'";
                    }
                    else if($value=="completed" && isset($actualParameters["complete_result"]) && $actualParameters["complete_result"]!="" && $actualParameters["complete_result"]!="unfinished")
                    {
                        $queryParm .= ($present_flag) ? " AND t.task_status = 'completed'" : "  t.task_status = 'completed'";
                    }
                    else if($value=="completed" && isset($actualParameters["complete_result"]) && $actualParameters["complete_result"]=="")
                    {
                        $queryParm .= ($present_flag) ? " AND ( t.task_status = 'completed' OR t.task_status = 'unfinished' ) " : "  ( t.task_status = 'completed' OR t.task_status = 'unfinished')";
                    }
                    else if($value=="completed" && !isset($actualParameters["complete_result"]))
                    {
                        $queryParm .= ($present_flag) ? " AND ( t.task_status = 'completed' OR t.task_status = 'unfinished' ) " : "  ( t.task_status = 'completed' OR t.task_status = 'unfinished')";
                    }else
                    {
                        $queryParm .= ($present_flag) ? " AND t.task_status = '".$value."'" : "  t.task_status = '".$value."'";
                    }

                    //$queryParm .= ($present_flag) ? " AND t.task_status = '" . $value . "'" : "  t.task_status = '" . $value . "'";
                    $present_flag = true;
                } else if ($key == "task_status" && $value == "" && $type == "general") {
                    $queryParm .= ($present_flag) ? " AND (t.task_status != 'completed' AND t.task_status != 'unfinished' )" : "  ( t.task_status != 'completed' AND t.task_status != 'unfinished')";
                    $present_flag = true;
                } else if ($key == "task_status" && $value == "" && $type == "completed") {

                    if($type=="completed" && isset($actualParameters["complete_result"]) && $actualParameters["complete_result"]=="unfinished")
                    {
                        $queryParm .= ($present_flag) ? " AND t.task_status = 'unfinished'" : "  t.task_status = 'unfinished'";
                    }
                    else if($type=="completed" && isset($actualParameters["complete_result"]) && $actualParameters["complete_result"]!="unfinished")
                    {
                        $queryParm .= ($present_flag) ? " AND t.task_status = 'completed'" : "  t.task_status = 'completed'";
                    }else{
                        $queryParm .= ($present_flag) ? " AND ( t.task_status = 'completed' OR t.task_status = 'unfinished' ) " : "  ( t.task_status = 'completed' OR t.task_status = 'unfinished')";

                    }


                    //$queryParm .= ($present_flag) ? " AND t.task_status = 'completed'" : "  t.task_status = 'completed'";
                    $present_flag = true;
                } else if ($key == "license_no" && $value != "") {
                    //$licsneClause = $this->getLicenseIDsByNo($value);
                    /*if($licsneClause!=""){
                        $queryParm .= ($present_flag) ? "  AND ".$licsneClause: $licsneClause;
                    }*/
                    $queryParm .= ($present_flag) ? " AND c.license_info like N'%" . $value . "%' " : "  c.license_info like N'%" . $value . "%'";
                    $present_flag = true;
                } else if ($key == "complete_result" && $value == "successfull") {
                    $vh_clause = " LEFT OUTER JOIN violation_history    vh on t.id = vh.task_id";
                    $queryParm .= ($present_flag) ? " AND vh.task_id is  null " : "  vh.task_id is  null";
                    // $queryParm .= ($present_flag) ? " AND t.id IN (SELECT task_id FROM warnings)" : "  t.id IN (SELECT task_id FROM warnings)";
                    $present_flag = true;
                } else if ($key == "complete_result" && $value == "violation") {
                    $vh_clause = " LEFT OUTER JOIN violation_history    vh on t.id = vh.task_id ";
                    $queryParm .= ($present_flag) ? " AND vh.task_id is not null " : "  vh.task_id is not null";
                    //$queryParm .= ($present_flag) ? " AND t.id IN (SELECT task_id FROM violation_history)" : "  t.id IN (SELECT task_id FROM violation_history)";
                    $present_flag = true;
                } else if ($key == "date"  && $value !="") {
                    $dateRange = explode(",", $value);
                    if(isset($dateRange[0]) && isset($dateRange[1]))
                    {
                        if($type == "general"){

                            $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102)) )" : "  ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  onvert(datetime, convert(varchar(10), '".$dateRange[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102)) )";

                        }else if($type == "completed"){
                            $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102)) and  convert(datetime, convert(varchar(10), t.started_time, 102)) <= convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102))  )" :"  ( convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102)) and  convert(datetime, convert(varchar(10), t.started_time, 102)) <= convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102))  )";
                        }
                        $present_flag = true;

                    }


                }else if($key =="include_epermit" && $value ==1)
                {
                    $queryParm .= ($present_flag) ? " AND t.permit_ID IS NOT NULL" : "   t.permit_ID IS NOT NULL";
                    $present_flag = true;

                }

            }

            if($assigned_flag || $waiting_for_coinspection_flag){
                //$assignedGroupClasue = " DISTINCT(t.id) as 'taskID' , ";
            }
        }



        if($type == "completed"){
            $orderBy = " order by t.started_time desc ";
        }

        if($queryParm=="" && $type=="general")
        {

            $queryParm = " WHERE (t.task_status != 'completed' AND t.task_status != 'unfinished')";
        }
        else if($queryParm =="" && $type =="completed")
        {
            $queryParm = " WHERE (t.task_status = 'completed' OR t.task_status = 'unfinished') ";
        }
        else
        {
            $queryParm = " WHERE ".$queryParm;
        }

        /* if($queryParm=="" && $type=="general")
         {
             $queryParm = " WHERE t.task_status != 'completed'";
         }
         else if($queryParm =="" && $type =="completed")
         {
             $queryParm = " WHERE t.task_status = 'completed'";
         }
         else
         {
             $queryParm = " WHERE ".$queryParm;
         }*/

        if($sync_with_vms==0){
            $queryParm.= " AND c.sync_with_vms = ".$sync_with_vms;
        }



        if(isset($parameters["role"]) && isset($parameters["admin_id"]) && $parameters["role"] =="hos")
        {
            $queryParm.=" AND i.hos_id = ".$parameters["admin_id"]."";
            $insClause = " LEFT  OUTER JOIN  task_inspectors ti ON t.id = ti.taskID
                LEFT JOIN inspectors i ON i.id = ti.inspectorID ";
        }


        $sql = "SELECT 
          
          ".$assignedGroupClasue."
          DISTINCT(t.id),
          t.list_id,
          t.task_status,
          t.start_date_time,
          t.due_date,
          t.started_time,
          t.priority,
          t.waiting_for_audit,
          t.inspection_type,
          t.company_id,
          t.completed_date,
          t.permit_ID,
          ql.list_title,
          c.company_name,
          c.license_info,
          c.company_name_arabic,
          c.pro_name,
          c.pro_email,
          c.pro_contact_no,
          ct.type_name,
         ct.id AS 'category_id'
        
        FROM
          tasks t
        inner JOIN
          companies c
        ON
          c.id = t.company_id
          
        inner JOIN
          questionnaire_list ql
        ON
          ql.id = t.list_id
       
        inner JOIN
          company_types ct
        ON
          ct.id = ql.category_id".$insClause.$vh_clause.$queryParm.$orderBy.$limitq."";


        $data = $this->runQuery($sql);

        if ($type == "completed" || $type == "general") {
            if (is_array($data) && count($data) > 0) {
                foreach ($data as $value) {


                    if(isset($value['permit_ID']) && $value['permit_ID']!="")
                    {
                        $value['permit_details'] = $this->get_table_colums("e_permits", " permitID, reportID , subVenue", " WHERE id = ".$value['permit_ID']."", true);
                    }

                    $value["inspectors"] = $this->getTaskInspector($value["id"]);

                    if (isset($parameters['complete_result'])  &&  $parameters['complete_result'] == "warning") {
                        $value['violations'] = "";
                        $value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
                    } else if (isset($parameters['complete_result']) && $parameters['complete_result'] == "violation") {
                        $value['violations'] = $this->get_violation_on_task($value['id']);
                        $value['warnings'] = "";

                    } else {
                        $value['violations'] = $this->get_violation_on_task($value['id']);
                        $value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
                    }

                    if (isset($parameters['complete_result']) && $parameters['complete_result'] == "successfull") {
                        if (isset($value['violations'][0]) || isset($value['warnings'][0]))
                            continue;
                    }


                    if(isset($parameters["nopagination"]) && $parameters["nopagination"]=="yes")
                    {

                        //$value['violationsList'] = $this->getCommaSeperatedViolationsForTask($value['id']);
                        $value["inspectorsList"] = $this->getCommaSeperatedTaskInspector($value["id"]);
                    }

                    $result[] = $value;
                }
            }

        } else {
            $result = $data;
        }

        return $result;

    }


    function getActivityCodeBycategories($category_ids)
    {
        $sql = "SELECT
        DISTINCT(ac.id) as 'id',  concat(ac.activity_name, '(',ac.activity_code, ')' ) as 'activity_code', ac.activity_name_arabic
        FROM activity_codes ac
        LEFT JOIN category_activity_code cac ON ac.id = cac.activity_id
        LEFT JOIN company_types ct ON ct.id = cac.category_id
        WHERE ct.id IN(".$category_ids.")";

        return $this->runQuery($sql);
    }

    function calculateBadgeNumber($inspectorID)
    {

        $sql = "SELECT
            COUNT(t.id) AS 'record'
        FROM
            tasks t
            LEFT JOIN task_inspectors ti ON ti.taskID = t.id
            LEFT JOIN inspectors i ON i.id = ti.inspectorID
        WHERE
            (
                t.task_status = 'notstarted'
                or t.task_status = 'on_way'
                or t.task_status = 'started'
            )
            AND i.id =".$inspectorID."";

        $result = $this->runQuery($sql, true);
        return $result["record"];
    }

    function countTaskRecord($status = 'pending', $type="", $id="", $notCond="")
    {
        $subq = "";
        if($type == "hos")
        {
            $subq = " AND i.hos_id = ".$id."";
        }
        $sql = "SELECT COUNT(DISTINCT(t.id)) AS 'record' FROM tasks t
        LEFT JOIN task_inspectors ti ON ti.taskID = t.id
        LEFT JOIN inspectors i ON i.id = ti.inspectorID
        WHERE t.task_status ".$notCond."= '".$status."'".$subq;

        $data = $this->runQuery($sql, true);
        return $data["record"];

    }

    function countViolationHistoryRecord($type= "", $id="")
    {
        $subq = "";
        if($type =="hos")
        {
            $subq = " WHERE i.hos_id = ".$id."";
        }

        $sql = "SELECT count(vh.id) as 'record' FROM violation_history vh left join inspectors i on i.id = vh.inspector_id ".$subq;
        $data = $this->runQuery($sql, true);
        return $data["record"];

    }


    /*
     * Timeshare CR - 20230-10-09
     * **/

    function getDetailsIfTaskIsTimeshareTask($id)
    {
        $sql = "select 
                t.id, t.permit_ID, t.list_id, ql.list_title
                from tasks  t
                left join questionnaire_list ql on ql.id = t.list_id
                where t.id = ".$id."";
       return $this->runQuery($sql, true);

    }


}
?>