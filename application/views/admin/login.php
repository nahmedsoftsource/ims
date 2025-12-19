<?php
header( 'X-Frame-Options: SAMEORIGIN' );
header_remove("X-Powered-By");
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>E-Inspection</title>

    <!-- Bootstrap Core CSS -->
    <link href="<?php echo base_url()?>bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="<?php echo base_url()?>bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?php echo base_url()?>dist/css/sb-admin-2.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="<?php echo base_url()?>bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <script>var base_url = "<?php echo base_url()?>";
        var csrf_token  = "<?php echo $this->security->get_csrf_hash();?>";
    </script>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
       <!-- <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>-->
    <![endif]-->

</head>

<body style="background: url(<?php echo base_url()?>images/background.png)no-repeat center center fixed;-moz-background-size: cover; -webkit-background-size: cover; -o-background-size: cover; background-size: cover;">

<!-- Navigation -->
<nav class="navbar  navbar-static-top" role="navigation" style="margin-bottom: 0">
    <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <span class="navbar-brand" href="#" style="padding-top: 4px; height: 57px;">
           <!-- <img src="<?php // echo base_url()?>images/DET_logo_digital.png" style="width: 140px"></span> -->
    </div>
    <div class="navbar-header pull-right">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
       <!-- <a class="navbar-brand" href="#" style="padding-top: 4px; height: 57px;"><img src="<?php /*echo base_url()*/?>images/logo.png" style="width: 140px"></a>
   --> </div>



    <!-- /.navbar-header -->



</nav>


    <div class="container">
        <div class="row">
            <div class="col-md-4 col-md-offset-4">
                <div class="login-panel panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title"><em><?php echo lang('label_heading')?></em></h3>
                    </div>
                    <div class="panel-body">
                        <form role="form" id="login_form" method="post" action="<?php echo base_url()?>admin/login/loginAdmin">

                            <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                            <fieldset>
                                <div class="form-group">
                                    <input class="form-control" placeholder="<?php echo lang('label_username')?>" name="username" type="username" autofocus autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <input class="form-control" placeholder="<?php echo lang('label_password')?>" name="password" type="password" value="" autocomplete="off">
                                </div>
                                <div class="form-group">

                                    <select id="login_type" name="login_type" class="form-control">
                                        <option value=""><?php echo lang('label_login_as')?></option>
                                        <option value="super"><?php echo lang('label_login_admin')?></option>
                                        <!--<option value="manager"><?php /*echo lang('label_login_manager')*/?></option>-->
                                        <option value="hos"><?php echo lang('label_login_hos')?></option>
                                        <option value="dst"><?php echo lang('dst')?></option>
                                        <option value="cst"><?php echo lang('cst')?></option>


                                    </SELECT>

                                </div>


                                <?php

                                if(isset($captcha["image"]))
                                {
                                    ?>
                                    <div class="form-group">
                                        <div class="form-group">
                                            <div class="col-sm-6" style="padding: 0px">
                                                <input class="form-control" placeholder="Captcha" name="captcha" type="text" >
                                            </div>
                                            <div class="col-sm-6">
                                                <?php echo $captcha["image"]?>
                                            </div>


                                        </div>

                                    </div>

                                    <?php

                                }
                                ?>

                                <br clear="all">
                                <br clear="all">

                                <?php
                                $msg = "";
                                $class = "hidden";
                                if(isset($response) && $response!="")
                                {
                                    $msg = $response;
                                    $class = "";

                                }
                                ?>
                                <div class="alert alert-danger <?php echo $class?>" id="error_container">
                                    <p id="error_txt"><?php echo $msg?></p>
                                </div>
                                <!-- Change this to a button or input when using this as a form -->
                                <a href="#" onclick="loginAdmin()" class="btn btn-lg btn-primary btn-block"><?php echo lang('label_login')?></a>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="<?php echo base_url()?>bower_components/jquery/dist/jquery.min.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="<?php echo base_url()?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

    <!-- Metis Menu Plugin JavaScript -->
    <script src="<?php echo base_url()?>bower_components/metisMenu/dist/metisMenu.min.js"></script>
    <script src="<?php echo base_url()?>bower_components/js/admin.js"></script>

    <!-- Custom Theme JavaScript -->
    <script src="<?php echo base_url()?>dist/js/sb-admin-2.js"></script>
<script>

    $("input").keypress(function(event) {
        if (event.which == 13) {
            event.preventDefault();
            loginAdmin();
        }
    });

</script>

</body>

</html>
