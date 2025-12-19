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

class vms_exporter extends CI_Controller

{
    protected $_data = array();
    protected $_admin_profile = array();
    protected  $_group_id;

    public function __construct()
    {
        parent::__construct();
        $this->session->set_userdata('current_controller', 'company');
        $this->_admin_profile = $this->session->userdata('admin_profile');
        $this->load->model('admin/sql_model');
        $this->load->model('admin/admin_model');
        $this->load->model('admin/vms_model');
        $this->load->library("pagination");
        $this->load->library("functions");
        $this->load->helper("url");
        if (!isset($this->_admin_profile['admin_id'])) redirect('admin/login');

        $this->_admin_profile['admin_profile'] = $this->_admin_profile;

        $this->_group_id =  $this->_admin_profile["group_id"];
        if($this->_group_id =="")die("You are not allowed, Please contact with IT department for Group");
    }


    function index()
    {

    }



    function dumpHOS()
    {
        $this->load->view("admin/404");

      /*  $resposne = $this->vms_model->dumpHOS(53);
        if($resposne)
        {
            echo "record dumped successfully";
        }
        else
        {
            echo "error";
        }*/
    }

    function addInspector()
    {
        /*$fieldArray = array("employee_id"=>120, "hos_id"=>40, "name"=>"Mark John", "job"=>"رئيس قسم تصنيف الفنادق والتفتيش", "department"=>"قطاع التراخيص و التصنيف");
        $this->vms_model->addNewInspector($fieldArray);*/
        $this->load->view("admin/404");
    }

    function addInspection()
    {
        /*$violationId = array(514, 516);
        foreach ($violationId as $id) {
            $expectedViolations[] = $this->sql_model->get_table_colums('violations', 'violation_id, violation_code', ' WHERE id = ' . $id . '', true);

        }
        $filedArray = array("InspectionRefNumber"=>12,  "LicenseNumber"=>123548,  "EmployeeID"=>283, "InspectionTypeID"=>1, "InspectorName"=>"خالد محمد صالح", "EstablishmentName"=>"IRANIAN CULTURAL SPORTS CLUB",
            "EstablishmentName_Arb"=>"النادي الايراني الثقافي الرياضي","ActivityCode"=>551099, "Activity"=>"Appointed General Agent For Airline/Airlines",
            "Activity_Arb"=>"وكيل عام معتمد لخط طيران جوي أو أكثر", "InspectionDate"=>date("Y-m-d h:i:s", time()), "vioaltionData"=>$expectedViolations);

        $response = $this->vms_model->InsertInspectionDetails($filedArray) ;
        print_r($response);*/
        $this->load->view("admin/404");



    }

    function uploadDocument()
    {
        //$filedArray = array("file_name"=>"1442581956.jpeg", "establishmentViolationID"=>28559, "inspectionRefNumber"=>11, "voilationID"=>1);
        //$response = $this->vms_model->UploadDocument() ;
        $this->load->view("admin/404");
    }

    function dumpViolations()
    {
        //$this->vms_model->dumpVioltations();
        $this->load->view("admin/404");
    }

    function dumpEst()
    {
       // $this->vms_model->insertUpdateEstablishments("2016-03-01 12:44:25.137");
        $this->load->view("admin/404");
    }




}