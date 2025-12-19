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
                  <h1 class="page-header"><?php echo lang('hh_unit_details')?></h1>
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
                                         <th><?php echo lang("classification_unit_record")?> </th>
                                        <th><?php echo (isset($data["record"]))?$data["record"]:""?> </th>
                                    </tr>
                                      <tr>
                                           <th><?php echo lang("request_date_time")?> </th>
                                          <th><?php echo (isset($data["request_datetime"]))?date('Y-m-d h:i a', strtotime($data['request_datetime'])):""?> </th>
                                      </tr>
                                      
                                      <tr>
                                          <th><?php echo lang("unit_status")?> </th>
                                          <th><?php echo (isset($data["status"]))?$data["status"]:""?> </th>
                                      </tr>
                                       
                                       <tr>
                                          <th ><?php echo lang("inspector_note")?> </th>
                                          <th class="wordbreak-class"><?php echo (isset($data["inspector_note"]))?$data["inspector_note"]:""?> </th>
                                      </tr>
                                      <tr>
                                          <th><?php echo lang("attached_media")?> </th>
                                          <th>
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
                                           </th>
                                      </tr>
                                      
                                      <?php 
                                      if(isset($data["code"]) && $data["code"]!= "")
                                      {
                                          ?>
                                           <tr>
                                              <th><?php echo lang("epermit_status")?> </th>
                                              <th><?php echo (isset($data["code"]) && data["code"]!= "")?$data["code"]:""?> </th>
                                      		</tr>
                                       <tr>
                                          <th><?php echo lang("epermit_message")?> </th>
                                          <th><?php echo (isset($data["message"]) &&  $data["message"]!= "") ?$data["message"]:""?> </th>
                                      </tr>
                                      
                                          <?php
                                      }
                                      ?>
                                      
                                      
                                  </table>
                                  </div>
                              </div>
                              <div class="row">
                                  <div class="col-md-6">
                                        <h4><?php echo lang("hh_unit")?></h4>
                                      <table class="table table-striped table-bordered table-hover">
                                          <tr>
                                              <td><?php echo lang("hh_unit_id")?></td>
                                              <td ><?php echo $data["unit"]["record"]?></td>
                                          </tr>
                                          <tr>
                                              <td colspan="2"><b><?php echo lang("hh_fields")?></b></td>

                                          </tr>
                                          <?php
                                          if(isset($data["unit"]["fields"]) && is_array($data["unit"]["fields"]) && count($data["unit"]["fields"])>0)
                                          {
                                            foreach ($data["unit"]["fields"] as $field)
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
                                  <div class="col-md-6">
                                      <h4><?php echo lang("hh_operator")?></h4>
                                      <table class="table table-striped table-bordered table-hover">
                                          <tr>
                                              <td><?php echo lang("hh_operator_id")?></td>
                                              <td ><?php echo $data["operator"]["record"]?></td>
                                          </tr>
                                          <tr>
                                              <td colspan="2"><b><?php echo lang("hh_operator_fields")?></b></td>

                                          </tr>
                                          <?php
                                          if(isset($data["operator"]["fields"]) && is_array($data["operator"]["fields"]) && count($data["operator"]["fields"])>0)
                                          {
                                              foreach ($data["operator"]["fields"] as $field)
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


