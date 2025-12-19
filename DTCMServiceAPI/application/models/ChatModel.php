<?php
class ChatModel extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }


    function getChatHistoryByInspectorID($parameters = array()){

        $sql = "SELECT cr.* FROM chat_room cr 
                 where 
                 ((cr.senderID = ".$parameters["inspectorID"]." AND  cr.receiverID =  ".$parameters["admin_id"]." )  OR (cr.senderID = ".$parameters["admin_id"]." AND  cr.receiverID =  ".$parameters["inspectorID"]."))
                 and ((cr.senderType = 'inspector' AND cr.receiverType = '".$parameters["type"]."') OR (cr.senderType = '".$parameters["type"]."' AND cr.receiverType = 'inspector') )
                 order by cr.id desc  offset ".$parameters["start"]."  rows fetch next ".$parameters["limit"]." rows only";

        return $this->runQuery($sql);
    }



    function countChatRecord($parameters = array()){

        $total_records = 0;
        $sql = "SELECT count(cr.id) as 'total_record'FROM chat_room cr 
                 where 
                 ((cr.senderID = ".$parameters["inspectorID"]." AND  cr.receiverID =  ".$parameters["admin_id"]." )  OR (cr.senderID = ".$parameters["admin_id"]." AND  cr.receiverID =  ".$parameters["inspectorID"]."))
                 and ((cr.senderType = 'inspector' AND cr.receiverType = '".$parameters["type"]."') OR (cr.senderType = '".$parameters["type"]."' AND cr.receiverType = 'inspector') )";

        $data = $this->runQuery($sql, true);

        if(is_array($data) && isset($data["total_record"]) && $data["total_record"] > 0){
            $total_records = $data["total_record"];
        }

        return $total_records;
    }

    function getHOSAndAdminList($inspectorID)
    {
        $hosData = array();
        $adminData = array();
        $sql  = "SELECT admin_id as 'id' , admin_name   as 'name' FROM admin";
        $adminData = $this->runQuery($sql);

        $sql2 = "select hos_id from inspectors where id = ".$inspectorID."";
        $hos = $this->runQuery($sql2, true);

        if(is_array($hos) && isset($hos["hos_id"]) && $hos["hos_id"]!="")
        {
            $sql3 = "SELECT id , full_name as 'name' FROM inspection_hos WHERE id = ".$hos["hos_id"]."";
            $hosData= $this->runQuery($sql3, true);
        }
        return array("admin"=>$adminData, "hos"=>$hosData);
    }

}
?>