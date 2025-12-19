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

class Map extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_role ;
    protected  $_group_id;

    function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'dashboard');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->library("pagination");
        $this->load->helper("url");
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;
        $this->_role =  $this->_admin_profile["role"];
        $this->_group_id =  $this->_admin_profile["group_id"];

       if($this->_group_id  < 1)
       {
           die("You are not allowed, Please contact with IT department for Group");
       }

    }


    function index()
    {
        $hosCondition = "";

        if($this->_role=="hos" && $this->_group_id!=""){
            $hosCondition = " AND hos_id = ".$this->_admin_profile["admin_id"]." AND group_id = ".$this->_group_id."";
        }else{
            $hosCondition = " AND group_id = ".$this->_group_id."";
        }


        $this->_data["inspectors"] =  $this->sql_model->get_table_colums("inspectors", "id, first_name", " WHERE status!='offline' ".$hosCondition." ORDER BY first_name  ASC");
        $this->_data["companies"] =  $this->admin_model->get_active_companies_listing();
        $this->_data['inspection_types'] = $this->sql_model->get_table_colums('inspection_types');
        $this->_data['categories'] =  $this->admin_model->get_table_colums('company_types', "*", " WHERE group_id = ".$this->_group_id."");

        $colums = " id, group_name";
        if($this->session->userdata("site_lang") == "arabic")
            $colums = " id, group_name_arabic as group_name";

        $this->_data['groups'] = $this->sql_model->get_table_colums('groups', $colums);

        $this->_data["lang"]  = $this->session->userdata("site_lang");

        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->load->view('admin/header.php', $this->_data);
        $this->load->view('admin/map_view', $this->_data);
        $this->load->view('admin/footer', $this->_data);

    }


    function getInspectorMapData()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
				

            $type = (isset($_POST["type"]) && $_POST["type"]!="")?$this->input->post('type', true):"";
            $selected_status = (isset($_POST["selected_status"]) && $_POST["selected_status"]!="")?$this->input->post('selected_status', true):"";
            $selected_shift =(isset($_POST["selected_shift"]) && $_POST["selected_shift"]!="")? $this->input->post('selected_shift', true):"";
            $this->_data["today_date"] =  date("Y-m-d", time());

            $this->_data['response'] = "success";
            $companies =  array();
            $inspectors =  array();

            if ($type == "both") {
                $companies = $this->admin_model->get_active_companies_listing();
                $inspectors = $this->admin_model->get_active_inspector_listing($selected_status, $selected_shift, $this->_admin_profile["role"], $this->_admin_profile["admin_id"], $this->_group_id);
            } else if ($type == "company") {
                $companies = $this->admin_model->get_active_companies_listing();
            } else if ($type == "inspector") {
                $inspectors = $this->admin_model->get_active_inspector_listing($selected_status, $selected_shift,$this->_admin_profile["role"], $this->_admin_profile["admin_id"], $this->_group_id);
            }
            $this->_data['data'] = array('companies'=>$companies, 'inspectors'=>$inspectors);


            $this->output($this->_data);
        }
        else{
            echo "Access denied";
        }

    }

    function searchCompaniesByMapBound()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $mapBounds = (isset($_POST["mapBounds"]))?$this->input->post('mapBounds', true):"";
            $categoryID = (isset($_POST["categoryID"]) && is_numeric($_POST["categoryID"]))?$this->input->post('categoryID', true):"";
            $this->_data['response'] = "error";

            if($categoryID!="" && is_numeric($categoryID))
            {
                $companies = $this->admin_model->getCompaniesBySelectBound($categoryID, $mapBounds);
                $this->_data['response'] = "error";
                if(is_array($companies) && count($companies)>0)
                {
                    $this->_data['response'] = "success";
                    $this->_data['data'] =  $companies;
                }
            }
            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }

    function getCompaniesBySelectedPolygon()
    {

        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $lat = (isset($_POST["lat"]) && $_POST["lat"]!="")?$this->input->post('lat', true):0;
            $lng = (isset($_POST["lng"]) && $_POST["lng"]!="")?$this->input->post('lng', true):0;
            $distance= (isset($_POST["distance"]) && $_POST["distance"]!="")?$this->input->post('distance', true):0;
            $categoryID = (isset($_POST["categoryID"]) && $_POST["categoryID"]!="" && is_numeric($_POST["categoryID"]))?$this->input->post('categoryID', true):"";
            $this->_data['response'] = "error";

            if($categoryID!="")
            {
                $companies = $this->admin_model->getCompaniesByPolygon($categoryID, $lat,$lng, $distance );
                $this->_data['response'] = "error";

                if(is_array($companies) && count($companies)>0)
                {
                    $this->_data['response'] = "success";
                    $this->_data['data'] =  $companies;
                }
            }

            $this->output($this->_data);

        }else{
            echo "Access denied";
        }


    }

    function filterInspectorsAndEstablishmentsByDateRange()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $parameters["categoryID"] = (isset($_POST["categoryID"]) && is_numeric($_POST["categoryID"]))?$this->input->post('categoryID'):"";
            $parameters["mapBounds"] = (isset($_POST["mapBounds"]) && $_POST["mapBounds"]!="")?$this->input->post('mapBounds', true):"";

            $parameters["selected_status"] = (isset($_POST["selected_status"]) && $_POST["selected_status"]!="")?$this->input->post('selected_status', true):"";
            $parameters["selected_shift"] = (isset($_POST["selected_shift"]) && $_POST["selected_shift"]!="")?$this->input->post('selected_shift', true):"";
            $parameters["start_date"] = (isset($_POST["start_date"])  && validateDate($_POST["start_date"]))?$this->input->post('start_date', true):"";
            $parameters["end_date"] = (isset($_POST["end_date"]) && validateDate($_POST["end_date"]))?$this->input->post('end_date', true):"";


            $data = $this->admin_model->getInspectorAndEstablishmentForMapByDateRange($parameters, $this->_admin_profile["role"], $this->_admin_profile["admin_id"]);

            if(is_array($data) && count($data)>0)
            {
                $this->_data['response'] = "success";
                $this->_data['data'] =  $data;
            }
            $this->output($this->_data);
        }



    }


    // ##################################Add Question#####################################################

    private function output($data)
    {
        header('Content-type: application/json');
        echo json_encode($data);
    }
}

