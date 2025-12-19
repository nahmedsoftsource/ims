<div class="col-lg-7">
                <div class="panel panel-default">
                    <div class="panel-heading">
                       Inspector Report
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
                                        ?>
                                         <?php
                                            if(is_array($inspections) && count($inspections)>0)
                                            {
                                                $total = count($inspections);

                                            ?>
                                                <tr>
                                                    <th>Total Inspections</th>
                                                    <td colspan="4"><?php echo $total?></td>

                                                </tr>
                                                <tr>
                                                    <th>Task Name</th>
                                                    <th>Company Name</th>
                                                    <th>Date</th>
                                                    <th>Earned Points</th>
                                                    <th>Violation</th>
                                                </tr>
                                                <?php
                                                foreach ($inspections as $cinspection) {
                                                    ?>
                                                    <tr class="even gradeX">
                                                        <td><?php echo $cinspection['task_name']?></td>
                                                        <td><?php echo $cinspection['company_name']?></td>
                                                        <td><?php echo $cinspection['due_date']?></td>
                                                        <td><?php echo $cinspection['inspector_earned_points']?></td>
                                                        <td><?php  if($cinspection['points_for_company']==$cinspection['company_earned_points']){ echo "No"; }else { echo "Yes"; }?></td>

                                                    </tr>
                                                <?php } ?>
                                              <?php
                                            }
                                           ?>
                                        <?php }else if($type==2){
                                            ?>
                                            <?php
                                            if(is_array($violations) && count($violations)>0)
                                            {
                                                $total = count($violations);

                                            ?>
                                                <tr>
                                                    <th>Total Violations</th>
                                                    <td colspan="3"><?php echo $total?></td>

                                                </tr>
                                                <tr>
                                                    <th>Task Name</th>
                                                    <th>Violation Code</th>
                                                    <th>Company Name</th>
                                                    <th>Date</th>
                                                </tr>
                                                <?php
                                                foreach ($violations as $violation) {
                                                    ?>
                                                    <tr class="even gradeX">
                                                        <td><?php echo $violation['task_name']?></td>
                                                        <td><?php echo $violation['violation_code']?></td>
                                                        <td><?php echo $violation['company_name']?></td>
                                                        <td><?php echo $violation['due_date']?></td>

                                                    </tr>
                                                <?php } ?>
                                              <?php
                                            }
                                                ?>
                                        <?php
                                        }else if($type==3){
                                            if(is_array($companies) && count($companies)>0)
                                               {
                                                   $total = count($companies);

                                               ?>
                                                   <tr>
                                                       <th>Total Inspected Companies</th>
                                                       <td><?php echo $total?></td>

                                                   </tr>
                                                   <tr>
                                                       <th>Company Name</th>
                                                       <th>Inspection Date</th>

                                                   </tr>
                                                   <?php
                                                   foreach ($companies as $company) {
                                                       ?>
                                                       <tr class="even gradeX">
                                                           <td><?php echo $company['company_name']?></td>
                                                           <td><?php echo $company['due_date']?></td>
                                                        </tr>
                                                   <?php } ?>
                                                 <?php
                                                                                       }
                                        }
                                        else if($type==4)
                                        {
                                            if (is_array($earned_points) && count($earned_points) > 0) {


                                                ?>
                                                <tr>
                                                    <th>Total Earned points</th>
                                                    <td colspan="4"><?php echo $total_earned ?></td>

                                                </tr>
                                                <tr>
                                                    <th>Task Name</th>
                                                    <th>Company Name</th>
                                                    <th>Date</th>
                                                    <th>Total Points</th>
                                                    <th>Earned Points</th>

                                                </tr>
                                                <?php
                                                foreach ($earned_points as $earned_point) {
                                                    ?>
                                                    <tr class="even gradeX">
                                                        <td><?php echo $earned_point['task_name'] ?></td>
                                                        <td><?php echo $earned_point['company_name'] ?></td>
                                                        <td><?php echo $earned_point['due_date'] ?></td>
                                                        <td><?php echo $earned_point['points_for_inspector'] ?></td>
                                                        <td><?php echo $earned_point['inspector_earned_points'] ?></td>
                                                    </tr>
                                                <?php } ?>
                                            <?php
                                            }

                                        }
                                        else {

                                             ?>
                                                <tr>
                                                    <th>Total number of inspections</th>
                                                    <th>Total companies inspected</th>
                                                    <th>Total Number of Violations</th>
                                                    <th>Total Earned points</th>
                                                </tr>
                                                    <tr class="even gradeX">
                                                        <td><?php echo $total_inspections?></td>
                                                        <td><?php echo $total_companies ?></td>
                                                        <td><?php echo $total_violation?></td>
                                                        <td><?php echo $total_earned?></td>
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