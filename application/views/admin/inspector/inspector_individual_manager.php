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
                  <h1 class="page-header"><?php echo lang('label_ins_report')?></h1>
              </div>


              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

        <?php
        if($is_report == "report")
        {
        ?>
          <div class="row clearfix">
                      <div class="col-md-12 column">

                          <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/company/add_area">
                              <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                              <div class="form-group form_listing">
                            <div class="form-group">
                                  <label class="col-sm-1 control-label" for="form_type"></label>
                                  <div class="col-sm-4">

                                      <select name="inspector_id" id="inspector_id" class="form-control ins_report_type">
                                          <option value=""><?php echo lang('label_select_ins')?></option>
                                          <?php
                                          foreach($inspectors_data as $value)
                                              {
                                           ?>
                                              <option value="<?php echo $value['id'] ?>"  <?php if($inspector_id == $value['id']){ echo "selected";}?>><?php echo $value['name'] ?></option><?php
                                          }
                                          ?>
                                      </select>


                                  </div>
                              </div>

                          </div>
                          </form>

                      </div>
                  </div>
        <?php
        }
        ?>

          <div class="row individual_ins_container">
                <!-- /.col-lg-6 -->
              <div class="col-lg-6">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                    <?php echo lang('label_ins_detail')?>
                                    </div>
                                    <!-- /.panel-heading -->
                                    <div class="panel-body" style="height: 350px !important;">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover">
                                                <tbody class="ins-record-tbl">
                                                <tr><th><?php echo lang('label_ins_fname')?></th><td><?php echo $data['first_name']." ".$data['last_name']?></td>
                                                    <td rowspan="4" align="center" style="vertical-align:middle"><img src="<?php echo base_url()?>uploads/thumbnail/100X100<?php echo $data['picture']?>"><br><br>
                                                        <a href="#" class="btn btn-primary show_map"   data-lat="<?php echo $data['latitude']?>" data-long="<?php echo $data['longitude']?>" ><?php echo lang('label_ins_location')?></a>
                                                    </td></tr>
                                                    <tr><th><?php echo lang('label_ins_status')?></th><td><?php echo $data['status']?></td></tr>
                                                    <tr><th><?php echo lang('label_ins_email')?></th><td><?php echo $data['email']?></td></tr>
                                                    <tr><th><?php echo lang('label_ins_contact')?></th><td><?php echo $data['contact_no']?></td></tr>
                                                    <tr><th><?php echo lang('label_ins_rating')?></th><td colspan="2"><input id="ins-rating" value="<?php echo $data['earned_ratings']?>" disabled type="number" data-symbol="&#xf005;" data-glyphicon="false" data-rating-class="rating-fa"  class="rating" min=0 max=5  data-size="sm"></td></tr>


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
                           <?php echo lang('label_ins_task')?>
                       </div>
                       <!-- /.panel-heading -->
                       <div class="panel-body" style="height: 350px !important;">
                           <div class="flot-chart-content" id="ind-inspectors-report-chart" style="height:300px;"></div>
                       </div>
                       <!-- /.panel-body -->
                   </div>
                   <!-- /.panel -->
               </div>

