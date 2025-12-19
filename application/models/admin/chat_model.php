<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Chat_model extends Sql_model
{
    function __construct()
    {
        parent::__construct();
    }

    function getChatHistoryByInspectorID($parameters = array()){

        $sql =  "SELECT
          cr.*
        FROM
          chat_room cr
        WHERE
        ((cr.senderID =  ".$parameters["inspectorID"]." AND cr.receiverID =  ".$parameters["admin_id"].") or (cr.senderID =  ".$parameters["admin_id"]." AND cr.receiverID =  ".$parameters["inspectorID"].") )
        and 
        ((cr.senderType = '".$parameters["type"]."' AND cr.receiverType = 'inspector') OR (cr.senderType = 'inspector' AND cr.receiverType = '".$parameters["type"]."')) ORDER BY id DESC  offset ".$parameters["start"]." rows fetch next ".$parameters["limit"]." rows only";
        return $this->runQuery($sql);
    }


    function countChatRecord($parameters = array()){

        $total_records = 0;
        $sql = "SELECT
          COUNT(cr.id) AS 'total_record'
        FROM
          chat_room cr
        WHERE
        ((cr.senderID =  ".$parameters["inspectorID"]." AND cr.receiverID =  ".$parameters["admin_id"].") or (cr.senderID =  ".$parameters["admin_id"]." AND cr.receiverID =  ".$parameters["inspectorID"].") )
        and 
        ((cr.senderType = '".$parameters["type"]."' AND cr.receiverType = 'inspector') OR (cr.senderType = 'inspector' AND cr.receiverType = '".$parameters["type"]."'))";
        $data = $this->runQuery($sql, true);

        if(is_array($data) && isset($data["total_record"]) && $data["total_record"] > 0){
            $total_records = $data["total_record"];
        }

        return $total_records;
    }

    function getUnreadMessagesForAdmin($parameters = array()){

        $sql = "SELECT
            count(cr.id) as 'total_unread' , cr.senderID 
            from chat_room cr 
            
            WHERE cr.receiverID  = ".$parameters["id"]." AND cr.receiverType = '".$parameters["type"]."' and cr.isRead = 0 
            and cr.senderID IS NOT NULL
            group by cr.senderID";

        return $this->runQuery($sql);

    }



}
?>