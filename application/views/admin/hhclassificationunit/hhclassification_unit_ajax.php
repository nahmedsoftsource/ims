<div class="dataTable_wrapper company_listing" id="incident_listing">
    <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('hh_record_id')?></th>
                                          <th><?php echo lang('hh_request_datetime')?></th>
                                          <th><?php echo lang('hh_unit_id')?></th>
                                          <th><?php echo lang('hh_operator_id')?></th>
                                          <th><?php echo lang('license_number')?></th>
                                          <th><?php echo lang('est_name')?></th>
                                          <th><?php echo lang('hh_status')?></th>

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

                                                 <td><?php echo $value["record"]?></td>
                                                 <td><?php echo date('Y-m-d h:i a', strtotime($value['request_datetime']))?></td>
                                                 <td><?php echo $value["unit"]?></td>
                                                 <td><?php echo $value["operator"]?></td>
                                                 <td><?php echo $value["LicenseNumber"]?></td>
                                                 <td><?php echo $value["CompanyName"]?></td>
                                                 <td><?php echo $value["status"]?></td>
                                                <td>
                                                     <a href="<?php echo base_url()?>/admin/hhclassification/details/<?php echo $value["id"]?>" data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-success no-border" title="Details"><i class="fa fa-eye"></i></a>

													<?php 
													if(isset($value["taskid"]) && $value["taskid"]!= "" && $value["taskid"] > 0 )
													{
													    if(isset($value["status"]) && $value["status"]!= "" && ( strtolower( $value["status"])=="accepted" || strtolower( $value["status"])=="approved" ||  strtolower($value["status"])=="rejected" ))
													    {?>
													    <a href="<?php echo base_url()?>admin/task/results/<?php echo $value["taskid"]?>/" data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-info no-border" title="Task Details"><i class="fa fa-list-alt"></i></a>
													    <?php
													    
													    }else {
													        ?>
													       <a href="<?php echo base_url()?>admin/task/listing/general/<?php echo $value["taskid"]?>" data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-info no-border" title="Task Details"><i class="fa fa-list-alt"></i></a>
													    	 <?php 
													    }
													}
													?>	
                                                     
                                                     <?php
                                                     if($value["status"] == "Pending" &&  $value["taskid"]== "")
                                                     {
                                                         ?>
                                                         <a href="<?php echo base_url()?>admin/Hhclassification/assignInspector/<?php echo $value["id"]?>/u" class="btn btn-outline btn-info no-border" title="<?php echo lang("assign_task")?>"><i class="fa fa-male fa-fw"></i></a>
                                                         <?php
                                                     }
                                                     else if(($value["status"] == "Pending"  || $value["status"] == "Inspector Assigned" ) &&  $value["taskid"]!= "" && $value["taskid"] > 0)
                                                     {
                                                         ?> 
                                                         <a href="<?php echo base_url()?>admin/Hhclassification/assignInspector/<?php echo $value["id"]?>/u/<?php echo $value["taskid"]?>" class="btn btn-outline btn-info no-border" title="<?php echo lang("update_assigned_ins")?>"><i class="fa fa-male fa-fw"></i></a>
                                                         
                                                        <?php
                                                     }
                                                     
                                                     if($value["status"] == "Inspection Completed")
                                                     {
                                                         ?>
                                                         <a href="#" class="btn btn-outline btn-success no-border hh-classification-status-btn"  data-id="<?php echo $value["id"]?>" data-task-id="<?php echo $value["taskid"]?>" data-status="<?php echo $value["inspection_result"]?>" title="<?php echo lang("update_status")?>"><i class="fa fa-check"></i></a>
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