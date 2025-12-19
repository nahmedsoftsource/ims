
<!-- Navigation -->
<nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
    <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <span class="navbar-brand" href="#" style="top: -20px; height: 57px; position: absolute;"><img src="<?php echo base_url()?>images/dubai-gov@3x.png" style="width: 140px"> --></span>
    </div>

    <ul class="nav navbar-top-links navbar-right">

        <?php
       if(is_granted("cst") && isset($complaint_notifications) && is_array($complaint_notifications) && count($complaint_notifications) > 0)
        {
            $notiCount = count($complaint_notifications);
            ?>
            <li class="nav-item dropdown no-arrow mx-1">
                <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-bell fa-fw"></i>

                    <span class="badge badge-danger badge-counter" style="background-color: red;"><?php echo $notiCount?></span>
                </a>

                <ul class="dropdown-menu dropdown-user">
                    <?php
                 foreach($complaint_notifications as $complaint_notification){
                        ?>
                        <li>
                            <a href="<?php echo base_url()?>admin/complaint/" ><?php echo  ($site_lang=="english")?$complaint_notification["message"]:$complaint_notification["message_arb"] ?> </a>
                        </li>
                        <li class="divider"></li>
                        <?php
                   }
                    ?>


                </ul>
            </li>

            <?php

        }
        ?>



        <!-- /.dropdown -->
                   <li class="dropdown">
                       <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                           <i class="fa fa-user fa-fw"></i>  <i class="fa fa-caret-down"></i>
                       </a>
                       <ul class="dropdown-menu dropdown-user">
                           <li><a href="<?php echo base_url()?>admin/dashboard/setting"><i class="fa fa-gear fa-fw"></i> <?php echo lang('nav_setting');?></a>
                           </li>
                           <li><a href="#" class="switch-lang-btn" data-lang="<?php echo ($site_lang=="english")?"arabic":"english"; ?>"><i class="fa fa-language"></i>
                                   <?php
                                   if($site_lang=="english"){
                                       echo "العربية";
                                   }else{
                                       echo "English";
                                   }
                                   ?></a>
                           </li>
                           <li class="divider"></li>
                           <li><a href="<?php echo base_url()?>admin/dashboard/logout"><i class="fa fa-sign-out fa-fw"></i> <?php echo lang('nav_logout');?></a>
                           </li>
                       </ul>
                       <!-- /.dropdown-user -->
                   </li>
                   <!-- /.dropdown -->


               </ul>

    <!-- /.navbar-header -->

