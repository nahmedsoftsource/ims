<?php
$DstCategoryID="";
?>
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

    #myModal {
        overflow: auto !important;
    }

    .select2-container-multi .select2-choices{
        border-radius: 4px !important;
    }

    .margin-class-btn{
        margin-left: 5px;
    }
     
    .additional_notes{
 color:#D21F3C;
}

</style>

<style media="print">
    @page {
        size: auto;
        margin: 0;
    }


</style>

<div id="wrapper">

      <!-- Navigation -->
    <?php echo (isset($left_navigation))?$left_navigation:""; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo (isset($status) && $status =="general")?lang('label_t_heading'): lang('label_t_heading2'); ?></h1>
              </div>

              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <form id="task_filters"  method="post" action="<?php echo base_url()?>admin/export_report/exportTaskResultSummary" target="_blank" >
                              <input type="hidden" name="type" id="type" value="<?php echo $status?>">
                              <input type="hidden" name="syn_with_vms" id="syn_with_vms" value="1">

<?php 
$companyClass = "";
$driverClass="hidden";
$individualDriverId  =  "";

if(isset($individual_driver_task) && $individual_driver_task == true && isset($individual_driver_id) && $individual_driver_id > 0)
{
   
    $companyClass = "hidden";
    $driverClass="";
    $individualDriverId = $individual_driver_id;
}
?>
                              <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>



                              <div class="col-lg-2 license_task <?php echo $companyClass?>">
                                   <input class="ajax-company-filter task_filter" name="company"  id="company_listing_filter" placeholder="<?php echo lang('label_t_all_comp')?>">
                              </div>




                              <?php
                              if(isset($status) && $status == "completed" && isset($drivers)){
                                  ?>
                              <div class="col-lg-2 freelance_driver_conatiner <?php echo $driverClass?>">
                                      <select name="driverID"  class=" select2 task_filter">
                                          <option value=""><?php echo lang('label_freelance_driver')?></option>
                                          <?php
                                          foreach ($drivers as $driver) {
                                              if($individualDriverId!= "" && $individualDriverId ==$driver['id'] )
                                              {
                                                 ?>
                                                  <option value="<?php echo $driver['id']?>" selected><?php echo $driver['fullName']?></option>
                                                 <?php 
                                              }else {
                                                  ?> <option value="<?php echo $driver['id']?>"><?php echo $driver['fullName']?></option><?php 
                                              }
                                              ?>
                                             
                                          <?php } ?>
                                      </select>

                              </div>
                                  <?php
                              }?>


                        <?php
                        $dstClass= (isset($status) && $status == "completed")?" category-listing-select":"";
                        ?>

                          <div class="col-lg-2">
                            <select name="category"  class="select2 task_filter <?php echo $dstClass?>">

                                <option value=""><?php echo lang('label_t_all_cat')?></option>
                               <?php
                               if(isset($categories) && is_array($categories))
                               {
                                   foreach ($categories as $category) {
                                       if($category["is_dst_category"]==1)
                                       {
                                           $DstCategoryID = $category["id"];
                                       }
                                       ?>
                                       <option  value="<?php echo $category['id']?>"><?php echo $category['type_name']?></option>
                                       <?php
                                   }
                               }

                               ?>
                            </select>
                           </div>

                              <div class="col-lg-2">
                                  <select name="inspection_type_id"  class="task_filter select2">

                                      <option value=""><?php echo lang('label_t_ins_type')?></option>
                                      <?php
                                      if(isset($inspection_types) && is_array($inspection_types))
                                      {
                                          foreach ($inspection_types as $inspection_type) {

                                              ?>
                                              <option  value="<?php echo $inspection_type['id']?>"><?php echo $inspection_type['ins_type_name_arb']?></option>
                                              <?php
                                          }
                                      }

                                      ?>
                                  </select>
                              </div>


                              <?php
                              if(isset($status) && $status == "completed")
                              {
                               ?>
                                  <div class="dst-details-container hidden">
                                      <div class="col-lg-3">
                                          <select name="classification"  id="classification" class=" select2 task_filter"  data-placeholder="<?php echo lang('label_classification')?>">

                                              <option value=""><?php echo lang('all_classifications')?></option>
                                              <?php
                                              if(isset($classifications) && is_array($classifications) && count($classifications) > 0)
                                              {
                                                  foreach ($classifications as $classification) {
                                                      ?>
                                                      <option value="<?php echo $classification['classification']?>" ><?php echo $classification['classification']?></option>
                                                  <?php }
                                              }
                                              ?>
                                          </select>
                                      </div>
                                      <div class="col-lg-3">
                                          <select name="classificationCategoryID" id="classificationCategoryID" class="select2 task_filter">
                                              <option value=""><?php echo lang('label_all_dst_checklist')?></option>
                                              <?php
                                              if(isset($classification_categories) && is_array($classification_categories) && count($classification_categories) > 0)
                                              {
                                                  foreach ($classification_categories as $dst_cat)
                                                  {
                                                      ?>
                                                      <option value="<?php echo $dst_cat["id"]?>"><?php echo $dst_cat["name"]?></option>
                                                      <?php
                                                  }
                                              }

                                              ?>
                                          </select>
                                      </div>

                                  </div>
                                  <?php
                              }
                              ?>

                              <div class="col-lg-2 license_task">

                                  <select name="task_type"  class="select2 task_filter task_type_selectbox">
                                      <option value=""><?php echo lang("label_t_type")?></option>
                                      <option value="license"><?php echo lang("label_license_tasks")?></option>
                                      <option value="permit"><?php echo lang("label_permit_tasks")?></option>
                                      <option value="subvenue"><?php echo lang("label_subvenue_tasks")?></option>
                                      <option value="pool"  <?php if((isset($active_status)) && $active_status =="pool"){ echo "selected"; }?>><?php echo lang('label_t_pool')?></option>
                                      <option value="area_task" ><?php echo lang('add_area_task')?></option>
                                      <option value="zone_task" ><?php echo lang('add_zone_task')?></option>
                                      <option value="dnrd_task" ><?php echo lang('dnrd_task')?></option>
                                      <option value="complaint_task" ><?php echo lang('complaint_task')?></option>
                                      <option value="individual_driver" <?php if((isset($individual_driver_task)) && $individual_driver_task == true){ echo "selected"; }?> ><?php echo lang("label_freelance_task")?></option>
                                      <option value="subvenue_verification"><?php echo lang("subvenue_verification")?></option>
                                      <option value="classification_unit"><?php echo lang("hh_classification_task")?></option>
                                      <option value="operator_registration"><?php echo lang("hh_operator_task")?></option>
                                      <option value="complaint_pool"><?php echo lang("label_complaint_pool")?></option>
                                      <option value="subvenue_pool"><?php echo lang("label_subvenue_pool")?></option>
                                      <option value="classification_pool"><?php echo lang("label_classfication_pool")?></option>
                                      <option value="operator_pool"><?php echo lang("label_operator_pool")?></option>
                                        

                                     <!-- <?php
