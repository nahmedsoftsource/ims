<table class="table table-striped table-bordered table-hover">
<thead>
<tr>
<th><?php echo lang("subvenu_status")?></th>
<th><?php echo lang("hh_ins_status")?></th>
<th><?php echo lang("subvenueId")?></th>
<th><?php echo lang("venue_comments")?></th>
<th><?php echo lang("subvenu_name_arb")?></th>
<th><?php echo lang("subvenu_name")?></th>
<th><?php echo lang("venue_width")?></th>
<th><?php echo lang("venue_length")?></th>
<th><?php echo lang("sub_venue_type")?></th>
<th><?php echo lang("subvenu_location")?></th>
<th><?php echo lang("subvenueClubContinent")?></th>
<th><?php echo lang("subvenueClubTheme")?></th>
<th><?php echo lang("subvenueCapacity")?></th>
<th><?php echo lang("expiry_date")?></th>
<th><?php echo lang("request_type")?></th>
<th><?php echo lang("date_time")?></th>
</tr>
</thead>

<tbody>
	<?php 
    if(isset($data) && is_array($data) && count($data) > 0)
    {
        foreach($data as $k=>$value)
        {?>
        <tr>
        <td><?php echo $value["status"]?></td>
        <td><?php echo $value["inspectionStatus"]?></td>
        <td><?php echo $value["subvenueId"]?></td>
        <td><?php echo $value["subvenueComment"]?></td>
        <td><?php echo $value["subvenueNameAr"]?></td>
        <td><?php echo $value["subvenueNameEn"]?></td>
        <td><?php echo $value["subvenueWidth"]?></td>
        <td><?php echo $value["subvenueLength"]?></td>
        <td><?php echo $value["subvenueType"]?></td>
        <td><?php echo $value["subvenueLocation"]?></td>
        <td><?php echo $value["subvenueClubContinent"]?></td>
        <td><?php echo $value["subvenueClubTheme"]?></td>
        <td><?php echo $value["capacity"]?></td>
        <td><?php echo $value["expiryDate"]?></td>
        <td><?php echo $value["request_type"]?></td>
        <td><?php echo date('Y-m-d h:i a', strtotime($value['entry_datetime']))?></td>
        </tr>
        <?php 
        }
    }else{
        ?>
         <tr> <td colspan="12">No history found</td></tr>
        <?php 
    }
    ?>
                                         
</tbody>
</table>