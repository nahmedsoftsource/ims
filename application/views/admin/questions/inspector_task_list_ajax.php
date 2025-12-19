<table class="table table-striped table-bordered table-hover record_tbl" >
    <thead>
    <tr>

       <!-- <th><?php /*echo lang('label_t_name')*/?></th>-->
        <th><?php echo lang('label_t_cat')?></th>
        <th><?php echo lang('label_t_ins_name')?></th>
        <th><?php echo lang('label_t_company')?></th>
        <th><?php echo lang('label_t_license_no')?></th>
        <th><?php echo lang('label_t_priority')?></th>
        <th><?php echo lang('label_t_due_date')?></th>
        <?php
        if(isset($status) && $status=="completed"){
            ?><th><?php echo lang('label_t_completed_date')?></th><?php
        }
        ?>
        <?php
        if(isset($status) && $status=="unfinished"){
            ?><th><?php echo lang('label_t_tstart_date')?></th><?php
        }
        ?>
        <?php
        if ($status == "completed") {
            ?>  <th><?php echo lang('label_t_result')?></th><?php
        } else {
            ?>  <th><?php echo lang('label_t_status')?></th><?php
        }
        ?>

        <th><?php echo lang('label_action')?></th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach($data as $k=>$value)
    {
        $task_status = $value['task_status'];
        $color_class = "";
        if ($value['task_status'] == 'completed') {
            if (is_array($value['violations']) && count($value['violations']) > 0) {
                $color_class = "violation_class";
                $task_status = lang('label_t_violation');
            } else if (is_array($value['warnings']) && count($value['warnings']) > 0) {
                $color_class = "warning_class";
                $task_status = lang('label_t_warning');
            } else {
                $task_status = lang('label_t_pass');
            }
        } else if ( $value["waiting_for_audit"]==1) {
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
        <tr class="<?php echo $color_class?>">
           <!-- <td><?php /*echo $value['task_name']*/?></td>-->
            <td><?php echo $value['type_name']?></td>
            <td>
                <?php
                foreach($inspectors as $Ins)
                {
                    $insData = explode(":", $Ins);
                    ?>
                    <a href="<?php echo base_url()?>admin/reports/inspector_report_details/<?php echo $insData[0]?>"> <?php echo (isset( $insData[1]) && isset( $insData[2]))?"(". $insData[2].") ".$insData[1]:""?></a><br>
                    <?php
                }?>
            </td>
            <td><a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['company_id']?>"><?php echo $value['company_name']?></a></td>
            <td><?php echo $value['license_info']?></td>
            <td><?php if($value['priority']==1){ echo lang('label_t_low'); }else if($value['priority']==2){ echo lang('label_t_medium');}else{ echo lang('label_t_high'); }?></td>

            <td><?php echo date("M d,Y h:i A", strtotime($value['due_date'])) ?></td>
            <?php
            if(isset($status) && $status=="completed"){
                ?><td><?php echo date("M d,Y h:i:s A", strtotime($value['completed_date'])) ?></td><?php
            }
            ?>

            <?php
            if(isset($status) && $status=="unfinished"){
                ?><td><?php  echo ($value['started_time']!="")?date('Y-m-d', strtotime($value['started_time'])):""?></td><?php
            }
            ?>
            <td><?php echo $task_status?></td>
            <td width="17%">

                <?php
                if($value['task_status']=='completed')
                {
                    ?>
                    <a href="<?php echo base_url()?>admin/task/result_details/<?php echo $value['list_id']?>/<?php echo $value['id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success no-border" title="Details"><i class="fa fa-eye"></i></a>
                    <?php
                }

                ?>


                <a href="#" data-toggle="modal" data-target="#myModal" data-task-id="<?php echo $value['id']?>" data-list-id="<?php echo $value['list_id']?>"   class="btn btn-outline btn-primary task_result_btn no-border" title="Summary"><i class="fa fa-list-alt"></i></a>

                <?php if(is_granted() && $value['task_status']!='completed'){?>



                    <?php if($value['task_status']=='notstarted' && $value["waiting_for_audit"]==0)
                    {?>
                        <a href="<?php echo base_url() ?>admin/task/edit_task/<?php echo $value['id'] ?>"
                           class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>
                    <?php } ?>

                <?php } ?>
            </td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>