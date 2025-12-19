<div id="wrapper">

      <!-- Navigation -->
    <?php echo (isset($left_navigation))?$left_navigation:""; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_email_config_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          <div class="col-md-12">
                              <a href="<?php echo base_url()?>admin/configuration/add_vio_email_config" class="btn btn-primary  pull-right margin-class-btn"><?php echo lang('new_email_configuration')?></a>

                          </div>
                          <br clear="all">


                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_email')?></th>
                                          <th><?php echo lang('label_violations')?></th>
                                          <th><?php echo lang('label_action')?></th>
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

                                                 <td><?php echo (isset($value['email_address']))?$value['email_address']:""?> </td>
                                                 <td><?php echo (isset($value['violationListing']))?$value['violationListing']:""?> </td>
                                                 <td>
                                                 <?php if(is_granted()){ ?>

                                                     <a href="#"  data-id="<?php echo $value['id']?>" data-type="email_config_violation" class="btn btn-outline btn-danger delete_btn no-border" title="Remove">
                                                         <i class="fa fa-times"></i> </a>

                                                     <a href="<?php echo base_url() ?>admin/configuration/edit_email_config/<?php echo $value['id'] ?>"
                                                        class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>


                                                 </td>
                                             </td><?php } ?>
                                             </tr>
                                             <?php
                                         }
                                     }

                                    ?>
                                  </tbody>
                              </table>
                          </div>

                          <div class="row">
                              <div class="col-sm-12">
                                  <?php   if((isset($to_no)) && $to_no > 0){
                                  ?>
                                  <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo (isset($start_no) && $start_no);?> to <?php echo $to_no;?> of <?php echo (isset($total_no))?$total_no:0;?> records</div></div>
                              <?php } ?>
                              <div class="col-sm-12">

                                  <div class="dataTables_paginate paging_simple_numbers"
                                       id="dataTables-example_paginate">
                                      <?php
                                      //render pagination
                                      echo (isset($links))?$links:"";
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


