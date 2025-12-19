<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');
if (defined('DOMAIN_BASE_URL'))
{
    if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST" && isset($_SERVER["HTTP_ORIGIN"]) && $_SERVER["HTTP_ORIGIN"]!="" && $_SERVER["HTTP_ORIGIN"]!="")
    {
        $url = parse_url($_SERVER["HTTP_ORIGIN"]);
        if(isset($url["host"])  && $url["host"]!=DOMAIN_BASE_URL)
        {
            exit('Access denied');
        }
    }
}

class Chat extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public  function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'chat');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/chat_model');

        $this->load->helper("url");
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');
        $this->_admin_profile['admin_profile'] = $this->_admin_profile;

        $this->_group_id =  $this->_admin_profile["group_id"];

        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");
    }


    function index()
    {

        $insCond = "";
        if($this->_admin_profile["role"] =="hos" && $this->_group_id!="")
        {
            $insCond = " WHERE hos_id = ".$this->_admin_profile["admin_id"]."  AND group_id= ".$this->_group_id."";
        }else{
            $insCond = " WHERE group_id= ".$this->_group_id."";
        }

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->_data['data'] = $this->sql_model->get_table_colums('inspectors', "id, first_name", $insCond." order by first_name");


        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/chat/chat_view', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function getInspectorChatHistoryByID()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"])) ?$this->input->post("id", true):"";
            $start = (isset($_POST["start"]) && $_POST["start"]!="")?$this->input->post("start", true):"";

            if($id!="" && $start!="")
            {
                $parameters = array("inspectorID"=>$id, "start"=>$start, "limit"=>10);

                if($this->_admin_profile['admin_profile']["role"] =="hos")
                {
                    $parameters["admin_id"] = $this->_admin_profile['admin_profile']["id"] ;
                    $parameters["type"] = "hos";
                }else
                {
                    $parameters["admin_id"] = $this->_admin_profile['admin_profile']["admin_id"];
                    $parameters["type"] = "admin";
                }

                $total_records = $this->chat_model->countChatRecord($parameters);
                $data   = $this->chat_model->getChatHistoryByInspectorID($parameters);
                $this->_data['inspector'] = $this->sql_model->get_table_colums('inspectors', "id, first_name", "WHERE id = ".$id."",  true);


                if(is_array($data) && count($data) >0)
                {
                    $data = array_reverse($data);
                    $this->sql_model->updateRecord("chat_room", array("isRead"=>1), array("senderID"=>$id));
                    $this->_data["response"] = "success";
                    $this->_data["total_record"] =  $total_records;
                    $this->_data["next"] =  ($start+10);
                    $this->_data["data"] = $data;
                }
                else{
                    $this->_data["response"] = "error";
                }
            }else
            {
                $this->_data["response"] = "error";
            }


            $this->output($this->_data);
        }else{
            echo "Access denied";
        }


    }

    function sendMessageToInspector()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?customSanitize($this->input->post("id", true)):"";
            $message = (isset($_POST["message"]) && $_POST["message"]!="")?customSanitize($this->input->post("message", true)):"";

            if($id!="" && is_numeric($id) && $message!=""){

                $currentTime = time();
                
               
                
                $filedArray = array("receiverID"=>$id, "message"=>$message, "receiverType"=>"inspector");
                if($this->_admin_profile['admin_profile']["role"] =="hos")
                {

                    $filedArray["senderName"] = ucwords ($this->_admin_profile['admin_profile']["full_name"]);
                    $filedArray["senderType"] = "hos";
                    $filedArray["senderID"] = $this->_admin_profile['admin_profile']["id"] ;
                    $this->_data["displayName"] =  $filedArray["senderName"]." (HOS)";
                }else
                {
                    $filedArray["senderName"] = ucwords ($this->_admin_profile['admin_profile']["admin_name"]);
                    $filedArray["senderType"] = "admin";
                    $filedArray["senderID"] = $this->_admin_profile['admin_profile']["admin_id"];
                    $this->_data["displayName"] =  $filedArray["senderName"]." (Admin)";
                }

                
                $senderId = $filedArray["senderID"];
                $requestHistory = $this->session->userdata('request_history_' . $senderId);
                
                // If the user hasn't sent any messages yet, initialize their request history
                if (!$requestHistory) {
                    $requestHistory = [];
                }
                
                // Remove any timestamps older than 1 minute
                $requestHistory = array_filter($requestHistory, function($timestamp) use ($currentTime) {
                    return ($currentTime - $timestamp) <= 60; // 60 seconds = 1 minute
                });
                
                    // Check if the user has exceeded the rate limit (10 requests per minute)
                    if (count($requestHistory) >= 5) 
                    {
                        // Rate limit exceeded
                       // $this->output->set_status_header(429); // HTTP 429 Too Many Requests
                        $this->_data["response"] = "error";
                        $this->_data["message"] = "Can not send more than 10 message per minutes";
                        return;
                    }
                    else 
                    {
                        
                        
                        $messageID = $this->sql_model->insertRecord("chat_room", $filedArray);
                        
                        if($messageID!="")
                        {
                            $this->_data["response"] = "success";
                            $this->_data["messageID"] = $messageID;
                            $this->_data["time"] = date("Y-m-d H:i:s", time());
                        }
                        else
                        {
                            $this->_data["response"] = "error";
                        }
                        
                    }
                    
                    // Add the current timestamp to the user's request history
                    $requestHistory[] = $currentTime;
                    
                    // Save the updated request history in the session
                    $this->session->set_userdata('request_history_' . $senderId, $requestHistory);
                    
                

            }else
            {
                $this->_data["response"] = "error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }

    function getUnreadMessages(){

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            $parameters = array();

            if($this->_admin_profile['admin_profile']["role"] =="hos")
            {
                $parameters["type"] = "hos";
                $parameters["id"] = $this->_admin_profile['admin_profile']["id"] ;
            }else
            {
                $parameters["type"] = "admin";
                $parameters["id"] = $this->_admin_profile['admin_profile']["admin_id"];
            }

            $parameters["group_id"] =  $this->_group_id;

            $data = $this->chat_model->getUnreadMessagesForAdmin($parameters);

            if(is_array($data) && count($data) >0 )
            {
                $this->_data["response"] = "success";
                $this->_data["data"] = $data;
            }
            else
            {
                $this->_data["response"]  =  "error";
            }

            $this->output($this->_data);

        }else{
            echo "Access denied";
        }

    }
    // ##################################Add Question#####################################################

private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

