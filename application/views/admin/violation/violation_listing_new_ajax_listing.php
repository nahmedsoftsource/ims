<div class="dataTable_wrapper violation_filter_tbl">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>
            <th><?php echo lang('label_vw_ins_name')?></th>
            <th><?php echo (isset($freelance_driver_chk))?lang('label_freelance_driver_name_ind'):lang('label_vw_company')?></th>
            <th><?php echo lang('label_mv_title')?></th>
            <th><?php echo lang('label_mv_code')?></th>
            <th><?php echo lang('label_vw_date')?></th>
            <th><?php echo lang('label_action')?></th>


        </tr>
        </thead>
        <tbody>
        <?php
        foreach($data as  $k=>$value)
        {
            ?>
            <tr class="odd gradeX violation_class">
                <td width="15%" align="center"><a href="<?php echo base_url()?>admin/reports/inspector_report_details/<?php echo $value['inspector_id']?>"  data-id="<?php echo $value['inspector_id']?>"  class="inspector_details"><?php echo $value['name']?></a></td>
                <td>
                    <?php
                    if(isset($freelance_driver_chk) && isset($value["driverName"]) && $value["driverName"]!="")
                    {
                    ?>
                    <a href="#" class="freelance_driver_detail_btn" data-id="<?php echo $value["driverID"]?>"><?php echo $value['driverName']?></a>
                    <?php
                    }else
                    {
                    ?>
                    <a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['company_id'] ?>"  data-id="<?php echo $value['company_id']?>"  class="company_details"><?php echo $value['company_name']?></a></td>
                        <?php
                    }
                    ?>
                <td><?php
                    if($value["is_canceled"]==1){
                        echo "<strike>".$value['violation_name']."</strike>";
                    }else{
                        echo $value['violation_name'];
                    }
                    ?></td>
                <td><?php echo $value["violation_code"]?></td>
                <td width="10%"><?php echo date('d-m-Y', strtotime($value['entry_datetime']));?></td>

                <td>
                    <a href="#"  data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-primary vms_details_btn no-border" title="Details"><i class="fa fa-file-text"></i></a>
                    <a href="<?php echo base_url()?>admin/violation/result/<?php echo $value['list_id']?>/<?php echo $value['task_id']?>"   class="btn btn-outline btn-success no-border" title="Task Details"><i class="fa fa-eye"></i></a>
                    <?php
                    if(is_array($value["media"]) && count($value["media"])>0){
                        ?>
                        <a href="#"   class="btn btn-outline  btn-primary no-border view-evidence-btn" title="View Evidence" data-id="<?php echo $value["result_id"]?>"><i class="fa fa-file-image-o"></i> </a>
                    <?php } ?>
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
</div>
<!--<div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing 51 to 57 of 57 entries</div></div>-->
<div class="col-sm-12">
    <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
        <?php
        echo $links;
        ?>
    </div>
</div>