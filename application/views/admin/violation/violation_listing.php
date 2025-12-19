<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_mv_heading')?></h1>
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
                                          <th><?php echo lang('label_mv_title')?></th>
                                          <th><?php echo lang('label_mv_title_arabic')?></th>
                                          <th><?php echo lang('label_mv_code')?></th>
                                          <th><?php echo lang('label_mv_f_amt')?></th>
                                          <th><?php echo lang('label_mv_s_amt')?></th>
                                          <th><?php echo lang('label_mv_t_amt')?></th>
                                          <th><?php echo lang('label_mv_for_amt')?></th>
                                         <!-- <th><?php /*echo lang('label_mv_note')*/?></th>-->
                                          <?php /*if(is_granted()){*/?><!--
                                          <th><?php /*echo lang('label_action')*/?></th>--><?php /*} */?>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                          <td>
                                              <?php
                                              if(isset($value["is_canceled"]) && $value["is_canceled"]==1){
                                                  echo "<strike>".$value['violation_name']."</strike>";
                                              }else{
                                                  echo $value['violation_name'];
                                              }
                                              ?>

                                          </td>
                                          <td><?php echo $value['violation_name_arabic']?></td>
                                          <td><?php echo $value['violation_code']?></td>
                                          <td><?php echo $value['first_amount']?></td>
                                          <td><?php echo $value['second_amount']?></td>
                                          <td><?php echo $value['third_amount']?></td>
                                          <td><?php echo $value['fourth_amount']?></td>
                                         <!-- <td><?php /*echo $value['notes']*/?></td>-->
                                          <?php /*if(is_granted()){ */?><!--<td>
                                            <a href="#" data-id="<?php /*echo $value['id'] */?>" data-type="violation"
                                               class="btn btn-outline btn-danger delete_btn"><i class="fa fa-times"></i> <?php /*echo lang('label_delete')*/?></a>
                                            <a href="<?php /*echo base_url() */?>admin/violation/edit_violation/<?php /*echo $value['id'] */?>"
                                               class="btn btn-outline btn-info"><i class="fa fa-edit"></i> <?php /*echo lang('label_edit')*/?></a></td>


                                        </td>--><?php /*} */?>
                                           </tr>
                                      <?php
                                     }
                                    ?>
                                  </tbody>
                              </table>
                          </div>

                          <div class="row">
                              <div class="col-sm-12">
                                  <?php   if($to_no > 0){
                                  ?>
                                  <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo $start_no;?> to <?php echo $to_no;?> of <?php echo $total_no;?> records</div></div>
                              <?php } ?>
                              <div class="col-sm-12">

                                  <div class="dataTables_paginate paging_simple_numbers"
                                       id="dataTables-example_paginate">
                                      <?php
                                      //render pagination
                                      echo $links;
                                      ?>
                                  </div>
                              </div>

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


