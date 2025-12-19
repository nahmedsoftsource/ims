<?php

$ins_type = (isset($data["permit_ID"]) && $data["permit_ID"]!="" )?"epermit":"general";
$listID = (isset($data["list_id"]) && $data["list_id"]!="")?$data["list_id"]:"";
?>
<style>
    .modal-dialog{
        width:70% !important;
    }
.additional_note{
    color: red;
    }

</style>
<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_t_edit_task')?></h1>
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
                        <div class="col-md-12 column">

                            <?php
                            if ($this->session->flashdata("success") !== FALSE) {
                                echo "<div  class='alert alert-success'>" . $this->session->flashdata("success") . "</div>";
                            }

                            if (isset($response) && $response == "error") {
                                echo "<div class= 'alert alert-danger ' >" . $msg . "</div>";
                            }
                            ?>

                            <form role="form" id="submit_form" name="submit_form"  class="form-horizontal" method="post" action="<?php echo base_url()?>admin/task/edit_task/<?php echo $data['id'] ?>" >
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_shift')?></label>
                                        <div class="col-sm-4">
                                            <?php
                                            foreach($groups as $group)
                                            {
                                                ?><label class="checkbox-inline"><input type="checkbox"   value="<?php echo $group['id']?>" class="ins_shift"  checked  data-type="task"> <?php echo $group['group_name']?></label><?php
                                            }
                                            ?>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_ins_name')?></label>
                                        <div class="col-sm-4">
                                            <select name="inspector_id" id="inspector_id" class="form-control inspectors_dropdown">
                                                <option value=""><?php echo lang('label_t_sel_ins')?></option>
                                                <?php
                                                foreach($inspectors as $inspector)
                                                {
                                                    ?>
                                                    <option value="<?php echo $inspector['id']?>" <?php if($inspector['id'] == $inspectorID){ echo "selected"; }?>><?php echo $inspector['name']?> </option>
                                                    <?php
                                                }
                                                ?>

                                            </select>
                                        </div>

                                        <div class="col-sm-3">
                                            <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin"></span>
                                            <a href="#" class="btn btn-success btn-outline add_co_btn" ><i class="fa fa-plus"></i> <?php echo lang('label_t_add_co_ins')?></a>
                                            <a href="#" class="btn btn-danger btn-outline remove_co_btn hidden" ><i class="fa fa-minus"></i> <?php echo lang('label_t_remove_co_ins')?></a>

                                        </div>

                                    </div>
                                    <?php
                                    $auditor_class = "";


                                    if($data['inspection_type']=="single-task")
                                    {
                                        $auditor_class = "hidden";
                                    }
                                    ?>
                                    <div class="form-group co_ins_container <?php echo $auditor_class?>">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_task_aud_name')?></label>
                                        <div class="col-sm-4">
                                            <select name="coinspector[]" id="coinspector" class=" inspectors_dropdown" multiple >
                                                <option value=""><?php echo lang('label_t_sel_task_auditor')?></option>
                                                <?php
                                                foreach($inspectors as $coinspector)
                                                {
                                                    ?>
                                                    <option value="<?php echo $coinspector['id']?>"  <?php if( in_array($coinspector['id'], $assignedInspectors)){ echo "selected"; }?>><?php echo $coinspector['name']?> </option>
                                                    <?php
                                                }
                                                ?>

                                            </select>
                                        </div>
                                    </div>

											<?php 
											if( $data["record_id"] > 0)
											{
											    if($data["record_type"] == "classification_unit")
											    {
											        ?>
											         <div class="form-group">
                                                    <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_cat')?></label>
                                                    <div class="col-sm-4">
                                                     <input type="hidden" id="category_id" name="category_id" value=""/>
                                                       <input type="text" class="form-control" value="<?php echo lang("hh_classification_task")?>" disabled>
                                                    </div>
                                                </div>
                                                
											        <?php 
											    }else {
											        ?>
											        <div class="form-group">
                                                    <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_cat')?></label>
                                                    <div class="col-sm-4">
                                                     <input type="hidden" id="category_id" name="category_id" value=""/>
                                                       <input type="text" class="form-control" value="<?php echo lang("hh_operator_task")?>" disabled> 
                                                    </div>
                                                </div>
											        <?php 
											        
											    }
											}else if( $data["subvenu_verification_id"] > 0 )
											{
											    ?>
											        <div class="form-group">
                                                    <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_cat')?></label>
                                                    <div class="col-sm-4">
                                                     <input type="hidden" id="category_id" name="category_id" value=""/>
                                                      <input type="text" class="form-control" value="<?php echo lang("subvenue_verification")?>" disabled> 
                                                       
                                                    </div>
                                                </div>
											        <?php 
											}else {
											    ?>
											     <div class="form-group">
                                                    <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_cat')?></label>
                                                    <div class="col-sm-4">
                                                        <select id="category_id" name="category_id" class="form-control ">
            
                                                            <?php
            
                                                            foreach($categories as $category)
                                                            {
                                                                ?>
                                                                <option value="<?php echo $category['id']?>" <?php if($category['id'] == $data['category_id']){ echo "selected"; }?> <?php echo (($listID==16 || $listID==17) && $category['id'] != $data['category_id']  && $is_package_task=="yes")?"disabled":""; ?>><?php echo $category['type_name']?> </option>
                                                                <?php
                                                            }
                                                            ?>
            
                                                        </select>
                                                    </div>
                                                </div>
                                    
											    <?php 
											}
											?>

                                   
									<?php 
									if( $data["record_type"] == "" &&  $data["subvenu_verification_id"] == "")
									{
									    
									    ?>
									    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_address')?></label>
                                        <div class="col-sm-4">
                                            <input type="text" id="address" value="" class="form-control company_address_txt">
                                        </div>
                                        <div class="col-sm-3">
                                            <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate est-loader hidden spin"></span>
                                            <a href="#" data-toggle="modal" data-target="#establishmentModal" class="btn btn-success btn-outline search_est_btn"><i class="fa fa-search"></i> <?php echo lang('label_t_search')?></a>


                                        </div>
                                    </div>
									    <?php 
									    
									}
									?>
                                    

                                    <div class="form-group license_establishments <?php if($ins_type=="epermit"){ echo "hidden";}?>">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_company')?></label>
                                        <div class="col-sm-5 custom_establishment_container">
                                            <div class="form-group custom_establishment searched_establishment">
                                                <p>No Establishment</p>


                                            </div>
                                            <?php
                                            $estRemve =  "remove_est";
                                            
                                            if($data["record_id"] > 0  || $data["subvenu_verification_id"] > 0){
                                                
                                                $estRemve = "";
                                            }
                                            ?>
                                            <span id="shift_error"  class="hidden" style="color:#a94442;"><?php echo lang("label_t_v5")?></span>
                                            <div class="form-group custom_establishment selected_establishment_container">
                                                <ul class="list-unstyled selected_establishment">
                                                    <?php
                                                    if($ins_type=="general"){
                                                        ?> <li data-id="<?php echo $data['company_id']?>"><a href="#" class="<?php echo $estRemve?>" data-id="<?php echo $data['company_id']?>"><i class="fa fa-times"></i> </a>
                                                            <?php echo $data['company_name']?>
                                                            <input type="hidden" name="establishment_id[]" value="<?php echo $data['company_id']?>"></li>
                                                        <?php
                                                    }
                                                    ?>

                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- E-permit container-->
                                    <div class="epermit_establishments <?php if($ins_type=="general"){ echo "hidden";}?>">

                                        <div class="form-group">
                                            <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_company')?></label>
                                            <div class="col-sm-5 custom_establishment_container">
                                                <div class="form-group custom_establishment epermit_searched_establishment">
                                                    <p><?php echo lang("label_t_company")?></p>


                                                </div>

                                                <span id="permit_error"  class="hidden" style="color:#a94442;"><?php echo lang("label_t_v5")?></span>





                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_epermits')?></label>
                                            <div class="col-sm-5 custom_establishment_container">
                                                 <div class="form-group custom_establishment selected_epermit_container " >
                                                    <ul class="list-unstyled selected_establishments_epermits">

                                                    </ul>

                                                </div>




                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_selected_epermits')?></label>
                                            <div class="col-sm-5 custom_establishment_container">




                                                <div class="form-group custom_establishment selected_permits_by_admin " >
                                                    <ul class="list-unstyled admin_selected_permits_container">
                                                        <?php

                                                        if(isset($data["permit_detail"]) && is_array($data["permit_detail"])){
                                                           ?>
                                                            <li data-id="<?php echo $data["permit_detail"]["id"];?>"><a href="#" class="remove_select_epermit" data-id="<?php echo $data["permit_detail"]["id"];?>"><i class="fa fa-times"></i></a>
                                                                <input type="hidden" name="epermit_id[<?php echo $data["company_id"];?>]" value="<?php echo $data["permit_detail"]["id"];?>"> <?php echo $data["permit_detail"]["permitID"]." ".$data["permit_detail"]["permit_type"]?></li>
                                                            <?php
                                                        }
                                                        ?>

                                                    </ul>

                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                    <!-- E-permit container end-->




                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_type')?></label>
                                        <div class="col-sm-4">
                                            <select id="inspection_type_id" name="inspection_type_id" class="form-control ">

                                                <?php
                                                foreach($inspection_types as $inspection_type)
                                                {
                                                    ?>
                                                    <option value="<?php echo $inspection_type['id']?>"  <?php if($inspection_type['id']==$data['inspection_type_id']){ echo "selected"; }?>><?php echo $inspection_type['ins_type_name']?> </option>
                                                    <?php
                                                }
                                                ?>

                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_s_date')?></label>
                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker6'>
                                                <input type='text' class="form-control" id="start_date_time" name="start_date_time"  value="<?php echo $data['start_date_time']?>"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>

                                           <!-- <input type="text" name="start_date_time" id="start_date_time" value="<?php /*echo $data['start_date_time']*/?>" class="form-control date_time_txt">-->
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_due_date')?></label>
                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker7'>
                                                <input type='text' class="form-control" id="due_date" name="due_date" value="<?php echo $data['due_date']?>" />
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>

                                           <!-- <input type="text" name="due_date" id="due_date" value="<?php /*echo $data['due_date']*/?>" class="form-control date_time_txt">-->
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_notes')?></label>
                                        <div class="col-sm-4">
                                            <textarea name="task_notes" id="task_notes" class="form-control"><?php echo $data['task_notes']?></textarea>
                                        </div>
                                    </div>


