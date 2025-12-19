<table class="table table-striped table-bordered table-hover record_tbl_spec" >
        <thead>
            <tr>
                <th>Company</th>
                <th>Task Name</th>
                <th>Rating</th>
                <th>Date</th>

            </tr>
        </thead>
        <tbody>
           <?php
           foreach($data as  $k=>$value)
           {
            ?>
            <tr class="odd gradeX">
                <td><a href="#"  data-id="<?php echo $value['company_id']?>"  class="company_details"><?php echo $value['company_name']?></a></td>
                <td><?php echo  $value['task_name']; ?></td>
                <td><?php echo  $value['rating']; ?></td>
                <td><?php echo date('d-m-Y', strtotime($value['entry_datetime']));?></td>
             </tr>
            <?php
           }
          ?>
        </tbody>
    </table>