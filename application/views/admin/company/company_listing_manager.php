<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_com_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row general_report">
             <div class="col-lg-6" >
                   <div class="panel panel-default">
                       <div class="panel-heading">
                           <?php echo lang('label_com_report')?>
                       </div>
                       <!-- /.panel-heading -->
                       <div class="panel-body" style="height: 400px !important;">
                           <div class="flot-chart-content" id="companies-report-chart" style="height:300px;"></div>

                       </div>
                       <!-- /.panel-body -->
                   </div>
                   <!-- /.panel -->
               </div>
             <div class="col-lg-6" >
               <div class="panel panel-default">
                   <div class="panel-heading">
                      <?php echo lang('label_com_vio_report')?>
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body" style="height: 400px !important;">
                       <div id="violation-bar-chart"></div>
                   </div>
                   <!-- /.panel-body -->
               </div>
               <!-- /.panel -->
           </div>

           </div>

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                         <div class="col-lg-3">
                          <select name="filter_company" id="filter_company" class="form-control">
                              <option value=""><?php echo lang('label_com_vio_filter')?></option>
                              <option value="violation"><?php echo lang('label_com_violation')?></option>
                              <option value="warning"><?php echo lang('label_com_warning')?></option>
                              <option value="rating"><?php echo lang('label_com_rating')?></option>
                              <option value="pending_tasks"><?php echo lang('label_com_pen')?></option>

                          </select>
                         </div>
                          <div class="col-lg-3">

                          <select name="filter_category" id="filter_category" class="form-control">
                              <option value=""><?php echo lang('label_com_sel_cat') ?></option>
                              <option value="all"><?php echo lang('label_com_all_cat')?></option>
                             <?php
                             foreach ($categories as $category) {
                                 ?>
                            <option  value="<?php echo $category['id']?>"><?php echo $category['type_name']?></option>
                             <?php
                             }
                             ?>
                          </select>
                         </div>
                          <br clear="all">
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper company_filter_tbl">
                              <table class="table table-striped table-bordered table-hover record_tbl " >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_com_name')?></th>
                                          <th><?php echo lang('label_com_license')?></th>
                                          <th><?php echo lang('label_cat_name')?></th>
                                          <th><?php echo lang('label_com_phone')?></th>
                                          <th><?php echo lang('label_com_email');?></th>
                                          <th><?php echo lang('label_com_area')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $k=>$value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                          <td><a href="<?php echo base_url()?>admin/company/company_details/<?php echo $value['id']?>"> <?php echo $value['company_name']?></a></td>
                                          <td><?php echo $value['license_info']?></td>
                                          <td><a href="#" data-id="<?php echo $value['type_id']?>" class="filter_category"> <?php echo $value['type_name']?></a></td>
                                          <td><?php echo $value['landline']?></td>
                                          <td><?php echo $value['email_address']?></td>
                                          <td><?php echo $value['area_name']?></td>

                                           </tr>
                                      <?php
                                     }
                                    ?>
                                  </tbody>
                              </table>
                          </div>
                          <div class="row"><div class="col-sm-12">
                                  <!--<div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing 51 to 57 of 57 entries</div></div>-->
                                  <div class="col-sm-12">
                                      <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                                          <?php
                                          echo $links;
                                          ?>
                                      </div></div></div>


                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>
      <!-- /#page-wrapper -->

  </div>


<script src="<?php echo base_url()?>bower_components/raphael/raphael-min.js"></script>
<script src="<?php echo base_url()?>bower_components/morrisjs/morris.min.js"></script>


<script src="<?php echo base_url()?>bower_components/flot/excanvas.min.js"></script>
<script src="<?php echo base_url()?>bower_components/flot/jquery.flot.js"></script>
<script src="<?php echo base_url()?>bower_components/flot/jquery.flot.pie.js"></script>
<script src="<?php echo base_url()?>bower_components/flot/jquery.flot.resize.js"></script>
<script src="<?php echo base_url()?>bower_components/flot/jquery.flot.time.js"></script>
<script src="<?php echo base_url()?>bower_components/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>

    <script src="<?php echo base_url()?>js/company-data-all.js"></script>
