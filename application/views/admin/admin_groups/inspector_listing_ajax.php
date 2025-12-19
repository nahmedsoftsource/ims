<div class="dataTable_wrapper">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>
            <th><?php echo lang('name')?></th>
            <th><?php echo lang('employee_id')?></th>
            <th><?php echo lang('username')?></th>
            <th><?php echo lang('assigned_group')?></th>
            <th><?php echo lang('label_action')?></th>
            <th><?php echo lang('status')?></th>
        </tr>
        </thead>
        <tbody>
        <?php
        if(isset($data) && is_array($data) && count($data) > 0)
        {
            foreach($data as $value)
            {
                ?>
                <tr class="odd gradeX">
                    <td><?php echo $value['first_name']?></td>
                    <td><?php echo ($value['employee_id']!="")?$value['employee_id']:""?></td>
                    <td><?php echo ($value['username']!="")?$value['username']:""?></td>
                    <td><?php echo ($value['group_name']!="")?$value['group_name']:""?></td>
                    <td><?php echo  ($value['is_active']==1)?lang("active"):lang("inactive")?></td>

                    <td>

                        <a href="<?php echo base_url() ?>admin/group_inspectors/edit_inspector/<?php echo $value['id'] ?>"
                           class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>


                    </td>




                    </td>
                </tr>
                <?php
            }
        }

        ?>
        </tbody>
    </table>
</div>

<div class="row"><div class="col-sm-12">
        <?php   if(isset($to_no) &&  $to_no > 0){
        ?>
        <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo isset($start_no)?$start_no:0;?> to <?php echo $to_no;?> of <?php echo isset($total_no)?$total_no:0;?> records</div></div>
    <?php } ?>
    <div class="col-sm-12">
        <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
            <?php
            echo isset($links)?$links:"";
            ?>
        </div></div></div>

<!-- /.table-responsive -->