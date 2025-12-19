var map;
var inspectors = {};
var companies = {};
var infowindow;
var type = "both";
var xhr;
var xhrRadius;
var  drawSearchOverlay = {};
var mapBounds = {};
var rectangle;
var center_pos;
var lineSymbol = {
    path: 'M 0,-1 0,1',
    strokeOpacity: 1,
    scale: 4,
    strokeColor: '#22A7F0'
};

var line = {};
var onWay = {}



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

$(document).ready(function () {

    $('.ins_map_filter').bind('click', function () {

        filterInspectorByShiftAndStatus();
        })

    $('.map-est-address-filter').bind('keyup keypress change', function(){
        var query = $(this).val();
        if($.trim(query)!="")
        {
            searchEstByAddressOnMap(query);
        }
        else{
            getCompaniesBySelectedBounds();
        }
    })



    $('#datetimepicker8').datetimepicker({ format: 'YYYY-MM-DD'});
    $('#datetimepicker9').datetimepicker({
        format: 'YYYY-MM-DD',
        useCurrent: false //Important! See issue #1075
    });
    $("#datetimepicker8").on("dp.change", function (e) {
        $('#datetimepicker9').data("DateTimePicker").minDate(e.date);
    });
    /*$("#datetimepicker8").on("dp.change", function (e) {
        $('#datetimepicker9').data("DateTimePicker").maxDate(e.date);
    });*/





    $('.map_range_date').bind('blur', function () {

        var start_date = $('#map_from_date').val();
        var end_date = $('#map_to_date').val();


        if($.trim(start_date)!="" && $.trim(end_date)!="")
        {
            filterInspectorsAndEstablishmentsByDateRange(start_date, end_date);
        }
     })



});

function initMap()
{

    var display_control = false;


    if($('#display-controlls').val()=="yes")
        display_control = true;

     center_pos = {lat: 25.25125725, lng: 55.34432363};
    map = new google.maps.Map(document.getElementById('map'), {
        zoom: 10,
        center: center_pos,

    });



    drawingManager = new google.maps.drawing.DrawingManager({
        drawingMode: null,
        drawingControl: display_control,
        drawingControlOptions: {
            position: google.maps.ControlPosition.TOP_RIGHT,
            drawingModes: [
                 google.maps.drawing.OverlayType.RECTANGLE,
                 google.maps.drawing.OverlayType.CIRCLE,

              ]
        },
        rectangleOptions: {
            editable: true,
            draggable: true,
            fillColor: '#0092DB',
            fillOpacity: 0.4,
            strokeColor: '#0092DB',
            strokeOpacity: 1,
            strokeWeight: 3
        },
        circleOptions: {
            editable: true,
            draggable: true,
            fillColor: '#0092DB',
            fillOpacity: 0.4,
            strokeColor: '#0092DB',
            strokeOpacity: 1,
            strokeWeight: 3
        }
    });
    drawingManager.setMap( map );

    google.maps.event.addListener(drawingManager, 'overlaycomplete', function (event) {
        $('.clear-search').removeClass('hidden');
        // when the overlay is complete, update the html form fields
        drawSearchOverlay = event;
        update_bounds_fields(event);
        rectangle = event.overlay;

        // don't allow the user to draw more than 1 rectangle
        // (disable drawing controls after the first one has been drawn)
        drawingManager.setDrawingMode(null);
        drawingManager.setOptions({
            drawingControl: false
        });

        // The drawn area is editable with mouse so also want to
        // update the html form when the area is edited
        google.maps.event.addListener(event.overlay, 'bounds_changed', function () {
            update_bounds_fields(event);
        });
    });


    //
    infowindow = new google.maps.InfoWindow();


    resize();

    google.maps.event.addDomListener(window, 'resize',
        resize);

    getInspectorMapData();

}


function resize() {

    google.maps.event.trigger(map, 'resize');
    map.setCenter(center_pos);
   // map.fitBounds(path_bounds);
}



