<div id="wrapper">

      <!-- Navigation -->
    <?php echo (isset($left_navigation) ? $left_navigation:""); ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('hos_listing')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <a href="<?php echo base_url()?>admin/group_hos/add_hos" class="btn btn-primary  pull-right"><?php echo lang('add_hos')?></a>
                          <br clear="all">
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('name')?></th>
                                          <th><?php echo lang('hos_id')?></th>
                                          <th><?php echo lang('username')?></th>
                                          <th><?php echo lang('group_name')?></th>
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
                                                 <td><?php echo $value['full_name']?></td>
                                                 <td><?php echo $value['hos_id']?></td>
                                                 <td><?php echo $value['username']?></td>
                                                 <td><?php echo $value['group_name']?></td>
                                                 <td><?php echo ( $value['is_active']==1)?lang("active"):lang("inactive")?></td>
                                                 <td>
                                                     <a href="#" data-id="<?php echo $value['id'] ?>" data-type="hos"
                                                        class="btn btn-outline btn-danger delete_admin_group_btn no-border no-border" title="Remove"><i class="fa fa-times"></i></a>
                                                     <a href="<?php echo base_url() ?>admin/group_hos/edit_hos/<?php echo $value['id'] ?>"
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


                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>
      <!-- /#page-wrapper -->

  </div>



