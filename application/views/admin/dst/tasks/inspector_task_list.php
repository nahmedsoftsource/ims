<style>
    .violation_class{
        background-color: #f7dcdc !important;
    }
    .warning_class{
        background-color: #f0e1ae !important;
    }

    .select2-container .select2-choice span{
        color: #444 !important;
    }

    #myModal .modal-dialog{
        width: 65% !important;
    }

    #myModal {
        overflow: auto !important;
    }

    .select2-container-multi .select2-choices{
        border-radius: 4px !important;
    }

    .margin-class-btn{
        margin-left: 5px;
    }
     .additional_notes{
 color:#D21F3C;
}

</style>

<style media="print">
    @page {
        size: auto;
        margin: 0;
    }


</style>

<div id="wrapper">

      <!-- Navigation -->
    <?php echo (isset($left_navigation))?$left_navigation:""; ?>
      <div id="page-wrapper">
          <div class="row">f
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo ((isset($status)) && $status =="general")?lang('label_t_heading'): lang('label_t_heading2'); ?></h1>
              </div>

              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <form id="task_filters" method="post" action="<?php echo base_url()?>admin/dst_task/exportTaskResult" target="_blank">
                              <input type="hidden" name="type" id="type" value="<?php echo $status?>">
                              <input type="hidden" name="syn_with_vms" id="syn_with_vms" value="1">

                              <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                              <div class="col-lg-3">
                                  <select name="activityCodeID"  id="activityCodeID" class=" select2 dst_task_filter"  data-placeholder="<?php echo lang('label_all_ac')?>">

                                      <option value=""><?php echo lang('label_all_ac')?></option>
                                      <?php
                                      if(isset($activity_codes) && is_array($activity_codes) && count($activity_codes) > 0)
                                      {
                                          foreach ($activity_codes as $activity_code) {
                                              ?>
                                              <option value="<?php echo (isset( $activity_code['id']))? $activity_code['id']:""?>" ><?php echo (isset($activity_code['activity_name']))?$activity_code['activity_name']:""?></option>
                                          <?php }
                                      }
                                      ?>
                                  </select>
                              </div>
                              <div class="col-lg-3">
                                  <select name="classification"  id="classification" class=" select2 dst_task_filter"  data-placeholder="<?php echo lang('label_classification')?>">

                                      <option value=""><?php echo lang('all_classifications')?></option>
                                      <?php
                                      if(isset($classifications) && is_array($classifications) && count($classifications) > 0)
                                      {
                                          foreach ($classifications as $classification) {
                                              ?>
                                              <option value="<?php echo $classification['classification']?>" ><?php echo $classification['classification']?></option>
                                          <?php }
                                      }
                                      ?>
                                  </select>
                              </div>




                              <div class="col-lg-3 license_task">
                                   <input class="ajax-dst-company-filter dst_task_filter" name="company"  placeholder="<?php echo lang('label_t_all_comp')?>">
                              </div>


                              <?php
                              if($status != "completed"){
                              ?>

                              <div class="col-lg-3 license_task task_assignment_container hidden">
                                  <select name="task_assignment"  id="task_assignment" class="select2 dst_task_filter ">

                                      <option value=""><?php echo lang('label_t_all_task_new_status')?></option>
                                      <option value="unassigned"  <?php if((isset($active_status)) && $active_status =="unassigned"){ echo "selected"; }?>><?php echo lang('label_t_unassigned')?></option>
                                      <option value="assigned"  <?php if(isset($active_status) && $active_status =="assigned"){ echo "selected"; }?>><?php echo lang('label_t_all_assigned')?></option>
                                </select>
                              </div>
                              <?php
                              }
                              ?>


                          <?php
                            if ($status == "completed" ) {
                            ?>
                                <div class="col-lg-3">
                                 <select name="complete_result" id="" class="select2 dst_task_filter">
                                     <option value=""><?php echo lang('label_t_all_task_res')?></option>
                                     <option value="successfull"><?php echo lang('label_met')?></option>
                                     <option value="violation" <?php if($active_status =="violation"){ echo "selected"; }?>><?php echo lang('label_unmet')?></option>
                                     <option value="unfinished" <?php if($active_status =="unfinished"){ echo "selected"; }?>><?php echo lang('label_t_incomplete')?></option>

                                 </select>
                                </div>

                                    <div class="col-lg-3">
                                 <select name="classificationCategoryID" id="classificationCategoryID" class="select2 dst_task_filter">
                                     <option value=""><?php echo lang('label_all_dst_checklist')?></option>
                                    <?php
                                    if(isset($classification_categories) && is_array($classification_categories) && count($classification_categories) > 0)
                                    {
                                        foreach ($classification_categories as $dst_cat)
                                        {
                                            ?>
                                            <option value="<?php echo $dst_cat["id"]?>"><?php echo $dst_cat["name"]?></option>
                                            <?php
                                        }
                                    }

                                    ?>
                                 </select>
                             </div>
                            <?php
                            }
                            ?>






                              <?php
                              if ($status != "completed") {
                                  ?>
                              <div class="col-lg-3">
                               <select name="task_status"  class="select2 dst_task_filter">
                                   <option value=""><?php echo lang('label_t_all_task')?></option>
                                   <option value="started" <?php if($active_status =="started"){ echo "selected"; }?>><?php echo lang('label_t_active')?></option>
                                   <option value="notstarted" <?php if($active_status =="notstarted"){ echo "selected"; }?>><?php echo lang('label_t_not_started')?></option>
                                   <option value="on_way" <?php if($active_status =="on_way"){ echo "selected"; }?>><?php echo lang('label_t_on_way')?></option>
                                   <option value="waiting_for_audit"  <?php if($active_status =="waiting_for_audit"){ echo "selected"; }?>><?php echo lang('label_t_w_audit')?></option>
                                   <?php /*if($role=="admin"){*/?><!--
                                   <option value="unassigned"  <?php /*if($active_status =="unassigned"){ echo "selected"; }*/?>><?php /*echo lang('label_t_unassigned')*/?></option>
                                   <option value="pool"  <?php /*if($active_status =="pool"){ echo "selected"; }*/?>><?php /*echo lang('label_t_pool')*/?></option>
                                    --><?php /*} */?>
                               </select>
                           </div>



                          <?php
                          }
                          ?>
                          <div class="col-lg-3 license_task">
                              <input type="text"  name="license_no"  value="" class="form-control dst_task_filter" placeholder="<?php echo lang('label_t_license_no')?>">
                          </div>

                            <?php  if ($status == "completed" ) {?>
                          <div class="col-lg-3">
                              <input type="text"  name="start_date" id="start_date" value="<?php echo (isset($selectedDate) && $selectedDate!="")?$selectedDate." 00:00":""?>" class="form-control task_range_date" placeholder="<?php echo lang('label_t_s_date_c')?>">
                          </div>
                          <div class="col-lg-3">
                              <input type="text"  name="end_date" id="end_date" value="<?php echo (isset($selectedDate) && $selectedDate!="")?$selectedDate." 23:59":""?>" class="form-control task_range_date" placeholder="<?php echo lang('label_t_e_date_c')?>">
                          </div>
                           <div class="col-lg-3">
                              <input type="text"  name="reference_no" id="reference_no" value="" class="form-control search_by_vms_refno_for_dst" placeholder="<?php echo lang('label_vms_reference_no')?>">
                          </div>
                          <?php } ?>

                          <?php  if ($status != "completed" ) {?>
                          <div class="col-lg-3">
                              <input type="text"  name="start_date" id="start_date" value="" class="form-control task_range_date" placeholder="<?php echo lang('label_t_from_due_date')?>">
                          </div>
                          <div class="col-lg-3">
                              <input type="text"  name="end_date" id="end_date" value="" class="form-control task_range_date" placeholder="<?php echo lang('label_t_e_date')?>">
                          </div>

                          <?php } ?>



                              <div class="col-lg-4">
                                  <select name="inspector[]"  id="inspector_listing" class=" select2 dst_task_filter" multiple data-placeholder="<?php echo lang('label_t_all_ins')?>">
