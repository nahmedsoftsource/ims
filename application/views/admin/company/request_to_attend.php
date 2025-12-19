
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

                          <form id="post_form" name="post_form" method="post" enctype="multipart/form-data"  action="<?php echo base_url()?>admin/export_report/exportRequestToAttendRecords" target="_blank">
                              <div class="col-lg-3">
                                  <input class="ajax-company-filter request-to-attend-filters" name="company"  placeholder="<?php echo lang('label_t_all_comp')?>">
                              </div>

                              <div class="col-lg-3">
                                  <select name="dept_id" id="dept_id" class="request-to-attend-filters select2">
                                      <option value=""><?php echo lang('all_departments')?></option>
                                      <?php
                                      foreach($departments as $department){
                                          ?><option value="<?php echo $department["id"]; ?>"><?php echo ($site_lang=="english")?$department["department_name"]:$department["department_name_arabic"]?></option> <?php
                                      }
                                      ?>

                                  </select>
                              </div>



                              <div class="col-lg-3">
                                  <select name="created_by" id="created_by" class=" request-to-attend-filters select2">
                                      <option value=""><?php echo lang('created_by')?></option>
                                      <option value="Admin"><?php echo lang('nav_group_admin')?></option>
                                      <option value="HOS"><?php echo lang('nav_group_hos')?></option>
                                      <option value="Customer Service Team"><?php echo lang('nav_cst')?></option>
                                  </select>
                              </div>


                                  <div class="col-lg-3">

                                      <div class='input-group date' id='datetimepicker6'>
                                          <input type='text' class="form-control request-to-attend-filters date-filters" id="created_date"
                                                 name="created_date" value="" placeholder="<?php echo lang('front_created_date')?>"/>
                                          <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                      </div>



                                  </div>
                              <br clear="all">
                                  <div class="col-lg-3">
                                      <div class='input-group date ' id='datetimepicker7'>
                                          <input type='text' class="form-control request-to-attend-filters date-filters" id="date_to_attend"
                                                 name="date_to_attend" value="" placeholder="<?php echo lang('front_date_to_attend')?>"/>
                                          <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                      </div>


                                  </div>


                              <div class="col-lg-12 ">
                                  <a href="<?php echo base_url()?>admin/request_to_attend/add_request/" class="btn btn-primary  pull-right"><?php echo lang('add_request_to_attend')?></a>

                                  <a href="#" class="btn btn-success btn-outline export_to_excel_btn pull-right " style="margin-right: 15px"><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>
                                  <a href="#"  class="btn btn-primary btn-success clear-request-filters hidden pull-right " style="margin-right: 15px"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>


                              </div>
                          </form>


                          <br clear="all">

                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" id="request_container">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_rep_com_name');?></th>
                                          <th><?php echo lang('label_com_license');?></th>
                                          <th><?php echo lang('created_by');?></th>
                                          <th><?php echo lang('created_date');?></th>
                                          <th><?php echo lang('date_to_attend');?></th>
                                          <th><?php echo lang('department');?></th>
                                          <th><?php echo lang('label_rep_status');?></th>
                                          <th style="width: 60px"><?php echo lang('label_action');?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $value)
                                     {
                                         $status = "";
                                         $escalatedClass="";
                                         if($value["escalated"]==0 && $value["actioned"]==0)
                                         {
                                             $status= lang("pending");

                                         }else   if($value["escalated"]==0 && $value["actioned"]==1)
                                         {
                                             $status=lang("actioned");
                                             $escalatedClass="success";
                                         }
                                         else if($value["escalated"]==1 && $value["actioned"]==0)
                                         {
                                             $status=lang("escalated");
                                             $escalatedClass="danger";
                                         }
                                         else if($value["escalated"]==1 && $value["actioned"]==1)
                                         {
                                             $status=lang("actioned");
                                             $escalatedClass="warning";
                                         }

                                     ?>
                                         <tr class="odd gradeX <?php echo $escalatedClass?>" id="request_to_attend<?php echo $value["id"]?>">
                                             <td>
                                                 <?php
                                                 if(isset($admin_profile["role"]) && $admin_profile["role"]!="cst")
                                                 {
                                                    ?> <a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['companyID']?>"> <?php echo ($site_lang=="english")?$value['company_name']:$value['company_name_arabic'] ?></a><?php
                                                 }else{
                                                  ?><?php echo ($site_lang=="english")?$value['company_name']:$value['company_name_arabic'] ?><?php
                                                 }
                                                 ?>
                                                </td>
                                             <td>
                                                 <?php echo (isset($value["license_info"]))?$value["license_info"]:""?>
                                             </td>
                                             <td id="r<?php echo $value['id']?>">
                                                 <?php  echo $value["created_by"]."-".$value["creater"]; ?>
                                             </td>
                                             <td><?php echo date("Y-m-d h:i A", strtotime($value['entry_datetime'])); ?></td>
                                             <td><?php echo date("Y-m-d h:i A",strtotime($value['date_to_attend'])); ?></td>
                                             <td><?php  echo ($site_lang=="english")?$value['department_name']:$value['department_name_arabic']; ?></td>
                                             <td id="request-status<?php echo $value["id"]?>" data-escalated-value="<?php echo $value["escalated"]?>"><?php echo $status;?> </td>
                                             <td>
                                                 <a href="#" data-id="<?php echo $value['id']?>"  data-status="<?php echo strtolower($status)?>"  class="btn btn-outline btn-primary no-border request-details-btn" title="<?php echo lang("label_detail")?>"><i class="fa fa-list-alt"></i></a>
                                                 <?php
                                                 if($value["actioned"]==0){
                                                     ?>
                                                     <a href="#" data-id="<?php echo $value['id']?>"  data-escalated-value="<?php echo $value["escalated"]?>"  class="btn btn-outline btn-success no-border request-actioned-btn" title="<?php echo lang("mark_actioned")?>"><i class="fa fa-arrow-right"></i></a>
                                                     <?php
                                                 }
                                                 ?>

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

    <div class="modal" tabindex="-1" role="dialog" id="testModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Modal body text goes here.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary">Save changes</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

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

    <script>
        var Pagination_url = "<?php echo base_url()?>admin/request_to_attend/requestToAttendListingAjax";
        $(document).ready(function () {

            bindRequestToAttendFilters();
            $(function(){
                $('body').on('click','ul.pagination>li>a',function(e){
                    e.preventDefault();  // prevent default behaviour for anchor tag
                    Pagination_url = $(this).attr('href'); // getting href of <a> tag

                    if(!$(this).parent().hasClass("active"))
                    {
                        getRequestToAttendListing(Pagination_url)
                    }
                });
            });
            $(".request-to-attend-filters").bind("change", function () {
                getRequestToAttendListing(Pagination_url)
            });
            $('.date-filters').bind('blur change', function () {
                if($(this).val()!="")
                {
                    getRequestToAttendListing(Pagination_url);
                }
            });
            $(".clear-request-filters").bind("click", function () {
               $("#post_form")[0].reset();
                $(".select2").select2("val", "");
                $(".ajax-company-filter").find("span").html("All Companies");
                getRequestToAttendListing(Pagination_url);
            });

            $(".export_to_excel_btn").bind("click", function () {
                exportReportToExcel();
            });


            $('.date').datetimepicker({ format: 'YYYY-MM-DD'});
            $(".select2").select2();
            $('.ajax-company-filter').select2({
                placeholder: "<?php echo lang("select_est")?>",
                allowClear: true,
                ajax: {
                    type: 'POST',
                    url: base_url + "admin/request_to_attend/searchCompanyByName/",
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
        })


        function  getRequestToAttendListing(Pagination_url) {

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
                    bindRequestToAttendFilters();
                    avoid_hash();

                    // $('table').addClass('table');
                }
            });

        }
        function bindRequestToAttendFilters() {


            $(".request-details-btn").unbind("click");
            $(".request-actioned-btn").unbind("click");
            $(".escalate-request-btn").unbind("click");
            $(".notes-btn").unbind("click");
            $(".add-notes-btn").unbind("click");
            $(".escalate-btn").unbind("click");

            $(".request-details-btn").bind("click", function () {
                getRequestToAttendSummary($(this).data("id"), $(this).data("status"));
            });

            $(".request-actioned-btn").bind("click", function () {
                markRequestToAttendAsActioned($(this));
            });

            $(".escalate-request-btn").bind("click", function () {
                escalateRequestToAttend($(this));
            });

            $(".notes-btn").bind("click", function () {
                getEscalateRequestToAttendNotes();
            });

            $(".add-notes-btn").bind("click", function () {
                addNotesToRequestToAttend();
            });
            $(".escalate-btn").bind("click", function () {
                $("#requestToAttendModel").modal("hide");
                setTimeout(function () {
                    $("#escalate_notes").val("");
                    $("#escalateRequestModel").modal("show");
                }, 200)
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


    </script>
