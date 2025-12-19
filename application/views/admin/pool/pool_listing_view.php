
<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_pool_listing_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

        <!--  <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-body">


                          <div class="row">
                              <div class="form-group form_listing">
                                      <div class="form-group">
                                      <div class="col-sm-3" style="line-height: 30px; text-align: right"><?php /*echo lang("label_c_release")*/?></div>
                                      <div class="col-sm-3">

                                          <select name="booked_task_released_days" id="booked_task_released_days" class="form-control ">
                                              <?php
/*                                              for($a = 1 ; $a <= 30 ; $a++)
                                              {
                                                  */?>
                                                  <option value="<?php /*echo $a*/?>" <?php /*if($release_days == $a){ echo "selected"; }*/?>><?php /*echo ($a < 9)?'0'.$a:$a;*/?></option>
                                              <?php /*} */?>
                                          </select>
                                        </div>
                                          <div class="col-sm-2">
                                              <a href="#" class="btn btn-info booked_task_released_days">Update Days</a>
                                          </div>
                                  </div>

                                  </div>

                              <br clear="all">
                          </div>
                      </div>
                  </div>
              </div>

          </div>-->




          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                        <?php //echo lang('label_pool_listing_heading')?>
                        <a href="<?php echo base_url()?>admin/tasks_pool_setting/pool_setting/" class="btn btn-primary  pull-right"><?php echo lang('label_pool_add_new_pool')?></a>


                          <br clear="all">

                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" id="listing_container">
                          <div class="dataTable_wrapper company_listing" id="incident_listing">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('pooll_title')?></th>
                                          <th><?php echo lang('label_c_cycle_duration')?></th>
                                          <th><?php echo lang('label_pool_start_date')?></th>
                                          <th><?php echo lang('label_pool_expire_date')?></th>
                                          <th><?php echo lang('pool_activity_codes')?></th>



                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $k=>$value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                            <td><?php echo $value["pool_title"]?></td>
                                            <td><?php echo $value["cycle_duration"]?></td>
                                            <td><?php echo $value["pool_start_date"]?></td>
                                            <td><?php echo $value["pool_expire_date"]?></td>
                                            <td><?php echo $value["ac_count"]?></td>

                                         <td>
                                             <a href="#"  data-id="<?php echo $value['id']?>" data-type="pool" class="btn btn-outline btn-danger remove_pool_btn no-border" title="Remove">
                                                 <i class="fa fa-times"></i> </a>

                                             <a href="<?php echo base_url()?>admin/tasks_pool_setting/pool_setting/<?php echo $value['id']?>" class="btn btn-outline btn-info no-border" title="Update"><i class="fa fa-edit"></i></a>

                                         </td>


                                        </td>
                                           </tr>
                                      <?php
                                     }
                                    ?>
                                  </tbody>
                              </table>
                          </div>




                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>
      <!-- /#page-wrapper -->

  </div>




    <script>
        var incidentID = "";
        var incidentObj = "";
    $(document).ready(function() {



        $(".remove_pool_btn").bind("click", function () {
            var id = $(this).data("id");
            var obj = $(this).parent().parent();

            bootbox.confirm({
                title: "Confirm delete pool",
                message: "All pool tasks will be deleted. Are you sure wants to delete?",
                buttons: {
                    'cancel': {
                        label: "Cancel",
                        className: 'btn-default'
                    },
                    'confirm': {
                        label:  "Proceed",
                        className: 'btn-danger'
                    }
                },
                callback: function(result) {
                    if(result){
                        removePoolAndAllSettings(id, obj);
                    }

                }
            });

        })

         $(function(){
             $('body').on('click','ul.pagination>li>a',function(e){
                e.preventDefault();  // prevent default behaviour for anchor tag
                var Pagination_url = $(this).attr('href'); // getting href of <a> tag

                if(!$(this).parent().hasClass("active")) {
                   // var formdata = $("#incident_form").serialize();
                    $.ajax({
                        url: Pagination_url,
                        type: 'POST',
                        data: { csrf_dtcm_token: csrf_token,},
                        success: function (data) {

                            $('#listing_container').html(data);



                        }
                    });
                }
            });


        });

  })



</script>

