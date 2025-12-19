<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Request_to_atten_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }

    function getRequestToAttendRecords($parameters = array())
    {
        $limitq="";
        $subq="";
        if(isset($parameters["limit"]) && isset($parameters["start"]))
        {
            $limitq = " offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";
        }

        if(isset($parameters["company_id"]) && is_numeric($parameters["company_id"]))
        {
            $subq.= ($subq!="")?" AND rta.companyID = ".$parameters["company_id"]."":"  rta.companyID = ".$parameters["company_id"]."";
        }
        if(isset($parameters["dept_id"]) && is_numeric($parameters["dept_id"]))
        {
            $subq.= ($subq!="")?" AND rta.dept_id = ".$parameters["dept_id"]."":"  rta.dept_id = ".$parameters["dept_id"]."";
        }
        if(isset($parameters["created_by"]) && $parameters["created_by"]!="")
        {
            $subq.= ($subq!="")?" AND rta.created_by = '".$parameters["created_by"]."'":"  rta.created_by = '".$parameters["created_by"]."'";
        }
        if(isset($parameters["created_date"]) && $parameters["created_date"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), rta.entry_datetime, 102))= convert(datetime, convert(varchar(10), '".$parameters["created_date"]."', 102))":"   convert(datetime, convert(varchar(10), rta.entry_datetime, 102))= convert(datetime, convert(varchar(10), '".$parameters["created_date"]."', 102))";
        }
        if(isset($parameters["date_to_attend"]) && $parameters["date_to_attend"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), rta.date_to_attend, 102))= convert(datetime, convert(varchar(10), '".$parameters["date_to_attend"]."', 102))":"   convert(datetime, convert(varchar(10), rta.date_to_attend, 102))= convert(datetime, convert(varchar(10), '".$parameters["date_to_attend"]."', 102))";
        }


        if($subq!="")
        {
            $subq= " WHERE ".$subq."";
        }

        $sql = "select rta.*, c.company_name , c.company_name_arabic, c.license_info, cd.department_name, cd.department_name_arabic,
                COALESCE(
                CASE WHEN (rta.created_by='Admin' OR rta.created_by='Customer Service Team') THEN (select top 1 admin.admin_name  from  admin where admin.admin_id= rta.creater_id ) ELSE NULL END,
                CASE WHEN rta.created_by='HOS' THEN (select top 1 inspection_hos.full_name  from  inspection_hos where inspection_hos.id= rta.creater_id ) ELSE NULL END
                ) 'creater'
                
                from establishments_request_to_atten rta
                left join companies c on c.id= rta.companyID 
                left join contact_departments cd on cd.id = rta.dept_id ".$subq." order by rta.id desc".$limitq."";

        return $this->runQuery($sql);

    }

    function getRequestToAttendRecordsCount($parameters = array())
    {
        $subq= "";
        $records = 0;

        if(isset($parameters["company_id"]) && is_numeric($parameters["company_id"]))
        {
            $subq.= ($subq!="")?" AND rta.companyID = ".$parameters["company_id"]."":"  rta.companyID = ".$parameters["company_id"]."";
        }
        if(isset($parameters["dept_id"]) && is_numeric($parameters["dept_id"]))
        {
            $subq.= ($subq!="")?" AND rta.dept_id = ".$parameters["dept_id"]."":"  rta.dept_id = ".$parameters["dept_id"]."";
        }
        if(isset($parameters["created_by"]) && $parameters["created_by"]!="")
        {
            $subq.= ($subq!="")?" AND rta.created_by = '".$parameters["created_by"]."'":"  rta.created_by = '".$parameters["created_by"]."'";
        }
        if(isset($parameters["created_date"]) && $parameters["created_date"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), rta.entry_datetime, 102))= convert(datetime, convert(varchar(10), '".$parameters["created_date"]."', 102))":"   convert(datetime, convert(varchar(10), rta.entry_datetime, 102))= convert(datetime, convert(varchar(10), '".$parameters["created_date"]."', 102))";
        }
        if(isset($parameters["date_to_attend"]) && $parameters["date_to_attend"]!="")
        {
            $subq.= ($subq!="")?" AND  convert(datetime, convert(varchar(10), rta.date_to_attend, 102))= convert(datetime, convert(varchar(10), '".$parameters["date_to_attend"]."', 102))":"   convert(datetime, convert(varchar(10), rta.date_to_attend, 102))= convert(datetime, convert(varchar(10), '".$parameters["date_to_attend"]."', 102))";
        }

        if($subq!="")
        {
            $subq= " WHERE ".$subq."";
        }

         $sql = "select  count(rta.id) 'record' 
                from establishments_request_to_atten rta
                left join companies c on c.id= rta.companyID 
                left join contact_departments cd on cd.id = rta.dept_id ".$subq."";

        $data =  $this->runQuery($sql, true);
        if(isset($data["record"]) && $data["record"] >0)
        {
            $records= $data["record"];
        }
        return $records;
    }

    function getRequestToAttendDetails($id)
    {
        $sql = "  select 
          erta.id, erta.date_to_attend, erta.notes, erta.additional_emails, erta.created_by, erta.escalated, erta.actioned, CONVERT(varchar, erta.entry_datetime, 100) 'entry_datetime',
          ct.department_name , ct.department_name_arabic, c.company_name , c.company_name_arabic,
           COALESCE(
          CASE WHEN (erta.created_by='Admin' OR erta.created_by='Customer Service Team') THEN (select top 1 admin.admin_name  from  admin where admin.admin_id= erta.creater_id ) ELSE NULL END,
           CASE WHEN erta.created_by='HOS' THEN (select top 1 inspection_hos.full_name  from  inspection_hos where inspection_hos.id= erta.creater_id ) ELSE NULL END
           ) 'Creater'
          from establishments_request_to_atten erta
          left join contact_departments ct on ct.id = erta.dept_id
          left join companies c on c.id = erta.CompanyID
          where erta.id = ".$id."";

        return $this->runQuery($sql, true);
    }

    function getEscalateRequestToAttendNotes($id)
    {
        $sql = "select 
            eq.id , eq.admin_type, eq.notes,CONVERT(varchar, eq.entry_datetime, 100) 'entry_datetime'  ,
            COALESCE(
                CASE WHEN (eq.admin_type='Admin' OR eq.admin_type='Customer Service Team') THEN (select top 1 admin.admin_name  from  admin where admin.admin_id= eq.admin_id ) ELSE NULL END,
                CASE WHEN eq.admin_type='HOS' THEN (select top 1 inspection_hos.full_name  from  inspection_hos where inspection_hos.id= eq.admin_id) ELSE NULL END
            ) 'creater'
            from escalate_requests eq 
            where eq.request_id =".$id."";
        return $this->runQuery($sql);
    }

}
?>