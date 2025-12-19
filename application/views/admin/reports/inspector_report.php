
<style>
    .inspector_container{
        padding-left: 0px !important;
    }
    .graph_container{
        padding-right: 0px !important;
    }
    .ins_list_ul{

    }
    .list-group-item{
        padding: 6px 12px !important;
        margin-bottom: 0px !important;
    }

    .ins_label{
        font-weight: normal !important;
        font-size: 12px !important;
    }
    .select2-container{
        width: 87%;
    }
</style>
<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_ir_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row clearfix">

              <div class="col-lg-3" style="margin-left: 17px;">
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



          </div><br clear="all">



          <div class="row ">



              <div class="col-md-9 graph_container">

                  <div class="col-lg-12">
                      <div class="panel panel-default">
                          <div class="panel-heading">
                              <?php echo lang('no_of_visits_report')?>
                          </div>
                          <!-- /.panel-heading -->
                          <div class="panel-body">
                              <div class="flot-chart-content" id="inspectors-visits-report" ></div>
                          </div>
                          <!-- /.panel-body -->
                      </div>
                      <!-- /.panel -->
                  </div>

                  <div class="col-lg-12">
                      <div class="panel panel-default">
                          <div class="panel-heading">
                              <?php echo lang('on_way_g_report')?>
                          </div>
                          <!-- /.panel-heading -->
                          <div class="panel-body">
                              <div class="flot-chart-content" id="inspectors-on-way-report" ></div>
                          </div>
                          <!-- /.panel-body -->
                      </div>
                      <!-- /.panel -->
                  </div>

                  <div class="col-lg-12">
                      <div class="panel panel-default">
                          <div class="panel-heading">
                              <?php echo lang('inspectors_task_duration')?>
                          </div>
                          <!-- /.panel-heading -->
                          <div class="panel-body">
                              <div class="flot-chart-content" id="inspectors-duration-report" ></div>
                          </div>
                          <!-- /.panel-body -->
                      </div>
                      <!-- /.panel -->
                  </div>

                  <div class="col-lg-12">
                      <div class="panel panel-default">
                          <div class="panel-heading">
                              <?php echo lang('active_hours_report')?>
                          </div>
                          <!-- /.panel-heading -->
                          <div class="panel-body">
                              <div class="flot-chart-content" id="inspectors-active-inactive-report" ></div>
                          </div>
                          <!-- /.panel-body -->
                      </div>
                      <!-- /.panel -->
                  </div>

              </div>
              <div class="col-md-3 inspector_container">

                  <div class="panel panel-default">
                      <div class="panel-heading">
                          <?php echo lang('inspectors_listing')?>
                      </div>
                      <div class="panel-body">



                          <ul class="list-group">
                              <li class="list-group-item" >
                                  <input type='text' class="form-control" id="search_ins_by_name"  value="" placeholder="<?php echo lang('label_com_ins_name')?>"  onkeyup="filter(this)"/>
                              </li>

                              <li class="list-group-item" >
                                  <label><input id="checkbox-all-company" type="checkbox" class="main-select-box" > All</label>
                              </li>
                          </ul>
                          <ul class="list-group inspector-listing" id="fromList" style="overflow: auto; max-height: 723px ">

                             <?php

                             foreach($data as $value) {
                                 ?>
                                 <li class="list-group-item   " data-id="<?php echo $value['id'] ?>">
                                     <input  type="checkbox" value="<?php echo $value['id'] ?>" class="inspector-select-box" >
                                     <a href="<?php echo base_url()?>admin/reports/inspector_report_details/<?php echo $value['id'];?>"><?php echo $value['first_name'] ?></a> </li>
                                 <?php
                             }
                              ?>
                          </ul>
                      </div>
                  </div>

              </div>

          </div>




  </div>


<script src="<?php echo base_url()?>bower_components/js/fusioncharts.js"></script>
<script src="<?php echo base_url()?>bower_components/js/fusioncharts.charts.js"></script>


  <script>
     $(document).ready(function(){

         $('.inspector-listing').slimScroll({
             height: 'auto'
         });

          $('.date').datetimepicker({format: 'YYYY-MM-DD'});
          $("#datetimepicker6").on("dp.change", function (e) {
              $('#datetimepicker7').data("DateTimePicker").minDate(e.date);});

          $('.main_report_filter').bind('blur change', function () {
              var start_date = $('#start_date').val();
              var end_date = $('#end_date').val();
              if($.trim(start_date)!="" && $.trim(end_date)!="")
              {

                  getInspectorsReport();
              }
          });

          $('.inspector-select-box').bind("click", function () {
              getInspectorsReport();
          });

          $(".main-select-box").bind("click", function () {

              if($(this).is(":checked")){
                  $(".inspector-select-box").prop("checked", true);
              }else{
                  $(".inspector-select-box").attr("checked", false);

              }
              getInspectorsReport();
            })


          $('.select2').select2();
          getInspectorsReport();
      })
      function filter(element) {
          var value = $(element).val();
          $("#fromList li").each(function() {
              if ($(this).text().search(new RegExp(value, "i")) > -1) {
                  $(this).show();
              } else {
                  $(this).hide();
              }
          });
      }

  </script>
