<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_t_add_task')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                     <?php echo lang('label_t_details')?>
                    </div>
                    <br clear="all">

                    <div class="row clearfix">
                        <div class="col-md-12 column">

                            <?php
                            if ($this->session->flashdata("success") !== FALSE) {
                                echo "<div  class='alert alert-success'>" . $this->session->flashdata("success") . "</div>";
                            }

                            if (isset($response) && $response == "error") {
                                echo "<div class= 'alert alert-danger ' >" . $msg . "</div>";
                            }
                            ?>

                            <form role="form" id="submit_form" name="submit_form"  class="form-horizontal" method="post" action="<?php echo base_url()?>admin/task/add_task">


                                <div class="form-group form_listing">

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_cat')?></label>
                                        <div class="col-sm-4">
                                        <select id="type_id" class="form-control t-category">
                                            <option value=""><?php echo lang('label_t_sel_cat')?></option>
                                            <?php
                                            foreach($categories as $category)
                                            {
                                             ?>
                                                <option value="<?php echo $category['id']?>" ><?php echo $category['type_name']?> </option>
                                            <?php
                                            }
                                            ?>

                                        </select>
                                        </div>
                                        <a href="#" data-toggle="modal" data-target="#catModal"><?php echo lang('label_t_add_cat')?></a>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_ins_list')?></label>
                                        <div class="col-sm-4">
                                        <select name="list_id" id="list_id" class="form-control ad-list">
                                            <option value=""><?php echo lang('label_t_sel_list')?></option>
                                            <?php
                                            foreach($questionnaire_list as $list)
                                            {
                                             ?>
                                                <option value="<?php echo $list['id']?>" <?php if($list['id']==$id) { echo "selected"; }?>><?php echo $list['list_title']?> </option>
                                            <?php
                                            }
                                            ?>

                                        </select>
                                        </div>
                                        <a href="<?php echo base_url()?>admin/question/add_list"><?php echo lang('label_t_add_list')?></a>
                                    </div>

                                    <div class="main_cont">
                                    <div class="form-group ">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_company')?></label>
                                        <div class="col-sm-4 ">
                                        <select name="company_id[]" id="company_id" class="form-control ad-company ">
                                            <option value=""><?php echo lang('label_t_set_company')?></option>
                                            <?php
                                            foreach($companies as $company)
                                            {
                                             ?>
                                                <option value="<?php echo $company['id']?>"><?php echo $company['company_name']?> </option>
                                            <?php
                                            }
                                            ?>

                                        </select>
                                        </div>
                                        <a href="<?php echo base_url()?>admin/company/add_company"><?php echo lang('label_t_add_company')?></a>
                                    </div>
                                   <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_ins_name')?></label>
                                        <div class="col-sm-4">
                                        <select name="inspector_id[]" id="inspector_id" class="form-control ad-inspector" multiple>
                                            <option value=""><?php echo lang('label_t_sel_ins')?></option>
                                            <?php
                                            foreach($inspectors as $inspector)
                                            {
                                             ?>
                                                <option value="<?php echo $inspector['id']?>"><?php echo $inspector['name']?> </option>
                                            <?php
                                            }
                                            ?>

                                        </select>
                                        </div>
<!--
                                        <div class="col-sm-2">
                                            <a href="#" class="btn btn-success add_more">Add more</a>
                                            <a href="#" class="btn btn-danger remove_more hide">Remove</a>
                                        </div>-->

                                    </div>
                                        <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_task_aud_name')?></label>
                                        <div class="col-sm-4">
                                        <select name="auditor_id[]" id="auditor_id" class="form-control ad-auditor">
                                            <option value=""><?php echo lang('label_t_sel_task_auditor')?></option>
                                            <?php
                                            foreach($inspectors as $inspector)
                                            {
                                             ?>
                                                <option value="<?php echo $inspector['id']?>"><?php echo $inspector['name']?> </option>
                                            <?php
                                            }
                                            ?>

                                        </select>
                                        </div>

                                        <div class="col-sm-2">
                                            <a href="#" class="btn btn-success add_more"><?php echo lang('label_add_more')?></a>
                                            <a href="#" class="btn btn-danger remove_more hide"><?php echo lang('label_remove')?></a>
                                        </div>

                                    </div>
                                        <hr>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_name')?></label>
                                        <div class="col-sm-4">
                                        <input type="text" name="task_name" id="task_name" value="" class="form-control">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_notes')?></label>
                                        <div class="col-sm-4">
                                        <textarea name="task_notes" id="task_notes" class="form-control"></textarea>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_due_date')?></label>
                                        <div class="col-sm-4">
                                        <input type="text" name="due_date" id="due_date" value="" class="form-control">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label"
                                               for="form_type"><?php echo lang('label_t_priority') ?></label>

                                        <div class="col-sm-4">

                                            <select name="priority" id="priority" class="form-control">

                                                <option value="1"><?php echo lang('label_t_low') ?></option>
                                                <option value="2"><?php echo lang('label_t_medium') ?></option>
                                                <option value="3"><?php echo lang('label_t_high') ?></option>

                                            </select>


                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_total_ins_points')?></label>

                                        <div class="col-sm-4">

                                            <select name="points_for_inspector" id="points_for_inspector" class="form-control">
                                               <option value="0"><?php echo lang('label_t_sel_ins_points')?></option>
                                               <option value="5">5</option>
                                               <option value="10">10</option>
                                               <option value="20">20</option>
                                               <option value="30">30</option>
                                               <option value="40">40</option>
                                               <option value="50">50</option>
                                               <option value="60">60</option>
                                               <option value="70">70</option>
                                               <option value="80">80</option>
                                               <option value="90">90</option>
                                               <option value="100">100</option>
                                            </select>


                                        </div>
                                    </div>




                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="submit" class="btn btn-primary assign_list_btn"
                                                   name="" id="save" value="<?php echo lang('label_t_add_task')?>">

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