/*                                      if($status == "completed" && isset($drivers)){
                                          */?><option value="individual_driver"><?php /*echo lang("label_freelance_task")*/?></option>--><?php
/*                                      }
                                      */?>

                                  </select>


                                  <!-- <div class="checkbox checkbox-warning checkbox-inline" style="margin-left:20px;margin-top:6px">
                                      <input id="include_epermit" type="checkbox"  autocomplete="off" value="1" name="include_epermit" class="checkbox-inline include_epermit_checkbox" >
                                      <label for="include_epermit"><?php /*echo lang("label_only_permit_tasks")*/?></label>
                                  </div>-->


                              </div>

                              <div class="col-lg-2 subvenue_dropdown hidden">
                                  <input class="ajax-subvenue-filter task_filter" name="subvenueID"  id="subvenueID" placeholder="<?php echo lang('label_permit_subvenue')?>">
                              </div>

                              <?php
                              if($status != "completed"){
                              ?>

                              <div class="col-lg-2 license_task task_assignment_container hidden">
                                  <select name="task_assignment"  id="task_assignment" class="select2 task_filter ">

                                      <option value=""><?php echo lang('label_t_all_task_new_status')?></option>
                                      <option value="unassigned"  <?php if($active_status =="unassigned"){ echo "selected"; }?>><?php echo lang('label_t_unassigned')?></option>
                                      <option value="assigned"  <?php if($active_status =="assigned"){ echo "selected"; }?>><?php echo lang('label_t_all_assigned')?></option>
                                </select>
                              </div>
                              <?php
                              }
                              ?>

                              <div class="col-lg-2 license_task zone-listing-box hidden">
                                  <select name="zone_id" id="zone_id"  class="select2 task_filter">
                                      <option value=""><?php echo lang("select_zone")?></option>
                                      <?php
                                      if(isset($zones) && is_array($zones) && count($zones) > 0)
                                      {
                                          foreach ($zones as $zone)
                                          {
                                              ?><option value="<?php echo $zone["id"]?>"><?php echo $zone["zone_name"]?></option> <?php
                                          }
                                      }

                                      ?>

                                  </select>
                              </div>

                              <div class="col-lg-2 license_task area-listing-box hidden">
                                  <select name="area_id" id="area_id"  class="select2 task_filter">
                                      <option value=""><?php echo lang("select_area")?></option>
                                      <?php
                                      if(isset($areas) && is_array($areas) && count($areas) > 0)
                                      {
                                          foreach ($areas as $area)
                                          {
                                              ?><option value="<?php echo $area["id"]?>"><?php echo $area["area_name"]?></option> <?php
                                          }
                                      }

                                      ?>

                                  </select>
                              </div>


                          <?php
                            if (isset($status) &&  $status == "completed" ) {
                            ?>
                                <div class="col-lg-2">
                                 <select name="complete_result" id="complete_result" class="select2 task_filter">
                                     <option value=""><?php echo lang('label_t_all_task_res')?></option>
                                     <option value="successfull"><?php echo lang('label_t_pass')?></option>
                                     <!--<option value="warning" ><?php /*echo lang('label_t_warning')*/?></option>-->
                                     <option value="violation"><?php echo lang('label_t_violation')?></option>
                                     <option value="unfinished" <?php if($active_status =="unfinished"){ echo "selected"; }?>><?php echo lang('label_t_incomplete')?></option>
                                     <option value="met"><?php echo lang('label_met')?></option>
                                     <option value="unmet" ><?php echo lang('label_unmet')?></option>
                                     <option value="warning" ><?php echo lang('label_warning')?></option>

                                 </select>
                             </div>

                                <div class="col-lg-2">
                                    <select name="is_actioned" id="is_actioned" class="select2 task_filter">
                                        <option value=""><?php echo lang('label_t_all_task')?></option>
                                        <option value="yes"><?php echo lang('actioned')?></option>
                                        <option value="no"><?php echo lang('not_actioned')?></option>


                                    </select>
                                </div>
                            <?php
                            }
                            ?>






                              <?php
                              if ((isset($status)) && $status != "completed") {
                                  ?>
                              <div class="col-lg-2">
                               <select name="task_status" id="filter_task_status"  class="select2 task_filter">
                                   <option value=""><?php echo lang('label_t_all_task')?></option>
                                   <option value="started" <?php if($active_status =="started"){ echo "selected"; }?>><?php echo lang('label_t_active')?></option>
                                   <option value="notstarted" <?php if($active_status =="notstarted"){ echo "selected"; }?>><?php echo lang('label_t_not_started')?></option>
                                   <option value="on_way" <?php if($active_status =="on_way"){ echo "selected"; }?>><?php echo lang('label_t_on_way')?></option>
                                   <option value="waiting_for_audit"  <?php if($active_status =="waiting_for_audit"){ echo "selected"; }?>><?php echo lang('label_t_w_audit')?></option>
                                   <option value="asked_for_more_info"  <?php if($active_status =="asked_for_more_info"){ echo "selected"; }?>><?php echo lang('asked_for_more_info')?></option>
                                   <?php /*if($role=="admin"){*/?><!--
                                   <option value="unassigned"  <?php /*if($active_status =="unassigned"){ echo "selected"; }*/?>><?php /*echo lang('label_t_unassigned')*/?></option>
                                   <option value="pool"  <?php /*if($active_status =="pool"){ echo "selected"; }*/?>><?php /*echo lang('label_t_pool')*/?></option>
                                    --><?php /*} */?>
                               </select>
                           </div>



                          <?php
                          }
                          ?>
                          <div class="col-lg-2 license_task">
                              <input type="text"  name="license_no"  value="" class="form-control search_est_by_license_no" placeholder="<?php echo lang('label_t_license_no')?>">
                          </div>

                            <?php  if ((isset($status)) && $status == "completed" ) {?>
                          <div class="col-lg-2">
                              <input type="text"  name="start_date" id="start_date" value="<?php echo (isset($selectedDate) && $selectedDate!="")?$selectedDate." 00:00":""?>" class="form-control task_range_date" placeholder="<?php echo lang('label_t_s_date_c')?>">
                          </div>
                          <div class="col-lg-2">
                              <input type="text"  name="end_date" id="end_date" value="<?php echo (isset($selectedDate) && $selectedDate!="")?$selectedDate." 23:59":""?>" class="form-control task_range_date" placeholder="<?php echo lang('label_t_e_date_c')?>">
                          </div>
                           <div class="col-lg-2">
                              <input type="text"  name="reference_no" id="reference_no" value="" class="form-control search_by_vms_refno" placeholder="<?php echo lang('label_vms_reference_no')?>">
                          </div>
                          <?php } ?>

                          <?php  if ((isset($status)) && $status != "completed" ) {?>
                          <div class="col-lg-2">
                              <input type="text"  name="start_date" id="start_date" value="" class="form-control task_range_date" placeholder="<?php echo lang('label_t_from_due_date')?>">
                          </div>
                          <div class="col-lg-2">
                              <input type="text"  name="end_date" id="end_date" value="" class="form-control task_range_date" placeholder="<?php echo lang('label_t_e_date')?>">
                          </div>

                          <?php } ?>



                              <div class="col-lg-4">
                                  <select name="inspector[]"  id="inspector_listing" class=" select2 task_filter" multiple data-placeholder="<?php echo lang('label_t_all_ins')?>">

                                      <?php
                                      if(isset($inspectors) && is_array($inspectors) && count($inspectors) > 0)
                                      {
                                          foreach ($inspectors as $inspector) {
                                              ?>
                                              <option value="<?php echo $inspector['id']?>" <?php echo (isset($selectedInspector) && $selectedInspector == $inspector["id"])?"selected":""?>><?php echo $inspector['first_name']." ".$inspector['last_name']?></option>
                                          <?php }
                                      }
                                      ?>
                                  </select>
                              </div>

                              <?php
                              if($status == "completed" && isset($drivers)){
                              ?>
                              <div class="col-lg-2">
                                <input type="text" class="form-control task_filter" name="driver_license_number" placeholder="<?php echo lang("driver_license_number")?>" >
                              </div>
                                  <div class="col-lg-2">
                                      <input type="text" class="form-control task_filter" name="driver_plate_number" placeholder="<?php echo lang("plate_number")?>" >
                                  </div>
                              <?php } ?>

                          </form>
                          <br clear="all">

                          <div class="col-lg-offset-3 col-lg-4">
                                <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate filter-loader hidden spin" style="margin-top: 6px;"></span>


                                <a href="#" class="btn btn-success btn-outline export_to_excel_btn pull-right margin-class-btn" ><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>

                              <a href="#"  class="btn btn-primary btn-success clear_filters pull-right  margin-class-btn <?php echo (isset($selectedDate) && isset($selectedInspector) && $selectedDate!="" &&  $selectedInspector!="")?"":"hidden" ?>"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>

                          </div>
                          <div class="col-md-5">

                              <a href="<?php echo base_url()?>admin/task/add_task" class="btn btn-primary  pull-right margin-class-btn"><?php echo lang('label_t_add_task')?></a>
                              <a href="<?php echo base_url()?>admin/task/add_area_task" class="btn btn-primary pull-right margin-class-btn"><?php echo lang('add_area_task')?></a>
                              <a href="<?php echo base_url()?>admin/task/add_zone_task" class="btn btn-primary pull-right margin-class-btn"><?php echo lang('add_zone_task')?></a>
                          </div>



                          <br clear="all">
                      </div>
                      <!-- /.panel-heading -->

                      <div class="panel-body" id="task_container" style="overflow:auto">
                          <div class="dataTable_wrapper company_filter_tbl">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>

                                          <th><?php echo lang('label_t_cat')?></th>
                                          <th><?php echo lang('label_t_ins_name')?></th>
                                           <th><?php echo (isset($freelance_driver_chk))?lang('label_freelance_driver_name'):lang('label_t_company')?></th>
                                          <th><?php echo lang('label_t_license_no')?></th>
                                          <th><?php echo lang('label_t_priority')?></th>
                                          <th><?php echo lang('label_t_due_date')?></th>
                                          <?php
                                          if(isset($status) && $status=="completed"){
                                          ?><th><?php echo lang('label_t_completed_date')?></th><?php
                                          }
                                          ?>
                                          <?php
                                         /* if(isset($status) && $status=="unfinished"){
                                          */?><!--<th><?php /*echo lang('label_t_tstart_date')*/?></th>--><?php
