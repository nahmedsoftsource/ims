<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_il_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">


                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <thead>
                                      <tr>
                                          <th><?php echo lang('label_il_title')?></th>
                                        <!--  <th><?php /*echo lang('label_il_cat')*/?></th>-->
                                          <th><?php echo lang('label_il_total_q')?></th>
                                          <th><?php echo lang('color_code')?></th>
                                          <th><?php echo lang('label_action')?></th>
                                      </tr>
                                  </thead>
                                  <tbody>
                                     <?php
                                     foreach($data as $list)
                                     {
                                         $colorCode = "";
                                         
                                         if(isset($list["colorCode"]) && $list["colorCode"]!= "")
                                         {
                                             $colorCode = "color:".$list["colorCode"];
                                         }
                                     ?>
                                      <tr class="odd gradeX">
                                          <td style="<?php echo $colorCode?>"><?php echo $list['list_title']?></td>
                                         <!-- <td><?php /*echo $list['type_name']*/?></td>-->
                                          <td><?php echo $list['questions_count']?></td>
                                          <td><?php echo $list['colorCode']?></td>
                                         <!-- <td><?php /*echo $list['assigned_inspector']*/?></td>-->
                                         <td>
                                             <!--<a href="<?php /*echo base_url()*/?>admin/question/add_question/<?php /*echo $list['id']*/?>" class="btn btn-outline  btn-primary no-border" title="Add Questions"><i class="fa fa-plus"></i></a>
                                             --><a href="<?php echo base_url()?>admin/question/view_list_questions/<?php echo $list['id']?>"  data-id="<?php echo $list['id']?>"  class="btn btn-outline btn-success no-border" title="View Questions"><i class="fa fa-eye"></i></a>
                                             <!--<a href="#"  data-id="<?php /*echo $list['id']*/?>" data-type="qlist" class="btn btn-outline btn-danger delete_btn no-border" title="Remove">
                                                 <i class="fa fa-times"></i> </a>
                                             <a href="<?php /*echo base_url()*/?>admin/question/edit_list/<?php /*echo $list['id']*/?>" class="btn btn-outline btn-info no-border" title="Edit"><i class="fa fa-edit"></i></a></td>
                                    -->  
                                    <a href="#" data-code="<?php echo $list["colorCode"]?>" data-id="<?php echo $list["id"]?>" class="btn btn-outline btn-info no-border update-color-code-btn" title="Edit Color Code"><i class="fa fa-edit"></i></a>
                                    </tr>
                                      <?php
                                     }
                                    ?>
                                  </tbody>
                              </table>
                          </div>

                          <div class="row"><div class="col-sm-12">
                                  <!--<div class="dataTables_info" id="dataTables-example_info" role="status" aria-live="polite">Showing 51 to 57 of 57 entries</div></div>-->
                              <div class="col-sm-12">
                                  <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                                      <?php
                                    //  echo $links;
                                      ?>
                                     </div></div></div>

                          <!-- /.table-responsive -->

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

</div>


<div class="modal " id="updateColorCodeModal" tabindex="-1" aria-labelledby="myModalLabel" aria-modal="true" role="dialog" >
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                    <h4 class="modal-title">Update Checklist Color Code</h4>
                </div>
                <div class="modal-body ">

					
                    <form role="form" id="hos_assign_form" name="hos_assign_form" class="form-horizontal" method="post">
                        <div class="form-group">
                            <label class="col-sm-4 control-label" for="form_type">Color Code (Hexa)</label>
                            <div class="col-sm-8">
                               <input type="text" class="form-control"  id="currentColorCode" value="">
                                <input type="hidden" id="currentChecklistId" value="">

                            </div>
                        </div>

                        <div class="form-group ">
                            <label class="col-sm-10 control-label" for="form_type"></label>

                            <div class="col-sm-2">
                                <a href="#" class="btn btn-info update-hexa-code-btn">Update</a>
                                <span class="glyphicon glyphicon-refresh glyphicon-refresh-animate hidden spin color-code-loader"></span>
                            </div>
                        </div>

                    </form>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <script>
    $(document).ready(function(){
    	$(".update-color-code-btn").bind("click", function(){
    		 var id = $(this).data("id");
    		 var code = $(this).data("code");
    		 $("#currentChecklistId").val(id);
    		 $("#currentColorCode").val(code);
    		 
    		 $("#updateColorCodeModal").modal("show");
    	});
    	
    	$(".update-hexa-code-btn").bind("click", function(){
    		if($.trim($("#currentColorCode").val())!= "")
    		{
    			updateChecklistColorCode();
    		}
    	});
    });
    </script>
    