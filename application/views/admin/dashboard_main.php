<style>
    .lead{
        color: #fff !important;
        font-size: 18px !important;
    }
    .page-header, .panel-heading{
        color: #fff !important;
    }

        .tooltip.top{
           margin-top: -23px !important;
        }


</style>
<div id="wrapper">

    <?php  echo  isset($left_navigation)?$left_navigation:"";?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header" style="color: #606466 !important;"><?php echo lang('label_heading')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
    <?php if(is_granted()){

        ?>
        <div class="row">

            <div class="col-lg-4 col-md-6">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-xs-3">
                                <i class="fa fa-tasks fa-3x"></i>
                            </div>
                            <div class="col-xs-9 text-right">
                                <div class="lead"><?php echo  ((isset($site_lang)) && $site_lang== "arabic")?"(".$groups.")".lang('label_groups'): lang('label_groups')."(".$groups.")"; ?></div>
                               <!-- <div>Groups</div>-->
                            </div>
                        </div>
                    </div>
                    <a href="<?php echo base_url()?>admin/inspector/group">
                        <div class="panel-footer">
                            <span class="pull-left"><?php echo lang('label_detail')?></span>
                            <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                            <div class="clearfix"></div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="panel panel-green">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-xs-3">
                                <i class="fa fa-tasks fa-3x"></i>
                            </div>
                            <div class="col-xs-9 text-right">
                                <div class="lead"><?php echo ($site_lang== "arabic")? "(".$inspector_count.")".lang('label_inspectors'):lang('label_inspectors')."(".$inspector_count.")" ; ?></div>

                            </div>
                        </div>
                    </div>
                    <a href="<?php echo base_url()?>admin/inspector">
                        <div class="panel-footer">
                            <span class="pull-left"><?php echo lang('label_detail')?></span>
                            <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                            <div class="clearfix"></div>
                        </div>
                    </a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="panel panel-red">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-xs-3">
                                <i class="fa fa-tasks fa-3x"></i>
                            </div>
                            <div class="col-xs-9 text-right">
                                <div class="lead"><?php echo ($site_lang== "arabic")? "(".$violations.")".lang('label_violation'): lang('label_violation')."(".$violations.")"?></div>
                            </div>
                        </div>
                    </div>
                    <a href="<?php echo base_url()?>admin/violation">
                        <div class="panel-footer">
                            <span class="pull-left"><?php echo lang('label_detail')?></span>
                            <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                            <div class="clearfix"></div>
                        </div>
                    </a>
                </div>
            </div>



        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-xs-3">
                                <i class="fa fa-tasks fa-3x"></i>
                            </div>
                            <div class="col-xs-9 text-right">
                                <div class="lead"><?php echo ($site_lang== "arabic")? "(".$tasks.")".lang('label_task'):lang('label_task')."(".$tasks.")" ;?></div>
                            </div>
                        </div>
                    </div>
                    <a href="<?php echo base_url()?>admin/task/listing">
                        <div class="panel-footer">
                            <span class="pull-left"><?php echo lang('label_detail')?></span>
                            <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                            <div class="clearfix"></div>
                        </div>
                    </a>
                </div>
            </div>



            <div class="col-lg-4 col-md-6">
                <div class="panel panel-yellow">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-xs-3">
                                <i class="fa fa-tasks fa-3x"></i>
                            </div>
                            <div class="col-xs-9 text-right">
                                <div class="lead"><?php echo ($site_lang== "arabic")? "(".$questionnaire_list.")".lang('label_ins_list'):lang('label_ins_list')."(".$questionnaire_list.")" ?></div>
                            </div>
                        </div>
                    </div>
                    <a href="<?php echo base_url()?>admin/question/question_list">
                        <div class="panel-footer">
                            <span class="pull-left"><?php echo lang('label_detail')?></span>
                            <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                            <div class="clearfix"></div>
                        </div>
                    </a>
                </div>
            </div>


            <div class="col-lg-4 col-md-6">
                <div class="panel panel-red">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-xs-3">
                                <!-- <i class="fa fa-tasks fa-3x"></i>-->
                                <img src="<?php echo base_url()?>images/Active-task.png">
                            </div>
                            <div class="col-xs-9 text-right">
                                <div class="lead"><?php echo ($site_lang== "arabic")? "(".$incidents.")".lang('label_urgent_incident'):lang('label_urgent_incident')."(".$incidents.")"; ?></div>

                            </div>
                        </div>
                    </div>
                    <a href="<?php echo base_url()?>admin/incident_report/incidentRecord/3">
                        <div class="panel-footer">
                            <span class="pull-left"><?php echo lang('label_detail')?></span>
                            <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                            <div class="clearfix"></div>
                        </div>
                    </a>
                </div>
            </div>

        </div>
        <div class="row">

            <div class="col-lg-4 col-md-6">
                <div class="panel panel-red">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-xs-3">
                                 <i class="fa fa-tasks fa-3x"></i>
                               <!-- <img src="<?php /*echo base_url()*/?>images/Active-task.png">-->
                            </div>
                            <div class="col-xs-9 text-right">
                                <div class="lead"><?php echo ($site_lang== "arabic")? "(".$expiredLicenses.")".lang('label_expired_dashboard'):lang('label_expired_dashboard')."(".$expiredLicenses.")"; ?></div>

                            </div>
                        </div>
                    </div>
                    <a href="<?php echo base_url()?>admin/company/expiredLicenses">
                        <div class="panel-footer">
                            <span class="pull-left"><?php echo lang('label_detail')?></span>
                            <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                            <div class="clearfix"></div>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    <?php }else{
        ?>

        <div class="row">

                    <div class="col-lg-4 col-md-6">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-xs-3">
                                       <!-- <i class="fa fa-tasks fa-3x"></i>-->
                                        <img src="<?php echo base_url()?>images/Completed-task.png">
                                    </div>
                                    <div class="col-xs-9 text-right">
                                        <div class="lead"><?php echo lang('label_task_com')?>(<?php echo $completed;?>)</div>
                                       <!-- <div>Groups</div>-->
                                    </div>
                                </div>
                            </div>
                            <a href="<?php echo base_url()?>admin/task/results">
                                <div class="panel-footer">
                                    <span class="pull-left"><?php echo lang('label_detail')?></span>
                                    <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="panel panel-green">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-xs-3">
                                       <!-- <i class="fa fa-tasks fa-3x"></i>-->
                                        <img src="<?php echo base_url()?>images/Active-task.png">
                                    </div>
                                    <div class="col-xs-9 text-right">
                                        <div class="lead"><?php echo ($site_lang== "arabic")? "(".$inspecting.")".lang('label_task_active'):lang('label_task_active')."(".$inspecting.")"; ?></div>

                                    </div>
                                </div>
                            </div>
                            <a href="<?php echo base_url()?>admin/task/listing/started">
                                <div class="panel-footer">
                                    <span class="pull-left"><?php echo lang('label_detail')?></span>
                                    <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="panel panel-yellow">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-xs-3">
                                      <!--  <i class="fa fa-tasks fa-3x"></i>-->
                                        <img src="<?php echo base_url()?>images/pending-task.png">
                                    </div>
                                    <div class="col-xs-9 text-right">
                                        <div class="lead"><?php echo lang('label_task_pending')?>(<?php echo $pending;?>)</div>
                                    </div>
                                </div>
                            </div>
                            <a href="<?php echo base_url()?>admin/task/listing/notstarted">
                                <div class="panel-footer">
                                    <span class="pull-left"><?php echo lang('label_detail')?></span>
                                    <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>
                    <!--<div class="col-lg-3 col-md-6">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-xs-3">
                                        <i class="fa fa-tasks fa-3x"></i>
                                    </div>
                                    <div class="col-xs-9 text-right">
                                        <div class="lead">Map</div>
                                    </div>
                                </div>
                            </div>
                            <a href="<?php /*echo base_url()*/?>admin/map">
                                <div class="panel-footer">
                                    <span class="pull-left"><?php echo lang('label_detail')?></span>
                                    <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>-->
                </div>
        <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="panel panel-primary">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-xs-3">
                                        <!--<i class="fa fa-tasks fa-3x"></i>-->
                                        <img src="<?php echo base_url()?>images/Inspector-rating.png">
                                    </div>
                                    <div class="col-xs-9 text-right">
                                        <div class="lead"><?php echo ($site_lang== "arabic")? "(".$inspector_count.")".lang('label_inspectors'):lang('label_inspectors')."(".$inspector_count.")" ?></div>
                                       <!-- <div>Groups</div>-->
                                    </div>
                                </div>
                            </div>
                            <a href="<?php echo base_url()?>admin/inspector">
                                <div class="panel-footer">
                                    <span class="pull-left"><?php echo lang('label_detail')?></span>
                                    <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>


                    <div class="col-lg-4 col-md-6">
                        <div class="panel panel-red">
                            <div class="panel-heading">
                                <div class="row">
                                    <div class="col-xs-3">
                                        <!--<i class="fa fa-tasks fa-3x"></i>-->
                                        <img src="<?php echo base_url()?>images/violation.png">
                                    </div>
                                    <div class="col-xs-9 text-right">
                                        <div class="lead"><?php echo ($site_lang== "arabic")? "(".$violations.")".lang('label_violation'):lang('label_violation')."(".$violations.")"?></div>
                                    </div>
                                </div>
                            </div>
                            <a href="<?php echo base_url()?>admin/violation">
                                <div class="panel-footer">
                                    <span class="pull-left"><?php echo lang('label_detail')?></span>
                                    <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
        <div class="row">


       <!-- <div class="row" style="margin-bottom: 20px" >
                  <div id="map" style="width:100%; height: 500px"></div>
              </div>-->

            <?php
            if($role == "manager"){
            ?>
                <div class="row">
                    <div class="col-lg-12">
                       <label class="uk-form-label"><input type="checkbox" name="company" id="company" value="company" checked class="checkbox-inline map_checkbox" ><?php echo lang('label_companies')?></label>
                       <label class="uk-form-label"><input type="checkbox" name="inspector" id="inspector" value="inspector" checked class="checkbox-inline map_checkbox"><?php echo lang('label_inspectors')?></label>

                    </div>
                    <!-- /.col-lg-12 -->
                </div>

               <div class="row map_container" style="margin-bottom: 20px">
                   <div id="map" style="width:100%; height: 500px"></div>
               </div>
                <?php } ?>



    <?php
    } ?>

    </div>

    <!-- /#page-wrapper -->

