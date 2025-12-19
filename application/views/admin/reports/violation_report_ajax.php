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