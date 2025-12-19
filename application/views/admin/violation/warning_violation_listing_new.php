<style>
    .violation_class {
        background-color: #f7dcdc !important;
    }

    .warning_class {
        background-color: #f0e1ae !important;
    }

</style

<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_vw_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <div class="col-lg-3">

                              <input class="ajax-company-filter" name="violation_task_company_filter"  id="violation_task_company_filter" placeholder="<?php echo lang('label_t_all_comp')?>">



                         </div>

                    <br clear="all">
                         <?php /*if(is_granted()){*/?><!--<a href="<?php /*echo base_url()*/?>admin/violation/add_violation" class="btn btn-primary  pull-right">Add Violation Code</a>
                          <br clear="all">
                          --><?php /*} */?>
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper violation_filter_tbl">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_vw_ins_name')?></th>
                                          <th><?php echo lang('label_vw_company')?></th>
                                          <th><?php echo lang('label_mv_title')?></th>
                                          <th><?php echo lang('label_vw_amount')?></th>

                                          <th><?php echo lang('label_vw_date')?></th>
                                          <th><?php echo lang('label_vw_evidence')?></th>
                                          <th><?php echo lang('label_detail')?></th>

                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as  $k=>$value)
                                     {
                                         if ($value['type'] == "violation") {
                                             $color_class = "violation_class";
                                         } else {
                                             $color_class = "warning_class";
                                         }
                                     ?>
                                      <tr class="odd gradeX <?php echo $color_class?>">
                                          <td><a href="#"  data-id="<?php echo $value['inspector_id']?>"  class="inspector_details"><?php echo $value['name']?></a></td>
                                          <td><a href="#"  data-id="<?php echo $value['company_id']?>"  class="company_details"><?php echo $value['company_name']?></a></td>
                                          <td><?php if($value['type']=="violation"){ echo $value['violation_name'];  }?></td>
                                          <td><?php if($value['type']=="violation"){ echo $value['first_amount']; } ?></td>

                                          <td><?php echo date('d-m-Y', strtotime($value['entry_datetime']));?></td>
                                          <td> <a href="#"  data-toggle="modal" data-target="#myModal<?php echo $k?>"   class="btn btn-outline btn-success"><?php echo lang('label_vw_view_evidence')?></a>
                                          </td>
                                          <td><a href="<?php echo base_url()?>admin/violation/result/<?php echo $value['list_id']?>/<?php echo $value['task_id']."/".$value['type']?>"   class="btn btn-outline btn-primary"><?php echo lang('label_detail')?></a></td>
                                       </tr>
                                      <?php
                                     }
                                    ?>
                                  </tbody>
                              </table>
                          </div>


                      <!-- /.panel-body -->
                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>
      <!-- /#page-wrapper -->

  </div>


    <?php
    foreach($data as  $key=>$main_value)
    {
      ?>
        <div class="modal " id="myModal<?php echo $key?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                          <h4 class="modal-title"><?php echo lang('label_vw_media')?></h4>
                      </div>
                      <div class="modal-body">
                      <table class="table table-striped table-bordered table-hover " >
                                  <tbody>

                                  <?php
                                  if(isset($main_value['media']) && count($main_value['media'])>0)
                                  {
                                      foreach($main_value['media'] as $media)
                                      {
                                      ?>
                                          <tr class="odd gradeX">
                                              <td>
                                                  <?php if($media['media_type']=='image'){
                                                  ?>
                                                      <a href="#" class="pop" data-src="<?php echo $media['media_path']?>">
                                                      <img src="<?php echo base_url()?>uploads/<?php echo $media['media_path']?>" width="559"></a>
                                                     <?php
                                                  }else if($media['media_type']=='audio'){
                                                     ?>
                                                      <audio controls>
                                                        <source src="<?php echo base_url();?>uploads/<?php echo $media['media_path']?>"  type="audio/ogg">
                                                        <source src="<?php echo base_url();?>uploads/<?php echo $media['media_path']?>" type="audio/mpeg">
                                                      </audio>
                                                <?php
                                                  }?>
                                              </td>
                                          </tr>
                                       <?php
                                      }
                                     ?>
                                  <?php
                                  }
                                  ?>

                                  </tbody>
                              </table>
                          <p><?php echo $main_value['notes']?></p>
                      </div>
                      <div class="modal-footer">
                          <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo lang('label_close')?></button>
                      </div>
                  </div>
                  <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
          </div>
          <!-- /.modal -->
                 <!-- /.modal -->
    <?php
    }
    ?>



      <input type="hidden" name="type" id="type" value="violation">
<style>
    #inspectorModel .modal-dialog, #comapnyModel .modal-dialog{
        width: 65% !important;
    }
</style>

<script>

    $(document).ready(function(){
        $('.ajax-company-filter').select2({
            placeholder: "Select Company",
            allowClear: true,
            ajax: {
                type: 'POST',
                url: base_url + "admin/company/searchCompanyByName/",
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
    })
</script>