</div>



    <input type="hidden" id="display-controlls" value="no">
<!-- /#wrapper -->
    <?php
    if($role == "manager"){
    ?>
<script src="<?php echo base_url()?>bower_components/js/map.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA5bg7RUiW07kBDupU5ItYyqCAtI5PPvLM&signed_in=true&libraries=drawing&callback=initMap"
        async defer></script>


<script>
    $(document).ready(function(){





        // initMap();
        $('.map_checkbox').bind('click', function(){

            if ($('#inspector').is(":checked") && $('#company').is(":checked")) {
                type = 'both';
                getInspectorMapData();
            } else if ($('#inspector').is(":checked") && $('#company').is(":checked")==false) {
                type = 'inspector';
                removePinsFromMap('company');
                getInspectorMapData();
            }
            else if ($('#inspector').is(":checked")==false && $('#company').is(":checked")) {
                type = 'company';
                removePinsFromMap('inspector');
                getInspectorMapData();
            }
            else {
                type = 'none'
                removePinsFromMap('both');
            }



        })
    })


</script>
    <?php } ?>


    <input type="hidden" id="LblName" value="<?php echo lang("label_company_name")?>">
    <input type="hidden" id="LblLicense" value="<?php echo lang("establishment_license")?>">

    <div class="modal " id="expiredLicenseModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title"><?php echo lang("label_expired_dashboard")?></h4>
                </div>
                <div class="modal-body expired-license-container" style="max-height: 300px; overflow: auto">

                </div>
                <div class="modal-footer" >

                    <a href="#" target="_blank" class="donnot-show-alert btn btn-danger pull-left "><?php echo lang("dont_show")?></a>
                    <a href="<?php echo base_url()?>admin/company/expiredLicenses?ts=today" class=" btn btn-success pull-left "><?php echo lang("go_to_details")?></a>


                    <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>



    <?php
    if(is_granted() && ((get_cookie("LicenseAlert")!= false && get_cookie("LicenseAlert") == "show") || (isset($first_time) && $first_time=="yes")) )
    {
      ?>
        <script>

            $(document).ready(function () {

                getExpiredLicensesList();

            });
        </script>
        <?php
    }
    ?>