/*                                          }*/
                                          ?>
                                          <?php
                                          if ($status == "completed") {
                                            ?>  <th><?php echo lang('label_t_result')?></th><?php
                                          } else {
                                            ?>  <th><?php echo lang('label_t_status')?></th><?php
                                          }
                                          ?>

										<th><?php echo lang('label_additional_notes')?></th>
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

                                                 if (isset($value['violations']) && $value['violations']!="")
                                                 {
                                                     $color_class = "violation_class";
                                                     if(isset($value["is_dst_category"]) && $value["is_dst_category"]==1)
                                                     {
                                                         $task_status = lang('label_unmet');
                                                     }else
                                                     {
                                                         $task_status = lang('label_t_violation');
                                                     }
                                                 } else if (isset($value['warnings'])    && $value['warnings'] > 0) {
                                                     $color_class = "warning_class";
                                                     $task_status = lang('label_t_warning');
                                                 }else if ($value["unmetCount"] > 0)
                                                 {
                                                     $color_class = "violation_class";
                                                     $task_status = lang('label_unmet');
                                                 }
                                                 else {


                                                     if(isset($value["is_dst_category"]) && $value["is_dst_category"]==1)
                                                     {
                                                         $task_status = lang('label_met');
                                                     }else
                                                     {
                                                         $task_status = lang('label_t_pass');
                                                     }


                                                 }
                                             } else if ($value["waiting_for_audit"]==1 && $value["task_status"]=="notstarted") {
                                                 $task_status = lang('label_t_w_audit');
                                             }
                                             else if ( $value["task_status"]=="waiting_for_audit" && isset($value["hh_is_reviewed"]) && strtolower($value["hh_is_reviewed"])== "yes") {
                                                 $task_status = lang('asked_for_more_info');
                                             }
                                             else if ($value['task_status'] == "on_way") {
                                                 $task_status = lang('label_t_on_way');
                                             } else if ($value['task_status'] == "notstarted") {
                                                 $task_status = lang('label_t_not_started');
                                             }else if ($value['task_status'] == "unfinished") {
                                                 $task_status = lang('label_t_incomplete');
                                             }

                                             $inspectors =  array();
                                             if(isset($value['inspectors'])){
                                                 $inspectors = explode(",", $value['inspectors']);
                                             }
                                               
                                             $colorCode = "";
                                             if(isset($value["colorCode"]) && $value["colorCode"]!= "")
                                             {
                                                 $colorCode = "color:".$value["colorCode"];
                                             }



                                             ?>
                                             <tr class="<?php echo $color_class?>">
                                                 <!--<td><?php /*echo $value['task_name']*/?></td>-->
                                                 <td style="<?php echo $colorCode?>"> <?php
                                                 if($value['record_id'] > 0 && ($value["list_id"] == "" || $value["list_id"] == 0))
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
                                                     if(isset($freelance_driver_chk) && $freelance_driver_chk == 1 && isset($value["driverName"]) && $value["driverName"]!="")
                                                     {
                                                         ?>
                                                        <a href="#" class="freelance_driver_detail_btn" data-id="<?php echo $value["driverID"]?>"><?php echo $value['driverName']?></a>
                            
                            
                                                        <?php
                                                     }
                                                     else 
                                                     {
                                                         
                                                         ?>
                                                     <a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['company_id']?>"><?php echo (isset($site_lang) && $site_lang=="english")?$value['company_name']:$value['company_name_arabic'];?></a>

                                                     <?php
                                                     if(isset($value["selected_classification"]) && $value["selected_classification"]!="")
                                                     {
                                                      ?> <div class="company_divider"></div><?php
                                                      echo $value["selected_classification"];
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

                                                     if($value["area_name"]!="" && isset($value["is_area_task"]) && $value["is_area_task"]!="")
                                                     {

                                                         $isAreaTask = json_decode( $value["is_area_task"], true);
                                                         echo '<div class="company_divider"></div>';
                                                         echo (isset($isAreaTask[0]["id"]))? $value["area_name"]:"";
                                                     }

                                                   
                                                     }
                                                     ?>
                                                    
                                                 </td>
                                                 <td><?php echo $value['license_info']?></td>
                                                 <td><?php if($value['priority']==1){ echo lang('label_t_low'); }else if($value['priority']==2){ echo lang('label_t_medium');}else{ echo lang('label_t_high'); }?></td>
                                                 <td><?php echo date("M d,Y h:i A", strtotime($value['due_date'])) ?></td>

                                                 <?php
                                                 if($value['task_status']=='completed' || $value['task_status']=='unfinished'){
                                                     ?><td><?php  echo ($value['task_status']=='completed')?date("M d,Y h:i:s A", strtotime($value['completed_date'])):date('M d,Y h:i:s A', strtotime($value['started_time']))?></td><?php
                                                 }
                                                 ?>
                                                 <?php
                                                 /*if(isset($status) && $status=="unfinished"){
                                                     */?><!--<td><?php /* echo ($value['started_time']!="")?date('Y-m-d', strtotime($value['started_time'])):""*/?></td>--><?php
                                                 /*                                          }*/
                                                 ?>
                                                 <td><?php
                                                     if(isset($value["subvenueVerificationStatus"]) && $value["subvenueVerificationStatus"]!= "" && isset($value["subvenu_verification_id"]) && $value["subvenu_verification_id"] > 0)
                                                     {
                                                        echo $value["subvenueVerificationStatus"];
                                                     }else{
                                                         echo $task_status;
                                                     }
                                                    ?></td>
                                                    
                                                     <td class="additional_notes"><?php echo (isset($value['additional_notes'])?$value['additional_notes']:"" )?></td>
                                                     
                                                 <td width="17%">

                                                     <?php

                                                     if($value['task_status']=='completed' && $value['list_id'] > 0 )
                                                     {
                                                        ?>
                                                         <a href="<?php echo base_url()?>admin/task/result_details/<?php echo $value['list_id']?>/<?php echo $value['id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success no-border" title="Details"><i class="fa fa-eye"></i></a>
                                                        <?php
                                                         
                                                     }

                                                     ?>



                                                     <a href="#" data-toggle="modal" data-target="#myModal" data-task-id="<?php echo $value['id']?>" data-list-id="<?php echo $value['list_id']?>"   class="btn btn-outline btn-primary task_result_btn no-border" title="Summary"><i class="fa fa-list-alt"></i></a>

                                                     <?php

                                                     if($value['task_status']=='completed')
                                                     {
                                                         ?>
                                                         <a href="<?php echo base_url()?>admin/task/printTaskSummary/<?php echo $value['id']?>"  class="btn btn-outline btn-success no-border" title="Print summary" target="_blank"><i class="fa fa-print"></i></a>
                                                         <?php
                                                     }

                                                     ?>


                                                     <?php if( $value['task_status']!='completed'){?>



                                                         <?php if($value['task_status']=='notstarted' && $value["waiting_for_audit"]==0)
                                                         {?>
                                                             <a href="<?php echo base_url() ?>admin/task/edit_task/<?php echo $value['id'] ?>"
                                                                class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>

                                                             <a href="#"  data-id="<?php echo $value['id']?>" data-type="task" class="btn btn-outline btn-danger delete_btn no-border" title="Remove">
                                                                 <i class="fa fa-times"></i> </a>

                                                         <?php } ?>

                                                         <?php if($value['task_status']=='on_way')
                                                         {?>
                                                             <a href="#" data-id="<?php echo $value['id'] ?>"  class="btn btn-outline btn-danger no-border cancel-on-way-btn" title="Ask Inspector to cancel task"><i class="fa fa-ban"></i></a>


                                                         <?php } ?>

                                                     <?php } ?>
                                                 </td>
                                             </tr>
                                             <?php
                                         }
                                     }

                                    ?>
                                  </tbody>
                              </table>
                          </div>

                              <div class="row">

                              <div class="col-sm-12">
                              <?php   if((isset($to_no)) && $to_no > 0){
                              ?>
                              <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo (isset($start_no))?$start_no:"";?> to <?php echo $to_no;?> of <?php echo (isset($total_no))?$total_no:"";?> records</div></div>
                          <?php } ?>
                              </div>
                              <div class="col-sm-12">
                                  <div class="dataTables_paginate paging_simple_numbers"
                                       id="dataTables-example_paginate">
                                      <?php
                                      //render pagination
                                      echo (isset($links))?$links:"";
                                      ?>
                                  </div>
                              </div>

                              <!-- /.table-responsive -->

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

         <!-- Modal -->
         <div class="modal " id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content summary-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title"><?php echo lang('label_t_details')?></h4>
                      </div>
                      <div class="modal-body task_detail_container">

                      </div>
                      <div class="modal-footer">
                          <button type="button" id="closeBtn" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
                          <input type='button' id='btnPrint' class="btn btn-primary pull-left" value='Print' onclick='printDiv();'>
                          <a href="#" target="_blank" class="email_receipt btn btn-primary pull-left hidden"><?php echo lang("view_receipt")?></a>


                        </div>
                  </div>
                  <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->

