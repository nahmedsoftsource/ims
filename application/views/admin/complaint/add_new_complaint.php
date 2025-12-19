<style>
    .custom-width-cls{
     width: 100%;
    }
    .help-block{
        color: red;
    }
</style>
<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('add_new_complaint') ?></h1>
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

                        <?php

                        if ($this->session->flashdata("success") !== FALSE) {
                            echo "<div  class='alert alert-success col-md-4 col-md-offset-4'>" . $this->session->flashdata("success") . "</div>";
                        }

                        if (isset($response) && $response == "error") {
                            echo "<div class= 'alert alert-danger col-md-4 col-md-offset-4 ' >" . $msg . "</div>";
                        }
                        ?>
                        <div class="col-md-12 column">
                            <form role="form" id="submit_form" name="submit_form"  class="form-horizontal" method="post" action="<?php echo base_url()?>admin/complaint/add_new_complaint" enctype="multipart/form-data"  >
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>


                                <div class="form-group form_listing">

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('complaint_type')?></label>
                                        <div class="col-sm-4">

                                            <select name="typeId" id="typeId" class="form-control" >
                                                <option value=""><?php echo lang("select_complaint_type")?></option>
                                                <?php
                                                foreach($complaint_types as $complaint_type){
                                                    ?><option value="<?php echo $complaint_type["id"]; ?>"><?php echo ($site_lang=="english")?$complaint_type["name"]:$complaint_type["name_arabic"]?></option> <?php
                                                }
                                                ?>
                                            </select>

                                        </div>

                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('unit_type')?></label>
                                        <div class="col-sm-4">

                                            <select name="unit_type" id="unit_type" class="form-control" >
                                                <option value=""><?php echo lang("select_unit_type")?></option>
                                               <option value="License"><?php echo lang("licensed")?></option>
                                               <option value="UnLicensed"><?php echo lang("un_licensed")?></option>
                                               <option value="Individual"><?php echo lang("individual")?></option>
                                            </select>

                                        </div>

                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('est_individual')?></label>
                                        <div class="col-sm-4  company_container">
                                            <input class="ajax-unit-filter selected-establishment" name="companyID"  id="companyID" placeholder="<?php echo lang('label_t_all_comp')?>">
                                            <small class="help-block hidden" data-fv-validator="notEmpty" data-fv-for="companyID" data-fv-result="INVALID" style="" id="shift_error"><?php echo lang("valid_est_error")?></small>

                                        </div>
                                        <div class="col-sm-4">
                                            <a href="#" class="add-new-est-btn hidden" ><?php echo lang("add_new_est")?></a>
                                            <a href="#" class="add-new-ind-btn hidden" ><?php echo lang("add_new_individual")?></a>
                                        </div>

                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('priority')?></label>
                                        <div class="col-sm-4">

                                            <select name="priority" id="priority" class="form-control" >
                                                <option value=""><?php echo lang("select_priority")?></option>
                                                <option value="High"><?php echo lang("high")?></option>
                                                <option value="Medium"><?php echo lang("medium")?></option>
                                                <option value="Low"><?php echo lang("low")?></option>
                                            </select>

                                        </div>

                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_hos')?></label>
                                        <div class="col-sm-4">

                                            <select name="hos_id"  id="hos_id" class="form-control " >
                                                <option value=""><?php echo lang('label_ins_sel_hos')?></option>
                                                <?php
                                                if(isset($hos_data) && is_array($hos_data))
                                                {
                                                    foreach ($hos_data as $hos_nspector) {
                                                        ?>
                                                        <option value="<?php echo $hos_nspector['id'] ?>" <?php if(isset($data['hos_id']) && $hos_nspector['id'] == $data['hos_id']){ echo "selected"; }?>><?php echo $hos_nspector['full_name'] ?></option><?php
                                                    }
                                                }

                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_section')?></label>
                                        <div class="col-sm-4">

                                            <select name="departmentId"  id="departmentId" class="form-control " >
                                                <option value=""><?php echo lang('label_section')?></option>
                                                <?php
                                                if(isset($complaint_sections) && is_array($complaint_sections))
                                                {
                                                    foreach ($complaint_sections as $section) {
                                                        ?>
                                                        <option value="<?php echo $section['id'] ?>" <?php if(isset($data['departmentId']) && $section['id'] == $data['departmentId']){ echo "selected"; }?>><?php echo $section['sectionName'] ?></option><?php
                                                    }
                                                }

                                                ?>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('note')?></label>
                                        <div class="col-sm-4">
                                            <textarea name="notes" id="notes" class="form-control"></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('ticket_number')?></label>
                                        <div class="col-sm-4">
                                            <input type="text" name="ticketId" id="ticketId" class="form-control">
                                        </div>
                                    </div>



                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_attachment')?></label>
                                        <div class="col-sm-4">

                                            <input type="file" name="attachment" id="attachment" >
                                        </div>
                                    </div>





                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-4">
                                            <input type="hidden" name="option"  id="option" value="">

                                            <a href="#" class="btn btn-warning  save-as-draft-btn"><?php echo lang('label_save_as_draft')?></a>


                                            <input type="submit" class="btn btn-primary pull-right"
                                                   name="" id="save" value="<?php echo lang('label_save')?>">

                                        </div>
                                        <!--<span id="shift_error"  class="hidden" style="color:#a94442;"></span>-->
                                    </div>


                                </div>
                            <?php echo form_close()?>
                           <!-- </form>-->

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



