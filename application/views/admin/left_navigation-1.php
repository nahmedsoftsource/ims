<!-- Navigation -->
<nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0; min-height: 94px">
    <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="#" style="padding-top: 4px; height: 57px;">
          <span style="float:left"><img src="<?php echo base_url()?>/images/defence-logo-u.png"></span>
          <span style="float:left;padding-top: 24px;margin-left: 18px;font-size: 32px;">Civil Defense Department</span>
        </a>

          </div>

    <ul class="nav navbar-top-links navbar-right">

                   <!-- /.dropdown -->
                   <li class="dropdown">
                       <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                           <i class="fa fa-user fa-fw"></i>  <i class="fa fa-caret-down"></i>
                       </a>
                       <ul class="dropdown-menu dropdown-user">
                           <li><a href="#"><i class="fa fa-user fa-fw"></i> User Profile</a>
                           </li>
                           <li><a href="#"><i class="fa fa-gear fa-fw"></i> Settings</a>
                           </li>
                           <li class="divider"></li>
                           <li><a href="<?php echo base_url()?>admin/login/logout"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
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
    <div class="navbar-default sidebar" role="navigation" style="margin-top: 95px;">
        <div class="sidebar-nav navbar-collapse">
            <ul class="nav" id="side-menu">
                <li class="sidebar-search">
                    <div class="input-group custom-search-form">
                        <input type="text" class="form-control" placeholder="Search...">
                        <span class="input-group-btn">
                        <button class="btn btn-default" type="button">
                            <i class="fa fa-search"></i>
                        </button>
                    </span>
                    </div>

                </li>
                <li>
                    <a href="<?php echo base_url()?>admin/dashboard"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
                </li>
                <li>
                    <a href="<?php echo base_url()?>admin/map"><i class="fa  fa-map-marker fa-fw"></i> Map</a>
                </li>

                <li>
                    <a href="#"><i class="fa fa-male fa-fw"></i>Inspector<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/inspector/group">Inspector Group</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/inspector/assigned_group">Inspector Assigned Group</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/inspector">Add Inspector</a>
                        </li>
                    </ul>
                    <!-- /.nav-second-level -->
                </li>

                <li>
                   <a href="<?php  echo base_url()?>admin/question/question_list"><i class="fa fa-retweet fa-fw"></i>Inspection List</a>
               </li>

               <!-- <li>
                    <a href="#"><i class="fa fa-retweet fa-fw"></i>Inspection List<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php /* echo base_url()*/?>admin/question/question_list">Inspection List</a>
                        </li>
                        <li>
                            <a href="<?php /* echo base_url()*/?>admin/question/question_record">Checklist</a>
                        </li>
                    </ul>

                </li>-->
                <li>
                    <a href="#"><i class="fa  fa-credit-card fa-fw"></i>Company<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                       <!-- <li>
                            <a href="<?php /* echo base_url()*/?>admin/company/emirate">Emirate</a>
                        </li>-->
                        <li>
                            <a href="<?php  echo base_url()?>admin/company/area">Add Area</a>
                        </li>
                        <li>
                            <a href="<?php  echo base_url()?>admin/company/type">Add Company Category</a>
                        </li>
                        <!--<li>
                            <a href="<?php /* echo base_url()*/?>admin/company/company_group">Company Rating Group</a>
                        </li>-->
                        <li>
                            <a href="<?php  echo base_url()?>admin/company/">Add Company</a>
                        </li>
                    </ul>
                    <!-- /.nav-second-level -->
                </li>
                <li>
                    <a href="#"><i class="fa fa-signal fa-fw"></i>Rating<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php  echo base_url()?>admin/ranking/company">Company Rating</a>
                        </li>
                        <li>
                            <a href="<?php  echo base_url()?>admin/ranking/inspector">Inspector Rating</a>
                        </li>
                    </ul>
                    <!-- /.nav-second-level -->
                </li>

               <!-- <li>
                    <a href="<?php /*echo base_url()*/?>admin/task"><i class="fa  fa-tasks fa-fw"></i> Task</a>
                </li>
                <li>
                    <a href="<?php /*echo base_url()*/?>admin/task/results"><i class="fa  fa-print fa-fw"></i> Results</a>
                </li>-->

                <li>
                   <a href="#"><i class="fa fa-tasks fa-fw"></i>Task<span class="fa arrow"></span></a>
                   <ul class="nav nav-second-level">
                       <li>
                           <a href="<?php echo base_url() ?>admin/task">Task Listing</a>
                       </li>
                       <li>
                           <a href="<?php echo base_url() ?>admin/task/results">Results</a>
                       </li>
                   </ul>
                   <!-- /.nav-second-level -->
               </li>

                <li>
                    <a href="<?php echo base_url()?>admin/violation/manage_violation"><i class="fa  fa-digg fa-fw"></i>Violation</a>
                </li>

                <li>
                    <a href="#"><i class="fa fa-print fa-fw"></i>Reports<span class="fa arrow"></span></a>
                    <ul class="nav nav-second-level">
                        <li>
                            <a href="<?php echo base_url() ?>admin/reports/inspector">Inspector Reports</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url() ?>admin/reports/company">Company Reports</a>
                        </li>
                        <li>
                            <a href="#">Violation Reports</a>
                        </li>
                    </ul>
                    <!-- /.nav-second-level -->
                </li>

                <li>
                    <a href="<?php echo base_url() ?>admin/request_to_attend"><i class="fa fa-send fa-fw"></i>Request to Attend</a>
                </li>
                <li>
                    <a href="#"><i class="fa  fa-barcode fa-fw"></i>Custom Inspection List</a>
                </li>

            </ul>
        </div>
        <!-- /.sidebar-collapse -->
    </div>
    <?php
}
else
{
    ?>
    <div class="navbar-default sidebar" role="navigation" style="margin-top: 95px;">
            <div class="sidebar-nav navbar-collapse">
                <ul class="nav" id="side-menu">

                    <li class="sidebar-search">
                                       <div class="input-group custom-search-form">
                                           <input type="text" class="form-control" placeholder="Search...">
                                           <span class="input-group-btn">
                                           <button class="btn btn-default" type="button">
                                               <i class="fa fa-search"></i>
                                           </button>
                                       </span>
                                       </div>

                                   </li>
                    <li>
                        <a href="<?php echo base_url()?>admin/dashboard"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url()?>admin/map"><i class="fa  fa-map-marker fa-fw"></i> Map</a>
                    </li>
                    <li>
                        <a href="<?php echo base_url()?>admin/violation/violation_warning"><i class="fa  fa-digg fa-fw"></i> Violations  and Warning</a>
                    </li>

                    <!--<li>
                        <a href="<?php /*echo base_url()*/?>admin/warning"><i class="fa  fa-warning fa-fw"></i> Warnings</a>
                    </li>-->

                    <li>
                        <a href="<?php echo base_url() ?>admin/task/listing/notstarted"><i class="fa  fa-pencil fa-fw"></i>Pending Tasks</a>
                    </li>

                    <li>
                        <a href="<?php echo base_url()?>admin/task/listing/started"><i class="fa   fa-barcode fa-fw"></i>Active Tasks</a>
                    </li>

                    <li>
                        <a href="<?php echo base_url()?>admin/task/listing/completed"><i class="fa  fa-tasks fa-fw"></i>Completed Tasks</a>
                    </li>

                    <li>
                        <a href="<?php echo base_url()?>admin/inspector/listing"><i class="fa  fa-xing fa-fw"></i>Inspector</a>
                    </li>

                    <li>
                        <a href="<?php echo base_url()?>admin/company/listing"><i class="fa  fa-th-large fa-fw"></i>Company</a>
                    </li>
                    <li>
                      <a href="#"><i class="fa fa-print fa-fw"></i>Reports<span class="fa arrow"></span></a>
                      <ul class="nav nav-second-level">
                          <li>
                              <a href="<?php echo base_url() ?>admin/reports/inspector">Inspector Reports</a>
                          </li>
                          <li>
                              <a href="<?php echo base_url() ?>admin/reports/company">Company Reports</a>
                          </li>
                          <li>
                              <a href="#">Violation Reports</a>
                          </li>
                      </ul>
                      <!-- /.nav-second-level -->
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
