<div class="dataTable_wrapper company_filter_tbl">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>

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
            /* if(isset($status) && $status=="unfinished"){
             */?><!--<th><?php /*echo lang('label_t_tstart_date')*/?></th>--><?php
            /*                                          }*/
            ?>
            <?php
            if ($status == "completed") {
                ?>  <th><?php echo lang('label_t_result')?></th><?php
            } else {
                ?>  <th><?php echo lang('label_t_status')?></th><?php
            }
            ?>
<th><?php echo lang('label_additional_notes')?></th>
            <th><?php echo lang('label_action')?></th>
        </tr>
        </thead>
        <tbody>
        <?php
        if(isset($data) && is_array($data))
        {
            foreach($data as $k=>$value)
            {
                $task_status = $value['task_status'];
                $color_class = "";
                if ($value['task_status'] == 'completed') {

                    if (isset($value['violations']) && $value['violations']!="") {
                        $color_class = "violation_class";
                        $task_status = lang('label_unmet');
                    } else if (isset($value['warnings']) &&  is_array($value['warnings']) && count($value['warnings']) > 0) {
                        $color_class = "warning_class";
                        $task_status = lang('label_t_warning');
                    } else {
                        $task_status = lang('label_met');
                    }
                } else if ($value["waiting_for_audit"]==1 && $value["task_status"]=="notstarted") {
                    $task_status = lang('label_t_w_audit');
                } else if ($value['task_status'] == "on_way") {
                    $task_status = lang('label_t_on_way');
                } else if ($value['task_status'] == "notstarted") {
                    $task_status = lang('label_t_not_started');
                }else if ($value['task_status'] == "unfinished") {
                    $task_status = lang('label_t_incomplete');
                }

                $inspectors =  array();
                if(isset($value['inspectors'])){
                    $inspectors = explode(",", $value['inspectors']);
                }
                
                $colorCode = "";
                if(isset($value["colorCode"]) && $value["colorCode"]!= "")
                {
                    $colorCode = "color:".$value["colorCode"];
                }
                   



                ?>
                <tr class="<?php echo $color_class?>">
                    <!--<td><?php /*echo $value['task_name']*/?></td>-->
                    <td style="<?php echo $colorCode ?>"> <?php echo $value['type_name']?></td>
                    <td>
                        <?php
                        foreach($inspectors as $Ins)
                        {
                            $insData = explode(":", $Ins);
                            if(isset( $insData[0]) && isset( $insData[1])){
                                ?>
                                <?php echo (isset($insData[1]) && isset($insData[2]))?"(".$insData[2].") ".$insData[1]:""?><br>
                                <?php
                            }
                        }?>
                    </td>
                    <td>
                        <?php
                        echo (isset($value['company_name']))?$value['company_name']:"";

                        ?>
                        <?php
                        if(isset($value["selected_classification"]) && $value["selected_classification"]!="")
                        {
                            ?> <div class="company_divider"></div><?php
                            echo $value["selected_classification"];
                        }
                        if(isset($value["permit_details"])  && $value["permit_details"]!="")
                        {
                            $permitDetails = json_decode($value["permit_details"], true);

                            if(isset($permitDetails[0]["permitID"])){
                                ?>
                                <div class="company_divider"></div>
                                <a href="<?php echo base_url()?>uploads/<?php echo $permitDetails[0]["permitID"]?>.pdf" target="_blank"><?php echo $permitDetails[0]["permitID"]?></a>

                                <div class="company_divider"></div>
                                <?php echo  $permitDetails[0]["subVenue"]?>

                                <?php
                            }

                        }

                        if(isset($value["subVenueName"]) && $value["subVenueName"]!="")
                        {
                            $subVenueName = json_decode($value["subVenueName"], true);

                            echo '<div class="company_divider"></div>';
                            echo (isset($subVenueName[0]["subVenue"]))?$subVenueName[0]["subVenue"]:"";
                        }

                        if(isset($value["zone_name"]) && $value["zone_name"]!="")
                        {
                            echo '<div class="company_divider"></div>';
                            echo $value["zone_name"];
                        }

                        if($value["area_name"]!="" && isset($value["is_area_task"]) && $value["is_area_task"]!="")
                        {

                            $isAreaTask = json_decode( $value["is_area_task"], true);
                            echo '<div class="company_divider"></div>';
                            echo (isset($isAreaTask[0]["id"]))? $value["area_name"]:"";
                        }

                        ?>
                    </td>
                    <td><?php echo $value['license_info']?></td>
                    <td><?php if($value['priority']==1){ echo lang('label_t_low'); }else if($value['priority']==2){ echo lang('label_t_medium');}else{ echo lang('label_t_high'); }?></td>
                    <td><?php echo date("M d,Y h:i A", strtotime($value['due_date'])) ?></td>

                    <?php
                    if($value['task_status']=='completed' || $value['task_status']=='unfinished'){
                        ?><td><?php  echo ($value['task_status']=='completed')?date("M d,Y h:i:s A", strtotime($value['completed_date'])):date('M d,Y h:i:s A', strtotime($value['started_time']))?></td><?php
                    }
                    ?>
                    <?php
                    /*if(isset($status) && $status=="unfinished"){
                        */?><!--<td><?php /* echo ($value['started_time']!="")?date('Y-m-d', strtotime($value['started_time'])):""*/?></td>--><?php
                    /*                                          }*/
                    ?>
                    <td><?php echo $task_status?></td>
                      <td class="additional_notes"><?php echo (isset($value['additional_notes'])?$value['additional_notes']:"" )?></td>
                    <td width="17%">

                        <?php

                        if($value['task_status']=='completed')
                        {
                            ?>
                            <a href="<?php echo base_url()?>admin/dst_task/result_details/<?php echo $value['list_id']?>/<?php echo $value['id']?>"  data-id="<?php echo $value['list_id']?>"  class="btn btn-outline btn-success no-border" title="Details"><i class="fa fa-eye"></i></a>
                            <?php
                        }

                        ?>
                        <a href="#" data-toggle="modal" data-target="#myModal" data-task-id="<?php echo $value['id']?>" data-list-id="<?php echo $value['list_id']?>"   class="btn btn-outline btn-primary task_result_btn no-border" title="Summary"><i class="fa fa-list-alt"></i></a>


                    </td>
                </tr>
                <?php
            }
        }
        ?>
        </tbody>
    </table>
</div>

<div class="row">
    <div class="col-sm-12">
    <?php   if(isset($to_no) && $to_no > 0){
    ?>
    <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo (isset($start_no))?$start_no:0;?> to <?php echo $to_no;?> of <?php echo (isset($total_no))?$total_no:0;?> records</div></div>
<?php } ?>
    </div>
    <div class="col-sm-12">
        <div class="dataTables_paginate paging_simple_numbers"
             id="dataTables-example_paginate">
            <?php
            //render pagination
            echo (isset($links))?$links:"";
            ?>
        </div>
    </div>

    <!-- /.table-responsive -->

</div>