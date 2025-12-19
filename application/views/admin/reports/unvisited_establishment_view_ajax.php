<div class="dataTable_wrapper company_listing" id="company_listing">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>
            <th><?php echo lang('label_com_name_eng')?></th>
            <th><?php echo lang('label_com_name_arabic')?></th>
            <th><?php echo lang('label_com_license')?></th>
            <th><?php echo lang('label_est_issue_date')?></th>
            <th><?php echo lang('label_est_expiry_date')?></th>
            <th ><?php echo lang('label_com_activity_code')?></th>

        </tr>
        </thead>
        <tbody>
        <?php
        foreach($data as $k=>$value)
        {
            $inactiveFrom = "";
            $inactiveTo = "";

            /*  if($value['inactive_edate']!="" && strtotime($value['inactive_edate']) >= strtolower(date("Y-m-d", time())))
              {

              }*/

            ?>
            <tr class="odd gradeX">
                <td><a href="<?php  echo base_url()?>admin/reports/company_report_details/<?php echo $value["id"]?>" ><?php echo $value['company_name']?></a></td>
                <td><a href="<?php  echo base_url()?>admin/reports/company_report_details/<?php echo $value["id"]?>" ><?php echo $value['company_name_arabic']?></a></td>
                <td><?php echo $value['license_info']?></td>
                <td><?php echo $value['license_issue_date']?></td>
                <td><?php echo $value['license_expire_date']?></td>
                <td><?php echo $value['activity_code']?></td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
</div>
<div class="row"><div class="col-sm-12">
        <?php   if($to_no > 0){
        ?>
        <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo $start_no;?> to <?php echo $to_no;?> of <?php echo $total_no;?> records</div></div>
    <?php } ?>
    <div class="col-sm-12">

        <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
            <?php
            echo $links;
            ?>
        </div></div></div>