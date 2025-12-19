<div id="wrapper">

      <!-- Navigation -->
    <?php echo (isset($left_navigation))?$left_navigation:"";?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_configuration')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">


                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_checklist')?></th>
                                          <th><?php echo lang('label_location')?></th>
                                          <th><?php echo lang('label_contact_details')?></th>
                                          <th><?php echo lang('label_task_starting_loc')?></th>
                                          <th><?php echo lang('label_task_edit_contact')?></th>
                                          <th><?php echo lang('label_task_edit_email')?></th>
                                          <th><?php echo lang('label_task_push_violation')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     if(isset($data) && is_array($data) && count($data) > 0)
                                     {
                                         foreach($data as $value)
                                         {

                                             $location_flag  = "";
                                             $contact_flag  = "";
                                             $task_starting_location_flag  = "";
                                             $contact_edit_flag  = "";
                                             $email_edit_flag= "";
                                             $push_violation_flag= "";

                                             if($value["automatic_location_flag"] ==1)
                                                 $location_flag = "checked";

                                             if($value["contact_detail_flag"] ==1)
                                                 $contact_flag = "checked";

                                             if($value["task_starting_loc_flag"] ==1)
                                                 $task_starting_location_flag = "checked";

                                             if($value["contact_edit_flag"] ==1)
                                                 $contact_edit_flag = "checked";

                                             if( isset($value["send_email_flag"]) && $value["send_email_flag"] ==1)
                                                 $email_edit_flag = "checked";

                                             if( isset($value["push_violation"]) && $value["push_violation"] ==1)
                                                 $push_violation_flag = "checked";


                                             ?>
                                             <tr class="odd gradeX">
                                                 <td><?php echo $value['list_title']?></td>
                                                 <td><input type="checkbox"  class="config_btn"   id="location_flag_<?php echo $value["id"]?>"  data-checklist-id="<?php echo $value["id"]?>" data-config-id="<?php echo $value["config_id"]?>"  data-type="location" data-toggle="toggle" <?php echo $location_flag?> data-size="mini"></td>
                                                 <td><input type="checkbox" class="config_btn"    id="contact_flag_<?php echo $value["id"]?>" data-checklist-id="<?php echo $value["id"]?>" data-config-id="<?php echo $value["config_id"]?>" data-type="contact" data-toggle="toggle"  <?php echo $contact_flag?> data-size="mini"></td>
                                                 <td><input type="checkbox" class="config_btn"    id="location_flag_<?php echo $value["id"]?>" data-checklist-id="<?php echo $value["id"]?>" data-config-id="<?php echo $value["config_id"]?>" data-type="task_start" data-toggle="toggle"  <?php echo $task_starting_location_flag?> data-size="mini"></td>
                                                 <td><input type="checkbox" class="config_btn"    id="contact_edit_<?php echo $value["id"]?>" data-checklist-id="<?php echo $value["id"]?>" data-config-id="<?php echo $value["config_id"]?>" data-type="edit_contact" data-toggle="toggle"  <?php echo $contact_edit_flag?> data-size="mini"></td>

                                                 <td><input type="checkbox" class="config_btn"    id="contact_edit_<?php echo $value["id"]?>" data-checklist-id="<?php echo $value["id"]?>" data-config-id="<?php echo $value["config_id"]?>" data-type="edit_email" data-toggle="toggle"  <?php echo $email_edit_flag?> data-size="mini"></td>
                                                 <td><input type="checkbox" class="config_btn"    id="contact_edit_<?php echo $value["id"]?>" data-checklist-id="<?php echo $value["id"]?>" data-config-id="<?php echo $value["config_id"]?>" data-type="edit_push_violation" data-toggle="toggle"  <?php echo $push_violation_flag?> data-size="mini"></td>

                                                 </td>
                                             </tr>
                                             <?php
                                         }
                                     }

                                    ?>
                                  </tbody>
                              </table>
                          </div>


                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                    <?php echo lang("task_followup_setting")?>

                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_checklist')?></th>
                                          <th><?php echo lang('task_followup')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     if(isset($followup_data) && is_array($followup_data) && count($followup_data) > 0)
                                     {
                                         foreach($followup_data as $value)
                                         {

                                             ?>
                                             <tr class="odd gradeX">
                                                 <td><?php echo (isset($value['list_title']))?$value['list_title']:""?></td>
                                                 <td>
                                                     <select class="form-control followup-days-select"  data-id="<?php echo (isset($value["id"]))?$value["id"]:""?>">
                                                     <option value=""><?php echo lang("select_followup_days")?></option>
                                                         <?php
                                                         for($a = 0; $a<= 500; $a+=5)
                                                         {
                                                             $followupDays = ($a==0)?1:$a;
                                                             ?>
                                                             <option value="<?php echo $a?>" <?php echo (isset($value["followup_days"]) && $value["followup_days"]==$a)?"selected":""?>><?php echo ($followupDays < 10 )?"0".$followupDays:$followupDays;?></option>
                                                             <?php
                                                         }
                                                         ?>
                                                     </select>

                                                     </select> </td>

                                                 </td>
                                             </tr>
                                             <?php
                                         }
                                     }

                                    ?>
                                  </tbody>
                              </table>
                          </div>


                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading"><?php echo lang("task_radius_setting")?></div>
                      <br clear="all">

                      <div class="row clearfix">
                          <div class="col-md-12 column">

                              <div class="col-sm-6 col-md-push-3">
                                  <div class='alert  hidden response-msg'></div>
                              </div>
                              <br clear="all">
                              <form role="form" id="task_radius_form" class=" form-horizontal fv-form fv-form-bootstrap" method="post" action="#">

                                  <div class="form-group form_listing">

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"><?php echo lang("task_radius_in_metters")?></label>
                                          <div class="col-sm-4 has-feedback">
                                              <input type="text" autocomplete="off" class="form-control" name="task_radius" id="task_radius" value="<?php echo (isset($radius["setting_value"]))?$radius["setting_value"]:""?>">

                                          </div>
                                      </div>

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"></label>
                                          <div class="col-sm-2">
                                              <input type="hidden" name="task_radius_id" id="task_radius_id" value="<?php echo (isset( $radius["id"]))? $radius["id"]:"";?>">
                                              <a href="#" class="btn btn-primary" id="save_radius"><?php echo lang("label_update")?></a>


                                          </div>
                                      </div>

                                  </div>
                              </form>
                          </div>
                      </div>
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading"><?php echo lang("license_expiry_reminder")?></div>
                      <br clear="all">

                      <div class="row clearfix">
                          <div class="col-md-12 column">

                              <div class="col-sm-6 col-md-push-3">
                                  <div class='alert  hidden expiry-response-msg'></div>
                              </div>
                              <br clear="all">
                              <form role="form" id="expiry_farm" class=" form-horizontal fv-form fv-form-bootstrap" method="post" action="#">

                                  <div class="form-group form_listing">

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"><?php echo lang("no_of_days")?></label>
                                          <div class="col-sm-4 has-feedback">
                                              <input type="number" min="1" autocomplete="off" class="form-control" name="no_of_days" id="no_of_days" value="<?php echo (isset($expiry_reminder_days["setting_value"]))?$expiry_reminder_days["setting_value"]:""?>">

                                          </div>
                                      </div>

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"></label>
                                          <div class="col-sm-2">
                                              <input type="hidden" name="no_of_days_id" id="no_of_days_id" value="<?php echo (isset( $expiry_reminder_days["id"]))? $expiry_reminder_days["id"]:"";?>">
                                              <a href="#" class="btn btn-primary" id="save_no_of_days"><?php echo lang("label_update")?></a>


                                          </div>
                                      </div>

                                  </div>
                              </form>
                          </div>
                      </div>
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading"><?php echo lang("license_expiry_receiver_email")?></div>
                      <br clear="all">

                      <div class="row clearfix">
                          <div class="col-md-12 column">

                              <div class="col-sm-6 col-md-push-3">
                                  <div class='alert  hidden email-response-msg'></div>
                              </div>
                              <br clear="all">
                              <form role="form" id="email_farm" class=" form-horizontal fv-form fv-form-bootstrap" method="post" action="#">

                                  <div class="form-group form_listing">

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"><?php echo lang("email")?></label>
                                          <div class="col-sm-4 has-feedback">
                                              <input type="email"  autocomplete="off" class="form-control" name="receiver_email" id="receiver_email" value="<?php echo (isset($license_expiry_email["setting_value"]))?$license_expiry_email["setting_value"]:""?>">

                                          </div>
                                      </div>

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"></label>
                                          <div class="col-sm-2">
                                              <input type="hidden" name="email_setting_id" id="email_setting_id" value="<?php echo (isset( $license_expiry_email["id"]))? $license_expiry_email["id"]:"";?>">
                                              <a href="#" class="btn btn-primary" id="save_email_setting"><?php echo lang("label_update")?></a>


                                          </div>
                                      </div>

                                  </div>
                              </form>
                          </div>
                      </div>
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>


          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading"><?php echo lang("label_external_pool")?></div>
                      <br clear="all">

                      <div class="row clearfix">
                          <div class="col-md-12 column">

                              <div class="col-sm-6 col-md-push-3">
                                  <div class='alert  hidden pool-response-msg'></div>
                              </div>
                              <br clear="all">
                              <form role="form" id="pool_farm" class=" form-horizontal fv-form fv-form-bootstrap" method="post" action="#">

                                  <div class="form-group form_listing">

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"><?php echo lang("label_notification_time")?></label>
                                          <div class="col-sm-4 has-feedback">
                                              <input type="email"  autocomplete="off" class="form-control" name="notification_time" id="notification_time" value="<?php echo (isset($external_pool["setting_value"]))?$external_pool["setting_value"]:"+3 hours"?>">

                                          </div>
                                      </div>

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"></label>
                                          <div class="col-sm-2">
                                              <input type="hidden" name="email_setting_id" id="pool_setting_id" value="<?php echo (isset( $external_pool["id"]))? $external_pool["id"]:"";?>">
                                              <a href="#" class="btn btn-primary" id="save_pool_setting"><?php echo lang("label_update")?></a>


                                          </div>
                                      </div>

                                  </div>
                              </form>
                          </div>
                      </div>
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>
          
          
          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading"><?php echo lang("label_notification_task")?></div>
                      <br clear="all">

                      <div class="row clearfix">
                          <div class="col-md-12 column">

                              <div class="col-sm-6 col-md-push-3">
                                  <div class='alert  hidden pool-notification-response-msg'></div>
                              </div>
                              <br clear="all">
                              <form role="form" id="pool_farm" class=" form-horizontal fv-form fv-form-bootstrap" method="post" action="#">

                                  <div class="form-group form_listing">

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"><?php echo lang("label_notification_time")?></label>
                                          <div class="col-sm-4 has-feedback">
                                              <input type="email"  autocomplete="off" class="form-control" name="external_pool_notification" id="external_pool_notification" value="<?php echo (isset($external_pool_notification["setting_value"]))?$external_pool_notification["setting_value"]:"+5 hours"?>">

                                          </div>
                                      </div>

                                      <div class="form-group">
                                          <label class="col-sm-4 control-label" for="form_type"></label>
                                          <div class="col-sm-2">
                                              <input type="hidden" name="external_pool_notification_id" id="external_pool_notification_id" value="<?php echo (isset( $external_pool_notification["id"]))? $external_pool_notification["id"]:"";?>">
                                              <a href="#" class="btn btn-primary" id="save_pool_notification_setting"><?php echo lang("label_update")?></a>


                                          </div>
                                      </div>

                                  </div>
                              </form>
                          </div>
                      </div>
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>
          


      <!-- /#page-wrapper -->

  </div>
