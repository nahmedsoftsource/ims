<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_assigng')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <?php echo lang('label_assigngdetail')?>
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

                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/inspector/add_assigned_group">

                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                                <div class="form-group form_listing">


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_insname')?></label>
                                        <div class="col-sm-4">

                                            <select name="inspector_id" id="inspector_id" class="form-control">
                                                <option value=""><?php echo lang('label_select_ins')?></option>
                                                <?php
                                                foreach ($inspectors as $inspector) {
                                                 ?>
                                                    <option value="<?php echo $inspector['id'] ?>" ><?php echo $inspector['first_name']." ".$inspector['last_name'] ?></option><?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_assigngroups')?></label>
                                        <div class="col-sm-4">

                                            <select name="group_id[]"  id="group_id" class="form-control " multiple="multiple">
                                                <?php
                                                foreach ($groups as $group) {
                                                 ?>
                                                    <option value="<?php echo $group['id'] ?>" ><?php echo $group['group_name'] ?></option><?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>





                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang('label_assigng')?>">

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

   $('#group_id').multiselect();


    $('#submit_form').formValidation({
        message: 'This value is not valid',
        icon: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {

            inspector_id: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Please select Inspector'
                    }
                }
            }
        }
    });
});
</script>