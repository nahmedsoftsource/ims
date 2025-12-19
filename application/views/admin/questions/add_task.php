
<style>
    #establishmentModal .modal-dialog, #epermitModal .modal-dialog , #subvenueModal .modal-dialog{
        width:78% !important;
    }

    .date_availabity_msg{
        color: red;
        padding-left: 0px;
    }

    .divider{

        height: 1px;
        margin: 20px 0;
        overflow: hidden;
        background-color: #e5e5e5;
    }
     .additional_note{
    color: red;
    }
</style>
<?php 

$hhList = array("سياحي","كمالي","مزارع","شقق سياحة","شقق فخمة","فلل سياحة","فلل فخمة");
?>
<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_t_add_task')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">

                    </div>
                    <br clear="all">

                    <div class="row clearfix">
                        <div class="col-md-10 column col-sm-offset-1">

                            <?php
                            if ($this->session->flashdata("success") !== FALSE) {
                                echo "<div  class='alert alert-success'>" . $this->session->flashdata("success") . "</div>";
                            }

                            if (isset($response) && $response == "error") {
                                echo "<div class= 'alert alert-danger ' >" . $msg . "</div>";
                            }
                            ?>

                            <form role="form" id="submit_form" name="submit_form"  class="form-horizontal" method="post" action="<?php echo base_url()?>admin/task/add_task"  >
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>


                                <div class="form-group form_listing">
                                    <div class="form-group">
                                                <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_shift')?></label>
                                                <div class="col-sm-4">
                                                    <?php
                                                    if(isset($groups) && is_array($groups))
                                                    {
                                                        foreach($groups as $group)
                                                        {
                                                            ?><label class="checkbox-inline"><input type="checkbox"   value="<?php echo $group['id']?>" class="ins_shift"   checked data-type="task"> <?php echo $group['group_name']?></label><?php
                                                        }
                                                    }

                                                    ?>
                                                </div>
                                            </div>
                                    <div class="form-group required">
                                                <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_ins_name')?></label>
                                                <div class="col-sm-4">
                                                    <select name="inspector_id" id="inspector_id" class="form-control inspectors_dropdown">
                                                        <option value=""><?php echo lang('label_t_sel_ins')?></option>
                                                        <?php
                                                        if(isset($inspectors) && is_array($inspectors))
                                                        {
                                                            foreach($inspectors as $inspector)
                                                            {
                                                                ?>
                                                                <option value="<?php echo $inspector['id']?>"><?php echo $inspector['name']?> </option>
                                                                <?php
                                                            }
                                                        }

                                                        ?>

                                                    </select>
                                                </div>


                                                <div class="col-sm-3">
                                                    <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate shift-loader   hidden spin"></span>
                                                    <a href="#" class="btn btn-success btn-outline add_co_btn" ><i class="fa fa-plus"></i> <?php echo lang('label_t_add_co_ins')?></a>
                                                    <a href="#" class="btn btn-danger btn-outline remove_co_btn hidden" ><i class="fa fa-minus"></i> <?php echo lang('label_t_remove_co_ins')?></a>

                                                </div>

                                            </div>
                                    <div class="form-group co_ins_container hidden">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_task_aud_name')?></label>
                                        <div class="col-sm-4">
                                            <input class="ajax-co-inspector-filter" name="coinspector"  >
                                            <!--<select name="coinspector[]" id="coinspector"  multiple>

                                                <?php
                                            /*                                                foreach($inspectors as $inspector)
                                                                                            {
                                                                                                */?>
                                                    <option value="<?php /*echo $inspector['id']*/?>"><?php /*echo $inspector['name']*/?> </option>
                                                    <?php
                                            /*                                                }
                                                                                            */?>

                                            </select>-->
                                        </div>
                                    </div>
                                    <div class="divider"></div>
                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_cat')?></label>
                                        <div class="col-sm-4">
                                        <select id="category_id" name="category_id" class="form-control ">

                                            <?php
                                            if(isset($categories) && is_array($categories))
                                            {
                                                foreach($categories as $category)
                                                {
                                                    if(!in_array($category["type_name"], $hhList) ){

                                                        ?>
                                                        <option value="<?php echo $category['id']?>" ><?php echo $category['type_name']?> </option>
                                                        <?php

                                                    }

                                                }
                                            }

                                            ?>
                                            <?php
                                            if(isset($admin_group_id) && $admin_group_id==1){
                                               ?><option value="holidayhome"><?php echo lang('hh_classification')?></option><?php
                                            }
                                            ?>


                                        </select>
                                        </div>
                                    </div>

                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_ins_type')?></label>
                                        <div class="col-sm-4">
                                        <select id="inspection_category" name="inspection_category" class="form-control type_selection">
                                            <option value="general"><?php echo lang("label_inspection_licensed")?></option>
                                            <option value="epermit"><?php echo lang("label_inspection_permit")?></option>
                                            <option value="subvenue"><?php echo lang("label_inspection_subvenu")?></option>
                                        </select>
                                        </div>
                                    </div>

                                    <div class="divider"></div>



                                   <div class="inspection_type_container license_establishment_container">
                                    <div class="form-group">

                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_address')?></label>
                                        <div class="col-sm-4">
                                            <input type="text" id="address" value="" class="form-control company_address_txt">
                                        </div>
                                        <div class="col-sm-3">
                                            <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate est-loader hidden spin"></span>
                                            <a href="#"  class="btn btn-success btn-outline search_est_btn"><i class="fa fa-search"></i> <?php echo lang('label_t_search')?></a>


                                        </div>
                                    </div>

                                    <div class="form-group license_establishments required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_company')?></label>
                                        <div class="col-sm-5 custom_establishment_container">
                                            <div class="form-group custom_establishment searched_establishment">
                                                <p><?php echo lang("label_t_no_est")?></p>


                                            </div>
                                            <span id="shift_error"  class="hidden" style="color:#a94442;"><?php echo lang("label_t_v5")?></span>

                                            <?php
                                                $customClass="hidden";
                                                if(isset($establishment["id"]) && isset($establishment["company_name"]) &&  $establishment["id"]!="")
                                                {
                                                    $customClass = "";
                                                }
                                            ?>

                                            <div class="form-group custom_establishment selected_establishment_container <?php echo $customClass?>">

                                                <ul class="list-unstyled selected_establishment">

                                                    <?php

                                                    if(isset($establishment["id"]) && isset($establishment["company_name"]) &&  $establishment["id"]!="")
                                                    {
                                                        ?>
                                                        <li data-id="<?php echo $establishment["id"]?>" data-license="<?php echo $establishment["license_info"]?>">
                                                            <a href="#" class="remove_est" data-type="general" data-id="<?php echo $establishment["id"]?>"><i class="fa fa-times"></i></a> <?php echo (isset($site_lang) &&  $site_lang == "arabic")?$establishment["company_name_arabic"]:$establishment["company_name"] ?>
                                                            <input type="hidden" name="establishment_id[<?php echo $establishment["license_info"]?>]" value="<?php echo $establishment["id"]?>"></li>
                                                    <?php
                                                    }
                                                    ?>

                                                 </ul>

                                            </div>
                                        </div>
                                    </div>
                                   </div>


                                    <!-- E-permit container-->
                                    <div class="inspection_type_container epermit_establishments hidden">

                                        <div class="form-group">
                                            <label class="col-sm-4 control-label" for="form_type">Epermit No</label>
                                            <div class="col-sm-4">

                                                <div class='input-group date' id='epermit_no'>
                                                    <input type='text' class="form-control permitNoField" id="epermit_no" name="epermit_no"  value=""  placeholder="Epermit No"/>
                                                    <span class="input-group-addon">

                                                        <a href="#"> <span class="glyphicon glyphicon-search search_epermit_by_id"></span></a>
                                                </span>
                                                </div>

                                                <br clear="all">
                                                <span class="text-danger show_permi_no_msg hidden">Please enter permit no.</span>

                                            </div>
                                            <div class="col-sm-3">
                                                <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate single-permit-loader hidden spin"></span>
                                                <a href="#"  class="btn btn-success btn-outline epermit_est_btn"><i class="fa fa-search"></i> <?php echo lang("label_permit_advanced_search")?></a>


                                            </div>
                                        </div>

                                        <div class="form-group ">
                                           <div class="col-lg-9  col-lg-offset-2">
                                               <table class="table permit_tbl" border="1">
                                                   <thead><tr>
                                                       <th>#</th>
                                                       <th><?php echo lang("label_t_est_name")?></th>
                                                       <th><?php echo lang("label_permit_number")?></th>
                                                       <th><?php echo lang("label_permit_issue_date")?></th>
                                                       <th class="subvenue_td hidden"><?php echo lang("label_permit_subvenue")?></th>
                                                       <th class="classification_td hidden"><?php echo lang("label_classification")?></th>
                                                   </tr></thead>
                                                   <tbody>

                                                   </tbody>

                                               </table>

                                           </div>
                                        </div>






                                       <!-- <div class="form-group ">
                                            <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_selected_epermits')*/?></label>
                                            <div class="col-sm-5 custom_establishment_container">


                                                <div class="form-group custom_establishment selected_permits_by_admin " >
                                                    <ul class="list-unstyled admin_selected_permits_container">

                                                    </ul>

                                                </div>
                                                <span id="permit_error"  class="hidden" style="color:#a94442;"><?php /*echo lang("label_e_v1")*/?></span>

                                            </div>
                                        </div>-->
                                    </div>

                                    <div class="inspection_type_container subvenue_container hidden">

                                        <div class="form-group">
                                            <label class="col-sm-4 control-label" for="form_type"><?php echo lang("label_permit_subvenue")?></label>
                                            <div class="col-sm-4">

                                                <div class='input-group date' id='epermit_no'>
                                                    <input type='text' class="form-control subvenueField" id="subvenue_name" name="subvenue_name"  value=""  placeholder="<?php echo lang("label_permit_subvenue")?>"/>
                                                    <span class="input-group-addon">

                                                        <a href="#"> <span class="glyphicon glyphicon-search search_subvenue_btn"></span></a>
                                                </span>
                                                </div>

                                                <br clear="all">
                                                <span class="text-danger subvenue-error hidden"><?php echo lang("label_subvenu_error")?></span>

                                            </div>
                                            <div class="col-sm-3">
                                                <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate single-subvenue-loader hidden spin"></span>
                                                <a href="#"  class="btn btn-success btn-outline subvenue_est_btn"><i class="fa fa-search"></i> <?php echo lang("label_permit_advanced_search")?></a>


                                            </div>
                                        </div>

                                        <div class="form-group ">
                                            <div class="col-lg-9  col-lg-offset-2">
                                                <table class="table subvenue_tables hidden" border="1">
                                                    <thead><tr>
                                                        <th>#</th>
                                                        <th><?php echo lang("label_t_est_name")?></th>
                                                        <th><?php echo lang("label_permit_subvenue")?></th>
                                                    </tr></thead>
                                                    <tbody>

                                                    </tbody>

                                                </table>

                                            </div>
                                        </div>

                                        <!-- <div class="form-group ">
                                            <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_selected_epermits')*/?></label>
                                            <div class="col-sm-5 custom_establishment_container">


                                                <div class="form-group custom_establishment selected_permits_by_admin " >
                                                    <ul class="list-unstyled admin_selected_permits_container">

                                                    </ul>

                                                </div>
                                                <span id="permit_error"  class="hidden" style="color:#a94442;"><?php /*echo lang("label_e_v1")*/?></span>

                                            </div>
                                        </div>-->
                                    </div>

                                    <!-- E-permit container end-->

                                    <div class="divider"></div>


                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_type')?></label>
                                        <div class="col-sm-4">
                                            <select id="inspection_type_id" name="inspection_type_id" class="form-control ">

                                                <?php
                                                if(isset($inspection_types) && is_array($inspection_types))
                                                {
                                                    foreach($inspection_types as $inspection_type)
                                                    {
                                                        ?>
                                                        <option value="<?php echo $inspection_type['id']?>" ><?php echo $inspection_type['ins_type_name']?> </option>
                                                        <?php
                                                    }
                                                }

                                                ?>

                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label"  for="form_type"><?php echo lang('label_t_priority') ?></label>

                                        <div class="col-sm-4">

                                            <select name="priority" id="priority" class="form-control">

                                                <option value="1"><?php echo lang('label_t_low') ?></option>
                                                <option value="2"><?php echo lang('label_t_medium') ?></option>
                                                <option value="3"><?php echo lang('label_t_high') ?></option>

                                            </select>


                                        </div>
                                    </div>

                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_s_date')?></label>
                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker6'>
                                                <input type='text' class="form-control task_date_range" id="start_date_time" name="start_date_time"  value="<?php echo date('Y-m-d h A', time())?>"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>

                                            <!--<input type="text" name="start_date_time" id="start_date_time" value="" class="form-control date_time_txt">-->
                                        </div>
                                    </div>
                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_due_date')?></label>
                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker7'>
                                                <input type='text' class="form-control task_date_range" id="due_date" name="due_date" />
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>
                                            <!--<input type="text" name="due_date" id="due_date" value="" class="form-control date_time_txt">-->
                                        </div>
                                        <div class="col-sm-4 date_availabity_msg"></div>
                                    </div>







                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_notes')?></label>
                                        <div class="col-sm-4">
                                            <textarea name="task_notes" id="task_notes" class="form-control"></textarea>
                                        </div>
                                    </div>
                                    <hr>

   								<div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_additional_notes')?></label>
                                        <div class="col-sm-4">
                                            <textarea name="additional_notes" id="additional_notes" class="form-control"></textarea>
                                             <small class="help-block additional_note" data-fv-validator="notEmpty" data-fv-for="inspector_id" data-fv-result="INVALID" style="">Note: Additional notes will be part of violation email</small>
                                        </div>
                                    </div>
                                    

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-4">
                                           <label><input type="checkbox" name="dnrd_task" id="dnrd_task" value="yes"> <?php echo lang('is_dnrd_task')?></label>
                                        </div>
                                    </div>


                                   <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="hidden" id="task_page" value="add">
                                            <input type="submit" class="btn btn-primary"
                                                   name="save" id="save" value="<?php echo lang('label_t_add_task')?>">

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
        <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->

