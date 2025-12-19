<div id="wrapper">

    <!-- Navigation -->
    <?php echo (isset($left_navigation))?$left_navigation:""; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_ins_edit_ins')?></h1>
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

                            <form role="form" id="inspector_form"  class="inspector_form form-horizontal" method="post" action="<?php echo base_url()?>admin/inspector/edit/<?php echo (isset($data['id']))?$data['id']:"";?>" enctype="multipart/form-data" data-fv-addons="mandatoryIcon"
                                  data-fv-addons-mandatoryicon-icon="glyphicon glyphicon-asterisk">

                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                                <div class="form-group form_listing">

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_username')?></label>
                                        <div class="col-sm-4">
                                            <input type="text"  autocomplete="off"  class="form-control" name="username" id="username" value="<?php  if(isset($data['username'])){ echo $data['username']; }?>">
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
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_job')?></label>
                                        <div class="col-sm-4">

                                            <select name="job_id"  id="job_id" class="form-control " >
                                                <option value=""><?php echo lang('label_ins_sel_job')?></option>
                                                <?php
                                                if(isset($jobs) && is_array($jobs) && count($jobs) > 0)
                                                {
                                                    foreach ($jobs as $job) {
                                                        ?>
                                                        <option value="<?php echo $job['id'] ?>" <?php if( isset($data['job_id']) && $job['id'] ==$data['job_id']){ echo "selected";}?>><?php echo $job['jobTitle'] ?></option><?php
                                                    }
                                                }

                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                  <!--  <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_ins_dept')*/?></label>
                                        <div class="col-sm-4">

                                            <select name="department_id"  id="department_id" class="form-control " >
                                                <option value=""><?php /*echo lang('label_ins_sel_dept')*/?></option>
                                                <?php
/*                                                foreach ($departments as $department) {
                                                    */?>
                                                    <option value="<?php /*echo $department['id'] */?>" <?php /*if($department['id'] ==$data['department_id']){ echo "selected";}*/?>><?php /*echo $department['departmentName'] */?></option><?php
/*                                                }
                                                */?>
                                            </select>
                                        </div>
                                    </div>-->

                                   <!-- <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_ins_job')*/?></label>
                                        <div class="col-sm-4">
                                            <input  class="form-control" name="job" id="job" value="<?php /* if(isset($data['job'])){ echo $data['job']; }*/?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_ins_dept')*/?></label>
                                        <div class="col-sm-4">
                                            <input  class="form-control" name="department" id="department" value="<?php /* if(isset($data['department'])){ echo $data['department']; }*/?>">
                                        </div>
                                    </div>-->
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_ins_emp_id')?></label>
                                        <div class="col-sm-4">
                                            <input  class="form-control" name="employee_id" id="employee_id"  readonly value="<?php  if(isset($data['employee_id'])){ echo $data['employee_id']; }?>">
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
                                                  if(isset($hos_data) && is_array($hos_data) && count($hos_data) > 0)
                                                  {
                                                      foreach ($hos_data as $hos_nspector) {
                                                          ?>
                                                          <option value="<?php echo $hos_nspector['id'] ?>" <?php if( isset( $data['hos_id']) &&  $hos_nspector['id'] == $data['hos_id']){ echo "selected"; }?>><?php echo $hos_nspector['full_name'] ?></option><?php
                                                      }
                                                  }

                                                  ?>
                                              </select>
                                            </div>
                                      </div>

                                   <!-- <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_ins_role')*/?></label>

                                        <div class="col-sm-4">

                                            <select name="role_id" id="role_id" class="form-control ">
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
                                                if(isset($categories) && is_array($categories) && count($categories) > 0)
                                                {
                                                    foreach ($categories as $category) {
                                                        ?>
                                                        <option value="<?php echo $category['id'] ?>" <?php if(isset($assigned_categories) && in_array($category['id'], $assigned_categories)){ echo "selected"; }?>><?php echo $category['type_name'] ?></option><?php
                                                    }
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
                                                    if(isset($groups) && is_array($groups) && count($groups) > 0)
                                                    {
                                                        foreach ($groups as $group) {
                                                            ?>
                                                            <option value="<?php echo $group['id'] ?>" <?php if(isset($assigned_groups) && in_array($group['id'], $assigned_groups)){ echo "selected"; }?>><?php echo $group['group_name'] ?></option><?php
                                                        }
                                                    }

                                                    ?>
                                                </select>
                                                <br >
                                                <span id="shift_error"  class="hidden" style="color:#a94442;">Please select shift</span>
                                            </div>



                                    </div>
                                    <!--<div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_ins_inactive_sdate')*/?></label>
                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker6'>
                                                <input type='text' class="form-control" id="inactive_sdate" name="inactive_sdate"  value="<?php /*if(isset($data["inactive_sdate"])){ echo $data["inactive_sdate"]; }*/?>"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>

                                           </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_ins_inactive_edate')*/?></label>
                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker7'>
                                                <input type='text' class="form-control" id="inactive_edate" name="inactive_edate" value="<?php /*if(isset($data["inactive_edate"])){ echo $data["inactive_edate"]; }*/?>" />
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>
                                           </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_ins_inactive_notes')*/?></label>
                                        <div class="col-sm-4">
                                        <textarea class="form-control" name="inactive_note" id="inactive_note" placeholder="Inactive notes"><?php /*if(isset($data["inactive_note"])){ echo $data["inactive_note"]; }*/?></textarea>
                                        </div>
                                    </div>-->

                                  

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="hidden" name="id"  value="<?php echo (isset($data['id']))?$data['id']:"";?>">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang('label_update')?>">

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
    $('.multi-box').select2();




   /* $('#datetimepicker6').datetimepicker({ format:'YYYY-MM-DD'});
    $('#datetimepicker7').datetimepicker({
        format:'YYYY-MM-DD',
        useCurrent: false //Important! See issue #1075
    });

    $("#datetimepicker6").on("dp.change", function (e) {
      $('#datetimepicker7').data("DateTimePicker").minDate(e.date);
    });*/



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
                            id:<?php echo $data["id"]?>,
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
                            id:<?php echo $data["id"]?>,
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
                            id:<?php echo $data["id"]?>,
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



        }}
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