<div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_additional_notes')?></label>
                                        <div class="col-sm-4">
                                            <textarea name="additional_notes" id="additional_notes" class="form-control"><?php echo $data['additional_notes']?></textarea>
                                            <small class="help-block additional_note" data-fv-validator="notEmpty" data-fv-for="inspector_id" data-fv-result="INVALID" style="">Note: Additional notes will be part of violation email</small>
                                        </div>
                                    </div>
                                     <hr>
                                     

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label"  for="form_type"><?php echo lang('label_t_priority') ?></label>

                                        <div class="col-sm-4">

                                            <select name="priority" id="priority" class="form-control">

                                                <option value="1" <?php if($data['priority']==1){ echo "selected" ; }?>><?php echo lang('label_t_low') ?></option>
                                                <option value="2" <?php if($data['priority']==2){ echo "selected" ; }?>><?php echo lang('label_t_medium') ?></option>
                                                <option value="3" <?php if($data['priority']==3){ echo "selected" ; }?>><?php echo lang('label_t_high') ?></option>

                                            </select>


                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="hidden" id="task_page" value="edit">
                                            <input type="hidden" id="inspection_category" name="inspection_category" value="<?php echo (isset($data["permit_ID"]) && $data["permit_ID"]!="" )?"epermit":"general";?>" class="type_selection">
                                            <input type="hidden" name="id" value="<?php echo $data['id']?>">
                                            <input type="submit" class="btn btn-primary assign_list_btn"
                                                   name="" id="save" value="<?php echo lang('label_t_update')?>">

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