<script>


    $(document).ready(function () {


        $(".followup-days-select").bind("change", function () {
            var id = $(this).data("id");
            var selectedValue = $(this).val();
            updateCheckListFollowupDays(id,selectedValue);
        });

        $("#save_radius").bind("click", function () {

            if($("#task_radius").val()!="" )
            {
                updateTaskRadius();
            }

        });

        $("#save_no_of_days").bind("click", function () {

            if($("#no_of_days").val()!="" )
            {
                updateExpiryDaysSetting();
            }
        })

        $("#save_email_setting").bind("click", function () {

            if($("#receiver_email").val()!="" )
            {
                updateExpiryReceiverEmailSetting();
            }
        });
        
        $("#save_pool_setting").bind("click", function () {

            if($("#notification_time").val()!="" )
            {
                updateExternalPoolSetting();
            }
        });
        
        $("#save_pool_notification_setting").bind("click", function () {

            if($("#external_pool_notification").val()!="" )
            {
                updateExternalPoolNotificationSetting();
            }
        });
        
        
    });
    $(function() {
        $('.config_btn').change(function() {
            var config_id = $(this).data("config-id");
            var checklist_id = $(this).data("checklist-id");
            var type = $(this).data("type");
            var status = 0;
            if($(this).is(":checked")){
               status = 1
           }

           updateCheckListConfiguration(config_id, type, status, checklist_id);


        })
    })

</script>


