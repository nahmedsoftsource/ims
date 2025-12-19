<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_ins_detail')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">

                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover " >
                                  <tbody>

                                  <tr class="odd gradeX">
                                      <th><?php echo lang('label_ins_name')?></th>
                                      <td><?php echo $data['first_name']." ".$data['last_name'] ?></td>
                                  </tr>
                                  <tr class="even gradeX">
                                      <th><?php echo lang('label_ins_email')?></th>
                                      <td><?php echo $data['email'] ?></td>
                                  </tr>

                                  <tr class="odd gradeX">
                                      <th><?php echo lang('label_ins_contact')?></th>
                                      <td><?php echo $data['contact_no'] ?></td>
                                  </tr>
                                  <tr class="even gradeX">
                                      <th><?php echo lang('label_ins_role')?></th>
                                      <td><?php
                                          if ($data['role_id'] == 1) {
                                              echo  lang('label_ins_role1');
                                          } else {
                                              echo  lang('label_ins_role2');
                                          }?></td>
                                  </tr>
                                  <tr class="odd gradeX">
                                      <th><?php echo lang('label_ins_address')?></th>
                                      <td><?php echo $data['address'] ?></td>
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
          <div class="row">
              <div class="col-lg-12 ">
                  <div id="map-canvas" style="width: 100$; height: 400px"></div>

              </div>

          </div>
          <br clear="all">
      <!-- /#page-wrapper -->

  </div>

    <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&signed_in=true"></script>
        <script>
    function initialize() {
      var mapOptions = {
        zoom: 14,
        center: new google.maps.LatLng(<?php echo $data['latitude']?>, <?php echo $data['longitude']?>)
      };

      var map = new google.maps.Map(document.getElementById('map-canvas'),
          mapOptions);

      var marker = new google.maps.Marker({
        position: map.getCenter(),
        map: map,
        title: 'Click to zoom'
      });

      google.maps.event.addListener(map, 'center_changed', function() {
        // 3 seconds after the center of the map has changed, pan back to the
        // marker.
        window.setTimeout(function() {
          map.panTo(marker.getPosition());
        }, 3000);
      });

      google.maps.event.addListener(marker, 'click', function() {
        map.setZoom(8);
        map.setCenter(marker.getPosition());
      });
    }

    google.maps.event.addDomListener(window, 'load', initialize);

        </script>



