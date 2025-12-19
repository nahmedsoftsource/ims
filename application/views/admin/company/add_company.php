<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_com_add')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <?php echo lang('label_com_add')?>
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

                            <?php

                            $hidden = array($csrf['name'] =>  $csrf['hash']);
                            $attributes = array('role' => 'form', 'id' => 'submit_form' , 'class'=>'submit_form form-horizontal');
                            echo form_open('admin/company/add_company', $attributes);?>
                            <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                           <!-- <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php /*echo base_url()*/?>admin/company/add_company">-->
                                <div class="form-group form_listing">

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_activity_code')?></label>
                                        <div class="col-sm-4">

                                            <select name="activity_code[]" id="activity_code" class="select2" multiple>

                                                <?php
                                                foreach ($activity_codes as $code) {
                                                 ?>
                                                    <option value="<?php echo $code['id'] ?>"><?php echo $code['activity_name']."(".$code["activity_code"].")" ?></option><?php
                                                }
                                                ?>
                                            </select>

                                        </div>

                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_name_eng')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="company_name" id="company_name" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_name_arabic')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="company_name_arabic" id="company_name_arabic" value="">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_license')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="license_info" id="license_info" value="">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_lid')?></label>


                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker6'>
                                                <input type='text' class="form-control" id="license_issue_date" name="license_issue_date"  value=""/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>


                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_led')?></label>
                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker7'>
                                                <input type='text' class="form-control" id="license_expire_date" name="license_expire_date" />
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>
                                            <!--<input type="text" name="due_date" id="due_date" value="" class="form-control date_time_txt">-->
                                        </div>

                                        <!--<div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control date_field" name="license_expire_date" id="license_expire_date" value="">
                                        </div>-->
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_landline')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="landline" id="landline" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_phone')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="phone_no" id="phone_no" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_email')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="email_address" id="email_address" value="">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_address')?></label>
                                        <div class="col-sm-4">
                                            <textarea class="form-control" name="address" id="address"></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_latitude')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="latitude" id="latitude" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_longitude')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="longitude" id="longitude" value="">
                                        </div>
                                    </div>



                                    <!--<div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">Earned Rating</label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="earned_rating" id="earned_rating" value="">
                                        </div>
                                    </div>-->




                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">


                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang('label_save')?>">

                                        </div>
                                        <span id="shift_error"  class="hidden" style="color:#a94442;">Activity code is required!</span>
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

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
             <div class="modal-dialog">
                 <div class="modal-content">
                     <div class="modal-header">
                         <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                         <h4 class="modal-title"><?php echo lang('label_area_add')?></h4>
                     </div>
                     <div class="modal-body">
                         <div  class='alert alert-success hidden group_msg'>Area added successfuly</div>


                            <div class="form-group">
                            <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_area_name')?></label>
                            <div class="col-sm-6">
                                <input  type="text"  autocomplete="off" class="form-control" name="area_name" id="area_name" value="">
                            </div>
                        </div>
                         <br clear="all">
                         <br clear="all">
                         <div class="form-group">
                                <label class="col-sm-4 control-label" for="form_type"></label>
                                <div class="col-sm-2">
                                  <a href="#" class="btn btn-primary add_area_btn"><?php echo lang('label_area_add')?></a>

                                </div>
                            </div>
                         <br clear="all">

                     </div>
                     <div class="modal-footer">
                         <button type="button"  class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
                     </div>
                 </div>
                 <!-- /.modal-content -->
             </div>
             <!-- /.modal-dialog -->
         </div>

<div class="modal fade" id="catModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog">
     <div class="modal-content">
         <div class="modal-header">
             <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
             <h4 class="modal-title"><?php echo lang('label_cat_add_com')?></h4>
         </div>
         <div class="modal-body">
             <div  class='alert alert-success hidden cat_msg'>Category added successfuly</div>


                <div class="form-group">
                <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_cat_name')?></label>
                <div class="col-sm-6">
                    <input  type="text"  autocomplete="off" class="form-control" name="category_name" id="category_name" value="">
                </div>
            </div>
             <br clear="all">
             <br clear="all">
             <div class="form-group">
                    <label class="col-sm-4 control-label" for="form_type"></label>
                    <div class="col-sm-2">
                      <a href="#" class="btn btn-primary add_cat_btn"><?php echo lang('label_cat_add')?></a>

                    </div>
                </div>
             <br clear="all">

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
        $('.select2').select2();
        // Generate a simple captcha


        $('#datetimepicker6').datetimepicker({ format:'YYYY-MM-DD'});
        $('#datetimepicker7').datetimepicker({
            format:'YYYY-MM-DD',
            useCurrent: false //Important! See issue #1075
        });


        $("#datetimepicker6").on("dp.change", function (e) {
            $('#datetimepicker7').data("DateTimePicker").minDate(e.date);
        });





        $('#submit_form').formValidation({
            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                company_name: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Company name is required'
                        }
                    }
                },
                license_info: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'License No is required'
                        },
                        remote: {
                            message: 'The License already exist',
                            url: '<?php echo base_url()?>admin/company/validateLicenseNo',
                           type: 'POST',
                            data:{
                                csrf_dtcm_token:"<?php echo $this->security->get_csrf_hash();?>"
                            }
                        }


                    }
                },
                license_issue_date: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'License issue date is required'
                        }
                    }
                },
                license_expire_date: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'License expire date is required'
                        }
                    }
                },
                landline: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Landline no is required'
                        }
                    }
                },
                email_address: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Email address is required'
                        },
                        remote: {
                        message: 'The email already exist',
                        url: '<?php echo base_url()?>admin/company/validateEmail',
                        type: 'POST',
                                data:{
                                    csrf_dtcm_token:"<?php echo $this->security->get_csrf_hash();?>"
                            }
                    }
                    }
                },
                address: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Company Address is required'
                        }
                    }
                },
                latitude: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Company latitude is required'
                        }
                    }
                },
                longitude: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Company longitude is required'
                        }
                    }
                }



            }
        }).on('success.form.fv', function (e) {

            if($('.select2').select2("val").length==0)
            {
                $('#shift_error').removeClass("hidden");
                $('#save').removeClass("disabled");
                $('#save').attr("disabled", false);
                e.preventDefault();
            }


        });
    });
</script>