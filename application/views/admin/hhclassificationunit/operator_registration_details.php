
<style>
.wordbreak-class{
 word-break: break-all !important;
 
}</style>

<div id="wrapper">

      <!-- Navigation -->
    <?php echo isset($left_navigation)?$left_navigation:""; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('hh_operator_details')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                          <div class="panel-body" id="listing_container">
                          <div class="dataTable_wrapper company_listing" id="incident_listing">
                              <div class="row">
                                  <div class="col-md-12">
                                  <table class="table table-striped table-bordered table-hover">
                                    <tr>
                                        <th><?php echo lang("hh_record_id")?> </th>
                                        <td><?php echo (isset($data["record"]))?$data["record"]:""?> </dh>
                                    </tr>
                                      <tr>
                                          <th><?php echo lang("request_date_time")?></th>
                                          <td><?php echo (isset($data["request_datetime"]))?date('Y-m-d h:i a', strtotime($data['request_datetime'])):""?> </td>
                                      </tr>
                                      <tr>
                                          <th><?php echo lang("unit_status")?> </th>
                                          <td><?php echo (isset($data["status"]))?$data["status"]:""?> </td>
                                      </tr>
                                     	<?php 
                                     	if(isset($data["hos_note"]) && $data["hos_note"]!="")
                                     	{
                                     	    ?>
                                     	    <tr>
                                              <th><?php echo lang("hos_note")?> </th>
                                              <td class="wordbreak-class"><?php echo (isset($data["hos_note"]) && $data["hos_note"]!= "")?$data["hos_note"]:""?> </td>
                                          </tr>
                                      <?php 
                                     	}
                                     	?>
                                       
                                       <tr>
                                          <th><?php echo lang("inspector_note")?> </th>
                                          <td class="wordbreak-class"><?php echo (isset($data["inspector_note"]))?$data["inspector_note"]:""?> </td>
                                      </tr>
                                      <tr>
                                          <th><?php echo lang("attached_media")?> </th>
                                          <td>
                                          <?php 
                                          if(isset($data["media"]) && is_array($data["media"]) && count($data["media"]) > 0)
                                          {
                                              foreach ($data["media"] as $media)
                                              {
                                                  ?>
                                                    <a href="<?php echo base_url()?>uploads/<?php echo $media["media_path"];?>"  target="_blank"><?php echo lang("view_media") ?></a>  &nbsp; 
                                                    <?php 
                                              }
                                          }
                                          ?>
                                           </td>
                                      </tr>
                                      
                                       <?php 
                                       if(isset($data["status"]) && $data["status"]!= "" && ( strtolower($data["status"]) == "approved" || strtolower($data["rejected"]) == ""))
                                      {
                                          ?>
                                           <tr>
                                              <th><?php echo lang("hh_status")?> </th>
                                              <td><?php echo (isset($data["code"]) && data["code"]!= "")?$data["code"]:""?> 
                                              
                                              <?php 
                                              if($data["code"] =="" || $data["code"]!= "0")
                                              {
                                               ?>   
                                               <a href="#" class="btn btn-outline btn-warning pull-right resubmit-hh-inspection" data-id="<?php echo (isset($data["id"]))?$data["id"]:""?>"><?php echo lang("resbumit_rest")?></a>
                                               <?php    
                                              }
                                              ?>
                                              </td>
                                      		</tr>
                                       <tr>
                                          <th><?php echo lang("hh_message")?> </th>
                                          <td><?php echo (isset($data["message"]) &&  $data["message"]!= "") ?$data["message"]:""?> </td>
                                      </tr>
                                      
                                          <?php
                                      }
                                      ?>
                                      
                                      
                                  </table>
                                  </div>
                              </div>
                              <div class="row">
                                  <div class="col-md-6">
                                        <h4><?php echo lang("hh_custom_fields_values")?></h4>
                                      <table class="table table-striped table-bordered table-hover">


                                          <?php
                                          if(isset($data["fields"]) && is_array($data["fields"]) && count($data["fields"])>0)
                                          {
                                            foreach ($data["fields"] as $field)
                                            {
                                             ?>
                                                <tr>
                                                    <td><b><?php echo lang("hh_group_name")?></b></td>
                                                    <td ><b><?php echo $field["group_name"]?></b></td>
                                                </tr>

                                                <tr>

                                                    <th><?php echo lang("hh_fieldlabel")?></th>
                                                    <th><?php echo lang("hh_fieldValue")?></th>

                                                </tr>
                                                 <?php
                                                    foreach ($field["field_values"] as $field_value)
                                                    {
                                                     ?>
                                                        <tr>

                                                            <td><?php echo $field_value["fieldlabel"]?></td>
                                                            <td><?php echo $field_value["fieldvalue"]?></td>

                                                        </tr>

                                                        <?php
                                                    }
                                                ?>


                                                <?php
                                            }
                                          }
                                          ?>
                                      </table>

                                  </div>
                                  <div class="col-md-6" style="overflow:auto">
                                      <h4><?php echo lang("hh_operator_contacts")?></h4>
                                      <table class="table table-striped table-bordered table-hover">
                                          <tr>
                                              <th><?php echo lang("firstName")?></th>
                                              <th><?php echo lang("lastName")?></th>
                                              <th><?php echo lang("emiratesId")?></th>
                                              <th><?php echo lang("emiratesId")?></th>

                                              <th><?php echo lang("workPhone")?></th>
                                              <th><?php echo lang("mobilePhone")?></th>
                                              <th><?php echo lang("fax")?></th>

                                          </tr>
                                          <?php
                                            if(isset($data["contacts"]) && is_array($data["contacts"]) && count($data["contacts"]) > 0 )
                                            {
                                                foreach ($data["contacts"] as $contact)
                                                {
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $contact["firstName"]?></td>
                                                        <td><?php echo $contact["lastName"]?></td>
                                                        <td><?php echo $contact["emiratesId"]?></td>
                                                        <td><?php echo $contact["email"]?></td>
                                                        <td><?php echo $contact["workPhone"]?></td>
                                                        <td><?php echo $contact["mobilePhone"]?></td>
                                                        <td><?php echo $contact["fax"]?></td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                          ?>
                                      </table>

                                  </div>


                              </div>

                          </div>
                          </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>
      <!-- /#page-wrapper -->

  </div>
  <script>
  $("document").ready(function(){
  
  	$(".resubmit-hh-inspection").bind("click", function(){
  		var id = $(this).data("id");
  		
  		if(id!= "")
  		{
  			resubmitHHOperatorINspection(id);
  		}
  	});
  });
  </script>