function setMarkers(locObj, type, site_lang, today_date) {


    var ins_flag = true;
    var company_flg = true;
    var inspectorIDs = new Array();
    var companyIDs = new Array();
    var onWayInspectors = {};

    if(type=='inspector')
    {
        company_flg =  false;
    }
    else if(type =="company")
    {
        ins_flag =  false;
    }


    if(company_flg)
    {
        //var company_icon = base_url+"images/building.png";

        var company_icon = {
            url: base_url+"images/building.png", // image is 512 x 512
            scaledSize : new google.maps.Size(35, 35)
        };



        $.each(locObj.companies, function (key, loc) {

            var compID = 'comp'+loc.id;
            companyIDs.push(compID);
            if ( loc.latitude !== undefined && loc.longitude !== undefined) {
                //Marker has not yet been made (and there's enough data to create one).


                /* var icon_img = "pin.png";
                 if(loc.status =="Inactive")
                 icon_img = "gray_marker.png";
                 else if(loc.status=="on_way")
                 icon_img = "on_way.png";
                 else if(loc.status=="inspecting")
                 icon_img = "inspecting.png"*/

                if(!companies[compID])
                {

                    loc.marker = new google.maps.Marker({
                        position: new google.maps.LatLng(loc.latitude, loc.longitude),
                        map: map,
                        icon:company_icon
                    });

                    //Attach click listener to marker
                    google.maps.event.addListener(loc.marker, 'click', (function (compID) {

                        return function () {
                            infowindow.setContent((site_lang=="arabic")?companies[compID].company_name_arabic:companies[compID].company_name);
                            infowindow.open(map, companies[compID].marker);
                        }
                    })(compID));

                    //Remember loc in the `locations` so its info can be displayed and so its marker can be deleted.
                    companies[compID] = loc;
                }
                else if(companies[compID] && (companies[compID].latitude !=loc.latitude || companies[compID].longitude!=loc.longitude))
                {

                    companies[compID].marker.setPosition(new google.maps.LatLng(loc.latitude, loc.longitude))
                    $.extend(companies[compID], loc);

                }


            }

        });
        removeExtraPins('company', companyIDs);
    }


    if(ins_flag)
    {

        $.each(locObj.inspectors, function (key, loc) {

            var insID = 'ins'+loc.id;
            inspectorIDs.push(insID);

            if ( loc.latitude !== undefined && loc.longitude !== undefined) {
                //Marker has not yet been made (and there's enough data to create one).




                var icon_img = "pin.png";
                if(loc.status =="Inactive")
                    icon_img = "gray_marker.png";
                else if(loc.status=="on_way")
                    icon_img = "on_way.png";
                else if(loc.status=="inspecting")
                    icon_img = "inspecting.png"




                if(!inspectors[insID])
                {
                    loc.marker = new google.maps.Marker({
                        position: new google.maps.LatLng(loc.latitude, loc.longitude),
                        map: map,
                        icon:base_url+'images/'+icon_img
                    });




                    //Attach click listener to marker
                    google.maps.event.addListener(loc.marker, 'mouseover', (function (insID) {


                      return function () {
                          var lastSeen = (inspectors[insID].last_location_datetime!= null)?inspectors[insID].last_location_datetime:"";

                          var content = inspectors[insID].name;

                          console.log(inspectors[insID]);
                          if(inspectors[insID].on_way)
                          {

                              if(inspectors[insID].on_way.company_name)
                              {
                                  content = inspectors[insID].name+" ( On way to "+inspectors[insID].on_way.company_name+" )";
                              }else if(inspectors[insID].on_way.zone_name)
                              {
                                  content = inspectors[insID].name+" ( On way to "+inspectors[insID].on_way.zone_name+" )";
                              }

                          }
                          else if(inspectors[insID].inspecting)
                          {
                              if(inspectors[insID].inspecting.company_name)
                              {
                                  content = inspectors[insID].name+" ( Inspecting "+inspectors[insID].inspecting.company_name+" )";
                              }else if(inspectors[insID].inspecting.zone_name)
                              {
                                  content = inspectors[insID].name+" ( Inspecting "+inspectors[insID].inspecting.zone_name+" )";
                              }



                          }
                          else if(inspectors[insID].status=="Active")
                          {
                              content = inspectors[insID].name+" (Active)";

                             /* if(site_lang == "arabic")
                              {
                                  var st = " (فعال)"
                                  content =  inspectors[insID].name+st;
                              }*/
                          }
                          else if(inspectors[insID].status=="Inactive")
                          {
                              content = inspectors[insID].name+" (Inactive)";
                          }

                          if(!inspectors[insID].on_way){
                              removeSingleLine(insID, line[insID]);
                          }

                         // console.log(lastSeen);

                            infowindow.setContent(content+"<br> Last Seen: "+lastSeen);
                            infowindow.open(map, inspectors[insID].marker);
                        }
                    })(insID));

                    //Attach click listener to marker
                    google.maps.event.addListener(loc.marker, 'click', (function (insID) {
                      //  console.log(insID);

                      return function () {

                         // var content = inspectors[insID].name;
                          var lastLocation = (inspectors[insID].last_location_datetime!= null)?inspectors[insID].last_location_datetime:"";
                          var content = '<table class="table">' +
                              '<tbody><tr><td style="border-top: none;">Name</td><td style="border-top: none;">'+inspectors[insID].name+'</td></tr>' +
                              '<tr><td>Last Seen</td><td>'+lastLocation+'</td></tr>' +
                              '<tr><td>Today\'s\ Completed Tasks</td><td>'+inspectors[insID].totalTasks+'</td></tr>' +
                              '<tr><td></td><td><a href="'+base_url+'admin/task/results?date='+today_date+'&inspectorID='+inspectors[insID].id+'" class="btn btn-primary pull-right">View Details</a></td></tr></tbody></table>';
                            infowindow.setContent(content);
                            infowindow.open(map, inspectors[insID].marker);
                        }
                    })(insID));



                    loc.marker.addListener('mouseover', function () {


                        if(loc.on_way){

                            if(loc.on_way) {
                                if (!$(".on_way_cls").is(":checked")) {
                                    var source = {lat: parseFloat(loc.latitude), lng: parseFloat(loc.longitude)};
                                    var destination = {
                                        lat: parseFloat(loc.on_way.latitude),
                                        lng: parseFloat(loc.on_way.longitude)
                                    }
                                    //calculateAndDisplayRoute(source, destination);
                                    calculateAndDisplayRoute(insID,  source, destination);
                                }
                            }

                        }



                    });

                    loc.marker.addListener('mouseout', function () {
                       // infowindow.close();
                        if (!$(".on_way_cls").is(":checked")) {
                            removeLine();
                        }
                    });

                    /*google.maps.event.addListener(loc.marker, 'mouseout', (function (key) {
                     infowindow.close();
                     })(key));*/

                    //Remember loc in the `locations` so its info can be displayed and so its marker can be deleted.
                    inspectors[insID] = loc;
                }
                else if(inspectors[insID] && inspectors[insID].status!= loc.status)
                {

                    if(inspectors[insID].status == "on_way")
                    {
                        removeSingleLine(insID, line[insID]);
                    }


                    if(loc.status == "on_way" && loc.on_way ) {
                        if ($(".on_way_cls").is(":checked")) {
                            if(loc.latitude && loc.longitude  ){

                                var locsource = {lat: parseFloat(loc.latitude), lng: parseFloat(loc.longitude)};
                                var locdestination = {
                                    lat: parseFloat(loc.on_way.latitude),
                                    lng: parseFloat(loc.on_way.longitude)
                                }
                                calculateAndDisplayRoute(insID,  locsource, locdestination);
                            }

                        }
                    }


                        inspectors[insID].marker.setMap(null);

                        loc.marker = new google.maps.Marker({
                            position: new google.maps.LatLng(loc.latitude, loc.longitude),
                            map: map,
                            icon:base_url+'images/'+icon_img
                        });

                        //Attach click listener to marker
                        google.maps.event.addListener(loc.marker, 'mouseover', (function (insID) {

                            return function () {

                                var content = loc.name;


                                if (loc.on_way) {
									
                                    if(loc.on_way.company_name){
                                        content = loc.name + " ( On way to " + loc.on_way.company_name + " )";
                                    }else if(loc.on_way.zone_name){
                                        
                                        content = loc.name + " ( On way to " + loc.on_way.zone_name + " )";
                                    }

                                }
                                else if (loc.inspecting) {

                                    if(loc.inspecting.company_name){
                                        content = loc.name + " ( Inspecting " + loc.inspecting.company_name + " )";
                                    }else if(loc.inspecting.zone_name) {
                                        content = loc.name + " ( Inspecting " + loc.inspecting.zone_name + " )";
                                    }

                                }
                                else if(loc.status=="Active")
                                {
                                    content = loc.name+" (Active)";
                                }
                                else if(loc.status=="Inactive")
                                {
                                    content = loc.name+" (Inactive)";
                                }

                                infowindow.setContent(content);
                                infowindow.open(map, inspectors[insID].marker);
                            }
                        })(insID));


                        loc.marker.addListener('mouseover', function () {

                            if(loc.on_way)
                            {
                                var source = {lat:parseFloat(loc.latitude),  lng:parseFloat(loc.longitude)};
                                var destination = {lat:parseFloat(loc.on_way.latitude), lng:parseFloat(loc.on_way.longitude)}
                                calculateAndDisplayRoute(insID, source, destination);
                            }


                        });



                        loc.marker.addListener('mouseout', function () {
                            if (!$(".on_way_cls").is(":checked")) {
                                removeLine();
                            }
                        });


                    //Attach click listener to marker
                    google.maps.event.addListener(loc.marker, 'click', (function (insID) {
                        //  console.log(insID);

                        return function () {

                            // var content = inspectors[insID].name;
                            var lastLocation = (inspectors[insID].last_location_datetime!= null)?inspectors[insID].last_location_datetime:"";
                            var content = '<table class="table">' +
                                '<tbody><tr><td style="border-top: none;">Name</td><td style="border-top: none;">'+inspectors[insID].name+'</td></tr>' +
                                '<tr><td>Last Seen</td><td>'+lastLocation+'</td></tr>' +
                                '<tr><td>Today\'s\ Completed Tasks</td><td>'+inspectors[insID].totalTasks+'</td></tr>' +
                                '<tr><td></td><td><a href="'+base_url+'admin/task/results?date='+today_date+'&inspectorID='+inspectors[insID].id+'" class="btn btn-primary pull-right">View Details</a></td></tr></tbody></table>';
                            infowindow.setContent(content);
                            infowindow.open(map, inspectors[insID].marker);
                        }
                    })(insID));






                    /* if(loc.status == "on_way")
                     {
                         if(loc.on_way)
                         {
                             var source = {lat:parseFloat(loc.latitude),  lng:parseFloat(loc.longitude)};
                             var destination = {lat:parseFloat(loc.on_way.latitude), lng:parseFloat(loc.on_way.longitude)}
                             calculateAndDisplayRoute(source, destination);
                         }
                     }*/

                    inspectors[insID] = loc;
                    // $.extend(inspectors[insID], loc);
                }
                else if(inspectors[insID] && (inspectors[insID].latitude !=loc.latitude || inspectors[insID].longitude!=loc.longitude))
                {
                     inspectors[insID].marker.setPosition(new google.maps.LatLng(loc.latitude, loc.longitude)) //setPosition(new google.maps.LatLng(loc.lat, loc.lng));
                    $.extend(inspectors[insID], loc);


                }


            }

        });

      //  console.log(onWay);
    //    console.log(onWayInspectors);

        removeExtraPins('inspector', inspectorIDs);
    }




}

