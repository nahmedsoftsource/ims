<div class="col-lg-7">
                <div class="panel panel-default">
                    <div class="panel-heading">
                       Company Report
                       <!-- <a href="<?php /*echo base_url()*/?>admin/company/add_company" class="btn btn-primary  pull-right">Add Company</a>
                        <br clear="all">-->
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="dataTable_wrapper">
                            <table class="table table-striped table-bordered table-hover" >
                                        <tbody>

                                        <?php
                                        if($type==1)
                                        {
                                            if (is_array($violations) && count($violations) > 0) {
                                                $total = count($violations);

                                                ?>
                                                <tr>
                                                    <th>Total Violations</th>
                                                    <td colspan="3"><?php echo $total ?></td>

                                                </tr>
                                                <tr>
                                                    <th>Inspector Name</th>
                                                    <th>Task Name</th>
                                                    <th>Violation Code</th>
                                                    <th>Date</th>
                                                </tr>
                                                <?php
                                                foreach ($violations as $violation) {
                                                    ?>
                                                    <tr class="even gradeX">
                                                        <td><?php echo $violation['name'] ?></td>
                                                        <td><?php echo $violation['task_name'] ?></td>
                                                        <td><?php echo $violation['violation_code'] ?></td>
                                                        <td><?php echo $violation['due_date'] ?></td>

                                                    </tr>
                                                <?php } ?>
                                            <?php
                                            }
                                             }else if($type==2){
                                            if (is_array($inspections) && count($inspections) > 0) {
                                                $total = count($inspections);

                                                ?>
                                                <tr>
                                                    <th>Total Inspections</th>
                                                    <td colspan="5"><?php echo $total ?></td>

                                                </tr>
                                                <tr>
                                                    <th>Inspector Name</th>
                                                    <th>Task Name</th>
                                                    <th>Date</th>
                                                    <th>Totla Points</th>
                                                    <th>Earned Points</th>
                                                    <th>Is Succesful</th>
                                                </tr>
                                                <?php
                                                foreach ($inspections as $inspection) {
                                                    ?>
                                                    <tr class="even gradeX">
                                                        <td><?php echo $inspection['name'] ?></td>
                                                        <td><?php echo $inspection['task_name'] ?></td>
                                                        <td><?php echo $inspection['due_date'] ?></td>
                                                        <td><?php echo $inspection['points_for_company'] ?></td>
                                                        <td><?php echo $inspection['company_earned_points'] ?></td>
                                                        <td><?php if($inspection['points_for_company']==$inspection['company_earned_points']){ echo "Yes"; }else  { echo "No"; } ?></td>

                                                    </tr>
                                                <?php } ?>
                                            <?php
                                            }
                                        }else if($type==3){
                                            if (is_array($successful_inspections) && count($successful_inspections) > 0) {
                                                $total = count($successful_inspections);

                                                ?>
                                                <tr>
                                                    <th>Total Successful</th>
                                                    <td colspan="4"><?php echo $total ?></td>

                                                </tr>
                                                <tr>
                                                    <th>Inspector Name</th>
                                                    <th>Task Name</th>
                                                    <th>Date</th>
                                                    <th>Totla Points</th>
                                                    <th>Earned Points</th>

                                                </tr>
                                                <?php
                                                foreach ($successful_inspections as $inspection) {
                                                    ?>
                                                    <tr class="even gradeX">
                                                        <td><?php echo $inspection['name'] ?></td>
                                                        <td><?php echo $inspection['task_name'] ?></td>
                                                        <td><?php echo $inspection['due_date'] ?></td>
                                                        <td><?php echo $inspection['points_for_company'] ?></td>
                                                        <td><?php echo $inspection['company_earned_points'] ?></td>

                                                    </tr>
                                                <?php } ?>
                                            <?php
                                            }
                                        }
                                        else if($type==4)
                                        {
                                            if (is_array($unsuccessful_inspections) && count($unsuccessful_inspections) > 0) {
                                                   $total = count($unsuccessful_inspections);

                                                   ?>
                                                   <tr>
                                                       <th>Total UnSuccessful</th>
                                                       <td colspan="4"><?php echo $total ?></td>

                                                   </tr>
                                                   <tr>
                                                       <th>Inspector Name</th>
                                                       <th>Task Name</th>
                                                       <th>Date</th>
                                                       <th>Totla Points</th>
                                                       <th>Earned Points</th>

                                                   </tr>
                                                   <?php
                                                   foreach ($unsuccessful_inspections as $inspection) {
                                                       ?>
                                                       <tr class="even gradeX">
                                                           <td><?php echo $inspection['name'] ?></td>
                                                           <td><?php echo $inspection['task_name'] ?></td>
                                                           <td><?php echo $inspection['due_date'] ?></td>
                                                           <td><?php echo $inspection['points_for_company'] ?></td>
                                                           <td><?php echo $inspection['company_earned_points'] ?></td>

                                                       </tr>
                                                   <?php } ?>
                                               <?php
                                               }

                                        }else {
                                          ?>
                                            <tr>
                                                <th>Total number of inspections</th>
                                                <th>Total Number of Violations</th>
                                                <th>Total Successful</th>
                                                <th>Total UnSuccessful</th>
                                            </tr>
                                            <tr class="even gradeX">
                                                <td><?php echo $inspections ?></td>
                                                <td><?php echo $violation ?></td>
                                                <td><?php echo $successful ?></td>
                                                <td><?php echo $unsuccessful ?></td>
                                            </tr>


                                        <?php
                                        }?>


                                        </tbody>
                                    </table>
                        </div>


                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
            <!-- /.col-lg-12 -->
        </div>