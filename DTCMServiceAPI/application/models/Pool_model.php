<?php
class Pool_model extends Sql_model
{
	function __construct()
	{
		parent::__construct();
	}	
	
	


    function searchPoolTasks($parameters= array())
    {

        $result = array();
        $queryParm = "";
        $activityCodeQ= "";
        $licenseClause = "";
        $queryClause = "";
        $today = date("Y-m-d", time());

        if (isset($parameters["activity_id"]) && $parameters["activity_id"] != "" &&  $parameters["activity_id"]  > 0)
        {
            $queryParm .= " AND ac.id = ".$parameters["activity_id"]."";
            $activityCodeQ = " LEFT JOIN company_activity_code cac ON cac.company_id =  c.id
                               LEFT JOIN activity_codes ac ON ac.id = cac.activity_id";
        }

        if  (isset($parameters["seLat"]) && $parameters["seLat"]!="" && isset($parameters["swLat"]) && $parameters["swLat"]!="" && isset($parameters["swLong"]) && $parameters["swLong"]!="" && isset($parameters["seLong"])  && $parameters["seLong"]!="" )
        {
            $queryParm .= " AND (c.latitude  >= ".$parameters['seLat']." AND c.latitude <= ".$parameters['swLat'].") AND (c.longitude  >= ".$parameters['swLong']." AND c.longitude <= ".$parameters['seLong'].")";
        }

        if  (isset($parameters["license_no"])  &&  $parameters["license_no"]!=""  )
        {
            $licenseClause = $this->getLicenseIDsByNo($parameters["license_no"]);
            if($licenseClause!=""){
                $queryParm .= " AND ".$licenseClause."";
            }



        }

        if  (isset($parameters["query"])  &&  $parameters["query"]!=""  )
        {
            $queryParm .= " AND  (c.license_info  like '%".$parameters["query"]."%'  OR  (c.company_name like '%".$parameters["query"]."%' or c.company_name_arabic like '%".$parameters["query"]."%'))";

           /*$queryClause =   $this->getLicenseIDorCompanyID($parameters["query"]);
            if($queryClause!="")
            {
                $queryParm.= " AND ".$queryClause."";
            }*/
        }

        if  (isset($parameters["company_name"])  &&  $parameters["company_name"]!=""  )
        {
            $nameQ  = "   (c.company_name like '".$parameters["company_name"]."%' or c.company_name_arabic like '".$parameters["company_name"]."%')";
            $nameClasue = $this->getCompanyIDByQuery($nameQ);
            if($nameClasue!="")
            {
                $queryParm.=" AND ".$nameClasue;
            }
        }

        if  (isset($parameters["company_address"])  &&  $parameters["company_address"]!=""  )
        {
            $queryParm  .= "   AND  c.address like '%".$parameters["company_address"]."%'";
            /*$addressClasue = $this->getCompanyIDByQuery($addQ);
            if($addressClasue!="")
            {
                $queryParm .=" AND ".$addressClasue;
            }*/
        }

        if  (isset($parameters["priority"])  &&  $parameters["priority"]!="" && $parameters["priority"] > 0  )
        {
            $queryParm .= " AND t.priority = ".$parameters["priority"]."";
        }


        if(isset($parameters["group_id"]) && $parameters["group_id"]!=""){

            $queryParm .= " AND t.group_id = ".$parameters["group_id"]."";
        }
        
        if(isset($parameters["type"]) && $parameters["type"]!="")
        {
            
            if($parameters["type"] == "complaint_pool")
            {
                $queryParm .= " AND t.complaintId > 0 " ;
                
            }else if($parameters["type"] == "subvenue_pool")
            {
                $queryParm .= " AND t.subvenu_verification_id  > 0  "  ;
                
            }else if($parameters["type"] == "classification_pool")
            {
                $queryParm .=  " AND t.record_type  = 'classification_unit' ";
                
            }else if($parameters["type"] == "operator_registration"){
                $queryParm .=  " AND t.record_type  = 'operator_registration' " ;  
            }  
            
        }
        

        if(isset($parameters["show_expired_licenses"]) && $parameters["show_expired_licenses"]=="yes"){

            $queryParm .= " AND convert(datetime, convert(varchar(10), c.license_expire_date, 102)) <= convert(datetime, convert(varchar(10), '".$today."', 102))";

        }





           $sql = " SELECT
                 t.id AS 'task_id',
                 ql.list_title,
                 ql.id AS 'list_id',
                 t.task_name,
                 t.task_notes,
                 CONVERT(VARCHAR(19),t.due_date) as 'due_date',
                 CONVERT(VARCHAR(19),t.start_date_time) as 'start_date_time',
                 t.priority,
                 t.company_id,
                 t.task_status,
                 t.subvenu_verification_id,
                 t.record_id,
                 t.record_type,
                t.hh_is_reviewed,
                t.complaintId,

                 it.ins_type_name,
                 it.ins_type_name_arb,
                 c.company_name,
                 c.company_name_arabic,
                 c.latitude,
                 c.longitude,
                 c.license_info

                 FROM
                 tasks t
                LEFT JOIN questionnaire_list ql ON  ql.id = t.list_id
                LEFT JOIN inspection_types it ON it.id = t.inspection_type_id
                LEFT JOIN companies c ON c.id = t.company_id ".$activityCodeQ."
                LEFT OUTER JOIN task_inspectors  ti ON t.id = ti.taskID

                WHERE
                ti.taskID IS NULL
                AND t.task_status = 'notstarted'
                AND t.is_pool_task = 1
                  ".$queryParm." order by t.id  offset ".$parameters["start"]."  rows fetch next ".$parameters["limit"]." rows only ";


           $data  =  $this->runQuery($sql);
           
           if(is_array($data) && count($data)>0)
           {
               foreach($data as $task)
               {
                   
                   $individualData = array();
                   
                   if($task["company_id"]=="" || $task["company_id"]==null )
                   {
                       $fdtQuery = " select fd.id,fd.fullName, fd.fullName_Arabic, fd.drivingLicenseNo,
                              fd.emiratesID, fd.passportNumber, fd.tourismCode,fd.countryCode ,  fd.email, fd.contactNumber
                              from freelance_driver_tasks fdt
                              left join freelance_drivers fd on fd.id =  fdt.driverID
                              where fdt.taskID =  ".$task["task_id"]." ";
                       
                       $individualData =   $this->runQuery($fdtQuery, true);
                       
                   }
                   
                   $task["individual"] =$individualData;
                   
                   if(isset($task['subvenu_verification_id']) && $task['subvenu_verification_id']!="" && $task['subvenu_verification_id'] > 0)
                   {
                       $task["list_id"] = 0;
                       $task["list_title"] = "Subvenue Verification";
                       $task['subVenueVerification'] = $this->getSubVenueVerificationDetails($task['subvenu_verification_id']);
                       
                       if(strtolower($task["hh_is_reviewed"]) == "yes")
                       {
                           $task['subVenueVerificationResult'] = $this->getSubVenueVerificationResult($task["task_id"]);
                           
                           //$task['subVenueVerificationTaskResult'] = $this->getSubvenueTaskData($task['task_id']);
                       }
                   }
                   
                   if(isset($task['record_id']) && $task['record_id']!="" && $task['record_id'] > 0 && ($task["list_id"] == "" || $task["list_id"] == 0))
                   {
                       if(isset($task['record_type']) &&  $task['record_type'] == "classification_unit")
                       {
                           $task["list_id"] = 0;
                           $task["list_title"] = "Unit Classification";
                       }else {
                           $task["list_id"] = 0;
                           $task["list_title"] = "Operator Registration";
                       }
                       
                   }
                   
                   
                   if(isset($task['record_id']) && $task['record_id']!="" && $task['record_id'] > 0 )
                   {
                       if(isset($task['record_type']) &&  $task['record_type'] == "classification_unit")
                       {
                           if(strtolower($task["hh_is_reviewed"]) == "yes")
                           {
                               $task["classification_unit_result"] = $this->getHhClassificationResult($task["record_id"], $task['record_type']);
                           }
                       }
                       else
                       {
                           if(strtolower($task["hh_is_reviewed"]) == "yes")
                           {
                               $task["operator_registration_result"] = $this->getHhOperatorResult($task["record_id"], $task['record_type']);
                               
                           }
                       }
                   }
                   
                   
                   //hh classification units data
                   $hhUnitData = array();
                   
                   if(isset($task["record_id"]) && $task["record_id"]!= "" && isset($task["record_type"]) && $task["record_type"]!= "")
                   {
                       
                       if($task["record_type"] == "classification_unit")
                       {
                           $hhUnitDataQuery = "select id,  record, request_datetime, [status] from hh_classification where Id = ".$task["record_id"]."";
                           $hhUnitData   =  $this->runQuery($hhUnitDataQuery, true);
                           
                           if(isset($hhUnitData["id"]) &&  $hhUnitData["id"]!= "")
                           {
                               $hhUnitData["unit"] =  $this->getHHClassificationUnitAndOperator($hhUnitData["id"], "Unit");
                               $hhUnitData["operator"] =  $this->getHHClassificationUnitAndOperator($hhUnitData["id"], "Operator");
                           }
                       }else{
                           
                           $hhUnitDataQuery = "select * from hh_operator_registration  where Id = ".$task["record_id"]."";
                           $hhUnitData =  $this->runQuery($hhUnitDataQuery, true);
                           if(isset($hhUnitData["id"]) &&  $hhUnitData["id"]!= "")
                           {
                               $hhUnitData["fields"] =  $this->getOperatorRegistrationFields($hhUnitData["id"]);
                               $hhUnitData["contacts"] =  $this->getOperatorRegistrationContacts($hhUnitData["id"]);
                           }
                           
                       }
                   }
                   $task["hh_unit_operator"] =  $hhUnitData;
                   
                   
                   
                   if(isset($task["complaintId"]) && $task["complaintId"]!= "" && $task["complaintId"] > 0)
                   {
                       $task["complaintData"] = $this->getComplaintDetailsById($task["complaintId"]);
                   }
                   
                   
                   
                   $result[] =  $task;
               }
           }

            //$result =   $this->runQuery($sql);


        return $result;
    }

