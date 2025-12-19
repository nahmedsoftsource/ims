<table class="table table-striped table-bordered table-hover ">
<tr class="even gradeX">
	<td><?php echo lang("subvenu_name")?></td>
	<td><?php echo $data["subvenueNameEn"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("subvenu_name_arb")?></td>
	<td><?php echo $data["subvenueNameAr"]?></td>
</tr>
<tr class="even gradeX">
	<td><?php echo lang("subvenu_est_name")?></td>
	<td><?php echo $data["facilityNameEn"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("subvenu_est_name_arb")?></td>
	<td><?php echo $data["facilityNameAr"]?></td>
</tr>
<tr class="even gradeX">
	<td><?php echo lang("license_number")?></td>
	<td><?php echo $data["tradeLicenseNumber"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("venue_est_license_validity")?></td>
	<td><?php echo $data["licenseValidUntil"]?></td>
</tr>

<tr class="odd gradeX">
	<td><?php echo lang("license_source")?></td>
	<td><?php echo $data["licenseSource"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("venue_type")?></td>
	<td><?php echo $data["venueType"]?></td>
</tr>
<tr class="even gradeX ">
	<td><?php echo lang("venue_address")?></td>
	<td><?php echo $data["venueAddress"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("venue_width")?></td>
	<td><?php echo $data["subvenueWidth"]?></td>
</tr>
<tr class="even gradeX">
	<td><?php echo lang("venue_length")?></td>
	<td><?php echo $data["subvenueLength"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("sub_venue_type")?></td>
	<td><?php echo $data["subvenueType"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("subvenu_location")?></td>
	<td><?php echo $data["subvenueLocation"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("subvenueClubContinent")?></td>
	<td><?php echo $data["subvenueClubContinent"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("subvenueClubTheme")?></td>
	<td><?php echo $data["subvenueClubTheme"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("subvenueCapacity")?></td>
	<td><?php echo $data["capacity"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("expiry_date")?></td>
	<td><?php echo $data["expiryDate"]?></td>
</tr>

<tr class="odd gradeX">
	<td><?php echo lang("venue_record_id")?></td>
	<td><?php echo $data["amendmentRecordId"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("contact_name")?></td>
	<td><?php echo $data["contact_name"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("contact_mobile_no")?></td>
	<td><?php echo $data["contact_mobile_no"]?></td>
</tr>


<tr class="odd gradeX">
	<td><?php echo lang("subvenu_request_date")?></td>
	<td><?php 
	if(isset($data["request_datetime"]) &&  $data["request_datetime"]!= "")
	{
	    echo date('Y-m-d h:i a', strtotime($data['request_datetime']));
	}else if(isset($data["amendDateTime"]) &&  $data["amendDateTime"]!= ""){
	    echo date('Y-m-d h:i a', strtotime($data['amendDateTime']));
	}
	else {
	    echo date('Y-m-d h:i a', strtotime($data['requestDateTime']));
	}
	
	?></td>
	
</tr>
<tr class="odd gradeX ">
	<td><?php echo lang("venue_comments")?></td>
	<td><?php echo $data["subvenueComment"]?></td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("subvenu_select_status")?></td>
	<td><?php echo $data["inspectionStatus"]?></td>
</tr>

<?php 
if(isset($data["eprmit_status"]) && $data["eprmit_status"]!= "")
{
    ?>
    <tr class="odd gradeX ">
	<td><?php echo lang("epermit_status")?></td>
	<td><?php echo $data["eprmit_status"]?>
	
	 <?php 
      if($data["eprmit_status"]!= "true")
      {
       ?>   
       <a href="#" class="btn btn-outline btn-warning pull-right resubmit-subvenue-inspection" data-requestid="<?php echo (isset($data["subvenueRequestId"]))?$data["subvenueRequestId"]:""?>"  data-id="<?php echo (isset($data["id"]))?$data["id"]:""?>"><?php echo lang("resbumit_rest")?></a>
       <?php    
      }
      ?>
                                              
	</td>
</tr>
<tr class="odd gradeX">
	<td><?php echo lang("epermit_message")?></td>
	<td><?php echo $data["epermit_error"]?></td>
</tr>

    <?php 
}
?>
<tr class="odd gradeX">
	<td colspan="2">
		
		<?php 
   if(isset($data["result"]) && is_array($data["result"]) && isset($data["result"]["status"]) && $data["result"]["status"]!="" )
    {
        ?>
        <tr>
        <td colspan="2">
         <table class="table table-striped table-bordered table-hover" style="max-height: 200px; overflow: auto">
          	<thead>
          	<tr>
          		<th><?php echo lang('venue_reference_no')?></th>
          		<th><?php echo lang('label_t_ins_name')?></th>
          		<th><?php echo lang('venue_completed_datetime')?></th>
          		<th><?php echo lang('subvenu_status')?></th>
          		<th><?php echo lang('venue_media')?></th>
          		<th><?php echo lang('venue_comments')?></th>
          		<th><?php echo lang('venue_hos_note')?></th>
          		
          	</tr>
          	</thead>
          	<tbody>
          	<tr>
          		<td><a href="<?php echo base_url()?>admin/task/results/<?php echo $data["result"]["task_id"]?>" target="_blank"><?php echo $data["result"]["task_id"]?></a></td>
          		<td><?php echo $data["result"]["inspectorName"]?></td>
          		<td><?php echo  date("Y-m-d h:i:s A", strtotime($data["result"]["submit_time"]))?></td>
          		<td><?php echo $data["result"]["status"]?></td>
          		<td><?php
          		if(isset($data["result"]["media"]) && is_array($data["result"]["media"]))
          		{
          		    $attachedMedia = $data["result"]["media"];
          		    foreach ($attachedMedia as $media){
          		        ?>
          		    <a href="<?php echo base_url()?>uploads/<?php echo $media["media_path"];?>"  target="_blank"><?php echo lang("venue_view_media") ?></a> <br/>
          		    <?php 
          		    }
          		   
          		}
          		?></td>
          		<td class="wordbreak-class" ><?php echo $data["result"]["note"]?></td>
          		<td class="wordbreak-class" ><?php echo $data["result"]["hos_note"]?></td>
          		
          		
          	</tr>
          	</tbody>
          </table>
        </td>
        </tr>
        <?php 
    }
    
    ?>
    
	</td>
	
</tr>


</table>