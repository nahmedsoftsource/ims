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

class Subvenues extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_permits = array();
    protected  $_group_id;

    public  function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'task');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');


        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;

        $this->_group_id =  $this->_admin_profile["group_id"];
        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");

    }

    function searchSubVenueByName()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $subvenue = (isset($_POST["subvenueName"]) && $_POST["subvenueName"]!="")?customSanitize($this->input->post("subvenueName", true)):"";

            $data = $this->admin_model->searchSubVenue(array("name"=>$subvenue));

            if (is_array($data) && count($data) > 0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"] = "error";
            }
            $this->output($this->_data);
        }else{
            echo  "Access denied";
        }

    }

    function getSubvenueByEstablishmentID()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $sestablishmentIDs = (isset($_POST["sestablishmentIDs"]) && $_POST["sestablishmentIDs"]!="")?$this->input->post("sestablishmentIDs", true):"";
            $data = $this->admin_model->searchSubVenue(array("establishmentID"=>$sestablishmentIDs, "multiple"=>true));

            if (is_array($data) && count($data) > 0)
            {
                $this->_data["response"] = "success";
                $this->_data["data"] =  $data;
            }else{
                $this->_data["response"] = "error";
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

