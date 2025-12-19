<div id="wrapper">

    <!-- Navigation -->
    <?php echo (isset($left_navigation))?$left_navigation:""; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang("add_cc_emails")?></h1>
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
                            if ($this->session->flashdata("success") !== FALSE) {  ?>
                                <div class='alert alert-success'><?php echo $this->session->flashdata("success") ?></div>
                            <?php
                            }

                                if (isset($response) && $response == "error") {
                                    echo "<div class= 'alert alert-danger ' >" . $msg . "</div>";
                                }
                                ?>

                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/configuration/edit_email_config">
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">


                                    <div class="form-group">
                                        <label class="col-sm-3 control-label" for="form_type"><?php echo lang("label_email")?></label>
                                        <div class="col-sm-6">
                                            <input  type="text"  autocomplete="off" class="form-control" name="email" id="email" value="<?php echo (isset($data["email_address"]))?$data["email_address"]:"";?>" placeholder="<?php echo lang("comma_separated")?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-3 control-label" for="form_type"><?php echo lang('label_violations')?></label>
                                        <div class="col-sm-6">

                                            <select name="violationIds[]"  id="violation_listing" class=" select2 " multiple data-placeholder="<?php echo lang('label_violations')?>">

                                                <?php
                                                if(isset($violations) && is_array($violations) && count($violations) > 0)
                                                {
                                                    foreach ($violations as $violation) {
                                                        ?>
                                                        <option value="<?php echo (isset($violation['id']))?$violation['id']:""?>" <?php echo (isset($violationList) && in_array($violation['id'], $violationList))?"selected":"" ?>><?php echo $violation['violation']?></option>
                                                    <?php }
                                                }
                                                ?>
                                            </select>


                                        </div>
                                    </div>



                                    <div class="form-group">
                                        <label class="col-sm-3 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="hidden" name="id" value="<?php echo (isset($data["id"]))?$data["id"]:"";?>">
                                            <input type="submit" class="btn btn-primary" name="" id="save" value="<?php echo lang("label_update")?>">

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

    $('.select2').select2();

    $('#submit_form').formValidation({
        message: 'This value is not valid',
        icon: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {

            email: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("email_is_required")?>'
                    }
                }
            }
        }
    });
});
</script>