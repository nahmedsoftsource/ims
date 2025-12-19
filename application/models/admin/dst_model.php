<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Dst_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }


    function  countFilterTasksForDST($type, $parameters, $start_point='' , $limit = '')
    {


        $actualParameters = $parameters;
        $result = array();
        $insClause = "";
        $queryParm = "";
        $present_flag = false;
        $limitq = "";
        $havingClause = "";
        $subVenueQuery = "";
        $companyClause = " INNER JOIN  companies c ON c.id = t.company_id  left join areas a on a.id = c.area_id";
        $categoryClasue = "";
        $assignedGroupClasue = "";
        $assigned_flag = false;
        $waiting_for_coinspection_flag = false;
        $areaQuery = "";
        $zoneColums = "";
        $classificationQ="";

        $vh_clause = "";
        $sync_with_vms =  1;
        if(isset($parameters["sync_with_vms"]))
            $sync_with_vms = $parameters["sync_with_vms"];

        if($limit!="")
        {
            //$limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
            $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
        }

        if(is_array($parameters) && count($parameters)>0)
        {
            foreach($parameters as $key=>$value)
            {
                if ($key == "classificationCategoryID" && $value != "") {

                    $queryParm.=($queryParm)?" and t.id in (select task_id from results where question_id in (select id from questions where classification_category_id=".$value."))":" t.id in (select task_id from results where question_id in (select id from questions where classification_category_id=".$value."))";
                    $present_flag = true;
                }
                if ($key == "activityCodeID" && $value != "") {

                    $queryParm.=($queryParm)?" and c.id in (select company_id from company_activity_code where company_activity_code.activity_id=".$value.") ":"  c.id in (select company_id from company_activity_code where company_activity_code.activity_id=".$value.") ";
                    $present_flag = true;
                }
                else if ($key == "classification" && $value != "") {
                    //$classificationQ = " left join hotel_classifications hc on hc.establishmentID= c.id";
                    //$queryParm .= ($present_flag) ? " AND i.id = " . $value . "" : "  i.id = " . $value . "";
                    $queryParm .= ($present_flag) ? " AND t.selected_classification='".$value."'" : "  t.selected_classification='".$value."'";
                    $present_flag = true;
                }
                else if ($key == "inspector" && $value != "") {
                    $insClause = " LEFT  OUTER JOIN  task_inspectors ti ON t.id = ti.taskID
                         LEFT JOIN inspectors i ON i.id = ti.inspectorID ";
                    //$queryParm .= ($present_flag) ? " AND i.id = " . $value . "" : "  i.id = " . $value . "";
                    $queryParm .= ($present_flag) ? " AND i.id IN ( " . $value . " ) " : "  i.id IN ( " . $value . ")";
                    $present_flag = true;
                } else if ($key == "company" && $value != "") {
                    $queryParm .= ($present_flag) ? " AND t.company_id = " . $value . "" : "  t.company_id = " . $value . "";

                    $present_flag = true;
                }
                else if ($key == "group_id" && $value != "") {
                    $queryParm .= ($present_flag) ? " AND t.group_id = " . $value . "" : "  t.group_id = " . $value . "";

                    $present_flag = true;
                } else if ($key == "category" && $value != "") {
                    $queryParm .= ($present_flag) ? " AND ql.category_id = " . $value . "" : "  ql.category_id = " . $value . "";

                    $categoryClasue = "  
                        inner JOIN questionnaire_list ql  ON ql.id = t.list_id  
                        inner JOIN  company_types ct  ON ct.id = ql.category_id";

                    $present_flag = true;
                } else if ($key == "task_assignment" && $value != "" && $value == "unassigned") {
                    $queryParm .= ($present_flag) ? " AND ti.taskID is null AND t.task_status = 'notstarted' AND t.is_pool_task=0 " : "  ti.taskID is null AND t.task_status = 'notstarted'  AND t.is_pool_task=0 ";
                    $insClause = " LEFT  OUTER JOIN  task_inspectors ti ON t.id = ti.taskID
                         LEFT JOIN inspectors i ON i.id = ti.inspectorID ";

                    $present_flag = true;
                }else if ($key == "task_assignment" && $value != "" && $value == "assigned") {

                    if($type=="completed"){
                        $queryParm .= ($present_flag) ? " AND ti.taskID is not null  AND t.is_pool_task=0 " : "  ti.taskID is not null AND t.is_pool_task=0  ";

                    }else{
                        $queryParm .= ($present_flag) ? " AND ti.taskID is not null   " : "  ti.taskID is not null  ";

                    }
                    $insClause = " LEFT  OUTER JOIN  task_inspectors ti ON t.id = ti.taskID
                         LEFT JOIN inspectors i ON i.id = ti.inspectorID ";
                    $assigned_flag = true;

                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "pool") {
                    if($type=="completed"){
                        $queryParm .= ($present_flag) ? " AND t.is_pool_task=1 " : "  t.is_pool_task=1";

                    }else{
                        $queryParm .= ($present_flag) ? "  AND t.is_pool_task=1 " : "  t.is_pool_task=1";

                    }
                    $present_flag = true;
                } else if ($key == "task_type" && $value != "" && $value == "area_task") {
                    $areaQuery = " INNER JOIN area_tasks ats on ats.taskID = t.id ";
                    // $present_flag = true;
                } else if ($key == "task_type" && $value != "" && $value == "zone_task") {
                    $areaQuery = "  inner join zone_tasks zt on zt.taskID = t.id 
                      inner join zone_assignment za on za.id = zt.zoneID
                      inner join zones z on z.id = za.zone_id ";

                    // $present_flag = true;
                }
                else if ($key == "area_id" && $value != "" ) {
                    //$areaQuery = " INNER JOIN area_tasks ats on ats.taskID = t.id ";
                    $queryParm .= ($present_flag) ? "  AND a.id = ".$value." " : " a.id = ".$value." " ;
                    $present_flag = true;
                }
                else if ($key == "zone_id" && $value != "" ) {
                    //$areaQuery = " INNER JOIN area_tasks ats on ats.taskID = t.id ";
                    $queryParm .= ($present_flag) ? "  AND z.id = ".$value." " : " z.id = ".$value." " ;
                    $present_flag = true;
                }
                else if ($key == "zoneAssignmentID" && $value != "" ) {
                    //$areaQuery = " INNER JOIN area_tasks ats on ats.taskID = t.id ";
                    $queryParm .= ($present_flag) ? "  AND za.id = ".$value." " : " za.id = ".$value." " ;
                    $present_flag = true;
                }else if ($key == "reference_no" && $value != "" ) {
                    $queryParm .= ($present_flag) ? " AND t.id  like '%".$value."%' " :" t.id  like '%".$value."%' " ;
                    $present_flag = true;
                } else if ($key == "task_status" && $value != "" && $value == "waiting_for_audit") {
                    $queryParm .= ($present_flag) ? " AND t.waiting_for_audit = 1 AND t.task_status = 'notstarted' " : "  t.waiting_for_audit = 1 AND t.task_status = 'notstarted'";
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


                    $present_flag = true;
                } else if ($key == "task_status" && $value == "" && $type == "general") {

                    $queryParm .= ($present_flag) ? " AND (t.task_status != 'completed' AND t.task_status != 'unfinished' )" : "  ( t.task_status != 'completed' AND t.task_status != 'unfinished')";

                    //$queryParm .= ($present_flag) ? " AND (t.task_status != 'completed' AND t.task_status != 'unfinished') " : "  (t.task_status != 'completed' AND t.task_status != 'unfinished')";
                    $present_flag = true;
                } else if ($key == "task_status" && $value == "" && $type == "completed") {

                    if($type=="completed" && isset($actualParameters["complete_result"]) && $actualParameters["complete_result"]=="unfinished")
                    {
                        $queryParm .= ($present_flag) ? " AND t.task_status = 'unfinished'" : "  t.task_status = 'unfinished'";
                    }
                    else if($type=="completed" && isset($actualParameters["complete_result"]) && $actualParameters["complete_result"]!="" && $actualParameters["complete_result"]!="unfinished")
                    {
                        $queryParm .= ($present_flag) ? " AND t.task_status = 'completed'" : "  t.task_status = 'completed'";
                    }else{
                        $queryParm .= ($present_flag) ? " AND ( t.task_status = 'completed' OR t.task_status = 'unfinished' ) " : "  ( t.task_status = 'completed' OR t.task_status = 'unfinished')";

                    }

                    $present_flag = true;

                } else if ($key == "license_no" && $value != "") {
                    //$licsneClause = $this->getLicenseIDsByNo($value);
                    /*if($licsneClause!=""){
                        $queryParm .= ($present_flag) ? "  AND ".$licsneClause: $licsneClause;
                    }*/
                    $queryParm .= ($present_flag) ? " AND c.license_info like '%" . $value . "%' " : "  c.license_info like '%" . $value . "%'";
                    $companyClause = " INNER JOIN  companies c ON c.id = t.company_id ";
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
                        /*  if($type == "general"){

                              $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102)) )" : "  ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102)) )";

                          }else if($type == "completed"){
                              $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102)) and  convert(datetime, convert(varchar(10), t.started_time, 102)) <= convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102))  )" :"  ( convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102)) and  convert(datetime, convert(varchar(10), t.started_time, 102)) <= convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102))  )";
                          }
                         */
                        $start_date_range = explode(" ", $dateRange[0]);
                        $end_date_range = explode(" ", $dateRange[1]);
                        if($type == "general"){

                            if(isset($start_date_range[0]) && isset($start_date_range[1]) && isset($end_date_range[0]) && isset($end_date_range[1])){
                                $due_start_date = $start_date_range[0]." ".$start_date_range[1].":00";
                                $due_end_date = $end_date_range[0]." ".$end_date_range[1].":59";
                                $queryParm .= ($present_flag) ? " AND ( t.due_date >=  '".$due_start_date."'  and  t.due_date <=   '".$due_end_date."' )" : "  ( t.due_date >=  '".$due_start_date."'  and  t.due_date <=   '".$due_end_date."' )";
                            }else{
                                $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$start_date_range[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$end_date_range[0]."', 102)) )" : "  ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$start_date_range[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$end_date_range[0]."', 102)) )";

                            }

                        }else if($type == "completed"){

                            if(isset($start_date_range[0]) && isset($start_date_range[1]) && isset($end_date_range[0]) && isset($end_date_range[1])){
                                $started_start_date = $start_date_range[0]." ".$start_date_range[1].":00";
                                $started_end_date = $end_date_range[0]." ".$end_date_range[1].":59";
                                $queryParm .= ($present_flag) ? " AND  ( ( t.completed_date >=  '".$started_start_date."'  and  t.completed_date <=   '".$started_end_date."' ) )" : "   ( ( t.completed_date >=  '".$started_start_date."'  and  t.completed_date <=   '".$started_end_date."' ))";
                            }else{
                                $queryParm .= ($present_flag) ? " AND ( ( convert(datetime, convert(varchar(10), t.completed_date, 102)) >=  convert(datetime, convert(varchar(10), '".$start_date_range[0]."', 102))  and  convert(datetime, convert(varchar(10), t.completed_date, 102))  <=  convert(datetime, convert(varchar(10), '".$end_date_range[0]."', 102)) ))" :"   (  ( convert(datetime, convert(varchar(10), t.completed_date, 102)) >=  convert(datetime, convert(varchar(10), '".$start_date_range[0]."', 102))  and  convert(datetime, convert(varchar(10), t.completed_date, 102))  <=  convert(datetime, convert(varchar(10), '".$end_date_range[0]."', 102)) ))";
                            }
                        }


                        $present_flag = true;

                    }


                }else if($key =="include_epermit" && $value ==1)
                {
                    $queryParm .= ($present_flag) ? " AND t.permit_ID IS NOT NULL" : "   t.permit_ID IS NOT NULL";
                    $present_flag = true;

                }
                else if($key =="is_subvenue_task" && $value ==1)
                {
                    $queryParm .= ($present_flag) ? " AND t.is_subvenue_task=1" : "   t.is_subvenue_task=1";
                    $present_flag = true;

                }
                else if($key =="only_license_tasks" && $value ==1)
                {
                    $queryParm .= ($present_flag) ? " AND (  t.permit_ID is NULL AND  t.is_subvenue_task is NULL OR  t.is_subvenue_task =  0 ) " : "   (  t.permit_ID is NULL AND  t.is_subvenue_task is NULL OR  t.is_subvenue_task =  0) ";
                    $present_flag = true;

                }
                else if($key =="subvenueID" && $value!="")
                {
                    $subVenueQuery  = " inner join subvenues_tasks svt on svt.taskID =  t.id  ";

                    $queryParm .= ($present_flag) ? " AND  svt.subVenueID = ".$value." " : "   svt.subVenueID = ".$value." ";
                    $present_flag = true;

                }

            }

            if($assigned_flag || $waiting_for_coinspection_flag){
                $assignedGroupClasue = " DISTINCT(t.id) as 'taskID' , ";
            }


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

        if($sync_with_vms==0){
            $queryParm.= " AND c.sync_with_vms = ".$sync_with_vms;
            $companyClause = " INNER JOIN  companies c ON c.id = t.company_id ";

        }



        if(isset($parameters["role"]) && isset($parameters["admin_id"]) && $parameters["role"] =="hos")
        {
            $queryParm.=" AND i.hos_id = ".$parameters["admin_id"]."";
            $insClause = " LEFT  OUTER JOIN  task_inspectors ti ON t.id = ti.taskID
                         LEFT JOIN inspectors i ON i.id = ti.inspectorID ";
        }

        $sql = "SELECT
                  count(DISTINCT(t.id)) as 'record'
                FROM
                  tasks t
                ".$companyClause.$classificationQ.$subVenueQuery.$categoryClasue.$areaQuery.$insClause.$vh_clause.$queryParm.$havingClause." ".$limitq;




        $data = $this->runQuery($sql, true);
        return $data["record"];


    }

    function  filterTasksForDST($type, $parameters, $start_point='' , $limit = '')
    {

        $actualParameters = $parameters;
        $result = array();
        $queryParm = "";
        $present_flag = false;
        $limitq = "";
        $havingClause = "";
        $subVenueQuery = "";
        $vh_clause = "";
        $insClause = "";
        $assignedGroupClasue = "";
        $assigned_flag = false;
        $waiting_for_coinspection_flag = false;
        $sync_with_vms =  1;
        $orderBy = " order by t.id desc ";
        $areaQuery = "";
        $zoneColums = "";
        $classificationQ="";
        $dstChecklistQ="";

        if(isset($parameters["sync_with_vms"]))
            $sync_with_vms = $parameters["sync_with_vms"];

        if($limit!="")
        {
            // $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
            $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
        }

        if(is_array($parameters) && count($parameters)>0)
        {
            foreach($parameters as $key=>$value)
            {

                if ($key == "classificationCategoryID" && $value != "") {

                    $queryParm.=($queryParm)?" and t.id in (select task_id from results where question_id in (select id from questions where classification_category_id=".$value."))":" t.id in (select task_id from results where question_id in (select id from questions where classification_category_id=".$value."))";
                    $present_flag = true;
                }
                else if ($key == "classification" && $value != "") {
                  //  $classificationQ = " left join hotel_classifications hc on hc.establishmentID= c.id";
                    //$queryParm .= ($present_flag) ? " AND i.id = " . $value . "" : "  i.id = " . $value . "";
                    $queryParm .= ($present_flag) ? " AND t.selected_classification='".$value."'" : "  t.selected_classification='".$value."'";
                    $present_flag = true;
                }
                if ($key == "activityCodeID" && $value != "") {

                    $queryParm.=($queryParm)?" and c.id in (select company_id from company_activity_code where company_activity_code.activity_id=".$value.") ":"  c.id in (select company_id from company_activity_code where company_activity_code.activity_id=".$value.") ";
                    $present_flag = true;
                }
                else if ($key == "inspector" && $value != "") {
                    $insClause = " LEFT  OUTER JOIN  task_inspectors ti ON t.id = ti.taskID
                         LEFT JOIN inspectors i ON i.id = ti.inspectorID ";
                    //$queryParm .= ($present_flag) ? " AND i.id = " . $value . "" : "  i.id = " . $value . "";
                    $queryParm .= ($present_flag) ? " AND i.id IN ( " . $value . " ) " : "  i.id IN ( " . $value . ")";
                    $present_flag = true;
                } else if ($key == "company" && $value != "") {
                    $queryParm .= ($present_flag) ? " AND t.company_id = " . $value . "" : "  t.company_id = " . $value . "";
                    $present_flag = true;
                }else if ($key == "group_id" && $value != "") {
                    $queryParm .= ($present_flag) ? " AND t.group_id = " . $value . "" : "  t.group_id = " . $value . "";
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
                else if ($key == "task_type" && $value != "" && $value == "pool") {
                    if($type=="completed"){
                        $queryParm .= ($present_flag) ? " AND t.is_pool_task=1 " : "    t.is_pool_task=1";

                    }else{
                        $queryParm .= ($present_flag) ? "  AND t.is_pool_task=1 " : "    t.is_pool_task=1";

                    }
                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "area_task") {
                    $areaQuery = " INNER JOIN area_tasks ats on ats.taskID = t.id ";
                    // $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "zone_task") {
                    $areaQuery = "  inner join zone_tasks zt on zt.taskID = t.id 
                      inner join zone_assignment za on za.id = zt.zoneID
                      inner join zones z on z.id = za.zone_id ";
                    $zoneColums = "  , z.zone_name ";
                    // $present_flag = true;
                } else if ($key == "area_id" && $value != "" ) {
                    //$areaQuery = " INNER JOIN area_tasks ats on ats.taskID = t.id ";
                    $queryParm .= ($present_flag) ? "  AND a.id = ".$value." " : " a.id = ".$value." " ;
                    $present_flag = true;
                } else if ($key == "zone_id" && $value != "" ) {
                    //$areaQuery = " INNER JOIN area_tasks ats on ats.taskID = t.id ";
                    $queryParm .= ($present_flag) ? "  AND z.id = ".$value." " : " z.id = ".$value." " ;
                    $present_flag = true;
                }
                else if ($key == "zoneAssignmentID" && $value != "" ) {
                    //$areaQuery = " INNER JOIN area_tasks ats on ats.taskID = t.id ";
                    $queryParm .= ($present_flag) ? "  AND za.id = ".$value." " : " za.id = ".$value." " ;
                    $present_flag = true;
                }else if ($key == "reference_no" && $value != "" ) {
                    $queryParm .= ($present_flag) ? " AND t.id  like N'%".$value."%' " :" t.id  like N'%".$value."%' " ;
                    $present_flag = true;
                } else if ($key == "task_status" && $value != "" && $value == "waiting_for_audit") {
                    $queryParm .= ($present_flag) ? " AND t.waiting_for_audit = 1  AND t.task_status = 'notstarted' " : "  t.waiting_for_audit = 1 AND t.task_status = 'notstarted'";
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
                        $start_date_range = explode(" ", $dateRange[0]);
                        $end_date_range = explode(" ", $dateRange[1]);
                        if($type == "general"){

                            if(isset($start_date_range[0]) && isset($start_date_range[1]) && isset($end_date_range[0]) && isset($end_date_range[1])){
                                $due_start_date = $start_date_range[0]." ".$start_date_range[1].":00";
                                $due_end_date = $end_date_range[0]." ".$end_date_range[1].":59";
                                $queryParm .= ($present_flag) ? " AND ( t.due_date >=  '".$due_start_date."'  and  t.due_date <=   '".$due_end_date."' )" : "  ( t.due_date >=  '".$due_start_date."'  and  t.due_date <=   '".$due_end_date."' )";
                            }else{
                                $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$start_date_range[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$end_date_range[0]."', 102)) )" : "  ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$start_date_range[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$end_date_range[0]."', 102)) )";

                            }

                        }else if($type == "completed"){

                            if(isset($start_date_range[0]) && isset($start_date_range[1]) && isset($end_date_range[0]) && isset($end_date_range[1])){
                                $started_start_date = $start_date_range[0]." ".$start_date_range[1].":00";
                                $started_end_date = $end_date_range[0]." ".$end_date_range[1].":59";
                                $queryParm .= ($present_flag) ? " AND  ( ( t.completed_date >=  '".$started_start_date."'  and  t.completed_date <=   '".$started_end_date."' ) )" : "   ( ( t.completed_date >=  '".$started_start_date."'  and  t.completed_date <=   '".$started_end_date."' ))";
                            }else{
                                $queryParm .= ($present_flag) ? " AND ( ( convert(datetime, convert(varchar(10), t.completed_date, 102)) >=  convert(datetime, convert(varchar(10), '".$start_date_range[0]."', 102))  and  convert(datetime, convert(varchar(10), t.completed_date, 102))  <=  convert(datetime, convert(varchar(10), '".$end_date_range[0]."', 102)) ))" :"   (  ( convert(datetime, convert(varchar(10), t.completed_date, 102)) >=  convert(datetime, convert(varchar(10), '".$start_date_range[0]."', 102))  and  convert(datetime, convert(varchar(10), t.completed_date, 102))  <=  convert(datetime, convert(varchar(10), '".$end_date_range[0]."', 102)) ))";
                            }
                        }
                        $present_flag = true;

                    }



                }else if($key =="include_epermit" && $value ==1)
                {
                    $queryParm .= ($present_flag) ? " AND t.permit_ID IS NOT NULL" : "   t.permit_ID IS NOT NULL";
                    $present_flag = true;

                }
                else if($key =="is_subvenue_task" && $value ==1)
                {
                    $queryParm .= ($present_flag) ? " AND t.is_subvenue_task=1" : "   t.is_subvenue_task=1";
                    $present_flag = true;

                }
                else if($key =="only_license_tasks" && $value ==1)
                {
                    $queryParm .= ($present_flag) ? " AND (  t.permit_ID is NULL AND  t.is_subvenue_task is NULL OR  t.is_subvenue_task =  0 ) " : "   (  t.permit_ID is NULL AND  t.is_subvenue_task is NULL OR  t.is_subvenue_task =  0 ) ";
                    $present_flag = true;

                }
                else if($key =="subvenueID" && $value!="")
                {
                    $subVenueQuery  = " inner join subvenues_tasks svt on svt.taskID =  t.id  ";

                    $queryParm .= ($present_flag) ? " AND  svt.subVenueID = ".$value." " : "   svt.subVenueID = ".$value." ";
                    $present_flag = true;

                }

            }

            if($assigned_flag || $waiting_for_coinspection_flag){
                //$assignedGroupClasue = " DISTINCT(t.id) as 'taskID' , ";
            }
        }



        if($type == "completed"){
            $orderBy = " order by t.completed_date desc ";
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
          t.is_subvenue_task,
          t.selected_classification,
          ql.list_title,
          c.company_name,
          c.license_info,
          c.company_name_arabic,
          c.pro_name,
          c.pro_email,
          c.pro_contact_no,
          c.address,
         ct.type_name,
         ct.id AS 'category_id',
         ct.is_dst_category,
         a.id as 'area_id',
         a.area_name, 
         a.area_name_arabic ,
         ( select STUFF((SELECT  ',' + (hotel_classifications.classification)
            FROM hotel_classifications  
            WHERE hotel_classifications.establishmentID= c.id
            FOR XML PATH('')),1,1,'') ) AS 'classification',
            
         ( select STUFF((SELECT  ',' + (concat( convert(varchar, inspectors.id), ':',inspectors.first_name, ':', convert(varchar, inspectors.employee_id) ))
                        FROM  task_inspectors , inspectors 
                        WHERE task_inspectors.inspectorID= inspectors.id and task_inspectors.taskID= t.id
                        FOR XML PATH('')),1,1,'') ) AS 'inspectors',


(CASE WHEN (t.permit_ID > 0 ) THEN (
select '[' + STUFF((
        select 
           
            ',{\"permitID\":\"' + cast(permitID as nvarchar(max))  + '\"'
            + ',\"reportID\":' + cast(reportID as nvarchar(max))
			+ ',\"subVenue\":\"' + cast(subVenue as nvarchar(max))  + '\"'
            +'}'

        from e_permits where e_permits.id=  t.permit_ID
        for xml path(''), type
    ).value('.', 'nvarchar(max)'), 1, 1, '') + ']') END) AS 'permit_details',

(CASE WHEN (a.id > 0 ) THEN (
select '[' + STUFF((
        select 
           
            ',{\"id\":\"' + cast(id as nvarchar(max))  + '\"'
           
            +'}'

        from area_tasks where area_tasks.taskID=  t.id
        for xml path(''), type
    ).value('.', 'nvarchar(max)'), 1, 1, '') + ']'

				
			   
			  

) END) AS 'is_area_task',
(CASE WHEN (t.is_subvenue_task  > 0 ) THEN (
select '[' + STUFF((
        select 
           
            ',{\"subVenue\":\"' + cast(subvenues.subVenue as nvarchar(max))  + '\"'
           
            +'}'

        from subvenues_tasks   , subvenues
		where subvenues_tasks.taskID= t.id and subvenues_tasks.subVenueID= subvenues.id
        for xml path(''), type
    ).value('.', 'nvarchar(max)'), 1, 1, '') + ']'
) END) AS 'subVenueName',

(CASE WHEN (t.task_status='completed' ) THEN (
select '[' + STUFF((
        select 
            ',{\"id\":\"' + cast( vh.id as nvarchar(max))  + '\"'
            +'}'

        from violation_history vh, results r where vh.result_id = r.id AND vh.task_id =t.id
        for xml path(''), type
    ).value('.', 'nvarchar(max)'), 1, 1, '') + ']') END) AS 'violations'
         ".$zoneColums."
        
        FROM
          tasks t
        inner JOIN
          companies c
        ON
          c.id = t.company_id
          left join areas a on a.id = c.area_id 
        
          
        inner JOIN
          questionnaire_list ql
        ON
          ql.id = t.list_id
       
        inner JOIN
          company_types ct
        ON
          ct.id = ql.category_id".$classificationQ.$subVenueQuery.$insClause.$areaQuery.$vh_clause.$queryParm.$orderBy.$limitq."";






        if(isset($parameters["nopagination"]) && $parameters["nopagination"]=="yes")
        {
            $data=  $this->runQuery($sql);

			

            if ($type == "completed" || $type == "general") {
                if (is_array($data) && count($data) > 0) {
                    foreach ($data as $value) {


                        if(isset($value['permit_ID']) && $value['permit_ID']!="")
                        {
                            $value['permit_details'] = $this->get_table_colums("e_permits", " permitID, reportID , subVenue", " WHERE id = ".$value['permit_ID']."", true);
                        }

                        if(isset($value['area_id']) && $value['area_id']!="")
                        {
							
                            $value['is_area_task'] = $this->checkIfTaskIsAreaTask($value["area_id"], $value["id"]);
                        }

                        if(isset($value['is_subvenue_task']) && $value['is_subvenue_task']!="" && $value['is_subvenue_task']==1)
                        {
                            $value['subVenueName'] = $this->getTaskSubvVenueName($value["id"]);
                        }

                        $value["inspectors"] = $this->getTaskInspectorsForDST($value["id"]);



                        if (isset($parameters['complete_result'])  &&  $parameters['complete_result'] == "warning") {
                            $value['violations'] = "";
                            $value['warnings'] = "";//$this->get_warnings_on_completed_tasks($value['id']);
                        } else if (isset($parameters['complete_result']) && $parameters['complete_result'] == "violation") {

                            $value['violations'] = $this->get_violation_on_task_for_dst($value['id']);

                            $value['warnings'] = array();

                        } else {

                            $value['violations'] = $this->get_violation_on_task_for_dst($value['id']);

                            $value['warnings'] = array();// $this->get_warnings_on_completed_tasks($value['id']);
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


        }else{
            return   $this->runQuery($sql);
        }

    }

	 function checkIfTaskIsAreaTask($areaID, $taskID){
        $sql = "select id from area_tasks where taskID = ".$taskID." and areaID = ".$areaID."";
        $data = $this->runQuery($sql, true);

        return (isset($data["id"]) && $data["id"] > 0)?"yes":"no";
    }

	
    function getTaskResultDetailsForDST($task_id)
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
                  c.contact_designation,
                  c.contact_provided_by,
                  c.contact_provider_name,
                  c.extra_email,
                  hc.classification,
                  t.externalNotes,
                  ct.type_name,
                  ct.id AS 'category_id',
                  ct.is_dst_category,
                  it.ins_type_name,
                  it.ins_type_name_arb,
                  t.incidentID,
                  inc.notes
                
                FROM
                  tasks t
                LEFT JOIN
                  questionnaire_list ql
                ON
                  ql.id = t.list_id
                LEFT JOIN
                  companies c
                ON
                  c.id = t.company_id
                LEFT JOIN hotel_classifications hc ON hc.establishmentID= c.id  
                LEFT JOIN
                  company_types ct
                ON
                  ct.id = ql.category_id
                 
                
                left join inspection_types it  on it.id = t.inspection_type_id
                left join incidents inc on inc.id = t.incidentID
                WHERE
                  t.id = ".$task_id."";

        $data = $this->runQuery($sql, true);

        if(is_array($data) && count($data)>0)
        {
            if($data["task_status"] == "completed" || $data["waiting_for_audit"] == 1)
            {

                if($data['company_name'] =="")
                {
                    $driverData = $this->getDriverNameByTaskIDForDST($data["id"]);
                    if(is_array($driverData) && isset($driverData["fullName"]))
                    {
                        $data["driverName"] =  $driverData["fullName"];
                        $data["driverID"] =  $driverData["id"];
                    }
                    //$value['permit_details'] = $this->get_table_colums("e_permits", " permitID, reportID , subVenue", " WHERE id = ".$value['permit_ID']."", true);
                }



                $data['inspector_notes'] = $this->getTaskInspectorNotesForDST($data['id']);

                if($data["is_pool_task"] == 1){
                    $grabRecord = $this->get_table_colums('task_inspectors', 'grab_time, book_datetime', " WHERE  taskID = ".$task_id."", true);
                    if(isset($grabRecord["grab_time"]) && $grabRecord["grab_time"] > 0)
                    {
                        $data["grab_time"] =  $grabRecord["grab_time"];
                        $data["booked_datetime"] =  $grabRecord["book_datetime"];
                    }
                }

            }



            if($data["incidentID"] && $data["incidentID"]!=""){
                $data["incident_media"] =  $this->getIncidentMediaByIDForDST($data["incidentID"]);
            }
            $data['inspectors'] = $this->getTaskInspectorsForDST($data['id']);
            $data['violations'] = $this->get_violation_on_task_for_dst($data['id']);
            $data['warnings'] = array();
            return $data;

        }
        else
        {
            return false;
        }

    }

    function get_violation_on_task_for_dst($task_id)
    {
         $sql = "SELECT 
            vh.violationAmount, q.question_desc,q.question_desc_en,  ccl.name,ccl.name_arabic
            FROM violation_history vh, results r, questions q , classification_categories ccl 
            WHERE q.id= vh.question_id
            AND vh.result_id = r.id
            and ccl.id= q.classification_category_id
            AND vh.task_id=".$task_id."";


        return $this->runQuery($sql);
    }
    function getTaskInspectorsForDST($taskID)
    {

        $sql = "SELECT  i.id , i.first_name as 'name'  FROM task_inspectors  ti
        left join tasks t on t.id =  ti.taskID
        left join inspectors i on i.id =  ti.inspectorID
        where ti.taskID = ".$taskID."";

        return $this->runQuery($sql);
    }


    function getDriverNameByTaskIDForDST($taskID)
    {

        $sql = "SELECT
            fd.id, fd.fullName
            FROM freelance_drivers fd, freelance_driver_tasks fdt
            WHERE fd.id =  fdt.driverID
            AND fdt.taskID = ".$taskID."";

        return $this->runQuery($sql, true);

    }

    function getTaskInspectorNotesForDST($taskID)
    {
        $sql = "SELECT  i.id, i.first_name as 'name', ins_notes.taskNotes , ins_notes.startDateTime , ins_notes.completedDateTime, ins_notes.taskDuration, ins_notes.onWayDuration, tm.media_path as 'ins_signiture' FROM inspection_notes ins_notes
              left join inspectors i on i.id = ins_notes.inspectorID left join tasks t on t.id = ins_notes.taskID
              left join tourism_media tm on tm.id = ins_notes.inspectorSigniture where t.id = ".$taskID."";

        return $this->runQuery($sql);
    }

    function getIncidentMediaByIDForDST($id)
    {
        $sql = "SELECT
            tm.id, tm.media_path, tm.media_type
            FROM incident_media im, tourism_media tm
            WHERE tm.id = im.mediaID
            AND im.incidentID =  ".$id."";

        return $this->runQuery($sql);
    }

    function  getDSTSummaryReport($parameters = array())
    {

        $result = array();
        $MetData= array();
        $UnmetData= array();
        $classifications = $this->runQuery("select DISTINCT  classification from hotel_classifications order by classification asc  ");

        $subq = "";
        $metFlag=true;
        $unmetFlag= true;

        $metCondition = "  and t.task_status ='completed'  and t.id  not in (select violation_history.task_id  from  violation_history) ";
        $unmetCondition = "  and t.task_status ='completed' and t.id  in (select violation_history.task_id  from  violation_history) ";

        if(isset($parameters["classification"]) && $parameters["classification"]!="")
        {
            $subq.= "AND t.selected_classification='".$parameters["classification"]."'";
        }

        if(isset($parameters["activityCodeID"]) && $parameters["activityCodeID"]!="")
        {
            $subq.=" and c.id in (select company_id from company_activity_code where company_activity_code.activity_id=".$parameters["activityCodeID"].") ";
        }

        if (isset($parameters["classificationCategoryID"]) && $parameters["classificationCategoryID"]!="") {

            $subq.= " and t.id in (select task_id from results where question_id in (select id from questions where classification_category_id=".$parameters["classificationCategoryID"]."))";
        }

        if(isset($parameters["companyID"]) && $parameters["companyID"]!="")
        {
            $subq.=" AND c.id='".$parameters["companyID"]."'";
        }

        if(isset($parameters["license_no"]) && $parameters["license_no"]!="")
        {
            $subq.=" AND c.license_info='".$parameters["license_no"]."'";
        }

        if(isset($parameters["start_date"]) && $parameters["start_date"]!="" && isset($parameters["end_date"]) && $parameters["end_date"]!="")
        {
            $subq.=" AND  ( t.completed_date >='".$parameters["start_date"]."' AND t.completed_date <=  '".$parameters["end_date"]."' )";
        }

        if(isset($parameters["reference_no"]) && $parameters["reference_no"]!="")
        {
            $subq.=" AND t.id='".$parameters["reference_no"]."'";
        }

        if(isset($parameters["inspector"]) && is_array($parameters["inspector"]) && count($parameters["inspector"]) > 0)
        {
            $InspectorIDs = implode(",", $parameters["inspector"]);
            $subq.=" and ti.inspectorID in (".$InspectorIDs.")";
        }

        if(isset($parameters["complete_result"]) && $parameters["complete_result"]!="")
        {
            if($parameters["complete_result"]=="unfinished")
            {
                $subq.=" AND t.task_status='unfinished'";
                $metCondition="";
                $unmetFlag= false;
            }else if($parameters["complete_result"]=="violation")
            {
                $metFlag= false;
               // $subq.=" AND t.id   in (select violation_history.task_id  from  violation_history)";
            }
            else if($parameters["complete_result"]=="successfull")
            {
               $unmetFlag= false;
                // $subq.=" AND t.id not in (select violation_history.task_id  from  violation_history)";
            }

        }

        if($unmetFlag){
              $sql1 = "select
         count(DISTINCT t.id) 'TotalTasks', t.selected_classification 'classification'
        from  tasks t , companies c ,task_inspectors ti 
        where t.company_id= c.id
        and t.id= ti.taskID
        and t.selected_classification is not null 
        and t.list_id= ".$parameters["ListID"]." 
        ".$unmetCondition.$subq."
        group  by  t.selected_classification";

            $UnmetData = $this->runQuery($sql1);
        }





        if($metFlag)
        {
            $sql2 = "select
       count(c.id) 'TotalTasks', t.selected_classification 'classification'
        from  tasks t , companies c  ,task_inspectors ti 
        where t.company_id= c.id
        and t.id= ti.taskID
        and t.selected_classification is not null 
        and t.list_id= ".$parameters["ListID"]." 
         ".$metCondition.$subq."
        group  by  t.selected_classification";
            $MetData = $this->runQuery($sql2);
        }


        if(isset($classifications) && is_array($classifications) && count($classifications) > 0)
        {
            foreach ($classifications as $classification)
            {
                $EstClassification = $classification["classification"];
                $Met= $this->getClassificationCountIfExists($EstClassification,$MetData );
                $Unmet= $this->getClassificationCountIfExists($EstClassification,$UnmetData );

                if($Met > 0 || $Unmet > 0)
                {
                    $tempArray = array("met"=>$Met, "unmet"=>$Unmet, "classification"=>$EstClassification);
                    $result[] = $tempArray;
                }


            }
        }



        return $result;

    }

    function getClassificationCountIfExists($EstClassification,$Data )
    {
        $TotalCount = 0;

        if(isset($Data) && is_array($Data) && count($Data) > 0)
        {
            foreach ($Data as $value)
            {
               if(trim(strtolower($EstClassification)) == trim(strtolower($value["classification"])))
               {
                   $TotalCount= $value["TotalTasks"];
                   break;
               }
            }
        }

        return $TotalCount;
    }


    function  getDSTSummaryReportForPie($parameters = array())
    {
        $subq = "";

        if(isset($parameters["classification"]) && $parameters["classification"]!="")
        {
            $subq.= "AND t.selected_classification='".$parameters["classification"]."'";
        }

        if(isset($parameters["companyID"]) && $parameters["companyID"]!="")
        {
            $subq.=" AND c.id='".$parameters["companyID"]."'";
        }

        if(isset($parameters["activityCodeID"]) && $parameters["activityCodeID"]!="")
        {
            $subq.=" and c.id in (select company_id from company_activity_code where company_activity_code.activity_id=".$parameters["activityCodeID"].") ";
        }

        if(isset($parameters["license_no"]) && $parameters["license_no"]!="")
        {
            $subq.=" AND c.license_info='".$parameters["license_no"]."'";
        }

        if(isset($parameters["start_date"]) && $parameters["start_date"]!="" && isset($parameters["end_date"]) && $parameters["end_date"]!="")
        {
            $subq.=" AND  ( t.completed_date >='".$parameters["start_date"]."' AND t.completed_date <=  '".$parameters["end_date"]."' )";
        }

        if(isset($parameters["reference_no"]) && $parameters["reference_no"]!="")
        {
            $subq.=" AND t.id='".$parameters["reference_no"]."'";
        }

        if(isset($parameters["inspector"]) && is_array($parameters["inspector"]) && count($parameters["inspector"]) > 0)
        {
            $InspectorIDs = implode(",", $parameters["inspector"]);
            $subq.=" and ti.inspectorID in (".$InspectorIDs.")";
        }

        if (isset($parameters["classificationCategoryID"]) && $parameters["classificationCategoryID"]!="") {

            $subq.= " and t.id in (select task_id from results where question_id in (select id from questions where classification_category_id=".$parameters["classificationCategoryID"]."))";
        }

        if(isset($parameters["complete_result"]) && $parameters["complete_result"]!="")
        {
            if($parameters["complete_result"]=="unfinished")
            {
                $subq.=" AND t.task_status='unfinished'";
            }else if($parameters["complete_result"]=="violation")
            {
                $subq.=" AND t.id   in (select violation_history.task_id  from  violation_history)";
            }
            else if($parameters["complete_result"]=="successfull")
            {
                $subq.=" AND t.id not in (select violation_history.task_id  from  violation_history)";
            }

        }

            $sql = "SELECT count(DISTINCT t.id) 'TotalTasks', t.selected_classification 'classification'
                from  tasks t , companies c ,  task_inspectors ti 
                where t.company_id= c.id
                and t.id= ti.taskID
            
                and (t.task_status ='completed' OR t.task_status ='unfinished' )
                and t.selected_classification is not null 
                and t.list_id=  ".$parameters["ListID"].$subq." 
                 group  by  t.selected_classification  
                 order by t.selected_classification asc ";






        return $this->runQuery($sql);

    }

    function getDSTEstablishmentLastCompletedTaskCount($parameters = array())
    {
        $TotalCount = 0;

        $subq = "";
        $hcQuery = "";
        $tiQuery = "";

        if(isset($parameters["classification"]) && $parameters["classification"]!="")
        {
            $hcQuery= " LEFT JOIN hotel_classifications hc ON  hc.establishmentID= c.id";
            $subq.= "AND hc.classification='".$parameters["classification"]."'";
        }

        if(isset($parameters["companyID"]) && $parameters["companyID"]!="")
        {
            $subq.=" AND c.id='".$parameters["companyID"]."'";
        }

        if(isset($parameters["activityCodeID"]) && $parameters["activityCodeID"]!="")
        {
            $subq.=" and c.id in (select company_id from company_activity_code where company_activity_code.activity_id=".$parameters["activityCodeID"].") ";
        }

        if(isset($parameters["license_no"]) && $parameters["license_no"]!="")
        {
            $subq.=" AND c.license_info='".$parameters["license_no"]."'";
        }

        if(isset($parameters["start_date"]) && $parameters["start_date"]!="" && isset($parameters["end_date"]) && $parameters["end_date"]!="")
        {
            $subq.=" AND  ( t.completed_date >='".$parameters["start_date"]."' AND t.completed_date <=  '".$parameters["end_date"]."' )";
        }

        if(isset($parameters["reference_no"]) && $parameters["reference_no"]!="")
        {
            $subq.=" AND t.id='".$parameters["reference_no"]."'";
        }

        if(isset($parameters["inspector"]) && is_array($parameters["inspector"]) && count($parameters["inspector"]) > 0)
        {
            $tiQuery=" LEFT JOIN task_inspectors ti ON ti.taskID= t.id";
            $InspectorIDs = implode(",", $parameters["inspector"]);
            $subq.=" and ti.inspectorID in (".$InspectorIDs.")";
        }

        if(isset($parameters["activityCodeID"]) && $parameters["activityCodeID"]!="")
        {
            $subq.=" and c.id in (select company_id from company_activity_code where company_activity_code.activity_id=".$parameters["activityCodeID"].") ";
        }



        $sql = "select
            count(t.id) as 'TotalCount'
            from tasks t
            inner join (
            select  company_id, max(completed_date) as MaxDate
            from tasks
            group by company_id
            ) tm on t.company_id = tm.company_id and t.completed_date = tm.MaxDate
            left join companies c on c.id= t.company_id ".$hcQuery.$tiQuery."
            where t.list_id=  ".$parameters["ListID"]."  and t.task_status='completed' ".$subq."";

        $data= $this->runQuery($sql, true);

        if(isset($data["TotalCount"]) && $data["TotalCount"]!="" && $data["TotalCount"] >0)
        {
            $TotalCount= $data["TotalCount"];
        }

        return $TotalCount;
    }

    function getDSTEstablishmentLastCompletedTask($parameters = array())
    {

        $result = array();

        $limitq = "";
        if (isset($parameters["limit"]) && isset($parameters["start"])){
            $limitq = " offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";
        }

        $subq = "";
        $hcQuery = "";
        $tiQuery = "";

        if(isset($parameters["classification"]) && $parameters["classification"]!="")
        {
            $hcQuery= " LEFT JOIN hotel_classifications hc ON  hc.establishmentID= c.id";
            $subq.= "AND hc.classification='".$parameters["classification"]."'";
        }

        if(isset($parameters["companyID"]) && $parameters["companyID"]!="")
        {
            $subq.=" AND c.id='".$parameters["companyID"]."'";
        }

        if(isset($parameters["activityCodeID"]) && $parameters["activityCodeID"]!="")
        {
            $subq.=" and c.id in (select company_id from company_activity_code where company_activity_code.activity_id=".$parameters["activityCodeID"].") ";
        }

        if(isset($parameters["license_no"]) && $parameters["license_no"]!="")
        {
            $subq.=" AND c.license_info='".$parameters["license_no"]."'";
        }

        if(isset($parameters["start_date"]) && $parameters["start_date"]!="" && isset($parameters["end_date"]) && $parameters["end_date"]!="")
        {
            $subq.=" AND  ( t.completed_date >='".$parameters["start_date"]."' AND t.completed_date <=  '".$parameters["end_date"]."' )";
        }

        if(isset($parameters["reference_no"]) && $parameters["reference_no"]!="")
        {
            $subq.=" AND t.id='".$parameters["reference_no"]."'";
        }

        if(isset($parameters["inspector"]) && is_array($parameters["inspector"]) && count($parameters["inspector"]) > 0)
        {
            $tiQuery=" LEFT JOIN task_inspectors ti ON ti.taskID= t.id";
            $InspectorIDs = implode(",", $parameters["inspector"]);
            $subq.=" and ti.inspectorID in (".$InspectorIDs.")";
        }

        if(isset($parameters["activityCodeID"]) && $parameters["activityCodeID"]!="")
        {
            $subq.=" and c.id in (select company_id from company_activity_code where company_activity_code.activity_id=".$parameters["activityCodeID"].") ";
        }





           $sql = "select t.id, t.company_id, t.completed_date, t.task_status, t.list_id, c.company_name, c.company_name_arabic, c.license_info
            from tasks t
            inner join (
                select  company_id, max(completed_date) as MaxDate
                from tasks
                group by company_id
            ) tm on t.company_id = tm.company_id and t.completed_date = tm.MaxDate
            left join companies c on c.id= t.company_id ".$hcQuery.$tiQuery."
            where t.list_id= ".$parameters["ListID"]." and t.task_status='completed'  ".$subq."
            order by t.completed_date desc  ".$limitq."";



        $data= $this->runQuery($sql);

        if(isset($data) && is_array($data) && count($data) > 0)
        {
            foreach ($data as $value)
            {
                $value["selected_options"]= $this->getTotalMetUnmetSummaryForEstablishment(array("ListID"=>$parameters["ListID"], "EstablishmentID"=>$value["company_id"]));
                $value["last_cat_inspection"]= $this->getDSTCategoriesLastInspectionResult(array("CategoryID"=>$parameters["CategoryID"], "EstablishmentID"=>$value["company_id"], "Result"=>$parameters["complete_result"]));
                $result[] = $value;
            }
        }

        return $result;
    }

    function getTaskSelectedOptionsByTaskID($taskID="")
    {
        if($taskID!="")
        {
            $sql = "select 
            qeo.value, qeo.id 'ExtraOptionID', ct.id 'DST_ListID',  ct.name 'DST_ListName', ct.name_arabic 'DST_ListNameArb'
            from results r 
            inner join question_extra_option qeo on qeo.id= r.extra_option_id
            inner join question_options qo on qo.id= qeo.option_id
            inner join questions q on q.id= qo.question_id
            inner join classification_categories ct on ct.id= q.classification_category_id
            where r.task_id= ".$taskID."";

            return $this->runQuery($sql);

        }else
        {
            return false;
        }

    }

    function getDSTCategoriesLastInspectionResult($parameters = array())
    {
        $subq = "";
        if(isset($parameters["Result"]) && $parameters["Result"]!="" && $parameters["Result"]=="successfull")
        {
            $subq ="AND t.id not in (select task_id from violation_history)";
        }

        if(isset($parameters["Result"]) && $parameters["Result"]!="" && $parameters["Result"]=="violation")
        {
            $subq ="AND t.id  in (select task_id from violation_history)";
        }

         $sql = "select 
                ct.id , 
                ct.name,
                (select  top 1  concat(r.entry_datetime, '=', qeo.value) 
                from results r, question_extra_option qeo, question_options qo , questions q, tasks t, companies c 
                where 
                r.task_id= t.id
                AND t.company_id= c.id
                AND r.extra_option_id = qeo.id 
                AND qeo.option_id = qo.id
                AND qo.question_id= q.id
                AND q.classification_category_id= ct.id
                AND t.company_id = ".$parameters["EstablishmentID"]." ".$subq."
                order by r.entry_datetime desc 
                ) 'LastInspection'
                from classification_categories ct where categoryID= ".$parameters["CategoryID"]."";


        return $this->runQuery($sql);
    }

    function getTotalMetUnmetSummaryForEstablishment($parameters = array())
    {
         $sql = "select  
            ct.id,
            COUNT(CASE WHEN (qeo.value='Met') THEN 1 END) AS 'met',
            COUNT(CASE WHEN qeo.value='Unmet' THEN 1 END) AS 'unmet' 
                        
            from 
            results r, 
            tasks t, 
            question_extra_option qeo , 
            question_options qo , 
            questions q , 
            classification_categories ct
            where 
            r.extra_option_id = qeo.id
            and r.task_id= t.id
            and qeo.option_id= qo.id
            and qo.question_id= q.id
            and q.classification_category_id= ct.id
            and q.list_id= ".$parameters["ListID"]."
            and t.company_id= ".$parameters["EstablishmentID"]."
            group by ct.id";


        return $this->runQuery($sql);
    }

    function getDSTEstablishmentLastCompletedTaskResults($parameters = array())
    {

        $result = array();

        $subq = "";
        $hcQuery = "";
        $tiQuery = "";

        if(isset($parameters["classification"]) && $parameters["classification"]!="")
        {
            $hcQuery= " LEFT JOIN hotel_classifications hc ON  hc.establishmentID= c.id";
            $subq.= "AND hc.classification='".$parameters["classification"]."'";
        }

        if(isset($parameters["companyID"]) && $parameters["companyID"]!="")
        {
            $subq.=" AND c.id='".$parameters["companyID"]."'";
        }

        if(isset($parameters["activityCodeID"]) && $parameters["activityCodeID"]!="")
        {
            $subq.=" and c.id in (select company_id from company_activity_code where company_activity_code.activity_id=".$parameters["activityCodeID"].") ";
        }

        if(isset($parameters["license_no"]) && $parameters["license_no"]!="")
        {
            $subq.=" AND c.license_info='".$parameters["license_no"]."'";
        }

        if(isset($parameters["start_date"]) && $parameters["start_date"]!="" && isset($parameters["end_date"]) && $parameters["end_date"]!="")
        {
            $subq.=" AND  ( t.completed_date >='".$parameters["start_date"]."' AND t.completed_date <=  '".$parameters["end_date"]."' )";
        }

        if(isset($parameters["reference_no"]) && $parameters["reference_no"]!="")
        {
            $subq.=" AND t.id='".$parameters["reference_no"]."'";
        }

        if(isset($parameters["inspector"]) && is_array($parameters["inspector"]) && count($parameters["inspector"]) > 0)
        {
            $tiQuery=" LEFT JOIN task_inspectors ti ON ti.taskID= t.id";
            $InspectorIDs = implode(",", $parameters["inspector"]);
            $subq.=" and ti.inspectorID in (".$InspectorIDs.")";
        }

        if(isset($parameters["activityCodeID"]) && $parameters["activityCodeID"]!="")
        {
            $subq.=" and c.id in (select company_id from company_activity_code where company_activity_code.activity_id=".$parameters["activityCodeID"].") ";
        }



         $sql ="select  
             ct.id,
             COUNT(CASE WHEN (qeo.value='Met') THEN 1 END) AS 'met',
             COUNT(CASE WHEN qeo.value='Unmet' THEN 1 END) AS 'unmet' 
            
            from 
            results r, 
            question_extra_option qeo , question_options qo , questions q , classification_categories ct
            where r.extra_option_id = qeo.id
            and qeo.option_id= qo.id
            and qo.question_id= q.id
            and q.classification_category_id= ct.id
            and q.list_id= ".$parameters["ListID"]." 
            and r.task_id in (
            
            select t.id
            from tasks t
            inner join (
                select  company_id, max(completed_date) as MaxDate
                from tasks
                group by company_id
            ) tm on t.company_id = tm.company_id and t.completed_date = tm.MaxDate
            left join companies c on c.id= t.company_id ".$hcQuery.$tiQuery."
            where t.list_id= ".$parameters["ListID"]." and t.task_status='completed' ".$subq." )
            group by ct.id ";


      return  $this->runQuery($sql);

    }

    function getCommaSeperatedTaskInspector($taskID)
    {

        $inspectors = "";
        $sql = "SELECT  
                STUFF((SELECT ',' + (i.first_name)
                FROM  task_inspectors ti, inspectors i    
                WHERE  ti.inspectorID =  i.id and ti.taskID  = ".$taskID." 
                FOR XML PATH('')),1,1,'') AS 'task_inspectors'";
        $data = $this->runQuery($sql, true);
        if(isset($data["task_inspectors"]) && $data["task_inspectors"]!=""){
            $inspectors = $data["task_inspectors"];
        }

        return $inspectors;

    }

}