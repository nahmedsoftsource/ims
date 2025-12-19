<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_d_heading')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <?php echo lang('label_d_update_pass');?>
                    </div>
                    <br clear="all">

                    <div class="row clearfix">
                        <div class="col-md-12 column">

                            <div class="col-sm-6 col-md-push-3">
                                <div class="update-msg-box"></div>
                            </div>
                            <br clear="all">
                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="#" >

                                <div class="form-group form_listing">


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_d_old_pass')?></label>
                                        <div class="col-sm-4">
                                            <input  type="password"  autocomplete="off" class="form-control" name="old_password" id="old_password" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_d_new_pass')?></label>
                                        <div class="col-sm-4">
                                            <input  type="password"  autocomplete="off" class="form-control" name="new_password" id="new_password" value="">

                                          <!--  <div class="progress password-progress">
                                                <div id="strengthBar" class="progress-bar" role="progressbar" style="width: 0;"></div>
                                            </div>-->

                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_d_conf_pass')?></label>
                                        <div class="col-sm-4">
                                            <input  type="password"  autocomplete="off" class="form-control" name="confirm_password" id="confirm_password" value="">
                                        </div>
                                    </div>




                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang('label_d_update')?>">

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


    FormValidation.Validator.securePassword = {
        validate: function(validator, $field, options) {
            var value = $field.val();
            if (value === '') {
                return true;
            }

            // Check the password strength
            if (value.length < 12) {
                return {
                    valid: false,
                    message: 'The password must be 12 characters long'
                };
            }

            // The password doesn't contain any uppercase character
            if (value === value.toLowerCase()) {
                return {
                    valid: false,
                    message: 'The password must contain at least one upper case character'
                }
            }

            // The password doesn't contain any uppercase character
            if (value === value.toUpperCase()) {
                return {
                    valid: false,
                    message: 'The password must contain at least one lower case character'
                }
            }



            if (value.search(/[0-9]/) < 0) {
                return {
                    valid: false,
                    message: 'The password must contain at least one digit'
                }
            }

            if (value.search(/[~!@#$%^&*(),.?":{}|<>|;'_+]/) < 0) {
                return {
                    valid: false,
                    message: 'The password must contain at least one special character'
                }
            }



            return true;
        }
    };

    $('#submit_form').formValidation({
        message: 'This value is not valid',
        icon: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {

            old_password: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Old Password is required'
                    }
                }
            },
            new_password: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Password is required'
                    },
                    securePassword: {
                        message: 'The password is not valid'
                    }
                }
            },
            confirm_password: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Confirm Password is required'
                    },
                    identical: {
                        field: 'new_password',
                        message: 'New password and confirm password should be same '
                    }
                }
            }



        }
    }).on('success.form.fv', function (e) {

        updateUserPassword();
        e.preventDefault();


    });;
});
</script>