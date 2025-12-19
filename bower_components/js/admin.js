 var shift_ids = "";

//loader dialog
 var waitingDialog = waitingDialog || (function ($) {
         'use strict';

         // Creating modal dialog's DOM
         var $dialog = $(
             '<div class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-hidden="true" style="padding-top:15%; overflow-y:visible;">' +
             '<div class="modal-dialog modal-m">' +
             '<div class="modal-content">' +
             '<div class="modal-header"><h3 style="margin:0;"></h3></div>' +
             '<div class="modal-body">' +
             '<div class="progress progress-striped active" style="margin-bottom:0;"><div class="progress-bar" style="width: 100%"></div></div>' +
             '</div>' +
             '</div></div></div>');

         return {
             /**
              * Opens our dialog
              * @param message Custom message
              * @param options Custom options:
              * 				  options.dialogSize - bootstrap postfix for dialog size, e.g. "sm", "m";
              * 				  options.progressType - bootstrap postfix for progress bar type, e.g. "success", "warning".
              */
             show: function (message, options) {
                 // Assigning defaults
                 if (typeof options === 'undefined') {
                     options = {};
                 }
                 if (typeof message === 'undefined') {
                     message = 'Loading';
                 }
                 var settings = $.extend({
                     dialogSize: 'm',
                     progressType: '',
                     onHide: null // This callback runs after the dialog was hidden
                 }, options);

                 // Configuring dialog
                 $dialog.find('.modal-dialog').attr('class', 'modal-dialog').addClass('modal-' + settings.dialogSize);
                 $dialog.find('.progress-bar').attr('class', 'progress-bar');
                 if (settings.progressType) {
                     $dialog.find('.progress-bar').addClass('progress-bar-' + settings.progressType);
                 }
                 $dialog.find('h3').text(message);
                 // Adding callbacks
                 if (typeof settings.onHide === 'function') {
                     $dialog.off('hidden.bs.modal').on('hidden.bs.modal', function (e) {
                         settings.onHide.call($dialog);
                     });
                 }
                 // Opening dialog
                 $dialog.modal();
             },
             /**
              * Closes dialog
              */
             hide: function () {
                 $dialog.modal('hide');
             }
         };

     })(jQuery);


 $(document).ready(function() {

    avoid_hash();




    $('.delete_btn').bind('click', function(){
        var id = $(this).data('id');
        var type = $(this).data('type');
        var obj = $(this).parent().parent();
        delete_obj(id, type, obj);
    })

     $('.delete_admin_group_btn').bind('click', function(){
        var id = $(this).data('id');
        var type = $(this).data('type');
        var obj = $(this).parent().parent();
         delete_admin_group_obj(id, type, obj);
    })

     //bind delete group buton
     $('.delete_group_btn').bind('click', function(){
        var id = $(this).data('id');
        var obj = $(this).parent().parent();
        delete_group_obj(id, obj);
    })

    $('.delete_question').bind('click', function(){
        var id = $(this).data('id');
        var type = $(this).data('type');
        var obj = $('#questions_panel'+id);
        delete_obj(id, type, obj);
    })

    $('.ext_delete_btn').bind('click', function(){
        var id = $(this).data('id');
        var type = $(this).data('type');
        var obj = $(this).parent().parent();
        var list_id = $('#list_id').val();
        delete_obj(id, type, obj, list_id);


    })

    $('.switch-lang-btn').bind('click', function () {
        var lang = $(this).data("lang");
        switchLanguage(lang);
    })

    $('.add_group_btn').bind('click', function () {
        if ($.trim($('#group_name').val()) != "") {
            addNewInspectorGroup($.trim($('#group_name').val()));
        }
    })

    $('.add_area_btn').bind('click', function () {
        if ($.trim($('#area_name').val()) != "") {
            addNewArea($.trim($('#area_name').val()));
        }
    })
    $('.add_cat_btn').bind('click', function () {
        if ($.trim($('#category_name').val()) != "") {
            addNewCategory($.trim($('#category_name').val()));
        }
    })



    $('.approve_request_btn').bind('click', function () {
        var id = $(this).data('id');
        var obj = $(this).parent().parent();
        approveRequest(id, obj);
    })

    $('#filter_company').bind('change', function () {
      var category_id = $('#filter_category').val();
        filterCompany($(this).val(), category_id);
    })

    $('#filter_category').bind('change', function () {
      var filter_val = $('#filter_company').val();
      var category_id = $(this).val();
        filterCompany(filter_val, category_id);
    })

    $('#completed_task_filter').bind('change', function () {
        var val = $.trim($(this).val());
        var cat = $('#company_filter_category').val();
        filterTaskByStatus(val, cat);
    })

    $('#company_filter_category').bind('change', function () {
        var val = $.trim($(this).val());
        var status = $('#completed_task_filter').val();
        filterTaskByStatus(status, val);
    })

    $('#completed_task_company_filter').bind('change', function () {
        var val = $.trim($(this).val());
        filterTaskByCompany(val,'company');
    })
    $('#task_inspector_filter').bind('change', function () {
        var val = $.trim($(this).val());
        filterTaskByCompany(val,'inspector');
    })

    $('.specific_category').bind('click', function () {
       filterTasks();
    })

     $('.include_epermit_checkbox').bind('click', function () {
       filterTasks();
    })

     $('.task_type_selectbox').bind('change', function () {


         $(".license_task").removeClass("hidden");
         $(".subvenue_dropdown").addClass("hidden");
         $(".task_assignment_container").addClass("hidden");
         $(".area-listing-box").addClass("hidden");
         $(".freelance_driver_conatiner").addClass("hidden");
         $(".zone-listing-box").addClass("hidden");
         $(".ajax-subvenue-filter").find("span").html("Sub Venue");
         $("#subvenueID").val("");
         $("#area_id").val("");
         $("#task_assignment").val("");


         if($(this).val() == "individual_driver"){
             $(".freelance_driver_conatiner").removeClass("hidden");
             $(".license_task").addClass("hidden");

         }else if($(this).val() == "license"){
             $(".task_assignment_container").removeClass("hidden");
         }else if($(this).val() == "subvenue"){
             $(".subvenue_dropdown").removeClass("hidden");
         }
         else if($(this).val()=="area_task"){
             $(".area-listing-box").removeClass("hidden");
         }else if($(this).val()=="zone_task"){
             $(".zone-listing-box").removeClass("hidden");

         }


        /* if($(this).is(":checked")){
           $(".license_task").addClass("hidden");
           $(".freelance_driver_conatiner").removeClass("hidden");
        }else {

           $(".freelance_driver_conatiner").addClass("hidden");
           $(".license_task").removeClass("hidden");
       }*/

         filterTasks();
    });

    $('.inspector_details').bind('click', function () {
        var id = $(this).data('id');
        getInspectorRecord(id);
    })

    $('.company_details').bind('click', function () {
        var id = $(this).data('id');
        getCompanyRecord(id);
    })

    $('.filter_category').bind('click', function () {
        var id = $(this).data('id');
        filterCompany('company', id);
    })

    $('#filter_inspector').bind('click', function () {
        var id = $(this).data('id');
        filterInspector($(this).val());
    })

    $('.assign_list_btn').bind('click', function(){
       assign_list_to_inspector_ajax('no');
    })

    $('#inspector_tasks_filter').bind('change', function(){
        var company_id = $('#inspector_company_filter').val();
       get_inspector_task_filters($(this).val(), company_id);
    })

    $('#inspector_company_filter').bind('change', function(){
        var status = $('#inspector_tasks_filter').val();
       get_inspector_task_filters(status, $(this).val());
    })
    $('#violation_task_company_filter').bind('change', function(){
       get_violation_task_filters($(this).val());
    });

    $('#violation_task_company_filter_report').bind('change', function(){
       get_violation_task_filters_report($(this).val(), 'violation');
    });

    $('#warning_task_company_filter_report').bind('change', function(){
       get_violation_task_filters_report($(this).val(), 'warning');
    });

    $('.violation_warning_chk').bind('click', function(){
       get_violation_task_filters('');
    });

    $('#warning_task_company_filter').bind('change', function(){
       get_warning_task_filters($(this).val());
    })

    $('#company_tasks_filter').bind('change', function(){
        if ($(this).val() != "") {
            get_company_task_filters($(this).val());
        }
    })
    $('#company_completed_tasks_filter').bind('change', function(){
        if ($(this).val() != "") {
            get_company_task_filters_by_result($(this).val());
        }
    })

    $('#company_inspector_filter').bind('change', function(){
       get_company_task_filters_by_inspector($(this).val());
    })

    $('.assign_list_btn_new').bind('click', function(){
       assign_list_to_inspector_ajax('refresh');
    })
    $('.ins_report_type').bind('change', function(){
       var id = $(this).val();
       //var inspector_id  = $('#inspector_id').val();
      // get_inspector_report_details(id);
        if(id!="")
        {
            window.location.href = base_url+"admin/reports/inspector_report_details/"+id+"";
        }

    })

    $('.comp_report_type').bind('change', function(){
       var id = $(this).val();
      if(id!="")
      {
          window.location.href = base_url+"admin/reports/company_report_details/"+id+"";
      }
      //get_company_report_details(id);

    })

    $('#inspector_rating_filter').bind('click', function(){
        var id = $(this).val();
        filter_inspector_rating(id);
    })

    $('#violation_filter').bind('change', function(){
        var id = $(this).val();
        filter_violation_report(id);
    })
    $('.get_inspector_detail_btn').bind('click', function(){
        var id = $(this).data('id')
       getInspectorDetailById(id);
    })
    
    $('.ins_shift').bind('click', function () {

         shift_ids = "";
       var obj = $('.inspectors_dropdown');

        $('.ins_shift').each(function(){
            if($(this).is(":checked"))
           {
               shift_ids+=$(this).val()+",";
           }
        })

        var co_obj = $('#auditor_id');
        var ins_obj = $('#inspector_id');

        $(co_obj)
            .find('option').not(":first")
            .remove()
            .end();

        $(ins_obj)
            .find('option').not(":first")
            .remove()
            .end();

       if(shift_ids!="")
       {
           shift_ids = shift_ids.substring(0, shift_ids.length - 1);
           getInspectorsByShift(shift_ids, obj);
       }
     })


    $('.ajax-company-filter').bind('keyup keypress blur change', function(){
        var query = $(this).val();
        if($.trim(query)!="")
        {
            searchCompanyByName(query);
        }
     })

    $('.company_address_txt').bind('keyup', function(){
        var query = $(this).val();
        if($.trim(query)!="")
        {
            if($("#category_id").val()=="holidayhome"){

                var box = bootbox.alert("Please change category to search for Establishments");
                setTimeout(function() {
                    // be careful not to call box.hide() here, which will invoke jQuery's hide method
                    box.modal('hide');
                }, 3000);
            }else {
                searchCompanyByAddress(query);
            }
        }else {
            if($(".type_selection").val() =="epermit"){

                $('.epermit_searched_establishment').html("");
            }else{
                $('.searched_establishment').html("");
            }
        }
     })

    $('.activity_code_txt').bind('keyup keypress blur change', function(){
        searchActivityCode($(this).val());
     })
    $('.est_search_btn').bind('click', function(){
        getAdvSearchedCompanies();
    })

     $('.adv_permit_est_search_btn').bind('click', function(){
        getPermitAdvSearchedCompanies();
    })
    $('.remove_est').bind('click', function(){
        removeEstablishmentItem($(this))
    })


    /*
    * Task Filters for listing and result
    * **/

    $('.task_filter').bind('change', function(){
        filterTasks();
    })

    $('.clear_filters').bind('click', function(){
        $('#task_filters')[0].reset();
        $(".select2").select2("val", "");
        $(".ajax-company-filter").find("span").html("All Companies")
        $(".freelance_driver_conatiner").addClass("hidden");
        $(".subvenue_dropdown").addClass("hidden");
        $(".license_task").removeClass("hidden");
        $(".task_range_date").val("");
        $(".area-listing-box").addClass("hidden");
        $(".zone-listing-box").addClass("hidden");
        $("#area_id").val("");
        $(".task_assignment_container").addClass("hidden");
        $(".dst-details-container").addClass("hidden");
        $(".ajax-subvenue-filter").find("span").html("Sub Venue");
        $("#subvenueID").val("");
        $("#task_assignment").val("");
        filterTasks();

        //$(this).addClass("hidden");

    })

     $('.clear_dst_filters').bind('click', function(){
        $('#task_filters')[0].reset();
        $(".select2").select2("val", "");
        $(".ajax-dst-company-filter").find("span").html("All Companies")
        $(".freelance_driver_conatiner").addClass("hidden");
        $(".subvenue_dropdown").addClass("hidden");
        $(".license_task").removeClass("hidden");
        $(".task_range_date").val("");
        $(".area-listing-box").addClass("hidden");
        $(".zone-listing-box").addClass("hidden");
        $("#area_id").val("");
        $(".task_assignment_container").addClass("hidden");
        $(".ajax-subvenue-filter").find("span").html("Sub Venue");
        $("#subvenueID").val("");
        $("#task_assignment").val("");
        filterTasksForDST();

        //$(this).addClass("hidden");

    })

    $('.search_est_by_license_no').bind('keyup keypress blur change', function(){
        var query = $(this).val();
            filterTasks();

    })
    $('.search_by_vms_refno').bind('keyup keypress blur change', function(){
        var query = $(this).val();
            filterTasks();

    })

     $('.search_by_vms_refno_for_dst').bind('keyup keypress blur change', function(){
         filterTasksForDST();

    })

    $('.assign-task-by-map').bind('click', function(){
        assignTaskByMap();

    })


    $('.company_detail_btn').bind('click', function(){
        getCompanyDetailById($(this).data("id"));
    })

     //expired license alert

     $(".donnot-show-alert").bind("click", function () {
        hideExpiredLicenseAlert()
     });

});

function loginAdmin()
{
	
	var uname 	=  $.trim($('#login_form [name="username"]').val());
	var password = $.trim($('#login_form [name="password"]').val());
	var loginType = $.trim($('#login_form [name="login_type"]').val());


	if(uname == "")
	{
		$('#error_txt').html('user name is required!');
		$('#login_form [name="username"]').focus();
        $('#error_container').removeClass("hidden").slideDown(1000)
	}
	else if(password=="") {
        $('#error_txt').html('password is required!');
        $('#login_form [name="password"]').focus();
        $('#error_container').removeClass("hidden").slideDown(1000)
    }
    else if(loginType=="")
    {
        $('#error_txt').html('Please select login type!!');
        $('#login_form [name="login_type"]').focus();
        $('#error_container').removeClass("hidden").slideDown(1000)

    }
	else
	{	

		$("#login_form").submit();
        return;

		
        $('#error_container').addClass('hidden');
        $.ajax({
            url: base_url+"admin/login/loginAdmin/",
            type: "POST",
            data:{"admin_name":uname, 'admin_password':password , 'loginType':loginType, csrf_dtcm_token:csrf_token} ,
            dataType: "JSON",
            success: function(data){

                if(data.response=="success")
                {
                    window.location.href=base_url+"admin/dashboard";
                }
                else if(data.response=="mandatory")
                {
                    $('#error_txt').html('user name or password is missing!');
                    $('#error_container').slideDown(500);
                }
                else
                {
                    $('#error_txt').html('invalid user name or password	!');
                    $('#error_container').removeClass('hidden');
                    $('#error_container').slideDown(500);
                }
            },
            error: function(){}
        });
	}
	
}


function assign_list_to_inspector_ajax(refresh)
{


    $('#assign_msg .alert').removeClass('alert-success, alert-danger');
    $('#assign_msg').fadeOut();
    var formdata = $('#assign_list_form').serialize();
    formdata+="&csrf_dtcm_token="+csrf_token;
    $.ajax({
        url: base_url + "admin/question/assign_list_to_inspector_ajax/",
        type: "POST",
        data: {"formdata":formdata},
        dataType: "JSON",
        success: function (data) {
            if (data.response == "success") {
                  $('#assign_msg .alert').addClass('alert-success')
                  $('#assign_msg .alert').html('List assigned successfully')
                if(refresh=='refresh')
                {
                    var list_id = $('#assign_list_form [name="list_id"]').val();
                    render_inspector_list(list_id);
                }

            }
            else {
                $('#assign_msg .alert').addClass('alert-danger')
                 $('#assign_msg .alert').html(data.msg)

            }
            $('#assign_msg').fadeIn();
        },
        error: function () {
        }
    });
}



function get_violation_task_filters(company_id)
{


    $.ajax({
            url: base_url + "admin/violation/filter_violation_by_company/",
            type: "POST",
            data: {"company_id": company_id ,csrf_dtcm_token:csrf_token},
            success: function (data) {
                $('#violation_container').html(data);
                $('.view-evidence-btn').bind("click", function () {
                    var id = $(this).data("id");
                    getViolationAttachedMedia(id);
                })
                $('.record_tbl').DataTable({
                    responsive: true,
                    paging: false,
                    info:false,
                    "order": []
                });

                $(".vms_details_btn").bind('click', function () {
                    getViolationDetailsFromVMS($(this));
                })

            },
            error: function () {
            }
        });
}

function get_violation_task_filters_report(company_id, type)
{
    var inspector_id= $('#inspector_id').val();
    $.ajax({
            url: base_url + "admin/inspector/filter_violation_warning_by_company/",
            type: "POST",
            data: {"company_id": company_id, 'type':type, 'inspector_id':inspector_id, csrf_dtcm_token:csrf_token},
            success: function (data) {
                var activeClass = "warning_filter_tbl";
                if(type=='violation')
                    activeClass = "violation_filter_tbl";

                $('.'+activeClass+'').html(data);

                $('.'+activeClass+' .record_tbl_spec').DataTable({
                    dom: 'Bfrtip',
                    buttons: [
                        'excelHtml5',
                        'csvHtml5',
                        'pdfHtml5',
                        'print'
                    ],
                    responsive: true,
                    paging: false,
                    info: false
                });
                avoid_hash();


            },
            error: function () {
            }
        });
}

function get_warning_task_filters(company_id)
{
    $.ajax({
            url: base_url + "admin/warning/filter_warning_by_company/",
            type: "POST",
            data: {"company_id": company_id, csrf_dtcm_token:csrf_token},
            success: function (data) {
                $('.warning_filter_tbl').html(data);
                $('.record_tbl').DataTable({
                    responsive: true,
                    paging: false,
                    info: false,
                    "order": []
                });

                $('.company_details').bind('click', function () {
                    var id = $(this).data('id');
                    getCompanyRecord(id);
                })

                $('.inspector_details').bind('click', function () {
                        var id = $(this).data('id');
                        getInspectorRecord(id);
                    })


            },
            error: function () {
            }
        });
}


function addNewInspectorGroup(group_name) {

    $.ajax({
        url: base_url + "admin/inspector/add_new_inspector_group/",
        type: "POST",
        data: {"group_name": group_name, csrf_dtcm_token:csrf_token},
        success: function (data) {
            if (data.response == "success") {

                var content = '<li><a tabindex="0"><label class="checkbox"><input type="checkbox" value="' + data.group_id + '">' + group_name + '</label></a></li>'
                $('.multiselect-container').append(content);
                avoid_hash();

                $('.group_msg').removeClass('hidden');


                setTimeout(function () {
                    $('.group_msg').addClass('hidden');
                    $('#myModal').modal('hide');
                }, 1000);

            }
        },
        error: function () {
        }
    });
}

 function switchLanguage(lang) {

    $.ajax({
        url: base_url + "admin/dashboard/changeLanguage/",
        type: "POST",
        data: {"language": lang, csrf_dtcm_token:csrf_token},
        success: function (data) {
            if (data.response == "success") {

                location.reload();
            }
        },
        error: function () {
        }
    });
}

 function updateUserPassword()
 {
     $(".update-msg-box").html("");
     $(".update-msg-box").removeClass("alert alert-success alert-danger")

     var old_pass = $('#submit_form [name="old_password"]').val();
     var new_pass = $('#submit_form [name="new_password"]').val();

     $.ajax({
         url: base_url + "admin/dashboard/changePassword/",
         type: "POST",
         data: {"old_pass": old_pass, 'new_pass':new_pass, csrf_dtcm_token:csrf_token},
         success: function (data) {
             if (data.response == "success") {
                 $(".update-msg-box").addClass("alert alert-success");
                 $(".update-msg-box").html(data.msg);
                 $("#submit_form")[0].reset();


             }else{
                 $(".update-msg-box").addClass("alert alert-danger");
                 $(".update-msg-box").html(data.msg);


             }
         },
         error: function () {
         }
     });

 }


function addNewArea(area_name) {

    $.ajax({
        url: base_url + "admin/company/add_new_area/",
        type: "POST",
        data: {"area_name": area_name, csrf_dtcm_token:csrf_token},
        success: function (data) {
            if (data.response == "success") {

                var content = '<option value="'+data.area_id+'" selected>'+area_name+'</option>'
                $('#area_id').append(content);
                avoid_hash();

                $('.group_msg').removeClass('hidden');


                setTimeout(function () {
                    $('.group_msg').addClass('hidden');
                    $('#myModal').modal('hide');
                }, 1000);

            }
        },
        error: function () {
        }
    });
}

function addNewCategory(type_name) {

    $.ajax({
        url: base_url + "admin/company/add_new_category/",
        type: "POST",
        data: {"type_name": type_name, csrf_dtcm_token:csrf_token},
        success: function (data) {
            if (data.response == "success") {

                var content = '<option value="'+data.type_id+'" selected>'+type_name+'</option>'
                $('#type_id').append(content);
                avoid_hash();

                $('.cat_msg').removeClass('hidden');


                setTimeout(function () {
                    $('.cat_msg').addClass('hidden');
                    $('#catModal').modal('hide');
                }, 1000);

            }
        },
        error: function () {
        }
    });
}


function get_company_task_filters(type)
{
    var company_id = $('#company_id').val();

    $.ajax({
            url: base_url + "admin/company/filter_individual_company/",
            type: "POST",
            data: {"type": type, 'company_id':company_id, csrf_dtcm_token:csrf_token},
            success: function (data) {
                $('.company_filter_tbl').html(data);
                $('.record_tbl_spec').DataTable({
                    dom: 'Bfrtip',
                    buttons: [
                        'excelHtml5',
                        'csvHtml5',
                        'pdfHtml5',
                        'print'
                    ],
                    responsive: true,
                    paging: false,
                    info: false
                });

            },
            error: function () {
            }
        });
}

function get_company_task_filters_by_result(status)
{
    var company_id = $('#company_id').val();

    $.ajax({
            url: base_url + "admin/company/filter_individual_company_by_result/",
            type: "POST",
            data: {"status": status, 'company_id':company_id, 'inspector_id':'', csrf_dtcm_token:csrf_token },
            success: function (data) {
                $('.company_filter_tbl').html(data);
                $('.record_tbl_spec').DataTable({
                           dom: 'Bfrtip',
                           buttons: [
                               'excelHtml5',
                               'csvHtml5',
                               'pdfHtml5',
                               'print'
                           ],
                           responsive: true,
                           paging: false,
                           info: false
                       });

            },
            error: function () {
            }
        });
}

function get_company_task_filters_by_inspector(inspector_id)
{
    var company_id = $('#company_id').val();
    var status = $('#company_completed_tasks_filter').val();

    $.ajax({
            url: base_url + "admin/company/filter_individual_company_by_result/",
            type: "POST",
            data: {"status": status, 'company_id':company_id, 'inspector_id':inspector_id, csrf_dtcm_token:csrf_token },
            success: function (data) {
                $('.company_filter_tbl').html(data);
                $('.record_tbl_spec').DataTable({
                           dom: 'Bfrtip',
                           buttons: [
                               'excelHtml5',
                               'csvHtml5',
                               'pdfHtml5',
                               'print'
                           ],
                           responsive: true,
                           paging: false,
                           info: false
                       });

            },
            error: function () {
            }
        });
}
function filterCompany(type, category_id)
{
    $.ajax({
        url: base_url + "admin/company/filter_company/",
        type: "POST",
        data: {"type": type, 'category':category_id, csrf_dtcm_token:csrf_token},
        success: function (data) {
            $('.company_filter_tbl').html(data);
            $('.record_tbl').DataTable({
                responsive: true,
                paging: false,
                info: false,
                "order": []
            });

            $('.filter_category').bind('click', function(){
                var  id = $(this).data('id');
                filterCompany('company', id);
            })
            avoid_hash();
        },
        error: function () {
        }
    });
}

function filterTaskByStatus(status, category)
{
    var type = $('#type').val();
    $.ajax({
        url: base_url + "admin/task/filter_tast_by_status/",
        type: "POST",
        data: {"status": status, 'category':category, 'type':type, csrf_dtcm_token:csrf_token},
        success: function (data) {
            $('.company_filter_tbl').html(data);
            $('.record_tbl').DataTable({
                responsive: true,
                paging: false,
                info: false,
                "order": []
            });
            avoid_hash();
            $('.specific_category').bind('click', function () {
                  filterTasks();
               })

            $('.task_result_btn').bind('click', function(){
                var task_id = $(this).data('task-id');
                var list_id = $(this).data('list-id');
                getTaskResultDetails(task_id, list_id);


            })

            $('.delete_btn').bind('click', function(){
                var id = $(this).data('id');
                var type = $(this).data('type');
                var obj = $(this).parent().parent();
                delete_obj(id, type, obj);
            })



           /* $('.filter_category').bind('click', function(){
                var  id = $(this).data('id');
                filterCompany('company', id);
            })*/
        },
        error: function () {
        }
    });
}

function filterTaskByCompany(id, request_type)
{
    var type = $('#type').val();
    var category = $('#completed_task_filter').val();
    $.ajax({
        url: base_url + "admin/task/filter_tast_by_company/",
        type: "POST",
        data: {"id": id,'type':type, 'request_type':request_type, 'category':category, csrf_dtcm_token:csrf_token},
        success: function (data) {
            $('.company_filter_tbl').html(data);
            $('.record_tbl').DataTable({
                responsive: true,
                paging: false,
                info: false,
                "order": []
            });
            avoid_hash();
            $('.specific_category').bind('click', function () {
                  filterTasks();
               })

            $('.task_result_btn').bind('click', function(){
                var task_id = $(this).data('task-id');
                var list_id = $(this).data('list-id');
                getTaskResultDetails(task_id, list_id);


            })


            $('.delete_btn').bind('click', function(){
                var id = $(this).data('id');
                var type = $(this).data('type');
                var obj = $(this).parent().parent();
                delete_obj(id, type, obj);
            })

           /* $('.filter_category').bind('click', function(){
                var  id = $(this).data('id');
                filterCompany('company', id);
            })*/
        },
        error: function () {
        }
    });
}

function filter_inspector_rating(id)
{
    var inspector_id = $('#inspector_id').val();

    $.ajax({
        url: base_url + "admin/inspector/filter_ins_rating_by_company/",
        type: "POST",
        data: {"company_id": id,'inspector_id':inspector_id, csrf_dtcm_token:csrf_token},
        success: function (data) {
            $('.rating_filter_tbl').html(data);
            $('.rating_filter_tbl .record_tbl_spec').DataTable({
                responsive: true,
                paging: false,
                info: false
            });
            avoid_hash();
            $('.specific_category').bind('click', function () {
                   filterTasks();
               })


           /* $('.filter_category').bind('click', function(){
                var  id = $(this).data('id');
                filterCompany('company', id);
            })*/
        },
        error: function () {
        }
    });
}

function filterInspector(group_id)
{
    $.ajax({
        url: base_url + "admin/inspector/filter_inspector/",
        type: "POST",
        data: {"group_id": group_id, csrf_dtcm_token:csrf_token},
        success: function (data) {
            $('.inspector_filter_tbl').html(data);
            $('.record_tbl').DataTable({
                responsive: true,
                paging: false,
                info: false,
                "order": []
            });


            $(".pop").on("click", function () {
                var src = $(this).data('src');
                var img_url = "<?php echo base_url()?>uploads/" + src + "";
                $('#imagepreview').attr('src', img_url); // here asign the image to the modal when the user click the enlarge link
                $('#pixModel').modal('show'); // imagemodal is the id attribute assigned to the bootstrap modal, then i use the show function
            });

            $('.show_map').bind('click', function () {
                lat = $(this).data('lat');
                lng = $(this).data('long');

                initialize(lat, lng)
            })

            $('.get_inspector_detail_btn').bind('click', function(){
                   var id = $(this).data('id')
                  getInspectorDetailById(id);
               })



        },
        error: function () {
        }
    });
}

function getInspectorDetailById(id)
{
    $.ajax({
        url: base_url + "admin/inspector/getInspectorDetailById/",
        type: "POST",
        data: {"id": id, csrf_dtcm_token:csrf_token},
        success: function (data) {
        //$('#pixModel').modal('show');

            if(data.response=="success")
            {
                ins_data = data.data;
                $('#ins_modal').html(ins_data.name+"'s details");
                $('#ins_dis_name').html(ins_data.name);
                $('#ins_current_status').html(ins_data.status);
                $('#ins_name').html(ins_data.name);
                $('#ins_emp_id').html(ins_data.employee_id);
                $('#ins_email').html(ins_data.email);
                $('#ins_no').html(ins_data.contact_no);
                $('#ins_uname').html(ins_data.username);
                $('#ins_hos').html(ins_data.hos_name);
                $('#ins_hos_con').html(ins_data.hos_contact_no);
                $('#ins_hos_email').html(ins_data.hos_email);
                $('#ins_job').html(ins_data.job);
                $('#ins_dept').html(ins_data.department);
                $('#ins_shift').html(ins_data.shift);
                $('#ins_assigned_cat').html(ins_data.categories);
               /* $('#ins_role').html(ins_data.role);*/

                $("#incidentInspectorModal").modal("show");

            }
            else
            {
                alert("No record found!");
            }

        },
        error: function () {
        }
    });
}


function render_inspector_list(list_id)
{
    $.ajax({
        url: base_url + "admin/question/render_inspector_list/",
        type: "POST",
        data: {"list_id":list_id, csrf_dtcm_token:csrf_token},
        success: function (data) {
        //  $('.inspector_view').html('');
          $('.inspector_view').html(data);

            $('.ins_record_tbl').DataTable({
                responsive: true,
                paging: false,
                info: false,
                searching: false
            });

            $('#inspector').multiselect();

            $('.ext_delete_btn').unbind('click');
            $('.ext_delete_btn').bind('click', function () {
                var id = $(this).data('id');
                var type = $(this).data('type');
                var obj = $(this).parent().parent();
                var list_id = $('#list_id').val();
                delete_obj(id, type, obj, list_id);
             })

            $('.assign_list_btn_new').unbind('click');
            $('.assign_list_btn_new').bind('click', function(){
                 assign_list_to_inspector_ajax('refresh');
              })





        },
        error: function () {
        }
    });
}

function get_group_by_company_id(obj, company_id)
{

    $.ajax({
        url: base_url + "admin/task/get_group_by_company_id/",
        type: "POST",
        data: {"company_id":company_id, csrf_dtcm_token:csrf_token},
        success: function (data) {
            $(obj)
              .find('option')
              .remove()
              .end()
              .append('<option value="" selected>Select Group</option>')
              .val('');
            var  content ='<option value="'+data.data.id+'">'+data.data.group_name+'</option>'
            $(obj).append(content);
        },
        error: function () {
        }
    });
}

