<div class="dataTable_wrapper company_listing" id="incident_listing">
     <table class="table table-striped table-bordered table-hover record_tbl" >
      <thead>
          <tr>
              <th><?php echo lang('venue_reference_no')?></th>
               <th><?php echo lang('venue_record_id')?></th>
              <th><?php echo lang('subvenu_id')?></th>
              <th><?php echo lang('subvenu_name')?></th>

              <th><?php echo lang('subvenu_type')?></th>
              <th><?php echo lang('subvenu_location')?></th>
              <th><?php echo lang('subvenu_status')?></th>

              <th><?php echo lang('subvenu_est_name')?></th>
              <th><?php echo lang('subvenu_license_no')?></th>
              <th><?php echo lang('subvenu_request_date')?></th>
              <th><?php echo lang('subvenu_select_status')?></th>

              <th><?php echo lang('hh_action')?></th>
          </tr>
      </thead>
      <tbody>
         <?php
         if(isset($data) && is_array($data) && count($data) > 0)
         {
             foreach($data as $k=>$value)
             {?>
                 <tr class="gradeX">
                     <td><?php echo $value["venueLicenseNumber"]?></td>
                     <td><?php echo $value["amendmentRecordId"]?></td>
                     <td><?php echo $value["subvenueId"]?></td>
                     <td><?php echo ($site_lang =="english")?$value["subvenueNameEn"]: $value["subvenueNameAr"]?></td>
                     <td><?php echo $value["subvenueType"]?></td>
                     <td><?php echo $value["subvenueLocation"]?></td>
                     <td><?php echo $value["status"]?></td>
                     <td><?php echo ($site_lang =="english")? $value["facilityNameEn"]: $value["facilityNameAr"]?></td>

                     <td><?php echo $value["tradeLicenseNumber"]?></td>

                     <td><?php  if($value["request_datetime"]!= "")
                                 {
                                     echo date('Y-m-d h:i a', strtotime($value['request_datetime']));
                                 }else{
                                     echo date('Y-m-d h:i a', strtotime($value['requestDateTime']));
                                 }
                                     ?></td>

                     <td><?php echo $value["inspectionStatus"]?></td>

                     <td>
                                                     <a href="#" data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-success no-border verification-details-btn" title="Details"><i class="fa fa-eye"></i></a>
													 <a href="#" data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-warning no-border verification-history-btn" title="History"><i class="fa fa-history"></i></a>


													<?php 
													
													if(isset($value["subvenueTaskId"]) && $value["subvenueTaskId"]!= "" && $value["subvenueTaskId"] > 0)
													{
													    if(isset($value["subvenueTaskStatus"]) && (  $value["subvenueTaskStatus"]=="completed" ||  $value["subvenueTaskStatus"]=="unfinished" ))
													    {
													    ?>
													     <a href="<?php echo base_url()?>admin/task/results/<?php echo $value["subvenueTaskId"]?>"  class="btn btn-outline btn-info no-border" title="Task Details"><i class="fa fa-list-alt"></i></a>
													    <?php    
													        
													    }else
													    {
													       ?>
													        <a href="<?php  echo base_url()?>admin/task/listing/general/<?php echo $value["subvenueTaskId"]?>" data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-info no-border" title="Task Details"><i class="fa fa-list-alt"></i></a>
                            						     
                            						     <?php  
													    }
													}
													//if(isset($value["taskid"]) && $value["taskid"]!= "")
													//{
													  
													   
// 													    if(strtolower($value["inspectionStatus"]) =="inspection completed" || strtolower($value["inspectionStatus"]) =="compliant" || strtolower($value["inspectionStatus"]) =="not compliant" || strtolower($value["inspectionStatus"]) =="approved" || strtolower($value["inspectionStatus"]) =="rejected" )
// 													    {?>
													     
													    <!--  
													    <a href="<?php // echo base_url()?>admin/task/results/<?php //echo $value["taskid"]?>/"  class="btn btn-outline btn-info no-border" title="Task Details"><i class="fa fa-list-alt"></i></a>
													    -->
													    
													    <?php
													    
// 													    }else if( strtolower($value["inspectionStatus"]) == "asked for more information"){
													        
// 													        ?>
                            						       <!-- 
                            						       <a href="<?php //echo base_url()?>admin/task/listing/general/<?php //echo $value["taskid"]?>" data-id="<?php //echo $value["id"]?>" class="btn btn-outline btn-info no-border" title="Task Details"><i class="fa fa-list-alt"></i></a>
                            						      -->
                            						       
                            						       <?php 
//                             						    }
													    
													//}
													?>
                                                     <?php
                                                     if( $value["inspectionStatus"] == "Inspection Created"  || $value["inspectionStatus"] == "Pending Inspection" )
                                                     {
                                                         ?>
                                                         <a href="<?php echo base_url()?>admin/Subvenu_verification/assignInspector/<?php echo $value["id"]."/".$value["subvenueRequestId"]."/".$value["subvenueTaskId"]?>" class="btn btn-outline btn-info no-border" title="<?php echo lang("assign_task")?>"><i class="fa fa-male fa-fw"></i></a>
                                                      <?php
                                                     }
                                                     if($value["inspectionStatus"] == "Inspection Completed")
                                                     {
                                                         ?>
                                                         <a href="#" class="btn btn-outline btn-success no-border hh-classification-status-btn"  data-id="<?php echo $value["id"]?>" data-task-id="<?php echo $value["taskid"]?>" data-status="<?php echo $value["taskStatus"]?>" title="<?php echo lang("update_status")?>"><i class="fa fa-check"></i></a>
                                                         <?php
                                                     }
                                                     ?>
                                                     
                                                 </td>
                 </tr>
                 <?php
             }
         }
         ?>
      </tbody>
  </table>

</div>
<div class="row"><div class="col-sm-12">
        <?php   if(isset($to_no) &&  $to_no > 0){
        ?>
        <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo (isset($start_no))?$start_no:"0";?> to <?php echo $to_no;?> of <?php echo (isset($total_no))?$total_no:"0";?> records</div></div>
    <?php } ?>
    <div class="col-sm-12">

        <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
            <?php
            echo (isset($links))?$links:"";
            ?>
        </div></div></div>