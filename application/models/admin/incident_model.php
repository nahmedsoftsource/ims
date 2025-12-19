<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class incident_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }

    ///inspector reports

    function getincidentReport($parameters = array())
    {
        $subq = "";
        $limitq = "";

        if(!isset($parameters["nopagination"]) && isset($parameters["start"]) && isset($parameters["limit"]))
        {
            $limitq = " offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";
        }
        if( isset($parameters["role"])  && $parameters["role"] == "hos")
        {
            $subq.= ($subq)?" AND  i.hos_id = ".$parameters["admin_id"]."": "  i.hos_id = ".$parameters["admin_id"]."";
        }

        if( isset($parameters["group_id"])  && $parameters["group_id"] != "")
        {
            $subq.= ($subq)?" AND  i.group_id = ".$parameters["group_id"]."": "  i.group_id = ".$parameters["group_id"]."";
        }


        if( isset($parameters["inspector_id"])  && $parameters["inspector_id"]!="")
        {
            $subq.= ($subq)?" AND  i.id = ".$parameters["inspector_id"]."": "  i.id = ".$parameters["inspector_id"]."";
        }

        if( isset($parameters["company_id"])  && $parameters["company_id"]!="")
        {
            $subq.= ($subq)?" AND  ir.establishmentID = ".$parameters["company_id"]."": "  ir.establishmentID = ".$parameters["company_id"]."";
        }

        if( isset($parameters["status"])  && $parameters["status"]!="")
        {
            $subq.= ($subq)?" AND  ir.status = '".$parameters["status"]."'": "  ir.status = '".$parameters["status"]."'";
        }

        if( isset($parameters["category"])  && $parameters["category"]!="")
        {
            $subq.= ($subq)?" AND  ir.category = '".$parameters["category"]."'": "  ir.category = '".$parameters["category"]."'";
        }

        if( isset($parameters["urgency"])  && $parameters["urgency"]!="")
        {
            $subq.= ($subq)?" AND  ir.urgency = ".$parameters["urgency"]."": "  ir.urgency = ".$parameters["urgency"]."";
        }

        if( isset($parameters["is_actioned"])  && $parameters["is_actioned"]!="" && $parameters["is_actioned"] == "completed" )
        {
            $subq.= ($subq)?" AND  t.task_status= 'completed'": "    t.task_status= 'completed'";
        }

        if( isset($parameters["is_actioned"])  && $parameters["is_actioned"]!="" && $parameters["is_actioned"] == "pending" )
        {
            $subq.= ($subq)?" AND  t.task_status != 'completed'": "    t.task_status != 'completed'";
        }


        if($subq!="")
        {
            $subq = " WHERE ".$subq;
        }
                $sql = "SELECT
                ir.*,  
                i.first_name,
                c.company_name,
                c.company_name_arabic,
                t.task_status,
                 (select count(incident_media.id) from incident_media where incident_media.incidentID =  ir.id) as 'media'
                FROM  incidents ir
                LEFT JOIN inspectors i ON i.id = ir.inspectorID
                left join companies c on c.id = ir.establishmentID 
                 left outer join tasks t on ir.id =  t.incidentID ".$subq."
                
                 ORDER  BY ir.id DESC  ".$limitq."";

        return $this->runQuery($sql);
    }

    function getincidentReportCount($parameters = array())
    {
        $subq = "";
        if( isset($parameters["role"])  && $parameters["role"] == "hos")
        {
            $subq.= ($subq)?" AND  i.hos_id = ".$parameters["admin_id"]."": "  i.hos_id = ".$parameters["admin_id"]."";
        }

        if( isset($parameters["group_id"])  && $parameters["group_id"] != "")
        {
            $subq.= ($subq)?" AND  i.group_id = ".$parameters["group_id"]."": "  i.group_id = ".$parameters["group_id"]."";
        }

        if( isset($parameters["inspector_id"])  && $parameters["inspector_id"]!="")
        {
            $subq.= ($subq)?" AND  i.id = ".$parameters["inspector_id"]."": "  i.id = ".$parameters["inspector_id"]."";
        }

        if( isset($parameters["company_id"])  && $parameters["company_id"]!="")
        {
            $subq.= ($subq)?" AND  ir.establishmentID = ".$parameters["company_id"]."": "  ir.establishmentID = ".$parameters["company_id"]."";
        }

        if( isset($parameters["status"])  && $parameters["status"]!="")
        {
            $subq.= ($subq)?" AND  ir.status = '".$parameters["status"]."'": "  ir.status = '".$parameters["status"]."'";
        }

        if( isset($parameters["category"])  && $parameters["category"]!="")
        {
            $subq.= ($subq)?" AND  ir.category = '".$parameters["category"]."'": "  ir.category = '".$parameters["category"]."'";
        }

        if( isset($parameters["urgency"])  && $parameters["urgency"]!="")
        {
            $subq.= ($subq)?" AND  ir.urgency = '".$parameters["urgency"]."'": "  ir.urgency = '".$parameters["urgency"]."'";
        }

        if( isset($parameters["is_actioned"])  && $parameters["is_actioned"]!="" && $parameters["is_actioned"] == "completed" )
        {
            $subq.= ($subq)?" AND  t.task_status= 'completed'": "    t.task_status= 'completed'";
        }

        if( isset($parameters["is_actioned"])  && $parameters["is_actioned"]!="" && $parameters["is_actioned"] == "pending" )
        {
            $subq.= ($subq)?" AND  t.task_status != 'completed'": "    t.task_status != 'completed'";
        }

        if($subq!="")
        {
            $subq = " WHERE ".$subq;
        }


        $sql = "SELECT
                COUNT(ir.id) AS record
                FROM  incidents ir
                LEFT JOIN inspectors i ON i.id = ir.inspectorID
                LEFT JOIN  tasks t on ir.id =  t.incidentID ".$subq."";
        $record =  $this->runQuery($sql, true);
        return $record["record"];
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

    function getIncidentReportByIds($incidentIDs)
    {

        $subq = " WHERE ir.id IN(".$incidentIDs.")";


        $result = array();

         $sql = "SELECT ir.*, i.first_name, c.company_name, c.company_name_arabic ,t.task_status 
        FROM incidents ir LEFT JOIN inspectors i ON i.id = ir.inspectorID 
        left join companies c on c.id = ir.establishmentID 
        left outer join tasks t on ir.id =  t.incidentID  ".$subq." order by ir.entry_datetime desc ";

        $data = $this->runQuery($sql);

        if(is_array($data) && count($data)>0)
        {
            foreach($data as $value)
            {
                $value["media"] = $this->getIncidentMediaByID($value["id"]);
                $result[] = $value;
            }
        }

        return $result;
    }

    function getExternalOrg($parameters = array())
    {
        $limitq = "";
        if (isset($parameters["limit"]) && isset($parameters["start"])){
            $limitq = " offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";
        }

        $sql = "SELECT * FROM external_org order by id DESC ".$limitq."";
        return $this->runQuery($sql);
    }

    function getIncidentDataByID($id)
    {
         $sql = "SELECT ir.*, i.first_name, c.company_name, c.company_name_arabic 
        FROM incidents ir LEFT JOIN inspectors i ON i.id = ir.inspectorID 
        left join companies c on c.id = ir.establishmentID 
        where ir.id = ".$id."";

       return  $this->runQuery($sql, true);
    }

    function getInspectorWhomIncidentTaskIsAssigned($incidentID)
    {
        $sql = "SELECT 
            i.id , i.first_name , i.email , i.device_token , active_lang
            FROM tasks t , task_inspectors ti  , inspectors i 
            WHERE ti.taskID = t.id 
            AND i.id = ti.inspectorID 
            AND t.incidentID = ".$incidentID."";

        return $this->runQuery($sql, true);
    }

}
?>