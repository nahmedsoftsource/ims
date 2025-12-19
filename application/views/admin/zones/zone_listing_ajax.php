<div class="dataTable_wrapper">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>
            <th><?php echo lang('zone_name')?></th>
            <th><?php echo lang('zone_name_arabic')?></th>
            <th><?php echo lang('zone_status')?></th>
            <th><?php echo lang('label_action')?></th>
        </tr>
        </thead>
        <tbody>
        <?php
        foreach($data as $value)
        {
            $status =  ($value["zone_status"]=="active")?"checked":"";
            ?>
            <tr class="odd gradeX">
                <td><?php echo $value['zone_name']?></td>
                <td><?php echo $value['zone_name_arabic']?></td>
                <td><input type="checkbox" name="status-checkbox" data-on-text="Active"  data-id="<?php echo $value["id"]?>"  data-off-text="Inactive" class="zone-status-btn" <?php echo $status?>></td>
                <td>
                    <!-- <a href="#" data-id="<?php /*echo $value["id"] */?>" data-type="zone"
                                                 class="btn btn-outline btn-danger delete_btn no-border">
                                                  <i class="fa fa-times"></i> </a>-->
                    <a href="<?php echo base_url() ?>admin/zones/editZone/<?php echo $value["id"] ?>"
                       class="btn btn-outline btn-info no-border"><i class="fa fa-edit"></i></a></td>


                </td>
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