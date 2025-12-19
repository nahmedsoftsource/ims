<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Attendance_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }


    function getInspectorAttendance($parameters = array())
    {
        $result = array();

        $condition =" ORDER BY first_name ASC";
        if(isset($parameters["inspector_id"]) && $parameters["inspector_id"]!="" &&  $parameters["group_id"]!="")
        {
            $condition = " WHERE id IN ( ".$parameters["inspector_id"]." )  AND group_id = ".$parameters["group_id"]." ORDER BY first_name ASC ";
        }
        else if(isset($parameters["role"]) && $parameters["role"]=="hos" && $parameters["group_id"]!="")
        {
            $condition = " WHERE hos_id = ".$parameters["hos_id"]."  AND group_id = ".$parameters["group_id"]." ORDER BY first_name ASC ";
        }else{
            $condition = " WHERE  group_id = ".$parameters["group_id"]." ORDER BY first_name ASC ";
        }

        $inspectors =  $this->get_table_colums("inspectors", "id, first_name",$condition);

        if(is_array($inspectors) && count($inspectors) >0)
        {
            foreach ($inspectors as $value)
            {
                   $value["active"] = $this->getFirstActiveTime($value["id"],$parameters["date"]);
                   $value["inactive"] = $this->getLastActiveTime($value["id"],$parameters["date"]);
                   $value["task_started"] = $this->getInspectorFirstStartedTaskTime($value["id"],$parameters["date"]);
                   $value["task_completed"] = $this->getInspectorLastTaskTime($value["id"],$parameters["date"]);

                $value["performed_tasks"] = $this->getInspectorPerformedtasks($value["id"],$parameters["date"]);

                $checkInCheckout = $this->getInspectorCheckInCheckoutTime($value["id"],$parameters["date"]);
                if(isset($checkInCheckout["total_active"]) && isset($checkInCheckout["total_inactive"]))
                {
                    $value["checkin"] =    $checkInCheckout["total_active"];
                    $value["checkout"] =    $checkInCheckout["total_inactive"];
                }

                   $value["date"] = $parameters["date"];
                $result[] = $value;
            }
        }

        return $result;

    }

    function getInspectorAttendanceByDateRange($parameters = array())
    {
        $result = array();

        $begin = new DateTime( $parameters["start_date"] );
        $end = new DateTime( $parameters["end_date"]);

        $end = $end->modify( '+1 day' );

        $interval = new DateInterval('P1D');
        $daterange = new DatePeriod($begin, $interval ,$end);


        $condition =" ORDER BY first_name ASC";
        if(isset($parameters["inspector_id"]) && $parameters["inspector_id"]!="" &&  $parameters["group_id"]!="")
        {
            $condition = " WHERE id IN (".$parameters["inspector_id"]." )  AND group_id = ".$parameters["group_id"]." ORDER BY first_name ASC ";
        }
        else if(isset($parameters["role"]) && $parameters["role"]=="hos" && $parameters["group_id"]!="")
        {
            $condition = " WHERE hos_id = ".$parameters["hos_id"]."  AND group_id = ".$parameters["group_id"]." ORDER BY first_name ASC ";
        }else{
            $condition = " WHERE  group_id = ".$parameters["group_id"]." ORDER BY first_name ASC ";
        }


        $inspectors =  $this->get_table_colums("inspectors", "id, first_name",$condition);


        if(is_array($inspectors) && count($inspectors) >0)
        {
            foreach ($inspectors as $inspector)
            {

                foreach($daterange as $date){


                    $value = array("id"=>$inspector["id"], "first_name"=>$inspector["first_name"]);
                    $value["active"] = $this->getFirstActiveTime($inspector["id"],$date->format("Y-m-d"));
                    $value["inactive"] = $this->getLastActiveTime($inspector["id"],$date->format("Y-m-d"));
                    $value["task_started"] = $this->getInspectorFirstStartedTaskTime($inspector["id"],$date->format("Y-m-d"));
                    $value["task_completed"] = $this->getInspectorLastTaskTime($inspector["id"],$date->format("Y-m-d"));
                    $value["performed_tasks"] = $this->getInspectorPerformedtasks($inspector["id"],$date->format("Y-m-d"));

                    $checkInCheckout = $this->getInspectorCheckInCheckoutTime($inspector["id"],$date->format("Y-m-d"));
                    if(isset($checkInCheckout["total_active"]) && isset($checkInCheckout["total_inactive"]))
                    {
                        $value["checkin"] =    $checkInCheckout["total_active"];
                        $value["checkout"] =    $checkInCheckout["total_inactive"];
                    }

                    $value["date"] =  $date->format("Y-m-d");
                    $result[] = $value;

                }

               /* $value["active"] = $this->getFirstActiveTime($value["id"],$parameters["date"]);
                $value["inactive"] = $this->getLastActiveTime($value["id"],$parameters["date"]);
                $value["task_started"] = $this->getInspectorFirstStartedTaskTime($value["id"],$parameters["date"]);
                $value["task_completed"] = $this->getInspectorLastTaskTime($value["id"],$parameters["date"]);
                $result[] = $value;*/
            }
        }


        $result = array_reverse($result);

        return $result;


    }

    function getInspectorCheckInCheckoutTime($id , $date)
    {
        $totalActive = "";
        $totalInactive = "";

        $sql1 = "SELECT il.* FROM  inspector_log il WHERE il.inspector_id = ".$id."  AND  convert(datetime, convert(varchar(10), il.time_start, 102))  =  convert(datetime, convert(varchar(10), '".$date."', 102))  AND il.type = 'inactive' 
                ORDER BY il.id DESC offset  0 rows fetch next  1 rows only";

        $lastCheckOut = $this->runQuery($sql1, true);

        if(is_array($lastCheckOut) && count($lastCheckOut) > 0)
        {
            $sql2 = "SELECT 
                sum(DATEDIFF(SECOND, 0, CONVERT(varchar(12), 
                CAST(time_end as datetime) - 
                CAST( time_start as datetime)
                , 114))) AS 'active_time'
                FROM  inspector_log WHERE inspector_id = ".$id."  AND convert(datetime, convert(varchar(10), time_start, 102))  = convert(datetime, convert(varchar(10), '".$date."', 102))  AND inspector_log.type = 'active'
                AND time_end > 0 
                 AND id < ".$lastCheckOut["id"]."";

            $activeData = $this->runQuery($sql2, true);


            if(is_array($activeData) && count($activeData) >0 && isset($activeData["active_time"]) && $activeData["active_time"]!="")
            {
                  $totalActive = $activeData["active_time"];
            }
        }

        $sql3 = "SELECT
            sum(DATEDIFF(SECOND, 0, CONVERT(varchar(12), 
            CAST(time_end as datetime) - 
            CAST( time_start as datetime)
            , 114))) AS 'inactive'
            FROM inspector_log il
            WHERE time_end > 0
            and il.inspector_id = ".$id." AND ( convert(datetime, convert(varchar(10), il.time_end, 102))  =   convert(datetime, convert(varchar(10), '".$date."', 102))  AND convert(datetime, convert(varchar(10), il.time_start, 102))  = convert(datetime, convert(varchar(10), '".$date."', 102))  ) AND il.type = 'inactive'";

        $inactiveData =  $this->runQuery($sql3, true);


        if(is_array($inactiveData) && count($inactiveData) >0  && isset($inactiveData["inactive"]) && $inactiveData["inactive"] > 0)
        {
             $totalInactive =  $inactiveData["inactive"];
        }

        return array("total_active"=>$totalActive, "total_inactive"=>$totalInactive);


    }
    function getInspectorPerformedtasks($id, $date)
    {
        $total_visits = 0;
         $sql= "SELECT
                COUNT(tasks.id) as 'total_visited'
                FROM
                  task_inspectors,
                  tasks
                WHERE
                task_inspectors.taskID = tasks.id AND (
                tasks.task_status = 'completed' OR tasks.task_status = 'unfinished')
                and task_inspectors.inspectorID =  ".$id."
                and ( convert(datetime, convert(varchar(10),  tasks.completed_date, 102))  =  convert(datetime, convert(varchar(10),  '".$date."', 102)) )";

        $data = $this->runQuery($sql, true);
        if(isset($data["total_visited"]) && $data["total_visited"] > 0)
        {
            $total_visits =  $data["total_visited"];
        }

        return $total_visits;

    }

    function getFirstActiveTime($id, $date)
    {
        $active= "";
        $sql = "SELECT  
            il.time_start
            FROM inspector_log il 
             WHERE 
            il.inspector_id =".$id."
            AND 
             (
                convert(datetime, convert(varchar(10), il.entry_datetime, 102)) >= convert(datetime, convert(varchar(10),  '".$date."', 102))
                AND convert(datetime, convert(varchar(10), il.entry_datetime, 102)) >= convert(datetime, convert(varchar(10),  '".$date."', 102))
                )
            AND il.type='active'  
            ORDER BY il.entry_datetime ASC 
           offset 0  rows fetch next 1 rows only  ";

        $data = $this->runQuery($sql, true);
        if(is_array($data) && count($data) >0  && isset($data["time_start"]) && $data["time_start"]!="")
        {
            $active =  $data["time_start"];
        }

        return $active;
    }

    function getLastActiveTime($id, $date)
    {
        $inactive= "";
        $sql = "SELECT 
              il.time_start 
            FROM
              inspector_log il 
            WHERE il.inspector_id = ".$id." 
              AND
              (
                convert(datetime, convert(varchar(10), il.time_start, 102)) >= convert(datetime, convert(varchar(10),  '".$date."', 102))
                AND convert(datetime, convert(varchar(10), il.time_start, 102)) >= convert(datetime, convert(varchar(10),  '".$date."', 102))
                )

              AND il.type = 'inactive' 
            ORDER BY il.id  DESC 
            offset 0  rows fetch next 1 rows only  ";

        $data = $this->runQuery($sql, true);
        if(is_array($data) && count($data) >0  && isset($data["time_start"]) && $data["time_start"]!="")
        {
            $inactive =  $data["time_start"];
        }

        return $inactive;
    }

    function getInspectorFirstStartedTaskTime($id, $date)
    {
        $started_time = "";
        $sql = "SELECT t.id, t.started_time FROM tasks t 
            left join task_inspectors ti on ti.taskID =  t.id
            where ti.inspectorID =  ".$id." and convert(datetime, convert(varchar(10), t.started_time, 102))  = convert(datetime, convert(varchar(10), '".$date."', 102)) 
             and ( t.task_status =  'unfinshed' or t.task_status = 'completed')
            order by t.started_time ASC
            offset 0  rows fetch next 1 rows only ";


        $data = $this->runQuery($sql, true);
        if(is_array($data) && count($data) >0  && isset($data["started_time"]) && $data["started_time"]!="")
        {
            $started_time =  $data["started_time"];
        }

        return $started_time;

    }

    function getInspectorLastTaskTime($id, $date) {
        $completed_date = "";
       /* $sql = "SELECT t.id, t.completed_date FROM tasks t
                left join task_inspectors ti on ti.taskID =  t.id
                where ti.inspectorID =  ".$id." and date(t.completed_date) = '".$date."'
                 and ( t.task_status =  'unfinshed' or t.task_status = 'completed')
                order by t.started_time DESC
                limit 0 , 1";*/

        $sql = "SELECT t.id, t.completed_date, t.started_time, t.task_status FROM tasks t 
                left join task_inspectors ti on ti.taskID =  t.id
                where ti.inspectorID =  ".$id." and (convert(datetime, convert(varchar(10), t.completed_date, 102))  = convert(datetime, convert(varchar(10), '".$date."', 102))) 
                 and ( t.task_status =  'unfinished' or t.task_status = 'completed')
                order by t.started_time DESC
                offset 0  rows fetch next 1 rows only  ";


        $data = $this->runQuery($sql, true);
        if(is_array($data) && count($data) >0  && ((isset($data["completed_date"]) && $data["completed_date"]!="") || ((isset($data["started_time"]) && $data["started_time"]!=""))) )
        {
            if($data["task_status"] == "unfinished")
            {
                $completed_date =  $data["started_time"];
            }else{
                $completed_date =  $data["completed_date"];
            }

        }

        return $completed_date;

    }
}
?>