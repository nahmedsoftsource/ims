
<style>
    .tooltip.top {
        margin-top: -23px !important;
    }

    [draggable] {
        -moz-user-select: none;
        -khtml-user-select: none;
        -webkit-user-select: none;
        user-select: none;
        /* Required to make elements draggable in old WebKit */
        -khtml-user-drag: element;
        -webkit-user-drag: element;
    }

    .ins-com-dragable {
        cursor: move;
        max-width: 200px;
    }
    .ins-com-dragable  label{
        font-weight: inherit;
        cursor: move;
    }



    ul[data-liffect="slideTop"] li {
        opacity: 0;
        position: relative;
        -webkit-animation: slideTop 600ms ease both;
        -webkit-animation-play-state: paused;
        -moz-animation: slideTop 600ms ease both;
        -moz-animation-play-state: paused;
        -o-animation: slideTop 600ms ease both;
        -o-animation-play-state: paused;
        animation: slideTop 600ms ease both;
        animation-play-state: paused;
    }

    ul[data-liffect="slideTop"].play li {
        -webkit-animation-play-state: running;
        -moz-animation-play-state: running;
        -o-animation-play-state: running;
        animation-play-state: running;
    }

    @-webkit-keyframes slideTop {
        0% { opacity: 0; top: -30px; }
        100% { opacity: 1; top: 0; }
    }

    @-moz-keyframes slideTop {
        0% { opacity: 0; top: -30px; }
        100% { opacity: 1; top: 0; }
    }

    @-o-keyframes slideTop {
        0% { opacity: 0; top: -30px; }
        100% { opacity: 1; top: 0; }
    }

    @keyframes slideTop {
        0% { opacity: 0; top: -30px; }
        100% { opacity: 1; top: 0; }
    }



    .modal.fade:not(.in).left .modal-dialog {
        -webkit-transform: translate3d(-25%, 0, 0);
        transform: translate3d(-25%, 0, 0);
    }
    .modal.fade:not(.in).right .modal-dialog {
        -webkit-transform: translate3d(25%, 0, 0);
        transform: translate3d(25%, 0, 0);
    }
    .modal.fade:not(.in).bottom .modal-dialog {
        -webkit-transform: translate3d(0, 25%, 0);
        transform: translate3d(0, 25%, 0);
    }

    /* Alternative Angles */
    .modal.fade:not(.in).top-left .modal-dialog {
        -webkit-transform: translate3d(-25%, -25%, 0);
        transform: translate3d(-25%, -25%, 0);
    }
    .modal.fade:not(.in).top-right .modal-dialog {
        -webkit-transform: translate3d(25%, -25%, 0);
        transform: translate3d(25%, -25%, 0);
    }
    .modal.fade:not(.in).bottom-left .modal-dialog {
        -webkit-transform: translate3d(-25%, 25%, 0);
        transform: translate3d(-25%, 25%, 0);
    }
    .modal.fade:not(.in).bottom-right .modal-dialog {
        -webkit-transform: translate3d(25%, 25%, 0);
        transform: translate3d(25%, 25%, 0);
    }

    .company-listing-style{
        border: #ddd   0.5px solid;margin-bottom: 2px;
		font-size:11px;
    }

    .isnpector-listing-style{
        border: #ddd  0.5px solid;margin-bottom: 2px;
		font-size:11px;
    }


    .connected {

        -webkit-touch-callout: none;
        -webkit-user-select: none;
        -khtml-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
    }

    .connected li{

      list-style: none;
    }
    .droptrue li{
        min-height: 25px;
    }
    .remove-establishment-btn{
       padding: 0px !important;
    }
    .map_filters_class {
        margin-bottom: 10px;
    }
    .ins_inactive_class{
        background-color: #dbdbdb;
        cursor: auto !important;
    }
    .ins_inactive_class label{
        cursor: auto !important;
    }
	
	.checkbox label{
		font-size:12px;
	}
	
	#mapView.fullscreen{
    z-index: 1000; 
    width: 100%; 
    height: 100%; 
    position: fixed; 
    top: 0; 
    left: 0; 
 }
 
 	.toggle-btn{
		display:block;
		width:40px;
		height:40px;
		line-height:40px;
		background:#fff;
		float:right;
		margin:12px 10px 0 0;
		border-radius:5px;
	}
	
	.toggle-btn:hover{
		color:#fff;
		background:#337ab7;
	}

    .clear-selected-est-ins{
        margin-left: 30px;
    }
    .estCont{
        float: left;
        width: 90%;
    }
    .actionCont{
        float: left;
        width: 10%;
    }



