<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Admin_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }
    /******************************.................General Functions.............................***********************/
    function loginAdmin($admin_name, $password)
    {

        $this->db->select(" admin_id,admin_name,role,admin_status,group_id ");
        $this->db->from('admin');
        $this->db->where( array( "admin_name" => $admin_name, "admin_password"=>MD5($password)));
        return $this->db->get()->row_array();

        // $sql = "SELECT * FROM admin WHERE admin_name = '" . $admin_name . "' AND admin_password = MD5('" . $password . "') AND role = '".$role."'";
        //return $this->runQuery($sql, true);
    }


    function setSesison($parameters = array() )
    {
        $oldSessionId = "";
        if(isset($parameters["userData"]) && isset($parameters["userData"]["role"]) && $parameters["userData"]["role"]!="")
        {
            if($parameters["userData"]["role"] == "hos"){
                $oldSession = $this->get_table_colums("inspection_hos", "session_id", " where id = ".$parameters["userId"]."", true);
                if(isset($oldSession["session_id"]) && $oldSession["session_id"]!=""){ $oldSessionId =  $oldSession["session_id"];}
                if($oldSessionId!="")
                {
                    $this->deleteRecord("ci_sessions", array("session_id"=>$oldSessionId));
                    $this->updateRecord("inspection_hos", array("session_id"=>$parameters["sessionId"]), array("id"=>$parameters["userId"]));
                }else{ $this->updateRecord("inspection_hos", array("session_id"=>$parameters["sessionId"]), array("id"=>$parameters["userId"])); }
            }else{
                $oldSession = $this->get_table_colums("admin", "session_id", " where admin_id = ".$parameters["userId"]."", true);
                if(isset($oldSession["session_id"]) && $oldSession["session_id"]!=""){ $oldSessionId =  $oldSession["session_id"]; }
                if($oldSessionId!="")
                {
                    $this->deleteRecord("ci_sessions", array("session_id"=>$oldSessionId));
                    $this->updateRecord("admin", array("session_id"=>$parameters["sessionId"]), array("admin_id"=>$parameters["userId"]));

                }else{
                    $this->updateRecord("admin", array("session_id"=>$parameters["sessionId"]), array("admin_id"=>$parameters["userId"]));
                }
            }

        }

    }

    function loginDSTAdmin($username="", $password="")
    {
        $data = array();
        if(isset($username) && $username!="" && isset($password) && $password!="")
        {
            $password= md5($password);
            $sql = "select admin_id , admin_name, role, admin_status , group_id from admin 
            where admin_name='".$username."' and admin_password='".$password."'
            and role = 'dst' and admin_status=1 ";
            $data = $this->runQuery($sql, true);
        }
        return $data;

    }
    function loginHOS($username, $password)
    {
        $this->db->select("id, hos_id, full_name, group_id, is_active");
        $this->db->from('inspection_hos');
        $this->db->where(array("username"=>$username, "password"=>MD5($password)));
        return $this->db->get()->row_array();


        //$sql = "SELECT * FROM admin WHERE admin_name = '" . $username . "' AND admin_password = MD5('" . $password . "')";
        //return $this->runQuery($sql, true);
    }

    function get_details_by_id($table, $id)
    {
        $sql = "SELECT * FROM ".$table."  WHERE id = ".$id."";
        return $this->runQuery($sql, true);
    }
    function getInspector($parameters)
    {


        $present_flag = false;
        $where = "";

        if(isset($parameters["list_id"]) && is_numeric($parameters["list_id"]))
        {
            $where .= ($present_flag) ? " AND i.id NOT IN (SELECT  inspector_assigned_list.inspector_id FROM inspector_assigned_list WHERE inspector_assigned_list.list_id = ".$parameters["list_id"].")":"  i.id NOT IN (SELECT  inspector_assigned_list.inspector_id FROM inspector_assigned_list WHERE inspector_assigned_list.list_id = ".$parameters["list_id"].")";
            $present_flag =  true;
        }

        if(isset($parameters["group_id"]) && is_numeric($parameters["group_id"]))
        {
            $where .= ($present_flag) ? " AND  g.id=".$parameters["group_id"]."" : "   g.id=".$parameters["group_id"]."" ;
            $present_flag =  true;
        }

        if(isset($parameters["admin_group_id"]) && is_numeric($parameters["admin_group_id"]))
        {
            $where .= ($present_flag) ? " AND i.group_id=".$parameters["admin_group_id"]."" : "   i.group_id=".$parameters["admin_group_id"]."" ;
            $present_flag =  true;
        }

        if(isset($parameters["isn_name"]) && $parameters["isn_name"]!="")
        {
            $where .= ($present_flag) ? " AND i.first_name like N'%".$parameters["isn_name"]."%'" :  "  i.first_name like N'%".$parameters["isn_name"]."%'" ;
            $present_flag =  true;
        }

        if(isset($parameters["role"]) && $parameters["role"] =="hos" && is_numeric($parameters["admin_id"]))
        {
            $where .= ($present_flag) ? " AND  i.hos_id=".$parameters["admin_id"]."" : "   i.hos_id=".$parameters["admin_id"]."" ;
            $present_flag =  true;
        }

        if(isset($parameters["ins_status"]) && $parameters["ins_status"]!="" &&   $parameters["inactive_from"]==""  &&  $parameters["inactive_to"]=="")
        {
            $where .= ($present_flag) ? " AND i.status = '".$parameters["ins_status"]."'" :"  i.status = '".$parameters["ins_status"]."'" ;
            $present_flag =  true;
        }

        /*if(isset($parameters["inactive_from"]) && isset($parameters["inactive_to"]) && $parameters["inactive_from"]!="" && $parameters["inactive_to"]!="" )
        {
            //$where .= ($present_flag) ?  " AND (date(i.inactive_sdate) >= '".$parameters["start_date"]."' and date(i.inactive_edate) <= '".$parameters["end_date"]."' )":"  (date(i.inactive_sdate) >= '".$parameters["start_date"]."' and date(i.inactive_edate) <= '".$parameters["end_date"]."' )";
            $where .= ($present_flag) ? "  AND ( date(i.inactive_sdate) between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."'  or date(i.inactive_edate) between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."' )":"   (i.inactive_sdate between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."'  or i.inactive_edate between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."' )";
            $present_flag =  true;
        }*/

        if(isset($parameters["inactive_from"]) && isset($parameters["inactive_to"]) && $parameters["inactive_from"]!="" && $parameters["inactive_to"]!="" )
        {
            //$where .= ($present_flag) ?  " AND (date(i.inactive_sdate) >= '".$parameters["start_date"]."' and date(i.inactive_edate) <= '".$parameters["end_date"]."' )":"  (date(i.inactive_sdate) >= '".$parameters["start_date"]."' and date(i.inactive_edate) <= '".$parameters["end_date"]."' )";
            // $where .= ($present_flag) ? "  AND ( date(i.inactive_sdate) between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."'  or date(i.inactive_edate) between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."' )":"   (i.inactive_sdate between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."'  or i.inactive_edate between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."' )";
            $where .= ($present_flag) ? "  AND ( convert(datetime, convert(varchar(10), i.inactive_sdate, 102))   between convert(datetime, convert(varchar(10), '".$parameters["inactive_from"]."', 102))    and convert(datetime, convert(varchar(10), '".$parameters["inactive_to"]."', 102))    or  convert(datetime, convert(varchar(10), i.inactive_edate, 102))  between convert(datetime, convert(varchar(10), '".$parameters["inactive_from"]."', 102))  and convert(datetime, convert(varchar(10), '".$parameters["inactive_from"]."', 102))  )":"   (i.inactive_sdate between  convert(datetime, convert(varchar(10), '".$parameters["inactive_from"]."', 102))    and convert(datetime, convert(varchar(10), '".$parameters["inactive_to"]."', 102))   or i.inactive_edate between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."' )";

            $present_flag =  true;
        }


        if(isset($parameters["job_id"]) && $parameters["job_id"]!=""  && is_numeric($parameters["job_id"]) )
        {
            $where .= ($present_flag) ? " AND  i.job_id=".$parameters["job_id"]."" : "   i.job_id=".$parameters["job_id"]."" ;
            $present_flag =  true;
        }

        if(isset($parameters["hos_id"]) && $parameters["hos_id"]!="" && is_numeric($parameters["hos_id"]) )
        {
            $where .= ($present_flag) ? " AND  i.hos_id=".$parameters["hos_id"]."" : "   i.hos_id=".$parameters["hos_id"]."" ;
            $present_flag =  true;
        }

        if(isset($parameters["shift_id"]) && is_array($parameters["shift_id"])  )
        {
            $shifts = implode(",", $parameters["shift_id"]);

            $where .= ($present_flag) ? " AND  ag.group_id IN(".$shifts.")" :  "   ag.group_id IN(".$shifts.")";
            $present_flag =  true;
        }

        if($where!=""){
            $where = " WHERE ".$where;
        }

        $limitq = "";
        if (isset($parameters["limit"]) && isset($parameters["start"])){
            $limitq = " offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";

        }


        $sql = "SELECT
                   DISTINCT(i.id),
                    i.role_id,
                    i.address,
                    i.contact_no,
                    i.email,
                    i.picture,
                    i.first_name AS 'name',
                    i.username,
                    i.status,
                    i.latitude,
                    i.longitude,
                    ins_hos.full_name AS 'hos_name',
                    ins_hos.mobile_no AS 'hos_contact_no',
                    ins_hos.email AS 'hos_email',
                    j.jobTitle as 'job',
                    i.employee_id
                    FROM
                    inspectors i

                    LEFT JOIN inspection_hos ins_hos ON ins_hos.id = i.hos_id
                    LEFT JOIN jobs j on j.id = i.job_id
                    LEFT JOIN assigned_group ag on ag.inspector_id = i.id

                     ".$where." ORDER BY i.first_name  ASC ".$limitq;

        return $this->runQuery($sql);
    }

    function getFilteredInspectorCount($parameters)
    {




        $present_flag = false;
        $where = "";

        if(isset($parameters["list_id"]) && is_numeric($parameters["list_id"]))
        {
            $where .= ($present_flag) ? " AND i.id NOT IN (SELECT  inspector_assigned_list.inspector_id FROM inspector_assigned_list WHERE inspector_assigned_list.list_id = ".$parameters["list_id"].")":"  i.id NOT IN (SELECT  inspector_assigned_list.inspector_id FROM inspector_assigned_list WHERE inspector_assigned_list.list_id = ".$parameters["list_id"].")";
            $present_flag =  true;
        }

        if(isset($parameters["group_id"]) && is_numeric($parameters["group_id"]))
        {
            $where .= ($present_flag) ? " AND  g.id=".$parameters["group_id"]."" : "   g.id=".$parameters["group_id"]."" ;
            $present_flag =  true;
        }

        if(isset($parameters["admin_group_id"]) && is_numeric($parameters["admin_group_id"]))
        {
            $where .= ($present_flag) ? " AND i.group_id=".$parameters["admin_group_id"]."" : "   i.group_id=".$parameters["admin_group_id"]."" ;
            $present_flag =  true;
        }


        if(isset($parameters["isn_name"]) && $parameters["isn_name"]!="")
        {

            $where .= ($present_flag) ? " AND i.first_name like N'%".$parameters["isn_name"]."%'" :  "  i.first_name like N'%".$parameters["isn_name"]."%'" ;
            $present_flag =  true;
        }

        if(isset($parameters["role"]) && $parameters["role"] =="hos" && isset($parameters["admin_id"]) && is_numeric($parameters["admin_id"]))
        {
            $where .= ($present_flag) ? " AND  i.hos_id=".$parameters["admin_id"]."" : "   i.hos_id=".$parameters["admin_id"]."" ;
            $present_flag =  true;
        }

        if(isset($parameters["ins_status"]) && $parameters["ins_status"]!="" &&   $parameters["inactive_from"]==""  &&  $parameters["inactive_to"]=="")
        {
            $where .= ($present_flag) ? " AND i.status = '".$parameters["ins_status"]."'" :"  i.status = '".$parameters["ins_status"]."'" ;
            $present_flag =  true;
        }

        if(isset($parameters["inactive_from"]) && isset($parameters["inactive_to"]) && $parameters["inactive_from"]!="" && $parameters["inactive_to"]!="" )
        {
            //$where .= ($present_flag) ?  " AND (date(i.inactive_sdate) >= '".$parameters["start_date"]."' and date(i.inactive_edate) <= '".$parameters["end_date"]."' )":"  (date(i.inactive_sdate) >= '".$parameters["start_date"]."' and date(i.inactive_edate) <= '".$parameters["end_date"]."' )";
            // $where .= ($present_flag) ? "  AND ( date(i.inactive_sdate) between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."'  or date(i.inactive_edate) between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."' )":"   (i.inactive_sdate between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."'  or i.inactive_edate between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."' )";
            $where .= ($present_flag) ? "  AND ( convert(datetime, convert(varchar(10), i.inactive_sdate, 102))   between convert(datetime, convert(varchar(10), '".$parameters["inactive_from"]."', 102))    and convert(datetime, convert(varchar(10), '".$parameters["inactive_to"]."', 102))    or  convert(datetime, convert(varchar(10), i.inactive_edate, 102))  between convert(datetime, convert(varchar(10), '".$parameters["inactive_from"]."', 102))  and convert(datetime, convert(varchar(10), '".$parameters["inactive_from"]."', 102))  )":"   (i.inactive_sdate between  convert(datetime, convert(varchar(10), '".$parameters["inactive_from"]."', 102))    and convert(datetime, convert(varchar(10), '".$parameters["inactive_to"]."', 102))   or i.inactive_edate between '".$parameters["inactive_from"]."'  and '".$parameters["inactive_to"]."' )";

            $present_flag =  true;
        }

        if(isset($parameters["job_id"]) && $parameters["job_id"]!=""  )
        {
            $where .= ($present_flag) ? " AND  i.job_id=".$parameters["job_id"]."" : "   i.job_id=".$parameters["job_id"]."" ;
            $present_flag =  true;
        }

        if(isset($parameters["hos_id"]) && $parameters["hos_id"]!=""  )
        {
            $where .= ($present_flag) ? " AND  i.hos_id=".$parameters["hos_id"]."" : "   i.hos_id=".$parameters["hos_id"]."" ;
            $present_flag =  true;
        }

        if(isset($parameters["shift_id"]) && is_array($parameters["shift_id"])  )
        {
            $shifts = implode(",", $parameters["shift_id"]);
            $where .= ($present_flag) ? " AND  ag.group_id IN(".$shifts.")" :  "   ag.group_id IN(".$shifts.")";
            $present_flag =  true;
        }

        if($where!=""){
            $where = " WHERE ".$where;
        }

        $limitq = "";
        if (isset($parameters["limit"]) && isset($parameters["start"])){
            $limitq = " offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";

        }
        $sql = "SELECT
                    count(DISTINCT(i.id)) as 'record'


                    FROM
                    inspectors i

                    LEFT JOIN inspection_hos ins_hos ON ins_hos.id = i.hos_id
                    LEFT JOIN jobs j on j.id = i.job_id
                    LEFT JOIN assigned_group ag on ag.inspector_id = i.id".$where."";



        $record =  $this->runQuery($sql, true);
        return $record["record"];
    }

    function getInspectordetailById($id)
    {
        $sql = "SELECT
            i.id,
            i.role_id,
            i.address,
            i.contact_no,
            i.email,
            i.picture,
            i.status,
            i.first_name AS 'name',
            i.username,
            i.latitude,
            i.longitude,
            ins_hos.full_name AS 'hos_name',
            ins_hos.mobile_no AS 'hos_contact_no',
            ins_hos.email AS 'hos_email',
            j.jobTitle as 'job',
                i.employee_id,
        
        STUFF((SELECT ',' + (g.group_name)
        FROM groups g , assigned_group ag
        WHERE  g.id =  ag.group_id and ag.inspector_id =  ".$id."
        FOR XML PATH('')),1,1,'') AS 'shift',
        
        STUFF((SELECT ',' + (ct.type_name)
        FROM company_types ct , inspector_assigned_categories  iac
        WHERE  ct.id =  iac.categoryID and iac.inspectorID =  ".$id."
        FOR XML PATH('')),1,1,'') AS 'categories'
                
        FROM
        inspectors i
        LEFT JOIN inspection_hos ins_hos ON ins_hos.id = i.hos_id
        LEFT JOIN jobs j on j.id = i.job_id
        WHERE i.id=".$id."";
        return $this->runQuery($sql, true);
    }

    function getViolationListing($limit='', $start='')
    {

        $limitq = "";
        if ($limit != "")
            $limitq = " offset ".$start." rows fetch next ".$limit ." rows only";
        //$limitq = " LIMIT " . $start . ", " . $limit . "";

        $sql = "SELECT * FROM violations order by id  ".$limitq;
        return $this->runQuery($sql);
    }



    function getViolationHistoryListing($parameters)
    {

        $result = array();
        $typeq= "";
        $limitq = "";

        if (isset($parameters["driverID"])  && $parameters["driverID"] != "") {
            $typeq .= " AND fd.id = " . $parameters["driverID"] . "";
        }

        if (!isset($parameters["nopagination"]) && isset($parameters["start"]) && isset($parameters["limit"])){
            $limitq = " order by vh.id desc offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";

        }

        if (isset($parameters["category_id"])  && $parameters["category_id"] != "") {
            $typeq .= "  AND t.list_id = " . $parameters["category_id"] . "";
        }

        if (isset($parameters["violationID"])  && $parameters["violationID"] != "") {
            $typeq .= "  AND v.id  = " . $parameters["violationID"] . "";
        }

        if ( isset($parameters["company_id"]) && $parameters["company_id"] != "") {
            $typeq .=  " AND  vh.company_id = " . $parameters["company_id"] . "" ;
        }

        if ( isset($parameters["inspector_id"]) && $parameters["inspector_id"] != "") {
            $typeq .= " AND vh.inspector_id = " . $parameters["inspector_id"] . "";
        }

        if ( isset($parameters["start_date"])  && $parameters["start_date"]!="" && isset($parameters["end_date"]) && $parameters["end_date"]!="" ) {
            $typeq .=   " AND ( vh.entry_datetime  >= convert(datetime, convert(varchar(10), '" . $parameters["start_date"] . "', 102))   AND vh.entry_datetime  <= convert(varchar(10), '".$parameters["end_date"]."', 102))  " ;
        }

        if (isset($parameters["role"]) &&   $parameters["role"] =="hos" && $parameters["admin_id"]!="") {
            $typeq .= " AND  i.hos_id = " . $parameters["admin_id"] . "";
        }

        if (isset($parameters["group_id"]) && $parameters["group_id"]!="") {
            $typeq .= " AND  t.group_id = " . $parameters["group_id"] . "";
        }



        if(isset($parameters["freelance_driver_chk"]) && $parameters["freelance_driver_chk"]!="")
        {
            $sql = "SELECT vh.*, r.id AS 'result_id', r.task_id,
                CONCAT( i.first_name, ' ', i.last_name ) AS 'name',
                v.violation_code, v.violation_name, v.first_amount ,
                vh.entry_datetime, t.list_id, i.latitude, i.longitude, t.completed_date, r.notes ,   fd.fullName AS 'driverName',
                fd.id AS 'driverID'
                FROM violation_history vh, violations v , inspectors i , results r , tasks t , freelance_driver_tasks fdt ,  freelance_drivers fd
                WHERE vh.violation_id = v.id
                AND vh.inspector_id = i.id
                AND vh.result_id = r.id
                AND vh.task_id = t.id
                AND fdt.taskID =  t.id
                AND fd.id = fdt.driverID   ".$typeq.$limitq;


        }else{
            $sql = "SELECT vh.*, r.id AS 'result_id', r.task_id, c.company_name, c.company_name_arabic,
            CONCAT( i.first_name, ' ', i.last_name ) AS 'name',
            v.violation_code, v.violation_name, v.first_amount ,
            vh.entry_datetime, t.list_id, i.latitude, i.longitude, t.completed_date,
            r.notes
            FROM violation_history vh, violations v , inspectors i , companies c, results r , tasks t
             WHERE vh.violation_id = v.id
             and vh.inspector_id = i.id
             and vh.company_id = c.id
             and vh.result_id = r.id
             and vh.task_id = t.id
         ".$typeq.$limitq;
        }



        $data = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $value)
            {
                $value['media'] = array();
                if(isset($value['result_id']) && $value['result_id']!="")
                {
                    $value['media'] = $this->getResultMedia($value['result_id']);
                }

                $result[] =  $value;
            }
        }

        return $result;

    }

    function getViolationHistoryListingCount($parameters)
    {
        $typeq= "";
        if (isset($parameters["driverID"])  && $parameters["driverID"] != "") {
            $typeq .= " AND fd.id = " . $parameters["driverID"] . "";
        }

        if (isset($parameters["category_id"])  && $parameters["category_id"] != "") {
            $typeq .= " AND t.list_id = " . $parameters["category_id"] . "";
        }

        if ( isset($parameters["company_id"]) && $parameters["company_id"] != "") {
            $typeq .=  " AND vh.company_id = " . $parameters["company_id"] . "" ;
        }

        if ( isset($parameters["inspector_id"]) && $parameters["inspector_id"] != "") {
            $typeq .=  " AND vh.inspector_id = " . $parameters["inspector_id"] . "";
        }

        if (isset($parameters["role"]) &&   $parameters["role"] =="hos" && $parameters["admin_id"]!="") {
            $typeq .= " AND  i.hos_id = " . $parameters["admin_id"] . "";
        }

        if (isset($parameters["group_id"]) && $parameters["group_id"]!="") {
            $typeq .= " AND  t.group_id = " . $parameters["group_id"] . "";
        }

        if (isset($parameters["violationID"]) && $parameters["violationID"] != "") {
            $typeq .= " AND v.id = ".$parameters["violationID"]."";
        }

        if (isset($parameters["start_date"]) && $parameters["start_date"] != "" && isset($parameters["end_date"]) && $parameters["end_date"] != "") {
            $typeq .=   " AND ( vh.entry_datetime  >= convert(datetime, convert(varchar(10), '" . $parameters["start_date"] . "', 102))   AND vh.entry_datetime  <= convert(varchar(10), '".$parameters["end_date"]."', 102)) " ;
            //$typeq .= " AND date(vh.entry_datetime) >='".$parameters["start_date"]."' AND   date(vh.entry_datetime) <=  '".$parameters["end_date"]."'";
        }


        if(isset($parameters["freelance_driver_chk"]) && $parameters["freelance_driver_chk"]!="")
        {

            $sql = "SELECT  COUNT(vh.id) AS 'record'
                FROM violation_history vh, violations v , inspectors i , results r , tasks t , freelance_driver_tasks fdt ,  freelance_drivers fd
                WHERE vh.violation_id = v.id
                AND vh.inspector_id = i.id
                AND vh.result_id = r.id
                AND vh.task_id = t.id
                AND fdt.taskID =  t.id
                AND fd.id = fdt.driverID ".$typeq;
        }else{

            $sql = "SELECT count(vh.id) as 'record'
         FROM violation_history vh, violations v , inspectors i , companies c, results r , tasks t 
         WHERE vh.violation_id = v.id
         and vh.inspector_id = i.id
         and vh.company_id = c.id
         and vh.result_id = r.id
         and vh.task_id = t.id
        ".$typeq;

        }



        $data = $this->runQuery($sql, true);
        return $data["record"];

    }

    function getViolationHistoryListingForIndividualInspector($parameters)
    {
        $result = array();
        $typeq= "";
        $limitq = "";

        if (isset($parameters["driverID"])  && $parameters["driverID"] != "") {
            $typeq .= " AND fd.id = " . $parameters["driverID"] . "";
        }

        if (!isset($parameters["nopagination"]) && isset($parameters["start"]) && isset($parameters["limit"])){
            $limitq = " offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";

        }

        if (isset($parameters["category_id"])  && $parameters["category_id"] != "") {
            $typeq .= "  AND t.list_id = " . $parameters["category_id"] . "";
        }

        if (isset($parameters["violationID"])  && $parameters["violationID"] != "") {
            $typeq .= "  AND v.id  = " . $parameters["violationID"] . "";
        }

        if ( isset($parameters["company_id"]) && $parameters["company_id"] != "") {
            $typeq .=  " AND  vh.company_id = " . $parameters["company_id"] . "" ;
        }

        if ( isset($parameters["inspector_id"]) && $parameters["inspector_id"] != "") {
            $typeq .= " AND vh.inspector_id = " . $parameters["inspector_id"] . "";
        }

        if ( isset($parameters["start_date"])  && $parameters["start_date"]!="" && isset($parameters["end_date"]) && $parameters["end_date"]!="" ) {
            $typeq .=   " AND (convert(datetime, convert(varchar(10), vh.entry_datetime, 102))  >= convert(datetime, convert(varchar(10),  '" . $parameters["start_date"] . "' , 102)) AND convert(datetime, convert(varchar(10),  vh.entry_datetime , 102))  <= convert(datetime, convert(varchar(10),  '".$parameters["end_date"]."' , 102)) ) " ;
            //$typeq .=   " AND (date(vh.entry_datetime) >='" . $parameters["start_date"] . "'  AND date(vh.entry_datetime) <= '".$parameters["end_date"]."') " ;
        }

        if (isset($parameters["role"]) &&   $parameters["role"] =="hos" && $parameters["admin_id"]!="") {
            $typeq .= " AND  i.hos_id = " . $parameters["admin_id"] . "";
        }

        if (isset($parameters["group_id"]) &&   $parameters["group_id"]!="") {
            $typeq .= " AND  i.group_id = " . $parameters["group_id"] . "";
        }

        $sql = "SELECT 
              vh.*,
              r.id AS 'result_id',
              r.task_id,
              c.company_name,
              c.company_name_arabic,
              CONCAT(
                i.first_name,
                ' ',
                i.last_name
              ) AS 'name',
              v.violation_code,
              v.violation_name,
              v.first_amount,
              vh.entry_datetime,
              t.list_id,
              i.latitude,
              i.longitude,
              t.completed_date,
              r.notes 
            FROM
              violation_history vh
             
              INNER JOIN violations v ON vh.violation_id = v.id 
              INNER JOIN inspectors i  ON  vh.inspector_id = i.id 
              LEFT JOIN companies c  ON  vh.company_id = c.id 
              INNER JOIN results r  ON vh.result_id = r.id 
              INNER JOIN tasks t  ON  vh.task_id = t.id ".$typeq." order by vh.id desc ".$limitq;

        $data = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $value)
            {
                if($value["company_id"] == "")
                {
                    $driverData = $this->getDriverNameByTaskID($value["task_id"]);
                    if(is_array($driverData) && isset($driverData["fullName"]))
                    {
                        $value["driverName"] =  $driverData["fullName"];
                        $value["driverID"] =  $driverData["id"];
                    }
                }

                $result[] =  $value;
            }
        }

        return $result;

    }



    function get_task_list($completed_flag= '', $status='', $category_id='', $extq='', $limit='', $start='')
    {


        $result= array();
        $subq="";
        $limitq = "";


        if($limit!="")
        {
            $limitq = " offset ".$start." rows fetch next ".$limit ." rows only";
        }
        if($status!="")
        {
            $subq = " WHERE t.task_status='".$status."'";
            /* if ($status == "completed") {
                 $subq = " WHERE t.task_status ='completed'";
             }*/
            if($status =="notstarted")
            {
                $subq = "WHERE (t.task_status ='notstarted' OR  t.task_status = 'on_way')";
            }
            if($category_id!="")
                $subq.=" AND ql.category_id=".$category_id."";
        }
        else
        {
            $subq = "WHERE t.task_status  !='completed'";
            if($completed_flag)
                $subq = "WHERE t.task_status  ='completed'";

            if($category_id!="")
                $subq.=" AND ql.category_id=".$category_id."";
        }



        if($extq!="")
        {
            $subq.=$extq;
        }


        $sql = "SELECT  t.*, ql.list_title, c.company_name, c.license_info, c.pro_name, c.pro_email,c.pro_contact_no,    c.company_name_arabic, i.first_name AS 'inspector_name',
          ia.first_name  AS 'auditor_name',  ct.type_name, ct.id AS 'category_id' , tm.media_path  AS 'inspector_media',
           tm2.media_path AS 'co_inspector_media', tm3.media_path AS 'manager_media'
         FROM
           tasks t
           LEFT JOIN questionnaire_list ql  ON ql.id = t.list_id
           LEFT JOIN companies c ON c.id = t.company_id
           LEFT JOIN inspectors i ON i.id = t.inspector_id
           LEFT JOIN inspectors ia  ON ia.id = t.auditor_id
           LEFT JOIN company_types ct ON ct.id = ql.category_id
           LEFT JOIN tourism_media tm ON tm.id =  t.inspector_signiture
           LEFT JOIN tourism_media tm2 ON tm2.id =  t.co_inspector_signiture
           LEFT JOIN tourism_media tm3 ON tm3.id =  t.manager_signiture ".$subq." order by t.due_date, t.priority  desc   ".$limitq;
        $data = $this->runQuery($sql);
        if ($completed_flag=="") {
            $result =  $data;
        } else {
            if(is_array($data) && count($data)>0)
            {
                foreach($data as $value)
                {
                    $value['violations'] =  $this->get_violation_on_task($value['id']);
                    $value['warnings'] =  $this->get_warnings_on_completed_tasks($value['id']);
                    $result[] = $value;
                }
            }
        }

        return $result;
    }

    function get_task_list_by_status($type, $status , $category='', $company_id='',  $start_date='', $end_date='', $inspector_id='')
    {
        $result= array();
        $subq="";
        $inspectorq = "";


        if ($status == "warning") {
            $subq = " AND t.id IN (SELECT task_id FROM warnings)";
        } else if ($status == "violation") {
            $subq .= " AND t.id IN (SELECT task_id FROM violation_history)";
        }
        else if($status=="waiting_for_audit")
        {
            $type = "waiting_for_audit";
        }
        else if($status=="audited")
        {
            $subq .= " AND t.is_audited=1";
        }
        else if($status=="unfinished")
        {
            $type = "unfinished";
        }
        else if($status=="notstarted")
        {
            $type = "notstarted";
        }
        else if($status=="on_way")
        {
            $type = "on_way";
        }
        else if($status=="started")
        {
            $type = "started";
        }







        if ($category != "") {
            $subq .= "  AND ql.category_id=".$category."";
        }

        if ($start_date != "" && $end_date != "") {
            $subq .= " AND (t.due_date >='".$start_date."'  AND t.due_date <='".$end_date."')";
        }

        if($company_id!="")
        {
            $subq.= " AND t.company_id=".$company_id."";
        }

        if($inspector_id!="")
        {
            $inspectorq = " AND t.inspector_id=".$inspector_id."";
        }
        $sql = "SELECT  t.*, ql.list_title, c.company_name, c.license_info, c.company_name_arabic, c.pro_name, c.pro_email,c.pro_contact_no, i.first_name AS 'inspector_name',
           ia.first_name  AS 'auditor_name',  ct.type_name, ct.id AS 'category_id' , tm.media_path  AS 'inspector_media',
            tm2.media_path AS 'co_inspector_media', tm3.media_path AS 'manager_media'
          FROM
            tasks t
            LEFT JOIN questionnaire_list ql  ON ql.id = t.list_id
            LEFT JOIN companies c ON c.id = t.company_id

            LEFT JOIN inspectors i ON i.id = t.inspector_id
            LEFT JOIN inspectors ia  ON ia.id = t.auditor_id
            LEFT JOIN company_types ct ON ct.id = ql.category_id
            LEFT JOIN tourism_media tm ON tm.id =  t.inspector_signiture
            LEFT JOIN tourism_media tm2 ON tm2.id =  t.co_inspector_signiture
            LEFT JOIN tourism_media tm3 ON tm3.id =  t.manager_signiture
        WHERE t.task_status='".$type."'".$subq." ".$inspectorq." order by t.due_date, t.priority  desc ";

        $data = $this->runQuery($sql);

        if (is_array($data) && count($data) > 0) {
            foreach ($data as $value) {
                if ($status == "warning") {
                    $value['violations'] = "";
                    $value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
                } else if ($status == "violation") {
                    $value['violations'] = $this->get_violation_on_task($value['id']);
                    $value['warnings'] = "";

                } else {
                    $value['violations'] = $this->get_violation_on_task($value['id']);
                    $value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
                }

                if($status=="successfull")
                {
                    if(isset($value['violations'][0]) || isset($value['warnings'][0]))
                        continue;
                }
                $result[] = $value;
            }
        }

        return $result;
    }

    function getTaskResultDetails($task_id)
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
                  t.externalNotes,
                  ct.type_name,
                  ct.is_dst_category,
                  ct.id AS 'category_id',
                  it.ins_type_name,
                  it.ins_type_name_arb,
                  t.incidentID,
                  t.subvenu_verification_id,
                  inc.notes,
                  tsd.plate_number AS 'safari_driver_plate_number', 
                  tsd.driver_license_number AS 'safari_driver_license_number', 
                  drd.name AS 'drd_name',
                  drd.name_arb AS 'drd_name_arabic',
                  t.dnrd_notes,
                 t.is_dnrd_task,
                  (
                     select count(qeo.value)  as [unmet] from [results] r , question_extra_option qeo 
                        where r.extra_option_id = qeo.id
                        and r.task_id =  ".$task_id." and qeo.value =  'Unmet'
            
                     ) as 'unmetCount' , ccr.reason as 'complaintCloseReason'


                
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
                LEFT JOIN
                  company_types ct
                ON
                  ct.id = ql.category_id
                    
                left join inspection_types it  on it.id = t.inspection_type_id
                left join incidents inc on inc.id = t.incidentID
                left join task_safari_driver tsd on tsd.task_id = t.id  
               left join dnrd_list drd  on drd.id = t.dnrd_id
                left join complaint_closer_reason ccr on ccr.id =  t.complaint_note_id

                WHERE
                  t.id = ".$task_id."";

        $data = $this->runQuery($sql, true);

        if(is_array($data) && count($data)>0)
        {
            if($data["is_subvenue_task"] ==1)
            {
                $subVenuQuery = "select
                      sbv.subVenue
                      from [subvenues_tasks] sbvt, [subvenues] sbv
                      where sbvt.subVenueID =  sbv.id 
                      and sbvt.taskID = ".$task_id."";
                $subVenuData = $this->runQuery($subVenuQuery, true);

                if(isset($subVenuData["subVenue"]) && $subVenuData["subVenue"]!="")
                {
                    $data["sub_venue"] = $subVenuData["subVenue"];
                }

            }
            

            if($data["task_status"] == "completed" || $data["waiting_for_audit"] == 1)
            {

                if($data['company_name'] =="")
                {
                    $driverData = $this->getDriverNameByTaskID($data["id"]);
                    if(is_array($driverData) && isset($driverData["fullName"]))
                    {
                        $data["driverName"] =  $driverData["fullName"];
                        $data["driverID"] =  $driverData["id"];
                    }
                    //$value['permit_details'] = $this->get_table_colums("e_permits", " permitID, reportID , subVenue", " WHERE id = ".$value['permit_ID']."", true);
                }



                $data['inspector_notes'] = $this->getTaskInspectorNotes($data['id']);

                if($data["is_pool_task"] == 1){
                    $grabRecord = $this->get_table_colums('task_inspectors', 'grab_time, book_datetime', " WHERE  taskID = ".$task_id."", true);
                    if(isset($grabRecord["grab_time"]) && $grabRecord["grab_time"] > 0)
                    {
                        $data["grab_time"] =  $grabRecord["grab_time"];
                        $data["booked_datetime"] =  $grabRecord["book_datetime"];
                    }
                }
                
                if(isset($data["subvenu_verification_id"]) && $data["subvenu_verification_id"] != "" && $data["subvenu_verification_id"] > 0)
                {
                    $data["subVebueVerificationResult"] =  $this->getSubVenueVerificationResult($data['id']);
                }

            }



            if($data["incidentID"] && $data["incidentID"]!=""){
                $data["incident_media"] =  $this->getIncidentMediaByID($data["incidentID"]);
            }
            $data['inspectors'] = $this->getTaskInspectors($data['id']);
            if(isset($data["is_dst_category"]) && $data["is_dst_category"]==1)
            {
                $data['violations'] = $this->get_violation_on_task_for_dst($data['id']);
            }else if ($data["unmetCount"] > 0)
            {
                $data['violations'] = $this->get_violation_on_task_for_hhclassification($data['id']);
            }
            else
            {
                $data['violations'] = $this->get_violation_on_task($data['id']);
            }

            $data['warnings'] =$this->get_task_warnings($data['id']);
            return $data;

        }
        else
        {
            return false;
        }



    }
    
    function getSubVenueVerificationResult($id)
    {
        $sql = "  select
              svt.id, svt.status, svt.inspector_id, svt.media_id, svt.note, svt.submit_time, svt.task_id,
              tm.media_path, i.first_name as 'inspectorName'
              from [subvenue_verification_task] svt
              left join tourism_media tm on tm.id =  svt.media_id
              left join inspectors i on i.id = svt.inspector_id
              where svt.task_id =  ".$id." order by svt.task_id desc ";
        return  $this->runQuery($sql, true);
    }
    
    

    function  get_task_warnings($taskId)
    {
        $sql = "select  
                q.id , q.question_desc, q.question_desc_en
                from [results] r, question_extra_option  qeo, questions q 
                where r.extra_option_id = qeo.id
                and q.id= r.question_id
                and qeo.value=N'تحذير' and r.task_id = ".$taskId."";

        return $this->runQuery($sql);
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


    function getTaskInspectors($taskID)
    {

        $sql = "SELECT  i.id , i.first_name as 'name'  FROM task_inspectors  ti
        left join tasks t on t.id =  ti.taskID
        left join inspectors i on i.id =  ti.inspectorID
        where ti.taskID = ".$taskID."";

        return $this->runQuery($sql);
    }

    function getTaskInspectorsAndToken($taskID)
    {

        $sql = "SELECT

                t.id, i.first_name as 'name', c.company_name, c.company_name_arabic, i.device_token , i.active_lang, i.id as 'inspector_id'
                from tasks t

                left join companies c on c.id =  t.company_id
                left join task_inspectors ti on ti.taskID =  t.id
                left join inspectors i on i.id = ti.inspectorID

                where t.id = ".$taskID."";

        return $this->runQuery($sql);
    }

    function getTaskInspectorNotes($taskID)
    {
        $sql = "SELECT  i.id, i.first_name as 'name', ins_notes.taskNotes , ins_notes.startDateTime , ins_notes.completedDateTime, ins_notes.taskDuration, ins_notes.onWayDuration, tm.media_path as 'ins_signiture' FROM inspection_notes ins_notes
              left join inspectors i on i.id = ins_notes.inspectorID left join tasks t on t.id = ins_notes.taskID
              left join tourism_media tm on tm.id = ins_notes.inspectorSigniture where t.id = ".$taskID."";

        return $this->runQuery($sql);
    }

    function get_vioaltion_warning_tasks($status='')
    {
        $subq="";
        if ($status == "warning") {
            $subq = " AND t.id IN (SELECT task_id FROM warnings)";
        } else if ($status == "violation") {
            $subq .= " AND t.id IN (SELECT task_id FROM violation_history)";
        }
        else
        {
            $subq = " AND ( t.id IN (SELECT task_id FROM warnings)  OR t.id IN (SELECT task_id FROM violation_history))";
        }


        $sql = "SELECT
          t.*, ql.list_title, c.company_name, c.company_name_arabic, CONCAT(i.first_name, ' ', i.last_name) AS 'inspector_name',ct.type_name, ct.id AS 'category_id'
        FROM tasks t

        LEFT JOIN questionnaire_list ql ON ql.id = t.list_id
        LEFT JOIN companies c ON c.id =  t.company_id
        LEFT JOIN inspectors i ON i.id = t.inspector_id
        LEFT JOIN company_types ct ON ct.id = ql.category_id
        WHERE t.task_status='completed' ".$subq;
        $data = $this->runQuery($sql);

        if (is_array($data) && count($data) > 0) {
            foreach ($data as $value) {
                $value['violations'] = $this->get_violation_on_task($value['id']);
                $value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
                $value['media'] = $this->getResultMedia();
                $result[] = $value;
            }
        }

        return $result;
    }

    function get_violation_on_task($task_id)
    {
        $sql = "SELECT 
       vh.violationAmount, v.first_amount , v.violation_code, v.violation_name as 'violation_name_en',  v.violation_name_arabic as 'violation_name', r.notes
        FROM violation_history vh, results r, violations v
        WHERE vh.violation_id = v.id
        AND vh.result_id = r.id
        AND vh.task_id =  ".$task_id."";

        return $this->runQuery($sql);
    }

    function get_violation_on_task_for_dst($task_id)
    {
        $sql = "SELECT 
            vh.violationAmount, q.question_desc 'violation_name',q.question_desc_en 'violation_name_en',  ccl.name 'violation_code', ccl.name_arabic 'violation_code_arabic', r.notes
            FROM violation_history vh, results r, questions q , classification_categories ccl 
            WHERE q.id= vh.question_id
            AND vh.result_id = r.id
            and ccl.id= q.classification_category_id
            AND vh.task_id=".$task_id."";

        return $this->runQuery($sql);
    }



    function get_violation_on_task_for_hhclassification($task_id)
    {
        $sql = " select  
                q.question_desc as 'violation_name', q.question_desc_en as 'violation_name_en'
                from [results] r , question_extra_option qeo , question_options qo , questions q 
                where r.extra_option_id = qeo.id
                and qeo.option_id =  qo.id
                and qo.question_id =  q.id
                and r.task_id =  ".$task_id." and ( qeo.value =  'Unmet'  OR   qeo.value =  N'مخالف')";

        return $this->runQuery($sql);
    }

    function get_warnings_on_completed_tasks($task_id)
    {
        /* $sql = "SELECT
         w.warning_duration
         FROM warnings w
         WHERE   w.task_id  = ".$task_id."";
         return $this->runQuery($sql);*/
        return false;
    }
    function get_assigned_list_count()
    {
        $sql = "SELECT
        count(ial.id) as 'count'
        FROM inspector_assigned_list  ial
        LEFT JOIN inspectors i ON i.id = ial.inspector_id
        LEFT JOIN questionnaire_list ql ON ql.id = ial.list_id";
        $result  = $this->runQuery($sql);
        return $result['count'];
    }

    function getQuestionsList($limit='', $start='', $group_id="")
    {
        $result = array();
        $subq="";
        if($group_id!=""){
            $subq = "  WHERE ct.group_id=".$group_id."";
        }
        $limitq= "";
        /*
        $limitq = "";
               if($limit!="" && $start!="")
                   $limitq = " offset ".$start." rows fetch next ".$limit ." rows only";*/

        $sql = "SELECT
          ql.*,
          ct.type_name,
          (SELECT
            COUNT(questions.id)
          FROM
            questions
          WHERE ql.id = questions.list_id) AS 'questions_count'
        FROM
          questionnaire_list ql

          LEFT JOIN company_types ct ON ct.id = ql.category_id ".$subq.$limitq;
        $data  = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $list)
            {
                $list['assigned_inspector'] =  $this->get_assigned_inspector($list['id']);
                $result[] =  $list;
            }
        }
        return $result;
    }


    function get_assigned_inspector($list_id)
    {
        $sql = "select
	STUFF((SELECT ',' + (CONCAT(i.first_name,'-', i.last_name))
	FROM inspectors i 
	WHERE  i.id = al.inspector_id and al.list_id = ".$list_id."
	FOR XML PATH('')),1,1,'') AS 'assigned_inspector'

from inspector_assigned_list al
where al.list_id =  ".$list_id."";

        $data = $this->runQuery($sql, true);
        return (isset($data['assigned_inspector']) && $data['assigned_inspector']!="")?$data['assigned_inspector']:false;
    }

    //old assigned isnpector fucntion
    /*function get_assigned_inspector($list_id)
    {
         $sql = "SELECT
        GROUP_CONCAT( CONCAT(i.first_name, ' ', i.last_name)) AS 'assigned_inspector'
        FROM inspector_assigned_list al
        LEFT JOIN inspectors i ON i.id = al.inspector_id
        LEFT JOIN questionnaire_list ql ON ql.id = al.list_id
        WHERE ql.id =  ".$list_id."";

        $data = $this->runQuery($sql, true);
        return $data['assigned_inspector'];
    }*/
    function get_list_questions($id, $is_result_flag = '', $question_id='', $is_dst="")
    {
        $result = array();
        $extra_q = "";
        $taskq = "";
        $classificationFlag = false;

        $questionerData = $this->runQuery("select category_id from questionnaire_list  where id = ".$id."", true);


        if(isset($questionerData["category_id"]) && $questionerData["category_id"] >0)
        {
            $listData = $this->runQuery("select * from company_types  where id = ".$questionerData["category_id"]."", true);
            if(isset($listData["id"]) && isset($listData["classification_flag"]) && $listData["classification_flag"]==1)
            {
                $classificationFlag= true;
                $result["is_classification_list"]= "yes";
            }
        }

        if($classificationFlag)
        {
            if($question_id!="")
            {
                $extra_q = " AND q.id=".$question_id."";
            }
            if($is_result_flag!="")
            {
                $sql = "select q.*,  cc.name 'category_name', cc.name_arabic 'category_name_arabic',  i.id as 'inspectorID', i.first_name as 'name', r.entry_datetime as 'completed_datetime' , (select count(id) from violation_history where question_id= q.id and task_id= ".$is_result_flag.") as 'violation_count',
            (select count(id) from warnings where question_id = q.id and task_id= ".$is_result_flag.") as 'warning_count'
               from 
               questions q
               left join  results r on  q.id = r.question_id 
               left join inspectors i on i.id = r.inspector_id 
               left join classification_categories cc on cc.id = q.classification_category_id where r.task_id = ".$is_result_flag.$extra_q;
            }
            else
            {
                $sql = "SELECT q.*,cc.name 'category_name', cc.name_arabic 'category_name_arabic', (select count(id) from violation_history where question_id= q.id ) as 'violation_count',
                (select  count(id) from warnings where question_id = q.id ) as 'warning_count' FROM questions q   left join classification_categories cc on cc.id = q.classification_category_id WHERE q.list_id   = ".$id.$extra_q;

            }

            $data = $this->runQuery($sql);
            if(is_array($data) && count($data)>0)
            {
                foreach($data as $question)
                {
                    if ($is_result_flag!="") {
                        $question_notes = $this->get_table_colums('results', 'id, notes', ' WHERE question_id=' . $question['id'] . ' AND task_id=' . $is_result_flag . '', true);

                        $question["result_id"] =  $question_notes["id"];
                        if(isset($question_notes['id']))
                        {
                            $question['media'] = $this->getResultMedia($question_notes['id']);
                            $is_canceled  =  $this->get_table_colums("violation_history", "is_canceled", " WHERE task_id=".$is_result_flag." AND  result_id=".$question_notes["id"]."", true);

                            if(isset($is_canceled["is_canceled"])){
                                $question["is_canceled"] =  $is_canceled["is_canceled"];
                            }

                        }

                        if (isset($question_notes['notes'])) {
                            $question['notes'] = $question_notes['notes'];
                        }

                    }
                    $question['options'] = $this->get_question_options($question['id'], $is_result_flag);

                    if(isset($is_dst) && $is_dst!="")
                    {
                        $question["dst_grades"]= $this->getDSTGrades($question["id"]);
                    }
                    /*if(isset($question["classification_category_id"]) && is_numeric($question["classification_category_id"]) && $question["classification_category_id"] >0)
                    {
                       // $result[$question["classification_category_id"]]["category_name"] = $question["category_name"];
                        //$result[$question["classification_category_id"]]["category_name_arabic"] = $question["category_name_arabic"];
                        $result[$question["classification_category_id"]][] = $question;
                    }*/
                    $result[] = $question;

                }

            }

        }else{

            if($question_id!="")
            {
                $extra_q = " AND q.id=".$question_id."";
            }
            if($is_result_flag!="")
            {
                $sql = "select q.*, i.id as 'inspectorID', i.first_name as 'name', r.entry_datetime as 'completed_datetime' , (select count(id) from violation_history where question_id= q.id and task_id= ".$is_result_flag.") as 'violation_count',
            (select  
            count(results.id)
            from results,  question_extra_option 
            where results.question_id=q.id AND  results.extra_option_id = question_extra_option.id
            and question_extra_option.value=N'تحذير' and results.task_id = ".$is_result_flag.") as 'warning_count'
                        from questions q, results r , inspectors i  where q.id = r.question_id and i.id = r.inspector_id  and r.task_id = ".$is_result_flag.$extra_q;
            }
            else
            {
                $sql = "SELECT q.*, (select count(id) from violation_history where question_id= q.id ) as 'violation_count',
        (select  count(id) from warnings where question_id = q.id ) as 'warning_count' FROM questions q  WHERE q.list_id   = ".$id.$extra_q;

            }

            $data = $this->runQuery($sql);
            if(is_array($data) && count($data)>0)
            {
                foreach($data as $question)
                {
                    if ($is_result_flag!="") {
                        $question_notes = $this->get_table_colums('results', 'id, notes', ' WHERE question_id=' . $question['id'] . ' AND task_id=' . $is_result_flag . '', true);

                        $question["result_id"] =  $question_notes["id"];
                        if(isset($question_notes['id']))
                        {
                            $question['media'] = $this->getResultMedia($question_notes['id']);
                            $is_canceled  =  $this->get_table_colums("violation_history", "is_canceled", " WHERE task_id=".$is_result_flag." AND  result_id=".$question_notes["id"]."", true);

                            if(isset($is_canceled["is_canceled"])){
                                $question["is_canceled"] =  $is_canceled["is_canceled"];
                            }

                        }

                        if (isset($question_notes['notes'])) {
                            $question['notes'] = $question_notes['notes'];
                        }

                    }
                    $question['options'] = $this->get_question_options($question['id'], $is_result_flag);
                    $result[] = $question;
                }

            }

        }
        return $result;
    }


    function getResultMedia($id)
    {
        $sql = "SELECT
        m.id, m.media_path, m.media_type, r.notes
        FROM user_uploaded_media um, tourism_media m, results r
        WHERE m.id = um.media_id
        AND r.id = um.result_id
        AND um.result_id =  ".$id."";
        return $this->runQuery($sql);
    }

    function get_question_options($question_id, $is_result_flag = false)
    {
        $result = array();
        $data =  $this->runQuery("SELECT * FROM question_options WHERE question_id = ".$question_id."");
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $option)
            {
                if($option['option_type']=="radio" ||$option['option_type']=="checkbox" ||$option['option_type']=="drop_down")
                {
                    $option['extra_options'] = $this->get_extra_options($option['id'], $is_result_flag);
                } else {
                    if($is_result_flag)
                        $option['is_selected'] = $this->check_is_option_is_selected($option['id'], $is_result_flag);
                }
                if ($is_result_flag) {
                    if ($option['option_type'] == "request_to_attend") {
                        $option['date'] = $this->get_option_date($option['id'], $is_result_flag);
                    } else if ($option['option_type'] == "warning") {

                        $option['warning_duration'] = $this->get_option_date($option['id'], $is_result_flag);
                    }
                }


                $result[] = $option;
            }
        }
        return $result;

    }

    function get_option_date($id, $task_id)
    {
        $date = "";
        $data=  $this->runQuery("SELECT request_date from results where task_id = ".$task_id." AND extra_option_id=".$id."", true);
        if(isset($data['request_date']))
        {
            $date = $data['request_date'];
        }

        return $date;
    }
    function get_extra_options($id, $task_id = false)
    {
        $result = array();
        $sql = "SELECT
               eo.*,  v.violation_name,  v.violation_code, CONCAT(v.violation_code, ' ', v.violation_name_arabic) AS 'valication_code'
               FROM question_extra_option eo
               LEFT JOIN violations v ON v.id = eo.violation_id WHERE option_id = ".$id."";

        $data =   $this->runQuery($sql);
        if ($task_id) {
            if (is_array($data) && count($data) > 0) {
                foreach ($data as $value) {
                    $value['is_selected'] =  $this->check_is_option_is_selected($value['id'], $task_id);
                    $result[] = $value;
                }
            }
            else
            {
                $result =  $data;
            }
        } else {
            $result = $data;
        }
        return $result;
    }

    function check_is_option_is_selected($id, $task_id)
    {
        $result = 0;
        $sql = "SELECT id FROM results WHERE extra_option_id = ".$id." AND task_id = ".$task_id."";
        $data = $this->runQuery($sql, true);
        if(is_array($data) && count($data)>0)
        {
            $result = 1;
        }
        return $result;

    }

    function getActualQuestionsList($limit='', $start='')
    {
        $limitq = "";
        if($limit!="" && $start!="")
            $limitq = " offset ".$start." rows fetch next ".$limit ." rows only";

        $sql = "SELECT
        q.*, ql.list_title
        FROM questions q

        LEFT JOIN questionnaire_list ql ON ql.id = q.list_id ".$limitq;
        return $this->runQuery($sql);
    }

    function get_area_record($limit='', $start='')
    {
        $limitq = "";
        if($limit!="" && $start!="")
            $limitq = " offset ".$start." rows fetch next ".$limit ." rows only";

        $sql = "SELECT * FROM areas a ".$limitq;
        return $this->runQuery($sql);
    }

    function getCompanies($parameters="", $limit=PER_PAGE, $start=0)
    {
        $limitq = "";
        $activityCodeQ = "";
        if(!isset($parameters["pagination"]))
        {
            $limitq = " order by c.id offset ".$start." rows fetch next ".$limit ." rows only";
        }

        $activityJoin = "";
        $subq = "";

        if (isset($parameters["license_no"])  && $parameters["license_no"]!= "") {
            $subq .= ($subq!="") ?"  AND ( c.license_info like '%" . $parameters["license_no"] . "%' )":"  ( c.license_info like '%" . $parameters["license_no"] . "%')";
        }
        if (isset($parameters["name"]) && $parameters["name"]!= "") {

            $subq .=  ($subq!="") ? " AND  ( contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"'))": " ( contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"'))";
            //$subq.= ($subq!="")?"  AND ( c.company_name like '%" . $parameters["name"] . "%'  OR c.company_name_arabic like '%".$parameters["name"]."%') " :"  ( c.company_name like '%" . $parameters["name"] . "%'  OR c.company_name_arabic like '%".$parameters["name"]."%') ";
        }

        if (isset($parameters["address"]) && $parameters["address"] != "") {
            $subq.= ($subq!="")?" AND c.address like N'%" . $parameters["address"] . "%'":"  c.address like N'%" . $parameters["address"] . "%'";
        }

        if (isset($parameters["activity_code"]) && $parameters["activity_code"] != "") {
            $activityJoin = " left join company_activity_code cac on cac.company_id =  c.id ";

            $subq.= ($subq!="")?" AND cac.activity_id = ".$parameters["activity_code"]."":"  cac.activity_id = ".$parameters["activity_code"]."";
        }

        if (isset($parameters["is_closed"])  && $parameters["is_closed"]==0) {
            $subq .= ($subq!="") ?" AND c.is_closed = 0 ":" c.is_closed = 0 ";
        }

        if(isset($parameters["includeAC"]))
        {
            $activityCodeQ = ", (select STUFF (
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
            WHERE ac.id = cac.activity_id and cac.company_id= c.id FOR XML PATH ('')),
            1,
            1,
            ''
          ) ) as 'activity_codes'";
        }
        if ($subq != "") {
            $subq = " WHERE " . $subq . "";
        }
        $sql = "select
              DISTINCT c.id, c.company_name, c.company_name_arabic, c.license_info, c.address, license_issue_date, license_expire_date ".$activityCodeQ."
              from companies c  ".$activityJoin.$subq.$limitq;


        return $this->runQuery($sql);
    }

    //2016-12-20 - ims-38 point
    function getCompaniesCount($parameters = array())
    {
        $total_count = 0;
        $activityJoin = "";
        $subq = "";



        if (isset($parameters["license_no"])  && $parameters["license_no"]!= "") {
            $subq .= ($subq!="") ?"  AND c.license_info like '%" . $parameters["license_no"] . "%'":"   c.license_info like '%" . $parameters["license_no"] . "%'";
        }
        if (isset($parameters["name"]) && $parameters["name"]!= "") {

            $subq .=  ($subq!="") ? " AND contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"')": "contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"')";
            // $subq.= ($subq!="")?"  AND ( c.company_name like N'%" . $parameters["name"] . "%'  OR c.company_name_arabic like N'%".$parameters["name"]."%') " :"  ( c.company_name like N'%" . $parameters["name"] . "%'  OR c.company_name_arabic like N'%".$parameters["name"]."%') ";
        }

        if (isset($parameters["address"]) && $parameters["address"] != "") {
            $subq.= ($subq!="")?" AND c.address like N'%" . $parameters["address"] . "%'":"  c.address like N'%" . $parameters["address"] . "%'";
        }

        if (isset($parameters["activity_code"]) && $parameters["activity_code"] != "") {
            $activityJoin = " left join company_activity_code cac on cac.company_id =  c.id ";

            $subq.= ($subq!="")?" AND cac.activity_id = ".$parameters["activity_code"]."":"  cac.activity_id = ".$parameters["activity_code"]."";
        }

        if (isset($parameters["is_closed"])  && $parameters["is_closed"]==0) {
            $subq .= ($subq!="") ?" AND c.is_closed = 0 ":" c.is_closed = 0 ";
        }

        if(isset($parameters["includeAC"]))
        {
            $activityCodeQ = ", (select STUFF (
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
            WHERE ac.id = cac.activity_id and cac.company_id= c.id FOR XML PATH ('')),
            1,
            1,
            ''
          ) ) as 'activity_codes'";
        }
        if ($subq != "") {
            $subq = " WHERE (" . $subq . ")";
        }



        $sql = "select
              count(DISTINCT(c.id)) as 'total_count' 
              from companies c ".$activityJoin.$subq;

        $data =  $this->runQuery($sql, true);

        if(is_array($data) && isset($data["total_count"]) && $data["total_count"] > 0)
        {
            $total_count =  $data["total_count"];
        }

        return $total_count;
    }

    function geCompanyInfo($id)
    {
        $sql = "SELECT
        c.*, ct.type_name
        FROM companies c
        LEFT JOIN  company_types ct ON ct.id = c.type_id
        WHERE c.id =  ".$id."";
        return $this->runQuery($sql, true);
    }
    function getCompaniesFilter($category_id = '', $type="")
    {
        $subq = "";
        $catq = "";
        $orderBy = "";
        $extraQuery = "";
        if ($category_id != "") {
            $catq = " ct.id = " . $category_id . "";
        }

        if ($type == "rating") {
            $orderBy = " ORDER BY c.earned_rating DESC";
        }
        if ($type == "violation") {
            $subq = " c.id IN (SELECT company_id FROM violation_history)";
        } else if ($type == "warning") {
            $subq = "  c.id IN (SELECT company_id FROM warnings)";
        } else if ($type == "pending_tasks") {
            $subq = "  c.id IN (SELECT company_id FROM tasks WHERE task_status= 'notstarted')";
        }

        if ($catq != "" && $subq != "") {
            $extraQuery = " WHERE " . $subq . "  AND " . $catq;
        } else if ($catq != "" && $subq == "") {
            $extraQuery = " WHERE " . $catq;
        } else if ($catq == "" && $subq != "") {
            $extraQuery = " WHERE " . $subq;
        }



        $sql = "select

      c.*, ct.type_name
      from companies c
      LEFT JOIN	 company_activity_code cac on cac.company_id =  c.id
      left  join activity_codes  ac on ac.id =  cac.activity_id
      left join category_activity_code mcac  on ac.id =  mcac.activity_id
      left JOIN company_types ct on ct.id =  mcac.category_id ".$extraQuery.$orderBy;
        return $this->runQuery($sql);
    }

    function getInspectorAssignedGroups()
    {
        $sql = "SELECT
            g.id,
            g.group_name,
            STUFF((SELECT ',' + (CONCAT(i.id,'-', i.first_name))
            FROM inspectors i , assigned_group ag 
            WHERE  i.id = ag.inspector_id   and ag.group_id=  g.id
            FOR XML PATH('')),1,1,'') AS 'inspectors'
            FROM
            groups g";
        return $this->runQuery($sql);
    }


    function get_task_reslts()
    {
        $sql = "SELECT

        r.*, t.list_id, t.task_name,t.task_notes, i.first_name, i.last_name
        FROM results r
        LEFT JOIN tasks t ON t.id = r.task_id
        LEFT JOIN inspectors i ON i.id = r.inspector_id";
        return $this->runQuery($sql);
    }

    function get_company_ranking($category_id="")
    {
        /* $sql = "SELECT
         c.company_name, c.company_name_arabic,
         SUM(t.company_earned_points) AS 'total_earned_points'
         FROM tasks t

         LEFT JOIN companies c ON c.id = t.company_id

         WHERE t.task_status = 'completed'
         GROUP BY c.id
         ORDER BY SUM(t.company_earned_points)  DESC ";*/

        $typeq = "";
        if ($category_id != "") {
            $typeq = " WHERE type_id = " . $category_id . "";
        }

        $sql = "SELECT  id, company_name, earned_rating AS 'total_earned_points'
        FROM companies ".$typeq." ORDER BY earned_rating DESC ";
        return $this->runQuery($sql);
    }

    function get_inspector_ranking($inspector_id='', $singe_row=false)
    {
        $subq= "";

        if($inspector_id!="")
        {
            $subq = " WHERE i.id=".$inspector_id."";
        }
        /* $sql = "SELECT
         SUM(t.inspector_earned_points) AS 'total_earned_points',
         CONCAT(i.first_name, ' ', i.last_name) AS 'name'
         FROM tasks t

         LEFT JOIN inspectors i ON i.id = t.inspector_id
         LEFT JOIN groups g ON g.id = t.group_id

         WHERE t.task_status = 'completed' ".$subq."
         GROUP BY i.id
         ORDER BY SUM(t.inspector_earned_points)  DESC ";*/

        $sql = "SELECT
          i.id,
          CONCAT(
            i.first_name,
            ' ',
            i.last_name
          ) AS 'name',
          i.earned_ratings AS 'total_earned_points' ,
          (SELECT ROUND(AVG(rating),1) FROM inspector_rating WHERE inspector_rating.inspector_id = i.id) AS 'feedback'
         FROM
          inspectors i".$subq."
        ORDER BY i.earned_ratings DESC";
        return $this->runQuery($sql, $singe_row);
    }

    function get_inspectors_by_group($group_id)
    {
        $sql = "SELECT
        CONCAT(i.first_name, ' ', i.last_name) AS 'name', i.id
        FROM assigned_group ag
        LEFT JOIN inspectors i ON i.id = ag.inspector_id
        WHERE ag.group_id = ".$group_id."";

        return $this->runQuery($sql);
    }

    function get_inspector_assigned_groups($inspector_id)
    {
        $sql = "SELECT
        g.group_name
        FROM assigned_group ag
        LEFT JOIN groups g ON g.id = ag.group_id
        WHERE ag.inspector_id = ".$inspector_id."";
        return $this->runQuery($sql);
    }

    function get_ins_violations_count($id)
    {
        $sql = "SELECT
          t.task_name,
          t.task_notes,
          v.violation_code,
          v.violation_name,
          DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date',
          c.company_name, c.company_name_arabic
        FROM
          results r,
          question_extra_option eq,
          violations v,
          tasks t,
          companies c
        WHERE r.extra_option_id = eq.id
          AND eq.violation_id = v.id
          AND t.company_id = c.id
          AND r.inspector_id = ".$id." GROUP BY r.extra_option_id";
        return $this->runQuery($sql);

    }

    function get_company_violations($id)
    {
        $sql = "SELECT
         CONCAT(i.first_name, ' ', i.last_name) AS 'name', t.task_name, t.task_notes, v.violation_code, DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date'
         FROM
           results r,
           question_extra_option eq,
           violations v,
           tasks t ,
           inspectors i
         WHERE r.extra_option_id = eq.id
           AND eq.violation_id = v.id
           AND t.id = r.task_id
           AND i.id = t.inspector_id
           AND eq.violation_id > 0
           AND t.company_id =".$id."";

        return $this->runQuery($sql);

    }

    function get_inspector_assigned_companies($inspector_id)
    {
        $sql = "SELECT
          c.company_name, c.company_name_arabic, t.inspector_earned_points,DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date'
        FROM
          tasks t
          LEFT JOIN companies c
            ON c.id = t.company_id
        WHERE t.inspector_id = ".$inspector_id."
        GROUP BY c.id ";
        return $this->runQuery($sql);
    }

    function get_total_successfull_inspection($id)
    {
        $sql = "SELECT
        CONCAT(i.first_name, ' ', i.last_name) AS 'name', t.task_name,t.task_notes, DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date', t.company_earned_points, t.points_for_company

        FROM tasks t
        LEFT JOIN inspectors i ON i.id = t.inspector_id
        WHERE t.company_id = ".$id."
        AND t.points_for_company = t.company_earned_points
        AND t.task_status = 'completed'";

        return  $this->runQuery($sql);

    }

    function get_total_unsuccessfull_inspection($id)
    {
        $sql = "SELECT
                CONCAT(i.first_name, ' ', i.last_name) AS 'name', t.task_name,t.task_notes, DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date', t.company_earned_points, t.points_for_company

                FROM tasks t
                LEFT JOIN inspectors i ON i.id = t.inspector_id
                WHERE t.company_id = ".$id."
                AND t.points_for_company != t.company_earned_points
                AND t.task_status = 'completed'";

        return  $this->runQuery($sql);
    }

    function get_inspector_inspections($id)
    {
        $sql = "SELECT
        t.due_date, t.task_name,t.task_notes, c.company_name, c.company_name_arabic, t.inspector_earned_points, t.points_for_company, t.company_earned_points
        FROM tasks t
        LEFT JOIN companies c ON c.id = t.company_id
        WHERE t.inspector_id =".$id."";

        return $this->runQuery($sql);
    }

    function get_inspector_earned_points_report($id)
    {
        $sql = "SELECT
        t.task_name,t.task_notes, DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date', t.inspector_earned_points, t.points_for_inspector,  c.company_name, c.company_name_arabic
        FROM tasks t
        LEFT JOIN companies c ON c.id = t.company_id
        WHERE t.inspector_id = ".$id." AND t.task_status = 'completed'";
        return $this->runQuery($sql);
    }

    function get_total_company_inspections($id)
    {
        $sql = "SELECT
        CONCAT(i.first_name, ' ', i.last_name) AS 'name', t.task_name, t.task_notes,DATE_FORMAT( t.due_date, '%b %d %Y %h:%i %p') as 'due_date', t.company_earned_points, t.points_for_company
        FROM tasks t
        LEFT JOIN inspectors i ON i.id = t.inspector_id
        WHERE  t.company_id =  ".$id." AND t.task_status='completed'";
        return $this->runQuery($sql);
    }

    function get_active_inspector_listing($ins_status="", $selected_shift="", $role="", $id="", $group_id="")
    {

        $result= array();

        if($ins_status!="" && $selected_shift!="")
        {

            $data =  $this->getInspectorsByShiftIdAndStatus($selected_shift, $ins_status, $role, $id, $group_id);
            //$this->runQuery("SELECT i.first_name AS 'name', i.id , i.status, i.latitude, i.longitude, i.inactive_note FROM inspectors i WHERE   i.status != 'offline' ".$statusq);

            if(is_array($data) && count($data)>0)
            {
                foreach($data as $value)
                {
                    if($value['status'] == "on_way" || $value['status'] =="inspecting")
                    {
                        $value[$value['status']] =  $this->getOnWayOrInspectingCompany($value['id']);
                    }
                    $result[] =  $value;
                }
            }

        }

        return $result;

    }

    function getInspectorAndEstablishmentForMapByDateRange($parameters, $role="", $id="")
    {

        $inspectors =  array();
        $establishments = array();


        if($parameters["selected_shift"] !="" && $parameters["selected_status"]!="")
        {

            $Insdata =  $this->getInspectorsByShiftIdAndStatus($parameters["selected_shift"], $parameters["selected_status"], $role, $id);
            //$this->runQuery("SELECT i.first_name AS 'name', i.id , i.status, i.latitude, i.longitude, i.inactive_note FROM inspectors i WHERE   i.status != 'offline' ".$statusq);

            if(is_array($Insdata) && count($Insdata)>0)
            {
                foreach($Insdata as $value)
                {
                    $value["tasks"] =  $this->getActiveAndComplatedTasksByDateRange($value["id"],$parameters["start_date"], $parameters["end_date"] );
                    $value["is_inactive"] =  $this->getInspectorStatusByDateRange($value["id"],$parameters["start_date"], $parameters["end_date"] );
                    $inspectors[] =  $value;
                }
            }

        }

        if($parameters["categoryID"]!="")
        {
            $estData = $this->getCompaniesBySelectBound($parameters["categoryID"], $parameters["mapBounds"]);

            if(is_array($estData) && count($estData)>0)
            {
                foreach($estData as $estValue)
                {
                    $estValue["tasks"] =  $this->getActiveAndComplatedTasksByDateRange($estValue["id"],$parameters["start_date"], $parameters["end_date"], "establishment" );
                    $establishments[] =  $estValue;
                }
            }

        }

        $result =  array("inspectors"=>$inspectors, "establishments"=>$establishments);

        return $result;


    }

    private  function getInspectorStatusByDateRange($ID ,$startDate = "", $endDate = "")
    {
        $returnValue = "no";

        //$sql = "SELECT id FROM inspectors WHERE id = ".$ID." and (date(inactive_sdate) <= '".$startDate."' and date(inactive_edate) >= '".$endDate."' )";
        $sql = "SELECT id FROM inspectors WHERE id = ".$ID." and ( convert(datetime, convert(varchar(10), inactive_sdate, 102))  <= convert(varchar(10), '".$startDate."', 102))  and convert(varchar(10), inactive_edate, 102)  >= convert(varchar(10), '".$endDate."', 102)";

        $result = $this->runQuery($sql, true);
        if(is_array($result) && count($result)>0)
        {
            $returnValue = "yes";
        }
        return $returnValue;
    }

    private  function getActiveAndComplatedTasksByDateRange($ID ,$startDate = "", $endDate = "", $type="inspector")
    {

        $result = array();
        if($ID!="" && $startDate!="" && $endDate!="")
        {
            $subq = " i.id = ".$ID."";
            $notstartedq = "t.task_status = 'notstarted' or t.task_status = 'on_way' or t.task_status = 'started' or t.task_status = 'completed'";
            if($type =="establishment")
            {
                $subq = " t.company_id = ".$ID."";
                $notstartedq = "t.task_status = 'notstarted' or t.task_status = 'on_way' or t.task_status = 'started'";

            }

            $sql = "SELECT COUNT(CASE WHEN (".$notstartedq.") THEN 1 END) AS 'notstarted',
          COUNT(CASE WHEN t.task_status = 'completed' THEN 1 END) AS 'completed' FROM tasks t
            LEFT JOIN task_inspectors ti ON ti.taskID = t.id
            LEFT JOIN inspectors i ON i.id = ti.inspectorID where ".$subq." AND ( convert(datetime, convert(varchar(10), t.start_date_time, 102)) >=  convert(datetime, convert(varchar(10), '" . $startDate. "', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <= convert(datetime, convert(varchar(10), '" .$endDate . "', 102))  )";
            $result = $this->runQuery($sql, true);
        }

        return $result;
    }
    function getOnWayOrInspectingCompany($inspector_id)
    {
        $result = array();
        $data = $this->get_table_colums("inspector_current_task", "*", " WHERE inspectorID=".$inspector_id."", true);

        if(is_array($data) && count($data) >0 )
        {
            if($data["type"]=="task"){
                $sql = "SELECT c.latitude, c.longitude, c.company_name, c.company_name_arabic
              FROM inspector_current_task ict
              left join companies c on c.id = ict.companyID where ict.inspectorID = ".$inspector_id."";
                $result=  $this->runQuery($sql, true);
            }else{
                $zoneAssignID = $data["companyID"];
                $sql = " select
                      z.*
                       from zone_assignment za , zones z
                       where z.id= za.zone_id
                       and za.id = ".$zoneAssignID."";

                $result=  $this->runQuery($sql, true);

            }
        }


        return $result;
    }
    function get_active_companies_listing($mapBounds="")
    {

        $subQ = "";
        if(is_array($mapBounds) && count($mapBounds)>0)
        {
            $subQ = " AND (c.latitude  >= ".$mapBounds['seLat']." AND c.latitude <= ".$mapBounds['swLat'].") AND (c.longitude  >= ".$mapBounds['swLong']." AND c.longitude <= ".$mapBounds['seLong'].")";
        }
        $result= array();

        $sql = " Select
            DISTINCT(c.id),
            c.company_name,
            c.company_name_arabic,
            c.latitude,
            c.longitude
        from
            companies c,
            company_activity_code cac,
            activity_codes ac,
            category_activity_code mcac,
            company_types ct
        WHERE
            cac.company_id = c.id
            AND ac.id = cac.activity_id
            AND ac.id = mcac.activity_id
            AND ct.id = mcac.category_id
            AND c.sync_with_vms = 1
            AND c.latitude != 0
            AND c.longitude != 0".$subQ." ";

        return  $this->runQuery($sql);
    }

    function getCompaniesBySelectBound($category_id, $mapBounds="")
    {
        $subQ = "";
        if(is_array($mapBounds) && count($mapBounds)>0)
        {
            $subQ = " AND (c.latitude  >= ".$mapBounds['seLat']." AND c.latitude <= ".$mapBounds['swLat'].") AND (c.longitude  >= ".$mapBounds['swLong']." AND c.longitude <= ".$mapBounds['seLong'].")";
        }


        $sql = "select
             c.company_name, c.company_name_arabic, c.id , c.latitude, c.longitude
            from companies c

              LEFT JOIN	 company_activity_code cac on cac.company_id =  c.id
              left  join activity_codes  ac on ac.id =  cac.activity_id
              left join category_activity_code mcac  on ac.id =  mcac.activity_id
              left JOIN company_types ct on ct.id =  mcac.category_id
        where ct.id =  ".$category_id." AND c.latitude!=0 AND  c.longitude!=0 ".$subQ;

        return $this->runQuery($sql);


    }

    function getCompaniesByPolygon($category_id, $lat='', $lng='', $distance=1)
    {
        $subQ = "";



        $sql = "select
             c.company_name, c.company_name_arabic, c.id , c.latitude, c.longitude , 
             ( 3959 * acos( cos( radians( ".$lat.") ) 
              * cos( radians( latitude ) ) 
              * cos( radians( c.longitude ) - radians( ".$lng.") ) 
              + sin( radians( ".$lat.") ) 
              * sin( radians( c.latitude ) ) ) ) AS distance 
            from companies c

              LEFT JOIN	 company_activity_code cac on cac.company_id =  c.id
              left  join activity_codes  ac on ac.id =  cac.activity_id
              left join category_activity_code mcac  on ac.id =  mcac.activity_id
              left JOIN company_types ct on ct.id =  mcac.category_id
        where ct.id =  ".$category_id." AND c.latitude!=0 AND  c.longitude!=0  having distance <= ".$distance." ORDER BY distance";

        return $this->runQuery($sql);


    }

    function check_if_task_assigned($company_id, $inspector_id)
    {
        $is_assigned = 0;
        $data = $this->runQuery("SELECT id FROM tasks WHERE company_id= ".$company_id." AND inspector_id =".$inspector_id." AND task_status != 'completed'", true);
        if(is_array($data) && count($data)>0)
        {
            $is_assigned = 1;
        }

        return $is_assigned;
    }

    function get_request_to_attend_record()
    {
        $sql = "SELECT  ra.*, c.company_name, c.company_name_arabic
        FROM request_to_attent ra
        LEFT  JOIN companies c ON c.id = ra.company_id";
        return $this->runQuery($sql);
    }

    function get_nearest_companies($latitude, $longitude, $distance=5)
    {
        $result = array();

        if($longitude!=0 && $latitude!=0)
        {
            $R = 6371; // earth's radius, km

            // convert origin of filter circle to radians
            $lat = deg2rad($latitude);
            $lon = deg2rad($longitude);
            $sql = "select id, company_name, (acos(sin($lat)*sin(radians(latitude)) + cos($lat)*cos(radians(latitude))*cos(radians(longitude)-$lon))*$R) as 'distance' from  companies where acos(sin($lat)*sin(radians(latitude)) + cos($lat)*cos(radians(latitude))*cos(radians(longitude)-$lon))*$R <=".$distance." ";
            $result =  $this->runQuery($sql);
        }

        return $result;

    }

    function get_nearest_inspectors($latitude, $longitude, $distance=5)
    {
        $R = 6371; // earth's radius, km

        // convert origin of filter circle to radians
        $lat = deg2rad($latitude);
        $lon = deg2rad($longitude);
        $sql = "select id, concat(first_name, ' ', last_name) as 'name', (acos(sin($lat)*sin(radians(latitude)) + cos($lat)*cos(radians(latitude))*cos(radians(longitude)-$lon))*$R) as 'distance' from  inspectors where status='Active'  AND acos(sin($lat)*sin(radians(latitude)) + cos($lat)*cos(radians(latitude))*cos(radians(longitude)-$lon))*$R <=".$distance." ";
        return $this->runQuery($sql);
    }

    function randerlatLong($lat, $lon, $rad)
    {
        $R = 6371; // earth's radius, km

        // first-cut bounding box (in degrees)
        $maxLat = $lat + rad2deg($rad / $R);
        $minLat = $lat - rad2deg($rad / $R);
        // compensate for degrees longitude getting smaller with increasing latitude
        $maxLon = $lon + rad2deg($rad / $R / cos(deg2rad($lat)));
        $minLon = $lon - rad2deg($rad / $R / cos(deg2rad($lat)));

        // convert origin of filter circle to radians
        $data['lat'] = deg2rad($lat);
        $data['lon'] = deg2rad($lon);
        return $data;
    }

    function getWarnings($category_id= '', $company_id='', $inspector_id='')
    {
        $result = array();
        $typeq = "";
        if ($category_id != "") {
            $typeq = " WHERE c.type_id = " . $category_id . "";
        }
        if ($company_id != "") {
            $typeq = " WHERE c.id = " . $company_id . "";
        }

        if ($inspector_id != "") {
            $typeq = " WHERE t.inspector_id = " . $inspector_id . "";
        }

        if ($inspector_id != "" && $company_id!="") {
            $typeq = " WHERE t.inspector_id = " . $inspector_id . "  AND c.id = ".$company_id."";
        }
        $sql = "SELECT
                  w.*,
                  r.id AS 'result_id',
                  r.task_id,
                  c.company_name, c.company_name_arabic,
                  CONCAT(
                    i.first_name,
                    ' ',
                    i.last_name
                  ) AS 'name',
                  t.list_id,
                  i.latitude,
                  i.longitude,
                  t.task_name,
                  t.task_notes,
                  r.notes
                FROM
                  warnings w

                  LEFT JOIN inspectors i  ON i.id = w.inspector_id
                  LEFT JOIN companies c  ON c.id = w.company_id
                  LEFT JOIN results r  ON r.id = w.result_id
                  LEFT JOIN tasks t ON t.id = r.task_id".$typeq;

        $data = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach($data as $value)
            {
                //$company_id = $value['company_id'];
                //$inspector_id = $value['inspector_id'];
                //$resutl_id = $value['result_id'] ;
                //$value['company_data'] =  $this->get_table_colums('companies', '*', ' WHERE id='.$company_id.'', true);
                //$value['inspector_data'] =  $this->get_table_colums('inspectors', '*', ' WHERE id='.$inspector_id.'', true);
                $value['media'] = array();
                if (isset($value['result_id']) && $value['result_id'] != "") {
                    $value['media'] = $this->getResultMedia($value['result_id']);
                }

                // $value['media'] = $this->getResultMedia($resutl_id);
                $result[] =  $value;
            }
        }

        return $result;

    }

    function get_inspector_rating($inspector_id, $company_id='')
    {
        $companyQ = "";

        if($company_id!="")
            $companyQ = " AND  ir.company_id=".$company_id."";
        $sql = "SELECT
            ir.*, t.task_name, t.task_notes, c.company_name
        FROM inspector_rating ir
        LEFT JOIN companies c ON c.id =  ir.company_id
        LEFT JOIN tasks t ON t.id =  ir.task_id
        WHERE ir.inspector_id =  ".$inspector_id."".$companyQ;

        return $this->runQuery($sql);
    }

    function get_inspector_log($inspector_id, $type, $start_date='', $end_date='')
    {
        $dateQ = "";
        if ($start_date != "" && $end_date != "") {
            $dateQ = "AND time_start >='" . $start_date . "' AND time_start <='" . $end_date . "'";
        }
        $sql = "SELECT  SUM(UNIX_TIMESTAMP(time_start)  -  UNIX_TIMESTAMP(time_end))  AS 'active_menutes' FROM inspector_log WHERE inspector_id =" . $inspector_id . " AND inspector_log.type = '" . $type . "' AND inspector_log.time_end>0  " . $dateQ;
        return $this->runQuery($sql, true);
    }

    function  get_violation_history($parameters='')
    {
        $subq = "";
        $flag = false;



        if(isset($parameters["violation_id"]) && $parameters["violation_id"]!="" )
        {
            $subq.= ($flag)?" AND vh.violation_id = ".$parameters["violation_id"]."":" WHERE vh.violation_id  = ".$parameters["violation_id"]."";
            $flag =  true;
        }

        if(isset($parameters["role"]) && $parameters["admin_id"]!=""  &&  $parameters["role"] == "hos")
        {
            $subq.= ($flag)?" AND i.hos_id = ".$parameters["admin_id"]."":" WHERE i.hos_id  = ".$parameters["admin_id"]."";
            $flag =  true;
        }

        if(isset($parameters["start_date"])  && isset($parameters["end_date"]) && $parameters["start_date"]!="" && $parameters["end_date"]!="")
        {
            $subq.= ($flag)?" AND  vh.entry_datetime >= '".$parameters["start_date"]."' AND  vh.entry_datetime <= '".$parameters["end_date"]."'":" WHERE  vh.entry_datetime >= '".$parameters["start_date"]."' AND  vh.entry_datetime <= '".$parameters["end_date"]."'";
            $flag =  true;
        }



        $sql = "SELECT
        vh.*, v.first_amount, v.violation_code, v.violation_name, c.company_name,t.task_name,t.task_notes, t.list_id, i.first_name

        FROM violation_history vh
        LEFT JOIN violations v ON v.id = vh.violation_id
        LEFT JOIN companies c ON c.id =  vh.company_id
        LEFT JOIN inspectors i on i.id = vh.inspector_id
         LEFT JOIN tasks t ON t.id = vh.task_id ".$subq;
        return $this->runQuery($sql);
    }

    function  getCompaniesByCategory($category_id= "")
    {
        $sql = "select
            c.id, c.company_name, c.activity_code
            from companies c
              LEFT JOIN	 company_activity_code cac on cac.company_id =  c.id
              left  join activity_codes  ac on ac.id =  cac.activity_id
              left join category_activity_code mcac  on ac.id =  mcac.activity_id
              left JOIN company_types ct on ct.id =  mcac.category_id
            where ct.id = ".$category_id."";

        return $this->runQuery($sql);
    }

    /*
     * get Inspectors by shift
     * **/

    function getInspectorsByShiftId($shift_ids, $role="", $id="", $query="", $ins_id="", $group_id="")
    {
        $where = "";
        $shift = explode(",", $shift_ids);

        if (isset($shift[0]) && isset($shift[1]) && isset($shift[2])) {
            $where = " where (g.id = " . $shift_ids[0] . " or g.id =  " . $shift[1] . " or g.id = " . $shift[2] . " )";
        } else if (isset($shift[0]) && isset($shift[1])) {
            $where = " where (g.id = " . $shift[0] . " or g.id =  " . $shift[1] . " )";
        } else  if(isset($shift[0])){
            $where = " where (g.id = " . $shift[0] . ")";
        }

        if($role!="" && $id!="" && $role=="hos")
        {
            if($where!="")
            {
                $where.= " AND i.hos_id=".$id."";
            }else{
                $where.= " WHERE i.hos_id=".$id."";
            }
        }

        if($query!="")
        {
            if($where!="")
            {
                $where.= " AND i.first_name like N'%".$query."%'";
            }else{
                $where.= " WHERE i.first_name like N'%".$query."%'";
            }
        }

        if($group_id!="")
        {
            if($where!="")
            {
                $where.= " AND  i.group_id = ".$group_id."";
            }else{
                $where.= " WHERE i.group_id = ".$group_id."";
            }
        }
        if($ins_id!="")
        {
            if($where!="")
            {
                $where.= " AND i.id != ".$ins_id."";
            }else{
                $where.= " WHERE i.id != ".$ins_id."";
            }
        }
        $sql = "select
              i.id, concat('(', i.employee_id, ')', i.first_name) 'first_name'
              from inspectors i
              left join assigned_group ag on ag.inspector_id =  i.id
              left join groups g on g.id =  ag.group_id
              ".$where." group by i.id, i.first_name , i.employee_id";

        return $this->runQuery($sql);
    }

    function getInspectorsByShiftIdAndStatus($shift_ids, $status, $role="", $id="", $group_id="")
    {

        $hosCondition = "";

        $result = array();
        if($shift_ids!="" && $status!="")
        {
            $shifts = explode(",", $shift_ids);
            $insStatus = explode(",", $status);

            $conditionQuery = "";
            $where = "";
            $shiftq= "";
            $statusq = "";


            if(is_array($shifts) && count($shifts)>0)
            {

                foreach($shifts as $shift)
                {
                    if(is_numeric($shift) && $shift > 0)
                    {
                        $shiftq.= ($shiftq!="")? " OR g.id = ".$shift."": " g.id = ".$shift."";
                    }

                }

                if($shiftq!="");
                {
                    $shiftq = " ( ".$shiftq." )";
                }

            }


            if(is_array($insStatus) && count($insStatus > 0))
            {
                foreach($insStatus as $activeStatus)
                {
                    if($activeStatus=="inspecting" || $activeStatus=="on_way" || $activeStatus=="Active" || $activeStatus=="Inactive")
                    {
                        $statusq.= ($statusq!="")? " OR i.status = '".$activeStatus."'": " i.status = '".$activeStatus."'";
                    }

                }


                if($statusq!="")
                {
                    $statusq = " (".$statusq.") ";
                }

            }



            if($statusq!=""){
                $conditionQuery.= ($conditionQuery!="")? " AND ".$statusq."": $statusq;
            }

            if($role!="" && $id!="" && $role=="hos"){
                $conditionQuery.= ($conditionQuery!="")? " AND i.hos_id= ".$id."":" i.hos_id = ".$id."";
            }

            if($group_id!=""){
                $conditionQuery.= ($conditionQuery!="")? " AND i.group_id= ".$group_id."":" i.group_id = ".$group_id."";
            }

            if($conditionQuery!=""){
                $conditionQuery = "  WHERE ".$conditionQuery."";
            }


            /*if($shiftq!="")
                $where =  $shiftq;

            if($status!="" && $where!="")
            {
                $where.=" AND ".$statusq;
            }
            else if($where=="" && $statusq!="")
            {
                $where.= $statusq;
            }*/


            /* if($where!="")
             {
                 $where =  " WHERE ".$where;
             }*/

            /*  if($where!="" && $role =="hos")
              {
                  $where = $where." AND i.hos_id=".$id."";
              }else if($role=="hos"){
                  $where = " WHERE i.hos_id=".$id."";
              }*/

            $sql = "select
              DISTINCT (i.id), i.first_name,
              i.first_name AS 'name',
              i.status,
              i.latitude,
              i.longitude,
              i.inactive_note,
              i.last_location_datetime
              from inspectors i
              left join assigned_group ag on ag.inspector_id =  i.id
              left join groups g on g.id =  ag.group_id
              ".$conditionQuery." order by i.first_name";

            $data  =  $this->runQuery($sql);

            if(is_array($data) && count($data) >0)
            {
                foreach ($data as $value)
                {
                    $value["totalTasks"] =  $this->getInspectorTotalTasks($value["id"]);
                    $result[] = $value;
                }
            }
        }
        return $result;

    }

    /*
     *
     * get companies by address and category
     * ***/

    function getCompaniesByAddress($query, $category_id)
    {
        $sql = "SELECT
              c.license_info,
                max(c.id) id,
                max(c.company_name) company_name,
                max(c.company_name_arabic) company_name_arabic,
                max(ct.type_name) type_name,
                max( ac.activity_name) activity_name 
            FROM
              companies c

              LEFT JOIN	 company_activity_code cac on cac.company_id =  c.id
              left  join activity_codes  ac on ac.id =  cac.activity_id
              left join category_activity_code mcac  on ac.id =  mcac.activity_id
              left JOIN company_types ct on ct.id =  mcac.category_id
           where ct.id =  ".$category_id." and c.address like N'%".$query."%'  group by license_info 
             order by c.license_info  offset 0  rows fetch next 50 rows only ";

        return $this->runQuery($sql);
    }


    /*
     *
     * get companies by address, license no and title
     * ***/

    function searchCompaniesByMultipleParameters($parameters, $limit = 20, $start=0)
    {

        $result = array();
        $subq = "";
        if ($parameters["license_no"] != "") {
            $subq .= " c.license_info like '%" . $parameters["license_no"] . "%'";
        }
        if ($parameters["title"] != "") {
            if ($subq != "") {
                $subq .= " AND ( c.company_name like N'%" . $parameters["title"] . "%'  OR c.company_name_arabic like N'%".$parameters["title"]."%') " ;
            } else {
                $subq .= "  ( c.company_name like N'%" . $parameters["title"] . "%'  OR c.company_name_arabic like N'%".$parameters["title"]."%') " ;

                //$subq .= "  c.company_name like N'%" . $parameters["title"] . "%'";
            }
        }

        if ($parameters["address"] != "") {
            if ($subq != "") {
                $subq .= " AND c.address like N'%" . $parameters["address"] . "%'";
            } else {
                $subq .= "  c.address like N'%" . $parameters["address"] . "%'";
            }
        }

        if ($parameters["activity_code"] != "") {
            if ($subq != "") {
                $subq .= " AND cac.activity_id  =  " . $parameters["activity_code"] . "";
            } else {
                $subq .= "  cac.activity_id  =  " . $parameters["activity_code"] . "";
            }
        }

        if ($subq != "") {
            $subq = " AND (" . $subq . ")";
        }
        /*$sql = "SELECT
        c.id,
         c.company_name,
         c.company_name_arabic,
         c.license_info,
         c.address,
         ct.type_name
       FROM
         companies c,
         company_activity_code cac,
         category_activity_code mcac,
         company_types ct,
         activity_codes ac
       WHERE
         c.id = cac.company_id AND ac.id = mcac.activity_id AND ct.id = mcac.category_id AND c.sync_with_vms = 1  " . $subq." group by c.id  order by c.company_name asc LIMIT ".$start.", ".$limit."";

           */
        $sql = "SELECT
          DISTINCT(c.id) as 'id',
          c.license_info,
          c.company_name,
          c.company_name_arabic,
          c.license_info,
          c.address,
          ct.type_name
        FROM
          companies c
         LEFT join  company_activity_code cac on cac.ID =  c.id
         LEFT join  activity_codes ac on ac.id =  cac.activity_id
         LEFT join  category_activity_code mcac on mcac.id =  ac.id
         LEFT join company_types ct on ct.id =  mcac.category_id
         WHERE  c.sync_with_vms = 1  " . $subq."  order by c.company_name asc offset  ".$start." rows fetch next ".$limit." rows only ";

        $data = $this->runQuery($sql);

        if(isset($data) && is_array($data) > 0 && count($data) > 0)
        {
            $result= $data;
            /* if(isset($parameters["permit_category"]) && strtolower($parameters["permit_category"])=="holidayhome")
             {
                 foreach ($data as $value)
                 {
                     $LastInspection=  $this->getEstLastInspection($value["id"]);
                     $value["LastInspection"]=(isset($LastInspection["completed_date"]) && $LastInspection["completed_date"]!="")?date("Y-m-d h:i A", strtotime($LastInspection["completed_date"])):"";
                     $value["LastInspectedBy"]=(isset($LastInspection["task_inspectors"]) && $LastInspection["task_inspectors"]!="")?$LastInspection["task_inspectors"]:"";
                     $result[] = $value;
                 }
             }else{
                 $result= $data;
             }*/
        }



        return $result;
    }

    function countCompaniesRecord()
    {

    }


    /*
     * updated 2016-09-20
     * Add permit detail if task is permit task
     * */
    function getTaskDetailById($task_id)
    {
        $data = array();
        $sql = "SELECT
                  t.*,
                  ql.id AS 'list_id' ,
                  ql.category_id,
                  c.company_name,
                  c.company_name_arabic
                FROM
                  tasks t
                  LEFT JOIN questionnaire_list ql ON ql.id = t.list_id
                   LEFT JOIN companies c ON c.id = t.company_id

                WHERE t.id = " . $task_id . "";
        $data =  $this->runQuery($sql, true);

        if(isset($data["permit_ID"]) && $data["permit_ID"]!=""){
            $data["permit_detail"] = $this->get_table_colums("e_permits", "*", " WHERE id = ".$data["permit_ID"]."", true);
        }

        return $data;
    }


    /*
     * Filter Tasks
     * **/

    function  filterTasksUpdated($type, $parameters, $start_point='' , $limit = '')
    {

        $result = array();
        $queryParm = "";
        $present_flag = false;
        $limitq = "";
        $havingClause = "";
        $vh_clause = "";

        $sync_with_vms =  1;
        if(isset($parameters["sync_with_vms"]) && $parameters["sync_with_vms"]==0)
            $sync_with_vms = 0;//$parameters["sync_with_vms"];

        if(!isset($parameters["nopagination"]))
        {
            if($limit!="")
            {
                $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";

            }
        }


        if(is_array($parameters) && count($parameters)>0)
        {
            foreach($parameters as $key=>$value)
            {

                if ($key == "inspector" && $value != "") {
                    $queryParm .= ($present_flag) ? " AND i.id = " . $value . "" : "  i.id = " . $value . "";
                    $present_flag = true;
                } else if ($key == "company" && $value != "") {
                    $queryParm .= ($present_flag) ? " AND t.company_id = " . $value . "" : "  t.company_id = " . $value . "";
                    $present_flag = true;
                } else if ($key == "group_id" && $value != "") {
                    $queryParm .= ($present_flag) ? " AND t.group_id = " . $value . "" : "  t.group_id = " . $value . "";
                    $present_flag = true;
                } else if ($key == "category" && $value != "") {
                    $queryParm .= ($present_flag) ? " AND ql.category_id = " . $value . "" : "  ql.category_id = " . $value . "";
                    $present_flag = true;
                } else if ($key == "task_status" && $value != "" && $value == "unassigned") {
                    $queryParm .= ($present_flag) ? " AND ti.taskID is null AND t.task_status = 'notstarted' AND t.is_pool_task=0 " : "  ti.taskID is null AND t.task_status = 'notstarted'  AND t.is_pool_task=0 ";
                    $present_flag = true;
                }
                else if ($key == "task_status" && $value != "" && $value == "pool") {
                    $queryParm .= ($present_flag) ? " AND t.task_status = 'notstarted' AND t.is_pool_task=1 " : "  t.task_status = 'notstarted' AND t.is_pool_task=1";
                    $present_flag = true;
                } else if ($key == "task_status" && $value != "" && $value == "waiting_for_audit") {
                    $queryParm .= ($present_flag) ? " AND t.waiting_for_audit = 1  AND t.task_status = 'notstarted'" : "  t.waiting_for_audit = 1 AND t.task_status = 'notstarted'";
                    $present_flag = true;
                }
                else if($key == "task_status"  &&  $value != "" && $value=="asked_for_more_info")
                {
                    $queryParm .= ($present_flag) ? " AND t.task_status = 'waiting_for_audit'" : "  t.task_status = 'waiting_for_audit'";
                    $present_flag = true;
                }
                else if ($key == "task_status" && $value != "" && $value=="notstarted") {
                    $queryParm .= ($present_flag) ? " AND t.task_status = '" . $value . "' AND t.waiting_for_audit = 0" : "  t.task_status = '" . $value . "' AND t.waiting_for_audit = 0";
                    $present_flag = true;
                }else if ($key == "task_status" && $value != "") {
                    $queryParm .= ($present_flag) ? " AND t.task_status = '" . $value . "'" : "  t.task_status = '" . $value . "'";
                    $present_flag = true;
                } else if ($key == "task_status" && $value == "" && $type == "general") {
                    $queryParm .= ($present_flag) ? " AND t.task_status != 'completed'" : "  t.task_status != 'completed'";
                    $present_flag = true;
                } else if ($key == "task_status" && $value == "" && $type == "completed") {
                    $queryParm .= ($present_flag) ? " AND t.task_status = 'completed'" : "  t.task_status = 'completed'";
                    $present_flag = true;
                } else if ($key == "license_no" && $value != "") {
                    $queryParm .= ($present_flag) ? " AND c.license_info like '%" . $value . "%' " : "  c.license_info like '%" . $value . "%'";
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
                        if($type == "general"){

                            $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102)) )" : "  ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102)) )";

                        }else if($type == "completed"){
                            $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102)) and  convert(datetime, convert(varchar(10), t.started_time, 102)) <= convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102))  )" :"  ( convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102)) and  convert(datetime, convert(varchar(10), t.started_time, 102)) <= convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102))  )";
                        }


                        $present_flag = true;

                    }


                }
                else if($key =="include_epermit" && $value ==1)
                {
                    $queryParm .= ($present_flag) ? " AND t.permit_ID IS NOT NULL" : "   t.permit_ID IS NOT NULL";
                    $present_flag = true;

                }

            }
        }



        if($queryParm=="" && $type=="general")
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
        }

        $queryParm.= " AND c.sync_with_vms = ".$sync_with_vms;


        if(isset($parameters["role"]) && isset($parameters["admin_id"]) && $parameters["role"] =="hos")
        {
            $queryParm.=" AND i.hos_id = ".$parameters["admin_id"]."";
        }





         $sql = "SELECT
                  DISTINCT(t.id), t.list_id, t.task_status, t.start_date_time, t.due_date, t.started_time, t.priority,t.waiting_for_audit, t.inspection_type, t.company_id, t.completed_date,
                  ql.list_title,
                  c.company_name,
                  c.license_info,
                  c.company_name_arabic,
                  c.pro_name,
                  c.pro_email,
                  c.pro_contact_no,
                  ct.type_name,
                  ct.id AS 'category_id',
                  tm3.media_path AS 'manager_media',
                  GROUP_CONCAT(DISTINCT(i.id) ,':', i.first_name) AS inspectors
                FROM
                  tasks t
                LEFT JOIN
                  questionnaire_list ql ON ql.id = t.list_id
                LEFT JOIN
                  companies c ON c.id = t.company_id
                LEFT JOIN
                  company_types ct ON ct.id = ql.category_id
                LEFT JOIN
                  tourism_media tm3 ON tm3.id = t.manager_signiture
                LEFT  OUTER JOIN
                  task_inspectors ti ON t.id = ti.taskID
                LEFT JOIN
                  inspectors i ON i.id = ti.inspectorID ".$vh_clause.$queryParm." GROUP BY t.id DESC ".$limitq."";


        $data = $this->runQuery($sql);
        if ($type == "completed" || $type == "general") {
            if (is_array($data) && count($data) > 0) {
                foreach ($data as $value) {

                    if (isset($parameters['complete_result'])  &&  $parameters['complete_result'] == "warning") {
                        $value['violations'] = "";
                        $value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
                    } else if (isset($parameters['complete_result']) && $parameters['complete_result'] == "violation") {
                        $value['violations'] = $this->get_violation_on_task($value['id']);
                        $value['warnings'] = "";

                    } else {
                        $value['violations'] = $this->get_violation_on_task($value['id']);
                        $value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
                    }

                    if (isset($parameters['complete_result']) && $parameters['complete_result'] == "successfull") {
                        if (isset($value['violations'][0]) || isset($value['warnings'][0]))
                            continue;
                    }


                    $result[] = $value;
                }
            }

        } else {
            $result = $data;
        }

        return $result;

    }

    function  filterTasks($type, $parameters, $start_point='' , $limit = '')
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
        $driverLicensePlateClause = " ";
        $driverLicensePlateColumn = " ";

        //$driverLicensePlateClause = " left join task_safari_driver tsd on tsd.task_id = t.id ";


        if(isset($parameters["sync_with_vms"]) && $parameters["sync_with_vms"] == 0){
            $sync_with_vms = 0;//$parameters["sync_with_vms"];
        }


        if($limit!="")
        {
            // $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
            $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
        }

        $DSTCheckList= $this->getDSTChecklist();
        $DSTCheckListID = (isset($DSTCheckList["id"]) && $DSTCheckList["id"]!="" && $DSTCheckList["id"] > 0)?$DSTCheckList["id"]:"";

        if(is_array($parameters) && count($parameters)>0)
        {

            foreach($parameters as $key=>$value)
            {


                if ($key == "is_actioned" && $value!="") {

                    if($value=="yes")
                    {
                        $queryParm .= ($present_flag) ? " AND t.is_actioned = 1" : "  t.is_actioned = 1";
                    }else{
                        $queryParm .= ($present_flag) ? " AND (t.is_actioned=0 OR t.is_actioned IS NULL) " : "  (t.is_actioned=0 OR  t.is_actioned IS NULL)";
                    }

                    $present_flag = true;

                }
                else if ($key == "classificationCategoryID" && $value != "") {

                    $queryParm.=($queryParm)?" and t.id in (select task_id from results where question_id in (select id from questions where classification_category_id=".$value."))":" t.id in (select task_id from results where question_id in (select id from questions where classification_category_id=".$value."))";
                    $present_flag = true;
                }
                else if ($key == "classification" && $value != "") {
                    //  $classificationQ = " left join hotel_classifications hc on hc.establishmentID= c.id";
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
                else if ($key == "task_type" && $value != "" && $value == "dnrd_task") {
                    $queryParm .= ($present_flag) ? " AND t.is_dnrd_task=1 " : "  t.is_dnrd_task=1";
                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "zone_task") {
                    $areaQuery = "  inner join zone_tasks zt on zt.taskID = t.id 
                      inner join zone_assignment za on za.id = zt.zoneID
                      inner join zones z on z.id = za.zone_id ";
                    $zoneColums = "  , z.zone_name ";
                    // $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "complaint_task") {
                    $queryParm .= ($present_flag) ? " AND t.complaintId > 0 " : "  t.complaintId > 0";
                    $present_flag = true;
                }else if ($key == "area_id" && $value != "" ) {
                    //$areaQuery = " INNER JOIN area_tasks ats on ats.taskID = t.id ";
                    $queryParm .= ($present_flag) ? "  AND a.id = ".$value." " : " a.id = ".$value." " ;
                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "subvenue_verification") {
                    $queryParm .= ($present_flag) ? " AND t.subvenu_verification_id  > 0  " : "  t.subvenu_verification_id > 0 ";

                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "classification_unit") {
                    $queryParm .= ($present_flag) ? " AND t.record_type  = 'classification_unit' " : "  t.record_type  = 'classification_unit' ";
                    
                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "operator_registration") {
                    $queryParm .= ($present_flag) ? " AND t.record_type  = 'operator_registration' " : "  t.record_type  = 'operator_registration' ";
                    
                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "complaint_pool") {
                    $queryParm .= ($present_flag) ? " AND t.complaintId > 0  AND is_pool_task =  1 AND poolID > 0 " : "  t.complaintId > 0 AND is_pool_task =  1 AND poolID > 0";
                    
                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "subvenue_pool") {
                    $queryParm .= ($present_flag) ? " AND t.subvenu_verification_id  > 0 AND is_pool_task =  1 AND poolID > 0 " : "  t.subvenu_verification_id > 0 AND is_pool_task =  1 AND poolID > 0 ";
                    
                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "classification_pool") {
                    $queryParm .= ($present_flag) ? " AND t.record_type  = 'classification_unit' AND is_pool_task =  1 AND poolID > 0 " : "  t.record_type  = 'classification_unit' AND is_pool_task =  1 AND poolID > 0 ";
                    
                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "operator_pool") {
                    $queryParm .= ($present_flag) ? " AND t.record_type  = 'operator_registration' AND is_pool_task =  1 AND poolID > 0 " : "  t.record_type  = 'operator_registration' AND is_pool_task =  1 AND poolID > 0 ";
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
                    else if($value=="asked_for_more_info")
                    {
                        $queryParm .= ($present_flag) ? " AND t.task_status = 'waiting_for_audit'" : "  t.task_status = 'waiting_for_audit'";
                       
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

                    if($DSTCheckListID!="")
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is  null AND t.list_id!=".$DSTCheckListID." " : "  vh.task_id is  null AND  t.list_id!=".$DSTCheckListID."";

                    }else
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is  null " : "  vh.task_id is  null";

                    }
                    // $queryParm .= ($present_flag) ? " AND t.id IN (SELECT task_id FROM warnings)" : "  t.id IN (SELECT task_id FROM warnings)";
                    $present_flag = true;
                }
                else if ($key == "complete_result" && $value == "met") {
                    $vh_clause = " LEFT OUTER JOIN violation_history    vh on t.id = vh.task_id";

                    if($DSTCheckListID!="")
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is  null AND t.list_id=".$DSTCheckListID." " : "  vh.task_id is  null AND  t.list_id=".$DSTCheckListID."";

                    }else
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is  null " : "  vh.task_id is  null";

                    }
                    // $queryParm .= ($present_flag) ? " AND t.id IN (SELECT task_id FROM warnings)" : "  t.id IN (SELECT task_id FROM warnings)";
                    $present_flag = true;
                } else if ($key == "complete_result" && $value == "violation") {
                    $vh_clause = " LEFT OUTER JOIN violation_history    vh on t.id = vh.task_id ";
                    if($DSTCheckListID!="")
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is not null  AND t.list_id !=".$DSTCheckListID."" : "  vh.task_id is not null AND t.list_id!= ".$DSTCheckListID."";
                    }
                    else
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is not null " : "  vh.task_id is not null";

                    }
                    //$queryParm .= ($present_flag) ? " AND t.id IN (SELECT task_id FROM violation_history)" : "  t.id IN (SELECT task_id FROM violation_history)";
                    $present_flag = true;
                }
                else if ($key == "complete_result" && $value == "unmet") {
                    $vh_clause = " LEFT OUTER JOIN violation_history    vh on t.id = vh.task_id ";
                    if($DSTCheckListID!="")
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is not null  AND t.list_id =".$DSTCheckListID."" : "  vh.task_id is not null AND t.list_id= ".$DSTCheckListID."";
                    }
                    else
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is not null " : "  vh.task_id is not null";

                    }
                    //$queryParm .= ($present_flag) ? " AND t.id IN (SELECT task_id FROM violation_history)" : "  t.id IN (SELECT task_id FROM violation_history)";
                    $present_flag = true;
                }
                else if ($key == "complete_result" && $value == "warning") {
                    $queryParm .= ($present_flag) ? " AND  t.id in (select  
                            distinct results.task_id
                            from results,  question_extra_option  
                            where  
                            
                            results.extra_option_id = question_extra_option.id
                            and question_extra_option.value=N'تحذير')": " t.id in (select  
                            distinct results.task_id
                            from results,  question_extra_option  
                            where  
                            
                            results.extra_option_id = question_extra_option.id
                            and question_extra_option.value=N'تحذير')";

                    $present_flag = true;
                }
                else if ($key == "date"  && $value !="") {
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
                else if($key =="inspection_type_id" && $value !="")
                {
                    $queryParm .= ($present_flag) ? " AND t.inspection_type_id = ".$value."" : "  t.inspection_type_id = ".$value."";
                    $present_flag = true;

                }
                else if($key =="driver_plate_number" && $value !="")
                {
                    $driverLicensePlateColumn = "  , tsd.plate_number AS 'safari_driver_plate_number', tsd.driver_license_number AS 'safari_driver_license_number'";

                    $driverLicensePlateClause = " left join task_safari_driver tsd on tsd.task_id = t.id ";
                    $queryParm .= ($present_flag) ? " AND tsd.plate_number like '%".$value."%'" : "  tsd.plate_number like  '%".$value."%'";
                    $present_flag = true;

                }
                else if($key =="driver_license_number" && $value !="")
                {
                    $driverLicensePlateColumn = "  , tsd.plate_number AS 'safari_driver_plate_number', tsd.driver_license_number AS 'safari_driver_license_number'";

                    $driverLicensePlateClause = " left join task_safari_driver tsd on tsd.task_id = t.id ";
                    $queryParm .= ($present_flag) ? " AND tsd.driver_license_number like '%".$value."%'" : "  tsd.driver_license_number like  '%".$value."%'";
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
          t.subvenu_verification_id,
          t.hh_is_reviewed,
          t.record_id,
          t.record_type,
          t.additional_notes,
          ql.list_title,
           ql.colorCode,
          c.company_name,
          c.license_info,
          c.company_name_arabic,
          c.pro_name,
          c.pro_email,
          c.pro_contact_no,
          c.address,
          c.sync_with_vms,
        c.establishment_type,
         ct.type_name,
          ct.is_dst_category,
         ct.id AS 'category_id',
        
         a.id as 'area_id',
         a.area_name, 
         a.area_name_arabic ,
         (
         select count(qeo.value)  as [unmet] from [results] r , question_extra_option qeo 
            where r.extra_option_id = qeo.id
            and r.task_id =  t.id and qeo.value =  'Unmet'

         ) as 'unmetCount', 
         ( select STUFF((SELECT  ',' + (hotel_classifications.classification)
            FROM hotel_classifications  
            WHERE hotel_classifications.establishmentID= c.id
            FOR XML PATH('')),1,1,'') ) AS 'classification',

         ( select STUFF((SELECT  ',' + (concat( convert(varchar, inspectors.id), ':',inspectors.first_name, ':',convert(varchar, inspectors.employee_id) ))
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

(SELECT STUFF(
    (SELECT ', ' + CAST(cac.activity_id AS VARCHAR) 
     FROM [company_activity_code] cac where cac.company_id = c.id
     FOR XML PATH('')), 1, 2, '')) AS c_activity_ids, 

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

        from violation_history vh, results r where  vh.result_id = r.id AND vh.task_id =t.id
        for xml path(''), type
    ).value('.', 'nvarchar(max)'), 1, 1, '') + ']') END) AS 'violations',
    (CASE WHEN (t.task_status='completed' ) THEN (select count(results.id) from results , question_extra_option where results.task_id= t.id and results.extra_option_id =  question_extra_option.id and question_extra_option.value= N'تحذير' ) END) AS 'warnings' ,
    CASE WHEN (t.task_status='completed' AND t.subvenu_verification_id > 0) THEN  (  select top 1 subvenue_verification_task.status  from  subvenue_verification_task where subvenue_verification_task.task_id = t.id ) END  AS 'subvenueVerificationStatus' 

         ".$zoneColums."
        ".$driverLicensePlateColumn."
        FROM
          tasks t
        inner JOIN
          companies c
        ON
          c.id = t.company_id
        
          left join areas a on a.id = c.area_id 
          
        left JOIN
          questionnaire_list ql
        ON
          ql.id = t.list_id
       
        left JOIN
          company_types ct
        ON
          ct.id = ql.category_id".$classificationQ.$driverLicensePlateClause.$subVenueQuery.$insClause.$areaQuery.$vh_clause.$queryParm.$orderBy.$limitq."";

           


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
/*
                        if(isset($value['subvenu_verification_id']) && is_numeric($value['subvenu_verification_id']) && $value['subvenu_verification_id'] > 0)
                        {
                            $value['subvenueVerificationStatus'] = $this->getSubVenueVerificationStatus($value["id"]);
                        }*/

                        $value["inspectors"] = $this->getTaskInspector($value["id"]);

                        if (isset($parameters['complete_result'])  &&  $parameters['complete_result'] == "warning") {
                            $value['violations'] = "";
                            $value['warnings'] = $this->get_task_warnings($value['id']);//$this->get_warnings_on_completed_tasks($value['id']);
                        } else if (isset($parameters['complete_result']) && $parameters['complete_result'] == "violation") {
                            if(isset($value["is_dst_category"]) && $value["is_dst_category"]==1)
                            {
                                $value['violations'] = $this->get_violation_on_task_for_dst($value['id']);

                            }else
                            {
                                $value['violations'] = $this->get_violation_on_task($value['id']);
                            }
                            $value['warnings'] = array();

                        } else {

                            if(isset($value["is_dst_category"]) && $value["is_dst_category"]==1)
                            {
                                $value['violations'] = $this->get_violation_on_task_for_dst($value['id']);
                            }else
                            {
                                $value['violations'] = $this->get_violation_on_task($value['id']);
                            }


                            $value['warnings'] = $this->get_task_warnings($value['id']);//$this->get_warnings_on_completed_tasks($value['id']);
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
                        
                        if(isset($value["sync_with_vms"]) && $value["sync_with_vms"] == 0 && isset($value["company_id"]) && $value["company_id"] > 0)
                        {
                            $value["company_activity_ids"] = $this->getCompanyACbyId($value["company_id"]);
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
    
    function getCompanyACbyId($companyId)
    {
        $acIds  ="";
        $sql  = "SELECT STUFF(
    (SELECT ', ' + CAST(cac.activity_id AS VARCHAR) 
     FROM [company_activity_code] cac where cac.company_id = ".$companyId."
     FOR XML PATH('')), 1, 2, '') AS activity_ids";
        
        $data = $this->runQuery($sql, true);
        
        if(isset($data["activity_ids"]) && $data["activity_ids"]!= "")
        {
            $acIds = $data["activity_ids"];
        }
        
        
        return $acIds;
        
    }

    function  filterTasksInspectorReports($type, $parameters, $start_point='' , $limit = '')
    {

        $actualParameters = $parameters;
        $result = array();
        $queryParm = "";
        $present_flag = false;
        $limitq = "";
        $havingClause = "";
        $vh_clause = "";
        $insClause = "";
        $assignedGroupClasue = "";
        $assigned_flag = false;
        $waiting_for_coinspection_flag = false;
        $sync_with_vms =  1;
        $orderBy = " order by t.completed_date desc ";
        if(isset($parameters["sync_with_vms"]) && $parameters["sync_with_vms"]==0)
            $sync_with_vms = 0;//$parameters["sync_with_vms"];

        if($limit!="")
        {
            //$limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
            $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
        }

        if(is_array($parameters) && count($parameters)>0)
        {
            foreach($parameters as $key=>$value)
            {

                if ($key == "inspector" && $value != "") {
                    $insClause = " LEFT  OUTER JOIN  task_inspectors ti ON t.id = ti.taskID
                         LEFT JOIN inspectors i ON i.id = ti.inspectorID ";
                    $queryParm .= ($present_flag) ? " AND i.id = " . $value . "" : "  i.id = " . $value . "";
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
                }else if ($key == "reference_no" && $value != "" ) {
                    $queryParm .= ($present_flag) ? " AND t.id  like N'%".$value."%' " :" t.id  like N'%".$value."%' " ;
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
                    $queryParm .= ($present_flag) ? " AND c.license_info like '%" . $value . "%' " : "  c.license_info like '%" . $value . "%'";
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
                                $queryParm .= ($present_flag) ? " AND ( t.started_time >=  '".$started_start_date."'  and  t.started_time <=   '".$started_end_date."' )" : "  ( t.started_time >=  '".$started_start_date."'  and  t.started_time <=   '".$started_end_date."' )";
                            }else{
                                $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.started_time, 102)) >=  convert(datetime, convert(varchar(10), '".$start_date_range[0]."', 102))  and  convert(datetime, convert(varchar(10), t.started_time, 102))  <=  convert(datetime, convert(varchar(10), '".$end_date_range[0]."', 102)) )" : "  ( convert(datetime, convert(varchar(10), t.started_time, 102)) >=  convert(datetime, convert(varchar(10), '".$start_date_range[0]."', 102))  and  convert(datetime, convert(varchar(10), t.started_time, 102))  <=  convert(datetime, convert(varchar(10), '".$end_date_range[0]."', 102)) )";
                            }
                        }

                        /* if($type == "general"){

                             $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102)) )" : "  ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102)) )";

                         }else if($type == "completed"){
                             $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102)) and  convert(datetime, convert(varchar(10), t.started_time, 102)) <= convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102))  )" :"  ( convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102)) and  convert(datetime, convert(varchar(10), t.started_time, 102)) <= convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102))  )";
                         }*/
                        $present_flag = true;

                    }


                }else if($key =="include_epermit" && $value ==1)
                {
                    $queryParm .= ($present_flag) ? " AND t.permit_ID IS NOT NULL" : "   t.permit_ID IS NOT NULL";
                    $present_flag = true;

                }

            }

            if($assigned_flag || $waiting_for_coinspection_flag){
                //$assignedGroupClasue = " DISTINCT(t.id) as 'taskID' , ";
            }
        }



        if($type == "completed"){
            $orderBy = " order by t.started_time desc ";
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
          ql.list_title,
          c.company_name,
          c.license_info,
          c.company_name_arabic,
          c.pro_name,
          c.pro_email,
          c.pro_contact_no,
          ct.type_name,
         ct.id AS 'category_id'
        
        FROM
          tasks t
        LEFT JOIN
          companies c
        ON
          c.id = t.company_id
          
        inner JOIN
          questionnaire_list ql
        ON
          ql.id = t.list_id
       
        inner JOIN
          company_types ct
        ON
          ct.id = ql.category_id".$insClause.$vh_clause.$queryParm.$orderBy.$limitq."";


        $data = $this->runQuery($sql);

        if ($type == "completed" || $type == "general") {
            if (is_array($data) && count($data) > 0) {
                foreach ($data as $value) {


                    if($value['company_name']==""  )
                    {
                        $driverData = $this->getDriverNameByTaskID($value["id"]);
                        if(is_array($driverData) && isset($driverData["fullName"]))
                        {
                            $value["driverName"] =  $driverData["fullName"];
                            $value["driverID"] =  $driverData["id"];
                        }
                        //$value['permit_details'] = $this->get_table_colums("e_permits", " permitID, reportID , subVenue", " WHERE id = ".$value['permit_ID']."", true);
                    }

                    if(isset($value['permit_ID']) && $value['permit_ID']!="")
                    {
                        $value['permit_details'] = $this->get_table_colums("e_permits", " permitID, reportID , subVenue", " WHERE id = ".$value['permit_ID']."", true);
                    }

                    $value["inspectors"] = $this->getTaskInspector($value["id"]);

                    if (isset($parameters['complete_result'])  &&  $parameters['complete_result'] == "warning") {
                        $value['violations'] = "";
                        $value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
                    } else if (isset($parameters['complete_result']) && $parameters['complete_result'] == "violation") {
                        $value['violations'] = $this->get_violation_on_task($value['id']);
                        $value['warnings'] = "";

                    } else {
                        $value['violations'] = $this->get_violation_on_task($value['id']);
                        $value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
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

    }

    function getDriverNameByTaskID($taskID)
    {

        $sql = "SELECT
            fd.id, fd.fullName
            FROM freelance_drivers fd, freelance_driver_tasks fdt
            WHERE fd.id =  fdt.driverID
            AND fdt.taskID = ".$taskID."";

        return $this->runQuery($sql, true);



    }
    function  filterTasksFreelanceDriver($type, $parameters, $start_point='' , $limit = '')
    {
        $actualParameters = $parameters;
        $result = array();
        $queryParm = "";
        $present_flag = false;
        $limitq = "";
        $havingClause = "";
        $vh_clause = "";
        $insClause = "";
        $assignedGroupClasue = "";
        $assigned_flag = false;
        $waiting_for_coinspection_flag = false;
        $driverLicensePlateClause = "";
        $driverLicensePlateColumn = "";
        //$driverLicensePlateClause = " left join task_safari_driver tsd on tsd.task_id = t.id ";

        $sync_with_vms =  1;
        $orderBy = " order by t.id desc ";
        if(isset($parameters["sync_with_vms"]) && $parameters["sync_with_vms"]==0)
            $sync_with_vms = 0;//$parameters["sync_with_vms"];

        if($limit!="")
        {
            // $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
            $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
        }

        if(is_array($parameters) && count($parameters)>0)
        {
            foreach($parameters as $key=>$value)
            {

                if ($key == "inspector" && $value != "") {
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
                }else if ($key == "task_type" && $value != "" && $value == "complaint_task") {
                    $queryParm .= ($present_flag) ? " AND t.complaintId > 0 " : "  t.complaintId > 0";
                    $present_flag = true;
                }
                else if ($key == "reference_no" && $value != "" ) {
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
                    $queryParm .= ($present_flag) ? " AND c.license_info like '%" . $value . "%' " : "  c.license_info like '%" . $value . "%'";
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
                }else if ($key == "complete_result" && $value == "warning") {
                    $queryParm .= ($present_flag) ? " AND  t.id in (select  
                            distinct results.task_id
                            from results,  question_extra_option  
                            where  
                            
                            results.extra_option_id = question_extra_option.id
                            and question_extra_option.value=N'تحذير')": " t.id in (select  
                            distinct results.task_id
                            from results,  question_extra_option  
                            where  
                            
                            results.extra_option_id = question_extra_option.id
                            and question_extra_option.value=N'تحذير')";

                    $present_flag = true;
                } else if ($key == "date"  && $value !="") {
                    $dateRange = explode(",", $value);
                    if(isset($dateRange[0]) && isset($dateRange[1]))
                    {
                        /* if($type == "general"){

                             $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102)) )" : "  ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102)) )";

                         }else if($type == "completed"){
                             $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102)) and  convert(datetime, convert(varchar(10), t.started_time, 102)) <= convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102))  )" :"  ( convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102)) and  convert(datetime, convert(varchar(10), t.started_time, 102)) <= convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102))  )";
                         }*/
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
                else if($key =="driverID" && $value !="")
                {
                    $queryParm .= ($present_flag) ? " AND fd.id = ".$value."" : "  fd.id = ".$value."";
                    $present_flag = true;

                }
                else if($key =="inspection_type_id" && $value !="")
                {
                    $queryParm .= ($present_flag) ? " AND t.inspection_type_id = ".$value."" : "  t.inspection_type_id = ".$value."";
                    $present_flag = true;

                }
                else if($key =="driver_plate_number" && $value !="")
                {
                    $driverLicensePlateColumn = "  , tsd.plate_number AS 'safari_driver_plate_number', tsd.driver_license_number AS 'safari_driver_license_number' ";

                    $driverLicensePlateClause = " left join task_safari_driver tsd on tsd.task_id = t.id ";
                    $queryParm .= ($present_flag) ? " AND tsd.plate_number like '%".$value."%'" : "  tsd.plate_number like  '%".$value."%'";
                    $present_flag = true;

                }
                else if($key =="driver_license_number" && $value !="")
                {
                    $driverLicensePlateColumn = "  , tsd.plate_number AS 'safari_driver_plate_number', tsd.driver_license_number AS 'safari_driver_license_number' ";

                    $driverLicensePlateClause = " left join task_safari_driver tsd on tsd.task_id = t.id ";
                    $queryParm .= ($present_flag) ? " AND tsd.driver_license_number like '%".$value."%'" : "  tsd.driver_license_number like  '%".$value."%'";
                    $present_flag = true;

                }

            }

            if($assigned_flag || $waiting_for_coinspection_flag){
                //$assignedGroupClasue = " DISTINCT(t.id) as 'taskID' , ";
            }
        }



        if($type == "completed"){
            $orderBy = " order by t.started_time desc ";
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
            t.additional_notes,
          ql.list_title,
          fd.fullName AS 'driverName',
          fd.id AS 'driverID',
         
          ct.type_name,
         ct.id AS 'category_id',
         (CASE WHEN (t.task_status='completed' ) THEN (select count(results.id) from results , question_extra_option where results.task_id= t.id and results.extra_option_id =  question_extra_option.id and question_extra_option.value= N'تحذير' ) END) AS 'warnings' 
            ".$driverLicensePlateColumn."
        
        FROM
          tasks t
          
          INNER JOIN freelance_driver_tasks  fdt ON fdt.taskID =  t.id
          INNER JOIN freelance_drivers fd ON fd.id = fdt.driverID
 
        inner JOIN
          questionnaire_list ql
        ON
          ql.id = t.list_id
       
        inner JOIN
          company_types ct
        ON
          ct.id = ql.category_id".$insClause.$driverLicensePlateClause.$vh_clause.$queryParm.$orderBy.$limitq."";


        $data = $this->runQuery($sql);

        if ($type == "completed" || $type == "general") {
            if (is_array($data) && count($data) > 0) {
                foreach ($data as $value) {


                    /* if(isset($value['permit_ID']) && $value['permit_ID']!="")
                     {
                         $value['permit_details'] = $this->get_table_colums("e_permits", " permitID, reportID , subVenue", " WHERE id = ".$value['permit_ID']."", true);
                     }*/

                    $value["inspectors"] = $this->getTaskInspector($value["id"]);

                    if (isset($parameters['complete_result'])  &&  $parameters['complete_result'] == "warning") {
                        $value['violations'] = "";
                        //$value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
                    } else if (isset($parameters['complete_result']) && $parameters['complete_result'] == "violation") {

                        if(isset($parameters["nopagination"]) && $parameters["nopagination"]=="yes")
                        {
                            $value['violations']=  $this->get_violation_on_task($value['id']);
                        }
                        else{
                            $driverViolation = $this->get_violation_on_task($value['id']);
                            if(is_array($driverViolation) && count($driverViolation)>0){
                                $value['violations']= "yes";
                            }else{
                                $value['violations']= "";
                            }
                        }


                    } else {

                        if(isset($parameters["nopagination"]) && $parameters["nopagination"]=="yes")
                        {
                            $value['violations']=  $this->get_violation_on_task($value['id']);
                        }else{
                            $driverViolation = $this->get_violation_on_task($value['id']);
                            if(is_array($driverViolation) && count($driverViolation)>0){
                                $value['violations']= "yes";
                            }else{
                                $value['violations']= "";
                            }
                        }

                        //$value['violations'] = $this->get_violation_on_task($value['id']);
                        //$value['warnings'] = $this->get_warnings_on_completed_tasks($value['id']);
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

    }

    function getLicenseIDsByNo($license_no)
    {
        $result = "";
        $sql = "select id from companies where license_info like '".$license_no."%' offset  0 rows fetch next  20 rows only";
        $data = $this->runQuery($sql);

        if(is_array($data) && count($data)>0)
        {
            foreach ($data as $key=>$value)
            {
                $result.=($result!="")?" or c.id = ".$value["id"]."":" c.id = ".$value["id"]."";
            }
        }

        if($result!="")
        {
            $result = "(".$result.")";
        }

        return $result;


    }


    function getTaskInspector($taskID)
    {
        $inspectors = "";
        $sql = "SELECT 
            STUFF((SELECT ',' + (concat(i.id, ':' ,i.first_name, ':', i.employee_id))
            FROM inspectors i , task_inspectors ti
            WHERE  i.id =  ti.inspectorID  and ti.taskID = ".$taskID."
            FOR XML PATH('')),1,1,'') AS 'task_inspectors'
        FROM task_inspectors ti, inspectors i 
        where ti.inspectorID = i.id and ti.taskID = ".$taskID."";

        $data = $this->runQuery($sql, true);

        if(isset($data["task_inspectors"]) && $data["task_inspectors"]!=""){
            $inspectors = $data["task_inspectors"];
        }

        return $inspectors;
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
    function  countFilterTasks($type, $parameters, $start_point='' , $limit = '')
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
        $classificationQ="";
        $driverLicensePlateClause = "";
        //$driverLicensePlateClause = " left join task_safari_driver tsd on tsd.task_id = t.id ";


        $vh_clause = "";
        $sync_with_vms =  1;
        $warning_clause="";
        if(isset($parameters["sync_with_vms"]) && $parameters["sync_with_vms"]==0)
            $sync_with_vms = 0;//$parameters["sync_with_vms"];

        if($limit!="")
        {
            //$limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
            $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
        }

        $DSTCheckList= $this->getDSTChecklist();
        $DSTCheckListID = (isset($DSTCheckList["id"]) && $DSTCheckList["id"]!="" && $DSTCheckList["id"] > 0)?$DSTCheckList["id"]:"";


        if(is_array($parameters) && count($parameters)>0)
        {
            foreach($parameters as $key=>$value)
            {

                if ($key == "is_actioned" && $value!="") {

                    if($value=="yes")
                    {
                        $queryParm .= ($present_flag) ? " AND t.is_actioned = 1" : "  t.is_actioned = 1";
                    }else{
                        $queryParm .= ($present_flag) ? " AND (t.is_actioned=0 OR t.is_actioned IS NULL) " : "  (t.is_actioned=0 OR  t.is_actioned IS NULL)";
                    }

                    $present_flag = true;

                }
                else if ($key == "classificationCategoryID" && $value != "") {

                    $queryParm.=($queryParm)?" and t.id in (select task_id from results where question_id in (select id from questions where classification_category_id=".$value."))":" t.id in (select task_id from results where question_id in (select id from questions where classification_category_id=".$value."))";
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
                else if ($key == "task_type" && $value != "" && $value == "dnrd_task") {
                    $queryParm .= ($present_flag) ? " AND t.is_dnrd_task=1 " : "  t.is_dnrd_task=1";

                    $present_flag = true;
                }else if ($key == "task_type" && $value != "" && $value == "complaint_task") {
                    $queryParm .= ($present_flag) ? " AND t.complaintId > 0 " : "  t.complaintId > 0";
                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "subvenue_verification") {
                    $queryParm .= ($present_flag) ? " AND t.subvenu_verification_id  > 0  " : "  t.subvenu_verification_id > 0 ";

                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "classification_unit") {
                    $queryParm .= ($present_flag) ? " AND t.record_type  = 'classification_unit' " : "  t.record_type  = 'classification_unit' ";
                    
                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "operator_registration") {
                    $queryParm .= ($present_flag) ? " AND t.record_type  = 'operator_registration' " : "  t.record_type  = 'operator_registration' ";
                    
                    $present_flag = true;
                }else if ($key == "task_type" && $value != "" && $value == "complaint_pool") {
                    $queryParm .= ($present_flag) ? " AND t.complaintId > 0  AND is_pool_task =  1 AND poolID > 0 " : "  t.complaintId > 0 AND is_pool_task =  1 AND poolID > 0";
                    
                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "subvenue_pool") {
                    $queryParm .= ($present_flag) ? " AND t.subvenu_verification_id  > 0 AND is_pool_task =  1 AND poolID > 0 " : "  t.subvenu_verification_id > 0 AND is_pool_task =  1 AND poolID > 0 ";
                    
                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "classification_pool") {
                    $queryParm .= ($present_flag) ? " AND t.record_type  = 'classification_unit' AND is_pool_task =  1 AND poolID > 0 " : "  t.record_type  = 'classification_unit' AND is_pool_task =  1 AND poolID > 0 ";
                    
                    $present_flag = true;
                }
                else if ($key == "task_type" && $value != "" && $value == "operator_pool") {
                    $queryParm .= ($present_flag) ? " AND t.record_type  = 'operator_registration' AND is_pool_task =  1 AND poolID > 0 " : "  t.record_type  = 'operator_registration' AND is_pool_task =  1 AND poolID > 0 ";
                    $present_flag = true;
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
                    else if($value=="asked_for_more_info")
                    {
                        $queryParm .= ($present_flag) ? " AND t.task_status = 'waiting_for_audit'" : "  t.task_status = 'waiting_for_audit'";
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

                    if($DSTCheckListID!="")
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is  null AND t.list_id!=".$DSTCheckListID." " : "  vh.task_id is  null AND  t.list_id!=".$DSTCheckListID."";

                    }else
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is  null " : "  vh.task_id is  null";

                    }
                    // $queryParm .= ($present_flag) ? " AND t.id IN (SELECT task_id FROM warnings)" : "  t.id IN (SELECT task_id FROM warnings)";
                    $present_flag = true;
                }
                else if ($key == "complete_result" && $value == "met") {
                    $vh_clause = " LEFT OUTER JOIN violation_history    vh on t.id = vh.task_id";

                    if($DSTCheckListID!="")
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is  null AND t.list_id=".$DSTCheckListID." " : "  vh.task_id is  null AND  t.list_id=".$DSTCheckListID."";

                    }else
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is  null " : "  vh.task_id is  null";

                    }
                    // $queryParm .= ($present_flag) ? " AND t.id IN (SELECT task_id FROM warnings)" : "  t.id IN (SELECT task_id FROM warnings)";
                    $present_flag = true;
                } else if ($key == "complete_result" && $value == "violation") {
                    $vh_clause = " LEFT OUTER JOIN violation_history    vh on t.id = vh.task_id ";
                    if($DSTCheckListID!="")
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is not null  AND t.list_id !=".$DSTCheckListID."" : "  vh.task_id is not null AND t.list_id!= ".$DSTCheckListID."";
                    }
                    else
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is not null " : "  vh.task_id is not null";

                    }
                    //$queryParm .= ($present_flag) ? " AND t.id IN (SELECT task_id FROM violation_history)" : "  t.id IN (SELECT task_id FROM violation_history)";
                    $present_flag = true;
                }
                else if ($key == "complete_result" && $value == "unmet") {
                    $vh_clause = " LEFT OUTER JOIN violation_history    vh on t.id = vh.task_id ";
                    if($DSTCheckListID!="")
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is not null  AND t.list_id =".$DSTCheckListID."" : "  vh.task_id is not null AND t.list_id= ".$DSTCheckListID."";
                    }
                    else
                    {
                        $queryParm .= ($present_flag) ? " AND vh.task_id is not null " : "  vh.task_id is not null";

                    }
                    //$queryParm .= ($present_flag) ? " AND t.id IN (SELECT task_id FROM violation_history)" : "  t.id IN (SELECT task_id FROM violation_history)";
                    $present_flag = true;
                }
                else if ($key == "complete_result" && $value == "warning") {
                    $queryParm .= ($present_flag) ? " AND  t.id in (select  
                            distinct results.task_id
                            from results,  question_extra_option  
                            where  
                            
                            results.extra_option_id = question_extra_option.id
                            and question_extra_option.value=N'تحذير')": " t.id in (select  
                            distinct results.task_id
                            from results,  question_extra_option  
                            where  
                            
                            results.extra_option_id = question_extra_option.id
                            and question_extra_option.value=N'تحذير')";

                    $present_flag = true;
                }
                else if ($key == "date"  && $value !="") {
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
                else if($key =="inspection_type_id" && $value !="")
                {
                    $queryParm .= ($present_flag) ? " AND t.inspection_type_id = ".$value."" : "  t.inspection_type_id = ".$value."";
                    $present_flag = true;

                }
                else if($key =="driver_plate_number" && $value !="")
                {
                    $driverLicensePlateClause = " left join task_safari_driver tsd on tsd.task_id = t.id ";
                    $queryParm .= ($present_flag) ? " AND tsd.plate_number like '%".$value."%'" : "  tsd.plate_number like  '%".$value."%'";
                    $present_flag = true;

                }
                else if($key =="driver_license_number" && $value !="")
                {
                    $driverLicensePlateClause = " left join task_safari_driver tsd on tsd.task_id = t.id ";
                    $queryParm .= ($present_flag) ? " AND tsd.driver_license_number like '%".$value."%'" : "  tsd.driver_license_number like  '%".$value."%'";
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
                ".$companyClause.$driverLicensePlateClause.$classificationQ.$subVenueQuery.$categoryClasue.$areaQuery.$insClause.$vh_clause.$queryParm.$havingClause." ".$limitq;





        $data = $this->runQuery($sql, true);
        return $data["record"];


    }

    function  countFilterTasksFreelanceDriver($type, $parameters, $start_point='' , $limit = '')
    {
        $actualParameters = $parameters;
        $result = array();
        $insClause = "";
        $queryParm = "";
        $present_flag = false;
        $limitq = "";
        $havingClause = "";
        $companyClause = "";
        $categoryClasue = "";
        $assignedGroupClasue = "";
        $assigned_flag = false;
        $waiting_for_coinspection_flag = false;
        $driverLicensePlateClause = " ";
        //$driverLicensePlateClause = " left join task_safari_driver tsd on tsd.task_id = t.id ";

        $vh_clause = "";
        $sync_with_vms =  1;
        if(isset($parameters["sync_with_vms"]) && $parameters["sync_with_vms"]==0)
            $sync_with_vms = 0;//$parameters["sync_with_vms"];

        if($limit!="")
        {
            // $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
            $limitq = " offset ".$start_point." rows fetch next ".$limit ." rows only";
        }

        if(is_array($parameters) && count($parameters)>0)
        {
            foreach($parameters as $key=>$value)
            {

                if ($key == "inspector" && $value != "") {
                    $insClause = " LEFT  OUTER JOIN  task_inspectors ti ON t.id = ti.taskID
                         LEFT JOIN inspectors i ON i.id = ti.inspectorID ";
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
                }else if ($key == "task_type" && $value != "" && $value == "complaint_task") {
                    $queryParm .= ($present_flag) ? " AND t.complaintId > 0 " : "  t.complaintId > 0";
                    $present_flag = true;
                }
                else if ($key == "reference_no" && $value != "" ) {
                    $queryParm .= ($present_flag) ? " AND t.id  like '%".$value."%' " :" t.id  like '%".$value."%' " ;
                    $present_flag = true;
                } else if ($key == "task_status" && $value != "" && $value == "waiting_for_audit") {
                    $queryParm .= ($present_flag) ? " AND t.waiting_for_audit = 1  AND t.task_status = 'notstarted'" : "  t.waiting_for_audit = 1 AND t.task_status = 'notstarted'";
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
                }
                else if ($key == "complete_result" && $value == "warning") {
                    $queryParm .= ($present_flag) ? " AND  t.id in (select  
                            distinct results.task_id
                            from results,  question_extra_option  
                            where  
                            
                            results.extra_option_id = question_extra_option.id
                            and question_extra_option.value=N'تحذير')": " t.id in (select  
                            distinct results.task_id
                            from results,  question_extra_option  
                            where  
                            
                            results.extra_option_id = question_extra_option.id
                            and question_extra_option.value=N'تحذير')";

                    $present_flag = true;
                }
                else if ($key == "date"  && $value !="") {
                    $dateRange = explode(",", $value);
                    if(isset($dateRange[0]) && isset($dateRange[1]))
                    {

                        /* if($type == "general"){

                             $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102)) )" : "  ( convert(datetime, convert(varchar(10), t.due_date, 102)) >=  convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102))  and  convert(datetime, convert(varchar(10), t.due_date, 102))  <=  convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102)) )";

                         }else if($type == "completed"){
                             $queryParm .= ($present_flag) ? " AND ( convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102)) and  convert(datetime, convert(varchar(10), t.started_time, 102)) <= convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102))  )" :"  ( convert(datetime, convert(varchar(10), t.started_time, 102))  >= convert(datetime, convert(varchar(10), '".$dateRange[0]."', 102)) and  convert(datetime, convert(varchar(10), t.started_time, 102)) <= convert(datetime, convert(varchar(10), '".$dateRange[1]."', 102))  )";
                         }*/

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
                else if($key =="driverID" && $value !="")
                {
                    $queryParm .= ($present_flag) ? " AND fd.id = ".$value."" : "  fd.id = ".$value."";
                    $present_flag = true;

                }
                else if($key =="inspection_type_id" && $value !="")
                {
                    $queryParm .= ($present_flag) ? " AND t.inspection_type_id = ".$value."" : "  t.inspection_type_id = ".$value."";
                    $present_flag = true;

                }
                else if($key =="driver_plate_number" && $value !="")
                {
                    $driverLicensePlateClause = " left join task_safari_driver tsd on tsd.task_id = t.id ";
                    $queryParm .= ($present_flag) ? " AND tsd.plate_number like '%".$value."%'" : "  tsd.plate_number like  '%".$value."%'";
                    $present_flag = true;

                }
                else if($key =="driver_license_number" && $value !="")
                {
                    $driverLicensePlateClause = " left join task_safari_driver tsd on tsd.task_id = t.id ";
                    $queryParm .= ($present_flag) ? " AND tsd.driver_license_number like '%".$value."%'" : "  tsd.driver_license_number like  '%".$value."%'";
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
                  
                   INNER JOIN freelance_driver_tasks  fdt ON fdt.taskID =  t.id
                  INNER JOIN freelance_drivers fd ON fd.id = fdt.driverID
                  
                ".$driverLicensePlateClause.$categoryClasue.$insClause.$vh_clause.$queryParm.$havingClause." ".$limitq;



        $data = $this->runQuery($sql, true);
        return $data["record"];


    }

    function getActivityCodeBycategories($category_ids)
    {
        $sql = "SELECT
        DISTINCT(ac.id) as 'id',  concat(ac.activity_name, '(',ac.activity_code, ')' ) as 'activity_code', ac.activity_name_arabic
        FROM activity_codes ac
        LEFT JOIN category_activity_code cac ON ac.id = cac.activity_id
        LEFT JOIN company_types ct ON ct.id = cac.category_id
        WHERE ct.id IN(".$category_ids.")";

        return $this->runQuery($sql);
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

    function countTaskRecord($parameters = array())
    {
        $subq = "";
        if(isset($parameters["role"] ) && $parameters["role"] == "hos")
        {
            $subq.= ($subq!="")?" AND i.hos_id = ".$parameters["admin_id"]."":"  i.hos_id = ".$parameters["admin_id"]."";
        }

        if(isset($parameters["status"]) && $parameters["status"]!="")
        {
            $subq.= ($subq!="")?" AND t.task_status = '".$parameters["status"]."'":"  t.task_status = '".$parameters["status"]."'";
        }

        if(isset($parameters["group_id"]) && $parameters["group_id"]!="")
        {
            $subq.= ($subq!="")?" AND t.group_id = ".$parameters["group_id"]."":"  t.group_id = ".$parameters["group_id"]."";
        }

        if($subq!="")
        {
            $subq = " WHERE ".$subq."";
        }
        $sql = "SELECT COUNT(DISTINCT(t.id)) AS 'record' FROM tasks t
        LEFT JOIN task_inspectors ti ON ti.taskID = t.id
        LEFT JOIN inspectors i ON i.id = ti.inspectorID ".$subq."";


        $data = $this->runQuery($sql, true);
        return $data["record"];

    }

    function countViolationHistoryRecord($type= "", $id="", $group_id="")
    {
        $subq = "";

        $dstChecklist = $this->getDSTChecklist();

        if(isset($dstChecklist["id"]) && $dstChecklist["id"]!="" && is_numeric($dstChecklist["id"]))
        {
            $subq .= ($subq!="")? " AND t.list_id != ".$dstChecklist["id"]."":" t.list_id != ".$dstChecklist["id"]."";
        }
        if($type =="hos")
        {
            $subq .= ($subq!="")? " AND i.hos_id = ".$id."":"  i.hos_id = ".$id."";
        }

        if($group_id!="")
        {
            $subq .= ($subq!="")? " AND i.group_id = ".$group_id."":"  i.group_id = ".$group_id."";
        }

        if($subq!=""){
            $subq = " WHERE ".$subq."";
        }

        $sql = "SELECT count(vh.id) as 'record' 
                FROM violation_history vh 
                left join inspectors i on i.id = vh.inspector_id
                left join tasks t on t.id = vh.task_id".$subq;

        $data = $this->runQuery($sql, true);
        return $data["record"];

    }

    function getInspectorInDuration($id, $date)
    {
        $sql = "SELECT
               inactive_note,
              inactive_sdate,
              inactive_edate
            FROM
              inspectors
            WHERE  id = ".$id."  AND  inactive_sdate is not null and   convert(datetime, convert(varchar(10), inactive_edate, 102))  >=  convert(datetime, convert(varchar(10), '".date("Y-m-d", time())."', 102))";

        return $this->runQuery($sql, true);
    }

    function checkIfInspectorIsInactive($ID, $start_date, $end_date)
    {
        $sql = "SELECT id, first_name , inactive_sdate, inactive_edate FROM inspectors WHERE ( inactive_sdate BETWEEN  '".$start_date."' AND '".$end_date."' or inactive_edate BETWEEN '".$start_date."' AND '".$end_date."') AND id = ".$ID."";
        return $this->runQuery($sql, true);
    }

    function getCompanyDetailById($companyId)
    {
        $result = array();
        $sql = "SELECT
              c.id,
              c.company_name,
              c.company_name_arabic,
              c.license_info,
              c.latitude,
              c.longitude,
              c.license_issue_date,
              c.license_expire_date,
              c.landline,
              c.phone_no,
              c.email_address,
              c.pro_name,
              c.pro_email,
              c.pro_contact_no,
              c.is_closed,
              c.establishment_type,
              c.alternativeNumber,
              c.address,
              fz.name as 'freezone_zone',
                STUFF((SELECT ',' + (CONCAT(ac.activity_name,'-', ac.activity_code))
                    FROM activity_codes ac , company_activity_code cac 
                    WHERE  ac.id = cac.activity_id  and cac.company_id =  ".$companyId."
                    FOR XML PATH('')),1,1,'') AS 'activity_code',
                
                     STUFF((SELECT ',' + (convert(varchar, ac.id))
                    FROM activity_codes ac , company_activity_code cac 
                    WHERE  ac.id = cac.activity_id  and cac.company_id =  ".$companyId."
                    FOR XML PATH('')),1,1,'') AS 'activity_id'
            FROM
              companies c
            LEFT JOIN company_activity_code cac ON cac.company_id = c.id
            LEFT JOIN activity_codes ac ON ac.id = cac.activity_id
            LEFT JOIN freezone_zones fz on fz.id = c.zone_id
            WHERE c.id = ".$companyId."";
        $result = $this->runQuery($sql, true);
        if(is_array($result) && count($result)>0)
        {
            if($result['activity_id']!="" )
                $result['categories'] = $this->getCompanyCategoriesByActivityCode($result['activity_id']);
        }

        return $result;
    }

    private function getCompanyCategoriesByActivityCode($activityCode)
    {
         $sql = "SELECT
              DISTINCT(ct.id),
              ct.type_name AS 'category_name'
            FROM
              company_types ct,
              category_activity_code cac
            WHERE
              cac.category_id = ct.id AND cac.activity_id  in(".$activityCode.") ";
    
        return $this->runQuery($sql);
    }

    function getGeneralTaskReport($id="", $type="inspector", $role="", $admin_id="", $group_id="")
    {
        $subq = "";
        $insQuery = "";
        if($role!="" && $role=="hos")
        {
            $insQuery = " left join task_inspectors ti on ti.taskID =  t.id
                         left join inspectors i on i.id =  ti.inspectorID ";

            $subq .= ($subq!="") ? "  AND i.hos_id= ".$admin_id."":"   i.hos_id= ".$admin_id."" ;
        }
        if($id!="" && $type == "inspector")
        {
            $insQuery = " left join task_inspectors ti on ti.taskID =  t.id
                         left join inspectors i on i.id =  ti.inspectorID ";

            $subq .= ($subq!="")?" AND ti.inspectorID =  ".$id."": "  ti.inspectorID = ".$id."";
        }

        if($id!="" && $type == "company")
        {
            $subq .= ($subq!="")?" AND t.company_id =  ".$id."":"  t.company_id =  ".$id."";
        }

        if($group_id!="")
        {
            $subq.= ($subq!="")? " AND t.group_id = ".$group_id."": "  t.group_id = ".$group_id."";
        }

        if($subq!="")
        {
            $subq =  " WHERE ".$subq."";
        }

        $sql = "SELECT COUNT(CASE WHEN ((t.task_status = 'notstarted' or t.task_status = 'on_way') and t.waiting_for_audit = 0) THEN 1 END) AS 'notstarted',
          COUNT(CASE WHEN (t.task_status = 'unfinished' ) THEN 1 END) AS 'closed',
        COUNT(CASE WHEN t.task_status = 'completed' THEN 1 END) AS 'completed',
        COUNT(CASE WHEN t.task_status = 'started' THEN 1 END) AS 'active'
        FROM tasks t   ".$insQuery.$subq;

        return $this->runQuery($sql, true);
    }

    function getSuccessfullAndUnSuccessfulTasks($companyID="",  $role="", $admin_id="", $group_id="")
    {
        $result = array();
        $subq = "";

        if($role!="" && $role=="hos")
        {
            $subq = " AND i.hos_id= ".$admin_id."";
        }

        if($companyID!="")
        {
            $subq .=" AND t.company_id=".$companyID."";
        }

        if($group_id!="")
        {
            $subq .=" AND t.group_id=".$group_id."";
        }

        $passq = "select count(DISTINCT (t.id)) as record from tasks t

            left join task_inspectors ti on ti.taskID =  t.id
            left join inspectors i on i.id =  ti.inspectorID
            where t.id not in  (select task_id from violation_history where violation_history.task_id = t.id)
            and  t.task_status = 'completed' ".$subq;
        $passData = $this->runQuery($passq, true);

        $result["successfull"] = $passData["record"];

        $failq = "select count(DISTINCT (t.id)) as record from tasks t

            left join task_inspectors ti on ti.taskID =  t.id
            left join inspectors i on i.id =  ti.inspectorID
            where t.id  in  (select task_id from violation_history where violation_history.task_id = t.id)
            and  t.task_status = 'completed' ".$subq;
        $passData = $this->runQuery($failq, true);

        $result["unsuccessfull"] = $passData["record"];

        /*$sql = "SELECT COUNT( CASE WHEN ( t.establishment_violation_id IS NOT NULL or t.error_description IS NOT NULL ) THEN 1 END ) AS 'unsuccessfull',
               COUNT( CASE WHEN ( t.establishment_violation_id IS NULL or t.error_description IS NULL ) THEN 1 END ) AS 'successfull'
               FROM tasks t

               left join task_inspectors ti on ti.taskID =  t.id
       left join inspectors i on i.id =  ti.inspectorID
               where t.task_status = 'completed' ".$subq;*/

        return $result;
    }

    function geGeneralInspectorReport($id="", $role="", $admin_id="")
    {
        $subq = "";
        $hosq= "";
        if($id!="")
        {
            $subq = "  WHERE i.id = ".$id;
        }

        if($role!="" && $role =="hos")
        {
            $subq.= ($subq)?" AND  i.hos_id = ".$admin_id."": " WHERE i.hos_id = ".$admin_id."";
        }

        $sql = "SELECT COUNT(CASE WHEN (i.status='Active') THEN 1 END) AS 'active',
        COUNT(CASE WHEN i.status = 'Inactive' THEN 1 END) AS 'inactive' FROM inspectors i ".$subq;
        return $this->runQuery($sql, true);
    }



    /*
     * IMS-34
     * */

    function getACListingByEstCount($parameters = array(),  $limit=PER_PAGE, $start=0)
    {

        $subq = "";
        $companyQuery  = "";

        $limitq = "";
        if(!isset($parameters["pagination"]))
        {
            $limitq = " offset ".$start." rows fetch next ".$limit ." rows only";
        }
        if(isset($parameters["activity_id"]) && $parameters["activity_id"]!="")
        {
            $subq.= " WHERE ac.id =  ".$parameters["activity_id"]."";
        }

        if (isset($parameters["is_closed"])  && $parameters["is_closed"]==0) {
            $companyQuery= " , (select count(company_activity_code.ID) 
             from company_activity_code
             left join companies  on company_activity_code.company_id = companies.id 
             where company_activity_code.activity_id = ac.id  and companies.is_closed=0 ) as 'total_companies'";
        }else{
            $companyQuery= " , (select count(company_activity_code.ID) from company_activity_code where company_activity_code.activity_id =  ac.id) as 'total_companies' ";
        }

        $sql = "SELECT
            ac.id, ac.activity_code, ac.activity_name, ac.activity_name_arabic ".$companyQuery."
            from activity_codes ac ".$subq."  order by id ".$limitq."";

        return $this->runQuery($sql);
    }


    /*
     * IMS-45
     * */

    function getCommaSeperatedViolationsForTask($taskID)
    {
        $violationList = "";
        $sql = "SELECT  
            STUFF((SELECT ',' + ( CONCAT(v.violation_name_arabic,' (', v.violation_code,')' ))
            FROM violation_history vh , tasks t , violations v 
            WHERE   vh.task_id = t.id AND vh.violation_id =  v.id AND vh.task_id  = ".$taskID."
            FOR XML PATH('')),1,1,'') AS 'violationList'";
        $data = $this->runQuery($sql, true);
        if(isset($data["violationList"]) && $data["violationList"]!="")
        {
            $violationList =  $data["violationList"];
        }
        return $violationList;
    }

    /*
     * IMS-48
     * */
    function searchViolationBYNameOrCode($parameters = array())
    {
        $colname = ($parameters["site_lang"]=="english")?" CONCAT('(', violation_code,')',violation_name) as 'text'  ": " CONCAT('(', violation_code,')',violation_name_arabic) as 'text' ";
        $sql = "select 
            id , ".$colname."
            from violations
            where ((violation_name like N'%".$parameters["query"]."%' OR violation_name_arabic like N'%".$parameters["query"]."%') OR (violation_code like '%".$parameters["query"]."%'))";

        return $this->runQuery($sql);
    }


    //subvenue functions


    function getViolationHistoryIDByTaskAndVioaltionID($parameters = array())
    {
        $sql = "SELECT
        vh.id 
        FROM violation_history vh , violations v 
        WHERE v.id =  vh.violation_id
        AND vh.task_id =  ".$parameters["taskID"]." AND v.violation_code =  '".$parameters["OffenceCode"]."'";

        return $this->runQuery($sql, true);
    }

    /*
     * 2017-05-22
     * search subvenue by name
     * */

    function searchSubVenue($parameters = array())
    {
        $subq = "";

        if(isset($parameters["name"]) && $parameters["name"]!="")
        {
            $subq.= "and sb.subVenue like N'%".$parameters["name"]."%'";
        }

        if(isset($parameters["establishmentID"]) && $parameters["establishmentID"]!="" && isset($parameters["multiple"]) && $parameters["multiple"]!="")
        {
            $subq.= "and sb.establishmentID IN ( ".$parameters["establishmentID"].")";
        }

        $sql = "select 
            c.company_name ,c.license_info, sb.id , sb.subVenue , sb.establishmentID
            from subvenues sb , companies c 
            where c.id = sb.establishmentID ".$subq."
             order by sb.subVenue offset 0  rows fetch next 50 rows only ";
        return $this->runQuery($sql);
    }


    function getSubVenueVerificationStatus($taskId)
    {

        return $this->runQuery("select * from [subvenue_verification_task] where task_id = ".$taskId."", true);
    }
    function getTaskSubvVenueName($taskID)
    {
        $subVenue  = "";
        $sql = "select 
            sb.subVenue
            from subvenues_tasks sbt , tasks t  , subvenues sb
            where t.id =  sbt.taskID
            and sb.id =  sbt.subVenueID
            and sbt.taskID =  ".$taskID."";

        $data = $this->runQuery($sql, true);

        if(isset($data["subVenue"]) && $data["subVenue"]!=""){
            $subVenue =    $data["subVenue"];
        }

        return $subVenue;
    }

    function getQuestionerListByGroup($parameters = array())
    {
        $subQuery = (isset($parameters["group_id"]))? " WHERE ct.group_id = ".$parameters["group_id"]."":"";

        $sql = "SELECT 
            ql.*
            FROM questionnaire_list ql 
            LEFT JOIN company_types ct ON ct.id =  ql.category_id ".$subQuery."";
        return $this->runQuery($sql);
    }



    function countForIncidentReport($groupID){
        $totalIncidents = 0;
        $sql = "SELECT 
            COUNT(inc.id) AS 'totalIncidents'
            FROM incidents inc 
            LEFT JOIN inspectors i ON i.id = inc.inspectorID 
            WHERE inc.urgency =  3 AND inc.email_sent = 0 AND i.group_id =  ".$groupID."";

        $data = $this->runQuery($sql, true);

        if(is_array($data) && isset($data["totalIncidents"]) && $data["totalIncidents"] >0)
        {
            $totalIncidents = $data["totalIncidents"];
        }

        return $totalIncidents;

    }

    function getInspectorTotalTasks($inspectorID)
    {


        $totalTasks = 0;
        $sql = "SELECT 
          COUNT(t.id) AS 'totalTasks' 
        FROM
          tasks t 
          LEFT JOIN task_inspectors ti 
            ON ti.taskID = t.id 
        WHERE ti.inspectorID = ".$inspectorID."
          AND  convert(datetime, convert(varchar(10), t.started_time, 102))   =  convert(datetime, convert(varchar(10), '".date("Y-m-d", time())."', 102))   
          AND ( t.task_status = 'unfinished' OR  t.task_status ='completed' OR waiting_for_audit = 1)";
        $data = $this->runQuery($sql, true);
        if(isset($data["totalTasks"]) && $data["totalTasks"] > 0)
        {
            $totalTasks+= $data["totalTasks"];
        }
        return $totalTasks;
    }

    function checkIfAreaIsAssignedToInspector($parameters= array())
    {
        $sql ="select 
        count(t.id)  as 'count' 
        from tasks t ,  area_tasks ats 
        where 
        ats.taskID = t.id
        and  t.task_status = 'notstarted' and ats.areaID in(".$parameters["areaID"].")
        AND  (convert(datetime, convert(varchar(10), t.start_date_time, 102)) >=  convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102))
        AND  convert(datetime, convert(varchar(10), t.due_date, 102)) <=  convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)))
        and t.id in (select taskID from task_inspectors where inspectorID = ".$parameters["inspectorID"].")";

        return  $this->runQuery($sql, true);
    }

    function checkIfTaskIsAreaTask($areaID, $taskID){
        $sql = "select id from area_tasks where taskID = ".$taskID." and areaID = ".$areaID."";
        $data = $this->runQuery($sql, true);

        return (isset($data["id"]) && $data["id"] > 0)?"yes":"no";
    }

    function getClassificationCategoriesListWithQuestions($listID="")
    {
        $subq = "";
        if($listID!="" && is_numeric($listID))
        {
            $subq= "WHERE cc.categoryID=".$listID."";
        }
        $sql = "select 
                cc.*,
                STUFF((SELECT ',' + (q.question_desc)
                            FROM questions q
                            WHERE  cc.id = q.classification_category_id
                            FOR XML PATH('')),1,1,'') AS 'questions'
                from classification_categories cc  ".$subq."";

        return $this->runQuery($sql);
    }

    function getQuestionListByListID($listID, $categoryID)
    {
        $sql = "select
            q.id, concat ('(',
            (
            select violations.violation_code from violations , question_extra_option , question_options 
            where violations.id= question_extra_option.violation_id
            and question_options.id= question_extra_option.option_id
            and  question_options.question_id= q.id) , ')', q.question_desc ) 'question_desc'
            from questions q 
            where list_id=".$listID." and (q.classification_category_id=".$categoryID."  OR classification_category_id is null  OR classification_category_id=0)";

        return $this->runQuery($sql);
    }

    //DST checklist questions

    function getDST_QuestionsList()
    {
        $sql = "select
              dst_qc.* , dst_cat.title
              from dst_questions_category dst_qc, 
              dst_category_list dst_cat
              where dst_qc.dst_category_id=dst_cat.id ";

        return $this->runQuery($sql);
    }

    function getEstablishmentACList($companyID="")
    {
        if($companyID!="")
        {
            $sql = "select 
                ac.id, ac.activity_code, ac.activity_name
                from company_activity_code cac 
                left join activity_codes ac on ac.id= cac.activity_id
                where cac.company_id= ".$companyID."";
            return $this->runQuery($sql);
        }else{
            return false;
        }

    }

    function getDSTChecklist()
    {
        $sql = "select 
          ql.*
          from questionnaire_list ql
          left join company_types ct on ct.id= ql.category_id
          where ct.is_dst_category=1";

        return $this->runQuery($sql, true);
    }

    function getDSTViolationCount($ListID="")
    {
        $ViolationCount = 0;
        if(isset($ListID) && $ListID!="")
        {
            $sql = " select 
              COUNT(vh.id) 'TotalViolations'
              from violation_history vh
              left join tasks t on t.id= vh.task_id
              where t.list_id= ".$ListID."";

            $data = $this->runQuery($sql, true);

            if(isset($data["TotalViolations"]) && $data["TotalViolations"]!="" && $data["TotalViolations"] > 0)
            {
                $ViolationCount= $data["TotalViolations"];
            }
        }


        return $ViolationCount;
    }

    function getDSTGrades($QuestionID="")
    {
        if($QuestionID!="")
        {
            $sql = "select 
            dst_ct.id,  dst_ct.title, dst_ct.title_arabic
            from dst_questions_category dst_q, dst_category_list dst_ct
            where dst_ct.id= dst_q.dst_category_id
            and dst_q.question_id= ".$QuestionID."";

            return $this->runQuery($sql);
        }else{
            return false;
        }

    }


    function getCCEmailListByViolationID($violationIds="")
    {
        $result = array();
        if(isset($violationIds) && $violationIds="")
        {
            $tempData = array();
            $sql = "select 
            vms_ec.id,  vms_ec.email_address, vms_el.violation_id, v.violation_code, v.violation_name
            from vms_email_config vms_ec,vms_email_violation_listing vms_el, violations v
            where vms_ec.id = vms_el.vms_email_id
            and v.id = vms_el.violation_id
            and vms_el.violation_id in (".$violationIds.")";

            $data = $this->runQuery($sql);
            $tempData=$data;
            $tempEmail = array();

            if(isset($data) && is_array($data) && count($data) > 0)
            {
                foreach ($data as $value)
                {
                    $emails = (isset($value["email_address"]) && $value["email_address"]!="")?explode(", ",$value["email_address"]):"";
                    if(isset($emails) && is_array($emails) && count($emails) > 0)
                    {
                        foreach ( $emails as $email)
                        {
                            $tempEmail[] = $email;
                        }
                    }

                }

                if(isset($tempEmail) && is_array($tempEmail) && count($tempEmail) > 0)
                {
                    $sortedEmails = array_unique($tempEmail);

                    if(isset($sortedEmails) && is_array($sortedEmails) && count($sortedEmails) > 0)
                    {
                        foreach ($sortedEmails as $sortedEmail)
                        {
                            $tempArray = array("Email"=>$sortedEmail);
                            $tempArray["Violations"]=$this->getViolationsByEmail($sortedEmail,$tempData );

                            $result[]= $tempArray;
                        }
                    }


                }
            }
        }


        return $result;

    }

    function getViolationsByEmail($sortedEmail,$tempData )
    {
        $violations = array();
        if(isset($tempData) && is_array($tempData) && count($tempData) > 0)
        {
            foreach ($tempData as $value)
            {
                $emails = (isset($value["email_address"]) && $value["email_address"]!="")?explode(", ",$value["email_address"]):"";
                if(isset($emails) && is_array($emails) && count($emails) > 0)
                {
                    foreach ( $emails as $email)
                    {
                        if(isset($email) && $email!="" && $email==$sortedEmail)
                        {
                            $violations[] = array("ViolationCode"=>$value["violation_code"], "ViolationName"=>$value["violation_name"]);
                        }
                    }
                }
            }
        }
        return $violations;
    }

    function getEstLastInspection($EstablishmentID="")
    {
        $result = array();
        if($EstablishmentID!="")
        {
            $sql = "select top 1  t.id, t.company_id, t.completed_date,
                (STUFF((SELECT ',' + (i.first_name)
                            FROM inspectors i , task_inspectors ti
                            WHERE  i.id =  ti.inspectorID  and ti.taskID =t.id 
                            FOR XML PATH('')),1,1,'') ) as 'task_inspectors'
                from tasks t where t.task_status= 'completed' and t.company_id= ".$EstablishmentID."
                order by t.completed_date desc ";

            $result= $this->runQuery($sql, true);
        }

        return $result;
    }

    function getLastInspectionOnPermit($PermitNumber="", $EstLicenseNumber="")
    {
        $data = array();
        if($PermitNumber!="" && $EstLicenseNumber!="")
        {
            $sql = "select 
            top 1 t.id, t.completed_date, t.due_date, t.company_id, t.task_status, 
              (STUFF((SELECT ',' + (i.first_name)
            FROM inspectors i , task_inspectors ti
            WHERE  i.id =  ti.inspectorID  and ti.taskID =t.id 
            FOR XML PATH('')),1,1,'') ) as 'task_inspectors'
            from e_permits ep,  tasks t , companies c 
            where 
             ep.id= t.permit_ID
             and ep.establishmentID= c.id 
            and ep.permitID='".$PermitNumber."'
            and c.license_info = '".$EstLicenseNumber."'
            and t.task_status in ('completed', 'unfinshed', 'notstarted')
            order by t.id desc";

            $data= $this->runQuery($sql, true);
        }

        return $data;

    }

    function getQuestionIdByViolationCode($violationCode)
    {
        $sql  = "select 
                          q.id , qo.id 'optionId', qeo.id 'extraOptionId', q.question_desc_en, q.question_desc
                          from questions q , question_options qo , question_extra_option qeo , violations v
                          where q.id = qo.question_id
                          and qo.id = qeo.option_id
                          and v.id = qeo.violation_id
                          and v.violation_id= ".$violationCode."";

        return $this->runQuery($sql, true);

    }

    function getOptionListByListId($listId)
    {
        $sql = "select * from question_options where question_id in (
                select id from questions where list_id= ".$listId."
                )";

        return $this->runQuery($sql);
    }

    function getExtraOptionListByListId($listId)
    {
        $sql = "select * from question_extra_option
                where option_id in (
                select id from question_options where question_id in (
                select id from questions where list_id= ".$listId."
                ))";

        return $this->runQuery($sql);
    }


    //expired licenses

    function countExpiredLicenses()
    {
        $totalExpiredLicense = 0;
        $today = date("Y-m-d", time());
        $sql = "SELECT
                count( DISTINCT c.id) 'count' 
                FROM 
                    companies c,
                    company_activity_code cac,
                    activity_codes ac,
                    category_activity_code mcac,
                    company_types ct 
                WHERE
                cac.company_id = c.id
                AND ac.id = cac.activity_id
                AND ac.id = mcac.activity_id
                AND ct.id = mcac.category_id
                AND c.is_closed = 0
                AND  convert(datetime, convert(varchar(10), license_expire_date, 102)) <= convert(datetime, convert(varchar(10), '".$today."', 102))";

        $data = $this->runQuery($sql, true);

        if(is_array($data) && isset($data["count"]) && $data["count"] >0)
        {
            $totalExpiredLicense = $data["count"];
        }

        return $totalExpiredLicense;
    }


    function getExpiredLicensesEstablishments($parameters=array(), $limit=PER_PAGE, $start=0)
    {

        $limitq = "";
        $activityCodeQ = "";
        if(!isset($parameters["pagination"]))
        {
            $limitq = " order by c.id offset ".$start." rows fetch next ".$limit ." rows only";
        }

        $activityJoin = "";
        $subq = "";

        /*  if (isset($parameters["today"])  && $parameters["today"]!= "") {
              $subq .= ($subq!="") ?" AND convert(datetime, convert(varchar(10), c.license_expire_date, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["today"]."', 102))":"  convert(datetime, convert(varchar(10), c.license_expire_date, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["today"]."', 102))";
          }

          if (isset($parameters["start_date"])  && $parameters["start_date"]!= "" && isset($parameters["end_date"])  && $parameters["end_date"]!= "") {

              $subq .= ($subq!="") ?" AND ( convert(datetime, convert(varchar(10), c.license_expire_date, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102)) AND convert(datetime, convert(varchar(10), c.license_expire_date, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) ) ":" ( convert(datetime, convert(varchar(10), c.license_expire_date, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102)) AND convert(datetime, convert(varchar(10), c.license_expire_date, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) ) ";
          }

          if (isset($parameters["license_no"])  && $parameters["license_no"]!= "") {
              $subq .= ($subq!="") ?"  AND ( c.license_info like '%" . $parameters["license_no"] . "%' )":"  ( c.license_info like '%" . $parameters["license_no"] . "%')";
          }
          if (isset($parameters["name"]) && $parameters["name"]!= "") {

              $subq .=  ($subq!="") ? " AND  ( contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"'))": " ( contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"'))";
              //$subq.= ($subq!="")?"  AND ( c.company_name like '%" . $parameters["name"] . "%'  OR c.company_name_arabic like '%".$parameters["name"]."%') " :"  ( c.company_name like '%" . $parameters["name"] . "%'  OR c.company_name_arabic like '%".$parameters["name"]."%') ";
          }

          if (isset($parameters["address"]) && $parameters["address"] != "") {
              $subq.= ($subq!="")?" AND c.address like N'%" . $parameters["address"] . "%'":"  c.address like N'%" . $parameters["address"] . "%'";
          }

          if (isset($parameters["activity_code"]) && $parameters["activity_code"] != "") {
              $activityJoin = " left join company_activity_code cac on cac.company_id =  c.id ";

              $subq.= ($subq!="")?" AND cac.activity_id = ".$parameters["activity_code"]."":"  cac.activity_id = ".$parameters["activity_code"]."";
          }



          if (isset($parameters["openStatus"])  && $parameters["openStatus"]==0) {

              $subq .= ($subq!="") ?" AND c.is_closed = 0 ":" c.is_closed = 0 ";
          }else  if (isset($parameters["openStatus"])  && $parameters["openStatus"]==1) {
               $subq .= ($subq!="") ?" AND c.is_closed = 1 ":" c.is_closed = 1 ";
          }*/

        if (isset($parameters["today"])  && $parameters["today"]!= "") {
            $subq .= " AND convert(datetime, convert(varchar(10), c.license_expire_date, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["today"]."', 102))";
        }

        if (isset($parameters["start_date"])  && $parameters["start_date"]!= "" && isset($parameters["end_date"])  && $parameters["end_date"]!= "") {
            $subq .= " AND ( convert(datetime, convert(varchar(10), c.license_expire_date, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102)) AND convert(datetime, convert(varchar(10), c.license_expire_date, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) ) ";
        }

        if (isset($parameters["license_no"])  && $parameters["license_no"]!= "") {
            $subq .= "  AND ( c.license_info like '%" . $parameters["license_no"] . "%' )";
        }
        if (isset($parameters["name"]) && $parameters["name"]!= "") {

            //$subq .=  ($subq!="") ? " AND  ( contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"'))": " ( contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"'))";
            $subq.= "  AND ( c.company_name like '%" . $parameters["name"] . "%'  OR c.company_name_arabic like '%".$parameters["name"]."%') " ;
        }

        if (isset($parameters["address"]) && $parameters["address"] != "") {
            $subq.= " AND c.address like N'%" . $parameters["address"] . "%'";
        }

        if (isset($parameters["activity_code"]) && $parameters["activity_code"] != "") {
            // $activityJoin = " left join company_activity_code cac on cac.company_id =  c.id ";

            $subq.= " AND cac.activity_id = ".$parameters["activity_code"]."";
        }

        if (isset($parameters["openStatus"])  &&  $parameters["openStatus"]!="" && $parameters["openStatus"]==0) {
            $subq .= " AND c.is_closed = 0 ";
        }else  if (isset($parameters["openStatus"])  &&  $parameters["openStatus"]!=""  &&  $parameters["openStatus"]==1) {
            $subq .= " AND c.is_closed = 1 ";
        }

        if(isset($parameters["includeAC"]))
        {
            $activityCodeQ = ", (select STUFF (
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
            WHERE ac.id = cac.activity_id and cac.company_id= c.id FOR XML PATH ('')),
            1,
            1,
            ''
          ) ) as 'activity_codes'";
        }
        /*  if ($subq != "") {
              $subq = " WHERE " . $subq . "";
          }*/
         $sql = "SELECT
                     DISTINCT c.id, 
                     c.company_name, 
                     c.company_name_arabic, 
                     c.license_info, 
                     c.address, 
                     c.license_issue_date, 
                     c.license_expire_date ,
                     c.is_closed  ".$activityCodeQ."
                FROM 
                  companies c,
                  company_activity_code cac,
                  activity_codes ac,
                  category_activity_code mcac,
                  company_types ct 
                WHERE
                cac.company_id = c.id
                AND ac.id = cac.activity_id
                AND ac.id = mcac.activity_id
                AND ct.id = mcac.category_id ".$activityJoin.$subq.$limitq;



        return $this->runQuery($sql);
    }

    function getExpiredLicensesEstablishmentsCount($parameters=array())
    {

        $total_count = 0;
        $activityCodeQ = "";

        $activityJoin = "";
        $subq = "";

        if (isset($parameters["today"])  && $parameters["today"]!= "") {
            $subq .= " AND convert(datetime, convert(varchar(10), c.license_expire_date, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["today"]."', 102))";
        }

        if (isset($parameters["start_date"])  && $parameters["start_date"]!= "" && isset($parameters["end_date"])  && $parameters["end_date"]!= "") {
            $subq .= " AND ( convert(datetime, convert(varchar(10), c.license_expire_date, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102)) AND convert(datetime, convert(varchar(10), c.license_expire_date, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) ) ";
        }

        if (isset($parameters["license_no"])  && $parameters["license_no"]!= "") {
            $subq .= "  AND ( c.license_info like '%" . $parameters["license_no"] . "%' )";
        }
        if (isset($parameters["name"]) && $parameters["name"]!= "") {

            //$subq .=  ($subq!="") ? " AND  ( contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"'))": " ( contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"'))";
            $subq.= "  AND ( c.company_name like '%" . $parameters["name"] . "%'  OR c.company_name_arabic like '%".$parameters["name"]."%') " ;
        }

        if (isset($parameters["address"]) && $parameters["address"] != "") {
            $subq.= " AND c.address like N'%" . $parameters["address"] . "%'";
        }

        if (isset($parameters["activity_code"]) && $parameters["activity_code"] != "") {
            // $activityJoin = " left join company_activity_code cac on cac.company_id =  c.id ";

            $subq.= " AND cac.activity_id = ".$parameters["activity_code"]."";
        }

        if (isset($parameters["openStatus"])  && $parameters["openStatus"]==0) {
            $subq .= " AND c.is_closed = 0 ";
        }else  if (isset($parameters["openStatus"])  && $parameters["openStatus"]==1) {
            $subq .= " AND c.is_closed = 1 ";
        }

        if(isset($parameters["includeAC"]))
        {
            $activityCodeQ = ", (select STUFF (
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
            WHERE ac.id = cac.activity_id and cac.company_id= c.id FOR XML PATH ('')),
            1,
            1,
            ''
          ) ) as 'activity_codes'";
        }
        /* if ($subq != "") {
             $subq = " WHERE " . $subq . "";
         }*/
        $sql = "SELECT
             count( DISTINCT c.id) 'total_count' ".$activityCodeQ."
              FROM 
                 companies c,
                  company_activity_code cac,
                  activity_codes ac,
                  category_activity_code mcac,
                  company_types ct 
              WHERE
                cac.company_id = c.id
                AND ac.id = cac.activity_id
                AND ac.id = mcac.activity_id
                AND ct.id = mcac.category_id  ".$activityJoin.$subq;



        $data =  $this->runQuery($sql, true);

        if(is_array($data) && isset($data["total_count"]) && $data["total_count"] > 0)
        {
            $total_count =  $data["total_count"];
        }

        return $total_count;
    }

    function getDailyDnrdTasks($parameters=array())
    {


        $sql = "select 
                t.id, t.completed_date , t.dnrd_notes, t.dnrd_notes,  c.company_name , 
                c.company_name_arabic, c.license_info,
                dl.name [dnrd_reason], dl.name_arb [dnrd_reason_arabic]
                
                from [tasks] t
                left join companies c on c.id = t.company_id
                left join dnrd_list dl on dl.id =  t.dnrd_id
                where t.is_dnrd_task = 1 
                and t.task_status = 'completed'
                AND  ( convert(datetime, convert(varchar(10), t.completed_date, 102)) >= convert(datetime, convert(varchar(10), '".$parameters["start_date"]."', 102)) AND convert(datetime, convert(varchar(10), t.completed_date, 102)) <= convert(datetime, convert(varchar(10), '".$parameters["end_date"]."', 102)) )
                ";




        return  $this->runQuery( $sql );

    }


    function  getComplaintTaskByComplaintId($id)
    {
        $result  = array();
         $sql = "SELECT 
    
        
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
          ct.is_dst_category,
         ct.id AS 'category_id',
        
         a.id as 'area_id',
         a.area_name, 
         a.area_name_arabic ,
        fd.fullName [driverName],
		  fd.fullName_Arabic [driverName_Arb],
		  fd.id [driverId],
         ( select STUFF((SELECT  ',' + (hotel_classifications.classification)
            FROM hotel_classifications  
            WHERE hotel_classifications.establishmentID= c.id
            FOR XML PATH('')),1,1,'') ) AS 'classification',

         ( select STUFF((SELECT  ',' + (concat( convert(varchar, inspectors.id), ':',inspectors.first_name, ':',convert(varchar, inspectors.employee_id) ))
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

        from violation_history vh, results r where  vh.result_id = r.id AND vh.task_id =t.id
        for xml path(''), type
    ).value('.', 'nvarchar(max)'), 1, 1, '') + ']') END) AS 'violations',
    (CASE WHEN (t.task_status='completed' ) THEN (select count(results.id) from results , question_extra_option where results.task_id= t.id and results.extra_option_id =  question_extra_option.id and question_extra_option.value= N'تحذير' ) END) AS 'warnings' 
        FROM
          tasks t
        left JOIN
          companies c
        ON
          c.id = t.company_id
        
          left join areas a on a.id = c.area_id 
          
        inner JOIN
          questionnaire_list ql
        ON
          ql.id = t.list_id
       
        left JOIN
          company_types ct
        ON
          ct.id = ql.category_id
            left join freelance_driver_tasks fdt  on fdt.taskID =  t.id
            left join freelance_drivers fd on fd.id =  fdt.driverID
            where complaintId=".$id."";




            $data=  $this->runQuery($sql);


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

                        $value["inspectors"] = $this->getTaskInspector($value["id"]);
                        //violations


                        $result[] = $value;
                    }
                }


            return $result;








    }
    
    /*
     * 2025-08-12
     * 
     * Company Acitvity code by company id
     * */
    
    function getCompanyActivityCodeListById($companyId)
    {
        
        $sql = "select  company_id, activity_id, ac.activity_code, ac.activity_name, ac.activity_name_arabic from [company_activity_code] cac
                  left join activity_codes ac on ac.id =  cac.activity_id
                  where company_id =  ".$companyId."";
        
        return $this->runQuery($sql);
    }
    
    
    


}
?>