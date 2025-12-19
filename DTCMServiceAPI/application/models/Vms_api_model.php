<?php
class Vms_api_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }
    /******************************.................VMS Functions.............................***********************/


    function getTaskDetailsByReferenceNo($InspectionRefNumber,$EstablishmentViolationID)
    {
         $sql = "select
            i.id as 'inspector_id', i.first_name as 'name', i.device_token
            from tasks t
            left join inspectors i on i.id =  t.inspector_id
            where t.establishment_violation_id =  ".$EstablishmentViolationID." and t.id = ".$InspectionRefNumber."";
        return $this->runQuery($sql, true);
    }

    function  getQuestionDataOnVioltion($violationID)
    {
        $sql = "SELECT q.*, qeo.violation_id , qeo.id as 'questionExtraOption'FROM questions  q
        left JOIN question_options qo on qo.question_id =  q.id
        left join question_extra_option  qeo on qeo.option_id = qo.id
        where qeo.violation_id = ".$violationID."";

        return $this->runQuery($sql, true);
    }

    function getInspectionViolationList($taskID)
    {
        $sql = "SELECT 
                v.id, v.violation_name, v.violation_name_arabic, v.violation_code 
                FROM violation_history vh, tasks t , violations v 
                where t.id =  vh.task_id
                and v.id =  vh.violation_id
                and vh.task_id =".$taskID."";

        return $this->runQuery($sql);
    }

    function getViolationMedia($resultID , $type)
    {
                $sql = "SELECT uum.* FROM user_uploaded_media  uum
        left join tourism_media tm on tm.id =  uum.media_id
        where uum.result_id = ".$resultID." and tm.media_type = '".$type."'";

        return $this->runQuery($sql);
    }
}