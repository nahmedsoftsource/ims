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
    <link href="<?php echo base_url()?>bower_components/bootstrap/dist/css/bootstrap.min.css?id=123" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="<?php echo base_url()?>bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link href="<?php echo base_url()?>bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.css" rel="stylesheet">


    <!-- Timeline CSS -->
    <link href="<?php echo base_url()?>dist/css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?php echo base_url()?>dist/css/sb-admin-2.css" rel="stylesheet">
    <link href="<?php echo base_url()?>dist/css/formValidation.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="<?php echo base_url()?>bower_components/morrisjs/morris.css" rel="stylesheet">

    <link href="<?php echo base_url()?>css/bootstrap-multiselect.css" rel="stylesheet">
    <link href="<?php echo base_url()?>css/bootstrap-toggle.min.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="<?php echo base_url()?>bower_components/font-awesome/css/font-awesome.css" rel="stylesheet" type="text/css">



    <!-- DataTables Responsive CSS -->
    <!-- <link href="<?php /*echo base_url()*/?>bower_components/datatables-responsive/css/dataTables.responsive.css" rel="stylesheet">
   --> <link href="<?php echo base_url()?>css/bootstrap-datetimepicker.min.css" rel="stylesheet">
    <link href="<?php echo base_url()?>css/slider.css" rel="stylesheet">
    <link href="<?php echo base_url()?>css/star-rating.min.css" rel="stylesheet">
    <link href="<?php echo base_url()?>css/select2.css" rel="stylesheet">
    <link href="<?php echo base_url()?>css/style.css" rel="stylesheet">

    <!-- Custom Checkbox -->
    <link href="<?php echo base_url()?>css/build.css" rel="stylesheet">
    <link href="<?php echo base_url()?>css/fonts/fonts.css" rel="stylesheet">
    <link href="<?php echo base_url()?>css/custom.css?id=32323" rel="stylesheet">

    <script>var base_url = "<?php echo base_url()?>";


        var csrf_token  = "<?php echo $this->security->get_csrf_hash();?>";
    </script>
    <!-- jQuery -->
    <script src="<?php echo base_url()?>bower_components/jquery/dist/jquery.min.js"></script>


    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
       <!-- <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>-->
    <![endif]-->

</head>
<body>

<div id="wrapper">

    <div id="page-wrapper">

        <div class="row ">
            <!-- /.col-lg-6 -->

            <div class="col-lg-6">
                <div class="panel panel-default" >
                    <div class="panel-heading">
                        <?php echo lang("label_summary_no_of_tasks_type")?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body text-center">
                        <div class="flot-chart-content" id="no-of-task-per-classification" ></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>

            <div class="col-lg-6">
                <div class="panel panel-default" >
                    <div class="panel-heading">
                        <?php echo lang("label_summary_no_of_tasks_type")?>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body text-center">
                        <div class="flot-chart-content" id="no-of-tasks-per-classification" ></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>


        </div>

    </div>

</div>

<!-- Bootstrap Core JavaScript -->
<script src="<?php echo base_url()?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

<!-- Metis Menu Plugin JavaScript -->
<script src="<?php echo base_url()?>bower_components/metisMenu/dist/metisMenu.min.js"></script>
<script src="<?php echo base_url()?>bower_components/js/admin.js?id=<?php echo time()?>"></script>

<script>
    $(document).ready(function() {

        drawDSTSummaryReport();
    });

</script>

</body>
</html>