function removePinsFromMap(type)
{


    if(type=="both")
    {
        $.each(inspectors, function(key, value){
            var insID = 'ins'+value.id;

            if (inspectors[insID].marker) {
                inspectors[insID].marker.setMap(null);
            }
            delete inspectors[insID];
        })

        $.each(companies, function(key, value){
            var compID = 'comp'+value.id;
            if (companies[compID].marker) {
                companies[compID].marker.setMap(null);
            }
            delete companies[compID];
        })

        companies = {};
        inspectors = {};
    }
    else if(type=="inspector")
    {
        $.each(inspectors, function(key, value){
            var insID = 'ins'+value.id;
            if (inspectors[insID].marker) {
                inspectors[insID].marker.setMap(null);
            }
            delete inspectors[insID];
        })
        inspectors = {};
    }
    else
    {
        $.each(companies, function(key, value){
            var compID = 'comp'+value.id;
            if (companies[compID].marker) {
                companies[compID].marker.setMap(null);
            }
            delete companies[compID];
        })
        companies = {};

    }
}

function removeExtraPins(type, IDs)
{

    if(type=="company")
    {
        $.each(companies, function(key, value){
            var compID = 'comp'+value.id;

            if(!checkIfPresent(compID, IDs))
            {
                if (companies[compID].marker) {
                    companies[compID].marker.setMap(null);
                }
                delete companies[compID];
            }
         })
    }else if(type=="inspector")
    {
        $.each(inspectors, function(key, value){
            var insID = 'ins'+value.id;

            if(!checkIfPresent(insID, IDs))
            {
                if (inspectors[insID].marker) {
                    inspectors[insID].marker.setMap(null);
                }
                delete inspectors[insID];
            }
         })
    }
}

