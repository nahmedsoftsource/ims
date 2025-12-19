<style>
    .violation_class {
        background-color: #f7dcdc !important;
    }

    .warning_class {
        background-color: #f0e1ae !important;
    }

    .margin-class-btn{
        margin-right: 10px;
    }
</style
<div id="wrapper">

    <!-- Navigation -->
    <?php echo (isset($left_navigation))?$left_navigation:""; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_dst_summary_report')?></h1>
            </div>


            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->

        <div class="row clearfix">
            <form id="task_report_filters" method="post">
                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                <div class="col-lg-3">
                    <select name="activityCodeID"  id="activityCodeID" class=" select2 dst_task_report_filter"  data-placeholder="<?php echo lang('label_all_ac')?>">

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
                    <select name="classification"  id="classification" class=" select2 dst_task_report_filter"  data-placeholder="<?php echo lang('label_classification')?>">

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
                    <input class="ajax-dst-company-filter dst_task_report_filter" name="companyID"  id="companyID" placeholder="<?php echo lang('label_t_all_comp')?>">
                </div>




                    <div class="col-lg-3">
                        <select name="complete_result" id="complete_result" class="select2 dst_task_report_filter">
                            <option value=""><?php echo lang('label_t_all_task_res')?></option>
                            <option value="successfull"><?php echo lang('label_met')?></option>
                            <!--<option value="warning" ><?php /*echo lang('label_t_warning')*/?></option>-->
                            <option value="violation"><?php echo lang('label_unmet')?></option>
                            <option value="unfinished"><?php echo lang('label_t_incomplete')?></option>

                        </select>
                    </div>

                    <div class="col-lg-3">
                        <select name="classificationCategoryID" id="classificationCategoryID" class="select2 dst_task_report_filter">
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








                <div class="col-lg-3 license_task">
                    <input type="text"  name="license_no"  id="license_no" value="" class="form-control dst_search_by_ref_license_no" placeholder="<?php echo lang('label_t_license_no')?>">
                </div>

                    <div class="col-lg-3">
                        <input type="text"  name="start_date" id="start_date" value="<?php echo (isset($selectedDate) && $selectedDate!="")?$selectedDate." 00:00":""?>" class="form-control task_range_date" placeholder="<?php echo lang('label_t_s_date_c')?>">
                    </div>
                    <div class="col-lg-3">
                        <input type="text"  name="end_date" id="end_date" value="<?php echo (isset($selectedDate) && $selectedDate!="")?$selectedDate." 23:59":""?>" class="form-control task_range_date" placeholder="<?php echo lang('label_t_e_date_c')?>">
                    </div>
                    <div class="col-lg-3">
                        <input type="text"  name="reference_no" id="reference_no" value="" class="form-control dst_search_by_ref_license_no" placeholder="<?php echo lang('label_vms_reference_no')?>">
                    </div>





                <div class="col-lg-4">
                    <select name="inspector[]"  id="inspector_listing" class=" select2 dst_task_report_filter" multiple data-placeholder="<?php echo lang('label_t_all_ins')?>">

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
                <div class="col-lg-4">
                    <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate dst-filter-loader spin  hidden" style="margin-top: 6px;"></span>

                    <a href="#" class="btn btn-success btn-outline export_to_excel_btn pull-right margin-class-btn" ><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>
                    <a href="#"  class="btn btn-primary btn-success clear_dst_report_filters pull-right  margin-class-btn hidden"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>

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
                        <div class="flot-chart-content" id="no-of-task-per-classification" ></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>

            <div class="col-lg-6">
                <div class="panel panel-default" >
                    <div class="panel-heading">
                       <?php echo lang("label_summary_no_of_tasks_type")?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body text-center">
                        <div class="flot-chart-content" id="no-of-tasks-per-classification" ></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>


     </div>






        <!-- /#page-wrapper -->




    </div>
    <script src="<?php echo base_url()?>bower_components/raphael/raphael-min.js"></script>
    <script src="<?php echo base_url()?>bower_components/morrisjs/morris.min.js"></script>

    <script src="<?php echo base_url()?>bower_components/js/fusioncharts.js"></script>
    <script src="<?php echo base_url()?>bower_components/js/fusioncharts.charts.js"></script>


    <script>
        $(document).ready(function(){

            drawDSTSummaryReportForAdmin();

            $(".export_to_excel_btn").bind("click", function () {
                exportReportToExcel();
            });

            $(".clear_dst_report_filters ").bind("click", function () {
                $('#task_report_filters')[0].reset();
                $(".select2").select2("val", "");
                $(".ajax-dst-company-filter").find("span").html("All Companies");
                drawDSTSummaryReportForAdmin();
            });
            $('.select2').select2();
            $('.ajax-dst-company-filter').select2({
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

            $('.task_range_date').datetimepicker({ format: 'YYYY-MM-DD HH:mm'});
            $('.task_range_date').bind('blur change', function () {

                var start_date = $('#start_date').val();
                var end_date = $('#end_date').val();


                if($.trim(start_date)!="" && $.trim(end_date)!="")
                {
                    drawDSTSummaryReportForAdmin();
                }
            });

            $(".dst_task_report_filter").bind("change", function () {
                drawDSTSummaryReportForAdmin();
            });

            $('.dst_search_by_ref_license_no').bind('keyup keypress blur change', function(){
                var query = $(this).val();
                drawDSTSummaryReportForAdmin();

            });
        });

        function exportReportToExcel() {
            var formdata = $("#task_report_filters").serialize()+"&csrf_dtcm_token="+csrf_token;
            window.open(
                '<?php echo base_url()?>admin/export_report/exportDSTSummaryReportForDSTAdmin?'+formdata,
                '_blank' // <- This is what makes it open in a new window.
            );
        }

    </script>