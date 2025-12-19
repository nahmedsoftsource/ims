<table class="table table-striped table-bordered table-hover record_tbl" >
    <thead>
    <tr>
        <th><?php echo lang('label_vw_ins_name')?></th>
        <th><?php echo lang('label_vw_company')?></th>
        <th><?php echo lang('label_mv_title')?></th>
        <th><?php echo lang('label_vw_date')?></th>
        <th><?php echo lang('label_vw_evidence')?></th>
        <th><?php echo lang('label_detail')?></th>

    </tr>
    </thead>
    <tbody>
    <?php
    foreach($data as  $k=>$value)
    {

        ?>
        <tr class="odd gradeX violation_class">
            <td width="15%" align="center"><a href="<?php echo base_url()?>admin/reports/inspector_report_details/<?php echo $value['inspector_id']?>"  data-id="<?php echo $value['inspector_id']?>"  class="inspector_details"><?php echo $value['name']?></a></td>
            <td><a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value['company_id'] ?>"  data-id="<?php echo $value['company_id']?>"  class="company_details"><?php echo $value['company_name']?></a></td>
            <td><?php
                if($value["is_canceled"]==1){
                    echo "<strike>".$value['violation_name']."</strike>";
                }else{
                    echo $value['violation_name'];
                }
                ?></td>
            <td width="10%"><?php echo date('d-m-Y', strtotime($value['entry_datetime']));?></td>
            <td width="8%"> <a href="#"   class="btn btn-outline btn-block btn-primary no-border" title="View Evidence"><i class="fa fa-file-image-o"></i> </a>
            </td>
            <td width="8%"><a href="<?php echo base_url()?>admin/violation/result/<?php echo $value['list_id']?>/<?php echo $value['task_id']?>"   class="btn btn-outline btn-success btn-block no-border" title="Details"><i class="fa fa-eye"></i></a></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>