<div class="dataTable_wrapper">
    <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('reference_number');?></th>
                                          <th><?php echo lang('ticket_number');?></th>
                                          <th><?php echo lang('est_individual');?></th>
                                          <th><?php echo lang('created_by');?></th>
                                          <th><?php echo lang('created_on');?></th>
                                          <th><?php echo lang('complaint_type');?></th>
                                          <th><?php echo lang('priority');?></th>
                                          <th><?php echo lang('label_ins_hos');?></th>
                                          <th><?php echo lang('label_section');?></th>
                                          <th><?php echo lang('total_sla_time');?></th>
                                          <th><?php echo lang('label_attachment');?></th>
                                          <th><?php echo lang('status');?></th>

                                          <th style="width: 60px"><?php echo lang('label_action');?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $value)
                                     {
                                         $title = "";
                                         if($value["referenceType"] =="Individual")
                                         {
                                             $title =  ($site_lang=="english")?$value['fullName']:$value['fullName_Arabic'];
                                         }else{
                                             $title =  ($site_lang=="english")?$value['company_name']:$value['company_name_arabic'];
                                         }

                                         $createdby = $value["created_by"];

                                         if($createdby == "bsadmin")
                                         {
                                             $createdby  = "Admin";
                                         }
                                         
                                         $startHours = date("Y-m-d H:i:s", time());
                                         $endHours = date("Y-m-d H:i:s", time());
                                         
                                         if(isset($value["startDatetime"]) && $value["startDatetime"]!= "")
                                         {
                                             $startHours = date("Y-m-d H:i:s", strtotime($value["startDatetime"]));
                                         }
                                         
                                         if(isset($value["closeDatetime"]) && $value["closeDatetime"]!= "")
                                         {
                                             $endHours = date("Y-m-d H:i:s", strtotime($value["closeDatetime"]));
                                         }
                                         
                                         
                                         $slaTime = $value["sla_total_time"] ; //get_sla_hours($startHours, $endHours);
                                         
                                         

                                     ?>
                                         <tr class="odd gradeX <" id="complaint_<?php echo $value["id"]?>">
                                             <td><?php echo $value["id"]?></td>
                                             <td><?php echo $value["ticketId"]?></td>
                                             <td>
                                                 <?php
                                                 if($value["referenceType"] =="Individual")
                                                 {
                                                     echo ($site_lang=="english")?$value['fullName']:$value['fullName_Arabic'];
                                                 }else{
                                                     echo ($site_lang=="english")?$value['company_name']:$value['company_name_arabic'];
                                                 }
                                                 ?>
                                             </td>

                                             <td>
                                                  <?php echo (isset($value["created_by"]))?$value["created_by"]:""?>
                                             </td>


                                             <td><?php echo date("Y-m-d h:i A", strtotime($value['createdOn'])); ?></td>
                                             <td>
                                                 <?php echo ($site_lang=="english")?$value['complaintTypeName']:$value['complaintTypeName_Arabic'] ?><?php ?>
                                             </td>
                                             <td>
                                                 <?php echo (isset($value["priority"]))?$value["priority"]:""?>
                                             </td>

                                             <td>
                                                 <?php echo (isset($value["hosName"]))?$value["hosName"]:""?>
                                             </td>
                                             <td>
                                                 <?php echo (isset($value["sectionName"]))?$value["sectionName"]:""?>
                                             </td>
											<td>
                                                 <?php echo $slaTime;?>
                                             </td>
                                             <td style="text-align: center; vertical-align: center">
                                                 <?php
                                                 if(isset($value["attachment"])  && $value["attachment"]!= "")
                                                 {
                                                     ?>
                                                     <a href="<?php echo base_url()?>uploads/<?php echo $value["attachment"]?>"  target="_blank" title="Download Attachment" > <i class="fa fa-download"></i></a>
                                                     <?php
                                                 }
                                                 ?>
                                             </td>
                                             
                                             <td>
                                                 <?php echo (isset($value["status"]))?$value["status"]:""?>
                                             </td>

                                             
                                          <td>
                                              <input type="hidden" id="note_<?php echo $value["id"]?>" value="<?php echo (isset($value["note"]))?$value["note"]:""?>">
                                              <?php
                                              if($value["status"] =="Assigned to HOS")
                                              {
                                                  ?>
                                                  <a href="<?php echo base_url() ?>admin/ind_complaint/assignInspector/<?php echo $value['id'] ?>/<?php echo $value["taskId"]?>"   class="btn btn-outline btn-info no-border" title="Assign Inspector"><i class="fa fa-male fa-fw"></i></a>
                                                  <?php
                                              }

                                              if($value["status"] =="Inspector Assigned")
                                              {
                                                  ?>
                                                  <a href="<?php echo base_url() ?>admin/ind_complaint/assignInspector/<?php echo $value['id'] ?>/<?php echo $value["taskId"]?>"   class="btn btn-outline btn-info no-border" title="Update Assigned Inspector"><i class="fa fa-male fa-fw"></i></a>
                                                  <?php
                                              }
                                              
                                              
                                              if($value["status"] =="Inspection Completed")
                                              {
                                                  ?>
                                                  <!--  <a href="<?php echo base_url() ?>admin/ind_complaint/assignInspector/<?php echo $value['id'] ?>"   class="btn btn-outline btn-info no-border" title="Assign Inspector"><i class="fa fa-male fa-fw"></i></a> -->
                                                  <a href="#" data-id="<?php echo $value["id"]?>"   class="btn btn-outline btn-warning no-border close-complaint-btn" title="<?php echo lang("close")?>"><i class="fa fa-check"></i></a>
                                                  <?php
                                              }

                                              if($value["status"] !="Inspection Completed")
                                              {
                                                  ?>
                                                    <a href="#" data-id="<?php echo $value["id"]?>"  data-hos-id="<?php echo $value["hos_id"]?>" class="btn btn-outline btn-primary no-border assign-to-hos-btn" title="<?php echo lang("Assign to HOS")?>"> <i class="fa fa-user"></i></a>
                                                  <?php
                                              }


                                              if(isset($value["taskId"]) && $value["taskId"]!="" && $value["taskId"] > 0 && $value["status"] == "Inspection Completed")
                                              {
                                              ?>
                                                  <a href="<?php echo base_url() ?>admin/task/results/<?php echo $value['taskId'] ?>"   class="btn btn-outline btn-info no-border" title="View Inspection Details"><i class="fa fa-list"></i></a>
                                                 <?php
                                                  
                                              }else if(isset($value["taskId"]) && $value["taskId"]!="" && $value["taskId"] > 0)
                                              {
                                                  ?>
                                                  <a href="<?php echo base_url() ?>admin/task/listing/general/<?php echo $value['taskId'] ?>"   class="btn btn-outline btn-info no-border" title="View Inspection Details"><i class="fa fa-list"></i></a>
                                                 <?php
                                              }
                                              ?>

                                              <?php
                                              if($value["status"] =="Draft" && $admin_profile["admin_id"] == $value["creator_id"])
                                              {
                                                  ?>
                                                  <a href="<?php echo base_url() ?>admin/ind_complaint/editDraft/<?php echo $value['id'] ?>"   class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>
                                                  <a href="#"  data-id="<?php echo $value['id']?>" data-type="complaint" class="btn btn-outline btn-danger delete_btn no-border" title="Remove">
                                                      <i class="fa fa-times"></i> </a>
                                                  <?php
                                              }
                                              ?>


                                              <a href="#" data-id="<?php echo $value["id"]?>"   class="btn btn-outline btn-warning no-border get-sla-details-btn"  data-title = "<?php echo $title?>" title="<?php echo lang("sla_details")?>"><i class="fa fa-clock-o"></i></a>
                                              <a href="#" data-id="<?php echo $value["id"]?>"   class="btn btn-outline btn-info no-border get-comments-details-btn" title="<?php echo lang("comments")?>"><i class="fa fa-comments-o fa-fw"></i></a>

                                              <a href="#" data-id="<?php echo $value["id"]?>"   class="btn btn-outline btn-info no-border inspection-notes-btn" title="<?php echo lang("inspection_notes")?>"><i class="fa fa-envelope-o" aria-hidden="true"></i></a>

											 <a href="#" class="btn btn-outline btn-success complaint-details-btn no-border" data-id="<?php echo $value["id"]?>" title="Details"><i class="fa fa-eye"></i></a>
                                               


                                          </td>
                                         </tr>
                                      <?php

                                     }
                                    ?>
                                  </tbody>
                              </table>

</div>

<div class="row"><div class="col-sm-12">
        <?php   if($to_no > 0){
        ?>
        <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo $start_no;?> to <?php echo $to_no;?> of <?php echo $total_no;?> records</div></div>
    <?php } ?>
    <div class="col-sm-12">
        <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
            <?php
            echo $links;
            ?>
        </div></div></div>