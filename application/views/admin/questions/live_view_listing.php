<div class="form-group form_listing">


    <?php
    foreach ($data as $key => $question) {
        ?>
        <div class="form-group ">
            <label class="col-xs-2 control-label">Question#<?php echo($key + 1) ?></label>

            <div class="col-xs-10"><?php echo $question['question_desc'] ?> ?</div>
        </div>


        <?php
        $options = $question['options'];
        if (is_array($options) && count($options) > 0) {
            foreach ($options as $option) {

                $input = '';
                $required = "";

                if ($option['is_required'] == 1)
                    $required = "required";

                $input_type = $option['option_type'];
                if ($input_type == 'text') {
                    $input = '<input type="text" class="form-control" name="' . $option['description'] . '"  ' . $required . ' >';
                } else if ($input_type == 'password') {
                    $input = '<input type="password" class="form-control" name="' . $option['description'] . '"  ' . $required . '>';
                } else if ($input_type == 'textarea') {
                    $input = '<textarea class="form-control" name="' . $option['description'] . '"  ' . $required . '></textarea>';
                } else if ($input_type == 'time') {
                    $input = '<input type="text" class="form-control time_txt" ' . $required . ' name="' . $option['description'] . '" >';
                } else if ($input_type == 'date') {
                    $input = '<input type="text" class="form-control date_txt"  ' . $required . ' name="' . $option['description'] . '">';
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
                            $input .= '<label class="checkbox-inline" '.$tooltip.'><input name="checbox[]" type="checkbox" value="' . $element['value'] . '" ' . $is_selected . '>' . $element['value'] . '</label>';
                        }
                    }
                } else if ($input_type == 'radio') {
                    $extra_elements = $option['extra_options'];
                    $input = '';
                    if (is_array($extra_elements) && count($extra_elements) > 0) {
                        foreach ($extra_elements as $element) {

                            if ($element['is_selected'] == 1)
                                $is_selected = 'checked = "checked"';

                            $tooltip = '';
                            if ($element['valication_code'] != "") {
                                $tooltip = ' data-toggle="tooltip" title="' . $element['valication_code'] . '"';
                            }


                            $input .= '<label class="radio-inline" '.$tooltip.'><input  type="radio" value="' . $element['value'] . '" ' . $is_selected . '>' . $element['value'] . '</label>';
                        }
                    }
                } else if ($input_type == 'drop_down') {
                    $extra_elements = $option['extra_options'];
                    $input = '<select class="form-control">';

                    if (is_array($extra_elements) && count($extra_elements) > 0) {
                        foreach ($extra_elements as $element) {

                            $tooltip = '';
                            if ($element['valication_code'] != "") {
                                $tooltip = ' data-toggle="tooltip" title="' . $element['valication_code'] . '"';
                            }

                            if ($element['is_selected'] == 1)
                                $is_selected = 'selected = "selected"';

                            $input .= '<option  '.$tooltip.' value="' . $element['value'] . '" ' . $is_selected . '>' . $element['value'] . '</option>';
                        }
                    }
                    $input .= '</select>';
                }

                ?>
                <br clear="all">
                <div class="form-group col-xs-12">
                    <label class="col-xs-2 small "></label>

                    <div class="col-xs-7">
                        <?php echo $input; ?>
                    </div>
                </div>
                <br clear="all">

            <?php
            }
        }
    }
    ?>


</div>