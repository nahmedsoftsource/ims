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


            
                <div class="panel panel-default">


                    <div class="panel-heading">
                       <?php echo $list_data['list_title']?>


                       <!-- <audio controls>
                          <source src="<?php /*echo base_url()*/?>uploads/1442589289.mp4" type="audio/ogg" codecs="mp3">
                          <source src="<?php /*echo base_url()*/?>uploads/1442589289.mp4" type="audio/mpeg"  codecs="mp3">
                        Your browser does not support the audio element.
                        </audio>-->


                    </div>
                    <br clear="all">

                    <div class="row clearfix">
                        <div class="col-md-12 column">
                            <div class="form-group form_listing">





                                <?php
                                $notes = array();
                                foreach($data as $key=>$question)
                                {
                                    $note = '';
                                    if (isset($question['notes']) && trim($question['notes'])!="")  {
                                        $notes[$question['id']] = array('notes'=>$question['notes'], 'question_desc'=>$question['question_desc']);
                                        $note = '<a href="#" data-toggle="modal" data-target="#myModal'.$question['id'].'"   class="">(View Notes)</a>';
                                    }

                                    $media = '';
                                    $audio_media = '';
                                    if (isset($question['media']) && count($question['media'])>0)  {
                                        foreach ($question['media'] as $umedia) {
                                            if ($umedia['media_type'] == "image") {
                                                $media = '<a href="#" class="pop" data-src="' . $umedia['media_path'] . '">Check Image</a>';
                                            }
                                            else if($umedia['media_type'] == "audio")
                                            {
                                                $audio_media = '<audio controls>
                                                  <source src="'.base_url().'uploads/'.$umedia['media_path'].'"  type="audio/ogg">
                                                  <source src="'.base_url().'uploads/'.$umedia['media_path'].'" type="audio/mpeg">
                                                </audio>';
                                            }
                                        }

                                     }

                                    $class = '';
                                    if($key%2==0)
                                        $class = 'class="odd_class"';


                                ?>
                                    <div <?php echo $class?> >
                                    <div class="form-group ">
                                        <label class="col-xs-2 control-label">Question#<?php echo ($key+1)?></label>
                                            <div class="col-xs-10"><?php echo  $question['question_desc']?> ? <?php echo $note?> <?php echo $media?><?php if($audio_media){ echo "<br>".$audio_media;  }?><?php ?></div>
                                    </div>
                                     </div>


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

                                                $option_array = array('-1 Weeks-', '-2 Weeks-', '-3 Weeks-', '-4 Weeks-');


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

                                                $input = '<input type="text" class="form-control" name="' . $option['description'] . '"  ' . $required . ' value="' . $date . '"  placeholder="Request to Attend">';
                                            }
                                            else if ($input_type == 'text') {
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
                                                 $date = "";
                                                 if(isset($option['date']))
                                                 {
                                                     $date = $option['date'];
                                                 }
                                                $input = '<input type="text" readonly class="form-control date_txt"  '.$required.' name="'.$option['description'].'" value="'.$date.'">';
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

                                                        $input .= '<label class="checkbox-inline" '.$tooltip.'><input name="checbox[]" disabled type="checkbox" value="' . $element['value'] . '" '.$is_selected.'>' . $element['value'] . '</label>';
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
                                                $input = '<select class="form-control">';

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
                                            <div <?php echo $opClass?> >
                                            <br clear="all">
                                            <div class="form-group col-xs-12">
                                                <label class="col-xs-2 small "><?php echo $option['option_label']?></label>
                                                <div class="col-xs-7">
                                                    <?php echo $input; ?>
                                                </div>
                                            </div>
                                            <br clear="all">
                                            <hr>
                                            </div>

                                        <?php
                                        }
                                    }

                                    }
                                    ?>


                                </div>

                        </div>

                      <!--  <div class="col-md-4 inspector_view">

                            <div class="row clearfix">
                                <div class="col-md-12 column">

                                    <div id="assign_msg" style="display: none">
                                        <div class="col-sm-2"></div>
                                        <div class="alert col-lg-12 "></div>
                                        <br clear="all"/>

                                    </div>
                                    <form role="form" id="assign_list_form" name="assign_list_form"  class="form-horizontal" method="post">
                                        <input type="hidden" id="list_id" name="list_id" value="<?php /*echo $list_data['id']*/?>">
                                        <div class="form-group">
                                            <label class="col-sm-4 control-label" for="form_type">Inspector</label>

                                            <div class="col-sm-8">
                                                <select name="inspector[]" id="inspector" class="form-control"
                                                        multiple="multiple">
                                                    <?php
/*                                                    foreach ($inspectors as $inspector) {
                                                        */?>
                                                        <option
                                                            value="<?php /*echo $inspector['id'] */?>"><?php /*echo $inspector['name'] */?> </option>
                                                    <?php
/*                                                    }
                                                    */?>

                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-sm-4 control-label" for="form_type"></label>

                                            <div class="col-sm-4">
                                                <input type="button" class="btn btn-primary assign_list_btn_new"
                                                       name="" id="save" value="Assign List">

                                            </div>
                                        </div>
                                    </form>
                            </div>
                            </div>
                            <div class="panel-body">
                                <div class="dataTable_wrapper">
                                    <table class="table table-striped table-bordered table-hover ins_record_tbl">
                                        <thead>
                                        <tr>
                                            <th>Inspector</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
/*                                        if (is_array($assigned_data) && count($assigned_data) > 0) {
                                            foreach ($assigned_data as $list) {
                                                */?>
                                                <tr>
                                                    <td><?php /*echo $list['inspector']*/?></td>
                                                    <td>
                                                        <a href="#"  data-id="<?php /*echo $list['id']*/?>" data-type="aslist" class="btn btn-outline btn-danger ext_delete_btn">Remove Inspector</a>

                                                    </td>
                                                </tr>
                                            <?php
/*                                            }
                                        }
                                        */?>

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>-->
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


<?php
   foreach($notes as  $nkey=>$q_note)
   {
     ?>
       <div class="modal fade" id="myModal<?php echo $nkey?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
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


<div class="modal fade" id="pixModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                <h4 class="modal-title">Media</h4>
            </div>
            <div class="modal-body"><img src="" id="imagepreview" width="100%"></div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<script>

    $(document).ready(function(){

            $(".pop").on("click", function() {
                var src = $(this).data('src');
                var img_url = "<?php echo base_url()?>uploads/"+src+"";
               $('#imagepreview').attr('src', img_url); // here asign the image to the modal when the user click the enlarge link
               $('#pixModel').modal('show'); // imagemodal is the id attribute assigned to the bootstrap modal, then i use the show function
            });
})

</script>


