<style>
    .violation_class{
        background-color: #f7dcdc !important;
    }
    .warning_class{
        background-color: #f0e1ae !important;
    }

</style>
<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header">Task Result List</h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">


                         <div class="col-lg-2">
                          <select name="completed_task_filter" id="completed_task_filter" class="form-control">
                              <option value="">All Tasks</option>
                              <option value="successfull">Successfull</option>
                              <option value="warning" >Warning</option>
                              <option value="violation">Violation</option>
                              <option value="waiting_for_audit">Waiting For Audit</option>
                              <option value="audited">Audited</option>
                          </select>
                      </div>
                          <br clear="all">


                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                         <!-- <th>Inspector Name</th>-->
                                          <th>Task</th>
                                          <th>Due Date</th>
                                          <th>Status</th>
                                          <!--<th>Question List</th>
                                          <th>Company</th>
                                          <th>Group</th>-->
                                          <th>Action</th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $k=>$value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                         <!-- <td><?php /*echo $value['inspector_name']*/?></td>-->
                                          <td><?php echo $value['task_name']?></td>
                                          <td><?php echo $value['due_date']?></td>
                                          <td><?php if($value['task_status'] =='completed'){ echo 'Completed'; }else if($value['task_status']=='waiting_for_approval'){ echo "Waiting for Approval"; }else if($value['task_status']=="waiting_for_audit") { echo "Waiting for Audit" ; }?></td>
                                          <!--<td><?php /*echo $value['list_title']*/?></td>
                                          <td><?php /*echo $value['company_name']*/?></td>
                                          <td><?php /*echo $value['group_name']*/?></td>-->
                                         <td>

                                             <?php
                                             if($value['task_status']=='waiting_for_approval')
                                             {
                                               ?>
                                                 <a href="<?php echo base_url()?>admin/task/approve_task/<?php echo $value['id']?>"  class="btn btn-outline btn-primary">Approve Task</a>

                                             <?php
                                             }

                                           /*  if($value['task_status']=='completed' || $value['task_status']=='waiting_for_approval')
                                             {
                                               */?>
                                                 <a href="<?php echo base_url()?>admin/task/result_details/<?php echo $value['list_id']?>/<?php echo $value['id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success">Details</a>
<!--
                                             <?php
/*                                             }
                                             else
                                             {
                                             */?>   <a href="<?php /*echo base_url()*/?>admin/question/view_list_questions/<?php /*echo $value['list_id']*/?>"  data-id="<?php /*echo $value['list_id']*/?>"  class="btn btn-outline btn-success">View Questions</a>--><?php
