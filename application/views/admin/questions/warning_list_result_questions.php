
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
</style>

<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">   <?php echo $list_data['list_title']?> Questions </h1>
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
                                <?php echo $list_data['list_title']?>
                            </div>
                            <!-- .panel-heading -->
                            <div class="panel-body">
                                <div class="panel-group" id="accordion">
                                    <?php


                                    $notes = array();
                                    foreach($data as $key=>$question)
                                    {
                                        $note = '';
                                        if (isset($question['notes']) && trim($question['notes'])!="")  {
                                            $notes[$question['id']] = array('notes'=>$question['notes'], 'question_desc'=>$question['question_desc']);
                                            $note = '<a href="#" data-toggle="modal" data-target="#myModal'.$question['id'].'"  class="custom_dlt_lnk btn btn-outline btn-primary">Notes</a>';
                                        }

                                        $media = '';
                                        $audio_media = '';
                                        if (isset($question['media']) && count($question['media'])>0)  {
                                            foreach ($question['media'] as $umedia) {
                                                if ($umedia['media_type'] == "image") {
                                                    $media = '<a href="#" class="pop  btn btn-outline btn-primary" data-src="' . $umedia['media_path'] . '">Image</a>';
                                                }
                                                else
                                                {
                                                    $audio_media = '<a href="#" class="ply_aud_btn custom_edit_lnk btn btn-outline btn-primary" data-src="' . $umedia['media_path'] . '">Audio</a>';;
                                                }
                                            }

                                         }

                                        $colorcode= "";

                                        if($question['warning_count']>0)
                                            $colorcode = 'style="background-color: #F4F5D5"';
                                        else
                                            continue;

                                    ?>

                                    <div class="panel panel-default">
                                        <div class="panel-heading"  <?php echo $colorcode;?>>
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse"   href="#collapse<?php echo $key?>">
                                                    <span class="glyphicon glyphicon-plus"></span>
                                                    <?php echo  $question['question_desc']?>
                                                </a>
                                                <span  class="pull-right"><?php if($audio_media){ echo " ".$audio_media;  }?> <?php echo $note?> <?php echo $media?></span>
                                                <br clear="all">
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

                                                            $duration = "";
                                                            $label  = "Select Warning";

                                                            if ($option['option_label'] != "") {
                                                                $label = $option['option_label'];

                                                            }
                                                            if(isset($option['warning_duration']) && $option['warning_duration']!="")
                                                            {
                                                                $duration = $option['warning_duration'];
                                                            }

                                                            $option_array = array('1 Week', '2 Weeks', '3 Weeks', '4 Weeks', 'Open');


                                                            $input = '<select class="form-control"><option>'.$label.'</option>';
                                                            foreach($option_array as $war)
                                                            {
                                                                $select = "";
                                                                if($duration==$war)
                                                                    $select = 'selected';

                                                                $input .='<option value="'.$war.'"  '.$select.'>'.$war.'</option>';
                                                            }
                                                            $input .= '</select>';

                                                        } else if ($input_type == 'request_to_attend') {
                                                           $date = '';
                                                            if(isset($option['date']) && $option['date']!="")
                                                            {
                                                                $date = $option['date'];
                                                            }

                                                            $input = '<input type="text" class="form-control" name="' . $option['description'] . '"  ' . $required . ' value="' . $date . '"  placeholder="Request to Attend" disabled>';
                                                        }
                                                        else if ($input_type == 'text') {
                                                            $input = '<input type="text" class="form-control" name="'.$option['description'].'"  '.$required.'  disabled>';
                                                        }
                                                        else if ($input_type == 'password') {
                                                            $input = '<input type="password" class="form-control" name="'.$option['description'].'"  '.$required.' disabled>';
                                                        } else if ($input_type == 'textarea') {
                                                            $input = '<textarea class="form-control" name="'.$option['description'].'"  '.$required.' disabled></textarea>';
                                                         }
                                                         else if ($input_type == 'time') {
                                                            $input = '<input type="text" class="form-control time_txt" '.$required.' name="'.$option['description'].'"  disabled>';
                                                        } else if ($input_type == 'date') {
                                                             $date = "";
                                                             if(isset($option['date']))
                                                             {
                                                                 $date = $option['date'];
                                                             }
                                                            $input = '<input type="text" readonly class="form-control date_txt"  '.$required.' name="'.$option['description'].'" value="'.$date.'" disabled>';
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

                                                                    $input .= '<label class="checkbox-inline" '.$tooltip.'><input name="checbox[]" disabled type="checkbox" value="' . $element['value'] . '" '.$is_selected.' disabled>' . $element['value'] . '</label>';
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

                                                                    $is_selected = '';

                                                                    if ($element['is_selected'] == 1)
                                                                        $is_selected = 'checked = "checked"';

                                                                    $input .= '<label class="radio-inline" '.$tooltip.'><input  type="radio"  disabled value="' . $element['value'] . '" '.$is_selected.'>' . $element['value']  . '</label>';
                                                                }
                                                            }
                                                        }else if ($input_type == 'drop_down') {
                                                            $extra_elements = $option['extra_options'];
                                                            $input = '<select class="form-control" disabled>';

                                                            if(is_array($extra_elements) && count($extra_elements)>0)
                                                            {
                                                                foreach($extra_elements as $element)
                                                                {
                                                                    $tooltip = '';
                                                                    if ($element['valication_code'] != "") {
                                                                        $tooltip = ' data-toggle="tooltip" title="' . $element['valication_code'] . '"';
                                                                    }

                                                                    $is_selected = '';

                                                                    if ($element['is_selected'] == 1)
                                                                        $is_selected = 'selected = "selected"';

                                                                    $input.='<option '.$tooltip.' value="'.$element['value'].'" '.$is_selected.'>'.$element['value'].'</option>';
                                                                }
                                                            }
                                                            $input.='</select>';
                                                        }

                                                        $opClass = "";
                                                        if($okey%2==0)
                                                            $opClass = ' class = "odd_class"';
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

<style>
    .accordion-toggle:hover {
          text-decoration: none;
        }
</style>
<script>

    $(document).ready(function(){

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

</script>


