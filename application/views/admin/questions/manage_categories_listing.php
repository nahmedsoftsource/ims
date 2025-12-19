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
                          <a href="<?php echo base_url()?>admin/question/add_new_category/<?php echo (isset($listID) && $listID!="")?$listID:""?>" class="btn btn-primary  pull-right margin-class-btn"><?php echo lang('add_new_category')?></a>
                          <br clear="all">
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('category_title')?></th>
                                          <th><?php echo lang('category_title_arabic')?></th>
                                          <th><?php echo lang('questions')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $value)
                                     {

                                     ?>
                                      <tr class="odd gradeX">
                                        <td><?php echo $value['name']?></td>
                                        <td><?php echo $value['name_arabic']?></td>
                                        <td><?php echo $value['questions']?></td>
                                          <td>
                                           <a href="<?php echo base_url() ?>admin/question/edit_assigned_questions/<?php echo $value['id'] ?>/<?php echo (isset($listID) && $listID!="")?$listID:""?>"
                                               class="btn btn-outline btn-info no-border" title="Add Questions"><i class="fa fa-users" title="Add Questions"></i></a>

                                              <a href="<?php echo base_url() ?>admin/question/edit_classification_category/<?php echo $value['id'] ?>/<?php echo (isset($listID) && $listID!="")?$listID:""?>"
                                                 class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>
                                              <a href="#" data-id="<?php echo $value['id'] ?>" data-type="classification_category"
                                                 class="btn btn-outline btn-danger delete_btn no-border no-border" title="Remove"><i class="fa fa-times"></i></a>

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