function getInspectorsByShift(shift_ids, obj)
{

    $(".shift-loader").removeClass("hidden");
    $.ajax({
        url: base_url + "admin/inspector/getInspectorsByShift/",
        type: "POST",
        data: {"shift_ids":shift_ids, csrf_dtcm_token:csrf_token},
        success: function (data) {
                var content = "";

                    $.each(data.data, function(index, value){
                        content+='<option value="'+value.id+'">'+value.first_name+'</option>'
                    })
                    $(obj).append(content);
            setTimeout(function () {
                $(".shift-loader").addClass("hidden");
            }, 1000)

     },
        error: function () {
        }
    });
}

function   searchCompanyByAddress(query)
{

    $('.est-loader').removeClass("hidden");
    var category_id = $('#category_id').val();

    if( xhr != null ) {
        xhr.abort();
        xhr = null;
    }

    xhr  = $.ajax({
        type: 'POST',
        data: {"query":query, 'category_id':category_id, csrf_dtcm_token:csrf_token},
        url: base_url + "admin/company/getCompanyByAddress/",
        success: function(data) {
            if(data.response=="success")
            {
                var content = '';
                var page_type = $('#task_page').val();
                var ele_type = "checkbox";
                var mainclass = "checkbox";

                if(page_type=="edit")
                {
                    ele_type = "radio";
                    mainclass = "radio";
                }

                $.each(data.data, function(index, value){

                   var checked="";

                    if($(".type_selection").val() !="epermit") {
                        $('.selected_establishment li').each(function (i) {
                            if ($(this).data('id') == value.id) {
                                checked = "checked";
                            }
                        });
                    }

                    content+='<div class="'+mainclass+'">'
                       +'<input type="'+ele_type+'" id="lblc'+value.id+'" name="est"  value="'+value.id+'" data-id="'+value.id+'"  data-title="'+value.company_name+'" data-license-no="'+value.license_info+'" data-type="'+$(".type_selection").val()+'" class="filtered_establishment" '+checked+'>'
                        +'<label for="lblc'+value.id+'">'+value.company_name+'</label>'
                    +'</div>'
                })
                //check if type is epermit
                if($(".type_selection").val() =="epermit"){

                    $('.epermit_searched_establishment').html(content);
                }else{
                    $('.searched_establishment').html(content);
                }


                $('.filtered_establishment').unbind('click');

                if($(".type_selection").val() =="epermit"){

                   /* $('.filtered_establishment').bind('click', function(){
                        getEstablishmentEpermitByID();

                     });*/

                    $('.filtered_establishment').bind('click', function(){
                        if($(this).is(":checked"))
                        {
                            addEstablishmentItem($(this), ele_type);
                        }
                        else
                        {
                            removeEstablishmentItem($(this))
                        }

                    })

                }else{
                    $('.filtered_establishment').bind('click', function(){
                        if($(this).is(":checked"))
                        {
                            addEstablishmentItem($(this), ele_type);
                        }
                        else
                        {
                            removeEstablishmentItem($(this))
                        }

                    })
                }



                 setTimeout(function () {
                     $('.est-loader').addClass("hidden");
                 }, 1000);
            }
            else
            {

                if($(".type_selection").val() =="epermit"){

                    $('.epermit_searched_establishment').html('No establishment found.');
                }else{
                    $('.searched_establishment').html('No establishment found.');
                }

                setTimeout(function () {
                    $('.est-loader').addClass("hidden");
                }, 1000);
            }
        },
        error:function(e){
            // Error
        }
    });



}

 function   searchActivityCode(query)
{

    $('.ac-loader').removeClass("hidden");

    if( xhr != null ) {
        xhr.abort();
        xhr = null;
    }

    xhr  = $.ajax({
        type: 'POST',
        data: {"query":query, csrf_dtcm_token:csrf_token},
        url: base_url + "admin/company/searchActivityCodeByID/",
        success: function(data) {
            if(data.response=="success")
            {
                var content = "";


                $.each(data.data, function (index, value) {

                    var checked = "";
                    if(selectedActivityCodes[value.id])
                    {
                        checked = "checked";
                    }
                    content +=' <li>'
                        +'<div class="checkbox checkbox-primary">'
                    +'<input id="'+value.id+'"   name="activity_codes[]" type="checkbox" value="'+value.id+'"  class="activity_code_btn" '+checked+' data-id="'+value.id+'" >'
                    +'<label for="'+value.id+'">'
                    +value.activity_code+' '+value.activity_name
                    +' </label>'

                    +'</div>'
                    +'</li>';
                })
                    $('.activity_codes_container').html(content);
                    $('.activity_code_btn').bind("click", function () {

                    var id = $(this).data("id");
                    if($(this).is(":checked"))
                    {
                        selectedActivityCodes[id] = id;
                    }else
                    {
                        if(selectedActivityCodes[id])
                        {
                            delete selectedActivityCodes[id];
                        }
                    }
                })

            }
            else{
                $('.activity_codes_container').html("<li>No activity code found!</li>");
            }

            setTimeout(function () {
                $(".ac-loader").addClass("hidden");
            }, 1000)

        },
        error:function(e){
            // Error
        }
    });



}

function   searchCompanyByName(query)
{



    if( xhr != null ) {
        xhr.abort();
        xhr = null;
    }

    xhr  = $.ajax({
        type: 'POST',
        data: {"query":query, csrf_dtcm_token:csrf_token},
        url: base_url + "admin/company/searchCompanyByName/",
        success: function(data) {
            if(data.response=="success")
            {


            }
            else
            {
                //$('.searched_establishment').html('No establishment found.')
            }
        },
        error:function(e){
            // Error
        }
    });



}

function   searchTaskByLicenseNo(query)
{
    var type = $('#type').val();
    if( xhr != null ) {
        xhr.abort();
        xhr = null;
    }

    xhr  = $.ajax({
        type: 'POST',
        data: {"query":query, 'type':type, csrf_dtcm_token:csrf_token},
        url: base_url + "admin/task/searchTaskByCompanyLicenseNo/",
        success: function(data) {
            $('.company_filter_tbl').html(data);
            $('.record_tbl').DataTable({
                responsive: true,
                paging: false,
                info: false,
                "order": []
            });
            avoid_hash();
            $('.specific_category').bind('click', function () {
                filterTasks();
            })

            $('.task_result_btn').bind('click', function(){
                var task_id = $(this).data('task-id');
                var list_id = $(this).data('list-id');
                getTaskResultDetails(task_id, list_id);


            })

            $('.delete_btn').bind('click', function(){
                var id = $(this).data('id');
                var type = $(this).data('type');
                var obj = $(this).parent().parent();
                delete_obj(id, type, obj);
            })


        },
        error:function(e){
            // Error
        }
    });



}


function   filterTasks(zoneAssignmentID)
{


    $('.filter-loader').removeClass("hidden");
    var type = $('#type').val();
    var syn_with_vms = $('#syn_with_vms').val();
    if( xhr != null ) {
        xhr.abort();
        xhr = null;
    }

    // var formdata = $('#task_filters').serialize()+"&type="+type+"&syn_with_vms="+syn_with_vms+"&csrf_dtcm_token="+csrf_token+"";

    var formdata = $('#task_filters').serialize();

    if( typeof zoneAssignmentID !='undefined'  && zoneAssignmentID && parseInt(zoneAssignmentID) >0 ){
        formdata+="&zoneAssignmentID="+zoneAssignmentID+"";
    }else {

        $("#zoneAssignmentID").val("");
    }
    xhr  = $.ajax({
        type: 'POST',
        data: {"formdata":formdata, 'type':type, "syn_with_vms":syn_with_vms, csrf_dtcm_token:csrf_token},
        url: base_url + "admin/task/filterTask/",
        success: function(data) {


            $('#task_container').html(data);
            $('.record_tbl').DataTable({
                responsive: true,
                paging: false,
                info: false,
                "order": []
            });
            avoid_hash();

            $(".zone-task-listing-btn").bind("click", function () {
               var zoneAssignmentID = $(this).data("id");
                $("#zoneAssignmentID").val(zoneAssignmentID);
                filterTasks(zoneAssignmentID);
                //$("#zone_id").val(zoneID).trigger("change")

            });

            $(".zone-summary-btn").bind("click", function () {
               var ZoneAssignmentID = $(this).data("id");
               getZoneAssignmentSummary(ZoneAssignmentID);

            });

            $('.specific_category').bind('click', function () {
             filterTasks();
            });

            $(".freelance_driver_detail_btn").bind("click", function () {
                var id = $(this).data("id");
                getDriverProfileByID(id);
            });


            $('.task_result_btn').bind('click', function(){
                var task_id = $(this).data('task-id');
                var list_id = $(this).data('list-id');
                getTaskResultDetails(task_id, list_id);


            })

            $('.delete_btn').bind('click', function(){
                var id = $(this).data('id');
                var type = $(this).data('type');
                var obj = $(this).parent().parent();
                delete_obj(id, type, obj);
            });



            $('.cancel-on-way-btn').bind('click', function () {
                askToCancelOnWay($(this));
            })

            if(parseInt(syn_with_vms)==0)
            {
                $('.approve_est_btn').bind('click', function(){
                    selObj =  $(this).parent().parent();
                    $("#company_id").val($(this).data('company-id'));
                    $("#task_id").val($(this).data('task-id'));
                    $("#inspector_id").val($(this).data('inspector-id'));
                    $("#company_name").val($(this).data('company-name'));
                    $("#company_name_arb").val($(this).data('company-name-arb'));
                    var cat_id = $(this).data('cat-id');
                    var cat_name = $(this).data('cat-name');

                    var arr = {id: cat_id, text:cat_name}

                    $('.approved_categories').select2('data', arr);
                })
            }

               setTimeout(function () {
                   $('.filter-loader').addClass("hidden");

                   if($("#inspector_listing").val()!=null   || $('#company_listing_filter').val()!=""   || $('form#task_filters [name="category"]').val()!="" || $('form#task_filters [name="inspection_type_id"]').val()!=""  || ( $('form#task_filters [name="task_status"]').length > 0 && $('form#task_filters [name="task_status"]').val()!=""  ) || ( $('form#task_filters [name="license_no"]').length > 0 &&  $('form#task_filters [name="license_no"]').val()!="" )  || $('form#task_filters [name="start_date"]').val()!="" || $('form#task_filters [name="end_date"]').val()!=""   || ( $("#reference_no").length > 0 && $("#reference_no").val() !="undefined"   )  || ($('form#task_filters [name="complete_result"]').length > 0 && $('form#task_filters [name="complete_result"]').val()!="undefined") || ($('form#task_filters [name="task_assignment"]').length  > 0 && $('form#task_filters [name="task_assignment"]').val()!="") || ( $('form#task_filters [name="driverID"]').length  > 0 && $('form#task_filters [name="driverID"]').val()!="undefined" ) || $('form#task_filters [name="task_type"]').val()!="")
                   {
                       if($(".clear_filters").hasClass("hidden"))
                       {
                           $(".clear_filters").removeClass("hidden");
                       }

                   }else{
                       $(".clear_filters").addClass("hidden");
                   }



               }, 1000)



        },
        error:function(e){
            // Error
        }
    });



}

function   askToCancelOnWay(obj)
{
    var task_ID = obj.data("id");

    $.ajax({
        type: 'POST',
        data: {"task_ID":task_ID, csrf_dtcm_token:csrf_token},
        url: base_url + "admin/task/askInspectorToCancelOnWay/",
        success: function(data) {
            var msg = "Message sent successfully to inspector(s)";
            if(data.site_lang == "arabic")
            {
            msg = "تم بعث الرسالة  للمفتش بنجاح";
            }
            var box = bootbox.alert(msg);
            setTimeout(function() {
                // be careful not to call box.hide() here, which will invoke jQuery's hide method
                box.modal('hide');
            }, 3000);

        },
        error:function(e){
            // Error
        }
    });



}

 function   filterInspectorsByStatus()
{
    var insStatus = $("#ins_status").val();

    if(insStatus=="Inactive")
    {
        $('.inactive_ranger').removeClass("hidden");
    }else{
        $("#inactive_from").val("");
        $("#inactive_to").val("");
        $('.inactive_ranger').addClass("hidden");

    }

    var formdata = $("#ins_form").serialize();
    $.ajax({
        type: 'POST',
        data: {"formdata":formdata, csrf_dtcm_token:csrf_token},
        url: base_url + "admin/inspector/filterInspectorsByStatus/",
        success: function(data) {
            $('#inspector_container').html(data);
            $('.record_tbl').DataTable({
                responsive: true,
                paging: false,
                info: false,
                "order": []
            });

            $('.active_inactive').bind('click', function(){
                var id = $(this).data("id");
                $(".success-msg").addClass("hidden")
                getInspectorActiveInActiveDuration(id);
            })


            $(".pop").on("click", function () {
                var src = $(this).data('src');
                var img_url = "<?php echo base_url()?>uploads/" + src + "";
                $('#imagepreview').attr('src', img_url); // here asign the image to the modal when the user click the enlarge link
                $('#pixModel').modal('show'); // imagemodal is the id attribute assigned to the bootstrap modal, then i use the show function
            });

            $('.show_map').bind('click', function () {
                lat = $(this).data('lat');
                lng = $(this).data('long');

                initialize(lat, lng)
            })

            $('.get_inspector_detail_btn').bind('click', function(){
                var id = $(this).data('id')
                getInspectorDetailById(id);
            })







            avoid_hash();
          },
        error:function(e){
            // Error
        }
    });



}

 function   filterInspectorByDateRange()
{
    var insStatus = $("#ins_status").val();
    var start_date = $('#inactive_from').val();
    var end_date = $('#inactive_to').val();

    $.ajax({
        type: 'POST',
        data: {"status":insStatus, start_date:start_date, end_date:end_date, csrf_dtcm_token:csrf_token},
        url: base_url + "admin/inspector/filterInspectorByDateRange/",
        success: function(data) {
            $('.inspector_filter_tbl').html(data);
            $('.record_tbl').DataTable({
                responsive: true,
                paging: false,
                info: false,
                "order": []
            });

            $('.active_inactive').bind('click', function(){
                var id = $(this).data("id");
                $(".success-msg").addClass("hidden");
                getInspectorActiveInActiveDuration(id);
            })

            $(".pop").on("click", function () {
                var src = $(this).data('src');
                var img_url = "<?php echo base_url()?>uploads/" + src + "";
                $('#imagepreview').attr('src', img_url); // here asign the image to the modal when the user click the enlarge link
                $('#pixModel').modal('show'); // imagemodal is the id attribute assigned to the bootstrap modal, then i use the show function
            });

            $('.show_map').bind('click', function () {
                lat = $(this).data('lat');
                lng = $(this).data('long');

                initialize(lat, lng)
            })

            $('.get_inspector_detail_btn').bind('click', function(){
                var id = $(this).data('id')
                getInspectorDetailById(id);
            })

            avoid_hash();
          },
        error:function(e){
            // Error
        }
    });



}

function approveUnLicensedEstablishment(selObj)
{
    var company_id = $("#company_id").val();
    var activity_code = $("#activity_code").val();
    var task_id= $("#task_id").val();

    if($("#company_name").val()=="")
    {
        $('.task-error-msg').removeClass("hidden");
        $('.task-error-msg').html("Company name is mandatory.")
    }
    else if($(".approved_categories").select2("val").length < 1)
    {
        $('.task-error-msg').removeClass("hidden");
        $('.task-error-msg').html("Category is mandatory.")
    }else if($(".approved_activities").select2("val").length < 1)
    {
        $('.task-error-msg').removeClass("hidden");
        $('.task-error-msg').html("Activity Code is mandatory.")
    }else{
        $('.approval-loader').removeClass("hidden");
        $('.task-error-msg').addClass("hidden");

        var formdata = $("#approve_unlicensed_form").serialize();
        formdata+="&csrf_dtcm_token="+csrf_token;
        $.ajax({
            type: 'POST',
            data: formdata,
            url: base_url + "admin/company/approveUnLicensedEstablishment/",
            success: function(data) {

                if(data.response=="success")
                {
                    $(selObj).remove();
                    $('.task-success-msg').removeClass("hidden");
                    $('.task-success-msg').html("Unlicensed Establishment approved successfully");

                    setTimeout(function () {
                        $('.task-success-msg').removeClass("hidden");
                        $('#approveModal').modal("hide");
                    }, 3000);
                }else
                {
                    $(".task-error-msg").removeClass("hidden");
                    $(".task-error-msg").html(data.msg);
                }




                setTimeout(function () {
                    $('.approval-loader').addClass("hidden");
                }, 1000)


            },
            error:function(e){
                // Error
            }
        });

    }









}

function   assignTaskByMap()
{
    $(".glyphicon-refresh-animate").removeClass("hidden");
    $(".task-msg").addClass("hidden");
    $(".date_availabity_msg").addClass("hidden");
    var categoryID = $('#category_id').val();
    var inspectorAssignedEstablishment = [];
    var selectedIns = [];




    if(!$(".special-ins-container").hasClass("hidden"))
    {
        $('.group-ins-list .list-group-item-success').each(function(i){



            if($(this).data("id"))
            {

                var dataID = $(this).data("id");


                var estArr = [];
                $(this).children().find('li').each(function(c, value){

                    if($(value).data('id'))
                    {
                        var estData = {'establishmentID':$(value).data('id'), "inspectorID":dataID};
                        estArr.push(estData);
                    }


                })

               if(estArr.length > 0){
                   selectedIns.push(estArr) ;
               }




            }})
    }




    var formdata = $('#task_assign_form').serialize();
    formdata+="&categoryID="+categoryID+"&specialGroupInspection="+JSON.stringify(selectedIns)+"&csrf_dtcm_token="+csrf_token
    $.ajax({
        type: 'POST',
        data: formdata,
        url: base_url + "admin/task/assignTaskByMap/",
        success: function(data) {
            if (data.response == "success") {


                $(".task-msg").removeClass("hidden");
                $(".task-msg").removeClass("alert-danger");
                $(".task-msg").addClass("alert-success");
                $(".task-msg").html(data.msg)
                $('#task_assign_form')[0].reset();
                $(".multiple-ins-box").select2("val", "");
                $(".inspector-select-box").attr("checked", false);
                $(".company-select-box").attr("checked", false);
                $(".company-main-select-box").attr("checked", false);
                $(".inspector-main-select-box").attr("checked", false);
                $(".clear-selected-est-ins").addClass("hidden");

                setTimeout(function(){
                    $('.modal')
                        .prop('class', 'modal fade') // revert to default
                        .addClass('right' );
                    $('#taskAssignmentModal').modal('hide');
                    $('.task-msg').addClass("hidden");

                }, 3000);
                getPermitsFromEPermit();
            }
            else {
                $(".task-msg").removeClass("hidden");
                $(".task-msg").removeClass("alert-success");
                $(".task-msg").addClass("alert-danger");
                $('.task-msg').html(data.msg);
                setTimeout(function(){
                    $('.task-msg').addClass("hidden");
                }, 3000)
            }

            setTimeout(function () {
                $(".glyphicon-refresh-animate").addClass("hidden");
            }, 1000)
         },
        error:function(e){
            // Error
        }
    });



}




function   getAdvSearchedCompanies()
{
    $('.search-est-loader').removeClass("hidden");
    var xhr;

    //var formdata = $('#adv_est_search').serialize();
    var est_license_no = $('#adv_est_search [name="est_license_no"]').val();
    var est_title = $('#adv_est_search [name="est_title"]').val();
    var est_address = $('#adv_est_search [name="est_address"]').val();
    var activity_code = $('#adv_est_search [name="activity_code"]').val();
    //var permit_category = $('#adv_est_search [name="permit_category"]').val();

    if(xhr && xhr.readyState != 4){
        xhr.abort();
    }
    xhr = $.ajax({
        type: 'POST',
        data:{ activity_code:activity_code, est_license_no:est_license_no, est_title:est_title, est_address:est_address , csrf_dtcm_token:csrf_token},
        url: base_url + "admin/company/getrequestedCompanies/",
        success: function(data) {
            if(data.response=="success")
            {
                var content = '';
                var page_type = $('#task_page').val();
                var ele_type = "checkbox";
                var companyTh = "";
                var mainclass = "checkbox";

                if(page_type=="edit"){
                    mainclass = "radio";
                    ele_type = "radio";
                }


                $.each(data.data, function(index, value){

                    var companyTd = "";
                    var checked="";

                    var objDiv = $('.selected_establishment li');
                    if($(".type_selection").val() =="epermit"){
                        var objDiv = $('.epermit_selected_establishment li');
                    }

                    objDiv.each(function (i) {
                        if ($(this).data('id') == value.id) {
                            checked = "checked";
                        }
                    })

                    var ccategory = "Others";
                    if(value.type_name!=null)
                    {
                        ccategory = value.type_name;
                    }


                    var cname = value.company_name;
                    if(data.site_lang=="arabic")
                    {
                        cname = value.company_name_arabic;
                    }

                    content+='<tr><td><div class="'+mainclass+'">'
                        +'<input type="'+ele_type+'"  id="tblcel'+value.id+'" name="est" value="'+value.id+'" data-id="'+value.id+'"  data-type="'+$(".type_selection").val()+'" data-license-no="'+value.license_info+'"  data-title="'+cname+'" class="filtered_establishment" '+checked+'>'
                        +'<label for="tblcel'+value.id+'">'+cname+'</label>'
                        +'</div></td>' +
                        '<td >'+value.license_info+'</td>' +
                        '<td >'+ccategory+'</td><td >'+value.address+'</td></tr>'
                })

                var headings =  '<tr>'
                    +'  <th>Establishment Name</th>'
                    +' <th>License No</th>'
                    +'  <th>Category</th><th>Establishment Address</th>'
                    +'  </tr>';

                if(data.site_lang=="arabic")
                {
                    var headings =  '<tr>'
                        +'  <th>اسم المؤسسة</th>'
                        +' <th>ترخيص رقم</th>'
                        +'  <th>الفئة</th><th>عنوان الشركة</th>'
                        +'  </tr>';
                }


                var datatbl ='<table class="table table-striped table-bordered table-hover record_tbl_searched">'
                    +'<thead>'+headings+'  </thead>'
                    +' <tbody>'+content+'</tbody></table>';

                $('.searched_est_container').html(datatbl);

                //$('.record_tbl_searched').DataTable();



                $('.filtered_establishment').unbind('click');

                if($(".type_selection").val() =="epermit"){

                    $('.filtered_establishment').bind('click', function(){
                       // getEstablishmentEpermitByID();
                    });

                    $('.filtered_establishment').bind('click', function(){
                        if($(this).is(":checked"))
                        {
                            addEstablishmentItem($(this), ele_type);
                        }
                        else
                        {
                            removeEstablishmentItem($(this))
                        }

                    });
                }else{

                    $('.filtered_establishment').bind('click', function(){
                        if($(this).is(":checked"))
                        {
                            addEstablishmentItem($(this), ele_type);
                        }
                        else
                        {
                            removeEstablishmentItem($(this))
                        }

                    });
                }






            }
            else
            {
                var err_msg = "No establishment found";
                if(data.site_lang == "arabic")
                {
                    err_msg = "لم يتم العثور على أي مؤسسة";
                }
                $('.searched_est_container').find('tbody').html('<tr><td colspan=4><span style="color:red">'+err_msg+'</span></td></tr>')

            }

            setTimeout(function () {
                $('.search-est-loader').addClass("hidden");
            }, 1000);
        },
        error:function(e){
            // Error
        }
    });



}


function   getPermitAdvSearchedCompanies()
{


    var est_license_no = $('#epermit_adv_est_search [name="est_license_no"]').val();
    var est_title = $('#epermit_adv_est_search [name="est_title"]').val();
    var est_address = $('#epermit_adv_est_search [name="est_address"]').val();
    var activity_code = $('#epermit_adv_est_search [name="activity_code"]').val();
    var permit_category = $('#epermit_adv_est_search [name="permit_category"]').val();


    $('.search-est-loader').removeClass("hidden");
    var xhr;

    //var formdata = $('#adv_est_search').serialize();

    if(xhr && xhr.readyState != 4){
        xhr.abort();
    }

    $(".searched_permit_panel").addClass("hidden");
    xhr = $.ajax({
        type: 'POST',
        data:{permit_category:permit_category, activity_code:activity_code, est_license_no:est_license_no, est_title:est_title, est_address:est_address , csrf_dtcm_token:csrf_token},
        url: base_url + "admin/company/getrequestedCompanies/",
        success: function(data) {
            if(data.response=="success")
            {


                var content = '';
                var page_type = $('#task_page').val();
                var ele_type = "checkbox";
                var companyTh = "";
                var mainclass = "checkbox";

                if(page_type=="edit"){
                    mainclass = "radio";
                    ele_type = "radio";
                }


                $.each(data.data, function(index, value){

                    var companyTd = "";
                    var checked="";

                    var objDiv = $('.selected_establishment li');
                    if($(".type_selection").val() =="epermit"){
                        var objDiv = $('.epermit_selected_establishment li');
                    }

                    objDiv.each(function (i) {
                        if ($(this).data('id') == value.id) {
                            checked = "checked";
                        }
                    })

                    var ccategory = "Others";
                    if(value.type_name!=null)
                    {
                        ccategory = value.type_name;
                    }


                    var cname = value.company_name;
                    if(data.site_lang=="arabic")
                    {
                        cname = value.company_name_arabic;
                    }

                    var hhValues = "";
                    /*if(permit_category!="" && permit_category=="HolidayHome")
                    {
                        hhValues= '<td>'+value.LastInspection+'</td><td>'+value.LastInspectedBy+'</td>';
                    }*/

                    content+='<tr><td style="width: 240px"><div class="'+mainclass+'">'
                        +'<input type="'+ele_type+'"  id="tblcel'+value.id+'" name="est" value="'+value.id+'" data-id="'+value.id+'"  data-type="'+$(".type_selection").val()+'" data-license-no="'+value.license_info+'"  data-title="'+cname+'" class="epermit_filtered_establishment" '+checked+'>'
                        +'<label for="tblcel'+value.id+'">'+cname+'</label>'
                        +'</div></td>' +
                        '<td >'+value.license_info+'</td>' +
                        '<td >'+ccategory+'</td><td >'+value.address+'</td>'+hhValues+'</tr>'
                })

                var hhColums = "";
               /* if(permit_category!="" && permit_category=="HolidayHome")
                {
                    if(data.site_lang=="arabic")
                    {
                        hhColums = '<th style="width: 150px">التفتيش الماضي</th><th style="width: 150px;">تم الفحص بواسطة</th>';
                    }else {
                        hhColums = '<th style="width: 150px">Last Inspection</th><th style="width: 150px">Inspected By</th>';

                    }

                }*/

                var headings =  '<tr>'
                    +'  <th>Establishment Name</th>'
                    +' <th>License No</th>'
                    +'  <th>Category</th><th>Establishment Address</th>'
                    +hhColums+'  </tr>';

                if(data.site_lang=="arabic")
                {
                    var headings =  '<tr>'
                        +'  <th>اسم المؤسسة</th>'
                        +' <th>ترخيص رقم</th>'
                        +'  <th>الفئة</th><th>عنوان الشركة</th>'
                        +hhColums+'  </tr>';
                }


                var datatbl ='<table class="table table-striped table-bordered table-hover record_tbl_searched">'
                    +'<thead>'+headings+'  </thead>'
                    +' <tbody>'+content+'</tbody></table>';

                $('.epermit_searched_est_container').html(datatbl);

                //$('.record_tbl_searched').DataTable();


                $('.epermit_filtered_establishment').bind('click', function(){
                    if($(this).is(":checked"))
                    {
                        fetachEstablishmentLicensePermits($(this));
                    }
                    else
                    {
                        //removeEstablishmentLicensePermits($(this))
                    }

                });

                $('#epermit_adv_est_search #save').attr("disabled", false)
                $('#epermit_adv_est_search #save').removeClass("disabled")

            }
            else
            {
                var err_msg = "No establishment found";
                if(data.site_lang == "arabic")
                {
                    err_msg = "لم يتم العثور على أي مؤسسة";
                }
                $('.epermit_searched_est_container').find('tbody').html('<tr><td colspan=4><span style="color:red">'+err_msg+'</span></td></tr>')

            }

            setTimeout(function () {
                $('.search-est-loader').addClass("hidden");
                $(".clear_permit_filters ").removeClass("hidden");
            }, 1000);
        },
        error:function(e){
            // Error
        }
    });



}

function fetachEstablishmentLicensePermits(obj) {

    var license_no = $(obj).data("license-no");
    var est_id = $(obj).val();
    var permit_category = $.trim($('#epermit_adv_est_search [name="permit_category"]').val());
    var permit_start_date = $.trim($('#epermit_adv_est_search [name="permit_start_date"]').val());
    var permit_expire_date = $.trim($('#epermit_adv_est_search [name="permit_expire_date"]').val());
    var categoryID = $("#category_id").val();

   // var permit_category = $("#permit_category").val();


    if(license_no!="" && permit_category !=""  && permit_start_date !="" && permit_expire_date!="")
    {


        waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

        $.ajax({
            url: base_url + "admin/epermit/searchPermitsByLicenseNo",
            type: "POST",
            data: {  license_no:license_no, type:permit_category, start_date:permit_start_date, expiry_date:permit_expire_date, csrf_dtcm_token:csrf_token} ,
            success: function (data) {
                if(data.response=="success")
                {
                    var permits = data.data;
                    var content = '';
                    var totalUnites=0;
                    var totalCompletedOrAssigned=0;

                    $.each(permits, function (index, value) {
                        totalUnites++;
                       var checked = '';


                        var hhValues = "";
                        var notstartedClass = "";
                        if(permit_category!="" && permit_category=="HolidayHome")
                        {
                            if(value.Status=="completed" || value.Status=="unfinished")
                            {
                                if(value.LastInspection!="" && value.LastInspectedBy!=""){
                                    hhValues= '<td>'+value.LastInspection+'</td><td>'+value.LastInspectedBy+'</td>';
                                    notstartedClass= 'class="success"';
                                    totalCompletedOrAssigned++;
                                }

                            }else if(value.Status=="notstarted" ) {
                                if(value.DueDate!="" && value.LastInspectedBy!=""){
                                    notstartedClass= 'class="warning"'
                                    hhValues= '<td>'+value.DueDate+'</td><td>'+value.LastInspectedBy+'</td>';
                                    totalCompletedOrAssigned++;
                                }
                            }



                        }

                       //console.log("#ep"+value.UniqueID);
                       if($("#ep"+value.UniqueID).length  > 0)
                       {
                           checked = 'checked="checked"';
                       }
                         content += '<tr '+notstartedClass+'><td><div class="checkbox"><input type="checkbox"  '+checked+' id="permitCheckBox'+value.UniqueID+'" data-unique-id="'+value.UniqueID+'" name="permitCheckBox" value="'+value.PermitNumber+'"  data-license-no="'+license_no+'" data-permit-start="'+value.StartDate+'" data-permit-end="'+value.EndDate+'" data-permit-type="'+value.PermitCategory+'" data-business-name="'+value.BusinessName+'" data-report-id="'+value.ReportID+'" data-est-id="'+value.BusinessLicense+'_'+value.UniqueID+'"  data-venu="'+value.SubVenue+'" data-classification="'+value.Classification+'" data-unit-type="'+value.UnitType+'" class="epermit_select_checkbox"><label for="permitCheckBox'+value.UniqueID+'">'+value.BusinessName+'</label></div></td>' +
                            '<td><a href="'+base_url+'admin/epermit/viewPermit/'+value.PermitNumber+'/'+value.ReportID+'" target="_blank">'+value.PermitNumber+'</a></td>' +
                            '<td>'+value.StartDate+'</td>' +
                            '<td class="permit_venue hidden">'+value.SubVenue+'</td>' +
                             '<td class="permit_classification hidden">'+value.Classification+'</td>'+hhValues+'</tr>';
                    });

                    $(".total_units").removeClass("hidden");
                    $(".total_units").html('<strong>Total</strong> : '+totalUnites+'/'+totalCompletedOrAssigned);

                    if($(".searched_permit_panel").hasClass("hidden"))
                    {
                        $(".searched_permit_panel").removeClass("hidden");
                    }

                    $(".searched_permits_tbl  > tbody").html(content);

                    $(".epermit_select_checkbox").unbind("click");

                    $('.epermit_select_checkbox').bind('click', function(){
                        if($(this).is(":checked"))
                        {
                            addPermitToList($(this));
                        }
                        else
                        {
                            removePermitToList($(this))
                        }

                    });

                    //hide/show classification/subvenue

                    if(categoryID=="holidayhome"){
                        $(".permit_venue").addClass("hidden");
                        $(".permit_classification").removeClass("hidden");
                        $(".permit_last_inspection").removeClass("hidden");
                        $(".permit_inspected_by").removeClass("hidden");
                    }else {
                        $(".permit_classification").addClass("hidden");
                        $(".permit_venue").removeClass("hidden");
                    }



                }
                setTimeout(function () {
                    waitingDialog.hide();
                }, 1000);
                $("#epermitModal").css("overflow","auto");

            },
            error: function () {
            }
        });
    }
}

