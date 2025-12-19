<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header">Violations</h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->

          <div class="row">
              <div class="col-lg-12">
                  <div class="panel panel-default">
                      <div class="panel-heading">
                         Evidance
                      </div>
                      <!-- /.panel-heading -->
                      <div class="panel-body">
                          <div class="dataTable_wrapper">
                              <table class="table table-striped table-bordered table-hover record_tbl" >
                                  <tbody>
                                     <?php
                                     foreach($data as $value)
                                     {
                                     ?>
                                         <tr class="odd gradeX">
                                             <td>
                                                 <?php if($value['media_type']=='image'){
                                                 ?>
                                                     <a href="#" class="pop" data-src="<?php echo $value['media_path']?>">
                                                        <img src="<?php echo base_url()?>uploads/thumbnail/100X100<?php echo $value['media_path']?>" width="50" height="50"></a>
                                                    <?php
                                                 }
                                                 else{
                                                    ?>
                                                     <audio controls>
                                                       <source src="<?php echo base_url();?>uploads/<?php echo $value['media_path']?>"  type="audio/ogg">
                                                       <source src="<?php echo base_url();?>uploads/<?php echo $value['media_path']?>" type="audio/mpeg">
                                                     </audio>

                                                 <?php
                                                 }?>
                                             </td>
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

    <div class="modal fade" id="pixModel" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
          <div class="modal-content">
              <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h4 class="modal-title">Media Picture</h4>
              </div>
              <div  class="modal-body"><img src="" id="imagepreview"  width="569"></div>
          </div>
          <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
  </div>
<!-- /.modal -->

<script>
    $(document).ready(function () {
        $(".pop").on("click", function () {
            var src = $(this).data('src');
            var img_url = "<?php echo base_url()?>uploads/" + src + "";
            $('#imagepreview').attr('src', img_url); // here asign the image to the modal when the user click the enlarge link
            $('#pixModel').modal('show'); // imagemodal is the id attribute assigned to the bootstrap modal, then i use the show function
        });
    })

</script>

