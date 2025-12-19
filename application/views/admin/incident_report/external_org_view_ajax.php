<div class="dataTable_wrapper company_listing" id="incident_listing">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>
            <th><?php echo lang('label_ext_name')?></th>
            <th><?php echo lang('label_ext_name_arabic')?></th>
            <th><?php echo lang('label_ext_email')?></th>


            <th><?php echo lang('label_action')?></th>
        </tr>
        </thead>
        <tbody>
        <?php
        foreach($data as $k=>$value)
        {
            ?>
            <tr class="odd gradeX">
                <td><?php echo $value["org_name"]?></td>
                <td><?php echo $value["org_name_arabic"]?></td>
                <td><?php echo $value["org_email"]?></td>

                <td>
                    <a href="#"  data-id="<?php echo $value['ID']?>" data-type="ext_org" class="btn btn-outline btn-danger delete_btn no-border" title="Remove">
                        <i class="fa fa-times"></i> </a>
                </td>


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