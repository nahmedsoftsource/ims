<style>
    .violation_class{
        background-color: #f7dcdc !important;
    }
    .warning_class{
        background-color: #f0e1ae !important;
    }

    .select2-container .select2-choice span{
        color: #444 !important;
    }

    #myModal .modal-dialog{
        width: 65% !important;
    }
    #approveModal .modal-dialog{
        width: 50% !important;
    }

</style>

<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('nav_task_unlicensed') ?></h1>
              </div>

              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <form id="task_filters">
                          <div class="col-lg-4">
                           <select name="inspector"  class=" select2 task_filter">
                               <option value=""><?php echo lang('label_t_all_ins')?></option>
                               <?php
                               foreach ($inspectors as $inspector) {
                                   ?>
                                   <option value="<?php echo $inspector['id']?>"><?php echo $inspector['first_name']." ".$inspector['last_name']?></option>
                               <?php } ?>
                           </select>
                       </div>


                          <div class="col-lg-4">
                            <select name="category"  class="select2 task_filter">

                                <option value=""><?php echo lang('label_t_all_cat')?></option>
                               <?php
                               foreach ($categories as $category) {
                                   ?>
                              <option  value="<?php echo $category['id']?>"><?php echo $category['type_name']?></option>
                               <?php
                               }
                               ?>
                            </select>
                           </div>

                          <?php
                            if ($status == "completed" ) {
                            ?>
                                <div class="col-lg-4">
                                 <select name="complete_result" id="" class="select2 task_filter">
                                     <option value=""><?php echo lang('label_t_all_task_res')?></option>
                                     <option value="successfull"><?php echo lang('label_t_pass')?></option>
                                     <!--<option value="warning" ><?php /*echo lang('label_t_warning')*/?></option>-->
                                     <option value="violation"><?php echo lang('label_t_violation')?></option>
                                 </select>
                             </div>
                            <?php
                            }
                            ?>


                          <?php
                          if ($status != "completed") {
                          ?>
                              <div class="col-lg-4">
                               <select name="task_status"  class="select2 task_filter">
                                   <option value=""><?php echo lang('label_t_all_task')?></option>
                                   <option value="started" <?php if($active_status =="started"){ echo "selected"; }?>><?php echo lang('label_t_active')?></option>
                                   <option value="notstarted" <?php if($active_status =="notstarted"){ echo "selected"; }?>><?php echo lang('label_t_not_started')?></option>
                                   <option value="on_way" <?php if($active_status =="on_way"){ echo "selected"; }?>><?php echo lang('label_t_on_way')?></option>
                                   <option value="unfinished" <?php if($active_status =="unfinished"){ echo "selected"; }?>><?php echo lang('label_t_incomplete')?></option>
                                   <option value="waiting_for_audit"  <?php if($active_status =="waiting_for_audit"){ echo "selected"; }?>><?php echo lang('label_t_w_audit')?></option>

                               </select>
                           </div>
                          <?php
                          }
                          ?>

                            <?php  if ($status == "completed" ) {?>
                          <div class="col-lg-4">
                              <input type="text"  name="start_date" id="start_date" value="" class="form-control task_range_date" placeholder="<?php echo lang('label_t_s_date_c')?>">
                          </div>
                          <div class="col-lg-4">
                              <input type="text"  name="end_date" id="end_date" value="" class="form-control task_range_date" placeholder="<?php echo lang('label_t_e_date_c')?>">
                          </div>
                          <?php } ?>

                          <?php  if ($status != "completed" ) {?>
                          <div class="col-lg-4">
                              <input type="text"  name="start_date" id="start_date" value="" class="form-control task_range_date" placeholder="<?php echo lang('label_t_from_due_date')?>">
                          </div>
                          <div class="col-lg-4">
                              <input type="text"  name="end_date" id="end_date" value="" class="form-control task_range_date" placeholder="<?php echo lang('label_t_e_date')?>">
                          </div>
                          <?php } ?>
                          </form>
                          <div class="col-lg-4">
                              <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate filter-loader hidden"></span>
                              <a href="#"  class="btn btn-primary btn-success clear_filters hidden"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>

                          </div>



                          <br clear="all">
                      </div>
                      <!-- /.panel-heading -->

                      <div class="panel-body" id="task_container">
                          <div class="dataTable_wrapper company_filter_tbl">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>

                                          <th><?php echo lang('label_t_cat')?></th>
                                          <th><?php echo lang('label_t_ins_name')?></th>
                                          <th><?php echo lang('label_t_company')?></th>
                                          <th><?php echo lang('label_t_priority')?></th>
                                          <th><?php echo lang('label_t_due_date')?></th>
                                          <th><?php echo lang('label_t_completed_date')?></th>
                                          <th><?php echo lang('label_t_result')?></th>


                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $k=>$value)
                                     {
                                         $task_status = $value['task_status'];
                                         $color_class = "";
                                         if ($value['task_status'] == 'completed') {
                                             if (isset($value['violations']) && $value['violations']!="") {
                                                 $color_class = "violation_class";
                                                 $task_status = lang('label_t_violation');
                                             } else {
                                                 $task_status = lang('label_t_pass');
                                             }
                                         } else if ($value["waiting_for_audit"]==1) {
                                             $task_status = lang('label_t_w_audit');
                                         } else if ($value['task_status'] == "on_way") {
                                             $task_status = lang('label_t_on_way');
                                         } else if ($value['task_status'] == "notstarted") {
                                             $task_status = lang('label_t_not_started');
                                         }else if ($value['task_status'] == "unfinished") {
                                             $task_status = lang('label_t_incomplete');
                                         }

                                         $inspectors =  array();
                                         $inspectors = explode(",", $value['inspectors']);



                                     ?>
                                         <tr class="<?php echo $color_class?>">
                                             <!--<td><?php /*echo $value['task_name']*/?></td>-->
                                             <td><?php
                                             if($value['record_id'] > 0 && ($value["list_id"] == "" || $value["list_id"] == 0))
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
                                                     if(isset( $insData[0]) && isset( $insData[1])) {
                                                         ?>
                                                         <a href="<?php echo base_url() ?>admin/reports/inspector_report_details/<?php echo $insData[0] ?>"> <?php echo $insData[1] ?></a>
                                                         <br>
                                                         <?php
                                                     }
                                                 }?>
                                             </td>
                                             <td><a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['company_id']?>"><?php echo $value['company_name']?></a></td>
                                             <td><?php if($value['priority']==1){ echo lang('label_t_low'); }else if($value['priority']==2){ echo lang('label_t_medium');}else{ echo lang('label_t_high'); }?></td>
                                             <td><?php echo date("M d,Y h:i A", strtotime($value['due_date'])) ?></td>

                                             <td><?php  echo ($value['completed_date']!="")?date("M d,Y h:i A", strtotime($value['completed_date'])):date("M d,Y h:i A", strtotime($value['started_time']))?></td>

                                             <td><?php
                                                 if(isset($value["subvenueVerificationStatus"]) && $value["subvenueVerificationStatus"]!= "" && isset($value["subvenu_verification_id"]) && $value["subvenu_verification_id"] > 0)
                                                 {
                                                     echo $value["subvenueVerificationStatus"];
                                                 }else{
                                                     echo $task_status;
                                                 }

                                                 ?></td>
                                             <td>

                                                 <?php
                                                 if($value['task_status']=='completed')
                                                 {
                                                     ?>
                                                     <a href="#" data-toggle="modal" data-target="#approveModal"  data-task-id="<?php echo $value['id']?>" data-company-id="<?php echo $value["company_id"]?>"  data-address="<?php echo $value["address"]?>" data-inspector-id="<?php if(isset($insData[0])){ echo $insData[0]; }?>" data-company-name="<?php echo $value["company_name"]?>" data-company-name-arb="<?php echo $value["company_name_arabic"]?>"  data-cat-id="<?php echo $value["category_id"]?>" data-cat-name="<?php echo $value["type_name"]?>"  data-activity_ids = "<?php echo $value["c_activity_ids"] ?>" data-est-type="<?php echo $value["establishment_type"] ?>"  class="btn btn-outline btn-info approve_est_btn no-border" title="Approve"><i class="fa fa-check-square-o"></i></a>

                        							 <?php 
                                                    if( $value['list_id']!= "" &&  $value['list_id'] > 0)
                                                    {
                                                      ?>
                                                      <a href="<?php echo base_url()?>admin/task/result_details/<?php echo $value['list_id']?>/<?php echo $value['id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success no-border" title="Details"><i class="fa fa-eye"></i></a>
                                                                            
                                                      <?php  
                                                    }
                                                    ?>
                            
                                                     <?php
                                                 }else if($value['task_status']=='unfinished'){
                                                     ?> <a href="#" data-toggle="modal" data-target="#approveModal"  data-task-id="<?php echo $value['id']?>" data-company-id="<?php echo $value["company_id"]?>"  data-address="<?php echo $value["address"]?>" data-inspector-id="<?php if(isset($insData[0])){ echo $insData[0]; }?>" data-company-name="<?php echo $value["company_name"]?>" data-company-name-arb="<?php echo $value["company_name_arabic"]?>"  data-cat-id="<?php echo $value["category_id"]?>" data-cat-name="<?php echo $value["type_name"]?>"  class="btn btn-outline btn-info approve_est_btn no-border" title="Approve"><i class="fa fa-check-square-o"></i></a>
                                                     <?php
                                                 }

                                                 ?>


                                                 <a href="#" data-toggle="modal" data-target="#myModal" data-task-id="<?php echo $value['id']?>" data-list-id="<?php echo $value['list_id']?>"   class="btn btn-outline btn-primary task_result_btn no-border" title="Summary"><i class="fa fa-list-alt"></i></a>

                                                 <?php if(is_granted() && $value['task_status']!='completed'){?>



                                                     <?php if($value['task_status']=='notstarted')
                                                     {?>
                                                         <a href="<?php echo base_url() ?>admin/task/edit_task/<?php echo $value['id'] ?>"
                                                            class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>
                                                     <?php } ?>

                                                 <?php } ?>
                                             </td>
                                         </tr>
                                      <?php
                                     }
                                    ?>
                                  </tbody>
                              </table>
                          </div>

                          <div class="row">

                              <div class="col-sm-12">
                                  <?php   if($to_no > 0){
                                  ?>
                                  <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo $start_no;?> to <?php echo $to_no;?> of <?php echo $total_no;?> records</div></div>
                              <?php } ?>
                          </div>
                          <div class="col-sm-12">
                              <div class="dataTables_paginate paging_simple_numbers"
                                   id="dataTables-example_paginate">
                                  <?php
                                  //render pagination
                                  echo $links;
                                  ?>
                              </div>
                          </div>
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>
      <!-- /#page-wrapper -->

  </div>
      <input type="hidden" name="type" id="type" value="<?php echo $status?>">
      <input type="hidden" name="syn_with_vms" id="syn_with_vms" value="0">

    <!-- Modal -->


        <div class="modal " id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title"><?php echo lang('label_t_details')?></h4>
                      </div>
                      <div class="modal-body task_detail_container">

                      </div>
                      <div class="modal-footer">
                          <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
                      </div>
                  </div>
                  <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
          </div>

        <div class="modal " id="approveModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title"><span id="modalHeader"><?php echo lang('nav_task_approve_est')?></span></h4>
                      </div>
                      <div class="modal-body">

                          <div class="row clearfix">
                              <div class='alert alert-success hidden task-success-msg'>Task added successfully.</div>
                              <div class='alert alert-danger hidden task-error-msg'></div>
                              <form role="form" id="approve_unlicensed_form" name="approve_unlicensed_form" class="form-horizontal"
                                    method="post">

                                  <div class="form-group">

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_est_name')?></label>
                                          <div class="col-sm-6 ">
                                              <input type="text" name="company_name" id="company_name" value="" class="form-control">
                                          </div>
                                      </div>


                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_est_name_arb')?></label>
                                          <div class="col-sm-6 ">
                                              <input type="text" name="company_name_arb" id="company_name_arb" value="" class="form-control">
                                          </div>
                                      </div>

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_address')?></label>
                                          <div class="col-sm-6 ">
                                              <textarea name="address" id="address" class="form-control"></textarea>
                                          </div>
                                      </div>

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_cat_name')?></label>
                                          <div class="col-sm-6">
                                              <select name="category_id[]"  id="category_id" class="select2 approved_categories" multiple >
                                                  <?php
                                                  foreach ($categories  as $cat) {
                                                      ?>
                                                      <option value="<?php echo $cat['id'] ?>"><?php echo $cat['type_name']; ?></option><?php
                                                  }
                                                  ?>
                                              </select>

                                          </div>
                                      </div>

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"><?php echo lang('nav_task_activitycode')?></label>
                                          <div class="col-sm-6 activity_code_container" >
                                              <input class="ajax-activitycode-filter approved_activities" name="activity_id"   >


                                          </div>
                                      </div>

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"></label>
                                          <div class="col-sm-2">
                                              <input type="hidden" name="company_id"  id="company_id" value="">
                                              <input type="hidden" name="task_id"  id="task_id" value="">
                                              <input type="hidden" name="inspector_id"  id="inspector_id" value="">
                                              <a href="#" class="btn btn-primary est_approve_btn">
                                                  <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate approval-loader   hidden spin"></span> <?php echo lang('nav_task_approve');?></a>

                                          </div>
                                      </div>


                                      </div>
                                  </form>
                              </div>


                      </div>
                      <div class="modal-footer">
                          <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
                      </div>
                  </div>
                  <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->

    <div class="modal " id="updateCompanyContactInfoModel" tabindex="-10000" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Update Company Contact Details</h4>
                </div>


                <div class="modal-body">
                    <div class="row clearfix">
                        <div class="col-sm-12">

                            <div class='col-sm-offset-4 alert alert-danger  hidden details-response-msg'></div>

                        </div>

                        <?php

                        $designationEng = array("1"=>"Manager", "2"=>"Owner", "3"=>"PRO", "4"=>"Secretary", "5"=>"Others");
                        $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");
                        $designationArray = ($site_lang =="english")?$designationEng:  $designationArb;

                        ?>

                        <form role="form" id="company_info_form" name="company_info_form" class="form-horizontal"
                              method="post">

                            <div class="form-group">

                                <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_t_pro_contact_desig') ?></label>
                                    <div class="col-sm-6">
                                        <select name="contact_designation" id="contact_designation" class="form-control">
                                            <option value="">Select Designation</option>
                                            <?php
                                            foreach ($designationArray as $designationIndex=>$designation){
                                                ?>
                                                <option value="<?php echo $designationIndex?>"><?php echo $designation?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_t_pro_name') ?></label>
                                    <div class="col-sm-6">
                                        <input type="text" name="pro_name" id="pro_name" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_t_pro_email') ?></label>
                                    <div class="col-sm-6">
                                        <input type="text" name="pro_email" id="pro_email" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_t_pro_contact') ?></label>
                                    <div class="col-sm-6">
                                        <input type="text" name="pro_contact_no" id="pro_contact_no" class="form-control">
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_t_pro_contact_p_desig') ?></label>
                                    <div class="col-sm-6">

                                        <select name="contact_provider_designation" id="contact_provider_designation" class="form-control">
                                            <option value="">Select Designation</option>
                                            <?php
                                            foreach ($designationArray as $designationIndex=>$designation){
                                                ?>
                                                <option value="<?php echo $designationIndex?>"><?php echo $designation?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_t_pro_contact_p_name') ?></label>
                                    <div class="col-sm-6">
                                        <input type="text" name="contact_provider_name" id="contact_provider_name" class="form-control">
                                    </div>
                                </div>




                                <div class="form-group">
                                    <label class="col-sm-4 control-label" for="form_type"></label>
                                    <div class="col-sm-2">
                                        <input type="hidden" name="proCompanyID">
                                        <a href="#" class="btn btn-primary submit-contact-details"><span class="glyphicon glyphicon-refresh glyphicon-refresh-animate  hidden spin contact-detail-spin"></span> <?php echo lang('update_contact_details')?></a>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>

                </div>


                <div class="modal-footer">
                    <button type="button" class="btn btn-default"
                            data-dismiss="modal"><?php echo lang('label_close') ?></button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>


<input type="hidden" id="freezone_label" value="<?php echo lang("nav_task_freezone_est")?>">
<input type="hidden" id="unlicensed_label" value="<?php echo lang("nav_task_approve_est")?>">

    <script>
    var selObj ;
    $(document).ready(function () {


        $('.approve_est_btn').bind('click', function(){
            selObj =  $(this).parent().parent();
            $("#company_id").val($(this).data('company-id'));
            $("#task_id").val($(this).data('task-id'));
            $("#inspector_id").val($(this).data('inspector-id'));
            $("#company_name").val($(this).data('company-name'));
            $("#company_name_arb").val($(this).data('company-name-arb'));
          var acIds = $(this).data('activity_ids');
          var estType = $(this).data('est-type');
          var headerLabe = $("#unlicensed_label").val();
          if(estType == "free_zone")
          {
           var headerLabe = $("#freezone_label").val();
          }
          
          $("#modalHeader").html(headerLabe);
          
          if(acIds!="")
          {
           fetchActivityCodeText(acIds);
          }
         
     

            var cat_id = $(this).data('cat-id');
            var cat_name = $(this).data('cat-name');

            var arr = {id: cat_id, text:cat_name}

            $('.approved_categories').select2('data', arr);

            $(".task-success-msg").addClass("hidden")
            //$(".task-success-msg").removeClass("alert-success");
            //approve_est_btn
        })


        $(".submit-contact-details").bind("click", function () {

            saveProContactDetails();
        });


        $('body').on('click','ul.pagination>li>a',function(e){
            e.preventDefault();  // prevent default behaviour for anchor tag
            var Pagination_url = $(this).attr('href'); // getting href of <a> tag

            if(!$(this).parent().hasClass("active"))
            {
                var type = $('#type').val();
                var syn_with_vms = $('#syn_with_vms').val();
                var formdata = $('#task_filters').serialize();


                $.ajax({
                    url:Pagination_url,
                    type:'POST',
                    data:{"formdata":formdata, 'type':'completed', "syn_with_vms":0, csrf_dtcm_token:csrf_token},
                    success:function(data){

                        $('#task_container').html(data);

                        $('.record_tbl').DataTable({
                            responsive: true,
                            paging: false,
                            info:false
                        });



                        $('.approved_categories').on("change.select2", function(e) {
                            if($('.approved_categories').select2("val").length>0)
                            {
                                var selected_categories = $('.approved_categories').select2("val");
                                //getSelectedCategoriesActivityCode(selected_categories)
                            }
                         });

                        $('.task_result_btn').bind('click', function(){
                            var task_id = $(this).data('task-id');
                            var list_id = $(this).data('list-id');
                            getTaskResultDetails(task_id, list_id);


                        })



                        $('.approve_est_btn').bind('click', function(){
                            selObj =  $(this).parent().parent();
                            $("#company_id").val($(this).data('company-id'));
                            $("#task_id").val($(this).data('task-id'));
                            $("#inspector_id").val($(this).data('inspector-id'));
                            $("#company_name").val($(this).data('company-name'));
                            $("#company_name_arb").val($(this).data('company-name-arb'));
                            $("#address").val($(this).data('address'));
                            var cat_id = $(this).data('cat-id');
                            var cat_name = $(this).data('cat-name');

                            var arr = {id: cat_id, text:cat_name}

                            $('.approved_categories').select2('data', arr);
                        })

                        $('.est_approve_btn').bind('click', function(){
                            approveUnLicensedEstablishment(selObj);
                        })





                        $('.task_range_date').datetimepicker({ format: 'YYYY-MM-DD'});
                        $('.task_range_date').bind('blur', function () {
                            var start_date = $('#start_date').val();
                            var end_date = $('#end_date').val();
                            if($.trim(start_date)!="" && $.trim(end_date)!="")
                            {
                                filterTasks();
                            }




                        })




                        avoid_hash();

                        // $('table').addClass('table');
                    }
                });

            }
        });



        $('.select2').select2();

        $('.ajax-activitycode-filter').select2({
            placeholder: "Select Activity Code",
            allowClear: true,
            multiple:true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/company/searchActivityCodeByName/",
                dataType: 'json',
                quietMillis: 100,
                data: function (term) {
                    return {
                        query: term,
                        categoryID: $('.approved_categories').select2("val"),
                        csrf_dtcm_token:csrf_token
                    };
                },
                results: function (data) {
                    var results = [];
                    if(data.response=="success")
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


        $('.approved_categories').on("change.select2", function(e) {
            if($('.approved_categories').select2("val").length>0)
            {
                var selected_categories = $('.approved_categories').select2("val");
                //getSelectedCategoriesActivityCode(selected_categories)
            }




        });


       /* $('.ajax-company-filter').select2({

            ajax: {
                type: 'POST',
                url: base_url + "admin/company/searchCompanyByName/",
                dataType:'JSON',
                data: function (params) {
                    return {
                        query: params
                    };
                },
                processResults: function (data, params) {
                    return {
                        results: data.data
                    };
                }
            }
        });*/


        $('.task_result_btn').bind('click', function(){
            var task_id = $(this).data('task-id');
            var list_id = $(this).data('list-id');
            getTaskResultDetails(task_id, list_id);


        })

        $('.approve_est_btn').bind('click', function(){
            selObj =  $(this).parent().parent();
            $("#company_id").val($(this).data('company-id'));
            $("#task_id").val($(this).data('task-id'));
            $("#inspector_id").val($(this).data('inspector-id'));
            $("#company_name").val($(this).data('company-name'));
            $("#address").val($(this).data('address'));
           var cat_id = $(this).data('cat-id');
           var cat_name = $(this).data('cat-name');

            var arr = {id: cat_id, text:cat_name}

            $('.approved_categories').select2('data', arr);
         })

        $('.est_approve_btn').bind('click', function(){
           approveUnLicensedEstablishment(selObj);
         })





        $('.task_range_date').datetimepicker({ format: 'YYYY-MM-DD'});
        $('.task_range_date').bind('blur', function () {
            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();
            if($.trim(start_date)!="" && $.trim(end_date)!="")
            {
                filterTasks();
            }




        })
    })


    function  getTaskResultDetails(task_id, list_id)
    {
        $('.task_detail_container').html("");
        $.ajax({
            url: base_url + "admin/task/getTaskResultDetails/",
            type: "POST",
            data: {"task_id":task_id, 'list_id':list_id, csrf_dtcm_token:csrf_token},
            success: function (data) {
               $('.task_detail_container').html(data)

                $(".edit_contact_details").bind("click", function () {
                    showContactEditModel();

                });

            },
            error: function () {
            }
        });
    }

    function  getSelectedCategoriesActivityCode(categoriesIDs)
    {

       /* $.ajax({
            url: base_url + "admin/company/getSelectedCategoriesActivityCode/",
            type: "POST",
            data: {"categoriesIDs":categoriesIDs},
            success: function (data) {
                if(data.response =="success")
                {
                    var content = "";
                    var multiInsArray = [];
                    $.each(data.data, function (index, value) {

                        var arr = {id: value.id, text: value.activity_name+"("+value.activity_code+")"}
                        multiInsArray.push(arr);


                    })

                    $('#activity_id').html('');
                    $('#activity_id').select2('data', multiInsArray);
            }

            },
            error: function () {
            }
        });*/
    }


    function showContactEditModel(){


        var pro_name =  $("#pro_name_id").html();
        var pro_designation =  $("#pro_name_id").data("designation");
        var pro_email  =  $("#pro_email_id").html();
        var pro_contact  =  $("#pro_contact_id").html();
        var pro_contact_provider_name  =  $("#contact_provider_name").html();
        var pro_provider_designation  =  $("#provider_designation_id").data("designation");

        var proCompanyID = $("#proCompanyID").val();

        $('#company_info_form [name="pro_name"]').val(pro_name);
        $('#company_info_form [name="pro_email"]').val(pro_email);
        $('#company_info_form [name="pro_contact_no"]').val(pro_contact);
        $('#company_info_form [name="contact_designation"]').val(pro_designation);

        $('#company_info_form [name="contact_provider_name"]').val(pro_contact_provider_name);
        $('#company_info_form [name="contact_provider_designation"]').val(pro_provider_designation);
        $('#company_info_form [name="proCompanyID"]').val(proCompanyID);

        $("#updateCompanyContactInfoModel").modal("show");
    }

    function  saveProContactDetails() {

        $(".contact-detail-spin").removeClass("hidden");
        var formdata = $("#company_info_form").serialize()+"&csrf_dtcm_token="+csrf_token+"";

        $.ajax({
            url: base_url + "admin/task/updateEstProDetails/",
            type: "POST",
            data: formdata,
            success: function (data) {

                $(".contact-detail-spin").addClass("hidden");

                if(data.response =="success"){
                    $(".details-response-msg").removeClass("alert-danger hidden");
                    $(".details-response-msg").addClass("alert-success");
                    $(".details-response-msg").html("Pro contact details updated successfully");

                    $("pro_name_title").html(data.name_title);
                    $("pro_name_id").html(data.pro_name);
                    $("pro_email_title").html(data.email_title);
                    $("pro_email_id").html(data.pro_email);
                    $("pro_contact_title").html(data.contact_title);
                    $("pro_contact_id").html(data.pro_contact_no);
                    $("contact_provider_name").html(data.contact_provider_name);
                    $("provider_designation_id").html(data.contact_provided_by);
                }else {
                    $(".details-response-msg").removeClass("alert-success hidden");
                    $(".details-response-msg").addClass("alert-danger");
                    $(".details-response-msg").html(data.msg);
                }


                setTimeout(function () {
                    $("#updateCompanyContactInfoModel").modal("hide");
                    $(".details-response-msg").addClass("hidden");
                }, 2000);


            },
            error: function () {
            }
        });

    }


function fetchActivityCodeText(ids) 
{
    $.ajax({
        type: 'POST',
         url: base_url + "admin/company/searchActivityCodeByIds/",
        dataType: 'json',
        data: {
            query: ids, // Send IDs as a comma-separated string or adjust as per your API
            csrf_dtcm_token: csrf_token
        },
        success: function(data) {
           
           var results = [];
                    if(data.response=="success")
                    {
                        $.each(data.data, function(index, item){
                            results.push({
                                id: item.id,
                                text: item.text
                            });
                        });
                        
                       // console.log(results);
                     //     $('.ajax-activitycode-filter').val(results).trigger('change');
                     
                   //  $('.ajax-activitycode-filter').select2('data', {id:103, text:'ENABLED_FROM_JS'});
                     $('.ajax-activitycode-filter').select2('data', results);     
                    }
                    
                  
                    
                    
                                      
            
        }
    });
}



</script>