<div class="modal " id="incidentmediaModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Incident Media</h4>
            </div>
            <div class="modal-body incident_media_panel"  style="text-align: center; max-height: 500px; overflow: auto">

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

<div class="modal " id="driverProfileModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Driver's Profile</h4>
            </div>
            <div class="modal-body driver_profile_container">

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

<div class="modal " id="updateActionedComments" tabindex="-10000" role="dialog" aria-labelledby="myModalLabel"
     aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Action Comments</h4>
            </div>


            <div class="modal-body">
                <div class="row clearfix">
                    <div class="col-sm-12">

                        <div class='col-sm-offset-4 alert alert-danger  hidden action-details-response-msg'></div>

                    </div>



                    <form role="form" id="action-comments-form" name="action-comments-form" class="form-horizontal"
                          method="post">

                        <div class="form-group">

                            <div class="form-group">
                                <label class="col-sm-4 control-label"
                                       for="form_type"><?php echo lang('action_comments') ?></label>
                                <div class="col-sm-6">
                                   <textarea class="form-control" name="actionComments" id="actionComments">

                                   </textarea>
                                    <input type="hidden" id="actionTaskId" value="">
                                </div>
                            </div>

                           <div class="form-group">
                                <label class="col-sm-4 control-label" for="form_type"></label>
                                <div class="col-sm-2">

                                    <a href="#" class="btn btn-primary update-action-comments-btn"><span class="glyphicon glyphicon-refresh glyphicon-refresh-animate  hidden spin action-comment-spin"></span> <?php echo lang('update_comments')?></a>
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


