<?php
class Report_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }




    function getInspectorTasksCountByTaskStatus($parameters = array())
    {

        $subq = "";
        $insQuery = "";
        if(isset($parameters["role"]) && $parameters["role"]=="hos")
        {
            $insQuery = " left join task_inspectors ti on ti.taskID =  t.id
                         left join inspectors i on i.id =  ti.inspectorID ";

            $subq .= "  i.hos_id= ".$parameters["hos_id"]."";
        }
        if(isset($parameters["id"]) &&  $parameters["id"]!="")
        {
            $insQuery = " left join task_inspectors ti on ti.taskID =  t.id
                         left join inspectors i on i.id =  ti.inspectorID ";

            $subq .= ($subq!="")?" AND ti.inspectorID =  ".$parameters["id"]."": "  ti.inspectorID = ".$parameters["id"]."";
        }

        if(isset($parameters["start_date"]) &&  $parameters["end_date"]!="")
        {


            $subq .= ($subq!="")?"  and  ( ( convert(datetime, convert(varchar(10), t.started_time, 102))  >=  convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  AND  convert(datetime, convert(varchar(10), t.started_time, 102))  <= '".$parameters["end_date"]."' ) OR ( convert(datetime, convert(varchar(10), t.completed_date, 102))  >=  convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  AND  convert(datetime, convert(varchar(10), t.completed_date, 102))  <= '".$parameters["end_date"]."' ))":"    ( ( convert(datetime, convert(varchar(10), t.started_time, 102))  >=  convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  AND  convert(datetime, convert(varchar(10), t.started_time, 102))  <= '".$parameters["end_date"]."' ) OR ( convert(datetime, convert(varchar(10), t.completed_date, 102))  >=  convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  AND  convert(datetime, convert(varchar(10), t.completed_date, 102))  <= '".$parameters["end_date"]."' ))" ;
        }


        if($subq!="")
        {
            $subq = " WHERE ".$subq;
        }


        $sql = "SELECT COUNT(CASE WHEN ((t.task_status = 'notstarted' or t.task_status = 'on_way') and t.waiting_for_audit = 0) THEN 1 END) AS 'notstarted',
          COUNT(CASE WHEN (t.task_status = 'unfinished' ) THEN 1 END) AS 'closed',
        COUNT(CASE WHEN t.task_status = 'completed' THEN 1 END) AS 'completed',
        COUNT(CASE WHEN t.task_status = 'started' THEN 1 END) AS 'active'
        FROM tasks t   ".$insQuery.$subq;

        return $this->runQuery($sql, true);
    }



    function getAvgTaskAndOnWayTime($parameters = array())
    {
        $hours = 0;
        $typeCol = "taskDuration";
        if($parameters["type"] == "on_way"){
            $typeCol = " DATEDIFF(SECOND, 0,onWayDuration)";
        }
        $sql = "SELECT avg(".$typeCol.") as 'hours'  FROM inspection_notes
                where inspectorID =  ".$parameters["id"]."";
        $data = $this->runQuery($sql, true);

        if(isset($data["hours"]) && $data["hours"] > 0){
            $hours =  $data["hours"];
        }
        return  $hours;
    }



    function getInspectorAvgActiveInActiveHours($parameters= array()){
        $hours = 0;
        /*$sql = "SELECT ROUND( ( AVG( ( UNIX_TIMESTAMP(il.time_end) - UNIX_TIMESTAMP(il.time_start) ) ) ), 0 ) AS 'hours'
            FROM
              inspector_log il
            WHERE
              il.time_end > 0 AND il.type = '".$parameters["type"]."' AND il.inspector_id = ".$parameters["id"]."";*/

        $sql = "SELECT 
                AVG(DATEDIFF(SECOND, 0, CONVERT(varchar(12), 
                CAST(il.time_end as datetime) - 
                CAST( il.time_start as datetime)
                , 114))) as 'hours'
                
                FROM
                inspector_log il
                WHERE
                il.time_end > 0 AND il.type = '".$parameters["type"]."' AND il.inspector_id = ".$parameters["id"]."";
        $data = $this->runQuery($sql, true);

        if(isset($data["hours"]) && $data["hours"] > 0){
            $hours =  $data["hours"];
        }

        return  $hours;
    }



    function getInspectorAssignedTasksByCategory($parameters = array())
    {
        $subq = "";
        if($parameters["start_date"]!="" && $parameters["end_date"]!=""){
            $subq=" and  ((convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and  convert(datetime, convert(varchar(10), t.started_time, 102))  <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) ) OR (convert(datetime, convert(varchar(10), t.completed_date, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and  convert(datetime, convert(varchar(10), t.completed_date, 102))  <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) ) )";
        }

        $sql = "SELECT
                count(t.id) as 'task_count',ct.type_name, t.list_id
                FROM tasks  t
                 LEFT JOIN task_inspectors ti on ti.taskID =  t.id
                LEFT JOIN questionnaire_list ql on ql.id =  t.list_id
                LEFT JOIN company_types ct on ct.id =  ql.category_id
                where ti.inspectorID = ".$parameters["id"].$subq."
                AND  (t.task_status = 'completed' or t.task_status = 'unfinished' )
               group by t.list_id , ct.type_name ";
        
        return $this->runQuery($sql);
    }



    function getInspectorActiveInActiveHours($parameters = array())
    {
        $subq = "";
        if($parameters["start_date"]!="" && $parameters["end_date"]!=""){
            $subq=" and  (convert(datetime, convert(varchar(10), il.time_start, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and   convert(datetime, convert(varchar(10), il.time_start, 102))  <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) )";
        }

        $sql = "SELECT
            sum(CASE WHEN (il.type='active') THEN (DATEDIFF(SECOND, 0, CONVERT(varchar(12), 
            CAST(time_end as datetime) - 
            CAST( time_start as datetime)
            , 114)))   END) AS 'active',
            sum(CASE WHEN (il.type='inactive') THEN (DATEDIFF(SECOND, 0, CONVERT(varchar(12), 
            CAST(time_end as datetime) - 
            CAST( time_start as datetime)
            , 114)))   END) AS 'inactive'
            
            FROM inspector_log il
            WHERE time_end > 0
            and il.inspector_id =  ".$parameters["id"].$subq."";

        return $this->runQuery($sql, true);
    }


    function getInspectorAvgTaskAndOnWayTime($parameters = array())
    {
        $subq = "";
        if($parameters["start_date"]!="" && $parameters["end_date"]!=""){
            $subq=" and  ( convert(datetime, convert(varchar(10), startDateTime, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and  convert(datetime, convert(varchar(10), startDateTime, 102))  <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) )";
        }


        $sql = "SELECT   avg(taskDuration) as 'avg_task_duration',  avg(DATEDIFF(SECOND, 0,onWayDuration)) as 'avg_on_way_duration'  FROM inspection_notes
                where inspectorID =  ".$parameters["id"].$subq."";
        return $this->runQuery($sql, true);
    }

    function getAvgInsActiveInActiveHours($parameters = array())
    {
        $subq = "";
        if($parameters["start_date"]!="" && $parameters["end_date"]!=""){
            $subq=" and  (convert(datetime, convert(varchar(10), il.time_start, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and   convert(datetime, convert(varchar(10), il.time_start, 102))  <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) )";
        }

        $sql = "SELECT
            sum(CASE WHEN (il.type='active') THEN (DATEDIFF(SECOND, 0, CONVERT(varchar(12), 
            CAST(time_end as datetime) - 
            CAST( time_start as datetime)
            , 114)))   END) AS 'active',
            sum(CASE WHEN (il.type='inactive') THEN (DATEDIFF(SECOND, 0, CONVERT(varchar(12), 
            CAST(time_end as datetime) - 
            CAST( time_start as datetime)
            , 114)))   END) AS 'inactive'
            
            FROM inspector_log il
            WHERE time_end > 0
            and il.inspector_id =  ".$parameters["id"].$subq."";

        return $this->runQuery($sql, true);
    }



    /*function getInspectorDailyAverageActiveInActiveTime($parameters = array())
    {
        $subq = "";
        if($parameters["start_date"]!="" && $parameters["end_date"]!=""){
            $subq=" and  (date(il.time_start) >='".$parameters["start_date"]."' and  date(il.time_start) <='".$parameters["end_date"]."')";
        }

        $sql = "SELECT
            DATE_FORMAT(il.time_start, '%d %M, %Y') as 'date',
            
            sum(UNIX_TIMESTAMP(time_end)  - UNIX_TIMESTAMP(time_start)  )  as 'active'
            
            FROM inspector_log il
            WHERE time_end > 0
            and il.inspector_id =  ".$parameters["id"].$subq."
            and il.type = 'active' group by date(il.time_start) order by  date(il.time_start) DESC
            limit 0 , 5   ";


        return $this->runQuery($sql);
    }*/

    function getInspectorDailyAverageActiveInActiveTime($parameters = array())
    {
        $subq = "";
        if($parameters["start_date"]!="" && $parameters["end_date"]!=""){
            $subq=" and  (convert(datetime, convert(varchar(10), il.time_start, 102))   >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and  convert(datetime, convert(varchar(10), il.time_start, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) )";
        }

        $sql = "SELECT
           CONVERT(VARCHAR(11),il.time_start,6) as 'date',
				sum(CASE WHEN (il.type='active') THEN (DATEDIFF(SECOND, 0, CONVERT(varchar(12), 
				CAST(time_end as datetime) - 
				CAST( time_start as datetime)
				, 114)))   END) AS 'active'
				
            FROM inspector_log il
            WHERE time_end > 0
            and il.inspector_id =  ".$parameters["id"].$subq."
            and il.type = 'active' group by il.time_start order by   il.time_start desc 
             offset 0  rows fetch next 5 rows only  ";
        return $this->runQuery($sql);
    }


    function getinspectorTaskReport($parameters = array())
    {
        $subq = "";
        if($parameters["start_date"]!="" && $parameters["end_date"]!=""){
            $subq=" and  ( convert(datetime, convert(varchar(10), startDateTime, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and  convert(datetime, convert(varchar(10), startDateTime, 102))  <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) )";
        }

        $sql = "SELECT
             c.company_name,
            c.company_name_arabic,
            t.started_time,
            CONVERT(VARCHAR(11),t.completed_date,6) as 'completed_date',
            ins.taskDuration,
           DATEDIFF(SECOND, 0,ins.onWayDuration) as 'onWayDuration'

            FROM inspection_notes ins
            left join tasks t on t.id = ins.taskID
            left join companies c on t.company_id = c.id

            where ins.inspectorID =  ".$parameters["id"].$subq."

            order by ins.id desc
        offset  0 rows fetch next  5 rows only";

        return $this->runQuery($sql);
    }


}
?>