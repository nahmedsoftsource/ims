<?php


$extra_code = "";
$t_status = (isset($task['task_status']))?$task['task_status']:"";
$c_class  = "";
$taskStatus = "violation";
$haveViolation ="no";
if($task['task_status'] =="completed")
{
    if (is_array($task['violations']) && count($task['violations']) > 0) {
        $haveViolation = "yes";

        $c_class = "violation_class";
        $t_status = lang('label_unmet');
        $extra_code = "<tr><th>".lang("label_unmet_items")."</th><td>";
        foreach($task['violations'] as $violation)
        {
            $dstCategoryName = (isset($site_lang) && $site_lang=="english")?$violation['name']:$violation['name_arabic'];
            $questionDescription = (isset($site_lang) && $site_lang=="english")?$violation['question_desc_en']:$violation['question_desc'];
            $extra_code.='<b>'.$dstCategoryName.'</b><br>'.$questionDescription."<br><br>";
        }
        $extra_code.="</td></tr>";

    } else if (is_array($task['warnings']) && count($task['warnings']) > 0) {
        $c_class = "warning_class";
        $t_status = lang('label_t_warning');

        $extra_code = "<tr><th>".lang('label_t_warning')."</th><td>";
        foreach ($task['warnings'] as $warning) {
            $extra_code .= "".lang('label_t_duration')." : " . $warning['warning_duration'] . "<br>";
        }
        $extra_code .= "</td></tr>";

    } else {
        $taskStatus = "pass";
        $t_status = lang('label_met');
    }

}
else if($task["waiting_for_audit"]==1)
{
    $t_status = lang('label_t_w_audit');
}
else if ($task['task_status'] == "on_way") {
    $t_status = lang('label_t_on_way');
} else if ($task['task_status'] == "notstarted") {
    $t_status = lang('label_t_not_started');
}else if ($task['task_status'] == "unfinished") {
    $t_status = lang('label_t_incomplete');
}
?>
<input type="hidden" name="proCompanyID" id="proCompanyID" value="<?php echo $task['company_id']?>">
<input type="hidden" name="proTaskID" id="proTaskID" value="<?php echo $task['id']?>">
<input type="hidden" name="proListID" id="proListID" value="<?php echo $task['list_id']?>">
<input type="hidden" name="haveViolation" id="haveViolation" value="<?php echo $haveViolation?>">
<input type="hidden" name="isDSTList" id="isDSTList" value="<?php echo (isset($task["is_dst_category"]) && $task["is_dst_category"]==1 && isset($task['task_status']) && $task['task_status']=="completed")?"yes":"no";?>">


<table class="table table-striped table-bordered table-hover ">
    <tbody>

    <tr class="even gradeX <?php echo $c_class?>">
        <th style="width: 30%;"><?php echo lang('label_t_status')?></th>
        <td><?php echo $t_status ?></td>
    </tr>
    <?php echo $extra_code?>

    <tr class="even gradeX">
        <th><?php echo lang('label_vms_reference_no')?></th>
        <td><?php echo $task['id'] ?></td>
    </tr>
    <?php
    if($taskStatus == "violation")
    {
    ?>
        <tr class="even gradeX">
            <th><?php echo lang('label_total_amount')?></th>
            <td><?php echo $task['TotalAmount'] ?></td>
        </tr>
     <?php
    }
    ?>


    <tr class="even gradeX">
        <th><?php echo lang('label_t_notes')?></th>
        <td><?php echo $task['task_notes'] ?></td>
    </tr>
     <?php 
     
   
        if (isset($task['additional_notes']) && $task['additional_notes']!= "") {
         
           ?>
            <tr class="even gradeX">
                    <th><?php echo lang('label_additional_notes')?></th>
                    <td><?php echo $task['additional_notes'] ?></td>
                   
                </tr>
    
           <?php
           
           
        }
        ?>
    <tr class="even gradeX">
        <th><?php echo lang('label_t_cat')?></th>
        <td>
            <?php
            if($task['task_status'] =="completed"){
                if(isset($is_dst) && $is_dst=="yes")
                {
                    ?>
                    <a href="<?php echo base_url()?>admin/dst_task/result_details/<?php echo $task['list_id']."/".$task['id']?>"><?php echo $task['type_name'] ?></a>

                    <?php
                }else{
                 ?>
                    <a href="<?php echo base_url()?>admin/task/result_details/<?php echo $task['list_id']."/".$task['id']?>"><?php echo $task['type_name'] ?></a>

                    <?php
                }
            ?>
            <?php }else{
                if(isset($is_dst) && $is_dst=="yes")
                {
                    ?>
                    <?php echo $task['type_name'] ?>

                    <?php
                }else{
                 ?>
                    <a href="<?php echo base_url()?>admin/question/view_list_questions/<?php echo $task['list_id'];?>"><?php echo $task['type_name'] ?></a>

                    <?php
                }

            } ?>
        </td>
    </tr>

    <tr class="odd gradeX">
        <th><?php echo lang('label_t_s_date')?></th>
        <td><?php echo date("M d,Y h:i A", strtotime($task['start_date_time'])) ?></td>
    </tr>

    <tr class="odd gradeX">
        <th><?php echo lang('label_t_due_date')?></th>
        <td><?php echo date("M d,Y h:i A", strtotime($task['due_date'])) ?></td>
    </tr>

    <tr class="odd gradeX">
        <th><?php echo lang('label_t_priority')?></th>
        <td><?php if($task['priority']==1){ echo lang('label_t_low'); }else if($task['priority']==2){ echo lang('label_t_medium');}else{ echo lang('label_t_high'); }?></td>
    </tr>
    <?php
    if($task['task_status']=="started" ||  $task['task_status']=="unfinished"){
        ?>
        <tr class="odd gradeX">
            <th><?php echo lang('label_t_start_date')?></th>
            <td><?php if($task['started_time']!=""){ ?> <?php echo   date("M d,Y h:i A", strtotime($task['started_time'])) ; }?></td>
        </tr>
    <?php } ?>

    <?php