</div>


<div class="modal " id="establishmentModal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><?php echo lang('label_t_adv_search')?></h4>
            </div>
            <div class="modal-body">
                <div class="panel panel-default">
                    <div class="panel-heading">

                        <form id="adv_est_search">

                            <div class="col-lg-2">
                                <div class="form-group ">
                                <input type="text"  name="est_license_no" id="est_license_no" value="" class="form-control search_company_by_license_no estSearchFields" placeholder="<?php echo lang('label_t_license_no')?>">
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group ">
                                <input type="text"  name="est_title" id="est_title" value="" class="form-control search_company_by_license_no estSearchFields"  placeholder="<?php echo lang('label_t_est_name')?>">
                                </div>
                                </div>
                            <div class="col-lg-3">
                                <div class="form-group ">
                                <input type="text"  name="est_address" id="est_address" value="" class="form-control search_company_by_license_no estSearchFields" placeholder="<?php echo lang('label_t_address')?>">
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group ">
                                <input class="ajax-activity-filter" name="activity_code"  placeholder="<?php echo lang('nav_task_set_activitycode')?>">
                                </div>
                            </div>
                            <div class="col-lg-1" style="padding-left: 0px">
                                <input type="submit" class="btn btn-success " value="<?php echo lang('label_t_search')?>">
                                <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate search-est-loader hidden spin"></span>
                              <!--  <a href="#"  class="btn btn-success  est_search_btn">  <?php /*echo lang('label_t_search')*/?></a>-->

                            </div>
                            <br clear="all">
                            <div class="co-md-6 search_error_msg hidden text-danger"  style="margin-left:15px; font-size:85%">

                            </div>

                        </form>
                        <br clear="all">
                        <br clear="all">



                    </div>
                    <!-- /.panel-heading -->
                <div class="row" >
                    <div class="panel-body">
                        <div class="dataTable_wrapper searched_est_container">
                            <table class="table table-striped table-bordered table-hover record_tbl_searched">
                                <thead>
                                <tr>

                                    <!-- <th><?php /*echo lang('label_t_name')*/ ?></th>-->
                                    <th><?php echo lang('label_t_license_no') ?></th>
                                    <th><?php echo lang('label_t_est_name') ?></th>
                                    <th><?php echo lang('label_t_est_type') ?></th>
                                    <th><?php echo lang('label_t_address') ?></th>


                                </tr>
                                </thead>
                                <tbody >
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td ></td>
                                    <td ></td>

                                </tr>
                                </tbody>
                            </table>
                        </div>


                        <!-- /.panel-body -->
                    </div>
                </div>
                    <!-- /.panel -->
                </div>




            </div>
            <div class="modal-footer">
                <button type="button"  class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal " id="epermitModal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><?php echo lang('label_t_adv_search')?></h4>
            </div>
            <div class="modal-body">
                <div class="panel panel-default">
                    <div class="panel-heading">

                        <form id="epermit_adv_est_search">


                           <div class="row">

                               <div class="col-lg-3">

                                   <div class="form-group ">
                                   <input type="text"  name="est_license_no" id="est_license_no" value="" class="form-control search_company_by_license_no estFields" placeholder="<?php echo lang('label_t_license_no')?>">
                                   </div>
                                   </div>

                               <div class="col-lg-3">
                                   <div class="form-group ">
                                   <input type="text"  name="est_title" id="est_title" value="" class="form-control search_company_by_license_no estFields" placeholder="<?php echo lang('label_t_est_name')?>">
                                   </div>
                                   </div>

                               <div class="col-lg-3">
                                   <div class="form-group ">
                                   <input type="text"  name="est_address" id="est_address" value="" class="form-control search_company_by_license_no estFields" placeholder="<?php echo lang('label_t_address')?>">
                                   </div>
                               </div>


                               <div class="col-lg-3">
                                   <div class="form-group ">
                                   <input class="ajax-activity-filter" name="activity_code"  placeholder="<?php echo lang('nav_task_set_activitycode')?>">
                                   </div>
                                   </div>

                            <br clear="all">
                               <p class="permit_search_error_msg text-danger hidden" style="margin-left: 15px; font-size:85%"></p>

                           </div>

                            <div class="row">


                                <div class="epermit_parameters">
                                    <div class="col-lg-3">
                                        <div class="form-group ">
                                        <select id="permit_category" name="permit_category" class="form-control">
                                            <option value=""><?php echo lang('label_permit_type')?></option>
                                            <option value="All">All</option>
                                            <option value="Multiple Times">Event</option>
                                            <option value="Activity">Activity</option>
                                            <option value="Camp">Camp</option>
                                            <option value="Safari">Safari</option>
                                            <option value="HolidayHome">Holiday Home</option>
                                            <option value="Timeshare">Timeshare</option>
                                        </select>
                                        </div>

                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group ">
                                        <div class='input-group date' id='datetimepicker8'>
                                            <input type='text' class="form-control permit_date_range" id="permit_start_date" name="permit_start_date"   value="" placeholder="<?php echo lang('label_permit_start_date')?>"/>
                                            <span class="input-group-addon"> <span class="glyphicon glyphicon-calendar"></span> </span>
                                        </div>
                                        </div>

                                    </div>
                                    <div class="col-lg-3">
                                        <div class="form-group ">
                                        <div class='input-group date' id='datetimepicker9'>
                                            <input type='text' class="form-control permit_date_range" id="permit_expire_date" name="permit_expire_date"  value=""  placeholder="<?php echo lang('label_permit_expire_date')?>"/>
                                            <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                        </div>
                                        </div>


                                    </div>
                                    <div class="col-lg-3" style="padding-left: 0px">


                                        <input type="submit" class="btn btn-success "
                                               name="" id="save" value="<?php echo lang('label_t_search')?>">
                                        <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate search-est-loader hidden spin"></span>

                                        <a href="#" class="btn btn-primary btn-outline clear_permit_filters hidden"><i class="fa fa-eraser"></i> Clear Filters</a>

                                        <!-- <a href="#"  class="btn btn-success  adv_permit_est_search_btn pull-right"> <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate search-est-loader hidden spin"></span> <?php /*echo lang('label_t_search')*/?></a>
 -->
                                    </div>


                                </div>





                            </div>

                        </form>
                        <br clear="all">



                    </div>
                    <!-- /.panel-heading -->
                <div class="row" >
                    <div class="panel-body">
                        <div class="dataTable_wrapper epermit_searched_est_container">
                            <table class="table table-striped table-bordered table-hover record_tbl_searched">
                                <thead>
                                <tr>

                                    <!-- <th><?php /*echo lang('label_t_name')*/ ?></th>-->
                                    <th><?php echo lang('label_t_license_no') ?></th>
                                    <th><?php echo lang('label_t_est_name') ?></th>
                                    <th><?php echo lang('label_t_est_type') ?></th>
                                    <th><?php echo lang('label_t_address') ?></th>


                                </tr>
                                </thead>
                                <tbody >
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td ></td>
                                    <td ></td>

                                </tr>
                                </tbody>
                            </table>
                        </div>



                        <!-- /.panel-body -->
                    </div>
                </div>
                    <!-- /.panel -->
                </div>

                <div class="panel panel-default searched_permit_panel hidden">
                    <div class="panel-heading">
                        <div class="row">
                        <div class="col-md-9"
                            <h5>Searched Permits</h5>
                        </div>
                    <div class="col-md-3">
                        <input type="text" class="form-control" name="searchVenue" id="searchVenue" placeholder="<?php echo lang("label_permit_search_subvenue")?>">
                        <div class="total_units pull-right hidden"></div>

                    </div>
                    </div>


                       </div>
                <!-- /.panel-heading -->
                <div class="row" >
                    <div class="panel-body">
                        <div class="row" >
                            <div class="panel-body">
                                <div class="dataTable_wrapper" style="max-height: 300px; overflow: auto">
                                    <table class="table  table-striped table-bordered table-hover searched_permits_tbl " border="1" >
                                        <thead><tr>
                                            <th><?php echo lang("label_t_est_name")?></th>
                                            <th><?php echo lang("label_permit_number")?></th>
                                            <th><?php echo lang("label_permit_issue_date")?></th>
                                            <th class="permit_venue hidden"><?php echo lang("label_permit_subvenue")?></th>
                                            <th class="permit_classification hidden"><?php echo lang("label_classification")?></th>
                                            <th class="permit_last_inspection hidden"><?php echo lang("permit_last_inspection")?></th>
                                            <th class="permit_inspected_by hidden"><?php echo lang("permit_last_inspected_by")?></th>
                                        </tr></thead>
                                        <tbody>

                                        </tbody>

                                    </table>
                                    </table>
                                </div>
                                <!-- /.panel-body -->
                            </div>
                        </div>
                        <!-- /.panel-body -->
                    </div>
                </div>
                    <!-- /.panel -->
                </div>

            </div>
            <div class="modal-footer">
                <button type="button"  class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>

