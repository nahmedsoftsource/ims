<input type="hidden" name="selected_company_id" id="selected_company_id" value="<?php echo $company['id']?>">
<input type="hidden" name="selected_company_status" id="selected_company_status" value="<?php echo $company['is_closed']?>">
<table class="table table-striped table-bordered table-hover " >
    <tbody>

    <tr class="even gradeX">
        <th><?php echo lang('label_com_name_eng')?></th>
        <td><?php echo $company['company_name']?></td>
    </tr>
    <tr class="even gradeX">
        <th><?php echo lang('label_com_name_arabic')?></th>
        <td><?php echo $company['company_name_arabic']?></td>
    </tr>

<?php 
if(isset($company["establishment_type"]) && $company["establishment_type"]!= "Unlicensed")
{
    ?>
    <tr class="odd gradeX">
        <th><?php echo lang('label_com_license')?></th>
        <td><?php echo $company['license_info'] ?></td>
    </tr>
    <tr class="odd gradeX">
        <th><?php echo lang('label_com_lid')?></th>
        <td><?php echo $company['license_issue_date'] ?></td>
    </tr>
    <tr class="odd gradeX">
        <th><?php echo lang('label_com_led')?></th>
        <td><?php echo $company['license_expire_date'] ?></td>
    </tr>
    
    <?php
}

if(isset($company["alternativeNumber"]) && $company["alternativeNumber"]!= "")
{
    ?>
     <tr class="even gradeX">
        <th><?php echo lang('alternative_number')?></th>
        <td><?php echo $company['alternativeNumber']?></td>
    </tr>
    <?php 
}
?>
    
<?php  if(isset($company["freezone_zone"]) && $company["freezone_zone"]!= "")
{
    ?>
     <tr class="even gradeX">
        <th><?php echo lang('freezone_zone_nme')?></th>
        <td><?php echo $company['freezone_zone']?></td>
    </tr>
    <?php 
}
?>
    
    
    <tr class="even gradeX">
        <th><?php echo lang('label_com_landline')?></th>
        <td><?php echo $company['landline']?></td>
    </tr>
    <tr class="odd gradeX">
        <th><?php echo lang('label_com_phone')?></th>
        <td><?php echo $company['phone_no']?></td>
    </tr>
    <tr class="even gradeX">
        <th><?php echo lang('label_com_email')?></th>
        <td><?php echo $company['email_address']?></td>
    </tr>

    <tr class="odd gradeX">
        <th><?php echo lang('label_com_cat')?></th>
        <td> <?php
            if(isset($company["categories"]) && is_array($company["categories"]) && count($company["categories"]) > 0)
            {
                foreach($company["categories"] as $ins_category){
                    echo $ins_category["category_name"]."<br>";
                }
            }
            ?></td>
    </tr>
    <tr class="odd gradeX">
        <th><?php echo lang('label_com_address')?></th>
        <td width="60%" style="word-break: break-all"><?php echo $company['address'] ?></td>
    </tr>
    <tr class="even gradeX">
        <th><?php echo lang('label_t_pro_name')?></th>
        <td><?php echo $company['pro_name'] ?></td>
    </tr>
    <tr class="even gradeX">
        <th><?php echo lang('label_t_pro_email')?></th>
        <td><?php echo $company['pro_email'] ?></td>
    </tr>
    <tr class="even gradeX">
        <th><?php echo lang('label_t_pro_contact')?></th>
        <td><?php echo $company['pro_contact_no'] ?></td>
    </tr>
    <tr class="even gradeX">
        <th><?php echo lang('label_com_activity_code')?></th>
        <td><?php echo $company['activity_code'] ?></td>
    </tr>
    <tr class="even gradeX">
        <th><?php echo lang('label_com_status')?></th>
        <td class="company-status-box"><?php echo ($company['is_closed']==1)?lang("status_closed"):lang("status_open") ?></td>
    </tr>

    </tbody>
</table>