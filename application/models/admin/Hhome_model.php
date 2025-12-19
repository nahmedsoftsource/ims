<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Hhome_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }


    function getClassificationAndUnitRequests($parameters = array())
    {
        $result = array();
        $subq = "";
        $limitq = "";

        if( isset($parameters["start"]) && isset($parameters["limit"]))
        {
            $limitq = " offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";
        }

        if( isset($parameters["record"])  && $parameters["record"] != "")
        {
            $subq.= ($subq)?" AND hh_c.record like '%".$parameters["record"]."%'":" hh_c.record like '%".$parameters["record"]."%'";
        }

        if( isset($parameters["status"])  && $parameters["status"] != "")
        {
            $subq.= ($subq)?" AND hh_c.status = '".$parameters["status"]."'":" hh_c.status = '".$parameters["status"]."'";
        }

        if( isset($parameters["from_date"])  && $parameters["from_date"] != "")
        {
            $subq.= ($subq)?" AND convert(datetime, convert(varchar(10),  hh_c.request_datetime, 102)) >=  convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) ":" convert(datetime, convert(varchar(10),  hh_c.request_datetime, 102)) >=  convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) ";
        }

        if( isset($parameters["to_date"])  && $parameters["to_date"] != "")
        {
            $subq.= ($subq)?" AND convert(datetime, convert(varchar(10),  hh_c.request_datetime, 102)) <=  convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102)) ":" convert(datetime, convert(varchar(10),  hh_c.request_datetime, 102)) <=  convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) ";
        }

        
        
        if( isset($parameters["id"])  && $parameters["id"] != "" && is_numeric($parameters["id"]) && $parameters["id"] > 0)
        {
            $subq.= ($subq)?" AND hh_c.id  =  ".$parameters["id"]."":" hh_c.id  =  ".$parameters["id"]."";
        }
        
        
        if($subq!="")
        {
            $subq = " WHERE ".$subq;
        }

           $sql = " select hh_c.id , hh_c.record , hh_c.request_datetime,hh_c.status, hh_c.inspector_status as 'inspection_result',
                (select top 1 hh_unit_operator.record from hh_unit_operator where hh_unit_operator.hh_cls_id =hh_c.id and  hh_unit_operator.name = 'Unit' )  [unit],
                (select top 1 hh_unit_operator.record from hh_unit_operator where hh_unit_operator.hh_cls_id =hh_c.id and  hh_unit_operator.name = 'Operator' )  [operator],
                (select  top 1  hfv.fieldvalue from hh_unit_operator uo , hh_cls_customfields hf, hh_cls_customfieldvalues hfv
                where  hf.unit_id  = uo.id  
                AND hfv.field_id =  hf.id
                and uo.hh_cls_id =  hh_c.id
                and uo.name = 'Operator' and hfv.fieldname =  'Initial Approval Number'
                ) [LicenseNumber],
                (select  top 1  hfv.fieldvalue from hh_unit_operator uo , hh_cls_customfields hf, hh_cls_customfieldvalues hfv
                where  hf.unit_id  = uo.id  
                AND hfv.field_id =  hf.id
                and uo.hh_cls_id =  hh_c.id
                and uo.name = 'Operator' and hfv.fieldname =  'Company Name'
                ) [CompanyName],
                (select  top 1 id from tasks where tasks.record_type = 'classification_unit' and tasks.record_id = hh_c.id ) [taskid],
                (select top 1 tasks.task_status from tasks where tasks.record_type = 'classification_unit' 
                and tasks.record_id = hh_c.id  order by tasks.record_id desc  ) [hhTaskStatus]
                  

                from hh_classification hh_c  ".$subq." ORDER  BY hh_c.id DESC  ".$limitq."";
      
        
       
       

     $data =   $this->runQuery($sql);
     
        
        if(is_array($data) && count($data) > 0)
        {
            
            foreach($data as $value){
                
                
                if(isset($value["taskid"]) && $value["taskid"] != "" && $value["taskid"] > 0 && $value["inspection_result"] == "")
                {
                         $value["inspection_result"] = "Approved";
                         $violationCount = $this->getInspectionStatus($value["taskid"]);
                        if($violationCount > 0)
                        {
                            $value["inspection_result"] = "Rejected";
                        }
                }
                
                $result[] =  $value;
            }
        }
        
        return $result; 
    }

    
    function getInspectionStatus($taskID)
    {
        $count = 0;
        $sql ="select count(qeo.value)  as 'count' from [results] r , question_extra_option qeo
                where r.extra_option_id = qeo.id
                and r.task_id =  ".$taskID." and  ( qeo.value =  'Unmet'  OR   qeo.value =  N'مخالف')";
        
        $data =   $this->runQuery($sql, true);
        if(isset($data["count"]) && $data["count"] > 0)
        {
            $count =  $data["count"];
        }
        
        return $count;
        
        //return  $this->countRecord("violation_history", "id", " WHERE task_id=".$taskID."");
    }
    
    function getClassificationAndUnitRequestsCount($parameters = array())
    {
        $subq = "";
        $record = 0;



        if( isset($parameters["record"])  && $parameters["record"] != "")
        {
            $subq.= ($subq)?" AND hh_c.record like '%".$parameters["record"]."%'":" hh_c.record like '%".$parameters["record"]."%'";
        }
        
        if( isset($parameters["id"])  && $parameters["id"] != "" && is_numeric($parameters["id"]) && $parameters["id"] > 0)
        {
            $subq.= ($subq)?" AND hh_c.id  =  ".$parameters["id"]."":" hh_c.id  =  ".$parameters["id"]."";
        }
        

        if( isset($parameters["status"])  && $parameters["status"] != "")
        {
            $subq.= ($subq)?" AND hh_c.status = '".$parameters["status"]."'":" hh_c.status = '".$parameters["status"]."'";
        }

        if( isset($parameters["from_date"])  && $parameters["from_date"] != "")
        {
            $subq.= ($subq)?" AND convert(datetime, convert(varchar(10),  hh_c.request_datetime, 102)) >=  convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) ":" convert(datetime, convert(varchar(10),  hh_c.request_datetime, 102)) >=  convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) ";
        }

        if( isset($parameters["to_date"])  && $parameters["to_date"] != "")
        {
            $subq.= ($subq)?" AND convert(datetime, convert(varchar(10),  hh_c.request_datetime, 102)) <=  convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102)) ":" convert(datetime, convert(varchar(10),  hh_c.request_datetime, 102)) <=  convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) ";
        }

        if($subq!="")
        {
            $subq = " WHERE ".$subq;
        }

         $sql = " select count(hh_c.id) as record from hh_classification hh_c ".$subq;


        $data =  $this->runQuery($sql, true);

        if(isset($data["record"]) && $data["record"]!= "" && $data["record"] > 0)
        {
            $record =  $data["record"];
        }

        return $record;
    }

    function getHHClassificationAndUnitDetails($id)
    {
        $data = array();
        $sql = "select * from hh_classification where Id = ".$id."";
        $data =  $this->runQuery($sql, true);
        if(isset($data["id"]) &&  $data["id"]!= "")
        {
            $mediaQuery = "select
            tm.id, tm.media_path
            from [hh_operator_media] hh_m , tourism_media tm
            where hh_m.media_id  =  tm.id
            and hh_m.is_deleted =  0
			and hh_m.record_id =  ".$id." and hh_m.record_type =  'classification_unit'";
            $data["media"] = $this->runQuery($mediaQuery);
            
            $data["unit"] =  $this->getHHClassificationUnitAndOperator($data["id"], "Unit");
            $data["operator"] =  $this->getHHClassificationUnitAndOperator($data["id"], "Operator");
        }

        return $data;
    }


    function getHHClassificationUnitAndOperator($id, $type)
    {
        $data = array();
        $sql = "select * from hh_unit_operator where [hh_cls_id] =  ".$id." AND [name]= '".$type."'";
        $data =  $this->runQuery($sql, true);
        if(isset($data["id"]) &&  $data["id"]!= "")
        {
            $data["fields"] =  $this->getHHClassificationUnitAndOperatorFields($data["id"]);
        }
        return $data;
    }

    function getHHClassificationUnitAndOperatorFields($id)
    {
        $result  = array();
        $sql = "select * from hh_cls_customfields where unit_id = ".$id."";
        $data =  $this->runQuery($sql);
        if(isset($data) &&  is_array($data) && count($data) > 0)
        {
            foreach($data as $k=>$value){
                $value["field_values"]= $this->getHHClassificationUnitAndOperatorFieldsValues($value["id"]);
                $result[] =  $value;
            }
        }

        return $result;
    }

    function getHHClassificationUnitAndOperatorFieldsValues($id)
    {
        $sql = "select * from hh_cls_customfieldvalues  where  field_id = ".$id."";
        return   $this->runQuery($sql);
    }


    function getHhOperatorRegistration($parameters = array())
    {
        $result = array();
        $subq = "";
        $limitq = "";

        if( isset($parameters["start"]) && isset($parameters["limit"]))
        {
            $limitq = " offset ".$parameters["start"]." rows fetch next ".$parameters["limit"] ." rows only";
        }

        if( isset($parameters["record"])  && $parameters["record"] != "")
        {
            $subq.= ($subq)?" AND hor.record like '%".$parameters["record"]."%'":" hor.record like '%".$parameters["record"]."%'";
        }

        if( isset($parameters["status"])  && $parameters["status"] != "")
        {
            $subq.= ($subq)?" AND hor.status = '".$parameters["status"]."'":"  hor.status = '".$parameters["status"]."'";
        }

        if( isset($parameters["from_date"])  && $parameters["from_date"] != "")
        {
            $subq.= ($subq)?" AND convert(datetime, convert(varchar(10),  hor.request_datetime, 102)) >=  convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) ":" convert(datetime, convert(varchar(10),  hor.request_datetime, 102)) >=  convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) ";
        }

        if( isset($parameters["to_date"])  && $parameters["to_date"] != "")
        {
            $subq.= ($subq)?" AND convert(datetime, convert(varchar(10),  hor.request_datetime, 102)) <=  convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102)) ":" convert(datetime, convert(varchar(10),  hor.request_datetime, 102)) <=  convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) ";
        }

        if( isset($parameters["id"])  && $parameters["id"] != "" && is_numeric($parameters["id"]) && $parameters["id"] > 0)
        {
            $subq.= ($subq)?" AND hor.id = ".$parameters["id"]."":"  hor.id = ".$parameters["id"]."";
        }
        
        if($subq!="")
        {
            $subq = " WHERE ".$subq;
        }

         $sql = "select hor.id, hor.record, hor.request_datetime, hor.status , hor.inspector_status as 'inspection_result',
(select  top 1 hhofv.fieldvalue from  hh_operator_customfields hhof , hh_operator_customfieldvalues  hhofv 
where hhof.id =hhofv.field_id and  hhof.unit_id = hor.id   and hhofv.fieldname = 'Initial Approval Number')  as [LicenseNumber],

(select  top 1 hhofv.fieldvalue from  hh_operator_customfields hhof , hh_operator_customfieldvalues  hhofv 
where hhof.id =hhofv.field_id and  hhof.unit_id = hor.id   and hhofv.fieldname = 'Company Name')  as [CompanyName],
(select  top 1 id from tasks where tasks.record_type = 'operator_registration' and tasks.record_id = hor.id ) [taskid],
(select top 1 tasks.task_status from tasks where tasks.record_type = 'operator_registration' 
and tasks.record_id = hor.id ) [opertTaskStatus] 

from hh_operator_registration hor ".$subq." ORDER  BY hor.id DESC  ".$limitq."";
     

      //  return $this->runQuery($sql);
        
        $data  =   $this->runQuery($sql);
        
        if(is_array($data) && count($data) > 0)
        {
            
            foreach($data as $value){
                
               
                if(isset($value["taskid"]) && $value["taskid"] != "" && $value["taskid"] > 0 && $value["inspection_result"] == "")
                {
                    $value["inspection_result"] = "Approved";
                    
                    $violationCount = $this->getInspectionStatus($value["taskid"]);
                    if($violationCount > 0)
                    {
                        $value["inspection_result"] = "Rejected";
                    }
                    
                }
                $result[] =  $value;
            }
        }
        
        return $result;
        
    }


    function getHhOperatorRegistrationCount($parameters = array())
    {
        $subq = "";
        $record = 0;

        if( isset($parameters["record"])  && $parameters["record"] != "")
        {
            $subq.= ($subq)?" AND hor.record like '%".$parameters["record"]."%'":" hor.record like '%".$parameters["record"]."%'";
        }

        if( isset($parameters["status"])  && $parameters["status"] != "")
        {
            $subq.= ($subq)?" AND hor.status = '".$parameters["status"]."'":"  hor.status = '".$parameters["status"]."'";
        }


        if( isset($parameters["from_date"])  && $parameters["from_date"] != "")
        {
            $subq.= ($subq)?" AND convert(datetime, convert(varchar(10),  hor.request_datetime, 102)) >=  convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) ":" convert(datetime, convert(varchar(10),  hor.request_datetime, 102)) >=  convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) ";
        }

        if( isset($parameters["to_date"])  && $parameters["to_date"] != "")
        {
            $subq.= ($subq)?" AND convert(datetime, convert(varchar(10),  hor.request_datetime, 102)) <=  convert(datetime, convert(varchar(10), '".$parameters["to_date"]."', 102)) ":" convert(datetime, convert(varchar(10),  hor.request_datetime, 102)) <=  convert(datetime, convert(varchar(10), '".$parameters["from_date"]."', 102)) ";
        }

        
        if( isset($parameters["id"])  && $parameters["id"] != "" && is_numeric($parameters["id"]) && $parameters["id"] > 0)
        {
            $subq.= ($subq)?" AND hor.id = ".$parameters["id"]."":"  hor.id = ".$parameters["id"]."";
        }
        
        
        if($subq!="")
        {
            $subq = " WHERE ".$subq;
        }

        $sql = " select count(hor.id) as record from hh_operator_registration hor ".$subq;


        $data =  $this->runQuery($sql, true);

        if(isset($data["record"]) && $data["record"]!= "" && $data["record"] > 0)
        {
            $record =  $data["record"];
        }

        return $record;
    }


    function getOperatorRegistrationDetails($id)
    {
        $data = array();
        $sql = "select * from hh_operator_registration  where Id = ".$id."";
        $data =  $this->runQuery($sql, true);
        if(isset($data["id"]) &&  $data["id"]!= "")
        {
            $mediaQuery = "select
            tm.id, tm.media_path
            from [hh_operator_media] hh_m , tourism_media tm
            where hh_m.media_id  =  tm.id
            and hh_m.is_deleted =  0
			and hh_m.record_id =  ".$id." and hh_m.record_type =  'operator_registration'";
            $data["media"] = $this->runQuery($mediaQuery);
            $data["fields"] =  $this->getOperatorRegistrationFields($data["id"]);
            $data["contacts"] =  $this->getOperatorRegistrationContacts($data["id"]);
        }

        return $data;
    }

    function getOperatorRegistrationFields($id)
    {
        $result  = array();
        $sql = "select * from hh_operator_customfields where unit_id =  ".$id."";
        $data =  $this->runQuery($sql);
        if(isset($data) &&  is_array($data) && count($data) > 0)
        {
            foreach($data as $k=>$value){
                $value["field_values"]= $this->getOperatorRegistrationFieldsValues($value["id"]);
                $result[] =  $value;
            }
        }

        return $result;
    }

    function getOperatorRegistrationFieldsValues($id)
    {
        $sql = "select * from hh_operator_customfieldvalues where field_id = ".$id."";
        return   $this->runQuery($sql);
    }

    function getOperatorRegistrationContacts($id)
    {
        $sql = "select * from  hh_operator_contacts where unit_id= ".$id."";
        return   $this->runQuery($sql);
    }

    function getEstablishmentDetailsByClassificationInspection($id)
    {
         $sql = "select  c.id, c.company_name, c.company_name_arabic, c.license_info
from companies c where c.license_info in  (
select  hfv.fieldvalue from hh_classification hhc
left join hh_unit_operator uo on uo.hh_cls_id = hhc.id
left join hh_cls_customfields hf on hf.unit_id  = uo.id   
left join hh_cls_customfieldvalues hfv  on hfv.field_id =  hf.id
where uo.name = 'Operator' and hfv.fieldname =  'Initial Approval Number' and hhc.id = ".$id." )";


        return   $this->runQuery($sql, true);

    }

    function getEstablishmentDetailsByOperatorRegistrationNUmber($id)
    {
        $sql = "select  c.id, c.company_name, c.company_name_arabic, c.license_info
                from companies c where c.license_info in  (
                select  ocf.fieldvalue from hh_operator_registration hor
                left join hh_operator_customfields cf on cf.unit_id =  hor.id
                left join hh_operator_customfieldvalues ocf on ocf.field_id =  cf.id
                         
                where ocf.fieldname =  'Initial Approval Number'
                and hor.id = ".$id."
                )";


        return   $this->runQuery($sql, true);

    }







}
