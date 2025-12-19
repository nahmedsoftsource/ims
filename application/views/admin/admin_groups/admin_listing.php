<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('admin_listing')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <a href="<?php echo base_url()?>admin/group_admin/add_admin" class="btn btn-primary  pull-right"><?php echo lang('add_new_admin')?></a>
                          <br clear="all">
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('username')?></th>
                                          <th><?php echo lang('admin_type')?></th>
                                          <th><?php echo lang('assigned_group')?></th>
                                          <th><?php echo lang('status')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                          <td><?php echo $value['admin_name']?></td>
                                          <td><?php
                                              if($value['role']=="bsadmin")
                                              {
                                                  echo  lang("business_admin");
                                              }
                                              else if($value['role']=="itadmin") {
                                                  echo lang("it_admin");
                                              }
                                              else if($value['role']=="cst") {
                                                  echo  lang("cst");
                                              }
                                              ?></td>
                                          <td><?php echo ($value['group_name']!="")?$value['group_name']:""?></td>
                                          <td><?php echo ($value['admin_status']==1)? lang("active"):lang("inactive")?></td>
                                          <td>
                                            <a href="#" data-id="<?php echo $value['admin_id'] ?>" data-type="admin"
                                               class="btn btn-outline btn-danger delete_admin_group_btn no-border no-border" title="Remove"><i class="fa fa-times"></i></a>
                                            <a href="<?php echo base_url() ?>admin/group_admin/edit_admin/<?php echo $value['admin_id'] ?>"
                                               class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>

                                              <!--<a href="<?php /*echo base_url() */?>admin/group_admin/change_password/<?php /*echo $value['admin_id'] */?>"
                                               class="btn btn-outline btn-info no-border" title="Change Password"><i class="fa fa-key"></i></a>
-->

                                          </td>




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
      <!-- /#page-wrapper -->

  </div>



