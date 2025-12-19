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
                  <h1 class="page-header"><?php echo lang('label_general_pool')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <form id="pool_filter_form"  name="pool_filter_form" action="<?php echo base_url()?>admin/tasks_pool_setting/export_general_pool_report" method="post" target="_blank">
							<div class="row">
							
							 <div class="col-lg-2">
                              <input type="text"  name="from_date" id="from_date" value="" class="form-control task_range_date" placeholder="<?php echo lang('label_task_from_date')?>">
                          </div>
                          <div class="col-lg-2">
                              <input type="text"  name="to_date" id="to_date" value="" class="form-control task_range_date" placeholder="<?php echo lang('label_task_to_date')?>">
                          </div>
                          
                          <div class="col-md-2">
                                  <select name="type"  id="type" class="form-control pool-general-filter">
                                      <option value=""><?php echo lang("label_pool_task_type")?></option>
                                      <option value="complaint_pool"><?php echo lang("complaint_task")?></option>
                                      <option value="subvenue_pool"><?php echo lang("subvenue_verification")?></option>
                             
                                      <option value="operator_registration"><?php echo lang("hh_operator_task")?></option>
									</select>
                              </div>

                          <div class="col-md-2">
                                  <select name="status"  id="status" class="form-control pool-general-filter">
                                      <option value=""><?php echo lang("task_grab_status")?></option>
                                      <option value="notgrabbed"><?php echo lang("label_pool_not_grabbed")?></option>
                                      <option value="grabbed"><?php echo lang("label_pool_grabbed")?></option>
                                      
                                      
									</select>
                              </div>
                              
                              
                              <div class="col-md-2">
                                  <select name="task_status"  id="task_status" class="form-control pool-general-filter">
                                      <option value=""><?php echo lang("label_task_status")?></option>
                                     <option value="notstarted"> <?php echo lang("not_started")?></option>
                                     
                                      <option value="completed"><?php echo lang("label_task_completed")?></option>
                                      
                                      
									</select>
                              </div>
                              
                              <div class="col-md-4 mt-2">
                                <a href="#"  class="btn btn-primary btn-success clear_pool_filters  mt-2  pull-right" title="Clear Filter"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>
                                <a href="#" class="btn btn-success btn-outline export_to_excel_btn pull-right mt-2" style="margin-right: 15px"><i class="fa fa-file-excel-o" aria-hidden="true"></i>  <?php echo lang("label_export_to_excel")?></a>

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
                                      
                                       <th><?php echo lang('label_t_cat')?></th>
                                       <th><?php echo lang('label_t_ins_name')?></th>
                                          <th><?php echo lang('label_t_est_name')?></th>
                                          <th><?php echo lang('label_t_license_no')?></th>
                                          		<th><?php echo lang('label_task_request_datetime')?></th>
 											<th><?php echo lang('label_t_due_date')?></th>
 									
 											
                                          <th><?php echo lang('label_task_grab_date')?></th>
                                          <th><?php echo lang('label_t_completed_date')?></th>
                                          <th><?php echo lang('label_task_status')?></th>


                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     if(isset($data) && is_array($data) && count($data) > 0)
                                     {
                                         foreach($data as $k=>$value)
                                         {
                                             $inspectors =  array();
                                             if(isset($value['inspectors']) && $value['inspectors']!= ""){
                                                 $inspectors = explode(",", $value['inspectors']);
                                             }
                                                 
                                             
                                         ?>
                                             <tr class="gradeX">
                                              <td><?php 
                                              
                                              if($value['record_id'] > 0)
                                              {
                                                  if($value["record_type"] == "operator_registration")
                                                  {
                                                      echo lang("hh_operator_task");
                                                  }else {
                                                      echo lang("hh_classification_task");
                                                  }
                                              }
                                              else if($value['subvenu_verification_id'] > 0)
                                              {
                                                  echo lang("subvenue_verification");
                                              } 
                                              else if($value['complaintId'] > 0)
                                              {
                                                  echo lang("complaint_task");
                                              }
                                              
                                              ?></td>
                                              <td><?php 
                                              if(count($inspectors) > 0)
                                              {
                                                  foreach($inspectors as $Ins)
                                                  {
                                                      $insData = explode(":", $Ins);
                                                      if(isset( $insData[0]) && isset( $insData[1])){
                                                          ?>
                                                             <a href="<?php echo base_url()?>admin/reports/inspector_report_details/<?php echo $insData[0]?>"> <?php echo (isset( $insData[1]) && isset( $insData[2]))?"(". $insData[2].") ".$insData[1]:""?></a><br>
                                                             <?php
                                                         }
                                                     }
                                              }
                                              
                                              ?></td>
                                                 <td><?php echo $value["company_name"]?></td>
                                                 <td><?php echo $value["license_info"]?></td>
                                                 <td>
                                                 <?php 
                                                 if($value["created_datetime"]!= "")
                                                 {
                                                     echo date('Y-m-d h:i a', strtotime($value['created_datetime']));
                                                 }
                                                 ?>
                                                 </td>
                                                 <td>
                                                 <?php 
                                                 
                                                 if($value["due_date"]!= ""){
                                                     echo date('Y-m-d h:i a', strtotime($value['due_date']));
                                                 }
                                                 ?></td>
                                                 <td><?php 
                                                 if($value["grab_time"]!= "" && $value["grab_time"] > 0)
                                                 {
                                                     echo  date('Y-m-d h:i a',$value["grab_time"]  );
                                                 }
                                                 ?></td>
                                                 <td>
                                                 <?php 
                                                 
                                                 if($value["completed_date"]!= ""){
                                                     echo date('Y-m-d h:i a', strtotime($value['completed_date']));
                                                 }
                                                 ?></td>
                                                 
                                                 
                                                 <td><?php 
                                                  if ( $value["task_status"]=="waiting_for_audit" ) {
                                                    echo  $task_status = lang('asked_for_more_info');
                                                 }
                                                 else if ($value['task_status'] == "on_way") {
                                                    echo  $task_status = lang('label_t_on_way');
                                                 } else if ($value['task_status'] == "notstarted") {
                                                    echo  $task_status = lang('label_t_not_started');
                                                 }else if ($value['task_status'] == "unfinished") {
                                                    echo  $task_status = lang('label_t_incomplete');
                                                 }
                                                  else if ($value['task_status'] == "completed") {
                                                         echo  $task_status = lang('label_task_completed');
                                                  }
                                                 ?></td>
													<td>
                                                  <a href="#"   data-task-id="<?php echo $value['id']?>"   class="btn btn-outline btn-primary get-task-details-btn no-border" title="Summary"><i class="fa fa-list-alt"></i></a>
                                                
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



   <!-- Modal -->
         <div class="modal " id="taskDetailsModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
              <div class="modal-dialog" style="width:80%">
                  <div class="modal-content summary-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title"><?php echo lang('label_t_details')?></h4>
                      </div>
                      <div class="modal-body task_detail_container">

                      </div>
                      <div class="modal-footer">
                          <button type="button" id="closeBtn" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
                       


                        </div>
                  </div>
                  <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->


<input type="hidden" id="status_success" value="<?php echo lang("status_success")?>">
<script>
 var Pagination_url = "<?php echo base_url()?>admin/tasks_pool_setting/general_report_ajax/";
 
	$(document).ready(function() {
	avoid_hash();
	
	 $(".export_to_excel_btn").bind("click", function () {
                exportReportToExcel();
            });
	
	
	$(".pool-general-filter").bind("change", function(){
	 	filterPoolGeneralTasks(Pagination_url)
	});
	
	 $(function(){
                $('body').on('click','ul.pagination>li>a',function(e){
                    e.preventDefault();  // prevent default behaviour for anchor tag
                    var nextPagination = $(this).attr('href'); // getting href of <a> tag

                    if(!$(this).parent().hasClass("active"))
                    {
                        filterPoolGeneralTasks(nextPagination)
                    }
                });
            });
            
    
    
     $(".clear_pool_filters").bind("click", function () {
       $("#pool_filter_form")[0].reset();
       
        filterPoolGeneralTasks(Pagination_url);
    });
            
    	$(".get-task-details-btn").bind("click", function(){
    	 var task_id = $(this).data("task-id");
    	 if(task_id!= "")
    	 {
    	 	getTaskResultDetails(task_id);
    	 }
    	});
    	
    	
    	 $('.task_range_date').datetimepicker({ format: 'YYYY-MM-DD HH:mm'});
        $('.task_range_date').bind('blur change', function () {

            var start_date = $('#from_date').val();
            var end_date = $('#to_date').val();


            if($.trim(start_date)!="" && $.trim(end_date)!="")
            {
               filterPoolGeneralTasks(Pagination_url);
            }
        });
        
    });
    
    
    
    
    function getTaskResultDetails(task_id)
    {
        $('.task_detail_container').html("");
        $.ajax({
            url: base_url + "admin/task/getTaskResultDetails/",
            type: "POST",
            data: {"task_id":task_id, csrf_dtcm_token:csrf_token},
            success: function (data) {
               $('.task_detail_container').html(data);
               $("#taskDetailsModal").modal("show");
				avoid_hash();
			},
            error: function () {
            }
        });
    }
    
    function filterPoolGeneralTasks(Pagination_url)
    {
    
    var formdata = $('#pool_filter_form').serialize()+"&csrf_dtcm_token="+csrf_token+"";
            $.ajax({
                url:Pagination_url,
                type:'POST',
                data:formdata,
                success:function(data){

                    $('#listing_container').html(data);

                    if($('#post_form [name="from_date"]').val()==""
                        && $('#post_form [name="to_date"]').val()==""
                        && $('#post_form [name="type"]').val()==""
                        && $('#post_form [name="status"]').val()==""
                       
                    )
                    {
                        $(".clear-request-filters").addClass("hidden");
                    }else {
                        $(".clear-request-filters").removeClass("hidden");
                    }
                        $('.record_tbl').DataTable({
                        responsive: true,
                        paging: false,
                        info:false,
						 order: [0, 'desc']
                    });

                    $('.delete_btn').bind('click', function(){
                        var id = $(this).data('id');
                        var type = $(this).data('type');
                        var obj = $(this).parent().parent();
                        delete_obj(id, type, obj);
                    });


                   $(".get-task-details-btn").bind("click", function(){
                	 var task_id = $(this).data("task-id");
                	 if(task_id!= "")
                	 {
                	 	getTaskResultDetails(task_id);
                	 }
                	});
    	
                    avoid_hash();

                    // $('table').addClass('table');
                }
            });
            
    }
    
      function exportReportToExcel() {
            $("#pool_filter_form").submit();
           
        }
        
    
</script>

