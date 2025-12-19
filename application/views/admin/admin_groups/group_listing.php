<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('group_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <a href="<?php echo base_url()?>admin/groups/add_group" class="btn btn-primary  pull-right"><?php echo lang('add_group')?></a>
                          <br clear="all">
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('group_name')?></th>
                                          <th><?php echo lang('group_name_arabic')?></th>
                                          <th><?php echo lang('inspectors')?></th>
                                          <th><?php echo lang('checlist')?></th>
                                          <th><?php echo lang('hos')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                          <td><?php echo $value['group_name']?></td>
                                          <td><?php echo $value['group_name_arabic']?></td>
                                          <td><?php echo $value['groupInspectors']?></td>
                                          <td><?php echo $value['groupCheckList']?></td>
                                          <td><?php echo $value['groupHOS']?></td>
                                          <td>
                                            <a href="#" data-id="<?php echo $value['id'] ?>" data-type="admin_group"
                                               class="btn btn-outline btn-danger delete_group_btn no-border no-border" title="Remove"><i class="fa fa-times"></i></a>
                                            <a href="<?php echo base_url() ?>admin/groups/edit_group/<?php echo $value['id'] ?>"
                                               class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>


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



