<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Reminder_model extends Sql_model
{

    function getExpiredLicensesEstablishmentsListing($parameters=array())
    {

        $limitq = "";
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

            $subq .=  " AND  ( contains  (company_name , '\"*".$parameters["name"]."*\"') or contains  (company_name_arabic , '\"*".$parameters["name"]."*\"'))";
            //$subq.= ($subq!="")?"  AND ( c.company_name like '%" . $parameters["name"] . "%'  OR c.company_name_arabic like '%".$parameters["name"]."%') " :"  ( c.company_name like '%" . $parameters["name"] . "%'  OR c.company_name_arabic like '%".$parameters["name"]."%') ";
        }

        if (isset($parameters["address"]) && $parameters["address"] != "") {
            $subq.= " AND c.address like N'%" . $parameters["address"] . "%'";
        }

        if (isset($parameters["activity_code"]) && $parameters["activity_code"] != "") {
          //  $activityJoin = " left join company_activity_code cac on cac.company_id =  c.id ";

            $subq.= " AND cac.activity_id = ".$parameters["activity_code"]."";
        }

        if (isset($parameters["include_ac"]) && $parameters["include_ac"] != "") {
            $subq.= " AND ac.id  IN ( 1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17 ) ";
        }




        if (isset($parameters["openStatus"])  && $parameters["openStatus"]==0) {

            $subq .=" AND c.is_closed = 0 ";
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
        /*if ($subq != "") {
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
                  c.is_closed , 
                  c.email_address, 
                  c.pro_email ".$activityCodeQ."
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

              ".$subq.$limitq;




        return $this->runQuery($sql);
    }

}