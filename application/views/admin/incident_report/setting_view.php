<style>

    .input-group-addon.primary {
        color: rgb(255, 255, 255);
        background-color: rgb(50, 118, 177);
        border-color: rgb(40, 94, 142);
    }
    .input-group-addon.success {
        color: rgb(255, 255, 255);
        background-color: rgb(92, 184, 92);
        border-color: rgb(76, 174, 76);
    }
    .input-group-addon.info {
        color: rgb(255, 255, 255);
        background-color: rgb(57, 179, 215);
        border-color: rgb(38, 154, 188);
    }
    .input-group-addon.warning {
        color: rgb(255, 255, 255);
        background-color: rgb(240, 173, 78);
        border-color: rgb(238, 162, 54);
    }
    .input-group-addon.danger {
        color: rgb(255, 255, 255);
        background-color: rgb(217, 83, 79);
        border-color: rgb(212, 63, 58);
    }

</style>
<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang("label_setting_head")?></h1>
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


                            <div  class='alert alert-success hidden setting_msg'></div>

                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/external_organization/add_organization/">
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">





                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang("label_setting_red")?></label>
                                        <div class="col-sm-3 ">
                                            <div class="input-group">
                                                <input  type="text"  autocomplete="off" class="form-control red" name="heigh" id="heigh" min="1" <?php if($pool_date!="" && $pool_date > 0){ echo 'max="'.$pool_date.'"'; }?> value="<?php if(isset($setting["heigh"])){ echo $setting["heigh"] ; }?>">
                                                <span class="input-group-addon danger"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang("label_setting_yellow")?></label>
                                        <div class="col-sm-3  ">
                                            <div class="input-group">
                                            <input  type="text"  autocomplete="off" class="form-control yellow" name="medium" id="medium" min="1" <?php if($pool_date!="" && $pool_date > 0){ echo 'max="'.$pool_date.'"'; }?> value="<?php if(isset($setting["medium"])){ echo $setting["medium"] ; }?>">
                                            <span class="input-group-addon warning"></span>

                                            </div>
                                            </div>
                                    </div>



                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang("label_setting_green")?></label>
                                        <div class="col-sm-3 ">
                                            <div class="input-group">
                                                <input   type="text"  autocomplete="off" class="form-control green" name="low" id="low"  min="1" <?php if($pool_date!="" && $pool_date > 0){ echo 'max="'.$pool_date.'"'; }?> value="<?php if(isset($setting["low"])){ echo $setting["low"] ; }?>">
                                                <span class="input-group-addon success"></span>
                                            </div>
                                        </div>

                                    </div>




                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-4">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang("save_setting")?>">
                                            <span class="text-danger hidden general-msg">No of days should not be same</span>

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
<script type="text/javascript">
    $(document).ready(function() {
        // Generate a simple captcha


        $('#submit_form').formValidation({
            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {

                low: {
                    row: '.col-sm-3',
                    validators: {
                        notEmpty: {
                            message: 'Value is required'
                        },
                        regexp: {
                            regexp: /^[0-9]+$/,
                            message: 'value should be numeric'
                        },
                        stringLength: {
                            min: 1,
                            <?php if($pool_date!="" && $pool_date >0){ ?>max: <?php echo $pool_date; ?>,<?php } ?>
                            message: 'Cycle duration should be greater than 1  and less than 365'
                        },
                        different: {
                            field: 'medium',
                            message: "Values can not be same"
                        }
                    }
                },
                medium: {
                    row: '.col-sm-3',
                    validators: {
                        notEmpty: {
                            message: 'Value is required'
                        },
                        regexp: {
                            regexp: /^[0-9]+$/,
                            message: 'value should be numeric'
                        },
                        stringLength: {
                            min: 1,
                            <?php if($pool_date!="" && $pool_date >0){ ?>max: <?php echo $pool_date; ?>,<?php } ?>
                            message: 'Cycle duration should be greater than 1  and less than 365'
                        },
                         different: {
                            field: 'heigh',
                           message: "Values can not be same"
                        }
                    }
                },
                heigh: {
                    row: '.col-sm-3',
                    validators: {
                        notEmpty: {
                            message: 'Value is required'
                        },
                        regexp: {
                            regexp: /^[0-9]+$/,
                            message: 'value should be numeric'
                        },
                        stringLength: {
                            min: 1,
                            <?php if($pool_date!="" && $pool_date >0){ ?>max: <?php echo $pool_date; ?>,<?php } ?>
                            message: 'Cycle duration should be greater than 1  and less than 365'
                        },
                        different: {
                            field: 'low',
                            message: "Values can not be same"
                        }
                    }
                }

            }
        }).on('success.form.fv', function (e) {

            var low =  parseInt($("#low").val());
            var medium =  parseInt($("#medium").val());
            var heigh  = parseInt($("#heigh").val());


           if(low==medium || low == heigh || medium == heigh )
           {
                $(".general-msg").removeClass("hidden");
               $('#save').removeClass("disabled");
               $('#save').attr("disabled", false);
               setTimeout(function () {
                   $(".general-msg").addClass("hidden");
               }, 2000)

           }else {

               $.ajax({
                   url: base_url + "admin/incident_report/saveIncidentSetting/",
                   type: "POST",
                   data: {low:low, medium:medium, heigh:heigh , csrf_dtcm_token:csrf_token },
                   success: function (data) {

                       if(data.response=="success")
                       {
                           $(".setting_msg").removeClass("hidden");
                           $(".setting_msg").html("Setting saved successfully")
                       }
                       else
                       {
                           var box = bootbox.alert("All parameters are mandatory!");
                           setTimeout(function() {
                               // be careful not to call box.hide() here, which will invoke jQuery's hide method
                               box.modal('hide');
                           }, 3000);
                       }
                       setTimeout(function () {
                           $(".setting_msg").addClass("hidden");
                       },3000);

                       $('#save').removeClass("disabled");
                       $('#save').attr("disabled", false);

                   },
                   error: function () {
                   }

               });

           }


            e.preventDefault();
         });
    });
</script>