</style>


<div id="wrapper">

    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_heading_map'); ?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
		
        
        <div class="" id="mapView" style="background:#f8f8f8; padding:0 10px;-webkit-box-shadow: 0 0 2px 0 rgba(0,0,0,0.1);
box-shadow: 0 0 2px 0 rgba(0,0,0,0.1);">
		<!-- /#map-frame -->
        
        
        
        <div class="row" style="margin:0">



            <div class="col-lg-2" style="padding-right: 0px !important; padding-left: 0px !important;">
				
                <div class="form-group" style="margin-top: 15px;">
                <?php
                foreach($groups as $group)
                {
                    ?><div class="checkbox checkbox-primary">
                        <input id="<?php echo $group['id']?>" type="checkbox" value="<?php echo $group['id']?>" class="ins_map_shift ins_map_filter" checked data-type="map">
                        <label for="<?php echo $group['id']?>">
							<?php echo $group['group_name']?>                                
                        </label>
                    </div>
<?php
                }
                ?>
                </div>
                
                <div class="form-group" style="    margin-bottom: 15px; border-bottom: #dddddd 1px solid; padding:5px 0px; border-top:#dddddd 0.5px solid;">

                    <div class="checkbox checkbox-info">
                        <input id="checkbox-inspecting" type="checkbox" value="inspecting" class="ins_map_status ins_map_filter" checked>
                        <label for="checkbox-inspecting"><?php echo lang('label_map_inspecting')?></label>
                    </div>
                    
                    <div class="checkbox checkbox-info">
                        <input id="checkbox-onway" type="checkbox" value="on_way" class="ins_map_status ins_map_filter" checked>
                        <label for="checkbox-onway"> <?php echo lang('label_map_on_way')?></label>
                    </div>
                    
                    <div class="checkbox checkbox-info">
                        <input id="checkbox-active" type="checkbox" value="Active" class="ins_map_status ins_map_filter" checked>
                        <label for="checkbox-active"><?php echo lang('label_map_active')?></label>
                    </div>
                    
                    <div class="checkbox checkbox-info">
                        <input id="checkbox-inactive" type="checkbox" value="Inactive" class="ins_map_status ins_map_filter" checked>
                        <label for="checkbox-inactive"><?php echo lang('label_map_inactive')?></label>
                    </div>
                    
                    <!--<div class="checkbox">
                        <label>
                            <input type="checkbox" value="inspecting" checked class="ins_map_status ins_map_filter" />
          في حالة تفتيش                        </label>
                    </div>
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" value="on_way" checked  class="ins_map_status ins_map_filter" />على الطريق
                        </label>
                    </div>
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" value="Active" checked  class="ins_map_status ins_map_filter" />فعال
                        </label>
                    </div>
                    <div class="checkbox">
                        <label>
                            <input type="checkbox" value="Inactive" checked class="ins_map_status ins_map_filter" />غير فعال
                        </label>
                    </div>-->
                </div>
				
                
                <div class="checkbox checkbox-success checkbox-inline ins-selt-box">
                        <input id="checkbox-all" type="checkbox" class="inspector-main-select-box">
                        <label for="checkbox-all"><?php echo lang("label_map_select_all")?></label>

                    <a href="#"  class="pull-right clear-selected-est-ins ins-main-clear-box hidden" data-type="inspector"><?php echo lang('label_map_clear')?></a>
                 </div>
                <!--<div >
                    <label class="checkbox-inline"><input type="checkbox" class="inspector-main-select-box"> All </label>
                    <a href="#"  class="pull-right clear-selected-est-ins ins-main-clear-box hidden" data-type="inspector">Clear</a>
                </div>-->





                <ul class="list-group inspector-listing" style="max-height: 375px; overflow: auto; margin-top:10px;" >

                    <?php
                    foreach ($inspectors as $key=>$inspector) {
                        $colorCode = "";
                        if($key%2==0)
                            $colorCode = "";

                        ?>
                        <li draggable="true" class="list-group-item ins-com-dragable  isnpector-listing-style"
                            data-id="<?php echo $inspector["id"] ?>"
                            data-type="inspector" data-title="<?php echo $inspector["first_name"] ?>"><label><input type="checkbox"  value="<?php echo $inspector["id"]?>" data-title="<?php echo $inspector["first_name"]?>" class="inspector-select-box" > <?php echo $inspector["first_name"] ?></label></li>
                        <?php
                    }
                    ?>

                </ul>
            </div>
            <div class="col-lg-8">
            	<div class="row map_filters_class" style="margin:0; background:#fff; padding:15px 0 0;">

                    <div class='col-md-3'>
                        <div class="form-group">
                            <div class='input-group date' id='datetimepicker8'>
                                <input type='text' autocomplete="off" class="form-control map_range_date" id="map_from_date"   placeholder="<?php echo lang("label_map_from_date")?>"/>
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                            </div>
                        </div>
                    </div>

                    <div class='col-md-3'>
                        <div class="form-group">
                            <div class='input-group date' id='datetimepicker9'>
                                <input type='text' autocomplete="off" class="form-control map_range_date" id="map_to_date"   placeholder="<?php echo lang("label_map_to_date")?>"  />
                        <span class="input-group-addon">
                            <span class="glyphicon glyphicon-calendar"></span>
                        </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" style="margin-top:8px;">
                        
                        <div class="checkbox checkbox-warning checkbox-inline">
                                <input id="company" type="checkbox"  autocomplete="off" value="company" name="company" class="checkbox-inline map_checkbox" checked>
                                <label for="company">
                                    <?php echo lang('label_companies'); ?>
                                </label>
                        </div>
                        
                        <div class="checkbox checkbox-warning checkbox-inline">
                                <input id="inspector" type="checkbox"  autocomplete="off" value="inspector" name="inspector" class="checkbox-inline map_checkbox" checked>
                                <label for="inspector">
                                    <?php echo lang('label_inspectors'); ?>
                                </label>
                        </div>

                        <div class="checkbox checkbox-warning checkbox-inline">
                                <input id="on_way_pointer" type="checkbox"  autocomplete="off" value="on_way" name="on_way_pointer" class="checkbox-inline on_way_cls" >
                                <label for="on_way_pointer">
                                    <?php echo lang('label_on_my_way'); ?>
                                </label>
                        </div>
        
                    </div>
                    <!-- /.col-lg-12 -->
                </div>
                <div class="map_container">
                    <div id="map" style="width:100%; height: 600px"></div>
                </div>
                
            </div>
            
            <div class="col-lg-2" style="padding-right: 0px !important; padding-left: 0px !important;">

					
            	<div class="" style="background:#f1f1f1; height:65px; margin:0 -10px 0 -15px; text-align:center; line-height:65px;">
                	
                        <a href="#" class="clear-search btn btn-primary btn-success hidden"><i class="fa fa-eraser"></i> <?php echo lang("label_map_clear_search")?></a>
                        
                <a id="open-full" class="toggle-fullscreen toggle-btn"><i class="fa fa-arrows-alt"></i></a>
                
                <a id="close-full" class="toggle-fullscreen toggle-btn hidden"><i class="fa fa-times"></i></a>
                </div>

                    <div style="border-bottom:1px solid #ddd; padding:27px 0 25px;">
                        <select id="category_id"  class="form-control establishment-cat" style="margin-bottom: 2px">
                           <!-- <option value=""><?php /*echo lang('label_t_sel_cat')*/?></option>-->
                            <?php
                            foreach($categories as $category)
                            {
                                ?>
                                <option value="<?php echo $category['id']; ?>" ><?php echo $category['type_name']?> </option>
                                <?php
                            }
                            ?>

                        </select>
                        </div>
                        <div style="border-bottom:1px solid #ddd; padding:27px 0 25px; margin-bottom:15px;">
                      		<input type="text" name="map_est_address" class="form-control map-est-address-filter" placeholder="<?php echo lang("label_map_to_address")?>">
                        </div>



				<div class="checkbox checkbox-success checkbox-inline company-selt-box">
                        <input id="checkbox-all-company" type="checkbox" class="company-main-select-box">
                        <label for="checkbox-all-company"><?php echo lang("label_map_select_all")?></label>

                    <a href="#"  class="pull-right clear-selected-est-ins clear-selected-est hidden" data-type="company" > <?php echo lang('label_map_clear')?></a>
                 </div>

                <ul class="list-group companies-listing" style="max-height: 375px; overflow: auto; margin-top: 10px"  >

                    <?php
                    foreach ($companies as $key=> $company) {
                        $class= "";
                       /* if($key%2==0)
                            $class = "list-group-item-warning";*/

                        ?>
                        <li  draggable="true" class="list-group-item ins-com-dragable company-listing-style"
                            data-id="<?php echo $company["id"] ?>"
                            data-type="company" data-title="<?php echo ($site_lang=="arabic")? $company["company_name_arabic"] : $company["company_name"]; ?>"><label><input type="checkbox"  value="<?php echo $company["id"]?>" class="company-select-box" data-title="<?php echo ($site_lang=="arabic")? $company["company_name_arabic"] : $company["company_name"]; ?>"> <?php echo ($site_lang=="arabic")? $company["company_name_arabic"] : $company["company_name"]; ?></label></li>
                        <?php
                    }
                    ?>

                </ul>
            </div>

        </div>
	
    	</div>
		<!-- /#map-frame -->
    </div>
    <!-- /#page-wrapper -->

