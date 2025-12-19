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
                <h1 class="page-header"><?php echo $data["name"]. "'s ".lang('label_ind_ins_report')?></h1>
            </div>


            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->



        <div class="row clearfix">
            <div class="col-lg-3">
                <div class='input-group date' id='datetimepicker6'>
                    <input type='text' class="form-control main_report_filter" id="start_date"
                           name="start_date" value="" placeholder="<?php echo lang('label_ins_inactive_sdate')?>"/>
                    <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                </div>

            </div>
            <div class="col-lg-3">

                <div class='input-group date' id='datetimepicker7'>
                    <input type='text' class="form-control main_report_filter" id="end_date"
                           name="end_date" value="" placeholder="<?php echo lang('label_ins_inactive_edate')?>"/>
                    <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                </div>

            </div>
            <div class="col-md-6 ">
                <a href="#" class="btn btn-success pull-right" onclick="history.back(-1)"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>
            </div>
        </div><br clear="all">
        <div class="row ">
        <!-- /.col-lg-6 -->

        <div class="col-lg-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <?php echo lang('label_ir_status_report')?>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body text-center">
                    <div class="flot-chart-content" id="ind-inspectors-tasks-report" ></div>
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
        </div>
            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <?php echo lang('label_ins_active_in_active')?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body text-center">
                        <div class="flot-chart-content" id="ind-inspectors-status-report" ></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>





     </div>
        <div class="row ">
            <!-- /.col-lg-6 -->



            <div class="col-lg-6">
                <div class="panel panel-default" style="height: 500px">
                    <div class="panel-heading">
                        <?php echo lang('label_visits_report')?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body text-center">
                        <div class="flot-chart-content" id="ind-inspectors-visits-report" ></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>

            <div class="col-lg-6">
                <div class="panel panel-default" style="height: 500px">
                    <div class="panel-heading">
                        <?php echo lang('label_3ts')?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="panel-group" id="accordion">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <span class="glyphicon glyphicon-minus"></span>
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">On My Way </a>
                                        <span class="pull-right avg_way_time"> Avg Time(4 hours)</span>
                                    </h4>
                                </div>
                                <div id="collapseOne" class="panel-collapse collapse in">
                                    <div class="panel-body task_on_way_cont" style="max-height: 300px; overflow: auto">
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <span class="glyphicon glyphicon-plus"></span>
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">Task Performed</a>
                                        <span class="pull-right avg_performed_time"> Avg Time(4 hours)</span>
                                    </h4>
                                </div>
                                <div id="collapseTwo" class="panel-collapse collapse">
                                    <div class="panel-body task_performace_cont" style="max-height: 300px; overflow: auto">
                                    </div>
                                </div>
                            </div>
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <span class="glyphicon glyphicon-plus"></span>
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseThree"><?php echo lang("label_ins_active_flt")?></a>
                                        <span class="pull-right avg_active_inactive"></span>

                                    </h4>
                                </div>
                                <div id="collapseThree" class="panel-collapse collapse">
                                    <div class="panel-body avg_daily_status" style="max-height: 300px; overflow: auto">

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>



         </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 ><?php echo lang('label_ins_task')?></h4>
                        <div class="row clearfix">
                            <form id="task_report_form"  method="post">
                                <input type="hidden" name="inspector_id" value="<?php echo $inspector_id?>">
                                <div class="col-lg-3">
                                    <select name="task_status"  class="select2 report_filter">
                                        <option value=""><?php echo lang('label_com_task_status')?></option>
                                        <option value="unfinished" ><?php echo lang('label_t_incomplete')?></option>
                                        <option value="notstarted" ><?php echo lang('label_com_pending')?></option>
                                        <option value="completed"><?php echo lang('label_com_completed')?></option>
                                    </select>
                                </div>
                                <div class="col-lg-3">
                                    <input class="ajax-company-filter report_filter" name="company"  placeholder="<?php echo lang('label_t_all_comp')?>">

                                </div>



                            </form>



                        </div>

                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="dataTable_wrapper inspector_filter_tbl">
                            <table class="table table-striped table-bordered table-hover record_tbl" >
                                <thead>
                                <tr>
                                    <th><?php echo lang('label_ins_list_title')?></th>
                                    <th><?php echo lang('label_company_freelance')?></th>
                                    <th><?php echo lang('label_ins_date')?></th>
                                    <th><?php echo lang('label_ins_status')?></th>



                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                foreach($tasks as $k=>$value)
                                {

                                    $task_status = $value['task_status'];
                                    $color_class = "";
                                    if ($value['task_status'] == 'completed') {
                                        if (isset($value['violations']) && ($value['violations'])!="") {
                                            $color_class = "violation_class";
                                            $task_status = lang('label_t_violation');
                                        } else {
                                            $task_status = lang('label_t_pass');
                                        }
                                    } else if ($value["waiting_for_audit"]==1) {
                                        $task_status = lang('label_t_w_audit');
                                    } else if ($value['task_status'] == "on_way") {
                                        $task_status = lang('label_t_on_way');
                                    } else if ($value['task_status'] == "notstarted") {
                                        $task_status = lang('label_t_not_started');
                                    }else if ($value['task_status'] == "unfinished") {
                                        $task_status = lang('label_t_incomplete');
                                    }


                                    ?>
                                    <tr class="odd gradeX">

                                        <td><?php echo $value['list_title']?></td>
                                        <td>
                                            <?php
                                            if(isset($value["driverName"]) && $value["driverName"]!="")
                                            {
                                            ?>
                                                <a href="#" class="freelance_driver_detail_btn" data-id="<?php echo $value["driverID"]?>"><?php echo $value['driverName']?></a>

                                                <?php
                                            }else
                                            {
                                            ?>
                                                <a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['company_id']?>"><?php echo $value['company_name']?></a>
                                                <?php
                                            }
                                            ?>
                                        </td>


                                        <td><?php
                                            if($value["task_status"]=="unfinished" || $value["task_status"]=="completed"){
                                                echo date("Y-m-d h:i a", strtotime($value['started_time']));
                                            }else{
                                                echo date("Y-m-d h:i a", strtotime($value['due_date']));
                                            }
                                            ?></td>
                                        <td><?php echo $task_status?></td>



                                    </tr>
                                    <?php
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
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">

                        <h4 ><?php echo lang('label_ins_vio_report')?></h4>
                        <div class="row clearfix">
                            <div class="col-lg-3">
                                <input class="ajax-company-filter report_violation_filter" name="company_id" id="company_id"  placeholder="<?php echo lang('label_t_all_comp')?>">

                            </div>
                        </div>

                        <br clear="all">

                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="dataTable_wrapper violation_filter_tbl">
                            <table class="table table-striped table-bordered table-hover record_tbl" >
                                <thead>
                                <tr>
                                    <th  ><?php echo lang('label_company_freelance')?></th>
                                    <th><?php echo lang('label_ins_vio_name')?></th>

                                    <th  ><?php echo lang('label_ins_date')?></th>



                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                foreach($violations as  $k=>$value)
                                {
                                    $color_class = "violation_class";

                                    ?>
                                    <tr class="odd gradeX <?php echo $color_class?>">
                                        <td style="width: 30% !important;">
                                            <?php
                                            if(isset($value["driverName"]) && $value["driverName"]!="")
                                            {
                                                ?>
                                                <a href="#" class="freelance_driver_detail_btn" data-id="<?php echo $value["driverID"]?>"><?php echo $value['driverName']?></a>

                                                <?php
                                            }else
                                            {
                                                ?>
                                                <a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['company_id']?>"><?php echo $value['company_name']?></a>
                                                <?php
                                            }
                                            ?>
                                            <!--<a href="<?php /*echo base_url()*/?>admin/reports/company_report_details/<?php /*echo $value['company_id']*/?>"  data-id="<?php /*echo $value['company_id']*/?>"  class="company_details"><?php /*echo $value['company_name']*/?></a>-->
                                        </td>
                                        <td><?php  echo $value['violation_name']; ?></td>
                                        <td style="width: 25% !important;"><?php echo date('Y-m-d h:i A', strtotime($value['completed_date']));?></td>

                                    </tr>
                                    <?php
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
    <input type="hidden" name="inspector_id" id="inspector_id" value="<?php echo $inspector_id?>">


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


    <script src="<?php echo base_url()?>bower_components/js/fusioncharts.js"></script>
    <script src="<?php echo base_url()?>bower_components/js/fusioncharts.charts.js"></script>
    <script>
        $(document).ready(function(){

            $(".freelance_driver_detail_btn").bind("click", function () {
                var id = $(this).data("id");
                getDriverProfileByID(id);
            });


            getInspectorGeneralReport();
            $('.date').datetimepicker({format: 'YYYY-MM-DD'});
            $("#datetimepicker6").on("dp.change", function (e) {
                $('#datetimepicker7').data("DateTimePicker").minDate(e.date);});

            $('.main_report_filter').bind('blur change', function () {
                var start_date = $('#start_date').val();
                var end_date = $('#end_date').val();
                if($.trim(start_date)!="" && $.trim(end_date)!="")
                {

                    getInspectorGeneralReport(start_date, end_date);
                    filterInspectorReport(start_date, end_date);
                    filterInspectorViolationReport(start_date, end_date);
                }
            });

            $('.select2').select2();
            $(".report_filter").bind("blur change", function () {
                filterInspectorReport('', '');
            })

            $(".report_violation_filter").bind("blur change", function () {
                filterInspectorViolationReport('', '');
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


            $('.collapse').on('shown.bs.collapse', function(){
                $(this).parent().find(".glyphicon-plus").removeClass("glyphicon-plus").addClass("glyphicon-minus");
            }).on('hidden.bs.collapse', function(){
                $(this).parent().find(".glyphicon-minus").removeClass("glyphicon-minus").addClass("glyphicon-plus");
            });
         })
    </script>