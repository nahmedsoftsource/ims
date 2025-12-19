<div class="dataTable_wrapper company_listing" id="company_listing">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>
            <th><?php echo lang('label_com_ins_name')?></th>
            <th><?php echo lang('label_ins_inactive_from')?></th>
            <th><?php echo lang('label_ins_inactive_to')?></th>
            <th><?php echo lang('label_ins_inactive_notes')?></th>

        </tr>
        </thead>
        <tbody>
        <?php
        foreach($data as $k=>$value)
        {
            ?>
            <tr class="odd gradeX">
                <td><?php echo $value['first_name']?></td>
                <td><?php echo $value['inactive_sdate']?></td>
                <td><?php echo $value['inactive_edate']?></td>
                <td><?php echo $value['inactive_note']?></td>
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