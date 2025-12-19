<div id="wrapper">

    <!-- Navigation -->
    <?php echo (isset($left_navigation))?$left_navigation:""; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang("label_update_permission")?></h1>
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

                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/configuration/edit_hos_permissions/<?php echo $hos_id;?>">
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">


                                    <div class="form-group">
                                        <label class="col-sm-3 control-label" for="form_type"><?php echo lang("label_select_hos")?></label>
                                        <div class="col-sm-6">
                                            
                                             <select name="hos_id"  id="hos_id" class="select2"  data-placeholder="<?php echo lang('label_select_hos')?>">

                                                <?php
                                                if(isset($hos) && is_array($hos) && count($hos) > 0)
                                                {
                                                    foreach ($hos as $hosName) {
                                                        ?>
                                                        <option value="<?php echo  $hosName["id"]?>" <?php echo ($hosName["id"] == $hos_id)?"selected":"disabled" ?>><?php echo $hosName['full_name']?></option>
                                                    <?php }
                                                }
                                                ?>
                                            </select>
                                            
                                            
                                                  </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-3 control-label" for="form_type"><?php echo lang('label_permission')?></label>
                                        <div class="col-sm-6">

                                            <select name="permissions[]"  id="permissions_listing" class=" select2 " multiple data-placeholder="<?php echo lang('label_permission')?>">

                                                <?php
                                                if(isset($permissions) && is_array($permissions) && count($permissions) > 0)
                                                {
                                                    foreach ($permissions as $permission) {
                                                        ?>
                                                        <option value="<?php echo (isset($permission['id']))?$permission['id']:""?>" <?php echo (isset($permissionList) && in_array($permission['permission_key'], $permissionList))?"selected":"" ?>><?php echo $permission['permission_value']?></option>
                                                    <?php }
                                                }
                                                ?>
                                            </select>


                                        </div>
                                    </div>



                                    <div class="form-group">
                                        <label class="col-sm-3 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="hidden" name="id" value="<?php echo (isset($hos_id))?$hos_id:"";?>">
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