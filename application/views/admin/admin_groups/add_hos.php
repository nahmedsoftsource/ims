<div id="wrapper">

    <!-- Navigation -->
    <?php echo (isset($left_navigation))?$left_navigation:""; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('add_hos')?></h1>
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
                            <?php
                            if ($this->session->flashdata("success") !== FALSE) {
                                $group_id  = $this->session->flashdata("group_id");
                                ?>
                                <div class='alert alert-success'><?php echo $this->session->flashdata("success") ?> </div>
                            <?php
                            }

                                if (isset($response) && $response == "error") {
                                    echo "<div class= 'alert alert-danger ' >" . $msg . "</div>";
                                }
                                ?>
                            </div>
                            <br clear="all">
                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/group_hos/add_hos" data-fv-addons="mandatoryIcon"
                                  data-fv-addons-mandatoryicon-icon="glyphicon glyphicon-asterisk">
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('name')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="name" id="name" value="<?php echo (isset($data["name"]))?$data["name"]:""?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('username')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="username" id="username" value="<?php echo (isset($data["username"]))?$data["username"]:""?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('password')?></label>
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
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('hos_id')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="hos_id" id="hos_id" value="">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('cont_number')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="contact_no" id="contact_no" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('office_cont_number')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="office_cont_no" id="office_cont_no" value="">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('email')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="email" id="email" value="">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('group')?></label>
                                        <div class="col-sm-4">
                                            <select name="group_id" id="group_id" class="form-control">
                                                <option value="">Select Group</option>
                                                <?php
                                                if(isset($groups) && is_array($groups) && count($groups) > 0)
                                                {
                                                    foreach ($groups as $group){
                                                        ?><option value="<?php echo $group["id"]?>"><?php echo $group["group_name"]?></option> <?php
                                                    }
                                                }

                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">

                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang('add_new_hos')?>">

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

            name: {
                message: 'The name is required',
                validators: {
                    notEmpty: {
                        message: 'The name is required'
                    },
                    stringLength: {
                        min: 3,
                       message: 'The name must be more than 2 characters long'
                    },
                    regexp: {
                        regexp: /^[a-zA-Z ]+$/,
                        message: 'The username can only consist of alphabetical'
                    }

                }
            },
            username: {
                message: '<?php echo lang("label_ins_uname_v1")?>',
                validators: {
                    notEmpty: {
                        message: 'The username is required'
                    },
                    stringLength: {
                        min: 3,
                        max: 29,
                        message: 'The username must be more than 2 and less than 30 characters long'
                    },
                    regexp: {
                        regexp: /^[a-zA-Z0-9_\.]+$/,
                        message: 'The username can only consist of alphabetical, number, dot and underscore'
                    },
                    remote: {
                        message: 'The Username already exist',
                        url: '<?php echo base_url()?>admin/group_hos/validateUserName',
                        type: 'POST',
                        data:{
                            csrf_dtcm_token:"<?php echo $this->security->get_csrf_hash();?>"
                        }
                    }
                }
            },
            password: {
                validators: {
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
                        message: 'The new password and confirm password should be match/same'
                    }
                }
            },
            group_id: {
                validators: {
                    notEmpty: {
                        message: 'The HOS group is required'
                    }

                }
            },
            hos_id: {
                validators: {
                    notEmpty: {
                        message: 'The HOS ID is required'
                    }

                }
            }





        }
    });
});
</script>