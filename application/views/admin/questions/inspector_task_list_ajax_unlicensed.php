<div class="dataTable_wrapper company_filter_tbl">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>
            <th><?php echo lang('label_t_cat')?></th>
            <th><?php echo lang('label_t_ins_name')?></th>
            <th><?php echo lang('label_t_company')?></th>
            <th><?php echo lang('label_t_priority')?></th>
            <th><?php echo lang('label_t_due_date')?></th>
            <th><?php echo lang('label_t_completed_date')?></th>
            <th><?php echo lang('label_t_result')?></th>

<th><?php echo lang('label_additional_notes')?></th>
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
                if (isset($value['violations']) && $value['violations']!="") {
                    $color_class = "violation_class";
                    $task_status = lang('label_t_violation');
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

            $inspectors =  array();
            $inspectors = explode(",", $value['inspectors']);
            $colorCode = "";
            if(isset($value["colorCode"]) && $value["colorCode"]!= "")
            {
                $colorCode = "color:".$value["colorCode"];
            }
            


            ?>
            <tr class="<?php echo $color_class?>">
                <!--<td><?php /*echo $value['task_name']*/?></td>-->
                <td style="<?php echo $colorCode?>"><?php
                if($value['record_id'] > 0 && ($value["list_id"] == "" || $value["list_id"] == 0))
                    {
                        if($value["record_type"] == "operator_registration")
                        {
                            echo lang("hh_operator_task");
                        }else {
                            echo lang("hh_classification_task");
                        }
                    }else if(isset($value['subvenu_verification_id']) &&  $value['subvenu_verification_id'] > 0)
                    {
                        echo lang("subvenue_verification");
                    }else{
                        echo $value['type_name'];
                    }
                    ?>
                    </td>
                <td>
                    <?php
                    foreach($inspectors as $Ins)
                    {
                        $insData = explode(":", $Ins);
                        if(isset( $insData[0]) && isset( $insData[1])) {
                            ?>
                            <a href="<?php echo base_url() ?>admin/reports/inspector_report_details/<?php echo $insData[0] ?>"> <?php echo $insData[1] ?></a>
                            <br>
                            <?php
                        }
                    }?>
                </td>
                <td><a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['company_id']?>"><?php echo $value['company_name']?></a></td>
                <td><?php if($value['priority']==1){ echo lang('label_t_low'); }else if($value['priority']==2){ echo lang('label_t_medium');}else{ echo lang('label_t_high'); }?></td>
                <td><?php echo date("M d,Y h:i A", strtotime($value['due_date'])) ?></td>

                <td><?php  echo ($value['completed_date']!="")?date("M d,Y h:i:s A", strtotime($value['completed_date'])):date("M d,Y h:i:s A", strtotime($value['started_time']))?></td>

                <td><?php
                    if(isset($value["subvenueVerificationStatus"]) && $value["subvenueVerificationStatus"]!= "" && isset($value["subvenu_verification_id"]) && $value["subvenu_verification_id"] > 0)
                    {
                        echo $value["subvenueVerificationStatus"];
                    }else{
                        echo $task_status;
                    }
                    ?></td>
                    
                      <td class="additional_notes"><?php echo (isset($value['additional_notes'])?$value['additional_notes']:"" )?></td>
                      
                <td>

                    <?php
                    if($value['task_status']=='completed')
                    {
                        ?>
                        <a href="#" data-toggle="modal" data-target="#approveModal"  data-task-id="<?php echo $value['id']?>" data-company-id="<?php echo $value["company_id"]?>"  data-address="<?php echo $value["address"]?>" data-inspector-id="<?php if(isset($insData[0])){ echo $insData[0]; }?>" data-company-name="<?php echo $value["company_name"]?>" data-company-name-arb="<?php echo $value["company_name_arabic"]?>"  data-cat-id="<?php echo $value["category_id"]?>" data-cat-name="<?php echo $value["type_name"]?>" class="btn btn-outline btn-info approve_est_btn no-border" title="Approve"><i class="fa fa-check-square-o"></i></a>

                            <?php 
                            if( $value['list_id']!= "" &&  $value['list_id'] > 0)
                            {
                              ?>
                              <a href="<?php echo base_url()?>admin/task/result_details/<?php echo $value['list_id']?>/<?php echo $value['id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success no-border" title="Details"><i class="fa fa-eye"></i></a>
                      
                              <?php  
                            }
                            ?>
                          <?php
                    }else if($value['task_status']=='unfinished'){
                        ?> <a href="#" data-toggle="modal" data-target="#approveModal"  data-task-id="<?php echo $value['id']?>" data-company-id="<?php echo $value["company_id"]?>"  data-address="<?php echo $value["address"]?>" data-inspector-id="<?php if(isset($insData[0])){ echo $insData[0]; }?>" data-company-name="<?php echo $value["company_name"]?>" data-company-name-arb="<?php echo $value["company_name_arabic"]?>"  data-cat-id="<?php echo $value["category_id"]?>" data-cat-name="<?php echo $value["type_name"]?>" class="btn btn-outline btn-info approve_est_btn no-border" title="Approve"><i class="fa fa-check-square-o"></i></a>
                        <?php
                    }

                    ?>


                    <a href="#" data-toggle="modal" data-target="#myModal" data-task-id="<?php echo $value['id']?>" data-list-id="<?php echo $value['list_id']?>"   class="btn btn-outline btn-primary task_result_btn no-border" title="Summary"><i class="fa fa-list-alt"></i></a>

                    <?php if(is_granted() && $value['task_status']!='completed'){?>



                        <?php if($value['task_status']=='notstarted')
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
</div>

<div class="row">

    <div class="col-sm-12">
        <?php   if($to_no > 0){
        ?>
        <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo $start_no;?> to <?php echo $to_no;?> of <?php echo $total_no;?> records</div></div>
    <?php } ?>
</div>
<div class="col-sm-12">
    <div class="dataTables_paginate paging_simple_numbers"
         id="dataTables-example_paginate">
        <?php
        //render pagination
        echo $links;
        ?>
    </div>
</div>