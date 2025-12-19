<style>
    .tooltip.top{
       margin-top: -23px !important;
    }

</style>
<div id="wrapper">

    <?php  echo  $left_navigation;?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_heading_map');?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>

        <div class="row">
            <div class="col-lg-12">
               <label class="uk-form-label"><input type="checkbox" name="company" id="company" value="company" checked class="checkbox-inline map_checkbox" ><?php echo lang('label_inspectors');?></label>
               <label class="uk-form-label"><input type="checkbox" name="inspector" id="inspector" value="inspector" checked class="checkbox-inline map_checkbox"><?php echo lang('label_companies');?></label>

            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->

        <div class="row map_container" style="margin-bottom: 20px" id="general_map" >
            <div id="map" style="width:100%; height: 500px"></div>
        </div>

        <div class="row map_container" style="margin-bottom: 20px; display: none" id="company_map" >
            <div id="map_company" style="width:100%; height: 500px"></div>
        </div>

        <div class="row map_container" style="margin-bottom: 20px; display: none" id="inspector_map" >
            <div id="map_inspector" style="width:100%; height: 500px"></div>
        </div>

        <div class="row map_container" style="margin-bottom: 20px; display: none" id="empty" >
            <div id="map_empty" style="width:100%; height: 500px"></div>
        </div>




    </div>
    <!-- /#page-wrapper -->

</div>
<!-- /#wrapper -->

