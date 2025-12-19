<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Add Violation</h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        Violation Details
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

                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="<?php echo base_url()?>admin/violation/add_violation">
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">Violation Title</label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="violation_name" id="violation_name" value="">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">Violation Title</label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="violation_name_arabic" id="violation_name_arabic" value="">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">Violation Code</label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="violation_code" id="violation_code" value="">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">First Time Fine</label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="first_amount" id="first_amount" value="" placeholder="AED">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">Second Time Fine</label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="second_amount" id="second_amount" value="" placeholder="AED">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">Third Time Fine</label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="third_amount" id="third_amount" value="" placeholder="AED">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">Fourth Time Fine</label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="fourth_amount" id="fourth_amount" value="" placeholder="AED">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">Notes</label>
                                        <div class="col-sm-4">
                                           <textarea name="notes" id="notes" class="form-control"></textarea>
                                        </div>
                                    </div>




                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="Add Violation">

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

            violation_name: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Violation title is required'
                    }
                }
            },
            violation_code: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Violation code is required'
                    }
                }
            },
            first_amount: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'First violation amount is required'
                    },
                    integer: {
                        message: 'Only numeric value is allowed'
                    }
                }
            },
            second_amount: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Second violation amount is required'
                    },
                    integer: {
                        message: 'Only numeric value is allowed'
                    }
                }
            },
            third_amount: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Third violation amount is required'
                    },
                    integer: {
                        message: 'Only numeric value is allowed'
                    }
                }
            },
            fourth_amount: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Fourth violation amount is required'
                    },
                    integer: {
                        message: 'Only numeric value is allowed'
                    }
                }
            }



        }
    });
});
</script>