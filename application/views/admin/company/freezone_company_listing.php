
<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('freezone_company')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->



          <br clear="all">
          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">


                          <form id="company_form" method="post" target="_blank" action="<?php echo base_url()?>admin/export_report/exportFreezoneEstablishments">
                               <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                               
                              <div class="col-lg-3">
                                  <input type="text" name="license_no" id="license_no" placeholder="<?php echo lang("label_com_license")?>" class="form-control com_filters">
                              </div>

                              <div class="col-lg-3">
                                  <input type="text" name="name" id="name" placeholder="<?php echo lang("label_com_name")?>" class="form-control com_filters">
                              </div>
                              
                               <div class="col-lg-3">
                                  <input type="text" name="alternativeNumber" id="alternativeNumber" placeholder="<?php echo lang("alternative_number")?>" class="form-control com_filters">
                              </div>
                              


								
                              
                               <div class="col-lg-3">
                                   <input class="ajax-activity-filter com_filters" name="activity_code"  placeholder="<?php echo lang('nav_task_set_activitycode')?>">

                               </div>
                               
                              
                              <div class="col-lg-12">
                                  <a href="#"  class="btn btn-primary btn-success clear_com_filters hidden  pull-right ml-3 "><i class="fa fa-eraser"></i> <?php echo  lang("label_t_clear_filter")?></a>

                                  <a href="#" class="btn btn-success btn-outline export_to_excel_btn  pull-right ml-3 "><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>
  									         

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
 										<th><?php echo lang('alternative_number')?></th>
 										<th><?php echo lang('freezone_zone_nme')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $k=>$value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                          <td><a href="<?php  echo base_url()?>admin/reports/company_report_details/<?php echo $value["id"]?>" ><?php echo $value['company_name']?></a></td>
                                          <td><a href="<?php  echo base_url()?>admin/reports/company_report_details/<?php echo $value["id"]?>" ><?php echo $value['company_name_arabic']?></a></td>
                                          <td><?php echo $value['license_info']?></td>
                                          <td><?php echo $value['license_issue_date']?></td>
                                          <td><?php echo $value['license_expire_date']?></td>
                                          <td><?php echo $value['alternativeNumber']?></td>
                                          <td><?php echo $value['zone_name']?></td>

                                         <td>
                                             <a href="#"   class="btn btn-outline btn-success company_detail_btn no-border" data-id="<?php echo $value["id"]?>" title="Details"><i class="fa fa-eye"></i></a>
                                           	<a href="<?php echo base_url()?>admin/task/unlicensed_results/<?php echo $value["id"]?>"  class="btn btn-outline btn-info no-border" title="View Tasks"><i class="fa fa-list-alt"></i></a>
                                             <?php
                                             if(isset($value['alternativeNumber']) && $value['alternativeNumber']!= "")
                                             {
                                               ?>
                                                <a href="<?php echo base_url()?>admin/company/edit_company/<?php echo $value['id'] ?>" class="btn btn-outline btn-warning no-border" title="Edit"><i class="fa fa-edit"></i></a>
                                    
                                               <?php   
                                             }
                                             ?>
                                            
                                           </td>


                                        </td>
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
    $(document).ready(function() {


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
                    getCompanyListing(Pagination_url);
                }
            });


        });

        $('.com_filters').bind('blur change keyup', function () {
            $('.clear_com_filters').removeClass("hidden");
            var Pagination_url = base_url+"admin/company/freezoneCompanyListingAjax";
            getCompanyListing(Pagination_url)

        })

        $('.clear_com_filters').bind("click", function () {
            $("#company_form")[0].reset();
            $(".select2").select2("val", "");
            $(".ajax-activity-filter").find("span").html("<?php echo lang("label_com_activity_code")?>")

            $('.clear_com_filters').addClass("hidden");
            var Pagination_url = base_url+"admin/company/freezoneCompanyListingAjax";
            getCompanyListing(Pagination_url)
        })
    })

    var xhr_company;
    function getCompanyListing(Pagination_url) {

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

                $('.clear_com_filters').removeClass("hidden");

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


            }
        });
    }

    function exportReportToExcel() {
        $("#company_form").submit();
       
    }


</script>

