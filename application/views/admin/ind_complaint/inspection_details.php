
<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation;
    ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('complaints_tasks');?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                        <!--  <h4 class="page-header"><?php /*echo lang('complaints_tasks');*/?></h4>-->
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" id="request_container">
                          <div class="dataTable_wrapper">

                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                  <tr>

                                      <th><?php echo lang('label_t_cat')?></th>
                                      <th><?php echo lang('label_t_ins_name')?></th>
                                      <th><?php echo lang('est_individual')?></th>
                                      <th><?php echo lang('label_t_license_no')?></th>

                                      <th><?php echo lang('label_t_priority')?></th>
                                      <th><?php echo lang('label_t_due_date')?></th>
                                      <th><?php echo lang('label_t_completed_date')?></th>
                                      <th><?php echo lang('status')?></th>
                                      <th><?php echo lang('label_t_result')?></th>


                                      <th><?php echo lang('label_action')?></th>
                                  </tr>
                                  </thead>
                                  <tbody>
                                  <?php
                                  if(isset($data) && is_array($data) && count($data) > 0)
                                  {
                                      foreach($data as $k=>$value) {
                                          $task_status = $value['task_status'];

                                          $task_result = "";
                                          $color_class = "";
                                          if ($value['task_status'] == 'completed') {

                                              if (isset($value['violations']) && $value['violations']!="") {
                                                  $color_class = "violation_class";
                                                  if(isset($value["is_dst_category"]) && $value["is_dst_category"]==1)
                                                  {
                                                     // $task_status = lang('label_unmet');
                                                      $task_result = lang('label_unmet');
                                                  }else
                                                  {
                                                    //  $task_status = lang('label_t_violation');
                                                      $task_result = lang('label_t_violation');
                                                  }


                                              } else if (isset($value['warnings'])    && $value['warnings'] > 0)  {
                                                  $color_class = "warning_class";
                                                 // $task_status = lang('label_t_warning');
                                                  $task_result = lang('label_t_warning');
                                              } else {


                                                  if(isset($value["is_dst_category"]) && $value["is_dst_category"]==1)
                                                  {
                                                      //$task_status = lang('label_met');
                                                      $task_result = lang('label_met');
                                                  }else
                                                  {
                                                      //$task_status = lang('label_t_pass');
                                                      $task_result= lang('label_t_pass');
                                                  }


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
                                              <td><?php echo $value['type_name']?></td>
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
                                                  if( isset($value["driverName"]) && $value["driverName"]!="" && isset($value["driverId"]) && is_numeric($value["driverId"]) && $value["driverId"] > 0)
                                                  {
                                                      ?>
                                                      <a href="#" class="freelance_driver_detail_btn" data-id="<?php echo $value["driverId"]?>"><?php echo (isset($site_lang) && $site_lang=="english")?$value['driverName']:$value['driverName_Arb'];?> </a>


                                                      <?php
                                                  }else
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
                                              <td><?php echo (isset($value['license_info']))?$value['license_info']:""?></td>
                                              <td><?php if($value['priority']==1){ echo lang('label_t_low'); }else if($value['priority']==2){ echo lang('label_t_medium');}else{ echo lang('label_t_high'); }?></td>
                                              <td><?php echo date("M d,Y h:i A", strtotime($value['due_date'])) ?></td>
                                              <td>
                                              <?php
                                              if($value['task_status']=='completed' || $value['task_status']=='unfinished'){
                                                   echo ($value['task_status']=='completed')?date("M d,Y h:i:s A", strtotime($value['completed_date'])):date('M d,Y h:i:s A', strtotime($value['started_time']));
                                              }
                                              ?>

                                              </td>
                                              <td><?php echo $task_status?></td>
                                              <td><?php echo $task_result?></td>
                                              <td>
                                                  <?php

                                                  if($value['task_status']=='completed')
                                                  {
                                                      ?>
                                                      <a href="<?php echo base_url()?>admin/task/printTaskSummary/<?php echo $value['id']?>"  class="btn btn-outline btn-success no-border" title="Print Sumamry" target="_blank"><i class="fa fa-print"></i></a>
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

    <div class="modal " id="requestToAttendModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title"><?php echo lang('label_detail');?></h4>
                          <div class="modal-body">
                              <div class="row clearfix">
                                <table class="table table-bordered">
                                    <tr>
                                        <td><b><?php echo lang("label_rep_com_name")?></b></td>
                                        <td id="establishment_bx"></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo lang("created_by")?></b></td>
                                        <td id="created_by_bx"></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo lang("created_date")?></b></td>
                                        <td id="created_date_bx"></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo lang("date_to_attend")?></b></td>
                                        <td id="attend_bx"></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo lang("department")?></b></td>
                                        <td id="depart_bx"></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo lang("additional_email")?></b></td>
                                        <td id="email_bx" style="-ms-word-break: break-all; max-width: 400px;"></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo lang("notes")?></b></td>
                                        <td id="notes_bx" style="overflow: auto; -ms-word-break: break-all; max-width: 500px;"></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo lang("label_rep_status")?></b></td>
                                        <td id="status_bx"></td>
                                    </tr>

                                </table>
                              </div>
                          </div>
                          <div class="modal-footer">

                              <a href="#" class="btn btn-success pull-left notes-btn hidden"><?php echo lang("notes")?></a>
                              <a href="#" class="btn btn-success pull-left escalate-btn hidden"><?php echo lang("escalate")?></a>
                              <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close');?></button>

                          </div>
                      </div>

                  </div>
                  <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->

    <div class="modal " id="escalateRequestModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title"><?php echo lang('escalate_request');?></h4>
                          <div class="modal-body">
                              <div class="row clearfix">
                                  <div class="form-group">

                                      <div class="col-sm-12">
                                          <textarea name="escalate_notes" id="escalate_notes" class="form-control" placeholder="<?php echo lang("escalate_notes")?>" style="margin: 0px 8px 0px 0px; height: 141px; width: 531px;"></textarea>
                                          <span class="text-danger escalate-error hidden"><?php echo lang("escalate_error")?></span>
                                      </div>
                                  </div>
                                  <br clear="all">
                                  <br clear="all">
                                  <div class="form-group">

                                      <div class="col-sm-12">
                                          <a href="#" class="btn btn-primary escalate-request-btn"><span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin"></span> <?php echo lang('escalate')?></a>


                                      </div>
                                  </div>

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

    <div class="modal " id="escalateRequestNotesModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title"><?php echo lang('escalate_request');?></h4>
                          <div class="modal-body">
                              <div class="row clearfix">
                                  <div class="col-sm-12 escalate-notes-bx">

                                  </div>
                              </div>
                              <div class="row clearfix escalate-notes-form">
                                  <div class="form-group">

                                      <div class="col-sm-12">
                                          <textarea name="escalate_request_notes" id="escalate_request_notes" class="form-control" placeholder="<?php echo lang("escalate_notes")?>" style="margin: 0px 8px 0px 0px; height: 141px; width: 531px;"></textarea>
                                          <span class="text-danger escalate-notes-error hidden"><?php echo lang("escalate_error")?></span>
                                      </div>
                                  </div>
                                  <br clear="all">
                                  <br clear="all">
                                  <div class="form-group">

                                      <div class="col-sm-12">
                                          <a href="#" class="btn btn-primary add-notes-btn"><span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin"></span> <?php echo lang('add_notes')?></a>


                                      </div>
                                  </div>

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

    <div class="modal " id="driverProfileModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
    <div class="modal " id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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


                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <input type="hidden" id="confirm_msg" value="<?php echo lang("confirm_close")?>">
    <input type="hidden" id="confirm_close_msg" value="<?php echo lang("confirm_close_msg")?>">
    <input type="hidden" id="confirm_close_success" value="<?php echo lang("confirm_close_success")?>">
    <input type="hidden" id="yes_btn" value="<?php echo lang("yes_btn")?>">
    <input type="hidden" id="no_btn" value="<?php echo lang("no_btn")?>">
    <input type="hidden" id="current_page_url" value="">
    <input type="close_error_msg" id="close_error_msg" value="<?php echo lang("close_error_msg")?>">
    <script>
        var Pagination_url = "<?php echo base_url()?>admin/ind_complaint/complaintListingAjax";
        $(document).ready(function () {

            bindCloseComplaintBtn();
            $(".freelance_driver_detail_btn").bind("click", function () {
                var id = $(this).data("id");
                getDriverProfileByID(id);
            });

            $('.task_result_btn').bind('click', function(){
                var task_id = $(this).data('task-id');
                var list_id = $(this).data('list-id');
                getTaskResultDetails(task_id, list_id);


            })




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
                $(".ajax-company-filter").find("span").html("All Companies");
                getIndividualComplaint(Pagination_url);
            });

            $(".export_to_excel_btn").bind("click", function () {
                exportReportToExcel();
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

                    if($('#post_form [name="company"]').val()=="" && $('#post_form [name="dept_id"]').val()==""  && $('#post_form [name="created_by"]').val()==""  && $('#post_form [name="created_date"]').val()=="" && $('#post_form [name="date_to_attend"]').val()==""  )
                    {
                        $(".clear-request-filters").addClass("hidden");
                    }else {
                        $(".clear-request-filters").removeClass("hidden");
                    }
                        $('.record_tbl').DataTable({
                        responsive: true,
                        paging: false,
                        info:false
                    });

                    bindCloseComplaintBtn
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


        function getTaskResultDetails(task_id, list_id)
        {
            $('.task_detail_container').html("");
            $.ajax({
                url: base_url + "admin/task/getTaskResultDetails/",
                type: "POST",
                data: {"task_id":task_id, 'list_id':list_id, csrf_dtcm_token:csrf_token},
                success: function (data) {
                    $('.task_detail_container').html(data);

                    if( $("#haveViolation").val()=="yes" || $("#isDSTList").val()=="yes") {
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

                    $(".edit-is-actioned-comments").bind("click", function () {
                        var id = $(this).data("id");
                        var comments = $("#action-comments-box").html();

                        showActionedComments(id, comments);



                    });

                    $('#is-actioned-chk').change(function() {
                        var ActionedTaskId = $(this).data("id");
                        var ActionedStatus = 0;
                        if($(this).is(":checked")){
                            ActionedStatus = 1
                        }

                        updateTaskActionedStatus(ActionedTaskId,ActionedStatus );


                    })

                    avoid_hash();

                    $('#is-actioned-chk').bootstrapToggle()

                },
                error: function () {
                }
            });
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


    </script>
