<style>
    .select2-choices{
        max-height: 400px;
        overflow: auto;
    }
</style>
<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('assign_questions')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <a href="<?php echo base_url()?>admin/question/manage_categories/<?php echo (isset($listID) && $listID!="")?$listID:""?>" class="btn btn-primary  pull-right margin-class-btn"><?php echo lang('manage_categories')?></a>
                        <br clear="all">
                    </div>
                    <br clear="all">

                    <div class="row clearfix">
                        <div class="col-md-12 ">

                            <?php
                                if ($this->session->flashdata("success") !== FALSE) {
                                    echo "<div  class='alert alert-success'>" . $this->session->flashdata("success") . "</div>";
                                }

                                if (isset($response) && $response == "error") {
                                    echo "<div class= 'alert alert-danger ' >" . $msg . "</div>";
                                }
                                ?>

                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/question/edit_assigned_questions/">
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">


                                   <!-- <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_assigngroups')*/?></label>
                                        <div class="col-sm-4">

                                            <input type="text" name="category_name" id="category_name" value="<?php /*echo  (isset($data["name_arabic"]))?$data["name_arabic"]:""*/?>"  class="form-control" readonly>
                                        </div>
                                    </div>-->

                                    <div class="form-group">
                                        <label class="col-sm-2 control-label" for="form_type"><?php echo lang('questions')?></label>
                                        <div class="col-sm-8">

                                            <select name="questions[]" id="questions" class="select2" multiple>
                                                <?php
                                                if(isset($questions_list) && is_array($questions_list))
                                                {
                                                    foreach ($questions_list as $question) {
                                                        ?>
                                                        <option value="<?php echo $question['id'] ?>" <?php if( in_array($question['id'], $assignedQuestions)){ echo "selected"; }?> ><?php echo $question['question_desc'];?></option><?php
                                                    }
                                                }

                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                     <div class="form-group">
                                        <label class="col-sm-2 control-label" for="form_type"></label>
                                        <div class="col-sm-8">
                                            <input type="hidden" name="id" value="<?php echo $id?>">
                                            <input type="hidden" name="listID" value="<?php echo (isset($listID) && $listID!="")?$listID:""?>">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang('assign_questions')?>">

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

   setTimeout(function () {
       $(".select2-choices").css("max-height", 400);
       $(".select2-choices").css("overflow", "auto");
   },1000);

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