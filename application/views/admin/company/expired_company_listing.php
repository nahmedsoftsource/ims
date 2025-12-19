
<div id="wrapper">

      <!-- Navigation -->
    <?php echo isset($left_navigation)?$left_navigation:""; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_expired_listing')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->



          <br clear="all">
          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">


                          <form id="company_form" action="<?php echo base_url()?>admin/export_report/exportExpiredEstablishmentsReport" method="post" target="_blank">
                              <div class="col-md-4">
                                  <input type="text" name="license_no" id="license_no" placeholder="<?php echo lang("label_com_license")?>" class="form-control exp_com_filters">
                              </div>

                              <div class="col-md-4">
                                  <input type="text" name="name" id="name" placeholder="<?php echo lang("label_com_name")?>" class="form-control exp_com_filters">
                              </div>

                              <div class="col-md-4">
                                  <select class="form-control exp_com_filters" name="openStatus" id="openStatus">
                                      <option value=""><?php echo lang("label_com_status")?></option>
                                      <option value="0" selected><?php echo lang("status_open")?></option>
                                      <option value="1" ><?php echo lang("status_closed")?></option>
                                  </select>
                              </div>

                              <div class="col-md-4" >
                                  <div class='input-group date' id='datetimepicker6'>
                                      <input type='text' class="form-control exp_com_filters" id="start_date"
                                             name="start_date" value="<?php echo isset($start_date)?$start_date:""?>" placeholder="<?php echo lang('from_date')?>"/>
                                      <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                                  </div>

                              </div>
                              <div class="col-md-4">

                                  <div class='input-group date' id='datetimepicker7'>
                                      <input type='text' class="form-control exp_com_filters" id="end_date"
                                             name="end_date" value="<?php echo isset($end_date)?$end_date:""?>" placeholder="<?php echo lang('to_date')?>"/>
                                      <span class="input-group-addon">
                                    <span class="glyphicon glyphicon-calendar"></span>
                                </span>
                                  </div>

                              </div>


                              <div class="col-md-4">
                                  <select class="form-control exp_com_filters" name="activity_code" id="activity_code">
                                      <option value=""><?php echo lang("label_com_activity_code_Select")?></option>
                                      <?php
                                      if(isset($activityCodes) && is_array($activityCodes) && count($activityCodes) > 0)
                                      {
                                          foreach ($activityCodes as $ac)
                                          {
                                              ?><option value="<?php echo $ac["id"]?>"><?php echo ($site_lang=="english")?$ac["activity_name"]." (".$ac["activity_code"].")": " (".$ac["activity_code"].") ".$ac["activity_name_arabic"]?></option> <?php
                                          }
                                      }
                                      ?>
                                  </select>
                                  <!-- <input class="ajax-activity-filter exp_com_filters" name="activity_code"  placeholder="<?php /*echo lang('nav_task_set_activitycode')*/?>">
