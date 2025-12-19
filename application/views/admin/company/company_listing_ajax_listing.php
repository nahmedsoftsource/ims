<div class="dataTable_wrapper company_listing" id="company_listing">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>
            <th><?php echo lang('label_com_name')?></th>
            <th><?php echo lang('label_com_name_arabic')?></th>
            <th><?php echo lang('label_com_license')?></th>
            <th><?php echo lang('label_com_lid')?></th>
            <th><?php echo lang('label_com_led')?></th>

            <th><?php echo lang('label_action')?></th>
        </tr>
        </thead>
        <tbody>
        <?php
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
                    <a href="#"   class="btn btn-outline btn-success company_detail_btn no-border" data-id="<?php echo $value["id"]?>" title="Details"><i class="fa fa-eye"></i></a>
                    <?php if(is_granted()){?>
                        <!--  <a href="#" data-id="<?php /*echo $value['id'] */?>" data-type="company"
                                               class="btn btn-outline btn-danger delete_btn no-border" title="Remove"><i class="fa fa-times"></i> </a>
                                            <a href="<?php /*echo base_url() */?>admin/company/edit_company/<?php /*echo $value['id'] */?>"
                                               class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>-->
                    <?php } ?></td>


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