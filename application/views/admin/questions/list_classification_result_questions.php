
<style>

    .custom_dlt_lnk{
        /* font-size: 14px !important;
         color: #0000FF !important;*/
    }
    .custom_edit_lnk{
        /*   font-size: 14px !important;
           color: #0000FF !important;*/
        margin-left: 10px !important;
    }
    .ins_info_class{
        font-size: 12px;
        margin-left: 3px;
        margin-right: 3px;
        padding-top: 5px;
    }
</style>

<div id="wrapper">

    <!-- Navigation -->
    <?php echo (isset($left_navigation))?$left_navigation:""; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">   <?php echo (isset($list_data['list_title']))?$list_data['list_title']:""?> Questions </h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12" >

                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <?php
                                if(isset($is_classification_list) && $is_classification_list=="yes" && is_granted())
                                {
                                    ?>
                                    <a href="<?php echo base_url()?>admin/question/manage_categories" class="btn btn-primary  pull-right margin-class-btn"><?php echo lang('manage_categories')?></a>
                                    <br clear="all">
                                    <?php
                                }
                                ?>

                            </div>
                            <!-- .panel-heading -->
                            <div class="panel-body">

                                <?php

                                $notes = array();
                                if(isset($data) && is_array($data) && count($data) >0)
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


                                                            foreach ($listQuestions as $key => $question) {



                                                                $random= time().rand(1000, 10000);

                                                                $note = '';
                                                                $violation_details = '';
                                                                if (isset($question['notes']) && trim($question['notes']) != "") {

                                                                    $noteQuestionDesc = (isset($site_lang) && $site_lang=="english")?$question['question_desc_en']:$question['question_desc'];

                                                                    $notes[$question['id']] = array('notes' => $question['notes'], 'question_desc' => $noteQuestionDesc);
                                                                    $note = '<a href="#" data-toggle="modal" data-target="#myModal' . $question['id'] . '"  class="custom_dlt_lnk btn btn-outline btn-primary">Notes</a>';
                                                                }

                                                                $media = '';
                                                                $audio_media = '';
                                                                if (isset($question['media']) && count($question['media']) > 0) {
                                                                    foreach ($question['media'] as $umedia) {
                                                                        if ($umedia['media_type'] == "image") {
                                                                            $media .= '<a href="#" class="pop  btn btn-outline btn-primary"  style="margin-right:4px" data-src="' . $umedia['media_path'] . '">Image</a>';
                                                                        } else if ($umedia['media_type'] == "audio") {
                                                                            $audio_media .= '<a href="#" class="ply_aud_btn custom_edit_lnk btn btn-outline btn-primary" data-src="' . $umedia['media_path'] . '">Audio</a>';;
                                                                        }
                                                                    }

                                                                }

                                                                $colorcode = "";
                                                                if ($question['violation_count'] > 0)
                                                                    $colorcode = 'style="background-color: #F7D7DA"';
                                                                else if ($question['warning_count'] > 0)
                                                                    $colorcode = 'style="background-color: #F4F5D5"';


                                                                if ($question['violation_count'] > 0 && isset($question["result_id"])) {
                                                                    $violation_details = '<a href="#"  data-id="' . $question["result_id"] . '" class="btn btn-outline btn-primary vms_details_btn no-border" title="Details"><i class="fa fa-file-text"></i></a> ';
                                                                }

                                                                ?>

                                                                <div class="panel panel-default">
                                                                    <div class="panel-heading" <?php echo $colorcode; ?>>
                                                                        <h4 class="panel-title">
                                                                            <a data-toggle="collapse"
                                                                               href="#collapse<?php echo $random ?>">
                                                                                <span class="glyphicon glyphicon-plus"></span>
                                                                                <?php
                                                                                if (isset($question["is_canceled"]) && $question["is_canceled"] == 1) {
                                                                                    echo "<strike>" . (isset($site_lang) && $site_lang=="english")?$question['question_desc_en']:$question['question_desc']. "</strike>";
                                                                                } else {
                                                                                    echo (isset($site_lang) && $site_lang=="english")?$question['question_desc_en']:$question['question_desc'];
                                                                                }
                                                                                ?>
                                                                            </a>
                                                                            <span class="pull-right"><?php echo $violation_details; ?><?php if ($audio_media) {
                                                                                    echo " " . $audio_media;
                                                                                } ?><?php echo $note ?><?php echo $media ?></span>
                                                                            <span class="pull-right ins_info_class"><?php if ($task_info["inspection_type"] == "co-inspection" && isset($question["name"]) && $question["name"] != "") { ?>  By
                                                                                    <a href="<?php echo base_url() ?>admin/reports/inspector_report_details/<?php echo $question["inspectorID"] ?>"
                                                                                       target="_blank"><?php echo $question["name"]; ?></a> at  <?php echo date("Y-m-d h:i A", strtotime($question["completed_datetime"]));
                                                                                } ?></span>

                                                                            <br clear="all">
                                                                        </h4>

                                                                    </div>
                                                                    <div id="collapse<?php echo $random ?>" class="panel-collapse collapse">
                                                                        <div class="panel-body">
                                                                            <?php
                                                                            $options = $question['options'];
                                                                            if (is_array($options) && count($options) > 0) {
                                                                                $okey = 0;
                                                                                foreach ($options as $okey => $option) {

                                                                                    $input = '';
                                                                                    $required = "";

                                                                                    if ($option['is_required'] == 1)
                                                                                        $required = "required";

                                                                                    $input_type = $option['option_type'];

                                                                                    if ($input_type == 'warning') {
                                                                                        $is_selected = "";

                                                                                        $duration = "";
                                                                                        $label = "Warning";

                                                                                        if ($option['option_label'] != "") {
                                                                                            $label = $option['option_label'];

                                                                                        }
                                                                                        if (isset($option['warning_duration']) && $option['warning_duration'] != "") {
                                                                                            $duration = $option['warning_duration'];
                                                                                            $is_selected = "checked";
                                                                                        }

                                                                                        /*  $option_array = array('1 Week', '2 Weeks', '3 Weeks', '4 Weeks', 'Open');


                                                                                          $input = '<select class="form-control" disabled><option>'.$label.'</option>';
                                                                                          foreach($option_array as $war)
                                                                                          {
                                                                                              $select = "";
                                                                                              if($duration==$war)
                                                                                                  $select = 'selected';

                                                                                              $input .='<option value="'.$war.'"  '.$select.'>'.$war.'</option>';
                                                                                          }
                                                                                          $input .= '</select>';*/

                                                                                        $input = '<label class="radio-inline"><input  type="radio"  disabled value="" ' . $is_selected . '>' . $duration . '</label>';

                                                                                    } else if ($input_type == 'request_to_attend') {
                                                                                        $date = '';
                                                                                        if (isset($option['date']) && $option['date'] != "") {
                                                                                            $date = $option['date'];
                                                                                        }

                                                                                        $input = '<input type="text" class="form-control" name="' . $option['description'] . '"  ' . $required . ' value="' . $date . '"  placeholder="Request to Attend">';
                                                                                    } else if ($input_type == 'text') {
                                                                                        $input = '<input type="text" class="form-control" name="' . $option['description'] . '"  ' . $required . ' >';
                                                                                    } else if ($input_type == 'password') {
                                                                                        $input = '<input type="password" class="form-control" name="' . $option['description'] . '"  ' . $required . '>';
                                                                                    } else if ($input_type == 'textarea') {
                                                                                        $input = '<textarea class="form-control" name="' . $option['description'] . '"  ' . $required . '></textarea>';
                                                                                    } else if ($input_type == 'time') {
                                                                                        $input = '<input type="text" class="form-control time_txt" ' . $required . ' name="' . $option['description'] . '" >';
                                                                                    } else if ($input_type == 'date') {
                                                                                        $date = "";
                                                                                        if (isset($option['date'])) {
                                                                                            $date = $option['date'];
                                                                                        }
                                                                                        $input = '<input type="text" readonly class="form-control date_txt"  ' . $required . ' name="' . $option['description'] . '" value="' . $date . '">';
                                                                                    } else if ($input_type == 'checkbox') {
                                                                                        $extra_elements = $option['extra_options'];
                                                                                        $input = '';
                                                                                        if (is_array($extra_elements) && count($extra_elements) > 0) {
                                                                                            foreach ($extra_elements as $element) {

                                                                                                $tooltip = '';
                                                                                                if ($element['valication_code'] != "") {
                                                                                                    $tooltip = ' data-toggle="tooltip" title="' . $element['valication_code'] . '"';
                                                                                                }

                                                                                                $is_selected = '';

                                                                                                if ($element['is_selected'] == 1)
                                                                                                    $is_selected = 'checked = "checked"';

                                                                                                $input .= '<label class="checkbox-inline" ' . $tooltip . '><input name="checbox[]" disabled type="checkbox" value="' . $element['value'] . '" ' . $is_selected . '>' . $element['value'] . '</label>';
                                                                                            }
                                                                                        }
                                                                                    } else if ($input_type == 'radio') {
                                                                                        $extra_elements = $option['extra_options'];
                                                                                        $input = '';
                                                                                        if (is_array($extra_elements) && count($extra_elements) > 0) {
                                                                                            foreach ($extra_elements as $element) {

                                                                                                $tooltip = '';
                                                                                                if ($element['valication_code'] != "") {
                                                                                                    $tooltip = ' data-toggle="tooltip" title="' . $element['valication_code'] . '"';
                                                                                                }

                                                                                                $is_selected = '';

                                                                                                if ($element['is_selected'] == 1)
                                                                                                    $is_selected = 'checked = "checked"';

                                                                                                $input .= '<label class="radio-inline" ' . $tooltip . '><input  type="radio"  disabled value="' . $element['value'] . '" ' . $is_selected . '>' . $element['value'] . '</label>';
                                                                                            }
                                                                                        }
                                                                                    } else if ($input_type == 'drop_down') {
                                                                                        $extra_elements = $option['extra_options'];
                                                                                        $input = '<select class="form-control" disabled>';

                                                                                        if (is_array($extra_elements) && count($extra_elements) > 0) {
                                                                                            foreach ($extra_elements as $element) {
                                                                                                $tooltip = '';
                                                                                                if ($element['valication_code'] != "") {
                                                                                                    $tooltip = ' data-toggle="tooltip" title="' . $element['valication_code'] . '"';
                                                                                                }

                                                                                                $is_selected = '';

                                                                                                if ($element['is_selected'] == 1)
                                                                                                    $is_selected = 'selected = "selected"';

                                                                                                $input .= '<option ' . $tooltip . ' value="' . $element['value'] . '" ' . $is_selected . '>' . $element['value'] . '</option>';
                                                                                            }
                                                                                        }
                                                                                        $input .= '</select>';
                                                                                    }

                                                                                    $opClass = "";
                                                                                    if ($okey % 2 == 0)
                                                                                        $opClass = ' class = "odd_class"';
                                                                                    ?>
                                                                                    <div <?php //echo $opClass
                                                                                    ?> >

                                                                                        <div class="form-group col-xs-12">
                                                                                            <label class="col-xs-2 small "><?php echo $option['option_label'] ?></label>
                                                                                            <div class="col-xs-2">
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


                                                            ?>        </div></div></div></div></div>
                                        <?php
                                    }

                                }

                                ?>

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


<?php

if(isset($notes) && is_array($notes) && count($notes) >0)
{
    foreach($notes as  $nkey=>$q_note)
    {
        ?>
        <div class="modal " id="myModal<?php echo $nkey?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title"><?php echo $q_note['question_desc']?></h4>
                    </div>
                    <div class="modal-body">
                        <?php echo  $q_note['notes']?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        <!-- /.modal -->
        <?php
    }
}

?>


<div class="modal " id="pixModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Media Image</h4>
            </div>
            <div class="modal-body"><img src="" id="imagepreview" width="569"></div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal " id="audioModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Audio Media</h4>
            </div>
            <div class="modal-body media_container"></div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<!-- inspector detail modal -->
<div class="modal " id="myModalViolationDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title" >Violation Details</h4>
            </div>
            <div class="modal-body violation_details_container">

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

<style>
    .accordion-toggle:hover {
        text-decoration: none;
    }
</style>
<script>

    $(document).ready(function(){

        $(".vms_details_btn").bind('click', function () {
            getViolationDetailsFromVMS($(this));
        })


        $(".pop").on("click", function() {
            var src = $(this).data('src');
            var img_url = "<?php echo base_url()?>uploads/"+src+"";
            $('#imagepreview').attr('src', img_url); // here asign the image to the modal when the user click the enlarge link
            $('#pixModel').modal('show'); // imagemodal is the id attribute assigned to the bootstrap modal, then i use the show function
        });

        $(".ply_aud_btn").on("click", function() {
            var src = $(this).data('src');
            var audio_url = "<?php echo base_url()?>uploads/"+src+"";
            // imagemodal is the id attribute assigned to the bootstrap modal, then i use the show function

            var content = '<audio controls>'
                +'<source src="'+audio_url+'"  type="audio/ogg">'
                +'<source src="'+audio_url+'" type="audio/mpeg">'
                +'</audio>'
            $('.media_container').html(content);
            $('#audioModel').modal('show');

        });

        $('.collapse').on('shown.bs.collapse', function(){
            $(this).parent().find(".glyphicon-plus").removeClass("glyphicon-plus").addClass("glyphicon-minus");
        }).on('hidden.bs.collapse', function(){
            $(this).parent().find(".glyphicon-minus").removeClass("glyphicon-minus").addClass("glyphicon-plus");
        });
    })



    function getViolationDetailsFromVMS(obj)
    {
        var id = obj.data("id");

        $.ajax({
            url: base_url + "admin/violation/getViolationDetailsFromVMS/",
            type: "POST",
            data: {'id':id, 'type':'result', csrf_dtcm_token:csrf_token} ,
            success: function (data) {

                if(data.response=="success")
                {
                    var detail  = data.data;
                    var content = '';

                    if(detail.violationPayStatusId!= null && detail.violationPayStatusName!= null )
                    {
                        var violationPayStatusId= (detail.violationPayStatusId!=null)?detail.violationPayStatusId : "";
                        var violationPayStatusName = (detail.violationPayStatusName!=null)?detail.violationPayStatusName : "";
                        var violationPayStatusName_Arb = (detail.violationPayStatusName_Arb!=null)?detail.violationPayStatusName_Arb : "";
                        var appealStatusID = (detail.appealStatusID!=null)?detail.appealStatusID : "";
                        var appealStatusName =(detail.appealStatusName!=null)?detail.appealStatusName : "";
                        var appealStatusName_Arb = (detail.appealStatusName_Arb!=null)?detail.appealStatusName_Arb : "";
                        var remarks = (detail.remarks!=null)?detail.remarks : "";
                        var remarks_Arb = (detail.remarks_Arb!=null)?detail.remarks_Arb : "";

                        var inspectionStatusID = (detail.inspectionStatusID!=null)?detail.inspectionStatusID : "";
                        var inspectionStatusName = (detail.inspectionStatusName!=null)?detail.inspectionStatusName : "";
                        var inspectionStatusName_Arb = (detail.inspectionStatusName_Arb!=null)?detail.inspectionStatusName_Arb : "";


                        content = '  <table class="table table-striped table-bordered table-hover ">'
                            +' <tbody>'
                            +' <tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_isID")?></th>'
                            +' <td id="v_pay_status_id">'+inspectionStatusID+'</td>'
                            +' </tr>'
                            +'<tr class="even gradeX">'
                            +'<th><?php echo lang("label_vio_inName")?></th>'
                            +' <td id="p_status_name">'+inspectionStatusName+'</td>'
                            +' </tr>'
                            +' <tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_isNameArabic")?></th>'
                            +'<td id="p_status_name_arabic">'+inspectionStatusName_Arb+'</td>'
                            +'</tr>'
                            +' <tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_psID")?></th>'
                            +' <td id="v_pay_status_id">'+violationPayStatusId+'</td>'
                            +' </tr>'
                            +'<tr class="even gradeX">'
                            +'<th><?php echo lang("label_vio_psName")?> </th>'
                            +' <td id="p_status_name">'+violationPayStatusName+'</td>'
                            +' </tr>'
                            +' <tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_psNameArabic")?></th>'
                            +'<td id="p_status_name_arabic">'+violationPayStatusName_Arb+'</td>'
                            +'</tr>'
                            +' <tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_asID")?></th>'
                            +'<td id="appeal_status_id">'+appealStatusID+'</td>'
                            +' </tr>'
                            +' <tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_asName")?></th>'
                            +'  <td id="appeal_status_name">'+appealStatusName+'</td>'
                            +' </tr>'
                            +' <tr class="even gradeX">'
                            +'<th><?php echo lang("label_vio_asNameArabic")?></th>'
                            +' <td id="appeal_status_arabic">'+appealStatusName_Arb+'</td>'
                            +' </tr>'
                            +'<tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_remarks")?></th>'
                            +'<td  id="remarks">'+remarks+'</td>'
                            +' </tr>'
                            +'<tr class="even gradeX">'
                            +' <th><?php echo lang("label_vio_remarksArabic")?></th>'
                            +' <td id="remark_arabic">'+remarks_Arb+'</td>'
                            +'</tr>'
                            +'</tbody>'
                            +'</table>';
                    }else{
                        content = "<p>No status updated</p>";
                    }

                    $('.violation_details_container').html(content);
                    $("#myModalViolationDetails").modal("show");


                }



            },
            error: function () {
            }
        });
    }

</script>


