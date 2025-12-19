<div class="dataTable_wrapper company_filter_tbl">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>

            <th><?php echo lang('zone_name')?></th>
            <th><?php echo lang('zone_name_arabic')?></th>
            <th><?php echo lang('label_t_ins_name')?></th>
            <?php
            if(isset($zone_status) && $zone_status=="completed"){
                ?>
                <th><?php echo lang('label_t_start_date')?></th>
                <th><?php echo lang('label_t_completed_date')?></th>
                <?php
            }else{
                ?>
                <th><?php echo lang('label_t_s_date')?></th>
                <th><?php echo lang('label_t_due_date')?></th>
                <?php
            }
            ?>

            <th><?php echo lang('label_t_status')?></th>
            <th><?php echo lang('label_action')?></th>
        </tr>
        </thead>
        <tbody>
        <?php
        foreach($data as $k=>$value)
        {
            ?>
            <tr>
                <td> <?php echo $value["zone_name"]?></td>
                <td> <?php echo $value["zone_name_arabic"]?></td>
                <td>
                    <a href="<?php echo base_url() ?>admin/reports/inspector_report_details/<?php echo $value["inspector_id"]?>"> <?php echo $value["first_name"] ?></a>

                </td>
                <?php
                if(isset($zone_status) && $zone_status=="completed"){
                    ?>
                    <td><?php   if ($value['started_datetime']!=""){
                             echo date("M d,Y h:i A", strtotime($value['started_datetime']));
                    }else if($value['completed_datetime']!=""){
                            echo date("M d,Y h:i A", strtotime($value['completed_datetime']));
                        } ?>
                    </td>
                    <td><?php echo ($value['completed_datetime']!="")?date("M d,Y h:i A", strtotime($value['completed_datetime'])):"" ?></td>
                    <?php
                }else{
                    ?>
                    <td> <?php echo ($value['start_date']!="")?date("M d,Y h:i A", strtotime($value['start_date'])):"" ?></td>
                    <td> <?php echo ($value['due_date']!="")?date("M d,Y h:i A", strtotime($value['due_date'])):"" ?></td>
                    <?php
                }
                ?>


                <td>
                    <?php
                    if($value["zone_status"]=="notstarted"){
                        echo "Not Started";
                    }else if($value["zone_status"]=="on_way"){
                        echo "On Way";
                    }else if($value["zone_status"]=="started"){
                        echo "Started";
                    }else if($value["zone_status"]=="completed"){
                        echo "Completed";
                    }

                    ?>
                </td>

                <td width="17%">
                    <a href="#"  data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-success no-border zone-task-listing-btn" title="Details"><i class="fa fa-eye"></i></a>
                    <a href="#" data-id="<?php echo $value["id"]?>" class="btn btn-outline btn-primary  zone-summary-btn no-border" title="Summary"><i class="fa fa-list-alt"></i></a>
                    <?php
                    if($value["zone_status"]=="notstarted"){
                      ?>
                        <!--<a href="<?php /*echo base_url() */?>admin/task/edit_zone_task/<?php /*echo $value['id'] */?>"
                           class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>-->

                        <a href="#"  data-id="<?php echo $value['id']?>" data-type="zone_assignment" class="btn btn-outline btn-danger delete_btn no-border" title="Remove">
                            <i class="fa fa-times"></i> </a>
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

<div class="row">
    <div class="col-sm-12">
    <?php   if(isset($to_no) && $to_no > 0){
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

    <!-- /.table-responsive -->

</div>