<div class="modal " id="addNewUnLicenseViewModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><?php echo lang('add_new_unlicense_est');?></h4>
                <div class="modal-body">
                    <div class="row clearfix">

                        <div class="alert alert-response-cls hidden"></div>

                        <form role="form" id="add_unlicnes_est_from" name="add_unlicnes_est_from" class="form-horizontal" method="post">

                            <div class="form-group">

                                <div class="form-group">
                                    <label class="col-sm-4 control-label" for="form_type"><?php echo lang('nav_task_set_activitycode');?></label>
                                    <div class="col-sm-6">
                                        <div class="input-group custom-width-cls" >
                                            <!--<input type="text" class="form-control unlicenseEstFields" id="est_name" name="est_name" value="">-->
                                            <!--<input class="ajax-activity-filter " name="activity_code"  placeholder="<?php /*echo lang('nav_task_set_activitycode')*/?>">-->
                                            <select class="form-control " id="activityId" name="activityId">
                                                <option value=""><?php echo lang("label_com_activity_code")?></option>
                                                <?php
                                                foreach($activity_codes as $activity_code){
                                                    ?><option value="<?php echo $activity_code["id"]; ?>"><?php echo ($site_lang=="english")?$activity_code["activity_name"]:$activity_code["activity_name_arabic"]?></option> <?php
                                                }
                                                ?>
                                            </select>


                                        </div>

                                        <!--<input type="text" name="start_date_time" id="start_date_time" value="" class="form-control date_time_txt">-->
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label class="col-sm-4 control-label" for="form_type"><?php echo lang('establishment_name');?></label>
                                    <div class="col-sm-6">
                                        <div class="input-group custom-width-cls" >
                                            <input type="text" class="form-control " id="est_name" name="est_name" value="">

                                        </div>

                                        <!--<input type="text" name="start_date_time" id="start_date_time" value="" class="form-control date_time_txt">-->
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label" for="form_type"><?php echo lang('establishment_name_arb');?></label>
                                    <div class="col-sm-6">
                                        <div class="input-group custom-width-cls"" >
                                            <input type="text" class="form-control " id="est_name_arb" name="est_name_arb" value="">

                                        </div>

                                        <!--<input type="text" name="start_date_time" id="start_date_time" value="" class="form-control date_time_txt">-->
                                    </div>
                                </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label" for="form_type"><?php echo lang('establishment_email');?></label>
                                <div class="col-sm-6">
                                    <div class="input-group custom-width-cls"" >
                                    <input type="text" class="form-control " id="est_email" name="est_email" value="">

                                </div>

                                <!--<input type="text" name="start_date_time" id="start_date_time" value="" class="form-control date_time_txt">-->
                                </div>
                             </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label" for="form_type"><?php echo lang('establishment_contact_no');?></label>
                                <div class="col-sm-6">
                                    <div class="input-group custom-width-cls"" >
                                    <input type="text" class="form-control " id="contact_no" name="contact_no" value="">

                                </div>

                                <!--<input type="text" name="start_date_time" id="start_date_time" value="" class="form-control date_time_txt">-->
                            </div>
                        </div>


                                <div class="form-group">
                                    <label class="col-sm-4 control-label" for="form_type"><?php echo lang('latitude');?></label>
                                    <div class="col-sm-6">
                                        <div class="input-group custom-width-cls"" >
                                            <input type="text" class="form-control " id="latitude" name="latitude" value="0">

                                        </div>

                                        <!--<input type="text" name="start_date_time" id="start_date_time" value="" class="form-control date_time_txt">-->
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-4 control-label" for="form_type"><?php echo lang('longitude');?></label>
                                    <div class="col-sm-6">
                                        <div class="input-group custom-width-cls"" >
                                            <input type="text" class="form-control " id="longitude" name="longitude" value="0">

                                        </div>

                                        <!--<input type="text" name="start_date_time" id="start_date_time" value="" class="form-control date_time_txt">-->
                                    </div>
                                </div>


                                <div class="form-group">
                                    <label class="col-sm-4 control-label" for="form_type"><?php echo lang("address")?></label>
                                    <div class="col-sm-6">
                                        <textarea name="address" id="address" class="form-control "></textarea>
                                    </div>
                                </div>



                                <div class="form-group">
                                    <label class="col-sm-4 control-label" for="form_type"></label>
                                    <div class="col-sm-2">
                                        <input type="submit" class="btn btn-success " value="<?php echo lang('add_est')?>">
                                        <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate register-est-loader hidden spin"></span>
                                        <!--<a href="#" class="btn btn-primary save-unlicensed-est"><span class="glyphicon glyphicon-refresh glyphicon-refresh-animate  save-est-spin hidden"></span> </span> Save</a>