function checkIfPresent(ID, IDs)
{
    for(var a = 0; a < IDs.length; a++)
    {
        if(IDs[a] == ID)
        {
            return true;
        }
    }
    return false;
}

function calculateAndDisplayRoute(insID, source, destination) {
    
    var flightPlanCoordinates = [source,destination];
    var flightPath = new google.maps.Polyline({
        path: flightPlanCoordinates,
        strokeOpacity: 0,
        icons: [{
            icon: lineSymbol,
            offset: '0',
            repeat: '20px'
        }]


    });

    flightPath.setMap(map);

    line[insID] = flightPath;


}

function removeLine() {

    //console.log(line)
    $.each(line, function (ind, polyline) {

        if(typeof(polyline) !="undefined")
        {
            polyline.setMap(null);
        }

    })

    line = {};


}

function removeSingleLine(insID, polyline)
{
    //console.log("yes");
    if(typeof(polyline) !="undefined"){
        polyline.setMap(null);
        delete line[insID];
    }

}

function getInspectorMapData()
{

    var shift_ids = "";
    var status = "";

    $('.ins_map_shift').each(function(){
        if($(this).is(":checked"))
        {
            shift_ids+=$(this).val()+",";
        }
    })

    $('.ins_map_status').each(function(){
        if($(this).is(":checked"))
        {
            status+=$(this).val()+",";
        }
    })

    if(shift_ids!="" && status!="")
    {
        shift_ids = shift_ids.substring(0, shift_ids.length - 1);
        status = status.substring(0, status.length - 1);
    }





    if(type!='none')
    {
        if(xhr && xhr.readyState != 4){
            xhr.abort();
        }


        xhr = $.ajax({
            type: 'POST',
            data:{'type':type, 'selected_status':status, 'selected_shift':shift_ids, csrf_dtcm_token:csrf_token},
            dataType:'JSON',
            url: base_url + "admin/map/getInspectorMapData/",
            success: function (data) {
                if (data.response == "success") {
                    setMarkers(data.data, type, data.site_lang, data.today_date);

                    setTimeout(function () {
                        getInspectorMapData();
                    }, 1000);
                }

            },
            error: function (e) {
                // Error
            }
        });
    }


}


