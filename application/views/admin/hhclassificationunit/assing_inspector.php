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

                        <?php

                        if ($this->session->flashdata("success") !== FALSE) {
                            echo "<div  class='alert alert-success col-md-4 col-md-offset-4'>" . $this->session->flashdata("success") . "</div>";
                        }

                        if (isset($response) && $response == "error" && isset($msg) && $msg !="") {
                            echo "<div class= 'alert alert-danger col-md-4 col-md-offset-4 ' >" . $msg . "</div>";
                        }
                        ?>
                        <div class="col-md-12 column">

                            <form role="form" id="submit_form" name="submit_form"  class="form-horizontal" method="post" action="<?php echo base_url()?>admin/Hhclassification/assignInspector/<?php echo (isset($id))?$id:"0"?>/<?php echo (isset($type_opt))?$type_opt:"t"?>"  >
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>


                                <div class="form-group form_listing">


                                <!--  <input type="hidden" name="list_id" id="list_id" value="<?php //echo isset($list_id)?$list_id:""?>"> -->
                                
                                <input type="hidden" name="record_id" id="record_id" value="<?php echo isset($id)?$id:""?>">
                                <input type="hidden" name="unit_ins_type" id="unit_ins_type" value="<?php echo isset($unit_ins_type)?$unit_ins_type:""?>">
                                <input type="hidden" name="company_id" id="company_id" value="<?php echo isset($establishment["id"])?$establishment["id"]:""?>">
                                <input type="hidden" name="entityType" id="entityType" value="establishment">


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('license_number')?></label>
                                        <div class="col-sm-4  ">
                                            <input type="text" id="entityName" name="entityName" class="form-control"  disabled value="<?php echo (isset($establishment["license_info"]))?$establishment["license_info"]:"" ?>">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('est_name')?></label>
                                        <div class="col-sm-4  ">
                                            <input type="text" id="entityName" name="entityName" class="form-control"  disabled value="<?php echo ($site_lang=="english")?$establishment["company_name"]:$establishment["company_name_arabic"] ?>">
                                         </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('hh_record_id')?></label>
                                        <div class="col-sm-4  ">
                                            <input type="text" id="record_id" name="record_id" class="form-control"  disabled value="<?php echo (isset($record_id))?$record_id:"" ?>">
                                        </div>
                                    </div>
                                    <?php
                                    if(isset($unit_ins_type) && $unit_ins_type== "classification_unit")
                                    {
                                        ?>
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label" for="form_type"><?php echo lang('unitType')?></label>
                                            <div class="col-sm-4  ">
                                                <input type="text" id="unitType"  name="unitType" class="form-control"  disabled value="<?php echo (isset($unitType))?$unitType:"" ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label" for="form_type"><?php echo lang('classification')?></label>
                                            <div class="col-sm-4  ">
                                                <input type="text" id="classification"  name="classification" class="form-control"  disabled value="<?php echo (isset($classification))?$classification:"" ?>">
                                            </div>
                                        </div>
                                        <?php
                                    }
                                    ?>



                                    <hr>
                                    <div class="form-group">
                                        <div class="col-sm-1"></div>

                                        <div class="col-sm-11">
                                            <h3><?php echo lang("task_details")?></h3>

                                        </div>

                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_shift')?></label>
                                        <div class="col-sm-4">
                                            <?php
                                            if(isset($groups) && is_array($groups))
                                            {
                                                foreach($groups as $group)
                                                {
                                                    ?><label class="checkbox-inline"><input type="checkbox"   value="<?php echo $group['id']?>" class="ins_shift"   checked data-type="task"> <?php echo $group['group_name']?></label><?php
                                                }
                                            }

                                            ?>
                                        </div>
                                    </div>
                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_ins_name')?></label>
                                        <div class="col-sm-4">
                                            <select name="inspector_id" id="inspector_id" class="form-control inspectors_dropdown">
                                                <option value=""><?php echo lang('label_t_sel_ins')?></option>
                                                <?php
                                                if(isset($inspectors) && is_array($inspectors))
                                                {
                                                    foreach($inspectors as $inspector)
                                                    {
                                                        if(isset($task_inspector["inspectorID"]) && $task_inspector["inspectorID"] == $inspector["id"])
                                                        {
                                                            ?>
                                                            <option value="<?php echo $inspector['id']?>" selected ="selected"><?php echo $inspector['name']?> </option>
                                                            <?php 
                                                        }else {
                                                            ?>
                                                            <option value="<?php echo $inspector['id']?>"><?php echo $inspector['name']?> </option>
                                                            <?php 
                                                        }
                                                    }
                                                }

                                                ?>

                                            </select>
                                        </div>


                                        <div class="col-sm-3">
                                            <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate shift-loader   hidden spin"></span>
                                            <a href="#" class="btn btn-success btn-outline add_co_btn" ><i class="fa fa-plus"></i> <?php echo lang('label_t_add_co_ins')?></a>
                                            <a href="#" class="btn btn-danger btn-outline remove_co_btn hidden" ><i class="fa fa-minus"></i> <?php echo lang('label_t_remove_co_ins')?></a>

                                        </div>

                                    </div>
                                    <div class="form-group co_ins_container hidden">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_task_aud_name')?></label>
                                        <div class="col-sm-4">
                                            <input class="ajax-co-inspector-filter" name="coinspector"  >
                                            <!--<select name="coinspector[]" id="coinspector"  multiple>

                                                <?php
                                            /*                                                foreach($inspectors as $inspector)
                                                                                            {
                                                                                                */?>
                                                    <option value="<?php /*echo $inspector['id']*/?>"><?php /*echo $inspector['name']*/?> </option>
                                                    <?php
                                            /*                                                }
                                                                                            */?>

                                            </select>-->
                                        </div>
                                    </div>
                                    <div class="divider"></div>



                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_type')?></label>
                                        <div class="col-sm-4">
                                            <select id="inspection_type_id" name="inspection_type_id" class="form-control ">

                                                <?php
                                                if(isset($inspection_types) && is_array($inspection_types))
                                                {
                                                    foreach($inspection_types as $inspection_type)
                                                    {
                                                        if(isset($task_data["inspection_type_id"]) && $task_data["inspection_type_id"] == $inspection_type["id"])
                                                        {
                                                            ?>
                                                        <option value="<?php echo $inspection_type['id']?>" ><?php echo $inspection_type['ins_type_name']?> </option>
                                                        <?php
                                                        }else
                                                        {
                                                            ?>
                                                        <option value="<?php echo $inspection_type['id']?>" ><?php echo $inspection_type['ins_type_name']?> </option>
                                                        <?php
                                                        }
                                                        
                                                    }
                                                }

                                                ?>

                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label"  for="form_type"><?php echo lang('label_t_priority') ?></label>

                                        <div class="col-sm-4">

                                            <select name="priority" id="priority" class="form-control">

                                                <option value="1"><?php echo lang('label_t_low') ?></option>
                                                <option value="2"><?php echo lang('label_t_medium') ?></option>
                                                <option value="3"><?php echo lang('label_t_high') ?></option>

                                            </select>


                                        </div>
                                    </div>



                                    <div class="divider"></div>
                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_s_date')?></label>
                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker6'>
                                                <input type='text' class="form-control task_date_range" autocomplete="off" id="start_date_time" name="start_date_time"  value="<?php echo (isset($task_data["start_date_time"]) && $task_data["start_date_time"] != "")?   date('Y-m-d h A', strtotime($task_data["start_date_time"])):date('Y-m-d h A', time()) ?>"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>

                                            <!--<input type="text" name="start_date_time" id="start_date_time" value="" class="form-control date_time_txt">-->
                                        </div>
                                    </div>
                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_due_date')?></label>
                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker7'>
                                                <input type='text' class="form-control task_date_range" autocomplete="off" id="due_date" name="due_date"  value="<?php echo (isset($task_data["due_date"]) && $task_data["due_date"] != "")?   date('Y-m-d h A', strtotime($task_data["due_date"])):date('Y-m-d h A', time()) ?>"/>
                                                <span class="input-group-addon">
                                                    <span class="glyphicon glyphicon-calendar"></span>
                                                </span>
                                            </div>
                                            <!--<input type="text" name="due_date" id="due_date" value="" class="form-control date_time_txt">-->
                                        </div>
                                        <div class="col-sm-4 date_availabity_msg"></div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_notes')?></label>
                                        <div class="col-sm-4">
                                            <textarea name="task_notes" id="task_notes" class="form-control"><?php echo (isset($task_data["task_notes"]) && $task_data["task_notes"]!= "")? $task_data["task_notes"]:""?></textarea>
                                        </div>
                                    </div>




                                    <hr>


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-4">
                                           <input type="hidden" name="taskId"  id="taskId" value="<?php echo (isset($task_data["id"]) && $task_data["id"]!= "")? $task_data["id"]:""?>">
                                            <input type="submit" class="btn btn-primary pull-right" name="" id="save" value="<?php echo lang('label_save')?>">

                                        </div>
                                        <!--<span id="shift_error"  class="hidden" style="color:#a94442;"></span>-->
                                    </div>



                                </div>
                                <?php echo form_close()?>
                                <!-- </form>-->

                        </div>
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





