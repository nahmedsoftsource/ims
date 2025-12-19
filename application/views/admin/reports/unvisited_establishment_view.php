<style>
    .margin-class-btn{
        margin-left: 5px;
    }

</style>

<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('unvisited_est_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->



          <br clear="all">
          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">


                          <form id="unvisited_est_form" name="unvisited_est_form">
                              <div class="col-lg-3">
                                  <input class="ajax-activity-filter unvisited_filters" name="activity_code"  placeholder="<?php echo lang('nav_task_set_activitycode')?>">

                              </div>
                              <div class="col-lg-3">

                                  <div class='input-group date' id='datetimepicker6'>
                                      <input type='text' class="form-control inactive_range unvisited_filters" id="from_date"
                                             name="from_date" value="" placeholder="<?php echo lang('label_ins_inactive_sdate')?>"/>
                                      <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                  </div>
                              </div>
                              <div class="col-lg-3">
                                  <div class='input-group date' id='datetimepicker7'>
                                      <input type='text' class="form-control inactive_range unvisited_filters" id="to_date"
                                             name="to_date" value="" placeholder="<?php echo lang('label_ins_inactive_edate')?>"/>
                                      <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                  </div>


                              </div>

                              <div class="col-lg-3">
                                  <label for="include_closed" style="padding-top: 5px;"><input type="checkbox" name="include_closed" id="include_closed" value="1" class="unvisited_filters"> Include Closed</label>
                              </div>
                              <br clear ="all">

                              <div class="col-lg-4 col-lg-offset-8">
                                  <a href="#"  class="btn btn-primary btn-success clear_unvisited_filters hidden pull-right margin-class-btn"><i class="fa fa-eraser"></i> <?php echo  lang("label_t_clear_filter")?></a>

                                  <a href="#" class="btn btn-success btn-outline export_to_excel_btn hidden pull-right margin-class-btn"><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>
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
                                          <th><?php echo lang('label_com_name_eng')?></th>
                                          <th><?php echo lang('label_com_name_arabic')?></th>
                                          <th><?php echo lang('label_com_license')?></th>
                                          <th><?php echo lang('label_est_issue_date')?></th>
                                          <th><?php echo lang('label_est_expiry_date')?></th>
                                          <th ><?php echo lang('label_com_activity_code')?></th>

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
                                          <td><a href="<?php  echo base_url()?>admin/reports/company_report_details/<?php echo $value["id"]?>" ><?php echo $value['company_name']?></a></td>
                                          <td><a href="<?php  echo base_url()?>admin/reports/company_report_details/<?php echo $value["id"]?>" ><?php echo $value['company_name_arabic']?></a></td>
                                          <td><?php echo $value['license_info']?></td>
                                          <td><?php echo $value['license_issue_date']?></td>
                                          <td><?php echo $value['license_expire_date']?></td>
                                          <td><?php echo $value['activity_code']?></td>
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

        $('.ajax-activity-filter').select2({
            placeholder: "<?php echo lang("label_com_activity_code")?>",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/company/searchActivityCodeByName/",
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

                    if(data.response == "success")
                    {
                        $.each(data.data, function(index, item){
                            results.push({
                                id: item.id,
                                text: item.text
                            });
                        });
                    }
                    return {
                        results: results
                    };
                }
            }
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
                    getUnvisitedEstablishments(Pagination_url);
                }
            });


        });

        $('.unvisited_filters').bind('blur change keyup', function () {
            $('.clear_unvisited_filters').removeClass("hidden");
            var Pagination_url = base_url+"admin/reports/unvisited_est_ajax";
            getUnvisitedEstablishments(Pagination_url);

        })

        $('.clear_unvisited_filters').bind("click", function () {

            $("#unvisited_est_form")[0].reset();
            $(".ajax-activity-filter").find("span").html("<?php echo lang("label_com_activity_code")?>")
            $('.clear_unvisited_filters').addClass("hidden");
            var Pagination_url = base_url+"admin/reports/unvisited_est_ajax";
            getUnvisitedEstablishments(Pagination_url)
        })
    })

    var xhr_company;
    function getUnvisitedEstablishments (Pagination_url) {

        var formdata = $("#unvisited_est_form").serialize()+"&csrf_dtcm_token="+csrf_token;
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

                if($('#unvisited_est_form [name="activity_code"]').val()!="")
                {
                    $(".export_to_excel_btn").removeClass("hidden");
                }else {
                    $(".export_to_excel_btn").addClass("hidden");
                }

            }
        });
    }

    function exportReportToExcel() {
        var formdata = $("#unvisited_est_form").serialize()+"&csrf_dtcm_token="+csrf_token;
        window.open(
            '<?php echo base_url()?>admin/export_report/exportUnvisitedEstablishments?'+formdata,
            '_blank' // <- This is what makes it open in a new window.
        );


    }


</script>