function getCompaniesBySelectedBounds()
{

    var start_date = $('#map_from_date').val();
    var end_date = $('#map_to_date').val();


    if($.trim(start_date)!="" && $.trim(end_date)!="")
    {
        filterInspectorsAndEstablishmentsByDateRange(start_date, end_date);
    }
    else
    {
        $('.company-main-select-box').attr('checked', false);
        var categoryID = $('#category_id').val();

        if(xhrRadius && xhrRadius.readyState != 4){
            xhrRadius.abort();
        }

        xhrRadius=  $.ajax({
            type: 'POST',
            data: {'mapBounds': mapBounds, 'categoryID':categoryID, csrf_dtcm_token:csrf_token},
            dataType: 'JSON',
            url: base_url + "admin/map/searchCompaniesByMapBound/",
            success: function (data) {
                if (data.response == "success") {
                    $('.company-main-select-box').parent().removeClass("hidden");
                    renderFilteredCEstablishments(data.data, data.site_lang);
                }else{
                    $('.company-main-select-box').parent().addClass("hidden");
                    $('.companies-listing').html('');
                }
            },
            error: function (e) {
                // Error
            }
        });
        
    }


}

function deleteSelectedShape() {

    $('.clear-search').addClass('hidden');
    $('.map_range_date').val("");
    if ( drawSearchOverlay.hasOwnProperty( 'overlay' ) ) {
       drawSearchOverlay.overlay.setMap( null );
        drawSearchOverlay = {};
        drawingManager.setDrawingMode( null );
        drawingManager.setOptions({
            drawingControl: true
        });
        mapBounds = {};


    }
    getCompaniesBySelectedBounds();
    filterInspectorByShiftAndStatus();


}


