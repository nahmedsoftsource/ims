<style>
    .left-border-c-class{
        border-top: 0px;
        border-left: 0px;
    }
    .right-border-c-class{
        border-top: 0px;
        border-right: 0px
    }
</style>

<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_rep_heading');?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <form id="post_form" name="post_form" method="post" enctype="multipart/form-data"  action="<?php echo base_url()?>admin/ind_complaint/exportComplaintReport" target="_blank">

						  <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
						  
                              <div class="col-lg-3">
                                  <select name="unit_type" id="unit_type" class="select2 individual-complaint-filters" >
                                  <option value=""><?php echo lang("select_unit_type")?></option>
                                  <option value="License"><?php echo lang("licensed")?></option>
                                  <option value="UnLicensed"><?php echo lang("un_licensed")?></option>
                                  <option value="Individual"><?php echo lang("individual")?></option>
                                  </select>
                              </div>

                              <div class="col-lg-3">
                                  <input class="ajax-unit-filter individual-complaint-filters" name="company"  id="company_id" placeholder="<?php echo lang('label_t_all_comp')?>">
                              </div>

                              <div class="col-lg-3">
                                  <select name="typeId" id="typeId" class="individual-complaint-filters select2">
                                      <option value=""><?php echo lang('all_types')?></option>
                                      <?php
                                      foreach($complaint_types as $complaint_type){
                                          ?><option value="<?php echo $complaint_type["id"]; ?>"><?php echo ($site_lang=="english")?$complaint_type["name"]:$complaint_type["name_arabic"]?></option> <?php
                                      }
                                      ?>

                                  </select>
                              </div>



                              <div class="col-lg-3">
                                  <select name="status" id="status" class=" individual-complaint-filters select2">
                                      <option value=""><?php echo lang('status')?></option>
   										<option value="Draft"><?php echo lang('drafted')?></option>
                                      <option value="Assigned to HOS"><?php echo lang('under_hos')?></option>
                                      <option value="Inspector Assigned"><?php echo lang('inspector_assigned')?></option>
                                      <option value="Under Inspection"><?php echo lang('inspection')?></option>
                                      <option value="Inspection Completed"><?php echo lang('result')?></option>
                                      <option value="Closed"><?php echo lang('closed')?></option>
                                  </select>
                              </div>



                              <br clear="all">
                              <br clear="all">
                              <?php
                              if(isset($isHOS) && $isHOS == "NO")
                              {
                                  ?>
                                  <div class="col-lg-3">
                                      <select name="hosId" id="hosId" class="individual-complaint-filters select2">
                                          <option value=""><?php echo lang('label_ins_sel_hos')?></option>
                                          <?php
                                          foreach($hos_data as $hos){
                                              ?><option value="<?php echo $hos["id"]; ?>"><?php echo $hos["full_name"]?></option> <?php
                                          }
                                          ?>

                                      </select>
                                  </div>
                                  <?php
                              }
                              ?>


                              <div class="col-lg-3">
                                  <select name="departmentId" id="departmentId" class="individual-complaint-filters select2">
                                      <option value=""><?php echo lang('label_section')?></option>
                                      <?php
                                      foreach($complaint_sections as $section){
                                          ?><option value="<?php echo $section["id"]; ?>"><?php echo $section["sectionName"]?></option> <?php
                                      }
                                      ?>

                                  </select>
                              </div>

                              <div class="col-lg-3">
                                  <input type='text' class="form-control individual-complaint-filters date-filters" id="ticketId" name="ticketId" value="" placeholder="<?php echo lang('ticket_number')?>"/>
                              </div>

                              <div class="col-lg-3">

                                  <div class='input-group date' id='datetimepicker6'>
                                      <input type='text' class="form-control individual-complaint-filters date-filters" id="created_date"
                                             name="from_date" value="" placeholder="<?php echo lang('from_date')?>"/>
                                      <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                  </div>



                              </div>

                                  <div class="col-lg-3">
                                      <div class='input-group date ' id='datetimepicker7'>
                                          <input type='text' class="form-control individual-complaint-filters date-filters" id="date_to_attend"
                                                 name="to_date" value="" placeholder="<?php echo lang('to_date')?>"/>
                                          <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                      </div>


                                  </div>
                                   <br>
                                    <br>
                                
                                  
                                  
                              
                                   
                                  <div class="col-lg-3">
                                  <input type='text' class="form-control individual-complaint-filters date-filters" id="complaintId" name="complaintId" value="<?php echo (isset($complaintId)? $complaintId:"")?>" placeholder="<?php echo lang('reference_number')?>"/>
                              </div>
                              



                              <div class="col-lg-12 ">
                                  <br clear="all">
                                  <a href="<?php echo base_url()?>admin/ind_complaint/add_new_complaint/" class="btn btn-primary  pull-right"><?php echo lang('add_complaint')?></a>

                                  <a href="#" class="btn btn-success btn-outline export_to_excel_btn pull-right " style="margin-right: 15px"><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>
                                  <a href="#"  class="btn btn-primary btn-success clear-request-filters  pull-right " style="margin-right: 15px"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>


                              </div>
                          </form>


                          <br clear="all">

                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" id="request_container" style="overflow:auto">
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
                                         
                                         
                                         $slaTime = $value["sla_total_time"] //get_sla_hours($startHours, $endHours);
                                         
                                         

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

                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>
      <!-- /#page-wrapper -->

  </div>

    <input type="hidden" id="escalate-req-id" value="">
    <input type="hidden" id="escalate-req-id-status" value="">

    <input type="hidden" id="request-status-actioned" value="<?php echo lang("actioned")?>">
    <input type="hidden" id="request-status-pending" value="<?php echo lang("pending")?>">
    <input type="hidden" id="request-status-esculated" value="<?php echo lang("escalated")?>">
    <input type="hidden" id="sla-status-label" value="<?php echo lang("label_sla_status")?>">
    <input type="hidden" id="sla-time-label" value="<?php echo lang("label_sla_time")?>">
    <input type="hidden" id="sla-time-label" value="<?php echo lang("label_sla_time")?>">
    <input type="hidden" id="commented_by" value="<?php echo lang("commented_by")?>">
    <input type="hidden" id="commented_on" value="<?php echo lang("commented_on")?>">

    <div class="modal " id="slaDetailsModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title" ><span id="sla-title"><?php echo lang('sla_details');?></span></h4>
                          <div class="modal-body">
                              <div class="row clearfix" id="sla-details-container">

                              </div>
                          </div>
                          <div class="modal-footer">
                              <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close');?></button>

                          </div>
                      </div>

                  </div>
                  <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->
          
           <div class="modal " id="complaintDetailsModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title" ><span id="sla-title"><?php echo lang('complaint_details');?></span></h4>
                          <div class="modal-body">
                              <div class="row clearfix" id="complaint-details-container">

                              </div>
                          </div>
                          <div class="modal-footer">
                              <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close');?></button>

                          </div>
                      </div>

                  </div>
                  <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->
          

    <div class="modal " id="complaintNoteModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo lang("complaint_comments")?></h4>
                </div>
                <div class="modal-body " >
                    <div id="comments-container">

                    </div>
                    <br>
                    <form role="form" id="incident_more_info_form" name="incident_more_info_form" class="form-horizontal"
                          method="post">
                        <div class="form-group">
                            <label class="col-sm-2 control-label"
                                   for="form_type"><?php echo lang('comments') ?></label>
                            <div class="col-sm-9">
                                <textarea name="comments" id="comments" class="form-control"></textarea>
                                <input type="hidden" id="currentComplaintId" value="">
                            </div>
                        </div>

                        <div class="form-group ">
                            <label class="col-sm-9 control-label" for="form_type"></label>

                            <div class="col-sm-2">
                                <a href="#" class="btn btn-info add-complaint-comments"><?php echo lang("add_comments")?></a>
                                <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin c-comments-loader"></span>
                            </div>
                        </div>

                    </form>

                </div>
                <div class="modal-footer" >
                    <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->


    <div class="modal " id="assignHOSModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo lang("assign_hos")?></h4>
                </div>
                <div class="modal-body " >


                    <form role="form" id="hos_assign_form" name="hos_assign_form" class="form-horizontal"
                          method="post">
                        <div class="form-group">
                            <label class="col-sm-2 control-label"
                                   for="form_type"><?php echo lang('label_ins_hos') ?></label>
                            <div class="col-sm-9">
                                <select name="newHosId" id="newHosId" class="form-control">
                                    <option value=""><?php echo lang('label_ins_sel_hos')?></option>
                                    <?php
                                    foreach($hos_data as $hos){
                                        ?><option value="<?php echo $hos["id"]; ?>"><?php echo $hos["full_name"]?></option> <?php
                                    }
                                    ?>

                                </select>
                                <input type="hidden" id="currentAssignHOSComplaintId" value="">

                            </div>
                        </div>

                        <div class="form-group ">
                            <label class="col-sm-9 control-label" for="form_type"></label>

                            <div class="col-sm-2">
                                <a href="#" class="btn btn-info assign-new-hos-btn"><?php echo lang("update_hos")?></a>
                                <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin hos-assign-loader"></span>
                            </div>
                        </div>

                    </form>

                </div>
                <div class="modal-footer" >
                    <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <div class="modal " id="inspectionNotesModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" ><span id="sla-title"><?php echo lang('inspection_notes');?></span></h4>
                    <div class="modal-body">
                        <div class="row clearfix" id="inspection-details-container">

                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close');?></button>

                    </div>
                </div>

            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>


    <input type="hidden" id="confirm_msg" value="<?php echo lang("confirm_close")?>">
    <input type="hidden" id="confirm_close_msg" value="<?php echo lang("confirm_close_msg")?>">
    <input type="hidden" id="confirm_close_success" value="<?php echo lang("confirm_close_success")?>">
    <input type="hidden" id="yes_btn" value="<?php echo lang("yes_btn")?>">
    <input type="hidden" id="no_btn" value="<?php echo lang("no_btn")?>">
    <input type="hidden" id="current_page_url" value="">
    <input type="hidden" id="close_error_msg" value="<?php echo lang("close_error_msg")?>">
    <input type="hidden" id="no_sla_record_found" value="<?php echo lang("no_sla_record_found")?>">
    <input type="hidden" id="sla_details" value="<?php echo lang('sla_details');?>">
    <input type="hidden" id="sla_consumed_time" value="<?php echo lang('sla_consumed_time');?>">
    <input type="hidden" id="hos_updated_msg" value="<?php echo lang('hos_updated_msg');?>">
    <input type="hidden" id="hos_not_updated" value="<?php echo lang('hos_not_updated');?>">

    <script>
        var Pagination_url = "<?php echo base_url()?>admin/ind_complaint/complaintListingAjax";
        $(document).ready(function () {

            
            bindAssignHOSBtn();
            bindInspectionNoteBtn();

            bindComplaintComments();
            bindSlaDetailsBtn();
            bindCloseComplaintBtn();
            bindGetComplaintDetailsBtn();
            $("#current_page_url").val(Pagination_url);

            $(function(){
                $('body').on('click','ul.pagination>li>a',function(e){
                    e.preventDefault();  // prevent default behaviour for anchor tag
                    Pagination_url = $(this).attr('href'); // getting href of <a> tag

                    if(!$(this).parent().hasClass("active"))
                    {
                        getIndividualComplaint(Pagination_url)
                    }
                });
            });
            $(".individual-complaint-filters").bind("change", function () {
                getIndividualComplaint(Pagination_url)
            });
            $('.date-filters').bind('blur change', function () {
                if($(this).val()!="")
                {
                    getIndividualComplaint(Pagination_url);
                }
            });
            $(".clear-request-filters").bind("click", function () {
               $("#post_form")[0].reset();
                $(".select2").select2("val", "");
                $(".ajax-unit-filter").find("span").html("<?php echo lang('label_t_all_comp')?>");
                getIndividualComplaint(Pagination_url);
            });

            $(".export_to_excel_btn").bind("click", function () {
                exportReportToExcel();
            });

            $(".add-complaint-comments").bind("click", function (){

                addComplaintComments();
            });

            $(".assign-new-hos-btn").bind("click", function (){
                assignNewHostoComplaint(Pagination_url);
            });

            $('.date').datetimepicker({ format: 'YYYY-MM-DD'});
            $(".select2").select2();
            $('.ajax-unit-filter').select2({
                placeholder: "<?php echo lang("select_est")?>",
                allowClear: true,
                ajax: {
                    type: 'POST',
                    url: base_url + "admin/complaint/searchCompanyByName/",
                    dataType: 'json',
                    quietMillis: 100,
                    data: function (term) {
                        return {
                            unit_type: ($("#unit_type").val() =="")?"License":$("#unit_type").val(),
                            query: term,
                            csrf_dtcm_token:csrf_token
                        };
                    },
                    results: function (data) {
                        var results = [];
                        if(data.response=="success"){

                            $.each(data.data, function(index, item){
                                results.push({
                                    id: item.id,
                                    text: item.text
                                });
                            });
                        }

                        return {
                            results: results
                        };
                    }
                }
            });
        })


        function  getIndividualComplaint(Pagination_url) {

            $("#current_page_url").val(Pagination_url);

            var formdata = $('#post_form').serialize()+"&csrf_dtcm_token="+csrf_token+"";
            $.ajax({
                url:Pagination_url,
                type:'POST',
                data:formdata,
                success:function(data){

                    $('#request_container').html(data);

                  
                    /*
                        $('.record_tbl').DataTable({
                        responsive: true,
                        paging: false,
                        info:false,
						order: [0, 'desc']
                    });*/

                    $('.delete_btn').bind('click', function(){
                        var id = $(this).data('id');
                        var type = $(this).data('type');
                        var obj = $(this).parent().parent();
                        delete_obj(id, type, obj);
                    });
                  
                    bindCloseComplaintBtn()
                    bindComplaintComments();
                    bindSlaDetailsBtn();
                    bindAssignHOSBtn();
                    bindInspectionNoteBtn();
                    bindGetComplaintDetailsBtn();

                    avoid_hash();

                    // $('table').addClass('table');
                }
            });

        }


        function exportReportToExcel() {

            $("#post_form").submit();
            /*
            var type = $('#type').val();
            var syn_with_vms = $('#syn_with_vms').val();
            var formdata = $("#post_form").serialize()+"&site_lang=<?php echo $site_lang?>&csrf_dtcm_token="+csrf_token;
            window.open(
                '<?php echo base_url()?>admin/export_report/exportRequestToAttendRecords?'+formdata,
                '_blank' // <- This is what makes it open in a new window.
            );
            */
        }


        function bindInspectionNoteBtn()
        {
            console.log("here");
            $(".inspection-notes-btn").bind("click", function(){
                console.log("clicked");
               var id =  $(this).data("id");

               var note = $("#note_"+id).val();
               console.log("id is :"+id + " Note is : "+note);
$("#inspection-details-container").html(note);
               $("#inspectionNotesModal").modal("show");

            });
        }

function bindGetComplaintDetailsBtn()
{
$(".complaint-details-btn").unbind("click");
	$(".complaint-details-btn").bind("click", function(){
		var id = $(this).data("id");
		getComplaintDetails(id);
	});
}

    </script>
