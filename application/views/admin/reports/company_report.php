<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_cr_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row clearfix">
              <div class="col-md-12 column">

                  <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/company/add_area">
                  <div class="form-group form_listing">
                    <div class="form-group">
                          <label class="col-sm-1 control-label" for="form_type"></label>
                          <div class="col-sm-4">

                              <input class="ajax-company-filter comp_report_type" name="company_id" id="company_id"  placeholder="<?php echo lang('label_t_all_comp')?>">

                          </div>
                      </div>

                  </div>
                  </form>

              </div>
          </div>

          <div class="row general_container">
              <!-- /.col-lg-6 -->
              <div class="col-lg-6">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          <?php echo lang('label_ir_status_report')?>
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" style="height: 350px !important;">
                          <div class="flot-chart-content" id="inspectors-report-chart" style="height:300px;"></div>
                      </div>
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <div class="col-lg-6">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          <?php echo lang('label_ir_t_report')?>
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" style="height: 350px !important;">
                          <div class="flot-chart-content" id="task-report-chart" style="height:300px;"></div>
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
<script>
    $(document).ready(function(){

        getCompanyGeneralReport('general');
        $('.ajax-company-filter').select2({
            placeholder: "Select Company",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/company/searchCompanyByName/",
                dataType: 'json',
                quietMillis: 100,
                data: function (term) {
                    return {
                        query: term,
                        csrf_dtcm_token:csrf_token
                    };
                },
                results: function (data) {
                    var results = [];
                    $.each(data.data, function(index, item){
                        results.push({
                            id: item.id,
                            text: item.text
                        });
                    });
                    return {
                        results: results
                    };
                }
            }
        });


    })

</script>