    function getComplaintDetailsById($complaintId="")
    {
        if(isset($complaintId) && $complaintId!="" && is_numeric($complaintId))
        {
            $sql = "select icompt.id, icompt.company_id, icompt.referenceType,
                icompt.complaintTypeId, icompt.creator_id, icompt.note,
                icompt.[priority], icompt.[status], icompt.hosNote, icompt.[result],
                icompt.referenceTaskId, icompt.modifiedOn,
                icompt.created_by, FORMAT (icompt.createdOn, 'yyyy-MM-dd hh:mm:ss tt') as  [createdOn]  ,
                c.company_name, c.company_name_arabic, c.license_info,
                fd.fullName [indName],  fd.fullName_Arabic [indName_Arb],
                fd.contactNumber [indContact_Number], fd.emiratesID [indEmirateId],
                fd.passportNumber [indPassportNo], fd.drivingLicenseNo [indDrivingLicense],
                fd.tourismCode [indTcode],
                fd.countryCode,
                ct.name [complaintTypeName], ct.name_arabic [complaintTypeName_Arabic],
                 COALESCE(
                CASE WHEN (icompt.created_by='bsadmin' OR icompt.created_by='cst') THEN (select top 1 admin.admin_name  from  admin where admin.admin_id= icompt.creator_id ) ELSE NULL END,
                CASE WHEN icompt.created_by='hos' THEN (select top 1 inspection_hos.full_name  from  inspection_hos where inspection_hos.id= icompt.creator_id ) ELSE NULL END
                ) 'creater',
                cs.sectionName,
				hos.full_name 'hosName',
				icompt.hos_id,
				icompt.departmentId,
				icompt.attachment
                
                from [individual_complaints] icompt
                left join companies c on c.id = icompt.company_id
                left join [freelance_drivers] fd on fd.id =  icompt.individual_id
                left join complaint_types ct on ct.id =  icompt.complaintTypeId
                left join inspection_hos hos on hos.id = icompt.hos_id
				left join complaint_sections cs on cs.id =  icompt.departmentId
                where icompt.id =".$complaintId." ";
            return $this->runQuery($sql, true);
            
        }else
        {
            return false;
        }
        
    }
    
    
    