-->

                                    </div>


                                </div>

                            </div>
                        </form>

                    </div>
                </div>
                <div class="modal-footer">


                    <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close');?></button>

                </div>
            </div>

        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->



<div class="modal " id="addNewIndividualModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><?php echo lang('add_new_individual');?></h4>
                <div class="modal-body">
                    <div class="row clearfix">

                        <div class="alert alert-ind-response-cls hidden"></div>

                        <form role="form" id="add_individual_from" name="add_individual_from" class="form-horizontal row" method="post">
                            <div class = "form-group">
                                <label for = "ind_name" class = "col-sm-4 control-label"><?php echo lang("ind_name")?></label>
                                <div class = "col-sm-6">
                                    <input type = "text" class = "form-control indFields" id = "ind_name" name = "ind_name" >
                                </div>
                            </div>
                            <div class = "form-group">
                                <label for = "ind_name_arb" class = "col-sm-4 control-label"><?php echo lang("ind_name_arb")?></label>
                                <div class = "col-sm-6">
                                    <input type = "text" class = "form-control indFields" id = "ind_name_arb" name="ind_name_arb" >
                                </div>
                            </div>
                            <div class = "form-group">
                                <label for = "ind_contact" class = "col-sm-4 control-label"><?php echo lang("ind_contact")?></label>
                                <div class = "col-sm-6">
                                    <input type = "text" class = "form-control " id = "ind_contact" name="ind_contact" >
                                </div>
                            </div>
                            <div class = "form-group">
                                <label for = "ind_email" class = "col-sm-4 control-label"><?php echo lang("ind_email")?></label>
                                <div class = "col-sm-6">
                                    <input type = "text" class = "form-control" id = "ind_email" name="ind_email" >
                                </div>
                            </div>

                            <div class = "form-group">
                                <label for = "ind_emirates_id" class = "col-sm-4 control-label"><?php echo lang("ind_emirates_id")?></label>
                                <div class = "col-sm-6">
                                    <input type = "text" class = "form-control" id = "ind_emirates_id" name="ind_emirates_id" >
                                </div>
                            </div>

                            <div class = "form-group">
                                <label for = "ind_license_no" class = "col-sm-4 control-label"><?php echo lang("ind_license_no")?></label>
                                <div class = "col-sm-6">
                                    <input type = "text" class = "form-control" id = "ind_license_no" name="ind_license_no" >
                                </div>
                            </div>

                            <div class = "form-group">
                                <label for = "ind_pass_no" class = "col-sm-4 control-label"><?php echo lang("ind_pass_no")?></label>
                                <div class = "col-sm-6">
                                    <input type = "text" class = "form-control" id = "ind_pass_no" name="ind_pass_no" >
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label" for="form_type"><?php echo lang('country');?></label>
                                <div class="col-sm-6">
                                    <div class="input-group custom-width-cls" >
                                        <!--<input type="text" class="form-control unlicenseEstFields" id="est_name" name="est_name" value="">-->
                                        <!--<input class="ajax-activity-filter " name="activity_code"  placeholder="<?php /*echo lang('nav_task_set_activitycode')*/?>">-->
                                        <select class="ind_license_no form-control" id="countryCode" name="countryCode">
                                            <option value=""><?php echo lang("select_country")?></option>
                                            <?php
                                            foreach($countries as $country){
                                                ?><option value="<?php echo $country["Code"]; ?>"><?php echo ($site_lang=="english")?$country["Name_EN"]:$country["Name_AR"]?></option> <?php
                                            }
                                            ?>
                                        </select>


                                    </div>

                                    <!--<input type="text" name="start_date_time" id="start_date_time" value="" class="form-control date_time_txt">-->
                                </div>
                            </div>


                            <div class = "form-group">
                                <label for = "ind_tcode" class = "col-sm-4 control-label"></label>
                                <div class = "col-sm-6">
                                    <input type="submit" class="btn btn-success " id="register-ind-btn" value="<?php echo lang('add_est')?>">
                                    <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate register-ind-loader hidden spin"></span>
                                </div>
                            </div>

                        </form>

