<div class="dataTable_wrapper company_listing" id="company_listing">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>
            <th><?php echo lang('label_com_name')?></th>
            <th><?php echo lang('label_com_name_arabic')?></th>
            <th><?php echo lang('label_com_license')?></th>
            <th><?php echo lang('label_com_lid')?></th>
            <th><?php echo lang('label_com_led')?></th>
            <th><?php echo lang('label_com_status')?></th>

            <th><?php echo lang('label_action')?></th>
        </tr>
        </thead>
        <tbody>
        <?php
        if(isset($data) && is_array($data) && count($data) > 0)
        {
            foreach($data as $k=>$value)
            {
                ?>
                <tr class="odd gradeX">
                    <td><a href="<?php  echo base_url()?>admin/reports/company_report_details/<?php echo $value["id"]?>" ><?php echo $value['company_name']?></a></td>
                    <td><a href="<?php  echo base_url()?>admin/reports/company_report_details/<?php echo $value["id"]?>" ><?php echo $value['company_name_arabic']?></a></td>
                    <td><?php echo $value['license_info']?></td>
                    <td><?php echo $value['license_issue_date']?></td>
                    <td><?php echo $value['license_expire_date']?></td>
                    <td>
                        <?php
                        if(isset($value["is_closed"]) && $value["is_closed"]==0)
                        {
                            echo lang("status_open");
                        }else
                        {
                            echo lang("status_closed");
                        }
                        ?>
                    </td>


                    <td>
                        <a href="#"   class="btn btn-outline btn-success company_detail_btn no-border" data-id="<?php echo $value["id"]?>" title="Details"><i class="fa fa-eye"></i></a>

                        <a href="<?php echo base_url()?>/admin/task/add_task?id=<?php echo $value["id"]?>"  target="_blank"  class="btn btn-outline no-border btn-primary" data-id="<?php echo $value["id"]?>" title="Assign Task"><i class="fa fa-plus"></i></a>


                    </td>


                    </td>
                </tr>
                <?php
            }
        }

        ?>
        </tbody>
    </table>
</div>
<div class="row"><div class="col-sm-12">
        <?php   if(isset($to_no) &&  $to_no > 0){
        ?>
        <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo isset($start_no) ?$start_no:0;?> to <?php echo $to_no;?> of <?php echo isset($total_no)?$total_no:0;?> records</div></div>
    <?php } ?>
    <div class="col-sm-12">

        <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                <?php
                echo isset($links)?$links:"";
                ?>
            </div></div></div>