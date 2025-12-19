<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_area_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          <?php echo lang('label_area_heading')?>
                          <a href="<?php echo base_url()?>admin/company/add_area" class="btn btn-primary  pull-right"><?php echo lang('label_area_add')?></a>
                          <br clear="all">
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
											<th><?php echo lang('label_area_name')?></th>
										   <th><?php echo lang('label_area_name_arabic')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $area)
                                     {
                                        
                                     ?>
                                      <tr class="odd gradeX">
                                          <td><?php echo $area['area_name']?></td>
                                          <td><?php echo $area['area_name_arabic']?></td>
                                          <td>
                                              <a href="#" data-id="<?php echo $area['id'] ?>" data-type="area"
                                                 class="btn btn-outline btn-danger delete_btn no-border">
                                                  <i class="fa fa-times"></i> </a>
                                              <a href="<?php echo base_url() ?>admin/company/edit_area/<?php echo $area['id'] ?>"
                                                 class="btn btn-outline btn-info no-border"><i class="fa fa-edit"></i></a></td>


                                          </td>
                                           </tr>
                                      <?php
                                     }
                                    ?>
                                  </tbody>
                              </table>
                          </div>

                          <div class="row"><div class="col-sm-6">
                                                           <!--<div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing 51 to 57 of 57 entries</div></div>-->
                               <div class="col-sm-6">
                                   <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                                       <?php
                                       echo $links;
                                       ?>
                                       <!--<ul class="pagination">
                                           <li class="paginate_button previous" aria-controls="dataTables-example" tabindex="0" id="dataTables-example_previous"><a href="#">Previous</a></li>
                                           <li class="paginate_button " aria-controls="dataTables-example" tabindex="0"><a href="#">1</a></li>
                                           <li class="paginate_button " aria-controls="dataTables-example" tabindex="0"><a href="#">2</a></li>
                                           <li class="paginate_button " aria-controls="dataTables-example" tabindex="0"><a href="#">3</a></li>
                                           <li class="paginate_button " aria-controls="dataTables-example" tabindex="0"><a href="#">4</a></li>
                                           <li class="paginate_button " aria-controls="dataTables-example" tabindex="0"><a href="#">5</a></li>
                                           <li class="paginate_button active" aria-controls="dataTables-example" tabindex="0"><a href="#">6</a></li>
                                           <li class="paginate_button next disabled" aria-controls="dataTables-example" tabindex="0" id="dataTables-example_next"><a href="#">Next</a></li>
                                       </ul>--></div></div></div>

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

