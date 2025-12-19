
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
                <h1 class="page-header"><?php echo lang('add_zone_task_btn')?></h1>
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

                            <form role="form" id="submit_form" name="submit_form"  class="form-horizontal" method="post" action="<?php echo base_url()?>admin/task/add_zone_task"  >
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
                                                    <input class="ajax-inspector-filter" name="inspector_id"  >

                                                    <!--<select name="inspector_id[]" id="inspector_id"class="multi-box" multiple>
                                                        <option value=""><?php /*echo lang('label_t_sel_ins')*/?></option>
                                                        <?php
/*                                                        foreach($inspectors as $inspector)
                                                        {
                                                            */?>
                                                            <option value="<?php /*echo $inspector['id']*/?>"><?php /*echo $inspector['name']*/?> </option>
                                                            <?php
/*                                                        }
                                                        */?>

                                                    </select>-->
                                                </div>




                                            </div>

                                    <div class="form-group required">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('zone')?></label>
                                        <div class="col-sm-4">
                                            <select name="zone_id"  id="zone_id" class="form-control" >
                                                <option value=""><?php echo lang("select_zone")?></option>
                                                <?php
                                                foreach ($zones as $zone)
                                                {
                                                    ?><option value="<?php echo $zone["id"]?>"><?php echo $zone["zone_name"]?></option> <?php
                                                }
                                                ?>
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
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="hidden" id="task_page" value="add">
                                            <input type="submit" class="btn btn-primary"
                                                   name="" id="save" value="<?php echo lang('add_zone_task_btn')?>">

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



</div>




<script type="text/javascript">

    var shift_ids="";

    $(document).ready(function() {

        $('.multi-box').select2();


        $('.ins_shift').each(function(){
            if($(this).is(":checked"))
            {
                shift_ids+=$(this).val()+",";
            }
        })
        shift_ids = shift_ids.substring(0, shift_ids.length - 1);



        $('.ajax-inspector-filter').select2({
            placeholder: "<?php echo lang("select_inspectors")?>",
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
                    if(data.response=="success"){

                        $.each(data.data, function(index, item){
                            results.push({
                                id: item.id,
                                text: item.first_name
                            });
                        });
                    }

                    return {
                        results: results
                    };


                }
            }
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
            zone_id: {
                row: '.col-sm-4',
                excluded: false,
                validators: {
                    notEmpty: {
                        message: '<?php echo lang("zone_error_msg")?>'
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