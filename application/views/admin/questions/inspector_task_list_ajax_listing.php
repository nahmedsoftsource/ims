<div class="dataTable_wrapper company_filter_tbl">
     <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>

                                          <th><?php echo lang('label_t_cat')?></th>
                                          <th><?php echo lang('label_t_ins_name')?></th>
                                           <th><?php echo (isset($freelance_driver_chk))?lang('label_freelance_driver_name'):lang('label_t_company')?></th>
                                          <th><?php echo lang('label_t_license_no')?></th>
                                          <th><?php echo lang('label_t_priority')?></th>
                                          <th><?php echo lang('label_t_due_date')?></th>
                                          <?php
                                          if(isset($status) && $status=="completed"){
                                          ?><th><?php echo lang('label_t_completed_date')?></th><?php
                                          }
                                          ?>
                                          <?php
                                         /* if(isset($status) && $status=="unfinished"){
                                          */?><!--<th><?php /*echo lang('label_t_tstart_date')*/?></th>--><?php
/*                                          }*/
                                          ?>
                                          <?php
                                          if ($status == "completed") {
                                            ?>  <th><?php echo lang('label_t_result')?></th><?php
                                          } else {
                                            ?>  <th><?php echo lang('label_t_status')?></th><?php
                                          }
                                          ?>