</div>
</div>
<div class="modal-footer">


    <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close');?></button>

</div>
</div>

</div>
<!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<input type="hidden" id="select_either" value="<?php echo lang("select_either")?>">
<input type="hidden" id="select_country" value="<?php echo lang("select_country_error")?>">
<script type="text/javascript">


    $(document).ready(function() {

        $("#unit_type").bind("change", function(){
           var val = $(this).val();
           if(val == "UnLicensed")
           {
                $(".add-new-est-btn").removeClass("hidden");
                $(".add-new-ind-btn").addClass("hidden");
           }else if(val == "Individual")
           {
               $(".add-new-ind-btn").removeClass("hidden");
               $(".add-new-est-btn").addClass("hidden");
           }else {
               $(".add-new-ind-btn").addClass("hidden");
               $(".add-new-est-btn").addClass("hidden");
           }
        });

        $('.ajax-activity-filter').select2({
            placeholder: "<?php echo lang("label_com_activity_code")?>",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/complaint/searchActivityCodeByName/",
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

                    if(data.response == "success")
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

        $(".add-new-est-btn").bind("click", function(){
            $("#addNewUnLicenseViewModel").modal("show");
        });

        $(".add-new-ind-btn").bind("click", function(){
            $("#addNewIndividualModel").modal("show");
        });

        $(".save-as-draft-btn").bind("click", function ()
        {
            console.log("here");
            $("#option").val("save_as_draft");
            $("#save").trigger("click");

        });

        $('.select2').select2();

        $('.ajax-unit-filter').select2({
            placeholder: "<?php echo lang("select_est")?>",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/complaint/searchCompanyByName/",
                dataType: 'json',
                quietMillis: 100,
                data: function (term) {
                    return {
                        query: term,
                        unit_type: $("#unit_type").val(),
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

                       /* $("#save").attr("disabled", false);
                        $("#save").removeClass("disabled");*/
                        //$("#companyID").trigger("change");
                    }

                    return {
                        results: results
                    };
                }
            }
        });


        $('#submit_form').formValidation({
            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                submit_form: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Company name is required'
                        }
                    }
                },
                typeId: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Please select complaint type'
                        }
                    }
                },
                unit_type: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Please select unit type'
                        }
                    }
                },
                notes: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Notes are required'
                        }
                    }
                } ,
                priority: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Please select priority'
                        }
                    }
                }
            }
        });


        $('#add_unlicnes_est_from').formValidation({
            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                est_email: {
                    row: '.col-sm-4',
                    validators: {
                        regexp: {
                            regexp: '^[^@\\s]+@([^@\\s]+\\.)+[^@\\s]+$',
                            message: '<?php echo lang("label_ins_r_email_v1")?>'
                        }
                    }
                },
                est_name: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: '<?php echo lang("label_ins_uname_v2")?>'
                        },
                        regexp: {
                            regexp: /^[a-z\d\-_\s]+$/i,
                            message: '<?php echo lang("label_ins_uname_v4")?>'
                        },
                    }
                },
                address: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: '<?php echo lang("label_address_required")?>'
                        }

                    }
                },
                est_name_arb: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: '<?php echo lang("label_name_arabic")?>'
                        }

                    }
                },
                activityId: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: '<?php echo lang("label_activity_code_req")?>'
                        }

                    }
                },
                latitude: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: '<?php echo lang("label_only_numeric_value_allowed")?>'
                        }

                    }
                },
                longitude: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: '<?php echo lang("label_only_numeric_value_allowed")?>'
                        }

                    }
                },

                searchEstablishmentsFields: {
                    // All the email address field have emailAddress class
                    selector: '.unlicenseEstFields',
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

            .on('success.form.fv', function (e) {
                $(".search_error_msg").addClass("hidden");

                registerUnlicenedEstablishment();
                e.preventDefault();
            });


        $('#add_individual_from').formValidation({
            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                searchEstablishmentsFields: {
                    // All the email address field have emailAddress class
                    selector: '.indFields',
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

            .on('success.form.fv', function (e) {
                $(".search_error_msg").addClass("hidden");

                registerNewIndividual();
                e.preventDefault();
            });




    });
</script>