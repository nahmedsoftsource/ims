<table class="table table-striped table-bordered table-hover record_tbl_spec" >
    <thead>
    <tr>
        <th ><?php echo lang('label_ins_com_name')?></th>
        <th><?php echo lang('label_ins_vio_name')?></th>

        <th ><?php echo lang('label_ins_date')?></th>



    </tr>
    </thead>
    <tbody>
    <?php
    foreach($violations as  $k=>$value)
    {
        $color_class = "violation_class";

        ?>
        <tr class="odd gradeX <?php echo $color_class?>">
            <td  style="width: 30% !important;">
                <?php
                if(isset($value["driverName"]) && $value["driverName"]!="")
                {
                    ?>
                    <a href="#" class="freelance_driver_detail_btn" data-id="<?php echo $value["driverID"]?>"><?php echo $value['driverName']?></a>

                    <?php
                }else
                {
                    ?>
                    <a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['company_id']?>"><?php echo $value['company_name']?></a>
                    <?php
                }
                ?>
            </td>
            <td><?php  echo $value['violation_name']; ?></td>
           <td style="width: 25%"><?php echo date('Y-m-d h:i A', strtotime($value['completed_date']));?></td>

        </tr>
        <?php
    }
    ?>
    </tbody>
</table>