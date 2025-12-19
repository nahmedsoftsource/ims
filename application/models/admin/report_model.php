<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Report_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }

    ///inspector reports

    function getInspectorAssignedTasksByCategory($parameters = array())
    {
        $subq = "";
        if($parameters["start_date"]!="" && $parameters["end_date"]!=""){
            $subq=" and  (convert(datetime, convert(varchar(10), t.start_date_time, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and  convert(datetime, convert(varchar(10), t.start_date_time, 102))  <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) )";
        }

        if(isset($parameters["group_id"]) && $parameters["group_id"]!=""){
            $subq.=  " AND ct.group_id = ".$parameters["group_id"]."";
        }

         $sql = "SELECT
                count(t.id) as 'value', concat(' (', count(t.id),') ', ct.type_name) as 'label'
                FROM tasks  t
                LEFT JOIN task_inspectors ti on ti.taskID =  t.id
                LEFT JOIN questionnaire_list ql on ql.id =  t.list_id
                LEFT JOIN company_types ct on ct.id =  ql.category_id
                where ti.inspectorID = ".$parameters["id"].$subq."
                AND  (t.task_status = 'completed' or t.task_status = 'unfinished' )
                group by t.list_id, ct.type_name";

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

    function getInspectorAvgActiveInActiveHours($parameters = array())
    {
        $subq = "";
        /* if($parameters["start_date"]!="" && $parameters["end_date"]!=""){
             $subq=" and  (date(il.time_start) >='".$parameters["start_date"]."' and  date(il.time_start) <='".$parameters["end_date"]."')";
         }*/

        if($parameters["start_date"]!="" && $parameters["end_date"]!=""){
            $subq=" and  (convert(datetime, convert(varchar(10), il.time_start, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and   convert(datetime, convert(varchar(10), il.time_start, 102))  <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) )";
        }


        $sql = "SELECT
             round(avg(UNIX_TIMESTAMP(time_end) - UNIX_TIMESTAMP(time_start))) as 'active'
            FROM inspector_log il
            WHERE time_end > 0
            and il.type = 'active'
            and il.inspector_id  =  ".$parameters["id"].$subq."";

        return $this->runQuery($sql, true);
    }


    function getAvgTaskAndOnWayTime($parameters = array())
    {
        $subq = "";
        if($parameters["start_date"]!="" && $parameters["end_date"]!=""){
            $subq=" and  (convert(datetime, convert(varchar(10), startDateTime, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  and  convert(datetime, convert(varchar(10), startDateTime, 102))  <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) )";
        }


        $sql = "SELECT avg(taskDuration) as 'avg_task_duration',  avg(DATEDIFF(SECOND, 0,onWayDuration)) as 'avg_on_way_duration'    FROM inspection_notes
                where inspectorID =  ".$parameters["id"].$subq."";
        return $this->runQuery($sql, true);
    }



    function getInspectorDailyAverageActiveInActiveTime($parameters = array())
    {
        $result  = array();
        $totalAvg = 0;
        $total_records = 0;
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


        /* $sql = "SELECT
          DATE_FORMAT(il.time_start, '%d %M, %Y') as 'date',
          round(sum(CASE WHEN (il.type='active') THEN ((UNIX_TIMESTAMP(time_end) - UNIX_TIMESTAMP(time_start)))   END)) AS 'active',
          round(sum(CASE WHEN (il.type='inactive') THEN ((UNIX_TIMESTAMP(time_end) - UNIX_TIMESTAMP(time_start)))   END)) AS 'inactive'
          FROM inspector_log il
          WHERE time_end > 0
          and il.inspector_id =  ".$parameters["id"].$subq."
          group by date(il.time_start) ORDER BY time_start DESC";*/

        $data =  $this->runQuery($sql);

        if(is_array($data) & count($data) > 0)
        {
            $total_records =  count($data);
            foreach ($data as $value)
            {
                $time = 0;
                if($value["active"] > 0)
                {
                    $totalAvg+=$value["active"];
                    $value["active"] =  date("H:i:s", $value["active"]);

                }
                $result[] =  $value;
            }
        }

        if($totalAvg > 0)
        {
            $totalAvg = round($totalAvg/$total_records);
            $result["total_average"] =  date("H:i:s", $totalAvg);
        }else{
            $result["total_average"] = 0;
        }

        return $result;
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


            $subq .= ($subq!="")?"  and ( convert(datetime, convert(varchar(10), t.started_time, 102))  >=  convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))  AND  convert(datetime, convert(varchar(10), t.started_time, 102))  <= '".$parameters["end_date"]."' )": "   ( convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102) )  AND convert(datetime, convert(varchar(10), t.started_time, 102))  <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102))  )";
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


    //general report

    function getInsAndOnWayDuration($parameters = array(), $type="task_duration")
    {
        $result = array();
        // $colors = array('0075c2','1aaf5d','ad881a','adad1a','88ad1a','63ad1a','3fad1a','1aad1a','1aad3f','00bfff','00ffff','00ffbf','ff00ff');
        if($parameters["inspectorID"]!="")
        {
            $inspectorIDs = explode(",",$parameters["inspectorID"]);
            foreach ($inspectorIDs as $ins){
                $insData = $this->get_table_colums("inspectors", "first_name as 'seriesname'", " WHERE id = ".$ins."", true);
                $insData["data"]= $this->getSumTimeForOnWayAndTaskDuration($ins, $parameters["start_date"], $parameters["end_date"], $type);
                $result[] = $insData;
            }


            return $result;

        }else{
            return false;
        }
    }

    function getInspectorActiveTime($parameters = array())
    {
        $result = array();
        // $colors = array('0075c2','1aaf5d','ad881a','adad1a','88ad1a','63ad1a','3fad1a','1aad1a','1aad3f','00bfff','00ffff','00ffbf','ff00ff');
        if($parameters["inspectorID"]!="")
        {
            $inspectorIDs = explode(",",$parameters["inspectorID"]);
            foreach ($inspectorIDs as $ins){
                $insData = $this->get_table_colums("inspectors", "first_name as 'seriesname'", " WHERE id = ".$ins."", true);
                $insData["data"]= $this->getInpectorActiveTimeByDate($ins, $parameters["start_date"], $parameters["end_date"]);
                $result[] = $insData;
            }
            return $result;

        }else{
            return false;
        }
    }


    function getInpectorActiveTimeByDate($inspectorID, $start_date, $end_date){

        $result = array();
        $begin = new DateTime( $start_date );
        $end = new DateTime( $end_date );
        $end = $end->modify( '+1 day' );

        $interval = new DateInterval('P1D');
        $daterange = new DatePeriod($begin, $interval ,$end);


        foreach($daterange as $date){


            /* $sql = "select  round((AVG((UNIX_TIMESTAMP(il.time_end) - UNIX_TIMESTAMP(il.time_start)))/60/60),2) as 'value'  from inspector_log il
             where il.time_end > 0 and  il.type = 'active'  and il.inspector_id =  ".$inspectorID." and date(il.entry_datetime) = '".$date->format("Y-m-d")."'";*/

            $sql = "select 
            AVG(DATEDIFF(SECOND, 0, CONVERT(varchar(12), 
            CAST(time_end as datetime) - 
            CAST( time_start as datetime)
            , 114))) as 'value'
            from  inspector_log il 
            where  il.time_end > 0 and  il.type = 'active' 
             AND  convert(datetime, convert(varchar(10), il.entry_datetime, 102) ) =  convert(datetime, convert(varchar(10), '".$date->format("Y-m-d")."', 102))
            and il.inspector_id=".$inspectorID."";
            $data =  $this->runQuery($sql, true);
            $valueArr = array("value"=>0);
            if(isset($data["value"]) &&  $data["value"] > 0)
            {
                $valueArr["value"] =  $data["value"];
            }
            $result[] = $valueArr;

        }

        return $result;


    }

    function getSumTimeForOnWayAndTaskDuration($inspectorID, $start_date, $end_date, $type)
    {

        $result = array();
        $begin = new DateTime( $start_date );
        $end = new DateTime( $end_date );
        $end = $end->modify( '+1 day' );

        $interval = new DateInterval('P1D');
        $daterange = new DatePeriod($begin, $interval ,$end);

        $column = "onWayDuration";

        if($type =="task_duration"){
            $column = "taskDuration";
        }
        foreach($daterange as $date){


            $sql = "SELECT   AVG((DATEDIFF( SECOND, 0,  ins.taskDuration))/60/60) as 'value'
                    FROM inspection_notes ins
                    where ins.startDateTime = convert(datetime, convert(varchar(10), '". $date->format("Y-m-d")."', 102))  and ins.inspectorID =  ".$inspectorID."";
            $data =  $this->runQuery($sql, true);
            $valueArr = array("value"=>0);
            if(isset($data["value"]) &&  $data["value"] > 0)
            {
                $valueArr["value"] =  $data["value"];
            }
            $result[] = $valueArr;

        }
        return $result;


    }

    function getInsCompletedTasksCount($parameters = array())
    {
        if($parameters["inspectorID"]!="")
        {
            $subq = "";
            $subqt = "";
            if($parameters["start_date"]!="" && $parameters["end_date"]!=""){
                $subqt = " and  (convert(datetime, convert(varchar(10), tasks.due_date, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."' , 102)) and   convert(datetime, convert(varchar(10), tasks.due_date , 102))  <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."' , 102)) )";
            }

            if($parameters["inspectorID"]!=""){
                $subq = " WHERE   i.id in(".$parameters["inspectorID"].")";
            }



            $sql = "SELECT i.id ,  i.first_name, (select count(task_inspectors.id) from task_inspectors, tasks where task_inspectors.inspectorID = i.id and task_inspectors.taskID = tasks.id  and (tasks.task_status = 'completed'  or tasks.task_status = 'unfinished') ".$subqt.") as 'total_tasks' FROM inspectors  i ".$subq." order by total_tasks desc";
            return $this->runQuery($sql);

        }else{
            return false;
        }

    }

    function getInsCompletedTasksCountUpdated($parameters = array())
    {

        $result = array();
        // $colors = array('0075c2','1aaf5d','ad881a','adad1a','88ad1a','63ad1a','3fad1a','1aad1a','1aad3f','00bfff','00ffff','00ffbf','ff00ff');
        if($parameters["inspectorID"]!="")
        {
            $inspectorIDs = explode(",",$parameters["inspectorID"]);
            foreach ($inspectorIDs as $ins){
                $insData = $this->get_table_colums("inspectors", "first_name as 'seriesname'", " WHERE id = ".$ins."", true);
                $insData["data"]= $this->getInspectorTotalVisitsByDate($ins, $parameters["start_date"], $parameters["end_date"]);
                $result[] = $insData;
            }
            return $result;

        }else{
            return false;
        }

    }


    function getInspectorTotalVisitsByDate($insID, $start_date, $end_date){

        $result = array();
        $begin = new DateTime( $start_date );
        $end = new DateTime( $end_date );
        $end = $end->modify( '+1 day' );

        $interval = new DateInterval('P1D');
        $daterange = new DatePeriod($begin, $interval ,$end);

        foreach($daterange as $date){


            $completedQsl = "select 
            count(DISTINCT (t.id)) as 'value'
            from tasks t , task_inspectors ti 
            where ti.taskID = t.id
            and ti.inspectorID =  ".$insID."  and (t.task_status ='completed' ) and   ( convert(datetime, convert(varchar(10), t.completed_date, 102))  =  convert(datetime, convert(varchar(10), '".$date->format("Y-m-d")."', 102))  ) ";
            $completed  =  $this->runQuery($completedQsl, true);

            $unfinishedQsl = "select 
            count(DISTINCT (t.id)) as 'value'
            from tasks t , task_inspectors ti 
            where ti.taskID = t.id
            and ti.inspectorID =  ".$insID."  and (t.task_status ='unfinished' ) and   (convert(datetime, convert(varchar(10), t.started_time, 102))  = convert(datetime, convert(varchar(10), '".$date->format("Y-m-d")."', 102)) ) ";
            $unfinished  =  $this->runQuery($unfinishedQsl, true);

            $totaltask = 0;

            if(isset($completed["value"]) &&  $completed["value"] > 0)
            {
                $totaltask+=  $completed["value"];
            }

            if(isset($unfinished["value"]) &&  $unfinished["value"] > 0)
            {
                $totaltask+=  $unfinished["value"];
            }

            $valueArr = array("value"=>0);
            if($totaltask > 0)
            {
                $valueArr["value"] =  $totaltask;
            }
            $result[] = $valueArr;

        }
        return $result;
        /* $sql = "select
             count(DISTINCT (t.id)) as 'value'
             from tasks t
             left join task_inspectors ti  on ti.taskID  = t.id
             where ti.inspectorID =  ".$insID."  and date(t.started_time)>= '".$start_date."' and date(t.started_time) <= '".$end_date."'  and  t.task_status = 'completed' group by date(t.started_time) desc";*/


    }


    /*
     * IMS-36
     * */
    function getSummaryReport($parameters = array())
    {
        $data = array();

        $data["totalVisits"] =  $this->getTotalVisits($parameters);
        $data["totalViolations"] =  $this->getViolationCount($parameters);
        $data["totalInspectors"] =  $this->getTotalInspectorCount($parameters);


        if(isset($parameters["dstCategoryID"]) && $parameters["dstCategoryID"]!="" && isset($parameters["categoryID"]) && $parameters["categoryID"]== $parameters["dstCategoryID"])
        {
            $data["dstUnmetCount"] =  $this->getViolationCountForDST($parameters);
        }else
        {
            $data["dstUnmetCount"]=0;
        }

        $taskCoutPerCheckList = array();
        $questionListCondition = "";

        if(isset($parameters["group_id"]) && $parameters["group_id"]!="")
        {
            $questionListCondition.= "  and ct.group_id = ".$parameters["group_id"]."";
        }

        if(isset($parameters["categoryID"]) && $parameters["categoryID"]!="")
        {
            $questionListCondition .=  " AND  ql.id= ".$parameters["categoryID"]."";

        }

        $checkListQuery = "select
        ql.*
        from questionnaire_list ql, company_types ct 
        where ql.category_id= ct.id ".$questionListCondition."";



        $categoryCheckList = $this->runQuery($checkListQuery);

        //$categoryCheckList = $this->get_table_colums("questionnaire_list", "*", $questionListCondition);


        foreach ($categoryCheckList as $checkList)
        {
            $parameters["list_id"] = $checkList["id"];
            $checkListTaskCount = $this->getNoOftasksPerCheckListCategory($parameters);

            $taskCoutPerCheckList[$checkList["id"]] =array("id"=>$checkList["id"], "list_title"=>$checkList["list_title"], "taskCount"=>$checkListTaskCount);
        }

        $data["taskPerChecklistCategory"] = $taskCoutPerCheckList;

        $taskPerType = array();

        if(isset($parameters["categoryID"]) && $parameters["categoryID"]!="")
        {
            $tasktypes   = $this->getInspectionTypeByCheckListID($parameters);
        }else{
            $tasktypes = $this->get_table_colums("inspection_types", "*");
        }




        foreach ($tasktypes as $taskType)
        {
            $parameters["type_d"] = $taskType["id"];
            $taskCount =  $this->getTaskCountByTaskType($parameters);
            $taskPerType[$taskType["id"]] =  array("id"=>$taskType["id"], "ins_type_name"=>$taskType["ins_type_name"], "ins_type_name_arb"=>$taskType["ins_type_name_arb"], "taskCount"=>$taskCount);
        }


        $data["taskPertype"] =  $taskPerType;

        return $data;


    }

    function getTotalVisits($parameters = array())
    {

        $subq = "";
        $hosQuery = "";

        if(isset($parameters["hos_id"]) && $parameters["hos_id"]!="")
        {
            $hosQuery = "LEFT JOIN task_inspectors ti ON ti.taskID = t.id 
                        LEFT JOIN inspectors  i ON i.id = ti.inspectorID";
            $subq.= " AND i.hos_id = ".$parameters["hos_id"]."";
        }

        if(isset($parameters["categoryID"]) && $parameters["categoryID"]!="")
        {
            $subq.= " AND t.list_id = ".$parameters["categoryID"]."";
        }

        if(isset($parameters["startDate"]) && isset($parameters["endDate"]) && $parameters["startDate"]!="" && $parameters["endDate"]!="")
        {
            $subq.= " AND (convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["startDate"]."', 102))  AND convert(datetime, convert(varchar(10), t.started_time, 102))  <= convert(datetime, convert(varchar(10), '".$parameters["endDate"]."', 102))  )";
        }

        if(isset($parameters["group_id"]) && $parameters["group_id"]!="")
        {
            $subq.= " AND t.group_id = ".$parameters["group_id"]."";
        }

        $total_visits = 0;
         $sql = "SELECT COUNT(t.id) AS 'total_visits' FROM tasks t  ".$hosQuery."
               WHERE t.inspection_type_id  is not null and (t.task_status = 'completed' OR t.task_status = 'unfinished') ".$subq."";

        $data = $this->runQuery($sql, true);
        if(isset($data["total_visits"]) && $data["total_visits"] > 0)
        {
            $total_visits =    $data["total_visits"];
        }
        return $total_visits;
    }

    function getViolationCount($parameters)
    {
        $total_violation = 0;
        $subq  = "";



        if(isset($parameters["hos_id"]) && $parameters["hos_id"]!="")
        {
            $subq.= " AND i.hos_id = ".$parameters["hos_id"]."";
        }

        if(isset($parameters["categoryID"]) && $parameters["categoryID"]!="")
        {
            $subq.= " AND t.list_id = ".$parameters["categoryID"]."";
        }

        if(isset($parameters["dstCategoryID"]) && $parameters["dstCategoryID"]!="")
        {
            $subq.= " AND t.list_id!= ".$parameters["dstCategoryID"]."";
        }

        if(isset($parameters["group_id"]) && $parameters["group_id"]!="")
        {
            $subq.= " AND t.group_id = ".$parameters["group_id"]."";
        }

        if(isset($parameters["startDate"]) && isset($parameters["endDate"]) && $parameters["startDate"]!="" && $parameters["endDate"]!="")
        {
            $subq.= " AND (convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["startDate"]."', 102))  AND  convert(datetime, convert(varchar(10), t.started_time, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["endDate"]."', 102))  )";
        }


         $sql = "SELECT COUNT(vh.id) AS 'total_violatiions' 
            FROM violation_history vh , tasks t , inspectors i 
            
            WHERE t.id = vh.task_id 
            AND i.id = vh.inspector_id  ".$subq."";


        $data = $this->runQuery($sql, true);

        if(isset($data["total_violatiions"]) && $data["total_violatiions"] > 0)
        {
            $total_violation  = $data["total_violatiions"];
        }

        return $total_violation;
    }

    function getViolationCountForDST($parameters)
    {
        $total_violation = 0;
        $subq  = "";



        if(isset($parameters["hos_id"]) && $parameters["hos_id"]!="")
        {
            $subq.= " AND i.hos_id = ".$parameters["hos_id"]."";
        }

        /*if(isset($parameters["categoryID"]) && $parameters["categoryID"]!="")
        {
            $subq.= " AND t.list_id = ".$parameters["categoryID"]."";
        }*/

        if(isset($parameters["dstCategoryID"]) && $parameters["dstCategoryID"]!="" && isset($parameters["categoryID"]) && $parameters["categoryID"]== $parameters["dstCategoryID"])
        {
            $subq.= " AND t.list_id= ".$parameters["dstCategoryID"]."";
        }

        if(isset($parameters["group_id"]) && $parameters["group_id"]!="")
        {
            $subq.= " AND t.group_id = ".$parameters["group_id"]."";
        }

        if(isset($parameters["startDate"]) && isset($parameters["endDate"]) && $parameters["startDate"]!="" && $parameters["endDate"]!="")
        {
            $subq.= " AND (convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["startDate"]."', 102))  AND  convert(datetime, convert(varchar(10), t.started_time, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["endDate"]."', 102))  )";
        }


         $sql = "SELECT COUNT(vh.id) AS 'total_violatiions' 
            FROM violation_history vh , tasks t , inspectors i 
            
            WHERE t.id = vh.task_id 
            AND i.id = vh.inspector_id  ".$subq."";


        $data = $this->runQuery($sql, true);

        if(isset($data["total_violatiions"]) && $data["total_violatiions"] > 0)
        {
            $total_violation  = $data["total_violatiions"];
        }

        return $total_violation;
    }

    function getTotalInspectorCount($parameters=array())
    {
        $total_inspectors = 0;

        $subq = "";

        if(isset($parameters["hos_id"]) && $parameters["hos_id"]!="")
        {
            $subq.= " AND i.hos_id = ".$parameters["hos_id"]." ";
        }
        if(isset($parameters["categoryID"]) && $parameters["categoryID"]!="")
        {
            $subq.= " AND t.list_id = ".$parameters["categoryID"]."";
        }

        if(isset($parameters["group_id"]) && $parameters["group_id"]!="")
        {
            $subq.= " AND t.group_id = ".$parameters["group_id"]."";
        }

        if(isset($parameters["startDate"]) && isset($parameters["endDate"]) && $parameters["startDate"]!="" && $parameters["endDate"]!="")
        {
            //$subq.= " AND (DATE(t.started_time) >= '".$parameters["startDate"]."' AND DATE(t.started_time) <= '".$parameters["endDate"]."' )";

            $subq.= " AND (convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["startDate"]."', 102))  AND  convert(datetime, convert(varchar(10), t.started_time, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["endDate"]."', 102))  )";

        }

        $sql = " SELECT COUNT(DISTINCT(ti.inspectorID)) AS 'total_inspectors'
        FROM task_inspectors ti, tasks t, inspectors i 
        WHERE ti.taskID = t.id 
        AND i.id = ti.inspectorID
        AND  (t.task_status = 'completed' OR t.task_status = 'unfinished') ".$subq;


        $data = $this->runQuery($sql, true);

        if(isset($data["total_inspectors"]) && $data["total_inspectors"] > 0)
        {
            $total_inspectors  = $data["total_inspectors"];
        }
        return $total_inspectors;
    }

    function getNoOftasksPerCheckListCategory($parameters = array())
    {
        $task_per_list_category = 0;
        $hosQuery = "";

        $subq = "";

        if(isset($parameters["hos_id"]) && $parameters["hos_id"]!="")
        {
            $hosQuery = "LEFT JOIN task_inspectors ti ON ti.taskID = t.id 
             LEFT JOIN inspectors i ON i.id = ti.inspectorID";

            $subq.= " AND i.hos_id = ".$parameters["hos_id"]."";
        }

        if(isset($parameters["group_id"]) && $parameters["group_id"]!="")
        {
            $subq.= "  and t.group_id = ".$parameters["group_id"]."";
        }

        if(isset($parameters["startDate"]) && isset($parameters["endDate"]) && $parameters["startDate"]!="" && $parameters["endDate"]!="")
        {
            // $subq.= " AND (DATE(t.started_time) >= '".$parameters["startDate"]."' AND DATE(t.started_time) <= '".$parameters["endDate"]."' )";
            $subq.= " AND (convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["startDate"]."', 102))  AND  convert(datetime, convert(varchar(10), t.started_time, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["endDate"]."', 102))  )";

        }

        $sql = "SELECT 
        COUNT(t.id) AS 'task_per_list_category'
        FROM tasks t
        LEFT JOIN questionnaire_list ql  ON ql.id  =  t.list_id
        ".$hosQuery."
        WHERE 
         ql.id =  ".$parameters["list_id"]."
        AND  (t.task_status = 'completed' OR t.task_status = 'unfinished') ".$subq."";



        /*  $sql = "SELECT
          COUNT(t.id) AS 'task_per_list_category'
          FROM tasks t, questionnaire_list ql
          WHERE ql.id  =  t.list_id
          AND ql.id =  ".$parameters["list_id"]."
          AND  (t.task_status = 'completed' OR t.task_status = 'unfinished') ".$subq;*/

        $data = $this->runQuery($sql, true);

        if(isset($data["task_per_list_category"]) && $data["task_per_list_category"] > 0)
        {
            $task_per_list_category = $data["task_per_list_category"];
        }

        return $task_per_list_category;
    }

    function getTaskCountByTaskType($parameters = array())
    {


        $task_by_type = 0;
        $subq = "";
        $hosQuery = "";
        $hosCondition="";

        if(isset($parameters["hos_id"]) && $parameters["hos_id"]!="")
        {
            $subq.= " AND i.hos_id = ".$parameters["hos_id"]."";

            $hosQuery = " , task_inspectors ti , inspectors i ";
            $hosCondition = " AND ti.taskID= t.id  AND i.id = ti.inspectorID ";
        }

        if(isset($parameters["group_id"]) && $parameters["group_id"]!="")
        {
            $subq.= "  and t.group_id = ".$parameters["group_id"]."";
        }


        if(isset($parameters["categoryID"]) && $parameters["categoryID"]!="")
        {
            $subq.= " AND t.list_id = ".$parameters["categoryID"]."";
        }

        if(isset($parameters["startDate"]) && isset($parameters["endDate"]) && $parameters["startDate"]!="" && $parameters["endDate"]!="")
        {
            // $subq.= " AND (DATE(t.started_time) >= '".$parameters["startDate"]."' AND DATE(t.started_time) <= '".$parameters["endDate"]."' )";
            $subq.= " AND (convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["startDate"]."', 102))  AND  convert(datetime, convert(varchar(10), t.started_time, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["endDate"]."', 102))  )";
        }

         $sql = "SELECT
        COUNT(t.id) AS 'task_by_type'
        FROM tasks t , inspection_types it ".$hosQuery."
        WHERE it.id = t.inspection_type_id 
       ".$hosCondition."
        AND ( t.task_status = 'completed' OR t.task_status = 'unfinished' )
        AND it.id = ".$parameters["type_d"]." ".$subq."";


        $data = $this->runQuery($sql, true);

        if(isset($data["task_by_type"]) && $data["task_by_type"] > 0)
        {
            $task_by_type = $data["task_by_type"];
        }

        return $task_by_type;

    }

    function getInspectionTypeByCheckListID($parameters= array())
    {
        $sql = "SELECT
          DISTINCT (it.id), it.ins_type_name , it.ins_type_name_arb
            from inspection_types it 
            left join tasks t  on  it.id =  t.inspection_type_id
            where  ( t.task_status = 'completed' OR t.task_status = 'unfinished' ) AND t.list_id =  ".$parameters["categoryID"]." 
            ";

        return $this->runQuery($sql);
    }

    /*
     * IMS-37
     * */

    function getInspectorOffSummary($parameters = array(), $limit=PER_PAGE, $start=0)
    {
        $subq = "";
        $limitq = "";
        if(!isset($parameters["nopagination"]))
        {
            $limitq = " offset ".$start." rows fetch next ".$limit ." rows only";
            //$limitq = " LIMIT ".$start." , ".$limit."";
        }

        if(isset($parameters["inspectorID"]) && $parameters["inspectorID"]!="")
        {
            $subq.= ($subq!="")?" AND id = ".$parameters["inspectorID"]."":" id = ".$parameters["inspectorID"]."";
        }

        if(isset($parameters["hos_id"]) && $parameters["hos_id"]!="")
        {
            $subq.= ($subq!="")?" AND hos_id = ".$parameters["hos_id"]."":" hos_id = ".$parameters["hos_id"]."";
        }


        if(isset($parameters["inactive_from"]) && $parameters["inactive_from"]!="" && isset($parameters["inactive_to"]) && $parameters["inactive_to"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), inactive_sdate, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["inactive_from"]."', 102))  AND convert(datetime, convert(varchar(10), inactive_edate, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["inactive_to"]."', 102))  ":" convert(datetime, convert(varchar(10), inactive_sdate, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["inactive_from"]."', 102))  AND convert(datetime, convert(varchar(10), inactive_edate, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["inactive_to"]."', 102))  " ;
        }

        if($subq!="")
        {
            $subq = " WHERE ".$subq;
        }
        $sql = "select id , first_name , inactive_sdate , inactive_edate , inactive_note
        from inspectors ".$subq."
        order by inactive_sdate DESC ".$limitq."";
        return $this->runQuery($sql);
    }

    function getInspectorOffSummaryCount($parameters = array())
    {

        $returnRecord = 0;
        $subq = "";
        if(isset($parameters["inspectorID"]) && $parameters["inspectorID"]!="")
        {
            $subq.= ($subq!="")?" AND id = ".$parameters["inspectorID"]."":" id = ".$parameters["inspectorID"]."";
        }

        if(isset($parameters["hos_id"]) && $parameters["hos_id"]!="")
        {
            $subq.= ($subq!="")?" AND hos_id = ".$parameters["hos_id"]."":" hos_id = ".$parameters["hos_id"]."";
        }

        if(isset($parameters["inactive_from"]) && $parameters["inactive_from"]!="" && isset($parameters["inactive_to"]) && $parameters["inactive_to"]!="")
        {
            // $subq.= ($subq!="")?" AND date(inactive_sdate) <= '".$parameters["inactive_from"]."' AND date(inactive_edate) >= '".$parameters["inactive_to"]."' ":"  date(inactive_sdate) <= '".$parameters["inactive_from"]."' AND date(inactive_edate) >= '".$parameters["inactive_to"]."' ";
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), inactive_sdate, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["inactive_from"]."', 102))  AND convert(datetime, convert(varchar(10), inactive_edate, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["inactive_to"]."', 102))  ":" convert(datetime, convert(varchar(10), inactive_sdate, 102))  <=  convert(datetime, convert(varchar(10), '".$parameters["inactive_from"]."', 102))  AND convert(datetime, convert(varchar(10), inactive_edate, 102))  >= convert(datetime, convert(varchar(10), '".$parameters["inactive_to"]."', 102))  " ;
        }

        if($subq!="")
        {
            $subq = " WHERE ".$subq;
        }
        $sql = "select count(id) as 'record' from inspectors ".$subq."";
        $data =  $this->runQuery($sql, true);

        if(isset($data["record"]) && $data["record"] > 0)
        {
            $returnRecord = $data["record"];
        }

        return $returnRecord;
    }

    function getUnVisitedEstRecord($parameters = array(), $limit=PER_PAGE, $start=0)
    {

        $innerSubq = "";
        $subq = "";
        $limitq = "";
        if(!isset($parameters["nopagination"]))
        {
            $limitq = " offset ".$start." rows fetch next ".$limit ." rows only";
            // $limitq = " LIMIT ".$start." , ".$limit."";
        }

        if(isset($parameters["activity_code"]) && $parameters["activity_code"]!="")
        {
            $subq.= " AND ac.id =".$parameters["activity_code"]."";
            $acQuery = "left join company_activity_code cac on c.id = cac.company_id
                left join activity_codes ac on ac.id =  cac.activity_id";
        }

        if(isset($parameters["is_closed"]) && $parameters["is_closed"]==0){
            $subq.=" AND c.is_closed=0 ";
        }

        if(isset($parameters["from_date"]) && $parameters["from_date"]!="" && isset($parameters["to_date"]) && $parameters["to_date"]!="")
        {
            $innerSubq.= "AND convert(datetime, convert(varchar(10), tasks.created_datetime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) AND convert(datetime, convert(varchar(10), tasks.created_datetime, 102))  <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))";
        }



           $sql  = "SELECT
            DISTINCT (c.id) , c.company_name , c.company_name_arabic , c.license_info,c.license_issue_date, c.license_expire_date,
            c.landline,c.pro_contact_no, c.address, c.contact_designation,
          STUFF((SELECT ',' + (CONCAT(ac.activity_name,' (', ac.activity_code, ')'))
            FROM activity_codes ac , company_activity_code cac 
            WHERE  ac.id = cac.activity_id  and cac.company_id = c.id
            FOR XML PATH('')),1,1,'') AS 'activity_code'
          
        from companies c 
        left join company_activity_code cac on c.id = cac.company_id
        left join activity_codes ac on ac.id =  cac.activity_id
        where c.id not in (
            SELECT 
                tasks.company_id
                FROM tasks 
                
                LEFT OUTER JOIN task_inspectors 
                ON tasks.id = task_inspectors.taskID
                WHERE task_inspectors.taskID IS NOT NULL AND tasks.company_id is not null   ".$innerSubq.")
            ".$subq."
        order by c.id".$limitq;

        return $this->runQuery($sql);


    }

    function getCompanyACByID($companyID)
    {
        $activityCodes = "";
        $sql = "select STUFF (
            (SELECT 
              ',' + (
                CONCAT(
                  ac.activity_name,
                  '-',
                  ac.activity_code
                )
              ) 
            FROM
              activity_codes ac,
              company_activity_code cac  
            WHERE ac.id = cac.activity_id and cac.company_id= ".$companyID." FOR XML PATH ('')),
            1,
            1,
            ''
          ) AS 'activity_code' ";

        $data = $this->runQuery($sql, true);
        if(isset($data["activity_code"]))
        {
            $activityCodes =$data["activity_code"];
        }

        return $activityCodes;

    }
    function getUnVisitedEstRecordCount($parameters = array())
    {

        $total_unvisited_recod = 0;
        $subq = "";
        $innerSubq = "";
        $acQuery = "";
        if(isset($parameters["activity_code"]) && $parameters["activity_code"]!="")
        {
            $subq.= " AND ac.id =".$parameters["activity_code"]."";
            $acQuery = "left join company_activity_code cac on c.id = cac.company_id
                left join activity_codes ac on ac.id =  cac.activity_id";
        }

        if(isset($parameters["from_date"]) && $parameters["from_date"]!="" && isset($parameters["to_date"]) && $parameters["to_date"]!="")
        {
            $innerSubq.= "AND convert(datetime, convert(varchar(10), tasks.created_datetime, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) AND convert(datetime, convert(varchar(10), tasks.created_datetime, 102))  <= convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102))";
        }

        if(isset($parameters["is_closed"]) && $parameters["is_closed"]==0){
            $subq.=" AND c.is_closed=0 ";
        }

        /* if(isset($parameters["from_date"]) && $parameters["from_date"]!="" && isset($parameters["to_date"]) && $parameters["to_date"]!="")
         {
             $innerSubq.= "AND DATE(tasks.created_datetime) >= '".$parameters["from_date"]."' AND DATE(tasks.created_datetime) <= '".$parameters["to_date"]."'";
         }*/


         $sql = "SELECT
            count(c.id) as 'company_record'  
            from companies c ".$acQuery."
            where c.id not in (SELECT 
                tasks.company_id
                FROM tasks 
                
                LEFT OUTER JOIN task_inspectors 
                ON tasks.id = task_inspectors.taskID
                WHERE task_inspectors.taskID IS NOT NULL AND tasks.company_id is not null ".$innerSubq.") ".$subq."";

        $data = $this->runQuery($sql, true);

        if(isset($data["company_record"]) && $data["company_record"] > 0)
        {
            $total_unvisited_recod =  $data["company_record"];
        }

        return $total_unvisited_recod;
    }

}
?>