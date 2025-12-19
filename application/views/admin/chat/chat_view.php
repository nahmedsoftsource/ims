
<style>
    .inspector_container{
        padding-left: 0px !important;
    }
    .graph_container{
        padding-right: 0px !important;
    }
    .ins_list_ul{

    }
    .list-group-item{
        padding: 6px 12px !important;
        margin-bottom: 0px !important;
    }

    .ins_label{
        font-weight: normal !important;
        font-size: 12px !important;
    }
    .select2-container{
        width: 87%;
    }
    .list-group-item{
        cursor: pointer;
    }
    .chat li.left .chat-body {
        margin-left: 5px;
    }
    .chat li.right .chat-body{
        margin-right: 5px;
    }
    .chat li{
        margin-bottom:25px;
    }
    .chat li p{
        margin-bottom:10px;
    }

    .chat-body .header{
        margin-bottom: 5px;
    }

    .bg-blue{
        background-color: #0073b7 !important;
    }

</style>
<div id="wrapper">

      <!-- Navigation -->
    <?php echo $left_navigation; ?>
      <div id="page-wrapper">
          <div class="row">
              <div class="col-lg-12">
                  <h1 class="page-header"><?php echo lang('label_chat_heading')?></h1>
              </div>
              <!-- /.col-lg-12 -->
          </div>
          <!-- /.row -->




          <div class="row ">



              <div class="col-md-9 graph_container">

                  <div class="col-lg-12">
                      <div class="panel panel-default">
                          <div class="panel-heading chat_tital_heading">
                           Chat History
                          </div>
                          <!-- /.panel-heading -->
                          <div class="panel-body">
                              <ul class="chat" style="overflow: auto; min-height: 550px; max-height:600px ">
                              </ul>
                          </div>
                          <div class="panel-footer">
                              <div class="input-group">
                                  <input id="chat_message_txt" name="chat_message_txt" type="text" class="form-control input-sm" placeholder="Type your message here..." />
                                  <span class="input-group-btn">
                            <a href="#" class="btn btn-primary btn-sm send_msg_btn">Send</a>
                                      <input type="hidden" name="selected_inspector" id="selected_inspector" value="">
                                Send</button>
                        </span>
                              </div>
                          </div>
                          <!-- /.panel-body -->
                      </div>
                      <!-- /.panel -->
                  </div>
             </div>
              <div class="col-md-3 inspector_container">

                  <div class="panel panel-default">
                      <div class="panel-heading">
                          <?php echo lang('inspectors_listing')?>
                      </div>
                      <div class="panel-body">


                          <ul class="list-group">
                              <li class="list-group-item" >
                                  <input type='text' class="form-control" id="search_ins_by_name"  value="" placeholder="<?php echo lang('label_com_ins_name')?>"  onkeyup="filter(this)"/>
                              </li>

                          </ul>

                          <ul class="list-group inspector-listing" id="fromList" style="overflow: auto; max-height: 723px ">

                             <?php

                             foreach($data as $value) {
                                 ?>
                                 <li class="list-group-item inspector_listing" data-id="<?php echo $value['id'] ?>">
                                     <a href="#"   data-id="<?php echo $value['id'] ?>" class="ind_inspector"><?php echo $value['first_name'] ?>
                                         <span id="ins<?php echo $value['id'] ?>" class="pull-right badge bg-blue unread_count hidden">31</span>
                                     </a> <br clear="all"></li>
                                 <?php
                             }
                              ?>
                          </ul>
                      </div>
                  </div>

              </div>

          </div>




  </div>

    <script src="<?php echo base_url()?>js/jquery.timeago.js"></script>

  <script>
     $(document).ready(function(){

         $("input#chat_message_txt").keypress(function(event) {
             if (event.which == 13) {
                 event.preventDefault();
                 var chatMsg = $.trim($("#chat_message_txt").val());
                 var inspectorID = $("#selected_inspector").val();
                 if(chatMsg!="" && inspectorID!="")
                 {
                     sendMessageToInspector(inspectorID, chatMsg);
                 }
             }
         });

         $('.inspector-listing').slimScroll({
             height: 'auto'
         });

         getUnreadMessagesForAdmin();
         $(".inspector_listing").click(function () {
             $(".inspector_listing").removeClass("list-group-item-info");
             $(this).addClass("list-group-item-info");
             var id = $(this).data("id");
             $("#selected_inspector").val(id)
             getInspectorChatHistory(id, 0, "new")

         });

         $(".send_msg_btn").click(function () {
             var chatMsg = $.trim($("#chat_message_txt").val());
             var inspectorID = $("#selected_inspector").val();
             if(chatMsg!="" && inspectorID!="")
             {
                sendMessageToInspector(inspectorID, chatMsg);
             }
         })
      })
      function filter(element) {
          var value = $(element).val();
          $("#fromList li").each(function() {
              if ($(this).text().search(new RegExp(value, "i")) > -1) {
                  $(this).show();
              } else {
                  $(this).hide();
              }
          });
      }

  </script>