function addPermitToList(obj) {

   // console.log($(this).parent().parent().find("td:last").html())
    var permitNo = $(obj).val();
    var licenseNo = $(obj).data("license-no");
    var businessName = $(obj).data("business-name");
    var start_date = $(obj).data("permit-start");
    var expiry_date = $(obj).data("permit-end");
    var report_id = $(obj).data("report-id");
    var type = $(obj).data("permit-type");
    var venue = $(obj).data('venu');
    var est_id = $(obj).data("est-id");
    var unique_id = $(obj).data("unique-id");
    var classification = $(obj).data("classification");
	var unitType= $(obj).data("unit-type");

    var categoryID = $("#category_id").val();


    var permitDetails = permitNo+"|"+licenseNo+"|"+start_date+"|"+expiry_date+"|"+report_id+"|"+type+"|"+venue+"|"+classification+"|"+unitType;
    var content = '<tr id="ep'+unique_id+'"><td><a href="#" class="remove_selected_permit" data-permit-no="'+permitNo+'"><i class="fa fa-times"></i></a> ' +
        '<input type="hidden" name="epermit_id[]" value="'+permitDetails+'">' +
        '<td>'+businessName+'</td>' +
        '<td><a href="'+base_url+'admin/epermit/viewPermit/'+permitNo+'/'+report_id+'" target="_blank"> '+permitNo+'</a></td>' +
        '<td >'+start_date+'</td>' +
        '<td class="subvenue_td hidden">'+venue+'</td>' +
        '<td class="classification_td hidden">'+classification+'</td></tr>';

    $(".permit_tbl").find("tbody").append(content);

    $(".remove_selected_permit").unbind("click");

    $(".remove_selected_permit").bind("click", function () {

        var permitNo = $(this).data("permit-no");
        $(this).parent().parent().remove();
        $("#permitCheckBox"+permitNo).attr("checked", false)

        if($(".permit_tbl  > tbody > tr").length ==0)
        {
            $(".permit_tbl").addClass("hidden");
        }
    })

    if( $(".permit_tbl").hasClass("hidden"))
    {
        $(".permit_tbl").removeClass("hidden");
    }

    if(categoryID=="holidayhome" )
    {
        $(".subvenue_td").addClass("hidden");
        $(".classification_td").removeClass("hidden");
    }else {
        $(".classification_td").addClass("hidden");
        $(".subvenue_td").removeClass("hidden");
    }

    avoid_hash();

}

function removePermitToList(obj) {

    var permitNo = $(obj).data("unique-id");
    $("#ep"+permitNo).remove();

    if($(".permit_tbl  > tbody > tr").length ==0)
    {
        $(".permit_tbl").addClass("hidden");
    }

}
function getInspectorRecord(id)
{
    $.ajax({
        url: base_url + "admin/violation/get_inspector_record/",
        type: "POST",
        data: {"id":id, csrf_dtcm_token:csrf_token},
        success: function (data) {
            if(data.response=="success")
            {
                var content = '<tbody>'
                                    +'<tr class="even gradeX">'
                                    +'<th>Name</th>'
                                    +'<td>'+data.data.first_name+' '+data.data.last_name+'</td>' +
                                    '<td rowspan="4" align="center"><img src="'+base_url+'uploads/thumbnail/100X100'+data.data.picture+'">' +
                                    '<br><br><button type="button" class="btn btn-success show_map" data-lat="'+data.data.latitude+'" data-long="'+data.data.longitude+'">Check Location</button></td>'
                                    +'</tr>'
                                    +'<tr class="odd gradeX">'
                                    +'<th>Email</th>'
                                    +'<td>'+data.data.email+'</td>'
                                    +'</tr>'
                                    +'<tr class="even gradeX">'
                                    +'<th>Contact No</th>'
                                    +'<td>'+data.data.contact_no+'</td>'
                                    +'</tr>'
                                    +'<tr class="odd gradeX">'
                                    +'<th>Rating</th>'
                                    +'<td>'+data.data.earned_ratings+'</td>'
                                    +'</tr>'
                                    +'</tbody>'
                $('.inspector_tbl').html(content);
                $('#inspectorModel').modal('show')

                $('#violation-bar-chart').html('');
                $('#ins-warning-bar-chart').html('');

                $('#company-violation-bar-chart').html('');
                $('#individual-company-bar-chart').html('');


                setTimeout(function(){

                    Morris.Bar({
                                          element: 'ins-warning-bar-chart',
                                          data: [{
                                              y: 'Ajman FH',
                                              a: 2

                                          }, {
                                              y: 'Darby Group',
                                              a: 3

                                          }, {
                                              y: 'Darby INC',
                                              a: 6

                                          }],
                                          xkey: 'y',
                                          ykeys: ['a'],
                                          labels: ['Total Warnings'],
                                          hideHover: 'auto',
                                          barColors:["#bb5d07"],
                                          resize: true
                                      });
                                   Morris.Bar({
                                          element: 'violation-bar-chart',
                                          data: [{
                                              y: 'Code 204(100 AED)',
                                              a: 4

                                          }, {
                                              y: 'Code 404(340 AED)',
                                              a: 6

                                          }, {
                                              y: 'Code 102(300 AED)',
                                              a: 2

                                          }, {
                                              y: 'Code 105(100 AED)',
                                              a: 7

                                          }, {
                                              y: 'Code 115(50 AED)',
                                              a: 6

                                          }, {
                                              y: 'Code 121(800 AED)',
                                              a: 15

                                          }, {
                                              y: 'Code 007(300 AED)',
                                              a: 3

                                          }, {
                                              y: 'Code 111(300 AED)',
                                              a: 4

                                          }],
                                          xkey: 'y',
                                          ykeys: ['a'],
                                          labels: ['Total violations'],
                                          hideHover: 'auto',
                                          barColors:["#B21516", "#1531B2", "#1AB244", "#B29215"],
                                          resize: true
                                      });

                }, 500)


                $('.show_map').bind('click', function(){
                                     lat = $(this).data('lat');
                                     lng = $(this).data('long');

                    $('#inspectorModel').modal('hide')
                    initialize(lat, lng)
                 })

            }
            else
            {
                alert('No record found')
            }

        },
        error: function () {
        }
    });
}

function getCompanyRecord(id)
{
    $.ajax({
        url: base_url + "admin/violation/get_company_record/",
        type: "POST",
        data: {"id":id, csrf_dtcm_token:csrf_token},
        success: function (data) {
            if(data.response=="success")
            {
                var content = '<tbody>'
                                    +'<tr class="even gradeX">'
                                    +'<th>Company Name</th>'
                                    +'<td>'+data.data.company_name+'</td>'
                                    +'</tr>'
                                    +'<tr class="odd gradeX">'
                                    +'<th>License No</th>'
                                    +'<td>'+data.data.license_info+'</td>'
                                    +'</tr>'
                                    +'<tr class="even gradeX">'
                                    +'<th>Email</th>'
                                    +'<td>'+data.data.email_address+'</td>'
                                    +'</tr>'
                                    +'<tr class="odd gradeX">'
                                    +'<th>Address</th>'
                                    +'<td>'+data.data.address+'</td>'
                                    +'</tr>'
                                    +'</tbody>'
                $('.company_tbl').html(content);
                $('#comapnyModel').modal('show');
                $('#company-violation-bar-chart').html('');
                $('#individual-company-bar-chart').html('');
                $('#violation-bar-chart').html('');
               $('#ins-warning-bar-chart').html('');

                var type = $('#type').val();
                setTimeout(function(){


                    if(type=="violation")
                    {
                        Morris.Bar({
                              element: 'company-violation-bar-chart',
                              data: [{
                                  y: 'Code 204(100 AED)',
                                  a: 2

                              }, {
                                  y: 'Code 404(340 AED)',
                                  a: 1

                              }, {
                                  y: 'Code 102(300 AED)',
                                  a: 5

                              }],
                              xkey: 'y',
                              ykeys: ['a'],
                              labels: ['Total violations'],
                              hideHover: 'auto',
                              barColors:["#B21516", "#1531B2", "#1AB244", "#B29215"],
                              resize: true
                          });

                    }
                    else
                    {
                        Morris.Bar({
                                 element: 'company-violation-bar-chart',
                                 data: [{
                                     y: '3 Weeks',
                                     a: 2

                                 }, {
                                     y: '1 Week',
                                     a: 3

                                 }, {
                                     y: '2 Weeks',
                                     a: 6

                                 }],
                                 xkey: 'y',
                                 ykeys: ['a'],
                                 labels: ['Total Warnings'],
                                 hideHover: 'auto',
                                 barColors:["#bb5d07"],
                                 resize: true
                             });

                    }


                                    var data = [{
                                           label: "Successful Tasks",
                                           data: 20
                                       }, {
                                           label: "UnSuccessful Task",
                                           data: 15
                                       }];

                                       var plotObj = $.plot($("#individual-company-bar-chart"), data, {
                                           series: {
                                               pie: {
                                                   show: true
                                               }
                                           },
                                           grid: {
                                               hoverable: true
                                           },
                                           tooltip: true,
                                           tooltipOpts: {
                                               content: "%p.0%, %s", // show percentages, rounding to 2 decimal places
                                               shifts: {
                                                   x: 20,
                                                   y: 0
                                               },
                                               defaultTheme: false
                                           },
                                           colors:["#0AC92B", "#B21516"]
                                       });


                }, 500)


            }
            else
            {
                alert('No record found')
            }

        },
        error: function () {
        }
    });
}

function approveRequest(id, obj)
{

    $.ajax({
        url: base_url + "admin/request_to_attend/approveRequest/",
        type: "POST",
        data: {"id":id, csrf_dtcm_token:csrf_token},
        success: function (data) {
            obj.remove();
        },
        error: function () {
        }
    });
}

function changeRequestDate()
{
    var id = $('#request_id').val();
    var rdate = $('#request_date').val();

    $.ajax({
        url: base_url + "admin/request_to_attend/changeRequestDate/",
        type: "POST",
        data: {"id": id, 'date':rdate, csrf_dtcm_token:csrf_token},
        success: function (data) {
            $('#pixModel').modal('hide');
            $('#r'+id).html(rdate);
        },
        error: function () {
        }
    });

}

function get_inspector_by_group_id(obj, group_id)
{

    $.ajax({
        url: base_url + "admin/task/get_inspector_by_group_id/",
        type: "POST",
        data: {"group_id":group_id, csrf_dtcm_token:csrf_token},
        success: function (data) {
            $(obj)
                .find('option')
                .remove()
                .end()
                .append('<option value="" selected>Select Inspector</option>')
                .val('');

            if(data.response=="success")
            {
                var content = "";
                $.each(data.data, function(index, value){
                    content+='<option value="'+value.id+'">'+value.name+'</option>'
                })
                $(obj).append(content);

            }
            else
            {
                alert('No inspector found')
            }

        },
        error: function () {
        }
    });
}

function get_list_by_category_id(obj, category_id, company_obj)
{

    $.ajax({
        url: base_url + "admin/task/get_list_by_category_id/",
        type: "POST",
        data: {"category_id":category_id, csrf_dtcm_token:csrf_token},
        success: function (data) {
            $(obj)
                .find('option')
                .remove()
                .end()
                .append('<option value="" selected>Select List</option>')
                .val('');

            $(company_obj)
                .find('option')
                .remove()
                .end()
                .append('<option value="" selected>Select Company</option>')
                .val('');

            if(data.response=="success")
            {
                var content = "";
                $.each(data.data.qlist, function(index, value){
                    content+='<option value="'+value.id+'">'+value.list_title+'</option>'
                })
                $(obj).append(content);

                var content2 = "";
                $.each(data.data.companies, function(index, value2){
                    content2+='<option value="'+value2.id+'">'+value2.company_name+'</option>'
                })
                $(company_obj).append(content2);

            }
            else
            {
                alert('No List found')
            }

        },
        error: function () {
        }
    });
}


function getAreasByEmirateId(id)
{
    $.ajax({
        url: base_url + "admin/company/getAreasByEmirateId/",
        type: "POST",
        data: {"emirate_id":id, csrf_dtcm_token:csrf_token},
        success: function (data) {
            $('#area_id')
                .find('option')
                .remove()
                .end()
                .append('<option value="" selected>Select Area</option>')
                .val('');

            if(data.response=="success")
            {
                var content = "";
                $.each(data.data, function(index, value){
                    content+='<option value="'+value.id+'">'+value.area_name+'</option>'
                })
                $('#area_id').append(content);

            }
            else
            {
                alert('No area found')
            }

        },
        error: function () {
        }
    });
}

var xhr = null;
function get_companies_in_range(range, id, lat, long)
{


    if (xhr != null) {
        xhr.abort();
        xhr = null;
    }

    xhr = $.ajax({
                    url: base_url + "admin/dashboard/get_companies_in_range/",
                    type: "POST",
                    data: {"range": range, 'lat': lat, 'long': long, 'inspector_id': id, csrf_dtcm_token:csrf_token},
                    success: function (data) {
                        var company_listing = '';
                        if(data.response=='success')
                        {
                            $.each(data.data, function(index, value){
                                var action= "";
                                var auditors = '';
                                if (data.status == "Active") {
                                    var action = '<a href="javascript:void(0)" class="btn btn-outline btn-success" onclick="assignTask(this, ' + value.id + ', ' + id + ')" >Assign Task</a>';

                                    if (value.is_task_assigned == 1) {
                                        action = '<a href="javascript:void(0)" class="btn btn-outline btn-danger" onclick="unassignTask(this, ' + value.id + ', ' + id + ')" >Unassign Task</a>';
                                    }


                                      auditors += '<select id="auditor'+value.id+'-'+id+'" class="form-control" ><option value="">Select Auditor</option>';
                                      $.each(data.all_inspectors, function(index2, value2){
                                          auditors+='<option value="'+value2.id+'">'+value2.name+'</option>';
                                      })
                                      auditors+='</select>';

                                }




                                var key = index+1;
                                company_listing +='<tr><td><a href="'+base_url+'admin/company/company_details/'+value.id+'" target="_blank">'+value.company_name+'</a></td>'
                                               +'<td>'+action+'</td><td>'+auditors+'</td></tr>'
                            })

                        }
                        $('#company' + id).children('tr:not(:last)').remove();
                        $('#company' + id).prepend(company_listing);
                    },
                    error: function () {
                    }
                });





}

function get_inspectors_in_range(range, id, lat, long)
{


    if (xhr != null) {
        xhr.abort();
        xhr = null;
    }

    xhr = $.ajax({
                    url: base_url + "admin/dashboard/get_inspectors_in_range/",
                    type: "POST",
                    data: {"range": range, 'lat': lat, 'long': long, 'company_id': id, csrf_dtcm_token:csrf_token},
                    success: function (data) {
                        var company_listing = '';
                        if(data.response=='success')
                        {
                            $.each(data.data, function(index, value){
                                var action   = '<a href="javascript:void(0)" class="btn btn-outline btn-success" onclick="assignTask(this, '+id+', '+value.id+')" >Assign Task</a>';

                                if (value.is_task_assigned == 1) {
                                    action = '<a href="javascript:void(0)" class="btn btn-outline btn-danger" onclick="unassignTask(this, '+id+', '+value.id+')" >Unassign Task</a>';
                                }
                                var auditors = '';
                                auditors += '<select id="auditor'+value.id+'-'+id+'" class="form-control" ><option value="">Select Auditor</option>';
                                $.each(data.all_inspectors, function(index2, value2){
                                    auditors+='<option value="'+value2.id+'">'+value2.name+'</option>';
                                })
                                auditors+='</select>';


                                var key = index+1;
                                company_listing +='<tr><td><a href="'+base_url+'admin/inspector/inspector_details/'+value.id+'" target="_blank">'+value.name+'</a></td>'
                                               +'<td>'+action+'</td><td>'+auditors+'</td></tr>'
                            })

                        }
                        $('#ins_' + id).children('tr:not(:last)').remove();
                        $('#ins_' + id).prepend(company_listing);
                    },
                    error: function () {
                    }
                });





}

function assignTask(obj, company_id, inspector_id) {
    var auditor_id  = $('#auditor'+inspector_id+'-'+company_id).val();

    $.ajax({
        url: base_url + "admin/task/assign_task_to_company/",
        type: "POST",
        data: {"company_id": company_id, 'inspector_id': inspector_id, 'auditor_id':auditor_id, csrf_dtcm_token:csrf_token},
        success: function (data) {
            if (data.response == 'success') {
                $(obj).parent().html('<a href="javascript:void(0)" class="btn btn-outline btn-danger" onclick="unassignTask(this, ' + company_id + ', ' + inspector_id + ')">Unassign Task</a>');
            }
            else {
                alert('No question list found in record!')
            }
        },
        error: function () {
        }
    });
}

function unassignTask(obj, company_id, inspector_id)
{
    if(confirm('Are you sure want to unassign task?'))
    {
        $.ajax({
                  url: base_url + "admin/task/unassign_task_to_company/",
                  type: "POST",
                  data: {"company_id":company_id, 'inspector_id':inspector_id, csrf_dtcm_token:csrf_token},
                  success: function (data) {
                      if(data.response=='success')
                      {
                          $(obj).parent().html('<a href="javascript:void(0)" class="btn btn-outline btn-success" onclick="assignTask(this, '+company_id+', '+inspector_id+')">Assign Task</a>');
                      }
                      else
                      {
                          alert('There is something wrong, we are working on it')
                      }
                  },
                  error: function () {
                  }
              });
    }

}
/*
* Add selected estyablishment
* **/

function addEstablishmentItem(obj, ele_type)
{


    if(obj.data("type")== "epermit")
    {

        var permit_start_date = $("#permit_start_date").val();
        var permit_end_date = $("#permit_expire_date").val();
        if(permit_start_date=="" || permit_end_date=="")
        {
            obj.attr("checked", false);
            var box = bootbox.alert("Please set permit start and expiry date");
            setTimeout(function() {
                // be careful not to call box.hide() here, which will invoke jQuery's hide method
                box.modal('hide');
            }, 3000);

            return false;
        }
    }

    $('.selected_establishment_container').removeClass("hidden");
    var title = obj.data('title');
    var id = obj.val();
    var type = obj.data("type");
    var licenseNO = obj.data("license-no");
    var content = '<li data-id="'+id+'" data-license="'+licenseNO+'" ><a href="#" class="remove_est" data-type="'+type+'" data-id="'+id+'"><i class="fa fa-times"></i></a> '+title+'' +
        '<input type="hidden" name="establishment_id['+licenseNO+']" value="'+id+'"></li>';

    var objDiv = "selected_establishment";
    if(type=="epermit")
    {
        objDiv = "epermit_selected_establishment" ;
    }

    if(ele_type=="checkbox")
        $('.'+objDiv).append(content);
    else
        $('.'+objDiv).html(content);

    $('.remove_est').unbind('click');
    $('.remove_est').bind('click', function(){
        removeEstablishmentItem($(this))
    })
    avoid_hash();
    if(type=="epermit")
    {
        getEstablishmentEpermitByID()
    }

}


function addEstablishmentEpermitItem(obj)
{
    var page_type = $('#task_page').val();




    $('.selected_permits_by_admin').removeClass("hidden");
    var title = obj.data('title');
    var est_id = obj.data('est-id');
    var ReportID = obj.data('reportid');
    var expire_date = obj.data('expire-date');
    var start_date = obj.data('start-date');
    var permit_type = obj.data('permit-type');
    var locense_no = obj.data('licenseno');
    var subvenue = obj.data('subvenue');
    var id = obj.val();

    var permitDetails = id+"|"+locense_no+"|"+start_date+"|"+expire_date+"|"+ReportID+"|"+permit_type+"|"+subvenue;

    var content = '<li data-id="'+id+'"><a href="#" class="remove_select_epermit" data-id="'+id+'"><i class="fa fa-times"></i></a> <a href="'+base_url+'admin/epermit/viewPermit/'+title+'/'+ReportID+'" target="_blank">'+title+'</a>' +
        '<input type="hidden" name="epermit_id[]" value="'+permitDetails+'"></li>';


    if(page_type=="edit")
    {
        $('.admin_selected_permits_container').html(content);
    }else {
        $('.admin_selected_permits_container').append(content);
    }



    $('.remove_select_epermit').unbind('click');
    $('.remove_select_epermit').bind('click', function(){
        removeEstablishmentEPermitItem($(this))
    })
    avoid_hash();

}

function removeEstablishmentItem(obj)
{


    var id = obj.data('id');
    var type = obj.data("type");

    var objDiv = $('.selected_establishment li');
    if(type=="epermit")
    {
        objDiv =$('.epermit_selected_establishment li');
    }

    objDiv.each(function(i){
        if($(this).data('id') == id)
        {
            $(this).remove();
        }
    })
    $('.filtered_establishment').each(function(i){
        if($(this).data('id') == id)
        {
            $(this).attr('checked', false);
        }
    });

    if(type=="epermit")
    {
        getEstablishmentEpermitByID();
    }

}

function removeEstablishmentEPermitItem(obj)
{


    var id = obj.data('id');

    $('.admin_selected_permits_container li').each(function(i){
        if($(this).data('id') == id)
        {
            $(this).remove();
        }
    })
    $('.filtered_permits').each(function(i){
        if($(this).data('id') == id)
        {
            $(this).attr('checked', false);
        }
    })

}

/*
*
* Get task result details
* **/

//followup

function followUpSettings(obj)
{

    var questionID =  $(obj).val();
    var isfollowup  = 0;
    var duration  = 0;

    if($(obj).is(":checked")){
        $("#followup_question_id").val(questionID);
        $("#followupModal").modal("show");
        $("#followup_duration").val(1);
    }
    else{

        var confirmmsg = $("#confirm_msg").val();
        var confirm_quest = $("#confirm_question").val();

        var ye = $("#ye").val();
        var no = $("#no").val();


        bootbox.confirm({
            title: confirmmsg,
            message: confirm_quest,
            buttons: {
                'cancel': {
                    label: no,
                    className: 'btn-default'
                },
                'confirm': {
                    label: ye,
                    className: 'btn-danger'
                }
            },
            callback: function(result) {
                if (result) {
                    $(followupMainObj).removeClass("have_follow_up");
                    updateFollowUpStatus(questionID, isfollowup, duration);
                }else {
                    $(obj).prop("checked", true);
                }
            }
        });

       /* if(confirm("Are you sure want to remove follow up duration?")){
            updateFollowUpStatus(questionID, isfollowup, duration);
        }else{
            $(obj).prop("checked", true);
        }*/
    }
}

