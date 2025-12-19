<div class="dataTable_wrapper inspector_filter_tbl">
    <table class="table table-striped table-bordered table-hover attendance_record_tbl" >
        <thead>
        <tr >
            <th><?php echo lang('label_ins_name')?></th>
            <th style="width: 55px"><?php echo lang('label_date')?></th>
            <th><?php echo lang('label_active_time')?></th>
            <th><?php echo lang('label_ins_inactive_time')?></th>
            <th><?php echo lang('label_first_task')?></th>
            <th><?php echo lang('label_last_task')?></th>
            <th><?php echo lang('label_active_hours')?></th>
            <th><?php echo lang('label_inactive_hours')?></th>
            <th><?php echo lang('label_completed_tasks')?></th>
            <th><?php echo lang('label_action')?></th>


            <!--<th><?php /*echo lang('label_action')*/?></th>-->
        </tr>
        </thead>
        <tbody>
        <?php
        foreach($data as $value)
        {
            ?>
            <tr class="odd gradeX">
                <td><?php echo $value['first_name']?></td>
                <td><?php echo ($value['date']!="")?$value['date']:""?></td>
                <td><?php echo ($value['active']!="") ?date("h:i A", strtotime($value['active'])):""?></td>
                <td><?php echo ($value['inactive']!="") ?date("h:i A", strtotime($value['inactive'])):""?> </td>
                <td><?php echo ($value['task_started']!="") ?date("h:i A", strtotime($value['task_started'])):""?></td>
                <td><?php echo ($value['task_completed']!="") ?date("h:i A", strtotime($value['task_completed'])):""?></td>
                <td><?php echo (isset($value["checkin"]) && $value["checkin"]!="")?gmdate("H:i:s", $value["checkin"]):""?></td>
                <td><?php echo (isset($value["checkout"]) && $value["checkout"]!="")?gmdate("H:i:s", $value["checkout"]):""?></td>
                <td><?php echo $value["performed_tasks"]?></td>
                <td><a href="<?php echo base_url()?>admin/task/results?date=<?php echo $value['date']?>&inspectorID=<?php echo $value["id"]?>" class="btn btn-outline btn-success no-border" target="_blank" title="Show Performed Tasks"><i class="fa fa-eye"></i></a> </td>





            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
</div>