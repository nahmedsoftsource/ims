<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_heading_inspector')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row general_container">
                          <!-- /.col-lg-6 -->
                         <div class="col-lg-6">
                             <div class="panel panel-default">
                                 <div class="panel-heading">
                                     <?php echo lang('label_ins_report')?>
                                 </div>
                                 <!-- /.panel-heading -->
                                 <div class="panel-body">
                                     <div class="flot-chart-content" id="inspectors-report-chart" style="height:300px;"></div>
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
                                 <div class="panel-body">
                                     <div class="flot-chart-content" id="task-report-chart" style="height:300px;"></div>
                                 </div>
                                 <!-- /.panel-body -->
                             </div>
                             <!-- /.panel -->
                         </div>




                     </div>

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          <div class="col-lg-3">
                           <select name="filter_inspector" id="filter_inspector" class="form-control">
                               <option value=""><?php echo lang('label_ins_filter')?></option>
                               <option value=""><?php  echo lang('label_ins_all');?></option>
                                <?php foreach($groups as $group){
                                 ?><option  value="<?php echo $group['id']?>"><?php echo $group['group_name']?></option><?php
                                }?>
                           </select>

                          </div>
                          <br clear="all">
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper inspector_filter_tbl">
                              <table class="table table-striped table-bordered table-hover record_tbl " >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_ins_name')?></th>
                                          <th><?php echo lang('label_ins_job')?></th>
                                        <!--  <th><?php /*echo lang('label_ins_dept')*/?></th>-->
                                          <th><?php echo lang('label_ins_hos')?></th>
                                          <th><?php echo lang('label_ins_pic')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $inspector)
                                     {
                                     ?>
                                         <tr class="odd gradeX">
                                       <td><a href="<?php echo base_url()?>admin/inspector/inspector_details/<?php echo $inspector['id']?>"> <?php echo $inspector['name']?></a></td>
                                       <td><?php echo $inspector['job']?></td>
                                       <!--<td><?php /*echo $inspector['department']*/?></td>-->
                                       <td><?php echo $inspector['hos_name']?></td>
                                       <td style="text-align: center"><?php  if(isset($inspector['picture']) && $inspector['picture']!=""){ ?>
                                           <a href="#" class="pop" data-src="<?php echo $inspector['picture']?>">
                                               <img src="<?php echo base_url()?>uploads/thumbnail/100X100<?php echo  $inspector['picture'];?>" width="50" height="50"></a>
                                           <?php } ?></td>
                                       <td>

                                           <a href="#" class="btn btn-outline btn-success get_inspector_detail_btn" data-toggle="modal" data-target="#myModalInspector" data-id="<?php echo $inspector['id']?>" ><?php echo lang('label_detail')?> </a>

                                           <a href="#" class="btn btn-primary show_map"   data-lat="<?php echo $inspector['latitude']?>" data-long="<?php echo $inspector['longitude']?>" >
                                               <?php echo lang('label_ins_location')?> </a>

                                           </tr>
                                      <?php
                                     }
                                    ?>
                                  </tbody>
                              </table>
                          </div>

                          <div class="row"><div class="col-sm-12">

                                <!--<div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing 51 to 57 of 57 entries</div></div>-->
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

      <div class="modal fade" id="pixModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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

     <!-- inspector detail modal -->
    <div class="modal fade" id="myModalInspector" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
          <div class="modal-content">
              <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h4 class="modal-title" id="ins_modal"></h4>
              </div>
              <div class="modal-body">
                  <table class="table table-striped table-bordered table-hover ">
                      <tbody>

                      <tr class="even gradeX">
                          <th><?php echo lang('label_ins_name')?></th>
                          <td id="ins_name"></td>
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
                          <td id="ins_uname"><?php echo $ins_data['username'] ?></td>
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
                     <!-- <tr class="even gradeX">
                          <th><?php /*echo lang('label_ins_dept')*/?></th>
                          <td id="ins_dept"></td>
                      </tr>-->
                      <tr class="even gradeX">
                          <th><?php echo lang('label_assigngroups')?></th>
                          <td id="ins_shift"></td>
                      </tr>
                     <!-- <tr class="even gradeX">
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



      <script src="<?php echo base_url()?>bower_components/raphael/raphael-min.js"></script>
      <script src="<?php echo base_url()?>bower_components/morrisjs/morris.min.js"></script>


      <script src="<?php echo base_url()?>bower_components/flot/excanvas.min.js"></script>
      <script src="<?php echo base_url()?>bower_components/flot/jquery.flot.js"></script>
      <script src="<?php echo base_url()?>bower_components/flot/jquery.flot.pie.js"></script>
      <script src="<?php echo base_url()?>bower_components/flot/jquery.flot.resize.js"></script>
      <script src="<?php echo base_url()?>bower_components/flot/jquery.flot.time.js"></script>
      <script src="<?php echo base_url()?>bower_components/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
      <script src="<?php echo base_url()?>js/inspector-listing-data.js"></script>


    <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&signed_in=true"></script>
    <script>

        $(document).ready(function(){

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

      $('#myModal')
          .on('shown.bs.modal',
          function () {


              google.maps.event.trigger(map, 'resize', {});
              map.setCenter(mapOptions);
          });

  }
//  google.maps.event.addDomListener(window, 'load', initialize);
</script>

