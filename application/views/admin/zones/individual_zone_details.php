
<table class="table table-striped table-bordered table-hover ">
    <tbody>
    <tr class="even gradeX">
        <th><?php echo lang('zone_name')?></th>
        <td><?php echo (isset($data["zone_name"]))?$data["zone_name"]:"" ?></td>
    </tr>
    <tr class="even gradeX">
        <th><?php echo lang('zone_name_arabic')?></th>
        <td><?php echo (isset($data["zone_name_arabic"]))?$data["zone_name_arabic"]:"" ?></td>
    </tr>
    <tr class="even gradeX">
        <th><?php echo lang('label_t_ins_name')?></th>
        <td><?php echo (isset($data["first_name"]))?$data["first_name"]:"" ?></td>
    </tr>
    <tr class="even gradeX">
        <th><?php echo lang('zone_start_date')?></th>
        <td><?php echo (isset($data["start_date"]))?date("M d,Y h:i A", strtotime($data['start_date'])):"" ?></td>
    </tr>
    <tr class="even gradeX">
        <th><?php echo lang('zone_due_date')?></th>
        <td><?php echo (isset($data["due_date"]))?date("M d,Y h:i A", strtotime($data['due_date'])):"" ?></td>
    </tr>

    <tr class="even gradeX">
        <th><?php echo lang('zone_status')?></th>
        <td>
            <?php
            if(isset($data["zone_status"])){

                if(strtolower($data["zone_status"])=="notstarted"){
                    echo "Not Started";
                }else if(strtolower($data["zone_status"])=="on_way"){
                    echo "On Way";
                }else if(strtolower($data["zone_status"])=="started"){
                    echo "Started";
                }else if(strtolower($data["zone_status"])=="completed"){
                    echo "Completed";
                }
            }
            ?>

        </td>
    </tr>
    <?php
    if(isset($data["zone_status"]) && $data["zone_status"]=="completed"){
      ?>
        <tr class="even gradeX">
            <th><?php echo lang('started_date_time')?></th>
            <td><?php  if(isset($data["started_datetime"]) && $data["started_datetime"]!=""){
                echo date("M d,Y h:i A", strtotime($data['started_datetime']));
            }else if(isset($data["completed_datetime"]) && $data["completed_datetime"]!=""){
                    echo date("M d,Y h:i A", strtotime($data['completed_datetime']));
                }

                 ?></td>
        </tr>
        <tr class="even gradeX">
            <th><?php echo lang('completed_date_time')?></th>
            <td><?php echo (isset($data["completed_datetime"]))?date("M d,Y h:i A", strtotime($data['completed_datetime'])):"" ?></td>
        </tr>
        <?php
        if(isset($data["totalTasks"]) &&  $data["totalTasks"]>0){
          ?>

            <tr class="even gradeX">
                <th><?php echo lang('total_tasks')?></th>
                <td><?php echo $data["totalTasks"]?></td>
            </tr>

            <?php
        }
        ?>


        <?php
    }
    ?>
</table>