/*                                             }
                                             */?>

                                             <a href="#" data-toggle="modal" data-target="#myModal<?php echo $k?>"   class="btn btn-outline btn-primary">Result</a>

                                             <?php
                                             if($value['task_status']=='notstarted' || $value['task_status']=='reschedule')
                                             {
                                             ?>
                                             <a href="#"  data-id="<?php echo $value['id']?>" data-type="task" class="btn btn-outline btn-danger delete_btn no-border"><i class="fa fa-times"></i> Delete</a>
                                             <?php } ?>


                                            </tr>
                                      <?php
                                     }
                                    ?>
                                  </tbody>
                              </table>
                          </div>

                          <div class="row"><div class="col-sm-12">
                                  <!--<div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing 51 to 57 of 57 entries</div></div>-->
                              <div class="col-sm-12">
                                  <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                                      <?php
                                      echo $links;
                                      ?>
                                      <!--<ul class="pagination">
                                          <li class="paginate_button previous" aria-controls="dataTables-example" tabindex="0" id="dataTables-example_previous"><a href="#">Previous</a></li>
                                          <li class="paginate_button " aria-controls="dataTables-example" tabindex="0"><a href="#">1</a></li>
                                          <li class="paginate_button " aria-controls="dataTables-example" tabindex="0"><a href="#">2</a></li>
                                          <li class="paginate_button " aria-controls="dataTables-example" tabindex="0"><a href="#">3</a></li>
                                          <li class="paginate_button " aria-controls="dataTables-example" tabindex="0"><a href="#">4</a></li>
                                          <li class="paginate_button " aria-controls="dataTables-example" tabindex="0"><a href="#">5</a></li>
                                          <li class="paginate_button active" aria-controls="dataTables-example" tabindex="0"><a href="#">6</a></li>
                                          <li class="paginate_button next disabled" aria-controls="dataTables-example" tabindex="0" id="dataTables-example_next"><a href="#">Next</a></li>
                                      </ul>--></div></div></div>

                          <!-- /.table-responsive -->

                      </div>
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>
      <!-- /#page-wrapper -->

  </div>

    <!-- Modal -->

    <?php
    foreach($data as  $key=>$task)
    {
        $extra_code = "";
               $t_status = $task['task_status'];
               $c_class  = "";
               if($task['task_status'] =="completed")
               {
                   if (is_array($value['violations']) && count($value['violations']) > 0) {
                       $c_class = "violation_class";
                       $t_status = "Have Violation";
                       $extra_code = "<tr><th>Violation</th><td>";
                       foreach($value['violations'] as $violation)
                       {
                           $extra_code.= "Amount: ".$violation['first_amount']."<br> Code: ".$violation['violation_code']."<br> Name: ".$violation['violation_name'];
                       }
                       $extra_code.="</td></tr>";

                   } else if (is_array($value['warnings']) && count($value['warnings']) > 0) {
                       $c_class = "warning_class";
                       $t_status = "Have Warning";

                       $extra_code = "<tr><th>Violation</th><td>";
                       foreach ($value['warnings'] as $warning) {
                           $extra_code .= "Duration : " . $warning['warning_duration'] . "<br>";
                       }
                       $extra_code .= "</td></tr>";

                   } else {
                       $t_status = "Successfull";
                   }

               }
        else if($task['task_status'] == "waiting_for_audit")
        {
            $t_status = "Waiting for Audit";
        }



      ?>
        <div class="modal " id="myModal<?php echo $key?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title"><?php echo $task['task_name']?></h4>
                      </div>
                      <div class="modal-body">
                          <table class="table table-striped table-bordered table-hover ">
                                 <tbody>

                                 <tr class="even gradeX <?php echo $c_class?>">
                                     <th>Status</th>
                                     <td><?php echo $t_status ?></td>
                                 </tr>
                                 <?php echo $extra_code?>
                                 <tr class="even gradeX">
                                     <th>Task Name</th>
                                     <td><?php echo $task['task_name'] ?></td>
                                 </tr>

                                 <tr class="odd gradeX">
                                     <th>Due Date</th>
                                     <td><?php echo $task['due_date'] ?></td>
                                 </tr>
                                 <tr class="odd gradeX">
                                     <th>Question List</th>
                                     <td><a href="<?php echo base_url()?>admin/task/result_details/<?php echo $task['list_id']."/".$task['id']?>"> <?php echo $task['list_title'] ?></a></td>
                                 </tr>
                                 <tr class="odd gradeX">
                                     <th>Inspector Name</th>
                                     <td><a href="<?php echo base_url()?>admin/inspector/inspector_details/<?php echo $task['inspector_id']?>" ><?php echo $task['inspector_name'] ?></a></td>
                                 </tr>
                                 <tr class="odd gradeX">
                                      <th>Task Auditor Name</th>
                                      <td><a href="<?php echo base_url()?>admin/inspector/inspector_details/<?php echo $task['auditor_id']?>" ><?php echo $task['auditor_name'] ?></a></td>
                                  </tr>
                                 <tr class="odd gradeX">
                                     <th>Company</th>
                                     <td><a href="<?php echo base_url()?>admin/company/company_details/<?php echo $task['company_id']?>"> <?php echo $task['company_name'] ?></a></td>
                                 </tr>
                                 <tr class="even gradeX">
                                     <th>Inspector Task Points</th>
                                     <td><?php echo $task['points_for_inspector'] ?></td>
                                 </tr>
                                 <tr class="odd gradeX">
                                     <th>Company Task Points</th>
                                     <td><?php echo $task['points_for_company'] ?></td>
                                 </tr>
                                 <tr class="even gradeX">
                                     <th>Inspector Earned Points</th>
                                     <td><?php echo $task['inspector_earned_points'] ?></td>
                                 </tr>
                                 <tr class="odd gradeX">
                                     <th>Company Earned Points</th>
                                     <td><?php echo $task['company_earned_points'] ?></td>
                                 </tr>


                                 </tbody>
                             </table>
                      </div>
                      <div class="modal-footer">
                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      </div>
                  </div>
                  <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->
    <?php
    }
    ?>


