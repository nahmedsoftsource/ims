<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('change_password')?></h1>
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

                            <div class="col-sm-6 col-md-push-3">
                                <div class='alert  hidden change_pass_msg'></div>
                            </div>
                            <br clear="all">
                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="#" data-fv-addons="mandatoryIcon"
                                  data-fv-addons-mandatoryicon-icon="glyphicon glyphicon-asterisk">
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">




                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('new_password')?></label>
                                        <div class="col-sm-4">
                                            <input  type="password"  autocomplete="off" class="form-control" name="password" id="password" value="">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('confirm_password')?></label>
                                        <div class="col-sm-4">
                                            <input  type="password"  autocomplete="off" class="form-control" name="confirm_password" id="confirm_password" value="">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="hidden" name="admin_id" id="admin_id" value="<?php echo $admin_id?>">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang('change_password')?>">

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
            if (value.length < 8) {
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


            password: {
                validators: {
                    stringLength: {
                        min: 3,
                        max: 29,
                        message: 'The password must be more than 2 and less than 30 characters long'
                    },
                    notEmpty: {
                        message: 'The password is required'
                    },
                    securePassword: {
                        message: 'The password is not valid'
                    }
                }
            },
            confirm_password: {
                validators: {
                    notEmpty: {
                        message: 'The confirm password is required'
                    },
                    identical: {
                        field: 'password',
                        message: 'The password and its confirm are not the same'
                    }
                }
            }
        }
    }).on('success.form.fv', function (e) {
        e.preventDefault();
        changeAdminPassword();
    });
});
</script>