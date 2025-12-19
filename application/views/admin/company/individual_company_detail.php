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
            <?php
            if($is_report=="report")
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

                                      <select name="company_id" id="company_id" class="form-control comp_report_type">
                                          <option value="">Select Company</option>
                                          <?php
                                          foreach($company_data as $value)
                                              {
                                           ?>
                                              <option value="<?php echo $value['id'] ?>"  <?php if($company_id == $value['id']){ echo "selected";}?>><?php echo $value['company_name'] ?></option><?php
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

          <div class="row individual_report" >
              <div class="col-lg-6">
                <div class="panel panel-default">
                    <div class="panel-heading">
                    <?php echo lang('label_com_detail')?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body" style="height: 500px !important;">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <tbody class="ins-record-tbl">
                                <tr><th><?php echo lang('label_com_name')?></th><td><?php echo $data['company_name']?></td></tr>
                                <tr><th><?php echo lang('label_com_name_arabic')?></th><td><?php echo $data['company_name_arabic']?></td></tr>
                                <tr><th><?php echo lang('label_com_landline')?></th><td><?php echo $data['license_info']?></td></tr>
                                <tr><th><?php echo lang('label_com_lid')?></th><td><?php echo $data['license_issue_date']?></td></tr>
                                <tr><th><?php echo lang('label_com_led')?></th><td><?php echo $data['license_expire_date']?></td></tr>
                                <tr><th><?php echo lang('label_com_cat')?></th><td><?php echo $data['type_name']?></td></tr>
                                <tr><th><?php echo lang('label_t_pro_name')?></th><td><?php echo $data['pro_name']?></td></tr>
                                <tr><th><?php echo lang('label_t_pro_email')?></th><td><?php echo $data['pro_email']?></td></tr>
                                <tr><th><?php echo lang('label_t_pro_contact')?></th><td><?php echo $data['pro_contact_no']?></td></tr>
                                <!--<tr><th>Address</th><td><?php /*echo $data['address']*/?></td></tr>-->
                                <tr><th><?php echo lang('label_com_rating')?></th><td><?php echo $data['earned_rating']?></td></tr>
                                <tr><th><?php echo lang('label_com_location')?></th><td><a href="#" class="btn btn-primary show_map"   data-lat="<?php echo $data['latitude']?>" data-long="<?php echo $data['longitude']?>" >check Location  </a></td></tr>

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
                    <?php echo lang('label_com_report')?>
                 </div>
                 <!-- /.panel-heading -->
                 <div class="panel-body" style="height: 500px !important;">
                     <div class="flot-chart-content" id="individual-company-bar-chart" style="height:400px;"></div>

                 </div>
                 <!-- /.panel-body -->
             </div>
             <!-- /.panel -->
         </div>
             <div class="col-lg-6">
               <div class="panel panel-default">
                   <div class="panel-heading">
                       <?php echo lang('label_com_vio_report')?>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body" style="height: 400px !important;">
                       <div id="company-violation-bar-chart"></div>
                   </div>
                   <!-- /.panel-body -->
               </div>
               <!-- /.panel -->
           </div>
             <div class="col-lg-6">
               <div class="panel panel-default">
                   <div class="panel-heading">
                       <?php echo lang('label_com_warning_rep')?>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body" style="height: 400px !important;">
                       <div id="company-warning-bar-chart"></div>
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
               <h4 > <?php echo lang('label_com_report')?></h4>
               <div class="row clearfix">
               <div class="col-lg-3">
              <select name="company_tasks_filter" id="company_tasks_filter" class="form-control">
                  <option value=""><?php echo lang('label_com_task_status')?></option>
                  <option value="started"><?php echo lang('label_com_active')?></option>
                  <option value="notstarted" selected><?php echo lang('label_com_pending')?></option>
                  <option value="completed"><?php echo lang('label_com_pass')?></option>
              </select>
             </div>
               <div class="col-lg-2">
              <select name="company_completed_tasks_filter" id="company_completed_tasks_filter" class="form-control">
                  <option value=""><?php echo lang('label_com_task_result')?></option>
                  <option value="successfull"><?php echo lang('label_com_pass')?></option>
                  <option value="violation" ><?php echo lang('label_com_violation')?></option>
                  <option value="warning"><?php echo lang('label_com_warning')?></option>
              </select>
             </div>

              <div class="col-lg-2">
              <select name="company_inspector_filter" id="company_inspector_filter" class="form-control">
                  <option value=""><?php echo lang('label_com_all_ins')?></option>
                 <?php
                 foreach($inspectors as $inspector)
                 {
                 ?> <option value="<?php echo $inspector['id']?>"><?php echo $inspector['first_name'].' '.$inspector['last_name']?></option> <?php
                 }
                 ?>

              </select>
             </div>

               <div class="col-lg-2">
                    <input type="text"  name="start_date" id="start_date" value="" class="form-control company_date_range" placeholder="<?php echo lang('label_com_start_date')?>">
                </div>
               <div class="col-lg-2">
                <input type="text"  name="end_date" id="end_date" value="" class="form-control company_date_range" placeholder="<?php echo lang('label_com_end_date')?>">
            </div>
            </div>
           </div>
           <!-- /.panel-heading -->
           <div class="panel-body">
               <div class="dataTable_wrapper company_filter_tbl">
                   <table class="table table-striped table-bordered table-hover record_tbl_spec" >
                       <thead>
                           <tr>
                               <th><?php echo lang('label_com_ins_name')?></th>
                               <th><?php echo lang('label_com_task')?></th>
                               <th><?php echo lang('label_com_due_date')?></th>
                               <th><?php echo lang('label_com_status')?></th>
                               <th><?php echo lang('label_com_list_title')?></th>
                               <th><?php echo lang('label_action')?></th>
                           </tr>
                       </thead>
                       <tbody>
                          <?php
                          foreach($tasks as $k=>$value)
                          {
                              $task_status = $value['task_status'];
                              $color_class = "";
                              if($value['task_status'] =='completed')
                              {
                                  if (is_array($value['violations']) && count($value['violations']) > 0) {
                                      $color_class = "violation_class";
                                      $task_status = "Violation";
                                  } else if (is_array($value['warnings']) && count($value['warnings']) > 0) {
                                      $color_class = "warning_class";
                                      $task_status = "Warning";
                                  }
                                  else
                                  {
                                      $task_status = "Pass";
                                  }
                              }

                          ?>
                           <tr class="odd gradeX <?php echo $color_class?>">
                               <td><a href="<?php echo base_url()?>admin/inspector/inspector_details/<?php echo $value['inspector_id']?>" ><?php echo $value['inspector_name']?></a></td>
                               <td><?php echo $value['task_name']?></td>
                               <td><?php echo $value['due_date']?></td>
                               <td><?php echo $task_status?></td>
                               <td><?php echo $value['list_title']?></td>


                              <td>

                                  <?php
                                  if($value['task_status']=='completed')
                                  {
                                    ?>
                                      <a href="<?php echo base_url()?>admin/task/result_details/<?php echo $value['list_id']?>/<?php echo $value['id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success"><?php echo lang('label_detail')?></a>

                                  <?php
                                  }
                                  else
                                  {
                                  ?>   <a href="<?php echo base_url()?>admin/question/view_list_questions/<?php echo $value['list_id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success"><?php echo lang('label_com_view_q_list')?></a><?php
                                  }
                                  ?>
                                   <?php if(is_granted()){?>
                                  <?php
                                  if($value['task_status']=='notstarted' || $value['task_status']=='reschedule')
                                  {
                                  ?>
                                  <a href="#"  data-id="<?php echo $value['id']?>" data-type="task" class="btn btn-outline btn-danger delete_btn no-border">
                                      <i class="fa fa-times"></i> <?php echo lang('label_com_remove_task')?></a>
                                  <?php } ?>

                                    <?php
                                       if(is_granted()) {
                                           ?>
                                           <a href="<?php echo base_url() ?>admin/task/edit_task/<?php echo $value['id'] ?>/<?php if ($value['task_status'] == 'completed') {
                                               echo 'reschedule';
                                           } ?>"
                                              class="btn btn-outline btn-info"><?php if ($value['task_status'] == 'completed') {
                                                   echo 'Reschedule';
                                               } else {
                                                   echo '<i class="fa fa-edit"></i> Edit';
                                               } ?></a>
                                           <?php
                                       }
                                           ?>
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

  </div>
    <input type="hidden" name="company_id" id="company_id" value="<?php echo $company_id?>">

<script src="<?php echo base_url()?>bower_components/raphael/raphael-min.js"></script>
<script src="<?php echo base_url()?>bower_components/morrisjs/morris.min.js"></script>


<script src="<?php echo base_url()?>bower_components/flot/excanvas.min.js"></script>
<script src="<?php echo base_url()?>bower_components/flot/jquery.flot.js"></script>
<script src="<?php echo base_url()?>bower_components/flot/jquery.flot.pie.js"></script>
<script src="<?php echo base_url()?>bower_components/flot/jquery.flot.resize.js"></script>
<script src="<?php echo base_url()?>bower_components/flot/jquery.flot.time.js"></script>
<script src="<?php echo base_url()?>bower_components/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
<script src="<?php echo base_url()?>js/company-vio-data.js"></script>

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

       $('.company_date_range').datetimepicker({ format: 'YYYY-MM-DD'});
       $('#end_date').bind('blur', function () {
           var start_date = $('#start_date').val();
           var end_date = $(this).val();
           var company_id = $('#company_id').val();
           var status = $('#company_completed_tasks_filter').val();

           $.ajax({
                       url: base_url + "admin/company/filter_individual_company_by_result_by_date/",
                       type: "POST",
                       data: {"status": status, 'company_id':company_id, 'start_date':start_date, 'end_date':end_date, csrf_dtcm_token:csrf_token},
                       success: function (data) {
                           $('.company_filter_tbl').html(data);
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

                       },
                       error: function () {
                       }
                   });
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

         //console.log(lat+' :: '+lng)


         mapOptions = {
                       zoom: 14,
                       center: new google.maps.LatLng(lat, lng)};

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

       </script>



