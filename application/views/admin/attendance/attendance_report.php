<style>

    .current{
        z-index: 2 !important;
        color: #fff !important;
        cursor: default !important;
        background-color: #337ab7 !important;
        border-color: #337ab7 !important;
    }

    .paginate_button{

        font-family: 'DroidArabicKufi',Helvetica,Arial,sans-serif;
        font-size: 12px;

        margin-left: 0;
        border-top-left-radius: 4px;
        border-bottom-left-radius: 4px;

        position: relative;
        padding: 6px 12px;
        line-height: 1.42857143;
        color: #337ab7;
        text-decoration: none;
        background-color: #fff;
        border: 1px solid #ddd;
        cursor: pointer;
    }

    .select2-container-multi .select2-choices{
        border-radius: 4px !important;
    }

</style>
<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_heading')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->

        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">

                        <form id="attendence_form" name="ins_form" method="post" enctype="multipart/form-data">





                            <div class="inactive_ranger ">
                                <div class="col-lg-3">

                                    <div class='input-group date' id='datetimepicker6'>
                                        <input type='text' class="form-control inactive_range report_filter" id="inactive_from"
                                               name="inactive_from"  placeholder="<?php echo lang('label_ins_inactive_from')?>" value="<?php echo date('Y-m-d', time())?>"/>
                                        <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                    </div>



                                </div>
                                <div class="col-lg-3">
                                    <div class='input-group date' id='datetimepicker7'>
                                        <input type='text' class="form-control inactive_range report_filter" id="inactive_to"
                                               name="inactive_to" placeholder="<?php echo lang('label_ins_inactive_to')?>" value="<?php echo date('Y-m-d', time())?>"/>
                                        <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                    </div>


                                </div>




                            </div>
                            <div class="col-lg-4">

                                <select name="inspector[]"  class=" select2 report_filter" multiple data-placeholder="<?php echo lang('label_t_all_ins')?>">
                                    <?php
                                    foreach ($inspectors as $inspector) {
                                        ?>
                                        <option value="<?php echo $inspector['id']?>"><?php echo $inspector['first_name']." ".$inspector['last_name']?></option>
                                    <?php } ?>
                                </select>

                            </div>

                            <div class="col-lg-1" style=" margin: 0px; padding-left: 16px;">
                                <a href="#"  class="btn btn-primary btn-success clear_report_filters hidden"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>



                            </div>
                        </form>


                        <br clear="all">
                    </div>
                    <!-- /.panel-heading -->
                    <br clear="all">
                   <div class="col-md-12">
                       <a href="#" class="btn btn-success btn-outline export_to_excel_btn"><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>

                   </div>

                    <div class="panel-body">
                        <div  id="inspector_container">

                            <div class="dataTable_wrapper inspector_filter_tbl">

                                <table class="table table-striped table-bordered table-hover attendance_record_tbl" >
                                    <thead>
                                    <tr >
                                        <th><?php echo lang('label_ins_name')?></th>
                                        <th style="width: 55px"><?php echo lang('label_date')?></th>
                                        <th><?php echo lang('label_active_time')?></th>
                                        <th><?php echo lang('label_ins_inactive_time')?></th>
                                        <th><?php echo lang('label_first_task')?></th>
                                        <th><?php echo lang('label_last_task')?></th>
                                        <th><?php echo lang('label_active_hours')?></th>
                                        <th><?php echo lang('label_inactive_hours')?></th>
                                        <th><?php echo lang('label_completed_tasks')?></th>
                                        <th><?php echo lang('label_action')?></th>


                                        <!--<th><?php /*echo lang('label_action')*/?></th>-->
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php
                                    foreach($data as $value)
                                    {
                                        ?>
                                        <tr class="odd gradeX">
                                            <td><?php echo $value['first_name']?></td>
                                            <td><?php echo ($value['date']!="")?$value['date']:""?></td>
                                            <td><?php echo ($value['active']!="") ?date("h:i A", strtotime($value['active'])):""?></td>
                                            <td><?php echo ($value['inactive']!="") ?date("h:i A", strtotime($value['inactive'])):""?> </td>
                                            <td><?php echo ($value['task_started']!="") ?date("h:i A", strtotime($value['task_started'])):""?></td>
                                            <td><?php echo ($value['task_completed']!="") ?date("h:i A", strtotime($value['task_completed'])):""?></td>
                                            <td><?php echo (isset($value["checkin"]) && $value["checkin"]!="")?gmdate("H:i:s", $value["checkin"]):""?></td>
                                            <td><?php echo (isset($value["checkout"]) && $value["checkout"]!="")?gmdate("H:i:s", $value["checkout"]):""?></td>
                                            <td><?php echo $value["performed_tasks"]?></td>
                                            <td><a href="<?php echo base_url()?>admin/task/results?date=<?php echo $value['date']?>&inspectorID=<?php echo $value["id"]?>" target="_blank" class="btn btn-outline btn-success no-border" title="Show Performed Tasks"><i class="fa fa-eye"></i></a> </td>


                                        </tr>
                                        <?php
                                    }
                                    ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>


                        <div class="col-md-12" style="padding: 0px; margin: 0px">
                            <a href="#" class="btn btn-success btn-outline export_to_excel_btn"> <i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>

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







