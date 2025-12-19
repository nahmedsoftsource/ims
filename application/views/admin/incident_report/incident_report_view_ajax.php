<div class="dataTable_wrapper company_listing" id="incident_listing">
    <table class="table table-striped table-bordered table-hover record_tbl" >
        <thead>
        <tr>
            <th><?php echo lang('incident_company')?></th>
            <th><?php echo lang('incident_inspector')?></th>
            <th><?php echo lang('incident_source')?></th>
            <th><?php echo lang('incident_datetime')?></th>

            <th><?php echo lang('label_action')?></th>
        </tr>
        </thead>
        <tbody>
        <?php
        foreach($data as $k=>$value)
        {
            $class = "success";
            if($value["urgency"]==2){
                $class = "warning";
            }else if($value["urgency"]==3){
                $class = "danger";
            }


            ?>
            <tr class="<?php echo $class;?> gradeX">
                <td>
                    <?php if($value["is_edited"]==1){
                        ?><img src="<?php echo base_url()?>images/edit.png"> <?php
                    }
                    ?>

                    <a href="<?php echo base_url()?>admin/reports/company_report_details/<?php echo $value["establishmentID"]?>"> <?php echo $value['company_name']?></a>

                </td>
                <td><a href="#"  data-toggle="modal" data-target="#myModalInspector" data-id="<?php echo $value["inspectorID"]?>" class="get_inspector_detail_btn"> <?php echo $value['first_name']?></a></td>
                <td><?php echo $value["source"]?></td>
                <td><?php echo date('Y-m-d h:i a', strtotime($value['entry_datetime']))?></td>

                <td>
                    <a href="#" class="btn btn-outline  btn-primary no-border view-notes-btn" title="View Notes" data-id="<?php echo $value["id"]?>" ><i class="fa fa-file-text"></i> </a>
                    <?php

                    if($value["media"] >0){
                        ?> <a href="#" class="btn btn-outline  btn-primary no-border view-media-btn" title="View media" data-id="<?php echo $value["id"]?>"><i class="fa fa-file-image-o"></i> </a>
                        <?php
                    }
                    ?>

                    <?php
                    if($value["task_status"]!="completed"){
                        ?>

                        <a href="#" class="btn btn-outline btn-info no-border incident_ask_more_info" title="Edit/Ask for more info" data-id="<?php echo $value["id"]?>"><i class="fa fa-edit"></i></a>
                    <?php } ?>
                    <!--  <?php /*if($value["status"]=="pending" && $value["category"]==1){*/?>
                                             <a href="#"   class="btn btn-outline btn-success incident_detail_btn no-border" data-id="<?php /*echo $value["establishmentID"]*/?>" data-inspector-name="<?php /*echo $value["first_name"]*/?>" title="Details" data-company-name="<?php /*echo $value["establishmentName"]*/?>"  data-inspector-id="<?php /*echo $value["inspectorID"]*/?>" data-incident-id="<?php /*echo $value["id"]*/?>"><i class="fa fa-eye"></i></a>
                                            --><?php /*} */?>



                    <?php if( $value["category"]==2){?>
                         <input type="checkbox" class="incident_chk_bx" name="selected_incidents[]" value="<?php echo $value["id"]?>">
                                             <?php } ?>


                </td>


                </td>
            </tr>
            <?php
        }
        ?>
        </tbody>
    </table>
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