/*    if($task['task_status']=="completed"){
        */?><!--
        <tr class="odd gradeX">
            <th><?php /*echo lang('label_t_time_spent')*/?></th>
            <td><?php /*if(isset($task['task_duration'])){ */?><?php /*echo gmdate("H:i:s", $task['task_duration']); }*/?></td>
        </tr>
    --><?php /*} */?>

    <?php
    if($task['task_status']=="completed" && $task['completed_date']!=""){
        ?>
        <tr class="odd gradeX">
            <th><?php echo lang('label_t_completed_date')?></th>
            <td><?php echo date("M d,Y h:i:s A", strtotime($task['completed_date'])) ;  ?></td>
        </tr>
    <?php } ?>
    <tr class="odd gradeX">
        <th><?php echo lang('label_t_q_list')?></th>
        <td>
            <?php
            if($task['task_status'] =="completed"){
                if(isset($is_dst) && $is_dst=="yes")
                {
                    ?>
                    <a href="<?php echo base_url()?>admin/dst_task/result_details/<?php echo $task['list_id']."/".$task['id']?>"> <?php echo $task['list_title'] ?></a>

                    <?php
                }else{
                  ?>
                    <a href="<?php echo base_url()?>admin/task/result_details/<?php echo $task['list_id']."/".$task['id']?>"> <?php echo $task['list_title'] ?></a>

                    <?php
                }
            ?>
             <?php }else{
            if(isset($is_dst) && $is_dst=="yes")
            {
                ?>
                <?php echo $task['list_title'] ?>

                <?php
            }else
            {
                ?>
                <a href="<?php echo base_url()?>admin/question/view_list_questions/<?php echo $task['list_id']?>"> <?php echo $task['list_title'] ?></a>

                <?php
            }
        ?>
            <?php  }?>
        </td>
    </tr>
    <?php
    if($task['task_status']!="completed" )
    {
    ?>
    <tr class="odd gradeX">
        <th><?php echo ($task["inspection_type"]=="single-task")?lang('label_t_ins_name'):lang('label_t_ins_name_s')?></th>
        <td>
            <?php
            foreach($task["inspectors"] as $Ins)
            {
                if(isset($is_dst) && $is_dst=="yes")
                {
                    ?>
                   <?php echo $Ins['name'] ?><br>

                    <?php
                }else
                {
                 ?>
                    <a href="<?php echo base_url()?>admin/reports/inspector_report_details/<?php echo $Ins['id']?>" ><?php echo $Ins['name'] ?></a><br>

                    <?php
                }
            } ?>
        </td>
    </tr>
    <?php  } ?>
    <?php
    if($task['company_id']!=""){

        ?> <tr class="odd gradeX">
        <th><?php echo lang('label_t_company')?></th>
        <td>
            <?php
            if(isset($is_dst) && $is_dst=="yes")
            {
                if(isset($site_lang) && $site_lang=="english")
                {
                    echo (isset($task['company_name']))?$task['company_name']:"";
                    if(isset($task["classification"]) && $task["classification"]!="")
                    {
                        echo " (".$task["classification"].")";
                    }
                }else
                {
                    if(isset($task["classification"]) && $task["classification"]!="")
                    {
                        echo " (".$task["classification"].")";
                    }
                    echo (isset($task['company_name_arabic']))?$task['company_name_arabic']:"";

                }
            }else
            {
            ?><a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $task['company_id']?>"> <?php echo ((isset($site_lang)) && $site_lang=="english")?$task['company_name']:$task['company_name_arabic'] ?></a>
                <?php
            }
            ?>
           </td>
    </tr><?php
    }
    ?>

     <?php
    if(isset($task['driverName']) && $task['driverName']!="" && $task["driverID"]!=""){
    ?> <tr class="odd gradeX">
        <th><?php echo lang('label_freelance_driver_name')?></th>
        <td><?php echo $task["driverName"] ?></td>
    </tr><?php
    }
    ?>


    <tr class="odd gradeX">
        <th><?php echo lang('label_t_type')?></th>
        <td><?php echo ($site_lang=="english")?$task['ins_type_name']:$task["ins_type_name_arb"]; ?></td>
    </tr>
    <?php
    if(isset($task["incidentID"])  && $task["incidentID"]!=""){
    if(isset($task["notes"]) && $task["notes"]!=""){
        ?>

        <tr class="odd gradeX">
            <th><?php echo lang("label_incident_notes")?></th>
            <td><?php echo $task["notes"] ?></td>
        </tr>
    <?php
    }
    if(isset($task["incident_media"]) && count($task["incident_media"]) >0){
        ?>
    <tr class="odd gradeX">
        <th><?php echo lang("label_incident_media")?></th>
        <td><a href="#" class="view-media-btn" data-id="<?php echo $task["incidentID"]; ?>"><?php echo lang("label_incident_view_media")?></a> </td>
    </tr>

<?php
    }
    } ?>
    <?php
    if($task['task_status']=="completed" && ( $task['company_name']!="" || $task['company_name_arabic']!="") ) {

        $designationEng = array("1"=>"Manager", "2"=>"Owner", "3"=>"PRO", "4"=>"Secretary", "5"=>"Others");
        $designationArb = array("1"=>"مدير", "2"=>"مالك", "3"=>"ضابط علاقات عامة", "4"=>"أمين", "5"=>"آخر");

        $contact_designation = "";
        $provider_designation = "";

    if($task['contact_designation']!=""){
            $contact_designation   = ($site_lang=="english")?$designationEng[$task['contact_designation']]:$designationArb[$task['contact_designation']];
    }

    if($task['contact_provided_by']!=""){
         $provider_designation =  ($site_lang=="english")?$designationEng[$task['contact_provided_by']]:$designationArb[$task['contact_provided_by']];
    }

    ?>

    <tr class="even gradeX">
            <th id="pro_name_title"><?php    echo $contact_designation." ".lang('label_t_pro_name') ?></th>
            <td><span id="pro_name_id" data-designation="<?php echo $task['contact_designation']?>"><?php echo ($task['pro_name']!=NULL)?$task['pro_name']:"" ?></span>
            <a href="#" class="pull-right edit_contact_details"><i class="fa fa-edit"></i></a>
            </td>
        </tr>
        <tr class="even gradeX email-sent-flag <?php if(isset($email_flag["emailStatus"]) && $email_flag["emailStatus"]==1){ echo "success";}else if (isset($email_flag["emailStatus"]) && $email_flag["emailStatus"]==0){ echo "danger";} ?>">
            <th id="pro_email_title"> <?php echo $contact_designation." ".lang('label_t_pro_email') ?></th>
            <td id="pro_email_id"><?php echo ($task['pro_email']!=NULL)?$task['pro_email']:"" ?>

            </td>
        </tr>
        <tr class="even gradeX">
            <th id="pro_contact_title"><?php echo $contact_designation." ".lang('label_t_pro_contact') ?></th>
            <td id="pro_contact_id"><?php echo ($task['pro_contact_no']!=NULL)?$task['pro_contact_no']:"" ?></td>
        </tr>
        <tr class="even gradeX">
            <th><?php echo lang('label_t_pro_contact_p_name') ?></th>
            <td id="contact_provider_name"><?php echo ($task['contact_provider_name']!="")?$task['contact_provider_name']:"" ?></td>
        </tr>
         <tr class="even gradeX">
            <th id="provider_designation_title"><?php echo lang('label_t_pro_contact_p_desig') ?></th>
            <td id="provider_designation_id" data-designation="<?php echo $task['contact_provided_by']?>"><?php echo $provider_designation; ?></td>
        </tr>

        <?php
        if( isset($task["is_dst_category"]) && $task["is_dst_category"]==1 && $task["task_status"]=="completed")
        {
            ?>
            <tr class="even gradeX">
                <th><?php echo lang('resent_email') ?></th>
                <td>
                    <div class="col-md-8"> <input type="email" name="extra_resent_email" id="extra_resent_email" class="form-control" placeholder="<?php echo lang("extra_email")?>"></div>
                    <div class="col-md-2"> <a href="#"  data-id="<?php echo $task['id']?>" class="send-email-btn btn btn-success  "><?php echo lang('resent_email') ?></a></div>


                </td>
            </tr>

            <?php
        }
        ?>


        <?php
        if(isset($task["extra_email"]) && $task["extra_email"]!=""){
            ?>
            <tr class="even gradeX">
                <th><?php echo lang('label_additional_email') ?></th>
                <td><?php echo $task["extra_email"]; ?></td>
            </tr>
        <?php
        }
        ?>
        <?php
        if(isset($task["externalNotes"]) && $task["externalNotes"]!=""){
            ?>
            <tr class="even gradeX">
                <th><?php echo lang('external_notes') ?></th>
                <td><?php echo $task["externalNotes"]; ?></td>
            </tr>
        <?php
        }
        ?>
        <?php
    }
    ?>
    <?php
    if($task['unfinished_note']!="") {
        ?>
        <tr class="odd gradeX">
            <th><?php echo lang('label_t_closed_notes') ?></th>
            <td><?php echo $task['unfinished_note'] ?></td>
        </tr>
    <?php } ?>
    <?php if($task['unfinished_reason']!=""){ ?>
    <tr class="odd gradeX">
        <th><?php echo lang('label_t_closed_reason') ?></th>
        <td><?php echo $task['unfinished_reason'] ?></td>
    </tr>
    <?php
    }
    ?>

     <?php

     if(($task['task_status']=="completed" || $task['waiting_for_audit']==1) && is_array($task['inspector_notes']) && count($task['inspector_notes'])>0 )
     {
    ?>
    <?php

    if($task["is_pool_task"]==1 && $task["poolID"] > 0){
     ?>
     <tr>
         <th><?php echo lang("is_pool_task")?></th>
         <td>Yes</td>
     </tr>
    <?php
    }
    ?>
    <tr>
        <td colspan="2">
            <table class="table table-striped table-bordered table-hover" style="max-height: 200px; overflow: auto">
                <thead>
                <tr><th><?php echo lang('label_t_ins_name')?></th>
                    <th><?php echo lang('label_t_start_date')?></th>
                    <th><?php echo lang('label_t_completed_date')?></th>
                    <th><?php echo lang('label_t_onway_time')?></th>
                    <th><?php echo lang('label_t_time_spent')?></th>
                    <th><?php echo lang('label_t_ins_comments')?></th>
                    <?php
                    if(isset($task["grab_time"]) && $task["grab_time"]>0 && $task["is_pool_task"]==1){

                    ?>
                    <th><?php echo lang('label_t_ins_booked_datetime')?></th>
                    <th><?php echo lang('label_t_ins_grabbed')?></th>
                    <?php
                    }

                    ?>


                </tr>
                </thead>
                <tbody>
                <?php

                foreach($task['inspector_notes'] as $ins_notes) {
                    ?>
                    <tr>
                        <td><a href="<?php echo base_url()?>admin/reports/inspector_report_details/<?php echo $ins_notes['id']?>" ><?php echo $ins_notes['name'] ?></a></td>
                        <td><?php echo date("Y-m-d h:i:s A", strtotime($ins_notes["startDateTime"]))?></td>
                        <td><?php echo date("Y-m-d h:i:s A", strtotime($ins_notes["completedDateTime"]))?></td>
                        <td><?php if(isset($ins_notes['onWayDuration'])){ ?><?php echo  $ins_notes['onWayDuration']; }?></td>
                        <td><?php if(isset($ins_notes['taskDuration'])){ ?><?php echo gmdate("H:i:s", $ins_notes['taskDuration']); }?></td>
                        <td><?php echo $ins_notes["taskNotes"]?></td>
                       <?php if(isset($task["grab_time"]) && $task["grab_time"]>0 && $task["is_pool_task"]==1){
                           ?>
                        <td><?php echo date("Y-m-d", strtotime($task["booked_datetime"]));?></td>
                        <td><?php echo gmdate("H:i:s", $task["grab_time"]);?></td>

                        <?php } ?>
                          </tr>
                    <?php
                }
                ?>
                </tbody>

            </table>

        </td>
    </tr>
    <?php } ?>
    </tbody>
</table>