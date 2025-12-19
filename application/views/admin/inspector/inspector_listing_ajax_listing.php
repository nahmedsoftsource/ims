<div class="dataTable_wrapper inspector_filter_tbl">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr >
            <th><?php echo lang('label_ins_name')?></th>
            <th><?php echo lang('label_ins_job')?></th>
            <!--  <th><?php /*echo lang('label_ins_dept')*/?></th>-->
            <th><?php echo lang('label_ins_hos')?></th>
            <th><?php echo lang('label_ins_status')?></th>
            <th><?php echo lang('label_action')?></th>
        </tr>
        </thead>
        <tbody>
        <?php
        foreach($data as $inspector)
        {
            ?>
            <tr class="odd gradeX">
                <td><?php echo $inspector['name']?></td>
                <td><?php echo $inspector['job']?></td>
                <!--<td><?php /*echo $inspector['department']*/?></td>-->
                <td><?php echo $inspector['hos_name']?></td>
                <td ><?php echo ucfirst(str_replace("_", " ",$inspector['status']))?></td>
                <td>
                    <a href="#" class="btn btn-outline btn-info active_inactive no-border" data-toggle="modal" data-target="#myModalActiveInactive" data-id="<?php echo $inspector['id']?>" title="Active/Inactive" ><i class="fa fa-toggle-on"></i></a>
                    <a href="#" class="btn btn-outline btn-success get_inspector_detail_btn no-border" data-id="<?php echo $inspector['id']?>"  title="Details"><i class="fa fa-eye"></i></a>


                    <a href="#" class="btn btn-primary btn-outline show_map no-border"   data-lat="<?php echo $inspector['latitude']?>" data-long="<?php echo $inspector['longitude']?>" title="Location" >
                        <i class="fa fa-map-marker"></i></a>

                    <?php if(is_granted()){?>
                    <!-- <a href="#"  data-id="<?php /*echo $inspector['id']*/?>" data-type="ins" class="btn btn-outline btn-danger delete_btn no-border" title="Remove">
                                                  <i class="fa fa-times"></i> </a>-->

                    <a href="<?php echo base_url()?>admin/inspector/edit/<?php echo $inspector['id']?>" class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>
                </td>
                <?php } ?>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
</div>
<div class="row">
    <div class="col-sm-12">
        <?php
        if($to_no > 0){
        ?>
        <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo $start_no;?> to <?php echo $to_no;?> of <?php echo $total_no;?> records</div></div>
    <?php } ?>
    <div class="col-sm-12">
            <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                <?php
                echo $links;
                ?>
            </div></div></div>

    <!-- /.table-responsive -->

</div>