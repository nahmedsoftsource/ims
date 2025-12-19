<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header">Checklist Record</h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          Checklist Record
                          <a href="<?php echo base_url()?>admin/question/add_question" class="btn btn-primary  pull-right">Add Checklist</a>
                          <br clear="all">
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th style="width: 50%">Question</th>
                                          <th>List Title</th>
                                          <th>Action</th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $key=>$list)
                                     {
                                         $class='odd';
                                         if($key%2==0)
                                             $class = 'even';
                                     ?>
                                      <tr class="<?php echo $class?> gradeX">
                                          <td><?php echo $list['question_desc']?></td>
                                          <td><?php echo $list['list_title']?></td>
                                         <td>
                                             <a href="<?php  echo base_url()?>admin/question/question_details/<?php echo $list['id']?>"  data-id="<?php echo $list['id']?>"  class="btn btn-outline btn-success">View Details</a>
                                             <a href="#"  data-id="<?php echo $list['id']?>" data-type="question" class="btn btn-outline btn-danger delete_btn no-border">
                                                 <i class="fa fa-times"></i> Delete</a>
                                             <a href="<?php  echo base_url()?>admin/question/edit_question/<?php echo $list['id']?>" class="btn btn-outline btn-info"><i class="fa fa-edit"></i> Edit</a></td>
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

