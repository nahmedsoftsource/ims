<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Dubai Tourism::Rate Inspector</title>


    <!-- Bootstrap Core CSS -->
    <link href="<?php echo base_url()?>bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="<?php echo base_url()?>bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">

    <!-- Timeline CSS -->
    <link href="<?php echo base_url()?>dist/css/timeline.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?php echo base_url()?>dist/css/sb-admin-2.css" rel="stylesheet">
    <link href="<?php echo base_url()?>dist/css/formValidation.css" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="<?php echo base_url()?>bower_components/morrisjs/morris.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="<?php echo base_url()?>bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">


   <!-- DataTables CSS -->
   <link href="<?php echo base_url()?>bower_components/datatables-plugins/integration/bootstrap/3/dataTables.bootstrap.css" rel="stylesheet">
   <link href="<?php echo base_url()?>css/bootstrap-multiselect.css" rel="stylesheet">

   <!-- DataTables Responsive CSS -->
   <link href="<?php echo base_url()?>bower_components/datatables-responsive/css/dataTables.responsive.css" rel="stylesheet">
    <link href="<?php echo base_url()?>css/bootstrap-datetimepicker.min.css" rel="stylesheet">
    <link href="<?php echo base_url()?>css/slider.css" rel="stylesheet">
    <link href="<?php echo base_url()?>css/star-rating.min.css" rel="stylesheet">
   <link href="<?php echo base_url()?>css/style.css" rel="stylesheet">


    <script>var base_url = "<?php echo base_url()?>";</script>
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

    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="login-panel panel panel-default">
                    <div class="panel-heading">
                        <h3 class="panel-title">Rate Inspector</h3>
                    </div>
                    <div class="panel-body">
                        <div class="dataTable_wrapper">
                            <table class="table table-striped table-bordered table-hover">
                                <tr>
                                <tr>
                                    <th>Name</th>
                                    <td><?php echo $inspector['first_name']." ".$inspector['last_name']?></td>
                                    <td rowspan="3"><img src="<?php echo base_url()?>uploads/thumbnail/100X100<?php echo $inspector['picture']?>"></td></tr>
                                     <tr><th>Email</th><td><?php echo $inspector['email']?></td></tr>
                                     <tr><th>Contact</th><td><?php echo $inspector['contact_no']?></td></tr>
                                </tr>
                            </table>

                            <table class="table table-striped table-bordered table-hover">
                                <tr><th>Rate Inspector</th>
                                    <td>
                                        <input id="ins-rating" value="5"  type="number" data-symbol="&#xf005;" data-glyphicon="false" data-rating-class="rating-fa"  class="rating" min=0 max=5  data-size="sm">
                                                                         </td></tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- /#wrapper -->



       <!-- Bootstrap Core JavaScript -->
       <script src="<?php echo base_url()?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

       <!-- Metis Menu Plugin JavaScript -->
       <script src="<?php echo base_url()?>bower_components/metisMenu/dist/metisMenu.min.js"></script>


    <!-- DataTables JavaScript -->
        <script src="<?php echo base_url()?>bower_components/datatables/media/js/jquery.dataTables.min.js"></script>
        <script src="<?php echo base_url()?>bower_components/datatables/media/js/jquery.dataTables.min.js"></script>


    <!--Bootstrap validation-->
        <script src="<?php echo base_url()?>js/jqBootstrapValidation.js"></script>


       <!-- Morris Charts JavaScript -->
       <!--<script src="<?php /*echo base_url()*/?>bower_components/raphael/raphael-min.js"></script>
       <script src="<?php /*echo base_url()*/?>bower_components/morrisjs/morris.min.js"></script>
       <script src="<?php /*echo base_url()*/?>js/morris-data.js"></script>
    -->
       <!-- Custom Theme JavaScript -->
       <script src="<?php echo base_url()?>dist/js/sb-admin-2.js"></script>
       <script src="<?php echo base_url()?>dist/js/formValidation.js"></script>
       <script src="<?php echo base_url()?>dist/js/framework/bootstrap.js"></script>
       <script src="<?php echo base_url()?>js/bootstrap-multiselect.js"></script>

        <script src="<?php echo base_url()?>bower_components/js/moment-with-locales.js"></script>
        <script src="<?php echo base_url()?>bower_components/js/bootstrap-datetimepicker.js"></script>
        <script src="<?php echo base_url()?>bower_components/js/bootstrap-slider.js"></script>
        <script src="<?php echo base_url()?>bower_components/js/star-rating.min.js"></script>
        <script src="<?php echo base_url()?>bower_components/js/admin.js"></script>

    <script>
        $(document).ready(function () {

            $('#ins-rating').on('rating.change', function(event, value, caption) {
                console.log(value);
                console.log(caption);
            });

            $('.record_tbl').DataTable({
                responsive: true,
                paging: false,
                info:false
            });


        });
    </script>

</body>

</html>
