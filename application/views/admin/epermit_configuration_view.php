<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Set Epermit Credentials</h1>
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
                                <div class="alert  update-msg-box hidden"></div>
                            </div>
                            <br clear="all">
                            <form role="form" id="submit_form"  class="submit_form form-horizontal" method="post" action="#" >
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">Agent</label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="agent" id="agent" value="">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">Username</label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="username" id="username" value="">

                                            <!--  <div class="progress password-progress">
                                                  <div id="strengthBar" class="progress-bar" role="progressbar" style="width: 0;"></div>
                                              </div>-->

                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type">Password</label>
                                        <div class="col-sm-4">
                                            <input  type="text"  autocomplete="off" class="form-control" name="password" id="password" value="">
                                        </div>
                                    </div>




                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="Save">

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

                agent: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Agent is required'
                        }
                    }
                },
                username: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Username is required'
                        }
                    }
                },
                password: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Password is required'
                        }
                    }
                }



            }
        }).on('success.form.fv', function (e) {

            updateEpermitCredentials();
            e.preventDefault();


        });;
    });
    
    function updateEpermitCredentials() {

        waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

        var formdata = $("#submit_form").serialize();
        $.ajax({
            url: base_url + "admin/Configuration/updateEpermitCredentials/",
            type: "POST",
            data: formdata ,
            success: function (data) {

                if(data.response=="success")
                {

                    $(".update-msg-box").html("Credentials updated successfully.")
                    $(".update-msg-box").addClass("alert-success");

                    $("#submit_form")[0].reset();
                }else {
                    $(".update-msg-box").html("There is some thing wrong, please check your credentials.")
                    $(".update-msg-box").addClass("alert-danger");
                }
                $(".update-msg-box").removeClass("hidden");

                setTimeout(function () {
                    $(".update-msg-box").addClass("hidden");
                }, 3000)

                waitingDialog.hide();
            },
            error: function () {
                waitingDialog.hide();
            }
        });

    }
</script>