<table class="table table-striped table-bordered table-hover record_tbl " >
    <thead>
        <tr>
            <th><?php echo lang('label_ins_name')?></th>
            <th><?php echo lang('label_ins_job')?></th>
        <!--    <th><?php /*echo lang('label_ins_dept')*/?></th>-->
            <th><?php echo lang('label_ins_hos')?></th>
            <th><?php echo lang('label_ins_pic')?></th>
            <th><?php echo lang('label_action')?></th>
        </tr>
    </thead>
    <tbody>
       <?php
       foreach($data as $inspector)
       {
       ?>
           <tr class="odd gradeX">
         <td><a href="<?php echo base_url()?>admin/inspector/inspector_details/<?php echo $inspector['id']?>"> <?php echo $inspector['name']?></a></td>
         <td><?php echo $inspector['job']?></td>
     <!--    <td><?php /*echo $inspector['department']*/?></td>-->
         <td><?php echo $inspector['hos_name']?></td>
         <td style="text-align: center"><?php  if(isset($inspector['picture']) && $inspector['picture']!=""){ ?>
             <a href="#" class="pop" data-src="<?php echo $inspector['picture']?>">
                 <img src="<?php echo base_url()?>uploads/thumbnail/100X100<?php echo  $inspector['picture'];?>" width="50" height="50"></a>
             <?php } ?></td>
         <td>

             <a href="#" class="btn btn-outline btn-success get_inspector_detail_btn" data-id="<?php echo $inspector['id']?>" ><?php echo lang('label_detail')?> </a>

             <a href="#" class="btn btn-primary show_map"   data-lat="<?php echo $inspector['latitude']?>" data-long="<?php echo $inspector['longitude']?>" >
                 <?php echo lang('label_ins_location')?> </a>

             </tr>
        <?php
       }
      ?>
    </tbody>
</table>