<div class="row clearfix">
    <div class="col-md-12 column">

        <div id="assign_msg" style="display: none">
            <div class="col-sm-2"></div>
            <div class="alert col-lg-12 "></div>
            <br clear="all"/>

        </div>
        <form role="form" id="assign_list_form" name="assign_list_form" class="form-horizontal" method="post">
            <?php echo  form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash());  ?>
            <input type="hidden" id="list_id" name="list_id" value="<?php echo $list_data['id'] ?>">

            <div class="form-group">
                <label class="col-sm-4 control-label" for="form_type">Inspector</label>

                <div class="col-sm-8">
                    <select name="inspector[]" id="inspector" class="form-control"
                            multiple="multiple">
                        <?php
                        foreach ($inspectors as $inspector) {
                            ?>
                            <option
                                value="<?php echo $inspector['id'] ?>"><?php echo $inspector['name'] ?> </option>
                        <?php
                        }
                        ?>

                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-4 control-label" for="form_type"></label>

                <div class="col-sm-4">
                    <input type="button" class="btn btn-primary assign_list_btn_new"
                           name="" id="save" value="Assign List">

                </div>
            </div>
        </form>
    </div>
</div>
<div class="panel-body">
    <div class="dataTable_wrapper">
        <table class="table table-striped table-bordered table-hover ins_record_tbl">
            <thead>
            <tr>
                <th>Inspector</th>
                <th>Action</th>
            </tr>
            </thead>
            <tbody>
            <?php
            if (is_array($assigned_data) && count($assigned_data) > 0) {
                foreach ($assigned_data as $list) {
                    ?>
                    <tr>
                        <td><?php echo $list['inspector'] ?></td>
                        <td>
                            <a href="#" data-id="<?php echo $list['id'] ?>" data-type="aslist"
                               class="btn btn-outline btn-danger ext_delete_btn no-border">Remove Inspector</a>

                        </td>
                    </tr>
                <?php
                }
            }
            ?>

            </tbody>
        </table>
    </div>
</div>