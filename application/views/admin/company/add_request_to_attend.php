<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('add_request_to_attend') ?></h1>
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




                            <form role="form" id="submit_form" name="submit_form"  class="form-horizontal" method="post" action="<?php echo base_url()?>admin/request_to_attend/add_request"  >
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_rep_com_name')?></label>
                                        <div class="col-sm-4  company_container">
                                            <input class="ajax-company-filter selected-establishment" name="companyID"  id="companyID" placeholder="<?php echo lang('label_t_all_comp')?>">
                                            <small class="help-block hidden" data-fv-validator="notEmpty" data-fv-for="companyID" data-fv-result="INVALID" style="" id="shift_error"><?php echo lang("valid_est_error")?></small>

                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('date_to_attend')?></label>


                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker6'>
                                                <input type='text' class="form-control" id="date_to_attend" name="date_to_attend"  value=""/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>


                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('department')?></label>
                                        <div class="col-sm-4">

                                            <select name="dept_id" id="dept_id" class="form-control" >
                                                <option value=""><?php echo lang("select_department")?></option>
                                                <?php
                                                foreach($departments as $department){
                                                    ?><option value="<?php echo $department["id"]; ?>"><?php echo ($site_lang=="english")?$department["department_name"]:$department["department_name_arabic"]?></option> <?php
                                                }
                                                ?>
                                            </select>

                                        </div>

                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('notes')?></label>
                                        <div class="col-sm-4">
                                           <textarea name="notes" id="notes" class="form-control"></textarea>
                                        </div>
                                    </div>

                                    <div class="extra-parameters  hidden">

                                        <div class="form-group">
                                            <label class="col-sm-4 control-label" for="pro_name" id="pro_name_lbl"><?php echo lang('label_t_pro_name')?></label>
                                            <div class="col-sm-4">
                                                <input  type="text"  autocomplete="off" class="form-control" name="pro_name" id="pro_name" value="" placeholder="" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label" for="pro_email" id="pro_email_lbl"><?php echo lang('label_t_pro_email')?></label>
                                            <div class="col-sm-4">
                                                <input  type="text"  autocomplete="off" class="form-control" name="pro_email" id="pro_email" value="" placeholder="" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label" for="pro_contact_no"  id="pro_contact_lbl"><?php echo lang('label_t_pro_contact')?></label>
                                            <div class="col-sm-4">
                                                <input  type="text"  autocomplete="off" class="form-control" name="pro_contact_no" id="pro_contact_no" value="" placeholder="" readonly>
                                            </div>
                                        </div>

                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('additional_email')?></label>
                                        <div class="col-sm-4 additional_email_container">
                                            <input  type="text"  autocomplete="off" class="form-control" name="additional_emails" id="additional_emails" value="" placeholder="<?php echo lang("additional_emails_msg")?>">
                                            <small class="help-block hidden" data-fv-validator="notEmpty" data-fv-for="additional_emails" data-fv-result="INVALID" style="" id="additional_emails_error"><?php echo lang("enter_valid_email_msg")?></small>

                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">


                                            <input type="submit" class="btn btn-primary "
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



<script type="text/javascript">
    $(document).ready(function() {
        $('.select2').select2();
        // Generate a simple captcha

        $(".selected-establishment").bind("change", function () {

            $('#shift_error').addClass("hidden");
            if($(this).val()!="")
            {
                $.ajax({
                    url: base_url + "admin/request_to_attend/get_company_details/",
                    type: "POST",
                    data: {"id": $(this).val(), csrf_dtcm_token:csrf_token},
                    success: function (data) {

                        $(".extra-parameters").removeClass("hidden");
                        $("#pro_name").val("");
                        $("#pro_email").val("");
                        $("#pro_contact_no").val("");
                        if(data.response =="success")
                        {
                           var pro_name = "";
                           var pro_email = "";
                           var pro_contact = "";

                           if(data.data.pro_name!="")
                           {
                               pro_name= data.data.pro_name;
                           }
                            if(data.data.pro_emai!="")
                            {
                               pro_email= data.data.pro_email;
                            }
                            else if(data.data.email_address!="")
                            {
                               pro_email= data.data.email_address;
                            }

                            if(data.data.pro_contact_no!="")
                            {
                                pro_contact= data.data.pro_contact_no;
                            }else if(data.data.phone_no!="")
                            {
                                pro_contact= data.data.phone_no;
                            }else if(data.data.landline!="")
                            {
                                pro_contact= data.data.landline;
                            }
                            $("#pro_name").val(pro_name);
                            $("#pro_email").val(pro_email);
                            $("#pro_contact_no").val(pro_contact);

                            $("#pro_name_lbl").text(data.data.label_t_pro_name);
                            $("#pro_email_lbl").text(data.data.label_t_pro_email);
                            $("#pro_contact_lbl").text(data.data.label_t_pro_contact);
                        }
                    },
                    error: function () {
                    }
                });
            }


        });

        $("#additional_emails").bind("change keyup keydown keypress", function () {
            $("#additional_emails_error").addClass("hidden");
            $(".additional_email_container").removeClass("has-feedback has-error");
        });

        $('#datetimepicker6').datetimepicker({
            format:'YYYY-MM-DD hh:mm A',
            useCurrent: true,//Important! See issue #1075
            minDate:moment()});

        $("#datetimepicker6").on("dp.change", function (e) {
            $('#submit_form').formValidation('revalidateField', 'date_to_attend');
        });

        $('.ajax-company-filter').select2({
            placeholder: "<?php echo lang("select_est")?>",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/request_to_attend/searchCompanyByName/",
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
                    if(data.response=="success"){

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
                date_to_attend: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Date to attend is required'
                        }
                    }
                },
                dept_id: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Department is required'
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
                }




            }
        }).on('success.form.fv', function (e) {

            if($('#companyID').val()=="")
            {
                $('#shift_error').removeClass("hidden");
                $(".company_container").addClass("has-feedback has-error");
                $('#save').removeClass("disabled");
                $('#save').attr("disabled", false);
                e.preventDefault();
            }

            var extraEmail = $("#additional_emails").val();

            if($.trim(extraEmail)!="")
            {
                console.log("here");
                var emails = extraEmail.split(',');
                var email_flag = true;
                for (i = 0; i < emails.length; i++) {
                    if(!validateEmail(emails[i].trim())) {
                        email_flag= false;
                    }
                }
                if (!email_flag) {
                   $("#additional_emails_error").removeClass("hidden");
                   $(".additional_email_container").addClass("has-feedback has-error");
                    $('#save').removeClass("disabled");
                    $('#save').attr("disabled", false);
                    e.preventDefault();
                }
            }else if($.trim(extraEmail)=="" &&  $("#pro_email").val()=="")
            {
                console.log("there");
                $("#additional_emails_error").removeClass("hidden");
                $(".additional_email_container").addClass("has-feedback has-error");
                $('#save').removeClass("disabled");
                $('#save').attr("disabled", false);
                e.preventDefault();
            }

        });
    });
</script>