<br clear="all">
              <div class="col-lg-6">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                       <?php echo lang('label_ins_vio_report')?>
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" style="height: 350px !important;">
                          <div id="violation-bar-chart"></div>
                      </div>
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>

              <div class="col-lg-6">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                         <?php echo lang('label_ins_warning_rep')?>
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" style="height: 350px !important;">
                          <div id="ins-warning-bar-chart"></div>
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
                          <div class="col-lg-3">
                         <select name="inspector_tasks_filter" id="inspector_tasks_filter" class="form-control">
                             <option value=""><?php echo lang('label_com_task_status')?></option>
                             <option value="started"><?php echo lang('label_com_active')?></option>
                             <option value="notstarted" selected><?php echo lang('label_com_pending')?></option>
                             <option value="completed"><?php echo lang('label_com_completed')?></option>
                         </select>
                        </div>
                          <div class="col-lg-3">
                               <select name="inspector_company_filter" id="inspector_company_filter" class="form-control">
                                   <option value=""><?php echo lang('label_ins_all_companies')?></option>
                                   <?php
                                   foreach ($companies as $company) {
                                       ?>
                                       <option value="<?php echo $company['id']?>"><?php echo $company['company_name']?></option>
                                   <?php } ?>
                               </select>
                           </div>

                            <div class="col-lg-2">
                              <input type="text"  name="start_date" id="start_date" value="" class="form-control task_range_date" placeholder="<?php echo lang('label_ins_start_date')?>">
                          </div>
                          <div class="col-lg-2">
                              <input type="text"  name="end_date" id="end_date" value="" class="form-control task_range_date" placeholder="<?php echo lang('label_ins_end_date')?>">
                          </div>

                        </div>

                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper inspector_filter_tbl">
                              <table class="table table-striped table-bordered table-hover record_tbl_spec" >
                                  <thead>
                                      <tr>
                                         <!-- <th>Inspector Name</th>-->
                                          <th><?php echo lang('label_ins_task_name')?></th>
                                          <th><?php echo lang('label_ins_due_date')?></th>
                                          <th><?php echo lang('label_ins_status')?></th>
                                          <th><?php echo lang('label_ins_list_title')?></th>
                                          <th><?php echo lang('label_ins_com_name')?></th>
                                         <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($tasks as $k=>$value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                         <!-- <td><?php /*echo $value['inspector_name']*/?></td>-->
                                          <td><?php echo $value['task_name']?></td>
                                          <td><?php echo $value['due_date']?></td>
                                          <td><?php echo $value['task_status']?></td>
                                          <td><?php echo $value['list_title']?></td>
                                          <td><a href="<?php echo base_url()?>admin/company/company_details/<?php echo $value['company_id']?>"><?php echo $value['company_name']?></a></td>

                                         <td>

                                             <?php
                                             if($value['task_status']=='completed')
                                             {
                                               ?>
                                                 <a href="<?php echo base_url()?>admin/task/result_details/<?php echo $value['list_id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success"><?php echo lang('label_result')?></a>

                                             <?php
                                             }
                                             else
                                             {
                                             ?>   <a href="<?php echo base_url()?>admin/question/view_list_questions/<?php echo $value['list_id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success"><?php echo lang('label_ins_view_q_list')?></a><?php
                                             }
                                             ?>



                                             <?php if(is_granted()){?>
                                             <?php
                                             if($value['task_status']=='notstarted' || $value['task_status']=='reschedule')
                                             {
                                             ?>
                                             <a href="#"  data-id="<?php echo $value['id']?>" data-type="task" class="btn btn-outline btn-danger delete_btn no-border">
                                                 <i class="fa fa-times"></i> <?php echo lang('label_remove')?></a>
                                             <?php } ?>


                                             <a href="<?php echo base_url() ?>admin/task/edit_task/<?php echo $value['id'] ?>/<?php if($value['task_status']=='completed'){ echo 'reschedule'; }?>"
                                                 class="btn btn-outline btn-info"><?php if($value['task_status']=='completed'){ echo 'Reschedule';} else { echo '<i class="fa fa-edit"></i> Edit'; } ?></a>

                                        <?php } ?>
                                     </td>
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
                                       <select name="violation_task_company_filter_report" id="violation_task_company_filter_report" class="form-control">
                                           <option value=""><?php echo lang('label_ins_all_companies')?></option>
                                           <?php
                                           foreach ($companies as $company) {
                                               ?>
                                               <option value="<?php echo $company['id']?>"><?php echo $company['company_name']?></option>
                                           <?php } ?>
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
                                                    <th><?php echo lang('label_ins_com_name')?></th>
                                                    <th><?php echo lang('label_ins_vio_name')?></th>
                                                    <th><?php echo lang('label_ins_vio_amount')?></th>
                                                    <th><?php echo lang('label_ins_date')?>Date</th>
                                                    <th><?php echo lang('label_ins_evid')?></th>
                                                    <th><?php echo lang('label_detail')?></th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                               <?php
                                               foreach($violations as  $k=>$value)
                                               {
                                                   $color_class = "violation_class";

                                               ?>
                                                <tr class="odd gradeX <?php echo $color_class?>">
                                                    <td><a href="#"  data-id="<?php echo $value['company_id']?>"  class="company_details"><?php echo $value['company_name']?></a></td>
                                                    <td><?php  echo $value['violation_name']; ?></td>
                                                    <td><?php  echo $value['first_amount']; ?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($value['entry_datetime']));?></td>
                                                    <td> <a href="#"  data-toggle="modal" data-target="#myModal<?php echo $k?>"   class="btn btn-outline btn-success"><?php echo lang('label_ins_view_evid')?></a>
                                                    </td>
                                                    <td><a href="<?php echo base_url()?>admin/violation/result/<?php echo $value['list_id']?>/<?php echo $value['task_id']."/".$value['type']?>"   class="btn btn-outline btn-primary"><?php echo lang('label_detail')?></a></td>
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
                                    <h4 ><?php echo lang('label_ins_warning_rep')?></h4>
                                    <div class="row clearfix">
                                    <div class="col-lg-3">
                                       <select name="warning_task_company_filter_report" id="warning_task_company_filter_report" class="form-control">
                                           <option value=""><?php echo lang('label_ins_all_companies')?></option>
                                           <?php
                                           foreach ($companies as $company) {
                                               ?>
                                               <option value="<?php echo $company['id']?>"><?php echo $company['company_name']?></option>
                                           <?php } ?>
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
                                    <div class="dataTable_wrapper warning_filter_tbl">
                                        <table class="table table-striped table-bordered table-hover record_tbl_spec" >
                                            <thead>
                                                <tr>
                                                    <th><?php echo lang('label_ins_com_name')?></th>
                                                    <th><?php echo lang('label_ins_war_duration')?></th>
                                                    <th><?php echo lang('label_ins_date')?></th>
                                                    <th><?php echo lang('label_ins_evid')?></th>
                                                    <th><?php echo lang('label_detail')?></th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                               <?php
                                               foreach($warnings as  $k=>$value)
                                               {
                                                  $color_class = "warning_class";

                                               ?>
                                                <tr class="odd gradeX <?php echo $color_class?>">
                                                    <td><a href="#"  data-id="<?php echo $value['company_id']?>"  class="company_details"><?php echo $value['company_name']?></a></td>
                                                    <td><?php echo  $value['warning_duration']; ?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($value['entry_datetime']));?></td>
                                                    <td> <a href="#"  data-toggle="modal" data-target="#myModal<?php echo $k?>"   class="btn btn-outline btn-success"><?php echo lang('label_ins_view_evid')?></a>
                                                    </td>
                                                    <td><a href="<?php echo base_url()?>admin/violation/result/<?php echo $value['list_id']?>/<?php echo $value['task_id']."/".$value['type']?>"   class="btn btn-outline btn-primary"><?php echo lang('label_detail')?></a></td>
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
                                    <h4 ><?php echo lang('label_ins_rating_rep')?></h4>
                                    <div class="row clearfix">
                                    <div class="col-lg-3">
                                       <select name="inspector_rating_filter" id="inspector_rating_filter" class="form-control">
                                           <option value=""><?php echo lang('label_ins_all_companies')?></option>
                                           <?php
                                           foreach ($companies as $company) {
                                               ?>
                                               <option value="<?php echo $company['id']?>"><?php echo $company['company_name']?></option>
                                           <?php } ?>
                                       </select>
                                   </div>
                                    </div>

                                   <?php /*if(is_granted()){*/?><!--<a href="<?php /*echo base_url()*/?>admin/violation/add_violation" class="btn btn-primary  pull-right">Add Violation Code</a>
                                    <br clear="all">
                                    --><?php /*} */?>
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="dataTable_wrapper rating_filter_tbl">
                                        <table class="table table-striped table-bordered table-hover record_tbl_spec" >
                                            <thead>
                                                <tr>
                                                    <th><?php echo lang('label_ins_com_name')?></th>
                                                    <th><?php echo lang('label_ins_task_name')?></th>
                                                    <th><?php echo lang('label_ins_rating')?></th>
                                                    <th><?php echo lang('label_ins_date')?></th>

                                                </tr>
                                            </thead>
                                            <tbody>
                                               <?php
                                               foreach($rating as  $k=>$value)
                                               {
                                                ?>
                                                <tr class="odd gradeX">
                                                    <td><a href="#"  data-id="<?php echo $value['company_id']?>"  class="company_details"><?php echo $value['company_name']?></a></td>
                                                    <td><?php echo  $value['task_name']; ?></td>
                                                    <td><?php echo  $value['rating']; ?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($value['entry_datetime']));?></td>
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
                                    <h4 ><?php echo lang('label_ins_active_in_active')?></h4>
                                    <div class="row clearfix">
                                        <div class="col-lg-2">
                                             <input type="text"  name="start_time" id="start_time" value="" class="form-control inspector_logo_date" placeholder="<?php echo lang('label_ins_start_date')?>">
                                         </div>
                                         <div class="col-lg-2">
                                     <input type="text"  name="end_time" id="end_time" value="" class="form-control inspector_logo_date" placeholder="<?php echo lang('label_ins_end_date')?>">
                                 </div>
                                    </div>

                                   <?php /*if(is_granted()){*/?><!--<a href="<?php /*echo base_url()*/?>admin/violation/add_violation" class="btn btn-primary  pull-right">Add Violation Code</a>
                                    <br clear="all">
                                    --><?php /*} */?>
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="dataTable_wrapper inspector_log_view">
                                        <table class="table table-striped table-bordered table-hover record_tbl_spec" >
                                            <thead>
                                                <tr>
                                                    <th><?php echo lang('label_ins_act_hour')?></th>
                                                    <th><?php echo lang('label_ins_inactive_hour')?></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                    <tr class="odd gradeX">
                                                    <td><?php echo  $active_hours; ?></td>
                                                    <td><?php echo  $inactive_hours; ?></td>
                                                    </tr>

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
    <input type="hidden" name="inspector_id" id="inspector_id" value="<?php echo $inspector_id?>">

<script src="<?php echo base_url()?>bower_components/raphael/raphael-min.js"></script>
<script src="<?php echo base_url()?>bower_components/morrisjs/morris.min.js"></script>


<script src="<?php echo base_url()?>bower_components/flot/excanvas.min.js"></script>
<script src="<?php echo base_url()?>bower_components/flot/jquery.flot.js"></script>
<script src="<?php echo base_url()?>bower_components/flot/jquery.flot.pie.js"></script>
<script src="<?php echo base_url()?>bower_components/flot/jquery.flot.resize.js"></script>
<script src="<?php echo base_url()?>bower_components/flot/jquery.flot.time.js"></script>
<script src="<?php echo base_url()?>bower_components/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
<script src="<?php echo base_url()?>js/inspector-vio-data.js"></script>


<!-- Modal -->
 <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
     <div class="modal-dialog">
         <div class="modal-content">
             <div class="modal-header">
                 <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                 <h4 class="modal-title" id="myModalLabel">User Location</h4>
             </div>
             <div  class="modal-body" id="map-canvas" style="height: 400px"></div>
         </div>
         <!-- /.modal-content -->
     </div>
     <!-- /.modal-dialog -->
 </div>
 <!-- /.modal -->

      <link href="https://cdn.datatables.net/1.10.10/css/jquery.dataTables.min.css rel="stylesheet">
      <link href="https://cdn.datatables.net/buttons/1.1.0/css/buttons.dataTables.min.css" rel="stylesheet">
          <script src="https://cdn.datatables.net/1.10.10/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.1.0/js/dataTables.buttons.min.js"></script>
        <script src="//cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
        <script src="//cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
        <script src="//cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
        <script src="//cdn.datatables.net/buttons/1.1.0/js/buttons.html5.min.js"></script>
        <script src="//cdn.datatables.net/buttons/1.1.0/js/buttons.print.min.js"></script>
        <script src="//cdn.datatables.net/buttons/1.1.0/js/buttons.colVis.min.js"></script>

 <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&signed_in=true"></script>
 <script>




     $(document).ready(function(){

         $('.record_tbl_spec').DataTable({
             dom: 'Bfrtip',
             buttons: [
                 'excelHtml5',
                 'csvHtml5',
                 'pdfHtml5',
                 'print'
            ],
             responsive: true,
             paging: false,
             info: false
         });


         $('.task_range_date').datetimepicker({ format: 'YYYY-MM-DD'});
         $('.inspector_logo_date').datetimepicker({ format: 'YYYY-MM-DD'});
         $('#end_date').bind('blur', function () {
                     var start_date = $('#start_date').val();
                     var end_date = $(this).val();
                     var type = $('#type').val();
                     var inspector_id = $('#inspector_id').val();
                     var status = $('#inspector_tasks_filter').val();

                     $.ajax({
                         url: base_url + "admin/inspector/filter_individual_inspector_by_date_range/",
                         type: "POST",
                         data: {"start_date": start_date, 'end_date': end_date, "status": status, 'inspector_id':inspector_id, csrf_dtcm_token:csrf_token},
                         success: function (data) {
                             $('.inspector_filter_tbl').html(data);
                             $('.inspector_filter_tbl .record_tbl_spec').DataTable({
                                          dom: 'Bfrtip',
                                          buttons: [
                                              'excelHtml5',
                                              'csvHtml5',
                                              'pdfHtml5',
                                              'print'
                                         ],
                                          responsive: true,
                                          paging: false,
                                          info: false
                                      });
                             avoid_hash();

                         },
                         error: function () {
                         }
                     });
                 });
         $('#end_time').bind('blur', function () {
                     var start_date = $('#start_time').val();
                     var end_date = $(this).val();
                     var inspector_id = $('#inspector_id').val();

                     $.ajax({
                         url: base_url + "admin/inspector/get_inspector_log_by_date_range/",
                         type: "POST",
                         data: {"start_date": start_date, 'end_date': end_date,  'inspector_id':inspector_id, csrf_dtcm_token:csrf_token},
                         success: function (data) {
                             $('.inspector_log_view').html(data);
                             $('.inspector_log_view .record_tbl_spec').DataTable({
                                          dom: 'Bfrtip',
                                          buttons: [
                                              'excelHtml5',
                                              'csvHtml5',
                                              'pdfHtml5',
                                              'print'
                                         ],
                                          responsive: true,
                                          paging: false,
                                          info: false
                                      });
                             avoid_hash();

                         },
                         error: function () {
                         }
                     });
                 })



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




      /* $('#myModal')
        .on('shown.bs.modal',
             function(){



               google.maps.event.trigger(map,'resize',{});
               map.setCenter(mapOptions);
            });
*/

function initialize(lat, lng) {

   //console.log(lat+' :: '+lng)


   mapOptions = {
                 zoom: 14,
                 center: new google.maps.LatLng(lat, lng)};

          map = new google.maps.Map(document.getElementById('map-canvas'),
             mapOptions);




 var marker = new google.maps.Marker({
   position: map.getCenter(),
   map: map,
   title: ''
 });

 google.maps.event.addListener(map, 'center_changed', function() {
   // 3 seconds after the center of the map has changed, pan back to the
   // marker.
   window.setTimeout(function() {
     map.panTo(marker.getPosition());
   }, 3000);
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

//  google.maps.event.addDomListener(window, 'load', initialize);





   </script>