<div class="modal " id="establishmentModal"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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
                                <input type="text"  name="est_license_no" id="est_license_no" value="" class="form-control search_company_by_license_no" placeholder="<?php echo lang('label_t_license_no')?>">
                            </div>
                            <div class="col-lg-3">
                                <input type="text"  name="est_title" id="est_title" value="" class="form-control search_company_by_license_no" placeholder="<?php echo lang('label_t_est_name')?>">
                            </div>
                            <div class="col-lg-3">
                                <input type="text"  name="est_address" id="est_address" value="" class="form-control search_company_by_license_no" placeholder="<?php echo lang('label_t_address')?>">
                            </div>

                            <div class="col-lg-3">
                                <input class="ajax-activity-filter" name="activity_code"  placeholder="<?php echo lang('nav_task_set_activitycode')?>">
                            </div>
                            <div class="col-lg-1" style="padding-left: 0px">
                                <a href="#"  class="btn btn-success  est_search_btn"> <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate search-est-loader hidden spin"></span> <?php echo lang('label_t_search')?></a>

                            </div>

                        </form>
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


                                    </tr>
                                    </thead>
                                    <tbody >
                                    <tr>
                                        <td colspan="3"></td>
                                        <td style="display: none;">1</td>
                                        <td  style="display: none;">1</td>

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


