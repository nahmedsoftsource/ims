<table class="table table-striped table-bordered table-hover record_tbl" >
  <thead>
      <tr>
          <th>Inspector</th>
          <th>Task</th>
          <th>Company</th>
          <th>Warning Duration</th>
          <th>Date</th>
          <th>Evidence</th>
          <th>Details</th>

      </tr>
  </thead>
  <tbody>
     <?php
     foreach($data as $k=>$value)
     {
     ?>
      <tr class="odd gradeX warning_class">
         <!-- <td><?php /*echo $value['name']*/?></td>-->
          <td><a href="#"  data-id="<?php echo $value['inspector_id']?>"  class="inspector_details"><?php echo $value['name']?></a></td>

          <td><?php echo $value['task_name']?></td>
          <!--<td><?php /*echo $value['company_name']*/?></td>-->
          <td><a href="#"  data-id="<?php echo $value['company_id']?>"  class="company_details"><?php echo $value['company_name']?></a></td>
          <td><?php echo $value['warning_duration']?></td>
          <td><?php echo date('d-m-Y', strtotime($value['entry_datetime']))?></td>
          <td> <a href="#"  data-toggle="modal" data-target="#myModal<?php echo $k?>"   class="btn btn-outline btn-success">View Evidence</a>
           </td>
           <td><a href="<?php echo base_url()?>admin/violation/result/<?php echo $value['list_id']?>/<?php echo $value['task_id']?>/warning"   class="btn btn-outline btn-primary">Detail</a></td>

          </tr>
      <?php
     }
    ?>
  </tbody>
</table>