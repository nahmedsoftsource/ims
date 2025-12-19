<?php
class Incident_model extends Sql_model
{
	function __construct()
	{
		parent::__construct();
	}	
	
	
    function getExternalOrgByName($query)
    {
         $sql = "SELECT * FROM external_org WHERE (org_name like '%".$query."%' or org_name_arabic like '%".$query."%')";
        return $this->runQuery($sql);
    }


    /**
    2016-08-17
     * get inpector who grab incident task
     */
    function getInpectorDetailsWhoGrabIncidentTask($taskID){
        $sql = "select 
            i.id, i.first_name, i.device_token, i.active_lang
            
            from  task_inspectors ti , inspectors i 
            where  i.id = ti.inspectorID 
            and  ti.taskID = ".$taskID."";

        return  $this->runQuery($sql, true);
    }



}
?>