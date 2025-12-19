<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('zone_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          <?php echo lang('zone_listing')?>
                          <a href="<?php echo base_url()?>admin/zones/addZone" class="btn btn-primary  pull-right"><?php echo lang('add_zone')?></a>
                          <br clear="all">
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" id="zone_container">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('zone_name')?></th>
                                          <th><?php echo lang('zone_name_arabic')?></th>
                                          <th><?php echo lang('zone_status')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $value)
                                     {
                                         $status =  ($value["zone_status"]=="active")?"checked":"";
                                     ?>
                                      <tr class="odd gradeX">
                                          <td><?php echo $value['zone_name']?></td>
                                          <td><?php echo $value['zone_name_arabic']?></td>
                                          <td><input type="checkbox" name="status-checkbox" data-on-text="Active"  data-id="<?php echo $value["id"]?>"  data-off-text="Inactive" class="zone-status-btn" <?php echo $status?>></td>
                                          <td>
                                             <!-- <a href="#" data-id="<?php /*echo $value["id"] */?>" data-type="zone"
                                                 class="btn btn-outline btn-danger delete_btn no-border">
                                                  <i class="fa fa-times"></i> </a>-->
                                              <a href="<?php echo base_url() ?>admin/zones/editZone/<?php echo $value["id"] ?>"
                                                 class="btn btn-outline btn-info no-border"><i class="fa fa-edit"></i></a></td>


                                          </td>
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

<link href="<?php echo base_url()?>bower_components/bootstrap-switch/css/bootstrap-switch.css" rel="stylesheet">

<script src="<?php echo base_url()?>bower_components/bootstrap-switch/js/bootstrap-switch.js"></script>
<script src="<?php echo base_url()?>bower_components/bootstrap-switch/js/highlight.js"></script>
<script src="<?php echo base_url()?>bower_components/bootstrap-switch/js/main.js"></script>
<script>

    $(document).ready(function(){








        $('body').on('click','ul.pagination>li>a',function(e){
            e.preventDefault();  // prevent default behaviour for anchor tag
            var Pagination_url = $(this).attr('href'); // getting href of <a> tag

            if(!$(this).parent().hasClass("active"))
            {
                getZoneListing(Pagination_url);
            }
        });




    })



    $(function() {

        $('input[name="status-checkbox"]').on('switchChange.bootstrapSwitch', function(event, state) {
            var id  = $(this).data("id");
            var status = 'inactive';
            if($(this).is(":checked")){
                status = 'active'
            }

            updateZoneStatus(id, status);

        });
    })


    function getZoneListing(Pagination_url) {


        $.ajax({
            url:Pagination_url,
            type:'POST',
            data:{"csrf_dtcm_token":csrf_token},
            success:function(data){

                $('#zone_container').html(data);

                $('.record_tbl').DataTable({
                    responsive: true,
                    paging: false,
                    info:false
                });
                $('input[name="status-checkbox"]').bootstrapSwitch();


                $('input[name="status-checkbox"]').on('switchChange.bootstrapSwitch', function(event, state) {
                    var id  = $(this).data("id");
                    var status = 'inactive';
                    if($(this).is(":checked")){
                        status = 'active'
                    }

                    updateZoneStatus(id, status);

                });

                avoid_hash();

                // $('table').addClass('table');
            }
        });


    }

</script>
