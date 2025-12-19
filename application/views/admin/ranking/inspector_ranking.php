<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_ins_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">

                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_ins_name')?></th>
                                          <th><?php echo lang('label_comp_earned_points')?></th>
                                          <th><?php echo lang('label_ins_feedback_rating')?></th>

                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                          <td><a href="<?php echo base_url()?>admin/inspector/inspector_details/<?php echo $value['id']?>"><?php echo $value['name']?></a> </td>
                                          <td><?php echo $value['total_earned_points']?></td>
                                          <td>

                                              <input id="ins-rating" value="<?php echo $value['feedback']?>" disabled type="number" data-symbol="&#xf005;" data-glyphicon="false" data-rating-class="rating-fa"  class="rating" min=0 max=5  data-size="sm">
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