    // hh classification  units  details
    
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
    
    
    function getHhOperatorResult($record_id , $record_type)
    {
        $sql = "select id, record , request_datetime, [status], inspector_status, inspector_note from hh_operator_registration  where  id = ".$record_id."";
        
        $data = $this->runQuery($sql, true);
        
        if(isset($data["id"]) && $data["id"] > 0)
        {
            $mediaQuery = "select
            tm.id, tm.media_path
            from [hh_operator_media] hh_m , tourism_media tm
            where hh_m.media_id  =  tm.id
             and hh_m.is_deleted =  0
			and hh_m.record_id =  ".$record_id." and hh_m.record_type =  '".$record_type."'";
            $data["media"] =  $this->runQuery($mediaQuery);
            
            if(isset($data["media"][0]["media_path"] ) && $data["media"][0]["media_path"]!= "")
            {
                $data["media_path"] = $data["media"][0]["media_path"];
                $data["media_id"] = $data["media"][0]["id"];
            }
            
            
        }
        return $data;
    }
    
    
    
    function getHhClassificationResult($record_id , $record_type)
    {
        $sql = "select id, record , request_datetime, [status], inspector_status, inspector_note from hh_classification where  id = ".$record_id."";
        
        $data = $this->runQuery($sql, true);
        
        if(isset($data["id"]) && $data["id"] > 0)
        {
            $mediaQuery = "select
            tm.id, tm.media_path
            from [hh_operator_media] hh_m , tourism_media tm
            where hh_m.media_id  =  tm.id
            and hh_m.is_deleted =  0
			and hh_m.record_id =  ".$record_id." and hh_m.record_type =  '".$record_type."'";
            $data["media"] =  $this->runQuery($mediaQuery);
            
            
            if(isset($data["media"][0]["media_path"] ) && $data["media"][0]["media_path"]!= "")
            {
                $data["media_path"] = $data["media"][0]["media_path"];
                $data["media_id"] = $data["media"][0]["id"];
            }
            
            
        }
        return $data;
    }
    
    
    function getSubVenueVerificationDetails($id)
    {
        //  $sql = "select * from subvenue_list where id = ".$id."";
        $sql = "select subl.* , subr.facilityNameAr, subr.facilityNameEn, subr.tradeLicenseNumber, subr.amendmentRecordId, subr.venueLicenseNumber,
        subr.contact_name, subr.contact_mobile_no
        from subvenue_list subl
        left join subvenues_ins_requests subr on subr.id =  subl.subvenueRequestId
        where
        subl.id = ".$id."";
        return  $this->runQuery($sql, true);
    }
    
    function getSubVenueVerificationResult($id)
    {
        $taskData = array();
        
        $sql = "  select
              svt.id, svt.status, svt.inspector_id, svt.media_id, svt.note, svt.submit_time, svt.task_id,
              tm.media_path, tm.id as 'media_id',  i.first_name as 'inspectorName'
              from [subvenue_verification_task] svt
              left join tourism_media tm on tm.id =  svt.media_id
              left join inspectors i on i.id = svt.inspector_id
              where svt.task_id =  ".$id."";
        
        $taskData =  $this->runQuery($sql, true);
        
        if(isset($taskData["id"]) && $taskData["id"]!="")
        {
            $mediaQuery = "  select
            tm.id, tm.media_path
            from [subvenue_verif_media] svm , tourism_media tm
            where svm.media_id =  tm.id
            and svm.subvenue_id   = ".$taskData["id"]."
            and svm.is_deleted =  0  ";
            $taskData["media"] =   $this->runQuery($mediaQuery);
            
            if(isset($taskData["media"][0]["media_path"] ) && $taskData["media"][0]["media_path"]!= "")
            {
                $taskData["media_path"] = $taskData["media"][0]["media_path"];
                $taskData["media_id"] = $taskData["media"][0]["id"];
            }
            
        }
        
        return  $taskData;
    }
    
    
    