<script type="text/javascript">


    $(document).ready(function() {


        $('.select2').select2();

        $('.add_co_btn').bind("click", function () {
            $('.co_ins_container').removeClass("hidden");
            $(this).addClass("hidden");
            $(".remove_co_btn").removeClass("hidden")
        });

        $('.remove_co_btn').bind("click", function () {
            $(".ajax-co-inspector-filter").select2("val", "");
            $('.co_ins_container').addClass("hidden");
            $(this).addClass("hidden");
            $(".add_co_btn").removeClass("hidden")
            checkForInspectorAvailability();
        })



        $('.ins_shift').each(function(){
            if($(this).is(":checked"))
            {
                shift_ids+=$(this).val()+",";
            }
        })
        shift_ids = shift_ids.substring(0, shift_ids.length - 1);


        $('#coinspector').select2();


        $('.ajax-co-inspector-filter').select2({
            placeholder: "Select Co-Inspector",
            allowClear: true,
            multiple:true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/inspector/getInspectorsByShift/",
                dataType: 'json',
                quietMillis: 100,
                data: function (term) {
                    return {
                        query: term,
                        id: $('#inspector_id').val(),
                        shift_ids: shift_ids,
                        csrf_dtcm_token:csrf_token
                    };
                },
                results: function (data) {

                    var results = [];
                    $.each(data.data, function(index, item){
                        results.push({
                            id: item.id,
                            text: item.first_name
                        });
                    });
                    return {
                        results: results
                    };


                }
            }
        });

        $('.ajax-co-inspector-filter').on("change.select2", function(e) {
            checkForInspectorAvailability();
        });

        $(".task_date_range").bind("change, blur", function () {
            checkForInspectorAvailability();
        })

        $("#inspector_id").bind("change", function () {
            checkForInspectorAvailability();
        })




        $('#datetimepicker6').datetimepicker({ format:'YYYY-MM-DD h A'});
        $('#datetimepicker7').datetimepicker({
            format:'YYYY-MM-DD h A',
            useCurrent: false //Important! See issue #1075
        });

        $('#datetimepicker7').data("DateTimePicker").minDate('<?php echo date('Y-m-d H:i A', (time()+3600))?>');
        $('#datetimepicker6').data("DateTimePicker").minDate('<?php echo date('Y-m-d H:i A', time())?>');

        $("#datetimepicker6").on("dp.change", function (e) {
            $('#submit_form').formValidation('revalidateField', 'start_date_time');
            var d  = new Date(e.date);
            d.setHours(d.getHours()+1);

            $('#datetimepicker7').data("DateTimePicker").minDate(d);
        });

        $("#datetimepicker7").on("dp.change", function (e) {
            $('#submit_form').formValidation('revalidateField', 'due_date');
            $('#datetimepicker6').data("DateTimePicker").maxDate(e.date);
        });





        $('#submit_form').formValidation({

            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                <?php 
                if(!isset($task_inspector["inspectorID"]))
                {
                    ?>
                     inspector_id: {
                        row: '.col-sm-4',
                        validators: {
                            notEmpty: {
                                message: '<?php echo lang("label_t_v1")?>'
                            }
                        }
                    },
                    <?php
                }
                ?>
                category_id: {
                    row: '.col-sm-4',
                    validators: {
                        notEmpty: {
                            message: '<?php echo lang("label_t_v2")?>'
                        }
                    }
                },
                start_date_time: {
                    row: '.col-sm-4',
                    excluded: false,
                    validators: {
                        notEmpty: {
                            message: '<?php echo lang("label_t_v3")?>'
                        },
                    }
                },
                due_date: {
                    row: '.col-sm-4',
                    excluded: false,
                    validators: {
                        notEmpty: {
                            message: '<?php echo lang("label_t_v4")?>'
                        },
                    }
                }




            }
        })

    });
</script>