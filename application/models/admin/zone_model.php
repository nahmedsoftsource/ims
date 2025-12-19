<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Zone_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }
    /******************************.................General Functions.............................***********************/


    function getZonesListing($parameters = array())
    {


        $limitQuery =  "";
        if(isset($parameters["limit"]) && isset($parameters["start"])){
              $limitQuery = "  offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";
        }
         $sql = "select * from zones order by id desc ".$limitQuery."";
        return $this->runQuery($sql);
    }

    function getAssignedZoneDetailsByID($assignedID){
       $data = array();
        $sql = "select  
            za.*, z.zone_name, z.zone_name_arabic, i.first_name   
            from zone_assignment za , zones z, inspectors i 
            where z.id = za.zone_id 
            and i.id = za.inspector_id 
            and za.id = ".$assignedID."";

        $data=  $this->runQuery($sql, true);

        if(is_array($data) && count($data)>0){
            $data["totalTasks"] = $this->getZoneCompletedTasksCounts($assignedID);
        }

        return $data;
    }


    //get assigned zone listing
    function getAssignedZoneListing($parameters = array(), $start_point="" , $limit = ""){

        $subQuery = "";
        $limitq="";

        if(isset($parameters["zone_id"]) && $parameters["zone_id"]!=""){
            $subQuery.= "and za.zone_id = ".$parameters["zone_id"]."";
        }

        if(isset($parameters["inspectorID"]) && $parameters["inspectorID"]!=""){
            $subQuery.= "and za.inspector_id IN (".$parameters["inspectorID"].")";
        }
        if($parameters["type"]=="completed"){
            $subQuery.= " and za.zone_status = 'completed'";
        }else{
            $subQuery.= " and za.zone_status!= 'completed'";
        }


        if($limit!="")
        {
            //$limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
            $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
        }


        $sql = "select za.*, z.zone_name, z.zone_name_arabic, i.first_name   
                from zone_assignment za , zones z, inspectors i 
                where z.id = za.zone_id 
                and i.id = za.inspector_id ".$subQuery."
                 order by za.id desc ".$limitq."";
        return $this->runQuery($sql);
    }

    //count assigned zone listing
    function getAssignedZoneListingCount($parameters = array()){

        $totalCount = 0;
        $subQuery = "";

        if(isset($parameters["zone_id"]) && $parameters["zone_id"]!=""){
            $subQuery.= "and za.zone_id = ".$parameters["zone_id"]."";
        }
        if(isset($parameters["inspectorID"]) && $parameters["inspectorID"]!=""){
            $subQuery.= "and za.inspector_id IN (".$parameters["inspectorID"].")";
        }
        if($parameters["type"]=="completed"){
            $subQuery.= " and za.zone_status = 'completed'";
        }else{
            $subQuery.= " and za.zone_status!= 'completed'";
        }

        $sql = "select count(za.id) as 'totalCount' 
                from zone_assignment za , zones z, inspectors i 
                where z.id = za.zone_id 
                and i.id = za.inspector_id ".$subQuery."";
        $data =  $this->runQuery($sql, true);

        if(isset($data["totalCount"]) && $data["totalCount"]>0)
        {
            $totalCount = $data["totalCount"];
        }

        return $totalCount;
    }

    function getZoneCompletedTasksCounts($assignedID){
        $totalTasks = 0;
        $sql="select  count(id) 'totaltasks' from zone_tasks where zoneID = ".$assignedID."";
        $data = $this->runQuery($sql, true);
        if(isset($data["totaltasks"]) && $data["totaltasks"] >0){
            $totalTasks=$data["totaltasks"];
        }

        return $totalTasks;
    }

}
?>