-->
                               </div>

                              <div class="col-md-12 ">
                                  <a href="#"  class="btn btn-primary btn-success clear_exp_com_filters hidden pull-right ml-3 "><i class="fa fa-eraser"></i> <?php echo  lang("label_t_clear_filter")?></a>

                                  <a href="#" class="btn btn-success btn-outline export_to_excel_btn  pull-right ml-3"><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>


								  <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate filter-loader spin pull-right ml-2 mr-2  hidden " style="margin-top: 6px;"></span>
								  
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
                                          <th><?php echo lang('label_com_name')?></th>
                                          <th><?php echo lang('label_com_name_arabic')?></th>
                                          <th><?php echo lang('label_com_license')?></th>
                                          <th><?php echo lang('label_com_lid')?></th>
                                          <th><?php echo lang('label_com_led')?></th>
                                          <th><?php echo lang('label_com_status')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     if(isset($data) && is_array($data) && count($data) > 0)
                                     {
                                         foreach($data as $k=>$value)
                                         {
                                             ?>
                                             <tr class="odd gradeX">
                                                 <td><a href="<?php  echo base_url()?>admin/reports/company_report_details/<?php echo $value["id"]?>" ><?php echo $value['company_name']?></a></td>
                                                 <td><a href="<?php  echo base_url()?>admin/reports/company_report_details/<?php echo $value["id"]?>" ><?php echo $value['company_name_arabic']?></a></td>
                                                 <td><?php echo $value['license_info']?></td>
                                                 <td><?php echo $value['license_issue_date']?></td>
                                                 <td><?php echo $value['license_expire_date']?></td>
                                                 <td>
                                                     <?php
                                                     if(isset($value["is_closed"]) && $value["is_closed"]==0)
                                                     {
                                                         echo lang("status_open");
                                                     }else
                                                     {
                                                         echo lang("status_closed");
                                                     }
                                                     ?>
                                                 </td>


                                                 <td>
                                                     <a href="#"   class="btn btn-outline btn-success company_detail_btn no-border" data-id="<?php echo $value["id"]?>" title="Details"><i class="fa fa-eye"></i></a>
                                                    <a href="<?php echo base_url()?>/admin/task/add_task?id=<?php echo $value["id"]?>"  target="_blank"  class="btn btn-outline btn-primary no-border" data-id="<?php echo $value["id"]?>" title="Assign Task"><i class="fa fa-plus"></i></a>

                                                 </td>


                                                 </td>
                                             </tr>
                                             <?php
                                         }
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
<div class="modal " id="companyDetailModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title">Company Details</h4>
                      </div>
                      <div class="modal-body company_detail_container">

                      </div>
                      <div class="modal-footer" >

                          <a href="#" target="_blank" class="mark_closed btn btn-danger pull-left "><?php echo lang("mark_closed")?></a>
                          <a href="#" target="_blank" class="mark_open btn btn-success pull-left "><?php echo lang("re_open")?></a>


                          <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
                      </div>
                  </div>
                  <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->
<script>
    var Pagination_url = base_url+"admin/company/expiredLicensesAjax";
    $(document).ready(function() {

        if($("#start_date").val()!="" || $("#end_date").val()!="" || $("#openStatus").val()!="")
        {
            $('.clear_exp_com_filters').removeClass("hidden");
        }
        $('.date').datetimepicker({format: 'YYYY-MM-DD'});
        $("#datetimepicker6").on("dp.change", function (e) {
            $('#datetimepicker7').data("DateTimePicker").minDate(e.date);});

        $(".export_to_excel_btn").bind("click", function () {
            exportReportToExcel();
        });

        $(".mark_open").bind("click", function () {
            var companyID = $("#selected_company_id").val();
            var status = "open";
            changeCompanyStatus(companyID, status)

        })

        $(".mark_closed").bind("click", function () {
            var companyID = $("#selected_company_id").val();
            var status = "closed";
            changeCompanyStatus(companyID, status)

        })


        $(function(){
            $('body').on('click','ul.pagination>li>a',function(e){
                e.preventDefault();  // prevent default behaviour for anchor tag
                var Pagination_url = $(this).attr('href'); // getting href of <a> tag

                if(!$(this).parent().hasClass("active")) {
                    getExpCompanyListing(Pagination_url);
                }
            });


        });

        $('.exp_com_filters').bind('blur change keyup', function () {
            $('.exp_com_filters').removeClass("hidden");
            var Pagination_url = base_url+"admin/company/expiredLicensesAjax";
            getExpCompanyListing(Pagination_url)

        })

        $('.clear_exp_com_filters').bind("click", function () {
            $("#company_form")[0].reset();
            $("#openStatus").val("");
            $("#start_date").val("");
            $("#end_date").val("");
            $(".select2").select2("val", "");
            $(".ajax-activity-filter").find("span").html("<?php echo lang("label_com_activity_code")?>")

            $('.clear_exp_com_filters').addClass("hidden");

            getExpCompanyListing(Pagination_url)
        })
    })

    var xhr_company;
    function getExpCompanyListing(Pagination_url) {

	$(".filter-loader").removeClass("hidden");
		
        var formdata = $("#company_form").serialize()+"&csrf_dtcm_token="+csrf_token;
        if( xhr_company != null ) {
            xhr_company.abort();
            xhr_company = null;
        }

        xhr_company  =  $.ajax({
            url: Pagination_url,
            type: 'POST',
            data:formdata,
            success: function (data) {

                if(
                    $("#license_no").val()==""
                    && $("#name").val()==""
                    && $("#openStatus").val()==""
                    && $("#start_date").val()==""
                    && $("#end_date").val()==""
                    && $('#company_form [name="activity_code"]').val()==""
                )
                {
                    $('.clear_exp_com_filters').addClass("hidden");
                    //$('.export_to_excel_btn').addClass("hidden");
                }else {
                    $('.clear_exp_com_filters').removeClass("hidden");
                }


                $('#listing_container').html(data);
                $('.company_detail_btn').bind('click', function () {
                    getCompanyDetailById($(this).data("id"));
                })
                // $('table').addClass('table');

                $('.record_tbl').DataTable({
                    responsive: true,
                    paging: false,
                    info:false,
                    "order": []
                });
				
				$(".filter-loader").addClass("hidden");

                avoid_hash();
            }
        });
    }

    function exportReportToExcel() {
        $("#company_form").submit();
        /*
        var formdata = $("#company_form").serialize()+"&csrf_dtcm_token="+csrf_token;
        window.open(
            '<?php echo base_url()?>admin/export_report/exportExpiredEstablishmentsReport?'+formdata,
            '_blank' // <- This is what makes it open in a new window.
        );
*/

    }


</script>

