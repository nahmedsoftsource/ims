<?php

$poolID = "";
$pool_title = "";
$cycle_duration= "";
$booked_task_released_days = "";
$pool_start_date= "";
$pool_expire_date = "";
$start_date_disable="";
$pool_start = "";
$pool_end = "";
$pool_activity_codes = array();



if( isset($pool["id"]) &&  isset($pool["activity_codes"]) )
{
    $poolID =  $pool["id"];
    $pool_title = $pool["pool_title"];
    $cycle_duration =  $pool["cycle_duration"];
    $pool_start_date =  ($pool["pool_start_date"]!="")?$pool["pool_start_date"]:$pool["start_date"];
    if( strtotime(date("Y-m-d", time())) >= strtotime($pool_start_date)){
        $start_date_disable = 'readonly="readonly"';
    }
    $pool_expire_date =  ($pool["pool_expire_date"]!="")?$pool["pool_expire_date"]:$pool["end_date"];
    $booked_task_released_days =  $pool["booked_task_released"];
    if(is_array($pool["activity_codes"]) && count($pool["activity_codes"])>0)
    {
        foreach ($pool["activity_codes"] as $ac)
        {
            $pool_activity_codes[] = $ac["id"];
        }

    }
   // $pool_activity_codes =  explode(",", $pool["activity_codes"]);
}



?>
<style>
    .modal-dialog{
        /*width:75% !important;*/
    }

    .date_availabity_msg{
        color: red;
        padding-left: 0px;
    }
    .badge{
        background-color: #337ab7;
    }

    .selected_ac {
        line-height: 25px;
    }
