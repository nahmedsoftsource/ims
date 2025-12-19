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


class Incident_report extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public

    function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'incident_report');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/incident_model');
        $this->load->library("functions");
        $this->load->library("pagination");
        $this->load->helper("url");
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_role =  $this->_admin_profile["role"];

        $this->_group_id =  $this->_admin_profile["group_id"];

        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");
    }


    function index()
    {
        $this->incidentRecord();
    }

    function  incidentRecord($urgency="")
    {

        if(is_granted())
        {
            $parameters = array("role"=>$this->_admin_profile["role"], "admin_id"=>$this->_admin_profile["admin_id"], "group_id"=>$this->_group_id);

            if($urgency!=""){
                $parameters["urgency"] = $urgency;
            }
            $this->_data["urgency"] = $urgency;
            $total_records = $this->incident_model->getincidentReportCount($parameters);

            $config = array();
            $config["base_url"] = base_url() . "admin/incident_report/incidentRecordAjax";
            $config["total_rows"] = $total_records;
            $config["per_page"] = PER_PAGE;
            $config["uri_segment"] = 4;
            $this->pagination->initialize($config);
            $this->_data['links'] = $this->pagination->create_links();
            $page = 0; // ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;

            $parameters["start"] = $page;
            $parameters["limit"] = $config["per_page"];



            $this->_data["start_no"] =  ($page+1);
            $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
            $this->_data["total_no"] =$total_records;


            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);

            $this->_data["data"] = $this->incident_model->getincidentReport($parameters);


            $hosCondition = "";

            if($this->_role=="hos" && $this->_group_id!=""){
                $hosCondition = " AND hos_id = ".$this->_admin_profile["admin_id"]." AND group_id= ".$this->_group_id."";
            }else{
                $hosCondition = " AND  group_id= ".$this->_group_id."";
            }

            $this->_data["external_org"] = $this->sql_model->get_table_colums("external_org", "*");
            $this->_data["inspectors"] =  $this->sql_model->get_table_colums("inspectors", "id, first_name", " WHERE status!='offline' ".$hosCondition." ORDER BY first_name asc ");
            $this->_data['inspection_types'] = $this->sql_model->get_table_colums('inspection_types', 'id', " WHERE ins_type_name = 'Complaint'", true);

            $this->_data['categories'] =  $this->admin_model->get_table_colums('company_types');
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/incident_report/incident_report_view', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else
        {
            $this->load->view("admin/404");
        }
    }

    function  incidentRecordAjax()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            if(is_granted())
            {

                if(isset($_POST['formdata'])){

                    parse_str(str_replace(";","" ,$_POST['formdata']), $parameters);


                    $this->_data["category"] =  $parameters["category"];

                    $parameters["role"] = $this->_admin_profile["role"];
                    $parameters["admin_id"] = $this->_admin_profile["admin_id"];
                    $parameters["group_id"] = $this->_group_id;

                    $parameters["inspector_id"]= (isset($parameters["inspector_id"]) && $parameters["inspector_id"]!="" && is_numeric($parameters["inspector_id"]))?$parameters["inspector_id"]:"";
                    $parameters["category"]= (isset($parameters["category"]) && $parameters["category"]!="" && is_numeric($parameters["category"]))?$parameters["category"]:"";
                    $parameters["category"]= (isset($parameters["company_id"]) && $parameters["company_id"]!="" && is_numeric($parameters["company_id"]))?$parameters["company_id"]:"";
                    $parameters["urgency"]= (isset($parameters["urgency"]) && $parameters["urgency"]!="" && is_numeric($parameters["urgency"]))?$parameters["urgency"]:"";
                    $parameters["is_actioned"]= (isset($parameters["is_actioned"]) && $parameters["is_actioned"]!="" && (strtolower($parameters["is_actioned"])=="pending" || strtolower($parameters["is_actioned"])=="completed"  ))?$parameters["is_actioned"]:"";


                    $total_records = $this->incident_model->getincidentReportCount($parameters);

                    $config = array();
                    $config["base_url"] = base_url() . "admin/incident_report/incidentRecordAjax";
                    $config["total_rows"] = $total_records;
                    $config["per_page"] = PER_PAGE;
                    $config["uri_segment"] = 4;
                    $this->pagination->initialize($config);
                    $this->_data['links'] = $this->pagination->create_links();
                    $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;

                    $parameters["start"] = $page;
                    $parameters["limit"] = $config["per_page"];



                    $this->_data["start_no"] =  ($page+1);
                    $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
                    $this->_data["total_no"] =$total_records;

                    $this->_data["data"] = $this->incident_model->getincidentReport($parameters);

                    $this->load->view('admin/incident_report/incident_report_view_ajax', $this->_data);

                }else{
                    echo "Access denied";
                }


            }else
            {
                $this->load->view("admin/404");
            }

        }else{
            echo "Access denied";
        }
    }

    function getIncidentReportNotes()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";

                if($id && $id!="")
                {
                    $data = $this->sql_model->get_table_colums("incidents", "notes", " WHERE id = ".$id."",  true);
                    if(is_array($data) && count($data) > 0)
                    {
                        $this->_data["response"] = "success";
                        $this->_data["notes"] = $data["notes"];
                    }else
                    {
                        $this->_data["response"]= "error";
                    }
                    $this->output($this->_data);

                }
                else{
                    echo "Access denied";
                }

            }else
            {
                $this->load->view("admin/404");
            }
        }else{
            echo "Access denied";
        }


    }


    function getIncidentReportMedia()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";

                if($id && $id!="")
                {
                    $data = $this->incident_model->getIncidentMediaByID($id);
                    if(is_array($data) && count($data) > 0)
                    {
                        $this->_data["response"] = "success";
                        $this->_data["data"] = $data;
                    }else
                    {
                        $this->_data["response"]= "error";
                    }
                    $this->output($this->_data);

                }
                else{
                    echo "Access denied";
                }

            }else{
                $this->load->view("admin/404");
            }
        }else{
            echo "Access denied";
        }


    }


    function updateIncidentReportStatus()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
              if ($id!="")
              {
                  $this->sql_model->updateRecord("incidents", array("status"=>"assigned"), array("id"=>$id));
              }

            }else
            {
                $this->load->view("admin/404");
            }
        }else{
            echo "Access denied";
        }


    }

    function getIncidentReportMediaAndNotes()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {

            if(is_granted())
            {
                $id = (isset($_POST["id"]) && $_POST["id"]!="" && is_numeric($_POST["id"]))?$this->input->post("id", true):"";
                $this->_data["notes"]= "";
                $this->_data["media"] = array();
                if($id!="")
                {
                    $data = $this->sql_model->get_table_colums("incidents", "notes", " WHERE id = ".$id."",  true);
                    $this->_data["notes"] =  (isset($data["notes"]) && $data["notes"]!="")?$data["notes"]:"";
                    $this->_data["media"] = $this->incident_model->getIncidentMediaByID($id);
                }

                $this->output($this->_data);

            }else{
                $this->load->view("admin/404");
            }

        }else{
            echo "Access denied";
        }
    }

    function sendIncidentReportEmail()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $establishmentID = (isset($_POST["to"]) && $_POST["to"]!="")?$this->input->post("to", true):"";
                $subject = (isset($_POST["subject"]) && $_POST["subject"]!="")?$this->input->post("subject", true):"";
                $incident_id  = (isset($_POST["incident_id"]) && $_POST["incident_id"]!="" && is_numeric($_POST["incident_id"]))?$this->input->post("incident_id", true):"";
                $this->_data["msg"]  = (isset($_POST["body"]) && $_POST["body"]!="")?customSanitize($this->input->post("body", true)):"";

                if($establishmentID!="" && $subject!="" && $incident_id!="")
                {
                    $establishmentData = $this->sql_model->get_table_colums("external_org", "*", " WHERE id = ".$establishmentID."", true);
                    $incidentReportData =  $this->incident_model->getIncidentReportByIds($incident_id);
                    $this->_data["incident_data"] = $incidentReportData;


                    if(isset($this->_data["incident_data"] ) &&  is_array(  $this->_data["incident_data"] ) && count(  $this->_data["incident_data"] )>0){

                        $message =$this->load->view('admin/incident_report/incident_report_email',$this->_data,TRUE);

                        $this->load->library('email');


                        if($establishmentData["org_email"]!=""){

                            foreach ($incidentReportData as $incidentRep)
                            {
                                if(is_array($incidentRep["media"]) && count($incidentRep["media"])>0)
                                {
                                    foreach($incidentRep["media"] as $media){
                                        $this->email->attach(FILE_SERVER_PATH.$media["media_path"]."" );
                                    }
                                }
                            }


                            $result = $this->email
                                ->from("no-reply@dubaitourism.ae")
                                ->to($establishmentData["org_email"])
                                ->subject($subject)
                                ->message($message)
                                ->send();



                            foreach($incidentReportData as $incident)
                            {
                                $this->sql_model->updateRecord("incidents", array("email_sent"=>1), array("id"=>$incident["id"]));
                            }
                        }

                    }
                    $this->output(array("response"=>"success"));
                }else{
                    $this->output(array("response"=>"error"));
                }


            }else{
                $this->load->view("admin/404");
            }

        }else{
            echo "Access denied";
        }

    }


    function addIncidentMedia(){

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $type =  (isset($_POST["type"]) && $_POST["type"]!="")?$this->input->post("type", true):"";

                if(isset($_FILES["mediaFile"]["name"])  && $_FILES["mediaFile"]["name"]!="" && $type!=""){
                    $media_src  = $this->functions->uploadImage($_FILES["mediaFile"], '/uploads/');
                    $media_id = $this->sql_model->insertRecord('tourism_media', array('media_path' => $media_src, 'media_type' => $type));
                    if ($media_id) {
                        $this->_data['response'] = "success";
                        $this->_data['media_id'] = $media_id;
                        $this->_data["path"] = $media_src;
                    } else {
                        $this->_data['response'] = "error";
                    }
                }
                else{
                    $this->_data["response"] = "error";
                }

                $this->output($this->_data);

            }else{
                $this->load->view("admin/404");
            }

        }else{
            echo "Access denied";
        }



    }

    function updateIncidentMediaAndNotes()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $incident_id = (isset($_POST["incident_id"]) && $_POST["incident_id"]!="" && is_numeric($_POST["incident_id"]))?$this->input->post("incident_id", true):"";
                $notes = (isset($_POST["incident_notes"]) && $_POST["incident_notes"]!="")?customSanitize($this->input->post("incident_notes", true)):"";
                $incident_comments  = "";
                if(isset($_POST["incident_comments"]) && $_POST["incident_comments"]!=""){
                    $incident_comments = $this->input->post("incident_comments", true);
                }

                $type= (isset($_POST["type"]) && $_POST["type"]!="")?$this->input->post("type", true):"";
                $media = array();

                if(isset($_POST["media"]) && count($_POST["media"]) > 0){
                    $media = $this->input->post("media", true);
                }



                if($incident_id!="")
                {
                    $this->sql_model->updateRecord("incidents", array("notes"=>$notes, "comments"=>$incident_comments), array("id"=>$incident_id));

                    if(is_array($media) && count($media)>0)
                    {
                        $this->sql_model->deleteRecord("incident_media", array("incidentID"=>$incident_id));

                        foreach($media as $mediaID)
                        {
                            $this->sql_model->insertRecord("incident_media", array("incidentID"=>$incident_id, "mediaID"=>$mediaID));
                        }
                    }

                    if($type=="more_info")
                    {
                        $incident_data = $this->incident_model->getIncidentDataByID($incident_id);


                        $insData = $this->admin_model->get_table_colums('inspectors', "id, device_token, active_lang", " WHERE id = ".$incident_data["inspectorID"]."", true);


                        $company_name =  $incident_data["company_name"];
                        $company_name_Arb =  $incident_data["company_name_arabic"];

                        /* if($incident_data["category"]==1){
                            $company_name =  $incident_data["establishmentName"];
                            $company_name_Arb =  $incident_data["establishmentNameArb"];
                        }else{
                            $company_name =  $incident_data["extEstablishmentName"];
                            $company_name_Arb =  $incident_data["extEstablishmentNameArb"];
                        }*/


                        $noti_msg = ($incident_comments!="")?$incident_comments." on incident report for ".$company_name :" Provide more info on incident report for ".$company_name;
                        $noti_msg_ar = ($incident_comments!="")?$incident_comments." في تقرير الحادث للشركة ".$company_name_Arb:"الرجاء توفير مزيد من المعلومات عن تقرير الحادث للشركة ".$company_name_Arb;
                        $this->sql_model->insertRecord("notifications", array("user_id"=>$incident_data["inspectorID"], "task_id"=>$incident_id, "msg"=>$noti_msg, "msg_ar"=>$noti_msg_ar, "type"=>"incident"));

                        if(isset($insData["device_token"]) && $insData["device_token"]!=""){

                            $msg = ($incident_comments!="")?$incident_comments." on incident report for '".$company_name."'":" Provide more info on incident report for '".$company_name."'";
                            if($insData["active_lang"] =="arabic")
                            {
                                $msg = ($incident_comments!="")?$company_name_Arb."في تقرير الحادث للشركة "." '".$incident_comments."'": $company_name_Arb." الرجاء توفير مزيد من المعلومات عن تقرير الحادث للشركة ";
                            }


                            $badgeNo = $this->admin_model->calculateBadgeNumber($incident_data["inspectorID"]);
                            $this->sql_model->sendNotifications($insData["device_token"], $msg, $badgeNo);
                        }

                    }else if($type=="update")
                    {
                        $incident_data = $this->incident_model->getIncidentDataByID($incident_id);

                        $inspectorData = $this->incident_model->getInspectorWhomIncidentTaskIsAssigned($incident_id);

                        if(is_array($inspectorData) && count($inspectorData) > 0)
                        {

                            $company_name =  $incident_data["company_name"];
                            $company_name_Arb =  $incident_data["company_name_arabic"];


                            $noti_msg = " Incident report for ".$company_name." has been updated ";
                            $noti_msg_ar ="تم تحديث تقرير الحادث ل ".$company_name_Arb;
                            $this->sql_model->insertRecord("notifications", array("user_id"=>$inspectorData["id"], "task_id"=>$incident_id, "msg"=>$noti_msg, "msg_ar"=>$noti_msg_ar, "type"=>"incident"));

                            if(isset($inspectorData["device_token"]) && $inspectorData["device_token"]!=""){

                                // $msg = ($incident_comments!="")?$incident_comments." on incident report for '".$company_name."'":" Provide more info on incident report for '".$company_name."'";
                                if($inspectorData["active_lang"] =="arabic")
                                {
                                    $msg = $noti_msg_ar;
                                }else{
                                    $msg = $noti_msg;
                                }


                                $badgeNo = $this->admin_model->calculateBadgeNumber($inspectorData["id"]);
                                $this->sql_model->sendNotifications($inspectorData["device_token"], $msg, $badgeNo);
                            }


                        }
                    }

                    $this->_data["response"] = "success";

                }else{
                    $this->_data["response"] ="error";
                }
                $this->output($this->_data);

            }else
            {
                $this->load->view("admin/404");
            }

        }else{
            echo "Access denied";

        }

    }


    function setting()
    {

        if(is_granted())
        {
            $this->_data["pool_date"] = "";
            $today = date_create(date("Y-m-d",time()));
            $end_date = "";
            $poolData = $this->sql_model->get_table_colums('pool_settings', '*', '',  true);
            if(isset($poolData["end_date"]) && $poolData["end_date"]!="")
            {
                $end_date = date_create($poolData["end_date"]);
            }

            if($end_date!="")
            {
                $diff =date_diff($today,$end_date);
                $this->_data["pool_date"] =  $diff->format("%d%");

            }



            $this->_data["setting"] = $this->sql_model->get_table_colums("incident_settings", "*", "", true);


            $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
            $this->load->view('admin/header', $this->_data);
            $this->load->view('admin/incident_report/setting_view', $this->_data);
            $this->load->view('admin/footer', $this->_data);

        }else{
            $this->load->view("admin/404");
        }

    }

    function saveIncidentSetting()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            if(is_granted())
            {
                $low = (isset($_POST["low"]) && $_POST["low"]!="" && is_numeric($_POST["low"]))?$this->input->post("low", true):"";
                $medium = (isset($_POST["medium"]) && $_POST["medium"]!="" && is_numeric($_POST["medium"]))?$this->input->post("medium", true):"";
                $heigh = (isset($_POST["heigh"]) && $_POST["heigh"]!="" && is_numeric( $_POST["heigh"]))?$this->input->post("heigh", true):"";

                if($low!="" && $medium!="" && $heigh!="")
                {
                    $settingData = $this->sql_model->get_table_colums("incident_settings", "*", "", true);
                    $fieldArr =  array("low"=>$low, "medium"=>$medium, "heigh"=>$heigh);
                    if(is_array($settingData) && count($settingData) >0)
                    {
                        $this->sql_model->updateRecord("incident_settings",$fieldArr , array("id"=>$settingData["id"]));
                    }else{
                        $this->sql_model->insertRecord("incident_settings",$fieldArr);
                    }
                    $this->_data["response"] = "success";
                }else
                {
                    $this->_data["response"] = "error";
                }


                $this->output($this->_data);
            }else{
                $this->load->view("admin/404");
            }

        }else{
            echo "Access denied";
        }



    }
    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