</div>



<div class="modal " id="subvenueModal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><?php echo lang('label_t_adv_search')?></h4>
            </div>
            <div class="modal-body">
                <div class="panel panel-default">
                    <div class="panel-heading">

                        <form id="adv_subvenue_search">

                            <div class="col-lg-2">
                                <div class="form-group ">
                                    <input type="text"  name="est_license_no" id="est_license_no" value="" class="form-control search_company_by_license_no subVenueestSearchFields" placeholder="<?php echo lang('label_t_license_no')?>">
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group ">
                                    <input type="text"  name="est_title" id="est_title" value="" class="form-control search_company_by_license_no subVenueestSearchFields"  placeholder="<?php echo lang('label_t_est_name')?>">
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group ">
                                    <input type="text"  name="est_address" id="est_address" value="" class="form-control search_company_by_license_no subVenueestSearchFields" placeholder="<?php echo lang('label_t_address')?>">
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="form-group ">
                                    <input class="ajax-activity-filter" name="activity_code"  placeholder="<?php echo lang('nav_task_set_activitycode')?>">
                                </div>
                            </div>
                            <div class="col-lg-1" style="padding-left: 0px">
                                <input type="submit" class="btn btn-success " value="<?php echo lang('label_t_search')?>">
                                <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate search-subvenue-loader hidden spin"></span>
                                <!--  <a href="#"  class="btn btn-success  est_search_btn">  <?php /*echo lang('label_t_search')*/?></a>-->

                            </div>
                            <br clear="all">
                            <div class="co-md-6 subvenue_search_error_msg hidden text-danger"  style="margin-left:15px; font-size:85%">

                            </div>

                        </form>
                        <br clear="all">
                        <br clear="all">



                    </div>
                    <!-- /.panel-heading -->
                    <div class="row" >
                        <div class="panel-body">

                            <div class="dataTable_wrapper searched_subvenue_container"  style="max-height: 300px; overflow: auto">
                                <table class="table table-striped table-bordered table-hover record_tbl_subvenue">
                                    <thead>
                                    <tr>
                                        <!-- <th><?php /*echo lang('label_t_name')*/ ?></th>-->
                                        <th><?php echo lang('label_t_license_no') ?></th>
                                        <th><?php echo lang('label_t_est_name') ?></th>
                                        <th><?php echo lang('label_t_est_type') ?></th>
                                        <th><?php echo lang('label_t_address') ?></th>
                                    </tr>
                                    </thead>
                                    <tbody >
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td ></td>
                                        <td ></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>


                            <!-- /.panel-body -->
                        </div>
                    </div>

                    <div class="panel panel-default searched_subvenue_panel hidden">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-md-9"
                                <h5><?php echo lang("label_permit_search_subvenue")?></h5>
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control" name="searchSubVenue" id="searchSubVenue" placeholder="<?php echo lang("label_permit_search_subvenue")?>">
                            </div>
                        </div>


                    </div>

                    <div class="row" >
                        <div class="panel-body">
                            <div class="row" >
                                <div class="panel-body">
                                    <div class="dataTable_wrapper" style="max-height: 300px; overflow: auto">
                                        <table class="table  table-striped table-bordered table-hover searched_subvenue_tbl hidden " border="1" >
                                            <thead><tr>
                                                <th><?php echo lang('label_t_est_name') ?></th>
                                                <th><?php echo lang("label_permit_subvenue")?></th>
                                            </tr></thead>
                                            <tbody>

                                            </tbody>

                                        </table>
                                        </table>
                                    </div>
                                    <!-- /.panel-body -->
                                </div>
                            </div>
                            <!-- /.panel-body -->
                        </div>
                    </div>

                    <!-- /.panel -->
                </div>




            </div>
            <div class="modal-footer">
                <button type="button"  class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>



