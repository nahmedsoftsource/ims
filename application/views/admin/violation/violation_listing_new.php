<style>
    .violation_class {
        background-color: #f7dcdc !important;
    }

    .warning_class {
        background-color: #f0e1ae !important;
    }

</style

<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_vw_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <form id="violation_form" name="violation_form" method="post" action="<?php echo base_url()?>admin/export_report/exportViolationHistory" target="_blank">
                          <div class="col-lg-3 license_task">
                              <input class="ajax-company-filter violation_filter" name="company_id"  id="company_id" placeholder="<?php echo lang('label_t_all_comp')?>">
                          </div>
                              <?php

                              if(isset($drivers)){
                              ?>
                              <div class="col-lg-3 freelance_driver_conatiner  hidden">
                                  <select name="driverID"  class=" select2 violation_filter">
                                      <option value=""><?php echo lang('label_freelance_driver')?></option>
                                      <?php
                                      foreach ($drivers as $driver) {
                                          ?>
                                          <option value="<?php echo $driver['id']?>"><?php echo $driver['fullName']?></option>
                                      <?php } ?>
                                  </select>

                              </div>
                              <?php
                              }?>

                           <div class="col-lg-3">
                              <input class="ajax-violation-filter violation_filter" name="violationID"  id="violationID" placeholder="<?php echo lang('label_mv_title')."/".lang('label_mv_code')?>">
                          </div>
                           <div class="col-lg-3">
                                  <select name="inspectorID"  id="inspectorID" class="select2 violation_filter">
                                      <option value=""><?php echo lang('label_t_all_ins')?></option>
                                      <?php
                                      foreach ($inspectors as $inspector) {
                                          ?>
                                          <option value="<?php echo $inspector['id']?>"><?php echo $inspector['first_name']." ".$inspector['last_name']?></option>
                                      <?php } ?>
                                  </select>
                              </div>
                              <div class="col-lg-3">
                                  <select class="select2 violation_filter" name="categoryID" id="categoryID">
                                      <option value=""><?php echo lang("label_summary_checklist")?></option>
                                      <?php

                                      foreach ($checklist as $list)
                                      {
                                          ?>
                                          <option value="<?php echo $list["id"]?>"><?php echo $list["list_title"]?></option>
                                          <?php
                                      }
                                      ?>
                                  </select>

                              </div>
                              <br clear="all">
                              <br clear="all">


                              <div class="col-lg-3" >
                                  <div class='input-group date' id='datetimepicker6'>
                                      <input type='text' class="form-control violation_filter" id="start_date"
                                             name="start_date" value="" placeholder="<?php echo lang('label_map_from_date')?>"/>
                                      <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                                  </div>

                              </div>
                              <div class="col-lg-3">

                                  <div class='input-group date' id='datetimepicker7'>
                                      <input type='text' class="form-control violation_filter" id="end_date"
                                             name="end_date" value="" placeholder="<?php echo lang('label_map_to_date')?>"/>
                                      <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                                  </div>

                              </div>

                              <?php
                              if(isset($drivers)){
                                  ?>
                                  <div class="col-lg-3">
                                      <div class="checkbox checkbox-warning checkbox-inline" style="margin-left:20px;margin-top:6px">
                                          <input id="freelance_driver_chk" type="checkbox"  autocomplete="off" value="1" name="freelance_driver_chk" class="checkbox-inline vio_freelance_driver_checkbox" >
                                          <label for="freelance_driver_chk"><?php echo lang("label_freelance_driver_name")?></label>
                                      </div>
                                  </div>
                              <?php } ?>

                              <div class="col-lg-1">

                                  <a href="#"  class="btn btn-primary btn-success clear_violation_filters hidden "><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>


                              </div>
                              <div class="col-lg-2">
                                  <a href="#" class="btn btn-success btn-outline export_to_excel_btn pull-right "><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>

                              </div>



                          </form>

                    <br clear="all">

                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" id="violation_container">
                          <div class="dataTable_wrapper violation_filter_tbl">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_vw_ins_name')?></th>
                                          <th><?php echo lang('label_vw_company')?></th>
                                          <th><?php echo lang('label_mv_title')?></th>
                                          <th><?php echo lang('label_mv_code')?></th>
                                          <th><?php echo lang('label_vw_date')?></th>
                                          <th><?php echo lang('label_action')?></th>


                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as  $k=>$value)
                                     {
                                     ?>
                                      <tr class="odd gradeX violation_class">
                                          <td width="15%" align="center"><a href="<?php echo base_url()?>admin/reports/inspector_report_details/<?php echo $value['inspector_id']?>"  data-id="<?php echo $value['inspector_id']?>"  class="inspector_details"><?php echo $value['name']?></a></td>
                                          <td><a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['company_id'] ?>"  data-id="<?php echo $value['company_id']?>"  class="company_details"><?php echo $value['company_name']?></a></td>
                                          <td><?php
                                              if($value["is_canceled"]==1){
                                                  echo "<strike>".$value['violation_name']."</strike>";
                                              }else{
                                                  echo $value['violation_name'];
                                              }
                                               ?></td>
                                          <td><?php echo $value["violation_code"]?></td>
                                          <td width="10%"><?php echo date('d-m-Y', strtotime($value['entry_datetime']));?></td>

                                          <td>
                                              <a href="#"  data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-primary vms_details_btn no-border" title="Details"><i class="fa fa-file-text"></i></a>
                                              <a href="<?php echo base_url()?>admin/violation/result/<?php echo $value['list_id']?>/<?php echo $value['task_id']?>"   class="btn btn-outline btn-success no-border" title="Task Details"><i class="fa fa-eye"></i></a>
                                              <?php
                                              if(is_array($value["media"]) && count($value["media"])>0){
                                                  ?>
                                                  <a href="#"   class="btn btn-outline  btn-primary no-border view-evidence-btn" title="View Evidence" data-id="<?php echo $value["result_id"]?>"><i class="fa fa-file-image-o"></i> </a>
                                              <?php } ?>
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
                          </div>
                                  <!--<div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing 51 to 57 of 57 entries</div></div>-->
                          <div class="col-sm-12">
                              <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                                  <?php
                                  echo $links;
                                  ?>
                              </div>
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



    <div class="modal " id="evidenceModel" tabindex="-1" role="dialog" aria-labelledby="evidenceModel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Evidence Details</h4>
                </div>
                <div  class="modal-body evidence-container">

                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->


    <!-- inspector detail modal -->
    <div class="modal " id="myModalViolationDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" >Violation Details</h4>
                </div>
                <div class="modal-body violation_details_container">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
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




    <style>
    #inspectorModel .modal-dialog, #comapnyModel .modal-dialog{
        width: 65% !important;
    }
