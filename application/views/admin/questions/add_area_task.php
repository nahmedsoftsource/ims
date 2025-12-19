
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
        margin: 20px 0;
        overflow: hidden;
        background-color: #e5e5e5;
    }
</style>
<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('add_area_task_heading')?></h1>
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
                        <div class="col-md-10 column col-sm-offset-1">

                            <?php
                            if ($this->session->flashdata("success") !== FALSE) {
                                echo "<div  class='alert alert-success'>" . $this->session->flashdata("success") . "</div>";
                            }

                            if (isset($response) && $response == "error") {
                                echo "<div class= 'alert alert-danger ' >" . $msg . "</div>";
                            }
                            ?>

                            <form role="form" id="submit_form" name="submit_form"  class="form-horizontal" method="post" action="<?php echo base_url()?>admin/task/add_area_task"  >
                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>


                                <div class="form-group form_listing">
                                    <div class="form-group">
                                                <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_shift')?></label>
                                                <div class="col-sm-4">
                                                    <?php
                                                    foreach($groups as $group)
                                                    {
                                                        ?><label class="checkbox-inline"><input type="checkbox"   value="<?php echo $group['id']?>" class="ins_shift"   checked data-type="task"> <?php echo $group['group_name']?></label><?php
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
                                                        foreach($inspectors as $inspector)
                                                        {
                                                            ?>
                                                            <option value="<?php echo $inspector['id']?>"><?php echo $inspector['name']?> </option>
                                                            <?php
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
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_cat')?></label>
                                        <div class="col-sm-4">
                                        <select id="category_id" name="category_id" class="form-control ">

                                            <?php
                                            foreach($categories as $category)
                                            {
                                                if($category["id"]==8){
                                                    ?>
                                                    <option value="<?php echo $category['id']?>"  ><?php echo $category['type_name']?> </option>
                                                    <?php
                                                }
                                            }
                                            ?>

                                        </select>
                                        </div>
                                    </div>

                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('task_area')?></label>
                                        <div class="col-sm-4">
                                        <select name="area_id[]"  id="area_id" class="multi-box" multiple >
                                            <?php
                                            foreach ($areas as $area)
                                            {
                                              ?><option value="<?php echo $area["id"]?>"><?php echo $area["area_name"]?></option> <?php
                                            }
                                            ?>
                                        </select>
                                        </div>
                                    </div>

                                    <div class="divider"></div>






                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_type')?></label>
                                        <div class="col-sm-4">
                                            <select id="inspection_type_id" name="inspection_type_id" class="form-control ">

                                                <?php
                                                foreach($inspection_types as $inspection_type)
                                                {
                                                    ?>
                                                    <option value="<?php echo $inspection_type['id']?>" ><?php echo $inspection_type['ins_type_name']?> </option>
                                                    <?php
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

                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_t_s_date')?></label>
                                        <div class="col-sm-4">
                                            <div class='input-group date' id='datetimepicker6'>
                                                <input type='text' class="form-control task_date_range" id="start_date_time" name="start_date_time"  value="<?php echo date('Y-m-d h A', time())?>"/>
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
                                                <input type='text' class="form-control task_date_range" id="due_date" name="due_date" />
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
                                            <textarea name="task_notes" id="task_notes" class="form-control"></textarea>
                                        </div>
                                    </div>

                                   <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="hidden" id="task_page" value="add">
                                            <input type="submit" class="btn btn-primary"
                                                   name="" id="save" value="<?php echo lang('add_area_task_btn')?>">

                                        </div>
                                       <div class="col-sm-4 text-danger area-container hidden">Areas already assigned to fazlu</div>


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



</div>




<script type="text/javascript">



    $(document).ready(function() {

        $('.multi-box').select2();

        $(".search_company_by_license_no").bind("keyup change", function () {
            if($(this).val()!="")
            {
                $(".search_error_msg").addClass("hidden");
                $(".permit_search_error_msg").addClass("hidden");
            }

        })

        $("#searchVenue").on("keyup", function() {
            var value = $(this).val();

            $("table.searched_permits_tbl tr").each(function(index) {
                if (index !== 0) {

                    $row = $(this);

                    var id = $row.find("td:last").text();

                    if (id.indexOf(value) !== 0) {
                        $row.hide();
                    }
                    else {
                        $row.show();
                    }
                }
            });
        });

        $("#searchSubVenue").on("keyup", function() {
            var value = $(this).val();

            $("table.searched_subvenue_tbl tr").each(function(index) {
                if (index !== 0) {

                    $row = $(this);

                    var id = $row.find("td:last").text();

                    if (id.indexOf(value) !== 0) {
                        $row.hide();
                    }
                    else {
                        $row.show();
                    }
                }
            });
        });

       // getPermitsFromEPermit();

        //bind search permit by no

        $(".search_epermit_by_id").bind("click", function () {
            if($(".permitNoField").val()!="")
            {
                searchPermitByPermitID();
                $(".show_permi_no_msg").addClass("hidden");
            }else {

                $(".show_permi_no_msg").html("Please enter permit no.");
                $(".show_permi_no_msg").removeClass("hidden");
            }

        });

        $(".search_subvenue_btn").bind("click", function () {
            if($(".subvenueField").val()!="")
            {
                searchSubvenueByName();
                $(".subvenue-error").addClass("hidden");
            }else {

                $(".subvenue-error").html("Please enter subvenue name.");
                $(".subvenue-error").removeClass("hidden");
            }

        });


        $(".clear_permit_filters").bind("click", function () {
            $("#epermit_adv_est_search")[0].reset();
            $("#epermit_adv_est_search").data('formValidation').resetForm();
            $(".epermit_searched_est_container").find("tbody").empty();
            $(".searched_permits_tbl").find("tbody").empty()
            $(".searched_permit_panel").addClass("hidden");
            $(this).addClass("hidden");


        });

        $(".permit_date_range").bind("change", function () {

            console.log("here");
            if($("#permit_start_date").val()!="" && $("#permit_expire_date").val()!="")
            {
                getEstablishmentEpermitByID();
            }
        })

        $(".search_est_btn").bind("click", function () {
             var err_msg = "Search establishments";
            //err_msg = "بحث عن الشركات";
            $('.searched_est_container').find('tbody').html('<tr><td colspan=4><span>'+err_msg+'</span></td></tr>')


            $("#establishmentModal").modal("show");
        });

         $(".subvenue_est_btn").bind("click", function () {
             var err_msg = "Search establishments";
            //err_msg = "بحث عن الشركات";
            $('.searched_subvenue_container').find('tbody').html('<tr><td colspan=4><span>'+err_msg+'</span></td></tr>')
            $('.searched_subvenue_tbl').find('tbody').html('')
            $("#adv_subvenue_search")[0].reset();

            $("#subvenueModal").modal("show");
        });

        $(".epermit_est_btn").bind("click", function () {


            var err_msg = "Search establishments";
            //err_msg = "بحث عن الشركات";
            $('.searched_est_container').find('tbody').html('<tr><td colspan=4><span>'+err_msg+'</span></td></tr>')


            $("#epermitModal").modal("show");
        });

        //add epermit type selection

        $(".type_selection").bind("change", function () {
            $(".company_address_txt").val("");
            if($(this).val()=="epermit"){

                $(".selected_establishment").html("");
                $(".searched_establishment").html("<p>No establishment selected</p>");

                $(".license_establishments").addClass("hidden");
                $(".subvenue_container").addClass("hidden");
                $(".epermit_establishments").removeClass("hidden");
                $(".license_establishment_container").addClass("hidden");

                if($(".permit_tbl  > tbody > tr").length > 0 )
                {
                    $(".permit_tbl").removeClass("hidden");
                }else {
                    $(".permit_tbl").addClass("hidden");
                }

            }else if($(this).val()=="subvenue")
            {


                $(".epermit_searched_establishment").html("<p>No establishment selected</p>");
                $(".selected_establishments_epermits").html("");
                $(".admin_selected_permits_container").html("");

                $(".epermit_establishments").addClass("hidden");
                $(".license_establishments").addClass("hidden");
                $(".epermit_date_range").addClass("hidden");
                $(".license_establishment_container").addClass("hidden");
                $(".permit_tbl").find("tbody").empty();
                $(".permit_tbl").addClass("hidden");

                $(".subvenue_container").removeClass("hidden");

            }
            else {

                $(".epermit_searched_establishment").html("<p>No establishment selected</p>");
                $(".selected_establishments_epermits").html("");
                $(".admin_selected_permits_container").html("");

                $(".epermit_establishments").addClass("hidden");
                $(".subvenue_container").addClass("hidden");
                $(".license_establishments").removeClass("hidden");
                $(".epermit_date_range").addClass("hidden");
                $(".license_establishment_container").removeClass("hidden");
                $(".permit_tbl").find("tbody").empty();
                $(".permit_tbl").addClass("hidden");

            }
        })

        $('.ajax-activity-filter').select2({
            placeholder: "Select Activity Code",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/company/searchActivityCodeByName/",
                dataType: 'json',
                quietMillis: 100,
                data: function (term) {
                    return {
                        query: term,
                        csrf_dtcm_token:csrf_token
                    };
                },
                results: function (data) {
                    var results = [];
                    $.each(data.data, function(index, item){
                        results.push({
                            id: item.id,
                            text: item.text
                        });
                    });
                    return {
                        results: results
                    };
                }
            }
        });

        
        $(".task_date_range").bind("change, blur", function () {
            checkForInspectorAvailabilityForAreaAndInspector();
         })

        $("#inspector_id").bind("change", function () {
            checkForInspectorAvailabilityForAreaAndInspector();
        });

        $("#area_id").bind("change", function () {
            checkForInspectorAvailabilityForAreaAndInspector();
        });

        $('.ins_shift').each(function(){
            if($(this).is(":checked"))
            {
                shift_ids+=$(this).val()+",";
            }
        })
        shift_ids = shift_ids.substring(0, shift_ids.length - 1);

        $('.add_co_btn').bind("click", function () {
            $('.co_ins_container').removeClass("hidden");
            $(this).addClass("hidden");
            $(".remove_co_btn").removeClass("hidden")
        })

        $('.remove_co_btn').bind("click", function () {
            $(".ajax-co-inspector-filter").select2("val", "");
            $('.co_ins_container').addClass("hidden");
            $(this).addClass("hidden");
            $(".add_co_btn").removeClass("hidden")
            checkForInspectorAvailabilityForAreaAndInspector();
        })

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
            checkForInspectorAvailabilityForAreaAndInspector();
        });

        $('#datetimepicker8').datetimepicker({ format:'DD/MM/YYYY', useCurrent: false });
        $('#datetimepicker9').datetimepicker({
            format:'DD/MM/YYYY',
            useCurrent: false,//Important! See issue #1075
            minDate: moment().subtract(1,'d')
        });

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

        //epermit start and end date

        /*$("#datetimepicker8").on("dp.change", function (e) {
            $('#epermit_adv_est_search').formValidation('revalidateField', 'start_date_time');
            var d  = new Date(e.date);
            d.setHours(d.getHours()+1);

            $('#datetimepicker9').data("DateTimePicker").minDate(d);
        });

        $("#datetimepicker9").on("dp.change", function (e) {
            $('#epermit_adv_est_search').formValidation('revalidateField', 'due_date');
            $('#datetimepicker8').data("DateTimePicker").maxDate(e.date);
        });*/

        $("#datetimepicker8").on("dp.change", function (e) {
            $('#epermit_adv_est_search').formValidation('revalidateField', 'permit_start_date');
        });
        $("#datetimepicker9").on("dp.change", function (e) {
            $('#epermit_adv_est_search').formValidation('revalidateField', 'permit_expire_date');
        });



        $('#submit_form').formValidation({

        message: 'This value is not valid',
        icon: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {
            inspector_id: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("label_t_v1")?>'
                    }
                }
            },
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
            },
            area_id: {
                row: '.col-sm-4',
                excluded: false,
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("area_error_msg")?>'
                    },
                }
            }
        }
    })


        $('.t-category').bind('change', function () {
            var val = $(this).val();
            if (val != "") {
                var form_obj = $(this).parent().parent().next('.form-group');
                 var obj = $(this).parent().parent().next('.form-group').find('.ad-list')
                 var company_obj = $(form_obj).next('.main_cont').find('.ad-company');
                get_list_by_category_id(obj, val, company_obj);
            }
        })



        $('#epermit_adv_est_search').formValidation({
            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                permit_category: {
                    validators: {
                        notEmpty: {
                            message: 'Category is required'
                        }
                    }
                },
                permit_start_date: {
                    validators: {
                        notEmpty: {
                            message: 'Start date is required'
                        }
                    }
                },permit_expire_date: {
                    validators: {
                        notEmpty: {
                            message: 'Expiry date is required'
                        }


                    }
                },est_license_no: {
                    enabled: false,
                    validators: {
                        notEmpty: {
                            message: 'License no or establishment title or address is required'
                        }


                    }
                },est_title: {
                    enabled: false,
                    validators: {
                        notEmpty: {
                            message: 'License no or establishment title or address is required'
                        }


                    }
                },est_address: {
                    enabled: false,
                    validators: {
                        notEmpty: {
                            message: 'License no or establishment title or address is required'
                        }


                    }
                },
                searchEstablishments: {
                    // All the email address field have emailAddress class
                    selector: '.estFields',
                    validators: {
                        callback: {
                            message: ' ',
                            callback: function(value, validator, $field) {
                                var isEmpty = true,
                                    // Get the list of fields
                                    $fields = validator.getFieldElements('searchEstablishments');
                                //console.log($fields);
                                for (var i = 0; i < $fields.length; i++) {
                                    if ($fields.eq(i).val() !== '') {
                                        isEmpty = false;
                                        break;
                                    }
                                }

                                if (!isEmpty) {
                                     validator.updateStatus('searchEstablishments', validator.STATUS_VALID, 'callback');
                                    return true;
                                }

                                return false;
                            }
                        },
                        searchEstablishments: {
                            message: ' '
                        }
                    }
                }


            }
        }).on('err.field.fv', function(e, data) {

                console.log("yes here too");
                var messages = data.fv.getMessages(data.element);
                var show_single_msg = false;
                for (var i in messages) {

                    if(messages[i] == " ")
                    {
                        show_single_msg =  true;
                        break;
                    }
                }
                if(show_single_msg)
                {
                    $(".permit_search_error_msg").html("<p>Please enter License Number/Establishment Name/Establishment Address.</p>");
                    $(".permit_search_error_msg").removeClass("hidden");
                }
            }).on('success.form.fv', function (e) {
            $(".permit_search_error_msg").addClass("hidden");
            e.preventDefault();
            getPermitAdvSearchedCompanies();
        });

        $('#adv_est_search').formValidation({
            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                searchEstablishmentsFields: {
                    // All the email address field have emailAddress class
                    selector: '.estSearchFields',
                    validators: {
                        callback: {
                            message: ' ',
                            callback: function(value, validator, $field) {
                                var isEmpty = true,
                                    // Get the list of fields
                                    $fields = validator.getFieldElements('searchEstablishmentsFields');
                                //console.log($fields);
                                for (var i = 0; i < $fields.length; i++) {
                                    if ($fields.eq(i).val() !== '') {
                                        isEmpty = false;
                                        break;
                                    }
                                }

                                if (!isEmpty) {
                                     validator.updateStatus('searchEstablishmentsFields', validator.STATUS_VALID, 'callback');
                                    return true;
                                }

                                return false;
                            }
                        },
                        searchEstablishmentsFields: {
                            message: ' '
                        }
                    }
                }


            }
        })
            .on('err.field.fv', function(e, data) {


                var messages = data.fv.getMessages(data.element);
                var show_single_msg = false;
                for (var i in messages) {

                    if(messages[i] == " ")
                    {
                        show_single_msg =  true;
                        break;
                    }
                }
                if(show_single_msg)
                {
                    $(".search_error_msg").html("<p>Please enter License Number/Establishment Name/Establishment Address.</p>");
                    $(".search_error_msg").removeClass("hidden");
                }
             })
            .on('success.form.fv', function (e) {
                $(".search_error_msg").addClass("hidden");
            e.preventDefault();
            getAdvSearchedCompanies();
        });


        //subvenue form validation function

        $('#adv_subvenue_search').formValidation({
            message: 'This value is not valid',
            icon: {
                valid: 'glyphicon glyphicon-ok',
                invalid: 'glyphicon glyphicon-remove',
                validating: 'glyphicon glyphicon-refresh'
            },
            fields: {
                subvenueSearchEstablishmentsFields: {
                    // All the email address field have emailAddress class
                    selector: '.subVenueestSearchFields',
                    validators: {
                        callback: {
                            message: ' ',
                            callback: function(value, validator, $field) {
                                var isEmpty = true,
                                    // Get the list of fields
                                    $fields = validator.getFieldElements('subvenueSearchEstablishmentsFields');

                                console.log($fields);
                                //console.log($fields);
                                for (var i = 0; i < $fields.length; i++) {
                                    if ($fields.eq(i).val() !== '') {
                                        isEmpty = false;
                                        break;
                                    }
                                }
                                if (!isEmpty) {
                                     validator.updateStatus('subvenueSearchEstablishmentsFields', validator.STATUS_VALID, 'callback');
                                    return true;
                                }

                                return false;
                            }
                        },
                        subvenueSearchEstablishmentsFields: {
                            message: ' '
                        }
                    }
                }


            }
        })
            .on('err.field.fv', function(e, data) {

                var messages = data.fv.getMessages(data.element);
                var show_single_msg = false;
                for (var i in messages) {

                    if(messages[i] == " ")
                    {
                        show_single_msg =  true;
                        break;
                    }
                }
                if(show_single_msg)
                {
                    $(".subvenue_search_error_msg").html("<p>Please enter License Number/Establishment Name/Establishment Address.</p>");
                    $(".subvenue_search_error_msg").removeClass("hidden");
                }
             })
            .on('success.form.fv', function (e) {
                $(".subvenue_search_error_msg").addClass("hidden");
            e.preventDefault();

                getAdvSearchedCompaniesForSubvenue();
        });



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

    function checkForInspectorAvailabilityForAreaAndInspector()
    {
        var start_date = $("#start_date_time").val();
        var end_date = $("#due_date").val();
        var inspectorID = $("#inspector_id").val();
        var area_id = $("#area_id").val();
        var coinspectors = "";

        if(start_date!="" && end_date!="" && inspectorID!="")
        {
            if(!$('.co_ins_container').hasClass("hidden"))
            {
                coinspectors = $(".ajax-co-inspector-filter").select2("val");
            }



            if( xhr != null ) {
                xhr.abort();
                xhr = null;
            }

            $('.date_availabity_msg').addClass("hidden");
            xhr  = $.ajax({
                url: base_url + "admin/inspector/checkForInspectorAvailability/",
                type: "POST",
                data: {'start_date':start_date, 'end_date':end_date, inspectorID:inspectorID, coinspectors:coinspectors, areaID:area_id,  csrf_dtcm_token:csrf_token },
                success: function (data) {

console.log("here");
                    if(data.response=='success')
                    {
                        var content = "";
                        var total_rec = data.data.length;
                        $.each(data.data, function (index, value) {
                            content+=value.first_name+" inactive from "+value.inactive_sdate+" to "+value.inactive_edate+"<br/>";
                        })

                        if(content!="")
                        {
                            $('.date_availabity_msg').removeClass("hidden");
                            $(".date_availabity_msg").html(content);

                        }
                    }

                    if(data.area_response=="success")
                    {
                        $(".area-container").removeClass("hidden");
                        $(".area-container").html(data.area_msg);
                        $("#save").addClass("disabled");
                        $("#save").attr("disabled", true)

                    }else {
                        $(".area-container").addClass("hidden");
                        $(".area-container").html("");
                        $("#save").removeClass("disabled");
                        $("#save").attr("disabled", false)
                    }

                },
                error: function () {
                }
            });

        }

    }









</script>