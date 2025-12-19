<style>

    .custom_dlt_lnk{
        font-size: 14px !important;
        color: #d9534f !important;
    }
    .custom_edit_lnk{
        font-size: 14px !important;
        color: #5bc0de !important;
        margin-left: 10px !important;
    }

    .custom_edit_lnk_dst{
        font-size: 12px !important;
        color: #5bc0de !important;
    }
</style>
<div id="wrapper">

    <!-- Navigation -->
    <?php echo (isset($left_navigation))?$left_navigation:""; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">   <?php echo (isset($list_data['list_title']))?$list_data['list_title']:""?>  </h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
                  <div class="col-lg-12">

                      <div class="row">
                          <div class="col-lg-12">
                              <div class="panel panel-default">
                                  <div class="panel-heading">
                                      <?php
                                      if(isset($is_classification_list) && $is_classification_list=="yes")
                                      {
                                          ?>
                                          <a href="<?php echo base_url()?>admin/question/manage_categories/<?php echo (isset($list_id))?$list_id:""?>" class="btn btn-primary  pull-right margin-class-btn"><?php echo lang('manage_categories')?></a>
                                          <br clear="all">
                                          <?php
                                      }
                                      ?>
                                  </div>
                                  <!-- .panel-heading -->
                                  <div class="panel-body">
                                          <?php


                                    if(isset($data) && is_array($data) && count($data) > 0)
                                    {
                                        foreach($data as $catKey=>$listQuestions){
                                            ?>
                                            <div class="panel-group" id="accordion<?php echo $catKey ?>">
                                                <!--<h4></h4>-->

                                                <div class="panel panel-default" id="main<?php echo $catKey?>">
                                                    <div class="panel-heading"  >
                                                        <h4 class="panel-title">
                                                            <a data-toggle="collapse"  href="#collapseMain<?php echo $catKey?>" class="plus-minus-btn">
                                                                <span class="glyphicon glyphicon-plus toggle-sign"></span>
                                                                <?php echo getCategoryTitle($catKey, $classification_categories, $site_lang) ?>
                                                            </a>
                                                        </h4>

                                                        <div id="collapseMain<?php echo $catKey?>" class="panel-collapse collapse">
                                                            <div class="panel-body">

                                                                <?php
                                                                $notes = array();
                                                                foreach($listQuestions as $key=>$question)
                                                                {


                                                                    $random= time().rand(1000, 10000);
                                                                    ?>

                                                                    <div class="panel panel-default" id="questions_panel<?php echo $question['id']?>">
                                                                        <div class="panel-heading"  >
                                                                            <h4 class="panel-title">
                                                                                <a data-toggle="collapse"  href="#collapse<?php echo $random?>" class="plus-minus-btn">
                                                                                    <span class="glyphicon glyphicon-plus toggle-sign"></span>
                                                                                    <?php echo (isset($site_lang) && $site_lang=="english")?$question['question_desc_en']:$question['question_desc'];  ?>
                                                                                </a>
                                                                            </h4>
                                                                            <?php
                                                                            if(isset($change_flag))
                                                                            {
                                                                                ?>
                                                                                <!--  <a href="<?php /*echo base_url()*/?>admin/question/edit_question/<?php /*echo $question['id']*/?>" class="pull-right  custom_edit_lnk "><?php /*echo lang('label_edit')*/?></a>
                                                      <a href="#"  data-id="<?php /*echo $question['id']*/?>" data-type="question" class="pull-right delete_question custom_dlt_lnk"></a>
-->
                                                                                <?php
                                                                            }

                                                                            ?>
                                                                            <br clear="all"/>

                                                                            <?php
                                                                            $isfollowup = "";
                                                                            $followupPeriod = "";
                                                                            $followupClass= "";

                                                                            if($question["is_followup"]==1)
                                                                            {
                                                                                $day = lang("label_q_day_s");

                                                                                if($question["followup_period"] > 1)
                                                                                    $day = lang("label_q_day_m");

                                                                                $isfollowup = "checked";
                                                                                $followupClass = "have_follow_up";
                                                                                $followupPeriod = lang("label_q_folowup_dur")." : ".$question["followup_period"]." ".$day;
                                                                            }

                                                                            ?>

                                                                            <?php
                                                                            if(isset($question["dst_grades"]) && is_array($question["dst_grades"]) && count($question["dst_grades"]) > 0)
                                                                            {
                                                                                ?>


                                                                                <b><?php echo lang("dst_categories_grades")?></b>
                                                                                <br>
                                                                                <span class="custom_edit_lnk_dst followup-duration">
                                                                                <?php
                                                                                if(isset($question["dst_grades"]) && is_array($question["dst_grades"]) && count($question["dst_grades"]) > 0)
                                                                                {
                                                                                    $dst_classification="";
                                                                                    foreach ($question["dst_grades"] as $grade)
                                                                                    {
                                                                                        $dst_classification.= ($dst_classification!="")?",&nbsp;":"";
                                                                                        $dst_classification.= (isset($site_lang) && $site_lang=="arabic")?$grade["title_arabic"]:$grade["title"];

                                                                                    }
                                                                                    echo $dst_classification;
                                                                                }
                                                                                ?>
                                                                             </span>
                                                                                <?php
                                                                            }


                                                                            ?>
                                                                            <br>
                                                                            <br>
                                                                            <label class="checkbox-inline" ><input type="checkbox"   <?php echo $isfollowup?> value="<?php echo $question['id']; ?>" class="follow-up-chk <?php echo $followupClass;?>" /> <?php echo lang("label_q_folowup")?></label>
                                                                            <span class="custom_edit_lnk followup-duration">
                                                     <?php echo $followupPeriod?>
                                                      <a href="#" class="update-followup-duration hidden" data-id="<?php echo $question['id']; ?>" data-duration="<?php echo $question["followup_period"]?>"> <?php echo lang("label_q_update")?></a>

                                                  </span>



                                                                        </div>
                                                                        <div id="collapse<?php echo $random?>" class="panel-collapse collapse">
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
                                                                                            $input = '<select class="form-control"><option>Select Warning</option><option value="1 week">1 Week</option>
                                                <option value="2 Weeks">2 Weeks</option><option value="3 Weeks">3 Weeks</option>
                                                <option value="4 Weeks">4 Weeks</option><option value="Open">Open</option></select>';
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
                                                            </div></div></div></div></div>


                                            <?php
                                        }
                                    }

                                              ?>
                                      </div>
                                  </div>
                                  <!-- .panel-body -->
                              </div>
                          </div>
                          <!-- /.col-lg-12 -->
                      </div>


                      <!-- /.panel -->
                  </div>
                  <!-- /.col-lg-12 -->
              </div>
        <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->

</div>

<div class="modal " id="followupModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title"><?php echo lang("label_q_folowup_dur")?></h4>
            </div>
            <div class="modal-body ">
                <div class="row clearfix">
                    <div class='alert  alert-success task-msg hidden'></div>
                    <div class='alert alert-danger hidden task-error-msg'></div>

                    <form role="form" id="followup_form" name="followup_form" class="form-horizontal"  method="post">

                        <div class="form-group">



                            <div class="general-ins-container">
                                <div class="form-group single-ins">
                                    <label class="col-sm-4 control-label" for="form_type"><?php echo lang("label_q_duration")?></label>
                                    <div class="col-sm-6">
                                        <select name="followup_duration" id="followup_duration" class="form-control">
                                        <?php
                                        for($a = 1; $a<=60; $a++)
                                        {
                                            $day = $a." days";
                                            if($a ==1)
                                                $day = $a." day";

                                          ?><option value="<?php echo $a?>"><?php echo $day?></option> <?php
                                        }
                                        ?>
                                        </select>
                                    </div>


                                </div>




                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label" for="form_type"></label>
                                <div class="col-sm-2">
                                    <input type="hidden" name="followup_question_id" id="followup_question_id" value="">
                                    <a href="#" class="btn btn-primary add-followup-btn"><?php echo lang("label_q_add")?></a>


                                </div>
                            </div>

                        </div>
                        </form>

                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<input type="hidden" id="confirm_msg" value="<?php echo lang("label_q_confirm_remove")?>">
<input type="hidden" id="confirm_question" value="<?php echo lang("label_q_rem_question")?>">
<input type="hidden" id="confirm_success" value="<?php echo lang("label_q_success")?>">
<input type="hidden" id="ye" value="<?php echo lang("label_q_yes")?>">
<input type="hidden" id="no" value="<?php echo lang("label_q_no")?>">
<input type="hidden" id="foll_duration" value="<?php echo lang("label_q_folowup_dur")?>">
<input type="hidden" id="days_dur" value="<?php echo lang("label_q_day_m")?>">
<input type="hidden" id="day_dur" value="<?php echo lang("label_q_day_s")?>">
<input type="hidden" id="day_dur_update" value="<?php echo lang("label_q_update")?>">

<div class="modal " id="followupModalMsg" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Follow Up Duration</h4>
            </div>
            <div class="modal-body ">
                <div class="row clearfix">
                    <div class='alert  alert-succes'>Follow Up duration cleared successfully</div>


                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->


<script>
    var followupObj ;
    var followupMainObj ;
    $(document).ready(function () {
        $('#followupModal').on('hidden.bs.modal', function (e) {
           if($(followupMainObj) &&  !$(followupMainObj).hasClass("have_follow_up"))
           {
               $(followupMainObj).prop("checked", false);
           }
        })


        $(".plus-minus-btn span").bind("click", function () {

           // $('.toggle-sign').removeClass("glyphicon-minus");
            //$('.toggle-sign').addClass("glyphicon-plus");

            if($(this).hasClass("glyphicon-plus"))
            {

                $('.toggle-sign').removeClass("glyphicon-minus");
                $('.toggle-sign').addClass("glyphicon-plus");

                $(this).removeClass("glyphicon-plus");
                $(this).addClass("glyphicon-minus");
            }else{
                 $('.toggle-sign').removeClass("glyphicon-minus");
                $('.toggle-sign').addClass("glyphicon-plus");
                $(this).removeClass("glyphicon-minus");
                $(this).addClass("glyphicon-plus");
            }
        })
        $(".follow-up-chk").bind("click", function () {
            followupMainObj = $(this);
            followupObj = $(this).parent().next("span");

            followUpSettings($(this));
        })

        $(".add-followup-btn").bind("click", function () {
            var questionID = $("#followup_question_id").val();
            var duration = $("#followup_duration").val();
            var isfollowup = 1;
            updateFollowUpStatus(questionID, isfollowup, duration);
        })
        
        $(".followup-duration").bind("mouseover", function () {
           $(this).find(".update-followup-duration").removeClass("hidden");
        })

        $(".followup-duration").bind("mouseout", function () {
            $(this).find(".update-followup-duration").addClass("hidden");
        })

        $(".update-followup-duration").bind("click", function () {
            followupObj = $(this).parent();
            var questionID = $(this).data("id");
            var duration = $(this).data("duration");
            $("#followup_question_id").val(questionID);
            $("#followupModal").modal("show");
            $("#followup_duration").val(duration);
        })

        $('.date_txt').datetimepicker({ format:'YYYY-MM-DD'});

        $('[data-toggle="tooltip"]').tooltip();

        $('.ins_record_tbl').DataTable({
            responsive: true,
            paging: false,
            info:false,
            searching:false
        });

        $('#inspector').multiselect();


    });
</script>