function update_bounds_fields(event) {

    var southWestLatitude =  event.overlay.getBounds().getNorthEast().lat();
    var southWestLongitude = event.overlay.getBounds().getSouthWest().lng();
    var southEastLatitude = event.overlay.getBounds().getSouthWest().lat();
    var southEastLongitude = event.overlay.getBounds().getNorthEast().lng();

    mapBounds = {'swLat':southWestLatitude, 'seLat':southEastLatitude, 'swLong':southWestLongitude, 'seLong':southEastLongitude};
    getCompaniesBySelectedBounds()
}


//search inspector by shift

function  filterInspectorByShiftAndStatus()
{
    $(".ins-main-clear-box").addClass("hidden");

    var start_date = $('#map_from_date').val();
    var end_date = $('#map_to_date').val();


    if($.trim(start_date)!="" && $.trim(end_date)!="")
    {
        filterInspectorsAndEstablishmentsByDateRange(start_date, end_date);
    }
    else
    {

        var shift_ids = "";
        var status = "";


        $('.ins_map_shift').each(function(){
            if($(this).is(":checked"))
            {
                shift_ids+=$(this).val()+",";
            }
        })

        $('.ins_map_status').each(function(){
            if($(this).is(":checked"))
            {
                status+=$(this).val()+",";
            }
        })

        if(shift_ids!="" && status!="")
        {
            shift_ids = shift_ids.substring(0, shift_ids.length - 1);
            status = status.substring(0, status.length - 1);

            $('.inspector-main-select-box').attr('checked', false);

            $.ajax({
                url: base_url + "admin/inspector/filterInspectorByShiftAndStatus/",
                type: "POST",
                data: {"shift_ids":shift_ids, 'status':status, csrf_dtcm_token:csrf_token},
                success: function (data) {



                    if(data.response=="success")
                    {
                        $(".ins-selt-box").removeClass("hidden");
                        $('.inspector-main-select-box').parent().removeClass("hidden");
                        var content = "";
                        $.each(data.data, function(index, value){
                            content+=' <li draggable="true" class="list-group-item ins-com-dragable  isnpector-listing-style" ' +
                                'data-id="'+value.id+'" data-type="inspector" data-title="'+value.first_name+'"><label>' +
                                '<input type="checkbox"  value="'+value.id+'" data-title="'+value.first_name+'" ' +
                                'class="inspector-select-box" > '+value.first_name+'</label></li>'
                        })

                        //$('.inspector-listing').attr("data-liffect","slideTop" );
                        $('.inspector-listing').html(content)


                        $('.inspector-listing').scrollTop(0);

                        /* $("ul[data-liffect] li").each(function (i) {
                         $(this).attr("style", "-webkit-animation-delay:" + i * 100 + "ms;"
                         + "-moz-animation-delay:" + i * 100 + "ms;"
                         + "-o-animation-delay:" + i * 100 + "ms;"
                         + "animation-delay:" + i * 100 + "ms;");
                         if (i == $("ul[data-liffect] li").size() -1) {
                         $("ul[data-liffect]").addClass("play")
                         }
                         });*/


                        var cols = document.querySelectorAll('.ins-com-dragable');
                        [].forEach.call(cols, function (col) {
                            col.addEventListener('dragstart', handleDragStart, false);
                            col.addEventListener('dragenter', handleDragEnter, false)
                            col.addEventListener('dragover', handleDragOver, false);
                            col.addEventListener('dragleave', handleDragLeave, false);
                            col.addEventListener('drop', handleDrop, false);
                            col.addEventListener('dragend', handleDragEnd, false);
                        });


                        $(".inspector-select-box").bind("click", function () {
                            if($('.inspector-select-box:checked').length > 0)
                            {
                                $('.ins-main-clear-box').removeClass("hidden");
                            }else{
                                $(".ins-main-clear-box").addClass("hidden");
                            }

                        })

                    }
                    else
                    {
                        $('.inspector-listing').html("");
                        $(".ins-selt-box").addClass("hidden");
                    }
                },
                error: function () {
                }
            });


        }else{
            $('.inspector-main-select-box').parent().addClass("hidden");
            $('.inspector-listing').html('');
        }


    }


}