function updateFollowUpStatus(questionID, isfollowup, duration)
{
    $.ajax({
        url: base_url + "admin/question/updateFollowUpStatus/",
        type: "POST",
        data: {"questionID":questionID, 'isfollowup':isfollowup, 'duration':duration, csrf_dtcm_token:csrf_token },
        success: function (data) {
            if(data.response=='success')
            {
                if(parseInt(isfollowup)==1)
                {
                    var dur = $("#foll_duration").val();
                    var day  = $("#day_dur").val();
                    var update_dur  = $("#day_dur_update").val();

                    if(parseInt(duration) > 1)
                        var day  = $("#days_dur").val();

                    var followTxt =  dur+' : '+duration+' '+day;

                    followTxt += ' <a href="#" class="update-followup-duration hidden" data-id="'+questionID+'" data-duration="'+duration+'">'+update_dur+'</a>';


                    $(followupObj).html(followTxt);
                    $(followupMainObj).addClass("have_follow_up");
                    $('.task-msg').removeClass("hidden");
                    $('.task-msg').html($("#confirm_success").val());
                    setTimeout(function () {
                        $('.task-msg').addClass("hidden");
                        $("#followupModal").modal("hide");
                    }, 3000)

                }
                else
                {
                    $(followupObj).html("");
                    $("#followupModalMsg").modal("show");
                    setTimeout(function () {
                        $("#followupModalMsg").modal("hide");
                    }, 3000)


                }



                $(".update-followup-duration").bind("click", function () {
                    followupObj = $(this).parent();
                    var questionID = $(this).data("id");
                    var duration = $(this).data("duration");
                    $("#followup_question_id").val(questionID);
                    $("#followupModal").modal("show");
                    $("#followup_duration").val(duration);
                })




                //$(obj).parent().html('<a href="javascript:void(0)" class="btn btn-outline btn-success" onclick="assignTask(this, '+company_id+', '+inspector_id+')">Assign Task</a>');
            }
            else
            {
                alert('There is something wrong, we are working on it')
            }
        },
        error: function () {
        }
    });

}


 function getInspectorActiveInActiveDuration(id)
 {
     $('#active_inactive_form [name="inactive_sdate"]').val("");
     $('#active_inactive_form [name="inactive_edate"]').val("");
     $('#active_inactive_form [name="inactive_note"]').val("");

     $('#active_inactive_form [name="inspectorID"]').val(id);
     $('.cancel-active-inactive-duration ').addClass("hidden");

     $.ajax({
         url: base_url + "admin/inspector/getInspectorActiveInActiveDuration/",
         type: "POST",
         data: {'inspectorID':id, csrf_dtcm_token:csrf_token },
         success: function (data) {

             if(data.response=='success')
             {
                 $('#active_inactive_form [name="inactive_sdate"]').val(data.data.inactive_sdate);
                 $('#active_inactive_form [name="inactive_edate"]').val(data.data.inactive_edate);
                 $('#active_inactive_form [name="inactive_note"]').val(data.data.inactive_note);
                 $('.cancel-active-inactive-duration').removeClass("hidden");
             }else{

             }

         },
         error: function () {
         }
     });
 }

 function saveInactiveDuration()
 {
     var inactive_start = $.trim($('#active_inactive_form [name="inactive_sdate"]').val());
     var inactive_end = $.trim($('#active_inactive_form [name="inactive_edate"]').val());
     var inactive_note =     $('#active_inactive_form [name="inactive_note"]').val();
     var inspectorID =  $('#active_inactive_form [name="inspectorID"]').val();

     $('.success-msg').addClass('hidden');
     $('.task-error-msg').addClass('hidden');

     if(inactive_start=="" || inactive_end=="")
     {
        $(".task-error-msg").removeClass("hidden");
         $(".task-error-msg").html("Inactive start and end date is required!")
     }
     else
     {
         $(".active-spin").removeClass("hidden");
         $.ajax({
             url: base_url + "admin/inspector/saveInactiveDuration/",
             type: "POST",
             data: {'inspectorID':inspectorID, 'start':inactive_start, end:inactive_end, note:inactive_note,  csrf_dtcm_token:csrf_token },
             success: function (data) {

                 if(data.response=='success')
                 {
                     $('.success-msg').removeClass('hidden');
                     $('.success-msg').html("Inactive duration updated successfully")

                     $('.cancel-active-inactive-duration ').removeClass("hidden");
                 }

                 setTimeout(function () {
                     $(".active-spin").addClass("hidden");
                 }, 1000)

             },
             error: function () {
             }
         });
     }

 }

 function CancelInactiveDuration()
 {
     $('#active_inactive_form [name="inactive_sdate"]').val("");
      $('#active_inactive_form [name="inactive_edate"]').val("");
     $('#active_inactive_form [name="inactive_note"]').val("");
     var inspectorID =  $('#active_inactive_form [name="inspectorID"]').val();

     $(".in-active-spin").removeClass("hidden");
     $.ajax({
         url: base_url + "admin/inspector/saveInactiveDuration/",
         type: "POST",
         data: {'inspectorID':inspectorID, 'start':"", end:"", note:"",  csrf_dtcm_token:csrf_token },
         success: function (data) {

             if(data.response=='success')
             {
                 $('.success-msg').removeClass('hidden');
                 $('.success-msg').html("Inactive duration cancelled successfully")

                 $('.cancel-active-inactive-duration ').addClass("hidden");
             }

             setTimeout(function () {
                 $(".in-active-spin").addClass("hidden");
             }, 1000)

         },
         error: function () {
         }
     });
 }

 function getCompanyDetailById(id)
 {
     $.ajax({
         url: base_url + "admin/company/getCompanyDetailById/",
         type: "POST",
         data: {'id':id,csrf_dtcm_token:csrf_token },
         success: function (data) {
             $('.company_detail_container').html(data);
             $("#companyDetailModal").modal("show");

             var companyStatus = $("#selected_company_status").val();


             if(parseInt(companyStatus)==1)
             {
                 $(".mark_closed").addClass("hidden");
                 $(".mark_open").removeClass("hidden");
             }else {
                 $(".mark_closed").removeClass("hidden");
                 $(".mark_open").addClass("hidden");
             }
         },
         error: function () {
         }
     });
 }

 function checkForInspectorAvailability(start_date, end_date, inspectorID, coinspectors)
 {
     var start_date = $("#start_date_time").val();
     var end_date = $("#due_date").val();
     var inspectorID = $("#inspector_id").val();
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
             data: {'start_date':start_date, 'end_date':end_date, inspectorID:inspectorID, coinspectors:coinspectors,  csrf_dtcm_token:csrf_token },
             success: function (data) {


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

             },
             error: function () {
             }
         });

     }

 }


 /*reports section */
 function getGeneralSummaryReport()
 {

 waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

    var formdata = $("#task_summary_form").serialize()+"&csrf_dtcm_token="+csrf_token;
    $.ajax({
         url: base_url + "admin/reports/getTaskGeneralSummary/",
         type: "POST",
         data: formdata,
         success: function (data) {


             if($("#start_date").val()!="" || $("#end_date").val() !="" || $("#categoryID").val()!="")
             {
                 $(".clear_summary_filters").removeClass("hidden");
             }else {
                 $(".clear_summary_filters").addClass("hidden");
             }


             var taskPerCheklistCategory = data.data.taskPerChecklistCategory;
             var taskPerType = data.data.taskPertype;
             var totalTaskPerCheckList = [];
             var totalTaskPerType = [];

            $.each(taskPerCheklistCategory, function (index, value) {
                totalTaskPerCheckList.push({ "label": "("+value.taskCount+")"+sanitizeString(value.list_title), "value":value.taskCount });

            })

             $.each(taskPerType, function (index, value) {
                 totalTaskPerType.push({ "label": "("+value.taskCount+")"+sanitizeString(value.ins_type_name_arb), "value":value.taskCount });

            })

//console.log(totalTaskPerCheckList);
             $("#total_visits").html(data.data.totalVisits);
             $("#total_violations").html(data.data.totalViolations);
             $("#total_unmet_count").html(data.data.dstUnmetCount);
             $("#total_inspectors").html(data.data.totalInspectors);

             if($("#categoryID").val()!="" && parseInt($("#categoryID").val())==parseInt(data.data.dst_cat_data.id))
             {
                $("#totalUnmetCountContainer").removeClass("hidden");
                $("#totalViolationCountContainer").addClass("hidden");
             }else
             {
                 $("#totalViolationCountContainer").removeClass("hidden");
                 $("#totalUnmetCountContainer").addClass("hidden");

             }

             var taskCheckListPie = new FusionCharts({
                 type: 'doughnut2d',
                 renderAt: 'no-of-tasks-per-checkilist',
                 width: '400',
                 height: '400',
                 dataFormat: 'json',
                 dataSource: {
                     "chart": {
                         "caption": "",
                         "subCaption": "",
                         "numberPrefix": "",
                         "paletteColors": "#1aaf5d, #0075c2, #097054, #FFDE00, #6599FF, #FF9900, #92CD00, #FFCF79",
                         "bgColor": "#ffffff",
                         "showBorder": "0",
                         "use3DLighting": "0",
                         "showShadow": "1",
                         "enableSmartLabels": "1",
                         "startingAngle": "310",
                         "showLabels": "0",
                         "showPercentValues": "1",
                         "showLegend": "1",
                         "legendShadow": "0",
                         "legendBorderAlpha": "1",
                         "defaultCenterLabel": "Total Tasks",
                         "centerLabel": "",
                         "centerLabelBold": "0",
                         "showTooltip": "1",
                         "decimals": "0",
                         "captionFontSize": "12",
                         "subcaptionFontSize": "12",
                         "subcaptionFontBold": "0",
                         "outCnvBaseFont": "verdana",
                         "baseFont": "verdana",
                     },
                     "data": totalTaskPerCheckList
                 }
             }).render();

            var taskPerTypePie = new FusionCharts({
                 type: 'doughnut2d',
                 renderAt: 'no-of-tasks-per-type',
                 width: '400',
                 height: '400',
                 dataFormat: 'json',
                 dataSource: {
                     "chart": {
                         "caption": "",
                         "subCaption": "",
                         "numberPrefix": "",
                         "paletteColors": "#1aaf5d, #0075c2, #097054, #FFDE00, #6599FF, #FF9900, #92CD00, #FFCF79, #E5E4D7, #2C6700,#003366",
                         "bgColor": "#ffffff",
                         "showBorder": "0",
                         "use3DLighting": "0",
                         "showShadow": "1",
                         "enableSmartLabels": "1",
                         "startingAngle": "310",
                         "showLabels": "0",
                         "showPercentValues": "1",
                         "showLegend": "1",
                         "legendShadow": "0",
                         "legendBorderAlpha": "1",
                         "defaultCenterLabel": "Task per type",
                         "centerLabel": "",
                         "centerLabelBold": "0",
                         "showTooltip": "1",
                         "decimals": "0",
                         "captionFontSize": "12",
                         "subcaptionFontSize": "12",
                         "subcaptionFontBold": "0",
                         "outCnvBaseFont": "verdana",
                         "baseFont": "verdana",
                     },
                     "data": totalTaskPerType
                 }
             }).render();




             setTimeout(function () {
                 waitingDialog.hide();
             }, 1000)
            },
         error: function () {
         }
     });
 }

 /*
 * IMS-35
 * General summary report
 * */

 function getInspectorGeneralReport(start_date, end_date)
 {
     var inspectorID = $("#inspector_id").val();

     waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

     $.ajax({
         url: base_url + "admin/reports/getInspectorGeneralReport/",
         type: "POST",
         data: { inspectorID:inspectorID,  start_date:start_date, end_date:end_date,  csrf_dtcm_token:csrf_token },
         success: function (data) {

             var total_tasks = parseInt(data.tasks.completed)+parseInt(data.tasks.closed)+parseInt(data.tasks.notstarted);
             var task_chart = [];

             if(parseInt(data.tasks.completed)>0)
             {
                 task_chart.push({ "label": ""+sanitizeString(data.labels.completed_tasks)+"("+data.tasks.completed+")", "value":  data.tasks.completed });
             }
             if(parseInt(data.tasks.notstarted)>0)
             {
                 task_chart.push({ "label": ""+sanitizeString(data.labels.not_started)+"("+data.tasks.notstarted+")", "value":  data.tasks.notstarted });
             }
             if(parseInt(data.tasks.closed)>0)
             {
                 task_chart.push({ "label": ""+sanitizeString(data.labels.closed_tasks)+"("+data.tasks.closed+")", "value":  data.tasks.closed });
             }
             var revenueChart = new FusionCharts({
                 type: 'doughnut2d',
                 renderAt: 'ind-inspectors-tasks-report',
                 width: '400',
                 height: '400',
                 dataFormat: 'json',
                 dataSource: {
                     "chart": {
                         "caption": "",
                         "subCaption": "",
                         "numberPrefix": "",
                         "paletteColors": "#1aaf5d, #0075c2, #f2c500,#f45b00,#8e0000",
                         "bgColor": "#ffffff",
                         "showBorder": "0",
                         "use3DLighting": "0",
                         "showShadow": "1",
                         "enableSmartLabels": "1",
                         "startingAngle": "310",
                         "showLabels": "0",
                         "showPercentValues": "1",
                         "showLegend": "1",
                         "legendShadow": "0",
                         "legendBorderAlpha": "1",
                         "defaultCenterLabel": "Total Tasks("+total_tasks+")",
                         "centerLabel": "",
                         "centerLabelBold": "0",
                         "showTooltip": "1",
                         "decimals": "0",
                         "captionFontSize": "12",
                         "subcaptionFontSize": "12",
                         "subcaptionFontBold": "0",
                         "outCnvBaseFont": "verdana",
                         "baseFont": "verdana",
                     },
                     "data": task_chart
                 }
             }).render();
             var visitsChart = new FusionCharts({
                 type: 'doughnut2d',
                 renderAt: 'ind-inspectors-visits-report',
                 width: '400',
                 height: '400',
                 dataFormat: 'json',
                 dataSource: {
                     "chart": {
                         "caption": "",
                         "subCaption": "",
                         "numberPrefix": "",
                         "paletteColors": "#1aaf5d, #0075c2, #f2c500,#f45b00,#8e0000",
                         "bgColor": "#ffffff",
                         "showBorder": "0",
                         "use3DLighting": "0",
                         "showShadow": "1",
                         "enableSmartLabels": "1",
                         "startingAngle": "310",
                         "showLabels": "0",
                         "showPercentValues": "1",
                         "showLegend": "1",
                         "legendShadow": "0",
                         "legendBorderAlpha": "1",
                         "defaultCenterLabel": "Companies Visits",
                         "centerLabel": "",
                         "centerLabelBold": "0",
                         "showTooltip": "1",
                         "decimals": "0",
                         "captionFontSize": "12",
                         "subcaptionFontSize": "12",
                         "subcaptionFontBold": "0",
                         "outCnvBaseFont": "verdana",
                         "baseFont": "verdana",

                     },
                     "data":data.categories
                 }
             }).render();
             var activeHours = secondsToHms(data.hours.active);
             var inactiveHours = secondsToHms(data.hours.inactive);
             var status_chart = [];
             if(data.hours.active!=null)
             {
                 status_chart.push({ "label": "Active("+activeHours+")", "value":  data.hours.active});
             }

             if(data.hours.inactive!=null)
             {
                 status_chart.push({ "label": "Inactive("+inactiveHours+")", "value":  data.hours.inactive});
             }


             var hoursChart = new FusionCharts({
                 type: 'doughnut2d',
                 renderAt: 'ind-inspectors-status-report',
                 width: '400',
                 height: '400',
                 dataFormat: 'json',
                 dataSource: {
                     "chart": {
                         "caption": "",
                         "subCaption": "",
                         "numberPrefix": "",
                         "paletteColors": "#1aaf5d, #0075c2",
                         "bgColor": "#ffffff",
                         "showBorder": "0",
                         "use3DLighting": "0",
                         "showShadow": "1",
                         "enableSmartLabels": "1",
                         "startingAngle": "310",
                         "showLabels": "0",
                         "showPercentValues": "1",
                         "showLegend": "1",
                         "legendShadow": "0",
                         "legendBorderAlpha": "1",
                         "defaultCenterLabel": "Active/ Inactive Hours",
                         "centerLabel": "",
                         "centerLabelBold": "0",
                         "showTooltip": "1",
                         "decimals": "0",
                         "captionFontSize": "12",
                         "subcaptionFontSize": "12",
                         "subcaptionFontBold": "0",
                         "outCnvBaseFont": "verdana",
                         "baseFont": "verdana",
                     },
                     "data": status_chart
                 }
             }).render();

             var avg_daily_active_inactive_hours =  data.avg_daily_active_inactive;
             var task_report =  data.task_report;

             var avg_status_content = '';
             var on_way_content = '';
             var duration_content = '';
             var avg_status_content = '';

             $(".avg_way_time").html("Avg Time("+secondsToHms(data.avg_time.avg_on_way_duration)+")");
             $(".avg_performed_time").html("Avg Time("+secondsToHms(data.avg_time.avg_task_duration)+")");
             $(".avg_active_inactive").html(avg_daily_active_inactive_hours.total_average);


             $.each(avg_daily_active_inactive_hours, function (index, value) {

                if(value.active)
                {
                    avg_status_content+='<tr><td>'+value.date+'</td><td>'+(value.active)+'</td></tr>';
                }

             });


             $.each(task_report, function (index, value) {
                 if(value.company_name!=null){
                     on_way_content+='<tr><td>'+value.company_name+'</td><td>'+value.completed_date+'</td><td>'+secondsToHms(value.onWayDuration)+'</td></tr>';
                     duration_content+='<tr><td>'+value.company_name+'</td><td>'+value.completed_date+'</td><td>'+secondsToHms(value.taskDuration)+'</td></tr>';

                 }

             });

             var avg_active_content = '<table class="table table-striped">'
                 +'<thead><tr>'
                 +'<th>Date</th>'
                 +'<th>Active</th>'
                 +'</tr></thead><tbody>'+avg_status_content
                 +'</tbody></table>';

             var on_my_way_record = '<table class="table table-striped">'
                 +'<thead><tr>'
                 +'<th>Company</th>'
                 +'<th>Date</th>'
                 +'<th>On Way Duration</th>'
                 +'</tr></thead><tbody>'+on_way_content
                 +'</tbody></table>';

             var task_duration_record = '<table class="table table-striped">'
                 +'<thead><tr>'
                 +'<th>Company</th>'
                 +'<th>Date</th>'
                 +'<th>Task Duration</th>'
                 +'</tr></thead><tbody>'+duration_content
                 +'</tbody></table>';

             $('.avg_daily_status').html(avg_active_content);
             $('.task_performace_cont').html(task_duration_record);
             $('.task_on_way_cont').html(on_my_way_record);


             setTimeout(function () {
                 waitingDialog.hide();
             }, 1000)
         },
         error: function () {
         }
     });
 }


 function getInspectorsReportBackup( )
 {
    var insIDs = "";
    var start_date = $('#start_date').val();
    var end_date = $('#end_date').val();
    $('.inspector-select-box').each(function (index, obj) {
        if($(obj).is(":checked")){
            insIDs+=$(obj).val()+",";
        }
     })

    $.ajax({
         url: base_url + "admin/reports/getInspectorsReport/",
         type: "POST",
         data: {inspectorID:insIDs,  start_date:start_date, end_date:end_date,  csrf_dtcm_token:csrf_token },
         success: function (data) {

         var onwayIns = [];
         var taskIns = [];
         var onwayValues = [];
         var activeHours = [];
         var completedTaskCount = [];
         var completedTaskCountIns = [];

             $.each(data.task_on_way, function (index, value) {
                 onwayIns.push({ "label": value.first_name});
                 onwayValues.push({ "value": Math.round(parseInt(value.duration)/60/60), "displayValue":secondsToHms(value.on_way_duration)});
                // activeHours.push({ "value": Math.round(parseInt(value.task_duration)/60/60), "displayValue":secondsToHms(value.task_duration)});
                // activeHours.push({ "label": value.first_name, "value":  Math.round(parseInt(value.task_duration)/60/60), "displayValue":secondsToHms(value.task_duration)});
             });

             $.each(data.task_duration, function (index, value) {
                 taskIns.push({ "label": value.first_name});
                 activeHours.push({ "value": Math.round(parseInt(value.duration)/60/60), "displayValue":secondsToHms(value.task_duration)});
                // activeHours.push({ "label": value.first_name, "value":  Math.round(parseInt(value.task_duration)/60/60), "displayValue":secondsToHms(value.task_duration)});
             });

             $.each(data.completed_tasks, function (index, value) {
                 completedTaskCountIns.push({ "label": value.first_name});
                 completedTaskCount.push({  "value":  value.total_tasks, "displayValue":value.total_tasks+" visits"});
             });

             var fusioncharts = new FusionCharts({
                     type: 'scrollColumn2d',
                     renderAt: 'inspectors-on-way-report',
                     width: '100%',
                     height: '350',
                     dataFormat: 'json',
                     dataSource: {
                         "chart": {
                             "caption": "On My Way Chart",
                             "subcaption": "",
                             "xaxisname": "Inspectors",
                             "yaxisname": "On Way Time",
                             "showvalues": "1",
                             "placeValuesInside": "1",
                             "rotateValues": "1",
                             "valueFontColor": "#ffffff",
                             "numberprefix": "Hours ",

                             //Cosmetics
                             "baseFontColor": "#333333",
                             "baseFont": "DroidArabicKufi",
                             "captionFontSize": "14",
                             "subcaptionFontSize": "14",
                             "subcaptionFontBold": "0",
                             "showborder": "0",
                             "paletteColors": "#0075c2",
                             "bgcolor": "#FFFFFF",
                             "showalternatehgridcolor": "0",
                             "showplotborder": "0",
                             "labeldisplay": "WRAP",
                             "divlinecolor": "#CCCCCC",
                             "showcanvasborder": "0",
                             "linethickness": "5",
                             "plotfillalpha": "100",
                             "plotgradientcolor": "",
                             "numVisiblePlot": "6",
                             "divlineAlpha": "100",
                             "divlineColor": "#999999",
                             "divlineThickness": "1",
                             "divLineIsDashed": "1",
                             "divLineDashLen": "1",
                             "divLineGapLen": "1",
                             "scrollheight": "12",
                             "flatScrollBars": "1",
                             "scrollShowButtons": "0",
                             "scrollColor": "#cccccc",
                             "showHoverEffect": "1",
                             "outCnvBaseFont": "DroidArabicKufi"
                         },
                         "categories": [{
                             "category": onwayIns
                         }],
                         "dataset": [{
                             "data": onwayValues
                         }]
                     }
                 }
             );
             fusioncharts.render();
             var activecharts = new FusionCharts({
                     type: 'scrollColumn2d',
                     renderAt: 'inspectors-active-inactive-report',
                     width: '100%',
                     height: '350',
                     dataFormat: 'json',
                     dataSource: {
                         "chart": {
                             "caption": "Active Hours Chart",
                             "subcaption": "",
                             "xaxisname": "Inspectors",
                             "yaxisname": "Active Hours",
                             "showvalues": "1",
                             "placeValuesInside": "1",
                             "rotateValues": "1",
                             "valueFontColor": "#ffffff",
                             "numberprefix": "Hours ",

                             //Cosmetics
                             "baseFontColor": "#333333",
                             "baseFont": "DroidArabicKufi",
                             "captionFontSize": "14",
                             "subcaptionFontSize": "14",
                             "subcaptionFontBold": "0",
                             "showborder": "0",
                             "paletteColors": "#f2c500",
                             "bgcolor": "#FFFFFF",
                             "showalternatehgridcolor": "0",
                             "showplotborder": "0",
                             "labeldisplay": "WRAP",
                             "divlinecolor": "#CCCCCC",
                             "showcanvasborder": "0",
                             "linethickness": "5",
                             "plotfillalpha": "100",
                             "plotgradientcolor": "",
                             "numVisiblePlot": "6",
                             "divlineAlpha": "100",
                             "divlineColor": "#999999",
                             "divlineThickness": "1",
                             "divLineIsDashed": "1",
                             "divLineDashLen": "1",
                             "divLineGapLen": "1",
                             "scrollheight": "12",
                             "flatScrollBars": "1",
                             "scrollShowButtons": "0",
                             "scrollColor": "#cccccc",
                             "showHoverEffect": "1",
                             "outCnvBaseFont": "DroidArabicKufi"
                         },
                         "categories": [{
                             "category": taskIns
                         }],
                         "dataset": [{
                             "data": activeHours
                         }]
                     }
                 }
             );
             activecharts.render();

             var visitscharts = new FusionCharts({
                     type: 'scrollColumn2d',
                     renderAt: 'inspectors-visits-report',
                     width: '100%',
                     height: '350',
                     dataFormat: 'json',
                     dataSource: {
                         "chart": {
                             "caption": "Visits Chart",
                             "subcaption": "",
                             "xaxisname": "Inspectors",
                             "yaxisname": "No of Visits",
                             "showvalues": "1",
                             "placeValuesInside": "1",
                             "rotateValues": "1",
                             "valueFontColor": "#ffffff",
                             "numberprefix": "Visits ",

                             //Cosmetics
                             "baseFontColor": "#333333",
                             "baseFont": "DroidArabicKufi",
                             "captionFontSize": "14",
                             "subcaptionFontSize": "14",
                             "subcaptionFontBold": "0",
                             "showborder": "0",
                             "paletteColors": "#1aaf5d",
                             "bgcolor": "#FFFFFF",
                             "showalternatehgridcolor": "0",
                             "showplotborder": "0",
                             "labeldisplay": "WRAP",
                             "divlinecolor": "#CCCCCC",
                             "showcanvasborder": "0",
                             "linethickness": "5",
                             "plotfillalpha": "100",
                             "plotgradientcolor": "",
                             "numVisiblePlot": "6",
                             "divlineAlpha": "100",
                             "divlineColor": "#999999",
                             "divlineThickness": "1",
                             "divLineIsDashed": "1",
                             "divLineDashLen": "1",
                             "divLineGapLen": "1",
                             "scrollheight": "12",
                             "flatScrollBars": "1",
                             "scrollShowButtons": "0",
                             "scrollColor": "#cccccc",
                             "showHoverEffect": "1",
                             "outCnvBaseFont": "DroidArabicKufi"
                         },
                         "categories": [{
                             "category": completedTaskCountIns
                         }],
                         "dataset": [{
                             "data": completedTaskCount
                         }]
                     }
                 }
             );
            visitscharts.render();






            },
         error: function () {
         }
     });
 }

 function getInspectorsReport( )
 {
    var insIDs = "";
    var start_date = $('#start_date').val();
    var end_date = $('#end_date').val();
    $('.inspector-select-box').each(function (index, obj) {
        if($(obj).is(":checked")){
            insIDs+=$(obj).val()+",";
        }
     })

     waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});


     $.ajax({
         url: base_url + "admin/reports/getInspectorsReportGeneral/",
         type: "POST",
         data: {inspectorID:insIDs,  start_date:start_date, end_date:end_date,  csrf_dtcm_token:csrf_token },
         success: function (data) {

         var insVisits = [];
         var dateRange = [];
         var onwayIns = [];
         var taskIns = [];
         var onwayValues = [];
         var activeHours = [];
         var completedTaskCount = [];
         var completedTaskCountIns = [];


             $.each(data.date_range, function (index, value) {
                dateRange.push({ "label": value});
             });

            var InsVisitChart = new FusionCharts({
                 type: 'msline',
                 renderAt: 'inspectors-visits-report',
                 width: '100%',
                 height: '350',
                 dataFormat: 'json',
                 dataSource: {
                     "chart": {
                         "caption": "Visits",
                         "subCaption": "",
                         "captionFontSize": "12",
                         "subcaptionFontSize": "12",
                         "subcaptionFontBold": "0",
                        // "paletteColors": "#0075c2,#1aaf5d,#ad881a,#adad1a,#88ad1a,#63ad1a,#3fad1a,#1aad1a,#1aad3f,#00bfff,#00ffff,#00ffbf,#ff00ff",
                         "bgcolor": "#ffffff",
                         "showBorder": "0",
                         "showShadow": "0",
                         "showCanvasBorder": "0",
                         "usePlotGradientColor": "1",
                         "legendBorderAlpha": "0",
                         "legendShadow": "0",
                         "showAxisLines": "0",
                         "showAlternateHGridColor": "0",
                         "divlineThickness": "1",
                         "divLineIsDashed": "1",
                         "divLineDashLen": "1",
                         "divLineGapLen": "1",
                         "xAxisName": "Date",
                         "yaxisname": "No. of Visits",
                         "showValues": "0",
                         "palette": "20"



                     },
                     "categories": [
                         {
                             "category": dateRange
                         }
                     ],
                     "dataset": data.completed_tasks,
                     "trendlines": [
                         {
                             "line": [
                                 {
                                     "startvalue": "17022",
                                     "color": "#6baa01",
                                     "valueOnRight": "1",
                                     "displayvalue": "Average"
                                 }
                             ]
                         }
                     ]
                 }
             }).render();
             var InsOnWayChart = new FusionCharts({
                 type: 'msline',
                 renderAt: 'inspectors-on-way-report',
                 width: '100%',
                 height: '350',
                 dataFormat: 'json',
                 dataSource: {
                     "chart": {
                         "caption": "On My Way Time",
                         "subCaption": "",
                         "captionFontSize": "12",
                         "subcaptionFontSize": "12",
                         "subcaptionFontBold": "0",
                        // "paletteColors": "#0075c2,#1aaf5d,#ad881a,#adad1a,#88ad1a,#63ad1a,#3fad1a,#1aad1a,#1aad3f,#00bfff,#00ffff,#00ffbf,#ff00ff",
                         "bgcolor": "#ffffff",
                         "showBorder": "0",
                         "showShadow": "0",
                         "showCanvasBorder": "0",
                         "usePlotGradientColor": "1",
                         "legendBorderAlpha": "0",
                         "legendShadow": "0",
                         "showAxisLines": "0",
                         "showAlternateHGridColor": "0",
                         "divlineThickness": "1",
                         "divLineIsDashed": "1",
                         "divLineDashLen": "1",
                         "divLineGapLen": "1",
                         "xAxisName": "Date",
                         "yaxisname": "Hours",
                         "showValues": "0",
                         "palette": "20"



                     },
                     "categories": [
                         {
                             "category": dateRange
                         }
                     ],
                     "dataset": data.task_on_way,
                     "trendlines": [
                         {
                             "line": [
                                 {
                                     "startvalue": "17022",
                                     "color": "#6baa01",
                                     "valueOnRight": "1",
                                     "displayvalue": "Average"
                                 }
                             ]
                         }
                     ]
                 }
             }).render();
             var InsDurationChart = new FusionCharts({
                 type: 'msline',
                 renderAt: 'inspectors-duration-report',
                 width: '100%',
                 height: '350',
                 dataFormat: 'json',
                 dataSource: {
                     "chart": {
                         "caption": "Task Duration",
                         "subCaption": "",
                         "captionFontSize": "12",
                         "subcaptionFontSize": "12",
                         "subcaptionFontBold": "0",
                        // "paletteColors": "#0075c2,#1aaf5d,#ad881a,#adad1a,#88ad1a,#63ad1a,#3fad1a,#1aad1a,#1aad3f,#00bfff,#00ffff,#00ffbf,#ff00ff",
                         "bgcolor": "#ffffff",
                         "showBorder": "0",
                         "showShadow": "0",
                         "showCanvasBorder": "0",
                         "usePlotGradientColor": "1",
                         "legendBorderAlpha": "0",
                         "legendShadow": "0",
                         "showAxisLines": "0",
                         "showAlternateHGridColor": "0",
                         "divlineThickness": "1",
                         "divLineIsDashed": "1",
                         "divLineDashLen": "1",
                         "divLineGapLen": "1",
                         "xAxisName": "Date",
                         "yaxisname": "Hours",
                         "showValues": "0",
                         "palette": "20"



                     },
                     "categories": [
                         {
                             "category": dateRange
                         }
                     ],
                     "dataset": data.task_duration,
                     "trendlines": [
                         {
                             "line": [
                                 {
                                     "startvalue": "17022",
                                     "color": "#6baa01",
                                     "valueOnRight": "1",
                                     "displayvalue": "Average"
                                 }
                             ]
                         }
                     ]
                 }
             }).render();
             var InsActiveChart = new FusionCharts({
                 type: 'msline',
                 renderAt: 'inspectors-active-inactive-report',
                 width: '100%',
                 height: '350',
                 dataFormat: 'json',
                 dataSource: {
                     "chart": {
                         "caption": "Active Hours",
                         "subCaption": "",
                         "captionFontSize": "12",
                         "subcaptionFontSize": "12",
                         "subcaptionFontBold": "0",
                        // "paletteColors": "#0075c2,#1aaf5d,#ad881a,#adad1a,#88ad1a,#63ad1a,#3fad1a,#1aad1a,#1aad3f,#00bfff,#00ffff,#00ffbf,#ff00ff",
                         "bgcolor": "#ffffff",
                         "showBorder": "0",
                         "showShadow": "0",
                         "showCanvasBorder": "0",
                         "usePlotGradientColor": "1",
                         "legendBorderAlpha": "0",
                         "legendShadow": "0",
                         "showAxisLines": "0",
                         "showAlternateHGridColor": "0",
                         "divlineThickness": "1",
                         "divLineIsDashed": "1",
                         "divLineDashLen": "1",
                         "divLineGapLen": "1",
                         "xAxisName": "Date",
                         "yaxisname": "Hours",
                         "showValues": "0",
                         "palette": "20"



                     },
                     "categories": [
                         {
                             "category": dateRange
                         }
                     ],
                     "dataset": data.active_time,
                     "trendlines": [
                         {
                             "line": [
                                 {
                                     "startvalue": "17022",
                                     "color": "#6baa01",
                                     "valueOnRight": "1",
                                     "displayvalue": "Average"
                                 }
                             ]
                         }
                     ]
                 }
             }).render();

            setTimeout(function () {
                waitingDialog.hide();
            }, 1000)




            },
         error: function () {
             waitingDialog.hide();
         }
     });
 }

 function getCompanyGeneralReport(type , companyID)
 {
    $.ajax({
         url: base_url + "admin/reports/getCompaniesGeneralReport/",
         type: "POST",
         data: { companyID:companyID,  csrf_dtcm_token:csrf_token },
         success: function (data) {


             var completedTaskData = [{
                 label: ""+data.labels.without_vio+"("+data.company_task.successfull+")",
                 data: data.company_task.successfull
             }, {
                 label: ""+data.labels.with_violation+"("+data.company_task.unsuccessfull+")",
                 data: data.company_task.unsuccessfull
             }];



             var allTaskData = [{
                 label: ""+data.labels.active_tasks+"("+data.tasks.active+")",
                 data: data.tasks.active
             }, {
                 label: ""+data.labels.completed_tasks+"("+data.tasks.completed+")",
                 data: data.tasks.completed
             }, {
                 label: ""+data.labels.not_started+"("+data.tasks.notstarted+")",
                 data: data.tasks.notstarted
             }];


             if(data.lang == "arb")
             {
                 var completedTaskData = [{
                     label: "("+data.company_task.successfull+")"+data.labels.without_vio+"",
                     data: data.company_task.successfull
                 }, {
                     label: "("+data.company_task.unsuccessfull+")"+data.labels.with_violation+"",
                     data: data.company_task.unsuccessfull
                 }];



                 var allTaskData = [{
                     label: "("+data.tasks.active+")"+data.labels.active_tasks+"",
                     data: data.tasks.active
                 }, {
                     label: "("+data.tasks.completed+")"+data.labels.completed_tasks+"",
                     data: data.tasks.completed
                 }, {
                     label: "("+data.tasks.notstarted+")"+data.labels.not_started+"",
                     data: data.tasks.notstarted
                 }];
             }

             if(type=="general")
            {



                $.plot($("#inspectors-report-chart"), allTaskData, {
                    series: {
                        pie: {
                            show: true
                        }
                    },
                    grid: {
                        hoverable: true
                    },
                    tooltip: true,
                    tooltipOpts: {
                        content: "%p.0%, %s", // show percentages, rounding to 2 decimal places
                        shifts: {
                            x: 20,
                            y: 0
                        },
                        defaultTheme: false
                    },
                    colors:["#0000FF" , "#0AC92B", "#B21516"]
                });
                $.plot($("#task-report-chart"), completedTaskData, {
                    series: {
                        pie: {
                            show: true
                        }
                    },
                    grid: {
                        hoverable: true
                    },
                    tooltip: true,
                    tooltipOpts: {
                        content: "%p.0%, %s", // show percentages, rounding to 2 decimal places
                        shifts: {
                            x: 20,
                            y: 0
                        },
                        defaultTheme: false
                    },
                    colors:["#0AC92B", "#B21516",]
                });




            }else if(type=="company"){

                 $.plot($("#task-report-chart"), completedTaskData, {
                     series: {
                         pie: {
                             show: true
                         }
                     },
                     grid: {
                         hoverable: true
                     },
                     tooltip: true,
                     tooltipOpts: {
                         content: "%p.0%, %s", // show percentages, rounding to 2 decimal places
                         shifts: {
                             x: 20,
                             y: 0
                         },
                         defaultTheme: false
                     },
                     colors:["#0AC92B", "#B21516",]
                 });
             }





         },
         error: function () {
         }
     });
 }

 function  filterInspectorReport(start_date, end_date)
 {
     waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

     var formdata = $("#task_report_form").serialize();
     formdata+='&start_date='+start_date+'&end_date='+end_date;
     $.ajax({
         url: base_url + "admin/reports/filter_individual_inspector_report/",
         type: "POST",
         data: { formdata:formdata,  csrf_dtcm_token:csrf_token },
         success: function (data) {
             $(".inspector_filter_tbl").html(data);
             $('.record_tbl_spec').DataTable({
                 dom: 'Bfrtip',
                 buttons: [
                     'excelHtml5',
                     'csvHtml5'

                 ],
                 responsive: true,
                 paging: false,
                 info: false,
                 searching:false,
                 bDestroy:true
             });

             setTimeout(function () {
                 waitingDialog.hide();
             }, 1000);

             $(".freelance_driver_detail_btn").bind("click", function () {
                 var id = $(this).data("id");
                 getDriverProfileByID(id);
             });



         },
         error: function () {
             setTimeout(function () {
                 waitingDialog.hide();
             }, 1000)
         }
     });
 }

 function  filterCompanyReport()
 {
     var formdata = $("#task_report_form").serialize();
     $.ajax({
         url: base_url + "admin/reports/filter_individual_company_report/",
         type: "POST",
         data: { formdata:formdata,  csrf_dtcm_token:csrf_token },
         success: function (data) {
             $(".company_filter_tbl").html(data);
             $('.record_tbl_spec').DataTable({
                 dom: 'Bfrtip',
                 buttons: [
                     'excelHtml5',
                     'csvHtml5'

                 ],
                 responsive: true,
                 paging: false,
                 info: false,
                 searching:false,
                 bDestroy:true
             });
         },
         error: function () {
         }
     });
 }

 function  filterInspectorViolationReport(start_date, end_date)
 {
     var inspectorID = $("#inspector_id").val();
     var companyID = $("#company_id").val();
     waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

     $.ajax({
         url: base_url + "admin/reports/filter_individual_inspector_vio_report/",
         type: "POST",
         data: { inspectorID:inspectorID, companyID:companyID, start_date:start_date, end_date:end_date, csrf_dtcm_token:csrf_token },
         success: function (data) {
             $(".violation_filter_tbl").html(data);
             $('.record_tbl_spec').DataTable({
                 dom: 'Bfrtip',
                 buttons: [
                     'excelHtml5',
                     'csvHtml5'

                 ],
                 responsive: true,
                 paging: false,
                 info: false,
                 searching:false,
                 bDestroy:true
             });

             setTimeout(function () {
                 waitingDialog.hide();
             }, 1000);

             $(".freelance_driver_detail_btn").bind("click", function () {
                 var id = $(this).data("id");
                 getDriverProfileByID(id);
             });

         },
         error: function () {
             setTimeout(function () {
                 waitingDialog.hide();
             }, 1000)
         }
     });
 }

 function  filterCompanyViolationReport()
 {
     var inspectorID = $("#inspector_id").val();
     var companyID = $("#company_id").val();
     $.ajax({
         url: base_url + "admin/reports/filter_individual_inspector_vio_report/",
         type: "POST",
         data: { inspectorID:inspectorID, companyID:companyID, csrf_dtcm_token:csrf_token },
         success: function (data) {
             $(".violation_filter_tbl").html(data);
             $('.record_tbl_spec').DataTable({
                 dom: 'Bfrtip',
                 buttons: [
                     'excelHtml5',
                     'csvHtml5'

                 ],
                 responsive: true,
                 paging: false,
                 info: false,
                 searching:false,
                 bDestroy:true
             });
         },
         error: function () {
         }
     });
 }

 function  filterViolationReport()
 {
     var formdata = $("#task_report_form").serialize();
     $.ajax({
         url: base_url + "admin/reports/filter_violation_report/",
         type: "POST",
         data: { formdata:formdata,  csrf_dtcm_token:csrf_token },
         success: function (data) {
             $(".violation_report").html(data);
             $('.record_tbl_spec').DataTable({
                 dom: 'Bfrtip',
                 buttons: [
                     'excelHtml5',
                     'csvHtml5'

                 ],
                 responsive: true,
                 paging: false,
                 info: false,
                 searching:false,
                 bDestroy:true
             });
         },
         error: function () {
         }
     });
 }

 function  getFilteredEstablishments()
 {
     var formdata = $("#company_form").serialize();


     if( xhr != null ) {
         xhr.abort();
         xhr = null;
     }

     xhr  = $.ajax({
         url: base_url + "admin/company/getFilteredCompanies/",
         type: "POST",
         data: { formdata:formdata,  csrf_dtcm_token:csrf_token },
         success: function (data) {
             $("#listing_container").html(data);
             $('.record_tbl').DataTable({
                 responsive: true,
                 paging: false,
                 info: false,
                 "order": []
             });

             $('.company_detail_btn').bind('click', function(){
                 getCompanyDetailById($(this).data("id"));
             })
             $('.delete_btn').bind('click', function(){
                 var id = $(this).data('id');

                 var type = $(this).data('type');
                 var obj = $(this).parent().parent();
                 delete_obj(id, type, obj);
             })
         },
         error: function () {
         }
     });
 }



 function getViolationAttachedMedia(id)
 {
     $.ajax({
         url: base_url + "admin/violation/getViolationAttachedMedia/",
         type: "POST",
         data: { id:id,  csrf_dtcm_token:csrf_token },
         success: function (data) {

             if(data.response=="success")
             {
                 var content = '';

                 $.each(data.data, function (index, value) {

                     if(value.media_type=="image")
                     {
                        content+='<img src="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'" width="500" height="500"><br/>'
                     }
                     else if(value.media_type=="audio")
                     {
                        content+='<audio controls>'
                           +'<source src="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'"  type="audio/ogg">'
                     +'<source src="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'" type="audio/mpeg">'
                     +'</audio><br/>'
                     }else {
                        content+='<a href="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'" target="_blank">Check Notes</a><br/>'
                     }

                 })

                 $('.evidence-container').html(content);
                 $('#evidenceModel').modal("show");
             }
         },
         error: function () {
         }
     });
 }

 function get_inspector_task_filters(status, company_id)
 {
     var inspector_id = $('#inspector_id').val();

     waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

     $.ajax({
         url: base_url + "admin/reports/filter_individual_inspector_report/",
         type: "POST",
         data: {"status": status, 'inspector_id':inspector_id, 'company_id':company_id, csrf_dtcm_token:csrf_token},
         success: function (data) {
             $('.inspector_filter_tbl').html(data);
             $('.inspector_filter_tbl .record_tbl_spec').DataTable({
                 dom: 'Bfrtip',
                 buttons: [
                     'excelHtml5',
                     'csvHtml5',
                     'pdfHtml5',
                     'print'
                 ],
                 responsive: true,
                 paging: false,
                 info: false
             });

             setTimeout(function () {
                 waitingDialog.hide();
             }, 1000)
         },
         error: function () {

             setTimeout(function () {
                 waitingDialog.hide();
             }, 1000)
         }
     });
 }


 function filter_violation_report(id)
 {

     $.ajax({
         url: base_url + "admin/reports/filter_violation_report/",
         type: "POST",
         data: {"id": id, 'start_date':'', 'end_date':'', csrf_dtcm_token:csrf_token},
         success: function (data) {
             $('.violation_report').html(data);
             $('.record_tbl_spec').DataTable({
                 dom: 'Bfrtip',
                 buttons: [
                     'excelHtml5',
                     'csvHtml5',
                     'pdfHtml5',
                     'print'
                 ],
                 responsive: true,
                 paging: false,
                 info: false
             });


         },
         error: function () {
         }
     });
 }



 function get_inspector_report_details(inspector_id)
 {
     if (inspector_id != "") {
         $.ajax({
             url: base_url + "admin/reports/get_inspector_report_details/",
             type: "POST",
             data: {"inspector_id": inspector_id, csrf_dtcm_token:csrf_token},
             success: function (data) {
                 var content = "";
                 if(data.response =="success")
                 {

                     content+='<tr><th>Name</th><td>'+data.data.first_name+' '+data.data.last_name+'</td>' +
                         '<td rowspan="4"><img src="'+base_url+'uploads/thumbnail/100X100'+data.data.picture+'"></td></tr>' +
                         '<tr><th>Status</th><td>'+data.data.status+'</td></tr>' +
                         '<tr><th>Email</th><td>'+data.data.email+'</td></tr>' +
                         '<tr><th>Contact</th><td>'+data.data.contact_no+'</td></tr>'+
                         '<tr><th>Rating</th><td colspan="2"><input id="ins-rating2" value="'+data.data.earned_ratings+'" disabled type="number" data-symbol="&#xf005;" data-glyphicon="false" data-rating-class="rating-fa"  class="rating" min=0 max=5  data-size="sm"></td></tr>'
                     $('.ins-record-tbl').html(content);
                     $('.general_container').hide();
                     $('.individual_ins_container').fadeIn();
                     $('#ins-rating2').rating();
                 }
                 //$('.report_container').html(data);
             },
             error: function () {
             }
         });
     }
     else
     {
         $('.individual_ins_container').hide();
         $('.general_container').fadeIn();
     }


 }

 function get_company_report_details(company_id)
 {
     if (company_id != "") {

         $('.general_report').fadeOut();
         $('.individual_report').fadeIn();

         /*  $.ajax({
          url: base_url + "admin/reports/get_company_report_details/",
          type: "POST",
          data: {"company_id": company_id, 'type': type},
          success: function (data) {
          $('.report_container').html(data);
          },
          error: function () {
          }
          });*/
     }
     else
     {
         $('.individual_report').fadeOut();
         $('.general_report').fadeIn();

     }


 }


 /*reports section  end*/

 /* incident report section*/

 function submitIncidentAssignTaskForm()
 {
     $(".glyphicon-refresh-animate").removeClass("hidden");
     $(".task-msg").addClass("hidden");
     $(".date_availabity_msg").addClass("hidden");

     var formdata = $('#task_assign_form').serialize();
     formdata+="&incidentID="+incidentID+"&csrf_dtcm_token="+csrf_token


     $.ajax({
         type: 'POST',
         data: formdata,
         url: base_url + "admin/task/assignTaskByMap/",
         success: function(data) {
             if (data.response == "success") {


                 $(".task-msg").removeClass("hidden");
                 $(".task-msg").removeClass("alert-danger");
                 $(".task-msg").addClass("alert-success");
                 $(".task-msg").html(data.msg)
                 $('#task_assign_form')[0].reset();

                 $(incidentObj).remove();

                 setTimeout(function(){
                     $('.modal')
                         .prop('class', 'modal fade') // revert to default
                         .addClass('right' );
                     $('#taskAssignmentModal').modal('hide');
                     $('.task-msg').addClass("hidden");

                 }, 3000)

                 updateIncidentReportStatus(incidentID);
             }
             else {
                 $(".task-msg").removeClass("hidden");
                 $(".task-msg").removeClass("alert-success");
                 $(".task-msg").addClass("alert-danger");
                 $('.task-msg').html(data.msg);
                 setTimeout(function(){
                     $('.task-msg').addClass("hidden");
                 }, 3000)
             }

             setTimeout(function () {
                 $(".glyphicon-refresh-animate").addClass("hidden");
             }, 1000)
         },
         error:function(e){
             // Error
         }
     });

 }

 function updateIncidentReportStatus(id)
 {


     $.ajax({
         type: 'POST',
         data: {id:id,csrf_dtcm_token:csrf_token },
         url: base_url + "admin/incident_report/updateIncidentReportStatus/",
         success: function(data) {
         },
         error:function(e){
             // Error
         }
     });

 }

 function getIncidentNotes(id)
 {
     $.ajax({
         url: base_url + "admin/incident_report/getIncidentReportNotes/",
         type: "POST",
         data: { id:id,  csrf_dtcm_token:csrf_token },
         success: function (data) {

             if(data.response=="success")
             {
                $('.incident_note_panel p').html(data.notes);

             }else{
                 $('.incident_note_panel p').html("No notes found!");
             }
             $('#incidentNoteModal').modal("show");
         },
         error: function () {
         }
     });
 }


 function getIncidentMediaAndNotes(id)
 {
     $.ajax({
         url: base_url + "admin/incident_report/getIncidentReportMediaAndNotes/",
         type: "POST",
         data: { id:id,  csrf_dtcm_token:csrf_token },
         success: function (data) {


             var image_content = "";
             var audio_content = "";





            // $("#old_image_id").val("");
             //$("#old_audio_id").val("");

             if(data.notes)
             {
                 $("#incident_notes").val(data.notes);
             }


             if(data.media)
             {




                 $.each(data.media, function (index, value) {

                     if(value.media_type=="image")
                     {
                        //$("#old_image_id").val(value.id);
                         image_content += '<div class="form-group incident_img_container"><input type="hidden" name="media[]" value="'+value.id+'"><label class="col-sm-3 control-label" for="form_type"></label>' +
                             ' <div class="col-sm-7"><img src="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'" width="100%" ></div>' +
                             '<div class="col-sm-2"><a href="#" class="btn btn-outline btn-info no-border attach_image"><i class="fa fa-edit"></i></a> </div></div>';
                     }
                     else if(value.media_type=="audio")
                     {
                        // $("#old_audio_id").val(value.id);
                         audio_content = '<div class="form-group incident_aud_container"><input type="hidden" name="media[]" value="'+value.id+'"><label class="col-sm-3 control-label" for="form_type"></label>' +
                             '<div class="col-sm-7"><audio controls>'
                             +'<source src="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'"  type="audio/ogg">'
                             +'<source src="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'" type="audio/mpeg">'
                             +'</audio></div><div class="col-sm-2"><a href="#" class="btn btn-outline btn-info no-border attach_audio"><i class="fa fa-edit"></i></a> </div></div>'
                     }

                 })



             }

             if(image_content==""){
                 image_content = '<div class="form-group incident_img_container"><label class="col-sm-3 control-label" for="form_type"></label>' +
                     ' <div class="col-sm-7"><a href="#" class="btn btn-primary btn-info no-border attach_image"><i class="fa fa-plus"></i> Add Image</a></div>' +
                     '<div class="col-sm-2"> </div></div>' ;
             }
             if(audio_content==""){
                 audio_content = '<div class="form-group incident_aud_container"><label class="col-sm-3 control-label" for="form_type"></label>' +
                     ' <div class="col-sm-7"><a href="#" class="btn btn-primary btn-info no-border attach_audio"><i class="fa fa-plus"></i> Add Audio</a></div>' +
                     '<div class="col-sm-2"> </div></div>';
             }

             media_content = image_content+audio_content;
             $(".incident_media_content").html(media_content);
             $('#incidentNoteMediaModal').modal("show");
             $(".attach_image").click(function () {
                 uploadImageFile($(this));
             })

             $(".attach_image").trigger("click");

             uploadAudioFile($('.attach_audio'));
         },
         error: function () {
         }
     });
 }

 function getIncidentMedia(id)
 {
     $.ajax({
         url: base_url + "admin/incident_report/getIncidentReportMedia/",
         type: "POST",
         data: { id:id,  csrf_dtcm_token:csrf_token },
         success: function (data) {

             if(data.response=="success")
             {
                 var content = '';

                 $.each(data.data, function (index, value) {

                     if(value.media_type=="image")
                     {
                         content+='<div class="col-sm-12 top-buffer"><img src="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'" width="400" height="400"></div>'
                     }
                     else if(value.media_type=="audio")
                     {
                         content+='<div class="col-sm-12 top-buffer"><audio controls>'
                             +'<source src="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'"  type="audio/ogg">'
                             +'<source src="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'" type="audio/mpeg">'
                             +'</audio></div> '
                     }else {
                         content+='<a href="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'" target="_blank">Check Notes</a>'
                     }

                 })

                 $('.incident_media_panel').html(content);

             }
             else{
                 $('.incident_media_panel').html("<p>No media uploaded!</p>");
             }

                $('#incidentmediaModal').modal("show");

                /*setTimeout(function () {
                    $('.incident_media_panel').slimScroll({
                        height: 'auto'
                    });
                }, 500)*/

         },
         error: function () {
         }
     });
 }


 function showIncidentEmailPopup(id)
 {

    $('#email_form [name="incident_id"]').val(id);

     $.ajax({
         url: base_url + "admin/incident_report/getIncidentReportMediaAndNotes/",
         type: "POST",
         data: { id:id,  csrf_dtcm_token:csrf_token },
         success: function (data) {


             var content = "";
             var notes = "";
             var media_content = "";

             if(data.notes!="" && data.notes !=  null)
             {
                 notes =   data.notes;
             }


             if(data.media && data.media.length > 0 )
             {
                 media_content = 'Media<br>';
                 $.each(data.media, function (index, value) {

                     if(value.media_type=="image")
                     {
                         media_content+='<a href="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'" target="_blank">Picture</a><br>'
                     }
                     else if(value.media_type=="audio")
                     {
                         media_content+='<a href="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'" target="_blank">Audio</a><br>'
                     }else {
                         media_content+='<a href="'+base_url+'DTCMServiceAPI/uploads/'+value.media_path+'" target="_blank">Notes</a><br>'
                     }

                 })

             }
             content+=notes+"<br>"+media_content;
           //  $('#email_form [name="body"]').val(content);
             $('#incidentEmailModal').modal("show");
         },
         error: function () {
         }
     });
 }

 function sendIncidentReportEmail()
 {
     var total_inc = $('.incident_chk_bx').filter(':checked').length;
     if( total_inc > 0 )
     {
         $(".email-msg").removeClass("alert-danger");
         $(".email-msg").addClass("alert-success hidden");

         var incident_id = "";

         $('.incident_chk_bx').filter(':checked').each(function(key){

             incident_id+= $(this).val();

             if(total_inc > (key+1)){
                 incident_id+=",";
             }
         })

         $('#email_form [name="incident_id"]').val(incident_id);
         $(".email-loader").removeClass("hidden");
         var formdata = $("#email_form").serialize();
         formdata+="&csrf_dtcm_token="+csrf_token;
         $.ajax({
             url: base_url + "admin/incident_report/sendIncidentReportEmail/",
             type: "POST",
             data: formdata,
             success: function (data) {

                 if(data.response=="success")
                 {
                     $(".email-msg").removeClass("hidden");
                     $(".email-msg").html("Incident report emailed successfully")
                     $('#email_form')[0].reset();
                     $('#email_form').formValidation('resetForm', true);

                     $('.incident_filter').trigger("change");
                 }
                 setTimeout(function () {
                     $(".email-loader").addClass("hidden");
                     $(".email-msg").addClass("hidden");
                 },3000);

                 $('#save').removeClass("disabled");
                 $('#save').attr("disabled", false);

             },
             error: function () {
             }

         });
     }else {
         $('#save').removeClass("disabled");
         $('#save').attr("disabled", false);
        $(".email-msg").removeClass("alert-success hidden");
        $(".email-msg").addClass("alert-danger");
        $(".email-msg").html("Please select atleast one incident report.");
         setTimeout(function () {
             $(".email-loader").addClass("hidden");
             $(".email-msg").addClass("hidden");
         },3000)
     }

 }
 function updateIncidentMediaAndNotes(type) {


    if(type=="more_info"){
        $(".incident-loader").removeClass("hidden");
    }else {
        $(".incident-update-loader").removeClass("hidden");
    }

     var formdata = $("#incident_more_info_form").serialize();
     formdata+="&type="+type+"&csrf_dtcm_token="+csrf_token;
     $.ajax({
         url: base_url + "admin/incident_report/updateIncidentMediaAndNotes/",
         type: "POST",
         data: formdata,
         success: function (data) {

             if(data.response=="success")
             {
                 $(".incident-msg").removeClass("hidden");
                 if(type=="more_info"){
                     $(".incident-msg").html("More info request sent successfully")
                 }else{
                     $(".incident-msg").html("Incident report updated successfully")
                 }

               //  $('#incident_more_info_form')[0].reset();

             }
             $('.incident_filter').trigger("change");
             setTimeout(function () {

                 $(".incident-loader").addClass("hidden");
                 $(".incident-update-loader").addClass("hidden");
                 $(".incident-msg").addClass("hidden");
                 $("#incident_comments").val("");
                 $(".ask_more_info_box").removeClass("hidden");
                 $(".comments_box").addClass("hidden");

             },3000);

         },
         error: function () {
         }

     });
 }

 /* incident report section end*/

 /*pool setting section */

 function savePoolSetting()
 {
    // $(".pool-generate").removeClass("hidden");

     waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

     $(".activity-code-error").addClass("hidden");
     var formdata = $("#submit_form").serialize();
     $.ajax({
         url: base_url + "admin/tasks_pool_setting/savePoolConfiguration/",
         type: "POST",
         data: formdata ,
         success: function (data) {

             if(data.response=="success")
             {
                 $('form#submit_form [name="poolID"]').val(data.poolID);


                 selectedActivityCodes = {}
                 $.each(data.activity_codes, function (index, value) {
                    if(value!=undefined)
                    {
                        selectedActivityCodes[value.activity_id] = value.activity_id;
                    }
                 });

                 newSelectedActivityCodes = {};

                 $('.show-total-tasks').html("");
                 $(".pool-success-msg").removeClass('hidden');

                 $("#pool_cycle_duration").val($("#cycle_duration").val());
                 $("#pool_booked_task_duration").val($("#booked_task_released_days").val());


             }else if(data.response=="error")
             {
                 var box = bootbox.alert(data.msg);
                 setTimeout(function() {
                     // be careful not to call box.hide() here, which will invoke jQuery's hide method
                     box.modal('hide');
                 }, 3000);
             }

             $(".selected_establishment").html('');
             $(".picked_establishment").append('');
             $(".search_company_by_name").val("");
             $(".picked_establishment_container").addClass("hidden");
             setTimeout(function () {
                 $(".pool-success-msg").addClass('hidden');
                // $(".pool-generate").addClass("hidden");
             }, 3000)

             waitingDialog.hide();
         },
         error: function () {
             waitingDialog.hide();
         }
     });
 }

 function countNoOfEstablishmentsWithActivityCode(activity_id)
 {
     $(".activity-code-error").addClass("hidden");
     var formdata = $("#submit_form").serialize();
     $.ajax({
         url: base_url + "admin/tasks_pool_setting/countNoOfEstablishmentsWithActivityCode/",
         type: "POST",
         data: {id:activity_id, csrf_dtcm_token:csrf_token} ,
         success: function (data) {
             if(data.response=="success")
             {
                 newSelectedActivityCodes[activity_id] = data.total_companies;
                 showToBeGeneratedTasks();
             }

         },
         error: function () {
         }
     });
 }

 
 function getAllActivityCodesAndEstCount() {

     $.ajax({
         url: base_url + "admin/tasks_pool_setting/getAllActivityCodesAndEstCount/",
         type: "POST",
         data: {csrf_dtcm_token:csrf_token} ,
         success: function (data) {
            $.each(data.data, function (index, value) {
                $("#bage"+value.activity_id).html(value.task_count);
            })
         },
         error: function () {
         }
     });
 }

 function searchCompanyByNameForPool(search_query){
     $.ajax({
         url: base_url + "admin/tasks_pool_setting/searchCompanyByNameForPool/",
         type: "POST",
         data: {query:search_query, csrf_dtcm_token:csrf_token} ,
         success: function (data) {

             var  content = "";
             if(data.response == "success"){


                 $.each(data.data, function (index, value) {

                     if($("#se"+value.id).length==0){

                         var company_name = (data.site_lang=="english")?value.company_name:value.company_name_arabic;
                         var pool_option = '<a href="#" class="add_est_in_pool" data-id="'+value.id+'"  data-title="'+company_name+'"><i class="fa fa-plus " ></i></a> ';
                         if(value.task_id!= null && parseInt(value.task_id) > 0 ){
                             pool_option = '<a href="#" class="remove_est_from_pool" data-id="'+value.id+'" data-task-id="'+value.task_id+'" data-title="'+company_name+'" data-type="task" ><i class="fa fa-times " style="color:red"></i></a> ';
                         }
                         content+='<li class="item" id="c'+value.id+'">'+pool_option+' '+company_name+'</li>';

                     }
                   })
             }
             $(".selected_establishment").html(content);

             $('.add_est_in_pool').bind("click", function () {
                 addEstToPool($(this));
             });


             $('.remove_est_from_pool').bind('click', function(){
                 var id = $(this).data('task-id');
                 var type = $(this).data('type');
                 var obj = $(this).parent();
                 delete_obj(id, type, obj);
             })

             avoid_hash();



         },
         error: function () {
         }
     });
 }

 function addEstToPool(obj) {
     var id = $(obj).data("id");
     var title = $(obj).data("title");
     $(obj).parent().remove();
     var content ='<li class="item" id="se'+id+'"><input type="hidden" name="picked_pool_est[]" value="'+id+'">' +
         '<a hred="#" class="remove_picked_est"><i class="fa fa-times " style="color:red"></i></a> '+title+'</li>';
        $(".picked_establishment").append(content);
     $(".picked_establishment_container").removeClass("hidden");

     $(".remove_picked_est").bind("click", function () {
         $(this).parent().remove();
     })
     avoid_hash();


 }

 function  removePoolAndAllSettings(id, obj){

     $.ajax({
         url: base_url + "admin/tasks_pool_setting/removePoolAndAllSettings/",
         type: "POST",
         data: {id:id, csrf_dtcm_token:csrf_token} ,
         success: function (data) {
             if(data.response=="success")
             {
                 $(obj).remove();

                 //bootbox.alert("Removed successfully");

                 var box = bootbox.alert($("#delete_res").val());
                 setTimeout(function() {
                     // be careful not to call box.hide() here, which will invoke jQuery's hide method
                     box.modal('hide');
                 }, 3000);
             }
             else
             {
                 alert("Check your internet connection!");
             }
         },
         error: function () {
         }
     });

 }


 /*pool setting section end*/

 /*
 * E-permit section start
 * */


 function getEstablishmentEpermitByID() {

     $(".selected_epermit_container").removeClass("hidden");
     var establishmentIDs  = "";
     var establishmentLicense  = "";
     $(".epermit_selected_establishment li").each(function () {
             if($(this).data("license")!= undefined)
             {
                 establishmentIDs +=$(this).data("id")+",";
                 establishmentLicense +=$(this).data("license")+",";
             }

     })

     if(establishmentIDs!=""){

         var permit_start_date = "";
         var permit_end_date = "";
         var permit_type = $("#permit_category").val();


         if($("#inspection_category").val() == "epermit") {
             permit_start_date = $("#permit_start_date").val();
             permit_end_date = $("#permit_expire_date").val();

         }

         if(permit_start_date=="" || permit_end_date=="")
         {
             var box = bootbox.alert("Please set permit start and expiry date");
             setTimeout(function() {
                 // be careful not to call box.hide() here, which will invoke jQuery's hide method
                 box.modal('hide');
             }, 3000);
             return false;

            return false;
         }

             establishmentIDs = establishmentIDs.substring(0, establishmentIDs.length - 1);
         establishmentLicense = establishmentLicense.substring(0, establishmentLicense.length - 1);
        // establishmentLicense = "667788,637152,637152,672285,564368,529527,228799,602750,597352,571206,537119,524681"

         $(".permit-loader").removeClass("hidden");
         $("#permit_error").addClass("hidden");
         $.ajax({
             url: base_url + "admin/epermit/getEstablishmentEpermitsListingByEstID/",
             type: "POST",
             data: {permit_type:permit_type, establishmentIDs:establishmentIDs, estLicenseNo:establishmentLicense, permit_start_date:permit_start_date, permit_end_date:permit_end_date, csrf_dtcm_token:csrf_token} ,
             success: function (data) {
                 if(data.response=="success")
                 {
                     var content = "";
                     $.each(data.data, function (index, value) {


                         var checked = "";

                         var page_type = $('#task_page').val();
                         var ele_type = "checkbox";
                         var mainClass = "checkbox";

                         if(page_type=="edit")
                         {
                             ele_type = "radio";
                             mainClass = "radio"
                         }


                         $('.admin_selected_permits_container li').each(function (i) {
                             if ($(this).data('id') == value.PermitNumber) {
                                 checked = "checked";
                             }
                         });

                         content+='<li data-id="'+value.PermitNumber+'"><div class="'+mainClass+'">'
                             +'<input  type="'+ele_type+'" id="permit'+value.PermitNumber+'" name="permit"  data-licenseno="'+value.BusinessName+'" data-permit-type="'+value.PermitCategory+'"  data-start-date="'+value.StartDate+'" data-expire-date="'+value.EndDate+'" data-reportid="'+value.ReportID+'" value="'+value.PermitNumber+'" data-id="'+value.PermitNumber+'" data-est-id="'+value.BusinessLicense+'_'+value.PermitNumber+'"  data-title="'+value.PermitNumber+'" data-subvenue="'+value.SubVenue+'" class="filtered_permits" '+checked+'>'
                             +'<label for="permit'+value.PermitNumber+'">'+value.PermitNumber+' ('+value.BusinessName+')</label>'
                             +'</div></li>'

                     });


                     $(".selected_establishments_epermits").html(content);

                     $(".filtered_permits").unbind("click");
                     $(".filtered_permits").bind("click", function () {
                         if($(this).is(":checked")){
                             addEstablishmentEpermitItem($(this));
                         }else{
                             removeEstablishmentEPermitItem($(this));
                         }

                     })
                 }else{
                     $(".selected_establishments_epermits").html("<li>No permit found</li>");
                 }

                 setTimeout(function () {
                     $(".permit-loader").addClass("hidden");
                 }, 1000)

             },
             error: function () {
             }
         });

     }else{

         $(".selected_establishments_epermits").html("<li>No permit found</li>");

         //$(".selected_establishments_epermits").html("");
     }

 }

 /*  E-permit section end*/

 /*
 * checklist configuration
 * 2016-08-31
 * */

 function  updateCheckListConfiguration(config_id, type, status, checklist_id) {

     $.ajax({
         url: base_url + "admin/configuration/updateCheckListConfiguration/",
         type: "POST",
         data: {id:config_id, type:type, status:status, csrf_dtcm_token:csrf_token} ,
         success: function (data) {
                if(type =="contact" && parseInt(status) ==1){
                   if(!$("#contact_edit_"+checklist_id).is(":checked")){
                       $("#contact_edit_"+checklist_id).bootstrapToggle('on')
                   }
                }else  if(type =="edit_contact" && parseInt(status) ==0){
                   if($("#contact_flag_"+checklist_id).is(":checked")){
                       $("#contact_flag_"+checklist_id).bootstrapToggle('off')
                   }
                }
         },
         error: function () {
         }
     });
 }
 /////////...............deletePodcast