<script>


    var waitingDialog = waitingDialog || (function ($) {
            'use strict';

            // Creating modal dialog's DOM
            var $dialog = $(
                '<div class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true" style="padding-top:15%; overflow-y:visible;">' +
                '<div class="modal-dialog modal-m">' +
                '<div class="modal-content">' +
                '<div class="modal-header"><h3 style="margin:0;"></h3></div>' +
                '<div class="modal-body">' +
                '<div class="progress progress-striped active" style="margin-bottom:0;"><div class="progress-bar" style="width: 100%"></div></div>' +
                '</div>' +
                '</div></div></div>');

            return {
                /**
                 * Opens our dialog
                 * @param message Custom message
                 * @param options Custom options:
                 * 				  options.dialogSize - bootstrap postfix for dialog size, e.g. "sm", "m";
                 * 				  options.progressType - bootstrap postfix for progress bar type, e.g. "success", "warning".
                 */
                show: function (message, options) {
                    // Assigning defaults
                    if (typeof options === 'undefined') {
                        options = {};
                    }
                    if (typeof message === 'undefined') {
                        message = 'Loading';
                    }
                    var settings = $.extend({
                        dialogSize: 'm',
                        progressType: '',
                        onHide: null // This callback runs after the dialog was hidden
                    }, options);

                    // Configuring dialog
                    $dialog.find('.modal-dialog').attr('class', 'modal-dialog').addClass('modal-' + settings.dialogSize);
                    $dialog.find('.progress-bar').attr('class', 'progress-bar');
                    if (settings.progressType) {
                        $dialog.find('.progress-bar').addClass('progress-bar-' + settings.progressType);
                    }
                    $dialog.find('h3').text(message);
                    // Adding callbacks
                    if (typeof settings.onHide === 'function') {
                        $dialog.off('hidden.bs.modal').on('hidden.bs.modal', function (e) {
                            settings.onHide.call($dialog);
                        });
                    }
                    // Opening dialog
                    $dialog.modal();
                },
                /**
                 * Closes dialog
                 */
                hide: function () {
                    $dialog.modal('hide');
                }
            };

        })(jQuery);


    $(document).ready(function(){


        $(".export_to_excel_btn").bind("click", function () {
            exportReportToExcel();
        });

        $('.attendance_record_tbl').DataTable({
            responsive: true,
            paging: true,
            info:true,
            pageLength:40,
            lengthChange:false
        });

        $('.select2').select2();

        $('.report_filter').bind('blur change keyup', function(){
            $('.clear_report_filters').removeClass("hidden");
                filterAttendanceReport();
        })



        $('.clear_report_filters').bind('click', function(){
            $('#attendence_form')[0].reset();
            $(".select2").select2("val", "");
            $('.clear_report_filters').addClass("hidden");
            filterAttendanceReport();
        })



        $('#datetimepicker6').datetimepicker({format: 'YYYY-MM-DD'});
        $('#datetimepicker7').datetimepicker({
            format: 'YYYY-MM-DD'


        });

        $('#datetimepicker8').datetimepicker({format: 'YYYY-MM-DD',  minDate: moment()});
        $('#datetimepicker9').datetimepicker({
            format: 'YYYY-MM-DD',
            minDate: moment()

        });


        $("#datetimepicker6").on("dp.change", function (e) {

            $('#datetimepicker7').data("DateTimePicker").minDate(e.date);
        });

        $("#datetimepicker8").on("dp.change", function (e) {

            $('#datetimepicker9').data("DateTimePicker").minDate(e.date);
        });

    });
    
    function filterAttendanceReport() {

        waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

        var formdata = $("#attendence_form").serialize()+"&csrf_dtcm_token="+csrf_token;

        $.ajax({
            url: base_url+"admin/Attendance/filterAttendanceReport/",
            type: "POST",
            data:formdata,
            success: function(data){
                $('#inspector_container').html(data);
                $('.attendance_record_tbl').DataTable({
                    responsive: true,
                    paging: true,
                    info:true,
                    pageLength:40,
                    lengthChange:false
                });
                avoid_hash();
                waitingDialog.hide();
            },
            error: function(){}
        });
    }

    function exportReportToExcel() {
        var formdata = $("#attendence_form").serialize()+"&csrf_dtcm_token="+csrf_token;

       // var id = $('#attendence_form [name="inspector"]').val();
        //var start_date = $('#attendence_form [name="inactive_from"]').val();
       // var end_date = $('#attendence_form [name="inactive_to"]').val();

        window.open(
            '<?php echo base_url()?>admin/Attendance/exportReport?'+formdata,
            '_blank' // <- This is what makes it open in a new window.
        );


    }
    //  google.maps.event.addDomListener(window, 'load', initialize);
</script>