function   searchEstByAddressOnMap(query)
{
    $('.company-main-select-box').attr('checked', false);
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
                $('.company-main-select-box').parent().removeClass("hidden");
                renderFilteredCEstablishments(data.data, data.site_lang);
            }
            else
            {
                $('.company-main-select-box').parent().addClass("hidden");
               $(".companies-listing").html('');
            }
        },
        error:function(e){
            // Error
        }
    });



}


//render filtered establishments

function  renderFilteredCEstablishments(data, site_lang)
{
    var content = "";
    $.each(data, function(key, value){

        var company_name = (site_lang == "arabic")? value.company_name_arabic:value.company_name;
        content+='<li class="list-group-item ins-com-dragable company-listing-style"  draggable="true" data-id="'+value.id+'" data-type="company" data-title="'+company_name+'">' +
            '<label><input type="checkbox" class="company-select-box" value="'+value.id+'" data-title="'+company_name+'"> '+company_name+'</label></li>';

        // compDropDownContent+='<option value="'+value.id+'">'+value.company_name+'</option>'
    })

    $('.companies-listing').attr("data-liffect","slideTop" );
    $('.companies-listing').html(content);
    //$(obj).append(compDropDownContent);

    if(content!="")
    {
        $('.companies-listing').data("data-liffect","slideTop" );
        $('.companies-listing').scrollTop(0);

        var cols = document.querySelectorAll('.ins-com-dragable');
        [].forEach.call(cols, function (col) {
            col.addEventListener('dragstart', handleDragStart, false);
            col.addEventListener('dragenter', handleDragEnter, false)
            col.addEventListener('dragover', handleDragOver, false);
            col.addEventListener('dragleave', handleDragLeave, false);
            col.addEventListener('drop', handleDrop, false);
            col.addEventListener('dragend', handleDragEnd, false);
        });

        $("ul[data-liffect] li").each(function (i) {
            $(this).attr("style", "-webkit-animation-delay:" + i * 0 + "ms;"
                + "-moz-animation-delay:" + i * 30 + "ms;"
                + "-o-animation-delay:" + i * 30 + "ms;"
                + "animation-delay:" + i * 30 + "ms;");
            if (i == $("ul[data-liffect] li").length -1) {
                $("ul[data-liffect]").addClass("play")
            }
        });
    }

    $(".company-select-box").bind("click", function () {
        if($('.company-select-box:checked').length > 0)
        {
            $('.clear-selected-est').removeClass("hidden");
        }else{
            $(".clear-selected-est").addClass("hidden");
        }

    })

}

