<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('inspector_listing')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">


                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" id="inspector_container">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('name')?></th>
                                          <th><?php echo lang('employee_id')?></th>
                                          <th><?php echo lang('username')?></th>
                                          <th><?php echo lang('assigned_group')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                          <th><?php echo lang('status')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     if(isset($data) && is_array($data) && count($data) > 0)
                                     {
                                         foreach($data as $value)
                                         {
                                             ?>
                                             <tr class="odd gradeX">
                                                 <td><?php echo $value['first_name']?></td>
                                                 <td><?php echo ($value['employee_id']!="")?$value['employee_id']:""?></td>
                                                 <td><?php echo ($value['username']!="")?$value['username']:""?></td>
                                                 <td><?php echo ($value['group_name']!="")?$value['group_name']:""?></td>
                                                 <td><?php echo  ($value['is_active']==1)?lang("active"):lang("inactive")?></td>

                                                 <td>

                                                     <a href="<?php echo base_url() ?>admin/group_inspectors/edit_inspector/<?php echo $value['id'] ?>"
                                                        class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>


                                                 </td>




                                                 </td>
                                             </tr>
                                             <?php
                                         }
                                     }

                                    ?>
                                  </tbody>
                              </table>
                          </div>

                          <div class="row"><div class="col-sm-12">
                                  <?php   if(isset($to_no) &&  $to_no > 0){
                                  ?>
                                  <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo isset($start_no)?$start_no:0;?> to <?php echo $to_no;?> of <?php echo isset($total_no)?$total_no:0;?> records</div></div>
                              <?php } ?>
                              <div class="col-sm-12">
                                  <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                                      <?php
                                      echo isset($links)?$links:"";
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

<script>

    $(document).ready(function(){

        $(function(){
            $('body').on('click','ul.pagination>li>a',function(e){
                e.preventDefault();  // prevent default behaviour for anchor tag
                var Pagination_url = $(this).attr('href'); // getting href of <a> tag

                if(!$(this).parent().hasClass("active"))
                {

                    $.ajax({
                        url:Pagination_url,
                        type:'POST',
                        data:{ csrf_dtcm_token:csrf_token, },
                        success:function(data){

                            $('#inspector_container').html(data);

                            $('.record_tbl').DataTable({
                                responsive: true,
                                paging: false,
                                info:false
                            });

                            avoid_hash();

                            // $('table').addClass('table');
                        }
                    });

                }
            });


        });

    })



    //  google.maps.event.addDomListener(window, 'load', initialize);
</script>



