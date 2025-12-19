
<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('freelance_driver_listing')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->



          <br clear="all">
          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">


                          <form id="company_form" method="post" target="_blank" action="<?php echo base_url()?>admin/export_report/exportIndividualReports"   >
                              <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                              <div class="col-lg-3">
                              <select class="select2  com_filters" id="driverID" name="driverID">
                              	<option value="">All Individuals</option>
                              	<?php 
                              	if(isset($freelance_drivers) && is_array($freelance_drivers) && count($freelance_drivers) > 0)
                              	{
                              	    foreach ($freelance_drivers as $driver) {
                              	        ?>
										<option value="<?php echo $driver['id']?>"><?php echo $driver['fullName']?></option>
										<?php 
									} 
                              	}
                              ?>
                              	
                              	
                              </select>
                                  <input type="text" name="driverID" id="fullName" placeholder="<?php echo lang("driver_fullname")?>" class="form-control com_filters">
                              </div>
                              

                              <div class="col-lg-3">
                                  <input type="text" name="emiratesID" id="emiratesID" placeholder="<?php echo lang("driver_emirate_id")?>" class="form-control com_filters">
                              </div>
                              <div class="col-lg-3">
                                  <input type="text" name="passportNumber" id="passportNumber" placeholder="<?php echo lang("driver_passport_no")?>" class="form-control com_filters">
                              </div>
                              <div class="col-lg-3">
                                  <input type="text" name="drivingLicenseNo" id="drivingLicenseNo" placeholder="<?php echo lang("driver_driving_no")?>" class="form-control com_filters">
                              </div>
                               <div class="col-lg-3">
                                  <input type="text" name="tourismCode" id="tourismCode" placeholder="<?php echo lang("driver_tourism_code")?>" class="form-control com_filters">
                              </div>
                               <div class="col-lg-3">
                                  <input type="text" name="contactNumber" id="contactNumber" placeholder="<?php echo lang("driver_contatc_no")?>" class="form-control com_filters">
                              </div>
                              


								
                             
                              
                              <div class="col-lg-3 col-lg-offset-3">
                                  <a href="#"  class="btn btn-primary btn-success clear_com_filters hidden pull-right ml-2 "><i class="fa fa-eraser"></i> <?php echo  lang("label_t_clear_filter")?></a>

                                  <a href="#" class="btn btn-success btn-outline export_to_excel_btn pull-right "><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>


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

                                          <th><?php echo lang('label_t_cat')?></th>
                                          <th><?php echo lang('label_t_ins_name')?></th>
                                           <th><?php echo  lang("label_freelance_driver_name")?></th>
                                          <th><?php echo lang('label_t_license_no')?></th>
                                          <th><?php echo lang('label_t_priority')?></th>
                                          <th><?php echo lang('label_t_due_date')?></th>
                                         
                                         
                                          <th><?php echo lang('label_t_completed_date')?></th>
                                         
                                          <th><?php echo lang('label_t_result')?></th>

                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     if(isset($data) && is_array($data) && count($data) > 0)
                                     {
                                         foreach($data as $k=>$value)
                                         {
                                             $task_status = $value['task_status'];
                                             $color_class = "";
                                             if ($value['task_status'] == 'completed') {

                                                 if (isset($value['Result']) && ( $value['Result']=="Violated" || $value['Result']=="Unmet" ) )
                                                 {
                                                     $color_class = "violation_class";
                                                     if($value['Result']=="Unmet")
                                                     {
                                                         $task_status = lang('label_unmet');
                                                     }else
                                                     {
                                                         $task_status = lang('label_t_violation');
                                                     }
                                                 }else 
                                                 {
                                                     $task_status = lang('label_t_pass');
                                                 }
                                                 
                                                 
                                             } 

                                             $inspectors =  array();
                                             if(isset($value['inspectors']))
                                                 $inspectors = explode(",", $value['inspectors']);



                                             ?>
                                             <tr class="<?php echo $color_class?>">
                                                 <!--<td><?php /*echo $value['task_name']*/?></td>-->
                                                 <td> <?php
                                                 if(isset($value['record_id']) &&  $value['record_id'] > 0 && ($value["list_id"] == "" || $value["list_id"] == 0))
                                                     {
                                                         if($value["record_type"] == "operator_registration")
                                                         {
                                                             echo lang("hh_operator_task");
                                                         }else {
                                                             echo lang("hh_classification_task");
                                                         }
                                                     }else if(isset($value['subvenu_verification_id']) &&  $value['subvenu_verification_id'] > 0)
                                                     {
                                                        echo lang("subvenue_verification");
                                                     }else{
                                                         echo $value['type_name'];
                                                     }
                                                     ?></td>
                                                 <td>
                                                     <?php
                                                     foreach($inspectors as $Ins)
                                                     {
                                                         $insData = explode(":", $Ins);
                                                         if(isset( $insData[0]) && isset( $insData[1])){
                                                             ?>
                                                             <a href="<?php echo base_url()?>admin/reports/inspector_report_details/<?php echo $insData[0]?>"> <?php echo (isset( $insData[1]) && isset( $insData[2]))?"(". $insData[2].") ".$insData[1]:""?></a><br>
                                                             <?php
                                                         }
                                                     }?>
                                                 </td>
                                                 <td>
                                                     <?php
                                                     if( isset($value["driverName"]) && $value["driverName"]!="")
                                                     {
                                                         ?>
                                                        <a href="#" class="freelance_driver_detail_btn" data-id="<?php echo $value["driverID"]?>"><?php echo $value['driverName']?></a>
                            
                            
                                                        <?php
                                                     }
                                                     
                                                     if(isset($value["permit_details"])  && $value["permit_details"]!="")
                                                     {
                                                         $permitDetails = json_decode($value["permit_details"], true);
														

                                                         if(isset($permitDetails[0]["permitID"])){
                                                             ?>
                                                             <div class="company_divider"></div>
                                                             <a href="<?php echo base_url()?>uploads/<?php echo $permitDetails[0]["permitID"]?>.pdf" target="_blank"><?php echo $permitDetails[0]["permitID"]?></a>

                                                             <div class="company_divider"></div>
                                                             <?php echo  $permitDetails[0]["subVenue"]?>

                                                             <?php
                                                         }

                                                     }

                                                     if(isset($value["subVenueName"]) && $value["subVenueName"]!="")
                                                     {
                                                         $subVenueName = json_decode($value["subVenueName"], true);

                                                         echo '<div class="company_divider"></div>';
                                                         echo (isset($subVenueName[0]["subVenue"]))?$subVenueName[0]["subVenue"]:"";
                                                     }

                                                     if(isset($value["zone_name"]) && $value["zone_name"]!="")
                                                     {
                                                         echo '<div class="company_divider"></div>';
                                                         echo $value["zone_name"];
                                                     }

                                                     if(isset($value["area_name"]) && $value["area_name"]!="" && isset($value["is_area_task"]) && $value["is_area_task"]!="")
                                                     {

                                                         $isAreaTask = json_decode( $value["is_area_task"], true);
                                                         echo '<div class="company_divider"></div>';
                                                         echo (isset($isAreaTask[0]["id"]))? $value["area_name"]:"";
                                                     }

                                                   
                                                     
                                                     ?>
                                                    
                                                     
                                                 </td>
                                               
                                                 <td><?php if($value['priority']==1){ echo lang('label_t_low'); }else if($value['priority']==2){ echo lang('label_t_medium');}else{ echo lang('label_t_high'); }?></td>
                                                 <td><?php echo date("M d,Y h:i A", strtotime($value['due_date'])) ?></td>

                                                 <td><?php  echo ($value['task_status']=='completed')?date("M d,Y h:i:s A", strtotime($value['completed_date'])):date('M d,Y h:i:s A', strtotime($value['started_time']))?></td>
                                                 
                                                
                                                 <td><?php
                                                 echo $task_status;
                                                    ?></td>
                                                      <td class="additional_notes"><?php echo (isset($value['additional_notes'])?$value['additional_notes']:"" )?></td>
                                                 <td width="17%">

                                                    

                                                     <a href="<?php echo base_url()?>admin/task/result_details/<?php echo $value['list_id']?>/<?php echo $value['id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success no-border" title="Details"><i class="fa fa-eye"></i></a>
                                                         

                                                    



                                                     <a href="#" data-toggle="modal" data-target="#myModal" data-task-id="<?php echo $value['id']?>" data-list-id="<?php echo $value['list_id']?>"   class="btn btn-outline btn-primary task_result_btn no-border" title="Summary"><i class="fa fa-list-alt"></i></a>

                                                     <?php

                                                     if($value['task_status']=='completed')
                                                     {
                                                         ?>
                                                         <a href="<?php echo base_url()?>admin/task/printTaskSummary/<?php echo $value['id']?>"  class="btn btn-outline btn-success no-border" title="Print summary" target="_blank"><i class="fa fa-print"></i></a>
                                                         <?php
                                                     }

                                                     ?>


                                                     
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
    $(document).ready(function() {


        $(".export_to_excel_btn").bind("click", function () {
            exportReportToExcel();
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
            var Pagination_url = base_url+"admin/company/freelance_drivers_ajax";
            getCompanyListing(Pagination_url)

        })

        $('.clear_com_filters').bind("click", function () {
            $("#company_form")[0].reset();
            $(".select2").select2("val", "");
            $(".ajax-activity-filter").find("span").html("<?php echo lang("label_com_activity_code")?>")

            $('.clear_com_filters').addClass("hidden");
            var Pagination_url = base_url+"admin/company/freelance_drivers_ajax";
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

                if($.trim($("#fullName").val())=="" && $.trim($("#emiratesID").val()) =="" && $.trim($("#passportNumber").val())==""
                 && $.trim($("#drivingLicenseNo").val())=="" && $.trim($("#tourismCode").val())==""  && $.trim($("#contactNumber").val())=="")
                {
                    $('.clear_com_filters').addClass("hidden");
                    $('.export_to_excel_btn').addClass("hidden");
                }else {
                    $('.export_to_excel_btn').removeClass("hidden");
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


            }
        });
    }

    function exportReportToExcel() {
        $("#company_form").submit();
        /*
        var formdata = $("#company_form").serialize()+"&csrf_dtcm_token="+csrf_token;
        window.open(
            '<?php echo base_url()?>admin/export_report/exportEstablishmentsReport?'+formdata,
            '_blank' // <- This is what makes it open in a new window.
        );

*/
    }


</script>

