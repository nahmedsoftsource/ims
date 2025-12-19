<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang("label_ext_add")?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <?php echo lang("label_ext_details")?>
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

                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/external_organization/edit/">
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">



                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang("label_ext_name")?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="org_name" id="org_name" value="<?php if(isset($data["org_name"])){ echo $data["org_name"]; }?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang("label_ext_name_arabic")?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="org_name_arabic" id="org_name_arabic" value="<?php if(isset($data["org_name_arabic"])){ echo $data["org_name_arabic"]; }?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang("label_ext_email")?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="org_email" id="org_email" value="<?php if(isset($data["org_email"])){ echo $data["org_email"]; }?>">
                                        </div>
                                    </div>




                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="hidden" name="ID" id="ID" value="<?php if(isset($data["ID"])){ echo $data["ID"]; }?>">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang("label_ext_update")?>">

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


                org_name: {
                    validators: {
                        notEmpty: {
                            message: 'Name is required'
                        }
                    }
                },
                org_name_arabic: {
                    validators: {
                        notEmpty: {
                            message: 'Arabic name is required'
                        }
                    }
                },
                org_email: {
                    validators: {
                        notEmpty: {
                            message: 'Email is required'
                        },
                        regexp: {
                            regexp: '^[^@\\s]+@([^@\\s]+\\.)+[^@\\s]+$',
                            message: 'Invalid email address'
                        }
                    }
                }



            }
        });
    });
</script>