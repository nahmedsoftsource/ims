<table class="table table-striped table-bordered table-hover record_tbl" >
    <thead>
    <tr>
        <th><?php echo lang('label_com_name')?></th>
        <th>Company Name(Arabic)</th>
        <th><?php echo lang('label_com_license')?></th>

        <th><?php echo lang('label_action')?></th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach($data as $k=>$value)
    {
        ?>
        <tr class="odd gradeX">
            <td><?php echo $value['company_name']?></td>
            <td><?php echo $value['company_name_arabic']?></td>
            <td><?php echo $value['license_info']?></td>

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