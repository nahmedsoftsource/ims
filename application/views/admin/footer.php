<!-- /#wrapper -->
<style>
   /* body{
        background-color: #00bff3 !important;
    }
    .navbar-default{
        background-color: #00bff3 !important;

    }
    .navbar-default a{
        color: #fff;

    }
    .navbar-default a.active{
        color: #fff;
    }
    .sidebar ul li a.active{
        background-color: #00bff3;
    }*/



</style>
<style>
input[type="button"]
{
    outline:none !important;
}
</style>

   <!-- Bootstrap Core JavaScript -->
   <!--<script src="<?php /*echo base_url()*/?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>-->
   <!--<script src="<?php /*echo base_url()*/?>bower_components/bootstrap-4.0.0/dist/js/bootstrap.min.js"></script>-->

<script src="<?php echo base_url()?>bower_components/bootstrap-4.6.2/dist/js/bootstrap.min.js"></script>

   <!-- Metis Menu Plugin JavaScript -->
   <script src="<?php echo base_url()?>bower_components/metisMenu/dist/metisMenu.min.js"></script>


<!-- DataTables JavaScript -->
    <script src="<?php echo base_url()?>bower_components/datatables/media/js/jquery.dataTables.js?id=123456"></script>


<!--Bootstrap validation-->
    <script src="<?php echo base_url()?>js/jqBootstrapValidation.js"></script>
    <script src="<?php echo base_url()?>js/bootbox.min.js"></script>


   <!-- Morris Charts JavaScript -->
   <!--<script src="<?php /*echo base_url()*/?>bower_components/raphael/raphael-min.js"></script>
   <script src="<?php /*echo base_url()*/?>bower_components/morrisjs/morris.min.js"></script>
   <script src="<?php /*echo base_url()*/?>js/morris-data.js"></script>
-->
   <!-- Custom Theme JavaScript -->
   <script src="<?php echo base_url()?>dist/js/sb-admin-2.js"></script>
   <script src="<?php echo base_url()?>dist/js/formValidation.js?id=245"></script>
   <script src="<?php echo base_url()?>dist/js/framework/bootstrap.js"></script>
   <script src="<?php echo base_url()?>js/bootstrap-multiselect.js"></script>

<script src="<?php echo base_url()?>bower_components/js/moment-with-locales27.js"></script>
    <script src="<?php echo base_url()?>bower_components/js/bootstrap-datetimepicker.js?id=783349"></script>
    <script src="<?php echo base_url()?>bower_components/js/bootstrap-slider.js"></script>
    <script src="<?php echo base_url()?>bower_components/js/star-rating.min.js"></script>
    <script src="<?php echo base_url()?>js/select2.js"></script>
    <script src="<?php echo base_url()?>js/mandatoryIcon.min.js"></script>
    <script src="<?php echo base_url()?>js/bootstrap-toggle.min.js"></script>
    <script src="<?php echo base_url()?>js/jquery.slimscroll.min.js"></script>
    <script src="<?php echo base_url()?>bower_components/js/admin.js?id=<?php echo time()?>>"></script>




<script>
    $(document).ready(function () {

      /*  $('.select2').select2();*/
        $('.record_tbl').DataTable({
            responsive: true,
            paging: false,
            info:false,
            "order": []
        });


    });


    function PrintElem()
        {
            Popup($('#page-wrapper').html());
        }

        function Popup(data)
        {
            var mywindow = window.open('', 'new div', 'height=400,width=600');
            mywindow.document.write('<html><head><title>my div</title>');
            /*optional stylesheet*/ //mywindow.document.write('<link rel="stylesheet" href="main.css" type="text/css" />');
            mywindow.document.write('</head><body >');
            mywindow.document.write(data);
            mywindow.document.write('</body></html>');
            mywindow.print();
            mywindow.close();
            return true;
        }

</script>
<input type="hidden" id="delete_cancel" value="<?php echo lang("label_delete_cancel")?>">
<input type="hidden" id="delete_yes" value="<?php echo lang("label_delete_delete")?>">
<input type="hidden" id="delete_res" value="<?php echo lang("label_delete_response")?>">
<input type="hidden" id="delete_title" value="<?php echo lang("label_delete_title")?>">
<input type="hidden" id="delete_msg" value="<?php echo lang("label_delete_confirm")?>">
</body>

</html>