function delete_obj(id, type, obj, list_id)
{


    bootbox.confirm({
        title: $("#delete_title").val(),
        message: $("#delete_msg").val(),
        buttons: {
            'cancel': {
                label: $("#delete_cancel").val(),
                className: 'btn-default'
            },
            'confirm': {
                label:  $("#delete_yes").val(),
                className: 'btn-danger'
            }
        },
        callback: function(result) {
            if (result) {
                $.ajax({
                    url: base_url+"admin/dashboard/deleteRecord/",
                    type: "POST",
                    data:{"id":id, 'type':type, csrf_dtcm_token:csrf_token} ,
                    dataType: "JSON",
                    success: function(data){

                        if(data.response=="success")
                        {
                            $(obj).remove();

                            //bootbox.alert("Removed successfully");

                            var box = bootbox.alert($("#delete_res").val());
                            setTimeout(function() {
                                // be careful not to call box.hide() here, which will invoke jQuery's hide method
                                box.modal('hide');
                            }, 3000);

                            if(list_id && list_id!="")
                            {
                                // render_inspector_list(list_id)
                            }
                        }
                        else
                        {
                            alert("Check your internet connection!");
                        }
                    },
                    error: function(){}
                });
            }
        }
    });

	
}


function delete_admin_group_obj(id, type, obj, list_id)
{


    bootbox.confirm({
        title: $("#delete_title").val(),
        message: $("#delete_msg").val(),
        buttons: {
            'cancel': {
                label: $("#delete_cancel").val(),
                className: 'btn-default'
            },
            'confirm': {
                label:  $("#delete_yes").val(),
                className: 'btn-danger'
            }
        },
        callback: function(result) {
            if (result) {
                $.ajax({
                    url: base_url+"admin/groups/deleteGroupRecord/",
                    type: "POST",
                    data:{"id":id, 'type':type, csrf_dtcm_token:csrf_token} ,
                    dataType: "JSON",
                    success: function(data){

                        if(data.response=="success")
                        {
                            $(obj).remove();

                            //bootbox.alert("Removed successfully");

                            var box = bootbox.alert($("#delete_res").val());
                            setTimeout(function() {
                                // be careful not to call box.hide() here, which will invoke jQuery's hide method
                                box.modal('hide');
                            }, 3000);

                        }
                        else
                        {
                            alert("Check your internet connection!");
                        }
                    },
                    error: function(){}
                });
            }
        }
    });


}