</style>
<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_pool_heading')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">

                    </div>
                    <br clear="all">

                    <div class="row clearfix">
                        <div class="col-md-12 column">

                            <div  class='alert alert-success col-md-6 col-md-push-3 hidden pool-success-msg'>Pool generated successfully</div>
                            <br clear="all">

                            <form role="form" id="submit_form" name="submit_form"  class="form-horizontal" method="post" >
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>

                                <div class="form-group form_listing">



                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('pooll_title')?></label>
                                        <div class="col-sm-4">
                                           <input type="text" name="pool_title" id="pool_title"   class="form-control" value="<?php echo $pool_title?>"/>
                                        </div>
                                     </div>

                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_c_cycle_duration')?></label>
                                        <div class="col-sm-4">
                                           <input type="text" name="cycle_duration" id="cycle_duration" min="1" max="365"  class="form-control" value="<?php echo $cycle_duration?>"/>
                                        </div>
                                     </div>

                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_pool_start_date')?></label>
                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker6'>
                                                <input type='text' class="form-control pool_date_range" id="pool_start_date" name="pool_start_date"  value="<?php echo $pool_start_date?>" <?php echo $start_date_disable?>/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>

                                            </div>
                                    </div>
                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_pool_expire_date')?></label>
                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker7'>
                                                <input type='text' class="form-control pool_date_range" id="pool_expire_date" name="pool_expire_date" value="<?php echo $pool_expire_date?>" />
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>
                                            </div>
                                        <div class="col-sm-4 date_availabity_msg"></div>
                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-4">
                                            <input type='text' class="form-control" id="search_activity_code"  value="" placeholder="<?php echo lang('nav_task_enter_activitycode')?>"  onkeyup="filter(this)"/>
                                        </div>
                                        <div class="col-sm-2">
                                            <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate ac-loader hidden spin"></span>

                                        </div>

                                        <small class="help-block text-danger activity-code-error hidden"  style="color:#a94442">Atleast select one activity code</small>




                                    </div>

                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('nav_task_activitycode')?></label>
                                        <div class="col-sm-8 ">
                                            <div class="form-group custom_establishment " style="max-height: 300px !important; margin-left: 0px !important;">
                                                <ul class="list-unstyled activity_codes_container" id="fromList">
                                                    <?php
                                                    foreach($activity_codes as $activity_code)
                                                    {
                                                        if(in_array($activity_code["id"], $pool_activity_codes)){
                                                            continue;
                                                        }

                                                        ?>
                                                        <li class="item">
                                                            <div class="checkbox checkbox-primary">
                                                                <input id="<?php echo $activity_code['id']?>"    type="checkbox" value="<?php echo $activity_code['id']?>"  data-id="<?php echo $activity_code['id']?>" data-title="<?php echo $activity_code['activity_code']."    ".$activity_code['activity_name']?>" class="activity_code_btn"  >

                                                                <label for="<?php echo $activity_code['id']?>">
                                                                    <?php echo $activity_code['activity_code']."    ".$activity_code['activity_name']?>
                                                                </label>
                                                                <span class="badge" id="bage<?php echo $activity_code["id"]?>">0</span>

                                                            </div>
                                                        </li>
                                                        <?php
                                                    }
                                                    ?>


                                                </ul>
                                            </div>
                                            <div class="col-sm-7 text-danger show-total-tasks"></div>
                                            <div class="col-sm-4 text-primary ">Task Limit (37000)</div>
                                        </div>



                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('nav_task_sel_activitycode')?></label>
                                        <div class="col-sm-8 ">
                                            <div class="form-group custom_establishment " style="max-height: 300px !important; margin-left: 0px !important;">
                                                <ul class="list-unstyled sel_activity_codes_container selected_ac">
                                                    <?php
                                                    if(isset($pool["activity_codes"]) && count($pool["activity_codes"])>0)
                                                    {


                                                        foreach($pool["activity_codes"] as $sac)
                                                        {
                                                            ?>
                                                            <li class="item" data-i="<?php echo $sac["id"]?>">
                                                                <a href="#" class="remove_ac_btn" data-id="<?php echo $sac["id"]?>" data-title="<?php echo $sac['activity_code']."    ".$sac['activity_name']?>"><i class="fa fa-times"></i></a>
                                                                <?php echo $sac['activity_code']."    ".$sac['activity_name']?>
                                                                <span class="badge " id="bage<?php echo $sac["id"]?>">0</span>
                                                                <input type="hidden" name="activity_codes[]" value="<?php echo $sac["id"]?>">

                                                            </li>
                                                            <?php
                                                        }
                                                    }
                                                    ?>


                                                </ul>
                                            </div>

                                        </div>



                                    </div>





                                    <div class="form-group required">
                                    <label class="col-sm-4 control-label"  for="form_type"><?php echo lang('label_c_release') ?></label>

                                    <div class="col-sm-2">

                                        <select name="booked_task_released_days" id="booked_task_released_days" class="form-control">
                                            <?php
                                            for($a = 1 ; $a <= 30 ; $a++)
                                            {
                                                ?>
                                                <option value="<?php echo $a?>" <?php if($booked_task_released_days==$a){ echo "selected"; }?>><?php echo ($a < 9)?'0'.$a:$a;?></option>
                                            <?php } ?>
                                        </select>


                                     </div>
                                     </div>


                                    <!--<div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_pool_est_name')*/?></label>
                                        <div class="col-sm-4">
                                            <input type="text" id="company_name" value="" class="form-control search_company_by_name" placeholder="<?php /*echo lang("label_pool_est_search")*/?>">
                                        </div>

                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php /*echo lang('label_pool_est_select')*/?></label>
                                        <div class="col-sm-8 custom_establishment_container">
                                            <div class="form-group custom_establishment searched_establishment">

                                                <ul class="list-unstyled selected_establishment">

                                                </ul>



                                            </div>

                                            <div class="form-group custom_establishment picked_establishment_container hidden" >
                                                <ul class="list-unstyled picked_establishment">

                                                </ul>

                                            </div>


                                        </div>
                                    </div>
-->







                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="hidden" name="pool_cycle_duration" id="pool_cycle_duration" value="<?php echo $cycle_duration?>">
                                            <input type="hidden"  name="pool_booked_task_duration" id="pool_booked_task_duration" value="<?php echo $booked_task_released_days?>">
                                            <input type="hidden" id="total_tasks_created" value="">

                                            <!--<a href="#" class="btn btn-primary submit-task-pool-btn"><span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin pool-generate"></span> <?php /*echo lang('label_c_generate_pool')*/?></a>
                                            -->
                                            <input type="hidden" name="poolID" value="<?php echo $poolID?>">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="generate_pool_btn" value="<?php echo lang('label_c_generate_pool')?>">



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
        <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->

</div>