function filterInspectorsAndEstablishmentsByDateRange(start_date, end_date)
{

    var shift_ids = "";
    var status = "";

    $('.ins_map_shift').each(function(){
        if($(this).is(":checked"))
        {
            shift_ids+=$(this).val()+",";
        }
    })

    $('.ins_map_status').each(function(){
        if($(this).is(":checked"))
        {
            status+=$(this).val()+",";
        }
    })

    if(shift_ids!="" && status!="")
    {
        shift_ids = shift_ids.substring(0, shift_ids.length - 1);
        status = status.substring(0, status.length - 1);
    }

    var category_id = $('#category_id').val();
    $('.inspector-main-select-box').attr('checked', false);
    $(".ins-main-clear-box").addClass("hidden");

    waitingDialog.show('please wait..', {dialogSize: 'sm', progressType: 'info'});

    $.ajax({
        type: 'POST',
        data:{'categoryID':category_id,'mapBounds': mapBounds, 'selected_status':status, 'selected_shift':shift_ids, 'start_date':start_date, 'end_date':end_date, csrf_dtcm_token:csrf_token},
        dataType:'JSON',
        url: base_url + "admin/map/filterInspectorsAndEstablishmentsByDateRange/",
        success: function (data) {
            if (data.response == "success") {

                $('.clear-search').removeClass("hidden");
                $('.inspector-main-select-box').parent().removeClass("hidden");
                $('.company-main-select-box').parent().removeClass("hidden");

                if(data.data.inspectors)
                {


                    var content = "";
                    $.each(data.data.inspectors, function(index, value){
                        var draggable = 'draggable="true"';
                        var enabledCheck = '<input type="checkbox"  value="'+value.id+'" data-title="'+value.first_name+'" class="inspector-select-box" >';
                        var inactiveClass = ''
                        if(value.is_inactive =="yes" ){

                            draggable = '';
                            inactiveClass = 'ins_inactive_class';
                            enabledCheck = '';
                        }


                        content+=' <li  '+draggable+' class="list-group-item ins-com-dragable  isnpector-listing-style '+inactiveClass+'" ' +
                            'data-id="'+value.id+'" data-type="inspector" data-title="'+value.first_name+'"><label>' +enabledCheck+' '+value.first_name+'  '+value.tasks.completed+'/'+value.tasks.notstarted+'</label></li>'
                    })

                    //$('.inspector-listing').attr("data-liffect","slideTop" );
                    if(content!=""){
                        $('.inspector-listing').html(content)
                        $(".ins-selt-box").removeClass("hidden");


                        $('.inspector-listing').scrollTop(0);
                     }else{
                        $('.inspector-listing').html("")
                        $(".ins-selt-box").addClass("hidden");
                    }

                   }else{
                    $(".ins-selt-box").addClass("hidden");
                }

                if(data.data.establishments)
                {
                   var estContent = "";
                    $.each(data.data.establishments, function(key, value){

                        var draggable = 'draggable="true"';
                        var enabledCheck = '<input type="checkbox"   class="company-select-box" value="'+value.id+'" data-title="'+value.company_name+'">';
                        var inactiveClass = ''
                        if(parseInt(value.tasks.notstarted) > 0){
                            draggable = '';
                            inactiveClass = 'ins_inactive_class';
                            enabledCheck = '';
                        }



                        estContent+='<li class="list-group-item ins-com-dragable company-listing-style '+inactiveClass+'"  '+draggable+' data-id="'+value.id+'" data-type="company" data-title="'+value.company_name+'">' +
                            '<label>'+enabledCheck+' '+value.company_name+'</label></li>';
                    })

                    $('.companies-listing').html(estContent);


                }

                var cols = document.querySelectorAll('.ins-com-dragable');
                [].forEach.call(cols, function (col) {
                    col.addEventListener('dragstart', handleDragStart, false);
                    col.addEventListener('dragenter', handleDragEnter, false)
                    col.addEventListener('dragover', handleDragOver, false);
                    col.addEventListener('dragleave', handleDragLeave, false);
                    col.addEventListener('drop', handleDrop, false);
                    col.addEventListener('dragend', handleDragEnd, false);
                });

                $(".company-select-box").bind("click", function () {
                    if($('.company-select-box:checked').length > 0)
                    {
                        $('.clear-selected-est').removeClass("hidden");
                    }else{
                        $(".clear-selected-est").addClass("hidden");
                    }

                })

                $(".inspector-select-box").bind("click", function () {
                    if($('.inspector-select-box:checked').length > 0)
                    {
                        $('.ins-main-clear-box').removeClass("hidden");
                    }else{
                        $(".ins-main-clear-box").addClass("hidden");
                    }

                })

                setTimeout(function () {
                    waitingDialog.hide();
                }, 1000);


            }

        },
        error: function (e) {
            // Error
        }
    });


}

function showOnWaylines()
{

    $.each(inspectors, function (key, loc) {



        if ( loc.latitude !== undefined && loc.longitude !== undefined) {

            var insID = 'ins'+loc.id;
            //Marker has not yet been made (and there's enough data to create one).

                if(loc.on_way)
                {
                    var source = {lat:parseFloat(loc.latitude),  lng:parseFloat(loc.longitude)};
                    var destination = {lat:parseFloat(loc.on_way.latitude), lng:parseFloat(loc.on_way.longitude)}
                    //calculateAndDisplayRoute(source, destination);
                    calculateAndDisplayRoute(insID, source, destination);
                }
          }

    });
}




