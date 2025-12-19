<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('add_admin_group')?></h1>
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
                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/groups/add_group" data-fv-addons="mandatoryIcon"
                                  data-fv-addons-mandatoryicon-icon="glyphicon glyphicon-asterisk">
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('group_name')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="group_name" id="group_name" value="<?php echo (isset($data["group_name"]))?$data["group_name"]:""?>">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('group_name_arabic')?></label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="group_name_arabic" id="group_name_arabic" value="<?php echo (isset($data["group_name_arabic"]))?$data["group_name_arabic"]:""?>">
                                        </div>
                                    </div>

                                     <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('inspectors')?></label>
                                        <div class="col-sm-4">
                                            <select name="inspectorIDs[]" id="inspectorIDs" class="select2" multiple>
                                                <?php
                                                foreach ($inspectors  as $inspector)
                                                {
                                                 ?><<option value="<?php echo $inspector["id"]?>"><?php echo $inspector["first_name"]?></option> <?php
                                                }
                                                ?>

                                            </select>
                                        </div>
                                         <div class="col-sm-3"><label for="selectAllInspectors"><input type="checkbox" id="selectAllInspectors" >Select All</label></div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('checlist')?></label>
                                        <div class="col-sm-4">
                                            <select name="checkListIDs[]" id="checkListIDs" class="select2" multiple>
                                                <?php
                                                foreach ($categories  as $category)
                                                {
                                                 ?><<option value="<?php echo $category["id"]?>"><?php echo $category["type_name"]?></option> <?php
                                                }
                                                ?>

                                            </select>
                                        </div>
                                        <div class="col-sm-3"><label for="selectAllCheckList"><input type="checkbox" id="selectAllCheckList" >Select All</label></div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('hos')?></label>
                                        <div class="col-sm-4">
                                            <select name="hosIDs[]" id="hosIDs" class="select2" multiple>
                                                <?php
                                                foreach ($hosList  as $hos)
                                                {
                                                 ?><<option value="<?php echo $hos["id"]?>"><?php echo $hos["full_name"]?></option> <?php
                                                }
                                                ?>

                                            </select>
                                        </div>
                                        <div class="col-sm-3"><label for="selectAllHos"><input type="checkbox" id="selectAllHos" >Select All</label></div>
                                    </div>




                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">

                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang('add_group')?>">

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

    $("#selectAllInspectors").click(function(){
        if($("#selectAllInspectors").is(':checked') ){
            $("#inspectorIDs > option").prop("selected","selected");
            $("#inspectorIDs").trigger("change");
        }else{
            $("#inspectorIDs > option").removeAttr("selected");
            $("#inspectorIDs").trigger("change");
        }
    });

    $("#selectAllCheckList").click(function(){
        if($("#selectAllCheckList").is(':checked') ){
            $("#checkListIDs > option").prop("selected","selected");
            $("#checkListIDs").trigger("change");
        }else{
            $("#checkListIDs > option").removeAttr("selected");
            $("#checkListIDs").trigger("change");
        }
    });

    $("#selectAllHos").click(function(){
        if($("#selectAllHos").is(':checked') ){
            $("#hosIDs > option").prop("selected","selected");
            $("#hosIDs").trigger("change");
        }else{
            $("#hosIDs > option").removeAttr("selected");
            $("#hosIDs").trigger("change");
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

            group_name: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("group_error")?>'
                    },
                    stringLength: {
                        min: 3,
                        message: 'The name must be more than 2 characters long'
                    },
                    regexp: {
                        regexp: /^[a-zA-Z0-9 ]+$/,
                        message: 'The username can only consist of alphanumeric'
                    }
                }
            },
            group_name_arabic: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("group_error_1")?>'
                    },
                    stringLength: {
                        min: 3,
                        message: 'The name must be more than 2 characters long'
                    }
                }
            }



        }
    });
});
</script>