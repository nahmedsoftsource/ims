<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('sla_settings')?></h1>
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
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_sla_status')?></th>
                                          <th><?php echo lang('label_sla_time')?></th>
                                          <th><?php echo lang('label_sla_days_off')?></th>
                                          <th><?php echo lang('label_sla_from_time')?></th>
                                          <th><?php echo lang('label_sla_to_time')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                          <td><?php echo $value['sla_status']?></td>
                                          <td><?php echo $value['sla_time']?></td>
                                          <td><?php echo $value['days_off']?></td>
                                          <td><?php echo $value['start_time']?></td>
                                          <td><?php echo $value['end_time']?></td>
                                          <td>

                                            <a href="<?php echo base_url() ?>admin/Ind_complaint/edit_sla_setting/<?php echo $value['id'] ?>"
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