function  delete_group_obj(id, obj)
{
    bootbox.confirm({
        title: $("#delete_title").val(),
        message: "Are your sure wants to remove group, it will be removed from all admin and hos as well",
        buttons: {
            'cancel': {
                label: $("#delete_cancel").val(),
                className: 'btn-default'
            },
            'confirm': {
                label:  $("#delete_yes").val(),
                className: 'btn-danger'
            }
        },
        callback: function(result) {
            if (result) {
                $.ajax({
                    url: base_url+"admin/groups/delete_group/",
                    type: "POST",
                    data:{"id":id, csrf_dtcm_token:csrf_token} ,
                    dataType: "JSON",
                    success: function(data){

                        if(data.response=="success")
                        {
                            $(obj).remove();

                            //bootbox.alert("Removed successfully");

                            var box = bootbox.alert($("#delete_res").val());
                            setTimeout(function() {
                                // be careful not to call box.hide() here, which will invoke jQuery's hide method
                                box.modal('hide');
                            }, 3000);
                        }else {
                            var box = bootbox.alert(data.msg);
                            setTimeout(function() {
                                // be careful not to call box.hide() here, which will invoke jQuery's hide method
                                box.modal('hide');
                            }, 9000);
                        }

                    },
                    error: function(){}
                });
            }
        }
    });


}

function deleteConfirm()
{
    var response_flag = false;
    bootbox.confirm({
        title: 'Confirm delete',
        message: 'Are you sure you want to delete?',
        buttons: {
            'cancel': {
                label: 'Cancel',
                className: 'btn-default'
            },
            'confirm': {
                label: 'Delete',
                className: 'btn-danger'
            }
        },
        callback: function(result) {
            if (result) {
                return true;
            }
        }
    });



    /*var response_flag = false;

    bootbox.confirm("Are you sure want to delete?",  function(result) {

        if(result){
            response_flag = true;
        }


    });*/


    /*var r = confirm("Are you sure want to delete?");
	if(r)
	return true;
	else
	return false;*/
}


function avoid_hash() {
    $("a[href='#']").click(function (e) {
        e.preventDefault();
    });
}


 function secondsToHms(d) {
     if(d!=null){
         d = Number(d);
          var h = Math.floor(d / 3600);
         var m = Math.floor(d % 3600 / 60);
         var s = Math.floor(d % 3600 % 60);


         //h = (h < 2)? h+" ": h+" ";
         //m = (m < 2)? m+" minute": m+" minutes";
        // s = (s < 2)? s+" second": s+" seconds";


         return h+':'+m+":"+s;
     }else{
         return 0;
     }

    }
    //((h > 0 ? h + " hours " + (m < 10 ? "0" : "") : "") + m + " minutes"); }


/*
* E-Permit Module
* */

//search epermit by number


 function searchPermitByPermitID() {


     var permitNo = $(".permitNoField").val();
     var selectCatTxt = $.trim($("#category_id option:selected" ).text());

     if(permitNo!="")
     {
         $(".single-permit-loader").removeClass("hidden");

         var categoryID = $("#category_id").val();
         var inspectionCategory = $("#inspection_category").val();

         $.ajax({
             url: base_url + "admin/epermit/searchPermitByPermitID",
             type: "POST",
             data: {permitNo:permitNo, selectCatTxt: selectCatTxt,  csrf_dtcm_token:csrf_token} ,
             success: function (data) {
                 if(data.response=="success")
                 {


                     var permitCount = 0;
                     var hhPermitCount = 0;

                     $.each( data.data , function (index, permit) {

                         //var permit = data.data;
                         var permitNo = permit.PermitNumber;
                         var UniqueID = permit.UniqueID;
                         var licenseNo = permit.BusinessLicense;
                         var businessName = permit.BusinessName;
                         var start_date = permit.StartDate;
                         var expiry_date = permit.EndDate;
                         var report_id = permit.ReportID;
                         var SubVenue = permit.SubVenue;
                         var type = permit.PermitCategory;
                         var Classification = permit.Classification;
                          var unitType = permit.UnitType;
                        
						 var est_id = permit.BusinessLicense+'_'+UniqueID ; //permit.companyID;

                         var permitDetails = permitNo+"|"+licenseNo+"|"+start_date+"|"+expiry_date+"|"+report_id+"|"+type+"|"+SubVenue+"|"+Classification+"|"+unitType;

                         if($("#ep"+UniqueID).length == 0)
                         {
                             if(categoryID=="holidayhome" )
                             {
                                 permitCount++;
                                 if(Classification!="" && (Classification.toLowerCase()=="standard" || Classification.toLowerCase()=="deluxe")){

                                     var content = '<tr id="ep'+UniqueID+'"><td><a href="#" class="remove_selected_permit" data-permit-no="'+permitNo+'"><i class="fa fa-times"></i></a> ' +
                                         '<input type="hidden" name="epermit_id[]" value="'+permitDetails+'">' +
                                         '<td>'+businessName+'</td>' +
                                         '<td><a href="'+base_url+'admin/epermit/viewPermit/'+permitNo+'/'+report_id+'" target="_blank"> '+permitNo+'</a></td>' +
                                         '<td>'+start_date+'</td>' +
                                         '<td class="subvenue_td hidden">'+SubVenue+'</td>' +
                                         '<td class="classification_td hidden">'+Classification+'</td></tr>';

                                     $(".permit_tbl").find("tbody").append(content);
                                     hhPermitCount++;
                                 }


                             }else {

                                 var content = '<tr id="ep'+UniqueID+'"><td><a href="#" class="remove_selected_permit" data-permit-no="'+permitNo+'"><i class="fa fa-times"></i></a> ' +
                                     '<input type="hidden" name="epermit_id[]" value="'+permitDetails+'">' +
                                     '<td>'+businessName+'</td>' +
                                     '<td><a href="'+base_url+'admin/epermit/viewPermit/'+permitNo+'/'+report_id+'" target="_blank"> '+permitNo+'</a></td>' +
                                     '<td>'+start_date+'</td>' +
                                     '<td class="subvenue_td hidden">'+SubVenue+'</td>' +
                                     '<td class="classification_td hidden">'+Classification+'</td></tr>';

                                 $(".permit_tbl").find("tbody").append(content);

                             }



                         }

                     });


                     if(categoryID=="holidayhome"  && permitCount > hhPermitCount) {

                         var box = bootbox.alert("Please enter Holiday Home permit number");
                         setTimeout(function() {
                             // be careful not to call box.hide() here, which will invoke jQuery's hide method
                             box.modal('hide');
                         }, 3000);

                     }


                     $(".permit_tbl").removeClass("hidden");

                     $(".remove_selected_permit").unbind("click");
                     $(".remove_selected_permit").bind("click", function () {

                         var permitNo = $(this).data("permit-no");
                         $(this).parent().parent().remove();
                         $("#permitCheckBox"+permitNo).attr("checked", false);

                         if($(".permit_tbl  > tbody > tr").length  == 0)
                         {
                             $(".permit_tbl").addClass("hidden");
                         }
                     });
                     avoid_hash();
                     $(".permitNoField").val("");

                     if(categoryID=="holidayhome" )
                     {
                         $(".subvenue_td").addClass("hidden");
                         $(".classification_td").removeClass("hidden");
                     }else {
                         $(".classification_td").addClass("hidden");
                         $(".subvenue_td").removeClass("hidden");
                     }

                 }
                 else{
                     $(".show_permi_no_msg").html("No permit found.");
                     $(".show_permi_no_msg").removeClass("hidden");

                 }

                 setTimeout(function () {
                     $(".single-permit-loader").addClass("hidden");
                 }, 1000)

             },
             error: function () {
             }
         });
     }



 }