z
                                      <?php
                                      if(isset($inspectors) && is_array($inspectors) && count($inspectors) > 0)
                                      {
                                          foreach ($inspectors as $inspector) {
                                              ?>
                                              <option value="<?php echo $inspector['id']?>" <?php echo (isset($selectedInspector) && $selectedInspector == $inspector["id"])?"selected":""?>><?php echo $inspector['first_name']." ".$inspector['last_name']?></option>
                                          <?php }
                                      }
                                     ?>
                                  </select>
                              </div>

                          </form>
                          <br clear="all">

                          <div class="col-lg-offset-3 col-lg-4">
                                <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate filter-loader hidden spin" style="margin-top: 6px;"></span>


                                <a href="#" class="btn btn-success btn-outline export_to_excel_btn pull-right margin-class-btn" ><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>

                              <a href="#"  class="btn btn-primary btn-success clear_dst_filters pull-right  margin-class-btn <?php echo (isset($selectedDate) && isset($selectedInspector) && $selectedDate!="" &&  $selectedInspector!="")?"":"hidden" ?>"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>

                          </div>



                          <br clear="all">
                      </div>
                      <!-- /.panel-heading -->

                      <div class="panel-body" id="task_container">
                          <div class="dataTable_wrapper company_filter_tbl">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>

                                          <th><?php echo lang('label_t_cat')?></th>
                                          <th><?php echo lang('label_t_ins_name')?></th>
                                          <th><?php echo lang('label_t_company')?></th>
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
                                    if(isset($data) && is_array($data))
                                    {
                                        foreach($data as $k=>$value)
                                        {
                                            $task_status = $value['task_status'];
                                            $color_class = "";
                                            if ($value['task_status'] == 'completed') {

                                                if (isset($value['violations']) && $value['violations']!="") {
                                                    $color_class = "violation_class";
                                                    $task_status = lang('label_unmet');
                                                } else if (isset($value['warnings']) &&  is_array($value['warnings']) && count($value['warnings']) > 0) {
                                                    $color_class = "warning_class";
                                                    $task_status = lang('label_t_warning');
                                                } else {
                                                    $task_status = lang('label_met');
                                                }
                                            } else if ($value["waiting_for_audit"]==1 && $value["task_status"]=="notstarted") {
                                                $task_status = lang('label_t_w_audit');
                                            } else if ($value['task_status'] == "on_way") {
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
                                                <td> <?php echo $value['type_name']?></td>
                                                <td>
                                                    <?php
                                                    foreach($inspectors as $Ins)
                                                    {

                                                        $insData = explode(":", $Ins);

                                                        if(isset( $insData[0]) && isset( $insData[1])){
                                                            ?>
                                                             <?php echo (isset($insData[1]) && isset($insData[2]))?"(".$insData[2].") ".$insData[1]:""?><br>
                                                            <?php
                                                        }
                                                    }?>
                                                </td>
                                                <td>
                                                    <?php
                                                    echo $value['company_name'];

                                                    ?>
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
                                                <td><?php echo $task_status?></td>
                                                
                                                  <td class="additional_notes"><?php echo (isset($value['additional_notes'])?$value['additional_notes']:"" )?></td>
                                                     
                                                     
                                                <td width="17%">

                                                    <?php

                                                    if($value['task_status']=='completed')
                                                    {
                                                        ?>
                                                        <a href="<?php echo base_url()?>admin/dst_task/result_details/<?php echo $value['list_id']?>/<?php echo $value['id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success no-border" title="Details"><i class="fa fa-eye"></i></a>
                                                        <?php
                                                    }

                                                    ?>
                                                    <a href="#" data-toggle="modal" data-target="#myModal" data-task-id="<?php echo $value['id']?>" data-list-id="<?php echo $value['list_id']?>"   class="btn btn-outline btn-primary task_result_btn no-border" title="Summary"><i class="fa fa-list-alt"></i></a>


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
                              <?php   if( (isset($to_no)) && $to_no > 0){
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
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>
      <!-- /#page-wrapper -->

  </div>


         <!-- Modal -->
         <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content summary-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title"><?php echo lang('label_t_details')?></h4>
                      </div>
                      <div class="modal-body task_detail_container">

                      </div>
                      <div class="modal-footer">
                          <button type="button" id="closeBtn" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
                          <input type='button' id='btnPrint' class="btn btn-primary pull-left" value='Print' onclick='printDiv();'>
                          <a href="#" target="_blank" class="email_receipt btn btn-primary pull-left hidden"><?php echo lang("view_receipt")?></a>


                        </div>
                  </div>
                  <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->

<div class="modal fade" id="incidentmediaModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Incident Media</h4>
            </div>
            <div class="modal-body incident_media_panel"  style="text-align: center; max-height: 500px; overflow: auto">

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

<div class="modal fade" id="driverProfileModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Driver's Profile</h4>
            </div>
            <div class="modal-body driver_profile_container">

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


<!-- Modal -->
<input type="hidden" id="zoneAssignmentID" value="">
<!-- /.modal -->


<script>


    $(document).ready(function () {


        $(".dst_task_filter").bind("change", function () {
            filterTasksForDST();
        });


        $(".export_to_excel_btn").bind("click", function () {
            exportReportToExcel();
        });

        $('body').on('click','ul.pagination>li>a',function(e){
            e.preventDefault();  // prevent default behaviour for anchor tag
            var Pagination_url = $(this).attr('href'); // getting href of <a> tag

            if(!$(this).parent().hasClass("active"))
            {
                var type = $('#type').val();
                var syn_with_vms = $('#syn_with_vms').val();
                var formdata = $('#task_filters').serialize();

                waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

                $.ajax({
                    url:Pagination_url,
                    type:'POST',
                    data:{"formdata":formdata, 'type':type, "syn_with_vms":syn_with_vms, csrf_dtcm_token:csrf_token},
                    success:function(data){

                        $('#task_container').html(data);

                        $('.record_tbl').DataTable({
                            responsive: true,
                            paging: false,
                            info:false
                        });

                        $('.specific_category').bind('click', function () {
                            filterTasksForDST();
                        })

                        $('.cancel-on-way-btn').bind('click', function () {
                           askToCancelOnWay($(this));
                        })

                        $('.task_result_btn').bind('click', function(){
                            var task_id = $(this).data('task-id');
                            var list_id = $(this).data('list-id');
                            getTaskResultDetails(task_id, list_id);


                        })

                        $('.delete_btn').bind('click', function(){
                            var id = $(this).data('id');
                            console.log(id);
                            var type = $(this).data('type');
                            var obj = $(this).parent().parent();
                            delete_obj(id, type, obj);
                        });

                        $(".freelance_driver_detail_btn").bind("click", function () {
                            var id = $(this).data("id");
                            getDriverProfileByID(id);
                        });





                        avoid_hash();

                        $(".zone-task-listing-btn").bind("click", function () {
                            var zoneAssignmentID = $(this).data("id");
                            $("#zoneAssignmentID").val(zoneAssignmentID);
                            filterTasks(zoneAssignmentID);
                            //$("#zone_id").val(zoneID).trigger("change")

                        });

                        $(".zone-summary-btn").bind("click", function () {
                            var ZoneAssignmentID = $(this).data("id");
                            getZoneAssignmentSummary(ZoneAssignmentID);

                        });


                        // $('table').addClass('table');

                        waitingDialog.hide();
                    }
                });

            }
            });

       $('.select2').select2();



        $('.ajax-dst-company-filter').select2({
            placeholder: "Select Company",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/dst_task/searchCompanyByName/",
                dataType: 'json',
                quietMillis: 100,
                data: function (term) {
                    return {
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

        $('.ajax-subvenue-filter').select2({
            placeholder: "Select Sub Venue",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/subvenues/searchSubVenueByName/",
                dataType: 'json',
                quietMillis: 100,
                data: function (term) {
                    return {
                        subvenueName: term,
                        csrf_dtcm_token:csrf_token
                    };
                },
                results: function (data) {
                    var results = [];

                    if(data.response=="success"){

                        $.each(data.data, function(index, item){
                            results.push({
                                id: item.id,
                                text: item.subVenue
                            });
                        });
                    }

                    return {
                        results: results
                    };
                }
            }
        });


       /* $('.ajax-company-filter').select2({

            ajax: {
                type: 'POST',
                url: base_url + "admin/company/searchCompanyByName/",
                dataType:'JSON',
                data: function (params) {
                    return {
                        query: params
                    };
                },
                processResults: function (data, params) {
                    return {
                        results: data.data
                    };
                }
            }
        });*/


        $('.task_result_btn').bind('click', function(){
            var task_id = $(this).data('task-id');
            var list_id = $(this).data('list-id');
            getTaskResultDetails(task_id, list_id);


        })

        $('.task_range_date').datetimepicker({ format: 'YYYY-MM-DD HH:mm'});
        $('.task_range_date').bind('blur change', function () {

            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();


            if($.trim(start_date)!="" && $.trim(end_date)!="")
            {
                filterTasksForDST();
            }
        })
    })



    function getTaskResultDetails(task_id, list_id)
    {
        $('.task_detail_container').html("");
        $.ajax({
            url: base_url + "admin/dst_task/getTaskResultDetails/",
            type: "POST",
            data: {"task_id":task_id, 'list_id':list_id, csrf_dtcm_token:csrf_token},
            success: function (data) {
               $('.task_detail_container').html(data);

               if( $("#isDSTList").val()=="yes"){
                    $(".email_receipt").removeClass("hidden");
                    $(".email_receipt").prop("href", "<?php echo base_url()?>uploads/"+task_id+".html");
                    $(".email_receipt").unbind("click");
                    $(".send-email-btn").unbind();

                    $(".send-email-btn").bind("click", function(){
                        resendEmail($(this).data("id"));
                    })

                }else {
                     $(".email_receipt").addClass("hidden");
                }

             /*  $(".email_receipt").bind("click", function () {
                   var url = $(this).attr("href");

                   window.location.href=url;
               })*/
                $('.view-media-btn').bind("click", function () {
                    var id = $(this).data("id");
                    getIncidentMedia(id);
                });
                $(".edit_contact_details").bind("click", function () {
                    showContactEditModel();

                });
                avoid_hash();

            },
            error: function () {
            }
        });
    }


    function exportReportToExcel() {
        $("#task_filters").submit();

       /* var type = $('#type').val();
        var syn_with_vms = $('#syn_with_vms').val();
        var formdata = $("#task_filters").serialize()+"&csrf_dtcm_token="+csrf_token+"&type="+type+"&syn_with_vms="+syn_with_vms+"&zoneAssignmentID="+$("#zoneAssignmentID").val()+"&current_user=dst";
        window.open(
            '<?php echo base_url()?>admin/dst_task/exportTaskResult?'+formdata,
            '_blank'
        );*/
    }


    function printDiv()
    {
        var divToPrint=document.getElementById('myModal');
        var newWin=window.open('','Print-Window');
        newWin.document.open();
       // var modelContent = divToPrint.innerHTML;
        var modelContent = $(divToPrint).clone();
        modelContent.find("button").remove();
        modelContent.find(".btn").remove();
        modelContent.find("table").css('border-collapse', 'collapse');
        modelContent.find("table").css('padding', '6px');
        modelContent.find("table").css('width', '100%');
        modelContent.find("table").css('margin-bottom', '20px');
        modelContent.find("tbody").css('box-sizing', 'border-box');
        modelContent.find("td").css("padding", "6px");
        modelContent.find("th").css("padding", "6px");
        modelContent.find("td").css("border", "1px solid #ddd");
        modelContent.find("th").css("border", "1px solid #ddd");
        modelContent.find("table").find("tr").css('padding', '5px');
        modelContent.find("a").css("text-decoration", "none");
        modelContent.find("a").css("color", "#333");
        newWin.document.write('<html><body onload="window.print()">'+modelContent.html()+'</body></html>');
        newWin.document.close();
        setTimeout(function(){newWin.close();},10);

    }
    
    function showContactEditModel(){


        var pro_name =  $("#pro_name_id").html();
        var pro_designation =  $("#pro_name_id").data("designation");
        var pro_email  =  $("#pro_email_id").html();
        var pro_contact  =  $("#pro_contact_id").html();
        var pro_contact_provider_name  =  $("#contact_provider_name").html();
        var pro_provider_designation  =  $("#provider_designation_id").data("designation");

        var proCompanyID = $("#proCompanyID").val();

        $('#company_info_form [name="pro_name"]').val(pro_name);
        $('#company_info_form [name="pro_email"]').val(pro_email);
        $('#company_info_form [name="pro_contact_no"]').val(pro_contact);
        $('#company_info_form [name="contact_designation"]').val(pro_designation);

        $('#company_info_form [name="contact_provider_name"]').val(pro_contact_provider_name);
        $('#company_info_form [name="contact_provider_designation"]').val(pro_provider_designation);
        $('#company_info_form [name="proCompanyID"]').val(proCompanyID);

        $("#updateCompanyContactInfoModel").modal("show");
    }

    function  saveProContactDetails() {

        $(".contact-detail-spin").removeClass("hidden");
        var formdata = $("#company_info_form").serialize()+"&csrf_dtcm_token="+csrf_token+"";

        $.ajax({
            url: base_url + "admin/task/updateEstProDetails/",
            type: "POST",
            data: formdata,
            success: function (data) {

                $(".contact-detail-spin").addClass("hidden");

                if(data.response =="success"){
                    $(".details-response-msg").removeClass("alert-danger hidden");
                    $(".details-response-msg").addClass("alert-success");
                    $(".details-response-msg").html("Pro contact details updated successfully");

                    $("pro_name_title").html(data.name_title);
                    $("pro_name_id").html(data.pro_name);
                    $("pro_email_title").html(data.email_title);
                    $("pro_email_id").html(data.pro_email);
                    $("pro_contact_title").html(data.contact_title);
                    $("pro_contact_id").html(data.pro_contact_no);
                    $("contact_provider_name").html(data.contact_provider_name);
                    $("provider_designation_id").html(data.contact_provided_by);
                }else {
                    $(".details-response-msg").removeClass("alert-success hidden");
                    $(".details-response-msg").addClass("alert-danger");
                    $(".details-response-msg").html(data.msg);
                }


                setTimeout(function () {
                    $("#updateCompanyContactInfoModel").modal("hide");
                    $(".details-response-msg").addClass("hidden");
                }, 2000);

                avoid_hash();

            },
            error: function () {
            }
        });

    }

    function resendEmail(taskID) {


        var extraEmail = $("#extra_resent_email").val();

        if(extraEmail!=""){
            var emails = extraEmail.split(',');
            var email_flag = true;
            for (i = 0; i < emails.length; i++) {
                if(!validateEmail(emails[i].trim())) {
                    email_flag= false;
                }
            }
            if (!email_flag) {
                var box = bootbox.alert("Please enter valid email address.");
                setTimeout(function() {
                    box.modal('hide');
                }, 3000);
                return false;
            }
        }


        waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

        $.ajax({
            url: base_url + "admin/send_emails_controller/sendViolationEmailToEstablishment/",
            type: "POST",
            data: {"taskID":taskID, "extraEmail":extraEmail,"csrf_dtcm_token":csrf_token},
            success: function (data) {

                waitingDialog.hide();
                $("#extra_resent_email").val("");

                if(data.response=="success"){

                    var box = bootbox.alert("Email resent successfully");

                    $(".email-sent-flag").removeClass("danger");
                    $(".email-sent-flag").addClass("success");

                }else {
                    var box = bootbox.alert("Pro email not not");
                    $(".email-sent-flag").removeClass("success");
                    $(".email-sent-flag").addClass("danger");
                }
                setTimeout(function() {
                    // be careful not to call box.hide() here, which will invoke jQuery's hide method
                    box.modal('hide');
                }, 3000);

            },
            error: function () {
            }
        });


    }
    /*
    * DST methods
    * */



</script>

