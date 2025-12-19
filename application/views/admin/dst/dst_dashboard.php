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

    <?php  echo  (isset($left_navigation))?$left_navigation:"";?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header" style="color: #606466 !important;"><?php echo lang('label_heading')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->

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
                                        <div class="lead"><?php echo lang('label_task_com')?>(<?php echo (isset($completed_tasks))?$completed_tasks:0;?>)</div>
                                       <!-- <div>Groups</div>-->
                                    </div>
                                </div>
                            </div>
                            <a href="<?php echo base_url()?>admin/dst_task/results">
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
                                        <div class="lead"><?php echo (isset($site_lang) && $site_lang== "arabic")? "(".$started_tasks.")".lang('label_task_active'):lang('label_task_active')."(".$started_tasks.")"; ?></div>

                                    </div>
                                </div>
                            </div>
                            <a href="<?php echo base_url()?>admin/dst_task/listing/started">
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
                                        <div class="lead"><?php echo lang('label_task_pending')?>(<?php echo (isset($pending_tasks))?$pending_tasks:0;?>)</div>
                                    </div>
                                </div>
                            </div>
                            <a href="<?php echo base_url()?>admin/dst_task/listing/notstarted">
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
                                        <!--<i class="fa fa-tasks fa-3x"></i>-->
                                        <img src="<?php echo base_url()?>images/violation.png">
                                    </div>
                                    <div class="col-xs-9 text-right">
                                        <div class="lead"><?php echo (isset($site_lang) && $site_lang== "arabic")? "(".$violations.")".lang('label_unmet_dashboard'):lang('label_unmet_dashboard')."(".$violations.")"?></div>
                                    </div>
                                </div>
                            </div>
                            <a href="<?php echo base_url()?>admin/dst_task/results/violation">
                                <div class="panel-footer">
                                    <span class="pull-left"><?php echo lang('label_detail')?></span>
                                    <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                    <div class="clearfix"></div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>


    <!-- /#page-wrapper -->

</div>



