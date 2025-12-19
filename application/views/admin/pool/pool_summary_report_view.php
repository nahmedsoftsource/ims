<?php 
$today  =  date("Y-m-d", time());
$lastWeek  =  date("Y-m-d", strtotime("-1 week"));
?>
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
                <h1 class="page-header"><?php echo lang('pool_summary_report')?></h1>
            </div>


            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->



        <div class="row clearfix">
            <form id="task_summary_form" name="task_summary_form">
            <div class="col-lg-3">
                <div class='input-group date' id='datetimepicker6'>
                    <input type='text' class="form-control date_report_filter" id="start_date"
                           name="start_date" value="<?php echo $lastWeek?>" placeholder="<?php echo lang('label_task_from_date')?>"/>
                    <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                </div>

            </div>
            <div class="col-lg-3">

                <div class='input-group date' id='datetimepicker7'>
                    <input type='text' class="form-control date_report_filter" id="end_date"
                           name="end_date" value="<?php echo $today?>" placeholder="<?php echo lang('label_task_to_date')?>"/>
                    <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar"></span>
                    </span>
                </div>

            </div>
            <div class="col-lg-3">
                <select class="select2 summary-filter" id="inspector_id" name="inspector_id" >
                <option value=""><?php echo lang('label_t_all_ins')?></option>
                <?php 
                foreach ($inspectors as $inspector)
                {
                    ?>
                    <option value="<?php echo $inspector["id"]?>"><?php echo $inspector["first_name"]?></option>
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
       
        <div class="row">
            <div class="col-lg-12">
                <h4 ><?php echo lang('specific_type_summary')?></h4>
            </div>
		</div>
        
        <div class="row ">
         
        
        <!-- /.col-lg-6 -->

            <div class="col-lg-6">
                <div class="panel panel-default" >
                    <div class="panel-heading">
                       <?php echo lang("pool_daily_requests")?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body text-center">
                        <div class="flot-chart-content" id="pool-tasks-per-day" ></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>



            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                       <?php echo lang("pool_requests_summary")?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body text-center">
                        <div class="flot-chart-content" id="pool-task-summary-container" ></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>





     </div>
     <hr>
      <div class="row">
            <div class="col-lg-12">
                <h4 ><?php echo lang('everage_multiple_duration')?></h4>
            </div>
		</div>
		
        <div class="row ">
            <!-- /.col-lg-6 -->
            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                          <?php echo lang("complaint_task")?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body" >
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <tbody class="ins-record-tbl" id="complaint-summary-container">
                                <tr><th style="width: 60%"><?php echo lang("pool_total_task")?></th><td id="c_pool1"></td></tr>
                                <tr id="totalViolationCountContainer"><th><?php echo lang("pool_total_ubgrabbed")?></th><td id="c_pool2"></td></tr>
                                <tr  id="totalUnmetCountContainer" ><th><?php echo lang("pool_total_grabbed")?></th><td id="c_pool2"></td></tr>
                                <tr><th><?php echo lang("pool_total_completed")?></th><td id="c_pool4"></td></tr>
                                 <tr><th><?php echo lang("pool_average_grab_time")?></th><td id="c_pool5"></td></tr>
                                 <tr><th><?php echo lang("pool_average_ins_time")?></th><td id="c_pool6"></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
            
              <!-- /.col-lg-6 -->
            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                          <?php echo lang("subvenue_verification")?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body" >
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <tbody class="ins-record-tbl">
                                <tr><th style="width: 60%"><?php echo lang("pool_total_task")?></th><td id="s_pool1"></td></tr>
                                <tr id="totalViolationCountContainer"><th><?php echo lang("pool_total_ubgrabbed")?></th><td id="s_pool2"></td></tr>
                                <tr  id="totalUnmetCountContainer" ><th><?php echo lang("pool_total_grabbed")?></th><td id="s_pool3"></td></tr>
                                <tr><th><?php echo lang("pool_total_completed")?></th><td id="s_pool4"></td></tr>
                                 <tr><th><?php echo lang("pool_average_grab_time")?></th><td id="s_pool5"></td></tr>
                                 <tr><th><?php echo lang("pool_average_ins_time")?></th><td id="s_pool6"></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
            
        </div>


 <div class="row ">
            <!-- /.col-lg-6 -->
           
            
              <!-- /.col-lg-6 -->
            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                          <?php echo lang("hh_operator_task")?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body" >
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <tbody class="ins-record-tbl">
                                <tr><th style="width: 60%"><?php echo lang("pool_total_task")?></th><td id="op_pool1"></td></tr>
                                <tr id="totalViolationCountContainer"><th><?php echo lang("pool_total_ubgrabbed")?></th><td id="op_pool2"></td></tr>
                                <tr  id="totalUnmetCountContainer" ><th><?php echo lang("pool_total_grabbed")?></th><td id="op_pool3"></td></tr>
                                <tr><th><?php echo lang("pool_total_completed")?></th><td id="op_pool4"></td></tr>
                                <tr><th><?php echo lang("pool_average_grab_time")?></th><td id="op_pool5"></td></tr>
                                 <tr><th><?php echo lang("pool_average_ins_time")?></th><td id="op_pool6"></td></tr>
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
            getPoolGeneralSummaryReport();


		$(".select2").select2();
		
            $('#datetimepicker6').datetimepicker({ format: 'YYYY-MM-DD'});
            $('#datetimepicker7').datetimepicker({
                format: 'YYYY-MM-DD',
                useCurrent: false //Important! See issue #1075
            });
            $("#datetimepicker6").on("dp.change", function (e) {
                $('#datetimepicker7').data("DateTimePicker").minDate(e.date);

                if($("#start_date").val()!="" && $("#end_date").val()!="")
                {
                    getPoolGeneralSummaryReport();
                }

            });

            $("#datetimepicker7").on("dp.change", function (e) {
                //$('#datetimepicker7').data("DateTimePicker").minDate(e.date);

                if($("#start_date").val()!="" && $("#end_date").val()!="")
                {
                    getPoolGeneralSummaryReport();
                }

            });

            //////////
           /* $('.date').datetimepicker({format: 'YYYY-MM-DD'});
            $("#datetimepicker6").on("dp.change", function (e) {
               $('#datetimepicker7').data("DateTimePicker").minDate(e.date);
            });*/

            $('.main_report_filter').bind('change', function () {

                getPoolGeneralSummaryReport();
            });

  			$(".summary-filter").bind("change", function () {
				 getPoolGeneralSummaryReport();
            });
            



            $(".clear_summary_filters").bind("click", function () {
                $("#task_summary_form")[0].reset();
                getPoolGeneralSummaryReport();
            })

         })
    </script>