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
        if(isset($task["is_dst_category"]) && $task["is_dst_category"]==1)
        {
            $t_status = lang('label_unmet');

            $extra_code = "<tr><th>".lang("label_unmet_items")."</th><td>";
            foreach($task['violations'] as $violation)
            {
                $violationCode = (isset($site_lang) && $site_lang=="english")?$violation["violation_code"]:$violation["violation_code_arabic"];
                $questionDesc = (isset($site_lang) && $site_lang=="english")?$violation["violation_name_en"]:$violation["violation_name"];
                $extra_code.='<b>'.$violationCode.'</b><br>'.$questionDesc."<br><br>";
            }
            $extra_code.="</td></tr>";

        }else
        {
            $t_status = lang('label_t_violation');
            $extra_code = "<tr><th>".lang("label_t_violation")."</th><td>";
            foreach($task['violations'] as $violation)
            {
                $violationTitle = (isset($site_lang) && $site_lang=="english")?$violation['violation_name_en']:$violation['violation_name'];
                $extra_code.= "".lang('label_t_code').": ".$violation['violation_code']."<br> ".lang('label_t_name').": ".$violationTitle."<br>".lang("label_t_amount").":".$violation["violationAmount"]." AED <br><br>";
            }
            $extra_code.="</td></tr>";
        }



    } else if (is_array($task['warnings']) && count($task['warnings']) > 0) {
        $c_class = "warning_class";
        $t_status = lang('label_t_warning');

        $extra_code = "<tr><th>".lang('label_t_warning')."</th><td>";
        $warningCounter = 1;
        foreach ($task['warnings'] as $warning) {
            $warningTxt = (isset($site_lang) && $site_lang=="english")?$warning['question_desc_en']:$warning['question_desc'];
            $extra_code.=  $warningCounter.") ". $warningTxt."<br><br>";
            $warningCounter++;
        }
        $extra_code .= "</td></tr>";

    } else {
        if(isset($task["is_dst_category"]) && $task["is_dst_category"]==1)
        {
            $t_status = lang('label_met');
        }else
        {
            $t_status = lang('label_t_pass');
        }
        $taskStatus = "pass";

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

<html><head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <meta name="description" content="">
    <meta name="author" content="">

</head>

<body>
<div style="font-size:16px;line-height:24px;font-family:'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif; color:#555;">
    <table cellpadding="0" cellspacing="0" style="width:100%;line-height:inherit;">
        <tbody><tr class="top">
            <td style="text-align:center; width: 60%; ">
                <img src="DET_logo_digital.png" style="width:100%;max-width: 100px;">

            </td>

        </tr>
        </tbody>
    </table>
    <br>
    <br>
    <br>
    <table  border="0" cellpadding="0" cellspacing="0" style="width: 90%;margin: 10px auto;;">
        <tbody>
        <tr class="item">

            <td style="font-weight:bold;font-size:15px;padding: 5px 15px; width: 30%; ">Date:        </td>
            <td style="padding: 5px 15px;"><?php echo date("Y-m-d", time()) ;  ?></td>
        </tr>
        <tr class="item">

            <td style="font-weight:bold;font-size:15px;padding: 5px 15px;width: 30%; ">Topic:</td>
            <td style="padding: 5px 15px;">Field inspection visit report</td>
        </tr>
        <tr class="item">

            <td colspan="2" style=" padding: 5px 15px;">Greetings from Dubai Tourism</td>
        </tr>

        <tr class="item">

            <td colspan="2" style=" padding: 5px 15px;">Based on field visits to facilities within Dubai Tourism's mandate, the following facilities were visited:</td>
        </tr>


        <tr class="item">

            <td style="padding: 5px 15px;width: 50%; "><b>License number:</b> <span><?php echo $task["license_info"]?></span> </td>
            <td style="padding: 5px 15px;"><b>Inspection category:</b>  <span>
            <?php
                    if($task['record_id'] > 0 && ($task["list_id"] == "" || $task["list_id"] == 0))
                    {
                        if($task["record_type"] == "operator_registration")
                        {
                            echo lang("hh_operator_task");
                        }else {
                            echo lang("hh_classification_task");
                        }
                    }else if(isset($task['subvenu_verification_id']) &&  $task['subvenu_verification_id'] > 0)
                    {
                        echo lang("subvenue_verification");
                    }else{
                        echo $task["list_title"];
                    }
                    ?>
                    
            </span>  </td>
        </tr>
        <tr class="item">

            <td style="padding: 5px 15px;width: 50%; "><b>Trade name: </b> <span><?php echo $task["company_name_arabic"]?></span>  </td>
            <td style="padding: 5px 15px;"><b>Sub Venue: </b> <span><?php echo (isset($task["sub_venue"]) && $task["sub_venue"]!="")?$task["sub_venue"]:""?></span>  </td>
        </tr>
        <tr class="item">

            <td style="padding: 5px 15px;width: 50%; "><b>Inspection type: </b> <span><?php echo $task["ins_type_name_arb"]?></span>  </td>
            <td style="padding: 5px 15px;"><b>Inspection date: </b> <span><?php echo date("M d,Y h:i:s A", strtotime($task['completed_date'])) ;  ?></span>  </td>
        </tr>
        <tr class="item">

            <td style="padding: 5px 15px;width: 100%; " colspan="2"><b>Inspection result: </b> <span>
            <?php  if(isset($task["subVebueVerificationResult"]["status"]) &&  $task["subVebueVerificationResult"]["status"]!= "")
                    {
                        echo $task["subVebueVerificationResult"]["status"];
                    }else{
                        echo $t_status;
                    }
        ?></span>  </td>

        </tr>

        <tr class="item">

            <td colspan="2" style=" padding: 5px 15px;"><span></span> <b>Inspection done by:</b></td>
        </tr>
        <tr class="item">

            <td colspan="2" style=" padding: 5px 15px; ">
                <?php
                $insList = "";

                foreach($task['inspector_notes'] as $ins_notes) {
                    $insList.= ($insList!="")? ", ".$ins_notes["name"]:$ins_notes["name"];
                    //$notes.= ($notes!="")? "<br>".$ins_notes["taskNotes"]:$ins_notes["taskNotes"];
                }

                echo $insList;
                ?>

            </td>
        </tr>
        <tr class="item">

            <td colspan="2" style=" padding: 5px 15px;"><b>
                    And the mentioned violations have been reported:
                </b></td>
        </tr>
        <tr class="item">

            <td colspan="2" style=" padding: 5px 15px; ">
                <?php
                $extra_code = "";
                $notes = "";
                if(isset($task["is_dst_category"]) && $task["is_dst_category"]==1)
                {
                    //$t_status = lang('label_unmet');

                    //$extra_code = "<tr><th>".lang("label_unmet_items")."</th><td>";
                    foreach($task['violations'] as $violation)
                    {
                        $violationCode = $violation["violation_code_arabic"];
                        $questionDesc = $violation["violation_name"];
                        $extra_code.= "(".$violationCode.") ".$questionDesc."<br>";

                        $notes .= ($notes!="")? "<br>".$violation["notes"]:$violation["notes"];
                    }
                    //  $extra_code.="</td></tr>";

                }else
                {
                    // $t_status = lang('label_t_violation');
                    //$extra_code = "<tr><th>".lang("label_t_violation")."</th><td>";
                    foreach($task['violations'] as $violation)
                    {
                        $violationTitle = $violation['violation_name'];
                        $extra_code.=  "(".$violation['violation_code'].") ".$violationTitle."<br>";
                        $notes .= ($notes!="")? "<br>".$violation["notes"]:$violation["notes"];
                    }
                    //$extra_code.="</td></tr>";
                }
                echo $extra_code;
                ?>


            </td>
        </tr>
        <tr class="item">

            <td colspan="2" style=" padding: 5px 15px;"><b>Following are notes submitted by inspectors during inspection:</b></td>
        </tr>
        <tr class="item">

            <td colspan="2" style=" padding: 5px 15px;"><?php echo ($notes!="")?$notes:"............................................................."?> </td>
        </tr>

        <tr class="item">

            <td colspan="2" style=" padding: 5px 15px; text-align: center"><br><br><br>With our kind regards</td>
        </tr>






        </tbody>
    </table>



</div>

</body></html>