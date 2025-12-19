<div class="dataTable_wrapper">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>
            <th><?php echo lang('label_rep_com_name');?></th>
            <th><?php echo lang('label_com_license');?></th>
            <th><?php echo lang('created_by');?></th>
            <th><?php echo lang('created_date');?></th>
            <th><?php echo lang('date_to_attend');?></th>
            <th><?php echo lang('department');?></th>
            <th><?php echo lang('label_rep_status');?></th>
            <th style="width: 60px"><?php echo lang('label_action');?></th>
        </tr>
        </thead>
        <tbody>
        <?php
        foreach($data as $value)
        {
            $status = "";
            $escalatedClass="";
            if($value["escalated"]==0 && $value["actioned"]==0)
            {
                $status= lang("pending");

            }else   if($value["escalated"]==0 && $value["actioned"]==1)
            {
                $status=lang("actioned");
                $escalatedClass="success";
            }
            else if($value["escalated"]==1 && $value["actioned"]==0)
            {
                $status=lang("escalated");
                $escalatedClass="danger";
            }
            else if($value["escalated"]==1 && $value["actioned"]==1)
            {
                $status=lang("actioned");
                $escalatedClass="warning";
            }

            ?>
            <tr class="odd gradeX <?php echo $escalatedClass?>" id="request_to_attend<?php echo $value["id"]?>">
                <td>
                    <?php
                    if(isset($admin_profile["role"]) && $admin_profile["role"]!="cst")
                    {
                        ?> <a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['companyID']?>"> <?php echo ($site_lang=="english")?$value['company_name']:$value['company_name_arabic'] ?></a><?php
                    }else{
                        ?><?php echo ($site_lang=="english")?$value['company_name']:$value['company_name_arabic'] ?><?php
                    }
                    ?>
                </td>
                <td>
                    <?php echo (isset($value["license_info"]))?$value["license_info"]:""?>
                </td>
                <td id="r<?php echo $value['id']?>">
                    <?php  echo $value["created_by"]."-".$value["creater"]; ?>
                </td>
                <td><?php echo date("Y-m-d h:i A", strtotime($value['entry_datetime'])); ?></td>
                <td><?php echo date("Y-m-d h:i A",strtotime($value['date_to_attend'])); ?></td>
                <td><?php  echo ($site_lang=="english")?$value['department_name']:$value['department_name_arabic']; ?></td>
                <td id="request-status<?php echo $value["id"]?>" data-escalated-value="<?php echo $value["escalated"]?>"><?php echo $status;?> </td>
                <td>
                    <a href="#" data-id="<?php echo $value['id']?>"  data-status="<?php echo strtolower($status)?>"  class="btn btn-outline btn-primary no-border request-details-btn" title="<?php echo lang("label_detail")?>"><i class="fa fa-list-alt"></i></a>
                    <?php
                    if($value["actioned"]==0){
                        ?>
                        <a href="#" data-id="<?php echo $value['id']?>"   class="btn btn-outline btn-success no-border request-actioned-btn" title="<?php echo lang("mark_actioned")?>"><i class="fa fa-arrow-right"></i></a>
                        <?php
                    }
                    ?>

                </td>
            </tr>
            <?php

        }
        ?>
        </tbody>
    </table>
</div>

<div class="row"><div class="col-sm-12">
        <?php   if($to_no > 0){
        ?>
        <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo $start_no;?> to <?php echo $to_no;?> of <?php echo $total_no;?> records</div></div>
    <?php } ?>
    <div class="col-sm-12">
        <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
            <?php
            echo $links;
            ?>
        </div></div></div>