<script type="text/javascript">



    $(document).ready(function() {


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


        $('.add_co_btn').bind("click", function () {
            $('.co_ins_container').removeClass("hidden");
            $(this).addClass("hidden");
            $(".remove_co_btn").removeClass("hidden")
        })

        $('.remove_co_btn').bind("click", function () {
            $("#coinspector").select2("val", "");
            $('.co_ins_container').addClass("hidden");
            $(this).addClass("hidden");
            $(".add_co_btn").removeClass("hidden")
        })

        $('#coinspector').select2();

        // Generate a simple captcha

        //$('.date_time_txt').datetimepicker({ format:'YYYY-MM-DD h A'})
        //$('#company_id').multiselect();

        $('#datetimepicker6').datetimepicker({ format:'YYYY-MM-DD h A', useCurrent: false});
        $('#datetimepicker7').datetimepicker({
            format:'YYYY-MM-DD h A',
            useCurrent: false //Important! See issue #1075
        });


        $('#datetimepicker7').data("DateTimePicker").minDate('<?php echo date('Y-m-d H:i A', (time()+3600))?>');
        $('#datetimepicker6').data("DateTimePicker").minDate('<?php echo date('Y-m-d H:i A', time())?>');

        $("#datetimepicker6").on("dp.change", function (e) {
            var d  = new Date(e.date);
            d.setHours(d.getHours()+1);

            $('#datetimepicker7').data("DateTimePicker").minDate(d);
            $('#submit_form').formValidation('revalidateField', 'start_date_time');
        });
        $("#datetimepicker7").on("dp.change", function (e) {
            $('#submit_form').formValidation('revalidateField', 'due_date');
            $('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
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
            }).on('success.form.fv', function (e) {

            if($(".type_selection").val() =="epermit"){
                console.log($('.admin_selected_permits_container li').length)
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
                    $('#shift_error').removeClass("hidden");
                    $('#save').removeClass("disabled");
                    $('#save').attr("disabled", false);
                    e.preventDefault();
                }

            }
        });






    });

</script>