<th><?php echo lang('label_additional_notes')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     if(isset($data) && is_array($data) && count($data) > 0)
                                     {
                                         foreach($data as $k=>$value)
                                         {
                                             $task_status = $value['task_status'];
                                             $color_class = "";
                                             if ($value['task_status'] == 'completed') {

                                                 if (isset($value['violations']) && $value['violations']!="")
                                                 {
                                                     $color_class = "violation_class";
                                                     if(isset($value["is_dst_category"]) && $value["is_dst_category"]==1)
                                                     {
                                                         $task_status = lang('label_unmet');
                                                     }else
                                                     {
                                                         $task_status = lang('label_t_violation');
                                                     }
                                                 } else if (isset($value['warnings'])    && $value['warnings'] > 0) {
                                                     $color_class = "warning_class";
                                                     $task_status = lang('label_t_warning');
                                                 }else if ($value["unmetCount"] > 0)
                                                 {
                                                     $color_class = "violation_class";
                                                     $task_status = lang('label_unmet');
                                                 }
                                                 else {


                                                     if(isset($value["is_dst_category"]) && $value["is_dst_category"]==1)
                                                     {
                                                         $task_status = lang('label_met');
                                                     }else
                                                     {
                                                         $task_status = lang('label_t_pass');
                                                     }


                                                 }
                                             } else if ($value["waiting_for_audit"]==1 && $value["task_status"]=="notstarted") {
                                                 $task_status = lang('label_t_w_audit');
                                             }
                                             else if ( $value["task_status"]=="waiting_for_audit" && isset($value["hh_is_reviewed"]) && strtolower($value["hh_is_reviewed"])== "yes") {
                                                 $task_status = lang('asked_for_more_info');
                                             }
                                             else if ($value['task_status'] == "on_way") {
                                                 $task_status = lang('label_t_on_way');
                                             } else if ($value['task_status'] == "notstarted") {
                                                 $task_status = lang('label_t_not_started');
                                             }else if ($value['task_status'] == "unfinished") {
                                                 $task_status = lang('label_t_incomplete');
                                             }

                                             $inspectors =  array();
                                             if(isset($value['inspectors']))
                                                 $inspectors = explode(",", $value['inspectors']);



                                             ?>
                                             <tr class="<?php echo $color_class?>">
                                                 <!--<td><?php /*echo $value['task_name']*/?></td>-->
                                                 <td> <?php
                                                 if($value['record_id'] > 0 && ($value["list_id"] == "" || $value["list_id"] == 0))
                                                     {
                                                         if($value["record_type"] == "operator_registration")
                                                         {
                                                             echo lang("hh_operator_task");
                                                         }else {
                                                             echo lang("hh_classification_task");
                                                         }
                                                     }else if($value['subvenu_verification_id'] > 0)
                                                     {
                                                        echo lang("subvenue_verification");
                                                     }else{
                                                         echo $value['type_name'];
                                                     }
                                                     ?></td>
                                                 <td>
                                                     <?php
                                                     foreach($inspectors as $Ins)
                                                     {
                                                         $insData = explode(":", $Ins);
                                                         if(isset( $insData[0]) && isset( $insData[1])){
                                                             ?>
                                                             <a href="<?php echo base_url()?>admin/reports/inspector_report_details/<?php echo $insData[0]?>"> <?php echo (isset( $insData[1]) && isset( $insData[2]))?"(". $insData[2].") ".$insData[1]:""?></a><br>
                                                             <?php
                                                         }
                                                     }?>
                                                 </td>
                                                 <td>
                                                     <?php
                                                     if(isset($freelance_driver_chk) && isset($value["driverName"]) && $value["driverName"]!="")
                                                     {
                                                         ?>
                                                        <a href="#" class="freelance_driver_detail_btn" data-id="<?php echo $value["driverID"]?>"><?php echo $value['driverName']?></a>
                            
                            
                                                        <?php
                                                     }
                                                     else 
                                                     {
                                                         
                                                         ?>
                                                     <a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['company_id']?>"><?php echo (isset($site_lang) && $site_lang=="english")?$value['company_name']:$value['company_name_arabic'];?></a>

                                                     <?php
                                                     if(isset($value["selected_classification"]) && $value["selected_classification"]!="")
                                                     {
                                                      ?> <div class="company_divider"></div><?php
                                                      echo $value["selected_classification"];
                                                     }

                                                     if(isset($value["permit_details"])  && $value["permit_details"]!="")
                                                     {
                                                         $permitDetails = json_decode($value["permit_details"], true);
														

                                                         if(isset($permitDetails[0]["permitID"])){
                                                             ?>
                                                             <div class="company_divider"></div>
                                                             <a href="<?php echo base_url()?>uploads/<?php echo $permitDetails[0]["permitID"]?>.pdf" target="_blank"><?php echo $permitDetails[0]["permitID"]?></a>

                                                             <div class="company_divider"></div>
                                                             <?php echo  $permitDetails[0]["subVenue"]?>

                                                             <?php
                                                         }

                                                     }

                                                     if(isset($value["subVenueName"]) && $value["subVenueName"]!="")
                                                     {
                                                         $subVenueName = json_decode($value["subVenueName"], true);

                                                         echo '<div class="company_divider"></div>';
                                                         echo (isset($subVenueName[0]["subVenue"]))?$subVenueName[0]["subVenue"]:"";
                                                     }

                                                     if(isset($value["zone_name"]) && $value["zone_name"]!="")
                                                     {
                                                         echo '<div class="company_divider"></div>';
                                                         echo $value["zone_name"];
                                                     }

                                                     if($value["area_name"]!="" && isset($value["is_area_task"]) && $value["is_area_task"]!="")
                                                     {

                                                         $isAreaTask = json_decode( $value["is_area_task"], true);
                                                         echo '<div class="company_divider"></div>';
                                                         echo (isset($isAreaTask[0]["id"]))? $value["area_name"]:"";
                                                     }

                                                   
                                                     }
                                                     ?>
                                                    
                                                     
                                                 </td>
                                                 <td><?php echo $value['license_info']?></td>
                                                 <td><?php if($value['priority']==1){ echo lang('label_t_low'); }else if($value['priority']==2){ echo lang('label_t_medium');}else{ echo lang('label_t_high'); }?></td>
                                                 <td><?php echo date("M d,Y h:i A", strtotime($value['due_date'])) ?></td>

                                                 <?php
                                                 if($value['task_status']=='completed' || $value['task_status']=='unfinished'){
                                                     ?><td><?php  echo ($value['task_status']=='completed')?date("M d,Y h:i:s A", strtotime($value['completed_date'])):date('M d,Y h:i:s A', strtotime($value['started_time']))?></td><?php
                                                 }
                                                 ?>
                                                 <?php
                                                 /*if(isset($status) && $status=="unfinished"){
                                                     */?><!--<td><?php /* echo ($value['started_time']!="")?date('Y-m-d', strtotime($value['started_time'])):""*/?></td>--><?php
                                                 /*                                          }*/
                                                 ?>
                                                 <td><?php
                                                     if(isset($value["subvenueVerificationStatus"]) && $value["subvenueVerificationStatus"]!= "" && isset($value["subvenu_verification_id"]) && $value["subvenu_verification_id"] > 0)
                                                     {
                                                        echo $value["subvenueVerificationStatus"];
                                                     }else{
                                                         echo $task_status;
                                                     }
                                                    ?></td>
                                                      <td class="additional_notes"><?php echo (isset($value['additional_notes'])?$value['additional_notes']:"" )?></td>
                                                 <td width="17%">

                                                     <?php

                                                     if($value['task_status']=='completed' && $value["subvenu_verification_id"]=="")
                                                     {
                                                         if($value['list_id']!= "" && $value['list_id'] > 0)
                                                         {
                                                             ?>
                                                         <a href="<?php echo base_url()?>admin/task/result_details/<?php echo $value['list_id']?>/<?php echo $value['id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success no-border" title="Details"><i class="fa fa-eye"></i></a>
                                                         <?php
                                                         }
                                                     }

                                                     ?>



                                                     <a href="#" data-toggle="modal" data-target="#myModal" data-task-id="<?php echo $value['id']?>" data-list-id="<?php echo $value['list_id']?>"   class="btn btn-outline btn-primary task_result_btn no-border" title="Summary"><i class="fa fa-list-alt"></i></a>

                                                     <?php

                                                     if($value['task_status']=='completed')
                                                     {
                                                         ?>
                                                         <a href="<?php echo base_url()?>admin/task/printTaskSummary/<?php echo $value['id']?>"  class="btn btn-outline btn-success no-border" title="Print summary" target="_blank"><i class="fa fa-print"></i></a>
                                                         <?php
                                                     }

                                                     ?>


                                                     <?php if( $value['task_status']!='completed'){?>



                                                         <?php if($value['task_status']=='notstarted' && $value["waiting_for_audit"]==0)
                                                         {?>
                                                             <a href="<?php echo base_url() ?>admin/task/edit_task/<?php echo $value['id'] ?>"
                                                                class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>

                                                             <a href="#"  data-id="<?php echo $value['id']?>" data-type="task" class="btn btn-outline btn-danger delete_btn no-border" title="Remove">
                                                                 <i class="fa fa-times"></i> </a>

                                                         <?php } ?>

                                                         <?php if($value['task_status']=='on_way')
                                                         {?>
                                                             <a href="#" data-id="<?php echo $value['id'] ?>"  class="btn btn-outline btn-danger no-border cancel-on-way-btn" title="Ask Inspector to cancel task"><i class="fa fa-ban"></i></a>


                                                         <?php } ?>

                                                     <?php } ?>
                                                 </td>
                                             </tr>
                                             <?php
                                         }
                                     }

                                    ?>
                                  </tbody>
                              </table>
                          
</div>

<div class="row">
    <div class="col-sm-12">
    <?php   if(isset($to_no) &&$to_no > 0){
    ?>
    <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo (isset($start_no))?$start_no:"";?> to <?php echo $to_no;?> of <?php echo (isset($total_no))?$total_no:"";?> records</div></div>
<?php } ?>
    </div>
    <div class="col-sm-12">
        <div class="dataTables_paginate paging_simple_numbers"
             id="dataTables-example_paginate">
            <?php
            //render pagination
            echo (isset($links))?$links:"";
            ?>
        </div>
    </div>

    <!-- /.table-responsive -->

</div>