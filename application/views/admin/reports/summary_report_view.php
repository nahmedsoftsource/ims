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
                <h1 class="page-header"><?php echo lang('label_summary_heading')?></h1>
            </div>


            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->



        <div class="row clearfix">
            <form id="task_summary_form" name="task_summary_form">
            <div class="col-lg-3">
                <div class='input-group date' id='datetimepicker6'>
                    <input type='text' class="form-control date_report_filter" id="start_date"
                           name="start_date" value="" placeholder="<?php echo lang('label_ins_inactive_sdate')?>"/>
                    <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                </div>

            </div>
            <div class="col-lg-3">

                <div class='input-group date' id='datetimepicker7'>
                    <input type='text' class="form-control date_report_filter" id="end_date"
                           name="end_date" value="" placeholder="<?php echo lang('label_ins_inactive_edate')?>"/>
                    <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                </div>

            </div>
            <div class="col-lg-3">
                <select class="form-control main_report_filter" name="categoryID" id="categoryID">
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
                <div class="col-lg-3">
                    <a href="#"  class="btn btn-primary btn-success clear_summary_filters hidden"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>

                </div>
            </form>

        </div><br clear="all">
        <div class="row ">
        <!-- /.col-lg-6 -->

            <div class="col-lg-6">
                <div class="panel panel-default" >
                    <div class="panel-heading">
                       <?php echo lang("label_summary_no_of_tasks_type")?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body text-center">
                        <div class="flot-chart-content" id="no-of-tasks-per-type" ></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>



            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                       <?php echo lang("label_summary_no_of_task_cat")?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body text-center">
                        <div class="flot-chart-content" id="no-of-tasks-per-checkilist" ></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>





     </div>
        <div class="row ">
            <!-- /.col-lg-6 -->
            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Results
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body" >
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <tbody class="ins-record-tbl">
                                <tr><th style="width: 60%"><?php echo lang("label_summary_total_visits")?></th><td id="total_visits"></td></tr>
                                <tr id="totalViolationCountContainer"><th><?php echo lang("label_summary_total_violations")?></th><td id="total_violations"></td></tr>
                                <tr  id="totalUnmetCountContainer" class="hidden"><th><?php echo lang("label_unmet")?></th><td id="total_unmet_count"></td></tr>
                                <tr><th><?php echo lang("label_summary_total_isnpectors")?></th><td id="total_inspectors"></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
        </div>





        <!-- /#page-wrapper -->




    </div>

    <script src="<?php echo base_url()?>bower_components/js/fusioncharts.js"></script>
    <script src="<?php echo base_url()?>bower_components/js/fusioncharts.charts.js"></script>
    <script>
        $(document).ready(function(){
            getGeneralSummaryReport();


            $('#datetimepicker6').datetimepicker({ format: 'YYYY-MM-DD'});
            $('#datetimepicker7').datetimepicker({
                format: 'YYYY-MM-DD',
                useCurrent: false //Important! See issue #1075
            });
            $("#datetimepicker6").on("dp.change", function (e) {
                $('#datetimepicker7').data("DateTimePicker").minDate(e.date);

                if($("#start_date").val()!="" && $("#end_date").val()!="")
                {
                    getGeneralSummaryReport();
                }

            });

            $("#datetimepicker7").on("dp.change", function (e) {
                //$('#datetimepicker7').data("DateTimePicker").minDate(e.date);

                if($("#start_date").val()!="" && $("#end_date").val()!="")
                {
                    getGeneralSummaryReport();
                }

            });

            //////////
           /* $('.date').datetimepicker({format: 'YYYY-MM-DD'});
            $("#datetimepicker6").on("dp.change", function (e) {
               $('#datetimepicker7').data("DateTimePicker").minDate(e.date);
            });*/

            $('.main_report_filter').bind('change', function () {

                getGeneralSummaryReport();
            });




            $(".clear_summary_filters").bind("click", function () {
                $("#task_summary_form")[0].reset();
                getGeneralSummaryReport();
            })

         })
    </script>