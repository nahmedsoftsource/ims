<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_heading_assigned')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <!--<a href="<?php /*echo base_url()*/?>admin/inspector/add_assigned_group" class="btn btn-primary  pull-right"><?php /*echo lang('label_assigng')*/?></a>
                          <br clear="all">-->
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_assigngroups')?></th>
                                          <th><?php echo lang('label_heading_inspector')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $value)
                                     {
                                         $inspectors = array();
                                         if($value['inspectors']!="")
                                            $inspectors  =  explode(",", $value['inspectors']);

                                     ?>
                                      <tr class="odd gradeX">
                                        <td><?php echo $value['group_name']?></td>
                                          <td>
                                              <?php
                                              foreach($inspectors as $inspector)
                                              {
                                                  $inspector_data = explode('-', $inspector)
                                              ?>
                                              <a href="<?php echo base_url()?>admin/inspector/details/<?php echo $inspector_data[0]?>"><?php echo $inspector_data[1]?></a><br>
                                              <?php
                                              }
                                              ?>

                                          </td>
                                          <td>
                                           <!-- <a href="#" data-id="<?php /*echo $value['id'] */?>" data-type="agroup"
                                               class="btn btn-outline btn-danger delete_btn no-border" title="Remove"> <i class="fa fa-times"></i></a>
                                              --><a href="<?php echo base_url() ?>admin/inspector/edit_assigned_group/<?php echo $value['id'] ?>"
                                               class="btn btn-outline btn-info no-border" title="Assign Group"><i class="fa fa-users" title="Assign Group"></i></a></td>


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



