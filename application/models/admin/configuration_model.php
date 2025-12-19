<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Configuration_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }

    ///inspector reports

    function getConfigurationSetting($parameters = array()){


        $subQuery = (isset($parameters["group_id"]) && $parameters["group_id"]!="")? "WHERE  ct.group_id =  ".$parameters["group_id"]."" : "";
        $sql = "SELECT ql.* ,  clc.id AS 'config_id', clc.automatic_location_flag, 
clc.contact_detail_flag , clc.task_starting_loc_flag, clc.contact_edit_flag, clc.send_email_flag,clc.push_violation
FROM questionnaire_list ql 
LEFT OUTER JOIN  checklist_configurations clc ON clc.checklist_id = ql.id
LEFT JOIN company_types ct ON ct.id =  ql.category_id ".$subQuery."";

        return $this->runQuery($sql);

    }


    function getChecklistFollowupListing($parameters = array())
    {
        $whereClause="";
        if(isset($parameters["group_id"]) && $parameters["group_id"]!="" && is_numeric($parameters["group_id"]))
        {
            $whereClause= "  AND ct.group_id= ".$parameters["group_id"]."";
        }

        $sql = "select 
        clc.id, clc.followup_days, ql.list_title
        from checklist_configurations clc 
        left join questionnaire_list ql on ql.id= clc.checklist_id
        left join company_types ct on ct.id= ql.category_id WHERE ct.is_dst_category=1 ".$whereClause."";

        return $this->runQuery($sql);
    }
    
    function getHOSPermissions()
    {
        
        $sql = "select 
            hos.id, hos.full_name, hos.hos_id,
            STUFF((SELECT ',' + (menu_p.permission_value)
                    FROM hos_permissions hos_p , menu_permissions menu_p
                    WHERE menu_p.id =  hos_p.permission_id and hos_p.hos_id =  hos.id
                    FOR XML PATH('')),1,1,'') AS 'permissions'
            from [inspection_hos] hos  where group_id =  1";
        
        return $this->runQuery($sql);
        
                
    }

    function getHOSPermissionsById($id)
    {
        $hosPermission = array();
        $sql = "select 
                menu_p.permission_key
                from hos_permissions  hos_p
                left join menu_permissions menu_p on menu_p.id =  hos_p.permission_id
                left join inspection_hos ins_hos on ins_hos.id =  hos_p.hos_id
                where hos_p.hos_id =  ".$id."";
        
        $hosPermission =  $this->runQuery($sql);
        return $hosPermission;
                
    }

}
?>