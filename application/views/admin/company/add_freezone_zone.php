<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('freezone_zone_add')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <?php echo lang('label_area_add')?>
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

                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/company/add_freezone_zone">

                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                                <div class="form-group form_listing">

                                   
								   <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('freezone_zone_name')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="name" id="name" value="<?php echo (isset($data["name"]))?$data["name"]:""?>">
                                        </div>
                                    </div>
									
                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('freezone_zone_name_ar')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="name_arabic" id="name_arabic" value="<?php echo (isset($data["name_arabic"]))?$data["name_arabic"]:""?>">
                                        </div>
                                    </div>
                                    
                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('freezone_zone_code')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="ims_code" id="ims_code" value="<?php echo (isset($data["ims_code"]))?$data["ims_code"]:""?>">
                                        </div>
                                    </div>
                                    




                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang('label_save')?>">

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
            name: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Name is required.'
                    },
                    regexp: {
                        regexp: /^[A-Za-z 0-9 ()]+$/,
                        message: 'Please enter only alphanumeric value'
                    }
                }
            },
            name_arabic: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Name (arabic) is required.'
                    }
                }
            },
              ims_code: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Zone IMS code is required.'
                    }
                }
            }



        }
    });
});
</script>