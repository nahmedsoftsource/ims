
<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('ins_time_off_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->



          <br clear="all">
          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">


                          <form id="inspector_off_form">
                              <div class="col-lg-3">
                                  <select name="inspectorID" id="inspectorID" class="form-control ins_off_filters">
                                      <option value=""><?php echo lang('label_select_ins')?></option>
                                      <?php
                                      foreach($inspectorList as $ins){
                                          ?><option value="<?php echo $ins["id"]; ?>"><?php echo $ins["first_name"]?></option> <?php
                                      }
                                      ?>

                                  </select>
                              </div>
                              <div class="col-lg-3">

                                  <div class='input-group date' id='datetimepicker6'>
                                      <input type='text' class="form-control inactive_range ins_off_filters" id="inactive_from"
                                             name="inactive_from" value="" placeholder="<?php echo lang('label_ins_inactive_from')?>"/>
                                      <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                  </div>
                              </div>
                              <div class="col-lg-3">
                                  <div class='input-group date' id='datetimepicker7'>
                                      <input type='text' class="form-control inactive_range ins_off_filters" id="inactive_to"
                                             name="inactive_to" value="" placeholder="<?php echo lang('label_ins_inactive_to')?>"/>
                                      <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                  </div>


                              </div>

                              <div class="col-md-3">
                                  <a href="#"  class="btn btn-primary btn-success clear_com_filters hidden"><i class="fa fa-eraser"></i> <?php echo  lang("label_t_clear_filter")?></a>

                                  <a href="#" class="btn btn-success btn-outline export_to_excel_btn "><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>
                              </div>
                          </form>
<br clear="all">

                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" id="listing_container">
                          <div class="dataTable_wrapper company_listing" id="company_listing">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_com_ins_name')?></th>
                                          <th><?php echo lang('label_ins_inactive_from')?></th>
                                          <th><?php echo lang('label_ins_inactive_to')?></th>
                                          <th><?php echo lang('label_ins_inactive_notes')?></th>

                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $k=>$value)
                                     {
                                         $inactiveFrom = "";
                                         $inactiveTo = "";

                                       /*  if($value['inactive_edate']!="" && strtotime($value['inactive_edate']) >= strtolower(date("Y-m-d", time())))
                                         {

                                         }*/

                                     ?>
                                      <tr class="odd gradeX">
                                          <td><?php echo $value['first_name']?></td>
                                          <td><?php echo $value['inactive_sdate']?></td>
                                          <td><?php echo $value['inactive_edate']?></td>
                                          <td><?php echo $value['inactive_note']?></td>
                                           </tr>
                                      <?php
                                     }
                                    ?>
                                  </tbody>
                              </table>
                          </div>
                          <div class="row"><div class="col-sm-12">
                                  <?php   if($to_no > 0){
                                  ?>
                                  <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo $start_no;?> to <?php echo $to_no;?> of <?php echo $total_no;?> records</div></div>
                              <?php } ?>
                              <div class="col-sm-12">

                                  <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                                          <?php
                                          echo $links;
                                          ?>
                                      </div></div></div>



                  </div>


                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>
      <!-- /#page-wrapper -->

  </div>
          <!-- /.modal -->
<script>
    $(document).ready(function() {


        $(".export_to_excel_btn").bind("click", function () {
            exportReportToExcel();
        });

        $('#datetimepicker6').datetimepicker({format: 'YYYY-MM-DD'});
        $('#datetimepicker7').datetimepicker({
            format: 'YYYY-MM-DD'

        });


        $("#datetimepicker6").on("dp.change", function (e) {

            $('#datetimepicker7').data("DateTimePicker").minDate(e.date);
        });

        $(function(){
            $('body').on('click','ul.pagination>li>a',function(e){
                e.preventDefault();  // prevent default behaviour for anchor tag
                var Pagination_url = $(this).attr('href'); // getting href of <a> tag

                if(!$(this).parent().hasClass("active")) {
                    getInspectorOffSummary(Pagination_url);
                }
            });


        });

        $('.ins_off_filters').bind('blur change keyup', function () {
            $('.clear_com_filters').removeClass("hidden");
            var Pagination_url = base_url+"admin/reports/inspector_time_off_ajax";
            getInspectorOffSummary(Pagination_url);
            console.log("here");

        })

        $('.clear_com_filters').bind("click", function () {
            $("#inspector_off_form")[0].reset();

            $('.clear_com_filters').addClass("hidden");
            var Pagination_url = base_url+"admin/reports/inspector_time_off_ajax";
            getInspectorOffSummary(Pagination_url)
        })
    })

    var xhr_company;
    function getInspectorOffSummary(Pagination_url) {





        var formdata = $("#inspector_off_form").serialize()+"&csrf_dtcm_token="+csrf_token;
        if( xhr_company != null ) {
            xhr_company.abort();
            xhr_company = null;
        }

        xhr_company  =  $.ajax({
            url: Pagination_url,
            type: 'POST',
            data:formdata,
            success: function (data) {
                $('#listing_container').html(data);

                $('.record_tbl').DataTable({
                    responsive: true,
                    paging: false,
                    info:false,
                    "order": []
                });

            }
        });
    }

    function exportReportToExcel() {
        var formdata = $("#inspector_off_form").serialize()+"&csrf_dtcm_token="+csrf_token;
        window.open(
            '<?php echo base_url()?>admin/export_report/exportInspectorOffSummary?'+formdata,
            '_blank' // <- This is what makes it open in a new window.
        );


    }


</script>

