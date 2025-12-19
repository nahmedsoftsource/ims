  <div class="dataTable_wrapper company_listing" id="incident_listing">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                      
                                       <th><?php echo lang('label_t_cat')?></th>
                                       <th><?php echo lang('label_t_ins_name')?></th>
                                          <th><?php echo lang('label_t_est_name')?></th>
                                          <th><?php echo lang('label_t_license_no')?></th>
                                          		<th><?php echo lang('label_task_request_datetime')?></th>
 											<th><?php echo lang('label_t_due_date')?></th>
 									
 											
                                          <th><?php echo lang('label_task_grab_date')?></th>
                                          <th><?php echo lang('label_t_completed_date')?></th>
                                          <th><?php echo lang('label_task_status')?></th>


                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     if(isset($data) && is_array($data) && count($data) > 0)
                                     {
                                         foreach($data as $k=>$value)
                                         {
                                             $inspectors =  array();
                                             if(isset($value['inspectors']) && $value['inspectors']!= ""){
                                                 $inspectors = explode(",", $value['inspectors']);
                                             }
                                                 
                                             
                                         ?>
                                             <tr class="gradeX">
                                              <td><?php 
                                              
                                              if($value['record_id'] > 0)
                                              {
                                                  if($value["record_type"] == "operator_registration")
                                                  {
                                                      echo lang("hh_operator_task");
                                                  }else {
                                                      echo lang("hh_classification_task");
                                                  }
                                              }
                                              else if($value['subvenu_verification_id'] > 0)
                                              {
                                                  echo lang("subvenue_verification");
                                              } 
                                              else if($value['complaintId'] > 0)
                                              {
                                                  echo lang("complaint_task");
                                              }
                                              
                                              ?></td>
                                              <td><?php 
                                              if(count($inspectors) > 0)
                                              {
                                                  foreach($inspectors as $Ins)
                                                  {
                                                      $insData = explode(":", $Ins);
                                                      if(isset( $insData[0]) && isset( $insData[1])){
                                                          ?>
                                                             <a href="<?php echo base_url()?>admin/reports/inspector_report_details/<?php echo $insData[0]?>"> <?php echo (isset( $insData[1]) && isset( $insData[2]))?"(". $insData[2].") ".$insData[1]:""?></a><br>
                                                             <?php
                                                         }
                                                     }
                                              }
                                              
                                              ?></td>
                                                 <td><?php echo $value["company_name"]?></td>
                                                 <td><?php echo $value["license_info"]?></td>
                                                 <td>
                                                 <?php 
                                                 if($value["created_datetime"]!= "")
                                                 {
                                                     echo date('Y-m-d h:i a', strtotime($value['created_datetime']));
                                                 }
                                                 ?>
                                                 </td>
                                                 <td>
                                                 <?php 
                                                 
                                                 if($value["due_date"]!= ""){
                                                     echo date('Y-m-d h:i a', strtotime($value['due_date']));
                                                 }
                                                 ?></td>
                                                 <td><?php 
                                                 if($value["grab_time"]!= "" && $value["grab_time"] > 0)
                                                 {
                                                     echo  date('Y-m-d h:i a',$value["grab_time"]  );
                                                 }
                                                 ?></td>
                                                 <td>
                                                 <?php 
                                                 
                                                 if($value["completed_date"]!= ""){
                                                     echo date('Y-m-d h:i a', strtotime($value['completed_date']));
                                                 }
                                                 ?></td>
                                                 
                                                 
                                                 <td><?php 
                                                  if ( $value["task_status"]=="waiting_for_audit" ) {
                                                    echo  $task_status = lang('asked_for_more_info');
                                                 }
                                                 else if ($value['task_status'] == "on_way") {
                                                    echo  $task_status = lang('label_t_on_way');
                                                 } else if ($value['task_status'] == "notstarted") {
                                                    echo  $task_status = lang('label_t_not_started');
                                                 }else if ($value['task_status'] == "unfinished") {
                                                    echo  $task_status = lang('label_t_incomplete');
                                                 }
                                                  else if ($value['task_status'] == "completed") {
                                                         echo  $task_status = lang('label_task_completed');
                                                  }
                                                 ?></td>
													<td>
                                                  <a href="#"   data-task-id="<?php echo $value['id']?>"   class="btn btn-outline btn-primary get-task-details-btn no-border" title="Summary"><i class="fa fa-list-alt"></i></a>
                                                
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