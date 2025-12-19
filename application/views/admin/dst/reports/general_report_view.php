<?php
$classification_categories_listing = (isset($classification_categories) && is_array($classification_categories))?$classification_categories:array();
$dstListing = (isset($classification_categories) && is_array($classification_categories))?$classification_categories:array();
$dstResult = array();
for($x = 0; $x < count($dstListing) ; $x++)
{
    $dstResult[$dstListing[$x]["id"]]= array("met"=>0, "unmet"=>0);
}


?>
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
                <h1 class="page-header"><?php echo lang('label_dst_g_report_heading')?></h1>
            </div>


            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->

        <div class="row clearfix">
            <form id="dst_report_filters" method="post">
                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                <div class="col-lg-3 license_task">
                    <input class="ajax-dst-company-filter dst_task_report_filter" name="companyID"  id="companyID" placeholder="<?php echo lang('label_t_all_comp')?>">
                </div>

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





                <div class="col-lg-3">
                    <select name="complete_result" id="complete_result" class="select2 dst_task_report_filter">
                        <option value=""><?php echo lang('label_t_all_task_res')?></option>
                        <option value="successfull"><?php echo lang('label_met')?></option>
                        <option value="violation" ><?php echo lang('label_unmet')?></option>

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





                <div class="col-lg-3">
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

                <div class="col-lg-9">

                    <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate dst-filter-loader spin  hidden" style="margin-top: 6px;"></span>

                    <a href="#" class="btn btn-success btn-outline export_to_excel_btn pull-right margin-class-btn" ><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>
                    <a href="#"  class="btn btn-primary btn-success clear_dst_general_report_filters pull-right  margin-class-btn hidden"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>

                </div>

            </form>

        </div><br clear="all">
        <div class="row ">
        <!-- /.col-lg-6 -->

            <div class="col-lg-12">
                <div class="panel-body" id="dst_task_container">
                    <div class="dataTable_wrapper company_filter_tbl" style="overflow: auto">
                        <table class="table table-striped table-bordered table-hover record_tbl"  style="width: 3000px" >
                            <thead>
                            <tr>
                                <th style="width: 200px"><?php echo  lang("label_t_est_name")?></th>
                                <th><?php echo  lang("label_dst_result")?></th>
                                <?php
                                if(isset($classification_categories_listing) && is_array($classification_categories_listing) && count($classification_categories_listing) > 0)
                                {
                                  foreach ($classification_categories_listing as $dst_cat_list)
                                  {
                                      $catName = (isset($dst_cat_list["name"]))?$dst_cat_list["name"]:"";
                                      $catNameArabic = (isset($dst_cat_list["name_arabic"]))?$dst_cat_list["name_arabic"]:"";
                                   ?>
                                      <th style="width: 150px"><?php echo (isset($site_lang) && $site_lang=="english")?$catName: $catNameArabic?></th>
                                      <?php
                                  }
                                }
                                ?>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            if(isset($data) && is_array($data) && count($data) > 0)
                            {
                                foreach ($data as $dst_report)
                                {
                                 ?>
                                    <tr>
                                        <td rowspan="5"><?php
                                        if(isset($dst_report["company_name"]) && isset($dst_report["license_info"]) && isset($site_lang) && $site_lang=="english")
                                        {
                                            echo $dst_report["company_name"]." (".$dst_report["license_info"].")";
                                        }
                                        else if(isset($dst_report["company_name_arabic"]) && isset($dst_report["company_name_arabic"]))
                                        {
                                            echo  "(".$dst_report["license_info"].") ".$dst_report["company_name_arabic"];
                                        }
                                            ?></td>
                                    </tr>


                                    <tr>
                                        <td><?php echo lang("total_inspection")?></td>
                                        <?php
                                        for($a = 0; $a< count($dstListing); $a++)
                                        {
                                            ?>
                                            <td>
                                                <?php
                                                if(isset($dst_report["selected_options"]) && is_array($dst_report["selected_options"]) && count($dst_report["selected_options"]) >0)
                                                {
                                                    foreach ($dst_report["selected_options"] as $selected_option){
                                                        if(isset($selected_option["id"]) && $selected_option["id"]==$dstListing[$a]["id"])
                                                        {
                                                            echo (isset($selected_option["met"]) && isset($selected_option["unmet"]))?($selected_option["unmet"]+$selected_option["met"]):0;
                                                            $dstResult[$selected_option["id"]]["met"]+=$selected_option["met"];
                                                            $dstResult[$selected_option["id"]]["unmet"]+=$selected_option["unmet"];
                                                        }

                                                    }
                                                }

                                                ?>
                                            </td>
                                            <?php
                                        }
                                        ?>
                                    </tr>
                                    <tr>
                                        <td><?php echo lang("label_met")?></td>
                                        <?php
                                        for($a = 0; $a< count($dstListing); $a++)
                                        {
                                            ?>
                                            <td>
                                                <?php
                                                if(isset($dst_report["selected_options"]) && is_array($dst_report["selected_options"]) && count($dst_report["selected_options"]) >0)
                                                {
                                                    foreach ($dst_report["selected_options"] as $selected_option){
                                                        if(isset($selected_option["id"]) && $selected_option["id"]==$dstListing[$a]["id"])
                                                        {
                                                            echo (isset($selected_option["met"]))?($selected_option["met"]):0;
                                                        }

                                                    }
                                                }

                                                ?>
                                            </td>
                                            <?php
                                        }
                                        ?>
                                    </tr>
                                    <tr>
                                        <td><?php echo lang("label_unmet")?></td>
                                        <?php
                                        for($a = 0; $a< count($dstListing); $a++)
                                        {
                                            ?>
                                            <td>
                                                <?php
                                                if(isset($dst_report["selected_options"]) && is_array($dst_report["selected_options"]) && count($dst_report["selected_options"]) >0)
                                                {
                                                    foreach ($dst_report["selected_options"] as $selected_option){
                                                        if(isset($selected_option["id"]) && $selected_option["id"]==$dstListing[$a]["id"])
                                                        {
                                                            echo (isset($selected_option["unmet"]))?($selected_option["unmet"]):0;
                                                        }

                                                    }
                                                }

                                                ?>
                                            </td>
                                            <?php
                                        }
                                        ?>
                                    </tr>

                                    <tr>
                                        <td><?php echo lang("last_inspection")?></td>
                                        <?php
                                        for($a = 0; $a< count($dstListing); $a++)
                                        {
                                            ?>
                                            <td>
                                                <?php
                                                if(isset($dst_report["last_cat_inspection"]) && is_array($dst_report["last_cat_inspection"]) && count($dst_report["last_cat_inspection"]) >0)
                                                {
                                                    foreach ($dst_report["last_cat_inspection"] as $last_ins){
                                                        if(isset($last_ins["id"]) && $last_ins["id"]==$dstListing[$a]["id"] && isset($last_ins["LastInspection"]) && $last_ins["LastInspection"]!="")
                                                        {
                                                            $lastInspection = explode("=", $last_ins["LastInspection"]);
                                                            echo (isset($lastInspection[0]) && $lastInspection[0]!="")?$lastInspection[0]."<br>":"";
                                                            echo (isset($lastInspection[1]) && $lastInspection[1]!="")?$lastInspection[1]:"";
                                                        }

                                                    }
                                                }

                                                ?>
                                            </td>
                                            <?php
                                        }
                                        ?>
                                    </tr>



                                    <?php
                                }
                                ?>
                                <?php


                                if(isset($dstResult) && is_array($dstResult) && count($dstResult) >0)
                                {
                                    ?>
                                    <tr>

                                        <td style="border-right: none"><b><?php echo lang("label_dst_result")?></b></td>
                                        <td></td>
                                        <?php
                                        for($a = 0; $a< count($dstListing); $a++)
                                        {
                                            ?>
                                            <td>
                                                <?php

                                              foreach ($dstResult as $key=>$dst_cat_result)
                                                {
                                                    if(isset($key) && strtolower($key)==strtolower($dstListing[$a]["id"]))
                                                    {
                                                        echo  '<span style="width: 150px !important;">'.lang("total_met").': '.$dst_cat_result["met"].'</span>';
                                                        echo "<br>";
                                                        echo '<span  style="width: 150px !important;">'.lang("total_unmet").': '.$dst_cat_result["unmet"].'</span>';
                                                    }
                                                }

                                                ?>
                                            </td>
                                            <?php
                                        }
                                        ?>

                                    </tr>
                                    <?php
                                }
                                ?>

                                <?php
                            }
                            ?>

                            </tbody>
                        </table>
                    </div>

                    <div class="row">

                        <div class="col-sm-12">
                            <?php   if((isset($to_no)) && $to_no > 0){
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
                <!-- /.panel -->
            </div>
     </div>






        <!-- /#page-wrapper -->




    </div>


    <script>
        var Pagination_url="<?php echo base_url()?>admin/dst_reports/general_report_ajax/";
        $(document).ready(function(){




            $(function(){
                $('body').on('click','ul.pagination>li>a',function(e){
                    e.preventDefault();  // prevent default behaviour for anchor tag
                     var CurrentPagination_url = $(this).attr('href'); // getting href of <a> tag

                    if(!$(this).parent().hasClass("active"))
                    {
                        getDSTGeneralReport(CurrentPagination_url);
                    }
                });


            });


            $(".export_to_excel_btn").bind("click", function () {
                exportReportToExcel();
            });

            $(".clear_dst_general_report_filters ").bind("click", function () {
                $('#dst_report_filters')[0].reset();
                $(".select2").select2("val", "");
                $(".ajax-dst-company-filter").find("span").html("All Companies");
                getDSTGeneralReport(Pagination_url);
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

            $('.task_range_date').datetimepicker({ format: 'YYYY-MM-DD HH:mm'});
            $('.task_range_date').bind('blur change', function () {

                if($.trim($('#start_date').val())!="" && $.trim($('#end_date').val())!="")
                {
                    getDSTGeneralReport(Pagination_url);
                }
            });

            $(".dst_task_report_filter").bind("change", function () {
                getDSTGeneralReport(Pagination_url);
            });

            $('.dst_search_by_ref_license_no').bind('keyup keypress blur change', function(){
                getDSTGeneralReport(Pagination_url);

            });
        });

        function exportReportToExcel() {
            var formdata = $("#dst_report_filters").serialize()+"&csrf_dtcm_token="+csrf_token;
            window.open(
                '<?php echo base_url()?>admin/export_report/exportDSTGeneralReport?'+formdata,
                '_blank' // <- This is what makes it open in a new window.
            );
        }

        function getDSTGeneralReport(Pagination_url) {


            if( xhr != null ) {
                xhr.abort();
                xhr = null;
            }


           $(".dst-filter-loader").removeClass("hidden");


            var formdata =  $("#dst_report_filters").serialize()+"&csrf_dtcm_token="+csrf_token+"";
            xhr  = $.ajax({
                url:Pagination_url,
                type:'POST',
                data:formdata,
                success:function(data){

                    $('#dst_task_container').html(data);
/*
                    $('.record_tbl').DataTable({
                        responsive: true,
                        paging: false,
                        info:false
                    });*/
                    avoid_hash();


                    if($("#activityCodeID").val()!="" || $("#classification").val()!="" || $("#companyID").val()!=""   || $("#license_no").val()!=""  || $("#start_date").val()!="" || $("#end_date").val()!="" || $("#reference_no").val()!=""  || $("#inspector_listing").val()!= null || $("#complete_result").val()!= ""  )
                    {
                        $(".clear_dst_general_report_filters").removeClass("hidden")
                    }else
                    {
                        $(".clear_dst_general_report_filters").addClass("hidden")
                    }

                    setTimeout(function () {
                        $(".dst-filter-loader").addClass("hidden");
                    }, 1000);

                }
            });

        }

    </script>