<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_com_edit')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <?php echo lang('label_com_edit')?>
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

                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/company/edit_company/<?php echo $id;?>">
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                                <div class="form-group form_listing">


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_activity_code')?></label>
                                        <div class="col-sm-4">

                                            <select name="activity_code[]" id="activity_code" class="select2" multiple>

                                                <?php
                                                foreach ($activity_codes as $code) {
                                                    ?>
                                                    <option value="<?php echo $code['id'] ?>" <?php if(in_array($code["id"], $selected_ac)){ echo "selected"; }?>><?php echo $code['activity_name']."(".$code["activity_code"].")" ?></option><?php
                                                }
                                                ?>
                                            </select>

                                        </div>

                                    </div>


                                         <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_name_eng')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="company_name" id="company_name" value="<?php echo $data['company_name']?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_name_arabic')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="company_name_arabic" id="company_name_arabic" value="<?php echo $data['company_name_arabic']?>">
                                        </div>
                                    </div>


                                        <?php
                                        
                                        if(isset($data["establishment_type"]) && $data["establishment_type"]== "free_zone")
                                        {
                                            ?>
                                            
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label" for="form_type"><?php echo lang('freezone_zone_nme')?></label>
                                                <div class="col-sm-4">
                                                    <select class="select2" id="zone_id" name="zone_id">
                                                   		 <option value=""> <?php echo lang("freezone_zone_select")?></option>
                                                    	<?php 
                                                    	if(isset($freezone_zones) && is_array($freezone_zones) && count($freezone_zones) > 0)
                                                    	{
                                                    	   
                                                    	    foreach ($freezone_zones as $zone) {
                                                    	        ?>
                                                    				<option value="<?php echo $zone['id'] ?>" <?php if($zone["id"] ==$data["zone_id"] ){ echo "selected"; }?>><?php echo $zone['name'] ?></option><?php
                                                             }
                                                
                                                    	}
                                                    	?>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                             <div class="form-group">
                                                <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_license')?></label>
                                                <div class="col-sm-4">
                                                    <input  type="text"  autocomplete="off" class="form-control" name="license_info" id="license_info" value="<?php echo $data['license_info']?>">
                                                </div>
                                            </div>
        
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_lid')?></label>
        
        
                                                <div class="col-sm-4">
                                                    <div class='input-group date' id='datetimepicker6'>
                                                        <input type='text' class="form-control" id="license_issue_date" name="license_issue_date"  value="<?php echo $data["license_issue_date"]?>"/>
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
                                                        <input type='text' class="form-control" id="license_expire_date" name="license_expire_date"  value="<?php echo $data["license_expire_date"]?>"/>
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

                                           
                                           
                                            <?php 
                                        }
                                        ?>
                                  
									 <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_phone')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="phone_no" id="phone_no" value="<?php echo $data['phone_no']?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_email')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="email_address" id="email_address" value="<?php echo $data['email_address']?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_address')?></label>
                                        <div class="col-sm-4">
                                            <textarea class="form-control" name="address" id="address"><?php echo $data['address']?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_latitude')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="latitude" id="latitude" value="<?php echo $data['latitude']?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_com_longitude')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="longitude" id="longitude" value="<?php echo $data['longitude']?>">
                                        </div>
                                    </div>




                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="hidden" name="id" value="<?php echo $data['id']?>">
                                                 
                                                   
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang('label_save')?>">

                                        </div>
                                        <span id="shift_error"  class="hidden" style="color:#a94442;">Activity code is required!</span>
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
				email_address: {
                    row: '.col-sm-4',
                    validators: {
                        
                        remote: {
                            message: 'The email already exist',
                            url: '<?php echo base_url()?>admin/company/validateEmail',
                            type: 'POST',
                            data:{
                                id:<?php echo $data["id"]?>,
                                <?php echo  $this->security->get_csrf_token_name()?>:"<?php echo  $this->security->get_csrf_hash();?>"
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