    function getCompanyIDByQuery($query)
    {
        $result = "";
         $sql = " SELECT c.id from companies c WHERE ".$query."";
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
    function getLicenseIDorCompanyID($query)
    {
        $result =  "";
         $sql = " select c.id from companies c  where   (c.license_info  like '%".$query."%'  OR  (c.company_name like '%".$query."%' or c.company_name_arabic like '%".$query."%')) limit 0, 200";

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
    function getLicenseIDsByNo($license_no)
    {
        $result = "";
        $sql = "select id from companies where license_info like '%".$license_no."%' offset 0  rows fetch next 200 rows only";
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
    function searchPoolTasksBySquare($parameters= array())
    {

       $result = array();
        $queryParm = "";
        $activityCodeQ= "";
        $acClause = "";
        $companiesClause = "";
        $today = date("Y-m-d", time());

        $queryParm = "";
        $activityCodeQ= "";
        if (isset($parameters["activity_code"]) && $parameters["activity_code"] != "")
        {

            $acClause = $this->getACbyWildCard($parameters["activity_code"]);
            if($acClause!="")
            {
                $queryParm.=" AND ".$acClause;
                $activityCodeQ = " LEFT JOIN company_activity_code cac ON cac.company_id =  c.id
                               LEFT JOIN activity_codes ac ON ac.id = cac.activity_id";

            }
        }

        if  (isset($parameters["company_address"])  &&  $parameters["company_address"]!=""  )
        {
            $queryParm .= " AND   c.address like '%".$parameters["company_address"]."%'";
        }


        if  (isset($parameters["seLat"])  && $parameters["seLat"]!="" && isset($parameters["swLat"])  && $parameters["swLat"]!="" && isset($parameters["swLng"]) && $parameters["swLng"]!="" && isset($parameters["seLng"]) && $parameters["seLng"]!=""  )
        {

            $companyQ = "  (c.latitude  >= ".$parameters['seLat']." AND c.latitude <= ".$parameters['swLat'].") AND (c.longitude  >= ".$parameters['swLng']." AND c.longitude <= ".$parameters['seLng'].")";
            $companiesClause = $this->getCompaniesByQuare($companyQ);
            if($companiesClause!=""){
                $queryParm.= " AND ".$companiesClause;
            }
        }

        if  (isset($parameters["priority"])  &&  $parameters["priority"]!="" && $parameters["priority"] > 0  )
        {
            $queryParm .= " AND t.priority = ".$parameters["priority"]."";
        }


        if(isset($parameters["group_id"]) && $parameters["group_id"]!=""){

            $queryParm .= " AND t.group_id = ".$parameters["group_id"]."";
        }

        if(isset($parameters["show_expired_licenses"]) && $parameters["show_expired_licenses"]=="yes"){

            $queryParm .= " AND convert(datetime, convert(varchar(10), c.license_expire_date, 102)) <= convert(datetime, convert(varchar(10), '".$today."', 102))";

        }
        
        if(isset($parameters["type"]) && $parameters["type"]!="")
        {
            
            if($parameters["type"] == "complaint_pool")
            {
                $queryParm .= " AND t.complaintId > 0 " ;
                
            }else if($parameters["type"] == "subvenue_pool")
            {
                $queryParm .= " AND t.subvenu_verification_id  > 0  "  ;
                
            }else if($parameters["type"] == "classification_pool")
            {
                $queryParm .=  " AND t.record_type  = 'classification_unit' ";
                
            }else if($parameters["type"] == "operator_registration"){
                $queryParm .=  " AND t.record_type  = 'operator_registration' " ;
            }
            
        }
        



        if($queryParm!=""){
              $sql = " SELECT
                 t.id AS 'task_id',
                 ql.list_title,
                 ql.id AS 'list_id',
                 t.task_name,
                 t.task_notes,
                 CONVERT(VARCHAR(19),t.due_date) as 'due_date',
                 CONVERT(VARCHAR(19),t.start_date_time) as 'start_date_time',
                 t.priority,
                 t.subvenu_verification_id,
                 t.record_id,
                 t.record_type,
                 t.hh_is_reviewed,
                t.complaintId,
                 t.company_id,
                 t.task_status,
                 it.ins_type_name,
                 it.ins_type_name_arb,
                 c.company_name,
                 c.company_name_arabic,
                 c.latitude,
                 c.longitude,
                 c.license_info

                 FROM
                 tasks t
                INNER  JOIN questionnaire_list ql ON  ql.id = t.list_id
                INNER JOIN inspection_types it ON it.id = t.inspection_type_id
                INNER JOIN companies c ON c.id = t.company_id ".$activityCodeQ."
                LEFT OUTER JOIN task_inspectors  ti ON t.id = ti.taskID

                WHERE
                ti.taskID IS NULL
                AND t.task_status = 'notstarted'
                AND t.is_pool_task = 1
                 ".$queryParm."  order by t.id   offset ".$parameters["start"]."  rows fetch next ".$parameters["limit"]." rows only  ";

          


          //  $result =   $this->runQuery($sql);
          
              $data  =  $this->runQuery($sql);
              
              if(is_array($data) && count($data)>0)
              {
                  foreach($data as $task)
                  {
                      
                      $individualData = array();
                      
                      if($task["company_id"]=="" || $task["company_id"]==null )
                      {
                          $fdtQuery = " select fd.id,fd.fullName, fd.fullName_Arabic, fd.drivingLicenseNo,
                              fd.emiratesID, fd.passportNumber, fd.tourismCode,fd.countryCode ,  fd.email, fd.contactNumber
                              from freelance_driver_tasks fdt
                              left join freelance_drivers fd on fd.id =  fdt.driverID
                              where fdt.taskID =  ".$task["task_id"]." ";
                          
                          $individualData =   $this->runQuery($fdtQuery, true);
                          
                      }
                      
                      $task["individual"] =$individualData;
                      
                      if(isset($task['subvenu_verification_id']) && $task['subvenu_verification_id']!="" && $task['subvenu_verification_id'] > 0)
                      {
                          $task["list_id"] = 0;
                          $task["list_title"] = "Subvenue Verification";
                          $task['subVenueVerification'] = $this->getSubVenueVerificationDetails($task['subvenu_verification_id']);
                          
                          if(strtolower($task["hh_is_reviewed"]) == "yes")
                          {
                              $task['subVenueVerificationResult'] = $this->getSubVenueVerificationResult($task["task_id"]);
                              
                              //$task['subVenueVerificationTaskResult'] = $this->getSubvenueTaskData($task['task_id']);
                          }
                      }
                      
                      if(isset($task['record_id']) && $task['record_id']!="" && $task['record_id'] > 0 && ($task["list_id"] == "" || $task["list_id"] == 0))
                      {
                          if(isset($task['record_type']) &&  $task['record_type'] == "classification_unit")
                          {
                              $task["list_id"] = 0;
                              $task["list_title"] = "Unit Classification";
                          }else {
                              $task["list_id"] = 0;
                              $task["list_title"] = "Operator Registration";
                          }
                          
                      }
                      
                      
                      if(isset($task['record_id']) && $task['record_id']!="" && $task['record_id'] > 0 )
                      {
                          if(isset($task['record_type']) &&  $task['record_type'] == "classification_unit")
                          {
                              if(strtolower($task["hh_is_reviewed"]) == "yes")
                              {
                                  $task["classification_unit_result"] = $this->getHhClassificationResult($task["record_id"], $task['record_type']);
                              }
                          }
                          else
                          {
                              if(strtolower($task["hh_is_reviewed"]) == "yes")
                              {
                                  $task["operator_registration_result"] = $this->getHhOperatorResult($task["record_id"], $task['record_type']);
                                  
                              }
                          }
                      }
                      
                      
                      //hh classification units data
                      $hhUnitData = array();
                      
                      if(isset($task["record_id"]) && $task["record_id"]!= "" && isset($task["record_type"]) && $task["record_type"]!= "")
                      {
                          
                          if($task["record_type"] == "classification_unit")
                          {
                              $hhUnitDataQuery = "select id,  record, request_datetime, [status] from hh_classification where Id = ".$task["record_id"]."";
                              $hhUnitData   =  $this->runQuery($hhUnitDataQuery, true);
                              
                              if(isset($hhUnitData["id"]) &&  $hhUnitData["id"]!= "")
                              {
                                  $hhUnitData["unit"] =  $this->getHHClassificationUnitAndOperator($hhUnitData["id"], "Unit");
                                  $hhUnitData["operator"] =  $this->getHHClassificationUnitAndOperator($hhUnitData["id"], "Operator");
                              }
                          }else{
                              
                              $hhUnitDataQuery = "select * from hh_operator_registration  where Id = ".$task["record_id"]."";
                              $hhUnitData =  $this->runQuery($hhUnitDataQuery, true);
                              if(isset($hhUnitData["id"]) &&  $hhUnitData["id"]!= "")
                              {
                                  $hhUnitData["fields"] =  $this->getOperatorRegistrationFields($hhUnitData["id"]);
                                  $hhUnitData["contacts"] =  $this->getOperatorRegistrationContacts($hhUnitData["id"]);
                              }
                              
                          }
                      }
                      $task["hh_unit_operator"] =  $hhUnitData;
                      
                      
                      
                      if(isset($task["complaintId"]) && $task["complaintId"]!= "" && $task["complaintId"] > 0)
                      {
                          $task["complaintData"] = $this->getComplaintDetailsById($task["complaintId"]);
                      }
                      
                      
                      
                      $result[] =  $task;
                  }
              }
              
        }


        return $result;

    }

    function getCompaniesByQuare($companyQ)
    {
        $result = "";

         $sql = "SELECT c.id  FROM companies c WHERE ".$companyQ."";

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

        return  $result;
    }

    function searchPoolTasksByRadius($parameters= array())
    {


        $result = array();

        $queryParm = "";
        $activityCodeQ= "";
        $distanceQCond= "";
        $distanceQ = "";
        $companiesClause = "";
        $acClause = "";

        $today = date("Y-m-d", time());

        if(isset($parameters["lat"])  && $parameters["lat"]!="" && isset($parameters["lng"])  && $parameters["lng"]!="" && isset($parameters["radius"]) )
        {
            $distanceQ =   " , ( 6371 * acos( cos( radians(".$parameters["lat"].") ) * cos( radians( c.latitude ) ) * cos( radians( c.longitude ) - radians(".$parameters["lng"].") ) + sin( radians(".$parameters["lat"].") ) * sin( radians( c.latitude ) ) ) ) AS distance";
            $distanceQCond =   "  AND ( 6371 * acos( cos( radians(".$parameters["lat"].") ) * cos( radians( c.latitude ) ) * cos( radians( c.longitude ) - radians(".$parameters["lng"].") ) + sin( radians(".$parameters["lat"].") ) * sin( radians( c.latitude ) ) ) )  <= ".$parameters["radius"]."";
            /* $companiesClause = $this->getCompanyIDBtRadius($parameters);
                if($companiesClause!="")
                {
                    $queryParm.= "AND ".$companiesClause;
                }*/
        }
        if (isset($parameters["activity_code"]) && $parameters["activity_code"] != "")
        {
            $acClause = $this->getACbyWildCard($parameters["activity_code"]);
            if($acClause!="")
            {
                $queryParm.=" AND ".$acClause;
                $activityCodeQ = " LEFT JOIN company_activity_code cac ON cac.company_id =  c.id
                               LEFT JOIN activity_codes ac ON ac.id = cac.activity_id";

            }
        }

        if  (isset($parameters["company_address"])  &&  $parameters["company_address"]!=""  )
        {
            $queryParm .= " AND   c.address like N'%".$parameters["company_address"]."%'";
        }

        if  (isset($parameters["priority"])  &&  $parameters["priority"]!="" && $parameters["priority"] > 0  )
        {
            $queryParm .= " AND t.priority = ".$parameters["priority"]."";

        }

        if(isset($parameters["show_expired_licenses"]) && $parameters["show_expired_licenses"]=="yes"){

            $queryParm .= " AND convert(datetime, convert(varchar(10), c.license_expire_date, 102)) <= convert(datetime, convert(varchar(10), '".$today."', 102))";

        }


        if(isset($parameters["type"]) && $parameters["type"]!="")
        {
            
            if($parameters["type"] == "complaint_pool")
            {
                $queryParm .= " AND t.complaintId > 0 " ;
                
            }else if($parameters["type"] == "subvenue_pool")
            {
                $queryParm .= " AND t.subvenu_verification_id  > 0  "  ;
                
            }else if($parameters["type"] == "classification_pool")
            {
                $queryParm .=  " AND t.record_type  = 'classification_unit' ";
                
            }else if($parameters["type"] == "operator_registration"){
                $queryParm .=  " AND t.record_type  = 'operator_registration' " ;
            }
            
        }
        
        

        /* if  (isset($parameters["lat"]) && $parameters["lat"]!="" && isset($parameters["lng"]) && $parameters["lng"]!="" &&  isset($parameters["radius"]) && $parameters["radius"]!="" )
         {
            $queryParm .=" HAVING  < ".$parameters["radius"]."";
         }*/


           $sql = " SELECT
                 t.id AS task_id,
                 ql.list_title,
                 ql.id AS list_id,
                 t.task_name,
                 t.task_notes,
                 CONVERT(VARCHAR(19),t.due_date) as 'due_date',
				 CONVERT(VARCHAR(19),t.start_date_time) as 'start_date_time',
                 t.priority,
                 t.company_id,
                 t.task_status,
                t.subvenu_verification_id,
                 t.record_id,
                 t.record_type,
                 t.hh_is_reviewed,
                 t.complaintId, 
                 it.ins_type_name,
                 it.ins_type_name_arb,
                 c.company_name,
                 c.company_name_arabic,
                 c.latitude,
                 c.longitude,
                 c.license_info ".$distanceQ."
                
                 FROM
                 tasks t
                LEFT JOIN questionnaire_list ql ON  ql.id = t.list_id
                LEFT JOIN inspection_types it ON it.id = t.inspection_type_id
                LEFT JOIN companies c ON c.id = t.company_id ".$activityCodeQ."
                LEFT OUTER JOIN task_inspectors  ti ON t.id = ti.taskID
               

                WHERE
                ti.taskID IS NULL 
                AND  t.task_status = 'notstarted'
                AND t.is_pool_task = 1
                  ".$queryParm.$distanceQCond.""  ;
     
         
         $data  =  $this->runQuery($sql);
         
         if(is_array($data) && count($data)>0)
         {
             foreach($data as $task)
             {
                 
                 $individualData = array();
                 
                 if($task["company_id"]=="" || $task["company_id"]==null )
                 {
                     $fdtQuery = " select fd.id,fd.fullName, fd.fullName_Arabic, fd.drivingLicenseNo,
                              fd.emiratesID, fd.passportNumber, fd.tourismCode,fd.countryCode ,  fd.email, fd.contactNumber
                              from freelance_driver_tasks fdt
                              left join freelance_drivers fd on fd.id =  fdt.driverID
                              where fdt.taskID =  ".$task["task_id"]." ";
                     
                     $individualData =   $this->runQuery($fdtQuery, true);
                     
                 }
                 
                 $task["individual"] =$individualData;
                 
                 if(isset($task['subvenu_verification_id']) && $task['subvenu_verification_id']!="" && $task['subvenu_verification_id'] > 0)
                 {
                     $task["list_id"] = 0;
                     $task["list_title"] = "Subvenue Verification";
                     $task['subVenueVerification'] = $this->getSubVenueVerificationDetails($task['subvenu_verification_id']);
                     
                     if(strtolower($task["hh_is_reviewed"]) == "yes")
                     {
                         $task['subVenueVerificationResult'] = $this->getSubVenueVerificationResult($task["task_id"]);
                         
                         //$task['subVenueVerificationTaskResult'] = $this->getSubvenueTaskData($task['task_id']);
                     }
                 }
                 
                 if(isset($task['record_id']) && $task['record_id']!="" && $task['record_id'] > 0 )
                 {
                     if(isset($task['record_type']) &&  $task['record_type'] == "classification_unit")
                     {
                         $task["list_id"] = 0;
                         $task["list_title"] = "Unit Classification";
                     }else {
                         $task["list_id"] = 0;
                         $task["list_title"] = "Operator Registration";
                     }
                     
                 }
                 
                 
                 if(isset($task['record_id']) && $task['record_id']!="" && $task['record_id'] > 0 )
                 {
                     if(isset($task['record_type']) &&  $task['record_type'] == "classification_unit")
                     {
                         if(strtolower($task["hh_is_reviewed"]) == "yes")
                         {
                             $task["classification_unit_result"] = $this->getHhClassificationResult($task["record_id"], $task['record_type']);
                         }
                     }
                     else
                     {
                         if(strtolower($task["hh_is_reviewed"]) == "yes")
                         {
                             $task["operator_registration_result"] = $this->getHhOperatorResult($task["record_id"], $task['record_type']);
                             
                         }
                     }
                 }
                 
                 
                 //hh classification units data
                 $hhUnitData = array();
                 
                 if(isset($task["record_id"]) && $task["record_id"]!= "" && isset($task["record_type"]) && $task["record_type"]!= "")
                 {
                     
                     if($task["record_type"] == "classification_unit")
                     {
                         $hhUnitDataQuery = "select id,  record, request_datetime, [status] from hh_classification where Id = ".$task["record_id"]."";
                         $hhUnitData   =  $this->runQuery($hhUnitDataQuery, true);
                         
                         if(isset($hhUnitData["id"]) &&  $hhUnitData["id"]!= "")
                         {
                             $hhUnitData["unit"] =  $this->getHHClassificationUnitAndOperator($hhUnitData["id"], "Unit");
                             $hhUnitData["operator"] =  $this->getHHClassificationUnitAndOperator($hhUnitData["id"], "Operator");
                         }
                     }else{
                         
                         $hhUnitDataQuery = "select * from hh_operator_registration  where Id = ".$task["record_id"]."";
                         $hhUnitData =  $this->runQuery($hhUnitDataQuery, true);
                         if(isset($hhUnitData["id"]) &&  $hhUnitData["id"]!= "")
                         {
                             $hhUnitData["fields"] =  $this->getOperatorRegistrationFields($hhUnitData["id"]);
                             $hhUnitData["contacts"] =  $this->getOperatorRegistrationContacts($hhUnitData["id"]);
                         }
                         
                     }
                 }
                 $task["hh_unit_operator"] =  $hhUnitData;
                 
                 if(isset($task["complaintId"]) && $task["complaintId"]!= "" && $task["complaintId"] > 0)
                 {
                     $task["complaintData"] = $this->getComplaintDetailsById($task["complaintId"]);
                 }
                 
                 
                 
                 
                 
                 $result[] =  $task;
             }
         }
         

         return   $result;
    }


    /*function searchPoolTasksByRadius($parameters= array())
    {


        $result = array();

        $queryParm = "";
        $activityCodeQ= "";
        $distanceQ = "";
        $companiesClause = "";
        $acClause = "";

        if(isset($parameters["lat"])  && $parameters["lat"]!="" && isset($parameters["lng"])  && $parameters["lng"]!="" && isset($parameters["radius"]) )
        {
            $distanceQ =   " , ( 6371 * acos( cos( radians(".$parameters["lat"].") ) * cos( radians( c.latitude ) ) * cos( radians( c.longitude ) - radians(".$parameters["lng"].") ) + sin( radians(".$parameters["lat"].") ) * sin( radians( c.latitude ) ) ) ) AS distance";
             $companiesClause = $this->getCompanyIDBtRadius($distanceQ, $parameters["radius"] );
                if($companiesClause!="")
                {
                    $queryParm.= "AND ".$companiesClause;
                }
        }
        if (isset($parameters["activity_code"]) && $parameters["activity_code"] != "")
        {
            $acClause = $this->getACbyWildCard($parameters["activity_code"]);
            if($acClause!="")
            {
                $queryParm.=" AND ".$acClause;
                $activityCodeQ = " LEFT JOIN company_activity_code cac ON cac.company_id =  c.id
                               LEFT JOIN activity_codes ac ON ac.id = cac.activity_id";

            }
        }

        if  (isset($parameters["company_address"])  &&  $parameters["company_address"]!=""  )
        {
            $queryParm .= " AND   c.address like '%".$parameters["company_address"]."%'";
        }

        if  (isset($parameters["priority"])  &&  $parameters["priority"]!="" && $parameters["priority"] > 0  )
        {
             $queryParm .= " AND t.priority = ".$parameters["priority"]."";

        }

        if(isset($parameters["group_id"]) && $parameters["group_id"]!=""){

            $queryParm .= " AND t.group_id = ".$parameters["group_id"]."";
        }

        if  (isset($parameters["lat"]) && $parameters["lat"]!="" && isset($parameters["lng"]) && $parameters["lng"]!="" &&  isset($parameters["radius"]) && $parameters["radius"]!="" )
        {
            $queryParm .=" HAVING distance < ".$parameters["radius"]."";
        }







        $sql = " SELECT
                 t.id AS 'task_id',
                 ql.list_title,
                 ql.id AS 'list_id',
                 t.task_name,
                 t.task_notes,
                 CONVERT(VARCHAR(19),t.due_date) as 'due_date',
				 CONVERT(VARCHAR(19),t.start_date_time) as 'start_date_time',
                 t.priority,
                 t.company_id,
                 t.task_status,
                 it.ins_type_name,
                 it.ins_type_name_arb,
                 c.company_name,
                 c.company_name_arabic,
                 c.latitude,
                 c.longitude,
                 c.license_info ".$distanceQ."
                
                 FROM
                 tasks t
                LEFT JOIN questionnaire_list ql ON  ql.id = t.list_id
                LEFT JOIN inspection_types it ON it.id = t.inspection_type_id
                LEFT JOIN companies c ON c.id = t.company_id ".$activityCodeQ."
                LEFT OUTER JOIN task_inspectors  ti ON t.id = ti.taskID
               

                WHERE
                ti.taskID IS NULL 
                AND  t.task_status = 'notstarted'
                AND t.is_pool_task = 1
                  ".$queryParm." "  ;

            $result =   $this->runQuery($sql);



        return $result;


    }*/

    function  getACbyWildCard($ac)
    {
        $result = "";

        $sql = "select id from activity_codes  ac
          where ( ac.activity_code like '".$ac."%' OR ac.activity_name like '".$ac."%' OR ac.activity_name_arabic like '".$ac."%')  order by id desc offset 0  rows fetch next 200 rows only";


        $data = $this->runQuery($sql);
        if(is_array($data) && count($data)>0)
        {
            foreach ($data as $key=>$value)
            {
                $result.=($result!="")?" or ac.id = ".$value["id"]."":" ac.id = ".$value["id"]."";
            }
        }

        if($result!="")
        {
            $result = "(".$result.")";
        }

        return  $result;

    }
    function getCompanyIDBtRadius($distanceQ, $radius=100)
    {
        $result = "";
        $sql = "select id ".$distanceQ."
              from companies c 
              HAVING distance < ".$radius."";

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

        return  $result;

    }

    function countSearchPoolTasks($parameters= array())
    {
        $today = date("Y-m-d", time());
        $queryParm = "";
        $activityCodeQ= "";
        if (isset($parameters["activity_id"]) && $parameters["activity_id"] != "")
        {
            $queryParm .= " AND ac.id = ".$parameters["activity_id"]."";
            $activityCodeQ = " LEFT JOIN company_activity_code cac ON cac.company_id =  c.id
                               LEFT JOIN activity_codes ac ON ac.id = cac.activity_id";
        }

        if  (isset($parameters["seLat"]) && $parameters["seLat"]!="" && isset($parameters["swLat"]) && $parameters["swLat"]!="" && isset($parameters["swLong"]) && $parameters["swLong"]!="" && isset($parameters["seLong"])  && $parameters["seLong"]!="" )
        {
            $queryParm .= " AND (c.latitude  >= ".$parameters['seLat']." AND c.latitude <= ".$parameters['swLat'].") AND (c.longitude  >= ".$parameters['swLong']." AND c.longitude <= ".$parameters['seLong'].")";
        }

        if  (isset($parameters["priority"])  &&  $parameters["priority"]!="" && $parameters["priority"] > 0  )
        {
            $queryParm .= " AND t.priority = ".$parameters["priority"]."";
        }

        if(isset($parameters["group_id"]) && $parameters["group_id"]!=""){

            $queryParm .= " AND t.group_id = ".$parameters["group_id"]."";
        }

        if(isset($parameters["show_expired_licenses"]) && $parameters["show_expired_licenses"]=="yes"){

            $queryParm .= " AND convert(datetime, convert(varchar(10), c.license_expire_date, 102)) <= convert(datetime, convert(varchar(10), '".$today."', 102))";

        }

        if(isset($parameters["type"]) && $parameters["type"]!="")
        {
            
            if($parameters["type"] == "complaint_pool")
            {
                $queryParm .= " AND t.complaintId > 0 " ;
                
            }else if($parameters["type"] == "subvenue_pool")
            {
                $queryParm .= " AND t.subvenu_verification_id  > 0  "  ;
                
            }else if($parameters["type"] == "classification_pool")
            {
                $queryParm .=  " AND t.record_type  = 'classification_unit' ";
                
            }else if($parameters["type"] == "operator_registration"){
                $queryParm .=  " AND t.record_type  = 'operator_registration' " ;
            }
            
        }
        

        $sql = " SELECT
                  COUNT(t.id) AS 'total_records'

                 FROM
                 tasks t
                LEFT JOIN questionnaire_list ql ON  ql.id = t.list_id
                LEFT JOIN inspection_types it ON it.id = t.inspection_type_id
                LEFT JOIN companies c ON c.id = t.company_id
                ".$activityCodeQ."
                LEFT OUTER JOIN task_inspectors  ti ON t.id = ti.taskID

                WHERE
                ti.taskID IS NULL
                AND t.task_status = 'notstarted'
                AND t.is_pool_task = 1
                  ".$queryParm;

        $data =   $this->runQuery($sql, true);

        return $data["total_records"];
    }

    function getInspectorPoolTask($inspectorID)
    {
        $sql = "SELECT
            ti.id , complaintId
            FROM tasks t, task_inspectors ti
            WHERE t.id = ti.taskID
            AND ti.inspectorID =  ".$inspectorID."
            AND t.is_pool_task = 1 AND  (t.task_status = 'notstarted' OR t.task_status='on_way')";

        return $this->runQuery($sql);
    }

    function getActivityCodeByNameOrACForPool($parameters = array())
    {
        $subQuery = (isset($parameters["group_id"]) && $parameters["group_id"]!="")? "  AND pool.group_id =  ".$parameters["group_id"]."":"";
         $sql = "SELECT 
            ac.* 
            FROM
            activity_codes ac
            left join pool_activity_codes pac on ac.id =  pac.activity_id
            left join pool_settings pool on pool.id =  pac.pool_id
            where 
                       (
                        ac.activity_name LIKE '%".$parameters["query"]."%' 
            OR ac.activity_code LIKE '%".$parameters["query"]."%'
          ) ".$subQuery."  order by ac.id offset 0  rows fetch next 50 rows only ";

        return $this->runQuery($sql);
    }


    function getPoolSettignByAC($activityID, $group_id="")
    {
        $conditionQuery = ($group_id!="")? " AND pl.group_id = ".$group_id."" :"";
         $sql = "SELECT
        pl.id, pl.start_date , pl.end_date, pac.activity_id
        from pool_settings pl 
        left join pool_activity_codes pac on pl.id = pac.pool_id
        where pac.activity_id  = ".$activityID." ".$conditionQuery."";


        return $this->runQuery($sql, true);
    }


}
?>