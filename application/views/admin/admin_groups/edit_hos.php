<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('update_hos')?></h1>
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
                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/group_hos/edit_hos" data-fv-addons="mandatoryIcon"
                                  data-fv-addons-mandatoryicon-icon="glyphicon glyphicon-asterisk">
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('name')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="name" id="name" value="<?php echo (isset($data["full_name"]))?$data["full_name"]:""?>">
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
                                            <input  type="text"  autocomplete="off" class="form-control" name="hos_id" id="hos_id" value="<?php echo (isset($data["hos_id"]))?$data["hos_id"]:""?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('cont_number')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="contact_no" id="contact_no" value="<?php echo (isset($data["mobile_no"]))?$data["mobile_no"]:""?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('office_cont_number')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="office_cont_no" id="office_cont_no" value="<?php echo (isset($data["office_no"]))?$data["office_no"]:""?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('email')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="email" id="email" value="<?php echo (isset($data["email"]))?$data["email"]:""?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('group')?></label>
                                        <div class="col-sm-4">
                                            <select name="group_id" id="group_id" class="form-control">
                                                <option value="">Select Group</option>
                                                <?php
                                                if(isset($groups) && is_array($groups))
                                                {
                                                    foreach ($groups as $group){
                                                        ?><option value="<?php echo $group["id"]?>" <?php echo ($group["id"]==$data["group_id"])?"selected":""?>><?php echo $group["group_name"]?></option> <?php
                                                    }
                                                }

                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('status')?></label>
                                        <div class="col-sm-4">
                                            <select name="is_active" id="is_active" class="form-control">
                                                <option value=""><?php echo lang("select_status")?></option>
                                                <option value="1" <?php echo ($data["is_active"]=="1")?"selected":""?>><?php echo lang("active")?></option>
                                                <option value="0" <?php echo ($data["is_active"]=="0")?"selected":""?>><?php echo lang("inactive")?></option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">

                                            <input type="hidden" name="id" value="<?php echo $data["id"]?>">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang('update_hos')?>">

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
                            "id":"<?php echo $data["id"]?>", csrf_dtcm_token:"<?php echo $this->security->get_csrf_hash();?>"
                        }
                    }
                }
            },
            password: {
                validators: {
                    securePassword: {
                        message: 'The password is not valid'
                    }

                }
            },
            confirm_password: {
                validators: {

                    identical: {
                        field: 'password',
                        message: 'The password and its confirm are not the same'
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