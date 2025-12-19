<style>
    #establishmentModal .modal-dialog, #epermitModal .modal-dialog , #subvenueModal .modal-dialog{
        width:78% !important;
    }

    .date_availabity_msg{
        color: red;
        padding-left: 0px;
    }

    .divider{

        height: 1px;
        margin: 20px auto;
        overflow: hidden;
        background-color: #e5e5e5;
        width: 60%;
    }
</style
    <?php
    $hhList = array("سياحي","كمالي","مزارع","شقق سياحة","شقق فخمة","فلل سياحة","فلل فخمة");
    ?>
<div id="wrapper">

    <!-- Navigation -->
    <?php echo (isset($left_navigation))? $left_navigation:""; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('assign_inspectors_heading') ?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4><?php echo lang("assign_task")?></h4>
                    </div>
                    <br clear="all">

                    <div class="row clearfix">
                        <div class="col-md-12">

                        <div  class='alert alert-success col-md-4 col-md-offset-4'><?php echo lang("label_d_task_added");?></div>
                        
                        
                    </div>
                    <!-- /.panel-body -->
                    </div>
                </div>
                <!-- /.panel -->
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->

</div>