<!-- Modal -->
<div class="modal " id="zoneModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content summary-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><?php echo lang('zone_modal_heading')?></h4>
            </div>
            <div class="modal-body zone-details-container">

            </div>
            <div class="modal-footer">
                <button type="button" id="closeBtn" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<input type="hidden" id="zoneAssignmentID" value="">
<input type="hidden" id="DstCategoryID" value="<?php echo (isset($DstCategoryID))?$DstCategoryID:""?>"/>

<input type="hidden" id="metLabel" value="<?php echo lang("label_met")?>">
<input type="hidden" id="unmetLabel" value="<?php echo lang("label_unmet")?>">
<input type="hidden" id="violationLabel" value="<?php echo lang("label_t_violation")?>">
<input type="hidden" id="passLabel" value="<?php echo lang("label_t_pass")?>">
<!-- /.modal -->


<script>


    $(document).ready(function () {

        /*$("#task_assignment").bind("change", function () {
            if($(this).val()=="area_task"){
                   $(".area-listing-box").removeClass("hidden");
            }else if($(this).val()=="zone_task"){
                   $(".zone-listing-box").removeClass("hidden");
            }else {
                $(".area-listing-box").addClass("hidden");
                $(".zone-listing-box").addClass("hidden");
                $("#area_id").val("");
            }
        });*/

        $(".update-action-comments-btn").bind("click", function () {

            updateActionComments();
        });


  $(".freelance_driver_detail_btn").bind("click", function () {
                var id = $(this).data("id");
                getDriverProfileByID(id);
            });
            
        $(".category-listing-select").bind("change", function () {

            var catID = $(this).val();
            var dstCategoryID = $("#DstCategoryID").val();

            if(catID!="" &&  dstCategoryID!="" &&  (parseInt(catID) == parseInt(dstCategoryID)))
            {
                var metLabel = $("#metLabel").val();
                var unmetLabel = $("#unmetLabel").val();

               /* $("#complete_result option[value='violation']").html(unmetLabel);
                $("#complete_result option[value='successfull']").html(metLabel);
*/
                $(".dst-details-container").removeClass("hidden");
            }else
            {
                var passLabel = $("#passLabel").val();
                var violationLabel = $("#violationLabel").val();

               /* $("#complete_result option[value='violation']").html(violationLabel);
                $("#complete_result option[value='successfull']").html(passLabel);
*/
                $(".dst-details-container").addClass("hidden");
                $("#classification").val("");
                $("#classificationCategoryID").val("");
            }

        });
        $(".submit-contact-details").bind("click", function () {

            saveProContactDetails();
        });

        $(".export_to_excel_btn").bind("click", function () {
            exportReportToExcel();
        });

        $('.cancel-on-way-btn').bind('click', function () {
            askToCancelOnWay($(this));
        });

        $(window).bind("pageshow", function() {
           //$(".clear_filters").trigger("click");
        });


        $('#email_form').formValidation({
            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                subject: {
                    validators: {
                        notEmpty: {
                            message: 'Subject is required'
                        }
                    }
                },
                body: {
                    validators: {
                        notEmpty: {
                            message: 'Message is required'
                        }
                    }
                },to: {
                    validators: {
                        notEmpty: {
                            message: 'To email is required'
                        }


                    }
                }




            }
        }).on('success.form.fv', function (e) {
            e.preventDefault();
            sendIncidentReportEmail();
        });


        $('body').on('click','ul.pagination>li>a',function(e){
            e.preventDefault();  // prevent default behaviour for anchor tag
            var Pagination_url = $(this).attr('href'); // getting href of <a> tag

            if(!$(this).parent().hasClass("active"))
            {
                var type = $('#type').val();
                var syn_with_vms = $('#syn_with_vms').val();
                var formdata = $('#task_filters').serialize();

                waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

                $.ajax({
                    url:Pagination_url,
                    type:'POST',
                    data:{"formdata":formdata, 'type':type, "syn_with_vms":syn_with_vms, csrf_dtcm_token:csrf_token},
                    success:function(data){

                        $('#task_container').html(data);

                        $('.record_tbl').DataTable({
                            responsive: true,
                            paging: false,
                            info:false
                        });

                        $('.specific_category').bind('click', function () {
                            filterTasks();
                        })

                        $('.cancel-on-way-btn').bind('click', function () {
                           askToCancelOnWay($(this));
                        })

                        $('.task_result_btn').bind('click', function(){
                            var task_id = $(this).data('task-id');
                            var list_id = $(this).data('list-id');
                            getTaskResultDetails(task_id, list_id);


                        })

                        $('.delete_btn').bind('click', function(){
                            var id = $(this).data('id');
                            console.log(id);
                            var type = $(this).data('type');
                            var obj = $(this).parent().parent();
                            delete_obj(id, type, obj);
                        });

                        $(".freelance_driver_detail_btn").bind("click", function () {
                            var id = $(this).data("id");
                            getDriverProfileByID(id);
                        });





                        avoid_hash();

                        $(".zone-task-listing-btn").bind("click", function () {
                            var zoneAssignmentID = $(this).data("id");
                            $("#zoneAssignmentID").val(zoneAssignmentID);
                            filterTasks(zoneAssignmentID);
                            //$("#zone_id").val(zoneID).trigger("change")

                        });

                        $(".zone-summary-btn").bind("click", function () {
                            var ZoneAssignmentID = $(this).data("id");
                            getZoneAssignmentSummary(ZoneAssignmentID);

                        });


                        // $('table').addClass('table');

                        waitingDialog.hide();
                    }
                });

            }
            });

       $('.select2').select2();



        $('.ajax-company-filter').select2({
            placeholder: "Select Company",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/company/searchCompanyByName/",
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
                    if(data.response=="success"){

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

        $('.ajax-subvenue-filter').select2({
            placeholder: "Select Sub Venue",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/subvenues/searchSubVenueByName/",
                dataType: 'json',
                quietMillis: 100,
                data: function (term) {
                    return {
                        subvenueName: term,
                        csrf_dtcm_token:csrf_token
                    };
                },
                results: function (data) {
                    var results = [];

                    if(data.response=="success"){

                        $.each(data.data, function(index, item){
                            results.push({
                                id: item.id,
                                text: item.subVenue
                            });
                        });
                    }

                    return {
                        results: results
                    };
                }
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

        $('.task_range_date').datetimepicker({ format: 'YYYY-MM-DD HH:mm'});
        $('.task_range_date').bind('blur change', function () {

            var start_date = $('#start_date').val();
            var end_date = $('#end_date').val();


            if($.trim(start_date)!="" && $.trim(end_date)!="")
            {
               filterTasks();
            }
        })
    })



    function getTaskResultDetails(task_id, list_id)
    {
        $('.task_detail_container').html("");
        $.ajax({
            url: base_url + "admin/task/getTaskResultDetails/",
            type: "POST",
            data: {"task_id":task_id, 'list_id':list_id, csrf_dtcm_token:csrf_token},
            success: function (data) {
               $('.task_detail_container').html(data);

               if( $("#haveViolation").val()=="yes" || $("#isDSTList").val()=="yes") {
                    $(".email_receipt").removeClass("hidden");
                    $(".email_receipt").prop("href", "<?php echo base_url()?>uploads/"+task_id+".html");
                    $(".email_receipt").unbind("click");
                    $(".send-email-btn").unbind();

                    $(".send-email-btn").bind("click", function(){

                    resendEmail($(this).data("id"));
                    })

                }else {
                     $(".email_receipt").addClass("hidden");
                }

             /*  $(".email_receipt").bind("click", function () {
                   var url = $(this).attr("href");

                   window.location.href=url;
               })*/
                $('.view-media-btn').bind("click", function () {
                    var id = $(this).data("id");
                    getIncidentMedia(id);
                });
                $(".edit_contact_details").bind("click", function () {
                    showContactEditModel();

                });

                $(".edit-is-actioned-comments").bind("click", function () {
                    var id = $(this).data("id");
                    var comments = $("#action-comments-box").html();

                    showActionedComments(id, comments);



                });

                $('#is-actioned-chk').change(function() {
                    var ActionedTaskId = $(this).data("id");
                    var ActionedStatus = 0;
                    if($(this).is(":checked")){
                        ActionedStatus = 1
                    }

                    updateTaskActionedStatus(ActionedTaskId,ActionedStatus );


                })

                avoid_hash();

                $('#is-actioned-chk').bootstrapToggle()

            },
            error: function () {
            }
        });
    }


    function exportReportToExcel() {

        $("#task_filters").submit();
        /*
        var type = $('#type').val();
        var syn_with_vms = $('#syn_with_vms').val();
        var formdata = $("#task_filters").serialize()+"&csrf_dtcm_token="+csrf_token+"&type="+type+"&syn_with_vms="+syn_with_vms+"&zoneAssignmentID="+$("#zoneAssignmentID").val();
        window.open(
            '<?php echo base_url()?>admin/export_report/exportTaskResultSummary?'+formdata,
            '_blank' // <- This is what makes it open in a new window.
        );*/
    }


    function printDiv()
    {
        var divToPrint=document.getElementById('myModal');
        var newWin=window.open('','Print-Window');
        newWin.document.open();
       // var modelContent = divToPrint.innerHTML;
        var modelContent = $(divToPrint).clone();
        modelContent.find("button").remove();
        modelContent.find(".btn").remove();
        modelContent.find("table").css('border-collapse', 'collapse');
        modelContent.find("table").css('padding', '6px');
        modelContent.find("table").css('width', '100%');
        modelContent.find("table").css('margin-bottom', '20px');
        modelContent.find("tbody").css('box-sizing', 'border-box');
        modelContent.find("td").css("padding", "6px");
        modelContent.find("th").css("padding", "6px");
        modelContent.find("td").css("border", "1px solid #ddd");
        modelContent.find("th").css("border", "1px solid #ddd");
        modelContent.find("table").find("tr").css('padding', '5px');
        modelContent.find("a").css("text-decoration", "none");
        modelContent.find("a").css("color", "#333");
        newWin.document.write('<html><body onload="window.print()">'+modelContent.html()+'</body></html>');
        newWin.document.close();
        setTimeout(function(){newWin.close();},10);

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

                avoid_hash();

            },
            error: function () {
            }
        });

    }

    function resendEmail(taskID) {


        var extraEmail = $("#extra_resent_email").val();

        if(extraEmail!=""){
            var emails = extraEmail.split(',');
            var email_flag = true;
            for (i = 0; i < emails.length; i++) {
                if(!validateEmail(emails[i].trim())) {
                    email_flag= false;
                }
            }
            if (!email_flag) {
                var box = bootbox.alert("Please enter valid email address.");
                setTimeout(function() {
                    box.modal('hide');
                }, 3000);
                return false;
            }
        }


        waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

        $.ajax({
            url: base_url + "admin/send_emails_controller/sendViolationEmailToEstablishment/",
            type: "POST",
            data: {"taskID":taskID, "extraEmail":extraEmail,"csrf_dtcm_token":csrf_token},
            success: function (data) {

                waitingDialog.hide();
                $("#extra_resent_email").val("");

                if(data.response=="success"){

                    var box = bootbox.alert("Email resent successfully");

                    $(".email-sent-flag").removeClass("danger");
                    $(".email-sent-flag").addClass("success");

                }else {
                    var box = bootbox.alert("Pro email not not");
                    $(".email-sent-flag").removeClass("success");
                    $(".email-sent-flag").addClass("danger");
                }
                setTimeout(function() {
                    // be careful not to call box.hide() here, which will invoke jQuery's hide method
                    box.modal('hide');
                }, 3000);

            },
            error: function () {
            }
        });


    }

    function showActionedComments(id, comments){

        $("#updateActionedComments").modal("show");
        $("#actionComments").val(comments);
        $("#actionTaskId").val(id);
    }

    function updateTaskActionedStatus(ActionedTaskId,ActionedStatus ) {
        $.ajax({
            url: base_url + "admin/task/updateTaskActionedStatus",
            type: "POST",
            data: {"taskID":ActionedTaskId, "ActionedStatus":ActionedStatus , "csrf_dtcm_token":csrf_token},
            success: function (data) {


                var box="";
                if(data.response=="success"){

                    box= bootbox.alert("Actioned status updated successfully.");

                }else {
                    box = bootbox.alert("There is something wrong! Please try again");
                }

                setTimeout(function() {
                    box.modal('hide');
                }, 3000);

            },
            error: function () {
            }
        });
    }

    function updateActionComments() {
        var actionComments = $("#actionComments").val();
        var actionTaskId = $("#actionTaskId").val();

        if(actionComments!="" && actionTaskId!="")
        {

            $(".action-comment-spin").removeClass("hidden");
            $.ajax({
                url: base_url + "admin/task/updateTaskActionedComments",
                type: "POST",
                data: {"taskID":actionTaskId, "actionComments":actionComments , "csrf_dtcm_token":csrf_token},
                success: function (data) {


                    var box="";
                    if(data.response=="success"){

                        box= bootbox.alert("Action comments added successfully.");

                    }else {
                        box = bootbox.alert("There is something wrong! Please try again");
                    }

                    setTimeout(function() {
                        box.modal('hide');
                    }, 3000);

                    $(".action-comment-spin").addClass("hidden");
                    $("#action-comments-box").html(actionComments);
                    $("#actionComments").val("");

                },
                error: function () {
                }
            });
        }


    }

</script>