function  getPermitsFromEPermit() {
    $.ajax({
        url: base_url + "admin/epermit/getPermitsFromEPermit/",
        type: "POST",
        data: {csrf_dtcm_token:csrf_token} ,
        async: true,
        success: function (data) {
        },
        error: function () {
        }
    });
}
 /*
 * Chat module
 * */


 function getInspectorChatHistory(inspectorID, next, type) {

     start = (next == undefined)?0:next

     if(type=="new"){
         waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});
     }
     else{
        $(".load_more_chat").html('Loading...<span class="glyphicon glyphicon-refresh glyphicon-refresh-animate  spin"></span>');
     }


     if(parseInt(start) ==0 ){
         $(".chat").html("")
     }
     $("#chat_message_txt").val("");
     $.ajax({
         url: base_url + "admin/chat/getInspectorChatHistoryByID/",
         type: "POST",
         data: {id:inspectorID, start:start, csrf_dtcm_token:csrf_token} ,
         success: function (data) {
             $(".chat_tital_heading").html(data.inspector.first_name+" chat history")


             if(data.response=="success")
             {
                 var content = '';
                 var next =  parseInt(data.next);
                 var total_records = parseInt(data.total_record);
                 var loadMore = '<li class="text-center"><a href="#" class="btn btn-info load_more_chat hidden"> Load More</a> </li>';



                 $.each(data.data, function (index, value) {

                     var mainClass = "right clearfix";
                     var titleClass = "pull-right primary-font";
                     var timeClass  = "text-muted";
                     var title = "Me";

                   /*  if(value.senderType=="hos")
                     {
                         title = value.senderName+" (HOS)";
                     }
*/

                     if(value.senderType=="inspector")
                     {
                          mainClass = "left clearfix";
                          titleClass = "primary-font";
                         timeClass = "pull-right text-muted";
                         title = value.senderName;
                     }

                    content+=' <li class="'+mainClass+'">'
                         +'<div class="chat-body clearfix">'
                         +'<div class="header">'
                         +'<small class="'+timeClass+'"><span class="glyphicon glyphicon-time"></span><time class="timeago" datetime="'+value.messageDateTime+'">'+value.messageDateTime+'</time></small>'
                     +'<strong class="'+titleClass+'">'+title+'</strong>'
                         +'</div>'
                         +'<p>'+value.message+'</p>'
                         +'</div>'
                         +'</li>';
                 });

                 $("#ins"+inspectorID).addClass("hidden");


                 if($(".chat li").length  == 0 )
                 {
                     content = loadMore+content;
                     $(".chat").html(content);

                     if(type=="new")
                     {
                         $('.chat').scrollTop($('.chat').height());
                     }else {
                         $(".chat").animate({ scrollTop: $('.chat').prop("scrollHeight")}, 1000);
                     }


                 }
                 else
                 {
                     $('.chat li:eq(0)').after(content);

                 }
                 $("time.timeago").timeago();



                 $(".load_more_chat").unbind("click");

                 if(total_records > next){

                     $(".load_more_chat").removeClass("hidden");
                     $(".load_more_chat").bind("click",function () {
                         getInspectorChatHistory(inspectorID, next, "pagination")
                     })

                 }else {
                     $(".load_more_chat").parent().remove();
                 }


                 if($(".chat").height() >= 550)
                 {
                     $('.chat').slimScroll({
                         height: 'auto'
                     });
                 }


                 setTimeout(function () {
                     waitingDialog.hide();
                     $(".load_more_chat").html("Load More");
                 }, 1000);


                 
             }else{

                 $(".chat").html("");
                 $('.chat').slimScroll({
                     height: 'auto'
                 });


                 setTimeout(function () {
                     waitingDialog.hide();
                 }, 1000)

             }

         },
         error: function () {
         }
     });
 }


 function  sendMessageToInspector(inspectorID, chatMsg) {

     $.ajax({
         url: base_url + "admin/chat/sendMessageToInspector/",
         type: "POST",
         data: {id:inspectorID, message:chatMsg,  csrf_dtcm_token:csrf_token} ,
         success: function (data) {


             if(data.response=="success")
             {
                 /*var mainClass = "right clearfix";
                 var titleClass = "pull-right primary-font";
                 var timeClass  = "text-muted";
                 var title = "Me"
                // var momentAgo = moment(data.time, "YYYY-MM-DD h:i:s").fromNow();

                 var  content =' <li class="'+mainClass+'">'
                     +'<div class="chat-body clearfix">'
                     +'<div class="header">'
                     +'<small class="'+timeClass+'"><span class="glyphicon glyphicon-time"></span><time class="timeago" datetime="'+data.time+'">'+data.time+'</time></small>'
                     +'<strong class="'+titleClass+'">'+title+'</strong>'
                     +'</div>'
                     +'<p>'+chatMsg+'</p>'
                     +'</div>'
                     +'</li>';

                 $("#chat_message_txt").val("");
                 $(".chat").append(content);
                 $("time.timeago").timeago();
                // $('.chat').scrollTop($($('.chat')).height())
                 $('.chat').animate({scrollTop: $('.chat').prop("scrollHeight")}, 1000);*/

                 getInspectorChatHistory(inspectorID, 0, "new")




             }

         },
         error: function () {
         }
     });
 }

 function getUnreadMessagesForAdmin() {

     $.ajax({
         url: base_url + "admin/chat/getUnreadMessages/",
         type: "POST",
         data: { csrf_dtcm_token:csrf_token} ,
         success: function (data) {

             if(data.response=="success") {
                $(".unread_count").addClass("hidden");

                $.each(data.data , function (index, value) {

                    var total_unread = parseInt(value.total_unread);
                    var id = value.senderID;
                    if(total_unread > 0)
                    {
                        $("#ins"+id).html(total_unread);
                        $("#ins"+id).removeClass("hidden");

                    }
                });
             }

             setTimeout(function () {
                 getUnreadMessagesForAdmin();
             }, 5000)

         },
         error: function () {
         }
     });

 }

 function  getDriverProfileByID(id) {

     $.ajax({
         url: base_url + "admin/task/getDriverProfileByID/",
         type: "POST",
         data: {id:id,  csrf_dtcm_token:csrf_token} ,
         success: function (data) {
             if(data.response=="success") {

                 var data = data.data;

                 var tourismCode = (data.tourismCode!=null)?data.tourismCode:"";

                 var countryCode = (data.countryCode!=null)?data.countryCode:"";
                 var countryName = "";
                 var countryName_Arabic="";

                 if(data.countryCode!="" && data.countryCode!=null)
                 {
                     countryName=data.CountryName;
                     countryName_Arabic=data.CountryName_Arabic;
                 }

                 var content = '<table class="table table-striped table-bordered table-hover ">' +
                     '<tr><th>Name (Arabic)</th><td>'+data.fullName_Arabic+'</td></tr>' +
                     '<tr><th>Name (English)</th><td>'+data.fullName+'</td></tr>' +
                     '<tr><th>Emirate ID</th><td>'+data.emiratesID+'</td></tr>' +
                     '<tr><th>Driving License No:</th><td>'+data.drivingLicenseNo+'</td></tr>' +
                     '<tr><th>Passport No:</th><td>'+data.passportNumber+'</td></tr>' +
                     '<tr><th>Tourism Code</th><td>'+tourismCode+'</td></tr>' +
                     '<tr><th>Country Name</th><td>'+countryName+'</td></tr>' +
                     '<tr><th>CountryName (Arabic)</th><td>'+countryName_Arabic+'</td></tr>' +
                     '<tr><th>Country Code</th><td>'+countryCode+'</td></tr>' +
                     '<tr><th>Contact No:</th><td>'+data.contactNumber+'</td></tr>' +
                     '<tr><th>Email</th><td>'+data.email+'</td></tr>' +
                     '</table>';

                 $(".driver_profile_container").html(content);
                 $("#driverProfileModal").modal("show");
             }
         },
         error: function () {
         }
     });

 }

 /*
 * 2017-05-22
 * subvenue search
 * */

 function searchSubvenueByName() {


     var subvenueName = $(".subvenueField").val();

     if(subvenueName!="")
     {
         $(".single-subvenue-loader").removeClass("hidden");

         $.ajax({
             url: base_url + "admin/subvenues/searchSubVenueByName",
             type: "POST",
             data: {subvenueName:subvenueName, csrf_dtcm_token:csrf_token} ,
             success: function (data) {
                 if(data.response=="success")
                 {

                     $.each( data.data , function (index, subvenue) {

                         if($("#subvenue"+subvenue.id).length==0){

                             var uniqueID = subvenue.id+"-"+subvenue.establishmentID+'-'+subvenue.license_info;
                             var content = '<tr id="subvenue'+subvenue.id+'"><td><a href="#" class="remove_selected_subvenue" data-id="'+subvenue.id+'"><i class="fa fa-times"></i></a> ' +
                                 '<input type="hidden" name="subvenue_id[]" value="'+uniqueID+'">' +
                                 '<td>'+subvenue.company_name+'</td>' +
                                 '<td>'+subvenue.subVenue+'</td></tr>';

                             $(".subvenue_tables").find("tbody").append(content);
                         }


                     });

                     $(".subvenue_tables").removeClass("hidden");

                     $(".remove_selected_subvenue").unbind("click");
                     $(".remove_selected_subvenue").bind("click", function () {

                         var subVenueID = $(this).data("id");
                         $(this).parent().parent().remove();
                         $("#subvenueCheckBox"+subVenueID).attr("checked", false);

                         if($(".subvenue_tables  > tbody > tr").length  == 0)
                         {
                             $(".subvenue_tables").addClass("hidden");
                         }
                     });





                 }

                 setTimeout(function () {
                     $(".single-subvenue-loader").addClass("hidden");
                 }, 1000)

             },
             error: function () {
             }
         });
     }


 }



 function   getAdvSearchedCompaniesForSubvenue()
 {


     $('.search-subvenue-loader').removeClass("hidden");
     var xhr;

     //var formdata = $('#adv_est_search').serialize();
     var est_license_no = $('#adv_subvenue_search [name="est_license_no"]').val();
     var est_title = $('#adv_subvenue_search [name="est_title"]').val();
     var est_address = $('#adv_subvenue_search [name="est_address"]').val();
     var activity_code = $('#adv_subvenue_search [name="activity_code"]').val();

     if(xhr && xhr.readyState != 4){
         xhr.abort();
     }
     xhr = $.ajax({
         type: 'POST',
         data:{activity_code:activity_code, est_license_no:est_license_no, est_title:est_title, est_address:est_address , csrf_dtcm_token:csrf_token},
         url: base_url + "admin/company/getrequestedCompanies/",
         success: function(data) {
             if(data.response=="success")
             {
                 var content = '';
                 var page_type = $('#task_page').val();
                 var ele_type = "checkbox";
                 var companyTh = "";
                 var mainclass = "checkbox";

                 if(page_type=="edit"){
                     mainclass = "radio";
                     ele_type = "radio";
                 }


                 $.each(data.data, function(index, value){

                     var companyTd = "";
                     var checked="";




                     var ccategory = "Others";
                     if(value.type_name!=null)
                     {
                         ccategory = value.type_name;
                     }


                     var cname = value.company_name;
                     if(data.site_lang=="arabic")
                     {
                         cname = value.company_name_arabic;
                     }

                     content+='<tr><td><div class="'+mainclass+'">'
                         +'<input  type="'+ele_type+'" id="subvenuecheck'+value.id+'" name="estsubvenue" value="'+value.id+'" class="filtered_establishment_subvenue '+mainclass+'">'
                         +'<label for="subvenuecheck'+value.id+'">'+cname+'</label>'
                         +'</div></td>' +
                         '<td >'+value.license_info+'</td>' +
                         '<td >'+ccategory+'</td><td >'+value.address+'</td></tr>'
                 })

                 var headings =  '<tr>'
                     +'  <th>Establishment Name</th>'
                     +' <th>License No</th>'
                     +'  <th>Category</th><th>Establishment Address</th>'
                     +'  </tr>';

                 if(data.site_lang=="arabic")
                 {
                     var headings =  '<tr>'
                         +'  <th>اسم المؤسسة</th>'
                         +' <th>ترخيص رقم</th>'
                         +'  <th>الفئة</th><th>عنوان الشركة</th>'
                         +'  </tr>';
                 }


                 var datatbl ='<table class="table table-striped table-bordered table-hover record_tbl_searched">'
                     +'<thead>'+headings+'  </thead>'
                     +' <tbody>'+content+'</tbody></table>';

                 $('.searched_subvenue_container').html(datatbl);

                 $(".filtered_establishment_subvenue").bind("click", function(){
                    if($(this).is(":checked")){
                        getSubvenueByEstalishmentID();
                    }
                 })
                 //$('.record_tbl_searched').DataTable();


             }
             else
             {
                 var err_msg = "No establishment found";
                 if(data.site_lang == "arabic")
                 {
                     err_msg = "لم يتم العثور على أي مؤسسة";
                 }
                 $('.searched_subvenue_container').find('tbody').html('<tr><td colspan=4><span style="color:red">'+err_msg+'</span></td></tr>')

             }

             setTimeout(function () {
                 $('.search-subvenue-loader').addClass("hidden");
             }, 1000);
         },
         error:function(e){
             // Error
         }
     });



 }

 function  getSubvenueByEstalishmentID() {


     sestablishmentIDs = "";
     $('.filtered_establishment_subvenue').each(function(){
         if($(this).is(":checked"))
         {
             sestablishmentIDs+=$(this).val()+",";
         }
     })

     if(sestablishmentIDs!="")
     {
         sestablishmentIDs = sestablishmentIDs.substring(0, sestablishmentIDs.length - 1);
     }

    if(sestablishmentIDs!=""){

               waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

        $.ajax({
            type: 'POST',
            data:{sestablishmentIDs:sestablishmentIDs, csrf_dtcm_token:csrf_token},
            url: base_url + "admin/subvenues/getSubvenueByEstablishmentID/",
            success: function(data) {
                if(data.response=="success")
                {
                    var content = '';
                    var page_type = $('#task_page').val();
                    var ele_type = "checkbox";
                    var companyTh = "";
                    var mainclass = "checkbox";

                    if(page_type=="edit"){
                        mainclass = "radio";
                        ele_type = "radio";
                    }

                    $.each(data.data, function(index, value){

                        var checked = "";
                        if($("#subvenue"+value.id).length > 0)
                            checked = " checked";

                            content+='<tr id="subvenueCheckBox'+value.id+'"><td><div class="checkbox"><input type="'+ele_type+'" name="subvebnue_checkbox" id="subvebnue_checkbox'+value.id+'" value="'+value.id+'"  data-id="'+value.id+'" data-establishment-id="'+value.establishmentID+'" data-company-name="'+value.company_name+'" data-license-no="'+value.license_info+'" data-sub-venue="'+value.subVenue+'" '+checked+' class="select_est_subvenue"> <label  for="subvebnue_checkbox'+value.id+'"> '+value.company_name+'</label></td>' +
                            '<td>'+value.subVenue+'</td></tr>';



                    })

                    $('.searched_subvenue_tbl').find('tbody').html(content);


                    $(".select_est_subvenue").bind("click", function(){

                        if($(this).is(":checked")){
                            addSubVenueToList($(this));
                        }else{
                            removeSubVenueToList($(this))
                        }
                     });


                }
                else
                {
                    if($(".searched_subvenue_tbl  > tbody > tr").length == 0 ){
                        $('.searched_subvenue_tbl').find('tbody').html('<tr><td colspan=4><span style="color:red">No record found</span></td></tr>')
                     //   $(".searched_subvenue_tbl").removeClass("hidden");
                    }

                }
                $(".searched_subvenue_tbl").removeClass("hidden");
                $(".searched_subvenue_panel").removeClass("hidden");


                setTimeout(function () {
                    waitingDialog.hide();
                }, 1000);

                $("#subvenueModal").css("overflow","auto");

            },
            error:function(e){
                // Error
            }
        });

    }
 }
 
 function changeAdminPassword() {

     var newPassword = $("#password").val();
     var id = $("#admin_id").val();

     $.ajax({
         type: 'POST',
         data:{ csrf_dtcm_token:csrf_token,  "newPassword":newPassword, "id":id},
         url: base_url + "admin/group_admin/changeAdminPassword",
         success: function(data) {
             $(".change_pass_msg").removeClass("hidden");
             if(data.response=="success") {
                 $(".change_pass_msg").addClass("alert-success");
                 $(".change_pass_msg").html("Password changed successfully");
             }else {
                 $(".change_pass_msg").addClass("alert-danger");
                 $(".change_pass_msg").html(data.msg);
             }

             setTimeout(function () {
                 $(".change_pass_msg").removeClass("alert-danger");
                 $(".change_pass_msg").removeClass("alert-success");
                 $(".change_pass_msg").addClass("hidden");


               $("#old_password").val("");
               $("#password").val("");
               $("#confirm_password").val("");
             }, 2000)
         },
         error:function(e){

         }
     });
 }

 function addSubVenueToList(obj){
     var subVenueID = $(obj).val();
     var establishmentID = $(obj).data("establishment-id");
     var company_name = $(obj).data("company-name");
     var subVenue = $(obj).data("sub-venue");
     var licenseno = $(obj).data("license-no");

     var uniqueID = subVenueID+"-"+establishmentID+'-'+licenseno;

     var content = '<tr id="subvenue'+subVenueID+'"><td><a href="#" class="remove_selected_subvenue" data-id="'+subVenueID+'"><i class="fa fa-times"></i></a> ' +
         '<input type="hidden" name="subvenue_id[]" value="'+uniqueID+'">' +
         '<td>'+company_name+'</td>' +
         '<td>'+subVenue+'</td></tr>';

     $(".subvenue_tables").find("tbody").append(content);
     $(".subvenue_tables").removeClass("hidden");

     $(".remove_selected_subvenue").unbind("click");
     $(".remove_selected_subvenue").bind("click", function () {

         var subVenueID = $(this).data("id");
         $(this).parent().parent().remove();
         $("#subvenueCheckBox"+subVenueID).attr("checked", false);

         if($(".subvenue_tables  > tbody > tr").length  == 0)
         {
             $(".subvenue_tables").addClass("hidden");
         }
     });

     /*if($(".subvenue_tables  > tbody > tr").length  == 0)
     {
         $(".subvenue_tables").addClass("hidden");
     }*/
 }

 /*
 * Update Task Radius
 * IMS-256
 * */

 function updateTaskRadius() {
     var id = $("#task_radius_id").val();
     var radius = $("#task_radius").val();

     $.ajax({
         type: 'POST',
         data:{ csrf_dtcm_token:csrf_token,  "id":id, "radius":radius},
         url: base_url + "admin/configuration/updateTaskRadius",
         success: function(data) {
             $(".response-msg").removeClass("hidden");
             if(data.response=="success") {
                 $(".response-msg").addClass("alert-success");
                 $(".response-msg").html("Task radius updated successfully");
             }else {
                 $(".response-msg").addClass("alert-danger");
                 $(".response-msg").html("There was a problem updating radius");
             }

             setTimeout(function () {
                 $(".response-msg").removeClass("alert-danger");
                 $(".response-msg").removeClass("alert-success");
                 $(".response-msg").addClass("hidden");
             }, 2000)
         },
         error:function(e){

         }
     });
 }

 function updateExpiryDaysSetting() {
     var id = $("#no_of_days_id").val();
     var noOfDays = $("#no_of_days").val();

     $.ajax({
         type: 'POST',
         data:{ csrf_dtcm_token:csrf_token,  "id":id, "days":noOfDays},
         url: base_url + "admin/configuration/updateExpiryReminderDays",
         success: function(data) {
             $(".expiry-response-msg").removeClass("hidden");
             if(data.response=="success") {
                 $(".expiry-response-msg").addClass("alert-success");
                 $(".expiry-response-msg").html("Number of days for license expiry reminder updated successfully");
             }else {
                 $(".expiry-response-msg").addClass("alert-danger");
                 $(".expiry-response-msg").html("There was a problem updating number of days");
             }

             setTimeout(function () {
                 $(".expiry-response-msg").removeClass("alert-danger");
                 $(".expiry-response-msg").removeClass("alert-success");
                 $(".expiry-response-msg").addClass("hidden");
             }, 2000)
         },
         error:function(e){

         }
     });
 }

 function updateExpiryReceiverEmailSetting() {
     var id = $("#email_setting_id").val();
     var email = $("#receiver_email").val();

     $.ajax({
         type: 'POST',
         data:{ csrf_dtcm_token:csrf_token,  "id":id, "email":email},
         url: base_url + "admin/configuration/updateExpiryReceiverEmail",
         success: function(data) {
             $(".email-response-msg").removeClass("hidden");
             if(data.response=="success") {
                 $(".email-response-msg'").addClass("alert-success");
                 $(".email-response-msg'").html("Email updated successfully");
             }else {
                 $(".email-response-msg'").addClass("alert-danger");
                 $(".email-response-msg'").html("There was a problem updating number of days");
             }

             setTimeout(function () {
                 $(".email-response-msg'").removeClass("alert-danger");
                 $(".email-response-msg'").removeClass("alert-success");
                 $(".email-response-msg'").addClass("hidden");
             }, 2000)
         },
         error:function(e){

         }
     });
 }
 
 function updateExternalPoolSetting() {
     var id = $("#pool_setting_id").val();
     var time   = $("#notification_time").val();
	
	if(id!= "" && time!= "")
	{
		$.ajax({
         type: 'POST',
         data:{ csrf_dtcm_token:csrf_token,  "id":id, "time":time},
         url: base_url + "admin/configuration/updateExternalPoolTime",
         success: function(data) {
             $(".pool-response-msg").removeClass("hidden");
             if(data.response=="success") {
                 $(".pool-response-msg").addClass("alert-success");
                 $(".pool-response-msg").html("Pool notification time updated successfully");
             }else {
                 $(".pool-response-msg").addClass("alert-danger");
                 $(".pool-response-msg").html("There was a problem updating number of days");
             }

             setTimeout(function () {
                 $(".pool-response-msg").removeClass("alert-danger");
                 $(".pool-response-msg").removeClass("alert-success");
                 $(".pool-response-msg").addClass("hidden");
             }, 2000);
         },
         error:function(e){

         }
     });
		
	}
     
 }


 function updateExternalPoolNotificationSetting() {
     var id = $("#external_pool_notification_id").val();
     var time   = $("#external_pool_notification").val();
	
	if(id!= "" && time!= "")
	{
		$.ajax({
         type: 'POST',
         data:{ csrf_dtcm_token:csrf_token,  "id":id, "time":time},
         url: base_url + "admin/configuration/updateExternalNotificationPoolTime",
         success: function(data) {
             $(".pool-notification-response-msg").removeClass("hidden");
             if(data.response=="success") {
                 $(".pool-notification-response-msg").addClass("alert-success");
                 $(".pool-notification-response-msg").html("Pool notification time updated successfully");
             }else {
                 $(".pool-notification-response-msg").addClass("alert-danger");
                 $(".pool-notification-response-msg").html("There was a problem updating number of days");
             }

             setTimeout(function () {
                 $(".pool-notification-response-msg").removeClass("alert-danger");
                 $(".pool-notification-response-msg").removeClass("alert-success");
                 $(".pool-notification-response-msg").addClass("hidden");
             }, 2000);
         },
         error:function(e){

         }
     });
		
	}
     
 }
 

 function  getZoneAssignmentSummary(ZoneAssignmentID) {

     $.ajax({
         type: 'POST',
         data:{ csrf_dtcm_token:csrf_token,  "ZoneAssignmentID":ZoneAssignmentID},
         url: base_url + "admin/zones/getZoneAssignmentSummaryByID",
         success: function(data) {
            $(".zone-details-container").html(data);
            $("#zoneModal").modal("show");
         },
         error:function(e){

         }
     });


 }
 function removeSubVenueToList(obj) {
     var subVenueID = $(obj).data("id");

     console.log(subVenueID);
     $("#subvenue"+subVenueID).remove();

     if($(".subvenue_tables  > tbody > tr").length  == 0)
     {
         $(".subvenue_tables").addClass("hidden");
     }
 }

 //change company status as closed/open --- IMS-227

 function changeCompanyStatus(companyID, status)
 {
     $.ajax({
         type: 'POST',
         data:{ csrf_dtcm_token:csrf_token,  "companyID":companyID, "status":status},
         url: base_url + "admin/company/changeCompanyStatus",
         success: function(data) {


             if(status=="open"){
                  var box = bootbox.alert("Establishment re-open successfully.");
                  $(".mark_closed").removeClass("hidden");
                  $(".mark_open").addClass("hidden");

                  $(".company-status-box").html("Open")
             }else {
                 var box = bootbox.alert("Establishment closed successfully.");
                 $(".mark_closed").addClass("hidden");
                 $(".mark_open").removeClass("hidden");
                 $(".company-status-box").html("Closed")
             }

             setTimeout(function() {
                 // be careful not to call box.hide() here, which will invoke jQuery's hide method
                 box.modal('hide');
             }, 3000);

         },
         error:function(e){

         }
     });
 }

 function verifyEmail(){

     waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});



     var formdata = $('#submit_form').serialize();
     formdata+="&csrf_dtcm_token="+csrf_token;
     $.ajax({
         url: base_url + "admin/health_controller/check_email/",
         type: "POST",
         data: formdata,
         dataType: "JSON",
         success: function (data) {
             $("#submit_form")[0].reset();
             waitingDialog.hide();
             var box = bootbox.alert(data.msg);
             setTimeout(function() {
                 box.modal('hide');
             }, 3000);



         },
         error: function () {
         }
     });

 }

 function   checkVMSConnectivity(){

     waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

     $.ajax({
         url: base_url + "admin/health_controller/checkVMSConnectivity/",
         type: "POST",
         data: {"csrf_dtcm_token":csrf_token},
         success: function (data) {
             waitingDialog.hide();

             alert(data);

         },
         error: function () {
         }
     });

 }

 function   checkEpermitConnectivity(){

     waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

     $.ajax({
         url: base_url + "admin/health_controller/checkEpermitConnectivity/",
         type: "POST",
         data: {"csrf_dtcm_token":csrf_token},
         dataType: "JSON",
         success: function (data) {
             waitingDialog.hide();
             var box = "";
             if(data.is_connected=="yes"){
                  box = bootbox.alert("Connected successfully");
             }else if(data.is_connected=="no") {
                 if(data.response!=""){
                     box = bootbox.alert(data.response);
                 }else {
                     box = bootbox.alert("No response from E-Permit");
                 }

             }



         },
         error: function () {
         }
     });

 }


 function   updateZoneStatus(id, status){


     $.ajax({
         url: base_url + "admin/zones/updateZoneStatus/",
         type: "POST",
         data: { "id":id, "status":status,  "csrf_dtcm_token":csrf_token},
         dataType: "JSON",
         success: function (data) {

             if(data.response=="no_access"){
                 var box = bootbox.alert("You don't have access, please contact with IT department.");
                 setTimeout(function() {
                     box.modal('hide');
                 }, 3000);
             }else if (data.response=="error"){
                 var box = bootbox.alert("Status not updated, please contact IT department.");
                 setTimeout(function() {
                     box.modal('hide');
                 }, 3000);
             }
         },
         error: function () {
         }
     });

 }


 /// request to attend section


 function getRequestToAttendSummary(id, status)
 {
     $("#escalate-req-id").val(id);
     $("#escalate-req-id-status").val(status);
     $(".escalate-btn").addClass("hidden");
     $(".notes-btn").addClass("hidden");
     $.ajax({
         url: base_url + "admin/request_to_attend/getRequestToAttendSummary/",
         type: "POST",
         data: { "id":id,  "csrf_dtcm_token":csrf_token},
         dataType: "JSON",
         success: function (data) {

             if(data.response=="success")
             {
                var details = data.data;

                var  dept_name = (data.site_lang=="english")?details.department_name:details.department_name_arabic;
                var  company_name = (data.site_lang=="english")?details.company_name:details.company_name_arabic;

                var status = "";
                var escalatedFlag = false;
                var notesFlag = true;


                if(parseInt(details.escalated)==0 && parseInt(details.actioned)==0)
                {
                    status="Pending";
                    escalatedFlag= true;
                    notesFlag= false;

                }else if(parseInt(details.escalated)==0 && parseInt(details.actioned)==1)
                {
                    status="Actioned";
                }
                else if(parseInt(details.escalated)==1 && parseInt(details.actioned)==0)
                {
                    status="Escalated";
                }
                else if(parseInt(details.escalated)==1 && parseInt(details.actioned)==1)
                {
                    status="Actioned";
                }
                $("#created_by_bx").html(details.created_by+"-"+details.Creater);
                $("#created_date_bx").html(details.entry_datetime);
                $("#attend_bx").html(details.date_to_attend);
                $("#establishment_bx").html(company_name);
                $("#depart_bx").html(dept_name);

                $("#email_bx").html(details.additional_emails);
                $("#notes_bx").html(details.notes);
                $("#status_bx").html(status);

                if(escalatedFlag)
                {
                    $(".escalate-btn").removeClass("hidden");
                }
                if(notesFlag)
                {
                    $(".notes-btn").removeClass("hidden");
                }


                $("#requestToAttendModel").modal("show");
             }else {
                 alert("There is something wrong! Please contact IT Admin");
             }


         },
         error: function () {
         }
     });
 }

 function escalateRequestToAttend()
 {
     $(".escalate-error").addClass("hidden");
     var id =$("#escalate-req-id").val();
     var escalate_notes = $("#escalate_notes").val();

     if($.trim(escalate_notes)=="")
     {
         $(".escalate-error").removeClass("hidden");
         return false;
     }else {
         $.ajax({
             url: base_url + "admin/request_to_attend/escalateRequestToAttend/",
             type: "POST",
             data: { "id":id,  notes:escalate_notes, "csrf_dtcm_token":csrf_token},
             dataType: "JSON",
             success: function (data) {

                 if(data.response=="success")
                 {
                     $("#request-status"+id).html($("#request-status-esculated").val())
                     $("#request_to_attend"+id).addClass("danger");
                     $("#escalate_notes").val("");
                     $("#escalateRequestModel").modal("hide");

                     $("#request-status"+id).data('escalated-value',1);

                     var box = bootbox.alert("Request to attend escalated successfully");
                     setTimeout(function() {
                         box.modal('hide');
                     }, 3000);

                 }else {
                     alert("There is something wrong! Please contact IT Admin");
                 }


             },
             error: function () {
             }
         });
     }


 }

 function addNotesToRequestToAttend()
 {
     $(".escalate-notes-error").addClass("hidden");
     var id =$("#escalate-req-id").val();
     var escalate_notes = $("#escalate_request_notes").val();

     if($.trim(escalate_notes)=="")
     {
         $(".escalate-notes-error").removeClass("hidden");
         return false;
     }else {
         $.ajax({
             url: base_url + "admin/request_to_attend/escalateRequestToAttend/",
             type: "POST",
             data: { "id":id,  notes:escalate_notes, "csrf_dtcm_token":csrf_token},
             dataType: "JSON",
             success: function (data) {

                 if(data.response=="success")
                 {
                     $("#escalate_request_notes").val("");

                     var content = "";
                     $.each(data.data, function (index, value) {
                         content+='<p>'+value.admin_type+' - '+value.creater+': '+value.notes+'. <br> Date: '+value.entry_datetime+'</p>'
                     });
                     $(".escalate-notes-bx").html(content);



                 }else {
                     alert("There is something wrong! Please contact IT Admin");
                 }


             },
             error: function () {
             }
         });
     }


 }

 function getEscalateRequestToAttendNotes()
 {


     $("#requestToAttendModel").modal("hide");
     var id =$("#escalate-req-id").val();
     var status =$("#escalate-req-id-status").val();
     $.ajax({
         url: base_url + "admin/request_to_attend/getEscalateRequestToAttendNotes/",
         type: "POST",
         data: { "id":id,  "csrf_dtcm_token":csrf_token},
         dataType: "JSON",
         success: function (data) {

             if(data.response=="success")
             {
                 var content = "";
                 $.each(data.data, function (index, value) {

                     content+='<p>'+value.admin_type+' - '+value.creater+': '+value.notes+'. <br> Date: '+value.entry_datetime+'</p><hr>'
                 });
                 $(".escalate-notes-bx").html(content);
                 $("#escalateRequestNotesModel").modal("show");

                 if(status=="actioned"){
                     $(".escalate-notes-form").addClass("hidden");
                 }else {
                     $(".escalate-notes-form").removeClass("hidden");
                 }

             }else {
                 var box = bootbox.alert("No notes found for this request.");
                 setTimeout(function() {
                     box.modal('hide');
                 }, 3000);
             }


         },
         error: function () {
         }
    });



 }

 function markRequestToAttendAsActioned(obj)
 {
     bootbox.confirm({
         title: "Confirm Action",
         message: "Are you sure wants to mark request as actioned?",
         buttons: {
             'cancel': {
                 label: "No",
                 className: 'btn-default'
             },
             'confirm': {
                 label: "Yes",
                 className: 'btn-success'
             }
         },
         callback: function(result) {
             if (result) {
                 $.ajax({
                     url: base_url + "admin/request_to_attend/markRequestToAttendAsActioned/",
                     type: "POST",
                     data: { "id":$(obj).data("id"),  "csrf_dtcm_token":csrf_token},
                     dataType: "JSON",
                     success: function (data) {
                         var box="";
                         if(data.response=="success")
                         {

                             var id=  $(obj).data("id");
                             var escalatedValue= $("#request-status"+id).data("escalated-value");

                             $("#request-status"+id).html($("#request-status-actioned").val());

                            if(escalatedValue=='1')
                            {
                                $("#request_to_attend"+id).removeClass("danger");
                                $("#request_to_attend"+id).addClass("warning");

                            }
                              box = bootbox.alert("Request is marked as actioned successfully");
                                $(obj).remove();
                         }else {
                             box = bootbox.alert("There is something wrong, Please contact IT Department.");
                         }
                         setTimeout(function() {
                             // be careful not to call box.hide() here, which will invoke jQuery's hide method
                             box.modal('hide');
                         }, 3000);
                     },
                     error: function () {
                     }
                 });
             }
         }
     });
 }


 var validateEmail = function(elementValue) {
     var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
     return emailPattern.test(elementValue);
 }

 function sanitizeString(str){
     //str = str.replace(/[^a-z0-9áéíóúñü \.,_-]/gim,"");
     return str.trim();
 }

 /*
 * DST Task filters
 * */

 function   filterTasksForDST()
 {


     $('.filter-loader').removeClass("hidden");
     var type = $('#type').val();
     var syn_with_vms = $('#syn_with_vms').val();
     if( xhr != null ) {
         xhr.abort();
         xhr = null;
     }

     // var formdata = $('#task_filters').serialize()+"&type="+type+"&syn_with_vms="+syn_with_vms+"&csrf_dtcm_token="+csrf_token+"";

     var formdata = $('#task_filters').serialize();

     if( typeof zoneAssignmentID !='undefined'  && zoneAssignmentID && parseInt(zoneAssignmentID) >0 ){
         formdata+="&zoneAssignmentID="+zoneAssignmentID+"";
     }else {

         $("#zoneAssignmentID").val("");
     }
     xhr  = $.ajax({
         type: 'POST',
         data: {"formdata":formdata, 'type':type, "syn_with_vms":syn_with_vms, csrf_dtcm_token:csrf_token},
         url: base_url + "admin/dst_task/filterTask/",
         success: function(data) {


             $('#task_container').html(data);
             $('.record_tbl').DataTable({
                 responsive: true,
                 paging: false,
                 info: false,
                 "order": []
             });
             avoid_hash();

             $(".zone-task-listing-btn").bind("click", function () {
                 var zoneAssignmentID = $(this).data("id");
                 $("#zoneAssignmentID").val(zoneAssignmentID);
                 filterTasks(zoneAssignmentID);
                 //$("#zone_id").val(zoneID).trigger("change")

             });

             $(".zone-summary-btn").bind("click", function () {
                 var ZoneAssignmentID = $(this).data("id");
                 getZoneAssignmentSummary(ZoneAssignmentID);

             });

             $('.specific_category').bind('click', function () {
                 filterTasks();
             });

             $(".freelance_driver_detail_btn").bind("click", function () {
                 var id = $(this).data("id");
                 getDriverProfileByID(id);
             });


             $('.task_result_btn').bind('click', function(){
                 var task_id = $(this).data('task-id');
                 var list_id = $(this).data('list-id');
                 getTaskResultDetails(task_id, list_id);


             })

             $('.delete_btn').bind('click', function(){
                 var id = $(this).data('id');
                 var type = $(this).data('type');
                 var obj = $(this).parent().parent();
                 delete_obj(id, type, obj);
             });



             $('.cancel-on-way-btn').bind('click', function () {
                 askToCancelOnWay($(this));
             })

             if(parseInt(syn_with_vms)==0)
             {
                 $('.approve_est_btn').bind('click', function(){
                     selObj =  $(this).parent().parent();
                     $("#company_id").val($(this).data('company-id'));
                     $("#task_id").val($(this).data('task-id'));
                     $("#inspector_id").val($(this).data('inspector-id'));
                     $("#company_name").val($(this).data('company-name'));
                     $("#company_name_arb").val($(this).data('company-name-arb'));
                     var cat_id = $(this).data('cat-id');
                     var cat_name = $(this).data('cat-name');

                     var arr = {id: cat_id, text:cat_name}

                     $('.approved_categories').select2('data', arr);
                 })
             }

             setTimeout(function () {
                 $('.filter-loader').addClass("hidden");

                 if($('form#task_filters [name="inspector"]').val()!=""  || $('form#task_filters [name="inspector"]').val()!="undefined" || ($('form#task_filters [name="company"]').length > 0 && $('form#task_filters [name="company"]').val()!="" )   || $('form#task_filters [name="category"]').val()!="" || ( $('form#task_filters [name="task_status"]').length > 0 && $('form#task_filters [name="task_status"]').val()!=""  ) || ( $('form#task_filters [name="license_no"]').length > 0 &&  $('form#task_filters [name="license_no"]').val()!="" )  || $('form#task_filters [name="start_date"]').val()!="" || $('form#task_filters [name="end_date"]').val()!=""   || ( $("#reference_no").length > 0 && $("#reference_no").val() !="undefined"   )  || ($('form#task_filters [name="complete_result"]').length > 0 && $('form#task_filters [name="complete_result"]').val()!="undefined") || ($('form#task_filters [name="task_assignment"]').length  > 0 && $('form#task_filters [name="task_assignment"]').val()!="") || ( $('form#task_filters [name="driverID"]').length  > 0 && $('form#task_filters [name="driverID"]').val()!="undefined" ) || $('form#task_filters [name="task_type"]').val()!="")
                 {
                     if($(".clear_dst_filters").hasClass("hidden"))
                     {
                         $(".clear_dst_filters").removeClass("hidden");
                     }

                 }else{
                     $(".clear_dst_filters").addClass("hidden");
                 }



             }, 1000)



         },
         error:function(e){
             // Error
         }
     });



 }
 
 function  drawDSTSummaryReport() {


     if( xhr != null ) {
         xhr.abort();
         xhr = null;
     }

     $(".dst-filter-loader").removeClass("hidden");

     var formdata = $("#task_report_filters").serialize()+"&csrf_dtcm_token="+csrf_token+"";
     xhr  = $.ajax({
         url: base_url + "admin/dst_reports/getDstSummaryReport/",
         type: "POST",
         data: formdata,
         dataType: "JSON",
         success: function (data) {

             if(data.response=="success")
             {
                 $("#no-of-task-per-classification").html("");
                var content = [];

                $.each(data.data.summary_bar, function (index, value) {
                    content.push({y:value.classification, a:value.met, b:value.unmet});
                });

                 var totalTaskPerClassification = [];

                 $.each(data.data.summary_pie, function (index, value) {
                     totalTaskPerClassification.push({ "label": sanitizeString(value.classification)+"("+value.TotalTasks+")", "value":value.TotalTasks });

                 })

                 $("#no-of-task-per-classification").empty();


                 var config = {
                     data: content,
                     xkey: 'y',
                     ykeys: ['a', 'b'],
                     labels: ['Met', 'Unmet'],
                     fillOpacity: 0.6,
                     hideHover: 'auto',
                     behaveLikeLine: true,
                     resize: true,
                     pointFillColors:['#ffffff'],
                     pointStrokeColors: ['black'],
                     lineColors:['#6599FF','#FFDE00'],
                     barColors: ['#00a65a', '#f56954'],
                     xLabelAngle: 35


                 };

                 config.element = 'no-of-task-per-classification';

                 config.stacked = true;
                 Morris.Bar(config);


                 var taskCheckListPie = new FusionCharts({
                     type: 'doughnut2d',
                     renderAt: 'no-of-tasks-per-classification',
                     width: '400',
                     height: '400',
                     dataFormat: 'json',
                     dataSource: {
                         "chart": {
                             "caption": "",
                             "subCaption": "",
                             "numberPrefix": "",
                             "paletteColors": "#1aaf5d, #0075c2, #097054, #FFDE00, #6599FF, #FF9900, #92CD00, #FFCF79",
                             "bgColor": "#ffffff",
                             "showBorder": "0",
                             "use3DLighting": "0",
                             "showShadow": "1",
                             "enableSmartLabels": "1",
                             "startingAngle": "310",
                             "showLabels": "0",
                             "showPercentValues": "1",
                             "showLegend": "1",
                             "legendShadow": "0",
                             "legendBorderAlpha": "1",
                             "defaultCenterLabel": "Total Tasks",
                             "centerLabel": "",
                             "centerLabelBold": "0",
                             "showTooltip": "1",
                             "decimals": "0",
                             "captionFontSize": "12",
                             "subcaptionFontSize": "12",
                             "subcaptionFontBold": "0",
                             "outCnvBaseFont": "verdana",
                             "baseFont": "verdana",
                         },
                         "data": totalTaskPerClassification
                     }
                 }).render();




             }



             var data = [
                     { y: '1. Sustainability Management Approach', a: 5, b: 1},
                     { y: '2. Performance Metrics', a: 3,  b: 6},
                     { y: '3. Sustainability Personnel Training', a: 5,  b: 8},
                     { y: '4. Sustainability Committee', a: 7,  b: 0},
                     { y: '5. Compliance to Government Initiatives', a: 7,  b: 8},
                     { y: '6. Employee Training', a: 5,  b: 8},
                     { y: '7. Guest Education', a: 0, b: 0},
                     { y: '8. Green Events', a: 7, b: 7},
                     { y: '9. Energy Management Plan', a: 8, b: 1},
                     { y: '10. Energy Management - Automation', a: 0, b: 0},
                     { y: '11. Energy Management - Transportation', a: 0, b: 0},
                     { y: '12. Water Management Plan', a: 1, b: 0},
                     { y: '13. Water Management - Towels and Linens', a: 2, b: 1},
                     { y: '14. Waste Management Plan', a: 3, b: 2},
                     { y: '15. Waste Management - Bathroom', a: 2, b: 6},
                     { y: '16. Air Quality Management - Smoking', a: 3, b: 6},
                     { y: '17. Purchasing Management Plan', a: 1, b: 6},
                     { y: '18. Purchasing Management - Food', a: 2, b: 6},
                     { y: '19. Local Communities', a: 4, b: 6}
                 ],
                 config = {
                     data: data,
                     xkey: 'y',
                     ykeys: ['a', 'b'],
                     labels: ['5 Star', '4 Star'],
                     fillOpacity: 0.6,
                     hideHover: 'auto',
                     behaveLikeLine: true,
                     resize: true,
                     pointFillColors:['#ffffff'],
                     pointStrokeColors: ['black'],
                     lineColors:['gray','red'],
                     xLabelAngle: 40
                 };
             config.element = 'no-of-task-per-dst-category';
             Morris.Bar(config);

             if($("#activityCodeID").val()!="" || $("#classification").val()!="" || $("#companyID").val()!="" || $("#complete_result").val()!=""  || $("#classificationCategoryID").val()!=""  || $("#license_no").val()!=""  || $("#start_date").val()!="" || $("#end_date").val()!="" || $("#reference_no").val()!=""  ||$("#inspector_listing").val()!= null  )
             {
                 $(".clear_dst_report_filters").removeClass("hidden")
             }else
             {
                 $(".clear_dst_report_filters").addClass("hidden")
             }

             setTimeout(function () {
                 $(".dst-filter-loader").addClass("hidden");
             }, 1000);

         },
         error: function () {
         }
     });


 }

 function  drawDSTSummaryReportForAdmin() {


     if( xhr != null ) {
         xhr.abort();
         xhr = null;
     }

     $(".dst-filter-loader").removeClass("hidden");

     var formdata = $("#task_report_filters").serialize()+"&csrf_dtcm_token="+csrf_token+"";
     xhr  = $.ajax({
         url: base_url + "admin/reports/getDstSummaryReport/",
         type: "POST",
         data: formdata,
         dataType: "JSON",
         success: function (data) {

             if(data.response=="success")
             {
                 $("#no-of-task-per-classification").html("");
                var content = [];

                $.each(data.data.summary_bar, function (index, value) {
                    content.push({y:value.classification, a:value.met, b:value.unmet});
                });

                 var totalTaskPerClassification = [];

                 $.each(data.data.summary_pie, function (index, value) {
                     totalTaskPerClassification.push({ "label": sanitizeString(value.classification)+"("+value.TotalTasks+")", "value":value.TotalTasks });

                 })

                 $("#no-of-task-per-classification").empty();


                 var config = {
                     data: content,
                     xkey: 'y',
                     ykeys: ['a', 'b'],
                     labels: ['Met', 'Unmet'],
                     fillOpacity: 0.6,
                     hideHover: 'auto',
                     behaveLikeLine: true,
                     resize: true,
                     pointFillColors:['#ffffff'],
                     pointStrokeColors: ['black'],
                     lineColors:['#6599FF','#FFDE00'],
                     barColors: ['#00a65a', '#f56954'],
                     xLabelAngle: 35


                 };

                 config.element = 'no-of-task-per-classification';

                 config.stacked = true;
                 Morris.Bar(config);


                 var taskCheckListPie = new FusionCharts({
                     type: 'doughnut2d',
                     renderAt: 'no-of-tasks-per-classification',
                     width: '400',
                     height: '400',
                     dataFormat: 'json',
                     dataSource: {
                         "chart": {
                             "caption": "",
                             "subCaption": "",
                             "numberPrefix": "",
                             "paletteColors": "#1aaf5d, #0075c2, #097054, #FFDE00, #6599FF, #FF9900, #92CD00, #FFCF79",
                             "bgColor": "#ffffff",
                             "showBorder": "0",
                             "use3DLighting": "0",
                             "showShadow": "1",
                             "enableSmartLabels": "1",
                             "startingAngle": "310",
                             "showLabels": "0",
                             "showPercentValues": "1",
                             "showLegend": "1",
                             "legendShadow": "0",
                             "legendBorderAlpha": "1",
                             "defaultCenterLabel": "Total Tasks",
                             "centerLabel": "",
                             "centerLabelBold": "0",
                             "showTooltip": "1",
                             "decimals": "0",
                             "captionFontSize": "12",
                             "subcaptionFontSize": "12",
                             "subcaptionFontBold": "0",
                             "outCnvBaseFont": "verdana",
                             "baseFont": "verdana",
                         },
                         "data": totalTaskPerClassification
                     }
                 }).render();





             }

             if($("#activityCodeID").val()!="" || $("#classification").val()!="" || $("#companyID").val()!="" || $("#complete_result").val()!=""  || $("#classificationCategoryID").val()!=""  || $("#license_no").val()!=""  || $("#start_date").val()!="" || $("#end_date").val()!="" || $("#reference_no").val()!=""  ||$("#inspector_listing").val()!= null  )
             {
                 $(".clear_dst_report_filters").removeClass("hidden")
             }else
             {
                 $(".clear_dst_report_filters").addClass("hidden")
             }

             $(".dst-filter-loader").addClass("hidden");
         },
         error: function () {
         }
     });


 }

 function  updateCheckListFollowupDays(id,selectedValue) {

     $.ajax({
         url: base_url + "admin/configuration/updateCheckListFollowupDays/",
         type: "POST",
         data: {id:id, selectedValue:selectedValue,  csrf_dtcm_token:csrf_token} ,
         success: function (data) {

             if(data.response=="success")
             {
                 var box = bootbox.alert("Checklist follow up days updated successfully");
                 setTimeout(function() {
                     box.modal('hide');
                 }, 3000);
             }
         },
         error: function () {
         }
     });

 }

 function getExpiredLicensesList()
 {
     $.ajax({
         url: base_url + "admin/company/getTodayExpiredLicense",
         type: "POST",
         data: {csrf_dtcm_token:csrf_token} ,
         success: function (data) {

             if(data.response=="success")
             {
                  var lang  = data.site_lang;
                  var listing = data.data;
                 var content = '';

                  $.each(listing, function(index, value){
                    var estName = (lang=="english")?value.company_name: value.company_name_arabic;
                    var estLicense = value.license_info;

                      content+='<tr><td>'+estName+'</td><td>'+estLicense+'</td></tr>'
                  });
                  var estListingData = '<table class="table table-striped table-bordered table-hover ">' +
                      '<thead><tr><th>'+$("#LblName").val()+'</th><th>'+$("#LblLicense").val()+'</th></tr></thead>' +
                      '<tbody>'+content+'</tbody></table>';

                  $(".expired-license-container").html(estListingData);

                  $("#expiredLicenseModal").modal("show");
             }
         },
         error: function () {
         }
     });

 }

 function hideExpiredLicenseAlert()
 {
     $("#expiredLicenseModal").modal("hide");

     $.ajax({
         url: base_url + "admin/dashboard/setLicenseAlert/",
         type: "POST",
         data: {value:"hide",  csrf_dtcm_token:csrf_token} ,
         success: function (data) {


             },
         error: function () {
         }
     });

 }

 function registerUnlicenedEstablishment()
 {
     console.log("here");
     $(".register-est-loader").removeClass("hidden");
     $(".alert-response-cls").removeClass("alert-success");
     $(".alert-response-cls").removeClass("alert-danger");
     $(".alert-response-cls").addClass("hidden");

     var formdata = $("#add_unlicnes_est_from").serialize()+"&csrf_dtcm_token="+csrf_token+"";
     xhr  = $.ajax({
         url: base_url + "admin/complaint/registerUnlicenedEst/",
         type: "POST",
         data: formdata,
         dataType: "JSON",
         success: function (data) {

             if(data.response=="success")
             {
                 $(".alert-response-cls").addClass("alert-success");
                 $(".alert-response-cls").html(data.msg);
                 $("#companyID").select2('data', {id: data.data.companyId, text: data.data.name});
                 $("#unit_type").val("UnLicensed");

                 setTimeout(function (){
                     $("#addNewUnLicenseViewModel").modal("hide");
                     $( '#add_unlicnes_est_from' ).each(function(){
                         this.reset();
                     });
                 }, 3000);
             }else
             {
                 $(".alert-response-cls").addClass("alert-danger");
                 $(".alert-response-cls").html(data.msg);
             }
             $(".alert-response-cls").removeClass("hidden");
             $(".register-est-loader").addClass("hidden");
             $(".register-est-loader").addClass("hidden");



         },
         error: function () {
         }
     });
 }



 function registerNewIndividual()
 {

     //$(".register-ind-loader").removeClass("hidden");
     $(".alert-ind-response-cls").removeClass("alert-success");
     $(".alert-ind-response-cls").removeClass("alert-danger");
     $(".alert-ind-response-cls").addClass("hidden");

     var eid = $.trim($("#ind_emirates_id").val());
     var passport = $.trim($("#ind_pass_no").val());
     var dlicense = $.trim($("#ind_license_no").val());
     var ccode = $.trim($("#countryCode").val());

     if(eid =="" && passport =="" && dlicense =="")
     {
         $(".alert-ind-response-cls").html($("#select_either").val());
         $(".alert-ind-response-cls").addClass("alert-danger");
         $(".alert-ind-response-cls").removeClass("hidden");
         $("#register-ind-btn").removeClass("disabled");
         $("#register-ind-btn").attr("disabled", false);
         return false;
     }else if(passport!= "" && ccode=="" )
     {
         $(".alert-ind-response-cls").html($("#select_country").val());
         $(".alert-ind-response-cls").addClass("alert-danger");
         $(".alert-ind-response-cls").removeClass("hidden");
         $("#register-ind-btn").removeClass("disabled");
         $("#register-ind-btn").attr("disabled", false);
         return false;
     }else
     {
         $(".register-ind-loader").removeClass("hidden");
         $(".alert-ind-response-cls").removeClass("alert-success");
         $(".alert-ind-response-cls").removeClass("alert-danger");
         $(".alert-ind-response-cls").addClass("hidden");


         var formdata = $("#add_individual_from").serialize()+"&csrf_dtcm_token="+csrf_token+"";
         xhr  = $.ajax({
             url: base_url + "admin/complaint/registerNewIndividual/",
             type: "POST",
             data: formdata,
             dataType: "JSON",
             success: function (data) {

                 if(data.response=="success")
                 {
                     $(".alert-ind-response-cls").addClass("alert-success");
                     $(".alert-ind-response-cls").html(data.msg);
                     $("#companyID").select2('data', {id: data.data.companyId, text: data.data.name});
                     $("#unit_type").val("Individual");

                     setTimeout(function (){
                         $("#addNewIndividualModel").modal("hide");
                         $( '#add_individual_from' ).each(function(){
                             this.reset();
                         });
                     }, 3000);
                 }else
                 {
                     $(".alert-ind-response-cls").addClass("alert-danger");
                     $(".alert-ind-response-cls").html(data.msg);
                 }
                 $(".alert-ind-response-cls").removeClass("hidden");
                 $(".register-ind-loader").addClass("hidden");
                 $(".register-ind-loader").addClass("hidden");

             },
             error: function () {
             }
         });
     }


 }

 function bindCloseComplaintBtn()
 {
     $(".close-complaint-btn").bind("click", function(){
         var confirmmsg = $("#confirm_msg").val();
         var confirm_quest = $("#confirm_close_msg").val();

         var ye = $("#yes_btn").val();
         var no = $("#no_btn").val();
         var id = $(this).data("id");


         bootbox.confirm({
             title: confirmmsg,
             message: confirm_quest,
             buttons: {
                 'cancel': {
                     label: no,
                     className: 'btn-default'
                 },
                 'confirm': {
                     label: ye,
                     className: 'btn-danger'
                 }
             },
             callback: function(result) {
                 if (result) {

                   closeIndividualComplaint(id);
                 }
             }
         });

     })



 }

 function closeIndividualComplaint(id)
 {
     $.ajax({
         url: base_url + "admin/ind_complaint/closeIndividualComplaint/",
         type: "POST",
         data: {id:id,csrf_dtcm_token:csrf_token },
         dataType: "JSON",
         success: function (data) {

             if(data.response=="success")
             {
                 var box = bootbox.alert($("#confirm_close_success").val());
                 setTimeout(function() {
                     // be careful not to call box.hide() here, which will invoke jQuery's hide method
                     box.modal('hide');
                     getIndividualComplaint($("#current_page_url").val());
                 }, 3000);
             }else
             {
                 var box = bootbox.alert($("#close_error_msg").val());
                 setTimeout(function() {

                     box.modal('hide');
                 }, 3000);
             }

         },
         error: function () {
         }
     });
 }

 function bindSlaDetailsBtn()
 {
     $(".get-sla-details-btn").bind("click", function (){

         var id = $(this).data("id");
         var title = $(this).data("title");
         if(id!="")
         {

             $.ajax({
                 url: base_url + "admin/ind_complaint/getSlaDetails/",
                 type: "POST",
                 data: {id:id,csrf_dtcm_token:csrf_token },
                 dataType: "JSON",
                 success: function (data) {

                     var detais = title+" "+$("#sla_details").val();
                     if(data.response=="success")
                     {
                        var content = '';


                         $.each(data.data, function(index, value){
                             content+='<tr><td>'+value.status+'</td><td>'+value.sla_time+'</td><td>'+value.sla_total_time+'</td></tr>'
                         })

                         var containerCont = '<table class="table table-bordered">' +
                                        '<tr>' +
                                        '<th>'+$("#sla-status-label").val()+'</th>' +
                                        '<th>'+$("#sla-time-label").val()+'</th>' +
                                         '<th>'+$("#sla_consumed_time").val()+'</th>' +
                                        '</tr>' +content+
                                        '</table>'

                         $("#sla-details-container").html(containerCont);
                         $("#slaDetailsModal").modal("show");
                         $("#sla-title").html(detais);
                     }else
                     {
                         var box = bootbox.alert($("#no_sla_record_found").val());
                         setTimeout(function() {

                             box.modal('hide');
                         }, 3000);
                     }



                 },
                 error: function () {
                 }
             });

         }
     });
 }

 function bindComplaintComments()
 {

     $(".get-comments-details-btn").bind("click", function(){
        var id = $(this).data("id");


         $.ajax({
             url: base_url + "admin/ind_complaint/getComplaintComments/",
             type: "POST",
             data: {id:id,csrf_dtcm_token:csrf_token },
             dataType: "JSON",
             success: function (data) {
                 if(data.response=="success")
                 {
                    var commentBy = $("#commented_by").val();
                    var commentedOn = $("#commented_on").val();
                    console.log(commentBy);
                    var comments = '';


                     $.each(data.data, function(index, value){
                         comments+='<tr>' +
                                    '<td colspan="2">'+value.comment+'</td>' +
                                    '</tr>' +
                                    '<tr>' +
                                    '<td style="border-top: 0px; border-right: 0px;"><b>'+commentBy+'</b>: '+value.creater+'</td>' +
                                    '<td style="border-top: 0px;  border-left: 0px"><b>'+commentedOn+'</b>: '+value.commentDate+'</td>' +
                                    '</tr>'
                     })

                     var containerCont = '<table class="table table-bordered">'+comments+'</table>'
                     $("#comments-container").html(containerCont);

                 }else
                 {
                     $("#comments-container").html("");
                 }

                 $("#currentComplaintId").val(id);
                 $("#complaintNoteModal").modal("show");


             },
             error: function () {
             }
         });


     });
 }

 function  addComplaintComments()
 {
     var currentComplaintId = $.trim($("#currentComplaintId").val());
     var comments = $.trim($("#comments").val());

     if(currentComplaintId!="" && comments !="")
     {
         $(".c-comments-loader").removeClass("hidden");

         $.ajax({
             url: base_url + "admin/ind_complaint/addComplaintComments/",
             type: "POST",
             data: {id:currentComplaintId, comments: comments, csrf_dtcm_token:csrf_token },
             dataType: "JSON",
             success: function (data) {

                 if(data.response=="success")
                 {

                     var commentBy = $("#commented_by").val();
                     var commentedOn = $("#commented_on").val();
                     console.log(commentBy);
                     var comments = '';


                     $.each(data.data, function(index, value){
                         comments+='<tr>' +
                             '<td colspan="2">'+value.comment+'</td>' +
                             '</tr>' +
                             '<tr>' +
                             '<td style="border-top: 0px; border-right: 0px;"><b>'+commentBy+'</b>: '+value.creater+'</td>' +
                             '<td style="border-top: 0px;  border-left: 0px"><b>'+commentedOn+'</b>: '+value.commentDate+'</td>' +
                             '</tr>'
                     })

                     var containerCont = '<table class="table table-bordered">'+comments+'</table>'
                     $("#comments-container").html(containerCont);
                     $("#comments").val("");

                 }else
                 {
                       var box = bootbox.alert(data.msg);
                     setTimeout(function() {

                         box.modal('hide');
                     }, 3000);
                 }

                 $(".c-comments-loader").addClass("hidden");


             },
             error: function () {
             }
         });
     }


 }

 function   bindAssignHOSBtn()
 {
     $(".assign-to-hos-btn").bind("click", function(){
         var id = $(this).data("id");
         var hosId = $(this).data("hos-id");
         $("#currentAssignHOSComplaintId").val(id);
         $("#newHosId").val(hosId);
         $("#assignHOSModal").modal("show");
     });
 }