<script type="text/javascript">

    var selectedActivityCodes = {};
    var newSelectedActivityCodes = {};

    <?php

        if(is_array($pool_activity_codes) && count($pool_activity_codes) >0)
        {
            foreach($pool_activity_codes as $ac)
            {
              ?> selectedActivityCodes[<?php echo $ac?>] = <?php echo $ac?>;<?php
            }
        }
    ?>



    $(document).ready(function() {



        $('#datetimepicker6').datetimepicker({ format:'YYYY-MM-DD'});
        $('#datetimepicker7').datetimepicker({
            format:'YYYY-MM-DD',
            useCurrent: false //Important! See issue #1075
        });

        $('#datetimepicker7').data("DateTimePicker").minDate('<?php echo date('Y-m-d', (time()))?>');

        <?php if($start_date_disable==""){?>
        $('#datetimepicker6').data("DateTimePicker").minDate('<?php echo date('Y-m-d', time())?>');
        <?php } ?>
        $("#datetimepicker6").on("dp.change", function (e) {
            $('#submit_form').formValidation('revalidateField', 'pool_start_date');


            var d  = new Date(e.date);
           // d.setHours(d.getHours()+1);

            $('#datetimepicker7').data("DateTimePicker").minDate(d);
        });
        $("#datetimepicker7").on("dp.change", function (e) {
            $('#submit_form').formValidation('revalidateField', 'pool_expire_date');
            $('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
        });





        getAllActivityCodesAndEstCount();


        $('#submit_form').formValidation({
            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {

                cycle_duration: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Pool cycle duration is required'
                        },
                        stringLength: {
                            min: 1,
                            max: 365,
                            message: 'Cycle duration should be greater than 1  and less than 365'
                        },
                        regexp: {
                            regexp: /^[0-9]+$/,
                            message: 'Cycle duration should be numeric'
                        }
                    }
                },
                pool_start_date: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Pool start date is required'
                        }
                    }
                },
                pool_title: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Pool title in required'
                        }
                    }
                },
                pool_expire_date: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: 'Pool expire date is required'
                        }
                    }
                }

            }
        }).on('err.form.fv', function(e) {

            var act_count = $('ul.selected_ac li').length;

            if(act_count ==0)
            {
                $(".show-total-tasks").html("Activity code is required");
                e.preventDefault();
            }

        }).on('success.form.fv', function (e) {


            var act_count = $('ul.selected_ac li').length;
            if(act_count  > 0)
            {

                if($("#pool_cycle_duration").val()!="" &&  $("#pool_cycle_duration").val() !=  $("#cycle_duration").val())
                {

                    bootbox.confirm({
                        title: "Confirm pool cycle duration",
                        message: "Current pool cycle duration will be changed, are you sure wants to update?",
                        buttons: {
                            'cancel': {
                                label: "Cancel",
                                className: 'btn-default'
                            },
                            'confirm': {
                                label:  "Proceed",
                                className: 'btn-danger'
                            }
                        },
                        callback: function(result) {
                            if(result){
                                savePoolSetting();
                            }

                        }
                    });

                }
                else  if($("#pool_booked_task_duration").val()!="" &&  $("#pool_booked_task_duration").val() !=  $("#booked_task_released_days").val())
                {
                    bootbox.confirm({
                        title: "Confirm pool booked release duration",
                        message: "Current pool booked release day(s) will be changed, are you sure wants to update?",
                        buttons: {
                            'cancel': {
                                label: "Cancel",
                                className: 'btn-default'
                            },
                            'confirm': {
                                label:  "Proceed",
                                className: 'btn-danger'
                            }
                        },
                        callback: function(result) {
                            if(result){
                                savePoolSetting();
                            }

                        }
                    });

                }
                else{
                    savePoolSetting();
                }

                //savePoolSetting();

            }else{

                $(".show-total-tasks").html("Activity code is required");
               /* e.preventDefault();

                bootbox.confirm({
                    title: "Confirm pool reset",
                    message: "No activity code is selected, pool will be reset. Are you sure wants to reset pool?",
                    buttons: {
                        'cancel': {
                            label: "Cancel",
                            className: 'btn-default'
                        },
                        'confirm': {
                            label:  "Proceed",
                            className: 'btn-danger'
                        }
                    },
                    callback: function(result) {
                        if(result){
                            savePoolSetting();
                        }

                    }
                });*/

            }

            $('#generate_pool_btn').removeClass("disabled");
            $('#generate_pool_btn').attr("disabled", false);
            e.preventDefault();


        });


        $('.submit-task-pool-btn').bind('click', function () {

        })

        $('.remove_ac_btn').bind("click", function () {
            removeAC($(this));
        })

        
        
        $('.activity_code_btn').bind('click', function () {
            addACC($(this));
        })

        $('.search_company_by_name').bind('keyup keypress change', function () {
            searchCompanyByNameForPool($(this).val())
        })
     });
    
    function addACC(obj) {

        var totalselectedTasks = getTotalTaskCounts();

        var parent_obj = $(obj).parent().parent();
        var id= $(obj).data("id");
        var title = $(obj).data("title");
        var total_est_count = parseInt($("#bage"+id).html());

       if((totalselectedTasks+total_est_count) > 37000 )
       {
           var box = bootbox.alert("Can't create more than 37000 tasks");
           $(obj).prop("checked", false);
           setTimeout(function() {
               // be careful not to call box.hide() here, which will invoke jQuery's hide method
               box.modal('hide');
           }, 3000);

       }else{

           if(!selectedActivityCodes[id]){
               newSelectedActivityCodes[id] = total_est_count;
           }

           var content = '<li class="item" data-id = "'+id+'">'
               +'<a href="#" class="remove_ac_btn" data-id="'+id+'" data-title="'+title+'"><i class="fa fa-times"></i></a>' +title+
               ' <span class="badge " id="bage'+id+'">'+total_est_count+'</span>' +
               '<input type="hidden" name="activity_codes[]" value="'+id+'">'
               +' </li>'

           if($(".selected_ac").find("[data-id='"+id+"']").length ==0){
               $('.sel_activity_codes_container').append(content);
           }


           setTimeout(function () {
               $(parent_obj).remove();
           }, 500)
           avoid_hash();


           $('.remove_ac_btn').unbind();
           $('.remove_ac_btn').bind("click", function () {
               removeAC($(this));
           })

           showToBeGeneratedTasks();
           avoid_hash();
       }





        /* if($(this).is(":checked") && !selectedActivityCodes[id])
         {
         countNoOfEstablishmentsWithActivityCode(id);
         }
         else
         {
         if(newSelectedActivityCodes[id])
         {
         delete newSelectedActivityCodes[id];
         showToBeGeneratedTasks();
         }
         }*/
    }
    function removeAC(obj) {

        var id = $(obj).data("id");
        var title = $(obj).data("title");
        var est_count = $("#bage"+id).html();
        var content = '<li class="item">'



        +'<div class="checkbox checkbox-primary">'
            +'<input id="'+id+'"    type="checkbox" value="'+id+'"  data-id="'+id+'" data-title="'+title+'" class="activity_code_btn">'
            +'<label for="'+id+'">'+title+'</label>'
            +' <span class="badge" id="bage'+id+'">'+est_count+'</span>'
            +'</div>'
            +'</li>'

        $('.activity_codes_container').append(content);

        $(obj).parent().remove();

        $('.activity_code_btn').unbind();
        $('.activity_code_btn').bind('click', function () {
            addACC($(this));
        });

        if( newSelectedActivityCodes[id])
        {
            delete newSelectedActivityCodes[id];
        }
        showToBeGeneratedTasks();

        avoid_hash();
    }
    function showToBeGeneratedTasks()
    {
        var totalTasks = 0;
        $.each(newSelectedActivityCodes, function (index, value) {
             totalTasks += parseInt(value)
        });
        $('.show-total-tasks').html('Total tasks <span class="total_tasks_counter">'+totalTasks+'</span>');


    }

    function getTotalTaskCounts()
    {
        var totalTaskstobeCreated = 0;
        $.each(newSelectedActivityCodes, function (index, value) {
            totalTaskstobeCreated += parseInt(value)
        });
        return totalTaskstobeCreated;


    }
    
    

    function filter(element) {
        var value = $(element).val();
        $("#fromList li").each(function() {
            if ($(this).text().search(new RegExp(value, "i")) > -1) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }



</script>