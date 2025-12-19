
<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_com_ac_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->



          <br clear="all">
          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">


                          <form id="company_form" method="post" target="_blank" action="<?php echo base_url()?>admin/export_report/exportAcEstablishmentsReport">



                               <div class="col-lg-3">
                                   <input class="ajax-activity-filter com_filters" name="activity_code"  placeholder="<?php echo lang('nav_task_set_activitycode')?>">

                               </div>
                              <div class="col-md-1 col-md-offset-8 pull-right">
                                 <!-- <a href="#"  class="btn btn-primary btn-success clear_com_filters hidden"><i class="fa fa-eraser"></i> <?php /*echo  lang("label_t_clear_filter")*/?></a>
-->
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
                                          <th><?php echo lang('label_com_activity_code')?></th>
                                          <th><?php echo lang('label_com_ac_name')?></th>
                                          <th><?php echo lang('label_com_ac_name_arabic')?></th>
                                          <th><?php echo lang('label_com_ac_total')?></th>

                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $k=>$value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                          <td><?php echo $value['activity_code']?></td>
                                          <td><?php echo $value['activity_name']?></td>
                                          <td><?php echo $value['activity_name_arabic']?></td>
                                          <td><?php echo $value['total_companies']?></td>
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


        $(function(){
            $('body').on('click','ul.pagination>li>a',function(e){
                e.preventDefault();  // prevent default behaviour for anchor tag
                var Pagination_url = $(this).attr('href'); // getting href of <a> tag

                if(!$(this).parent().hasClass("active")) {
                    getAcCompanyListing(Pagination_url);
                }
            });


        });

        $('.com_filters').bind('blur change keyup', function () {
            $('.clear_com_filters').removeClass("hidden");
            var Pagination_url = base_url+"admin/company/establishmentCategoryAjax";
            getAcCompanyListing(Pagination_url)

        })

        $('.clear_com_filters').bind("click", function () {
            $("#company_form")[0].reset();
            $(".select2").select2("val", "");
            $(".ajax-activity-filter").find("span").html("<?php echo lang("label_com_activity_code")?>")

            $('.clear_com_filters').addClass("hidden");
            var Pagination_url = base_url+"admin/company/establishmentCategoryAjax";
            getAcCompanyListing(Pagination_url)
        })
    })

    var xhr_company;
    function getAcCompanyListing(Pagination_url) {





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

                $('#listing_container').html(data);

                $('.record_tbl').DataTable({
                    responsive: true,
                    paging: false,
                    info:false,
                    "order": []
                });



                /* if($("#license_no").val()=="" && $("#name").val()=="" && $('#company_form [name="activity_code"]').val()=="")
                 {
                     $('.clear_com_filters').addClass("hidden");
                     $('.export_to_excel_btn').addClass("hidden");
                 }else {
                     $('.export_to_excel_btn').removeClass("hidden");
                 }*/



                // $('table').addClass('table');
            }
        });
    }

    function exportReportToExcel() {
        $("#company_form").submit();
        /*
        var formdata = $("#company_form").serialize()+"&csrf_dtcm_token="+csrf_token;
        window.open(
            '<?php echo base_url()?>admin/export_report/exportAcEstablishmentsReport?'+formdata,
            '_blank' // <- This is what makes it open in a new window.
        );
*/

    }


</script>