<script type="text/javascript">



    $(document).ready(function() {

        //HH checlist update

        $("#category_id").bind("change", function () {

           var selectedCat = $(this).val();
          var selectCatTxt = $.trim($("#category_id option:selected" ).text());


            if(selectedCat=="holidayhome"){



               var inspectionCategory =  $("#inspection_category").val();



                if(inspectionCategory=="epermit" ){

                    $(".epermit_searched_establishment").html("<p>No establishment selected</p>");
                    $(".selected_establishments_epermits").html("");
                    $(".admin_selected_permits_container").html("");

                    $(".selected_establishment").html("");
                    $(".searched_establishment").html("<p>No establishment selected</p>");

                    $(".license_establishments").addClass("hidden");
                    $(".subvenue_container").addClass("hidden");
                    $(".epermit_establishments").removeClass("hidden");
                    $(".license_establishment_container").addClass("hidden");
                    $(".permit_tbl").find("tbody").empty();

                    if($(".permit_tbl  > tbody > tr").length > 0 )
                    {
                        $(".permit_tbl").removeClass("hidden");
                    }else {
                        $(".permit_tbl").addClass("hidden");
                    }

                }else if(inspectionCategory=="subvenue")
                {
                    $(".epermit_searched_establishment").html("<p>No establishment selected</p>");
                    $(".selected_establishments_epermits").html("");
                    $(".admin_selected_permits_container").html("");

                    $(".epermit_establishments").addClass("hidden");
                    $(".license_establishments").addClass("hidden");
                    $(".epermit_date_range").addClass("hidden");
                    $(".license_establishment_container").addClass("hidden");
                    $(".permit_tbl").find("tbody").empty();
                    $(".subvenue_tables").find("tbody").empty();
                    $(".permit_tbl").addClass("hidden");

                    $(".subvenue_container").removeClass("hidden");

                }
                else {


                    $(".selected_establishment").html("");
                    $(".searched_establishment").html("<p>No establishment selected</p>");

                    $(".epermit_searched_establishment").html("<p>No establishment selected</p>");
                    $(".selected_establishments_epermits").html("");
                    $(".admin_selected_permits_container").html("");

                    $(".epermit_establishments").addClass("hidden");
                    $(".subvenue_container").addClass("hidden");
                    $(".license_establishments").removeClass("hidden");
                    $(".epermit_date_range").addClass("hidden");
                    $(".license_establishment_container").removeClass("hidden");
                    $(".permit_tbl").find("tbody").empty();
                    $(".permit_tbl").addClass("hidden");
                }

                $("#inspection_category").val("epermit");
                $("#inspection_category").trigger("change");


                //disable license and subvenue
                $("#inspection_category").find('option').each(function() {
                    if($(this).val()!="epermit"){
                        $(this).prop("disabled", true);
                    }
                });



                //disable all other permit types

                if(selectedCat=="holidayhome")
                {
                    $('#epermit_adv_est_search [name="permit_category"]').val("HolidayHome");
                }else if(selectCatTxt == "Timeshare")
                {
                    $('#epermit_adv_est_search [name="permit_category"]').val("Timeshare");



                }


                $('#epermit_adv_est_search [name="permit_category"]').find('option').each(function() {
                  if($(this).val()!="HolidayHome" && $(this).val()!="Timeshare"){
                      $(this).prop("disabled", true);
                  }
                });
            }else{

                if(selectCatTxt=="Timeshare"){
                    $("#inspection_category").val("epermit");
                    $("#inspection_category").trigger("change");
                    $("#permit_category").val("Timeshare");
                }
                //disable license and subvenue
                $("#inspection_category").find('option').each(function() {
                     $(this).prop("disabled", false);
                });


                $('#epermit_adv_est_search [name="permit_category"]').find('option').each(function() {
                        $(this).prop("disabled", false);

                });
                $('#epermit_adv_est_search [name="permit_category"]').val("");
            }

        });



        $(".search_company_by_license_no").bind("keyup change", function () {
            if($(this).val()!="")
            {
                $(".search_error_msg").addClass("hidden");
                $(".permit_search_error_msg").addClass("hidden");
            }

        })

        $("#searchVenue").on("keyup", function() {
            var value = $(this).val();

            $("table.searched_permits_tbl tr").each(function(index) {
                if (index !== 0) {

                    $row = $(this);

                    var id = $row.find("td:last").text();

                    if (id.indexOf(value) !== 0) {
                        $row.hide();
                    }
                    else {
                        $row.show();
                    }
                }
            });
        });

        $("#searchSubVenue").on("keyup", function() {
            var value = $(this).val();

            $("table.searched_subvenue_tbl tr").each(function(index) {
                if (index !== 0) {

                    $row = $(this);

                    var id = $row.find("td:last").text();

                    if (id.indexOf(value) !== 0) {
                        $row.hide();
                    }
                    else {
                        $row.show();
                    }
                }
            });
        });

        getPermitsFromEPermit();

        //bind search permit by no

        $(".search_epermit_by_id").bind("click", function () {
            if($(".permitNoField").val()!="")
            {
                searchPermitByPermitID();
                $(".show_permi_no_msg").addClass("hidden");
            }else {

                $(".show_permi_no_msg").html("Please enter permit no.");
                $(".show_permi_no_msg").removeClass("hidden");
            }

        });

        $(".search_subvenue_btn").bind("click", function () {
            if($(".subvenueField").val()!="")
            {
                if($("#category_id").val()=="holidayhome"){
                    var box = bootbox.alert("Please change category to search Sub Venues");
                    setTimeout(function() {
                        // be careful not to call box.hide() here, which will invoke jQuery's hide method
                        box.modal('hide');
                    }, 3000);
                }else {
                    searchSubvenueByName();
                    $(".subvenue-error").addClass("hidden");
                }

            }else {

                $(".subvenue-error").html("Please enter subvenue name.");
                $(".subvenue-error").removeClass("hidden");
            }

        });


        $(".clear_permit_filters").bind("click", function () {
            $("#epermit_adv_est_search")[0].reset();
            $("#epermit_adv_est_search").data('formValidation').resetForm();
            $(".epermit_searched_est_container").find("tbody").empty();
            $(".searched_permits_tbl").find("tbody").empty()
            $(".searched_permit_panel").addClass("hidden");
            $(this).addClass("hidden");


        });

        $(".permit_date_range").bind("change", function () {

            if($("#permit_start_date").val()!="" && $("#permit_expire_date").val()!="")
            {
                getEstablishmentEpermitByID();
            }
        })

        $(".search_est_btn").bind("click", function () {

            if($("#category_id").val()=="holidayhome"){
                var box = bootbox.alert("Please change category to search Establishments");
                setTimeout(function() {
                    // be careful not to call box.hide() here, which will invoke jQuery's hide method
                    box.modal('hide');
                }, 3000);
            }
            else {
                var err_msg = "Search establishments";
                $('.searched_est_container').find('tbody').html('<tr><td colspan=4><span>'+err_msg+'</span></td></tr>')
                $("#establishmentModal").modal("show");
            }
        });

         $(".subvenue_est_btn").bind("click", function () {

             if($("#category_id").val()=="holidayhome"){
                 var box = bootbox.alert("Please change category to search Sub Venues");
                 setTimeout(function() {
                     // be careful not to call box.hide() here, which will invoke jQuery's hide method
                     box.modal('hide');
                 }, 3000);
             }else {
                 var err_msg = "Search establishments";
                 $('.searched_subvenue_container').find('tbody').html('<tr><td colspan=4><span>'+err_msg+'</span></td></tr>')
                 $('.searched_subvenue_tbl').find('tbody').html('')
                 $("#adv_subvenue_search")[0].reset();

                 $("#subvenueModal").modal("show");
             }



        });

        $(".epermit_est_btn").bind("click", function () {


            if($("#category_id").val()=="holidayhome"){
               $("#searchVenue").addClass("hidden");
            }else {
                $("#searchVenue").removeClass("hidden");
                $(".total_units").addClass("hidden");
            }

            var err_msg = "Search establishments";
            //err_msg = "بحث عن الشركات";
            $('.searched_est_container').find('tbody').html('<tr><td colspan=4><span>'+err_msg+'</span></td></tr>')


            $("#epermitModal").modal("show");
        });

        //add epermit type selection

        $(".type_selection").bind("change", function () {
            $(".company_address_txt").val("");
            if($(this).val()=="epermit"){

                $(".selected_establishment").html("");
                $(".searched_establishment").html("<p>No establishment selected</p>");

                $(".license_establishments").addClass("hidden");
                $(".subvenue_container").addClass("hidden");
                $(".epermit_establishments").removeClass("hidden");
                $(".license_establishment_container").addClass("hidden");

                if($(".permit_tbl  > tbody > tr").length > 0 )
                {
                    $(".permit_tbl").removeClass("hidden");
                }else {
                    $(".permit_tbl").addClass("hidden");
                }

            }else if($(this).val()=="subvenue")
            {
                $(".epermit_searched_establishment").html("<p>No establishment selected</p>");
                $(".selected_establishments_epermits").html("");
                $(".admin_selected_permits_container").html("");

                $(".epermit_establishments").addClass("hidden");
                $(".license_establishments").addClass("hidden");
                $(".epermit_date_range").addClass("hidden");
                $(".license_establishment_container").addClass("hidden");
                $(".permit_tbl").find("tbody").empty();
                $(".permit_tbl").addClass("hidden");

                $(".subvenue_container").removeClass("hidden");

            }
            else {

                    $(".epermit_searched_establishment").html("<p>No establishment selected</p>");
                    $(".selected_establishments_epermits").html("");
                    $(".admin_selected_permits_container").html("");

                    $(".epermit_establishments").addClass("hidden");
                    $(".subvenue_container").addClass("hidden");
                    $(".license_establishments").removeClass("hidden");
                    $(".epermit_date_range").addClass("hidden");
                    $(".license_establishment_container").removeClass("hidden");
                    $(".permit_tbl").find("tbody").empty();
                    $(".permit_tbl").addClass("hidden");
            }
        })

        $('.ajax-activity-filter').select2({
            placeholder: "Select Activity Code",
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
                    $.each(data.data, function(index, item){
                        results.push({
                            id: item.id,
                            text: item.text
                        });
                    });
                    return {
                        results: results
                    };
                }
            }
        });

        
        $(".task_date_range").bind("change, blur", function () {
            checkForInspectorAvailability();
         })

        $("#inspector_id").bind("change", function () {
            checkForInspectorAvailability();
        })

        $('.ins_shift').each(function(){
            if($(this).is(":checked"))
            {
                shift_ids+=$(this).val()+",";
            }
        })
        shift_ids = shift_ids.substring(0, shift_ids.length - 1);

        $('.add_co_btn').bind("click", function () {
            $('.co_ins_container').removeClass("hidden");
            $(this).addClass("hidden");
            $(".remove_co_btn").removeClass("hidden")
        })

        $('.remove_co_btn').bind("click", function () {
            $(".ajax-co-inspector-filter").select2("val", "");
            $('.co_ins_container').addClass("hidden");
            $(this).addClass("hidden");
            $(".add_co_btn").removeClass("hidden")
            checkForInspectorAvailability();
        })

        $('#coinspector').select2();


        $('.ajax-co-inspector-filter').select2({
            placeholder: "Select Co-Inspector",
            allowClear: true,
            multiple:true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/inspector/getInspectorsByShift/",
                dataType: 'json',
                quietMillis: 100,
                data: function (term) {
                    return {
                        query: term,
                        id: $('#inspector_id').val(),
                        shift_ids: shift_ids,
                        csrf_dtcm_token:csrf_token
                    };
                },
                results: function (data) {

                    var results = [];
                    $.each(data.data, function(index, item){
                        results.push({
                            id: item.id,
                            text: item.first_name
                        });
                    });
                    return {
                        results: results
                    };


                }
            }
        });

        $('.ajax-co-inspector-filter').on("change.select2", function(e) {
            checkForInspectorAvailability();
        });

        $('#datetimepicker8').datetimepicker({ format:'DD/MM/YYYY', useCurrent: false });
        $('#datetimepicker9').datetimepicker({
            format:'DD/MM/YYYY',
            useCurrent: false,//Important! See issue #1075
            minDate: moment().subtract(1,'d')
        });

        $('#datetimepicker6').datetimepicker({ format:'YYYY-MM-DD h A'});
        $('#datetimepicker7').datetimepicker({
            format:'YYYY-MM-DD h A',
            useCurrent: false //Important! See issue #1075
        });

        $('#datetimepicker7').data("DateTimePicker").minDate('<?php echo date('Y-m-d H:i A', (time()+3600))?>');
        $('#datetimepicker6').data("DateTimePicker").minDate('<?php echo date('Y-m-d H:i A', time())?>');

        $("#datetimepicker6").on("dp.change", function (e) {
            $('#submit_form').formValidation('revalidateField', 'start_date_time');
            var d  = new Date(e.date);
            d.setHours(d.getHours()+1);

            $('#datetimepicker7').data("DateTimePicker").minDate(d);
        });

        $("#datetimepicker7").on("dp.change", function (e) {
            $('#submit_form').formValidation('revalidateField', 'due_date');
            $('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
        });

        //epermit start and end date

        /*$("#datetimepicker8").on("dp.change", function (e) {
            $('#epermit_adv_est_search').formValidation('revalidateField', 'start_date_time');
            var d  = new Date(e.date);
            d.setHours(d.getHours()+1);

            $('#datetimepicker9').data("DateTimePicker").minDate(d);
        });

        $("#datetimepicker9").on("dp.change", function (e) {
            $('#epermit_adv_est_search').formValidation('revalidateField', 'due_date');
            $('#datetimepicker8').data("DateTimePicker").maxDate(e.date);
        });*/

        $("#datetimepicker8").on("dp.change", function (e) {
            $('#epermit_adv_est_search').formValidation('revalidateField', 'permit_start_date');
            var d  = new Date(e.date);
            $('#datetimepicker9').data("DateTimePicker").minDate(d);
        });

        $("#datetimepicker9").on("dp.change", function (e) {
            $('#epermit_adv_est_search').formValidation('revalidateField', 'permit_expire_date');
            $('#datetimepicker8').data("DateTimePicker").maxDate(e.date);
        });

        $('#submit_form').formValidation({

        message: 'This value is not valid',
        icon: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {
            inspector_id: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("label_t_v1")?>'
                    }
                }
            },
            category_id: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("label_t_v2")?>'
                    }
                }
            },
            start_date_time: {
                row: '.col-sm-4',
                excluded: false,
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("label_t_v3")?>'
                    },
                }
            },
            due_date: {
                row: '.col-sm-4',
                excluded: false,
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("label_t_v4")?>'
                    },
                }
            }




        }
    }).on('err.form.fv', function(e) {
            if($(".type_selection").val() =="epermit"){

                if($(".permit_tbl  > tbody > tr").length  == 0)
                {
                    $('.show_permi_no_msg').removeClass("hidden");
                    $('#save').removeClass("disabled");
                    $('#save').attr("disabled", false);
                    e.preventDefault();
                }

            }
            else if($(".type_selection").val() =="subvenue"){

                if($(".subvenue_tables  > tbody > tr").length  == 0 )
                {
                    $('#subvenue-error').removeClass("hidden");
                    $('#save').removeClass("disabled");
                    $('#save').attr("disabled", false);
                    e.preventDefault();
                }


            }
            else{

                if($('.selected_establishment li').length == 0)
                {
                    $('#shift_error').removeClass("hidden");
                    $('#save').removeClass("disabled");
                    $('#save').attr("disabled", false);
                    e.preventDefault();
                }

            }
        })
        .on('success.form.fv', function (e) {

           /* if($(".type_selection").val() =="epermit"){

                if($('.admin_selected_permits_container li').length == 0)
                {
                    $('#permit_error').removeClass("hidden");
                    $('#save').removeClass("disabled");
                    $('#save').attr("disabled", false);
                    e.preventDefault();
                }

            }else{

                if($('.selected_establishment li').length == 0)
                {
                    console.log("4");
                    $('#shift_error').removeClass("hidden");
                    $('#save').removeClass("disabled");
                    $('#save').attr("disabled", false);
                    e.preventDefault();
                }

            }*/

         /*  if($(".type_selection").val() =="general")
           {

               if($('.selected_establishment li').length == 0)
               {
                   $('#shift_error').removeClass("hidden");
                   $('#save').removeClass("disabled");
                   $('#save').attr("disabled", false);
                   e.preventDefault();
               }

           }*/

            if($(".type_selection").val() =="epermit"){

                if($(".permit_tbl  > tbody > tr").length  == 0)
                {
                    $('.show_permi_no_msg').removeClass("hidden");
                    $('#save').removeClass("disabled");
                    $('#save').attr("disabled", false);
                    e.preventDefault();
                }

            }
            else if($(".type_selection").val() =="subvenue"){

                if($(".subvenue_tables  > tbody > tr").length  == 0 )
                {
                    $('.subvenue-error').removeClass("hidden");
                    $('#save').removeClass("disabled");
                    $('#save').attr("disabled", false);
                    e.preventDefault();
                }


            }
            else{

                if($('.selected_establishment li').length == 0)
                {
                    $('#shift_error').removeClass("hidden");
                    $('#save').removeClass("disabled");
                    $('#save').attr("disabled", false);
                    e.preventDefault();
                }
            }

         });

        $('.add_more').bind('click', function () {
            add_more($(this));
        })

        $('.remove_more').bind('click', function(){
            remove_ele($(this));
        })


        $('.t-category').bind('change', function () {
            var val = $(this).val();
            if (val != "") {
                var form_obj = $(this).parent().parent().next('.form-group');
                 var obj = $(this).parent().parent().next('.form-group').find('.ad-list')
                 var company_obj = $(form_obj).next('.main_cont').find('.ad-company');
                get_list_by_category_id(obj, val, company_obj);
            }
        })



        $('#epermit_adv_est_search').formValidation({
            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                permit_category: {
                    validators: {
                        notEmpty: {
                            message: 'Category is required'
                        }
                    }
                },
                permit_start_date: {
                    validators: {
                        notEmpty: {
                            message: 'Start date is required'
                        }
                    }
                },permit_expire_date: {
                    validators: {
                        notEmpty: {
                            message: 'Expiry date is required'
                        }


                    }
                },est_license_no: {
                    enabled: false,
                    validators: {
                        notEmpty: {
                            message: 'License no or establishment title or address is required'
                        }


                    }
                },est_title: {
                    enabled: false,
                    validators: {
                        notEmpty: {
                            message: 'License no or establishment title or address is required'
                        }


                    }
                },est_address: {
                    enabled: false,
                    validators: {
                        notEmpty: {
                            message: 'License no or establishment title or address is required'
                        }


                    }
                },
                searchEstablishments: {
                    // All the email address field have emailAddress class
                    selector: '.estFields',
                    validators: {
                        callback: {
                            message: ' ',
                            callback: function(value, validator, $field) {
                                var isEmpty = true,
                                    // Get the list of fields
                                    $fields = validator.getFieldElements('searchEstablishments');
                                //console.log($fields);
                                for (var i = 0; i < $fields.length; i++) {
                                    if ($fields.eq(i).val() !== '') {
                                        isEmpty = false;
                                        break;
                                    }
                                }

                                if (!isEmpty) {
                                     validator.updateStatus('searchEstablishments', validator.STATUS_VALID, 'callback');
                                    return true;
                                }

                                return false;
                            }
                        },
                        searchEstablishments: {
                            message: ' '
                        }
                    }
                }


            }
        }).on('err.field.fv', function(e, data) {

                console.log("yes here too");
                var messages = data.fv.getMessages(data.element);
                var show_single_msg = false;
                for (var i in messages) {

                    if(messages[i] == " ")
                    {
                        show_single_msg =  true;
                        break;
                    }
                }
                if(show_single_msg)
                {
                    $(".permit_search_error_msg").html("<p>Please enter License Number/Establishment Name/Establishment Address.</p>");
                    $(".permit_search_error_msg").removeClass("hidden");
                }
            }).on('success.form.fv', function (e) {
            $(".permit_search_error_msg").addClass("hidden");
            e.preventDefault();
            getPermitAdvSearchedCompanies();
        });

        $('#adv_est_search').formValidation({
            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                searchEstablishmentsFields: {
                    // All the email address field have emailAddress class
                    selector: '.estSearchFields',
                    validators: {
                        callback: {
                            message: ' ',
                            callback: function(value, validator, $field) {
                                var isEmpty = true,
                                    // Get the list of fields
                                    $fields = validator.getFieldElements('searchEstablishmentsFields');
                                //console.log($fields);
                                for (var i = 0; i < $fields.length; i++) {
                                    if ($fields.eq(i).val() !== '') {
                                        isEmpty = false;
                                        break;
                                    }
                                }

                                if (!isEmpty) {
                                     validator.updateStatus('searchEstablishmentsFields', validator.STATUS_VALID, 'callback');
                                    return true;
                                }

                                return false;
                            }
                        },
                        searchEstablishmentsFields: {
                            message: ' '
                        }
                    }
                }


            }
        })
            .on('err.field.fv', function(e, data) {


                var messages = data.fv.getMessages(data.element);
                var show_single_msg = false;
                for (var i in messages) {

                    if(messages[i] == " ")
                    {
                        show_single_msg =  true;
                        break;
                    }
                }
                if(show_single_msg)
                {
                    $(".search_error_msg").html("<p>Please enter License Number/Establishment Name/Establishment Address.</p>");
                    $(".search_error_msg").removeClass("hidden");
                }
             })
            .on('success.form.fv', function (e) {
                $(".search_error_msg").addClass("hidden");
            e.preventDefault();
            getAdvSearchedCompanies();
        });


        //subvenue form validation function

        $('#adv_subvenue_search').formValidation({
            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                subvenueSearchEstablishmentsFields: {
                    // All the email address field have emailAddress class
                    selector: '.subVenueestSearchFields',
                    validators: {
                        callback: {
                            message: ' ',
                            callback: function(value, validator, $field) {
                                var isEmpty = true,
                                    // Get the list of fields
                                    $fields = validator.getFieldElements('subvenueSearchEstablishmentsFields');

                                console.log($fields);
                                //console.log($fields);
                                for (var i = 0; i < $fields.length; i++) {
                                    if ($fields.eq(i).val() !== '') {
                                        isEmpty = false;
                                        break;
                                    }
                                }
                                if (!isEmpty) {
                                     validator.updateStatus('subvenueSearchEstablishmentsFields', validator.STATUS_VALID, 'callback');
                                    return true;
                                }

                                return false;
                            }
                        },
                        subvenueSearchEstablishmentsFields: {
                            message: ' '
                        }
                    }
                }


            }
        })
            .on('err.field.fv', function(e, data) {

                var messages = data.fv.getMessages(data.element);
                var show_single_msg = false;
                for (var i in messages) {

                    if(messages[i] == " ")
                    {
                        show_single_msg =  true;
                        break;
                    }
                }
                if(show_single_msg)
                {
                    $(".subvenue_search_error_msg").html("<p>Please enter License Number/Establishment Name/Establishment Address.</p>");
                    $(".subvenue_search_error_msg").removeClass("hidden");
                }
             })
            .on('success.form.fv', function (e) {
                $(".subvenue_search_error_msg").addClass("hidden");
            e.preventDefault();

                getAdvSearchedCompaniesForSubvenue();
        });



});

    function add_more(obj) {
        var container = $(obj).closest('.main_cont').clone();
        $(obj).closest('.main_cont').find('.add_more').addClass('hide');
        $(obj).closest('.main_cont').find('.remove_more').removeClass('hide');

        container.find('#company_id').val("");
        container.find('#type_id').val("");
        container.find('#inspector_id').val("");
        container.find('.add_more').bind('click', function () {
            add_more($(this));
        })

        container.find('.remove_more').bind('click', function () {
            remove_ele($(this));
        })



        container.find('.t-category').bind('change', function () {
            var val = $(this).val();
            if (val != "") {
                var form_obj = $(this).parent().parent().next('.form-group');
                var obj = $(this).parent().parent().next('.form-group').find('.ad-list')
                var company_obj = $(form_obj).next('.main_cont').find('.ad-company');
                get_list_by_category_id(obj, val, company_obj);

                get_list_by_category_id(obj, val);
            }
        })

        $('.main_cont:last').after(container)
        avoid_hash();
    }

    function   remove_ele(obj)
    {
        $(obj).closest('.main_cont').remove();
    }







</script>