</div>

<!-- Model for assigning tasks-->



<div class="modal " id="taskAssignmentModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
     aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><?php echo lang("label_assign_task")?></h4>
            </div>


            <div class="modal-body">
                <div class="row clearfix">
                    <div class="col-sm-12">

                        <div class='alert   task-msg hidden'></div>

                        <div class='alert alert-danger hidden task-error-msg'></div>
                        <div class='alert alert-danger  hidden date_availabity_msg'></div>

                       <!-- <div class="alert alert-danger alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. <a href="#" class="alert-link">Alert Link</a>.
                        </div>-->

                    </div>


                    <form role="form" id="task_assign_form" name="task_assign_form" class="form-horizontal"
                          method="post">

                        <div class="form-group">

                            <div class="form-group ins-type-ask hidden">
                                <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_ins_type')?></label>
                                <div class="col-sm-6">
                                    <label class="radio-inline"> <input type="radio" name="type" id="group" value="group" class="ins-type-btn" >  <?php echo lang("label_map_group")?></label>
                                    <label class="radio-inline"> <input type="radio" name="type"  id="co-ins" value="co-inspection"  class="ins-type-btn" checked="checked" > <?php echo lang("label_map_co_inspection")?></label>
                                </div>


                            </div>

                            <div class="general-ins-container">
                                <div class="form-group single-ins">
                                    <label class="col-sm-4 control-label" for="form_type"> <?php echo lang('label_t_ins_name')?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                    <div class="col-sm-6">
                                        <select name="inspector_id" id="inspector_id" class="form-control">


                                            <?php
                                            foreach($inspectors as $inspector)
                                            {
                                                ?>
                                                <option value="<?php echo $inspector['id']?>"><?php echo $inspector['first_name']?> </option>
                                                <?php
                                            }
                                            ?>

                                        </select>
                                    </div>


                                </div>

                                <div class="form-group multiple-ins hidden co_ins_container">
                                    <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_ins_name_s')?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                    <div class="col-sm-6">
                                        <select name="inspector_id[]"   multiple class="multiple-ins-box ajax-co-inspector-filter">

                                            <?php
                                            foreach($inspectors as $inspector)
                                            {
                                                ?>
                                                <option value="<?php echo $inspector['id']?>"><?php echo $inspector['first_name']?> </option>
                                                <?php
                                            }
                                            ?>

                                        </select>
                                    </div>


                                </div>

                                <div class="form-group">
                                <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_company')?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                <div class="col-sm-6 custom_establishment_map">
                                    <ul class="list-unstyled selected_establishment"></ul>
                                  </div>
                             </div>
                            </div>

                            <div class="form-group special-ins-container hidden" >
                                <label class="col-sm-2 control-label" for="form_type"><?php echo lang("label_t_assign_task")?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>

                                <div class="col-sm-9">
                                    <ul class="group-ins-list list-group">

                                    </ul>
                                  </div>
                             </div>



                            <div class="form-group">
                                <label class="col-sm-4 control-label"
                                       for="form_type"><?php echo lang('label_t_category') ?></label>
                                <div class="col-sm-6">
                                    <select id="inspection_type_id" name="inspection_type_id" class="form-control ">

                                        <?php
                                        foreach ($inspection_types as $inspection_type) {
                                            ?>
                                            <option
                                                value="<?php echo $inspection_type['id'] ?>"><?php echo $inspection_type['ins_type_name'] ?> </option>
                                            <?php
                                        }
                                        ?>

                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label"
                                       for="form_type"><?php echo lang('label_t_s_date') ?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                <div class="col-sm-6">
                                    <div class='input-group date' id='datetimepicker6'>
                                        <input type='text' class="form-control task_date_range" id="start_date_time"
                                               name="start_date_time" value="<?php echo date('Y-m-d h A', time())?>"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                    </div>

                                    <!--<input type="text" name="start_date_time" id="start_date_time" value="" class="form-control date_time_txt">-->
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label"
                                       for="form_type"><?php echo lang('label_t_due_date') ?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                <div class="col-sm-6">
                                    <div class='input-group date' id='datetimepicker7'>
                                        <input type='text' class="form-control task_date_range" id="due_date" name="due_date"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                    </div>
                                    <!--<input type="text" name="due_date" id="due_date" value="" class="form-control date_time_txt">-->
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label"
                                       for="form_type"><?php echo lang('label_t_notes') ?></label>
                                <div class="col-sm-6">
                                    <textarea name="task_notes" id="task_notes" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label"
                                       for="form_type"><?php echo lang('label_t_priority') ?>(<span class="glyphicon glyphicon-asterisk"></span>)</label>
                                <div class="col-sm-6">

                                    <select name="priority" id="priority" class="form-control">

                                        <option value="1"><?php echo lang('label_t_low') ?></option>
                                        <option value="2"><?php echo lang('label_t_medium') ?></option>
                                        <option value="3"><?php echo lang('label_t_high') ?></option>

                                    </select>


                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-4 control-label" for="form_type"></label>
                                <div class="col-sm-2">
                                    <a href="#" class="btn btn-primary assign-task-by-map"><span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin"></span> <?php echo lang('label_assign_task')?></a>


                                </div>
                            </div>

                        </div>
                    </form>
                </div>

            </div>


            <div class="modal-footer">
                <button type="button" class="btn btn-default"
                        data-dismiss="modal"><?php echo lang('label_close') ?></button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<input type="hidden" id="display-controlls" value="yes">

