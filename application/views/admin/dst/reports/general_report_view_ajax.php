<?php
$classification_categories_listing = (isset($classification_categories) && is_array($classification_categories))?$classification_categories:array();
$dstListing = (isset($classification_categories) && is_array($classification_categories))?$classification_categories:array();
$dstResult = array();
for($x = 0; $x < count($dstListing) ; $x++)
{
    $dstResult[$dstListing[$x]["id"]]= array("met"=>0, "unmet"=>0);
}


?>
<div class="dataTable_wrapper company_filter_tbl" style="overflow: auto">
    <table class="table table-striped table-bordered table-hover record_tbl" style="width: 3000px"   >
        <thead>
        <tr>
            <th><?php echo  lang("label_t_est_name")?></th>
            <th><?php echo  lang("label_dst_result")?></th>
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
            $rowspan = (isset($complete_result) && $complete_result!="")?4:5;
            foreach ($data as $dst_report)
            {
                ?>
                <tr>
                    <td rowspan="<?php echo $rowspan?>"><?php
                        if(isset($dst_report["company_name"]) && isset($dst_report["license_info"]) && isset($site_lang) && $site_lang=="english")
                        {
                            echo $dst_report["company_name"]." (".$dst_report["license_info"].")";
                        }
                        else if(isset($dst_report["company_name_arabic"]) && isset($dst_report["company_name_arabic"]))
                        {
                            echo  "(".$dst_report["license_info"].") ".$dst_report["company_name_arabic"];
                        }
                        ?></td>
                </tr>


                <tr>
                    <td><?php echo lang("total_inspection")?></td>
                    <?php
                    for($a = 0; $a< count($dstListing); $a++)
                    {
                        ?>
                        <td>
                            <?php
                            if(isset($dst_report["selected_options"]) && is_array($dst_report["selected_options"]) && count($dst_report["selected_options"]) >0)
                            {
                                foreach ($dst_report["selected_options"] as $selected_option){
                                    if(isset($selected_option["id"]) && $selected_option["id"]==$dstListing[$a]["id"])
                                    {
                                        echo (isset($selected_option["met"]) && isset($selected_option["unmet"]))?($selected_option["unmet"]+$selected_option["met"]):0;
                                        $dstResult[$selected_option["id"]]["met"]+=$selected_option["met"];
                                        $dstResult[$selected_option["id"]]["unmet"]+=$selected_option["unmet"];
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
                if(isset($complete_result) && ($complete_result=="" || $complete_result=="successfull")){
                    ?>
                    <tr>
                        <td><?php echo lang("label_met")?></td>
                        <?php
                        for($a = 0; $a< count($dstListing); $a++)
                        {
                            ?>
                            <td>
                                <?php
                                if(isset($dst_report["selected_options"]) && is_array($dst_report["selected_options"]) && count($dst_report["selected_options"]) >0)
                                {
                                    foreach ($dst_report["selected_options"] as $selected_option){
                                        if(isset($selected_option["id"]) && $selected_option["id"]==$dstListing[$a]["id"])
                                        {
                                            echo (isset($selected_option["met"]))?($selected_option["met"]):0;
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
                if(isset($complete_result) && ($complete_result=="" || $complete_result=="violation")){
                    ?>
                    <tr>
                        <td><?php echo lang("label_unmet")?></td>
                        <?php
                        for($a = 0; $a< count($dstListing); $a++)
                        {
                            ?>
                            <td>
                                <?php
                                if(isset($dst_report["selected_options"]) && is_array($dst_report["selected_options"]) && count($dst_report["selected_options"]) >0)
                                {
                                    foreach ($dst_report["selected_options"] as $selected_option){
                                        if(isset($selected_option["id"]) && $selected_option["id"]==$dstListing[$a]["id"])
                                        {
                                            echo (isset($selected_option["unmet"]))?($selected_option["unmet"]):0;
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


                <tr>
                    <td><?php echo lang("last_inspection")?></td>
                    <?php
                    for($a = 0; $a< count($dstListing); $a++)
                    {
                        ?>
                        <td>
                            <?php
                            if(isset($dst_report["last_cat_inspection"]) && is_array($dst_report["last_cat_inspection"]) && count($dst_report["last_cat_inspection"]) >0)
                            {
                                foreach ($dst_report["last_cat_inspection"] as $last_ins){
                                    if(isset($last_ins["id"]) && $last_ins["id"]==$dstListing[$a]["id"] && isset($last_ins["LastInspection"]) && $last_ins["LastInspection"]!="")
                                    {
                                        $lastInspection = explode("=", $last_ins["LastInspection"]);
                                        echo (isset($lastInspection[0]) && $lastInspection[0]!="")?$lastInspection[0]."<br>":"";
                                        echo (isset($lastInspection[1]) && $lastInspection[1]!="")?$lastInspection[1]:"";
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


            if(isset($dstResult) && is_array($dstResult) && count($dstResult) >0)
            {
                ?>
                <tr>

                    <td style="border-right: none"><b><?php echo lang("label_dst_result")?></b></td>
                    <td></td>
                    <?php
                    for($a = 0; $a< count($dstListing); $a++)
                    {
                        ?>
                        <td>
                            <?php

                            foreach ($dstResult as $key=>$dst_cat_result)
                            {
                                if(isset($key) && strtolower($key)==strtolower($dstListing[$a]["id"]))
                                {
                                    if(isset($complete_result) && ($complete_result=="" || $complete_result=="successfull"))
                                    {
                                        echo lang("total_met").": ".$dst_cat_result["met"]."<br>";
                                    }
                                     
                                     if(isset($complete_result) && ($complete_result=="" || $complete_result=="violation"))
                                     {
                                        echo lang("total_unmet").": ".$dst_cat_result["unmet"]."<br>";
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