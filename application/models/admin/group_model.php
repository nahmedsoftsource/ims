<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Group_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }
    /******************************.................General Functions.............................***********************/


    function getAdminGroupListing()
    {
         $sql = "SELECT ag.*,
            STUFF((SELECT ',' + (i.first_name)
            FROM inspectors i 
            WHERE i.group_id = ag.id
            FOR XML PATH('')),1,1,'') AS 'groupInspectors',
            STUFF((SELECT ',' + (ct.type_name)
            FROM  company_types ct  
            WHERE ct.group_id = ag.id
            FOR XML PATH('')),1,1,'') AS 'groupCheckList',
            STUFF((SELECT ',' + (inshos.full_name)
            FROM  inspection_hos inshos  
            WHERE inshos.group_id = ag.id
            FOR XML PATH('')),1,1,'') AS 'groupHOS'
            FROM admin_groups ag";
        return $this->runQuery($sql);
    }

    function getAdminListing($adminID=""){

        $conditionQuery = ($adminID!="")? " WHERE admin_id!=".$adminID."":"";

        $sql = "SELECT 
        a.admin_id , a.admin_name , a.admin_status , a.role , ag.group_name
        FROM admin a 
        LEFT JOIN admin_groups ag ON ag.id = a.group_id ".$conditionQuery."";

        return $this->runQuery($sql);
    }

    function getInspector($parameters = array())
    {
        $sql = "SELECT i.id , i.employee_id , i.first_name , i.username, i.is_active,  ag.group_name FROM inspectors i
            left join admin_groups ag on ag.id =  i.group_id
           order by i.first_name asc  offset ".$parameters["start"]."  rows fetch next ".$parameters["limit"]." rows only ";
        return $this->runQuery($sql);
    }

    function getHosListing()
    {
        $sql = "SELECT 
        hos.id, hos.full_name , hos.hos_id , hos.username, hos.is_active, ag.group_name
        FROM inspection_hos hos 
        LEFT JOIN admin_groups ag ON ag.id = hos.group_id";
        return $this->runQuery($sql);
    }

    function AssignGroupToTasks()
    {
        $sql1 = "SELECT i.id, i.group_id  FROM inspectors i  , task_inspectors ti WHERE i.id =  ti.inspectorID GROUP BY i.id ";
        $data = $this->runQuery($sql1);

        if(is_array($data) && count($data) > 0)
        {
            foreach ($data as $value)
            {
                $this->db->query("UPDATE tasks SET tasks.group_id = ".$value["group_id"]." WHERE  id IN (SELECT taskID FROM task_inspectors WHERE inspectorID = ".$value["id"].");");
            }
        }
        $sql2 = "SELECT 
                  GROUP_CONCAT(t.id) AS 'task_id',
                  list_id,
                  ct.group_id 
                FROM
                  tasks t,
                  questionnaire_list ql,
                  company_types ct 
                WHERE t.list_id = ql.id 
                  AND ct.id = ql.category_id 
                  AND t.id NOT IN 
                  (SELECT 
                    taskID 
                  FROM
                    task_inspectors) 
                GROUP BY t.list_id ";

        $data2 = $this->runQuery($sql2);

        if(is_array($data2) && count($data2) > 0)
        {
            foreach ($data2 as $value2)
            {
                $this->db->query("UPDATE tasks SET group_id =".$value2["group_id"]." WHERE id IN ( ".$value2["task_id"]." )");
            }
        }

    }



    function checkIfGroupHaveTasks($groupID)
    {
        $totaltasks = 0;
        $sql = "SELECT COUNT(id) AS 'totaltasks' FROM tasks WHERE group_id = ".$groupID."";
        $data = $this->runQuery($sql, true);

        if(is_array($data) && isset($data["totaltasks"]) && $data["totaltasks"] > 0)
        {
            $totaltasks = $data["totaltasks"];
        }

        return $totaltasks;
    }


}
?>