<!-- /#wrapper -->
<script src="<?php echo base_url() ?>bower_components/js/map.js?id=3234"></script>
<script
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA5bg7RUiW07kBDupU5ItYyqCAtI5PPvLM&signed_in=false&libraries=drawing&callback=initMap"
    async defer></script>

<script src="<?php echo base_url() ?>js/jquery.sortable.js"></script>

<script>



    var insArr = [];
    var estArr = [];

    $(document).ready(function () {


	//Test Ful Screen
    $('.toggle-fullscreen').click(function(e){
    $('#mapView').toggleClass('fullscreen'); 
	$('#open-full').toggleClass('hidden'); 
	$('#close-full').toggleClass('hidden');
        resize();
});

        $(".on_way_cls").bind("click", function () {

            if($(this).is(":checked")){
              showOnWaylines()
            }else{
                removeLine()
            }
        })

         $(".multiple-ins-box").select2();


        $(".task_date_range").bind("change, blur", function () {
            checkForInspectorAvailability();
        })

        $("#inspector_id").bind("change", function () {
            checkForInspectorAvailability();
        })


        //$('.inspector-select-box:checked').length;
        $(".inspector-select-box").bind("click", function () {
            if($('.inspector-select-box:checked').length > 0)
            {
                $('.ins-main-clear-box').removeClass("hidden");
            }else{
                $(".ins-main-clear-box").addClass("hidden");
            }

        })

        $(".company-select-box").bind("click", function () {
            if($('.company-select-box:checked').length > 0)
            {
                $('.clear-selected-est').removeClass("hidden");
            }else{
                $(".clear-selected-est").addClass("hidden");
            }

        })

        $(".inspector-main-select-box").bind("click", function () {


            if($(this).is(":checked")){
                $(".ins-main-clear-box").removeClass("hidden");
                $(".inspector-select-box").prop("checked", true);
            }else{
                $(".ins-main-clear-box").addClass("hidden");
                $(".inspector-select-box").attr("checked", false);
            }


        })

        $(".company-main-select-box").bind("click", function () {

            if($(this).is(":checked")){
                $(".company-select-box").prop("checked", true);
                $('.clear-selected-est').removeClass("hidden");
            }else{
                $(".company-select-box").attr("checked", false);
                $('.clear-selected-est').addClass("hidden");
            }


        })

        $(".clear-selected-est-ins").bind("click", function () {
            if($(this).data("type") == "company")
            {
                $(".company-select-box").attr("checked", false);
                $(".company-main-select-box").attr("checked", false);
                $('.clear-selected-est').addClass("hidden");

            }
            else{
                $(".inspector-select-box").attr("checked", false);
                $(".inspector-main-select-box").attr("checked", false);
                $(".ins-main-clear-box").addClass("hidden");
            }

        });

        $("ul[data-liffect] li").each(function (i) {
            $(this).attr("style", "-webkit-animation-delay:" + i * 100 + "ms;"
                + "-moz-animation-delay:" + i * 100 + "ms;"
                + "-o-animation-delay:" + i * 100 + "ms;"
                + "animation-delay:" + i * 100 + "ms;");
            if (i == $("ul[data-liffect] li").size() -1) {
                $("ul[data-liffect]").addClass("play")
            }
        });

        $('.establishment-cat').bind('change', function(){
            getCompaniesBySelectedBounds();
        })

        $('.clear-search').bind('click', function () {
            deleteSelectedShape();
        })

        $('#datetimepicker6').datetimepicker({format: 'YYYY-MM-DD h A'});
        $('#datetimepicker7').datetimepicker({
            format: 'YYYY-MM-DD h A',
            useCurrent: false //Important! See issue #1075
        });

        $('#datetimepicker7').data("DateTimePicker").minDate('<?php echo date('Y-m-d H:i A', (time()+3600))?>');
        $('#datetimepicker6').data("DateTimePicker").minDate('<?php echo date('Y-m-d H:i A', time())?>');

        $("#datetimepicker6").on("dp.change", function (e) {

            var d  = new Date(e.date);
            d.setHours(d.getHours()+1);

            $('#datetimepicker7').data("DateTimePicker").minDate(d);
        });
        $("#datetimepicker7").on("dp.change", function (e) {
            $('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
        });

        // initMap();
        $('.map_checkbox').bind('click', function () {

            if ($('#inspector').is(":checked") && $('#company').is(":checked")) {
                type = 'both';
                getInspectorMapData();
            } else if ($('#inspector').is(":checked") && $('#company').is(":checked") == false) {
                type = 'inspector';
                removePinsFromMap('company');
                getInspectorMapData();
            }
            else if ($('#inspector').is(":checked") == false && $('#company').is(":checked")) {
                type = 'company';
                removePinsFromMap('inspector');
                getInspectorMapData();
            }
            else {
                type = 'none'
                removePinsFromMap('both');
            }


        })

        //check if inspection type is checked

        $(".ins-type-btn").bind("click", function () {

            if($(this).is(":checked")){

                if($(this).val() == "group"){

                    if(!$('.multiple-ins').hasClass("hidden"))
                    {

                        selectIns = $('.multiple-ins-box').select2("val").length;
                        insArr =  $('.multiple-ins-box').select2("data")

                    }
                    else{
                        selectIns = 1;
                    }
                    selectEst =  $('.selected_establishment li').length;


                    if(selectEst >= selectIns )
                    {
                        var content = "";
                        var establishmentArr = [];

                        $('.selected_establishment li').each(function(i){

                            var estData = {id: $(this).data("id"), txt:$(this).data("title")};
                            establishmentArr.push(estData);


                        })
                         var totalInsAssignment = Math.ceil(establishmentArr.length/selectIns);


                        var assignedEst = chunkify(establishmentArr, selectIns, true);




                        $.each(insArr, function (index, value) {




                            if(assignedEst[index])
                            {

                                var establishmentContent = '<ul class="connected list-group droptrue"><li></li>';
                                $.each(assignedEst[index], function (estInd, estValue) {
                                    establishmentContent+='<li data-id="'+estValue.id+'"  data-type="establishment" class="group-assigned-est list-group-item list-group-item-info" style="cursor:move" draggable="true"><span class="estCont"> <i class="fa fa-tasks fa-fw"></i> '+estValue.txt+'</span><span class="actionCont"> <a href="#" class="pull-right btn btn-danger remove-establishment-btn" data-id="'+estValue.id+'" ><i class="fa fa-remove fa-fw"></i></a></span><br clear="all"></li>'
                                });

                                establishmentContent+="</ul>";
                                content +='<li class="list-group-item list-group-item-success" data-id="'+value.id+'" data-type="inspector"> <i class="fa fa-male fa-fw"></i> '+value.text+establishmentContent+' </li>';


                            }



                             });


                        $('.general-ins-container').addClass("hidden");
                        $(".special-ins-container").removeClass("hidden");

                        $('.group-ins-list').html(content);


                        $( "ul.droptrue" ).sortable({
                            connectWith: "ul"
                        });
                        avoid_hash();

                        $('.remove-establishment-btn').bind('click', function () {
                            var selectedEstID = $(this).data("id");


                            $(this).parent().parent().remove();

                            $('.selected_establishment li').each(function(i){

                                var dataID = $(this).data("id");

                               if(dataID == selectedEstID)
                               {
                                   $(this).remove();
                               }


                            })

                        })


                      /* $('.ul.droptrue').sortable({
                           connectWith: '.connected',
                           dropOnEmpty: false

                       });
*/
                    }else{

                        $('.general-ins-container').removeClass("hidden");
                        $(".special-ins-container").addClass("hidden");

                        $('#task_assign_form [name="type"]').attr("checked", false);
                        $("#co-ins").prop("checked", true);

                        $(".task-msg").removeClass("hidden");
                        $(".task-msg").addClass("alert-danger");
                        //$(".task-msg").addClass("alert-dismissable");
                        $(".task-msg").html('<button type="button" class="close close-msg-btn">×</button> <?php echo lang("label_d_task_group_msg")?>')
                        $('.close-msg-btn').bind('click', function () {
                            $(".task-msg").addClass("hidden");
                        })

                        setTimeout(function(){
                            $(".task-msg").addClass("hidden");
                        }, 4000)




                    }

                 }else{
                    $('.general-ins-container').removeClass("hidden");
                    $(".special-ins-container").addClass("hidden");
                }



            }

         })



        $('.multiple-ins-box').on("change.select2", function(e) {
            checkForGroupOrCoInspection();
            checkForInspectorAvailability();
        });


    })


    //drag drop

    var cols = document.querySelectorAll('.ins-com-dragable');
    [].forEach.call(cols, function (col) {
        col.addEventListener('dragstart', handleDragStart, false);
        col.addEventListener('dragenter', handleDragEnter, false)
        col.addEventListener('dragover', handleDragOver, false);
        col.addEventListener('dragleave', handleDragLeave, false);
        col.addEventListener('drop', handleDrop, false);
        col.addEventListener('dragend', handleDragEnd, false);
    });

    var dragSrcEl = null;



    function handleDragOver(e) {
        if (e.preventDefault) {
            e.preventDefault(); // Necessary. Allows us to drop.
        }

        e.dataTransfer.dropEffect = 'move';  // See the section on the DataTransfer object.

        return false;
    }

    function handleDragEnter(e) {
        // this / e.target is the current hover target.
        this.classList.add('over');
    }

    function handleDragLeave(e) {
        this.classList.remove('over');  // this / e.target is previous target element.
    }

  function handleDragEnd(e) {
        // this/e.target is the source node.

        [].forEach.call(cols, function (col) {
            col.classList.remove('over');
        });
    }


    function handleDragStart(e) {
         // this.style.opacity = '0.4';
        dragSrcEl = this;


        e.dataTransfer.effectAllowed = "move";

        var img = new Image();
        if($(dragSrcEl).data("type") =="inspector" &&  $('.inspector-select-box:checked').length > 1 )
        {


            img.src = base_url+'images/ins-more-img.png?id=12';
            e.dataTransfer.setDragImage(img, 10, 10);
        }
        else if($(dragSrcEl).data("type") =="company"  &&  $('.company-select-box:checked').length > 1)
        {
            img.src = base_url+'images/com-more-img.png';
            e.dataTransfer.setDragImage(img, 10, 10);
        }



        
        e.dataTransfer.setData("text/html", this.innerHTML);
     }


    function handleDrop(e) {
        // this/e.target is current target element.

        if (e.stopPropagation) {
            e.stopPropagation(); // Stops some browsers from redirecting.
        }
        //dragSrcEl.innerHTML = this.innerHTML;
        //this.innerHTML = e.dataTransfer.getData('text/html');

        // Don't do anything if dropping the same column we're dragging.
        if (dragSrcEl != this) {

            var insID = "";
            var compID = "";
            var type1 = $(dragSrcEl).data('type');
            var type2 = $(this).data('type');
            var estTitle = "";

            if((type1=="company" &&  type2=="inspector" &&  (!$(this).hasClass("ins_inactive_class") &&  !$(dragSrcEl).hasClass("ins_inactive_class") ))  || (type1=="inspector" && type2=="company" && (!$(dragSrcEl).hasClass("ins_inactive_class") && !$(this).hasClass("ins_inactive_class") )))
            {
                if ($(dragSrcEl).data('type') == "company") {
                    insID = $(this).data('id');
                    compID = $(dragSrcEl).data('id');
                    estTitle =  $(dragSrcEl).data('title');
                }
                else {
                    insID = $(dragSrcEl).data('id');
                    compID = $(this).data('id');
                    estTitle =  $(this).data('title');
                }

               // $('#inspector_id').val(insID);
               // $('#establishment_id').val(compID);

                setAssigTaskContainer(insID,compID, estTitle);




            }


        }

        return false;
    }

    var selectEst = 0 ;
    var selectIns = 0;

    function setAssigTaskContainer(insID,compID, estTitle)
    {
        var multipleInsFlag = false;
        var selectedEstablishmentsContent = '';
        var inspectionType = "single-task";

         selectEst = $('.company-select-box:checked').length;
         selectIns = $('.inspector-select-box:checked').length;

        $('.general-ins-container').removeClass("hidden");
        $(".special-ins-container").addClass("hidden");

        $('.group-ins-list').html("");

        $(".selected_establishment").html("");
        $('.ins-type-ask').addClass("hidden");
        $('#task_assign_form [name="type"]').attr("checked", false);



            if(selectIns > 1){
                multipleInsFlag =  true; }else if(selectIns==1) {
                insID =  $('.inspector-select-box:checked').val();
            }else{
                selectIns =  1;
            }



        if(selectEst > 0)
        {
            $('.company-select-box:checked').each(function (e) {

                compID =  $(this).val();
                estTitle =  $(this).data("title");

                selectedEstablishmentsContent += '<li data-id="'+compID+'" data-title="'+estTitle+'"><a href="#" class="remove_estblish" >' +
                    '<i class="fa fa-times"></i> </a>'+estTitle+'<input type="hidden" name="establishment_id[]" value="'+compID+'"></li>';
            })
         }
        else{
            selectEst = 1;
             selectedEstablishmentsContent = '<li data-id="'+compID+'" data-title="'+estTitle+'"><a href="#" class="remove_estblish" >' +
                '<i class="fa fa-times"></i> </a>'+estTitle+'<input type="hidden" name="establishment_id[]" value="'+compID+'"></li>';
         }


        if(selectEst > 1 && selectIns >1 )
        {
            $('.ins-type-ask').removeClass("hidden");
            $("#co-ins").prop("checked", true);
        }


        if(multipleInsFlag)
        {
            $('.single-ins').addClass('hidden');
            $('.multiple-ins').removeClass('hidden');

            var multiInsArray = [];
            insArr = [];

            $('.inspector-select-box:checked').each(function (e) {

                var insID =  $(this).val();
                var insTitle =  $(this).data("title");
                var arr = {id: insID, text: insTitle}
                multiInsArray.push(arr);

            })

            $('.multiple-ins-box').select2('data', multiInsArray);
        }
        else
        {
            $('.single-ins').removeClass('hidden');
            $('.multiple-ins').addClass('hidden')

            $(".multiple-ins-box").select2("val", "");
            $('#inspector_id').val(insID);
        }

        if(selectIns > 1  && selectEst ==1)
        {
            inspectionType = "co-inspection";
        }
        else if(selectIns >1  && selectEst > 1)
        {
            inspectionType = "ask";
        }

        $(".selected_establishment").append(selectedEstablishmentsContent);
        $('.remove_estblish').unbind('click');
        $('.remove_estblish').bind('click', function(){

            $(this).parent().remove();
            checkForGroupOrCoInspection();
        })





        $('.modal')
            .prop('class', 'modal') // revert to default
            .addClass('left' );
        $('#taskAssignmentModal').modal('show');

        $(".task-error-msg").addClass("hidden");
        $(".date_availabity_msg").addClass("hidden");
        $(".task-msg").addClass("hidden");
        $('#due_date').val("");

     }

    function checkForGroupOrCoInspection()
    {

        if(!$('.multiple-ins').hasClass("hidden"))
        {
            selectIns = $('.multiple-ins-box').select2("val").length;

        }
        else{
            selectIns = 1;
        }

        selectEst =  $('.selected_establishment li').length;

        if(selectIns ==0 || selectEst == 0 )
        {
            $(".task-msg").removeClass("hidden");
            $(".task-msg").addClass("alert-danger");
            $(".task-msg").html("Inspector and Establishment are mandatory")
            setTimeout(function(){
                $(".task-msg").addClass("hidden");
            }, 2000)
        }

        if(selectIns > 1 && selectEst > 1)
        {
            $('#task_assign_form [name="type"]').attr("checked", false);
            $('.ins-type-ask').removeClass("hidden");
            $("#co-ins").prop("checked", true);
        }
        else {
            $('#task_assign_form [name="type"]').attr("checked", false);
            $('.ins-type-ask').addClass("hidden");
        }

    }



    function chunkify(a, n, balanced) {

        if (n < 2)
            return [a];

        var len = a.length,
            out = [],
            i = 0,
            size;

        if (len % n === 0) {
            size = Math.floor(len / n);
            while (i < len) {
                out.push(a.slice(i, i += size));
            }
        }

        else if (balanced) {
            while (i < len) {
                size = Math.ceil((len - i) / n--);
                out.push(a.slice(i, i += size));
            }
        }

        else {

            n--;
            size = Math.floor(len / n);
            if (len % size === 0)
                size--;
            while (i < size * n) {
                out.push(a.slice(i, i += size));
            }
            out.push(a.slice(size * n))

        }

        return out;
    }


    ///////////////////////



</script>


