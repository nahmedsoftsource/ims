<table class="table table-striped table-bordered table-hover record_tbl_spec" >
    <thead>
    <tr>
        <th><?php echo lang('label_com_ins_name')?></th>
        <th><?php echo lang('label_com_task')?></th>
        <th><?php echo lang('label_com_due_date')?></th>
        <th><?php echo lang('label_com_status')?></th>
        <th><?php echo lang('label_com_list_title')?></th>
        <th><?php echo lang('label_action')?></th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach($tasks as $k=>$value)
    {
        $task_status = $value['task_status'];
        $color_class = "";
        if($value['task_status'] =='completed')
        {
            if (is_array($value['violations']) && count($value['violations']) > 0) {
                $color_class = "violation_class";
                $task_status = "Violation";
            } else if (is_array($value['warnings']) && count($value['warnings']) > 0) {
                $color_class = "warning_class";
                $task_status = "Warning";
            }
            else
            {
                $task_status = "Pass";
            }
        }

        ?>
        <tr class="odd gradeX <?php echo $color_class?>">
            <td><a href="<?php echo base_url()?>admin/inspector/inspector_details/<?php echo $value['inspector_id']?>" ><?php echo $value['inspector_name']?></a></td>
            <td><?php echo $value['task_name']?></td>
            <td><?php echo $value['due_date']?></td>
            <td><?php echo $task_status?></td>
            <td><?php echo $value['list_title']?></td>


            <td>

                <?php
                if($value['task_status']=='completed')
                {
                    ?>
                    <a href="<?php echo base_url()?>admin/task/result_details/<?php echo $value['list_id']?>/<?php echo $value['id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success"><?php echo lang('label_detail')?></a>

                    <?php
                }
                else
                {
                    ?>   <a href="<?php echo base_url()?>admin/question/view_list_questions/<?php echo $value['list_id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success"><?php echo lang('label_com_view_q_list')?></a><?php
                }
                ?>
                <?php if(is_granted()){?>
                    <?php
                    if($value['task_status']=='notstarted' || $value['task_status']=='reschedule')
                    {
                        ?>
                        <a href="#"  data-id="<?php echo $value['id']?>" data-type="task" class="btn btn-outline btn-danger delete_btn no-border">
                            <i class="fa fa-times"></i> <?php echo lang('label_com_remove_task')?></a>
                    <?php } ?>

                    <?php
                    if(is_granted()) {
                        ?>
                        <a href="<?php echo base_url() ?>admin/task/edit_task/<?php echo $value['id'] ?>/<?php if ($value['task_status'] == 'completed') {
                            echo 'reschedule';
                        } ?>"
                           class="btn btn-outline btn-info"><?php if ($value['task_status'] == 'completed') {
                                echo 'Reschedule';
                            } else {
                                echo '<i class="fa fa-edit"></i> Edit';
                            } ?></a>
                        <?php
                    }
                    ?>
                <?php } ?>
            </td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>