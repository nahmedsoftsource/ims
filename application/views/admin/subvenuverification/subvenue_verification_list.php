<style>
#subvenueDetailsModal .modal-dialog{
width: 75% !important;
}
.wordbreak-class{
 word-break: break-all !important;
 
}
</style>
<div id="wrapper">

      <!-- Navigation -->
    <?php echo isset($left_navigation)?$left_navigation:""; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('subvenu_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <form id="subvenu_form"  name="subvenu_form" action="<?php echo base_url()?>admin/subvenu_verification/exportSubvenuVerificationReport" method="post" target="_blank">
							<div class="row">
							<div class="col-md-3">
                                  <input class="form-control subvenu_filter" name="venue_license_no"  id="venue_license_no" placeholder="<?php echo lang('venue_reference_no')?>">

                              </div>
                              
							<div class="col-md-3">
                                  <input class="form-control subvenu_filter" name="subvenue_id"  id="subvenue_id" placeholder="<?php echo lang('subvenu_id')?>">

                              </div>
                              <div class="col-md-3">
                                  <input class="form-control subvenu_filter" name="subvenue_name"  id="subvenue_name" placeholder="<?php echo lang('subvenu_name')?>">

                              </div>
                              <div class="col-md-3">
                                  <input class="form-control subvenu_filter" name="establishment_name"  id="establishment_name" placeholder="<?php echo lang('subvenu_est_name')?>">

                              </div>
                             
                              
							</div>
<br>

                        <div class="row">
                         <div class="col-md-3">
                                  <input class="form-control subvenu_filter" name="license_no"  id="license_no" placeholder="<?php echo lang('subvenu_license_no')?>">

                              </div>
                        <div class="col-md-3">
                                  <input class="form-control subvenu_filter" name="from_date"  id="from_date" placeholder="<?php echo lang('subvenu_from_date')?>">
                              </div>
                              <div class="col-md-3">
                                  <input class="form-control subvenu_filter" name="to_date" id="to_date"  placeholder="<?php echo lang('subvenu_to_date')?>">
                              </div>
                              <div class="col-md-3">
                                  <select name="status"  id="status" class="form-control subvenu_filter">
                                      <option value=""><?php echo lang("subvenu_select_status")?></option>
                                      <option value="Approved"><?php echo lang("subvenu_approved")?></option>
                                      <option value="Rejected"><?php echo lang("subvenu_rejected")?></option>
                                      <option value="Pending Inspection"><?php echo lang("subvenu_pending")?></option>
                                      <option value="Inspection Created"><?php echo lang("inspection_created")?></option>
                                      <option value="Asked for more information"><?php echo lang("more_info_asked")?></option>
                                       <option value="Inspection Completed"><?php echo lang("inspection_completed")?></option>
                                      <option value="Compliant"><?php echo lang("status_approve")?></option>
                                      <option value="Not Compliant"><?php echo lang("status_reject")?></option>
                                     


                                  </select>
                              </div>


                              <div class="col-md-3 mt-3">
                                <a href="#"  class="btn btn-primary btn-success clear_hh_filters  mt-2  pull-right" title="Clear Filter"><i class="fa fa-eraser"></i> <?php echo lang('subvenu_clear')?></a>
                                <a href="#" class="btn btn-success btn-outline export_to_excel_btn pull-right mt-2" style="margin-right: 15px"><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("subvenu_export")?></a>

                              </div>
                        </div>
                              
                             
                              
                          </form>
                          <br clear="all">


                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" id="listing_container" style="overflow:auto">
                          <div class="dataTable_wrapper company_listing" id="incident_listing">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                      
                                       <th><?php echo lang('venue_reference_no')?></th>
                                       <th><?php echo lang('venue_record_id')?></th>
                                          <th><?php echo lang('subvenu_id')?></th>
                                          <th><?php echo lang('subvenu_name')?></th>

                                          <th><?php echo lang('subvenu_type')?></th>
                                          <th><?php echo lang('subvenu_location')?></th>
                                          <th><?php echo lang('subvenu_status')?></th>

                                          <th><?php echo lang('subvenu_est_name')?></th>
                                          <th><?php echo lang('subvenu_license_no')?></th>
                                          <th><?php echo lang('subvenu_request_date')?></th>
                                          <th><?php echo lang('subvenu_select_status')?></th>

                                          <th><?php echo lang('hh_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     if(isset($data) && is_array($data) && count($data) > 0)
                                     {
                                         foreach($data as $k=>$value)
                                         {?>
                                             <tr class="gradeX">
                                              <td><?php echo $value["venueLicenseNumber"]?></td>
                                              <td><?php echo $value["amendmentRecordId"]?></td>
                                                 <td><?php echo $value["subvenueId"]?></td>
                                                 <td><?php echo ($site_lang =="english")?$value["subvenueNameEn"]: $value["subvenueNameAr"]?></td>
                                                 <td><?php echo $value["subvenueType"]?></td>
                                                 <td><?php echo $value["subvenueLocation"]?></td>
                                                 <td><?php echo $value["status"]?></td>
                                                 <td><?php echo ($site_lang =="english")? $value["facilityNameEn"]: $value["facilityNameAr"]?></td>

                                                 <td><?php echo $value["tradeLicenseNumber"]?></td>

                                                 <td><?php
                                                 if($value["request_datetime"]!= "")
                                                 {
                                                     echo date('Y-m-d h:i a', strtotime($value['request_datetime']));
                                                 }else{
                                                     echo date('Y-m-d h:i a', strtotime($value['requestDateTime']));
                                                 }
                                                 ?></td>

                                                 <td><?php echo $value["inspectionStatus"]?></td>

                                                 <td>
                                                     <a href="#" data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-success no-border verification-details-btn" title="Details"><i class="fa fa-eye"></i></a>
													 <a href="#" data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-warning no-border verification-history-btn" title="History"><i class="fa fa-history"></i></a>


													<?php 
													
													if(isset($value["subvenueTaskId"]) && $value["subvenueTaskId"]!= "" && $value["subvenueTaskId"] > 0)
													{
													    if(isset($value["subvenueTaskStatus"]) && (  $value["subvenueTaskStatus"]=="completed" ||  $value["subvenueTaskStatus"]=="unfinished" ))
													    {
													    ?>
													     <a href="<?php echo base_url()?>admin/task/results/<?php echo $value["subvenueTaskId"]?>"  class="btn btn-outline btn-info no-border" title="Task Details"><i class="fa fa-list-alt"></i></a>
													    <?php    
													        
													    }else
													    {
													       ?>
													        <a href="<?php  echo base_url()?>admin/task/listing/general/<?php echo $value["subvenueTaskId"]?>" data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-info no-border" title="Task Details"><i class="fa fa-list-alt"></i></a>
                            						     
                            						     <?php  
													    }
													}
													//if(isset($value["taskid"]) && $value["taskid"]!= "")
													//{
													  
													   
// 													    if(strtolower($value["inspectionStatus"]) =="inspection completed" || strtolower($value["inspectionStatus"]) =="compliant" || strtolower($value["inspectionStatus"]) =="not compliant" || strtolower($value["inspectionStatus"]) =="approved" || strtolower($value["inspectionStatus"]) =="rejected" )
// 													    {?>
													     
													    <!--  
													    <a href="<?php // echo base_url()?>admin/task/results/<?php //echo $value["taskid"]?>/"  class="btn btn-outline btn-info no-border" title="Task Details"><i class="fa fa-list-alt"></i></a>
													    -->
													    
													    <?php
													    
// 													    }else if( strtolower($value["inspectionStatus"]) == "asked for more information"){
													        
// 													        ?>
                            						       <!-- 
                            						       <a href="<?php //echo base_url()?>admin/task/listing/general/<?php //echo $value["taskid"]?>" data-id="<?php //echo $value["id"]?>" class="btn btn-outline btn-info no-border" title="Task Details"><i class="fa fa-list-alt"></i></a>
                            						      -->
                            						       
                            						       <?php 
//                             						    }
													    
													//}
													?>
                                                     <?php
                                                     if( $value["inspectionStatus"] == "Inspection Created"  || $value["inspectionStatus"] == "Pending Inspection" )
                                                     {
                                                         ?>
                                                         <a href="<?php echo base_url()?>admin/Subvenu_verification/assignInspector/<?php echo $value["id"]."/".$value["subvenueRequestId"]."/".$value["subvenueTaskId"]?>" class="btn btn-outline btn-info no-border" title="<?php echo lang("assign_task")?>"><i class="fa fa-male fa-fw"></i></a>
                                                      <?php
                                                     }
                                                     
                                                     
                                                     
                                                      if($value["inspectionStatus"] == "Inspection Completed")
                                                     {
                                                         ?>
                                                         <a href="#" class="btn btn-outline btn-success no-border hh-classification-status-btn"  data-id="<?php echo $value["id"]?>" data-task-id="<?php echo $value["taskid"]?>" data-status="<?php echo $value["taskStatus"]?>" title="<?php echo lang("update_status")?>"><i class="fa fa-check"></i></a>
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
                                  <?php   if(isset($to_no) &&  $to_no > 0){
                                  ?>
                                  <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo (isset($start_no))?$start_no:"0";?> to <?php echo $to_no;?> of <?php echo (isset($total_no))?$total_no:"0";?> records</div></div>
                              <?php } ?>
                              <div class="col-sm-12">

                                  <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                                          <?php
                                          echo (isset($links))?$links:"";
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


  
  <div class="modal " id="subvenueDetailsModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><?php echo lang("subvenue_details")?></h4>
            </div>
            <div class="modal-body subvenue-verification-container">

            </div>
            <div class="modal-footer" >
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->


<div class="modal " id="subvenueAmendHistoryModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="width:80%">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><?php echo lang("subvenue_details")?></h4>
            </div>
            <div class="modal-body subvenue-history-container" style="overflow: auto">

            </div>
            <div class="modal-footer" >
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->


 <div class="modal " id="hhStatusModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <span id="modal-heading"><h4 class="modal-title" ><?php echo lang("update_status_heading")?></h4></span>
                </div>
                <div class="modal-body incident_note_media_panel" >
                <div class="row clearfix">
                
                <div class="form-group">
					<div class="form-group">
                            <label class="col-sm-3 control-label"
                                   for="form_type"><?php echo lang("hh_ins_status")?></label>
                            <div class="col-sm-7"><span id="inspectionStatusTxt"></span></div>
						 </div>
							  </div>
							  
                </div>
                    <div class="row clearfix">

						 <div class="form-group">

								
                                <div class="form-group">
                                    <label class="col-sm-3 control-label"
                                           for="form_type"><?php echo lang("task_comments")?></label>
                                    <div class="col-sm-7">
                                        <textarea name="inspection_note" id="inspection_note" class="form-control" rows="6" maxlength="1000"></textarea>
                                        <div id="charCounter">0 / 1000</div>
                                         <div class="inspection_note_txt text-danger hidden"><?php echo lang("enter_comments_txt")?></div>
                                        

                                        <input type="hidden" name="current_taskid" id="current_taskid" value="" >
                                        <input type="hidden" name="current_recordid" id="current_recordid" value="" >
                                        <input type="hidden" name="current_status" id="current_status" value="" >

                                    </div>


                                </div>
							  </div>
                        
                    </div>

                  
                    <br clear="all">
                </div>
                <div class="modal-footer" >
                <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin inspection-update-loader"></span>
                
                  <a href="#" class="btn btn-primary save-status-btn" data-type="approve"><?php echo lang("status_approve")?></a>
                   <a href="#" class="btn btn-danger save-status-btn"  data-type="reject"><?php echo lang("status_reject")?></a>
                    <a href="#" class="btn btn-info save-status-btn" data-type="moreinfo"><?php echo lang("ask_status_more_info")?></a>
                                        
                                    
                                    
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal"><?php echo lang('label_close')?></button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

<input type="hidden" id="status_success" value="<?php echo lang("status_success")?>">

    <script>

    $(document).ready(function() {


bindHHClassificationBtn();

 		bindHistoryBtn();
        $(".save-status-btn").bind("click", function(){
        	var type= $(this).data("type");
        	updateSubvenueInspectionStatus(type);
        });
       
       
     
       
       $('#inspection_note').on('input', function () {
        const maxLength = 1000;
        let textLength = $(this).val().length;

        // Update the character counter
        $('#charCounter').text(`${textLength} / ${maxLength}`);

        // Alert when the max length is reached
        if (textLength >= maxLength) {
          var box = bootbox.alert("Max 10000 characters are allowed.");
          setTimeout(function() {box.modal('hide');}, 3000);
          }
    });
    
       
		bindVerificationDetailsBtn();
        $(".export_to_excel_btn").bind("click", function () {
            exportReportToExcel();
        });


         $(function(){
            
            
            $('body').on('click','ul.pagination>li>a',function(e){

                e.preventDefault();  // prevent default behaviour for anchor tag
                var Pagination_url = $(this).attr('href'); // getting href of <a> tag
                console.log("here is URL "+Pagination_url);

                if(!$(this).parent().hasClass("active")) {
                    var formdata = $("#subvenu_form").serialize();
                    $.ajax({
                        url: Pagination_url,
                        type: 'POST',
                        data: {'formdata': formdata, csrf_dtcm_token: csrf_token,},
                        success: function (data) {

                            $('#listing_container').html(data);
                            bindVerificationDetailsBtn();
                            bindHHClassificationBtn();
                            bindHistoryBtn();



                        }
                    });
                }
            });


        });


         $('#from_date').datetimepicker({format: 'YYYY-MM-DD'});
        $('#to_date').datetimepicker({
            format: 'YYYY-MM-DD',
            useCurrent: false //Important! See issue #1075
        });


        $("#from_date").on("dp.change", function (e) {

            var d  = new Date(e.date);
            d.setHours(d.getHours()+1);

            $('#to_date').data("DateTimePicker").minDate(d);

            if($.trim($("#from_date").val())!="" && $.trim($("#to_date").val())!="")
            {
                searchSubVenuVerificationList();
            }

        });




        $(".clear_hh_filters").bind("click",  function () {
            $('#subvenu_form')[0].reset();

            searchSubVenuVerificationList();
        })



        $('.subvenu_filter').bind('change', function(){
            searchSubVenuVerificationList();
        });

     })  ;
        
        function searchSubVenuVerificationList() {

            $('.clear_hh_filters').removeClass("hidden");

            var formdata = $("#subvenu_form").serialize();
            $.ajax({
                url: '<?php echo base_url()?>admin/Subvenu_verification/listingAjax',
                type: 'POST',
                data: {'formdata': formdata, csrf_dtcm_token: csrf_token,},
                success: function (data) {

                    $('#listing_container').html(data);

                    $('.record_tbl').DataTable({
                        responsive: true,
                        paging: false,
                        info:false,
                        "order": []
                    });
                    bindVerificationDetailsBtn();
                    bindHHClassificationBtn();
                    bindHistoryBtn();
                }
            });
        }

        function exportReportToExcel() {
            $("#subvenu_form").submit();
        }


	function bindVerificationDetailsBtn()
	{
		$(".verification-details-btn").bind("click", function(){
			var id = $(this).data("id");
			
			if(id!= "")
			{
					getSubvenueVerificationDetails(id);
			}
				
		});
	}
	
	
function bindHHClassificationBtn()
{
	$(".hh-classification-status-btn").bind("click", function(){
	
	
			var id = $(this).data("id");
			var taskid = $(this).data("task-id");
			var status = $(this).data("status");
			
			$("#inspectionStatusTxt").html(status);
			$("#current_taskid").val(taskid);
			$("#current_recordid").val(id);
			$("#current_status").val(status);
			
			var headingTxt = $("#confirmheading").val();
			var detailTxt = $("#confirmtxt").val();
			$("#inspection_note").val("");
			$(".inspection_note_txt ").addClass("hidden");
			$('#charCounter').text(`0 / 1000`);
			$(".save-status-btn").removeClass("disabled");
			
			$("#hhStatusModel").modal("show");
			
			
			
	});
}
	
	function bindHistoryBtn()
	{
		$(".verification-history-btn").bind("click", function(){
			var id = $(this).data("id");
			
			if(id!= "")
			{
					getSubvenueHistory(id);
			}
				
		});
	}
	
	

    </script>

