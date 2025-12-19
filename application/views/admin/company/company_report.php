<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header">Company Report</h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row clearfix">
              <div class="col-md-12 column">

                  <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/company/add_area">
                      <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                      <div class="form-group form_listing">
                    <div class="form-group">
                          <label class="col-sm-1 control-label" for="form_type"></label>
                          <div class="col-sm-4">

                              <select name="company_id" id="company_id" class="form-control comp_report_type">
                                  <option value="">Select Company</option>
                                  <?php
                                  foreach($data as $value)
                                      {
                                   ?>
                                      <option value="<?php echo $value['id'] ?>" ><?php echo $value['company_name'] ?></option><?php
                                  }
                                  ?>
                              </select>


                          </div>
                      </div>
                     <!-- <div class="form-group">
                          <label class="col-sm-1 control-label" for="form_type"></label>
                          <div class="col-sm-4">

                              <select name="type" id="type" class="form-control comp_report_type">
                                  <option value="">Select Report Type</option>
                                  <option value="5">General Report</option>
								  <option value="1">No of Violations</option>
                                  <option value="2">Total Inspections</option>
                                  <option value="3">Total Successful</option>
                                  <option value="4">Total UnSuccessfull</option>
                                  

                              </select>


                          </div>
                      </div>-->
                  </div>
                  </form>

              </div>
          </div>
          <div class="row report_container"> </div>
           <div class="row general_report">
            <div class="col-lg-6">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          Companies Report
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" style="height: 400px !important;">
                          <div class="flot-chart-content" id="companies-report-chart" style="height:300px;"></div>

                      </div>
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
                <div class="col-lg-6">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          Violation Report
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" style="height: 400px !important;">
                          <div id="violation-bar-chart"></div>
                      </div>
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
                <div class="col-lg-6">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          Warning Report
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" style="height: 350px !important;">
                          <div id="warning-bar-chart"></div>
                      </div>
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
               <div class="col-lg-6">
                   <div class="panel panel-default">
                       <div class="panel-heading">
                       Report Summary
                       </div>
                       <!-- /.panel-heading -->
                       <div class="panel-body" style="height: 350px !important;">
                           <div class="table-responsive">
                               <table class="table table-striped table-bordered table-hover">
                                   <tbody class="ins-record-tbl">

                                   <tr><th>Pending Tasks</th><td>32%</td></tr>
                                   <tr><th>Active Tasks</th><td>23%</td></tr>
                                   <tr><th>Completed Tasks</th><td>45%</td></tr>
                                   <tr><th>Total Violations</th><td>22</td></tr>
                                   <tr><th>Most Violations to Company</th><td><a href="<?php echo base_url()?>admin/company/company_details/13"> AL MAHA TRAVEL & TOURISM (L.L.C)</a></td></tr>
                                    <tr><th>Total Warnings</th><td>20</td></tr>
                                    <tr><th>Most Warnings to Company</th><td><a href="<?php echo base_url()?>admin/company/company_details/13">AL MAHA TRAVEL & TOURISM (L.L.C)</a></td></tr>

                                   </tbody>
                               </table>
                          </div>
                       </div>
                       <!-- /.panel-body -->
                   </div>
                   <!-- /.panel -->
               </div>
          </div>
        <div class="row individual_report" >
            <div class="col-lg-6">
            <div class="panel panel-default">
                <div class="panel-heading">
                    Company Report
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body" style="height: 400px !important;">
                    <div class="flot-chart-content" id="individual-company-bar-chart" style="height:300px;"></div>

                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
        </div>
            <div class="col-lg-6">
              <div class="panel panel-default">
                  <div class="panel-heading">
                      Violation Report
                  </div>
                  <!-- /.panel-heading -->
                  <div class="panel-body" style="height: 400px !important;">
                      <div id="company-violation-bar-chart"></div>
                  </div>
                  <!-- /.panel-body -->
              </div>
              <!-- /.panel -->
          </div>
            <div class="col-lg-6">
              <div class="panel panel-default">
                  <div class="panel-heading">
                      Warning Report
                  </div>
                  <!-- /.panel-heading -->
                  <div class="panel-body" style="height: 350px !important;">
                      <div id="company-warning-bar-chart"></div>
                  </div>
                  <!-- /.panel-body -->
              </div>
              <!-- /.panel -->
          </div>
            <div class="col-lg-6">
                <div class="panel panel-default">
                   <div class="panel-heading">
                   Report Summary
                   </div>
                   <!-- /.panel-heading -->
                   <div class="panel-body" style="height: 350px !important;">
                       <div class="table-responsive">
                           <table class="table table-striped table-bordered table-hover">
                               <tbody class="ins-record-tbl">

                               <tr><th>Successfull Tasks</th><td>57%</td></tr>
                               <tr><th>UnSuccessfull Tasks</th><td>43%</td></tr>
                               <tr><th>Completed Tasks</th><td>45%</td></tr>
                               <tr><th>Total Violations</th><td>8</td></tr>
                               <tr><th>Most Violation code</th><td>Code 102(300 AED)</td></tr>
                               <tr><th>Total Warnings</th><td>10</td></tr>
                                <tr><th>Last Warning Duration</th><td>3 Weeks</td></tr>

                               </tbody>
                           </table>
                      </div>
                   </div>
                   <!-- /.panel-body -->
               </div>
               <!-- /.panel -->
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

    <script src="<?php echo base_url()?>js/company-data.js"></script>



