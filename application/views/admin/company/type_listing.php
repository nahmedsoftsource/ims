<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_cat_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          <?php echo lang('label_cat_heading')?>
                         <!-- <a href="<?php /*echo base_url()*/?>admin/inspectionsCategories/add_type" class="btn btn-primary  pull-right"><?php /*echo lang('label_cat_add')*/?></a>
                         --> <br clear="all">
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_cat_s_no')?></th>
                                          <th><?php echo lang('label_cat_name')?></th>
                                          <!--<th><?php /*echo lang('label_action')*/?></th>-->
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                          <td><?php echo $value['id']?></td>
                                          <td><?php echo $value['type_name']?></td>
                                          <!--<td>
                                            <a href="#" data-id="<?php /*echo $value['id'] */?>" data-type="type"
                                               class="btn btn-outline btn-danger delete_btn no-border" title="Remove">
                                                <i class="fa fa-times"></i> </a>
                                            <a href="<?php /*echo base_url() */?>admin/inspectionsCategories/edit_type/<?php /*echo $value['id'] */?>"
                                               class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a></td>


                                        </td>-->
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
