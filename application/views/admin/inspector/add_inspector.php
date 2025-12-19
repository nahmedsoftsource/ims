
<div id="wrapper">

    <!-- Navigation -->
    <?php echo (isset($left_navigation))?$left_navigation:""; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_add_ins')?></h1>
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

                            <form role="form" id="inspector_form"  class="inspector_form form-horizontal" method="post" action="<?php echo base_url()?>admin/inspector/add_inspector" enctype="multipart/form-data" data-fv-addons="mandatoryIcon"
                                  data-fv-addons-mandatoryicon-icon="glyphicon glyphicon-asterisk">

                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                                <div class="form-group form_listing">

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_username')?></label>
                                        <div class="col-sm-4">
                                            <input type="text"  autocomplete="off"  class="form-control"  name="username" id="username" value="<?php  if(isset($data['username'])){ echo $data['username']; }?>">

                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_pass')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="password" id="password" value="<?php  if(isset($data['password'])){ echo $data['password']; }?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_fname')?></label>
                                        <div class="col-sm-4">
                                            <input class="form-control" name="first_name" id="first_name" value="<?php  if(isset($data['first_name'])){ echo $data['first_name']; }?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_email')?></label>
                                        <div class="col-sm-4">
                                            <input type="email"
                                               class="form-control" name="email" id="email" value="<?php  if(isset($data['email'])){ echo $data['email']; }?>">
                                        </div>
                                    </div>
                                    <!--<div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_ins_job')*/?></label>
                                        <div class="col-sm-4">
                                            <input  class="form-control" name="job" id="job" value="<?php /* if(isset($data['job'])){ echo $data['job']; }*/?>">
                                        </div>
                                    </div>-->
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_job')?></label>
                                        <div class="col-sm-4">

                                            <select name="job_id"  id="job_id" class="form-control " >
                                                <option value=""><?php echo lang('label_ins_sel_job')?></option>
                                                <?php
                                                foreach ($jobs as $job) {
                                                    ?>
                                                    <option value="<?php echo $job['id'] ?>" <?php if( isset($data['job_id'])  && $job['id'] ==$data['job_id']){ echo "selected";}?>><?php echo $job['jobTitle'] ?></option><?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>



                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_emp_id')?></label>
                                        <div class="col-sm-4">
                                            <input  class="form-control" name="employee_id" id="employee_id" value="<?php  if(isset($data['employee_id'])){ echo $data['employee_id']; }?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_contact')?></label>
                                        <div class="col-sm-4">
                                            <input type="text" class="form-control" name="contact_no" id="contact_no" value="<?php  if(isset($data['contact_no'])){ echo $data['contact_no']; }?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_address')?></label>
                                        <div class="col-sm-4">
                                        <textarea name="address" id="address" class="form-control"><?php  if(isset($data['address'])){ echo $data['address']; }?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_hos')?></label>
                                        <div class="col-sm-4">

                                            <select name="hos_id"  id="hos_id" class="form-control " >
                                                <option value=""><?php echo lang('label_ins_sel_hos')?></option>
                                                <?php
                                                foreach ($hos_data as $hos_nspector) {
                                                 ?>
                                                    <option value="<?php echo $hos_nspector['id'] ?>" <?php if(isset($data['hos_id']) && $hos_nspector['id'] == $data['hos_id']){ echo "selected"; }?>><?php echo $hos_nspector['full_name'] ?></option><?php
                                                }
                                                ?>
                                            </select>
                                          </div>
                                    </div>

                                    <!--<div class="form-group">
                                       <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_ins_role')*/?></label>
                                       <div class="col-sm-4">

                                           <select name="role_id"  id="role_id" class="form-control ">
                                              <option value="1"><?php /*echo lang('label_ins_role1')*/?></option>
                                              <option value="2"><?php /*echo lang('label_ins_role2')*/?></option>
                                           </select>
                                       </div>
                                   </div>-->


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_categoriesr')?></label>
                                        <div class="col-sm-4">

                                            <select name="categories[]"  id="category_id" class="multi-box " multiple>

                                                <?php
                                                foreach ($categories as $category) {
                                                 ?>
                                                    <option value="<?php echo $category['id'] ?>"><?php echo $category['type_name'] ?></option><?php
                                                }
                                                ?>
                                            </select>
                                            <span id="category_error"  class="hidden" style="color:#a94442;">Please select category.</span>




                                        </div>
                                    </div>

                                     <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_assigngroups')?></label>
                                        <div class="col-sm-4">

                                            <select name="group_id[]"  id="group_id" class="multi-box" multiple>

                                                <?php
                                                foreach ($groups as $group) {
                                                 ?>
                                                    <option value="<?php echo $group['id'] ?>" <?php if(isset($assigned_groups) && in_array($group['id'], $assigned_groups)){ echo "selected"; }?>><?php echo $group['group_name'] ?></option><?php
                                                }
                                                ?>
                                            </select>
                                           <!-- <a href="#" data-toggle="modal" data-target="#myModal"><?php /*echo lang('label_ins_add_group')*/?></a>-->
                                            <br>
                                            <span id="shift_error"  class="hidden" style="color:#a94442;">Please select shift</span>

                                        </div>
                                    </div>
									
									


                                    


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang('label_ins_save_ins')?>">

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

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
             <div class="modal-dialog">
                 <div class="modal-content">
                     <div class="modal-header">
                         <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                         <h4 class="modal-title"><?php echo lang('label_ins_add_group')?></h4>
                     </div>
                     <div class="modal-body">
                         <div  class='alert alert-success hidden group_msg'>Group added successfuly</div>

                         <div class="form-group">
                            <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_groupname')?></label>
                            <div class="col-sm-6">
                            <input type="text" name="group_name" id="group_name" value="" class="form-control">
                            </div>
                        </div>
                         <br clear="all">
                         <br clear="all">
                         <div class="form-group">
                                <label class="col-sm-4 control-label" for="form_type"></label>
                                <div class="col-sm-2">
                                  <a href="#" class="btn btn-primary add_group_btn"><?php echo lang('label_addgroup');?></a>

                                </div>
                            </div>
                         <br clear="all">

                     </div>
                     <div class="modal-footer">
                         <button type="button"  class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close') ?></button>
                     </div>
                 </div>
                 <!-- /.modal-content -->
             </div>
             <!-- /.modal-dialog -->
         </div>
         <!-- /.modal -->
<script type="text/javascript">
$(document).ready(function() {
    // Generate a simple captcha
    $('.multi-box').select2();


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


    $('#inspector_form').formValidation({
        message: 'This value is not valid',
        icon: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {
            first_name: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("label_ins_r_name")?>'
                    },
                    stringLength: {
                        min: 3,
                        message: 'The name must be more than 2 characters long'
                    },
                    regexp: {
                        regexp: /^[a-zA-Z0-9 ]+$/,
                        message: 'The name can only consist of alphanumeric'
                    }
                }
            },hos_id: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("label_ins__r_hos")?>'
                    }
                }
            }
            ,job_id: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("label_ins_r_job")?>'
                    }
                }
            },
            contact_no: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("label_ins_r_cont")?>'
                    },
                    stringLength: {
                        min: 8,
                        max: 14,
                        message: '<?php echo lang("label_ins_con_v1")?>'
                    },
                    regexp: {
                        regexp: /^[0-9]+$/,
                        message: '<?php echo lang("label_ins_r_con_v2")?>'
                    }
                }
            },
            employee_id: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("label_ins_r_emply_id")?>'
                    },
                    stringLength: {
                        min: 1,
                        max: 15,
                        message: '<?php echo lang("label_ins_emply_v1")?>'
                    },
                    regexp: {
                        regexp: /^[0-9]+$/,
                        message: '<?php echo lang("label_ins_r_con_v2")?>'
                    },
                    remote: {
                        message: '<?php echo lang("label_ins_emply_v2")?>',
                        url: '<?php echo base_url()?>admin/inspector/validateEmployeeID',
                        type: 'POST',
                        data:{
                            csrf_dtcm_token:"<?php echo $this->security->get_csrf_hash();?>"
                        }
                     }
                }
            },
            username: {
                message: '<?php echo lang("label_ins_uname_v1")?>',
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("label_ins_uname_v2")?>'
                    },
                    stringLength: {
                        min: 3,
                        max: 29,
                        message: '<?php echo lang("label_ins_uname_v3")?>'
                    },
                    regexp: {
                        regexp: /^[a-zA-Z0-9_\.]+$/,
                        message: '<?php echo lang("label_ins_uname_v4")?>'
                    },
                    remote: {
                        message: '<?php echo lang("label_ins_uname_v5")?>',
                        url: '<?php echo base_url()?>admin/inspector/validateUserName',
                        type: 'POST',
                        data:{
                            csrf_dtcm_token:"<?php echo $this->security->get_csrf_hash();?>"
                        }
                    }
                }
            },
            email: {
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("label_ins_r_email")?>'
                    },
                   regexp: {
                        regexp: '^[^@\\s]+@([^@\\s]+\\.)+[^@\\s]+$',
                        message: '<?php echo lang("label_ins_r_email_v1")?>'
                    },
                    remote: {
                        message: '<?php echo lang("label_ins_r_email_v2")?>',
                        url: '<?php echo base_url()?>admin/inspector/validateEmail',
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
                        message: '<?php echo lang("label_ins_r_password")?>'
                    },
                    different: {
                        field: 'username',
                        message: '<?php echo lang("label_ins_password_v1")?>'
                    },
                    securePassword: {
                        message: 'The password is not valid'
                    }
                }
            },
            picture: {
                validators: {
                    file: {
                        extension: 'jpeg,jpg,png',
                        type: 'image/jpeg,image/png',
                        maxSize: 2097152,   // 2048 * 1024
                        message: 'The selected file is not valid'
                    }
                }
            }



        }
    }).on('success.form.fv', function (e) {

        if($("#group_id").select2("val").length == 0)
        {
            $('#shift_error').removeClass("hidden");
            $('#save').removeClass("disabled");
            $('#save').attr("disabled", false);
            e.preventDefault();
        }
        if($("#category_id").select2("val").length == 0)
        {
            $('#category_error').removeClass("hidden");
            $('#save').removeClass("disabled");
            $('#save').attr("disabled", false);
            e.preventDefault();
        }


    });
});
</script>