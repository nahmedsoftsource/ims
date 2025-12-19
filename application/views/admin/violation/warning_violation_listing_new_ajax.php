<table class="table table-striped table-bordered table-hover record_tbl" >
      <thead>
          <tr>
              <th>Inspector</th>
              <th>Company</th>
              <th>Violation Name</th>
              <th>Violation Amount</th>

              <th>Date</th>
              <th>Evidence</th>
              <th>Details</th>

          </tr>
      </thead>
      <tbody>
         <?php
         foreach($data as  $k=>$value)
         {
             if ($value['type'] == "violation") {
                 $color_class = "violation_class";
             } else {
                 $color_class = "warning_class";
             }
         ?>
          <tr class="odd gradeX <?php echo $color_class?>">
              <td><a href="#"  data-id="<?php echo $value['inspector_id']?>"  class="inspector_details"><?php echo $value['name']?></a></td>
              <td><a href="#"  data-id="<?php echo $value['company_id']?>"  class="company_details"><?php echo $value['company_name']?></a></td>
              <td><?php if($value['type']=="violation"){ echo $value['violation_name'];  }?></td>
              <td><?php if($value['type']=="violation"){ echo $value['first_amount']; } ?></td>
              <td><?php echo date('d-m-Y', strtotime($value['entry_datetime']));?></td>
              <td> <a href="#"  data-toggle="modal" data-target="#myModal<?php echo $k?>"   class="btn btn-outline btn-success">View Evidence</a>
              </td>
              <td><a href="<?php echo base_url()?>admin/violation/result/<?php echo $value['list_id']?>/<?php echo $value['task_id']."/".$value['type']?>"   class="btn btn-outline btn-primary">Details</a></td>
           </tr>
          <?php
         }
        ?>
      </tbody>
  </table>