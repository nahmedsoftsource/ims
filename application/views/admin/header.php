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
    <METAHTTP-EQUIV="Pragma" CONTENT="no-cache">
    <META HTTP-EQUIV="Cache-Control" CONTENT="no-cache">
    <META HTTP-EQUIV="Pragma-directive" CONTENT="no-cache">
    <META HTTP-EQUIV="Cache-Directive" CONTENT="no-cache">
    <META HTTP-EQUIV="Expires" CONTENT="0">
	

    <title>E-Inspection</title>

    <!-- Bootstrap Core CSS -->
    <link href="<?php echo base_url()?>bower_components/bootstrap/dist/css/bootstrap.min.css?id=5600342" rel="stylesheet">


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
    <link href="<?php echo base_url()?>css/custom.css?id=4009723" rel="stylesheet">


<style>
    .page-header, .panel-heading{
        color: #606466 !important;
    }
    .dataTable_wrapper th{
        color: #606466 !important;
        background-color: #d3e9fb !important;
        font-size: 12px !important;
    }
    .dataTable_wrapper .table-bordered>thead>tr>th
    {
        border: 1px solid #d3e9fb !important;
    }
    .dataTable_wrapper .table>thead>tr>th{
        border-bottom: 2px solid #d3e9fb !important;
    }
    .odd_class{
       background-color: #d3e9fb !important;
    }
    .custom_establishment{
        max-height: 100px !important;
        overflow: auto !important;
        border: 1px solid #ccc;
        padding-left: 15px;
        padding-bottom: 5px;
        border-radius: 4px;
        padding-top: 10px;
        width: 82%;
    }

    .custom_establishment_map {
        max-height: 100px !important;
        overflow: auto !important;
        border: 1px solid #ccc;
        padding-left: 15px;
        padding-bottom: 5px;
        border-radius: 4px;
        padding-top: 10px;
        margin-left: 14px;
        width: 46%;
    }

    .custom_establishment_container{
        padding-left: 30px;
    }
    .searched_est_container, .epermit_searched_est_container{
        max-height: 300px;
        overflow: auto;
    }
    .glyphicon-asterisk{
        font-size: 9px;
        color: #a94442;

    }

    .top-buffer{
        margin-top: 20px;
    }
    .company_divider{

        height: 1px;
        margin: 10px 0;
        overflow: hidden;
        background-color: #e5e5e5;
    }

    .form-group.required .control-label:after {
        content:"*";
        color:red;
    }

    .topbar .dropdown-list .dropdown-header {
        background-color: #4e73df;
        border: 1px solid #4e73df;
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
        color: #fff;
    }
    .topbar .dropdown-list .dropdown-item {
        white-space: normal;
        padding-top: 0.5rem;
        padding-bottom: 0.5rem;
        border-left: 1px solid #e3e6f0;
        border-right: 1px solid #e3e6f0;
        border-bottom: 1px solid #e3e6f0;
        line-height: 1.3rem;
    }

    .topbar .dropdown .dropdown-menu {
        width: calc(100% - 1.5rem);
        right: 0.75rem;
    }
   /*  .table {
    word-break: break-all !important;
    } */



</style>
    <script>var base_url = "<?php echo base_url()?>";


        var csrf_token  = "<?php echo $this->security->get_csrf_hash();?>";
    </script>
    <!-- jQuery -->
        <!--<script src="<?php /*echo base_url()*/?>bower_components/jquery/dist/jquery.min.js"></script>-->
       <script src="<?php echo base_url()?>bower_components/jquery/dist/jquery-3.6.0.min.js?id=323"></script>



    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
       <!-- <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>-->
    <![endif]-->

</head>
<body>
