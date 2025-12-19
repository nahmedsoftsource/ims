<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header">Violation Report</h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->



    <div class="row">
        <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                               <h4>Violation Report</h4>
                               <div class="row clearfix">
                                   <form id="task_report_form"  method="post">
                                   <div class="col-lg-3">
                                     <input class="ajax-violation-filter violation-rep-by-id report_filter" name="violation_id" id="violation_id"  placeholder="All Violations">
                                     </div>

                                   <div class="col-lg-2">
                                       <div class='input-group date' id='datetimepicker6'>
                                           <input type='text' class="form-control report_filter" id="start_date"
                                                  name="start_date" value="" placeholder="<?php echo lang('label_ins_inactive_from')?>"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                       </div>

                                   </div>
                                   <div class="col-lg-2">

                                       <div class='input-group date' id='datetimepicker7'>
                                           <input type='text' class="form-control report_filter" id="end_date"
                                                  name="end_date" value="" placeholder="<?php echo lang('label_ins_end_date')?>"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                       </div>

                                   </div>
                                       </form>
                                   <a href="#"  class="btn btn-primary btn-success clear_filters_for_report"><i class="fa fa-eraser"></i> <?php echo lang('label_t_clear_filter')?></a>




                               </div>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body">
                                <div class="dataTable_wrapper violation_report">
                                    <table class="table table-striped table-bordered table-hover record_tbl_spec">
                                       <thead>
                                        <tr>
                                            <th>Company Name</th>
                                            <th>Violation Code</th>
                                            <th>Violation Name</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                        </tr>
                                       </thead>
                                        <tbody>
                                        <?php
                                        $total_amount = 0;
                                        foreach ($data as $value) {
                                            $total_amount +=$value['first_amount'];
                                            ?>

                                            <tr class="even gradeX">
                                                <td><a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['company_id']?>"> <?php echo $value['company_name'] ?></a></td>
                                                <td><?php echo $value['violation_code'] ?></td>
                                                <td><?php echo $value['violation_name'] ?></td>
                                                <td><?php echo $value['first_amount'] ?></td>
                                                <td><?php echo  $value['entry_datetime'] ?></td>

                                            </tr>
                                        <?php } ?>

                                        </tbody>
                                    </table>
                                    <div class="row">
                                        <div class="col-lg-4"><b>Total</b></div>
                                        <div class="col-lg-2"><b><?php echo $total_amount ?></b></div>
                                    </div>
                                </div>


                            <!-- /.panel-body -->
                        </div>
                        <!-- /.panel -->
                    </div>
                    <!-- /.col-lg-12 -->
                </div>

    </div>

        </div>
      <!-- /#page-wrapper -->

  </div>

<link href="https://cdn.datatables.net/1.10.10/css/jquery.dataTables.min.css rel="stylesheet">
     <link href="https://cdn.datatables.net/buttons/1.1.0/css/buttons.dataTables.min.css" rel="stylesheet">
         <script src="https://cdn.datatables.net/1.10.10/js/jquery.dataTables.min.js"></script>
       <script src="https://cdn.datatables.net/buttons/1.1.0/js/dataTables.buttons.min.js"></script>
       <script src="//cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
       <script src="//cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
       <script src="//cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
       <script src="//cdn.datatables.net/buttons/1.1.0/js/buttons.html5.min.js"></script>
       <script src="//cdn.datatables.net/buttons/1.1.0/js/buttons.print.min.js"></script>
       <script src="//cdn.datatables.net/buttons/1.1.0/js/buttons.colVis.min.js"></script>

<script src="<?php echo base_url()?>bower_components/raphael/raphael-min.js"></script>
<script src="<?php echo base_url()?>bower_components/morrisjs/morris.min.js"></script>





<script>
    $(document).ready(function(){

        $('.record_tbl_spec').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excelHtml5',
                'csvHtml5'


            ],
            responsive: true,
            paging: false,
            info: false
        });


        $('.ajax-violation-filter').select2({
            placeholder: "Select Company",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/violation/searchViolationByName/",
                dataType: 'json',
                quietMillis: 100,
                data: function (term) {
                    return {
                        query: term,
                        csrf_dtcm_token:csrf_token
                    };
                },
                results: function (data) {
                    var results = [];
                    $.each(data.data, function(index, item){
                        results.push({
                            id: item.id,
                            text: item.text
                        });
                    });
                    return {
                        results: results
                    };
                }
            }
        });

        $('#datetimepicker6').datetimepicker({format: 'YYYY-MM-DD'});
        $('#datetimepicker7').datetimepicker({
            format: 'YYYY-MM-DD'

        });

        $('#datetimepicker8').datetimepicker({format: 'YYYY-MM-DD',  minDate: moment()});
        $('#datetimepicker9').datetimepicker({
            format: 'YYYY-MM-DD'


        });


        $("#datetimepicker6").on("dp.change", function (e) {

            $('#datetimepicker7').data("DateTimePicker").minDate(e.date);
        });

        $("#datetimepicker8").on("dp.change", function (e) {

            $('#datetimepicker9').data("DateTimePicker").minDate(e.date);
        });

        $(".report_filter").bind("blur change", function () {
            filterViolationReport();
        })

        $(".clear_filters_for_report").bind("click", function () {
            $('#task_report_form')[0].reset();
            $(".select2").select2("val", "");
            $(".ajax-violation-filter").find("span").html("All Violations")
            filterViolationReport();
        })



    })

</script>

