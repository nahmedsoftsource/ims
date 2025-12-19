<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Assign Question List to Inspector</h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Assign Question List
                    </div>
                    <br clear="all">

                    <div class="row clearfix">
                        <div class="col-md-12 column">

                            <div id="assign_msg" style="display: none">
                                <div class="col-sm-2"></div>
                                <div  class="alert col-lg-4 " ></div>
                                <br clear="all"/>

                            </div>

                            <form role="form" id="assign_list_form" name="assign_list_form"  class="form-horizontal" method="post">

                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                                <div class="form-group form_listing">

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">Question List</label>
                                        <div class="col-sm-4">
                                        <select name="list_id" id="list_id" class="form-control">
                                            <option value="">Select List</option>
                                            <?php
                                            $id = "";
                                            if(isset($data['id']))
                                                $id = $data['id'];

                                            foreach($question_list as $list)
                                            {
                                             ?>
                                                <option value="<?php echo $list['id']?>" <?php if($list['id']==$id) { echo "selected"; }?>><?php echo $list['list_title']?> </option>
                                            <?php
                                            }
                                            ?>

                                        </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">Inspector</label>
                                        <div class="col-sm-4">
                                        <select name="inspector[]" id="inspector" class="form-control" multiple="multiple">
                                            <?php
                                            foreach($inspectors as $inspector)
                                            {
                                             ?>
                                                <option value="<?php echo $inspector['id']?>"><?php echo $inspector['name']?> </option>
                                            <?php
                                            }
                                            ?>

                                        </select>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="button" class="btn btn-primary assign_list_btn"
                                                   name="" id="save" value="Assign List">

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

    $(document).ready(function () {
        $('#inspector').multiselect();
    });
    /*$(document).ready(function() {
    // Generate a simple captcha


    $('#list_form').formValidation({
        message: 'This value is not valid',
        icon: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {
            list_title: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'The Title is required'
                    }
                }
            }
        }
    });
});*/
</script>