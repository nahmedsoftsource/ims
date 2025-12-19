<table class="table table-striped table-bordered table-hover record_tbl " >
     <thead>
         <tr>
             <th><?php echo lang('label_com_name')?></th>
             <th><?php echo lang('label_com_license')?></th>
             <th><?php echo lang('label_cat_name')?></th>
             <th><?php echo lang('label_com_phone')?></th>
             <th><?php echo lang('label_com_email');?></th>
             <th><?php echo lang('label_com_area')?></th>
         </tr>
     </thead>
     <tbody>
        <?php
        foreach($data as $k=>$value)
        {
        ?>
         <tr class="odd gradeX">
             <td><a href="<?php echo base_url()?>admin/company/company_details/<?php echo $value['id']?>"> <?php echo $value['company_name']?></a></td>
             <td><?php echo $value['license_info']?></td>
             <td><a href="#" data-id="<?php echo $value['type_id']?>" class="filter_category"> <?php echo $value['type_name']?></a></td>
             <td><?php echo $value['landline']?></td>
             <td><?php echo $value['email_address']?></td>
             <td><?php echo $value['area_name']?></td>

              </tr>
         <?php
        }
       ?>
     </tbody>
 </table>