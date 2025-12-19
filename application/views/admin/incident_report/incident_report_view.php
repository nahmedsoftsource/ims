
<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('incident_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <form id="incident_form"  action="<?php echo base_url()?>admin/export_report/exportIncidentReport" method="post" target="_blank">
                              <div class="col-lg-2">
                                  <select name="inspector_id"  class=" select2 incident_filter">
                                      <option value=""><?php echo lang('label_t_all_ins')?></option>
                                      <?php
                                      foreach ($inspectors as $inspector) {
                                          ?>
                                          <option value="<?php echo $inspector['id']?>"><?php echo $inspector['first_name']?></option>
                                      <?php } ?>
                                  </select>

                                   </div>

                              <div class="col-lg-3">
                                  <input class="ajax-company-filter incident_filter" name="company_id"  placeholder="<?php echo lang('label_t_company')?>">

                              </div>

                              <div class="col-lg-2">
                                  <select name="urgency"  class="select2 incident_filter">

                                      <option value=""><?php echo lang("label_urgency")?></option>
                                      <option value="3" <?php if($urgency==3){ echo "selected"; }?>><?php echo lang("label_urgency_high")?></option>
                                       <option value="2" <?php if($urgency==2){ echo "selected"; }?>><?php echo lang("label_urgency_medium")?></option>
                                      <option value="1" <?php if($urgency==1){ echo "selected"; }?>><?php echo lang("label_urgency_low")?></option>

                                  </select>

                                  </div>

                              <div class="col-lg-2">
                                  <select name="is_actioned"  class="select2 incident_filter">

                                      <option value=""><?php echo lang("label_all_incident")?></option>
                                      <option value="pending"><?php echo lang("label_pending_incident")?></option>
                                      <option value="completed"><?php echo lang("label_actioned_incident")?></option>
                                  </select>

                                  </div>

                              <div class="col-lg-2">
                                  <select name="category"  class="select2 incident_filter incident_type_switch">

                                      <option value=""><?php echo lang("label_ext_type")?></option>
                                      <option value="1"><?php echo lang("label_ext_dtcm")?></option>
                                      <option value="2"><?php echo lang("label_ext_external")?></option>

                                  </select>

                                  </div>

                              <div class="col-lg-1">
                                  <a href="#"   class="btn btn-primary btn-success incident_email_btn no-border hidden "  title="Send Email" ><i class="fa fa-envelope"></i></a>
                              </div>
                              <br clear="all"/>
                              <br clear="all"/>
                              <div class="col-lg-3 pull-right">
                                <a href="#"  class="btn btn-primary btn-success clear_incident_filters hidden " title="Clear Filter"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>
                                <a href="#" class="btn btn-success btn-outline export_to_excel_btn pull-right" style="margin-right: 15px"><i class="fa fa-file-excel-o" aria-hidden="true"></i> <?php echo lang("label_export_to_excel")?></a>

                              </div>
                          </form>
                          <br clear="all">


                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" id="listing_container">
                          <div class="dataTable_wrapper company_listing" id="incident_listing">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('incident_company')?></th>
                                          <th><?php echo lang('incident_inspector')?></th>
                                          <th><?php echo lang('incident_source')?></th>
                                          <th><?php echo lang('incident_datetime')?></th>

                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $k=>$value)
                                     {
                                         $class = "success";
                                         if($value["urgency"]==2){
                                             $class = "warning";
                                         }else if($value["urgency"]==3){
                                             $class = "danger";
                                         }


                                     ?>
                                      <tr class="<?php echo $class;?> gradeX">
                                          <td>
                                               <?php if($value["is_edited"]==1){
                                                   ?><img src="<?php echo base_url()?>images/edit.png"> <?php
                                               }
                                               ?>

                                             <a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value["establishmentID"]?>"> <?php echo $value['company_name']?></a>

                                              </td>
                                          <td><a href="#"  data-id="<?php echo $value["inspectorID"]?>" class="get_inspector_detail_btn"> <?php echo $value['first_name']?></a></td>
                                          <td><?php echo $value["source"]?></td>
                                          <td><?php echo date('Y-m-d h:i a', strtotime($value['entry_datetime']))?></td>

                                         <td>
                                             <a href="#" class="btn btn-outline  btn-primary no-border view-notes-btn" title="View Notes" data-id="<?php echo $value["id"]?>" ><i class="fa fa-file-text"></i> </a>
                                           <?php

                                           if($value["media"] >0){
                                           ?> <a href="#" class="btn btn-outline  btn-primary no-border view-media-btn" title="View media" data-id="<?php echo $value["id"]?>"><i class="fa fa-file-image-o"></i> </a>
                                               <?php
                                           }
                                           ?>

                                             <?php
                                             if($value["task_status"]!="completed"){
                                             ?>

                                             <a href="#" class="btn btn-outline btn-info no-border incident_ask_more_info" title="Edit/Ask for more info" data-id="<?php echo $value["id"]?>"><i class="fa fa-edit"></i></a>
                                             <?php } ?>
                                           <!--  <?php /*if($value["status"]=="pending" && $value["category"]==1){*/?>
                                             <a href="#"   class="btn btn-outline btn-success incident_detail_btn no-border" data-id="<?php /*echo $value["establishmentID"]*/?>" data-inspector-name="<?php /*echo $value["first_name"]*/?>" title="Details" data-company-name="<?php /*echo $value["establishmentName"]*/?>"  data-inspector-id="<?php /*echo $value["inspectorID"]*/?>" data-incident-id="<?php /*echo $value["id"]*/?>"><i class="fa fa-eye"></i></a>
                                            --><?php /*} */?>



                                             <?php if( $value["category"]==2){?>
                                            <input type="checkbox" class="incident_chk_bx" name="selected_incidents[]" value="<?php echo $value["id"]?>">
                                             <?php } ?>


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



    <div class="modal " id="incidentInspectorModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo lang("label_ins_detail")?></h4>
                </div>
                <div class="modal-body" >
                    <table class="table table-striped table-bordered table-hover ">
                        <tbody>

                        <tr class="even gradeX">
                            <th><?php echo lang('label_ins_name')?></th>
                            <td id="ins_dis_name"></td>
                        </tr>

                        <tr class="even gradeX">
                            <th><?php echo lang('label_ins_emp_id')?></th>
                            <td id="ins_emp_id"></td>
                        </tr>
                        <tr class="even gradeX">
                            <th><?php echo lang('label_ins_email')?></th>
                            <td id="ins_email"></td>
                        </tr>
                        <tr class="even gradeX">
                            <th><?php echo lang('label_ins_contact')?></th>
                            <td id="ins_no"></td>
                        </tr>

                        <tr class="even gradeX">
                            <th><?php echo lang('label_ins_hos')?></th>
                            <td  id="ins_hos"></td>
                        </tr>
                        <tr class="even gradeX">
                            <th><?php echo lang('label_ins_hos_cont')?></th>
                            <td id="ins_hos_con"></td>
                        </tr>
                        <tr class="even gradeX">
                            <th><?php echo lang('label_ins_hos_email')?></th>
                            <td id="ins_hos_email"></td>
                        </tr>
                        <tr class="even gradeX">
                            <th><?php echo lang('label_ins_job')?></th>
                            <td id="ins_job"></td>
                        </tr>



                        </tbody>
                    </table>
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


    <div class="modal " id="incidentNoteModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Incident Notes</h4>
                </div>
                <div class="modal-body incident_note_panel" >
                <p></p>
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

     <div class="modal " id="incidentNoteMediaModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo lang("label_incident_Details")?></h4>
                </div>
                <div class="modal-body incident_note_media_panel" >
                    <div class="row clearfix">



                        <form role="form" id="incident_more_info_form" name="incident_more_info_form" class="form-horizontal"
                              method="post">

                            <div class="form-group">

                                <div class="form-group">
                                    <label class="col-sm-3 control-label"
                                           for="form_type"><?php echo lang("label_incident_notes")?></label>
                                    <div class="col-sm-7">
                                        <textarea name="incident_notes" id="incident_notes" class="form-control" rows="6"></textarea>

                                        <input type="hidden" name="incident_id" id="incident_id" value="" >
                                        <input type="hidden" name="old_image_id" id="old_image_id" value="" >
                                        <input type="hidden" name="old_audio_id" id="old_audio_id" value="" >

                                    </div>


                                </div>


                                <div class="incident_media_content">
                                </div>

                                <div class="comments_box hidden">
                                    <div class="form-group ">
                                        <label class="col-sm-3 control-label"
                                               for="form_type"><?php echo lang("label_aincident_comments")?></label>
                                        <div class="col-sm-7">
                                            <textarea name="incident_comments" id="incident_comments" class="form-control" rows="6"></textarea>
                                        </div>


                                    </div>

                                    <div class="form-group ">
                                        <div class="col-sm-4 col-lg-offset-3">
                                            <a href="#" class="btn btn-info more_info_with_comment_btn"><?php echo lang("label_aincident_ask_more_info")?></a>
                                            <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin incident-loader"></span>
                                        </div>


                                    </div>

                                </div>



                                <div class="form-group ask_more_info_box">
                                    <label class="col-sm-3 control-label" for="form_type"></label>
                                    <div class="col-sm-3">
                                        <a href="#" class="btn btn-primary update_incident_btn"><?php echo lang("label_update")?></a>
                                        <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin incident-update-loader"></span>
                                    </div>
                                    <div class="col-sm-4">
                                        <a href="#" class="btn btn-info more_info_btn"><?php echo lang("label_aincident_ask_more_info")?></a>
                                        <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin incident-loader"></span>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>

                    <div class="col-sm-12">
                        <div class='alert alert-success hidden incident-msg'></div>


                    </div>
                    <br clear="all">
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


    <div class="modal " id="taskAssignmentModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo lang("label_assign_task")?></h4>
                </div>


                <div class="modal-body">
                    <div class="row clearfix">
                        <div class="col-sm-12">

                            <div class='alert   task-msg hidden'></div>

                            <div class='alert alert-danger hidden task-error-msg'></div>
                            <div class='alert alert-danger  hidden date_availabity_msg'></div>

                            <!-- <div class="alert alert-danger alert-dismissable">
                                 <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                 Lorem ipsum dolor sit amet, consectetur adipisicing elit. <a href="#" class="alert-link">Alert Link</a>.
                             </div>-->

                        </div>


                        <form role="form" id="task_assign_form" name="task_assign_form" class="form-horizontal"
                              method="post">

                            <div class="form-group">
                                    <div class="form-group single-ins">
                                        <label class="col-sm-4 control-label" for="form_type"> <?php echo lang('label_t_category')?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                        <div class="col-sm-6">
                                            <select name="categoryID" id="categoryID" class="form-control">
                                                 <?php
                                                foreach($categories as $category)
                                                {
                                                    ?>
                                                    <option value="<?php echo $category['id']?>"><?php echo $category['type_name']?> </option>
                                                    <?php
                                                }
                                                ?>

                                            </select>
                                        </div>
                                    </div>

                                <div class="form-group">
                                    <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_inci_report')?></label>
                                    <div class="col-sm-6 custom_establishment_map">
                                        <ul class="list-unstyled incident_inspector"></ul>
                                    </div>
                                </div>


                                <div class="form-group single-ins">
                                        <label class="col-sm-4 control-label" for="form_type"> <?php echo lang('label_t_ins_name')?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                        <div class="col-sm-6">
                                            <select name="inspector_id" id="inspector_id" class="form-control">


                                                <?php
                                                foreach($inspectors as $inspector)
                                                {
                                                    ?>
                                                    <option value="<?php echo $inspector['id']?>"><?php echo $inspector['first_name']?> </option>
                                                    <?php
                                                }
                                                ?>

                                            </select>
                                        </div>


                                    </div>



                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_company')?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                        <div class="col-sm-6 custom_establishment_map">
                                            <ul class="list-unstyled selected_establishment"></ul>
                                        </div>
                                    </div>





                                <!--<div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php /*echo lang('label_t_category') */?></label>
                                    <div class="col-sm-6">
                                        <select id="inspection_type_id" name="inspection_type_id" class="form-control ">

                                            <?php
                                /*                                            foreach ($inspection_types as $inspection_type) {
                                                                                */?>
                                                <option
                                                    value="<?php /*echo $inspection_type['id'] */?>" <?php /*if($inspection_type["id"]==5){ echo "selected"; }*/?>><?php /*echo $inspection_type['ins_type_name'] */?> </option>
                                                <?php
                                /*                                            }
                                                                            */?>

                                        </select>
                                    </div>
                                </div>-->
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_t_s_date') ?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                    <div class="col-sm-6">
                                        <div class='input-group date' id='datetimepicker6'>
                                            <input type='text' class="form-control task_date_range" id="start_date_time"
                                                   name="start_date_time" value="<?php echo date('Y-m-d h A', time())?>"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                        </div>

                                        <!--<input type="text" name="start_date_time" id="start_date_time" value="" class="form-control date_time_txt">-->
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_t_due_date') ?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                    <div class="col-sm-6">
                                        <div class='input-group date' id='datetimepicker7'>
                                            <input type='text' class="form-control task_date_range" id="due_date" name="due_date"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                        </div>
                                        <!--<input type="text" name="due_date" id="due_date" value="" class="form-control date_time_txt">-->
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_t_notes') ?></label>
                                    <div class="col-sm-6">
                                        <textarea name="task_notes" id="task_notes" class="form-control"></textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_t_priority') ?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                    <div class="col-sm-6">

                                        <select name="priority" id="priority" class="form-control">

                                            <option value="1"><?php echo lang('label_t_low') ?></option>
                                            <option value="2"><?php echo lang('label_t_medium') ?></option>
                                            <option value="3"><?php echo lang('label_t_high') ?></option>

                                        </select>


                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-4 control-label" for="form_type"></label>
                                    <div class="col-sm-2">
                                        <input type="hidden" name="establishment_id" id="establishment_id" value="">
                                        <input type="hidden" name="inspection_type_id" id="inspection_type_id" value="<?php echo $inspection_types["id"]?>">
                                        <a href="#" class="btn btn-primary assign-task-by-map-incident"><span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin"></span> <?php echo lang('label_assign_task')?></a>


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


    <div class="modal " id="incidentEmailModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
         aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo lang("label_email")?></h4>
                </div>


                <div class="modal-body">
                    <div class="row clearfix">
                        <div class="col-sm-6  col-sm-offset-4 alert alert-danger">
                            This component is not completed yet
                        </div>

                        <div class="col-sm-6  col-sm-offset-4 alert alert-success hidden email-msg">
                            Incident report emailed successfully
                         </div>


                        <form role="form" id="email_form" name="email_form" class="form-horizontal"
                              method="post">

                            <div class="form-group">
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"> <?php echo lang('label_to')?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                        <div class="col-sm-6">

                                            <select id="to" name="to" class="form-control ">

                                                <?php
                                                foreach($external_org as $org)
                                                {
                                                    ?>
                                                    <option value="<?php echo $org['ID']?>" ><?php echo $org['org_name']?> </option>
                                                    <?php
                                                }
                                                ?>

                                            </select>

                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"> <?php echo lang('label_subject')?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                        <div class="col-sm-6">
                                            <input type='text' class="form-control " id="subject" name="subject"/>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                    <label class="col-sm-4 control-label"
                                           for="form_type"><?php echo lang('label_body') ?></label>
                                    <div class="col-sm-6">
                                        <textarea name="body" id="body" class="form-control"></textarea>
                                    </div>


                                </div>
                                <div class="form-group">



                                <div class="form-group">

                                    <div class="col-sm-3 col-sm-offset-4 ">
                                        <input type="hidden" name="incident_id" id="incident_id" value="" >
                                        <input type="submit" class="btn btn-primary "
                                               name="" id="save" value="<?php echo lang('label_send_email')?>">
                                        <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin email-loader"></span>

                                       <!-- <a href="#" class="btn btn-primary send-email-btn"><span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin email-loader"></span> <?php /*echo lang('label_send_email')*/?></a>
-->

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





    <!-- Ajax File upload -->
    <script src="<?php echo base_url()?>bower_components/js/ajaxupload.3.5.js"></script>


    <script>
        var incidentID = "";
        var incidentObj = "";
    $(document).ready(function() {



        $(".export_to_excel_btn").bind("click", function () {
            exportReportToExcel();
        });


        $(".update_incident_btn").bind("click", function () {
            updateIncidentMediaAndNotes("update");
        })

        $(".more_info_btn").bind("click", function () {
           $(".ask_more_info_box").addClass("hidden");
           $(".comments_box").removeClass("hidden");

            $(".more_info_with_comment_btn").unbind("click");
            $(".more_info_with_comment_btn").bind("click", function () {
                updateIncidentMediaAndNotes("more_info");
            })

        })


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


        bindIncidentActions();
         $(function(){
            
            
            $('body').on('click','ul.pagination>li>a',function(e){
                e.preventDefault();  // prevent default behaviour for anchor tag
                var Pagination_url = $(this).attr('href'); // getting href of <a> tag

                if(!$(this).parent().hasClass("active")) {
                    var formdata = $("#incident_form").serialize();
                    $.ajax({
                        url: Pagination_url,
                        type: 'POST',
                        data: {'formdata': formdata, csrf_dtcm_token: csrf_token,},
                        success: function (data) {

                            $('#listing_container').html(data);
                            bindIncidentActions();


                        }
                    });
                }
            });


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



        $('#datetimepicker6').datetimepicker({format: 'YYYY-MM-DD h A'});
        $('#datetimepicker7').datetimepicker({
            format: 'YYYY-MM-DD h A',
            useCurrent: false //Important! See issue #1075
        });

        $('#datetimepicker7').data("DateTimePicker").minDate('<?php echo date('Y-m-d H:i A', (time()+3600))?>');
        $('#datetimepicker6').data("DateTimePicker").minDate('<?php echo date('Y-m-d H:i A', time())?>');

        $("#datetimepicker6").on("dp.change", function (e) {

            var d  = new Date(e.date);
            d.setHours(d.getHours()+1);

            $('#datetimepicker7').data("DateTimePicker").minDate(d);
        });
        $("#datetimepicker7").on("dp.change", function (e) {
            $('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
        });

        $(".assign-task-by-map-incident").bind("click", function () {
            submitIncidentAssignTaskForm();
        });

        $(".clear_incident_filters").bind("click",  function () {
            $('#incident_form')[0].reset();
            $(".select2").select2("val", "");
            $(".incident_email_btn ").addClass("hidden");
            $(".ajax-company-filter").find("span").html("Establishment")
            searchIncidentReport();
        })



        $('.incident_filter').bind('change', function(){
            searchIncidentReport();
        });

     /*   $(".send-email-btn").bind("click", function () {
            sendIncidentReportEmail();
        })
*/
        $('.incident_email_btn').bind("click", function () {

            $('#incidentEmailModal').modal("show");
            //showIncidentEmailPopup();
        });

        $('.incident_type_switch').bind("change", function () {

           if($(this).val()== '1' || $(this).val()== "" )
           {
               $(".incident_email_btn").addClass("hidden");
           }else{
               $(".incident_email_btn").removeClass("hidden");
           }
        });



    })  
        
        function searchIncidentReport() {

            $('.clear_incident_filters').removeClass("hidden");

            var formdata = $("#incident_form").serialize();
            $.ajax({
                url: '<?php echo base_url()?>admin/incident_report/incidentRecordAjax',
                type: 'POST',
                data: {'formdata': formdata, csrf_dtcm_token: csrf_token,},
                success: function (data) {

                    $('#listing_container').html(data);
                    bindIncidentActions();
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



                }
            });
        }


        var btn ;
        var btn2 ;
        function uploadImageFile(btnUpload)
        {


            btn = btnUpload;
            //var btnUpload=$('.attachment');
            //var mestatus=$('#mestatus');
            // var files=$('#files');
            new AjaxUpload(btnUpload, {
                action: '<?php echo base_url()?>/admin/incident_report/addIncidentMedia',
                name: 'mediaFile',
                data:{csrf_dtcm_token:csrf_token , type:'image'},
                responseType: 'json',
                onSubmit: function(file, ext){
                    if (! (ext && /^(jpg|png|jpeg|gif)$/.test(ext))){
                        // extension is not allowed
                       // alert('Files type not allowed');
                        var box = bootbox.alert("Files type not allowed");
                        setTimeout(function() {
                            // be careful not to call box.hide() here, which will invoke jQuery's hide method
                            box.modal('hide');
                        }, 3000);

                        return false;
                    }
                    //mestatus.html('<img src="ajax-loader.gif" height="16" width="16">');
                },
                onComplete: function(file, response){


                    if(response.response=="success")
                    {
                      //  $("#old_image_id").val(response.media_id);

                        var btnParent = $(btnUpload).parent().parent()
                       var  image_content = '<input type="hidden" name="media[]" value="'+response.media_id+'"><label class="col-sm-3 control-label" for="form_type"></label>' +
                            ' <div class="col-sm-7"><img src="'+base_url+'DTCMServiceAPI/uploads/'+response.path+'" width="100%" ></div>' +
                            '<div class="col-sm-2"><a href="#" class="btn btn-outline btn-info no-border attach_image"><i class="fa fa-edit"></i></a> </div>';

                        $(btnParent).html(image_content);
                        //uploadAudioFile($('.attach_image'));
                        $(".attach_image").click(function () {
                            uploadImageFile($(this));
                        })

                        $(".attach_image").trigger("click");


                       // $(".attach_image").trigger("click");
                    }

                   // var file_desc = response.split(":");

                    // $(btn).remove();

                    //$(btn).next('.question_media').val(file_desc[0]);
                   // $(btn).parent().append('<br><span class="attachment_title">'+file_desc[1]+'</span>');


                }
            });
        }

         var btn ;
        function uploadAudioFile(btnUpload)
        {
            btn2 = btnUpload;
            //var btnUpload=$('.attachment');
            //var mestatus=$('#mestatus');
            // var files=$('#files');
            new AjaxUpload(btnUpload, {
                action: '<?php echo base_url()?>admin/incident_report/addIncidentMedia',
                name: 'mediaFile',
                data:{csrf_dtcm_token:csrf_token , type:'audio'},
                responseType: 'json',
                onSubmit: function(file, ext){
                    if (! (ext && /^(m4a|mp3|mp4|)$/.test(ext))){
                        // extension is not allowed
                       // alert('Files type not allowed');
                        var box = bootbox.alert("Files type not allowed");
                        setTimeout(function() {
                            // be careful not to call box.hide() here, which will invoke jQuery's hide method
                            box.modal('hide');
                        }, 3000);

                        return false;
                    }
                    //mestatus.html('<img src="ajax-loader.gif" height="16" width="16">');
                },
                onComplete: function(file, response){
                    if(response.response=="success")
                    {
                        var btnParent = $(btnUpload).parent().parent()

                       // $("#old_audio_id").val(response.media_id);

                       var  audio_content = '<input type="hidden" name="media[]" value="'+response.media_id+'"><label class="col-sm-3 control-label" for="form_type"></label>' +
                            '<div class="col-sm-7"><audio controls>'
                            +'<source src="'+base_url+'DTCMServiceAPI/uploads/'+response.path+'"  type="audio/ogg">'
                            +'<source src="'+base_url+'DTCMServiceAPI/uploads/'+response.path+'" type="audio/mpeg">'
                            +'</audio></div><div class="col-sm-2"><a href="#" class="btn btn-outline btn-info no-border attach_audio"><i class="fa fa-edit"></i></a> </div>';

                        //$(".incident_aud_container").html(audio_content);
                        $(btnParent).html(audio_content);
                        uploadAudioFile($('.attach_audio'));
                    }
                }
            });
        }



        function bindIncidentActions()
        {
            $('.view-notes-btn').bind("click", function () {
                var id = $(this).data("id");
                getIncidentNotes(id);
            });

            $('.view-media-btn').bind("click", function () {
                var id = $(this).data("id");
                getIncidentMedia(id);
            });

            $('.incident_detail_btn').bind("click", function () {
                incidentObj = $(this);
                incidentID = $(this).data("incident-id");

                var inspectorID = $(this).data("inspector-id");
                var estID = $(this).data("id");
                var insName = $(this).data("inspector-name");
                var estName = $(this).data("company-name");
                $('#task_assign_form [name="inspector_id"]').val(inspectorID);
                $('#task_assign_form [name="establishment_id"]').val(estID);

                $(".selected_establishment").html('<li>'+estName+'</li>')
                $(".incident_inspector").html('<li>'+insName+'</li>')
                $("#taskAssignmentModal").modal("show");
            });

            $('.get_inspector_detail_btn').bind('click', function(){
                var id = $(this).data('id')
                getInspectorDetailById(id);
            })

            $(".incident_ask_more_info").bind("click", function () {
                var id = $(this).data("id");
                $(".comments_box").addClass("hidden");
                $("#incident_comments").val("");
                $(".ask_more_info_box").removeClass("hidden");

                $("#incident_id").val(id);
                getIncidentMediaAndNotes(id);
            });
        }

        function exportReportToExcel() {
            $("#incident_form").submit();
/*
            var formdata = $("#incident_form").serialize()+"&csrf_dtcm_token="+csrf_token;
            window.open(
                '<?php echo base_url()?>admin/export_report/exportIncidentReport?'+formdata,
                '_blank' // <- This is what makes it open in a new window.
            );
            */
        }



    </script>

