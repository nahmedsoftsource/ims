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
               <label class="uk-form-label"><input type="checkbox" name="company" id="company" value="company" checked class="checkbox-inline map_checkbox" ><?php echo lang('label_companies');?></label>
               <label class="uk-form-label"><input type="checkbox" name="inspector" id="inspector" value="inspector" checked class="checkbox-inline map_checkbox"><?php echo lang('label_inspectors');?></label>

            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->

        <div class="row map_container" style="margin-bottom: 20px" >
            <div id="map" style="width:100%; height: 500px"></div>
        </div>





    </div>
    <!-- /#page-wrapper -->

</div>
<!-- /#wrapper -->

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyA5bg7RUiW07kBDupU5ItYyqCAtI5PPvLM&signed_in=true&callback=initMap"
        async defer></script>

<script>
$(document).ready(function(){

         $('.map_checkbox').bind('click', function(){

             if ($('#inspector').is(":checked") && $('#company').is(":checked")) {
                 type = 'both';
                 getInspectorMapData();
             } else if ($('#inspector').is(":checked") && $('#company').is(":checked")==false) {
                 type = 'inspector';
                 removePinsFromMap('company');
                 getInspectorMapData();
             }
             else if ($('#inspector').is(":checked")==false && $('#company').is(":checked")) {
                 type = 'company';
                 removePinsFromMap('inspector');
                 getInspectorMapData();
             }
             else {
                 type = 'none'
                 removePinsFromMap('both');
             }



         })
     })
</script>


