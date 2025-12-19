
<div id="wrapper">

      <!-- Navigation -->
    <?php echo isset($left_navigation)?$left_navigation:""; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('hh_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <form id="hhclassification_form"  action="<?php echo base_url()?>admin/hhclassification/exportClassificationReport" method="post" target="_blank">


                              <div class="col-lg-3">
                                  <input class="form-control hh_filter" name="record"  id="record"  value = "<?php echo (isset($recordId) && $recordId!= "")?$recordId:""?>" placeholder="<?php echo lang('hh_record_id')?>">

                              </div>
                              <div class="col-lg-3">
                                  <input class="form-control hh_filter" name="from_date"  id="from_date" placeholder="<?php echo lang('hh_from_date')?>">
                              </div>
                              <div class="col-lg-3">
                                  <input class="form-control hh_filter" name="to_date" id="to_date"  placeholder="<?php echo lang('hh_to_date')?>">
                              </div>
                              <div class="col-lg-3">
                                  <select name="status"  id="status" class="form-control hh_filter">
                                      <option value=""><?php echo lang("select_status")?></option>
                                      <option value="Pending"><?php echo lang("label_pending")?></option>
                                      <option value="Inspector Assigned"><?php echo lang("inspector_assigned")?></option>
                                      <option value="Under Inspection"><?php echo lang("under_inspection")?></option>
                                      <option value="Asked for more information"><?php echo lang("status_more_info")?></option>
                                      
                                      <option value="Inspection Completed"><?php echo lang("inspection_completed")?></option>
                                      <option value="Approved"><?php echo lang("status_approved")?></option>
                                      <option value="Rejected"><?php echo lang("status_rejected")?></option>
                                  </select>
                              </div>


                              <div class="col-lg-12 mt-3">
                                <a href="#"  class="btn btn-primary btn-success clear_hh_filters hidden mt-2  pull-right" title="Clear Filter"><i class="fa fa-eraser"></i> <?php echo lang('hh_clear')?></a>
                                <a href="#" class="btn btn-success btn-outline export_to_excel_btn pull-right mt-2" style="margin-right: 15px"><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("hh_export")?></a>

                              </div>
                          </form>
                          <br clear="all">


                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" id="listing_container">
                          <div class="dataTable_wrapper company_listing" id="incident_listing" style="overflow:auto">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('hh_record_id')?></th>
                                          <th><?php echo lang('hh_request_datetime')?></th>
                                          <th><?php echo lang('hh_unit_id')?></th>
                                          <th><?php echo lang('hh_operator_id')?></th>
                                          <th><?php echo lang('license_number')?></th>
                                          <th><?php echo lang('est_name')?></th>
                                          <th><?php echo lang('hh_status')?></th>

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

                                                 <td><?php echo $value["record"]?></td>
                                                 <td><?php echo date('Y-m-d h:i a', strtotime($value['request_datetime']))?></td>
                                                 <td><?php echo $value["unit"]?></td>
                                                 <td><?php echo $value["operator"]?></td>
                                                 <td><?php echo $value["LicenseNumber"]?></td>
                                                 <td><?php echo $value["CompanyName"]?></td>
                                                 <td><?php echo $value["status"]?></td>
                                                 <td>
                                                     <a href="<?php echo base_url()?>/admin/hhclassification/details/<?php echo $value["id"]?>" data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-success no-border" title="Details"><i class="fa fa-eye"></i></a>

													<?php 
													if(isset($value["taskid"]) && $value["taskid"]!= "" && $value["taskid"] > 0 )
													{
													    if(isset($value["status"]) && $value["status"]!= "" && ( strtolower( $value["status"])=="accepted" || strtolower( $value["status"])=="approved" ||  strtolower($value["status"])=="rejected" ))
													    {?>
													    <a href="<?php echo base_url()?>admin/task/results/<?php echo $value["taskid"]?>/" data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-info no-border" title="Task Details"><i class="fa fa-list-alt"></i></a>
													    <?php
													    
													    }else {
													        ?>
													       <a href="<?php echo base_url()?>admin/task/listing/general/<?php echo $value["taskid"]?>" data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-info no-border" title="Task Details"><i class="fa fa-list-alt"></i></a>
													    	 <?php 
													    }
													     
													}
													?>	
                                                     <?php
                                                     if($value["status"] == "Pending" &&  $value["taskid"]== "")
                                                     {
                                                         ?>
                                                         <a href="<?php echo base_url()?>admin/Hhclassification/assignInspector/<?php echo $value["id"]?>/u" class="btn btn-outline btn-info no-border" title="<?php echo lang("assign_task")?>"><i class="fa fa-male fa-fw"></i></a>
                                                         <?php
                                                     }
                                                     else if(($value["status"] == "Pending"  || $value["status"] == "Inspector Assigned" ) &&  $value["taskid"]!= "" && $value["taskid"] > 0)
                                                     {
                                                         ?> 
                                                         <a href="<?php echo base_url()?>admin/Hhclassification/assignInspector/<?php echo $value["id"]?>/u/<?php echo $value["taskid"]?>" class="btn btn-outline btn-info no-border" title="<?php echo lang("update_assigned_ins")?>"><i class="fa fa-male fa-fw"></i></a>
                                                         
                                                        <?php
                                                     }
                                                     
                                                     if($value["status"] == "Inspection Completed")
                                                     {
                                                         ?>
                                                         <a href="#" class="btn btn-outline btn-success no-border hh-classification-status-btn"  data-id="<?php echo $value["id"]?>" data-task-id="<?php echo $value["taskid"]?>" data-status="<?php echo $value["inspection_result"]?>" title="<?php echo lang("update_status")?>"><i class="fa fa-check"></i></a>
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
                                        <textarea name="inspection_note" id="inspection_note" class="form-control" rows="6"  maxlength="1000"></textarea>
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



  <div class="modal " id="hhclassificationDetailsModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><?php echo lang("subvenue_details")?></h4>
            </div>
            <div class="modal-body hh-classification-container">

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

<input type="hidden" id="confirmheading" value="<?php echo lang("status_heading")?>">
<input type="hidden" id="confirmtxt" value="<?php echo lang("change_status_txt")?>">
<input type="hidden" id="approve_txt" value="<?php echo lang("approve_txt")?>">
<input type="hidden" id="reject_txt" value="<?php echo lang("reject_txt")?>">
<input type="hidden" id="more_info_txt" value="<?php echo lang("more_info_txt")?>">
<input type="hidden" id="approve_ins_heading" value="<?php echo lang("approve_ins_heading")?>">
<input type="hidden" id="rej_ins_heading" value="<?php echo lang("rej_ins_heading")?>">
<input type="hidden" id="ask_info_ins_heading" value="<?php echo lang("ask_info_ins_heading")?>">
<input type="hidden" id="status_success" value="<?php echo lang("status_success")?>">

    <!-- Ajax File upload -->


    <script>

    $(document).ready(function() {

	  	bindhhClassificationDetailsBtn();
		bindHHClassificationBtn();
        
        $(".save-status-btn").bind("click", function(){
        	var type= $(this).data("type");
        	updateHHInspectionStatus(type);
        });
        
        $(".export_to_excel_btn").bind("click", function () {
            exportReportToExcel();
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
    

         $(function(){
            
            
            $('body').on('click','ul.pagination>li>a',function(e){

                e.preventDefault();  // prevent default behaviour for anchor tag
                var Pagination_url = $(this).attr('href'); // getting href of <a> tag
                console.log("here is URL "+Pagination_url);

                if(!$(this).parent().hasClass("active")) {
                    var formdata = $("#hhclassification_form").serialize();
                    $.ajax({
                        url: Pagination_url,
                        type: 'POST',
                        data: {'formdata': formdata, csrf_dtcm_token: csrf_token,},
                        success: function (data) {

                            $('#listing_container').html(data);
                            
							bindHHClassificationBtn();
							bindhhClassificationDetailsBtn();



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
                searchClassificationUnitRequest();
            }

        });




        $(".clear_hh_filters").bind("click",  function () {
            $('#hhclassification_form')[0].reset();

            searchClassificationUnitRequest();
        })



        $('.hh_filter').bind('change', function(){
            searchClassificationUnitRequest();
        });

     })  ;
        
        function searchClassificationUnitRequest() {

            console.log("here to search");
            $('.clear_hh_filters').removeClass("hidden");

            var formdata = $("#hhclassification_form").serialize();
            $.ajax({
                url: '<?php echo base_url()?>admin/Hhclassification/listingAjax',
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


                    if($('form#incident_form [name="inspector_id"]').val()!="" || $('form#incident_form [name="company_id"]').val()!="" || $('form#incident_form [name="urgency"]').val()!="" || $('form#incident_form [name="is_actioned"]').val()!="" || $('form#incident_form [name="category"]').val()!="")
                    {
                        if($(".clear_incident_filters").hasClass("hidden"))
                        {
                            $(".clear_incident_filters").removeClass("hidden");
                        }

                    }else{
                        $(".clear_incident_filters").addClass("hidden");
                    }


				bindHHClassificationBtn();
				bindhhClassificationDetailsBtn();


                }
            });
        }







        function exportReportToExcel() {
            $("#hhclassification_form").submit();
/*
            var formdata = $("#incident_form").serialize()+"&csrf_dtcm_token="+csrf_token;
            window.open(
                '<?php //echo base_url()?>admin/export_report/exportIncidentReport?'+formdata,
                '_blank' // <- This is what makes it open in a new window.
            );
            */
        }

function bindHHClassificationBtn()
{
	$(".hh-classification-status-btn").bind("click", function(){
	
	
			//var type= $(this).data("type");
			var id = $(this).data("id");
			var taskid = $(this).data("task-id");
			var status = $(this).data("status");
			
			$("#inspectionStatusTxt").html(status);
			$("#current_taskid").val(taskid);
			$("#current_recordid").val(id);
			//$("#current_status").val(type);
			
			var headingTxt = $("#confirmheading").val();
			var detailTxt = $("#confirmtxt").val();
			
			$("#inspection_note").val("");
			$(".inspection_note_txt ").addClass("hidden");
			$('#charCounter').text(`0 / 1000`);
			$(".save-status-btn").removeClass("disabled");
			$("#hhStatusModel").modal("show");
			
			
			/*
			
			 bootbox.confirm({
        title: headingTxt,
        message: detailTxt,
        buttons: {
            'cancel': {
                label: $("#confirm_no").val(),
                className: 'btn-default'
            },
            'confirm': {
                label:  $("#confirm_yes").val(),
                className: 'btn-danger'
            }
        },
        callback: function(result) {
            if (result) {
            	
            	
               
            }
        }
    });*/
    
	});
}

function bindhhClassificationDetailsBtn()
	{
		$(".hh-classification-details-btn").bind("click", function(){
			var id = $(this).data("id");
			
			if(id!= "")
			{
					getHHClassficationDetails(id);
			}
				
		});
	}
	


    </script>

