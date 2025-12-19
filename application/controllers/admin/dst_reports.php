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

class Dst_reports extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;


    public function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'task');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->_data['site_lang'] = $this->session->userdata('site_lang');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/dst_model');
        $this->load->model('admin/epermit_model');
        $this->load->model('admin/zone_model');
        $this->load->library("pagination");
        $this->load->helper("url");
        $this->load->library('email');

        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;

        if( $this->_admin_profile['admin_profile']["role"]!="dst")die("You are not allowed, Please contact with IT department for Group");

    }


    function index()
    {
        $this->_data['activity_codes'] = $this->sql_model->get_table_colums('activity_codes',"*", " WHERE ID < 18");

        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name'," order by first_name asc");

        $this->_data['classifications'] =  $this->admin_model->get_table_colums('hotel_classifications', " DISTINCT  classification", " order by classification asc ");
        $this->_data['classification_categories'] =  $this->admin_model->get_table_colums('classification_categories', "*", " where categoryID=".$this->_admin_profile["CategoryID"]."");


        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/dst/reports/summary_report_view', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function getDstSummaryReport()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $result = array("summary_pie"=>array(), "summary_bar"=>array());
            $parameters = array("ListID"=>$this->_admin_profile["ListID"]);

            $parameters["activityCodeID"] =  (isset($_POST["activityCodeID"]) && $_POST["activityCodeID"]!="" && is_numeric($_POST["activityCodeID"]))?$this->input->post("activityCodeID", true):"";
            $parameters["classification"] =  (isset($_POST["classification"]) && $_POST["classification"]!="" )?customSanitize(trim($this->input->post("classification", true))):"";
            $parameters["companyID"] =  (isset($_POST["companyID"]) && $_POST["companyID"]!="" && is_numeric($_POST["companyID"]) )?customSanitize(trim($this->input->post("companyID", true))):"";
            $parameters["complete_result"] =  (isset($_POST["complete_result"]) && $_POST["complete_result"]!="" )?customSanitize(trim($this->input->post("complete_result", true))):"";
            $parameters["classificationCategoryID"] =  (isset($_POST["classificationCategoryID"]) && $_POST["classificationCategoryID"]!="" && is_numeric($_POST["classificationCategoryID"]) )?customSanitize(trim($this->input->post("classificationCategoryID", true))):"";
            $parameters["license_no"] =  (isset($_POST["license_no"]) && $_POST["license_no"]!="" && is_numeric($_POST["license_no"]) )?customSanitize(trim($this->input->post("license_no", true))):"";
            $parameters["start_date"] =  (isset($_POST["start_date"]) && $_POST["start_date"]!=""  )?customSanitize(trim($this->input->post("start_date", true))):"";
            $parameters["end_date"] =  (isset($_POST["end_date"]) && $_POST["end_date"]!=""  )?customSanitize(trim($this->input->post("end_date", true))):"";
            $parameters["reference_no"] =  (isset($_POST["reference_no"]) && $_POST["reference_no"]!=""  )?customSanitize(trim($this->input->post("reference_no", true))):"";
            $parameters["inspector"] =  (isset($_POST["inspector"]) && is_array($_POST["inspector"]) && count($_POST["inspector"]) > 0 )?$this->input->post("inspector", true):"";

            $sumamryBar = $this->dst_model->getDSTSummaryReport($parameters);
            $summaryPie = $this->dst_model->getDSTSummaryReportForPie($parameters);


            if(isset($sumamryBar) && is_array($sumamryBar) && count($sumamryBar) > 0)
            {
                $result["summary_bar"]=$sumamryBar;
            }

            if(isset($summaryPie) && is_array($summaryPie) && count($summaryPie) > 0)
            {
                $result["summary_pie"]=$summaryPie;
            }

            if(isset($result) && is_array($result) && count($result) > 0)
            {
                $this->_data["response"]="success";
                $this->_data["data"]= $result;
            }
            else{
                $this->_data["response"]="error";
            }

            $this->output($this->_data);
        }else{
            echo "Access denied";
        }

    }


    function general_report()
    {

        $parameters = array("ListID"=>$this->_admin_profile["ListID"], "CategoryID"=>$this->_admin_profile["CategoryID"], "complete_result"=>"");


        $total_records = $this->dst_model->getDSTEstablishmentLastCompletedTaskCount($parameters);
        $config = array();
        $config["base_url"] = base_url() . "admin/dst_reports/general_report_ajax";
        $config["total_rows"] = $total_records;
        $config["per_page"] = PER_PAGE;
        $config["uri_segment"] = 4;
        $this->pagination->initialize($config);
        $this->_data['links'] = $this->pagination->create_links();
        $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;


        $this->_data["start_no"] =  ($page+1);
        $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
        $this->_data["total_no"] =$total_records;

        $parameters["limit"]=$config["per_page"];
        $parameters["start"]=$page;

        $this->_data['activity_codes'] = $this->sql_model->get_table_colums('activity_codes',"*", " WHERE ID < 18");

        $this->_data['inspectors'] = $this->sql_model->get_table_colums('inspectors', 'id, first_name, last_name'," order by first_name asc");

        $this->_data['classifications'] =  $this->admin_model->get_table_colums('hotel_classifications', " DISTINCT  classification" , " order by classification asc");
        $this->_data['classification_categories'] =  $this->admin_model->get_table_colums('classification_categories', "*", " where categoryID=".$this->_admin_profile["CategoryID"]." ORDER BY id ASC");

        $this->_data["data"]= $this->dst_model->getDSTEstablishmentLastCompletedTask($parameters);
        //$this->_data["data_result"]= $this->dst_model->getDSTEstablishmentLastCompletedTaskResults($parameters);





        $this->_data['left_navigation'] = $this->load->view('admin/left_navigation', $this->_data, true);
        $this->load->view('admin/header', $this->_data);
        $this->load->view('admin/dst/reports/general_report_view', $this->_data);
        $this->load->view('admin/footer', $this->_data);
    }

    function general_report_ajax()
    {
        if(isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"]=="POST")
        {
            $parameters = array("ListID"=>$this->_admin_profile["ListID"],  "CategoryID"=>$this->_admin_profile["CategoryID"]);

            $parameters["activityCodeID"] =  (isset($_POST["activityCodeID"]) && $_POST["activityCodeID"]!="" && is_numeric($_POST["activityCodeID"]))?$this->input->post("activityCodeID", true):"";
            $parameters["classification"] =  (isset($_POST["classification"]) && $_POST["classification"]!="" )?customSanitize(trim($this->input->post("classification", true))):"";
            $parameters["companyID"] =  (isset($_POST["companyID"]) && $_POST["companyID"]!="" && is_numeric($_POST["companyID"]) )?customSanitize(trim($this->input->post("companyID", true))):"";
            $parameters["license_no"] =  (isset($_POST["license_no"]) && $_POST["license_no"]!="" && is_numeric($_POST["license_no"]) )?customSanitize(trim($this->input->post("license_no", true))):"";
            $parameters["start_date"] =  (isset($_POST["start_date"]) && $_POST["start_date"]!=""  )?customSanitize(trim($this->input->post("start_date", true))):"";
            $parameters["end_date"] =  (isset($_POST["end_date"]) && $_POST["end_date"]!=""  )?customSanitize(trim($this->input->post("end_date", true))):"";
            $parameters["reference_no"] =  (isset($_POST["reference_no"]) && $_POST["reference_no"]!=""  )?customSanitize(trim($this->input->post("reference_no", true))):"";
            $parameters["complete_result"] =  (isset($_POST["complete_result"]) && $_POST["complete_result"]!=""  )?customSanitize(trim($this->input->post("complete_result", true))):"";
            $parameters["inspector"] =  (isset($_POST["inspector"]) && is_array($_POST["inspector"]) && count($_POST["inspector"]) > 0 )?$this->input->post("inspector", true):"";


            $total_records = $this->dst_model->getDSTEstablishmentLastCompletedTaskCount($parameters);
            $config = array();
            $config["base_url"] = base_url() . "admin/dst_reports/general_report_ajax";
            $config["total_rows"] = $total_records;
            $config["per_page"] = PER_PAGE;
            $config["uri_segment"] = 4;
            $this->pagination->initialize($config);
            $this->_data['links'] = $this->pagination->create_links();
            $page = ($this->uri->segment(4) && is_numeric($this->uri->segment(4) )) ? $this->uri->segment(4) : 0;


            $this->_data["start_no"] =  ($page+1);
            $this->_data["to_no"] = (($page+PER_PAGE) > $total_records)?$total_records:($page+PER_PAGE)  ;
            $this->_data["total_no"] =$total_records;

            $parameters["limit"]=$config["per_page"];
            $parameters["start"]=$page;

            $this->_data["complete_result"]=$parameters["complete_result"] ;
            $this->_data["data"]= $this->dst_model->getDSTEstablishmentLastCompletedTask($parameters);
            //$this->_data["data_result"]= $this->dst_model->getDSTEstablishmentLastCompletedTaskResults($parameters);


            $this->_data['classification_categories'] =  $this->admin_model->get_table_colums('classification_categories', "*", " where categoryID=".$this->_admin_profile["CategoryID"]." ORDER BY id ASC");
            $this->load->view('admin/dst/reports/general_report_view_ajax', $this->_data);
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

