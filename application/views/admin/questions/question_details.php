<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">   <?php echo $question_data['question_desc']?> Details </h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                       <?php // echo $list_data['list_title']?>
                    </div>
                    <br clear="all">

                    <div class="row clearfix">
                        <div class="col-md-12 column">
                            <div class="form-group form_listing">


                                <?php
                                foreach($data as $key=>$question)
                                {
                                    $options = $question['options'];
                                    if(is_array($options) && count($options)>0)
                                    {
                                        foreach($options as $option)
                                        {

                                            $input = '';
                                             $required = "";
                                            $warning = "";

                                            $request_to_Attend = "";

                                            if($option['is_required']==1)
                                                $required = "required";

                                            if($option['description']=="warning")
                                            {
                                                $warning = "Warning";
                                            }

                                            if($option['description']=="request to attend")
                                            {
                                                $warning = "Request to attend";
                                            }


                                            $input_type = $option['option_type'];

                                            if ($input_type == 'warning') {
                                                $input = '<input type="text" class="form-control" name="' . $option['description'] . '"  ' . $required . ' value="' . $option['option_label'] . '" >';
                                            } else if ($input_type == 'request_to_attend') {
                                                $input = '<input type="text" class="form-control" name="' . $option['description'] . '"  ' . $required . ' value="' . $option['option_label'] . '" >';
                                            } else if ($input_type == 'text') {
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

                                                        $tooltip = '';
                                                        if ($element['valication_code'] != "") {
                                                            $tooltip = ' data-toggle="tooltip" title="' . $element['valication_code'] . '"';
                                                        }

                                                        if ($element['is_selected'] == 1)
                                                            $is_selected = 'checked = "checked"';

                                                        $input .= '<label class="radio-inline" '.$tooltip.'><input  type="radio" value="' . $element['value'] . '" '.$is_selected.'>' . $element['value']  . '</label>';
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

                                         ?>
                                            <br clear="all">
                                            <div class="form-group col-xs-12">
                                                <label class="col-xs-2 small "></label>
                                                <div class="col-xs-7">
                                                    <?php echo $input; ?><?php if($warning!=""){ echo $warning; }?>
                                                    <?php if($request_to_Attend!=""){ echo $request_to_Attend; }?>
                                                </div>
                                            </div>
                                            <br clear="all">
                                            <hr>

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

<script>
    $(document).ready(function () {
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


