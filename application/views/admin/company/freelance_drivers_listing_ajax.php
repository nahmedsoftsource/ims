  <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('driver_fullname')?></th>
                                          <th><?php echo lang('driver_fullname_ar')?></th>
                                          <th><?php echo lang('driver_emirate_id')?></th>
                                          <th><?php echo lang('driver_passport_no')?></th>
                                          <th><?php echo lang('driver_driving_no')?></th>
                                          <th><?php echo lang('driver_tourism_code')?></th>
                                          <th><?php echo lang('driver_email')?></th>
                                          <th><?php echo lang('driver_contatc_no')?></th>
                                          <th><?php echo lang('driver_country_code')?></th>

                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $k=>$value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                         <td><?php echo $value['fullName']?></td>
                                          <td><?php echo $value['fullName_Arabic']?></td>
                                          <td><?php echo $value['emiratesID']?></td>
                                          <td><?php echo $value['passportNumber']?></td>
                                          <td><?php echo $value['drivingLicenseNo']?></td>
                                          <td><?php echo $value['tourismCode']?></td>
                                          <td><?php echo $value['email']?></td>
                                          <td><?php echo $value['contactNumber']?></td>
                                          <td><?php echo $value['countryCode']?></td>

                                         <td>
                                             <a href="<?php echo base_url()?>admin/task/ind_results/<?php echo $value["id"]?>"  class="btn btn-outline btn-info no-border" title="View Tasks"><i class="fa fa-list-alt"></i></a>
                                            
                                         </td>


                                       
                                           </tr>
                                      <?php
                                     }
                                    ?>
                                  </tbody>
                              </table>
                          </div>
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