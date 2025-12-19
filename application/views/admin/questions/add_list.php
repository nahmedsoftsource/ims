<div id="wrapper">

    <!-- Navigation -->
    <?php echo $left_navigation; ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo lang('label_il_add')?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <div class="row">
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <?php echo lang('label_il_add')?>
                    </div>
                    <br clear="all">

                    <div class="row clearfix">
                        <div class="col-md-12 column">

                            <?php
                                if ($this->session->flashdata("success") !== FALSE) {

                                    $id = $this->session->flashdata("id")
                                    ?>
                                    <div class="col-sm-2"></div>
                                    <div  class="alert alert-success col-lg-6"><?php echo $this->session->flashdata("success");?>.
                                        <a href="<?php echo base_url()?>admin/question/add_question/<?php echo $id?>">click</a> here to add checklist

                                    </div>
                                    <br clear="all"/>
                                <?php
                                }

                                if (isset($response) && $response == "error") {
                                    ?>
                                    <div class="col-sm-2"></div>
                                    <div class= 'alert alert-danger col-lg-6' ><?php echo $msg ;?> </div>
                                    <br clear="all">
                                    <?php
                            }
                                ?>

                            <form role="form" id="list_form"  class="form-horizontal" method="post" action="<?php echo base_url()?>admin/question/add_list">

                                <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
                                <div class="form-group form_listing">

                                    <div class="form-group ">
                                      <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_il_com_cat')?></label>
                                      <div class="col-sm-4 ">
                                      <select name="category_id" id="category_id" class="form-control ">
                                          <option value=""><?php echo lang('label_il_select_cat')?></option>
                                          <?php
                                          foreach($company_types as $type)
                                          {
                                           ?>
                                              <option value="<?php echo $type['id']?>" <?php if($data['category_id']==$type['id']){ echo "selected";}?>><?php echo $type['type_name']?> </option>
                                          <?php
                                          }
                                          ?>

                                      </select>
                                      </div>
                                  </div>

                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"><?php echo lang('label_il_title')?></label>
                                        <div class="col-sm-4">
                                            <input type="text"  autocomplete="off"  class="form-control" name="list_title" id="list_title" value="<?php  if(isset($data['list_title'])){ echo $data['list_title']; }?>">
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label class="col-sm-4 control-label" for="form_type"></label>
                                        <div class="col-sm-2">
                                            <input type="submit" class="btn btn-primary "
                                                   name="" id="save" value="<?php echo lang('label_il_add')?>">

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
<script type="text/javascript">
$(document).ready(function() {
    // Generate a simple captcha


    $('#list_form').formValidation({
        message: 'This value is not valid',
        icon: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {
            list_title: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'The Title is required'
                    }
                }
            },
            category_id: {
                row: '.col-sm-4',
                validators: {
                    notEmpty: {
                        message: 'The Category is required'
                    }
                }
            }
        }
    });
});
</script>


