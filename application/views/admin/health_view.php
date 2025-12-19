<div id="wrapper">

      <!-- Navigation -->
    <?php echo (isset($left_navigation))?$left_navigation:""; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_configuration')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                        <?php echo  lang("test_email_heading")?>

                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="row clearfix">
                              <div class="col-md-12 column">

                                  <div  class='alert hidden email-response'></div>

                                  <form role="form" id="submit_form" name="submit_form"  class="form-horizontal" method="post" action="#">

                                     <div class="form-group form_listing">


                                          <div class="form-group required">
                                              <label class="col-sm-4 control-label" for="form_type"><?php echo lang('email')?></label>
                                              <div class="col-sm-4">
                                                  <input  type="text"  autocomplete="off" class="form-control" name="emails" id="emails" value="<?php echo (isset($data["emails"]))?$data["emails"]:""; ?>">
                                              </div>
                                          </div>

                                          <div class="form-group required">
                                              <label class="col-sm-4 control-label" for="form_type"><?php echo lang('subject')?></label>
                                              <div class="col-sm-4">
                                                  <input  type="text"  autocomplete="off" class="form-control" name="subject" id="subject" value="<?php echo (isset($data["subject"]))?$data["subject"]:"Test Email"; ?>">
                                              </div>
                                          </div>


                                          <div class="form-group required">
                                              <label class="col-sm-4 control-label" for="form_type"><?php echo lang('message')?></label>
                                              <div class="col-sm-4">
                                                  <textarea name="message" id="message" class="form-control"><?php echo (isset($data["message"]))?$data["message"]:"Test message"; ?></textarea>
                                              </div>
                                          </div>


                                          <div class="form-group">
                                              <label class="col-sm-4 control-label" for="form_type"></label>
                                              <div class="col-sm-2">

                                                  <input type="submit" class="btn btn-primary "
                                                         name="" id="save" value="<?php echo lang('verify_email')?>">

                                              </div>
                                          </div>

                                      </div>
                                  </form>
                              </div>
                          </div>


                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading"><?php echo lang("test_connectivity")?></div>
                      <br clear="all">

                      <div class="row clearfix">
                          <div class="col-md-12 column">



                              <div class="col-lg-offset-2 col-md-4"><a href="#" class="btn btn-success btn-outline vms-connect-btn"><?php echo lang("test_vms_connectivity")?></a> </div>
                              <div class="col-lg-offset-2 col-md-4"><a href="#" class="btn btn-success btn-outline permit-connect-btn"><?php echo lang("test_accella_connectivity")?></a>
                             <br clear="all">
                              <?php

                              echo (isset($permit_connectivity["is_connected"]) && $permit_connectivity["is_connected"]=="yes")?"E-permit connected successfully":"Cannot connect to E-permit";
                              ?>
                              </div>

                               </div>

                      </div>
                      <br clear="all">
                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading"><?php echo lang("scheduler_log")?></div>

                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover" >
                                  <thead>
                                  <tr>
                                      <td colspan="3"><b><?php echo lang("establishment_updater")?></b></td>
                                  </tr>
                                  <tr>
                                      <th><?php echo lang("date")?></th>
                                      <th><?php echo lang("record_updated")?></th>
                                      <th><?php echo lang("record_inserted")?></th>

                                  </tr>
                                  </thead>
                                  <tbody>
                                <tr>
                                    <td><?php echo  (isset($est_updater_record["lastCreatedDateTime"]) && $est_updater_record["lastCreatedDateTime"]!="")?date("Y-m-d h:i A", strtotime($est_updater_record["lastCreatedDateTime"])):""?></td>
                                    <td><?php echo (isset($est_updater_record["recordInserted"]) && $est_updater_record["recordInserted"]!="")?$est_updater_record["recordInserted"]:""?></td>
                                    <td><?php echo (isset($est_updater_record["recordUpdated"]) && $est_updater_record["recordUpdated"]!="")?$est_updater_record["recordUpdated"]:""?></td>

                                </tr>
                                  </tbody>
                              </table>
                          </div>

                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover" >
                                  <thead>
                                  <tr>
                                      <td colspan="2"><b><?php echo lang("safari_scheduler")?></b></td>
                                  </tr>
                                  </thead>
                                  <tbody>
                                <tr>
                                    <th><?php echo lang("date")?></th>
                                    <td><?php echo (isset($last_permit["EntryDatetime"]) && $last_permit["EntryDatetime"]!="")? date("Y-m-d h:i A", strtotime($last_permit["EntryDatetime"])):""?></td>


                                </tr>
                                  </tbody>
                              </table>
                          </div>


                          <!-- /.panel-body -->
                      </div>

                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading"><?php echo lang("failed_task_record")?></div>

                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover" >
                                  <thead>

                                  <tr>
                                      <th><?php echo lang("date")?></th>
                                      <th><?php echo lang("reference_no")?></th>
                                      <th><?php echo lang("error_code")?></th>
                                      <th><?php echo lang("error_description")?></th>

                                  </tr>
                                  </thead>
                                  <tbody>

                                  <?php
                                  if(isset($failed_tasks) && is_array($failed_tasks) && count($failed_tasks) > 0)
                                  {
                                      foreach ($failed_tasks as $value){
                                          if( trim($value["error_code"])!=""){
                                              ?> <tr>
                                              <td><?php echo date("Y-m-d h:i A", strtotime($value["completed_date"]))?></td>
                                              <td><?php echo $value["id"]?></td>
                                              <td><?php echo $value["error_code"]?></td>
                                              <td><?php echo $value["error_description"]?></td>

                                              </tr><?php
                                          }
                                          ?>
                                          <?php
                                      }
                                  }

                                  ?>

                                  </tbody>
                              </table>
                          </div>


                          <!-- /.panel-body -->
                      </div>

                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      <!-- /#page-wrapper -->

  </div>

    <div class="modal fade" id="ConnectivityModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">VMS Connectivity</h4>
                </div>
                <div class="modal-body connectivity-panel" >

                </div>
                <div class="modal-footer" >
                    <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->

    <script type="text/javascript">
        $(document).ready(function() {
            // Generate a simple captcha

            $(".vms-connect-btn").bind("click", function () {
               checkVMSConnectivity();
            });
            $(".permit-connect-btn").bind("click", function () {
               checkEpermitConnectivity();
            });
            $('#submit_form').formValidation({
                message: 'This value is not valid',
                icon: {
                    valid: 'glyphicon glyphicon-ok',
                    invalid: 'glyphicon glyphicon-remove',
                    validating: 'glyphicon glyphicon-refresh'
                },
                fields: {


                    emails: {
                        validators: {
                            notEmpty: {
                                message: 'Email is required'
                            },
                            regexp: {
                                regexp: '^[^@\\s]+@([^@\\s]+\\.)+[^@\\s]+$',
                                message: 'Please enter a valid email address'
                            }
                        }
                    }




                }
            }).on('success.form.fv', function (e) {
                e.preventDefault();

                verifyEmail();
            });
        });
    </script>