</style>

<script>

    $(document).ready(function(){



        $('.vio_freelance_driver_checkbox').bind('click', function () {
            if($(this).is(":checked")){
                $(".license_task").addClass("hidden");
                $(".freelance_driver_conatiner").removeClass("hidden");
            }else {

                $(".freelance_driver_conatiner").addClass("hidden");
                $(".license_task").removeClass("hidden");
            }

            var Pagination_url = base_url+"admin/violation/violationRecordAjax";
            getViolationRecord(Pagination_url);

        });

        $(".clear_violation_filters ").bind("click", function () {

            $("#violation_form")[0].reset();
            $(".select2").select2("val", "");
            $(".ajax-company-filter").find("span").html("<?php echo lang("label_t_all_comp")?>")
            $(".ajax-violation-filter").find("span").html("<?php echo lang('label_mv_title')."/".lang('label_mv_code')?>")


            var Pagination_url = base_url+"admin/violation/violationRecordAjax";
            getViolationRecord(Pagination_url);
        })

        $(".violation_filter").bind("change keyup blur", function () {
            var Pagination_url = base_url+"admin/violation/violationRecordAjax";
            getViolationRecord(Pagination_url);
        });
        $(".export_to_excel_btn").bind("click", function () {
            exportReportToExcel();
        });

        $('.select2').select2();

        $('.date').datetimepicker({format: 'YYYY-MM-DD'});
        $("#datetimepicker6").on("dp.change", function (e) {
            $('#datetimepicker7').data("DateTimePicker").minDate(e.date);});


        $(".vms_details_btn").bind('click', function () {
            getViolationDetailsFromVMS($(this));
        })


        $('body').on('click','ul.pagination>li>a',function(e){
            e.preventDefault();  // prevent default behaviour for anchor tag
            var Pagination_url = $(this).attr('href'); // getting href of <a> tag

            if(!$(this).parent().hasClass("active"))
            {
                //var company_id = $("#violation_task_company_filter").val();
                getViolationRecord(Pagination_url);
            }
        });


        $('.view-evidence-btn').bind("click", function () {
            var id = $(this).data("id");
            getViolationAttachedMedia(id);

        })

        $('.ajax-company-filter').select2({
            placeholder: "Select Company",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/company/searchCompanyByName/",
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
                    if(data.response == "success")
                    {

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

        $('.ajax-violation-filter').select2({
            placeholder: "Select Company",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/violation/searchViolationByName/",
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
                    if(data.response == "success")
                    {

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

    function getViolationDetailsFromVMS(obj)
    {
        var id = obj.data("id");

        $.ajax({
            url: base_url + "admin/violation/getViolationDetailsFromVMS/",
            type: "POST",
            data: {'id':id, 'type':'violation', csrf_dtcm_token:csrf_token} ,
            success: function (data) {

                if(data.response=="success")
                {
                    var detail  = data.data;
                    var content = '';

                    if(detail.violationPayStatusId!= null && detail.violationPayStatusName!= null )
                    {
                        var violationPayStatusId= (detail.violationPayStatusId!=null)?detail.violationPayStatusId : "";
                        var violationPayStatusName = (detail.violationPayStatusName!=null)?detail.violationPayStatusName : "";
                        var violationPayStatusName_Arb = (detail.violationPayStatusName_Arb!=null)?detail.violationPayStatusName_Arb : "";
                        var appealStatusID = (detail.appealStatusID!=null)?detail.appealStatusID : "";
                        var appealStatusName =(detail.appealStatusName!=null)?detail.appealStatusName : "";
                        var appealStatusName_Arb = (detail.appealStatusName_Arb!=null)?detail.appealStatusName_Arb : "";
                        var remarks = (detail.remarks!=null)?detail.remarks : "";
                        var remarks_Arb = (detail.remarks_Arb!=null)?detail.remarks_Arb : "";

                        var inspectionStatusID = (detail.inspectionStatusID!=null)?detail.inspectionStatusID : "";
                        var inspectionStatusName = (detail.inspectionStatusName!=null)?detail.inspectionStatusName : "";
                        var inspectionStatusName_Arb = (detail.inspectionStatusName_Arb!=null)?detail.inspectionStatusName_Arb : "";


                        content = '  <table class="table table-striped table-bordered table-hover ">'
                            +' <tbody>'
                            +' <tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_isID")?></th>'
                            +' <td id="v_pay_status_id">'+inspectionStatusID+'</td>'
                            +' </tr>'
                            +'<tr class="even gradeX">'
                            +'<th><?php echo lang("label_vio_inName")?></th>'
                            +' <td id="p_status_name">'+inspectionStatusName+'</td>'
                            +' </tr>'
                            +' <tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_isNameArabic")?></th>'
                            +'<td id="p_status_name_arabic">'+inspectionStatusName_Arb+'</td>'
                            +'</tr>'
                            +' <tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_psID")?></th>'
                            +' <td id="v_pay_status_id">'+violationPayStatusId+'</td>'
                            +' </tr>'
                            +'<tr class="even gradeX">'
                            +'<th><?php echo lang("label_vio_psName")?> </th>'
                            +' <td id="p_status_name">'+violationPayStatusName+'</td>'
                            +' </tr>'
                            +' <tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_psNameArabic")?></th>'
                            +'<td id="p_status_name_arabic">'+violationPayStatusName_Arb+'</td>'
                            +'</tr>'
                            +' <tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_asID")?></th>'
                            +'<td id="appeal_status_id">'+appealStatusID+'</td>'
                            +' </tr>'
                            +' <tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_asName")?></th>'
                            +'  <td id="appeal_status_name">'+appealStatusName+'</td>'
                            +' </tr>'
                            +' <tr class="even gradeX">'
                            +'<th><?php echo lang("label_vio_asNameArabic")?></th>'
                            +' <td id="appeal_status_arabic">'+appealStatusName_Arb+'</td>'
                            +' </tr>'
                            +'<tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_remarks")?></th>'
                            +'<td  id="remarks">'+remarks+'</td>'
                            +' </tr>'
                            +'<tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_remarksArabic")?></th>'
                            +' <td id="remark_arabic">'+remarks_Arb+'</td>'
                            +'</tr>'
                            +'</tbody>'
                            +'</table>';
                    }else{
                        content = "<p>No status updated</p>";
                    }

                    $('.violation_details_container').html(content);
                    $("#myModalViolationDetails").modal("show");


                }



            },
            error: function () {
            }
        });
    }


    function getViolationRecord(Pagination_url) {

        var formdata = $("#violation_form").serialize()+"&csrf_dtcm_token="+csrf_token;
        $.ajax({
            url:Pagination_url,
            type:'POST',
            data:formdata,
            success:function(data){

                $('#violation_container').html(data);
                $('.view-evidence-btn').bind("click", function () {
                    var id = $(this).data("id");
                    getViolationAttachedMedia(id);

                });

                $('.record_tbl').DataTable({
                    responsive: true,
                    paging: false,
                    info:false
                });

                $(".vms_details_btn").bind('click', function () {
                    getViolationDetailsFromVMS($(this));
                });

                if($('#violation_form [name="violationID"]').val()!="" || $('#violation_form [name="company_id"]').val()!="" || $('#violation_form [name="inspectorID"]').val()!="" || $('#violation_form [name="categoryID"]').val()!="" || $('#violation_form [name="start_date"]').val()!="" || $('#violation_form [name="end_date"]').val()!=""){
                    $(".clear_violation_filters").removeClass("hidden");
                }else {
                    $(".clear_violation_filters").addClass("hidden");
                }

                $(".freelance_driver_detail_btn").bind("click", function () {
                    var id = $(this).data("id");
                    getDriverProfileByID(id);
                });


                avoid_hash();

                // $('table').addClass('table');
            }
        });


    }

    function exportReportToExcel() {

        var type = $('#type').val();
        var syn_with_vms = $('#syn_with_vms').val();

        $("#violation_form").submit();
        /*

        var formdata = $("#violation_form").serialize()+"&csrf_dtcm_token="+csrf_token+"&type="+type+"&syn_with_vms="+syn_with_vms;
        window.open(
            '<?php echo base_url()?>admin/export_report/exportViolationHistory?'+formdata,
            '_blank' // <- This is what makes it open in a new window.
        );

*/

    }

</script>


