<?php
$hosInspectors = $inspectors;
?>
<style>
    .violation_class{
        background-color: #f7dcdc !important;
    }
    .warning_class{
        background-color: #f0e1ae !important;
    }

</style>
<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo $data['company_name']?>'s Report</h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->

            <div class="row clearfix">
                <div class="col-md-12 column">

                    <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/company/add_area">
                        <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                        <div class="form-group form_listing">
                            <div class="form-group">
                                <label class="col-sm-1 control-label" for="form_type"></label>
                                <div class="col-sm-4">


                                    <input class="ajax-company-filter comp_report_type" name="company_id" id="company_id"  placeholder="<?php echo lang('label_t_all_comp')?>">



                                </div>
                            </div>

                        </div>
                    </form>

                </div>
            </div>



        <div class="row individual_report" >
            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <?php echo lang('label_com_detail')?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body" style="height: 500px !important; overflow: auto">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <tbody class="ins-record-tbl">
                                <tr><th><?php echo lang('label_com_name')?></th><td><?php echo $data['company_name']?></td></tr>
                                <tr><th><?php echo lang('label_com_name_arabic')?></th><td><?php echo $data['company_name_arabic']?></td></tr>
                                <tr><th><?php echo lang('label_com_license')?></th><td><?php echo $data['license_info']?></td></tr>
                                <tr><th><?php echo lang('label_com_lid')?></th><td><?php echo $data['license_issue_date']?></td></tr>
                                <tr><th><?php echo lang('label_com_led')?></th><td><?php echo $data['license_expire_date']?></td></tr>
                                <tr><th><?php echo lang('label_com_cat')?></th><td>
                                        <?php
                                        if(isset($data["categories"]) && is_array($data["categories"]) && count($data["categories"]) > 0)
                                        {
                                          foreach($data["categories"] as $ins_category){
                                              echo $ins_category["category_name"]."<br>";
                                          }
                                        }
                                        ?>

                                    </td></tr>
                                <tr><th><?php echo lang('label_t_pro_name')?></th><td><?php echo $data['pro_name']?></td></tr>
                                <tr><th><?php echo lang('label_t_pro_email')?></th><td><?php echo $data['pro_email']?></td></tr>
                                <tr><th><?php echo lang('label_t_pro_contact')?></th><td><?php echo $data['pro_contact_no']?></td></tr>
                               <?php

                               if(isset($classification) && isset($classification["classification"]) && $classification["classification"]!="")
                               {
                                ?><tr><th><?php echo lang('label_classification')?></th><td><?php echo $classification["classification"]?></td></tr>
                                   <?php
                               }
                               ?>
                                <tr><th><?php echo lang('label_com_status')?></th>
                                    <td>
                                        <span class="company-status-box"> <?php echo ($data['is_closed']==1)?lang("status_closed"):lang("status_open") ?></span>

                                        <a href="#" target="_blank" class="mark_closed btn btn-danger pull-right hidden "><?php echo lang("mark_closed")?></a>
                                        <a href="#" target="_blank" class="mark_open btn btn-success pull-right hidden"><?php echo lang("re_open")?></a>


                                    </td></tr>

                                <tr><th><?php echo lang('label_com_location')?></th><td><a href="#" class="btn btn-primary show_map"   data-lat="<?php echo $data['latitude']?>" data-long="<?php echo $data['longitude']?>" >Check Location  </a></td></tr>



                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>

            <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <?php echo lang('label_ir_t_report')?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body" style="height: 500px !important;">
                        <div class="flot-chart-content" id="task-report-chart" style="height:300px;"></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>



        </div>
        <!-- /#page-wrapper -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 ><?php echo lang('label_ins_task')?></h4>
                        <div class="row clearfix">
                            <form id="task_report_form"  method="post">
                                <input type="hidden" name="company" value="<?php echo $company_id?>">
                                <div class="col-lg-3">
                                    <select name="inspector" id="inspector" class="select2 report_filter">
                                        <option value=""><?php echo lang('label_select_ins')?></option>
                                        <?php
                                        foreach($hosInspectors as $value)
                                        {
                                            ?>
                                            <option value="<?php echo $value['id'] ?>"  ><?php echo $value['first_name'] ?></option><?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-lg-3">
                                    <select name="task_status"  class="select2 report_filter">
                                        <option value=""><?php echo lang('label_com_task_status')?></option>
                                        <option value="unfinished" ><?php echo lang('label_t_incomplete')?></option>
                                         <option value="notstarted" ><?php echo lang('label_com_pending')?></option>
                                        <option value="completed"><?php echo lang('label_com_completed')?></option>
                                    </select>
                                </div>


                                <div class="col-lg-2">
                                    <div class='input-group date' id='datetimepicker6'>
                                        <input type='text' class="form-control report_filter" id="start_date"
                                               name="start_date" value="" placeholder="<?php echo lang('label_ins_inactive_from')?>"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                    </div>

                                </div>
                                <div class="col-lg-2">

                                    <div class='input-group date' id='datetimepicker7'>
                                        <input type='text' class="form-control report_filter" id="end_date"
                                               name="end_date" value="" placeholder="<?php echo lang('label_ins_end_date')?>"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                    </div>

                                </div>

                            </form>
                            <a href="#"  class="btn btn-primary btn-success clear_filters_for_report"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>



                        </div>

                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="dataTable_wrapper company_filter_tbl">
                            <table class="table table-striped table-bordered table-hover record_tbl_spec" >
                                <thead>
                                <tr>
                                    <th><?php echo lang('label_ins_list_title')?></th>
                                    <th><?php echo lang('label_t_ins_name')?></th>
                                    <th><?php echo lang('label_ins_due_date')?></th>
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
                                        if (isset($value['violations']) && $value['violations']="") {
                                            $color_class = "violation_class";
                                            $task_status = lang('label_t_violation');
                                        }  else {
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

                                    $inspectors =  array();
                                    $inspectors = explode(",", $value['inspectors']);

                                    ?>
                                    <tr class="odd gradeX">

                                        <td><?php echo $value['list_title']?></td>
                                        <td>
                                            <?php
                                            foreach($inspectors as $Ins)
                                            {
                                                $insData = explode(":", $Ins);
                                                if(isset($insData[0]) && isset($insData[1])){
                                                ?>
                                                <a href="<?php echo base_url()?>admin/reports/inspector_report_details/<?php echo $insData[0]?>"> <?php echo $insData[1]?></a><br>
                                                <?php
                                                }
                                            }?>
                                        </td>
                                        <td><?php echo $value['due_date']?></td>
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
                                <select name="inspector_id" id="inspector_id" class="select2 report_violation_filter">
                                    <option value=""><?php echo lang('label_select_ins')?></option>
                                    <?php
                                    foreach($hosInspectors as $value)
                                    {
                                        ?>
                                        <option value="<?php echo $value['id'] ?>"  ><?php echo $value['first_name'] ?></option><?php
                                    }
                                    ?>
                                </select>

                            </div>
                        </div>

                        <br clear="all">
                        <?php /*if(is_granted()){*/?><!--<a href="<?php /*echo base_url()*/?>admin/violation/add_violation" class="btn btn-primary  pull-right">Add Violation Code</a>
                                    <br clear="all">
                                    --><?php /*} */?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="dataTable_wrapper violation_filter_tbl">
                            <table class="table table-striped table-bordered table-hover record_tbl_spec" >
                                <thead>
                                <tr>
                                    <th ><?php echo lang('label_ins_com_name')?></th>
                                    <th><?php echo lang('label_ins_vio_name')?></th>

                                    <th ><?php echo lang('label_ins_date')?></th>



                                </tr>
                                </thead>
                                <tbody>
                                <?php
                                foreach($violations as  $k=>$value)
                                {
                                    $color_class = "violation_class";

                                    ?>
                                    <tr class="odd gradeX <?php echo $color_class?>">
                                        <td style="width: 30% !important;"><a href="#"  data-id="<?php echo $value['company_id']?>"  class="company_details"><?php echo $value['company_name']?></a></td>
                                        <td><?php  echo $value['violation_name']; ?></td>
                                        <td style="width: 15%"><?php echo date('Y-m-d h:m A', strtotime($value['completed_date']));?></td>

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

    </div>
    <input type="hidden" name="company_id" id="company_id" value="<?php echo $company_id?>">
    <input type="hidden" name="selected_company_id" id="selected_company_id" value="<?php echo $data['id']?>">
    <input type="hidden" name="selected_company_status" id="selected_company_status" value="<?php echo $data['is_closed']?>">


    <script src="<?php echo base_url()?>bower_components/raphael/raphael-min.js"></script>
    <script src="<?php echo base_url()?>bower_components/morrisjs/morris.min.js"></script>


    <script src="<?php echo base_url()?>bower_components/flot/excanvas.min.js"></script>
    <script src="<?php echo base_url()?>bower_components/flot/jquery.flot.js"></script>
    <script src="<?php echo base_url()?>bower_components/flot/jquery.flot.pie.js"></script>
    <script src="<?php echo base_url()?>bower_components/flot/jquery.flot.resize.js"></script>
    <script src="<?php echo base_url()?>bower_components/flot/jquery.flot.time.js"></script>
    <script src="<?php echo base_url()?>bower_components/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>


    <!-- Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="myModalLabel"><?php echo $data['company_name']?>'s Location</h4>
                </div>
                <div  class="modal-body" id="map-canvas" style="height: 400px"></div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <link href="<?php echo base_url()?>css/datatables/jquery.dataTables.min.css" rel="stylesheet">
    <link href="<?php echo base_url()?>css/datatables/buttons.dataTables.min.css" rel="stylesheet">
    <script src="<?php echo base_url()?>css/datatables/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url()?>css/datatables/dataTables.buttons.min.js"></script>
    <script src="<?php echo base_url()?>css/datatables/jszip.min.js"></script>
    <script src="<?php echo base_url()?>css/datatables/pdfmake.min.js"></script>
    <script src="<?php echo base_url()?>css/datatables/vfs_fonts.js"></script>
    <script src="<?php echo base_url()?>css/datatables/buttons.html5.min.js"></script>
    <script src="<?php echo base_url()?>css/datatables/buttons.print.min.js"></script>
    <script src="<?php echo base_url()?>css/datatables/buttons.colVis.min.js"></script>

    <script
            src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA5bg7RUiW07kBDupU5ItYyqCAtI5PPvLM&signed_in=false"
            async defer></script>

    <!--<script src="https://maps.googleapis.com/maps/api/js?v=3.exp"></script>-->
    <script>

        $(document).ready(function(){


            var companyStatus = $("#selected_company_status").val();


            if(parseInt(companyStatus)==1)
            {
                $(".mark_closed").addClass("hidden");
                $(".mark_open").removeClass("hidden");
            }else {
                $(".mark_closed").removeClass("hidden");
                $(".mark_open").addClass("hidden");
            }


            $(".mark_open").bind("click", function () {
                var companyID = $("#selected_company_id").val();
                var status = "open";
                changeCompanyStatus(companyID, status)

            })

            $(".mark_closed").bind("click", function () {
                var companyID = $("#selected_company_id").val();
                var status = "closed";
                changeCompanyStatus(companyID, status)

            })

            $('#datetimepicker6').datetimepicker({format: 'YYYY-MM-DD'});
            $('#datetimepicker7').datetimepicker({
                format: 'YYYY-MM-DD'

            });

            $('#datetimepicker8').datetimepicker({format: 'YYYY-MM-DD',  minDate: moment()});
            $('#datetimepicker9').datetimepicker({
                format: 'YYYY-MM-DD'


            });



            $('.select2').select2();
            $('.record_tbl_spec').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'excelHtml5',
                    'csvHtml5'

                ],
                responsive: true,
                paging: false,
                info: false
            });


            $(".report_filter").bind("blur change", function () {
                filterCompanyReport();
            })

            $(".report_violation_filter").bind("change", function () {
                filterCompanyViolationReport();
            })


            $(".clear_filters_for_report").bind("click", function () {
                $('#task_report_form')[0].reset();
                $(".select2").select2("val", "");
                $(".ajax-company-filter").find("span").html("Select Inspector")
                getCompanyGeneralReport('company', <?php echo $company_id?>);
            })


            getCompanyGeneralReport('company', <?php echo $company_id?>);
            $('.ajax-company-filter').select2({
                placeholder: "Search Company",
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


            $(".pop").on("click", function() {
                var src = $(this).data('src');
                var img_url = "<?php echo base_url()?>uploads/"+src+"";
                $('#imagepreview').attr('src', img_url); // here asign the image to the modal when the user click the enlarge link
                $('#pixModel').modal('show'); // imagemodal is the id attribute assigned to the bootstrap modal, then i use the show function
            });

            $('.show_map').bind('click', function(){
                lat = $(this).data('lat');
                lng = $(this).data('long');

                initialize(lat, lng)
            })
        })
        map = "";
        mapOptions = ""
        function initialize(lat, lng) {




            mapOptions = {
                zoom: 14,
                center: new google.maps.LatLng(parseFloat(lat), parseFloat(lng))};

            map = new google.maps.Map(document.getElementById('map-canvas'),
                mapOptions);




            var marker = new google.maps.Marker({
                position: map.getCenter(),
                map: map,
                title: "<?php echo $data['company_name']?>",
                icon: '<?php echo base_url();?>/images/building.png'
            });


            google.maps.event.addListener(map, 'center_changed', function() {
                // 3 seconds after the center of the map has changed, pan back to the
                // marker.
                window.setTimeout(function() {
                    map.panTo(marker.getPosition());
                }, 300);
            });

            google.maps.event.addListener(marker, 'click', function() {
                map.setZoom(14);
                map.setCenter(marker.getPosition());
            });
            $('#myModal').modal('show');

            $('#myModal')
                .on('shown.bs.modal',
                    function () {


                        google.maps.event.trigger(map, 'resize', {});
                        map.setCenter(mapOptions);
                    });

        }

    </script>



