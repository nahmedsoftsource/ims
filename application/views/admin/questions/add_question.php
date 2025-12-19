<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_cl_add')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <?php echo lang('label_cl_add')?>
                    </div>
                    <br clear="all">

                    <div class="row clearfix">
                        <div class="col-md-12 column">

                            <?php
                            if ($this->session->flashdata("success") !== FALSE) {

                                $id = $this->session->flashdata("id")
                                ?>
                                <div class="col-sm-2"></div>
                                <div
                                    class="alert alert-success col-lg-4"><?php echo $this->session->flashdata("success"); ?>
                                    <a href="<?php echo base_url() ?>admin/question/assign_list_to_inspector/<?php echo $id ?>"
                                       class="alert-link">click</a> here to add Inspector

                                </div>
                                <br clear="all"/>
                            <?php
                            }

                            if (isset($response) && $response == "error") {
                                ?>
                                <div class='alert alert-danger '><?php echo $msg; ?> </div>
                            <?php
                            }
                            ?>

                            <form role="form" id="questions_form" name="questions_form" class="form-horizontal"
                                  method="post"
                                  action="<?php echo base_url() ?>admin/question/add_question">

                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                                <div class="form-group form_listing">

                                    <div class="form-group">

                                        <label class="col-sm-2 control-label"><?php echo lang('label_il_heading')?></label>

                                        <div class="col-sm-4">
                                            <select name="list_id" id="list_id" class="form-control">
                                                <option value=""><?php echo lang('label_cl_select_list')?></option>
                                                <?php
                                                $list_id = "";

                                                if (isset($list_data['id']))
                                                    $list_id = $list_data['id'];
                                                foreach ($list as $questionar) {
                                                    ?>
                                                    <option
                                                    value="<?php echo $questionar['id'] ?>" <?php if ($questionar['id'] == $list_id) {
                                                        echo "selected";
                                                    } ?>><?php echo $questionar['list_title'] ?></option><?php
                                                }
                                                ?>
                                            </select>
                                        </div>


                                    </div>
                                    <div class="form_elements">
                                        <div class="form-group question_txt">
                                            <label class="col-sm-2 control-label"><?php echo lang('label_cl_question')?></label>

                                            <div class="col-sm-7">
                                                <textarea name="question[0][title]"
                                                          class="form-control question_desc"></textarea>
                                            </div>

                                            <div class="col-sm-2">
                                                <a href="#" class="btn btn-success add_question"><?php echo lang('label_cl_add_more_quest')?></a>
                                                <a href="#" class="btn btn-danger remove_question hide"><?php echo lang('label_remove')?></a>
                                            </div>


                                        </div>
                                        <div class="test">
                                        <div class="form-group main_form">
                                            <label class="col-sm-2 control-label"><?php echo lang('label_cl_option')?></label>


                                            <div class="col-sm-2 q_type_class">
                                                <select class="form-control ele_type q_type"
                                                        name="question[0][type][][title]" data-counter="0">
                                                    <option value="">Select Type</option>
                                                    <option value="radio">Radio Button</option>
                                                    <option value="drop_down">Drop Down</option>
                                                    <option value="warning">Warning</option>
                                                <!--    <option value="request_to_attend">Request to Attend</option>
                                                    <option value="flag">True/False</option>-->

                                                </select>

                                                <div class="field_popup">
                                                    <div class="close_btn_bar">
                                                        <a href="#" class="close_pop">X</a>
                                                    </div>
                                                    <div class="inner">
                                                        <div class="field_cont">
                                                           <!-- <input type="text" name="question[0][inner][][label]" class="field q_inner_label"
                                                                   placeholder="Label">-->
                                                            <input type="text" name="question[0][type][][value]"
                                                                   class="field q_inner_value"
                                                                   placeholder="Value">
                                                            <select class="field select_bx q_inner_select"
                                                                    name="question[0][type][][select]">
                                                                <option value="">Is Selected</option>
                                                                <option value="1">Yes</option>
                                                                <option value="0">No</option>
                                                            </select>
                                                            <select class="field select_bx q_inner_violation"
                                                                    name="question[0][type][][violation]">
                                                                <option value="">Violation Code</option>
                                                                <?php
                                                                foreach($violations as $violation)
                                                                {
                                                                    ?><option value="<?php echo $violation['id']?>"><?php echo $violation['violation_name']?></option> <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                        <a href="#"
                                                           class="btn btn-default flt_right extra_add_btn">+</a>
                                                        <a href="#"
                                                           class="btn btn-default flt_right extra_remove_btn hide">-</a>

                                                    </div>
                                                    <div class="inner_outer">
                                                        <select class="field flag_violation_id" >
                                                            <option value="">Violation Code</option>
                                                            <?php
                                                            foreach($violations as $violation)
                                                            {
                                                                ?><option value="<?php echo $violation['id']?>"><?php echo $violation['violation_name']?></option> <?php
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="flag_violation_code[]" class="violation_flag">


                                            </div>

                                            <div class="col-sm-2">
                                                <input type="text" class="form-control q_label" name="question[0][label][]" placeholder="Title">
                                            </div>

                                            <!--<div class="col-sm-2 required_flag ">
                                                <select class="form-control q_req" name="question[0][req][]">
                                                    <option value="">Required</option>
                                                    <option value="1">Yes</option>
                                                    <option value="0">No</option>
                                                </select>
                                            </div>-->
                                            <div class="extra_option_container"></div>



                                            <div class="col-sm-2">
                                                <a href="#" class="btn btn-default add_field">+</a>
                                                <a href="#" class="btn btn-default remove_field hide">-</a>
                                            </div>
                                        </div>
                                        </div>
                                    </div>

                                    <div class="form-group final_btn">
                                        <label class="col-sm-2 control-label" for="form_type"></label>

                                        <div class="col-sm-2">
                                            <input type="button" class="btn btn-primary  generate-form"
                                                   name="" id="save" value="<?php echo lang('label_save')?>">

                                        </div>
                                    </div>
                                    <div class="form-group success_msg hidden">
                                        <label class="col-sm-2 control-label" for="form_type"></label>

                                        <div class="col-sm-6 alert alert-success">
                                            Questions added successfully into list
                                            <!--<a href="<?php /*echo base_url() */?>admin/question/assign_list_to_inspector/<?php /*echo $list_id */?>"
                                               class="alert-link">click</a> here to assign to inspector-->
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>


                    <div class="row clearfix">
                        <div class="col-md-12 column">

                        <div class="panel-body">
                            <div class="panel-group" id="accordion">
                                             <?php


                                             $notes = array();
                                             foreach($data as $key=>$question)
                                             {


                                             ?>

                                             <div class="panel panel-default">
                                                 <div class="panel-heading"  >
                                                     <h4 class="panel-title">
                                                         <a data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $key?>">
                                                             <span class="glyphicon glyphicon-plus"></span>
                                                             <?php echo  $question['question_desc']?>

                                                         </a>
                                                     </h4>
                                                 </div>
                                                 <div id="collapse<?php echo $key?>" class="panel-collapse collapse">
                                                     <div class="panel-body">
                                                         <?php
                                                         $options = $question['options'];
                                                         if(is_array($options) && count($options)>0)
                                                         {
                                                             $okey =0;
                                                             foreach($options as  $okey =>$option)
                                                             {

                                                                 $input = '';
                                                                  $required = "";

                                                                 if($option['is_required']==1)
                                                                     $required = "required";

                                                                 $input_type = $option['option_type'];
                                                                 if ($input_type == 'warning') {
                                                                     $input = '<select class="form-control"><option>Select Warning</option><option value="one week">One Week</option>
                                                                     <option value="Two Weeks">Two Weeks</option><option value="Three Weeks">Three Weeks</option>
                                                                     <option value="Four Weeks">Four Weeks</option></select>';
                                                                 } else if ($input_type == 'request_to_attend') {
                                                                     $input = '<input type="text" class="form-control" name="' . $option['description'] . '"  ' . $required . ' value="' . $option['option_label'] . '"  placeholder="Request to Attend">';
                                                                 }else if ($input_type == 'text') {
                                                                     $input = '<input type="text" class="form-control" name="'.$option['description'].'"  '.$required.' >';
                                                                 }
                                                                 else if ($input_type == 'password') {
                                                                     $input = '<input type="password" class="form-control" name="'.$option['description'].'"  '.$required.'>';
                                                                 } else if ($input_type == 'textarea') {
                                                                     $input = '<textarea class="form-control" name="'.$option['description'].'"  '.$required.'></textarea>';
                                                                  }
                                                                  else if ($input_type == 'time') {
                                                                     $input = '<input type="text" class="form-control time_txt" '.$required.' name="'.$option['description'].'" >';
                                                                 } else if ($input_type == 'date') {
                                                                     $input = '<input type="text" class="form-control date_txt"  '.$required.' name="'.$option['description'].'">';
                                                                 }
                                                                 else if ($input_type == 'checkbox') {
                                                                     $extra_elements = $option['extra_options'];
                                                                     $input = '';
                                                                     if (is_array($extra_elements) && count($extra_elements) > 0) {
                                                                         foreach ($extra_elements as $element) {

                                                                             $tooltip = '';
                                                                             if ($element['valication_code'] != "") {
                                                                                 $tooltip = ' data-toggle="tooltip" title="' . $element['valication_code'] . '"';
                                                                             }

                                                                             $is_selected = '';

                                                                             if($element['is_selected']==1)
                                                                                 $is_selected = 'checked = "checked"';
                                                                             $input .= '<label class="checkbox-inline" '.$tooltip.'><input name="checbox[]" type="checkbox" value="' . $element['value'] . '" '.$is_selected.'>' . $element['value'] . '</label>';
                                                                         }
                                                                     }
                                                                 }else if ($input_type == 'radio') {
                                                                     $extra_elements = $option['extra_options'];
                                                                     $input = '';
                                                                     if (is_array($extra_elements) && count($extra_elements) > 0) {
                                                                         foreach ($extra_elements as $element) {
                                                                             $is_selected = "";
                                                                             if ($element['is_selected'] == 1)
                                                                                 $is_selected = 'checked = "checked"';

                                                                             $tooltip = '';
                                                                             if ($element['valication_code'] != "") {
                                                                                 $tooltip = ' data-toggle="tooltip" title="' . $element['valication_code'] . '"';
                                                                             }



                                                                             $input .= '<label class="radio-inline" '.$tooltip.'><input  type="radio" value="' . $element['value'] . '" '.$is_selected.'>' . $element['value']  . '</label>';
                                                                         }
                                                                     }
                                                                 }else if ($input_type == 'drop_down') {
                                                                     $extra_elements = $option['extra_options'];
                                                                     $input = '<select class="form-control"><option>Select Option</option>';

                                                                     if(is_array($extra_elements) && count($extra_elements)>0)
                                                                     {
                                                                         foreach($extra_elements as $element)
                                                                         {
                                                                             $tooltip = '';
                                                                             if ($element['valication_code'] != "") {
                                                                                 $tooltip = ' data-toggle="tooltip" title="' . $element['valication_code'] . '"';
                                                                             }

                                                                             if ($element['is_selected'] == 1)
                                                                                 $is_selected = 'selected = "selected"';

                                                                             $input.='<option '.$tooltip.' value="'.$element['value'].'" '.$is_selected.'>'.$element['value'].'</option>';
                                                                         }
                                                                     }
                                                                     $input.='</select>';
                                                                 }
                                                              ?>
                                                                 <div <?php //echo $opClass?> >

                                                                 <div class="form-group col-xs-12">
                                                                     <label class="col-xs-2 small "><?php echo $option['option_label']?></label>
                                                                     <div class="col-xs-7">
                                                                         <?php echo $input; ?>
                                                                     </div>
                                                                 </div>

                                                                 <hr>
                                                                 </div>

                                                             <?php
                                                             }
                                                         }
                                                         ?>
                                                     </div>
                                                 </div>
                                             </div>
                                             <?php
                                                 }
                                             ?>
                                         </div>
                        </div>

                           <!-- <div class="form-group form_listing live_view">


                                <?php
/*                                foreach($data as $key=>$question)
                                {
                                */?>
                                    <div class="form-group ">
                                        <label class="col-xs-2 control-label">Question#<?php /*echo ($key+1)*/?></label>
                                            <div class="col-xs-10"><?php /*echo  $question['question_desc']*/?> ?</div>
                                    </div>


                                    <?php
/*                                    $options = $question['options'];
                                    if(is_array($options) && count($options)>0)
                                    {
                                        foreach($options as $option)
                                        {

                                            $input = '';
                                             $required = "";

                                            if($option['is_required']==1)
                                                $required = "required";

                                            $input_type = $option['option_type'];
                                            if ($input_type == 'warning') {
                                                $input = '<select class="form-control"><option>Select Warning</option><option value="one week">One Week</option>
                                                <option value="Two Weeks">Two Weeks</option><option value="Three Weeks">Three Weeks</option>
                                                <option value="Four Weeks">Four Weeks</option></select>';
                                            } else if ($input_type == 'request_to_attend') {
                                                $input = '<input type="text" class="form-control" name="' . $option['description'] . '"  ' . $required . ' value="' . $option['option_label'] . '"  placeholder="Request to Attend">';
                                            }else  if ($input_type == 'text') {
                                                $input = '<input type="text" class="form-control" name="'.$option['description'].'"  '.$required.' >';
                                            }
                                            else if ($input_type == 'password') {
                                                $input = '<input type="password" class="form-control" name="'.$option['description'].'"  '.$required.'>';
                                            } else if ($input_type == 'textarea') {
                                                $input = '<textarea class="form-control" name="'.$option['description'].'"  '.$required.'></textarea>';
                                             }
                                             else if ($input_type == 'time') {
                                                $input = '<input type="text" class="form-control time_txt" '.$required.' name="'.$option['description'].'" >';
                                            } else if ($input_type == 'date') {
                                                $input = '<input type="text" class="form-control date_txt"  '.$required.' name="'.$option['description'].'">';
                                            }
                                            else if ($input_type == 'checkbox') {
                                                $extra_elements = $option['extra_options'];
                                                $input = '';
                                                if (is_array($extra_elements) && count($extra_elements) > 0) {
                                                    foreach ($extra_elements as $element) {

                                                        $tooltip = '';
                                                        if($element['valication_code']!="")
                                                        {
                                                            $tooltip = ' data-toggle="tooltip" title="'.$element['valication_code'].'"';
                                                        }

                                                        $is_selected = '';

                                                        if($element['is_selected']==1)
                                                            $is_selected = 'checked = "checked"';
                                                        $input .= '<label class="checkbox-inline"  '.$tooltip.'><input name="checbox[]" type="checkbox"  value="' . $element['value'] . '" '.$is_selected.'>' . $element['value'] . '</label>';
                                                    }
                                                }
                                            }else if ($input_type == 'radio') {
                                                $extra_elements = $option['extra_options'];
                                                $input = '';
                                                if (is_array($extra_elements) && count($extra_elements) > 0) {
                                                    foreach ($extra_elements as $element) {

                                                        $tooltip = '';
                                                        if ($element['valication_code'] != "") {
                                                            $tooltip = ' data-toggle="tooltip" title="' . $element['valication_code'] . '"';
                                                        }


                                                        if ($element['is_selected'] == 1)
                                                            $is_selected = 'checked = "checked"';

                                                        $input .= '<label class="radio-inline" '.$tooltip.'><input  type="radio"  value="' . $element['value'] . '" '.$is_selected.'>' . $element['value']  . '</label>';
                                                    }
                                                }
                                            }else if ($input_type == 'drop_down') {
                                                $extra_elements = $option['extra_options'];
                                                $input = '<select class="form-control">';

                                                if(is_array($extra_elements) && count($extra_elements)>0)
                                                {
                                                    foreach($extra_elements as $element)
                                                    {

                                                        $tooltip = '';
                                                        if ($element['valication_code'] != "") {
                                                            $tooltip = ' data-toggle="tooltip" title="' . $element['valication_code'] . '"';
                                                        }

                                                        if ($element['is_selected'] == 1)
                                                            $is_selected = 'selected = "selected"';

                                                        $input.='<option '.$tooltip.' value="'.$element['value'].'" '.$is_selected.'>'.$element['value'].'</option>';
                                                    }
                                                }
                                                $input.='</select>';
                                            }

                                         */?>
                                            <br clear="all">
                                            <div class="form-group col-xs-12 ">
                                                <label class="col-xs-2 small "><?php /*echo $option['option_label']*/?></label>
                                                <div class="col-xs-7">
                                                    <?php /*echo $input; */?>
                                                </div>
                                            </div>
                                            <br clear="all">

                                            <hr>
                                        <?php
/*                                        }
                                    }
                                    }
                                    */?>


                                </div>-->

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
$(document).ready(function () {
    $('.date_txt').datetimepicker({ format:'YYYY-MM-DD'});
    $('[data-toggle="tooltip"]').tooltip();

     counter = 0;

    $('.generate-form').bind('click', function () {

        if ($('#list_id').val() != "") {
            var question_flag = true;
            $('.question_desc').each(function(){
                if($(this).val()=="")
                {
                    question_flag = false;
                }
            })

            if(question_flag)
            {
                var formdata = $('#questions_form').serialize();
                //formdata+="&csrf_dtcm_token="+csrf_token
                $('.success_msg').addClass('hidden');
                $.ajax({
                    url: base_url + "admin/question/save_questions/",
                    type: "POST",
                    data: {'formdata': formdata, 'csrf_dtcm_token':csrf_token},
                    dataType: "JSON",
                    success: function (data) {
                        if (data.response == "success") {
                            $('.success_msg').removeClass('hidden');
                            $('.success_msg').fadeIn();
                            $('#questions_form')[0].reset();
                            setTimeout(function () {
                               location.reload();
                            }, 1000)
                            //render_question_list($('#list_id').val())
                        }

                    },
                    error: function () {
                    }
                });
            }
            else
            {
                alert('Question description is mandatory!')
            }

        }

    })
    $('.q_type').bind('change', function () {
        render_extra_options($(this))
    })

    $(".add_field").click(function () {
        add_field($(this));
    });


    $(".add_question").click(function () {
        counter++;
        var app_ele = $(this).closest(".form_elements").clone();
        console.log(app_ele);

        app_ele.find(".add_question").addClass("hide");
        app_ele.find(".remove_question").removeClass("hide");
        app_ele.find("input").val("");
        //app_ele.find("label").text("");
        app_ele.find("select").val("");


        app_ele.find('.q_label').attr("name", "question["+counter+"][label][]")
        app_ele.find('.q_type').attr("name", "question[" + counter + "][type][][title]")
        app_ele.find('.q_type').data("counter",counter)
        //app_ele.find('.q_desc').attr("name", "question["+counter+"][desc][]")
        app_ele.find('.q_req').attr("name", "question[" + counter + "][req][]")
        app_ele.find('.question_desc').attr("name", "question[" + counter + "][title]")
        //   app_ele.find('.q_inner_label').attr("name", "question["+counter+"][inner][][label]")
        app_ele.find('.q_inner_value').attr("name", "question[" + counter + "][type][][value]")
        app_ele.find('.q_inner_select').attr("name", "question[" + counter + "][type][type][][select]")
        app_ele.find('.q_inner_violation').attr("name", "question[" + counter + "][type][][violation]")

        $(".final_btn").before(app_ele);
        app_ele.find('.main_form').not(':first').remove();
        app_ele.find('.inner').not(':first').remove();
        $('.field_popup').fadeOut();
        app_ele.find(".remove_question").bind('click', function () {
            removeQues($(this));
        });

        $(".add_field").unbind('click');
        $(".add_field").click(function () {
            add_field($(this));
        });

        $('.remove_field').unbind('click');

        $(".remove_field").bind('click', function () {
            removeEle($(this));
        });

        $(".ele_type").unbind('change, click')
        $(".ele_type").bind('change, click', function () {
            show_extra_features($(this));
           // render_question_list();
        });

        $('.close_pop').unbind('click');
        $('.close_pop').bind('click', function () {
            $(this).parent().parent().fadeOut();
            //render_question_list();
        })
        $(".extra_add_btn").unbind('click');

        $(".extra_add_btn").click(function () {
            add_extra_features($(this));
        })

        $('.q_type').unbind('change');
        $('.q_type').bind('change', function () {
            render_extra_options($(this))
        })

        //render_question_list();
        avoid_hash();
    });

    $(".ele_type").change(function () {
        show_extra_features($(this));
    });

    $('.close_pop').bind('click', function () {
        $(this).parent().parent().fadeOut();
    })

    $(".extra_add_btn").click(function () {
        add_extra_features($(this));
    })
    //render_question_list();


});


function add_field(obj) {
    var app_ele = $(obj).closest(".main_form").clone();
    app_ele.find(".add_field").addClass("hide");
    app_ele.find(".remove_field").removeClass("hide");
    app_ele.find("input").val("");
    app_ele.find("label").text("");
    app_ele.find("select").val("");
    app_ele.find(".q_inner_violation").show();
    $(obj).closest(".form_elements").append(app_ele);
    app_ele.find('.inner').not(':first').remove();
    $('.field_popup').fadeOut();

    $('.remove_field').unbind('click');

    $(".remove_field").bind('click', function () {
        removeEle($(this));
    });

    $(".ele_type").unbind('change, click')
    $(".ele_type").bind('change, click', function () {
        show_extra_features($(this));
    });

    $('.close_pop').bind('click', function () {
        $(this).parent().parent().fadeOut();
    })
    $(".extra_add_btn").unbind('click');

    $(".extra_add_btn").click(function () {
        add_extra_features($(this));
    })

    $('.q_type').unbind('change');
    $('.q_type').bind('change', function () {
        render_extra_options($(this))
    })
    //render_question_list();
    avoid_hash();
}

function add_extra_features(obj) {

    var app_ele = $(obj).parent().clone();
    app_ele.find(".extra_add_btn").addClass("hide");
    app_ele.find(".extra_remove_btn").removeClass("hide");
    app_ele.find("input").val("");
    app_ele.find("label").text("");
    app_ele.find("select").val("");
    $(obj).parent().parent().append(app_ele);
    app_ele.find(".extra_remove_btn").bind('click', function () {
        removeExtraEle($(this));
    });
    avoid_hash();
   // render_question_list();


}
function show_extra_features(obj) {

    var type = $(obj).val();
    if (type != "" && (type == "checkbox" || type == "radio" || type == "drop_down"  || type == "flag")) {
        $('.field_popup').fadeOut();
        $(obj).next(".field_popup").fadeIn();
        if(type == "flag" )
        {
            $(obj).next(".field_popup").find(".inner").hide();
            $(obj).next(".field_popup").find(".inner_outer").show();
            $('.flag_violation_id').bind('change', function(){
                $(this).closest('.field_popup').next('.violation_flag').val($(this).val());

            })

        }
        else
        {
            $(obj).next(".field_popup").find(".inner_outer").hide();
            $(obj).next(".field_popup").find(".inner").show();
        }
    }
    else {
        $(obj).next(".field_popup").find("input").val("");
        $(obj).next(".field_popup").find("label").text("");
        $(obj).next(".field_popup").find("select").val("");
        $(obj).next(".field_popup").find('.inner').not(':first').remove();
        $(obj).next(".field_popup").fadeOut();
    }


}

function render_extra_options(obj)
{

   /*var type_count = $(obj).data('counter');
   if($(obj).val()=="drop_down")
   {
       var content = '<div class="col-sm-2"><label class="checkbox-inline">'
          +'<input type="checkbox" value="warning" class="q_desc " name="question['+type_count+'][desc][]"> Is warning' +
           '<input type="hidden"  class="hdesc" name="question['+type_count+'][hdesc][]" value=""></label></div>'
       $(obj).closest('.q_type_class').parent().find('.extra_option_container').html(content);

   }
    else if($(obj).val()=="date")
   {
       var content = '<div class="col-sm-2"><label class="checkbox-inline">'
                +'<input type="checkbox" value="request to attend" class="q_desc " name="question['+type_count+'][desc][]">Request to Attend ' +
           '<input type="hidden" class="hdesc" name="question['+type_count+'][hdesc][]" value=""></label></div>'
       $(obj).closest('.q_type_class').parent().find('.extra_option_container').html(content);
   }
    else
   {
       $(obj).closest('.q_type_class').parent().find('.extra_option_container').html('<input type="hidden" class="hdisc" name="question['+type_count+'][hdesc][]" value="">');
   }

    $('.q_desc').unbind('click');
    $('.q_desc').bind('click', function(){
        if($(this).is(":checked"))
        {
            $(this).next('.hdesc').val($(this).val());
            if($(this).val()=="warning")
            {
                $(this).closest('.main_form').find('.q_inner_violation').hide();
            }
        }
        else
        {
           $(this).closest('.main_form').find('.q_inner_violation').show();
        }
    })*/
}

function removeEle(ele) {

    ele.closest(".main_form").remove();
    //render_question_list();
}

function removeExtraEle(ele) {
    ele.closest(".inner").remove();
   // render_question_list();
}

function removeQues(obj) {
    $(obj).closest('.form_elements').remove()
    //render_question_list();
}

function avoid_hash() {
    $("a[href='#']").click(function (e) {
        e.preventDefault();
    });
}


function render_question_list(list_id)
{

    $.ajax({
        url: base_url + "admin/question/render_question_list_ajax/",
        type: "POST",
        data: {'list_id': list_id, csrf_dtcm_token:csrf_token},
        success: function (data) {
            $('.live_view').html(data)

            $('[data-toggle="tooltip"]').tooltip();
        },
        error: function () {
        }
    });
   /* var live_html = "";
    var live_counter= 1;
    $('.form_elements').each(function(el){
       var html_clone = $(this).clone();
      var question = $(this).find('textarea').val();

        live_html+= '<div class="form-group ">'
                        +'<label class="col-xs-2 control-label">Question#'+live_counter+'</label>'
            +'<div class="col-xs-10">'+question+' ?</div><br clear="all">'
            +'</div>'

        $(this).find('.main_form').each(function(){
            var type = $(this).find('.q_type').val();
            console.log(type);
            var input = '';

            if(type=='text' || type=='date' || type=='time')
            {
                input = '<input type="text" class="form-control">';
            }
            else if(type=='password')
            {
                input = '<input type="password" class="form-control">';
            }
            else if(type=="textarea")
            {
                input = '<textarea  class="form-control"></textarea>';
            }
            else if(type=='checkbox')
            {
                $(this).find('.inner').each(function(){
                    var innr_val = $(this).find('.q_inner_value').val();
                    var innr_sel = $(this).find('.q_inner_select').val();

                    selected = '';
                    if (innr_sel != "" && innr_sel == '1')
                        selected = 'checked';
                    input +='<label class="checkbox-inline"><input name="checbox[]" type="checkbox" value="'+innr_val+'" '+selected+'>'+innr_val+'</label>';
                })
            }
            else if(type=='radio')
            {
                $(this).find('.inner').each(function () {
                    var innr_val = $(this).find('.q_inner_value').val();
                    var innr_sel = $(this).find('.q_inner_select').val();

                    selected = '';
                    if (innr_sel != "" && innr_sel == '1')
                        selected = 'checked';

                    input += '<label class="radio-inline"><input name="checbox[]" type="radio" value="' + innr_val + '" '+selected+'>' + innr_val + '</label>';
                })
            }else if(type=='drop_down')
            {
                input += '<select class="form-control">';
                $(this).find('.inner').each(function () {
                    var innr_val = $(this).find('.q_inner_value').val();
                    var innr_sel = $(this).find('.q_inner_select').val();
                    selected = '';
                    if(innr_sel!="" && innr_sel=='1')
                        selected='selected';
                    input += '<option value="'+innr_val+'"  '+selected+'>'+innr_val+'</option>';
                })
                input +='</select>';
            }

            live_html+='<div class="form-group col-xs-12">'
                +'<label class="col-xs-2 small "></label>'
                +'<div class="col-xs-7">'+input+'</div>'
                +'</div>'
                +'<br clear="all">'

        })

        live_counter++;

    })

    $('.live_view').html(live_html)*/


}
</script>




