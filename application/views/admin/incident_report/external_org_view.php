
<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_external_org')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">

                          <a href="<?php echo base_url()?>admin/external_organization/add_organization/" class="btn btn-primary  pull-right"><?php echo lang('label_ext_add')?></a>
                <br clear="all">

                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body" id="listing_container">
                          <div class="dataTable_wrapper company_listing" id="incident_listing">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_ext_name')?></th>
                                          <th><?php echo lang('label_ext_name_arabic')?></th>
                                          <th><?php echo lang('label_ext_email')?></th>


                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $k=>$value)
                                     {
                                     ?>
                                      <tr class="odd gradeX">
                                            <td><?php echo $value["org_name"]?></td>
                                            <td><?php echo $value["org_name_arabic"]?></td>
                                            <td><?php echo $value["org_email"]?></td>

                                         <td>
                                             <a href="#"  data-id="<?php echo $value['ID']?>" data-type="ext_org" class="btn btn-outline btn-danger delete_btn no-border" title="Remove">
                                                 <i class="fa fa-times"></i> </a>

                                             <a href="<?php echo base_url()?>admin/external_organization/edit/<?php echo $value['ID']?>" class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a>

                                         </td>


                                        </td>
                                           </tr>
                                      <?php
                                     }
                                    ?>
                                  </tbody>
                              </table>
                          </div>
                          <div class="row"><div class="col-sm-12">
                                  <?php   if($to_no > 0){
                                  ?>
                                  <div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing <?php echo $start_no;?> to <?php echo $to_no;?> of <?php echo $total_no;?> records</div></div>
                              <?php } ?>
                              <div class="col-sm-12">

                                  <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                                          <?php
                                          echo $links;
                                          ?>
                                      </div></div></div>



                  </div>
                  <!-- /.panel -->
              </div>
              <!-- /.col-lg-12 -->
          </div>

      </div>
      <!-- /#page-wrapper -->

  </div>




    <script>
        var incidentID = "";
        var incidentObj = "";
    $(document).ready(function() {

         $(function(){
             $('body').on('click','ul.pagination>li>a',function(e){
                e.preventDefault();  // prevent default behaviour for anchor tag
                var Pagination_url = $(this).attr('href'); // getting href of <a> tag

                if(!$(this).parent().hasClass("active")) {
                   // var formdata = $("#incident_form").serialize();
                    $.ajax({
                        url: Pagination_url,
                        type: 'POST',
                        data: { csrf_dtcm_token: csrf_token,},
                        success: function (data) {

                            $('#listing_container').html(data);



                        }
                    });
                }
            });


        });

  })



</script>

