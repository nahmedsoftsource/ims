<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header">Emirates</h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          Emirates Record
                          <!--<a href="<?php /*echo base_url()*/?>admin/inspector/add_inspector" class="btn btn-primary  pull-right">Add Inspector</a>
                          <br clear="all">-->
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th>S.No</th>
                                          <th>Name</th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $emirate)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                          <td><?php echo $emirate['id']?></td>
                                          <td><?php echo $emirate['emirate_name']?></td>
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

    <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&signed_in=true"></script>
      <script>

          map = "";
           mapOptions = ""


          mapOptions = {
        zoom: 14,
        center: new google.maps.LatLng(25.2048, 55.2708)
      };

       map = new google.maps.Map(document.getElementById('map-canvas'),
          mapOptions);

          $('#myModal')
           .on('shown.bs.modal',
                function(){
                  google.maps.event.trigger(map,'resize',{});
                  map.setCenter(mapOptions);
               });





  function initialize() {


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
  }

  google.maps.event.addDomListener(window, 'load', initialize);



      </script>

