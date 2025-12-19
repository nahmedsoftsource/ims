<?php
$classification_categories_listing = (isset($classification_categories) && is_array($classification_categories))?$classification_categories:array();
$dstListing = (isset($classification_categories) && is_array($classification_categories))?$classification_categories:array();
?>
<div class="dataTable_wrapper company_filter_tbl" style="overflow: auto">
    <table class="table table-striped table-bordered table-hover record_tbl"  >
        <thead>
        <tr>
            <th><?php echo  lang("label_t_est_name")?></th>
            <th><?php echo  lang("completed_date")?></th>
            <?php
            if(isset($classification_categories_listing) && is_array($classification_categories_listing) && count($classification_categories_listing) > 0)
            {
                foreach ($classification_categories_listing as $dst_cat_list)
                {
                    $catName = (isset($dst_cat_list["name"]))?$dst_cat_list["name"]:"";
                    $catNameArabic = (isset($dst_cat_list["name_arabic"]))?$dst_cat_list["name_arabic"]:"";
                    ?>
                    <th><?php echo (isset($site_lang) && $site_lang=="english")?$catName: $catNameArabic?></th>
                    <?php
                }
            }
            ?>
        </tr>
        </thead>
        <tbody>
        <?php
        if(isset($data) && is_array($data) && count($data) > 0)
        {
            foreach ($data as $dst_report)
            {
                ?>
                <tr>
                    <td><?php
                        if(isset($dst_report["company_name"]) && isset($dst_report["license_info"]) && isset($site_lang) && $site_lang=="english")
                        {
                            echo $dst_report["company_name"]." (".$dst_report["license_info"].")";
                        }
                        else if(isset($dst_report["company_name_arabic"]) && isset($dst_report["company_name_arabic"]))
                        {
                            echo  "(".$dst_report["license_info"].") ".$dst_report["company_name_arabic"];
                        }
                        ?></td>
                    <td><?php
                        echo (isset($dst_report["completed_date"]) && $dst_report["completed_date"]!="")?date("Y-m-d h:i A", strtotime($dst_report["completed_date"])):"";
                        ?></td>
                    <?php
                    for($a = 0; $a< count($dstListing); $a++)
                    {
                        ?>
                        <td>
                            <?php
                            if(isset($dst_report["selected_options"]) && is_array($dst_report["selected_options"]) && count($dst_report["selected_options"]) >0)
                            {
                                foreach ($dst_report["selected_options"] as $selected_option){
                                    if(isset($selected_option["DST_ListID"]) && $selected_option["DST_ListID"]==$dstListing[$a]["id"])
                                    {
                                        echo (isset($selected_option["value"]))?$selected_option["value"]:"";
                                    }

                                }
                            }

                            ?>
                        </td>
                        <?php
                    }
                    ?>
                </tr>
                <?php
            }
            ?>
            <?php
            if(isset($data_result) && is_array($data_result) && count($data_result) >0)
            {
                ?>
                <tr>

                    <td style="border-right: none"><b>Result</b></td>
                    <td></td>
                    <?php
                    for($a = 0; $a< count($dstListing); $a++)
                    {
                        ?>
                        <td>
                            <?php

                            for($b = 0; $b < count($data_result) ; $b++)
                            {
                                if(isset($data_result[$b]["id"]) && strtolower($data_result[$b]["id"])==strtolower($dstListing[$a]["id"]))
                                {
                                    echo $data_result[$b]["met"]."/".$data_result[$b]["unmet"];
                                }
                            }

                            ?>
                        </td>
                        <?php
                    }
                    ?>

                </tr>
                <?php
            }
            ?>

            <?php
        }
        ?>

        </tbody>
    </table>
</div>

<div class="row">

    <div class="col-sm-12">
        <?php   if((isset($to_no)) && $to_no > 0){
        ?>
        <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo (isset($start_no))?$start_no:"";?> to <?php echo $to_no;?> of <?php echo (isset($total_no))?$total_no:"";?> records</div></div>
    <?php } ?>
</div>
<div class="col-sm-12">
    <div class="dataTables_paginate paging_simple_numbers"
         id="dataTables-example_paginate">
        <?php
        //render pagination
        echo (isset($links))?$links:"";
        ?>
    </div>
</div>