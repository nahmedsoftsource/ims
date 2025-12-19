<table class="table table-striped table-bordered table-hover record_tbl_spec" >
    <thead>
    <tr>
        <th><?php echo lang('label_ins_list_title')?></th>
        <th><?php echo lang('label_t_ins_name')?></th>
        <th><?php echo lang('label_ins_due_date')?></th>
        <th><?php echo lang('label_ins_status')?></th>



    </tr>
    </thead>
    <tbody>
    <?php
    foreach($data as $k=>$value)
    {

        $task_status = $value['task_status'];
        $color_class = "";
        if ($value['task_status'] == 'completed') {
            if (isset($value['violations']) && $value['violations']) {
                $color_class = "violation_class";
                $task_status = lang('label_t_violation');
            } else {
                $task_status = lang('label_t_pass');
            }
        } else if ($value["waiting_for_audit"]==1) {
            $task_status = lang('label_t_w_audit');
        } else if ($value['task_status'] == "on_way") {
            $task_status = lang('label_t_on_way');
        } else if ($value['task_status'] == "notstarted") {
            $task_status = lang('label_t_not_started');
        }else if ($value['task_status'] == "unfinished") {
            $task_status = lang('label_t_incomplete');
        }

        $inspectors =  array();
        $inspectors = explode(",", $value['inspectors']);

        ?>
        <tr class="odd gradeX">

            <td><?php echo $value['list_title']?></td>
            <td>
                <?php
                foreach($inspectors as $Ins)
                {
                    $insData = explode(":", $Ins);
                    ?>
                    <a href="<?php echo base_url()?>admin/reports/inspector_report_details/<?php echo $insData[0]?>"> <?php echo $insData[1]?></a><br>
                    <?php
                }?>
            </td>
            <td><?php echo $value['due_date']?></td>
            <td><?php echo $task_status?></td>



        </tr>
        <?php
    }
    ?>
    </tbody>
</table>