<?php
if(is_granted())
{
?>
    <div class="navbar-default sidebar" role="navigation">
        <div class="sidebar-nav navbar-collapse">
            <ul class="nav" id="side-menu">
                <li class="sidebar-search">
                    <div class="input-group custom-search-form">

                    </div>
                    <!-- /input-group -->
                </li>
                <li>
                    <a href="<?php echo base_url()?>admin/dashboard"><i class="fa fa-dashboard fa-fw"></i> <?php echo lang('nav_dashboard');?></a>
                </li>
                <li>
                    <a href="<?php echo base_url()?>admin/map"><i class="fa  fa-map-marker fa-fw"></i> <?php echo lang('nav_map');?></a>
                </li>

                <li>
                    <a href="#"><i class="fa fa-male fa-fw"></i> <?php echo lang('nav_inspectors');?><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/inspector"><?php echo lang('nav_inspector_listing');?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/inspector/group"><?php echo lang('nav_ins_group');?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/inspector/assigned_group"><?php echo lang('nav_ins_assigned_group');?></a>
                        </li>

                    </ul>
                    <!-- /.nav-second-level -->
                </li>

                <li>
                    <a href="<?php  echo base_url()?>admin/question/question_list"><i class="fa fa-retweet fa-fw"></i> <?php echo lang('nav_ins_list')?></a>

                </li>


               <!-- <li>
                    <a href="<?php /*echo base_url()*/?>admin/company"><i class="fa  fa-th-large fa-fw"></i> <?php /*echo lang('nav_companies')*/?></a>
                </li>-->

               <!-- <li>
                    <a href="#"><i class="fa fa-signal fa-fw"></i> <?php /*echo lang('nav_rating')*/?><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php /* echo base_url()*/?>admin/ranking/company"><?php /*echo lang('nav_rating_companies')*/?></a>
                        </li>
                        <li>
                            <a href="<?php /* echo base_url()*/?>admin/ranking/inspector"><?php /*echo lang('nav_ins_rating')*/?></a>
                        </li>
                    </ul>

                </li>-->

               <!-- <li>
                    <a href="<?php /*echo base_url()*/?>admin/task"><i class="fa  fa-tasks fa-fw"></i> Task</a>
                </li>
                <li>
                    <a href="<?php /*echo base_url()*/?>admin/task/results"><i class="fa  fa-print fa-fw"></i> Results</a>
                </li>-->

                <li>
                   <a href="#"><i class="fa fa-tasks fa-fw"></i> <?php echo lang('nav_task')?><span class="fa arrow"></span></a>
                   <ul class="nav nav-second-level">

                       <li>
                           <a href="<?php echo base_url() ?>admin/task/listing"><?php echo lang('nav_task_listing')?></a>
                       </li>
                       <li>
                           <a href="<?php echo base_url() ?>admin/task/unlicensed"><?php echo lang('nav_unlicensed')?></a>
                       </li>
                       <li>
                           <a href="<?php echo base_url() ?>admin/task/results"><?php echo lang('nav_task_result')?></a>
                       </li>
                   </ul>
                   <!-- /.nav-second-level -->
               </li>

                <li>
                    <a href="#"><i class="fa fa-suitcase fa-fw"></i> <?php echo lang('nav_holidayhomes')?><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">

                        <li>
                            <a href="<?php echo base_url() ?>admin/hhclassification/index"><?php echo lang('nav_classification_unit')?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/hhclassification/operator_registration"><?php echo lang('nav_operator_registration')?></a>
                        </li>

                    </ul>
                    <!-- /.nav-second-level -->
                </li>
                <li>
                    <a href="<?php echo base_url()?>admin/subvenu_verification"><i class="fa fa-sitemap fa-fw"></i> <?php echo lang('label_subvenu_verification')?></a>
                </li>

                <li>
                    <a href="#"><i class="fa  fa-credit-card fa-fw"></i> <?php echo lang('nav_company')?><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php  echo base_url()?>admin/company/companyListing"><?php echo lang('nav_company_sub')?></a>
                        </li>
                         <li>
                            <a href="<?php  echo base_url()?>admin/company/unlicensedCompanyListing"><?php echo lang('nav_unlicensed_company')?></a>
                        </li>
                         <li>
                            <a href="<?php  echo base_url()?>admin/company/freezoneCompanyListing"><?php echo lang('nav_freezone_company')?></a>
                        </li>
                        <li>
                            <a href="<?php  echo base_url()?>admin/company/freelance_drivers"><?php echo lang('nav_freelance_drivers')?></a>
                        </li>
                        
                        
                        <li>
                            <a href="<?php  echo base_url()?>admin/company/expiredLicenses"><?php echo lang('nav_expired_licenses')?></a>
                        </li>
                        <li>
                            <a href="<?php  echo base_url()?>admin/company/establishmentCategory"><?php echo lang('nav_est_cat')?></a>
                        </li>
						 <li>
                            <a href="<?php  echo base_url()?>admin/company/area"><?php echo lang('nav_areas')?></a>
                        </li>
                         <li>
                            <a href="<?php  echo base_url()?>admin/company/freezone_zones"><?php echo lang('nav_freezone_zone')?></a>
                        </li>
                        
                    </ul>

                </li>
                <li>
                    <a href="<?php echo base_url()?>admin/zones"><i class="fa fa-globe fa-fw"></i> <?php echo lang('nav_zones')?></a>
                </li>

                <li>
                 <a href="#"><i class="fa fa-list-alt fa-fw"></i> <?php echo lang('label_pool_tasks')?><span class="fa arrow"></span></a>
                 <ul class="nav nav-second-level">
					 <li>
					  <a href="<?php  echo base_url()?>admin/tasks_pool_setting"> <?php echo lang('nav_task_pool')?></a>
                     </li>
                      <li>
					 	 <a href="<?php  echo base_url()?>admin/tasks_pool_setting/general_report"><?php echo lang('label_pool_general_report')?></a>
                     </li>
                      <li>
					 	 <a href="<?php  echo base_url()?>admin/tasks_pool_setting/summary_report"><?php echo lang('label_pool_summay_report')?></a>
                     </li>
                     
                  </ul>
                   

                </li>

                <li>
                    <a href="#"><i class="fa fa-list-alt fa-fw"></i> <?php echo lang('nav_incident_report')?><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php  echo base_url()?>admin/incident_report"><?php echo lang("nav_incident_listing")?></a>
                        </li>
                        <li>
                            <a href="<?php  echo base_url()?>admin/incident_report/setting"><?php echo lang("nav_incident_setting")?></a>
                        </li>
                        <li>
                            <a href="<?php  echo base_url()?>admin/external_organization"><?php echo lang("nav_external_org")?></a>
                        </li>

                        <!--<li>
                            <a href="<?php /*echo base_url() */?>admin/reports/violation"><?php /*echo lang('nav_report_violation')*/?></a>
                        </li>-->
                    </ul>

                </li>

                <!--<li>
                    <a href="<?php /* echo base_url()*/?>admin/incident_report"><i class="fa fa-list-alt fa-fw"></i> <?php /*echo lang('nav_incident_report')*/?></a>

                </li>-->
                <!--<li>
                    <a href="<?php /* echo base_url()*/?>admin/external_organization/"><i class="fa fa-external-link-square"></i> <?php /*echo lang('nav_external_org')*/?></a>

                </li>-->


                <li>
                    <a href="<?php echo base_url()?>admin/violation/manage_violation"><i class="fa  fa-list-alt fa-fw"></i> <?php echo lang('nav_vio_management')?></a>
                </li>

                <li>
                    <a href="<?php echo base_url()?>admin/violation"><i class="fa  fa-history fa-fw"></i> <?php echo lang('nav_vio_history')?></a>
                </li>
				
                <li>
                    <a href="#"><i class="fa fa-comments"></i> <?php echo lang('nav_ind_complaint')?><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/ind_complaint/listing"><?php echo lang('nav_complaint_listing')?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/ind_complaint/complaint_type"><?php echo lang('nav_complaint_type')?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/ind_complaint/section"><?php echo lang('label_section')?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/ind_complaint/sla_setting"><?php echo lang('nav_sla_setting')?></a>
                        </li>

                    </ul>

                </li> 



                <li>
                    <a href="#"><i class="fa fa-print fa-fw"></i> <?php echo lang('nav_report')?><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/reports/inspector"><?php echo lang('nav_report_inspector')?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/reports/company"><?php echo lang('nav_report_companies')?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/reports/summary_report"><?php echo lang('nav_summary_report')?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/reports/inspector_time_off"><?php echo lang('nav_ins_time_off')?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/reports/unvisited_est"><?php echo lang('nav_unvisited_est')?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/reports/dst_summary_report"><?php echo lang('nav_dst_summary_report')?></a>
                        </li>

                        <li>
                            <a href="<?php echo base_url() ?>admin/attendance"><?php echo lang('nav_activity_report')?></a>
                        </li>




                    </ul>

                </li>
              <!--  <li>
                    <a href="<?php /*echo base_url()*/?>admin/configuration"><i class="fa  fa-cog fa-fw"></i> <?php /*echo lang('nav_configuration')*/?></a>
                </li>-->

                <li>
                    <a href="#"><i class="fa  fa-cog fa-fw"></i> <?php echo lang('nav_configuration')?><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">

                        <li>
                            <a href="<?php echo base_url()?>admin/configuration"><?php echo lang('nav_configuration')?></a>
                            <a href="<?php echo base_url()?>admin/configuration/email_configuration"><?php echo lang('nav_email_configuration')?></a>
                            <a href="<?php echo base_url()?>admin/configuration/permission_configuration"><?php echo lang('label_permissions')?></a>
                        </li>

                    </ul>

                </li>

                <li>
                    <a href="<?php echo base_url()?>admin/chat"><i class="fa fa-comments-o fa-fw"></i> <?php echo lang('nav_chat')?></a>
                </li>
                <!--<li>
                    <a href="<?php /*echo base_url()*/?>admin/request_to_attend/"><i class="fa fa-envelope"></i> <?php /*echo lang('nav_request')*/?></a>
                </li>-->
                <li>
                    <a href="#"><i class="fa fa-envelope"></i> <?php echo lang('nav_request')?><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/request_to_attend"><?php echo lang('nav_request')?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/request_to_attend/departments"><?php echo lang('nav_departments')?></a>
                        </li>

                    </ul>

                </li>





            </ul>
        </div>
        <!-- /.sidebar-collapse -->
    </div>
    <?php
}
else  if(is_granted("hos"))
{
    ?>
    <div class="navbar-default sidebar" role="navigation">
            <div class="sidebar-nav navbar-collapse">
                <ul class="nav" id="side-menu">

                                 <li class="sidebar-search">
                                    <div class="input-group custom-search-form">
                                        <!--<input type="text" class="form-control" placeholder="Search...">
                                        <span class="input-group-btn">
                                        <button class="btn btn-default" type="button">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>-->
                                    </div>

                                </li>
                                 <li>
                                     <a href="<?php echo base_url()?>admin/dashboard"><i class="fa fa-dashboard fa-fw"></i> <?php echo lang('nav_dashboard')?></a>
                                 </li>
                                 <li>
                                     <a href="<?php echo base_url()?>admin/map"><i class="fa  fa-map-marker fa-fw"></i> <?php echo lang('nav_map')?></a>
                                 </li>
                                 <li>
                                     <a href="<?php echo base_url()?>admin/violation/"><i class="fa fa-list-alt fa-fw"></i> <?php echo lang('nav_vio_warning')?></a>
                                 </li>

                                <!-- <li>
                                     <a href="<?php /*echo base_url()*/?>admin/warning"><i class="fa  fa-warning fa-fw"></i> Warnings</a>
                                 </li>-->

                                <li>
                                    <a href="#"><i class="fa fa-tasks fa-fw"></i> <?php echo lang('nav_task')?><span class="fa arrow"></span></a>
                                    <ul class="nav nav-second-level">
                                        <li>
                                            <a href="<?php echo base_url() ?>admin/task/listing"><?php echo lang('nav_task_listing')?></a>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url() ?>admin/task/unlicensed"><?php echo lang('nav_unlicensed')?></a>
                                        </li>
                                        <li>
                                            <a href="<?php echo base_url() ?>admin/task/results"><?php echo lang('nav_task_result')?></a>
                                        </li>
                                    </ul>
                                    <!-- /.nav-second-level -->
                                </li>
                                
                                <?php 
                                if(has_permisisons("hh_classification") || has_permisisons("hh_operator"))
                                {
                                    ?>
                                    <li>
                                    <a href="#"><i class="fa fa-suitcase fa-fw"></i> <?php echo lang('nav_holidayhomes')?><span class="fa arrow"></span></a>
                                    <ul class="nav nav-second-level">
                						<?php 
                						if(has_permisisons("hh_classification"))
                						{
                						  ?>
                						   <li>
                                            <a href="<?php echo base_url() ?>admin/hhclassification/index"><?php echo lang('nav_classification_unit')?></a>
                                        </li>
                                        <?php 
                						  
                						}
                						if(has_permisisons("hh_operator"))
                						{
                						?>
                						 <li>
                                            <a href="<?php echo base_url() ?>admin/hhclassification/operator_registration"><?php echo lang('nav_operator_registration')?></a>
                                        </li>
                                        <?php 
                						}
                						?>		
                                       
                                       
                
                                    </ul>
                                    
                                </li>
                                
                                    <?php 
                                }
                                ?>
                                  <?php 
                                  if(has_permisisons("subvenue_verification"))
                                  {
                                    ?>
                                      <li>
                                        <a href="<?php echo base_url()?>admin/subvenu_verification"><i class="fa fa-sitemap fa-fw"></i> <?php echo lang('label_subvenu_verification')?></a>
                                    </li>
                                <?php 
                                  }
                                  ?>
                              
                                 

                             

                                 <li>
                                     <a href="<?php echo base_url()?>admin/inspector"><i class="fa  fa-xing fa-fw"></i> <?php echo lang('nav_inspectors')?></a>
                                 </li>

                                 
                                 <li>
                                   <a href="#"><i class="fa fa-print fa-fw"> </i><?php echo lang('nav_report')?><span class="fa arrow"></span></a>
                                   <ul class="nav nav-second-level">
                                       <li>
                                           <a href="<?php echo base_url() ?>admin/reports/inspector"><?php echo lang('nav_report_inspector')?></a>
                                       </li>
                                       <li>
                                           <a href="<?php echo base_url() ?>admin/reports/company"><?php echo lang('nav_report_companies')?></a>
                                       </li>
                                       <li>
                                           <a href="<?php echo base_url() ?>admin/reports/summary_report"><?php echo lang('nav_summary_report')?></a>
                                       </li>
                                       <li>
                                           <a href="<?php echo base_url() ?>admin/reports/inspector_time_off"><?php echo lang('nav_ins_time_off')?></a>
                                       </li>
                                       <li>
                                           <a href="<?php echo base_url() ?>admin/reports/unvisited_est"><?php echo lang('nav_unvisited_est')?></a>
                                       </li>
                                       <li>
                                           <a href="<?php echo base_url() ?>admin/attendance"><?php echo lang('nav_activity_report')?></a>
                                       </li>


                                   </ul>

                               </li>


                
                                <li>
                                    <a href="<?php echo base_url()?>admin/chat"><i class="fa fa-comments-o fa-fw"></i> <?php echo lang('nav_chat')?></a>
                                </li>

                    <li>
                        <a href="#"><i class="fa fa-envelope"></i> <?php echo lang('nav_request')?><span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="<?php echo base_url() ?>admin/request_to_attend"><?php echo lang('nav_request')?></a>
                            </li>
                            <li>
                                <a href="<?php echo base_url() ?>admin/request_to_attend/departments"><?php echo lang('nav_departments')?></a>
                            </li>

                        </ul>

                    </li>

                    <li>
                        <a href="#"><i class="fa fa-comments"></i> <?php echo lang('nav_ind_complaint')?><span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="<?php echo base_url() ?>admin/ind_complaint/listing"><?php echo lang('nav_complaint_listing')?></a>
                            </li>
                            <li>
                                <a href="<?php echo base_url() ?>admin/ind_complaint/complaint_type"><?php echo lang('nav_complaint_type')?></a>
                            </li>
                            <li>
                                <a href="<?php echo base_url() ?>admin/ind_complaint/section"><?php echo lang('label_section')?></a>
                            </li>
                            <li>
                                <a href="<?php echo base_url() ?>admin/ind_complaint/sla_setting"><?php echo lang('nav_sla_setting')?></a>
                            </li>

                        </ul>

                    </li> 
 </ul>
            </div>
            <!-- /.sidebar-collapse -->
        </div>
<?php
}else if(is_granted("itadmin")){
 ?>
    <div class="navbar-default sidebar" role="navigation">
        <div class="sidebar-nav navbar-collapse">
            <ul class="nav" id="side-menu">

                <li class="sidebar-search">
                    <div class="input-group custom-search-form">
                        <!--<input type="text" class="form-control" placeholder="Search...">
                        <span class="input-group-btn">
                        <button class="btn btn-default" type="button">
                            <i class="fa fa-search"></i>
                        </button>
                    </span>-->
                    </div>

                </li>
                <li>
                    <a href="<?php echo base_url()?>admin/groups"><i class="fa fa-dashboard fa-fw"></i> <?php echo lang('nav_groups')?></a>
                </li>
                <li>
                    <a href="<?php echo base_url()?>admin/group_admin"><i class="fa  fa-map-marker fa-fw"></i> <?php echo lang('nav_group_admin')?></a>
                </li>
                <li>
                    <a href="<?php echo base_url()?>admin/group_inspectors/"><i class="fa fa-list-alt fa-fw"></i> <?php echo lang('nav_group_inspectors')?></a>
                </li>
                <li>
                    <a href="<?php echo base_url()?>admin/group_hos/"><i class="fa fa-list-alt fa-fw"></i> <?php echo lang('nav_group_hos')?></a>
                </li>
                <li>
                    <a href="<?php echo base_url()?>admin/health_controller/"><i class="fa fa-medkit fa-fw"></i> <?php echo lang('nav_health')?></a>
                </li>







            </ul>
        </div>
        <!-- /.sidebar-collapse -->
    </div>

    <?php
}else if(is_granted("cst"))
{
?>
    <div class="navbar-default sidebar" role="navigation">
        <div class="sidebar-nav navbar-collapse">
            <ul class="nav" id="side-menu">

                <li class="sidebar-search">
                    <div class="input-group custom-search-form">
                        <!--<input type="text" class="form-control" placeholder="Search...">
                        <span class="input-group-btn">
                        <button class="btn btn-default" type="button">
                            <i class="fa fa-search"></i>
                        </button>
                    </span>-->
                    </div>

                </li>

                <li>
                    <a href="#"><i class="fa fa-envelope"></i> <?php echo lang('nav_request')?><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/request_to_attend"><?php echo lang('nav_request')?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/request_to_attend/departments"><?php echo lang('nav_departments')?></a>
                        </li>

                    </ul>

                </li>
                <li>
                    <a href="<?php echo base_url()?>admin/complaint/"><i class="fa fa-comments"></i> <?php echo lang('nav_ind_complaint')?></a>
                </li>


                <!--<li>
                    <a href="<?php /*echo base_url()*/?>admin/request_to_attend/"><i class="fa fa-envelope"></i> <?php /*echo lang('nav_request')*/?></a>
                </li>
-->






            </ul>
        </div>
        <!-- /.sidebar-collapse -->
    </div>
    <?php
}else if(is_granted("dst"))
{
    ?>
    <div class="navbar-default sidebar" role="navigation">
        <div class="sidebar-nav navbar-collapse">
            <ul class="nav" id="side-menu">

                <li>
                    <a href="<?php echo base_url()?>admin/dst_dashboard"><i class="fa fa-dashboard fa-fw"></i> <?php echo lang('nav_dashboard');?></a>
                </li>
                 <li>
                    <a href="#"><i class="fa fa-tasks fa-fw"></i> <?php echo lang('nav_task')?><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">

                        <li>
                            <a href="<?php echo base_url() ?>admin/dst_task/listing"><?php echo lang('nav_task_listing')?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/dst_task/results"><?php echo lang('nav_task_result')?></a>
                        </li>
                    </ul>
                    <!-- /.nav-second-level -->
                </li>

                <li>
                    <a href="#"><i class="fa fa-print fa-fw"></i> <?php echo lang('nav_report')?><span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">

                        <li>
                            <a href="<?php echo base_url() ?>admin/dst_reports"><?php echo lang('nav_dst_summary_report')?></a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/dst_reports/general_report"><?php echo lang('nav_dst_general_report')?></a>
                        </li>
                    </ul>
                    <!-- /.nav-second-level -->
                </li>

                <li>
                    <a href="<?php echo base_url()?>admin/dst_checklist"><i class="fa fa-list fa-fw"></i> <?php echo lang('nav_dst_checklist');?></a>
                </li>




            </ul>
        </div>
        <!-- /.sidebar-collapse -->
    </div>
    <?php
}
    ?>
    <!-- /.navbar-static-side -->
</nav>
