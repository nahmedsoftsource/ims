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
                  <h1 class="page-header">Warnings</h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          <div class="col-lg-3">
                               <select name="warning_task_company_filter" id="warning_task_company_filter" class="form-control">
                                   <option value="">All Companies</option>
                                   <?php
                                   foreach ($companies as $company) {
                                       ?>
                                       <option value="<?php echo $company['id']?>"><?php echo $company['company_name']?></option>
                                   <?php } ?>
                               </select>
                           </div>
                      <br clear="all">

                        </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper warning_filter_tbl">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th>Inspector</th>
                                          <th>Task</th>
                                          <th>Company</th>
                                          <th>Warning Duration</th>
                                          <th>Date</th>
                                          <th>Evidence</th>
                                          <th>Details</th>

                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $k=>$value)
                                     {
                                     ?>
                                      <tr class="odd gradeX warning_class">
                                         <!-- <td><?php /*echo $value['name']*/?></td>-->
                                          <td><a href="#"  data-id="<?php echo $value['inspector_id']?>"  class="inspector_details"><?php echo $value['name']?></a></td>

                                          <td><?php echo $value['task_name']?></td>
                                          <!--<td><?php /*echo $value['company_name']*/?></td>-->
                                          <td><a href="#"  data-id="<?php echo $value['company_id']?>"  class="company_details"><?php echo $value['company_name']?></a></td>
                                          <td><?php echo $value['warning_duration']?></td>
                                          <td><?php echo date('d-m-Y', strtotime($value['entry_datetime']))?></td>
                                          <td> <a href="#"  data-toggle="modal" data-target="#myModal<?php echo $k?>"   class="btn btn-outline btn-success">View Evidence</a>
                                           </td>
                                           <td><a href="<?php echo base_url()?>admin/violation/result/<?php echo $value['list_id']?>/<?php echo $value['task_id']?>/warning"   class="btn btn-outline btn-primary">Detail</a></td>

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
      <!-- /#page-wrapper -->

  </div>

      <div class="modal fade" id="comapnyModel" tabindex="-2" role="dialog" aria-labelledby="myModalLabe2" aria-hidden="true">
                 <div class="modal-dialog">
                             <div class="modal-content">
                                 <div class="modal-header">
                                     <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                     <h4 class="modal-title">Company Details</h4>
                                 </div>
                                 <div class="modal-body">
                                     <table class="table table-striped table-bordered table-hover company_tbl ">

                                     </table>
                                     <div class="row " >
                                        <div class="col-lg-6">
                                              <div class="panel panel-default">
                                                  <div class="panel-heading">
                                                      Warning Report
                                                  </div>
                                                  <!-- /.panel-heading -->
                                                  <div class="panel-body">
                                                      <div id="company-violation-bar-chart"></div>
                                                  </div>
                                                  <!-- /.panel-body -->
                                              </div>
                                              <!-- /.panel -->
                                          </div>
                                         <div class="col-lg-6">
                                              <div class="panel panel-default">
                                                  <div class="panel-heading">
                                                      Company Report
                                                  </div>
                                                  <!-- /.panel-heading -->
                                                  <div class="panel-body">
                                                      <div class="flot-chart-content" id="individual-company-bar-chart" style="height:300px;"></div>

                                                  </div>
                                                  <!-- /.panel-body -->
                                              </div>
                                              <!-- /.panel -->
                                          </div>
                                      </div>


                                 </div>
                                 <div class="modal-footer">
                                     <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                 </div>
                             </div>
                             <!-- /.modal-content -->
                         </div>
            </div>

            <div class="modal fade" id="inspectorModel" tabindex="-2" role="dialog" aria-labelledby="myModalLabe2" aria-hidden="true">
                 <div class="modal-dialog">
                             <div class="modal-content">
                                 <div class="modal-header">
                                     <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                     <h4 class="modal-title">Inspector Details</h4>
                                 </div>
                                 <div class="modal-body">

                                     <table class="table table-striped table-bordered table-hover inspector_tbl">

                                     </table>
                                     <div class="row ">

                                            <div class="col-lg-6">
                                                <div class="panel panel-default">
                                                    <div class="panel-heading">
                                                       Inspector  Violation Report
                                                    </div>
                                                    <!-- /.panel-heading -->
                                                    <div class="panel-body">
                                                        <div id="violation-bar-chart"></div>
                                                    </div>
                                                    <!-- /.panel-body -->
                                                </div>
                                                <!-- /.panel -->
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="panel panel-default">
                                                    <div class="panel-heading">
                                                        Warning Report
                                                    </div>
                                                    <!-- /.panel-heading -->
                                                    <div class="panel-body">
                                                        <div id="ins-warning-bar-chart"></div>
                                                    </div>
                                                    <!-- /.panel-body -->
                                                </div>
                                                <!-- /.panel -->
                                            </div>


                                         </div>
                                   </div>
                                 <div class="modal-footer">
                                     <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                 </div>
                             </div>
                             <!-- /.modal-content -->
                         </div>
            </div>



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
      <input type="hidden" name="type" id="type" value="warning">


      <?php
          foreach($data as  $key=>$main_value)
          {
            ?>
              <div class="modal fade" id="myModal<?php echo $key?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                <h4 class="modal-title">Evidance Media</h4>
                            </div>
                            <div class="modal-body">
                            <table class="table table-striped table-bordered table-hover " >
                                        <tbody>

                                        <?php
                                        if(isset($main_value['media']) && count($main_value['media'])>0)
                                        {
                                            foreach($main_value['media'] as $media)
                                            {
                                            ?>
                                                <tr class="odd gradeX">
                                                    <td>
                                                        <?php if($media['media_type']=='image'){
                                                        ?>
                                                            <a href="#" class="pop" data-src="<?php echo $media['media_path']?>">
                                                            <img src="<?php echo base_url()?>uploads/<?php echo $media['media_path']?>" width="559"></a>
                                                           <?php
                                                        }else{
                                                           ?>
                                                            <audio controls>
                                                              <source src="<?php echo base_url();?>uploads/<?php echo $media['media_path']?>"  type="audio/ogg">
                                                              <source src="<?php echo base_url();?>uploads/<?php echo $media['media_path']?>" type="audio/mpeg">
                                                            </audio>
                                                      <?php
                                                        }?>
                                                    </td>
                                                </tr>
                                             <?php
                                            }
                                           ?>
                                        <?php
                                        }
                                        ?>

                                        </tbody>
                                    <p><?php echo $main_value['notes']?></p>
                                    </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                <!-- /.modal -->
                       <!-- /.modal -->
          <?php
          }
          ?>

<style>
  #inspectorModel .modal-dialog, #comapnyModel .modal-dialog{
      width: 65% !important;
  }
</style>

    <script src="<?php echo base_url()?>bower_components/raphael/raphael-min.js"></script>
    <script src="<?php echo base_url()?>bower_components/morrisjs/morris.min.js"></script>


    <script src="<?php echo base_url()?>bower_components/flot/excanvas.min.js"></script>
    <script src="<?php echo base_url()?>bower_components/flot/jquery.flot.js"></script>
    <script src="<?php echo base_url()?>bower_components/flot/jquery.flot.pie.js"></script>
    <script src="<?php echo base_url()?>bower_components/flot/jquery.flot.resize.js"></script>
    <script src="<?php echo base_url()?>bower_components/flot/jquery.flot.time.js"></script>
    <script src="<?php echo base_url()?>bower_components/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
<!--    <script src="<?php /*echo base_url()*/?>js/inspector-vio-data.js"></script>-->
   <!-- <script src="<?php /*echo base_url()*/?>js/company-vio-data.js"></script>-->
    <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&signed_in=true"></script>
    <script>
      map = "";
      mapOptions = ""
      function initialize(lat, lng) {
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
</script>

