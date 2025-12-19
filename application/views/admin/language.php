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
           <!-- <img src="<?php //echo base_url()?>images/DET_logo_digital.png" style="width: 140px"></span> -->
    </div>
    <div class="navbar-header pull-right">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
       <!-- <span class="navbar-brand" href="#" ><img src="<?php //echo base_url()?>images/dubai-gov@3x.png" style="width: 180px"></span> -->
    </div>



    <!-- /.navbar-header -->



</nav>


    <div class="container">
        <div class="row">
            <div class="col-md-4 col-md-offset-4">
                <div class="login-panel panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title"><em>Select Language</em> <em class="pull-right">اختر اللغة</em></h3>
                    </div>
                    <div class="panel-body">
                        <form role="form" id="login_form">
                            <fieldset>
                                <div class="form-group">
                                    <a href="<?php echo base_url()?>admin/language/switchLanguage/arabic" class="btn btn-lg btn-primary btn-block">العربية</a>

                                </div>
                                <div class="form-group">
                                    <a href="<?php echo base_url()?>admin/language/switchLanguage/english"  class="btn btn-lg btn-info btn-block">English</a>
                                    </div>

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

</body>

</html>
