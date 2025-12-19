<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Secure_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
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

}