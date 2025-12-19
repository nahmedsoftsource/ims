<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_heading_inspector_listing')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <form id="ins_form" name="ins_form" method="post" action="<?php echo base_url()?>admin/export_report/exportInspectorsReport" target="_blank" enctype="multipart/form-data">
                          <div class="col-lg-3">
                              <input type="text" name="isn_name" id="ins_name" placeholder="<?php echo lang("label_ins_name")?>" class="form-control ins_filters">
                          </div>

                              <?php
                              if($login_type == "admin")
                              {
                               ?><div class="col-lg-3">
                                  <select name="hos_id" id="hos_id" class="form-control ins_filters">
                                      <option value=""><?php echo lang('label_ins_sel_hos')?></option>
                                      <?php
                                      foreach($hosList as $hos){
                                          ?><option value="<?php echo $hos["id"]; ?>"><?php echo $hos["full_name"]?></option> <?php
                                      }
                                      ?>

                                  </select>
                                  </div>
                                  <?php
                              }
                              ?>


                          <div class="col-lg-3">
                              <select name="job_id" id="job_id" class="form-control ins_filters">
                                  <option value=""><?php echo lang('label_ins_sel_job')?></option>
                                  <?php
                                  foreach($jobs as $job){
                                      ?><option value="<?php echo $job["id"]; ?>"><?php echo $job["jobTitle"]?></option> <?php
                                  }
                                  ?>

                              </select>
                          </div>

                              <div class="col-lg-3 custom_cls_dropdown">
                                  <select name="shift_id[]" id="shift_id" class="select2 ins_filters" multiple>
                                      <?php
                                      foreach($groups as $group){
                                          ?><option value="<?php echo $group["id"]; ?>"><?php echo $group["group_name"]?></option> <?php
                                      }
                                      ?>

                                  </select>
                              </div>

                          <div class="col-lg-3">
                              <select name="ins_status" id="ins_status" class="form-control ins_filters">
                                  <option value=""><?php echo lang('label_ins_all_flt')?></option>
                                  <option value="Active"><?php echo lang('label_ins_active_flt')?></option>
                                  <option value="Inactive"><?php echo lang('label_ins_inactive_flt')?></option>
                              </select>
                          </div>

                          <div class="inactive_ranger hidden">
                          <div class="col-lg-3">

                              <div class='input-group date' id='datetimepicker6'>
                                  <input type='text' class="form-control inactive_range ins_filters" id="inactive_from"
                                         name="inactive_from" value="" placeholder="<?php echo lang('label_ins_inactive_from')?>"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                              </div>



                          </div>
                          <div class="col-lg-3">
                              <div class='input-group date' id='datetimepicker7'>
                                  <input type='text' class="form-control inactive_range ins_filters" id="inactive_to"
                                         name="inactive_to" value="" placeholder="<?php echo lang('label_ins_inactive_to')?>"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                              </div>


                          </div>


                          </div>
                              <div class="col-lg-12 ">
                                  <?php if(is_granted()){?>
                                      <a href="<?php echo base_url()?>admin/inspector/add_inspector/" class="btn btn-primary  pull-right"><?php echo lang('label_add_ins')?></a>
                                  <?php } ?>

                                  <a href="#" class="btn btn-success btn-outline export_to_excel_btn pull-right " style="margin-right: 15px"><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>
                                  <a href="#"  class="btn btn-primary btn-success clear_ins_filters hidden pull-right " style="margin-right: 15px"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>


                              </div>
                            </form>


                          <br clear="all">
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" id="inspector_container">
                          <div class="dataTable_wrapper inspector_filter_tbl">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr >
                                          <th><?php echo lang('label_ins_name')?></th>
                                          <th><?php echo lang('label_ins_job')?></th>
                                        <!--  <th><?php /*echo lang('label_ins_dept')*/?></th>-->
                                          <th><?php echo lang('label_ins_hos')?></th>
                                          <th><?php echo lang('label_ins_status')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $inspector)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                          <td><?php echo $inspector['name']?></td>
                                          <td><?php echo $inspector['job']?></td>
                                          <!--<td><?php /*echo $inspector['department']*/?></td>-->
                                          <td><?php echo $inspector['hos_name']?></td>
                                          <td ><?php echo ucfirst(str_replace("_", " ",$inspector['status']))?></td>
                                          <td>
                                              <a href="#" class="btn btn-outline btn-info active_inactive no-border" data-toggle="modal" data-target="#myModalActiveInactive" data-id="<?php echo $inspector['id']?>" title="Active/Inactive" ><i class="fa fa-toggle-on"></i></a>
                                              <a href="#" class="btn btn-outline btn-success get_inspector_detail_btn no-border"  data-id="<?php echo $inspector['id']?>"  title="Details"><i class="fa fa-eye"></i></a>


                                              <a href="#" class="btn btn-primary btn-outline show_map no-border"   data-lat="<?php echo $inspector['latitude']?>" data-long="<?php echo $inspector['longitude']?>" title="Location" >
                                                  <i class="fa fa-map-marker"></i></a>

                                              <?php if(is_granted()){?>
                                              <!--<a href="#"  data-id="<?php /*echo $inspector['id']*/?>" data-type="ins" class="btn btn-outline btn-danger delete_btn no-border" title="Remove">
                                                  <i class="fa fa-times"></i> </a>-->

                                              <a href="<?php echo base_url()?>admin/inspector/edit/<?php echo $inspector['id']?>" class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>
                                          </td>
                                            <?php } ?>
                                      </tr>
                                      <?php
                                     }
                                    ?>
                                  </tbody>
                              </table>
                          </div>

                          <div class="row"><div class="col-sm-12">
                                <?php   if($to_no > 0){
                                  ?>
                                  <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo $start_no;?> to <?php echo $to_no;?> of <?php echo $total_no;?> records</div></div>
                              <?php } ?>
                                  <div class="col-sm-12">
                                  <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                                      <?php
                                      echo $links;
                                      ?>
                                      </div></div></div>

                          <!-- /.table-responsive -->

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


      <!-- inspector detail modal -->
          <div class="modal " id="incidentInspectorModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" ><?php echo lang("label_ins_detail");?></h4>
                    </div>
                    <div class="modal-body">
                        <table class="table table-striped table-bordered table-hover ">
                            <tbody>

                            <tr class="even gradeX">
                                <th><?php echo lang('label_ins_name')?></th>
                                <td id="ins_dis_name"></td>
                            </tr>
                            <tr class="even gradeX">
                                <th><?php echo lang('label_ins_status')?></th>
                                <td id="ins_current_status"></td>
                            </tr>
                            <tr class="even gradeX">
                                <th><?php echo lang('label_ins_emp_id')?></th>
                                <td id="ins_emp_id"></td>
                            </tr>
                            <tr class="even gradeX">
                                <th><?php echo lang('label_ins_email')?></th>
                                <td id="ins_email"></td>
                            </tr>
                            <tr class="even gradeX">
                                <th><?php echo lang('label_ins_contact')?></th>
                                <td id="ins_no"></td>
                            </tr>
                            <tr class="even gradeX">
                                <th><?php echo lang('label_ins_username')?></th>
                                <td id="ins_uname"></td>
                            </tr>
                            <tr class="even gradeX">
                                <th><?php echo lang('label_ins_hos')?></th>
                                <td  id="ins_hos"></td>
                            </tr>
                            <tr class="even gradeX">
                                <th><?php echo lang('label_ins_hos_cont')?></th>
                                <td id="ins_hos_con"></td>
                            </tr>
                            <tr class="even gradeX">
                                <th><?php echo lang('label_ins_hos_email')?></th>
                                <td id="ins_hos_email"></td>
                            </tr>
                            <tr class="even gradeX">
                                <th><?php echo lang('label_ins_job')?></th>
                                <td id="ins_job"></td>
                            </tr>
                            <!--<tr class="even gradeX">
                                <th><?php /*echo lang('label_ins_dept')*/?></th>
                                <td id="ins_dept"></td>
                            </tr>-->
                            <tr class="even gradeX">
                                <th><?php echo lang('label_assigngroups')?></th>
                                <td id="ins_shift"></td>
                            </tr>

                            <tr class="even gradeX">
                                <th><?php echo lang('label_ins_categories')?></th>
                                <td id="ins_assigned_cat"></td>
                            </tr>
                          <!--  <tr class="even gradeX">
                                <th><?php /*echo lang('label_ins_role')*/?></th>
                                <td id="ins_role"></td>
                            </tr>-->



                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->



      <div class="modal " id="pixModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title"><?php echo lang('label_ins_pic')?></h4>
                      </div>
                      <div  class="modal-body"><img src="" id="imagepreview"  width="569"></div>
                  </div>
                  <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
          </div>
      <!-- /.modal -->


    <!-- Modal -->
    <div class="modal " id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title" id="myModalLabel"><?php echo lang('label_ins_loclabel')?></h4>
                </div>
                <div  class="modal-body" id="map-canvas" style="height: 400px"></div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <div class="modal " id="myModalActiveInactive" tabindex="-1" role="dialog" aria-labelledby="myModalActiveInactiveLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo lang("label_ins_act_inact")?></h4>
                </div>


                <div class="modal-body">
                    <div class="row clearfix">
                        <div class="col-sm-12">

                            <div class='alert alert-success success-msg hidden'></div>

                            <div class='alert alert-danger hidden task-error-msg'></div>

                            <!-- <div class="alert alert-danger alert-dismissable">
                                 <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                 Lorem ipsum dolor sit amet, consectetur adipisicing elit. <a href="#" class="alert-link">Alert Link</a>.
                             </div>-->

                        </div>


                        <form role="form" id="active_inactive_form" name="active_inactive_form" class="form-horizontal"
                              method="post">

                            <div class="form-group">


                                <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_ins_inactive_sdate') ?></label>
                                    <div class="col-sm-6">
                                        <div class='input-group date' id='datetimepicker8'>
                                            <input type='text' class="form-control" id="inactive_sdate"
                                                   name="inactive_sdate" value=""/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                        </div>

                                        <!--<input type="text" name="start_date_time" id="start_date_time" value="" class="form-control date_time_txt">-->
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_ins_inactive_edate') ?></label>
                                    <div class="col-sm-6">
                                        <div class='input-group date' id='datetimepicker9'>
                                            <input type='text' class="form-control" name="inactive_edate"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                        </div>
                                        <!--<input type="text" name="due_date" id="due_date" value="" class="form-control date_time_txt">-->
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_ins_inactive_notes') ?></label>
                                    <div class="col-sm-6">
                                        <textarea name="inactive_note" id="inactive_note" class="form-control"></textarea>
                                    </div>
                                </div>



                                <div class="form-group">
                                    <label class="col-sm-4 control-label" for="form_type"></label>
                                    <div class="col-sm-2">
                                        <input type="hidden" name="inspectorID" id="inspectorID" value="">
                                        <a href="#" class="btn btn-primary add-active-inactive-duration"><span class="glyphicon glyphicon-refresh glyphicon-refresh-animate  active-spin hidden spin"></span> <?php echo lang('label_save_data')?></a>


                                    </div>

                                    <div class="col-sm-2">
                                        <a href="#" class="btn btn-danger cancel-active-inactive-duration hidden"><span class="glyphicon glyphicon-refresh glyphicon-refresh-animate  in-active-spin hidden"></span> <?php echo lang('label_cancel')?></a>


                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>

                </div>


                <div class="modal-footer">
                    <button type="button" class="btn btn-default"
                            data-dismiss="modal"><?php echo lang('label_close') ?></button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>


    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA5bg7RUiW07kBDupU5ItYyqCAtI5PPvLM&signed_in=false"></script>
    <script>

        $(document).ready(function(){

            $(".select2").select2();

            $(".export_to_excel_btn").bind("click", function () {
                exportReportToExcel();
            });


            $(function(){
                $('body').on('click','ul.pagination>li>a',function(e){
                    e.preventDefault();  // prevent default behaviour for anchor tag
                    var Pagination_url = $(this).attr('href'); // getting href of <a> tag

                     if(!$(this).parent().hasClass("active"))
                     {

                         var formdata =  $("#ins_form").serialize();
                         $.ajax({
                             url:Pagination_url,
                             type:'POST',
                             data:{'formdata':formdata, csrf_dtcm_token:csrf_token, },
                             success:function(data){

                                 $('#inspector_container').html(data);

                                 $('.record_tbl').DataTable({
                                     responsive: true,
                                     paging: false,
                                     info:false
                                 });

                                 $('.show_map').bind('click', function () {
                                     lat = $(this).data('lat');
                                     lng = $(this).data('long');

                                     initialize(lat, lng)
                                 })

                                 $('.get_inspector_detail_btn').bind('click', function(){
                                     var id = $(this).data('id')
                                     getInspectorDetailById(id);
                                 })


                                 $('.active_inactive').bind('click', function(){

                                     var id = $(this).data("id");
                                     $(".success-msg").addClass("hidden");
                                     $(".task-error-msg").addClass("hidden");

                                     getInspectorActiveInActiveDuration(id);
                                 })

                                 avoid_hash();

                                 // $('table').addClass('table');
                             }
                         });

                     }
                 });


            });

            $('.ins_filters').bind('blur change keyup', function(){
                $('.clear_ins_filters').removeClass("hidden");
                filterInspectorsByStatus();

            })


           // $("#shift_id").multiselect({nonSelectedText:"<?php echo lang("label_ins_shift")?>"});
            $('.clear_ins_filters').bind('click', function(){
                $('#ins_form')[0].reset();
                $("#shift_id").select2("val", "");
                //$('#shift_id').multiselect('refresh');
                $('.clear_ins_filters').addClass("hidden");
                filterInspectorsByStatus();
            })

            $('.active_inactive').bind('click', function(){
                var id = $(this).data("id");
                $(".success-msg").addClass("hidden");
                $(".task-error-msg").addClass("hidden");
                getInspectorActiveInActiveDuration(id);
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



            $('.add-active-inactive-duration').bind('click', function () {
                 saveInactiveDuration()
              })

            $('.cancel-active-inactive-duration ').bind('click', function () {
                 CancelInactiveDuration()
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

      $('#myModal')  .on('shown.bs.modal',
          function () {


              google.maps.event.trigger(map, 'resize', {});
              map.setCenter(mapOptions);
          });

  }


        function exportReportToExcel() {
            $("#ins_form").submit();
               /*
            var formdata = $("#ins_form").serialize()+"&csrf_dtcm_token="+csrf_token;
            window.open(
                '<?php echo base_url()?>admin/export_report/exportInspectorsReport?'+formdata,
                '_blank' // <- This is what makes it open in a new window.
            );
*/

        }


//  google.maps.event.addDomListener(window, 'load', initialize);
</script>