<script src="http://maps.google.com/maps/api/js?sensor=false" type="text/javascript"></script>
<script type="text/javascript" src="<?php echo base_url();?>/js/infobox.js"></script>
<script>
<?php
$data2 = $data;
$inspectors2 = $inspectors;
?>
    function initMap() {
      var uluru = {lat: 25.2048, lng: 55.2708};
      var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 14,
        center: uluru
      });

        var map2 = new google.maps.Map(document.getElementById('map_company'), {
        zoom: 14,
        center: uluru
      });

        var map3 = new google.maps.Map(document.getElementById('map_inspector'), {
        zoom: 14,
        center: uluru
      });

        var map4 = new google.maps.Map(document.getElementById('map_empty'), {
        zoom: 14,
        center: uluru
      });

        <?php
                if(isset($data) && is_array($data) && count($data) > 0)
                {
                    foreach($data as $key=>$value)
                    {
                    ?>

                    var uluru<?php echo $key?> = {lat: <?php echo $value['latitude']?>, lng: <?php echo $value['longitude']?>};
                    var company_listing= '';

                    <?php
                    if(is_array($value['inspectors']) && count($value['inspectors'])>0)
                    {
                    foreach($value['inspectors'] as $ckey=>$company)
                    {
                    $action  = '<a href="javascript:void(0)" class="btn btn-outline btn-success" onclick="assignTask(this, '.$value['id'].', '.$company['id'].')" >'.lang('label_assign_task').'</a>';

                    if($company['is_task_assigned']==1)
                    {
                        $action  = '<a href="javascript:void(0)" class="btn btn-outline btn-danger" onclick="unassignTask(this, '.$value['id'].', '.$company['id'].')" >'.lang('label_unassign_task').'</a>';
                    }
                    $auditors = '';
                    $auditors .= '<select id="auditor'.$value['id'].'-'.$company['id'].'" class="form-control" ><option value="">'.lang('label_co_inspector').'</option> ';
                    foreach($all_inspectors as $auditor)
                    {
                        $auditors.='<option value="'.$auditor['id'].'">'.$auditor['name'].'</option>';
                    }
                    $auditors .= '</select>';


                    ?>
                    company_listing +='<tr><td><a href="<?php echo base_url()?>admin/inspector/inspector_details/<?php echo $company['id']?>" target="_blank" rel="“noopener" ><?php echo $company['name']?></a></td>'
                        +'<td><?php echo $action;?></td><td><?php echo $auditors?></td></tr>'
                    <?php
                    }
                    }
                    ?>
                    var contentString<?php echo $key?>  = '<div class="panel panel-default">' +
                        '<div class="panel-heading"><?php echo lang('label_ins_listing')?></div>' +
                        '<div class="panel-body">' +
                        '<div class="table-responsive">' +
                        '<table class="table"><thead><tr><th><?php echo lang('label_company_name')?>:</th><td><a href="<?php echo base_url()?>admin/company/company_details/<?php echo $value['id']?>" target="_blank" rel="noopener" ><?php echo $value['company_name']?></a></td></tr>' +
                        '<tr><th colspan="3"><?php echo lang('label_inspectors')?></th>' +
                        '</tr></thead>' +
                        ' <tbody id="ins_<?php echo $value['id']?>">'+company_listing+'<tr><td><?php echo lang('label_area_range')?></td><td colspan="2"><input class="ex1"  type="text" data-lat="<?php echo $value['latitude']?>" data-long="<?php echo $value['longitude']?>" data-id="<?php echo $value['id']?>" data-slider-min="0" data-slider-max="20" data-slider-step="1" data-slider-value="5"/></td></tr></tbody></table></div></div>'


                    var infowindow<?php echo $key?>  = new google.maps.InfoWindow({
                        content: contentString<?php echo $key?>
                    });

                    var marker<?php echo $key?>  = new google.maps.Marker({
                        position: uluru<?php echo $key?> ,
                        map: map,
                        title: '<?php echo $value['name']?>',
                        icon:'<?php echo base_url();?>/images/building.png?id=11'
                    });
                    marker<?php echo $key?> .addListener('click', function() {
                        infowindow<?php echo $key?> .open(map, marker<?php echo $key?> );



                        $('.ex1').slider().on('slide', function(ev){
                            var range = ($(this).val());
                            var id = $(this).data('id');
                            var lat = $(this).data('lat');
                            var long = $(this).data('long');
                            get_inspectors_in_range(range, id, lat, long);
                            //var val = $(ev.value);
                            //  console.log(val[0]);
                        });
                    });

                    // Once the infobox is fully loaded, add your events here



                    <?php
                    }
                }

               ?>
               <?php
            if(isset($inspectors) && is_array($inspectors) && count($inspectors) >0)
            {
                foreach($inspectors as $key=>$value)
                {
                    ?>

                    var ulurui<?php echo $key?> = {lat: <?php echo $value['latitude']?>, lng: <?php echo $value['longitude']?>};
                    var company_listingi = '';

                    <?php
                    if(is_array($value['companies']) && count($value['companies'])>0)
                    {
                    foreach($value['companies'] as $ckey=>$company)
                    {
                    $action = "";
                    $auditors = '';
                    if($value['status']=="Active")
                    {
                        $action  = '<a href="javascript:void(0)" class="btn btn-outline btn-success" onclick="assignTask(this, '.$company['id'].', '.$value['id'].')" >'.lang('label_assign_task').'</a>';
                        if($company['is_task_assigned']==1)
                        {
                            $action  = '<a href="javascript:void(0)" class="btn btn-outline btn-danger" onclick="unassignTask(this, '.$company['id'].', '.$value['id'].')" >'.lang('label_unassign_task').'</a>';
                        }

                        $auditors .= '<select id="auditor'.$value['id'].'-'.$company['id'].'" class="form-control" ><option value="">'.lang('label_co_inspector').'</option> ';
                        foreach($all_inspectors as $auditor)
                        {
                            $auditors.='<option value="'.$auditor['id'].'">'.$auditor['name'].'</option>';
                        }
                        $auditors .= '</select>';

                    }

                    ?>
                    company_listingi += '<tr><td><a href="<?php echo base_url()?>admin/company/company_details/<?php echo $company['id']?>" target="_blank" rel="“noopener"><?php echo $company['company_name']?></a></td>'
                        + '<td><?php echo $action;?><td><?php echo $auditors?></td></tr>'
                    <?php
                    }
                    }
                    ?>
                    var icon = "<?php echo base_url();?>/images/gray_marker.png";

                    <?php

                    $inactive_note = "";
                    if($value['status'] =="Active")
                    {

                    ?>
                    icon = "<?php echo base_url();?>/images/pin.png";
                    <?php
                    }
                    else if($value['status'] =="on_way")
                    { ?>
                    icon = "<?php echo base_url();?>/images/on_way.png";
                    <?php
                    }

                    ?>

                    var contentStringi<?php echo $key?> = '<div class="panel panel-default">' +
                        '<div class="panel-heading"><?php echo lang('label_company_listing')?></div>' +
                        '<div class="panel-body">' +
                        '<div class="table-responsive">' +
                        '<table class="table"><thead><tr><th><?php echo lang('label_inspectors')?></th><td colspan="2"><a href="<?php echo base_url()?>admin/inspector/inspector_details/<?php echo $value['id']?>" target="_blank" rel="“noopener"><?php echo $value['name'];?></a><?php echo $inactive_note?></td></tr>' +
                        '<tr><th colspan="3"><?php echo lang('label_companies')?></th>' +
                        '</tr></thead>' +
                        ' <tbody id="company<?php echo $value['id']?>">' + company_listingi + '<tr><td><?php echo lang('label_area_range')?></td><td colspan="2"><input class="ex1"  type="text" data-lat="<?php echo $value['latitude']?>" data-long="<?php echo $value['longitude']?>" data-id="<?php echo $value['id']?>" data-slider-min="0" data-slider-max="20" data-slider-step="1" data-slider-value="5"/></td></tr></tbody></table></div></div>'


                    var infowindowi<?php echo $key?> = new google.maps.InfoWindow({
                        content: contentStringi<?php echo $key?>
                    });



                    var markeri<?php echo $key?> = new google.maps.Marker({
                        position: ulurui<?php echo $key?>,
                        map: map,
                        title: '<?php echo $value['name'].$inactive_note?>',
                        icon: icon
                    });
                    markeri<?php echo $key?>.addListener('click', function () {
                        infowindowi<?php echo $key?>.open(map, markeri<?php echo $key?>);


                        $('.ex1').slider().on('slide', function (ev) {
                            var range = ($(this).val());
                            var id = $(this).data('id');
                            var lat = $(this).data('lat');
                            var long = $(this).data('long');
                            get_companies_in_range(range, id, lat, long);
                            //var val = $(ev.value);
                            //  console.log(val[0]);
                        });
                    });

                    // Once the infobox is fully loaded, add your events here


            <?php
            }
            }

               ?>

               <!--Company Map-->


               <?php
            if(isset($data2) && is_array($data2) && count($data2) >0)
             {
                foreach($data2 as $key1=>$value1)
                {
                ?>

                var uluru1<?php echo $key1?> = {lat: <?php echo $value1['latitude']?>, lng: <?php echo $value1['longitude']?>};
                var company_listing1 = '';

                <?php
                if(is_array($value1['inspectors']) && count($value1['inspectors'])>0)
                {
                foreach($value1['inspectors'] as $ckey1=>$company1)
                {
                $action1  = '<a href="javascript:void(0)" class="btn btn-outline btn-success" onclick="assignTask(this, '.$value1['id'].', '.$company1['id'].')" >Assign Task</a>';

                if($company1['is_task_assigned']==1)
                {
                    $action1  = '<a href="javascript:void(0)" class="btn btn-outline btn-danger" onclick="unassignTask(this, '.$company1['id'].', '.$company1['id'].')" >Unassign Task</a>';
                }

                $auditors = '';
                $auditors .= '<select id="auditor'.$value1['id'].'-'.$company1['id'].'" class="form-control" ><option value="">'.lang('label_co_inspector').'</option> ';
                foreach($all_inspectors as $auditor)
                {
                    $auditors.='<option value="'.$auditor['id'].'">'.$auditor['name'].'</option>';
                }
                $auditors .= '</select>';

                ?>
                company_listing1 += '<tr><td><a href="<?php echo base_url()?>admin/inspector/inspector_details/<?php echo $company1['id']?>" target="_blank" rel="“noopener"><?php echo $company1['name']?></a></td>'
                    + '<td><?php echo $action1;?></td><td><?php echo $auditors; ?></td></tr>'
                <?php
                }
                }
                ?>
                var contentString1<?php echo $key1?> = '<div class="panel panel-default">' +
                    '<div class="panel-heading">Inspector Listing</div>' +
                    '<div class="panel-body">' +
                    '<div class="table-responsive">' +
                    '<table class="table"><thead><tr><th>Company Name:</th><td><a href="<?php echo base_url()?>admin/company/company_details/<?php echo $value1['id']?>" target="_blank" rel="“noopener"><?php echo $value1['company_name']?></a></td></tr>' +
                    '<tr><th colspan="3">Inspectors</th>' +
                    '</tr></thead>' +
                    ' <tbody id="ins_<?php echo $value1['id']?>">' + company_listing1 + '<tr><td>Area Range(KM)</td><td colspan="2"><input class="ex1"  type="text" data-lat="<?php echo $value['latitude']?>" data-long="<?php echo $value1['longitude']?>" data-id="<?php echo $value1['id']?>" data-slider-min="0" data-slider-max="20" data-slider-step="1" data-slider-value="5"/></td></tr></tbody></table></div></div>'


                var infowindow1<?php echo $key1?> = new google.maps.InfoWindow({
                    content: contentString1<?php echo $key1?>
                });

                var marker1<?php echo $key1?> = new google.maps.Marker({
                    position: uluru1<?php echo $key1?>,
                    map: map2,
                    title: '<?php echo $value1['name']?>',
                    icon: '<?php echo base_url();?>/images/building.png?id=11'
                });
                marker1<?php echo $key1?>.addListener('click', function () {
                    infowindow1<?php echo $key1?>.open(map2, marker1<?php echo $key1?>);


                    $('.ex1').slider().on('slide', function (ev) {
                        var range = ($(this).val());
                        var id = $(this).data('id');
                        var lat = $(this).data('lat');
                        var long = $(this).data('long');
                        get_inspectors_in_range(range, id, lat, long);
                        //var val = $(ev.value);
                        //  console.log(val[0]);
                    });
                });

                // Once the infobox is fully loaded, add your events here


                <?php
                }
            }

               ?>

               <!--inspector map-->

               <?php
            if(isset($inspectors2) && is_array($inspectors2) && count($inspectors2) >0)
            {
                foreach($inspectors2 as $key2=>$value2)
                {
                ?>

                var ulurui2<?php echo $key2?> = {lat: <?php echo $value2['latitude']?>, lng: <?php echo $value2['longitude']?>};
                var company_listingi2 = '';

                <?php
                if(is_array($value2['companies']) && count($value2['companies'])>0)
                {
                foreach($value2['companies'] as $ckey2=>$company2)
                {
                $action2 = "";
                $auditors = '';
                if($value2['status']=="Active")
                {
                    $action2  = '<a href="javascript:void(0)" class="btn btn-outline btn-success" onclick="assignTask(this, '.$company2['id'].', '.$value2['id'].')" >Assign Task</a>';
                    if($company2['is_task_assigned']==1)
                    {
                        $action2  = '<a href="javascript:void(0)" class="btn btn-outline btn-danger" onclick="unassignTask(this, '.$company2['id'].', '.$value2['id'].')" >Unassign Task</a>';
                    }

                    $auditors .= '<select id="auditor'.$value2['id'].'-'.$company2['id'].'" class="form-control" ><option value="">'.lang('label_co_inspector').'</option> ';
                    foreach($all_inspectors as $auditor)
                    {
                        $auditors.='<option value="'.$auditor['id'].'">'.$auditor['name'].'</option>';
                    }
                    $auditors .= '</select>';

                }





                ?>
                company_listingi2 += '<tr><td><a href="<?php echo base_url()?>admin/company/company_details/<?php echo $company2['id']?>" target="_blank" rel="“noopener"><?php echo $company2['company_name']?></a></td>'
                    + '<td><?php echo $action2;?></td><td><?php echo $auditors?></td></tr>'
                <?php
                }
                }
                ?>
                var icon2 = "<?php echo base_url();?>/images/gray_marker.png";
                <?php
                $inactive_note = "";


                if($value2['status']=="Active")
                {

                ?>
                icon2 = "<?php echo base_url();?>/images/pin.png";
                <?php
                } else if($value['status'] =="on_way")
                { ?>
                icon2 = "<?php echo base_url();?>/images/on_way.png";
                <?php
                }

                ?>

                var contentStringi2<?php echo $key2?> = '<div class="panel panel-default">' +
                    '<div class="panel-heading">Companies Listing</div>' +
                    '<div class="panel-body">' +
                    '<div class="table-responsive">' +
                    '<table class="table"><thead><tr><th>Inspector</th><td colspan="2"><a href="<?php echo base_url()?>admin/inspector/inspector_details/<?php echo $value2['id']?>" target="_blank" rel="“noopener"><?php echo $value2['name']?></a><?php echo $inactive_note?></td></tr>' +
                    '<tr><th colspan="3">Companies</th>' +
                    '</tr></thead>' +
                    ' <tbody id="company<?php echo $value2['id']?>">' + company_listingi2 + '<tr><td>Area Range(KM)</td><td colspan="2"><input class="ex1"  type="text" data-lat="<?php echo $value2['latitude']?>" data-long="<?php echo $value2['longitude']?>" data-id="<?php echo $value2['id']?>" data-slider-min="0" data-slider-max="20" data-slider-step="1" data-slider-value="5"/></td></tr></tbody></table></div></div>'


                var infowindowi2<?php echo $key2?> = new google.maps.InfoWindow({
                    content: contentStringi2<?php echo $key2?>
                });


                var markeri2<?php echo $key2?> = new google.maps.Marker({
                    position: ulurui2<?php echo $key2?>,
                    map: map3,
                    title: '<?php echo $value2['name'].$inactive_note?>',
                    icon: icon2
                });
                markeri2<?php echo $key2?>.addListener('click', function () {
                    infowindowi2<?php echo $key2?>.open(map3, markeri2<?php echo $key2?>);


                    $('.ex1').slider().on('slide', function (ev) {
                        var range = ($(this).val());
                        var id = $(this).data('id');
                        var lat = $(this).data('lat');
                        var long = $(this).data('long');
                        get_companies_in_range(range, id, lat, long);
                        //var val = $(ev.value);
                        //  console.log(val[0]);
                    });
                });

                // Once the infobox is fully loaded, add your events here


                <?php
                }
            }

               ?>

        avoid_hash2();

    }
    google.maps.event.addDomListener(window, 'load', initMap);

    $(document).ready(function(){

        $('.map_checkbox').bind('click', function(){
            $('.map_container').hide();
            if ($('#inspector').is(":checked") && $('#company').is(":checked")) {
                $('#general_map').show();

            } else if ($('#inspector').is(":checked") && (!$('#company').is(":checked"))) {
                $('#inspector_map').show();
            }
            else if ((!$('#inspector').is(":checked")) && $('#company').is(":checked")) {
                $('#company_map').show();
            }
            else {
                $('#empty').show();
            }


            initMap();
        })
    })

    function avoid_hash2() {
        $("a[href='#']").click(function (e) {
            e.preventDefault();
        });
    }
</script>


