<?php
class PermitSubvenue_model extends Sql_model
{
	function __construct()
	{
		parent::__construct();
	}
	
	
	
	function getSubvenuePendingInspectionById($id){
	    
	     $sql = "select 
    subl.subvenueNameEn,  subl.id, subl.subvenueId,  subl.subvenueRequestId,  sub_r.tradeLicenseNumber, sub_r.facilityNameEn, sub_r.requestDateTime
    from [subvenue_list] subl , subvenues_ins_requests sub_r 
    where subl.subvenueRequestId = sub_r.id
    and subl.inspectionStatus = 'Pending Inspection'  and subl.subvenueRequestId = ".$id."";
    	    
	    return $this->runQuery($sql);
	}
	
	
	
	function getConcernedHOSList($type)
	{
	    $sql = "select
            ins_hos.id, ins_hos.full_name, ins_hos.email
            from hos_permissions hos_per , menu_permissions menu_p , inspection_hos ins_hos
            where hos_per.permission_id =  menu_p.id
            and hos_per.hos_id = ins_hos.id
            and menu_p.permission_key = '".$type."'";
	    
	    return   $this->runQuery($sql);
	    
	}
	
	
	
	function getHHClassificationDataById($id)
	{
	    $sql = "select hh_c.id , hh_c.record , hh_c.request_datetime,hh_c.status, hh_c.inspector_status as 'inspection_result',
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
            (select  top 1 id from tasks where tasks.record_type = 'classification_unit' and tasks.record_id = hh_c.id ) [taskid]
            				
            from hh_classification hh_c   where hh_c.id = ".$id."";
	    
	    return   $this->runQuery($sql, true);
	    
	}
	

	function getHHOperatorDataById($id)
	{
	    $sql = "select hor.id, hor.record, hor.request_datetime, hor.status , hor.inspector_status as 'inspection_result',
            (select  top 1 hhofv.fieldvalue from  hh_operator_customfields hhof , hh_operator_customfieldvalues  hhofv 
            where hhof.id =hhofv.field_id and  hhof.unit_id = hor.id   and hhofv.fieldname = 'Initial Approval Number')  as [LicenseNumber],
            
            (select  top 1 hhofv.fieldvalue from  hh_operator_customfields hhof , hh_operator_customfieldvalues  hhofv 
            where hhof.id =hhofv.field_id and  hhof.unit_id = hor.id   and hhofv.fieldname = 'Company Name')  as [CompanyName],
            (select  top 1 id from tasks where tasks.record_type = 'operator_registration' and tasks.record_id = hor.id ) [taskid]
            
            from hh_operator_registration hor 
            where hor.id = ".$id."";
            	    
	    return   $this->runQuery($sql, true);
	    
	}
	
	function getSubvenueCompanyByLicenseAndSourceName($venueLicenseNumber , $licenseSource)
	{
	    
	     $sql = "select c.id, c.license_info from [companies] c , subvenue_license_source svls where svls.company_id = c.id  and c.license_info =  '".$venueLicenseNumber."'  and svls.licenseSource = '".$licenseSource."'";
	   
	   return   $this->runQuery($sql, true);
	}
	
	function getSubvenueCompanyByNameAndSourceName($facilityNameEn , $licenseSource)
	{
	    
	   $sql = "select c.id, c.license_info from [companies] c , subvenue_license_source svls where svls.company_id = c.id  and c.company_name =  '".$facilityNameEn."'  and svls.licenseSource = '".$licenseSource."'";
	   return   $this->runQuery($sql, true);
	}
	
	
	
	
	

}