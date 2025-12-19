<table class="table table-striped table-bordered table-hover record_tbl_spec" >
    <thead>
    <tr>
        <th><?php echo lang('label_ins_list_title')?></th>
        <th><?php echo lang('label_company_freelance')?></th>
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
            if (is_array($value['violations']) && count($value['violations']) > 0) {
                $color_class = "violation_class";
                $task_status = lang('label_t_violation');
            } else if (is_array($value['warnings']) && count($value['warnings']) > 0) {
                $color_class = "warning_class";
                $task_status = lang('label_t_warning');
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


        ?>
        <tr class="odd gradeX">

            <td><?php echo $value['list_title']?></td>
            <td>

                <?php
                if(isset($value["driverName"]) && $value["driverName"]!="")
                {
                    ?>
                    <a href="#" class="freelance_driver_detail_btn" data-id="<?php echo $value["driverID"]?>"><?php echo $value['driverName']?></a>

                    <?php
                }else
                {
                    ?>
                    <a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['company_id']?>"><?php echo $value['company_name']?></a>
                    <?php
                }
                ?>

            </td>


            <td><?php
                if($value["task_status"]=="unfinished" || $value["task_status"]=="completed"){
                    echo date("Y-m-d h:i a", strtotime($value['started_time']));
                }else{
                    echo date("Y-m-d h:i a", strtotime($value['due_date']));
                }
               ?></td>
            <td><?php echo $task_status?></td>



        </tr>
        <?php
    }
    ?>
    </tbody>
</table>