<div class="modal fade" id="catModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
 <div class="modal-dialog">
     <div class="modal-content">
         <div class="modal-header">
             <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
             <h4 class="modal-title"><?php echo lang('label_t_add_com_cat')?></h4>
         </div>
         <div class="modal-body">
             <div  class='alert alert-success hidden cat_msg'>Category added successfuly</div>


                <div class="form-group">
                <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_cat_name')?></label>
                <div class="col-sm-6">
                    <input  type="text"  autocomplete="off" class="form-control" name="category_name" id="category_name" value="">
                </div>
            </div>
             <br clear="all">
             <br clear="all">
             <div class="form-group">
                    <label class="col-sm-4 control-label" for="form_type"></label>
                    <div class="col-sm-2">
                      <a href="#" class="btn btn-primary add_cat_btn"><?php echo lang('label_t_add_cat')?></a>

                    </div>
                </div>
             <br clear="all">

         </div>
         <div class="modal-footer">
             <button type="button"  class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
         </div>
     </div>
     <!-- /.modal-content -->
 </div>
 <!-- /.modal-dialog -->
</div>


<script type="text/javascript">



    $(document).ready(function() {
    // Generate a simple captcha

    $('#due_date').datetimepicker({ format:'YYYY-MM-DD HH:mm'})
       $('#inspector_id').multiselect();

    $('#submit_form').formValidation({
        message: 'This value is not valid',
        icon: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {
            list_id: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Please select List'
                    }
                }
            },
            company_id: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Please select company'
                    }
                }
            },
            task_name: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Task name is required'
                    }
                }
            },
            due_date: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'Due date is required'
                    }
                }
            }
        }
    })
        .on('success.form.fv', function (e) {
            if(!confirm('Do you want to create task(s)?'))
            {
                e.preventDefault();
            }

          /*  var $form = $(e.target);
            var bv = $form.data('formValidation');
            $.post($form.attr('action'), $form.serialize(), function (result) {
                console.log(result);
            }, 'json');*/
        });

        $('.add_more').bind('click', function () {
            add_more($(this));
        })

        $('.remove_more').bind('click', function(){
            remove_ele($(this));
        })

       /* $('.ad-company').bind('change', function () {
            var val = $(this).val();
            if (val != "") {
                var obj = $(this).parent().parent().next('.form-group').find('.ad-group')
                get_group_by_company_id(obj, val);
            }
        })
        */
        $('.t-category').bind('change', function () {
            var val = $(this).val();
            if (val != "") {
                var form_obj = $(this).parent().parent().next('.form-group');
                 var obj = $(this).parent().parent().next('.form-group').find('.ad-list')
                 var company_obj = $(form_obj).next('.main_cont').find('.ad-company');
                get_list_by_category_id(obj, val, company_obj);
            }
        })

        /*$('.ad-group').bind('change', function () {
            var val = $(this).val();
            if (val != "") {
                var obj = $(this).parent().parent().next('.form-group').find('.ad-inspector')
                get_inspector_by_group_id(obj, val);
            }
        })*/


});

    function add_more(obj) {
        var container = $(obj).closest('.main_cont').clone();
        $(obj).closest('.main_cont').find('.add_more').addClass('hide');
        $(obj).closest('.main_cont').find('.remove_more').removeClass('hide');

        container.find('#company_id').val("");
        container.find('#type_id').val("");
        container.find('#inspector_id').val("");
        container.find('.add_more').bind('click', function () {
            add_more($(this));
        })

        container.find('.remove_more').bind('click', function () {
            remove_ele($(this));
        })

       /* container.find('.ad-company').bind('change', function () {
            var val = $(this).val();
            if (val != "") {
                var obj = $(this).parent().parent().next('.form-group').find('.ad-group')
                get_group_by_company_id(obj, val);
            }
        })

        container.find('.ad-group').bind('change', function () {
            var val = $(this).val();
            if (val != "") {
                var obj = $(this).parent().parent().next('.form-group').find('.ad-inspector')
                get_inspector_by_group_id(obj, val);
            }
        })*/


        container.find('.t-category').bind('change', function () {
            var val = $(this).val();
            if (val != "") {
                var form_obj = $(this).parent().parent().next('.form-group');
                var obj = $(this).parent().parent().next('.form-group').find('.ad-list')
                var company_obj = $(form_obj).next('.main_cont').find('.ad-company');
                get_list_by_category_id(obj, val, company_obj);

                get_list_by_category_id(obj, val);
            }
        })

        $('.main_cont:last').after(container)
        avoid_hash();
    }

    function   remove_ele(obj)
    {
        $(obj).closest('.main_cont').remove();
    }
</script>