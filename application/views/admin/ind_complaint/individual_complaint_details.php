
<?php 
$startHours = date("Y-m-d H:i:s", time());
$endHours = date("Y-m-d H:i:s", time());

if(isset($data["startDatetime"]) && $data["startDatetime"]!= "")
{
    $startHours = date("Y-m-d H:i:s", strtotime($data["startDatetime"]));
}

if(isset($data["closeDatetime"]) && $data["closeDatetime"]!= "")
{
    $endHours = date("Y-m-d H:i:s", strtotime($data["closeDatetime"]));
}


$slaTime = get_sla_hours($startHours, $endHours);

?>
 <table class="table table-striped table-bordered table-hover record_tbl" >
  <tbody>
      <tr>
          <th><?php echo lang('reference_number');?></th>
          <td><?php echo (isset($data["id"]))?$data["id"]:"";?></td>
          </tr>
          <tr>
          <th><?php echo lang('ticket_number');?></th>
          <td><?php echo (isset($data["ticketId"]))?$data["ticketId"]:"";?></td>
          </tr>
          <tr>
          <th><?php echo lang('est_individual');?></th>
            <td>
            <?php
            if(isset($data["referenceType"]) &&  $data["referenceType"] =="Individual")
                 {
                     echo ($site_lang=="english")?$data['fullName']:$data['fullName_Arabic'];
                 }else{
                     echo ($site_lang=="english")?$data['company_name']:$data['company_name_arabic'];
                 }
                 ?>
                 
            </td>
            </tr>
          <tr>
          <th><?php echo lang('created_by');?></th>
           <td><?php 
           $createdby = isset($data["created_by"])?$data["created_by"]:"";
           
           if($createdby == "bsadmin")
           {
               $createdby  = "Admin";
           }
           
           echo (isset($data["created_by"]))? $data["created_by"]:""?></td>
           </tr>
          <tr>
          <th><?php echo lang('created_on');?></th>
          <td><?php echo  isset($data['createdOn'])? date("Y-m-d h:i A", strtotime($data['createdOn'])):""; ?></td>
          
          </tr>
          <tr>
          <th><?php echo lang('complaint_type');?></th>
          <td><?php echo (isset($data['complaintTypeName']))?$data['complaintTypeName']:"" ?></td>
          </tr>
          <tr>
          <th><?php echo lang('priority');?></th>
          
          <td><?php echo (isset($data["priority"]))?$data["priority"]:""?></td>
          </tr>
          <tr>
          <th><?php echo lang('label_ins_hos');?></th>
           <td> <?php echo (isset($data["hosName"]))?$data["hosName"]:""?></td>
           </tr>
          <tr>
          <th><?php echo lang('label_section');?></th>
          <td>  <?php echo (isset($data["sectionName"]))?$data["sectionName"]:""?></td>
          </tr>
          <tr>
          <th><?php echo lang('total_sla_time');?></th>
          <td>    <?php echo (isset($data["sla_total_time"]))?$data["sla_total_time"]:""?> </td>
          </tr>
          <tr>
         
          <th><?php echo lang('status');?></th>
          <td>  <?php echo (isset($data["status"]))?$data["status"]:""?></td>
          </tr>
          <tr>
           <th><?php echo lang('complaint_close_reason');?></th>
          <td>  <?php echo (isset($data["reason"]))?$data["reason"]:""?></td>
          

         
      </tr>
  </tbody>
 
</table>

