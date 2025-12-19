<div class="dataTable_wrapper company_listing" id="company_listing">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>
            <th><?php echo lang('label_com_activity_code')?></th>
            <th><?php echo lang('label_com_ac_name')?></th>
            <th><?php echo lang('label_com_ac_name_arabic')?></th>
            <th><?php echo lang('label_com_ac_total')?></th>

        </tr>
        </thead>
        <tbody>
        <?php
        foreach($data as $k=>$value)
        {
            ?>
            <tr class="odd gradeX">
                <td><?php echo $value['activity_code']?></td>
                <td><?php echo $value['activity_name']?></td>
                <td><?php echo $value['activity_name_arabic']?></td>
                <td><?php echo $value['total_companies']?></td>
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