function assignNewHostoComplaint(Pagination_url)
{
    var hosId = $.trim($("#newHosId").val());
    var id = $.trim($("#currentAssignHOSComplaintId").val());

    if(hosId!="" && id !="")
    {
        $(".hos-assign-loader").removeClass("hidden");

        $.ajax({
            url: base_url + "admin/ind_complaint/updateComplaintHOS/",
            type: "POST",
            data: {id:id, hosId: hosId, csrf_dtcm_token:csrf_token },
            dataType: "JSON",
            success: function (data) {

                if(data.response=="success")
                {
                    $("#assignHOSModal").modal("hide");

                    var box = bootbox.alert($("#hos_updated_msg").val());
                    setTimeout(function() {

                        box.modal('hide');
                    }, 3000);

                    getIndividualComplaint(Pagination_url);

                }else
                {
                    var box = bootbox.alert(data.msg);
                    setTimeout(function() {

                        box.modal('hide');
                    }, 3000);
                }

                $(".hos-assign-loader").addClass("hidden");


            },
            error: function () {
            }
        });
    }
}
 function timeConvert(n) {
     var num = n;
     var hours = (num / 60);
     var rhours = Math.floor(hours);
     var minutes = (hours - rhours) * 60;
     var rminutes = Math.round(minutes);
     return  rhours + " hour(s) and " + rminutes + " minute(s).";
 }



function getSubvenueVerificationDetails(id)
{
  
   
    if(id !="")
    {
       

  		$.ajax({
            url: base_url + "admin/Subvenu_verification/getSubvenueDetails",
            type: "POST",
            data: {id:id, csrf_dtcm_token:csrf_token},
            success: function (data) {
               $('.subvenue-verification-container').html(data);
			   $("#subvenueDetailsModal").modal("show");
			   
			   	
			   	bindresubmitSunvenueIns();
			},
            error: function () {
            }
        });
        /*
        $.ajax({
            url: base_url + "admin/Subvenu_verification/getSubvenueDetails",
            type: "POST",
            data: {id:id, csrf_dtcm_token:csrf_token },
            dataType: "JSON",
            success: function (data) {
				console.log("here");
				$(".subvenue-verification-container").html(data);
				$("#subvenueDetailsModal").modal("show");
 			},
            error: function () {
				console.log("there");
            }
        });*/
    }
}


function bindresubmitSunvenueIns()
{
	$(".resubmit-subvenue-inspection").bind("click", function(){
		
		var requestId = $(this).data("requestid");	
		
		
		if(requestId!= "")
		{
			resubmitSubvenueInspectionInEpermit(requestId);
		}
	});
	
}
function getSubvenueHistory(id)
{
  
   
    if(id !="")
    {
       

  		$.ajax({
            url: base_url + "admin/Subvenu_verification/getSubvenueAmendHistory",
            type: "POST",
            data: {id:id, csrf_dtcm_token:csrf_token},
            success: function (data) {
               $('.subvenue-history-container').html(data);
			   $("#subvenueAmendHistoryModal").modal("show");
			},
            error: function () {
            }
        });
        /*
        $.ajax({
            url: base_url + "admin/Subvenu_verification/getSubvenueDetails",
            type: "POST",
            data: {id:id, csrf_dtcm_token:csrf_token },
            dataType: "JSON",
            success: function (data) {
				console.log("here");
				$(".subvenue-verification-container").html(data);
				$("#subvenueDetailsModal").modal("show");
 			},
            error: function () {
				console.log("there");
            }
        });*/
    }
}

/*
function updateHHInspectionStatus(type)
{
	var taskid= $("#current_taskid").val();
	var recordid= $("#current_recordid").val();
	var status= type;
	var note = $("#inspection_note").val();
	if(taskid!= "" && recordid != "" && status!= "" && note!="")
	{
		
		$(".inspection-update-loader").removeClass("hidden");
		 $.ajax({
            url: base_url + "admin/hhclassification/updateHHInspectionStatus",
            type: "POST",
            data: {id:recordid, taskid:taskid, status: status, note: note,  csrf_dtcm_token:csrf_token },
            dataType: "JSON",
            success: function (data) {
			
			$(".inspection-update-loader").addClass("hidden");
			
				if(data.response=="success")
				{
					 var box = bootbox.alert($("#status_success").val());
					 
					  setTimeout(function() {

                        box.modal('hide');
                    }, 3000);
                    
                    $("#inspection_note").val("");
                    $("#hhStatusModel").modal("hide");
                    
                    searchClassificationUnitRequest();
					 
				}else {
					
					
					var box = bootbox.alert(data.msg);
                    setTimeout(function() {

                        box.modal('hide');
                    }, 3000);
                    
				}
 			},
            error: function () {
			
            }
        });
        
		
	}
	
	
}
*/
function updateSubvenueInspectionStatus(type)
{
	
	var taskid= $("#current_taskid").val();
	var recordid= $("#current_recordid").val();
	var status= type;
	var note = $("#inspection_note").val().trim();
	  note = note.replace(/(\r\n|\r|\n)+$/, "");
	if(taskid!= "" && recordid != "" && status!= "" && note!="")
	{
		$(".save-status-btn").addClass("disabled");
	
		
		$(".inspection-update-loader").removeClass("hidden");
		 $.ajax({
            url: base_url + "admin/Subvenu_verification/updateSubvenueInspectionStatus",
            type: "POST",
            data: {id:recordid, taskid:taskid, status: status, note: note,  csrf_dtcm_token:csrf_token },
            dataType: "JSON",
            success: function (data) {
			
			$(".inspection-update-loader").addClass("hidden");
			
				if(data.response=="success")
				{
					
					 var box = bootbox.alert($("#status_success").val());
					 
					  setTimeout(function() {

                        box.modal('hide');
                    }, 3000);
                    
                    $("#inspection_note").val("");
                    $("#hhStatusModel").modal("hide");
                    
                    searchSubVenuVerificationList();
					 
				}else {
					
					var msg = (data.msg!= "")? data.msg: "There is something wrong! please try again";
					var box = bootbox.alert(msg);
                    setTimeout(function() {

                        box.modal('hide');
                    }, 3000);
                    
				}
				
				$(".save-status-btn").removeClass("disabled");
				
 			},
            error: function () {
			
            }
        });
        
		
	}else{
		$(".save-status-btn").removeClass("disabled");
		$(".inspection_note_txt").removeClass("hidden");
		$("#inspection_note").val("");
	}
	
}



function updateHHInspectionStatus(type)
{
	
	var taskid= $("#current_taskid").val();
	var recordid= $("#current_recordid").val();
	var status= type;
	var note = $("#inspection_note").val();
	 note = note.replace(/(\r\n|\r|\n)+$/, "");
	if(taskid!= "" && recordid != "" && status!= "" && note!="")
	{
		$(".save-status-btn").addClass("disabled");
	
		$(".inspection_note_txt").addBack("hidden");
		
		$(".inspection-update-loader").removeClass("hidden");
		 $.ajax({
            url: base_url + "admin/hhclassification/updateHHInspectionStatus",
            type: "POST",
            data: {id:recordid, taskid:taskid, status: status, note: note,  csrf_dtcm_token:csrf_token },
            dataType: "JSON",
            success: function (data) {
			
			$(".inspection-update-loader").addClass("hidden");
			
				if(data.response=="success")
				{
					 var box = bootbox.alert($("#status_success").val());
					 
					  setTimeout(function() {

                        box.modal('hide');
                    }, 3000);
                    
                    $("#inspection_note").val("");
                    $("#hhStatusModel").modal("hide");
                    
                    searchClassificationUnitRequest();
					 
				}else {
					
					
					var box = bootbox.alert(data.msg);
                    setTimeout(function() {

                        box.modal('hide');
                    }, 3000);
                    
				}
				
				$(".save-status-btn").removeClass("disabled");
 			},
            error: function () {
			
            }
        });
        
		
	}else{
		$(".inspection_note_txt").removeClass("hidden");
		$(".save-status-btn").removeClass("disabled");
		$(".inspection_note_txt").removeClass("hidden");
		$("#inspection_note").val("");
	
	}
	
	
}


function updateHHOperatorInspectionStatus (type)
{
	
	
	var taskid= $("#current_taskid").val();
	var recordid= $("#current_recordid").val();
	var status= type;
	var note = $("#inspection_note").val();
	 note = note.replace(/(\r\n|\r|\n)+$/, "");
	if(taskid!= "" && recordid != "" && status!= "" && note!="")
	{
		$(".save-status-btn").addClass("disabled");
	
		
		$(".inspection_note_txt").addClass("hidden");
		$(".inspection-update-loader").removeClass("hidden");
		 $.ajax({
            url: base_url + "admin/hhclassification/updateHHOperatorInspectionStatus",
            type: "POST",
            data: {id:recordid, taskid:taskid, status: status, note: note,  csrf_dtcm_token:csrf_token },
            dataType: "JSON",
            success: function (data) {
			
			$(".inspection-update-loader").addClass("hidden");
			
				if(data.response=="success")
				{
					 var box = bootbox.alert($("#status_success").val());
					 
					  setTimeout(function() {

                        box.modal('hide');
                    }, 3000);
                    
                    $("#inspection_note").val("");
                    $("#hhStatusModel").modal("hide");
                    
                    searchOperatorClassificationUnitRequest();
					 
				}else {
					
					
					var box = bootbox.alert(data.msg);
                    setTimeout(function() {

                        box.modal('hide');
                    }, 3000);
                    
				}
				
				$(".save-status-btn").removeClass("disabled");
				
 			},
            error: function () {
			
            }
        });
        
		
	}else{
		$(".inspection_note_txt").removeClass("hidden");
		$(".save-status-btn").removeClass("disabled");
		
		$("#inspection_note").val("");
	
	}
	
	
}


function getHHClassficationDetails(id)
{
  
   
    if(id !="")
    {
       

  		$.ajax({
            url: base_url + "admin/hhclassification/getHHClassficationDetails",
            type: "POST",
            data: {id:id, csrf_dtcm_token:csrf_token},
            success: function (data) {
               $('.hh-classification-container').html(data);
			   $("#hhclassificationDetailsModal").modal("show");
			},
            error: function () {
            }
        });
        
        
    }
}

function updateChecklistColorCode()
{
	var code = $.trim($("#currentColorCode").val());
	var id = $.trim($("#currentChecklistId").val());
  
   
    if(id !="" && code!= "")
    {
       

  		$.ajax({
            url: base_url + "admin/question/updateChecklistColorCode",
            type: "POST",
            data: {id:id, code: code, csrf_dtcm_token:csrf_token},
            success: function (data) {
             
             if(data.response=="success")
             {
				 var box = bootbox.alert("Color code updated successfully");
                            setTimeout(function() {
                                // be careful not to call box.hide() here, which will invoke jQuery's hide method
                                box.modal('hide');
                                location.reload();
                            }, 3000);


				
			 }else {
				
				 var box = bootbox.alert("There is something wrong! try again.");
                            setTimeout(function() {
                                // be careful not to call box.hide() here, which will invoke jQuery's hide method
                                box.modal('hide');
                             
                            }, 3000);
                            
			 }
			},
            error: function () {
            }
        });
        
        
    }
}



 /*reports section for pool sumamry 
 2024-11-21
  */
 function getPoolGeneralSummaryReport()
 {
	
	
	waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

    var formdata = $("#task_summary_form").serialize()+"&csrf_dtcm_token="+csrf_token;
    $.ajax({
         url: base_url + "admin/tasks_pool_setting/getPoolSummaryReport/",
         type: "POST",
         data: formdata,
         success: function (data) {


             if($("#start_date").val()!="" || $("#end_date").val() !="" || $("#categoryID").val()!="")
             {
                 $(".clear_summary_filters").removeClass("hidden");
             }else {
                 $(".clear_summary_filters").addClass("hidden");
             }
             
             var complaint_summary = data.complaint_summary;
             var subvenue_summary = data.subvenue_summary;
             var unit_classif_summary = data.unit_classif_summary;
             var operator_regis_summary = data.operator_regis_summary;
             

					$("#c_pool1").html(complaint_summary.Total_Tasks);
					$("#c_pool2").html(complaint_summary.Total_Ungrabbed);
					$("#c_pool3").html(complaint_summary.Total_Grabbed);
					$("#c_pool4").html(complaint_summary.Total_Completed);
					$("#c_pool5").html(timeConvert(complaint_summary.Average_Grabbed_Time));
					$("#c_pool6").html(timeConvert(complaint_summary.Average_Completed_Time));
					
					$("#s_pool1").html(subvenue_summary.Total_Tasks);
					$("#s_pool2").html(subvenue_summary.Total_Ungrabbed);
					$("#s_pool3").html(subvenue_summary.Total_Grabbed);
					$("#s_pool4").html(subvenue_summary.Total_Completed);
					$("#s_pool5").html(timeConvert(subvenue_summary.Average_Grabbed_Time));
					$("#s_pool6").html(timeConvert(subvenue_summary.Average_Completed_Time));
					
					//$("#uc_pool1").html(unit_classif_summary.Total_Tasks);
					//$("#uc_pool2").html(unit_classif_summary.Total_Ungrabbed);
					//$("#uc_pool3").html(unit_classif_summary.Total_Grabbed);
					//$("#uc_pool4").html(unit_classif_summary.Total_Completed);
					//$("#uc_pool5").html(timeConvert(unit_classif_summary.Average_Grabbed_Time));
					//$("#uc_pool6").html(timeConvert(unit_classif_summary.Average_Completed_Time));
					
					$("#op_pool1").html(operator_regis_summary.Total_Tasks);
					$("#op_pool2").html(operator_regis_summary.Total_Ungrabbed);
					$("#op_pool3").html(operator_regis_summary.Total_Grabbed);
					$("#op_pool4").html(operator_regis_summary.Total_Completed);
					$("#op_pool5").html(timeConvert(operator_regis_summary.Average_Grabbed_Time));
					$("#op_pool6").html(timeConvert(operator_regis_summary.Average_Completed_Time));
					
					

			
			var dailyTasksSumary = data.pool_daily_summary;
             
               var  renderedDates  = [{
                    "vline": "true",
                    "lineposition": "0",
                    "color": "#6baa01",
                    "labelHAlign": "center",
                    "labelPosition": "0",
                    "label": "Daily Requests",
                    "dashed": "1"
                }];
                
               var dailyComplaints  = [];
               var dailysubVenues  = [];
               var dailyUnitClassification  = [];
               var dailyOperatorRegistration = [];
               
               
                 $.each(dailyTasksSumary, function (index, value) {
					renderedDates.push({ "label": value.Date });
					dailyComplaints.push({ "value": value.Complaint });
               	 	dailysubVenues.push({ "value": value.Sub_Venu });
               	 	dailyUnitClassification.push({ "value": value.Unit_Classification });
               	 	dailyOperatorRegistration.push({ "value": value.Operator });

            });
            
             
               var taskCheckListPie = new FusionCharts({
                 type: 'doughnut2d',
                 renderAt: 'pool-task-summary-container',
                 width: '400',
                 height: '400',
                 dataFormat: 'json',
                 dataSource: {
                     "chart": {
                         "caption": "",
                         "subCaption": "",
                         "numberPrefix": "",
                         "paletteColors": "#ff7a8a, #0075c2, #097054, #FFDE00, #6599FF, #FF9900, #92CD00, #FFCF79",
                         "bgColor": "#ffffff",
                         "showBorder": "0",
                         "use3DLighting": "0",
                         "showShadow": "1",
                         "enableSmartLabels": "1",
                         "startingAngle": "310",
                         "showLabels": "0",
                         "showPercentValues": "1",
                         "showLegend": "1",
                         "legendShadow": "0",
                         "legendBorderAlpha": "1",
                         "defaultCenterLabel": "Total Tasks",
                         "centerLabel": "",
                         "centerLabelBold": "0",
                         "showTooltip": "1",
                         "decimals": "0",
                         "captionFontSize": "12",
                         "subcaptionFontSize": "12",
                         "subcaptionFontBold": "0",
                         "outCnvBaseFont": "verdana",
                         "baseFont": "verdana",
                     },
                     "data": data.pool_summary
                 }
             }).render();
             
             console.log(renderedDates);
             var InsVisitChart = new FusionCharts({
                 type: 'msline',
                 renderAt: 'pool-tasks-per-day',
                 width: '100%',
                 height: '350',
                 dataFormat: 'json',
                 dataSource: {
                     "chart": {
                         "caption": "Daily Requests",
                         "subCaption": "",
                         "captionFontSize": "12",
                         "subcaptionFontSize": "12",
                         "subcaptionFontBold": "0",
                         "paletteColors": "#0075c2,#1aaf5d,#ad881a,#adad1a,#88ad1a,#63ad1a,#3fad1a,#1aad1a,#1aad3f,#00bfff,#00ffff,#00ffbf,#ff00ff",
                         "bgcolor": "#ffffff",
                         "showBorder": "0",
                         "showShadow": "0",
                         "showCanvasBorder": "0",
                         "usePlotGradientColor": "1",
                         "legendBorderAlpha": "0",
                         "legendShadow": "0",
                         "showAxisLines": "0",
                         "showAlternateHGridColor": "0",
                         "divlineThickness": "1",
                         "divLineIsDashed": "1",
                         "divLineDashLen": "1",
                         "divLineGapLen": "1",
                         "xAxisName": "Date",
                         "yaxisname": "Total Tasks",
                         "showValues": "0",
                         "palette": "20"



                     },
                    "categories": [ { "category": renderedDates  } ],
                    "dataset": [
						        {
						            "seriesname": "Complaints",
						            "data": dailyComplaints
						        },
						        {
						            "seriesname": "Subvenue Verification",
						            "data": dailysubVenues
						        },
						        
						         {
						            "seriesname": "Operator Registration",
						            "data": dailyOperatorRegistration
						        }
   							 ],
				    "trendlines": [
				        {
				            "line": [
				                {
				                    "startvalue": "17022",
				                    "color": "#6baa01",
				                    "valueOnRight": "1",
				                    "displayvalue": "Average"
				                }
				            ]
				        }
				    ]
                 }
             }).render();
             
             

/*
             var taskPerCheklistCategory = data.data.taskPerChecklistCategory;
             var taskPerType = data.data.taskPertype;
             var totalTaskPerCheckList = [];
             var totalTaskPerType = [];

            $.each(taskPerCheklistCategory, function (index, value) {
                totalTaskPerCheckList.push({ "label": "("+value.taskCount+")"+sanitizeString(value.list_title), "value":value.taskCount });

            })

             $.each(taskPerType, function (index, value) {
                 totalTaskPerType.push({ "label": "("+value.taskCount+")"+sanitizeString(value.ins_type_name_arb), "value":value.taskCount });

            })*/

          




             setTimeout(function () {
                 waitingDialog.hide();
             }, 1000)
            },
         error: function () {
         }
     });
     
/*
 var totalTaskPerCheckList = [];
 
  totalTaskPerCheckList.push({ "label": "Complaint", "value":19 });
   totalTaskPerCheckList.push({ "label": "Subvenue Verification", "value":50 });
    totalTaskPerCheckList.push({ "label": "Unit Classification", "value":30 });
      totalTaskPerCheckList.push({ "label": "Operator registration", "value":21 });
  
     var taskCheckListPie = new FusionCharts({
                 type: 'doughnut2d',
                 renderAt: 'pool-task-summary-container',
                 width: '400',
                 height: '400',
                 dataFormat: 'json',
                 dataSource: {
                     "chart": {
                         "caption": "",
                         "subCaption": "",
                         "numberPrefix": "",
                         "paletteColors": "#ff7a8a, #0075c2, #097054, #FFDE00, #6599FF, #FF9900, #92CD00, #FFCF79",
                         "bgColor": "#ffffff",
                         "showBorder": "0",
                         "use3DLighting": "0",
                         "showShadow": "1",
                         "enableSmartLabels": "1",
                         "startingAngle": "310",
                         "showLabels": "0",
                         "showPercentValues": "1",
                         "showLegend": "1",
                         "legendShadow": "0",
                         "legendBorderAlpha": "1",
                         "defaultCenterLabel": "Total Tasks",
                         "centerLabel": "",
                         "centerLabelBold": "0",
                         "showTooltip": "1",
                         "decimals": "0",
                         "captionFontSize": "12",
                         "subcaptionFontSize": "12",
                         "subcaptionFontBold": "0",
                         "outCnvBaseFont": "verdana",
                         "baseFont": "verdana",
                     },
                     "data": totalTaskPerCheckList
                 }
             }).render();
             
             
              var InsVisitChart = new FusionCharts({
                 type: 'msline',
                 renderAt: 'pool-tasks-per-day',
                 width: '100%',
                 height: '350',
                 dataFormat: 'json',
                 dataSource: {
                     "chart": {
                         "caption": "Daily Requests",
                         "subCaption": "",
                         "captionFontSize": "12",
                         "subcaptionFontSize": "12",
                         "subcaptionFontBold": "0",
                         "paletteColors": "#0075c2,#1aaf5d,#ad881a,#adad1a,#88ad1a,#63ad1a,#3fad1a,#1aad1a,#1aad3f,#00bfff,#00ffff,#00ffbf,#ff00ff",
                         "bgcolor": "#ffffff",
                         "showBorder": "0",
                         "showShadow": "0",
                         "showCanvasBorder": "0",
                         "usePlotGradientColor": "1",
                         "legendBorderAlpha": "0",
                         "legendShadow": "0",
                         "showAxisLines": "0",
                         "showAlternateHGridColor": "0",
                         "divlineThickness": "1",
                         "divLineIsDashed": "1",
                         "divLineDashLen": "1",
                         "divLineGapLen": "1",
                         "xAxisName": "Date",
                         "yaxisname": "No. of Visits",
                         "showValues": "0",
                         "palette": "20"



                     },
                    "categories": [
        {
            "category": [
                {
                    "label": "2024-11-10"
                },
                {
                    "label": "2024-11-11"
                },
                {
                    "label": "2024-11-12"
                },
                {
                    "vline": "true",
                    "lineposition": "0",
                    "color": "#6baa01",
                    "labelHAlign": "center",
                    "labelPosition": "0",
                    "label": "Daily Requests",
                    "dashed": "1"
                },
                {
                    "label": "2024-11-13"
                },
                {
                    "label": "2024-11-14"
                },
                {
                    "label": "2024-11-15"
                },
                {
                    "label": "2024-11-16"
                }
            ]
        }
    ],
                    "dataset": [
        {
            "seriesname": "Complaints",
            "data": [
                {
                    "value": "2"
                },
                {
                    "value": "10"
                },
                {
                    "value": "8"
                },
                {
                    "value": "6"
                },
                {
                    "value": "9"
                },
                {
                    "value": "5"
                },
                {
                    "value": "7"
                }
            ]
        },
        {
            "seriesname": "Sub Venue",
            "data": [
                {
                    "value": "4"
                },
                {
                    "value": "6"
                },
                {
                    "value": "12"
                },
                {
                    "value": "8"
                },
                {
                    "value": "9"
                },
                {
                    "value": "3"
                },
                {
                    "value": "6"
                }
            ]
        },
        {
            "seriesname": "Unit Classification",
            "data": [
                {
                    "value": "10"
                },
                {
                    "value": "4"
                },
                {
                    "value": "7"
                },
                {
                    "value": "9"
                },
                {
                    "value": "5"
                },
                {
                    "value": "4"
                },
                {
                    "value": "9"
                }
            ]
        },
         {
            "seriesname": "Operator Registration",
            "data": [
                {
                    "value": "7"
                },
                {
                    "value": "4"
                },
                {
                    "value": "9"
                },
                {
                    "value": "2"
                },
                {
                    "value": "16"
                },
                {
                    "value": "4"
                },
                {
                    "value": "8"
                }
            ]
        }
    ],
    "trendlines": [
        {
            "line": [
                {
                    "startvalue": "17022",
                    "color": "#6baa01",
                    "valueOnRight": "1",
                    "displayvalue": "Average"
                }
            ]
        }
    ]
                 }
             }).render();
             
            
	
  			$("#total_pool_tasks").html(120);
             $("#total_ungrabbed").html(80);
             $("#total_grabbed").html(40);
             $("#total_completed").html(25);
             
*/
 }
 
 function resubmitHHOperatorINspection(id)
 {
	
    bootbox.confirm({
        title: "Confirm",
        message: "Are you sure you want to resubmit the operator registration inspection?",
        buttons: {
            'cancel': {
                label: "NO",
                className: 'btn-default'
            },
            'confirm': {
                label:  "Yes",
                className: 'btn-danger'
            }
        },
        callback: function(result) {
            if (result) {
              
               $.ajax({
            url: base_url + "admin/hhclassification/resubmitHHOperatorInspection",
            type: "POST",
            data: {id:id,  csrf_dtcm_token:csrf_token },
            dataType: "JSON",
            success: function (data) {
			
			$(".inspection-update-loader").addClass("hidden");
			
				if(data.response=="success")
				{
					 var box = bootbox.alert("Inspection status updated successfully");
					 
					  setTimeout(function() {

                        box.modal('hide');
                        location.reload();
                    }, 3000);
                    
                    
					 
				}else {
					
					
					var box = bootbox.alert(data.msg);
                    setTimeout(function() {

                        box.modal('hide');
                    }, 3000);
                    
				}
				
				
				
 			},
            error: function () {
			
            }
        });
        
            }
        }
    });
 }
 
 function resubmitSubvenueInspectionInEpermit(requestId)
 {
	
    bootbox.confirm({
        title: "Confirm",
        message: "Are you sure you want to resubmit the subvenue verification inspection?",
        buttons: {
            'cancel': {
                label: "NO",
                className: 'btn-default'
            },
            'confirm': {
                label:  "Yes",
                className: 'btn-danger'
            }
        },
        callback: function(result) {
            if (result) {
              
               $.ajax({
            url: base_url + "admin/subvenu_verification/resubmitSubvenueVerificationInspection",
            type: "POST",
            data: {id:requestId,  csrf_dtcm_token:csrf_token },
            dataType: "JSON",
            success: function (data) {
			
			$(".inspection-update-loader").addClass("hidden");
			
				if(data.response=="success")
				{
					 var box = bootbox.alert("Inspection submitted successfully");
					 
					  setTimeout(function() {

                        box.modal('hide');
                        
                        $("#subvenueDetailsModal").modal("hide");
                       //location.reload();
                    }, 3000);
                    
                    
					 
				}else {
					
					
					var box = bootbox.alert(data.msg);
                    setTimeout(function() {

                        box.modal('hide');
                    }, 3000);
                    
				}
				
				
				
 			},
            error: function () {
			
            }
        });
        
            }
        }
    });
 }
 
 
 function getComplaintDetails(id)
 {
	
	 $.ajax({
            url: base_url + "admin/ind_complaint/getComplaintDetailsById",
            type: "POST",
            data: {id:id,  csrf_dtcm_token:csrf_token },
          
            success: function (data) {
				console.log("in method");
			$("#complaint-details-container").html(data);
			$("#complaintDetailsModal").modal("show");
			

			},
            error: function () {
			
            }
        });
        
        
 }






